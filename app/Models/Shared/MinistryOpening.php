<?php

namespace App\Models\Shared;

use App\Models\Staff\Ministry;
use Illuminate\Database\Eloquent\Model;

/**
 * Whether members can apply to a ministry now, and how many slots are still free.
 */
class MinistryOpening extends Model
{
    protected $fillable = [
        'ministry_id',
        'is_open',
        'slots',
        'closes_at',
        'message',
    ];

    protected $attributes = [
        'is_open' => false,
        'slots' => 0,
    ];

    protected $casts = [
        'is_open' => 'boolean',
        'slots' => 'integer',
        'closes_at' => 'datetime',
    ];

    public function ministry()
    {
        return $this->belongsTo(Ministry::class);
    }

    /**
     * Why nobody can apply now, or null while applications are open.
     */
    public function closedReason(): ?string
    {
        return match (true) {
            !$this->is_open => 'Applications are closed right now.',
            (bool) $this->closes_at?->isPast() => 'Applications closed on ' . $this->closes_at->format('F j, Y, g:i A') . '.',
            $this->slots < 1 => 'All slots are filled.',
            default => null,
        };
    }
}
