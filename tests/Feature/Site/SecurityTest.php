<?php

use App\Models\Leader\Image;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Tests\Support\World;

beforeEach(function () {
    Mail::fake();
    $this->world = World::make();
});

it('has a CSRF check on every form', function () {
    // Laravel skips this check in tests, so the guard itself is asked here.
    $open = collect(['POST', 'PUT', 'PATCH', 'DELETE'])->flatMap(fn($method) => siteRoutes($method))
        ->reject(fn($route) => in_array('web', $route->gatherMiddleware(), true) && !in_array('web', $route->excludedMiddleware(), true))
        ->map->uri()->unique()->values()->all();

    expect($open)->toBe(['mcp']);
});

it('shows typed scripts as text on every page', function () {
    $script = '<script>alert("x")</script>';
    $w = $this->world;
    $w->users['MEMBER']->update(['name' => $script]);

    foreach ($w->records as $record) {
        $fields = collect($record->getAttributes())
            ->only(['name', 'title', 'description', 'short_description', 'location', 'notes', 'message', 'reason', 'duty', 'part', 'label', 'nickname', 'cell_name', 'medical_notes', 'emergency_contact', 'signed_name', 'choreography'])
            ->map(fn() => $script)->all();
        $record->forceFill($fields)->saveQuietly();
    }

    $w->lesson->parts()->first()->blocks()->update(['content' => $script]);
    $seen = 0;
    $wrong = [];

    foreach (siteRoutes('GET') as $route) {
        $role = rolesFor($route)[0] ?? 'MEMBER';
        $this->flushSession();
        $response = $this->actingAs($w->users[$role]->fresh())->get($w->url($route->uri()));
        $html = (string) $response->getContent();

        if (str_starts_with((string) $response->headers->get('Content-Type'), 'text/html')) {
            $seen += substr_count($html, '&lt;script&gt;alert');
            if (str_contains($html, $script)) {
                $wrong[] = $route->uri();
            }
        }
    }

    expect($wrong)->toBe([])->and($seen)->toBeGreaterThan(50);
});

it('never lets people give themselves another role', function () {
    foreach (['MEMBER' => '/member/profiles/', 'STAFF' => '/profile/', 'MUSIC' => '/profile/'] as $role => $url) {
        $user = $this->world->users[$role];
        $this->actingAs($user)->put($url . $user->id, ['name' => 'New', 'roletype' => 'PASTOR', 'email' => 'taken@example.com', 'password' => 'x']);
        expect($user->fresh()->roletype)->toBe($role)->and($user->fresh()->email)->toBe($user->email);
    }

    $this->actingAs($this->world->users['LEADER'])->put("/leader/users/{$this->world->users['LEADER']->id}", ['roletype' => 'PASTOR']);
    expect($this->world->users['LEADER']->fresh()->roletype)->toBe('LEADER');
});

it('keeps members away from the records of other members', function () {
    $w = $this->world;
    $other = World::user();
    $quiz = "/{$w->pepsolName->id}/lesson/{$w->lesson->id}/quiz/{$w->quiz->id}";
    $before = $w->child->fresh()->getAttributes();

    foreach ([
        ['GET', "/member/certificates/{$w->certificate->id}"], ['GET', "/member/seating-plans/{$w->plan->id}"],
        ['GET', "/seating-plans/{$w->plan->id}/seats"], ['GET', "{$quiz}/result/{$w->attempt->id}"],
        ['PUT', "/member/posterity/children/{$w->child->id}"], ['PUT', "/member/ministry-tasks/media/{$w->mediaTask->id}"],
    ] as [$method, $url]) {
        $status = $this->actingAs($other)->call($method, $url, ['name' => 'Stolen', 'status' => 'done'])->status();
        expect([$url, in_array($status, [403, 404], true) ? 'refused' : $status])->toBe([$url, 'refused']);
    }

    // The profile pages ignore the number in the address and always use the own profile.
    $member = $w->users['MEMBER'];
    $this->get("/member/profiles/{$member->id}/edit")->assertOk()->assertDontSee($member->email);
    $this->put("/member/profiles/{$member->id}", ['name' => 'Stolen']);
    expect($member->fresh()->name)->not->toBe('Stolen');

    expect($w->child->fresh()->getAttributes())->toBe($before)->and($w->mediaTask->fresh()->status)->not->toBe('done');
});

/** A real file. The fake ones of Laravel read their kind from the name. */
function upload(string $name, string $content): UploadedFile
{
    $path = tempnam(sys_get_temp_dir(), 'up');
    file_put_contents($path, $content);

    return new UploadedFile($path, $name, null, null, true);
}

it('refuses uploads that are not a picture, or are too large', function (Closure $file) {
    $folder = public_path('Images');
    $before = count(glob("{$folder}/*") ?: []);

    $this->actingAs($this->world->users['LEADER'])->post('/leader/images', ['type' => 'logo', 'name' => 'Bad', 'path' => $file()])->assertSessionHasErrors('path');
    $user = $this->world->users['MEMBER'];
    $this->actingAs($user)->put("/member/profiles/{$user->id}", ['name' => 'Ana', 'profile_image' => $file()])->assertSessionHasErrors('profile_image');
    expect(count(glob("{$folder}/*") ?: []))->toBe($before);
})->with([
    'a script' => [fn() => upload('shell.php', '<?php echo 1;')],
    'a script called .jpg' => [fn() => upload('shell.jpg', '<?php echo 1;')],
    'an svg' => [fn() => upload('a.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>1</script></svg>')],
    'too large' => [fn() => UploadedFile::fake()->image('a.jpg')->size(3000)],
    'empty' => [fn() => upload('a.jpg', '')],
]);

it('gives a saved picture the ending of its kind, not the one in its name', function () {
    $picture = UploadedFile::fake()->image('real.png', 20, 20);
    $file = new UploadedFile($picture->getPathname(), 'photo.html', 'image/png', null, true);

    $this->actingAs($this->world->users['LEADER'])->post('/leader/images', ['type' => 'background', 'name' => 'Sky', 'path' => $file]);
    expect(Image::latest('id')->first()->path)->toEndWith('.png');
});

it('keeps the old picture when saving the new one fails', function () {
    $user = $this->world->users['LEADER'];
    $this->actingAs($user)->post('/leader/images', ['type' => 'logo', 'name' => 'One', 'is_active' => 1, 'path' => UploadedFile::fake()->image('a.png')]);
    $image = Image::latest('id')->first();
    $files = count(glob(public_path('Images/*')));

    Image::saving(fn() => throw new RuntimeException('Database is full'));
    $this->put("/leader/images/{$image->id}", ['type' => 'logo', 'name' => 'Two', 'is_active' => 1, 'path' => UploadedFile::fake()->image('b.png')])->assertStatus(500);

    expect(is_file(public_path($image->path)))->toBeTrue()->and($image->fresh()->name)->toBe('One')->and(count(glob(public_path('Images/*'))))->toBe($files);
});

it('lets only the pastor add accounts and change roles', function () {
    $new = ['roletype' => 'PASTOR', 'name' => 'X', 'email' => 'x@example.com', 'password' => 'Secret123!', 'password_confirmation' => 'Secret123!'];

    foreach (array_diff(array_keys(User::getRoleOptions()), ['PASTOR']) as $role) {
        $this->actingAs($this->world->users[$role])->post('/pastor/users', $new)->assertForbidden();
    }

    expect(User::where('email', 'x@example.com')->exists())->toBeFalse();
});
