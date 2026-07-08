<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LinuxCourseSeeder extends Seeder
{
    public function run(): void
    {
        $data = require __DIR__ . '/data/linux_course_data.php';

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
                'lesson_slug' => 'linux-1-2-fajly',
                'title' => 'Навигация по файловой системе',
                'description' => "Выполните команды в правильном порядке:\n1. Перейти в директорию /etc\n2. Посмотреть список файлов\n3. Вернуться в домашнюю директорию\n\nЗапишите финальный путь после `pwd`.",
                'initial_code' => "# Выполните команды по порядку:\n# 1. cd /etc\n# 2. ls\n# 3. cd ~\n# 4. pwd",
                'solution_code' => "cd /etc\nls\ncd ~\npwd",
                'test_cases' => [
                    ['name' => 'PWD', 'function' => 'pwd', 'args' => [], 'expected' => '~'],
                ],
                'difficulty' => 'easy',
                'hints' => ['cd ~ возвращает в домашнюю директорию'],
            ],
            [
                'lesson_slug' => 'linux-1-3-prava',
                'title' => 'Настройка прав',
                'description' => "Дан файл `script.sh`. Установите права:\n- Владелец: чтение + запись + выполнение (7)\n- Группа: чтение + выполнение (5)\n- Остальные: только чтение (4)\n\nКакая команда chmod установит эти права?",
                'initial_code' => "# Установите права 754 на файл script.sh\n# chmod ??? script.sh",
                'solution_code' => "chmod 754 script.sh",
                'test_cases' => [
                    ['name' => 'Права', 'function' => 'chmod', 'args' => ['754', 'script.sh'], 'expected' => '754'],
                ],
                'difficulty' => 'easy',
                'hints' => ['7=rwx, 5=r-x, 4=r--'],
            ],
            [
                'lesson_slug' => 'linux-3-1-processy',
                'title' => 'Мониторинг процессов',
                'description' => "Напишите bash-скрипт, который проверяет, запущен ли процесс `nginx`.\nЕсли не запущен — выводит предупреждение.",
                'initial_code' => "#!/bin/bash\n# Проверьте, запущен ли nginx\n",
                'solution_code' => "#!/bin/bash\nif pgrep -x nginx > /dev/null; then\n    echo \"Nginx запущен\"\nelse\n    echo \"ВНИМАНИЕ: Nginx не запущен!\"\nfi",
                'test_cases' => [
                    ['name' => 'Nginx running', 'function' => 'check', 'args' => ['running'], 'expected' => 'running'],
                    ['name' => 'Nginx stopped', 'function' => 'check', 'args' => ['stopped'], 'expected' => 'stopped'],
                ],
                'difficulty' => 'easy',
                'hints' => ['pgrep -x nginx проверяет наличие процесса'],
            ],
            [
                'lesson_slug' => 'linux-5-1-skripty',
                'title' => 'Бэкап скрипт',
                'description' => "Напишите функцию `backup(src, dest)`, которая создаёт архив `backup_ДАТА.tar.gz` из директории `src` в `dest`.",
                'initial_code' => "backup() {\n    local src=$1\n    local dest=$2\n    # Ваш код\n}",
                'solution_code' => "backup() {\n    local src=\$1\n    local dest=\$2\n    local date=\$(date +%Y%m%d_%H%M%S)\n    mkdir -p \"\$dest\"\n    tar -czf \"\$dest/backup_\$date.tar.gz\" \"\$src\"\n    echo \"Бэкап создан: \$dest/backup_\$date.tar.gz\"\n}",
                'test_cases' => [
                    ['name' => 'Бэкап', 'function' => 'backup', 'args' => ['/var/www', '/backups'], 'expected' => 'created'],
                ],
                'difficulty' => 'medium',
                'hints' => ['date +%Y%m%d_%H%M%S форматирует дату', 'tar -czf создаёт gzip-архив'],
            ],
            [
                'lesson_slug' => 'linux-9-1-docker',
                'title' => 'Dockerfile',
                'description' => "Создайте Dockerfile для Node.js приложения:\n1. Базовый образ: node:20-alpine\n2. Рабочая директория: /app\n3. Копировать package.json\n4. Установить зависимости\n5. Копировать код\n6. Открыть порт 3000\n7. Запуск: node server.js",
                'initial_code' => "# Напишите Dockerfile\nFROM \n\n",
                'solution_code' => "FROM node:20-alpine\nWORKDIR /app\nCOPY package*.json ./\nRUN npm ci --only=production\nCOPY . .\nEXPOSE 3000\nCMD [\"node\", \"server.js\"]",
                'test_cases' => [
                    ['name' => 'FROM', 'function' => 'check', 'args' => ['FROM'], 'expected' => 'FROM'],
                    ['name' => 'CMD', 'function' => 'check', 'args' => ['CMD'], 'expected' => 'CMD'],
                ],
                'difficulty' => 'medium',
                'hints' => ['FROM — базовый образ', 'CMD — команда запуска'],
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
                    'language' => 'bash',
                    'difficulty' => $ex['difficulty'],
                    'hints' => $ex['hints'],
                ]);
            }
        }
    }
}
