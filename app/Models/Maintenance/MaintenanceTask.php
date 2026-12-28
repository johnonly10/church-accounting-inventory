<?php

namespace App\Models\Maintenance;

use App\Models\Concerns\IsTask;
use Illuminate\Database\Eloquent\Model;

/**
 * Something in the building that needs repair or care.
 */
class MaintenanceTask extends Model
{
    use IsTask;

    protected $fillable = [
        'title',
        'location',
        'description',
        'priority',
        'due_at',
        'status',
    ];

    protected $attributes = [
        'status' => 'open',
        'priority' => 'normal',
    ];

    protected $casts = [
        'due_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $task) {
            if ($task->isDirty('status')) {
                $task->completed_at = $task->status === 'done' ? now() : null;
            }
        });
    }

    public static function getPriorityOptions(): array
    {
        return [
            'low' => 'Low',
            'normal' => 'Normal',
            'urgent' => 'Urgent',
        ];
    }

    public function priorityLabel(): string
    {
        return self::getPriorityOptions()[$this->priority];
    }

    public function assignments()
    {
        return $this->hasMany(MaintenanceAssignment::class);
    }
}
