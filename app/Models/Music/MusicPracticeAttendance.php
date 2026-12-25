<?php

namespace App\Models\Music;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class MusicPracticeAttendance extends Model
{
    protected $fillable = [
        'user_id',
        'status',
    ];

    public function practice()
    {
        return $this->belongsTo(MusicPractice::class, 'music_practice_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
