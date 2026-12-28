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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('roletype', ['PASTOR', 'STAFF', 'MEMBER', 'LEADER', 'USHERING'])->default('STAFF')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // The old list has no ushering role, so these accounts become members, which can do the least.
        DB::table('users')->where('roletype', 'USHERING')->update(['roletype' => 'MEMBER']);

        Schema::table('users', function (Blueprint $table) {
            $table->enum('roletype', ['PASTOR', 'STAFF', 'MEMBER', 'LEADER'])->default('STAFF')->change();
        });
    }
};
