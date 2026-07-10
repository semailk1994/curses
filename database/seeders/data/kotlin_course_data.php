<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 3,
        'title' => 'Kotlin Masterclass: полный курс от основ до корутин и Android',
        'slug' => 'kotlin-masterclass-full',
        'description' => 'Полный курс по Kotlin. Переменные, типы данных, null-safety, ООП, функциональное программирование, корутины, дженерики, Android-основы. 25 уроков с тестами и упражнениями.',
        'full_description' => <<<'COURSE_DATA'
## О курсе

Это comprehensive курс по Kotlin — современному языку программирования, который является официальным языком для Android-разработки и всё активнее используется на сервере (Ktor, Spring Boot), во фронтенде (Kotlin/JS), и даже для настольных приложений.

### Что вы изучите

- Основы синтаксиса: переменные, типы данных, операторы
- Управляющие конструкции:条件, циклы, диапазоны
- Функции: объявление, именованные параметры, функции расширения
- Null-safety: nullable типы, безопасные вызовы, оператор `!!`
- ООП: классы, объекты, наследование, интерфейсы, data-классы, sealed-классы
- Коллекции: List, Set, Map, мутабельные варианты, операции
- Функциональное программирование: лямбды, higher-order функции, scope-функции
- Корутины: асинхронное программирование
- Дженерики
- Расширения и делегирование
- Деструктурированные объявления
- DSL-построение
- Kotlin для Android (базовый обзор)

### Для кого этот курс

- Начинающие программисты, которые хотят выучить современный язык
- Android-разработчики, которые переходят с Java на Kotlin
- Разработчики на других языках (Java, Python, JS), которые хотят изучить Kotlin
- Студенты, готовящиеся к собеседованиям по Kotlin/Android

### Технологический стек

| Технология | Описание |
|------------|----------|
| Kotlin 2.0+ | Основной язык |
| Null Safety | Система безопасной работы с null |
| OOP | Объектно-ориентированное программирование |
| Functional | Функциональное программирование |
| Coroutines | Асинхронное программирование |
| Collections | Коллекции и операции над ними |
| Generics | Обобщённое программирование |
| Android | Мобильная разработка |
COURSE_DATA,
        'level' => 'beginner',
        'language' => 'ru',
        'price' => 59.99,
        'subscription_required' => false,
        'duration' => 7500,
        'lessons_count' => 25,
        'rating' => 4.9,
        'students_count' => 2100,
        'reviews_count' => 256,
        'featured' => true,
        'featured_image' => '/curses/kotlin.png',
        'status' => 'published',
        'published_at' => 'now',
        'requirements' => json_encode([
            'Базовое знание любого языка программирования',
            'Компьютер с установленным IntelliJ IDEA или Android Studio',
            'Желание учиться современному языку',
        ], JSON_UNESCAPED_UNICODE),
        'what_you_will_learn' => json_encode([
            'Основы синтаксиса Kotlin',
            'Null-safety и безопасная работа с null',
            'ООП: классы, интерфейсы, наследование',
            'Data-классы, sealed-классы, object-выражения',
            'Функции расширения и лямбды',
            'Коллекции и их операции',
            'Корутины и асинхронное программирование',
            'Дженерики и типобезопасность',
            'Делегирование свойств',
            'Основы Android-разработки на Kotlin',
        ], JSON_UNESCAPED_UNICODE),
        'target_audience' => json_encode([
            'Начинающие программисты',
            'Android-разработчики (переход с Java)',
            'Разработчики на других языках',
            'Студенты для подготовки к собеседованиям',
        ], JSON_UNESCAPED_UNICODE),
        'technologies' => ['kotlin'],
    ],

    'lessons' => [
        // ===================== MODULE 1: ОСНОВЫ =====================
        [
            'title' => '1.1 Введение в Kotlin',
            'slug' => 'kotlin-1-1-vvedenie',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'LESSON'
## Введение в Kotlin

### Что такое Kotlin

Kotlin — современный язык программирования, разработанный компанией JetBrains и выпущенный в 2011 году. С 2017 года является официальным языком для Android-разработки, а с 2019 года — рекомендованным языком Google.

### Почему Kotlin

- **Лаконичность** — на 40% меньше кода по сравнению с Java
- **Null-safety** — встроенная защита от NullPointerException
- **Полная совместимость с Java** — можно использовать все Java-библиотеки
- **Функциональные возможности** — лямбды, extension-функции, coroutines
- **Кроссплатформенность** — JVM, Android, iOS (Kotlin Multiplatform), Web (Kotlin/JS), Server (Ktor)
- **Type-safe builders** — создание DSL

### Установка

**IntelliJ IDEA:**
1. Скачайте IntelliJ IDEA с [jetbrains.com](https://www.jetbrains.com/idea/)
2. При установке выберите плагин Kotlin (он уже включён)
3. Создайте новый проект → Kotlin → JVM / Android

**Android Studio:**
1. Скачайте Android Studio с [developer.android.com](https://developer.android.com/studio)
2. Kotlin уже встроен

**Командная строка:**
```bash
# Установка через SDKMAN
curl -s "https://get.sdkman.io" | bash
sdk install kotlin

# Или через brew (macOS)
brew install kotlin

# Проверка
kotlin -version
```

### Первый код

```kotlin
fun main() {
    println("Hello, Kotlin!")
}
```

### Запуск

```bash
kotlinc hello.kt -include-runtime -d hello.jar
java -jar hello.jar
```

### Структура программы

- `fun main()` — точка входа (не нужен класс!)
- `println()` — вывод в консоль
- Точки с запятой **необязательны**

### Kotlin vs Java: сравнение

| Java | Kotlin |
|------|--------|
| `public static void main(String[] args)` | `fun main()` |
| `String name = "Hello"` | `val name = "Hello"` |
| `System.out.println(name)` | `println(name)` |
| `if (x != null) { ... }` | `x?.let { ... }` |
### 🏠 Домашнее задание

1. **Установите IntelliJ IDEA** и создайте новый проект Kotlin
2. **Напишите Hello World** — создайте файл `hello.kt` с функцией main()
3. **Kotlin vs Java** — запишите 3 отличия Kotlin от Java, которые вы узнали
4. **Запустите** — скомпилируйте и запустите программу через командную строку

📤 **Формат сдачи**: Скриншот работающего Kotlin-приложения.

LESSON,
        ],
        [
            'title' => '1.2 Переменные и типы данных',
            'slug' => 'kotlin-1-2-peremennye',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'LESSON'
## Переменные и типы данных

### Объявление переменных

```kotlin
val name = "Kotlin"        // immutable (неизменяемая)
var age = 25               // mutable (изменяемая)
```

> По умолчанию используйте `val`. Меняйте на `var` только если значение нужно изменять.

### Явное указание типа

```kotlin
val name: String = "Kotlin"
var age: Int = 25
val pi: Double = 3.14159
val isActive: Boolean = true
```

### Примитивные типы

| Тип | Размер | Диапазон | Пример |
|-----|--------|----------|--------|
| `Byte` | 1 байт | -128..127 | `val b: Byte = 127` |
| `Short` | 2 байта | -32768..32767 | `val s: Short = 30000` |
| `Int` | 4 байта | ~2 млрд | `val i: Int = 42` |
| `Long` | 8 байт | ~9 квинтиллион | `val l: Long = 100000L` |
| `Float` | 4 байта | 7 знаков | `val f: Float = 3.14f` |
| `Double` | 8 байт | 15 знаков | `val d: Double = 3.14159` |
| `Char` | 2 байта | Unicode | `val c: Char = 'A'` |
| `Boolean` | 1 бит | true/false | `val b: Boolean = true` |

### Автоматический вывод типов

Kotlin автоматически определяет тип:

```kotlin
val name = "Kotlin"       // String
val age = 25              // Int
val pi = 3.14159          // Double
val isActive = true       // Boolean
```

### Константы

```kotlin
const val MAX_SIZE = 1000          // const — compile-time constant
val APP_NAME = "MyApp"             // val — runtime constant
```

> `const` можно использовать только в top-level объявлениях или в `object`.

### Строки

```kotlin
val name = "Kotlin"
val greeting = "Hello, $name!"           // строковая интерполяция
val multiLine = """
    Первая строка
    Вторая строка
    Третья строка
""".trimIndent()
```

### Числовые литералы

```kotlin
val decimal = 123
val hex = 0xFF
val binary = 0b1010
val million = 1_000_000      // подчёркивания для читаемости
val double = 3.14
val float = 3.14f
val exponential = 1.2e10
```

### Преобразование типов

```kotlin
val i: Int = 42
val l: Long = i.toLong()        // Int → Long
val d: Double = i.toDouble()    // Int → Double
val s: String = i.toString()    // Int → String
val back: Int = s.toInt()       // String → Int
```

> Kotlin не делает неявных преобразований числовых типов!
### 🏠 Домашнее задание

1. **val vs var** — создайте по 3 примера использования val и var, объясните разницу
2. **Все типы** — объявите переменную каждого примитивного типа
3. **Строковая интерполяция** — создайте строку с вставкой переменных через `$` и `${}`
4. **Константы** — создайте const val и val константы, объясните разницу

📤 **Формат сдачи**: Файл `Types.kt` с кодом.

LESSON,
        ],
        [
            'title' => '1.3 Операторы',
            'slug' => 'kotlin-1-3-operatory',
            'type' => 'text',
            'sort_order' => 2,
            'content' => <<<'LESSON'
## Операторы

### Арифметические

```kotlin
val a = 10
val b = 3

println(a + b)    // 13 — сложение
println(a - b)    // 7  — вычитание
println(a * b)    // 30 — умножение
println(a / b)    // 3  — целочисленное деление
println(a % b)    // 1  — остаток от деления
```

### Сравнения

```kotlin
val x = 5

println(x == 5)    // true  — равно
println(x != 3)    // true  — не равно
println(x > 3)     // true  — больше
println(x < 10)    // true  — меньше
println(x >= 5)    // true  — больше или равно
println(x <= 4)    // false — меньше или равно
```

### Логические

```kotlin
val a = true
val b = false

println(a && b)    // false — И
println(a || b)    // true  — ИЛИ
println(!a)        // false — НЕ
```

### Присваивания

```kotlin
var x = 10
x += 5     // x = x + 5  = 15
x -= 3     // x = x - 3  = 12
x *= 2     // x = x * 2  = 24
x /= 4     // x = x / 4  = 6
x %= 4     // x = x % 4  = 2
```

### Инкремент и декремент

```kotlin
var i = 5
i++        // i = 6 (постинкремент)
++i        // i = 7 (преинкремент)
i--        // i = 6 (постдекремент)
--i        // i = 5 (предекремент)
```

### Диапазоны (Ranges)

```kotlin
// Операор .. создаёт диапазон
val range1 = 1..10          // 1, 2, 3, ..., 10
val range2 = 1 until 10     // 1, 2, ..., 9 (без 10)
val range3 = 10 downTo 1    // 10, 9, 8, ..., 1
val range4 = 1..10 step 2   // 1, 3, 5, 7, 9

// Проверка вхождения
println(5 in range1)        // true
println(11 in range1)       // false

// Цикл с диапазоном
for (i in 1..5) {
    println(i)
}
```

### `in` для проверки типов

```kotlin
val obj: Any = "Hello"

if (obj is String) {
    println(obj.length)     // smart cast: obj автоматически становится String
}

if (obj !is Int) {
    println("Not an Int")
}
```

### Деструктурированные объявления

```kotlin
val (name, age) = Pair("Alice", 25)
println("$name, $age")     // Alice, 25

// В цикле
val pairs = listOf(Pair("a", 1), Pair("b", 2))
for ((letter, number) in pairs) {
    println("$letter = $number")
}
```
### 🏠 Домашнее задание

1. **Арифметика** — напишите программу-калькулятор с базовыми операциями
2. **Диапазоны** — создайте несколько диапазонов (1..10, 10 downTo 1, 1 until 10 step 2)
3. **Деструктуризация** — создайте Pair и разложите его на переменные
4. **in оператор** — проверьте вхождение числа в диапазон

📤 **Формат сдачи**: Файл `Operators.kt` с кодом.

LESSON,
        ],

        // ===================== MODULE 2: УПРАВЛЕНИЕ ПОТОКОМ =====================
        [
            'title' => '2.1 Условные конструкции',
            'slug' => 'kotlin-2-1-usloviya',
            'type' => 'text',
            'sort_order' => 3,
            'content' => <<<'LESSON'
## Условные конструкции

### if / else if / else

```kotlin
val age = 20

if (age < 18) {
    println("Несовершеннолетний")
} else if (age < 65) {
    println("Взрослый")
} else {
    println("Пенсионер")
}
```

### if как выражение

В Kotlin `if` — это выражение, которое возвращает значение:

```kotlin
val age = 20
val status = if (age >= 18) "Взрослый" else "Несовершеннолетний"
println(status)
```

### when (аналог switch)

```kotlin
val day = "MONDAY"

when (day) {
    "MONDAY", "TUESDAY", "WEDNESDAY", "THURSDAY", "FRIDAY" -> println("Рабочий день")
    "SATURDAY", "SUNDAY" -> println("Выходной")
    else -> println("Неизвестный день")
}
```

### when как выражение

```kotlin
val day = "MONDAY"
val type = when (day) {
    "MONDAY", "TUESDAY", "WEDNESDAY", "THURSDAY", "FRIDAY" -> "Рабочий"
    "SATURDAY", "SUNDAY" -> "Выходной"
    else -> "Неизвестно"
}
```

### when с произвольными условиями

```kotlin
val x = 15

when {
    x < 0 -> println("Отрицательное")
    x == 0 -> println("Ноль")
    x in 1..9 -> println("Однозначное")
    x in 10..99 -> println("Двухзначное")
    else -> println("Трёхзначное и более")
}
```

### when с проверкой типа

```kotlin
val obj: Any = "Hello"

when (obj) {
    is String -> println("String: ${obj.length}")    // smart cast
    is Int -> println("Int: ${obj}")
    is Boolean -> println("Boolean: ${obj}")
    else -> println("Unknown type")
}
```

### Тернарный оператор (нет)

В Kotlin нет тернарного оператора. Используйте `if` как выражение:

```kotlin
// Вместо: val result = condition ? a : b
val result = if (condition) a else b
```
### 🏠 Домашнее задание

1. **if как выражение** — перепишите if/else, возвращая значение в переменную
2. **when** — используйте when для определения типа дня недели
3. **when с условиями** — определите диапазон числа (отрицательное, 0, 1-9, 10-99, 100+)
4. **Smart cast** — используйте when с is для проверки типа

📤 **Формат сдачи**: Файл `Conditions.kt` с кодом.

LESSON,
        ],
        [
            'title' => '2.2 Циклы',
            'slug' => 'kotlin-2-2-cikly',
            'type' => 'text',
            'sort_order' => 4,
            'content' => <<<'LESSON'
## Циклы

### for

```kotlin
// По диапазону
for (i in 1..10) {
    print("$i ")
}
// 1 2 3 4 5 6 7 8 9 10

// С шагом
for (i in 0..20 step 4) {
    print("$i ")
}
// 0 4 8 12 16 20

// Until (без верхней границы)
for (i in 0 until 5) {
    print("$i ")
}
// 0 1 2 3 4

// В обратном порядке
for (i in 10 downTo 1) {
    print("$i ")
}
// 10 9 8 7 6 5 4 3 2 1
```

### for с коллекциями

```kotlin
val names = listOf("Alice", "Bob", "Charlie")

for (name in names) {
    println(name)
}

// С индексом
for ((index, name) in names.withIndex()) {
    println("$index: $name")
}
```

### while

```kotlin
var i = 0
while (i < 10) {
    print("$i ")
    i++
}
// 0 1 2 3 4 5 6 7 8 9
```

### do-while

```kotlin
var i = 0
do {
    print("$i ")
    i++
} while (i < 10)
// 0 1 2 3 4 5 6 7 8 9
```

### break и continue

```kotlin
// break — выход из цикла
for (i in 1..100) {
    if (i == 5) break
    print("$i ")
}
// 1 2 3 4

// continue — пропуск итерации
for (i in 1..10) {
    if (i % 2 == 0) continue
    print("$i ")
}
// 1 3 5 7 9
```

### Метки (Labels)

Для вложенных циклов:

```kotlin
outer@ for (i in 1..5) {
    for (j in 1..5) {
        if (j == 3) continue@outer
        print("($i,$j) ")
    }
    println()
}
// (1,1) (1,2) (2,1) (2,2) (3,1) (3,2) (4,1) (4,2) (5,1) (5,2)
```

### filter и map (альтернатива циклам)

```kotlin
val numbers = listOf(1, 2, 3, 4, 5, 6, 7, 8, 9, 10)

// Только чётные
val evens = numbers.filter { it % 2 == 0 }
println(evens)   // [2, 4, 6, 8, 10]

// Удвоить каждое
val doubled = numbers.map { it * 2 }
println(doubled)  // [2, 4, 6, 8, 10, 12, 14, 16, 18, 20]

// Сумма чётных
val sumOfEvens = numbers.filter { it % 2 == 0 }.sum()
println(sumOfEvens)  // 30
```
### 🏠 Домашнее задание

1. **Циклы** — выведите таблицу умножения используя for
2. **Метки** — используйте continue@label для вложенных циклов
3. **withIndex** — выведите список с индексами используя for + withIndex
4. **filter/map** — решите задачу: из списка чисел оставить чётные и удвоить их

📤 **Формат сдачи**: Файл `Loops.kt` с кодом.

LESSON,
        ],

        // ===================== MODULE 3: ФУНКЦИИ =====================
        [
            'title' => '3.1 Объявление функций',
            'slug' => 'kotlin-3-1-funkcii',
            'type' => 'text',
            'sort_order' => 5,
            'content' => <<<'LESSON'
## Объявление функций

### Базовый синтаксис

```kotlin
fun greet(name: String): String {
    return "Hello, $name!"
}

// Сокращённая форма (одно выражение)
fun greet(name: String): String = "Hello, $name!"

// Автоматический вывод типа
fun greet(name: String) = "Hello, $name!"
```

### Параметры по умолчанию

```kotlin
fun greet(name: String, greeting: String = "Hello"): String {
    return "$greeting, $name!"
}

println(greet("Alice"))                    // Hello, Alice!
println(greet("Alice", "Hi"))             // Hi, Alice!
println(greet("Alice", greeting = "Hey")) // Hey, Alice!
```

### Именованные аргументы

```kotlin
fun createUser(name: String, age: Int, email: String) {
    println("$name, $age, $email")
}

// Можно передавать в любом порядке:
createUser(email = "alice@mail.com", name = "Alice", age = 25)
```

### Вариативные аргументы (vararg)

```kotlin
fun sum(vararg numbers: Int): Int {
    return numbers.sum()
}

println(sum(1, 2, 3))         // 6
println(sum(1, 2, 3, 4, 5))   // 15

// spread-оператор *
val arr = intArrayOf(1, 2, 3)
println(sum(*arr))             // 6
```

### Возврат значения

```kotlin
// Unit — аналог void
fun printHello() {
    println("Hello")
}

// Nothing — функция никогда не возвращает управление
fun throwException(message: String): Nothing {
    throw IllegalArgumentException(message)
}
```

### Tail-recursive функции

```kotlin
tailrec fun factorial(n: Int, accumulator: Int = 1): Int {
    return if (n <= 1) accumulator
    else factorial(n - 1, n * accumulator)
}

println(factorial(5))    // 120
```

> `tailrec` гарантирует оптимизацию хвостовой рекурсии (TRO) — циклом.
### 🏠 Домашнее задание

1. **Единое выражение** — напишите 3 функции с `=` синтаксисом
2. **Параметры по умолчанию** — создайте функцию greet с параметром greeting по умолчанию
3. **Именованные аргументы** — вызовите функцию, меняя порядок аргументов
4. **vararg** — создайте функцию sum, принимающую любое количество чисел

📤 **Формат сдачи**: Файл `Functions.kt` с кодом.

LESSON,
        ],
        [
            'title' => '3.2 Функции расширения',
            'slug' => 'kotlin-3-2-extension',
            'type' => 'text',
            'sort_order' => 6,
            'content' => <<<'LESSON'
## Функции расширения

### Что такое extension-функции

Extension-функции позволяют "добавлять" методы к существующим классам без наследования:

```kotlin
fun String.isEmail(): Boolean {
    return this.contains("@") && this.contains(".")
}

val email = "user@example.com"
println(email.isEmail())    // true

val notEmail = "hello"
println(notEmail.isEmail()) // false
```

### Синтаксис

```kotlin
fun ТипРасширения.имяФункции(параметры): ТипВозврата {
    // `this` — объект, к которому вызвана функция
}
```

### Примеры

```kotlin
// Расширение для Int
fun Int.isEven(): Boolean = this % 2 == 0
fun Int.factorial(): Long {
    var result = 1L
    for (i in 2..this) result *= i
    return result
}

println(5.isEven())      // false
println(5.factorial())   // 120

// Расширение для List
fun <T> List<T>.secondOrNull(): T? {
    return if (this.size >= 2) this[1] else null
}

val list = listOf(1, 2, 3)
println(list.secondOrNull())  // 2

val single = listOf(1)
println(single.secondOrNull())  // null

// Расширение для MutableMap
fun <K, V> MutableMap<K, V>.swap(key1: K, key2: K) {
    val temp = this[key1]
    this[key1] = this[key2]
    this[key2] = temp
}
```

### Инфиксные функции

Функции с одним параметром можно вызывать без точки и скобок:

```kotlin
infix fun Int.power(exponent: Int): Long {
    var result = 1L
    repeat(exponent) { result *= this }
    return result
}

// Все вызовы эквивалентны:
println(2 power 10)         // 1024
println(2.power(10))        // 1024
```

### Операторы расширения

```kotlin
operator fun String.times(n: Int): String {
    return this.repeat(n)
}

println("Ha" * 3)    // HaHaHa
```
### 🏠 Домашнее задание

1. **String расширение** — добавьте метод `isEmail()` для String
2. **Int расширение** — добавьте метод `isEven()` и `factorial()` для Int
3. **Infix функция** — создайте infix функцию `power` для Int
4. **Оператор** — перегрузите оператор `*` для String (повторение строки)

📤 **Формат сдачи**: Файл `Extensions.kt` с кодом.

LESSON,
        ],

        // ===================== MODULE 4: NULL SAFETY =====================
        [
            'title' => '4.1 Null-safety в Kotlin',
            'slug' => 'kotlin-4-1-null-safety',
            'type' => 'text',
            'sort_order' => 7,
            'content' => <<<'LESSON'
## Null-safety в Kotlin

### Проблема null в Java

В Java любой объект может быть `null`, что приводит к `NullPointerException` — самой частой ошибке в Android.

Kotlin решает эту проблему на уровне типов.

### Nullable и Non-nullable типы

```kotlin
val name: String = "Kotlin"       // не может быть null
val nullable: String? = null      // может быть null

// name = null    // ОШИБКА КОМПИЛЯЦИИ!
nullable = null   // OK
```

### Безопасные вызовы (?.)

```kotlin
val name: String? = "Kotlin"

println(name?.length)     // 6
println(name?.uppercase()) // KOTLIN

val nullName: String? = null
println(nullName?.length)  // null (без NullPointerException!)
```

### Элвис-оператор (?:)

Возвращает левую часть, если она не null, иначе правую:

```kotlin
val name: String? = null
val length = name?.length ?: 0
println(length)   // 0

val nonNull: String? = "Kotlin"
val len = nonNull?.length ?: -1
println(len)      // 6
```

### Оператор !! (non-null assertion)

Если вы уверены, что значение не null:

```kotlin
val name: String? = "Kotlin"
println(name!!.length)   // 6

val nullName: String? = null
// println(nullName!!.length)   // NullPointerException!
```

> Избегайте `!!` — это обход системы null-safety.

### Безопасное приведение типов (as?)

```kotlin
val obj: Any = "Hello"

val str: String? = obj as? String     // "Hello"
val num: Int? = obj as? Int           // null (без ClassCastException)
```

### Безопасный доступ к свойствам

```kotlin
data class Address(val city: String?)
data class User(val name: String, val address: Address?)

val user: User? = User("Alice", Address("Baku"))

// Безопасный доступ к вложенным свойствам
val city = user?.address?.city
println(city)   // Baku

// С elvis-оператором
val cityOrDefault = user?.address?.city ?: "Unknown"
println(cityOrDefault)   // Baku
```

### let для nullable

```kotlin
val name: String? = "Kotlin"

// Безопасно работаем с не-null значением
name?.let {
    println("Name length: ${it.length}")
    println("Name uppercase: ${it.uppercase()}")
}
```

### run для nullable

```kotlin
val config: Map<String, String>? = mapOf("host" to "localhost", "port" to "8080")

config?.run {
    println("Host: ${this["host"]}")
    println("Port: ${this["port"]}")
}
```
### 🏠 Домашнее задание

1. **Nullable** — объявите nullable String? и попробуйте разные способы безопасного доступа
2. **Элвис-оператор** — используйте `?:` для значения по умолчанию
3. **let** — используйте `?.let {}` для выполнения кода только с не-null значением
4. **Безопасное приведение** — используйте `as?` для безопасного приведения типа

📤 **Формат сдачи**: Файл `NullSafety.kt` с кодом.

LESSON,
        ],

        // ===================== MODULE 5: ООП =====================
        [
            'title' => '5.1 Классы и конструкторы',
            'slug' => 'kotlin-5-1-klassy',
            'type' => 'text',
            'sort_order' => 8,
            'content' => <<<'LESSON'
## Классы и конструкторы

### Базовый класс

```kotlin
class Person {
    var name: String = ""
    var age: Int = 0

    fun greet() {
        println("Привет, я $name, мне $age лет")
    }
}

val person = Person()
person.name = "Alice"
person.age = 25
person.greet()
```

### Первичный конструктор

```kotlin
class Person(val name: String, var age: Int)

val person = Person("Alice", 25)
println(person.name)   // Alice
println(person.age)    // 25
person.age = 26        // OK (var)
// person.name = "Bob" // ОШИБКА (val)
```

### Блок инициализации

```kotlin
class Person(val name: String, var age: Int) {
    init {
        require(age >= 0) { "Возраст не может быть отрицательным" }
        println("Создан человек: $name, $age лет")
    }
}

val person = Person("Alice", 25)
```

### Вторичные конструкторы

```kotlin
class Person(val name: String, var age: Int) {
    var email: String = ""

    constructor(name: String, age: Int, email: String) : this(name, age) {
        this.email = email
    }

    override fun toString() = "Person(name=$name, age=$age, email=$email)"
}

val p1 = Person("Alice", 25)
val p2 = Person("Bob", 30, "bob@mail.com")
```

### Getters и Setters

```kotlin
class Rectangle(val width: Double, val height: Double) {
    val area: Double
        get() = width * height

    var perimeter: Double = 0.0
        get() = 2 * (width + height)
        private set
}

val rect = Rectangle(4.0, 5.0)
println(rect.area)       // 20.0
println(rect.perimeter)  // 18.0
```

### Построители (Build-паттерн)

```kotlin
class User private constructor(
    val name: String,
    val age: Int,
    val email: String?
) {
    class Builder {
        var name: String = ""
        var age: Int = 0
        var email: String? = null

        fun name(name: String) = apply { this.name = name }
        fun age(age: Int) = apply { this.age = age }
        fun email(email: String?) = apply { this.email = email }
        fun build() = User(name, age, email)
    }
}

val user = User.Builder()
    .name("Alice")
    .age(25)
    .email("alice@mail.com")
    .build()
```
### 🏠 Домашнее задание

1. **Класс Person** — создайте класс с primary constructor и полями name, age
2. **init блок** — добавьте блок инициализации с проверкой возраста
3. **Вторичный конструктор** — добавьте конструктор с email параметром
4. **Getter/Setter** — создайте кастомный геттер для вычисляемого свойства

📤 **Формат сдачи**: Файл `Classes.kt` с кодом.

LESSON,
        ],
        [
            'title' => '5.2 Наследование и интерфейсы',
            'slug' => 'kotlin-5-2-nasledovanie',
            'type' => 'text',
            'sort_order' => 9,
            'content' => <<<'LESSON'
## Наследование и интерфейсы

### Открытый класс (open)

В Kotlin классы закрыты (final) по умолчанию. Для наследования нужен модификатор `open`:

```kotlin
open class Animal(val name: String) {
    open fun speak() {
        println("$name издаёт звук")
    }
}

class Dog(name: String, val breed: String) : Animal(name) {
    override fun speak() {
        println("$name лает: Гав!")
    }
}

val dog = Dog("Шарик", "Доберман")
dog.speak()   // Шарик лает: Гав!
```

### Абстрактные классы

```kotlin
abstract class Shape {
    abstract fun area(): Double
    abstract fun perimeter(): Double

    fun display() {
        println("Площадь: ${area()}, периметр: ${perimeter()}")
    }
}

class Circle(val radius: Double) : Shape() {
    override fun area() = Math.PI * radius * radius
    override fun perimeter() = 2 * Math.PI * radius
}

class Rectangle(val width: Double, val height: Double) : Shape() {
    override fun area() = width * height
    override fun perimeter() = 2 * (width + height)
}

val shapes: List<Shape> = listOf(Circle(5.0), Rectangle(4.0, 6.0))
shapes.forEach { it.display() }
```

### Интерфейсы

```kotlin
interface Drawable {
    fun draw()           // абстрактный метод
    val color: String    // свойство (может иметь backing field)

    fun describe() {     // метод с реализацией (по умолчанию)
        println("Рисую $color фигуру")
    }
}

interface Resizable {
    fun resize(factor: Double)
}

class ColoredCircle(val radius: Double, override val color: String) :
    Drawable, Resizable {

    override fun draw() {
        println("Рисуем $color круг радиуса $radius")
    }

    override fun resize(factor: Double) {
        println("Изменяем радиус на $factor")
    }
}
```

### Множественная реализация интерфейсов

```kotlin
interface Printable {
    fun print()
}

interface Loggable {
    fun log()
}

class Report(val title: String) : Printable, Loggable {
    override fun print() = println("Печать: $title")
    override fun log() = println("Лог: $title")
}
```

### Перегрузка операторов

```kotlin
data class Point(val x: Int, val y: Int) {
    operator fun plus(other: Point) = Point(x + other.x, y + other.y)
    operator fun times(factor: Int) = Point(x * factor, y * factor)
}

val p1 = Point(1, 2)
val p2 = Point(3, 4)

println(p1 + p2)    // Point(x=4, y=6)
println(p1 * 3)     // Point(x=3, y=6)
```
### 🏠 Домашнее задание

1. **Открытые классы** — создайте open class Animal и класс Dog наследник
2. **Абстрактный класс** — создайте abstract class Shape с абстрактным методом area()
3. **Интерфейсы** — создайте интерфейсы Drawable и Movable, реализуйте их в одном классе
4. **Перегрузка операторов** — перегрузите plus для класса Point

📤 **Формат сдачи**: Файл `OOP.kt` с кодом.

LESSON,
        ],
        [
            'title' => '5.3 Data-классы, sealed-классы, object',
            'slug' => 'kotlin-5-3-special-classes',
            'type' => 'text',
            'sort_order' => 10,
            'content' => <<<'LESSON'
## Data-классы, sealed-классы, object

### Data-классы

```kotlin
data class User(val name: String, val age: Int, val email: String)

val user1 = User("Alice", 25, "alice@mail.com")
val user2 = User("Alice", 25, "alice@mail.com")

println(user1)                       // User(name=Alice, age=25, email=alice@mail.com)
println(user1 == user2)              // true (автоматическое сравнение)
println(user1.copy(age = 26))        // User(name=Alice, age=26, email=alice@mail.com)
println(user1.component1())          // Alice

val (name, age, email) = user1      // деструктурирование
println("$name, $age, $email")       // Alice, 25, alice@mail.com
```

### Data-классы автоматически генерируют:

- `toString()`
- `equals()` / `hashCode()`
- `copy()`
- `componentN()` функции (для деструктурирования)

### Sealed-классы

Ограничивают иерархию наследования:

```kotlin
sealed class Result {
    data class Success(val data: String) : Result()
    data class Error(val message: String) : Result()
    object Loading : Result()
}

fun handleResult(result: Result) = when (result) {
    is Result.Success -> println("Данные: ${result.data}")
    is Result.Error -> println("Ошибка: ${result.message}")
    is Result.Loading -> println("Загрузка...")
    // не нужен else — компилятор знает все варианты
}
```

### Sealed-интерфейсы (Kotlin 1.5+)

```kotlin
sealed interface ApiResponse<out T> {
    data class Success<T>(val data: T) : ApiResponse<T>
    data class Error(val code: Int, val message: String) : ApiResponse<Nothing>
}
```

### Object-выражения (анонимные классы)

```kotlin
interface ClickListener {
    fun onClick(position: Int)
}

val listener = object : ClickListener {
    override fun onClick(position: Int) {
        println("Clicked at $position")
    }
}
```

### Object-одиночки (Singletons)

```kotlin
object Database {
    private val connections = mutableListOf<String>()

    fun connect(url: String) {
        connections.add(url)
        println("Подключено к $url")
    }

    fun disconnectAll() {
        connections.clear()
        println("Все соединения закрыты")
    }
}

Database.connect("jdbc:mysql://localhost/mydb")
Database.connect("jdbc:postgresql://localhost/mydb")
Database.disconnectAll()
```

### Компаньон-объекты (companion object)

```kotlin
class User private constructor(val name: String) {
    companion object {
        fun create(name: String): User {
            println("Создаём пользователя $name")
            return User(name)
        }
    }
}

val user = User.create("Alice")
```

### Companion object как фабрика

```kotlin
sealed class Color(val hex: String) {
    data object Red : Color("#FF0000")
    data object Green : Color("#00FF00")
    data object Blue : Color("#0000FF")

    companion object {
        fun fromName(name: String): Color = when (name.lowercase()) {
            "red" -> Red
            "green" -> Green
            "blue" -> Blue
            else -> throw IllegalArgumentException("Unknown color: $name")
        }
    }
}

val color = Color.fromName("red")
println(color)   // Red
```
### 🏠 Домашнее задание

1. **Data class** — создайте data class User с 3-4 полями, используйте copy() и деструктуризацию
2. **Sealed class** — создайте sealed class Result с Success и Error вариантами
3. **Object** — создайте объект-синглтон Database с методами connect и disconnect
4. **Companion object** — создайте фабричный метод через companion object

📤 **Формат сдачи**: Файл `SpecialClasses.kt` с кодом.

LESSON,
        ],

        // ===================== MODULE 6: КОЛЛЕКЦИИ =====================
        [
            'title' => '6.1 Коллекции: List, Set, Map',
            'slug' => 'kotlin-6-1-kollektsii',
            'type' => 'text',
            'sort_order' => 11,
            'content' => <<<'LESSON'
## Коллекции: List, Set, Map

### Immutable коллекции (по умолчанию)

```kotlin
// List — упорядоченная коллекция с дубликатами
val numbers = listOf(1, 2, 3, 4, 5)
println(numbers[0])       // 1
println(numbers.size)     // 5
println(numbers.first())  // 1
println(numbers.last())   // 5
println(numbers.contains(3)) // true

// Set — уникальные элементы, без порядка
val unique = setOf(1, 2, 2, 3, 3)
println(unique)           // [1, 2, 3]
println(unique.size)      // 3

// Map — ключ-значение
val scores = mapOf("Alice" to 95, "Bob" to 87, "Charlie" to 92)
println(scores["Alice"])       // 95
println(scores.getOrDefault("Dave", 0)) // 0
println(scores.keys)          // [Alice, Bob, Charlie]
println(scores.values)        // [95, 87, 92]
```

### Mutable коллекции

```kotlin
// MutableList
val mutableList = mutableListOf(1, 2, 3)
mutableList.add(4)           // добавить
mutableList.remove(2)        // удалить по значению
mutableList.addAll(listOf(5, 6))  // добавить коллекцию

// MutableSet
val mutableSet = mutableSetOf(1, 2, 3)
mutableSet.add(4)
mutableSet.add(2)           // дубликат игнорируется

// MutableMap
val mutableMap = mutableMapOf("a" to 1, "b" to 2)
mutableMap["c"] = 3          // добавить
mutableMap.remove("a")       // удалить
mutableMap += "d" to 4       // оператор плюс
```

### Создание пустых коллекций

```kotlin
val emptyList = emptyList<String>()
val emptySet = emptySet<Int>()
val emptyMap = emptyMap<String, Int>()

val emptyMutableList = mutableListOf<String>()
val emptyMutableSet = mutableSetOf<Int>()
val emptyMutableMap = mutableMapOf<String, Int>()
```

### Функции-расширения для коллекций

```kotlin
val numbers = listOf(1, 2, 3, 4, 5, 6, 7, 8, 9, 10)

// Фильтрация
val evens = numbers.filter { it % 2 == 0 }          // [2, 4, 6, 8, 10]
val odds = numbers.filterNot { it % 2 == 0 }         // [1, 3, 5, 7, 9]

// Преобразование
val doubled = numbers.map { it * 2 }                  // [2, 4, ..., 20]
val strings = numbers.map { "Num: $it" }             // ["Num: 1", ...]

// Сортировка
val sorted = numbers.sorted()                          // [1, 2, ..., 10]
val desc = numbers.sortedDescending()                  // [10, 9, ..., 1]
val shuffled = numbers.shuffled()                      // случайный порядок

// Агрегация
val sum = numbers.sum()                                // 55
val avg = numbers.average()                            // 5.5
val max = numbers.max()                                // 10
val min = numbers.min()                                // 1
val count = numbers.count { it > 5 }                   // 5

// Поиск
val first = numbers.first()                            // 1
val last = numbers.last()                              // 10
val found = numbers.find { it > 5 }                    // 6
val exists = numbers.any { it > 5 }                    // true
val all = numbers.all { it > 0 }                       // true
val none = numbers.none { it > 10 }                    // true
```

### Цепочки операций

```kotlin
val result = numbers
    .filter { it % 2 == 0 }     // чётные
    .map { it * it }             // квадраты
    .sorted()                    // сортировка
    .take(3)                     // первые 3
    .toList()                    // в список
// [4, 16, 36]
```

### groupBy и partition

```kotlin
val words = listOf("apple", "banana", "cherry", "apricot", "blueberry")

val byFirstLetter = words.groupBy { it.first() }
// {a=[apple, apricot], b=[banana, blueberry], c=[cherry]}

val (startsA, others) = words.partition { it.startsWith("a") }
// startsA = [apple, apricot], others = [banana, cherry, blueberry]
```

### Запаковка и распаковка (zip, unzip)

```kotlin
val names = listOf("Alice", "Bob", "Charlie")
val ages = listOf(25, 30, 35)

val pairs = names.zip(ages)
// [(Alice, 25), (Bob, 30), (Charlie, 35)]

val (unpackedNames, unpackedAges) = pairs.unzip()
// unpackedNames = [Alice, Bob, Charlie]
// unpackedAges = [25, 30, 35]
```

### fold и reduce

```kotlin
val numbers = listOf(1, 2, 3, 4, 5)

// reduce — свёртка без начального значения
val sum = numbers.reduce { acc, i -> acc + i }   // 15

// fold — свёртка с начальным значением
val product = numbers.fold(1) { acc, i -> acc * i }  // 120

// joinToString
val str = numbers.joinToString(", ", "[", "]")
println(str)   // [1, 2, 3, 4, 5]
```
### 🏠 Домашнее задание

1. **Список студентов** — создайте список и примените filter, map, sorted
2. **Группировка** — сгруппируйте слова по первой букве используя groupBy
3. **Частота слов** — посчитайте частоту каждого слова в тексте
4. **fold/reduce** — найдите произведение всех чисел в списке через fold

📤 **Формат сдачи**: Файл `Collections.kt` с кодом.

LESSON,
        ],

        // ===================== MODULE 7: ФУНКЦИОНАЛЬНОЕ ПРОГРАММИРОВАНИЕ =====================
        [
            'title' => '7.1 Лямбды и функции высшего порядка',
            'slug' => 'kotlin-7-1-lambdy',
            'type' => 'text',
            'sort_order' => 12,
            'content' => <<<'LESSON'
## Лямбды и функции высшего порядка

### Лямбда-выражения

```kotlin
// Синтаксис: { параметры -> тело }

val sum = { a: Int, b: Int -> a + b }
println(sum(2, 3))    // 5

// Однострочная лямбда
val isEven = { x: Int -> x % 2 == 0 }
println(isEven(4))    // true

// Лямбда с несколькими выражениями
val complex = { x: Int ->
    val doubled = x * 2
    val result = doubled + 10
    result
}
println(complex(5))   // 20
```

### it — неявный параметр

```kotlin
val numbers = listOf(1, 2, 3, 4, 5)

// Если лямбда принимает один параметр, можно использовать `it`
val evens = numbers.filter { it % 2 == 0 }
val doubled = numbers.map { it * 2 }
```

### Функции высшего порядка

Функция, которая принимает функцию как параметр или возвращает функцию:

```kotlin
// Принимает функцию как параметр
fun applyOperation(a: Int, b: Int, operation: (Int, Int) -> Int): Int {
    return operation(a, b)
}

val result = applyOperation(5, 3) { a, b -> a + b }
println(result)    // 8

// Возвращает функцию
fun createMultiplier(factor: Int): (Int) -> Int {
    return { number -> number * factor }
}

val triple = createMultiplier(3)
println(triple(5))    // 15
```

### Стандартные функции высшего порядка

```kotlin
val numbers = listOf(1, 2, 3, 4, 5)

// filter — оставить элементы, соответствующие условию
numbers.filter { it > 3 }        // [4, 5]

// map — преобразовать каждый элемент
numbers.map { it * it }          // [1, 4, 9, 16, 25]

// flatMap — развернуть вложенные коллекции
val nested = listOf(listOf(1, 2), listOf(3, 4))
nested.flatMap { it }            // [1, 2, 3, 4]

// forEach — выполнить действие для каждого
numbers.forEach { println(it) }

// onEach — выполнить действие и вернуть исходную коллекцию
numbers.onEach { println(it) }   // возвращает numbers

// also — то же, что onEach
numbers.also { println("Все числа: $it") }

// mapNotNull — преобразовать и убрать null
val strings = listOf("1", "2", "abc", "4")
strings.mapNotNull { it.toIntOrNull() }   // [1, 2, 4]

// associate — создать Map
val pairs = listOf("Alice" to 25, "Bob" to 30)
val map = pairs.toMap()
```

### Scope-функции: let, run, with, apply, also

```kotlin
// let — доступ к `it`, возвращает результат лямбды
val length = "Hello".let {
    println("Длина: ${it.length}")
    it.length   // возвращаемое значение
}

// run — доступ к `this`, возвращает результат лямбды
val result = "Hello".run {
    println("Строка: $this")
    this.length
}

// with — как run, но без объекта-приёмника
val sb = StringBuilder()
with(sb) {
    append("Hello")
    append(", ")
    append("World")
}
println(sb.toString())   // Hello, World

// apply — доступ к `this`, возвращает объект
val user = User("Alice", 25).apply {
    email = "alice@mail.com"
}

// also — доступ к `it`, возвращает объект
val numbers = mutableListOf(1, 2, 3).also {
    println("Исходный список: $it")
    it.add(4)
}
```

### Когда что использовать

| Функция | `this`/`it` | Возвращает | Когда использовать |
|---------|-------------|------------|---------------------|
| `let` | `it` | результат лямбды | nullable-цепочки, transformations |
| `run` | `this` | результат лямбды | вычисления на объекте |
| `with` | `this` | результат лямбды | несколько вызовов к объекту |
| `apply` | `this` | объект | конфигурация объекта |
| `also` | `it` | объект | side-эффекты, логирование |
### 🏠 Домашнее задание

1. **Лямбды** — создайте несколько лямбда-выражений и присвойте их переменным
2. **Функция высшего порядка** — создайте функцию, принимающую другую функцию как параметр
3. **Scope-функции** — повторите пример с apply, let, run, also и объясните разницу
4. **it** — используйте неявный параметр it в лямбда-выражениях

📤 **Формат сдачи**: Файл `Lambdas.kt` с кодом.

LESSON,
        ],

        // ===================== MODULE 8: КОРУТИНЫ =====================
        [
            'title' => '8.1 Основы корутин',
            'slug' => 'kotlin-8-1-korutiny',
            'type' => 'text',
            'sort_order' => 13,
            'content' => <<<'LESSON'
## Основы корутин

### Что такое корутины

Корутины — механизм асинхронного программирования в Kotlin. Они позволяют писать асинхронный код в синхронном стиле.

### Зачем нужны

- Асинхронные запросы к сети
- Работа с базой данных
- Фоновые вычисления
- Параллельная обработка

### Запуск корутины

```kotlin
import kotlinx.coroutines.*

fun main() = runBlocking {
    // Запуск корутины
    launch {
        delay(1000)
        println("Мир!")
    }
    println("Привет, ")
    delay(2000)
}
// Вывод: Привет,  (через 0ms) → Мир! (через 1000ms)
```

### suspend функции

```kotlin
suspend fun fetchUser(): String {
    delay(1000)  // имитация сетевого запроса
    return "Alice"
}

fun main() = runBlocking {
    val user = fetchUser()
    println("Пользователь: $user")
}
```

### launch vs async

```kotlin
fun main() = runBlocking {
    // launch — запуск задачи без результата
    val job = launch {
        delay(1000)
        println("Фоновая задача")
    }
    job.join()  // ждём завершения

    // async — запуск задачи с результатом
    val deferred = async {
        delay(1000)
        42
    }
    val result = deferred.await()  // ждём результат
    println("Результат: $result")
}
```

### Параллельные вычисления

```kotlin
suspend fun fetchUser(): String {
    delay(1000)
    return "Alice"
}

suspend fun fetchScore(): Int {
    delay(1500)
    return 95
}

fun main() = runBlocking {
    // Параллельно
    val user = async { fetchUser() }
    val score = async { fetchScore() }

    println("Пользователь: ${user.await()}, Оценка: ${score.await()}")
    // Общее время: ~1.5 секунды
}
```

### Обработка ошибок

```kotlin
fun main() = runBlocking {
    val handler = CoroutineExceptionHandler { _, exception ->
        println("Ошибка: ${exception.message}")
    }

    launch(handler) {
        throw RuntimeException("Что-то пошло не так")
    }

    delay(1000)
}
```

### CoroutineScope и отмена

```kotlin
fun main() = runBlocking {
    val job = launch {
        repeat(1000) { i ->
            println("Работа: $i")
            delay(500)
        }
    }

    delay(1500)
    job.cancel()    // отмена корутины
    job.join()
    println("Отменено")
}
```

### withContext для переключения контекста

```kotlin
import kotlinx.coroutines.*

suspend fun processData(): String = withContext(Dispatchers.IO) {
    // Работа с файлами/сетью
    delay(1000)
    "Данные"
}
```
### 🏠 Домашнее задание

1. **Первая корутина** — напишите корутину с launch и delay
2. **async/await** — выполните два параллельных запроса через async
3. **Отмена** — создайте корутину и отмените её через cancel
4. **withContext** — переключите контекст на Dispatchers.IO для работы с файлами

📤 **Формат сдачи**: Файл `Coroutines.kt` с кодом.

LESSON,
        ],

        // ===================== MODULE 9: ДЖЕНИРИКИ =====================
        [
            'title' => '9.1 Дженерики в Kotlin',
            'slug' => 'kotlin-9-1-generics',
            'type' => 'text',
            'sort_order' => 14,
            'content' => <<<'LESSON'
## Дженерики в Kotlin

### Зачем нужны

Дженерики позволяют создавать типобезопасный код, работающий с любым типом:

```kotlin
class Box<T>(val content: T)

val stringBox = Box("Hello")
val intBox = Box(42)
val listBox = listOf(Box(1), Box(2), Box(3))
```

### Ограничения типов (Bounds)

```kotlin
// T должен быть числом или его наследником
fun <T : Number> square(value: T): Double {
    return value.toDouble() * value.toDouble()
}

println(square(5))      // 25.0
println(square(3.14))   // 9.8596
// square("hello")     // ОШИБКА КОМПИЛЯЦИИ

// Дженерик с несколькими ограничениями
fun <T> copyWhenGreater(list: List<T>, threshold: T): List<String>
    where T : CharSequence, T : Comparable<T> {
    return list.filter { it > threshold }.map { it.toString() }
}
```

### Ковариантность (out) и контравариантность (in)

```kotlin
// out (ковариантность) — Producer<out T>
// Можно читать T, но нельзя писать
interface Producer<out T> {
    fun produce(): T
}

// in (контравариантность) — Consumer<in T>
// Можно писать T, но нельзя читать
interface Consumer<in T> {
    fun consume(item: T)
}

// nothing — подтип всех типов
fun <T> emptyList(): List<T> = listOf()
```

### Дженерик-функции

```kotlin
fun <T> List<T>.secondOrNull(): T? {
    return if (this.size >= 2) this[1] else null
}

val numbers = listOf(1, 2, 3)
println(numbers.secondOrNull())   // 2

val empty = emptyList<String>()
println(empty.secondOrNull())     // null
```

### Inline функции с дженериками

```kotlin
inline fun <reified T> Any.isInstanceOf(): Boolean {
    return this is T
}

println("Hello".isInstanceOf<String>())   // true
println(42.isInstanceOf<Int>())           // true
```

> `reified` позволяет использовать тип `T` в runtime.

### Дженерик-классы

```kotlin
class Stack<T> {
    private val elements = mutableListOf<T>()

    fun push(element: T) = elements.add(element)
    fun pop(): T = elements.removeAt(elements.lastIndex)
    fun peek(): T = elements.last()
    fun isEmpty() = elements.isEmpty()
}

val stack = Stack<Int>()
stack.push(1)
stack.push(2)
stack.push(3)
println(stack.pop())   // 3
println(stack.peek())  // 2
```

### Дженерик-интерфейсы

```kotlin
interface Repository<T> {
    fun getById(id: Long): T?
    fun getAll(): List<T>
    fun save(item: T)
    fun delete(id: Long)
}

class UserRepository : Repository<User> {
    private val users = mutableListOf<User>()

    override fun getById(id: Long) = users.find { it.id == id }
    override fun getAll() = users.toList()
    override fun save(item: User) = users.add(item)
    override fun delete(id: Long) = users.removeAll { it.id == id }
}
```
### 🏠 Домашнее задание

1. **Box<T>** — создайте generic-класс Box, который может хранить один элемент
2. **Ограничения** — создайте функцию, принимающую только Number и его наследников
3. **Generic метод** — создайте extension-функцию `secondOrNull()` для List
4. **Variance** — объясните разницу между out и in на примерах

📤 **Формат сдачи**: Файл `Generics.kt` с кодом.

LESSON,
        ],

        // ===================== MODULE 10: ПРОДВИНУТЫЕ ТЕМЫ =====================
        [
            'title' => '10.1 Делегирование свойств',
            'slug' => 'kotlin-10-1-delegirovanie',
            'type' => 'text',
            'sort_order' => 15,
            'content' => <<<'LESSON'
## Делегирование свойств

### by lazy — ленивая инициализация

```kotlin
class Database {
    val connection by lazy {
        println("Создаём подключение...")
        "Connected to DB"
    }
}

val db = Database()
// Подключение ещё не создано
println(db.connection)   // Создаём подключение... → Connected to DB
println(db.connection)   // Connected to DB (без повторного создания)
```

### by observable — отслеживание изменений

```kotlin
import kotlin.properties.Delegates

var name by Delegates.observable("Начало") { property, oldValue, newValue ->
    println("Свойство ${property.name} изменилось: $oldValue → $newValue")
}

name = "Alice"   // Свойство name изменилось: Начало → Alice
name = "Bob"     // Свойство name изменилось: Alice → Bob
```

### by vetoable — валидация значений

```kotlin
import kotlin.properties.Delegates

var age by Delegates.vetoable(0) { _, _, newValue ->
    newValue >= 0   // отклоняем отрицательные значения
}

age = 25     // OK
println(age) // 25
age = -5     // отклонено
println(age) // 25 (не изменилось)
```

### by map — делегирование Map

```kotlin
class User(map: Map<String, Any>) {
    val name: String by map
    val age: Int by map
    val email: String by map
}

val user = User(mapOf(
    "name" to "Alice",
    "age" to 25,
    "email" to "alice@mail.com"
))
println(user.name)    // Alice
```

### Пользовательские делегаты

```kotlin
import kotlin.reflect.KProperty

class Delegate {
    private var value: String = ""

    operator fun getValue(thisRef: Any?, property: KProperty<*>): String {
        println("Получаем значение из ${property.name}")
        return value
    }

    operator fun setValue(thisRef: Any?, property: KProperty<*>, value: String) {
        println("Устанавливаем значение ${property.name} = $value")
        this.value = value
    }
}

var name by Delegate()
name = "Alice"     // Устанавливаем значение name = Alice
println(name)      // Получаем значение из name → Alice
```

### Стандартные делегаты

```kotlin
import kotlin.properties.Delegates

// lazy — вычисляется при первом обращении
val expensiveData by lazy { computeExpensiveData() }

// observable — уведомление об изменении
var counter by Delegates.observable(0) { _, old, new -> println("$old → $new") }

// vetoable — валидация
var score by Delegates.vetoable(0) { _, _, new -> new in 0..100 }

// для nullable — значение по умолчанию null
var nullableName: String? by Delegates.vetoable(null) { _, _, new -> new != null }
```
### 🏠 Домашнее задание

1. **lazy** — используйте делегат lazy для дорогой инициализации
2. **observable** — отслеживайте изменения свойства через Delegates.observable
3. **vetoable** — создайте свойство, которое не принимает отрицательные значения
4. **Свой делегат** — создайте кастомный делегат с getValue и setValue

📤 **Формат сдачи**: Файл `Delegates.kt` с кодом.

LESSON,
        ],
        [
            'title' => '10.2 DSL-построение',
            'slug' => 'kotlin-10-2-dsl',
            'type' => 'text',
            'sort_order' => 16,
            'content' => <<<'LESSON'
## DSL-построение

### Что такое DSL

DSL (Domain Specific Language) — языки, специфичные для предметной области. Kotlin позволяет создавать их с помощью лямбд с receiver.

### Лямбда с receiver

```kotlin
class HTML {
    fun head() {}
    fun body() {}
    override fun toString() = "<html>...</html>"
}

fun html(init: HTML.() -> Unit): HTML {
    val html = HTML()
    html.init()
    return html
}

val page = html {
    head()
    body()
}
```

### Построение HTML-документа

```kotlin
class HTML {
    private val elements = mutableListOf<String>()

    fun head(init: Head.() -> Unit) {
        elements.add(Head().apply(init).toString())
    }

    fun body(init: Body.() -> Unit) {
        elements.add(Body().apply(init).toString())
    }

    override fun toString() = "<html>\n${elements.joinToString("\n")}\n</html>"
}

class Head {
    private val elements = mutableListOf<String>()
    fun title(init: Title.() -> Unit) { elements.add(Title().apply(init).toString()) }
    override fun toString() = "  <head>\n${elements.joinToString("\n")}\n  </head>"
}

class Title {
    private var text = ""
    operator fun String.unaryPlus() { text = this }
    override fun toString() = "    <title>$text</title>"
}

class Body {
    private val elements = mutableListOf<String>()
    fun h1(init: H1.() -> Unit) { elements.add(H1().apply(init).toString()) }
    fun p(init: P.() -> Unit) { elements.add(P().apply(init).toString()) }
    override fun toString() = "  <body>\n${elements.joinToString("\n")}\n  </body>"
}

class H1 {
    private var text = ""
    operator fun String.unaryPlus() { text = this }
    override fun toString() = "    <h1>$text</h1>"
}

class P {
    private var text = ""
    operator fun String.unaryPlus() { text = this }
    override fun toString() = "    <p>$text</p>"
}

// Использование
val html = html {
    head {
        title { +"Привет, мир!" }
    }
    body {
        h1 { +"Заголовок" }
        p { +"Это параграф" }
    }
}

println(html)
```

### @DslMarker

```kotlin
@DslMarker
annotation class HtmlDsl

@HtmlDsl
class Builder {
    var name = ""
    fun build(): String = "Builder(name=$name)"
}

@HtmlDsl
class Root {
    fun builder(init: Builder.() -> Unit): String {
        return Builder().apply(init).build()
    }
}

fun root(init: Root.() -> Unit): String = Root().apply(init).build()

println(root { builder { name = "test" } })
```

### Практический пример: JSON Builder

```kotlin
class JsonBuilder {
    private val entries = mutableListOf<String>()

    infix fun String.to(value: Any) {
        entries.add("  \"$this\": \"${value}\"")
    }

    override fun toString() = "{\n${entries.joinToString(",\n")}\n}"
}

fun json(init: JsonBuilder.() -> Unit): String = JsonBuilder().apply(init).toString()

println(json {
    "name" to "Alice"
    "age" to 25
    "city" to "Baku"
})
```
### 🏠 Домашнее задание

1. **HTML Builder** — создайте простой DSL для генерации HTML (html { head { title {} } body { h1 {} p {} } })
2. **Json Builder** — создайте DSL для генерации JSON
3. **@DslMarker** — добавьте DslMarker для предотвращения выхода за границы контекста
4. **Практика** — используйте ваш DSL для генерации простой HTML-страницы

📤 **Формат сдачи**: Файл `DSL.kt` с кодом DSL и примером использования.

LESSON,
        ],

        // ===================== MODULE 11: ИСКЛЮЧЕНИЯ =====================
        [
            'title' => '11.1 Обработка ошибок в Kotlin',
            'slug' => 'kotlin-11-1-oshibki',
            'type' => 'text',
            'sort_order' => 17,
            'content' => <<<'LESSON'
## Обработка ошибок в Kotlin

### try-catch-finally

```kotlin
try {
    val result = 10 / 0
} catch (e: ArithmeticException) {
    println("Ошибка: ${e.message}")
} finally {
    println("Всегда выполняется")
}
```

### try как выражение

```kotlin
val result = try {
    parseInt("42")
} catch (e: NumberFormatException) {
    0
}
println(result)   // 42

val result2 = try {
    parseInt("abc")
} catch (e: NumberFormatException) {
    0
}
println(result2)  // 0
```

### Создание исключений

```kotlin
class InsufficientFundsException(amount: Double, balance: Double) :
    Exception("Недостаточно средств: нужно $amount, доступно $balance")

fun withdraw(amount: Double, balance: Double): Double {
    if (amount > balance) throw InsufficientFundsException(amount, balance)
    return balance - amount
}
```

### Result<T> — функциональная обработка ошибок

```kotlin
fun divide(a: Int, b: Int): Result<Int> {
    return if (b == 0) {
        Result.failure(ArithmeticException("Деление на ноль"))
    } else {
        Result.success(a / b)
    }
}

val result = divide(10, 2)
result.onSuccess { println("Результат: $it") }       // Результат: 5
result.onFailure { println("Ошибка: ${it.message}") }

val error = divide(10, 0)
error.onSuccess { println("Результат: $it") }
error.onFailure { println("Ошибка: ${it.message}") }  // Ошибка: Деление на ноль

// Извлечение значения
val value = result.getOrNull()           // 5
val valueOrDefault = error.getOrDefault(0) // 0
val exception = error.exceptionOrNull()  // ArithmeticException
```

### runCatching

```kotlin
val result = runCatching {
    "42".toInt()
}

result.getOrThrow()    // 42

val result2 = runCatching {
    "abc".toInt()
}

result2.exceptionOrNull()?.message   // "For input string: \"abc\""
```

### Когда использовать исключения vs Result

| Подход | Когда использовать |
|--------|-------------------|
| `try-catch` | Ожидаемые ошибки (парсинг, файлы, сеть) |
| `Result<T>` | Функциональный стиль, цепочки операций |
| `Nothing` | Функции, которые всегда бросают исключение |
### 🏠 Домашнее задание

1. **try-catch** — обработайте деление на ноль и выброс исключения
2. **try как выражение** — используйте try-catch для возврата значения по умолчанию
3. **Result<T>** — создайте функцию, возвращающую Result<T>, обработайте onSuccess и onFailure
4. **runCatching** — используйте runCatching для безопасного выполнения кода

📤 **Формат сдачи**: Файл `Errors.kt` со всеми заданиями.

LESSON,
        ],

        // ===================== MODULE 12: РАБОТА С ФАЙЛАМИ =====================
        [
            'title' => '12.1 Работа с файлами',
            'slug' => 'kotlin-12-1-fajly',
            'type' => 'text',
            'sort_order' => 18,
            'content' => <<<'LESSON'
## Работа с файлами

### Чтение файлов

```kotlin
import java.io.File
import java.nio.file.Files
import java.nio.file.Paths

// Все содержимое в строку
val content = File("data.txt").readText()

// В список строк
val lines = File("data.txt").readLines()

// С использованием BufferedReader (для больших файлов)
File("data.txt").bufferedReader().use { reader ->
    reader.lines().forEach { println(it) }
}
```

### Запись в файлы

```kotlin
// Записать строку
File("output.txt").writeText("Hello, Kotlin!")

// Дозапись
File("output.txt").appendText("\nНовая строка")

// Запись списка строк
File("output.txt").writeLines(listOf("Строка 1", "Строка 2", "Строка 3"))
```

### Работа с директориями

```kotlin
import java.io.File

val dir = File("mydir")

// Создание
dir.mkdir()              // создать директорию
dir.mkdirs()             // создать родительские директории

// Информация
println(dir.exists())    // true
println(dir.isDirectory) // true
println(dir.listFiles())  // список файлов

// Рекурсивный обход
dir.walkTopDown()
    .filter { it.isFile }
    .forEach { println(it.name) }
```

### Kotlin I/O (kotlinx-io)

```kotlin
// Синхронное чтение/запись
import java.nio.file.Files
import java.nio.file.Paths

val path = Paths.get("data.txt")

// Чтение
val bytes = Files.readAllBytes(path)
val text = Files.readString(path)
val lines = Files.readAllLines(path)

// Запись
Files.writeString(path, "Hello, World!")
Files.write(path, bytes)
```

### Работа с ресурсами (use)

```kotlin
// use автоматически закрывает ресурс
File("data.txt").bufferedReader().use { reader ->
    val content = reader.readText()
    println(content)
}

// try-with-resources
Files.newBufferedReader(Paths.get("data.txt")).use { reader ->
    reader.lines().forEach { println(it) }
}
```

### Парсинг CSV

```kotlin
fun parseCsv(filePath: String): List<Map<String, String>> {
    val lines = File(filePath).readLines()
    if (lines.isEmpty()) return emptyList()

    val headers = lines.first().split(",")
    return lines.drop(1).map { line ->
        val values = line.split(",")
        headers.zip(values).toMap()
    }
}

// Использование
val data = parseCsv("data.csv")
data.forEach { println(it) }
```
### 🏠 Домашнее задание

1. **Чтение** — прочитайте текстовый файл через readText() и readLines()
2. **Запись** — запишите данные в файл и дозапишите новые строки
3. **use** — используйте use для автоматического закрытия ресурса
4. **CSV парсер** — напишите функцию parseCsv для чтения CSV-файла

📤 **Формат сдачи**: Файл `FileIO.kt` с кодом.

LESSON,
        ],

        // ===================== MODULE 13: ANDROID ОСНОВЫ =====================
        [
            'title' => '13.1 Kotlin для Android',
            'slug' => 'kotlin-13-1-android',
            'type' => 'text',
            'sort_order' => 19,
            'content' => <<<'LESSON'
## Kotlin для Android

### Почему Kotlin для Android

- Официальный язык Android с 2017 года
- Лаконичность и безопасность
- Полная совместимость с Java
- Coroutines для асинхронных операций

### Структура Android-проекта

```
app/
├── src/main/
│   ├── java/com/example/myapp/
│   │   ├── MainActivity.kt
│   │   ├── models/
│   │   ├── repositories/
│   │   ├── viewmodels/
│   │   └── utils/
│   ├── res/
│   │   ├── layout/
│   │   │   └── activity_main.xml
│   │   ├── values/
│   │   └── drawable/
│   └── AndroidManifest.xml
├── build.gradle.kts
└── ...
```

### Activity в Kotlin

```kotlin
class MainActivity : AppCompatActivity() {
    private lateinit var binding: ActivityMainBinding

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityMainBinding.inflate(layoutInflater)
        setContentView(binding.root)

        binding.button.setOnClickListener {
            binding.textView.text = "Нажато!"
        }
    }
}
```

### Data-классы для моделей

```kotlin
data class User(
    val id: Long,
    val name: String,
    val email: String,
    val avatarUrl: String?
)
```

### ViewModel в Kotlin

```kotlin
class UserViewModel : ViewModel() {
    private val _users = MutableLiveData<List<User>>()
    val users: LiveData<List<User>> = _users

    fun loadUsers() {
        viewModelScope.launch {
            val result = repository.getUsers()
            _users.value = result
        }
    }
}
```

### Coroutines в Android

```kotlin
class UserActivity : AppCompatActivity() {
    private val viewModel: UserViewModel by viewModels()

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)

        // Наблюдение за данными
        viewModel.users.observe(this) { users ->
            // Обновляем UI
            adapter.submitList(users)
        }

        // Загрузка данных
        viewModel.loadUsers()
    }
}
```

### Работа с Room (база данных)

```kotlin
@Entity(tableName = "users")
data class UserEntity(
    @PrimaryKey val id: Long,
    @ColumnInfo(name = "name") val name: String,
    @ColumnInfo(name = "email") val email: String
)

@Dao
interface UserDao {
    @Query("SELECT * FROM users")
    fun getAll(): Flow<List<UserEntity>>

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun insert(user: UserEntity)

    @Delete
    suspend fun delete(user: UserEntity)
}

@Database(entities = [UserEntity::class], version = 1)
abstract class AppDatabase : RoomDatabase() {
    abstract fun userDao(): UserDao
}
```

### Kotlin Flow для реактивных данных

```kotlin
class UserRepository(private val api: ApiService) {
    fun getUsers(): Flow<List<User>> = flow {
        val response = api.getUsers()
        emit(response)
    }.catch { e ->
        emit(emptyList())
    }.flowOn(Dispatchers.IO)
}
```
### 🏠 Домашнее задание

1. **Структура проекта** — создайте новый Android-проект и изучите структуру
2. **Activity** — создайте простую Activity с кнопкой и текстом
3. **ViewModel** — создайте ViewModel с LiveData и обновляйте UI
4. **Room** — создайте Entity, DAO и Database для таблицы пользователей

📤 **Формат сдачи**: Скриншоты Android-приложения + код ViewModel и DAO.

LESSON,
        ],

        // ===================== MODULE 14: ПРОЕКТЫ =====================
        [
            'title' => '14.1 Паттерны проектирования на Kotlin',
            'slug' => 'kotlin-14-1-patterns',
            'type' => 'text',
            'sort_order' => 20,
            'content' => <<<'LESSON'
## Паттерны проектирования на Kotlin

### Singleton (Object)

```kotlin
object Database {
    private val connections = mutableListOf<String>()

    fun connect(url: String) {
        connections.add(url)
        println("Подключено к $url")
    }

    fun disconnectAll() {
        connections.clear()
        println("Все соединения закрыты")
    }
}

// Использование
Database.connect("jdbc:mysql://localhost/mydb")
Database.disconnectAll()
```

### Builder

```kotlin
class User private constructor(
    val name: String,
    val age: Int,
    val email: String?,
    val phone: String?
) {
    class Builder {
        var name: String = ""
        var age: Int = 0
        var email: String? = null
        var phone: String? = null

        fun name(name: String) = apply { this.name = name }
        fun age(age: Int) = apply { this.age = age }
        fun email(email: String?) = apply { this.email = email }
        fun phone(phone: String?) = apply { this.phone = phone }
        fun build() = User(name, age, email, phone)
    }
}

val user = User.Builder()
    .name("Alice")
    .age(25)
    .email("alice@mail.com")
    .build()
```

### Factory

```kotlin
sealed class Shape {
    data class Circle(val radius: Double) : Shape()
    data class Rectangle(val width: Double, val height: Double) : Shape()
    data class Triangle(val a: Double, val b: Double, val c: Double) : Shape()

    companion object {
        fun create(type: String, vararg params: Double): Shape = when (type) {
            "circle" -> Circle(params[0])
            "rectangle" -> Rectangle(params[0], params[1])
            "triangle" -> Triangle(params[0], params[1], params[2])
            else -> throw IllegalArgumentException("Unknown shape: $type")
        }
    }
}

val circle = Shape.create("circle", 5.0)
```

### Observer

```kotlin
interface Observer<T> {
    fun onChanged(value: T)
}

class Observable<T>(initialValue: T) {
    private val observers = mutableListOf<Observer<T>>()
    var value: T = initialValue
        private set

    fun addObserver(observer: Observer<T>) {
        observers.add(observer)
    }

    fun setValue(newValue: T) {
        value = newValue
        observers.forEach { it.onChanged(newValue) }
    }
}

val name = Observable("Alice")
name.addObserver(object : Observer<String> {
    override fun onChanged(value: String) {
        println("Имя изменилось на: $value")
    }
})
name.setValue("Bob")   // Имя изменилось на: Bob
```

### Strategy

```kotlin
interface SortStrategy<T> {
    fun sort(list: List<T>): List<T>
}

class BubbleSort<T : Comparable<T>> : SortStrategy<T> {
    override fun sort(list: List<T>): List<T> {
        val result = list.toMutableList()
        // реализация пузырьковой сортировки
        return result.sorted()
    }
}

class QuickSort<T : Comparable<T>> : SortStrategy<T> {
    override fun sort(list: List<T>): List<T> = list.sorted()
}

class Sorter<T : Comparable<T>>(private val strategy: SortStrategy<T>) {
    fun sort(list: List<T>): List<T> = strategy.sort(list)
}

val sorter = Sorter(QuickSort<Int>())
val sorted = sorter.sort(listOf(3, 1, 4, 1, 5, 9))
println(sorted)   // [1, 1, 3, 4, 5, 9]
```

### Repository

```kotlin
interface Repository<T> {
    suspend fun getById(id: Long): T?
    suspend fun getAll(): List<T>
    suspend fun save(item: T)
    suspend fun delete(id: Long)
}

class InMemoryRepository<T> : Repository<T> {
    private val items = mutableMapOf<Long, T>()
    private var nextId = 1L

    override suspend fun getById(id: Long) = items[id]
    override suspend fun getAll() = items.values.toList()
    override suspend fun save(item: T) {
        items[nextId++] = item
    }
    override suspend fun delete(id: Long) {
        items.remove(id)
    }
}
```
### 🏠 Домашнее задание

1. **Singleton** — реализуйте синглтон через object
2. **Builder** — создайте Builder с apply{} для кастомной конфигурации
3. **Factory** — реализуйте Factory через sealed class + companion object
4. **Observer** — создайте Observable<T> с подпиской и уведомлением

📤 **Формат сдачи**: Файл `Patterns.kt` с кодом.

LESSON,
        ],
        [
            'title' => '14.2 Финальный проект: REST API клиент',
            'slug' => 'kotlin-14-2-proekt',
            'type' => 'text',
            'sort_order' => 21,
            'content' => <<<'LESSON'
## Финальный проект: REST API клиент

### Задача

Создадим консольное приложение для работы с JSONPlaceholder API, объединяющее все изученные концепции.

### Модель данных

```kotlin
data class Post(
    val id: Int,
    val userId: Int,
    val title: String,
    val body: String
)

data class Comment(
    val id: Int,
    val postId: Int,
    val name: String,
    val email: String,
    val body: String
)
```

### Репозиторий

```kotlin
interface PostRepository {
    suspend fun getAllPosts(): Result<List<Post>>
    suspend fun getPostById(id: Int): Result<Post>
    suspend fun getComments(postId: Int): Result<List<Comment>>
}

class JsonPlaceholderRepository : PostRepository {
    private val baseUrl = "https://jsonplaceholder.typicode.com"

    override suspend fun getAllPosts(): Result<List<Post>> = runCatching {
        // В реальном проекте здесь будет HTTP-запрос
        // Для примера — заглушка
        listOf(
            Post(1, 1, "First Post", "Body of first post"),
            Post(2, 1, "Second Post", "Body of second post")
        )
    }

    override suspend fun getPostById(id: Int): Result<Post> = runCatching {
        getAllPosts().getOrThrow().first { it.id == id }
    }

    override suspend fun getComments(postId: Int): Result<List<Comment>> = runCatching {
        listOf(
            Comment(1, postId, "Great!", "user@mail.com", "Nice post!")
        )
    }
}
```

### Сервис

```kotlin
class PostService(private val repository: PostRepository) {

    suspend fun listAllPosts() {
        repository.getAllPosts()
            .onSuccess { posts ->
                println("\n=== Все посты ===")
                posts.forEach { println("${it.id}. ${it.title}") }
            }
            .onFailure { println("Ошибка: ${it.message}") }
    }

    suspend fun showPostDetails(id: Int) {
        repository.getPostById(id)
            .onSuccess { post ->
                println("\n--- Пост #${post.id} ---")
                println("Заголовок: ${post.title}")
                println("Содержание: ${post.body}")

                repository.getComments(post.id)
                    .onSuccess { comments ->
                        println("\nКомментарии (${comments.size}):")
                        comments.forEach { println("  - ${it.name}: ${it.body}") }
                    }
            }
            .onFailure { println("Пост не найден: ${it.message}") }
    }
}
```

### Главное приложение

```kotlin
import kotlinx.coroutines.*

fun main() = runBlocking {
    val repository = JsonPlaceholderRepository()
    val service = PostService(repository)
    val scanner = java.util.Scanner(System.`in`)

    while (true) {
        println("\n=== МЕНЮ ===")
        println("1. Показать все посты")
        println("2. Показать пост по ID")
        println("0. Выход")
        print("Выбор: ")

        when (scanner.nextLine().toIntOrNull()) {
            1 -> service.listAllPosts()
            2 -> {
                print("ID поста: ")
                val id = scanner.nextLine().toIntOrNull() ?: continue
                service.showPostDetails(id)
            }
            0 -> {
                println("До свидания!")
                return@runBlocking
            }
            else -> println("Неверный выбор")
        }
    }
}
```

### Что здесь применено

- **Data-классы**: `Post`, `Comment` — модели данных
- **Интерфейсы**: `PostRepository` — абстракция доступа к данным
- **Sealed-классы**: Result для обработки ошибок
- **Корутины**: `suspend fun`, `runCatching`
- **Scope-функции**: `onSuccess`, `onFailure`
- **Лямбды**: лямбда-выражения повсюду
- **Extension-функции**: расширение `Result`
### 🏠 Домашнее задание

1. **Завершите проект** — допишите REST API клиент, добавьте обработку всех ошибок
2. **Добавьте ещё один endpoint** — например, получение пользователей
3. **UI** — выведите данные в красивом табличном формате в консоли
4. **Тестирование** — напишите тест для PostService с моком репозитория

📤 **Формат сдачи**: Полный код проекта + скриншот работы приложения.

LESSON,
        ],

        // ===================== MODULE 15: ТЕСТИРОВАНИЕ =====================
        [
            'title' => '15.1 Тестирование в Kotlin',
            'slug' => 'kotlin-15-1-testirovanie',
            'type' => 'text',
            'sort_order' => 22,
            'content' => <<<'LESSON'
## Тестирование в Kotlin

### JUnit 5 в Kotlin

```kotlin
import org.junit.jupiter.api.Test
import org.junit.jupiter.api.Assertions.*

class CalculatorTest {

    private val calculator = Calculator()

    @Test
    fun `сложение двух чисел`() {
        assertEquals(5, calculator.add(2, 3))
    }

    @Test
    fun `деление на ноль выбрасывает исключение`() {
        assertThrows<ArithmeticException> {
            calculator.divide(10, 0)
        }
    }
}

class Calculator {
    fun add(a: Int, b: Int) = a + b
    fun divide(a: Int, b: Int): Int {
        if (b == 0) throw ArithmeticException("Division by zero")
        return a / b
    }
}
```

### MockK — мокирование

```kotlin
import io.mockk.*
import kotlinx.coroutines.test.runTest
import org.junit.jupiter.api.Test

class UserServiceTest {

    private val repository = mockk<UserRepository>()
    private val service = UserService(repository)

    @Test
    fun `getUser возвращает пользователя`() = runTest {
        coEvery { repository.getById(1) } returns User(1, "Alice")

        val user = service.getUser(1)

        assertEquals("Alice", user?.name)
        coVerify { repository.getById(1) }
    }

    @Test
    fun `getUser возвращает null если не найден`() = runTest {
        coEvery { repository.getById(999) } returns null

        val user = service.getUser(999)

        assertNull(user)
    }
}
```

### Тесты с параметрами

```kotlin
import org.junit.jupiter.params.ParameterizedTest
import org.junit.jupiter.params.provider.CsvSource

class MathUtilsTest {

    @ParameterizedTest
    @CsvSource("1,1,2", "2,3,5", "10,20,30")
    fun `сложение чисел`(a: Int, b: Int, expected: Int) {
        assertEquals(expected, a + b)
    }
}
```

### Архитектурные тесты (TDD)

```kotlin
import com.tngtech.archunit.junit.AnalyzeClasses
import com.tngtech.archunit.junit.ArchTest
import com.tngtech.archunit.lang.syntax.ArchRuleDefinition

@AnalyzeClasses(packages = ["com.example"])
class ArchitectureTest {

    @ArchTest
    val services_should_not_depend_on_controllers = ArchRuleDefinition
        .classes().that().resideInAPackage("..service..")
        .should().notDependOnClassesThat().resideInAPackage("..controller..")

    @ArchTest
    val controllers_should_only_depend_on_services = ArchRuleDefinition
        .classes().that().resideInAPackage("..controller..")
        .should().onlyDependOnClassesThat()
        .resideInAnyPackage("..service..", "..model..")
}
```

### Тесты корутин

```kotlin
import kotlinx.coroutines.test.runTest
import org.junit.jupiter.api.Assertions.*

class CoroutineTest {

    @Test
    fun `асинхронная функция`() = runTest {
        val result = fetchData()
        assertEquals("data", result)
    }

    private suspend fun fetchData(): String {
        delay(100)
        return "data"
    }
}
```
### 🏠 Домашнее задание

1. **JUnit 5** — напишите unit-тесты для класса Calculator
2. **MockK** — протестируйте сервис с мокированным репозиторием
3. **Параметризованные тесты** — используйте @CsvSource для тестирования с разными данными
4. **Тесты корутин** — напишите тест для suspend функции с runTest

📤 **Формат сдачи**: Файл тестов с использованием JUnit 5 и MockK.

LESSON,
        ],

        // ===================== MODULE 16: ПРОДВИНУТЫЕ КОРУТИНЫ =====================
        [
            'title' => '16.1 Продвинутые корутины',
            'slug' => 'kotlin-16-1-advanced-coroutines',
            'type' => 'text',
            'sort_order' => 23,
            'content' => <<<'LESSON'
## Продвинутые корутины

### CoroutineScope и Structured Concurrency

```kotlin
class MyViewModel : ViewModel() {
    private val _state = MutableStateFlow<UiState>(UiState.Loading)
    val state: StateFlow<UiState> = _state

    fun loadData() {
        viewModelScope.launch {
            _state.value = UiState.Loading
            try {
                val data = repository.fetchData()
                _state.value = UiState.Success(data)
            } catch (e: Exception) {
                _state.value = UiState.Error(e.message ?: "Unknown error")
            }
        }
    }
}

sealed class UiState {
    object Loading : UiState()
    data class Success(val data: List<Item>) : UiState()
    data class Error(val message: String) : UiState()
}
```

### Flow — реактивные потоки

```kotlin
fun <T> Flow<T>.retryWithDelay(
    retries: Int = 3,
    delayMs: Long = 1000
): Flow<T> = retry(retries.toLong()) {
    delay(delayMs)
    true
}

// Использование
api.getData()
    .retryWithDelay(retries = 3, delayMs = 2000)
    .catch { e -> emit(emptyList()) }
    .flowOn(Dispatchers.IO)
    .collect { data -> updateUI(data) }
```

### StateFlow и SharedFlow

```kotlin
class SearchViewModel : ViewModel() {
    private val _query = MutableStateFlow("")
    val query: StateFlow<String> = _query

    val results: StateFlow<List<String>> = _query
        .debounce(300)
        .distinctUntilChanged()
        .flatMapLatest { query ->
            if (query.isBlank()) flowOf(emptyList())
            else repository.search(query)
        }
        .stateIn(
            scope = viewModelScope,
            started = SharingStarted.WhileSubscribed(5000),
            initialValue = emptyList()
        )
}
```

### Channel — коммуникация между корутинами

```kotlin
fun main() = runBlocking {
    val channel = Channel<Int>()

    // Producer
    launch {
        for (i in 1..5) {
            channel.send(i)
            delay(100)
        }
        channel.close()
    }

    // Consumer
    for (value in channel) {
        println("Получено: $value")
    }
}
```

### SupervisionJob

```kotlin
fun main() = runBlocking {
    val supervisor = SupervisorJob()

    launch(supervisor) {
        launch {
            delay(100)
            println("Дочерний 1")
            throw RuntimeException("Ошибка!")
        }
        launch {
            delay(200)
            println("Дочерний 2")
        }
    }

    supervisor.join()
    println("Все завершено")
}
```

### Тестирование Flow

```kotlin
class FlowTest {

    @Test
    fun `flow эмитит правильные значения`() = runTest {
        val flow = flow {
            emit(1)
            emit(2)
            emit(3)
        }

        val results = flow.toList()
        assertEquals(listOf(1, 2, 3), results)
    }

    @Test
    fun `stateIn создаёт StateFlow`() = runTest {
        val flow = flow {
            emit("data")
        }.stateIn(
            scope = this,
            started = SharingStarted.Eagerly,
            initialValue = ""
        )

        assertEquals("data", flow.value)
    }
}
```
### 🏠 Домашнее задание

1. **Flow** — создайте flow, который эмитит числа от 1 до 10 с задержкой
2. **StateFlow** — создайте StateFlow и подпишитесь на изменения
3. **SupervisorJob** — продемонстрируйте, как SupervisorJob отличается от Job
4. **Channel** — создайте канал для передачи данных между корутинами

📤 **Формат сдачи**: Файл `AdvancedCoroutines.kt` с кодом.

LESSON,
        ],

        // ===================== MODULE 17: КРОССПЛАТФОРМЕННОСТЬ =====================
        [
            'title' => '17.1 Kotlin Multiplatform',
            'slug' => 'kotlin-17-1-multiplatform',
            'type' => 'text',
            'sort_order' => 24,
            'content' => <<<'LESSON'
## Kotlin Multiplatform

### Что такое KMP

Kotlin Multiplatform позволяет писать общую бизнес-логику один раз и использовать на всех платформах:

- Android (JVM)
- iOS (Native)
- Web (JS/WASM)
- Desktop (JVM)

### Структура проекта

```
shared/
├── src/
│   ├── commonMain/        # Общий код
│   │   ├── kotlin/
│   │   │   ├── models/
│   │   │   ├── repositories/
│   │   │   └── usecases/
│   ├── androidMain/       # Android-specific
│   ├── iosMain/           # iOS-specific
│   └── desktopMain/       # Desktop-specific
└── build.gradle.kts
```

### Ожидаемые классы (expect/actual)

```kotlin
// commonMain
expect class PlatformContext

expect fun getPlatformName(): String

// androidMain
actual class PlatformContext
actual fun getPlatformName(): String = "Android"

// iosMain
actual class PlatformContext
actual fun getPlatformName(): String = "iOS"
```

### Общая логика

```kotlin
// commonMain
class UserRepository(private val api: ApiClient) {
    suspend fun getUsers(): List<User> {
        return api.get("/users")
    }

    suspend fun getUser(id: Long): User? {
        return api.get("/users/$id")
    }
}

// Использование на всех платформах
val repository = UserRepository(apiClient)
val users = repository.getUsers()
```

### Ktor — кроссплатформенный HTTP-клиент

```kotlin
// commonMain
import io.ktor.client.*
import io.ktor.client.call.*
import io.ktor.client.plugins.contentnegotiation.*
import io.ktor.client.request.*
import io.ktor.serialization.kotlinx.json.*

class ApiClient {
    private val client = HttpClient {
        install(ContentNegotiation) {
            json()
        }
    }

    suspend inline fun <reified T> get(url: String): T {
        return client.get(url).body()
    }

    suspend inline fun <reified T> post(url: String, body: Any): T {
        return client.post(url) {
            setBody(body)
        }.body()
    }
}
```

### Koin — кроссплатформенное внедрение зависимостей

```kotlin
// commonMain
import org.koin.dsl.module

val appModule = module {
    single { ApiClient() }
    single { UserRepository(get()) }
    single { GetUsersUseCase(get()) }
}

// В каждой платформе
fun initKoin() {
    startKoin {
        modules(appModule)
    }
}
```

### Публикация библиотеки

```kotlin
// build.gradle.kts
kotlin {
    androidTarget {
        compilations.all {
            kotlinOptions.jvmTarget = "11"
        }
    }
    listOf(
        iosX64(),
        iosArm64(),
        iosSimulatorArm64()
    ).forEach { iosTarget ->
        iosTarget.binaries.framework {
            baseName = "shared"
        }
    }

    sourceSets {
        commonMain.dependencies {
            implementation("org.jetbrains.kotlinx:kotlinx-coroutines-core:1.8.0")
            implementation("io.ktor:ktor-client-core:2.3.8")
        }
    }
}
```
### 🏠 Домашнее задание

1. **Структура KMP** — создайте проект KMP и изучите структуру commonMain/androidMain/iosMain
2. **expect/actual** — объявите expect функцию getPlatformName() и реализуйте для Android и iOS
3. **Общая логика** — вынесите бизнес-логику в commonMain
4. **Ktor** — создайте HTTP-клиент в общем коде с Ktor

📤 **Формат сдачи**: Структура KMP-проекта с кодом expect/actual.

LESSON,
        ],

        // ===================== QUIZZES =====================
        [
            'title' => 'Тест: Основы Kotlin',
            'slug' => 'kotlin-quiz-1',
            'type' => 'quiz',
            'sort_order' => 25,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест: Основы Kotlin',
                'passing_score' => 70,
                'questions' => [
                    [
                        'question' => 'Какое ключевое слово используется для неизменяемой переменной в Kotlin?',
                        'type' => 'single',
                        'options' => ['var', 'val', 'const', 'let'],
                        'correct_answer' => [1],
                        'explanation' => 'val — неизменяемая переменная (immutable). var — изменяемая.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Какой тип данных используется для nullable значений?',
                        'type' => 'single',
                        'options' => ['String', 'String?', 'String!', 'nullable String'],
                        'correct_answer' => [1],
                        'explanation' => 'Добавление ? после типа делает его nullable: String? может быть null.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что такое "safe call" оператор в Kotlin?',
                        'type' => 'single',
                        'options' => ['?.', '!!', '?:', '?.?'],
                        'correct_answer' => [0],
                        'explanation' => '?. — safe call оператор. Если объект null, вернёт null вместо NullPointerException.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Какая функция возвращает не-null значение по умолчанию?',
                        'type' => 'single',
                        'options' => ['let', 'run', 'with', 'elvis-оператор ?:'],
                        'correct_answer' => [3],
                        'explanation' => '?: (elvis-оператор) возвращает левую часть, если она не null, иначе правую.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что такое data class в Kotlin?',
                        'type' => 'single',
                        'options' => [
                            'Класс для работы с базой данных',
                            'Класс с автоматическим toString, equals, hashCode, copy',
                            'Класс без конструктора',
                            'Абстрактный класс',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'Data class автоматически генерирует toString(), equals(), hashCode(), copy() и компонентные функции.',
                        'xp' => 5,
                    ],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        [
            'title' => 'Тест: ООП и Null-safety',
            'slug' => 'kotlin-quiz-2',
            'type' => 'quiz',
            'sort_order' => 26,
            'content' => json_encode([
                'quiz_title' => 'Тест: ООП и Null-safety',
                'passing_score' => 70,
                'questions' => [
                    [
                        'question' => 'Какое ключевое слово делает класс открытым для наследования?',
                        'type' => 'single',
                        'options' => ['public', 'open', 'abstract', 'override'],
                        'correct_answer' => [1],
                        'explanation' => 'open — разрешает наследование. По умолчанию все классы в Kotlin final.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что такое sealed class?',
                        'type' => 'single',
                        'options' => [
                            'Класс с приватными полями',
                            'Класс с ограниченной иерархией наследования',
                            'Класс без конструктора',
                            'Абстрактный класс',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'Sealed class ограничивает наследование — все подклассы должны быть в пределах одного модуля.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что делает оператор !! в Kotlin?',
                        'type' => 'single',
                        'options' => [
                            'Делает значение nullable',
                            'Бросает NullPointerException если значение null',
                            'Возвращает null если значение null',
                            'Проверяет тип значения',
                        ],
                        'correct_answer' => [1],
                        'explanation' => '!! — non-null assertion. Если значение null, бросает NullPointerException.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Какой оператор используется для инкремента?',
                        'type' => 'single',
                        'options' => ['++', '--', '+', '+='],
                        'correct_answer' => [0],
                        'explanation' => '++ — инкремент (увеличение на 1). -- — декремент.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Какое свойство имеет companion object?',
                        'type' => 'single',
                        'options' => [
                            'Один экземпляр на класс (как static в Java)',
                            'Несколько экземпляров',
                            'Приватный доступ',
                            'Только для чтения',
                        ],
                        'correct_answer' => [0],
                        'explanation' => 'Companion object — аналог static в Java. Один экземпляр на класс.',
                        'xp' => 5,
                    ],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        [
            'title' => 'Тест: Функциональное программирование',
            'slug' => 'kotlin-quiz-3',
            'type' => 'quiz',
            'sort_order' => 27,
            'content' => json_encode([
                'quiz_title' => 'Тест: Функциональное программирование',
                'passing_score' => 70,
                'questions' => [
                    [
                        'question' => 'Что такое extension function?',
                        'type' => 'single',
                        'options' => [
                            'Функция, которая расширяет класс без наследования',
                            'Функция с default параметрами',
                            'Функция с vararg параметрами',
                            'Функция без возвращаемого значения',
                        ],
                        'correct_answer' => [0],
                        'explanation' => 'Extension function позволяет добавлять методы к существующим классам без наследования.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что делает scope-функция let?',
                        'type' => 'single',
                        'options' => [
                            'Даёт доступ к this',
                            'Даёт доступ к it и возвращает результат лямбды',
                            'Создаёт новый объект',
                            'Удаляет объект',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'let даёт доступ к it (объекту) и возвращает результат лямбды.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Какой оператор используется для передачи функции как параметра?',
                        'type' => 'single',
                        'options' => ['::', '->', '=>', 'fun'],
                        'correct_answer' => [0],
                        'explanation' => ':: — ссылка на функцию. Например: ::myFunction.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что такое lambda?',
                        'type' => 'single',
                        'options' => [
                            'Анонимная функция',
                            'Именованная функция',
                            'Статическая функция',
                            'Конструктор класса',
                        ],
                        'correct_answer' => [0],
                        'explanation' => 'Lambda — анонимная функция, которую можно передавать как значение.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что делает функция map?',
                        'type' => 'single',
                        'options' => [
                            'Фильтрует элементы',
                            'Преобразует каждый элемент',
                            'Сортирует элементы',
                            'Объединяет элементы',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'map преобразует каждый элемент коллекции, применяя функцию.',
                        'xp' => 5,
                    ],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
    ],
];
