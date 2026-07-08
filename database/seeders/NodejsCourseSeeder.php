<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NodejsCourseSeeder extends Seeder
{
    public function run(): void
    {
        $data = require __DIR__ . '/data/nodejs_course_data.php';

        $courseData = $data['course'];
        $technologies = $courseData['technologies'];
        unset($courseData['technologies']);

        $courseData['published_at'] = now();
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
                $lessonData['content'] = $quizData['quiz_title'];
                $lessonData['description'] = $quizData['quiz_title'];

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

        $this->seedExercises($course);

        $course->update([
            'lessons_count' => $course->lessons()->count(),
            'duration' => $course->lessons()->count() * 15,
        ]);
    }

    private function seedExercises(Course $course): void
    {
        $exercises = [
            [
                'lesson_slug' => 'nodejs-1-2-peremennye',
                'title' => 'Hello World',
                'description' => "Создайте файл `app.js`, который выводит `\"Hello, Node.js!\"`.\n\n```javascript\n// app.js\nconsole.log(\"Hello, Node.js!\");\n```",
                'initial_code' => "// app.js\n",
                'solution_code' => "console.log(\"Hello, Node.js!\");",
                'test_cases' => [
                    ['name' => 'Вывод', 'function' => 'main', 'args' => [], 'expected' => 'Hello, Node.js!'],
                ],
                'difficulty' => 'easy',
                'hints' => ['Используйте console.log()'],
            ],
            [
                'lesson_slug' => 'nodejs-1-3-operatory',
                'title' => 'Калькулятор',
                'description' => "Напишите функцию `calculate(a, b, op)`, где op — строка '+', '-', '*', '/'. Верните результат.",
                'initial_code' => "function calculate(a, b, op) {\n    // Ваш код\n    return 0;\n}",
                'solution_code' => "function calculate(a, b, op) {\n    switch (op) {\n        case '+': return a + b;\n        case '-': return a - b;\n        case '*': return a * b;\n        case '/': return a / b;\n        default: return 0;\n    }\n}",
                'test_cases' => [
                    ['name' => 'Сложение', 'function' => 'calculate', 'args' => [2, 3, '+'], 'expected' => 5],
                    ['name' => 'Вычитание', 'function' => 'calculate', 'args' => [10, 4, '-'], 'expected' => 6],
                    ['name' => 'Умножение', 'function' => 'calculate', 'args' => [3, 7, '*'], 'expected' => 21],
                    ['name' => 'Деление', 'function' => 'calculate', 'args' => [15, 3, '/'], 'expected' => 5],
                ],
                'difficulty' => 'easy',
                'hints' => ['Используйте switch или if-else'],
            ],
            [
                'lesson_slug' => 'nodejs-2-1-funkcii',
                'title' => 'Факториал',
                'description' => "Напишите функцию `factorial(n)`, возвращающую факториал числа n.\n\n```javascript\nfactorial(5) // 120\nfactorial(0) // 1\n```",
                'initial_code' => "function factorial(n) {\n    // Ваш код\n    return 0;\n}",
                'solution_code' => "function factorial(n) {\n    let result = 1;\n    for (let i = 2; i <= n; i++) {\n        result *= i;\n    }\n    return result;\n}",
                'test_cases' => [
                    ['name' => 'factorial(5)', 'function' => 'factorial', 'args' => [5], 'expected' => 120],
                    ['name' => 'factorial(0)', 'function' => 'factorial', 'args' => [0], 'expected' => 1],
                    ['name' => 'factorial(1)', 'function' => 'factorial', 'args' => [1], 'expected' => 1],
                    ['name' => 'factorial(10)', 'function' => 'factorial', 'args' => [10], 'expected' => 3628800],
                ],
                'difficulty' => 'easy',
                'hints' => ['Начните с 1 и умножайте на каждое число от 2 до n'],
            ],
            [
                'lesson_slug' => 'nodejs-3-2-massivy',
                'title' => 'Сумма чётных',
                'description' => "Напишите функцию `sumEvens(arr)`, которая возвращает сумму чётных чисел массива.",
                'initial_code' => "function sumEvens(arr) {\n    // Ваш код\n    return 0;\n}",
                'solution_code' => "function sumEvens(arr) {\n    return arr.filter(n => n % 2 === 0).reduce((sum, n) => sum + n, 0);\n}",
                'test_cases' => [
                    ['name' => 'Чётные', 'function' => 'sumEvens', 'args' => [[1, 2, 3, 4, 5, 6]], 'expected' => 12],
                    ['name' => 'Нет чётных', 'function' => 'sumEvens', 'args' => [[1, 3, 5]], 'expected' => 0],
                    ['name' => 'Все чётные', 'function' => 'sumEvens', 'args' => [[2, 4, 6]], 'expected' => 12],
                ],
                'difficulty' => 'easy',
                'hints' => ['filter(n => n % 2 === 0) оставляет чётные', 'reduce считает сумму'],
            ],
            [
                'lesson_slug' => 'nodejs-4-1-asinhronnost',
                'title' => 'Задержка',
                'description' => "Напишите функцию `delay(ms)`, которая возвращает промис, разрешающийся через ms миллисекунд.",
                'initial_code' => "function delay(ms) {\n    // Ваш код\n}",
                'solution_code' => "function delay(ms) {\n    return new Promise(resolve => setTimeout(resolve, ms));\n}",
                'test_cases' => [
                    ['name' => 'Задержка', 'function' => 'delay', 'args' => [100], 'expected' => true],
                ],
                'difficulty' => 'medium',
                'hints' => ['Используйте new Promise и setTimeout'],
            ],
            [
                'lesson_slug' => 'nodejs-6-2-rest-api',
                'title' => 'CRUD API',
                'description' => "Напишите функцию `handleRequest(method, path, body)`, имитирующую CRUD:\n- GET /items → список\n- POST /items → добавить\n- DELETE /items/:id → удалить\nВерните объект `{ status, data }`.",
                'initial_code' => "let items = [];\nlet nextId = 1;\n\nfunction handleRequest(method, path, body) {\n    // Ваш код\n    return { status: 404, data: null };\n}",
                'solution_code' => "let items = [];\nlet nextId = 1;\n\nfunction handleRequest(method, path, body) {\n    if (method === 'GET' && path === '/items') {\n        return { status: 200, data: items };\n    }\n    if (method === 'POST' && path === '/items') {\n        const item = { id: nextId++, ...body };\n        items.push(item);\n        return { status: 201, data: item };\n    }\n    if (method === 'DELETE' && path.startsWith('/items/')) {\n        const id = +path.split('/')[2];\n        const idx = items.findIndex(i => i.id === id);\n        if (idx === -1) return { status: 404, data: null };\n        items.splice(idx, 1);\n        return { status: 204, data: null };\n    }\n    return { status: 404, data: null };\n}",
                'test_cases' => [
                    ['name' => 'GET список', 'function' => 'handleRequest', 'args' => ['GET', '/items', null], 'expected' => '200'],
                    ['name' => 'POST создание', 'function' => 'handleRequest', 'args' => ['POST', '/items', ['name' => 'test']], 'expected' => '201'],
                    ['name' => 'DELETE', 'function' => 'handleRequest', 'args' => ['DELETE', '/items/1', null], 'expected' => '204'],
                ],
                'difficulty' => 'medium',
                'hints' => ['Используйте switch или if для методов', 'path.split("/") извлекает id'],
            ],
        ];

        foreach ($exercises as $ex) {
            $lesson = Lesson::where('slug', $ex['lesson_slug'])->first();
            if (!$lesson) continue;

            $existing = \App\Models\CodingExercise::where('lesson_id', $lesson->id)
                ->where('title', $ex['title'])
                ->first();

            if (!$existing) {
                \App\Models\CodingExercise::create([
                    'lesson_id' => $lesson->id,
                    'title' => $ex['title'],
                    'description' => $ex['description'],
                    'initial_code' => $ex['initial_code'],
                    'solution_code' => $ex['solution_code'],
                    'test_cases' => $ex['test_cases'],
                    'language' => 'javascript',
                    'difficulty' => $ex['difficulty'],
                    'hints' => $ex['hints'],
                ]);
            }
        }
    }
}
