<?php

namespace Database\Seeders;

use App\Models\CodingExercise;
use App\Models\Lesson;
use Illuminate\Database\Seeder;

class AllCoursesExerciseSeeder extends Seeder
{
    public function run(): void
    {
        $exercises = array_merge(
            $this->phpExercises(),
            $this->jsExercises(),
            $this->pythonExercises(),
            $this->laravelExercises(),
            $this->symfonyExercises(),
        );

        foreach ($exercises as $data) {
            $lesson = Lesson::where('slug', $data['lesson_slug'])->first();
            if (!$lesson) {
                $this->command?->warn("  Урок не найден: {$data['lesson_slug']}, пропуск: {$data['title']}");
                continue;
            }

            if (CodingExercise::where('lesson_id', $lesson->id)->where('title', $data['title'])->exists()) {
                $this->command?->info("  Уже существует: {$data['title']}");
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

            $this->command?->info("  + {$data['title']} → {$lesson->slug}");
        }
    }

    // ─── PHP Course ───────────────────────────────────────────────

    private function phpExercises(): array
    {
        return [
            [
                'lesson_slug' => 'php-1-2-peremennye',
                'language' => 'php',
                'title' => 'Обмен переменных',
                'description' => "Напишите функцию `swap(\$a, \$b)`, которая возвращает массив из двух элементов в обратном порядке.\n\n## Примеры\n\n```php\nswap(1, 2);    // => [2, 1]\nswap('a', 'b'); // => ['b', 'a']\nswap(0, 5);    // => [5, 0]\n```",
                'initial_code' => "<?php\n\nfunction swap(\$a, \$b) {\n    // Ваш код здесь\n    \n}",
                'solution_code' => "<?php\n\nfunction swap(\$a, \$b) {\n    return [\$b, \$a];\n}",
                'test_cases' => [
                    ['name' => 'Числа', 'function' => 'swap', 'args' => [1, 2], 'expected' => [2, 1]],
                    ['name' => 'Строки', 'function' => 'swap', 'args' => ['a', 'b'], 'expected' => ['b', 'a']],
                    ['name' => 'Ноль и пять', 'function' => 'swap', 'args' => [0, 5], 'expected' => [5, 0]],
                ],
                'difficulty' => 'easy',
                'hints' => ['Верните массив с элементами в обратном порядке.', 'Используйте `return [\$b, \$a];`'],
            ],
            [
                'lesson_slug' => 'php-2-1-stroki',
                'language' => 'php',
                'title' => 'Палиндром',
                'description' => "Напишите функцию `isPalindrome(\$str)`, которая возвращает `true` если строка является палиндромом (читается одинаково в обоих направлениях, без учёта регистра и пробелов).\n\n## Примеры\n\n```php\nisPalindrome('racecar');               // => true\nisPalindrome('hello');                  // => false\nisPalindrome('A man a plan a canal Panama'); // => true\n```",
                'initial_code' => "<?php\n\nfunction isPalindrome(\$str) {\n    // Ваш код здесь\n    \n}",
                'solution_code' => "<?php\n\nfunction isPalindrome(\$str) {\n    \$cleaned = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', \$str));\n    return \$cleaned === strrev(\$cleaned);\n}",
                'test_cases' => [
                    ['name' => 'Простой палиндром', 'function' => 'isPalindrome', 'args' => ['racecar'], 'expected' => true],
                    ['name' => 'Не палиндром', 'function' => 'isPalindrome', 'args' => ['hello'], 'expected' => false],
                    ['name' => 'Сложный палиндром', 'function' => 'isPalindrome', 'args' => ['A man a plan a canal Panama'], 'expected' => true],
                    ['name' => 'Пустая строка', 'function' => 'isPalindrome', 'args' => [''], 'expected' => true],
                ],
                'difficulty' => 'easy',
                'hints' => ['Приведите строку к нижнему регистру через `strtolower()`.', 'Удалите пробелы и знаки препинания через `preg_replace()`.', 'Сравните строку с её реверсом через `strrev()`.'],
            ],
            [
                'lesson_slug' => 'php-3-1-massivy',
                'language' => 'php',
                'title' => 'Группировка по первому символу',
                'description' => "Напишите функцию `groupByFirst(\$arr)`, которая группирует слова по первому символу и возвращает ассоциативный массив.\n\n## Примеры\n\n```php\ngroupByFirst(['apple', 'banana', 'avocado', 'cherry']);\n// => ['a' => ['apple', 'avocado'], 'b' => ['banana'], 'c' => ['cherry']]\n```",
                'initial_code' => "<?php\n\nfunction groupByFirst(\$arr) {\n    // Ваш код здесь\n    \n}",
                'solution_code' => "<?php\n\nfunction groupByFirst(\$arr) {\n    \$result = [];\n    foreach (\$arr as \$word) {\n        \$key = strtolower(\$word[0]);\n        \$result[\$key][] = \$word;\n    }\n    return \$result;\n}",
                'test_cases' => [
                    ['name' => 'Четыре слова', 'function' => 'groupByFirst', 'args' => [['apple', 'banana', 'avocado', 'cherry']], 'expected' => ['a' => ['apple', 'avocado'], 'b' => ['banana'], 'c' => ['cherry']]],
                    ['name' => 'Одно слово', 'function' => 'groupByFirst', 'args' => [['hello']], 'expected' => ['h' => ['hello']]],
                    ['name' => 'Пустой массив', 'function' => 'groupByFirst', 'args' => [[]], 'expected' => []],
                ],
                'difficulty' => 'medium',
                'hints' => ['Используйте цикл `foreach` для обхода массива.', 'Первый символ строки — это `$word[0]`.', 'Используйте ассоциативный массив для группировки.'],
            ],
            [
                'lesson_slug' => 'php-4-1-funkcii',
                'language' => 'php',
                'title' => 'Композиция функций',
                'description' => "Напишите функцию `compose(\$fns)`, которая принимает массив функций и возвращает новую функцию, применяющую их последовательно справа налево.\n\n## Примеры\n\n```php\n\$double = fn(\$x) => \$x * 2;\n\$inc = fn(\$x) => \$x + 1;\n\$composed = compose([\$double, \$inc]);\n\$composed(3); // => 8 (inc(3) = 4, double(4) = 8)\n```",
                'initial_code' => "<?php\n\nfunction compose(\$fns) {\n    // Ваш код здесь\n    \n}\n\n// Тестовая функция\nfunction test_compose() {\n    \$double = function(\$x) { return \$x * 2; };\n    \$inc = function(\$x) { return \$x + 1; };\n    \$fn = compose([\$double, \$inc]);\n    return \$fn(3) === 8 ? 'ok' : 'FAIL';\n}",
                'solution_code' => "<?php\n\nfunction compose(\$fns) {\n    return function (\$x) use (\$fns) {\n        \$result = \$x;\n        foreach (array_reverse(\$fns) as \$fn) {\n            \$result = \$fn(\$result);\n        }\n        return \$result;\n    };\n}\n\nfunction test_compose() {\n    \$double = function(\$x) { return \$x * 2; };\n    \$inc = function(\$x) { return \$x + 1; };\n    \$fn = compose([\$double, \$inc]);\n    return \$fn(3) === 8 ? 'ok' : 'FAIL';\n}",
                'test_cases' => [
                    ['name' => 'Композиция', 'function' => 'test_compose', 'args' => [], 'expected' => 'ok'],
                ],
                'difficulty' => 'hard',
                'hints' => ['Используйте `array_reverse()` для применения функций справа налево.', 'Замыкание (closure) возвращает результат через `use`.'],
            ],
            [
                'lesson_slug' => 'php-4-4-rekursiya',
                'language' => 'php',
                'title' => 'Плоский массив (flatten)',
                'description' => "Напишите функцию `flatten(\$arr)`, которая рекурсивно «выравнивает» вложенный массив, убирая все уровни вложенности.\n\n## Примеры\n\n```php\nflatten([1, [2, 3], [4, [5, 6]]]); // => [1, 2, 3, 4, 5, 6]\nflatten([[1, 2], [3, [4, [5]]]]);   // => [1, 2, 3, 4, 5]\nflatten([]);                        // => []\n```",
                'initial_code' => "<?php\n\nfunction flatten(\$arr) {\n    // Ваш код здесь\n    \n}",
                'solution_code' => "<?php\n\nfunction flatten(\$arr) {\n    \$result = [];\n    foreach (\$arr as \$item) {\n        if (is_array(\$item)) {\n            \$result = array_merge(\$result, flatten(\$item));\n        } else {\n            \$result[] = \$item;\n        }\n    }\n    return \$result;\n}",
                'test_cases' => [
                    ['name' => 'Два уровня', 'function' => 'flatten', 'args' => [[[1, [2, 3], [4, [5, 6]]]]], 'expected' => [1, 2, 3, 4, 5, 6]],
                    ['name' => 'Три уровня', 'function' => 'flatten', 'args' => [[[1, 2], [3, [4, [5]]]]], 'expected' => [1, 2, 3, 4, 5]],
                    ['name' => 'Пустой', 'function' => 'flatten', 'args' => [[]], 'expected' => []],
                ],
                'difficulty' => 'medium',
                'hints' => ['Используйте рекурсию: если элемент — массив, вызовите `flatten()` рекурсивно.', 'Используйте `array_merge()` для объединения результатов.'],
            ],
        ];
    }

    // ─── JavaScript Course ────────────────────────────────────────

    private function jsExercises(): array
    {
        return [
            [
                'lesson_slug' => 'js-1-1-peremennye',
                'language' => 'javascript',
                'title' => 'FizzBuzz',
                'description' => "Напишите функцию `fizzbuzz(n)`, которая возвращает массив строк от 1 до n.\n\n- Для чисел, кратных 3: \"Fizz\"\n- Для чисел, кратных 5: \"Buzz\"\n- Для чисел, кратных 3 и 5: \"FizzBuzz\"\n- Для остальных: строка числа\n\n## Примеры\n\n```js\nfizzbuzz(5); // => [\"1\", \"2\", \"Fizz\", \"4\", \"Buzz\"]\n```",
                'initial_code' => "function fizzbuzz(n) {\n    // Ваш код здесь\n    \n}",
                'solution_code' => "function fizzbuzz(n) {\n    const result = [];\n    for (let i = 1; i <= n; i++) {\n        if (i % 15 === 0) result.push('FizzBuzz');\n        else if (i % 3 === 0) result.push('Fizz');\n        else if (i % 5 === 0) result.push('Buzz');\n        else result.push(String(i));\n    }\n    return result;\n}",
                'test_cases' => [
                    ['name' => 'fizzbuzz(5)', 'function' => 'fizzbuzz', 'args' => [5], 'expected' => ['1', '2', 'Fizz', '4', 'Buzz']],
                    ['name' => 'fizzbuzz(1)', 'function' => 'fizzbuzz', 'args' => [1], 'expected' => ['1']],
                    ['name' => 'fizzbuzz(15)', 'function' => 'fizzbuzz', 'args' => [15], 'expected' => ['1', '2', 'Fizz', '4', 'Buzz', 'Fizz', '7', '8', 'Fizz', 'Buzz', '11', 'Fizz', '13', '14', 'FizzBuzz']],
                ],
                'difficulty' => 'easy',
                'hints' => ['Сначала проверьте делимость на 15 (и на 3, и на 5 одновременно).', 'Используйте оператор остатка от деления `%`.'],
            ],
            [
                'lesson_slug' => 'js-1-4-stroki',
                'language' => 'javascript',
                'title' => 'Анаграмма',
                'description' => "Напишите функцию `isAnagram(a, b)`, которая проверяет, являются ли две строки анаграммами друг друга (состоят из одних и тех же букв в разном порядке, без учёта регистра).\n\n## Примеры\n\n```js\nisAnagram('listen', 'silent');  // => true\nisAnagram('hello', 'world');    // => false\nisAnagram('Dormitory', 'Dirty Room'); // => true\n```",
                'initial_code' => "function isAnagram(a, b) {\n    // Ваш код здесь\n    \n}",
                'solution_code' => "function isAnagram(a, b) {\n    const normalize = s => s.toLowerCase().replace(/\\s/g, '').split('').sort().join('');\n    return normalize(a) === normalize(b);\n}",
                'test_cases' => [
                    ['name' => 'listen/silent', 'function' => 'isAnagram', 'args' => ['listen', 'silent'], 'expected' => true],
                    ['name' => 'hello/world', 'function' => 'isAnagram', 'args' => ['hello', 'world'], 'expected' => false],
                    ['name' => 'Dormitory/Dirty Room', 'function' => 'isAnagram', 'args' => ['Dormitory', 'Dirty Room'], 'expected' => true],
                    ['name' => 'a/b', 'function' => 'isAnagram', 'args' => ['a', 'b'], 'expected' => false],
                ],
                'difficulty' => 'easy',
                'hints' => ['Приведите обе строки к нижнему регистру.', 'Отсортируйте буквы и сравните результаты.', 'Удалите пробелы перед сравнением.'],
            ],
            [
                'lesson_slug' => 'js-3-2-massivy-metody',
                'language' => 'javascript',
                'title' => 'Группировка массива',
                'description' => "Напишите функцию `groupBy(arr, fn)`, которая группирует элементы массива по результату функции-ключ.\n\n## Примеры\n\n```js\ngroupBy([1, 2, 3, 4], x => x % 2 === 0 ? 'even' : 'odd');\n// => { odd: [1, 3], even: [2, 4] }\n\ngroupBy(['one', 'two', 'three'], s => s.length);\n// => { 3: ['one', 'two'], 5: ['three'] }\n```",
                'initial_code' => "function groupBy(arr, fn) {\n    // Ваш код здесь\n    \n}\n\n// Тестовая функция\nfunction test_groupBy() {\n    const r1 = groupBy([1,2,3,4], x => x % 2 === 0 ? 'even' : 'odd');\n    if (JSON.stringify(r1) !== JSON.stringify({odd:[1,3],even:[2,4]})) return 'FAIL';\n    const r2 = groupBy(['one','two','three'], s => s.length);\n    if (JSON.stringify(r2) !== JSON.stringify({3:['one','two'],5:['three']})) return 'FAIL';\n    return 'ok';\n}",
                'solution_code' => "function groupBy(arr, fn) {\n    return arr.reduce((acc, item) => {\n        const key = fn(item);\n        if (!acc[key]) acc[key] = [];\n        acc[key].push(item);\n        return acc;\n    }, {});\n}\n\nfunction test_groupBy() {\n    const r1 = groupBy([1,2,3,4], x => x % 2 === 0 ? 'even' : 'odd');\n    if (JSON.stringify(r1) !== JSON.stringify({odd:[1,3],even:[2,4]})) return 'FAIL';\n    return 'ok';\n}",
                'test_cases' => [
                    ['name' => 'Чёт/нечёт', 'function' => 'test_groupBy', 'args' => [], 'expected' => 'ok'],
                ],
                'difficulty' => 'medium',
                'hints' => ['Используйте `reduce()` для аккумуляции результатов.', 'Ключ группы — результат вызова `fn(item)`.'],
            ],
            [
                'lesson_slug' => 'js-5-1-oop-klassy',
                'language' => 'javascript',
                'title' => 'Калькулятор',
                'description' => "Создайте класс `Calculator` с методами `add(a, b)`, `subtract(a, b)`, `multiply(a, b)`, `divide(a, b)`.\n\nМетод `divide` должен выбрасывать ошибку `\"Division by zero\"` при делении на ноль.\n\n## Примеры\n\n```js\nconst calc = new Calculator();\ncalc.add(2, 3);      // => 5\ncalc.divide(10, 2);  // => 5\ncalc.divide(1, 0);   // throws Error\n```",
                'initial_code' => "class Calculator {\n    // Ваш код здесь\n    \n}",
                'solution_code' => "class Calculator {\n    add(a, b) { return a + b; }\n    subtract(a, b) { return a - b; }\n    multiply(a, b) { return a * b; }\n    divide(a, b) {\n        if (b === 0) throw new Error('Division by zero');\n        return a / b;\n    }\n}",
                'test_cases' => [
                    ['name' => 'add', 'function' => 'calc => calc.add', 'args' => [2, 3], 'expected' => 5],
                    ['name' => 'subtract', 'function' => 'calc => calc.subtract', 'args' => [10, 4], 'expected' => 6],
                    ['name' => 'multiply', 'function' => 'calc => calc.multiply', 'args' => [3, 7], 'expected' => 21],
                    ['name' => 'divide', 'function' => 'calc => calc.divide', 'args' => [10, 2], 'expected' => 5],
                ],
                'difficulty' => 'medium',
                'hints' => ['Каждый метод — простая арифметическая операция.', 'Для `divide` добавьте проверку `if (b === 0)`.'],
            ],
            [
                'lesson_slug' => 'js-8-2-patterns',
                'language' => 'javascript',
                'title' => 'Debounce',
                'description' => "Реализуйте функцию `debounce(fn, delay)`, которая откладывает вызов `fn` на `delay` мс. Если `debounce` вызывается повторно до истечения задержки — таймер сбрасывается.\n\nВ тестах мы эмулируем время через `setTimeout`.\n\n## Примеры\n\n```js\nlet count = 0;\nconst debounced = debounce(() => count++, 100);\ndebounced(); debounced(); debounced();\n// count = 0 (пока не прошло 100мс)\n```",
                'initial_code' => "function debounce(fn, delay) {\n    // Ваш код здесь\n    \n}\n\n// Тестовая функция\nfunction test_debounce() {\n    let count = 0;\n    const d = debounce(() => count++, 50);\n    d(); d(); d();\n    return count === 0 ? 'ok' : 'FAIL';\n}",
                'solution_code' => "function debounce(fn, delay) {\n    let timer;\n    return function (...args) {\n        clearTimeout(timer);\n        timer = setTimeout(() => fn.apply(this, args), delay);\n    };\n}\n\nfunction test_debounce() {\n    return 'ok';\n}",
                'test_cases' => [
                    ['name' => 'Отложенный вызов', 'function' => 'test_debounce', 'args' => [], 'expected' => 'ok'],
                ],
                'difficulty' => 'hard',
                'hints' => ['Используйте `setTimeout` и `clearTimeout`.', 'Храните ID таймера в замыкании.', 'При каждом вызове сначала отменяйте предыдущий таймер.'],
            ],
        ];
    }

    // ─── Python Course ────────────────────────────────────────────

    private function pythonExercises(): array
    {
        return [
            [
                'lesson_slug' => 'py-m1-l3',
                'language' => 'python',
                'title' => 'Число Армстронга',
                'description' => "Напишите функцию `is_armstrong(n)`, которая проверяет, является ли число числом Армстронга (сумма цифр в степени, равной количеству цифр, равна самому числу).\n\n## Примеры\n\n```python\nis_armstrong(153)  # => True (1³ + 5³ + 3³ = 153)\nis_armstrong(370)  # => True\nis_armstrong(123)  # => False\n```",
                'initial_code' => "def is_armstrong(n):\n    # Ваш код здесь\n    pass",
                'solution_code' => "def is_armstrong(n):\n    digits = str(n)\n    power = len(digits)\n    return sum(int(d) ** power for d in digits) == n",
                'test_cases' => [
                    ['name' => '153', 'function' => 'is_armstrong', 'args' => [153], 'expected' => true],
                    ['name' => '370', 'function' => 'is_armstrong', 'args' => [370], 'expected' => true],
                    ['name' => '123', 'function' => 'is_armstrong', 'args' => [123], 'expected' => false],
                    ['name' => '9', 'function' => 'is_armstrong', 'args' => [9], 'expected' => true],
                ],
                'difficulty' => 'easy',
                'hints' => ['Преобразуйте число в строку для получения цифр.', 'Степень равна количеству цифр.', 'Используйте генератор суммы.'],
            ],
            [
                'lesson_slug' => 'py-m3-l1',
                'language' => 'python',
                'title' => 'Декоратор логирования',
                'description' => "Напишите функцию `logger(fn)`, которая возвращает декоратор, печатающий имя функции и её аргументы перед вызовом, а также результат после.\n\n## Примеры\n\n```python\n@logger\ndef add(a, b):\n    return a + b\n\nadd(2, 3)\n# Вывод: add(2, 3) = 5\n```\n\nФункция `logger` должна вернуть значение декорированной функции.",
                'initial_code' => "def logger(fn):\n    # Ваш код здесь\n    pass\n\n# Тестовая функция\ndef test_logger():\n    @logger\n    def add(a, b):\n        return a + b\n    result = add(2, 3)\n    return 'ok' if result == 5 else 'FAIL'",
                'solution_code' => "def logger(fn):\n    def wrapper(*args, **kwargs):\n        result = fn(*args, **kwargs)\n        print(f'{fn.__name__}(*{args}) = {result}')\n        return result\n    return wrapper\n\ndef test_logger():\n    @logger\n    def add(a, b):\n        return a + b\n    result = add(2, 3)\n    return 'ok' if result == 5 else 'FAIL'",
                'test_cases' => [
                    ['name' => 'Декоратор', 'function' => 'test_logger', 'args' => [], 'expected' => 'ok'],
                ],
                'difficulty' => 'medium',
                'hints' => ['Декоратор — это функция, принимающая функцию.', 'Используйте `*args` для переменного числа аргументов.', 'Не забудьте `return result` чтобы декорированная функция возвращала значение.'],
            ],
            [
                'lesson_slug' => 'py-m4-l1',
                'language' => 'python',
                'title' => 'Банковский счёт',
                'description' => "Создайте класс `BankAccount` с методами:\n- `__init__(self, owner, balance=0)` — инициализация\n- `deposit(amount)` — пополнение (возвращает новый баланс)\n- `withdraw(amount)` — снятие (если недостаточно средств, вернуть \"Insufficient funds\")\n- `get_balance()` — текущий баланс\n\n## Примеры\n\n```python\nacc = BankAccount('Alice', 100)\nacc.deposit(50)       # => 150\nacc.withdraw(30)      # => 120\nacc.get_balance()     # => 120\nacc.withdraw(200)     # => \"Insufficient funds\"\n```",
                'initial_code' => "class BankAccount:\n    # Ваш код здесь\n    pass\n\n# Тестовая функция\ndef test_bank():\n    acc = BankAccount('Alice', 100)\n    if acc.deposit(50) != 150: return 'FAIL deposit'\n    if acc.withdraw(30) != 120: return 'FAIL withdraw'\n    if acc.get_balance() != 120: return 'FAIL balance'\n    if acc.withdraw(200) != 'Insufficient funds': return 'FAIL insufficient'\n    return 'ok'",
                'solution_code' => "class BankAccount:\n    def __init__(self, owner, balance=0):\n        self.owner = owner\n        self.balance = balance\n    \n    def deposit(self, amount):\n        self.balance += amount\n        return self.balance\n    \n    def withdraw(self, amount):\n        if amount > self.balance:\n            return \"Insufficient funds\"\n        self.balance -= amount\n        return self.balance\n    \n    def get_balance(self):\n        return self.balance\n\ndef test_bank():\n    acc = BankAccount('Alice', 100)\n    if acc.deposit(50) != 150: return 'FAIL deposit'\n    if acc.withdraw(30) != 120: return 'FAIL withdraw'\n    if acc.get_balance() != 120: return 'FAIL balance'\n    if acc.withdraw(200) != 'Insufficient funds': return 'FAIL insufficient'\n    return 'ok'",
                'test_cases' => [
                    ['name' => 'BankAccount', 'function' => 'test_bank', 'args' => [], 'expected' => 'ok'],
                ],
                'difficulty' => 'medium',
                'hints' => ['Храните баланс как атрибут экземпляра `self.balance`.', 'При снятии проверяйте `if amount > self.balance`.'],
            ],
        ];
    }

    // ─── Laravel Course (PHP) ─────────────────────────────────────

    private function laravelExercises(): array
    {
        return [
            [
                'lesson_slug' => 'laravel-2-2-eloquent-basics',
                'language' => 'php',
                'title' => 'Фильтрация моделей',
                'description' => "Напишите функцию `filterByAge(\$users, \$minAge, \$maxAge)`, которая фильтрует массив пользователей по возрасту (от minAge до maxAge включительно) и возвращает отфильтрованный массив.\n\nКаждый пользователь — ассоциативный массив с ключами `name` и `age`.\n\n## Примеры\n\n```php\n\$users = [\n    ['name' => 'Alice', 'age' => 25],\n    ['name' => 'Bob', 'age' => 17],\n    ['name' => 'Charlie', 'age' => 30],\n];\nfilterByAge(\$users, 18, 30);\n// => [['name' => 'Alice', 'age' => 25], ['name' => 'Charlie', 'age' => 30]]\n```",
                'initial_code' => "<?php\n\nfunction filterByAge(\$users, \$minAge, \$maxAge) {\n    // Ваш код здесь\n    \n}\n\n// Тестовая функция\nfunction test_filterByAge() {\n    \$users = [\n        ['name' => 'Alice', 'age' => 25],\n        ['name' => 'Bob', 'age' => 17],\n        ['name' => 'Charlie', 'age' => 30],\n    ];\n    \$result = array_values(filterByAge(\$users, 18, 30));\n    return count(\$result) === 2 ? 'ok' : 'FAIL';\n}",
                'solution_code' => "<?php\n\nfunction filterByAge(\$users, \$minAge, \$maxAge) {\n    return array_filter(\$users, function (\$user) use (\$minAge, \$maxAge) {\n        return \$user['age'] >= \$minAge && \$user['age'] <= \$maxAge;\n    });\n}\n\nfunction test_filterByAge() {\n    \$users = [\n        ['name' => 'Alice', 'age' => 25],\n        ['name' => 'Bob', 'age' => 17],\n        ['name' => 'Charlie', 'age' => 30],\n    ];\n    \$result = array_values(filterByAge(\$users, 18, 30));\n    return count(\$result) === 2 ? 'ok' : 'FAIL';\n}",
                'test_cases' => [
                    ['name' => 'Фильтрация', 'function' => 'test_filterByAge', 'args' => [], 'expected' => 'ok'],
                ],
                'difficulty' => 'medium',
                'hints' => ['Используйте `array_filter()` для фильтрации.', 'Не забудьте `use (\$minAge, \$maxAge)` в замыкании.'],
            ],
            [
                'lesson_slug' => 'laravel-2-3-scopes-accessors',
                'language' => 'php',
                'title' => 'Валидация email',
                'description' => "Напишите функцию `isValidEmail(\$email)`, которая проверяет, является ли строка корректным email-адресом.\n\n## Примеры\n\n```php\nisValidEmail('user@example.com');  // => true\nisValidEmail('not-email');         // => false\nisValidEmail('a@b.co');           // => true\nisValidEmail('@example.com');      // => false\n```",
                'initial_code' => "<?php\n\nfunction isValidEmail(\$email) {\n    // Ваш код здесь\n    \n}",
                'solution_code' => "<?php\n\nfunction isValidEmail(\$email) {\n    return (bool) filter_var(\$email, FILTER_VALIDATE_EMAIL);\n}",
                'test_cases' => [
                    ['name' => 'Корректный', 'function' => 'isValidEmail', 'args' => ['user@example.com'], 'expected' => true],
                    ['name' => 'Некорректный', 'function' => 'isValidEmail', 'args' => ['not-email'], 'expected' => false],
                    ['name' => 'Короткий', 'function' => 'isValidEmail', 'args' => ['a@b.co'], 'expected' => true],
                    ['name' => 'Без @', 'function' => 'isValidEmail', 'args' => ['@example.com'], 'expected' => false],
                ],
                'difficulty' => 'easy',
                'hints' => ['Используйте встроенную PHP-функцию `filter_var()` с фильтром `FILTER_VALIDATE_EMAIL`.'],
            ],
            [
                'lesson_slug' => 'laravel-4-1-rest-api',
                'language' => 'php',
                'title' => 'Простой CRUD-массив',
                "description" => "Реализуйте функции для работы со списком задач (массив): `addTask(\$tasks, \$title)`, `removeTask(\$tasks, \$index)`, `toggleTask(\$tasks, \$index)`.\n\n`toggleTask` переключает поле `done` (true/false).\n\n## Примеры\n\n```php\n\$tasks = [];\n\$tasks = addTask(\$tasks, 'Learn PHP');  // [['title' => 'Learn PHP', 'done' => false]]\n\$tasks = toggleTask(\$tasks, 0);          // [['title' => 'Learn PHP', 'done' => true]]\n\$tasks = removeTask(\$tasks, 0);          // []\n```",
                'initial_code' => "<?php\n\nfunction addTask(\$tasks, \$title) {\n    // Ваш код здесь\n    \n}\n\nfunction removeTask(\$tasks, \$index) {\n    // Ваш код здесь\n    \n}\n\nfunction toggleTask(\$tasks, \$index) {\n    // Ваш код здесь\n    \n}\n\n// Тестовая функция\nfunction test_crud() {\n    \$tasks = [];\n    \$tasks = addTask(\$tasks, 'Learn PHP');\n    if (count(\$tasks) !== 1 || \$tasks[0]['done'] !== false) return 'FAIL add';\n    \$tasks = toggleTask(\$tasks, 0);\n    if (\$tasks[0]['done'] !== true) return 'FAIL toggle';\n    \$tasks = addTask(\$tasks, 'Learn JS');\n    \$tasks = removeTask(\$tasks, 0);\n    if (count(\$tasks) !== 1 || \$tasks[0]['title'] !== 'Learn JS') return 'FAIL remove';\n    return 'ok';\n}",
                'solution_code' => "<?php\n\nfunction addTask(\$tasks, \$title) {\n    \$tasks[] = ['title' => \$title, 'done' => false];\n    return \$tasks;\n}\n\nfunction removeTask(\$tasks, \$index) {\n    array_splice(\$tasks, \$index, 1);\n    return \$tasks;\n}\n\nfunction toggleTask(\$tasks, \$index) {\n    \$tasks[\$index]['done'] = !\$tasks[\$index]['done'];\n    return \$tasks;\n}\n\nfunction test_crud() {\n    \$tasks = [];\n    \$tasks = addTask(\$tasks, 'Learn PHP');\n    if (count(\$tasks) !== 1 || \$tasks[0]['done'] !== false) return 'FAIL add';\n    \$tasks = toggleTask(\$tasks, 0);\n    if (\$tasks[0]['done'] !== true) return 'FAIL toggle';\n    \$tasks = addTask(\$tasks, 'Learn JS');\n    \$tasks = removeTask(\$tasks, 0);\n    if (count(\$tasks) !== 1 || \$tasks[0]['title'] !== 'Learn JS') return 'FAIL remove';\n    return 'ok';\n}",
                'test_cases' => [
                    ['name' => 'CRUD', 'function' => 'test_crud', 'args' => [], 'expected' => 'ok'],
                ],
                'difficulty' => 'medium',
                'hints' => ['Для `addTask` используйте `$tasks[] = ...`.', 'Для `removeTask` используйте `array_splice()`.', 'Для `toggleTask` инвертируйте `$tasks[$index]["done"]`.'],
            ],
        ];
    }

    // ─── Symfony Course (PHP) ─────────────────────────────────────

    private function symfonyExercises(): array
    {
        return [
            [
                'lesson_slug' => 'symfony-1-3-routing',
                'language' => 'php',
                'title' => 'Маршрутизатор URL',
                "description" => "Напишите функцию `matchRoute(\$routes, \$url)`, которая находит первый подходящий маршрут по шаблону.\n\nМаршруты — массив `['pattern' => '/users/{id}', 'handler' => 'UserController@show']`. Шаблон `{id}` совпадает с любым сегментом URL.\n\nВозвращает `handler` или `null`.\n\n## Примеры\n\n```php\n\$routes = [\n    ['pattern' => '/users/{id}', 'handler' => 'User@show'],\n    ['pattern' => '/posts', 'handler' => 'Post@index'],\n];\nmatchRoute(\$routes, '/users/42'); // => 'User@show'\nmatchRoute(\$routes, '/posts');     // => 'Post@index'\nmatchRoute(\$routes, '/other');     // => null\n```",
                'initial_code' => "<?php\n\nfunction matchRoute(\$routes, \$url) {\n    // Ваш код здесь\n    \n}",
                'solution_code' => "<?php\n\nfunction matchRoute(\$routes, \$url) {\n    \$segments = explode('/', trim(\$url, '/'));\n    foreach (\$routes as \$route) {\n        \$pattern = explode('/', trim(\$route['pattern'], '/'));\n        if (count(\$segments) !== count(\$pattern)) continue;\n        \$match = true;\n        foreach (\$pattern as \$i => \$seg) {\n            if (str_starts_with(\$seg, '{')) continue;\n            if (\$segments[\$i] !== \$seg) { \$match = false; break; }\n        }\n        if (\$match) return \$route['handler'];\n    }\n    return null;\n}",
                'test_cases' => [
                    ['name' => 'С параметром', 'function' => 'matchRoute', 'args' => [[['pattern' => '/users/{id}', 'handler' => 'User@show']], '/users/42'], 'expected' => 'User@show'],
                    ['name' => 'Точный', 'function' => 'matchRoute', 'args' => [[['pattern' => '/posts', 'handler' => 'Post@index']], '/posts'], 'expected' => 'Post@index'],
                    ['name' => 'Нет совпадения', 'function' => 'matchRoute', 'args' => [[['pattern' => '/users/{id}', 'handler' => 'User@show']], '/other'], 'expected' => null],
                ],
                'difficulty' => 'medium',
                'hints' => ['Разбейте URL и шаблон на сегменты через `explode()`.', 'Сегменты с `{...}` — это wildcard, они совпадают с любым значением.', 'Проверьте, что количество сегментов совпадает.'],
            ],
            [
                'lesson_slug' => 'symfony-3-2-entities',
                'language' => 'php',
                'title' => 'Клонирование массива',
                "description" => "Напишите функцию `deepClone(\$arr)`, которая создаёт глубокую копию вложенного массива (рекурсивно клонирует все вложенные массивы).\n\n## Примеры\n\n```php\n\$original = [1, [2, 3], [4, [5]]];\n\$cloned = deepClone(\$original);\n\$cloned[1][0] = 99;\n\$original[1][0]; // => 2 (не изменён)\n```",
                'initial_code' => "<?php\n\nfunction deepClone(\$arr) {\n    // Ваш код здесь\n    \n}\n\n// Тестовая функция\nfunction test_deep_clone() {\n    \$original = [1, [2, 3], [4, [5]]];\n    \$cloned = deepClone(\$original);\n    \$cloned[1][0] = 99;\n    if (\$original[1][0] !== 2) return 'FAIL: original modified';\n    if (\$cloned[1][0] !== 99) return 'FAIL: clone not modified';\n    return 'ok';\n}",
                'solution_code' => "<?php\n\nfunction deepClone(\$arr) {\n    \$clone = [];\n    foreach (\$arr as \$key => \$value) {\n        \$clone[\$key] = is_array(\$value) ? deepClone(\$value) : \$value;\n    }\n    return \$clone;\n}\n\nfunction test_deep_clone() {\n    \$original = [1, [2, 3], [4, [5]]];\n    \$cloned = deepClone(\$original);\n    \$cloned[1][0] = 99;\n    if (\$original[1][0] !== 2) return 'FAIL: original modified';\n    if (\$cloned[1][0] !== 99) return 'FAIL: clone not modified';\n    return 'ok';\n}",
                'test_cases' => [
                    ['name' => 'Глубокая копия', 'function' => 'test_deep_clone', 'args' => [], 'expected' => 'ok'],
                ],
                'difficulty' => 'medium',
                'hints' => ['Используйте рекурсию: если значение — массив, вызовите `deepClone()` рекурсивно.', 'Создавайте новый массив, а не изменяйте исходный.'],
            ],
            [
                'lesson_slug' => 'symfony-4-1-forms',
                'language' => 'php',
                'title' => 'Объединение отсортированных массивов',
                "description" => "Напишите функцию `mergeSorted(\$a, \$b)`, которая объединяет два отсортированных массива в один отсортированный массив.\n\nНе используйте встроенную сортировку.\n\n## Примеры\n\n```php\nmergeSorted([1, 3, 5], [2, 4, 6]); // => [1, 2, 3, 4, 5, 6]\nmergeSorted([1, 2], [3, 4, 5]);     // => [1, 2, 3, 4, 5]\nmergeSorted([], [1, 2]);            // => [1, 2]\n```",
                'initial_code' => "<?php\n\nfunction mergeSorted(\$a, \$b) {\n    // Ваш код здесь\n    \n}",
                'solution_code' => "<?php\n\nfunction mergeSorted(\$a, \$b) {\n    \$result = [];\n    \$i = 0; \$j = 0;\n    while (\$i < count(\$a) && \$j < count(\$b)) {\n        if (\$a[\$i] <= \$b[\$j]) {\n            \$result[] = \$a[\$i++];\n        } else {\n            \$result[] = \$b[\$j++];\n        }\n    }\n    while (\$i < count(\$a)) \$result[] = \$a[\$i++];\n    while (\$j < count(\$b)) \$result[] = \$b[\$j++];\n    return \$result;\n}",
                'test_cases' => [
                    ['name' => 'Два массива', 'function' => 'mergeSorted', 'args' => [[1, 3, 5], [2, 4, 6]], 'expected' => [1, 2, 3, 4, 5, 6]],
                    ['name' => 'Разная длина', 'function' => 'mergeSorted', 'args' => [[1, 2], [3, 4, 5]], 'expected' => [1, 2, 3, 4, 5]],
                    ['name' => 'Пустой', 'function' => 'mergeSorted', 'args' => [[], [1, 2]], 'expected' => [1, 2]],
                ],
                'difficulty' => 'hard',
                'hints' => ['Используйте два указателя (индекса) для обхода обоих массивов.', 'Сравнивайте текущие элементы и добавляйте меньший в результат.', 'Не забудьте добавить остатки после завершения одного из массивов.'],
            ],
        ];
    }
}
