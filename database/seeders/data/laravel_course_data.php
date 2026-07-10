<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 3,
        'title' => 'Laravel PRO: Фриланс-платформа с нуля до деплоя',
        'slug' => 'laravel-pro-freelance-platform',
        'description' => 'Этalonный курс по Laravel. Создаём полноценную платформу для фриланса (аналог Upwork): авторизация, проекты, платежи, чат, WebSocket, API, Docker, CI/CD. 50+ уроков.',
        'full_description' => <<<'COURSE_DATA'
## О курсе

Этот курс — не просто изучение синтаксиса Laravel. Вы создадите **реальный коммерческий проект** — платформу для фриланса, аналог Upwork/Freelancer.

### Что вы создадите

- Два типа пользователей: заказчики и исполнители
- Систему проектов с фильтрацией и поиском (Meilisearch)
- Предложения (proposals) от фрилансеров
- Чат в реальном времени (WebSockets + Laravel Reverb)
- Платежную систему (Stripe Connect)
- Рейтинг и отзывы
- Админ-панель с дашбордом и статистикой
- REST API для мобильного приложения
- CI/CD пайплайн (GitHub Actions)
- Docker-окружение (Laravel Sail)

### Технологический стек

| Технология | Зачем |
|------------|-------|
| Laravel 11 | Основной фреймворк |
| Laravel Sail | Docker-окружение |
| Laravel Reverb | WebSocket-сервер |
| Redis | Кэширование, очереди, сессии |
| Meilisearch | Полнотекстовый поиск |
| Stripe Connect | Платежи между заказчиками и исполнителями |
| Laravel Horizon | Мониторинг очередей |
| Laravel Telescope | Отладка |
| Laravel Octane | Высокая производительность |
| PHPUnit + Pest | Тестирование |
| GitHub Actions | CI/CD |
| Sentry | Мониторинг ошибок |

### Для кого этот курс

- PHP-разработчики, которые хотят перейти на Laravel
- Junior-разработчики, готовые вырасти до Middle
- Фрилансеры, которые хотят создавать сложные проекты
- Те, кто готовит портфолио для трудоустройства

### Результат после курса

Вы сможете самостоятельно разработать, протестировать и задеплоить сложное веб-приложение, объяснить каждое архитектурное решение и успешно пройти техническое собеседование на позицию Middle Laravel-разработчика.
COURSE_DATA,
        'level' => 'intermediate',
        'language' => 'ru',
        'price' => 99.99,
        'subscription_required' => false,
        'duration' => 18000,
        'lessons_count' => 50,
        'rating' => 4.9,
        'students_count' => 2847,
        'reviews_count' => 342,
        'featured' => true,
        'featured_image' => '/curses/laravel.webp',
        'status' => 'published',
        'published_at' => 'now',
        'requirements' => json_encode([
            'Знание PHP (переменные, функции, ООП)',
            'Базовое понимание MySQL',
            'Установленный Docker',
            'Текстовый редактор (VS Code / PhpStorm)',
        ], JSON_UNESCAPED_UNICODE),
        'what_you_will_learn' => json_encode([
            'Архитектура Laravel: Service Container, Providers, Facades',
            'Eloquent ORM: отношения, scopes, оптимизация запросов',
            'Аутентификация: Breeze, Jetstream, Multi-auth, Policies',
            'REST API: ресурсы,.versioning, документация',
            'WebSocket: Reverb, Broadcasting, каналы, события',
            'Платежи: Stripe Connect, комиссии, возвраты',
            'Поиск: Meilisearch, индексы, фильтры',
            'Очереди: Jobs, Horizon, retry, failed jobs',
            'Кэширование: Redis, теги, invalidation',
            'TDD: Unit, Feature, тесты API',
            'Docker: Laravel Sail, docker-compose',
            'CI/CD: GitHub Actions, автоматический деплой',
            'Мониторинг: Sentry, Telescope, логирование',
        ], JSON_UNESCAPED_UNICODE),
        'target_audience' => json_encode([
            'PHP-разработчики, которые хотят перейти на Laravel',
            'Junior-разработчики, готовые вырасти до Middle',
            'Фрилансеры для создания коммерческих проектов',
            'Те, кто готовит портфолио для трудоустройства',
        ], JSON_UNESCAPED_UNICODE),
        'technologies' => ['php', 'laravel', 'mysql', 'docker'],
    ],

    'lessons' => [
        // ===================== MODULE 1: ОСНОВЫ LARAVEL =====================
        [
            'title' => '1.1 Архитектура Laravel и экосистема',
            'slug' => 'laravel-1-1-architektura',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Архитектура Laravel

### Что такое Laravel

Laravel — PHP-фреймворк, созданный Taylor Otwell в 2011 году. Он построен на принципе MVC (Model-View-Controller) и предоставляет готовые решения для аутентификации, авторизации, работы с БД, очередями и многого другого.

### Почему Laravel

| Критерий | Laravel | Symfony | CodeIgniter |
|----------|---------|---------|-------------|
| Скорость разработки | Очень высокая | Средняя | Высокая |
| Экосистема | Огромная | Огромная | Маленькая |
| Оплата труда | $2000-5000 | $2500-6000 | $1500-3000 |
| Офёрты на работу | Много | Много | Мало |
| Learning curve | Средняя | Высокая | Низкая |

### Структура проекта

```
freelance-platform/
├── app/
│   ├── Http/
│   │   ├── Controllers/    # Логика обработки запросов
│   │   ├── Middleware/      # Фильтры запросов
│   │   └── Requests/       # Валидация входящих данных
│   ├── Models/             # Eloquent модели
│   ├── Services/           # Бизнес-логика
│   ├── Events/             # События
│   ├── Listeners/          # Обработчики событий
│   └── Jobs/               # Задачи очереди
├── config/                 # Конфигурация
├── database/
│   ├── migrations/         # Схема БД
│   ├── seeders/            # Тестовые данные
│   └── factories/          # Генераторы моделей
├── routes/
│   ├── web.php             # Веб-маршруты
│   ├── api.php             # API-маршруты
│   └── channels.php        # WebSocket-каналы
├── resources/
│   ├── views/              # Blade-шаблоны
│   └── js/                 # JavaScript
└── tests/                  # Тесты
```

### Request Lifecycle

```
1. Запрос → public/index.php
2. Kernel обрабатывает (middleware)
3. Router ищет маршрут
4. Controller выполняет логику
5. Model обращается к БД
6. View рендерит HTML/JSON
7. Ответ → браузеру
```

### Первый шаг: создаём проект

```bash
# Клонируем и запускаем через Docker
composer create-project laravel/laravel freelance-platform
cd freelance-platform
./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan serve
```

Откройте http://localhost:8000 — Laravel запущен!
COURSE_DATA,
        ],
        [
            'title' => '1.2 Docker и Laravel Sail',
            'slug' => 'laravel-1-2-docker-sail',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Docker и Laravel Sail

### Зачем Docker

Docker решает проблему "у меня работает" — каждая зависимость изолирована в контейнере. Вы и ваша команда работаете в одинаковом окружении.

### Установка Docker

- **macOS**: Docker Desktop
- **Windows**: Docker Desktop (WSL2 backend)
- **Linux**: `sudo apt install docker.io docker-compose`

### Laravel Sail

Sail — обёртка над docker-compose, специально для Laravel.

```bash
# Создание проекта с Sail
composer create-project laravel/laravel freelance-platform
cd freelance-platform

# Алиас для удобства
echo "alias sail='$(pwd)/vendor/bin/sail'" >> ~/.bashrc
source ~/.bashrc

# Запуск
sail up -d

# Остановка
sail down

# Логи
sail logs
```

### Конфигурация .env

```env
APP_NAME="Freelance Platform"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=freelance
DB_USERNAME=sail
DB_PASSWORD=password

REDIS_HOST=redis
CACHE_DRIVER=redis
QUEUE_CONNECTION=redis

MEILISEARCH_HOST=http://meilisearch:7700
MEILISEARCH_KEY=masterKey

BROADCAST_DRIVER=reverb
```

### Полезные команды Sail

```bash
sail artisan migrate          # Миграции
sail artisan db:seed          # Сидеры
sail artisan tinker           # REPL
sail npm install              # NPM пакеты
sail npm run dev              # Vite dev сервер
sail artisan queue:work       # Обработка очередей
sail artisan horizon:dashboard # Дашборд очередей
```
COURSE_DATA,
        ],
        [
            'title' => '1.3 Routes и Middleware',
            'slug' => 'laravel-1-3-routes-middleware',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Routes и Middleware

### Маршруты

```php
// routes/web.php
use App\Http\Controllers\ProjectController;

// Простой маршрут
Route::get('/', fn() => view('welcome'));

// Resource маршруты (CRUD)
Route::resource('projects', ProjectController::class);

// Группировка с middleware
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::resource('projects', ProjectController::class)->only(['create', 'store']);
    Route::resource('proposals', ProposalController::class);
});

// API маршруты
Route::prefix('api')->group(function () {
    Route::apiResource('projects', ProjectController::class);
    Route::get('/user', fn() => Auth::user());
});
```

### Middleware

Middleware — фильтры, которые проходит каждый запрос перед контроллером.

```php
// app/Http/Middleware/EnsureUserIsFreelancer.php
class EnsureUserIsFreelancer
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role !== 'freelancer') {
            return redirect()->route('dashboard')
                ->with('error', 'Только фрилансеры могут создавать предложения');
        }
        return $next($request);
    }
}

// Регистрация в bootstrap/app.php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'freelancer' => EnsureUserIsFreelancer::class,
    ]);
});
```

### Использование

```php
Route::middleware(['auth', 'freelancer'])->group(function () {
    Route::post('/proposals', [ProposalController::class, 'store']);
});
```

### Полезные встроенные middleware

| Middleware | Назначение |
|-----------|-----------|
| `auth` | Только авторизованные |
| `guest` | Только гости |
| `verified` | Подтвердившие email |
| `throttle:5,1` | 5 запросов в минуту |
| `can:create,App\Models\Project` | Policy-проверка |
| `signed` | URL-подпись (защита от подделки) |
COURSE_DATA,
        ],

        // MODULE 1 QUIZ
        [
            'title' => '📝 Тест: Основы Laravel',
            'slug' => 'quiz-laravel-1-ossnovy',
            'type' => 'quiz',
            'sort_order' => 3,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест: Основы Laravel',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое Laravel?', 'type' => 'single', 'options' => ['JavaScript-фреймворк', 'PHP-фреймворк', 'Язык программирования', 'База данных'], 'correct_answer' => 1, 'explanation' => 'Laravel — PHP-фреймворк для веб-разработки.', 'xp' => 5],
                    ['question' => 'Какой паттерн используется в Laravel?', 'type' => 'single', 'options' => ['MVC', 'MVVM', 'Singleton', 'Factory'], 'correct_answer' => 0, 'explanation' => 'Laravel построен на паттерне MVC (Model-View-Controller).', 'xp' => 5],
                    ['question' => 'Как запустить Laravel через Docker?', 'type' => 'single', 'options' => ['docker run', 'sail up', 'php artisan serve', 'composer start'], 'correct_answer' => 1, 'explanation' => 'sail up запускает контейнеры Docker через Laravel Sail.', 'xp' => 10],
                    ['question' => 'Где хранятся маршруты Laravel?', 'type' => 'single', 'options' => ['app/', 'config/', 'routes/', 'public/'], 'correct_answer' => 2, 'explanation' => 'Маршруты в папке routes/ (web.php, api.php).', 'xp' => 10],
                    ['question' => 'Что делает middleware?', 'type' => 'single', 'options' => ['Создаёт БД', 'Фильтрует запросы', 'Генерирует HTML', 'Кэширует данные'], 'correct_answer' => 1, 'explanation' => 'Middleware фильтрует HTTP-запросы до контроллера.', 'xp' => 10],
                    ['question' => 'Какой файл содержит конфигурацию?', 'type' => 'single', 'options' => ['.env', 'composer.json', 'config/app.php', 'Все варианты'], 'correct_answer' => 3, 'explanation' => 'Конфигурация в config/, переменные окружения в .env, зависимости в composer.json.', 'xp' => 15],
                    ['question' => 'Что такое Service Container?', 'type' => 'single', 'options' => ['Файловый контейнер', 'IOC-контейнер для DI', 'Docker-контейнер', 'Кэш'], 'correct_answer' => 1, 'explanation' => 'Service Container — IOC-контейнер для Dependency Injection.', 'xp' => 15],
                    ['question' => 'Как создать контроллер?', 'type' => 'single', 'options' => ['php create controller', 'php artisan make:controller', 'composer create controller', 'npm create controller'], 'correct_answer' => 1, 'explanation' => 'php artisan make:controller Создаёт контроллер.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 2: ELOQUENT ORM =====================
        [
            'title' => '2.1 Миграции и схема БД',
            'slug' => 'laravel-2-1-migrations',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Миграции и схема БД

### Создание миграции

```bash
# Создание таблицы users
php artisan make:migration create_users_table

# Добавление поля
php artisan make:migration add_role_to_users_table --table=users

# Схема для фриланс-платформы
php artisan make:migration create_projects_table
php artisan make:migration create_proposals_table
php artisan make:migration create_messages_table
php artisan make:migration create_reviews_table
php artisan make:migration create_payments_table
```

### Схема проекта

```php
// Миграция: projects
Schema::create('projects', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('title');
    $table->text('description');
    $table->decimal('budget_min', 10, 2);
    $table->decimal('budget_max', 10, 2);
    $table->enum('status', ['draft', 'open', 'in_progress', 'completed', 'cancelled'])->default('draft');
    $table->enum('complexity', ['simple', 'medium', 'complex']);
    $table->integer('deadline_days');
    $table->json('skills_required');
    $table->timestamps();
    $table->softDeletes();
});

// Миграция: proposals
Schema::create('proposals', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->decimal('price', 10, 2);
    $table->integer('delivery_days');
    $table->text('cover_letter');
    $table->enum('status', ['pending', 'accepted', 'rejected', 'withdrawn'])->default('pending');
    $table->timestamps();
});

// Миграция: messages
Schema::create('messages', function (Blueprint $table) {
    $table->id();
    $table->foreignId('sender_id')->constrained('users');
    $table->foreignId('receiver_id')->constrained('users');
    $table->foreignId('project_id')->nullable();
    $table->text('body');
    $table->boolean('read')->default(false);
    $table->timestamps();
});
```

### Запуск миграций

```bash
sail artisan migrate           # Применить
sail artisan migrate:fresh     # Удалить всё и создать заново
sail artisan migrate:rollback  # Откатить последнюю
sail artisan migrate:status    # Проверить статус
```
COURSE_DATA,
        ],
        [
            'title' => '2.2 Eloquent ORM: основы и отношения',
            'slug' => 'laravel-2-2-eloquent-basics',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Eloquent ORM: основы и отношения

### Модель

```php
// app/Models/Project.php
class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'title', 'description', 'budget_min', 'budget_max',
        'status', 'complexity', 'deadline_days', 'skills_required',
    ];

    protected $casts = [
        'skills_required' => 'array',
        'budget_min' => 'decimal:2',
        'budget_max' => 'decimal:2',
    ];

    // Отношения
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function proposals()
    {
        return $this->hasMany(Proposal::class);
    }

    public function freelancer()
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
```

### CRUD-операции

```php
// Создание
$project = Project::create([
    'user_id' => Auth::id(),
    'title' => 'Разработка CRM-системы',
    'description' => 'Нужна CRM для управления клиентами',
    'budget_min' => 50000,
    'budget_max' => 100000,
    'status' => 'open',
]);

// Чтение
$project = Project::find(1);
$project = Project::where('status', 'open')->first();
$projects = Project::with('user')->latest()->paginate(20);

// Обновление
$project->update(['status' => 'in_progress']);

// Удаление (soft delete)
$project->delete();
$project->restore(); // восстановить
```

### Отношения

```php
// HasOne / BelongsTo
$user = User::find(1);
$profile = $user->profile; // HasOne

// HasMany
$proposals = $project->proposals; // HasMany

// BelongsToMany (many-to-many)
$project->tags()->attach($tagId);
$project->tags()->sync([1, 2, 3]);
```

### Eager Loading (N+1 решение)

```php
// ❌ N+1 проблема — 100 запросов!
$projects = Project::all();
foreach ($projects as $project) {
    echo $project->user->name; // каждый раз запрос!
}

// ✅ Eager loading — 2 запроса!
$projects = Project::with('user')->get();
```
COURSE_DATA,
        ],
        [
            'title' => '2.3 Scopes, Accessors, Mutators',
            'slug' => 'laravel-2-3-scopes-accessors',
            'type' => 'text',
            'sort_order' => 6,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Scopes, Accessors, Mutators

### Scopes (области видимости)

```php
// app/Models/Project.php
class Project extends Model
{
    // Scope для поиска по статусу
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    // Scope для поиска по бюджету
    public function scopeBudgetBetween($query, $min, $max)
    {
        return $query->whereBetween('budget_min', [$min, $max]);
    }

    // Scope для поиска по навыкам
    public function scopeWithSkill($query, $skill)
    {
        return $query->whereJsonContains('skills_required', $skill);
    }
}

// Использование
$projects = Project::open()
    ->budgetBetween(50000, 100000)
    ->withSkill('PHP')
    ->with('user')
    ->latest()
    ->paginate(20);
```

### Accessors (геттеры)

```php
class User extends Model
{
    // Автоматический accessor
    public function getNameAttribute($value)
    {
        return ucfirst($value);
    }

    // Вычисляемый attribute
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    // Доступ: $user->full_name
}
```

### Mutators (сеттеры)

```php
class User extends Model
{
    // Автоматический mutator
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

    // Manual mutator
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = Str::title($value);
    }
}
```

### Практика: поиск проектов

```php
// Controller
public function index(Request $request)
{
    $projects = Project::query()
        ->when($request->status, fn($q, $s) => $q->where('status', $s))
        ->when($request->min_budget, fn($q, $m) => $q->where('budget_min', '>=', $m))
        ->when($request->max_budget, fn($q, $m) => $q->where('budget_max', '<=', $m))
        ->when($request->skills, fn($q, $s) => $q->whereJsonContains('skills_required', $s))
        ->with('user', 'proposals')
        ->latest()
        ->paginate(20);

    return view('projects.index', compact('projects'));
}
```
COURSE_DATA,
        ],
        [
            'title' => '2.4 Оптимизация запросов',
            'slug' => 'laravel-2-4-optimizaciya',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Оптимизация запросов

### Типичные проблемы

```php
// ❌ N+1: 100 запросов вместо 2
$projects = Project::all();
foreach ($projects as $p) {
    echo $p->user->name;
    echo $p->proposals->count();
}

// ✅ Eager loading
$projects = Project::with(['user', 'proposals'])->get();

// ✅ Lazy eager loading
$projects = Project::all();
$projects->load('user', 'proposals');
```

### Select only needed columns

```php
// ❌ SELECT * — все колонки
$users = User::all();

// ✅ Только нужные колонки
$users = User::select('id', 'name', 'email')->get();
```

### Cursor для больших выборок

```php
// ❌ Все записи в память
$users = User::all();

// ✅ Cursor — по одной записи
$users = User::cursor();
foreach ($users as $user) {
    process($user);
}
```

### Кэширование

```php
// Кэширование результата
$projects = Cache::remember('open_projects', 3600, function () {
    return Project::open()->with('user')->get();
});

// Инвалидация кэша
Project::observe(ProjectObserver::class);

// В Observer
class ProjectObserver
{
    public function saved(Project $project)
    {
        Cache::forget('open_projects');
    }
}
```

### Индексы

```php
Schema::table('projects', function (Blueprint $table) {
    $table->index('status');
    $table->index(['status', 'created_at']);
    $table->index('user_id');
});
```

### Пример: дашборд с кэшированием

```php
class DashboardController extends Controller
{
    public function index()
    {
        $stats = Cache::remember('dashboard_stats', 300, function () {
            return [
                'total_projects' => Project::count(),
                'active_projects' => Project::where('status', 'in_progress')->count(),
                'total_users' => User::count(),
                'total_revenue' => Payment::where('status', 'completed')->sum('amount'),
            ];
        });

        return view('admin.dashboard', compact('stats'));
    }
}
```
COURSE_DATA,
        ],

        // MODULE 2 QUIZ
        [
            'title' => '📝 Тест: Eloquent ORM',
            'slug' => 'quiz-laravel-2-eloquent',
            'type' => 'quiz',
            'sort_order' => 8,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Eloquent ORM',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое Eloquent?', 'type' => 'single', 'options' => ['Шаблонизатор', 'ORM для работы с БД', 'Фреймворк', 'CLI'], 'correct_answer' => 1, 'explanation' => 'Eloquent — ORM (Object-Relational Mapping) для Laravel.', 'xp' => 5],
                    ['question' => 'Как создать запись?', 'type' => 'single', 'options' => ['Model::new()', 'Model::create()', 'Model::insert()', 'new Model()'], 'correct_answer' => 1, 'explanation' => 'Model::create() создаёт и сохраняет запись.', 'xp' => 5],
                    ['question' => 'Что такое N+1 проблема?', 'type' => 'single', 'options' => ['Ошибка синтаксиса', 'Много запросов при переборе', 'Ошибка подключения', 'Проблема с типами'], 'correct_answer' => 1, 'explanation' => 'N+1 — это когда каждый вызов связи делает отдельный запрос.', 'xp' => 10],
                    ['question' => 'Как решить N+1?', 'type' => 'single', 'options' => ['SQL_RAW', 'with() / Eager Loading', 'DB::select', 'Cache'], 'correct_answer' => 1, 'explanation' => 'with() загружает связи одним запросом (eager loading).', 'xp' => 10],
                    ['question' => 'Что такое Scope?', 'type' => 'single', 'options' => ['Область видимости PHP', 'Повторно используемый запрос', 'Тип данных', 'Middleware'], 'correct_answer' => 1, 'explanation' => 'Scope — это повторно используемый запрос в модели.', 'xp' => 15],
                    ['question' => 'Что такое SoftDeletes?', 'type' => 'single', 'options' => ['Удаление файлов', 'Мягкое удаление (deleted_at)', 'Очистка кэша', 'Удаление записей навсегда'], 'correct_answer' => 1, 'explanation' => 'SoftDeletes помечает запись как удалённую, не удаляя физически.', 'xp' => 10],
                    ['question' => 'Как кэшировать данные?', 'type' => 'single', 'options' => ['DB::cache()', 'Cache::remember()', 'Session::put()', 'Cookie::set()'], 'correct_answer' => 1, 'explanation' => 'Cache::remember() кэширует данные на заданное время.', 'xp' => 15],
                    ['question' => 'Что такое eager loading?', 'type' => 'single', 'options' => ['Ленивая загрузка', 'Загрузка связей заранее', 'Пагинация', 'Сортировка'], 'correct_answer' => 1, 'explanation' => 'Eager loading загружает все связи одним запросом.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 3: АВТОРИЗАЦИЯ =====================
        [
            'title' => '3.1 Аутентификация: Breeze и Multi-auth',
            'slug' => 'laravel-3-1-auth-breeze',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Аутентификация: Breeze и Multi-auth

### Установка Breeze

```bash
composer require laravel/breeze --dev
sail artisan breeze:install blade
sail npm install && sail npm run dev
sail artisan migrate
```

Это создаёт: регистрацию, вход, восстановление пароля, сброс пароля, подтверждение email.

### Multi-auth (два типа пользователей)

Для фриланс-платформы нужны два типа: заказчики и исполнители.

```php
// Миграция
Schema::table('users', function (Blueprint $table) {
    $table->enum('role', ['client', 'freelancer', 'admin'])->default('client');
    $table->text('bio')->nullable();
    $table->decimal('hourly_rate', 8, 2)->nullable();
    $table->json('skills')->nullable();
    $table->string('avatar')->nullable();
});

// Middleware для проверки роли
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        if (!in_array(Auth::user()->role, $roles)) {
            abort(403, 'Доступ запрещён');
        }
        return $next($request);
    }
}

// Регистрация
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard']);
});
```

### Registration с выбором роли

```php
// app/Http/Requests/RegisterRequest.php
class RegisterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:client,freelancer',
        ];
    }
}

// Controller
public function store(RegisterRequest $request)
{
    $user = User::create($request->validated());
    Auth::login($user);

    return redirect()->route('dashboard');
}
```

### Roles и Permissions (Spatie)

```bash
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
```

```php
// В модели User
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles;
}

// Назначение ролей
$user->assignRole('freelancer');
$user->givePermissionTo('create_proposals');

// Проверка
if ($user->hasRole('freelancer')) { ... }
if ($user->can('create_proposals')) { ... }
```
COURSE_DATA,
        ],
        [
            'title' => '3.2 Policies и Gates (авторизация)',
            'slug' => 'laravel-3-2-policies-gates',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Policies и Gates (авторизация)

### Policies

Policy — класс, определяющий, может ли пользователь выполнить действие.

```bash
php artisan make:policy ProjectPolicy --model=Project
```

```php
// app/Policies/ProjectPolicy.php
class ProjectPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // все могут видеть проекты
    }

    public function view(User $user, Project $project): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->role === 'client'; // только заказчики
    }

    public function update(User $user, Project $project): bool
    {
        return $user->id === $project->user_id;
    }

    public function delete(User $user, Project $project): bool
    {
        return $user->id === $project->user_id
            && $project->status === 'draft';
    }

    public function submitProposal(User $user, Project $project): bool
    {
        return $user->role === 'freelancer'
            && $user->id !== $project->user_id;
    }
}

// Регистрация в AuthServiceProvider
protected $policies = [
    Project::class => ProjectPolicy::class,
];
```

### Использование

```php
// В контроллере
public function destroy(Project $project)
{
    $this->authorize('delete', $project);
    $project->delete();
    return redirect()->route('projects.index');
}

// В Blade
@can('update', $project)
    <a href="{{ route('projects.edit', $project) }}">Редактировать</a>
@endcan
```

### Gates

```php
// bootstrap/app.php
use Illuminate\Support\Facades\Gate;

Gate::define('admin-dashboard', function (User $user) {
    return $user->role === 'admin';
});

// В Blade
@can('admin-dashboard')
    <a href="{{ route('admin.dashboard') }}">Админка</a>
@endcan
```
COURSE_DATA,
        ],

        // MODULE 3 QUIZ
        [
            'title' => '📝 Тест: Аутентификация',
            'slug' => 'quiz-laravel-3-auth',
            'type' => 'quiz',
            'sort_order' => 11,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Аутентификация',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое Breeze?', 'type' => 'single', 'options' => ['ORM', 'Пакет аутентификации', 'Шаблонизатор', 'CLI'], 'correct_answer' => 1, 'explanation' => 'Breeze — пакет для быстрой настройки аутентификации.', 'xp' => 5],
                    ['question' => 'Как проверить роль пользователя?', 'type' => 'single', 'options' => ['Auth::role()', '$user->hasRole()', 'check_role()', 'User::role()'], 'correct_answer' => 1, 'explanation' => '$user->hasRole() проверяет роль через Spatie Permission.', 'xp' => 10],
                    ['question' => 'Что такое Policy?', 'type' => 'single', 'options' => ['Правило безопасности', 'Класс авторизации', 'Middleware', 'Конфигурация'], 'correct_answer' => 1, 'explanation' => 'Policy определяет, может ли пользователь выполнить действие.', 'xp' => 10],
                    ['question' => 'Как разрешить создание проекта?', 'type' => 'single', 'options' => ['@if(Auth::user()->role)', '@can("create", Project::class)', '@role("client")', '@auth'], 'correct_answer' => 1, 'explanation' => '@can проверяет Policy для создания.', 'xp' => 15],
                    ['question' => 'Какой пакет для ролей?', 'type' => 'single', 'options' => ['laravel/auth', 'spatie/laravel-permission', 'laravel/breeze', 'laravel/sanctum'], 'correct_answer' => 1, 'explanation' => 'Spatie Permission — популярный пакет для ролей и разрешений.', 'xp' => 10],
                    ['question' => 'Что делает Gate::define()?', 'type' => 'single', 'options' => ['Определяет маршрут', 'Создаёт проверку доступа', 'Генерирует ключ', 'Очищает кэш'], 'correct_answer' => 1, 'explanation' => 'Gate создаёт проверку доступа (ability).', 'xp' => 15],
                    ['question' => 'Где регистрируются Policies?', 'type' => 'single', 'options' => ['routes/web.php', 'AuthServiceProvider', 'config/auth.php', 'app/Http/Kernel.php'], 'correct_answer' => 1, 'explanation' => 'Policies регистрируются в $policies в AuthServiceProvider.', 'xp' => 10],
                    ['question' => 'Как вернуть 403 ошибку?', 'type' => 'single', 'options' => ['abort(404)', 'abort(403)', 'throw 403', 'response()->forbidden()'], 'correct_answer' => 1, 'explanation' => 'abort(403) выбрасывает ошибку "Доступ запрещён".', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 4: REST API =====================
        [
            'title' => '4.1 REST API: ресурсы и версионирование',
            'slug' => 'laravel-4-1-rest-api',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## REST API: ресурсы и версионирование

### API Resources

Resource преобразует модель в JSON-ответ.

```bash
php artisan make:apiresource ProjectResource
```

```php
// app/Http/Resources/ProjectResource.php
class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'budget' => [
                'min' => $this->budget_min,
                'max' => $this->budget_max,
            ],
            'status' => $this->status,
            'skills' => $this->skills_required,
            'proposals_count' => $this->proposals()->count(),
            'author' => new UserResource($this->user),
            'created_at' => $this->created_at->toISOString(),
        ];
    }
}
```

### API Controller

```php
// app/Http/Controllers/Api/ProjectController.php
class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::query()
            ->when($request->search, fn($q, $s) =>
                $q->where('title', 'like', "%$s%"))
            ->when($request->status, fn($q, $s) =>
                $q->where('status', $s))
            ->with('user')
            ->latest()
            ->paginate(20);

        return ProjectResource::collection($projects);
    }

    public function store(StoreProjectRequest $request)
    {
        $project = auth()->user()->projects()->create(
            $request->validated()
        );

        return new ProjectResource($project);
    }

    public function show(Project $project)
    {
        return new ProjectResource($project->load(['user', 'proposals.user']));
    }
}
```

### Версионирование API

```php
// routes/api.php
Route::prefix('v1')->group(function () {
    Route::apiResource('projects', Api\V1\ProjectController::class);
});

Route::prefix('v2')->group(function () {
    Route::apiResource('projects', Api\V2\ProjectController::class);
});
```

### Формат ответов

```php
// Успех
return response()->json([
    'success' => true,
    'data' => new ProjectResource($project),
], 200);

// Ошибка
return response()->json([
    'success' => false,
    'message' => 'Проект не найден',
    'errors' => $validator->errors(),
], 422);
```
COURSE_DATA,
        ],
        [
            'title' => '4.2 API: авторизация и rate limiting',
            'slug' => 'laravel-4-2-api-auth',
            'type' => 'text',
            'sort_order' => 13,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## API: авторизация и rate limiting

### Sanctum (тестирование API)

```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

```php
// В модели User
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
}

// Регистрация и получение токена
Route::post('/api/register', function (Request $request) {
    $user = User::create($request->validate([
        'name' => 'required|string',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:8|confirmed',
    ]));

    $token = $user->createToken('auth-token')->plainTextToken;

    return response()->json([
        'user' => $user,
        'token' => $token,
    ]);
});

// Защита маршрута
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/api/user', fn() => auth()->user());
    Route::apiResource('projects', ProjectController::class);
});
```

### Rate Limiting

```php
// bootstrap/app.php
->withMiddleware(function (Middleware $middleware) {
    $middleware->throttleApi();
});

// Кастомные лимиты
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;

RateLimiter::for('api', function (Request $request) {
    return Limit::perMinute(60)->by(
        $request->user()?->id ?: $request->ip()
    );
});
```

### API Documentation (Swagger/OpenAPI)

```bash
composer require darkaonline/l5-swagger
php artisan vendor:publish --provider="L5Swagger\L5SwaggerServiceProvider"
```

```php
/**
 * @OA\Get(
 *     path="/api/projects",
 *     summary="Список проектов",
 *     @OA\Response(response=200, description="Успешно")
 * )
 */
public function index() { ... }
```
COURSE_DATA,
        ],

        // ===================== MODULE 5: WEBSOCKETS =====================
        [
            'title' => '5.1 Чат в реальном времени: Reverb и Broadcasting',
            'slug' => 'laravel-5-1-websockets',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Чат в реальном времени: Reverb и Broadcasting

### Laravel Reverb

Reverb — WebSocket-сервер от Laravel. Заменяет Pusher для self-hosted решений.

```bash
composer require laravel/reverb
php artisan reverb:install
php artisan migrate
```

### Channel и Event

```php
// routes/channels.php
Broadcast::channel('chat.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});

// app/Events/NewMessage.php
class NewMessage implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Message $message,
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.' . $this->message->receiver_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'message.new';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id,
            'body' => $this->message->body,
            'sender' => [
                'id' => $this->message->sender_id,
                'name' => $this->message->sender->name,
            ],
            'created_at' => $this->message->created_at->toISOString(),
        ];
    }
}
```

### Отправка сообщений

```php
// Controller
class MessageController extends Controller
{
    public function store(Request $request)
    {
        $message = Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'body' => $request->body,
        ]);

        // Отправляем событие
        broadcast(new NewMessage($message));

        return new MessageResource($message);
    }
}
```

### JavaScript-клиент

```javascript
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: import.meta.env.VITE_REVERB_PORT,
});

// Подписка на канал
Echo.private(`chat.${userId}`)
    .listen('.message.new', (event) => {
        console.log('Новое сообщение:', event);
        // Добавляем сообщение в чат
    });
```
COURSE_DATA,
        ],

        // ===================== MODULE 6: ПЛАТЕЖИ =====================
        [
            'title' => '6.1 Платежи: Stripe Connect',
            'slug' => 'laravel-6-1-stripe',
            'type' => 'text',
            'sort_order' => 15,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Платежи: Stripe Connect

### Установка

```bash
composer require laravel/cashier
php artisan vendor:publish --tag="cashier-migrations"
php artisan migrate
```

### Конфигурация

```env
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
STRIPE_WEBHOOK_SECRET=whsec_...
```

### Модель Payment

```php
// app/Models/Payment.php
class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id', 'payer_id', 'receiver_id',
        'amount', 'commission', 'status', 'stripe_payment_id',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'commission' => 'decimal:2',
    ];

    public function project() { return $this->belongsTo(Project::class); }
    public function payer() { return $this->belongsTo(User::class, 'payer_id'); }
    public function receiver() { return $this->belongsTo(User::class, 'receiver_id'); }
}
```

### Создание платёжной сессии

```php
use Stripe\Stripe;
use Stripe\Checkout\Session;

class PaymentController extends Controller
{
    public function createCheckout(Project $project)
    {
        $proposal = $project->proposals()->where('status', 'accepted')->firstOrFail();

        Stripe::setApiKey(config('services.stripe.secret'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => ['name' => $project->title],
                    'unit_amount' => (int) ($proposal->price * 100),
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('payment.success', $project),
            'cancel_url' => route('payment.cancel', $project),
            'metadata' => [
                'project_id' => $project->id,
                'proposal_id' => $proposal->id,
            ],
        ]);

        return redirect($session->url);
    }

    public function webhook(Request $request)
    {
        $payload = $request->all();
        $sig = $request->header('Stripe-Signature');

        $event = \Stripe\Webhook::constructEvent(
            $request->getContent(), $sig,
            config('services.stripe.webhook_secret')
        );

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            Payment::create([
                'project_id' => $session->metadata->project_id,
                'payer_id' => auth()->id(),
                'amount' => $session->amount_total / 100,
                'commission' => $session->amount_total / 100 * 0.1,
                'status' => 'completed',
                'stripe_payment_id' => $session->payment_intent,
            ]);
        }

        return response()->json(['received' => true]);
    }
}
```
COURSE_DATA,
        ],

        // ===================== MODULE 7: ОЧЕРЕДИ И КЭШ =====================
        [
            'title' => '7.1 Очереди: Jobs, Horizon, Redis',
            'slug' => 'laravel-7-1-queues',
            'type' => 'text',
            'sort_order' => 16,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Очереди: Jobs, Horizon, Redis

### Когда использовать очереди

- Отправка email уведомлений
- Генерация отчётов
- Обработка изображений
- Синхронизация данных
- Оплата через шлюз

### Создание Job

```bash
php artisan make:job SendWelcomeEmail
```

```php
// app/Jobs/SendWelcomeEmail.php
class SendWelcomeEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 60;

    public function __construct(
        public User $user,
    ) {}

    public function handle(): void
    {
        Mail::to($this->user)->send(new WelcomeMail($this->user));
    }

    public function failed(Throwable $exception): void
    {
        Log::error('Welcome email failed', [
            'user_id' => $this->user->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
```

### Запуск Job

```php
// Синхронно (тестирование)
SendWelcomeEmail::dispatch($user);

// В очередь
SendWelcomeEmail::dispatch($user)->onQueue('emails');

// С задержкой
SendWelcomeEmail::dispatch($user)->delay(now()->addMinutes(5));
```

### Horizon (мониторинг)

```bash
composer require laravel/horizon
php artisan horizon:install
```

```bash
# Запуск
sail artisan horizon

# Дашборд
http://localhost:8000/horizon

# Пауза/возобновление
sail artisan horizon:pause
sail artisan horizon:continue
```

### Redis для кэширования

```php
use Illuminate\Support\Facades\Cache;

// Кэширование
Cache::put('key', 'value', 3600);
$value = Cache::get('key');

// Тегированное кэширование
Cache::tags(['projects'])->put('open', $projects, 3600);
Cache::tags(['projects'])->flush();

// Запоминание
$projects = Cache::remember('open_projects', 3600, function () {
    return Project::open()->get();
});
```
COURSE_DATA,
        ],

        // ===================== MODULE 8: ТЕСТИРОВАНИЕ =====================
        [
            'title' => '8.1 TDD и тестирование',
            'slug' => 'laravel-8-1-testing',
            'type' => 'text',
            'sort_order' => 17,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## TDD и тестирование

### Unit-тесты

```php
// tests/Unit/Models/ProjectTest.php
class ProjectTest extends TestCase
{
    public function test_project_belongs_to_user(): void
    {
        $project = Project::factory()->create();
        $this->assertInstanceOf(User::class, $project->user);
    }

    public function test_project_has_many_proposals(): void
    {
        $project = Project::factory()->hasProposals(3)->create();
        $this->assertCount(3, $project->proposals);
    }
}
```

### Feature-тесты

```php
// tests/Feature/Api/ProjectTest.php
class ProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_list_projects(): void
    {
        Project::factory()->count(5)->create();

        $response = $this->getJson('/api/projects');

        $response->assertOk()
            ->assertJsonCount(5, 'data');
    }

    public function test_client_can_create_project(): void
    {
        $user = User::factory()->create(['role' => 'client']);
        $this->actingAs($user, 'sanctum');

        $response = $this->postJson('/api/projects', [
            'title' => 'CRM-система',
            'description' => 'Разработка CRM',
            'budget_min' => 50000,
            'budget_max' => 100000,
            'complexity' => 'medium',
            'deadline_days' => 30,
            'skills_required' => ['PHP', 'Laravel'],
        ]);

        $response->assertCreated()
            ->assertJsonFragment(['title' => 'CRM-система']);
    }

    public function test_freelancer_cannot_create_project(): void
    {
        $user = User::factory()->create(['role' => 'freelancer']);
        $this->actingAs($user, 'sanctum');

        $response = $this->postJson('/api/projects', [...]);

        $response->assertForbidden();
    }
}
```

### Запуск тестов

```bash
sail artisan test                    # Все тесты
sail artisan test --filter=Project   # Только Project тесты
sail artisan test --coverage         # С покрытием
sail pest --parallel                 # Параллельно (Pest)
```

### Фабрики

```php
// database/factories/ProjectFactory.php
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(),
            'description' => fake()->paragraphs(3, true),
            'budget_min' => fake()->numberBetween(10000, 50000),
            'budget_max' => fake()->numberBetween(50000, 100000),
            'status' => 'open',
            'complexity' => fake()->randomElement(['simple', 'medium', 'complex']),
            'deadline_days' => fake()->numberBetween(7, 90),
            'skills_required' => [fake()->randomElement(['PHP', 'JS', 'Python'])],
        ];
    }
}
```
COURSE_DATA,
        ],

        // ===================== MODULE 9: DEPLOYMENT =====================
        [
            'title' => '9.1 CI/CD и деплой',
            'slug' => 'laravel-9-1-cicd',
            'type' => 'text',
            'sort_order' => 18,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## CI/CD и деплой

### GitHub Actions

```yaml
# .github/workflows/tests.yml
name: Tests

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    services:
      mysql:
        image: mysql:8.0
        env:
          MYSQL_ROOT_PASSWORD: password
          MYSQL_DATABASE: testing
        ports:
          - 3306:3306

    steps:
      - uses: actions/checkout@v4
      - uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'
          extensions: mbstring, xml, ctype, json, bcmath

      - name: Install Dependencies
        run: composer install

      - name: Prepare Environment
        run: |
          cp .env.example .env
          php artisan key:generate
          php artisan migrate

      - name: Run Tests
        run: php artisan test
```

### Deploy на VPS

```bash
# Установка на сервер
ssh user@server
git clone git@github.com:user/freelance-platform.git
cd freelance-platform
cp .env.example .env
composer install --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:work --daemon
```

### Deploy на Laravel Forge

Forge автоматизирует:
- Установку PHP, MySQL, Nginx
- SSL-сертификаты
- Git-деплой при пуше
- Очереди (queue:work)
- Мониторинг

### Deploy на Laravel Vapor (AWS)

```bash
composer require laravel/vapor-core
php artisan vapor:deploy
```

### Checklist перед деплоем

1. ✅ Все тесты проходят
2. ✅ .env настроен
3. ✅ Кэш собран (config, route, view)
4. ✅ Оптимизированный автозагрузчик
5. ✅ Миграции применены
6. ✅ Очереди работают
7. ✅ WebSocket настроен
8. ✅ Sentry подключён
COURSE_DATA,
        ],

        // ===================== MODULE 10: КАРЬЕРА =====================
        [
            'title' => '10.1 Портфолио и собеседование',
            'slug' => 'laravel-10-1-career',
            'type' => 'text',
            'sort_order' => 19,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Портфолио и собеседование

### Как собрать портфолио

1. **GitHub** — 10+ проектов с хорошим README
2. **Личный сайт** — портфолио + блог
3. **Open Source** — вклад в Laravel-пакеты
4. **Статьи** — публикации на Хабре / Medium

### Топ-20 вопросов на собеседовании

| # | Вопрос |
|---|--------|
| 1 | Что такое Service Container? |
| 2 | Как работает Dependency Injection? |
| 3 | В чём разница между hasOne и hasMany? |
| 4 | Что такое N+1 проблема и как её решить? |
| 5 | Как кэшировать данные в Laravel? |
| 6 | Что такое Middleware? |
| 7 | Как работает аутентификация? |
| 8 | Что такое Policy и Gate? |
| 9 | Как оптимизировать SQL-запросы? |
| 10 | Что такое Event и Listener? |
| 11 | Как работает Queue? |
| 12 | Что такое Eloquent Observer? |
| 13 | Как настроить WebSocket? |
| 14 | Что такое API Resource? |
| 15 | Как тестировать Laravel-приложения? |
| 16 | Что такое Repository Pattern? |
| 17 | Как работает SoftDeletes? |
| 18 | Что такое Scope в Eloquent? |
| 19 | Как настроить CI/CD? |
| 20 | Что такое Octane и зачем он нужен? |

### Как проходить собеседование

1. **Подготовка** — изучи компанию, их стек
2. **Портфолио** — покажи реальные проекты
3. **Код** — пиши чисто, объясняй решения
4. **Вопросы** — задавай вопросы интервьюеру
5. **Практика** — решай задачи на LeetCode

### Советы по оценке зарплаты

| Уровень | Зарплата (СНГ) | Зарплата (Удалёнка) |
|---------|----------------|---------------------|
| Junior | $500-1000 | $800-1500 |
| Middle | $1000-2500 | $1500-3500 |
| Senior | $2500-5000 | $3500-7000 |
| Lead | $5000+ | $7000+ |

### Фриланс на Laravel

- **Средний проект**: $500-5000
- **Сложный проект**: $5000-20000
- **Платформы**: Upwork, Freelancer, FL.ru
- **Портфолио** — главный инструмент продаж

### Типичные ошибки начинающих

1. Не используют version control (Git)
2. Пишут логику в контроллерах
3. Забывают про безопасность (SQL-инъекции, XSS)
4. Не тестят код
5. Игнорируют оптимизацию запросов
6. Не используют очереди для тяжёлых задач
7. Не кэшируют данные
8. Не используют API Resources
9. Хардкодят конфигурацию
10. Не пишут документацию
COURSE_DATA,
        ],

        // FINAL QUIZ
        [
            'title' => '📝 Финальный тест: Laravel PRO',
            'slug' => 'quiz-laravel-final',
            'type' => 'quiz',
            'sort_order' => 20,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Финальный тест: Laravel PRO',
                'passing_score' => 80,
                'questions' => [
                    ['question' => 'Что такое Service Container?', 'type' => 'single', 'options' => ['Файловый менеджер', 'IOC-контейнер для Dependency Injection', 'Кэш', 'Очередь'], 'correct_answer' => 1, 'explanation' => 'Service Container — IOC-контейнер для управления зависимостями.', 'xp' => 10],
                    ['question' => 'Как решить N+1 проблему?', 'type' => 'single', 'options' => ['Увеличить лимит запросов', 'Использовать with() для eager loading', 'Использовать DB::raw', 'Включить debug mode'], 'correct_answer' => 1, 'explanation' => 'with() загружает все связи одним запросом.', 'xp' => 10],
                    ['question' => 'Что такое Policy?', 'type' => 'single', 'options' => ['Правило безопасности', 'Класс авторизации действий', 'Middleware', 'Конфигурация'], 'correct_answer' => 1, 'explanation' => 'Policy определяет, может ли пользователь выполнить действие.', 'xp' => 15],
                    ['question' => 'Как создать API Resource?', 'type' => 'single', 'options' => ['php make:resource', 'php artisan make:apiresource', 'php create:resource', 'composer resource'], 'correct_answer' => 1, 'explanation' => 'php artisan make:apiresource создаёт API Resource.', 'xp' => 10],
                    ['question' => 'Что такое Broadcasting?', 'type' => 'single', 'options' => ['Отправка email', 'Рассылка WebSocket-событий', 'Публикация постов', 'Трансляция видео'], 'correct_answer' => 1, 'explanation' => 'Broadcasting отправляет события через WebSocket.', 'xp' => 15],
                    ['question' => 'Как кэшировать данные?', 'type' => 'single', 'options' => ['DB::cache()', 'Cache::remember()', 'Session::put()', 'Redis::set()'], 'correct_answer' => 1, 'explanation' => 'Cache::remember() кэширует данные на заданное время.', 'xp' => 10],
                    ['question' => 'Что такое Horizon?', 'type' => 'single', 'options' => ['Веб-сервер', 'Дашборд для мониторинга очередей', 'CLI-инструмент', 'Пакет аутентификации'], 'correct_answer' => 1, 'explanation' => 'Horizon — дашборд для мониторинга и управления очередями.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        // ===== NEW LESSONS for Module 1: Основы Laravel (expanded) =====
        [
            'title' => '1.4 Artisan CLI: полный разбор',
            'slug' => 'laravel-1-4-artisan',
            'type' => 'text',
            'sort_order' => 21,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Artisan CLI: полный разбор

Artisan — командная строка Laravel. 300+ встроенных команд.

### Make-команды

```bash
# Быстрое создание
php artisan make:model Photo -mcf   # Model + migration + controller + factory
php artisan make:model Photo -a      # Всё сразу (model, migration, seeder, factory, controller, policy, request, resource)
php artisan make:controller PhotoController --resource --model=Photo
php artisan make:controller PhotoController --api
php artisan make:migration create_photos_table
php artisan make:seeder PhotoSeeder
php artisan make:policy PhotoPolicy --model=Photo
php artisan make:request StorePhotoRequest
php artisan make:resource PhotoResource
php artisan make:notification PhotoUploaded
php artisan make:event PhotoCreated
php artisan make:listener SendPhotoNotification --event=PhotoCreated
php artisan make:job ProcessPhoto
php artisan make:mail PhotoUploaded --markdown=emails.photo
php artisan make:rule Uppercase
php artisan make:channel PhotoChannel
php artisan make:command SendWeeklyReports
php artisan make:scope ActiveScope
php artisan make:observer PhotoObserver --model=Photo
```

### Команды для работы с БД

```bash
php artisan migrate:fresh --seed     # Сброс + миграции + сиды
php artisan migrate:rollback --step=3 # Откат 3 миграций
php artisan migrate:status            # Статус миграций
php artisan db:seed --class=UserSeeder
php artisan db:show                   # Информация о БД
php artisan db:monitor                # Мониторинг соединений
```

### Optimize-команды

```bash
php artisan optimize                  # Кэш всего
php artisan optimize:clear            # Очистка всего кэша
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache               # Кэш событий
```

### Custom Artisan command с вопросами

```php
php artisan make:command SendWeeklyReport

// app/Console/Commands/SendWeeklyReport.php
class SendWeeklyReport extends Command
{
    protected $signature = 'report:weekly
        {user? : ID пользователя}
        {--f|force : Принудительная отправка}
        {--channel=email : Канал отправки}';

    protected $description = 'Отправка еженедельного отчёта';

    public function handle(): int
    {
        $user = $this->argument('user');
        $force = $this->option('force');
        $channel = $this->option('channel');

        $this->info('📊 Генерация отчёта...');
        $this->newLine();

        $this->output->progressStart(5);
        foreach (range(1, 5) as $i) {
            sleep(1); // Имитация работы
            $this->output->progressAdvance();
        }
        $this->output->progressFinish();

        $this->table(
            ['Показатель', 'Значение'],
            [
                ['Пользователи', User::count()],
                ['Проекты', Project::count()],
                ['Доход', '₽' . number_format(Payment::sum('amount'), 2)],
            ]
        );

        if ($this->confirm('Отправить отчёт?')) {
            $this->call('mail:send', ['user' => $user]);
            $this->info('✅ Отчёт отправлен!');
        }

        return Command::SUCCESS;
    }
}
```

### Tinker — интерактивная оболочка

```bash
php artisan tinker

> User::count()
= 150

> $user = User::find(1);
= App\Models\User {#5097
    id: 1,
    name: "Иван",
    email: "ivan@example.com",
  }

> Cache::put('stats', ['users' => 150], 3600)
= true

> dispatch(new App\Jobs\SendWelcomeEmail($user))
= Illuminate\Foundation\Bus\PendingDispatch {#}

> exit
  // Выход
```
COURSE_DATA,
        ],
        [
            'title' => '1.5 Service Container, Service Providers и Facades',
            'slug' => 'laravel-1-5-container',
            'type' => 'text',
            'sort_order' => 22,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Service Container, Service Providers и Facades

### Введение в Dependency Injection

```php
// ❌ ПЛОХО: жёсткая связанность (tight coupling)
class PaymentController extends Controller
{
    public function process(Request $request)
    {
        $gateway = new StripePaymentGateway(config('services.stripe.secret'));
        $gateway->charge($request->amount);
    }
}

// ✅ ХОРОШО: слабая связанность (loose coupling)
class PaymentController extends Controller
{
    public function __construct(
        protected PaymentGateway $gateway
    ) {}

    public function process(Request $request)
    {
        $this->gateway->charge($request->amount);
    }
}
```

### Service Container — IOC-контейнер

Container управляет зависимостями и автоматически их разрешает.

```php
// app/Providers/AppServiceProvider.php
public function register(): void
{
    // Простой binding (новый экземпляр каждый раз)
    $this->app->bind(PaymentGateway::class, function ($app) {
        return new PaymentGateway(config('services.stripe.secret'));
    });

    // Singleton (один экземпляр на всё приложение)
    $this->app->singleton(LoggerService::class, function ($app) {
        return new LoggerService(storage_path('logs/app.log'));
    });

    // Interface → Implementation
    $this->app->bind(PaymentProvider::class, StripeProvider::class);

    // Scoped (один на запрос)
    $this->app->scoped(CartService::class, function ($app) {
        return new CartService(session()->getId());
    });
}
```

### Contextual Binding

```php
// Когда нужно разное поведение для разных классов
$this->app
    ->when(ReportController::class)
    ->needs(FileStorage::class)
    ->give(function () {
        return new FileStorage('reports');
    });

$this->app
    ->when(AvatarController::class)
    ->needs(FileStorage::class)
    ->give(function () {
        return new FileStorage('avatars');
    });
```

### Service Providers

```bash
php artisan make:provider PaymentServiceProvider
```

```php
class PaymentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PaymentManager::class, function ($app) {
            return new PaymentManager($app);
        });
    }

    public function boot(): void
    {
        // Все сервисы зарегистрированы — можно работать
        RateLimiter::for('payments', function (Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
        });
    }
}
```

### Facades

Facade — статический интерфейс к сервисам в контейнере.

```php
// Без Facade
$value = app('cache')->get('key');
app('log')->info('Message');

// С Facade
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

Cache::get('key');
Log::info('Message');
```

### Как создать свою Facade

```php
use Illuminate\Support\Facades\Facade;

class Payment extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'payment.manager';
    }
}

// Использование
Payment::process($order);
Payment::refund($transaction);
```

### Реальный пример: сервис уведомлений

```php
// app/Services/NotificationService.php
class NotificationService
{
    public function __construct(
        private array $channels = ['mail', 'database']
    ) {}

    public function send(User $user, string $message): void
    {
        foreach ($this->channels as $channel) {
            match ($channel) {
                'mail' => Mail::to($user)->send(new NotificationMail($message)),
                'database' => $user->notifications()->create(['message' => $message]),
                'slack' => Http::post(config('services.slack.webhook'), ['text' => $message]),
                default => null,
            };
        }
    }
}

// Provider
class NotificationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(NotificationService::class, function ($app) {
            return new NotificationService(
                channels: config('notification.channels', ['mail'])
            );
        });
    }
}

// Controller
class OrderController extends Controller
{
    public function __construct(
        private NotificationService $notifier
    ) {}

    public function store(OrderRequest $request)
    {
        $order = Order::create($request->validated());
        $this->notifier->send($request->user(), "Заказ #{$order->id} создан");
        return redirect()->route('orders.show', $order);
    }
}
```
COURSE_DATA,
        ],
        [
            'title' => '1.6 Laravel Debug: Telescope, Log, Error Handling',
            'slug' => 'laravel-1-6-debug',
            'type' => 'text',
            'sort_order' => 23,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Laravel Debug: Telescope, Log, Error Handling

### Laravel Telescope

Telescope — дебаггер для разработки.

```bash
composer require laravel/telescope --dev
php artisan telescope:install
php artisan migrate
```

Telescope отслеживает:
- 🎯 Запросы (Request/Response)
- 🗄️ Запросы к БД (с EXPLAIN!)
- ⚡ Кэш (hit/miss)
- 📤 Почта
- 🔔 Уведомления
- ⏰ Jobs
- 📡 HTTP-клиент
- 🎬 Events
- 🧪 Тесты

```php
// app/Providers/AppServiceProvider.php
public function register(): void
{
    if ($this->app->environment('local')) {
        $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
        $this->app->register(TelescopeServiceProvider::class);
    }
}

// TelescopeServiceProvider.php
protected function gate(): void
{
    Gate::define('viewTelescope', function ($user) {
        return $user->isAdmin();
    });
}
```

### Логирование

```php
use Illuminate\Support\Facades\Log;

// Простые логи
Log::emergency('Система упала!');
Log::alert('Требуется внимание');
Log::critical('Критическая ошибка');
Log::error('Ошибка: ' . $e->getMessage());
Log::warning('Предупреждение');
Log::notice('Уведомление');
Log::info('Информация', ['user_id' => $user->id, 'action' => 'login']);
Log::debug('Отладка: ' . json_encode($data));

// Контекст — всегда передавайте структурированные данные!
Log::error('Payment failed', [
    'user_id' => $user->id,
    'amount' => $amount,
    'payment_intent' => $intentId,
    'error' => $exception->getMessage(),
    'trace' => $exception->getTraceAsString(),
]);

// Каналы логирования (config/logging.php)
Log::channel('slack')->warning('Что-то пошло не так!');
Log::channel('daily')->info('Ежедневный лог');
Log::stack(['daily', 'slack'])->critical('Важная ошибка!');
```

### Error Handling

```php
// app/Exceptions/Handler.php
class Handler extends ExceptionHandler
{
    protected $dontFlash = ['password', 'password_confirmation'];

    public function register(): void
    {
        // Sentry / Bugsnag
        $this->reportable(function (Throwable $e) {
            if ($this->shouldReport($e) && app()->bound('sentry')) {
                app('sentry')->captureException($e);
            }
        });

        // Кастомные исключения
        $this->renderable(function (PaymentFailedException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Платёж не прошёл',
                    'error' => $e->getMessage(),
                ], 402);
            }
            return back()->with('error', 'Платёж не прошёл: ' . $e->getMessage());
        });

        // 404
        $this->renderable(function (NotFoundHttpException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Not Found'], 404);
            }
            return response()->view('errors.404', [], 404);
        });
    }
}
```

### Кастомные исключения

```bash
php artisan make:exception PaymentFailedException
```

```php
class PaymentFailedException extends Exception
{
    public function __construct(
        string $message = 'Платёж не прошёл',
        public ?int $paymentId = null,
        int $code = 402,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }

    public function render(Request $request): JsonResponse|RedirectResponse
    {
        return $request->expectsJson()
            ? response()->json(['error' => $this->message], $this->code)
            : back()->withErrors(['payment' => $this->message]);
    }

    public function report(): void
    {
        Log::channel('slack')->error('Payment failed', [
            'payment_id' => $this->paymentId,
            'message' => $this->message,
        ]);
    }
}
```
COURSE_DATA,
        ],

        // ===================== MODULE 11: BLADE TEMPLATES (5 lessons) =====================
        [
            'title' => '11.1 Blade: синтаксис, layouts, includes',
            'slug' => 'laravel-11-1-blade-basics',
            'type' => 'text',
            'sort_order' => 31,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Blade: синтаксис, layouts, includes

### Что такое Blade

Blade — мощный и лёгкий шаблонизатор Laravel. В отличие от PHP, Blade кэширует шаблоны до тех пор, пока они не изменятся.

### Синтаксис

```blade
{{-- Экранированный вывод --}}
{{ $user->name }}

{{-- Неэкранированный вывод (опасно!) --}}
{!! $post->body !!}

{{-- Условия --}}
@if (count($projects) > 0)
    <p>Найдено {{ count($projects) }} проектов</p>
@elseif (isset($search))
    <p>По запросу ничего не найдено</p>
@else
    <p>Проектов пока нет</p>
@endif

@unless (Auth::check()) {{-- if (!Auth::check()) --}}
    <a href="/login">Войти</a>
@endunless

@isset($user)
    <p>{{ $user->name }}</p>
@endisset

@empty($projects)
    <p>Нет проектов</p>
@endempty

{{-- Циклы --}}
@for ($i = 0; $i < 10; $i++)
    {{ $i }}
@endfor

@foreach ($projects as $project)
    <div>{{ $project->title }}</div>
@endforeach

@forelse ($projects as $project)
    <div>{{ $project->title }}</div>
@empty
    <p>Ничего не найдено</p>
@endforelse

@while (true)
    <p>Бесконечный цикл</p>
@endwhile
```

### Layouts (extends/section)

```blade
{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Freelance Platform')</title>
    @stack('styles')
</head>
<body>
    <header>
        @include('partials.nav')
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        @include('partials.footer')
    </footer>

    @stack('scripts')
</body>
</html>

{{-- resources/views/projects/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Проекты')

@section('content')
    <h1>Список проектов</h1>
    @each('partials.project-card', $projects, 'project', 'partials.no-projects')
@endsection

@push('scripts')
    <script src="/js/projects.js"></script>
@endpush

@push('styles')
    <link rel="stylesheet" href="/css/projects.css">
@endpush
```

### Components (классические)

```blade
{{-- resources/views/components/alert.blade.php --}}
<div class="alert alert-{{ $type }}">
    {{ $slot }}
    @if(isset($dismissible) && $dismissible)
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    @endif
</div>

{{-- Использование --}}
<x-alert type="success" :dismissible="true">
    Проект успешно создан!
</x-alert>

<x-alert type="danger">
    Ошибка при создании проекта
</x-alert>
```

### Компоненты с атрибутами

```php
// app/View/Components/Input.php
class Input extends Component
{
    public function __construct(
        public string $name,
        public string $label = '',
        public string $type = 'text',
        public ?string $value = null,
    ) {}

    public function render(): View
    {
        return view('components.input');
    }
}
```

```blade
{{-- resources/views/components/input.blade.php --}}
@props(['name', 'label' => '', 'type' => 'text', 'value' => null])

<div class="mb-3">
    @if($label)
        <label for="{{ $name }}">{{ $label }}</label>
    @endif

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }}
        {{ $attributes }}
    >

    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Использование --}}
<x-input name="title" label="Название" :value="$project->title ?? ''" required />
<x-input name="email" type="email" label="Email" />
<x-input name="budget" type="number" label="Бюджет" min="0" step="0.01" />
```
COURSE_DATA,
        ],
        [
            'title' => '11.2 Blade Components: атрибуты, слоты, инлайн',
            'slug' => 'laravel-11-2-components',
            'type' => 'text',
            'sort_order' => 32,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Blade Components: атрибуты, слоты, инлайн

### Продвинутые компоненты

```php
// Создание компонента
php artisan make:component Card
php artisan make:component Button --inline
```

```blade
{{-- resources/views/components/card.blade.php --}}
@props([
    'title' => '',
    'icon' => null,
    'footer' => null,
])

<div {{ $attributes->merge(['class' => 'card shadow-sm mb-4']) }}>
    @if($title || $icon || isset($header))
        <div class="card-header d-flex align-items-center">
            @if($icon)
                <i class="{{ $icon }} me-2"></i>
            @endif
            <h5 class="mb-0">{{ $title }}</h5>
            {{ $header ?? '' }}
        </div>
    @endif

    <div class="card-body">
        {{ $slot }}
    </div>

    @if($footer)
        <div class="card-footer text-muted">
            {{ $footer }}
        </div>
    @endif
</div>

{{-- Использование --}}
<x-card title="Статистика" icon="bi-graph-up" class="border-primary">
    <p>Всего проектов: {{ $stats['total'] }}</p>
    <p>Активных: {{ $stats['active'] }}</p>

    <x-slot:footer>
        Обновлено: {{ now()->format('H:i') }}
    </x-slot:footer>
</x-card>
```

### Named Slots

```blade
{{-- components/modal.blade.php --}}
@props(['title' => '', 'size' => 'md', 'id' => 'modal'])

<div class="modal fade" id="{{ $id }}" tabindex="-1">
    <div class="modal-dialog modal-{{ $size }}">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                {{ $slot }}
            </div>
            @if(isset($footer))
                <div class="modal-footer">
                    {{ $footer }}
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Использование --}}
<x-modal title="Создать проект" id="createProjectModal">
    <form action="/projects" method="POST">
        @csrf
        <x-input name="title" label="Название" />
        <x-textarea name="description" label="Описание" />

        <x-slot:footer>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
            <button type="submit" class="btn btn-primary">Создать</button>
        </x-slot:footer>
    </form>
</x-modal>
```

### Анонимные vs Классовые компоненты

| Анонимные | Классовые |
|-----------|-----------|
| Blade-файл в `components/` | PHP-класс + Blade-файл |
| Нет логики | Есть логика (конструктор, методы) |
| @props для данных | public properties |
| Простые UI-элементы | Сложные с бизнес-логикой |

### Dynamic Components

```blade
{{-- Рендерит компонент по имени --}}
<x-dynamic-component :component="$componentName" :data="$data" />
```
COURSE_DATA,
        ],
        [
            'title' => '11.3 Blade: формы, авторизация, коллекции',
            'slug' => 'laravel-11-3-blade-forms',
            'type' => 'text',
            'sort_order' => 33,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Blade: формы, авторизация, коллекции

### Формы и CSRF

```blade
{{-- Всегда добавляйте @csrf к POST формам! --}}
<form method="POST" action="{{ route('projects.store') }}">
    @csrf

    {{-- SPOOFING методов --}}
    @method('PUT')  {{-- Для PUT/PATCH/DELETE --}}

    <x-input name="title" label="Название" :value="old('title')" />
    <x-textarea name="description" label="Описание" />

    <button type="submit" class="btn btn-primary">Сохранить</button>
</form>

{{-- Старые значения (old) --}}
<input name="email" value="{{ old('email', $user->email ?? '') }}" />

{{-- Ошибки валидации --}}
@error('email')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

{{-- Все ошибки --}}
@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
```

### Авторизация в Blade

```blade
@auth
    <p>Добро пожаловать, {{ Auth::user()->name }}!</p>
@endauth

@guest
    <a href="/login">Войти</a>
    <a href="/register">Регистрация</a>
@endguest

@can('create', App\Models\Project::class)
    <a href="{{ route('projects.create') }}">Создать проект</a>
@endcan

@cannot('create', App\Models\Project::class)
    <p>Только заказчики могут создавать проекты</p>
@endcannot

@canany(['create', 'update'], $project)
    <button>Редактировать</button>
@endcanany

{{-- Проверка роли (кастомный @dirctive) --}}
@role('admin')
    <a href="/admin">Админ-панель</a>
@endrole
```

### Кастомные директивы

```php
// AppServiceProvider::boot()
Blade::directive('money', function (string $amount) {
    return "<?php echo '₽' . number_format($amount, 2, ',', ' '); ?>";
});

Blade::if('admin', function () {
    return auth()->check() && auth()->user()->isAdmin();
});

// Использование
@money($project->budget_min)  {{-- ₽50 000,00 --}}
@admin
    <a href="/admin">Админка</a>
@endadmin
```

### Форматирование дат

```blade
{{-- Carbon --}}
{{ $project->created_at->format('d.m.Y H:i') }}
{{ $project->created_at->diffForHumans() }} {{-- 3 дня назад --}}
{{ $project->created_at->isoFormat('D MMMM YYYY') }} {{-- 15 марта 2024 --}}
```

### Работа с коллекциями

```blade
@foreach ($projects->groupBy('status') as $status => $grouped)
    <h3>{{ $status }} ({{ $grouped->count() }})</h3>
    @foreach ($grouped as $project)
        <div>{{ $project->title }}</div>
    @endforeach
@endforeach
```
COURSE_DATA,
        ],
        [
            'title' => '11.4 Blade: Performance, Cache, Lazy Loading',
            'slug' => 'laravel-11-4-blade-performance',
            'type' => 'text',
            'sort_order' => 34,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Blade: Performance, Cache, Lazy Loading

### Кэширование Blade

```bash
# Кэширование всех шаблонов для продакшена
php artisan view:cache

# Очистка кэша
php artisan view:clear
```

### Lazy Loading компонентов (Laravel 11+)

```blade
{{-- Компонент загружается асинхронно через AJAX --}}
<x-loading :component="'profile.stats'" :args="['user' => $user->id]" />

{{-- В фоне после загрузки страницы --}}
@defer
    <x-slow-component :data="$heavyData" />
@endefer
```

### Fragment (только часть страницы)

```blade
{{-- Обновить только эту секцию при Turbo/HTMX --}}
@fragment('project-list')
    @foreach ($projects as $project)
        <div>{{ $project->title }}</div>
    @endforeach
@endfragment

// В контроллере
return response()->json([
    'html' => view('projects.index')->fragment('project-list')->render(),
]);
```

### Оптимизация foreach

```blade
{{-- ПЛОХО: N+1 запросов --}}
@foreach ($projects as $project)
    <p>{{ $project->user->name }}</p> {{-- Каждый раз запрос! --}}
@endforeach

{{-- ХОРОШО: один запрос --}}
@foreach ($projects as $project)
    <p>{{ $project->user->name }}</p> {{-- Уже загружено --}}
@endforeach

{{-- Используйте @each для больших списков --}}
@each('partials.project-card', $projects, 'project', 'partials.empty')
```

### Service Injection

```blade
{{-- Инжект сервиса напрямую в шаблон --}}
@inject('analytics', 'App\Services\AnalyticsService')

<p>Посещений сегодня: {{ $analytics->todayVisits() }}</p>
```

### Custom If Statements

```php
// AppServiceProvider::boot()
Blade::if('subscribed', function (string $plan = null) {
    $subscribed = auth()->user()?->subscribed();
    return $plan ? $subscribed?->plan === $plan : (bool)$subscribed;
});

// Использование
@subscribed
    <p>Доступ к премиум-контенту</p>
@elsesubscribed('enterprise')
    <p>Доступ к корпоративным функциям</p>
@endif
```
COURSE_DATA,
        ],

        // MODULE 11 QUIZ
        [
            'title' => '📝 Тест: Blade Templates',
            'slug' => 'quiz-laravel-11-blade',
            'type' => 'quiz',
            'sort_order' => 35,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Blade Templates',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой синтаксис для вывода переменной?', 'type' => 'single', 'options' => ['{{ $var }}', '{!! $var !!}', '@$var', '{{{$var}}}'], 'correct_answer' => 0, 'xp' => 5, 'explanation' => '{{ }} экранирует HTML.'],
                    ['question' => 'Что такое @csrf?', 'type' => 'single', 'options' => ['Хеш', 'Токен безопасности формы', 'Кэш', 'Куки'], 'correct_answer' => 1, 'xp' => 10, 'explanation' => 'CSRF-токен для защиты форм.'],
                    ['question' => 'Как проверить авторизацию?', 'type' => 'single', 'options' => ['@auth', '@can', 'Оба', 'Никакой'], 'correct_answer' => 2, 'xp' => 10, 'explanation' => '@auth проверяет вход, @can проверяет права.'],
                    ['question' => 'Что делает @method("PUT")?', 'type' => 'single', 'options' => ['Меняет HTTP метод', 'Добавляет заголовок', 'Создаёт маршрут', 'Кэширует'], 'correct_answer' => 0, 'xp' => 10, 'explanation' => 'Spoofing HTTP-метода для PUT/PATCH/DELETE.'],
                    ['question' => 'Как кэшировать шаблоны?', 'type' => 'single', 'options' => ['view:cache', 'blade:cache', 'template:cache', 'cache:views'], 'correct_answer' => 0, 'xp' => 10, 'explanation' => 'php artisan view:cache кэширует все Blade-шаблоны.'],
                    ['question' => 'Что такое @push?', 'type' => 'single', 'options' => ['Добавляет в стек', 'Отправляет данные', 'Создаёт массив', 'Очищает буфер'], 'correct_answer' => 0, 'xp' => 10, 'explanation' => '@push добавляет контент в стек, @stack выводит.'],
                    ['question' => 'Как передать данные в компонент?', 'type' => 'single', 'options' => ['Через props', 'Через array', 'Через session', 'Через global'], 'correct_answer' => 0, 'xp' => 10, 'explanation' => 'Атрибуты компонента — props.'],
                    ['question' => 'Что делает @forelse?', 'type' => 'single', 'options' => ['foreach с @empty', 'То же что for', 'Бесконечный цикл', 'Цикл с условием'], 'correct_answer' => 0, 'xp' => 10, 'explanation' => '@forelse = @foreach с обработкой пустого массива.'],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 12: ФАЙЛЫ, STORAGE, MAIL (4 lessons) =====================
        [
            'title' => '12.1 File Storage: Local, S3, DigitalOcean',
            'slug' => 'laravel-12-1-storage',
            'type' => 'text',
            'sort_order' => 36,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## File Storage: Local, S3, DigitalOcean

### Конфигурация filesystems.php

```php
// config/filesystems.php
'disks' => [
    'local' => [
        'driver' => 'local',
        'root' => storage_path('app/private'),
        'serve' => true,
    ],

    'public' => [
        'driver' => 'local',
        'root' => storage_path('app/public'),
        'url' => env('APP_URL') . '/storage',
        'visibility' => 'public',
    ],

    's3' => [
        'driver' => 's3',
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION'),
        'bucket' => env('AWS_BUCKET'),
        'url' => env('AWS_URL'),
        'endpoint' => env('AWS_ENDPOINT'),
        'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
    ],

    // DigitalOcean Spaces (S3-совместимый)
    'do_spaces' => [
        'driver' => 's3',
        'key' => env('DO_SPACES_KEY'),
        'secret' => env('DO_SPACES_SECRET'),
        'region' => env('DO_SPACES_REGION', 'fra1'),
        'bucket' => env('DO_SPACES_BUCKET'),
        'endpoint' => env('DO_SPACES_ENDPOINT', 'https://fra1.digitaloceanspaces.com'),
    ],
],
```

### Загрузка файлов

```php
// UploadAvatarRequest.php
public function rules(): array
{
    return [
        'avatar' => [
            'required',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048', // 2MB
            'dimensions:min_width=100,min_height=100,max_width=2000,max_height=2000',
        ],
        'document' => [
            'file',
            'mimes:pdf,doc,docx',
            'max:10240', // 10MB
        ],
    ];
}

// ProfileController.php
public function updateAvatar(UploadAvatarRequest $request)
{
    $user = $request->user();

    // Удаляем старый аватар
    if ($user->avatar) {
        Storage::disk('public')->delete($user->avatar);
    }

    // Сохраняем новый
    $path = $request->file('avatar')->store('avatars/' . $user->id, 'public');

    // Или с кастомным именем
    $path = $request->file('avatar')->storeAs(
        'avatars/' . $user->id,
        'avatar.' . $request->file('avatar')->extension(),
        'public'
    );

    $user->update(['avatar' => $path]);

    return back()->with('success', 'Аватар обновлён!');
}
```

### Storage методы

```php
use Illuminate\Support\Facades\Storage;

// Запись
Storage::disk('s3')->put('file.txt', 'Contents');
Storage::disk('s3')->put('file.txt', $resource);
Storage::disk('public')->putFileAs('photos', $request->file('photo'), 'name.jpg');

// Чтение
$contents = Storage::get('file.txt');
$exists = Storage::exists('file.txt');
$url = Storage::url('file.txt');
$temporaryUrl = Storage::temporaryUrl('file.pdf', now()->addMinutes(5));

// Метаданные
$size = Storage::size('file.txt');        // bytes
$mime = Storage::mimeType('file.txt');    // mime type
$path = Storage::path('file.txt');        // полный путь

// Список
$files = Storage::files('photos');         // только файлы
$all = Storage::allFiles('photos');        // все файлы рекурсивно
$directories = Storage::directories('photos');

// Удаление
Storage::delete('file.txt');
Storage::delete(['file1.txt', 'file2.txt']);
Storage::deleteDirectory('old-photos');
```

### URL и Visibility

```php
// Публичные файлы
$url = Storage::disk('public')->url('avatars/user-1.jpg');
// http://localhost:8000/storage/avatars/user-1.jpg

// Приватные файлы (временные ссылки)
$url = Storage::disk('s3')->temporaryUrl(
    'invoices/invoice-123.pdf',
    now()->addHours(24)
);

// Visibility (только для S3 и адаптеров, поддерживающих ACL)
Storage::disk('s3')->setVisibility('file.txt', 'public');
$visibility = Storage::disk('s3')->getVisibility('file.txt');
```

### Image Manipulation (Intervention)

```bash
composer require intervention/image-laravel
```

```php
use Intervention\Image\Laravel\Facades\Image;

$image = Image::read($request->file('photo'));

// Ресайз
$image->resize(300, 300);
$image->resize(null, 300, function ($c) { $c->aspectRatio(); });
$image->cover(300, 300); // обрезка с центрированием

// Водяной знак
$image->place(public_path('watermark.png'), 'bottom-right', 10, 10);

// Фильтры
$image->brightness(10);
$image->contrast(5);
$image->greyscale();
$image->blur(5);

// Сохранение
$image->save(storage_path('app/public/photos/photo.jpg'));
$image->save(storage_path('app/public/photos/photo.webp')); // Конвертация в WebP
```

### Реальный пример: загрузка аватара с ресайзом

```php
class AvatarService
{
    public function upload(User $user, UploadedFile $file): string
    {
        // 1. Удаляем старый аватар
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        // 2. Ресайз до 200x200
        $image = Image::read($file);
        $image->cover(200, 200);

        // 3. Сохраняем в WebP
        $path = "avatars/{$user->id}/avatar.webp";
        Storage::disk('public')->put($path, $image->encodeByExtension('webp', quality: 80));

        return $path;
    }
}
```
COURSE_DATA,
        ],
        [
            'title' => '12.2 Mail: Markdown, Mailable, Queues',
            'slug' => 'laravel-12-2-mail',
            'type' => 'text',
            'sort_order' => 37,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Mail: Markdown, Mailable, Queues

### Создание Mailable

```bash
php artisan make:mail ProjectCreated --markdown=emails.project-created
php artisan make:mail InvoicePaid
```

```php
// app/Mail/ProjectCreated.php
class ProjectCreated extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Project $project,
        public User $user,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Новый проект создан: ' . $this->project->title,
            from: new Address(config('mail.from.address'), config('mail.from.name')),
            replyTo: [new Address($this->user->email, $this->user->name)],
            tags: ['project-created'],
            metadata: ['project_id' => (string) $this->project->id],
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.project-created',
            with: [
                'project' => $this->project,
                'user' => $this->user,
                'url' => route('projects.show', $this->project),
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
```

### Markdown-шаблон

```blade
{{-- resources/views/emails/project-created.blade.php --}}
<x-mail::message>
# Здравствуйте, {{ $user->name }}!

Ваш проект **{{ $project->title }}** успешно создан.

<x-mail::panel>
**Бюджет:** ₽{{ number_format($project->budget_min, 2) }} — ₽{{ number_format($project->budget_max, 2) }}
**Статус:** {{ ucfirst($project->status) }}
**Дедлайн:** {{ $project->deadline_days }} дней
</x-mail::panel>

<x-mail::button :url="$url" color="primary">
    Посмотреть проект
</x-mail::button>

Спасибо, что пользуетесь нашей платформой!<br>
{{ config('app.name') }}

<x-mail::subcopy>
    Если кнопка не работает, скопируйте ссылку: {{ $url }}
</x-mail::subcopy>
</x-mail::message>
```

### Отправка

```php
// Просто
Mail::to($user)->send(new ProjectCreated($project, $user));

// В очередь (рекомендуется!)
Mail::to($user)->queue(new ProjectCreated($project, $user));

// С задержкой
Mail::to($user)->later(now()->addMinutes(10), new ProjectCreated($project, $user));

// Множественная отправка
Mail::to($request->user())
    ->cc($admins)
    ->bcc($manager)
    ->queue(new ProjectCreated($project, $user));
```

### Mail Templates

```blade
{{-- Логотип, цвета из config/mail.php --}}
<x-mail::layout>
    {{-- Header --}}
    <x-slot:header>
        <x-mail::header :url="config('app.url')">
            {{ config('app.name') }}
        </x-mail::header>
    </x-slot:header>

    {{-- Body --}}
    {{ $slot }}

    {{-- Footer --}}
    <x-slot:footer>
        <x-mail::footer>
            © {{ date('Y') }} {{ config('app.name') }}. Все права защищены.
        </x-mail::footer>
    </x-slot:footer>
</x-mail::layout>
```

### Локальное тестирование Mail

```env
# .env для разработки — письма в лог
MAIL_MAILER=log

# Или в Mailtrap (реальный просмотр)
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
```
COURSE_DATA,
        ],

        // ===================== MODULE 5: WEBSOCKETS — EXPANDED (now 4 lessons) =====================
        [
            'title' => '5.2 Reverb: установка и конфигурация',
            'slug' => 'laravel-5-2-reverb-setup',
            'type' => 'text',
            'sort_order' => 15,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Reverb: установка и конфигурация

### Установка Laravel Reverb

```bash
# Установка пакета
composer require laravel/reverb

# Публикация конфигурации и миграции
php artisan reverb:install
php artisan migrate

# Запуск WebSocket сервера
php artisan reverb:start

# Запуск с детальным логированием
php artisan reverb:start --debug
```

### Настройка .env

```env
# Включение Broadcasting
BROADCAST_DRIVER=reverb

# Reverb конфигурация
REVERB_APP_ID=my-app-id
REVERB_APP_KEY=my-app-key
REVERB_APP_SECRET=my-app-secret
REVERB_HOST="localhost"
REVERB_PORT=8080
REVERB_SCHEME=http

# Для прода - HTTPS и WSS
REVERB_SCHEME=https
REVERB_PORT=443
```

### Laravel Echo (JavaScript клиент)

```bash
npm install laravel-echo pusher-js
```

```javascript
// resources/js/echo.js
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: import.meta.env.VITE_REVERB_PORT,
    wssPort: import.meta.env.VITE_REVERB_PORT,
    forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
    enabledTransports: ['ws', 'wss'],
});
```

### Channels и Events

Создаём каналы в `routes/channels.php`:

```php
// routes/channels.php
use App\Models\User;

// Публичный канал (все могут слушать)
Broadcast::channel('projects', function () {
    return true;
});

// Приватный канал (только авторизованные)
Broadcast::channel('projects.{projectId}', function (User $user, int $projectId) {
    return $user->projects()->where('id', $projectId)->exists();
});

// Presence канал (видно кто онлайн)
Broadcast::channel('chat.{roomId}', function (User $user, int $roomId) {
    if ($user->canJoinRoom($roomId)) {
        return ['id' => $user->id, 'name' => $user->name, 'avatar' => $user->avatar_url];
    }
});
```

### Проверка подключения

```javascript
// Подписка на канал
Echo.channel('projects')
    .listen('.ProjectCreated', (e) => {
        console.log('Новый проект:', e.project);
        // Добавить проект в список
    });

// Приватный канал
Echo.private(`projects.${projectId}`)
    .listen('.ProjectUpdated', (e) => {
        console.log('Проект обновлён:', e.project);
        // Обновить карточку проекта
    })
    .notification((notification) => {
        console.log('Уведомление:', notification);
        // Показать toast
    });
```
COURSE_DATA,
        ],

        // ===================== MODULE 6: ПЛАТЕЖИ — EXPANDED (now 3 lessons) =====================
        [
            'title' => '6.2 Cashier: подписки и биллинг',
            'slug' => 'laravel-6-2-cashier',
            'type' => 'text',
            'sort_order' => 16,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Cashier: подписки и биллинг

### Установка Laravel Cashier

```bash
composer require laravel/cashier
php artisan vendor:publish --tag="cashier-migrations"
php artisan migrate
php artisan vendor:publish --tag="cashier-config"
```

### Конфигурация Stripe

```env
STRIPE_KEY=pk_test_XXXXXXXXXXXXX
STRIPE_SECRET=sk_test_XXXXXXXXXXXXX
CASHIER_CURRENCY=usd
CASHIER_LOGGER=stack
```

### Модель Billable

```php
use Laravel\Cashier\Billable;

class User extends Authenticatable
{
    use Billable;
}

// Создание подписки
$user->newSubscription('default', 'price_monthly')
    ->trialDays(7)
    ->create($paymentMethod);

// Проверка
if ($user->subscribed('default')) { }
if ($user->onTrial()) { }
if ($user->cancelled()) { }

// Смена плана
$user->subscription('default')->swap('price_yearly');

// Отмена
$user->subscription('default')->cancel();
```

### Вебхуки Stripe

```bash
php artisan make:job HandleStripeWebhook
```

```php
// routes/web.php (без CSRF!)
Route::post('/stripe/webhook', function (Request $request) {
    $event = \Stripe\Webhook::constructEvent(
        $request->getContent(),
        $request->header('Stripe-Signature'),
        config('services.stripe.webhook_secret')
    );

    dispatch(new HandleStripeWebhook($event));
    return response()->json(['received' => true]);
})->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
```

### Инвойсы

```php
// Список инвойсов
$invoices = $user->invoices();

// Скачать PDF
return $user->downloadInvoice($invoice->id, [
    'vendor' => 'Freelance Platform',
    'product' => 'Premium Subscription',
]);
```
COURSE_DATA,
        ],
        [
            'title' => '6.3 PayPal и другие платежные шлюзы',
            'slug' => 'laravel-6-3-paypal',
            'type' => 'text',
            'sort_order' => 17,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## PayPal и другие платежные шлюзы

### PayPal REST API

```bash
composer require paypal/rest-api-sdk-php
```

```php
use PayPal\Api\Amount;
use PayPal\Api\Payer;
use PayPal\Api\Payment;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Transaction;
use PayPal\Rest\ApiContext;

class PayPalService
{
    private ApiContext $apiContext;

    public function __construct()
    {
        $this->apiContext = new ApiContext(
            new \PayPal\Auth\OAuthTokenCredential(
                config('services.paypal.client_id'),
                config('services.paypal.secret')
            )
        );
        $this->apiContext->setConfig([
            'mode' => env('PAYPAL_MODE', 'sandbox'),
        ]);
    }

    public function createPayment(float $amount, string $currency = 'USD'): Payment
    {
        $payer = new Payer();
        $payer->setPaymentMethod('paypal');

        $amountObj = new Amount();
        $amountObj->setTotal($amount);
        $amountObj->setCurrency($currency);

        $transaction = new Transaction();
        $transaction->setAmount($amountObj);
        $transaction->setDescription('Payment for services');

        $redirectUrls = new RedirectUrls();
        $redirectUrls->setReturnUrl(route('payment.success'))
                     ->setCancelUrl(route('payment.cancel'));

        $payment = new Payment();
        $payment->setIntent('sale')
                ->setPayer($payer)
                ->setTransactions([$transaction])
                ->setRedirectUrls($redirectUrls);

        return $payment->create($this->apiContext);
    }
}

// В контроллере
public function payWithPayPal(Project $project)
{
    $payment = $this->payPalService->createPayment($project->budget_max);
    return redirect($payment->getApprovalLink());
}

public function success(Request $request)
{
    $paymentId = $request->paymentId;
    $payerId = $request->PayerID;

    $payment = Payment::get($paymentId, $this->apiContext);
    $execution = new \PayPal\Api\PaymentExecution();
    $execution->setPayerId($payerId);

    $result = $payment->execute($execution, $this->apiContext);
    // Сохраняем в БД
}
```

### Универсальный Payment Gateway

```php
interface PaymentGateway
{
    public function charge(float $amount, array $options = []): PaymentResult;
    public function refund(string $transactionId): PaymentResult;
    public function status(string $transactionId): string;
}

class StripeGateway implements PaymentGateway { ... }
class PayPalGateway implements PaymentGateway { ... }
class YooKassaGateway implements PaymentGateway { ... }

class PaymentManager
{
    public function __construct(
        private array $gateways = []
    ) {}

    public function gateway(?string $name = null): PaymentGateway
    {
        $name ??= config('payment.default');
        return $this->gateways[$name] ?? throw new \RuntimeException("Gateway {$name} not found");
    }

    public function charge(string $gateway, float $amount, array $options = []): PaymentResult
    {
        return $this->gateway($gateway)->charge($amount, $options);
    }
}
```
COURSE_DATA,
        ],

        // MODULE 6 QUIZ
        [
            'title' => '📝 Тест: Платежи и биллинг',
            'slug' => 'quiz-laravel-6-payments',
            'type' => 'quiz',
            'sort_order' => 18,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Платежи и биллинг',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой пакет для Stripe в Laravel?', 'type' => 'single', 'options' => ['laravel/stripe', 'laravel/cashier', 'laravel/billing', 'stripe/stripe'], 'correct_answer' => 1, 'xp' => 10, 'explanation' => 'Laravel Cashier — официальный пакет для Stripe и Paddle.'],
                    ['question' => 'Что добавляет трейт Billable?', 'type' => 'single', 'options' => ['Логирование', 'Подписки и платежи', 'Авторизацию', 'Кэширование'], 'correct_answer' => 1, 'xp' => 10, 'explanation' => 'Billable добавляет методы для подписок и платежей.'],
                    ['question' => 'Как отменить подписку?', 'type' => 'single', 'options' => ['$user->cancel()', '$user->subscription()->cancel()', '$user->unsubscribe()', 'Subscription::cancel()'], 'correct_answer' => 1, 'xp' => 10, 'explanation' => 'subscription()->cancel() отменяет подписку.'],
                    ['question' => 'Что такое вебхук?', 'type' => 'single', 'options' => ['URL для тестов', 'HTTP-уведомление от платежного шлюза', 'Метод API', 'Форма оплаты'], 'correct_answer' => 1, 'xp' => 10, 'explanation' => 'Вебхуки — HTTP-уведомления от Stripe/PayPal о событиях.'],
                    ['question' => 'Какой метод для пробного периода?', 'type' => 'single', 'options' => ['trialDays()', 'trial()', 'freeDays()', 'testPeriod()'], 'correct_answer' => 0, 'xp' => 10, 'explanation' => 'trialDays(7) добавляет 7 дней бесплатного периода.'],
                    ['question' => 'InvoiceDownload возвращает?', 'type' => 'single', 'options' => ['PDF', 'HTML', 'JSON', 'XML'], 'correct_answer' => 0, 'xp' => 10, 'explanation' => 'downloadInvoice() возвращает PDF для скачивания.'],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 7: ОЧЕРЕДИ — EXPANDED (now 4 lessons) =====================
        [
            'title' => '7.2 Job Middleware, Batching, Chains',
            'slug' => 'laravel-7-2-job-advanced',
            'type' => 'text',
            'sort_order' => 19,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Job Middleware, Batching, Chains

### Job Middleware

Job middleware позволяет выполнять логику до/после обработки job.

```php
// app/Jobs/Middleware/RateLimited.php
class RateLimited
{
    public function handle(ShouldQueue $job, Closure $next): void
    {
        Redis::throttle('key')
            ->allow(10)
            ->every(60)
            ->then(function () use ($job, $next) {
                $next($job);
            }, function () use ($job) {
                $job->release(10); // повтор через 10 секунд
            });
    }
}

// app/Jobs/ProcessPayment.php
class ProcessPayment implements ShouldQueue
{
    public function middleware(): array
    {
        return [
            new RateLimited,
            new WithoutOverlapping('payment-' . $this->payment->id),
        ];
    }
}
```

### Job Batching (пакетная обработка)

Позволяет запустить группу job и отслеживать их выполнение.

```bash
php artisan make:job ProcessFile
php artisan make:batch ProcessFilesBatch
```

```php
use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\Bus;

// Создание батча
$batch = Bus::batch([
    new ProcessFile($file1),
    new ProcessFile($file2),
    new ProcessFile($file3),
])->then(function (Batch $batch) {
    // Все job выполнены успешно
    Notification::send($user, new FilesProcessed);
})->catch(function (Batch $batch, Throwable $e) {
    // Ошибка в одном из job
    Log::error('Batch failed', ['error' => $e->getMessage()]);
})->finally(function (Batch $batch) {
    // Выполняется в любом случае
    Cache::forget('processing_status');
})->dispatch();

// Добавление job в существующий батч
$batch->add(new ProcessFile($file4));

// Отслеживание прогресса (для UI)
$batch = Bus::findBatch($batchId);
echo $batch->progress(); // процент выполнения
echo $batch->totalJobs; // всего job
echo $batch->pendingJobs; // ожидают
echo $batch->failedJobs; // ошибки
```

### Job Chains (цепочки)

Job выполняются последовательно — следующий стартует после завершения предыдущего.

```php
// Последовательное выполнение
ProcessPayment::withChain([
    new SendInvoice($order),
    new UpdateInventory($order),
    new NotifyCustomer($order),
])->dispatch($order);

// Если ProcessPayment упадёт, цепочка прервётся
```

### Rate Limiting Job

```php
class ProcessWebhook implements ShouldQueue
{
    public function handle(): void
    {
        // Ограничение: не более 10 запросов в минуту
        Redis::throttle('webhook-' . $this->provider)
            ->allow(10)
            ->every(60)
            ->block(5) // ждать до 5 секунд
            ->then(function () {
                // Выполняем HTTP запрос
            }, function () {
                $this->release(30); // через 30 секунд
            });
    }
}
```

### Job Events

```php
// AppServiceProvider::boot()
Queue::before(function (JobProcessing $event) {
    Log::info('Job started', ['job' => $event->job->resolveName()]);
});

Queue::after(function (JobProcessed $event) {
    Log::info('Job completed', ['job' => $event->job->resolveName()]);
});

Queue::failing(function (JobFailed $event) {
    Log::error('Job failed', [
        'job' => $event->job->resolveName(),
        'error' => $event->exception->getMessage(),
    ]);
    // Отправить в Sentry
    app('sentry')->captureException($event->exception);
});
```
COURSE_DATA,
        ],
        [
            'title' => '7.3 Horizon: продвинутый мониторинг',
            'slug' => 'laravel-7-3-horizon',
            'type' => 'text',
            'sort_order' => 20,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Horizon: продвинутый мониторинг

### Установка

```bash
composer require laravel/horizon
php artisan horizon:install
php artisan migrate
```

### Конфигурация horizon.php

```php
// config/horizon.php
'environments' => [
    'production' => [
        'supervisor-1' => [
            'connection' => 'redis',
            'queue' => ['high', 'default', 'low'],
            'balance' => 'auto',
            'autoScalingStrategy' => 'time',
            'minProcesses' => 3,
            'maxProcesses' => 20,
            'balanceMaxShift' => 2,
            'tries' => 3,
            'timeout' => 60,
        ],
    ],
    'local' => [
        'supervisor-1' => [
            'connection' => 'redis',
            'queue' => ['high', 'default', 'low'],
            'balance' => 'simple',
            'processes' => 3,
            'tries' => 3,
        ],
    ],
],
```

### Запуск

```bash
# Запуск Horizon
php artisan horizon

# Пауза (при деплое)
php artisan horizon:pause
php artisan horizon:continue

# Очистка неудачных job
php artisan horizon:clear

# Статус
php artisan horizon:status
```

### Дашборд

Horizon предоставляет дашборд по адресу `/horizon`:
- Jobs по статусам (completed, failed, pending)
- Количество процессов
- Время выполнения
- Графики нагрузки
- Retry failed jobs

```php
// app/Providers/HorizonServiceProvider.php
protected function gate(): void
{
    Gate::define('viewHorizon', function ($user) {
        return in_array($user->email, [
            'admin@example.com',
        ]);
    });
}
```

### Notifications

```php
// config/horizon.php
'notifications' => [
    'email' => env('HORIZON_NOTIFICATIONS_EMAIL', 'admin@example.com'),
    'slack_webhook_url' => env('HORIZON_NOTIFICATIONS_SLACK_WEBHOOK'),
],
```

### Tags

```php
class ProcessOrder implements ShouldQueue
{
    public function tags(): array
    {
        return [
            'order:' . $this->order->id,
            'user:' . $this->order->user_id,
        ];
    }
}
// В Horizon можно фильтровать по тегам
```
COURSE_DATA,
        ],

        // ===================== MODULE 8: ТЕСТИРОВАНИЕ — EXPANDED (now 3 lessons) =====================
        [
            'title' => '8.2 Pest: современный тест-фреймворк',
            'slug' => 'laravel-8-2-pest',
            'type' => 'text',
            'sort_order' => 21,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Pest: современный тест-фреймворк

### Установка

```bash
composer require pestphp/pest --dev
php artisan pest:install
./vendor/bin/pest
```

### Синтаксис vs PHPUnit

| PHPUnit | Pest |
|---------|------|
| `public function test_it_works()` | `it('works', fn() => ...)` |
| `$this->assertTrue($condition)` | `expect($value)->toBeTrue()` |
| `@group slow` | `->group('slow')` |
| PHP-классы | Глобальные функции |

```php
// tests/Pest.php — глобальная конфигурация
uses(Tests\TestCase::class)
    ->in('Feature');

uses(Tests\TestCase::class)
    ->in('Unit');

// helpers
expect()->extend('toBeValidEmail', function () {
    return $this->toMatch('/^[\w.-]+@[\w.-]+\.\w{2,}$/');
});
```

### Feature-тесты с Pest

```php
// tests/Feature/ProjectsTest.php
use function Pest\Laravel\{get, post, actingAs, assertDatabaseHas};

beforeEach(function () {
    $this->user = User::factory()->create();
    actingAs($this->user);
});

it('can list projects', function () {
    Project::factory()->count(3)->create();

    get('/api/projects')
        ->assertOk()
        ->assertJsonCount(3, 'data');
});

it('can create a project as client', function () {
    $user = User::factory()->create(['role' => 'client']);
    actingAs($user);

    $response = post('/api/projects', [
        'title' => 'Test Project',
        'description' => 'Test description',
        'budget_min' => 1000,
        'budget_max' => 5000,
    ]);

    $response->assertCreated();
    assertDatabaseHas('projects', ['title' => 'Test Project']);
});

it('cannot create project as freelancer', function () {
    $user = User::factory()->create(['role' => 'freelancer']);
    actingAs($user);

    post('/api/projects', [...])->assertForbidden();
});

it('validates required fields', function () {
    post('/api/projects', [])->assertSessionHasErrors(['title', 'description']);
})->group('validation');
```

### Datasets (Data Providers)

```php
dataset('statuses', [
    'draft', 'open', 'in_progress', 'completed', 'cancelled'
]);

it('can filter projects by @status', function ($status) {
    Project::factory()->count(5)->create(['status' => $status]);

    get('/api/projects?status=' . $status)
        ->assertOk()
        ->assertJsonCount(5, 'data');
})->with('statuses');
```

### Higher Order Testing

```php
it('has projects', function () {
    $user = User::factory()
        ->hasProjects(3)
        ->create();

    expect($user->projects)
        ->toHaveCount(3)
        ->each->toBeInstanceOf(Project::class);
});
```

### Coverage

```bash
./vendor/bin/pest --coverage           # текстовый отчёт
./vendor/bin/pest --coverage-html=coverage  # HTML отчёт
./vendor/bin/pest --parallel           # параллельное выполнение
./vendor/bin/pest --filter=Project     # только Project тесты
./vendor/bin/pest --retry              # перезапуск упавших
```
COURSE_DATA,
        ],

        // MODULE 8 QUIZ
        [
            'title' => '📝 Тест: Тестирование',
            'slug' => 'quiz-laravel-8-testing',
            'type' => 'quiz',
            'sort_order' => 22,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Тестирование',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой синтаксис у Pest?', 'type' => 'single', 'options' => ['class extends', 'it() / test()', 'function test', 'describe()'], 'correct_answer' => 1, 'xp' => 10, 'explanation' => 'Pest использует it() и test() функции.'],
                    ['question' => 'Что такое Factory?', 'type' => 'single', 'options' => ['Генератор тестовых данных', 'Фабрика запросов', 'Шаблон', 'Миграция'], 'correct_answer' => 0, 'xp' => 10, 'explanation' => 'Factory генерирует тестовые модели.'],
                    ['question' => 'Как обновить БД перед тестами?', 'type' => 'single', 'options' => ['RefreshDatabase', 'MigrateFresh', 'ResetDB', 'ClearDatabase'], 'correct_answer' => 0, 'xp' => 10, 'explanation' => 'RefreshDatabase трейт обновляет БД перед каждым тестом.'],
                    ['question' => 'Как проверить JSON ответ?', 'type' => 'single', 'options' => ['assertJson()', 'checkJson()', 'validateJson()', 'testJson()'], 'correct_answer' => 0, 'xp' => 10, 'explanation' => 'assertJson проверяет JSON в ответе.'],
                    ['question' => 'Что делает --parallel?', 'type' => 'single', 'options' => ['Последовательное выполнение', 'Параллельное выполнение тестов', 'Фильтрацию', 'Покрытие кода'], 'correct_answer' => 1, 'xp' => 10, 'explanation' => '--parallel запускает тесты параллельно для скорости.'],
                    ['question' => 'Dataset в Pest это?', 'type' => 'single', 'options' => ['Массив данных', 'Data Provider', 'Набор данных для теста', 'База тестов'], 'correct_answer' => 2, 'xp' => 10, 'explanation' => 'Dataset — набор данных, который передаётся в test.'],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 9: DEPLOYMENT — EXPANDED (now 4 lessons) =====================
        [
            'title' => '9.2 Laravel Forge: управление серверами',
            'slug' => 'laravel-9-2-forge',
            'type' => 'text',
            'sort_order' => 23,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Laravel Forge: управление серверами

### Что такое Laravel Forge

Laravel Forge — сервис для управления серверами (DigitalOcean, AWS, Linode, Vultr, Hetzner).

### Возможности Forge

- 🔧 Автоматическая установка PHP, Nginx, MySQL, Redis
- 🔒 Бесплатные SSL-сертификаты (Let's Encrypt)
- 🚀 Деплой одной кнопкой из GitHub/GitLab/Bitbucket
- ⏰ Задачи по расписанию
- 🔄 Worker-демоны для очередей
- 📊 Мониторинг сервера
- 🔌 API для интеграций

### Настройка деплоя через Forge

```bash
# 1. Создаём сервер в Forge
# 2. Подключаем репозиторий
# 3. Настраиваем deploy script
```

```bash
# deploy script на Forge
cd /home/forge/example.com
git pull origin main

# Установка зависимостей
composer install --no-dev --optimize-autoloader

# Миграции
php artisan migrate --force

# Кэширование
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Фронтенд
npm install && npm run build

# Перезапуск очередей
php artisan horizon:terminate
```

### Deploy Hooks

```bash
# GitHub Webhook в Forge
# При пуше в main → автоматический деплой
```

### Laravel Envoyer

Envoyer — zero-downtime деплой от Laravel.

```bash
# Каждый деплой создаёт новую папку
# Простое переключение симлинка

/sites/example.com/
├── current → releases/20240315_120000  # symlink
├── releases/
│   ├── 20240315_120000/                # текущий
│   └── 20240314_100000/                # предыдущий
└── storage/
```

### Laravel Vapor (Serverless)

Vapor — serverless деплой на AWS Lambda.

```bash
composer require laravel/vapor-core
php artisan vapor:deploy
```

| Forge | Vapor |
|-------|-------|
| VPS | Serverless (AWS Lambda) |
| Фиксированная цена | Плата за использование |
| Полный контроль | AWS управляет масштабированием |
| Лучше для средних проектов | Лучше для микросервисов |
COURSE_DATA,
        ],

        // ===================== MODULE 10: КАРЬЕРА — EXPANDED (now 3 lessons) =====================
        [
            'title' => '10.2 Топ-100 вопросов на собеседовании',
            'slug' => 'laravel-10-2-interview-questions',
            'type' => 'text',
            'sort_order' => 24,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Топ-100 вопросов на собеседовании

### Уровень: Junior (вопросы 1-30)

**1. Что такое Laravel?**
PHP-фреймворк для веб-разработки, построенный на MVC.

**2. Что такое MVC?**
Model-View-Controller — паттерн разделения данных, представления и логики.

**3. Что такое Eloquent ORM?**
Active Record ORM для работы с БД через PHP-объекты.

**4. Что такое Artisan?**
CLI-инструмент для управления Laravel.

**5. Где хранятся маршруты?**
В routes/web.php (веб) и routes/api.php (API).

**6. Что такое Blade?**
Шаблонизатор Laravel.

**7. Как создать миграцию?**
`php artisan make:migration create_users_table`

**8. Что такое Middleware?**
Фильтры HTTP-запросов.

**9. Что такое CSRF?**
Cross-Site Request Forgery — защита форм.

**10. Как запустить сервер разработки?**
`php artisan serve`

### Уровень: Middle (вопросы 31-60)

**31. Что такое Service Container?**
IOC-контейнер для управления зависимостями (Dependency Injection).

**32. Как работает Service Provider?**
Регистрирует сервисы в контейнере через register() и boot().

**33. Что такое Facade?**
Статический интерфейс к сервисам в контейнере.

**34. В чем разница между hasOne и hasMany?**
hasOne — один к одному, hasMany — один ко многим.

**35. Что такое N+1 проблема?**
Когда каждый вызов отношения Eloquent делает отдельный SQL-запрос.

**36. Как решить N+1?**
Использовать with() для eager loading.

**37. Что такое Scope?**
Повторно используемый запрос в модели.

**38. Что такое Accessor и Mutator?**
Геттеры (get{Name}Attribute) и сеттеры (set{Name}Attribute).

**39. Что такое Policy?**
Класс авторизации для модели.

**40. Что такое Event и Listener?**
Событие и его обработчик для разделения логики.

### Уровень: Senior (вопросы 61-90)

**61. Как работает Octane?**
Загружает приложение в память (Swoole/RoadRunner), обрабатывает запросы без перезагрузки.

**62. Что такое Laravel Reverb?**
WebSocket-сервер от Laravel для real-time приложений.

**63. Как оптимизировать запросы к БД?**
Eager loading, индексы, chunk/cursor, кэширование, select только нужных полей.

**64. Что такое Job Batching?**
Группировка job с отслеживанием прогресса.

**65. Как работает Pipeline?**
Chain of Responsibility — передача объекта через серию классов.

**66. Что такое Laravel Horizon?**
Дашборд для мониторинга и управления очередями.

**67. Как работает Broadcasting?**
Отправка событий клиентам через WebSocket.

**68. Что такое Scout?**
Полнотекстовый поиск (Meilisearch, Algolia).

**69. Что такое Socialite?**
Социальная аутентификация (GitHub, Google, Facebook).

**70. Как работает Cashier?**
Пакет для подписок и биллинга (Stripe, Paddle).

### Практические задания (91-100)

**91. Напиши middleware для логирования запросов**
**92. Создай Artisan команду для очистки старых записей**
**93. Настрой WebSocket для чата**
**94. Реализуй Rate Limiting для API**
**95. Настрой CI/CD через GitHub Actions**
**96. Оптимизируй медленный SQL запрос**
**97. Реализуй многопользовательскую авторизацию (multi-auth)**
**98. Создай API Resource с пагинацией**
**99. Настрой мониторинг через Telescope + Sentry**
**100. Реализуй платёжную систему через Stripe**
COURSE_DATA,
        ],

        // MODULE 10 QUIZ
        [
            'title' => '📝 Тест: Развертывание и карьера',
            'slug' => 'quiz-laravel-10-career',
            'type' => 'quiz',
            'sort_order' => 25,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Развертывание и карьера',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое Laravel Forge?', 'type' => 'single', 'options' => ['IDE', 'Сервис управления серверами', 'Платежный шлюз', 'Поисковый движок'], 'correct_answer' => 1, 'xp' => 10, 'explanation' => 'Forge управляет серверами и деплоем.'],
                    ['question' => 'Как избежать downtime при деплое?', 'type' => 'single', 'options' => ['Envoyer/Vapor', 'Git pull', 'SSH', 'FTP'], 'correct_answer' => 0, 'xp' => 10, 'explanation' => 'Envoyer и Vapor обеспечивают zero-downtime деплой.'],
                    ['question' => 'Что такое N+1 проблема?', 'type' => 'single', 'options' => ['Ошибка в SQL', 'Много запросов при загрузке связей', 'Ошибка подключения', 'Проблема кэша'], 'correct_answer' => 1, 'xp' => 10, 'explanation' => 'N+1 — каждый вызов связи делает отдельный запрос.'],
                    ['question' => 'Что такое eager loading?', 'type' => 'single', 'options' => ['Ленивая загрузка', 'Предзагрузка связей', 'Кэширование', 'Пагинация'], 'correct_answer' => 1, 'xp' => 10, 'explanation' => 'Eager loading с with() загружает связи одним запросом.'],
                    ['question' => 'Сколько вопросов в топ-100?', 'type' => 'single', 'options' => ['50', '100', '200', '500'], 'correct_answer' => 1, 'xp' => 5, 'explanation' => '100 вопросов от Junior до Senior.'],
                    ['question' => 'Что такое Policy?', 'type' => 'single', 'options' => ['Класс авторизации', 'Middleware', 'Модель', 'Запрос'], 'correct_answer' => 0, 'xp' => 10, 'explanation' => 'Policy определяет права доступа к моделям.'],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
    ],
];
