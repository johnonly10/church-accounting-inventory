<?php

namespace App\Http\Services\Privacy;

use App\Http\Services\Security\AuditLogger;
use App\Models\IT\SupportTicket;
use App\Models\Leader\Contact;
use App\Models\Posterity\PosterityParticipant;
use App\Models\Privacy\PrivacyRequest;
use App\Models\Security\AuditLog;
use App\Models\Shared\MinistryApplication;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

// Gives people a copy of what the site keeps about them, and erases it when the church decided to
class PersonalDataService
{
    public function __construct(private AuditLogger $audit) {}

    public function export(User $user): array
    {
        $rows = fn(string $table) => DB::table($table)->where('user_id', $user->id)->get()->map(fn($row) => (array) $row)->all();

        $data = [
            'made_at' => now()->toDateTimeString(),
            'account' => $user->load(['department', 'leader', 'ministry', 'position'])->toArray(),
            'children' => PosterityParticipant::where('guardian_id', $user->id)->with(['registrations.event', 'registrations.consent', 'registrations.attendance'])->get()->toArray(),
            'ministry_applications' => MinistryApplication::where('user_id', $user->id)->get()->toArray(),
            'messages' => Contact::where('email', $user->email)->with('replies')->get()->toArray(),
            'privacy_requests' => PrivacyRequest::where('user_id', $user->id)->get()->makeHidden('notes')->toArray(),
            'support_tickets' => SupportTicket::where('created_by', $user->id)->with(['messages' => fn($query) => $query->where('visibility', 'public')])->get()->toArray(),
            'event_registrations' => $rows('event_registrations'),
            'lesson_progress' => $rows('pepsol_user_lesson_progress'),
            'quiz_attempts' => $rows('pepsol_user_quiz_attempts'),
            'certificates' => $rows('pepsol_certificates'),
            'notifications' => $user->notifications()->get(['data', 'read_at', 'created_at'])->toArray(),
            'activity' => AuditLog::where('user_id', $user->id)->get(['action', 'details', 'ip_address', 'created_at'])->toArray(),
        ];

        $this->audit->log('privacy.exported', $user);

        return $data;
    }

    // Why this account cannot be erased, or null
    public function reasonToKeep(User $user): ?string
    {
        if ($user->worksInOffice()) {
            return 'This account works in the back office. Change its role to Member first.';
        }

        // The database deletes the lessons together with the account that made them
        if (DB::table('pepsols')->where('created_by', $user->id)->exists()) {
            return 'This account made Pepsol lessons, and they would be deleted too. Give the lessons to another account first.';
        }

        return null;
    }

    // What erasing would delete, to look at first
    public function summary(User $user): array
    {
        return [
            'Children' => PosterityParticipant::where('guardian_id', $user->id)->count(),
            'Ministry applications' => MinistryApplication::where('user_id', $user->id)->count(),
            'Messages' => Contact::where('email', $user->email)->count(),
            'Event registrations' => DB::table('event_registrations')->where('user_id', $user->id)->count(),
            'Quiz attempts' => DB::table('pepsol_user_quiz_attempts')->where('user_id', $user->id)->count(),
            'Certificates' => DB::table('pepsol_certificates')->where('user_id', $user->id)->count(),
        ];
    }

    // Finance records, the audit log and old backups are not erased
    public function erase(User $user): void
    {
        abort_if($this->reasonToKeep($user) !== null, 409);
        $photo = $user->path;

        DB::transaction(function () use ($user) {
            Contact::where('email', $user->email)->get()->each->delete();
            DB::table('sessions')->where('user_id', $user->id)->delete();
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            // The database deletes everything else that belongs to the account
            $user->delete();
            $this->audit->log('privacy.erased', $user);
        });

        foreach ($photo ? [$photo, "Profile/{$photo}"] : [] as $path) {
            if (basename($path) !== 'default.jpg' && !str_contains($path, '..')) {
                File::delete(public_path("storage/{$path}"));
            }
        }
    }
}
