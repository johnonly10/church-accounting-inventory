<?php

namespace App\Models\Media;

use App\Models\Concerns\IsTask;
use App\Models\Leader\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Work outside the service itself, like a poster or a video.
 */
class MediaTask extends Model
{
    use IsTask;

    protected $fillable = [
        'event_id',
        'user_id',
        'title',
        'description',
        'due_at',
        'status',
    ];

    protected $attributes = [
        'status' => 'open',
    ];

    protected $casts = [
        'due_at' => 'datetime',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class)->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
