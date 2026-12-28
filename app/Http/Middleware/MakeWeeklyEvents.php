<?php

namespace App\Http\Middleware;

use App\Http\Services\Shared\Ministry\WeeklyEventService;
use Closure;
use Illuminate\Http\Request;

// Makes the weekly events when a ministry page opens, for servers without a scheduler
class MakeWeeklyEvents
{
    public function __construct(private WeeklyEventService $weeklyEvents) {}

    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('GET')) {
            try {
                $this->weeklyEvents->create();
            } catch (\Throwable $e) {
                // The page itself still works
                report($e);
            }
        }

        return $next($request);
    }
}
