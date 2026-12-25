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
        Schema::create('songs', function (Blueprint $table) {
            $table->id();
            $table->string('title')->index();
            $table->string('artist')->nullable();
            $table->string('link', 500)->nullable();
            $table->timestamps();
        });

        // A service or practice night that needs music. It can belong to an event of the church.
        Schema::create('music_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->nullable()->constrained('events')->nullOnDelete();
            $table->string('name');
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at');
            $table->string('location')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // One record is one song of a music event. The dance ministry uses the same records.
        Schema::create('music_lineups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('music_event_id')->constrained('music_events')->cascadeOnDelete();
            $table->foreignId('song_id')->constrained('songs')->restrictOnDelete();
            $table->unsignedSmallInteger('position');
            $table->string('song_key', 20)->nullable();
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('music_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('music_event_id')->constrained('music_events')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('part', 100);
            $table->string('status', 20)->default('pending');
            $table->timestamps();
            $table->unique(['music_event_id', 'user_id', 'part']);
        });

        Schema::create('music_practices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('music_event_id')->nullable()->constrained('music_events')->nullOnDelete();
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at');
            $table->string('location');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('music_practice_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('music_practice_id')->constrained('music_practices')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('status', 20);
            $table->timestamps();
            $table->unique(['music_practice_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('music_practice_attendances');
        Schema::dropIfExists('music_practices');
        Schema::dropIfExists('music_assignments');
        Schema::dropIfExists('music_lineups');
        Schema::dropIfExists('music_events');
        Schema::dropIfExists('songs');
    }
};
