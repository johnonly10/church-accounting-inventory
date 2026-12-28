<?php

namespace Database\Seeders;

use App\Models\Staff\Ministry;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MinistrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ministries = [
            ['name' => 'Music Ministry', 'roletype' => 'MUSIC'],
            ['name' => 'Dance Ministry', 'roletype' => 'DANCE'],
            ['name' => 'Posterity Ministry', 'roletype' => 'POSTERITY'],
            ['name' => 'Media Ministry', 'roletype' => 'MEDIA'],
            ['name' => 'Finance Ministry'],
            ['name' => 'Maintenance Ministry', 'roletype' => 'MAINTENANCE'],
            ['name' => 'Ushering Ministry', 'roletype' => 'USHERING'],
        ];



        foreach ($ministries as $ministry) {
            Ministry::updateOrCreate(
                ['name' => $ministry['name']],
                $ministry
            );
        }
    }
}
