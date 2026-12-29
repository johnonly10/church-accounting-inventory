<?php

namespace Tests\Support;

use App\Models\Dance\DancePractice;
use App\Models\IT\SupportTicket;
use App\Models\IT\SupportTicketAttachment;
use App\Models\Leader\Contact;
use App\Models\Leader\Event;
use App\Models\Leader\Image;
use App\Models\Leader\Pepsol;
use App\Models\Leader\PepsolCategory;
use App\Models\Leader\PepsolName;
use App\Models\Leader\PepsolQuiz;
use App\Models\Leader\PepsolTopic;
use App\Models\Leader\PepsolType;
use App\Models\Maintenance\MaintenanceTask;
use App\Models\Media\MediaAssignment;
use App\Models\Media\MediaTask;
use App\Models\Member\PepsolCertificate;
use App\Models\Member\PepsolUserQuizAttempt;
use App\Models\Music\MusicEvent;
use App\Models\Music\MusicPractice;
use App\Models\Music\Song;
use App\Models\Posterity\PosterityEvent;
use App\Models\Posterity\PosterityParticipant;
use App\Models\Privacy\PrivacyRequest;
use App\Models\Shared\MinistryApplication;
use App\Models\Shared\MinistryOpening;
use App\Models\Staff\Category;
use App\Models\Staff\Department;
use App\Models\Staff\Expense;
use App\Models\Staff\ExpenseCategory;
use App\Models\Staff\Leader;
use App\Models\Staff\Ministry;
use App\Models\Staff\Position;
use App\Models\Staff\Revenue;
use App\Models\Staff\RevenueCashCount;
use App\Models\Staff\RevenueCollection;
use App\Models\Staff\RevenueType;
use App\Models\Staff\Signature;
use App\Models\Ushering\SeatingPlan;
use App\Models\User;
use App\Notifications\SiteNotification;
use App\Support\Notice;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Storage;

// One of everything on the site, so every page has something to show
class World
{
    /** @var array<string, User> one person for each role */
    public array $users = [];

    /** @var array<string, mixed> the records by name */
    public array $records = [];

    public static function make(): self
    {
        $world = new self;

        foreach (array_keys(User::getRoleOptions()) as $role) {
            $world->users[$role] = self::user($role);
        }

        $world->office();
        $world->lessons();
        $world->ministries();
        $world->support();

        return $world;
    }

    public static function user(string $role = 'MEMBER', array $data = []): User
    {
        return User::factory()->create($data + ['roletype' => $role]);
    }

    public function __get(string $name): mixed
    {
        return $this->records[$name];
    }

    private function office(): void
    {
        $type = RevenueType::create(['name' => 'Tithes']);
        $collection = RevenueCollection::create(['collection_date' => today()->toDateString()]);
        $category = Category::create(['name' => 'Supplies', 'code' => '601', 'type' => 'expenses']);
        $position = Position::create(['name' => 'Treasurer']);

        $this->records += [
            'department' => Department::create(['name' => 'Youth']),
            'leader' => Leader::create(['name' => 'Ana Cruz', 'nickname' => 'Ana', 'cell_name' => 'Hope']),
            'position' => $position,
            // One that people choose themselves, without an application
            'ministry' => Ministry::create(['name' => 'Prayer Ministry']),
            'signature' => Signature::create(['name' => 'Ben Reyes', 'label' => 'Prepared by', 'position_id' => $position->id, 'is_active' => true]),
            'revenueType' => $type,
            'revenue' => Revenue::create([
                'revenue_collection_id' => $collection->id, 'revenue_type_id' => $type->id, 'name' => 'Giver',
                'payment_method' => 'cash', 'beneficiary' => 'general', 'amount' => 500.25,
            ]),
            'cashCount' => RevenueCashCount::create(['date' => today()->toDateString(), 'revenue_type_id' => $type->id, 'bill_500' => 1]),
            'category' => $category,
            'expenseCategory' => ExpenseCategory::create(['name' => 'Old', 'code' => 'OLD']),
            'expense' => Expense::create(['category_id' => $category->id, 'name' => 'Paper', 'amount' => 120.5, 'date' => today()->toDateString(), 'paid' => 'cash']),
            'image' => Image::create(['type' => 'logo', 'name' => 'Logo', 'path' => 'Images/none.png', 'is_active' => true]),
            'privacyRequest' => PrivacyRequest::create([
                'reference' => 'DPR-1', 'type' => 'access', 'status' => 'new', 'name' => 'Guest', 'email' => 'guest@example.com', 'details' => 'Show me my data', 'confirmed_at' => now(),
            ]),
            'contact' => Contact::create(['name' => 'Guest', 'email' => 'guest@example.com', 'message' => 'Hello']),
            'churchEvent' => self::event(),
        ];
    }

    public static function event(array $data = []): Event
    {
        return Event::create($data + [
            'name' => 'Family Day', 'slug' => 'family-day-' . uniqid(), 'short_description' => 'Together', 'description' => 'A day together.',
            'image_path' => 'Images/none.png', 'location' => 'Main Hall',
            'start_at' => now()->addWeek(), 'ends_at' => now()->addWeek()->addHours(2),
        ]);
    }

    private function lessons(): void
    {
        $category = PepsolCategory::create(['name' => 'Basic', 'code' => 'B-1']);
        $type = PepsolType::create(['name' => 'School of Leaders', 'code' => 'SOL']);
        $name = PepsolName::create(['name' => 'Consolidate', 'code' => 'CON-1', 'image' => 'none.png']);
        $topic = PepsolTopic::create(['name' => 'Salvation']);
        $pepsol = Pepsol::create([
            'pepsol_category_id' => $category->id, 'pepsol_type_id' => $type->id, 'created_by' => $this->users['LEADER']->id, 'status' => 'published',
        ]);
        $lesson = $pepsol->lessons()->create(['pepsol_name_id' => $name->id, 'pepsol_topic_id' => $topic->id, 'title' => 'Lesson one']);
        $lesson->parts()->create(['part_key' => 'body'])->blocks()->create(['block_type' => 'paragraph', 'content' => 'Text', 'sort_order' => 1]);
        $quiz = self::quiz($lesson->id);
        $attempt = PepsolUserQuizAttempt::create([
            'user_id' => $this->users['MEMBER']->id, 'pepsol_quiz_id' => $quiz->id, 'attempt_number' => 1, 'score' => 1, 'total_points' => 1,
            'percentage' => 100, 'passed' => true, 'started_at' => now(), 'completed_at' => now(), 'status' => 'completed',
        ]);

        $this->records += [
            'pepsolCategory' => $category, 'pepsolType' => $type, 'pepsolName' => $name, 'topic' => $topic, 'pepsol' => $pepsol,
            'lesson' => $lesson, 'quiz' => $quiz, 'attempt' => $attempt,
            'certificate' => PepsolCertificate::create([
                'user_id' => $this->users['MEMBER']->id, 'pepsol_id' => $pepsol->id, 'name' => 'Consolidate', 'earned_at' => now(),
            ]),
        ];
    }

    // A published quiz with one question. The first option is the right one
    public static function quiz(int $lesson, array $data = []): PepsolQuiz
    {
        $quiz = PepsolQuiz::create($data + [
            'pepsol_lesson_id' => $lesson, 'title' => 'Quiz one', 'passing_score' => 50, 'allow_retake' => true, 'max_attempts' => 3, 'status' => 'published',
        ]);
        $question = $quiz->questions()->create(['question_text' => 'Who?', 'points' => 1, 'sort_order' => 1]);
        $question->options()->create(['option_text' => 'Right', 'is_correct' => true, 'sort_order' => 1]);
        $question->options()->create(['option_text' => 'Wrong', 'is_correct' => false, 'sort_order' => 2]);

        return $quiz;
    }

    private function ministries(): void
    {
        $time = ['starts_at' => now()->addDays(3), 'ends_at' => now()->addDays(3)->addHours(2), 'location' => 'Main Hall'];
        $service = MusicEvent::create($time + ['name' => 'Evening Praise']);
        $line = $service->lineup()->create(['song_id' => Song::create(['title' => 'Grace'])->id, 'position' => 1]);
        $task = MaintenanceTask::create(['title' => 'Fix the door']);
        $task->assignments()->create(['user_id' => $this->users['MAINTENANCE']->id]);

        $plan = SeatingPlan::create(['name' => 'Evening', 'setup' => 'regular', 'starts_at' => now()->addDays(3), 'ends_at' => now()->addDays(3)->addHours(2)]);
        $plan->rows()->create(['section' => 'main', 'row_count' => 2, 'left_seats' => 3, 'left_gap' => 1, 'right_seats' => 3]);
        $plan->facilitators()->create(['user_id' => $this->users['MEMBER']->id, 'duty' => 'Door']);

        $kids = PosterityEvent::create($time + ['name' => 'Kids Day', 'is_open' => true]);
        $child = PosterityParticipant::create([
            'guardian_id' => $this->users['MEMBER']->id, 'name' => 'Mia', 'birthdate' => now()->subYears(8)->toDateString(),
            'emergency_contact' => 'Mama', 'emergency_number' => '0917',
        ]);
        $registration = $kids->registrations()->create(['posterity_participant_id' => $child->id, 'status' => 'registered']);
        $consent = $registration->consent()->create([
            'user_id' => $this->users['MEMBER']->id, 'signed_name' => 'Mama', 'relationship' => 'Mother', 'statement' => 'Yes', 'signed_at' => now(),
        ]);
        $attendance = $registration->attendance()->create(['status' => 'present', 'marked_by' => $this->users['POSTERITY']->id]);

        $this->records += [
            'service' => $service, 'line' => $line,
            'musicAssignment' => $service->assignments()->create(['user_id' => $this->users['MUSIC']->id, 'part' => 'Drums']),
            'danceAssignment' => $service->danceAssignments()->create(['user_id' => $this->users['DANCE']->id, 'music_lineup_id' => $line->id]),
            'musicPractice' => MusicPractice::create($time + ['music_event_id' => $service->id]),
            'dancePractice' => DancePractice::create($time + ['music_event_id' => $service->id]),
            'mediaAssignment' => MediaAssignment::create(['music_event_id' => $service->id, 'user_id' => $this->users['MEDIA']->id, 'duty' => 'Camera']),
            'mediaTask' => MediaTask::create(['title' => 'Slides', 'user_id' => $this->users['MEMBER']->id]),
            'maintenanceTask' => $task, 'plan' => $plan, 'kids' => $kids, 'child' => $child, 'registration' => $registration,
            'consent' => $consent, 'attendance' => $attendance,
            'notification' => $attendance->notifications()->create(['user_id' => $this->users['MEMBER']->id, 'attendance_status' => 'present', 'state' => 'failed']),
        ];

        foreach (Ministry::APPLICATION_ROLES as $role) {
            $ministry = Ministry::forRole($role);
            MinistryOpening::create(['ministry_id' => $ministry->id, 'is_open' => true, 'slots' => 2]);
            $this->records['application' . $role] = MinistryApplication::create([
                'ministry_id' => $ministry->id, 'user_id' => self::user()->id, 'contact_number' => '0917', 'reason' => 'To serve',
            ]);
        }
    }

    private function support(): void
    {
        Storage::fake(SupportTicketAttachment::DISK);
        $ticket = self::ticket($this->users['LEADER']);
        $this->records += ['ticket' => $ticket, 'attachment' => self::attachment($ticket)];
    }

    public static function ticket(User $creator, array $data = []): SupportTicket
    {
        $ticket = new SupportTicket(['subject' => 'Cannot save', 'category' => 'bug', 'description' => 'It does not save.', 'affected_module' => 'events']);
        $ticket->forceFill(['created_by' => $creator->id] + $data)->save();

        return $ticket;
    }

    public static function attachment(SupportTicket $ticket, array $data = []): SupportTicketAttachment
    {
        Storage::disk(SupportTicketAttachment::DISK)->put('support-tickets/screen.png', 'picture');

        return $ticket->attachments()->create($data + [
            'file_path' => 'support-tickets/screen.png', 'original_filename' => 'screen.png', 'mime_type' => 'image/png', 'file_size' => 7,
        ]);
    }

    // People only open their own tickets, so everyone gets one
    private function ownTicket(): SupportTicket
    {
        return auth()->user()?->can('tickets.create')
            ? SupportTicket::firstWhere('created_by', auth()->id()) ?? self::ticket(auth()->user())
            : $this->records['ticket'];
    }

    // The address of a route, with a real record in every {place}
    public function url(string $uri): string
    {
        $area = explode('/', $uri)[0];

        return '/' . ltrim(preg_replace_callback('/\{(\w+)(?::(\w+))?\??\}/', fn($match) => $this->parameter($match[1], $area, $uri), $uri), '/');
    }

    private function parameter(string $name, string $area, string $uri): string|int
    {
        $record = match ($name) {
            'id' => $this->idFor($uri),
            'event' => match ($area) {
                'music', 'dance' => $this->service,
                'posterity', 'member' => $this->kids,
                default => $this->churchEvent,
            },
            'assignment' => $this->records[$area . 'Assignment'],
            'practice' => $this->records[$area . 'Practice'],
            'task' => $area === 'media' ? $this->mediaTask : $this->maintenanceTask,
            'application' => $this->records['application' . strtoupper($area)],
            'member', 'user', 'profile' => $this->users['MEMBER'],
            'pepsol_name' => $this->pepsolName,
            'pepsol_quiz' => $this->quiz,
            'pepsol_result' => $this->attempt,
            'seatingPlan' => $this->plan,
            'participant' => $this->child,
            'revenueCashCounts', 'revenue_cash_count' => $this->cashCount,
            'token' => 'token',
            'notice' => $this->notice(),
            'ticket' => $area === 'support' ? $this->ownTicket() : $this->records['ticket'],
            'attachment' => $area === 'support' ? self::attachment($this->ownTicket()) : $this->records['attachment'],
            default => $this->records[lcfirst(str_replace('_', '', ucwords($name, '_')))],
        };

        if ($name === 'profile' && $area === 'profile') {
            return auth()->id() ?? $record->id;
        }

        return match (true) {
            is_string($record) => $record,
            $uri === "events/{event}" || str_starts_with($uri, 'events/') => $record->slug,
            default => $record->getKey(),
        };
    }

    // A notification of whoever is signed in
    private function notice(): DatabaseNotification
    {
        return self::notify(auth()->user() ?? $this->users['MEMBER']);
    }

    public static function notify(User $user, array $data = []): DatabaseNotification
    {
        $notice = new Notice(...$data + ['category' => 'account', 'title' => 'Hello', 'message' => 'Some news', 'url' => '/events']);
        $user->notifyNow(new SiteNotification($notice));

        return $user->notifications()->latest('created_at')->orderByDesc('id')->get()->firstWhere('data.title', $notice->title);
    }

    private function idFor(string $uri): mixed
    {
        foreach ([
            'contacts' => 'contact', 'pepsol-categories' => 'pepsolCategory', 'pepsol-types' => 'pepsolType', 'events' => 'churchEvent',
            'leaders' => 'leader', 'departments' => 'department', 'ministries' => 'ministry', 'positions' => 'position', 'seating-plans' => 'plan',
            'revenue-type' => 'revenueType', 'revenues' => 'revenue', 'expense-category' => 'expenseCategory', 'category' => 'category',
            'expense' => 'expense', 'signatures' => 'signature', 'revenueCashCounts' => 'cashCount', 'ministry-tasks' => 'mediaTask',
        ] as $part => $record) {
            if (str_contains($uri, "/{$part}/")) {
                return $this->records[$record];
            }
        }

        throw new \LogicException("No record for {$uri}");
    }
}
