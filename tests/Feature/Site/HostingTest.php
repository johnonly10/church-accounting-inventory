<?php

use Illuminate\Support\Facades\File;

// Swoole, an extension of the hosting, has its own defer(). Without the import the live site uses that one
it('always uses the defer of Laravel', function () {
    $wrong = collect(File::allFiles(app_path()))
        ->filter(fn($file) => preg_match('/(?<![\w>:$\\\\])defer\(/', $file->getContents())
            && !str_contains($file->getContents(), 'use function Illuminate\Support\defer;'))
        ->map(fn($file) => $file->getRelativePathname())->values()->all();

    expect($wrong)->toBe([]);
});
