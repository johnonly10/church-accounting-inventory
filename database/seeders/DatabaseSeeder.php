<?php

namespace Database\Seeders;

use App\Models\Staff\Ministry;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ImagesSeeder::class,
            MinistrySeeder::class,
            DepartmentSeeder::class,
            LeaderSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            RevenueTypeSeeder::class,

            PositionSeeder::class,
            ExpenseSeeder::class,
            SignatureSeeder::class,
            EventSeeder::class,
            EventDetailSeeder::class,
            PepsolCategorySeeder::class,
            PepsolTypeSeeder::class,
            PepsolNameSeeder::class,
            PepsolTopicSeeder::class,
            PepsolLessonSeeder::class,
            PepsolQuizSeeder::class,
            PepsolWinSeeder::class,
            PepsolDiscipleshipSeeder::class,
        ]);
    }
}
