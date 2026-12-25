<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $before = ['PASTOR', 'STAFF', 'MEMBER', 'LEADER', 'USHERING'];

    private array $new = ['MUSIC', 'DANCE', 'MEDIA', 'MAINTENANCE', 'POSTERITY'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('roletype', [...$this->before, ...$this->new])->default('STAFF')->change();
        });

        foreach ($this->new as $role) {
            $id = DB::table('ministries')->where('name', ucfirst(strtolower($role)) . ' Ministry')->value('id');
            DB::table('ministries')->where('id', $id)->update(['roletype' => $role]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('ministries')->whereIn('roletype', $this->new)->update(['roletype' => null]);

        // The old list does not have these roles, so the accounts become members, which can do the least.
        DB::table('users')->whereIn('roletype', $this->new)->update(['roletype' => 'MEMBER']);

        Schema::table('users', function (Blueprint $table) {
            $table->enum('roletype', $this->before)->default('STAFF')->change();
        });
    }
};
