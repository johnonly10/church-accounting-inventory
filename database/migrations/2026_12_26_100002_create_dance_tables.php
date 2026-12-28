<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dance_choreographies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('song_id')->constrained('songs')->cascadeOnDelete();
            $table->string('name');
            $table->string('video_link', 500)->nullable();
            $table->timestamps();
            $table->unique(['song_id', 'name']);
        });

        // Dancers serve at a music event, on a song of its lineup or during the whole event.
        Schema::create('dance_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('music_event_id')->constrained('music_events')->cascadeOnDelete();
            $table->foreignId('music_lineup_id')->nullable()->constrained('music_lineups')->nullOnDelete();
            $table->foreignId('dance_choreography_id')->nullable()->constrained('dance_choreographies')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('status', 20)->default('pending');
            $table->timestamps();
        });

        Schema::create('dance_practices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('music_event_id')->nullable()->constrained('music_events')->nullOnDelete();
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at');
            $table->string('location');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('dance_practice_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dance_practice_id')->constrained('dance_practices')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('status', 20);
            $table->timestamps();
            $table->unique(['dance_practice_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dance_practice_attendances');
        Schema::dropIfExists('dance_practices');
        Schema::dropIfExists('dance_assignments');
        Schema::dropIfExists('dance_choreographies');
    }
};
