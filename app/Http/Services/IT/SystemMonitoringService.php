<?php

namespace App\Http\Services\IT;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Number;
use Illuminate\Support\Str;

// Never shows addresses, passwords or settings of the server
class SystemMonitoringService
{
    private const READ_BYTES = 400_000;

    /** @return array<string, array{ok: ?bool, text: string}> */
    public function health(): array
    {
        return [
            'Website' => $this->application(),
            'Database' => $this->database(),
            'Storage' => $this->storage(),
            'Failed jobs' => $this->failedJobs(),
        ];
    }

    private function application(): array
    {
        return app()->isDownForMaintenance()
            ? ['ok' => false, 'text' => 'In maintenance mode']
            : ['ok' => true, 'text' => 'Online'];
    }

    private function database(): array
    {
        try {
            $start = microtime(true);
            DB::select('select 1');

            return ['ok' => true, 'text' => 'Connected, answers in ' . max(1, (int) round((microtime(true) - $start) * 1000)) . ' ms'];
        } catch (\Throwable) {
            return ['ok' => false, 'text' => 'Not connected'];
        }
    }

    private function storage(): array
    {
        if (!is_writable(storage_path('app'))) {
            return ['ok' => false, 'text' => 'Files cannot be saved'];
        }

        // Some hosts do not tell how much space is left
        $free = function_exists('disk_free_space') ? @disk_free_space(storage_path()) : false;

        return $free === false
            ? ['ok' => true, 'text' => 'Files can be saved']
            : ['ok' => $free > 500 * 1024 * 1024, 'text' => Number::fileSize($free, 1) . ' free'];
    }

    private function failedJobs(): array
    {
        try {
            $count = Schema::hasTable('failed_jobs') ? DB::table('failed_jobs')->count() : 0;
            $last = $count ? DB::table('failed_jobs')->max('failed_at') : null;

            return ['ok' => $count === 0, 'text' => $count ? "{$count}, the last on " . date('M j, Y, g:i A', strtotime($last)) : 'None'];
        } catch (\Throwable) {
            return ['ok' => null, 'text' => 'Unknown'];
        }
    }

    // The newest problems in the log, without stack traces or personal details
    public function recentErrors(int $limit = 15): Collection
    {
        $file = collect(glob(storage_path('logs/laravel*.log')) ?: [])->sortByDesc(fn($path) => @filemtime($path))->first();

        if (!$file || !($handle = @fopen($file, 'rb'))) {
            return collect();
        }

        fseek($handle, max(0, filesize($file) - self::READ_BYTES));
        $text = stream_get_contents($handle);
        fclose($handle);

        return collect(preg_split('/^(?=\[\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}:\d{2})/m', $text) ?: [])
            ->map(fn($entry) => $this->readError($entry))
            ->filter()
            ->reverse()
            ->take($limit)
            ->values();
    }

    private function readError(string $entry): ?array
    {
        if (!preg_match('/^\[(\d{4}-\d{2}-\d{2})[ T](\d{2}:\d{2}:\d{2})[^\]]*\] \w+\.(ERROR|CRITICAL|ALERT|EMERGENCY): ([^\r\n]*)/', $entry, $part)) {
            return null;
        }

        $find = fn(string $name) => preg_match('/"' . $name . '":"([\w.\/{}-]{1,80})"/', $entry, $found) ? $found[1] : null;

        return [
            'at' => strtotime("{$part[1]} {$part[2]}"),
            'level' => ucfirst(strtolower($part[3])),
            'message' => $this->clean($part[4]),
            'page' => $find('route'),
            'reference' => $find('reference'),
        ];
    }

    private function clean(string $message): string
    {
        $message = mb_scrub(Str::before($message, ' {"'));

        // Database errors repeat what people typed
        if (preg_match('/SQLSTATE\[(\w+)\]/', $message, $code)) {
            return "Database error {$code[1]}";
        }

        return Str::limit(preg_replace([
            '/[\w.+-]+@[\w-]+\.[\w.]+/',
            '~(?:[A-Za-z]:)?(?:[/\\\\][\w. -]+){2,}[/\\\\]~',
            '/(\w*(?:password|token|secret|key|authorization))["\']?\s*(?:=>|=|:)\s*(?:bearer\s+)?\S+/i',
            '/\b(bearer)\s+\S+/i',
            '/\b[A-Za-z0-9+\/_-]{32,}={0,2}/',
        ], ['(email)', '', '$1 (hidden)', '$1 (hidden)', '(hidden)'], $message), 200);
    }
}
