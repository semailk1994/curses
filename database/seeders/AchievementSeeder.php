<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $achievements = [
            // Level achievements
            ['slug' => 'level-5', 'title' => 'Уровень 5 — Ученик', 'description' => 'Достигнут 5 уровень', 'icon' => '📚', 'type' => 'level', 'xp_reward' => 50, 'required_value' => 5],
            ['slug' => 'level-10', 'title' => 'Уровень 10 — Практик', 'description' => 'Достигнут 10 уровень', 'icon' => '⚡', 'type' => 'level', 'xp_reward' => 100, 'required_value' => 10],
            ['slug' => 'level-20', 'title' => 'Уровень 20 — Мастер', 'description' => 'Достигнут 20 уровень', 'icon' => '🔥', 'type' => 'level', 'xp_reward' => 200, 'required_value' => 20],
            ['slug' => 'level-30', 'title' => 'Уровень 30 — Эксперт', 'description' => 'Достигнут 30 уровень', 'icon' => '💎', 'type' => 'level', 'xp_reward' => 300, 'required_value' => 30],
            ['slug' => 'level-50', 'title' => 'Уровень 50 — Легенда', 'description' => 'Достигнут 50 уровень', 'icon' => '👑', 'type' => 'level', 'xp_reward' => 500, 'required_value' => 50],

            // Quiz achievements
            ['slug' => 'quiz-master', 'title' => 'Мастер тестов', 'description' => 'Сдайте 10 тестов на 100%', 'icon' => '🎯', 'type' => 'quiz_perfect', 'xp_reward' => 100, 'required_value' => 10],
            ['slug' => 'first-quiz', 'title' => 'Первый тест', 'description' => 'Сдайте первый тест', 'icon' => '✅', 'type' => 'quiz_complete', 'xp_reward' => 10, 'required_value' => 1],
            ['slug' => 'quiz-10', 'title' => 'Тестировщик', 'description' => 'Сдайте 10 тестов', 'icon' => '🧪', 'type' => 'quiz_complete', 'xp_reward' => 50, 'required_value' => 10],
            ['slug' => 'quiz-50', 'title' => 'Экзаменатор', 'description' => 'Сдайте 50 тестов', 'icon' => '📋', 'type' => 'quiz_complete', 'xp_reward' => 200, 'required_value' => 50],

            // Course achievements
            ['slug' => 'first-course', 'title' => 'Первые шаги', 'description' => 'Запишитесь на первый курс', 'icon' => '🚀', 'type' => 'course_enroll', 'xp_reward' => 10, 'required_value' => 1],
            ['slug' => 'course-complete', 'title' => 'Выпускник', 'description' => 'Завершите первый курс', 'icon' => '🎓', 'type' => 'course_complete', 'xp_reward' => 100, 'required_value' => 1],
            ['slug' => 'three-courses', 'title' => 'Мультидисциплинар', 'description' => 'Завершите 3 курса', 'icon' => '🌈', 'type' => 'course_complete', 'xp_reward' => 200, 'required_value' => 3],
            ['slug' => 'all-courses', 'title' => 'Полный стек', 'description' => 'Завершите все 4 курса', 'icon' => '🏆', 'type' => 'course_complete', 'xp_reward' => 500, 'required_value' => 4],

            // Streak achievements
            ['slug' => 'streak-3', 'title' => 'На связи', 'description' => 'Учитесь 3 дня подряд', 'icon' => '🔥', 'type' => 'streak', 'xp_reward' => 30, 'required_value' => 3],
            ['slug' => 'streak-7', 'title' => 'Неделя без перерыва', 'description' => 'Учитесь 7 дней подряд', 'icon' => '💪', 'type' => 'streak', 'xp_reward' => 70, 'required_value' => 7],
            ['slug' => 'streak-30', 'title' => 'Марафонец', 'description' => 'Учитесь 30 дней подряд', 'icon' => '🏃', 'type' => 'streak', 'xp_reward' => 300, 'required_value' => 30],

            // Speed achievements
            ['slug' => 'speed-demon', 'title' => 'Молниеносный', 'description' => 'Сдайте тест за menos 2 минут', 'icon' => '⚡', 'type' => 'speed', 'xp_reward' => 25, 'required_value' => 120],

            // XP achievements
            ['slug' => 'xp-100', 'title' => 'Сотня', 'description' => 'Наберите 100 XP', 'icon' => '💯', 'type' => 'xp', 'xp_reward' => 10, 'required_value' => 100],
            ['slug' => 'xp-1000', 'title' => 'Тысячник', 'description' => 'Наберите 1000 XP', 'icon' => '🌟', 'type' => 'xp', 'xp_reward' => 50, 'required_value' => 1000],
            ['slug' => 'xp-5000', 'title' => 'Легенда XP', 'description' => 'Наберите 5000 XP', 'icon' => '👑', 'type' => 'xp', 'xp_reward' => 200, 'required_value' => 5000],

            // Special achievements
            ['slug' => 'night-owl', 'title' => 'Ночная сова', 'description' => 'Учитесь после полуночи', 'icon' => '🦉', 'type' => 'special', 'xp_reward' => 15, 'required_value' => null],
            ['slug' => 'early-bird', 'title' => 'Ранняя пташка', 'description' => 'Учитесь до 7 утра', 'icon' => '🐦', 'type' => 'special', 'xp_reward' => 15, 'required_value' => null],
            ['slug' => 'html-hero', 'title' => 'HTML Герой', 'description' => 'Завершите курс HTML', 'icon' => '🏗️', 'type' => 'course_complete', 'xp_reward' => 150, 'required_value' => 1],
            ['slug' => 'css-wizard', 'title' => 'CSS Волшебник', 'description' => 'Завершите курс CSS', 'icon' => '🎨', 'type' => 'course_complete', 'xp_reward' => 150, 'required_value' => 1],
            ['slug' => 'php-ninja', 'title' => 'PHP Ниндзя', 'description' => 'Завершите курс PHP', 'icon' => '🥷', 'type' => 'course_complete', 'xp_reward' => 150, 'required_value' => 1],
            ['slug' => 'js-master', 'title' => 'JS Мастер', 'description' => 'Завершите курс JavaScript', 'icon' => '🧙', 'type' => 'course_complete', 'xp_reward' => 150, 'required_value' => 1],
            ['slug' => 'full-stack', 'title' => 'Full Stack Разработчик', 'description' => 'Завершите все 4 курса', 'icon' => '🦄', 'type' => 'course_complete', 'xp_reward' => 1000, 'required_value' => 4],
            ['slug' => 'perfectionist', 'title' => 'Перфекционист', 'description' => 'Сдайте все тесты на 100%', 'icon' => '✨', 'type' => 'quiz_perfect', 'xp_reward' => 500, 'required_value' => null],
        ];

        foreach ($achievements as $achievement) {
            DB::table('achievements')->updateOrInsert(
                ['slug' => $achievement['slug']],
                array_merge($achievement, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
