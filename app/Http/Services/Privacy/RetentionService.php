<?php

namespace App\Http\Services\Privacy;

use App\Http\Services\Security\AuditLogger;
use App\Models\Leader\Contact;
use App\Models\Privacy\PrivacyRequest;
use App\Models\Security\AuditLog;
use App\Models\Shared\MinistryApplication;
use Illuminate\Database\Eloquent\Builder;

/**
 * Deletes records that are older than the church decided in config/privacy.php. Without a decision nothing is deleted.
 */
class RetentionService
{
    public function __construct(private AuditLogger $audit) {}

    /** @return array<string, array{days: ?int, count: int}> */
    public function run(bool $delete): array
    {
        $result = [];

        foreach (config('privacy.retention_days') as $name => $days) {
            $query = $days ? $this->query($name, $days) : null;
            $result[$name] = ['days' => $days, 'count' => $count = $query?->count() ?? 0];

            if ($delete && $count) {
                // Not one by one: the models would write a line for each, and audit logs refuse to be deleted.
                $query->toBase()->delete();
                $this->audit->log('retention.deleted', null, ['records' => $name, 'number' => $count, 'days' => $days]);
            }
        }

        // Requests that nobody confirmed were maybe sent by someone else. These never need a decision.
        $unconfirmed = PrivacyRequest::where('status', 'unconfirmed')->where('created_at', '<', now()->subHours(config('privacy.confirm_hours')));
        $result['unconfirmed_privacy_requests'] = ['days' => (int) ceil(config('privacy.confirm_hours') / 24), 'count' => $unconfirmed->count()];

        if ($delete) {
            $unconfirmed->toBase()->delete();
        }

        return $result;
    }

    private function query(string $name, int $days): Builder
    {
        $before = now()->subDays($days);

        return match ($name) {
            'contacts' => Contact::where('created_at', '<', $before),
            'closed_applications' => MinistryApplication::whereIn('status', ['declined', 'withdrawn'])->where('updated_at', '<', $before),
            'privacy_requests' => PrivacyRequest::whereNotNull('closed_at')->where('closed_at', '<', $before),
            'audit_logs' => AuditLog::where('created_at', '<', $before),
        };
    }
}
