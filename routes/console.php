<?php

use App\Http\Services\Shared\Ministry\WeeklyEventService;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pastors give everyone else their role on the website. This is for making the first pastor.
Artisan::command('user:role {email} {role}', function (string $email, string $role) {
    $role = strtoupper($role);
    $user = User::where('email', $email)->first();

    if (!$user || !isset(User::getRoleOptions()[$role])) {
        $this->error($user ? 'The role must be one of: ' . implode(', ', array_keys(User::getRoleOptions())) : 'No user has this email.');

        return 1;
    }

    $user->update(['roletype' => $role]);
    $this->info("{$user->name} is now " . User::getRoleOptions()[$role] . '.');
})->purpose('Change the role of a user, for example to make the first pastor');

// Also happens when a page of a ministry is opened, see the MakeWeeklyEvents middleware.
Artisan::command('ministry:weekly-events', function (WeeklyEventService $weeklyEvents) {
    $this->info($weeklyEvents->create() . ' made.');
})->purpose('Make the Sunday services and Saturday events of the coming weeks')->daily();
