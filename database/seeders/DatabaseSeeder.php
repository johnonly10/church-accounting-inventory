<?php

namespace Database\Seeders;

use App\Http\Services\Shared\Ministry\WeeklyEventService;
use App\Models\Staff\Ministry;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ImagesSeeder::class,
            MinistrySeeder::class,
            DepartmentSeeder::class,
            LeaderSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            // RevenueCollectionSeeder::class,
            RevenueTypeSeeder::class,
            // RevenueSeeder::class,

            PositionSeeder::class,
            ExpenseSeeder::class,
            SignatureSeeder::class,
            EventSeeder::class,
            EventDetailSeeder::class,
            UsheringSeeder::class,
            MusicSeeder::class,
            DanceSeeder::class,
            MediaSeeder::class,
            MaintenanceSeeder::class,
            PosteritySeeder::class,
            PepsolCategorySeeder::class,
            PepsolTypeSeeder::class,
            PepsolNameSeeder::class,
            PepsolTopicSeeder::class,
            PepsolLessonSeeder::class,
            PepsolQuizSeeder::class,
            PepsolWinSeeder::class,
            PepsolDiscipleshipSeeder::class,
            PepsolProgressSeeder::class,
        ]);

        // The coming Sundays and Saturdays, after the sample events so none is planned twice.
        app(WeeklyEventService::class)->create();
    }
}
