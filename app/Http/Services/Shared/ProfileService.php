<?php

namespace App\Http\Services\Shared;

use App\Models\Staff\Department;
use App\Models\Staff\Leader;
use App\Models\Staff\Ministry;
use App\Models\Staff\Position;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProfileService
{
    private const PHOTOS = 'storage/Profile';

    /**
     * People can only change their own profile. A pastor can change anyone's.
     */
    public function ensureCanEdit(User $user, $id): void
    {
        abort_if($user->id != $id && $user->roletype != 'PASTOR', 403, 'Unauthorized action.');
    }

    /**
     * The lists on the edit form.
     */
    public function formOptions(): array
    {
        return [
            'departments' => Department::all(),
            'leaders' => Leader::all(),
            'ministries' => Ministry::all(),
            'positions' => Position::all(),
        ];
    }

    public function update(User $user, array $data, ?UploadedFile $photo): void
    {
        $oldPhoto = $user->path;
        $newPhoto = $photo ? $this->savePhoto($user, $photo) : null;

        $user->update([
            'department_id' => $data['department_id'] ?? null,
            'leader_id' => $data['leader_id'] ?? null,
            'ministry_id' => $data['ministry_id'] ?? null,
            'position_id' => $data['position_id'] ?? null,
            'path' => $newPhoto ?? $oldPhoto,
        ]);

        if ($newPhoto) {
            $this->deletePhoto($oldPhoto);
        }
    }

    private function savePhoto(User $user, UploadedFile $photo): string
    {
        $name = time() . '_' . $user->id . '_' . Str::random(8) . '.' . $photo->extension();
        $photo->move(public_path(self::PHOTOS), $name);

        return $name;
    }

    private function deletePhoto(?string $name): void
    {
        if ($name && basename($name) === $name && $name !== 'default.jpg') {
            File::delete(public_path(self::PHOTOS . '/' . $name));
        }
    }
}
