<?php

namespace App\Console\Commands;

use App\Http\Services\Security\BackupService;
use App\Http\Services\Security\SecurityAlertService;
use Illuminate\Console\Command;

class CreateBackup extends Command
{
    protected $signature = 'backup:run';

    protected $description = 'Save an encrypted copy of the database, and remove copies that are too old';

    public function handle(BackupService $backups, SecurityAlertService $alerts): int
    {
        try {
            $file = $backups->create();
            $statements = $backups->verify($file);
        } catch (\Throwable $e) {
            report($e);
            $alerts->raise('backup', 'The backup of the database did not work today.');
            $this->error('No backup was made: ' . $e->getMessage());

            return self::FAILURE;
        }

        $this->info("Saved and checked: {$file} (" . round(filesize($file) / 1024) . " KB, {$statements} statements).");
        $this->line('Old copies removed: ' . $backups->prune());

        return self::SUCCESS;
    }
}
