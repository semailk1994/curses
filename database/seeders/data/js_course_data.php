<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 4,
        'title' => 'JavaScript: Полный курс от нуля до продвинутого уровня',
        'slug' => 'js-polnyj-kurs-ot-nulya-do-pro',
        'description' => 'Исчерпывающий курс по JavaScript — 60 уроков: основы, функции, массивы, объекты, DOM, ООП, асинхронность, модули, паттерны, Functional Programming. Каждый урок с примерами кода, объяснениями и тестами.',
        'full_description' => <<<'COURSE_DATA'
## О курсе

JavaScript — язык программирования номер один в мире. На нём работают все современные веб-приложения, серверные платформы (Node.js), мобильные приложения (React Native), десктопные приложения (Electron) и даже игры.

Этот курс — самый подробный ресурс для изучения JavaScript. Он охватывает всё: от первой переменной до продвинутых паттернов проектирования.

## Программа курса

### Модуль 0: Введение в JavaScript
- Что такое JavaScript и история его создания
- Где применяется JS: фронтенд, бэкенд, мобильная разработка
- Настройка среды: VS Code, браузер, Node.js

### Модуль 1: Основы JavaScript
- Переменные: let, const, var — разница и когда что использовать
- Типы данных: string, number, boolean, null, undefined, symbol, bigint, object
- Операторы: арифметические, сравнения, логические, присваивания
- Условия: if/else, switch, тернарный оператор
- Циклы: for, while, do...while, for...of, for...in
- Шаблонные строки и работа со строками

### Модуль 2: Функции
- Три способа объявления: declaration, expression, arrow
- Параметры: по умолчанию, rest-оператор, деструктуризация
- Стрелочные функции: синтаксис, отличия, когда использовать
- Замыкания (closures): принцип работы, области видимости
- Рекурсия: базовые случаи, деревья, перебор структур
- Колбэки и функции высшего порядка

### Модуль 3: Массивы и объекты
- Деструктуризация массивов и объектов
- Spread/Rest операторы: расширение и сбор
- Методы массивов: map, filter, reduce, find, sort, flat
- JSON и сериализация данных
- Методы объектов: Object.keys, values, entries, assign, freeze
- Глубокое и поверхностное копирование

### Модуль 4: DOM (Document Object Model)
- Выбор элементов: getElementById, querySelector, querySelectorAll
- Создание, вставка и удаление элементов
- События: addEventListener, всплытие, делегирование
- Формы: FormData, валидация, файлы, drag & drop
- CSS через JavaScript: классы, стили, getComputedStyle
- Атрибуты и data-свойства

### Модуль 5: ООП в JavaScript
- Классы: constructor, методы, поля, getters/setters
- Наследование: extends, super, переопределение методов
- Приватные свойства (#):真正的 инкапсуляция
- Static методы и свойства класса
- Прототипы и цепочка прототипов
- instanceof, typeof и проверка типов

### Модуль 6: Асинхронность
- Callbacks и проблема callback hell
- Промисы (Promises): создание, then/catch/finally
- async/await: синтаксис, обработка ошибок, параллельность
- Fetch API: GET, POST, PUT, DELETE, PATCH
- Параллельные запросы: Promise.all, Promise.race, Promise.any
- AbortController и таймауты запросов

### Модуль 7: Модули и ES6+
- import/export: именованный, дефолтный, re-export
- Динамические импорты и lazy loading
- Optional chaining (?.) и Nullish coalescing (??)
- WeakMap, WeakSet, WeakRef: слабые ссылки
- Symbol: уникальные идентификаторы

### Модуль 8: Продвинутые концепции
- Event Loop: синхронный код, микротаски, макротаски
- this: контекст вызова, call, apply, bind
- Паттерны: Singleton, Observer, Factory, Strategy
- Мемоизация и оптимизация производительности
- Генераторы и итераторы
- Proxy и Reflect

### Модуль 9: Функциональное программирование
- Чистые функции и иммутабельность
- Композиция функций и pipe
- Каррирование и частичное применение
- Декомпозиция: partial, compose, pipe

### Модуль 10: Типы данных и структуры данных
- BigInt: работа с большими числами
- Symbol: уникальные ключи и well-known symbols
- Set и Map: когда использовать
- WeakMap и WeakSet: слабые ссылки

### Модуль 11: Паттерны и архитектура
- Module Pattern и IIFE
- Revealing Module Pattern
- Модульность в JavaScript: ESM vs CommonJS
- Хранилища: localStorage, sessionStorage, IndexedDB

## Чему вы научитесь
- Писать чистый, читаемый JavaScript-код на ES6+
- Понимать разницу между let, const, var и когда что использовать
- Работать с DOM: создавать, изменять, удалять элементы
- Обрабатывать события и использовать делегирование
- Использовать async/await и Promises для асинхронных операций
- Применять ООП: классы, наследование, инкапсуляция
- Работать с Fetch API для HTTP-запросов
- Понимать Event Loop и микротаски
- Использовать модули (import/export)
- Применять паттерны проектирования в реальных проектах
- Работать с функциональным программированием
- Оптимизировать производительность приложений

## Для кого этот курс
- Начинающие разработчики, которые хотят освоить JavaScript
- HTML/CSS разработчики, которые хотят добавить интерактивность
- Те, кто планирует изучать React/Vue/Angular/Svelte
- Разработчики других языков, которые хотят перейти на JavaScript
- Все, кто хочет глубоко понять JavaScript
COURSE_DATA,
        'level' => 'beginner',
        'language' => 'ru',
        'price' => 0,
        'subscription_required' => false,
        'duration' => 24000,
        'lessons_count' => 60,
        'featured' => true,
        'featured_image' => '/curses/javascript.png',
        'status' => 'published',
        'published_at' => 'now',
        'requirements' => json_encode([
            'Базовые знания HTML/CSS',
            'Текстовый редактор (VS Code)',
            'Современный браузер (Chrome/Firefox)',
            'Желание учиться и практиковаться',
        ], JSON_UNESCAPED_UNICODE),
        'what_you_will_learn' => json_encode([
            'Писать чистый JS-код на ES6+',
            'Понимать разницу между let, const, var',
            'Работать с DOM: создавать, изменять, удалять элементы',
            'Обрабатывать события и использовать делегирование',
            'Использовать async/await и Promises',
            'Применять ООП: классы, наследование, инкапсуляция',
            'Работать с Fetch API для HTTP-запросов',
            'Понимать Event Loop и микротаски',
            'Использовать модули (import/export)',
            'Применять паттерны проектирования',
            'Работать с функциональным программированием',
            'Оптимизировать производительность приложений',
        ], JSON_UNESCAPED_UNICODE),
        'target_audience' => json_encode([
            'Начинающие разработчики',
            'HTML/CSS разработчики',
            'Те, кто планирует изучать React/Vue/Angular',
            'Разработчики других языков',
        ], JSON_UNESCAPED_UNICODE),
        'technologies' => ['javascript'],
    ],

    'lessons' => [
        // ===================== MODULE 0: ВВЕДЕНИЕ В JAVASCRIPT =====================
        [
            'title' => '0.1 Что такое JavaScript: история, возможности и экосистема',
            'slug' => 'js-0-1-chto-takoe-js',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Что такое JavaScript

**JavaScript (JS)** — высокоуровневый, интерпретируемый язык программирования. Создан Бренданом Эйхом в 1995 году за 10 дней для компании Netscape.

### Почему JavaScript — номер один?

1. **Универсальность** — работает везде: браузер, сервер (Node.js), мобильные (React Native), десктоп (Electron)
2. **Низкий порог входа** — нужен только браузер и текстовый редактор
3. **Огромная экосистема** — npm имеет 2+ миллиона пакетов
4. **Высокий спрос** — самый востребованный язык на рынке труда
5. **Сообщество** — миллионы разработчиков, Stack Overflow, GitHub

### Где применяется JavaScript?

```
┌─────────────────────────────────────────────────────────┐
│  ФРОНТЕНД (браузер)                                     │
│  ├── Интерактивные веб-сайты                            │
│  ├── SPA (Single Page Application)                      │
│  ├── PWA (Progressive Web App)                          │
│  └── Браузерные расширения                              │
├─────────────────────────────────────────────────────────┤
│  БЭКЕНД (Node.js)                                       │
│  ├── API сервера (Express, Fastify, NestJS)             │
│  ├── Микросервисы                                       │
│  ├── CLI утилиты                                        │
│  └── Серверная логика                                   │
├─────────────────────────────────────────────────────────┤
│  МОБИЛЬНАЯ РАЗРАБОТКА                                    │
│  ├── React Native                                       │
│  ├── Ionic                                              │
│  └── NativeScript                                       │
├─────────────────────────────────────────────────────────┤
│  ДЕСКТОПНАЯ РАЗРАБОТКА                                   │
│  ├── Electron (VS Code, Discord, Slack)                 │
│  └── Tauri                                               │
├─────────────────────────────────────────────────────────┤
│  ДРУГОЕ                                                  │
│  ├── Игры (Phaser, Three.js)                            │
│  ├── Искусственный интеллект (TensorFlow.js)            │
│  ├── IoT (Johnny-Five)                                  │
│  └── Блокчейн (Solidity)                                │
└─────────────────────────────────────────────────────────┘
```

### Версии JavaScript

```
1995  — JavaScript 1.0 (Netscape)
1997  — ECMAScript 1 (первый стандарт)
1999  — ES3: try/catch, regular expressions
2009  — ES5: strict mode, JSON, array methods
2015  — ES6/ES2015: let/const, arrow functions, classes, modules
2016+ — Ежегодные обновления: ES2016, ES2017, ..., ES2024
```

### JavaScript и ECMAScript

- **ECMAScript (ES)** — стандарт (спецификация)
- **JavaScript** — реализация стандарта

Когда говорят "ES6+", имеют в виду современный JavaScript от 2015 года и позже.

### Первый код

Откройте браузер → правой кнопкой → "Просмотреть код" → вкладка Console:

```javascript
console.log('Привет, мир!');
alert('Добро пожаловать в JavaScript!');
document.title = 'Моя первая страница';
```

### Инструменты разработчика

**Chrome DevTools** — основной инструмент:
- `F12` или `Ctrl+Shift+I` — открыть
- **Console** — выполнение кода
- **Elements** — просмотр DOM
- **Network** — сетевые запросы
- **Sources** — файлы и отладка
- **Performance** — профилирование

## Резюме
JavaScript — универсальный язык для веба. Создан в 1995, стал стандартом ECMAScript. Работает везде: браузер, сервер, мобильные, десктоп. Начнём с основ!
COURSE_DATA,
        ],
        [
            'title' => '0.2 Настройка среды разработки',
            'slug' => 'js-0-2-nastrojka-sredy',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Настройка среды разработки

### Текстовый редактор: VS Code

**Visual Studio Code** — бесплатный редактор от Microsoft, стандарт индустрии.

**Установка:** https://code.visualstudio.com

**Рекомендуемые расширения:**
```
├── ESLint          — проверка качества кода
├── Prettier        — автоматическое форматирование
├── Live Server     — локальный сервер с автообновлением
├── Auto Rename Tag — автоматическое переименование тегов
├── Path Intellisense — автодополнение путей
└── JavaScript (ES6) Snippets — сниппеты
```

### Node.js и npm

**Node.js** — среда выполнения JavaScript на сервере. Нужна для:
- Запуска JavaScript-файлов
- Установки пакетов (npm)
- Инструментов сборки (Webpack, Vite)

**Установка:** https://nodejs.org ( LTS-версия )

Проверка:
```bash
node --version    # v20.x.x
npm --version     # 10.x.x
```

### Три способа запуска кода

**1. Консоль браузера (Chrome DevTools)**
```
F12 → Console → введите код → Enter
```
Плюсы: мгновенный результат, не нужна настройка
Минусы: нет файлов, нет подсказок

**2. HTML-файл в браузере**
```html
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мой первый JS</title>
</head>
<body>
    <h1 id="title">Привет!</h1>
    <script>
        console.log('JavaScript работает!');
        document.getElementById('title').textContent = 'Привет из JS!';
    </script>
</body>
</html>
```

**3. Node.js (для серверного JS)**
```bash
# Создайте файл app.js
node app.js
```

### Первый проект

```bash
# Создайте папку проекта
mkdir my-js-project
cd my-js-project

# Инициализируйте npm
npm init -y

# Создайте файлы
touch index.html app.js
```

**index.html:**
```html
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мой проект</title>
</head>
<body>
    <h1 id="app"></h1>
    <script src="app.js"></script>
</body>
</html>
```

**app.js:**
```javascript
document.getElementById('app').textContent = 'JavaScript работает!';
console.log('Это вывод в консоль');
```

### Живой сервер

Установите расширение **Live Server** в VS Code:
1. Откройте `index.html`
2. Нажмите правой кнопкой → "Open with Live Server"
3. Страница откроется в браузере с автообновлением

### Chrome DevTools — основы

```
Console:     console.log() — вывод в консоль
             console.error() — ошибка (красным)
             console.table() — таблица данных
             console.time() — замер времени

Elements:    Просмотр DOM-дерева
             Изменение HTML/CSS в реальном времени

Network:     Все запросы к серверу
             Статус, время, размер

Sources:     Файлы проекта
             Точки останова (breakpoints)
             Пошаговое выполнение
```

### Полезные сочетания клавиш

```
F12          — открыть DevTools
Ctrl+Shift+I — открыть DevTools
Ctrl+Shift+J — сразу в Console
Ctrl+K       — очистить Console
F8           — продолжить выполнение (в отладке)
F10          — следующий шаг
F11          — вход в функцию
```

## Резюме
Установите VS Code, Node.js и расширение Live Server. Используйте Chrome DevTools для отладки. Начните с HTML-файла и подключённого JS.
COURSE_DATA,
        ],

        // ===================== MODULE 1: ОСНОВЫ JAVASCRIPT =====================
        [
            'title' => '1.1 Переменные: let, const, var',
            'slug' => 'js-1-1-peremennye',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Переменные: let, const, var

**Переменная** — именованный контейнер для хранения данных.

### Три способа объявления

```javascript
// const — константа, нельзя переприсвоить (РЕКОМЕНДУЕТСЯ)
const name = 'Иван';
const age = 25;
const PI = 3.14159;
// name = 'Пётр'; // TypeError: Assignment to constant variable.

// let — переменная, можно менять
let score = 0;
score = 10;      // OK
score = score + 5; // OK

// var — УСТАРЕВШИЙ способ (НЕ используйте!)
var oldWay = 'устарело';
```

### Когда использовать const, а когда let?

```javascript
// ✅ const по умолчанию — для всего
const API_URL = 'https://api.example.com';
const MAX_RETRIES = 3;
const user = { name: 'Иван' };

// ✅ let — только когда значение МЕНЯЕТСЯ
let counter = 0;
let isLoggedIn = false;
let currentTab = 'home';

// ❌ var — НИКОГДА
```

### Проблемы var

```javascript
// 1. Function scope вместо block scope
if (true) {
    var x = 10;
}
console.log(x); // 10 — var выходит за пределы блока!

// 2. Hoisting (поднятие)
console.log(y); // undefined — var поднимается наверх
var y = 5;

// 3. Повторное объявление
var a = 1;
var a = 2; // OK — но это плохо!
```

### Область видимости (Scope)

```javascript
// Block scope (let/const) — видны только внутри {}
{
    const secret = 'тайна';
    let temp = 100;
}
// secret и temp НЕВИДИМЫ здесь

// Function scope (var) — видны в функции
function example() {
    var localVar = 1;
    if (true) {
        var leakVar = 2; // var выходит из if!
    }
    console.log(leakVar); // 2 — работает!
}
```

### Hoisting (поднятие)

```javascript
// let и const поднимаются, но в "temporal dead zone"
// console.log(myVar); // ReferenceError: Cannot access before initialization
let myVar = 5;

// var поднимается и инициализируется undefined
console.log(myVar2); // undefined (не ошибка!)
var myVar2 = 5;

// Функции полностью поднимаются
greet(); // "Привет!" — можно вызвать ДО объявления
function greet() {
    console.log('Привет!');
}
```

### Именование переменных

```javascript
// ✅ Правильно — camelCase, осмысленные имена
const userName = 'Иван';
let isLoggedIn = false;
const maxRetryCount = 3;

// ❌ Неправильно
const x = 'Иван';
let flag = false;
const n = 3;
```

**Правила именования:**
- Начинайте с буквы, `_` или `$`
- Далее — буквы, цифры, `_`, `$`
- Регистр важен: `name` !== `Name`
- Не используйте зарезервированные слова: `let`, `const`, `function`, `class`, `return`

### Деструктуризация

```javascript
const user = { name: 'Иван', age: 25 };

// Без деструктуризации
const name = user.name;
const age = user.age;

// С деструктуризацией
const { name: userName, age: userAge } = user;
console.log(userName); // 'Иван'

// Переименование
const { name: n, age: a } = user;

// Значение по умолчанию
const { name, role = 'user' } = user; // role = 'user'

// Массивы
const [first, second] = [10, 20];
console.log(first);  // 10
console.log(second); // 20

// С пропуском элемента
const [a, , c] = [1, 2, 3]; // a=1, c=3
```

### Интересные особенности

```javascript
// Multiple declarations
let a = 1, b = 2, c = 3;

// Типизированное объявление (в TypeScript)
// let name: string = 'Иван';

// Деструктуризация с rest
const [head, ...tail] = [1, 2, 3, 4, 5];
// head = 1, tail = [2, 3, 4, 5]
```

## Резюме
- Используйте `const` по умолчанию
- Используйте `let` только когда значение меняется
- Никогда не используйте `var`
- Именуйте переменные осмысленно в camelCase
- Деструктуризация упрощает извлечение данных
COURSE_DATA,
        ],
        [
            'title' => '1.2 Типы данных и typeof',
            'slug' => 'js-1-2-tipy-dannyh',
            'type' => 'text',
            'sort_order' => 3,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Типы данных и typeof

### 8 примитивных типов + object

```javascript
// 1. string — строки
const str1 = 'Одинарные кавычки';
const str2 = "Двойные кавычки";
const str3 = `Шаблонные строки (ES6)`;

// 2. number — числа (ВСЕ числа — number!)
const int = 42;
const float = 3.14;
const negative = -100;
const infinity = Infinity;
const notANumber = NaN;

// 3. boolean — логический
const isTrue = true;
const isFalse = false;

// 4. null — намеренно пустое значение
const empty = null;

// 5. undefined — не определено
let notAssigned;
console.log(notAssigned); // undefined

// 6. symbol — уникальный идентификатор (ES6)
const sym = Symbol('id');

// 7. bigint — большое целое число (ES2020)
const big = 9007199254740991n;

// 8. object — объекты (массивы, функции, Date и т.д.)
const obj = { key: 'value' };
const arr = [1, 2, 3];
const fn = function() {};
const date = new Date();
```

### typeof — проверка типа

```javascript
typeof 'Hello'     // "string"
typeof 42          // "number"
typeof true        // "boolean"
typeof undefined   // "undefined"
typeof null        // "object"  (!) — ИСТОРИЧЕСКИЙ БАГ
typeof {}          // "object"
typeof []          // "object"  — массив тоже объект!
typeof function(){} // "function"
typeof Symbol()    // "symbol"
typeof 42n         // "bigint"
```

### Исторический баг: typeof null

```javascript
typeof null; // "object" — баг с 1995 года
// Null — единственный примитив, который typeof считает объектом

// Правильная проверка на null
value === null;       // строгое сравнение
value == null;        // true для null И undefined
```

### Проверка массива

```javascript
typeof [];           // "object" — ненадёжно!
Array.isArray([]);   // true — правильный способ
[] instanceof Array; // true — альтернатива
```

### Приведение типов (Coercion)

```javascript
// Явное приведение (рекомендуется)
Number('42');       // 42
Number('abc');      // NaN
String(42);         // "42"
Boolean(1);         // true
Boolean(0);         // false
Boolean('');        // false
Boolean('hello');   // true

// Неявное приведение (осторожно!)
"5" + 3;       // "53"  — число к строке (конкатенация)
"5" - 3;       // 2     — строка к числу
"5" * 2;       // 10    — строка к числу
"5" / 2;       // 2.5   — строка к числу
"5" + true;    // "5true" — boolean к строке
"5" - true;    // 4     — true = 1
null + 1;      // 1     — null = 0
undefined + 1; // NaN   — undefined не число
```

### Truthy и Falsy

**Все falsy-значения (6 штук):**
```javascript
Boolean(false)    // false
Boolean(0)        // false
Boolean('')       // false
Boolean(null)     // false
Boolean(undefined)// false
Boolean(NaN)      // false
```

**Всё остальное — truthy:**
```javascript
Boolean([])       // true — даже пустой массив!
Boolean({})       // true — даже пустой объект!
Boolean('0')      // true — непустая строка!
Boolean(1)        // true
Boolean(-1)       // true
Boolean('Hello')  // true
```

### Проверки значений

```javascript
const value = null;

// Проверка на null/undefined
if (value == null) {
    // value равен null или undefined
}

// Проверка на пустую строку
const name = '';
if (name?.trim()) {
    // name не undefined, не null и не пустая строка
}

// Проверка на существование
if (user?.address?.city) {
    // Безопасный доступ через optional chaining
}

// Проверка на NaN
Number.isNaN(NaN);    // true
isNaN('hello');       // true (глобальное isNaN приводит к числу!)
Number.isNaN('hello'); // false (правильный способ)
```

### Интересные факты

```javascript
// NaN — единственное значение, которое не равно самому себе
NaN === NaN;        // false
Object.is(NaN, NaN); // true

// Бесконечность
Infinity > 1000000;  // true
-Infinity < -1000000; // true

// Деление на ноль
1 / 0;    // Infinity
-1 / 0;   // -Infinity
0 / 0;    // NaN

// Строки и числа
'5' > '10';  // true! (сравнение строк посимвольно)
'5' > 10;    // false (приведение строки к числу)
```

## Резюме
JavaScript имеет 8 примитивных типов + object. `typeof null` возвращает "object" — это баг. Всегда используйте `===` вместо `==`. Помните о truthy/falsy значениях и неявном приведении типов.
COURSE_DATA,
        ],
        [
            'title' => '1.3 Операторы: сравнения, логические, присваивания',
            'slug' => 'js-1-3-operatori',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Операторы

### Арифметические операторы

```javascript
const a = 10, b = 3;

a + b;   // 13  — сложение
a - b;   // 7   — вычитание
a * b;   // 30  — умножение
a / b;   // 3.333... — деление
a % b;   // 1   — остаток от деления (модуль)
a ** b;  // 1000 — возведение в степень (ES2016)

// Инкремент и декремент
let x = 5;
x++;     // x = 6 (постфиксный инкремент)
++x;     // x = 7 (префиксный инкремент)
x--;     // x = 6 (постфиксный декремент)
--x;     // x = 5 (префиксный декремент)

// Разница между префиксным и постфиксным
let a = 5;
let b = a++;  // b = 5, a = 6 (сначала присвоил, потом увеличил)
let c = ++a;  // c = 7, a = 7 (сначала увеличил, потом присвоил)
```

### Операторы сравнения

```javascript
// Равенство
==   // нестрогое (приводит типы)
===  // строгое (НЕ приводит типы) — ВСЕГДА используйте!

// Неравенство
!=   // нестрогое
!==  // строгое

// Примеры
"5" == 5;         // true  (!) приведение типов
"5" === 5;        // false — разные типы
0 == false;       // true  (!)
0 === false;      // false
"" == false;      // true  (!)
"" === false;     // false
null == undefined; // true  (!)
null === undefined; // false
NaN === NaN;      // false (!) — единственный такой случай
```

### Сравнение строк

```javascript
'a' < 'b';       // true — сравниваются коды символов
'abc' < 'abd';   // true
'abc' < 'ab';    // false
'10' < '9';      // true (!) — посимвольно: '1' < '9'
10 < 9;          // false
```

### Логические операторы

```javascript
// AND (И) — &&
true && true;    // true
true && false;   // false
false && true;   // false
false && false;  // false

// OR (ИЛИ) — ||
true || true;    // true
true || false;   // true
false || true;   // true
false || false;  // false

// NOT (НЕ) — !
!true;           // false
!false;          // true
!0;              // true
!1;              // false
!'hello';        // false
!'';             // true
```

### Short-circuit evaluation

```javascript
// && — возвращает第一个 falsy или последнее значение
const name = user && user.name && user.name.trim();
// Если user — null/undefined/0/false, вернёт user
// Если user.name — null/undefined/0/false, вернёт user.name
// Иначе — user.name.trim()

// || — возвращает第一个 truthy или последнее значение
const displayName = inputName || 'Аноним';
// Если inputName — truthy, вернёт inputName
// Иначе — 'Аноним'

// ?? — Nullish coalescing (только null/undefined)
const color = config.color ?? 'blue';
// Если config.color — null или undefined, вернёт 'blue'
// Если config.color — 0 или '' или false, вернёт config.color (!)

// Отличие || от ??:
0 || 'default';  // 'default' (0 falsy!)
0 ?? 'default';  // 0 (не null/undefined)
'' || 'default'; // 'default' (пустая строка falsy!)
'' ?? 'default'; // '' (не null/undefined)
```

### Операторы присваивания

```javascript
let x = 10;

x += 5;    // x = x + 5  → 15
x -= 3;    // x = x - 3  → 12
x *= 2;    // x = x * 2  → 24
x /= 4;    // x = x / 4  → 6
x %= 4;    // x = x % 4  → 2
x **= 3;   // x = x ** 3 → 8

// Тернарный оператор
const age = 20;
const status = age >= 18 ? 'Взрослый' : 'Ребёнок';

// Цепочка тернарных
const label = age >= 18 ? 'Взрослый'
    : age >= 12 ? 'Подросток'
    : 'Ребёнок';
```

### Приоритет операторов

```javascript
// Высокий приоритет:
// 1. () — группировка
// 2. !, ++, --, unary +/-
// 3. ** — степень
// 4. *, /, %
// 5. +, -
// 6. <, <=, >, >=
// 7. ==, ===, !=, !==
// 8. &&
// 9. ||
// 10. ?:
// Низкий приоритет: =, +=, -=, и т.д.

// Когда сомневайтесь — используйте скобки!
const result = (a + b) * (c - d) / e;
```

## Резюме
Всегда используйте `===` вместо `==`. Используйте `??` вместо `||` когда нужно отличать null/undefined от 0 и ''. Помните о short-circuit evaluation и приоритете операторов.
COURSE_DATA,
        ],
        [
            'title' => '1.4 Условия: if/else, switch, тернарный оператор',
            'slug' => 'js-1-4-usloviya',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Условия

### if / else if / else

```javascript
const age = 25;

if (age >= 18) {
    console.log('Взрослый');
} else if (age >= 12) {
    console.log('Подросток');
} else {
    console.log('Ребёнок');
}
```

### Вложенные условия

```javascript
const isLoggedIn = true;
const isAdmin = false;

if (isLoggedIn) {
    if (isAdmin) {
        console.log('Панель администратора');
    } else {
        console.log('Личный кабинет');
    }
} else {
    console.log('Войдите в аккаунт');
}
```

### Тернарный оператор

```javascript
// Синтаксис: условие ? значение1 : значение2
const age = 20;
const message = age >= 18 ? 'Доступ разрешён' : 'Доступ запрещён';

// Вложенность (не злоупотреблять!)
const label = age >= 18 ? 'Взрослый'
    : age >= 12 ? 'Подросток'
    : 'Ребёнок';

// С функциями
function getGreeting(hour) {
    return hour < 12 ? 'Доброе утро'
        : hour < 18 ? 'Добрый день'
        : 'Добрый вечер';
}
```

### switch

```javascript
const day = new Date().getDay(); // 0-6

switch (day) {
    case 0:
        console.log('Воскресенье');
        break;
    case 1:
        console.log('Понедельник');
        break;
    case 2:
        console.log('Вторник');
        break;
    case 3:
        console.log('Среда');
        break;
    case 4:
        console.log('Четверг');
        break;
    case 5:
        console.log('Пятница');
        break;
    case 6:
        console.log('Суббота');
        break;
    default:
        console.log('Неизвестный день');
}

// Без break — "fallthrough"
switch (color) {
    case 'red':
    case 'yellow':
    case 'green':
        console.log('Цвет светофора'); // сработает для всех трёх
        break;
}

// Switch с выражениями
const x = 10;
switch (true) {
    case x > 10:
        console.log('Больше 10');
        break;
    case x === 10:
        console.log('Равно 10');
        break;
    default:
        console.log('Меньше 10');
}
```

### Практика: калькулятор

```javascript
function calculate(a, operator, b) {
    switch (operator) {
        case '+': return a + b;
        case '-': return a - b;
        case '*': return a * b;
        case '/': return b !== 0 ? a / b : 'Деление на ноль';
        case '**': return a ** b;
        default: return 'Неизвестный оператор';
    }
}

console.log(calculate(10, '+', 5));  // 15
console.log(calculate(10, '/', 0));  // Деление на ноль
```

### Лучшие практики

```javascript
// ✅ Короткие условия — early return
function getAccess(age) {
    if (age < 18) return 'Доступ запрещён';
    return 'Доступ разрешён';
}

// ✅ Тернарный — для простых выборов
const status = isActive ? 'active' : 'inactive';

// ✅ Switch — для множества значений
function getRole(role) {
    switch (role) {
        case 'admin': return 'Администратор';
        case 'user': return 'Пользователь';
        case 'guest': return 'Гость';
    }
}

// ❌ Не злоупотребляйте вложенностью
// ❌ Не используйте switch для двух вариантов
```

## Резюме
Используйте `if/else` для простых условий, `switch` — для множества значений, тернарный — для коротких выборов. Избегайте глубокой вложенности. Используйте early return для упрощения кода.
COURSE_DATA,
        ],
        [
            'title' => '1.5 Циклы: for, while, for...of, for...in',
            'slug' => 'js-1-5-cikly',
            'type' => 'text',
            'sort_order' => 6,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Циклы

### for — классический цикл

```javascript
// Синтаксис: for (начало; условие; шаг)
for (let i = 0; i < 10; i++) {
    console.log(i); // 0 1 2 3 4 5 6 7 8 9
}

// Обратный отсчёт
for (let i = 10; i >= 0; i--) {
    console.log(i); // 10 9 8 ... 0
}

// С шагом 2
for (let i = 0; i < 20; i += 2) {
    console.log(i); // 0 2 4 6 8 10 12 14 16 18
}

// Массивы
const fruits = ['Яблоко', 'Банан', 'Вишня'];
for (let i = 0; i < fruits.length; i++) {
    console.log(`${i}: ${fruits[i]}`);
}
```

### while

```javascript
// Пока условие true
let i = 0;
while (i < 5) {
    console.log(i);
    i++;
}

// Бесконечный цикл (с break)
while (true) {
    const input = prompt('Введите "стоп" для выхода');
    if (input === 'стоп') break;
}

// do...while — минимум 1 выполнение
let j = 0;
do {
    console.log(j);
    j++;
} while (j < 5);
```

### break и continue

```javascript
// break — выход из цикла
for (let i = 0; i < 100; i++) {
    if (i === 5) break;
    console.log(i); // 0 1 2 3 4
}

// continue — пропуск итерации
for (let i = 0; i < 10; i++) {
    if (i % 2 === 0) continue; // пропускаем чётные
    console.log(i); // 1 3 5 7 9
}

// Метки для вложенных циклов
outer: for (let i = 0; i < 3; i++) {
    for (let j = 0; j < 3; j++) {
        if (i === 1 && j === 1) break outer;
        console.log(`${i},${j}`);
    }
}
```

### for...of — для массивов и строк

```javascript
const fruits = ['Яблоко', 'Банан', 'Вишня'];

for (const fruit of fruits) {
    console.log(fruit);
}

// С индексом
for (const [index, fruit] of fruits.entries()) {
    console.log(`${index}: ${fruit}`);
}

// Строки тоже iterable
for (const char of 'Hello') {
    console.log(char); // H e l l o
}

// Map и Set
const map = new Map([['a', 1], ['b', 2]]);
for (const [key, value] of map) {
    console.log(key, value);
}
```

### for...in — для объектов

```javascript
const user = { name: 'Иван', age: 25, city: 'Москва' };

for (const key in user) {
    console.log(`${key}: ${user[key]}`);
}

// Внимание: for...in проходит и по прототипам!
const obj = Object.create({ inherited: true });
obj.own = true;
for (const key in obj) {
    console.log(key); // inherited, own
}

// Безопасный способ — hasOwnProperty
for (const key in obj) {
    if (obj.hasOwnProperty(key)) {
        console.log(key); // только own
    }
}

// Лучше — Object.entries:
for (const [key, value] of Object.entries(user)) {
    console.log(`${key}: ${value}`);
}
```

### Методы массивов вместо циклов

```javascript
const nums = [1, 2, 3, 4, 5];

// forEach — просто перебор
nums.forEach(n => console.log(n));

// map — трансформация
const doubled = nums.map(n => n * 2); // [2, 4, 6, 8, 10]

// filter — фильтрация
const even = nums.filter(n => n % 2 === 0); // [2, 4]

// reduce — свёртка
const sum = nums.reduce((acc, n) => acc + n, 0); // 15

// find — первый подходящий
const found = nums.find(n => n > 3); // 4

// some / every — проверка условия
nums.some(n => n > 3);   // true
nums.every(n => n > 0);  // true
```

### Когда что использовать

| Ситуация | Оператор |
|----------|----------|
| Известно количество итераций | `for` |
| Пока выполняется условие | `while` |
| Нужно выполнить минимум 1 раз | `do...while` |
| Перебор массива | `for...of` / `.forEach()` |
| Перебор объекта | `Object.entries()` / `for...in` |
| Трансформация массива | `.map()` |
| Фильтрация | `.filter()` |
| Свёртка в значение | `.reduce()` |
| Поиск элемента | `.find()` |

## Резюме
`for` — классика, `while` — пока условие, `for...of` — для массивов/строк, `for...in` — для объектов (осторожно с прототипами). Методы массивов (.map, .filter, .reduce) — современный и чистый подход.
COURSE_DATA,
        ],
        [
            'title' => '1.6 Шаблонные строки и работа со строками',
            'slug' => 'js-1-6-stroki',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Шаблонные строки и работа со строками

### Template literals (шаблонные строки)

```javascript
const name = 'Иван';
const age = 25;

// Старый способ
const msg1 = 'Привет, ' + name + '!';

// Новый способ (ES6)
const msg2 = `Привет, ${name}! Тебе ${age} лет.`;

// Выражения внутри ${}
const price = 100;
const discount = 0.15;
console.log(`Цена: ${price - price * discount} руб.`); // 85 руб.

// Многострочные строки
const html = `
    <div class="card">
        <h2>${name}</h2>
        <p>Возраст: ${age}</p>
        <p>Статус: ${age >= 18 ? 'Взрослый' : 'Ребёнок'}</p>
    </div>
`;

// Вложенные функции
function capitalize(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}
console.log(`${capitalize('hello')} world`); // Hello world
```

### Методы строк

```javascript
const str = '  Hello, World!  ';

// Длина
str.length;              // 17

// Поиск подстроки
str.indexOf('World');    // 9
str.indexOf('xyz');      // -1 (не найдено)
str.lastIndexOf('l');    // 14 (последнее вхождение)
str.includes('Hello');   // true
str.startsWith('  H');   // true
str.endsWith('!  ');     // true
str.search(/world/i);    // 9 (по регулярке)

// Преобразование
str.trim();              // 'Hello, World!'
str.trimStart();         // 'Hello, World!  '
str.trimEnd();           // '  Hello, World!'
str.toLowerCase();       // '  hello, world!  '
str.toUpperCase();       // '  HELLO, WORLD!  '

// Замена
str.replace('World', 'JS');      // '  Hello, JS!  '
str.replaceAll('l', 'L');        // '  HeLLo, WorLLd!  '

// Разбиение и объединение
'hello world'.split(' ');  // ['hello', 'world']
'a,b,c'.split(',');        // ['a', 'b', 'c']
['a', 'b'].join('-');       // 'a-b'

// Нарезка
'Hello'.slice(1, 4);        // 'ell'
'Hello'.slice(1);           // 'ello'
'Hello'.slice(-2);          // 'lo' (с конца)
'Hello'.substring(1, 4);    // 'ell'

// Повторение
'ha'.repeat(3);             // 'hahaha'

// Паддинг (补齐)
'5'.padStart(3, '0');      // '005'
'5'.padEnd(3, '0');        // '500'

// Поиск по паттерну
'abc123'.match(/\d+/);      // ['123']
'abc123'.matchAll(/\d/g);   // итератор всех совпадений
'abc123'.search(/\d/);      // 3 (позиция первого совпадения)
```

### Интернационализация (Intl)

```javascript
const num = 1234567.89;

// Числа
new Intl.NumberFormat('ru-RU').format(num);      // 1 234 567,89
new Intl.NumberFormat('en-US').format(num);      // 1,234,567.89

// Даты
const date = new Date();
new Intl.DateTimeFormat('ru-RU', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
}).format(date);  // 5 июля 2026 г.

// Валюты
new Intl.NumberFormat('ru-RU', {
    style: 'currency',
    currency: 'RUB',
}).format(1234.56);  // 1 234,56 ₽
```

### Практика: каскадные методы

```javascript
const email = '  User@Example.COM  ';

const cleanEmail = email
    .trim()
    .toLowerCase()
    .replace(/\s+/g, '');

console.log(cleanEmail); // user@example.com

// Парсинг имени из email
const username = cleanEmail.split('@')[0];
console.log(username); // user

// Капитализация имени
function capitalizeName(name) {
    return name
        .split(' ')
        .map(word => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');
}

console.log(capitalizeName('иван петров')); // Иван Петров
```

## Резюме
Шаблонные строки (`${}`) удобны для подстановки и многострочных строк. Методы строк мощные: search, replace, split, join. Помните, что строки immutable — методы возвращают новую строку, не меняют оригинальную.
COURSE_DATA,
        ],

        // MODULE 1 QUIZ
        [
            'title' => '📝 Тест: Основы JavaScript',
            'slug' => 'quiz-js-1-basics',
            'type' => 'quiz',
            'sort_order' => 8,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 1: Основы JavaScript',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Чем отличается let от const?', 'type' => 'single', 'options' => ['Нет разницы', 'const нельзя переприсвоить', 'let нельзя менять', 'const только для строк'], 'correct_answer' => 1, 'explanation' => 'const создаёт константу, которую нельзя переприсвоить после объявления.', 'xp' => 5],
                    ['question' => 'Что вернёт typeof null?', 'type' => 'single', 'options' => ['"null"', '"undefined"', '"object"', '"boolean"'], 'correct_answer' => 2, 'explanation' => 'Это исторический баг JavaScript — typeof null возвращает "object".', 'xp' => 5],
                    ['question' => 'Какой оператор строгого сравнения?', 'type' => 'single', 'options' => ['==', '===', '=', '!='], 'correct_answer' => 1, 'explanation' => '=== сравнивает и значение, и тип без приведения.', 'xp' => 5],
                    ['question' => 'Что такое Optional chaining (?.)?', 'type' => 'single', 'options' => ['Удаление свойств', 'Безопасный доступ к вложенным свойствам', 'Создание объектов', 'Клонирование'], 'correct_answer' => 1, 'explanation' => '?. безопасно обращается к вложенным свойствам без ошибки.', 'xp' => 10],
                    ['question' => 'Какой цикл лучше для перебора массива?', 'type' => 'single', 'options' => ['for', 'while', 'for...of', 'do...while'], 'correct_answer' => 2, 'explanation' => 'for...of создан для перебора iterable объектов, включая массивы.', 'xp' => 10],
                    ['question' => 'Что делает Array.isArray([], JSON_UNESCAPED_UNICODE)?', 'type' => 'single', 'options' => ['Создаёт массив', 'Проверяет является ли значение массивом', 'Преобразует', 'Удаляет'], 'correct_answer' => 1, 'explanation' => 'Array.isArray возвращает true для массивов.', 'xp' => 10],
                    ['question' => 'Что такое шаблонные строки?', 'type' => 'single', 'options' => ['Обычные строки', 'Строки с подстановкой ${}', 'Комментарии', 'Регулярки'], 'correct_answer' => 1, 'explanation' => 'Шаблонные строки (template literals) используют ${} для подстановки.', 'xp' => 10],
                    ['question' => 'Что делает Nullish coalescing (??)?', 'type' => 'single', 'options' => ['Проверяет на null/undefined', 'Создаёт объект', 'Удаляет null', 'Возвращает true'], 'correct_answer' => 0, 'explanation' => '?? возвращает правое значение только если левое null или undefined.', 'xp' => 15],
                ],
            ]),
        ],

        // ===================== MODULE 2: ФУНКЦИИ =====================
        [
            'title' => '2.1 Три способа объявления функций',
            'slug' => 'js-2-1-funkcii-obzavlenie',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Три способа объявления функций

### 1. Function Declaration

```javascript
function greet(name) {
    return `Привет, ${name}!`;
}

// Поднимается (hoisting) — можно вызвать ДО объявления
greet('Иван'); // "Привет, Иван!"
```

### 2. Function Expression

```javascript
const greet = function(name) {
    return `Привет, ${name}!`;
};

// Не поднимается — нельзя вызвать до объявления
// greet('Иван'); // ReferenceError
```

### 3. Arrow Function (ES6+)

```javascript
const greet = (name) => `Привет, ${name}!`;
const double = x => x * 2;       // один параметр — без скобок
const add = (a, b) => a + b;     // несколько параметров
const obj = () => ({ key: 'v' }); // возврат объекта!
```

### Когда что использовать?

```javascript
// ✅ Function Declaration — когда нужен hoisting
function calculateTotal(items) {
    return items.reduce((sum, item) => sum + item.price, 0);
}

// ✅ Function Expression — когда функция привязана к переменной
const processPayment = function(amount) {
    // логика обработки
};

// ✅ Arrow Function — для коротких функций, колбэков
const double = x => x * 2;
const nums = [1, 2, 3].map(n => n * 2);
```

### Разница: arrow functions НЕ имеют своего `this`

```javascript
const user = {
    name: 'Иван',
    greet() {
        console.log(`Привет, ${this.name}`); // 'Иван'
    },
    greetArrow: () => {
        console.log(this.name); // undefined! arrow не имеет this
    }
};

// Arrow function наследует this из внешней области
class Button {
    constructor() {
        this.text = 'Click me';
    }
    // ❌ Плохо — this будет window
    handleClickBad = () => {
        console.log(this.text); // 'Click me' (из-за стрелки в class field)
    };
    // ✅ Хорошо
    handleClick() {
        console.log(this.text);
    }
}
```

### Сравнение

| Особенность | Declaration | Expression | Arrow |
|------------|-------------|------------|-------|
| Hoisting | Да | Нет | Нет |
| this | Свой | Свой | Наследует |
| arguments | Есть | Есть | Нет |
| Ключевое слово | function | function | => |
| Использование | Основные функции | Колбэки | Короткие функции |

## Резюме
Function declaration — для основных функций (hoisting). Function expression — когда нужна переменная. Arrow function — для коротких функций и колбэков (нет своего this). Arrow functions не подходят для методов объектов и конструкторов.
COURSE_DATA,
        ],
        [
            'title' => '2.2 Параметры: по умолчанию, rest, деструктуризация',
            'slug' => 'js-2-2-parametry',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Параметры функций

### Параметры по умолчанию

```javascript
function greet(name = 'Гость', greeting = 'Привет') {
    return `${greeting}, ${name}!`;
}

greet();                   // "Привет, Гость!"
greet('Иван');             // "Привет, Иван!"
greet('Иван', 'Здравствуй'); // "Здравствуй, Иван!"
```

### Rest-оператор (...)

```javascript
// Собирает остаток параметров в массив
function sum(...numbers) {
    return numbers.reduce((acc, n) => acc + n, 0);
}

sum(1, 2, 3);      // 6
sum(1, 2, 3, 4, 5); // 15

// Первый параметр + остаток
function log(level, ...messages) {
    console.log(`[${level}]`, ...messages);
}

log('INFO', 'Запрос', 'к', 'серверу'); // [INFO] Запрос к серверу
```

### Деструктуризация параметров

```javascript
// Объекты
function showUser({ name, age, email = 'N/A' }) {
    console.log(`${name}, ${age}, ${email}`);
}

showUser({ name: 'Иван', age: 25 }); // "Иван, 25, N/A"

// Массивы
function process([first, second, ...rest]) {
    console.log(first, second, rest);
}

process([1, 2, 3, 4, 5]); // 1 2 [3, 4, 5]

// Вложенная деструктуризация
function showAddress({ name, address: { city, country } }) {
    console.log(`${name} из ${city}, ${country}`);
}
```

### Практика: функции обработки данных

```javascript
// Функция с несколькими параметрами
function createUser(name, email, { role = 'user', active = true } = {}) {
    return { name, email, role, active };
}

createUser('Иван', 'ivan@mail.com');
// { name: 'Иван', email: 'ivan@mail.com', role: 'user', active: true }

createUser('Админ', 'admin@mail.com', { role: 'admin' });
// { name: 'Админ', email: 'admin@mail.com', role: 'admin', active: true }

// Фильтрация с rest
function filterByAge(minAge, ...users) {
    return users.filter(user => user.age >= minAge);
}

filterByAge(18,
    { name: 'Иван', age: 25 },
    { name: 'Пётр', age: 16 },
    { name: 'Мария', age: 30 }
);
// [{ name: 'Иван', age: 25 }, { name: 'Мария', age: 30 }]
```

## Резюме
Параметры по умолчанию задаются через `=`. Rest-оператор (...args) собирает остаток в массив. Деструктуризация параметров упрощает извлечение данных из объектов и массивов.
COURSE_DATA,
        ],
        [
            'title' => '2.3 Замыкания (Closures)',
            'slug' => 'js-2-3-zamykaniya',
            'type' => 'text',
            'sort_order' => 11,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Замыкания (Closures)

### Что такое замыкание?

Замыкание — функция, которая «запоминает» переменные из внешней области видимости:

```javascript
function createGreeting(greeting) {
    return function(name) {
        return `${greeting}, ${name}!`;
    };
}

const sayHello = createGreeting('Привет');
const sayBye = createGreeting('Пока');

sayHello('Иван'); // "Привет, Иван!"
sayBye('Иван');   // "Пока, Иван!"
```

### Практические примеры

```javascript
// 1. Счётчик
function createCounter() {
    let count = 0;
    return {
        increment: () => ++count,
        decrement: () => --count,
        getCount: () => count,
    };
}

const counter = createCounter();
counter.increment(); // 1
counter.increment(); // 2
counter.getCount();  // 2
// count недоступна снаружи — инкапсуляция!

// 2. Кэширование (memoize)
function memoize(fn) {
    const cache = new Map();
    return function(...args) {
        const key = JSON.stringify(args);
        if (cache.has(key)) return cache.get(key);
        const result = fn.apply(this, args);
        cache.set(key, result);
        return result;
    };
}

const expensiveCalc = memoize((n) => {
    console.log('Computing...');
    return n * n;
});

expensiveCalc(4); // Computing... 16
expensiveCalc(4); // 16 (из кэша)

// 3. Throttle (ограничение частоты)
function throttle(fn, delay) {
    let lastCall = 0;
    return function(...args) {
        const now = Date.now();
        if (now - lastCall >= delay) {
            lastCall = now;
            return fn.apply(this, args);
        }
    };
}

// 4. Factory — фабрика функций
function createMultiplier(multiplier) {
    return (number) => number * multiplier;
}

const double = createMultiplier(2);
const triple = createMultiplier(3);
console.log(double(5)); // 10
console.log(triple(5)); // 15
```

### IIFE (Immediately Invoked Function Expression)

```javascript
// Функция, которая вызывается сразу
(function() {
    const secret = 'я не доступна снаружи';
    console.log(secret);
})();

// Альтернатива: block scope
{
    const secret = 'я тоже приватная';
}
```

### Замыкание vs Глобальная переменная

```javascript
// ❌ Плохо — глобальная переменная
let counter = 0;
function increment() { counter++; }

// ✅ Хорошо — замыкание
function createCounter() {
    let count = 0;
    return {
        increment: () => ++count,
        getCount: () => count,
    };
}
```

## Резюме
Замыкание — функция с доступом к переменным внешней области. Используется для инкапсуляции, кэширования, фабрик функций, throttle/debounce. IIFE создаёт изолированную область видимости.
COURSE_DATA,
        ],
        [
            'title' => '2.4 Рекурсия',
            'slug' => 'js-2-4-rekursiya',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Рекурсия

### Основы

```javascript
function factorial(n) {
    if (n <= 1) return 1;        // базовый случай
    return n * factorial(n - 1); // рекурсивный вызов
}

factorial(5); // 5 * 4 * 3 * 2 * 1 = 120
```

### Числа Фибоначчи

```javascript
// Простая рекурсия — O(2^n) — МЕДЛЕННО
function fibonacci(n) {
    if (n <= 1) return n;
    return fibonacci(n - 1) + fibonacci(n - 2);
}

// Мемоизированная версия — O(n)
function fibMemo(n, memo = {}) {
    if (n in memo) return memo[n];
    if (n <= 1) return n;
    memo[n] = fibMemo(n - 1, memo) + fibMemo(n - 2, memo);
    return memo[n];
}
```

### Рекурсивные структуры данных

```javascript
// Глубина объекта
function getDepth(obj) {
    if (typeof obj !== 'object' || obj === null) return 0;
    let maxDepth = 0;
    for (const key in obj) {
        const depth = getDepth(obj[key]);
        maxDepth = Math.max(maxDepth, depth + 1);
    }
    return maxDepth;
}

getDepth({ a: { b: { c: 1 } } }); // 3

// Плоский массив (flatten)
function flatten(arr) {
    const result = [];
    for (const item of arr) {
        if (Array.isArray(item)) {
            result.push(...flatten(item));
        } else {
            result.push(item);
        }
    }
    return result;
}

flatten([1, [2, [3, [4]]]]); // [1, 2, 3, 4]

// Сумма вложенных массивов
function sumNested(arr) {
    return arr.reduce((sum, item) => {
        return sum + (Array.isArray(item) ? sumNested(item) : item);
    }, 0);
}

sumNested([1, [2, [3, [4]]]]); // 10
```

### Рекурсивный обход DOM

```javascript
function traverseDOM(element, depth = 0) {
    const indent = '  '.repeat(depth);
    console.log(`${indent}${element.tagName}`);

    for (const child of element.children) {
        traverseDOM(child, depth + 1);
    }
}

// Использование
traverseDOM(document.body);
// BODY
//   DIV
//     H1
//     P
//   DIV
//     UL
//       LI
//       LI
```

### Ограничения

```javascript
// Stack overflow — слишком глубокая рекурсия
function infinite() {
    return infinite(); // RangeError: Maximum call stack size exceeded
}

// JS лимит стека: обычно 10,000-25,000 вызовов
// Для глубоких структур лучше использовать итеративный подход
```

### Рекурсия vs Итерация

```javascript
// Рекурсивно
function factorial(n) {
    if (n <= 1) return 1;
    return n * factorial(n - 1);
}

// Итеративно
function factorial(n) {
    let result = 1;
    for (let i = 2; i <= n; i++) {
        result *= i;
    }
    return result;
}
```

## Резюме
Рекурсия — вызов функции самой собой. Всегда нужен базовый случай. Используйте мемоизацию для оптимизации. Для глубоких структур предпочтительнее итеративный подход из-за ограничения стека.
COURSE_DATA,
        ],
        [
            'title' => '2.5 Колбэки и функции высшего порядка',
            'slug' => 'js-2-5-kolbeki',
            'type' => 'text',
            'sort_order' => 13,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Колбэки и функции высшего порядка

### Что такое колбэк?

**Колбэк (callback)** — функция, переданная как аргумент другой функции:

```javascript
function doSomething(callback) {
    console.log('Делаю что-то...');
    callback('Готово!');
}

doSomething((message) => {
    console.log(message); // "Готово!"
});
```

### Функции высшего порядка

**Функция высшего порядка** — принимает функцию как аргумент или возвращает функцию:

```javascript
// Принимает функцию
function repeat(n, action) {
    for (let i = 0; i < n; i++) {
        action(i);
    }
}

repeat(5, (i) => console.log(`Итерация ${i}`));

// Возвращает функцию
function multiplier(factor) {
    return (number) => number * factor;
}

const double = multiplier(2);
console.log(double(5)); // 10
```

### Методы массивов с колбэками

```javascript
const nums = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

// map — трансформация
const doubled = nums.map(n => n * 2);

// filter — фильтрация
const even = nums.filter(n => n % 2 === 0);

// reduce — свёртка
const sum = nums.reduce((acc, n) => acc + n, 0);

// find — первый подходящий
const firstBig = nums.find(n => n > 5);

// findIndex — индекс первого подходящего
const indexBig = nums.findIndex(n => n > 5);

// some / every — проверка
nums.some(n => n > 5);   // true
nums.every(n => n > 0);  // true

// sort — сортировка (мутирует!)
const unsorted = [3, 1, 4, 1, 5, 9];
const sorted = [...unsorted].sort((a, b) => a - b);
```

### Практика: цепочки методов

```javascript
const users = [
    { name: 'Иван', age: 25, active: true },
    { name: 'Пётр', age: 17, active: false },
    { name: 'Мария', age: 30, active: true },
    { name: 'Анна', age: 22, active: true },
];

// Получить имена активных пользователей старше 18
const result = users
    .filter(u => u.active && u.age >= 18)
    .map(u => u.name);

console.log(result); // ['Иван', 'Мария', 'Анна']
```

### Callback Hell и решение

```javascript
// ❌ Callback Hell
getUser(id, (err, user) => {
    getPosts(user.id, (err, posts) => {
        getComments(posts[0].id, (err, comments) => {
            // 3 уровня вложенности!
        });
    });
});

// ✅ Решение — Promises (позже в курсе)
```

## Резюме
Колбэк — функция как аргумент. Функции высшего порядка принимают или возвращают функции. Методы массивов (.map, .filter, .reduce) — основной паттерн. Избегайте callback hell — используйте Promises и async/await.
COURSE_DATA,
        ],

        // MODULE 2 QUIZ
        [
            'title' => '📝 Тест: Функции и замыкания',
            'slug' => 'quiz-js-2-funkcii',
            'type' => 'quiz',
            'sort_order' => 14,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 2: Функции и замыкания',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое замыкание (closure)?', 'type' => 'single', 'options' => ['Функция внутри функции', 'Функция с доступом к внешней области видимости', 'Глобальная переменная', 'Объект с методами'], 'correct_answer' => 1, 'explanation' => 'Замыкание — функция с доступом к переменным из внешней области.', 'xp' => 5],
                    ['question' => 'Что делает .map()?', 'type' => 'single', 'options' => ['Фильтрует', 'Трансформирует каждый элемент', 'Сортирует', 'Находит элемент'], 'correct_answer' => 1, 'explanation' => 'map создаёт НОВЫЙ массив, применяя функцию к каждому элементу.', 'xp' => 5],
                    ['question' => 'Что такое rest-оператор?', 'type' => 'single', 'options' => ['Удаляет элементы', 'Разворачивает массив', 'Собирает остаток в массив', 'Объединяет строки'], 'correct_answer' => 2, 'explanation' => 'Rest-оператор собирает оставшиеся параметры в массив.', 'xp' => 10],
                    ['question' => 'Как вернуть объект из стрелочной функции?', 'type' => 'single', 'options' => ['fn() → { key: val }', 'fn() => ({ key: val })', 'fn() => [ key: val ]', 'fn() => { key: val };'], 'correct_answer' => 1, 'explanation' => 'Для возврата объекта нужно обернуть в скобки: () => ({})', 'xp' => 10],
                    ['question' => 'Что такое функция высшего порядка?', 'type' => 'single', 'options' => ['Быстрая функция', 'Принимает или возвращает функцию', 'Приватная функция', 'Асинхронная функция'], 'correct_answer' => 1, 'explanation' => 'Функция высшего порядка принимает функцию как аргумент или возвращает её.', 'xp' => 15],
                    ['question' => 'Что делает .reduce()?', 'type' => 'single', 'options' => ['Уменьшает массив', 'Сворачивает массив в одно значение', 'Удаляет дубликаты', 'Сортирует'], 'correct_answer' => 1, 'explanation' => 'reduce сворачивает массив в одно значение через аккумулятор.', 'xp' => 10],
                    ['question' => 'Что такое IIFE?', 'type' => 'single', 'options' => ['Асинхронная функция', 'Немедленно вызываемая функция', 'Стрелочная функция', 'Рекурсивная функция'], 'correct_answer' => 1, 'explanation' => 'IIFE — Immediately Invoked Function Expression, вызывается сразу после объявления.', 'xp' => 10],
                    ['question' => 'Что такое callback hell?', 'type' => 'single', 'options' => ['Ошибка в колбэке', 'Глубокая вложенность колбэков', 'Отсутствие колбэков', 'Асинхронный колбэк'], 'correct_answer' => 1, 'explanation' => 'Callback hell — проблема глубокой вложенности колбэков.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 3: МАССИВЫ И ОБЪЕКТЫ =====================
        [
            'title' => '3.1 Деструктуризация и Spread/Rest операторы',
            'slug' => 'js-3-1-destrukturizaciya',
            'type' => 'text',
            'sort_order' => 15,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Деструктуризация и Spread/Rest

### Деструктуризация массивов

```javascript
const [a, b, ...rest] = [1, 2, 3, 4, 5];
// a = 1, b = 2, rest = [3, 4, 5]

const [first, , third] = [1, 2, 3];
// first = 1, third = 3 (пропускаем второй)

// С значением по умолчанию
const [x = 0, y = 0] = [1];
// x = 1, y = 0

// Пропуск остатка
const [head] = [1, 2, 3, 4, 5];
// head = 1
```

### Деструктуризация объектов

```javascript
const user = { name: 'Иван', age: 25, role: 'admin' };

const { name, age, role = 'user' } = user;
// role = 'user' если не задано

// Переименование
const { name: userName, age: userAge } = user;

// Вложенная деструктуризация
const { address: { city } = {} } = user;
```

### Spread (расширение)

```javascript
// Массивы
const arr1 = [1, 2, 3];
const arr2 = [...arr1, 4, 5]; // [1, 2, 3, 4, 5]

// Копирование
const copy = [...arr1];

// Объединение
const merged = [...arr1, ...arr2];

// Объекты
const obj1 = { a: 1, b: 2 };
const obj2 = { ...obj1, c: 3 }; // { a: 1, b: 2, c: 3 }

// Переопределение свойств
const defaults = { color: 'blue', size: 'medium' };
const custom = { color: 'red' };
const result = { ...defaults, ...custom };
// { color: 'red', size: 'medium' }
```

### Rest (сбор)

```javascript
// В параметрах функции
function sum(...nums) {
    return nums.reduce((a, b) => a + b, 0);
}
sum(1, 2, 3); // 6

// В деструктуризации
const { id, ...rest } = { id: 1, name: 'Иван', age: 25 };
// rest = { name: 'Иван', age: 25 }
```

### Практика

```javascript
// Клонирование (поверхностное!)
const original = { a: 1, b: { c: 2 } };
const shallow = { ...original };
const deep = structuredClone(original);

// Обновление объекта
function updateUser(user, updates) {
    return { ...user, ...updates };
}

updateUser({ name: 'Иван', age: 25 }, { age: 26 });
// { name: 'Иван', age: 26 }

// Мерж конфигов
function mergeConfig(defaults, overrides) {
    return { ...defaults, ...overrides };
}
```

## Резюме
Деструктуризация извлекает данные из массивов/объектов. Spread (...) разворачивает данные. Rest (...) собирает остаток. Используйте structuredClone() для глубокого копирования.
COURSE_DATA,
        ],
        [
            'title' => '3.2 Методы массивов: map, filter, reduce',
            'slug' => 'js-3-2-massivy-metody',
            'type' => 'text',
            'sort_order' => 16,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Методы массивов: map, filter, reduce

### map — трансформация

```javascript
const nums = [1, 2, 3, 4, 5];

// Каждый элемент × 2
const doubled = nums.map(n => n * 2); // [2, 4, 6, 8, 10]

// Преобразование объектов
const users = [
    { name: 'Иван', age: 25 },
    { name: 'Пётр', age: 30 },
];
const names = users.map(u => u.name); // ['Иван', 'Пётр']

// С индексом
const indexed = nums.map((n, i) => `${i}: ${n}`);
// ['0: 1', '1: 2', '2: 3', '3: 4', '4: 5']
```

### filter — фильтрация

```javascript
const nums = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

// Чётные числа
const even = nums.filter(n => n % 2 === 0); // [2, 4, 6, 8, 10]

// Больше 5
const big = nums.filter(n => n > 5); // [6, 7, 8, 9, 10]

// Фильтрация объектов
const users = [
    { name: 'Иван', active: true },
    { name: 'Пётр', active: false },
    { name: 'Мария', active: true },
];
const activeUsers = users.filter(u => u.active);
```

### reduce — свёртка

```javascript
const nums = [1, 2, 3, 4, 5];

// Сумма
const sum = nums.reduce((acc, n) => acc + n, 0); // 15

// Максимум
const max = nums.reduce((a, b) => Math.max(a, b)); // 5

// Подсчёт вхождений
const letters = ['a', 'b', 'a', 'c', 'b', 'a'];
const count = letters.reduce((acc, letter) => {
    acc[letter] = (acc[letter] || 0) + 1;
    return acc;
}, {});
// { a: 3, b: 2, c: 1 }

// Группировка
const people = [
    { name: 'Иван', city: 'Москва' },
    { name: 'Пётр', city: 'Питер' },
    { name: 'Мария', city: 'Москва' },
];
const byCity = people.reduce((acc, person) => {
    const city = person.city;
    if (!acc[city]) acc[city] = [];
    acc[city].push(person);
    return acc;
}, {});
// { Москва: [...], Питер: [...] }
```

### Цепочки методов

```javascript
const orders = [
    { product: 'Телефон', price: 50000, quantity: 2 },
    { product: 'Ноутбук', price: 80000, quantity: 1 },
    { product: 'Наушники', price: 5000, quantity: 3 },
    { product: 'Чехол', price: 2000, quantity: 5 },
];

// Стоимость дорогих заказов (> 10000)
const totalExpensive = orders
    .filter(o => o.price * o.quantity > 10000)
    .map(o => o.price * o.quantity)
    .reduce((sum, total) => sum + total, 0);

console.log(totalExpensive); // 100000 + 80000 + 15000 = 195000
```

## Резюме
map возвращает новый массив с трансформированными элементами. filter возвращает новый массив с элементами, прошедшими проверку. reduce сворачивает массив в одно значение. Используйте цепочки методов для чистого и читаемого кода.
COURSE_DATA,
        ],
        [
            'title' => '3.3 Методы массивов: find, sort, flat, groupBy',
            'slug' => 'js-3-3-massivy-prodvinutoe',
            'type' => 'text',
            'sort_order' => 17,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Методы массивов: find, sort, flat

### find и findIndex

```javascript
const users = [
    { id: 1, name: 'Иван', age: 25 },
    { id: 2, name: 'Пётр', age: 30 },
    { id: 3, name: 'Мария', age: 22 },
];

// find — первый подходящий
const user = users.find(u => u.age > 24);
// { id: 1, name: 'Иван', age: 25 }

// findIndex — индекс первого подходящего
const index = users.findIndex(u => u.name === 'Пётр'); // 1

// includes — наличие элемента
const nums = [1, 2, 3, 4, 5];
nums.includes(3);  // true
nums.includes(6);  // false
```

### Сортировка

```javascript
const nums = [3, 1, 4, 1, 5, 9, 2, 6];

// ⚠️ Мутирует исходный массив!
nums.sort((a, b) => a - b); // [1, 1, 2, 3, 4, 5, 6, 9]

// Без мутации:
const sorted = [...nums].sort((a, b) => a - b);
const sorted2 = nums.toSorted((a, b) => a - b); // ES2023

// Сортировка строк
const names = ['Мария', 'Иван', 'Анна'];
names.sort(); // ['Анна', 'Иван', 'Мария']

// Сортировка объектов
const users = [
    { name: 'Иван', age: 30 },
    { name: 'Пётр', age: 25 },
    { name: 'Мария', age: 35 },
];
users.sort((a, b) => a.age - b.age); // по возрастанию
users.sort((a, b) => b.age - a.age); // по убыванию

// Обратная сортировка
const reversed = [...nums].toReversed(); // ES2023
```

### flat и flatMap

```javascript
// flat — разглаживает вложенность
[[1, 2], [3, 4]].flat();        // [1, 2, 3, 4]
[[1, [2, 3]], [4, [5]]].flat(); // [1, [2, 3], 4, [5]]
[[1, [2, [3]]]].flat(Infinity); // [1, 2, 3]

// flatMap — map + flat
['hello world', 'foo bar'].flatMap(w => w.split(' '));
// ['hello', 'world', 'foo', 'bar']
```

### Практика: группировка

```javascript
// groupBy (ES2024)
const products = [
    { name: 'Телефон', category: 'Электроника' },
    { name: 'Ноутбук', category: 'Электроника' },
    { name: 'Стул', category: 'Мебель' },
];

const grouped = Object.groupBy(products, p => p.category);
// { Электроника: [...], Мебель: [...] }

// Ручная группировка (ES2023)
const byCategory = products.reduce((acc, p) => {
    (acc[p.category] ??= []).push(p);
    return acc;
}, {});
```

### Практика: трансформации

```javascript
const users = [
    { name: 'Иван', scores: [80, 90, 85] },
    { name: 'Пётр', scores: [70, 75, 80] },
    { name: 'Мария', scores: [95, 92, 88] },
];

// Средний балл каждого пользователя
const avgScores = users.map(u => ({
    name: u.name,
    avg: u.scores.reduce((a, b) => a + b, 0) / u.scores.length,
}));

// Пользователи со средним > 85
const topStudents = avgScores.filter(u => u.avg > 85);
```

## Резюме
find возвращает первый подходящий элемент. sort сортирует (мутирует!). flat разглаживает вложенность. groupBy группирует по ключу. Всегда используйте spread или toSorted/toReversed для неизменяющих сортировок.
COURSE_DATA,
        ],
        [
            'title' => '3.4 JSON и работа с объектами',
            'slug' => 'js-3-4-json-obyekty',
            'type' => 'text',
            'sort_order' => 18,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## JSON и работа с объектами

### JSON (JavaScript Object Notation)

```javascript
const data = { name: 'Иван', skills: ['PHP', 'JS'] };

// Сериализация (объект → строка)
const json = JSON.stringify(data);
// '{"name":"Иван","skills":["PHP","JS"]}'

const pretty = JSON.stringify(data, null, 2);
// Красивый вывод с отступами

// Десериализация (строка → объект)
const parsed = JSON.parse(json);

// Ограничения JSON:
// ❌ Функции: JSON.stringify(() => {}) → undefined
// ❌ undefined: JSON.stringify(undefined) → undefined
// ❌ Symbol: JSON.stringify(Symbol('x')) → undefined
// ❌ Date: JSON.stringify(new Date()) → строка
// ❌ Циклические ссылки → TypeError
```

### Методы объектов

```javascript
const user = { name: 'Иван', age: 25, email: 'ivan@mail.com' };

// Ключи, значения, записи
Object.keys(user);    // ['name', 'age', 'email']
Object.values(user);  // ['Иван', 25, 'ivan@mail.com']
Object.entries(user); // [['name', 'Иван'], ['age', 25], ...]

// Обратно
Object.fromEntries([
    ['name', 'Иван'],
    ['age', 25]
]); // { name: 'Иван', age: 25 }

// Проверка свойства
'name' in user;              // true
user.hasOwnProperty('name'); // true

// Копирование
const copy = { ...user };
const copy2 = Object.assign({}, user);

// Заморозка (неизменяемость)
Object.freeze(user);
user.name = 'Пётр'; // не сработает в strict mode

// Глубокое копирование
const deep = structuredClone(user); // ES2022
```

### Set и Map

```javascript
// Set — уникальные значения
const set = new Set([1, 2, 3, 2, 1]);
set.size;    // 3
set.has(2);  // true
set.add(4);
set.delete(1);

// Удаление дубликатов
const unique = [...new Set([1, 1, 2, 3, 3])]; // [1, 2, 3]

// Множества
const a = new Set([1, 2, 3]);
const b = new Set([2, 3, 4]);
const union = new Set([...a, ...b]);     // [1, 2, 3, 4]
const intersect = new Set([...a].filter(x => b.has(x))); // [2, 3]

// Map — ключи любых типов
const map = new Map();
map.set('name', 'Иван');
map.set(42, 'answer');
map.set(true, 'yes');

map.get('name');  // 'Иван'
map.has(42);      // true
map.size;         // 3

for (const [key, value] of map) {
    console.log(key, value);
}
```

## Резюме
JSON.stringify/parse для сериализации. Object.keys/values/entries для перебора. structuredClone для глубокого копирования. Set для уникальных значений. Map для ключей любого типа.
COURSE_DATA,
        ],

        // MODULE 3 QUIZ
        [
            'title' => '📝 Тест: Массивы и объекты',
            'slug' => 'quiz-js-3-massivy',
            'type' => 'quiz',
            'sort_order' => 19,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 3: Массивы и объекты',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что делает map?', 'type' => 'single', 'options' => ['Фильтрует', 'Трансформирует элементы', 'Сортирует', 'Удаляет'], 'correct_answer' => 1, 'explanation' => 'map создаёт новый массив с результатами вызова функции для каждого элемента.', 'xp' => 5],
                    ['question' => 'Что делает reduce?', 'type' => 'single', 'options' => ['Уменьшает', 'Сворачивает в одно значение', 'Фильтрует', 'Копирует'], 'correct_answer' => 1, 'explanation' => 'reduce сворачивает массив в одно значение через аккумулятор.', 'xp' => 10],
                    ['question' => 'Spread оператор (...) — что делает?', 'type' => 'single', 'options' => ['Удаляет элементы', 'Разворачивает массив/объект', 'Копирует данные', 'Объединяет строки'], 'correct_answer' => 1, 'explanation' => 'Spread разворачивает элементы массива или свойства объекта.', 'xp' => 10],
                    ['question' => 'Как глубоко скопировать объект?', 'type' => 'single', 'options' => ['{ ...obj }', 'structuredClone(obj)', 'Object.assign(obj)', 'JSON.parse(obj)'], 'correct_answer' => 1, 'explanation' => 'structuredClone создаёт глубокую копию, включая вложенные объекты.', 'xp' => 15],
                    ['question' => 'Что делает Object.keys()?', 'type' => 'single', 'options' => ['Возвращает значения', 'Возвращает ключи', 'Возвращает записи', 'Замораживает'], 'correct_answer' => 1, 'explanation' => 'Object.keys возвращает массив ключей объекта.', 'xp' => 5],
                    ['question' => 'Что такое Set?', 'type' => 'single', 'options' => ['Массив', 'Множество уникальных значений', 'Объект', 'Функция'], 'correct_answer' => 1, 'explanation' => 'Set — коллекция уникальных значений.', 'xp' => 10],
                    ['question' => 'Что делает flat()?', 'type' => 'single', 'options' => ['Удаляет элементы', 'Разглаживает вложенность', 'Сортирует', 'Фильтрует'], 'correct_answer' => 1, 'explanation' => 'flat разглаживает вложенные массивы в один уровень.', 'xp' => 10],
                    ['question' => 'Какой метод возвращает первый подходящий элемент?', 'type' => 'single', 'options' => ['filter', 'find', 'map', 'reduce'], 'correct_answer' => 1, 'explanation' => 'find возвращает первый элемент, удовлетворяющий условию.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 4: DOM =====================
        [
            'title' => '4.1 Выбор элементов: getElementById, querySelector',
            'slug' => 'js-4-1-dom-vybor',
            'type' => 'text',
            'sort_order' => 20,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Выбор элементов в DOM

### getElementById

```javascript
// По ID — самый быстрый способ
const el = document.getElementById('myId');
console.log(el.textContent);
```

### querySelector и querySelectorAll

```javascript
// querySelector — первый подходящий элемент
const el = document.querySelector('.class');
const el = document.querySelector('#myId');
const el = document.querySelector('div > p:first-child');
const el = document.querySelector('[data-role="admin"]');

// querySelectorAll — ВСЕ подходящие элементы
const items = document.querySelectorAll('.item');
// NodeList — не массив, но есть .forEach()

// Преобразование в массив
const itemsArray = [...document.querySelectorAll('.item')];
// или Array.from()
```

### Сравнение методов

| Метод | Возвращает | Скорость | Поддержка CSS-селекторов |
|-------|-----------|----------|------------------------|
| `getElementById` | Element | Быстро | Нет |
| `getElementsByClassName` | HTMLCollection | Быстро | Нет |
| `getElementsByTagName` | HTMLCollection | Быстро | Нет |
| `querySelector` | Element | Медленнее | Да |
| `querySelectorAll` | NodeList | Медленнее | Да |

### Практика

```javascript
// Выбор по атрибуту
const links = document.querySelectorAll('a[href^="https://"]');

// Выбор вложенных элементов
const items = document.querySelectorAll('.sidebar .menu-item a');

// Фильтрация NodeList
const activeItems = [...document.querySelectorAll('.item')]
    .filter(el => el.classList.contains('active'));

// Первый и последний
const first = document.querySelector('.item:first-child');
const last = document.querySelector('.item:last-child');
const nth = document.querySelector('.item:nth-child(3)');
```

## Резюме
getElementById — самый быстрый, но только по ID. querySelector/querySelectorAll — универсальные с CSS-селекторами. NodeList можно преобразовать в массив через spread или Array.from().
COURSE_DATA,
        ],
        [
            'title' => '4.2 Создание, вставка и удаление элементов',
            'slug' => 'js-4-2-dom-sozdanie',
            'type' => 'text',
            'sort_order' => 21,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Создание, вставка и удаление элементов

### Создание элементов

```javascript
const div = document.createElement('div');
div.textContent = 'Привет!';
div.classList.add('card', 'active');
div.setAttribute('data-id', '123');
div.style.color = 'red';
```

### Вставка элементов

```javascript
// В конец
parent.appendChild(div);
parent.append(div, 'текст', anotherDiv); // несколько элементов

// В начало
parent.prepend(div);

// Перед/после элемента
parent.insertBefore(div, refElement);
refElement.before(div);
refElement.after(div);

// HTML-вставка (осторожно с XSS!)
div.innerHTML = '<b>Жирный</b>';
div.textContent = 'Безопасно'; // только текст
```

### Удаление и замена

```javascript
// Удаление
div.remove();
parent.removeChild(div);

// Замена
oldElement.replaceWith(newElement);

// Очистка
parent.innerHTML = '';
parent.textContent = '';
```

### Клонирование

```javascript
// Поверхностное копирование
const clone = original.cloneNode(false);

// Глубокое копирование (со всеми дочерними)
const deepClone = original.cloneNode(true);
```

### Практика: динамический список

```javascript
function createListItem(text) {
    const li = document.createElement('li');
    li.textContent = text;

    const deleteBtn = document.createElement('button');
    deleteBtn.textContent = '×';
    deleteBtn.addEventListener('click', () => li.remove());

    li.append(' ', deleteBtn);
    return li;
}

function addItem(text) {
    const list = document.querySelector('#list');
    list.appendChild(createListItem(text));
}
```

## Резюме
createElement создаёт элемент. append/prepend/before/after вставляют. remove удаляет. cloneNode клонирует. Избегайте innerHTML для пользовательских данных — используйте textContent.
COURSE_DATA,
        ],
        [
            'title' => '4.3 События: addEventListener, всплытие, делегирование',
            'slug' => 'js-4-3-sobytiya',
            'type' => 'text',
            'sort_order' => 22,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## События

### addEventListener

```javascript
button.addEventListener('click', (e) => {
    e.preventDefault();     // отменить стандартное действие
    e.stopPropagation();    // остановить всплытие
    console.log(e.target);  // элемент, на котором кликнули
    console.log(e.currentTarget); // элемент с обработчиком
});

// Удаление обработчика
const handler = () => console.log('клик');
button.addEventListener('click', handler);
button.removeEventListener('click', handler);
```

### Всплытие и перехват

```javascript
// Фазы: перехват → цель → всплытие
div.addEventListener('click', handler, true);  // перехват (capture)
div.addEventListener('click', handler, false); // всплытие (bubble, default)

// Остановка всплытия
e.stopPropagation();

// Остановка всех обработчиков
e.stopImmediatePropagation();
```

### Event delegation (делегирование)

```javascript
// ❌ Плохо — обработчик на КАЖДОМ элементе
document.querySelectorAll('.item').forEach(item => {
    item.addEventListener('click', handler);
});

// ✅ Хорошо — один обработчик на родителе
document.querySelector('.list').addEventListener('click', (e) => {
    const item = e.target.closest('.item');
    if (item) {
        console.log('Клик по:', item.textContent);
    }
});
```

### Важные события

| Событие | Описание |
|---------|----------|
| `click` | Клик мышью |
| `dblclick` | Двойной клик |
| `contextmenu` | Правая кнопка |
| `mouseenter` / `mouseleave` | Вход/выход мыши |
| `submit` | Отправка формы |
| `input` | Ввод текста |
| `keydown` / `keyup` | Нажатие/отпускание клавиши |
| `scroll` | Прокрутка |
| `load` | Загрузка страницы |
| `DOMContentLoaded` | DOM готов |

### Практика: табы

```javascript
function initTabs(container) {
    const buttons = container.querySelectorAll('[data-tab]');
    const panels = container.querySelectorAll('[data-panel]');

    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.tab;
            buttons.forEach(b => b.classList.remove('active'));
            panels.forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            container.querySelector(`[data-panel="${target}"]`).classList.add('active');
        });
    });
}
```

## Резюме
addEventListener — основной способ подписки на события. Делегирование — один обработчик на родителе вместо тысяч на дочерних. Всплытие идёт от цели к корню. Всегда используйте event delegation для динамических списков.
COURSE_DATA,
        ],
        [
            'title' => '4.4 Формы: FormData, валидация, файлы',
            'slug' => 'js-4-4-formy',
            'type' => 'text',
            'sort_order' => 23,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Формы и валидация

### Обработка формы

```javascript
const form = document.querySelector('form');

form.addEventListener('submit', (e) => {
    e.preventDefault();

    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    console.log(data); // { name: 'Иван', email: 'ivan@mail.com' }

    // Отправка на сервер
    fetch('/api/users', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data),
    });
});
```

### Валидация

```javascript
// Встроенная валидация
input.addEventListener('input', () => {
    if (input.validity.valid) {
        input.classList.remove('error');
    } else {
        input.classList.add('error');
        input.setCustomValidity('Введите корректный email');
    }
});

// Кастомная валидация
function validateEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function validatePassword(password) {
    return password.length >= 8 && /[A-Z]/.test(password);
}

function validateForm(data) {
    const errors = {};
    if (!data.name?.trim()) errors.name = 'Имя обязательно';
    if (!validateEmail(data.email)) errors.email = 'Некорректный email';
    if (!validatePassword(data.password)) errors.password = 'Минимум 8 символов, заглавная буква';
    return errors;
}
```

### Автокомплит с debounce

```javascript
function debounce(fn, delay) {
    let timer;
    return function(...args) {
        clearTimeout(timer);
        timer = setTimeout(() => fn.apply(this, args), delay);
    };
}

const search = debounce(async (query) => {
    const res = await fetch(`/api/search?q=${query}`);
    const data = await res.json();
    showSuggestions(data);
}, 300);

input.addEventListener('input', () => search(input.value));
```

### Загрузка файлов

```javascript
const fileInput = document.querySelector('input[type="file"]');

fileInput.addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (file) {
        console.log(`Файл: ${file.name}`);
        console.log(`Размер: ${file.size} байт`);
        console.log(`Тип: ${file.type}`);

        // Превью изображения
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (e) => {
                preview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    }
});
```

### Drag & Drop

```javascript
const dropZone = document.querySelector('.drop-zone');

dropZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropZone.classList.add('dragover');
});

dropZone.addEventListener('dragleave', () => {
    dropZone.classList.remove('dragover');
});

dropZone.addEventListener('drop', (e) => {
    e.preventDefault();
    dropZone.classList.remove('dragover');
    const files = e.dataTransfer.files;
    handleFiles(files);
});
```

## Резюме
FormData упрощает сбор данных формы. Всегда валидируйте данные. Используйте debounce для поиска. FileReader для превью файлов. drag & drop для интерактивных зон загрузки.
COURSE_DATA,
        ],
        [
            'title' => '4.5 CSS через JavaScript: классы, стили, computed styles',
            'slug' => 'js-4-5-dom-css',
            'type' => 'text',
            'sort_order' => 24,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## CSS через JavaScript

### Работа с классами

```javascript
const el = document.querySelector('.box');

el.classList.add('active', 'visible');
el.classList.remove('hidden');
el.classList.toggle('visible');
el.classList.contains('active'); // true/false

// Переключение между темами
document.body.classList.toggle('dark-theme');
```

### Инлайн стили

```javascript
const el = document.querySelector('.box');

el.style.color = 'red';
el.style.fontSize = '16px';
el.style.backgroundColor = '#fff';
el.style.cssText = 'color: red; font-size: 16px;';

// Удаление стиля
el.style.color = '';
el.removeAttribute('style');
```

### Вычислённые стили

```javascript
const el = document.querySelector('.box');
const styles = window.getComputedStyle(el);

console.log(styles.color);
console.log(styles.fontSize);
console.log(styles.display);
console.log(styles.width); // вычисленная ширина

// Проверка видимости
const isVisible = styles.display !== 'none' && styles.visibility !== 'hidden';
```

### CSS-переменные

```javascript
// Установка
el.style.setProperty('--primary-color', '#6366f1');
el.style.setProperty('--spacing', '16px');

// Чтение
const primary = getComputedStyle(el).getPropertyValue('--primary-color');

// Темная тема
document.documentElement.style.setProperty('--bg-color', '#1a1a2e');
document.documentElement.style.setProperty('--text-color', '#eee');
```

### Практика: анимации

```javascript
// CSS-классы для анимаций
function animate(element, animationClass) {
    return new Promise(resolve => {
        element.classList.add(animationClass);
        element.addEventListener('animationend', () => {
            element.classList.remove(animationClass);
            resolve();
        }, { once: true });
    });
}

// Использование
await animate(card, 'fade-in');
await animate(card, 'slide-up');
```

## Резюме
classList для управления классами. style для инлайн-стилей. getComputedStyle для чтения вычислённых стилей. CSS-переменные для динамических тем. Анимации через CSS-классы и promise.
COURSE_DATA,
        ],
        [
            'title' => '4.6 Атрибуты и data-свойства',
            'slug' => 'js-4-6-dom-attr',
            'type' => 'text',
            'sort_order' => 25,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Атрибуты и data-свойства

### Работа с атрибутами

```javascript
const el = document.querySelector('a');

// Чтение
el.getAttribute('href');
el.hasAttribute('href');
el.removeAttribute('target');

// Установка
el.setAttribute('target', '_blank');
el.setAttribute('data-id', '123');
```

### data-свойства

```html
<div id="card" data-id="123" data-user-name="Иван" data-role="admin">
    Карточка
</div>
```

```javascript
const card = document.getElementById('card');

// Чтение через dataset
card.dataset.id;           // '123'
card.dataset.userName;     // 'Иван' (camelCase!)
card.dataset.role;         // 'admin'

// Запись
card.dataset.status = 'active';
card.dataset.newValue = '123';
// → data-new-value="123"

// Удаление
delete card.dataset.status;
```

### Практика: интерактивные карточки

```javascript
// HTML:
// <div class="card" data-product-id="42" data-price="999">

document.querySelectorAll('.card').forEach(card => {
    card.addEventListener('click', () => {
        const productId = card.dataset.productId;
        const price = Number(card.dataset.price);
        addToCart(productId, price);
    });
});
```

### SVG и Canvas

```javascript
// SVG
const svg = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
svg.setAttribute('cx', '50');
svg.setAttribute('cy', '50');
svg.setAttribute('r', '40');

// Canvas
const canvas = document.getElementById('canvas');
const ctx = canvas.getContext('2d');
ctx.fillStyle = 'red';
ctx.fillRect(0, 0, 100, 100);
```

## Резюме
getAttribute/setAttribute для произвольных атрибутов. dataset для data-* свойств (автоматическое преобразование имён). data-атрибуты удобны для хранения метаданных в HTML.
COURSE_DATA,
        ],

        // MODULE 4 QUIZ
        [
            'title' => '📝 Тест: DOM и события',
            'slug' => 'quiz-js-4-dom',
            'type' => 'quiz',
            'sort_order' => 26,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 4: DOM и события',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что делает querySelector?', 'type' => 'single', 'options' => ['Все элементы', 'Первый подходящий элемент', 'Элемент по ID', 'Все элементы по классу'], 'correct_answer' => 1, 'explanation' => 'querySelector возвращает первый элемент, соответствующий CSS-селектору.', 'xp' => 5],
                    ['question' => 'Что такое event delegation?', 'type' => 'single', 'options' => ['Удаление событий', 'Обработка на родителе через event.target', 'Создание событий', 'Клонирование событий'], 'correct_answer' => 1, 'explanation' => 'Event delegation — обработка событий на родительском элементе.', 'xp' => 10],
                    ['question' => 'Как безопасно вставить текст пользователя?', 'type' => 'single', 'options' => ['innerHTML', 'textContent', 'outerHTML', 'insertAdjacentHTML'], 'correct_answer' => 1, 'explanation' => 'textContent безопасен от XSS-атак, в отличие от innerHTML.', 'xp' => 10],
                    ['question' => 'Что делает e.preventDefault()?', 'type' => 'single', 'options' => ['Останавливает всплытие', 'Отменяет стандартное действие', 'Удаляет элемент', 'Создаёт событие'], 'correct_answer' => 1, 'explanation' => 'preventDefault отменяет стандартное поведение браузера.', 'xp' => 10],
                    ['question' => 'Как читать data-атрибуты?', 'type' => 'single', 'options' => ['el.data', 'el.dataset', 'el.getAttribute()', 'el.dataSet'], 'correct_answer' => 1, 'explanation' => 'dataset возвращает объект с data-* свойствами.', 'xp' => 10],
                    ['question' => 'Что такое FormData?', 'type' => 'single', 'options' => ['CSS-стиль', 'Объект с данными формы', 'Тип события', 'Атрибут элемента'], 'correct_answer' => 1, 'explanation' => 'FormData собирает данные формы для отправки на сервер.', 'xp' => 15],
                    ['question' => 'Как получить вычисленный стиль элемента?', 'type' => 'single', 'options' => ['el.style', 'el.styles', 'getComputedStyle(el)', 'el.computedStyle'], 'correct_answer' => 2, 'explanation' => 'getComputedStyle возвращает вычисленные стили элемента.', 'xp' => 10],
                    ['question' => 'Что делает classList.toggle()?', 'type' => 'single', 'options' => ['Добавляет', 'Удаляет', 'Переключает класс', 'Проверяет наличие'], 'correct_answer' => 2, 'explanation' => 'toggle добавляет класс если его нет, удаляет если есть.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 5: ООП =====================
        [
            'title' => '5.1 Классы: constructor, методы, поля',
            'slug' => 'js-5-1-oop-klassy',
            'type' => 'text',
            'sort_order' => 27,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Классы

### Основы классов

```javascript
class User {
    // Приватное свойство (ES2022)
    #password;

    // Свойства класса
    static count = 0;

    constructor(name, email, password) {
        this.name = name;
        this.email = email;
        this.#password = password;
        User.count++;
    }

    // Метод экземпляра
    getInfo() {
        return `${this.name} (${this.email})`;
    }

    // Геттер
    get password() {
        return '*'.repeat(8);
    }

    // Сеттер
    set password(value) {
        if (value.length < 8) {
            throw new Error('Минимум 8 символов');
        }
        this.#password = value;
    }

    // Статический метод
    static create(name, email) {
        return new User(name, email, 'default123');
    }

    // Статический метод
    static getCount() {
        return User.count;
    }
}

// Создание экземпляра
const user = new User('Иван', 'ivan@mail.com', 'secret123');
console.log(user.getInfo()); // Иван (ivan@mail.com)
console.log(user.password);  // ********

// Статические методы
const newUser = User.create('Пётр', 'petr@mail.com');
console.log(User.getCount()); // 2
```

### Поля классов (Class Fields)

```javascript
class Counter {
    // Публичное поле
    count = 0;

    // Приватное поле
    #step = 1;

    increment() {
        this.count += this.#step;
    }

    decrement() {
        this.count -= this.#step;
    }
}
```

### Геттеры и сеттеры

```javascript
class Temperature {
    #celsius;

    constructor(celsius) {
        this.#celsius = celsius;
    }

    get fahrenheit() {
        return this.#celsius * 9 / 5 + 32;
    }

    set fahrenheit(f) {
        this.#celsius = (f - 32) * 5 / 9;
    }

    get kelvin() {
        return this.#celsius + 273.15;
    }
}

const temp = new Temperature(100);
console.log(temp.fahrenheit); // 212
temp.fahrenheit = 32;
console.log(temp.kelvin);     // 273.15
```

## Резюме
Классы — синтаксический сахар над прототипами. Constructor инициализирует экземпляр. Методы определяются без function. # — приватные свойства. static — методы/свойства класса.
COURSE_DATA,
        ],
        [
            'title' => '5.2 Наследование: extends и super',
            'slug' => 'js-5-2-oop-nasledovanie',
            'type' => 'text',
            'sort_order' => 28,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Наследование: extends и super

### Базовое наследование

```javascript
class Animal {
    constructor(name) {
        this.name = name;
    }

    speak() {
        return `${this.name} издаёт звук`;
    }
}

class Dog extends Animal {
    speak() {
        return `${this.name} гавкает`;
    }
}

class Cat extends Animal {
    speak() {
        return `${this.name} мяукает`;
    }
}

const dog = new Dog('Шарик');
console.log(dog.speak()); // Шарик гавкает
```

### super — вызов родителя

```javascript
class Puppy extends Dog {
    constructor(name, breed) {
        super(name); // ОБЯЗАТЕЛЬНО вызвать super() перед this
        this.breed = breed;
    }

    speak() {
        return `Щенок: ${super.speak()}`;
    }
}

const puppy = new Puppy('Тузик', 'Лабрадор');
console.log(puppy.speak()); // Щенок: Тузик гавкает
```

### Цепочка наследования

```javascript
class Shape {
    constructor(color) {
        this.color = color;
    }

    describe() {
        return `Фигура: ${this.color}`;
    }
}

class Rectangle extends Shape {
    constructor(color, width, height) {
        super(color);
        this.width = width;
        this.height = height;
    }

    area() {
        return this.width * this.height;
    }

    describe() {
        return `Прямоугольник ${this.width}x${this.height}, ${this.color}`;
    }
}

class Square extends Rectangle {
    constructor(color, size) {
        super(color, size, size);
    }

    describe() {
        return `Квадрат ${this.width}x${this.width}, ${this.color}`;
    }
}

const square = new Square('красный', 5);
console.log(square.area());     // 25
console.log(square.describe()); // Квадрат 5x5, красный
```

### instanceof

```javascript
const square = new Square('красный', 5);

square instanceof Square;     // true
square instanceof Rectangle;  // true
square instanceof Shape;      // true
square instanceof Animal;     // false
```

## Резюме
extends создаёт наследование. super() вызывает конструктор родителя (обязательно перед this). super.method() вызывает метод родителя. instanceof проверяет цепочку наследования.
COURSE_DATA,
        ],
        [
            'title' => '5.3 Приватные свойства и static',
            'slug' => 'js-5-3-oop-privatnoe',
            'type' => 'text',
            'sort_order' => 29,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Приватные свойства и static

### Приватные свойства (#)

```javascript
class BankAccount {
    #balance;
    #pin;
    #transactions = [];

    constructor(owner, balance, pin) {
        this.owner = owner;
        this.#balance = balance;
        this.#pin = pin;
    }

    withdraw(amount, pin) {
        if (pin !== this.#pin) throw new Error('Неверный PIN');
        if (amount > this.#balance) throw new Error('Недостаточно средств');
        this.#balance -= amount;
        this.#transactions.push({ type: 'withdraw', amount, date: new Date() });
    }

    deposit(amount) {
        this.#balance += amount;
        this.#transactions.push({ type: 'deposit', amount, date: new Date() });
    }

    get balance() {
        return this.#balance;
    }

    get transactionCount() {
        return this.#transactions.length;
    }
}

const account = new BankAccount('Иван', 10000, '1234');
console.log(account.balance); // 10000
// account.#balance; // SyntaxError!
```

### Сравнение: # vs _ (underscore)

```javascript
class User {
    _name; // «приватный» по договорённости
    #realPrivate; // реально приватный

    constructor(name) {
        this._name = name; // доступен!
        this.#realPrivate = 'secret';
    }
}

const user = new User('Иван');
console.log(user._name); // 'Иван' — доступен, это просто convention
// console.log(user.#realPrivate); // SyntaxError!
```

### Static свойства и методы

```javascript
class MathUtils {
    static PI = 3.14159;

    static add(a, b) {
        return a + b;
    }

    static factorial(n) {
        if (n <= 1) return 1;
        return n * MathUtils.factorial(n - 1);
    }

    static #privateHelper() {
        return 'приватный хелпер';
    }
}

console.log(MathUtils.PI);          // 3.14159
console.log(MathUtils.add(1, 2));   // 3
console.log(MathUtils.factorial(5)); // 120
```

## Резюме
# — настоящая приватность (SyntaxError при доступе снаружи). _ — только договорённость. static — методы/свойства класса, не экземпляра. Используйте # для инкапсуляции.
COURSE_DATA,
        ],
        [
            'title' => '5.4 Прототипы и прототипное наследование',
            'slug' => 'js-5-4-oop-prototypy',
            'type' => 'text',
            'sort_order' => 30,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Прототипы и прототипное наследование

### Что такое прототип?

```javascript
const user = { name: 'Иван' };
const admin = Object.create(user);
admin.role = 'admin';

console.log(admin.name); // 'Иван' — из прототипа!
console.log(admin.__proto__ === user); // true

// Цепочка прототипов
console.log(admin.hasOwnProperty('role')); // true (свой метод)
console.log(admin.hasOwnProperty('name')); // false (из прототипа)
```

### Прототипный конструктор

```javascript
function User(name) {
    this.name = name;
}

User.prototype.greet = function() {
    return `Привет, ${this.name}!`;
};

const user = new User('Иван');
console.log(user.greet()); // Привет, Иван!
```

### __proto__ vs prototype

```javascript
// __proto__ — ссылка на прототип экземпляра
user.__proto__ === User.prototype; // true

// prototype — объект, который становится прототипом для новых экземпляров
User.prototype; // { greet: function }
```

### instanceof и prototype chain

```javascript
class Animal {}
class Dog extends Animal {}

const dog = new Dog();

dog instanceof Dog;    // true
dog instanceof Animal; // true
dog instanceof Object; // true

// Цепочка прототипов
Object.getPrototypeOf(dog) === Dog.prototype; // true
Object.getPrototypeOf(Dog.prototype) === Animal.prototype; // true
```

### Паттерны на прототипах

```javascript
// Мixin — множественное наследование
const Serializable = {
    serialize() {
        return JSON.stringify(this);
    }
};

const Loggable = {
    log() {
        console.log(this.toString());
    }
};

class User {
    constructor(name) {
        this.name = name;
    }
}

Object.assign(User.prototype, Serializable, Loggable);

const user = new User('Иван');
user.serialize(); // '{"name":"Иван"}'
```

## Резюме
Каждый объект имеет __proto__. prototype — объект для новых экземпляров. Цепочка прототипов: экземпляр → User.prototype → Object.prototype. Object.create() создаёт объект с указанным прототипом.
COURSE_DATA,
        ],

        // MODULE 5 QUIZ
        [
            'title' => '📝 Тест: ООП в JavaScript',
            'slug' => 'quiz-js-5-oop',
            'type' => 'quiz',
            'sort_order' => 31,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 5: ООП в JavaScript',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое приватное свойство?', 'type' => 'single', 'options' => ['private name', '#name', 'this._name', 'const name'], 'correct_answer' => 1, 'explanation' => '# — синтаксис приватных свойств (ES2022).', 'xp' => 10],
                    ['question' => 'Что делает extends?', 'type' => 'single', 'options' => ['Создаёт интерфейс', 'Наследует класс', 'Импортирует', 'Удаляет'], 'correct_answer' => 1, 'explanation' => 'extends используется для наследования классов.', 'xp' => 10],
                    ['question' => 'Что такое static метод?', 'type' => 'single', 'options' => ['Метод экземпляра', 'Метод класса', 'Абстрактный метод', 'Приватный метод'], 'correct_answer' => 1, 'explanation' => 'Static методы принадлежат классу, не экземпляру.', 'xp' => 10],
                    ['question' => 'Что делает super()?', 'type' => 'single', 'options' => ['Создаёт объект', 'Вызывает конструктор родителя', 'Удаляет класс', 'Импортирует модуль'], 'correct_answer' => 1, 'explanation' => 'super() вызывает конструктор родительского класса.', 'xp' => 15],
                    ['question' => 'Что такое прототип?', 'type' => 'single', 'options' => ['Класс', 'Объект-предок для наследования', 'Интерфейс', 'Модуль'], 'correct_answer' => 1, 'explanation' => 'Прототип — объект, от которого наследуются свойства.', 'xp' => 10],
                    ['question' => 'Как создать экземпляр класса?', 'type' => 'single', 'options' => ['class User()', 'new User()', 'User.create()', 'User()'], 'correct_answer' => 1, 'explanation' => 'Оператор new создаёт экземпляр класса.', 'xp' => 5],
                    ['question' => 'Что такое getter?', 'type' => 'single', 'options' => ['Метод установки', 'Метод получения свойства', 'Конструктор', 'Статический метод'], 'correct_answer' => 1, 'explanation' => 'Getter — метод для получения значения свойства.', 'xp' => 10],
                    ['question' => 'Где должен вызываться super() в дочернем классе?', 'type' => 'single', 'options' => ['В конце конструктора', 'До обращения к this', 'После this', 'В любом месте'], 'correct_answer' => 1, 'explanation' => 'super() должен быть вызван ДО первого обращения к this.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 6: АСИНХРОННОСТЬ =====================
        [
            'title' => '6.1 Callbacks и проблема callback hell',
            'slug' => 'js-6-1-async-callbacks',
            'type' => 'text',
            'sort_order' => 32,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Callbacks и проблема callback hell

### Синхронный vs Асинхронный код

```javascript
console.log('1');
// Представим, что здесь запрос к серверу на 3 секунды
console.log('2');
console.log('3');
// Вывод: 1, 2, 3 (мгновенно, без задержки)
```

### Callbacks

```javascript
function fetchData(callback) {
    setTimeout(() => {
        callback(null, { data: 'Hello' });
    }, 1000);
}

fetchData((err, data) => {
    if (err) console.error(err);
    console.log(data);
});
```

### Проблема Callback Hell

```javascript
// ❌ Callback Hell — горизонтальная пирамида
getUser(id, (err, user) => {
    if (err) return handleError(err);
    getPosts(user.id, (err, posts) => {
        if (err) return handleError(err);
        getComments(posts[0].id, (err, comments) => {
            if (err) return handleError(err);
            console.log(comments);
        });
    });
});

// Проблемы:
// 1. Сложно читать
// 2. Сложно обрабатывать ошибки
// 3. Сложно модифицировать
// 4. Нет стандарта
```

### Promise — решение

```javascript
// ✅ Promises — плоская цепочка
getUser(id)
    .then(user => getPosts(user.id))
    .then(posts => getComments(posts[0].id))
    .then(comments => console.log(comments))
    .catch(err => handleError(err));
```

### Promise — создание

```javascript
const promise = new Promise((resolve, reject) => {
    setTimeout(() => {
        const success = true;
        if (success) {
            resolve('Данные получены!');
        } else {
            reject(new Error('Ошибка загрузки'));
        }
    }, 1000);
});

promise
    .then(data => console.log(data))  // 'Данные получены!'
    .catch(err => console.error(err))
    .finally(() => console.log('Всегда выполняется'));
```

### Цепочки Promise

```javascript
function fetchUser(id) {
    return fetch(`/api/users/${id}`)
        .then(res => res.json());
}

function fetchPosts(userId) {
    return fetch(`/api/posts?userId=${userId}`)
        .then(res => res.json());
}

// Плоская цепочка вместо callback hell
fetchUser(1)
    .then(user => fetchPosts(user.id))
    .then(posts => {
        console.log(posts);
    })
    .catch(err => {
        console.error(err);
    });
```

## Резюме
Callback — функция как аргумент. Callback hell — глубокая вложенность. Promise — объект результата асинхронной операции. then/catch/finally для обработки. Цепочки Promise вместо вложенности.
COURSE_DATA,
        ],
        [
            'title' => '6.2 async/await: синтаксис и обработка ошибок',
            'slug' => 'js-6-2-async-await',
            'type' => 'text',
            'sort_order' => 33,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## async/await

### Основы

```javascript
// async-функция всегда возвращает Promise
async function getData() {
    return 'Привет'; // автоматически обёрнуто в Promise.resolve('Привет')
}

// await — ждёт завершения Promise
async function fetchUserData() {
    try {
        const user = await fetchUser(id);
        const posts = await fetchPosts(user.id);
        const comments = await fetchComments(posts[0].id);
        return comments;
    } catch (err) {
        console.error('Ошибка:', err.message);
    }
}
```

### Параллельные запросы

```javascript
// ✅ Параллельно
const [users, posts, comments] = await Promise.all([
    fetchUsers(),
    fetchPosts(),
    fetchComments(),
]);

// ✅ Последовательно (когда второй зависит от первого)
const user = await fetchUser(id);
const posts = await fetchPosts(user.id);
```

### Fetch API

```javascript
// GET
const res = await fetch('https://api.example.com/users');
if (!res.ok) throw new Error(`HTTP ${res.status}`);
const data = await res.json();

// POST
const res = await fetch('https://api.example.com/users', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ name: 'Иван', email: 'ivan@mail.com' })
});

// PUT
const res = await fetch(`/api/users/${id}`, {
    method: 'PUT',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ name: 'Новое имя' })
});

// DELETE
await fetch(`/api/users/${id}`, { method: 'DELETE' });
```

### AbortController — таймаут

```javascript
async function fetchWithTimeout(url, timeoutMs = 5000) {
    const controller = new AbortController();
    const timeout = setTimeout(() => controller.abort(), timeoutMs);

    try {
        const res = await fetch(url, { signal: controller.signal });
        clearTimeout(timeout);
        return await res.json();
    } catch (err) {
        if (err.name === 'AbortError') {
            throw new Error(`Запрос превысил ${timeoutMs}мс`);
        }
        throw err;
    }
}
```

## Резюме
async/await — современный синтаксис для асинхронного кода. await ждёт Promise. try/catch для ошибок. Promise.all для параллельных запросов. AbortController для таймаутов.
COURSE_DATA,
        ],
        [
            'title' => '6.3 Параллельные запросы: Promise.all, Promise.race, Promise.any',
            'slug' => 'js-6-3-async-paralell',
            'type' => 'text',
            'sort_order' => 34,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Параллельные запросы

### Promise.all — все должны выполниться

```javascript
// Все три запроса параллельно
const [users, posts, comments] = await Promise.all([
    fetch('/api/users').then(r => r.json()),
    fetch('/api/posts').then(r => r.json()),
    fetch('/api/comments').then(r => r.json()),
]);

// Если ОДИН упал — все отклоняются
try {
    const [a, b] = await Promise.all([promise1, promise2]);
} catch (err) {
    console.error('Один из запросов упал:', err);
}
```

### Promise.allSettled — все завершаются

```javascript
// Все завершаются (успешно или с ошибкой)
const results = await Promise.allSettled([
    fetch('/api/users'),
    fetch('/api/posts'),
    fetch('/api/missing'), // 404 — но не отклоняет!
]);

results.forEach((result, i) => {
    if (result.status === 'fulfilled') {
        console.log(`Запрос ${i}:`, result.value);
    } else {
        console.log(`Запрос ${i} упал:`, result.reason);
    }
});
```

### Promise.race — первый завершается

```javascript
// Первый успешный или первый упавший
const result = await Promise.race([
    fetch('/api/fast'),
    fetch('/api/slow'),
]);
// Вернёт результат быстрого запроса
```

### Promise.any — первый успешный

```javascript
// Первый успешный (ошибки игнорируются)
const result = await Promise.any([
    fetch('/mirror1/data').then(r => { if (!r.ok) throw Error(); return r; }),
    fetch('/mirror2/data').then(r => { if (!r.ok) throw Error(); return r; }),
]);

// Если все упали — AggregateError
try {
    await Promise.any([failed1, failed2]);
} catch (err) {
    console.log(err instanceof AggregateError); // true
    console.log(err.errors); // [Error, Error]
}
```

### Практика: параллельные запросы с ограничением

```javascript
async function parallelLimit(tasks, limit) {
    const results = [];
    const executing = new Set();

    for (const task of tasks) {
        const p = task().then(result => {
            executing.delete(p);
            return result;
        });
        executing.add(p);
        results.push(p);

        if (executing.size >= limit) {
            await Promise.race(executing);
        }
    }

    return Promise.all(results);
}

// Использование
const urls = ['/api/1', '/api/2', '/api/3', '/api/4', '/api/5'];
const tasks = urls.map(url => () => fetch(url).then(r => r.json()));
const results = await parallelLimit(tasks, 3); // макс. 3 параллельных
```

## Резюме
Promise.all — все должны выполниться. Promise.allSettled — все завершаются. Promise.race — первый завершается (успешно или нет). Promise.any — первый успешный. Выбор зависит от задачи.
COURSE_DATA,
        ],

        // MODULE 6 QUIZ
        [
            'title' => '📝 Тест: Асинхронность',
            'slug' => 'quiz-js-6-async',
            'type' => 'quiz',
            'sort_order' => 35,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 6: Асинхронность',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что делает await?', 'type' => 'single', 'options' => ['Ускоряет код', 'Ждёт завершения Promise', 'Останавливает выполнение', 'Создаёт Promise'], 'correct_answer' => 1, 'explanation' => 'await приостанавливает async-функцию до завершения Promise.', 'xp' => 10],
                    ['question' => 'Что такое Promise?', 'type' => 'single', 'options' => ['Обещание вернуть данные', 'Объект для асинхронных операций', 'Функция обратного вызова', 'Переменная'], 'correct_answer' => 1, 'explanation' => 'Promise — объект результата асинхронной операции.', 'xp' => 10],
                    ['question' => 'Что делает Promise.all()?', 'type' => 'single', 'options' => ['Последовательно', 'Параллельно все', 'Отменяет все', 'Создаёт один'], 'correct_answer' => 1, 'explanation' => 'Promise.all выполняет все Promises параллельно.', 'xp' => 15],
                    ['question' => 'Что такое Event Loop?', 'type' => 'single', 'options' => ['Цикл событий в DOM', 'Механизм обработки асинхронного кода', 'Функция для событий', 'Объект событий'], 'correct_answer' => 1, 'explanation' => 'Event loop обрабатывает очередь сообщений и микротаски.', 'xp' => 15],
                    ['question' => 'Как перехватить ошибку в async/await?', 'type' => 'single', 'options' => ['.catch()', 'try/catch', 'if/else', 'return null'], 'correct_answer' => 1, 'explanation' => 'В async/await ошибки перехватываются через try/catch.', 'xp' => 10],
                    ['question' => 'Что такое микротаска?', 'type' => 'single', 'options' => ['setTimeout', 'Promise.then', 'setInterval', 'fetch'], 'correct_answer' => 1, 'explanation' => 'Promise.then — микротаска, выполняется раньше макротасок.', 'xp' => 15],
                    ['question' => 'Что делает AbortController?', 'type' => 'single', 'options' => ['Ускоряет запрос', 'Отменяет fetch', 'Кэширует данные', 'Повторяет запрос'], 'correct_answer' => 1, 'explanation' => 'AbortController позволяет отменить fetch запрос.', 'xp' => 10],
                    ['question' => 'Порядок: sync, micro, macro — какой первый?', 'type' => 'single', 'options' => ['macro', 'micro', 'sync', 'async'], 'correct_answer' => 2, 'explanation' => 'Сначала синхронный код, потом микротаски, потом макротаски.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 7: МОДУЛИ И ES6+ =====================
        [
            'title' => '7.1 import/export и модули',
            'slug' => 'js-7-1-moduli',
            'type' => 'text',
            'sort_order' => 36,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## import/export и модули

### Экспорт

```javascript
// utils.js

// Именованный экспорт
export const PI = 3.14159;
export function add(a, b) {
    return a + b;
}

// Дефолтный экспорт (один на модуль)
export default class Calculator {
    // ...
}

// Re-export
export { PI, add };
```

### Импорт

```javascript
// main.js

// Дефолтный импорт
import Calculator from './utils.js';

// Именованные импорты
import { PI, add } from './utils.js';

// Переименование
import { PI as Pi } from './utils.js';

// Всё сразу
import * as Utils from './utils.js';
Utils.PI;
Utils.add(1, 2);

// Динамический импорт
const module = await import('./lazy.js');
module.default();
```

### Re-export (точка входа)

```javascript
// index.js — точка входа
export { default as User } from './User.js';
export { default as Post } from './Post.js';
export * from './utils.js';
```

### Типы модулей

| Тип | Файл | Описание |
|-----|------|----------|
| ES Modules | `import/export` | Стандарт ES2015+ |
| CommonJS | `require()` | Node.js |
| AMD | `define()` | Устаревший |

### Практика: структура проекта

```
src/
├── components/
│   ├── Button.js
│   └── Modal.js
├── utils/
│   ├── api.js
│   └── helpers.js
├── pages/
│   ├── Home.js
│   └── About.js
└── main.js
```

## Резюме
import/export — стандартный способ модулей. Именованный экспорт — множество на модуль. Дефолтный — один на модуль. Динамический импорт для lazy loading. ES Modules — стандарт для браузеров и современного Node.js.
COURSE_DATA,
        ],
        [
            'title' => '7.2 Optional chaining и Nullish coalescing',
            'slug' => 'js-7-2-es6-plus',
            'type' => 'text',
            'sort_order' => 37,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Optional chaining и Nullish coalescing

### Optional chaining (?.)

```javascript
// Безопасный доступ к вложенным свойствам
const user = {
    profile: {
        name: 'Иван',
        address: {
            city: 'Москва'
        }
    }
};

// Без optional chaining (опасно!)
const city = user && user.profile && user.profile.address && user.profile.address.city;

// С optional chaining (безопасно!)
const city = user?.profile?.address?.city; // 'Москва'

// Если что-то null/undefined — вернёт undefined без ошибки
const zip = user?.profile?.address?.zip; // undefined (без ошибки!)

// С методами
user?.getName?.(); // undefined если метода нет

// С вычисляемыми свойствами
user?.['profile']?.name; // 'Иван'
```

### Nullish coalescing (??)

```javascript
// Возвращает правое значение ТОЛЬКО если левое null или undefined
const name = null ?? 'Гость';     // 'Гость'
const name = 'Иван' ?? 'Гость';  // 'Иван'

// Важное отличие от ||:
0 || 'default';  // 'default' (0 falsy!)
0 ?? 'default';  // 0 (не null/undefined)

'' || 'default'; // 'default' (пустая строка falsy!)
'' ?? 'default'; // '' (не null/undefined)

false || 'default'; // 'default' (false falsy!)
false ?? 'default'; // false (не null/undefined)
```

### Комбинация: ?. и ??

```javascript
// Безопасное значение по умолчанию
const city = user?.address?.city ?? 'Неизвестно';

// Безопасный вызов метода с дефолтом
const result = obj?.method?.() ?? defaultValue;

// Безопасный доступ к массиву
const first = arr?.[0] ?? 'пустой массив';
```

### Практика

```javascript
// API-ответ с неизвестной структурой
const response = await fetch('/api/user');
const data = await response.json();

// Безопасное извлечение данных
const userName = data?.user?.name ?? 'Аноним';
const userRole = data?.user?.permissions?.role ?? 'guest';
const avatar = data?.user?.avatar?.url ?? '/default-avatar.png';

// Проверка вложенных методов
const value = service?.getData?.()?.result?.value ?? null;
```

## Резюме
?. — безопасный доступ к вложенным свойствам. ?? — nullish coalescing, возвращает правое только для null/undefined. Вместе они делают код безопасным и читаемым.
COURSE_DATA,
        ],
        [
            'title' => '7.3 WeakMap, WeakSet, WeakRef: слабые ссылки',
            'slug' => 'js-7-3-weak',
            'type' => 'text',
            'sort_order' => 38,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## WeakMap, WeakSet, WeakRef

### WeakMap — слабые ссылки на ключи

```javascript
const weakMap = new WeakMap();

let obj = { name: 'Иван' };
weakMap.set(obj, 'данные');
console.log(weakMap.get(obj)); // 'данные'

obj = null; // объект может быть собран сборщиком мусора

// Ограничения WeakMap:
// - Ключи ТОЛЬКО объекты
// - Нет .size
// - Нет перебора (forEach, keys, values)
// - Нет clear()
```

### WeakSet — слабые ссылки в множестве

```javascript
const weakSet = new WeakSet();

let user1 = { name: 'Иван' };
let user2 = { name: 'Пётр' };

weakSet.add(user1);
weakSet.add(user2);

weakSet.has(user1); // true
weakSet.delete(user1);

user1 = null; // может быть собран GC
```

### WeakRef — слабые ссылки (ES2021)

```javascript
class Cache {
    #map = new WeakMap();

    set(key, value) {
        this.#map.set(key, { data: value, timestamp: Date.now() });
    }

    get(key) {
        const entry = this.#map.get(key);
        return entry?.data;
    }
}

// Использование
const cache = new Cache();
let heavyObject = { /* большой объект */ };
cache.set(heavyObject, 'закэшировано');
heavyObject = null; // объект может быть собран GC
```

### Практика: привязка данных к DOM-элементам

```javascript
const elementData = new WeakMap();

function bindData(element, data) {
    elementData.set(element, data);
}

function getData(element) {
    return elementData.get(element);
}

// Данные автоматически удаляются при удалении элемента
const card = document.createElement('div');
bindData(card, { userId: 42 });
// Когда card будет удалён из DOM, данные тоже будут собраны GC
```

## Резюме
WeakMap/WeakSet хранят слабые ссылки — GC может удалить ключи. WeakRef — слабая ссылка на объект. Используйте для кэшей, привязки данных к DOM, избежания утечек памяти.
COURSE_DATA,
        ],

        // MODULE 7 QUIZ
        [
            'title' => '📝 Тест: Модули и ES6+',
            'slug' => 'quiz-js-7-moduli',
            'type' => 'quiz',
            'sort_order' => 39,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 7: Модули и ES6+',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что делает import * as Utils?', 'type' => 'single', 'options' => ['Импортирует всё', 'Импортирует дефолтный экспорт', 'Создаёт модуль', 'Удаляет модуль'], 'correct_answer' => 0, 'explanation' => 'import * импортирует все именованные экспорты как объект.', 'xp' => 5],
                    ['question' => 'Что такое optional chaining (?.)?', 'type' => 'single', 'options' => ['Удаление свойств', 'Безопасный доступ к вложенным свойствам', 'Создание объектов', 'Клонирование'], 'correct_answer' => 1, 'explanation' => '?. безопасно обращается к вложенным свойствам без ошибки.', 'xp' => 10],
                    ['question' => 'Чем ?? отличается от ||?', 'type' => 'single', 'options' => ['Ничем', '?? работает только с null/undefined', '|| работает только с null/undefined', '?? быстрее'], 'correct_answer' => 1, 'explanation' => '?? возвращает правое значение только для null/undefined, не для 0 и пустой строки.', 'xp' => 15],
                    ['question' => 'Какой файл является точкой входа модулей?', 'type' => 'single', 'options' => ['index.js', 'main.js', 'app.js', 'entry.js'], 'correct_answer' => 0, 'explanation' => 'index.js — стандартная точка входа.', 'xp' => 5],
                    ['question' => 'Что такое WeakMap?', 'type' => 'single', 'options' => ['Обычный Map', 'Map со слабыми ссылками', 'Массив объектов', 'Функция'], 'correct_answer' => 1, 'explanation' => 'WeakMap хранит слабые ссылки — GC может удалить ключи.', 'xp' => 10],
                    ['question' => 'Какой импорт позволяет переименовать?', 'type' => 'single', 'options' => ['import x from', 'import { x as y } from', 'import * from', 'import x, { y } from'], 'correct_answer' => 1, 'explanation' => 'Синтаксис { original as renamed } позволяет переименовать при импорте.', 'xp' => 10],
                    ['question' => 'Динамический импорт — какой синтаксис?', 'type' => 'single', 'options' => ['import module from', 'await import("./module")', 'require("./module")', 'import module'], 'correct_answer' => 1, 'explanation' => 'import() — динамический импорт, возвращает Promise.', 'xp' => 15],
                    ['question' => 'Что такое re-export?', 'type' => 'single', 'options' => ['Импорт', 'Экспорт из другого модуля', 'Удаление модуля', 'Копирование модуля'], 'correct_answer' => 1, 'explanation' => 'Re-export позволяет экспортировать из другого модуля через export { x } from.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 8: ПРОДВИНУТЫЕ КОНЦЕПЦИИ =====================
        [
            'title' => '8.1 Event Loop: синхронный код, микротаски, макротаски',
            'slug' => 'js-8-1-eventloop',
            'type' => 'text',
            'sort_order' => 40,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Event Loop

### Порядок выполнения

```javascript
console.log('1');                          // синхронный
setTimeout(() => console.log('2'), 0);    // макротаска
Promise.resolve().then(() => console.log('3')); // микротаска
console.log('4');                          // синхронный

// Порядок: 1, 4, 3, 2
// Синхронный → микротаски → макротаски
```

### Что такое микротаски?

```javascript
// Микротаски (выполняются ПОСЛЕ синхронного, ПЕРЕД макротасками)
Promise.resolve().then(() => console.log('micro'));
queueMicrotask(() => console.log('micro'));
MutationObserver — тоже микротаска

// Макротаски
setTimeout(() => console.log('macro'), 0);
setInterval(() => console.log('macro'), 1000);
requestAnimationFrame(() => console.log('macro'));
```

### Сложный пример

```javascript
console.log('start');

setTimeout(() => console.log('timeout1'), 0);

Promise.resolve()
    .then(() => console.log('promise1'))
    .then(() => console.log('promise2'));

setTimeout(() => console.log('timeout2'), 0);

console.log('end');

// Вывод:
// start
// end
// promise1
// promise2
// timeout1
// timeout2
```

### Очереди в Event Loop

```
┌───────────────────────────────┐
│         Call Stack             │  ← Синхронный код
│  (стек вызовов)               │
└──────────────┬────────────────┘
               │
┌──────────────▼────────────────┐
│       Microtask Queue         │  ← Promise.then, queueMicrotask
│  (очередь микротасок)         │     Выполняются ПОСЛЕ каждой таски
└──────────────┬────────────────┘
               │
┌──────────────▼────────────────┐
│       Macro Task Queue        │  ← setTimeout, setInterval
│  (очередь макротасок)         │     Выполняются по одной за цикл
└──────────────┬────────────────┘
               │
         Event Loop
```

### Практика: когда что использовать

```javascript
// Синхронный — для быстрых операций
const result = data.map(item => item.value);

// Микротаска — для немедленного выполнения после текущего кода
Promise.resolve().then(() => updateUI());

// Макротаска — для отложенного выполнения
setTimeout(() => {
    // Выполнится после текущего кода + микротасок
}, 0);

// requestAnimationFrame — для анимаций
function animate() {
    // Вызывается перед перерисовкой экрана
    requestAnimationFrame(animate);
}
```

## Резюме
Event Loop управляет выполнением асинхронного кода. Синхронный код → микротаски (Promise) → макротаски (setTimeout). Порядок: 1, 4, 3, 2 в классическом примере.
COURSE_DATA,
        ],
        [
            'title' => '8.2 this: контекст вызова, call, apply, bind',
            'slug' => 'js-8-2-this',
            'type' => 'text',
            'sort_order' => 41,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## this: контекст вызова

### Что такое this?

```javascript
const user = {
    name: 'Иван',
    greet() {
        console.log(`Привет, ${this.name}`); // 'Иван'
    },
    greetArrow: () => {
        console.log(this.name); // undefined! arrow не имеет this
    }
};

user.greet();       // 'Иван'
user.greetArrow();  // undefined
```

### Потерянный контекст

```javascript
const user = {
    name: 'Иван',
    greet() {
        console.log(`Привет, ${this.name}`);
    }
};

const greet = user.greet;
greet(); // undefined — this = globalThis

// Решения:
const bound = user.greet.bind(user);
bound(); // 'Иван'

// Или arrow function в конструкторе
class User {
    constructor(name) {
        this.name = name;
    }
    greet = () => {
        console.log(`Привет, ${this.name}`);
    };
}
```

### call, apply, bind

```javascript
function greet(greeting, punctuation) {
    return `${greeting}, ${this.name}${punctuation}`;
}

const user = { name: 'Иван' };

// call — вызов с контекстом
greet.call(user, 'Привет', '!'); // 'Привет, Иван!'

// apply — массив аргументов
greet.apply(user, ['Привет', '!']); // 'Привет, Иван!'

// bind — новая функция с контекстом
const bound = greet.bind(user);
bound('Привет', '!'); // 'Привет, Иван!'
```

### Пять правил this

```javascript
// 1. Глобальный контекст — this = globalThis
console.log(this === globalThis); // true

// 2. Вызов метода — this = объект
user.greet(); // this = user

// 3. Вызов функции — this = globalThis (или undefined в strict mode)
greet(); // this = globalThis

// 4. call/apply/bind — this = указанный объект
greet.call(user); // this = user

// 5. Конструктор — this = новый объект
const u = new User('Иван'); // this = u
```

### this в классах

```javascript
class Timer {
    seconds = 0;

    // ❌ Плохо — this потерян
    startBad() {
        setInterval(function() {
            this.seconds++;
        }, 1000);
    }

    // ✅ Хорошо — стрелочная функция
    startGood() {
        setInterval(() => {
            this.seconds++;
        }, 1000);
    }

    // ✅ Хорошо — bind
    startBound() {
        setInterval(function() {
            this.seconds++;
        }.bind(this), 1000);
    }
}
```

## Резюме
this зависит от того, КАК вызвана функция. Метод объекта → this = объект. Обычная функция → this = globalThis (или undefined в strict mode). Стрелочные функции наследуют this из внешней области. call/apply/bind для явного задания this.
COURSE_DATA,
        ],
        [
            'title' => '8.3 Паттерны проектирования: Singleton, Observer, Factory, Strategy',
            'slug' => 'js-8-3-patterns',
            'type' => 'text',
            'sort_order' => 42,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Паттерны проектирования

### Singleton

```javascript
const Database = (() => {
    let instance;
    return {
        getInstance() {
            if (!instance) instance = { connected: true };
            return instance;
        }
    };
})();

const db1 = Database.getInstance();
const db2 = Database.getInstance();
db1 === db2; // true
```

### Observer (EventEmitter)

```javascript
class EventEmitter {
    #listeners = new Map();

    on(event, callback) {
        if (!this.#listeners.has(event)) {
            this.#listeners.set(event, []);
        }
        this.#listeners.get(event).push(callback);
    }

    off(event, callback) {
        const arr = this.#listeners.get(event);
        if (arr) {
            const idx = arr.indexOf(callback);
            if (idx !== -1) arr.splice(idx, 1);
        }
    }

    emit(event, ...args) {
        this.#listeners.get(event)?.forEach(cb => cb(...args));
    }
}

const emitter = new EventEmitter();
emitter.on('data', (msg) => console.log(msg));
emitter.emit('data', 'Hello!');
```

### Factory

```javascript
function createUser(type) {
    const users = {
        admin: () => ({ role: 'admin', permissions: ['all'] }),
        guest: () => ({ role: 'guest', permissions: ['read'] }),
        moderator: () => ({ role: 'moderator', permissions: ['read', 'write'] }),
    };
    return users[type]?.() ?? users.guest();
}

createUser('admin');     // { role: 'admin', permissions: ['all'] }
createUser('unknown');   // { role: 'guest', permissions: ['read'] }
```

### Strategy

```javascript
const strategies = {
    credit: (amount) => amount * 0.95,
    debit: (amount) => amount,
    crypto: (amount) => amount * 0.98,
};

function calculateFee(amount, method) {
    return strategies[method]?.(amount) ?? amount;
}

calculateFee(1000, 'credit'); // 950
calculateFee(1000, 'crypto'); // 980
```

### Мемоизация

```javascript
function memoize(fn) {
    const cache = new Map();
    return function(...args) {
        const key = JSON.stringify(args);
        if (cache.has(key)) return cache.get(key);
        const result = fn.apply(this, args);
        cache.set(key, result);
        return result;
    };
}

const expensiveCalc = memoize((n) => {
    console.log('Computing...');
    return n * n;
});

expensiveCalc(4); // Computing... 16
expensiveCalc(4); // 16 (из кэша)
```

## Резюме
Singleton — один экземпляр. Observer — подписка/уведомление. Factory — создание объектов по типу. Strategy — алгоритмы как объекты. Мемоизация — кэширование результатов.
COURSE_DATA,
        ],

        // MODULE 8 QUIZ
        [
            'title' => '📝 Тест: Продвинутые концепции',
            'slug' => 'quiz-js-8-prodvinutoe',
            'type' => 'quiz',
            'sort_order' => 43,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 8: Продвинутые концепции',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое Event Loop?', 'type' => 'single', 'options' => ['Цикл событий в DOM', 'Механизм обработки асинхронного кода', 'Функция для событий', 'Объект событий'], 'correct_answer' => 1, 'explanation' => 'Event loop обрабатывает очередь сообщений и микротаски.', 'xp' => 10],
                    ['question' => 'Порядок: sync, micro, macro — какой первый?', 'type' => 'single', 'options' => ['macro', 'micro', 'sync', 'async'], 'correct_answer' => 2, 'explanation' => 'Сначала синхронный код, потом микротаски, потом макротаски.', 'xp' => 15],
                    ['question' => 'Что такое Singleton?', 'type' => 'single', 'options' => ['Множественные экземпляры', 'Один экземпляр', 'Абстрактный класс', 'Интерфейс'], 'correct_answer' => 1, 'explanation' => 'Singleton гарантирует только один экземпляр класса.', 'xp' => 10],
                    ['question' => 'Что делает bind()?', 'type' => 'single', 'options' => ['Вызывает функцию', 'Привязывает контекст', 'Удаляет контекст', 'Создаёт объект'], 'correct_answer' => 1, 'explanation' => 'bind создаёт новую функцию с привязанным контекстом this.', 'xp' => 10],
                    ['question' => 'Что такое Observer паттерн?', 'type' => 'single', 'options' => ['Наблюдатель за ошибками', 'Подписка и уведомление', 'Паттерн проектирования БД', 'Обработка событий'], 'correct_answer' => 1, 'explanation' => 'Observer — подписка на события и уведомление при их возникновении.', 'xp' => 15],
                    ['question' => 'Что такое мемоизация?', 'type' => 'single', 'options' => ['Кэширование результатов', 'Удаление данных', 'Создание копий', 'Оптимизация циклов'], 'correct_answer' => 0, 'explanation' => 'Мемоизация — кэширование результатов функции для избежания повторных вычислений.', 'xp' => 10],
                    ['question' => 'Что такое call()?', 'type' => 'single', 'options' => ['Вызов функции с контекстом', 'Создание функции', 'Удаление функции', 'Копирование функции'], 'correct_answer' => 0, 'explanation' => 'call вызывает функцию с указанным контекстом this и аргументами.', 'xp' => 10],
                    ['question' => 'Что такое Strategy паттерн?', 'type' => 'single', 'options' => ['Стратегия поиска', 'Алгоритмы как объекты', 'Паттерн БД', 'Обработка ошибок'], 'correct_answer' => 1, 'explanation' => 'Strategy — семейство алгоритмов, инкапсулированных как объекты.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 9: ФУНКЦИОНАЛЬНОЕ ПРОГРАММИРОВАНИЕ =====================
        [
            'title' => '9.1 Чистые функции и иммутабельность',
            'slug' => 'js-9-1-fp-chistye',
            'type' => 'text',
            'sort_order' => 44,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Чистые функции и иммутабельность

### Чистые функции

```javascript
// ✅ Чистая функция — одинаковый вход → одинаковый выход, нет побочных эффектов
function add(a, b) {
    return a + b;
}

// ❌ Нечистая функция — зависит от внешнего состояния
let tax = 0.1;
function calculatePrice(price) {
    return price * (1 + tax); // зависит от внешней переменной
}

// ✅ Чистая версия
function calculatePrice(price, taxRate) {
    return price * (1 + taxRate);
}

// ❌ Побочный эффект
function addItem(item) {
    database.save(item); // побочный эффект!
    return item;
}

// ✅ Без побочных эффектов
function createItem(name) {
    return { name, createdAt: new Date() };
}
```

### Иммутабельность

```javascript
// ❌ Мутация
const user = { name: 'Иван', age: 25 };
user.age = 26; // мутация!

// ✅ Иммутабельность
const user = { name: 'Иван', age: 25 };
const updatedUser = { ...user, age: 26 }; // новый объект

// ❌ Мутация массива
const arr = [1, 2, 3];
arr.push(4); // мутация!

// ✅ Иммутабельность массива
const arr = [1, 2, 3];
const newArr = [...arr, 4]; // новый массив
```

### Практика: функциональный стиль

```javascript
// Императивный стиль (описываем КАК)
const users = [
    { name: 'Иван', active: true },
    { name: 'Пётр', active: false },
    { name: 'Мария', active: true },
];

const result = [];
for (const user of users) {
    if (user.active) {
        result.push(user.name);
    }
}

// Декларативный стиль (описываем ЧТО)
const result = users
    .filter(u => u.active)
    .map(u => u.name);
```

### Практика: обновление состояния

```javascript
// React-style обновление
function todoReducer(state, action) {
    switch (action.type) {
        case 'ADD':
            return [...state, { id: Date.now(), text: action.text, done: false }];
        case 'TOGGLE':
            return state.map(todo =>
                todo.id === action.id ? { ...todo, done: !todo.done } : todo
            );
        case 'DELETE':
            return state.filter(todo => todo.id !== action.id);
        default:
            return state;
    }
}
```

## Резюме
Чистые функции: одинаковый вход → одинаковый выход, нет побочных эффектов. Иммутабельность: не мутируйте данные, создавайте копии. Декларативный стиль: описывайте ЧТО, а не КАК.
COURSE_DATA,
        ],
        [
            'title' => '9.2 Композиция функций и pipe',
            'slug' => 'js-9-2-fp-kompoziciya',
            'type' => 'text',
            'sort_order' => 45,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Композиция функций и pipe

### Композиция функций

```javascript
// compose: f(g(x)) — выполняет справа налево
const compose = (...fns) => (x) => fns.reduceRight((acc, fn) => fn(acc), x);

const trim = s => s.trim();
const lowercase = s => s.toLowerCase();
const replaceSpaces = s => s.replace(/\s+/g, '_');

const slugify = compose(replaceSpaces, lowercase, trim);
console.log(slugify('  Hello World  ')); // 'hello_world'

// pipe: f(g(x)) — выполняет слева направо (читаемый)
const pipe = (...fns) => (x) => fns.reduce((acc, fn) => fn(acc), x);

const slugify2 = pipe(trim, lowercase, replaceSpaces);
console.log(slugify2('  Hello World  ')); // 'hello_world'
```

### Практика: обработка данных

```javascript
const processOrder = pipe(
    validateOrder,
    calculateDiscount,
    applyTax,
    formatCurrency
);

const result = processOrder(rawOrder);
```

### Комбинаторы

```javascript
// compose2 — две функции
const compose2 = (f, g) => (...args) => f(g(...args));

// pipe2 — две функции
const pipe2 = (f, g) => (...args) => g(f(...args));

// compose с несколькими аргументами
const compose = (...fns) => (...args) =>
    fns.reduceRight((acc, fn, i) => i === fns.length - 1 ? fn(...acc) : fn(acc), args);
```

### Практика: трансформация данных

```javascript
const users = [
    { name: '  Иван ', age: 25, active: true },
    { name: 'Пётр', age: 17, active: false },
    { name: '  Мария ', age: 30, active: true },
];

const processUsers = pipe(
    users => users.filter(u => u.active && u.age >= 18),
    users => users.map(u => ({ ...u, name: u.name.trim() })),
    users => users.map(u => ({ ...u, name: u.name.charAt(0).toUpperCase() + u.name.slice(1) }))
);

console.log(processUsers(users));
// [{ name: 'Иван', age: 25, active: true }, { name: 'Мария', age: 30, active: true }]
```

## Резюме
compose выполняет функции справа налево. pipe — слева направо (читаемый). Композиция позволяет собирать сложные трансформации из простых функций.
COURSE_DATA,
        ],
        [
            'title' => '9.3 Каррирование и частичное применение',
            'slug' => 'js-9-3-fp-karrirovanie',
            'type' => 'text',
            'sort_order' => 46,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Каррирование и частичное применение

### Каррирование

```javascript
// Каррирование — превращение f(a, b, c) в f(a)(b)(c)
function curry(fn) {
    return function curried(...args) {
        if (args.length >= fn.length) {
            return fn.apply(this, args);
        }
        return (...args2) => curried(...args, ...args2);
    };
}

// Использование
const add = curry((a, b) => a + b);
add(1)(2);     // 3
add(1, 2);     // 3

const multiply = curry((a, b, c) => a * b * c);
multiply(2)(3)(4);  // 24
multiply(2, 3)(4);  // 24
multiply(2)(3, 4);  // 24
```

### Практика: каррированные функции

```javascript
// Форматирование
const format = curry((template, value) => template.replace('{}', value));
const formatCurrency = format('{} ₽');
const formatPercent = format('{}%');

formatCurrency(100);   // '100 ₽'
formatPercent(85);     // '85%'

// Логирование
const log = curry((level, message) => console.log(`[${level}] ${message}`));
const logInfo = log('INFO');
const logError = log('ERROR');

logInfo('Сервер запущен');    // [INFO] Сервер запущен
logError('Ошибка подключения'); // [ERROR] Ошибка подключения
```

### Частичное применение

```javascript
// partial — фиксирует часть аргументов
function partial(fn, ...presetArgs) {
    return function(...laterArgs) {
        return fn(...presetArgs, ...laterArgs);
    };
}

const add10 = partial(add, 10);
add10(5); // 15

// Практика
const fetchUser = partial(fetch, '/api/users/');
fetchUser(1);   // fetch('/api/users/1')
fetchUser(42);  // fetch('/api/users/42')
```

### Практика: цепочки

```javascript
const users = [
    { name: 'Иван', age: 25, city: 'Москва' },
    { name: 'Пётр', age: 30, city: 'Питер' },
    { name: 'Мария', age: 22, city: 'Москва' },
];

// Каррированная фильтрация
const filterBy = curry((key, value, arr) =>
    arr.filter(item => item[key] === value)
);

const filterByCity = filterBy('city');
const moscowUsers = filterByCity('Москва')(users);
// [{ name: 'Иван', ... }, { name: 'Мария', ... }]
```

## Резюме
Каррирование превращает f(a,b,c) в f(a)(b)(c). Частичное применение фиксирует часть аргументов. Оба паттерна упрощают создание специализированных функций.
COURSE_DATA,
        ],

        // MODULE 9 QUIZ
        [
            'title' => '📝 Тест: Функциональное программирование',
            'slug' => 'quiz-js-9-fp',
            'type' => 'quiz',
            'sort_order' => 47,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 9: Функциональное программирование',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое чистая функция?', 'type' => 'single', 'options' => ['Быстрая функция', 'Без побочных эффектов, одинаковый вход → выход', 'Приватная функция', 'Асинхронная функция'], 'correct_answer' => 1, 'explanation' => 'Чистая функция: нет побочных эффектов, одинаковый вход всегда даёт одинаковый выход.', 'xp' => 10],
                    ['question' => 'Что такое иммутабельность?', 'type' => 'single', 'options' => ['Мутация данных', 'Неизменяемость данных', 'Быстрое чтение', 'Кэширование'], 'correct_answer' => 1, 'explanation' => 'Иммутабельность — данные не мутируются, создаются новые копии.', 'xp' => 10],
                    ['question' => 'Что делает pipe()?', 'type' => 'single', 'options' => ['Соединяет трубы', 'Композиция функций слева направо', 'Создаёт поток', 'Удаляет данные'], 'correct_answer' => 1, 'explanation' => 'pipe композирует функции, выполняя их слева направо.', 'xp' => 15],
                    ['question' => 'Что такое каррирование?', 'type' => 'single', 'options' => ['Удаление функции', 'Превращение f(a,b) в f(a)(b)', 'Создание объекта', 'Кэширование'], 'correct_answer' => 1, 'explanation' => 'Каррирование превращает функцию многих аргументов в цепочку вызовов.', 'xp' => 10],
                    ['question' => 'Что такое декларативный стиль?', 'type' => 'single', 'options' => ['Описываем КАК', 'Описываем ЧТО', 'Используем циклы', 'Мутируем данные'], 'correct_answer' => 1, 'explanation' => 'Декларативный стиль описывает результат, а не процесс.', 'xp' => 10],
                    ['question' => 'Что такое compose?', 'type' => 'single', 'options' => ['Создание копий', 'Композиция функций справа налево', 'Удаление функций', 'Создание объектов'], 'correct_answer' => 1, 'explanation' => 'compose выполняет функции справа налево: f(g(x)).', 'xp' => 15],
                    ['question' => 'Что такое побочный эффект?', 'type' => 'single', 'options' => ['Возврат значения', 'Взаимодействие с внешним миром', 'Вычисление', 'Кэширование'], 'correct_answer' => 1, 'explanation' => 'Побочный эффект — изменение состояния за пределами функции.', 'xp' => 10],
                    ['question' => 'Что такое partial application?', 'type' => 'single', 'options' => ['Частичное удаление', 'Фиксация части аргументов', 'Полная композиция', 'Создание замыкания'], 'correct_answer' => 1, 'explanation' => 'Partial application фиксирует часть аргументов функции.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 10: ТИПЫ ДАННЫХ И СТРУКТУРЫ =====================
        [
            'title' => '10.1 BigInt: работа с большими числами',
            'slug' => 'js-10-1-bigint',
            'type' => 'text',
            'sort_order' => 48,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## BigInt: работа с большими числами

### Проблема с number

```javascript
// Максимальное безопасное число
Number.MAX_SAFE_INTEGER; // 9007199254740991
Number.MIN_SAFE_INTEGER; // -9007199254740991

// За пределами — неточность!
9007199254740992 === 9007199254740993; // true (!)
```

### BigInt

```javascript
// Создание
const big = 9007199254740991n; // суффикс n
const big2 = BigInt(9007199254740991);

// Операции
const a = 123456789012345678901234567890n;
const b = 987654321098765432109876543210n;

a + b;  // сумма
a - b;  // разность
a * b;  // произведение
a / b;  // деление (целочисленное)
a % b;  // остаток

// Сравнение
a === b;   // false
a > b;     // false
a < b;     // true

// ❌ Нельзя смешивать с number!
// a + 1; // TypeError
a + 1n; // OK

// Преобразование
Number(a);    // BigInt → number (может потерять точность)
String(a);    // BigInt → string
```

### Практика

```javascript
// ID твитов Twitter (bigint)
const tweetId = 1234567890123456789n;
console.log(`Tweet: ${tweetId}`);

// Криптовалюта (точные вычисления)
const satoshis = 2100000000000000n; // 21 млн BTC в сатоши
const oneBtc = 100000000n;
const totalBtc = satoshis / oneBtc; // 21000000n
```

## Резюме
BigInt для чисел > Number.MAX_SAFE_INTEGER. Создание: 123n или BigInt(123). Нельзя смешивать с number. Целочисленное деление. Используйте для ID, криптовалюты, научных вычислений.
COURSE_DATA,
        ],
        [
            'title' => '10.2 Symbol: уникальные идентификаторы',
            'slug' => 'js-10-2-symbol',
            'type' => 'text',
            'sort_order' => 49,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Symbol: уникальные идентификаторы

### Основы

```javascript
const sym1 = Symbol('id');
const sym2 = Symbol('id');

sym1 === sym2; // false — каждый Symbol уникален!

// Использование как ключ объекта
const ID = Symbol('id');
const user = {
    [ID]: 123,
    name: 'Иван'
};

user[ID]; // 123
// Нет доступа через строку — полная приватность!
```

### Well-known Symbols

```javascript
// Symbol.iterator — делает объект iterable
class Range {
    constructor(start, end) {
        this.start = start;
        this.end = end;
    }

    [Symbol.iterator]() {
        let current = this.start;
        const end = this.end;
        return {
            next() {
                return current <= end
                    ? { value: current++, done: false }
                    : { done: true };
            }
        };
    }
}

const range = new Range(1, 5);
for (const n of range) {
    console.log(n); // 1 2 3 4 5
}

// Symbol.toPrimitive — кастомное преобразование
class Money {
    constructor(amount) {
        this.amount = amount;
    }

    [Symbol.toPrimitive](hint) {
        if (hint === 'number') return this.amount;
        if (hint === 'string') return `${this.amount} ₽`;
        return this.amount;
    }
}

const price = new Money(100);
+price;     // 100
`${price}`; // '100 ₽'
price + 0;  // 100
```

### Практика

```javascript
// Приватные ключи для объектов
const _private = Symbol('private');

class MyClass {
    constructor() {
        this[_private] = 'секрет';
    }

    getSecret() {
        return this[_private];
    }
}

// Регистрация классов
const REGISTERED = Symbol('registered');
class User {
    constructor(name) {
        this.name = name;
        this[REGISTERED] = true;
    }
}

function isRegistered(user) {
    return user[REGISTERED] === true;
}
```

## Резюме
Symbol создаёт уникальный идентификатор. Используется как ключ объекта для приватности. Well-known symbols: iterator, toPrimitive, toStringTag. Каждый Symbol уникален даже с одинаковым описанием.
COURSE_DATA,
        ],

        // MODULE 10 QUIZ
        [
            'title' => '📝 Тест: Типы данных и структуры',
            'slug' => 'quiz-js-10-tipy',
            'type' => 'quiz',
            'sort_order' => 50,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 10: Типы данных и структуры',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое BigInt?', 'type' => 'single', 'options' => ['Обычное число', 'Целое число произвольной точности', 'Строка', 'Объект'], 'correct_answer' => 1, 'explanation' => 'BigInt — тип для целых чисел произвольной точности.', 'xp' => 10],
                    ['question' => 'Как создать BigInt?', 'type' => 'single', 'options' => ['123', '123n', 'BigInt(123)', 'Оба варианта 2 и 3'], 'correct_answer' => 3, 'explanation' => 'BigInt создаётся суффиксом n или вызовом BigInt().', 'xp' => 10],
                    ['question' => 'Что такое Symbol?', 'type' => 'single', 'options' => ['Строка', 'Уникальный идентификатор', 'Число', 'Объект'], 'correct_answer' => 1, 'explanation' => 'Symbol создаёт уникальный идентификатор.', 'xp' => 10],
                    ['question' => 'Два Symbol("id") — равны?', 'type' => 'single', 'options' => ['Да', 'Нет', 'Зависит от контекста', 'Ошибка'], 'correct_answer' => 1, 'explanation' => 'Каждый Symbol уникален даже с одинаковым описанием.', 'xp' => 15],
                    ['question' => 'Что такое Set?', 'type' => 'single', 'options' => ['Массив', 'Множество уникальных значений', 'Объект', 'Функция'], 'correct_answer' => 1, 'explanation' => 'Set — коллекция уникальных значений.', 'xp' => 10],
                    ['question' => 'Как удалить дубликаты из массива?', 'type' => 'single', 'options' => ['filter', '[...new Set(arr)]', 'map', 'reduce'], 'correct_answer' => 1, 'explanation' => '[...new Set(arr)] удаляет дубликаты через Set.', 'xp' => 10],
                    ['question' => 'Какой Symbol делает объект iterable?', 'type' => 'single', 'options' => ['Symbol.iterator', 'Symbol.toPrimitive', 'Symbol.iterator', 'Symbol.key'], 'correct_answer' => 0, 'explanation' => 'Symbol.iterator определяет поведение for...of.', 'xp' => 15],
                    ['question' => 'Map vs Object — что лучше для ключей любых типов?', 'type' => 'single', 'options' => ['Object', 'Map', 'Оба одинаковы', 'Ни один'], 'correct_answer' => 1, 'explanation' => 'Map позволяет использовать ключи любого типа.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 11: ПАТТЕРНЫ И АРХИТЕКТУРА =====================
        [
            'title' => '11.1 Module Pattern и IIFE',
            'slug' => 'js-11-1-module-pattern',
            'type' => 'text',
            'sort_order' => 51,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Module Pattern и IIFE

### Module Pattern

```javascript
const Calculator = (() => {
    let result = 0; // приватная переменная

    return {
        add(n) { result += n; return this; },
        subtract(n) { result -= n; return this; },
        getResult() { return result; },
        reset() { result = 0; return this; },
    };
})();

Calculator.add(5).add(3).getResult(); // 8
Calculator.result; // undefined — приватная переменная
```

### IIFE (Immediately Invoked Function Expression)

```javascript
// Изолированная область видимости
const module = (() => {
    const private = 'я приватный';
    return {
        getPrivate: () => private,
    };
})();

module.getPrivate(); // 'я приватный'
// module.private; // undefined
```

### Revealing Module Pattern

```javascript
const Counter = (() => {
    let count = 0;

    function increment() { count++; }
    function decrement() { count--; }
    function getCount() { return count; }

    return {
        increment,
        decrement,
        getCount,
    };
})();

Counter.increment();
Counter.increment();
Counter.getCount(); // 2
```

### Практика: мини-фреймворк

```javascript
const $ = (() => {
    const elements = new Map();

    function $(selector) {
        if (!elements.has(selector)) {
            elements.set(selector, document.querySelector(selector));
        }
        return elements.get(selector);
    }

    $.on = (selector, event, handler) => {
        $(selector)?.addEventListener(event, handler);
    };

    $.text = (selector, text) => {
        const el = $(selector);
        if (el) el.textContent = text;
    };

    return $;
})();

$.on('#btn', 'click', () => $.text('#output', 'Привет!'));
```

## Резюме
Module Pattern — инкапсуляция через IIFE. Revealing Module — возвращаем только то, что нужно. В ES6 модулях используйте import/export вместо IIFE.
COURSE_DATA,
        ],
        [
            'title' => '11.2 Хранилища: localStorage, sessionStorage, IndexedDB',
            'slug' => 'js-11-2-hranilishcha',
            'type' => 'text',
            'sort_order' => 52,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Хранилища: localStorage, sessionStorage, IndexedDB

### localStorage

```javascript
// Запись
localStorage.setItem('name', 'Иван');
localStorage.setItem('user', JSON.stringify({ name: 'Иван', age: 25 }));

// Чтение
localStorage.getItem('name'); // 'Иван'
JSON.parse(localStorage.getItem('user')); // { name: 'Иван', age: 25 }

// Удаление
localStorage.removeItem('name');
localStorage.clear(); // удалить всё

// Длина
localStorage.length;

// Ключи
Object.keys(localStorage);
```

### sessionStorage

```javascript
// Аналог localStorage, но данные удаляются при закрытии вкладки
sessionStorage.setItem('token', 'abc123');
sessionStorage.getItem('token');
```

### Сравнение

| Особенность | localStorage | sessionStorage | IndexedDB |
|------------|-------------|----------------|-----------|
| Объём | 5-10 МБ | 5-10 МБ | Гигабайты |
| Срок жизни | Навсегда | До закрытия вкладки | Навсегда |
| Синхронность | Да | Да | Нет (async) |
| Простота | Просто | Просто | Сложнее |

### IndexedDB

```javascript
const request = indexedDB.open('MyDB', 1);

request.onupgradeneeded = (e) => {
    const db = e.target.result;
    const store = db.createObjectStore('users', { keyPath: 'id' });
    store.createIndex('name', 'name', { unique: false });
};

request.onsuccess = (e) => {
    const db = e.target.result;

    // Запись
    const tx = db.transaction('users', 'readwrite');
    tx.objectStore('users').add({ id: 1, name: 'Иван' });

    // Чтение
    const tx2 = db.transaction('users', 'readonly');
    const req = tx2.objectStore('users').get(1);
    req.onsuccess = () => console.log(req.result);
};
```

### Практика: настройки пользователя

```javascript
const Settings = (() => {
    const KEY = 'user_settings';
    const defaults = { theme: 'light', language: 'ru', fontSize: 16 };

    function get() {
        const saved = localStorage.getItem(KEY);
        return saved ? { ...defaults, ...JSON.parse(saved) } : defaults;
    }

    function set(settings) {
        localStorage.setItem(KEY, JSON.stringify(settings));
    }

    function update(patch) {
        set({ ...get(), ...patch });
    }

    return { get, set, update };
})();

Settings.update({ theme: 'dark' });
console.log(Settings.get()); // { theme: 'dark', language: 'ru', fontSize: 16 }
```

## Резюме
localStorage —持久化 хранение (5-10 МБ). sessionStorage — до закрытия вкладки. IndexedDB — большие объёмы, async API. Используйте localStorage для простых настроек, IndexedDB для больших данных.
COURSE_DATA,
        ],

        // FINAL QUIZ
        [
            'title' => '📝 Финальный тест: JavaScript — Полный курс',
            'slug' => 'quiz-js-final',
            'type' => 'quiz',
            'sort_order' => 53,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Финальный тест: JavaScript — Полный курс',
                'passing_score' => 80,
                'questions' => [
                    ['question' => 'Что такое замыкание (closure)?', 'type' => 'single', 'options' => ['Функция внутри функции', 'Доступ к внешней области видимости', 'Глобальная переменная', 'Объект'], 'correct_answer' => 1, 'explanation' => 'Замыкание — функция с доступом к переменным внешней области.', 'xp' => 10],
                    ['question' => 'Что делает await?', 'type' => 'single', 'options' => ['Ускоряет код', 'Ждёт завершения Promise', 'Останавливает выполнение', 'Создаёт Promise'], 'correct_answer' => 1, 'explanation' => 'await приостанавливает async-функцию до завершения Promise.', 'xp' => 10],
                    ['question' => 'Как получить элемент по ID?', 'type' => 'single', 'options' => ['querySelector("#id")', 'getElementById("id")', 'Оба варианта', 'Никак'], 'correct_answer' => 2, 'explanation' => 'Оба метода работают, но getElementById быстрее.', 'xp' => 10],
                    ['question' => 'Что такое Promise?', 'type' => 'single', 'options' => ['Обещание вернуть данные', 'Объект для асинхронных операций', 'Функция обратного вызова', 'Переменная'], 'correct_answer' => 1, 'explanation' => 'Promise — объект результата асинхронной операции.', 'xp' => 10],
                    ['question' => 'Как работает event delegation?', 'type' => 'single', 'options' => ['Обработка на целевом элементе', 'Обработка на родителе', 'Удаление событий', 'Создание событий'], 'correct_answer' => 1, 'explanation' => 'Event delegation — обработка на родителе через event.target.', 'xp' => 15],
                    ['question' => 'Что такое приватное свойство?', 'type' => 'single', 'options' => ['private name', '#name', 'this._name', 'const name'], 'correct_answer' => 1, 'explanation' => '# — синтаксис приватных свойств (ES2022).', 'xp' => 15],
                    ['question' => 'Что делает Promise.all()?', 'type' => 'single', 'options' => ['Последовательно', 'Параллельно', 'Отменяет все', 'Создаёт один'], 'correct_answer' => 1, 'explanation' => 'Promise.all выполняет все Promises параллельно.', 'xp' => 15],
                    ['question' => 'Что такое event loop?', 'type' => 'single', 'options' => ['Цикл событий в DOM', 'Механизм обработки асинхронного кода', 'Функция для событий', 'Объект событий'], 'correct_answer' => 1, 'explanation' => 'Event loop обрабатывает очередь сообщений и микротаски.', 'xp' => 20],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
    ],
];
