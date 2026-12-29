<?php

namespace App\Http\Services\Concerns;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

trait FiltersByDate
{
    // Dates that do not exist are ignored
    protected function betweenDates($query, Request $request, string $column = 'created_at')
    {
        $from = $this->readDate($request->input('date_from'));
        $to = $this->readDate($request->input('date_to'));

        return $query
            ->when($from, fn($q) => $q->where($column, '>=', $from->startOfDay()))
            ->when($to, fn($q) => $q->where($column, '<=', $to->endOfDay()));
    }

    private function readDate(mixed $value): ?CarbonImmutable
    {
        return is_string($value) && preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $part) && checkdate((int) $part[2], (int) $part[3], (int) $part[1])
            ? CarbonImmutable::parse($value)
            : null;
    }
}
