<?php

namespace Database\Seeders;

use App\Models\IT\SupportTicket;
use App\Models\Security\AuditLog;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Sample tickets and sign-ins for the IT pages. Run UserSeeder first. Sends no emails
class ITSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->warn('ITSeeder does nothing on the live site.');

            return;
        }

        $it = User::firstWhere('email', 'it@example.com');

        if (!$it) {
            $this->command?->warn('ITSeeder skipped: run UserSeeder first.');

            return;
        }

        foreach ($this->tickets() as $ticket) {
            // A second run does not add the same tickets again
            if (SupportTicket::where('subject', $ticket['subject'])->doesntExist()) {
                DB::transaction(fn() => $this->addTicket($ticket, $it));
            }
        }

        $this->addSignIns();
    }

    // steps: [new status, note]. messages: [from IT, text, internal note]
    private function tickets(): array
    {
        return [
            [
                'subject' => 'Cannot save an event with a picture', 'category' => 'upload', 'priority' => 'critical', 'module' => 'events', 'by' => 'leader', 'days' => 1,
                'description' => "I add a new event with a picture and press Save.\nThen I only see a white page.",
                'steps' => [['acknowledged', 'Assigned to IT User.'], ['in_progress', null]],
                'messages' => [
                    [true, 'Thank you for telling us! How big is the picture?', false],
                    [false, 'It is about 8 MB, from my phone.', false],
                    [true, 'The picture is bigger than the upload limit. Check the settings of the server.', true],
                ],
            ],
            [
                'subject' => 'The finance report opens slowly', 'category' => 'performance', 'priority' => 'medium', 'module' => 'finance', 'by' => 'staff', 'days' => 0,
                'description' => 'The report of the whole year needs almost one minute to open.', 'steps' => [], 'messages' => [],
            ],
            [
                'subject' => 'A member did not get the reset email', 'category' => 'email', 'priority' => 'high', 'module' => 'accounts', 'by' => 'pastor', 'days' => 3,
                'description' => 'A member asked for a new password two times, but no email arrived.',
                'steps' => [['acknowledged', 'Assigned to IT User.'], ['waiting', 'Did the member look in the spam folder?']],
                'messages' => [[true, 'We are happy to help! Did the member look in the spam folder?', false]],
            ],
            [
                'subject' => 'The song list is cut off on my phone', 'category' => 'interface', 'priority' => 'low', 'module' => 'music', 'by' => 'music', 'days' => 6,
                'description' => 'I cannot see the last song on a small phone.',
                'steps' => [['acknowledged', 'Assigned to IT User.'], ['in_progress', null], ['resolved', 'The list now fits on small phones.']],
                'messages' => [[true, 'It should be fixed now. Could you please try it again?', false]],
            ],
            [
                'subject' => 'I could not sign in after changing my password', 'category' => 'login', 'priority' => 'high', 'module' => 'accounts', 'by' => 'ushering', 'days' => 12,
                'description' => 'The website says that my password is wrong.',
                'steps' => [['acknowledged', 'Assigned to IT User.'], ['in_progress', null], ['resolved', 'The password was reset by email.'], ['closed', 'It works now, thank you!']],
                'messages' => [
                    [true, 'Please use "Forgot password" to make a new one. We are here if you need help.', false],
                    [false, 'That worked. Thank you so much!', false],
                ],
            ],
            [
                'subject' => 'Error page when opening the seating plan', 'category' => 'error', 'priority' => 'critical', 'module' => 'ushering', 'by' => 'ushering', 'days' => 0,
                'description' => 'The seating plan for Sunday shows an error page.', 'steps' => [['acknowledged', 'Assigned to IT User.']], 'messages' => [],
            ],
        ];
    }

    private function addTicket(array $data, User $it): void
    {
        $creator = User::firstWhere('email', "{$data['by']}@example.com") ?? $it;
        $time = CarbonImmutable::now()->subDays($data['days'])->subHours(3);
        $statuses = array_column($data['steps'], 0);

        $ticket = new SupportTicket([
            'subject' => $data['subject'], 'category' => $data['category'], 'priority' => $data['priority'],
            'affected_module' => $data['module'], 'description' => $data['description'],
        ]);
        $ticket->forceFill(['created_by' => $creator->id, 'created_at' => $time])->save();
        $this->addHistory($ticket, null, 'open', null, $creator, $time);

        $before = 'open';
        $at = $time;

        foreach ($data['steps'] as [$status, $note]) {
            $at = $at->addMinutes(20);
            // The person who reported the problem closes the ticket
            $this->addHistory($ticket, $before, $status, $note, $status === 'closed' ? $creator : $it, $at);
            $ticket->forceFill(match ($status) {
                'resolved' => ['resolved_at' => $at],
                'closed' => ['closed_at' => $at],
                default => [],
            });
            $before = $status;
        }

        $sent = $time->addMinutes(25);

        foreach ($data['messages'] as [$fromIt, $text, $internal]) {
            $ticket->messages()->make()->forceFill([
                'message' => $text, 'visibility' => $internal ? 'internal' : 'public',
                'sender_id' => $fromIt ? $it->id : $creator->id, 'created_at' => $sent, 'updated_at' => $sent,
            ])->save();
            $sent = $sent->addMinutes(5);
        }

        $ticket->timestamps = false;
        $ticket->forceFill(['status' => $before, 'assigned_to' => $statuses ? $it->id : null, 'updated_at' => $at])->save();
    }

    private function addHistory(SupportTicket $ticket, ?string $old, string $new, ?string $note, User $by, CarbonImmutable $at): void
    {
        $ticket->histories()->make()->forceFill([
            'old_status' => $old, 'new_status' => $new, 'remarks' => $note, 'changed_by' => $by->id, 'created_at' => $at,
        ])->save();
    }

    // The activity log cannot be changed or deleted later, so these are added only once
    private function addSignIns(): void
    {
        // An internet address that is only for examples
        $address = '192.0.2.10';

        if (AuditLog::where('ip_address', $address)->exists()) {
            return;
        }

        $lines = [
            // email, action, device, hours ago
            ['leader', 'login', 'Chrome on Windows', 150],
            ['ushering', 'login.failed', 'Safari on iPhone', 98],
            ['ushering', 'login.failed', 'Safari on iPhone', 97],
            ['ushering', 'login.locked', 'Safari on iPhone', 96],
            ['ushering', 'password.reset', 'Safari on iPhone', 95],
            ['ushering', 'login', 'Safari on iPhone', 94],
            ['staff', 'login', 'Edge on Windows', 50],
            ['staff', 'logout', 'Edge on Windows', 48],
            ['music', 'login', 'Chrome on Android', 26],
            ['pastor', 'login', 'Safari on iPad', 5],
            ['leader', 'login.failed', 'Chrome on Windows', 2],
            ['leader', 'login', 'Chrome on Windows', 1],
        ];

        foreach ($lines as [$name, $action, $device, $hours]) {
            $user = User::firstWhere('email', "{$name}@example.com");

            if (!$user) {
                continue;
            }

            // Nobody is signed in yet when a sign-in fails
            $signedIn = !in_array($action, ['login.failed', 'login.locked'], true);

            AuditLog::create([
                'action' => $action,
                'user_id' => $signedIn ? $user->id : null,
                'role' => $signedIn ? $user->roletype : null,
                'subject_type' => 'User',
                'subject_id' => $user->id,
                'details' => ['device' => $device],
                'ip_address' => $address,
                'created_at' => now()->subHours($hours),
            ]);
        }
    }
}
