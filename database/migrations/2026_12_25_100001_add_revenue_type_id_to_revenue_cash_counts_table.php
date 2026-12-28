<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Adds the missing revenue type column, unless it is already there
    public function up(): void
    {
        if (Schema::hasColumn('revenue_cash_counts', 'revenue_type_id')) {
            return;
        }

        Schema::table('revenue_cash_counts', function (Blueprint $table) {
            $table->foreignId('revenue_type_id')->nullable()->after('date')->constrained('revenue_types')->restrictOnDelete();
        });
    }

    // Left in place on rollback, because the column may have existed before this migration
    public function down(): void
    {
    }
};
