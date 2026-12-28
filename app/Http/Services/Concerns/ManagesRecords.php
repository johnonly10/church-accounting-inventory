<?php

namespace App\Http\Services\Concerns;

use Illuminate\Database\Eloquent\Model;

// Shared create, update, archive, restore and delete
trait ManagesRecords
{
    abstract protected function model(): string;

    public function create(array $data): Model
    {
        return $this->model()::create($data);
    }

    public function update(Model $record, array $data): Model
    {
        $record->update($data);

        return $record;
    }

    public function archive(Model $record): void
    {
        $record->delete();
    }

    public function restore($id): void
    {
        $this->findArchived($id)->restore();
    }

    // Delete an archived record for good. False when something still uses it, so it was kept
    public function forceDelete($id): bool
    {
        $record = $this->findArchived($id);

        if ($this->isInUse($record)) {
            return false;
        }

        $record->forceDelete();

        return true;
    }

    protected function findArchived($id): Model
    {
        return $this->model()::onlyTrashed()->findOrFail($id);
    }

    protected function isInUse(Model $record): bool
    {
        return false;
    }
}
