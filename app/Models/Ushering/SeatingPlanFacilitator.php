<?php

namespace App\Models\Ushering;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * A person who helps during the service of a seating plan, and when.
 */
class SeatingPlanFacilitator extends Model
{
    protected $fillable = [
        'user_id',
        'duty',
        'time_from',
        'time_to',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(SeatingPlan::class, 'seating_plan_id');
    }

    /**
     * The time in words. Without a time the person helps during the whole service.
     */
    public function timeLabel(): string
    {
        $from = $this->time_from ? Carbon::parse($this->time_from)->format('g:i A') : null;
        $to = $this->time_to ? Carbon::parse($this->time_to)->format('g:i A') : null;

        return match (true) {
            $from && $to => "{$from} to {$to}",
            (bool) $from => "From {$from}",
            (bool) $to => "Until {$to}",
            default => 'Whole service',
        };
    }
}
