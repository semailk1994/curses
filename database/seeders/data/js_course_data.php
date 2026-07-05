<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 4,
        'title' => 'JavaScript: От нуля до PRO',
        'slug' => 'js-ot-nulya-do-pro',
        'description' => 'Полный курс JavaScript — от переменных до async/await, DOM, события, ООП и модулей. Более 40 уроков с детальными объяснениями и тестами.',
        'full_description' => <<<'COURSE_DATA'
## О курсе

JavaScript — язык программирования для веба. Он работает в браузере, на сервере (Node.js), в мобильных приложениях. Netflix, Instagram, VS Code — всё на JS.

Этот курс проведёт вас от основ до продвинутых концепций: асинхронность, ООП, модули, паттерны и Event Loop.

## Программа курса

### Модуль 1: Основы JavaScript
- Переменные (let, const, var)
- Типы данных и операторы
- Условия и циклы
- Шаблонные строки

### Модуль 2: Функции
- Три способа объявления
- Стрелочные функции
- Замыкания (closures)
- Рекурсия

### Модуль 3: Массивы и объекты
- Деструктуризация
- Spread/Rest операторы
- Методы массивов (map, filter, reduce)
- JSON и работа с объектами

### Модуль 4: DOM
- Выбор элементов
- Создание и манипуляции
- События и делегирование
- Формы и валидация

### Модуль 5: ООП в JavaScript
- Классы и наследование
- Приватные свойства (#)
- Прототипы и прототипное наследование
- Static методы

### Модуль 6: Асинхронность
- Callbacks и их проблемы
- Promises
- async/await
- Fetch API и HTTP-запросы

### Модуль 7: Модули и ES6+
- import/export
- Optional chaining (?.)
- Nullish coalescing (??)
- Map, Set, WeakMap

### Модуль 8: Продвинутое
- Event Loop и микротаски
- this и контекст вызова
- Паттерны проектирования
- Мемоизация и оптимизация
COURSE_DATA,
        'level' => 'beginner',
        'language' => 'ru',
        'price' => 0,
        'subscription_required' => false,
        'duration' => 12000,
        'lessons_count' => 40,
        'featured' => true,
        'featured_image' => 'https://images.unsplash.com/photo-1627398242454-45a1465c2479?w=800&h=450&fit=crop',
        'status' => 'published',
        'published_at' => 'now',
        'requirements' => json_encode([
            'Базовые знания HTML/CSS',
            'Текстовый редактор (VS Code)',
            'Современный браузер (Chrome DevTools)',
            'Желание учиться',
        ]),
        'what_you_will_learn' => json_encode([
            'Писать чистый JS-код на ES6+',
            'Работать с DOM: создавать, изменять, удалять элементы',
            'Обрабатывать события и использовать делегирование',
            'Использовать async/await и Promises',
            'Применять ООП: классы, наследование, инкапсуляция',
            'Работать с Fetch API для HTTP-запросов',
            'Понимать Event Loop и микротаски',
            'Использовать модули (import/export)',
        ]),
        'target_audience' => json_encode([
            'Начинающие разработчики',
            'HTML/CSS разработчики',
            'Те, кто планирует изучать React/Vue/Angular',
        ]),
        'technologies' => ['javascript'],
    ],

    'lessons' => [
        // ===================== MODULE 1: ОСНОВЫ JS =====================
        [
            'title' => '1.1 Переменные и типы данных',
            'slug' => 'js-1-1-peremennye',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Переменные и типы данных

### let, const, var

```javascript
// const — для значений, которые НЕ меняются (рекомендуется!)
const name = 'Иван';
const age = 25;
// name = 'Пётр'; // ОШИБКА!

// let — для значений, которые МЕНЯЮТСЯ
let score = 0;
score = 10; // OK

// var — УСТАРЕВШИЙ способ (избегайте!)
var oldWay = 'не используйте';
// Проблемы: function scope, hoisting, повторное объявление
```

**Правило:** начинайте с `const`, переключайтесь на `let` только если значение меняется.

### Типы данных

| Тип | Пример | Описание |
|-----|--------|----------|
| `string` | `"Hello"`, `'Hi'`, `` `Yo` `` | Строка |
| `number` | `42`, `3.14`, `-100`, `NaN` | Число (все числа — number!) |
| `boolean` | `true`, `false` | Логический |
| `null` | `null` | Намеренно пустое значение |
| `undefined` | `undefined` | Не определено |
| `symbol` | `Symbol('id')` | Уникальный идентификатор |
| `bigint` | `9007199254740991n` | Большое целое число |
| `object` | `{ key: value }` | Объект |
| `array` | `[1, 2, 3]` | Массив (ссылочный тип) |

### Проверка типов

```javascript
typeof "Hello"    // "string"
typeof 42         // "number"
typeof true       // "boolean"
typeof undefined  // "undefined"
typeof null       // "object"  // ИСТОРИЧЕСКИЙ БАГ JS!
typeof {}         // "object"
typeof []         // "object"  // массив тоже объект!

// Правильная проверка массива
Array.isArray([]);     // true
Array.isArray({});     // false

// Проверка null
value === null;        // только так!
value == null;         // true для null И undefined
```

### Шаблонные строки (template literals)

```javascript
const name = 'Иван';
const age = 25;

// Старый способ
const msg1 = 'Привет, ' + name + '!';

// Новый способ
const msg2 = `Привет, ${name}! Тебе ${age} лет.`;

// Многострочные строки
const html = `
    <div class="card">
        <h2>${name}</h2>
        <p>Возраст: ${age}</p>
    </div>
`;

// Выражения внутри ${}
const price = 100;
console.log(`Итого: ${price * 0.85} руб.`); // Итого: 85 руб.
```

### Интересные особенности

```javascript
// Coercion (приведение типов)
"5" + 3;      // "53"  — число к строке
"5" - 3;      // 2     — строка к числу
true + 1;     // 2     — true = 1
false + 1;    // 1     — false = 0
null + 1;     // 1     — null = 0
undefined + 1; // NaN  — undefined не число

// NaN — Not a Number
typeof NaN;      // "number" (!)
NaN === NaN;     // false (!)
Number.isNaN(NaN); // true
```
COURSE_DATA,
        ],
        [
            'title' => '1.2 Операторы и условия',
            'slug' => 'js-1-2-operatori',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Операторы и условия

### Сравнение

**Правило:** всегда `===` вместо `==`!

```javascript
// == приводит типы (опасно!)
"5" == 5;      // true (!)
0 == false;    // true
"" == false;   // true
null == undefined; // true

// === сравнивает И значение, И тип (безопасно!)
"5" === 5;     // false
0 === false;   // false
"" === false;  // false
null === undefined; // false
```

### Логические операторы

```javascript
true && false;   // false — И (AND)
true || false;   // true  — ИЛИ (OR)
!true;           // false — НЕ (NOT)

// Nullish coalescing (??) — вернёт правое если левое null/undefined
const name = null ?? 'Гость';     // 'Гость'
const name = 'Иван' ?? 'Гость';  // 'Иван'
const count = 0 ?? 10;            // 0 (не null!)

// Отличие от ||:
0 || 'default';  // 'default' (0 falsy!)
0 ?? 'default';  // 0 (не null/undefined)

// Optional chaining (?.)
const user = { profile: { name: 'Иван' } };
user?.profile?.name;   // 'Иван'
user?.address?.city;   // undefined (без ошибки!)
user?.getName?.();     // undefined (без ошибки!)
```

### Условия

```javascript
const age = 18;

if (age >= 18) {
    console.log('Взрослый');
} else if (age >= 12) {
    console.log('Подросток');
} else {
    console.log('Ребёнок');
}

// Тернарный оператор
const status = age >= 18 ? 'adult' : 'minor';

// Тернарные цепочки
const label = age >= 18 ? 'Взрослый'
    : age >= 12 ? 'Подросток'
    : 'Ребёнок';
```

### Truthy и Falsy

Все **falsy**-значения (6 штук):
- `false`, `0`, `''` (пустая строка), `null`, `undefined`, `NaN`

Всё остальное — **truthy**! Включая `[]`, `{}`, `function(){}`.

```javascript
// Полезно для проверок
if (name) {
    // name не null, undefined, '', 0, false, NaN
}

// Лучше для строк
if (name?.trim()) {
    // name не пустая строка и не undefined/null
}
```

### Short-circuit evaluation

```javascript
// && — возвращает第一个 falsy или последнее значение
const displayName = user && user.name && user.name.trim();

// || — возвращает第一个 truthy или последнее значение
const name = inputName || 'Аноним';

// ?? — возвращает第一个 defined (не null/undefined)
const color = config.color ?? 'blue';
```
COURSE_DATA,
        ],
        [
            'title' => '1.3 Циклы',
            'slug' => 'js-1-3-cikly',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Циклы

### for — классический цикл

```javascript
for (let i = 0; i < 10; i++) {
    console.log(i); // 0 1 2 3 4 5 6 7 8 9
}
```

### while / do...while

```javascript
let i = 0;
while (i < 5) {
    console.log(i);
    i++;
}

// do...while — минимум 1 выполнение
let j = 0;
do {
    console.log(j);
    j++;
} while (j < 5);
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
```

### for...in — для объектов

```javascript
const user = { name: 'Иван', age: 25, city: 'Москва' };

for (const key in user) {
    console.log(`${key}: ${user[key]}`);
}

// Лучше — Object.entries:
for (const [key, value] of Object.entries(user)) {
    console.log(`${key}: ${value}`);
}
```

### Методы массивов (современный подход)

```javascript
const nums = [1, 2, 3, 4, 5];

// forEach — просто перебор (без return)
nums.forEach(n => console.log(n));

// map — трансформация (НОВЫЙ массив)
const doubled = nums.map(n => n * 2);  // [2, 4, 6, 8, 10]

// filter — фильтрация (НОВЫЙ массив)
const even = nums.filter(n => n % 2 === 0);  // [2, 4]

// reduce — свёртка в одно значение
const sum = nums.reduce((acc, n) => acc + n, 0);  // 15

// find — первый подходящий
const found = nums.find(n => n > 3);  // 4

// some / every — проверка условия
nums.some(n => n > 3);   // true (есть > 3)
nums.every(n => n > 0);  // true (все > 0)

// includes — наличие значения
nums.includes(3);  // true

// flat — плоский массив
[[1, 2], [3, 4]].flat();  // [1, 2, 3, 4]

// sort (мутирует!)
nums.sort((a, b) => a - b);  // числовая сортировка
```

### Когда что использовать

| Ситуация | Оператор |
|----------|----------|
| Известно количество | `for` |
| Перебор массива | `for...of` / `.forEach()` |
| Перебор объекта | `for...in` / `Object.entries()` |
| Трансформация | `.map()` |
| Фильтрация | `.filter()` |
| Свёртка в значение | `.reduce()` |
| Поиск элемента | `.find()` |
COURSE_DATA,
        ],
        [
            'title' => '1.4 Шаблонные строки и работа со строками',
            'slug' => 'js-1-4-stroki',
            'type' => 'text',
            'sort_order' => 3,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Шаблонные строки и работа со строками

### Template literals

```javascript
const name = 'Иван';
const age = 25;

// Многострочные строки
const html = `
    <div class="user">
        <h2>${name}</h2>
        <p>Возраст: ${age}</p>
    </div>
`;

// Выражения внутри ${}
const price = 100;
const discount = 0.15;
console.log(`Цена: ${price - price * discount} руб.`);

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

// Поиск
str.indexOf('World');    // 9
str.includes('Hello');   // true
str.startsWith('  H');   // true
str.endsWith('!  ');     // true

// Преобразование
str.trim();              // 'Hello, World!'
str.toLowerCase();       // '  hello, world!  '
str.toUpperCase();       // '  HELLO, WORLD!  '

// Замена
str.replace('World', 'JS');      // '  Hello, JS!  '
str.replaceAll('l', 'L');        // '  HeLLo, WorLLd!  '

// Разбиение
'hello world'.split(' ');  // ['hello', 'world']
'a,b,c'.split(',');        // ['a', 'b', 'c']

// Объединение
['a', 'b'].join('-');       // 'a-b'

// Нарезка
'Hello'.slice(1, 4);        // 'ell'
'Hello'.substring(1, 4);    // 'ell'

// Повторение
'ha'.repeat(3);             // 'hahaha'

// Поиск по паттерну
'abc123'.match(/\d+/);      // ['123']
'abc123'.search(/\d/);      // 3 (позиция)
```

### Интернационализация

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
COURSE_DATA,
        ],

        // MODULE 1 QUIZ
        [
            'title' => '📝 Тест: Основы JavaScript',
            'slug' => 'quiz-js-1-basics',
            'type' => 'quiz',
            'sort_order' => 4,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 1: Основы JavaScript',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'В чём разница между let и const?', 'type' => 'single', 'options' => ['Нет разницы', 'const нельзя переприсвоить', 'let нельзя менять', 'const только для строк'], 'correct_answer' => 1, 'explanation' => 'const создаёт константу, которую нельзя переприсвоить.', 'xp' => 5],
                    ['question' => 'Что вернёт typeof null?', 'type' => 'single', 'options' => ['"null"', '"undefined"', '"object"', '"boolean"'], 'correct_answer' => 2, 'explanation' => 'Это исторический баг JavaScript — typeof null возвращает "object".', 'xp' => 5],
                    ['question' => 'Какой оператор строгого сравнения?', 'type' => 'single', 'options' => ['==', '===', '=', '!='], 'correct_answer' => 1, 'explanation' => '=== сравнивает и значение, и тип без приведения.', 'xp' => 5],
                    ['question' => 'Что такое Optional chaining (?.)?', 'type' => 'single', 'options' => ['Удаление свойств', 'Безопасный доступ к вложенным свойствам', 'Создание объектов', 'Клонирование'], 'correct_answer' => 1, 'explanation' => '?. безопасно обращается к вложенным свойствам без ошибки.', 'xp' => 10],
                    ['question' => 'Какой цикл лучше для массивов?', 'type' => 'single', 'options' => ['for', 'while', 'for...of', 'do...while'], 'correct_answer' => 2, 'explanation' => 'for...of создан для перебора iterable объектов.', 'xp' => 10],
                    ['question' => 'Что делает Array.isArray([])?', 'type' => 'single', 'options' => ['Создаёт массив', 'Проверяет является ли значение массивом', 'Преобразует', 'Удаляет'], 'correct_answer' => 1, 'explanation' => 'Array.isArray возвращает true для массивов.', 'xp' => 10],
                    ['question' => 'Что такое шаблонные строки?', 'type' => 'single', 'options' => ['Обычные строки', 'Строки с подстановкой ${}', 'Комментарии', 'Регулярки'], 'correct_answer' => 1, 'explanation' => 'Шаблонные строки (template literals) используют ${} для подстановки.', 'xp' => 10],
                    ['question' => 'Что делает Nullish coalescing (??)?', 'type' => 'single', 'options' => ['Проверяет на null/undefined', 'Создаёт объект', 'Удаляет null', 'Возвращает true'], 'correct_answer' => 0, 'explanation' => '?? возвращает правое значение только если левое null или undefined.', 'xp' => 15],
                ],
            ]),
        ],

        // ===================== MODULE 2: ФУНКЦИИ =====================
        [
            'title' => '2.1 Три способа объявления функций',
            'slug' => 'js-2-1-funkcii',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Три способа объявления функций

### 1. Function Declaration

```javascript
function greet(name) {
    return `Привет, ${name}!`;
}
// Поднимается (hoisting) — можно вызвать ДО объявления
greet('Иван'); // OK
```

### 2. Function Expression

```javascript
const greet = function(name) {
    return `Привет, ${name}!`;
};
// Не поднимается — нельзя вызвать до объявления
```

### 3. Arrow Function (ES6+)

```javascript
const greet = (name) => `Привет, ${name}!`;
const double = x => x * 2;       // один параметр — без скобок
const add = (a, b) => a + b;     // несколько параметров
const obj = () => ({ key: 'v' }); // возврат объекта!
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
```

### Параметры

```javascript
// Параметры по умолчанию
function greet(name = 'Гость') {
    return `Привет, ${name}!`;
}
greet();      // "Привет, Гость!"
greet('Пётр'); // "Привет, Пётр!"

// Rest параметры (собирают остаток в массив)
function sum(...numbers) {
    return numbers.reduce((acc, n) => acc + n, 0);
}
sum(1, 2, 3);     // 6
sum(1, 2, 3, 4);  // 10

// Деструктуризация параметров
function showUser({ name, age, email = 'N/A' }) {
    console.log(`${name}, ${age}, ${email}`);
}
showUser({ name: 'Иван', age: 25 }); // "Иван, 25, N/A"
```

### Колбэки (callbacks)

```javascript
// Функция как аргумент
button.addEventListener('click', function() {
    console.log('Клик!');
});

// Сортировка
const nums = [3, 1, 4, 1, 5];
nums.sort((a, b) => a - b); // [1, 1, 3, 4, 5]

// Асинхронный колбэк
setTimeout(() => {
    console.log('Через 1 секунду');
}, 1000);
```
COURSE_DATA,
        ],
        [
            'title' => '2.2 Замыкания (Closures)',
            'slug' => 'js-2-2-zamykaniya',
            'type' => 'text',
            'sort_order' => 6,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Замыкания (Closures)

### Что такое замыкание?

Замыкание — функция, которая «запоминает» переменные из внешней области видимости:

```javascript
function createCounter() {
    let count = 0; // приватная переменная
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
```

### Практические примеры

```javascript
// Throttle — ограничение частоты вызовов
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

// Cache — кэширование результатов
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

// Factory — фабрика функций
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

// Modern alternative: block scope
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
COURSE_DATA,
        ],
        [
            'title' => '2.3 Рекурсия',
            'slug' => 'js-2-3-rekursiya',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Рекурсия

### Основы

```javascript
function factorial(n) {
    if (n <= 1) return 1;        // базовый случай
    return n * factorial(n - 1); // рекурсивный вызов
}

factorial(5); // 120
```

### Фибоначчи

```javascript
function fibonacci(n) {
    if (n <= 1) return n;
    return fibonacci(n - 1) + fibonacci(n - 2);
}
// fibonacci(40) будет МЕДЛЕННЫМ — O(2^n)

// Мемоизированная версия — O(n)
function fibMemo(n, memo = {}) {
    if (n in memo) return memo[n];
    if (n <= 1) return n;
    memo[n] = fibMemo(n - 1, memo) + fibMemo(n - 2, memo);
    return memo[n];
}
```

### Глубина объекта

```javascript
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
```

### Плоский массив

```javascript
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
```

### Важно

Рекурсия может вызвать `RangeError: Maximum call stack size exceeded`.
В JS лимит стека —通常 10,000-25,000 вызовов.
Для глубоких структур лучше использовать итеративный подход.
COURSE_DATA,
        ],

        // MODULE 2 QUIZ
        [
            'title' => '📝 Тест: Функции и замыкания',
            'slug' => 'quiz-js-2-funkcii',
            'type' => 'quiz',
            'sort_order' => 8,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 2: Функции и замыкания',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое замыкание (closure)?', 'type' => 'single', 'options' => ['Функция внутри функции', 'Функция с доступом к внешней области видимости', 'Глобальная переменная', 'Объект с методами'], 'correct_answer' => 1, 'explanation' => 'Замыкание — функция с доступом к переменным из внешней области.', 'xp' => 5],
                    ['question' => 'Что делает .map()?', 'type' => 'single', 'options' => ['Фильтрует', 'Трансформирует каждый элемент', 'Сортирует', 'Находит элемент'], 'correct_answer' => 1, 'explanation' => 'map создаёт НОВЫЙ массив, применяя функцию к каждому элементу.', 'xp' => 5],
                    ['question' => 'Что такое spread оператор?', 'type' => 'single', 'options' => ['Удаляет элементы', 'Разворачивает массив/объект', 'Копирует данные', 'Объединяет строки'], 'correct_answer' => 1, 'explanation' => 'Spread (...) разворачивает массив или объект.', 'xp' => 10],
                    ['question' => 'Как вызвать стрелочную функцию с объектом?', 'type' => 'single', 'options' => ['fn() → { key: val }', 'fn() => ({ key: val })', 'fn() => [ key: val ]', 'fn() => { key: val };'], 'correct_answer' => 1, 'explanation' => 'Для возврата объекта нужно обернуть в скобки: () => ({})', 'xp' => 10],
                    ['question' => 'Что такое event delegation?', 'type' => 'single', 'options' => ['Удаление событий', 'Обработка событий через родителя', 'Создание событий', 'Клонирование'], 'correct_answer' => 1, 'explanation' => 'Event delegation — обработка на родительском элементе через event.target.', 'xp' => 15],
                    ['question' => 'Что делает await?', 'type' => 'single', 'options' => ['Ускоряет код', 'Ждёт завершения Promise', 'Останавливает выполнение', 'Создаёт Promise'], 'correct_answer' => 1, 'explanation' => 'await приостанавливает async-функцию до завершения Promise.', 'xp' => 10],
                    ['question' => 'Что такое Promise?', 'type' => 'single', 'options' => ['Обещание вернуть данные', 'Объект для асинхронных операций', 'Функция обратного вызова', 'Переменная'], 'correct_answer' => 1, 'explanation' => 'Promise — объект результата асинхронной операции.', 'xp' => 10],
                    ['question' => 'Что делает .reduce()?', 'type' => 'single', 'options' => ['Уменьшает массив', 'Сворачивает массив в одно значение', 'Удаляет дубликаты', 'Сортирует'], 'correct_answer' => 1, 'explanation' => 'reduce сворачивает массив в одно значение через аккумулятор.', 'xp' => 15],
                ],
            ]),
        ],

        // ===================== MODULE 3: МАССИВЫ И ОБЪЕКТЫ =====================
        [
            'title' => '3.1 Деструктуризация и Spread/Rest',
            'slug' => 'js-3-1-destrukturizaciya',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Деструктуризация и Spread/Rest

### Деструктуризация массивов

```javascript
const [a, b, ...rest] = [1, 2, 3, 4, 5];
// a = 1, b = 2, rest = [3, 4, 5]

const [first, , third] = [1, 2, 3];
// first = 1, third = 3 (пропускаем второй)

// С默认值
const [x = 0, y = 0] = [1];
// x = 1, y = 0
```

### Деструктуризация объектов

```javascript
const user = { name: 'Иван', age: 25, role: 'admin' };

const { name, age, role = 'user' } = user;
// role = 'user' если не задано

const { name: userName, age: userAge } = user;
// переименование

// Вложенная
const { address: { city } } = user;
```

### Spread (расширение)

```javascript
// Массивы
const arr1 = [1, 2, 3];
const arr2 = [...arr1, 4, 5]; // [1, 2, 3, 4, 5]

// Объекты
const obj1 = { a: 1, b: 2 };
const obj2 = { ...obj1, c: 3 }; // { a: 1, b: 2, c: 3 }

// Копирование
const copy = [...arr1];
const objCopy = { ...obj1 };

// Объединение
const merged = { ...defaults, ...custom };
```

### Rest (сбор)

```javascript
// В параметрах
function sum(...nums) {
    return nums.reduce((a, b) => a + b, 0);
}

// В деструктуризации
const { id, ...rest } = user;
// rest = все свойства кроме id
```

### Практический пример

```javascript
// Клонирование (поверхностное!)
const original = { a: 1, b: { c: 2 } };
const shallow = { ...original };
const deep = structuredClone(original); // глубокое

// Обновление объекта
function updateUser(user, updates) {
    return { ...user, ...updates };
}

updateUser({ name: 'Иван', age: 25 }, { age: 26 });
// { name: 'Иван', age: 26 }
```
COURSE_DATA,
        ],
        [
            'title' => '3.2 Методы массивов (подробно)',
            'slug' => 'js-3-2-massivy-metody',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Методы массивов (подробно)

### Трансформация

```javascript
const nums = [1, 2, 3, 4, 5];

// map — применяет функцию к каждому элементу
nums.map(x => x * 2);       // [2, 4, 6, 8, 10]
nums.map(x => x % 2 === 0 ? 'чёт' : 'нечёт');
// ['нечёт', 'чёт', 'нечёт', 'чёт', 'нечёт']

// flat — разглаживает вложенность
[[1, 2], [3, [4, 5]]].flat();        // [1, 2, 3, [4, 5]]
[[1, 2], [3, [4, 5]]].flat(Infinity); // [1, 2, 3, 4, 5]

// flatMap — map + flat
['hello world', 'foo bar'].flatMap(w => w.split(' '));
// ['hello', 'world', 'foo', 'bar']
```

### Фильтрация

```javascript
const nums = [1, 2, 3, 4, 5];

nums.filter(x => x > 2);    // [3, 4, 5]
nums.filter(x => x % 2 === 0); // [2, 4]
```

### Поиск

```javascript
const nums = [1, 2, 3, 4, 5];

nums.find(x => x > 3);       // 4 (первый подходящий)
nums.findIndex(x => x > 3);  // 3 (его индекс)
nums.includes(3);             // true
nums.indexOf(3);              // 2
```

### Агрегация

```javascript
const nums = [1, 2, 3, 4, 5];

nums.reduce((acc, n) => acc + n, 0); // 15
nums.reduce((acc, n) => acc + n, '');

nums.some(x => x > 3);   // true (есть хотя бы один)
nums.every(x => x > 0);  // true (все положительные)
```

### Сортировка

```javascript
const nums = [3, 1, 4, 1, 5];

// Мутирует!
nums.sort((a, b) => a - b);  // [1, 1, 3, 4, 5]

// Без мутации:
const sorted = [...nums].sort((a, b) => a - b);
const sorted2 = nums.toSorted((a, b) => a - b); // ES2023

// Объекты
const users = [{ name: 'Иван', age: 30 }, { name: 'Пётр', age: 25 }];
users.sort((a, b) => a.age - b.age);
```

### Нарезка и удаление

```javascript
const arr = [1, 2, 3, 4, 5];

arr.slice(1, 3);       // [2, 3] (не мутирует!)
arr.splice(1, 1);      // удаление (мутирует!)
arr.fill(0, 1, 3);     // [1, 0, 0, 4, 5]
```

### Разбиение на группы

```javascript
const nums = [1, 2, 3, 4, 5, 6, 7];
const chunks = [];
for (let i = 0; i < nums.length; i += 3) {
    chunks.push(nums.slice(i, i + 3));
}
// [[1, 2, 3], [4, 5, 6], [7]]
```
COURSE_DATA,
        ],
        [
            'title' => '3.3 JSON и работа с объектами',
            'slug' => 'js-3-3-json-obyekty',
            'type' => 'text',
            'sort_order' => 11,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## JSON и работа с объектами

### JSON

```javascript
const data = { name: 'Иван', skills: ['PHP', 'JS'] };

// Сериализация (объект → строка)
const json = JSON.stringify(data);
// '{"name":"Иван","skills":["PHP","JS"]}'

const pretty = JSON.stringify(data, null, 2); // красивый вывод

// Десериализация (строка → объект)
const parsed = JSON.parse(json);

// Ограничения JSON:
// - Не поддерживает функции, undefined, Symbol, Date
// - Не поддерживает циклические ссылки
// - Ключи всегда строки
```

### Методы объектов

```javascript
const user = { name: 'Иван', age: 25, email: 'ivan@mail.com' };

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

// Заморозка
Object.freeze(user);
user.name = 'Пётр'; // не сработает

// Глубокое копирование
const copy = structuredClone(user); // ES2022
const copy2 = JSON.parse(JSON.stringify(user)); // хак
```

### Map и Set

```javascript
// Map — ключи любых типов
const map = new Map();
map.set('name', 'Иван');
map.set(42, 'answer');
map.get('name');  // 'Иван'
map.has(42);      // true
map.size;         // 2

for (const [key, value] of map) {
    console.log(key, value);
}

// Set — уникальные значения
const set = new Set([1, 2, 3, 2, 1]);
set.size;    // 3
set.has(2);  // true
set.add(4);
set.delete(1);

// Удаление дубликатов из массива
const unique = [...new Set([1, 1, 2, 3, 3])]; // [1, 2, 3]
```
COURSE_DATA,
        ],

        // ===================== MODULE 4: DOM =====================
        [
            'title' => '4.1 Выбор элементов и манипуляции',
            'slug' => 'js-4-1-dom-vybor',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Выбор элементов и манипуляции

### Выбор элементов

```javascript
// По ID (быстрее всех)
const el = document.getElementById('myId');

// По CSS-селектору (один элемент)
const el = document.querySelector('.class');
const el = document.querySelector('#myId');
const el = document.querySelector('div > p:first-child');

// Все элементы по селектору
const items = document.querySelectorAll('.item');
// NodeList — не массив, но есть .forEach()
```

### Создание и удаление

```javascript
const div = document.createElement('div');
div.textContent = 'Привет!';
div.classList.add('card', 'active');
div.setAttribute('data-id', '123');
div.style.color = 'red';

// Вставка
parent.appendChild(div);              // в конец
parent.prepend(div);                  // в начало
parent.insertBefore(div, refElement); // перед элементом

// HTML-вставка (осторожно с XSS!)
div.innerHTML = '<b>Жирный</b>';
div.textContent = 'Безопасно';       // только текст

// Удаление
div.remove();
parent.removeChild(div);

// Замена
oldElement.replaceWith(newElement);
```

### Свойства и атрибуты

```javascript
const input = document.querySelector('input');

// Свойства
input.value = 'новое значение';
input.style.color = 'red';
input.style.backgroundColor = '#fff';

// Классы
input.classList.add('active');
input.classList.remove('hidden');
input.classList.toggle('visible');
input.classList.contains('active'); // true/false

// Атрибуты
input.setAttribute('data-id', '123');
input.getAttribute('data-id');  // '123'
input.dataset.id;               // '123' (удобный доступ)
```

### CSS через JavaScript

```javascript
const el = document.querySelector('.box');

// Инлайн стили
el.style.color = 'red';
el.style.cssText = 'color: red; font-size: 16px;';

// Вычислённые стили
const styles = window.getComputedStyle(el);
console.log(styles.color);

// CSS-переменные
el.style.setProperty('--primary-color', '#6366f1');
```
COURSE_DATA,
        ],
        [
            'title' => '4.2 События и делегирование',
            'slug' => 'js-4-2-sobytiya',
            'type' => 'text',
            'sort_order' => 13,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## События и делегирование

### addEventListener

```javascript
button.addEventListener('click', (e) => {
    e.preventDefault();     // отменить стандартное действие
    e.stopPropagation();    // остановить всплытие
    console.log(e.target);  // элемент, на котором кликнули
    console.log(e.currentTarget); // элемент с обработчиком
});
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
| `mouseenter` | Вход мыши |
| `mouseleave` | Выход мыши |
| `submit` | Отправка формы |
| `input` | Ввод текста |
| `keydown` | Нажатие клавиши |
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
COURSE_DATA,
        ],
        [
            'title' => '4.3 Формы и валидация',
            'slug' => 'js-4-3-formy',
            'type' => 'text',
            'sort_order' => 14,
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
});
```

### Валидация

```javascript
input.addEventListener('input', () => {
    if (input.validity.valid) {
        input.classList.remove('error');
    } else {
        input.classList.add('error');
    }
});

// Кастомная валидация
function validateEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function validatePassword(password) {
    return password.length >= 8 && /[A-Z]/.test(password);
}
```

### Автокомплит и подсказки

```javascript
// Поиск с debounce
let timeout;
input.addEventListener('input', () => {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
        fetch(`/api/search?q=${input.value}`)
            .then(res => res.json())
            .then(data => showSuggestions(data));
    }, 300);
});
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
});
```
COURSE_DATA,
        ],

        // ===================== MODULE 5: ООП =====================
        [
            'title' => '5.1 Классы и наследование',
            'slug' => 'js-5-1-oop-klassy',
            'type' => 'text',
            'sort_order' => 15,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Классы и наследование

### Классы

```javascript
class User {
    #password; // приватное свойство (ES2022)

    constructor(name, email, password) {
        this.name = name;
        this.email = email;
        this.#password = password;
    }

    getInfo() {
        return `${this.name} (${this.email})`;
    }

    get password() {
        return '*'.repeat(8);
    }

    set password(value) {
        if (value.length < 8) {
            throw new Error('Минимум 8 символов');
        }
        this.#password = value;
    }

    static create(name, email) {
        return new User(name, email, 'default123');
    }

    static count = 0;
}

const user = new User('Иван', 'ivan@mail.com', 'secret123');
console.log(user.getInfo()); // Иван (ivan@mail.com)
console.log(user.password);  // ********
```

### Наследование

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

// Вызов метода родителя
class Puppy extends Dog {
    speak() {
        return `Щенок: ${super.speak()}`;
    }
}
```

### Прототипы

```javascript
const user = { name: 'Иван' };
const admin = Object.create(user);
admin.role = 'admin';

console.log(admin.name); // Иван (из прототипа)
console.log(admin.__proto__ === user); // true
```
COURSE_DATA,
        ],
        [
            'title' => '5.2 Приватные свойства и static',
            'slug' => 'js-5-2-privatnoe-static',
            'type' => 'text',
            'sort_order' => 16,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Приватные свойства и static

### Приватные свойства (#)

```javascript
class BankAccount {
    #balance;
    #pin;

    constructor(owner, balance, pin) {
        this.owner = owner;
        this.#balance = balance;
        this.#pin = pin;
    }

    withdraw(amount, pin) {
        if (pin !== this.#pin) throw new Error('Неверный PIN');
        if (amount > this.#balance) throw new Error('Недостаточно');
        this.#balance -= amount;
    }

    get balance() {
        return this.#balance;
    }
}

const account = new BankAccount('Иван', 10000, '1234');
console.log(account.balance); // 10000
// account.#balance; // SyntaxError!
```

### Сравнение с _ (underscore convention)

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
}

console.log(MathUtils.PI);          // 3.14159
console.log(MathUtils.add(1, 2));   // 3
console.log(MathUtils.factorial(5)); // 120
```

### instanceof и typeof

```javascript
const user = new User('Иван');

user instanceof User;   // true
user instanceof Animal; // false
typeof user;            // "object"
```
COURSE_DATA,
        ],

        // MODULE 5 QUIZ
        [
            'title' => '📝 Тест: ООП в JavaScript',
            'slug' => 'quiz-js-5-oop',
            'type' => 'quiz',
            'sort_order' => 17,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 5: ООП в JavaScript',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое приватное свойство?', 'type' => 'single', 'options' => ['private name', '#name', 'this._name', 'const name'], 'correct_answer' => 1, 'explanation' => '# — синтаксис приватных свойств (ES2022).', 'xp' => 10],
                    ['question' => 'Что делает extends?', 'type' => 'single', 'options' => ['Создаёт интерфейс', 'Наследует класс', 'Импортирует', 'Удаляет'], 'correct_answer' => 1, 'explanation' => 'extends используется для наследования.', 'xp' => 10],
                    ['question' => 'Что такое static метод?', 'type' => 'single', 'options' => ['Метод экземпляра', 'Метод класса (без this)', 'Абстрактный метод', 'Приватный метод'], 'correct_answer' => 1, 'explanation' => 'Static методы принадлежат классу, не экземпляру.', 'xp' => 10],
                    ['question' => 'Что делает super?', 'type' => 'single', 'options' => ['Создаёт объект', 'Вызывает метод родителя', 'Удаляет класс', 'Импортирует модуль'], 'correct_answer' => 1, 'explanation' => 'super вызывает конструктор или метод родительского класса.', 'xp' => 15],
                    ['question' => 'Что такое прототип?', 'type' => 'single', 'options' => ['Класс', 'Объект-предок для наследования', 'Интерфейс', 'Модуль'], 'correct_answer' => 1, 'explanation' => 'Прототип — объект, от которого наследуются свойства.', 'xp' => 10],
                    ['question' => 'Как создать экземпляр класса?', 'type' => 'single', 'options' => ['class User()', 'new User()', 'User.create()', 'User()'], 'correct_answer' => 1, 'explanation' => 'Оператор new создаёт экземпляр класса.', 'xp' => 5],
                    ['question' => 'Что такое getter?', 'type' => 'single', 'options' => ['Метод установки', 'Метод получения свойства', 'Конструктор', 'Статический метод'], 'correct_answer' => 1, 'explanation' => 'Getter — метод для получения значения свойства.', 'xp' => 10],
                    ['question' => 'Что такое static свойство?', 'type' => 'single', 'options' => ['Свойство экземпляра', 'Свойство класса', 'Глобальная переменная', 'Константа'], 'correct_answer' => 1, 'explanation' => 'Static свойство принадлежит классу, не экземпляру.', 'xp' => 10],
                ],
            ]),
        ],

        // ===================== MODULE 6: АСИНХРОННОСТЬ =====================
        [
            'title' => '6.1 Callbacks и Promises',
            'slug' => 'js-6-1-async-callbacks',
            'type' => 'text',
            'sort_order' => 18,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Callbacks и Promises

### Проблема синхронного кода

```javascript
console.log('1');
// Допустим, здесь запрос к серверу на 3 секунды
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

// Проблема: Callback Hell
getUser(id, (err, user) => {
    getPosts(user.id, (err, posts) => {
        getComments(posts[0].id, (err, comments) => {
            // 3 уровня вложенности!
        });
    });
});
```

### Promises

```javascript
const promise = new Promise((resolve, reject) => {
    setTimeout(() => resolve('Done!'), 1000);
});

promise
    .then(data => console.log(data))  // 'Done!'
    .catch(err => console.error(err))
    .finally(() => console.log('Всегда'));

// Цепочки (вместо callback hell!)
fetchUser(id)
    .then(user => fetchPosts(user.id))
    .then(posts => fetchComments(posts[0].id))
    .then(comments => console.log(comments))
    .catch(err => console.error(err));
```

### Параллельные запросы

```javascript
Promise.all([
    fetch('/api/users'),
    fetch('/api/posts'),
    fetch('/api/comments'),
])
.then(([users, posts, comments]) => {
    // все три завершились
})
.catch(err => {
    // ошибка любого из трёх
});

// Первый успешный
Promise.any([
    fetch('/mirror1/data'),
    fetch('/mirror2/data'),
])
.then(data => console.log(data));
```
COURSE_DATA,
        ],
        [
            'title' => '6.2 async/await',
            'slug' => 'js-6-2-async-await',
            'type' => 'text',
            'sort_order' => 19,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## async/await

### Основы

```javascript
async function getData() {
    try {
        const user = await fetchUser(id);  // ждёт результат
        const posts = await fetchPosts(user.id);
        return posts;
    } catch (err) {
        console.error(err);
    }
}
```

### Параллельные запросы

```javascript
const [users, posts] = await Promise.all([
    fetchUsers(),
    fetchPosts()
]);
```

### Последовательные запросы

```javascript
// Когда второй зависит от первого
const user = await fetchUser(id);
const posts = await fetchPosts(user.id);
```

### Обработка ошибок

```javascript
async function safeFetch(url) {
    try {
        const res = await fetch(url);
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        return await res.json();
    } catch (err) {
        console.error('Fetch failed:', err.message);
        return null;
    }
}
```

### Fetch API

```javascript
// GET
const res = await fetch('https://api.example.com/users');
const data = await res.json();
if (!res.ok) throw new Error(`HTTP ${res.status}`);

// POST
const res = await fetch('https://api.example.com/users', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ name: 'Иван', email: 'ivan@mail.com' })
});

// С таймаутом
const controller = new AbortController();
setTimeout(() => controller.abort(), 5000);
const res = await fetch(url, { signal: controller.signal });
```
COURSE_DATA,
        ],

        // MODULE 6 QUIZ
        [
            'title' => '📝 Тест: Асинхронность',
            'slug' => 'quiz-js-6-async',
            'type' => 'quiz',
            'sort_order' => 20,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 6: Асинхронность',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что делает await?', 'type' => 'single', 'options' => ['Ускоряет код', 'Ждёт завершения Promise', 'Останавливает выполнение', 'Создаёт Promise'], 'correct_answer' => 1, 'explanation' => 'await приостанавливает async-функцию до завершения Promise.', 'xp' => 10],
                    ['question' => 'Что такое Promise?', 'type' => 'single', 'options' => ['Обещание вернуть данные', 'Объект для асинхронных операций', 'Функция обратного вызова', 'Переменная'], 'correct_answer' => 1, 'explanation' => 'Promise — объект результата асинхронной операции.', 'xp' => 10],
                    ['question' => 'Что делает Promise.all()?', 'type' => 'single', 'options' => ['Последовательно', 'Параллельно', 'Отменяет все', 'Создаёт один'], 'correct_answer' => 1, 'explanation' => 'Promise.all выполняет все Promises параллельно.', 'xp' => 15],
                    ['question' => 'Что такое Event Loop?', 'type' => 'single', 'options' => ['Цикл событий в DOM', 'Механизм обработки асинхронного кода', 'Функция для событий', 'Объект событий'], 'correct_answer' => 1, 'explanation' => 'Event loop обрабатывает очередь сообщений и микротаски.', 'xp' => 15],
                    ['question' => 'Как перехватить ошибку в async/await?', 'type' => 'single', 'options' => ['.catch()', 'try/catch', 'if/else', 'return null'], 'correct_answer' => 1, 'explanation' => 'В async/await ошибки перехватываются через try/catch.', 'xp' => 10],
                    ['question' => 'Что такое микротаска?', 'type' => 'single', 'options' => ['setTimeout', 'Promise.then', 'setInterval', 'fetch'], 'correct_answer' => 1, 'explanation' => 'Promise.then — микротаска, выполняется раньше макротасок.', 'xp' => 15],
                    ['question' => 'Что делает AbortController?', 'type' => 'single', 'options' => ['Ускоряет запрос', 'Отменяет fetch', 'Кэширует данные', 'Повторяет запрос'], 'correct_answer' => 1, 'explanation' => 'AbortController позволяет отменить fetch запрос.', 'xp' => 10],
                    ['question' => 'Порядок: sync, micro, macro — какой первый?', 'type' => 'single', 'options' => ['macro', 'micro', 'sync', 'async'], 'correct_answer' => 2, 'explanation' => 'Сначала синхронный код, потом микротаски, потом макротаски.', 'xp' => 10],
                ],
            ]),
        ],

        // ===================== MODULE 7: МОДУЛИ И ES6+ =====================
        [
            'title' => '7.1 import/export и модули',
            'slug' => 'js-7-1-moduli',
            'type' => 'text',
            'sort_order' => 21,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## import/export и модули

### Экспорт

```javascript
// utils.js
export const PI = 3.14159;

export function add(a, b) {
    return a + b;
}

export default class Calculator {
    // ...
}

export { PI, add }; // именованный экспорт
```

### Импорт

```javascript
// main.js
import Calculator from './utils.js';        // default
import { PI, add } from './utils.js';      // именованные
import { PI as Pi } from './utils.js';     // переименование
import * as Utils from './utils.js';       // всё сразу

// Динамический импорт
import('./lazy.js').then(module => {
    module.default();
});
```

### Re-export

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
COURSE_DATA,
        ],
        [
            'title' => '7.2 Map, Set, WeakMap, WeakRef',
            'slug' => 'js-7-2-map-set',
            'type' => 'text',
            'sort_order' => 22,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Map, Set, WeakMap, WeakRef

### Map — ключи любых типов

```javascript
const map = new Map();

map.set('name', 'Иван');
map.set(42, 'answer');
map.set(true, 'yes');

map.get('name');  // 'Иван'
map.has(42);      // true
map.size;         // 3
map.delete(true);

for (const [key, value] of map) {
    console.log(key, value);
}
```

### Set — уникальные значения

```javascript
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
```

### WeakMap — слабые ссылки на ключи

```javascript
const weakMap = new WeakMap();

let obj = { name: 'Иван' };
weakMap.set(obj, 'данные');
obj = null; // объект может быть собран GC

// Ключи только объекты, нет .size, нет перебора
```

### WeakRef — слабые ссылки

```javascript
class Cache {
    #map = new WeakMap();

    set(key, value) {
        this.#map.set(key, { data: value });
    }

    get(key) {
        return this.#map.get(key)?.data;
    }
}
```
COURSE_DATA,
        ],

        // ===================== MODULE 8: ПРОДВИНУТОЕ =====================
        [
            'title' => '8.1 Event Loop и this',
            'slug' => 'js-8-1-eventloop-this',
            'type' => 'text',
            'sort_order' => 23,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Event Loop и this

### this и контекст

```javascript
const user = {
    name: 'Иван',
    greet() {
        console.log(`Привет, ${this.name}`); // 'Иван'
    },
    greetArrow: () => {
        console.log(this.name); // undefined!
    }
};

user.greet();       // 'Иван'
user.greetArrow();  // undefined

// Потерянный контекст
const greet = user.greet;
greet(); // undefined — this = global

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

### Event Loop

```javascript
console.log('1');                          // синхронный
setTimeout(() => console.log('2'), 0);    // макротаска
Promise.resolve().then(() => console.log('3')); // микротаска
console.log('4');                          // синхронный

// Порядок: 1, 4, 3, 2
// Синхронный → микротаски → макротаски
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
COURSE_DATA,
        ],
        [
            'title' => '8.2 Паттерны проектирования',
            'slug' => 'js-8-2-patterns',
            'type' => 'text',
            'sort_order' => 24,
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

### Observer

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
    };
    return users[type]?.() ?? users.guest();
}

createUser('admin'); // { role: 'admin', permissions: ['all'] }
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
COURSE_DATA,
        ],

        // FINAL QUIZ
        [
            'title' => '📝 Финальный тест: JavaScript от нуля до PRO',
            'slug' => 'quiz-js-final',
            'type' => 'quiz',
            'sort_order' => 25,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Финальный тест: JavaScript от нуля до PRO',
                'passing_score' => 80,
                'questions' => [
                    ['question' => 'Что такое замыкание?', 'type' => 'single', 'options' => ['Функция внутри функции', 'Доступ к внешней области видимости', 'Глобальная переменная', 'Объект'], 'correct_answer' => 1, 'explanation' => 'Замыкание — функция с доступом к переменным внешней области.', 'xp' => 10],
                    ['question' => 'Что делает await?', 'type' => 'single', 'options' => ['Ускоряет код', 'Ждёт завершения Promise', 'Останавливает выполнение', 'Создаёт Promise'], 'correct_answer' => 1, 'explanation' => 'await приостанавливает async-функцию до завершения Promise.', 'xp' => 10],
                    ['question' => 'Как получить элемент по ID?', 'type' => 'single', 'options' => ['querySelector("#id")', 'getElementById("id")', 'Оба варианта', 'Никак'], 'correct_answer' => 2, 'explanation' => 'Оба метода работают, но getElementById быстрее.', 'xp' => 10],
                    ['question' => 'Что такое Promise?', 'type' => 'single', 'options' => ['Обещание вернуть данные', 'Объект для асинхронных операций', 'Функция обратного вызова', 'Переменная'], 'correct_answer' => 1, 'explanation' => 'Promise — объект результата асинхронной операции.', 'xp' => 10],
                    ['question' => 'Как работает event delegation?', 'type' => 'single', 'options' => ['Обработка на целевом элементе', 'Обработка на родителе', 'Удаление событий', 'Создание событий'], 'correct_answer' => 1, 'explanation' => 'Event delegation — обработка на родителе через event.target.', 'xp' => 15],
                    ['question' => 'Что такое приватное свойство?', 'type' => 'single', 'options' => ['private name', '#name', 'this._name', 'const name'], 'correct_answer' => 1, 'explanation' => '# — синтаксис приватных свойств (ES2022).', 'xp' => 15],
                    ['question' => 'Что делает Promise.all()?', 'type' => 'single', 'options' => ['Последовательно', 'Параллельно', 'Отменяет все', 'Создаёт один'], 'correct_answer' => 1, 'explanation' => 'Promise.all выполняет все Promises параллельно.', 'xp' => 15],
                    ['question' => 'Что такое event loop?', 'type' => 'single', 'options' => ['Цикл событий в DOM', 'Механизм обработки асинхронного кода', 'Функция для событий', 'Объект событий'], 'correct_answer' => 1, 'explanation' => 'Event loop обрабатывает очередь сообщений и микротаски.', 'xp' => 20],
                ],
            ]),
        ],
    ],
];
