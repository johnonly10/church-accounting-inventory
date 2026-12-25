<?php

namespace App\Models\Concerns;

/**
 * Work with a status and an optional last day.
 */
trait IsTask
{
    public static function getStatusOptions(): array
    {
        return [
            'open' => 'To do',
            'in_progress' => 'In progress',
            'done' => 'Done',
        ];
    }

    public function statusLabel(): string
    {
        return self::getStatusOptions()[$this->status];
    }

    public function isLate(): bool
    {
        return $this->status !== 'done' && (bool) $this->due_at?->isPast();
    }

    public function scopeUnfinished($query)
    {
        return $query->where('status', '!=', 'done');
    }

    /**
     * Unfinished work first, the nearest last day at the top.
     */
    public function scopeByUrgency($query)
    {
        return $query->orderByRaw("CASE WHEN status = 'done' THEN 1 ELSE 0 END")
            ->orderByRaw('due_at IS NULL')
            ->orderBy('due_at')
            ->orderByDesc('id');
    }
}
