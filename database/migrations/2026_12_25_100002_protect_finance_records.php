<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Foreign keys that used to delete finance records together with their parent.
     */
    private array $foreignKeys = [
        ['revenues', 'revenue_collection_id', 'revenue_collections'],
        ['revenues', 'revenue_type_id', 'revenue_types'],
        ['expenses', 'category_id', 'categories'],
        ['signatures', 'position_id', 'positions'],
    ];

    public function up(): void
    {
        $this->replaceForeignKeys('restrict');

        // Bring back collections that were archived while some of their revenues are still active.
        DB::table('revenue_collections')
            ->whereNotNull('deleted_at')
            ->whereIn('id', DB::table('revenues')->whereNull('deleted_at')->select('revenue_collection_id'))
            ->update(['deleted_at' => null]);
    }

    public function down(): void
    {
        $this->replaceForeignKeys('cascade');
    }

    private function replaceForeignKeys(string $onDelete): void
    {
        foreach ($this->foreignKeys as [$table, $column, $parent]) {
            Schema::table($table, function (Blueprint $blueprint) use ($column) {
                $blueprint->dropForeign([$column]);
            });

            Schema::table($table, function (Blueprint $blueprint) use ($column, $parent, $onDelete) {
                $blueprint->foreign($column)->references('id')->on($parent)->onDelete($onDelete);
            });
        }
    }
};
