<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // The weeks that were already made for a ministry. An event that is deleted by hand is not made again.
        Schema::create('weekly_events', function (Blueprint $table) {
            $table->id();
            $table->string('area', 20);
            $table->date('date');
            $table->timestamp('created_at')->nullable();
            $table->unique(['area', 'date']);
        });

        // The media ministry serves at an event on the website, or at a service of the music ministry.
        Schema::table('media_assignments', function (Blueprint $table) {
            $table->unsignedBigInteger('event_id')->nullable()->change();
            $table->foreignId('music_event_id')->nullable()->after('event_id')->constrained('music_events')->cascadeOnDelete();
            $table->unique(['music_event_id', 'user_id', 'duty']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // The old table cannot hold these.
        DB::table('media_assignments')->whereNull('event_id')->delete();

        Schema::table('media_assignments', function (Blueprint $table) {
            $table->dropForeign(['music_event_id']);
            $table->dropUnique(['music_event_id', 'user_id', 'duty']);
            $table->dropColumn('music_event_id');
            $table->unsignedBigInteger('event_id')->nullable(false)->change();
        });

        Schema::dropIfExists('weekly_events');
    }
};
