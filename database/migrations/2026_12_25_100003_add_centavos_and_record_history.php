<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = ['revenues', 'expenses', 'revenue_cash_counts'];

    private array $columns = ['created_by', 'updated_by', 'archived_by'];

    public function up(): void
    {
        // Whole pesos become pesos and centavos. Existing amounts keep their value.
        Schema::table('expenses', function (Blueprint $table) {
            $table->decimal('amount', 12, 2)->change();
        });

        foreach ($this->tables as $name) {
            Schema::table($name, function (Blueprint $table) {
                foreach ($this->columns as $column) {
                    $table->foreignId($column)->nullable()->constrained('users')->nullOnDelete();
                }
            });
        }
    }

    /**
     * The amount column stays decimal, because changing it back would drop saved centavos.
     */
    public function down(): void
    {
        foreach ($this->tables as $name) {
            Schema::table($name, function (Blueprint $table) {
                foreach ($this->columns as $column) {
                    $table->dropConstrainedForeignId($column);
                }
            });
        }
    }
};
