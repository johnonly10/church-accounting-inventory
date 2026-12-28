<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Staff\Department;
use App\Models\Staff\Leader;
use App\Models\Staff\Ministry;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $deptLeaders = Department::where('name', 'Leader')->first();
        $deptYouth   = Department::where('name', 'youth')->first();

        $leaderJoshua  = Leader::where('name', 'Joshua Addangna')->first();
        $leaderJhaezel = Leader::where('name', 'Jhaezel Advincula')->first();

        $music = Ministry::where('name', 'Music Ministry')->first();
        $media = Ministry::where('name', 'Media Ministry')->first();

        // User::updateOrCreate(
        //     ['email' => 'pastor@example.com'],
        //     [
        //         'name' => 'Main Pastor',
        //         'password' => Hash::make('password'),
        //         'roletype' => 'PASTOR',
        //         'department_id' => $deptLeaders?->id,
        //         'leader_id' => $leaderJoshua?->id,
        //         'ministry_id' => $music?->id,
        //         'email_verified_at' => now(),
        //     ]
        // );

        User::updateOrCreate(
            ['email' => 'staff@example.com'],
            [
                'name' => 'John Smith',
                'password' => Hash::make('password'),
                'roletype' => 'STAFF',
                'department_id' => $deptYouth?->id,
                'leader_id' => $leaderJhaezel?->id,
                'ministry_id' => $media?->id,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'leader@example.com'],
            [
                'name' => 'Leader User',
                'password' => Hash::make('password'),
                'roletype' => 'LEADER',
                'department_id' => $deptLeaders?->id,
                'leader_id' => $leaderJoshua?->id,
                'ministry_id' => $music?->id,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'pastor@example.com'],
            [
                'name' => 'Pastor User',
                'password' => Hash::make('password'),
                'roletype' => 'PASTOR',
                'department_id' => $deptLeaders?->id,
                'leader_id' => $leaderJoshua?->id,
                'ministry_id' => $music?->id,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'ushering@example.com'],
            [
                'name' => 'Usher User',
                'password' => Hash::make('password'),
                'roletype' => 'USHERING',
                'department_id' => $deptLeaders?->id,
                'leader_id' => $leaderJoshua?->id,
                'ministry_id' => Ministry::where('name', 'Ushering Ministry')->value('id'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'music@example.com'],
            [
                'name' => 'Music User',
                'password' => Hash::make('password'),
                'roletype' => 'MUSIC',
                'department_id' => $deptLeaders?->id,
                'leader_id' => $leaderJoshua?->id,
                'ministry_id' => Ministry::where('name', 'Music Ministry')->value('id'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'dance@example.com'],
            [
                'name' => 'Dance User',
                'password' => Hash::make('password'),
                'roletype' => 'DANCE',
                'department_id' => $deptLeaders?->id,
                'leader_id' => $leaderJoshua?->id,
                'ministry_id' => Ministry::where('name', 'Dance Ministry')->value('id'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'media@example.com'],
            [
                'name' => 'Media User',
                'password' => Hash::make('password'),
                'roletype' => 'MEDIA',
                'department_id' => $deptLeaders?->id,
                'leader_id' => $leaderJoshua?->id,
                'ministry_id' => Ministry::where('name', 'Media Ministry')->value('id'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'maintenance@example.com'],
            [
                'name' => 'Maintenance User',
                'password' => Hash::make('password'),
                'roletype' => 'MAINTENANCE',
                'department_id' => $deptLeaders?->id,
                'leader_id' => $leaderJoshua?->id,
                'ministry_id' => Ministry::where('name', 'Maintenance Ministry')->value('id'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'posterity@example.com'],
            [
                'name' => 'Posterity User',
                'password' => Hash::make('password'),
                'roletype' => 'POSTERITY',
                'department_id' => $deptLeaders?->id,
                'leader_id' => $leaderJoshua?->id,
                'ministry_id' => Ministry::where('name', 'Posterity Ministry')->value('id'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'member@example.com'],
            [
                'name' => 'John Smith',
                'password' => Hash::make('password'),
                'roletype' => 'MEMBER',
                'department_id' => $deptYouth?->id,
                'leader_id' => $leaderJhaezel?->id,
                'ministry_id' => $media?->id,
                'email_verified_at' => now(),
            ]
        );
    }
}
