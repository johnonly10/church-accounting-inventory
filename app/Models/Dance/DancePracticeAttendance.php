<?php

namespace App\Models\Dance;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class DancePracticeAttendance extends Model
{
    protected $fillable = [
        'user_id',
        'status',
    ];

    public function practice()
    {
        return $this->belongsTo(DancePractice::class, 'dance_practice_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
