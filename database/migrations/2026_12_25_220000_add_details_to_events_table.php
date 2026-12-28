<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $columns = [
        'audience', 'speaker', 'program', 'reminders', 'fee', 'capacity', 'join_until', 'contact_person', 'contact_number',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Each event gets a page of its own, so two events can no longer share one address.
        $seen = [];

        foreach (DB::table('events')->orderBy('id')->get(['id', 'slug']) as $event) {
            if ($event->slug === '' || isset($seen[$event->slug])) {
                $slug = trim("{$event->slug}-{$event->id}", '-');
                DB::table('events')->where('id', $event->id)->update(['slug' => $slug]);
                $seen[$slug] = true;
            }

            $seen[$event->slug] = true;
        }

        Schema::table('events', function (Blueprint $table) {
            $table->string('audience')->nullable();
            $table->string('speaker')->nullable();
            $table->text('program')->nullable();
            $table->text('reminders')->nullable();
            $table->decimal('fee', 10, 2)->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->dateTime('join_until')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('contact_number', 50)->nullable();
            $table->unique('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn($this->columns);
        });
    }
};
