<?php

namespace App\Http\Services\Privacy;

use App\Http\Services\Security\AuditLogger;
use App\Models\Leader\Contact;
use App\Models\Privacy\PrivacyRequest;
use App\Models\Security\AuditLog;
use App\Models\Shared\MinistryApplication;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Notifications\DatabaseNotification;

// Deletes old records. Nothing is deleted until config/privacy.php is set
class RetentionService
{
    public function __construct(private AuditLogger $audit) {}

    public function run(bool $delete): array
    {
        $result = [];

        foreach (config('privacy.retention_days') as $name => $days) {
            $query = $days ? $this->query($name, $days) : null;
            $result[$name] = ['days' => $days, 'count' => $count = $query?->count() ?? 0];

            if ($delete && $count) {
                // Not one by one: the models would write a line for each, and audit logs refuse to be deleted
                $query->toBase()->delete();
                $this->audit->log('retention.deleted', null, ['records' => $name, 'number' => $count, 'days' => $days]);
            }
        }

        // Unconfirmed requests may be from someone else, so always delete them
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
            'notifications' => DatabaseNotification::where('created_at', '<', $before),
            'audit_logs' => AuditLog::where('created_at', '<', $before),
        };
    }
}
