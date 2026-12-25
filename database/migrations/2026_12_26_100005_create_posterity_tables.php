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
        Schema::create('posterity_events', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at');
            $table->string('location');
            $table->unsignedTinyInteger('min_age')->nullable();
            $table->unsignedTinyInteger('max_age')->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->boolean('is_open')->default(false);
            $table->timestamps();
        });

        // A child. The guardian is the member who registered the child.
        Schema::create('posterity_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guardian_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->date('birthdate');
            $table->text('medical_notes')->nullable();
            $table->string('emergency_contact');
            $table->string('emergency_number', 50);
            $table->timestamps();
        });

        Schema::create('posterity_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('posterity_event_id')->constrained('posterity_events')->restrictOnDelete();
            $table->foreignId('posterity_participant_id')->constrained('posterity_participants')->cascadeOnDelete();
            $table->string('status', 20)->default('registered');
            $table->timestamps();
            $table->unique(['posterity_event_id', 'posterity_participant_id'], 'posterity_registration_unique');
        });

        // What the guardian agreed to, in the words they saw.
        Schema::create('posterity_consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('posterity_registration_id')->unique()->constrained('posterity_registrations')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('signed_name');
            $table->string('relationship', 100);
            $table->text('statement');
            $table->boolean('photos_allowed')->default(false);
            $table->dateTime('signed_at');
            $table->timestamps();
        });

        Schema::create('posterity_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('posterity_registration_id')->unique()->constrained('posterity_registrations')->cascadeOnDelete();
            $table->string('status', 20);
            $table->foreignId('marked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Every email to a guardian about attendance, and whether it was sent.
        Schema::create('posterity_attendance_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('posterity_attendance_id')->constrained('posterity_attendances', indexName: 'posterity_notification_attendance_foreign')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('attendance_status', 20);
            $table->string('state', 20)->default('waiting');
            $table->dateTime('sent_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posterity_attendance_notifications');
        Schema::dropIfExists('posterity_attendances');
        Schema::dropIfExists('posterity_consents');
        Schema::dropIfExists('posterity_registrations');
        Schema::dropIfExists('posterity_participants');
        Schema::dropIfExists('posterity_events');
    }
};
