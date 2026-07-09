<?php

namespace Database\Seeders;

use App\Models\CodingExercise;
use App\Models\Lesson;
use Illuminate\Database\Seeder;

class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        $exercises = require __DIR__ . '/data/exercises_data.php';

        foreach ($exercises as $data) {
            $lesson = Lesson::where('slug', $data['lesson_slug'])->first();
            if (!$lesson) {
                $this->command?->warn("Урок не найден: {$data['lesson_slug']}, пропускаем: {$data['title']}");
                continue;
            }

            if (CodingExercise::where('lesson_id', $lesson->id)->where('title', $data['title'])->exists()) {
                continue;
            }

            CodingExercise::create([
                'lesson_id' => $lesson->id,
                'title' => $data['title'],
                'description' => $data['description'],
                'initial_code' => $data['initial_code'],
                'solution_code' => $data['solution_code'],
                'test_cases' => $data['test_cases'],
                'language' => $data['language'],
                'difficulty' => $data['difficulty'],
                'hints' => $data['hints'],
            ]);

            $this->command?->info("Создано: {$data['title']} → {$lesson->title}");
        }
    }
}
