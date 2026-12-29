<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Tests\Support\World;

// Nothing a visitor sends may crash a page. An answer of 500 or higher is a crash
beforeEach(function () {
    $this->world = World::make();

    // Send a request as someone who may use the route, and return the crash, if any
    $this->crash = function (string $method, $route, string $url, array $data = []) {
        $role = rolesFor($route)[0] ?? 'MEMBER';
        $this->flushSession();
        $response = $this->actingAs($this->world->users[$role]->fresh() ?? $this->world->users[$role])->call($method, $url, $data);

        return $response->getStatusCode() >= 500
            ? "{$method} {$url} as {$role}: " . str($response->exception?->getMessage())->squish()->limit(260)
            : null;
    };
});

// The names of the filters on the list pages
function filters(): array
{
    return ['search', 'q', 'status', 'type', 'types', 'category', 'category_id', 'category_code', 'paid', 'passed', 'payment_method', 'beneficiary',
        'revenue_type', 'revenue_type_id', 'date_from', 'date_to', 'period', 'roletype', 'setup', 'lesson', 'sort', 'page', 'tab', 'year', 'download',
        'starts_at', 'ends_at', 'event', 'email', 'priority', 'assigned', 'order', 'action', 'show'];
}

it('opens every page with broken filters in the address', function (mixed $value) {
    $crashes = [];

    foreach (siteRoutes('GET') as $route) {
        $url = $this->world->url($route->uri());
        $crash = ($this->crash)('GET', $route, $url, array_fill_keys(filters(), $value));

        if ($crash) {
            // Find out which filter it is
            foreach (filters() as $filter) {
                if ($one = ($this->crash)('GET', $route, $url, [$filter => $value])) {
                    $crashes[] = "[{$filter}] {$one}";
                }
            }
        }
    }

    expect($crashes)->toBe([]);
})->with([
    'list' => [['x']],
    'nested list' => [[['a' => ['b' => 'c']]]],
    'text' => ['not-a-date'],
    'huge number' => ['99999999999999999999'],
    'negative number' => ['-5'],
    'quotes' => ["' OR 1=1 -- \" %_\\"],
    'broken letters' => ["\xC3\x28\0"],
]);

it('answers "not found" for records that are not there', function () {
    $wrong = [];

    foreach (['GET', 'POST', 'PUT', 'PATCH', 'DELETE'] as $method) {
        foreach (siteRoutes($method) as $route) {
            if (!str_contains($route->uri(), '{') || str_contains($route->uri(), '{token}')) {
                continue;
            }

            foreach (['999999', 'abc', '99999999999999999999999'] as $id) {
                if ($crash = ($this->crash)($method, $route, '/' . preg_replace('/\{[^}]+\}/', $id, $route->uri()))) {
                    $wrong[] = $crash;
                }
            }
        }
    }

    expect($wrong)->toBe([]);
});

// The fields of all forms, to fill each of them with the wrong thing
function fields(): array
{
    return ['name', 'code', 'type', 'email', 'password', 'password_confirmation', 'current_password', 'token', 'message', 'reply_message', 'description',
        'short_description', 'start_at', 'ends_at', 'starts_at', 'location', 'image_path', 'remove_image', 'audience', 'speaker', 'program', 'reminders', 'fee',
        'capacity', 'join_until', 'contact_person', 'contact_number', 'path', 'is_active', 'category', 'pepsol_name_id', 'pepsol_topic_id', 'status', 'lesson_title',
        'lesson_subtitle', 'lesson_cover', 'parts', 'existing_parts', 'new_parts', 'image', 'pepsol_lesson_id', 'title', 'instructions', 'passing_score', 'allow_retake',
        'max_attempts', 'questions', 'ministry_id', 'department_id', 'leader_id', 'position_id', 'pepsol_type_id', 'profile_image', 'part', 'reason', 'experience', 'answers',
        'interview_type', 'interview_at', 'interview_place', 'interviewer_id', 'reply', 'is_open', 'slots', 'closes_at', 'attendance', 'music_event_id', 'event_id', 'notes',
        'row', 'seat', 'occupied', 'version', 'amount', 'category_id', 'date', 'paid', 'nickname', 'cell_name', 'collection_date', 'revenue_type_id', 'beneficiary',
        'payment_method', 'revenues', 'bill_1000', 'coin_1', 'centimo_1', 'label', 'roletype', 'user_id', 'people', 'duty', 'due_at', 'priority', 'team', 'practices', 'songs',
        'song_key', 'music_lineup_id', 'choreography', 'video_link', 'setup', 'sections', 'facilitators', 'min_age', 'max_age', 'participant_id', 'birthdate', 'medical_notes',
        'emergency_contact', 'emergency_number', 'signed_name', 'relationship', 'agree', 'lesson_id', 'artist', 'link', 'method', 'params', 'id', 'jsonrpc',
        'subject', 'affected_module', 'attachment', 'visibility', 'remarks', 'assigned_to', 'read', 'important'];
}

it('survives forms filled with the wrong things', function (mixed $value) {
    $crashes = [];

    foreach (['POST', 'PUT', 'PATCH', 'DELETE'] as $method) {
        foreach (siteRoutes($method) as $route) {
            DB::beginTransaction();
            $crashes[] = ($this->crash)($method, $route, $this->world->url($route->uri()), $value === null ? [] : array_fill_keys(fields(), $value));
            DB::rollBack();
        }
    }

    expect(array_values(array_filter($crashes)))->toBe([]);
})->with([
    'nothing' => [null],
    'list' => [['x']],
    'nested list' => [[['x' => ['y']]]],
    'long text' => [str_repeat('a', 300)],
    'huge number' => ['99999999999999999999'],
    'negative number' => ['-1'],
    'far date' => ['99999-01-01'],
    'broken letters' => ["\xC3\x28"],
    'zero' => ['0'],
]);
