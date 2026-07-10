<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 3,
        'title' => 'PHP: От нуля до PRO — ультимативный курс',
        'slug' => 'php-ot-nulya-do-pro',
        'description' => 'Самый полный курс PHP: 15 модулей, 50+ уроков с практическими примерами, тестами и мини-проектами. От основ до продвинутых тем: PDO, ООП, SOLID, тестирование, безопасность, кэширование и работа с API.',
        'full_description' => <<<'MARKER'
## О курсе

PHP — один из самых востребованных языков серверной веб-разработки. На нём работают WordPress (43% всех сайтов), Facebook (HHVM), Wikipedia, Laravel и миллионы других проектов. Этот курс — самое полное руководство по PHP на русском языке.

## Программа курса

### Модуль 1: Основы PHP (6 уроков)
- Установка, окружение, первый скрипт
- Переменные, типы данных, константы
- Операторы, сравнения, match()
- Циклы и итерация
- Числа, математика, даты/время
- Суперглобальные массивы и встроенные функции

### Модуль 2: Строки и кодировки (3 урока)
- Манипуляции строками (PHP 8 str_* функции)
- Мультибайтовые строки и UTF-8
- Регулярные выражения (preg_*)

### Модуль 3: Массивы и коллекции (3 урока)
- Типы массивов и базовые операции
- Функции высшего порядка (array_map, filter, reduce)
- Продвинутые операции, сортировка, деструктуризация

### Модуль 4: Функции и генераторы (4 урока)
- Объявление, типизация, параметры
- Замыкания, стрелочные функции, use
- Генераторы (yield) и итераторы
- Рекурсия и мемоизация

### Модуль 5: Файлы, потоки и директории (3 урока)
- Чтение и запись файлов
- Файловые потоки (fopen, fgets, fwrite)
- Работа с директориями, загрузка файлов

### Модуль 6: HTTP, формы и сессии (4 урока)
- $_GET, $_POST, $_SERVER, $_FILES
- Обработка и валидация форм
- Сессии и Cookies
- Построение REST API на чистом PHP

### Модуль 7: ООП — Основы (4 урока)
- Классы, свойства, методы, типизация
- Конструкторы, модификаторы доступа
- Статика, константы класса, трейты
- Магические методы (__toString, __call, __invoke)

### Модуль 8: ООП — Продвинутый (5 уроков)
- Наследование и полиморфизм
- Интерфейсы и абстрактные классы
- Enum, readonly, PHP 8 фичи
- Паттерны: Singleton, Factory, Repository
- Принципы SOLID

### Модуль 9: MySQL и PDO (4 урока)
- PDO подключение, настройка, ошибки
- CRUD: create, read, update, delete
- Prepared statements, инъекции
- Транзакции, связи, JOIN, пагинация

### Модуль 10: Безопасность (4 урока)
- SQL-инъекции и защита
- XSS, CSRF, SSRF, Clickjacking
- Хеширование, password_hash, шифрование
- Security чек-лист для продакшена

### Модуль 11: Composer и экосистема (3 урока)
- Composer: установка, autoload, версионирование
- PSR-4, PSR-7, PSR-14 стандарты
- Топ-10 пакетов и создание своего

### Модуль 12: Исключения и отладка (3 урока)
- Try/catch/finally, кастомные исключения
- Логирование (Monolog, error_log)
- Xdebug, PHPStan, Psalm, отладка

### Модуль 13: Тестирование (3 урока)
- PHPUnit: assert, SetUp, Data Providers
- Test Doubles: моки, стабы, шпионы (Mockery)
- TDD и функциональные тесты

### Модуль 14: Продвинутые темы (4 урока)
- cURL и Guzzle (работа с внешними API)
- Кэширование: APCu, Memcached, Redis
- Очереди: RabbitMQ, Redis (PhpAmqpLib)
- Работа с изображениями (GD, Imagick, Intervention)

### Модуль 15: Финальный проект (2 урока)
- Архитектура: проектирование приложения
- Реализация: блог с нуля

## Для кого этот курс

- Начинающие разработчики с нуля
- Frontend-разработчики, переходящие на backend
- Все, кто хочет систематизировать знания PHP

## Чему вы научитесь

- Писать чистый PHP-код с типизацией
- Работать с БД через PDO (безопасно и эффективно)
- Проектировать ООП-приложения (SOLID)
- Создавать REST API и CLI-инструменты
- Писать тесты (PHPUnit) и отлаживать (Xdebug)
- Использовать Composer, кэширование, очереди
- Обеспечивать безопасность приложений
MARKER,
        'level' => 'beginner',
        'language' => 'ru',
        'price' => 0,
        'subscription_required' => false,
        'duration' => 25000,
        'lessons_count' => 55,
        'featured' => true,
        'featured_image' => '/curses/php.png',
        'status' => 'published',
        'published_at' => 'now',
        'requirements' => json_encode([
            'Компьютер с доступом в интернет',
            'VS Code или PhpStorm',
            'Базовые знания HTML',
            'Желание учиться и практиковаться каждый день',
        ], JSON_UNESCAPED_UNICODE),
        'what_you_will_learn' => json_encode([
            'Писать чистый PHP-код со строгой типизацией',
            'Использовать ООП: классы, интерфейсы, трейты, enum, readonly',
            'Применять принципы SOLID и паттерны проектирования',
            'Работать с MySQL через PDO (транзакции, JOIN)',
            'Создавать REST API на чистом PHP',
            'Писать unit-тесты с PHPUnit',
            'Обеспечивать безопасность: XSS, CSRF, SQL-инъекции',
            'Работать с cURL/Guzzle, кэшированием, очередями',
            'Использовать Composer и PSR-4 автозагрузку',
            'Отлаживать через Xdebug и PHPStan',
            'Знать различия PHP 7.4 vs 8.0 vs 8.1 vs 8.2+',
        ], JSON_UNESCAPED_UNICODE),
        'target_audience' => json_encode([
            'Новички в программировании (с нуля)',
            'Frontend-разработчики (HTML/CSS/JS) желающие стать fullstack',
            'Начинающие PHP-разработчики для систематизации знаний',
            'Все, кто хочет научиться создавать веб-приложения',
        ], JSON_UNESCAPED_UNICODE),
        'technologies' => ['php'],
    ],
    'lessons' => [
        // ===================== MODULE 1: ОСНОВЫ PHP (6 lessons) =====================
        [
            'title' => '1.1 Установка PHP и первое окружение',
            'slug' => 'php-1-1-ustanovka',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'MARKER'
## Установка PHP — выбираем окружение

### Варианты окружения

| Инструмент | Уровень | Плюсы | Минусы |
|------------|---------|-------|--------|
| **XAMPP** | Начальный | Всё в одном (Apache+PHP+MySQL+phpMyAdmin), панель управления | Только под одну ОС, не для прода |
| **Docker** | Продвинутый | Изолированная среда, повторяемая, как продакшен | Нужно изучить Docker и docker-compose |
| **Laravel Herd** | Средний | Быстрая установка, автоматический nginx | Только macOS/Windows, платный |
| **PHP built-in server** | Разработка | `php -S localhost:8000`, не требует установки | Только для разработки, один поток |

### Установка через XAMPP (рекомендуется для новичков)

1. Скачайте XAMPP с [apachefriends.org](https://www.apachefriends.org/)
2. Установите, запустите, нажмите Start для Apache и MySQL
3. Создайте папку `curses/` в `htdocs/`
4. Создайте `curses/index.php`:

```php
<?php
// index.php — ваш первый PHP-скрипт
phpinfo(); // Покажет всю конфигурацию PHP
```

### PHP built-in server (встроенный)

```bash
# Перейдите в папку с проектом
cd /home/project

# Запустите сервер (PHP 8.0+)
php -S localhost:8000

# С флагом document root
php -S localhost:8000 -t public/
```

### Первый скрипт: Hello, World!

```php
<?php
// Создайте index.php

$greeting = 'Привет, мир!';

// Три способа вывода
echo $greeting;
print $greeting;
printf('%s', $greeting);

// Подробная информация о переменной
echo '<pre>';
var_dump($greeting);        // string(12) "Привет, мир!"
print_r([$greeting]);       // Array ( [0] => Привет, мир! )
echo '</pre>';
```

### Практическое задание

Создайте скрипт, который выводит:
1. Ваше имя и возраст
2. Текущую дату и время
3. Версию PHP (`PHP_VERSION` константа)
4. Информацию о вашей ОС (`PHP_OS`)

```php
<?php
echo "Имя: Иван\n";
echo "Возраст: 25\n";
echo "Дата: " . date('Y-m-d H:i:s') . "\n";
echo "PHP: " . PHP_VERSION . "\n";
echo "ОС: " . PHP_OS . "\n";
?>
```

### 💡 Совет профессионала

Всегда включайте показ ошибок при разработке:
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

### Ключевые выводы
- PHP — интерпретируемый язык, код выполняется на сервере
- Для разработки используйте XAMPP или `php -S`
- `echo` и `print` для вывода, `var_dump` для отладки
- `phpinfo()` — лучший друг при диагностике
MARKER,
        ],
        [
            'title' => '1.2 Переменные и типы данных — глубокое погружение',
            'slug' => 'php-1-2-peremennye',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'MARKER'
## Переменные и типы данных

### Как устроены переменные в PHP

PHP — язык с динамической типизацией. Переменная не имеет типа — тип имеет значение. Zend Engine хранит каждое значение в структуре `zval` (Zend Value):

```
zval {
    value -> union { long, double, str, hash, ... }
    type -> IS_STRING, IS_LONG, IS_ARRAY, ...
}
```

### Все типы данных

```php
// Скалярные типы
$string = "Hello";          // string — строка
$int = 42;                   // int — целое
$float = 3.14;               // float — дробное
$bool = true;                 // bool — логический

// Составные типы
$array = [1, 2, 3];          // array — массив
$object = new stdClass();     // object — объект
$callable = function() {};    // callable — вызываемое
$iterable = [1, 2, 3];        // iterable — итерируемое (PHP 7.1+)

// Специальные типы
$null = null;                 // null — отсутствие значения
$resource = fopen('file.txt', 'r'); // resource — ресурс

// Псевдотипы
// mixed — любой тип
// void — ничего не возвращает
// never — никогда не возвращает (exit, die)
```

### Системы счисления

```php
$decimal = 255;              // 10-чная
$hex = 0xFF;                 // 16-чная -> 255
$octal = 0377;               // 8-чная  -> 255
$binary = 0b11111111;        // 2-чная  -> 255 (PHP 5.4+)

// Разделители разрядов (PHP 7.4+)
$million = 1_000_000;        // 1000000, читаемость!
```

### Проверка и приведение типов

```php
// === Проверка типов ===
$val = "42";
is_string($val);    // true
is_numeric($val);   // true (это строка, но содержит число!)
is_int($val);       // false
is_array($val);     // false
is_null($val);      // false
is_object($val);    // false

// === Явное приведение (casting) ===
$int = (int) "42";          // 42
$float = (float) "3.14";    // 3.14
$string = (string) 42;       // "42"
$bool = (bool) 1;            // true

// === Неявное приведение (BEWARE!) ===
echo "Count: " . 5;          // "Count: 5" — int -> string (конкатенация)
echo 5 + "3 shoes";          // 8 — парсит "3" из начала строки
echo 5 + "shoes 3";          // 5 — строка не начинается с числа

// === intdiv — целочисленное деление (PHP 8+) ===
intdiv(10, 3);               // 3 (без остатка)
```

### Константы

```php
// Способ 1: const (compile-time, рекомендуется)
const APP_NAME = 'MyApp';
const DB_HOST = 'localhost';
const DEBUG = true;

// Способ 2: define() (runtime)
define('PI', 3.14159);
define('ENVIRONMENT', 'development');

// Магические константы (изменяются в зависимости от контекста)
echo __LINE__;     // Текущая строка
// __FILE__     — Путь к файлу
// __DIR__      — Директория файла
// __FUNCTION__ — Имя функции
// __CLASS__    — Имя класса
// __METHOD__   — Имя метода
// __NAMESPACE__— Имя пространства имён
```

### ⚠️ Типичные ошибки

```php
// Ошибка: путаница с присваиванием и сравнением
if ($count = 5) { /* ВСЕГДА true — присваивание! */ }
if ($count === 5) { /* Правильно — сравнение */ }

// Ошибка: сравнение с ==
0 == "foo";     // true (!) — PHP приводит "foo" к 0
"" == null;     // true
"0" == false;   // true
```

### Практическое задание

Напишите скрипт, который:
1. Создаёт константу `COURSE_NAME` со значением "PHP"
2. Объявляет переменные: название курса, количество уроков (55), цена (0)
3. Выводит всё через `echo`
4. Проверяет тип каждой переменной функцией `gettype()`

```php
<?php
const COURSE_NAME = 'PHP';
$title = 'От нуля до PRO';
$lessons = 55;
$price = 0.00;
$is_free = true;

echo COURSE_NAME . ': ' . $title . "\n";
echo "Уроков: $lessons, Цена: $price\n";
echo gettype($title) . ' | ' . gettype($lessons) . "\n"; // string | integer
?>
```

### Ключевые выводы
- PHP — динамическая типизация, тип у значения, не у переменной
- Всегда используйте `===` вместо `==`
- `const` для констант (быстрее `define`)
- `gettype()` и `is_*()` функции для проверки типов
- Для отладки — `var_dump()`
MARKER,
        ],
        [
            'title' => '1.3 Операторы, сравнения и match()',
            'slug' => 'php-1-3-operatori',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'MARKER'
## Операторы, сравнения и match()

### Арифметические операторы

```php
$a = 10;
$b = 3;

echo $a + $b;   // 13  — сложение
echo $a - $b;   // 7   — вычитание
echo $a * $b;   // 30  — умножение
echo $a / $b;   // 3.33 — деление (float!)
echo $a % $b;   // 1   — остаток от деления (модуль)
echo $a ** $b;  // 1000 — степень (PHP 5.6+)

// Инкремент/декремент
$i = 0;
echo $i++;      // 0 (пост-инкремент: сначала вернуть, потом +1)
echo ++$i;      // 2 (пре-инкремент: сначала +1, потом вернуть)
echo $i--;      // 2
echo --$i;      // 0
```

### Операторы сравнения — важнейшая тема!

```php
// == (нестрогое) — приводит типы
"42" == 42;     // true — строка стала числом
0 == "foo";     // true (!) — ЭТО ОПАСНО!
0 == null;      // true
null == false;  // true
"" == null;     // true
"0" == false;   // true
empty([]);      // true

// === (строгое) — сравнивает И значение, И тип — ВСЕГДА ИСПОЛЬЗУЙТЕ ЭТО!
"42" === 42;    // false
0 === "foo";    // false
0 === null;     // false
null === false; // false

// <=> (spaceship operator, PHP 7+)
// Возвращает -1, 0 или 1
echo 1 <=> 2;   // -1 (левое меньше)
echo 2 <=> 2;   // 0  (равны)
echo 3 <=> 2;   // 1  (левое больше)

// ?? (null coalescing, PHP 7+)
$name = $_GET['name'] ?? 'Гость';
// Аналог: isset($_GET['name']) ? $_GET['name'] : 'Гость'

// ?-> (nullsafe, PHP 8+)
$zip = $user?->address?->zip;
// Аналог: $user !== null ? $user->address?->zip : null
```

### Логические операторы

```php
// Приоритет: && > || > and > or (НЕ ОШИБИТЕСЬ!)
$a = true;
$b = false;

$a && $b;       // false — AND (И)
$a || $b;       // true  — OR (ИЛИ)
!$a;            // false — NOT (НЕ)
$a xor $b;      // true  — XOR (исключающее ИЛИ)
$a and $b;      // false — AND (низкий приоритет)
$a or $b;       // true  — OR (низкий приоритет)

// Short-circuit evaluation (ленивые вычисления)
true || expensiveFunction();  // expensiveFunction НЕ вызывается!
false && expensiveFunction(); // expensiveFunction НЕ вызывается!
```

### Условные конструкции

```php
$age = 18;

// 1. if/elseif/else
if ($age >= 18 && $age < 65) {
    echo 'Взрослый';
} elseif ($age >= 65) {
    echo 'Пенсионер';
} else {
    echo 'Несовершеннолетний';
}

// 2. Тернарный оператор
$status = $age >= 18 ? 'adult' : 'minor';

// 3. match() expression (PHP 8+) — ЗАМЕНА switch
$dayNum = date('N'); // 1 (Пн) - 7 (Вс)

$dayName = match ($dayNum) {
    1 => 'Понедельник',
    2 => 'Вторник',
    3 => 'Среда',
    4 => 'Четверг',
    5 => 'Пятница',
    6, 7 => 'Выходной',  // Несколько значений через запятую
    default => 'Неизвестный день',
};

// match() строгий! === вместо ==
match('1') {
    1 => 'int',    // НЕ сработает — строгое сравнение!
    '1' => 'string', // Сработает
};

// 4. switch (устаревший, нестрогий ==)
switch ($status) {
    case 'active':
        echo 'Активен';
        break;  // Забыли break? Проваливание в следующий case!
    case 'banned':
        echo 'Забанен';
        break;
    default:
        echo 'Неизвестно';
}
```

### 📊 Сводная таблица

| Конструкция | Строгость | Возвращает значение | Когда использовать |
|-------------|-----------|-------------------|-------------------|
| `if/else` | Любая | Нет | Сложная логика |
| Тернарный `?:` | Любая | Да | Простое условие |
| `match()` | `===` | Да | Много значений (PHP 8+) |
| `switch` | `==` | Нет | Избегайте! |
| `??` | `isset()` | Да | Проверка на null |

### Практическое задание

Создайте скрипт-калькулятор оценок:
1. Создайте переменную `$score` от 0 до 100
2. Используйте `match()` для вывода: 90-100 → "Отлично", 75-89 → "Хорошо", 50-74 → "Удовлетворительно", <50 → "Неуд"
3. Используйте тернарник для проверки: сдал ($score >= 50) или нет

```php
<?php
$score = 85;

$grade = match(true) {
    $score >= 90 => 'Отлично',
    $score >= 75 => 'Хорошо',
    $score >= 50 => 'Удовлетворительно',
    default => 'Неудовлетворительно',
};

$passed = $score >= 50 ? 'Сдал' : 'Не сдал';

echo "Оценка: $grade\n";
echo "Статус: $passed\n";
?>
```

### Ключевые выводы
- `===` всегда вместо `==` — безопасность и предсказуемость
- `match()` — строгая замена `switch` в PHP 8+
- `??` для безопасного доступа к массивам
- `<=>` для сортировки и сравнения
- Тернарник для коротких условий, `if` для сложных
        // ===== Lesson 1.4 =====
        [
            'title' => '1.4 Циклы — от for до бесконечности',
            'slug' => 'php-1-4-cikly',
            'type' => 'text',
            'sort_order' => 3,
            'is_free' => true,
            'content' => <<<'MARKER'
## Циклы — основа управления потоком

### for — когда известно количество итераций

```php
// Классический for
for ($i = 0; $i < 5; $i++) {
    echo "Квадрат $i = " . ($i * $i) . "\n";
}
// 0, 1, 4, 9, 16

// Обратный отсчёт
for ($i = 10; $i > 0; $i--) {
    echo $i . '...';
}
echo 'ПУСК!';

// С шагом 2
for ($i = 0; $i <= 10; $i += 2) {
    echo $i . ' ';  // 0 2 4 6 8 10
}

// Несколько счётчиков
for ($i = 0, $j = 10; $i < $j; $i++, $j--) {
    echo "i=$i j=$j\n";
}
```

### while — когда условие проверяется до выполнения

```php
// Чтение из БД
$rows = fetchFromDatabase();
$i = 0;
while (isset($rows[$i])) {
    echo $rows[$i]['name'] . "\n";
    $i++;
}

// Числа Фибоначчи до 100
$a = 0; $b = 1;
while ($a <= 100) {
    echo $a . ' ';
    [$a, $b] = [$b, $a + $b];
}
// 0 1 1 2 3 5 8 13 21 34 55 89
```

### do-while — гарантированно хотя бы один раз

```php
// Игра "Угадай число"
$secret = 7;
do {
    $guess = (int) readline('Угадай число (1-10): ');
    if ($guess < $secret) echo "Больше!\n";
    if ($guess > $secret) echo "Меньше!\n";
} while ($guess !== $secret);

echo "Правильно!\n";
```

### foreach — самый популярный цикл

```php
$users = [
    ['name' => 'Иван', 'age' => 25],
    ['name' => 'Мария', 'age' => 30],
    ['name' => 'Пётр', 'age' => 28],
];

// Простой foreach
foreach ($users as $user) {
    echo $user['name'] . ' (' . $user['age'] . ')' . "\n";
}

// С ключами
$grades = ['PHP' => 95, 'JS' => 87, 'HTML' => 92];
foreach ($grades as $subject => $score) {
    echo "$subject: $score%\n";
}

// Изменение элементов через ссылку &
foreach ($users as &$user) {
    $user['status'] = 'active';
}
unset($user); // !!! ВАЖНО: сбросить ссылку!

// Деструктуризация в foreach (PHP 7.1+)
$matrix = [[1, 2], [3, 4], [5, 6]];
foreach ($matrix as [$a, $b]) {
    echo "($a, $b) ";  // (1, 2) (3, 4) (5, 6)
}
```

### Управление циклом

```php
// continue — пропустить итерацию
for ($i = 0; $i < 10; $i++) {
    if ($i % 2 === 0) continue;
    echo $i . ' ';  // 1 3 5 7 9
}

// break — выйти из цикла
for ($i = 0; $i < 100; $i++) {
    if ($i > 5) break;
    echo $i . ' ';  // 0 1 2 3 4 5
}

// break N — выход из N вложенных циклов
for ($i = 0; $i < 5; $i++) {
    for ($j = 0; $j < 5; $j++) {
        if ($i * $j > 6) break 2;  // выход из обоих циклов!
        echo "($i,$j) ";
    }
}
// (0,0) (0,1) (0,2) (0,3) (0,4) (1,0) (1,1) (1,2)
```

### Бесконечный цикл (и как из него выйти)

```php
// Бесконечный — НО с условием выхода
$attempts = 0;
while (true) {
    $attempts++;
    $result = tryOperation();
    if ($result !== null) {
        echo "Успех после $attempts попыток";
        break;
    }
    if ($attempts >= 10) {
        echo "Слишком много попыток";
        break;
    }
}
```

### ⚠️ Типичные ошибки

```php
// ❌ Забытая ссылка
foreach ($arr as &$v) { $v *= 2; }
// $v всё ещё ссылка на последний элемент!
foreach ($arr as $v) { /* меняет последний элемент! */ }

// ✅ Всегда unset после ссылки!
foreach ($arr as &$v) { $v *= 2; }
unset($v);

// ❌ Сравнение с == в цикле
for ($i = 0; $i == 10; $i++) { /* никогда не выполнится */ }

// ✅ Правильно
for ($i = 0; $i <= 10; $i++) { /* выполнится */ }
```

### Практическое задание: таблица умножения

Создайте скрипт, который выводит таблицу умножения 10×10

```php
<?php
echo "   |";
for ($i = 1; $i <= 10; $i++) printf("%4d", $i);
echo "\n" . str_repeat('-', 45) . "\n";

for ($i = 1; $i <= 10; $i++) {
    printf("%2d |", $i);
    for ($j = 1; $j <= 10; $j++) {
        printf("%4d", $i * $j);
    }
    echo "\n";
}
?>
```

### Ключевые выводы
- `for` когда знаете количество, `foreach` для массивов, `while` для условий
- `break N` для выхода из вложенных циклов
- Всегда `unset()` после использования ссылки `&` в foreach
- `continue` пропускает итерацию, `break` выходит из цикла
MARKER,
        ],
        // ===== Lesson 1.5 =====
        [
            'title' => '1.5 Числа, математика и работа с датами',
            'slug' => 'php-1-5-chisla-daty',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'MARKER'
## Числа, математические функции и DateTime

### Округление чисел

```php
$pi = 3.1415926535;

echo round($pi);           // 3 — математическое округление
echo round($pi, 2);        // 3.14 — до 2 знаков
echo round($pi, 4);        // 3.1416
echo ceil(3.14);           // 4 — вверх (потолок)
echo floor(3.14);          // 3 — вниз (пол)
echo floor(3.99);          // 3
echo intval(3.99);         // 3 — отбрасывание дробной части

// Режимы округления (PHP 7+)
echo round(3.5, 0, PHP_ROUND_HALF_UP);    // 4 — стандарт
echo round(3.5, 0, PHP_ROUND_HALF_DOWN);  // 3 — вниз
echo round(3.5, 0, PHP_ROUND_HALF_EVEN);  // 4 — к чётному
echo round(3.5, 0, PHP_ROUND_HALF_ODD);   // 3 — к нечётному
```

### Математические функции

```php
echo abs(-5);        // 5 — модуль
echo max(1, 5, 3);   // 5 — максимум
echo min(1, 5, 3);   // 1 — минимум
echo sqrt(16);       // 4 — квадратный корень
echo pow(2, 8);      // 256 — степень
echo exp(1);         // 2.718 — e^1
echo log(100);       // 4.605 — натуральный логарифм
echo log10(100);     // 2 — десятичный логарифм
echo deg2rad(180);   // 3.14159 — градусы в радианы
echo rad2deg(M_PI);  // 180 — радианы в градусы

// Константы
echo M_PI;     // 3.1415926535898
echo M_E;      // 2.718281828459
echo M_LN2;    // 0.69314718055995
echo M_SQRT2;  // 1.4142135623731

// Случайные числа
echo rand(1, 100);        // случайное от 1 до 100
echo mt_rand(1, 100);     // быстрее rand()
echo random_int(1, 100);  // криптографически стойкое (PHP 7+)

// Форматирование чисел
echo number_format(1234567.891, 2, ',', ' ');  // 1 234 567,89
echo number_format(1234567.891, 0);             // 1,234,568
echo money_format('%i', 1234.56);               // 1 234.56 RUB (deprecated in PHP 8+)
```

### Работа с датами и временем

```php
// === date() — форматирование ===
echo date('Y-m-d H:i:s');           // 2026-07-05 14:30:00
echo date('d.m.Y');                  // 05.07.2026
echo date('H:i');                    // 14:30
echo date('l');                      // Sunday (название дня)
echo date('N');                      // 7 (день недели, 1-7)
echo date('W');                      // 27 (номер недели)

// === timestamp ===
echo time();                         // текущий Unix timestamp
echo mktime(14, 30, 0, 7, 5, 2026); // timestamp для конкретной даты
echo strtotime('next Monday');       // timestamp для следующего понедельника
echo strtotime('+7 days');           // +7 дней от сегодня
echo strtotime('last day of this month'); // конец месяца

// === DateTime класс (объектный подход) ===
$date = new DateTime();
echo $date->format('Y-m-d');         // 2026-07-05

// Модификация
$date = new DateTime('2026-07-05');
$date->modify('+1 month');
echo $date->format('Y-m-d');         // 2026-08-05

// Разница между датами
$start = new DateTime('2023-01-01');
$end = new DateTime('2026-12-31');
$diff = $start->diff($end);
echo $diff->days . ' дней';          // 1460
echo $diff->y . ' лет';              // 3
echo $diff->m . ' месяцев';          // 11
echo $diff->d . ' дней';             // 30

// === DateTimeImmutable (рекомендуется!) ===
$date = new DateTimeImmutable('2026-07-05');
$nextWeek = $date->modify('+7 days');
echo $date->format('Y-m-d');         // 2026-07-05 (НЕ ИЗМЕНИЛСЯ!)
echo $nextWeek->format('Y-m-d');     // 2026-07-12

// === DateInterval ===
$interval = new DateInterval('P3M'); // 3 месяца
$date = (new DateTime())->add($interval);

// === Временные зоны ===
$tz = new DateTimeZone('Europe/Moscow');
$date = new DateTime('now', $tz);
echo $date->format('Y-m-d H:i:s');   // с учётом часового пояса

// === Периоды (DatePeriod) ===
$start = new DateTime('2026-01-01');
$end = new DateTime('2026-01-31');
$interval = DateInterval::createFromDateString('1 day');
$period = new DatePeriod($start, $interval, $end);

foreach ($period as $day) {
    echo $day->format('d.m') . ' ';  // все дни января
}
```

### ⚠️ Предупреждение

Никогда не используйте `rand()` для криптографических целей — используйте `random_int()`. Для генерации паролей — `bin2hex(random_bytes(16))`.

### Практическое задание: калькулятор возраста

Напишите скрипт, который принимает дату рождения и вычисляет точный возраст (лет, месяцев, дней):

```php
<?php
function calculateAge(string $birthDate): array {
    $birth = new DateTime($birthDate);
    $now = new DateTime('now');
    $diff = $birth->diff($now);
    
    return [
        'years' => $diff->y,
        'months' => $diff->m,
        'days' => $diff->d,
        'total_days' => $diff->days,
    ];
}

$age = calculateAge('2000-01-15');
echo "Вам {$age['years']} лет, {$age['months']} месяцев, {$age['days']} дней\n";
echo "Всего прожито дней: {$age['total_days']}\n";
?>
```

### Ключевые выводы
- `DateTimeImmutable` безопаснее `DateTime` (не мутирует)
- `random_int()` для криптографической стойкости
- `DatePeriod` для итерации по диапазону дат
- `strtotime()` удобен для относительных дат
- `number_format()` для форматирования чисел с разделителями
MARKER,
        ],
        // ===== Lesson 1.6: NEW — Суперглобальные массивы =====
        [
            'title' => '1.6 Суперглобальные массивы и встроенные функции',
            'slug' => 'php-1-6-superglobals',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'MARKER'
## Суперглобальные массивы — встроенные переменные PHP

### Что такое суперглобальные массивы?

Это встроенные массивы, доступные в любой области видимости (функции, класса, файла) без ключевого слова `global`.

```php
<?php
// Доступны ВЕЗДЕ без global!

function test(): void {
    // $_SERVER доступен сразу, без global $_SERVER
    echo $_SERVER['REQUEST_URI'];
}
```

### Все суперглобальные массивы

| Массив | Описание | Пример |
|--------|----------|--------|
| `$_GET` | Параметры URL | `?id=5&page=2` |
| `$_POST` | Данные формы (POST) | `$_POST['email']` |
| `$_REQUEST` | GET + POST + COOKIE | Избегайте! |
| `$_SERVER` | Информация о сервере | `$_SERVER['HTTP_HOST']` |
| `$_FILES` | Загруженные файлы | `$_FILES['avatar']` |
| `$_SESSION` | Сессия | `$_SESSION['user_id']` |
| `$_COOKIE` | Cookies | `$_COOKIE['token']` |
| `$_ENV` | Переменные окружения | `$_ENV['DB_HOST']` |
| `$GLOBALS` | Все глобальные переменные | `$GLOBALS['db']` |

### Практика: $_SERVER

```php
// Получение информации о текущем запросе
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';     // example.com
$uri = $_SERVER['REQUEST_URI'] ?? '/';            // /page?q=test
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';    // GET, POST
$ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';    // IP клиента
$agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'; // Браузер
$port = $_SERVER['SERVER_PORT'] ?? '80';          // 443, 80
$scheme = $_SERVER['REQUEST_SCHEME'] ?? 'http';   // http, https

// Простой роутер
$path = parse_url($uri, PHP_URL_PATH);

match ($path) {
    '/' => require 'home.php',
    '/about' => require 'about.php',
    '/contact' => require 'contact.php',
    default => http_response_code(404),
};
```

### 100+ встроенных функций: категории

```php
// === Строковые ===
strlen(), strpos(), str_replace(), substr(), trim()
str_starts_with(), str_contains(), str_ends_with()  // PHP 8+

// === Массивы ===
array_map(), array_filter(), array_reduce()
array_merge(), array_diff(), array_intersect()
array_keys(), array_values(), in_array()

// === Файлы ===
file_get_contents(), file_put_contents()
fopen(), fclose(), fgets(), fwrite()
scandir(), mkdir(), unlink(), file_exists()

// === JSON ===
json_encode(), json_decode()  // с JSON_THROW_ON_ERROR (PHP 7.3+)

// === Типы ===
gettype(), is_string(), is_int(), is_array(), is_null()
var_dump(), print_r()

// === HTML ===
htmlspecialchars(), htmlentities(), strip_tags()

// === URL ===
parse_url(), http_build_query(), urlencode()

// === Математика ===
round(), ceil(), floor(), max(), min(), abs()

// === Дата/время ===
date(), time(), strtotime(), mktime()

// === Прочее ===
exit(), die(), sleep(), usleep()
compact(), extract()  // extract — ОПАСНО, избегайте!
sprintf(), printf()
```

### ⚠️ extract() — опасная функция

```php
// ❌ НИКОГДА не делайте так
$data = ['name' => 'hacker', 'is_admin' => true];
extract($data);
echo $name;      // 'hacker'
echo $is_admin;  // true — ПЕРЕЗАПИСАЛО существующую переменную!

// ✅ Вместо extract используйте
$name = $data['name'] ?? 'default';
$is_admin = $data['is_admin'] ?? false;
```

### Практическое задание

Создайте скрипт, который выводит информацию о текущем запросе:

```php
<?php
echo "Схема: " . ($_SERVER['REQUEST_SCHEME'] ?? 'http') . "\n";
echo "Хост: " . ($_SERVER['HTTP_HOST'] ?? 'unknown') . "\n";
echo "URI: " . ($_SERVER['REQUEST_URI'] ?? '/') . "\n";
echo "Метод: " . ($_SERVER['REQUEST_METHOD'] ?? 'GET') . "\n";
echo "IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "\n";
echo "User-Agent: " . ($_SERVER['HTTP_USER_AGENT'] ?? 'unknown') . "\n";
echo "Параметры GET: ";
print_r($_GET);
echo "\n";
?>
```

### Ключевые выводы
- Суперглобалы доступны везде без `global`
- `$_SERVER` — информация о сервере и запросе
- `$_GET` / `$_POST` — данные от клиента
- `extract()` — опасен, не используйте
- PHP имеет 1000+ встроенных функций — используйте документацию!
MARKER,
        ],

        // ===== MODULE 1 QUIZ =====
        [
            'title' => '📝 Тест: Основы PHP',
            'slug' => 'quiz-php-1-basics',
            'type' => 'quiz',
            'sort_order' => 6,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 1: Основы PHP',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой символ начинает PHP-код?', 'type' => 'single', 'options' => ['#', '<?php', '<%', '%%'], 'correct_answer' => 1, 'explanation' => 'PHP-код начинается с тега <?php.', 'xp' => 5],
                    ['question' => 'Как безопасно сравнить переменные в PHP?', 'type' => 'single', 'options' => ['==', '===', '=', '!='], 'correct_answer' => 1, 'explanation' => '=== проверяет и значение, и тип — это безопасно.', 'xp' => 10],
                    ['question' => 'Какой тип у 0xFF?', 'type' => 'single', 'options' => ['string', 'int', 'float', 'hex'], 'correct_answer' => 1, 'explanation' => '0xFF — шестнадцатеричная запись числа 255 (int).', 'xp' => 15],
                    ['question' => 'Что возвращает match() в PHP 8?', 'type' => 'single', 'options' => ['void', 'значение', 'массив', 'объект'], 'correct_answer' => 1, 'explanation' => 'match() — выражение, возвращает значение.', 'xp' => 15],
                    ['question' => 'Как создать константу?', 'type' => 'single', 'options' => ['const PI = 3.14', '$PI = 3.14', 'let PI = 3.14', 'var PI = 3.14'], 'correct_answer' => 0, 'explanation' => 'const или define() для констант.', 'xp' => 5],
                    ['question' => 'Какой цикл лучше для перебора массива?', 'type' => 'single', 'options' => ['for', 'while', 'foreach', 'do-while'], 'correct_answer' => 2, 'explanation' => 'foreach специально создан для перебора массивов.', 'xp' => 10],
                    ['question' => 'Что такое null coalescing (??)?', 'type' => 'single', 'options' => ['Проверяет на false', 'Возвращает правое если левое null/неопределено', 'Создаёт переменную', 'Удаляет переменную'], 'correct_answer' => 1, 'explanation' => '?? возвращает правое значение если левое null или не определено (isset).', 'xp' => 15],
                    ['question' => 'Какой метод DateTime НЕ изменяет исходный объект?', 'type' => 'single', 'options' => ['DateTime::modify()', 'DateTimeImmutable::modify()', 'DateTime::add()', 'DateTime::sub()'], 'correct_answer' => 1, 'explanation' => 'DateTimeImmutable возвращает НОВЫЙ объект, не меняя исходный.', 'xp' => 20],
                    ['question' => 'Какой суперглобал содержит URL параметры?', 'type' => 'single', 'options' => ['$_POST', '$_GET', '$_SERVER', '$_ENV'], 'correct_answer' => 1, 'explanation' => '$_GET содержит параметры из строки запроса URL.', 'xp' => 10],
                    ['question' => 'Почему extract() опасен?', 'type' => 'single', 'options' => ['Медленный', 'Может перезаписать существующие переменные', 'Не работает с массивами', 'Устарел'], 'correct_answer' => 1, 'explanation' => 'extract() создаёт переменные из массива, что может перезаписать существующие.', 'xp' => 20],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        // ===================== MODULE 2: СТРОКИ И КОДИРОВКИ (3 lessons) =====================
        [
            'title' => '2.1 Манипуляции строками — PHP 8 str_* функции',
            'slug' => 'php-2-1-stroki',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => false,
            'content' => <<<'MARKER'
## Манипуляции строками

### Новые функции PHP 8

PHP 8.0 ввёл 6 новых строковых функций, которые делают код чище:

```php
$text = 'Hello, World!';

// str_contains() — содержит ли строка подстроку?
str_contains($text, 'World');   // true
str_contains($text, 'PHP');     // false

// str_starts_with() — начинается ли с подстроки?
str_starts_with($text, 'Hello'); // true
str_starts_with($text, 'hello'); // false (регистрозависимо!)

// str_ends_with() — заканчивается ли на подстроку?
str_ends_with($text, '!');      // true

// До PHP 8 приходилось писать:
strpos($text, 'World') !== false; // нечитаемо!
substr($text, 0, 5) === 'Hello';  // костыль
```

### Длина строки

```php
// strlen — длина в байтах
$text = 'Привет';
echo strlen($text);       // 12 (6 букв × 2 байта в UTF-8)

// mb_strlen — длина в символах (Unicode)
echo mb_strlen($text);    // 6 (правильно!)

// Всегда используйте mb_* для Unicode!
```

### Поиск и извлечение

```php
$text = 'The quick brown fox jumps over the lazy dog';

// Позиция подстроки
strpos($text, 'fox');           // 16
strpos($text, 'dog');           // 40
strrpos($text, 'the');          // 31 (последнее вхождение)

// Извлечение части
substr($text, 0, 3);            // 'The'
substr($text, -3);              // 'dog' (с конца)
substr($text, 16, 3);           // 'fox'

// До PHP 8 (безопасный substr)
mb_substr($text, 0, 3, 'UTF-8');
```

### Замена

```php
$text = 'Hello, World!';

// Простая замена
str_replace('World', 'PHP', $text);      // 'Hello, PHP!'
str_ireplace('world', 'PHP', $text);     // без учёта регистра

// Замена массива
$text = 'Today is {day}. Welcome to {course}';
$vars = ['{day}' => 'Monday', '{course}' => 'PHP'];
strtr($text, $vars);  // 'Today is Monday. Welcome to PHP'

// substr_replace — замена части
substr_replace('Hello World', 'PHP', 6); // 'Hello PHP'
```

### Регистр

```php
strtolower('HELLO');     // 'hello'
strtoupper('hello');     // 'HELLO'
ucfirst('hello world'); // 'Hello world'
lcfirst('Hello world'); // 'hello world'
ucwords('hello world'); // 'Hello World'

// mb_* для Unicode (русский, турецкий и т.д.)
mb_strtolower('ПРИВЕТ');  // 'привет'
mb_strtoupper('привет');  // 'ПРИВЕТ'
```

### Обрезка

```php
$text = '  Hello, World!  ';

trim($text);             // 'Hello, World!' — удаляет пробелы с обоих сторон
ltrim($text);            // 'Hello, World!  '
rtrim($text);            // '  Hello, World!'

// Кастомные символы
trim('...Hello...', '.');  // 'Hello'

// str_pad — заполнение до длины
str_pad('42', 5, '0');       // '42000' (дополняет СПРАВА)
str_pad('42', 5, '0', STR_PAD_LEFT);  // '00042'
str_pad('42', 5, '-', STR_PAD_BOTH);  // '-42--'
```

### Разбиение и склейка

```php
// explode — строка в массив
$csv = 'apple,banana,cherry';
$fruits = explode(',', $csv);  // ['apple', 'banana', 'cherry']

// implode (join) — массив в строку
$fruits = ['apple', 'banana', 'cherry'];
impload(', ', $fruits);         // 'apple, banana, cherry'

// str_split — по символам
str_split('Hello');              // ['H', 'e', 'l', 'l', 'o']

// chunk_split — с разделителем через N символов
chunk_split('HelloWorld', 5, '-');  // 'Hello-World-'
```

### Практическое задание

Создайте функцию, которая форматирует имя пользователя:

```php
<?php
function formatName(string $firstName, string $lastName): string {
    $firstName = mb_ucfirst(mb_strtolower(trim($firstName)));
    $lastName = mb_ucfirst(mb_strtolower(trim($lastName)));
    return "$firstName $lastName";
}

echo formatName('  ИВАН ', '  ПЕТРОВ  ');  // Иван Петров
echo formatName('мария', 'СМИРНОВА');       // Мария Смирнова
?>
```

### Ключевые выводы
- PHP 8: `str_contains()`, `str_starts_with()`, `str_ends_with()`
- Для Unicode всегда используйте `mb_*` функции
- `trim()` для удаления лишних пробелов
- `explode()` / `implode()` для конвертации строка↔массив
MARKER,
        ],
        [
            'title' => '2.2 Мультибайтовые строки и UTF-8',
            'slug' => 'php-2-2-multibyte',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'MARKER'
## Мультибайтовые строки и UTF-8

### Почему UTF-8 важен?

В UTF-8 символы занимают разное количество байт:
- Латинские буквы: 1 байт (ASCII)
- Кириллица, арабский, иврит: 2 байта
- Иероглифы, эмодзи: 3-4 байта

```php
// strlen считает БАЙТЫ, не символы!
$name = 'Иван';
echo strlen($name);         // 8 (4 буквы × 2 байта)
echo mb_strlen($name);      // 4 (правильно!)

$emoji = '😀👍🚀';
echo strlen($emoji);        // 12 (3 эмодзи × 4 байта!)
echo mb_strlen($emoji);     // 3 (правильно!)
```

### mb_* функции — полный список

```php
$text = 'Привет, мир!';

mb_strlen($text);           // 12 (символов)
mb_substr($text, 0, 6);     // 'Привет'
mb_strpos($text, 'мир');    // 8
mb_strtolower($text);       // 'привет, мир!'
mb_strtoupper($text);       // 'ПРИВЕТ, МИР!'

// Важно!
strtolower('ПРИВЕТ');       // 'Ð¿ÑÐ¸Ð²ÐµÑ' — кракозябры!
mb_strtolower('ПРИВЕТ');    // 'привет' — правильно!
```

### Кодировка и преобразование

```php
// Проверка кодировки
mb_detect_encoding($text, ['UTF-8', 'Windows-1251']);

// Конвертация между кодировками
$win1251 = 'Привет';
$utf8 = mb_convert_encoding($win1251, 'UTF-8', 'Windows-1251');

// Ещё проще:
$utf8 = iconv('Windows-1251', 'UTF-8//IGNORE', $win1251);

// Проверка на валидность UTF-8
mb_check_encoding($text, 'UTF-8');  // true/false
```

### Работа с эмодзи

```php
// Разделить строку на символы (графемы)
$text = 'Привет! 😀';
preg_match_all('/./su', $text, $chars);  // ['П','р','и','в','е','т','!',' ','😀']

// Количество графем (реальных символов)
$text = '👨‍👩‍👧‍👦';  // Семья — это 7 Unicode codepoints, но 1 графема!
echo mb_strlen($text);          // 7 (codepoints)
echo grapheme_strlen($text);    // 1 (графема)
```

### ⚠️ Типичная ошибка с URL

```php
// ❌ Неправильно
$url = 'https://example.com/путь';
echo urlencode($url);  // испортит весь URL

// ✅ Правильно — кодировать только путь
$path = 'путь/файл.php';
echo 'https://example.com/' . urlencode($path);
echo rawurlencode($path);
```

### Практическое задание

Создайте функцию обрезки текста с многоточием:

```php
<?php
function truncate(string $text, int $maxLength = 30): string {
    if (mb_strlen($text) <= $maxLength) {
        return $text;
    }
    return mb_substr($text, 0, $maxLength - 3) . '...';
}

echo truncate('PHP — это язык программирования', 20);
// 'PHP — это язык...'

echo truncate('Короткий текст', 30);
// 'Короткий текст'
?>
```

### Ключевые выводы
- Всегда используйте `mb_*` для работы с Unicode
- `strlen` считает байты, `mb_strlen` — символы
- `grapheme_strlen` считает графемы (эмодзи семьи)
- `mb_convert_encoding` для смены кодировки
- `urlencode` кодирует для URL, НЕ весь URL целиком
MARKER,
        ],
        [
            'title' => '2.3 Регулярные выражения — практическое руководство',
            'slug' => 'php-2-3-regex',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
            'content' => <<<'MARKER'
## Регулярные выражения (PCRE)

### Основы синтаксиса

```
/pattern/modifiers
```

| Метасимвол | Значение | Пример |
|------------|----------|--------|
| `\d` | Любая цифра [0-9] | `/\d+/` — одно или более чисел |
| `\w` | Буква/цифра/_ | `/\w+/` — слово |
| `\s` | Пробел/таб/перенос | `/\s+/` — пробельные символы |
| `.` | Любой символ (кроме \n) | `/.*/` — всё подряд |
| `^` | Начало строки | `/^Hello/` — начинается с Hello |
| `$` | Конец строки | `/world$/` — заканчивается на world |
| `*` | 0 или более | `/a*/` — a, aa, aaa или ничего |
| `+` | 1 или более | `/a+/` — a, aa, aaa... |
| `?` | 0 или 1 | `/colou?r/` — color или colour |
| `{n}` | Ровно n раз | `/\d{3}/` — три цифры |
| `{n,}` | n или более | `/\d{3,}/` — 3+ цифры |
| `{n,m}` | от n до m | `/\d{2,4}/` — 2-4 цифры |
| `[abc]` | Любой из набора | `/[aeiou]/` — гласная |
| `[^abc]` | НЕ из набора | `/[^0-9]/` — не цифра |
| `(abc)` | Группа | `/(foo)+/` — foofoofoo |
| `|` | ИЛИ | `/cat|dog/` — cat или dog |

### preg_match() — проверка соответствия

```php
$email = 'user@example.com';

if (preg_match('/^[\w.+-]+@[\w-]+\.[a-z]{2,}$/i', $email)) {
    echo 'Валидный email';
}

// С захватом групп
$text = 'Мой номер: +7 (999) 123-45-67';
$pattern = '/\((\d{3})\)\s*(\d{3})[- ]?(\d{2})[- ]?(\d{2})/';

if (preg_match($pattern, $text, $matches)) {
    echo "Код: " . $matches[1];  // 999
    echo "Номер: " . $matches[2] . $matches[3] . $matches[4];  // 1234567
}

// Именованные группы (PHP 7.2+)
preg_match('/\((?P<code>\d{3})\)/', $text, $m);
echo $m['code'];  // 999
```

### preg_match_all() — все совпадения

```php
$text = 'Температура: 23°C, влажность: 65%, давление: 760 мм';
preg_match_all('/\d+/', $text, $matches);
print_r($matches[0]);  // ['23', '65', '760']

// С HTML
$html = '<a href="/page1">One</a> <a href="/page2">Two</a>';
preg_match_all('/<a\s+href="([^"]+)">([^<]+)<\/a>/', $html, $m);
// $m[1] = ['/page1', '/page2']
// $m[2] = ['One', 'Two']
```

### preg_replace() — замена

```php
$text = 'Позвоните: 123-45-67 или 987-65-43';

// Простая замена
echo preg_replace('/\d{3}-\d{2}-\d{2}/', '***-**-**', $text);
// 'Позвоните: ***-**-** или ***-**-**'

// С callback
echo preg_replace_callback('/(\d+)/', fn($m) => $m[0] * 2, '10 + 20 = 30');
// '20 + 40 = 60'
```

### preg_split() — разбиение

```php
$text = 'word1, word2; word3   word4';
$parts = preg_split('/[\s,;]+/', $text);
// ['word1', 'word2', 'word3', 'word4']
```

### ⚠️ Распространённые ошибки

```php
// Ошибка: не экранирован спецсимвол
preg_match('/.+/', $text); // . = любой символ, а не точка!
preg_match('/\.+/', $text); // точка

// Ошибка: забыли разделитель
preg_match('pattern', $text); // ОШИБКА!
preg_match('/pattern/', $text); // ПРАВИЛЬНО

// Ошибка: слишком длинный паттерн — PREG_BACKTRACK_LIMIT_ERROR
preg_match('/(.*)*/', $text); // КАТАСТРОФИЧЕСКИЙ BACKTRACKING!
// Используйте: (.*?) — ленивый квантификатор
```

### Практическое задание: валидатор форм

```php
<?php
function validateForm(array $data): array {
    $errors = [];

    // Email
    if (!preg_match('/^[\w.+-]+@[\w-]+\.[a-z]{2,}$/i', $data['email'] ?? '')) {
        $errors['email'] = 'Невалидный email';
    }

    // Телефон (+7 (999) 123-45-67)
    if (!preg_match('/^\+7\s\(\d{3}\)\s\d{3}-\d{2}-\d{2}$/', $data['phone'] ?? '')) {
        $errors['phone'] = 'Формат: +7 (999) 123-45-67';
    }

    // Только буквы и пробелы
    if (!preg_match('/^[\p{L}\s-]+$/u', $data['name'] ?? '')) {
        $errors['name'] = 'Только буквы';
    }

    return $errors;
}
?>
```

### Ключевые выводы
- `preg_match` — проверка, `preg_match_all` — все вхождения
- `preg_replace` — замена, `preg_replace_callback` — с вычислениями
- Используйте `^...$` для точного совпадения
- `\p{L}` для Unicode букв, всегда с флагом `u`
- Опасайтесь катастрофического backtracking: `(.*)*`
MARKER,
        ],
        // MODULE 2 QUIZ
        [
            'title' => '📝 Тест: Строки и регулярные выражения',
            'slug' => 'quiz-php-2-strings',
            'type' => 'quiz',
            'sort_order' => 10,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 2: Строки',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что вернёт strlen("Привет")?', 'type' => 'single', 'options' => ['6', '8', '12', '4'], 'correct_answer' => 2, 'explanation' => 'strlen считает байты: 6 букв × 2 байта = 12 в UTF-8.', 'xp' => 10],
                    ['question' => 'Какая функция проверяет содержит ли строка подстроку (PHP 8)?', 'type' => 'single', 'options' => ['strpos()', 'str_contains()', 'in_array()', 'substr()'], 'correct_answer' => 1, 'explanation' => 'str_contains() — новая функция PHP 8.0.', 'xp' => 10],
                    ['question' => 'Что делает trim("  Hello  ")?', 'type' => 'single', 'options' => ['"Hello"', '"  Hello  "', '"Hello  "', '"  Hello"'], 'correct_answer' => 0, 'explanation' => 'trim удаляет пробелы с обеих сторон.', 'xp' => 5],
                    ['question' => 'Какой модификатор для Unicode в регулярках?', 'type' => 'single', 'options' => ['i', 'm', 'u', 's'], 'correct_answer' => 2, 'explanation' => 'Флаг u включает режим Unicode.', 'xp' => 15],
                    ['question' => 'Что захватывает preg_match_all?', 'type' => 'single', 'options' => ['Первое совпадение', 'Все совпадения', 'Последнее', 'Случайное'], 'correct_answer' => 1, 'explanation' => 'preg_match_all находит все вхождения паттерна.', 'xp' => 10],
                    ['question' => 'Какая функция разбивает строку в массив?', 'type' => 'single', 'options' => ['implode', 'explode', 'split', 'join'], 'correct_answer' => 1, 'explanation' => 'explode разбивает строку по разделителю.', 'xp' => 5],
                    ['question' => 'Что вернёт mb_strlen("😀")?', 'type' => 'single', 'options' => ['4', '1', '2', '0'], 'correct_answer' => 1, 'explanation' => 'mb_strlen считает символы (codepoints), а эмодзи — 1 символ.', 'xp' => 20],
                    ['question' => 'Как заменить все вхождения по регулярному выражению?', 'type' => 'single', 'options' => ['str_replace', 'preg_replace', 'strtr', 'substr_replace'], 'correct_answer' => 1, 'explanation' => 'preg_replace для замены по регулярному выражению.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        // ===================== MODULE 3: МАССИВЫ (3 lessons) =====================
        [
            'title' => '3.1 Типы массивов и базовые операции',
            'slug' => 'php-3-1-massivy',
            'type' => 'text',
            'sort_order' => 11,
            'is_free' => false,
            'content' => <<<'MARKER'
## Массивы — основа структур данных

### Типы массивов

```php
// Indexed (список) — ключи 0, 1, 2...
$fruits = ['Яблоко', 'Банан', 'Вишня'];
echo $fruits[0]; // 'Яблоко'
echo $fruits[2]; // 'Вишня'

// Associative (словарь) — строковые ключи
$person = [
    'name' => 'Иван',
    'age' => 25,
    'skills' => ['PHP', 'JS'],
];
echo $person['name']; // 'Иван'

// Mixed — смешанные ключи (избегайте!)
$mixed = [0 => 'a', 'foo' => 'b', 2 => 'c'];

// Multidimensional (многомерные)
$users = [
    ['id' => 1, 'name' => 'Иван'],
    ['id' => 2, 'name' => 'Мария'],
];
echo $users[1]['name']; // 'Мария'

// Array destructuring (PHP 7.1+)
[$a, $b, $c] = [1, 2, 3];  // $a=1, $b=2, $c=3
['name' => $n, 'age' => $a] = $person; // $n='Иван', $a=25

// Spread operator (PHP 7.4+)
$arr1 = [1, 2, 3];
$arr2 = [0, ...$arr1, 4];  // [0, 1, 2, 3, 4]
```

### Добавление, удаление, изменение

```php
$arr = [1, 2, 3];

// Добавление
$arr[] = 4;              // [1, 2, 3, 4] — в конец
array_push($arr, 5, 6);  // [1, 2, 3, 4, 5, 6]
array_unshift($arr, 0);  // [0, 1, 2, 3, 4, 5, 6] — в начало
$arr[7] = 7;             // по индексу

// Удаление
$last = array_pop($arr);     // 7 — убрать с конца
$first = array_shift($arr);  // 0 — убрать с начала
unset($arr[2]);              // удалить по ключу (индекс НЕ пересчитывается)

// Срез
$slice = array_slice($arr, 1, 2);   // часть массива (с 1, 2 элемента)
array_splice($arr, 1, 1, ['x']);    // замена части
```

### Поиск и проверка

```php
$arr = ['apple', 'banana', 'cherry'];

in_array('banana', $arr);               // true
in_array('BANANA', $arr);               // false (регистрозависимо!)
in_array('BANANA', $arr, true);         // true | strict mode!

array_key_exists(1, $arr);              // true
array_search('cherry', $arr);           // 2 (ключ)

count($arr);                             // 3
isset($arr[5]);                          // false (не существует)
array_key_exists(5, $arr);              // true (если null)

// array_column — извлечь колонку из многомерного
$users = [['id'=>1,'name'=>'A'], ['id'=>2,'name'=>'B']];
array_column($users, 'name');  // ['A', 'B']
array_column($users, 'name', 'id');  // [1=>'A', 2=>'B']
```

### Практическое задание

```php
<?php
function pluck(array $items, string $key): array {
    $result = [];
    foreach ($items as $item) {
        if (array_key_exists($key, $item)) {
            $result[] = $item[$key];
        }
    }
    return $result;
}

$users = [['name'=>'Иван','age'=>25], ['name'=>'Мария','age'=>30]];
print_r(pluck($users, 'name'));  // ['Иван', 'Мария']
?>
```

### Ключевые выводы
- Индексированные и ассоциативные массивы
- `array_push`/`array_pop` для работы с концом
- `array_shift`/`array_unshift` медленнее (переиндексация)
- `array_column` — незаменимая функция
- Spread `...` для объединения массивов
MARKER,
        ],
        [
            'title' => '3.2 Функции высшего порядка для массивов',
            'slug' => 'php-3-2-funkcii-vyshego-poryadka',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'MARKER'
## Функции высшего порядка

### array_map — трансформация

```php
$numbers = [1, 2, 3, 4, 5];

// Удвоить каждое число
$doubled = array_map(fn($n) => $n * 2, $numbers);
// [2, 4, 6, 8, 10]

// С несколькими массивами (zip)
$names = ['Иван', 'Мария', 'Пётр'];
$ages = [25, 30, 28];
$combined = array_map(
    fn(string $n, int $a) => "$n ($a лет)",
    $names, $ages
);
// ['Иван (25 лет)', 'Мария (30 лет)', 'Пётр (28 лет)']

// С ключами (PHP 8+)
$items = ['a' => 10, 'b' => 20];
array_map(fn($key, $val) => "$key: $val", array_keys($items), $items);
```

### array_filter — фильтрация

```php
$numbers = [1, 2, 3, 4, 5, 6];

// Только чётные
$even = array_filter($numbers, fn($n) => $n % 2 === 0);
// [2, 4, 6] (ключи сохраняются!)

// array_values — сбросить ключи
$even = array_values(array_filter($numbers, fn($n) => $n % 2 === 0));

// Фильтрация с ключами (ARRAY_FILTER_USE_BOTH)
$users = ['admin' => 'Иван', 'user' => 'Пётр', 'guest' => 'Анна'];
$admins = array_filter($users, fn($name, $role) => $role === 'admin', ARRAY_FILTER_USE_BOTH);

// Удаление пустых значений
array_filter($items);  // удалит false, null, '', 0, []
```

### array_reduce — свёртка (accumulate)

```php
$numbers = [1, 2, 3, 4, 5];

// Сумма
$sum = array_reduce($numbers, fn($carry, $n) => $carry + $n, 0);
// 15

// Произведение
$product = array_reduce($numbers, fn($carry, $n) => $carry * $n, 1);
// 120

// Группировка
$users = [
    ['name' => 'Иван', 'role' => 'admin'],
    ['name' => 'Пётр', 'role' => 'user'],
    ['name' => 'Мария', 'role' => 'admin'],
];
$grouped = array_reduce($users, function ($result, $user) {
    $result[$user['role']][] = $user['name'];
    return $result;
}, []);
// ['admin' => ['Иван', 'Мария'], 'user' => ['Пётр']]
```

### Практический пример: ETL pipeline

```php
<?php
$rawData = [
    ['name' => '  Иван  ', 'age' => '25', 'salary' => '50000'],
    ['name' => '  Пётр ', 'age' => '30', 'salary' => '75000'],
    ['name' => '', 'age' => 'abc', 'salary' => '0'],
];

$processed = array_values(array_filter(array_map(
    function (array $row): ?array {
        $name = trim($row['name'] ?? '');
        $age = (int)($row['age'] ?? 0);
        $salary = (float)($row['salary'] ?? 0);

        if (empty($name) || $age <= 0) return null;

        return compact('name', 'age', 'salary');
    },
    $rawData
)));
// Отфильтрованы пустые и невалидные строки
print_r($processed);
?>
```

### Ключевые выводы
- `array_map` — трансформация каждого элемента
- `array_filter` — отбор по условию (сохраняет ключи!)
- `array_reduce` — свёртка массива в одно значение
- Комбинируйте их: `array_filter(array_map(...))`
- Стрелочные функции `fn()` делают код читаемее
MARKER,
        ],
        [
            'title' => '3.3 Продвинутые операции и сортировка',
            'slug' => 'php-3-3-prodv-massivy',
            'type' => 'text',
            'sort_order' => 13,
            'is_free' => false,
            'content' => <<<'MARKER'
## Продвинутые операции с массивами

### Сортировка

```php
$numbers = [3, 1, 4, 1, 5, 9, 2, 6];

sort($numbers);     // по возрастанию (перезаписывает!)
rsort($numbers);    // по убыванию

$person = ['name' => 'Иван', 'age' => 25, 'city' => 'Москва'];
asort($person);     // по значениям (ассоциативный)
ksort($person);     // по ключам

// Пользовательская сортировка
$users = [
    ['name' => 'Иван', 'age' => 30],
    ['name' => 'Мария', 'age' => 25],
    ['name' => 'Пётр', 'age' => 35],
];

usort($users, fn($a, $b) => $a['age'] <=> $b['age']);
// по возрастанию возраста

// Множественная сортировка
usort($users, function ($a, $b) {
    return $a['age'] <=> $b['age'] ?: $a['name'] <=> $b['name'];
});

// array_multisort — сортировка нескольких массивов
$names = ['Иван', 'Мария', 'Пётр'];
$ages = [30, 25, 35];
array_multisort($ages, SORT_ASC, $names);
// $ages = [25, 30, 35], $names = ['Мария', 'Иван', 'Пётр']
```

### Объединение и сравнение

```php
$arr1 = ['a', 'b', 'c'];
$arr2 = ['c', 'd', 'e'];

$merged = array_merge($arr1, $arr2);  // ['a','b','c','c','d','e']
$diff = array_diff($arr2, $arr1);      // ['d', 'e'] — чего нет в arr1
$intersect = array_intersect($arr1, $arr2); // ['c'] — общее

$unique = array_unique([1, 1, 2, 2, 3]); // [1, 2, 3]

// Для ассоциативных
$arr1 = ['a' => 1, 'b' => 2];
$arr2 = ['b' => 3, 'c' => 4];
array_merge($arr1, $arr2);    // ['a'=>1, 'b'=>3, 'c'=>4] — перезапись!
$arr1 + $arr2;                 // ['a'=>1, 'b'=>2, 'c'=>4] — сохраняет!
array_diff_assoc($arr1, $arr2); // ['a'=>1] — с проверкой ключей
```

### array_walk и array_chunk

```php
// array_walk — модификация по месту
$users = ['Иван', 'Мария', 'Пётр'];
array_walk($users, function (&$value, $key) {
    $value = strtoupper($value);
});
// ['ИВАН', 'МАРИЯ', 'ПЁТР']

// array_chunk — разбить на части по N элементов
$items = range(1, 10);
$chunks = array_chunk($items, 3);
// [[1,2,3], [4,5,6], [7,8,9], [10]]

// array_flip — меняет ключи и значения местами
$map = ['a' => 1, 'b' => 2];
$flipped = array_flip($map);  // [1 => 'a', 2 => 'b']

// array_count_values — подсчёт
$colors = ['red', 'blue', 'red', 'green', 'blue', 'blue'];
array_count_values($colors);
// ['red' => 2, 'blue' => 3, 'green' => 1]
```

### Практическое задание: группировка

```php
<?php
$tasks = [
    ['title' => 'Fix bug', 'priority' => 'high', 'assignee' => 'Иван'],
    ['title' => 'Add feature', 'priority' => 'medium', 'assignee' => 'Мария'],
    ['title' => 'Refactor', 'priority' => 'high', 'assignee' => 'Иван'],
    ['title' => 'Write tests', 'priority' => 'low', 'assignee' => 'Пётр'],
];

// Группировка по assignee
$byUser = array_reduce($tasks, function ($result, $task) {
    $result[$task['assignee']][] = $task;
    return $result;
}, []);
print_r($byUser);

// Сортировка по приоритету
$priorityOrder = ['high' => 0, 'medium' => 1, 'low' => 2];
usort($tasks, fn($a, $b) => $priorityOrder[$a['priority']] <=> $priorityOrder[$b['priority']]);
?>
```

### Ключевые выводы
- `usort` с `<=>` для кастомной сортировки
- `array_merge` для объединения, `array_diff` для сравнения
- `array_chunk` для пагинации
- `array_count_values` для частотного анализа
- `array_walk` для модификации, `array_map` для трансформации
MARKER,
        ],
        // MODULE 3 QUIZ
        [
            'title' => '📝 Тест: Массивы',
            'slug' => 'quiz-php-3-arrays',
            'type' => 'quiz',
            'sort_order' => 14,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 3: Массивы',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой функцией добавить элемент в конец массива?', 'type' => 'single', 'options' => ['array_unshift', 'array_push', 'array_pop', 'array_shift'], 'correct_answer' => 1, 'explanation' => 'array_push добавляет в конец массива.', 'xp' => 5],
                    ['question' => 'Что делает array_map?', 'type' => 'single', 'options' => ['Фильтрует', 'Трансформирует', 'Сортирует', 'Удаляет'], 'correct_answer' => 1, 'explanation' => 'array_map применяет функцию к каждому элементу.', 'xp' => 10],
                    ['question' => 'Как извлечь колонку из многомерного массива?', 'type' => 'single', 'options' => ['array_column', 'array_values', 'array_keys', 'array_chunk'], 'correct_answer' => 0, 'explanation' => 'array_column извлекает колонку по ключу.', 'xp' => 10],
                    ['question' => 'Как объединить массивы, перезаписывая одинаковые ключи?', 'type' => 'single', 'options' => ['array_merge', '+', 'array_combine', 'array_union'], 'correct_answer' => 0, 'explanation' => 'array_merge перезаписывает строковые ключи.', 'xp' => 10],
                    ['question' => 'Что делает usort?', 'type' => 'single', 'options' => ['Сортирует по значениям', 'Сортирует с кастомной функцией', 'Сортирует по ключам', 'Обратный порядок'], 'correct_answer' => 1, 'explanation' => 'usort принимает callback для сравнения.', 'xp' => 10],
                    ['question' => 'Как разбить массив на части по 3 элемента?', 'type' => 'single', 'options' => ['array_split', 'array_chunk', 'array_slice', 'partitions'], 'correct_answer' => 1, 'explanation' => 'array_chunk разбивает массив на фрагменты.', 'xp' => 10],
                    ['question' => 'Сколько будет array_reduce([1,2,3], fn($c,$i)=>$c+$i, 0)?', 'type' => 'single', 'options' => ['3', '6', '0', '9'], 'correct_answer' => 1, 'explanation' => '1+2+3 = 6', 'xp' => 15],
                    ['question' => 'Что сохраняет array_filter?', 'type' => 'single', 'options' => ['Только значения', 'Только ключи', 'Ключи (нужен array_values)', 'Ничего'], 'correct_answer' => 2, 'explanation' => 'array_filter сохраняет ключи, array_values сбрасывает их.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        // ===================== MODULE 4: ФУНКЦИИ И ГЕНЕРАТОРЫ (4 lessons) =====================
        [
            'title' => '4.1 Функции: объявление, типизация, параметры',
            'slug' => 'php-4-1-funkcii',
            'type' => 'text',
            'sort_order' => 15,
            'is_free' => false,
            'content' => <<<'MARKER'
## Функции — строительные блоки кода

### Объявление и типы

```php
// Строгая типизация (в начале файла)
declare(strict_types=1);

// Базовая функция
function greet(string $name): string {
    return "Привет, $name!";
}

// void — ничего не возвращает
function logInfo(string $msg): void {
    echo "[INFO] $msg\n";
}

// Union types (PHP 8+)
function format(int|float $price): string {
    return number_format($price, 2);
}

// Nullable
function findUser(int|null $id): ?array {
    return $id ? ['id' => $id] : null;
}

// mixed — любой тип (избегайте!)
function debug(mixed $data): void {
    var_dump($data);
}

// never — никогда не возвращает (PHP 8.1+)
function abort(string $msg): never {
    throw new \RuntimeException($msg);
}
```

### Параметры

```php
// По умолчанию
function power(int $base, int $exp = 2): int {
    return $base ** $exp;
}

// Variadic ... — переменное количество
function sum(int ...$numbers): int {
    return array_sum($numbers);
}
sum(1, 2, 3, 4, 5);  // 15

// Named arguments (PHP 8+)
function createUser(string $name, string $email, bool $active = true): array {
    return compact('name', 'email', 'active');
}
// Любой порядок!
createUser(email: 'ivan@mail.com', name: 'Иван', active: false);

// Pass by reference &
function addExclamation(string &$text): void {
    $text .= '!';
}
$str = 'Hello';
addExclamation($str);
echo $str; // 'Hello!'
```

### Type declarations (PHP 8+ improvements)

```php
// static return type (PHP 8+)
class Builder {
    public function setName(string $name): static {
        $this->name = $name;
        return $this;
    }
}

// true/false/null types (PHP 8.2+)
function isValid(): true { return true; }

// Disjunctive Normal Form (PHP 8.2+)
// function foo((A&B)|C $v) {}
```

### Практическое задание

Создайте калькулятор с типизацией:

```php
<?php
declare(strict_types=1);

function calculate(int|float $a, int|float $b, string $op): int|float {
    return match($op) {
        '+' => $a + $b,
        '-' => $a - $b,
        '*' => $a * $b,
        '/' => $b != 0 ? $a / $b : throw new \DivisionByZeroError(),
        '**' => $a ** $b,
        default => throw new \InvalidArgumentException("Unknown op: $op"),
    };
}

echo calculate(10, 3, '+');  // 13
echo calculate(10, 3, '/');  // 3.33
echo calculate(2, 8, '**');  // 256
?>
```

### Ключевые выводы
- Всегда используйте `declare(strict_types=1)`
- Union types `int|float` для гибкости
- Named arguments для читаемости при многих параметрах
- `never` для функций, которые всегда выбрасывают исключение
- Variadic `...$args` для переменного количества
MARKER,
        ],
        [
            'title' => '4.2 Замыкания, стрелочные функции и use',
            'slug' => 'php-4-2-zamykaniya',
            'type' => 'text',
            'sort_order' => 16,
            'is_free' => false,
            'content' => <<<'MARKER'
## Замыкания и стрелочные функции

### Замыкания (Closures)

```php
// Анонимная функция
$greet = function(string $name): string {
    return "Hello, $name!";
};
echo $greet('World'); // Hello, World!

// Замыкание с захватом переменных
$prefix = '[LOG]';
$logger = function(string $msg) use ($prefix): void {
    echo "$prefix $msg\n";
};
$logger('User logged in'); // [LOG] User logged in

// По ссылке &
$counter = 0;
$increment = function() use (&$counter) {
    $counter++;
};
$increment(); $increment();
echo $counter; // 2

// Фабрика замыканий
function createMultiplier(int $factor): Closure {
    return fn(int $x): int => $x * $factor;
}
$double = createMultiplier(2);
echo $double(5); // 10
$triple = createMultiplier(3);
echo $triple(5); // 15
```

### Стрелочные функции fn() (PHP 7.4+)

```php
// Однострочные функции, автоматический захват переменных
$numbers = [1, 2, 3, 4, 5];

$multiplier = 3;
$result = array_map(fn(int $n): int => $n * $multiplier, $numbers);
// [3, 6, 9, 12, 15]

// vs Обычная анонимная функция
$result = array_map(function(int $n) use ($multiplier): int {
    return $n * $multiplier;
}, $numbers);

// fn() не может: многострочник, return void, передавать по ссылке &
```

### Практика: сортировка и фильтрация

```php
<?php
$users = [
    ['name' => 'Иван', 'age' => 25, 'salary' => 50000],
    ['name' => 'Мария', 'age' => 30, 'salary' => 75000],
    ['name' => 'Пётр', 'age' => 28, 'salary' => 60000],
];

// Сортировка по возрасту
usort($users, fn($a, $b) => $a['age'] <=> $b['age']);

// Фильтр: зарплата > 55000
$highEarners = array_filter($users, fn($u) => $u['salary'] > 55000);

// Трансформация: только имена
$names = array_map(fn($u) => $u['name'], $users);

// Композиция: имена высокооплачиваемых
$result = array_map(
    fn($u) => $u['name'],
    array_filter($users, fn($u) => $u['salary'] > 55000)
);
?>
```

### Ключевые выводы
- `use` захватывает переменные из внешней области
- `&` для передачи по ссылке
- `fn()` — короткий синтаксис (PHP 7.4+)
- `fn()` автоматически захватывает переменные по значению
- Замыкания — основа функционального подхода
MARKER,
        ],
        [
            'title' => '4.3 Генераторы (yield) и итераторы',
            'slug' => 'php-4-3-generatory',
            'type' => 'text',
            'sort_order' => 17,
            'is_free' => false,
            'content' => <<<'MARKER'
## Генераторы — ленивые последовательности

### Основы yield

```php
// Генератор — функция, возвращающая значения по одному
function numbers(int $start, int $end): Generator {
    for ($i = $start; $i <= $end; $i++) {
        yield $i;  // не возвращает, а "отдаёт" значение
    }
}

foreach (numbers(1, 5) as $num) {
    echo "$num ";  // 1 2 3 4 5
}

// Генератор НЕ создаёт массив в памяти!
```

### Генератор vs Массив — разница в памяти

```php
// Массив — 1,000,000 элементов в памяти
function createArray(): array {
    $result = [];
    for ($i = 0; $i < 1000000; $i++) {
        $result[] = $i;
    }
    return $result;  // 8 MB в памяти!
}

// Генератор — 1 элемент в памяти
function createGenerator(): Generator {
    for ($i = 0; $i < 1000000; $i++) {
        yield $i;  // 72 байта в памяти!
    }
}
```

### Практические примеры

```php
// Чтение большого файла
function readLines(string $path): Generator {
    $handle = fopen($path, 'r');
    while (!feof($handle)) {
        yield fgets($handle);
    }
    fclose($handle);
}

foreach (readLines('/var/log/nginx/access.log') as $line) {
    // Обработка строки — без загрузки всего файла
}

// Бесконечный генератор
function fibonacci(): Generator {
    $a = 0; $b = 1;
    while (true) {
        yield $a;
        [$a, $b] = [$b, $a + $b];
    }
}

// Берём первые 10
$i = 0;
foreach (fibonacci() as $num) {
    if ($i++ >= 10) break;
    echo "$num ";  // 0 1 1 2 3 5 8 13 21 34
}

// Генератор с ключами
function rangeWithKeys(int $start, int $end): Generator {
    for ($i = $start; $i <= $end; $i++) {
        yield "num_$i" => $i * $i;
    }
}

foreach (rangeWithKeys(1, 3) as $key => $value) {
    echo "$key: $value\n";  // num_1: 1, num_2: 4, num_3: 9
}
```

### Итераторы (Iterator interface)

```php
class ArrayIterator implements Iterator {
    public function __construct(private array $items) {}
    public function current(): mixed { return current($this->items); }
    public function key(): mixed { return key($this->items); }
    public function next(): void { next($this->items); }
    public function rewind(): void { reset($this->items); }
    public function valid(): bool { return current($this->items) !== false; }
}
```

### Практическое задание

```php
<?php
function paginate(array $items, int $perPage = 10): Generator {
    $total = count($items);
    $pages = (int)ceil($total / $perPage);
    
    for ($page = 1; $page <= $pages; $page++) {
        $offset = ($page - 1) * $perPage;
        yield $page => [
            'items' => array_slice($items, $offset, $perPage),
            'page' => $page,
            'total' => $total,
            'per_page' => $perPage,
            'has_next' => $page < $pages,
        ];
    }
}

$items = range(1, 25);
foreach (paginate($items, 10) as $page => $data) {
    echo "Страница $page: " . count($data['items']) . " элементов\n";
}
?>
```

### Ключевые выводы
- `yield` — ленивое выполнение, экономия памяти
- Генераторы идеальны для больших файлов/БД
- Бесконечные последовательности (Фибоначчи) возможны
- `Generator` с ключами через `yield key => value`
- Альтернатива: `Iterator` interface
MARKER,
        ],
        [
            'title' => '4.4 Рекурсия и мемоизация',
            'slug' => 'php-4-4-rekursiya',
            'type' => 'text',
            'sort_order' => 18,
            'is_free' => false,
            'content' => <<<'MARKER'
## Рекурсия и оптимизация

### Классическая рекурсия

```php
// Факториал
function factorial(int $n): int {
    if ($n <= 1) return 1;
    return $n * factorial($n - 1);
}
echo factorial(5); // 120

// Обход дерева
function printTree(array $tree, int $depth = 0): void {
    foreach ($tree as $key => $value) {
        echo str_repeat('  ', $depth) . "- $key\n";
        if (is_array($value)) {
            printTree($value, $depth + 1);
        }
    }
}

$tree = [
    'root' => [
        'child1' => 'leaf',
        'child2' => ['grandchild' => 'leaf'],
    ],
];
printTree($tree);
```

### Мемоизация (кэширование результатов)

```php
// Фибоначчи с мемоизацией
function fibonacciMemo(int $n, array &$cache = []): int {
    if ($n <= 1) return $n;
    if (!isset($cache[$n])) {
        $cache[$n] = fibonacciMemo($n - 1, $cache) + fibonacciMemo($n - 2, $cache);
    }
    return $cache[$n];
}

// Без мемоизации: O(2^n) — 100 лет для n=100
// С мемоизацией: O(n) — 0.001 сек для n=100

// Обёртка для мемоизации
function memoize(callable $fn): Closure {
    $cache = [];
    return function(mixed ...$args) use ($fn, &$cache) {
        $key = serialize($args);
        if (!array_key_exists($key, $cache)) {
            $cache[$key] = $fn(...$args);
        }
        return $cache[$key];
    };
}

$fact = memoize(fn($n) => $n <= 1 ? 1 : $n * $fact($n - 1));
echo $fact(100); // 9.3e157
```

### Depth-first итеративный обход

```php
function factorialIterative(int $n): int {
    $result = 1;
    for ($i = 2; $i <= $n; $i++) {
        $result *= $i;
    }
    return $result;
}
// Итеративно — безопаснее по памяти
```

### Ключевые выводы
- Рекурсия — когда задача делится на подзадачи
- Мемоизация — кэш для ускорения (O(2^n)→O(n))
- В PHP лимит рекурсии ~256 вызовов
- Для глубоких структур используйте итеративный подход
- Маршрутизация, обход файлов, парсинг — типичные задачи для рекурсии
MARKER,
        ],
        // MODULE 4 QUIZ
        [
            'title' => '📝 Тест: Функции и генераторы',
            'slug' => 'quiz-php-4-functions',
            'type' => 'quiz',
            'sort_order' => 19,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 4: Функции',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что делает declare(strict_types=1)?', 'type' => 'single', 'options' => ['Разрешает слабую типизацию', 'Включает строгую проверку типов', 'Оптимизирует код', 'Отключает типы'], 'correct_answer' => 1, 'explanation' => 'strict_types включает строгую типизацию для вызовов функций.', 'xp' => 10],
                    ['question' => 'Как захватить переменную в замыкании?', 'type' => 'single', 'options' => ['global', 'use', 'static', 'import'], 'correct_answer' => 1, 'explanation' => 'use захватывает переменные из внешней области.', 'xp' => 10],
                    ['question' => 'Чем fn($x) => $x*2 отличается от function($x) use($m) {return $x*$m;}?', 'type' => 'single', 'options' => ['Ничем', 'fn() короче и авто-захват', 'fn() быстрее', 'Только синтаксис'], 'correct_answer' => 1, 'explanation' => 'fn() автоматически захватывает переменные, не нужен use.', 'xp' => 15],
                    ['question' => 'Что такое генератор?', 'type' => 'single', 'options' => ['Массив', 'Функция с yield', 'Объект', 'Класс'], 'correct_answer' => 1, 'explanation' => 'Генератор использует yield для ленивой последовательности.', 'xp' => 10],
                    ['question' => 'Какой тип возвращает генератор?', 'type' => 'single', 'options' => ['array', 'Generator', 'Iterator', 'iterable'], 'correct_answer' => 1, 'explanation' => 'Generator — класс, возвращаемый функциями с yield.', 'xp' => 10],
                    ['question' => 'Что такое named arguments?', 'type' => 'single', 'options' => ['Аргументы по умолчанию', 'Передача по имени параметра', 'Обязательные аргументы', 'Variadic'], 'correct_answer' => 1, 'explanation' => 'Named arguments позволяют передавать в любом порядке по имени.', 'xp' => 15],
                    ['question' => 'Что делает мемоизация?', 'type' => 'single', 'options' => ['Ускоряет циклы', 'Кэширует результаты рекурсии', 'Оптимизирует память', 'Удаляет дубликаты'], 'correct_answer' => 1, 'explanation' => 'Мемоизация кэширует результаты вызовов, избегая повторных вычислений.', 'xp' => 15],
                    ['question' => 'Что такое variadic параметр (...$args)?', 'type' => 'single', 'options' => ['Массив всех аргументов', 'Последний аргумент', 'Обязательный аргумент', 'Дефолтный'], 'correct_answer' => 0, 'explanation' => '...$args собирает все переданные аргументы в массив.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        // ===================== MODULE 5: ФАЙЛЫ, ПОТОКИ, ДИРЕКТОРИИ (3 lessons) =====================
        [
            'title' => '5.1 Чтение и запись файлов',
            'slug' => 'php-5-1-fajly',
            'type' => 'text',
            'sort_order' => 20,
            'is_free' => false,
            'content' => <<<'MARKER'
## Чтение и запись файлов

### Простое чтение

```php
// Всё содержимое в строку
$content = file_get_contents('/etc/hosts');

// В массив по строкам
$lines = file('data.csv', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

// С удалённого URL (требует allow_url_fopen)
$json = file_get_contents('https://api.example.com/data.json');
$data = json_decode($json, true, flags: JSON_THROW_ON_ERROR);

// Проверка существования
if (file_exists('config.php')) {
    $config = require 'config.php';
}
```

### Простая запись

```php
// Перезапись
file_put_contents('log.txt', "Новая запись\n");

// Дозапись в конец
file_put_contents('log.txt', "Ещё строка\n", FILE_APPEND | LOCK_EX);

// JSON с форматированием
file_put_contents('data.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// CSV
$handle = fopen('users.csv', 'w');
fputcsv($handle, ['ID', 'Name', 'Email']);
fputcsv($handle, [1, 'Иван', 'ivan@mail.com']);
fclose($handle);
```

### Размер файла и информация

```php
filesize('data.txt');       // размер в байтах
filemtime('data.txt');      // время последней модификации (timestamp)
filectime('data.txt');      // время создания
fileperms('data.txt');      // права доступа (десятичное)

// Человекочитаемый размер
function formatBytes(int $bytes): string {
    $units = ['B', 'KB', 'MB', 'GB'];
    for ($i = 0; $bytes > 1024; $i++) $bytes /= 1024;
    return round($bytes, 2) . ' ' . $units[$i];
}
```

### Ключевые выводы
- `file_get_contents` / `file_put_contents` — простой способ
- `file()` — построчно в массив
- `fputcsv` / `fgetcsv` — для CSV
- JSON: `JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE`
- Всегда проверяйте `file_exists()` перед чтением
MARKER,
        ],
        [
            'title' => '5.2 Файловые потоки (fopen, fgets, fwrite)',
            'slug' => 'php-5-2-potoki',
            'type' => 'text',
            'sort_order' => 21,
            'is_free' => false,
            'content' => <<<'MARKER'
## Файловые потоки

### Режимы открытия

| Режим | Описание | Курсор | Файл |
|-------|----------|--------|------|
| `r` | Чтение | Начало | Должен существовать |
| `r+` | Чтение + запись | Начало | Должен существовать |
| `w` | Запись | Начало | Создаётся или очищается |
| `w+` | Запись + чтение | Начало | Создаётся или очищается |
| `a` | Дозапись | Конец | Создаётся или дописывается |
| `a+` | Дозапись + чтение | Конец | Создаётся или дописывается |

```php
// Чтение большого файла построчно
$handle = fopen('huge_file.csv', 'r');
if ($handle) {
    // Читаем заголовок
    $headers = fgetcsv($handle);
    
    while (($row = fgetcsv($handle)) !== false) {
        // Обработка строки — 1 строка в памяти!
        $data = array_combine($headers, $row);
        processRow($data);
    }
    fclose($handle);
}

// Запись с буферизацией
$handle = fopen('output.txt', 'w');
foreach ($largeData as $item) {
    fwrite($handle, serialize($item) . "\n");
}
fclose($handle);
```

### Специальные потоки

```php
// php://stdin — ввод из консоли
$input = fopen('php://stdin', 'r');
echo fgets($input);

// php://output — вывод в браузер/консоль
fwrite(fopen('php://output', 'w'), 'Hello!');

// php://memory / php://temp — временное хранилище
$tmp = fopen('php://temp', 'r+');
fwrite($tmp, 'Temporary data');
rewind($tmp);
echo stream_get_contents($tmp);  // Temporary data
fclose($tmp);

// php://filter — преобразование на лету
$handle = fopen('php://filter/read=convert.base64-encode/resource=secret.txt', 'r');
echo stream_get_contents($handle);
```

### Ключевые выводы
- `fopen`/`fclose` для ручного управления
- Для больших файлов всегда построчно `fgets`/`fgetcsv`
- `php://memory` — временное хранение в памяти
- `php://filter` — преобразование на лету (base64, zlib)
- Всегда проверяйте `$handle !== false`
MARKER,
        ],
        [
            'title' => '5.3 Работа с директориями и загрузка файлов',
            'slug' => 'php-5-3-directories',
            'type' => 'text',
            'sort_order' => 22,
            'is_free' => false,
            'content' => <<<'MARKER'
## Работа с директориями и загрузка файлов

### Манипуляции с директориями

```php
$path = '/var/www/project';

// Создание
mkdir($path . '/uploads', 0755, true);  // recursive=true

// Удаление (только пустая!)
rmdir($path . '/empty_dir');

// Удаление рекурсивно
function rrmdir(string $dir): void {
    $items = array_diff(scandir($dir), ['.', '..']);
    foreach ($items as $item) {
        $path = $dir . '/' . $item;
        is_dir($path) ? rrmdir($path) : unlink($path);
    }
    rmdir($dir);
}

// Получение списка
$files = scandir($path);        // все включая . и ..
$files = array_diff(scandir($path), ['.', '..']);

// Только .php файлы
$phpFiles = glob($path . '/*.php');

// Glob patterns
// *.php — все PHP файлы
// {*.php,*.html} — PHP и HTML (GLOB_BRACE)
// **/*.php — рекурсивно (GLOB_ONLYDIR)
```

### Загрузка файлов через HTTP

```php
// HTML форма: <input type="file" name="avatar">

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = $_FILES['avatar'] ?? null;
    
    if ($file && $file['error'] === UPLOAD_ERR_OK) {
        // Проверка типа
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        $mime = mime_content_type($file['tmp_name']);
        
        if (!in_array($mime, $allowed)) {
            throw new \RuntimeException('Недопустимый тип файла');
        }
        
        // Проверка размера (2MB)
        if ($file['size'] > 2 * 1024 * 1024) {
            throw new \RuntimeException('Файл слишком большой');
        }
        
        // Безопасное имя
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newName = bin2hex(random_bytes(16)) . '.' . $ext;
        
        // Перемещение
        move_uploaded_file($file['tmp_name'], "uploads/$newName");
    }
}
```

### Практическое задание

```php
<?php
function scanDirectory(string $path): array {
    $result = ['files' => 0, 'dirs' => 0, 'total_size' => 0];
    
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS)
    );
    
    foreach ($items as $item) {
        if ($item->isDir()) {
            $result['dirs']++;
        } else {
            $result['files']++;
            $result['total_size'] += $item->getSize();
        }
    }
    
    return $result;
}

print_r(scanDirectory('/var/www'));
?>
```

### Ключевые выводы
- `scandir`, `glob`, `RecursiveDirectoryIterator` для обхода
- При загрузке: проверяйте тип, размер, используйте безопасное имя
- `bin2hex(random_bytes(16))` для уникальных имён
- `mime_content_type` — проверка MIME-типа (не полагайтесь на расширение!)
- `RecursiveIteratorIterator` для глубокого обхода
MARKER,
        ],
        // MODULE 5 QUIZ
        [
            'title' => '📝 Тест: Файлы и директории',
            'slug' => 'quiz-php-5-files',
            'type' => 'quiz',
            'sort_order' => 23,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 5: Файлы',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какая функция читает весь файл в строку?', 'type' => 'single', 'options' => ['file()', 'file_get_contents()', 'fgets()', 'readfile()'], 'correct_answer' => 1, 'explanation' => 'file_get_contents читает весь файл в строку.', 'xp' => 5],
                    ['question' => 'Как дописать в конец файла?', 'type' => 'single', 'options' => ['FILE_APPEND', 'FILE_WRITE', 'FILE_END', 'LOCK_EX'], 'correct_answer' => 0, 'explanation' => 'FILE_APPEND флаг для file_put_contents.', 'xp' => 10],
                    ['question' => 'Что делает mkdir с true?', 'type' => 'single', 'options' => ['Перезаписывает', 'Создаёт рекурсивно', 'Удаляет', 'Перемещает'], 'correct_answer' => 1, 'explanation' => 'recursive=true создаёт вложенные директории.', 'xp' => 10],
                    ['question' => 'Как безопасно сохранить загруженный файл?', 'type' => 'single', 'options' => ['copy()', 'move_uploaded_file()', 'file_put_contents()', 'rename()'], 'correct_answer' => 1, 'explanation' => 'move_uploaded_file — безопасная функция для загрузок.', 'xp' => 15],
                    ['question' => 'Какая функция находит файлы по шаблону?', 'type' => 'single', 'options' => ['find()', 'glob()', 'search()', 'match()'], 'correct_answer' => 1, 'explanation' => 'glob ищет файлы по шаблону Unix.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        // ===================== MODULE 6: HTTP, ФОРМЫ, СЕССИИ (4 lessons) =====================
        [
            'title' => '6.1 Суперглобальные массивы $_GET, $_POST, $_SERVER',
            'slug' => 'php-6-1-superglobals',
            'type' => 'text',
            'sort_order' => 24,
            'is_free' => false,
            'content' => <<<'MARKER'
## Суперглобальные массивы на практике

### $_GET — параметры URL

```php
// URL: /search?q=php&page=2&sort=desc
$query = $_GET['q'] ?? '';          // 'php'
$page = (int)($_GET['page'] ?? 1); // 2
$sort = $_GET['sort'] ?? 'asc';    // 'desc'

// $_GET — это полный URL: index.php?key=value&key2=value2
// Всегда используйте ?? для значения по умолчанию!
```

### $_POST — данные формы

```php
// HTML: <form method="POST" action="/login">
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);  // checkbox

// Простая валидация
$errors = [];
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Невалидный email';
}
if (strlen($password) < 8) {
    $errors[] = 'Пароль минимум 8 символов';
}

if (empty($errors)) {
    // логика входа
}
```

### $_SERVER — информация о запросе

```php
// Безопасное получение URL
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$uri = $_SERVER['REQUEST_URI'] ?? '/';
$fullUrl = "$protocol://$host$uri";

// IP пользователя (с учётом прокси)
$ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

// HTTP-метод
$method = $_SERVER['REQUEST_METHOD'];  // GET, POST, PUT, DELETE, PATCH

// Простой роутер
$path = parse_url($uri, PHP_URL_PATH);
return match(true) {
    $path === '/' && $method === 'GET' => $homeHandler(),
    $path === '/api/users' && $method === 'GET' => $listUsers(),
    $path === '/api/users' && $method === 'POST' => $createUser(),
    preg_match('#^/api/users/(\d+)$#', $path, $m) && $method === 'GET' => $getUser((int)$m[1]),
    default => [404, ['error' => 'Not Found']],
};
```

### Практическое задание: echo-сервер

```php
<?php
header('Content-Type: application/json');

$response = [
    'method' => $_SERVER['REQUEST_METHOD'],
    'uri' => $_SERVER['REQUEST_URI'],
    'query' => $_GET,
    'body' => $_POST,
    'headers' => getallheaders(),
    'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
    'agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
];

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
```

### Ключевые выводы
- `$_GET` для параметров URL, `$_POST` для формы
- Всегда используйте `??` для значений по умолчанию
- `$_SERVER['REQUEST_METHOD']` для определения метода
- `parse_url($uri, PHP_URL_PATH)` для безопасного извлечения пути
- `filter_var()` для валидации
MARKER,
        ],
        [
            'title' => '6.2 Обработка и валидация форм',
            'slug' => 'php-6-2-forms',
            'type' => 'text',
            'sort_order' => 25,
            'is_free' => false,
            'content' => <<<'MARKER'
## Обработка и валидация форм

### Полный пример обработки формы регистрации

```php
<?php
$errors = [];
$data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получение данных
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $age = (int)($_POST['age'] ?? 0);
    $agree = isset($_POST['agree']);

    // Валидация
    if (strlen($name) < 2) {
        $errors['name'] = 'Имя минимум 2 символа';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Невалидный email';
    }

    if (strlen($password) < 8) {
        $errors['password'] = 'Пароль минимум 8 символов';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors['password'] = 'Пароль должен содержать заглавную букву';
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errors['password'] = 'Пароль должен содержать цифру';
    }

    if ($age < 18 || $age > 120) {
        $errors['age'] = 'Возраст от 18 до 120';
    }

    if (!$agree) {
        $errors['agree'] = 'Примите соглашение';
    }

    // Если ошибок нет — сохраняем
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        // saveToDatabase($name, $email, $hash, $age);
        
        $_SESSION['success'] = 'Регистрация успешна!';
        header('Location: /login');
        exit;
    }
}
?>
```

### CSRF-защита форм

```php
<?php
session_start();

// Генерация токена
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
?>

<form method="POST">
    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
    <!-- поля формы -->
</form>

<?php
// Проверка
if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    die('CSRF атака!');
}
?>
```

### Ключевые выводы
- Всегда валидируйте: длину, формат, диапазон
- `trim()` для строк, `(int)` для чисел
- `password_hash()` для паролей
- CSRF-токен в каждой форме
- После успеха: `header('Location: ...')` + `exit`
MARKER,
        ],
        [
            'title' => '6.3 Сессии и Cookies',
            'slug' => 'php-6-3-sessions',
            'type' => 'text',
            'sort_order' => 26,
            'is_free' => false,
            'content' => <<<'MARKER'
## Сессии и Cookies

### Сессии

```php
// В самом начале скрипта
session_start();

// Сохранение данных
$_SESSION['user_id'] = 42;
$_SESSION['role'] = 'admin';
$_SESSION['last_activity'] = time();

// Чтение
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    echo "Пользователь #$userId в системе";
}

// Удаление
unset($_SESSION['user_id']);       // одну переменную
session_unset();                     // все переменные
session_destroy();                   // всю сессию на сервере

// Безопасность сессии
// 1. Регенерация ID при логине
session_regenerate_id(true);

// 2. Только httpOnly cookies
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);  // только HTTPS
ini_set('session.cookie_samesite', 'Strict');

// 3. Лимит времени
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
    session_destroy();
    header('Location: /login?expired=1');
    exit;
}
$_SESSION['last_activity'] = time();
```

### Cookies

```php
// Установка cookie (на 30 дней)
$expires = time() + 60 * 60 * 24 * 30;
setcookie('theme', 'dark', $expires, '/', '', true, true);

// Массив в cookie
setcookie('preferences[font_size]', '16', $expires);
setcookie('preferences[language]', 'ru', $expires);
// $_COOKIE['preferences'] = ['font_size' => '16', 'language' => 'ru']

// Чтение
$theme = $_COOKIE['theme'] ?? 'light';

// Удаление
setcookie('theme', '', time() - 3600);  // в прошлом

// Разница: Cookies vs Сессии
// Cookies: на клиенте, до 4KB, можно отключить
// Сессии: на сервере, безлимит, безопаснее
```

### Практическое задание: "Запомнить меня"

```php
<?php
function rememberMe(int $userId): void {
    $token = bin2hex(random_bytes(32));
    $hash = hash('sha256', $token);
    
    // saveTokenToDatabase($userId, $hash, time() + 30*24*3600);
    
    setcookie('remember_token', "$userId:$token", time() + 30*24*3600, '/', '', true, true);
}

function checkRememberMe(): ?int {
    $cookie = $_COOKIE['remember_token'] ?? '';
    if (empty($cookie) || !str_contains($cookie, ':')) return null;
    
    [$userId, $token] = explode(':', $cookie, 2);
    $hash = hash('sha256', $token);
    
    // return verifyTokenFromDatabase($userId, $hash) ? (int)$userId : null;
    return null;
}
?>
```

### Ключевые выводы
- Сессии на сервере, cookies на клиенте
- `session_regenerate_id()` при логине
- `httponly`, `secure`, `samesite` для безопасности
- Никогда не храните пароли в cookies
- Для "запомнить меня" используйте токены с хешем
MARKER,
        ],
        [
            'title' => '6.4 Построение простого REST API',
            'slug' => 'php-6-4-rest-api',
            'type' => 'text',
            'sort_order' => 27,
            'is_free' => false,
            'content' => <<<'MARKER'
## REST API на чистом PHP

### Структура API

```php
<?php
// api.php — точка входа
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// CORS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$pathParts = explode('/', trim($path, '/'));

// Простой роутер
$resource = $pathParts[0] ?? '';
$id = isset($pathParts[1]) ? (int)$pathParts[1] : null;

function jsonResponse(mixed $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

function jsonError(string $message, int $code = 400): void {
    jsonResponse(['error' => $message], $code);
}

// Routing
return match($resource) {
    'users' => handleUsers($method, $id),
    'posts' => handlePosts($method, $id),
    default => jsonError('Not Found', 404),
};

function handleUsers(string $method, ?int $id): void {
    switch($method) {
        case 'GET':
            $id ? jsonResponse(findUser($id)) : jsonResponse(listUsers());
            break;
        case 'POST':
            $input = json_decode(file_get_contents('php://input'), true);
            jsonResponse(createUser($input), 201);
            break;
        case 'PUT':
            $input = json_decode(file_get_contents('php://input'), true);
            jsonResponse(updateUser($id, $input));
            break;
        case 'DELETE':
            deleteUser($id);
            jsonResponse(['message' => 'Deleted'], 204);
            break;
        default:
            jsonError('Method Not Allowed', 405);
    }
}
?>
```

### HTTP Status Codes для API

| Код | Назначение |
|-----|------------|
| 200 | OK |
| 201 | Created |
| 204 | No Content (DELETE) |
| 400 | Bad Request |
| 401 | Unauthorized |
| 403 | Forbidden |
| 404 | Not Found |
| 405 | Method Not Allowed |
| 422 | Validation Error |
| 429 | Too Many Requests |
| 500 | Internal Server Error |

### Ключевые выводы
- Используйте `json_encode`/`json_decode` для JSON API
- CORS заголовки для кросс-доменных запросов
- Всегда возвращайте правильные HTTP коды
- `php://input` для чтения тела запроса (POST, PUT)
- RESTful: GET (чтение), POST (создание), PUT (обновление), DELETE (удаление)
MARKER,
        ],
        // MODULE 6 QUIZ
        [
            'title' => '📝 Тест: HTTP, формы, REST API',
            'slug' => 'quiz-php-6-http',
            'type' => 'quiz',
            'sort_order' => 28,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 6: HTTP и формы',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой суперглобал содержит данные POST?', 'type' => 'single', 'options' => ['$_GET', '$_POST', '$_SERVER', '$_REQUEST'], 'correct_answer' => 1, 'explanation' => '$_POST содержит данные POST-запроса.', 'xp' => 5],
                    ['question' => 'Как безопасно получить значение из $_GET?', 'type' => 'single', 'options' => ['$_GET["key"]', '$_GET["key"] ?? "default"', 'filter_input(INPUT_GET, "key")', 'empty($_GET["key"])'], 'correct_answer' => 1, 'explanation' => 'Используйте ?? для значения по умолчанию.', 'xp' => 10],
                    ['question' => 'Что делает session_regenerate_id()?', 'type' => 'single', 'options' => ['Удаляет сессию', 'Обновляет ID сессии', 'Создаёт cookie', 'Проверяет сессию'], 'correct_answer' => 1, 'explanation' => 'Регенерация ID предотвращает фиксацию сессии.', 'xp' => 15],
                    ['question' => 'Какой HTTP статус для успешного создания ресурса?', 'type' => 'single', 'options' => ['200', '201', '204', '301'], 'correct_answer' => 1, 'explanation' => '201 Created — стандарт для создания ресурса.', 'xp' => 10],
                    ['question' => 'Как прочитать JSON тело запроса?', 'type' => 'single', 'options' => ['$_POST', '$_GET', 'file_get_contents("php://input")', '$HTTP_RAW_POST_DATA'], 'correct_answer' => 2, 'explanation' => 'php://input читает сырое тело запроса.', 'xp' => 15],
                    ['question' => 'Что такое CSRF?', 'type' => 'single', 'options' => ['Cross-Site Scripting', 'Cross-Site Request Forgery', 'SQL-инъекция', 'Тип хеша'], 'correct_answer' => 1, 'explanation' => 'CSRF — атака через подделку межсайтовых запросов.', 'xp' => 15],
                ],
            ]),
        ],
        // ===================== MODULE 7: ООП — ОСНОВЫ (4 lessons) =====================
        [
            'title' => '7.1 Классы, свойства, методы',
            'slug' => 'php-7-1-oop-basics',
            'type' => 'text',
            'sort_order' => 29,
            'is_free' => false,
            'content' => <<<'MARKER'
## Классы: первый шаг в ООП

### Создание класса

```php
<?php
declare(strict_types=1);

class User {
    // Типизированные свойства (PHP 7.4+)
    public string $name;
    public string $email;
    private int $age;
    protected bool $active = true;

    // Конструктор с promotion (PHP 8+)
    public function __construct(string $name, string $email, int $age) {
        $this->name = $name;
        $this->email = $email;
        $this->age = $age;
    }

    public function getInfo(): string {
        return "$this->name ($this->email), возраст: $this->age";
    }
}

$user = new User('Иван', 'ivan@mail.com', 25);
echo $user->getInfo();
```

### Constructor Property Promotion (PHP 8+)

```php
// Старый способ
class OldWay {
    public string $name;
    public function __construct(string $name) {
        $this->name = $name;
    }
}

// PHP 8+ — в 3 раза короче!
class NewWay {
    public function __construct(
        public string $name,
        private int $age,
        protected string $email = ''
    ) {}
}
```

### Readonly свойства (PHP 8.1+)

```php
class Configuration {
    public function __construct(
        public readonly string $apiKey,
        public readonly string $host,
    ) {}
}

$config = new Configuration('sk-123', 'api.example.com');
echo $config->apiKey;
// $config->apiKey = 'new'; // Fatal Error!
```

### Ключевые выводы
- Constructor Property Promotion (PHP 8+) — используйте всегда
- `readonly` для неизменяемых свойств
- Типизация свойств (PHP 7.4+)
- `private`, `protected`, `public` для инкапсуляции
MARKER,
        ],
        [
            'title' => '7.2 Конструкторы и модификаторы доступа',
            'slug' => 'php-7-2-constructors',
            'type' => 'text',
            'sort_order' => 30,
            'is_free' => false,
            'content' => <<<'MARKER'
## Конструкторы и модификаторы доступа

### Разные конструкторы

```php
class Product {
    public function __construct(
        private string $name,
        private float $price,
        private int $quantity = 0
    ) {}

    // Named constructors (static factory)
    public static function fromArray(array $data): self {
        return new self(
            name: $data['name'],
            price: (float)($data['price'] ?? 0),
            quantity: (int)($data['quantity'] ?? 0),
        );
    }

    public static function fromCsv(string $line): self {
        [$name, $price, $qty] = str_getcsv($line);
        return new self($name, (float)$price, (int)$qty);
    }
}

$p1 = new Product('Laptop', 999.99, 5);
$p2 = Product::fromArray(['name' => 'Phone', 'price' => '499.99']);
$p3 = Product::fromCsv('Mouse,29.99,100');
```

### Геттеры и сеттеры

```php
class Temperature {
    public function __construct(private float $celsius) {}

    // Getter — вычисляемое свойство
    public function getFahrenheit(): float {
        return $this->celsius * 9/5 + 32;
    }

    // Setter с валидацией
    public function setCelsius(float $temp): void {
        if ($temp < -273.15) {
            throw new \InvalidArgumentException('Абсолютный ноль недостижим');
        }
        $this->celsius = $temp;
    }

    // Без setter — readonly для внешнего мира
    public function getCelsius(): float {
        return $this->celsius;
    }
}
```

### Ключевые выводы
- Статические фабрики (`fromArray`, `fromJson`) удобнее конструкторов
- Геттеры для вычисляемых значений
- Сеттеры с валидацией данных
- Не пишите геттеры/сеттеры для всего — только если нужна логика
MARKER,
        ],
        [
            'title' => '7.3 Статика, константы класса, трейты',
            'slug' => 'php-7-3-static',
            'type' => 'text',
            'sort_order' => 31,
            'is_free' => false,
            'content' => <<<'MARKER'
## Статика, константы, трейты

### Статические члены

```php
class Database {
    private static ?self $instance = null;
    private static int $connectionCount = 0;

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public static function getCount(): int {
        return self::$connectionCount;
    }

    public function connect(): void {
        self::$connectionCount++;
    }
}

$db = Database::getInstance();
$db->connect();
echo Database::getCount(); // 1
```

### Константы классов

```php
class UserRole {
    public const ADMIN = 'admin';
    public const USER = 'user';
    public const MODERATOR = 'moderator';
    public const GUEST = 'guest';
    
    public const ALL = [self::ADMIN, self::USER, self::MODERATOR];
}

// Использование
$role = UserRole::ADMIN;

// PHP 8.1+ — можно константы в трейтах
```

### Трейты — переиспользование кода

```php
trait HasTimestamps {
    public readonly DateTimeImmutable $createdAt;
    public ?DateTimeImmutable $updatedAt = null;

    public function initializeTimestamps(): void {
        $this->createdAt = new DateTimeImmutable();
        $this->updatedAt = null;
    }

    public function touch(): void {
        $this->updatedAt = new DateTimeImmutable();
    }
}

trait SoftDeletes {
    public ?DateTimeImmutable $deletedAt = null;

    public function delete(): void {
        $this->deletedAt = new DateTimeImmutable();
    }

    public function restore(): void {
        $this->deletedAt = null;
    }

    public function trashed(): bool {
        return $this->deletedAt !== null;
    }
}

class Post {
    use HasTimestamps, SoftDeletes;

    public function __construct(
        public string $title,
        public string $content
    ) {
        $this->initializeTimestamps();
    }
}
```

### Ключевые выводы
- `self::` для статических членов, `static::` для позднего связывания
- Константы классов — альтернатива enum (до PHP 8.1)
- Трейты — композиция поведения (избегайте конфликтов через `insteadof`)
- Не злоупотребляйте статикой — это глобальное состояние
MARKER,
        ],
        [
            'title' => '7.4 Магические методы (__toString, __call, __invoke)',
            'slug' => 'php-7-4-magic',
            'type' => 'text',
            'sort_order' => 32,
            'is_free' => false,
            'content' => <<<'MARKER'
## Магические методы

### __toString — строковое представление

```php
class Money {
    public function __construct(
        private float $amount,
        private string $currency = 'RUB'
    ) {}

    public function __toString(): string {
        return number_format($this->amount, 2) . ' ' . $this->currency;
    }
}

echo new Money(99.99); // 99.99 RUB
```

### __call / __callStatic — динамические методы

```php
class QueryBuilder {
    private array $conditions = [];

    public function __call(string $name, array $args): self {
        if (str_starts_with($name, 'where')) {
            $field = strtolower(substr($name, 5));
            $this->conditions[] = [$field, '=', $args[0]];
            return $this;
        }
        throw new \BadMethodCallException("Метод $name не найден");
    }

    public function getSQL(): string {
        if (empty($this->conditions)) return '';
        $clauses = array_map(fn($c) => "{$c[0]} {$c[1]} ?", $this->conditions);
        return 'WHERE ' . implode(' AND ', $clauses);
    }
}

$qb = new QueryBuilder();
echo $qb->whereName('Иван')->whereAge(25)->getSQL();
// WHERE name = ? AND age = ?
```

### __invoke — вызываемый объект

```php
class SortByField {
    public function __construct(private string $field) {}

    public function __invoke(array $a, array $b): int {
        return ($a[$this->field] ?? 0) <=> ($b[$this->field] ?? 0);
    }
}

$users = [
    ['name' => 'Иван', 'age' => 30],
    ['name' => 'Мария', 'age' => 25],
];

usort($users, new SortByField('age'));
// Мария (25) перед Иваном (30)
```

### Другие магические методы

| Метод | Назначение |
|-------|------------|
| `__get` / `__set` | Доступ к недоступным свойствам |
| `__isset` / `__unset` | Проверка и удаление |
| `__sleep` / `__wakeup` | Сериализация |
| `__serialize` / `__unserialize` | Сериализация (PHP 7.4+) |
| `__debugInfo` | var_dump вывод |
| `__clone` | Клонирование |

### Ключевые выводы
- `__toString` для логирования/отладки
- `__call` для fluent интерфейсов
- `__invoke` для callable объектов
- Магические методы медленнее обычных — не злоупотребляйте
- `__get` / `__set` — обычно признак плохого дизайна
MARKER,
        ],
        // MODULE 7 QUIZ
        [
            'title' => '📝 Тест: ООП — Основы',
            'slug' => 'quiz-php-7-oop-basics',
            'type' => 'quiz',
            'sort_order' => 33,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 7: ООП Основы',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое Constructor Property Promotion?', 'type' => 'single', 'options' => ['Свойства в конструкторе PHP 8', 'Промоушен методов', 'Статический метод', 'Трейт'], 'correct_answer' => 0, 'explanation' => 'PHP 8 позволяет объявлять свойства прямо в параметрах конструктора.', 'xp' => 15],
                    ['question' => 'Какой модификатор делает свойство доступным только внутри класса?', 'type' => 'single', 'options' => ['public', 'protected', 'private', 'static'], 'correct_answer' => 2, 'explanation' => 'private — только внутри класса.', 'xp' => 5],
                    ['question' => 'Для чего трейты?', 'type' => 'single', 'options' => ['Для наследования', 'Для переиспользования кода', 'Для интерфейсов', 'Для enum'], 'correct_answer' => 1, 'explanation' => 'Трейты — механизм переиспользования кода.', 'xp' => 10],
                    ['question' => 'Что возвращает __toString?', 'type' => 'single', 'options' => ['void', 'string', 'array', 'mixed'], 'correct_answer' => 1, 'explanation' => '__toString всегда возвращает строку.', 'xp' => 10],
                    ['question' => 'Что делает readonly свойство?', 'type' => 'single', 'options' => ['Только чтение', 'Неизменяемое после инициализации', 'Ничего', 'Статическое'], 'correct_answer' => 1, 'explanation' => 'readonly можно установить только один раз.', 'xp' => 15],
                    ['question' => 'Как обратиться к статическому методу?', 'type' => 'single', 'options' => ['$this::method()', 'self::method()', '->method()', 'Class::method()'], 'correct_answer' => 3, 'explanation' => 'Через :: или self:: из класса.', 'xp' => 10],
                    ['question' => 'Что делает __invoke?', 'type' => 'single', 'options' => ['Вызывает метод', 'Делает объект вызываемым', 'Создаёт объект', 'Удаляет объект'], 'correct_answer' => 1, 'explanation' => 'Объект с __invoke можно вызвать как функцию.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        // ===================== MODULE 8: ООП — ПРОДВИНУТЫЙ (5 lessons) =====================
        [
            'title' => '8.1 Наследование и полиморфизм',
            'slug' => 'php-8-1-inheritance',
            'type' => 'text',
            'sort_order' => 34,
            'is_free' => false,
            'content' => <<<'MARKER'
## Наследование и полиморфизм

### extends — наследование

```php
class Animal {
    public function __construct(public string $name) {}
    public function speak(): string { return '...'; }
}

class Dog extends Animal {
    public function speak(): string { return 'Гав!'; }
}

class Cat extends Animal {
    public function speak(): string { return 'Мяу!'; }
}

// Полиморфизм — единый интерфейс, разное поведение
$animals = [new Dog('Шарик'), new Cat('Мурка')];
foreach ($animals as $a) echo $a->speak(); // Гав! Мяу!
```

### parent:: — вызов родителя

```php
class Logger {
    public function log(string $msg): void {
        echo "[LOG] $msg\n";
    }
}

class HtmlLogger extends Logger {
    public function log(string $msg): void {
        echo '<div class="log">';
        parent::log($msg);  // вызов родительского метода
        echo '</div>';
    }
}
```

### final — запрет на переопределение

```php
class BaseClass {
    final public function cannotOverride(): void {}
}

final class ImmutableClass {}  // нельзя наследовать
// class Child extends ImmutableClass {} // Fatal Error
```

### Ключевые выводы
- Наследование: `extends` (только один класс)
- Полиморфизм: разные классы через единый интерфейс
- `parent::` для вызова родительских методов
- `final` на методах и классах — осознанное решение
MARKER,
        ],
        [
            'title' => '8.2 Интерфейсы и абстрактные классы',
            'slug' => 'php-8-2-interfaces',
            'type' => 'text',
            'sort_order' => 35,
            'is_free' => false,
            'content' => <<<'MARKER'
## Интерфейсы и абстрактные классы

### Интерфейсы — контракты

```php
// Контракт: что должен уметь класс
interface Loggable {
    public function log(): string;
}

interface Exportable {
    public function toArray(): array;
    public static function fromArray(array $data): self;
}

// Множественная реализация
class User implements Loggable, Exportable {
    public function __construct(
        public string $name,
        public string $email
    ) {}

    public function log(): string {
        return "User: {$this->name} ({$this->email})";
    }

    public function toArray(): array {
        return ['name' => $this->name, 'email' => $this->email];
    }

    public static function fromArray(array $data): self {
        return new self($data['name'], $data['email']);
    }
}
```

### Абстрактные классы — частичная реализация

```php
abstract class Shape {
    abstract public function area(): float;

    public function describe(): string {
        return get_class($this) . " с площадью " . $this->area();
    }
}

class Circle extends Shape {
    public function __construct(private float $radius) {}
    public function area(): float {
        return pi() * $this->radius ** 2;
    }
}

class Rectangle extends Shape {
    public function __construct(
        private float $width,
        private float $height
    ) {}
    public function area(): float {
        return $this->width * $this->height;
    }
}

function printArea(Shape $shape): void {
    echo $shape->describe();  // Полиморфизм!
}
```

### Интерфейс vs Абстрактный класс

| Критерий | Интерфейс | Абстрактный класс |
|----------|-----------|-------------------|
| Методы | Только сигнатуры | Сигнатуры + реализация |
| Свойства | Нет | Есть |
| Конструктор | Нет | Есть |
| Наследование | Множественное | Одиночное |

### Ключевые выводы
- Интерфейсы для контрактов (что должно быть)
- Абстрактные классы для shared logic + контракты
- Класс может implements много интерфейсов
- `instanceof` для проверки типа
MARKER,
        ],
        [
            'title' => '8.3 Enum, readonly, PHP 8 фичи',
            'slug' => 'php-8-3-enum-php8',
            'type' => 'text',
            'sort_order' => 36,
            'is_free' => false,
            'content' => <<<'MARKER'
## Enum, readonly, PHP 8 фичи

### Enum (PHP 8.1+)

```php
enum Status: string {
    case Draft = 'draft';
    case Published = 'published';
    case Archived = 'archived';
}

// Использование
$status = Status::Published;
echo $status->value;  // 'published'
echo $status->name;   // 'Published'

// Match с enum
function getLabel(Status $s): string {
    return match($s) {
        Status::Draft => 'Черновик',
        Status::Published => 'Опубликован',
        Status::Archived => 'В архиве',
    };
}

// Все значения
Status::cases(); // [Draft, Published, Archived]
Status::from('draft'); // Status::Draft
Status::tryFrom('xxx'); // null

// Enum с методами
enum Color: string {
    case Red = '#ff0000';
    case Green = '#00ff00';
    case Blue = '#0000ff';

    public function luminance(): float {
        $r = hexdec(substr($this->value, 1, 2));
        $g = hexdec(substr($this->value, 3, 2));
        $b = hexdec(substr($this->value, 5, 2));
        return 0.299 * $r + 0.587 * $g + 0.114 * $b;
    }
}
```

### Readonly классы (PHP 8.2+)

```php
readonly class Point {
    public function __construct(
        public float $x,
        public float $y,
    ) {}
}
// Все свойства readonly автоматически
```

### Другие PHP 8+ фичи

```php
// Nullsafe operator (PHP 8.0+)
$country = $user?->address?->country;

// Match expression (PHP 8.0+)
$result = match($code) { 200 => 'OK', 404 => 'Not Found' };

// Named arguments (PHP 8.0+)
htmlspecialchars($str, flags: ENT_QUOTES | ENT_HTML5, double_encode: false);

// Fibers (PHP 8.1+)
$fiber = new Fiber(function(): void {
    $value = Fiber::suspend('pause');
    echo "Resumed with: $value\n";
});
```

### Ключевые выводы
- Enum — безопасная альтернатива константам
- `readonly` классы для DTO/VO (PHP 8.2+)
- Nullsafe `?->` упрощает цепочки вызовов
- Fibers для кооперативной многозадачности
- PHP 8+ фичи: match, named arguments, constructor promotion
MARKER,
        ],
        [
            'title' => '8.4 Паттерны проектирования: Singleton, Factory, Repository',
            'slug' => 'php-8-4-patterns',
            'type' => 'text',
            'sort_order' => 37,
            'is_free' => false,
            'content' => <<<'MARKER'
## Паттерны проектирования

### Singleton — гарантия единственного экземпляра

```php
class Database {
    private static ?self $instance = null;
    private PDO $pdo;

    private function __construct() {
        $this->pdo = new PDO(
            'mysql:host=localhost;dbname=app', 'root', '',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }

    public static function getInstance(): self {
        return self::$instance ??= new self();
    }

    public function getConnection(): PDO {
        return $this->pdo;
    }

    // Запрещаем клонирование и unserialize
    private function __clone() {}
    public function __wakeup(): void { throw new \Exception('Cannot unserialize'); }
}
```

### Factory — создание объектов

```php
interface PaymentGateway {
    public function charge(float $amount): array;
}

class StripeGateway implements PaymentGateway {
    public function charge(float $amount): array {
        return ['provider' => 'stripe', 'amount' => $amount];
    }
}

class PayPalGateway implements PaymentGateway {
    public function charge(float $amount): array {
        return ['provider' => 'paypal', 'amount' => $amount];
    }
}

class PaymentFactory {
    public static function create(string $type): PaymentGateway {
        return match($type) {
            'stripe' => new StripeGateway(),
            'paypal' => new PayPalGateway(),
            default => throw new \InvalidArgumentException("Unknown: $type"),
        };
    }
}

$gateway = PaymentFactory::create('stripe');
$result = $gateway->charge(99.99);
```

### Repository — абстракция данных

```php
interface UserRepository {
    public function find(int $id): ?array;
    public function findByEmail(string $email): ?array;
    public function save(array $data): int;
    public function delete(int $id): void;
}

class MySQLUserRepository implements UserRepository {
    public function __construct(private PDO $pdo) {}

    public function find(int $id): ?array {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function findByEmail(string $email): ?array {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function save(array $data): int {
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (name, email) VALUES (?, ?)'
        );
        $stmt->execute([$data['name'], $data['email']]);
        return (int)$this->pdo->lastInsertId();
    }

    public function delete(int $id): void {
        $this->pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$id]);
    }
}
```

### Ключевые выводы
- Singleton: когда нужен ровно один экземпляр (подключение к БД)
- Factory: инкапсуляция создания объектов
- Repository: абстракция слоя данных (легко менять БД)
- Паттерны — не цель, а средство. Не усложняйте без необходимости
MARKER,
        ],
        [
            'title' => '8.5 Принципы SOLID в PHP',
            'slug' => 'php-8-5-solid',
            'type' => 'text',
            'sort_order' => 38,
            'is_free' => false,
            'content' => <<<'MARKER'
## Принципы SOLID

### S — Single Responsibility (единая ответственность)

```php
// ❌ ПЛОХО: класс делает всё
class OrderProcessor {
    public function process(array $order): void {
        $this->validate($order);
        $this->save($order);
        $this->sendEmail($order);
        $this->generateInvoice($order);
    }
}

// ✅ ХОРОШО: каждый класс занимается своим делом
class OrderValidator { public function validate(array $order): void {} }
class OrderRepository { public function save(array $order): int { return 1; } }
class EmailService { public function sendOrderConfirmation(array $order): void {} }
class InvoiceGenerator { public function generate(array $order): string { return 'pdf'; } }
```

### O — Open/Closed (открытость/закрытость)

```php
// ❌ ПЛОХО: нужно менять класс для нового типа
class ShippingCalculator {
    public function calculate(string $type, float $weight): float {
        if ($type === 'air') return $weight * 10;
        if ($type === 'sea') return $weight * 2;
        // Нужно добавить 'land' — МЕНЯЕМ КЛАСС!
    }
}

// ✅ ХОРОШО: расширяем через новые классы
interface ShippingMethod {
    public function calculate(float $weight): float;
}
class AirShipping implements ShippingMethod {
    public function calculate(float $weight): float { return $weight * 10; }
}
class SeaShipping implements ShippingMethod {
    public function calculate(float $weight): float { return $weight * 2; }
}
// Новый тип — просто новый класс, без изменения существующих
class LandShipping implements ShippingMethod {
    public function calculate(float $weight): float { return $weight * 5; }
}
```

### L — Liskov Substitution (подстановка Барбары Лисков)

```php
// Если B extends A, то B можно использовать везде где A
// БЕЗ изменения ожидаемого поведения
class Rectangle {
    public function __construct(
        protected int $width,
        protected int $height
    ) {}
    public function area(): int { return $this->width * $this->height; }
}

// ❌ ПЛОХО: Square нарушает LSP
class Square extends Rectangle {
    public function __construct(int $size) {
        parent::__construct($size, $size);
    }
}
```

### I — Interface Segregation (разделение интерфейсов)

```php
// ❌ ПЛОХО: толстый интерфейс
interface Worker {
    public function work(): void;
    public function eat(): void;
    public function sleep(): void;
}

// ✅ ХОРОШО: разделённые интерфейсы
interface Workable { public function work(): void; }
interface Eatable { public function eat(): void; }
interface Sleepable { public function sleep(): void; }
```

### D — Dependency Inversion (инверсия зависимостей)

```php
// ✅ ХОРОШО: зависимость от абстракции, не от конкретики
class UserController {
    public function __construct(
        private UserRepository $users,  // интерфейс!
        private EmailService $email
    ) {}
}
```

### Ключевые выводы
- SOLID — это принципы, а не жёсткие правила
- S: один класс = одна причина для изменения
- O: расширяйте через новые классы, не меняйте старые
- L: наследники не должны ломать ожидания
- I: интерфейсы должны быть маленькими
- D: зависите от абстракций, а не от реализаций
MARKER,
        ],
        // MODULE 8 QUIZ
        [
            'title' => '📝 Тест: ООП — Продвинутый и SOLID',
            'slug' => 'quiz-php-8-oop-advanced',
            'type' => 'quiz',
            'sort_order' => 39,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: ООП Продвинутый',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое полиморфизм?', 'type' => 'single', 'options' => ['Один класс', 'Разные классы через общий интерфейс', 'Множественное наследование', 'Трейты'], 'correct_answer' => 1, 'explanation' => 'Полиморфизм — единый интерфейс, разная реализация.', 'xp' => 10],
                    ['question' => 'Сколько классов можно наследовать в PHP?', 'type' => 'single', 'options' => ['Нисколько', 'Один', 'Много', 'Два'], 'correct_answer' => 1, 'explanation' => 'В PHP одиночное наследование классов.', 'xp' => 5],
                    ['question' => 'Что означает S в SOLID?', 'type' => 'single', 'options' => ['Simple', 'Single Responsibility', 'Static', 'Safe'], 'correct_answer' => 1, 'explanation' => 'S — Single Responsibility: одна причина для изменения.', 'xp' => 10],
                    ['question' => 'Для чего нужен интерфейс?', 'type' => 'single', 'options' => ['Для реализации', 'Для контракта', 'Для наследования', 'Для трейтов'], 'correct_answer' => 1, 'explanation' => 'Интерфейс — контракт, определяющий что должен делать класс.', 'xp' => 10],
                    ['question' => 'Что делает принцип Open/Closed?', 'type' => 'single', 'options' => ['Открыт для изменений', 'Открыт для расширения, закрыт для изменения', 'Закрыт для всего', 'Открыт только для чтения'], 'correct_answer' => 1, 'explanation' => 'O — открыт для расширения новыми классами, закрыт для модификации.', 'xp' => 15],
                    ['question' => 'Какой паттерн гарантирует один экземпляр?', 'type' => 'single', 'options' => ['Factory', 'Singleton', 'Repository', 'Builder'], 'correct_answer' => 1, 'explanation' => 'Singleton — паттерн для единственного экземпляра.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        // ===================== MODULE 9: MYSQL И PDO (4 lessons) =====================
        [
            'title' => '9.1 PDO подключение и настройка',
            'slug' => 'php-9-1-pdo',
            'type' => 'text',
            'sort_order' => 40,
            'is_free' => false,
            'content' => <<<'MARKER'
## PDO — современный доступ к БД

### Подключение

```php
$dsn = 'mysql:host=localhost;port=3306;dbname=app;charset=utf8mb4';
$username = 'root';
$password = '';
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // Бросать исключения
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Ассоциативные массивы
    PDO::ATTR_EMULATE_PREPARES   => false,                   // Настоящие prepared statements
    PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4',
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    error_log('DB Error: ' . $e->getMessage());
    throw $e;
}
```

### Распространённые fetch modes

```php
$stmt = $pdo->query('SELECT * FROM users');

// Массив (ассоциативный)
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Объект stdClass
$users = $stmt->fetchAll(PDO::FETCH_OBJ);

// Объект конкретного класса
$users = $stmt->fetchAll(PDO::FETCH_CLASS, User::class);

// Ключ-значение (id => name)
$pairs = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Группировка по колонке
$grouped = $stmt->fetchAll(PDO::FETCH_GROUP);
```

### Ключевые выводы
- Используйте PDO (не mysqli_*, не mysql_*)
- `ERRMODE_EXCEPTION` — всегда включайте
- `EMULATE_PREPARES = false` — настоящая защита
- `FETCH_CLASS` — создаёт объекты моделей
- `FETCH_KEY_PAIR` — удобно для select (id, name)
MARKER,
        ],
        [
            'title' => '9.2 CRUD операции через PDO',
            'slug' => 'php-9-2-crud',
            'type' => 'text',
            'sort_order' => 41,
            'is_free' => false,
            'content' => <<<'MARKER'
## CRUD операции

```php
class UserRepository {
    public function __construct(private PDO $pdo) {}

    public function create(array $data): int {
        $sql = 'INSERT INTO users (name, email, password, age) VALUES (:name, :email, :password, :age)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'age' => $data['age'] ?? null,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function find(int $id): ?array {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function findAll(int $page = 1, int $perPage = 20): array {
        $offset = ($page - 1) * $perPage;
        $stmt = $this->pdo->prepare('SELECT * FROM users ORDER BY id LIMIT ? OFFSET ?');
        $stmt->execute([$perPage, $offset]);
        return $stmt->fetchAll();
    }

    public function update(int $id, array $data): bool {
        $fields = [];
        $params = ['id' => $id];
        foreach (['name', 'email', 'age'] as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = :$field";
                $params[$field] = $data[$field];
            }
        }
        if (empty($fields)) return false;
        $sql = 'UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare('DELETE FROM users WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
```

### Ключевые выводы
- Prepared statements с именованными параметрами `:name`
- `lastInsertId()` для получения ID
- Пагинация через `LIMIT ? OFFSET ?`
- Динамический UPDATE через проверку `isset`
- Всегда используйте `password_hash` перед сохранением
MARKER,
        ],
        [
            'title' => '9.3 Prepared statements и защита от инъекций',
            'slug' => 'php-9-3-prepared',
            'type' => 'text',
            'sort_order' => 42,
            'is_free' => false,
            'content' => <<<'MARKER'
## Prepared statements — защита от SQL-инъекций

### Почему prepared statements?

```php
// ❌ ОПАСНО: SQL-инъекция!
$email = $_POST['email']; // "' OR 1=1 -- "
$sql = "SELECT * FROM users WHERE email = '$email'";
// SELECT * FROM users WHERE email = '' OR 1=1 -- '
// ВСЕ ПОЛЬЗОВАТЕЛИ!

// ✅ БЕЗОПАСНО: prepared statement
$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
$stmt->execute([$_POST['email']]);
// Данные экранируются — инъекция невозможна
```

### LIKE с prepared statements

```php
// Поиск с LIKE требует экранирования
function search(string $term): array {
    $stmt = $this->pdo->prepare(
        'SELECT * FROM users WHERE name LIKE ? OR email LIKE ?'
    );
    $pattern = '%' . $term . '%';
    $stmt->execute([$pattern, $pattern]);
    return $stmt->fetchAll();
}
```

### Пакетная вставка

```php
function batchInsert(array $users): int {
    $placeholders = [];
    $params = [];

    foreach ($users as $i => $user) {
        $placeholders[] = "(:name{$i}, :email{$i})";
        $params["name{$i}"] = $user['name'];
        $params["email{$i}"] = $user['email'];
    }

    $sql = 'INSERT INTO users (name, email) VALUES ' . implode(', ', $placeholders);
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}
```

### Ключевые выводы
- Prepared statements — 100% защита от SQL-инъекций
- Никогда не конкатенируйте пользовательский ввод в SQL
- `LIKE` требует экранирования через `%value%`
- Именованные параметры `:name` удобнее `?` для многих полей
MARKER,
        ],
        [
            'title' => '9.4 Транзакции, связи, JOIN, пагинация',
            'slug' => 'php-9-4-transactions',
            'type' => 'text',
            'sort_order' => 43,
            'is_free' => false,
            'content' => <<<'MARKER'
## Транзакции, JOIN и пагинация

### Транзакции — атомарность операций

```php
try {
    $pdo->beginTransaction();

    // Списать деньги
    $stmt = $pdo->prepare('UPDATE accounts SET balance = balance - ? WHERE id = ?');
    $stmt->execute([100, 1]);

    // Зачислить деньги
    $stmt = $pdo->prepare('UPDATE accounts SET balance = balance + ? WHERE id = ?');
    $stmt->execute([100, 2]);

    // Проверка баланса
    $balance = $pdo->query('SELECT balance FROM accounts WHERE id = 1')->fetchColumn();
    if ($balance < 0) {
        throw new \RuntimeException('Недостаточно средств');
    }

    $pdo->commit();
    echo 'Перевод выполнен';
} catch (\Exception $e) {
    $pdo->rollBack();
    error_log('Transaction failed: ' . $e->getMessage());
    throw $e;
}
```

### JOIN — выборка из нескольких таблиц

```php
$sql = '
    SELECT
        u.id,
        u.name,
        u.email,
        COUNT(o.id) as orders_count,
        COALESCE(SUM(o.total), 0) as total_spent,
        MAX(o.created_at) as last_order_date
    FROM users u
    LEFT JOIN orders o ON u.id = o.user_id
    WHERE u.active = 1
    GROUP BY u.id, u.name, u.email
    HAVING total_spent > 0
    ORDER BY total_spent DESC
    LIMIT ? OFFSET ?
';

$stmt = $pdo->prepare($sql);
$stmt->execute([$perPage, ($page - 1) * $perPage]);
$users = $stmt->fetchAll();
```

### Ключевые выводы
- Транзакции: `beginTransaction` + `commit`/`rollBack`
- Всегда в try/catch
- `JOIN` для связанных данных, `LEFT JOIN` включает null
- `GROUP BY` + агрегатные функции (COUNT, SUM, MAX)
- Пагинация: `LIMIT ? OFFSET ?`
- `COALESCE` для значений по умолчанию
MARKER,
        ],
        // MODULE 9 QUIZ
        [
            'title' => '📝 Тест: MySQL и PDO',
            'slug' => 'quiz-php-9-pdo',
            'type' => 'quiz',
            'sort_order' => 44,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: MySQL и PDO',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что защищает от SQL-инъекций?', 'type' => 'single', 'options' => ['mysql_real_escape_string', 'Prepared statements', 'addslashes', 'strip_tags'], 'correct_answer' => 1, 'explanation' => 'Prepared statements — единственная полная защита.', 'xp' => 15],
                    ['question' => 'Как начать транзакцию в PDO?', 'type' => 'single', 'options' => ['startTransaction()', 'beginTransaction()', 'start()', 'transaction()'], 'correct_answer' => 1, 'explanation' => 'beginTransaction() начинает транзакцию.', 'xp' => 5],
                    ['question' => 'Что возвращает lastInsertId()?', 'type' => 'single', 'options' => ['ID последней записи', 'Количество строк', 'Статус', 'Ошибку'], 'correct_answer' => 0, 'explanation' => 'lastInsertId() возвращает ID последней вставки.', 'xp' => 10],
                    ['question' => 'Какой fetch mode создаёт объекты класса?', 'type' => 'single', 'options' => ['FETCH_ASSOC', 'FETCH_OBJ', 'FETCH_CLASS', 'FETCH_INTO'], 'correct_answer' => 2, 'explanation' => 'FETCH_CLASS создаёт объекты указанного класса.', 'xp' => 10],
                    ['question' => 'Что делает rollBack()?', 'type' => 'single', 'options' => ['Сохраняет изменения', 'Отменяет транзакцию', 'Закрывает соединение', 'Удаляет данные'], 'correct_answer' => 1, 'explanation' => 'rollBack отменяет все изменения в транзакции.', 'xp' => 5],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        // ===================== MODULE 10: БЕЗОПАСНОСТЬ (3 lessons) =====================
        [
            'title' => '10.1 SQL-инъекции, XSS, CSRF',
            'slug' => 'php-10-1-security',
            'type' => 'text',
            'sort_order' => 45,
            'is_free' => false,
            'content' => <<<'MARKER'
## Безопасность: SQL, XSS, CSRF

### SQL-инъекции — главная угроза

```php
// ❌ УЯЗВИМО
$query = "SELECT * FROM users WHERE id = $_GET[id]";
// http://site.com?user=1;DROP TABLE users--

// ✅ ЗАЩИТА
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$_GET['id']]);
```

### XSS — межсайтовый скриптинг

```php
// ❌ УЯЗВИМО
<?= $_GET['name'] ?>
// ?name=<script>alert('XSS')</script>

// ✅ ЗАЩИТА — контекстный экранинг
<?= htmlspecialchars($_GET['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>

// ✅ Для URL
<?= urlencode($userInput) ?>

// ✅ Для JavaScript
<?= json_encode($userInput, JSON_HEX_TAG | JSON_HEX_AMP) ?>
```

### CSRF — подделка запросов

```php
// Генерация токена
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

// В форме
<input type="hidden" name="_token" value="<?= $_SESSION['csrf_token'] ?>">

// Проверка
if (!hash_equals($_SESSION['csrf_token'], $_POST['_token'] ?? '')) {
    throw new \RuntimeException('CSRF token mismatch');
}
```

### Ключевые выводы
- Prepared statements для SQL
- `htmlspecialchars()` для HTML-вывода
- `urlencode()` для URL
- CSRF-токены для форм
- `hash_equals()` для безопасного сравнения токенов
MARKER,
        ],
        [
            'title' => '10.2 Хеширование, шифрование, валидация',
            'slug' => 'php-10-2-hashing',
            'type' => 'text',
            'sort_order' => 46,
            'is_free' => false,
            'content' => <<<'MARKER'
## Хеширование и шифрование

### Хеширование паролей

```php
// ❌ НИКОГДА
$hash = md5($password);     // сломан!
$hash = sha1($password);    // сломан!
$hash = crypt($password);   // устарел!

// ✅ ПРАВИЛЬНО
$hash = password_hash($password, PASSWORD_DEFAULT);
// bcrypt (PHP < 8.0) или argon2i/argon2id (PHP >= 7.2)

// Проверка
if (password_verify($input, $hash)) {
    echo 'Пароль верный!';
}

// Проверка необходимости рехеширования
if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
    $newHash = password_hash($password, PASSWORD_DEFAULT);
    // обновить в БД
}
```

### Валидация данных

```php
// filter_var — встроенная валидация
$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
$url = filter_var($_POST['url'], FILTER_VALIDATE_URL);
$ip = filter_var($_GET['ip'], FILTER_VALIDATE_IP);
$int = filter_var($_POST['age'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 150]]);
$bool = filter_var($_POST['agree'], FILTER_VALIDATE_BOOL);

// Кастомная валидация
function validatePassword(string $password): array {
    $errors = [];
    if (strlen($password) < 8) $errors[] = 'Минимум 8 символов';
    if (!preg_match('/[A-Z]/', $password)) $errors[] = 'Заглавная буква';
    if (!preg_match('/[a-z]/', $password)) $errors[] = 'Строчная буква';
    if (!preg_match('/[0-9]/', $password)) $errors[] = 'Цифра';
    if (!preg_match('/[^A-Za-z0-9]/', $password)) $errors[] = 'Спецсимвол';
    return $errors;
}
```

### Ключевые выводы
- `password_hash` / `password_verify` для паролей
- `filter_var` для валидации email, URL, int
- Никогда не используйте md5/sha1 для паролей
- bcrypt / argon2i / argon2id — безопасные алгоритмы
MARKER,
        ],
        [
            'title' => '10.3 Security чек-лист для продакшена',
            'slug' => 'php-10-3-checklist',
            'type' => 'text',
            'sort_order' => 47,
            'is_free' => false,
            'content' => <<<'MARKER'
## Security чек-лист

### Обязательные проверки

- [ ] Prepared statements для всех SQL запросов
- [ ] `htmlspecialchars()` для любого вывода пользовательских данных
- [ ] `password_hash()` для паролей
- [ ] CSRF-токены во всех формах
- [ ] Валидация всех входных данных
- [ ] `session_regenerate_id()` после логина
- [ ] httpOnly + Secure + SameSite cookies

### Конфигурация PHP

```ini
; php.ini — обязательные настройки
 display_errors = Off
 expose_php = Off
 session.cookie_httponly = 1
 session.cookie_secure = 1
 session.cookie_samesite = "Strict"
 session.use_strict_mode = 1
 session.use_only_cookies = 1
```

### Распространённые уязвимости

| Уязвимость | Защита |
|------------|--------|
| SQL-инъекция | Prepared statements |
| XSS | htmlspecialchars |
| CSRF | CSRF токены |
| Path Traversal | basename(), realpath() |
| File Upload | mime_content_type, ограничение размера |
| SSRF | Белый список URL |
| XXE | libxml_disable_entity_loader(true) |
| Session Fixation | session_regenerate_id() |
| Race Condition | Блокировки, транзакции |

### Ключевые выводы
- Безопасность — процесс, а не разовая настройка
- Никогда не доверяйте пользовательскому вводу
- Используйте проверенные инструменты (password_hash, htmlspecialchars)
- Регулярно обновляйте PHP и библиотеки
- Включайте строгие настройки сессий
MARKER,
        ],
        // MODULE 10 QUIZ
        [
            'title' => '📝 Тест: Безопасность',
            'slug' => 'quiz-php-10-security',
            'type' => 'quiz',
            'sort_order' => 48,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Безопасность',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Чем хешировать пароли?', 'type' => 'single', 'options' => ['md5()', 'sha1()', 'password_hash()', 'crypt()'], 'correct_answer' => 2, 'explanation' => 'password_hash() — современный безопасный способ.', 'xp' => 10],
                    ['question' => 'Как защититься от XSS?', 'type' => 'single', 'options' => ['strip_tags()', 'htmlspecialchars()', 'urlencode()', 'addslashes()'], 'correct_answer' => 1, 'explanation' => 'htmlspecialchars экранирует HTML-теги.', 'xp' => 10],
                    ['question' => 'Что такое CSRF?', 'type' => 'single', 'options' => ['SQL-инъекция', 'Подделка запроса', 'XSS-атака', 'Фишинг'], 'correct_answer' => 1, 'explanation' => 'CSRF — атака через подделку запроса от имени пользователя.', 'xp' => 15],
                    ['question' => 'Как безопасно сравнить CSRF токены?', 'type' => 'single', 'options' => ['===', 'hash_equals()', '==', 'strcmp()'], 'correct_answer' => 1, 'explanation' => 'hash_equals защищает от timing-атак.', 'xp' => 15],
                    ['question' => 'Какая настройка скрывает PHP из заголовков?', 'type' => 'single', 'options' => ['display_errors = Off', 'expose_php = Off', 'session.cookie_httponly', 'Все'], 'correct_answer' => 1, 'explanation' => 'expose_php убирает X-Powered-By заголовок.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        // ===================== MODULE 11: COMPOSER (3 lessons) =====================
        [
            'title' => '11.1 Composer: установка, autoload, версионирование',
            'slug' => 'php-11-1-composer',
            'type' => 'text',
            'sort_order' => 49,
            'is_free' => false,
            'content' => <<<'MARKER'
## Composer — менеджер зависимостей

### Установка и команды

```bash
# Установка
expect -c '
composer init              # создать composer.json
composer require vendor/package  # установить зависимость
composer install           # установить всё из composer.lock
composer update            # обновить зависимости
composer dump-autoload     # перегенерировать autoload
composer show              # список установленных
composer outdated          # устаревшие пакеты
'
```

### composer.json

```json
{
    "name": "academy/php-course",
    "description": "PHP learning platform",
    "type": "project",
    "require": {
        "php": ">=8.1",
        "monolog/monolog": "^3.0",
        "guzzlehttp/guzzle": "^7.0",
        "vlucas/phpdotenv": "^5.0"
    },
    "require-dev": {
        "phpunit/phpunit": "^10.0",
        "phpstan/phpstan": "^1.10",
        "squizlabs/php_codesniffer": "^3.0"
    },
    "autoload": {
        "psr-4": {
            "App\\": "app/",
            "Database\\Seeders\\": "database/seeders/"
        }
    },
    "scripts": {
        "test": "phpunit",
        "stan": "phpstan analyse",
        "cs": "phpcs --standard=PSR12 src/"
    }
}
```

### Версионирование (SemVer)

| Формат | Значение | Пример |
|--------|----------|--------|
| `^1.2.3` | >=1.2.3 <2.0.0 | Любые совместимые обновления |
| `~1.2.3` | >=1.2.3 <1.3.0 | Только patch-обновления |
| `1.2.*` | >=1.2.0 <1.3.0 | Любой patch |
| `>=1.0` | Любая версия выше | Risks |

### Ключевые выводы
- `composer init` — начать проект
- `composer require` — установить пакет
- PSR-4 автозагрузка — стандарт
- `require-dev` — для тестов, статического анализа
- Всегда коммитьте composer.lock
MARKER,
        ],
        [
            'title' => '11.2 PSR стандарты',
            'slug' => 'php-11-2-psr',
            'type' => 'text',
            'sort_order' => 50,
            'is_free' => false,
            'content' => <<<'MARKER'
## PSR стандарты

### PSR-1 / PSR-12 — базовые стандарты кодирования

```php
<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\UserRepository;

class UserService
{
    public function __construct(
        private readonly UserRepository $repository
    ) {}

    public function getUser(int $id): ?array
    {
        return $this->repository->find($id);
    }
}
```

**Правила:**
1. Отступы: 4 пробела
2. `{` на новой строке для классов/методов
3. `{` на той же строке для if/for/foreach
4. Один пробел вокруг операторов
5. Пустая строка после `namespace`, между `use`
6. Методы в camelCase, классы в PascalCase
7. Константы UPPER_CASE

### PSR-4 — автозагрузка

Стандарт автозагрузки: `Namespace\Prefix\Class` → `path/prefix/Class.php`

```json
{
    "autoload": {
        "psr-4": {
            "App\\": "src/",
            "App\\Tests\\": "tests/"
        }
    }
}
```

### PSR-7 — HTTP Message Interface

- `Psr\Http\Message\ServerRequestInterface`
- `Psr\Http\Message\ResponseInterface`
- Используется в Laravel, Symfony, Slim

### Ключевые выводы
- PSR-12: единый стиль кода для всех PHP проектов
- PSR-4: стандартная автозагрузка через Composer
- PSR-7: единый интерфейс HTTP сообщений
- Используйте `phpcs --standard=PSR12` для проверки
MARKER,
        ],
        [
            'title' => '11.3 Популярные пакеты и создание своего',
            'slug' => 'php-11-3-packages',
            'type' => 'text',
            'sort_order' => 51,
            'is_free' => false,
            'content' => <<<'MARKER'
## Популярные пакеты и создание своего

### Топ-15 пакетов

| Пакет | Установка | Назначение |
|-------|-----------|------------|
| monolog/monolog | `composer require monolog/monolog` | Логирование |
| guzzlehttp/guzzle | `composer require guzzlehttp/guzzle` | HTTP-клиент |
| vlucas/phpdotenv | `composer require vlucas/phpdotenv` | .env файлы |
| ramsey/uuid | `composer require ramsey/uuid` | UUID генерация |
| intervention/image | `composer require intervention/image` | Работа с изображениями |
| phpmailer/phpmailer | `composer require phpmailer/phpmailer` | Отправка email |
| phpunit/phpunit | `composer require --dev phpunit/phpunit` | Unit-тесты |
| phpstan/phpstan | `composer require --dev phpstan/phpstan` | Статический анализ |
| squizlabs/phpcs | `composer require --dev squizlabs/php_codesniffer` | Стиль кода |
| predis/predis | `composer require predis/predis` | Redis |
| doctrine/dbal | `composer require doctrine/dbal` | Database Abstraction |
| php-ffmpeg/php-ffmpeg | `composer require php-ffmpeg/php-ffmpeg` | Видео |
| league/csv | `composer require league/csv` | CSV работа |
| spatie/array-to-xml | `composer require spatie/array-to-xml` | XML генерация |
| fakerphp/faker | `composer require --dev fakerphp/faker` | Генерация данных |

### Создание своего пакета

```json
{
    "name": "myvendor/mypackage",
    "description": "My awesome PHP package",
    "require": {
        "php": ">=8.1"
    },
    "autoload": {
        "psr-4": {
            "MyVendor\\MyPackage\\": "src/"
        }
    }
}
```

```php
namespace MyVendor\MyPackage;

class Greeter {
    public function greet(string $name): string {
        return "Hello, $name! From my package.";
    }
}
```

### Ключевые выводы
- Packagist.org — реестр PHP пакетов
- `require` для продакшена, `require-dev` для разработки
- Свой пакет: namespace + PSR-4 + публикация на Packagist
MARKER,
        ],
        // MODULE 11 QUIZ
        [
            'title' => '📝 Тест: Composer и экосистема',
            'slug' => 'quiz-php-11-composer',
            'type' => 'quiz',
            'sort_order' => 52,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Composer и экосистема',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Как установить пакет через Composer?', 'type' => 'single', 'options' => ['composer add', 'composer require', 'composer install', 'npm install'], 'correct_answer' => 1, 'explanation' => 'composer require устанавливает пакет.', 'xp' => 5],
                    ['question' => 'Какой стандарт автозагрузки в PHP?', 'type' => 'single', 'options' => ['PSR-1', 'PSR-4', 'PSR-7', 'PSR-12'], 'correct_answer' => 1, 'explanation' => 'PSR-4 — стандарт автозагрузки через namespace.', 'xp' => 10],
                    ['question' => 'Что означает ^1.2.3?', 'type' => 'single', 'options' => ['Только 1.2.3', '>=1.2.3 <2.0.0', '>=1.0.0', 'Любая версия'], 'correct_answer' => 1, 'explanation' => '^ — совместимые обновления до мажорной версии.', 'xp' => 15],
                    ['question' => 'Где публикуют PHP пакеты?', 'type' => 'single', 'options' => ['npm', 'Packagist', 'PyPI', 'Maven'], 'correct_answer' => 1, 'explanation' => 'Packagist.org — реестр PHP-пакетов.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        // ===================== MODULE 12: ИСКЛЮЧЕНИЯ И ОТЛАДКА (3 lessons) =====================
        [
            'title' => '12.1 Try/catch/finally и кастомные исключения',
            'slug' => 'php-12-1-exceptions',
            'type' => 'text',
            'sort_order' => 53,
            'is_free' => false,
            'content' => <<<'MARKER'
## Исключения

### Базовая обработка

```php
try {
    $data = json_decode(file_get_contents('config.json'), true, flags: JSON_THROW_ON_ERROR);
    
    if (!isset($data['db'])) {
        throw new \RuntimeException('Отсутствует конфигурация БД');
    }
    
    $pdo = new PDO($data['db']['dsn'], $data['db']['user'], $data['db']['pass']);
} catch (\RuntimeException $e) {
    error_log('Config error: ' . $e->getMessage());
    throw $e;  // проброс выше
} catch (PDOException $e) {
    error_log('DB error: ' . $e->getMessage());
    // fallback
} catch (\JsonException $e) {
    error_log('JSON parse error: ' . $e->getMessage());
} finally {
    // ВЫПОЛНЯЕТСЯ ВСЕГДА (даже с throw/return)
    echo 'Обработка завершена';
}
```

### Кастомные исключения

```php
class ValidationException extends \RuntimeException {
    public function __construct(
        private readonly array $errors,
        string $message = 'Ошибка валидации'
    ) {
        parent::__construct($message, 422);
    }

    public function getErrors(): array {
        return $this->errors;
    }
}

class PaymentException extends \RuntimeException {
    public function __construct(
        string $message,
        public readonly int $paymentId,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, 500, $previous);
    }
}

// Использование
throw new ValidationException([
    'email' => 'Невалидный email',
    'password' => 'Слишком короткий пароль',
]);
```

### Ключевые выводы
- `try` — код с риском ошибки
- `catch` — обработка исключения (каждый тип отдельно)
- `finally` — очистка ресурсов
- Кастомные исключения для доменных ошибок
- Всегда логируйте ошибки, не подавляйте их
MARKER,
        ],
        [
            'title' => '12.2 Логирование (Monolog, error_log)',
            'slug' => 'php-12-2-logging',
            'type' => 'text',
            'sort_order' => 54,
            'is_free' => false,
            'content' => <<<'MARKER'
## Логирование

### error_log — встроенное логирование

```php
// В системный лог (syslog)
error_log('User login failed: ' . $email);

// В файл
error_log(json_encode($error), 3, '/var/log/app.log');

// На email
error_log('Critical error', 1, 'admin@example.com');

error_log('Ошибка оплаты: ' . $e->getMessage());
```

### Monolog — профессиональное логирование

```php
use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\RotatingFileHandler;
use Monolog\Handler\SlackHandler;
use Monolog\Formatter\JsonFormatter;

// Создаём логгер
$log = new Logger('app');

// Handler — куда писать
$log->pushHandler(new StreamHandler('php://stdout', Logger::DEBUG));
$log->pushHandler(new RotatingFileHandler(
    '/var/log/app.log',  // путь
    30,                   // хранить 30 дней
    Logger::WARNING       // уровень: только WARNING+
));

// Уровни логирования
$log->debug('Отладка', ['data' => $data]);
$log->info('Пользователь вошёл', ['user_id' => 42]);
$log->notice('Замечено');
$log->warning('Предупреждение', ['disk_free' => '500MB']);
$log->error('Ошибка', ['exception' => $e]);
$log->critical('Критическая ошибка');
$log->alert('Требуется немедленное внимание');
$log->emergency('Система не работает');

// Форматирование
$handler = new StreamHandler('/var/log/json.log', Logger::INFO);
$handler->setFormatter(new JsonFormatter());
$log->pushHandler($handler);
```

### Ключевые выводы
- `error_log()` — простое логирование
- `Monolog` — стандарт для серьёзных проектов
- RotatingFileHandler — ротация по дням
- Уровни: debug → info → warning → error → critical
- Всегда логируйте контекст (исключение, user_id)
MARKER,
        ],
        [
            'title' => '12.3 Xdebug, PHPStan, Psalm',
            'slug' => 'php-12-3-debug',
            'type' => 'text',
            'sort_order' => 55,
            'is_free' => false,
            'content' => <<<'MARKER'
## Инструменты отладки и анализа

### Xdebug — пошаговая отладка

```ini
; xdebug.ini
xdebug.mode = debug,profile,trace
xdebug.start_with_request = yes
xdebug.client_host = 127.0.0.1
xdebug.client_port = 9003
xdebug.idekey = VSCODE
xdebug.max_nesting_level = 512
```

**Что умеет:**
- Step debugging (пошаговое выполнение)
- Stack traces (расширенные)
- Profiling (профилирование производительности)
- Code coverage (покрытие кода)
- GC stats (сборка мусора)

### PHPStan — статический анализ

```bash
composer require --dev phpstan/phpstan

# Базовый запуск
vendor/bin/phpstan analyse src/

# С config
# phpstan.neon:
parameters:
    level: max
    paths:
        - src/
    checkMissingIterableValueType: true
```

```php
// PHPStan найдет ошибку:
function getUserId(): int {
    return 'abc';  // Ошибка: string вместо int
}
```

### Psalm — альтернатива PHPStan

```bash
composer require --dev vimeo/psalm

vendor/bin/psalm --init
vendor/bin/psalm
```

### Практика: var_dump vs xdebug

```php
// Вместо var_dump используйте:
echo '<pre>';
debug_zval_refs($var);  // информация о ссылках
var_dump($var);          // с Xdebug — подсветка + трассировка
echo '</pre>';

// xdebug_get_declared_vars() — какие переменные доступны
dd($var);  // Laravel dump
```

### Ключевые выводы
- Xdebug: step debugging, profiling, coverage
- PHPStan: статический анализ на уровне 1-9
- `level: max` — самый строгий режим
- Psalm: альтернатива с focus на типы
- Запускайте PHPStan в CI перед каждым коммитом
MARKER,
        ],
        // MODULE 12 QUIZ
        [
            'title' => '📝 Тест: Исключения и отладка',
            'slug' => 'quiz-php-12-exceptions',
            'type' => 'quiz',
            'sort_order' => 56,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Исключения и отладка',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое finally?', 'type' => 'single', 'options' => ['Выполняется только при ошибке', 'Выполняется всегда', 'Выполняется после catch', 'Только в PHP 8'], 'correct_answer' => 1, 'explanation' => 'finally выполняется всегда, даже при throw/return.', 'xp' => 10],
                    ['question' => 'Зачем нужны кастомные исключения?', 'type' => 'single', 'options' => ['Для красоты', 'Для доменной ошибки с контекстом', 'Для скорости', 'Для логирования'], 'correct_answer' => 1, 'explanation' => 'Кастомные исключения передают дополнительный контекст.', 'xp' => 15],
                    ['question' => 'Какой уровень Monolog для ошибок?', 'type' => 'single', 'options' => ['debug', 'error', 'warning', 'critical'], 'correct_answer' => 1, 'explanation' => 'error — для ошибок.', 'xp' => 10],
                    ['question' => 'Что делает PHPStan?', 'type' => 'single', 'options' => ['Запускает тесты', 'Статический анализ кода', 'Профилирует', 'Отлаживает'], 'correct_answer' => 1, 'explanation' => 'PHPStan находит ошибки в коде без его выполнения.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        // ===================== MODULE 13: ТЕСТИРОВАНИЕ (2 lessons + quiz) =====================
        [
            'title' => '13.1 PHPUnit: assert, SetUp, Data Providers',
            'slug' => 'php-13-1-phpunit',
            'type' => 'text',
            'sort_order' => 57,
            'is_free' => false,
            'content' => <<<'MARKER'
## PHPUnit — unit-тестирование

### Первый тест

```php
<?php
use PHPUnit\Framework\TestCase;

class CalculatorTest extends TestCase {
    public function testAddition(): void {
        $calc = new Calculator();
        $result = $calc->add(2, 3);
        
        $this->assertEquals(5, $result);
        $this->assertIsInt($result);
        $this->assertGreaterThan(0, $result);
    }
}
```

### Основные assert-методы

```php
$this->assertEquals($expected, $actual);       // ==
$this->assertSame($expected, $actual);          // ===
$this->assertNotSame($expected, $actual);       // !==
$this->assertTrue($condition);
$this->assertFalse($condition);
$this->assertNull($value);
$this->assertNotNull($value);
$this->assertEmpty($value);
$this->assertNotEmpty($value);
$this->assertCount($count, $array);
$this->assertContains($value, $array);
$this->assertStringContainsString($needle, $haystack);
$this->assertMatchesRegularExpression($pattern, $string);
$this->assertInstanceOf($className, $object);
$this->expectException(\RuntimeException::class);
$this->expectExceptionMessage('Сообщение');
```

### Data Providers

```php
use PHPUnit\Framework\Attributes\DataProvider;

class CalculatorTest extends TestCase {
    #[DataProvider('additionProvider')]
    public function testAddition(int $a, int $b, int $expected): void {
        $calc = new Calculator();
        $this->assertSame($expected, $calc->add($a, $b));
    }

    public static function additionProvider(): array {
        return [
            [1, 2, 3],
            [-1, 1, 0],
            [0, 0, 0],
            [-5, -3, -8],
            [100, 200, 300],
        ];
    }
}
```

### SetUp и TearDown

```php
class UserRepositoryTest extends TestCase {
    private PDO $pdo;
    private UserRepository $repo;

    protected function setUp(): void {
        // Создаём in-memory БД для каждого теста
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->exec('CREATE TABLE users (id INTEGER PRIMARY KEY, name TEXT, email TEXT)');
        $this->repo = new UserRepository($this->pdo);
    }

    protected function tearDown(): void {
        $this->pdo->exec('DROP TABLE users');
    }
}
```

### Ключевые выводы
- Один тест — одна проверка (лучше один assert)
- Data Providers — много данных, один тест-метод
- setUp/tearDown — подготовка и очистка
- `assertSame` вместо `assertEquals` (строгое сравнение)
MARKER,
        ],
        [
            'title' => '13.2 Test Doubles и TDD',
            'slug' => 'php-13-2-tdd',
            'type' => 'text',
            'sort_order' => 58,
            'is_free' => false,
            'content' => <<<'MARKER'
## Test Doubles (моки, стабы)

### Mock Object — имитация зависимости

```php
use PHPUnit\Framework\TestCase;

class OrderServiceTest extends TestCase {
    public function testProcessOrderSendsEmail(): void {
        // Создаём mock для EmailService
        $emailService = $this->createMock(EmailService::class);
        
        // Ожидаем, что метод send будет вызван 1 раз
        $emailService->expects($this->once())
            ->method('send')
            ->with($this->stringContains('Ваш заказ оформлен'))
            ->willReturn(true);
        
        $service = new OrderService($emailService);
        $service->processOrder(['id' => 1, 'total' => 99.99]);
    }
}
```

### Stub — просто возвращает значение

```php
$repository = $this->createStub(UserRepository::class);
$repository->method('find')
    ->willReturn(['id' => 1, 'name' => 'Иван']);

$service = new UserService($repository);
$user = $service->getUser(1);
$this->assertEquals('Иван', $user['name']);
```

### TDD — Test-Driven Development

Красный → Зелёный → Рефакторинг:

```php
// 1. RED: пишем тест (он падает)
public function testCreateUserReturnsId(): void {
    $repo = $this->createStub(UserRepository::class);
    $service = new UserService($repo);
    
    $id = $service->createUser(['name' => 'Test']);
    $this->assertIsInt($id);
}

// 2. GREEN: минимальная реализация
public function createUser(array $data): int {
    return 1;  // сначала так, потом усложняем
}

// 3. REFACTOR: улучшаем код
```

### Ключевые выводы
- Mocks: проверяют взаимодействие (calls)
- Stubs: возвращают заданные значения
- TDD: тест → реализация → рефакторинг
- Mockery — альтернатива встроенным мокам PHPUnit
- Никогда не мокайте то, чем не владеете (сторонние библиотеки)
MARKER,
        ],
        // MODULE 13 QUIZ
        [
            'title' => '📝 Тест: Тестирование',
            'slug' => 'quiz-php-13-testing',
            'type' => 'quiz',
            'sort_order' => 59,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Тестирование',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что делает assertSame?', 'type' => 'single', 'options' => ['==', '===', 'присваивание', 'instanceof'], 'correct_answer' => 1, 'explanation' => 'assertSame строгое сравнение (===).', 'xp' => 10],
                    ['question' => 'Что такое Data Provider?', 'type' => 'single', 'options' => ['Поставщик тестовых данных', 'Мок-объект', 'Стаб', 'Фикстура'], 'correct_answer' => 0, 'explanation' => 'Data Provider передаёт набор данных в тест-метод.', 'xp' => 10],
                    ['question' => 'Какой порядок TDD?', 'type' => 'single', 'options' => ['RED → GREEN → REFACTOR', 'GREEN → RED → REFACTOR', 'REFACTOR → RED → GREEN', 'GREEN → REFACTOR → RED'], 'correct_answer' => 0, 'explanation' => 'TDD: сначала тест (RED), потом реализация (GREEN), потом рефакторинг.', 'xp' => 15],
                    ['question' => 'Чем Mock отличается от Stub?', 'type' => 'single', 'options' => ['Ничем', 'Mock проверяет вызовы, Stub возвращает данные', 'Stub проверяет, Mock возвращает', 'Mock быстрее'], 'correct_answer' => 1, 'explanation' => 'Mock проверяет взаимодействие, Stub возвращает данные.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        // ===================== MODULE 14: ПРОДВИНУТЫЕ ТЕМЫ (3 lessons) =====================
        [
            'title' => '14.1 cURL и Guzzle (работа с API)',
            'slug' => 'php-14-1-curl',
            'type' => 'text',
            'sort_order' => 60,
            'is_free' => false,
            'content' => <<<'MARKER'
## Работа с внешними API

### cURL — нативный способ

```php
// GET запрос
$ch = curl_init('https://api.github.com/users/octocat');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ['User-Agent: PHP-App', 'Accept: application/json'],
    CURLOPT_TIMEOUT => 10,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_SSL_VERIFYPEER => true,
]);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    $data = json_decode($response, true, flags: JSON_THROW_ON_ERROR);
}

// POST с JSON
$ch = curl_init('https://api.example.com/orders');
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode(['product' => 'PHP Course', 'price' => 29.99], JSON_UNESCAPED_UNICODE),
    CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer token123'],
    CURLOPT_RETURNTRANSFER => true,
]);
$response = curl_exec($ch);
curl_close($ch);
```

### Guzzle — современный HTTP-клиент

```php
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

$client = new Client([
    'base_uri' => 'https://api.github.com/',
    'timeout' => 10,
    'headers' => [
        'User-Agent' => 'PHP-App/1.0',
        'Accept' => 'application/json',
    ],
]);

try {
    $response = $client->get('users/octocat');
    $body = $response->getBody()->getContents();
    $data = json_decode($body, true);
    
    echo $response->getStatusCode(); // 200
    echo $data['login']; // octocat
    
} catch (RequestException $e) {
    if ($e->hasResponse()) {
        $status = $e->getResponse()->getStatusCode();
        error_log("API error: $status");
    }
}

// POST, PUT, DELETE — так же просто
$response = $client->post('orders', [
    'json' => ['product' => 'PHP Course', 'price' => 29.99],
    'headers' => ['Authorization' => 'Bearer ' . $token],
]);
```

### Ключевые выводы
- cURL — низкоуровневый, полный контроль
- Guzzle — высокоуровневый, чище код
- Всегда обрабатывайте ошибки API (4xx, 5xx)
- Настраивайте timeout (по умолчанию нет!)
- Используйте `json` ключ в Guzzle для POST/PUT
MARKER,
        ],
        [
            'title' => '14.2 Кэширование: APCu, Memcached, Redis',
            'slug' => 'php-14-2-cache',
            'type' => 'text',
            'sort_order' => 61,
            'is_free' => false,
            'content' => <<<'MARKER'
## Кэширование

### APCu — кэш в памяти PHP

```php
// APCu — разделяемая память между процессами PHP

// Сохранение
apcu_store('user_42', $userData, 3600);  // на 1 час

// Чтение
$user = apcu_fetch('user_42', $hit);
if ($hit) {
    echo "Из кэша: " . $user['name'];
} else {
    // Загружаем из БД
    $user = loadFromDB(42);
    apcu_store('user_42', $user, 3600);
}

// Удаление
apcu_delete('user_42');
apcu_clear_cache();  // очистить всё
```

### Redis — быстрый и функциональный

```php
use Predis\Client;

$redis = new Client([
    'scheme' => 'tcp',
    'host' => '127.0.0.1',
    'port' => 6379,
]);

// Простое кэширование
$redis->setex('user:42', 3600, json_encode($userData));
$cached = json_decode($redis->get('user:42'), true);

// Счётчики
$redis->incr('page_views');
$redis->incrby('user:42:score', 10);

// Очередь (список)
$redis->lpush('tasks', json_encode(['type' => 'email', 'to' => 'user@mail.com'], JSON_UNESCAPED_UNICODE));
$task = $redis->rpop('tasks');

// Set (уникальные значения)
$redis->sadd('online_users', 42);
$redis->sadd('online_users', 43);
$online = $redis->scard('online_users');  // 2
```

### Ключевые выводы
- APCu: простой, в памяти, для одного сервера
- Redis: распределённый, функции (счётчики, очереди, sets)
- Всегда устанавливайте TTL (time to live)
- Стратегия: Cache-Aside (сначала кэш, потом БД)
- Не кэшируйте всё — только то, что дорого вычислять
MARKER,
        ],
        [
            'title' => '14.3 Работа с изображениями: GD, Imagick, Intervention',
            'slug' => 'php-14-3-images',
            'type' => 'text',
            'sort_order' => 62,
            'is_free' => false,
            'content' => <<<'MARKER'
## Работа с изображениями

### GD — встроенная библиотека

```php
// Создание миниатюры
function createThumbnail(string $source, string $dest, int $maxWidth = 200): void {
    [$width, $height] = getimagesize($source);
    
    $ratio = $maxWidth / $width;
    $newWidth = $maxWidth;
    $newHeight = (int)($height * $ratio);
    
    $srcImage = imagecreatefromstring(file_get_contents($source));
    $dstImage = imagecreatetruecolor($newWidth, $newHeight);
    
    imagecopyresampled($dstImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
    
    imagewebp($dstImage, $dest, 80);  // WebP с качеством 80%
    
    imagedestroy($srcImage);
    imagedestroy($dstImage);
}

// Водяной знак
$img = imagecreatefromstring(file_get_contents('photo.jpg'));
$watermark = imagecreatefromstring(file_get_contents('logo.png'));

imagecopy($img, $watermark, 10, 10, 0, 0, imagesx($watermark), imagesy($watermark));
imagepng($img, 'watermarked.png');
imagedestroy($img);
```

### Intervention Image — удобная обёртка

```php
use Intervention\Image\ImageManager;

$manager = ImageManager::imagick();  // или gd()

$image = $manager->read('photo.jpg')
    ->resize(800, 600)
    ->greyscale()
    ->brightness(10)
    ->contrast(5)
    ->sharpen(3);

$image->save('processed.jpg', quality: 85);

// Миниатюра
$manager->read('photo.jpg')
    ->cover(200, 200)  // crop and resize
    ->save('thumb.jpg');
```

### Ключевые выводы
- GD: встроенная, нет зависимостей, базовые функции
- Imagick: расширенная (форматы, фильтры)
- Intervention: чистый API, работает с GD и Imagick
- Всегда конвертируйте загруженные изображения в WebP
- Проверяйте тип и размер перед обработкой
MARKER,
        ],
        // MODULE 14 QUIZ
        [
            'title' => '📝 Тест: Продвинутые темы',
            'slug' => 'quiz-php-14-advanced',
            'type' => 'quiz',
            'sort_order' => 63,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Продвинутые темы',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой HTTP-клиент рекомендуется для современных PHP проектов?', 'type' => 'single', 'options' => ['curl', 'Guzzle', 'file_get_contents', 'fopen'], 'correct_answer' => 1, 'explanation' => 'Guzzle — стандарт для HTTP-запросов.', 'xp' => 10],
                    ['question' => 'Какая функция Redis для кэша с TTL?', 'type' => 'single', 'options' => ['set', 'setex', 'get', 'expire'], 'correct_answer' => 1, 'explanation' => 'setex устанавливает значение с TTL.', 'xp' => 10],
                    ['question' => 'Что такое APCu?', 'type' => 'single', 'options' => ['База данных', 'Кэш в памяти PHP', 'HTTP-клиент', 'Шаблонизатор'], 'correct_answer' => 1, 'explanation' => 'APCu — Alternative PHP Cache, кэш в памяти.', 'xp' => 10],
                    ['question' => 'Какая библиотека для работы с изображениями с чистым API?', 'type' => 'single', 'options' => ['GD', 'Imagick', 'Intervention', 'ImageMagick'], 'correct_answer' => 2, 'explanation' => 'Intervention предоставляет удобный fluent API.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        // ===================== MODULE 15: ФИНАЛЬНЫЙ ПРОЕКТ (2 lessons) =====================
        [
            'title' => '15.1 Проектирование и архитектура приложения',
            'slug' => 'php-15-1-project',
            'type' => 'text',
            'sort_order' => 64,
            'is_free' => false,
            'content' => <<<'MARKER'
## Финальный проект: Блог с нуля

### Архитектура

```
blog/
├── public/
│   └── index.php          # точка входа
├── src/
│   ├── Controllers/       # обработчики
│   ├── Models/            # сущности
│   ├── Repositories/      # работа с БД
│   ├── Services/          # бизнес-логика
│   ├── Middleware/        # Auth, CSRF
│   └── Helpers/           # утилиты
├── templates/             # шаблоны (PHP как шаблонизатор)
├── config/                # конфигурация
├── migrations/            # SQL миграции
└── vendor/
```

### Файл конфигурации

```php
<?php
// config/app.php
return [
    'db' => [
        'dsn' => 'mysql:host=localhost;dbname=blog;charset=utf8mb4',
        'user' => 'root',
        'pass' => '',
    ],
    'app' => [
        'name' => 'PHP Blog',
        'debug' => true,
        'url' => 'http://localhost:8000',
    ],
    'pagination' => [
        'per_page' => 10,
    ],
];
```

### DI Container (простой)

```php
class Container {
    private array $bindings = [];
    private array $instances = [];

    public function set(string $id, callable $factory): void {
        $this->bindings[$id] = $factory;
    }

    public function get(string $id): mixed {
        if (!isset($this->instances[$id])) {
            $this->instances[$id] = ($this->bindings[$id])($this);
        }
        return $this->instances[$id];
    }
}
```

### Ключевые выводы
- Разделение на слои: Controller → Service → Repository
- DI контейнер для управления зависимостями
- Конфигурация в отдельном файле
- Шаблоны отдельно от логики
- Git + Composer + PHPUnit с самого начала
MARKER,
        ],
        [
            'title' => '15.2 Реализация блога: CRUD, Auth, Маршрутизация',
            'slug' => 'php-15-2-blog-impl',
            'type' => 'text',
            'sort_order' => 65,
            'is_free' => false,
            'content' => <<<'MARKER'
## Реализация блога

### Простой роутер

```php
class Router {
    private array $routes = [];

    public function get(string $path, callable $handler): void {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, callable $handler): void {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $method, string $uri): void {
        $path = parse_url($uri, PHP_URL_PATH);
        
        foreach ($this->routes[$method] ?? [] as $route => $handler) {
            $pattern = preg_replace('/\{id\}/', '(\d+)', $route);
            if (preg_match("#^$pattern$#", $path, $matches)) {
                array_shift($matches);
                echo $handler(...$matches);
                return;
            }
        }
        
        http_response_code(404);
        echo '404 Not Found';
    }
}

// Использование
$router = new Router();
$router->get('/', fn() => render('home'));
$router->get('/posts', fn() => $postController->index());
$router->get('/posts/{id}', fn(int $id) => $postController->show($id));
$router->post('/posts', fn() => $postController->store());

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
```

### Шаблонизация

```php
// templates/layout.php
?>
<!DOCTYPE html>
<html>
<head><title><?= $title ?></title></head>
<body>
    <header><!-- nav --></header>
    <main><?= $content ?></main>
    <footer>&copy; 2026</footer>
</body>
</html>
<?php

function render(string $view, array $data = []): string {
    extract($data);
    ob_start();
    require "templates/$view.php";
    return ob_get_clean();
}
```

### Auth middleware

```php
class AuthMiddleware {
    public function handle(): void {
        if (empty($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }
}
```

### Поздравляю! 🎉

Вы прошли полный курс PHP: от установки до создания полноценного приложения. Вы изучили:
- Основы: переменные, типы, операторы, циклы
- Строки: манипуляции, Unicode, регулярки
- Массивы: функции высшего порядка, сортировка
- Функции: замыкания, генераторы, мемоизация
- Файлы: потоки, загрузка, директории
- HTTP: формы, сессии, API
- ООП: классы, наследование, интерфейсы, трейты
- SOLID и паттерны проектирования
- MySQL и PDO: CRUD, транзакции, JOIN
- Безопасность: SQL-инъекции, XSS, CSRF
- Composer и PSR стандарты
- Тестирование: PHPUnit, TDD
- Продвинутые темы: Guzzle, Redis, GD

Продолжайте практиковаться! 💪
MARKER,
        ],
        // ФИНАЛЬНЫЙ ТЕСТ
        [
            'title' => '📝 Финальный тест: PHP от нуля до PRO',
            'slug' => 'quiz-php-final',
            'type' => 'quiz',
            'sort_order' => 66,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Финальный тест: PHP от нуля до PRO',
                'passing_score' => 80,
                'questions' => [
                    ['question' => 'Что безопаснее: == или ===?', 'type' => 'single', 'options' => ['==', '===', 'Оба одинаково', 'Никакой'], 'correct_answer' => 1, 'explanation' => '=== проверяет и значение, и тип без приведения.', 'xp' => 10],
                    ['question' => 'Какая функция хеширует пароли?', 'type' => 'single', 'options' => ['md5()', 'sha1()', 'password_hash()', 'base64_encode()'], 'correct_answer' => 2, 'explanation' => 'password_hash — современная безопасная функция.', 'xp' => 10],
                    ['question' => 'Что такое prepared statements?', 'type' => 'single', 'options' => ['SQL-запросы с параметрами', 'Подготовленные SQL', 'Шаблоны запросов', 'Все выше'], 'correct_answer' => 0, 'explanation' => 'Prepared statements — запросы с параметрами, защита от SQL-инъекций.', 'xp' => 15],
                    ['question' => 'Какой принцип SOLID означает единую ответственность?', 'type' => 'single', 'options' => ['S', 'O', 'L', 'I'], 'correct_answer' => 0, 'explanation' => 'S — Single Responsibility: один класс = одна причина для изменения.', 'xp' => 10],
                    ['question' => 'Что такое автозагрузка PSR-4?', 'type' => 'single', 'options' => ['Автоматическая загрузка классов', 'Загрузка файлов', 'Кэширование', 'Оптимизация'], 'correct_answer' => 0, 'explanation' => 'PSR-4 автоматически загружает классы по namespace.', 'xp' => 15],
                    ['question' => 'Что возвращает match() в PHP 8?', 'type' => 'single', 'options' => ['void', 'значение', 'null', 'массив'], 'correct_answer' => 1, 'explanation' => 'match — выражение, возвращает значение.', 'xp' => 10],
                    ['question' => 'Как защититься от XSS?', 'type' => 'single', 'options' => ['htmlspecialchars()', 'strip_tags()', 'urlencode()', 'addslashes()'], 'correct_answer' => 0, 'explanation' => 'htmlspecialchars экранирует HTML-символы.', 'xp' => 10],
                    ['question' => 'Что такое Dependency Injection?', 'type' => 'single', 'options' => ['Инъекция SQL', 'Внедрение зависимостей', 'Зависимость от БД', 'Тип данных'], 'correct_answer' => 1, 'explanation' => 'DI — передача зависимостей извне в класс.', 'xp' => 20],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
    ],
];
