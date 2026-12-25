<?php

namespace App\Models\Concerns;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * Remembers who created, last updated and archived a record.
 */
trait RecordsUser
{
    /**
     * Whether each table already has the created_by, updated_by and archived_by columns.
     */
    private static array $recordsUserTables = [];

    public static function bootRecordsUser(): void
    {
        static::creating(function ($model) {
            if ($model->canRecordUser()) {
                $model->created_by ??= Auth::id();
                $model->updated_by ??= Auth::id();
            }
        });

        static::updating(function ($model) {
            if (Auth::check() && $model->canRecordUser()) {
                $model->updated_by = Auth::id();
            }
        });

        static::softDeleted(function ($model) {
            if ($model->canRecordUser()) {
                $model->forceFill(['archived_by' => Auth::id()])->saveQuietly();
            }
        });

        static::restoring(function ($model) {
            if ($model->canRecordUser()) {
                $model->archived_by = null;
            }
        });
    }

    /**
     * Saving must still work before the migration that adds these columns has run.
     */
    private function canRecordUser(): bool
    {
        return self::$recordsUserTables[$this->getTable()] ??= $this->getConnection()
            ->getSchemaBuilder()
            ->hasColumn($this->getTable(), 'created_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function archiver()
    {
        return $this->belongsTo(User::class, 'archived_by');
    }
}
