<?php

namespace App\Models\Ushering;

use Illuminate\Database\Eloquent\Model;

class SeatingPlanSeat extends Model
{
    protected $fillable = [
        'row_index',
        'seat_number',
        'marked_by',
    ];
}
