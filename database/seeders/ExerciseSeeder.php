<?php

namespace Database\Seeders;

use App\Models\CodingExercise;
use App\Models\Lesson;
use Illuminate\Database\Seeder;

class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        $exercises = [
            // PHP: 3.1 Функции
            [
                'lesson_slug' => 'php-m3-l1',
                'language' => 'php',
                'title' => 'Hello World',
                'description' => "Напишите функцию `hello()`, которая возвращает строку `\"Hello, World!\"`.\n\nФункция не принимает аргументов и должна вернуть ровно `\"Hello, World!\"`.\n\n## Примеры\n\n```php\nhello(); // => \"Hello, World!\"\n```",
                'initial_code' => "<?php\n\nfunction hello() {\n    // Ваш код здесь\n    \n}",
                'solution_code' => "<?php\n\nfunction hello() {\n    return 'Hello, World!';\n}",
                'test_cases' => [
                    ['name' => 'Возвращает правильную строку', 'function' => 'hello', 'args' => [], 'expected' => 'Hello, World!'],
                ],
                'difficulty' => 'easy',
                'hints' => ['Используйте оператор `return` для возврата строки.', 'Не забудьте запятую после "Hello".'],
            ],
            // PHP: 3.2 Область видимости
            [
                'lesson_slug' => 'php-m3-l2',
                'language' => 'php',
                'title' => 'Сумма двух чисел',
                'description' => "Напишите функцию `sum(\$a, \$b)`, которая возвращает сумму двух чисел.\n\n## Примеры\n\n```php\nsum(1, 2);  // => 3\nsum(0, 0);  // => 0\nsum(-1, 1); // => 0\nsum(10, 20); // => 30\n```",
                'initial_code' => "<?php\n\nfunction sum(\$a, \$b) {\n    // Ваш код здесь\n    \n}",
                'solution_code' => "<?php\n\nfunction sum(\$a, \$b) {\n    return \$a + \$b;\n}",
                'test_cases' => [
                    ['name' => 'Положительные числа', 'function' => 'sum', 'args' => [1, 2], 'expected' => 3],
                    ['name' => 'Нули', 'function' => 'sum', 'args' => [0, 0], 'expected' => 0],
                    ['name' => 'Отрицательные числа', 'function' => 'sum', 'args' => [-1, 1], 'expected' => 0],
                    ['name' => 'Большие числа', 'function' => 'sum', 'args' => [10, 20], 'expected' => 30],
                ],
                'difficulty' => 'easy',
                'hints' => ['Используйте оператор `+` для сложения двух чисел.', 'Верните результат через `return`.'],
            ],
            // PHP: 1.2 Переменные
            [
                'lesson_slug' => 'php-m1-l2',
                'language' => 'php',
                'title' => 'Чётное или нечётное',
                'description' => "Напишите функцию `evenOrOdd(\$n)`, которая возвращает строку `\"even\"` если число чётное, `\"odd\"` если нечётное.\n\n## Примеры\n\n```php\nevenOrOdd(4);  // => \"even\"\nevenOrOdd(7);  // => \"odd\"\nevenOrOdd(0);  // => \"even\"\nevenOrOdd(-2); // => \"even\"\n```",
                'initial_code' => "<?php\n\nfunction evenOrOdd(\$n) {\n    // Ваш код здесь\n    \n}",
                'solution_code' => "<?php\n\nfunction evenOrOdd(\$n) {\n    return \$n % 2 === 0 ? 'even' : 'odd';\n}",
                'test_cases' => [
                    ['name' => 'Чётное число', 'function' => 'evenOrOdd', 'args' => [4], 'expected' => 'even'],
                    ['name' => 'Нечётное число', 'function' => 'evenOrOdd', 'args' => [7], 'expected' => 'odd'],
                    ['name' => 'Ноль', 'function' => 'evenOrOdd', 'args' => [0], 'expected' => 'even'],
                    ['name' => 'Отрицательное чётное', 'function' => 'evenOrOdd', 'args' => [-2], 'expected' => 'even'],
                ],
                'difficulty' => 'easy',
                'hints' => ['Используйте оператор остатка от деления `%`.', 'Если `$n % 2 === 0`, число чётное.'],
            ],
            // PHP: 2.1 Массивы
            [
                'lesson_slug' => 'php-m2-l1',
                'language' => 'php',
                'title' => 'Реверс массива',
                'description' => "Напишите функцию `reverseArray(\$arr)`, которая возвращает новый массив с элементами в обратном порядке.\n\nНе изменяйте исходный массив.\n\n## Примеры\n\n```php\nreverseArray([1, 2, 3]);     // => [3, 2, 1]\nreverseArray(['a', 'b']);     // => ['b', 'a']\nreverseArray([]);             // => []\n```",
                'initial_code' => "<?php\n\nfunction reverseArray(\$arr) {\n    // Ваш код здесь\n    \n}",
                'solution_code' => "<?php\n\nfunction reverseArray(\$arr) {\n    return array_reverse(\$arr);\n}",
                'test_cases' => [
                    ['name' => 'Числа', 'function' => 'reverseArray', 'args' => [[1, 2, 3]], 'expected' => [3, 2, 1]],
                    ['name' => 'Строки', 'function' => 'reverseArray', 'args' => [['a', 'b']], 'expected' => ['b', 'a']],
                    ['name' => 'Пустой массив', 'function' => 'reverseArray', 'args' => [[]], 'expected' => []],
                ],
                'difficulty' => 'easy',
                'hints' => ['В PHP есть встроенная функция `array_reverse()`.', 'Также можно пройти массив в обратном цикле.'],
            ],

            // JS: 3.1 Функции
            [
                'lesson_slug' => 'js-m3-l1',
                'language' => 'javascript',
                'title' => 'Факториал',
                'description' => "Напишите функцию `factorial(n)`, которая возвращает факториал неотрицательного числа n.\n\nФакториал 0 равен 1.\n\n## Примеры\n\n```js\nfactorial(0);  // => 1\nfactorial(1);  // => 1\nfactorial(5);  // => 120\nfactorial(10); // => 3628800\n```",
                'initial_code' => "function factorial(n) {\n    // Ваш код здесь\n    \n}",
                'solution_code' => "function factorial(n) {\n    if (n <= 1) return 1;\n    return n * factorial(n - 1);\n}",
                'test_cases' => [
                    ['name' => 'Факториал 0', 'function' => 'factorial', 'args' => [0], 'expected' => 1],
                    ['name' => 'Факториал 1', 'function' => 'factorial', 'args' => [1], 'expected' => 1],
                    ['name' => 'Факториал 5', 'function' => 'factorial', 'args' => [5], 'expected' => 120],
                    ['name' => 'Факториал 10', 'function' => 'factorial', 'args' => [10], 'expected' => 3628800],
                ],
                'difficulty' => 'medium',
                'hints' => ['Факториал n это n * (n-1) * (n-2) * ... * 1.', 'Используйте рекурсию или цикл.', 'Базовый случай: factorial(0) = 1.'],
            ],
            // JS: 2.1 Переменные
            [
                'lesson_slug' => 'js-m2-l1',
                'language' => 'javascript',
                'title' => 'Палиндром',
                'description' => "Напишите функцию `isPalindrome(str)`, которая возвращает `true` если строка является палиндромом, `false` в противном случае.\n\nПалиндром читается одинаково в обоих направлениях. Игнорируйте регистр и неалфавитно-цифровые символы.\n\n## Примеры\n\n```js\nisPalindrome(\"racecar\");                        // => true\nisPalindrome(\"hello\");                          // => false\nisPalindrome(\"A man a plan a canal Panama\");     // => true\nisPalindrome(\"Was it a car or a cat I saw\");     // => true\n```",
                'initial_code' => "function isPalindrome(str) {\n    // Ваш код здесь\n    \n}",
                'solution_code' => "function isPalindrome(str) {\n    const cleaned = str.toLowerCase().replace(/[^a-z0-9]/g, '');\n    return cleaned === cleaned.split('').reverse().join('');\n}",
                'test_cases' => [
                    ['name' => 'Простой палиндром', 'function' => 'isPalindrome', 'args' => ['racecar'], 'expected' => true],
                    ['name' => 'Не палиндром', 'function' => 'isPalindrome', 'args' => ['hello'], 'expected' => false],
                    ['name' => 'Сложный палиндром', 'function' => 'isPalindrome', 'args' => ['A man a plan a canal Panama'], 'expected' => true],
                    ['name' => 'Ещё один', 'function' => 'isPalindrome', 'args' => ['Was it a car or a cat I saw'], 'expected' => true],
                ],
                'difficulty' => 'medium',
                'hints' => ['Сначала приведите строку к нижнему регистру.', 'Удалите неалфавитно-цифровые символы через regex.', 'Сравните строку с её реверсом.'],
            ],
            // JS: 1.2 Строки
            [
                'lesson_slug' => 'js-m1-l2',
                'language' => 'javascript',
                'title' => 'Подсчёт слов',
                'description' => "Напишите функцию `countWords(str)`, которая возвращает объект с количеством каждого слова в строке.\n\nСлова разделены пробелами. Регистр не важен.\n\n## Примеры\n\n```js\ncountWords(\"hello world\");           // => { hello: 1, world: 1 }\ncountWords(\"Hello hello HELLO\");     // => { hello: 3 }\ncountWords(\"\");                       // => {}\n```",
                'initial_code' => "function countWords(str) {\n    // Ваш код здесь\n    \n}",
                'solution_code' => "function countWords(str) {\n    const result = {};\n    if (!str.trim()) return result;\n    str.toLowerCase().split(/\\s+/).forEach(word => {\n        result[word] = (result[word] || 0) + 1;\n    });\n    return result;\n}",
                'test_cases' => [
                    ['name' => 'Два слова', 'function' => 'countWords', 'args' => ['hello world'], 'expected' => ['hello' => 1, 'world' => 1]],
                    ['name' => 'Одно слово 3 раза', 'function' => 'countWords', 'args' => ['Hello hello HELLO'], 'expected' => ['hello' => 3]],
                    ['name' => 'Пустая строка', 'function' => 'countWords', 'args' => [''], 'expected' => []],
                ],
                'difficulty' => 'easy',
                'hints' => ['Используйте `toLowerCase()` для приведения к нижнему регистру.', 'Разбейте строку через `split(/\\s+/)`.', 'Используйте объект для подсчёта.'],
            ],

            // Python: 1.2 Основы
            [
                'lesson_slug' => 'py-m1-l2',
                'language' => 'python',
                'title' => 'Чётное или нечётное',
                'description' => "Напишите функцию `even_or_odd(n)`, которая возвращает `\"even\"` если число чётное, `\"odd\"` если нечётное.\n\n## Примеры\n\n```python\neven_or_odd(4)  # => \"even\"\neven_or_odd(7)  # => \"odd\"\neven_or_odd(0)  # => \"even\"\neven_or_odd(-2) # => \"even\"\n```",
                'initial_code' => "def even_or_odd(n):\n    # Ваш код здесь\n    pass",
                'solution_code' => "def even_or_odd(n):\n    return \"even\" if n % 2 == 0 else \"odd\"",
                'test_cases' => [
                    ['name' => 'Чётное число', 'function' => 'even_or_odd', 'args' => [4], 'expected' => 'even'],
                    ['name' => 'Нечётное число', 'function' => 'even_or_odd', 'args' => [7], 'expected' => 'odd'],
                    ['name' => 'Ноль', 'function' => 'even_or_odd', 'args' => [0], 'expected' => 'even'],
                    ['name' => 'Отрицательное чётное', 'function' => 'even_or_odd', 'args' => [-2], 'expected' => 'even'],
                ],
                'difficulty' => 'easy',
                'hints' => ['Используйте оператор остатка от деления `%`.', 'Если `n % 2 == 0`, число чётное.'],
            ],
            // Python: 2.1 Списки
            [
                'lesson_slug' => 'py-m2-l1',
                'language' => 'python',
                'title' => 'FizzBuzz',
                'description' => "Напишите функцию `fizzbuzz(n)`, которая возвращает список строк от 1 до n.\n\n- Для чисел, кратных 3, используйте `\"Fizz\"` вместо числа.\n- Для чисел, кратных 5, используйте `\"Buzz\"`.\n- Для чисел, кратных 3 и 5, используйте `\"FizzBuzz\"`.\n\n## Примеры\n\n```python\nfizzbuzz(5)  # => [\"1\", \"2\", \"Fizz\", \"4\", \"Buzz\"]\nfizzbuzz(15) # => ..., \"FizzBuzz\" на позиции 14\n```",
                'initial_code' => "def fizzbuzz(n):\n    # Ваш код здесь\n    pass",
                'solution_code' => "def fizzbuzz(n):\n    result = []\n    for i in range(1, n + 1):\n        if i % 15 == 0:\n            result.append(\"FizzBuzz\")\n        elif i % 3 == 0:\n            result.append(\"Fizz\")\n        elif i % 5 == 0:\n            result.append(\"Buzz\")\n        else:\n            result.append(str(i))\n    return result",
                'test_cases' => [
                    ['name' => 'FizzBuzz(5)', 'function' => 'fizzbuzz', 'args' => [5], 'expected' => ['1', '2', 'Fizz', '4', 'Buzz']],
                    ['name' => 'FizzBuzz(15)', 'function' => 'fizzbuzz', 'args' => [15], 'expected' => ['1', '2', 'Fizz', '4', 'Buzz', 'Fizz', '7', '8', 'Fizz', 'Buzz', '11', 'Fizz', '13', '14', 'FizzBuzz']],
                ],
                'difficulty' => 'medium',
                'hints' => ['Сначала проверьте делимость на 15 (и на 3, и на 5).', 'Затем проверьте делимость на 3, затем на 5.', 'В остальных случаях преобразуйте число в строку.'],
            ],
        ];

        foreach ($exercises as $data) {
            $lesson = Lesson::where('slug', $data['lesson_slug'])->first();
            if (!$lesson) {
                $this->command?->warn("Урок не найден: {$data['lesson_slug']}, пропускаем: {$data['title']}");
                continue;
            }

            // Don't duplicate
            if (CodingExercise::where('lesson_id', $lesson->id)->where('title', $data['title'])->exists()) {
                $this->command?->info("Упражнение уже существует: {$data['title']}");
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

            $this->command?->info("Создано упражнение: {$data['title']} для урока: {$lesson->title}");
        }
    }
}
