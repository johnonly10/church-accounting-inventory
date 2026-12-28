<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pepsols', fn(Blueprint $table) => $table->unsignedBigInteger('created_by')->nullable()->change());
    }

    public function down(): void
    {
        // Stays optional, because modules without a creator would make this fail
    }
};
