<?php

namespace App\Http\Services\Security;

use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use PDO;
use RuntimeException;

/**
 * Encrypted copies of the database. Written in PHP, because shared hosting often has no mysqldump.
 *
 * A file starts with MAGIC and a header, followed by blocks: 4 bytes of length and the encrypted block.
 * Every block is checked, and the last one is marked, so a changed or cut-off file is never restored.
 */
class BackupService
{
    private const MAGIC = 'EWMCBKP1';

    private const BLOCK = 1_000_000;

    public static function newKey(): string
    {
        return 'base64:' . base64_encode(sodium_crypto_secretstream_xchacha20poly1305_keygen());
    }

    /** @return string the path of the new backup */
    public function create(): string
    {
        $key = $this->key();
        $folder = config('security.backup.path');
        File::ensureDirectoryExists($folder, 0700);

        $file = $folder . '/database-' . now()->format('Y-m-d-His') . '.ewmc';
        $out = fopen("{$file}.part", 'xb') ?: throw new RuntimeException('The backup file could not be made.');
        [$state, $header] = sodium_crypto_secretstream_xchacha20poly1305_init_push($key);
        fwrite($out, self::MAGIC . $header);
        $buffer = '';

        $write = function (string $sql, bool $last = false) use (&$buffer, &$state, $out) {
            $buffer .= $sql;

            if (strlen($buffer) >= self::BLOCK || $last) {
                $block = sodium_crypto_secretstream_xchacha20poly1305_push($state, gzcompress($buffer, 6), '', $last
                    ? SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_TAG_FINAL : SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_TAG_MESSAGE);

                if (fwrite($out, pack('N', strlen($block)) . $block) !== strlen($block) + 4) {
                    throw new RuntimeException('The backup could not be written. Is the disk full?');
                }

                $buffer = '';
            }
        };

        try {
            // A connection of its own, so the page or command that asked for it is not disturbed.
            config(['database.connections.backup' => config('database.connections.' . config('database.default'))]);
            DB::purge('backup');
            $this->dump(DB::connection('backup'), $write);
            $write('', true);
            fclose($out);
            chmod("{$file}.part", 0600);
            rename("{$file}.part", $file);
        } catch (\Throwable $e) {
            is_resource($out) && fclose($out);
            File::delete("{$file}.part");

            throw $e;
        }

        return $file;
    }

    /** Reads the whole file without changing anything. Returns the number of statements. */
    public function verify(string $file): int
    {
        $count = 0;

        foreach ($this->statements($file) as $statement) {
            $count++;
        }

        return $count;
    }

    /** Puts a backup in the database of this connection. It replaces the tables that are in the backup. */
    public function restore(string $file, Connection $connection): int
    {
        // A damaged file is found before the first table is replaced.
        $this->verify($file);
        $count = 0;

        try {
            foreach ($this->statements($file) as $statement) {
                $connection->unprepared($statement);
                $count++;
            }
        } finally {
            $connection->unprepared('SET FOREIGN_KEY_CHECKS=1');
        }

        return $count;
    }

    /** @return int how many old backups were removed */
    public function prune(): int
    {
        $files = collect(File::glob(config('security.backup.path') . '/database-*.ewmc'))->sort()->values();
        $old = $files->slice(0, -1)->filter(fn($file) => filemtime($file) < now()->subDays(max(1, config('security.backup.keep_days')))->timestamp);
        File::delete($old->all());

        return $old->count();
    }

    private function key(): string
    {
        if (!extension_loaded('sodium')) {
            throw new RuntimeException('The PHP extension "sodium" is off. Turn it on in the PHP settings of the hosting.');
        }

        $key = base64_decode(str_replace('base64:', '', (string) config('security.backup.key')), true);

        if (!$key || strlen($key) !== SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_KEYBYTES) {
            throw new RuntimeException('BACKUP_KEY is missing in .env. Run "php artisan backup:key", and keep a copy of the key away from this server.');
        }

        return $key;
    }

    private function dump(Connection $connection, callable $write): void
    {
        $pdo = $connection->getPdo();
        // Every table is read as it was at one moment, while people keep using the site.
        $pdo->exec('SET SESSION TRANSACTION ISOLATION LEVEL REPEATABLE READ');
        $pdo->exec('START TRANSACTION WITH CONSISTENT SNAPSHOT');

        try {
            $write("SET NAMES utf8mb4;\0SET FOREIGN_KEY_CHECKS=0;\0SET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\0");

            foreach ($pdo->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'")->fetchAll(PDO::FETCH_COLUMN) as $table) {
                $name = "`{$table}`";
                $write("DROP TABLE IF EXISTS {$name};\0" . $pdo->query("SHOW CREATE TABLE {$name}")->fetch(PDO::FETCH_NUM)[1] . ";\0");

                // People's sessions and temporary data are not worth keeping, and a copy could be misused.
                if (in_array($table, ['sessions', 'cache', 'cache_locks', 'password_reset_tokens'], true)) {
                    continue;
                }

                $this->rows($pdo, $name, $write);
            }
        } finally {
            $pdo->exec('COMMIT');
        }
    }

    private function rows(PDO $pdo, string $name, callable $write): void
    {
        $columns = collect($pdo->query("SHOW COLUMNS FROM {$name}")->fetchAll(PDO::FETCH_ASSOC))
            ->reject(fn($column) => str_contains($column['Extra'], 'GENERATED'))
            ->map(fn($column) => "`{$column['Field']}`")->implode(',');

        // One row after the other, so a big table does not fill the memory.
        $pdo->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, false);

        try {
            $rows = $pdo->query("SELECT {$columns} FROM {$name}");

            while ($row = $rows->fetch(PDO::FETCH_NUM)) {
                $values = implode(',', array_map(fn($value) => match (true) {
                    $value === null => 'NULL',
                    is_int($value) || is_float($value) => (string) $value,
                    default => $pdo->quote($value),
                }, $row));
                $write("INSERT INTO {$name} ({$columns}) VALUES ({$values});\0");
            }

            $rows->closeCursor();
        } finally {
            $pdo->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, true);
        }
    }

    /** Statements end with ";\0". A zero byte inside a value is written as \0 by quote(), so this is safe. */
    private function statements(string $file): \Generator
    {
        $in = is_file($file) ? fopen($file, 'rb') : throw new RuntimeException('This backup file does not exist.');

        try {
            if (fread($in, strlen(self::MAGIC)) !== self::MAGIC) {
                throw new RuntimeException('This is not a backup of this site.');
            }

            $state = sodium_crypto_secretstream_xchacha20poly1305_init_pull(fread($in, SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_HEADERBYTES), $this->key());
            $rest = '';
            $done = false;

            while (!$done) {
                $length = fread($in, 4);
                $length = strlen($length) === 4 ? unpack('N', $length)[1] : 0;
                $block = $length ? stream_get_contents($in, $length) : '';
                $plain = $length ? sodium_crypto_secretstream_xchacha20poly1305_pull($state, $block) : false;

                if ($plain === false) {
                    throw new RuntimeException('This backup is damaged or incomplete, or it was made with another key.');
                }

                $done = $plain[1] === SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_TAG_FINAL;
                $parts = explode(";\0", $rest . gzuncompress($plain[0]));
                $rest = array_pop($parts);
                yield from $parts;
            }
        } finally {
            fclose($in);
        }
    }
}
