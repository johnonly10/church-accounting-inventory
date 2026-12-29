<?php

use App\Support\PublicImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

// A folder of its own, because these tests count the files
beforeEach(fn() => $this->app->usePublicPath(storage_path('framework/testing/copies')));
afterEach(fn() => File::deleteDirectory(storage_path('framework/testing/copies')));

it('makes lighter copies of an upload, and deletes them with it', function () {
    $path = PublicImage::store(UploadedFile::fake()->image('photo.jpg', 2000, 1000), 'Images/Events');
    $base = preg_replace('/\.\w+$/', '', $path);

    foreach (['tiny' => 400, 'small' => 800, 'large' => 1600] as $name => $width) {
        expect(getimagesize(public_path("{$base}-{$name}.webp"))[0])->toBe($width);
    }

    expect(PublicImage::large($path))->toBe("{$base}-large.webp")
        ->and(PublicImage::srcset($path))->toBe(asset("{$base}-tiny.webp") . ' 400w, ' . asset("{$base}-small.webp") . ' 800w');

    PublicImage::delete($path);
    expect(File::files(public_path('Images/Events')))->toBeEmpty();
});

it('works for small pictures, names with spaces and pictures without copies', function () {
    File::ensureDirectoryExists(public_path('Images/Events'));
    UploadedFile::fake()->image('a.jpg', 300, 200)->move(public_path('Images/Events'), 'my photo.jpg');

    expect(PublicImage::srcset('Images/Events/my photo.jpg'))->toBe('')
        ->and(PublicImage::large('Images/Events/my photo.jpg'))->toBe('Images/Events/my photo.jpg')
        ->and(PublicImage::srcset(null))->toBe('');

    $this->artisan('images:copies')->assertSuccessful();
    $this->artisan('images:copies')->assertSuccessful();

    // Never a copy of a copy, and never wider than the picture
    expect(File::files(public_path('Images/Events')))->toHaveCount(2)
        ->and(PublicImage::srcset('Images/Events/my photo.jpg'))->toBe(asset('Images/Events/my%20photo-small.webp') . ' 300w');
});
