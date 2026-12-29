<?php

use App\Http\Services\Auth\TwoFactorService;
use App\Http\Services\Notifications\ReminderService;
use App\Http\Services\Privacy\PersonalDataService;
use App\Http\Services\Privacy\RetentionService;
use App\Http\Services\Security\BackupService;
use App\Http\Services\Shared\Ministry\WeeklyEventService;
use App\Models\Security\AuditLog;
use App\Models\User;
use App\Support\PublicImage;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pastors give everyone else their role on the website. This is for making the first pastor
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

// Also happens when a page of a ministry is opened, see the MakeWeeklyEvents middleware
Artisan::command('ministry:weekly-events', function (WeeklyEventService $weeklyEvents) {
    $this->info($weeklyEvents->create() . ' made.');
})->purpose('Make the Sunday services and Saturday events of the coming weeks')->daily();

Artisan::command('backup:key', function () {
    $this->line('BACKUP_KEY=' . BackupService::newKey());
    $this->warn('Put this line in .env, and keep a copy somewhere else, like a password manager. Without it no backup can be opened.');
})->purpose('Make a key for the encrypted backups');

// For someone who lost both the phone and the recovery codes. Be sure who is asking
Artisan::command('user:reset-two-factor {email}', function (string $email, TwoFactorService $twoFactor) {
    if (!$user = User::firstWhere('email', $email)) {
        $this->error('No user has this email.');

        return 1;
    }

    $twoFactor->stop($user);
    $this->info("Two-step sign-in is off for {$user->name}.");
})->purpose('Turn off two-step sign-in for someone who lost the phone');

Artisan::command('audit:verify', function () {
    $changed = 0;
    $expected = AuditLog::min('id');
    $missing = 0;

    foreach (AuditLog::lazyById() as $log) {
        $missing += max(0, $log->id - $expected);
        $expected = $log->id + 1;

        if (!$log->isIntact()) {
            $changed++;
            $this->error("Line {$log->id} was changed outside the site.");
        }
    }

    $this->line(AuditLog::count() . " lines checked, {$changed} changed, {$missing} numbers missing.");
    $this->line('A missing number can also be an action that was undone, or a line removed by the retention setting.');

    return $changed ? 1 : 0;
})->purpose('Check that nobody changed the audit log in the database');

Artisan::command('privacy:export {email} {file : where to save it, outside the public folder}', function (string $email, string $file, PersonalDataService $personalData) {
    $user = User::firstWhere('email', $email);

    if (!$user || file_exists($file) || str_starts_with(str_replace('\\', '/', (string) realpath(dirname($file))), str_replace('\\', '/', public_path()))) {
        $this->error($user ? 'Choose a new file outside the public folder.' : 'No user has this email.');

        return 1;
    }

    file_put_contents($file, json_encode($personalData->export($user), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    $this->info("Saved: {$file}. Send it safely, then delete it here.");
})->purpose('Save everything the site keeps about a member, for an access request');

Artisan::command('privacy:erase {email} {--yes : really erase}', function (string $email, PersonalDataService $personalData) {
    $user = User::firstWhere('email', $email);

    if (!$user || $reason = $personalData->reasonToKeep($user)) {
        $this->error($reason ?? 'No user has this email.');

        return 1;
    }

    $this->table(['This would be deleted', 'Number'], collect($personalData->summary($user))->map(fn($number, $name) => [$name, $number])->values());

    if (!$this->option('yes')) {
        $this->warn('Nothing was deleted. Run it again with --yes when the church decided that no law asks to keep these records.');

        return 0;
    }

    $personalData->erase($user);
    $this->info('The account and its records were erased.');
})->purpose('Erase a member and their records, for an erasure request');

Artisan::command('privacy:retention {--delete : really delete}', function (RetentionService $retention) {
    $this->table(['Records', 'Kept for', $this->option('delete') ? 'Deleted' : 'Would be deleted'], collect($retention->run($this->option('delete')))
        ->map(fn($row, $name) => [$name, $row['days'] ? "{$row['days']} days" : 'no decision yet, nothing is deleted', $row['count']])->values());
})->purpose('Show or delete records that are older than config/privacy.php says');

// Also happens when someone has a page open, see ReminderService
Artisan::command('notifications:remind', function (ReminderService $reminders) {
    $this->info($reminders->send() . ' reminders sent.');
})->purpose('Remind people of the events they joined that start within a day')->hourly();

// New uploads get their copies by themselves. This is for the pictures that were there before
Artisan::command('images:copies', function () {
    $made = 0;

    foreach (['Images/Events', 'Images/Pepsol/Name'] as $folder) {
        foreach (File::isDirectory(public_path($folder)) ? File::files(public_path($folder)) : [] as $file) {
            $path = $folder . '/' . $file->getFilename();
            $made += !PublicImage::isCopy($path) && PublicImage::makeCopies($path) ? 1 : 0;
        }
    }

    $this->info("{$made} pictures have lighter copies.");
})->purpose('Make the lighter copies of the event and Pepsol pictures');

Schedule::command('privacy:retention --delete')->dailyAt('03:00');
Schedule::command('backup:run')->dailyAt('02:00')->when(fn() => filled(config('security.backup.key')));
