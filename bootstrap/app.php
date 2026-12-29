<?php

use App\Http\Middleware\CleanInput;
use App\Http\Middleware\MakeWeeklyEvents;
use App\Http\Middleware\RequestReference;
use App\Http\Middleware\RefuseUnsafeFiles;
use App\Http\Middleware\RequireTwoFactor;
use App\Http\Middleware\RequireVerifiedEmail;
use App\Http\Middleware\RoleTypeMiddleware;
use App\Http\Middleware\SecurityHeaders;
use App\Support\FriendlyError;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        channels: __DIR__ . '/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(RequestReference::class);
        $middleware->append(SecurityHeaders::class);
        $middleware->web(prepend: [CleanInput::class], append: [RefuseUnsafeFiles::class, RequireTwoFactor::class]);
        // A new password signs out every other device
        $middleware->authenticateSessions();

        $middleware->alias([
            'roletype' => RoleTypeMiddleware::class,
            'weekly' => MakeWeeklyEvents::class,
            'verified.email' => RequireVerifiedEmail::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        FriendlyError::handle($exceptions);
    })
    ->create();
