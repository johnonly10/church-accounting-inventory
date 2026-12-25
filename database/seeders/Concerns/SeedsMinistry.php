<?php

namespace Database\Seeders\Concerns;

use App\Models\Shared\MinistryApplication;
use App\Models\Shared\MinistryOpening;
use App\Models\Staff\Ministry;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;

/**
 * The accounts of a ministry: its admin and members with random names. The password is "password".
 * What already exists stays as it is, so a seeder can run again without duplicates.
 */
trait SeedsMinistry
{
    /**
     * The admin, like music@example.com.
     */
    protected function admin(string $role): User
    {
        $ministry = Ministry::forRole($role);

        return $this->account(strtolower($role), $role, $ministry->id, ucfirst(strtolower($role)) . ' Admin');
    }

    /**
     * Members, like music1@example.com.
     *
     * @return Collection<int, User>
     */
    protected function members(string $role, int $count = 5, ?int $ministryId = null): Collection
    {
        // Shuffled, so two members of a ministry never get the same name.
        $first = collect(['Mark', 'Liza', 'Noel', 'Grace', 'Paolo', 'Joy', 'Ivan', 'Bea', 'Carlo', 'Trisha', 'Leo', 'Ella'])->shuffle();
        $last = collect(['Villanueva', 'Santos', 'Garcia', 'Lim', 'Reyes', 'Mendoza', 'Torres', 'Navarro', 'Perez', 'Aquino', 'Ramos', 'Cruz'])->shuffle();

        return collect(range(1, $count))->map(fn($number) => $this->account(
            strtolower($role) . $number, 'MEMBER', $ministryId, "{$first[$number]} {$last[$number]}",
        ));
    }

    /**
     * Five members who applied: three are accepted, one has a tryout and one waits for an answer.
     *
     * @param  array<int, string>  $parts  what each of them sings or plays, only for music
     * @return Collection<int, User>  the three who are accepted
     */
    protected function applicants(string $role, User $admin, string $message, array $parts = []): Collection
    {
        $ministry = Ministry::forRole($role);
        MinistryOpening::firstOrCreate(['ministry_id' => $ministry->id], ['is_open' => true, 'slots' => 5, 'message' => $message]);

        $members = $this->members($role);

        foreach ($members as $i => $member) {
            $status = ['accepted', 'accepted', 'accepted', 'interview', 'pending'][$i];

            $application = MinistryApplication::firstOrCreate(['ministry_id' => $ministry->id, 'user_id' => $member->id], [
                'part' => $parts[$i] ?? null,
                'contact_number' => '0917 ' . random_int(100, 999) . ' ' . random_int(1000, 9999),
                'reason' => 'I want to serve in the ' . $ministry->name . '.',
                'experience' => random_int(2, 8) . ' years of experience.',
                'status' => $status,
                ...($status === 'interview' ? [
                    'interview_type' => 'tryout',
                    'interview_at' => now()->addDays(3)->setTime(18, 0),
                    'interview_place' => 'Church office',
                    'interviewer_id' => $admin->id,
                ] : []),
                ...($status === 'accepted' ? ['decided_by' => $admin->id, 'decided_at' => now()] : []),
            ]);

            if ($application->wasRecentlyCreated && $status === 'accepted') {
                $member->update(['ministry_id' => $ministry->id]);
            }
        }

        return $members->take(3);
    }

    private function account(string $email, string $role, ?int $ministryId, string $name): User
    {
        return User::firstOrCreate(['email' => "{$email}@example.com"], [
            'name' => $name,
            'password' => Hash::make('password'),
            'roletype' => $role,
            'ministry_id' => $ministryId,
        ]);
    }
}
