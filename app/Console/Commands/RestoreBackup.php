<?php

namespace App\Console\Commands;

use App\Http\Services\Security\BackupService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RestoreBackup extends Command
{
    protected $signature = 'backup:restore {file : path of the backup}
        {--check : only check that the file can be read}
        {--database= : the database to fill; use an empty one to practise}';

    protected $description = 'Check a backup, or put it back in a database';

    public function handle(BackupService $backups): int
    {
        try {
            if ($this->option('check')) {
                $this->info('This backup is complete: ' . $backups->verify($this->argument('file')) . ' statements.');

                return self::SUCCESS;
            }

            $default = config('database.default');
            $live = config("database.connections.{$default}.database");

            if (!$database = $this->option('database')) {
                $this->error('Say which database to fill, with --database=NAME. Practise with an empty one first.');

                return self::FAILURE;
            }

            // Replacing the real data needs the name typed again, so it never happens by accident.
            if ($database === $live && $this->ask("This REPLACES the data of the website ({$live}). Type the name of the database to go on") !== $live) {
                $this->warn('Nothing was changed.');

                return self::FAILURE;
            }

            config(['database.connections.restore' => ['database' => $database] + config("database.connections.{$default}")]);
            DB::purge('restore');
            $this->info('Restored: ' . $backups->restore($this->argument('file'), DB::connection('restore')) . " statements in {$database}.");

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }
    }
}
