<?php

namespace Tests\Support;

use App\Models\Staff\Ministry;
use Illuminate\Http\UploadedFile;

// Every form of the site, filled in the way a person would
class Forms
{
    public static function all(World $w): array
    {
        $day = fn(int $days, string $time = '10:00') => now()->addDays($days)->format('Y-m-d') . 'T' . $time;
        $picture = fn() => UploadedFile::fake()->image('photo.jpg', 30, 30);
        $code = uniqid();

        $churchEvent = [
            'name' => 'Picnic', 'short_description' => 'Short', 'description' => 'Long', 'start_at' => $day(9), 'ends_at' => $day(9, '12:00'), 'location' => 'Park',
        ];
        $details = [
            'audience' => 'All', 'speaker' => 'Pastor', 'program' => 'Song', 'reminders' => 'Water', 'fee' => '50.50', 'capacity' => '20',
            'join_until' => $day(7), 'contact_person' => 'Ana', 'contact_number' => '0917',
        ];
        $lesson = [
            'category' => $w->pepsolCategory->id, 'type' => $w->pepsolType->id, 'pepsol_name_id' => $w->pepsolName->id, 'pepsol_topic_id' => $w->topic->id,
            'status' => 'published', 'description' => 'About', 'guidelines' => 'Read', 'orientation' => 'Start', 'lesson_title' => 'New lesson',
            'lesson_subtitle' => 'Sub', 'lesson_summary' => 'Sum',
        ];
        $block = fn() => ['block_type' => 'paragraph', 'content' => 'Text', 'reference' => 'John 3:16', 'sort_order' => 1];
        $question = [
            'question_text' => 'Who?', 'explanation' => 'Because', 'reference' => 'John 1', 'points' => 1, 'sort_order' => 1,
            'options' => [['option_text' => 'A', 'is_correct' => 1, 'sort_order' => 1], ['option_text' => 'B', 'is_correct' => 0, 'sort_order' => 2]],
        ];
        $quiz = [
            'pepsol_lesson_id' => $w->lesson->id, 'title' => 'Quiz two', 'description' => 'D', 'instructions' => 'I', 'passing_score' => 50,
            'allow_retake' => 1, 'max_attempts' => 3, 'status' => 'published', 'questions' => [$question],
        ];
        $place = ['department_id' => $w->department->id, 'leader_id' => $w->leader->id, 'ministry_id' => $w->ministry->id, 'position_id' => $w->position->id];
        $revenue = ['collection_date' => now()->toDateString(), 'revenue_type_id' => $w->revenueType->id, 'beneficiary' => 'pastor', 'payment_method' => 'online'];
        $count = ['date' => now()->toDateString(), 'revenue_type_id' => $w->revenueType->id, 'bill_1000' => 2, 'coin_5' => 3, 'centimo_25' => 1];
        $expense = ['name' => 'Water', 'description' => 'Bill', 'amount' => '99.99', 'category_id' => $w->category->id, 'date' => now()->toDateString(), 'paid' => 'online'];
        $praise = [
            'name' => 'Night', 'starts_at' => $day(20), 'ends_at' => $day(20, '12:00'), 'location' => 'Hall', 'notes' => 'N', 'event_id' => $w->churchEvent->id,
            'team' => ['drums' => $w->users['MUSIC']->id],
            'practices' => [['date' => now()->addDays(15)->toDateString(), 'from' => '18:00', 'to' => '19:00', 'location' => 'Room']],
            'songs' => [['title' => 'New song', 'artist' => 'Band', 'link' => 'https://example.com/a', 'song_key' => 'G', 'notes' => 'Slow']],
        ];
        $practice = ['starts_at' => $day(2), 'ends_at' => $day(2, '12:00'), 'location' => 'Room', 'notes' => 'N', 'music_event_id' => $w->service->id];
        $seats = [
            'name' => 'Plan', 'event_id' => $w->churchEvent->id, 'starts_at' => $day(30), 'ends_at' => $day(30, '12:00'), 'setup' => 'regular', 'notes' => 'N',
            'sections' => ['main' => [['row_count' => 2, 'left_seats' => 3, 'left_gap' => 1, 'middle_seats' => 0, 'right_gap' => 0, 'right_seats' => 3]]],
            'facilitators' => [['user_id' => $w->users['USHERING']->id, 'duty' => 'Door', 'time_from' => '09:00', 'time_to' => '10:00']],
        ];
        $kids = [
            'name' => 'Camp', 'description' => 'D', 'starts_at' => $day(12), 'ends_at' => $day(12, '12:00'), 'location' => 'Hall', 'min_age' => 3, 'max_age' => 12,
            'capacity' => 30, 'is_open' => 1,
        ];
        $child = [
            'name' => 'Leo', 'birthdate' => now()->subYears(7)->toDateString(), 'medical_notes' => 'None', 'emergency_contact' => 'Papa', 'emergency_number' => '0918',
            'health_consent' => 1,
        ];
        $duty = ['event_id' => $w->churchEvent->id, 'user_id' => $w->users['MEDIA']->id, 'duty' => 'Sound', 'notes' => 'N'];
        $mediaTask = ['title' => 'Edit', 'description' => 'D', 'event_id' => $w->churchEvent->id, 'user_id' => $w->users['MEDIA']->id, 'due_at' => $day(3), 'status' => 'open'];
        $fix = ['title' => 'Paint', 'location' => 'Hall', 'description' => 'D', 'priority' => 'urgent', 'due_at' => $day(3)];
        $member = $w->users['MEMBER'];
        $quizPath = "/{$w->pepsolName->id}/lesson/{$w->lesson->id}/quiz/{$w->quiz->id}";

        $forms = [
            'contact' => ['POST', '/contact', ['message' => 'Hello']],
            'member privacy request' => ['POST', '/data-privacy-requests', ['type' => 'access', 'details' => 'Please show me my data.']],
            'staff password' => ['PUT', '/security/password', ['current_password' => 'password', 'password' => 'NewSecret123!', 'password_confirmation' => 'NewSecret123!']],
            'staff two-step' => ['POST', '/security/two-factor', ['confirm_password' => 'password']],
            'member profile' => ['PUT', "/member/profiles/{$member->id}", ['name' => 'New Name', 'pepsol_type_id' => $w->pepsolType->id, 'profile_image' => $picture()] + $place],
            'member password' => ['PUT', '/member/password', ['current_password' => 'password', 'password' => 'NewSecret123!', 'password_confirmation' => 'NewSecret123!']],
            'member application' => ['POST', '/member/ministry-application', [
                'ministry_id' => Ministry::forRole('MUSIC')->id, 'part' => 'Drums', 'contact_number' => '0917', 'reason' => 'R', 'experience' => 'E',
            ]],
            'member child registration' => ['POST', "/member/posterity/events/{$w->kids->id}/register", $child],
            'member child' => ['PUT', "/member/posterity/children/{$w->child->id}", $child],
            'member task' => ['PUT', "/member/ministry-tasks/media/{$w->mediaTask->id}", ['status' => 'done']],

            'leader image' => ['POST', '/leader/images', ['type' => 'background', 'name' => 'Sky', 'is_active' => 1, 'path' => $picture()]],
            'leader image edit' => ['PUT', "/leader/images/{$w->image->id}", ['type' => 'logo', 'name' => 'Logo two', 'is_active' => 1, 'path' => $picture()]],
            'leader event' => ['POST', '/leader/events', $churchEvent + $details + ['image_path' => $picture()]],
            'leader event edit' => ['PUT', "/leader/events/{$w->churchEvent->id}", $churchEvent + $details + ['image_path' => $picture()]],
            'leader event details' => ['PUT', "/leader/event-details/{$w->churchEvent->id}", ['join_until' => $day(2)] + $details],
            'leader pepsol category' => ['POST', '/leader/pepsol-categories', ['name' => 'Two', 'code' => $code]],
            'leader pepsol category edit' => ['PUT', "/leader/pepsol-categories/{$w->pepsolCategory->id}", ['name' => 'Two', 'code' => $code . 'b']],
            'leader pepsol type' => ['POST', '/leader/pepsol-types', ['name' => 'Two', 'code' => $code]],
            'leader pepsol type edit' => ['PUT', "/leader/pepsol-types/{$w->pepsolType->id}", ['name' => 'Two', 'code' => $code . 'b']],
            'leader pepsol name' => ['POST', '/leader/pepsol-names', ['name' => 'Send', 'code' => $code, 'image' => $picture()]],
            'leader pepsol name edit' => ['PUT', "/leader/pepsol-names/{$w->pepsolName->id}", ['name' => 'Send two', 'code' => $code . 'b', 'image' => $picture()]],
            'leader lesson' => ['POST', '/leader/pepsol', $lesson + ['lesson_cover' => $picture(), 'parts' => [['part_key' => 'body', 'blocks' => [$block()]]]]],
            'leader lesson edit' => ['PUT', "/leader/pepsol/{$w->pepsol->id}", $lesson + ['lesson_id' => $w->lesson->id, 'new_parts' => [['part_key' => 'end', 'blocks' => [$block()]]]]],
            'leader quiz' => ['POST', '/leader/pepsol-quiz', $quiz],
            'leader quiz edit' => ['PUT', "/leader/pepsol-quiz/{$w->quiz->id}", $quiz],
            'leader reply' => ['POST', "/leader/contacts/send-reply/{$w->contact->id}", ['reply_message' => 'Thank you for writing to us.']],
            'leader user edit' => ['PUT', "/leader/users/{$member->id}", $place],
            'leader leader' => ['POST', '/leader/leaders', ['name' => 'Lito', 'nickname' => 'Li', 'cell_name' => 'Joy']],
            'leader leader edit' => ['PUT', "/leader/leaders/{$w->leader->id}", ['name' => 'Lito', 'nickname' => 'Li', 'cell_name' => 'Joy']],
            'leader department' => ['POST', '/leader/departments', ['name' => 'Adults']],
            'leader department edit' => ['PUT', "/leader/departments/{$w->department->id}", ['name' => 'Young']],
            'leader ministry' => ['POST', '/leader/ministries', ['name' => 'Prayer']],
            'leader ministry edit' => ['PUT', "/leader/ministries/{$w->ministry->id}", ['name' => 'Money']],
            'leader position' => ['POST', '/leader/positions', ['name' => 'Clerk']],
            'leader position edit' => ['PUT', "/leader/positions/{$w->position->id}", ['name' => 'Cashier']],

            'pastor user' => ['POST', '/pastor/users', $place + [
                'roletype' => 'STAFF', 'name' => 'New Staff', 'email' => $code . '@example.com', 'password' => 'Secret123!', 'password_confirmation' => 'Secret123!', 'current_password' => 'password',
            ]],
            'pastor user edit' => ['PUT', "/pastor/users/{$member->id}", $place + ['roletype' => 'MEMBER', 'name' => 'Edited', 'email' => $code . 'b@example.com', 'current_password' => 'password']],
            'it privacy request' => ['PUT', "/it/privacy-requests/{$w->privacyRequest->id}", ['status' => 'completed', 'notes' => 'Sent a copy.']],

            'staff revenue type' => ['POST', '/staff/revenue-types', ['name' => 'Offering']],
            'staff revenue type edit' => ['PUT', "/staff/revenue-types/{$w->revenueType->id}", ['name' => 'Tithe']],
            'staff revenue' => ['POST', '/staff/revenues', $revenue + ['revenues' => [['name' => 'juan', 'amount' => '100.50'], ['name' => '', 'amount' => '20']]]],
            'staff revenue edit' => ['PUT', "/staff/revenues/{$w->revenue->id}", $revenue + ['name' => 'Juan', 'amount' => '75.25']],
            'staff expense category' => ['POST', '/staff/expense-category', ['name' => 'Two', 'code' => $code]],
            'staff expense category edit' => ['PUT', "/staff/expense-category/{$w->expenseCategory->id}", ['name' => 'Two', 'code' => $code . 'b']],
            'staff category' => ['POST', '/staff/categories', ['name' => 'Two', 'code' => $code, 'type' => 'expenses']],
            'staff category edit' => ['PUT', "/staff/categories/{$w->category->id}", ['name' => 'Two', 'code' => $code . 'b', 'type' => 'funds']],
            'staff expense' => ['POST', '/staff/expenses', $expense],
            'staff expense edit' => ['PUT', "/staff/expenses/{$w->expense->id}", $expense],
            'staff signature' => ['POST', '/staff/signatures', ['name' => 'Cora', 'label' => 'Noted by', 'position_id' => $w->position->id, 'is_active' => 1]],
            'staff signature edit' => ['PUT', "/staff/signatures/{$w->signature->id}", ['name' => 'Cora', 'label' => 'Noted by', 'position_id' => $w->position->id]],
            'staff cash count' => ['POST', '/staff/revenue-cash-counts', $count],
            'staff cash count edit' => ['PUT', "/staff/revenue-cash-counts/{$w->cashCount->id}", $count],
            'staff profile' => ['PUT', "/profile/{$w->users['STAFF']->id}", $place + ['profile_image' => $picture()]],

            'music event' => ['POST', '/music/events', $praise],
            'music event edit' => ['PUT', "/music/events/{$w->service->id}", $praise],
            'music lineup' => ['PUT', "/music/events/{$w->service->id}/lineup", ['songs' => $praise['songs']]],
            'music assignment' => ['POST', "/music/events/{$w->service->id}/assignments", ['user_id' => $w->users['MUSIC']->id, 'part' => 'Singer']],
            'music practice' => ['POST', '/music/practices', $practice],
            'music practice edit' => ['PUT', "/music/practices/{$w->musicPractice->id}", $practice],
            'music attendance' => ['PUT', "/music/practices/{$w->musicPractice->id}/attendance", ['attendance' => [$w->users['MUSIC']->id => 'present']]],

            'dance assignment' => ['POST', "/dance/events/{$w->service->id}/assignments", [
                'people' => [$w->users['DANCE']->id], 'choreography' => 'Turn', 'video_link' => 'https://example.com/v',
            ]],
            'dance assignment edit' => ['PUT', "/dance/assignments/{$w->danceAssignment->id}", [
                'music_lineup_id' => $w->line->id, 'choreography' => 'Turn', 'video_link' => 'https://example.com/v',
            ]],
            'dance practice' => ['POST', '/dance/practices', $practice],
            'dance practice edit' => ['PUT', "/dance/practices/{$w->dancePractice->id}", $practice],
            'dance attendance' => ['PUT', "/dance/practices/{$w->dancePractice->id}/attendance", ['attendance' => [$w->users['DANCE']->id => 'excused']]],

            'media assignment' => ['POST', '/media/assignments', $duty],
            'media assignment edit' => ['PUT', "/media/assignments/{$w->mediaAssignment->id}", $duty],
            'media task' => ['POST', '/media/tasks', $mediaTask],
            'media task edit' => ['PUT', "/media/tasks/{$w->mediaTask->id}", $mediaTask],

            'maintenance task' => ['POST', '/maintenance/tasks', $fix],
            'maintenance task edit' => ['PUT', "/maintenance/tasks/{$w->maintenanceTask->id}", $fix + ['status' => 'in_progress']],
            'maintenance people' => ['PUT', "/maintenance/tasks/{$w->maintenanceTask->id}/assignments", ['people' => [$w->users['MAINTENANCE']->id]]],

            'posterity event' => ['POST', '/posterity/events', $kids],
            'posterity event edit' => ['PUT', "/posterity/events/{$w->kids->id}", $kids],
            'posterity correction' => ['PUT', "/posterity/attendance/{$w->attendance->id}", ['status' => 'present']],

            'ushering plan' => ['POST', '/ushering/seating-plans', $seats],
            'ushering plan edit' => ['PUT', "/ushering/seating-plans/{$w->plan->id}", $seats],
            'ushering seat' => ['PUT', "/seating-plans/{$w->plan->id}/seats", ['row' => 0, 'seat' => 1, 'occupied' => 1, 'version' => $w->plan->fresh()->updated_at->timestamp]],
        ];

        $forms += [
            'pastor announcement' => ['POST', '/announcements', ['title' => 'Service at nine', 'message' => 'Please come early.', 'audience' => 'all', 'important' => 1]],
            'leader ticket' => ['POST', '/support/tickets', [
                'subject' => 'Broken page', 'category' => 'error', 'priority' => 'high', 'affected_module' => 'events', 'description' => 'It is blank.', 'attachment' => $picture(),
            ]],
            'leader ticket reply' => ['POST', "/support/tickets/{$w->ticket->id}/messages", ['message' => 'Still broken', 'attachment' => $picture()]],
            'staff ticket done' => ['PUT', '/support/tickets/' . World::ticket($w->users['STAFF'], ['status' => 'resolved'])->id . '/status', ['status' => 'closed', 'remarks' => 'Thanks']],
            'it ticket' => ['PUT', "/it/tickets/{$w->ticket->id}", ['priority' => 'critical', 'assigned_to' => $w->users['IT']->id]],
            'it ticket status' => ['PUT', "/it/tickets/{$w->ticket->id}/status", ['status' => 'waiting', 'remarks' => 'Which page?']],
            'it ticket reply' => ['POST', "/it/tickets/{$w->ticket->id}/messages", ['message' => 'We are looking', 'visibility' => 'internal', 'attachment' => $picture()]],
        ];

        foreach (['ushering', 'music', 'dance', 'media', 'maintenance', 'posterity', 'staff'] as $area) {
            $application = $w->records['application' . strtoupper($area)]->id;
            $forms += [
                "{$area} openings" => ['PUT', "/{$area}/application-settings", ['is_open' => 1, 'slots' => 4, 'closes_at' => $day(9), 'message' => 'Welcome']],
                "{$area} interview" => ['PUT', "/{$area}/applications/{$application}/interview", [
                    'interview_type' => 'interview', 'interview_at' => $day(4), 'interview_place' => 'Office', 'interviewer_id' => $w->users[strtoupper($area)]->id,
                ]],
                "{$area} accept" => ['PUT', "/{$area}/applications/{$application}/accept", ['reply' => 'Welcome!']],
                "{$area} decline" => ['PUT', "/{$area}/applications/{$application}/decline", ['reply' => 'Next time.']],
            ];
        }

        return $forms;
    }

    public static function role(string $name): string
    {
        $area = strtoupper(explode(' ', $name)[0]);

        return $area === 'CONTACT' ? 'MEMBER' : $area;
    }

    public static function paths(array $fields, string $before = ''): array
    {
        $paths = [];

        foreach ($fields as $name => $value) {
            $paths[] = $before . $name;

            if (is_array($value)) {
                $paths = [...$paths, ...self::paths($value, "{$before}{$name}.")];
            }
        }

        return $paths;
    }
}
