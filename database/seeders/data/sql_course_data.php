<?php

/**
 * SQL Course Data — Course metadata and lesson structure.
 *
 * Content is inline in SqlCourseSeeder.php due to the massive volume of
 * SQL code examples, diagrams, and practice exercises that require
 * heredoc (<<<'CONTENT') syntax to avoid string interpolation issues.
 *
 * This file serves as the canonical reference for the course structure,
 * allowing the thin seeder to import and seed the data.
 */

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 7,
        'title' => 'SQL: Полный курс от основ до продвинутых запросов',
        'slug' => 'sql-polnyj-kurs',
        'description' => 'Изучение SQL с нуля: DDL/DML, SELECT, JOIN, подзапросы, агрегаты, индексы, транзакции, оконные функции, нормализация и проектирование БД. 12 модулей, 24 урока.',
        'full_description' => 'Полный курс по SQL — от создания таблиц до продвинутых оконных функций и реальных интервью-задач. Курс охватывает все аспекты работы с реляционными базами данных: структуру данных, запросы, оптимизацию, транзакции и проектирование. Подходит для MySQL, PostgreSQL и других СУБД.',
        'level' => 'beginner',
        'language' => 'ru',
        'price' => '0.00',
        'subscription_required' => true,
        'featured' => true,
        'featured_image' => '/curses/sql.jpeg',
        'status' => 'published',
        'duration' => 3600,
        'requirements' => ['Базовые знания компьютера', 'Желание изучать базы данных'],
        'what_you_will_learn' => [
            'Основы SQL: создание таблиц, типы данных, ограничения',
            'DML: INSERT, UPDATE, DELETE',
            'SELECT: фильтрация, сортировка, группировка',
            'JOIN: все типы соединений таблиц',
            'Агрегатные функции: COUNT, SUM, AVG, MIN, MAX',
            'Подзапросы и CTE (Common Table Expressions)',
            'Операции над множествами: UNION, INTERSECT, EXCEPT',
            'Строковые и датные функции SQL',
            'Индексы и оптимизация запросов',
            'Транзакции и управление параллельным доступом',
            'Оконные функции и продвинутые аналитические запросы',
            'Views, хранимые процедуры и триггеры',
            'Нормализация и проектирование баз данных',
            'Реальные SQL задачи и интервью-задачи',
        ],
        'target_audience' => [
            'Новички в базах данных',
            'Backend-разработчики',
            'Data Analysts',
            'Все, кто хочет изучить SQL',
        ],
        'technologies' => ['mysql', 'postgresql'],
    ],

    'lessons' => [
        // ── МОДУЛЬ 1: ВВЕДЕНИЕ В SQL И БАЗЫ ДАННЫХ ──
        [
            'title' => '1.1 Что такое базы данных и SQL',
            'slug' => 'sql-m1-l1',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content_file' => __DIR__ . '/../SqlCourseSeeder.php',  // content inline
        ],

        // ── МОДУЛЬ 2: DDL — СОЗДАНИЕ СТРУКТУРЫ ──
        [
            'title' => '2.1 CREATE, ALTER, DROP: управление таблицами',
            'slug' => 'sql-m2-l1',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content_file' => __DIR__ . '/../SqlCourseSeeder.php',
        ],

        // ── МОДУЛЬ 3: DML — ВСТАВКА, ОБНОВЛЕНИЕ, УДАЛЕНИЕ ──
        [
            'title' => '3.1 INSERT, UPDATE, DELETE: манипуляция данными',
            'slug' => 'sql-m3-l1',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => false,
            'content_file' => __DIR__ . '/../SqlCourseSeeder.php',
        ],

        // ── ТЕСТ 1 ──
        [
            'title' => '📝 Тест: Основы SQL и DDL/DML',
            'slug' => 'quiz-sql-m1-3',
            'type' => 'quiz',
            'sort_order' => 3,
            'is_free' => true,
        ],

        // ── МОДУЛЬ 4: SELECT — ОСНОВЫ ЗАПРОСОВ ──
        [
            'title' => '4.1 SELECT: фильтрация, сортировка, условия',
            'slug' => 'sql-m4-l1',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
        ],
        [
            'title' => '4.2 SELECT: выражения, функции, группировка',
            'slug' => 'sql-m4-l2',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
        ],

        // ── МОДУЛЬ 5: JOIN — СОЕДИНЕНИЕ ТАБЛИЦ ──
        [
            'title' => '5.1 JOIN: все типы соединений таблиц',
            'slug' => 'sql-m5-l1',
            'type' => 'text',
            'sort_order' => 6,
            'is_free' => false,
        ],
        [
            'title' => '5.2 UNION, INTERSECT, EXCEPT: операции над множествами',
            'slug' => 'sql-m5-l2',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => false,
        ],

        // ── ТЕСТ 2 ──
        [
            'title' => '📝 Тест: SELECT и JOIN',
            'slug' => 'quiz-sql-m4-5',
            'type' => 'quiz',
            'sort_order' => 8,
            'is_free' => false,
        ],

        // ── МОДУЛЬ 6: АГРЕГАТНЫЕ ФУНКЦИИ ──
        [
            'title' => '6.1 Агрегатные функции и GROUP BY',
            'slug' => 'sql-m6-l1',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
        ],
        [
            'title' => '6.2 Строковые и датные функции SQL',
            'slug' => 'sql-m6-l2',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
        ],

        // ── МОДУЛЬ 7: ПОДЗАПРОСЫ ──
        [
            'title' => '7.1 Подзапросы: scalar, IN, EXISTS',
            'slug' => 'sql-m7-l1',
            'type' => 'text',
            'sort_order' => 11,
            'is_free' => false,
        ],

        // ── МОДУЛЬ 8: ИНДЕКСЫ И ОПТИМИЗАЦИЯ ──
        [
            'title' => '8.1 Индексы и оптимизация запросов',
            'slug' => 'sql-m8-l1',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
        ],

        // ── МОДУЛЬ 9: ТРАНЗАКЦИИ ──
        [
            'title' => '9.1 Транзакции и управление параллельным доступом',
            'slug' => 'sql-m9-l1',
            'type' => 'text',
            'sort_order' => 13,
            'is_free' => false,
        ],

        // ── МОДУЛЬ 10: CTE И ОКОННЫЕ ФУНКЦИИ ──
        [
            'title' => '10.1 CTE и оконные функции',
            'slug' => 'sql-m10-l1',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
        ],
        [
            'title' => '10.2 Продвинутые оконные функции и аналитика',
            'slug' => 'sql-m10-l2',
            'type' => 'text',
            'sort_order' => 15,
            'is_free' => false,
        ],

        // ── МОДУЛЬ 11: ПРЕДСТАВЛЕНИЯ И ХРАНИМЫЕ ПРОЦЕДУРЫ ──
        [
            'title' => '11.1 Views, хранимые процедуры и триггеры',
            'slug' => 'sql-m11-l1',
            'type' => 'text',
            'sort_order' => 16,
            'is_free' => false,
        ],

        // ── МОДУЛЬ 12: НОРМАЛИЗАЦИЯ И ПРОЕКТИРОВАНИЕ ──
        [
            'title' => '12.1 Нормализация и проектирование БД',
            'slug' => 'sql-m12-l1',
            'type' => 'text',
            'sort_order' => 17,
            'is_free' => false,
        ],
        [
            'title' => '12.2 Практика: проектирование базы данных интернет-магазина',
            'slug' => 'sql-m12-l2',
            'type' => 'text',
            'sort_order' => 18,
            'is_free' => false,
        ],
        [
            'title' => '12.3 Реальные SQL задачи и интервью',
            'slug' => 'sql-m12-l3',
            'type' => 'text',
            'sort_order' => 19,
            'is_free' => false,
        ],

        // ── ТЕСТ 3: ПРОДВИНУТЫЙ SQL ──
        [
            'title' => '📝 Тест: Продвинутый SQL',
            'slug' => 'quiz-sql-m8-12',
            'type' => 'quiz',
            'sort_order' => 20,
            'is_free' => false,
        ],

        // ── ФИНАЛЬНЫЙ ТЕСТ ──
        [
            'title' => '📝 Финальный тест: SQL',
            'slug' => 'quiz-sql-final',
            'type' => 'quiz',
            'sort_order' => 21,
            'is_free' => false,
        ],
    ],
];
