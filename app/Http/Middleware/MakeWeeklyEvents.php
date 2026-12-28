<?php

namespace App\Http\Middleware;

use App\Http\Services\Shared\Ministry\WeeklyEventService;
use Closure;
use Illuminate\Http\Request;

/**
 * Keeps the coming Sundays and Saturdays filled when someone opens a page of a ministry,
 * so it also works on a server without a scheduler.
 */
class MakeWeeklyEvents
{
    public function __construct(private WeeklyEventService $weeklyEvents) {}

    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('GET')) {
            try {
                $this->weeklyEvents->create();
            } catch (\Throwable $e) {
                // The page itself still works.
                report($e);
            }
        }

        return $next($request);
    }
}
