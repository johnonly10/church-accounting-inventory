<?php

namespace App\Models\Dance;

use App\Models\Music\Song;
use Illuminate\Database\Eloquent\Model;

class DanceChoreography extends Model
{
    protected $fillable = [
        'song_id',
        'name',
        'video_link',
    ];

    public function song()
    {
        return $this->belongsTo(Song::class);
    }
}
