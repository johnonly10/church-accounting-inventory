<?php

namespace Database\Seeders;

use App\Models\Staff\Department;
use App\Models\Staff\Leader;
use App\Models\Staff\Ministry;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * One account for each role, for trying the site on a new computer. The passwords come from SEED_PASSWORD in .env,
 * because everyone can read this file on GitHub. Running it again sets the passwords back.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Known accounts with office rights must never appear on the real site.
        if (app()->isProduction()) {
            $this->command?->warn('UserSeeder does nothing on the live site. Pastors add accounts on the Users page.');

            return;
        }

        $users = [
            // email, name, role, department, leader, ministry
            ['staff@example.com', 'Staff User', 'STAFF', 'youth', 'Jhaezel Advincula', 'Media Ministry'],
            ['leader@example.com', 'Leader User', 'LEADER', 'Leader', 'Joshua Addangna', 'Music Ministry'],
            ['pastor@example.com', 'Pastor User', 'PASTOR', 'Leader', 'Joshua Addangna', 'Music Ministry'],
            ['ushering@example.com', 'Usher User', 'USHERING', 'Leader', 'Joshua Addangna', 'Ushering Ministry'],
            ['music@example.com', 'Music User', 'MUSIC', 'Leader', 'Joshua Addangna', 'Music Ministry'],
            ['dance@example.com', 'Dance User', 'DANCE', 'Leader', 'Joshua Addangna', 'Dance Ministry'],
            ['media@example.com', 'Media User', 'MEDIA', 'Leader', 'Joshua Addangna', 'Media Ministry'],
            ['maintenance@example.com', 'Maintenance User', 'MAINTENANCE', 'Leader', 'Joshua Addangna', 'Maintenance Ministry'],
            ['posterity@example.com', 'Posterity User', 'POSTERITY', 'Leader', 'Joshua Addangna', 'Posterity Ministry'],
        ];

        foreach ($users as [$email, $name, $role, $department, $leader, $ministry]) {
            $password = str_replace('{role}', strtolower($role), (string) config('security.seed_password')) ?: Str::password(16);
            User::updateOrCreate(['email' => $email], [
                'name' => $name,
                'password' => Hash::make($password),
                'roletype' => $role,
                'department_id' => Department::where('name', $department)->value('id'),
                'leader_id' => Leader::where('name', $leader)->value('id'),
                'ministry_id' => Ministry::where('name', $ministry)->value('id'),
                'email_verified_at' => now(),
            ]);

            if (!config('security.seed_password')) {
                $this->command?->line("{$email}: {$password}");
            }
        }
    }
}
