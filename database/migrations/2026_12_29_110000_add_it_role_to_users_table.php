<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $before = ['PASTOR', 'STAFF', 'MEMBER', 'LEADER', 'USHERING', 'MUSIC', 'DANCE', 'MEDIA', 'MAINTENANCE', 'POSTERITY'];

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('roletype', [...$this->before, 'IT'])->default('STAFF')->change();
        });
    }

    public function down(): void
    {
        // The old list has no IT role, so these accounts become members, which can do the least
        DB::table('users')->where('roletype', 'IT')->update(['roletype' => 'MEMBER']);

        Schema::table('users', function (Blueprint $table) {
            $table->enum('roletype', $this->before)->default('STAFF')->change();
        });
    }
};
