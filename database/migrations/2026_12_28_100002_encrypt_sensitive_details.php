<?php

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Health notes of children, emergency contacts and the phone numbers of applicants are kept encrypted.
 * They are read with APP_KEY: when that key is lost, so are they.
 */
return new class extends Migration
{
    private const COLUMNS = [
        'posterity_participants' => ['medical_notes', 'emergency_contact', 'emergency_number'],
        'ministry_applications' => ['contact_number'],
    ];

    public function up(): void
    {
        // Encrypted text is longer than the old columns.
        Schema::table('posterity_participants', function (Blueprint $table) {
            $table->text('emergency_contact')->change();
            $table->text('emergency_number')->change();
        });
        Schema::table('ministry_applications', fn(Blueprint $table) => $table->text('contact_number')->change());

        $this->convert(fn(string $value) => $this->read($value) === null ? Crypt::encryptString($value) : $value);
    }

    public function down(): void
    {
        $this->convert(fn(string $value) => $this->read($value) ?? $value);

        Schema::table('posterity_participants', function (Blueprint $table) {
            $table->string('emergency_contact')->change();
            $table->string('emergency_number', 50)->change();
        });
        Schema::table('ministry_applications', fn(Blueprint $table) => $table->string('contact_number', 50)->change());
    }

    private function convert(Closure $change): void
    {
        DB::transaction(function () use ($change) {
            foreach (self::COLUMNS as $table => $columns) {
                foreach (DB::table($table)->select(['id', ...$columns])->lazyById() as $row) {
                    DB::table($table)->where('id', $row->id)->update(
                        collect($columns)->mapWithKeys(fn($column) => [$column => $row->$column === null ? null : $change($row->$column)])->all()
                    );
                }
            }
        });
    }

    /** The text of an encrypted value, or null when it is not encrypted, so running this twice is safe. */
    private function read(string $value): ?string
    {
        try {
            return Crypt::decryptString($value);
        } catch (DecryptException) {
            return null;
        }
    }
};
