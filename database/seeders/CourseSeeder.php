<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Technology;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $instructorId = 2;
        $instructor2Id = 3;

        $course1 = Course::create([
            'instructor_id' => $instructorId,
            'category_id' => 3,
            'title' => 'PHP Sıfırdan Professional Səviyyəyə',
            'slug' => 'php-sifirdan-professional-seviyyeye',
            'description' => 'PHP dilini sıfırdan öyrənin və professional veb tətbiqlər yaradın',
            'full_description' => 'Bu kurs size PHP dilini tam öyrədəcək.',
            'level' => 'beginner',
            'language' => 'az',
            'price' => 0,
            'subscription_required' => false,
            'duration' => 3600,
            'lessons_count' => 3,
            'featured' => true,
            'status' => 'published',
            'published_at' => now(),
            'requirements' => json_encode(['Kompüter', 'İnternet bağlantısı']),
            'what_you_will_learn' => json_encode(['PHP dilini sıfırdan öyrənəcəksiniz', 'MySQL ilə işləməyi bacaracaqsınız']),
            'target_audience' => json_encode(['Yeni başlayanlar', 'Backend öyrənmək istəyənlər']),
        ]);
        $course1->technologies()->attach(Technology::whereIn('slug', ['php', 'mysql'])->pluck('id'));

        Lesson::create([
            'course_id' => $course1->id,
            'title' => 'PHP-yə Giriş və Quraşdırma',
            'slug' => 'php-ye-giris-ve-qurasdirma',
            'content' => '## PHP-yə Xoş Gəldiniz!' . "\n\n" . 'PHP server tərəfli bir proqramlaşdırma dilidir.',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'type' => 'video',
            'sort_order' => 0,
            'is_free' => true,
        ]);

        Lesson::create([
            'course_id' => $course1->id,
            'title' => 'Dəyişənlər və Məlumat Tipləri',
            'slug' => 'deyisenler-ve-melumat-tipleri',
            'content' => '## Dəyişənlər (Variables)

PHP-də dəyişənlər $ işarəsi ilə başlayır.

```php
$name = "Ali";
$age = 25;
$price = 19.99;
```

### Məlumat Tipləri
- **string** - Mətn
- **integer** - Tam ədəd
- **float** - Kəsirli ədəd
- **boolean** - Doğru/Yalan',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
        ]);

        Lesson::create([
            'course_id' => $course1->id,
            'title' => 'Şərt Operatorları və Dövrlər',
            'slug' => 'sert-operatorlari-ve-dovrler',
            'content' => '## Şərt Operatorları

```php
if ($age >= 18) {
    echo "Yetkinsiniz";
} else {
    echo "Yetkin deyilsiniz";
}
```

## Dövrlər

```php
for ($i = 0; $i < 10; $i++) {
    echo $i;
}
```',
            'type' => 'coding',
            'sort_order' => 2,
            'is_free' => true,
        ]);

        $course2 = Course::create([
            'instructor_id' => $instructor2Id,
            'category_id' => 3,
            'title' => 'Laravel ilə Veb Tətbiqlər',
            'slug' => 'laravel-ile-veb-tetbiqler',
            'description' => 'Laravel framework-ü ilə müasir veb tətbiqlər yaradın',
            'level' => 'intermediate',
            'language' => 'az',
            'price' => 0,
            'subscription_required' => true,
            'duration' => 5400,
            'lessons_count' => 1,
            'featured' => true,
            'status' => 'published',
            'published_at' => now(),
            'what_you_will_learn' => json_encode(['Laravel MVC structure', 'Routing ve Controllers', 'Eloquent ORM']),
        ]);
        $course2->technologies()->attach(Technology::whereIn('slug', ['php', 'laravel', 'mysql'])->pluck('id'));

        Lesson::create([
            'course_id' => $course2->id,
            'title' => 'Laravel Quraşdırma və MVC',
            'slug' => 'laravel-qurasdirma-ve-mvc',
            'content' => '## Laravel MVC

Laravel Model-View-Controller arxitekturasından istifadə edir.

### Quraşdırma
```
composer create-project laravel/laravel example-app
cd example-app
php artisan serve
```

### MVC Nədir?
- **Model** - Məlumat bazası ilə iş
- **View** - İstifadəçi interfeysi
- **Controller** - Məntiq və idarəetmə',
            'type' => 'video',
            'sort_order' => 0,
            'is_free' => false,
        ]);

        $course3 = Course::create([
            'instructor_id' => $instructorId,
            'category_id' => 4,
            'title' => 'JavaScript ilə Frontend Development',
            'slug' => 'javascript-ile-frontend-development',
            'description' => 'JavaScript dilini öyrənin və dinamik veb səhifələr yaradın',
            'level' => 'beginner',
            'language' => 'az',
            'price' => 29.99,
            'subscription_required' => false,
            'duration' => 4800,
            'lessons_count' => 1,
            'featured' => false,
            'status' => 'published',
            'published_at' => now(),
        ]);
        $course3->technologies()->attach(Technology::whereIn('slug', ['javascript', 'html-css'])->pluck('id'));

        Lesson::create([
            'course_id' => $course3->id,
            'title' => 'JavaScript Giriş',
            'slug' => 'javascript-giris',
            'content' => '## JavaScript-ə Giriş

JavaScript veb səhifələrə dinamizm əlavə edir.',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
        ]);

        $course4 = Course::create([
            'instructor_id' => $instructorId,
            'category_id' => 4,
            'title' => 'React ilə Müasir Frontend',
            'slug' => 'react-ile-muasir-frontend',
            'description' => 'React library-i ilə interaktiv istifadəçi interfeysləri yaradın',
            'level' => 'intermediate',
            'language' => 'az',
            'price' => 49.99,
            'duration' => 7200,
            'lessons_count' => 1,
            'featured' => true,
            'status' => 'published',
            'published_at' => now(),
        ]);
        $course4->technologies()->attach(Technology::whereIn('slug', ['javascript', 'react', 'typescript', 'tailwind'])->pluck('id'));

        Lesson::create([
            'course_id' => $course4->id,
            'title' => 'React Komponentləri',
            'slug' => 'react-komponentleri',
            'content' => '## React Komponentləri

React hər şey komponentlərə əsaslanır.',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
        ]);

        $course5 = Course::create([
            'instructor_id' => $instructor2Id,
            'category_id' => 5,
            'title' => 'Python Proqramlaşdırma',
            'slug' => 'python-proqramlasdirma',
            'description' => 'Python dilini öyrənin və data science-ə başlayın',
            'level' => 'beginner',
            'language' => 'ru',
            'price' => 0,
            'duration' => 3000,
            'lessons_count' => 1,
            'featured' => false,
            'status' => 'published',
            'published_at' => now(),
        ]);
        $course5->technologies()->attach(Technology::whereIn('slug', ['python'])->pluck('id'));

        Lesson::create([
            'course_id' => $course5->id,
            'title' => 'Python Введение',
            'slug' => 'python-vvedenie',
            'content' => '## Добро пожаловать в Python!' . "\n\n" . 'Python - это простой и мощный язык программирования.',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
        ]);
    }
}
