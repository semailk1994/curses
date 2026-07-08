<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            TechnologySeeder::class,
            SubscriptionPlanSeeder::class,
            AchievementSeeder::class,
            // All 9 courses: from 0 to PRO
            HtmlCourseSeeder::class,
            CssCourseSeeder::class,
            PhpCourseSeeder::class,
            JsCourseSeeder::class,
            LaravelCourseSeeder::class,
            ReactCourseSeeder::class,
            PythonCourseSeeder::class,
            SymfonyCourseSeeder::class,
            CsharpCourseSeeder::class,
            BlogPostSeeder::class,
            ExerciseSeeder::class,
        ]);
    }
}
