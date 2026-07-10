<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Technology;
use Illuminate\Database\Seeder;

class SqlCourseSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::updateOrCreate(['slug' => 'sql-polnyj-kurs'], [
            'instructor_id' => 2,
            'category_id' => 7,
            'title' => 'SQL: Полный курс от основ до продвинутых запросов',
            'slug' => 'sql-polnyj-kurs',
            'description' => 'Изучение SQL с нуля: DDL/DML, SELECT, JOIN, подзапросы, агрегаты, индексы, транзакции, оконные функции, нормализация и проектирование БД. 12 модулей, 35+ уроков.',
            'full_description' => 'Полный курс по SQL — от создания таблиц до продвинутых оконных функций. Курс охватывает все аспекты работы с реляционными базами данных: структуру данных, запросы, оптимизацию, транзакции и проектирование. Подходит для MySQL, PostgreSQL и других СУБД.',
            'level' => 'beginner',
            'language' => 'ru',
            'price' => '0.00',
            'subscription_required' => true,
            'featured' => true,
            'featured_image' => '/curses/sql.jpeg',
            'status' => 'published',
            'duration' => 2400,
            'requirements' => ['Базовые знания компьютера', 'Желание изучать базы данных'],
            'what_you_will_learn' => [
                'Основы SQL: создание таблиц, типы данных, ограничения',
                'DML: INSERT, UPDATE, DELETE',
                'SELECT: фильтрация, сортировка, группировка',
                'JOIN: все типы соединений таблиц',
                'Агрегатные функции: COUNT, SUM, AVG, MIN, MAX',
                'Подзапросы и CTE (Common Table Expressions)',
                'Индексы и оптимизация запросов',
                'Транзакции и управление параллельным доступом',
                'Оконные функции и продвинутые аналитические запросы',
                'Нормализация и проектирование баз данных',
            ],
            'target_audience' => [
                'Новички в базах данных',
                'Backend-разработчики',
                'Data Analysts',
                'Все, кто хочет изучить SQL',
            ],
            'published_at' => now(),
        ]);

        $course->technologies()->sync(
            Technology::whereIn('slug', ['mysql', 'postgresql'])->pluck('id')
        );

        $lessons = [];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 1: ВВЕДЕНИЕ В SQL И БАЗЫ ДАННЫХ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '1.1 Что такое базы данных и SQL',
            'slug' => 'sql-m1-l1',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Что такое базы данных и SQL

## Теоретическая часть

### Что такое база данных?

**База данных (Database)** — это организованная структурированная коллекция данных, хранящихся в электронном виде. Представьте огромную электронную таблицу, но с правилами, связями и возможностью быстрого поиска.

**Реляционная база данных** хранит данные в виде **таблиц** (relations) — двумерных массивов строк и столбцов.

```
Таблица: users
+----+----------+---------------------+------+
| id | name     | email               | age  |
+----+----------+---------------------+------+
|  1 | Иван     | ivan@mail.com       |   25 |
|  2 | Мария    | maria@mail.com      |   30 |
|  3 | Пётр     | petr@mail.com       |   22 |
+----+----------+---------------------+------+
```

### Что такое SQL?

**SQL (Structured Query Language)** — стандартный язык программирования для управления реляционными базами данных. С помощью SQL вы можете:

- **Создавать** структуру базы данных (таблицы, индексы)
- **Вставлять** данные
- **Извлекать** данные (самая частая операция!)
- **Обновлять** данные
- **Удалять** данные
- **Управлять** доступом и правами

### СУБД — Системы управления базами данных

| СУБД | Тип | Лицензия | Особенности |
|------|-----|----------|-------------|
| **MySQL** | Открытый | GPL / Коммерческая | Самая популярная, быстрая |
| **PostgreSQL** | Открытый | PostgreSQL License | Максимально стандартная, мощная |
| **SQLite** | Встроенная | Public Domain | Встроена в приложение, без сервера |
| **Oracle** | Коммерческая | Лицензия | Корпоративная, масштабируемая |
| **SQL Server** | Коммерческая | Microsoft | Интеграция с Windows/.NET |

### Архитектура клиент-сервер

```
┌─────────────┐     SQL-запросы     ┌─────────────────┐
│   Клиент    │ ─────────────────→  │   Сервер БД     │
│  (приложение)│ ←─────────────────  │  (MySQL, PG)    │
└─────────────┘     Результаты      └─────────────────┘
                         │                   │
                         │                   │
                    ┌────┴────┐        ┌────┴────┐
                    │  SQL    │        │ Файлы   │
                    │ запрос  │        │ данных  │
                    └─────────┘        └─────────┘
```

### Типы SQL-команд

**DDL (Data Definition Language)** — определение структуры:
```sql
CREATE TABLE users (...);   -- создать таблицу
ALTER TABLE users ADD ...;  -- изменить таблицу
DROP TABLE users;           -- удалить таблицу
TRUNCATE TABLE users;       -- очистить таблицу
```

**DML (Data Manipulation Language)** — манипуляция данными:
```sql
INSERT INTO users ...;      -- вставить данные
UPDATE users SET ...;       -- обновить данные
DELETE FROM users ...;      -- удалить данные
```

**DQL (Data Query Language)** — запросы:
```sql
SELECT * FROM users;        -- выбрать данные
```

**DCL (Data Control Language)** — управление доступом:
```sql
GRANT SELECT ON users TO user1;
REVOKE SELECT ON users FROM user1;
```

**TCL (Transaction Control Language)** — транзакции:
```sql
COMMIT;     -- зафиксировать
ROLLBACK;   -- откатить
SAVEPOINT;  -- точка сохранения
```

### Типы данных

| Тип данных | Описание | Пример |
|-----------|----------|--------|
| `INT` | Целое число | 42, -7, 0 |
| `BIGINT` | Большое целое | 9999999999 |
| `DECIMAL(p,s)` | Точное число | 99.99 (p=4, s=2) |
| `FLOAT` | Число с плавающей точкой | 3.14 (приближённое) |
| `VARCHAR(n)` | Строка переменной длины | 'Hello' (до n символов) |
| `TEXT` | Длинная строка | 'Очень длинный текст...' |
| `DATE` | Дата | '2026-01-15' |
| `DATETIME` | Дата и время | '2026-01-15 14:30:00' |
| `BOOLEAN` | Логическое значение | TRUE / FALSE |
| `JSON` | JSON-объект | {"key": "value"} |
| `BLOB` | Бинарные данные | Изображения, файлы |

### Ограничения (Constraints)

```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,   -- первичный ключ, автоинкремент
    email VARCHAR(255) UNIQUE NOT NULL,  -- уникальный, не пустой
    name VARCHAR(100) NOT NULL,          -- не пустой
    age INT CHECK (age >= 18),           -- проверка условия
    role VARCHAR(20) DEFAULT 'user',     -- значение по умолчанию
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

| Ограничение | Описание |
|------------|----------|
| `PRIMARY KEY` | Уникальный идентификатор строки |
| `FOREIGN KEY` | Ссылка на другой таблицу |
| `UNIQUE` | Все значения должны быть уникальны |
| `NOT NULL` | Значение не может быть NULL |
| `CHECK` | Проверка условия |
| `DEFAULT` | Значение по умолчанию |
| `AUTO_INCREMENT` | Автоматическое увеличение числа |

## Практические задания

1. Найдите и установите MySQL или PostgreSQL на компьютер
2. Подключитесь к серверу через командную строку или GUI (DBeaver, TablePlus)
3. Создайте свою первую базу данных: `CREATE DATABASE my_first_db;`
4. Создайте таблицу `students` с полями: id, name, email, enrollment_date
5. Определите, какие типы данных и ограничения подходят для каждой колонки

## Резюме

- SQL — стандартный язык для работы с реляционными БД
- СУБД: MySQL, PostgreSQL, SQLite — самые популярные
- DDL создаёт структуру, DML работает с данными, DQL запрашивает
- Типы данных определяют, что можно хранить в колонке
- Ограничения обеспечивают целостность и качество данных
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 2: DDL — СОЗДАНИЕ СТРУКТУРЫ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '2.1 CREATE, ALTER, DROP: управление таблицами',
            'slug' => 'sql-m2-l1',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'CONTENT'
# CREATE, ALTER, DROP: управление таблицами

## Теоретическая часть

### CREATE DATABASE

```sql
-- Создание базы данных
CREATE DATABASE company_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- Использование базы данных
USE company_db;

-- Показать все базы данных
SHOW DATABASES;

-- Удалить базу данных
DROP DATABASE IF EXISTS company_db;
```

### CREATE TABLE — создание таблиц

```sql
-- Таблица.departments (отделы)
CREATE TABLE departments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    budget DECIMAL(12, 2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Таблица employees (сотрудники)
CREATE TABLE employees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    hire_date DATE NOT NULL,
    salary DECIMAL(10, 2) CHECK (salary > 0),
    department_id INT,
    manager_id INT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    -- Внешние ключи
    FOREIGN KEY (department_id) REFERENCES departments(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE,

    FOREIGN KEY (manager_id) REFERENCES employees(id)
        ON DELETE SET NULL
);
```

### Типы внешних ключей

```sql
-- ON DELETE: что делать при удалении родительской записи
-- ON UPDATE: что делать при обновлении родительского ключа

FOREIGN KEY (dept_id) REFERENCES departments(id)
    ON DELETE CASCADE      -- удалить и дочерние записи
    ON UPDATE CASCADE;     -- обновить и дочерние ключи

-- Варианты:
-- CASCADE    — каскадное удаление/обновление
-- SET NULL   — установить NULL
-- SET DEFAULT — установить значение по умолчанию
-- RESTRICT   — запретить удаление/обновление
-- NO ACTION  — аналог RESTRICT (по умолчанию)
```

### ALTER TABLE — изменение таблиц

```sql
-- Добавить колонку
ALTER TABLE employees ADD COLUMN middle_name VARCHAR(50);

-- Добавить колонку с ограничением
ALTER TABLE employees
    ADD COLUMN position VARCHAR(100) NOT NULL DEFAULT 'developer'
    AFTER last_name;

-- Удалить колонку
ALTER TABLE employees DROP COLUMN middle_name;

-- Изменить тип колонки
ALTER TABLE employees MODIFY COLUMN phone VARCHAR(30);

-- Переименовать колонку
ALTER TABLE employees CHANGE COLUMN phone telephone VARCHAR(30);

-- Добавить ограничение
ALTER TABLE employees ADD CONSTRAINT chk_salary CHECK (salary >= 0);

-- Добавить внешний ключ
ALTER TABLE employees
    ADD CONSTRAINT fk_department
    FOREIGN KEY (department_id) REFERENCES departments(id);

-- Удалить ограничение
ALTER TABLE employees DROP CONSTRAINT chk_salary;

-- Переименовать таблицу
ALTER TABLE employees RENAME TO staff;
```

### DROP TABLE — удаление таблиц

```sql
-- Удалить таблицу (если существует)
DROP TABLE IF EXISTS old_table;

-- Удалить все данные, но оставить структуру
TRUNCATE TABLE employees;

-- TRUNCATE vs DELETE:
-- TRUNCATE: быстрее, сбрасывает AUTO_INCREMENT, не триггерит триггеры
-- DELETE: медленнее, сохраняет AUTO_INCREMENT, триггерит триггеры
```

### Просмотр структуры

```sql
-- Показать все таблицы
SHOW TABLES;

-- Описание таблицы
DESCRIBE employees;
-- или
SHOW COLUMNS FROM employees;

-- Показать CREATE TABLE запрос
SHOW CREATE TABLE employees;

-- Показать ошибки
SHOW WARNINGS;
```

## Практические задания

1. Создайте базу данных `school_db`
2. Создайте таблицы: `students`, `teachers`, `courses`, `enrollments`
3. Свяжите таблицы внешними ключами
4. Добавьте новые колонки через ALTER TABLE
5. Проверьте структуру через DESCRIBE

## Резюме

- `CREATE TABLE` создаёт таблицу с колонками и ограничениями
- `ALTER TABLE` добавляет, удаляет, изменяет колонки и ограничения
- `DROP TABLE` удаляет таблицу, `TRUNCATE` очищает данные
- Внешние ключи связывают таблицы и обеспечивают ссылочную целостность
- `DESCRIBE` показывает структуру таблицы
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 3: DML — ВСТАВКА, ОБНОВЛЕНИЕ, УДАЛЕНИЕ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '3.1 INSERT, UPDATE, DELETE: манипуляция данными',
            'slug' => 'sql-m3-l1',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => false,
            'content' => <<<'CONTENT'
# INSERT, UPDATE, DELETE: манипуляция данными

## Теоретическая часть

### INSERT — вставка данных

```sql
-- Вставка одной строки (с указанием колонок)
INSERT INTO employees (first_name, last_name, email, hire_date, salary, department_id)
VALUES ('Иван', 'Петров', 'ivan@company.com', '2026-01-15', 75000.00, 1);

-- Вставка одной строки (все колонки, в порядке определения)
INSERT INTO departments
VALUES (DEFAULT, 'Разработка', 'IT отдел', 500000.00, CURRENT_TIMESTAMP);

-- Вставка нескольких строк
INSERT INTO employees (first_name, last_name, email, hire_date, salary, department_id) VALUES
    ('Мария', 'Иванова', 'maria@company.com', '2026-02-01', 82000.00, 1),
    ('Пётр', 'Сидоров', 'petr@company.com', '2026-02-15', 68000.00, 2),
    ('Анна', 'Козлова', 'anna@company.com', '2026-03-01', 91000.00, 1),
    ('Дмитрий', 'Новиков', 'dmitry@company.com', '2026-03-10', 73000.00, 3);

-- Вставка из другого запроса
INSERT INTO employees_backup (first_name, last_name, email)
SELECT first_name, last_name, email
FROM employees
WHERE is_active = TRUE;

-- INSERT IGNORE — пропустить ошибки дубликатов
INSERT IGNORE INTO employees (email, first_name, last_name, hire_date)
VALUES ('ivan@company.com', 'Иван', 'Петров', '2026-01-15');
-- Если email уже существует — строка НЕ вставится, ошибка НЕ будет

-- ON DUPLICATE KEY UPDATE — обновить при дубликате
INSERT INTO employees (email, first_name, last_name, hire_date, salary)
VALUES ('ivan@company.com', 'Иван', 'Петров', '2026-01-15', 80000.00)
ON DUPLICATE KEY UPDATE salary = VALUES(salary);
```

### UPDATE — обновление данных

```sql
-- Обновить одну колонку
UPDATE employees
SET salary = 85000.00
WHERE id = 1;

-- Обновить несколько колонок
UPDATE employees
SET salary = 90000.00,
    phone = '+7 999 123 4567'
WHERE id = 1;

-- Обновить несколько строк
UPDATE employees
SET salary = salary * 1.10  -- повысить на 10%
WHERE department_id = 1;

-- Обновить с подзапросом
UPDATE employees
SET salary = salary * 1.15
WHERE department_id = (SELECT id FROM departments WHERE name = 'Разработка');

-- Без WHERE — обновить ВСЕ строки (опасно!)
-- UPDATE employees SET is_active = FALSE;

-- LIMIT — ограничить количество обновлений
UPDATE employees
SET is_active = FALSE
WHERE hire_date < '2020-01-01'
LIMIT 100;
```

### DELETE — удаление данных

```sql
-- Удалить одну строку
DELETE FROM employees WHERE id = 5;

-- Удалить несколько строк
DELETE FROM employees
WHERE department_id = 3 AND is_active = FALSE;

-- Удалить с подзапросом
DELETE FROM employees
WHERE department_id IN (
    SELECT id FROM departments WHERE budget < 100000
);

-- Удалить все строки (опасно!)
-- DELETE FROM employees;

-- LIMIT — ограничить количество удалений
DELETE FROM employees
WHERE is_active = FALSE
LIMIT 50;

-- DELETE vs TRUNCATE:
-- DELETE: медленнее, логируется, триггерит триггеры, можно откатить
-- TRUNCATE: быстрее, не логируется, сбрасывает автоинкремент
```

### Безопасные практики

```sql
-- Всегда используйте WHERE для UPDATE/DELETE
-- BAD:  UPDATE employees SET salary = 0;
-- GOOD: UPDATE employees SET salary = 0 WHERE id = 1;

-- Используйте транзакции для критических операций
START TRANSACTION;
    UPDATE accounts SET balance = balance - 1000 WHERE id = 1;
    UPDATE accounts SET balance = balance + 1000 WHERE id = 2;
COMMIT;

-- Используйте LIMIT для массовых операций
DELETE FROM logs WHERE created_at < '2025-01-01' LIMIT 10000;
-- Повторяйте, пока не удалите всё
```

## Практические задания

1. Вставьте 10 сотрудников в таблицу employees
2. Обновите зарплату всем сотрудникам отдела "Разработка" на 15%
3. Удалите неактивных сотрудников, нанятых до 2023 года
4. Используйте INSERT IGNORE для безопасной вставки дубликатов
5. Практикуйтесь с транзакциями: начните, обновите, откатите

## Резюме

- `INSERT INTO ... VALUES` вставляет строки
- `INSERT INTO ... SELECT` вставляет результат запроса
- `UPDATE ... SET ... WHERE` обновляет строки
- `DELETE FROM ... WHERE` удаляет строки
- Всегда используйте WHERE для UPDATE/DELETE!
- Транзакции защищают от частичных обновлений
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // ТЕСТ 1: ОСНОВЫ SQL
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '📝 Тест: Основы SQL и DDL/DML',
            'slug' => 'quiz-sql-m1-3',
            'type' => 'quiz',
            'sort_order' => 3,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест: Основы SQL и DDL/DML',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое SQL?', 'type' => 'single', 'options' => ['Язык программирования', 'Язык запросов к базам данных', 'Операционная система', 'Браузер'], 'correct_answer' => 1, 'explanation' => 'SQL — Structured Query Language, язык структурированных запросов.', 'xp' => 5],
                    ['question' => 'Какая команда создаёт таблицу?', 'type' => 'single', 'options' => ['INSERT TABLE', 'CREATE TABLE', 'MAKE TABLE', 'NEW TABLE'], 'correct_answer' => 1, 'explanation' => 'CREATE TABLE создаёт новую таблицу в базе данных.', 'xp' => 5],
                    ['question' => 'Что делает PRIMARY KEY?', 'type' => 'single', 'options' => ['Делает колонку текстовой', 'Уникально идентифицирует каждую строку', 'Создаёт индекс', 'Устанавливает значение по умолчанию'], 'correct_answer' => 1, 'explanation' => 'PRIMARY KEY — уникальный идентификатор каждой строки таблицы.', 'xp' => 10],
                    ['question' => 'Какой тип данных подходит для хранения цены?', 'type' => 'single', 'options' => ['INT', 'VARCHAR', 'DECIMAL', 'BOOLEAN'], 'correct_answer' => 2, 'explanation' => 'DECIMAL хранит точные числа — идеально для денег.', 'xp' => 10],
                    ['question' => 'Что делает AUTO_INCREMENT?', 'type' => 'single', 'options' => ['Автоматически увеличивает значение', 'Создаёт новую колонку', 'Удаляет строки', 'Создаёт индекс'], 'correct_answer' => 0, 'explanation' => 'AUTO_INCREMENT автоматически генерирует уникальные числа.', 'xp' => 10],
                    ['question' => 'Чем TRUNCATE отличается от DELETE?', 'type' => 'single', 'options' => ['Ничем', 'TRUNCATE быстрее и сбрасывает автоинкремент', 'DELETE быстрее', 'TRUNCATE нельзя отменить'], 'correct_answer' => 1, 'explanation' => 'TRUNCATE удаляет все данные быстрее и сбрасывает AUTO_INCREMENT.', 'xp' => 10],
                    ['question' => 'Как безопасно обновить ВСЕ записи?', 'type' => 'single', 'options' => ['UPDATE без WHERE', 'UPDATE с WHERE + LIMIT', 'DELETE и INSERT', 'TRUNCATE и INSERT'], 'correct_answer' => 1, 'explanation' => 'Для массовых обновлений используйте WHERE + LIMIT для контроля.', 'xp' => 10],
                    ['question' => 'Что такое FOREIGN KEY?', 'type' => 'single', 'options' => ['Первичный ключ', 'Ссылка на ключ другой таблицы', 'Индекс', 'Ограничение уникальности'], 'correct_answer' => 1, 'explanation' => 'FOREIGN KEY создаёт ссылочную связь между таблицами.', 'xp' => 10],
                    ['question' => 'Как посмотреть структуру таблицы?', 'type' => 'single', 'options' => ['SHOW TABLE', 'DESCRIBE table_name', 'STRUCT table_name', 'INFO table_name'], 'correct_answer' => 1, 'explanation' => 'DESCRIBE (или SHOW COLUMNS) показывает структуру таблицы.', 'xp' => 5],
                    ['question' => 'Что такое DDL?', 'type' => 'single', 'options' => ['Язык манипуляции данными', 'Язык определения данных', 'Язык запросов', 'Язык транзакций'], 'correct_answer' => 1, 'explanation' => 'DDL — Data Definition Language: CREATE, ALTER, DROP.', 'xp' => 5],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 4: SELECT — ОСНОВЫ ЗАПРОСОВ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '4.1 SELECT: фильтрация, сортировка, условия',
            'slug' => 'sql-m4-l1',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'CONTENT'
# SELECT: фильтрация, сортировка, условия

## Теоретическая часть

### Базовый SELECT

```sql
-- Выбрать все колонки
SELECT * FROM employees;

-- Выбрать конкретные колонки
SELECT first_name, last_name, email FROM employees;

-- Псевдонимы (ALIAS)
SELECT
    first_name AS Имя,
    last_name AS Фамилия,
    salary AS Зарплата
FROM employees;

-- Уникальные значения
SELECT DISTINCT department_id FROM employees;

-- Уникальные комбинации
SELECT DISTINCT department_id, is_active FROM employees;

-- Ограничение количества
SELECT * FROM employees LIMIT 10;          -- первые 10
SELECT * FROM employees LIMIT 10 OFFSET 5; -- 10 начиная с 6-й
```

### WHERE — фильтрация строк

```sql
-- Сравнение
SELECT * FROM employees WHERE salary > 70000;
SELECT * FROM employees WHERE hire_date >= '2025-01-01';
SELECT * FROM employees WHERE department_id = 1;

-- IN — проверка в списке
SELECT * FROM employees WHERE department_id IN (1, 2, 3);
SELECT * FROM employees WHERE first_name IN ('Иван', 'Мария');

-- NOT IN
SELECT * FROM employees WHERE department_id NOT IN (3, 4);

-- BETWEEN — диапазон (включительно)
SELECT * FROM employees WHERE salary BETWEEN 60000 AND 90000;
SELECT * FROM employees WHERE hire_date BETWEEN '2025-01-01' AND '2025-12-31';

-- LIKE — поиск по шаблону
SELECT * FROM employees WHERE first_name LIKE 'И%';      -- начинается на И
SELECT * FROM employees WHERE email LIKE '%@gmail.com';  -- заканчивается на @gmail.com
SELECT * FROM employees WHERE name LIKE '%ов';           -- заканчивается на ов
SELECT * FROM employees WHERE name LIKE '_ан';           -- 2 символа, заканчивается на ан

-- Шаблоны LIKE:
-- %  — любое количество любых символов
-- _  — ровно один любой символ

-- IS NULL / IS NOT NULL
SELECT * FROM employees WHERE phone IS NULL;
SELECT * FROM employees WHERE phone IS NOT NULL;

-- Логические операторы
SELECT * FROM employees
WHERE department_id = 1 AND salary > 80000;

SELECT * FROM employees
WHERE department_id = 1 OR department_id = 2;

SELECT * FROM employees
WHERE NOT is_active = FALSE;

-- Комбинирование
SELECT * FROM employees
WHERE (department_id = 1 OR department_id = 2)
AND salary > 70000
AND hire_date >= '2025-01-01';
```

### ORDER BY — сортировка

```sql
-- По одной колонке
SELECT * FROM employees ORDER BY last_name;

-- По убыванию
SELECT * FROM employees ORDER BY salary DESC;

-- По нескольким колонкам
SELECT * FROM employees
ORDER BY department_id ASC, salary DESC;

-- Сортировка по выражению
SELECT * FROM employees
ORDER BY salary * 12 DESC;  -- годовая зарплата

-- Сортировка по псевдониму
SELECT first_name, last_name, salary AS annual_salary
FROM employees
ORDER BY annual_salary DESC;

-- Сортировка по порядковому номеру колонки
SELECT first_name, last_name, salary
FROM employees
ORDER BY 3 DESC;  -- по 3-й колонке (salary)
```

### BETWEEN, IN, EXISTS

```sql
-- BETWEEN для дат
SELECT * FROM orders
WHERE order_date BETWEEN '2026-01-01' AND '2026-06-30';

-- IN с подзапросом
SELECT * FROM employees
WHERE department_id IN (
    SELECT id FROM departments WHERE budget > 500000
);

-- EXISTS — проверка существования
SELECT * FROM departments d
WHERE EXISTS (
    SELECT 1 FROM employees e WHERE e.department_id = d.id
);
-- Departments, в которых есть хотя бы один сотрудник

-- NOT EXISTS
SELECT * FROM departments d
WHERE NOT EXISTS (
    SELECT 1 FROM employees e WHERE e.department_id = d.id
);
-- Departments без сотрудников
```

### Вычисляемые колонки

```sql
SELECT
    first_name,
    last_name,
    salary,
    salary * 12 AS annual_salary,
    salary * 0.13 AS tax,
    CONCAT(first_name, ' ', last_name) AS full_name
FROM employees;
```

## Практические задания

1. Выберите всех сотрудников с зарплатой выше 80000
2. Найдите сотрудников, нанятых в 2025 году
3. Отсортируйте сотрудников по фамилии, затем по зарплате
4. Найдите сотрудников с email на gmail.com
5. Выведите годовую зарплату для каждого сотрудника

## Резюме

- `SELECT` извлекает данные, `WHERE` фильтрует
- `ORDER BY` сортирует: ASC (по умолчанию) / DESC
- `IN`, `BETWEEN`, `LIKE` для расширенной фильтрации
- `IS NULL` / `IS NOT NULL` для проверки пустых значений
- Псевдонимы `AS` делают вывод читаемым
- `LIMIT ... OFFSET` для пагинации
CONTENT
        ];

        $lessons[] = [
            'title' => '4.2 SELECT: DISTINCT,_aliases,表达式',
            'slug' => 'sql-m4-l2',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'CONTENT'
# SELECT: выражения, функции, группировка

## Теоретическая часть

### Встроенные функции SQL

**Строковые функции:**

```sql
SELECT
    CONCAT(first_name, ' ', last_name) AS full_name,     -- объединение
    UPPER(email) AS email_upper,                          -- в верхний регистр
    LOWER(email) AS email_lower,                          -- в нижний регистр
    LENGTH(first_name) AS name_length,                    -- длина строки
    TRIM('  Hello  ') AS trimmed,                         -- убрать пробелы
    REPLACE(email, '@company.com', '@corp.com'),          -- замена
    SUBSTRING(first_name, 1, 3) AS first_3_chars,        -- подстрока
    LEFT(email, 5) AS first_5_chars,                      -- первые N символов
    REVERSE(first_name) AS reversed                       -- реверс
FROM employees;
```

**Числовые функции:**

```sql
SELECT
    ROUND(salary, 0) AS rounded,         -- округление
    CEIL(salary / 1000) AS ceiled,       -- округление вверх
    FLOOR(salary / 1000) AS floored,     -- округление вниз
    ABS(-5000) AS absolute,              -- модуль
    MOD(salary, 1000) AS remainder,      -- остаток от деления
    POWER(2, 10) AS power,               -- возведение в степень
    SQRT(salary) AS square_root          -- квадратный корень
FROM employees;
```

**Функции даты:**

```sql
SELECT
    NOW() AS current_datetime,                      -- текущие дата и время
    CURDATE() AS current_date,                      -- текущая дата
    YEAR(hire_date) AS hire_year,                   -- год
    MONTH(hire_date) AS hire_month,                 -- месяц
    DAY(hire_date) AS hire_day,                     -- день
    DATEDIFF(CURDATE(), hire_date) AS days_employed,-- разница в днях
    DATE_FORMAT(hire_date, '%d.%m.%Y') AS formatted,-- форматирование
    DATE_ADD(hire_date, INTERVAL 1 YEAR) AS next_year,
    DATE_SUB(hire_date, INTERVAL 6 MONTH) AS six_months_ago
FROM employees;
```

**Условные выражения:**

```sql
-- CASE — условная логика
SELECT
    first_name,
    salary,
    CASE
        WHEN salary >= 100000 THEN 'Высокая'
        WHEN salary >= 70000 THEN 'Средняя'
        WHEN salary >= 50000 THEN 'Ниже средней'
        ELSE 'Низкая'
    END AS salary_grade
FROM employees;

-- CASE с конкретными значениями
SELECT
    first_name,
    department_id,
    CASE department_id
        WHEN 1 THEN 'Разработка'
        WHEN 2 THEN 'Маркетинг'
        WHEN 3 THEN 'HR'
        ELSE 'Другое'
    END AS department_name
FROM employees;

-- IFNULL / COALESCE
SELECT
    first_name,
    COALESCE(phone, 'Не указан') AS phone,
    IFNULL(manager_id, 'Нет руководителя') AS manager
FROM employees;
```

### GROUP BY — группировка

```sql
-- Количество сотрудников в каждом отделе
SELECT
    department_id,
    COUNT(*) AS employee_count
FROM employees
WHERE is_active = TRUE
GROUP BY department_id;

-- Средняя зарплата по отделам
SELECT
    department_id,
    ROUND(AVG(salary), 2) AS avg_salary,
    MIN(salary) AS min_salary,
    MAX(salary) AS max_salary,
    SUM(salary) AS total_salary
FROM employees
GROUP BY department_id;

-- GROUP BY с JOIN
SELECT
    d.name AS department,
    COUNT(e.id) AS employee_count,
    ROUND(AVG(e.salary), 2) AS avg_salary
FROM departments d
LEFT JOIN employees e ON d.id = e.department_id
GROUP BY d.id, d.name
ORDER BY employee_count DESC;
```

### HAVING — фильтрация после группировки

```sql
-- Отделы с более чем 5 сотрудниками
SELECT
    department_id,
    COUNT(*) AS employee_count
FROM employees
WHERE is_active = TRUE
GROUP BY department_id
HAVING COUNT(*) > 5;

-- Отделы со средней зарплатой выше 80000
SELECT
    department_id,
    ROUND(AVG(salary), 2) AS avg_salary
FROM employees
GROUP BY department_id
HAVING AVG(salary) > 80000
ORDER BY avg_salary DESC;
```

**WHERE vs HAVING:**

| WHERE | HAVING |
|-------|--------|
| Фильтрует строки ДО группировки | Фильтрует группы ПОСЛЕ группировки |
| Не может использовать агрегатные функции | Может использовать агрегатные функции |
| Быстрее (фильтрация на раннем этапе) | Медленнее (группировка уже выполнена) |

### Порядок выполнения SQL

```sql
-- Порядок выполнения (важно для понимания!):
-- 1. FROM     — определить таблицу
-- 2. JOIN     — соединить таблицы
-- 3. WHERE    — фильтрация строк
-- 4. GROUP BY — группировка
-- 5. HAVING   — фильтрация групп
-- 6. SELECT   — выбор колонок
-- 7. DISTINCT — уникальные значения
-- 8. ORDER BY — сортировка
-- 9. LIMIT    — ограничение количества

-- Пример:
SELECT department_id, COUNT(*) AS cnt     -- 6. SELECT
FROM employees                             -- 1. FROM
WHERE is_active = TRUE                     -- 3. WHERE
GROUP BY department_id                     -- 4. GROUP BY
HAVING COUNT(*) > 3                        -- 5. HAVING
ORDER BY cnt DESC                          -- 8. ORDER BY
LIMIT 5;                                   -- 9. LIMIT
```

## Практические задания

1. Найдите количество сотрудников по каждому отделу
2. Рассчитайте среднюю, минимальную и максимальную зарплату по отделам
3. Используйте CASE для категоризации сотрудников по зарплате
4. Найдите отделы, где средняя зарплата выше 80000
5. Выведите список сотрудников с полным именем и датой найма в формате DD.MM.YYYY

## Резюме

- Строковые, числовые и датные функции расширяют возможности SELECT
- `CASE WHEN ... THEN ... END` для условной логики
- `GROUP BY` группирует строки для агрегации
- `HAVING` фильтрует результат группировки (в отличие от WHERE)
- Порядок выполнения: FROM → WHERE → GROUP BY → HAVING → SELECT → ORDER BY → LIMIT
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 5: JOIN — СОЕДИНЕНИЕ ТАБЛИЦ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '5.1 JOIN: все типы соединений таблиц',
            'slug' => 'sql-m5-l1',
            'type' => 'text',
            'sort_order' => 6,
            'is_free' => false,
            'content' => <<<'CONTENT'
# JOIN: все типы соединений таблиц

## Теоретическая часть

### Зачем нужны JOIN?

В реляционной базе данных данные разнесены по таблицам для нормализации. JOIN позволяет объединять данные из нескольких таблиц в одном запросе.

```
departments                    employees
+----+------------+           +----+----------+-----------+
| id | name       |           | id | name     | dept_id   |
+----+------------+           +----+----------+-----------+
|  1 | Разработка |     ←→    |  1 | Иван     |     1     |
|  2 | Маркетинг  |     ←→    |  2 | Мария    |     2     |
|  3 | HR         |     ←→    |  3 | Пётр     |     1     |
+----+------------+           +----+----------+-----------+
```

### INNER JOIN — внутреннее соединение

Возвращает строки, которые есть в ОБОИХ таблицах.

```sql
SELECT
    e.first_name,
    e.last_name,
    d.name AS department
FROM employees e
INNER JOIN departments d ON e.department_id = d.id;
```

```
employees  INNER JOIN  departments
    ┌──────────┐
    │  ██████  │  ← только совпадающие строки
    │  ██████  │
    └──────────┘
```

Результат:
```
+----------+-----------+------------+
| first_name | last_name | department |
+----------+-----------+------------+
| Иван     | Петров    | Разработка |
| Мария    | Иванова   | Маркетинг  |
| Пётр     | Сидоров   | Разработка |
+----------+-----------+------------+
```

### LEFT JOIN — левое соединение

Возвращает ВСЕ строки из левой таблицы и совпадающие из правой.

```sql
SELECT
    e.first_name,
    e.last_name,
    d.name AS department
FROM employees e
LEFT JOIN departments d ON e.department_id = d.id;
```

```
    ┌──────────┐
██████████████│  ← все из левой + совпадающие из правой
██████████████│
    └──────────┘
```

Результат (сотрудники без отдела тоже показаны):
```
+----------+-----------+------------+
| first_name | last_name | department |
+----------+-----------+------------+
| Иван     | Петров    | Разработка |
| Мария    | Иванова   | Маркетинг  |
| Пётр     | Сидоров   | Разработка |
| Анна     | Козлова   | NULL       |  ← нет отдела
+----------+-----------+------------+
```

### RIGHT JOIN — правое соединение

Возвращает ВСЕ строки из правой таблицы и совпадающие из левой.

```sql
SELECT
    e.first_name,
    e.last_name,
    d.name AS department
FROM employees e
RIGHT JOIN departments d ON e.department_id = d.id;
```

```
    ┌──────────┐
│██████████████  ← все из правой + совпадающие из левой
│██████████████
    └──────────┘
```

### FULL OUTER JOIN — полное соединение

Возвращает ВСЕ строки из ОБОИХ таблиц.

```sql
-- PostgreSQL / SQL Server:
SELECT
    e.first_name,
    d.name AS department
FROM employees e
FULL OUTER JOIN departments d ON e.department_id = d.id;

-- MySQL: имитация через UNION
SELECT
    e.first_name,
    d.name AS department
FROM employees e
LEFT JOIN departments d ON e.department_id = d.id
UNION
SELECT
    e.first_name,
    d.name AS department
FROM employees e
RIGHT JOIN departments d ON e.department_id = d.id;
```

### CROSS JOIN — декартово произведение

Возвращает все комбинации строк из двух таблиц.

```sql
SELECT
    e.first_name,
    p.project_name
FROM employees e
CROSS JOIN projects p;
-- Если 5 сотрудников и 3 проекта → 15 строк
```

### SELF JOIN — соединение таблицы с собой

```sql
-- Найти всех сотрудников и их руководителей
SELECT
    e.first_name AS employee,
    m.first_name AS manager
FROM employees e
LEFT JOIN employees m ON e.manager_id = m.id;
```

### Множественные JOIN

```sql
SELECT
    e.first_name,
    e.last_name,
    d.name AS department,
    p.title AS project
FROM employees e
INNER JOIN departments d ON e.department_id = d.id
INNER JOIN employee_projects ep ON e.id = ep.employee_id
INNER JOIN projects p ON ep.project_id = p.id
WHERE d.name = 'Разработка'
ORDER BY e.last_name;
```

### JOIN и агрегаты

```sql
SELECT
    d.name AS department,
    COUNT(e.id) AS employee_count,
    ROUND(AVG(e.salary), 2) AS avg_salary,
    MAX(e.salary) AS max_salary,
    MIN(e.salary) AS min_salary
FROM departments d
LEFT JOIN employees e ON d.id = e.department_id
WHERE e.is_active = TRUE OR e.is_active IS NULL
GROUP BY d.id, d.name
ORDER BY employee_count DESC;
```

## Практические задания

1. Выведите список сотрудников с названиями их отделов (INNER JOIN)
2. Найдите сотрудников без отдела (LEFT JOIN + WHERE ... IS NULL)
3. Покажите отделы без сотрудников (RIGHT JOIN)
4. Создайте расписание: каждый сотрудник × каждый проект (CROSS JOIN)
5. Выведите иерархию: сотрудник → руководитель (SELF JOIN)

## Резюме

- `INNER JOIN` — только совпадающие строки из обеих таблиц
- `LEFT JOIN` — все из левой + совпадающие из правой
- `RIGHT JOIN` — все из правой + совпадающие из левой
- `FULL JOIN` — все строки из обеих таблиц
- `CROSS JOIN` — декартово произведение
- `SELF JOIN` — таблица соединяется сама с собой
- `ON` определяет условие соединения
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // ТЕСТ 2: SELECT И JOIN
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '📝 Тест: SELECT и JOIN',
            'slug' => 'quiz-sql-m4-5',
            'type' => 'quiz',
            'sort_order' => 7,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: SELECT и JOIN',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой JOIN возвращает только совпадающие строки?', 'type' => 'single', 'options' => ['LEFT JOIN', 'RIGHT JOIN', 'INNER JOIN', 'FULL JOIN'], 'correct_answer' => 2, 'explanation' => 'INNER JOIN возвращает строки, которые есть в обеих таблицах.', 'xp' => 10],
                    ['question' => 'Что делает LEFT JOIN?', 'type' => 'single', 'options' => ['Все строки из правой', 'Все строки из левой + совпадающие из правой', 'Только совпадающие', 'Все строки из обеих'], 'correct_answer' => 1, 'explanation' => 'LEFT JOIN возвращает все строки левой таблицы и совпадения из правой.', 'xp' => 10],
                    ['question' => 'Чем HAVING отличается от WHERE?', 'type' => 'single', 'options' => ['Ничем', 'HAVING фильтрует после GROUP BY', 'WHERE быстрее', 'HAVING для дат'], 'correct_answer' => 1, 'explanation' => 'HAVING фильтрует группы после группировки, WHERE — строки до группировки.', 'xp' => 10],
                    ['question' => 'Какой порядок выполнения SQL?', 'type' => 'single', 'options' => ['SELECT → FROM → WHERE → GROUP BY', 'FROM → WHERE → GROUP BY → HAVING → SELECT → ORDER BY', 'FROM → SELECT → WHERE → GROUP BY', 'WHERE → FROM → GROUP BY → SELECT'], 'correct_answer' => 1, 'explanation' => 'Правильный порядок: FROM → JOIN → WHERE → GROUP BY → HAVING → SELECT → ORDER BY → LIMIT.', 'xp' => 10],
                    ['question' => 'Что такое CROSS JOIN?', 'type' => 'single', 'options' => ['Соединение по ключу', 'Декартово произведение всех строк', 'Самосоединение', 'Условное соединение'], 'correct_answer' => 1, 'explanation' => 'CROSS JOIN создаёт все возможные комбинации строк из двух таблиц.', 'xp' => 10],
                    ['question' => 'Как найти NULL значения?', 'type' => 'single', 'options' => ['= NULL', 'IS NULL', '== NULL', 'LIKE NULL'], 'correct_answer' => 1, 'explanation' => 'Для проверки на NULL используется IS NULL / IS NOT NULL.', 'xp' => 5],
                    ['question' => 'Что делает COUNT(*)?', 'type' => 'single', 'options' => ['Считает колонки', 'Считает количество строк', 'Считает уникальные значения', 'Считает сумму'], 'correct_answer' => 1, 'explanation' => 'COUNT(*) считает общее количество строк в группе или таблице.', 'xp' => 5],
                    ['question' => 'Как использовать подзапрос в WHERE?', 'type' => 'single', 'options' => ['WHERE id = SELECT', 'WHERE id IN (SELECT ...)', 'WHERE SELECT id', 'WHERE (SELECT id)'], 'correct_answer' => 1, 'explanation' => 'Подзапросы в WHERE используют IN, EXISTS или сравнения.', 'xp' => 10],
                    ['question' => 'Как ограничить 10 записей, начиная с 5-й?', 'type' => 'single', 'options' => ['LIMIT 5, 10', 'LIMIT 10 OFFSET 5', 'Оба варианта верны', 'Ни один'], 'correct_answer' => 2, 'explanation' => 'LIMIT 5,10 и LIMIT 10 OFFSET 5 — оба способа работают.', 'xp' => 10],
                    ['question' => 'Что делает ORDER BY ... DESC?', 'type' => 'single', 'options' => ['Сортировка по возрастанию', 'Сортировка по убыванию', 'Сортировка по алфавиту', 'Без сортировки'], 'correct_answer' => 1, 'explanation' => 'DESC — descending (по убыванию), ASC — ascending (по возрастанию).', 'xp' => 5],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 6: АГРЕГАТНЫЕ ФУНКЦИИ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '6.1 Агрегатные функции и GROUP BY',
            'slug' => 'sql-m6-l1',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Агрегатные функции и GROUP BY

## Теоретическая часть

### Основные агрегатные функции

```sql
-- COUNT — количество
SELECT COUNT(*) AS total_employees FROM employees;
SELECT COUNT(DISTINCT department_id) AS unique_departments FROM employees;
SELECT COUNT(phone) AS with_phone FROM employees;  -- не считает NULL

-- SUM — сумма
SELECT SUM(salary) AS total_salaries FROM employees;
SELECT SUM(salary) AS dept_total FROM employees WHERE department_id = 1;

-- AVG — среднее
SELECT ROUND(AVG(salary), 2) AS avg_salary FROM employees;

-- MIN / MAX — минимум / максимум
SELECT MIN(salary) AS min_salary, MAX(salary) AS max_salary FROM employees;
SELECT MIN(hire_date) AS first_hire FROM employees;
SELECT MAX(salary) AS highest_salary FROM employees;
```

### GROUP BY — группировка

```sql
-- Количество сотрудников по отделам
SELECT
    department_id,
    COUNT(*) AS employee_count
FROM employees
WHERE is_active = TRUE
GROUP BY department_id;

-- Зарплатная статистика по отделам
SELECT
    department_id,
    COUNT(*) AS headcount,
    ROUND(AVG(salary), 2) AS avg_salary,
    MIN(salary) AS min_salary,
    MAX(salary) AS max_salary,
    SUM(salary) AS total_salary
FROM employees
GROUP BY department_id
ORDER BY total_salary DESC;

-- Группировка по нескольким колонкам
SELECT
    department_id,
    is_active,
    COUNT(*) AS count
FROM employees
GROUP BY department_id, is_active;
```

### HAVING — фильтрация групп

```sql
-- Отделы с более чем 5 сотрудниками
SELECT
    department_id,
    COUNT(*) AS employee_count
FROM employees
WHERE is_active = TRUE
GROUP BY department_id
HAVING COUNT(*) > 5;

-- Отделы со средней зарплатой выше 80000
SELECT
    department_id,
    ROUND(AVG(salary), 2) AS avg_salary
FROM employees
GROUP BY department_id
HAVING AVG(salary) > 80000;

-- Комбинирование WHERE и HAVING
SELECT
    department_id,
    COUNT(*) AS employee_count,
    ROUND(AVG(salary), 2) AS avg_salary
FROM employees
WHERE hire_date >= '2024-01-01'  -- сначала фильтрация
GROUP BY department_id
HAVING COUNT(*) >= 3             -- потом фильтрация групп
ORDER BY avg_salary DESC;
```

### GROUP_CONCAT — объединение значений

```sql
-- Список сотрудников в каждом отделе (MySQL)
SELECT
    d.name AS department,
    GROUP_CONCAT(e.first_name ORDER BY e.first_name SEPARATOR ', ') AS employees
FROM departments d
LEFT JOIN employees e ON d.id = e.department_id
GROUP BY d.id, d.name;

-- Результат:
-- +------------+-----------------------------+
-- | department | employees                   |
-- +------------+-----------------------------+
-- | Разработка | Анна, Иван, Пётр           |
-- | Маркетинг  | Мария, Дмитрий             |
-- +------------+-----------------------------+
```

### Сложные аналитические запросы

```sql
-- Топ-3 самых высокооплачиваемых сотрудника в каждом отделе
SELECT
    department_id,
    first_name,
    last_name,
    salary,
    ROW_NUMBER() OVER (PARTITION BY department_id ORDER BY salary DESC) AS rank
FROM employees;

-- Отделы, где средняя зарплата выше средней по компании
SELECT
    department_id,
    ROUND(AVG(salary), 2) AS dept_avg
FROM employees
GROUP BY department_id
HAVING AVG(salary) > (SELECT AVG(salary) FROM employees);

-- Процентное соотношение зарплаты сотрудника к общему по отделу
SELECT
    first_name,
    last_name,
    salary,
    department_id,
    ROUND(salary / SUM(salary) OVER (PARTITION BY department_id) * 100, 2) AS salary_pct
FROM employees;
```

### Ранжирование

```sql
-- ROW_NUMBER — порядковый номер
SELECT
    first_name,
    salary,
    ROW_NUMBER() OVER (ORDER BY salary DESC) AS row_num
FROM employees;

-- RANK — с учётом повторов (пропускает позиции)
SELECT
    first_name,
    salary,
    RANK() OVER (ORDER BY salary DESC) AS rank_val
FROM employees;

-- DENSE_RANK — без пропусков
SELECT
    first_name,
    salary,
    DENSE_RANK() OVER (ORDER BY salary DESC) AS dense_rank_val
FROM employees;
```

## Практические задания

1. Посчитайте общее количество сотрудников, среднюю зарплату и сумму зарплат
2. Выведите количество сотрудников по каждому отделу
3. Найдите отделы со средней зарплата выше 80000
4. Используйте GROUP_CONCAT для списка сотрудников в каждом отделе
5. Ранжируйте сотрудников по зарплате с помощью ROW_NUMBER

## Резюме

- `COUNT`, `SUM`, `AVG`, `MIN`, `MAX` — основные агрегатные функции
- `GROUP BY` группирует строки для агрегации
- `HAVING` фильтрует результат группировки
- `GROUP_CONCAT` объединяет значения группы в строку
- Агрегаты игнорируют NULL значения
- Порядок: WHERE → GROUP BY → HAVING → SELECT
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 7: ПОДЗАПРОСЫ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '7.1 Подзапросы: scalar, IN, EXISTS',
            'slug' => 'sql-m7-l1',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Подзапросы: scalar, IN, EXISTS

## Теоретическая часть

**Подзапрос (subquery)** — SQL-запрос, вложенный внутри другого запроса.

### Scalar подзапрос

Возвращает одно значение (одна строка, одна колонка).

```sql
-- Сотрудники с зарплатой выше средней
SELECT first_name, last_name, salary
FROM employees
WHERE salary > (SELECT AVG(salary) FROM employees);

-- Сотрудник с максимальной зарплатой
SELECT first_name, last_name, salary
FROM employees
WHERE salary = (SELECT MAX(salary) FROM employees);

-- Добавить колонку с общим количеством
SELECT
    first_name,
    salary,
    (SELECT COUNT(*) FROM employees) AS total_employees,
    ROUND(salary / (SELECT AVG(salary) FROM employees) * 100, 2) AS pct_of_avg
FROM employees;
```

### IN подзапрос

```sql
-- Сотрудники из отделов с бюджетом > 500000
SELECT first_name, last_name
FROM employees
WHERE department_id IN (
    SELECT id FROM departments WHERE budget > 500000
);

-- NOT IN
SELECT first_name, last_name
FROM employees
WHERE department_id NOT IN (
    SELECT id FROM departments WHERE name = 'HR'
);

-- IN с multiple колонками (MySQL)
SELECT * FROM employees
WHERE (department_id, is_active) IN (
    SELECT id, TRUE FROM departments WHERE budget > 300000
);
```

### EXISTS / NOT EXISTS

```sql
-- Отделы, в которых есть сотрудники
SELECT d.name
FROM departments d
WHERE EXISTS (
    SELECT 1 FROM employees e WHERE e.department_id = d.id
);

-- Отделы БЕЗ сотрудников
SELECT d.name
FROM departments d
WHERE NOT EXISTS (
    SELECT 1 FROM employees e WHERE e.department_id = d.id
);

-- Сотрудники, которые руководят другими сотрудниками
SELECT DISTINCT e.first_name, e.last_name
FROM employees e
WHERE EXISTS (
    SELECT 1 FROM employees m WHERE m.manager_id = e.id
);
```

### IN vs EXISTS

| Критерий | IN | EXISTS |
|----------|-----|--------|
| Подзапрос | Маленький результат | Большая таблица |
| Производительность | Зависит от размера | Обычно быстрее для больших данных |
| NULL | Осторожно с NULL | Не зависит от NULL |
| Читаемость | Проще | Часто понятнее |

### Коррелированные подзапросы

Подзапрос ссылается на внешний запрос — выполняется для каждой строки.

```sql
-- Зарплата сотрудника и средняя по его отделу
SELECT
    e.first_name,
    e.salary,
    (SELECT ROUND(AVG(s2.salary), 2)
     FROM employees s2
     WHERE s2.department_id = e.department_id) AS dept_avg,
    e.salary - (SELECT AVG(s2.salary)
                FROM employees s2
                WHERE s2.department_id = e.department_id) AS diff_from_avg
FROM employees e;

-- Сотрудники с максимальной зарплатой в своём отделе
SELECT e1.first_name, e1.last_name, e1.salary, e1.department_id
FROM employees e1
WHERE e1.salary = (
    SELECT MAX(e2.salary)
    FROM employees e2
    WHERE e2.department_id = e1.department_id
);
```

### Подзапрос в FROM

```sql
-- Аналитика по отделам как временная таблица
SELECT
    dept_stats.department_id,
    dept_stats.avg_salary,
    dept_stats.headcount,
    e.first_name AS highest_paid
FROM (
    SELECT
        department_id,
        ROUND(AVG(salary), 2) AS avg_salary,
        COUNT(*) AS headcount,
        MAX(salary) AS max_salary
    FROM employees
    GROUP BY department_id
) AS dept_stats
INNER JOIN employees e ON e.department_id = dept_stats.department_id
    AND e.salary = dept_stats.max_salary;
```

### Подзапрос в SELECT

```sql
SELECT
    d.name AS department,
    (SELECT COUNT(*) FROM employees e WHERE e.department_id = d.id) AS employee_count,
    (SELECT ROUND(AVG(e.salary), 2) FROM employees e WHERE e.department_id = d.id) AS avg_salary
FROM departments d
ORDER BY employee_count DESC;
```

## Практические задания

1. Найдите сотрудников с зарплатой выше средней
2. Выведите отделы, в которых есть хотя бы один сотрудник (EXISTS)
3. Найдите отделы без сотрудников (NOT EXISTS)
4. Определите самых высокооплачиваемых в каждом отделе
5. Сравните зарплату каждого сотрудника со средней по отделу

## Резюме

- Scalar подзапрос возвращает одно значение
- IN проверяет вхождение в список результатов
- EXISTS проверяет существование связанных строк
- Коррелированные подзапросы выполняются для каждой строки внешнего запроса
- EXISTS обычно быстрее IN для больших объёмов данных
- Подзапросы можно использовать в WHERE, SELECT, FROM
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 8: ИНДЕКСЫ И ОПТИМИЗАЦИЯ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '8.1 Индексы и оптимизация запросов',
            'slug' => 'sql-m8-l1',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Индексы и оптимизация запросов

## Теоретическая часть

### Что такое индекс?

**Индекс** — структура данных, ускоряющая поиск в таблице. Представьте оглавление книги — вместо чтения всего текста вы идёте сразу к нужной странице.

```
Без индекса:   SCAN 1,000,000 строк → нашли 10
С индексом:    INDEX LOOKUP → нашли 10 (мгновенно)
```

### Типы индексов

```sql
-- Обычный (B-Tree) индекс
CREATE INDEX idx_employees_email ON employees(email);

-- Уникальный индекс
CREATE UNIQUE INDEX idx_employees_email_unique ON employees(email);

-- Составной (композитный) индекс
CREATE INDEX idx_emp_dept_salary ON employees(department_id, salary);

-- Индекс для полнотекстового поиска (MySQL)
CREATE FULLTEXT INDEX idx_emp_name ON employees(first_name, last_name);
```

### Когда создавать индексы

```sql
-- СОЗДАВАЙТЕ индексы на:
-- 1. Колонки в WHERE
CREATE INDEX idx_emp_active ON employees(is_active);

-- 2. Колонки в JOIN
CREATE INDEX idx_emp_dept ON employees(department_id);

-- 3. Колонки в ORDER BY
CREATE INDEX idx_emp_salary ON employees(salary);

-- 4. Составные индексы для часто используемых комбинаций
CREATE INDEX idx_emp_dept_active ON employees(department_id, is_active);

-- НЕ создавайте индексы на:
-- - Маленькие таблицы (< 1000 строк)
-- - Колонки с низкой селективностью (boolean, gender)
-- - Колонки, которые редко используются в запросах
```

### Анализ запросов: EXPLAIN

```sql
-- Показать план выполнения запроса
EXPLAIN SELECT * FROM employees WHERE department_id = 1;

-- Подробный анализ
EXPLAIN ANALYZE SELECT * FROM employees WHERE department_id = 1;

-- Пример вывода EXPLAIN:
-- +----+-------------+-----------+------+---------------+------+---------+-------+
-- | id | select_type | table     | type | possible_keys | key  | key_len | rows  |
-- +----+-------------+-----------+------+---------------+------+---------+-------+
-- |  1 | SIMPLE      | employees | ref  | idx_emp_dept  | idx  | 5       | 150   |
-- +----+-------------+-----------+------+---------------+------+---------+-------+

-- type (от лучшего к худшему):
-- system > const > eq_ref > ref > range > index > ALL
-- ALL = полный скан (медленно!)
```

### Типы доступа

| Тип | Описание | Скорость |
|-----|----------|----------|
| `const` | Поиск по PRIMARY KEY или UNIQUE | ★★★★★ |
| `eq_ref` | JOIN по PRIMARY KEY/UNIQUE | ★★★★☆ |
| `ref` | Поиск по индексу (не уникальный) | ★★★★☆ |
| `range` | Диапазонный поиск (BETWEEN, >, <) | ★★★☆☆ |
| `index` | Сканирование индекса | ★★☆☆☆ |
| `ALL` | Полное сканирование таблицы | ★☆☆☆☆ |

### Оптимизация запросов

```sql
-- ❌ ПЛОХО: функция на колонке (индекс не используется)
SELECT * FROM employees WHERE YEAR(hire_date) = 2025;

-- ✅ ХОРОШО: диапазон (индекс используется)
SELECT * FROM employees
WHERE hire_date >= '2025-01-01' AND hire_date < '2026-01-01';

-- ❌ ПЛОХО: % в начале (индекс не используется)
SELECT * FROM employees WHERE email LIKE '%@gmail.com';

-- ✅ ХОРОШО: % в конце (индекс используется)
SELECT * FROM employees WHERE email LIKE 'ivan%';

-- ❌ ПЛОХО: неявное приведение типов
SELECT * FROM employees WHERE department_id = '1';  -- department_id = INT

-- ✅ ХОРОШО: правильный тип
SELECT * FROM employees WHERE department_id = 1;

-- ❌ ПЛОХО: SELECT *
SELECT * FROM employees WHERE department_id = 1;

-- ✅ ХОРОШО: только нужные колонки
SELECT first_name, last_name, salary FROM employees WHERE department_id = 1;

-- ❌ ПЛОХО: NOT IN с подзапросом
SELECT * FROM employees WHERE department_id NOT IN (
    SELECT id FROM departments WHERE budget < 100000
);

-- ✅ ХОРОШО: NOT EXISTS
SELECT * FROM employees e
WHERE NOT EXISTS (
    SELECT 1 FROM departments d
    WHERE d.id = e.department_id AND d.budget < 100000
);
```

### Правила составных индексов

```sql
-- Составной индекс (a, b, c) используется при:
-- WHERE a = ?                          ✅ (prefix)
-- WHERE a = ? AND b = ?                ✅ (prefix)
-- WHERE a = ? AND b = ? AND c = ?      ✅ (full)
-- WHERE a = ? AND c = ?                ⚠️ (только a)
-- WHERE b = ?                          ❌ (без prefix)

-- Порядок колонок в составном индексе:
-- 1. Колонки с equality (=, IN)
-- 2. Колонки с range (>, <, BETWEEN)
-- 3. Колонки в ORDER BY
```

## Практические задания

1. Создайте индексы для таблицы employees
2. Используйте EXPLAIN для анализа медленных запросов
3. Оптимизируйте 5 запросов из предыдущих уроков
4. Сравните производительность до и после добавления индекса
5. Составьте правила, когда создавать индекс

## Резюме

- Индексы ускоряют поиск, но замедляют INSERT/UPDATE/DELETE
- PRIMARY KEY автоматически создаёт уникальный индекс
- EXPLAIN показывает план выполнения запроса
- Избегайте: функции на колонках, % в начале LIKE, SELECT *
- Составные индексы: соблюдайте порядок (equality → range → ORDER BY)
- Индексы на колонки с высокой селективностью
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 9: ТРАНЗАКЦИИ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '9.1 Транзакции и управление параллельным доступом',
            'slug' => 'sql-m9-l1',
            'type' => 'text',
            'sort_order' => 11,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Транзакции и управление параллельным доступом

## Теоретическая часть

### Что такое транзакция?

**Транзакция** — группа SQL-операций, которые выполняются как единое целое. Либо все выполняются успешно, либо ни одна не выполняется.

### ACID-свойства

| Свойство | Описание |
|----------|----------|
| **Atomicity** (Атомарность) | Все операции выполняются или ни одна |
| **Consistency** (Согласованность) | БД остаётся в валидном состоянии |
| **Isolation** (Изоляция) | Параллельные транзакции не влияют друг на друга |
| **Durability** (Долговечность) | Результат зафиксированной транзакции сохраняется |

### Базовые команды

```sql
-- Начать транзакцию
START TRANSACTION;
-- или
BEGIN;

-- Выполнить операции
UPDATE accounts SET balance = balance - 1000 WHERE id = 1;
UPDATE accounts SET balance = balance + 1000 WHERE id = 2;

-- Зафиксировать изменения
COMMIT;

-- Откатить изменения (если что-то пошло не так)
ROLLBACK;
```

### Транзакция: перевод денег

```sql
START TRANSACTION;

-- Проверяем баланс отправителя
SELECT balance INTO @sender_balance
FROM accounts WHERE id = 1;

-- Если баланс достаточен
IF @sender_balance >= 1000 THEN
    UPDATE accounts SET balance = balance - 1000 WHERE id = 1;
    UPDATE accounts SET balance = balance + 1000 WHERE id = 2;

    INSERT INTO transactions (from_id, to_id, amount, created_at)
    VALUES (1, 2, 1000, NOW());

    COMMIT;
ELSE
    ROLLBACK;
END IF;
```

### SAVEPOINT — точки сохранения

```sql
START TRANSACTION;

INSERT INTO orders (user_id, total) VALUES (1, 500);
SAVEPOINT order_created;

INSERT INTO order_items (order_id, product_id, quantity) VALUES (LAST_INSERT_ID(), 1, 2);
INSERT INTO order_items (order_id, product_id, quantity) VALUES (LAST_INSERT_ID(), 2, 1);

-- Если что-то пошло не так с товарами
ROLLBACK TO SAVEPOINT order_created;
-- Заказ остался, но товары отменены

COMMIT;
```

### Уровни изоляции

```sql
-- Показать текущий уровень изоляции
SELECT @@transaction_isolation;

-- Установить уровень изоляции
SET SESSION TRANSACTION ISOLATION LEVEL READ COMMITTED;
```

| Уровень | Описание | Проблемы |
|---------|----------|----------|
| `READ UNCOMMITTED` | Читает чужие изменения | Dirty reads |
| `READ COMMITTED` | Читает только зафиксированные | Non-repeatable reads |
| `REPEATABLE READ` | Повторяемые чтения | Phantom reads |
| `SERIALISABLE` | Полная изоляция | Низкая производительность |

### Проблемы параллельного доступа

```sql
-- Dirty Read (грязное чтение)
-- Транзакция A читает данные, которые B ещё не зафиксировала
-- B откатывается → A работала с невалидными данными

-- Non-Repeatable Read (неповторяемое чтение)
-- Транзакция A читает строку дважды
-- Между чтениями B обновляет и фиксирует строку
-- A получает разные результаты

-- Phantom Read (фантомное чтение)
-- Транзакция A читает набор строк
-- Транзакция B добавляет новую строку
-- A повторяет запрос и видит новую "фантомную" строку
```

### Блокировки

```sql
-- Явная блокировка на чтение
SELECT * FROM accounts WHERE id = 1 FOR SHARE;

-- Явная блокировка на запись
SELECT * FROM accounts WHERE id = 1 FOR UPDATE;

-- Блокировка таблицы
LOCK TABLES accounts WRITE;
-- или
LOCK TABLES accounts READ;
```

### Обработка ошибок в хранимых процедурах

```sql
DELIMITER //
CREATE PROCEDURE transfer_money(
    IN from_id INT,
    IN to_id INT,
    IN amount DECIMAL(10,2)
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SELECT 'Ошибка! Транзакция откачена.' AS result;
    END;

    START TRANSACTION;

    UPDATE accounts SET balance = balance - amount WHERE id = from_id;
    UPDATE accounts SET balance = balance + amount WHERE id = to_id;

    INSERT INTO transactions (from_id, to_id, amount)
    VALUES (from_id, to_id, amount);

    COMMIT;
    SELECT 'Перевод выполнен успешно!' AS result;
END //
DELIMITER ;

-- Вызов
CALL transfer_money(1, 2, 5000);
```

## Практические задания

1. Создайте транзакцию для перевода денег между счетами
2. Используйте SAVEPOINT для отмены части операций
3. Смоделируйте и исправьте проблему dirty read
4. Напишите хранимую процедуру с обработкой ошибок
5. Проведите стресс-тест: 2 транзакции одновременно

## Резюме

- Транзакции гарантируют атомарность операций
- COMMIT фиксирует, ROLLBACK откатывает
- SAVEPOINT позволяет откатить часть транзакции
- Уровни изоляции защищают от конкурентных проблем
- FOR UPDATE блокирует строки для чтения/записи
- Всегда обрабатывайте ошибки в транзакциях
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 10: CTE И ОКОННЫЕ ФУНКЦИИ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '10.1 CTE и оконные функции',
            'slug' => 'sql-m10-l1',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'CONTENT'
# CTE и оконные функции

## Теоретическая часть

### CTE (Common Table Expressions)

CTE — временная именованная результат-набор, доступная в рамках одного запроса. Аналог переменной для результата подзапроса.

```sql
-- Базовый CTE
WITH dept_stats AS (
    SELECT
        department_id,
        COUNT(*) AS headcount,
        ROUND(AVG(salary), 2) AS avg_salary
    FROM employees
    WHERE is_active = TRUE
    GROUP BY department_id
)
SELECT
    d.name AS department,
    ds.headcount,
    ds.avg_salary
FROM departments d
INNER JOIN dept_stats ds ON d.id = ds.department_id
WHERE ds.headcount > 3
ORDER BY ds.avg_salary DESC;
```

### Несколько CTE

```sql
WITH
high_salary AS (
    SELECT * FROM employees WHERE salary > 100000
),
recent_hires AS (
    SELECT * FROM employees WHERE hire_date >= '2025-01-01'
)
SELECT
    hs.first_name,
    hs.last_name,
    hs.salary,
    'Высокая зарплата' AS category
FROM high_salary hs
UNION ALL
SELECT
    rh.first_name,
    rh.last_name,
    rh.salary,
    'Новый сотрудник' AS category
FROM recent_hires rh
WHERE rh.id NOT IN (SELECT id FROM high_salary);
```

### Рекурсивный CTE

```sql
-- Иерархия сотрудников (руководители)
WITH RECURSIVE org_chart AS (
    -- Базовый случай: сотрудники без руководителя (CEO)
    SELECT
        id,
        first_name,
        last_name,
        manager_id,
        1 AS level,
        CAST(first_name AS CHAR(500)) AS path
    FROM employees
    WHERE manager_id IS NULL

    UNION ALL

    -- Рекурсивный случай: подчинённые
    SELECT
        e.id,
        e.first_name,
        e.last_name,
        e.manager_id,
        oc.level + 1,
        CONCAT(oc.path, ' → ', e.first_name)
    FROM employees e
    INNER JOIN org_chart oc ON e.manager_id = oc.id
)
SELECT
    CONCAT(REPEAT('  ', level - 1), first_name, ' ', last_name) AS org_structure,
    level,
    path
FROM org_chart
ORDER BY path;
```

### Оконные функции

Оконные функции вычисляют значения по набору строк, связанных с текущей строкой, БЕЗ группировки.

```sql
-- ROW_NUMBER — порядковый номер
SELECT
    first_name,
    department_id,
    salary,
    ROW_NUMBER() OVER (
        PARTITION BY department_id
        ORDER BY salary DESC
    ) AS row_num
FROM employees;

-- RANK — с пропусками при одинаковых значениях
SELECT
    first_name,
    salary,
    RANK() OVER (ORDER BY salary DESC) AS rank_val
FROM employees;

-- DENSE_RANK — без пропусков
SELECT
    first_name,
    salary,
    DENSE_RANK() OVER (ORDER BY salary DESC) AS dense_rank_val
FROM employees;

-- NTILE — разделение на N групп
SELECT
    first_name,
    salary,
    NTILE(4) OVER (ORDER BY salary DESC) AS salary_quartile
FROM employees;
```

### Агрегатные оконные функции

```sql
SELECT
    first_name,
    department_id,
    salary,
    COUNT(*) OVER (PARTITION BY department_id) AS dept_count,
    ROUND(AVG(salary) OVER (PARTITION BY department_id), 2) AS dept_avg,
    SUM(salary) OVER (PARTITION BY department_id) AS dept_total,
    MIN(salary) OVER (PARTITION BY department_id) AS dept_min,
    MAX(salary) OVER (PARTITION BY department_id) AS dept_max
FROM employees;
```

### Оконные функции для навигации

```sql
SELECT
    first_name,
    salary,
    -- Предыдущая и следующая строки
    LAG(salary, 1) OVER (ORDER BY salary) AS prev_salary,
    LEAD(salary, 1) OVER (ORDER BY salary) AS next_salary,

    -- Первое и последнее значение в группе
    FIRST_VALUE(salary) OVER (
        PARTITION BY department_id ORDER BY hire_date
    ) AS first_hired_salary,
    LAST_VALUE(salary) OVER (
        PARTITION BY department_id
        ORDER BY hire_date
        ROWS BETWEEN UNBOUNDED PRECEDING AND UNBOUNDED FOLLOWING
    ) AS last_hired_salary
FROM employees;
```

### Running Total (накопительный итог)

```sql
SELECT
    first_name,
    salary,
    SUM(salary) OVER (
        ORDER BY hire_date
        ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW
    ) AS running_total,
    ROUND(
        salary / SUM(salary) OVER (PARTITION BY department_id) * 100, 2
    ) AS pct_of_dept
FROM employees;
```

### Окно с фиксированным размером

```sql
-- Скользящее среднее (3 строки)
SELECT
    hire_date,
    salary,
    ROUND(AVG(salary) OVER (
        ORDER BY hire_date
        ROWS BETWEEN 1 PRECEDING AND 1 FOLLOWING
    ), 2) AS moving_avg
FROM employees;
```

## Практические задания

1. Используйте CTE для анализа зарплат по отделам
2. Создайте иерархическую структуру с рекурсивным CTE
3. Ранжируйте сотрудников по зарплате с ROW_NUMBER
4. Рассчитайте running total для транзакций
5. Вычислите процент каждой зарплаты от общего по отделу

## Резюме

- CTE — временные именованные наборы данных
- Рекурсивные CTE для иерархических данных
- Оконные функции вычисляют без группировки
- ROW_NUMBER, RANK, DENSE_RANK для ранжирования
- LAG/LEAD для доступа к соседним строкам
- SUM/AVG OVER для накопительных итогов
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 11: ПРЕДСТАВЛЕНИЯ И ХРАНИМЫЕ ПРОЦЕДУРЫ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '11.1 Views, хранимые процедуры и триггеры',
            'slug' => 'sql-m11-l1',
            'type' => 'text',
            'sort_order' => 13,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Views, хранимые процедуры и триггеры

## Теоретическая часть

### Views (Представления)

View — сохранённый SQL-запрос, который ведёт себя как таблица.

```sql
-- Создание view
CREATE VIEW v_employee_details AS
SELECT
    e.id,
    e.first_name,
    e.last_name,
    e.email,
    e.salary,
    d.name AS department_name,
    e.hire_date,
    DATEDIFF(CURDATE(), e.hire_date) AS days_employed
FROM employees e
LEFT JOIN departments d ON e.department_id = d.id
WHERE e.is_active = TRUE;

-- Использование view как таблицы
SELECT * FROM v_employee_details WHERE salary > 80000;

-- Обновление view
CREATE OR REPLACE VIEW v_employee_details AS
SELECT
    e.id,
    e.first_name,
    e.last_name,
    e.email,
    e.salary,
    d.name AS department_name,
    CONCAT(e.first_name, ' ', e.last_name) AS full_name,
    e.hire_date
FROM employees e
LEFT JOIN departments d ON e.department_id = d.id;

-- Удаление view
DROP VIEW IF EXISTS v_employee_details;

-- View для аналитики
CREATE VIEW v_salary_stats AS
SELECT
    department_id,
    COUNT(*) AS headcount,
    ROUND(AVG(salary), 2) AS avg_salary,
    MIN(salary) AS min_salary,
    MAX(salary) AS max_salary,
    SUM(salary) AS total_salary
FROM employees
WHERE is_active = TRUE
GROUP BY department_id;
```

### Хранимые процедуры

```sql
-- Простая процедура
DELIMITER //
CREATE PROCEDURE get_employees_by_dept(IN dept_id INT)
BEGIN
    SELECT first_name, last_name, salary
    FROM employees
    WHERE department_id = dept_id
    ORDER BY salary DESC;
END //
DELIMITER ;

-- Вызов
CALL get_employees_by_dept(1);

-- Процедура с несколькими параметрами
DELIMITER //
CREATE PROCEDURE add_employee(
    IN p_first_name VARCHAR(50),
    IN p_last_name VARCHAR(50),
    IN p_email VARCHAR(100),
    IN p_salary DECIMAL(10,2),
    IN p_dept_id INT
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        RESIGNAL;
    END;

    INSERT INTO employees (first_name, last_name, email, salary, department_id, hire_date)
    VALUES (p_first_name, p_last_name, p_email, p_salary, p_dept_id, CURDATE());

    SELECT LAST_INSERT_ID() AS new_employee_id;
END //
DELIMITER ;

CALL add_employee('Алексей', 'Смирнов', 'alexey@company.com', 75000, 1);
```

### Триггеры

```sql
-- Триггер BEFORE INSERT — автоматические вычисления
DELIMITER //
CREATE TRIGGER trg_employee_before_insert
BEFORE INSERT ON employees
FOR EACH ROW
BEGIN
    -- Автоматически установить дату найма
    IF NEW.hire_date IS NULL THEN
        SET NEW.hire_date = CURDATE();
    END IF;

    -- Проверка email
    IF NEW.email NOT LIKE '%_@_%.___' THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Некорректный формат email';
    END IF;
END //
DELIMITER ;

-- Триггер AFTER INSERT — логирование
CREATE TABLE employee_audit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT,
    action VARCHAR(10),
    old_data JSON,
    new_data JSON,
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

DELIMITER //
CREATE TRIGGER trg_employee_after_insert
AFTER INSERT ON employees
FOR EACH ROW
BEGIN
    INSERT INTO employee_audit (employee_id, action, new_data)
    VALUES (
        NEW.id,
        'INSERT',
        JSON_OBJECT(
            'first_name', NEW.first_name,
            'last_name', NEW.last_name,
            'salary', NEW.salary
        )
    );
END //
DELIMITER ;

-- Триггер BEFORE UPDATE — логирование изменений
DELIMITER //
CREATE TRIGGER trg_employee_before_update
BEFORE UPDATE ON employees
FOR EACH ROW
BEGIN
    INSERT INTO employee_audit (employee_id, action, old_data, new_data)
    VALUES (
        NEW.id,
        'UPDATE',
        JSON_OBJECT('salary', OLD.salary),
        JSON_OBJECT('salary', NEW.salary)
    );
END //
DELIMITER ;
```

## Практические задания

1. Создайте view для отчёта по сотрудникам
2. Напишите процедуру для поиска сотрудников по отделу
3. Создайте триггер для логирования всех изменений
4. Используйте view для упрощения сложных запросов
5. Создайте procedure с обработкой ошибок

## Резюме

- View сохраняют запросы для переиспользования
- Хранимые процедуры инкапсулируют логику на стороне БД
- Триггеры автоматически реагируют на изменения данных
- IN/OUT параметры для передачи данных в процедуры
- SIGNAL SQLSTATE для генерации ошибок
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 12: НОРМАЛИЗАЦИЯ И ПРОЕКТИРОВАНИЕ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '12.1 Нормализация и проектирование БД',
            'slug' => 'sql-m12-l1',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Нормализация и проектирование БД

## Теоретическая часть

### Зачем нормализация?

**Нормализация** — процесс структурирования таблиц для минимизации дублирования данных и обеспечения целостности.

```
До нормализации (одна таблица):
+----+--------+-----------+---------+------------+
| id | name   | dept_name | dept_budget | salary |
+----+--------+-----------+---------+------------+
|  1 | Иван   | Разработка | 500000 | 75000    |
|  2 | Мария  | Разработка | 500000 | 82000    | ← дублирование dept
|  3 | Пётр   | Маркетинг  | 300000 | 68000    |
+----+--------+-----------+---------+------------+

После нормализации:
employees:                departments:
+----+--------+-------+   +----+------------+---------+
| id | name   | dept  |   | id | name       | budget  |
+----+--------+-------+   +----+------------+---------+
|  1 | Иван   |   1   |   |  1 | Разработка | 500000 |
|  2 | Мария  |   1   |   |  2 | Маркетинг  | 300000 |
|  3 | Пётр   |   2   |   +----+------------+---------+
+----+--------+-------+
```

### Нормальные формы

**1NF (Первая нормальная форма):**
- Каждая колонка содержит атомарное значение
- Нет повторяющихся групп

```sql
-- ❌ Нарушение 1NF: список навыков в одной колонке
CREATE TABLE employees_bad (
    id INT PRIMARY KEY,
    name VARCHAR(100),
    skills VARCHAR(255)  -- "JavaScript,Python,SQL" — ПЛОХО
);

-- ✅ 1NF: отдельная таблица для навыков
CREATE TABLE employees (
    id INT PRIMARY KEY,
    name VARCHAR(100)
);

CREATE TABLE employee_skills (
    employee_id INT,
    skill_name VARCHAR(50),
    PRIMARY KEY (employee_id, skill_name),
    FOREIGN KEY (employee_id) REFERENCES employees(id)
);
```

**2NF (Вторая нормальная форма):**
- Уже в 1NF
- Все неключевые колонки зависят от ВСЕГО первичного ключа

```sql
-- ❌ Нарушение 2NF: составной ключ, но budget зависит только от dept_id
CREATE TABLE dept_budget_bad (
    dept_id INT,
    emp_id INT,
    dept_name VARCHAR(100),
    budget DECIMAL(12,2),
    PRIMARY KEY (dept_id, emp_id)
);

-- ✅ 2NF: разделяем
CREATE TABLE departments (
    id INT PRIMARY KEY,
    name VARCHAR(100),
    budget DECIMAL(12,2)
);

CREATE TABLE employees (
    id INT PRIMARY KEY,
    name VARCHAR(100),
    department_id INT,
    FOREIGN KEY (department_id) REFERENCES departments(id)
);
```

**3NF (Третья нормальная форма):**
- Уже в 2NF
- Нет транзитивных зависимостей (неключевая → неключевая)

```sql
-- ❌ Нарушение 3NF: city зависит от zip_code, а не от id
CREATE TABLE employees_bad (
    id INT PRIMARY KEY,
    name VARCHAR(100),
    zip_code VARCHAR(10),
    city VARCHAR(100)  -- транзивная зависимость
);

-- ✅ 3NF: отдельная таблица
CREATE TABLE employees (
    id INT PRIMARY KEY,
    name VARCHAR(100),
    zip_code VARCHAR(10),
    FOREIGN KEY (zip_code) REFERENCES zip_codes(code)
);

CREATE TABLE zip_codes (
    code VARCHAR(10) PRIMARY KEY,
    city VARCHAR(100),
    state VARCHAR(50)
);
```

### ER-диаграммы

```
[departments] 1 ←───∞ [employees] ∞ ────→ ∞ [projects]
     │                        │
     │                        │
     ↓                        ↓
[department_budget]    [employee_projects]
```

### Связи между таблицами

```sql
-- One-to-One (один к одному)
CREATE TABLE users (
    id INT PRIMARY KEY,
    name VARCHAR(100)
);

CREATE TABLE user_profiles (
    user_id INT PRIMARY KEY,
    bio TEXT,
    avatar_url VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- One-to-Many (один ко многим)
CREATE TABLE departments (
    id INT PRIMARY KEY,
    name VARCHAR(100)
);

CREATE TABLE employees (
    id INT PRIMARY KEY,
    name VARCHAR(100),
    department_id INT,
    FOREIGN KEY (department_id) REFERENCES departments(id)
);

-- Many-to-Many (многие ко многим)
CREATE TABLE students (
    id INT PRIMARY KEY,
    name VARCHAR(100)
);

CREATE TABLE courses (
    id INT PRIMARY KEY,
    title VARCHAR(200)
);

CREATE TABLE enrollments (
    student_id INT,
    course_id INT,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    grade CHAR(1),
    PRIMARY KEY (student_id, course_id),
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (course_id) REFERENCES courses(id)
);
```

### Denormalization — когда нарушать нормализацию

```sql
-- Денормализация нужна для:
-- 1. Чтения данных (аналитические запросы)
-- 2. Кэширования вычисляемых значений
-- 3. Уменьшения количества JOIN

-- Пример: добавить вычисляемую колонку
ALTER TABLE employees
ADD COLUMN full_name VARCHAR(100)
GENERATED ALWAYS AS (CONCAT(first_name, ' ', last_name)) STORED;

-- Индекс на вычисляемую колонку
CREATE INDEX idx_emp_full_name ON employees(full_name);
```

### Миграции

```sql
-- Пример миграции Laravel
-- 2026_01_01_000001_create_employees_table.php
Schema::create('employees', function (Blueprint $table) {
    $table->id();
    $table->foreignId('department_id')->constrained()->nullOnDelete();
    $table->string('first_name', 50);
    $table->string('last_name', 50);
    $table->string('email', 100)->unique();
    $table->decimal('salary', 10, 2);
    $table->date('hire_date');
    $table->boolean('is_active')->default(true);
    $table->timestamps();

    $table->index('department_id');
    $table->index('is_active');
});
```

## Практические задания

1. Нормализуйте таблицу с дублированием данных
2. Нарисуйте ER-диаграмму для интернет-магазина
3. Создайте таблицы для Many-to-Many связи
4. Определите, когда стоит денормализовать
5. Создайте миграции для нового модуля

## Резюме

- 1NF: атомарные значения, нет повторяющихся групп
- 2NF: нет частичных зависимостей от составного ключа
- 3NF: нет транзитивных зависимостей
- One-to-Many: внешний ключ в дочерней таблице
- Many-to-Many: промежуточная таблица
- Денормализация ускоряет чтение, но усложняет запись
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 5.2: ОПЕРАЦИИ НАД МНОЖЕСТВАМИ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '5.2 UNION, INTERSECT, EXCEPT: операции над множествами',
            'slug' => 'sql-m5-l2',
            'type' => 'text',
            'sort_order' => 18,
            'is_free' => false,
            'content' => <<<'CONTENT'
# UNION, INTERSECT, EXCEPT: операции над множествами

## Теоретическая часть

### UNION — объединение результатов

UNION объединяет результаты двух SELECT-запросов, убирая дубликаты.

```sql
-- Объединить сотрудников из двух отделов
SELECT first_name, last_name, salary
FROM employees WHERE department_id = 1
UNION
SELECT first_name, last_name, salary
FROM employees WHERE department_id = 2;

-- UNION ALL — с дубликатами (быстрее!)
SELECT first_name, last_name FROM employees WHERE department_id = 1
UNION ALL
SELECT first_name, last_name FROM employees WHERE department_id = 2;
```

**UNION vs UNION ALL:**

| Критерий | UNION | UNION ALL |
|----------|-------|-----------|
| Дубликаты | Убирает | Оставляет |
| Производительность | Медленнее (сортировка) | Быстрее |
| Когда использовать | Когда нужны уникальные | Когда дубликаты допустимы |

### Требования к UNION

```sql
-- Колонки должны иметь совместимые типы и количество
SELECT id, first_name, salary FROM employees WHERE department_id = 1
UNION
SELECT id, name, budget FROM departments WHERE id = 1;
-- ❌ ОШИБКА: разные типы и имена колонок

-- ✅ Правильно: одинаковое количество колонок, совместимые типы
SELECT id, name, 'employee' AS type FROM employees
UNION ALL
SELECT id, name, 'department' AS type FROM departments;
```

### INTERSECT — пересечение

Возвращает строки, которые есть в ОБОИХ запросах.

```sql
-- Сотрудники, которые есть и в проекте А, и в проекте Б
SELECT employee_id FROM project_a_members
INTERSECT
SELECT employee_id FROM project_b_members;

-- PostgreSQL/MySQL 8+:
SELECT e.first_name, e.last_name
FROM employees e
WHERE e.department_id IN (1, 2, 3)
INTERSECT
SELECT e.first_name, e.last_name
FROM employees e
WHERE e.salary > 80000;
-- Сотрудники, которые в отделах 1-3 И с зарплатой > 80000
```

### EXCEPT / MINUS — разность

Возвращает строки из первого запроса, которых НЕТ во втором.

```sql
-- PostgreSQL/MySQL 8+:
-- Сотрудники из отдела 1, которых нет в отделе 2
SELECT employee_id FROM dept_1_employees
EXCEPT
SELECT employee_id FROM dept_2_employees;

-- Oracle использует MINUS вместо EXCEPT
SELECT employee_id FROM dept_1_employees
MINUS
SELECT employee_id FROM dept_2_employees;
```

### Практические примеры

```sql
-- Все уникальные email из двух таблиц
SELECT email FROM users
UNION
SELECT email FROM newsletter_subscribers;

-- Товары, которые есть на складе и в корзинах
SELECT product_id FROM inventory WHERE quantity > 0
INTERSECT
SELECT product_id FROM cart_items;

-- Товары на складе, которые НЕ в корзинах
SELECT product_id FROM inventory WHERE quantity > 0
EXCEPT
SELECT product_id FROM cart_items;

-- Объединение с разными источниками данных
SELECT 'active' AS status, COUNT(*) FROM users WHERE last_login > DATE_SUB(NOW(), INTERVAL 30 DAY)
UNION ALL
SELECT 'inactive' AS status, COUNT(*) FROM users WHERE last_login <= DATE_SUB(NOW(), INTERVAL 30 DAY);
```

## Практические задания

1. Объедините списки студентов из двух групп с UNION ALL
2. Найдите студентов, которые сдают оба предмета (INTERSECT)
3. Определите студентов, которые не сдают математику (EXCEPT)
4. Создайте отчёт:активные + неактивные пользователи в одном запросе
5. Объедините данные из разных таблиц с одинаковой структурой

## Резюме

- UNION объединяет и убирает дубликаты, UNION ALL — быстрее с дубликатами
- INTERSECT возвращает пересечение двух наборов
- EXCEPT (MINUS) возвращает разность: что есть в первом, но нет во втором
- Колонки в UNION должны иметь совместимые типы и количество
- INTERSECT/EXCEPT доступны в PostgreSQL и MySQL 8+
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 6.2: СТРОКОВЫЕ И ДАТНЫЕ ФУНКЦИИ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '6.2 Строковые и датные функции SQL',
            'slug' => 'sql-m6-l2',
            'type' => 'text',
            'sort_order' => 19,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Строковые и датные функции SQL

## Теоретическая часть

### Строковые функции

```sql
-- Конкатенация
SELECT CONCAT(first_name, ' ', last_name) AS full_name FROM employees;
SELECT CONCAT_WS(', ', first_name, last_name, email) AS info FROM employees;
-- CONCAT_WS — конкатенация с разделителем

-- Регистр
SELECT UPPER('hello') AS upper_text;        -- HELLO
SELECT LOWER('HELLO') AS lower_text;        -- hello
SELECT INITCAP('hello world') AS init;      -- Hello World (PostgreSQL)

-- Длина и обрезка
SELECT LENGTH('Hello') AS len;              -- 5
SELECT CHAR_LENGTH('Привет') AS clen;       -- 6 (символов)
SELECT OCTET_LENGTH('Привет') AS olen;      -- 12 (байт)
SELECT TRIM('  hello  ') AS trimmed;        -- 'hello'
SELECT LTRIM('  hello') AS left_trimmed;    -- 'hello'
SELECT RTRIM('hello  ') AS right_trimmed;   -- 'hello'

-- Подстрока
SELECT SUBSTRING('Hello World' FROM 1 FOR 5);  -- 'Hello'
SELECT LEFT('Hello', 3);                        -- 'Hel'
SELECT RIGHT('Hello', 3);                       -- 'llo'
SELECT MID('Hello World', 7, 5);                -- 'World'

-- Поиск и замена
SELECT REPLACE('Hello World', 'World', 'SQL');  -- 'Hello SQL'
SELECT LOCATE('World', 'Hello World');          -- 7 (позиция)
SELECT INSTR('Hello World', 'World');           -- 7 (аналог LOCATE)
SELECT REVERSE('Hello');                        -- 'olleH'

-- Повторение и补白
SELECT REPEAT('ab', 3);                         -- 'ababab'
SELECT LPAD('42', 5, '0');                      -- '00042'
SELECT RPAD('Hi', 5, '.');                      -- 'Hi...'

-- Извлечение по регулярному выражению (MySQL)
SELECT REGEXP_SUBSTR('abc123def', '[0-9]+');    -- '123'
SELECT REGEXP_REPLACE('abc123', '[0-9]', '#');  -- 'abc###'
```

### Форматирование строк

```sql
-- FORMAT (MySQL) — число с разделителем тысяч
SELECT FORMAT(1234567.89, 2);  -- '1,234,567.89'

-- CONCAT для форматирования
SELECT CONCAT('$', FORMAT(salary, 2)) AS formatted_salary FROM employees;

-- Замена NULL значений
SELECT
    COALESCE(phone, 'Не указан') AS phone,
    IFNULL(manager_id, 'Нет') AS manager,
    NULLIF(salary, 0) AS salary  -- вернёт NULL если salary = 0
FROM employees;
```

### Датные функции

```sql
-- Текущие дата и время
SELECT NOW();                          -- '2026-07-08 14:30:00'
SELECT CURDATE();                      -- '2026-07-08'
SELECT CURTIME();                      -- '14:30:00'
SELECT UNIX_TIMESTAMP();               -- 1720438200

-- Извлечение компонентов
SELECT YEAR('2026-07-08');             -- 2026
SELECT MONTH('2026-07-08');            -- 7
SELECT DAY('2026-07-08');              -- 8
SELECT HOUR('14:30:00');               -- 14
SELECT MINUTE('14:30:00');             -- 30
SELECT SECOND('14:30:00');             -- 0
SELECT DAYOFWEEK('2026-07-08');        -- 4 (среда)
SELECT DAYNAME('2026-07-08');          -- 'Wednesday'
SELECT MONTHNAME('2026-07-08');        -- 'July'

-- Добавление/вычитание интервалов
SELECT DATE_ADD('2026-07-08', INTERVAL 7 DAY);          -- '2026-07-15'
SELECT DATE_SUB('2026-07-08', INTERVAL 1 MONTH);         -- '2026-06-08'
SELECT DATE_ADD(NOW(), INTERVAL 2 HOUR);                  -- через 2 часа
SELECT DATE_ADD('2026-07-08', INTERVAL '1:30' HOUR_MINUTE); -- +1ч 30мин

-- Разница между датами
SELECT DATEDIFF('2026-12-31', '2026-07-08');  -- 176 (дней)
SELECT TIMESTAMPDIFF(MONTH, '2026-01-01', '2026-07-08');  -- 6

-- Форматирование дат
SELECT DATE_FORMAT('2026-07-08', '%d.%m.%Y');        -- '08.07.2026'
SELECT DATE_FORMAT(NOW(), '%d %B %Y в %H:%M');       -- '08 июля 2026 в 14:30'
SELECT DATE_FORMAT(NOW(), '%W, %d %M %Y');           -- 'Wednesday, 08 July 2026'

-- PostgreSQL:
SELECT TO_CHAR('2026-07-08'::date, 'DD.MM.YYYY');   -- '08.07.2026'
SELECT TO_CHAR(NOW(), 'FMDay, DD FMMonth YYYY');     -- 'Wednesday, 08 July 2026'

-- Конвертация строк в даты
SELECT STR_TO_DATE('08.07.2026', '%d.%m.%Y');        -- '2026-07-08'
SELECT DATE('2026-07-08 14:30:00');                    -- '2026-07-08'

-- Последний день месяца
SELECT LAST_DAY('2026-02-15');                         -- '2026-02-28'

-- День недели, недели, квартала
SELECT WEEK('2026-07-08');          -- 27 (номер недели)
SELECT QUARTER('2026-07-08');       -- 3 (квартал)
SELECT DAYOFYEAR('2026-07-08');     -- 189 (день года)
```

### Практические примеры

```sql
-- Сотрудники, нанятые в этом году
SELECT first_name, last_name, hire_date
FROM employees
WHERE YEAR(hire_date) = YEAR(CURDATE());

-- Сотрудники со стажем более 5 лет
SELECT first_name, last_name,
    TIMESTAMPDIFF(YEAR, hire_date, CURDATE()) AS years_employed
FROM employees
WHERE TIMESTAMPDIFF(YEAR, hire_date, CURDATE()) > 5;

-- Зарплата в формате '$75,000.00'
SELECT CONCAT('$', FORMAT(salary, 2)) AS formatted_salary
FROM employees
ORDER BY salary DESC;

-- Дни до следующего дня рождения (упрощённо)
SELECT first_name,
    DATEDIFF(
        DATE_ADD(hire_date, INTERVAL TIMESTAMPDIFF(YEAR, hire_date, CURDATE()) YEAR),
        CURDATE()
    ) AS days_since_hire
FROM employees;

-- Текстовый отчёт: "Иван Петров (Разработка, с 2024)"
SELECT CONCAT(
    e.first_name, ' ', e.last_name,
    ' (', d.name,
    ', с ', DATE_FORMAT(e.hire_date, '%Y'), ')'
) AS employee_info
FROM employees e
INNER JOIN departments d ON e.department_id = d.id;
```

## Практические задания

1. Выведите полное имя и email в верхнем регистре для каждого сотрудника
2. Посчитайте количество дней с момента найма для каждого сотрудника
3. Выведите дату найма в формате "DD месяц YYYY"
4. Найдите сотрудников, нанятых в последние 30 дней
5. Форматируйте зарплату с разделителем тысяч и знаком доллара

## Резюме

- CONCAT, CONCAT_WS для объединения строк
- UPPER, LOWER, TRIM, LENGTH для манипуляций
- SUBSTRING, REPLACE, LOCATE для поиска и замены
- YEAR, MONTH, DAY для извлечения компонентов даты
- DATE_ADD, DATE_SUB для арифметики дат
- DATE_FORMAT для форматирования вывода
- COALESCE, IFNULL, NULLIF для обработки NULL
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 10.2: ПРОДВИНУТЫЕ ОКОННЫЕ ФУНКЦИИ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '10.2 Продвинутые оконные функции и аналитика',
            'slug' => 'sql-m10-l2',
            'type' => 'text',
            'sort_order' => 20,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Продвинутые оконные функции и аналитика

## Теоретическая часть

### Определение окна (ROWS vs RANGE)

```sql
-- ROWS — физические строки (конкретное количество)
SELECT
    hire_date,
    salary,
    AVG(salary) OVER (
        ORDER BY hire_date
        ROWS BETWEEN 2 PRECEDING AND 2 FOLLOWING
    ) AS moving_avg_5
FROM employees;

-- RANGE — логический диапазон (по значениям)
SELECT
    hire_date,
    salary,
    SUM(salary) OVER (
        ORDER BY hire_date
        RANGE BETWEEN INTERVAL 30 DAY PRECEDING AND CURRENT ROW
    ) AS running_total_30_days
FROM employees;

-- UNBOUNDED — от/до конца
SELECT
    first_name,
    salary,
    SUM(salary) OVER (
        ORDER BY hire_date
        ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW
    ) AS cumulative_sum
FROM employees;
```

### Практические паттерны

```sql
-- 1. Nth highest salary в каждом отделе
SELECT * FROM (
    SELECT
        first_name,
        department_id,
        salary,
        DENSE_RANK() OVER (
            PARTITION BY department_id ORDER BY salary DESC
        ) AS salary_rank
    FROM employees
) ranked
WHERE salary_rank = 3;  -- 3-я по величине зарплата

-- 2. Разница между текущей и предыдущей зарплатой
SELECT
    first_name,
    salary,
    LAG(salary, 1, 0) OVER (ORDER BY hire_date) AS prev_salary,
    salary - LAG(salary, 1, 0) OVER (ORDER BY hire_date) AS diff
FROM employees;

-- 3. Процент от общего (без GROUP BY!)
SELECT
    first_name,
    department_id,
    salary,
    ROUND(salary / SUM(salary) OVER () * 100, 2) AS pct_total,
    ROUND(salary / SUM(salary) OVER (PARTITION BY department_id) * 100, 2) AS pct_dept
FROM employees;

-- 4. Скользящее среднее (3 месяца)
SELECT
    DATE_FORMAT(order_date, '%Y-%m') AS month,
    total,
    ROUND(AVG(total) OVER (
        ORDER BY order_date
        ROWS BETWEEN 2 PRECEDING AND CURRENT ROW
    ), 2) AS moving_avg_3m
FROM monthly_sales;

-- 5. Топ-N в каждой группе
SELECT * FROM (
    SELECT
        department_id,
        first_name,
        salary,
        ROW_NUMBER() OVER (
            PARTITION BY department_id
            ORDER BY salary DESC
        ) AS rn
    FROM employees
) t
WHERE rn <= 3;

-- 6. Gaps and Islands: найти последовательные дни без перерыва
WITH daily_orders AS (
    SELECT DATE(order_date) AS order_day, COUNT(*) AS orders
    FROM orders
    GROUP BY DATE(order_date)
),
grouped AS (
    SELECT
        order_day,
        orders,
        order_day - INTERVAL ROW_NUMBER() OVER (ORDER BY order_day) DAY AS grp
    FROM daily_orders
)
SELECT
    MIN(order_day) AS period_start,
    MAX(order_day) AS period_end,
    COUNT(*) AS consecutive_days
FROM grouped
GROUP BY grp
HAVING COUNT(*) >= 7;  -- Непрерывные серии 7+ дней
```

### Пивотирование (Pivot) через CASE

```sql
-- Пивот: строки → колонки
SELECT
    department_id,
    SUM(CASE WHEN YEAR(hire_date) = 2024 THEN 1 ELSE 0 END) AS hired_2024,
    SUM(CASE WHEN YEAR(hire_date) = 2025 THEN 1 ELSE 0 END) AS hired_2025,
    SUM(CASE WHEN YEAR(hire_date) = 2026 THEN 1 ELSE 0 END) AS hired_2026
FROM employees
GROUP BY department_id;

-- Пивот зарплат по кварталам
SELECT
    department_id,
    SUM(CASE WHEN QUARTER(hire_date) = 1 THEN salary ELSE 0 END) AS q1_total,
    SUM(CASE WHEN QUARTER(hire_date) = 2 THEN salary ELSE 0 END) AS q2_total,
    SUM(CASE WHEN QUARTER(hire_date) = 3 THEN salary ELSE 0 END) AS q3_total,
    SUM(CASE WHEN QUARTER(hire_date) = 4 THEN salary ELSE 0 END) AS q4_total
FROM employees
WHERE YEAR(hire_date) = 2026
GROUP BY department_id;
```

### Unpivot (UNION ALL)

```sql
-- Колонки → строки
SELECT department_id, 'Q1' AS quarter, q1_total AS amount FROM dept_quarters
UNION ALL
SELECT department_id, 'Q2', q2_total FROM dept_quarters
UNION ALL
SELECT department_id, 'Q3', q3_total FROM dept_quarters
UNION ALL
SELECT department_id, 'Q4', q4_total FROM dept_quarters;
```

## Практические задания

1. Найдите 3 самых высокооплачиваемых сотрудника в каждом отделе
2. Рассчитайте running total для ежемесячных продаж
3. Создайте пивот-таблицу: количество наймов по годам и отделам
4. Найдите непрерывные серии заказов (gaps and islands)
5. Рассчитайте процентиль зарплат для каждого сотрудника

## Резюме

- ROWS vs RANGE: физические строки vs логический диапазон
- DENSE_RANK для топ-N без пропусков
- LAG/LEAD для сравнения с соседними строками
- CASE WHEN для пивотирования строк → колонки
- Gaps and islands через ROW_NUMBER + группировка
- Оконные функции — мощнейший инструмент аналитики
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 12.3: РЕАЛЬНЫЕ SQL ЗАДАЧИ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '12.3 Реальные SQL задачи и интервью',
            'slug' => 'sql-m12-l3',
            'type' => 'text',
            'sort_order' => 21,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Реальные SQL задачи и интервью

## Теоретическая часть

### Задача 1: Найти дубликаты

```sql
-- Найти дублирующиеся email
SELECT email, COUNT(*) AS cnt
FROM users
GROUP BY email
HAVING COUNT(*) > 1;

-- Удалить дубликаты, оставив первый
DELETE FROM users
WHERE id NOT IN (
    SELECT * FROM (
        SELECT MIN(id)
        FROM users
        GROUP BY email
    ) AS tmp
);

-- Найти дублирующиеся строки (по всем колонкам)
SELECT first_name, last_name, email, COUNT(*) AS cnt
FROM employees
GROUP BY first_name, last_name, email
HAVING COUNT(*) > 1;
```

### Задача 2: Пагинация

```sql
-- Простая пагинация: страница N, по 20 записей
SELECT * FROM products
ORDER BY id
LIMIT 20 OFFSET 40;  -- 3-я страница (40 = (3-1) * 20)

-- Курсорная пагинация (для больших данных)
SELECT * FROM products
WHERE id > 1000  -- последний ID предыдущей страницы
ORDER BY id
LIMIT 20;

-- Пагинация с общим количеством
SELECT SQL_CALC_FOUND_ROWS * FROM products LIMIT 20 OFFSET 0;
SELECT FOUND_ROWS() AS total;
```

### Задача 3: Генерация отчётов

```sql
-- Ежедневный отчёт по продажам за последний месяц
WITH daily_stats AS (
    SELECT
        DATE(order_date) AS day,
        COUNT(*) AS orders_count,
        SUM(total) AS revenue,
        COUNT(DISTINCT user_id) AS unique_customers
    FROM orders
    WHERE order_date >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)
    GROUP BY DATE(order_date)
)
SELECT
    day,
    orders_count,
    ROUND(revenue, 2) AS revenue,
    unique_customers,
    ROUND(revenue / NULLIF(orders_count, 0), 2) AS avg_order_value,
    ROUND(revenue / NULLIF(unique_customers, 0), 2) AS revenue_per_customer,
    ROUND(
        (revenue - LAG(revenue) OVER (ORDER BY day)) /
        NULLIF(LAG(revenue) OVER (ORDER BY day), 0) * 100, 2
    ) AS revenue_change_pct
FROM daily_stats
ORDER BY day;
```

### Задача 4: Воронка конверсии

```sql
-- Воронка: просмотр → добавление в корзину → заказ → оплата
WITH funnel AS (
    SELECT
        COUNT(DISTINCT CASE WHEN event = 'page_view' THEN user_id END) AS viewers,
        COUNT(DISTINCT CASE WHEN event = 'add_to_cart' THEN user_id END) AS cart_adders,
        COUNT(DISTINCT CASE WHEN event = 'checkout' THEN user_id END) AS checkouters,
        COUNT(DISTINCT CASE WHEN event = 'payment' THEN user_id END) AS payers
    FROM user_events
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
)
SELECT
    viewers,
    cart_adders,
    ROUND(cart_adders / NULLIF(viewers, 0) * 100, 2) AS view_to_cart_pct,
    checkouters,
    ROUND(checkouters / NULLIF(cart_adders, 0) * 100, 2) AS cart_to_checkout_pct,
    payers,
    ROUND(payers / NULLIF(checkouters, 0) * 100, 2) AS checkout_to_pay_pct,
    ROUND(payers / NULLIF(viewers, 0) * 100, 2) AS overall_conversion_pct
FROM funnel;
```

### Задача 5: Когортный анализ

```sql
-- Когортный анализ: удержание пользователей по месяцам регистрации
WITH user_cohorts AS (
    SELECT
        user_id,
        DATE_FORMAT(MIN(order_date), '%Y-%m') AS cohort_month
    FROM orders
    GROUP BY user_id
),
cohort_activity AS (
    SELECT
        uc.cohort_month,
        TIMESTAMPDIFF(MONTH, STR_TO_DATE(uc.cohort_month, '%Y-%m'), DATE(o.order_date)) AS months_since,
        COUNT(DISTINCT o.user_id) AS active_users
    FROM user_cohorts uc
    INNER JOIN orders o ON uc.user_id = o.user_id
    GROUP BY uc.cohort_month, months_since
),
cohort_sizes AS (
    SELECT cohort_month, COUNT(*) AS cohort_size
    FROM user_cohorts
    GROUP BY cohort_month
)
SELECT
    ca.cohort_month,
    cs.cohort_size,
    ca.months_since,
    ca.active_users,
    ROUND(ca.active_users / cs.cohort_size * 100, 2) AS retention_pct
FROM cohort_activity ca
INNER JOIN cohort_sizes cs ON ca.cohort_month = cs.cohort_month
ORDER BY ca.cohort_month, ca.months_since;
```

### Задача 6: Running difference и аномалии

```sql
-- Найти резкие скачки заказов (аномалии)
WITH daily_orders AS (
    SELECT
        DATE(order_date) AS day,
        COUNT(*) AS orders
    FROM orders
    GROUP BY DATE(order_date)
),
with_stats AS (
    SELECT
        day,
        orders,
        AVG(orders) OVER (ORDER BY day ROWS BETWEEN 6 PRECEDING AND 1 PRECEDING) AS avg_7d,
        STDDEV(orders) OVER (ORDER BY day ROWS BETWEEN 6 PRECEDING AND 1 PRECEDING) AS std_7d
    FROM daily_orders
)
SELECT
    day,
    orders,
    ROUND(avg_7d, 2) AS moving_avg,
    CASE
        WHEN orders > avg_7d + 2 * std_7d THEN 'SPIKE'
        WHEN orders < avg_7d - 2 * std_7d THEN 'DROP'
        ELSE 'NORMAL'
    END AS anomaly
FROM with_stats
WHERE orders > avg_7d + 2 * std_7d OR orders < avg_7d - 2 * std_7d;
```

### Задача 7: Рекурсивная иерархия (оргструктура)

```sql
-- Полная иерархия с путём и глубиной
WITH RECURSIVE org AS (
    SELECT
        id,
        CONCAT(first_name, ' ', last_name) AS name,
        manager_id,
        1 AS depth,
        CAST(CONCAT(first_name, ' ', last_name) AS CHAR(500)) AS path,
        salary AS total_comp
    FROM employees
    WHERE manager_id IS NULL

    UNION ALL

    SELECT
        e.id,
        CONCAT(e.first_name, ' ', e.last_name),
        e.manager_id,
        o.depth + 1,
        CONCAT(o.path, ' → ', e.first_name, ' ', e.last_name),
        o.total_comp + e.salary
    FROM employees e
    INNER JOIN org o ON e.manager_id = o.id
)
SELECT
    CONCAT(REPEAT('  ', depth - 1), name) AS org_chart,
    depth,
    path,
    total_comp
FROM org
ORDER BY path;
```

### Задача 8: Топ-N в каждой группе (разные подходы)

```sql
-- Подход 1: ROW_NUMBER (точный топ-N)
SELECT * FROM (
    SELECT *, ROW_NUMBER() OVER (PARTITION BY department_id ORDER BY salary DESC) AS rn
    FROM employees
) t WHERE rn <= 3;

-- Подход 2: LATERAL JOIN (MySQL 8+, PostgreSQL)
SELECT d.name, e.*
FROM departments d
CROSS JOIN LATERAL (
    SELECT first_name, last_name, salary
    FROM employees
    WHERE department_id = d.id
    ORDER BY salary DESC
    LIMIT 3
) e;

-- Подход 3: Correlated subquery
SELECT e1.*
FROM employees e1
WHERE (
    SELECT COUNT(*)
    FROM employees e2
    WHERE e2.department_id = e1.department_id
    AND e2.salary > e1.salary
) < 3;
```

## Практические задания

1. Найдите и удалите дубликаты в таблице пользователей
2. Реализуйте курсорную пагинацию для списка продуктов
3. Постройте воронку конверсии для e-commerce
4. Сделайте когортный анализ удержания клиентов
5. Найдите аномалии в ежедневных продажах
6. Постройте полную оргструктуру компании с иерархией

## Резюме

- Дубликаты: GROUP BY + HAVING COUNT > 1
- Пагинация: LIMIT/OFFSET или курсорная (WHERE id > last_id)
- Воронка: COUNT(DISTINCT CASE WHEN ...) для каждого этапа
- Когортный анализ: CTE для когорт + TIMESTAMPDIFF для месяцев
- Аномалии: статистические оконные функции (AVG, STDDEV)
- Топ-N: ROW_NUMBER, LATERAL JOIN, correlated subquery
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // ТЕСТ 3: ПРОДВИНУТЫЙ SQL
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '📝 Тест: Продвинутый SQL',
            'slug' => 'quiz-sql-m8-12',
            'type' => 'quiz',
            'sort_order' => 22,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Продвинутый SQL',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое CTE?', 'type' => 'single', 'options' => ['Тип данных', 'Временная именованная таблица', 'Индекс', 'Триггер'], 'correct_answer' => 1, 'explanation' => 'CTE (Common Table Expression) — временная именованная таблица в рамках запроса.', 'xp' => 10],
                    ['question' => 'Какая оконная функция даёт порядковый номер без пропусков?', 'type' => 'single', 'options' => ['ROW_NUMBER', 'RANK', 'DENSE_RANK', 'NTILE'], 'correct_answer' => 2, 'explanation' => 'DENSE_RANK не пропускает позиции при одинаковых значениях.', 'xp' => 10],
                    ['question' => 'Что делает EXPLAIN?', 'type' => 'single', 'options' => ['Выполняет запрос', 'Показывает план выполнения', 'Удаляет данные', 'Создаёт индекс'], 'correct_answer' => 1, 'explanation' => 'EXPLAIN показывает, как SQL оптимизатор планирует выполнить запрос.', 'xp' => 10],
                    ['question' => 'Какой уровень изоляции самый строгий?', 'type' => 'single', 'options' => ['READ UNCOMMITTED', 'READ COMMITTED', 'REPEATABLE READ', 'SERIALISABLE'], 'correct_answer' => 3, 'explanation' => 'SERIALISABLE обеспечивает полную изоляцию, но снижает производительность.', 'xp' => 10],
                    ['question' => 'Что такое нормализация?', 'type' => 'single', 'options' => ['Ускорение запросов', 'Структурирование таблиц для минимизации дублирования', 'Создание индексов', 'Шифрование данных'], 'correct_answer' => 1, 'explanation' => 'Нормализация минимизирует дублирование и обеспечивает целостность данных.', 'xp' => 10],
                    ['question' => 'Какая нормальная форма запрещает транзитивные зависимости?', 'type' => 'single', 'options' => ['1NF', '2NF', '3NF', '4NF'], 'correct_answer' => 2, 'explanation' => '3NF запрещает транзитивные зависимости неключевых колонок.', 'xp' => 10],
                    ['question' => 'Как CREATE VIEW отличается от CREATE TABLE?', 'type' => 'single', 'options' => ['Ничем', 'View — сохранённый запрос, не хранит данные', 'View быстрее', 'View не поддерживает JOIN'], 'correct_answer' => 1, 'explanation' => 'View — это сохранённый запрос, данные вычисляются при каждом обращении.', 'xp' => 10],
                    ['question' => 'Какая команда откатывает транзакцию?', 'type' => 'single', 'options' => ['COMMIT', 'ROLLBACK', 'UNDO', 'REVERT'], 'correct_answer' => 1, 'explanation' => 'ROLLBACK откатывает все изменения текущей транзакции.', 'xp' => 5],
                    ['question' => 'Что делает LAG()?', 'type' => 'single', 'options' => ['Следующая строка', 'Предыдущая строка', 'Среднее значение', 'Ранжирование'], 'correct_answer' => 1, 'explanation' => 'LAG обращается к предыдущей строке в определённом порядке.', 'xp' => 10],
                    ['question' => 'Какой тип связи реализуется через промежуточную таблицу?', 'type' => 'single', 'options' => ['One-to-One', 'One-to-Many', 'Many-to-Many', 'Self-referencing'], 'correct_answer' => 2, 'explanation' => 'Many-to-Many связь требует промежуточной (join) таблицы.', 'xp' => 10],
                    ['question' => 'Чем UNION отличается от UNION ALL?', 'type' => 'single', 'options' => ['Ничем', 'UNION убирает дубликаты, UNION ALL — нет', 'UNION ALL быстрее', 'UNION не работает с разными типами'], 'correct_answer' => 1, 'explanation' => 'UNION убирает дубликаты (медленнее), UNION ALL оставляет все строки (быстрее).', 'xp' => 10],
                    ['question' => 'Что делает INTERSECT?', 'type' => 'single', 'options' => ['Объединяет два набора', 'Возвращает пересечение двух наборов', 'Удаляет дубликаты', 'Сортирует результат'], 'correct_answer' => 1, 'explanation' => 'INTERSECT возвращает строки, которые есть в ОБОИХ запросах.', 'xp' => 10],
                    ['question' => 'Как форматировать дату в MySQL?', 'type' => 'single', 'options' => ['FORMAT()', 'DATE_FORMAT()', 'TO_CHAR()', 'CONVERT()'], 'correct_answer' => 1, 'explanation' => 'DATE_FORMAT(date, format) форматирует дату в MySQL.', 'xp' => 5],
                    ['question' => 'Что делает COALESCE?', 'type' => 'single', 'options' => ['Сортирует', 'Возвращает первое не-NULL значение', 'Группирует', 'Фильтрует'], 'correct_answer' => 1, 'explanation' => 'COALESCE возвращает первое не-NULL значение из списка.', 'xp' => 5],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 12: ПРАКТИЧЕСКИЙ ПРОЕКТ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '12.2 Практика: проектирование базы данных интернет-магазина',
            'slug' => 'sql-m12-l2',
            'type' => 'text',
            'sort_order' => 23,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Практика: проектирование базы данных интернет-магазина

## Теоретическая часть

### Задача спроектировать БД для интернет-магазина

**Сущности:**
- Пользователи (users)
- Категории (categories)
- Товары (products)
- Заказы (orders)
- Позиции заказа (order_items)
- Ревью (reviews)
- Корзина (cart)

### Полная схема

```sql
-- Пользователи
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('customer', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Адреса доставки
CREATE TABLE addresses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    street VARCHAR(200) NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100),
    zip_code VARCHAR(20) NOT NULL,
    country VARCHAR(100) NOT NULL,
    is_default BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Категории (с вложенностью)
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    parent_id INT DEFAULT NULL,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Товары
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL CHECK (price > 0),
    stock_quantity INT DEFAULT 0 CHECK (stock_quantity >= 0),
    image_url VARCHAR(500),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Заказы
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    address_id INT NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    total DECIMAL(10, 2) NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (address_id) REFERENCES addresses(id)
);

-- Позиции заказа
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL CHECK (quantity > 0),
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Ревью
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Корзина
CREATE TABLE cart_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1 CHECK (quantity > 0),
    UNIQUE KEY (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);
```

### Аналитические запросы

```sql
-- Топ-5 продаваемых товаров
SELECT
    p.name,
    p.price,
    SUM(oi.quantity) AS total_sold,
    SUM(oi.quantity * oi.price) AS total_revenue
FROM order_items oi
INNER JOIN products p ON oi.product_id = p.id
INNER JOIN orders o ON oi.order_id = o.id
WHERE o.status != 'cancelled'
GROUP BY p.id, p.name, p.price
ORDER BY total_sold DESC
LIMIT 5;

-- Выручка по месяцам
SELECT
    DATE_FORMAT(o.created_at, '%Y-%m') AS month,
    COUNT(DISTINCT o.id) AS orders_count,
    ROUND(SUM(o.total), 2) AS revenue
FROM orders o
WHERE o.status != 'cancelled'
GROUP BY month
ORDER BY month;

-- Средний рейтинг товаров
SELECT
    p.name,
    ROUND(AVG(r.rating), 2) AS avg_rating,
    COUNT(r.id) AS review_count
FROM products p
LEFT JOIN reviews r ON p.id = r.product_id
GROUP BY p.id, p.name
HAVING COUNT(r.id) > 0
ORDER BY avg_rating DESC;

-- Клиенты с наибольшими покупками
SELECT
    u.first_name,
    u.last_name,
    u.email,
    COUNT(DISTINCT o.id) AS orders_count,
    ROUND(SUM(o.total), 2) AS total_spent
FROM users u
INNER JOIN orders o ON u.id = o.user_id
WHERE o.status != 'cancelled'
GROUP BY u.id, u.first_name, u.last_name, u.email
ORDER BY total_spent DESC
LIMIT 10;

-- Товары, которых нет в наличии
SELECT name, stock_quantity
FROM products
WHERE stock_quantity = 0 AND is_active = TRUE;

-- Динамика продаж по категориям
SELECT
    c.name AS category,
    DATE_FORMAT(o.created_at, '%Y-%m') AS month,
    SUM(oi.quantity) AS units_sold
FROM categories c
INNER JOIN products p ON c.id = p.category_id
INNER JOIN order_items oi ON p.id = oi.product_id
INNER JOIN orders o ON oi.order_id = o.id
WHERE o.status != 'cancelled'
GROUP BY c.id, c.name, month
ORDER BY c.name, month;
```

## Практические задания

1. Создайте все таблицы по схеме выше
2. Вставьте тестовые данные (минимум 50 товаров, 20 заказов)
3. Напишите запрос для топ-10 товаров
4. Создайте view для ежедневного отчёта по продажам
5. Оптимизируйте медленные запросы с помощью EXPLAIN и индексов

## Резюме

- Проектирование БД начинается с определения сущностей и связей
- Нормализация минимизирует дублирование данных
- Внешние ключи обеспечивают ссылочную целостность
- Индексы ускоряют частые запросы
- Аналитические запросы используют JOIN, GROUP BY, оконные функции
- View упрощают сложные отчёты
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // ФИНАЛЬНЫЙ ТЕСТ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '📝 Финальный тест: SQL',
            'slug' => 'quiz-sql-final',
            'type' => 'quiz',
            'sort_order' => 24,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Финальный тест: SQL',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какая команда создаёт таблицу?', 'type' => 'single', 'options' => ['MAKE TABLE', 'CREATE TABLE', 'NEW TABLE', 'BUILD TABLE'], 'correct_answer' => 1, 'explanation' => 'CREATE TABLE — стандартная команда SQL для создания таблицы.', 'xp' => 5],
                    ['question' => 'Что такое PRIMARY KEY?', 'type' => 'single', 'options' => ['Индекс', 'Уникальный идентификатор строки', 'Внешний ключ', 'Ограничение NOT NULL'], 'correct_answer' => 1, 'explanation' => 'PRIMARY KEY уникально идентифицирует каждую строку в таблице.', 'xp' => 5],
                    ['question' => 'Какой JOIN возвращает все строки из обеих таблиц?', 'type' => 'single', 'options' => ['INNER JOIN', 'LEFT JOIN', 'RIGHT JOIN', 'FULL OUTER JOIN'], 'correct_answer' => 3, 'explanation' => 'FULL OUTER JOIN возвращает все строки из обеих таблиц.', 'xp' => 10],
                    ['question' => 'Чем HAVING отличается от WHERE?', 'type' => 'single', 'options' => ['Ничем', 'HAVING фильтрует после GROUP BY', 'WHERE быстрее', 'HAVING для дат'], 'correct_answer' => 1, 'explanation' => 'HAVING фильтрует группы после группировки.', 'xp' => 10],
                    ['question' => 'Что такое CTE?', 'type' => 'single', 'options' => ['Тип индекса', 'Временная именованная таблица', 'Функция', 'Триггер'], 'correct_answer' => 1, 'explanation' => 'CTE (Common Table Expression) — временная именованная таблица.', 'xp' => 10],
                    ['question' => 'Какая оконная функция даёт running total?', 'type' => 'single', 'options' => ['ROW_NUMBER', 'SUM() OVER', 'LAG()', 'RANK()'], 'correct_answer' => 1, 'explanation' => 'SUM() OVER с ROWS BETWEEN создаёт накопительный итог.', 'xp' => 10],
                    ['question' => 'Какой уровень изоляции защищает от phantom reads?', 'type' => 'single', 'options' => ['READ UNCOMMITTED', 'READ COMMITTED', 'REPEATABLE READ', 'SERIALISABLE'], 'correct_answer' => 3, 'explanation' => 'SERIALISABLE защищает от всех типов аномалий, включая phantom reads.', 'xp' => 10],
                    ['question' => 'Что делает ROLLBACK?', 'type' => 'single', 'options' => ['Фиксирует транзакцию', 'Откатывает транзакцию', 'Начинает транзакцию', 'Удаляет транзакцию'], 'correct_answer' => 1, 'explanation' => 'ROLLBACK откатывает все изменения текущей транзакции.', 'xp' => 5],
                    ['question' => 'Какая нормальная форма запрещает транзитивные зависимости?', 'type' => 'single', 'options' => ['1NF', '2NF', '3NF', 'BCNF'], 'correct_answer' => 2, 'explanation' => '3NF запрещает транзитивные зависимости неключевых колонок.', 'xp' => 10],
                    ['question' => 'Как Many-to-Many связь реализуется в SQL?', 'type' => 'single', 'options' => ['Внешним ключом', 'Промежуточной таблицей', 'UNIQUE constraint', 'CHECK constraint'], 'correct_answer' => 1, 'explanation' => 'Many-to-Many требует промежуточной (join) таблицы с двумя внешними ключами.', 'xp' => 10],
                    ['question' => 'Чем UNION отличается от UNION ALL?', 'type' => 'single', 'options' => ['Ничем', 'UNION убирает дубликаты, UNION ALL — нет', 'UNION ALL быстрее', 'UNION не работает с разными типами'], 'correct_answer' => 1, 'explanation' => 'UNION убирает дубликаты (медленнее), UNION ALL оставляет все строки (быстрее).', 'xp' => 10],
                    ['question' => 'Как найти дубликаты в таблице?', 'type' => 'single', 'options' => ['SELECT * WHERE id = id', 'GROUP BY ... HAVING COUNT(*) > 1', 'DISTINCT', 'UNIQUE'], 'correct_answer' => 1, 'explanation' => 'GROUP BY + HAVING COUNT(*) > 1 находит группы с дубликатами.', 'xp' => 10],
                    ['question' => 'Что делает COALESCE(a, b, c)?', 'type' => 'single', 'options' => ['Суммирует', 'Возвращает первое не-NULL значение', 'Группирует', 'Фильтрует NULL'], 'correct_answer' => 1, 'explanation' => 'COALESCE возвращает первое значение, которое не NULL.', 'xp' => 5],
                    ['question' => 'Как реализовать пагинацию в SQL?', 'type' => 'single', 'options' => ['ORDER BY', 'LIMIT ... OFFSET', 'GROUP BY', 'HAVING'], 'correct_answer' => 1, 'explanation' => 'LIMIT количество OFFSET пропустить.', 'xp' => 5],
                    ['question' => 'Какая оконная функция возвращает предыдущую строку?', 'type' => 'single', 'options' => ['LEAD()', 'LAG()', 'FIRST_VALUE()', 'NTH_VALUE()'], 'correct_answer' => 1, 'explanation' => 'LAG() обращается к предыдущей строке, LEAD() — к следующей.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ];

        // ═══════════════════════════════════════════════════════
        // СОЗДАНИЕ УРОКОВ
        // ═══════════════════════════════════════════════════════

        foreach ($lessons as $lessonData) {
            Lesson::updateOrCreate(
                ['slug' => $lessonData['slug']],
                array_merge($lessonData, ['course_id' => $course->id])
            );
        }

        $course->update([
            'lessons_count' => Lesson::where('course_id', $course->id)->count(),
            'duration' => 2400,
        ]);
    }
}
