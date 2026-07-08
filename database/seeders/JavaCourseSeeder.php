<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JavaCourseSeeder extends Seeder
{
    public function run(): void
    {
        $data = require __DIR__ . '/data/java_course_data.php';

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
                'lesson_slug' => 'java-1-2-peremennye',
                'title' => 'Hello World',
                'description' => "Напишите класс `Main` с методом `main`, который выводит `\"Hello, Java!\"`.\n\n```java\npublic class Main {\n    public static void main(String[] args) {\n        // Ваш код\n    }\n}\n```",
                'initial_code' => "public class Main {\n    public static void main(String[] args) {\n        \n    }\n}",
                'solution_code' => "public class Main {\n    public static void main(String[] args) {\n        System.out.println(\"Hello, Java!\");\n    }\n}",
                'test_cases' => [
                    ['name' => 'Вывод', 'function' => 'main', 'args' => [], 'expected' => 'Hello, Java!'],
                ],
                'difficulty' => 'easy',
                'hints' => ['Используйте System.out.println()'],
            ],
            [
                'lesson_slug' => 'java-1-3-operatory',
                'title' => 'Калькулятор',
                'description' => "Напишите метод `calculate(int a, int b, char op)`, который выполняет операцию:\n- `+` — сложение\n- `-` — вычитание\n- `*` — умножение\n- `/` — деление (целочисленное)\n\nВерните результат.",
                'initial_code' => "public class Main {\n    public static int calculate(int a, int b, char op) {\n        // Ваш код\n        return 0;\n    }\n}",
                'solution_code' => "public class Main {\n    public static int calculate(int a, int b, char op) {\n        return switch (op) {\n            case '+' -> a + b;\n            case '-' -> a - b;\n            case '*' -> a * b;\n            case '/' -> a / b;\n            default -> 0;\n        };\n    }\n}",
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
                'lesson_slug' => 'java-2-2-cikly',
                'title' => 'Факториал',
                'description' => "Напишите метод `factorial(int n)`, который возвращает факториал числа n.\n\n```\nfactorial(5) = 120\nfactorial(0) = 1\n```",
                'initial_code' => "public class Main {\n    public static long factorial(int n) {\n        // Ваш код\n        return 0;\n    }\n}",
                'solution_code' => "public class Main {\n    public static long factorial(int n) {\n        long result = 1;\n        for (int i = 2; i <= n; i++) {\n            result *= i;\n        }\n        return result;\n    }\n}",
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
                'lesson_slug' => 'java-4-1-klassy',
                'title' => 'Класс Rectangle',
                'description' => "Создайте класс `Rectangle` с:\n- приватными полями `width` и `height`\n- конструктором `Rectangle(double w, double h)`\n- методом `getArea()` — площадь\n- методом `getPerimeter()` — периметр",
                'initial_code' => "public class Rectangle {\n    // Ваш код\n}",
                'solution_code' => "public class Rectangle {\n    private double width;\n    private double height;\n\n    public Rectangle(double w, double h) {\n        this.width = w;\n        this.height = h;\n    }\n\n    public double getArea() { return width * height; }\n    public double getPerimeter() { return 2 * (width + height); }\n}",
                'test_cases' => [
                    ['name' => 'Площадь', 'function' => 'getArea', 'args' => [4, 5], 'expected' => 20.0],
                    ['name' => 'Периметр', 'function' => 'getPerimeter', 'args' => [4, 5], 'expected' => 18.0],
                ],
                'difficulty' => 'easy',
                'hints' => ['Площадь = width * height', 'Периметр = 2 * (width + height)'],
            ],
            [
                'lesson_slug' => 'java-4-2-nasledovanie',
                'title' => 'Иерархия фигур',
                'description' => "Создайте:\n- абстрактный класс `Shape` с抽象ным методом `getArea()`\n- класс `Circle extends Shape` (радиус, конструктор, getArea)\n- класс `Square extends Shape` (сторона, конструктор, getArea)",
                'initial_code' => "abstract class Shape {\n    abstract double getArea();\n}\n\nclass Circle extends Shape {\n    // Ваш код\n}\n\nclass Square extends Shape {\n    // Ваш код\n}",
                'solution_code' => "abstract class Shape {\n    abstract double getArea();\n}\n\nclass Circle extends Shape {\n    double radius;\n    Circle(double r) { this.radius = r; }\n    @Override double getArea() { return Math.PI * radius * radius; }\n}\n\nclass Square extends Shape {\n    double side;\n    Square(double s) { this.side = s; }\n    @Override double getArea() { return side * side; }\n}",
                'test_cases' => [
                    ['name' => 'Circle area', 'function' => 'getArea', 'args' => [5], 'expected' => 78.54],
                    ['name' => 'Square area', 'function' => 'getArea', 'args' => [4], 'expected' => 16.0],
                ],
                'difficulty' => 'medium',
                'hints' => ['Площадь круга = PI * r^2', 'Площадь квадрата = side * side'],
            ],
            [
                'lesson_slug' => 'java-5-2-map-set',
                'title' => 'Подсчёт слов',
                'description' => "Напишите метод `countWords(String text)`, который возвращает HashMap с количеством каждого слова.\n\n```java\ncountWords(\"hello world hello\") // {hello=2, world=1}\n```",
                'initial_code' => "import java.util.HashMap;\n\npublic class Main {\n    public static HashMap<String, Integer> countWords(String text) {\n        // Ваш код\n        return new HashMap<>();\n    }\n}",
                'solution_code' => "import java.util.HashMap;\n\npublic class Main {\n    public static HashMap<String, Integer> countWords(String text) {\n        HashMap<String, Integer> map = new HashMap<>();\n        for (String word : text.split(\" \")) {\n            map.merge(word, 1, Integer::sum);\n        }\n        return map;\n    }\n}",
                'test_cases' => [
                    ['name' => '2 слова', 'function' => 'countWords', 'args' => ['hello world hello'], 'expected' => '2'],
                    ['name' => '1 слово', 'function' => 'countWords', 'args' => ['test'], 'expected' => '1'],
                ],
                'difficulty' => 'medium',
                'hints' => ['Используйте split(" ") для разбиения', 'map.merge(key, 1, Integer::sum) увеличивает счётчик'],
            ],
            [
                'lesson_slug' => 'java-8-1-lambda',
                'title' => 'Фильтрация списка',
                'description' => "Напишите метод `filterAdult(List<Person> people)`, который возвращает список людей старше 18 лет.\n\n```java\nrecord Person(String name, int age) {}\n```",
                'initial_code' => "import java.util.List;\nimport java.util.stream.Collectors;\n\nrecord Person(String name, int age) {}\n\npublic class Main {\n    public static List<Person> filterAdult(List<Person> people) {\n        // Ваш код\n        return List.of();\n    }\n}",
                'solution_code' => "import java.util.List;\nimport java.util.stream.Collectors;\n\nrecord Person(String name, int age) {}\n\npublic class Main {\n    public static List<Person> filterAdult(List<Person> people) {\n        return people.stream()\n            .filter(p -> p.age() >= 18)\n            .collect(Collectors.toList());\n    }\n}",
                'test_cases' => [
                    ['name' => 'Фильтр', 'function' => 'filterAdult', 'args' => [[['Alice', 20], ['Bob', 15], ['Charlie', 25]]], 'expected' => 2],
                ],
                'difficulty' => 'medium',
                'hints' => ['Используйте stream().filter().collect()'],
            ],
            [
                'lesson_slug' => 'java-8-2-streams',
                'title' => 'Сумма чётных чисел',
                'description' => "Напишите метод `sumOfEvens(List<Integer> numbers)`, который возвращает сумму всех чётных чисел.",
                'initial_code' => "import java.util.List;\n\npublic class Main {\n    public static int sumOfEvens(List<Integer> numbers) {\n        // Ваш код\n        return 0;\n    }\n}",
                'solution_code' => "import java.util.List;\n\npublic class Main {\n    public static int sumOfEvens(List<Integer> numbers) {\n        return numbers.stream()\n            .filter(n -> n % 2 == 0)\n            .mapToInt(Integer::intValue)\n            .sum();\n    }\n}",
                'test_cases' => [
                    ['name' => 'Чётные', 'function' => 'sumOfEvens', 'args' => [[1, 2, 3, 4, 5, 6]], 'expected' => 12],
                    ['name' => 'Нет чётных', 'function' => 'sumOfEvens', 'args' => [[1, 3, 5]], 'expected' => 0],
                    ['name' => 'Все чётные', 'function' => 'sumOfEvens', 'args' => [[2, 4, 6]], 'expected' => 12],
                ],
                'difficulty' => 'easy',
                'hints' => ['filter(n -> n % 2 == 0) — оставить чётные', 'mapToInt().sum() — сумма'],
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
                    'language' => 'java',
                    'difficulty' => $ex['difficulty'],
                    'hints' => $ex['hints'],
                ]);
            }
        }
    }
}
