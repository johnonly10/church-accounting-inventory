<?php

namespace App\Http\Services\Shared;

use App\Models\Staff\Department;
use App\Models\Staff\Leader;
use App\Models\Staff\Ministry;
use App\Models\Staff\Position;
use App\Models\User;
use Illuminate\Http\UploadedFile;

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
        if ($photo) {
            $user->path = $this->replacePhoto($user, $photo);
        }

        $user->update([
            'department_id' => $data['department_id'] ?? null,
            'leader_id' => $data['leader_id'] ?? null,
            'ministry_id' => $data['ministry_id'] ?? null,
            'position_id' => $data['position_id'] ?? null,
            'path' => $user->path,
        ]);
    }

    private function replacePhoto(User $user, UploadedFile $photo): string
    {
        if ($user->path && $user->path != 'default.jpg') {
            $oldPhoto = public_path(self::PHOTOS . '/' . $user->path);

            if (file_exists($oldPhoto)) {
                unlink($oldPhoto);
            }
        }

        $name = time() . '_' . $user->id . '.' . $photo->extension();
        $photo->move(public_path(self::PHOTOS), $name);

        return $name;
    }
}
