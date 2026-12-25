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
        Schema::table('ministry_applications', function (Blueprint $table) {
            // What a musician wants to sing or play. Empty for the other ministries.
            $table->string('part', 100)->nullable()->after('user_id');
            $table->string('interview_type', 20)->default('interview')->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ministry_applications', function (Blueprint $table) {
            $table->dropColumn(['part', 'interview_type']);
        });
    }
};
