<?php

namespace App\Models\Leader;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PepsolTopic extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function lessons()
    {
        return $this->hasMany(PepsolLesson::class, 'pepsol_topic_id');
    }
}
