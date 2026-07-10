<?php

return [
    [
        'lesson_slug' => 'html-m1-l1',
        'language' => 'html',
        'title' => 'Первая HTML-страница',
        'description' => 'Создайте HTML-страницу с базовой структурой: DOCTYPE, html, head, body с h1 и p.',
        'initial_code' => '<!DOCTYPE html>
<html>
<head>
</head>
<body>
</body>
</html>',
        'solution_code' => '<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Моя страница</title>
</head>
<body>
    <h1>Привет, мир!</h1>
    <p>Это моя первая страница.</p>
</body>
</html>',
        'test_cases' => [['name' => 'Есть h1', 'function' => 'check', 'args' => ['<h1>'], 'expected' => true]],
        'difficulty' => 'easy',
        'hints' => ['Начните с DOCTYPE html', 'Используйте title внутри head'],
    ],
    [
        'lesson_slug' => 'html-m6-l1',
        'language' => 'html',
        'title' => 'Форма регистрации',
        'description' => 'Создайте форму с полями: name (text), email (email), password (password), submit.',
        'initial_code' => '<form>
</form>',
        'solution_code' => '<form action="/register" method="POST">
    <label for="name">Имя:</label>
    <input type="text" id="name" name="name" required>
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>
    <label for="password">Пароль:</label>
    <input type="password" id="password" name="password" required>
    <button type="submit">Зарегистрироваться</button>
</form>',
        'test_cases' => [['name' => 'Есть type=email', 'function' => 'check', 'args' => ['type="email"'], 'expected' => true]],
        'difficulty' => 'easy',
        'hints' => ['Используйте form с action и method', 'Для email используйте type="email"'],
    ],
    [
        'lesson_slug' => 'css-m3-l1',
        'language' => 'css',
        'title' => 'Flexbox карточки',
        'description' => 'Создайте CSS для контейнера с карточками через Flexbox.',
        'initial_code' => '.container { }
.card { }',
        'solution_code' => '.container { display: flex; flex-wrap: wrap; gap: 16px; }
.card { flex: 1 1 300px; padding: 20px; border-radius: 8px; transition: transform 0.2s; }
.card:hover { transform: translateY(-4px); }',
        'test_cases' => [['name' => 'Flex', 'function' => 'check', 'args' => ['flex'], 'expected' => true]],
        'difficulty' => 'easy',
        'hints' => ['display: flex для контейнера', 'flex-wrap: wrap для переноса'],
    ],
    [
        'lesson_slug' => 'php-1-2-peremennye',
        'language' => 'php',
        'title' => 'Первая PHP-функция',
        'description' => 'Напишите функцию greet, которая возвращает приветствие.',
        'initial_code' => '<?php
function greet($name) {
}',
        'solution_code' => '<?php
function greet($name) {
    return "Привет, $name!";
}',
        'test_cases' => [['name' => 'OK', 'function' => 'greet', 'args' => ['Иван'], 'expected' => 'Привет, Иван!']],
        'difficulty' => 'easy',
        'hints' => ['Используйте return', 'Строки в кавычках'],
    ],
    [
        'lesson_slug' => 'php-3-1-massivy',
        'language' => 'php',
        'title' => 'Фильтрация массива',
        'description' => 'Напишите функцию filterEven, которая возвращает только чётные числа.',
        'initial_code' => '<?php
function filterEven($arr) {
}',
        'solution_code' => '<?php
function filterEven($arr) {
    return array_filter($arr, fn($n) => $n % 2 === 0);
}',
        'test_cases' => [['name' => 'OK', 'function' => 'filterEven', 'args' => [[1, 2, 3, 4, 5]], 'expected' => [2, 4]]],
        'difficulty' => 'easy',
        'hints' => ['array_filter()', 'Оператор % для проверки чётности'],
    ],
    [
        'lesson_slug' => 'js-1-1-peremennye',
        'language' => 'javascript',
        'title' => 'Приветствие пользователя',
        'description' => 'Напишите функцию greet(name, age) с параметром по умолчанию age=0.',
        'initial_code' => 'function greet(name, age) {
}',
        'solution_code' => 'function greet(name, age = 0) {
    return `Привет, ${name}! Тебе ${age} лет.`;
}',
        'test_cases' => [
            ['name' => 'OK', 'function' => 'greet', 'args' => ['Иван', 25], 'expected' => 'Привет, Иван! Тебе 25 лет.'],
            ['name' => 'Default', 'function' => 'greet', 'args' => ['Мария'], 'expected' => 'Привет, Мария! Тебе 0 лет.'],
        ],
        'difficulty' => 'easy',
        'hints' => ['Параметры по умолчанию: age = 0', 'Шаблонные строки: ${}'],
    ],
    [
        'lesson_slug' => 'js-1-3-operatori',
        'language' => 'javascript',
        'title' => 'Калькулятор',
        'description' => 'Функция calculate(a, b, operator) для арифметики. При делении на ноль - строка.',
        'initial_code' => 'function calculate(a, b, operator) {
}',
        'solution_code' => 'function calculate(a, b, operator) {
    switch (operator) {
        case "+": return a + b;
        case "-": return a - b;
        case "*": return a * b;
        case "/": return b !== 0 ? a / b : "Деление на ноль";
        default: return "Неизвестный оператор";
    }
}',
        'test_cases' => [
            ['name' => 'Plus', 'function' => 'calculate', 'args' => [10, 5, '+'], 'expected' => 15],
            ['name' => 'Div by zero', 'function' => 'calculate', 'args' => [10, 0, '/'], 'expected' => 'Деление на ноль'],
        ],
        'difficulty' => 'easy',
        'hints' => ['switch для выбора оператора', 'Проверяйте b !== 0'],
    ],
    [
        'lesson_slug' => 'js-1-5-cikly',
        'language' => 'javascript',
        'title' => 'Таблица умножения',
        'description' => 'Функция multiplicationTable(n) возвращает массив строк "n x i = result" от 1 до 10.',
        'initial_code' => 'function multiplicationTable(n) {
}',
        'solution_code' => 'function multiplicationTable(n) {
    const result = [];
    for (let i = 1; i <= 10; i++) {
        result.push(`${n} x ${i} = ${n * i}`);
    }
    return result;
}',
        'test_cases' => [
            ['name' => 'OK', 'function' => 'multiplicationTable', 'args' => [3], 'expected' => ['3 x 1 = 3', '3 x 2 = 6', '3 x 3 = 9', '3 x 4 = 12', '3 x 5 = 15', '3 x 6 = 18', '3 x 7 = 21', '3 x 8 = 24', '3 x 9 = 27', '3 x 10 = 30']],
        ],
        'difficulty' => 'easy',
        'hints' => ['Цикл for от 1 до 10', 'Шаблонные строки'],
    ],
    [
        'lesson_slug' => 'js-2-1-funkcii-obzavlenie',
        'language' => 'javascript',
        'title' => 'Фильтрация по возрасту',
        'description' => 'Функция filterByAge(people, minAge) фильтрует людей по возрасту.',
        'initial_code' => 'function filterByAge(people, minAge) {
}',
        'solution_code' => 'function filterByAge(people, minAge) {
    return people.filter(p => p.age >= minAge);
}',
        'test_cases' => [
            ['name' => 'OK', 'function' => 'filterByAge', 'args' => [['name' => 'A', 'age' => 25], ['name' => 'B', 'age' => 17]], 'expected' => [['name' => 'A', 'age' => 25]]],
        ],
        'difficulty' => 'easy',
        'hints' => ['Метод .filter()', 'Сравнение p.age >= minAge'],
    ],
    [
        'lesson_slug' => 'js-2-3-zamykaniya',
        'language' => 'javascript',
        'title' => 'Создай счётчик',
        'description' => 'Функция createCounter() возвращает объект с increment(), decrement(), getCount().',
        'initial_code' => 'function createCounter() {
}',
        'solution_code' => 'function createCounter() {
    let count = 0;
    return {
        increment: () => ++count,
        decrement: () => --count,
        getCount: () => count,
    };
}',
        'test_cases' => [['name' => 'Есть increment', 'function' => 'check', 'args' => ['increment:'], 'expected' => true]],
        'difficulty' => 'medium',
        'hints' => ['Замыкание для хранения count', 'Локальная переменная'],
    ],
    [
        'lesson_slug' => 'js-3-1-destrukturizaciya',
        'language' => 'javascript',
        'title' => 'Деструктуризация данных',
        'description' => 'Функция getUserInfo(user) извлекает name, age, email через деструктуризацию.',
        'initial_code' => 'function getUserInfo(user) {
}',
        'solution_code' => 'function getUserInfo({ name, age, email = "не указан" }) {
    return `${name}, ${age}, ${email}`;
}',
        'test_cases' => [
            ['name' => 'OK', 'function' => 'getUserInfo', 'args' => [['name' => 'Иван', 'age' => 25, 'email' => 'ivan@mail.com']], 'expected' => 'Иван, 25, ivan@mail.com'],
        ],
        'difficulty' => 'easy',
        'hints' => ['Деструктуризация в параметрах', 'Значение по умолчанию'],
    ],
    [
        'lesson_slug' => 'js-3-2-massivy-metody',
        'language' => 'javascript',
        'title' => 'Трансформация данных',
        'description' => 'Функция getActiveUserNames(users) возвращает имена активных в ВЕРХНЕМ регистре.',
        'initial_code' => 'function getActiveUserNames(users) {
}',
        'solution_code' => 'function getActiveUserNames(users) {
    return users.filter(u => u.active).map(u => u.name.toUpperCase());
}',
        'test_cases' => [
            ['name' => 'OK', 'function' => 'getActiveUserNames', 'args' => [['name' => 'иван', 'active' => true], ['name' => 'пётр', 'active' => false]], 'expected' => ['ИВАН']],
        ],
        'difficulty' => 'easy',
        'hints' => ['Цепочка .filter().map()', 'toUpperCase()'],
    ],
    [
        'lesson_slug' => 'js-4-1-dom-vybor',
        'language' => 'javascript',
        'title' => 'Изменение DOM',
        'description' => 'Функция highlightHeaders() добавляет класс "highlight" всем h2.',
        'initial_code' => 'function highlightHeaders() {
}',
        'solution_code' => 'function highlightHeaders() {
    document.querySelectorAll("h2").forEach(h2 => h2.classList.add("highlight"));
}',
        'test_cases' => [['name' => 'OK', 'function' => 'check', 'args' => ['classList'], 'expected' => true]],
        'difficulty' => 'easy',
        'hints' => ['querySelectorAll("h2")', 'classList.add()'],
    ],
    [
        'lesson_slug' => 'js-6-1-async-callbacks',
        'language' => 'javascript',
        'title' => 'Задержка вывода',
        'description' => 'Функция countdown(n) выводит числа от n до 1 с задержкой 1 сек, потом "Старт!".',
        'initial_code' => 'function delay(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
}

async function countdown(n) {
}',
        'solution_code' => 'function delay(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
}

async function countdown(n) {
    for (let i = n; i >= 1; i--) {
        console.log(i);
        await delay(1000);
    }
    console.log("Старт!");
}',
        'test_cases' => [['name' => 'OK', 'function' => 'check', 'args' => ['async'], 'expected' => true]],
        'difficulty' => 'medium',
        'hints' => ['Промис-обёртка для setTimeout', 'async/await и цикл for'],
    ],
    [
        'lesson_slug' => 'js-6-2-async-await',
        'language' => 'javascript',
        'title' => 'Параллельные запросы',
        'description' => 'Функция fetchMultiple(urls) делает fetch параллельно через Promise.all.',
        'initial_code' => 'async function fetchMultiple(urls) {
}',
        'solution_code' => 'async function fetchMultiple(urls) {
    const responses = await Promise.all(
        urls.map(url => fetch(url).then(r => r.json()))
    );
    return responses;
}',
        'test_cases' => [['name' => 'Есть Promise.all', 'function' => 'check', 'args' => ['Promise.all'], 'expected' => true]],
        'difficulty' => 'medium',
        'hints' => ['Promise.all принимает массив промисов', 'map для создания промисов'],
    ],
    [
        'lesson_slug' => 'laravel-2-1-migrations',
        'language' => 'php',
        'title' => 'Первая миграция',
        'description' => 'Создайте миграцию таблицы posts с полями: title, body, published, timestamps.',
        'initial_code' => '<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create("posts", function (Blueprint $table) {
        });
    }
    public function down() {
        Schema::dropIfExists("posts");
    }
};',
        'solution_code' => '<?php
return new class extends Migration {
    public function up() {
        Schema::create("posts", function (Blueprint $table) {
            $table->id();
            $table->string("title");
            $table->text("body")->nullable();
            $table->boolean("published")->default(false);
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists("posts");
    }
};',
        'test_cases' => [['name' => 'Есть поля таблицы', 'function' => 'check', 'args' => ['$table->string'], 'expected' => true]],
        'difficulty' => 'easy',
        'hints' => ['Schema::create()', '$table->string()', '$table->timestamps()'],
    ],
    [
        'lesson_slug' => 'react-m1-l1',
        'language' => 'jsx',
        'title' => 'Компонент-счётчик',
        'description' => 'React-компонент Counter с кнопкой +1, используя useState.',
        'initial_code' => 'import { useState } from "react";

function Counter() {

    return (<div></div>);
}

export default Counter;',
        'solution_code' => 'import { useState } from "react";

function Counter() {
    const [count, setCount] = useState(0);
    return (
        <div>
            <p>Счётчик: {count}</p>
            <button onClick={() => setCount(count + 1)}>+1</button>
        </div>
    );
}

export default Counter;',
        'test_cases' => [['name' => 'Есть state', 'function' => 'check', 'args' => ['useState(0)'], 'expected' => true]],
        'difficulty' => 'easy',
        'hints' => ['useState для хранения значения', 'onClick для обработки клика'],
    ],
    [
        'lesson_slug' => 'py-m1-l1',
        'language' => 'python',
        'title' => 'Калькулятор площади',
        'description' => 'Функция rectangle_area(width, height) возвращает площадь прямоугольника.',
        'initial_code' => 'def rectangle_area(width, height):
    pass',
        'solution_code' => 'def rectangle_area(width, height):
    return width * height',
        'test_cases' => [
            ['name' => 'OK', 'function' => 'rectangle_area', 'args' => [5, 3], 'expected' => 15],
        ],
        'difficulty' => 'easy',
        'hints' => ['Площадь = ширина * высота'],
    ],
    [
        'lesson_slug' => 'sql-m1-l1',
        'language' => 'sql',
        'title' => 'SELECT запросы',
        'description' => 'SQL-запрос: все столбцы из users где age > 18, сортировка по name.',
        'initial_code' => 'SELECT * FROM 
WHERE ',
        'solution_code' => 'SELECT * FROM users WHERE age > 18 ORDER BY name;',
        'test_cases' => [['name' => 'Есть ORDER BY', 'function' => 'check', 'args' => ['ORDER BY'], 'expected' => true]],
        'difficulty' => 'easy',
        'hints' => ['SELECT * FROM table', 'WHERE', 'ORDER BY'],
    ],
    [
        'lesson_slug' => 'git-m1-l1',
        'language' => 'bash',
        'title' => 'Базовые команды Git',
        'description' => 'Команды: init, add, commit.',
        'initial_code' => '# Инициализация

# Добавление

# Коммит

',
        'solution_code' => 'git init
git add .
git commit -m "Initial commit"',
        'test_cases' => [['name' => 'OK', 'function' => 'check', 'args' => ['git init'], 'expected' => true]],
        'difficulty' => 'easy',
        'hints' => ['git init', 'git add .', 'git commit -m'],
    ],
    [
        'lesson_slug' => 'nodejs-1-1-vvedenie',
        'language' => 'javascript',
        'title' => 'HTTP-сервер',
        'description' => 'HTTP-сервер на Node.js, отвечает "Hello World".',
        'initial_code' => 'const http = require("http");',
        'solution_code' => 'const http = require("http");
const server = http.createServer((req, res) => {
    res.writeHead(200, { "Content-Type": "text/plain" });
    res.end("Hello World");
});
server.listen(3000);',
        'test_cases' => [['name' => 'OK', 'function' => 'check', 'args' => ['createServer'], 'expected' => true]],
        'difficulty' => 'easy',
        'hints' => ['http.createServer()', 'res.end()'],
    ],
];
