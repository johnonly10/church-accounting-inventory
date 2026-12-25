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
        Schema::create('seating_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->nullable()->constrained('events')->nullOnDelete();
            $table->string('name');
            $table->string('setup', 20);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('archived_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        // One record is one or more rows of chairs that look the same: left seats, gap, middle seats, gap, right seats.
        Schema::create('seating_plan_rows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seating_plan_id')->constrained('seating_plans')->cascadeOnDelete();
            $table->string('section', 20);
            $table->unsignedSmallInteger('row_count')->default(1);
            $table->unsignedSmallInteger('left_seats')->default(0);
            $table->unsignedSmallInteger('left_gap')->default(0);
            $table->unsignedSmallInteger('middle_seats')->default(0);
            $table->unsignedSmallInteger('right_gap')->default(0);
            $table->unsignedSmallInteger('right_seats')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seating_plan_rows');
        Schema::dropIfExists('seating_plans');
    }
};
