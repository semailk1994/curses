<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 3,
        'title' => 'Yii3 PRO: Полный курс по современному PHP-фреймворку',
        'slug' => 'yii3-pro-polnyj-kurs',
        'description' => 'Максимально подробный курс по Yii3 — самому современному PHP-фреймворку на базе Symfony-компонентов. 12 модулей, 50+ уроков: от установки до продвинутых тем: DI-контейнер, Active Record, REST API, middleware, тестирование, Docker, очереди и деплой.',
        'full_description' => <<<'MARKER'
## О курсе

Yii3 — третья major-версия одного из самых быстрых PHP-фреймворков. Он построен на компонентах Symfony (HttpFoundation, Console, Routing, DependencyInjection), но сохраняет фирменную скорость Yii. Этот курс — самое полное руководство по Yii3 на русском языке.

### Почему Yii3?

| Критерий | Yii3 | Laravel | Symfony |
|----------|------|---------|---------|
| Скорость | Очень высокая | Высокая | Средняя |
| Старт | Быстрый | Быстрый | Медленный |
| Гибкость | Высокая | Средняя | Очень высокая |
| Symfony-компоненты | Да (полная интеграция) | Нет | Это Symfony |
| Active Record | Да (встроенный) | Eloquent | Doctrine (DataMapper) |
|.learning curve | Средняя | Средняя | Высокая |

### Программа курса

#### Модуль 1: Введение в Yii3 и окружение (6 уроков)
- Что такое Yii3 и зачем он нужен
- Установка, Composer, структура проекта
- Конфигурация приложения
- DI-контейнер и Service Locator
- Request Lifecycle в Yii3
- Первое приложение: блог

#### Модуль 2: Роутинг и контроллеры (4 урока)
- Маршрутизация: базовая и продвинутая
- Контроллеры: Base, CRUD, REST
- Middleware и фильтры
- Обработка ошибок и исключения

#### Модуль 3: Модели и Active Record (5 уроков)
- Active Record: основы
- Связи: HAS_ONE, HAS_MANY, BELONGS_TO, MANY_TO_MANY
- Валидация и правила
- Scopes, хуки, события
- Data Mapper vs Active Record

#### Модуль 4: Работа с базой данных (4 урока)
- Query Builder
- Транзакции и миграции
- Сидеры и тестовые данные
- Оптимизация запросов (N+1, eager loading)

#### Модуль 5: Представления и шаблоны (4 урока)
- Шаблонизаторы: PHP-виджеты и Twig
- Виджеты: создание и использование
- Ассеты: AssetBundle, CSS, JS
- Тайлы и темы

#### Модуль 6: Аутентификация и авторизация (4 урока)
- Identity и пользователи
- RBAC: роли и разрешения
- Социальная авторизация
- Двухфакторная аутентификация

#### Модуль 7: REST API (4 урока)
- REST-контроллеры и сериализация
- Аутентификация API (JWT, токены)
- Версионирование API
- Swagger/OpenAPI документация

#### Модуль 8: Тестирование (4 урока)
- Unit-тесты: PHPUnit и Codeception
- Functional тесты
- Тесты API
- Mocking и подмена зависимостей

#### Модуль 9: Продвинутые темы (4 урока)
- Middleware-пайплайн
- События и слушатели (Event Dispatcher)
- Кэширование: файлы, Redis, Memcached
- Очереди и фоновые задачи

#### Модуль 10: Безопасность (3 урока)
- XSS, CSRF, SQL-инъекции в Yii3
- Безопасная загрузка файлов
- Чек-лист безопасности для продакшена

#### Модуль 11: Docker и деплой (3 урока)
- Docker для Yii3-приложения
- CI/CD: GitHub Actions
- Деплой на VPS и облако

#### Модуль 12: Финальный проект (2 урока)
- Архитектура: проектирование приложения
- Реализация: интернет-магазин с нуля

### Для кого этот курс

- PHP-разработчики с базовыми знаниями (переменные, функции, ООП)
- Разработчики Laravel/Symfony, которые хотят изучить Yii3
- Начинающие backend-разработчики
- Те, кто готовит портфолио для трудоустройства

### Чему вы научитесь

- Устанавливать и настраивать Yii3-проект
- Использовать DI-контейнер и Service Locator
- Создавать контроллеры, модели, миграции
- Работать с Active Record и Query Builder
- Создавать REST API
- Реализовывать аутентификацию и авторизацию (RBAC)
- Писать тесты (PHPUnit, Codeception)
- Настроить Docker и CI/CD
- Обеспечивать безопасность приложения
MARKER,
        'level' => 'intermediate',
        'language' => 'ru',
        'price' => 0,
        'subscription_required' => false,
        'duration' => 30000,
        'lessons_count' => 54,
        'featured' => true,
        'featured_image' => '/curses/yii3.webp',
        'status' => 'published',
        'published_at' => 'now',
        'requirements' => json_encode([
            'Знание PHP (переменные, функции, ООП)',
            'Базовое понимание MySQL',
            'Установленный PHP 8.1+',
            'Composer',
            'Текстовый редактор (VS Code / PhpStorm)',
        ], JSON_UNESCAPED_UNICODE),
        'what_you_will_learn' => json_encode([
            'Устанавливать и настраивать Yii3-проект с нуля',
            'Использовать DI-контейнер для управления зависимостями',
            'Создавать маршруты, контроллеры, middleware',
            'Работать с Active Record: связи, валидация, хуки',
            'Использовать Query Builder для сложных запросов',
            'Создавать миграции и сидеры',
            'Работать с шаблонами: PHP-виджеты и Twig',
            'Настроить аутентификацию и RBAC авторизацию',
            'Создавать REST API с JWT-аутентификацией',
            'Писать тесты: Unit, Functional, API',
            'Кэширование, очереди, события',
            'Настроить Docker, CI/CD и деплой',
            'Обеспечивать безопасность: XSS, CSRF, SQL-инъекции',
        ], JSON_UNESCAPED_UNICODE),
        'target_audience' => json_encode([
            'PHP-разработчики с базовыми знаниями ООП',
            'Разработчики Laravel/Symfony, изучающие Yii3',
            'Начинающие backend-разработчики',
            'Те, кто готовит портфолио для трудоустройства',
        ], JSON_UNESCAPED_UNICODE),
        'technologies' => ['php', 'yii', 'mysql', 'docker'],
    ],
    'lessons' => [
        // ===================== MODULE 1: ВВЕДЕНИЕ В YII3 (6 lessons) =====================
        [
            'title' => '1.1 Что такое Yii3 и зачем он нужен',
            'slug' => 'yii3-1-1-chto-takoe-yii3',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'MARKER'
## Что такое Yii3

### ИсторияYii

Yii (Yes It Is!) — высокопроизводительный PHP-фреймворк, созданный Qiang Xue в 2008 году. Yii известен своей скоростью и гибкостью.

| Версия | Год | PHP | Статус |
|--------|-----|-----|--------|
| Yii 1.1 | 2008 | 5.x | Устарел |
| Yii 2.0 | 2014 | 5.4+ | Поддержка до 2024 |
| **Yii 3** | 2023+ | **8.1+** | **Активная разработка** |

### Что нового в Yii3

Yii3 — это **полный редизайн** фреймворка, построенный на Symfony-компонентах:

- **Symfony HttpFoundation** — обработка запросов
- **Symfony Console** — CLI-команды
- **Symfony Routing** — маршрутизация
- **Symfony DependencyInjection** — DI-контейнер
- **Symfony EventDispatcher** — события
- **Symfony Validator** — валидация

### Сравнение с другими фреймворками

```php
// Laravel: элегантный синтаксис
Route::get('/users', [UserController::class, 'index']);

// Symfony: строгая структура
#[Route('/users', name: 'user_index')]
public function index(): Response

// Yii3: скорость + Symfony-компоненты
public function actionIndex(): string
{
    return $this->render('index');
}
```

### Когда использовать Yii3

- **Высоконагруженные проекты** — Yii традиционно быстрее Laravel
- **CRM, ERP, CMS** —Yii традиционно хорош для систем администрирования
- **Корпоративные приложения** — стабильность и предсказуемость
- **Миграция с Yii2** —Yii3 — логичный следующий шаг

### Ключевые выводы
- Yii3 — третья major-версия, построенная на Symfony-компонентах
- Требует PHP 8.1+ и современных практик
- Сочетает скорость Yii и зрелость Symfony
- Идеален для высоконагруженных приложений
### 🏠 Домашнее задание

1. **Изучите историю** — прочитайте про версии Yii 1, Yii 2 и Yii 3, запишите ключевые отличия
2. **Установка PHP 8.1+** — проверьте версию PHP, при необходимости обновите
3. **Composer** — убедитесь, что Composer 2.x установлен (composer --version)
4. **Сравнение** — запишите 3 преимущества Yii3 перед Laravel и Symfony

📤 **Формат сдачи**: Файл с ответами и скриншотом PHP/Composer версий.

MARKER,
        ],
        [
            'title' => '1.2 Установка Yii3 и структура проекта',
            'slug' => 'yii3-1-2-ustanovka',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'MARKER'
## Установка Yii3

### Требования

- PHP 8.1 или выше (с расширениями: intl, mbstring, pdo, pdo_mysql)
- Composer 2.x
- MySQL 5.7+ / PostgreSQL 10+ / SQLite 3.35+
- Web-сервер: Apache (mod_php) / Nginx (PHP-FPM)

### Установка через Composer

```bash
# Создание нового проекта
composer create-project yiisoft/yii3-app-basic my-app
cd my-app

# Установка зависимостей
composer install

# Копирование конфигурации
cp .env.example .env

# Генерация ключа приложения
php yii key/generate
```

### Структура проекта

```
my-app/
├── app/                        # Приложение
│   ├── Controller/             # Контроллеры
│   │   ├── SiteController.php
│   │   └── UserController.php
│   ├── Model/                  # Модели
│   │   ├── User.php
│   │   └── Post.php
│   ├── View/                   # Представления
│   │   ├── layouts/
│   │   └── site/
│   └── Widget/                 # Виджеты
├── config/                     # Конфигурация
│   ├── web.php                 # Web-конфигурация
│   ├── console.php             # Console-конфигурация
│   ├── db.php                  # Подключение к БД
│   └── params.php              # Параметры
├── migrations/                 # Миграции БД
├── public/                     # Документ корня
│   └── index.php               # Точка входа
├── runtime/                    # Кэш, логи
├── tests/                      # Тесты
├── vendor/                     # Зависимости (Composer)
├── composer.json
└── README.md
```

### Точка входа: public/index.php

```php
<?php

declare(strict_types=1);

use Yiisoft\Yii\Runner\Http\YiiHttpApplicationFactory;
use Yiisoft\Yii\Runner\Http\YiiHttpRunner;

require_once __DIR__ . '/../vendor/autoload.php';

YiiHttpApplicationFactory::run(
    rootPath: dirname(__DIR__),
    callback: static function (string $rootPath): YiiHttpRunner {
        return new YiiHttpRunner(
            rootPath: $rootPath,
            environment: $_ENV['YII_ENV'] ?? 'prod',
        );
    },
);
```

### Первый запуск

```bash
# Запуск встроенного сервера
php yii serve --port=8080

# Или через Composer
composer serve

# Откройте: http://localhost:8080
```

### Ключевые выводы
- `composer create-project` для создания проекта
- Структура похожа на Symfony (app/, config/, public/)
- `php yii serve` для запуска встроенного сервера
- Точка входа в `public/index.php`
### 🏠 Домашнее задание

1. **Установка** — создайте проект через composer create-project yiisoft/yii3-app-basic
2. **Структура** — изучите структуру проекта (app/, config/, public/, migrations/)
3. **Запуск** — запустите встроенный сервер через php yii serve
4. **Первый код** — откройте public/index.php и изучите точку входа

📤 **Формат сдачи**: Скриншот работающего Yii3 приветственной страницы.

MARKER,
        ],
        [
            'title' => '1.3 Конфигурация приложения',
            'slug' => 'yii3-1-3-konfiguraciya',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'MARKER'
## Конфигурация Yii3

### Файлы конфигурации

Yii3 использует PHP-файлы для конфигурации (не массивы, как в Yii2):

```php
// config/web.php
<?php

declare(strict_types=1);

use Yiisoft\Db\Mysql\Connection as MysqlConnection;

return [
    'db' => [
        'class' => MysqlConnection::class,
        'dsn' => 'mysql:host=127.0.0.1;dbname=yii3app',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
];
```

### Параметры (.env)

```env
YII_ENV=dev
YII_DEBUG=true
DB_DSN=mysql:host=127.0.0.1;dbname=yii3app
DB_USERNAME=root
DB_PASSWORD=
```

### Доступ к конфигурации

```php
// В контроллере
$db = $this->getContainer()->get('db');

// Через конфигурацию
$dbConfig = $this->getConfig()->get('db');
```

### Environment-based конфигурация

```php
// config/params.php
return [
    'app.name' => 'My App',
    'app.debug' => $_ENV['YII_DEBUG'] === '1',
    'mailer.from' => 'noreply@example.com',
];
```

### Консольные команды

```bash
# Генерация ключа
php yii key/generate

# Миграции
php yii migrate

# Очистка кэша
php yii cache/flush-all
```

### Ключевые выводы
- Конфигурация в PHP-файлах (`config/`)
- `.env` для переменных окружения
- DI-контейнер для доступа к сервисам
- `YII_ENV` для переключения окружений
### 🏠 Домашнее задание

1. **Конфигурация** — изучите файлы в config/, настройте подключение к БД
2. **.env** — настройте переменные окружения в .env файле
3. **Параметры** — создайте кастомный параметр в config/params.php
4. **Консоль** — выполните несколько консольных команд (php yii key/generate и др.)

📤 **Формат сдачи**: Скриншот настроенной конфигурации.

MARKER,
        ],
        [
            'title' => '1.4 DI-контейнер и Service Locator',
            'slug' => 'yii3-1-4-di-container',
            'type' => 'text',
            'sort_order' => 3,
            'is_free' => false,
            'content' => <<<'MARKER'
## DI-контейнер в Yii3

### Что такое Dependency Injection

Dependency Injection (DI) — паттерн, при котором объекты получают свои зависимости «извне», а не создают их самостоятельно:

```php
// ❌ ПЛОХО: жёсткая зависимость
class UserController {
    public function __construct() {
        $this->db = new Database(); // жёсткая зависимость
    }
}

// ✅ ХОРОШО:注入依赖
class UserController {
    public function __construct(
        private Database $db //注入依赖
    ) {}
}
```

### Symfony DI Container в Yii3

Yii3 использует Symfony DependencyInjection:

```php
// config/services.php
<?php

declare(strict_types=1);

use Psr\Container\ContainerInterface;
use App\Service\UserService;
use App\Repository\UserRepository;

return [
    // Простое определение
    UserService::class => static function (ContainerInterface $container) {
        return new UserService(
            $container->get(UserRepository::class),
        );
    },
    
    // Сingleton (по умолчанию)
    UserRepository::class => static function (ContainerInterface $container) {
        return new UserRepository($container->get('db'));
    },
    
    // Псевдоним
    'user.service' => UserService::class,
];
```

### Использование DI в контроллерах

```php
use App\Service\UserService;
use Yiisoft\Data\Reader\DataReaderInterface;

class UserController extends \Yiisoft\Web\Controller\AbstractController
{
    public function __construct(
        private UserService $userService, //注入
        private UserValidator $validator,
    ) {
        parent::__construct();
    }
    
    public function actionIndex(): string
    {
        $users = $this->userService->findAll();
        return $this->render('index', ['users' => $users]);
    }
}
```

### Service Locator vs DI

```php
// Service Locator (доступ через контейнер)
$this->getContainer()->get(UserService::class);

// DI (предпочтительно)
public function __construct(private UserService $userService) {}

// Yii3 поддерживает оба подхода
```

### Ключевые выводы
- DI-контейнер автоматически «внедряет» зависимости
- Определяйте зависимости в конструкторе (`private` для свойства)
- Избегайте Service Locator — используйте DI
- Symfony DI Container используется в Yii3
### 🏠 Домашнее задание

1. **DI теория** — объясните разницу между DI и Service Locator своими словами
2. **Определение** — создайте сервис и зарегистрируйте его в config/services.php
3. **Инъекция** — используйте DI в контроллере через конструктор
4. **Псевдоним** — создайте псевдоним для сервиса

📤 **Формат сдачи**: Код сервиса + контроллера с DI.

MARKER,
        ],
        [
            'title' => '1.5 Request Lifecycle и Middleware',
            'slug' => 'yii3-1-5-request-lifecycle',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'MARKER'
## Request Lifecycle в Yii3

### Что происходит при HTTP-запросе

```
1. Запрос → public/index.php
2. Composer autoload (vendor/autoload.php)
3. DI-контейнер создаётся
4. Application создаётся
5. Router ищет маршрут
6. Middleware выполняется
7. Controller выполняет action
8. View рендерится
9. Response отправляется браузеру
```

### Middleware — промежуточные обработчики

Middleware — это классы, которые выполняются ДО и ПОСЛЕ контроллера:

```php
// Пример middleware для логирования
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

class LoggingMiddleware implements MiddlewareInterface
{
    public function process(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {
        $start = microtime(true);
        
        $response = $handler->handle($request);
        
        $time = (microtime(true) - $start) * 1000;
        $method = $request->getMethod();
        $uri = $request->getUri()->getPath();
        $status = $response->getStatusCode();
        
        // Логируем время выполнения
        error_log("[{$method}] {$uri} - {$status} ({$time}ms)");
        
        return $response;
    }
}
```

### Регистрация Middleware

```php
// config/web.php
return [
    'middleware' => [
        \App\Middleware\LoggingMiddleware::class,
        \App\Middleware\CorsMiddleware::class,
        \Yiisoft\Yii\Middlewares\ErrorHandler::class,
    ],
];
```

### PSR-15: стандарт для Middleware

Yii3 следует стандарту PSR-15:

```php
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

class MyMiddleware implements MiddlewareInterface
{
    public function process(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {
        // BEFORE: логика до контроллера
        
        $response = $handler->handle($request);
        
        // AFTER: логика после контроллера
        
        return $response;
    }
}
```

### Ключевые выводы
- Request Lifecycle: index.php → DI → Router → Middleware → Controller → View
- Middleware выполняется ДО и ПОСЛЕ контроллера
- Используйте PSR-15 стандарт (`MiddlewareInterface`)
- Логирование, CORS, аутентификация — типичные middleware
### 🏠 Домашнее задание

1. **Lifecycle** — нарисуйте схему Request Lifecycle в Yii3
2. **Middleware** — создайте middleware для логирования времени выполнения
3. **PSR-15** — убедитесь, что ваш middleware реализует MiddlewareInterface
4. **Регистрация** — зарегистрируйте middleware в config/web.php

📤 **Формат сдачи**: Схема Lifecycle + код middleware.

MARKER,
        ],
        [
            'title' => '1.6 Первое приложение: простой блог',
            'slug' => 'yii3-1-6-pervoe-prilozhenie',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'MARKER'
## Первое приложение: простой блог

### Шаг 1: Создание проекта

```bash
composer create-project yiisoft/yii3-app-basic blog
cd blog
php yii serve --port=8080
```

### Шаг 2: Создание контроллера

```php
// app/Controller/BlogController.php
<?php

declare(strict_types=1);

namespace App\Controller;

use Yiisoft\Web\Controller\AbstractController;
use Yiisoft\Data\Reader\ArrayDataReader;

class BlogController extends AbstractController
{
    private array $posts = [
        ['id' => 1, 'title' => 'Привет, Yii3!', 'content' => 'Это мой первый пост'],
        ['id' => 2, 'title' => 'DI-контейнер', 'content' => 'Разбираемся с зависимостями'],
        ['id' => 3, 'title' => 'Middleware', 'content' => 'Промежуточные обработчики'],
    ];

    public function actionIndex(): string
    {
        $reader = new ArrayDataReader($this->posts);
        return $this->render('index', ['posts' => $reader->read()]);
    }

    public function actionView(int $id): string
    {
        $post = $this->findPost($id);
        if ($post === null) {
            throw new \Yiisoft\Web\NotFoundHttpException('Пост не найден');
        }
        return $this->render('view', ['post' => $post]);
    }

    private function findPost(int $id): ?array
    {
        foreach ($this->posts as $post) {
            if ($post['id'] === $id) {
                return $post;
            }
        }
        return null;
    }
}
```

### Шаг 3: Создание представлений

```php
<!-- app/View/blog/index.php -->
<?php declare(strict_types=1); ?>

<h1>Блог</h1>

<?php foreach ($posts as $post): ?>
    <article class="post">
        <h2><?= htmlspecialchars($post['title']) ?></h2>
        <p><?= htmlspecialchars($post['content']) ?></p>
        <a href="?r=blog/view&id=<?= $post['id'] ?>">Читать далее</a>
    </article>
<?php endforeach; ?>
```

```php
<!-- app/View/blog/view.php -->
<?php declare(strict_types=1); ?>

<h1><?= htmlspecialchars($post['title']) ?></h1>
<p><?= htmlspecialchars($post['content']) ?></p>
<a href="?r=blog/index">← Назад к блогу</a>
```

### Шаг 4: Создание миграции

```bash
php yii migrate/create create_post_table
```

```php
// migrations/m240101_120000_create_post_table.php
<?php

declare(strict_types=1);

use yii\db\Migration;

class m240101_120000_create_post_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%post}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'content' => $this->text()->notNull(),
            'status' => $this->smallInteger()->defaultValue(1),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%post}}');
    }
}
```

### Шаг 5: Запуск миграции

```bash
php yii migrate
```

### Ключевые выводы
- `composer create-project` для быстрого старта
- Контроллеры: `action{Name}` методы
- Представления: обычные PHP-файлы в `app/View/`
- Миграции: `php yii migrate/create`
- Встроенный сервер: `php yii serve`
### 🏠 Домашнее задание

1. **Контроллер** — создайте BlogController с actionIndex и actionView
2. **Представления** — создайте шаблоны index.php и view.php
3. **Миграция** — создайте миграцию для таблицы post
4. **Примените** — выполните php yii migrate и проверьте таблицу в БД

📤 **Формат сдачи**: Код блога + скриншот страницы.

MARKER,
        ],

        // ===== MODULE 1 QUIZ =====
        [
            'title' => '📝 Тест: Введение в Yii3',
            'slug' => 'quiz-yii3-1-intro',
            'type' => 'quiz',
            'sort_order' => 6,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 1: Введение в Yii3',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой PHP требуется для Yii3?', 'type' => 'single', 'options' => ['PHP 7.4+', 'PHP 8.0+', 'PHP 8.1+', 'PHP 8.2+'], 'correct_answer' => 2, 'explanation' => 'Yii3 требует PHP 8.1 или выше.', 'xp' => 5],
                    ['question' => 'На каких Symfony-компонентах построен Yii3?', 'type' => 'single', 'options' => ['Только Routing', 'HttpFoundation, Console, Routing, DI, EventDispatcher', 'Doctrine ORM', 'Twig'], 'correct_answer' => 1, 'explanation' => 'Yii3 использует множество Symfony-компонентов.', 'xp' => 10],
                    ['question' => 'Как создать новый Yii3-проект?', 'type' => 'single', 'options' => ['yii create', 'composer create-project yiisoft/yii3-app-basic', 'php artisan new', 'git clone'], 'correct_answer' => 1, 'explanation' => 'Composer create-project для создания проекта.', 'xp' => 10],
                    ['question' => 'Где находятся контроллеры в Yii3?', 'type' => 'single', 'options' => ['app/controllers/', 'app/Controller/', 'src/Controller/', 'controllers/'], 'correct_answer' => 1, 'explanation' => 'Контроллеры в app/Controller/', 'xp' => 5],
                    ['question' => 'Что такое DI-контейнер?', 'type' => 'single', 'options' => ['База данных', 'Менеджер зависимостей', 'Шаблонизатор', 'Роутер'], 'correct_answer' => 1, 'explanation' => 'DI-контейнер управляет созданием и внедрением объектов.', 'xp' => 15],
                    ['question' => 'Какой файл является точкой входа?', 'type' => 'single', 'options' => ['index.php', 'public/index.php', 'app/index.php', 'vendor/index.php'], 'correct_answer' => 1, 'explanation' => 'public/index.php — точка входа.', 'xp' => 5],
                    ['question' => 'Что делает Middleware?', 'type' => 'single', 'options' => ['Создаёт маршруты', 'Обрабатывает запросы до/после контроллера', 'Работает с БД', 'Генерирует HTML'], 'correct_answer' => 1, 'explanation' => 'Middleware выполняется до и после контроллера.', 'xp' => 15],
                    ['question' => 'Как запустить встроенный сервер Yii3?', 'type' => 'single', 'options' => ['php serve', 'php yii serve', 'composer start', 'yii run'], 'correct_answer' => 1, 'explanation' => 'php yii serve запускает встроенный сервер.', 'xp' => 5],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 2: РОУТИНГ И КОНТРОЛЛЕРЫ (4 lessons) =====================
        [
            'title' => '2.1 Маршрутизация в Yii3',
            'slug' => 'yii3-2-1-routing',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => false,
            'content' => <<<'MARKER'
## Маршрутизация в Yii3

### Базовые маршруты

```php
// config/routes.php
use Yiisoft\Router\Route;
use Yiisoft\Router\Router;

return Route::get('/', 'site/index')
    ->name('home');

Route::get('/blog', 'blog/index')
    ->name('blog/index');

Route::get('/blog/{id}', 'blog/view')
    ->name('blog/view');
```

### Маршруты с параметрами

```php
// Простой параметр
Route::get('/user/{id}', 'user/view')
    ->name('user/view');

// Необязательный параметр
Route::get('/blog/{page:\d+}', 'blog/index')
    ->name('blog/page');

// Регулярное выражение
Route::get('/post/{slug:[a-z0-9-]+}', 'post/view')
    ->name('post/view');
```

### Методы HTTP

```php
Route::get('/users', 'user/index')       // GET
    ->name('user/index');

Route::post('/users', 'user/create')     // POST
    ->name('user/create');

Route::put('/users/{id}', 'user/update') // PUT
    ->name('user/update');

Route::delete('/users/{id}', 'user/delete') // DELETE
    ->name('user/delete');

// Resource (все методы)
Route::resource('/users', 'user')
    ->name('user/');
```

### Группировка маршрутов

```php
Route::prefix('admin')
    ->middleware(\App\Middleware\AdminMiddleware::class)
    ->group(function () {
        Route::get('/', 'admin/dashboard')
            ->name('admin/dashboard');
        
        Route::get('/users', 'admin/user/index')
            ->name('admin/user/index');
        
        Route::post('/users', 'admin/user/create')
            ->name('admin/user/create');
    });
```

### Именованные маршруты

```php
// Определение
Route::get('/blog/{id}', 'blog/view')
    ->name('blog/view');

// Генерация URL
$url = $this->urlGenerator->generate('blog/view', ['id' => 42]);
// /blog/42

// В шаблоне
<a href="<?= $urlGenerator->generate('blog/view', ['id' => 42]) ?>">
    Читать пост
</a>
```

### Ключевые выводы
- Маршруты определяются в `config/routes.php`
- Параметры: `{id}`, `{slug:[a-z0-9-]+}`
- Группировка для общих префиксов и middleware
- Именованные маршруты для генерации URL
### 🏠 Домашнее задание

1. **Маршруты** — определите 5 разных маршрутов в config/routes.php
2. **Параметры** — добавьте маршрут с параметром {id} и {slug}
3. **Группировка** — сгруппируйте маршруты /admin с префиксом
4. **Именованные** — используйте name() и сгенерируйте URL через urlGenerator

📤 **Формат сдачи**: Код маршрутов с разными типами.

MARKER,
        ],
        [
            'title' => '2.2 Контроллеры: Base, CRUD, REST',
            'slug' => 'yii3-2-2-controllers',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'MARKER'
## Контроллеры в Yii3

### Базовый контроллер

```php
// app/Controller/SiteController.php
<?php

declare(strict_types=1);

namespace App\Controller;

use Yiisoft\Web\Controller\AbstractController;
use Yiisoft\Web\Response\HtmlResponse;

class SiteController extends AbstractController
{
    public function actionIndex(): HtmlResponse
    {
        return $this->render('index', [
            'title' => 'Главная страница',
        ]);
    }
    
    public function actionAbout(): HtmlResponse
    {
        return $this->render('about');
    }
    
    public function actionContact(): HtmlResponse
    {
        $model = new ContactForm();
        
        if ($this->request->isPost && $model->load($this->request->post()) && $model->validate()) {
            $model->sendEmail();
            $this->session->setFlash('success', 'Сообщение отправлено');
            return $this->refresh();
        }
        
        return $this->render('contact', ['model' => $model]);
    }
}
```

### CRUD-контроллер

```php
// app/Controller/PostController.php
<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Post;
use App\Repository\PostRepository;
use Yiisoft\Web\Controller\AbstractController;

class PostController extends AbstractController
{
    public function __construct(
        private PostRepository $postRepository,
    ) {
        parent::__construct();
    }

    public function actionIndex(): string
    {
        $posts = $this->postRepository->findAll();
        return $this->render('index', ['posts' => $posts]);
    }

    public function actionView(int $id): string
    {
        $post = $this->postRepository->find($id);
        if ($post === null) {
            throw new \Yiisoft\Web\NotFoundHttpException('Пост не найден');
        }
        return $this->render('view', ['post' => $post]);
    }

    public function actionCreate(): string
    {
        $model = new Post();
        
        if ($this->request->isPost && $model->load($this->request->post()) && $model->validate()) {
            $this->postRepository->save($model);
            $this->session->setFlash('success', 'Пост создан');
            return $this->redirect('post/index');
        }
        
        return $this->render('form', ['model' => $model]);
    }

    public function actionUpdate(int $id): string
    {
        $model = $this->postRepository->find($id);
        if ($model === null) {
            throw new \Yiisoft\Web\NotFoundHttpException();
        }
        
        if ($this->request->isPost && $model->load($this->request->post()) && $model->validate()) {
            $this->postRepository->save($model);
            return $this->redirect('post/index');
        }
        
        return $this->render('form', ['model' => $model]);
    }

    public function actionDelete(int $id): \Psr\Http\Message\ResponseInterface
    {
        $this->postRepository->delete($id);
        $this->session->setFlash('success', 'Пост удалён');
        return $this->redirect('post/index');
    }
}
```

### REST-контроллер

```php
// app/Controller/Api/UserController.php
<?php

declare(strict_types=1);

namespace App\Controller\Api;

use App\Repository\UserRepository;
use Yiisoft\Data\Reader\ArrayDataReader;
use Yiisoft\Yii\Web\Controller\AbstractController;

class UserController extends AbstractController
{
    public function __construct(
        private UserRepository $userRepository,
    ) {
        parent::__construct();
    }

    public function actionIndex(): array
    {
        $users = $this->userRepository->findAll();
        return [
            'data' => $users,
            'total' => count($users),
        ];
    }

    public function actionView(int $id): array
    {
        $user = $this->userRepository->find($id);
        if ($user === null) {
            $this->response->setStatusCode(404);
            return ['error' => 'User not found'];
        }
        return ['data' => $user];
    }
}
```

### Ключевые выводы
- Контроллеры наследуют `AbstractController`
- Методы `action{Name}` становятся действиями
- `$this->request` для данных запроса
- `$this->session` для сессий и flash-сообщений
- REST-контроллеры возвращают массивы
### 🏠 Домашнее задание

1. **CRUD** — создайте PostController с полным CRUD (index, view, create, update, delete)
2. **REST** — создайте REST-контроллер для API
3. **Flash** — используйте session flash для сообщений об успехе/ошибке
4. **Redirect** — используйте redirect() после успешного действия

📤 **Формат сдачи**: Код CRUD-контроллера.

MARKER,
        ],
        [
            'title' => '2.3 Middleware и фильтры',
            'slug' => 'yii3-2-3-middleware',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
            'content' => <<<'MARKER'
## Middleware в Yii3

### Что такое Middleware

Middleware — классы, которые выполняются между получением HTTP-запроса и отправкой ответа. Они могут модифицировать запрос, проверять авторизацию, логировать и т.д.

### Создание Middleware

```php
// app/Middleware/AuthMiddleware.php
<?php

declare(strict_types=1);

namespace App\Middleware;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Yiisoft\Web\Response\RedirectResponse;

class AuthMiddleware implements MiddlewareInterface
{
    public function process(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {
        $user = $request->getAttribute('user');
        
        if ($user === null) {
            // Перенаправление на страницу входа
            return new RedirectResponse('/site/login');
        }
        
        // Пользователь авторизован — передаём дальше
        return $handler->handle($request);
    }
}
```

### Регистрация Middleware

```php
// config/web.php
return [
    // Глобальные middleware (для всех маршрутов)
    'middleware' => [
        \Yiisoft\Yii\Middlewares\ErrorHandler::class,
        \App\Middleware\LoggingMiddleware::class,
    ],
    
    // Или на уровне маршрутов
    'router' => [
        'rules' => [
            Route::get('/admin', 'admin/index')
                ->middleware(\App\Middleware\AdminMiddleware::class),
        ],
    ],
];
```

### Цепочка Middleware

```php
Route::prefix('admin')
    ->middleware([
        \App\Middleware\AuthMiddleware::class,      // 1. Проверка авторизации
        \App\Middleware\AdminMiddleware::class,      // 2. Проверка роли
        \App\Middleware\RateLimitMiddleware::class,   // 3. Лимит запросов
    ])
    ->group(function () {
        // Только для администраторов
    });
```

### Ключевые выводы
- Middleware реализует `MiddlewareInterface`
- `process()` — метод обработки
- Глобальные: в `middleware` массиве конфигурации
- Локальные: привязываются к маршрутам
- Цепочка: первый → второй → третий → контроллер
### 🏠 Домашнее задание

1. **AuthMiddleware** — создайте middleware для проверки аутентификации
2. **Логирование** — создайте middleware для логирования запросов
3. **Группировка** — примените middleware к группе /admin маршрутов
4. **Цепочка** — создайте цепочку из 2-3 middleware для одного маршрута

📤 **Формат сдачи**: Код middleware и маршрутов.

MARKER,
        ],
        [
            'title' => '2.4 Обработка ошибок и исключения',
            'slug' => 'yii3-2-4-errors',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
            'content' => <<<'MARKER'
## Обработка ошибок в Yii3

### Типы ошибок

```php
// 404 Not Found
throw new \Yiisoft\Web\NotFoundHttpException('Страница не найдена');

// 403 Forbidden
throw new \Yiisoft\Web\ForbiddenHttpException('Доступ запрещён');

// 400 Bad Request
throw new \Yiisoft\Web\BadRequestHttpException('Неверный запрос');

// 500 Internal Server Error
throw new \RuntimeException('Внутренняя ошибка сервера');
```

### Обработка ошибок в контроллере

```php
public function actionView(int $id): string
{
    $model = $this->repository->find($id);
    
    if ($model === null) {
        throw new \Yiisoft\Web\NotFoundHttpException(
            "Пост с ID {$id} не найден"
        );
    }
    
    return $this->render('view', ['model' => $model]);
}
```

### Кастомная страница ошибки

```php
// app/Controller/ErrorController.php
class ErrorController extends AbstractController
{
    public function actionIndex(\Throwable $exception): string
    {
        $statusCode = 500;
        
        if ($exception instanceof \Yiisoft\Web\HttpException) {
            $statusCode = $exception->getStatusCode();
        }
        
        $this->response->setStatusCode($statusCode);
        
        return $this->render('error', [
            'exception' => $exception,
            'statusCode' => $statusCode,
        ]);
    }
}
```

### Логирование ошибок

```php
// В конфигурации
return [
    'logger' => [
        'targets' => [
            [
                'class' => \Yi\Log\Target\FileTarget::class,
                'levels' => ['error', 'warning'],
                'categories' => ['application'],
            ],
        ],
    ],
];
```

### Ключевые выводы
- HttpException для HTTP-ошибок (404, 403, 400, 500)
- `getStatusCode()` для получения кода ошибки
- Кастомные страницы ошибок в `ErrorController`
- Логирование через `Yi\Log`
### 🏠 Домашнее задание

1. **Ошибки** — создайте экшены, выбрасывающие 404, 403, 400 ошибки
2. **ErrorController** — создайте кастомный контроллер для отображения ошибок
3. **Логирование** — настройте сохранение ошибок в файл
4. **Тест** — проверьте работу всех HTTP-ошибок

📤 **Формат сдачи**: Код ErrorController + скриншот страницы ошибки.

MARKER,
        ],

        // MODULE 2 QUIZ
        [
            'title' => '📝 Тест: Роутинг и контроллеры',
            'slug' => 'quiz-yii3-2-routing',
            'type' => 'quiz',
            'sort_order' => 11,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 2: Роутинг и контроллеры',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Где определяются маршруты в Yii3?', 'type' => 'single', 'options' => ['routes/web.php', 'config/routes.php', 'app/routes.php', '.htaccess'], 'correct_answer' => 1, 'explanation' => 'Маршруты определяются в config/routes.php', 'xp' => 10],
                    ['question' => 'Как назвать метод-действие в контроллере?', 'type' => 'single', 'options' => ['method()', 'action()', 'action{Name}()', 'handle()'], 'correct_answer' => 2, 'explanation' => 'Действия начинаются с action', 'xp' => 10],
                    ['question' => 'Какой интерфейс реализует Middleware?', 'type' => 'single', 'options' => ['MiddlewareInterface', 'HandlerInterface', 'ControllerInterface', 'RequestInterface'], 'correct_answer' => 0, 'explanation' => 'Middleware реализует PSR-15 MiddlewareInterface', 'xp' => 15],
                    ['question' => 'Как бросить 404 ошибку?', 'type' => 'single', 'options' => ['throw new Exception()', 'throw new NotFoundHttpException()', 'return 404', 'http_404()'], 'correct_answer' => 1, 'explanation' => 'NotFoundHttpException для 404 ошибки', 'xp' => 10],
                    ['question' => 'Как получить данные POST-запроса?', 'type' => 'single', 'options' => ['$_POST', '$this->request->post()', '$request->getBody()', 'file_get_contents()'], 'correct_answer' => 1, 'explanation' => '$this->request->post() для получения POST-данных', 'xp' => 15],
                    ['question' => 'Как перенаправить на другой URL?', 'type' => 'single', 'options' => ['header()', 'redirect()', 'Location:', 'forward()'], 'correct_answer' => 1, 'explanation' => '$this->redirect() для перенаправления', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 3: МОДЕЛИ И ACTIVE RECORD (5 lessons) =====================
        [
            'title' => '3.1 Active Record: основы',
            'slug' => 'yii3-3-1-active-record',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'MARKER'
## Active Record в Yii3

### Что такое Active Record

Active Record — паттерн, при котором объект модели связан с строкой в базе данных. Каждая строка таблицы — объект класса модели.

### Создание модели

```php
// app/Model/Post.php
<?php

declare(strict_types=1);

namespace App\Model;

use Yiisoft\ActiveRecord\ActiveRecord;

class Post extends ActiveRecord
{
    public function tableName(): string
    {
        return '{{%post}}';
    }

    public function rules(): array
    {
        return [
            [['title', 'content'], 'required'],
            [['title'], 'string', 'max' => 255],
            [['content'], 'string'],
            [['status'], 'integer', 'min' => 0, 'max' => 1],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'title' => 'Заголовок',
            'content' => 'Содержание',
            'status' => 'Статус',
            'created_at' => 'Дата создания',
        ];
    }
}
```

### CRUD операции

```php
// Создание
$post = new Post();
$post->title = 'Новый пост';
$post->content = 'Содержание поста';
$post->created_at = time();
$post->save();

// Чтение
$post = Post::findOne(1);           // по ID
$posts = Post::findAll(['status' => 1]); // все активные
$post = Post::find()->where(['status' => 1])->one();

// Обновление
$post = Post::findOne(1);
$post->title = 'Обновлённый заголовок';
$post->save();

// Удаление
$post = Post::findOne(1);
$post->delete();
```

### Поиск

```php
// Простой поиск
$post = Post::findOne(1);

// С фильтрами
$posts = Post::find()
    ->where(['status' => 1])
    ->orderBy(['created_at' => SORT_DESC])
    ->limit(10)
    ->all();

// С запросом
$post = Post::find()
    ->where('title LIKE :title', [':title' => '%Yii%'])
    ->one();
```

### Ключевые выводы
- `tableName()` — имя таблицы
- `rules()` — правила валидации
- `findOne()` / `findAll()` — поиск
- `save()` — создание/обновление
- `delete()` — удаление
### 🏠 Домашнее задание

1. **Модель** — создайте модель Post, наследующую ActiveRecord
2. **CRUD** — выполните create, read, update, delete через модель
3. **Поиск** — найдите записи по условию (where) с сортировкой
4. **Валидация** — добавьте правила валидации в rules()

📤 **Формат сдачи**: Код модели + примеры CRUD.

MARKER,
        ],
        [
            'title' => '3.2 Связи моделей',
            'slug' => 'yii3-3-2-relations',
            'type' => 'text',
            'sort_order' => 13,
            'is_free' => false,
            'content' => <<<'MARKER'
## Связи моделей в Yii3

### Типы связей

| Связь | Описание | Пример |
|-------|----------|--------|
| HAS_ONE | Один к одному | UserhasOneProfile |
| HAS_MANY | Один ко многим | UserhasManyPosts |
| BELONGS_TO | Принадлежит к | PostbelongsToMany |
| MANY_TO_MANY | Многие ко многим | PostmanyToManyTags |

### Определение связей

```php
// app/Model/User.php
class User extends ActiveRecord
{
    // HAS_ONE: у пользователя один профиль
    public function getProfile(): ActiveQueryInterface
    {
        return $this->hasOne(Profile::class, ['user_id' => 'id']);
    }

    // HAS_MANY: у пользователя много постов
    public function getPosts(): ActiveQueryInterface
    {
        return $this->hasMany(Post::class, ['author_id' => 'id']);
    }

    // HAS_MANY с сортировкой
    public function getRecentPosts(): ActiveQueryInterface
    {
        return $this->hasMany(Post::class, ['author_id' => 'id'])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(5);
    }
}

// app/Model/Post.php
class Post extends ActiveRecord
{
    // BELONGS_TO: пост принадлежит пользователю
    public function getAuthor(): ActiveQueryInterface
    {
        return $this->belongsTo(User::class, ['id' => 'author_id']);
    }

    // MANY_TO_MANY: пост имеет много тегов
    public function getTags(): ActiveQueryInterface
    {
        return $this->hasMany(Tag::class, ['id' => 'tag_id'])
            ->viaTable('{{%post_tag}}', ['post_id' => 'id']);
    }
}
```

### Использование связей

```php
// Загрузка связей
$user = User::findOne(1);

// lazy loading (ленивая загрузка)
echo $user->profile->bio;
echo $user->posts[0]->title;

// eager loading (жадная загрузка)
$users = User::find()
    ->with(['profile', 'posts'])
    ->all();

// Фильтр по связанной модели
$posts = Post::find()
    ->joinWith(['author'])
    ->where(['user.status' => 1])
    ->all();
```

### Ключевые выводы
- `hasOne()` / `hasMany()` — определение связей
- `belongsTo()` — обратная связь
- `with()` — жадная загрузка (eager loading)
- `joinWith()` — JOIN для фильтрации
- `viaTable()` — связь через промежуточную таблицу
### 🏠 Домашнее задание

1. **Связи** — создайте модели User и Post со связью HAS_MANY
2. **Eager loading** — загрузите посты с авторами через with()
3. **ManyToMany** — создайте связь Post → Tag через viaTable()
4. **JoinWith** — напишите запрос с JOIN для фильтрации по связанной модели

📤 **Формат сдачи**: Код моделей со связями.

MARKER,
        ],
        [
            'title' => '3.3 Валидация моделей',
            'slug' => 'yii3-3-3-validation',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
            'content' => <<<'MARKER'
## Валидация моделей

### Правила валидации

```php
class User extends ActiveRecord
{
    public function rules(): array
    {
        return [
            // Обязательные поля
            [['name', 'email', 'password'], 'required'],
            
            // Строки
            [['name'], 'string', 'min' => 2, 'max' => 50],
            [['email'], 'string', 'max' => 255],
            
            // Email
            [['email'], 'email'],
            
            // Уникальность
            [['email'], 'unique'],
            
            // Целые числа
            [['age'], 'integer', 'min' => 0, 'max' => 150],
            
            // Диапазон
            [['status'], 'in', 'range' => [0, 1, 2]],
            
            // Совпадение
            [['password_confirm'], 'compare', 'compareAttribute' => 'password'],
            
            // Своё правило
            [['username'], 'validateUsername'],
        ];
    }

    public function validateUsername($attribute, $params): void
    {
        if (!preg_match('/^[a-z0-9_]{3,20}$/', $this->$attribute)) {
            $this->addError($attribute, 'Username может содержать только латинские буквы, цифры и _');
        }
    }
}
```

### Использование в контроллере

```php
public function actionCreate(): string
{
    $model = new User();
    
    if ($this->request->isPost) {
        $model->load($this->request->post());
        
        if ($model->validate()) {
            $model->password = password_hash($model->password, PASSWORD_DEFAULT);
            $model->save();
            
            $this->session->setFlash('success', 'Пользователь создан');
            return $this->redirect('user/index');
        }
    }
    
    return $this->render('form', ['model' => $model]);
}
```

### Вывод ошибок в шаблоне

```php
<?php if ($model->hasErrors()): ?>
    <div class="errors">
        <?php foreach ($model->getErrors() as $attribute => $errors): ?>
            <div class="error">
                <strong><?= $model->getAttributeLabel($attribute) ?>:</strong>
                <?= implode(', ', $errors) ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
```

### Ключевые выводы
- `rules()` — массив правил валидации
- `required`, `string`, `email`, `unique` — встроенные валидаторы
- `validate{Name}` — кастомные правила
- `addError()` — добавление ошибки
- `$model->validate()` — запуск валидации
### 🏠 Домашнее задание

1. **Правила** — добавьте 5+ правил валидации для модели User
2. **Кастомный валидатор** — создайте кастомное правило validateUsername
3. **Ошибки** — выведите ошибки валидации в шаблоне
4. **Сценарии** — используйте разные наборы правил для создания и обновления

📤 **Формат сдачи**: Код модели с валидацией + шаблон с ошибками.

MARKER,
        ],
        [
            'title' => '3.4 Scopes, хуки и события',
            'slug' => 'yii3-3-4-scopes-hooks',
            'type' => 'text',
            'sort_order' => 15,
            'is_free' => false,
            'content' => <<<'MARKER'
## Scopes, хуки и события

### Scopes (области видимости запросов)

```php
class Post extends ActiveRecord
{
    // Active scope: только опубликованные
    public static function find(): ActiveQueryInterface
    {
        return parent::find()->where(['status' => self::STATUS_PUBLISHED]);
    }
    
    // Кастомный scope
    public function findPopular(): ActiveQueryInterface
    {
        return static::find()->orderBy(['views' => SORT_DESC])->limit(10);
    }
    
    public function findRecent(): ActiveQueryInterface
    {
        return static::find()->orderBy(['created_at' => SORT_DESC])->limit(5);
    }
}

// Использование
$posts = Post::find()->popular()->all();
$posts = Post::find()->recent()->all();
```

### Хуки (Events)

```php
class Post extends ActiveRecord
{
    const EVENT_BEFORE_INSERT = 'before_insert';
    const EVENT_AFTER_INSERT = 'after_insert';
    const EVENT_BEFORE_UPDATE = 'before_update';
    const EVENT_AFTER_UPDATE = 'after_update';
    const EVENT_BEFORE_DELETE = 'before_delete';
    const EVENT_AFTER_DELETE = 'after_delete';

    public function init(): void
    {
        parent::init();
        
        $this->on(self::EVENT_BEFORE_INSERT, function () {
            $this->created_at = time();
            $this->updated_at = time();
        });
        
        $this->on(self::EVENT_AFTER_INSERT, function () {
            // Отправка email после создания
        });
    }
}
```

### События (Yii3 Event System)

```php
use Yiisoft\EventDispatcher\EventDispatcherInterface;
use Yiisoft\EventDispatcher\Event\GenericEvent;

class PostService
{
    public function __construct(
        private EventDispatcherInterface $dispatcher,
    ) {}
    
    public function create(array $data): Post
    {
        $post = new Post($data);
        $post->save();
        
        // Диспатч события
        $this->dispatcher->dispatch(
            new GenericEvent($post, ['name' => 'post.created'])
        );
        
        return $post;
    }
}

// Слушатель
class PostCreatedListener
{
    public function handle(GenericEvent $event): void
    {
        $post = $event->getTarget();
        // Отправка email, логирование и т.д.
    }
}
```

### Ключевые выводы
- Scopes переопределяют `find()` для переиспользования
- Хуки: `EVENT_BEFORE_INSERT`, `EVENT_AFTER_UPDATE` и т.д.
- Event Dispatcher для слабосвязанных событий
- Слушатели обрабатывают события в отдельных классах
### 🏠 Домашнее задание

1. **Scope** — создайте scope findPublished() для Post
2. **Хуки** — добавьте хук EVENT_BEFORE_INSERT для установки created_at
3. **Слушатель** — создайте слушатель для события post.created
4. **Dispatcher** — зарегистрируйте EventDispatcher в конфигурации

📤 **Формат сдачи**: Код scopes, хуков и слушателей.

MARKER,
        ],
        [
            'title' => '3.5 Data Mapper vs Active Record',
            'slug' => 'yii3-3-5-data-mapper',
            'type' => 'text',
            'sort_order' => 16,
            'is_free' => false,
            'content' => <<<'MARKER'
## Data Mapper vs Active Record

### Active Record

```php
// Active Record: модель = строка в БД
class User extends ActiveRecord
{
    public function tableName(): string
    {
        return 'user';
    }
}

$user = User::findOne(1); // Прямое обращение к БД
$user->name = 'New Name';
$user->save(); // Прямая запись в БД
```

**Плюсы:**
- Простота использования
- Быстрая разработка
- CRUD операции из коробки

**Минусы:**
- Зависимость от БД
- Сложнее тестировать
- Смешивает логику и данные

### Data Mapper

```php
// Data Mapper: модель не зависит от БД
class User
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
    ) {}
}

// Mapper отвечает за сохранение
class UserMapper
{
    public function __construct(private ConnectionInterface $db) {}
    
    public function find(int $id): ?User
    {
        $row = $this->db->select('user')->where(['id' => $id])->one();
        return $row ? $this->map($row) : null;
    }
    
    public function save(User $user): void
    {
        $this->db->save('user', $user->toArray());
    }
    
    private function map(array $row): User
    {
        return new User(
            id: $row['id'],
            name: $row['name'],
            email: $row['email'],
        );
    }
}
```

**Плюсы:**
- Чистые модели (без зависимостей от БД)
- Легко тестировать
- Следует SOLID

**Минусы:**
- Больше кода
- Сложнее начать

### Когда что использовать

| Сценарий | Рекомендация |
|----------|-------------|
| Простой CRUD | Active Record |
| Сложная бизнес-логика | Data Mapper |
| Тестирование критично | Data Mapper |
| Быстрая разработка | Active Record |

Yii3 поддерживает оба подхода через компонент `yiisoft/data`.

### Ключевые выводы
- Active Record: модель = строка в БД (простота)
- Data Mapper: модель отдельно от БД (гибкость)
- Yii3 поддерживает оба подхода
- Для простых проектов — Active Record
- Для сложных — Data Mapper
### 🏠 Домашнее задание

1. **Чистая модель** — создайте модель User без зависимости от БД
2. **Mapper** — создайте UserMapper с методами find, save, delete
3. **Сравнение** — запишите 3 плюса и 3 минуса Data Mapper vs Active Record
4. **Выбор** — для какого проекта вы бы выбрали Data Mapper, а для какого — Active Record?

📤 **Формат сдачи**: Код Data Mapper + ответы на вопросы.

MARKER,
        ],

        // MODULE 3 QUIZ
        [
            'title' => '📝 Тест: Модели и Active Record',
            'slug' => 'quiz-yii3-3-models',
            'type' => 'quiz',
            'sort_order' => 17,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 3: Модели и Active Record',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой метод определяет имя таблицы?', 'type' => 'single', 'options' => ['table()', 'tableName()', 'getTable()', 'name()'], 'correct_answer' => 1, 'explanation' => 'tableName() возвращает имя таблицы.', 'xp' => 5],
                    ['question' => 'Как найти запись по ID?', 'type' => 'single', 'options' => ['find(1)', 'findOne(1)', 'get(1)', 'findById(1)'], 'correct_answer' => 1, 'explanation' => 'findOne(1) для поиска по ID.', 'xp' => 5],
                    ['question' => 'Как определить связь HAS_MANY?', 'type' => 'single', 'options' => ['hasOne()', 'hasMany()', 'belongsTo()', 'hasManyToMany()'], 'correct_answer' => 1, 'explanation' => 'hasMany() для связи один ко многим.', 'xp' => 10],
                    ['question' => 'Что такое eager loading?', 'type' => 'single', 'options' => ['Ленивая загрузка', 'Жадная загрузка связей', 'Кэширование', 'Ленивый старт'], 'correct_answer' => 1, 'explanation' => 'Eager loading загружает связанные данные заранее.', 'xp' => 15],
                    ['question' => 'Как добавить ошибку валидации?', 'type' => 'single', 'options' => ['addError()', 'setError()', 'validate()', 'fail()'], 'correct_answer' => 0, 'explanation' => 'addError() добавляет ошибку к атрибуту.', 'xp' => 10],
                    ['question' => 'Какой хук выполняется после вставки?', 'type' => 'single', 'options' => ['before_insert', 'after_insert', 'before_save', 'after_save'], 'correct_answer' => 1, 'explanation' => 'after_insert выполняется после вставки в БД.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 4: РАБОТА С БД (4 lessons) =====================
        [
            'title' => '4.1 Query Builder',
            'slug' => 'yii3-4-1-query-builder',
            'type' => 'text',
            'sort_order' => 18,
            'is_free' => false,
            'content' => <<<'MARKER'
## Query Builder в Yii3

### Базовые запросы

```php
use Yiisoft\Db\Query\Query;

// SELECT
$query = (new Query())
    ->select(['id', 'name', 'email'])
    ->from('user')
    ->where(['status' => 1])
    ->orderBy(['name' => SORT_ASC])
    ->limit(10);

$users = $query->all(); // все записи
$user = $query->one();  // одна запись
$count = $query->count(); // количество
```

### WHERE условия

```php
$query = (new Query())->from('user');

// Простое условие
$query->where(['status' => 1]);

// AND
$query->where(['and', ['status' => 1], ['>', 'age', 18]]);

// OR
$query->where(['or', ['status' => 1], ['status' => 2]]);

// BETWEEN
$query->where(['between', 'age', 18, 65]);

// IN
$query->where(['in', 'status', [1, 2, 3]]);

// LIKE
$query->where(['like', 'name', '%Иван%']);

// NOT NULL
$query->where(['is not', 'email', null]);
```

### JOIN

```php
$query = (new Query())
    ->select(['u.name', 'p.title'])
    ->from(['u' => 'user'])
    ->leftJoin(['p' => 'post'], 'u.id = p.author_id')
    ->where(['p.status' => 1]);
```

### Группировка и агрегация

```php
$query = (new Query())
    ->select([
        'status',
        'COUNT(*) as total',
        'AVG(age) as avg_age',
    ])
    ->from('user')
    ->groupBy(['status'])
    ->having(['>', 'COUNT(*)', 10]);
```

### Пагинация

```php
$page = 2;
$perPage = 20;

$query = (new Query())
    ->from('user')
    ->where(['status' => 1])
    ->orderBy(['id' => SORT_DESC]);

$users = $query
    ->offset(($page - 1) * $perPage)
    ->limit($perPage)
    ->all();

$total = (clone $query)->count();
$pages = ceil($total / $perPage);
```

### Ключевые выводы
- `Query` для построения SQL-запросов
- `where()` с массивными условиями
- `leftJoin()` для JOIN
- `groupBy()` / `having()` для группировки
- `offset()` / `limit()` для пагинации
### 🏠 Домашнее задание

1. **SELECT** — выполните запрос с select, from, where, orderBy, limit
2. **JOIN** — используйте leftJoin для объединения двух таблиц
3. **Группировка** — выполните группировку с подсчётом (COUNT, AVG)
4. **Пагинация** — реализуйте пагинацию с offset/limit

📤 **Формат сдачи**: Код запросов с Query Builder.

MARKER,
        ],
        [
            'title' => '4.2 Транзакции и миграции',
            'slug' => 'yii3-4-2-transactions-migrations',
            'type' => 'text',
            'sort_order' => 19,
            'is_free' => false,
            'content' => <<<'MARKER'
## Транзакции и миграции

### Транзакции

```php
use Yiisoft\Db\Transaction\Transaction;

$db = $this->db;

// Автоматическая транзакция
$transaction = $db->beginTransaction();

try {
    // Выполняем запросы
    $db->createCommand()
        ->insert('user', ['name' => 'Иван', 'email' => 'ivan@example.com'])
        ->execute();
    
    $userId = $db->getLastInsertID();
    
    $db->createCommand()
        ->insert('profile', ['user_id' => $userId, 'bio' => 'Привет!'])
        ->execute();
    
    $transaction->commit();
} catch (\Exception $e) {
    $transaction->rollBack();
    throw $e;
}
```

### Создание миграции

```bash
# Создание миграции
php yii migrate/create create_user_table

# Применение миграций
php yii migrate

# Откат последней миграции
php yii migrate/down 1

# Откат всех миграций
php yii migrate/down all
```

### Написание миграции

```php
<?php

declare(strict_types=1);

use yii\db\Migration;

class m240101_120000_create_user_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(100)->notNull(),
            'email' => $this->string(255)->notNull()->unique(),
            'password_hash' => $this->string(255)->notNull(),
            'status' => $this->smallInteger()->defaultValue(1),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-user-email', '{{%user}}', 'email', true);
        $this->createIndex('idx-user-status', '{{%user}}', 'status');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%user}}');
    }
}
```

### Сидеры (Seeders)

```php
// database/seeders/UserSeeder.php
<?php

declare(strict_types=1);

namespace Database\Seeders;

use yii\db\Seeder;
use App\Model\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Иван', 'email' => 'ivan@example.com'],
            ['name' => 'Мария', 'email' => 'maria@example.com'],
            ['name' => 'Пётр', 'email' => 'petr@example.com'],
        ];

        foreach ($users as $userData) {
            $user = new User();
            $user->name = $userData['name'];
            $user->email = $userData['email'];
            $user->password_hash = password_hash('password123', PASSWORD_DEFAULT);
            $user->created_at = time();
            $user->save();
        }
    }
}
```

### Ключевые выводы
- `beginTransaction()` / `commit()` / `rollBack()` для транзакций
- `php yii migrate/create` для создания миграций
- `safeUp()` / `safeDown()` для безопасного выполнения
- Сидеры для заполнения тестовыми данными
### 🏠 Домашнее задание

1. **Миграция** — создайте миграцию для таблицы user
2. **Транзакция** — реализуйте перевод средств между счетами через транзакцию
3. **Откат** — проверьте rollBack при ошибке
4. **Сидер** — создайте миграцию-сидер с тестовыми данными

📤 **Формат сдачи**: Код миграций и транзакций.

MARKER,
        ],
        [
            'title' => '4.3 Сидеры и тестовые данные',
            'slug' => 'yii3-4-3-seeders',
            'type' => 'text',
            'sort_order' => 20,
            'is_free' => false,
            'content' => <<<'MARKER'
## Сидеры и тестовые данные

### Создание сидера

```bash
php yii migrate/create seed_user_table
```

### Написание сидера

```php
<?php

declare(strict_types=1);

use yii\db\Migration;

class m240101_120001_seed_user_table extends Migration
{
    public function safeUp(): void
    {
        $users = [
            ['name' => 'Админ', 'email' => 'admin@example.com', 'status' => 1],
            ['name' => 'Модератор', 'email' => 'moder@example.com', 'status' => 1],
            ['name' => 'Пользователь', 'email' => 'user@example.com', 'status' => 1],
        ];

        foreach ($users as $user) {
            $this->insert('{{%user}}', [
                'name' => $user['name'],
                'email' => $user['email'],
                'password_hash' => password_hash('password', PASSWORD_DEFAULT),
                'status' => $user['status'],
                'created_at' => time(),
                'updated_at' => time(),
            ]);
        }
    }

    public function safeDown(): void
    {
        $this->delete('{{%user}}');
    }
}
```

### Faker для генерации данных

```bash
composer require fakerphp/faker
```

```php
<?php

use Faker\Factory;

class m240101_120002_seed_posts extends Migration
{
    public function safeUp(): void
    {
        $faker = Factory::create('ru_RU');
        
        for ($i = 0; $i < 100; $i++) {
            $this->insert('{{%post}}', [
                'title' => $faker->sentence(6),
                'content' => $faker->paragraphs(3, true),
                'author_id' => $faker->numberBetween(1, 3),
                'status' => $faker->randomElement([0, 1]),
                'views' => $faker->numberBetween(0, 10000),
                'created_at' => $faker->dateTimeBetween('-1 year', 'now')->getTimestamp(),
                'updated_at' => $faker->dateTimeBetween('-1 year', 'now')->getTimestamp(),
            ]);
        }
    }
}
```

### Ключевые выводы
- Сидеры — миграции с тестовыми данными
- Faker для генерации реалистичных данных
- `php yii migrate` для применения
- Не используйте сидеры в продакшене
### 🏠 Домашнее задание

1. **Сидер** — создайте сидер для заполнения таблицы post 10 записями
2. **Faker** — установите fakerphp/faker и сгенерируйте 100 постов
3. **Разнообразие** — используйте faker для разных типов данных (name, text, date, number)
4. **Запуск** — выполните php yii migrate и проверьте данные в БД

📤 **Формат сдачи**: Код сидера + скриншот данных в БД.

MARKER,
        ],
        [
            'title' => '4.4 Оптимизация запросов (N+1)',
            'slug' => 'yii3-4-4-optimization',
            'type' => 'text',
            'sort_order' => 21,
            'is_free' => false,
            'content' => <<<'MARKER'
## Оптимизация запросов

### Проблема N+1

```php
// ❌ N+1 запросов!
$posts = Post::find()->all(); // 1 запрос

foreach ($posts as $post) {
    echo $post->author->name; // N запросов (каждый раз запрос к user)
}
```

### Решение: eager loading

```php
// ✅ 2 запроса вместо N+1
$posts = Post::find()
    ->with(['author']) // жадная загрузка
    ->all();

foreach ($posts as $post) {
    echo $post->author->name; // без запроса!
}
```

### Сложные запросы

```php
// JOIN для фильтрации
$posts = Post::find()
    ->joinWith(['author'])
    ->where(['user.status' => 1])
    ->all();

// Подзапросы
$popularPosts = Post::find()
    ->where(['>', 'views', function ($query) {
        return $query->select('AVG(views)')->from('post');
    }])
    ->all();
```

### Кэширование запросов

```php
// Кэширование результата
$posts = Post::find()
    ->cache(3600) // кэш на 1 час
    ->all();

// Кэширование с тегами
$posts = Post::find()
    ->cache(3600, new TagDependency(['tags' => ['post']]))
    ->all();
```

### Профилирование

```php
// Включение профилирования
Yii::beginProfile('my_query');
$query = Post::find()->all();
Yii::endProfile('my_query');

// Просмотр запросов
Yii::$app->db->enableProfiling();
$count = Yii::$app->db->getPDO()->getAttribute(\PDO::ATTR_EMULATE_PREPARES);
```

### Ключевые выводы
- N+1: много запросов вместо одного
- `with()` для eager loading (жадная загрузка)
- `joinWith()` для JOIN и фильтрации
- `cache()` для кэширования результатов
- Профилирование для поиска узких мест
### 🏠 Домашнее задание

1. **N+1** — найдите и исправьте N+1 проблему в своём коде
2. **Eager loading** — используйте with() для оптимизации запросов
3. **Индекс** — создайте индекс в миграции для часто используемого поля
4. **Кэш** — закэшируйте запрос на 1 час через cache()

📤 **Формат сдачи**: Код с оптимизацией запросов.

MARKER,
        ],

        // MODULE 4 QUIZ
        [
            'title' => '📝 Тест: Работа с БД',
            'slug' => 'quiz-yii3-4-database',
            'type' => 'quiz',
            'sort_order' => 22,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 4: Работа с БД',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Как создать миграцию?', 'type' => 'single', 'options' => ['php yii migrate/new', 'php yii migrate/create', 'php yii db:create', 'composer migrate'], 'correct_answer' => 1, 'explanation' => 'php yii migrate/create для создания миграции.', 'xp' => 5],
                    ['question' => 'Что такое N+1 проблема?', 'type' => 'single', 'options' => ['Ошибка синтаксиса', 'Много запросов вместо одного', 'Неверный тип данных', 'Дубликаты в БД'], 'correct_answer' => 1, 'explanation' => 'N+1 — проблема, когда каждый запрос в цикле создаёт новый запрос к БД.', 'xp' => 15],
                    ['question' => 'Как сделать eager loading?', 'type' => 'single', 'options' => ['join()', 'with()', 'load()', 'include()'], 'correct_answer' => 1, 'explanation' => 'with() для жадной загрузки связей.', 'xp' => 10],
                    ['question' => 'Как начать транзакцию?', 'type' => 'single', 'options' => ['begin()', 'startTransaction()', 'beginTransaction()', 'lock()'], 'correct_answer' => 2, 'explanation' => 'beginTransaction() для начала транзакции.', 'xp' => 10],
                    ['question' => 'Как кэшировать запрос?', 'type' => 'single', 'options' => ['cache()', 'remember()', 'memo()', 'redis()'], 'correct_answer' => 0, 'explanation' => 'cache() для кэширования результата запроса.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 5: ПРЕДСТАВЛЕНИЯ И ШАБЛОНЫ (4 lessons) =====================
        [
            'title' => '5.1 Шаблонизаторы: PHP-виджеты и Twig',
            'slug' => 'yii3-5-1-templates',
            'type' => 'text',
            'sort_order' => 23,
            'is_free' => false,
            'content' => <<<'MARKER'
## Шаблонизаторы в Yii3

### PHP-виджеты (по умолчанию)

```php
<!-- app/View/site/index.php -->
<?php declare(strict_types=1); ?>

<h1><?= $title ?></h1>

<?php foreach ($posts as $post): ?>
    <article>
        <h2><?= htmlspecialchars($post['title']) ?></h2>
        <p><?= htmlspecialchars($post['content']) ?></p>
        <time><?= date('d.m.Y H:i', $post['created_at']) ?></time>
    </article>
<?php endforeach; ?>
```

### Twig (альтернатива)

```bash
composer require yiisoft/yii2-twig
```

```twig
{# app/View/site/index.twig #}
<h1>{{ title }}</h1>

{% for post in posts %}
    <article>
        <h2>{{ post.title|e }}</h2>
        <p>{{ post.content|e }}</p>
        <time>{{ post.created_at|date('d.m.Y H:i') }}</time>
    </article>
{% endfor %}
```

### Макеты (Layouts)

```php
<!-- app/View/layouts/main.php -->
<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $this->title ?></title>
    <?php $this->head() ?>
</head>
<body>
    <header>
        <nav>
            <a href="/">Главная</a>
            <a href="/blog">Блог</a>
            <a href="/about">О нас</a>
        </nav>
    </header>
    
    <main>
        <?= $content ?>
    </main>
    
    <footer>
        <p>&copy; <?= date('Y') ?> Мой сайт</p>
    </footer>
    
    <?php $this->body() ?>
</body>
</html>
```

### Использование макета

```php
// app/Controller/SiteController.php
public function actionIndex(): string
{
    return $this->render('index', [
        'title' => 'Главная',
        'posts' => $posts,
    ], 'layouts/main');
}
```

### Ключевые выводы
- PHP-виджеты — стандартный шаблонизатор
- Twig — альтернатива с простым синтаксисом
- Макеты (`layouts/`) для общей структуры страниц
- `$this->title`, `$this->head()`, `$this->body()` для макета
### 🏠 Домашнее задание

1. **Макет** — создайте layout с header, main, footer
2. **Рендер** — используйте разные макеты для разных страниц
3. **Twig** — установите yiisoft/yii2-twig и напишите шаблон на Twig
4. **Сравнение** — какой шаблонизатор вам нравится больше и почему?

📤 **Формат сдачи**: Код макета и шаблонов.

MARKER,
        ],
        [
            'title' => '5.2 Виджеты: создание и использование',
            'slug' => 'yii3-5-2-widgets',
            'type' => 'text',
            'sort_order' => 24,
            'is_free' => false,
            'content' => <<<'MARKER'
## Виджеты в Yii3

### Что такое виджет

Виджет — переиспользуемый компонент для отображения данных (меню, формы, таблицы и т.д.).

### Использование виджета

```php
// app/View/site/index.php
<?php

use App\Widget\Menu;
use App\Widget\Alert;

// Виджет меню
echo Menu::widget([
    'items' => [
        ['label' => 'Главная', 'url' => '/'],
        ['label' => 'Блог', 'url' => '/blog'],
        ['label' => 'О нас', 'url' => '/about'],
    ],
]);

// Flash-сообщения
if (Yii::$app->session->hasFlash('success')) {
    echo Alert::widget([
        'type' => 'success',
        'message' => Yii::$app->session->getFlash('success'),
    ]);
}
?>
```

### Создание виджета

```php
// app/Widget/Menu.php
<?php

declare(strict_types=1);

namespace App\Widget;

class Menu
{
    public array $items = [];
    public string $tag = 'ul';
    public string $itemTag = 'li';

    public static function widget(array $config = []): string
    {
        $widget = new self();
        foreach ($config as $key => $value) {
            $widget->$key = $value;
        }
        return $widget->run();
    }

    public function run(): string
    {
        $html = "<{$this->tag}>";
        
        foreach ($this->items as $item) {
            $label = htmlspecialchars($item['label']);
            $url = htmlspecialchars($item['url']);
            $html .= "<{$this->itemTag}><a href=\"{$url}\">{$label}</a></{$this->itemTag}>";
        }
        
        $html .= "</{$this->tag}>";
        
        return $html;
    }
}
```

### Виджет формы

```php
// app/Widget/ActiveForm.php
<?php

declare(strict_types=1);

namespace App\Widget;

class ActiveForm
{
    private string $form = '';
    
    public function begin(array $config = []): self
    {
        $action = $config['action'] ?? '';
        $method = $config['method'] ?? 'post';
        
        $this->form = "<form action=\"{$action}\" method=\"{$method}\">";
        $this->form .= '<input type="hidden" name="_csrf" value="' . Yii::$app->request->csrfToken . '">';
        
        return $this;
    }
    
    public function field($model, string $attribute): string
    {
        $value = htmlspecialchars((string)($model->$attribute ?? ''));
        $label = $model->getAttributeLabel($attribute);
        
        return "<div class=\"form-group\">
            <label>{$label}</label>
            <input type=\"text\" name=\"{$attribute}\" value=\"{$value}\" class=\"form-control\">
        </div>";
    }
    
    public function end(): string
    {
        $this->form .= '</form>';
        $html = $this->form;
        $this->form = '';
        return $html;
    }
}
```

### Ключевые выводы
- Виджеты — переиспользуемые компоненты
- `widget()` статический метод для запуска
- `run()` для генерации HTML
- Активные формы для валидации
### 🏠 Домашнее задание

1. **Виджет меню** — создайте виджет Menu с настраиваемыми пунктами
2. **Виджет Alert** — создайте виджет для flash-сообщений
3. **ActiveForm** — создайте виджет формы с поддержкой валидации
4. **Использование** — примените виджеты в шаблонах

📤 **Формат сдачи**: Код виджетов + примеры использования.

MARKER,
        ],
        [
            'title' => '5.3 Ассеты: AssetBundle, CSS, JS',
            'slug' => 'yii3-5-3-assets',
            'type' => 'text',
            'sort_order' => 25,
            'is_free' => false,
            'content' => <<<'MARKER'
## Управление ассетами в Yii3

### AssetBundle

```php
// app/Asset/AppAsset.php
<?php

declare(strict_types=1);

namespace App\Asset;

use Yiisoft\Yii\Web\Asset\AssetBundle;

class AppAsset extends AssetBundle
{
    public string $basePath = '@webroot';
    public string $baseUrl = '@web';
    
    public array $css = [
        'css/site.css',
    ];
    
    public array $js = [
        'js/site.js',
    ];
    
    public array $depends = [
        // Зависимости (Bootstrap, jQuery и т.д.)
    ];
}
```

### Регистрация ассетов

```php
// В контроллере
AppAsset::register($this->getView());

// Или в макете
<?php
use App\Asset\AppAsset;
AppAsset::register($this);
?>
```

### Подключение CDN

```php
// app/Asset/BootstrapAsset.php
class BootstrapAsset extends AssetBundle
{
    public array $css = [
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css',
    ];
    public array $js = [
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js',
    ];
    public array $options = [
        'position' => \Yiisoft\View\View::POS_HEAD,
    ];
}
```

### CSS/JS в шаблоне

```php
<!-- В head -->
<?php $this->registerCssFile('https://cdn.example.com/custom.css'); ?>
<?php $this->registerJsFile('https://cdn.example.com/custom.js', [
    'position' => \Yiisoft\View\View::POS_END,
]); ?>

<!-- Inline CSS -->
<?php $this->registerCss('
    .custom-class {
        color: red;
        font-size: 16px;
    }
'); ?>

<!-- Inline JS -->
<?php $this->registerJs('
    console.log("Hello from Yii3!");
', \Yiisoft\View\View::POS_END); ?>
```

### Ключевые выводы
- `AssetBundle` для группировки ассетов
- `$css`, `$js`, `$depends` свойства
- `register()` для подключения
- CDN для внешних библиотек
- `$this->registerCss()` / `$this->registerJs()` для inline
### 🏠 Домашнее задание

1. **AssetBundle** — создайте AppAsset с CSS и JS файлами
2. **CDN** — подключите Bootstrap через CDN
3. **Inline** — используйте registerCss() и registerJs() в шаблоне
4. **Зависимости** — настройте зависимости между AssetBundle (через $depends)

📤 **Формат сдачи**: Код AssetBundle + скриншот страницы со стилями.

MARKER,
        ],
        [
            'title' => '5.4 Тайлы и темы',
            'slug' => 'yii3-5-4-themes',
            'type' => 'text',
            'sort_order' => 26,
            'is_free' => false,
            'content' => <<<'MARKER'
## Тайлы и темы в Yii3

### Что такое тайлы

Тайлы — переиспользуемые фрагменты HTML (хедер, футер, сайдбар).

### Создание тайла

```php
<!-- app/View/widgets/sidebar.php -->
<?php declare(strict_types=1); ?>

<aside class="sidebar">
    <h3>Категории</h3>
    <ul>
        <?php foreach ($categories as $category): ?>
            <li>
                <a href="/category/<?= $category['id'] ?>">
                    <?= htmlspecialchars($category['name']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</aside>
```

### Использование тайла

```php
<!-- app/View/site/index.php -->
<div class="content">
    <?= $this->render('widgets/sidebar', ['categories' => $categories]) ?>
    
    <main>
        <?php foreach ($posts as $post): ?>
            <article>...</article>
        <?php endforeach; ?>
    </main>
</div>
```

### Темы

```php
// config/web.php
return [
    'view' => [
        'themes' => [
            'basic' => [
                'layout' => 'layouts/basic',
                'path' => '@app/View/themes/basic',
            ],
            'dark' => [
                'layout' => 'layouts/dark',
                'path' => '@app/View/themes/dark',
            ],
        ],
    ],
];
```

### Переключение тем

```php
// В контроллере
Yii::$app->view->theme = 'dark';

// Или в конфигурации
return [
    'view' => [
        'theme' => 'basic',
    ],
];
```

### Ключевые выводы
- Тайлы — переиспользуемые фрагменты шаблонов
- `$this->render()` для рендеринга тайлов
- Темы для визуальных стилей
- Переключение тем динамически
### 🏠 Домашнее задание

1. **Тайлы** — создайте тайл sidebar.php и используйте его через render()
2. **Тема** — создайте тему dark с тёмным макетом
3. **Переключение** — реализуйте переключение темы в контроллере
4. **Настройки** — сохраняйте выбранную тему в сессии

📤 **Формат сдачи**: Код тайлов и темы + скриншот.

MARKER,
        ],

        // MODULE 5 QUIZ
        [
            'title' => '📝 Тест: Представления и шаблоны',
            'slug' => 'quiz-yii3-5-views',
            'type' => 'quiz',
            'sort_order' => 27,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 5: Представления',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Где находятся макеты?', 'type' => 'single', 'options' => ['app/layouts/', 'app/View/layouts/', 'views/layouts/', 'src/layouts/'], 'correct_answer' => 1, 'explanation' => 'Макеты в app/View/layouts/', 'xp' => 5],
                    ['question' => 'Как подключить виджет?', 'type' => 'single', 'options' => ['Widget::new()', 'Widget::widget()', 'Widget::run()', 'include Widget'], 'correct_answer' => 1, 'explanation' => 'Widget::widget() для запуска виджета.', 'xp' => 10],
                    ['question' => 'Что такое AssetBundle?', 'type' => 'single', 'options' => ['Пакет CSS/JS', 'Класс для управления ассетами', 'Менеджер пакетов', 'Библиотека'], 'correct_answer' => 1, 'explanation' => 'AssetBundle группирует CSS и JS файлы.', 'xp' => 10],
                    ['question' => 'Как вывести flash-сообщение?', 'type' => 'single', 'options' => ['session->getFlash()', 'session->flash()', 'getFlash()', 'flash()'], 'correct_answer' => 0, 'explanation' => 'session->getFlash() для получения flash-сообщения.', 'xp' => 15],
                    ['question' => 'Как использовать Twig?', 'type' => 'single', 'options' => ['По умолчанию', 'Установить пакет', 'Включить в конфиге', 'Написать расширение'], 'correct_answer' => 1, 'explanation' => 'Нужно установить yiisoft/yii2-twig.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 6: АУТЕНТИФИКАЦИЯ И АВТОРИЗАЦИЯ (4 lessons) =====================
        [
            'title' => '6.1 Identity и пользователи',
            'slug' => 'yii3-6-1-identity',
            'type' => 'text',
            'sort_order' => 28,
            'is_free' => false,
            'content' => <<<'MARKER'
## Аутентификация в Yii3

### Что такое Identity

Identity — интерфейс для аутентификации пользователя. Yii3 использует `IdentityInterface`:

```php
// app/Model/User.php
<?php

declare(strict_types=1);

namespace App\Model;

use Yiisoft\Security\Identity;
use Yiisoft\Security\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public function getId(): int|string|null
    {
        return $this->id;
    }

    public function getClaims(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'status' => $this->status,
        ];
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function validatePassword(string $password): bool
    {
        return password_verify($password, $this->password_hash);
    }

    public static function findIdentity(int|string $id): ?IdentityInterface
    {
        return static::findOne(['id' => $id, 'status' => 1]);
    }

    public static function findIdentityByAccessToken(string $token, ?string $type = null): ?IdentityInterface
    {
        throw new NotSupportedException('Аутентификация по токену не поддерживается');
    }
}
```

### Регистрация

```php
// app/Controller/SiteController.php
public function actionRegister(): string|\Psr\Http\Message\ResponseInterface
{
    $model = new RegistrationForm();
    
    if ($this->request->isPost && $model->load($this->request->post()) && $model->validate()) {
        $user = new User();
        $user->name = $model->name;
        $user->email = $model->email;
        $user->password_hash = password_hash($model->password, PASSWORD_DEFAULT);
        $user->status = 1;
        $user->created_at = time();
        $user->save();
        
        // Автоматический вход
        Yii::$app->user->login($user);
        
        return $this->redirect('/');
    }
    
    return $this->render('register', ['model' => $model]);
}
```

### Вход

```php
public function actionLogin(): string|\Psr\Http\Message\ResponseInterface
{
    $model = new LoginForm();
    
    if ($this->request->isPost && $model->load($this->request->post()) && $model->validate()) {
        $user = User::find()
            ->where(['email' => $model->email])
            ->one();
        
        if ($user && $user->validatePassword($model->password)) {
            Yii::$app->user->login($user);
            return $this->redirect('/');
        }
        
        $model->addError('password', 'Неверный email или пароль');
    }
    
    return $this->render('login', ['model' => $model]);
}
```

### Выход

```php
public function actionLogout(): \Psr\Http\Message\ResponseInterface
{
    Yii::$app->user->logout();
    return $this->redirect('/');
}
```

### Ключевые выводы
- `IdentityInterface` для аутентификации
- `findIdentity()` для поиска по ID
- `validatePassword()` для проверки пароля
- `Yii::$app->user->login()` для входа
- `Yii::$app->user->logout()` для выхода
### 🏠 Домашнее задание

1. **Identity** — реализуйте IdentityInterface в модели User
2. **Регистрация** — создайте форму и экшен для регистрации
3. **Вход** — создайте форму логина с проверкой пароля
4. **Выход** — добавьте кнопку выхода с logout()

📤 **Формат сдачи**: Полный код аутентификации.

MARKER,
        ],
        [
            'title' => '6.2 RBAC: роли и разрешения',
            'slug' => 'yii3-6-2-rbac',
            'type' => 'text',
            'sort_order' => 29,
            'is_free' => false,
            'content' => <<<'MARKER'
## RBAC в Yii3

### Что такое RBAC

RBAC (Role-Based Access Control) — система контроля доступа на основе ролей.

### Настройка RBAC

```php
// config/web.php
return [
    'authManager' => [
        'class' => \Yiisoft\rbac\DbManager::class,
    ],
];
```

### Создание ролей и разрешений

```php
<?php

use Yiisoft\Yii\Rbac\DbManager;
use Yiisoft\Yii\Rbac\Item;

class RbacController extends \Yiisoft\Web\Controller\AbstractController
{
    public function actionInit(): string
    {
        /** @var DbManager $authManager */
        $authManager = Yii::$app->authManager;
        
        // Удаляем старые роли
        $authManager->removeAll();
        
        // Разрешения
        $createPost = $authManager->createPermission('createPost');
        $createPost->description = 'Создание постов';
        $authManager->add($createPost);
        
        $updatePost = $authManager->createPermission('updatePost');
        $updatePost->description = 'Обновление постов';
        $authManager->add($updatePost);
        
        $deletePost = $authManager->createPermission('deletePost');
        $deletePost->description = 'Удаление постов';
        $authManager->add($deletePost);
        
        // Роль user
        $user = $authManager->createRole('user');
        $user->description = 'Пользователь';
        $authManager->add($user);
        $authManager->addChild($user, $createPost);
        
        // Роль admin
        $admin = $authManager->createRole('admin');
        $admin->description = 'Администратор';
        $authManager->add($admin);
        $authManager->addChild($admin, $user); // admin наследует права user
        $authManager->addChild($admin, $updatePost);
        $authManager->addChild($admin, $deletePost);
        
        // Назначение роли пользователю
        $authManager->assign($user, 1); // user_id = 1
        
        return $this->render('init');
    }
}
```

### Проверка разрешений

```php
// В контроллере
public function actionCreate(): string
{
    if (!Yii::$app->user->can('createPost')) {
        throw new \Yiisoft\Web\ForbiddenHttpException('Нет прав');
    }
    
    // ... создание поста
}

// В шаблоне
<?php if (Yii::$app->user->can('updatePost')): ?>
    <a href="/post/update?id=<?= $post['id'] ?>">Редактировать</a>
<?php endif; ?>
```

### Проверка роли

```php
// Проверка роли
if (Yii::$app->user->can('admin')) {
    echo 'Вы администратор';
}

// Проверка роли через claims
$user = Yii::$app->user->getIdentity();
if ($user->getStatus() === 1) {
    echo 'Активный пользователь';
}
```

### Ключевые выводы
- RBAC: роли, разрешения, дети
- `createRole()` / `createPermission()` для создания
- `addChild()` для наследования
- `can()` для проверки разрешений
- `assign()` для назначения роли пользователю
### 🏠 Домашнее задание

1. **Роли** — создайте роли user и admin с разными разрешениями
2. **Разрешения** — добавьте разрешения createPost, updatePost, deletePost
3. **Назначение** — назначьте роли пользователям через assign()
4. **Проверка** — используйте can() в контроллере и шаблоне

📤 **Формат сдачи**: Код RBAC + примеры проверки.

MARKER,
        ],
        [
            'title' => '6.3 Социальная авторизация',
            'slug' => 'yii3-6-3-social-auth',
            'type' => 'text',
            'sort_order' => 30,
            'is_free' => false,
            'content' => <<<'MARKER'
## Социальная авторизация

### Что такое социальная авторизация

Позволяет пользователям входить через Google, GitHub, Facebook и другие сервисы.

### Настройка

```bash
composer require yiisoft/yii2-authclient
```

```php
// config/web.php
return [
    'authClientCollection' => [
        'class' => \yii\authclient\Collection::class,
        'clients' => [
            'google' => [
                'class' => \yii\authclient\clients\Google::class,
                'clientId' => $_ENV['GOOGLE_CLIENT_ID'],
                'clientSecret' => $_ENV['GOOGLE_CLIENT_SECRET'],
            ],
            'github' => [
                'class' => \yii\authclient\clients\GitHub::class,
                'clientId' => $_ENV['GITHUB_CLIENT_ID'],
                'clientSecret' => $_ENV['GITHUB_CLIENT_SECRET'],
            ],
        ],
    ],
];
```

### Контроллер авторизации

```php
class AuthController extends AbstractController
{
    public function actionLogin(): \Psr\Http\Message\ResponseInterface
    {
        $client = $this->getAuthClient('google');
        
        $userAttributes = $client->getUserAttributes();
        
        // Поиск или создание пользователя
        $user = User::find()
            ->where(['social_id' => $userAttributes['id'], 'provider' => 'google'])
            ->one();
        
        if ($user === null) {
            $user = new User();
            $user->name = $userAttributes['name'];
            $user->email = $userAttributes['email'];
            $user->social_id = $userAttributes['id'];
            $user->provider = 'google';
            $user->save();
        }
        
        Yii::$app->user->login($user);
        return $this->redirect('/');
    }
}
```

### Ключевые выводы
- `yii2-authclient` для социальной авторизации
- Google, GitHub, Facebook и другие провайдеры
- Сохранение `social_id` и `provider` в БД
- Автоматическое создание пользователя при первом входе
### 🏠 Домашнее задание

1. **Установка** — установите yiisoft/yii2-authclient
2. **Google** — настройте вход через Google (получите clientId и clientSecret)
3. **GitHub** — настройте вход через GitHub
4. **Обработка** — создайте контроллер для обработки OAuth ответа

📤 **Формат сдачи**: Код социальной авторизации + скриншот кнопок входа.

MARKER,
        ],
        [
            'title' => '6.4 Двухфакторная аутентификация',
            'slug' => 'yii3-6-4-2fa',
            'type' => 'text',
            'sort_order' => 31,
            'is_free' => false,
            'content' => <<<'MARKER'
## Двухфакторная аутентификация (2FA)

### Что такое 2FA

Двухфакторная аутентификация добавляет второй уровень защиты: после пароля пользователь вводит код из приложения (Google Authenticator, Authy).

### Реализация

```bash
composer requirepramsey/yii2-google-authenticator
```

```php
class TwoFactorController extends AbstractController
{
    public function actionSetup(): string
    {
        $user = Yii::$app->user->getIdentity();
        $secret = \PragmaRX\GoogleAuthenticator\GoogleAuthenticator::create()->generateSecretKey();
        
        $qrCodeUrl = \PragmaRX\GoogleAuthenticator\GoogleAuthenticator::create()
            ->getQRCodeUrl(
                'MyApp',
                $user->email,
                $secret
            );
        
        return $this->render('setup', [
            'secret' => $secret,
            'qrCodeUrl' => $qrCodeUrl,
        ]);
    }
    
    public function actionVerify(): string
    {
        $model = new TwoFactorForm();
        
        if ($this->request->isPost && $model->load($this->request->post())) {
            $user = Yii::$app->user->getIdentity();
            
            $authenticator = \PragmaRX\GoogleAuthenticator\GoogleAuthenticator::create();
            
            if ($authenticator->verifyKey($user->two_factor_secret, $model->code)) {
                $user->two_factor_enabled = true;
                $user->save();
                
                return $this->redirect('/profile');
            }
            
            $model->addError('code', 'Неверный код');
        }
        
        return $this->render('verify', ['model' => $model]);
    }
}
```

### Middleware для 2FA

```php
class TwoFactorMiddleware implements MiddlewareInterface
{
    public function process(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {
        $user = $request->getAttribute('user');
        
        if ($user && $user->two_factor_enabled && !$user->two_factor_verified) {
            return new RedirectResponse('/two-factor/verify');
        }
        
        return $handler->handle($request);
    }
}
```

### Ключевые выводы
- 2FA добавляет второй уровень защиты
- Google Authenticator / Authy для генерации кодов
- `verifyKey()` для проверки кода
- Middleware для принудительной проверки
### 🏠 Домашнее задание

1. **2FA** — реализуйте настройку двухфакторной аутентификации
2. **QR-код** — сгенерируйте QR-код для Google Authenticator
3. **Проверка** — создайте экшен для проверки кода
4. **Middleware** — создайте middleware для принудительной проверки 2FA

📤 **Формат сдачи**: Код 2FA + скриншот настройки.

MARKER,
        ],

        // MODULE 6 QUIZ
        [
            'title' => '📝 Тест: Аутентификация и авторизация',
            'slug' => 'quiz-yii3-6-auth',
            'type' => 'quiz',
            'sort_order' => 32,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 6: Аутентификация',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой интерфейс нужен для аутентификации?', 'type' => 'single', 'options' => ['AuthInterface', 'IdentityInterface', 'UserInterface', 'LoginInterface'], 'correct_answer' => 1, 'explanation' => 'IdentityInterface для аутентификации.', 'xp' => 10],
                    ['question' => 'Как проверить разрешение?', 'type' => 'single', 'options' => ['can()', 'check()', 'allow()', 'permit()'], 'correct_answer' => 0, 'explanation' => 'can() для проверки разрешений.', 'xp' => 10],
                    ['question' => 'Что такое RBAC?', 'type' => 'single', 'options' => ['Авторизация по IP', 'Контроль доступа на основе ролей', 'Шифрование паролей', 'Сессии'], 'correct_answer' => 1, 'explanation' => 'RBAC — Role-Based Access Control.', 'xp' => 15],
                    ['question' => 'Как войти через социальную сеть?', 'type' => 'single', 'options' => ['yii2-authclient', 'yii2-social', 'yii2-login', 'yii2-oauth'], 'correct_answer' => 0, 'explanation' => 'yii2-authclient для социальной авторизации.', 'xp' => 10],
                    ['question' => 'Как проверить пароль?', 'type' => 'single', 'options' => ['password_verify()', 'checkPassword()', 'validate()', 'verify()'], 'correct_answer' => 0, 'explanation' => 'password_verify() для проверки хеша пароля.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 7: REST API (4 lessons) =====================
        [
            'title' => '7.1 REST-контроллеры и сериализация',
            'slug' => 'yii3-7-1-rest-controllers',
            'type' => 'text',
            'sort_order' => 33,
            'is_free' => false,
            'content' => <<<'MARKER'
## REST API в Yii3

### REST-контроллер

```php
// app/Controller/Api/PostController.php
<?php

declare(strict_types=1);

namespace App\Controller\Api;

use App\Model\Post;
use App\Repository\PostRepository;
use Yiisoft\Data\Reader\ArrayDataReader;
use Yiisoft\Yii\Web\Controller\AbstractController;

class PostController extends AbstractController
{
    public function __construct(
        private PostRepository $postRepository,
    ) {
        parent::__construct();
    }

    // GET /api/posts
    public function actionIndex(): array
    {
        $posts = $this->postRepository->findAll();
        
        return [
            'data' => $posts,
            'total' => count($posts),
        ];
    }

    // GET /api/posts/{id}
    public function actionView(int $id): array
    {
        $post = $this->postRepository->find($id);
        
        if ($post === null) {
            $this->response->setStatusCode(404);
            return ['error' => 'Post not found'];
        }
        
        return ['data' => $post];
    }

    // POST /api/posts
    public function actionCreate(): array
    {
        $data = json_decode($this->request->getBody(), true);
        
        $model = new Post();
        $model->load($data);
        
        if ($model->validate()) {
            $this->postRepository->save($model);
            
            $this->response->setStatusCode(201);
            return ['data' => $model, 'message' => 'Post created'];
        }
        
        $this->response->setStatusCode(422);
        return ['errors' => $model->getErrors()];
    }

    // PUT /api/posts/{id}
    public function actionUpdate(int $id): array
    {
        $model = $this->postRepository->find($id);
        
        if ($model === null) {
            $this->response->setStatusCode(404);
            return ['error' => 'Post not found'];
        }
        
        $data = json_decode($this->request->getBody(), true);
        $model->load($data);
        
        if ($model->validate()) {
            $this->postRepository->save($model);
            return ['data' => $model, 'message' => 'Post updated'];
        }
        
        $this->response->setStatusCode(422);
        return ['errors' => $model->getErrors()];
    }

    // DELETE /api/posts/{id}
    public function actionDelete(int $id): array
    {
        $model = $this->postRepository->find($id);
        
        if ($model === null) {
            $this->response->setStatusCode(404);
            return ['error' => 'Post not found'];
        }
        
        $this->postRepository->delete($id);
        $this->response->setStatusCode(204);
        return ['message' => 'Post deleted'];
    }
}
```

### Маршруты API

```php
// config/routes.php
use Yiisoft\Router\Route;

Route::prefix('api')
    ->group(function () {
        Route::get('/posts', 'api/post/index')->name('api/post/index');
        Route::get('/posts/{id}', 'api/post/view')->name('api/post/view');
        Route::post('/posts', 'api/post/create')->name('api/post/create');
        Route::put('/posts/{id}', 'api/post/update')->name('api/post/update');
        Route::delete('/posts/{id}', 'api/post/delete')->name('api/post/delete');
    });
```

### Ключевые выводы
- REST-контроллеры возвращают массивы
- HTTP-методы: GET, POST, PUT, DELETE
- Статус-коды: 200, 201, 204, 404, 422
- JSON для всех ответов
### 🏠 Домашнее задание

1. **REST** — создайте REST-контроллер для модели Post
2. **CRUD** — реализуйте все CRUD операции через REST
3. **Статусы** — используйте правильные HTTP статус-коды
4. **JSON** — возвращайте структурированные JSON-ответы

📤 **Формат сдачи**: Код REST API + тесты через curl/Postman.

MARKER,
        ],
        [
            'title' => '7.2 Аутентификация API (JWT, токены)',
            'slug' => 'yii3-7-2-api-auth',
            'type' => 'text',
            'sort_order' => 34,
            'is_free' => false,
            'content' => <<<'MARKER'
## Аутентификация API

### JWT (JSON Web Tokens)

```bash
composer require firebase/php-jwt
```

### Генерация токена

```php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthController extends AbstractController
{
    private string $secretKey = 'your-secret-key';
    private string $algorithm = 'HS256';

    public function actionLogin(): array
    {
        $email = $this->request->post('email');
        $password = $this->request->post('password');
        
        $user = User::find()->where(['email' => $email])->one();
        
        if ($user === null || !$user->validatePassword($password)) {
            $this->response->setStatusCode(401);
            return ['error' => 'Invalid credentials'];
        }
        
        $payload = [
            'iss' => 'myapp',
            'iat' => time(),
            'exp' => time() + 3600, // 1 час
            'sub' => $user->id,
        ];
        
        $token = JWT::encode($payload, $this->secretKey, $this->algorithm);
        
        return [
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ];
    }
}
```

### Проверка токена (Middleware)

```php
class JwtAuthMiddleware implements MiddlewareInterface
{
    private string $secretKey = 'your-secret-key';
    private string $algorithm = 'HS256';

    public function process(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {
        $authHeader = $request->getHeaderLine('Authorization');
        
        if (empty($authHeader) || !str_starts_with($authHeader, 'Bearer ')) {
            return new JsonResponse(['error' => 'Unauthorized'], 401);
        }
        
        $token = substr($authHeader, 7);
        
        try {
            $decoded = JWT::decode($token, new Key($this->secretKey, $this->algorithm));
            
            $user = User::findIdentity($decoded->sub);
            
            if ($user === null) {
                return new JsonResponse(['error' => 'User not found'], 401);
            }
            
            $request = $request->withAttribute('user', $user);
            
            return $handler->handle($request);
            
        } catch (\Exception $e) {
            return new JsonResponse(['error' => 'Invalid token'], 401);
        }
    }
}
```

### Использование в маршрутах

```php
Route::prefix('api')
    ->middleware([\App\Middleware\JwtAuthMiddleware::class])
    ->group(function () {
        Route::get('/posts', 'api/post/index')->name('api/post/index');
        Route::post('/posts', 'api/post/create')->name('api/post/create');
    });
```

### Ключевые выводы
- JWT для stateless аутентификации
- `Authorization: Bearer {token}` в заголовке
- Middleware для проверки токена
- Токен содержит user_id и время истечения
### 🏠 Домашнее задание

1. **JWT** — установите firebase/php-jwt, настройте генерацию токенов
2. **Логин** — создайте POST /api/login, возвращающий JWT токен
3. **Middleware** — создайте JwtAuthMiddleware для проверки токена
4. **Защита** — защитите REST-маршруты с помощью middleware

📤 **Формат сдачи**: Код JWT аутентификации + тесты.

MARKER,
        ],
        [
            'title' => '7.3 Версионирование API',
            'slug' => 'yii3-7-3-api-versioning',
            'type' => 'text',
            'sort_order' => 35,
            'is_free' => false,
            'content' => <<<'MARKER'
## Версионирование API

### Зачем версионировать

Версионирование позволяет вносить изменения в API без ломки существующих клиентов.

### URL-версионирование

```php
// config/routes.php
Route::prefix('api/v1')
    ->group(function () {
        Route::get('/posts', 'api/v1/post/index')->name('api/v1/post/index');
        Route::get('/posts/{id}', 'api/v1/post/view')->name('api/v1/post/view');
    });

Route::prefix('api/v2')
    ->group(function () {
        Route::get('/posts', 'api/v2/post/index')->name('api/v2/post/index');
        Route::get('/posts/{id}', 'api/v2/post/view')->name('api/v2/post/view');
    });
```

### Заголовок версии

```php
class VersionMiddleware implements MiddlewareInterface
{
    public function process(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {
        $version = $request->getHeaderLine('Accept-Version') ?? '1.0';
        
        $request = $request->withAttribute('api_version', $version);
        
        return $handler->handle($request);
    }
}
```

### Ответ с версией

```php
// API v1
public function actionIndex(): array
{
    $posts = $this->postRepository->findAll();
    return [
        'version' => '1.0',
        'data' => $posts,
    ];
}

// API v2 (с пагинацией)
public function actionIndex(): array
{
    $page = (int)($this->request->get('page') ?? 1);
    $perPage = (int)($this->request->get('per_page') ?? 20);
    
    $posts = $this->postRepository->findAllPaginated($page, $perPage);
    
    return [
        'version' => '2.0',
        'data' => $posts['items'],
        'pagination' => [
            'total' => $posts['total'],
            'page' => $page,
            'per_page' => $perPage,
        ],
    ];
}
```

### Ключевые выводы
- URL-версионирование: `/api/v1/posts`, `/api/v2/posts`
- Header-версионирование: `Accept-Version: 2.0`
- Каждая версия — отдельный контроллер
- Старые версии поддерживаются какое-то время
### 🏠 Домашнее задание

1. **V1** — создайте API v1 с базовым функционалом
2. **V2** — создайте API v2 с пагинацией и дополнительными полями
3. **Маршруты** — настройте маршруты для v1 и v2 с разными префиксами
4. **Миграция** — напишите план миграции клиентов с v1 на v2

📤 **Формат сдачи**: Код двух версий API + план миграции.

MARKER,
        ],
        [
            'title' => '7.4 Swagger/OpenAPI документация',
            'slug' => 'yii3-7-4-swagger',
            'type' => 'text',
            'sort_order' => 36,
            'is_free' => false,
            'content' => <<<'MARKER'
## Swagger/OpenAPI документация

### Что такое OpenAPI

OpenAPI (Swagger) — стандарт для документирования REST API. Автоматически генерирует интерактивную документацию.

### Установка

```bash
composer require yiisoft/yii2-swagger
```

### Настройка

```php
// config/web.php
return [
    'swagger' => [
        'class' => \yii\swagger\Module::class,
        'paths' => ['@app/Controller/Api'],
    ],
];
```

### Аннотации в контроллере

```php
/**
 * @OA\Info(title="My API", version="1.0")
 */
class PostController extends AbstractController
{
    /**
     * @OA\Get(
     *     path="/api/posts",
     *     summary="Список постов",
     *     @OA\Response(response=200, description="Успешный ответ")
     * )
     */
    public function actionIndex(): array
    {
        // ...
    }

    /**
     * @OA\Get(
     *     path="/api/posts/{id}",
     *     summary="Получить пост",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Пост найден"),
     *     @OA\Response(response=404, description="Пост не найден")
     * )
     */
    public function actionView(int $id): array
    {
        // ...
    }
}
```

### Доступ к документации

Откройте: `http://localhost:8080/swagger`

### Ключевые выводы
- OpenAPI для документирования REST API
- Аннотации `@OA\Get`, `@OA\Post` в PHPDoc
- Автоматическая генерация документации
- Интерактивный UI для тестирования API
### 🏠 Домашнее задание

1. **Setup** — установите yiisoft/yii2-swagger и настройте модуль
2. **Аннотации** — добавьте @OA аннотации ко всем REST-эндпоинтам
3. **Описание** — добавьте описание API, версию, автора
4. **Тест** — откройте /swagger и проверьте интерактивную документацию

📤 **Формат сдачи**: Скриншот Swagger UI с документацией.

MARKER,
        ],

        // MODULE 7 QUIZ
        [
            'title' => '📝 Тест: REST API',
            'slug' => 'quiz-yii3-7-api',
            'type' => 'quiz',
            'sort_order' => 37,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 7: REST API',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой HTTP-метод для создания?', 'type' => 'single', 'options' => ['GET', 'POST', 'PUT', 'DELETE'], 'correct_answer' => 1, 'explanation' => 'POST для создания ресурса.', 'xp' => 5],
                    ['question' => 'Какой статус-код для "не найдено"?', 'type' => 'single', 'options' => ['200', '404', '500', '301'], 'correct_answer' => 1, 'explanation' => '404 — Not Found.', 'xp' => 10],
                    ['question' => 'Что такое JWT?', 'type' => 'single', 'options' => ['База данных', 'JSON Web Token', 'Фреймворк', 'Протокол'], 'correct_answer' => 1, 'explanation' => 'JWT — JSON Web Token для аутентификации.', 'xp' => 15],
                    ['question' => 'Как версионировать API через URL?', 'type' => 'single', 'options' => ['/api/posts', '/api/v1/posts', '/v1/api/posts', '/posts/v1'], 'correct_answer' => 1, 'explanation' => '/api/v1/posts для URL-версионирования.', 'xp' => 10],
                    ['question' => 'Что такое OpenAPI?', 'type' => 'single', 'options' => ['Библиотека', 'Стандарт документации API', 'Фреймворк', 'Протокол'], 'correct_answer' => 1, 'explanation' => 'OpenAPI — стандарт документирования REST API.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 8: ТЕСТИРОВАНИЕ (4 lessons) =====================
        [
            'title' => '8.1 Unit-тесты: PHPUnit и Codeception',
            'slug' => 'yii3-8-1-unit-tests',
            'type' => 'text',
            'sort_order' => 38,
            'is_free' => false,
            'content' => <<<'MARKER'
## Unit-тесты в Yii3

### PHPUnit

```bash
composer require --dev phpunit/phpunit
```

### Структура теста

```php
// tests/Unit/Model/UserTest.php
<?php

declare(strict_types=1);

namespace Tests\Unit\Model;

use PHPUnit\Framework\TestCase;
use App\Model\User;

class UserTest extends TestCase
{
    public function testValidateEmail(): void
    {
        $user = new User();
        $user->email = 'invalid-email';
        
        $this->assertFalse($user->validate(['email']));
    }

    public function testValidatePassword(): void
    {
        $user = new User();
        $user->password_hash = password_hash('secret', PASSWORD_DEFAULT);
        
        $this->assertTrue($user->validatePassword('secret'));
        $this->assertFalse($user->validatePassword('wrong'));
    }

    public function testGetClaims(): void
    {
        $user = new User();
        $user->id = 1;
        $user->name = 'Иван';
        $user->email = 'ivan@example.com';
        
        $claims = $user->getClaims();
        
        $this->assertEquals(1, $claims['id']);
        $this->assertEquals('Иван', $claims['name']);
        $this->assertEquals('ivan@example.com', $claims['email']);
    }
}
```

### Запуск тестов

```bash
# Все тесты
./vendor/bin/phpunit

# Один файл
./vendor/bin/phpunit tests/Unit/Model/UserTest.php

# С фильтром
./vendor/bin/phpunit --filter testValidateEmail
```

### Codeception

```bash
composer require --dev codeception/codeception
```

```php
// tests/Unit/UserTest.php
<?php

declare(strict_types=1);

namespace Tests\Unit;

use Codeception\Test\Unit;
use App\Model\User;

class UserTest extends Unit
{
    public function testCreateUser(): void
    {
        $user = new User();
        $user->name = 'Иван';
        $user->email = 'ivan@example.com';
        $user->password_hash = password_hash('secret', PASSWORD_DEFAULT);
        
        $this->assertTrue($user->validate());
        $this->assertTrue($user->save());
        $this->assertNotNull($user->id);
    }
}
```

### Ключевые выводы
- PHPUnit — стандарт для unit-тестов
- `assert*()` методы для проверок
- Codeception — альтернатива с простым API
- Тестируйте модели, сервисы, утилиты
MARKER,
        ],
        [
            'title' => '8.2 Functional тесты',
            'slug' => 'yii3-8-2-functional-tests',
            'type' => 'text',
            'sort_order' => 39,
            'is_free' => false,
            'content' => <<<'MARKER'
## Functional тесты

### Что такое functional тесты

Functional тесты проверяют整个 приложение (HTTP-запрос → ответ).

### Codeception Functional

```php
// tests/Functional/SiteCest.php
<?php

declare(strict_types=1);

namespace Tests\Functional;

use Codeception\Actor;

class SiteCest
{
    public function openHomePage(Actor $I): void
    {
        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->see('Главная страница');
    }

    public function openBlogPage(Actor $I): void
    {
        $I->amOnPage('/blog');
        $I->seeResponseCodeIs(200);
        $I->see('Блог');
    }

    public function submitContactForm(Actor $I): void
    {
        $I->amOnPage('/contact');
        $I->fillField('name', 'Иван');
        $I->fillField('email', 'ivan@example.com');
        $I->fillField('message', 'Привет!');
        $I->click('Отправить');
        $I->see('Сообщение отправлено');
    }
}
```

### PHPUnit Functional

```php
// tests/Functional/SiteControllerTest.php
<?php

declare(strict_types=1);

namespace Tests\Functional;

use PHPUnit\Framework\TestCase;
use Yiisoft\Yii\Runner\Http\YiiHttpApplicationFactory;

class SiteControllerTest extends TestCase
{
    private $app;

    protected function setUp(): void
    {
        $this->app = YiiHttpApplicationFactory::create(
            rootPath: dirname(__DIR__, 2),
        );
    }

    public function testHomePage(): void
    {
        $response = $this->app->handle(
            new \GuzzleHttp\Psr7\ServerRequest('GET', '/')
        );
        
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString('Главная', (string)$response->getBody());
    }
}
```

### Ключевые выводы
- Functional тесты проверяют entire HTTP-запрос
- `amOnPage()` для перехода на страницу
- `see()` для проверки содержимого
- `click()` для нажатия кнопок
- `fillField()` для заполнения форм
MARKER,
        ],
        [
            'title' => '8.3 Тесты API',
            'slug' => 'yii3-8-3-api-tests',
            'type' => 'text',
            'sort_order' => 40,
            'is_free' => false,
            'content' => <<<'MARKER'
## Тесты API

### Тесты REST API

```php
// tests/Functional/Api/PostControllerTest.php
<?php

declare(strict_types=1);

namespace Tests\Functional\Api;

use Codeception\Actor;

class PostControllerTest
{
    public function testGetPosts(Actor $I): void
    {
        $I->haveHttpHeader('Content-Type', 'application/json');
        $I->sendGet('/api/posts');
        
        $I->seeResponseCodeIs(200);
        $I->seeResponseIsJson();
        $I->seeResponseContains('data');
    }

    public function testCreatePost(Actor $I): void
    {
        $I->haveHttpHeader('Content-Type', 'application/json');
        $I->sendPost('/api/posts', [
            'title' => 'Тестовый пост',
            'content' => 'Содержание поста',
        ]);
        
        $I->seeResponseCodeIs(201);
        $I->seeResponseIsJson();
        $I->seeResponseContains('message', 'Post created');
    }

    public function testGetPostNotFound(Actor $I): void
    {
        $I->haveHttpHeader('Content-Type', 'application/json');
        $I->sendGet('/api/posts/999999');
        
        $I->seeResponseCodeIs(404);
        $I->seeResponseIsJson();
        $I->seeResponseContains('error', 'Post not found');
    }
}
```

### Тесты с JWT

```php
public function testCreatePostWithAuth(Actor $I): void
{
    // Сначала логинимся
    $I->haveHttpHeader('Content-Type', 'application/json');
    $I->sendPost('/api/auth/login', [
        'email' => 'ivan@example.com',
        'password' => 'password',
    ]);
    
    $token = $I->grabDataFromResponseByJsonPath('$.token')[0];
    
    // Создаём пост с токеном
    $I->haveHttpHeader('Authorization', "Bearer {$token}");
    $I->sendPost('/api/posts', [
        'title' => 'Защищённый пост',
        'content' => 'Только для авторизованных',
    ]);
    
    $I->seeResponseCodeIs(201);
}
```

### Ключевые выводы
- `sendGet()`, `sendPost()` для HTTP-запросов
- `seeResponseCodeIs()` для проверки статус-кода
- `seeResponseIsJson()` для проверки JSON
- `grabDataFromResponseByJsonPath()` для извлечения данных
- Тесты аутентификации через JWT
MARKER,
        ],
        [
            'title' => '8.4 Mocking и подмена зависимостей',
            'slug' => 'yii3-8-4-mocking',
            'type' => 'text',
            'sort_order' => 41,
            'is_free' => false,
            'content' => <<<'MARKER'
## Mocking и подмена зависимостей

### Что такое Mock

Mock — поддельный объект, который имитирует поведение реального объекта.

### PHPUnit Mock

```php
// tests/Unit/Service/UserServiceTest.php
<?php

declare(strict_types=1);

namespace Tests\Unit\Service;

use PHPUnit\Framework\TestCase;
use App\Service\UserService;
use App\Repository\UserRepository;

class UserServiceTest extends TestCase
{
    public function testCreateUser(): void
    {
        // Создаём mock repository
        $repository = $this->createMock(UserRepository::class);
        
        // Ожидаем вызов save()
        $repository->expects($this->once())
            ->method('save')
            ->willReturn(1);
        
        $service = new UserService($repository);
        
        $result = $service->create([
            'name' => 'Иван',
            'email' => 'ivan@example.com',
        ]);
        
        $this->assertEquals(1, $result);
    }

    public function testFindUser(): void
    {
        $repository = $this->createMock(UserRepository::class);
        
        $repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'Иван']);
        
        $service = new UserService($repository);
        
        $user = $service->find(1);
        
        $this->assertEquals('Иван', $user['name']);
    }
}
```

### DI Container Mock

```php
// tests/Functional/PostControllerTest.php
use Symfony\Component\DependencyInjection\ContainerBuilder;

public function testActionIndex(): void
{
    $container = new ContainerBuilder();
    
    // Регистрируем mock
    $container->set(UserRepository::class, $this->createMock(UserRepository::class));
    
    // Создаём контроллер с mock
    $controller = new PostController($container->get(UserRepository::class));
    
    // Тестируем
    $result = $controller->actionIndex();
    
    $this->assertIsString($result);
}
```

### Stub vs Mock vs Spy

| Тип | Описание | Когда использовать |
|-----|----------|-------------------|
| **Stub** | Возвращает предопределённые значения | Тестирование поведения |
| **Mock** | Ожидает определённые вызовы | Тестирование взаимодействия |
| **Spy** | Записывает вызовы | Анализ вызовов |

### Ключевые выводы
- Mock для подмены зависимостей
- `createMock()` для создания mock-объектов
- `expects()` для ожидания вызовов
- Stub для предопределённых значений
- DI Container для подмены в functional тестах
MARKER,
        ],

        // MODULE 8 QUIZ
        [
            'title' => '📝 Тест: Тестирование',
            'slug' => 'quiz-yii3-8-testing',
            'type' => 'quiz',
            'sort_order' => 42,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 8: Тестирование',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой фреймворк для unit-тестов?', 'type' => 'single', 'options' => ['Codeception', 'PHPUnit', 'Jest', 'Mocha'], 'correct_answer' => 1, 'explanation' => 'PHPUnit — стандарт для unit-тестов в PHP.', 'xp' => 5],
                    ['question' => 'Что такое Mock?', 'type' => 'single', 'options' => ['Настоящий объект', 'Поддельный объект', 'Фабрика', 'Репозиторий'], 'correct_answer' => 1, 'explanation' => 'Mock — поддельный объект для тестирования.', 'xp' => 10],
                    ['question' => 'Как проверить статус-код?', 'type' => 'single', 'options' => ['assertStatus()', 'seeResponseCodeIs()', 'checkStatus()', 'verifyStatus()'], 'correct_answer' => 1, 'explanation' => 'seeResponseCodeIs() для проверки статус-кода.', 'xp' => 10],
                    ['question' => 'Что такое functional тест?', 'type' => 'single', 'options' => ['Тест функции', 'Тест entire HTTP-запроса', 'Тест БД', 'Тест API'], 'correct_answer' => 1, 'explanation' => 'Functional тест проверяет entire HTTP-запрос.', 'xp' => 15],
                    ['question' => 'Как запустить тесты?', 'type' => 'single', 'options' => ['php test', './vendor/bin/phpunit', 'composer test', 'yii test'], 'correct_answer' => 1, 'explanation' => './vendor/bin/phpunit для запуска тестов.', 'xp' => 5],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 9: ПРОДВИНУТЫЕ ТЕМЫ (4 lessons) =====================
        [
            'title' => '9.1 Middleware-пайплайн',
            'slug' => 'yii3-9-1-middleware-pipeline',
            'type' => 'text',
            'sort_order' => 43,
            'is_free' => false,
            'content' => <<<'MARKER'
## Middleware-пайплайн

### Что такое Middleware-пайплайн

Middleware-пайплайн — это цепочка middleware, которые обрабатывают запрос по очереди.

### Создание пайплайна

```php
// config/web.php
return [
    'middleware' => [
        // 1. ErrorHandler — обработка ошибок
        \Yiisoft\Yii\Middlewares\ErrorHandler::class,
        
        // 2. Cors — CORS-заголовки
        \App\Middleware\CorsMiddleware::class,
        
        // 3. RateLimit — лимит запросов
        \App\Middleware\RateLimitMiddleware::class,
        
        // 4. Logging — логирование
        \App\Middleware\LoggingMiddleware::class,
    ],
];
```

### Кастомный Middleware

```php
// app/Middleware/RateLimitMiddleware.php
<?php

declare(strict_types=1);

namespace App\Middleware;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Yiisoft\Cache\CacheInterface;

class RateLimitMiddleware implements MiddlewareInterface
{
    public function __construct(
        private CacheInterface $cache,
        private int $maxRequests = 60,
        private int $windowSeconds = 60,
    ) {}

    public function process(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {
        $ip = $request->getServerParams()['REMOTE_ADDR'] ?? 'unknown';
        $key = "rate_limit:{$ip}";
        
        $current = $this->cache->get($key) ?? 0;
        
        if ($current >= $this->maxRequests) {
            return new \Yiisoft\Web\Response\JsonResponse(
                ['error' => 'Too many requests'],
                429
            );
        }
        
        $this->cache->set($key, $current + 1, $this->windowSeconds);
        
        return $handler->handle($request);
    }
}
```

### Регистрация в DI

```php
// config/services.php
return [
    \App\Middleware\RateLimitMiddleware::class => static function ($container) {
        return new \App\Middleware\RateLimitMiddleware(
            $container->get(CacheInterface::class),
            maxRequests: 60,
            windowSeconds: 60,
        );
    },
];
```

### Ключевые выводы
- Пайплайн: цепочка middleware
- Глобальные middleware для всех запросов
- Локальные middleware для конкретных маршрутов
- DI для создания middleware с зависимостями
MARKER,
        ],
        [
            'title' => '9.2 События и слушатели (Event Dispatcher)',
            'slug' => 'yii3-9-2-events',
            'type' => 'text',
            'sort_order' => 44,
            'is_free' => false,
            'content' => <<<'MARKER'
## События и слушатели

### Event Dispatcher в Yii3

Yii3 использует Symfony EventDispatcher для событий.

### Создание события

```php
// app/Event/UserCreatedEvent.php
<?php

declare(strict_types=1);

namespace App\Event;

use App\Model\User;
use Symfony\Contracts\EventDispatcher\Event;

class UserCreatedEvent extends Event
{
    public function __construct(
        private User $user,
    ) {}

    public function getUser(): User
    {
        return $this->user;
    }
}
```

### Создание слушателя

```php
// app/Listener/SendWelcomeEmailListener.php
<?php

declare(strict_types=1);

namespace App\Listener;

use App\Event\UserCreatedEvent;
use App\Service\EmailService;

class SendWelcomeEmailListener
{
    public function __construct(
        private EmailService $emailService,
    ) {}

    public function __invoke(UserCreatedEvent $event): void
    {
        $user = $event->getUser();
        
        $this->emailService->sendWelcomeEmail(
            $user->email,
            $user->name
        );
    }
}
```

### Регистрация слушателя

```php
// config/events.php
return [
    \App\Event\UserCreatedEvent::class => [
        [\App\Listener\SendWelcomeEmailListener::class, 'handle'],
        [\App\Listener\LogUserCreatedListener::class, 'handle'],
    ],
];
```

### Диспатч события

```php
class UserService
{
    public function __construct(
        private EventDispatcherInterface $dispatcher,
        private UserRepository $repository,
    ) {}

    public function create(array $data): User
    {
        $user = new User($data);
        $this->repository->save($user);
        
        // Диспатч события
        $this->dispatcher->dispatch(
            new UserCreatedEvent($user)
        );
        
        return $user;
    }
}
```

### Ключевые выводы
- События для слабосвязанной архитектуры
- `Event` — класс события
- `Listener` — обработчик события
- Регистрация в `config/events.php`
- `dispatch()` для отправки события
MARKER,
        ],
        [
            'title' => '9.3 Кэширование',
            'slug' => 'yii3-9-3-caching',
            'type' => 'text',
            'sort_order' => 45,
            'is_free' => false,
            'content' => <<<'MARKER'
## Кэширование в Yii3

### Типы кэша

| Тип | Хранилище | Скорость | Объём |
|-----|-----------|----------|-------|
| Файловый | Файлы | Средняя | Без ограничений |
| APCu | Оперативная память | Очень высокая | Ограничена RAM |
| Redis | Redis-сервер | Высокая | Ограничена RAM |
| Memcached | Memcached | Высокая | Ограничена RAM |

### Файловый кэш

```php
// config/web.php
return [
    'cache' => [
        'class' => \Yi\Cache\FileCache::class,
        'cachePath' => '@runtime/cache',
    ],
];
```

### Redis

```bash
composer require yiisoft/yii2-redis
```

```php
return [
    'cache' => [
        'class' => \Yi\Cache\RedisCache::class,
        'redis' => [
            'hostname' => '127.0.0.1',
            'port' => 6379,
            'database' => 0,
        ],
    ],
];
```

### Использование кэша

```php
class PostService
{
    public function __construct(
        private CacheInterface $cache,
        private PostRepository $repository,
    ) {}

    public function findAll(): array
    {
        $cacheKey = 'posts:all';
        
        $posts = $this->cache->get($cacheKey);
        
        if ($posts === false) {
            $posts = $this->repository->findAll();
            $this->cache->set($cacheKey, $posts, 3600); // 1 час
        }
        
        return $posts;
    }

    public function invalidateCache(): void
    {
        $this->cache->delete('posts:all');
    }
}
```

### Кэширование запросов

```php
// Кэширование результата запроса
$posts = Post::find()
    ->cache(3600) // кэш на 1 час
    ->all();

// Кэширование с тегами
$posts = Post::find()
    ->cache(3600, new TagDependency(['tags' => ['post']]))
    ->all();
```

### Ключевые выводы
- Файловый кэш для простых проектов
- Redis/Memcached для продакшена
- `get()` / `set()` / `delete()` для операций
- Кэширование запросов через `cache()`
- Инвалидация кэша при изменении данных
MARKER,
        ],
        [
            'title' => '9.4 Очереди и фоновые задачи',
            'slug' => 'yii3-9-4-queues',
            'type' => 'text',
            'sort_order' => 46,
            'is_free' => false,
            'content' => <<<'MARKER'
## Очереди и фоновые задачи

### Что такое очереди

Очереди позволяют выполнять тяжёлые задачи в фоне (отправка email, обработка изображений, импорт данных).

### Настройка Redis-очереди

```php
return [
    'queue' => [
        'class' => \Yi\Queue\Driver\RedisDriver::class,
        'redis' => [
            'hostname' => '127.0.0.1',
            'port' => 6379,
            'database' => 1,
        ],
    ],
];
```

### Создание задачи

```php
// app/Job/SendEmailJob.php
<?php

declare(strict_types=1);

namespace App\Job;

use Yi\Queue\Job\AbstractJob;

class SendEmailJob extends AbstractJob
{
    public function __construct(
        private string $to,
        private string $subject,
        private string $body,
    ) {}

    public function execute($queue): void
    {
        // Отправка email
        mail($this->to, $this->subject, $this->body);
        
        echo "Email отправлен на {$this->to}\n";
    }

    public function getTtr(): int
    {
        return 60; // время на выполнение (секунды)
    }

    public function getPriority(): int
    {
        return 10; // приоритет
    }
}
```

### Постановка задачи в очередь

```php
class EmailService
{
    public function __construct(
        private QueueInterface $queue,
    ) {}

    public function sendWelcomeEmail(string $email, string $name): void
    {
        $this->queue->push(new SendEmailJob(
            to: $email,
            subject: "Добро пожаловать, {$name}!",
            body: "Спасибо за регистрацию!"
        ));
    }
}
```

### Обработчик очереди

```bash
# Запуск обработчика
php yii queue/listen

# Или с интервалом
php yii queue/listen --interval=3
```

### Ключевые выводы
- Очереди для фоновых задач
- `push()` для постановки в очередь
- `php yii queue/listen` для обработки
- Redis для продакшена
- `getTtr()` для лимита времени выполнения
MARKER,
        ],

        // MODULE 9 QUIZ
        [
            'title' => '📝 Тест: Продвинутые темы',
            'slug' => 'quiz-yii3-9-advanced',
            'type' => 'quiz',
            'sort_order' => 47,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 9: Продвинутые темы',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое Event Dispatcher?', 'type' => 'single', 'options' => ['Роутер', 'Менеджер событий', 'Кэш', 'Очередь'], 'correct_answer' => 1, 'explanation' => 'Event Dispatcher управляет событиями и слушателями.', 'xp' => 10],
                    ['question' => 'Как кэшировать запрос?', 'type' => 'single', 'options' => ['cache()', 'remember()', 'redis()', 'store()'], 'correct_answer' => 0, 'explanation' => 'cache() для кэширования результата запроса.', 'xp' => 10],
                    ['question' => 'Как поставить задачу в очередь?', 'type' => 'single', 'options' => ['queue->add()', 'queue->push()', 'queue->send()', 'queue->put()'], 'correct_answer' => 1, 'explanation' => 'push() для постановки задачи в очередь.', 'xp' => 10],
                    ['question' => 'Какой кэш самый быстрый?', 'type' => 'single', 'options' => ['Файловый', 'APCu', 'Redis', 'Memcached'], 'correct_answer' => 1, 'explanation' => 'APCu — самый быстрый (в оперативной памяти).', 'xp' => 15],
                    ['question' => 'Как запустить обработчик очереди?', 'type' => 'single', 'options' => ['php yii queue/run', 'php yii queue/listen', 'php queue:start', 'composer queue'], 'correct_answer' => 1, 'explanation' => 'php yii queue/listen для обработки очереди.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 10: БЕЗОПАСНОСТЬ (3 lessons) =====================
        [
            'title' => '10.1 XSS, CSRF, SQL-инъекции в Yii3',
            'slug' => 'yii3-10-1-security',
            'type' => 'text',
            'sort_order' => 48,
            'is_free' => false,
            'content' => <<<'MARKER'
## Безопасность в Yii3

### XSS (Cross-Site Scripting)

```php
// ❌ ОПАСНО: вывод без экранирования
echo $userInput;

// ✅ БЕЗОПАСНО: экранирование
echo htmlspecialchars($userInput, ENT_QUOTES, 'UTF-8');

// В шаблоне Yii3 автоматически экранирует
<?= $model->name ?> // автоматически безопасно
```

### CSRF (Cross-Site Request Forgery)

```php
// Yii3 автоматически добавляет CSRF-токен
<form method="post">
    <?= $csrfInput ?>
    <!-- поля формы -->
</form>

// Проверка CSRF-токена
if (!$this->request->validateCsrfToken()) {
    throw new \Yiisoft\Web\BadRequestHttpException('CSRF token mismatch');
}
```

### SQL-инъекции

```php
// ❌ ОПАСНО: SQL-инъекция!
$query = "SELECT * FROM user WHERE email = '$email'";

// ✅ БЕЗОПАСНО: prepared statements
$stmt = $db->prepare('SELECT * FROM user WHERE email = :email');
$stmt->execute([':email' => $email]);

// В Active Record автоматически безопасно
$user = User::find()
    ->where(['email' => $email])
    ->one();
```

### Защита от XSS

```php
// В контроллере
public function actionComment(): string
{
    $model = new CommentForm();
    
    if ($this->request->isPost && $model->load($this->request->post())) {
        // Очистка HTML
        $model->content = strip_tags($model->content);
        
        $model->save();
    }
    
    return $this->render('comment', ['model' => $model]);
}
```

### Ключевые выводы
- `htmlspecialchars()` для экранирования XSS
- CSRF-токен автоматически в формах Yii3
- Prepared statements для защиты от SQL-инъекций
- `strip_tags()` для очистки HTML
MARKER,
        ],
        [
            'title' => '10.2 Безопасная загрузка файлов',
            'slug' => 'yii3-10-2-file-upload',
            'type' => 'text',
            'sort_order' => 49,
            'is_free' => false,
            'content' => <<<'MARKER'
## Безопасная загрузка файлов

### Валидация файла

```php
class UploadForm extends \Yiisoft\Base\Model
{
    public \Psr\Http\Message\UploadedFileInterface $file;

    public function rules(): array
    {
        return [
            [['file'], 'required'],
            [['file'], 'file', 
                'extensions' => 'jpg,jpeg,png,gif,webp',
                'maxSize' => 1024 * 1024 * 5, // 5MB
                'mimeTypes' => 'image/jpeg,image/png,image/gif,image/webp',
            ],
        ];
    }
}
```

### Сохранение файла

```php
public function actionUpload(): string
{
    $model = new UploadForm();
    
    if ($this->request->isPost && $model->load($this->request->post())) {
        $model->file = $this->request->getUploadedFiles()['file'] ?? null;
        
        if ($model->validate()) {
            $file = $model->file;
            
            // Безопасное имя файла
            $ext = pathinfo($file->getClientFilename(), PATHINFO_EXTENSION);
            $newName = bin2hex(random_bytes(16)) . '.' . $ext;
            
            // Сохранение
            $file->moveTo('uploads/' . $newName);
            
            // Проверка MIME-типа после сохранения
            $realMime = mime_content_type('uploads/' . $newName);
            $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            
            if (!in_array($realMime, $allowed)) {
                unlink('uploads/' . $newName);
                $model->addError('file', 'Недопустимый тип файла');
            }
        }
    }
    
    return $this->render('upload', ['model' => $model]);
}
```

### Права доступа

```php
// Установка прав
chmod('uploads/' . $newName, 0644);

// Проверка расширения
$allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
if (!in_array(strtolower($ext), $allowedExtensions)) {
    throw new \RuntimeException('Недопустимое расширение файла');
}
```

### Ключевые выводы
- `file` валидатор для проверки файла
- `bin2hex(random_bytes(16))` для безопасного имени
- `mime_content_type()` для проверки MIME-типа
- Проверка расширения И MIME-типа
- `moveTo()` для безопасного перемещения
MARKER,
        ],
        [
            'title' => '10.3 Чек-лист безопасности для продакшена',
            'slug' => 'yii3-10-3-security-checklist',
            'type' => 'text',
            'sort_order' => 50,
            'is_free' => false,
            'content' => <<<'MARKER'
## Чек-лист безопасности

### 1. Конфигурация

```php
// config/web.php
return [
    'components' => [
        'request' => [
            'cookieValidationKey' => $_ENV['COOKIE_KEY'],
            'enableCsrfValidation' => true,
        ],
        'response' => [
            'format' => \Yi\Web\Response::FORMAT_HTML,
            'charset' => 'UTF-8',
        ],
    ],
];
```

### 2. Пароли

```php
// Хеширование пароля
$hash = password_hash($password, PASSWORD_DEFAULT);

// Проверка пароля
if (password_verify($password, $hash)) {
    // Пароль верный
}

// Проверка необходимости обновления хеша
if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
    // Нужно перехешировать
}
```

### 3. Заголовки безопасности

```php
class SecurityMiddleware implements MiddlewareInterface
{
    public function process(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {
        $response = $handler->handle($request);
        
        return $response
            ->withHeader('X-Content-Type-Options', 'nosniff')
            ->withHeader('X-Frame-Options', 'DENY')
            ->withHeader('X-XSS-Protection', '1; mode=block')
            ->withHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains')
            ->withHeader('Content-Security-Policy', "default-src 'self'");
    }
}
```

### 4. Рейт-лимитинг

```php
class RateLimitMiddleware implements MiddlewareInterface
{
    public function process(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {
        $ip = $request->getServerParams()['REMOTE_ADDR'];
        $key = "rate:{$ip}";
        
        $count = $this->cache->get($key) ?? 0;
        
        if ($count > 100) { // 100 запросов в минуту
            return new JsonResponse(['error' => 'Too many requests'], 429);
        }
        
        $this->cache->set($key, $count + 1, 60);
        
        return $handler->handle($request);
    }
}
```

### Чек-лист

- [ ] CSRF-токен в формах
- [ ] XSS-экранирование вывода
- [ ] Prepared statements для SQL
- [ ] Валидация файлов (тип, размер, MIME)
- [ ] Безопасные имена файлов
- [ ] Хеширование паролей (password_hash)
- [ ] Заголовки безопасности
- [ ] Рейт-лимитинг
- [ ] Логирование ошибок
- [ ] HTTPS в продакшене

### Ключевые выводы
- CSRF, XSS, SQL-инъекции — основные угрозы
- `password_hash()` для паролей
- Заголовки безопасности
- Рейт-лимитинг для защиты от brute force
MARKER,
        ],

        // MODULE 10 QUIZ
        [
            'title' => '📝 Тест: Безопасность',
            'slug' => 'quiz-yii3-10-security',
            'type' => 'quiz',
            'sort_order' => 51,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 10: Безопасность',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Как защититься от XSS?', 'type' => 'single', 'options' => ['strip_tags()', 'htmlspecialchars()', 'md5()', 'base64_encode()'], 'correct_answer' => 1, 'explanation' => 'htmlspecialchars() для экранирования XSS.', 'xp' => 10],
                    ['question' => 'Что такое CSRF?', 'type' => 'single', 'options' => ['SQL-инъекция', 'Подделка запросов', 'XSS-атака', 'Brute force'], 'correct_answer' => 1, 'explanation' => 'CSRF — подделка межсайтовых запросов.', 'xp' => 10],
                    ['question' => 'Как хешировать пароль?', 'type' => 'single', 'options' => ['md5()', 'sha1()', 'password_hash()', 'base64_encode()'], 'correct_answer' => 2, 'explanation' => 'password_hash() для безопасного хеширования.', 'xp' => 10],
                    ['question' => 'Какой заголовок защищает от clickjacking?', 'type' => 'single', 'options' => ['X-XSS-Protection', 'X-Frame-Options', 'Content-Security-Policy', 'X-Content-Type-Options'], 'correct_answer' => 1, 'explanation' => 'X-Frame-Options для защиты от clickjacking.', 'xp' => 15],
                    ['question' => 'Как создать безопасное имя файла?', 'type' => 'single', 'options' => ['uniqid()', 'bin2hex(random_bytes(16))', 'md5(time())', 'rand()'], 'correct_answer' => 1, 'explanation' => 'bin2hex(random_bytes(16)) для безопасных имён.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 11: DOCKER И ДЕПЛОЙ (3 lessons) =====================
        [
            'title' => '11.1 Docker для Yii3',
            'slug' => 'yii3-11-1-docker',
            'type' => 'text',
            'sort_order' => 52,
            'is_free' => false,
            'content' => <<<'MARKER'
## Docker для Yii3

### docker-compose.yml

```yaml
version: '3.8'

services:
  app:
    build:
      context: .
      dockerfile: Dockerfile
    volumes:
      - .:/var/www/html
    ports:
      - "8080:80"
    depends_on:
      - db
      - redis
    environment:
      - DB_HOST=db
      - DB_NAME=yii3app
      - DB_USER=root
      - DB_PASS=

  db:
    image: mysql:8.0
    ports:
      - "3306:3306"
    environment:
      MYSQL_ROOT_PASSWORD: root
      MYSQL_DATABASE: yii3app
    volumes:
      - mysql_data:/var/lib/mysql

  redis:
    image: redis:7-alpine
    ports:
      - "6379:6379"

volumes:
  mysql_data:
```

### Dockerfile

```dockerfile
FROM php:8.2-fpm

# Установка расширений
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libicu-dev \
    && docker-php-ext-install pdo pdo_mysql intl mbstring opcache

# Установка Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader

COPY . .

RUN chown -R www-data:www-data /var/www/html
```

### Запуск

```bash
# Сборка и запуск
docker-compose up -d

# Просмотр логов
docker-compose logs -f

# Остановка
docker-compose down
```

### Ключевые выводы
- `docker-compose.yml` для определения сервисов
- MySQL + Redis + PHP-FPM
- `composer install` в контейнере
- `docker-compose up -d` для запуска
MARKER,
        ],
        [
            'title' => '11.2 CI/CD: GitHub Actions',
            'slug' => 'yii3-11-2-cicd',
            'type' => 'text',
            'sort_order' => 53,
            'is_free' => false,
            'content' => <<<'MARKER'
## CI/CD с GitHub Actions

### Что такое CI/CD

CI (Continuous Integration) — автоматическая сборка и тестирование.
CD (Continuous Deployment) — автоматический деплой.

### Файл CI/CD

```yaml
# .github/workflows/ci.yml
name: CI

on:
  push:
    branches: [main]
  pull_request:
    branches: [main]

jobs:
  test:
    runs-on: ubuntu-latest
    
    services:
      mysql:
        image: mysql:8.0
        env:
          MYSQL_ROOT_PASSWORD: root
          MYSQL_DATABASE: test
        ports:
          - 3306:3306
    
    steps:
      - uses: actions/checkout@v4
      
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'
          extensions: mbstring, intl, pdo, pdo_mysql
          coverage: xdebug
      
      - name: Install Composer
        run: composer install --prefer-dist --no-progress
      
      - name: Run Migrations
        run: php yii migrate --interactive=0
      
      - name: Run Tests
        run: ./vendor/bin/phpunit
      
      - name: Run Code Analysis
        run: ./vendor/bin/phpstan analyse
```

### Автоматический деплой

```yaml
# .github/workflows/deploy.yml
name: Deploy

on:
  push:
    branches: [main]

jobs:
  deploy:
    runs-on: ubuntu-latest
    
    steps:
      - uses: actions/checkout@v4
      
      - name: Deploy to server
        uses: easingthemes/ssh-deploy@v4
        with:
          SSH_PRIVATE_KEY: ${{ secrets.SSH_PRIVATE_KEY }}
          REMOTE_HOST: ${{ secrets.REMOTE_HOST }}
          REMOTE_USER: ${{ secrets.REMOTE_USER }}
          SOURCE: .
          TARGET: /var/www/yii3app
```

### Ключевые выводы
- `.github/workflows/` для CI/CD
- Тесты запускаются автоматически
- Деплой после мержа в main
- Secrets для переменных окружения
MARKER,
        ],
        [
            'title' => '11.3 Деплой на VPS и облако',
            'slug' => 'yii3-11-3-deploy',
            'type' => 'text',
            'sort_order' => 54,
            'is_free' => false,
            'content' => <<<'MARKER'
## Деплой Yii3-приложения

### Подготовка к деплою

```bash
# 1. Оптимизация
composer install --no-dev --optimize-autoloader --classmap-authoritative

# 2. Кэширование конфигурации
php yii cache/flush-all

# 3. Миграции
php yii migrate --interactive=0

# 4. Установка прав
chmod -R 755 runtime
chmod -R 755 web/assets
```

### Nginx конфигурация

```nginx
server {
    listen 80;
    server_name example.com;
    root /var/www/yii3app/web;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$args;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(ht|git) {
        deny all;
    }
}
```

### Деплой на DigitalOcean

```bash
# 1. Создание droplet
# 2. Подключение
ssh root@your-server-ip

# 3. Установка PHP
apt update
apt install php8.2-fpm php8.2-mysql php8.2-mbstring php8.2-intl

# 4. Установка Nginx
apt install nginx

# 5. Настройка Nginx
nano /etc/nginx/sites-available/yii3app

# 6. Активация сайта
ln -s /etc/nginx/sites-available/yii3app /etc/nginx/sites-enabled/
nginx -t && systemctl reload nginx

# 7. Клонирование проекта
cd /var/www
git clone your-repo yii3app
cd yii3app
composer install --no-dev
php yii migrate --interactive=0
```

### Docker-деплой

```bash
# Сборка образа
docker build -t yii3app .

# Запуск
docker run -d -p 80:80 --name yii3app yii3app

# Или через docker-compose
docker-compose -f docker-compose.prod.yml up -d
```

### Ключевые выводы
- `--no-dev` для продакшена
- Nginx для статики и PHP-FPM
- Миграции автоматически
- Права доступа на runtime
- Docker для изолированного деплоя
MARKER,
        ],

        // MODULE 11 QUIZ
        [
            'title' => '📝 Тест: Docker и деплой',
            'slug' => 'quiz-yii3-11-deploy',
            'type' => 'quiz',
            'sort_order' => 55,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 11: Docker и деплой',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Как запустить docker-compose?', 'type' => 'single', 'options' => ['docker run', 'docker-compose up', 'docker start', 'docker build'], 'correct_answer' => 1, 'explanation' => 'docker-compose up для запуска.', 'xp' => 5],
                    ['question' => 'Что такое CI/CD?', 'type' => 'single', 'options' => ['Кэширование', 'Автоматическая сборка и деплой', 'Тестирование', 'Миграции'], 'correct_answer' => 1, 'explanation' => 'CI/CD — автоматическая интеграция и деплой.', 'xp' => 10],
                    ['question' => 'Как оптимизировать для продакшена?', 'type' => 'single', 'options' => ['composer install', 'composer install --no-dev --optimize-autoloader', 'composer update', 'composer require'], 'correct_answer' => 1, 'explanation' => '--no-dev --optimize-autoloader для продакшена.', 'xp' => 10],
                    ['question' => 'Какой веб-сервер для Yii3?', 'type' => 'single', 'options' => ['Apache', 'Nginx + PHP-FPM', 'IIS', 'Tomcat'], 'correct_answer' => 1, 'explanation' => 'Nginx + PHP-FPM — рекомендуемая связка.', 'xp' => 10],
                    ['question' => 'Как проверить конфигурацию Nginx?', 'type' => 'single', 'options' => ['nginx test', 'nginx -t', 'nginx check', 'nginx validate'], 'correct_answer' => 1, 'explanation' => 'nginx -t для проверки конфигурации.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 12: ФИНАЛЬНЫЙ ПРОЕКТ (2 lessons) =====================
        [
            'title' => '12.1 Архитектура: проектирование интернет-магазина',
            'slug' => 'yii3-12-1-architecture',
            'type' => 'text',
            'sort_order' => 56,
            'is_free' => false,
            'content' => <<<'MARKER'
## Архитектура: интернет-магазин

### Что мы создадим

Полноценный интернет-магазин с:
- Каталог товаров с фильтрами
- Корзина и оформление заказа
- Личный кабинет
- Админ-панель
- REST API

### Структура проекта

```
app/
├── Controller/
│   ├── SiteController.php
│   ├── ProductController.php
│   ├── CartController.php
│   ├── OrderController.php
│   └── Admin/
│       ├── DashboardController.php
│       ├── ProductController.php
│       └── OrderController.php
├── Model/
│   ├── Product.php
│   ├── Category.php
│   ├── Order.php
│   ├── OrderItem.php
│   ├── Cart.php
│   └── User.php
├── Repository/
│   ├── ProductRepository.php
│   ├── OrderRepository.php
│   └── CartRepository.php
├── Service/
│   ├── ProductService.php
│   ├── OrderService.php
│   ├── CartService.php
│   └── PaymentService.php
└── Widget/
    ├── Menu.php
    ├── CartWidget.php
    └── ProductCard.php
```

### Миграции

```sql
-- Категории
CREATE TABLE category (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    parent_id INT NULL,
    created_at INT NOT NULL,
    FOREIGN KEY (parent_id) REFERENCES category(id)
);

-- Товары
CREATE TABLE product (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    category_id INT NOT NULL,
    image VARCHAR(255),
    status TINYINT DEFAULT 1,
    created_at INT NOT NULL,
    FOREIGN KEY (category_id) REFERENCES category(id)
);

-- Заказы
CREATE TABLE `order` (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered') DEFAULT 'pending',
    total DECIMAL(10,2) NOT NULL,
    created_at INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES user(id)
);

-- Позиции заказа
CREATE TABLE order_item (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES `order`(id),
    FOREIGN KEY (product_id) REFERENCES product(id)
);
```

### Ключевые выводы
- Разделение на модули: Каталог, Корзина, Заказы
- Repository для данных, Service для логики
- Миграции для структуры БД
- REST API для мобильного приложения
MARKER,
        ],
        [
            'title' => '12.2 Реализация: интернет-магазин',
            'slug' => 'yii3-12-2-implementation',
            'type' => 'text',
            'sort_order' => 57,
            'is_free' => false,
            'content' => <<<'MARKER'
## Реализация интернет-магазина

### ProductController

```php
// app/Controller/ProductController.php
<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\ProductRepository;
use Yiisoft\Web\Controller\AbstractController;

class ProductController extends AbstractController
{
    public function __construct(
        private ProductRepository $productRepository,
    ) {
        parent::__construct();
    }

    public function actionIndex(): string
    {
        $category = $this->request->get('category');
        $search = $this->request->get('search');
        $page = (int)($this->request->get('page') ?? 1);
        
        $products = $this->productRepository->findAll([
            'category' => $category,
            'search' => $search,
            'page' => $page,
        ]);
        
        return $this->render('index', [
            'products' => $products,
        ]);
    }

    public function actionView(string $slug): string
    {
        $product = $this->productRepository->findBySlug($slug);
        
        if ($product === null) {
            throw new \Yiisoft\Web\NotFoundHttpException('Товар не найден');
        }
        
        return $this->render('view', ['product' => $product]);
    }
}
```

### CartController

```php
// app/Controller/CartController.php
<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\CartService;
use Yiisoft\Web\Controller\AbstractController;

class CartController extends AbstractController
{
    public function __construct(
        private CartService $cartService,
    ) {
        parent::__construct();
    }

    public function actionIndex(): string
    {
        $cart = $this->cartService->getCurrentCart();
        
        return $this->render('index', ['cart' => $cart]);
    }

    public function actionAdd(): \Psr\Http\Message\ResponseInterface
    {
        $productId = (int)$this->request->post('product_id');
        $quantity = (int)($this->request->post('quantity') ?? 1);
        
        $this->cartService->addItem($productId, $quantity);
        
        $this->session->setFlash('success', 'Товар добавлен в корзину');
        return $this->redirect('cart/index');
    }

    public function actionRemove(): \Psr\Http\Message\ResponseInterface
    {
        $itemId = (int)$this->request->post('item_id');
        
        $this->cartService->removeItem($itemId);
        
        return $this->redirect('cart/index');
    }

    public function actionCheckout(): string
    {
        $cart = $this->cartService->getCurrentCart();
        
        if ($cart->isEmpty()) {
            return $this->redirect('cart/index');
        }
        
        return $this->render('checkout', ['cart' => $cart]);
    }
}
```

### OrderService

```php
// app/Service/OrderService.php
<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Order;
use App\Model\OrderItem;
use App\Repository\OrderRepository;
use App\Repository\CartRepository;

class OrderService
{
    public function __construct(
        private OrderRepository $orderRepository,
        private CartRepository $cartRepository,
    ) {}

    public function createOrder(int $userId, array $addressData): Order
    {
        $cart = $this->cartRepository->findByUserId($userId);
        
        if ($cart === null || $cart->isEmpty()) {
            throw new \RuntimeException('Корзина пуста');
        }
        
        // Создаём заказ
        $order = new Order();
        $order->user_id = $userId;
        $order->status = 'pending';
        $order->total = $cart->getTotal();
        $order->created_at = time();
        $order->save();
        
        // Переносим товары из корзины в заказ
        foreach ($cart->items as $item) {
            $orderItem = new OrderItem();
            $orderItem->order_id = $order->id;
            $orderItem->product_id = $item->product_id;
            $orderItem->quantity = $item->quantity;
            $orderItem->price = $item->price;
            $orderItem->save();
            
            // Уменьшаем остаток
            $this->decreaseStock($item->product_id, $item->quantity);
        }
        
        // Очищаем корзину
        $this->cartRepository->clear($cart->id);
        
        return $order;
    }

    private function decreaseStock(int $productId, int $quantity): void
    {
        // Уменьшаем остаток товара
        $product = Product::findOne($productId);
        $product->stock -= $quantity;
        $product->save();
    }
}
```

### Ключевые выводы
- Контроллеры для обработки запросов
- Сервисы для бизнес-логики
- Репозитории для работы с данными
- Корзина → Заказ → Оплата
- Управление остатками товаров
MARKER,
        ],
    ],
];
