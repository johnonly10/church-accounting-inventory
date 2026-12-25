<?php

namespace App\Models\Leader;

use App\Models\Member\PepsolUserQuizAttempt;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PepsolQuiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'pepsol_lesson_id',
        'title',
        'description',
        'instructions',
        'passing_score',
        'time_limit',
        'allow_retake',
        'max_attempts',
        'status',
    ];

    protected $casts = [
        'allow_retake' => 'boolean',
        'passing_score' => 'integer',
        'time_limit' => 'integer',
        'max_attempts' => 'integer'
    ];

    public function lesson()
    {
        return $this->belongsTo(PepsolLesson::class, 'pepsol_lesson_id');
    }

    public function questions()
    {
        return $this->hasMany(PepsolQuestion::class, 'pepsol_quiz_id');
    }

    public function attempts()
    {
        return $this->hasMany(PepsolUserQuizAttempt::class, 'pepsol_quiz_id');
    }
    public function userAttempts()
    {
        return $this->attempts()->where('user_id', auth()->id());
    }

    public static function getStatusOptions()
    {
        return [
            'draft' => 'Draft',
            'published' => 'Published',
        ];
    }
}
