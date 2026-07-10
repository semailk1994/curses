<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 3,
        'title' => 'C# .NET: от Junior до Professional',
        'slug' => 'csharp-dotnet-junior-to-pro',
        'description' => 'Полный курс по C# и .NET: 10 модулей, 60+ уроков, тесты и практика. От основ синтаксиса до Clean Architecture, Entity Framework, ASP.NET Core, SignalR, CQRS, и финального проекта — Task Manager API.',
        'full_description' => <<<'C_DATA'
## О курсе

C# — один из самых мощных и востребованных языков программирования. На нём работают тысячи enterprise-приложений, игры на Unity, веб-сервисы на ASP.NET Core, мобильные приложения на Xamarin/MAUI и десктопные приложения на WPF/WinForms.

### Почему C#?

| Критерий | C# | Java | TypeScript |
|----------|-----|------|------------|
| Производительность | Высокая (AOT/NativeAOT) | Средняя | Интерпретируемый |
| Синтаксис | Современный (records, pattern matching) | Консервативный | Динамический |
| Экосистема | .NET 8, NuGet, Azure | Maven, Spring | npm, Node.js |
| Платформы | Web, Desktop, Mobile, Games, IoT | Web, Android | Web, Server |
| Зарплата ($) | 2500-7000 | 2000-6000 | 2000-5500 |
| Индекс TIOBE | #5 | #4 | #7 |

### Программа курса

**Модуль 1**: Основы C# и .NET (6 уроков)
**Модуль 2**: ООП в C# (6 уроков)
**Модуль 3**: Продвинутый C# (6 уроков)
**Модуль 4**: Entity Framework Core (5 уроков)
**Модуль 5**: ASP.NET Core Web API (6 уроков)
**Модуль 6**: Базы данных и Dapper (4 урока)
**Модуль 7**: Продвинутый ASP.NET Core (6 уроков)
**Модуль 8**: Тестирование (5 уроков)
**Модуль 9**: Архитектура и паттерны (5 уроков)
**Модуль 10**: Финальный проект — Task Manager API (6 уроков)
C_DATA,
        'level' => 'intermediate',
        'language' => 'ru',
        'price' => 99.99,
        'subscription_required' => false,
        'duration' => 30000,
        'lessons_count' => 60,
        'rating' => 4.9,
        'students_count' => 2105,
        'reviews_count' => 278,
        'featured' => true,
        'featured_image' => '/curses/C.png',
        'status' => 'published',
        'published_at' => 'now',
        'requirements' => json_encode([
            'Базовое понимание программирования (переменные, циклы, функции)',
            'Компьютер с Windows/macOS/Linux',
            'VS Code или Visual Studio 2022',
            '.NET 8 SDK (бесплатно)',
            'Желание учиться каждый день',
        ], JSON_UNESCAPED_UNICODE),
        'what_you_will_learn' => json_encode([
            'C# 12: records, pattern matching, primary constructors, collection expressions',
            'ООП: классы, наследование, интерфейсы, generics, extension methods',
            'LINQ: Language Integrated Query — фильтры, проекции, группировки',
            'Async/Await: Task, Parallel LINQ, асинхронные потоки',
            'Entity Framework Core: code-first, миграции, отношения, оптимизация',
            'ASP.NET Core: Controllers, Middleware, DI, JWT, SignalR',
            'Dapper: микро-ORM для высокопроизводительных запросов',
            'Чистая архитектура: CQRS, MediatR, Repository Pattern',
            'Тестирование: xUnit, Moq, FluentAssertions, Testcontainers',
            'Docker: контейнеризация .NET приложений',
            'CI/CD: GitHub Actions для .NET, деплой в Azure/Docker',
        ], JSON_UNESCAPED_UNICODE),
        'target_audience' => json_encode([
            'Начинающие разработчики, желающие изучить C# с нуля',
            'Java/JavaScript разработчики для перехода в .NET',
            'Junior .NET разработчики для систематизации знаний',
            'Unity-разработчики для изучения backend на C#',
            'Все, кто хочет создавать enterprise-приложения',
        ], JSON_UNESCAPED_UNICODE),
        'technologies' => ['csharp', 'mysql', 'docker', 'git'],
    ],

    'lessons' => [
        // ===================== MODULE 1: ОСНОВЫ C# (6 lessons + quiz) =====================
        [
            'title' => '1.1 Введение в C# и .NET',
            'slug' => 'csharp-1-1-vvedenie',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'C_DATA'
## Введение в C# и платформу .NET

### Что такое C#?

C# — современный объектно-ориентированный язык программирования, созданный Microsoft в 2000 году (ведущий разработчик — Anders Hejlsberg). Название происходит от музыкальной ноты C# (до-диез).

### История версий

| Версия | Год | Ключевые фичи |
|--------|-----|---------------|
| C# 1.0 | 2002 | Managed code, classes |
| C# 2.0 | 2005 | Generics, nullable types |
| C# 3.0 | 2007 | LINQ, lambda expressions |
| C# 4.0 | 2010 | Dynamic binding, named args |
| C# 5.0 | 2012 | Async/await |
| C# 6.0 | 2015 | String interpolation, null-conditional |
| C# 7.0 | 2017 | Pattern matching, tuples |
| C# 8.0 | 2019 | Nullable reference types, async streams |
| C# 9.0 | 2020 | Records, init-only setters |
| C# 10 | 2021 | Global usings, file-scoped namespaces |
| C# 11 | 2022 | Required members, raw string literals |
| C# 12 | 2023 | Primary constructors, collection expressions |

### .NET Architecture

```
           ┌─────────────────────────────┐
           │        Your Application      │
           ├─────────────────────────────┤
           │  ASP.NET Core  │  WinForms   │
           │  MAUI │ Blazor │  WPF │ Game │
           ├─────────────────────────────┤
           │     .NET Runtime (CoreCLR)   │
           │   JIT/AOT │ GC │ Threading   │
           ├─────────────────────────────┤
           │  Base Class Library (BCL)    │
           │  Collections, LINQ, IO, Http │
           ├─────────────────────────────┤
           │       Operating System       │
           └─────────────────────────────┘
```

### Установка .NET SDK

```bash
# Проверка установки
dotnet --version
dotnet --list-sdks

# Создание нового проекта
dotnet new console -n MyApp
dotnet new webapi -n MyApi
dotnet new blazorwasm -n MyBlazor

# Запуск
dotnet run
dotnet build
dotnet test
```

### Первая программа

```csharp
// Program.cs — C# 12 top-level statements
using System;

Console.WriteLine("Hello, C#!");

string name = "Мир";
int year = DateTime.Now.Year;

Console.WriteLine($"Привет, {name}! Сейчас {year} год.");

// Типы данных
int age = 25;
double price = 99.99;
bool isActive = true;
string message = "Обучение C#";
char grade = 'A';

// Вывод
Console.WriteLine($"Возраст: {age}, Цена: {price:C}, Активен: {isActive}");
```

### Ключевые выводы
- C# — мультипарадигмальный язык (ООП, функциональный, асинхронный)
- .NET — кросс-платформенная среда (Windows, Linux, macOS)
- `dotnet new` создаёт проекты, `dotnet run` запускает
- C# 12 — последняя стабильная версия
- Top-level statements — минимальный код для Program.cs
### 🏠 Домашнее задание

1. **Установите .NET SDK** — скачайте .NET 8 SDK и проверьте: dotnet --version
2. **Создайте проект** — выполните dotnet new console -n MyApp и dotnet run
3. **Измените программу** — добавьте вывод вашего имени и текущего года
4. **Top-level statements** — используйте var, интерполяцию строк $ и разные типы данных

📤 **Формат сдачи**: Скриншот работы dotnet run с вашим кодом.

C_DATA,
        ],
        [
            'title' => '1.2 Переменные, типы данных и приведение',
            'slug' => 'csharp-1-2-types',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'C_DATA'
## Переменные, типы данных и приведение

### Система типов C#

```csharp
// === Встроенные типы (value types) ===
int age = 25;                       // 32-bit integer
long big = 1_000_000_000L;          // 64-bit integer
float pi = 3.14f;                   // 32-bit float (нужен суффикс f)
double precise = 3.1415926535;      // 64-bit float
decimal price = 99.99m;             // 128-bit decimal (деньги!)
bool isDone = true;                 // true/false
char letter = 'A';                  // Unicode символ (2 байта)
byte b = 255;                       // 0-255
short s = 32000;                    // 16-bit integer

// === Ссылочные типы (reference types) ===
string name = "C#";                 // неизменяемая строка
object obj = 42;                    // базовый тип (boxing!)
dynamic dyn = "можно любой тип";    // dynamic (runtime typing)

// === var — неявная типизация ===
var number = 42;                    // int
var text = "Hello";                 // string
var items = new List<int>();        // List<int>

// === default — значение по умолчанию ===
int defaultInt = default;           // 0
bool defaultBool = default;         // false
string defaultString = default;     // null
```

### Nullable типы

```csharp
// Nullable value types (int?)
int? maybeNumber = null;
if (maybeNumber.HasValue) {
    Console.WriteLine(maybeNumber.Value);
}

// Null-coalescing операторы
int result = maybeNumber ?? -1;          // ?? — если null, то -1
int result2 = maybeNumber ?? throw new ArgumentNullException();

// Null-conditional operator
string? str = null;
int? length = str?.Length;              // null (не выбрасывает исключение)

// Null-forgiving operator (!) — "я знаю, что не null"
string notNull = str!;
```

### Приведение типов

```csharp
// === Явное (explicit cast) ===
double d = 3.14;
int i = (int)d;                         // 3 (потеря дробной части)

// === Неявное (implicit cast) ===
int intVal = 100;
long longVal = intVal;                  // int -> long (безопасно)

// === Convert — безопасное преобразование ===
int parsed = Convert.ToInt32("123");
double pi = Convert.ToDouble("3.14159");

// === Parse/TryParse — разбор строк ===
bool success = int.TryParse("abc", out int result);
if (success) Console.WriteLine(result);

int parsed2 = int.Parse("456");         // выбрасывает исключение при ошибке

// === as/is — безопасное приведение ссылочных типов ===
object obj = "Hello";
if (obj is string text) {
    Console.WriteLine(text.Length);     // pattern matching
}

string? s = obj as string;             // null если нельзя привести
```

### Практическое задание

```csharp
Console.Write("Введите цену: ");
string? input = Console.ReadLine();

if (decimal.TryParse(input, out decimal price)) {
    decimal withTax = price * 1.20m;
    Console.WriteLine($"Цена с НДС: {withTax:C}");
} else {
    Console.WriteLine("Неверный формат цены");
}
```

### Ключевые выводы
- Value types (int, double, bool) vs Reference types (string, object)
- Nullable `T?` для значений, которые могут быть null
- `??`, `?.`, `??=` для безопасной работы с null
- `is` pattern matching — безопасное приведение
- `TryParse` — безопасный разбор строк (без исключений)
- `decimal` для денежных расчётов (не float/double!)
### 🏠 Домашнее задание

1. **Все типы** — объявите переменную каждого встроенного типа (int, long, float, double, decimal, bool, char)
2. **Конвертация** — преобразуйте строку "123.45" в decimal, int и double, обработайте ошибки
3. **Nullable** — используйте int? и продемонстрируйте работу с ?? и ?.
4. **TryParse** — создайте цикл, который просит ввести число, пока пользователь не введёт корректное значение

📤 **Формат сдачи**: Файл `Program.cs` со всеми примерами.

C_DATA,
        ],
        [
            'title' => '1.3 Операторы, условия и switch',
            'slug' => 'csharp-1-3-operators',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'C_DATA'
## Операторы, условия и switch

### Арифметические операторы

```csharp
int a = 10;
int b = 3;

Console.WriteLine(a + b);   // 13
Console.WriteLine(a - b);   // 7
Console.WriteLine(a * b);   // 30
Console.WriteLine(a / b);   // 3 (целочисленное деление!)
Console.WriteLine(a % b);   // 1 (остаток)
Console.WriteLine(Math.Pow(2, 8)); // 256

// Деление с плавающей точкой
Console.WriteLine(10 / 3);       // 3 (int!)
Console.WriteLine(10 / 3.0);     // 3.333...
Console.WriteLine(10m / 3m);     // 3.333333333333333... (decimal)
```

### Операторы сравнения

```csharp
int x = 5, y = 10;

bool result = x == y;      // false
result = x != y;           // true
result = x < y;            // true
result = x > y;            // false
result = x <= y;           // true
result = x >= y;           // false

// == vs Equals для строк
string s1 = "hello";
string s2 = "hello";
Console.WriteLine(s1 == s2);       // true (сравнение по значению)
Console.WriteLine(s1.Equals(s2));  // true
```

### Логические операторы

```csharp
bool a = true, b = false;

Console.WriteLine(a && b);    // false — AND (ленивый)
Console.WriteLine(a || b);    // true  — OR (ленивый)
Console.WriteLine(!a);        // false — NOT
Console.WriteLine(a ^ b);     // true  — XOR (исключающее ИЛИ)

// Ленивые вычисления (short-circuit)
bool result = GetTrue() || GetFalse();  // GetFalse не выполняется!
```

### Условные конструкции

```csharp
// if/else if/else
int score = 85;
string grade;

if (score >= 90) {
    grade = "Отлично";
} else if (score >= 75) {
    grade = "Хорошо";
} else if (score >= 50) {
    grade = "Удовлетворительно";
} else {
    grade = "Неудовлетворительно";
}

// Тернарный оператор
string status = score >= 50 ? "Сдал" : "Не сдал";

// switch expression (C# 8+)
grade = score switch {
    >= 90 => "Отлично",
    >= 75 => "Хорошо",
    >= 50 => "Удовлетворительно",
    _ => "Неудовлетворительно"     // default
};

// switch с кортежами
var result = (x, y) switch {
    ( > 0, > 0) => "Первый квадрант",
    ( < 0, > 0) => "Второй квадрант",
    ( < 0, < 0) => "Третий квадрант",
    ( > 0, < 0) => "Четвёртый квадрант",
    (0, 0) => "Начало координат",
    _ => "На оси"
};

// switch statement (классический)
switch (dayOfWeek) {
    case 1:
    case 2:
    case 3:
    case 4:
    case 5:
        Console.WriteLine("Будний день");
        break;
    case 6:
    case 7:
        Console.WriteLine("Выходной");
        break;
    default:
        Console.WriteLine("Неверный день");
        break;
}
```

### Практическое задание

```csharp
Console.Write("Введите возраст: ");
if (int.TryParse(Console.ReadLine(), out int age)) {
    string category = age switch {
        <= 12 => "Ребёнок",
        <= 17 => "Подросток",
        <= 64 => "Взрослый",
        _ => "Пенсионер"
    };
    Console.WriteLine($"Категория: {category}");
}
```

### Ключевые выводы
- `switch expression` (=>) возвращает значение, `switch statement` — нет
- Pattern matching в switch: `>= 90`, `> 0`, `(x, y) s`
- `_` — discard (wildcard) в pattern matching
- Тернарный оператор `?:` для коротких условий
- `&&` и `||` — ленивые (short-circuit) вычисления
### 🏠 Домашнее задание

1. **Калькулятор** — напишите калькулятор с базовыми операциями и обработкой деления на ноль
2. **Switch expression** — перепишите if/else для оценок на switch expression (C# 8+)
3. **Тернарный оператор** — используйте ?: для проверки чётности числа
4. **Pattern matching** — используйте switch с pattern matching для определения квадранта точки

📤 **Формат сдачи**: Файл `Program.cs` с кодом.

C_DATA,
        ],
        [
            'title' => '1.4 Циклы: for, foreach, while',
            'slug' => 'csharp-1-4-loops',
            'type' => 'text',
            'sort_order' => 3,
            'is_free' => true,
            'content' => <<<'C_DATA'
## Циклы: for, foreach, while

### for — когда известно количество

```csharp
// Классический for
for (int i = 0; i < 5; i++) {
    Console.WriteLine($"Квадрат {i} = {i * i}");
}

// Обратный отсчёт
for (int i = 10; i > 0; i--) {
    Console.Write($"{i}...");
}
Console.WriteLine("ПУСК!");

// С шагом 2
for (int i = 0; i <= 10; i += 2) {
    Console.Write($"{i} ");  // 0 2 4 6 8 10
}

// Вложенные циклы (таблица умножения)
for (int i = 1; i <= 10; i++) {
    for (int j = 1; j <= 10; j++) {
        Console.Write($"{i * j,4}");
    }
    Console.WriteLine();
}
```

### foreach — для коллекций

```csharp
// Массивы
int[] numbers = [1, 2, 3, 4, 5];  // C# 12 collection expression
foreach (int num in numbers) {
    Console.WriteLine(num);
}

// Списки
List<string> names = ["Иван", "Мария", "Пётр"];
foreach (string name in names) {
    Console.WriteLine($"Привет, {name}!");
}

// Словари
Dictionary<string, int> scores = new() {
    ["PHP"] = 95,
    ["C#"] = 92,
    ["JS"] = 88
};
foreach (KeyValuePair<string, int> pair in scores) {
    Console.WriteLine($"{pair.Key}: {pair.Value}");
}
// Или с декомпозицией
foreach (var (subject, score) in scores) {
    Console.WriteLine($"{subject}: {score}");
}
```

### while и do-while

```csharp
// while — проверка перед выполнением
int i = 0;
while (i < 5) {
    Console.WriteLine(i);
    i++;
}

// do-while — хотя бы один раз
int secret = 7;
int guess;
do {
    Console.Write("Угадай число (1-10): ");
    guess = int.Parse(Console.ReadLine() ?? "0");
    if (guess < secret) Console.WriteLine("Больше!");
    if (guess > secret) Console.WriteLine("Меньше!");
} while (guess != secret);
Console.WriteLine("Правильно!");

// Бесконечный цикл с break
int attempts = 0;
while (true) {
    attempts++;
    if (TrySomeOperation(out var result)) {
        Console.WriteLine($"Успех после {attempts} попыток");
        break;
    }
    if (attempts >= 10) {
        Console.WriteLine("Слишком много попыток");
        break;
    }
}
```

### Управление циклом

```csharp
// continue — пропустить итерацию
for (int i = 0; i < 10; i++) {
    if (i % 2 == 0) continue;
    Console.Write($"{i} ");  // 1 3 5 7 9
}

// break — выйти из цикла
for (int i = 0; i < 100; i++) {
    if (i > 5) break;
    Console.Write($"{i} ");  // 0 1 2 3 4 5
}
```

### LINQ вместо циклов

```csharp
int[] numbers = [1, 2, 3, 4, 5, 6];

// Только чётные
var even = numbers.Where(n => n % 2 == 0);

// Квадраты
var squares = numbers.Select(n => n * n);

// Сумма
var sum = numbers.Sum();

// Словарь: число -> квадрат
var dict = numbers.ToDictionary(n => n, n => n * n);
```

### Ключевые выводы
- `for` — когда знаете количество итераций
- `foreach` — для перебора коллекций (самый популярный)
- `while` — когда условие проверяется до выполнения
- `do-while` — гарантированно хотя бы одна итерация
- `break` — выход, `continue` — пропуск итерации
- LINQ заменяет 80% циклов (Where, Select, Sum)
### 🏠 Домашнее задание

1. **Таблица умножения** — выведите таблицу умножения 10x10 вложенными циклами
2. **Угадай число** — создайте игру "угадай число" с do-while
3. **foreach** — создайте список имён и выведите приветствие для каждого
4. **LINQ** — используйте Where и Select вместо циклов для фильтрации и преобразования

📤 **Формат сдачи**: Файл `Program.cs` с кодом.

C_DATA,
        ],
        [
            'title' => '1.5 Массивы, строки и коллекции',
            'slug' => 'csharp-1-5-collections',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Массивы, строки и коллекции

### Массивы

```csharp
// Одномерные массивы
int[] numbers = new int[5];             // [0, 0, 0, 0, 0]
int[] initialized = [1, 2, 3, 4, 5];  // C# 12 collection expression
int[] inferred = { 1, 2, 3 };          // старый синтаксис

// Доступ и изменение
numbers[0] = 10;
Console.WriteLine(numbers[0]);         // 10
Console.WriteLine(numbers.Length);      // 5

// Методы
Array.Sort(initialized);               // сортировка
Array.Reverse(initialized);            // обратный порядок
Array.IndexOf(initialized, 3);         // поиск индекса

// Многомерные (matrix)
int[,] matrix = {
    { 1, 2, 3 },
    { 4, 5, 6 }
};
Console.WriteLine(matrix[0, 1]);        // 2
Console.WriteLine(matrix.GetLength(0)); // 2 (строки)
Console.WriteLine(matrix.GetLength(1)); // 3 (колонки)

// Jagged array (зубчатый массив)
int[][] jagged = [
    [1, 2],
    [3, 4, 5],
    [6]
];
```

### Строки (string)

```csharp
// Интерполяция строк
string name = "Иван";
int age = 25;
string message = $"Меня зовут {name}, мне {age} лет";

// Raw string literals (C# 11+)
string json = """
    {
        "name": "Иван",
        "age": 25,
        "skills": ["C#", ".NET"]
    }
    """;

// Основные методы
string text = "Hello, World!";
text.Length;                            // 13
text.ToUpper();                         // "HELLO, WORLD!"
text.ToLower();                         // "hello, world!"
text.Contains("World");                 // true
text.StartsWith("Hello");               // true
text.EndsWith("!");                     // true
text.Replace("World", "C#");           // "Hello, C#!"
text.Substring(0, 5);                   // "Hello"
text.Split(", ");                       // ["Hello", "World!"]
text.Trim();                            // удаление пробелов

// StringBuilder для множественных конкатенаций
var sb = new StringBuilder();
for (int i = 0; i < 1000; i++) {
    sb.Append($"item{i}, ");
}
string result = sb.ToString();
```

### Коллекции

```csharp
// List<T> — динамический массив
List<int> list = [1, 2, 3];  // C# 12
list.Add(4);
list.AddRange([5, 6]);
list.Remove(3);
list.RemoveAt(0);
list.Sort();
var found = list.Find(x => x > 3);

// Dictionary<TKey, TValue> — словарь
Dictionary<string, int> ages = new() {
    ["Иван"] = 25,
    ["Мария"] = 30
};
ages.Add("Пётр", 28);
if (ages.TryGetValue("Иван", out int ivanAge)) {
    Console.WriteLine(ivanAge);
}

// HashSet<T> — уникальные элементы
HashSet<int> unique = [1, 2, 3, 3, 2, 1];  // {1, 2, 3}
unique.UnionWith([3, 4, 5]);               // {1, 2, 3, 4, 5}

// Queue<T> — очередь (FIFO)
Queue<string> queue = new();
queue.Enqueue("first");
queue.Enqueue("second");
var next = queue.Dequeue();  // "first"

// Stack<T> — стек (LIFO)
Stack<int> stack = new();
stack.Push(1);
stack.Push(2);
var top = stack.Pop();  // 2

// SortedDictionary / SortedList
SortedDictionary<string, int> sorted = new();
```

### Span<T> и Memory<T> (высокая производительность)

```csharp
// Span — безопасная работа с памятью без аллокаций
int[] array = [1, 2, 3, 4, 5];
Span<int> slice = array.AsSpan()[1..^1];  // {2, 3, 4}
slice[0] = 99;  // меняет исходный массив!
```

### Ключевые выводы
- Collection expressions `[...]` — C# 12
- `StringBuilder` для частой конкатенации
- Raw string literals `"""..."""` для JSON/XML
- `List<T>`, `Dictionary<K,V>`, `HashSet<T>` — основные коллекции
- `Queue<T>` (FIFO) и `Stack<T>` (LIFO)
- `Span<T>` для zero-allocation мемори
### 🏠 Домашнее задание

1. **Массивы** — создайте массив чисел, найдите min, max, sum, average
2. **List<T>** — создайте список, добавьте 5 элементов, удалите 2, отсортируйте
3. **Dictionary** — создайте телефонную книгу (имя → номер) с поиском по имени
4. **StringBuilder** — сравните производительность StringBuilder и обычной конкатенации строк

📤 **Формат сдачи**: Файл `Program.cs` со всеми коллекциями.

C_DATA,
        ],
        [
            'title' => '1.6 Методы, params, ref/out/in',
            'slug' => 'csharp-1-6-methods',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Методы: параметры и возвращаемые значения

### Объявление методов

```csharp
// Простой метод
int Add(int a, int b) => a + b;

// С типом возврата
string Greet(string name) {
    return $"Привет, {name}!";
}

// void — ничего не возвращает
void Log(string message) {
    Console.WriteLine($"[LOG] {message}");
}

// Expression-bodied members
bool IsEven(int n) => n % 2 == 0;
```

### Параметры

```csharp
// Параметры по умолчанию
void PrintMessage(string text, int repeat = 1, bool uppercase = false) {
    var message = uppercase ? text.ToUpper() : text;
    for (int i = 0; i < repeat; i++) Console.WriteLine(message);
}

// Named arguments
PrintMessage(text: "Привет", uppercase: true, repeat: 3);

// params — переменное количество
int Sum(params int[] numbers) => numbers.Sum();
Console.WriteLine(Sum(1, 2, 3, 4, 5));  // 15

// ref — передача по ссылке (для значимых типов)
void Double(ref int value) => value *= 2;
int x = 5;
Double(ref x);
Console.WriteLine(x);  // 10

// out — возврат нескольких значений
bool TryDivide(int a, int b, out int result) {
    if (b == 0) {
        result = 0;
        return false;
    }
    result = a / b;
    return true;
}

if (TryDivide(10, 3, out int quotient)) {
    Console.WriteLine(quotient);  // 3
}

// in — readonly reference (только чтение)
void Print(in int value) {
    Console.WriteLine(value);
    // value = 10;  // Ошибка компиляции!
}

// local functions — локальные функции
int Fibonacci(int n) {
    int Fib(int a, int b, int count) {
        if (count == 0) return a;
        return Fib(b, a + b, count - 1);
    }
    return Fib(0, 1, n);
}
```

### Ключевые выводы
- Named arguments для читаемости при многих параметрах
- `params` для переменного количества аргументов
- `ref` — передача по ссылке (изменяет оригинал)
- `out` — возврат дополнительного значения
- `in` — только чтение (без копирования)
- Local functions для инкапсуляции внутри метода
### 🏠 Домашнее задание

1. **Методы** — создайте методы для базовых математических операций
2. **ref/out** — используйте out для возврата нескольких значений (TryDivide)
3. **params** — создайте метод, принимающий любое количество чисел
4. **Локальные функции** — реализуйте рекурсивный факториал через локальную функцию

📤 **Формат сдачи**: Файл `Program.cs` с кодом.

C_DATA,
        ],

        // MODULE 1 QUIZ
        [
            'title' => '📝 Тест: Основы C#',
            'slug' => 'quiz-csharp-1-basics',
            'type' => 'quiz',
            'sort_order' => 6,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест: Основы C#',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой тип данных лучше для денег?', 'type' => 'single', 'options' => ['float', 'double', 'decimal', 'int'], 'correct_answer' => 2, 'explanation' => 'decimal — для точных денежных расчётов.', 'xp' => 10],
                    ['question' => 'Что делает оператор ??', 'type' => 'single', 'options' => ['Null-conditional', 'Null-coalescing', 'Тернарный', 'Логическое ИЛИ'], 'correct_answer' => 1, 'explanation' => '?? возвращает правое значение если левое null.', 'xp' => 10],
                    ['question' => 'Какой синтаксис у switch expression?', 'type' => 'single', 'options' => ['switch {}', '=> switch', 'switch {} => value', '=> switch выражение'], 'correct_answer' => 2, 'explanation' => 'switch expression: value switch { pattern => result, _ => default }', 'xp' => 15],
                    ['question' => 'Что такое collection expression в C# 12?', 'type' => 'single', 'options' => ['[]', '{}', 'new List<int>()', '[] { }'], 'correct_answer' => 0, 'explanation' => 'C# 12: int[] numbers = [1, 2, 3];', 'xp' => 15],
                    ['question' => 'Какой тип данных для nullable int?', 'type' => 'single', 'options' => ['int?', 'Nullable<int>', 'int? или Nullable<int>', 'int null'], 'correct_answer' => 2, 'explanation' => 'int? или Nullable<int> — оба варианта.', 'xp' => 10],
                    ['question' => 'Что возвращает TryParse при неудаче?', 'type' => 'single', 'options' => ['Исключение', 'false', 'null', '0'], 'correct_answer' => 1, 'explanation' => 'TryParse возвращает bool: true при успехе, false при ошибке.', 'xp' => 10],
                    ['question' => 'Какой StringBuilder важен для?', 'type' => 'single', 'options' => ['Поиска подстрок', 'Конкатенации много строк', 'Форматирования чисел', 'Сравнения строк'], 'correct_answer' => 1, 'explanation' => 'StringBuilder эффективнее string при частой конкатенации.', 'xp' => 10],
                    ['question' => 'Что такое Span<T>?', 'type' => 'single', 'options' => ['Новая коллекция', 'Zero-allocation slice', 'Тип строки', 'Асинхронный метод'], 'correct_answer' => 1, 'explanation' => 'Span<T> — безопасная работа с памятью без аллокаций.', 'xp' => 15],
                    ['question' => 'Какой метод создаёт проект .NET?', 'type' => 'single', 'options' => ['dotnet create', 'dotnet new', 'dotnet init', 'dotnet start'], 'correct_answer' => 1, 'explanation' => 'dotnet new console/webapi создаёт проект.', 'xp' => 5],
                    ['question' => 'Что делает оператор is?', 'type' => 'single', 'options' => ['Присваивает', 'Проверяет тип с pattern matching', 'Сравнивает ссылки', 'Приводит тип'], 'correct_answer' => 1, 'explanation' => 'is — pattern matching: if (obj is string s) { }', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 2: ООП В C# (6 lessons + quiz) =====================
        [
            'title' => '2.1 Классы, объекты и конструкторы',
            'slug' => 'csharp-2-1-classes',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Классы, объекты и конструкторы

### Создание класса

```csharp
// C# 12 — primary constructor
public class Product(string name, decimal price, int quantity = 0)
{
    // Properties
    public int Id { get; init; }        // init-only setter (C# 9+)
    public string Name { get; } = name;
    public decimal Price { get; set; } = price;
    public int Quantity { get; private set; } = quantity;

    // Computed property
    public decimal TotalValue => Price * Quantity;

    // Method
    public void AddStock(int amount)
    {
        if (amount <= 0)
            throw new ArgumentException("Amount must be positive");
        Quantity += amount;
    }

    // Static method
    public static Product CreateDefault(string name)
        => new(name, 0, 0);
}

// Использование
var product = new Product("Laptop", 999.99m, 5)
{
    Id = 1  // init-only setter
};
Console.WriteLine(product.Name);        // Laptop
Console.WriteLine(product.TotalValue);  // 4999.95
product.AddStock(3);
Console.WriteLine(product.Quantity);    // 8
```

### Конструкторы

```csharp
// Без primary constructor
public class User
{
    public User() {}  // default constructor

    public User(string name) : this(name, 0) {}  // chaining

    public User(string name, int age)
    {
        Name = name;
        Age = age;
    }

    public string Name { get; set; }
    public int Age { get; set; }
}

// Static factory
public class Configuration
{
    private Configuration() {}  // private constructor

    public static Configuration FromFile(string path)
    {
        var config = new Configuration();
        // ... load from file
        return config;
    }
}
```

### Ключевые выводы
- Primary constructors (C# 12) — лаконичный синтаксис
- `init` — setter только при инициализации
- `{ get; private set; }` — контролируемый доступ
- Comouted properties (`=>`) — без backing field
- Constructor chaining — `this()`
- Static factory — `FromFile()`, `CreateDefault()`
### 🏠 Домашнее задание

1. **Класс Car** — создайте класс с полями Brand, Model, Year, Price
2. **Primary constructor** (C# 12) — используйте primary constructor для класса
3. **init** — используйте init-only сеттеры для обязательных полей
4. **Статический метод** — добавьте статический метод CreateDefault()

📤 **Формат сдачи**: Файл `Car.cs` с кодом класса.

C_DATA,
        ],
        [
            'title' => '2.2 Наследование и полиморфизм',
            'slug' => 'csharp-2-2-inheritance',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Наследование и полиморфизм

### Базовое наследование

```csharp
// Базовый класс
public abstract class Animal(string name)
{
    public string Name { get; } = name;

    // Virtual — можно переопределить
    public virtual void MakeSound()
    {
        Console.WriteLine("Animal makes sound");
    }

    // Abstract — обязательно переопределить
    public abstract void Move();
}

// Производный класс
public class Dog(string name) : Animal(name)
{
    public override void MakeSound()
    {
        Console.WriteLine($"{Name} says: Woof!");
    }

    public override void Move()
    {
        Console.WriteLine($"{Name} runs on four legs");
    }
}

public class Bird(string name) : Animal(name)
{
    public override void MakeSound()
    {
        Console.WriteLine($"{Name} says: Chirp!");
    }

    public override void Move()
    {
        Console.WriteLine($"{Name} flies");
    }
}

// Полиморфизм
Animal[] animals = [new Dog("Rex"), new Bird("Tweety")];
foreach (var animal in animals) {
    animal.MakeSound();  // Woof! / Chirp!
    animal.Move();       // runs / flies
}
```

### Sealed классы и методы

```csharp
public class Base
{
    public virtual void Method() { }
}

public class Derived : Base
{
    public sealed override void Method()  // sealed — запрещает переопределение
    {
        base.Method();  // вызов базового метода
    }
}

// sealed class — запрещает наследование
public sealed class FinalClass { }
```

### Ключевые выводы
- `abstract` — базовый класс с неполной реализацией
- `virtual` — можно переопределить
- `override` — переопределение метода
- `sealed` — запрет наследования/переопределения
- Полиморфизм — работа с производными через базовый тип
- `base.Method()` — вызов базовой реализации
### 🏠 Домашнее задание

1. **Иерархия** — создайте абстрактный класс Employee и наследников Manager, Developer, Intern
2. **Виртуальные методы** — добавьте виртуальный метод CalculateSalary() с переопределением
3. **Полиморфизм** — создайте массив Employee и вызовите CalculateSalary() для каждого
4. **sealed** — создайте sealed класс FinalClass и попробуйте наследовать (должна быть ошибка)

📤 **Формат сдачи**: Файл с иерархией классов.

C_DATA,
        ],
        [
            'title' => '2.3 Интерфейсы и абстрактные классы',
            'slug' => 'csharp-2-3-interfaces',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Интерфейсы и абстрактные классы

### Интерфейсы

```csharp
// Интерфейс — контракт
public interface IRepository<T>
{
    Task<T?> GetByIdAsync(int id);
    Task<IReadOnlyList<T>> GetAllAsync();
    Task<T> AddAsync(T entity);
    Task UpdateAsync(T entity);
    Task DeleteAsync(int id);
}

// Реализация интерфейса
public class InMemoryRepository<T> : IRepository<T>
    where T : class, IEntity
{
    private readonly List<T> _items = [];

    public Task<T?> GetByIdAsync(int id)
    {
        var item = _items.FirstOrDefault(x => x.Id == id);
        return Task.FromResult(item);
    }

    public Task<IReadOnlyList<T>> GetAllAsync()
    {
        return Task.FromResult<IReadOnlyList<T>>(_items.ToList());
    }

    public Task<T> AddAsync(T entity)
    {
        _items.Add(entity);
        return Task.FromResult(entity);
    }

    public Task UpdateAsync(T entity)
    {
        var index = _items.FindIndex(x => x.Id == entity.Id);
        if (index >= 0) _items[index] = entity;
        return Task.CompletedTask;
    }

    public Task DeleteAsync(int id)
    {
        _items.RemoveAll(x => x.Id == id);
        return Task.CompletedTask;
    }
}

// Default interface methods (C# 8+)
public interface ILogger
{
    void Log(string message);
    void LogError(string message) => Log($"[ERROR] {message}");  // default
}

// Multiple inheritance
public interface ISerializable { string Serialize(); }
public interface IValidatable { bool IsValid { get; }

public class Document : ISerializable, IValidatable
{
    public string Serialize() => System.Text.Json.JsonSerializer.Serialize(this);
    public bool IsValid => !string.IsNullOrEmpty(Title);
    public string Title { get; set; } = "";
}
```

### Abstract vs Interface

| Критерий | Abstract Class | Interface |
|----------|---------------|-----------|
| Множественное наследование | Нет | Да |
| Состояние (поля) | Да | Нет (C# 8+ partial) |
| Конструкторы | Да | Нет |
| Модификаторы доступа | Все | Публичные (C# 8+ default) |
| Когда использовать | Общая логика + состояние | Только контракт |

### Ключевые выводы
- Интерфейс — это контракт (что должен делать класс)
- `IRepository<T>` — типичный паттерн для доступа к данным
- `where T : class` — ограничение generic
- Default interface methods — реализация по умолчанию (C# 8+)
- Класс может реализовать много интерфейсов
- Интерфейсы — основа DI и тестирования
### 🏠 Домашнее задание

1. **IRepository<T>** — создайте интерфейс IRepository<T> и реализуйте его
2. **Множественное наследование** — реализуйте два интерфейса в одном классе
3. **Default methods** — добавьте метод по умолчанию в интерфейс
4. **Generic constraints** — добавьте ограничение where T : class, new()

📤 **Формат сдачи**: Файл с интерфейсами и реализацией.

C_DATA,
        ],
        [
            'title' => '2.4 Records, Structs и Nullable',
            'slug' => 'csharp-2-4-records',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Records, Structs и Nullable Reference Types

### Records (C# 9+)

```csharp
// Record — value-based equality, immutable
public record Person(string FirstName, string LastName, int Age);

// Record с изменяемыми свойствами
public record Product
{
    public required string Name { get; init; }
    public decimal Price { get; init; }
    public int Quantity { get; set; }
}

// Record struct (C# 10+)
public readonly record struct Point(int X, int Y);

// Positional records — primary constructor
var person1 = new Person("Иван", "Петров", 25);
var person2 = person1 with { Age = 26 };  // non-destructive mutation

Console.WriteLine(person1 == person2);     // false (value equality)
Console.WriteLine(person1 with { Age = 25 } == person1);  // true

// Деструктуризация
var (first, last, age) = person1;
Console.WriteLine($"{first} {last}, {age} лет");
```

### Structs

```csharp
// Struct — value type (на стеке)
public struct Money
{
    public decimal Amount { get; }
    public string Currency { get; }

    public Money(decimal amount, string currency)
    {
        Amount = amount;
        Currency = currency;
    }

    public readonly string Formatted => $"{Currency} {Amount:F2}";
}

// Readonly struct
public readonly struct Temperature
{
    public double Celsius { get; }
    public double Fahrenheit => Celsius * 9 / 5 + 32;

    public Temperature(double celsius) => Celsius = celsius;
}

// ref struct (на стеке, не может быть в heap)
public ref struct SpanWrapper
{
    private readonly Span<byte> _span;
    public SpanWrapper(Span<byte> span) => _span = span;
}
```

### Nullable Reference Types (C# 8+)

```csharp
#nullable enable  // включаем в файле или в проекте

public class Customer
{
    public int Id { get; set; }
    public string Name { get; set; } = "";       // non-nullable
    public string? MiddleName { get; set; }      // nullable
    public Address? ShippingAddress { get; set; } // nullable
}

// Анализ null — компилятор предупреждает!
Customer customer = new();
string name = customer.Name;             // OK
string? middle = customer.MiddleName;    // OK (nullable)
string address = customer.ShippingAddress?.City ?? "Unknown";  // OK
```

### Ключевые выводы
- Records — value equality, `with` mutation, деструктуризация
- Structs — value types (стек), для маленьких immutable данных
- `readonly record struct` — максимальная производительность
- Nullable reference types — защита от NullReferenceException
- `required` — обязательные свойства при инициализации
### 🏠 Домашнее задание

1. **Record Person** — создайте record Person с именем, возрастом и email
2. **with** — создайте копию с изменённым возрастом через with
3. **Деструктуризация** — разложите record на отдельные переменные
4. **Record struct** — создайте readonly record struct Point

📤 **Формат сдачи**: Файл `Records.cs` с кодом.

C_DATA,
        ],
        [
            'title' => '2.5 Generics и коллекции',
            'slug' => 'csharp-2-5-generics',
            'type' => 'text',
            'sort_order' => 11,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Generics — обобщённые типы

### Generic классы

```csharp
// Generic class
public class Result<T>
{
    public bool IsSuccess { get; }
    public T? Data { get; }
    public string? Error { get; }

    private Result(bool success, T? data, string? error)
    {
        IsSuccess = success;
        Data = data;
        Error = error;
    }

    public static Result<T> Success(T data) => new(true, data, null);
    public static Result<T> Failure(string error) => new(false, default, error);
}

// Использование
var success = Result<int>.Success(42);
var failure = Result<string>.Failure("Ошибка!");

// Generic constraints
public class Repository<T> where T : class, IEntity, new()
{
    public T Create() => new T();  // new() constraint
}
```

### Generic методы

```csharp
// Generic method
public T? FindMax<T>(IEnumerable<T> items) where T : IComparable<T>
{
    return items.Max();
}

// Generic с делегатом
public TResult Process<TInput, TResult>(
    TInput input,
    Func<TInput, TResult> processor)
{
    return processor(input);
}

// Generic extensions
public static class Extensions
{
    public static T? GetOrNull<T>(this List<T> list, int index)
        where T : class
    {
        return index >= 0 && index < list.Count ? list[index] : null;
    }
}
```

### Covariance и Contravariance

```csharp
// Covariance (out) — IEnumerable<Dog> as IEnumerable<Animal>
IEnumerable<Dog> dogs = new List<Dog>();
IEnumerable<Animal> animals = dogs;  // OK — covariant

// Contravariance (in) — Action<Animal> as Action<Dog>
Action<Animal> animalAction = (a) => a.Move();
Action<Dog> dogAction = animalAction;  // OK — contravariant

// Свой generic с variance
public interface IReadOnlyRepository<out T> { T? Get(int id); }
public interface IWriteOnlyRepository<in T> { void Add(T item); }
```

### Ключевые выводы
- Generics — типы как параметры (без боксинга)
- `where T : class, IEntity, new()` — ограничения
- Covariance `out` — только возвращаемые значения
- Contravariance `in` — только параметры
- Generic методы — `TResult? FindMax<T>(IEnumerable<T>)`
- Result<T> — типичный паттерн в современном C#
### 🏠 Домашнее задание

1. **Result<T>** — создайте generic-класс Result<T> с Success и Failure
2. **Generic метод** — создайте метод, принимающий IEnumerable<T> и возвращающий T?
3. **Ограничения** — добавьте where T : IComparable<T> для поиска максимума
4. **Covariance** — продемонстрируйте IEnumerable<Dog> как IEnumerable<Animal>

📤 **Формат сдачи**: Файл `Generics.cs` с кодом.

C_DATA,
        ],
        [
            'title' => '2.6 Extension Methods и Partial Classes',
            'slug' => 'csharp-2-6-extensions',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Extension Methods и Partial Classes

### Extension Methods

```csharp
// Extension methods — добавление методов к существующим типам
public static class StringExtensions
{
    public static bool IsEmail(this string str)
        => str.Contains('@') && str.Contains('.');

    public static string Truncate(this string str, int maxLength)
        => str.Length <= maxLength ? str : str[..maxLength] + "...";
}

public static class EnumerableExtensions
{
    public static IEnumerable<T> Paginate<T>(
        this IEnumerable<T> source, int page, int pageSize)
        => source.Skip((page - 1) * pageSize).Take(pageSize);

    public static void ForEach<T>(
        this IEnumerable<T> source, Action<T> action)
    {
        foreach (var item in source) action(item);
    }
}

// Использование
string email = "user@example.com";
Console.WriteLine(email.IsEmail());  // true
Console.WriteLine("Hello, World!".Truncate(8));  // "Hello..."

var items = Enumerable.Range(1, 100);
var page2 = items.Paginate(2, 10);  // 11-20
```

### Partial Classes

```csharp
// Файл 1: Product.cs
public partial class Product
{
    public int Id { get; set; }
    public string Name { get; set; }
    public decimal Price { get; set; }
}

// Файл 2: Product.Validation.cs
public partial class Product
{
    public bool IsValid()
        => !string.IsNullOrEmpty(Name) && Price > 0;

    public partial void OnPriceChanged();  // partial method
}

// Partial methods (C# 9+)
public partial class Product
{
    public partial void OnPriceChanged()
    {
        Console.WriteLine($"Price changed to {Price}");
    }
}
```

### Ключевые выводы
- Extension methods — `this` перед первым параметром
- LINQ — это extension methods на IEnumerable<T>
- Partial classes — разделение класса на файлы
- Partial methods — объявление + реализация в разных файлах
- Extension должны быть в static class
### 🏠 Домашнее задание

1. **String extensions** — добавьте методы IsEmail(), IsPhone(), Truncate() для string
2. **Enumerable extensions** — создайте Paginate<T>() для IEnumerable
3. **Int extensions** — добавьте IsEven(), IsPrime() для int
4. **Partial class** — разделите класс на два файла (поля и методы)

📤 **Формат сдачи**: Файлы с extension-методами.

C_DATA,
        ],

        // MODULE 2 QUIZ
        [
            'title' => '📝 Тест: ООП в C#',
            'slug' => 'quiz-csharp-2-oop',
            'type' => 'quiz',
            'sort_order' => 13,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: ООП в C#',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое record в C#?', 'type' => 'single', 'options' => ['Класс с value equality', 'Структура', 'Интерфейс', 'Атрибут'], 'correct_answer' => 0, 'explanation' => 'Record — reference type с value-based equality.', 'xp' => 10],
                    ['question' => 'Что делает оператор with?', 'type' => 'single', 'options' => ['Клонирует', 'Изменяет record', 'Неразрушающая мутация', 'Удаляет'], 'correct_answer' => 2, 'explanation' => 'with создаёт новый record с изменениями.', 'xp' => 10],
                    ['question' => 'Какое ограничение для nullable reference types?', 'type' => 'single', 'options' => ['#nullable enable', 'C# 9+', 'Глобально в проекте', 'Все ответы верны'], 'correct_answer' => 3, 'explanation' => 'Можно включить в файле, проекте или глобально.', 'xp' => 10],
                    ['question' => 'Что такое covariant (out)?', 'type' => 'single', 'options' => ['Принимает производные', 'Возвращает производные', 'Только один тип', 'Запрет наследования'], 'correct_answer' => 1, 'explanation' => 'Covariance — IEnumerable<Dog> как IEnumerable<Animal>.', 'xp' => 15],
                    ['question' => 'Какой ключ для обязательного свойства?', 'type' => 'single', 'options' => ['required', 'mandatory', 'must', 'obligatory'], 'correct_answer' => 0, 'explanation' => 'required (C# 11) — обязательное свойство при инициализации.', 'xp' => 15],
                    ['question' => 'Что такое extension method?', 'type' => 'single', 'options' => ['Метод класса', 'Статический метод с this', 'Метод интерфейса', 'Виртуальный метод'], 'correct_answer' => 1, 'explanation' => 'Extension — static метод с this перед первым параметром.', 'xp' => 10],
                    ['question' => 'Где хранятся structs?', 'type' => 'single', 'options' => ['Heap', 'Stack', 'Register', 'Disk'], 'correct_answer' => 1, 'explanation' => 'Structs — value types, хранятся на стеке.', 'xp' => 10],
                    ['question' => 'Может ли класс реализовать два интерфейса?', 'type' => 'single', 'options' => ['Да', 'Нет', 'Только если один default', 'Только abstract'], 'correct_answer' => 0, 'explanation' => 'C# поддерживает множественную реализацию интерфейсов.', 'xp' => 5],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 3: ПРОДВИНУТЫЙ C# (6 lessons + quiz) =====================
        [
            'title' => '3.1 Делегаты и события',
            'slug' => 'csharp-3-1-delegates',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Делегаты и события

### Делегаты

```csharp
// Объявление делегата
public delegate void Logger(string message);

// Использование
Logger log = Console.WriteLine;
log("Hello!");  // вызов через делегат

// Multicast delegate
Logger logger = Console.WriteLine;
logger += msg => File.WriteAllText("log.txt", msg);
logger("Test");  // вызывает оба метода!

// Func и Action — встроенные делегаты
Func<int, int, int> add = (a, b) => a + b;
Action<string> print = Console.WriteLine;
Predicate<int> isEven = n => n % 2 == 0;
```

### События (events)

```csharp
// Издатель событий
public class OrderService
{
    // Событие
    public event EventHandler<OrderEventArgs>? OrderCreated;

    public void CreateOrder(Order order)
    {
        // ... бизнес-логика

        // Публикация события
        OrderCreated?.Invoke(this, new OrderEventArgs(order.Id));
    }
}

// Аргументы события
public class OrderEventArgs(int orderId) : EventArgs
{
    public int OrderId { get; } = orderId;
}

// Подписчик
var service = new OrderService();
service.OrderCreated += OnOrderCreated;
service.OrderCreated += (sender, args) =>
    Console.WriteLine($"Order {args.OrderId} created (lambda)");

void OnOrderCreated(object? sender, OrderEventArgs args)
{
    Console.WriteLine($"Order {args.OrderId} created!");
}
```

### Ключевые выводы
- Делегат — тип, представляющий метод
- `Func<T, TResult>`, `Action<T>`, `Predicate<T>` — встроенные делегаты
- Multicast delegates — цепочка методов
- Events — делегаты с protected invoke
- `?.Invoke()` — безопасный вызов события
- EventHandler<TEventArgs> — стандартный паттерн
### 🏠 Домашнее задание

1. **Делегат** — объявите свой делегат и используйте его
2. **Func/Action** — используйте встроенные делегаты Func<T, R> и Action<T>
3. **Multicast** — добавьте несколько методов в один делегат
4. **Событие** — создайте класс с event и подпишитесь на него

📤 **Формат сдачи**: Файл `Delegates.cs` с кодом.

C_DATA,
        ],
        [
            'title' => '3.2 LINQ — Language Integrated Query',
            'slug' => 'csharp-3-2-linq',
            'type' => 'text',
            'sort_order' => 15,
            'is_free' => false,
            'content' => <<<'C_DATA'
## LINQ — Language Integrated Query

### LINQ Methods (Fluent Syntax)

```csharp
List<Product> products = GetProducts();

// Where — фильтрация
var expensive = products.Where(p => p.Price > 1000);

// Select — проекция
var names = products.Select(p => p.Name);
var anonym = products.Select(p => new { p.Name, p.Price });

// OrderBy — сортировка
var sorted = products.OrderBy(p => p.Price)
                     .ThenByDescending(p => p.Name);

// GroupBy — группировка
var byCategory = products
    .GroupBy(p => p.Category)
    .Select(g => new {
        Category = g.Key,
        Count = g.Count(),
        Total = g.Sum(p => p.Price)
    });

// Aggregate — свёртка
var allNames = products.Aggregate("",
    (acc, p) => acc == "" ? p.Name : $"{acc}, {p.Name}");

// Take/Skip — пагинация
var page = products.Skip(10).Take(10);

// Any/All — проверка
bool hasExpensive = products.Any(p => p.Price > 10000);
bool allActive = products.All(p => p.IsActive);

// First/Last/Single
var first = products.First();
var last = products.LastOrDefault();
var exact = products.Single(p => p.Id == 5);  // ровно один

// Distinct/Union/Intersect
var categories1 = products.Select(p => p.Category).Distinct();
```

### LINQ Query Syntax

```csharp
// SQL-подобный синтаксис
var query = from p in products
            where p.Price > 100 && p.Quantity > 0
            orderby p.Price descending
            select p.Name;

// С группировкой
var grouped = from p in products
              group p by p.Category into g
              select new {
                  Category = g.Key,
                  Count = g.Count(),
                  TotalPrice = g.Sum(p => p.Price)
              };

// Join
var result = from p in products
             join c in categories on p.CategoryId equals c.Id
             select new { p.Name, Category = c.Name };
```

### LINQ Performance

```csharp
// Deferred execution
var query = products.Where(p => p.Price > 100);  // не выполняется!
var result = query.ToList();  // выполняется здесь

// Immediate execution
var count = products.Count();
var array = products.ToArray();
var list = products.ToList();
var dict = products.ToDictionary(p => p.Id);

// IQueryable vs IEnumerable
// IQueryable — SQL на стороне БД (EF Core)
// IEnumerable — в памяти
```

### Ключевые выводы
- LINQ — декларативные запросы к коллекциям
- Fluent syntax: `Where().Select().OrderBy()`
- Query syntax SQL-like: `from p in products where...`
- Deferred execution — запрос выполняется при итерации
- Immediate: `ToList()`, `ToArray()`, `Count()`
- `IQueryable` — для БД, `IEnumerable` — для памяти
### 🏠 Домашнее задание

1. **Фильтрация** — из списка чисел оставьте только чётные и отсортируйте по убыванию
2. **Проекция** — преобразуйте список объектов Product в список строк (название + цена)
3. **Группировка** — сгруппируйте продукты по категории с подсчётом количества
4. **Join** — используйте join для объединения двух коллекций

📤 **Формат сдачи**: Файл `Linq.cs` с кодом.

C_DATA,
        ],
        [
            'title' => '3.3 Async/Await, Task и параллелизм',
            'slug' => 'csharp-3-3-async',
            'type' => 'text',
            'sort_order' => 16,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Async/Await, Task и параллелизм

### Async/Await — асинхронное программирование

```csharp
// Асинхронный метод
public async Task<User?> GetUserAsync(int id)
{
    using var httpClient = new HttpClient();
    var response = await httpClient.GetAsync($"/api/users/{id}");
    return await response.Content.ReadFromJsonAsync<User>();
}

// Async void — только для событий! (опасно)
public async void Button_Click(object sender, EventArgs e)
{
    await LoadDataAsync();
}

// Task.Run — CPU-bound операции
var result = await Task.Run(() => ComputeExpensiveOperation());

// Parallel.ForEach
Parallel.ForEach(items, item => Process(item));

// Parallel LINQ (PLINQ)
var result = items.AsParallel()
    .Where(item => item.IsValid)
    .Select(item => Process(item))
    .ToList();
```

### Асинхронные потоки (IAsyncEnumerable)

```csharp
// Асинхронный генератор
public async IAsyncEnumerable<int> GetNumbersAsync()
{
    for (int i = 0; i < 10; i++)
    {
        await Task.Delay(100);  // имитация асинхронной работы
        yield return i;
    }
}

// Потребление
await foreach (var num in GetNumbersAsync())
{
    Console.WriteLine(num);
}
```

### CancellationToken

```csharp
public async Task ProcessDataAsync(
    CancellationToken cancellationToken = default)
{
    for (int i = 0; i < 100; i++)
    {
        cancellationToken.ThrowIfCancellationRequested();
        await Task.Delay(100, cancellationToken);
    }
}

// Вызов с отменой
using var cts = new CancellationTokenSource(TimeSpan.FromSeconds(5));
try
{
    await ProcessDataAsync(cts.Token);
}
catch (OperationCanceledException)
{
    Console.WriteLine("Отменено");
}
```

### Ключевые выводы
- `async`/`await` — не блокирующий ввод/вывод
- `Task<T>` для возврата, `Task` для void-методов
- `Task.Run()` для CPU-bound операций
- `IAsyncEnumerable<T>` для асинхронных последовательностей
- `CancellationToken` для отмены операций
- `Parallel.ForEach` / `AsParallel()` для параллелизма
### 🏠 Домашнее задание

1. **Async метод** — создайте асинхронный метод, имитирующий загрузку данных
2. **Task.Run** — выполните CPU-bound задачу в фоновом потоке
3. **CancellationToken** — добавьте возможность отмены операции через CancellationToken
4. **IAsyncEnumerable** — создайте асинхронный генератор чисел

📤 **Формат сдачи**: Файл `Async.cs` с кодом.

C_DATA,
        ],
        [
            'title' => '3.4 Исключения и обработка ошибок',
            'slug' => 'csharp-3-4-exceptions',
            'type' => 'text',
            'sort_order' => 17,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Исключения и обработка ошибок

### try/catch/finally

```csharp
try
{
    var data = File.ReadAllText("config.json");
    var config = JsonSerializer.Deserialize<Config>(data);
    Console.WriteLine(config?.ConnectionString);
}
catch (FileNotFoundException ex)
{
    Console.WriteLine($"Файл не найден: {ex.FileName}");
    // Создать с настройками по умолчанию
    File.WriteAllText("config.json", DefaultConfig);
}
catch (JsonException ex) when (ex.Path == "$.connectionString")
{
    Console.WriteLine($"Ошибка в поле connectionString: {ex.Message}");
}
catch (Exception ex) when (IsCritical(ex))
{
    throw;  // проброс с сохранением стека
}
finally
{
    // Выполняется всегда — для очистки ресурсов
    Console.WriteLine("Завершение обработки");
}
```

### Кастомные исключения

```csharp
public class DomainException(string message) : Exception(message)
{
    public string? PropertyName { get; init; }
}

public class ValidationException(string message)
    : DomainException(message)
{
    public IReadOnlyList<string> Errors { get; }
        = new List<string>();
}

// Использование
if (string.IsNullOrEmpty(name))
    throw new ValidationException("Имя обязательно")
    {
        PropertyName = nameof(User.Name)
    };
```

### Result Pattern (альтернатива исключениям)

```csharp
public class Result<T>
{
    public bool IsSuccess { get; }
    public T? Value { get; }
    public Error? Error { get; }

    public static Result<T> Ok(T value) => new(true, value, null);
    public static Result<T> Fail(Error error) => new(false, default, error);
}

public record Error(string Code, string Message);

// Использование
var result = ValidateOrder(order);

if (result.IsSuccess)
    await SaveOrderAsync(result.Value);
else
    Console.WriteLine($"Ошибка: {result.Error.Message}");
```

### Ключевые выводы
- Исключения для EXCEPTIONAL ситуаций
- `when` — фильтр исключений (без потери стека)
- `finally` — гарантированное выполнение
- Кастомные исключения — наследуйте от Exception
- Result Pattern — альтернатива для ожидаемых ошибок
- `throw;` — проброс с сохранением stack trace
### 🏠 Домашнее задание

1. **try-catch** — обработайте деление на ноль и FileNotFoundException
2. **when** — используйте фильтр when для разных типов исключений
3. **Пользовательское исключение** — создайте класс InsufficientFundsException
4. **Result Pattern** — реализуйте Result<T> для обработки ошибок без исключений

📤 **Формат сдачи**: Файл `Exceptions.cs` с кодом.

C_DATA,
        ],
        [
            'title' => '3.5 Reflection, Attributes и Source Generators',
            'slug' => 'csharp-3-5-reflection',
            'type' => 'text',
            'sort_order' => 18,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Reflection, Attributes и Source Generators

### Attributes — метаданные в коде

```csharp
// Создание кастомного атрибута
[AttributeUsage(AttributeTargets.Class | AttributeTargets.Method)]
public class AuthorAttribute(string name) : Attribute
{
    public string Name { get; } = name;
    public string? Version { get; init; }
}

// Применение
[Author("Иван", Version = "1.0")]
public class UserService
{
    [Author("Пётр", Version = "1.2")]
    public void CreateUser() { }
}
```

### Reflection — исследование типов

```csharp
// Получение метаданных
Type type = typeof(UserService);
var methods = type.GetMethods(BindingFlags.Public | BindingFlags.Instance);

foreach (var method in methods)
{
    Console.WriteLine($"Method: {method.Name}");
    var attr = method.GetCustomAttribute<AuthorAttribute>();
    if (attr != null)
        Console.WriteLine($"  Author: {attr.Name}, Version: {attr.Version}");
}

// Динамическое создание
var instance = Activator.CreateInstance(typeof(UserService));
var methodInfo = type.GetMethod("CreateUser");
methodInfo?.Invoke(instance, null);

// Generic с reflection
Type genericType = typeof(List<>).MakeGenericType(typeof(int));
var list = (System.Collections.IList)Activator.CreateInstance(genericType)!;
list.Add(42);
```

### Source Generators (C# 9+)

```csharp
// Source Generator — генерирует код на этапе компиляции
// Пример: [AutoNotify] генерирует INotifyPropertyChanged

[AutoNotify]
public partial class ViewModel
{
    // Generator создаёт:
    // public string Name { get => ...; set => ...; }
    private string _name = "";
}

// Встроенный: Regex Source Generator
[GeneratedRegex(@"\d+")]
private static partial Regex NumbersRegex();

var matches = NumbersRegex().Matches("123 abc 456");  // ["123", "456"]
```

### Ключевые выводы
- Attributes — метаданные для типов и членов
- Reflection — исследование и динамический доступ
- Source Generators — кодогенерация на этапе компиляции
- `[GeneratedRegex]` — ускорение регулярных выражений
- Reflection — медленный, избегайте в hot path
- Source Generators — быстрее Reflection
### 🏠 Домашнее задание

1. **Атрибут** — создайте кастомный атрибут [Author] с именем и версией
2. **Reflection** — получите все методы класса через рефлексию
3. **Атрибуты** — прочитайте кастомные атрибуты методов через рефлексию
4. **Динамическое создание** — создайте объект через Activator.CreateInstance

📤 **Формат сдачи**: Файл `Reflection.cs` с кодом.

C_DATA,
        ],
        [
            'title' => '3.6 Pattern Matching — продвинутое использование',
            'slug' => 'csharp-3-6-pattern-matching',
            'type' => 'text',
            'sort_order' => 19,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Pattern Matching — продвинутое использование

### Type pattern

```csharp
// Проверка типа с захватом
if (obj is int number)
{
    Console.WriteLine(number * 2);
}

// Switch с type pattern
string Describe(object obj) => obj switch
{
    int i => $"Целое число: {i}",
    string s => $"Строка длиной {s.Length}",
    decimal d => $"Десятичное: {d:C}",
    null => "null",
    _ => "Неизвестный тип"
};
```

### Property pattern

```csharp
var discount = product switch
{
    // Проверка свойств
    { Price: > 1000, Category: "Electronics" } => 0.15m,
    { Price: > 500, Quantity: 0 } => 0.05m,
    { IsActive: false } => 0,
    _ => 0.10m
};

// Nested property pattern
var shipping = order switch
{
    { Customer.Address.Country: "Russia" } => 500,
    { Customer.Address.Country: "USA" } => 3000,
    _ => 1000
};
```

### Key points

- Type pattern, property pattern, tuple pattern
- `_` — discard (любое значение)
- `or`, `and`, `not` в pattern (C# 9+)
- Nested patterns для сложных объектов
- Pattern matching в switch expressions
- Positional pattern для records/tuples
### 🏠 Домашнее задание

1. **Type pattern** — используйте switch с проверкой типа (int, string, decimal, null)
2. **Property pattern** — проверьте свойства объекта в switch (Price, Category)
3. **Nested pattern** — используйте вложенный property pattern для сложной проверки
4. **Tuple pattern** — используйте switch с кортежами для определения квадранта

📤 **Формат сдачи**: Файл `PatternMatching.cs` с кодом.

C_DATA,
        ],

        // MODULE 3 QUIZ
        [
            'title' => '📝 Тест: Продвинутый C#',
            'slug' => 'quiz-csharp-3-advanced',
            'type' => 'quiz',
            'sort_order' => 20,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Продвинутый C#',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое делегат?', 'type' => 'single', 'options' => ['Тип-указатель на метод', 'Класс', 'Интерфейс', 'Структура'], 'correct_answer' => 0, 'explanation' => 'Делегат — тип, представляющий ссылку на метод.', 'xp' => 10],
                    ['question' => 'Какой метод LINQ выполняет проекцию?', 'type' => 'single', 'options' => ['Where', 'Select', 'GroupBy', 'OrderBy'], 'correct_answer' => 1, 'explanation' => 'Select — проекция (трансформация) элементов.', 'xp' => 10],
                    ['question' => 'Что такое deferred execution в LINQ?', 'type' => 'single', 'options' => ['Немедленное выполнение', 'Выполнение при итерации', 'Отложенное в фоне', 'Параллельное выполнение'], 'correct_answer' => 1, 'explanation' => 'LINQ запросы выполняются при foreach или ToList().', 'xp' => 15],
                    ['question' => 'Что делает async/await?', 'type' => 'single', 'options' => ['Создаёт поток', 'Не блокирует поток', 'Ускоряет код', 'Блокирует поток'], 'correct_answer' => 1, 'explanation' => 'async/await — неблокирующие операции ввода/вывода.', 'xp' => 10],
                    ['question' => 'Какой метод для CPU-bound операций?', 'type' => 'single', 'options' => ['Task.Run()', 'await Task.Delay()', 'ValueTask', 'async void'], 'correct_answer' => 0, 'explanation' => 'Task.Run() для CPU-bound операций в фоновом потоке.', 'xp' => 10],
                    ['question' => 'Что такое Result Pattern?', 'type' => 'single', 'options' => ['Паттерн БД', 'Альтернатива исключениям', 'Паттерн DI', 'Паттерн запросов'], 'correct_answer' => 1, 'explanation' => 'Result<T> — возврат успеха/ошибки без исключений.', 'xp' => 15],
                    ['question' => 'Что делает throw;?', 'type' => 'single', 'options' => ['Выбрасывает новое исключение', 'Пробрасывает с сохранением стека', 'Ничего', 'Создаёт исключение'], 'correct_answer' => 1, 'explanation' => 'throw; пробрасывает исключение с сохранением stack trace.', 'xp' => 10],
                    ['question' => 'Что такое Source Generator?', 'type' => 'single', 'options' => ['Генератор классов', 'Кодогенерация на этапе компиляции', 'ORM', 'Фреймворк тестов'], 'correct_answer' => 1, 'explanation' => 'Source Generators генерируют C# код на этапе компиляции.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 4: ENTITY FRAMEWORK CORE (5 lessons + quiz) =====================
        [
            'title' => '4.1 Установка EF Core и DbContext',
            'slug' => 'csharp-4-1-efcore-setup',
            'type' => 'text',
            'sort_order' => 21,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Установка EF Core и DbContext

### Установка

```bash
dotnet add package Microsoft.EntityFrameworkCore
dotnet add package Microsoft.EntityFrameworkCore.SqlServer
dotnet add package Microsoft.EntityFrameworkCore.Tools
dotnet add package Microsoft.EntityFrameworkCore.Design

# Для PostgreSQL
dotnet add package Npgsql.EntityFrameworkCore.PostgreSQL
```

### DbContext

```csharp
public class AppDbContext : DbContext
{
    public AppDbContext(DbContextOptions<AppDbContext> options)
        : base(options) { }

    public DbSet<Product> Products => Set<Product>();
    public DbSet<Category> Categories => Set<Category>();
    public DbSet<Order> Orders => Set<Order>();
    public DbSet<OrderItem> OrderItems => Set<OrderItem>();

    protected override void OnModelCreating(ModelBuilder modelBuilder)
    {
        // Fluent API конфигурация
        modelBuilder.Entity<Product>(entity =>
        {
            entity.ToTable("Products");
            entity.HasKey(p => p.Id);
            entity.Property(p => p.Name).HasMaxLength(255).IsRequired();
            entity.Property(p => p.Price).HasColumnType("decimal(18,2)");
            entity.HasOne(p => p.Category)
                  .WithMany(c => c.Products)
                  .HasForeignKey(p => p.CategoryId);
        });
    }
}
```

### Регистрация в DI

```csharp
// Program.cs
builder.Services.AddDbContext<AppDbContext>(options =>
    options.UseSqlServer(builder.Configuration.GetConnectionString("DefaultConnection")));

// appsettings.json
{
    "ConnectionStrings": {
        "DefaultConnection": "Server=.;Database=ShopDb;Trusted_Connection=true;TrustServerCertificate=true;"
    }
}
```

### Ключевые выводы
- `dotnet add package` — установка NuGet пакетов
- `DbContext` — основной класс для работы с БД
- `DbSet<T>` — коллекция сущностей
- `OnModelCreating` — Fluent API конфигурация
- Регистрация в DI через `AddDbContext`
### 🏠 Домашнее задание

1. **Установка** — создайте новый проект и установите EF Core + SQLite провайдер
2. **DbContext** — создайте класс контекста с DbSet<Product>
3. **Регистрация** — зарегистрируйте DbContext в DI через AddDbContext
4. **Подключение** — настройте строку подключения в appsettings.json

📤 **Формат сдачи**: Настроенный проект с DbContext.

C_DATA,
        ],
        [
            'title' => '4.2 Entities, Fluent API и Data Annotations',
            'slug' => 'csharp-4-2-entities',
            'type' => 'text',
            'sort_order' => 22,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Entities, Fluent API и Data Annotations

### Data Annotations

```csharp
using System.ComponentModel.DataAnnotations;
using System.ComponentModel.DataAnnotations.Schema;

[Table("Products")]
public class Product
{
    [Key]
    [DatabaseGenerated(DatabaseGeneratedOption.Identity)]
    public int Id { get; set; }

    [Required]
    [MaxLength(255)]
    [Column("product_name")]
    public string Name { get; set; } = "";

    [Required]
    [Column(TypeName = "decimal(18,2)")]
    public decimal Price { get; set; }

    [Range(0, int.MaxValue)]
    public int Quantity { get; set; }

    [ForeignKey(nameof(Category))]
    public int CategoryId { get; set; }

    public Category Category { get; set; } = null!;

    [NotMapped]
    public decimal TotalValue => Price * Quantity;
}
```

### Fluent API (альтернатива)

```csharp
protected override void OnModelCreating(ModelBuilder modelBuilder)
{
    modelBuilder.Entity<Product>(entity =>
    {
        entity.ToTable("Products");
        entity.HasKey(p => p.Id);
        entity.Property(p => p.Name)
              .IsRequired()
              .HasMaxLength(255)
              .HasColumnName("product_name");
        entity.Property(p => p.Price)
              .HasColumnType("decimal(18,2)")
              .IsRequired();
        entity.Property(p => p.Quantity)
              .HasDefaultValue(0);
        entity.HasOne(p => p.Category)
              .WithMany(c => c.Products)
              .HasForeignKey(p => p.CategoryId)
              .OnDelete(DeleteBehavior.Restrict);
        entity.Ignore(p => p.TotalValue);
    });
}
```

### Ключевые выводы
- Data Annotations — атрибуты прямо на модели
- Fluent API — через `OnModelCreating` (чище модель)
- `[Key]`, `[Required]`, `[MaxLength]`, `[Column]`
- `[NotMapped]` — свойства не в БД
- `[ForeignKey]`, `[InverseProperty]` для связей
- Fluent API приоритетнее Data Annotations
### 🏠 Домашнее задание

1. **Data Annotations** — создайте модель Product с атрибутами [Key], [Required], [MaxLength], [Column]
2. **Fluent API** — настройте ту же модель через OnModelCreating (Fluent API)
3. **NotMapped** — добавьте вычисляемое свойство с [NotMapped]
4. **Сравнение** — напишите, какой подход вам больше нравится и почему

📤 **Формат сдачи**: Файлы моделей с конфигурацией.

C_DATA,
        ],
        [
            'title' => '4.3 Миграции и CRUD',
            'slug' => 'csharp-4-3-migrations',
            'type' => 'text',
            'sort_order' => 23,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Миграции и CRUD

### Миграции

```bash
# Создание миграции
dotnet ef migrations add InitialCreate

# Применение к БД
dotnet ef database update

# Откат
dotnet ef migrations remove  # удалить последнюю
dotnet ef database update LastMigration  # откатиться до

# Скрипт SQL
dotnet ef migrations script -o script.sql
```

### CRUD операции

```csharp
public class ProductService(AppDbContext db)
{
    // Create
    public async Task<Product> CreateAsync(Product product)
    {
        db.Products.Add(product);
        await db.SaveChangesAsync();
        return product;
    }

    // Read
    public async Task<Product?> GetByIdAsync(int id)
        => await db.Products.FindAsync(id);

    public async Task<List<Product>> GetAllAsync()
        => await db.Products.ToListAsync();

    // Update
    public async Task UpdateAsync(Product product)
    {
        db.Products.Update(product);
        await db.SaveChangesAsync();
    }

    // Delete
    public async Task DeleteAsync(int id)
    {
        var product = await db.Products.FindAsync(id);
        if (product != null)
        {
            db.Products.Remove(product);
            await db.SaveChangesAsync();
        }
    }

    // Query with filters
    public async Task<List<Product>> SearchAsync(
        string? search, decimal? minPrice, decimal? maxPrice)
    {
        var query = db.Products.AsQueryable();

        if (!string.IsNullOrEmpty(search))
            query = query.Where(p => p.Name.Contains(search));

        if (minPrice.HasValue)
            query = query.Where(p => p.Price >= minPrice);

        if (maxPrice.HasValue)
            query = query.Where(p => p.Price <= maxPrice);

        return await query.OrderBy(p => p.Name).ToListAsync();
    }
}
```

### Работа с транзакциями

```csharp
public async Task PlaceOrderAsync(Order order)
{
    await using var transaction = await db.Database
        .BeginTransactionAsync(IsolationLevel.ReadCommitted);

    try
    {
        db.Orders.Add(order);
        await db.SaveChangesAsync();

        // Уменьшаем количество на складе
        foreach (var item in order.Items)
        {
            var product = await db.Products.FindAsync(item.ProductId);
            if (product == null || product.Quantity < item.Quantity)
                throw new InvalidOperationException("Недостаточно товара");
            product.Quantity -= item.Quantity;
        }

        await db.SaveChangesAsync();
        await transaction.CommitAsync();
    }
    catch
    {
        await transaction.RollbackAsync();
        throw;
    }
}
```

### Ключевые выводы
- `dotnet ef migrations` — управление миграциями
- `Add/Update/Remove` + `SaveChangesAsync()` — CRUD
- `FindAsync()` — поиск по ключу
- `IQueryable` — построение запросов
- Транзакции через `BeginTransactionAsync()`
- Всегда используйте асинхронные методы
### 🏠 Домашнее задание

1. **Миграция** — создайте миграцию для модели Product через dotnet ef migrations add
2. **CRUD** — реализуйте полный CRUD через ProductService с async методами
3. **Поиск** — добавьте метод SearchAsync с фильтрацией по названию и цене
4. **Транзакция** — реализуйте PlaceOrderAsync с транзакцией

📤 **Формат сдачи**: Код сервиса с CRUD и поиском.

C_DATA,
        ],
        [
            'title' => '4.4 Отношения: OneToMany, ManyToMany',
            'slug' => 'csharp-4-4-relations',
            'type' => 'text',
            'sort_order' => 24,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Отношения: OneToMany, ManyToMany

### OneToMany

```csharp
public class Category
{
    public int Id { get; set; }
    public string Name { get; set; } = "";
    public ICollection<Product> Products { get; set; } = [];
}

public class Product
{
    public int Id { get; set; }
    public string Name { get; set; } = "";
    public decimal Price { get; set; }
    public int CategoryId { get; set; }
    public Category Category { get; set; } = null!;
}

// Использование
var category = await db.Categories
    .Include(c => c.Products)
    .FirstAsync(c => c.Id == 1);

Console.WriteLine($"Категория: {category.Name}");
Console.WriteLine($"Товаров: {category.Products.Count}");
```

### ManyToMany

```csharp
// EF Core 5+ — automatic join table
public class Student
{
    public int Id { get; set; }
    public string Name { get; set; } = "";
    public ICollection<Course> Courses { get; set; } = [];
}

public class Course
{
    public int Id { get; set; }
    public string Title { get; set; } = "";
    public ICollection<Student> Students { get; set; } = [];
}

// Настройка
protected override void OnModelCreating(ModelBuilder modelBuilder)
{
    modelBuilder.Entity<Student>()
        .HasMany(s => s.Courses)
        .WithMany(c => c.Students)
        .UsingEntity<Dictionary<string, object>>(
            "StudentCourses",
            j => j.HasOne<Course>().WithMany().HasForeignKey("CourseId"),
            j => j.HasOne<Student>().WithMany().HasForeignKey("StudentId"));
}
```

### Eager Loading

```csharp
// Include + ThenInclude
var orders = await db.Orders
    .Include(o => o.Customer)
    .Include(o => o.Items)
        .ThenInclude(i => i.Product)
    .Where(o => o.Status == OrderStatus.Pending)
    .ToListAsync();
```

### Ключевые выводы
- `Include` — eager loading (загрузка связей)
- `ThenInclude` — вложенные связи
- ManyToMany — автоматическая join table (EF Core 5+)
- Navigation properties — `Category`, `Products`
- `ForeignKey` — внешний ключ
### 🏠 Домашнее задание

1. **OneToMany** — создайте модель Category и свяжите с Product через CategoryId
2. **ManyToMany** — создайте модели Student и Course с ManyToMany связью
3. **Eager loading** — используйте Include() + ThenInclude() для загрузки связанных данных
4. **Запросы** — напишите запрос для получения всех товаров определённой категории

📤 **Формат сдачи**: Файлы моделей со связями.

C_DATA,
        ],
        [
            'title' => '4.5 Raw SQL и оптимизация',
            'slug' => 'csharp-4-5-sql-optimization',
            'type' => 'text',
            'sort_order' => 25,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Raw SQL и оптимизация

### Raw SQL запросы

```csharp
// FromSql — сырой SQL (безопасный)
var products = await db.Products
    .FromSql($"""
        SELECT * FROM Products
        WHERE Price > {minPrice}
        ORDER BY Name
        """)
    .ToListAsync();

// ExecuteSql — команды
await db.Database.ExecuteSqlAsync(
    $"""
    UPDATE Products
    SET Quantity = Quantity - 1
    WHERE Id = {productId}
    """);

// Хранимые процедуры
var result = await db.Database
    .SqlQueryRaw<ProductSummary>($"""
        EXEC GetProductSummary @CategoryId = {categoryId}
        """)
    .ToListAsync();
```

### Оптимизация производительности

```csharp
// AsNoTracking — только чтение (быстрее!)
var products = await db.Products
    .AsNoTracking()
    .Where(p => p.IsActive)
    .ToListAsync();

// Projection — только нужные поля
var summaries = await db.Products
    .Select(p => new ProductSummary
    {
        Id = p.Id,
        Name = p.Name,
        Price = p.Price
    })
    .ToListAsync();

// Batch operations
await db.Products
    .Where(p => p.Quantity == 0)
    .ExecuteUpdateAsync(setters =>
        setters.SetProperty(p => p.IsActive, false));

// Split queries (для больших связей)
var orders = await db.Orders
    .Include(o => o.Items)
    .AsSplitQuery()  // несколько запросов вместо JOIN
    .ToListAsync();
```

### Ключевые выводы
- `FromSql` — безопасные SQL-запросы
- `AsNoTracking` — для чтения (без change tracking)
- Projection через `Select` — только нужные поля
- `ExecuteUpdate/Delete` — batch операции без загрузки
- `AsSplitQuery` — несколько запросов для больших связей
- Всегда используйте параметры — никакой конкатенации!
### 🏠 Домашнее задание

1. **Raw SQL** — выполните сырой SQL запрос через FromSql
2. **AsNoTracking** — сравните производительность с и без AsNoTracking
3. **Проекция** — используйте Select для проекции только нужных полей
4. **Batch update** — используйте ExecuteUpdate для массового обновления

📤 **Формат сдачи**: Код с оптимизацией запросов.

C_DATA,
        ],

        // MODULE 4 QUIZ
        [
            'title' => '📝 Тест: Entity Framework Core',
            'slug' => 'quiz-csharp-4-efcore',
            'type' => 'quiz',
            'sort_order' => 26,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Entity Framework Core',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой метод создаёт миграцию?', 'type' => 'single', 'options' => ['dotnet ef migrations add', 'dotnet ef add migration', 'dotnet ef migration create', 'dotnet ef db:seed'], 'correct_answer' => 0, 'explanation' => 'dotnet ef migrations add CreateInit', 'xp' => 10],
                    ['question' => 'Что делает AsNoTracking?', 'type' => 'single', 'options' => ['Включает трекинг', 'Отключает трекинг для чтения', 'Удаляет сущность', 'Добавляет кэш'], 'correct_answer' => 1, 'explanation' => 'AsNoTracking — без change tracking (быстрее).', 'xp' => 10],
                    ['question' => 'Как загрузить связанные данные?', 'type' => 'single', 'options' => ['Join()', 'Include()', 'Load()', 'Fetch()'], 'correct_answer' => 1, 'explanation' => 'Include() для eager loading связей.', 'xp' => 10],
                    ['question' => 'Какой атрибут для первичного ключа?', 'type' => 'single', 'options' => ['[Key]', '[PK]', '[PrimaryKey]', '[Id]'], 'correct_answer' => 0, 'explanation' => '[Key] — Data Annotation для первичного ключа.', 'xp' => 10],
                    ['question' => 'Что такое проекция в EF?', 'type' => 'single', 'options' => ['Select()', 'Where()', 'Join()', 'GroupBy()'], 'correct_answer' => 0, 'explanation' => 'Select() — проекция на нужные поля.', 'xp' => 10],
                    ['question' => 'Как выполнить raw SQL?', 'type' => 'single', 'options' => ['FromSql()', 'ExecuteSql()', 'RawSql()', 'Оба FromSql и ExecuteSql'], 'correct_answer' => 3, 'explanation' => 'FromSql для запросов, ExecuteSql для команд.', 'xp' => 15],
                    ['question' => 'Что делает ExecuteUpdate?', 'type' => 'single', 'options' => ['Вставляет запись', 'Массовое обновление', 'Удаляет запись', 'Создаёт таблицу'], 'correct_answer' => 1, 'explanation' => 'ExecuteUpdate — массовое обновление без загрузки сущностей.', 'xp' => 15],
                    ['question' => 'Какой Fluent API метод для связи OneToMany?', 'type' => 'single', 'options' => ['HasOne-WithMany', 'HasMany-WithOne', 'HasMany-WithMany', 'Оба А и Б'], 'correct_answer' => 3, 'explanation' => 'HasOne.WithMany или HasMany.WithOne — одно и то же.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 5: ASP.NET CORE WEB API (6 lessons + quiz) =====================
        [
            'title' => '5.1 Архитектура ASP.NET Core и Middleware',
            'slug' => 'csharp-5-1-architecture',
            'type' => 'text',
            'sort_order' => 27,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Архитектура ASP.NET Core и Middleware

### Структура ASP.NET Core

```csharp
// Program.cs — точка входа (C# 10+)
var builder = WebApplication.CreateBuilder(args);

// Регистрация сервисов
builder.Services.AddControllers();
builder.Services.AddEndpointsApiExplorer();
builder.Services.AddSwaggerGen();
builder.Services.AddDbContext<AppDbContext>(options =>
    options.UseSqlServer(builder.Configuration.GetConnectionString("Default")));

var app = builder.Build();

// Middleware pipeline
if (app.Environment.IsDevelopment())
{
    app.UseSwagger();
    app.UseSwaggerUI();
}

app.UseHttpsRedirection();
app.UseAuthentication();
app.UseAuthorization();
app.MapControllers();

app.Run();
```

### Middleware Pipeline

```csharp
// Кастомный middleware
public class RequestLoggingMiddleware
{
    private readonly RequestDelegate _next;
    private readonly ILogger _logger;

    public RequestLoggingMiddleware(RequestDelegate next, ILogger<RequestLoggingMiddleware> logger)
    {
        _next = next;
        _logger = logger;
    }

    public async Task InvokeAsync(HttpContext context)
    {
        var start = DateTime.UtcNow;
        _logger.LogInformation("Request: {Method} {Path}",
            context.Request.Method, context.Request.Path);

        await _next(context);  // следующий middleware

        var duration = DateTime.UtcNow - start;
        _logger.LogInformation("Response: {StatusCode} ({Duration}ms)",
            context.Response.StatusCode, duration.TotalMilliseconds);
    }
}

// Регистрация
app.UseMiddleware<RequestLoggingMiddleware>();
```

### Ключевые выводы
- `WebApplication.CreateBuilder` — точка входа
- Middleware pipeline — последовательность обработки
- Кастомные middleware для cross-cutting concerns
- `UseAuthentication/Authorization` — для JWT
- `MapControllers` — маршрутизация контроллеров
### 🏠 Домашнее задание

1. **Новый проект** — создайте ASP.NET Core Web API проект
2. **Структура** — изучите структуру Program.cs, настройте Swagger
3. **Middleware** — создайте кастомный middleware для логирования времени запроса
4. **DI** — зарегистрируйте сервисы через AddScoped/AddTransient/AddSingleton

📤 **Формат сдачи**: Проект с настроенным middleware.

C_DATA,
        ],
        [
            'title' => '5.2 Controllers, Routing, Model Binding',
            'slug' => 'csharp-5-2-controllers',
            'type' => 'text',
            'sort_order' => 28,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Controllers, Routing, Model Binding

### Контроллер

```csharp
[ApiController]
[Route("api/[controller]")]
public class ProductsController(AppDbContext db) : ControllerBase
{
    // GET /api/products
    [HttpGet]
    public async Task<ActionResult<List<Product>>> GetAll()
    {
        return await db.Products.AsNoTracking().ToListAsync();
    }

    // GET /api/products/5
    [HttpGet("{id}")]
    public async Task<ActionResult<Product>> GetById(int id)
    {
        var product = await db.Products.FindAsync(id);
        if (product == null) return NotFound();
        return product;
    }

    // POST /api/products
    [HttpPost]
    public async Task<ActionResult<Product>> Create(CreateProductDto dto)
    {
        var product = new Product { Name = dto.Name, Price = dto.Price };
        db.Products.Add(product);
        await db.SaveChangesAsync();
        return CreatedAtAction(nameof(GetById), new { id = product.Id }, product);
    }

    // PUT /api/products/5
    [HttpPut("{id}")]
    public async Task<IActionResult> Update(int id, UpdateProductDto dto)
    {
        var product = await db.Products.FindAsync(id);
        if (product == null) return NotFound();
        product.Name = dto.Name;
        product.Price = dto.Price;
        await db.SaveChangesAsync();
        return NoContent();
    }

    // DELETE /api/products/5
    [HttpDelete("{id}")]
    public async Task<IActionResult> Delete(int id)
    {
        var product = await db.Products.FindAsync(id);
        if (product == null) return NotFound();
        db.Products.Remove(product);
        await db.SaveChangesAsync();
        return NoContent();
    }

    // GET /api/products/search?name=laptop&minPrice=100
    [HttpGet("search")]
    public async Task<ActionResult<List<Product>>> Search(
        [FromQuery] string? name,
        [FromQuery] decimal? minPrice)
    {
        var query = db.Products.AsQueryable();
        if (!string.IsNullOrEmpty(name))
            query = query.Where(p => p.Name.Contains(name));
        if (minPrice.HasValue)
            query = query.Where(p => p.Price >= minPrice);
        return await query.ToListAsync();
    }
}
```

### DTOs

```csharp
public record CreateProductDto
{
    [Required]
    [MaxLength(255)]
    public string Name { get; init; } = "";

    [Range(0.01, double.MaxValue)]
    public decimal Price { get; init; }
}

public record UpdateProductDto
{
    [Required]
    [MaxLength(255)]
    public string Name { get; init; } = "";

    [Range(0.01, double.MaxValue)]
    public decimal Price { get; init; }
}
```

### Ключевые выводы
- `[ApiController]` — автоматическая валидация
- `[Route]` — маршрутизация
- `[FromQuery]`, `[FromBody]`, `[FromRoute]` — binding
- `ActionResult<T>` — типизированный ответ
- `CreatedAtAction()` — 201 + Location header
- DTOs — разделение API и domain моделей
### 🏠 Домашнее задание

1. **Контроллер** — создайте ProductsController с CRUD эндпоинтами
2. **DTO** — создайте CreateProductDto и UpdateProductDto с валидацией
3. **Search** — добавьте GET /api/products/search с query-параметрами
4. **Статус-коды** — используйте правильные HTTP статусы в ответах

📤 **Формат сдачи**: Полный контроллер с DTO.

C_DATA,
        ],
        [
            'title' => '5.3 Dependency Injection',
            'slug' => 'csharp-5-3-di',
            'type' => 'text',
            'sort_order' => 29,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Dependency Injection в ASP.NET Core

### Регистрация сервисов

```csharp
// Program.cs
builder.Services.AddScoped<IProductService, ProductService>();
builder.Services.AddTransient<IEmailService, EmailService>();
builder.Services.AddSingleton<ICacheService, MemoryCacheService>();

// Scoped — один на HTTP запрос
// Transient — каждый раз новый
// Singleton — один на всё приложение
```

### Использование в контроллере

```csharp
[ApiController]
[Route("api/products")]
public class ProductsController(
    IProductService productService,
    ILogger<ProductsController> logger) : ControllerBase
{
    [HttpGet]
    public async Task<ActionResult<List<ProductDto>>> GetAll()
    {
        logger.LogInformation("Getting all products");
        var products = await productService.GetAllAsync();
        return Ok(products);
    }
}
```

### Ключевые выводы
- Scoped — для DbContext (один на запрос)
- Transient — для легковесных сервисов
- Singleton — для кэша, конфигурации
- DI встроен в ASP.NET Core
- Constructor injection — стандартный способ
### 🏠 Домашнее задание

1. **Сервис** — создайте IProductService и ProductService
2. **Регистрация** — зарегистрируйте сервис через DI с нужным lifetime
3. **Использование** — используйте сервис в контроллере через конструктор
4. **Несколько реализаций** — создайте две реализации интерфейса (Mock и реальная)

📤 **Формат сдачи**: Код сервиса и контроллера с DI.

C_DATA,
        ],
        [
            'title' => '5.4 Валидация и FluentValidation',
            'slug' => 'csharp-5-4-validation',
            'type' => 'text',
            'sort_order' => 30,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Валидация и FluentValidation

### FluentValidation

```bash
dotnet add package FluentValidation.AspNetCore
```

```csharp
public class CreateProductValidator : AbstractValidator<CreateProductDto>
{
    public CreateProductValidator()
    {
        RuleFor(p => p.Name)
            .NotEmpty().WithMessage("Название обязательно")
            .MaximumLength(255).WithMessage("Максимум 255 символов");

        RuleFor(p => p.Price)
            .GreaterThan(0).WithMessage("Цена должна быть положительной")
            .LessThan(1000000).WithMessage("Максимум 1,000,000");

        RuleFor(p => p.CategoryId)
            .NotEmpty().WithMessage("Категория обязательна");
    }
}

// Регистрация
builder.Services.AddValidatorsFromAssemblyContaining<CreateProductValidator>();
```

### Data Annotations (встроенная)

```csharp
public record CreateProductDto
{
    [Required(ErrorMessage = "Название обязательно")]
    [StringLength(255, MinimumLength = 3)]
    public string Name { get; init; } = "";

    [Required]
    [Range(0.01, 999999.99)]
    public decimal Price { get; init; }

    [Required]
    public int CategoryId { get; init; }
}
```

### Ключевые выводы
- `FluentValidation` — мощная валидация (рекомендуется)
- Data Annotations — простая встроенная валидация
- `RuleFor().NotEmpty().MaximumLength()`
- Кастомные валидаторы через `Must()`, `Custom()`
- `AddValidatorsFromAssemblyContaining` — авторегистрация
### 🏠 Домашнее задание

1. **FluentValidation** — создайте валидатор для CreateProductDto
2. **Правила** — добавьте правила: Name не пустой, Price больше 0, CategoryId обязателен
3. **Регистрация** — зарегистрируйте валидатор через AddValidatorsFromAssemblyContaining
4. **Кастомный валидатор** — создайте кастомное правило с Must()

📤 **Формат сдачи**: Код валидатора и тесты.

C_DATA,
        ],
        [
            'title' => '5.5 Swagger/OpenAPI документация',
            'slug' => 'csharp-5-5-swagger',
            'type' => 'text',
            'sort_order' => 31,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Swagger/OpenAPI документация

### Настройка Swagger

```csharp
builder.Services.AddEndpointsApiExplorer();
builder.Services.AddSwaggerGen(options =>
{
    options.SwaggerDoc("v1", new()
    {
        Title = "Task Manager API",
        Version = "v1",
        Description = "API для управления задачами"
    });

    // JWT авторизация
    options.AddSecurityDefinition("Bearer", new OpenApiSecurityScheme
    {
        Name = "Authorization",
        Type = SecuritySchemeType.Http,
        Scheme = "bearer",
        BearerFormat = "JWT",
        In = ParameterLocation.Header
    });

    options.AddSecurityRequirement(new OpenApiSecurityRequirement
    {
        {
            new OpenApiSecurityScheme
            {
                Reference = new OpenApiReference
                {
                    Type = ReferenceType.SecurityScheme,
                    Id = "Bearer"
                }
            },
            Array.Empty<string>()
        }
    });
});

app.UseSwagger();
app.UseSwaggerUI();
```

### Аннотации

```csharp
[ApiController]
[Route("api/products")]
public class ProductsController : ControllerBase
{
    /// <summary>
    /// Получить список товаров
    /// </summary>
    /// <param name="name">Фильтр по названию</param>
    /// <returns>Список товаров</returns>
    [HttpGet]
    [ProducesResponseType(typeof(List<ProductDto>), StatusCodes.Status200OK)]
    public async Task<ActionResult<List<ProductDto>>> GetAll(
        [FromQuery] string? name) { ... }

    /// <summary>
    /// Создать новый товар
    /// </summary>
    [HttpPost]
    [ProducesResponseType(typeof(ProductDto), StatusCodes.Status201Created)]
    [ProducesResponseType(StatusCodes.Status400BadRequest)]
    public async Task<ActionResult<ProductDto>> Create(CreateProductDto dto) { ... }
}
```

### Ключевые выводы
- Swagger/OpenAPI — автоматическая документация
- `AddSwaggerGen` + `UseSwaggerUI` — установка
- JWT security definition для авторизации
- XML комментарии — описание эндпоинтов
- `ProducesResponseType` — типы ответов
- Swagger UI по `/swagger`
### 🏠 Домашнее задание

1. **Swagger** — настройте Swagger с описанием API (Title, Version, Description)
2. **JWT** — добавьте SecurityDefinition для Bearer токена
3. **Аннотации** — добавьте XML-комментарии к эндпоинтам
4. **ProducesResponseType** — укажите возможные ответы для каждого эндпоинта

📤 **Формат сдачи**: Скриншот Swagger UI с документацией.

C_DATA,
        ],
        [
            'title' => '5.6 JWT Authentication и Authorization',
            'slug' => 'csharp-5-6-jwt',
            'type' => 'text',
            'sort_order' => 32,
            'is_free' => false,
            'content' => <<<'C_DATA'
## JWT Authentication и Authorization

### Настройка JWT

```bash
dotnet add package Microsoft.AspNetCore.Authentication.JwtBearer
```

```csharp
// Program.cs
builder.Services.AddAuthentication(JwtBearerDefaults.AuthenticationScheme)
    .AddJwtBearer(options =>
    {
        options.TokenValidationParameters = new TokenValidationParameters
        {
            ValidateIssuer = true,
            ValidateAudience = true,
            ValidateLifetime = true,
            ValidateIssuerSigningKey = true,
            ValidIssuer = builder.Configuration["Jwt:Issuer"],
            ValidAudience = builder.Configuration["Jwt:Audience"],
            IssuerSigningKey = new SymmetricSecurityKey(
                Encoding.UTF8.GetBytes(builder.Configuration["Jwt:Key"]!))
        };
    });

builder.Services.AddAuthorization();
```

### Генерация токена

```csharp
public class AuthService(IConfiguration config)
{
    public string GenerateToken(User user)
    {
        var key = new SymmetricSecurityKey(
            Encoding.UTF8.GetBytes(config["Jwt:Key"]!));
        var credentials = new SigningCredentials(key, SecurityAlgorithms.HmacSha256);

        var claims = new[]
        {
            new Claim(ClaimTypes.NameIdentifier, user.Id.ToString()),
            new Claim(ClaimTypes.Email, user.Email),
            new Claim(ClaimTypes.Role, user.Role),
            new Claim("fullName", user.FullName)
        };

        var token = new JwtSecurityToken(
            issuer: config["Jwt:Issuer"],
            audience: config["Jwt:Audience"],
            claims: claims,
            expires: DateTime.UtcNow.AddHours(1),
            signingCredentials: credentials);

        return new JwtSecurityTokenHandler().WriteToken(token);
    }
}
```

### Защита эндпоинтов

```csharp
[ApiController]
[Route("api/admin")]
[Authorize(Roles = "Admin")]
public class AdminController : ControllerBase
{
    [HttpGet("users")]
    public async Task<ActionResult<List<User>>> GetAllUsers() { ... }
}

// Политики
builder.Services.AddAuthorization(options =>
{
    options.AddPolicy("RequireAdminRole", policy =>
        policy.RequireRole("Admin"));
    options.AddPolicy("CanManageProducts", policy =>
        policy.RequireClaim("permission", "products.manage"));
});

[HttpGet]
[Authorize(Policy = "CanManageProducts")]
public async Task<ActionResult> Manage() { ... }
```

### Ключевые выводы
- JWT Bearer — стандарт для API
- `AddAuthentication().AddJwtBearer()` — настройка
- `[Authorize(Roles = "Admin")]` — защита
- Claims — данные в токене (Id, Email, Role)
- Политики для сложной авторизации
- Refresh tokens для долгосрочных сессий
### 🏠 Домашнее задание

1. **JWT Setup** — настройте аутентификацию через AddJwtBearer
2. **Генерация токена** — создайте сервис для генерации JWT токенов
3. **Защита** — добавьте [Authorize] и [Authorize(Roles = "Admin")] на эндпоинты
4. **Политики** — создайте кастомную политику авторизации

📤 **Формат сдачи**: Код аутентификации + авторизации.

C_DATA,
        ],

        // MODULE 5 QUIZ
        [
            'title' => '📝 Тест: ASP.NET Core Web API',
            'slug' => 'quiz-csharp-5-webapi',
            'type' => 'quiz',
            'sort_order' => 33,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: ASP.NET Core Web API',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой атрибут включает автоматическую валидацию?', 'type' => 'single', 'options' => ['[ApiController]', '[Controller]', '[Validate]', '[Api]'], 'correct_answer' => 0, 'explanation' => '[ApiController] включает автоматическую валидацию и model binding.', 'xp' => 10],
                    ['question' => 'Какой lifetime у DbContext?', 'type' => 'single', 'options' => ['Singleton', 'Scoped', 'Transient', 'None'], 'correct_answer' => 1, 'explanation' => 'DbContext — Scoped (один на HTTP запрос).', 'xp' => 10],
                    ['question' => 'Что делает [Authorize]?', 'type' => 'single', 'options' => ['Разрешает всем', 'Требует аутентификации', 'Блокирует запрос', 'Логирует'], 'correct_answer' => 1, 'explanation' => '[Authorize] требует аутентифицированного пользователя.', 'xp' => 5],
                    ['question' => 'Какой middleware добавляет Swagger UI?', 'type' => 'single', 'options' => ['UseSwagger()', 'UseSwaggerUI()', 'Оба', 'UseOpenApi()'], 'correct_answer' => 2, 'explanation' => 'UseSwagger() + UseSwaggerUI() = полная документация.', 'xp' => 10],
                    ['question' => 'Что такое Middleware pipeline?', 'type' => 'single', 'options' => ['Конвейер обработки запроса', 'База данных', 'Авторизация', 'Логирование'], 'correct_answer' => 0, 'explanation' => 'Middleware — последовательность обработчиков запроса.', 'xp' => 10],
                    ['question' => 'Какой HTTP статус для Created?', 'type' => 'single', 'options' => ['200', '201', '204', '301'], 'correct_answer' => 1, 'explanation' => '201 Created — стандарт для POST.', 'xp' => 5],
                    ['question' => 'Как получить параметр из URL?', 'type' => 'single', 'options' => ['[FromQuery]', '[FromBody]', '[FromRoute]', '[FromHeader]'], 'correct_answer' => 2, 'explanation' => '[FromRoute] — параметр из маршрута.', 'xp' => 10],
                    ['question' => 'Что такое Claim в JWT?', 'type' => 'single', 'options' => ['Заголовок', 'Утверждение о пользователе', 'Тип токена', 'Алгоритм'], 'correct_answer' => 1, 'explanation' => 'Claim — данные о пользователе в токене.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 6: БАЗЫ ДАННЫХ И DAPPER (4 lessons + quiz) =====================
        [
            'title' => '6.1 Dapper: установка и базовые запросы',
            'slug' => 'csharp-6-1-dapper',
            'type' => 'text',
            'sort_order' => 34,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Dapper: установка и базовые запросы

### Установка

```bash
dotnet add package Dapper
```

### Базовые запросы

```csharp
using Dapper;

public class ProductRepository(string connectionString)
{
    public async Task<IEnumerable<Product>> GetAllAsync()
    {
        using var connection = new SqlConnection(connectionString);
        return await connection.QueryAsync<Product>(
            "SELECT * FROM Products WHERE IsActive = 1");
    }

    public async Task<Product?> GetByIdAsync(int id)
    {
        using var connection = new SqlConnection(connectionString);
        return await connection.QueryFirstOrDefaultAsync<Product>(
            "SELECT * FROM Products WHERE Id = @Id", new { Id = id });
    }

    public async Task<int> CreateAsync(Product product)
    {
        using var connection = new SqlConnection(connectionString);
        var sql = """
            INSERT INTO Products (Name, Price, CategoryId)
            VALUES (@Name, @Price, @CategoryId);
            SELECT CAST(SCOPE_IDENTITY() as int)
            """;
        return await connection.QuerySingleAsync<int>(sql, product);
    }
}
```

### Ключевые выводы
- Dapper — микро-ORM от Stack Overflow
- `QueryAsync<T>` — возвращает коллекцию
- `QueryFirstOrDefaultAsync<T>` — один или null
- `ExecuteAsync` — команды (INSERT, UPDATE, DELETE)
- Анонимные объекты для параметров
- Высокая производительность (близко к ADO.NET)
### 🏠 Домашнее задание

1. **Dapper** — установите Dapper и создайте ProductRepository с CRUD
2. **QueryAsync** — используйте QueryAsync<T> для получения списка
3. **QueryFirstOrDefault** — используйте для получения одной записи
4. **ExecuteAsync** — используйте для INSERT/UPDATE/DELETE

📤 **Формат сдачи**: Репозиторий с Dapper.

C_DATA,
        ],
        [
            'title' => '6.2 Dapper: многозапросы, MultiMapping',
            'slug' => 'csharp-6-2-dapper-multi',
            'type' => 'text',
            'sort_order' => 35,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Dapper: многозапросы и MultiMapping

### Multi-mapping (OneToMany)

```csharp
public async Task<List<Order>> GetOrdersWithItemsAsync()
{
    using var connection = new SqlConnection(connectionString);
    var sql = """
        SELECT o.*, oi.*
        FROM Orders o
        LEFT JOIN OrderItems oi ON oi.OrderId = o.Id
        ORDER BY o.Id
        """;

    var orderDict = new Dictionary<int, Order>();

    var orders = await connection.QueryAsync<Order, OrderItem, Order>(
        sql,
        (order, item) =>
        {
            if (!orderDict.TryGetValue(order.Id, out var existing))
            {
                existing = order;
                existing.Items = [];
                orderDict.Add(existing.Id, existing);
            }
            if (item != null) existing.Items.Add(item);
            return existing;
        },
        splitOn: "Id");

    return orderDict.Values.ToList();
}
```

### Stored Procedures

```csharp
public async Task<IEnumerable<Product>> SearchProductsAsync(
    string? name, decimal? minPrice, decimal? maxPrice)
{
    using var connection = new SqlConnection(connectionString);
    return await connection.QueryAsync<Product>(
        "sp_SearchProducts",
        new { Name = name, MinPrice = minPrice, MaxPrice = maxPrice },
        commandType: CommandType.StoredProcedure);
}
```

### Ключевые выводы
- `QueryAsync<T1, T2, TResult>` — multi-mapping
- `splitOn` — разделение полей для разных типов
- Stored Procedures через `commandType`
- Dictionary для дедупликации при OneToMany
- Dapper + raw SQL = максимальная производительность
### 🏠 Домашнее задание

1. **Multi-mapping** — загрузите Order с OrderItems через QueryAsync<Order, OrderItem, Order>
2. **splitOn** — используйте splitOn для разделения колонок
3. **Dictionary** — используйте Dictionary для дедупликации при OneToMany
4. **Stored Procedure** — вызовите хранимую процедуру через Dapper

📤 **Формат сдачи**: Код с multi-mapping.

C_DATA,
        ],
        [
            'title' => '6.3 SQL Server vs PostgreSQL',
            'slug' => 'csharp-6-3-sql-comparison',
            'type' => 'text',
            'sort_order' => 36,
            'is_free' => false,
            'content' => <<<'C_DATA'
## SQL Server vs PostgreSQL

### Сравнение

| Критерий | SQL Server | PostgreSQL |
|----------|------------|------------|
| Лицензия | Платная (Express бесплатно) | Бесплатно |
| Платформы | Windows (Linux частично) | Все |
| JSON | JSON (с 2016) | Отличная поддержка |
| Full-text search | Да | Да |
| GIS/Гео | Отдельно | PostGIS |
| Производительность | Высокая | Высокая |
| Индексы | Clustered/Non-clustered | B-tree, Hash, GiST, GIN |
| Надёжность | Отличная | Отличная |

### EF Core с PostgreSQL

```bash
dotnet add package Npgsql.EntityFrameworkCore.PostgreSQL
```

```csharp
builder.Services.AddDbContext<AppDbContext>(options =>
    options.UseNpgsql(builder.Configuration.GetConnectionString("Postgres")));
```

### Ключевые выводы
- SQL Server — enterprise стандарт (.NET экосистема)
- PostgreSQL — open-source альтернатива
- Оба поддерживаются EF Core и Dapper
- Выбор зависит от бюджета и требований
- PostgreSQL лучше для JSON/GIS/open-source
### 🏠 Домашнее задание

1. **Сравнение** — запишите 5 ключевых отличий SQL Server от PostgreSQL
2. **Настройка** — настройте EF Core для работы с PostgreSQL
3. **Миграция** — выполните миграцию с PostgreSQL
4. **Выбор** — напишите, какую БД вы бы выбрали для нового проекта и почему

📤 **Формат сдачи**: Сравнительная таблица + настроенный EF Core с PostgreSQL.

C_DATA,
        ],
        [
            'title' => '6.4 Индексы и оптимизация запросов',
            'slug' => 'csharp-6-4-optimization',
            'type' => 'text',
            'sort_order' => 37,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Индексы и оптимизация запросов

### Индексы в EF Core

```csharp
// Fluent API — индекс
modelBuilder.Entity<Product>()
    .HasIndex(p => p.Name)
    .HasDatabaseName("IX_Products_Name");

// Составной индекс
modelBuilder.Entity<Product>()
    .HasIndex(p => new { p.CategoryId, p.Price })
    .HasDatabaseName("IX_Products_CategoryId_Price");

// Уникальный
modelBuilder.Entity<User>()
    .HasIndex(u => u.Email)
    .IsUnique();
```

### SQL Server индексы

```sql
-- Создание
CREATE INDEX IX_Products_Name ON Products(Name);
CREATE INDEX IX_Products_CategoryId_Price ON Products(CategoryId, Price) INCLUDE (Name);
CREATE UNIQUE INDEX IX_Users_Email ON Users(Email);

-- Поиск по индексу
SELECT * FROM Products WITH (INDEX(IX_Products_Name))
WHERE Name = 'Laptop';
```

### Ключевые выводы
- Индексы ускоряют SELECT, замедляют INSERT/UPDATE
- Составные индексы для фильтров по нескольким полям
- `Include` для покрытия запроса
- `HasIndex().IsUnique()` — уникальный индекс
- `EXPLAIN` / `SET STATISTICS IO ON` — анализ запросов
- Индексы на FOREIGN KEY — обязательно!
### 🏠 Домашнее задание

1. **Индекс** — создайте индекс для поля Name в EF Core
2. **Составной индекс** — создайте составной индекс для (CategoryId, Price)
3. **Уникальный** — создайте уникальный индекс для Email
4. **EXPLAIN** — выполните EXPLAIN для запроса и проанализируйте план

📤 **Формат сдачи**: Код индексов + анализ EXPLAIN.

C_DATA,
        ],

        // MODULE 6 QUIZ
        [
            'title' => '📝 Тест: Базы данных и Dapper',
            'slug' => 'quiz-csharp-6-db',
            'type' => 'quiz',
            'sort_order' => 38,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Базы данных и Dapper',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое Dapper?', 'type' => 'single', 'options' => ['ORM', 'Микро-ORM', 'Фреймворк', 'Библиотека логирования'], 'correct_answer' => 1, 'explanation' => 'Dapper — микро-ORM от Stack Overflow.', 'xp' => 10],
                    ['question' => 'Какой метод Dapper для одной записи?', 'type' => 'single', 'options' => ['QueryAsync', 'QueryFirstOrDefaultAsync', 'ExecuteAsync', 'QueryMultipleAsync'], 'correct_answer' => 1, 'explanation' => 'QueryFirstOrDefaultAsync — 1 запись или null.', 'xp' => 10],
                    ['question' => 'Что такое multi-mapping?', 'type' => 'single', 'options' => ['Несколько таблиц', 'Маппинг нескольких типов', 'Несколько запросов', 'Сложный JOIN'], 'correct_answer' => 1, 'explanation' => 'Multi-mapping — маппинг нескольких типов из одного запроса.', 'xp' => 15],
                    ['question' => 'Какой параметр для splitOn?', 'type' => 'single', 'options' => ['splitOn', 'split', 'separate', 'column'], 'correct_answer' => 0, 'explanation' => 'splitOn указывает колонку разделения типов.', 'xp' => 15],
                    ['question' => 'Какой индекс лучше для поиска по email?', 'type' => 'single', 'options' => ['Clustered', 'Unique', 'Non-clustered', 'Full-text'], 'correct_answer' => 1, 'explanation' => 'Unique index для email (уникальный + быстрый поиск).', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 7: ПРОДВИНУТЫЙ ASP.NET CORE (6 lessons + quiz) =====================
        [
            'title' => '7.1 Middleware и Pipeline',
            'slug' => 'csharp-7-1-middleware',
            'type' => 'text',
            'sort_order' => 39,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Middleware и Pipeline

### Кастомный Middleware

```csharp
// Middleware для обработки ошибок
public class ErrorHandlingMiddleware
{
    private readonly RequestDelegate _next;
    private readonly ILogger<ErrorHandlingMiddleware> _logger;

    public ErrorHandlingMiddleware(RequestDelegate next, ILogger<ErrorHandlingMiddleware> logger)
    {
        _next = next;
        _logger = logger;
    }

    public async Task InvokeAsync(HttpContext context)
    {
        try
        {
            await _next(context);
        }
        catch (NotFoundException ex)
        {
            context.Response.StatusCode = 404;
            await context.Response.WriteAsJsonAsync(new { error = ex.Message });
        }
        catch (ValidationException ex)
        {
            context.Response.StatusCode = 400;
            await context.Response.WriteAsJsonAsync(new { errors = ex.Errors });
        }
        catch (Exception ex)
        {
            _logger.LogError(ex, "Unhandled exception");
            context.Response.StatusCode = 500;
            await context.Response.WriteAsJsonAsync(new { error = "Internal server error" });
        }
    }
}

// Pipeline builder
app.UseMiddleware<ErrorHandlingMiddleware>();
app.UseMiddleware<RequestLoggingMiddleware>();
app.UseAuthentication();
app.UseAuthorization();
```

### Pipeline as code (minimal API)

```csharp
// Middleware через app.Use()
app.Use(async (context, next) =>
{
    var stopwatch = Stopwatch.StartNew();
    await next();
    stopwatch.Stop();
    context.Response.Headers["X-Response-Time"] = $"{stopwatch.ElapsedMilliseconds}ms";
});

// Branching
app.Map("/health", healthApp =>
{
    healthApp.Run(async context =>
    {
        await context.Response.WriteAsync("Healthy");
    });
});
```

### Ключевые выводы
- Middleware — каждый обрабатывает и вызывает следующий
- `_next(context)` — вызов следующего
- Try/catch в middleware для глобальной обработки
- Порядок регистрации важен!
- `app.Use()`, `app.Run()`, `app.Map()` для branching
- X-Response-Time — полезный заголовок
C_DATA,
        ],
        [
            'title' => '7.2 Background Services и Hangfire',
            'slug' => 'csharp-7-2-background',
            'type' => 'text',
            'sort_order' => 40,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Background Services и Hangfire

### BackgroundService

```csharp
public class CacheWarmupService(IServiceProvider services)
    : BackgroundService
{
    protected override async Task ExecuteAsync(CancellationToken stoppingToken)
    {
        while (!stoppingToken.IsCancellationRequested)
        {
            using var scope = services.CreateScope();
            var cache = scope.ServiceProvider.GetRequiredService<ICacheService>();
            await cache.WarmupAsync();
            await Task.Delay(TimeSpan.FromHours(1), stoppingToken);
        }
    }
}

// Регистрация
builder.Services.AddHostedService<CacheWarmupService>();
```

### Hangfire

```bash
dotnet add package Hangfire
dotnet add package Hangfire.SqlServer
```

```csharp
builder.Services.AddHangfire(config =>
    config.UseSqlServerStorage(builder.Configuration.GetConnectionString("Default")));
app.UseHangfireDashboard();
app.UseHangfireServer();

// Фоновые задачи
RecurringJob.AddOrUpdate<IEmailService>(
    "send-daily-report",
    service => service.SendDailyReportAsync(),
    Cron.Daily(8));

BackgroundJob.Enqueue<INotificationService>(
    service => service.SendWelcomeEmailAsync(userId));
```

### Ключевые выводы
- `BackgroundService` — встроенный таймер
- Hangfire — очереди + дашборд + recurring jobs
- `RecurringJob` — по расписанию
- `BackgroundJob` — одноразовая задача
- Дашборд Hangfire по `/hangfire`
- Scope для доступа к DI в фоне
C_DATA,
        ],
        [
            'title' => '7.3 SignalR: real-time WebSocket',
            'slug' => 'csharp-7-3-signalr',
            'type' => 'text',
            'sort_order' => 41,
            'is_free' => false,
            'content' => <<<'C_DATA'
## SignalR: real-time WebSocket

### Hub

```csharp
public class ChatHub : Hub
{
    public async Task SendMessage(string user, string message)
    {
        await Clients.All.SendAsync("ReceiveMessage", user, message);
    }

    public async Task JoinGroup(string groupName)
    {
        await Groups.AddToGroupAsync(Context.ConnectionId, groupName);
        await Clients.Group(groupName).SendAsync("Notify", $"{Context.UserIdentifier} joined");
    }

    public override async Task OnConnectedAsync()
    {
        await base.OnConnectedAsync();
        await Clients.Caller.SendAsync("Connected", Context.ConnectionId);
    }
}

// Регистрация
builder.Services.AddSignalR();
app.MapHub<ChatHub>("/chatHub");
```

### JavaScript клиент

```javascript
const connection = new signalR.HubConnectionBuilder()
    .withUrl("/chatHub", { accessTokenFactory: () => token })
    .build();

connection.on("ReceiveMessage", (user, message) => {
    console.log(`${user}: ${message}`);
});

connection.start().then(() => {
    connection.invoke("SendMessage", "Иван", "Привет!");
});
```

### Ключевые выводы
- SignalR — real-time (WebSocket с fallback)
- Hub — центральный класс для сообщений
- `Clients.All`, `Clients.Group`, `Clients.Caller`
- `OnConnectedAsync` — при подключении
- Groups для комнат чата
- JavaScript/TypeScript клиент через @microsoft/signalr
C_DATA,
        ],
        [
            'title' => '7.4 Кэширование: Memory Cache, Redis, Output Cache',
            'slug' => 'csharp-7-4-caching',
            'type' => 'text',
            'sort_order' => 42,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Кэширование: Memory Cache, Redis, Output Cache

### Memory Cache (встроенный)

```csharp
builder.Services.AddMemoryCache();

public class ProductService(IMemoryCache cache, AppDbContext db)
{
    public async Task<Product?> GetByIdAsync(int id)
    {
        return await cache.GetOrCreateAsync($"product-{id}", async entry =>
        {
            entry.AbsoluteExpirationRelativeToNow = TimeSpan.FromMinutes(10);
            entry.SlidingExpiration = TimeSpan.FromMinutes(2);
            entry.Priority = CacheItemPriority.High;
            return await db.Products.FindAsync(id);
        });
    }
}
```

### Redis

```bash
dotnet add package Microsoft.Extensions.Caching.StackExchangeRedis
```

```csharp
builder.Services.AddStackExchangeRedisCache(options =>
{
    options.Configuration = builder.Configuration.GetConnectionString("Redis");
    options.InstanceName = "TaskManager";
});

// IDistributedCache — те же методы, но распределённый
public class ProductCache(IDistributedCache cache, IMemoryCache local)
{
    public async Task<Product?> GetByIdAsync(int id)
    {
        // Local L1 + Redis L2
        var product = await cache.GetStringAsync($"product-{id}");
        if (product != null) return JsonSerializer.Deserialize<Product>(product);

        return null;  // load from DB
    }
}
```

### Output Cache (ASP.NET Core 7+)

```csharp
builder.Services.AddOutputCache();

app.UseOutputCache();

[HttpGet]
[OutputCache(Duration = 60, VaryByQueryKeys = ["page", "size"])]
public async Task<ActionResult<List<Product>>> GetAll(int page = 1, int size = 20) { ... }
```

### Ключевые выводы
- Memory Cache — быстрый, в памяти процесса
- Redis — распределённый, между серверами
- Output Cache — кэш HTTP ответов
- `GetOrCreateAsync` — атомарная операция
- Sliding vs Absolute expiration
- Политики: Priority, Size Limit
C_DATA,
        ],
        [
            'title' => '7.5 Serilog и логирование',
            'slug' => 'csharp-7-5-serilog',
            'type' => 'text',
            'sort_order' => 43,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Serilog и логирование

### Установка

```bash
dotnet add package Serilog.AspNetCore
dotnet add package Serilog.Sinks.Console
dotnet add package Serilog.Sinks.File
dotnet add package Serilog.Sinks.Seq
```

### Настройка

```csharp
Log.Logger = new LoggerConfiguration()
    .MinimumLevel.Information()
    .MinimumLevel.Override("Microsoft", LogEventLevel.Warning)
    .MinimumLevel.Override("Microsoft.AspNetCore", LogEventLevel.Warning)
    .Enrich.FromLogContext()
    .Enrich.WithMachineName()
    .Enrich.WithEnvironmentName()
    .WriteTo.Console(outputTemplate:
        "[{Timestamp:HH:mm:ss} {Level:u3}] {Message:lj}{NewLine}{Exception}")
    .WriteTo.File("logs/app-.log", rollingInterval: RollingInterval.Day)
    .WriteTo.Seq("http://localhost:5341")
    .CreateLogger();

builder.Host.UseSerilog();

// Использование
public class ProductsController(ILogger<ProductsController> logger) : ControllerBase
{
    [HttpGet("{id}")]
    public async Task<ActionResult<Product>> Get(int id)
    {
        logger.LogInformation("Getting product {ProductId}", id);
        try
        {
            var product = await service.GetByIdAsync(id);
            if (product == null)
            {
                logger.LogWarning("Product {ProductId} not found", id);
                return NotFound();
            }
            return product;
        }
        catch (Exception ex)
        {
            logger.LogError(ex, "Error getting product {ProductId}", id);
            throw;
        }
    }
}
```

### Seq — визуализация логов

```bash
docker run -d --name seq -e ACCEPT_EULA=Y -p 5341:80 datalust/seq:latest
# /logs — локальная директория
```

### Ключевые выводы
- Serilog — structured logging
- `{Property}` — структурированные поля (поиск по ним)
- `MinimumLevel.Override` — фильтр шумных логов
- Enrichers: MachineName, Environment, Thread
- Sinks: Console, File, Seq, Elasticsearch
- Seq — веб-интерфейс для логов
- Structured logging — поиск "ProductId = 123"
C_DATA,
        ],
        [
            'title' => '7.6 Health Checks и мониторинг',
            'slug' => 'csharp-7-6-health',
            'type' => 'text',
            'sort_order' => 44,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Health Checks и мониторинг

### Настройка Health Checks

```bash
dotnet add package Microsoft.Extensions.Diagnostics.HealthChecks
dotnet add package AspNetCore.HealthChecks.SqlServer
dotnet add package AspNetCore.HealthChecks.Redis
```

```csharp
builder.Services.AddHealthChecks()
    .AddDbContextCheck<AppDbContext>()
    .AddSqlServer(builder.Configuration.GetConnectionString("Default")!)
    .AddRedis(builder.Configuration.GetConnectionString("Redis")!)
    .AddUrlGroup(new Uri("https://api.example.com/health"), "External API");

app.MapHealthChecks("/health", new HealthCheckOptions
{
    ResponseWriter = async (context, report) =>
    {
        context.Response.ContentType = "application/json";
        var response = new
        {
            status = report.Status.ToString(),
            checks = report.Entries.Select(e => new
            {
                name = e.Key,
                status = e.Value.Status.ToString(),
                duration = e.Value.Duration.TotalMilliseconds
            }),
            totalDuration = report.TotalDuration.TotalMilliseconds
        };
        await context.Response.WriteAsJsonAsync(response);
    }
});
```

### Health Check UI

```bash
dotnet add package AspNetCore.HealthChecks.UI
dotnet add package AspNetCore.HealthChecks.UI.InMemory.Storage
dotnet add package AspNetCore.HealthChecks.UI.Client
```

```csharp
builder.Services.AddHealthChecksUI()
    .AddInMemoryStorage();
app.MapHealthChecksUI();

// /healthchecks-ui — дашборд
```

### Ключевые выводы
- Health Checks — мониторинг сервисов
- `AddDbContextCheck` — проверка БД
- `AddSqlServer` — проверка SQL Server
- `/health` — JSON с состоянием
- Health Checks UI — веб-дашборд
- Kubernetes liveness/readiness probes
C_DATA,
        ],

        // MODULE 7 QUIZ
        [
            'title' => '📝 Тест: Продвинутый ASP.NET Core',
            'slug' => 'quiz-csharp-7-advanced-web',
            'type' => 'quiz',
            'sort_order' => 45,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Продвинутый ASP.NET Core',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что делает BackgroundService?', 'type' => 'single', 'options' => ['HTTP запросы', 'Фоновые задачи', 'WebSocket', 'Кэширование'], 'correct_answer' => 1, 'explanation' => 'BackgroundService — фоновые задачи в ASP.NET Core.', 'xp' => 10],
                    ['question' => 'Какой библиотека для очередей?', 'type' => 'single', 'options' => ['SignalR', 'Hangfire', 'Serilog', 'Dapper'], 'correct_answer' => 1, 'explanation' => 'Hangfire — очереди + recurring jobs + дашборд.', 'xp' => 10],
                    ['question' => 'Что такое SignalR Hub?', 'type' => 'single', 'options' => ['ORM', 'WebSocket хаб', 'Middleware', 'Кэш'], 'correct_answer' => 1, 'explanation' => 'Hub — центр real-time коммуникации SignalR.', 'xp' => 10],
                    ['question' => 'Какой Cache распределённый?', 'type' => 'single', 'options' => ['IMemoryCache', 'IDistributedCache', 'OutputCache', 'ResponseCache'], 'correct_answer' => 1, 'explanation' => 'IDistributedCache — Redis, SQL Server и др.', 'xp' => 10],
                    ['question' => 'Что делает Serilog?', 'type' => 'single', 'options' => ['Кэширует', 'Логирует структурированно', 'Отправляет email', 'Мониторит'], 'correct_answer' => 1, 'explanation' => 'Serilog — structured logging library.', 'xp' => 10],
                    ['question' => 'Какой middleware для ошибок?', 'type' => 'single', 'options' => ['ExceptionHandler', 'ErrorHandling', 'DeveloperExceptionPage', 'UseExceptionHandler'], 'correct_answer' => 3, 'explanation' => 'UseExceptionHandler — глобальный обработчик ошибок.', 'xp' => 10],
                    ['question' => 'Что такое Health Check?', 'type' => 'single', 'options' => ['Проверка здоровья', 'Аудит', 'Логирование', 'Авторизация'], 'correct_answer' => 0, 'explanation' => 'Health Check — мониторинг состояния сервисов.', 'xp' => 5],
                    ['question' => 'Как добавить Output Cache?', 'type' => 'single', 'options' => ['AddMemoryCache', 'AddOutputCache', 'AddDistributedCache', 'AddResponseCache'], 'correct_answer' => 1, 'explanation' => 'AddOutputCache (ASP.NET Core 7+) — кэш HTTP ответов.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 8: ТЕСТИРОВАНИЕ (5 lessons + quiz) =====================
        [
            'title' => '8.1 xUnit и настройка тестов',
            'slug' => 'csharp-8-1-xunit',
            'type' => 'text',
            'sort_order' => 46,
            'is_free' => false,
            'content' => <<<'C_DATA'
## xUnit и настройка тестов

### Установка

```bash
dotnet new xunit -n Tests
dotnet add Tests/Tests.csproj reference src/MyApp/MyApp.csproj
dotnet add package Moq
dotnet add package FluentAssertions
dotnet add package Microsoft.AspNetCore.Mvc.Testing
```

### Базовый тест

```csharp
public class CalculatorTests
{
    [Fact]
    public void Add_ShouldReturnSum()
    {
        // Arrange
        var calculator = new Calculator();

        // Act
        var result = calculator.Add(2, 3);

        // Assert
        Assert.Equal(5, result);
    }

    [Theory]
    [InlineData(1, 2, 3)]
    [InlineData(10, 20, 30)]
    [InlineData(-1, 1, 0)]
    public void Add_WithMultipleInputs_ShouldReturnSum(int a, int b, int expected)
    {
        var result = new Calculator().Add(a, b);
        Assert.Equal(expected, result);
    }
}
```

### FluentAssertions

```csharp
result.Should().Be(5);
result.Should().BePositive();
result.Should().BeInRange(1, 10);

list.Should().HaveCount(3);
list.Should().Contain(item => item.IsActive);
list.Should().BeInAscendingOrder(x => x.Name);

exception.Should().Throw<ArgumentException>()
    .WithMessage("Value cannot be null");
```

### Ключевые выводы
- `[Fact]` — тест без параметров
- `[Theory]`/`[InlineData]` — с параметрами
- FluentAssertions — читаемые ассерты
- Arrange/Act/Assert — структура теста
- `dotnet test` — запуск всех тестов
C_DATA,
        ],
        [
            'title' => '8.2 Unit-тесты и Moq',
            'slug' => 'csharp-8-2-moq',
            'type' => 'text',
            'sort_order' => 47,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Unit-тесты и Moq

### Moq — создание моков

```csharp
public class ProductServiceTests
{
    [Fact]
    public async Task GetByIdAsync_ExistingProduct_ReturnsProduct()
    {
        // Arrange
        var mockRepo = new Mock<IProductRepository>();
        mockRepo.Setup(r => r.GetByIdAsync(1))
            .ReturnsAsync(new Product { Id = 1, Name = "Test", Price = 99.99m });

        var mockCache = new Mock<ICacheService>();
        mockCache.Setup(c => c.GetOrCreateAsync<Product>(It.IsAny<string>(), It.IsAny<Func<Task<Product>>>()))
            .ReturnsAsync((string key, Func<Task<Product>> factory) => await factory());

        var service = new ProductService(mockRepo.Object, mockCache.Object);

        // Act
        var result = await service.GetByIdAsync(1);

        // Assert
        result.Should().NotBeNull();
        result.Name.Should().Be("Test");
        mockRepo.Verify(r => r.GetByIdAsync(1), Times.Once);
    }

    [Fact]
    public async Task CreateAsync_ShouldCallRepository()
    {
        var mockRepo = new Mock<IProductRepository>();
        var mockCache = new Mock<ICacheService>();
        var service = new ProductService(mockRepo.Object, mockCache.Object);

        var product = new Product { Name = "New Product", Price = 50m };
        await service.CreateAsync(product);

        mockRepo.Verify(r => r.AddAsync(product), Times.Once);
        mockCache.Verify(c => c.RemoveAsync(It.IsAny<string>()), Times.Once);
    }
}
```

### Ключевые выводы
- `Mock<T>` — создание мока
- `Setup()` — настройка поведения
- `Verify()` — проверка вызовов
- `Times.Once`/`Times.Never` — количество
- `It.IsAny<T>()` — любой параметр
- `ReturnsAsync()` — асинхронный возврат
- Тестируйте сервисы, не контроллеры напрямую
C_DATA,
        ],
        [
            'title' => '8.3 Integration-тесты (WebApplicationFactory)',
            'slug' => 'csharp-8-3-integration',
            'type' => 'text',
            'sort_order' => 48,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Integration-тесты (WebApplicationFactory)

### Настройка

```csharp
public class CustomWebApplicationFactory : WebApplicationFactory<Program>
{
    protected override void ConfigureWebHost(IWebHostBuilder builder)
    {
        builder.UseEnvironment("Testing");
        builder.ConfigureServices(services =>
        {
            var descriptor = services.SingleOrDefault(
                d => d.ServiceType == typeof(DbContextOptions<AppDbContext>));
            if (descriptor != null) services.Remove(descriptor);

            services.AddDbContext<AppDbContext>(options =>
            {
                options.UseInMemoryDatabase("TestDb");
            });

            var sp = services.BuildServiceProvider();
            using var scope = sp.CreateScope();
            var db = scope.ServiceProvider.GetRequiredService<AppDbContext>();
            db.Database.EnsureCreated();
        });
    }
}
```

### Integration тесты

```csharp
public class ProductsApiTests : IClassFixture<CustomWebApplicationFactory>
{
    private readonly HttpClient _client;

    public ProductsApiTests(CustomWebApplicationFactory factory)
    {
        _client = factory.CreateClient();
    }

    [Fact]
    public async Task GetAll_ReturnsOk()
    {
        var response = await _client.GetAsync("/api/products");
        response.StatusCode.Should().Be(HttpStatusCode.OK);
    }

    [Fact]
    public async Task Create_WithValidData_ReturnsCreated()
    {
        var dto = new { Name = "Test", Price = 99.99m };
        var content = new StringContent(
            JsonSerializer.Serialize(dto),
            Encoding.UTF8,
            "application/json");

        var response = await _client.PostAsync("/api/products", content);
        response.StatusCode.Should().Be(HttpStatusCode.Created);
    }

    [Fact]
    public async Task Get_NonExisting_ReturnsNotFound()
    {
        var response = await _client.GetAsync("/api/products/999");
        response.StatusCode.Should().Be(HttpStatusCode.NotFound);
    }
}
```

### Ключевые выводы
- `WebApplicationFactory<T>` — интеграционные тесты
- InMemoryDatabase для тестов
- HttpClient для API тестов
- `IClassFixture` — shared context
- Проверяйте HTTP статусы и JSON тела
- Тестируйте реальные сценарии
C_DATA,
        ],
        [
            'title' => '8.4 Testcontainers для интеграционного тестирования',
            'slug' => 'csharp-8-4-testcontainers',
            'type' => 'text',
            'sort_order' => 49,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Testcontainers для интеграционного тестирования

### Установка

```bash
dotnet add package Testcontainers
dotnet add package Testcontainers.SqlServer
dotnet add package Testcontainers.Redis
```

### Использование

```csharp
public class SqlServerContainerTest : IAsyncLifetime
{
    private SqlServerContainer _sqlServer = null!;
    private string _connectionString = null!;

    public async Task InitializeAsync()
    {
        _sqlServer = new SqlServerBuilder()
            .WithImage("mcr.microsoft.com/mssql/server:2022-latest")
            .WithPassword("Your_STRONG!Passw0rd!")
            .Build();

        await _sqlServer.StartAsync();
        _connectionString = _sqlServer.GetConnectionString();
    }

    [Fact]
    public async Task Database_ShouldBeAccessible()
    {
        using var connection = new SqlConnection(_connectionString);
        await connection.OpenAsync();
        connection.State.Should().Be(ConnectionState.Open);
    }

    public async Task DisposeAsync()
    {
        await _sqlServer.DisposeAsync();
    }
}
```

### Ключевые выводы
- Testcontainers — Docker-контейнеры в тестах
- Реальная БД (не InMemory!)
- `IAsyncLifetime` — setup/teardown
- Поддерживает SQL Server, PostgreSQL, Redis и др.
- Медленнее InMemory, но точнее
- Идеально для интеграционных тестов
C_DATA,
        ],
        [
            'title' => '8.5 Тестирование ASP.NET Core Identity',
            'slug' => 'csharp-8-5-auth-testing',
            'type' => 'text',
            'sort_order' => 50,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Тестирование ASP.NET Core Identity

### Тест JWT авторизации

```csharp
public async Task GetProducts_WithValidToken_ReturnsOk()
{
    var client = _factory.CreateClient();

    // 1. Логинимся
    var loginDto = new { Email = "admin@test.com", Password = "Admin123!" };
    var loginContent = new StringContent(
        JsonSerializer.Serialize(loginDto), Encoding.UTF8, "application/json");

    var loginResponse = await client.PostAsync("/api/auth/login", loginContent);
    loginResponse.StatusCode.Should().Be(HttpStatusCode.OK);

    var token = await loginResponse.Content.ReadFromJsonAsync<LoginResponse>()!;
    client.DefaultRequestHeaders.Authorization =
        new AuthenticationHeaderValue("Bearer", token!.AccessToken);

    // 2. Делаем запрос
    var response = await client.GetAsync("/api/products");
    response.StatusCode.Should().Be(HttpStatusCode.OK);
}
```

### Ключевые выводы
- JWT токен в заголовке для тестов авторизации
- Сначала логин, потом тестируем
- `DefaultRequestHeaders.Authorization` — установка токена
- Тестируйте оба сценария: авторизован/не авторизован
- `HttpStatusCode.Forbidden` — недостаточно прав
C_DATA,
        ],

        // MODULE 8 QUIZ
        [
            'title' => '📝 Тест: Тестирование',
            'slug' => 'quiz-csharp-8-testing',
            'type' => 'quiz',
            'sort_order' => 51,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Тестирование C#',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой атрибут для параметризированного теста?', 'type' => 'single', 'options' => ['[Fact]', '[Theory]', '[Test]', '[Data]'], 'correct_answer' => 1, 'explanation' => '[Theory] + [InlineData] для параметризированных тестов.', 'xp' => 10],
                    ['question' => 'Что делает Mock<T>.Setup()?', 'type' => 'single', 'options' => ['Удаляет', 'Настраивает поведение', 'Проверяет', 'Создаёт'], 'correct_answer' => 1, 'explanation' => 'Setup настраивает поведение мока.', 'xp' => 10],
                    ['question' => 'Какой класс для интеграционных тестов ASP.NET?', 'type' => 'single', 'options' => ['WebApplicationFactory', 'TestServer', 'HttpClient', 'MockHttp'], 'correct_answer' => 0, 'explanation' => 'WebApplicationFactory<T> — интеграционные тесты API.', 'xp' => 10],
                    ['question' => 'Что делают Testcontainers?', 'type' => 'single', 'options' => ['Создают Docker-контейнеры в тестах', 'Мокают БД', 'Логируют запросы', 'Создают тестовые данные'], 'correct_answer' => 0, 'explanation' => 'Testcontainers — реальные Docker-сервисы в тестах.', 'xp' => 15],
                    ['question' => 'Как проверить что метод вызван ?', 'type' => 'single', 'options' => ['Verify()', 'Assert()', 'Check()', 'Validate()'], 'correct_answer' => 0, 'explanation' => 'Verify() проверяет, что метод был вызван.', 'xp' => 10],
                    ['question' => 'Что такое AAA в тестах?', 'type' => 'single', 'options' => ['Arrange-Act-Assert', 'Arrange-Apply-Assert', 'Action-Attribute-Assert', 'Arrange-Act-Attribute'], 'correct_answer' => 0, 'explanation' => 'Arrange (подготовка) → Act (действие) → Assert (проверка).', 'xp' => 5],
                    ['question' => 'Какую БД использовать в интеграционных тестах?', 'type' => 'single', 'options' => ['InMemory', 'Реальную БД', 'Testcontainer', 'Любой из вариантов'], 'correct_answer' => 3, 'explanation' => 'InMemory — быстро, Testcontainers — точно как в продакшене.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 9: АРХИТЕКТУРА И ПАТТЕРНЫ (5 lessons + quiz) =====================
        [
            'title' => '9.1 Clean Architecture',
            'slug' => 'csharp-9-1-clean-architecture',
            'type' => 'text',
            'sort_order' => 52,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Clean Architecture

### Слои Clean Architecture

```
┌─────────────────────────────────────┐
│          Domain Layer               │  (entities, enums, interfaces)
├─────────────────────────────────────┤
│        Application Layer             │  (use cases, DTOs, ports)
├─────────────────────────────────────┤
│        Infrastructure Layer          │  (EF Core, Repositories, External APIs)
├─────────────────────────────────────┤
│         Presentation Layer           │  (API, Controllers, Middleware)
└─────────────────────────────────────┘
```

### Domain Layer

```csharp
// Domain/Entities/Product.cs — нет зависимостей!
public class Product
{
    public int Id { get; private set; }
    public string Name { get; private set; }
    public decimal Price { get; private set; }

    public Product(string name, decimal price)
    {
        Name = name;
        Price = price;
    }

    public void UpdatePrice(decimal newPrice)
    {
        if (newPrice <= 0)
            throw new DomainException("Price must be positive");
        Price = newPrice;
    }
}
```

### Application Layer

```csharp
// Application/Interfaces/IProductRepository.cs
public interface IProductRepository
{
    Task<Product?> GetByIdAsync(int id);
    Task<IReadOnlyList<Product>> GetAllAsync();
    Task<int> AddAsync(Product product);
    Task UpdateAsync(Product product);
    Task DeleteAsync(int id);
}

// Application/UseCases/GetProductQuery.cs
public record GetProductQuery(int Id) : IRequest<ProductDto?>;

public class GetProductHandler(IProductRepository repo, IMapper mapper)
    : IRequestHandler<GetProductQuery, ProductDto?>
{
    public async Task<ProductDto?> Handle(GetProductQuery query, CancellationToken ct)
    {
        var product = await repo.GetByIdAsync(query.Id);
        return product == null ? null : mapper.Map<ProductDto>(product);
    }
}
```

### Ключевые выводы
- Domain — бизнес-логика, без внешних зависимостей
- Application — use cases, DTOs, CQRS
- Infrastructure — EF Core, внешние API, файлы
- Presentation — ASP.NET Core, Controllers
- Dependencies направлены внутрь (Domain)
- Интерфейсы в Application, реализация в Infrastructure
C_DATA,
        ],
        [
            'title' => '9.2 CQRS с MediatR',
            'slug' => 'csharp-9-2-cqrs',
            'type' => 'text',
            'sort_order' => 53,
            'is_free' => false,
            'content' => <<<'C_DATA'
## CQRS с MediatR

### Установка

```bash
dotnet add package MediatR
```

### Commands и Queries

```csharp
// CreateProductCommand.cs
public record CreateProductCommand(string Name, decimal Price, int CategoryId)
    : IRequest<int>;

public class CreateProductHandler(AppDbContext db)
    : IRequestHandler<CreateProductCommand, int>
{
    public async Task<int> Handle(CreateProductCommand cmd, CancellationToken ct)
    {
        var product = new Product(cmd.Name, cmd.Price, cmd.CategoryId);
        db.Products.Add(product);
        await db.SaveChangesAsync(ct);
        return product.Id;
    }
}

// GetProductQuery.cs
public record GetProductQuery(int Id) : IRequest<ProductDto?>;

public class GetProductHandler(AppDbContext db, IMapper mapper)
    : IRequestHandler<GetProductQuery, ProductDto?>
{
    public async Task<ProductDto?> Handle(GetProductQuery query, CancellationToken ct)
    {
        var product = await db.Products
            .ProjectTo<ProductDto>(mapper.ConfigurationProvider)
            .FirstOrDefaultAsync(p => p.Id == query.Id, ct);
        return product;
    }
}
```

### Использование в контроллере

```csharp
[ApiController]
[Route("api/products")]
public class ProductsController(IMediator mediator) : ControllerBase
{
    [HttpPost]
    public async Task<ActionResult<int>> Create(CreateProductCommand cmd)
    {
        var id = await mediator.Send(cmd);
        return CreatedAtAction(nameof(GetById), new { id }, id);
    }

    [HttpGet("{id}")]
    public async Task<ActionResult<ProductDto>> GetById(int id)
    {
        var product = await mediator.Send(new GetProductQuery(id));
        if (product == null) return NotFound();
        return product;
    }
}
```

### Pipeline Behaviors

```csharp
public class LoggingBehavior<TRequest, TResponse>
    : IPipelineBehavior<TRequest, TResponse>
    where TRequest : IRequest<TResponse>
{
    private readonly ILogger<LoggingBehavior<TRequest, TResponse>> _logger;

    public async Task<TResponse> Handle(
        TRequest request,
        RequestHandlerDelegate<TResponse> next,
        CancellationToken ct)
    {
        _logger.LogInformation("Handling {Request}", typeof(TRequest).Name);
        var response = await next();
        _logger.LogInformation("Handled {Request}", typeof(TRequest).Name);
        return response;
    }
}
```

### Ключевые выводы
- Command — изменение состояния (CUD)
- Query — чтение данных (R)
- MediatR — шина для CQRS
- `IRequest<TResponse>` — запрос/команда
- Pipeline Behaviors — cross-cutting (логирование, валидация)
- `IMediator.Send()` — отправка запроса
C_DATA,
        ],
        [
            'title' => '9.3 Repository + Unit of Work',
            'slug' => 'csharp-9-3-repository',
            'type' => 'text',
            'sort_order' => 54,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Repository + Unit of Work

### Generic Repository

```csharp
public interface IRepository<T> where T : class
{
    Task<T?> GetByIdAsync(int id);
    Task<IReadOnlyList<T>> GetAllAsync();
    Task<T> AddAsync(T entity);
    Task UpdateAsync(T entity);
    Task DeleteAsync(T entity);
}

public class Repository<T>(AppDbContext db) : IRepository<T> where T : class
{
    public async Task<T?> GetByIdAsync(int id) => await db.Set<T>().FindAsync(id);

    public async Task<IReadOnlyList<T>> GetAllAsync()
        => await db.Set<T>().AsNoTracking().ToListAsync();

    public async Task<T> AddAsync(T entity)
    {
        db.Set<T>().Add(entity);
        await db.SaveChangesAsync();
        return entity;
    }

    public Task UpdateAsync(T entity)
    {
        db.Entry(entity).State = EntityState.Modified;
        return db.SaveChangesAsync();
    }

    public Task DeleteAsync(T entity)
    {
        db.Set<T>().Remove(entity);
        return db.SaveChangesAsync();
    }
}
```

### Unit of Work

```csharp
public interface IUnitOfWork : IDisposable
{
    IRepository<Product> Products { get; }
    IRepository<Order> Orders { get; }
    IRepository<Category> Categories { get; }
    Task<int> SaveChangesAsync();
    Task BeginTransactionAsync();
    Task CommitAsync();
    Task RollbackAsync();
}

public class UnitOfWork(AppDbContext db) : IUnitOfWork
{
    private IRepository<Product>? _products;
    private IRepository<Order>? _orders;
    private IRepository<Category>? _categories;

    public IRepository<Product> Products =>
        _products ??= new Repository<Product>(db);

    public IRepository<Order> Orders =>
        _orders ??= new Repository<Order>(db);

    public IRepository<Category> Categories =>
        _categories ??= new Repository<Category>(db);

    public Task<int> SaveChangesAsync() => db.SaveChangesAsync();
    public Task BeginTransactionAsync() => db.Database.BeginTransactionAsync();
    public Task CommitAsync() => db.Database.CommitTransactionAsync();
    public Task RollbackAsync() => db.Database.RollbackTransactionAsync();
    public void Dispose() => db.Dispose();
}
```

### Ключевые выводы
- Repository — абстракция доступа к данным
- Unit of Work — транзакции + сохранение
- Generic Repository — переиспользуемый CRUD
- UoW координирует несколько репозиториев
- `SaveChangesAsync` — атомарное сохранение
- Необязательный паттерн (EF Core DbContext уже Unit of Work)
C_DATA,
        ],
        [
            'title' => '9.4 Result Pattern и Error Handling',
            'slug' => 'csharp-9-4-result-pattern',
            'type' => 'text',
            'sort_order' => 55,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Result Pattern и Error Handling

### Result Pattern

```csharp
public class Result<T>
{
    private Result(bool isSuccess, T? value, Error? error)
    {
        IsSuccess = isSuccess;
        Value = value;
        Error = error;
    }

    public bool IsSuccess { get; }
    public T? Value { get; }
    public Error? Error { get; }

    public static Result<T> Success(T value) => new(true, value, null);
    public static Result<T> Failure(Error error) => new(false, default, error);

    public TResult Match<TResult>(
        Func<T, TResult> onSuccess,
        Func<Error, TResult> onFailure)
        => IsSuccess ? onSuccess(Value!) : onFailure(Error!);
}

public record Error(string Code, string Message, int StatusCode = 400)
{
    public static Error NotFound(string entity, int id)
        => new("NOT_FOUND", $"{entity} with id {id} not found", 404);

    public static Error Validation(string message)
        => new("VALIDATION_ERROR", message, 400);
}

// Использование
public async Task<Result<Product>> GetProductAsync(int id)
{
    var product = await _db.Products.FindAsync(id);
    return product != null
        ? Result<Product>.Success(product)
        : Result<Product>.Failure(Error.NotFound("Product", id));
}

// В контроллере
[HttpGet("{id}")]
public async Task<ActionResult<Product>> GetById(int id)
{
    var result = await _service.GetProductAsync(id);
    return result.Match<ActionResult>(
        onSuccess: product => Ok(product),
        onFailure: error => StatusCode(error.StatusCode, new { error.Code, error.Message })
    );
}
```

### Ключевые выводы
- Result<T> — явная обработка ошибок без исключений
- Error — код + сообщение + HTTP статус
- `Match()` — функциональный подход
- Record для Error (value equality)
- Исключения только для exceptional ситуаций
- Result pattern делает код предсказуемым
C_DATA,
        ],
        [
            'title' => '9.5 Микросервисы: gRPC, RabbitMQ',
            'slug' => 'csharp-9-5-microservices',
            'type' => 'text',
            'sort_order' => 56,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Микросервисы: gRPC, RabbitMQ

### gRPC

```bash
dotnet add package Grpc.AspNetCore
dotnet add package Google.Protobuf
dotnet add package Grpc.Tools
```

```protobuf
// Protos/product.proto
syntax = "proto3";

service ProductService {
    rpc GetProduct (ProductRequest) returns (ProductResponse);
    rpc ListProducts (Empty) returns (ProductList);
}

message ProductRequest {
    int32 id = 1;
}
message ProductResponse {
    int32 id = 1;
    string name = 2;
    double price = 3;
}
```

```csharp
// Services/ProductGrpcService.cs
public class ProductGrpcService(AppDbContext db)
    : ProductService.ProductServiceBase
{
    public override async Task<ProductResponse> GetProduct(
        ProductRequest request, ServerCallContext context)
    {
        var product = await db.Products.FindAsync(request.Id);
        if (product == null)
            throw new RpcException(new Status(StatusCode.NotFound, "Product not found"));

        return new ProductResponse
        {
            Id = product.Id,
            Name = product.Name,
            Price = (double)product.Price
        };
    }
}
```

### RabbitMQ

```bash
dotnet add package RabbitMQ.Client
```

```csharp
// Event Bus
public interface IEventBus
{
    Task PublishAsync<T>(T @event) where T : class;
    void Subscribe<T, TH>() where T : class where TH : IEventHandler<T>;
}

// Publisher
public class OrderCreatedEvent(int orderId)
{
    public int OrderId { get; } = orderId;
}

await eventBus.PublishAsync(new OrderCreatedEvent(order.Id));

// Consumer
public class OrderCreatedHandler(IEmailService email)
    : IEventHandler<OrderCreatedEvent>
{
    public async Task HandleAsync(OrderCreatedEvent @event)
    {
        await email.SendOrderConfirmationAsync(@event.OrderId);
    }
}
```

### Ключевые выводы
- gRPC — быстрый межсервисный протокол (HTTP/2, Protobuf)
- RabbitMQ — брокер сообщений для событий
- Event Bus — абстракция над RabbitMQ
- gRPC для синхронных вызовов
- RabbitMQ для async событий
- Микросервисы = независимый деплой + слабая связанность
C_DATA,
        ],

        // MODULE 9 QUIZ
        [
            'title' => '📝 Тест: Архитектура и паттерны',
            'slug' => 'quiz-csharp-9-architecture',
            'type' => 'quiz',
            'sort_order' => 57,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Архитектура и паттерны',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой слой содержит бизнес-логику в Clean Architecture?', 'type' => 'single', 'options' => ['Infrastructure', 'Domain', 'Application', 'Presentation'], 'correct_answer' => 2, 'explanation' => 'Application Layer — use cases, бизнес-логика.', 'xp' => 10],
                    ['question' => 'Что такое CQRS?', 'type' => 'single', 'options' => ['Разделение чтения и записи', 'ORM', 'Фреймворк', 'БД'], 'correct_answer' => 0, 'explanation' => 'CQRS — Command Query Responsibility Segregation.', 'xp' => 10],
                    ['question' => 'Что делает MediatR?', 'type' => 'single', 'options' => ['ORM', 'Шина сообщений для CQRS', 'Логирование', 'Кэширование'], 'correct_answer' => 1, 'explanation' => 'MediatR — in-process messaging bus.', 'xp' => 10],
                    ['question' => 'Что такое Result Pattern?', 'type' => 'single', 'options' => ['Возврат успеха/ошибки без исключений', 'Паттерн БД', 'Паттерн логирования', 'Паттерн кэширования'], 'correct_answer' => 0, 'explanation' => 'Result<T> — явный возврат успеха или ошибки.', 'xp' => 10],
                    ['question' => 'Что такое Unit of Work?', 'type' => 'single', 'options' => ['Один рабочий процесс', 'Координация операций с БД', 'Один запрос', 'Одна транзакция'], 'correct_answer' => 1, 'explanation' => 'UoW координирует несколько репозиториев в одной транзакции.', 'xp' => 15],
                    ['question' => 'Что использует gRPC?', 'type' => 'single', 'options' => ['HTTP/1.1 + JSON', 'HTTP/2 + Protobuf', 'WebSocket', 'TCP'],
                'correct_answer' => 1, 'explanation' => 'gRPC использует HTTP/2 и Protobuf.', 'xp' => 10],
                    ['question' => 'Какой брокер сообщений популярен с .NET?', 'type' => 'single', 'options' => ['RabbitMQ', 'Kafka', 'ActiveMQ', 'Все перечисленные'], 'correct_answer' => 3, 'explanation' => 'RabbitMQ, Kafka, ActiveMQ — все поддерживаются .NET.', 'xp' => 10],
                    ['question' => 'Что такое Pipeline Behavior в MediatR?', 'type' => 'single', 'options' => ['Сквозная функциональность', 'Маршрутизация', 'Авторизация', 'Валидация'], 'correct_answer' => 0, 'explanation' => 'Pipeline Behaviors — cross-cutting (логирование, валидация, кэш).', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 10: ФИНАЛЬНЫЙ ПРОЕКТ (6 lessons + final quiz) =====================
        [
            'title' => '10.1 Проектируем архитектуру Task Manager API',
            'slug' => 'csharp-10-1-architecture',
            'type' => 'text',
            'sort_order' => 58,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Проектируем архитектуру Task Manager API

### Структура проекта

```
TaskManager/
├── TaskManager.Domain/           # Domain Layer
│   ├── Entities/
│   ├── Enums/
│   └── Interfaces/
├── TaskManager.Application/      # Application Layer
│   ├── Commands/
│   ├── Queries/
│   ├── DTOs/
│   └── Interfaces/
├── TaskManager.Infrastructure/   # Infrastructure Layer
│   ├── Data/
│   │   ├── AppDbContext.cs
│   │   └── Repositories/
│   └── Services/
├── TaskManager.Api/               # Presentation Layer
│   ├── Controllers/
│   ├── Middleware/
│   └── Program.cs
└── TaskManager.Tests/             # Tests
```

### Сущности

| Сущность | Свойства |
|----------|----------|
| Project | Id, Title, Description, Status, OwnerId, CreatedAt |
| TaskItem | Id, Title, Description, Status, Priority, Deadline, ProjectId, AssigneeId |
| Comment | Id, Body, AuthorId, TaskId, CreatedAt |
| User | Id, Email, Password, FullName, Role |

### Ключевые выводы
- Clean Architecture + CQRS
- 4 сущности: Project, TaskItem, Comment, User
- 4 слоя: Domain, Application, Infrastructure, API
- MediatR для CQRS
- EF Core для доступа к данным
- xUnit + Moq для тестов
C_DATA,
        ],
        [
            'title' => '10.2 Настройка проекта и DI',
            'slug' => 'csharp-10-2-setup',
            'type' => 'text',
            'sort_order' => 59,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Настройка проекта и DI

### Program.cs

```csharp
var builder = WebApplication.CreateBuilder(args);

// Services
builder.Services.AddControllers();
builder.Services.AddEndpointsApiExplorer();
builder.Services.AddSwaggerGenWithJwt();

// Database
builder.Services.AddDbContext<AppDbContext>(options =>
    options.UseSqlServer(builder.Configuration.GetConnectionString("Default")));

// CQRS
builder.Services.AddMediatR(cfg =>
    cfg.RegisterServicesFromAssembly(typeof(CreateProjectCommand).Assembly));

// Validation
builder.Services.AddValidatorsFromAssembly(typeof(CreateProjectValidator).Assembly);

// Auth
builder.Services.AddAuthentication(JwtBearerDefaults.AuthenticationScheme)
    .AddJwtBearer(options => { /* ... */ });
builder.Services.AddAuthorization();

// AutoMapper
builder.Services.AddAutoMapper(typeof(MappingProfile));

// CORS
builder.Services.AddCors(options =>
{
    options.AddPolicy("AllowAll", policy =>
        policy.AllowAnyOrigin().AllowAnyMethod().AllowAnyHeader());
});

var app = builder.Build();

if (app.Environment.IsDevelopment())
{
    app.UseSwagger();
    app.UseSwaggerUI();
}

app.UseHttpsRedirection();
app.UseCors("AllowAll");
app.UseAuthentication();
app.UseAuthorization();
app.MapControllers();
app.MapHealthChecks("/health");

app.Run();
```

### Ключевые выводы
- `CreateBuilder` — точка входа
- Модули: EF Core, MediatR, FluentValidation, AutoMapper, Swagger
- CORS для SPA клиентов
- Health Checks для мониторинга
- JWT Authentication
- Все через DI контейнер
C_DATA,
        ],
        [
            'title' => '10.3 Реализация Domain и Application',
            'slug' => 'csharp-10-3-domain-app',
            'type' => 'text',
            'sort_order' => 60,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Реализация Domain и Application

### Domain Entity

```csharp
public class Project
{
    public int Id { get; private set; }
    public string Title { get; private set; }
    public string? Description { get; private set; }
    public ProjectStatus Status { get; private set; }
    public int OwnerId { get; private set; }
    public DateTime CreatedAt { get; private set; }

    private Project() { }  // EF Core

    public Project(string title, int ownerId, string? description = null)
    {
        Title = title;
        OwnerId = ownerId;
        Description = description;
        Status = ProjectStatus.Active;
        CreatedAt = DateTime.UtcNow;
    }

    public void Archive()
    {
        Status = ProjectStatus.Archived;
    }

    public void UpdateDetails(string title, string? description)
    {
        Title = title;
        Description = description;
    }
}

public enum ProjectStatus { Active, Archived, Completed }
```

### Application Commands

```csharp
public record CreateProjectCommand(
    string Title,
    string? Description
) : IRequest<int>;

public class CreateProjectHandler(AppDbContext db, ICurrentUserService currentUser)
    : IRequestHandler<CreateProjectCommand, int>
{
    public async Task<int> Handle(CreateProjectCommand cmd, CancellationToken ct)
    {
        var project = new Project(cmd.Title, currentUser.UserId, cmd.Description);
        db.Projects.Add(project);
        await db.SaveChangesAsync(ct);
        return project.Id;
    }
}

public class CreateProjectValidator : AbstractValidator<CreateProjectCommand>
{
    public CreateProjectValidator()
    {
        RuleFor(p => p.Title)
            .NotEmpty().WithMessage("Title is required")
            .MaximumLength(200).WithMessage("Max 200 characters");
    }
}
```

### Ключевые выводы
- Domain сущности с бизнес-логикой
- Private set + private constructor для EF Core
- Commands с валидацией через FluentValidation
- `ICurrentUserService` — получение текущего пользователя
- Domain events через MediatR
C_DATA,
        ],
        [
            'title' => '10.4 Реализация Infrastructure и API',
            'slug' => 'csharp-10-4-infrastructure-api',
            'type' => 'text',
            'sort_order' => 61,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Реализация Infrastructure и API

### Infrastructure

```csharp
// Infrastructure/Data/AppDbContext.cs
public class AppDbContext(DbContextOptions<AppDbContext> options) : DbContext(options)
{
    public DbSet<Project> Projects => Set<Project>();
    public DbSet<TaskItem> Tasks => Set<TaskItem>();
    public DbSet<Comment> Comments => Set<Comment>();

    protected override void OnModelCreating(ModelBuilder modelBuilder)
    {
        modelBuilder.ApplyConfigurationsFromAssembly(typeof(AppDbContext).Assembly);
    }
}

// Infrastructure/Services/CurrentUserService.cs
public class CurrentUserService(IHttpContextAccessor httpContext) : ICurrentUserService
{
    public int UserId => int.Parse(
        httpContext.HttpContext?.User.FindFirst(ClaimTypes.NameIdentifier)?.Value ?? "0");
}
```

### API Controller

```csharp
[ApiController]
[Route("api/projects")]
[Authorize]
public class ProjectsController(IMediator mediator) : ControllerBase
{
    [HttpPost]
    public async Task<ActionResult<int>> Create(CreateProjectCommand cmd)
    {
        var id = await mediator.Send(cmd);
        return CreatedAtAction(nameof(GetById), new { id }, id);
    }

    [HttpGet("{id}")]
    public async Task<ActionResult<ProjectDto>> GetById(int id)
    {
        var project = await mediator.Send(new GetProjectQuery(id));
        if (project == null) return NotFound();
        return project;
    }

    [HttpGet]
    public async Task<ActionResult<List<ProjectDto>>> GetAll()
    {
        return await mediator.Send(new GetProjectsQuery());
    }

    [HttpPut("{id}")]
    public async Task<IActionResult> Update(int id, UpdateProjectCommand cmd)
    {
        if (id != cmd.Id) return BadRequest();
        await mediator.Send(cmd);
        return NoContent();
    }

    [HttpDelete("{id}")]
    public async Task<IActionResult> Delete(int id)
    {
        await mediator.Send(new DeleteProjectCommand(id));
        return NoContent();
    }
}
```

### Ключевые выводы
- Infrastructure — EF Core, внешние сервисы
- `IHttpContextAccessor` для получения пользователя
- API Controller с MediatR
- `[Authorize]` для защиты
- CRUD через Commands/Queries
C_DATA,
        ],
        [
            'title' => '10.5 Docker и деплой',
            'slug' => 'csharp-10-5-deploy',
            'type' => 'text',
            'sort_order' => 62,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Docker и деплой

### Dockerfile

```dockerfile
# Stage 1: Build
FROM mcr.microsoft.com/dotnet/sdk:8.0 AS build
WORKDIR /src
COPY ["TaskManager.Api/TaskManager.Api.csproj", "TaskManager.Api/"]
COPY ["TaskManager.Application/TaskManager.Application.csproj", "TaskManager.Application/"]
COPY ["TaskManager.Infrastructure/TaskManager.Infrastructure.csproj", "TaskManager.Infrastructure/"]
COPY ["TaskManager.Domain/TaskManager.Domain.csproj", "TaskManager.Domain/"]
RUN dotnet restore

COPY . .
RUN dotnet publish -c Release -o /app

# Stage 2: Runtime
FROM mcr.microsoft.com/dotnet/aspnet:8.0 AS runtime
WORKDIR /app
COPY --from=build /app .
EXPOSE 80
ENV ASPNETCORE_ENVIRONMENT=Production
ENTRYPOINT ["dotnet", "TaskManager.Api.dll"]
```

### docker-compose.yml

```yaml
version: '3.8'

services:
  api:
    build: .
    ports:
      - "5000:80"
    environment:
      ASPNETCORE_ENVIRONMENT: Production
      ConnectionStrings__Default: "Server=db;Database=TaskManager;User Id=sa;Password=Your_STRONG!Passw0rd!;TrustServerCertificate=true"
    depends_on:
      - db
      - redis

  db:
    image: mcr.microsoft.com/mssql/server:2022-latest
    environment:
      ACCEPT_EULA: "Y"
      SA_PASSWORD: "Your_STRONG!Passw0rd!"
      MSSQL_PID: Express
    ports:
      - "1433:1433"
    volumes:
      - sql_data:/var/opt/mssql

  redis:
    image: redis:7-alpine
    ports:
      - "6379:6379"

volumes:
  sql_data:
```

### GitHub Actions

```yaml
name: Build and Deploy

on:
  push:
    branches: [main]

jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - uses: actions/setup-dotnet@v4
        with:
          dotnet-version: '8.0.x'
      - run: dotnet restore
      - run: dotnet build --no-restore --configuration Release
      - run: dotnet test --no-build --configuration Release

  deploy:
    needs: test
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - uses: acr/setup-docker@v1
      - run: docker build -t taskmanager-api .
      - run: docker tag taskmanager-api myregistry.azurecr.io/taskmanager-api:${{ github.sha }}
      - run: docker push myregistry.azurecr.io/taskmanager-api:${{ github.sha }}
```

### Ключевые выводы
- Multi-stage Docker build (sdk → build → aspnet)
- docker-compose для локальной разработки
- SQL Server + Redis в контейнерах
- GitHub Actions для CI/CD
- `ASPNETCORE_ENVIRONMENT=Production` для прода
- Connection Strings через ENV
C_DATA,
        ],
        [
            'title' => '10.6 Заключение и ресурсы',
            'slug' => 'csharp-10-6-conclusion',
            'type' => 'text',
            'sort_order' => 63,
            'is_free' => false,
            'content' => <<<'C_DATA'
## Заключение и ресурсы

🎉 **Поздравляю! Вы прошли полный курс C# .NET!**

### Что вы узнали

**Модули 1-3**: C# язык — типы, ООП, generics, LINQ, async/await, pattern matching
**Модуль 4**: Entity Framework Core — миграции, отношения, оптимизация
**Модули 5-7**: ASP.NET Core — Controllers, DI, JWT, SignalR, кэширование
**Модуль 8**: Тестирование — xUnit, Moq, интеграционные тесты, Testcontainers
**Модуль 9**: Архитектура — Clean Architecture, CQRS, MediatR, Result Pattern
**Модуль 10**: Финальный проект — Task Manager API с нуля до деплоя

### Следующие шаги

1. **Создайте свой проект** — примените Clean Architecture + CQRS
2. **.NET MAUI** — мобильные приложения на C#
3. **Blazor** — full-stack веб на C# (без JavaScript)
4. **Azure** — облачный деплой .NET приложений
5. **Open Source** — вклад в .NET репозитории на GitHub

### Ресурсы

- 📚 [Microsoft Learn](https://learn.microsoft.com/dotnet) — официальная документация
- 🎓 [.NET Academy](https://dotnet.microsoft.com/learn) — бесплатные курсы
- 📖 [C# 12 in a Nutshell](https://www.oreilly.com/library/view/c-12-in/9781098147435/) — лучшая книга
- 💬 [.NET Discord](https://discord.gg/dotnet) — сообщество
- 🐦 [@dotnet](https://twitter.com/dotnet) — новости
- 📦 [NuGet](https://www.nuget.org) — пакеты

---

> "C# — это элегантность Java с мощью C++ и продуктивностью Python."  
> — Сообщество .NET разработчиков
C_DATA,
        ],

        // FINAL QUIZ
        [
            'title' => '📝 Финальный тест: C# .NET Master',
            'slug' => 'quiz-csharp-final',
            'type' => 'quiz',
            'sort_order' => 64,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Финальный тест: C# .NET Master',
                'passing_score' => 80,
                'questions' => [
                    ['question' => 'Какая версия C# последняя?', 'type' => 'single', 'options' => ['C# 10', 'C# 11', 'C# 12', 'C# 13'], 'correct_answer' => 2, 'explanation' => 'C# 12 — последняя стабильная (2023).', 'xp' => 5],
                    ['question' => 'Какой тип лучше для денежных расчётов?', 'type' => 'single', 'options' => ['float', 'double', 'decimal', 'int'], 'correct_answer' => 2, 'explanation' => 'decimal — точные денежные расчёты.', 'xp' => 10],
                    ['question' => 'Что делает LINQ Select?', 'type' => 'single', 'options' => ['Фильтрует', 'Проецирует', 'Сортирует', 'Группирует'], 'correct_answer' => 1, 'explanation' => 'Select — проекция (трансформация) элементов.', 'xp' => 10],
                    ['question' => 'Какой паттерн разделяет чтение и запись?', 'type' => 'single', 'options' => ['MVC', 'CQRS', 'MVVM', 'Repository'], 'correct_answer' => 1, 'explanation' => 'CQRS — Command Query Responsibility Segregation.', 'xp' => 10],
                    ['question' => 'Что такое MediatR?', 'type' => 'single', 'options' => ['ORM', 'CQRS шина', 'Фреймворк', 'База данных'], 'correct_answer' => 1, 'explanation' => 'MediatR — шина для CQRS (in-process messaging).', 'xp' => 10],
                    ['question' => 'Какой фреймворк для real-time?', 'type' => 'single', 'options' => ['SignalR', 'WebSocket', 'gRPC', 'REST'], 'correct_answer' => 0, 'explanation' => 'SignalR — real-time (WebSocket, Server-Sent Events, Long Polling).', 'xp' => 10],
                    ['question' => 'Что такое Dapper?', 'type' => 'single', 'options' => ['ORM', 'Микро-ORM', 'Шаблонизатор', 'Тестовый фреймворк'], 'correct_answer' => 1, 'explanation' => 'Dapper — микро-ORM от Stack Overflow.', 'xp' => 10],
                    ['question' => 'Какой метод для массового обновления в EF Core?', 'type' => 'single', 'options' => ['UpdateRange', 'ExecuteUpdate', 'BulkUpdate', 'MassUpdate'], 'correct_answer' => 1, 'explanation' => 'ExecuteUpdate (EF Core 7+) — массовое обновление без загрузки.', 'xp' => 15],
                    ['question' => 'Какой инструмент для интеграционных тестов с реальной БД?', 'type' => 'single', 'options' => ['InMemory', 'Testcontainers', 'SQLite', 'Mock'], 'correct_answer' => 1, 'explanation' => 'Testcontainers — Docker-контейнеры в тестах.', 'xp' => 15],
                    ['question' => 'Что такое BackgroundService?', 'type' => 'single', 'options' => ['HTTP запросы', 'Фоновые задачи', 'WebSocket', 'Кэш'], 'correct_answer' => 1, 'explanation' => 'BackgroundService — фоновые задачи в ASP.NET Core.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
    ],
];
