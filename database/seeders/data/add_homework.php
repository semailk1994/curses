<?php

/**
 * Скрипт для добавления домашних заданий в курсы.
 * Запуск: php database/seeders/data/add_homework.php
 */

$homework = require __DIR__ . '/homework_data.php';

$files = [
    'java_course_data.php'   => 'java',
    'kotlin_course_data.php' => 'kotlin',
    'linux_course_data.php'  => 'linux',
    'nodejs_course_data.php' => 'nodejs',
    'csharp_course_data.php' => 'csharp',
    'mobile_dev_course_data.php' => 'mobile',
    'rust_course_data.php'   => 'rust',
    'yii3_course_data.php'   => 'yii3',
];

$totalLessons = 0;

foreach ($files as $filename => $prefix) {
    $filepath = __DIR__ . '/' . $filename;
    if (!file_exists($filepath)) {
        echo "❌ Файл не найден: $filename\n";
        continue;
    }

    $content = file_get_contents($filepath);
    $courseHomework = $homework[$prefix] ?? [];

    if (empty($courseHomework)) {
        echo "⚠️ Нет данных ДЗ для: $prefix\n";
        continue;
    }

    $lessonsAdded = 0;

    foreach ($courseHomework as $slug => $homeworkText) {
        $needle = "'slug' => '$slug'";
        $slugPos = strpos($content, $needle);
        if ($slugPos === false) {
            echo "  ⚠️ Slug не найден: $slug\n";
            continue;
        }

        $afterSlug = substr($content, $slugPos);
        if (strpos($afterSlug, '🏠 Домашнее задание') !== false) {
            continue;
        }

        $heredocStart = strpos($afterSlug, "<<<");
        if ($heredocStart === false) {
            echo "  ⚠️ Heredoc не найден для: $slug\n";
            continue;
        }
        
        $hdStart = $slugPos + $heredocStart;
        $heredocLine = substr($content, $hdStart, 100);
        preg_match("/<<<(?:'?)([A-Z_]+)(?:'?)\s*\n/", $heredocLine, $m);
        if (empty($m)) {
            echo "  ⚠️ Не удалось определить маркер для: $slug\n";
            continue;
        }
        $markerName = $m[1];
        
        $searchFrom = $hdStart + strlen($m[0]);
        $endPattern = "/\n" . preg_quote($markerName, '/') . ",\s*\n/";
        if (!preg_match($endPattern, $content, $endMatch, PREG_OFFSET_CAPTURE, $searchFrom)) {
            echo "  ⚠️ Закрывающий маркер $markerName не найден для: $slug\n";
            continue;
        }
        
        $endPos = $endMatch[0][1];
        
        $beforeInsert = substr($content, 0, $endPos);
        $afterInsert = substr($content, $endPos);
        
        $content = $beforeInsert . "\n" . $homeworkText . "\n" . $afterInsert;
        $lessonsAdded++;
    }

    if ($lessonsAdded > 0) {
        file_put_contents($filepath, $content);
        echo "✅ $filename: добавлено $lessonsAdded ДЗ\n";
        $totalLessons += $lessonsAdded;
    } else {
        echo "ℹ️ $filename: изменений не требуется\n";
    }
}

echo "\n📊 Итого: $totalLessons уроков с добавленными ДЗ\n";
