<?php

namespace App\Models\Concerns;

/**
 * For records with starts_at and ends_at.
 */
trait HasSchedule
{
    /**
     * The date and time in words. The end shows its date only when it is on another day.
     */
    public function schedule(): string
    {
        $end = $this->ends_at->isSameDay($this->starts_at) ? 'g:i A' : 'F j, Y, g:i A';

        return $this->starts_at->format('l, F j, Y, g:i A') . ' to ' . $this->ends_at->format($end);
    }

    /**
     * Not over yet. Something stays until the end of its day.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('ends_at', '>=', today());
    }
}
