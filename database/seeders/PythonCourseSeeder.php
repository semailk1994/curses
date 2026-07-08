<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PythonCourseSeeder extends Seeder
{
    public function run(): void
    {
        $data = require __DIR__ . '/data/python_course_data.php';

        $courseData = $data['course'];
        $technologies = $courseData['technologies'];
        unset($courseData['technologies']);

        if (isset($courseData['published_at']) && $courseData['published_at'] === 'now') {
            $courseData['published_at'] = now();
        }

        $course = Course::updateOrCreate(
            ['slug' => $courseData['slug']],
            $courseData
        );

        foreach ($technologies as $techSlug) {
            $tech = Technology::where('slug', $techSlug)->first();
            if ($tech) {
                $course->technologies()->syncWithoutDetaching($tech->id);
            }
        }

        foreach ($data['lessons'] as $lessonData) {
            $content = $lessonData['content'] ?? null;
            unset($lessonData['content']);
            $lessonData['course_id'] = $course->id;

            if ($lessonData['type'] === 'quiz') {
                $quizData = json_decode($content, true);
                $lessonData['content'] = $quizData['quiz_title'] ?? '';
                $lessonData['description'] = $quizData['quiz_title'] ?? '';

                $lesson = Lesson::updateOrCreate(
                    ['slug' => $lessonData['slug']],
                    $lessonData
                );

                $quiz = DB::table('quizzes')->where('lesson_id', $lesson->id)->first();
                if (!$quiz) {
                    $quizId = DB::table('quizzes')->insertGetId([
                        'lesson_id' => $lesson->id,
                        'title' => $quizData['quiz_title'],
                        'passing_score' => $quizData['passing_score'] ?? 70,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    $quizId = $quiz->id;
                }

                foreach ($quizData['questions'] as $index => $question) {
                    $existing = DB::table('quiz_questions')
                        ->where('quiz_id', $quizId)
                        ->where('question', $question['question'])
                        ->first();

                    if (!$existing) {
                        DB::table('quiz_questions')->insert([
                            'quiz_id' => $quizId,
                            'question' => $question['question'],
                            'type' => $question['type'] ?? 'single',
                            'options' => json_encode($question['options']),
                            'correct_answer' => json_encode($question['correct_answer']),
                            'explanation' => $question['explanation'] ?? null,
                            'score' => $question['xp'] ?? 5,
                            'sort_order' => $index,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            } else {
                $lessonData['content'] = $content;
                Lesson::updateOrCreate(
                    ['slug' => $lessonData['slug']],
                    $lessonData
                );
            }
        }

        $course->update([
            'lessons_count' => $course->lessons()->count(),
            'duration' => $course->lessons()->count() * 15,
        ]);
    }
}
