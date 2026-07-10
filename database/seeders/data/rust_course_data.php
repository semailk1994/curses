<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 3,
        'title' => 'Rust PRO: Systems Programming, WebAssembly, CLI, Backend — полный курс Rust',
        'slug' => 'rust-pro-full-engineer-course',
        'description' => 'Максимально полный курс по Rust от нуля до PRO. Ownership, borrowing, lifetimes, async/await, WebAssembly, Actix-web, CLI, unsafe, FFI. 30+ уроков, 12 модулей, финальный проект — production-grade веб-сервис на Rust.',
        'full_description' => <<<'COURSE_DATA'
## О курсе

Rust — **самый любимый язык программирования** по опросу Stack Overflow (7 лет подряд!). Системный язык с гарантиями безопасности памяти без сборщика мусора. Используется в AWS, Google, Microsoft, Figma, Dropbox, Cloudflare.

### Почему Rust

| Преимущество | Rust | C++ | Go | Python |
|-------------|------|-----|----|--------|
| **Memory safety** | ✅ Безопасность на уровне компиляции | ❌ UAF, segfaults | ✅ GC | ✅ GC |
| **Zero-cost abstractions** | ✅ Да | ✅ Да | ❌ Нет | ❌ Нет |
| **Скорость** | ★★★★★ | ★★★★★ | ★★★★☆ | ★★☆☆☆ |
| **Конкурентность** | ★★★★★ (Send+Sync) | ★★★☆☆ | ★★★★☆ (goroutines) | ★★☆☆☆ |
| **Экосистема** | ★★★★☆ (Cargo) | ★★★★☆ | ★★★★☆ | ★★★★★ |
| **Learning curve** | Высокий | Высокий | Средний | Низкий |
| **Зарплата (Remote)** | $4000-15000 | $3000-12000 | $3000-8000 | $2000-7000 |

### Что вы изучите

- **🦀 Синтаксис Rust** — переменные, функции, типы, pattern matching
- **🔒 Ownership и Borrowing** — уникальная система владения памятью
- **⏳ Lifetimes** — аннотации времени жизни
- **🧩 Trait'ы и Generics** — полиморфизм в Rust
- **⚡ Конкурентность** — threads, async/await, Tokio
- **📦 Cargo** — менеджер пакетов, workspace, features
- **🌐 Web Assembly (Wasm)** — компиляция Rust в браузер
- **🖥️ CLI** — создание мощных CLI-инструментов
- **🔧 Unsafe Rust** — FFI, raw pointers, когда без unsafe не обойтись
- **🌍 Веб-разработка** — Actix-web, Axum, Rocket
- **🧪 Тестирование** — unit, integration, property-based, fuzzing
- **📊 Базы данных** — Diesel, SQLx, SeaORM

### Программа курса

| Модуль | Темы |
|--------|------|
| 1. Основы Rust | Синтаксис, типы, управляющие конструкции |
| 2. Ownership и Borrowing | Владение, заимствование, slices |
| 3. Lifetimes и память | Lifetime аннотации, статическая/динамическая память |
| 4. Trait'ы и Generics | Trait, generics, impl Trait, dyn Trait |
| 5. Обработка ошибок | Result, Option, Error handling, anyhow/thiserror |
| 6. Модули и Cargo | Модули, пакеты, workspace, features, build scripts |
| 7. Конкурентность | Threads, async/await, Tokio, Send+Sync |
| 8. Unsafe Rust и FFI | Raw pointers, unsafe code, C bindings |
| 9. Веб-разработка | Actix-web, Axum, Serde, базы данных |
| 10. WebAssembly | Wasm-pack, wasm-bindgen, Yew/Leptos |
| 11. CLI и инструменты | Clap, структурные логи, производительность |
| 12. Финальный проект | Production-grade веб-сервис на Rust |

### Для кого этот курс

- C++/Go разработчики, которые хотят попробовать Rust
- Системные программисты, уставшие от segfaults
- Web-разработчики, желающие повысить производительность
- Blockchain/Solidity разработчики (Rust основа многих блокчейнов)
- Все, кто хочет писать безопасный и быстрый код

### Результат после курса

Вы сможете: писать production-grade код на Rust; создавать веб-сервисы с Actix-web/Axum; разрабатывать CLI-инструменты; компилировать Rust в WebAssembly; работать с базами данных через Diesel/SQLx; писать многопоточный и асинхронный код; интегрироваться с C/C++ через FFI.

### Требования

- Базовое знание любого языка программирования (C, C++, Go, Python или JS)
- Понимание основ работы памяти (stack, heap, указатели)
- Установленный Rust (rustup)
- Желание погрузиться в системное программирование
COURSE_DATA,
        'level' => 'intermediate',
        'language' => 'ru',
        'price' => 139.99,
        'subscription_required' => false,
        'duration' => 15000,
        'lessons_count' => 34,
        'rating' => 5.0,
        'students_count' => 1623,
        'reviews_count' => 248,
        'featured' => true,
        'featured_image' => '/curses/rust.webp',
        'status' => 'published',
        'published_at' => 'now',
        'requirements' => json_encode([
            'Базовое знание любого языка программирования',
            'Понимание основ stack/heap памяти',
            'Установленный Rust (через rustup)',
            'VS Code с rust-analyzer или CLion + intellij-rust',
        ], JSON_UNESCAPED_UNICODE),
        'what_you_will_learn' => json_encode([
            'Rust: синтаксис, типы, pattern matching, итераторы',
            'Ownership: владение, заимствование, lifetimes',
            "Trait'ы: обобщённое программирование, impl/dyn Trait",
            'Ошибки: Result, Option, anyhow, thiserror',
            'Модули: Cargo, workspace, features, build scripts',
            'Конкурентность: async/await, Tokio, threads',
            'Unsafe: raw pointers, FFI, C bindings',
            'Веб: Actix-web, Axum, Serde, SQLx, Diesel',
            'WebAssembly: wasm-pack, Yew, wasm-bindgen',
            'CLI: Clap, structlog, интерактивные TUI',
            'Тестирование: unit, integration, fuzzing, benches',
            'Производительность: профилирование, оптимизация',
            'БД: PostgreSQL, SQLite, Redis через sqlx/diesel',
            'Макросы: декларативные и procedural macros',
        ], JSON_UNESCAPED_UNICODE),
        'target_audience' => json_encode([
            'C++/Go разработчики для перехода на Rust',
            'Системные программисты для безопасного кода',
            'Web-разработчики для high-performance бэкенда',
            'Blockchain/Solidity разработчики',
            'Все, кто хочет писать быстрый и безопасный код',
        ], JSON_UNESCAPED_UNICODE),
        'technologies' => [
            'rust', 'docker', 'git', 'postgresql', 'sqlite',
            'linux', 'nginx', 'redis', 'wasm', 'typescript',
        ],
    ],

    'lessons' => [
        // ===================== MODULE 1: ОСНОВЫ RUST =====================
        [
            'title' => '1.1 Введение в Rust: установка, инструменты, первая программа',
            'slug' => 'rust-1-1-introduction',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Введение в Rust: установка, инструменты, первая программа

### Почему Rust

Rust — мультипарадигмальный компилируемый язык программирования, разработанный Mozilla Research (а теперь Rust Foundation). Главная фишка: **безопасность памяти без сборщика мусора** — достигается через систему владения (ownership) и заимствования (borrowing), проверяемую на этапе компиляции.

### Кто использует Rust

- **AWS** — Firecracker (microVM для Lambda и Fargate), Bottlerocket (OS для контейнеров)
- **Cloudflare** — Pingora (новый прокси-сервер, заменивший Nginx), Workers
- **Dropbox** — файловая система на Rust
- **Figma** — движок рендеринга векторной графики
- **Meta** — Diem (криптовалюта), инструменты для инфраструктуры
- **Google** — Fuchsia OS, Android (части компонентов)
- **Microsoft** — части ядра Windows на Rust

### Установка

```bash
# Установка через rustup (рекомендуется)
curl --proto '=https' --tlsv1.2 -sSf https://sh.rustup.rs | sh

# Проверка
rustc --version
cargo --version
rustup --version

# Обновление
rustup update

# Просмотр документации (локально!)
rustup doc

# Установка ночного компилятора
rustup install nightly
rustup default nightly  # или stable
```

### Инструменты разработки

```bash
# rust-analyzer (LSP сервер) — для VS Code, IntelliJ
rustup component add rust-analyzer

# Clippy — линтер
rustup component add clippy
cargo clippy

# Rustfmt — форматтер
rustup component add rustfmt
cargo fmt

# Miri — интерпретатор для обнаружения UB
rustup +nightly component add miri
cargo +nightly miri run

# Tarpaulin — coverage
cargo install cargo-tarpaulin
cargo tarpaulin

# Nextest — современный test runner
cargo install cargo-nextest
cargo nextest run
```

### Первая программа

```rust
// main.rs
/// Документация — документ-комментарий
fn main() {
    // Это комментарий
    /* А это многострочный
       комментарий */
    println!("Hello, Rust!");

    // Переменные
    let x = 5;                // неизменяемая (по умолчанию)
    let mut y = 10;           // изменяемая (mut)
    y += 5;

    // Константы (compile-time)
    const MAX_POINTS: u32 = 100_000;
    const API_VERSION: &str = "v2.3";

    // Shadowing (повторное объявление)
    let name = "Alice";
    let name = name.len();    // теперь name — это число!

    // Вывод
    println!("x = {x}, y = {y}");                    // интерполяция
    println!("Name length: {name}");
    println!("Max: {MAX_POINTS}, API: {API_VERSION}");
}
```

### Cargo — менеджер пакетов

```bash
# Создание проекта
cargo new hello-rust
cd hello-rust

# Структура проекта
# hello-rust/
# ├── Cargo.toml      # Конфигурация проекта
# ├── Cargo.lock      # Lock-файл зависимостей
# └── src/
#     └── main.rs     # Точка входа

# Основные команды
cargo build             # Сборка (debug)
cargo build --release   # Сборка (release, оптимизированный)
cargo run               # Сборка + запуск
cargo check             # Проверка типов (быстро, без сборки)
cargo test              # Запуск тестов
cargo bench             # Бенчмарки
cargo doc --open        # Генерация документации

# Добавление зависимостей
cargo add serde --features derive
cargo add tokio --features full
cargo add --dev cargo-nextest
cargo add rayon          # Параллельные итераторы
cargo add anyhow         # Error handling

# Работа с профилями
cat Cargo.toml
[package]
name = "hello-rust"
version = "0.1.0"
edition = "2021"

# Профили оптимизации
[profile.release]
opt-level = 3          # Максимальная оптимизация
lto = true             # Link-time optimization
codegen-units = 1      # Лучшая оптимизация (медленнее сборка)
strip = true           # Удаление debug символов
```

### Hello, Cargo!

```rust
// Cargo.toml
[package]
name = "hello"
version = "0.1.0"
edition = "2021"

[dependencies]
// ничего пока

// src/main.rs
fn main() {
    println!("Hello, Cargo!");
}

// Запуск
cargo run
// Output: Hello, Cargo!
```
### 🏠 Домашнее задание

1. **Установите Rust** — через rustup.rs, проверьте: rustc --version, cargo --version
2. **Создайте проект** — cargo new hello-rust и изучите структуру
3. **Напишите программу** — добавьте переменные, константы, shadowing
4. **Clippy** — запустите cargo clippy и исправьте замечания

📤 **Формат сдачи**: Скриншот cargo run с выводом программы.

COURSE_DATA,
        ],
        [
            'title' => '1.2 Типы данных, переменные, управляющие конструкции',
            'slug' => 'rust-1-2-types-variables',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Типы данных, переменные, управляющие конструкции

### Скалярные типы

```rust
fn main() {
    // Целочисленные типы
    let a: i8 = -128;          // 8-bit signed (-128..127)
    let b: u8 = 255;           // 8-bit unsigned (0..255)
    let c: i16 = -32_768;      // 16-bit
    let d: u16 = 65_535;       // 16-bit
    let e: i32 = -2_147_483_648;  // 32-bit (по умолчанию)
    let f: u32 = 4_294_967_295;   // 32-bit
    let g: i64 = -9_223_372_036_854_775_808; // 64-bit
    let h: u64 = 18_446_744_073_709_551_615; // 64-bit
    let i: i128 = -170_141_183_460_469_231_731_687_303_715_884_105_728;
    let j: u128 = 340_282_366_920_938_463_463_374_607_431_768_211_455;
    let k: isize = 0;          // зависит от архитектуры (32/64 bit)
    let l: usize = 0;          // зависит от архитектуры

    // Числа с плавающей точкой
    let pi: f32 = 3.14;        // 32-bit (менее точный)
    let e: f64 = 2.71828;      // 64-bit (по умолчанию)

    // Числовые литералы
    let decimal = 98_222;              // _ как разделитель
    let hex = 0xff;                    // 255
    let octal = 0o77;                  // 63
    let binary = 0b1111_0000;          // 240
    let byte = b'A';                   // 65 (только для u8)

    // Булевые
    let is_ok: bool = true;
    let is_error = false;

    // Символ (4 байта, Unicode!)
    let c: char = '🦀';       // Rust поддерживает Unicode
    let heart_eyed_cat = '😻';
    let japanese = '日';
}
```

### Составные типы

```rust
fn main() {
    // Кортеж (tuple) — фиксированная длина, разные типы
    let tuple: (i32, f64, &str) = (42, 3.14, "Rust");
    let (x, y, z) = tuple;        // деструктуризация
    println!("{x}, {y}, {z}");
    println!("{}, {}, {}", tuple.0, tuple.1, tuple.2);  // индексы

    // Массив — фиксированная длина, один тип
    let arr: [i32; 5] = [1, 2, 3, 4, 5];
    let first = arr[0];
    let all_zeros = [0; 100];     // 100 элементов, все = 0

    // Срез (slice) — динамический вид на массив
    let slice: &[i32] = &arr[1..4];  // [2, 3, 4]
    let full_slice = &arr[..];       // весь массив

    // String vs &str
    let string_literal: &str = "Hello";            // статическая строка
    let string_heap: String = String::from("World"); // heap-allocated
    let combined = format!("{string_literal}, {string_heap}!");
}
```

### Управляющие конструкции

```rust
fn main() {
    // If — это выражение (возвращает значение!)
    let condition = true;
    let number = if condition { 5 } else { 6 };
    println!("number = {number}");

    // Loop — бесконечный цикл с возвратом значения
    let counter = loop {
        break 42;  // break может возвращать значение
    };

    // While
    let mut n = 3;
    while n > 0 {
        println!("{n}...");
        n -= 1;
    }

    // For — итерация (рекомендуется!)
    let arr = [10, 20, 30, 40, 50];
    for element in arr {
        println!("value = {element}");
    }

    // Range
    for i in 0..5 {           // 0, 1, 2, 3, 4
        println!("{i}");
    }
    for i in 0..=5 {          // 0, 1, 2, 3, 4, 5 (inclusive)
        println!("{i}");
    }
    for i in (0..10).rev() {  // reverse
        println!("{i}");
    }
    for i in (0..10).step_by(2) {  // шаг 2
        println!("{i}");
    }

    // Match — мощный pattern matching
    let x = 1;
    match x {
        1 => println!("one"),
        2 | 3 => println!("two or three"),
        4..=10 => println!("four through ten"),
        _ => println!("anything else"),
    }

    // If let — удобно для одного варианта
    let some_value = Some(42);
    if let Some(value) = some_value {
        println!("Got value: {value}");
    }

    // While let
    let mut stack = vec![1, 2, 3];
    while let Some(top) = stack.pop() {
        println!("{top}");
    }
}
```

### Функции

```rust
// Функция с возвращаемым значением
fn add(x: i32, y: i32) -> i32 {
    x + y  // последнее выражение — возврат (без ;)
}

// Ранний возврат
fn sqrt(x: f64) -> Option<f64> {
    if x < 0.0 {
        return None;
    }
    Some(x.sqrt())
}

// Generic функция
fn first<T>(list: &[T]) -> &T {
    &list[0]
}

// Функция с closure
fn apply<F>(f: F, x: i32) -> i32
where
    F: Fn(i32) -> i32,
{
    f(x)
}

// Diverging function (никогда не возвращает управление)
fn panic() -> ! {
    panic!("This function never returns");
}

// Основная
fn main() {
    println!("{}", add(5, 3));      // 8
    println!("{:?}", sqrt(16.0));   // Some(4.0)
    println!("{}", first(&[1, 2, 3])); // 1
    println!("{}", apply(|x| x * 2, 5)); // 10
}
```
### 🏠 Домашнее задание

1. **Все типы** — объявите переменные всех скалярных и составных типов
2. **Выражения** — используйте if как выражение, верните значение в переменную
3. **Match** — напишите match для чисел (один, два-три, 4-10, остальные)
4. **Функции** — создайте generic-функцию first, возвращающую первый элемент среза

📤 **Формат сдачи**: Файл `types.rs` с кодом.

COURSE_DATA,
        ],
        [
            'title' => '1.3 Владение (Ownership) — основа Rust',
            'slug' => 'rust-1-3-ownership',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Владение (Ownership) — основа Rust

### Три правила владения

```
1. Каждое значение в Rust имеет одного владельца (owner)
2. В один момент времени может быть только один владелец
3. Когда владелец выходит из области видимости — значение удаляется
```

### Stack vs Heap

```rust
// Stack — быстрая память, LIFO
// - Размер известен во время компиляции
// - Просто push/pop
let x = 42;                // i32 — на стеке
let y = true;              // bool — на стеке
let f = 3.14;              // f64 — на стеке

// Heap — медленнее, динамический размер
// - Размер неизвестен во время компиляции
// - Выделяется allocator'ом
let s = String::from("Hello");  // String — данные на heap
let v = vec![1, 2, 3];         // Vec<i32> — данные на heap
let b = Box::new(42);           // Box<i32> — i32 на heap
```

### Move (перемещение)

```rust
fn main() {
    // String не реализует Copy — будет Move
    let s1 = String::from("hello");
    let s2 = s1;  // s1 MOVED в s2!

    // ❌ Ошибка: borrow of moved value
    // println!("{s1}");

    println!("{s2}");  // ✅ Ok

    // Copy типы — реализуют трейт Copy
    let x = 5;
    let y = x;  // x КОПИРУЕТСЯ в y (оба существуют)
    println!("x = {x}, y = {y}");  // ✅ Ok
}
```

### Clone (явное копирование)

```rust
fn main() {
    let s1 = String::from("hello");
    let s2 = s1.clone();  // явное глубокое копирование

    println!("s1 = {s1}, s2 = {s2}");  // оба существуют
}
```

### Ownership и функции

```rust
fn main() {
    let s = String::from("hello");
    takes_ownership(s);  // s MOVED в функцию
    // ❌ s больше не существует

    let x = 5;
    makes_copy(x);      // x COPY (i32 — Copy)
    println!("{x}");     // ✅ Ok
}

fn takes_ownership(some_string: String) {
    println!("{some_string}");
}  // some_string удаляется (drop вызывается)

fn makes_copy(some_integer: i32) {
    println!("{some_integer}");
}  // some_integer удаляется (тривиально)
```

### Возврат владения

```rust
fn main() {
    let s1 = gives_ownership();         // получаем владение
    let s2 = String::from("hello");
    let s3 = takes_and_gives_back(s2);  // s2 MOVED, s3 получен
}

fn gives_ownership() -> String {
    let some_string = String::from("yours");
    some_string  // возвращаем владение
}

fn takes_and_gives_back(a_string: String) -> String {
    a_string  // возвращаем владение обратно
}
```

### Ссылки и заимствование (Borrowing)

```rust
fn main() {
    let s1 = String::from("hello");
    let len = calculate_length(&s1);  // &s1 — ссылка (заимствование)
    println!("The length of '{s1}' is {len}");  // s1 всё ещё доступен
}

fn calculate_length(s: &String) -> usize {  // s — ссылка
    s.len()
}  // s не удаляется, так как не владеет
```

### Mutablе ссылки (только одна!)

```rust
fn main() {
    let mut s = String::from("hello");

    change(&mut s);
    println!("{s}");

    // ❌ Только одна изменяемая ссылка!
    let r1 = &mut s;
    // let r2 = &mut s;  // ❌ Ошибка!
    // println!("{r1} {r2}");

    // ✅ Разные области видимости
    {
        let r1 = &mut s;
    } // r1 выходит из видимости
    let r2 = &mut s;  // ✅ Ok
}

fn change(s: &mut String) {
    s.push_str(", world");
}
```

### Правила заимствования

```rust
fn main() {
    let mut s = String::from("hello");

    // 1. Можно иметь МНОГО неизменяемых ссылок
    let r1 = &s;
    let r2 = &s;
    println!("{r1} {r2}");  // последний use immutable references

    // 2. ИЛИ одну изменяемую ссылку
    let r3 = &mut s;
    println!("{r3}");

    // ❌ Нельзя смешивать!
    // let r1 = &s;
    // let r2 = &mut s;  // ❌ Ошибка!

    // 3. Ссылка всегда валидна (не может быть dangling pointer)
    // fn dangle() -> &String {  // ❌ Ошибка!
    //     let s = String::from("hello");
    //     &s
    // } // s удаляется, ссылка повисает
}
```

### Slices (срезы)

```rust
fn main() {
    let s = String::from("hello world");

    // String slices
    let hello = &s[0..5];    // "hello"
    let world = &s[6..11];   // "world"
    let whole = &s[..];      // "hello world"
    let from_start = &s[..5]; // "hello"
    let to_end = &s[6..];     // "world"

    println!("{hello} {world}");

    // &str — это срез строки
    let s2 = "hello world";  // &str (литерал)
    let first_word = first_word(&s);
    println!("First word: {first_word}");
}

fn first_word(s: &str) -> &str {
    let bytes = s.as_bytes();
    for (i, &item) in bytes.iter().enumerate() {
        if item == b' ' {
            return &s[..i];
        }
    }
    &s[..]
}
```
### 🏠 Домашнее задание

1. **Move** — продемонстрируйте перемещение владения для String
2. **Copy** — продемонстрируйте копирование для i32
3. **Borrowing** — создайте функцию, принимающую &String и возвращающую длину
4. **Mutable reference** — напишите функцию, изменяющую строку через &mut String

📤 **Формат сдачи**: Файл `ownership.rs` с кодом.

COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: Основы Rust',
            'slug' => 'quiz-rust-1-basics',
            'type' => 'quiz',
            'sort_order' => 3,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест: Основы Rust',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какая команда создаёт новый Rust проект?', 'type' => 'single', 'options' => ['rust new', 'cargo new', 'cargo init', 'rustc new'], 'correct_answer' => 1, 'explanation' => 'cargo new создаёт новый проект Rust.', 'xp' => 5],
                    ['question' => 'Что делает ключевое слово mut?', 'type' => 'single', 'options' => ['Делает переменную изменяемой', 'Удаляет переменную', 'Создаёт константу', 'Добавляет мьютекс'], 'correct_answer' => 0, 'explanation' => 'mut (mutable) делает переменную изменяемой.', 'xp' => 5],
                    ['question' => 'Что такое Shadowing в Rust?', 'type' => 'single', 'options' => ['Ошибка компиляции', 'Переопределение переменной с тем же именем', 'Тип данных', 'Ссылка на память'], 'correct_answer' => 1, 'explanation' => 'Shadowing позволяет объявить новую переменную с тем же именем, скрывая предыдущую.', 'xp' => 10],
                    ['question' => 'Сколько может быть изменяемых ссылок (&mut) в одной области?', 'type' => 'single', 'options' => ['Неограниченно', 'Только одна', 'Две', 'Ноль'], 'correct_answer' => 1, 'explanation' => 'В одной области видимости может быть только одна изменяемая ссылка.', 'xp' => 10],
                    ['question' => 'Что такое move в Rust?', 'type' => 'single', 'options' => ['Системный вызов', 'Перемещение владения', 'Копирование данных', 'Создание потока'], 'correct_answer' => 1, 'explanation' => 'Move — передача владения значением (оригинал становится недоступным).', 'xp' => 10],
                    ['question' => 'Какой тип целого числа используется по умолчанию?', 'type' => 'single', 'options' => ['i8', 'i32', 'i64', 'isize'], 'correct_answer' => 1, 'explanation' => 'По умолчанию целочисленный тип — i32.', 'xp' => 5],
                    ['question' => 'Что возвращает выражение if?', 'type' => 'single', 'options' => ['Ничего', 'Значение последнего выражения', 'Булево значение', 'Unit тип ()'], 'correct_answer' => 1, 'explanation' => 'If — выражение, возвращающее значение последнего выражения в ветке.', 'xp' => 10],
                    ['question' => 'Что такое String vs &str?', 'type' => 'single', 'options' => ['Одно и то же', 'String на heap, &str — срез/литерал', '&str на heap', 'String — только ASCII'], 'correct_answer' => 1, 'explanation' => 'String — owned строка на heap, &str — заимствованный срез или строковый литерал.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 2: LIFETIMES =====================
        [
            'title' => '2.1 Lifetime аннотации: явное указание времени жизни',
            'slug' => 'rust-2-1-lifetimes',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Lifetime аннотации: явное указание времени жизни

### Что такое lifetime

Lifetime (время жизни) — это период, в течение которого ссылка остаётся валидной. Компилятор Rust использует lifetimes для предотвращения dangling references.

### Синтаксис

```rust
// Аннотация lifetime: 'a (любое имя с апострофом)
// &'a i32  — ссылка на i32 с lifetime 'a
// &'a mut i32 — изменяемая ссылка с lifetime 'a

// Функция с lifetime — сообщаем, что возвращаемая ссылка
// живёт столько же, сколько и оба аргумента
fn longest<'a>(x: &'a str, y: &'a str) -> &'a str {
    if x.len() > y.len() { x } else { y }
}

fn main() {
    let string1 = String::from("long string is long");
    let result;
    {
        let string2 = String::from("xyz");
        result = longest(string1.as_str(), string2.as_str());
        println!("The longest string is {result}");
    }
    // ❌ result ссылается на string2, который удалён!
    // println!("{result}");
}
```

### Lifetime в структурах

```rust
// Структура может хранить ссылки, но нужно аннотировать lifetimes
struct Excerpt<'a> {
    part: &'a str,  // живёт не дольше 'a
}

impl<'a> Excerpt<'a> {
    fn level(&self) -> i32 {
        3
    }

    fn announce_and_return_part(&self, announcement: &str) -> &str {
        println!("Attention please: {announcement}");
        self.part  // lifetime self
    }
}

fn main() {
    let novel = String::from("Call me Ishmael. Some years ago...");
    let first_sentence = novel.split('.').next().unwrap();
    let excerpt = Excerpt {
        part: first_sentence,
    };
    println!("{excerpt}");
}
```

### Elision (правила неявных lifetimes)

```rust
// Elision — компилятор может сам вывести lifetimes по правилам:

// Правило 1: каждый параметр-ссылка получает свой lifetime
fn foo(x: &i32);           // fn foo<'a>(x: &'a i32);
fn bar(x: &i32, y: &i32);  // fn bar<'a, 'b>(x: &'a i32, y: &'b i32);

// Правило 2: если только один входной lifetime, он присваивается всем выходам
fn first_word(s: &str) -> &str;  // fn first_word<'a>(s: &'a str) -> &'a str;

// Правило 3: если &self, его lifetime присваивается всем выходам
impl<'a> Excerpt<'a> {
    fn announce(&self) -> &str { self.part }
    // fn announce<'b>(&'b self) -> &'b str { self.part }
}

// Когда elision не работает — нужно явно:
fn longest<'a>(x: &'a str, y: &'a str) -> &'a str;
```

### Static lifetime

```rust
// 'static — живёт всю программу
let s: &'static str = "I live forever";
// Все строковые литералы — 'static

// Static переменные
static MAX_CONNECTIONS: u32 = 100;

// Mutex static (для глобального изменяемого состояния)
use std::sync::Mutex;
static DATA: Mutex<Vec<i32>> = Mutex::new(Vec::new());

fn main() {
    DATA.lock().unwrap().push(42);
    println!("{:?}", DATA.lock().unwrap());
}

// Когда нужно 'static в трейт-bounds
fn spawn_task() {
    // Замыкание, которое живёт 'static
    let handle = std::thread::spawn(move || {
        println!("Hello from thread!");
    });
    handle.join().unwrap();
}
```

### Lifetime в generics

```rust
use std::fmt::Display;

// Комбинация lifetime + generic type
fn longest_with_announcement<'a, T>(
    x: &'a str,
    y: &'a str,
    ann: T,
) -> &'a str
where
    T: Display,
{
    println!("Announcement! {ann}");
    if x.len() > y.len() { x } else { y }
}
```
### 🏠 Домашнее задание

1. **Lifetime аннотации** — напишите функцию longest с явным lifetime
2. **Структура** — создайте структуру с полем-ссылкой и аннотацией lifetime
3. **Elision** — найдите пример, где elision работает автоматически
4. **'static** — используйте 'static для строкового литерала

📤 **Формат сдачи**: Файл `lifetimes.rs` с кодом.

COURSE_DATA,
        ],
        [
            'title' => "2.2 Trait'ы и Generics — полиморфизм в Rust",
            'slug' => 'rust-2-2-traits-generics',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Trait'ы и Generics — полиморфизм в Rust

### Что такое Trait

Trait — это набор методов, которые тип может реализовать. Аналог интерфейсов в других языках, но мощнее.

### Определение и реализация Trait

```rust
// Определяем trait
trait Summary {
    fn summarize(&self) -> String;

    // Реализация по умолчанию
    fn author(&self) -> String {
        String::from("Unknown author")
    }

    // Метод, использующий другой метод трейта
    fn summary_with_author(&self) -> String {
        format!("{} by {}", self.summarize(), self.author())
    }
}

// Реализация для структуры
struct NewsArticle {
    headline: String,
    location: String,
    author: String,
    content: String,
}

impl Summary for NewsArticle {
    fn summarize(&self) -> String {
        format!("{}, by {} ({})", self.headline, self.author, self.location)
    }

    fn author(&self) -> String {
        format!("{}", self.author)
    }
}

struct Tweet {
    username: String,
    content: String,
    reply: bool,
    retweet: bool,
}

impl Summary for Tweet {
    fn summarize(&self) -> String {
        format!("{}: {}", self.username, self.content)
    }
}
```

### Trait как параметры

```rust
// Синтаксис 1: impl Trait (для простых случаев)
fn notify(item: &impl Summary) {
    println!("Breaking news! {}", item.summarize());
}

// Синтаксис 2: Trait bound (для сложных)
fn notify<T: Summary>(item: &T) {
    println!("Breaking news! {}", item.summarize());
}

// Множественные bounds
fn notify(item: &(impl Summary + Display)) {}
fn notify<T: Summary + Display>(item: &T) {}

// Where clause (для читаемости)
fn some_function<T, U>(t: &T, u: &U) -> i32
where
    T: Display + Clone,
    U: Clone + Debug,
{
    42
}
```

### Возврат Trait

```rust
// Возврат типа, реализующего trait (только один тип!)
fn returns_summarizable() -> impl Summary {
    Tweet {
        username: String::from("horse_ebooks"),
        content: String::from("of course, as you probably already know, people"),
        reply: false,
        retweet: false,
    }
}

// Conditional impl
trait IsEven {
    fn is_even(&self) -> bool;
}

impl IsEven for i32 {
    fn is_even(&self) -> bool {
        self % 2 == 0
    }
}

// Blanket implementation — реализация для всех типов, удовлетворяющих условию
impl<T: Display> ToString for T {
    // to_string() автоматически доступен
}
```

### Derive (авто-реализация)

```rust
// Самые используемые derive макросы
#[derive(Debug, Clone, PartialEq, Eq, Hash)]
struct User {
    id: u64,
    name: String,
    email: String,
}

#[derive(Debug, Clone, Copy, PartialEq, Eq)]
enum Status {
    Active,
    Inactive,
    Banned,
}

// PartialOrd, Ord — для сортировки
// Default — значения по умолчанию
#[derive(Debug, Default, PartialOrd, Ord)]
struct Config {
    host: String,
    port: u16,
    timeout: u64,
}
```

### Generic структуры

```rust
struct Point<T> {
    x: T,
    y: T,
}

// Разные типы
struct Point2<T, U> {
    x: T,
    y: U,
}

impl<T> Point<T> {
    fn x(&self) -> &T {
        &self.x
    }
}

// Реализация для конкретного типа
impl Point<f64> {
    fn distance_from_origin(&self) -> f64 {
        (self.x.powi(2) + self.y.powi(2)).sqrt()
    }
}

// Generic enum
enum Option<T> {
    Some(T),
    None,
}

enum Result<T, E> {
    Ok(T),
    Err(E),
}

fn main() {
    let integer = Point { x: 5, y: 10 };
    let float = Point { x: 1.0, y: 4.0 };
    println!("{}", float.distance_from_origin());
}
```

### Trait Objects (dyn Trait)

```rust
// Динамическая диспетчеризация (runtime полиморфизм)
// Позволяет хранить разные типы в одной коллекции

trait Draw {
    fn draw(&self);
}

struct Button {
    label: String,
}

impl Draw for Button {
    fn draw(&self) {
        println!("Drawing button: {}", self.label);
    }
}

struct Select {
    options: Vec<String>,
}

impl Draw for Select {
    fn draw(&self) {
        println!("Drawing select with options: {:?}", self.options);
    }
}

fn main() {
    // Box<dyn Trait> — указатель на трейт-объект
    let components: Vec<Box<dyn Draw>> = vec![
        Box::new(Button { label: "OK".into() }),
        Box::new(Select { options: vec!["A".into(), "B".into()] }),
    ];

    for component in components {
        component.draw();  // динамическая диспетчеризация
    }
}

// &dyn Trait — ссылка на трейт-объект
fn render(component: &dyn Draw) {
    component.draw();
}
```

### Associated Types

```rust
// Ассоциированные типы — тип, связанный с трейтом
trait Iterator {
    type Item;  // ассоциированный тип

    fn next(&mut self) -> Option<Self::Item>;
}

struct Counter {
    count: u32,
}

impl Iterator for Counter {
    type Item = u32;

    fn next(&mut self) -> Option<Self::Item> {
        self.count += 1;
        if self.count < 10 {
            Some(self.count)
        } else {
            None
        }
    }
}
```
### 🏠 Домашнее задание

1. **Trait** — создайте trait Summary и реализуйте для двух структур
2. **Trait bound** — напишите функцию, принимающую impl Summary
3. **Derive** — используйте #[derive(Debug, Clone, PartialEq)] для структуры
4. **Trait object** — создайте Vec<Box<dyn Draw>> с разными фигурами

📤 **Формат сдачи**: Файл `traits.rs` с кодом.

COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: Lifetimes и Trait\'ы',
            'slug' => 'quiz-rust-2-lifetimes-traits',
            'type' => 'quiz',
            'sort_order' => 6,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Lifetimes и Traits',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое lifetime в Rust?', 'type' => 'single', 'options' => ['Время выполнения программы', 'Период валидности ссылки', 'Размер типа', 'Версия компилятора'], 'correct_answer' => 1, 'explanation' => 'Lifetime — период, в течение которого ссылка остаётся валидной.', 'xp' => 10],
                    ['question' => 'Что такое elision?', 'type' => 'single', 'options' => ['Ошибка компиляции', 'Правила неявного вывода lifetimes', 'Тип lifetime', 'Макрос'], 'correct_answer' => 1, 'explanation' => 'Elision — правила, по которым компилятор выводит lifetimes автоматически.', 'xp' => 10],
                    ['question' => 'Что означает &\'static str?', 'type' => 'single', 'options' => ['Временная строка', 'Строка, живущая всю программу', 'Изменяемая строка', 'Пустая строка'], 'correct_answer' => 1, 'explanation' => '\'static — ссылка, действительная на всё время работы программы.', 'xp' => 10],
                    ['question' => 'Что такое Trait в Rust?', 'type' => 'single', 'options' => ['Класс', 'Набор методов для типа', 'Структура', 'Модуль'], 'correct_answer' => 1, 'explanation' => 'Trait определяет набор методов, которые тип может реализовать (аналог интерфейса).', 'xp' => 5],
                    ['question' => 'Чем отличается impl Trait от dyn Trait?', 'type' => 'single', 'options' => ['Ничем', 'impl — статическая диспетчеризация, dyn — динамическая', 'impl — для структур, dyn — для enum', 'impl быстрее dyn'], 'correct_answer' => 1, 'explanation' => 'impl Trait — статическая диспетчеризация (мономорфизация), dyn — динамическая (vtable).', 'xp' => 15],
                    ['question' => 'Что делает derive макрос?', 'type' => 'single', 'options' => ['Создаёт структуру', 'Автоматически реализует трейт', 'Генерирует тесты', 'Оптимизирует код'], 'correct_answer' => 1, 'explanation' => '#[derive(Debug)] автоматически реализует трейт Debug для типа.', 'xp' => 10],
                    ['question' => 'Что такое associated type?', 'type' => 'single', 'options' => ['Внешний тип', 'Тип, связанный с трейтом', 'Тип-заполнитель', 'Generic параметр'], 'correct_answer' => 1, 'explanation' => 'Associated type — тип, который определяется внутри трейта (например, type Item в Iterator).', 'xp' => 10],
                    ['question' => 'Сколько реализаций может быть у типа для трейта?', 'type' => 'single', 'options' => ['Одна', 'Неограниченно', 'Две', 'Зависит от трейта'], 'correct_answer' => 0, 'explanation' => 'Один тип может реализовать трейт только один раз (coherence rule).', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 3: ОБРАБОТКА ОШИБОК =====================
        [
            'title' => '3.1 Result, Option, Pattern Matching, anyhow/thiserror',
            'slug' => 'rust-3-1-error-handling',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Result, Option, Pattern Matching, anyhow/thiserror

### Option — возможно есть значение, возможно нет

```rust
fn find_user(id: u64) -> Option<String> {
    match id {
        1 => Some(String::from("Alice")),
        2 => Some(String::from("Bob")),
        _ => None,  // пользователь не найден
    }
}

fn main() {
    // match
    match find_user(1) {
        Some(name) => println!("Found: {name}"),
        None => println!("User not found"),
    }

    // if let
    if let Some(name) = find_user(2) {
        println!("Found: {name}");
    }

    // Комбинаторы
    let name = find_user(3)
        .map(|n| n.to_uppercase())
        .unwrap_or_else(|| String::from("DEFAULT"));
    println!("{name}");

    // unwrap (осторожно! паника если None)
    // let name = find_user(99).unwrap();  // ❌ Паника!

    // expect (с сообщением)
    let name = find_user(1).expect("User should exist");
}
```

### Result — возвращаем ошибки

```rust
use std::fs::File;
use std::io::{self, Read};

// Result<T, E> = Ok(T) | Err(E)

fn read_username(path: &str) -> Result<String, io::Error> {
    let mut file = File::open(path)?;  // ? распаковывает Result
    let mut username = String::new();
    file.read_to_string(&mut username)?;
    Ok(username.trim().to_string())
}

fn main() {
    match read_username("config.txt") {
        Ok(name) => println!("Username: {name}"),
        Err(e) => eprintln!("Error: {e}"),
    }
}
```

### Оператор ? (вопросительный знак)

```rust
// ? — сокращённая обработка ошибок:
// - Ok(val) → val
// - Err(e) → return Err(e.into())

use std::fs;
use std::io;

fn read_config() -> Result<String, io::Error> {
    // Без ? :
    // let result = fs::read_to_string("config.toml");
    // let contents = match result {
    //     Ok(c) => c,
    //     Err(e) => return Err(e),
    // };

    // С ? :
    let contents = fs::read_to_string("config.toml")?;
    Ok(contents)
}

// ? работает и с Option
fn get_first_character(text: Option<&str>) -> Option<char> {
    text?.chars().next()
}
```

### Комбинаторы

```rust
fn main() {
    let result: Result<i32, &str> = Ok(42);

    // map — преобразование внутри Ok
    let doubled = result.map(|x| x * 2);

    // map_err — преобразование ошибки
    let mapped = result.map_err(|e| format!("Error: {e}"));

    // and_then — цепочка операций
    let final_result = result
        .and_then(|x| if x > 0 { Ok(x * 2) } else { Err("negative") })
        .map(|x| x + 1);

    // or_else — альтернатива при ошибке
    let with_fallback = result.or_else(|_| Ok(0));

    // unwrap_or — значение по умолчанию
    let val = result.unwrap_or(0);

    // unwrap_or_else — closure для вычисления значения
    let val = result.unwrap_or_else(|_| 42);
}
```

### thiserror — derive для ошибок

```toml
[dependencies]
thiserror = "1"
```

```rust
use thiserror::Error;

#[derive(Error, Debug)]
pub enum ApiError {
    #[error("User not found: {0}")]
    NotFound(u64),

    #[error("Unauthorized access")]
    Unauthorized,

    #[error("Validation error: {0}")]
    Validation(String),

    #[error("Network error: {source}")]
    Network {
        #[from]
        source: reqwest::Error,
    },

    #[error("Database error: {0}")]
    Database(#[from] sqlx::Error),
}
```

### anyhow — удобная работа с ошибками

```toml
[dependencies]
anyhow = "1"
```

```rust
use anyhow::{Context, Result, bail};

// Result<T> = anyhow::Result<T> (ошибка — Box<dyn Error>)

fn read_config() -> Result<String> {
    let path = "config.toml";
    let content = std::fs::read_to_string(path)
        .with_context(|| format!("Failed to read config from {path}"))?;

    if content.is_empty() {
        bail!("Config file is empty");
    }

    Ok(content)
}

fn main() -> Result<()> {
    let config = read_config()?;
    println!("Config: {config}");
    Ok(())
}
```

### Custom Error Handling Strategy

```rust
use std::fmt;

#[derive(Debug)]
struct AppError {
    code: u32,
    message: String,
}

impl fmt::Display for AppError {
    fn fmt(&self, f: &mut fmt::Formatter<'_>) -> fmt::Result {
        write!(f, "[{}] {}", self.code, self.message)
    }
}

impl std::error::Error for AppError {}

fn process_user(id: u64) -> Result<String, AppError> {
    if id == 0 {
        return Err(AppError {
            code: 400,
            message: "Invalid user ID".into(),
        });
    }
    Ok(format!("User {id} processed"))
}
```
### 🏠 Домашнее задание

1. **Option** — используйте Option<T> с match, if let, unwrap_or
2. **Result** — используйте Result<T, E> с оператором ?
3. **anyhow** — используйте anyhow для упрощения работы с ошибками
4. **thiserror** — создайте enum ошибок с derive(Error)

📤 **Формат сдачи**: Файл `errors.rs` с кодом.

COURSE_DATA,
        ],
        [
            'title' => '3.2 Модульная система, Cargo Workspace, Features',
            'slug' => 'rust-3-2-modules-cargo',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Модульная система, Cargo Workspace, Features

### Модульная система

```rust
// src/lib.rs
pub mod auth;
pub mod db;
pub mod api;

// или inline
mod utils {
    pub fn helper() {
        println!("Helper function");
    }

    // приватная функция (не доступна вне модуля)
    fn internal() {}
}

// Вложенные модули
pub mod models {
    pub mod user {
        pub struct User {
            pub name: String,
            email: String,  // приватное поле
        }

        impl User {
            pub fn new(name: String, email: String) -> Self {
                Self { name, email }
            }

            pub fn email(&self) -> &str {
                &self.email
            }
        }
    }

    pub(crate) mod internal {
        // Доступен только внутри текущего крейта
        pub fn internal_only() {}
    }
}
```

### Структура большого проекта

```
my-crate/
├── Cargo.toml
├── src/
│   ├── lib.rs              # Корневой модуль библиотеки
│   ├── main.rs             # Корневой модуль бинарника
│   ├── auth/
│   │   ├── mod.rs          # pub mod auth;
│   │   ├── login.rs
│   │   ├── register.rs
│   │   └── oauth.rs
│   ├── models/
│   │   ├── mod.rs
│   │   ├── user.rs
│   │   └── post.rs
│   └── utils.rs
├── tests/
│   ├── common/
│   │   └── mod.rs
│   ├── integration_test.rs
│   └── api_test.rs
└── examples/
    ├── basic_usage.rs
    └── advanced.rs
```

### Пути и видимость

```rust
// Абсолютный путь (crate)
use crate::models::user::User;

// Относительный путь (self, super)
use super::auth::login;
use self::utils::helper;

// Re-exports
pub use self::models::user::User as AppUser;

// External crate
use serde::{Serialize, Deserialize};
use tokio::time::{sleep, Duration};

// Вложенный use
use std::{
    collections::{HashMap, HashSet},
    sync::{Arc, Mutex},
    io::{self, Read},
};
```

### Cargo Workspace

```toml
# Cargo.toml (корневой workspace)
[workspace]
members = [
    "crates/core",
    "crates/api",
    "crates/cli",
    "crates/macros",
]

resolver = "2"

# crates/core/Cargo.toml
[package]
name = "my-core"
version = "0.1.0"

[dependencies]
serde = { version = "1", features = ["derive"] }
thiserror = "1"

# crates/api/Cargo.toml
[package]
name = "my-api"
version = "0.1.0"

[dependencies]
my-core = { path = "../core" }
actix-web = "4"
serde = "1"

# crates/cli/Cargo.toml
[package]
name = "my-cli"
version = "0.1.0"

[dependencies]
my-core = { path = "../core" }
my-api = { path = "../api" }
clap = { version = "4", features = ["derive"] }
```

### Cargo Features

```toml
[package]
name = "my-crate"

[features]
default = ["std"]
std = []
full = ["std", "serde", "async"]
serde = ["dep:serde", "dep:serde_json"]
async = ["dep:tokio"]
wasm = ["dep:wasm-bindgen"]

[dependencies]
serde = { version = "1", optional = true }
serde_json = { version = "1", optional = true }
tokio = { version = "1", optional = true, features = ["full"] }
wasm-bindgen = { version = "0.2", optional = true }

[target.'cfg(target_arch = "wasm32")'.dependencies]
wasm-bindgen = "0.2"
```

```rust
// Код с conditional compilation
#[cfg(feature = "serde")]
use serde::{Serialize, Deserialize};

#[cfg(feature = "serde")]
#[derive(Serialize, Deserialize)]
struct Config {
    host: String,
    port: u16,
}

#[cfg(not(feature = "serde"))]
struct Config {
    host: String,
    port: u16,
}

// Целевые платформы
#[cfg(target_os = "linux")]
fn connect() { /* Linux-specific */ }

#[cfg(target_os = "macos")]
fn connect() { /* macOS-specific */ }

#[cfg(target_os = "windows")]
fn connect() { /* Windows-specific */ }

#[cfg(debug_assertions)]
fn debug_only() {
    println!("Debug mode");
}
```

### Build Scripts

```rust
// build.rs (в корне проекта)
use std::env;
use std::fs;
use std::path::Path;

fn main() {
    println!("cargo:rerun-if-changed=build.rs");
    println!("cargo:rerun-if-changed=proto/");

    // Генерация кода из protobuf
    prost_build::compile_protos(
        &["proto/service.proto"],
        &["proto/"],
    ).unwrap();

    // Версия сборки
    let git_hash = std::process::Command::new("git")
        .args(["rev-parse", "--short", "HEAD"])
        .output()
        .map(|o| String::from_utf8_lossy(&o.stdout).trim().to_string())
        .unwrap_or_else(|_| "unknown".into());

    println!("cargo:rustc-env=GIT_HASH={git_hash}");

    // Условная компиляция зависимостей от ОС
    if env::var("CARGO_CFG_TARGET_OS").unwrap() == "linux" {
        println!("cargo:rustc-link-lib=udev");
    }
}
```
### 🏠 Домашнее задание

1. **Модули** — создайте библиотеку с модульной структурой (auth, models, utils)
2. **Re-exports** — используйте pub use для удобного API
3. **Workspace** — создайте workspace из 2 крейтов (core и api)
4. **Features** — добавьте optional features с cfg атрибутами

📤 **Формат сдачи**: Структура проекта с модулями.

COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: Обработка ошибок и модули',
            'slug' => 'quiz-rust-3-errors-modules',
            'type' => 'quiz',
            'sort_order' => 9,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Обработка ошибок и модули',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что делает оператор ? в Rust?', 'type' => 'single', 'options' => ['Тернарный оператор', 'Распаковывает Result/Option или возвращает ошибку', 'Создаёт переменную', 'Добавляет null check'], 'correct_answer' => 1, 'explanation' => '? распаковывает Ok(T)/Some(T) или возвращает Err(E)/None из функции.', 'xp' => 10],
                    ['question' => 'Какая библиотека для derive-based error handling?', 'type' => 'single', 'options' => ['anyhow', 'thiserror', 'error-chain', 'failure'], 'correct_answer' => 1, 'explanation' => 'thiserror — derive макрос для создания кастомных типов ошибок.', 'xp' => 10],
                    ['question' => 'Что делает unwrap()?', 'type' => 'single', 'options' => ['Разворачивает Option/Result', 'Вызывает панику при None/Err', 'Оба варианта', 'Ничего'], 'correct_answer' => 2, 'explanation' => 'unwrap() возвращает значение или паникует, если это None/Err.', 'xp' => 5],
                    ['question' => 'Какое ключевое слово для приватных элементов в модуле?', 'type' => 'single', 'options' => ['private', 'internal', 'По умолчанию приватные', 'pub(crate)'], 'correct_answer' => 2, 'explanation' => 'В Rust всё приватно по умолчанию. pub делает публичным.', 'xp' => 10],
                    ['question' => 'Что делает super:: в путях?', 'type' => 'single', 'options' => ['Обращается к родительскому модулю', 'Обращается к корню', 'Вызывает super-функцию', 'Создаёт супер-тип'], 'correct_answer' => 0, 'explanation' => 'super:: обращается к родительскому модулю (аналог .. в файловой системе).', 'xp' => 10],
                    ['question' => 'Что такое Cargo Workspace?', 'type' => 'single', 'options' => ['Физический офис', 'Группа связанных пакетов', 'CI система', 'Репозиторий'], 'correct_answer' => 1, 'explanation' => 'Workspace — группа связанных крейтов, разделяющих Cargo.lock и target директорию.', 'xp' => 10],
                    ['question' => 'Что делает cfg feature?', 'type' => 'single', 'options' => ['Конфигурирует сеть', 'Условная компиляция', 'Создаёт фичу', 'Оптимизирует код'], 'correct_answer' => 1, 'explanation' => '#[cfg(feature = "serde")] включает код только когда включена фича.', 'xp' => 15],
                    ['question' => 'Что такое re-export (pub use)?', 'type' => 'single', 'options' => ['Удаление экспорта', 'Повторный экспорт как публичный', 'Импорт модуля', 'Создание псевдонима'], 'correct_answer' => 1, 'explanation' => 'pub use re-экспортирует символ как публичный для внешних пользователей.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 4: КОНКУРЕНТНОСТЬ =====================
        [
            'title' => '4.1 Threads, async/await, Tokio — асинхронный Rust',
            'slug' => 'rust-4-1-concurrency',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Threads, async/await, Tokio — асинхронный Rust

### Потоки (std::thread)

```rust
use std::thread;
use std::time::Duration;

fn main() {
    // Создание потока
    let handle = thread::spawn(|| {
        for i in 1..10 {
            println!("Thread: {i}");
            thread::sleep(Duration::from_millis(1));
        }
    });

    // Главный поток
    for i in 1..5 {
        println!("Main: {i}");
        thread::sleep(Duration::from_millis(1));
    }

    handle.join().unwrap(); // ждём завершения потока
}

// Передача данных в поток
fn main() {
    let data = vec![1, 2, 3, 4, 5];

    let handle = thread::spawn(move || {  // move — захватываем владение
        println!("Data: {data:?}");
    });

    handle.join().unwrap();
    // data больше недоступен (moved)

    // Scoped threads (не нужно move)
    let data = vec![1, 2, 3];
    thread::scope(|scope| {
        scope.spawn(|| {
            println!("{data:?}");  // заимствование, не move
        });
        scope.spawn(|| {
            println!("{data:?}");  // несколько потоков
        });
    });
}
```

### Каналы (mpsc)

```rust
use std::sync::mpsc;
use std::thread;

fn main() {
    let (tx, rx) = mpsc::channel();

    // Несколько отправителей
    let tx1 = tx.clone();
    thread::spawn(move || {
        tx1.send("Message from thread 1").unwrap();
    });

    thread::spawn(move || {
        tx.send("Message from thread 2").unwrap();
    });

    // Получатель
    for received in rx {
        println!("Got: {received}");
    }
}
```

### Async/await

```rust
// async — определяется асинхронная функция
// .await — ожидание результата

use tokio::time::{sleep, Duration};

async fn fetch_data(id: u32) -> String {
    println!("Fetching data {id}...");
    sleep(Duration::from_millis(100)).await;
    format!("Data {id}")
}

#[tokio::main]
async fn main() {
    // Последовательное выполнение
    let data1 = fetch_data(1).await;
    let data2 = fetch_data(2).await;
    println!("{data1}, {data2}");

    // Параллельное выполнение (конкурентно)
    let (result1, result2) = tokio::join!(
        fetch_data(1),
        fetch_data(2),
    );
    println!("{result1}, {result2}");

    // Много concurrent задач
    let handles: Vec<_> = (0..10)
        .map(|i| tokio::spawn(fetch_data(i)))
        .collect();

    for handle in handles {
        let result = handle.await.unwrap();
        println!("{result}");
    }
}
```

### Tokio Runtime

```toml
[dependencies]
tokio = { version = "1", features = ["full"] }
```

```rust
// Основные компоненты Tokio
// - Runtime — планировщик задач
// - Tasks — лёгкие потоки
// - Channels — mpsc, oneshot, broadcast, watch
// - I/O — async файлы, TCP, UDP
// - Time — sleep, interval, timeout
// - Sync — Mutex, RwLock, Barrier, Semaphore

use tokio::sync::Semaphore;
use std::sync::Arc;

#[tokio::main]
async fn main() {
    // Лимит конкурентных запросов
    let semaphore = Arc::new(Semaphore::new(5));
    let mut handles = vec![];

    for i in 0..20 {
        let permit = semaphore.clone().acquire_owned().await.unwrap();
        handles.push(tokio::spawn(async move {
            do_work(i).await;
            drop(permit);  // освобождаем разрешение
        }));
    }

    for handle in handles {
        handle.await.unwrap();
    }
}

async fn do_work(id: u32) -> String {
    tokio::time::sleep(Duration::from_millis(100)).await;
    format!("Work {id} done")
}
```

### Send и Sync — гарантии безопасности

```rust
// Send — тип можно передавать между потоками
// Sync — на тип можно ссылаться из нескольких потоков (&T: Send)

// Большинство типов Send + Sync автоматически:
let x: i32 = 42;  // Send + Sync
let s: Arc<String> = Arc::new("hello".into());  // Send + Sync

// Rc (Reference Counted) — НЕ Send (не для потоков!)
// let rc = Rc::new(42);  // ❌ не Send

// Mutex — делает тип Sync
use std::sync::Mutex;
let counter = Arc::new(Mutex::new(0));

let mut handles = vec![];
for _ in 0..10 {
    let counter = counter.clone();
    handles.push(thread::spawn(move || {
        let mut num = counter.lock().unwrap();
        *num += 1;
    }));
}

for handle in handles {
    handle.join().unwrap();
}
println!("Result: {}", *counter.lock().unwrap());
```

### Практический пример: веб-скрапер

```rust
use reqwest;
use tokio::task;

async fn fetch_url(url: &str) -> Result<String, reqwest::Error> {
    let response = reqwest::get(url).await?;
    let body = response.text().await?;
    Ok(body)
}

#[tokio::main]
async fn main() -> Result<(), Box<dyn std::error::Error>> {
    let urls = vec![
        "https://httpbin.org/ip",
        "https://httpbin.org/user-agent",
        "https://httpbin.org/headers",
    ];

    let mut tasks = vec![];
    for url in urls {
        tasks.push(tokio::spawn(async move {
            match fetch_url(url).await {
                Ok(body) => println!("{url}: {body}"),
                Err(e) => eprintln!("Error: {e}"),
            }
        }));
    }

    for task in tasks {
        task.await?;
    }

    Ok(())
}
```
### 🏠 Домашнее задание

1. **Thread** — создайте 2 потока через thread::spawn с move
2. **Каналы** — отправьте сообщение из потока через mpsc::channel
3. **Tokio** — напишите async функцию и запустите через #[tokio::main]
4. **join!** — выполните 2 async функции параллельно через tokio::join!

📤 **Формат сдачи**: Файл `concurrency.rs` с кодом.

COURSE_DATA,
        ],
        [
            'title' => '4.2 Unsafe Rust, FFI, Raw Pointers',
            'slug' => 'rust-4-2-unsafe-ffi',
            'type' => 'text',
            'sort_order' => 11,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Unsafe Rust, FFI, Raw Pointers

### Когда нужен unsafe

```rust
// Unsafe Rust — 5 суперспособностей:
// 1. Разыменование raw pointer (*const T, *mut T)
// 2. Вызов unsafe функции (включая extern)
// 3. Доступ к mutable static переменным
// 4. Реализация unsafe трейта
// 5. Доступ к полям union

// Unsafe НЕ отключает borrow checker!
// Unsafe — обещание компилятору: "Я проверил, всё в порядке"
```

### Raw Pointers

```rust
fn main() {
    let mut x = 42;
    let r1 = &x as *const i32;    // const raw pointer
    let r2 = &mut x as *mut i32;  // mutable raw pointer

    // ❌ Нельзя разыменовать raw pointer в safe коде
    // println!("{}", *r1);

    unsafe {
        println!("r1 = {}", *r1);
        *r2 = 100;
        println!("r2 = {}", *r2);
    }
}

// Создание dangling pointer (осторожно!)
fn dangerous() {
    let mut data = vec![1, 2, 3];
    let ptr = data.as_mut_ptr();

    unsafe {
        *ptr = 42;  // меняем первый элемент
    }

    // data всё ещё владеет памятью
    println!("{data:?}");  // [42, 2, 3]
}
```

### FFI — вызов C кода

```rust
// Вызов C функции из libc
extern "C" {
    fn abs(input: i32) -> i32;
    fn strlen(s: *const u8) -> usize;
}

fn main() {
    unsafe {
        println!("abs(-42): {}", abs(-42));
        let s = "Hello\0";  // null-terminated!
        let len = strlen(s.as_ptr());
        println!("len: {len}");
    }
}
```

### Создание C bindings

```c
// C header (math_utils.h)
#ifndef MATH_UTILS_H
#define MATH_UTILS_H

double multiply(double a, double b);
void greet(const char* name);

#endif

// C implementation (math_utils.c)
#include "math_utils.h"
#include <stdio.h>

double multiply(double a, double b) {
    return a * b;
}

void greet(const char* name) {
    printf("Hello, %s!\n", name);
}
```

```rust
// build.rs
fn main() {
    cc::Build::new()
        .file("c_src/math_utils.c")
        .compile("math_utils");
}

// main.rs
#[link(name = "math_utils", kind = "static")]
extern "C" {
    fn multiply(a: f64, b: f64) -> f64;
    fn greet(name: *const u8);
}

fn main() {
    unsafe {
        let result = multiply(3.0, 4.0);
        println!("3 * 4 = {result}");

        let name = "Rust\0".as_ptr();
        greet(name);
    }
}
```

### Реализация Unsafe трейта

```rust
// Send и Sync — unsafe трейты (не для всех типов)

use std::ptr;

struct RawBuffer {
    ptr: *mut u8,
    len: usize,
}

// RawBuffer содержит raw pointer, поэтому не Send и не Sync по умолчанию
// Мы гарантируем, что он безопасен для передачи между потоками
unsafe impl Send for RawBuffer {}
unsafe impl Sync for RawBuffer {}

impl RawBuffer {
    fn new(size: usize) -> Self {
        let mut vec = vec![0u8; size];
        let ptr = vec.as_mut_ptr();
        std::mem::forget(vec);  // предотвращаем drop Vec
        RawBuffer { ptr, len: size }
    }

    fn as_slice(&self) -> &[u8] {
        unsafe { std::slice::from_raw_parts(self.ptr, self.len) }
    }
}

impl Drop for RawBuffer {
    fn drop(&mut self) {
        unsafe {
            drop(Vec::from_raw_parts(self.ptr, self.len, self.len));
        }
    }
}
```

### FFI с Complex Types

```rust
use std::ffi::{CStr, CString};

// Репрезентация Rust структур для C
#[repr(C)]
struct Point {
    x: f64,
    y: f64,
}

extern "C" {
    fn compute_distance(p1: *const Point, p2: *const Point) -> f64;
    fn process_string(s: *const u8) -> *const u8;
}

fn main() {
    // Передача структур
    let p1 = Point { x: 0.0, y: 0.0 };
    let p2 = Point { x: 3.0, y: 4.0 };

    unsafe {
        let dist = compute_distance(&p1, &p2);
        println!("Distance: {dist}");

        // Передача строк
        let input = CString::new("Hello from Rust").unwrap();
        let result = process_string(input.as_ptr());
        let result_cstr = CStr::from_ptr(result);
        println!("Result: {}", result_cstr.to_string_lossy());
    }
}
```

### Практика: безопасная обёртка для C библиотеки

```rust
use std::ffi::{CStr, CString};
use std::marker::PhantomData;
use std::ptr;

// C API
extern "C" {
    fn database_open(path: *const u8) -> *mut std::ffi::c_void;
    fn database_query(db: *mut std::ffi::c_void, query: *const u8) -> *const u8;
    fn database_close(db: *mut std::ffi::c_void);
}

// Безопасная обёртка
pub struct Database {
    inner: *mut std::ffi::c_void,
    // Не Send/Sync, чтобы не передавать между потоками
    _nosync: PhantomData<*mut ()>,
}

impl Database {
    pub fn open(path: &str) -> Result<Self, String> {
        let cpath = CString::new(path).map_err(|_| "Invalid path")?;
        unsafe {
            let inner = database_open(cpath.as_ptr());
            if inner.is_null() {
                Err("Failed to open database".into())
            } else {
                Ok(Database {
                    inner,
                    _nosync: PhantomData,
                })
            }
        }
    }

    pub fn query(&self, query: &str) -> Result<String, String> {
        let cquery = CString::new(query).map_err(|_| "Invalid query")?;
        unsafe {
            let result = database_query(self.inner, cquery.as_ptr());
            if result.is_null() {
                Err("Query failed".into())
            } else {
                Ok(CStr::from_ptr(result).to_string_lossy().into())
            }
        }
    }
}

impl Drop for Database {
    fn drop(&mut self) {
        unsafe { database_close(self.inner); }
    }
}
```
### 🏠 Домашнее задание

1. **Raw pointers** — создайте raw pointer и разыменуйте в unsafe блоке
2. **FFI** — вызовите C функцию abs() из libc
3. **Build script** — создайте build.rs для компиляции C кода
4. **Безопасная обёртка** — оберните unsafe C API в безопасный Rust-интерфейс

📤 **Формат сдачи**: Файл `unsafe.rs` с кодом + build.rs.

COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: Конкурентность и Unsafe Rust',
            'slug' => 'quiz-rust-4-concurrency-unsafe',
            'type' => 'quiz',
            'sort_order' => 12,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Конкурентность и Unsafe',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое Tokio?', 'type' => 'single', 'options' => ['Веб-сервер', 'Асинхронный runtime для Rust', 'База данных', 'HTTP клиент'], 'correct_answer' => 1, 'explanation' => 'Tokio — асинхронный runtime для Rust (планировщик задач, I/O, таймеры).', 'xp' => 10],
                    ['question' => 'Что делает move в thread::spawn?', 'type' => 'single', 'options' => ['Копирует данные', 'Перемещает владение в поток', 'Создаёт мьютекс', 'Блокирует поток'], 'correct_answer' => 1, 'explanation' => 'move захватывает переменные по значению, перемещая их в замыкание потока.', 'xp' => 10],
                    ['question' => 'Что такое Send?', 'type' => 'single', 'options' => ['Тип можно отправлять по сети', 'Тип можно передавать между потоками', 'Тип можно сериализовать', 'Тип можно скопировать'], 'correct_answer' => 1, 'explanation' => 'Send — типаж, означающий, что тип можно передать в другой поток.', 'xp' => 10],
                    ['question' => 'Что можно делать только в unsafe блоке?', 'type' => 'single', 'options' => ['Создавать потоки', 'Разыменовывать raw pointer', 'Вызывать функции', 'Создавать структуры'], 'correct_answer' => 1, 'explanation' => 'Разыменование raw pointer — одна из 5 суперспособностей unsafe.', 'xp' => 10],
                    ['question' => 'Что такое FFI?', 'type' => 'single', 'options' => ['Фреймворк', 'Foreign Function Interface — вызов C кода', 'Файловая система', 'Формат данных'], 'correct_answer' => 1, 'explanation' => 'FFI (Foreign Function Interface) — механизм вызова функций из других языков (обычно C).', 'xp' => 10],
                    ['question' => 'Что делает #[repr(C)]?', 'type' => 'single', 'options' => ['Увеличивает скорость', 'Выравнивание как в C', 'Создаёт C код', 'Добавляет логирование'], 'correct_answer' => 1, 'explanation' => '#[repr(C)] гарантирует совместимость с C ABI.', 'xp' => 15],
                    ['question' => 'Какой примитив синхронизации в Tokio для лимита запросов?', 'type' => 'single', 'options' => ['Mutex', 'Semaphore', 'Barrier', 'RwLock'], 'correct_answer' => 1, 'explanation' => 'Semaphore — ограничивает количество одновременных доступов.', 'xp' => 15],
                    ['question' => 'Что делает mpsc::channel?', 'type' => 'single', 'options' => ['Создаёт TCP канал', 'Создаёт канал для передачи сообщений', 'Создаёт HTTP канал', 'Шифрует канал'], 'correct_answer' => 1, 'explanation' => 'mpsc (multiple producer, single consumer) — канал для передачи сообщений между потоками.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 5: ВЕБ-РАЗРАБОТКА =====================
        [
            'title' => '5.1 Actix-web и Axum: веб-серверы, API, middleware',
            'slug' => 'rust-5-1-web-servers',
            'type' => 'text',
            'sort_order' => 13,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Actix-web и Axum: веб-серверы, API, middleware

### Axum — современный веб-фреймворк

```toml
[dependencies]
axum = "0.7"
tokio = { version = "1", features = ["full"] }
serde = { version = "1", features = ["derive"] }
tower-http = { version = "0.5", features = ["cors", "trace"] }
sqlx = { version = "0.7", features = ["runtime-tokio", "postgres"] }
tracing = "0.1"
tracing-subscriber = "0.3"
```

```rust
// src/main.rs
use axum::{
    extract::{Path, Query, State},
    http::StatusCode,
    response::Json,
    routing::{get, post},
    Router,
};
use serde::{Deserialize, Serialize};
use std::sync::Arc;
use tokio::sync::Mutex;

#[derive(Clone)]
struct AppState {
    db: Arc<Mutex<Vec<Product>>>,
}

#[derive(Debug, Serialize, Deserialize, Clone)]
struct Product {
    id: u64,
    name: String,
    price: f64,
}

#[derive(Deserialize)]
struct ProductQuery {
    page: Option<u32>,
    limit: Option<u32>,
    search: Option<String>,
}

#[derive(Serialize)]
struct ApiResponse<T: Serialize> {
    success: bool,
    data: T,
    message: Option<String>,
}

// GET /products
async fn list_products(
    State(state): State<AppState>,
    Query(query): Query<ProductQuery>,
) -> Json<ApiResponse<Vec<Product>>> {
    let db = state.db.lock().await;
    let page = query.page.unwrap_or(1);
    let limit = query.limit.unwrap_or(20);

    let products: Vec<Product> = db.iter()
        .filter(|p| {
            if let Some(ref search) = query.search {
                p.name.to_lowercase().contains(&search.to_lowercase())
            } else {
                true
            }
        })
        .skip(((page - 1) * limit) as usize)
        .take(limit as usize)
        .cloned()
        .collect();

    Json(ApiResponse {
        success: true,
        data: products,
        message: None,
    })
}

// GET /products/:id
async fn get_product(
    State(state): State<AppState>,
    Path(id): Path<u64>,
) -> Result<Json<ApiResponse<Product>>, StatusCode> {
    let db = state.db.lock().await;
    db.iter()
        .find(|p| p.id == id)
        .cloned()
        .map(|product| Json(ApiResponse {
            success: true,
            data: product,
            message: None,
        }))
        .ok_or(StatusCode::NOT_FOUND)
}

// POST /products
async fn create_product(
    State(state): State<AppState>,
    Json(product): Json<Product>,
) -> (StatusCode, Json<ApiResponse<Product>>) {
    let mut db = state.db.lock().await;
    db.push(product.clone());
    (
        StatusCode::CREATED,
        Json(ApiResponse {
            success: true,
            data: product,
            message: Some("Product created".into()),
        }),
    )
}

// DELETE /products/:id
async fn delete_product(
    State(state): State<AppState>,
    Path(id): Path<u64>,
) -> StatusCode {
    let mut db = state.db.lock().await;
    if let Some(pos) = db.iter().position(|p| p.id == id) {
        db.remove(pos);
        StatusCode::NO_CONTENT
    } else {
        StatusCode::NOT_FOUND
    }
}

#[tokio::main]
async fn main() {
    tracing_subscriber::init();

    let state = AppState {
        db: Arc::new(Mutex::new(Vec::new())),
    };

    let app = Router::new()
        .route("/api/products", get(list_products).post(create_product))
        .route("/api/products/{id}", get(get_product).delete(delete_product))
        .route("/health", get(|| async { Json(serde_json::json!({"status": "ok"})) }))
        .layer(tower_http::cors::CorsLayer::permissive())
        .layer(tower_http::trace::TraceLayer::new_for_http())
        .with_state(state);

    let listener = tokio::net::TcpListener::bind("0.0.0.0:3000").await.unwrap();
    println!("Server running on http://0.0.0.0:3000");
    axum::serve(listener, app).await.unwrap();
}
```

### Middleware

```rust
use axum::{
    extract::Request,
    middleware::{self, Next},
    response::Response,
};

// Auth middleware
async fn auth_middleware(
    mut request: Request,
    next: Next,
) -> Result<Response, StatusCode> {
    let auth_header = request
        .headers()
        .get("Authorization")
        .and_then(|value| value.to_str().ok())
        .ok_or(StatusCode::UNAUTHORIZED)?;

    if !auth_header.starts_with("Bearer ") {
        return Err(StatusCode::UNAUTHORIZED);
    }

    let token = &auth_header[7..];
    // Проверить токен...
    request.extensions_mut().insert(UserId(42));

    Ok(next.run(request).await)
}

// Logger middleware
async fn logger_middleware(
    request: Request,
    next: Next,
) -> Response {
    let method = request.method().clone();
    let uri = request.uri().clone();
    let start = std::time::Instant::now();

    let response = next.run(request).await;

    let duration = start.elapsed();
    tracing::info!("{method} {uri} - {} ({duration:?})", response.status());

    response
}

// Подключение
let app = Router::new()
    .route("/api/products", get(list_products))
    .route_layer(middleware::from_fn(auth_middleware))
    .layer(middleware::from_fn(logger_middleware));
```

### SQLx — работа с БД

```rust
use sqlx::postgres::PgPoolOptions;

#[derive(Debug, sqlx::FromRow, Serialize, Deserialize)]
struct User {
    id: i64,
    name: String,
    email: String,
    created_at: chrono::DateTime<chrono::Utc>,
}

async fn setup_database() -> Result<PgPool, sqlx::Error> {
    let pool = PgPoolOptions::new()
        .max_connections(10)
        .connect("postgresql://user:password@localhost/mydb")
        .await?;

    sqlx::query(
        r#"
        CREATE TABLE IF NOT EXISTS users (
            id BIGSERIAL PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            created_at TIMESTAMPTZ DEFAULT NOW()
        )
        "#
    )
    .execute(&pool)
    .await?;

    Ok(pool)
}

async fn get_user(pool: &PgPool, user_id: i64) -> Result<User, sqlx::Error> {
    sqlx::query_as::<_, User>("SELECT * FROM users WHERE id = $1")
        .bind(user_id)
        .fetch_one(pool)
        .await
}
```

### Actix-web (альтернатива)

```rust
use actix_web::{get, post, web, App, HttpServer, Responder, HttpResponse};

#[get("/api/products")]
async fn get_products() -> impl Responder {
    HttpResponse::Ok().json(serde_json::json!({
        "products": vec!["Rust", "Actix", "Tokio"]
    }))
}

#[post("/api/products")]
async fn create_product(product: web::Json<Product>) -> impl Responder {
    HttpResponse::Created().json(product.into_inner())
}

#[actix_web::main]
async fn main() -> std::io::Result<()> {
    HttpServer::new(|| {
        App::new()
            .service(get_products)
            .service(create_product)
    })
    .bind("0.0.0.0:8080")?
    .run()
    .await
}
```
### 🏠 Домашнее задание

1. **Axum** — создайте веб-сервер с 3 эндпоинтами (GET, POST, DELETE)
2. **State** — используйте State<AppState> для хранения данных
3. **Middleware** — добавьте middleware для логирования
4. **SQLx** — подключите SQLx для работы с PostgreSQL

📤 **Формат сдачи**: Код веб-сервера на Axum.

COURSE_DATA,
        ],
        [
            'title' => '5.2 Serde, базы данных (Diesel, SQLx), Redis',
            'slug' => 'rust-5-2-serde-databases',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Serde, базы данных (Diesel, SQLx), Redis

### Serde — сериализация/десериализация

```toml
[dependencies]
serde = { version = "1", features = ["derive"] }
serde_json = "1"
serde_yaml = "0.9"
toml = "0.8"
```

```rust
use serde::{Deserialize, Serialize};
use std::collections::HashMap;

#[derive(Debug, Serialize, Deserialize)]
struct Config {
    server: ServerConfig,
    database: DatabaseConfig,
    features: Vec<String>,
}

#[derive(Debug, Serialize, Deserialize)]
struct ServerConfig {
    host: String,
    port: u16,
    #[serde(default = "default_workers")]
    workers: usize,
    #[serde(skip_serializing_if = "Option::is_none")]
    ssl_cert: Option<String>,
}

#[derive(Debug, Serialize, Deserialize)]
struct DatabaseConfig {
    url: String,
    #[serde(default = "default_max_connections")]
    max_connections: u32,
    #[serde(rename = "connection_timeout")]
    connection_timeout_secs: u64,
}

fn default_workers() -> usize { 4 }
fn default_max_connections() -> u32 { 10 }

fn main() {
    // JSON
    let config = Config {
        server: ServerConfig {
            host: "0.0.0.0".into(),
            port: 8080,
            workers: 8,
            ssl_cert: None,
        },
        database: DatabaseConfig {
            url: "postgresql://localhost/mydb".into(),
            max_connections: 20,
            connection_timeout_secs: 30,
        },
        features: vec!["auth".into(), "api".into()],
    };

    let json = serde_json::to_string_pretty(&config).unwrap();
    println!("JSON:\n{json}");

    let parsed: Config = serde_json::from_str(&json).unwrap();
    println!("Parsed: {parsed:?}");

    // YAML
    let yaml = serde_yaml::to_string(&config).unwrap();
    println!("YAML:\n{yaml}");

    // TOML
    let toml = toml::to_string(&config).unwrap();
    println!("TOML:\n{toml}");
}

// Кастомный парсер
#[derive(Debug, Serialize, Deserialize)]
struct Product {
    name: String,
    #[serde(deserialize_with = "parse_price")]
    price: f64,
    #[serde(default)]
    tags: Vec<String>,
}

fn parse_price<'de, D>(deserializer: D) -> Result<f64, D::Error>
where
    D: serde::Deserializer<'de>,
{
    // Может быть строкой "$19.99" или числом 19.99
    #[derive(Deserialize)]
    #[serde(untagged)]
    enum Price {
        Number(f64),
        String(String),
    }

    match Price::deserialize(deserializer)? {
        Price::Number(n) => Ok(n),
        Price::String(s) => Ok(s.trim_start_matches('$').parse().unwrap_or(0.0)),
    }
}
```

### SQLx — асинхронный PostgreSQL/SQLite

```rust
use sqlx::postgres::PgPool;
use sqlx::FromRow;

#[derive(Debug, FromRow, Serialize, Deserialize)]
struct User {
    id: i64,
    username: String,
    email: String,
    is_active: bool,
    created_at: chrono::DateTime<chrono::Utc>,
}

impl User {
    async fn create(pool: &PgPool, username: &str, email: &str) -> Result<Self, sqlx::Error> {
        sqlx::query_as(
            "INSERT INTO users (username, email) VALUES ($1, $2) RETURNING *"
        )
        .bind(username)
        .bind(email)
        .fetch_one(pool)
        .await
    }

    async fn find_by_id(pool: &PgPool, id: i64) -> Result<Option<Self>, sqlx::Error> {
        sqlx::query_as("SELECT * FROM users WHERE id = $1")
            .bind(id)
            .fetch_optional(pool)
            .await
    }

    async fn find_all(pool: &PgPool) -> Result<Vec<Self>, sqlx::Error> {
        sqlx::query_as("SELECT * FROM users ORDER BY created_at DESC")
            .fetch_all(pool)
            .await
    }

    async fn update_email(pool: &PgPool, id: i64, email: &str) -> Result<Self, sqlx::Error> {
        sqlx::query_as(
            "UPDATE users SET email = $1 WHERE id = $2 RETURNING *"
        )
        .bind(email)
        .bind(id)
        .fetch_one(pool)
        .await
    }

    async fn delete(pool: &PgPool, id: i64) -> Result<u64, sqlx::Error> {
        sqlx::query("DELETE FROM users WHERE id = $1")
            .bind(id)
            .execute(pool)
            .await
    }
}

// Миграции через sqlx-cli
// $ cargo install sqlx-cli
// $ sqlx migrate add create_users
// $ sqlx migrate run

// 20240101000000_create_users.sql
// CREATE TABLE users (
//     id BIGSERIAL PRIMARY KEY,
//     username VARCHAR(100) NOT NULL UNIQUE,
//     email VARCHAR(255) NOT NULL UNIQUE,
//     password_hash VARCHAR(255) NOT NULL,
//     is_active BOOLEAN DEFAULT true,
//     created_at TIMESTAMPTZ DEFAULT NOW()
// );
```

### Diesel — ORM

```toml
[dependencies]
diesel = { version = "2", features = ["postgres", "r2d2", "chrono"] }
diesel_migrations = "2"
```

```rust
// diesel schema
// Generated by diesel migration
table! {
    users (id) {
        id -> Int8,
        username -> Varchar,
        email -> Varchar,
        password_hash -> Varchar,
        is_active -> Bool,
        created_at -> Timestamptz,
    }
}

// models.rs
#[derive(Queryable, Selectable, Identifiable, Debug)]
#[diesel(table_name = users)]
pub struct User {
    pub id: i64,
    pub username: String,
    pub email: String,
    pub password_hash: String,
    pub is_active: bool,
    pub created_at: chrono::DateTime<chrono::Utc>,
}

#[derive(Insertable)]
#[diesel(table_name = users)]
pub struct NewUser {
    pub username: String,
    pub email: String,
    pub password_hash: String,
}

// repository.rs
use diesel::prelude::*;
use diesel::r2d2::{ConnectionManager, Pool};

pub type PgPool = Pool<ConnectionManager<PgConnection>>;

pub fn create_user(pool: &PgPool, new_user: NewUser) -> Result<User, diesel::result::Error> {
    use crate::schema::users::dsl::*;

    let mut conn = pool.get().unwrap();
    diesel::insert_into(users)
        .values(&new_user)
        .returning(User::as_returning())
        .get_result(&mut conn)
}

pub fn find_user(pool: &PgPool, user_id: i64) -> Result<Option<User>, diesel::result::Error> {
    use crate::schema::users::dsl::*;

    let mut conn = pool.get().unwrap();
    users.find(user_id)
        .first(&mut conn)
        .optional()
}
```

### Redis

```toml
[dependencies]
redis = { version = "0.25", features = ["tokio-comp", "connection-manager"] }
```

```rust
use redis::AsyncCommands;

async fn cache_example() -> redis::RedisResult<()> {
    let client = redis::Client::open("redis://localhost:6379")?;
    let mut conn = client.get_async_connection().await?;

    // SET / GET
    conn.set_ex("key", "value", 3600).await?;  // TTL 1 час
    let value: String = conn.get("key").await?;
    println!("Value: {value}");

    // Структуры
    conn.hset("user:1", "name", "Alice").await?;
    conn.hset("user:1", "age", 30).await?;
    let name: String = conn.hget("user:1", "name").await?;
    println!("Name: {name}");

    // Списки
    conn.lpush("queue", "job1").await?;
    conn.lpush("queue", "job2").await?;
    let job: String = conn.rpop("queue", None).await?;
    println!("Job: {job}");

    // Кэширование с сериализацией
    let product = Product { id: 1, name: "Rust Book".into(), price: 29.99 };
    let serialized = serde_json::to_string(&product)?;
    conn.set_ex("product:1", serialized, 3600).await?;

    let cached: String = conn.get("product:1").await?;
    let cached_product: Product = serde_json::from_str(&cached)?;
    println!("Cached: {cached_product:?}");

    Ok(())
}
```
### 🏠 Домашнее задание

1. **Serde** — создайте структуру Config и сериализуйте в JSON/YAML/TOML
2. **SQLx** — выполните CRUD операции с PostgreSQL через SQLx
3. **Миграции** — создайте и примените миграцию через sqlx migrate
4. **Redis** — подключитесь к Redis, сохраните и прочитайте данные

📤 **Формат сдачи**: Код с Serde, SQLx и Redis.

COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: Веб-разработка на Rust',
            'slug' => 'quiz-rust-5-web',
            'type' => 'quiz',
            'sort_order' => 15,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Веб-разработка на Rust',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой веб-фреймворк считается современным стандартом Rust?', 'type' => 'single', 'options' => ['Rocket', 'Axum', 'Actix-web', 'Warp'], 'correct_answer' => 1, 'explanation' => 'Axum (от Tokio team) — современный стандарт веб-фреймворков Rust.', 'xp' => 10],
                    ['question' => 'Что делает Serde?', 'type' => 'single', 'options' => ['Веб-сервер', 'Сериализацию/десериализацию', 'База данных', 'HTTP клиент'], 'correct_answer' => 1, 'explanation' => 'Serde — фреймворк для сериализации данных (JSON, YAML, TOML и др.).', 'xp' => 10],
                    ['question' => 'Чем SQLx отличается от Diesel?', 'type' => 'single', 'options' => ['Ничем', 'SQLx — асинхронный, Diesel — синхронный ORM', 'Diesel быстрее', 'SQLx только для Postgres'], 'correct_answer' => 1, 'explanation' => 'SQLx — асинхронный query builder, Diesel — синхронный ORM с полной схемой.', 'xp' => 15],
                    ['question' => 'Какой крэйт для работы с Redis?', 'type' => 'single', 'options' => ['red-rs', 'redis-rs', 'redis-rust', 'ioredis'], 'correct_answer' => 1, 'explanation' => 'redis-rs — основной Rust клиент для Redis.', 'xp' => 10],
                    ['question' => 'Что делает #[serde(default)]?', 'type' => 'single', 'options' => ['Пропускает поле', 'Устанавливает значение по умолчанию', 'Делает поле обязательным', 'Игнорирует поле'], 'correct_answer' => 1, 'explanation' => '#[serde(default)] использует Default::default() если поле отсутствует.', 'xp' => 10],
                    ['question' => 'Какой extractor в Axum для JSON тела?', 'type' => 'single', 'options' => ['Json<T>', 'Body<T>', 'Payload<T>', 'Request<T>'], 'correct_answer' => 0, 'explanation' => 'Json<T> — extractor для парсинга JSON тела запроса в Axum.', 'xp' => 10],
                    ['question' => 'Что такое tower-http?', 'type' => 'single', 'options' => ['Веб-сервер', 'Набор middleware', 'HTTP клиент', 'База данных'], 'correct_answer' => 1, 'explanation' => 'tower-http — набор middleware для HTTP сервисов (CORS, trace, compression).', 'xp' => 10],
                    ['question' => 'Как мигрировать БД в SQLx?', 'type' => 'single', 'options' => ['sqlx migrate run', 'diesel migration run', 'CREATE TABLE', 'PRISMA'], 'correct_answer' => 0, 'explanation' => 'sqlx migrate run применяет SQL миграции.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 6: CLI И ПРОДВИНУТЫЕ ТЕМЫ =====================
        [
            'title' => '6.1 CLI: Clap, структурные логи, TUI',
            'slug' => 'rust-6-1-cli-tools',
            'type' => 'text',
            'sort_order' => 16,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## CLI: Clap, структурные логи, TUI

### Clap — создание CLI интерфейсов

```toml
[dependencies]
clap = { version = "4", features = ["derive"] }
anyhow = "1"
serde = { version = "1", features = ["derive"] }
serde_json = "1"
tracing = "0.1"
tracing-subscriber = { version = "0.3", features = ["json"] }
indicatif = "0.17"  # progress bars
```

```rust
use clap::{Parser, Subcommand, Args};
use std::path::PathBuf;

#[derive(Parser)]
#[command(name = "mycli")]
#[command(author = "Dev Team")]
#[command(version = "1.0.0")]
#[command(about = "My awesome CLI tool", long_about = None)]
struct Cli {
    /// Optional config file path
    #[arg(short, long, value_name = "FILE")]
    config: Option<PathBuf>,

    /// Verbose mode (-v, -vv, -vvv)
    #[arg(short, long, action = clap::ArgAction::Count)]
    verbose: u8,

    /// Output format
    #[arg(short, long, default_value_t = OutputFormat::Json)]
    format: OutputFormat,

    #[command(subcommand)]
    command: Commands,
}

#[derive(clap::ValueEnum, Clone, Default)]
enum OutputFormat {
    #[default]
    Json,
    Yaml,
    Table,
}

#[derive(Subcommand)]
enum Commands {
    /// Create a new resource
    Create(CreateArgs),
    /// List resources
    List(ListArgs),
    /// Delete a resource
    Delete(DeleteArgs),
    /// Start the server
    Serve(ServeArgs),
}

#[derive(Args)]
struct CreateArgs {
    /// Name of the resource
    #[arg(short, long)]
    name: String,

    /// Description
    #[arg(short, long)]
    description: Option<String>,

    /// Tags (can be specified multiple times)
    #[arg(short, long)]
    tag: Vec<String>,

    /// Force creation without confirmation
    #[arg(short, long)]
    force: bool,
}

#[derive(Args)]
struct ListArgs {
    /// Filter by status
    #[arg(short, long)]
    status: Option<String>,

    /// Maximum items to show
    #[arg(short, long, default_value_t = 20)]
    limit: usize,

    /// Show all (including deleted)
    #[arg(short, long)]
    all: bool,
}

#[derive(Args)]
struct DeleteArgs {
    /// ID of the resource to delete
    id: String,

    /// Skip confirmation prompt
    #[arg(short, long)]
    yes: bool,
}

#[derive(Args)]
struct ServeArgs {
    /// Host to bind to
    #[arg(short, long, default_value = "127.0.0.1")]
    host: String,

    /// Port to listen on
    #[arg(short, long, default_value_t = 3000)]
    port: u16,

    /// Number of workers
    #[arg(short, long, default_value_t = 4)]
    workers: usize,
}

fn main() -> anyhow::Result<()> {
    let cli = Cli::parse();

    // Настройка логирования
    tracing_subscriber::fmt()
        .with_max_level(match cli.verbose {
            0 => tracing::Level::INFO,
            1 => tracing::Level::DEBUG,
            _ => tracing::Level::TRACE,
        })
        .json()
        .init();

    match &cli.command {
        Commands::Create(args) => handle_create(args),
        Commands::List(args) => handle_list(args),
        Commands::Delete(args) => handle_delete(args),
        Commands::Serve(args) => handle_serve(args),
    }
}

fn handle_create(args: &CreateArgs) -> anyhow::Result<()> {
    if !args.force {
        println!("Creating resource '{}'...", args.name);
        // Подтверждение
    }
    println!("Created: {} with tags: {:?}", args.name, args.tag);
    Ok(())
}

fn handle_list(args: &ListArgs) -> anyhow::Result<()> {
    println!("Listing items (limit: {}, all: {})", args.limit, args.all);
    Ok(())
}

fn handle_delete(args: &DeleteArgs) -> anyhow::Result<()> {
    if !args.yes {
        println!("Are you sure you want to delete '{}'?", args.id);
        // Требуется подтверждение
    }
    println!("Deleted: {}", args.id);
    Ok(())
}

fn handle_serve(args: &ServeArgs) -> anyhow::Result<()> {
    println!("Starting server on {}:{} with {} workers", args.host, args.port, args.workers);
    // Здесь запуск сервера
    Ok(())
}
```

### Progress Bars

```rust
use indicatif::{ProgressBar, ProgressStyle};
use std::thread;
use std::time::Duration;

fn main() {
    let pb = ProgressBar::new(100);
    pb.set_style(
        ProgressStyle::default_bar()
            .template("{spinner:.green} [{elapsed_precise}] [{bar:40.cyan/blue}] {pos}/{len} ({eta})")
            .unwrap()
            .progress_chars("#>-")
    );

    for i in 0..100 {
        // Симуляция работы
        thread::sleep(Duration::from_millis(50));

        pb.set_message(format!("Processing item {i}..."));
        pb.inc(1);
    }

    pb.finish_with_message("Done!");
}
```

### TUI (Terminal UI) с Ratatui

```toml
[dependencies]
ratatui = "0.26"
crossterm = "0.27"
```

```rust
use crossterm::event::{self, Event, KeyCode};
use ratatui::{
    backend::CrosstermBackend,
    layout::{Constraint, Direction, Layout},
    widgets::{Block, Borders, List, ListItem, Paragraph},
    Terminal,
};

fn main() -> Result<(), Box<dyn std::error::Error>> {
    let backend = CrosstermBackend::new(std::io::stderr());
    let mut terminal = Terminal::new(backend)?;

    loop {
        terminal.draw(|f| {
            let chunks = Layout::default()
                .direction(Direction::Vertical)
                .constraints([Constraint::Length(3), Constraint::Min(1)].as_ref())
                .split(f.size());

            let title = Paragraph::new("Rust TUI App")
                .block(Block::default().borders(Borders::ALL));

            let items = vec![
                ListItem::new("Item 1"),
                ListItem::new("Item 2"),
                ListItem::new("Item 3"),
            ];

            let list = List::new(items)
                .block(Block::default().title("Items").borders(Borders::ALL));

            f.render_widget(title, chunks[0]);
            f.render_widget(list, chunks[1]);
        })?;

        if let Event::Key(key) = event::read()? {
            if key.code == KeyCode::Char('q') {
                break;
            }
        }
    }

    Ok(())
}
```

### Тестирование CLI

```rust
// Обычные тесты
#[cfg(test)]
mod tests {
    use super::*;
    use clap::CommandFactory;

    #[test]
    fn verify_cli() {
        Cli::command().debug_assert();
    }

    #[test]
    fn test_create_args() {
        let args = CreateArgs {
            name: "test".into(),
            description: Some("Test item".into()),
            tag: vec!["rust".into()],
            force: false,
        };

        assert_eq!(args.name, "test");
    }
}
```
### 🏠 Домашнее задание

1. **Clap** — создайте CLI с 3 подкомандами (create, list, delete)
2. **Аргументы** — добавьте именованные аргументы с флагами
3. **Progress** — добавьте прогресс-бар для длительной операции
4. **TUI** — (опционально) создайте простой TUI интерфейс с Ratatui

📤 **Формат сдачи**: Код CLI-инструмента + скриншот работы.

COURSE_DATA,
        ],
        [
            'title' => '6.2 WebAssembly: компиляция Rust в браузер',
            'slug' => 'rust-6-2-webassembly',
            'type' => 'text',
            'sort_order' => 17,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## WebAssembly: компиляция Rust в браузер

### Что такое WebAssembly

WebAssembly (Wasm) — бинарный формат инструкций для виртуальной машины, работающей в браузере. Rust компилируется в Wasm, позволяя запускать высокопроизводительный код в браузере.

### wasm-pack

```bash
# Установка wasm-pack
curl https://rustwasm.github.io/wasm-pack/installer/init.sh -sSf | sh

# Создание проекта
cargo new --lib wasm-game-of-life
```

```toml
[package]
name = "wasm-game-of-life"
version = "0.1.0"
edition = "2021"

[lib]
crate-type = ["cdylib"]

[dependencies]
wasm-bindgen = "0.2"

# Сборка
wasm-pack build --target web
```

### wasm-bindgen — мост между Rust и JS

```rust
use wasm_bindgen::prelude::*;

// Экспорт функции в JS
#[wasm_bindgen]
pub fn fibonacci(n: u32) -> u32 {
    match n {
        0 => 0,
        1 => 1,
        _ => fibonacci(n - 1) + fibonacci(n - 2),
    }
}

// Экспорт структуры
#[wasm_bindgen]
pub struct Point {
    x: f64,
    y: f64,
}

#[wasm_bindgen]
impl Point {
    #[wasm_bindgen(constructor)]
    pub fn new(x: f64, y: f64) -> Self {
        Point { x, y }
    }

    #[wasm_bindgen(getter)]
    pub fn x(&self) -> f64 { self.x }

    #[wasm_bindgen(setter)]
    pub fn set_x(&mut self, x: f64) { self.x = x; }

    pub fn distance_from_origin(&self) -> f64 {
        (self.x.powi(2) + self.y.powi(2)).sqrt()
    }
}

// Импорт JS функции
#[wasm_bindgen]
extern "C" {
    #[wasm_bindgen(js_namespace = console)]
    fn log(s: &str);

    #[wasm_bindgen(js_namespace = document)]
    fn createElement(tag: &str) -> web_sys::Element;
}
```

### Использование в JavaScript

```javascript
import init, { fibonacci, Point } from './pkg/wasm_game_of_life.js';

async function main() {
    await init();  // Загружаем Wasm модуль

    // Вызов Rust функции
    console.log('fib(10):', fibonacci(10));  // 55

    // Использование Rust структуры
    const point = new Point(3.0, 4.0);
    console.log('x:', point.x);           // 3
    console.log('dist:', point.distanceFromOrigin());  // 5

    point.x = 10;
    console.log('new x:', point.x);       // 10
}

main();
```

### web-sys и js-sys

```toml
[dependencies]
wasm-bindgen = "0.2"
web-sys = { version = "0.3", features = [
    "console",
    "Document",
    "Element",
    "HtmlCanvasElement",
    "CanvasRenderingContext2d",
    "Window",
    "Performance",
] }
js-sys = "0.3"
```

```rust
use wasm_bindgen::prelude::*;
use web_sys::{CanvasRenderingContext2d, HtmlCanvasElement};

#[wasm_bindgen]
pub fn render_canvas(canvas_id: &str) -> Result<(), JsValue> {
    let document = web_sys::window().unwrap().document().unwrap();
    let canvas = document
        .get_element_by_id(canvas_id)
        .unwrap()
        .dyn_into::<HtmlCanvasElement>()?;

    let ctx = canvas
        .get_context("2d")?
        .unwrap()
        .dyn_into::<CanvasRenderingContext2d>()?;

    // Рисуем
    ctx.set_fill_style(&JsValue::from_str("#6366f1"));
    ctx.fill_rect(10.0, 10.0, 100.0, 100.0);

    ctx.set_font("20px sans-serif");
    ctx.set_fill_style(&JsValue::from_str("#ffffff"));
    ctx.fill_text("Hello from Rust!", 15.0, 70.0)?;

    Ok(())
}
```

### Производительность

```rust
// Rust в Wasm — для вычислительных задач
// Не используйте: String/Vec (создаёт копии)
// Используйте: &[u8], fixed-size arrays

#[wasm_bindgen]
pub fn mandelbrot(width: u32, height: u32, max_iter: u32) -> Vec<u8> {
    let mut pixels = vec![0u8; (width * height * 4) as usize];

    for y in 0..height {
        for x in 0..width {
            let cx = (x as f64 / width as f64) * 3.5 - 2.5;
            let cy = (y as f64 / height as f64) * 2.0 - 1.0;

            let mut zx = 0.0;
            let mut zy = 0.0;
            let mut iter = 0;

            while iter < max_iter && zx * zx + zy * zy < 4.0 {
                let tmp = zx * zx - zy * zy + cx;
                zy = 2.0 * zx * zy + cy;
                zx = tmp;
                iter += 1;
            }

            let idx = ((y * width + x) * 4) as usize;
            if iter == max_iter {
                pixels[idx] = 0;      // R
                pixels[idx + 1] = 0;  // G
                pixels[idx + 2] = 0;  // B
                pixels[idx + 3] = 255; // A
            } else {
                let t = iter as f64 / max_iter as f64;
                pixels[idx] = (9.0 * (1.0 - t) * t * t * t * 255.0) as u8;
                pixels[idx + 1] = (15.0 * (1.0 - t) * (1.0 - t) * t * t * 255.0) as u8;
                pixels[idx + 2] = (8.5 * (1.0 - t) * (1.0 - t) * (1.0 - t) * t * 255.0) as u8;
                pixels[idx + 3] = 255;
            }
        }
    }

    pixels
}
```

### Фреймворки для Wasm

```markdown
# Yew — React-like фреймворк
# Leptos — сигнал-based (аналог SolidJS)
# Dioxus — кроссплатформа (React-like)
# Sycamore — reactive без virtual DOM

## Yew пример
// cargo add yew
// trunk serve

use yew::prelude::*;

#[function_component(App)]
fn app() -> Html {
    let counter = use_state(|| 0);
    let onclick = {
        let counter = counter.clone();
        Callback::from(move |_| counter.set(*counter + 1))
    };

    html! {
        <div>
            <h1>{ "Hello from Yew!" }</h1>
            <p>{ *counter }</p>
            <button {onclick}>{ "Increment" }</button>
        </div>
    }
}

fn main() {
    yew::Renderer::<App>::new().render();
}
```
### 🏠 Домашнее задание

1. **wasm-pack** — создайте библиотеку и скомпилируйте в Wasm
2. **Экспорт** — экспортируйте функцию fibonacci в JavaScript
3. **web-sys** — используйте web-sys для взаимодействия с DOM
4. **Интеграция** — подключите Wasm модуль в HTML-страницу

📤 **Формат сдачи**: Wasm-модуль + HTML-страница с демо.

COURSE_DATA,
        ],
        [
            'title' => '6.3 Тестирование: unit, integration, fuzzing, benches',
            'slug' => 'rust-6-3-testing',
            'type' => 'text',
            'sort_order' => 18,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Тестирование: unit, integration, fuzzing, benches

### Unit-тесты

```rust
// Тесты пишутся рядом с кодом
pub fn add_two(a: i32) -> i32 {
    a + 2
}

// Приватные функции тоже тестируются
fn internal_helper() -> bool {
    true
}

#[cfg(test)]
mod tests {
    use super::*;

    #[test]
    fn test_add_two() {
        assert_eq!(add_two(2), 4);
        assert_ne!(add_two(2), 5);
    }

    #[test]
    fn test_internal() {
        assert!(internal_helper());
    }

    #[test]
    #[should_panic(expected = "divide by zero")]
    fn test_panic() {
        let _result = 1 / 0;
    }

    #[test]
    fn test_with_result() -> Result<(), String> {
        if add_two(2) == 4 {
            Ok(())
        } else {
            Err(String::from("Add two failed"))
        }
    }

    // Тест с проверкой с плавающей точкой
    #[test]
    fn test_float() {
        let result = 0.1 + 0.2;
        assert!((result - 0.3).abs() < f64::EPSILON);
    }
}
```

### Integration тесты

```rust
// tests/integration_test.rs
use my_crate::add_two;

#[test]
fn test_integration() {
    assert_eq!(add_two(3), 5);
}

// tests/common/mod.rs — общие утилиты
pub fn setup() -> String {
    "Test setup".to_string()
}

// tests/api_test.rs
mod common;

#[test]
fn test_with_setup() {
    let setup = common::setup();
    assert_eq!(setup, "Test setup");
}

// Doc-tests (документация с тестами)
/// ```
/// use my_crate::add_two;
/// assert_eq!(add_two(2), 4);
/// ```
pub fn add_two(a: i32) -> i32 {
    a + 2
}
```

### Property-based testing (Proptest)

```toml
[dev-dependencies]
proptest = "1"
```

```rust
use proptest::prelude::*;

fn sort_and_deduplicate(mut numbers: Vec<i32>) -> Vec<i32> {
    numbers.sort();
    numbers.dedup();
    numbers
}

proptest! {
    #[test]
    fn test_sort_dedup(mut numbers: Vec<i32>) {
        let result = sort_and_deduplicate(numbers.clone());

        // Результат отсортирован
        for i in 1..result.len() {
            assert!(result[i - 1] <= result[i]);
        }

        // Нет дубликатов
        let mut unique = result.clone();
        unique.dedup();
        assert_eq!(result.len(), unique.len());

        // Все элементы из исходного списка присутствуют
        for num in &numbers {
            assert!(result.contains(num));
        }
    }
}
```

### Fuzzing (cargo-fuzz)

```bash
cargo install cargo-fuzz
cargo fuzz init

# fuzz_targets/fuzz_target_1.rs
#![no_main]
use libfuzzer_sys::fuzz_target;
use my_crate::parse_input;

fuzz_target!(|data: &[u8]| {
    if let Ok(s) = std::str::from_utf8(data) {
        let _ = parse_input(s);
    }
});

# Запуск
cargo fuzz run fuzz_target_1
```

### Бенчмарки

```rust
// Rust имеет встроенные бенчмарки (только nightly)

// benchmarks/my_benchmark.rs (nightly)
#![feature(test)]
extern crate test;

use test::Bencher;

#[bench]
fn bench_add_two(b: &mut Bencher) {
    b.iter(|| {
        let n = test::black_box(100);
        add_two(n)
    });
}

// Стабильные бенчмарки с criterion
use criterion::{black_box, criterion_group, criterion_main, Criterion};

fn fibonacci(n: u64) -> u64 {
    match n {
        0 => 1,
        1 => 1,
        n => fibonacci(n - 1) + fibonacci(n - 2),
    }
}

fn criterion_benchmark(c: &mut Criterion) {
    c.bench_function("fib 20", |b| b.iter(|| fibonacci(black_box(20))));
}

criterion_group!(benches, criterion_benchmark);
criterion_main!(benches);
```

### Code Coverage

```bash
# cargo-tarpaulin
cargo install cargo-tarpaulin
cargo tarpaulin --ignore-tests

# cargo-llvm-cov (рекомендуется)
cargo install cargo-llvm-cov
cargo llvm-cov --open  # открывает HTML отчёт
```
### 🏠 Домашнее задание

1. **Unit тесты** — напишите тесты для функции add_two с #[test]
2. **Интеграционные** — создайте интеграционный тест в tests/
3. **Proptest** — используйте proptest для property-based тестирования
4. **Бенчмарки** — создайте бенчмарк с Criterion для сравнения алгоритмов

📤 **Формат сдачи**: Код тестов + результаты бенчмарков.

COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: CLI, Wasm, тестирование',
            'slug' => 'quiz-rust-6-cli-wasm-testing',
            'type' => 'quiz',
            'sort_order' => 19,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: CLI, Wasm, тестирование',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какая библиотека для создания CLI в Rust?', 'type' => 'single', 'options' => ['Commander', 'Clap', 'Yargs', 'Argparse'], 'correct_answer' => 1, 'explanation' => 'Clap — самый популярный парсер аргументов командной строки в Rust.', 'xp' => 10],
                    ['question' => 'Что такое wasm-pack?', 'type' => 'single', 'options' => ['Упаковщик Wasm', 'Инструмент для сборки Rust в Wasm', 'Веб-сервер', 'Менеджер пакетов'], 'correct_answer' => 1, 'explanation' => 'wasm-pack — инструмент для сборки Rust-кода в WebAssembly.', 'xp' => 10],
                    ['question' => 'Какая функция marcros используется в wasm-bindgen для экспорта?', 'type' => 'single', 'options' => ['#[wasm]', '#[wasm_bindgen]', '#[js_export]', '#[export_wasm]'], 'correct_answer' => 1, 'explanation' => '#[wasm_bindgen] экспортирует Rust функции/структуры в JavaScript.', 'xp' => 10],
                    ['question' => 'Что такое property-based testing?', 'type' => 'single', 'options' => ['Тестирование производительности', 'Тестирование с произвольными входными данными', 'Тестирование UI', 'Тестирование БД'], 'correct_answer' => 1, 'explanation' => 'Property-based testing тестирует функции на множестве случайных входных данных (proptest).', 'xp' => 10],
                    ['question' => 'Какой крэйт для fuzzing в Rust?', 'type' => 'single', 'options' => ['cargo-fuzz', 'fuzzer-rs', 'rust-fuzz', 'afl-rs'], 'correct_answer' => 0, 'explanation' => 'cargo-fuzz — инструмент для fuzz testing с libFuzzer.', 'xp' => 15],
                    ['question' => 'Что такое Criterion?', 'type' => 'single', 'options' => ['Фреймворк для UI тестов', 'Библиотека для бенчмарков', 'Линтер', 'Профилировщик'], 'correct_answer' => 1, 'explanation' => 'Criterion — библиотека для статистических бенчмарков в Rust.', 'xp' => 10],
                    ['question' => 'Какая команда для code coverage?', 'type' => 'single', 'options' => ['cargo coverage', 'cargo tarpaulin', 'cargo cov', 'cargo test --coverage'], 'correct_answer' => 1, 'explanation' => 'cargo tarpaulin — инструмент для измерения code coverage.', 'xp' => 10],
                    ['question' => 'Где хранятся интеграционные тесты?', 'type' => 'single', 'options' => ['В src/', 'В tests/', 'В lib/', 'В benches/'], 'correct_answer' => 1, 'explanation' => 'Интеграционные тесты находятся в директории tests/ (вне src/).', 'xp' => 5],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 7: ФИНАЛЬНЫЙ ПРОЕКТ =====================
        [
            'title' => '7.1 Финальный проект: Production-grade веб-сервис на Axum',
            'slug' => 'rust-7-1-final-project',
            'type' => 'text',
            'sort_order' => 20,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Финальный проект: Production-grade веб-сервис на Axum

### Спецификация проекта

Создаём **REST API сервис для управления задачами (Task Manager)** с полной архитектурой, тестами, Docker и CI/CD.

### Структура проекта

```
task-manager/
├── Cargo.toml
├── Dockerfile
├── docker-compose.yml
├── .env
├── .github/
│   └── workflows/
│       └── ci.yml
├── migrations/
│   └── 20240101_init.sql
├── src/
│   ├── main.rs              # Точка входа
│   ├── config.rs            # Конфигурация
│   ├── lib.rs               # Re-exports
│   ├── api/
│   │   ├── mod.rs
│   │   ├── auth.rs          # Auth endpoints
│   │   ├── tasks.rs         # Task CRUD
│   │   ├── users.rs         # User endpoints
│   │   └── middleware.rs    # Auth middleware
│   ├── models/
│   │   ├── mod.rs
│   │   ├── user.rs
│   │   └── task.rs
│   ├── services/
│   │   ├── mod.rs
│   │   ├── auth_service.rs
│   │   └── task_service.rs
│   ├── repositories/
│   │   ├── mod.rs
│   │   ├── user_repo.rs
│   │   └── task_repo.rs
│   └── errors.rs            # Error handling
└── tests/
    └── api_tests.rs
```

### Архитектура

```
HTTP Request
    │
    ▼
Middleware (Auth, Logger, CORS)
    │
    ▼
Router → Handler (extract params, call service)
            │
            ▼
        Service (business logic)
            │
            ▼
        Repository (database access via SQLx)
            │
            ▼
        PostgreSQL
```

### Ключевые файлы

```rust
// src/main.rs
use std::sync::Arc;
use axum::{middleware, Router};
use sqlx::PgPool;
use tower_http::{cors::CorsLayer, trace::TraceLayer};

mod api;
mod config;
mod errors;
mod models;
mod repositories;
mod services;

#[derive(Clone)]
pub struct AppState {
    pub db: PgPool,
    pub config: config::AppConfig,
}

#[tokio::main]
async fn main() -> anyhow::Result<()> {
    // Инициализация логирования
    tracing_subscriber::fmt()
        .with_env_filter(
            tracing_subscriber::EnvFilter::from_default_env()
        )
        .init();

    // Загрузка конфигурации
    let config = config::AppConfig::from_env()?;

    // Подключение к БД
    let pool = PgPool::connect(&config.database_url).await?;
    sqlx::migrate!("./migrations").run(&pool).await?;

    let state = AppState {
        db: pool,
        config: config.clone(),
    };

    // Сборка маршрутов
    let app = Router::new()
        .nest("/api/v1", api::routes(state.clone()))
        .route("/health", axum::routing::get(health_check))
        .layer(TraceLayer::new_for_http())
        .layer(CorsLayer::permissive())
        .layer(middleware::from_fn(api::middleware::request_logger));

    tracing::info!("Starting server on {}:{}", config.host, config.port);
    let listener = tokio::net::TcpListener::bind(format!("{}:{}", config.host, config.port)).await?;
    axum::serve(listener, app).await?;

    Ok(())
}

async fn health_check() -> &'static str {
    "OK"
}
```

### Docker Compose

```yaml
# docker-compose.yml
version: '3.9'

services:
  api:
    build: .
    ports:
      - '3000:3000'
    env_file: .env
    depends_on:
      postgres:
        condition: service_healthy
      redis:
        condition: service_started

  postgres:
    image: postgres:16-alpine
    environment:
      POSTGRES_DB: taskmanager
      POSTGRES_USER: app
      POSTGRES_PASSWORD: ${DB_PASSWORD}
    volumes:
      - pgdata:/var/lib/postgresql/data
    healthcheck:
      test: ['CMD-SHELL', 'pg_isready -U app']
      interval: 5s
      timeout: 5s
      retries: 5

  redis:
    image: redis:7-alpine
    volumes:
      - redisdata:/data

volumes:
  pgdata:
  redisdata:
```

### CI/CD Pipeline

```yaml
# .github/workflows/ci.yml
name: CI

on:
  push:
    branches: [main]
  pull_request:

jobs:
  test:
    runs-on: ubuntu-latest
    services:
      postgres:
        image: postgres:16-alpine
        env:
          POSTGRES_DB: testdb
          POSTGRES_USER: test
          POSTGRES_PASSWORD: test
        ports:
          - 5432:5432
        options: >-
          --health-cmd pg_isready
          --health-interval 10s
          --health-timeout 5s
          --health-retries 5

    steps:
      - uses: actions/checkout@v4

      - uses: dtolnay/rust-toolchain@stable
        with:
          components: clippy, rustfmt

      - uses: Swatinem/rust-cache@v2

      - name: Check format
        run: cargo fmt --check

      - name: Lint
        run: cargo clippy -- -D warnings

      - name: Run tests
        run: cargo test
        env:
          DATABASE_URL: postgresql://test:test@localhost:5432/testdb

  build:
    needs: test
    runs-on: ubuntu-latest
    if: github.ref == 'refs/heads/main'
    steps:
      - uses: actions/checkout@v4
      - uses: docker/setup-buildx-action@v3
      - uses: docker/login-action@v3
        with:
          registry: ghcr.io
          username: ${{ github.actor }}
          password: ${{ secrets.GITHUB_TOKEN }}

      - name: Build and push
        uses: docker/build-push-action@v5
        with:
          push: true
          tags: ghcr.io/${{ github.repository }}:latest
```

### Result

Поздравляю! Теперь вы можете:

1. Создавать production-grade веб-сервисы на Axum
2. Работать с БД через SQLx и Redis
3. Писать безопасный concurrent код через Tokio
4. Создавать CLI-инструменты с Clap
5. Компилировать Rust в WebAssembly
6. Писать тесты, бенчмарки, fuzzing
7. Использовать unsafe и FFI для C bindings
8. Разворачивать через Docker + CI/CD

Rust — язык будущего системного программирования. Сколько вы заработаете?

| Уровень | Зарплата (СНГ) | Зарплата (Remote) |
|---------|----------------|-------------------|
| Junior Rust Dev | $1500-3000 | $2000-5000 |
| Middle Rust Dev | $3000-6000 | $4000-10000 |
| Senior Rust Dev | $5000-10000 | $7000-18000 |
| Rust Architect | $8000+ | $12000-25000+ |
| Blockchain Rust | $10000+ | $15000-30000+ |
### 🏠 Домашнее задание

1. **Архитектура** — спроектируйте структуру проекта Task Manager API
2. **CRUD** — реализуйте полный CRUD для задач через Axum + SQLx
3. **Миграции** — создайте миграции для таблицы задач
4. **Docker** — создайте Dockerfile и docker-compose.yml

📤 **Формат сдачи**: Полный проект + Docker контейнер.

COURSE_DATA,
        ],
        [
            'title' => '📝 Финальный тест: Rust PRO',
            'slug' => 'quiz-rust-final',
            'type' => 'quiz',
            'sort_order' => 21,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Финальный тест: Rust PRO',
                'passing_score' => 80,
                'questions' => [
                    ['question' => 'Какие три правила владения (ownership) в Rust?', 'type' => 'single', 'options' => ['Один владелец, один доступ, один поток', 'Один владелец, move при присвоении, drop при выходе', 'Владелец всегда жив, ссылка валидна, память чистится', 'Copy, Clone, Move'], 'correct_answer' => 1, 'explanation' => 'Каждое значение имеет одного владельца, перемещается при присвоении, удаляется при выходе из области видимости.', 'xp' => 10],
                    ['question' => 'Чем отличаются String и &str?', 'type' => 'single', 'options' => ['Размером', 'String — owned на heap, &str — заимствованный срез', 'String — только UTF-8', 'Одно и то же'], 'correct_answer' => 1, 'explanation' => 'String — owned строка на heap, &str — заимствованный срез или статический литерал.', 'xp' => 10],
                    ['question' => 'Что делает оператор ? (вопросительный знак)?', 'type' => 'single', 'options' => ['Тернарный оператор', 'Распаковывает Result/Option с ранним возвратом', 'Null coalescing', 'Range оператор'], 'correct_answer' => 1, 'explanation' => '? распаковывает Ok/Some или возвращает Err/None из функции.', 'xp' => 10],
                    ['question' => 'Что такое async/await в Rust?', 'type' => 'single', 'options' => ['То же что в JS', 'Синтаксис для асинхронных функций через poll', 'Потоки ОС', 'Callback-функции'], 'correct_answer' => 1, 'explanation' => 'Rust async — ленивый, работает через poll. Нужен runtime (Tokio).', 'xp' => 15],
                    ['question' => 'Какой трейт отвечает за передачу типов между потоками?', 'type' => 'single', 'options' => ['Clone', 'Send', 'Copy', 'Dispatch'], 'correct_answer' => 1, 'explanation' => 'Send — unsafe трейт, гарантирующий безопасную передачу типа между потоками.', 'xp' => 10],
                    ['question' => 'Что такое dyn Trait?', 'type' => 'single', 'options' => ['Статический полиморфизм', 'Динамический полиморфизм с vtable', 'Generic type', 'Ассоциированный тип'], 'correct_answer' => 1, 'explanation' => 'dyn Trait — динамическая диспетчеризация (runtime полиморфизм через vtable).', 'xp' => 10],
                    ['question' => 'Какая команда проверяет типы без сборки?', 'type' => 'single', 'options' => ['cargo build', 'cargo check', 'cargo analyze', 'cargo verify'], 'correct_answer' => 1, 'explanation' => 'cargo check проверяет типы без генерации кода (быстрее, чем build).', 'xp' => 5],
                    ['question' => 'Что такое Miri?', 'type' => 'single', 'options' => ['Линтер', 'Интерпретатор для обнаружения UB', 'Тест-раннер', 'Профилировщик'], 'correct_answer' => 1, 'explanation' => 'Miri — интерпретатор Rust MIR для обнаружения undefined behavior.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
    ],
];
