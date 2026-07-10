<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 3,
        'title' => 'Node.js Masterclass: от основ до Express и REST API',
        'slug' => 'nodejs-masterclass-express',
        'description' => 'Полный курс по Node.js. Основы JS, модули, асинхронность, Express, REST API, работа с файлами и базами данных. 20 уроков с практикой.',
        'full_description' => <<<'COURSE_DATA'
## О курсе

Этот курс — ваш путь от нуля до уверенного Node.js-разработчика. Мы разберём все основы серверного JavaScript и построим реальные API.

### Что вы изучите

- Основы JavaScript (переменные, функции, объекты)
- Модули CommonJS и ES Modules
- Асинхронность:回调, Promises, async/await
- Файловая система (fs, path)
- HTTP-сервер с нуля
- Express.js: маршруты, middleware, роутинг
- REST API: CRUD-операции
- Работа с JSON
- Валидация и обработка ошибок
- Запуск и деплой приложений

### Для кого этот курс

- Начинающие программисты
- Frontend-разработчики, которые хотят освоить backend
- Те, кто хочет создавать REST API

### Технологический стек

| Технология | Описание |
|------------|----------|
| Node.js 20+ | Среда выполнения |
| JavaScript ES2024 | Язык программирования |
| Express.js | Веб-фреймворк |
| REST API | Архитектура API |
| npm | Менеджер пакетов |
COURSE_DATA,
        'level' => 'beginner',
        'language' => 'ru',
        'price' => 54.99,
        'subscription_required' => false,
        'duration' => 6000,
        'lessons_count' => 20,
        'rating' => 4.7,
        'students_count' => 1847,
        'reviews_count' => 213,
        'featured' => true,
        'featured_image' => '/curses/nodejs.png',
        'status' => 'published',
        'published_at' => 'now',
        'requirements' => json_encode([
            'Базовое знание HTML/CSS',
            'Текстовый редактор (VS Code)',
            'Установленный Node.js 18+',
        ], JSON_UNESCAPED_UNICODE),
        'what_you_will_learn' => json_encode([
            'Основы JavaScript для бэкенда',
            'Работа с модулями (CommonJS, ES Modules)',
            'Асинхронное программирование',
            'Создание HTTP-серверов',
            'Express.js: маршруты, middleware',
            'Проектирование REST API',
            'Работа с файловой системой',
            'Валидация данных',
            'Обработка ошибок',
            'Деплой Node.js-приложений',
        ], JSON_UNESCAPED_UNICODE),
        'target_audience' => json_encode([
            'Начинающие программисты',
            'Frontend-разработчики',
            'Те, кто хочет изучить backend',
        ], JSON_UNESCAPED_UNICODE),
        'technologies' => ['nodejs', 'javascript'],
    ],

    'lessons' => [
        // ===================== MODULE 1: ОСНОВЫ =====================
        [
            'title' => '1.1 Введение в Node.js',
            'slug' => 'nodejs-1-1-vvedenie',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'LESSON'
## Введение в Node.js

### Что такое Node.js

Node.js — среда выполнения JavaScript на сервере. Создана Райаном Далем в 2009 году на основе движка V8 (Google Chrome).

### Почему Node.js

- **Один язык** — JavaScript и на фронте, и на бэке
- **Неблокирующий I/O** — обрабатывает тысячи соединений одновременно
- **npm** — крупнейший реестр пакетов (2M+)
- **Быстрый старт** — минимальная настройка

### Установка

```bash
# Проверка
node -v
npm -v

# Создание проекта
mkdir my-app && cd my-app
npm init -y
```

### Первый скрипт

```javascript
// hello.js
console.log("Hello, Node.js!");
```

```bash
node hello.js
```

### REPL (интерактивный режим)

```bash
node
> 2 + 2
4
> .exit
```

### Глобальные объекты

```javascript
console.log(__filename);   // путь к файлу
console.log(__dirname);    // путь к директории
console.log(process.version); // версия Node.js
```
### 🏠 Домашнее задание

1. **Установка** — установите Node.js 20+ и проверьте: node -v, npm -v
2. **Первый скрипт** — создайте hello.js с выводом "Hello, Node.js!"
3. **REPL** — в интерактивном режиме (node) выполните несколько операций
4. **Глобальные объекты** — выведите __filename, __dirname, process.version

📤 **Формат сдачи**: Скриншот работы Node.js в терминале.

LESSON,
        ],
        [
            'title' => '1.2 Переменные и типы данных',
            'slug' => 'nodejs-1-2-peremennye',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'LESSON'
## Переменные и типы данных

### Объявление переменных

```javascript
// var — устаревший способ
var old = "старый";

// let — изменяемая переменная
let name = "Node.js";
name = "Express"; // можно менять

// const — константа
const PI = 3.14;
// PI = 3; // Ошибка!
```

### Типы данных

```javascript
// Примитивы
let str = "Hello";        // string
let num = 42;             // number
let big = 9007199254740991n; // bigint
let flag = true;          // boolean
let empty = null;         // null
let undef;                // undefined
let id = Symbol("id");   // symbol

// Ссылочные
let obj = { key: "value" }; // object
let arr = [1, 2, 3];        // array
let fn = () => {};          // function
```

### Оператор typeof

```javascript
console.log(typeof "hello");  // "string"
console.log(typeof 42);       // "number"
console.log(typeof true);     // "boolean"
console.log(typeof null);     // "object" (баг JS)
console.log(typeof undefined);// "undefined"
console.log(typeof []);       // "object"
console.log(typeof {});       // "object"
```

### Шаблонные строки

```javascript
const name = "Node.js";
const version = 20;

console.log(`${name} версии ${version}`);
console.log(`2 + 2 = ${2 + 2}`);
```

### Деструктуризация

```javascript
const user = { name: "Alice", age: 25, city: "Baku" };
const { name, age } = user;
console.log(name); // Alice

const [a, b, ...rest] = [1, 2, 3, 4, 5];
console.log(a, b, rest); // 1 2 [3, 4, 5]
```
### 🏠 Домашнее задание

1. **let/const** — создайте примеры использования let и const, объясните разницу
2. **Типы данных** — объявите переменные каждого типа и выведите typeof
3. **Шаблонные строки** — используйте `${}` для форматирования строк
4. **Деструктуризация** — деструктурируйте объект и массив

📤 **Формат сдачи**: Файл `types.js` с кодом.

LESSON,
        ],
        [
            'title' => '1.3 Операторы и условия',
            'slug' => 'nodejs-1-3-operatory',
            'type' => 'text',
            'sort_order' => 2,
            'content' => <<<'LESSON'
## Операторы и условия

### Арифметические

```javascript
const a = 10, b = 3;
console.log(a + b);  // 13
console.log(a - b);  // 7
console.log(a * b);  // 30
console.log(a / b);  // 3.333...
console.log(a % b);  // 1
console.log(a ** b); // 1000 (возведение в степень)
```

### Сравнения

```javascript
console.log(5 == "5");   // true  (приведение типа)
console.log(5 === "5");  // false (строгое сравнение)
console.log(5 !== "5");  // true
```

> Всегда используйте `===` и `!==`.

### Условия

```javascript
const age = 20;

if (age < 18) {
    console.log("Несовершеннолетний");
} else if (age < 65) {
    console.log("Взрослый");
} else {
    console.log("Пенсионер");
}

// Тернарный оператор
const status = age >= 18 ? "adult" : "minor";

// switch
switch (day) {
    case "Monday": console.log("Пн"); break;
    case "Tuesday": console.log("Вт"); break;
    default: console.log("Другой");
}

// Тернарный с логикой
const result = age >= 18
    ? "допущен"
    : "не допущен";
```

### Optional chaining (?.)

```javascript
const user = { address: { city: "Baku" } };
console.log(user?.address?.city);    // Baku
console.log(user?.phone?.number);    // undefined (без ошибки)
```

### Nullish coalescing (??)

```javascript
const value = null ?? "default";  // "default"
const value2 = 0 ?? "default";    // 0
const value3 = "" ?? "default";   // ""
```
### 🏠 Домашнее задание

1. **Сравнение** — продемонстрируйте разницу между == и ===
2. **Условия** — напишите программу с if/else и тернарным оператором
3. **Optional chaining** — используйте ?. для безопасного доступа к вложенным свойствам
4. **Nullish coalescing** — используйте ?? для значений по умолчанию

📤 **Формат сдачи**: Файл `operators.js` с кодом.

LESSON,
        ],

        // ===================== MODULE 2: ФУНКЦИИ =====================
        [
            'title' => '2.1 Функции',
            'slug' => 'nodejs-2-1-funkcii',
            'type' => 'text',
            'sort_order' => 3,
            'content' => <<<'LESSON'
## Функции

### Объявление функций

```javascript
// Function Declaration
function greet(name) {
    return `Hello, ${name}!`;
}

// Function Expression
const greet2 = function(name) {
    return `Hello, ${name}!`;
};

// Arrow Function
const greet3 = (name) => `Hello, ${name}!`;
const greet4 = name => `Hello, ${name}!`;
```

### Параметры по умолчанию

```javascript
function createUser(name, role = "user", active = true) {
    return { name, role, active };
}

createUser("Alice");           // { name: "Alice", role: "user", active: true }
createUser("Bob", "admin");    // { name: "Bob", role: "admin", active: true }
```

### Rest параметры

```javascript
function sum(...numbers) {
    return numbers.reduce((acc, n) => acc + n, 0);
}

console.log(sum(1, 2, 3));    // 6
console.log(sum(10, 20, 30)); // 60
```

### Callback-функции

```javascript
function fetchData(callback) {
    const data = { id: 1, name: "Node.js" };
    callback(null, data);
}

fetchData((err, data) => {
    if (err) console.error(err);
    else console.log(data);
});
```

### Higher-Order Functions

```javascript
function repeat(n, action) {
    for (let i = 0; i < n; i++) {
        action(i);
    }
}

repeat(3, (i) => console.log(`Итерация ${i}`));
```
### 🏠 Домашнее задание

1. **Три способа** — создайте функцию тремя способами: function declaration, expression, arrow
2. **Параметры по умолчанию** — создайте функцию с параметрами по умолчанию
3. **Callback** — напишите функцию fetchData с callback-стилем
4. **Rest параметры** — создайте функцию sum, суммирующую любое количество чисел

📤 **Формат сдачи**: Файл `functions.js` с кодом.

LESSON,
        ],
        [
            'title' => '2.2 Замыкания и контекст',
            'slug' => 'nodejs-2-2-zamykaniya',
            'type' => 'text',
            'sort_order' => 4,
            'content' => <<<'LESSON'
## Замыкания и контекст

### Замыкания (Closures)

Функция "запоминает" переменные из внешней области видимости:

```javascript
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
```

### this в JavaScript

```javascript
const user = {
    name: "Alice",
    greet() {
        console.log(`Hello, ${this.name}`);
    },
};

user.greet(); // Hello, Alice
```

### Проблема this

```javascript
const user = {
    name: "Alice",
    greet() {
        console.log(`Hello, ${this.name}`);
    },
};

const greet = user.greet;
greet(); // Hello, undefined (this потерялся!)
```

### Решение: стрелочные функции

```javascript
const user = {
    name: "Alice",
    greet: () => {
        console.log(`Hello, ${this.name}`); // undefined!
    },
};

// Решение — обычные функции
const user2 = {
    name: "Alice",
    greet() {
        console.log(`Hello, ${this.name}`);
    },
};
```

### bind, call, apply

```javascript
function greet(greeting) {
    console.log(`${greeting}, ${this.name}`);
}

const user = { name: "Alice" };

greet.call(user, "Hello");     // Hello, Alice
greet.apply(user, ["Hi"]);     // Hi, Alice
const bound = greet.bind(user);
bound("Hey");                  // Hey, Alice
```
### 🏠 Домашнее задание

1. **Замыкание** — создайте createCounter с методами increment, decrement, getCount
2. **this** — продемонстрируйте потерю контекста this и исправьте через стрелочную функцию
3. **bind/call/apply** — используйте bind для привязки контекста
4. **Мемоизация** — создайте функцию с замыканием для кэширования результатов

📤 **Формат сдачи**: Файл `closures.js` с кодом.

LESSON,
        ],

        // ===================== MODULE 3: ОБЪЕКТЫ И МАССИВЫ =====================
        [
            'title' => '3.1 Объекты',
            'slug' => 'nodejs-3-1-obekty',
            'type' => 'text',
            'sort_order' => 5,
            'content' => <<<'LESSON'
## Объекты

### Создание объектов

```javascript
const user = {
    name: "Alice",
    age: 25,
    greet() {
        return `Hello, ${this.name}`;
    },
};

// Доступ
console.log(user.name);      // Alice
console.log(user["age"]);    // 25

// Добавление
user.email = "alice@mail.com";
user["phone"] = "+123456789";

// Удаление
delete user.phone;
```

### Object.keys, values, entries

```javascript
const user = { name: "Alice", age: 25, city: "Baku" };

Object.keys(user);    // ["name", "age", "city"]
Object.values(user);  // ["Alice", 25, "Baku"]
Object.entries(user); // [["name","Alice"], ["age",25], ["city","Baku"]]
```

### Spread для объектов

```javascript
const defaults = { theme: "dark", lang: "ru" };
const custom = { lang: "en", debug: true };

const config = { ...defaults, ...custom };
// { theme: "dark", lang: "en", debug: true }
```

### Копирование объектов

```javascript
// Поверхностное копирование
const copy = { ...original };

// Глубокое копирование
const deep = structuredClone(original);
```

### Классы (ES6)

```javascript
class User {
    constructor(name, email) {
        this.name = name;
        this.email = email;
    }

    greet() {
        return `Hello, ${this.name}`;
    }

    static create(name, email) {
        return new User(name, email);
    }
}

const user = new User("Alice", "alice@mail.com");
const user2 = User.create("Bob", "bob@mail.com");
```

### Наследование

```javascript
class Animal {
    constructor(name) { this.name = name; }
    speak() { return `${this.name} издаёт звук`; }
}

class Dog extends Animal {
    speak() { return `${this.name} лает`; }
}

const dog = new Dog("Шарик");
console.log(dog.speak()); // Шарик лает
```
### 🏠 Домашнее задание

1. **Объект** — создайте объект пользователя с методами и вложенными свойствами
2. **keys/values/entries** — используйте статические методы Object
3. **Spread** — объедините два объекта через spread оператор
4. **Классы** — создайте класс User с конструктором и методами

📤 **Формат сдачи**: Файл `objects.js` с кодом.

LESSON,
        ],
        [
            'title' => '3.2 Массивы и методы',
            'slug' => 'nodejs-3-2-massivy',
            'type' => 'text',
            'sort_order' => 6,
            'content' => <<<'LESSON'
## Массивы и методы

### Основные методы

```javascript
const arr = [1, 2, 3, 4, 5];

arr.push(6);       // добавить в конец
arr.pop();         // удалить с конца
arr.unshift(0);    // добавить в начало
arr.shift();       // удалить с начала
arr.includes(3);   // true — содержит элемент
arr.indexOf(4);    // 3 — индекс элемента
arr.slice(1, 3);   // [2, 3] — копия части
arr.splice(1, 2);  // удалить 2 элемента с индекса 1
arr.reverse();     // развернуть
arr.sort();        // отсортировать (как строки!)
```

### Функциональные методы

```javascript
const nums = [1, 2, 3, 4, 5];

// map — преобразование
const doubled = nums.map(n => n * 2); // [2, 4, 6, 8, 10]

// filter — фильтрация
const evens = nums.filter(n => n % 2 === 0); // [2, 4]

// reduce — агрегация
const sum = nums.reduce((acc, n) => acc + n, 0); // 15

// find — поиск
const found = nums.find(n => n > 3); // 4

// some / every
nums.some(n => n > 3);   // true
nums.every(n => n > 0);  // true

// flat
const nested = [[1, 2], [3, 4], [5]];
nested.flat(); // [1, 2, 3, 4, 5]

// sort чисел
[10, 1, 5].sort((a, b) => a - b); // [1, 5, 10]
```

### Цепочки методов

```javascript
const result = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10]
    .filter(n => n % 2 === 0)
    .map(n => n ** 2)
    .reduce((sum, n) => sum + n, 0);
// 4 + 16 + 36 + 64 + 100 = 220
```
### 🏠 Домашнее задание

1. **Методы массива** — используйте push, pop, shift, unshift, splice
2. **map/filter/reduce** — из массива чисел оставьте чётные, удвойте и найдите сумму
3. **sort** — отсортируйте массив объектов по числовому полю
4. **Цепочка** — объедините filter → map → reduce в одной цепочке

📤 **Формат сдачи**: Файл `arrays.js` с кодом.

LESSON,
        ],

        // ===================== MODULE 4: АСИНХРОННОСТЬ =====================
        [
            'title' => '4.1 Асинхронность в Node.js',
            'slug' => 'nodejs-4-1-asinhronnost',
            'type' => 'text',
            'sort_order' => 7,
            'content' => <<<'LESSON'
## Асинхронность в Node.js

### Зачем нужна асинхронность

Node.js — однопоточный, но неблокирующий. Асинхронность позволяет обрабатывать несколько операций без блокировки.

### Callbacks

```javascript
const fs = require("fs");

fs.readFile("file.txt", "utf8", (err, data) => {
    if (err) {
        console.error("Ошибка:", err);
        return;
    }
    console.log(data);
});

console.log("Это выполнится первый");
```

### Promises

```javascript
const fs = require("fs").promises;

async function readFile() {
    try {
        const data = await fs.readFile("file.txt", "utf8");
        console.log(data);
    } catch (err) {
        console.error("Ошибка:", err);
    }
}
```

### async/await

```javascript
const fetch = require("node-fetch");

async function getUsers() {
    const response = await fetch("https://api.example.com/users");
    const users = await response.json();
    return users;
}

getUsers().then(users => console.log(users));
```

### Promise.all — параллельные запросы

```javascript
const [users, posts, comments] = await Promise.all([
    fetch("/api/users").then(r => r.json()),
    fetch("/api/posts").then(r => r.json()),
    fetch("/api/comments").then(r => r.json()),
]);
```

### Promise.race — первый результат

```javascript
const result = await Promise.race([
    fetch("/api/slow"),
    fetch("/api/fast"),
]);
```

### Event Loop

```
1. Timers (setTimeout, setInterval)
2. I/O callbacks
3. Idle, prepare
4. Poll
5. Check (setImmediate)
6. Close callbacks
```
### 🏠 Домашнее задание

1. **Callback** — прочитайте файл через fs.readFile с callback-функцией
2. **Promise** — оберните чтение файла в Promise и обработайте через then/catch
3. **async/await** — перепишите на async/await с try/catch
4. **Promise.all** — выполните несколько параллельных запросов через Promise.all

📤 **Формат сдачи**: Файл `async.js` с тремя версиями.

LESSON,
        ],
        [
            'title' => '4.2 Модули',
            'slug' => 'nodejs-4-2-moduli',
            'type' => 'text',
            'sort_order' => 8,
            'content' => <<<'LESSON'
## Модули

### CommonJS (Node.js традиция)

```javascript
// math.js
const add = (a, b) => a + b;
const multiply = (a, b) => a * b;

module.exports = { add, multiply };

// app.js
const { add, multiply } = require("./math");
console.log(add(2, 3));      // 5
console.log(multiply(4, 5)); // 20
```

### ES Modules (современный способ)

```javascript
// math.js
export const add = (a, b) => a + b;
export const multiply = (a, b) => a * b;
export default class Calculator { ... }

// app.js
import Calculator, { add, multiply } from "./math.js";
```

### Встроенные модули

```javascript
const path = require("path");
const os = require("os");
const fs = require("fs");
const http = require("http");
const url = require("url");
const crypto = require("crypto");

console.log(path.join(__dirname, "data", "file.txt"));
console.log(os.platform());
console.log(os.cpus().length);
```

### Установка пакетов

```bash
npm install express
npm install --save-dev nodemon
npm install -g typescript

# package.json
{
    "dependencies": { "express": "^4.18.0" },
    "devDependencies": { "nodemon": "^3.0.0" }
}
```

### Скрипты

```json
{
    "scripts": {
        "start": "node app.js",
        "dev": "nodemon app.js",
        "test": "jest"
    }
}
```

```bash
npm start
npm run dev
npm test
```
### 🏠 Домашнее задание

1. **CommonJS** — создайте модуль math.js с функциями и подключите через require
2. **ES Modules** — перепишите модуль на ES Module синтаксис (export/import)
3. **Встроенные модули** — используйте path, os, fs для получения информации о системе
4. **npm** — установите пакет lodash и используйте его в проекте

📤 **Формат сдачи**: Файлы модулей + скриншот package.json.

LESSON,
        ],

        // ===================== MODULE 5: ФАЙЛОВАЯ СИСТЕМА =====================
        [
            'title' => '5.1 Работа с файлами',
            'slug' => 'nodejs-5-1-fajly',
            'type' => 'text',
            'sort_order' => 9,
            'content' => <<<'LESSON'
## Работа с файлами

### fs (синхронный)

```javascript
const fs = require("fs");

// Чтение
const data = fs.readFileSync("file.txt", "utf8");
console.log(data);

// Запись
fs.writeFileSync("output.txt", "Hello, World!");

// Дозапись
fs.appendFileSync("log.txt", "New line\n");

// Проверка существования
fs.existsSync("file.txt"); // true/false

// Информация о файле
const stats = fs.statSync("file.txt");
console.log(stats.size);       // размер в байтах
console.log(stats.isDirectory()); // false
```

### fs (асинхронный)

```javascript
const fs = require("fs").promises;

async function workWithFiles() {
    // Чтение
    const data = await fs.readFile("file.txt", "utf8");

    // Запись
    await fs.writeFile("output.txt", "Hello!");

    // Список файлов
    const files = await fs.readdir("./");
    console.log(files);

    // Создание директории
    await fs.mkdir("new-dir", { recursive: true });

    // Удаление
    await fs.unlink("temp.txt");

    // Переименование
    await fs.rename("old.txt", "new.txt");
}
```

### Модуль path

```javascript
const path = require("path");

path.join(__dirname, "data", "file.txt");
path.resolve("data", "file.txt");
path.extname("file.txt");     // ".txt"
path.basename("file.txt");    // "file.txt"
path.dirname("/a/b/c.txt");   // "/a/b"
```

### Работа с JSON

```javascript
const fs = require("fs").promises;

// Чтение JSON
const data = JSON.parse(
    await fs.readFile("data.json", "utf8")
);

// Запись JSON
await fs.writeFile("data.json", JSON.stringify(data, null, 2));
```
### 🏠 Домашнее задание

1. **Чтение** — прочитайте файл синхронно и асинхронно через fs
2. **Запись** — запишите данные в файл и дозапишите новые строки
3. **JSON** — прочитайте JSON-файл, измените данные и запишите обратно
4. **Обработка** — создайте функцию для подсчёта строк в файле

📤 **Формат сдачи**: Файл `file-system.js` с кодом.

LESSON,
        ],

        // ===================== MODULE 6: EXPRESS.JS =====================
        [
            'title' => '6.1 Основы Express.js',
            'slug' => 'nodejs-6-1-express',
            'type' => 'text',
            'sort_order' => 10,
            'content' => <<<'LESSON'
## Основы Express.js

### Установка

```bash
npm install express
```

### Минимальный сервер

```javascript
const express = require("express");
const app = express();
const PORT = 3000;

app.get("/", (req, res) => {
    res.send("Hello, Express!");
});

app.listen(PORT, () => {
    console.log(`Сервер запущен: http://localhost:${PORT}`);
});
```

### Маршруты (Routes)

```javascript
// GET — получить данные
app.get("/users", (req, res) => {
    res.json([{ id: 1, name: "Alice" }]);
});

// POST — создать данные
app.post("/users", (req, res) => {
    res.status(201).json({ message: "Создано" });
});

// PUT — обновить
app.put("/users/:id", (req, res) => {
    res.json({ id: req.params.id, message: "Обновлено" });
});

// DELETE — удалить
app.delete("/users/:id", (req, res) => {
    res.json({ message: "Удалено" });
});
```

### Параметры маршрута

```javascript
// :id — параметр
app.get("/users/:id", (req, res) => {
    console.log(req.params.id); // "42"
});

// Query параметры
app.get("/search", (req, res) => {
    console.log(req.query.q); // "nodejs"
});
```

### Middleware

```javascript
// Логирование
app.use((req, res, next) => {
    console.log(`${req.method} ${req.url}`);
    next();
});

// JSON парсер
app.use(express.json());

// Статические файлы
app.use(express.static("public"));
```
### 🏠 Домашнее задание

1. **Сервер** — создайте минимальный Express сервер на порту 3000
2. **Маршруты** — добавьте GET, POST, PUT, DELETE маршруты для /users
3. **Параметры** — реализуйте получение параметров маршрута (:id) и query-параметров
4. **Middleware** — добавьте middleware для логирования запросов

📤 **Формат сдачи**: Код сервера + скриншот теста через curl/Postman.

LESSON,
        ],
        [
            'title' => '6.2 REST API: CRUD',
            'slug' => 'nodejs-6-2-rest-api',
            'type' => 'text',
            'sort_order' => 11,
            'content' => <<<'LESSON'
## REST API: CRUD

### Полный пример

```javascript
const express = require("express");
const app = express();
app.use(express.json());

let users = [
    { id: 1, name: "Alice", email: "alice@mail.com" },
    { id: 2, name: "Bob", email: "bob@mail.com" },
];

// GET /users — все пользователи
app.get("/users", (req, res) => {
    res.json(users);
});

// GET /users/:id — один пользователь
app.get("/users/:id", (req, res) => {
    const user = users.find(u => u.id === +req.params.id);
    if (!user) return res.status(404).json({ error: "Не найден" });
    res.json(user);
});

// POST /users — создать
app.post("/users", (req, res) => {
    const { name, email } = req.body;
    if (!name || !email) {
        return res.status(400).json({ error: "name и email обязательны" });
    }
    const user = { id: users.length + 1, name, email };
    users.push(user);
    res.status(201).json(user);
});

// PUT /users/:id — обновить
app.put("/users/:id", (req, res) => {
    const user = users.find(u => u.id === +req.params.id);
    if (!user) return res.status(404).json({ error: "Не найден" });
    Object.assign(user, req.body);
    res.json(user);
});

// DELETE /users/:id — удалить
app.delete("/users/:id", (req, res) => {
    const index = users.findIndex(u => u.id === +req.params.id);
    if (index === -1) return res.status(404).json({ error: "Не найден" });
    users.splice(index, 1);
    res.status(204).send();
});

app.listen(3000);
```

### Статус-коды

| Код | Значение |
|-----|----------|
| 200 | OK |
| 201 | Created |
| 204 | No Content |
| 400 | Bad Request |
| 404 | Not Found |
| 500 | Internal Server Error |
### 🏠 Домашнее задание

1. **CRUD** — реализуйте полный CRUD для ресурса /users (в памяти)
2. **Валидация** — добавьте проверку обязательных полей при создании
3. **Статус-коды** — используйте правильные HTTP статусы (200, 201, 204, 400, 404)
4. **Поиск** — добавьте GET /users/search с query-параметрами

📤 **Формат сдачи**: Полный код REST API + тесты всех эндпоинтов.

LESSON,
        ],
        [
            'title' => '6.3 Middleware и роутер',
            'slug' => 'nodejs-6-3-middleware',
            'type' => 'text',
            'sort_order' => 12,
            'content' => <<<'LESSON'
## Middleware и роутер

### Что такое middleware

Middleware — функция, которая имеет доступ к `req`, `res` и `next()`.

```javascript
function logger(req, res, next) {
    console.log(`${new Date().toISOString()} ${req.method} ${req.url}`);
    next();
}

app.use(logger);
```

### Типы middleware

```javascript
// application-level
app.use(express.json());
app.use(express.static("public"));

// route-level
app.get("/", (req, res, next) => {
    console.log("Route middleware");
    next();
});

// error-handling (4 аргумента)
app.use((err, req, res, next) => {
    console.error(err.stack);
    res.status(500).json({ error: "Внутренняя ошибка" });
});
```

### Router

```javascript
// routes/users.js
const router = express.Router();

router.get("/", (req, res) => { /* ... */ });
router.get("/:id", (req, res) => { /* ... */ });
router.post("/", (req, res) => { /* ... */ });

module.exports = router;

// app.js
const usersRouter = require("./routes/users");
app.use("/api/users", usersRouter);
```

### Организация проекта

```
project/
├── routes/
│   ├── users.js
│   └── posts.js
├── middleware/
│   ├── auth.js
│   └── logger.js
├── controllers/
│   ├── userController.js
│   └── postController.js
├── app.js
└── package.json
```

### Валидация

```javascript
app.post("/users", (req, res) => {
    const { name, email } = req.body;

    const errors = [];
    if (!name || name.length < 2) errors.push("Имя минимум 2 символа");
    if (!email || !email.includes("@")) errors.push("Неверный email");

    if (errors.length) {
        return res.status(400).json({ errors });
    }

    // ...
});
```
### 🏠 Домашнее задание

1. **Logger** — создайте middleware для логирования всех запросов с временем выполнения
2. **Error handler** — создайте глобальный обработчик ошибок
3. **Router** — вынесите маршруты пользователей в отдельный роутер
4. **Структура** — организуйте проект: routes/, controllers/, middleware/

📤 **Формат сдачи**: Структура проекта с кодом всех модулей.

LESSON,
        ],

        // ===================== MODULE 7: ПРОДВИНУТЫЙ EXPRESS =====================
        [
            'title' => '7.1 Аутентификация (JWT)',
            'slug' => 'nodejs-7-1-auth',
            'type' => 'text',
            'sort_order' => 13,
            'content' => <<<'LESSON'
## Аутентификация (JWT)

### Что такое JWT

JSON Web Token — стандарт для передачи информации в виде JSON-объекта.

### Структура

```
header.payload.signature
```

### Реализация

```bash
npm install jsonwebtoken bcryptjs
```

```javascript
const jwt = require("jsonwebtoken");
const bcrypt = require("bcryptjs");

const SECRET = "my-secret-key";

// Регистрация
app.post("/register", async (req, res) => {
    const { email, password } = req.body;
    const hash = await bcrypt.hash(password, 10);

    // Сохранить в БД...
    const user = { id: 1, email, password: hash };

    const token = jwt.sign({ id: user.id, email }, SECRET, {
        expiresIn: "7d",
    });

    res.json({ user: { id: user.id, email }, token });
});

// Вход
app.post("/login", async (req, res) => {
    const { email, password } = req.body;
    const user = /* найти в БД */ { id: 1, email, password: "hash" };

    if (!user || !await bcrypt.compare(password, user.password)) {
        return res.status(401).json({ error: "Неверные данные" });
    }

    const token = jwt.sign({ id: user.id, email }, SECRET, {
        expiresIn: "7d",
    });

    res.json({ token });
});

// Middleware авторизации
function auth(req, res, next) {
    const header = req.headers.authorization;
    if (!header?.startsWith("Bearer ")) {
        return res.status(401).json({ error: "Нет токена" });
    }

    const token = header.split(" ")[1];
    try {
        req.user = jwt.verify(token, SECRET);
        next();
    } catch {
        res.status(401).json({ error: "Неверный токен" });
    }
}

// Защищённый маршрут
app.get("/profile", auth, (req, res) => {
    res.json({ user: req.user });
});
```
### 🏠 Домашнее задание

1. **Регистрация** — добавьте POST /register с хешированием пароля (bcrypt)
2. **Логин** — добавьте POST /login с возвратом JWT-токена
3. **Middleware** — создайте auth middleware для проверки токена
4. **Защита** — защитите маршрут /profile с помощью auth middleware

📤 **Формат сдачи**: Полный код аутентификации + тесты.

LESSON,
        ],
        [
            'title' => '7.2 Ошибки и логирование',
            'slug' => 'nodejs-7-2-oshibki',
            'type' => 'text',
            'sort_order' => 14,
            'content' => <<<'LESSON'
## Ошибки и логирование

### Обработка ошибок Express

```javascript
// 404 — не найдено
app.use((req, res) => {
    res.status(404).json({ error: "Маршрут не найден" });
});

// Глобальный обработчик ошибок
app.use((err, req, res, next) => {
    console.error(err.stack);
    res.status(err.status || 500).json({
        error: err.message || "Внутренняя ошибка сервера",
    });
});
```

### Создание ошибок

```javascript
class AppError extends Error {
    constructor(message, status) {
        super(message);
        this.status = status;
    }
}

// Использование
app.get("/users/:id", (req, res, next) => {
    const user = findUser(req.params.id);
    if (!user) {
        throw new AppError("Пользователь не найден", 404);
    }
    res.json(user);
});
```

### Логирование

```javascript
//morgan — HTTP логирование
const morgan = require("morgan");
app.use(morgan("dev"));

// Winston — структурированное логирование
const winston = require("winston");
const logger = winston.createLogger({
    level: "info",
    format: winston.format.json(),
    transports: [
        new winston.transports.File({ filename: "error.log", level: "error" }),
        new winston.transports.File({ filename: "combined.log" }),
    ],
});

logger.error("Что-то пошло не так");
logger.info("Запрос обработан");
```

### Try-catch в async

```javascript
// Без обёртки — ошибка не поймается
app.get("/data", async (req, res) => {
    const data = await fetchData(); // если ошибка — 500
    res.json(data);
});

// С обёрткой
const asyncHandler = (fn) => (req, res, next) => {
    Promise.resolve(fn(req, res, next)).catch(next);
};

app.get("/data", asyncHandler(async (req, res) => {
    const data = await fetchData();
    res.json(data);
}));
```
### 🏠 Домашнее задание

1. **AppError** — создайте класс AppError с полями message и status
2. **404** — добавьте обработчик для несуществующих маршрутов
3. **Глобальный обработчик** — создайте middleware для обработки всех ошибок
4. **Мorgan** — установите и настройте morgan для логирования HTTP-запросов

📤 **Формат сдачи**: Код обработки ошибок + скриншот логов.

LESSON,
        ],

        // ===================== MODULE 8: ПРАКТИКА =====================
        [
            'title' => '8.1 REST API: TODO-приложение',
            'slug' => 'nodejs-8-1-proekt',
            'type' => 'text',
            'sort_order' => 15,
            'content' => <<<'LESSON'
## REST API: TODO-приложение

### Полный пример

```javascript
const express = require("express");
const app = express();
app.use(express.json());

let todos = [];
let nextId = 1;

// GET /todos — все задачи
app.get("/todos", (req, res) => {
    const { completed } = req.query;
    let result = todos;
    if (completed !== undefined) {
        result = todos.filter(t => t.completed === (completed === "true"));
    }
    res.json(result);
});

// GET /todos/:id
app.get("/todos/:id", (req, res) => {
    const todo = todos.find(t => t.id === +req.params.id);
    if (!todo) return res.status(404).json({ error: "Не найдено" });
    res.json(todo);
});

// POST /todos
app.post("/todos", (req, res) => {
    const { title } = req.body;
    if (!title) return res.status(400).json({ error: "title обязателен" });
    const todo = { id: nextId++, title, completed: false, createdAt: new Date() };
    todos.push(todo);
    res.status(201).json(todo);
});

// PATCH /todos/:id
app.patch("/todos/:id", (req, res) => {
    const todo = todos.find(t => t.id === +req.params.id);
    if (!todo) return res.status(404).json({ error: "Не найдено" });
    Object.assign(todo, req.body);
    res.json(todo);
});

// DELETE /todos/:id
app.delete("/todos/:id", (req, res) => {
    const index = todos.findIndex(t => t.id === +req.params.id);
    if (index === -1) return res.status(404).json({ error: "Не найдено" });
    todos.splice(index, 1);
    res.status(204).send();
});

// Статистика
app.get("/stats", (req, res) => {
    res.json({
        total: todos.length,
        completed: todos.filter(t => t.completed).length,
        pending: todos.filter(t => !t.completed).length,
    });
});

app.listen(3000, () => console.log("TODO API: http://localhost:3000"));
```

### Тестирование (curl)

```bash
# Создать
curl -X POST http://localhost:3000/todos \
  -H "Content-Type: application/json" \
  -d '{"title":"Изучить Node.js"}'

# Получить все
curl http://localhost:3000/todos

# Обновить
curl -X PATCH http://localhost:3000/todos/1 \
  -H "Content-Type: application/json" \
  -d '{"completed":true}'

# Статистика
curl http://localhost:3000/stats
```
### 🏠 Домашнее задание

1. **Завершите TODO API** — допишите все CRUD операции, добавьте PATCH
2. **Фильтрация** — добавьте фильтр по статусу выполнения (?completed=true)
3. **Статистика** — добавьте GET /stats с количеством задач по статусам
4. **Тестирование** — протестируйте API через curl или Postman

📤 **Формат сдачи**: Рабочее API с примерами всех запросов.

LESSON,
        ],
        [
            'title' => '8.2 Структура проекта и деплой',
            'slug' => 'nodejs-8-2-struktura',
            'type' => 'text',
            'sort_order' => 16,
            'content' => <<<'LESSON'
## Структура проекта и деплой

### Структура проекта

```
project/
├── src/
│   ├── routes/
│   │   ├── auth.js
│   │   ├── users.js
│   │   └── todos.js
│   ├── controllers/
│   │   ├── authController.js
│   │   ├── userController.js
│   │   └── todoController.js
│   ├── middleware/
│   │   ├── auth.js
│   │   ├── errorHandler.js
│   │   └── validator.js
│   ├── models/
│   │   └── user.js
│   ├── utils/
│   │   └── helpers.js
│   └── app.js
├── .env
├── .gitignore
├── package.json
└── README.md
```

### .env

```env
PORT=3000
NODE_ENV=development
JWT_SECRET=your-secret-key
DATABASE_URL=sqlite://./data.db
```

### .gitignore

```
node_modules/
.env
*.log
```

### package.json

```json
{
    "name": "my-api",
    "version": "1.0.0",
    "main": "src/app.js",
    "scripts": {
        "start": "node src/app.js",
        "dev": "nodemon src/app.js"
    }
}
```

### Деплой

```bash
# Railway
npm install -g @railway/cli
railway login
railway init
railway up

# Render.com
# 1. Создайте repo на GitHub
# 2. Подключите к Render
# 3. Build: npm install
# 4. Start: node src/app.js
```

### PM2 (продакшн)

```bash
npm install -g pm2
pm2 start src/app.js --name my-api
pm2 save
pm2 startup
```
### 🏠 Домашнее задание

1. **Структура** — реорганизуйте проект по предложенной структуре (routes, controllers, middleware)
2. **.env** — создайте файл .env с переменными окружения
3. **package.json** — настройте скрипты start и dev
4. **Деплой** — задеплойте приложение на Render.com или Railway

📤 **Формат сдачи**: Ссылка на работающее API + структура проекта.

LESSON,
        ],

        // ===================== MODULE 9: ТЕСТЫ =====================
        [
            'title' => '9.1 Тестирование',
            'slug' => 'nodejs-9-1-testy',
            'type' => 'text',
            'sort_order' => 17,
            'content' => <<<'LESSON'
## Тестирование

### Jest

```bash
npm install --save-dev jest
```

```javascript
// math.js
const add = (a, b) => a + b;
const divide = (a, b) => {
    if (b === 0) throw new Error("Деление на ноль");
    return a / b;
};

module.exports = { add, divide };
```

```javascript
// math.test.js
const { add, divide } = require("./math");

describe("Math", () => {
    test("add", () => {
        expect(add(2, 3)).toBe(5);
        expect(add(-1, 1)).toBe(0);
    });

    test("divide", () => {
        expect(divide(10, 2)).toBe(5);
        expect(() => divide(10, 0)).toThrow("Деление на ноль");
    });
});
```

### Тестирование Express API (Supertest)

```bash
npm install --save-dev supertest
```

```javascript
const request = require("supertest");
const app = require("./app");

describe("GET /todos", () => {
    test("возвращает список задач", async () => {
        const res = await request(app).get("/todos");
        expect(res.status).toBe(200);
        expect(Array.isArray(res.body)).toBe(true);
    });
});

describe("POST /todos", () => {
    test("создаёт задачу", async () => {
        const res = await request(app)
            .post("/todos")
            .send({ title: "Тест" });
        expect(res.status).toBe(201);
        expect(res.body.title).toBe("Тест");
    });

    test("возвращает ошибку без title", async () => {
        const res = await request(app)
            .post("/todos")
            .send({});
        expect(res.status).toBe(400);
    });
});
```

### Запуск

```bash
npx jest
npx jest --coverage
npx jest --watch
```
### 🏠 Домашнее задание

1. **Jest** — установите Jest и напишите тесты для математических функций
2. **Supertest** — напишите тесты для Express API (GET, POST, DELETE)
3. **Покрытие** — запустите тесты с --coverage, проверьте покрытие
4. **Mock** — замокайте внешний сервис при тестировании

📤 **Формат сдачи**: Файлы тестов + скриншот отчёта о покрытии.

LESSON,
        ],

        // ===================== MODULE 10: ПРОДВИНУТОЕ =====================
        [
            'title' => '10.1 Воркеры и производительность',
            'slug' => 'nodejs-10-1-vorkery',
            'type' => 'text',
            'sort_order' => 18,
            'content' => <<<'LESSON'
## Воркеры и производительность

### Worker Threads

```javascript
const { Worker } = require("worker_threads");

const worker = new Worker("./heavy-task.js");

worker.on("message", (result) => {
    console.log("Результат:", result);
});

worker.postMessage({ data: [1, 2, 3, 4, 5] });
```

```javascript
// heavy-task.js
const { parentPort } = require("worker_threads");

parentPort.on("message", ({ data }) => {
    const result = data.reduce((a, b) => a + b, 0);
    parentPort.postMessage(result);
});
```

### Кэширование

```javascript
const NodeCache = require("node-cache");
const cache = new NodeCache({ stdTTL: 60 }); // 60 секунд

function getData(key) {
    let value = cache.get(key);
    if (value) return value;

    value = expensiveOperation();
    cache.set(key, value);
    return value;
}
```

### Rate Limiting

```javascript
const rateLimit = require("express-rate-limit");

const limiter = rateLimit({
    windowMs: 15 * 60 * 1000, // 15 минут
    max: 100, // максимум 100 запросов
});

app.use(limiter);
```

### Compression

```javascript
const compression = require("compression");
app.use(compression());
```

### Helmet (безопасность)

```javascript
const helmet = require("helmet");
app.use(helmet());
```
### 🏠 Домашнее задание

1. **Worker Threads** — создайте воркер для выполнения тяжёлой задачи
2. **Кэширование** — используйте node-cache для кэширования результатов запросов
3. **Rate Limiting** — добавьте express-rate-limit для ограничения запросов
4. **Helmet** — подключите helmet для безопасности заголовков

📤 **Формат сдачи**: Код с оптимизацией производительности.

LESSON,
        ],
        [
            'title' => '10.2 Итоговый проект: API блога',
            'slug' => 'nodejs-10-2-itog',
            'type' => 'text',
            'sort_order' => 19,
            'content' => <<<'LESSON'
## Итоговый проект: API блога

### Полная структура

```javascript
// app.js
const express = require("express");
const app = express();

app.use(express.json());
app.use(require("./middleware/logger"));

// Маршруты
app.use("/api/auth", require("./routes/auth"));
app.use("/api/posts", require("./routes/posts"));
app.use("/api/comments", require("./routes/comments"));

// Ошибки
app.use(require("./middleware/errorHandler"));

module.exports = app;
```

```javascript
// routes/posts.js
const router = require("express").Router();
let posts = [];
let nextId = 1;

router.get("/", (req, res) => {
    const { tag } = req.query;
    let result = posts;
    if (tag) result = posts.filter(p => p.tags?.includes(tag));
    res.json(result);
});

router.get("/:id", (req, res) => {
    const post = posts.find(p => p.id === +req.params.id);
    if (!post) return res.status(404).json({ error: "Не найдено" });
    res.json(post);
});

router.post("/", (req, res) => {
    const { title, content, tags } = req.body;
    if (!title || !content) {
        return res.status(400).json({ error: "title и content обязательны" });
    }
    const post = {
        id: nextId++,
        title,
        content,
        tags: tags || [],
        createdAt: new Date(),
    };
    posts.push(post);
    res.status(201).json(post);
});

router.put("/:id", (req, res) => {
    const post = posts.find(p => p.id === +req.params.id);
    if (!post) return res.status(404).json({ error: "Не найдено" });
    Object.assign(post, req.body, { updatedAt: new Date() });
    res.json(post);
});

router.delete("/:id", (req, res) => {
    const index = posts.findIndex(p => p.id === +req.params.id);
    if (index === -1) return res.status(404).json({ error: "Не найдено" });
    posts.splice(index, 1);
    res.status(204).send();
});

module.exports = router;
```

### Что здесь применено

- Express: маршруты, middleware, роутер
- REST API: CRUD-операции
- Валидация входных данных
- Обработка ошибок
- Логирование
### 🏠 Домашнее задание

1. **Завершите проект** — допишите API блога с полным CRUD
2. **Добавьте теги** — добавьте возможность фильтрации по тегам
3. **Middlewares** — добавьте логирование и обработку ошибок
4. **Тестирование** — напишите тесты для всех эндпоинтов

📤 **Формат сдачи**: Полный код API блога с тестами.

LESSON,
        ],

        // ===================== QUIZZES =====================
        [
            'title' => 'Тест: Основы Node.js',
            'slug' => 'nodejs-quiz-1',
            'type' => 'quiz',
            'sort_order' => 20,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест: Основы Node.js',
                'passing_score' => 70,
                'questions' => [
                    [
                        'question' => 'Что такое Node.js?',
                        'type' => 'single',
                        'options' => [
                            'Браузер',
                            'Среда выполнения JavaScript на сервере',
                            'База данных',
                            'Фреймворк',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'Node.js — среда выполнения JavaScript на основе V8.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Какой командой создаётся package.json?',
                        'type' => 'single',
                        'options' => ['node init', 'npm init', 'npm create', 'node new'],
                        'correct_answer' => [1],
                        'explanation' => 'npm init создаёт package.json с дефолтными настройками.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что делает require()?',
                        'type' => 'single',
                        'options' => [
                            'Устанавливает пакет',
                            'Импортирует модуль',
                            'Экспортирует данные',
                            'Запускает сервер',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'require() загружает модуль CommonJS.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Какой метод Express создаёт GET-маршрут?',
                        'type' => 'single',
                        'options' => ['app.route()', 'app.get()', 'app.post()', 'app.use()'],
                        'correct_answer' => [1],
                        'explanation' => 'app.get() определяет обработчик GET-запросов.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что такое middleware?',
                        'type' => 'single',
                        'options' => [
                            'База данных',
                            'Функция с доступом к req, res, next',
                            'Маршрут',
                            'Шаблон',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'Middleware — функция, обрабатывающая запрос до отправки ответа.',
                        'xp' => 5,
                    ],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        [
            'title' => 'Тест: Асинхронность и модули',
            'slug' => 'nodejs-quiz-2',
            'type' => 'quiz',
            'sort_order' => 21,
            'content' => json_encode([
                'quiz_title' => 'Тест: Асинхронность и модули',
                'passing_score' => 70,
                'questions' => [
                    [
                        'question' => 'Что такое callback?',
                        'type' => 'single',
                        'options' => [
                            'Функция, вызываемая после завершения операции',
                            'Тип переменной',
                            'Метод массива',
                            'Конструктор',
                        ],
                        'correct_answer' => [0],
                        'explanation' => 'Callback — функция, переданная как аргумент и вызываемая позже.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что делает async/await?',
                        'type' => 'single',
                        'options' => [
                            'Ускоряет код',
                            'Упрощает работу с промисами',
                            'Создаёт потоки',
                            'Кэширует данные',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'async/await делает асинхронный код похожим на синхронный.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Promise.all ожидает...',
                        'type' => 'single',
                        'options' => [
                            'Первый результат',
                            'Все промисы',
                            'Любой промис',
                            'Один промис',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'Promise.all ждёт завершения всех промисов.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Как экспортировать в ES Modules?',
                        'type' => 'single',
                        'options' => [
                            'module.exports',
                            'export / export default',
                            'require',
                            'import',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'ES Modules используют export и export default.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Какой HTTP-статус означает "Создано"?',
                        'type' => 'single',
                        'options' => ['200', '201', '204', '301'],
                        'correct_answer' => [1],
                        'explanation' => '201 Created — успешно создан новый ресурс.',
                        'xp' => 5,
                    ],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        [
            'title' => 'Тест: Express и REST API',
            'slug' => 'nodejs-quiz-3',
            'type' => 'quiz',
            'sort_order' => 22,
            'content' => json_encode([
                'quiz_title' => 'Тест: Express и REST API',
                'passing_score' => 70,
                'questions' => [
                    [
                        'question' => 'Как получить параметр маршрута /users/:id?',
                        'type' => 'single',
                        'options' => [
                            'req.body.id',
                            'req.params.id',
                            'req.query.id',
                            'req.id',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'req.params содержит параметры маршрута.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Какой метод Express парсит JSON?',
                        'type' => 'single',
                        'options' => [
                            'express.json()',
                            'express.parse()',
                            'app.json()',
                            'req.json()',
                        ],
                        'correct_answer' => [0],
                        'explanation' => 'express.json() — встроенный middleware для парсинга JSON.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что такое REST?',
                        'type' => 'single',
                        'options' => [
                            'Язык программирования',
                            'Архитектурный стиль API',
                            'База данных',
                            'Фреймворк',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'REST — архитектурный стиль для проектирования API.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Какой HTTP-метод для удаления?',
                        'type' => 'single',
                        'options' => ['GET', 'POST', 'PUT', 'DELETE'],
                        'correct_answer' => [3],
                        'explanation' => 'DELETE используется для удаления ресурсов.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'next() в middleware делает...',
                        'type' => 'single',
                        'options' => [
                            'Отправляет ответ',
                            'Передаёт управление следующему middleware',
                            'Останавливает сервер',
                            'Возвращает ошибку',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'next() передаёт управление следующей функции в цепочке.',
                        'xp' => 5,
                    ],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
    ],
];
