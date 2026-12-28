<?php

namespace App\Models\Member;

use App\Models\Leader\PepsolLesson;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PepsolUserLessonProgress extends Model
{
    use HasFactory;

    protected $table = 'pepsol_user_lesson_progress';

    protected $fillable = [
        'user_id',
        'pepsol_lesson_id',
        'completed',
        'completed_at',
    ];

    protected $casts = [
        'completed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lesson()
    {
        return $this->belongsTo(PepsolLesson::class, 'pepsol_lesson_id');
    }
}
