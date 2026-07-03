<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        BlogPost::create([
            'author_id' => 1,
            'title' => 'Proqramlaşdırmaya yeni başlayanlar üçün 5 məsləhət',
            'slug' => 'proqramlasdirmaya-yeni-baslayanlar-ucun-5-meslehet',
            'content' => "## Proqramlaşdırmaya Yeni Başlayanlar Üçün Məsləhətlər\n\n1. **Kiçik başlayın** - Sadə layihələrlə başlayın\n2. **Gündəlik yazın** - Hər gün kod yazın\n3. **Səhv etməkdən qorxmayın** - Səhvlər öyrənməyin bir hissəsidir\n4. **İcma ilə əlaqə saxlayın** - Forumlarda iştirak edin\n5. **Real layihələr yaradın** - Öz layihələrinizi hazırlayın\n\nProqramlaşdırma öyrənmək səbir və ardıcıllıq tələb edir. Hər gün bir addım irəliləyin!",
            'excerpt' => 'Proqramlaşdırmaya yeni başlayanlar üçün faydalı məsləhətlər',
            'status' => 'published',
            'published_at' => now(),
            'tags' => json_encode(['programming', 'beginner', 'tips']),
        ]);

        BlogPost::create([
            'author_id' => 2,
            'title' => 'Laravel vs React: Hansını seçməli?',
            'slug' => 'laravel-vs-react-hansini-secmeli',
            'content' => "## Laravel vs React\n\n**Laravel** backend framework-ü, **React** isə frontend library-idir. \n\n### Nə vaxt Laravel?\n- Full-stack tətbiqlər\n- API development\n- Admin panellər\n\n### Nə vaxt React?\n- SPA (Single Page Applications)\n- İnteraktiv UI\n- Mobile apps (React Native)\n\n**Ən yaxşı yanaşma:** İkisini birlikdə istifadə edin!",
            'excerpt' => 'Laravel və React müqayisəsi',
            'status' => 'published',
            'published_at' => now(),
            'tags' => json_encode(['laravel', 'react', 'comparison']),
        ]);

        BlogPost::create([
            'author_id' => 1,
            'title' => 'Как стать Full-Stack разработчиком в 2026',
            'slug' => 'kak-stat-full-stack-razrabotchikom-v-2026',
            'content' => "## Путь к Full-Stack разработке\n\nFull-Stack разработчик владеет как фронтендом, так и бэкендом.\n\n### Необходимые навыки:\n1. HTML/CSS/JavaScript\n2. React или Vue.js\n3. Node.js или Laravel\n4. Базы данных (SQL/NoSQL)\n5. Git и DevOps\n\n### План обучения:\n- Месяц 1-2: Основы веба\n- Месяц 3-4: Frontend\n- Месяц 5-6: Backend\n- Месяц 7-8: Проекты",
            'excerpt' => 'Полный гайд по становлению Full-Stack разработчиком',
            'status' => 'published',
            'published_at' => now(),
            'tags' => json_encode(['fullstack', 'career', 'guide']),
        ]);
    }
}
