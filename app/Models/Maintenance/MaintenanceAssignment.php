<?php

namespace App\Models\Maintenance;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Who works on a maintenance task.
 */
class MaintenanceAssignment extends Model
{
    protected $fillable = [
        'user_id',
    ];

    public function task()
    {
        return $this->belongsTo(MaintenanceTask::class, 'maintenance_task_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
