<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\Support\Forms;
use Tests\Support\World;

beforeEach(function () {
    Mail::fake();
    // Hundreds of forms are sent in a minute here, and "too many requests" would hide the real answer
    $this->withoutMiddleware(ThrottleRequests::class);
    $this->world = World::make();

    // Send a form inside a transaction, so every form starts with the same records
    $this->send = function (string $name, array $form, ?callable $after = null) {
        [$method, $url, $data] = $form;
        [$files, $fields] = Arr::partition($data, fn($value) => $value instanceof UploadedFile);
        // A picture is moved away when it is saved, so every try gets a new one
        $files = array_map(fn() => UploadedFile::fake()->image('photo.jpg', 30, 30), $files);

        DB::beginTransaction();
        $this->flushSession();
        $response = $this->actingAs($this->world->users[Forms::role($name)]->fresh())->call($method, $url, $fields, [], $files);
        $result = $after ? $after($response) : null;
        DB::rollBack();

        return $result;
    };
});

it('saves every form that is filled in well', function () {
    $wrong = [];

    foreach (Forms::all($this->world) as $name => $form) {
        ($this->send)($name, $form, function ($response) use ($name, &$wrong) {
            $errors = session('errors')?->all() ?? [];
            $message = session('error');

            if ($response->getStatusCode() >= 400 || $errors || $message) {
                // The mailer of the tests sends nothing, and the pages say so
                if (!str_starts_with((string) $message, 'The email could not be sent')) {
                    $wrong[] = "{$name}: {$response->getStatusCode()} {$message} " . implode(' ', $errors) . ' ' . str($response->exception?->getMessage())->limit(200);
                }
            }
        });
    }

    expect($wrong)->toBe([]);
});

it('never crashes on one wrong field', function (mixed $value) {
    $crashes = [];

    foreach (Forms::all($this->world) as $name => [$method, $url, $data]) {
        foreach (Forms::paths($data) as $path) {
            $broken = $data;
            $value === '(gone)' ? Arr::forget($broken, $path) : Arr::set($broken, $path, $value);

            ($this->send)($name, [$method, $url, $broken], function ($response) use ($name, $path, &$crashes) {
                if ($response->getStatusCode() >= 500 || str_starts_with((string) session('error'), 'The module could not')) {
                    $crashes[] = "{$name} [{$path}]: " . str($response->exception?->getMessage())->squish()->limit(220);
                }
            });
        }
    }

    expect($crashes)->toBe([]);
})->with([
    'left out' => ['(gone)'],
    'empty' => [''],
    'a list' => [['x' => ['y']]],
    '300 letters' => [str_repeat('ñ', 300)],
    'very long text' => [str_repeat('ñ', 40000)],
    'huge number' => ['99999999999'],
    'negative number' => ['-1'],
    'fraction' => ['1.55555'],
    'year 99999' => ['99999-01-01'],
    'year 0' => ['0000-00-00'],
    'words' => ['tomorrow'],
]);
