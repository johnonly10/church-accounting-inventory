<?php

namespace App\Support;

use App\Http\Middleware\RequestReference;
use App\Http\Services\Security\AuditLogger;
use App\Http\Services\Security\SecurityAlertService;
use Illuminate\Database\LostConnectionDetector;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Throwable;

/**
 * What people see when something goes wrong. The pages are in resources/views/errors,
 * and what really happened is only written to the log.
 */
class FriendlyError
{
    /** Status => title, message, what to do */
    private const TEXTS = [
        400 => ['We could not read that request', 'Please check the information you provided.', 'Go back and try again.'],
        401 => ['Please log in', 'Your session has expired. Please log in again.', 'You will be able to continue after you log in.'],
        403 => ['You cannot open this page', "You don't have permission to access this resource.", 'If you think you should have access, please ask a church leader.'],
        404 => ['Page not found', 'The page you are looking for could not be found.', 'The link may be old, or the page was moved.'],
        405 => ['That did not work', 'This page cannot be opened this way.', 'Go back and use the buttons on the page.'],
        409 => ['Already sent', 'This request has already been submitted.', 'Go back and check before you send it again.'],
        413 => ['The file is too large', "We couldn't upload your file. Please check the file and try again.", 'Go back and choose a smaller file. Pictures can be up to 2 MB.'],
        419 => ['Your session has expired', 'Your session has expired. Please log in again.', 'This happens when a page stays open for a long time.'],
        422 => ['Please check your entries', 'Please check the information you provided.', 'Go back, correct it and try again.'],
        429 => ['Please slow down a little', 'You have tried this too many times. Please wait a minute and try again.', 'Nothing was lost. You can continue in a minute.'],
        500 => ['Something went wrong', 'An unexpected error occurred. Our team has been notified.', 'Please try again later. If it keeps happening, tell us the reference below.'],
        502 => ['We will be right back', 'This service is temporarily unavailable. Please try again later.', 'Please try again in a few minutes.'],
        503 => ['We will be right back', 'This service is temporarily unavailable. Please try again later.', 'Please try again in a few minutes.'],
        504 => ['This is taking too long', 'The server took too long to answer. Please try again later.', 'Please check first if your last change was saved.'],
    ];

    /**
     * @return array{title: string, message: string, help: string}
     */
    public static function for(int $status): array
    {
        $text = self::TEXTS[$status] ?? self::TEXTS[$status >= 500 ? 500 : 400];

        return array_combine(['title', 'message', 'help'], $text);
    }

    public static function handle(Exceptions $exceptions): void
    {
        $exceptions->shouldRenderJsonWhen(fn(Request $request) => $request->expectsJson() || $request->is('mcp'));

        // Database errors repeat the saved values, such as names and emails. Those stay out of the log of the live site.
        $exceptions->map(QueryException::class, fn(QueryException $e) => config('app.debug') || !$e->getBindings()
            ? $e
            : new ($e::class)($e->getConnectionName(), $e->getSql(), [], new \RuntimeException('Database error ' . $e->getCode(), 0)));

        $exceptions->context(fn() => [
            'method' => request()->method(),
            'route' => request()->route()?->getName() ?? request()->route()?->uri(),
        ]);

        // Someone looks at the log when the site breaks. Mail errors are left out: the warning is an email too.
        $exceptions->report(function (Throwable $e) {
            if (!app()->runningInConsole() || app()->runningUnitTests()) {
                $e instanceof TransportExceptionInterface
                    || app(SecurityAlertService::class)->raise('error|' . $e::class . basename($e->getFile()) . $e->getLine(), 'A page of the website had an unexpected error. The details are in the log of the website.');
            }
        });

        $exceptions->render(function (Throwable $e, Request $request) {
            if ($e instanceof UniqueConstraintViolationException) {
                return self::answer($request, 409);
            }

            if ($e instanceof QueryException && !config('app.debug') && (new LostConnectionDetector)->causedByLostConnection($e)) {
                return self::answer($request, 503);
            }

            $status = $e instanceof HttpExceptionInterface ? $e->getStatusCode() : 0;

            return in_array($status, [419, 429], true) && !$request->isMethodSafe() ? self::answer($request, $status, $e->getHeaders()) : null;
        });

        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            $status = $response->getStatusCode();

            if ($status === 403 && $user = $request->user()) {
                $path = $request->route()?->uri() ?? 'unknown';
                app(AuditLogger::class)->logOnce("{$user->id}|{$path}", 'access.denied', null, ['method' => $request->method(), 'page' => $path]);
                app(SecurityAlertService::class)->count("denied|{$user->id}", config('security.alerts.refused_pages'), 'One account tried to open many pages it has no access to.');
            }

            // Laravel's own words can name a class or a table. Validation messages are written for people.
            if ($response instanceof JsonResponse && $status >= 400 && $status !== 422 && !config('app.debug')) {
                $response->setData(['message' => self::for($status)['message']] + ($status >= 500 ? ['reference' => RequestReference::current()] : []));
            }

            return $response;
        });
    }

    /**
     * Someone who sent a form goes back to it with everything they typed. All others get the error page.
     */
    private static function answer(Request $request, int $status, array $headers = []): ?Response
    {
        $message = self::for($status)['message'];

        if ($request->expectsJson() || $request->is('mcp')) {
            return response()->json(['message' => $message], $status, $headers);
        }

        if ($status === 503 || $request->isMethodSafe() || !$request->hasSession()) {
            return response()->view("errors.{$status}", [], $status, $headers);
        }

        if ($status === 419 && !Auth::check() && !$request->routeIs('login.submit', 'register.submit', 'password.*')) {
            return redirect()->guest(route('login'))->with('status', $message);
        }

        if ($status === 419) {
            $message = 'This page was open for too long, so nothing was sent. Please try again.';
        }

        return back()->withInput($request->except(['password', 'password_confirmation', 'current_password', '_token']))->with('notice', $message);
    }
}
