<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\Technology;
use Illuminate\Database\Seeder;

class GoCourseSeeder extends Seeder
{
    public function run(): void
    {
        $data = require __DIR__ . '/data/go_course_data.php';

        // ─── Создание курса ───────────────────────────────────────
        $course = Course::updateOrCreate(
            ['slug' => $data['course']['slug']],
            array_merge($data['course'], [
                'instructor_id' => $data['course']['instructor_id'] ?? 2,
                'category_id' => $data['course']['category_id'] ?? 4,
            ])
        );

        $this->command?->info("Курс: {$course->title} (id: {$course->id})");

        // Привязка технологий
        $goTech = Technology::firstOrCreate(
            ['slug' => 'golang'],
            ['name' => 'Go', 'slug' => 'golang']
        );
        $course->technologies()->syncWithoutDetaching([$goTech->id]);

        // ─── Создание уроков ──────────────────────────────────────
        foreach ($data['lessons'] as $lessonData) {
            $isQuiz = $lessonData['type'] === 'quiz';

            $lesson = Lesson::updateOrCreate(
                ['slug' => $lessonData['slug']],
                [
                    'course_id' => $course->id,
                    'title' => $lessonData['title'],
                    'type' => $lessonData['type'],
                    'sort_order' => $lessonData['sort_order'],
                    'is_free' => $lessonData['is_free'],
                    'content' => $lessonData['content'] ?? '',
                    'description' => $lessonData['description'] ?? '',
                ]
            );

            $this->command?->info("  Урок: {$lesson->title} [{$lesson->type}]");

            // ─── Создание теста для quiz уроков ────────────────────
            if ($isQuiz && !empty($lessonData['content'])) {
                $quizData = json_decode($lessonData['content'], true);

                if ($quizData && isset($quizData['questions'])) {
                    $quiz = Quiz::updateOrCreate(
                        ['lesson_id' => $lesson->id],
                        [
                            'title' => $quizData['quiz_title'] ?? $lesson->title,
                            'passing_score' => $quizData['passing_score'] ?? 70,
                        ]
                    );

                    // Удаляем старые вопросы
                    QuizQuestion::where('quiz_id', $quiz->id)->delete();

                    foreach ($quizData['questions'] as $index => $q) {
                        QuizQuestion::create([
                            'quiz_id' => $quiz->id,
                            'question' => $q['question'],
                            'type' => $q['type'] ?? 'single',
                            'options' => $q['options'] ?? [],
                            'correct_answer' => $q['correct_answer'] ?? 0,
                            'explanation' => $q['explanation'] ?? '',
                            'score' => $q['xp'] ?? 5,
                            'sort_order' => $index,
                        ]);
                    }

                    $this->command?->info("    Тест: {$quiz->title} (" . count($quizData['questions']) . " вопросов)");
                }
            }

            // ─── Обновление счётчиков курса ────────────────────────
            $course->update([
                'lessons_count' => $course->lessons()->count(),
            ]);
        }

        $this->command?->info("\n✅ Go курс создан: {$course->lessons()->count()} уроков");
    }
}
