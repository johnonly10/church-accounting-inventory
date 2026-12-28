<?php

namespace App\Models\Ushering;

use Illuminate\Database\Eloquent\Model;

class SeatingPlanRow extends Model
{
    public const NUMBERS = ['row_count', 'left_seats', 'left_gap', 'middle_seats', 'right_gap', 'right_seats'];

    protected $fillable = ['section', ...self::NUMBERS];

    protected $casts = [
        'row_count' => 'integer',
        'left_seats' => 'integer',
        'left_gap' => 'integer',
        'middle_seats' => 'integer',
        'right_gap' => 'integer',
        'right_seats' => 'integer',
    ];

    public function seatCount(): int
    {
        return $this->row_count * ($this->left_seats + $this->middle_seats + $this->right_seats);
    }
}
