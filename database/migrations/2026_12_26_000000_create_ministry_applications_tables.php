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
        // The role that manages the ministry. It stays the same when the ministry gets another name.
        Schema::table('ministries', function (Blueprint $table) {
            $table->string('roletype', 20)->nullable()->unique();
        });

        $ushering = DB::table('ministries')->where('name', 'Ushering Ministry')->value('id');
        DB::table('ministries')->where('id', $ushering)->update(['roletype' => 'USHERING']);

        // Whether members can apply now. A ministry has one record.
        Schema::create('ministry_openings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ministry_id')->unique()->constrained('ministries')->cascadeOnDelete();
            $table->boolean('is_open')->default(false);
            // Slots still free. Accepting someone takes one.
            $table->unsignedInteger('slots')->default(0);
            $table->dateTime('closes_at')->nullable();
            $table->text('message')->nullable();
            $table->timestamps();
        });

        Schema::create('ministry_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ministry_id')->constrained('ministries')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('contact_number', 50);
            $table->text('reason');
            $table->text('experience')->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->dateTime('interview_at')->nullable();
            $table->string('interview_place')->nullable();
            $table->foreignId('interviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('reply')->nullable();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('decided_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ministry_applications');
        Schema::dropIfExists('ministry_openings');

        Schema::table('ministries', function (Blueprint $table) {
            $table->dropUnique(['roletype']);
            $table->dropColumn('roletype');
        });
    }
};
