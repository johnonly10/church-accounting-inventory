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
        // One record is one occupied chair. A chair without a record is free.
        Schema::create('seating_plan_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seating_plan_id')->constrained('seating_plans')->cascadeOnDelete();
            // Counted from 0 over the whole plan: 0 is row A.
            $table->unsignedSmallInteger('row_index');
            $table->unsignedSmallInteger('seat_number');
            $table->foreignId('marked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['seating_plan_id', 'row_index', 'seat_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seating_plan_seats');
    }
};
