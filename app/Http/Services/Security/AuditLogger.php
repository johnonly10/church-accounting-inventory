<?php

namespace App\Http\Services\Security;

use App\Http\Middleware\RequestReference;
use App\Models\Security\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Writes the audit log. Names of fields are saved, never what was typed in them:
 * no passwords, codes, messages, health notes or amounts.
 */
class AuditLogger
{
    public function log(string $action, ?Model $subject = null, array $details = [], ?User $by = null): void
    {
        $user = $by ?? Auth::user();

        try {
            AuditLog::create([
                'action' => $action,
                'user_id' => $user?->id,
                'role' => $user?->roletype,
                'subject_type' => $subject ? class_basename($subject) : null,
                'subject_id' => $subject?->getKey(),
                'details' => $details ?: null,
                'ip_address' => app()->runningInConsole() && !app()->runningUnitTests() ? null : request()->ip(),
                'reference' => RequestReference::current(),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Nobody is stopped from working because the log is full or not made yet.
            report($e);
        }
    }

    /**
     * For things a bot can repeat thousands of times: written once in ten minutes for each key.
     */
    public function logOnce(string $key, string $action, ?Model $subject = null, array $details = []): void
    {
        if (Cache::add('audit:' . sha1("{$action}|{$key}"), true, now()->addMinutes(10))) {
            $this->log($action, $subject, $details);
        }
    }

    public function paginate(Request $request)
    {
        return AuditLog::with('user')
            ->when($request->filled('action'), fn($query) => $query->where('action', $request->input('action')))
            ->when($request->filled('search'), fn($query) => $query->where(fn($q) => $q
                ->where('reference', $request->input('search'))
                ->orWhere('ip_address', $request->input('search'))
                ->orWhereHas('user', fn($user) => $user->where('name', 'like', "%{$request->input('search')}%"))))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();
    }

    /** "ana@example.com" as "a***@example.com" */
    public static function maskEmail(string $email): string
    {
        return Str::substr($email, 0, 1) . '***@' . Str::limit(Str::afterLast($email, '@'), 100, '');
    }

    /** "Chrome on Windows": enough to recognise a device, without saving more. */
    public static function device(?string $agent): string
    {
        $find = fn(array $names) => collect($names)->first(fn($name, $sign) => str_contains((string) $agent, $sign), 'Other');

        return $find(['Edg' => 'Edge', 'OPR' => 'Opera', 'SamsungBrowser' => 'Samsung Internet', 'FBAN' => 'Facebook', 'FBAV' => 'Facebook', 'Firefox' => 'Firefox', 'CriOS' => 'Chrome', 'Chrome' => 'Chrome', 'Safari' => 'Safari'])
            . ' on ' . $find(['iPhone' => 'iPhone', 'iPad' => 'iPad', 'Android' => 'Android', 'Windows' => 'Windows', 'Mac OS' => 'Mac', 'Linux' => 'Linux']);
    }
}
