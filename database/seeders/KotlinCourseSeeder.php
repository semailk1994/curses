<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KotlinCourseSeeder extends Seeder
{
    public function run(): void
    {
        $data = require __DIR__ . '/data/kotlin_course_data.php';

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
                'lesson_slug' => 'kotlin-1-2-peremennye',
                'title' => 'Привет, Kotlin!',
                'description' => "Напишите функцию `main()`, которая выводит `\"Hello, Kotlin!\"`.\n\n```kotlin\nfun main() {\n    // Ваш код\n}\n```",
                'initial_code' => "fun main() {\n    \n}",
                'solution_code' => "fun main() {\n    println(\"Hello, Kotlin!\")\n}",
                'test_cases' => [
                    ['name' => 'Вывод', 'function' => 'main', 'args' => [], 'expected' => 'Hello, Kotlin!'],
                ],
                'difficulty' => 'easy',
                'hints' => ['Используйте println() для вывода в консоль'],
            ],
            [
                'lesson_slug' => 'kotlin-1-3-operatory',
                'title' => 'Калькулятор',
                'description' => "Напишите функцию `calculate(a: Int, b: Int, op: Char): Int`, которая выполняет операцию:\n- `+` — сложение\n- `-` — вычитание\n- `*` — умножение\n- `/` — деление",
                'initial_code' => "fun calculate(a: Int, b: Int, op: Char): Int {\n    // Ваш код\n    return 0\n}",
                'solution_code' => "fun calculate(a: Int, b: Int, op: Char): Int = when (op) {\n    '+' -> a + b\n    '-' -> a - b\n    '*' -> a * b\n    '/' -> a / b\n    else -> 0\n}",
                'test_cases' => [
                    ['name' => 'Сложение', 'function' => 'calculate', 'args' => [2, 3, '+'], 'expected' => 5],
                    ['name' => 'Вычитание', 'function' => 'calculate', 'args' => [10, 4, '-'], 'expected' => 6],
                    ['name' => 'Умножение', 'function' => 'calculate', 'args' => [3, 7, '*'], 'expected' => 21],
                    ['name' => 'Деление', 'function' => 'calculate', 'args' => [15, 3, '/'], 'expected' => 5],
                ],
                'difficulty' => 'easy',
                'hints' => ['Используйте when-expression'],
            ],
            [
                'lesson_slug' => 'kotlin-2-2-cikly',
                'title' => 'Факториал',
                'description' => "Напишите функцию `factorial(n: Int): Long`, которая возвращает факториал числа n.\n\n```\nfactorial(5) = 120\nfactorial(0) = 1\n```",
                'initial_code' => "fun factorial(n: Int): Long {\n    // Ваш код\n    return 0\n}",
                'solution_code' => "fun factorial(n: Int): Long {\n    var result = 1L\n    for (i in 2..n) {\n        result *= i\n    }\n    return result\n}",
                'test_cases' => [
                    ['name' => 'factorial(5)', 'function' => 'factorial', 'args' => [5], 'expected' => 120],
                    ['name' => 'factorial(0)', 'function' => 'factorial', 'args' => [0], 'expected' => 1],
                    ['name' => 'factorial(1)', 'function' => 'factorial', 'args' => [1], 'expected' => 1],
                    ['name' => 'factorial(10)', 'function' => 'factorial', 'args' => [10], 'expected' => 3628800],
                ],
                'difficulty' => 'easy',
                'hints' => ['Используйте цикл for с диапазоном 2..n'],
            ],
            [
                'lesson_slug' => 'kotlin-4-1-null-safety',
                'title' => 'Безопасная длина строки',
                'description' => "Напишите функцию `safeLength(s: String?): Int`, которая возвращает длину строки, или 0 если строка null.\n\n```kotlin\nsafeLength(\"Hello\")  // 5\nsafeLength(null)      // 0\n```",
                'initial_code' => "fun safeLength(s: String?): Int {\n    // Ваш код\n    return 0\n}",
                'solution_code' => "fun safeLength(s: String?): Int = s?.length ?: 0",
                'test_cases' => [
                    ['name' => 'Непустая строка', 'function' => 'safeLength', 'args' => ['Hello'], 'expected' => 5],
                    ['name' => 'null', 'function' => 'safeLength', 'args' => [null], 'expected' => 0],
                    ['name' => 'Пустая строка', 'function' => 'safeLength', 'args' => [''], 'expected' => 0],
                ],
                'difficulty' => 'easy',
                'hints' => ['Используйте safe-call ?.', 'Используйте elvis-оператор ?:'],
            ],
            [
                'lesson_slug' => 'kotlin-5-1-klassy',
                'title' => 'Класс Rectangle',
                'description' => "Создайте data-класс `Rectangle(width: Double, height: Double)` с:\n- вычисляемым свойством `area: Double`\n- вычисляемым свойством `perimeter: Double`",
                'initial_code' => "data class Rectangle(val width: Double, val height: Double) {\n    // Ваш код\n}",
                'solution_code' => "data class Rectangle(val width: Double, val height: Double) {\n    val area: Double get() = width * height\n    val perimeter: Double get() = 2 * (width + height)\n}",
                'test_cases' => [
                    ['name' => 'Площадь', 'function' => 'area', 'args' => [4.0, 5.0], 'expected' => 20.0],
                    ['name' => 'Периметр', 'function' => 'perimeter', 'args' => [4.0, 5.0], 'expected' => 18.0],
                ],
                'difficulty' => 'easy',
                'hints' => ['Площадь = width * height', 'Периметр = 2 * (width + height)'],
            ],
            [
                'lesson_slug' => 'kotlin-5-2-nasledovanie',
                'title' => 'Иерархия фигур',
                'description' => "Создайте:\n- абстрактный класс `Shape` с абстрактным методом `area(): Double`\n- класс `Circle(radius: Double)` наследник Shape\n- класс `Square(side: Double)` наследник Shape",
                'initial_code' => "abstract class Shape {\n    abstract fun area(): Double\n}\n\nclass Circle(val radius: Double) : Shape() {\n    // Ваш код\n}\n\nclass Square(val side: Double) : Shape() {\n    // Ваш код\n}",
                'solution_code' => "abstract class Shape {\n    abstract fun area(): Double\n}\n\nclass Circle(val radius: Double) : Shape() {\n    override fun area() = Math.PI * radius * radius\n}\n\nclass Square(val side: Double) : Shape() {\n    override fun area() = side * side\n}",
                'test_cases' => [
                    ['name' => 'Circle area', 'function' => 'area', 'args' => [5.0], 'expected' => 78.54],
                    ['name' => 'Square area', 'function' => 'area', 'args' => [4.0], 'expected' => 16.0],
                ],
                'difficulty' => 'medium',
                'hints' => ['Площадь круга = PI * r^2', 'Площадь квадрата = side * side'],
            ],
            [
                'lesson_slug' => 'kotlin-6-1-kollektsii',
                'title' => 'Подсчёт слов',
                'description' => "Напишите функцию `countWords(text: String): Map<String, Int>`, которая возвращает Map с количеством каждого слова.\n\n```kotlin\ncountWords(\"hello world hello\") // {hello=2, world=1}\n```",
                'initial_code' => "fun countWords(text: String): Map<String, Int> {\n    // Ваш код\n    return emptyMap()\n}",
                'solution_code' => "fun countWords(text: String): Map<String, Int> {\n    return text.split(\" \")\n        .groupingBy { it }\n        .eachCount()\n}",
                'test_cases' => [
                    ['name' => '2 слова', 'function' => 'countWords', 'args' => ['hello world hello'], 'expected' => '{hello=2, world=1}'],
                    ['name' => '1 слово', 'function' => 'countWords', 'args' => ['test'], 'expected' => '{test=1}'],
                ],
                'difficulty' => 'medium',
                'hints' => ['Используйте split(" ") для разбиения', 'groupingBy { it }.eachCount() подсчитывает'],
            ],
            [
                'lesson_slug' => 'kotlin-7-1-lambdy',
                'title' => 'Фильтрация и преобразование',
                'description' => "Напишите функцию `filterAndTransform(numbers: List<Int>): List<String>`, которая:\n1. Фильтрует только чётные числа\n2. Преобразует каждое в строку \"Num: X\"\n\n```kotlin\nfilterAndTransform(listOf(1, 2, 3, 4)) // [\"Num: 2\", \"Num: 4\"]\n```",
                'initial_code' => "fun filterAndTransform(numbers: List<Int>): List<String> {\n    // Ваш код\n    return emptyList()\n}",
                'solution_code' => "fun filterAndTransform(numbers: List<Int>): List<String> {\n    return numbers\n        .filter { it % 2 == 0 }\n        .map { \"Num: \$it\" }\n}",
                'test_cases' => [
                    ['name' => 'Чётные', 'function' => 'filterAndTransform', 'args' => [[1, 2, 3, 4]], 'expected' => '2'],
                    ['name' => 'Нет чётных', 'function' => 'filterAndTransform', 'args' => [[1, 3, 5]], 'expected' => '0'],
                ],
                'difficulty' => 'easy',
                'hints' => ['filter { it % 2 == 0 } — оставить чётные', 'map { \"Num: \$it\" } — преобразовать'],
            ],
            [
                'lesson_slug' => 'kotlin-7-1-lambdy',
                'title' => 'Сумма чётных',
                'description' => "Напишите функцию `sumOfEvens(numbers: List<Int>): Int`, которая возвращает сумму всех чётных чисел.\n\n```kotlin\nsumOfEvens(listOf(1, 2, 3, 4, 5, 6)) // 12\n```",
                'initial_code' => "fun sumOfEvens(numbers: List<Int>): Int {\n    // Ваш код\n    return 0\n}",
                'solution_code' => "fun sumOfEvens(numbers: List<Int>): Int {\n    return numbers\n        .filter { it % 2 == 0 }\n        .sum()\n}",
                'test_cases' => [
                    ['name' => 'Чётные', 'function' => 'sumOfEvens', 'args' => [[1, 2, 3, 4, 5, 6]], 'expected' => 12],
                    ['name' => 'Нет чётных', 'function' => 'sumOfEvens', 'args' => [[1, 3, 5]], 'expected' => 0],
                    ['name' => 'Все чётные', 'function' => 'sumOfEvens', 'args' => [[2, 4, 6]], 'expected' => 12],
                ],
                'difficulty' => 'easy',
                'hints' => ['filter { it % 2 == 0 } — оставить чётные', '.sum() — сумма'],
            ],
            [
                'lesson_slug' => 'kotlin-8-1-korutiny',
                'title' => 'Параллельная загрузка',
                'description' => "Напишите функцию `parallelFetch()`, которая:\n1. Запускает 3 асинхронные задачи\n2. Каждая возвращает свою строку\n3. Объединяет результаты\n\n```kotlin\nsuspend fun parallelFetch(): String {\n    // Ваш код\n    return \"\"\n}\n```",
                'initial_code' => "import kotlinx.coroutines.*\n\nsuspend fun parallelFetch(): String {\n    // Ваш код\n    return \"\"\n}",
                'solution_code' => "import kotlinx.coroutines.*\n\nsuspend fun parallelFetch(): String = coroutineScope {\n    val d1 = async { \"A\" }\n    val d2 = async { \"B\" }\n    val d3 = async { \"C\" }\n    d1.await() + d2.await() + d3.await()\n}",
                'test_cases' => [
                    ['name' => 'Объединение', 'function' => 'parallelFetch', 'args' => [], 'expected' => 'ABC'],
                ],
                'difficulty' => 'medium',
                'hints' => ['Используйте async для параллельных задач', 'await() для получения результата'],
            ],
            [
                'lesson_slug' => 'kotlin-9-1-generics',
                'title' => 'Дженерик-стек',
                'description' => "Реализуйте класс `Stack<T>` с методами:\n- `push(item: T)` — добавить элемент\n- `pop(): T` — удалить и вернуть верхний\n- `peek(): T` — вернуть верхний\n- `isEmpty(): Boolean` — проверка на пустоту",
                'initial_code' => "class Stack<T> {\n    // Ваш код\n}",
                'solution_code' => "class Stack<T> {\n    private val elements = mutableListOf<T>()\n\n    fun push(element: T) = elements.add(element)\n    fun pop(): T = elements.removeAt(elements.lastIndex)\n    fun peek(): T = elements.last()\n    fun isEmpty(): Boolean = elements.isEmpty()\n}",
                'test_cases' => [
                    ['name' => 'Push и Pop', 'function' => 'testStack', 'args' => [], 'expected' => 'OK'],
                ],
                'difficulty' => 'medium',
                'hints' => ['Используйте MutableList<T> для хранения элементов'],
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
                    'language' => 'kotlin',
                    'difficulty' => $ex['difficulty'],
                    'hints' => $ex['hints'],
                ]);
            }
        }
    }
}
