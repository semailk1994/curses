<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 3,
        'title' => 'Symfony 7: Мастер-класс по современному PHP-фреймворку',
        'slug' => 'symfony-7-master-class',
        'description' => 'Полный курс по Symfony 7: 10 модулей, 55+ уроков, тесты, практика. От установки до production-деплоя. Doctrine, Security, API Platform, Messenger, тестирование и финальный проект — Task Manager на Symfony 7.',
        'full_description' => <<<'SYMFONY_DATA'
## О курсе

Symfony — самый мощный и гибкий PHP-фреймворк. Его компоненты используются в Laravel, Drupal, Magento, WordPress (WP-CLI) и тысячах других проектов. Symfony — это не просто фреймворк, это экосистема компонентов, стандартов (PSR, HTTP Foundation, EventDispatcher) и лучших практик.

### Почему Symfony?

| Критерий | Symfony | Laravel | Другие |
|----------|---------|---------|--------|
| Гибкость | Максимальная (компоненты) | Средняя | Низкая |
| Производительность | Высокая (PHP 8.3+) | Средняя | — |
| Стандарты | PSR, HTTP Foundation, DI | Свои | Свои |
| Сообщество | Огромное (SymfonyCon) | Огромное | Маленькое |
| Сложность | Высокая | Средняя | — |
| Зарплата (€) | 3500-7000 | 2500-5000 | — |
| Компоненты | 60+ переиспользуемых | Встроенные | — |

### Что вы изучите

- **Symfony Framework**: Routing, Controllers, Twig, Forms
- **Doctrine ORM**: Entities, Migrations, QueryBuilder, DQL
- **Security**: Authentication, Authorization, Voters, JWT
- **API Platform**: REST API, GraphQL, OpenAPI docs
- **Messenger**: Queues, Async processing, Middleware
- **Mailer**: HTML emails, templates, queues
- **Serializer**: Normalizers, Encoders, Groups
- **Testing**: PHPUnit, WebTestCase, Panther
- **Deployment**: ENV, Cache, Docker, CI/CD

### Программа курса

**Модуль 1**: Основы Symfony (6 уроков)
**Модуль 2**: Symfony Workflow и HTTP (5 уроков)
**Модуль 3**: Doctrine ORM (7 уроков)
**Модуль 4**: Формы и валидация (5 уроков)
**Модуль 5**: Безопасность (6 уроков)
**Модуль 6**: REST API + API Platform (6 уроков)
**Модуль 7**: Продвинутые компоненты (6 уроков)
**Модуль 8**: Тестирование (5 уроков)
**Модуль 9**: Производительность и деплой (5 уроков)
**Модуль 10**: Финальный проект — Task Manager (6 уроков)

### Для кого этот курс

- PHP-разработчики с опытом ООП
- Разработчики с Laravel, желающие изучить Symfony
- Middle/Senior разработчики для систематизации знаний
- Все, кто хочет работать в продуктовой разработке

### Результат

После курса вы сможете самостоятельно разработать сложное Symfony-приложение с нуля до деплоя, пройти техническое собеседование на Symfony-разработчика и использовать любой из 60+ компонентов Symfony.
SYMFONY_DATA,
        'level' => 'intermediate',
        'language' => 'ru',
        'price' => 99.99,
        'subscription_required' => false,
        'duration' => 30000,
        'lessons_count' => 55,
        'rating' => 4.9,
        'students_count' => 1823,
        'reviews_count' => 215,
        'featured' => true,
        'featured_image' => '/curses/symfony.jpg',
        'status' => 'published',
        'published_at' => 'now',
        'requirements' => json_encode([
            'Уверенное знание PHP 8+ (ООП, типизация, интерфейсы)',
            'Понимание MVC (Model-View-Controller)',
            'Базовое знание SQL и реляционных БД',
            'Composer и Git установлены',
            'VS Code / PhpStorm с плагинами Symfony',
        ], JSON_UNESCAPED_UNICODE),
        'what_you_will_learn' => json_encode([
            'Symfony 7: Routing, Controllers, Event Dispatcher, DI Container',
            'Doctrine ORM: Entities, Migrations, Relations, QueryBuilder, DQL',
            'Безопасность: Authentication, Voters, Firewall, JWT (LexikJWTAuthenticationBundle)',
            'API Platform: REST, GraphQL, OpenAPI, Filters, Pagination',
            'Формы: Form Component, Validation Groups, Custom Constraints',
            'Messenger: Queues, Async, Middleware, Failed Messages',
            'Mailer: HTML Templates, Attachments, Queue Transport',
            'Serializer: Normalizers, Encoders, Serialization Groups',
            'Тестирование: PHPUnit, WebTestCase, Panther, DataFixtures',
            'Twig: Components, Functions, Filters, Macros, Extensions',
            'Console: CLI Commands, Input/Output, Progress Bar',
            'Performance: Cache, PHP-FPM, Blackfire, Profiling',
            'Deploy: Docker, Kubernetes, CI/CD, ENV Management',
        ], JSON_UNESCAPED_UNICODE),
        'target_audience' => json_encode([
            'PHP-разработчики с опытом ООП (1+ год)',
            'Junior Laravel-разработчики для расширения кругозора',
            'Middle-разработчики для систематизации',
            'Фрилансеры для работы над enterprise-проектами',
        ], JSON_UNESCAPED_UNICODE),
        'technologies' => ['php', 'symfony', 'mysql', 'docker'],
    ],

    'lessons' => [
        // ===================== MODULE 1: ОСНОВЫ SYMFONY (6 lessons + quiz) =====================
        [
            'title' => '1.1 Установка и первое знакомство с Symfony 7',
            'slug' => 'symfony-1-1-ustanovka',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'SYMFONY_DATA'
## Установка и первое знакомство с Symfony 7

### Требования Symfony 7

| Требование | Минимальная версия |
|------------|-------------------|
| PHP | 8.1+ (рекомендуется 8.3+) |
| Расширения PHP | Ctype, iconv, JSON, PCRE, Session, SimpleXML, Tokenizer |
| Composer | 2.5+ |
| Git | Любая стабильная |

### Установка Symfony CLI

Symfony CLI — официальный инструмент для разработки.

```bash
# Установка через WSL / Linux / macOS
curl -sS https://get.symfony.com/cli | bash

# Проверка
symfony -v

# Создание нового проекта
symfony new project-name --version=7.0 --webapp

# Альтернатива через Composer
composer create-project symfony/skeleton project-name
cd project-name
composer require webapp  # добавляет всыше компоненты
```

### Структура Symfony-проекта

```
project-name/
├── assets/                   # Web-ресурсы (CSS, JS)
│   └── app.js
├── bin/                      # Исполняемые файлы
│   └── console               # CLI-инструмент
├── config/                   # Конфигурация (YAML/XML/PHP)
│   ├── packages/             # Конфигурация бандлов
│   ├── routes/               # Маршруты
│   ├── services.yaml         # DI-контейнер
│   └── bundles.php           # Регистрация бандлов
├── migrations/               # Doctrine-миграции
├── public/                   # Document root
│   └── index.php             # Front controller
├── src/                      # PHP-код
│   ├── Controller/           # Контроллеры
│   ├── Entity/               # Doctrine-сущности
│   ├── Repository/           # Doctrine-репозитории
│   ├── Form/                 # Формы
│   ├── EventSubscriber/      # Обработчики событий
│   ├── Security/             # Voters, Authenticators
│   ├── Twig/                 # Twig-расширения
│   └── Kernel.php            # Ядро приложения
├── templates/                # Twig-шаблоны
├── tests/                    # Тесты (PHPUnit/Panther)
├── translations/             # Файлы перевода
├── var/                      # Runtime (кэш, логи)
├── vendor/                   # Composer-зависимости
├── .env                      # Переменные окружения
├── .env.local                # Локальные настройки (.gitignored)
├── composer.json
└── symfony.lock
```

### Запуск сервера

```bash
# Встроенный PHP-сервер (Symfony CLI)
symfony server:start

# С Docker
symfony server:start -d

# Остановить
symfony server:stop

# Ссылка: http://localhost:8000
```

### Проверка конфигурации

```bash
php bin/console about
# Выводит информацию о Symfony, PHP, окружении

php bin/console debug:container --parameters
# Параметры контейнера

php bin/console debug:autowiring
# Список сервисов, доступных для autowiring
```

### Первый Hello World

```php
// src/Controller/HelloController.php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HelloController extends AbstractController
{
    #[Route('/hello/{name}', name: 'app_hello')]
    public function index(string $name = 'World'): Response
    {
        return $this->render('hello/index.html.twig', [
            'name' => $name,
            'message' => 'Добро пожаловать в Symfony 7!',
        ]);
    }
}
```

```twig
{# templates/hello/index.html.twig #}
{% extends 'base.html.twig' %}

{% block title %}Hello {{ name }}{% endblock %}

{% block body %}
    <div class="container mt-5">
        <h1>Привет, {{ name }}! 🎵</h1>
        <p>{{ message }}</p>

        <div class="alert alert-info">
            <strong>Symfony 7</strong> установлен и работает!
        </div>

        <h2>Твой IP: {{ app.request.clientIp }}</h2>
        <h2>Текущий маршрут: {{ app.currentRoute }}</h2>
        <h2>Окружение: {{ app.environment }}</h2>
        <h2>Отладка: {{ app.debug ? 'Включена' : 'Отключена' }}</h2>
    </div>
{% endblock %}
```

### 💡 Совет профессионала

Symfony имеет три варианта установки:
- **Skeleton**: минимальный набор (для API)
- **Website**: `symfony new --webapp` (полный стек)
- **Micro**: `symfony new --micro` (один контроллер)

### Ключевые выводы
- Symfony 7 требует PHP 8.1+
- Symfony CLI — удобный инструмент для разработки
- `php bin/console` — CLI-инструмент (300+ команд)
- Атрибуты `#[Route]` для маршрутизации (PHP 8+)
- `bin/console about` — диагностика окружения
SYMFONY_DATA,
        ],
        [
            'title' => '1.2 Архитектура: Компоненты, Bundle, Flex',
            'slug' => 'symfony-1-2-arhitektura',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'SYMFONY_DATA'
## Архитектура Symfony: Компоненты, Bundle, Flex

### Компоненты Symfony

Symfony — это коллекция из 60+ слабо связанных PHP-компонентов. Каждый компонент решает одну задачу.

```php
// Топ-20 компонентов, которые нужно знать
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Security\Core\Security;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Cache\Adapter\AdapterInterface;
use Symfony\Component\Translation\TranslatorInterface;
use Symfony\Component\Process\Process;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Console\Application;
use Symfony\Component\Yaml\Yaml;
use Symfony\Component\Stopwatch\Stopwatch;
```

### Что такое Bundle?

Bundle — это директория, содержащая PHP-классы, конфигурацию, шаблоны. Это аналог "пакета" в Laravel. Всё в Symfony — это bundle.

```bash
# Создание собственного бандла
php bin/console make:bundle AcmeBlogBundle

# Топ-10 бандлов для Symfony 7
composer require doctrine/doctrine-bundle
composer require symfony/form
composer require symfony/security-bundle
composer require api-platform/core
composer require symfony/messenger
composer require symfony/mailer
composer require symfony/translation
composer require symfony/validator
composer require nelmio/api-doc-bundle
composer require friendsofsymfony/ckeditor-bundle
```

### Symfony Flex

Flex — система рецептов для автоматической конфигурации. При установке бандла Flex автоматически:
1. Добавляет класс в `bundles.php`
2. Создаёт файл конфигурации в `config/packages/`
3. Добавляет переменные в `.env`
4. Регистрирует маршруты

```bash
# Flex рецепт для Doctrine: создаёт config/packages/doctrine.yaml, .env переменные
composer require doctrine/orm

# Рецепт для API Platform: создаёт api/config/packages/api_platform.yaml
composer require api
```

### Вендоры Symfony

```bash
# Просмотр установленных бандлов
php bin/console debug:container --show-arguments

# Список всех рецепсов
composer recipes

# Статус рецепта конкретного пакета
composer recipes symfony/framework-bundle
```

### Ключевые выводы
- Компоненты — строительные блоки Symfony (60+)
- Bundle — упаковка компонентов с конфигурацией
- Flex — автоматическая конфигурация через рецепты
- `composer recipes` для управления рецептами
- `php bin/console` для отладки
SYMFONY_DATA,
        ],
        [
            'title' => '1.3 Маршрутизация (Routing) — от простого к сложному',
            'slug' => 'symfony-1-3-routing',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'SYMFONY_DATA'
## Маршрутизация (Routing)

### Атрибуты маршрутов (PHP 8+)

```php
use Symfony\Component\Routing\Attribute\Route;

class BlogController extends AbstractController
{
    // Базовый маршрут
    #[Route('/blog', name: 'blog_index')]
    public function index(): Response {}

    // С параметрами
    #[Route('/blog/{slug}', name: 'blog_show')]
    public function show(string $slug): Response {}

    // С обязательными параметрами
    #[Route('/blog/{page}', name: 'blog_paginated', requirements: ['page' => '\d+'])]
    public function paginated(int $page): Response {}

    // HTTP-методы
    #[Route('/api/posts', name: 'api_posts_create', methods: ['POST'])]
    public function create(Request $request): Response {}

    // Несколько маршрутов для одного метода
    #[Route('/api/posts/{id}', name: 'api_posts_get', methods: ['GET'])]
    #[Route('/api/posts/{id}', name: 'api_posts_update', methods: ['PUT'])]
    public function handle(int $id, Request $request): Response {}
}
```

### Формат параметров (Requirements)

```php
// Требования URL // условия
#[Route('/blog/{slug}', requirements: [
    'slug' => '[a-z0-9-]+',
    'page' => '\d+',
])]

// Значения по умолчанию
#[Route('/blog/{page}', defaults: ['page' => 1])]

// HTTP-методы
#[Route('/api/posts/{id}', methods: ['GET', 'HEAD'])]

// Параметры локали
#[Route('/{_locale}/blog', requirements: [
    '_locale' => 'en|ru|fr',
])]
```

### Группировка маршрутов (Route Attributes)

```php
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin', name: 'admin_')]
class AdminController extends AbstractController
{
    #[Route('/dashboard', name: 'dashboard')]  // admin_dashboard
    public function dashboard(): Response {}

    #[Route('/users', name: 'users')]  // admin_users
    public function users(): Response {}
}
```

### YAML-маршруты (альтернатива атрибутам)

```yaml
# config/routes.yaml
blog_index:
    path: /blog
    controller: App\Controller\BlogController::index
    methods: GET

blog_show:
    path: /blog/{slug}
    controller: App\Controller\BlogController::show
    requirements:
        slug: '[a-z0-9-]+'

# Группировка
admin_area:
    resource: ../src/Controller/Admin/
    type: attribute
    prefix: /admin
    name_prefix: admin_
```

### Генерация URL

```php
// В контроллере
$url = $this->generateUrl('blog_show', ['slug' => 'hello-world']);

// В Twig
<a href="{{ path('blog_show', {slug: post.slug}) }}">{{ post.title }}</a>

// Абсолютный URL
$this->generateUrl('blog_show', ['slug' => 'hello'], UrlGeneratorInterface::ABSOLUTE_URL);
```

### Практическое задание

Создайте контроллер с 5 маршрутами:
1. `GET /posts` — список постов
2. `GET /posts/new` — форма создания
3. `POST /posts` — создание поста
4. `GET /posts/{id}` — просмотр поста
5. `DELETE /posts/{id}` — удаление поста (только админ)

```php
#[Route('/posts')]
class PostController extends AbstractController
{
    #[Route('', name: 'post_index', methods: ['GET'])]
    public function index(PostRepository $repo): Response
    {
        return $this->render('post/index.html.twig', [
            'posts' => $repo->findAll(),
        ]);
    }

    #[Route('/{id}', name: 'post_show', methods: ['GET'])]
    public function show(Post $post): Response
    {
        return $this->render('post/show.html.twig', [
            'post' => $post,
        ]);
    }
}
```

### 💡 Отладка маршрутов

```bash
# Все маршруты
php bin/console debug:router

# По имени
php bin/console debug:router post_show

# По URL
php bin/console router:match /blog/my-post
```

### Ключевые выводы
- Атрибуты `#[Route]` — современный способ
- `requirements` для валидации параметров
- Группировка с `#[Route('/prefix', name: 'prefix_')]`
- `debug:router` для отладки
- `path()` в Twig, `generateUrl()` в PHP
SYMFONY_DATA,
        ],
        [
            'title' => '1.4 Контроллеры и Response — как всё устроено',
            'slug' => 'symfony-1-4-controllers',
            'type' => 'text',
            'sort_order' => 3,
            'is_free' => true,
            'content' => <<<'SYMFONY_DATA'
## Контроллеры и Response

### Response — основа ответа

```php
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProductController extends AbstractController
{
    #[Route('/product/{id}')]
    public function show(int $id): Response
    {
        // HTML Response (через Twig)
        return $this->render('product/show.html.twig', [
            'product' => $product,
        ]);

        // JSON Response (REST API)
        return $this->json([
            'id' => $product->getId(),
            'name' => $product->getName(),
            'price' => $product->getPrice(),
        ]);

        // Redirect
        return $this->redirectToRoute('product_index');

        // Redirect с флеш-сообщением
        $this->addFlash('success', 'Товар создан!');
        return $this->redirectToRoute('product_index');

        // Binary file
        return $this->file('/path/to/invoice.pdf');

        // Plain text
        return new Response('Содержимое страницы');
    }
}
```

### Request — получение данных

```php
use Symfony\Component\HttpFoundation\Request;

class FormController extends AbstractController
{
    #[Route('/form', name: 'form_submit', methods: ['POST'])]
    public function submit(Request $request): Response
    {
        // Параметры запроса
        $name = $request->request->get('name');         // POST
        $page = $request->query->get('page', 1);        // GET
        $token = $request->headers->get('X-Auth-Token'); // Header
        $method = $request->getMethod();                // POST
        $format = $request->getContentTypeFormat();     // json, html
        $locale = $request->getLocale();                // ru

        // JSON body
        $data = json_decode($request->getContent(), true);

        // Сессия
        $session = $request->getSession();
        $session->set('last_visit', new \DateTime());
        $lastVisit = $session->get('last_visit');

        return $this->json(compact('name', 'page'));
    }
}
```

### AbstractController — унаследованные методы

```php
class BaseController extends AbstractController
{
    // Доступные методы:
    // $this->render()           — рендеринг Twig
    // $this->json()             — JSON ответ
    // $this->redirectToRoute()  — редирект
    // $this->generateUrl()      — генерация URL
    // $this->createForm()       — создание формы
    // $this->addFlash()         — флеш-сообщение
    // $this->isGranted()        — проверка прав
    // $this->getUser()          — текущий пользователь
    // $this->denyAccessUnlessGranted() — проверка с 403
    // $this->createNotFoundException() — 404
    // $this->file()             — загрузка файла
    // $this->forward()          — вызов другого контроллера
}
```

### Forward — вызов другого контроллера

```php
class MainController extends AbstractController
{
    #[Route('/page/{slug}')]
    public function page(string $slug): Response
    {
        return $this->forward(PageController::class . '::show', [
            'slug' => $slug,
        ]);
    }
}
```

### Практическое задание

Создайте контроллер, который обрабатывает загрузку файла:

```php
#[Route('/upload', name: 'file_upload')]
public function upload(Request $request): Response
{
    $file = $request->files->get('document');

    if ($file) {
        $originalName = $file->getClientOriginalName();
        $mimeType = $file->getMimeType();
        $size = $file->getSize();

        $newFilename = bin2hex(random_bytes(16)) . '.' . $file->guessExtension();
        $file->move($this->getParameter('uploads_dir'), $newFilename);

        $this->addFlash('success', "Файл $originalName загружен!");
    }

    return $this->render('file/upload.html.twig');
}
```

### Ключевые выводы
- `Response` — основа Symfony (всё строится вокруг Request → Response)
- `$this->json()` для API, `$this->render()` для HTML
- `$this->file()` для скачивания файлов
- `$request->request->get()` для POST, `$request->query->get()` для GET
- `AbstractController` предоставляет 15+ удобных методов
SYMFONY_DATA,
        ],
        [
            'title' => '1.5 Twig — мощный шаблонизатор Symfony',
            'slug' => 'symfony-1-5-twig',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Twig — мощный шаблонизатор Symfony

### Почему Twig?

Twig — самый безопасный и быстрый шаблонизатор PHP благодаря:
- **Sandbox**: ограничение опасных операций
- **Autoescape**: всё экранируется по умолчанию
- **Cache**: шаблоны компилируются в PHP
- **Template inheritance**: мощное наследование

### Основы синтаксиса

```twig
{# Комментарий #}

{{ variable }}                  {# Вывод (экранированный) #}
{{ variable|raw }}              {# Без экранирования #}
{{ 'text' ~ variable }}         {# Конкатенация #}

{% if condition %} ... {% endif %}
{% for item in items %} ... {% endfor %}
{% set name = 'Иван' %}         {# Присваивание #}
```

### Наследование шаблонов

```twig
{# templates/base.html.twig #}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{% block title %}My App{% endblock %}</title>
    {% block stylesheets %}
        <link rel="stylesheet" href="{{ asset('styles/app.css') }}">
    {% endblock %}
</head>
<body>
    <header>
        {% block header %}
            {% include 'partials/nav.html.twig' %}
        {% endblock %}
    </header>

    <main>
        {% block body %}{% endblock %}
    </main>

    <footer>
        {% block footer %}{% endblock %}
    </footer>

    {% block javascripts %}
        <script src="{{ asset('bundles/fosjsrouting/js/router.min.js') }}"></script>
        <script src="{{ asset('js/app.js') }}"></script>
    {% endblock %}
</body>
</html>
```

```twig
{# templates/product/index.html.twig #}
{% extends 'base.html.twig' %}

{% block title %}Список товаров{% endblock %}

{% block body %}
    <h1>Товары</h1>

    {% for product in products %}
        <div class="card">
            <h2>{{ product.name }}</h2>
            <p>{{ product.description|slice(0, 100) }}...</p>
            <p class="price">{{ product.price|format_currency('RUB') }}</p>
        </div>
    {% else %}
        <p>Товаров пока нет</p>
    {% endfor %}
{% endblock %}
```

### Встроенные фильтры

```twig
{{ 'Hello'|upper }}              {# HELLO #}
{{ 'Hello'|lower }}              {# hello #}
{{ 'hello'|capitalize }}         {# Hello #}
{{ 'hello world'|title }}        {# Hello World #}

{{ 'text'|length }}              {# 4 #}
{{ [1, 2, 3]|length }}           {# 3 #}
{{ [1, 2, 3]|first }}            {# 1 #}
{{ [1, 2, 3]|last }}             {# 3 #}
{{ [3, 1, 2]|sort }}             {# [1, 2, 3] #}
{{ [1, 2, 3]|join(', ') }}       {# 1, 2, 3 #}

{{ 'text'|slice(0, 2) }}         {# te #}
{{ '<p>text</p>'|striptags }}    {# text #}
{{ 'text'|default('n/a') }}      {# text #}
{{ null|default('n/a') }}        {# n/a #}

{{ date|date('d.m.Y H:i') }}     {# 15.03.2024 14:30 #}
{{ date|ago }}                   {# 3 часа назад #}

{{ '<script>alert(1)</script>'|e('js') }}  {# экранирование для JS #}
{{ 'Привет'|url_encode }}         {# %D0%9F%D1%80%D0%B8%D0%B2%D0%B5%D1%82 #}
```

### Глобальные переменные Twig

```twig
{{ app.user }}               {# Текущий пользователь #}
{{ app.request }}            {# Текущий запрос #}
{{ app.session }}            {# Сессия #}
{{ app.flashes() }}          {# Флеш-сообщения #}
{{ app.environment }}        {# dev / prod / test #}
{{ app.debug }}              {# true / false #}

{# Полезные функции #}
{{ path('route_name', {slug: 'test'}) }}  {# URL по маршруту #}
{{ asset('js/app.js') }}                  {# Путь к статике #}
{{ absolute_url(path('route')) }}         {# Абсолютный URL #}
{{ csrf_token('authenticate') }}          {# CSRF-токен #}
```

### Twig-компоненты (UX)

```bash
composer require symfony/ux-twig-component
```

```twig
{# Создание компонента: templates/components/Alert.html.twig #}
<div {{ attributes.defaults({class: 'alert alert-' ~ type}) }}>
    {{ message }}
</div>

{# Использование #}
<twig:Alert type="success" message="Операция выполнена!" />
<twig:Alert type="danger" message="Произошла ошибка!" />
```

### Практическое задание

Создайте макет сайта и 3 страницы с наследованием:

```twig
{# templates/partials/product_card.html.twig #}
<article class="product-card" {{ attributes }}>
    <img src="{{ asset(product.image) }}" alt="{{ product.name }}">
    <h3>{{ product.name }}</h3>
    <p>{{ product.description|u.truncate(80, '...') }}</p>
    <p class="price">{{ product.price|format_currency('USD') }}</p>
    {% if product.inStock %}
        <span class="badge badge-success">В наличии</span>
    {% else %}
        <span class="badge badge-danger">Нет в наличии</span>
    {% endif %}
</article>
```

### Ключевые выводы
- Twig безопасен: autoescape по умолчанию
- Наследование через `extends` + `block`
- Фильтры: `|date`, `|upper`, `|format_currency`
- Глобал `app` — доступ к приложению
- Компоненты `twig:Alert` (Symfony UX)
- `u.truncate()` для обрезки текста
SYMFONY_DATA,
        ],
        [
            'title' => '1.6 Конфигурация и окружения (.env, YAML, PHP)',
            'slug' => 'symfony-1-6-config',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Конфигурация и окружения

### Symfony .env — управление окружением

```env
# .env — базовый файл (commit в Git)
APP_ENV=dev
APP_SECRET=your-secret-here
DATABASE_URL="mysql://app:!ChangeMe!@127.0.0.1:3306/app?serverVersion=8"

# .env.local — локальные настройки (НЕ commit)
APP_SECRET=my-local-secret
DATABASE_URL="mysql://root:password@127.0.0.1:3306/symfony"

# .env.prod — продакшен (commit, переопределяется в CI)
APP_ENV=prod
APP_DEBUG=0
```

### Файлы конфигурации (YAML)

```yaml
# config/packages/framework.yaml
framework:
    secret: '%env(APP_SECRET)%'
    #csrf_protection: true
    #session:
    #    handler_id: null
    #esi: true
    #fragments: true
    php_errors:
        log: true
    trusted_hosts: ['^localhost|example\.com$']
    trusted_proxies: '127.0.0.1'
    trusted_headers: ['x-forwarded-for', 'x-forwarded-host']
```

```yaml
# config/packages/doctrine.yaml
doctrine:
    dbal:
        url: '%env(DATABASE_URL)%'
        profiling_collect_backtrace: '%kernel.debug%'
        use_savepoints: true
    orm:
        auto_generate_proxy_classes: true
        enable_lazy_ghost_objects: true
        report_fields_where_declared: true
        validate_xml_mapping: true
        naming_strategy: doctrine.orm.naming_strategy.underscore_number_aware
        auto_mapping: true
        mappings:
            App:
                type: attribute
                is_bundle: false
                dir: '%kernel.project_dir%/src/Entity'
                prefix: 'App\Entity'
                alias: App
```

### Разные окружения

```yaml
# config/packages/dev/web_profiler.yaml
when@dev:
    web_profiler:
        toolbar: true
        intercept_redirects: false

    framework:
        profiler:
            only_exceptions: false
            collect_serializer_data: true
```

```yaml
# config/packages/prod/monolog.yaml
when@prod:
    monolog:
        handlers:
            main:
                type: fingers_crossed
                action_level: ERROR
                handler: nested
            nested:
                type: stream
                path: 'php://stderr'
                level: DEBUG
            console:
                type: console
                process_psr_3_messages: false
                channels: ['!event', '!doctrine']
```

### Кастомная конфигурация

```yaml
# config/services.yaml
parameters:
    app.admin_email: 'admin@example.com'
    app.uploads_dir: '%kernel.project_dir%/var/uploads'
    app.pagination.per_page: 20

services:
    _defaults:
        autowire: true
        autoconfigure: true

    App\:
        resource: '../src/'
        exclude:
            - '../src/DependencyInjection/'
            - '../src/Entity/'
            - '../src/Kernel.php'
```

```php
// В контроллере
$adminEmail = $this->getParameter('app.admin_email');
$perPage = $this->getParameter('app.pagination.per_page');
```

### Практическое задание

Создайте свой конфигурационный параметр и используйте его:

```yaml
# config/packages/app.yaml (новый файл)
parameters:
    app.features:
        dark_mode: true
        social_login: false
        export_pdf: true
    app.limits:
        max_upload_size: 10485760  # 10MB
        rate_limit: 100
```

```php
// В контроллере
$features = $this->getParameter('app.features');
$limits = $this->getParameter('app.limits');
```

### Ключевые выводы
- `.env` для секретов, YAML для конфигурации
- `when@dev`, `when@prod` для окружений
- `%env(APP_SECRET)%` для доступа к ENV в YAML
- `$this->getParameter()` в коде
- `autowire: true` — автоматическое DI (рекомендуется)
- `config/packages/*.yaml` — конфигурация бандлов
SYMFONY_DATA,
        ],

        // MODULE 1 QUIZ
        [
            'title' => '📝 Тест: Основы Symfony',
            'slug' => 'quiz-symfony-1-basics',
            'type' => 'quiz',
            'sort_order' => 6,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест: Основы Symfony 7',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой PHP требуется для Symfony 7?', 'type' => 'single', 'options' => ['7.4+', '8.0+', '8.1+', '8.3+'], 'correct_answer' => 2, 'explanation' => 'Symfony 7 требует PHP 8.1+ (рекомендуется 8.3+).', 'xp' => 5],
                    ['question' => 'Как создать новый Symfony-проект?', 'type' => 'single', 'options' => ['symfony create', 'symfony new', 'composer create-project symfony/skeleton', 'npm init symfony'], 'correct_answer' => 1, 'explanation' => 'symfony new project-name или composer create-project symfony/skeleton.', 'xp' => 5],
                    ['question' => 'Каким способом задаются маршруты в Symfony 7?', 'type' => 'single', 'options' => ['Через YAML', 'Через атрибуты #[Route]', 'Через PHP-комментарии', 'Все варианты возможны'], 'correct_answer' => 3, 'explanation' => 'Symfony поддерживает атрибуты (рекомендуется), YAML, XML и PHP аннотации.', 'xp' => 10],
                    ['question' => 'Какой front controller используется в Symfony?', 'type' => 'single', 'options' => ['app.php', 'index.php', 'main.php', 'kernel.php'], 'correct_answer' => 1, 'explanation' => 'Front controller — public/index.php.', 'xp' => 5],
                    ['question' => 'Что такое Bundle в Symfony?', 'type' => 'single', 'options' => ['Пакет PHP-кода с конфигурацией', 'CSS-файл', 'База данных', 'Docker-образ'], 'correct_answer' => 0, 'explanation' => 'Bundle — это структурированная директория с PHP-классами, конфигурацией и шаблонами.', 'xp' => 10],
                    ['question' => 'Какая команда показывает все маршруты?', 'type' => 'single', 'options' => ['bin/console routes', 'bin/console debug:router', 'bin/console router:list', 'bin/console route:show'], 'correct_answer' => 1, 'explanation' => 'debug:router показывает все зарегистрированные маршруты.', 'xp' => 10],
                    ['question' => 'Что делает Twig по умолчанию?', 'type' => 'single', 'options' => ['Ничего', 'Автоматически экранирует вывод', 'Удаляет HTML', 'Минифицирует CSS'], 'correct_answer' => 1, 'explanation' => 'Twig автоматически экранирует весь вывод (autoescape).', 'xp' => 10],
                    ['question' => 'Какой файл конфигурации НЕ должен попасть в Git?', 'type' => 'single', 'options' => ['config/services.yaml', '.env.local', '.env', 'config/packages/framework.yaml'], 'correct_answer' => 1, 'explanation' => '.env.local содержит локальные секреты и добавлен в .gitignore.', 'xp' => 15],
                    ['question' => 'Что такое Flex-рецепт?', 'type' => 'single', 'options' => ['Документация по API', 'Автоматическая конфигурация бандла', 'Схема БД', 'Шаблон письма'], 'correct_answer' => 1, 'explanation' => 'Flex-рецепт автоматически конфигурирует бандл при установке.', 'xp' => 15],
                    ['question' => 'Как получить параметр конфигурации в контроллере?', 'type' => 'single', 'options' => ['$this->config()', '$this->getParameter()', 'config()->get()', 'env()'], 'correct_answer' => 1, 'explanation' => '$this->getParameter() получает параметр из контейнера.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 2: HTTP KERNEL, DI, EVENT DISPATCHER (5 lessons + quiz) =====================
        [
            'title' => '2.1 HTTP Kernel: Request → Response Lifecycle',
            'slug' => 'symfony-2-1-http-kernel',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## HTTP Kernel: Request → Response Lifecycle

### Полный цикл запроса

```
Request → Kernel::handle()
   1. Request создаётся из $_GET, $_POST, $_SERVER
   2. Kernel::boot() — загрузка бандлов
   3. Event KERNEL.REQUEST — роутинг
   4. Event KERNEL.CONTROLLER — создание контроллера
   5. Event KERNEL.CONTROLLER_ARGUMENTS — аргументы
   6. Controller выполняется
   7. Event KERNEL.VIEW — конвертация в Response
   8. Event KERNEL.RESPONSE — модификация ответа
   9. Event KERNEL.FINISH_REQUEST — финализация
   10. Event KERNEL.TERMINATE — логирование, завершение
Response ← Kernel::handle()
```

### Класс Kernel

```php
// src/Kernel.php
class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    public function registerBundles(): iterable
    {
        $contents = require $this->getProjectDir() . '/config/bundles.php';
        foreach ($contents as $class => $envs) {
            if ($envs[$this->getEnvironment()] ?? $envs['all'] ?? false) {
                yield new $class();
            }
        }
    }
}
```

### EventSubscriber — перехват жизненного цикла

```bash
php bin/console make:subscriber ExceptionSubscriber
```

```php
// src/EventSubscriber/ExceptionSubscriber.php
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\KernelEvents;

class ExceptionSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::EXCEPTION => ['onKernelException', 0],
        ];
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();
        $request = $event->getRequest();

        // Если запрос ожидает JSON — возвращаем JSON
        if ($request->getContentTypeFormat() === 'json') {
            $response = new JsonResponse([
                'error' => $exception->getMessage(),
                'code' => $exception->getCode(),
            ], $exception->getCode() ?: 500);

            $event->setResponse($response);
        }
    }
}
```

### Кастомный Response Listener

```php
// src/EventSubscriber/ResponseSubscriber.php
class ResponseSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::RESPONSE => ['onKernelResponse', -10],
        ];
    }

    public function onKernelResponse(ResponseEvent $event): void
    {
        $response = $event->getResponse();

        // Добавление заголовков безопасности
        $response->headers->add([
            'X-Frame-Options' => 'SAMEORIGIN',
            'X-Content-Type-Options' => 'nosniff',
            'X-XSS-Protection' => '1; mode=block',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
        ]);

        // Размер ответа (для статиcтики)
        $response->headers->set('X-Response-Size', strlen($response->getContent()));
    }
}
```

### Ключевые выводы
- Symfony обрабатывает запрос через 10 событий Kernel
- EventSubscriber — расширение поведения ядра
- `KernelEvents::EXCEPTION` — кастомная обработка ошибок
- `KernelEvents::RESPONSE` — модификация перед отправкой
- `KernelEvents::TERMINATE` — действия после отправки
SYMFONY_DATA,
        ],
        [
            'title' => '2.2 Dependency Injection Container — ядро приложения',
            'slug' => 'symfony-2-2-di-container',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Dependency Injection Container — ядро приложения

### Что такое DI Container?

DI Container — это сервис, который создаёт и управляет объектами (сервисами). Он автоматически разрешает зависимости.

### Autowiring — автоматическое подключение

```php
// Сервис автоматически регистрируется и готов к DI
class NewsletterManager
{
    public function __construct(
        private MailerInterface $mailer,
        private EntityManagerInterface $em,
        private LoggerInterface $logger,
    ) {}
}

// Контроллер — все зависимости внедрены автоматически
class NewsletterController extends AbstractController
{
    #[Route('/newsletter/send', name: 'newsletter_send')]
    public function send(
        NewsletterManager $manager,  // Autowired!
        Request $request,
        TranslatorInterface $translator,
        CacheInterface $cache,
    ): Response {
        // $manager уже готов к работе
    }
}
```

### Ручная конфигурация сервисов

```yaml
# config/services.yaml
services:
    App\Service\PaymentService:
        arguments:
            $apiKey: '%env(STRIPE_API_KEY)%'
            $httpClient: '@http_client'
            $logger: '@logger'

    App\Service\MailerService:
        arguments:
            $fromEmail: 'noreply@example.com'
            $templates:
                welcome: 'emails/welcome.html.twig'
                invoice: 'emails/invoice.html.twig'

    # Tagged services
    App\Notifier\Channel\:
        resource: '../src/Notifier/Channel/'
        tags: ['app.notifier.channel']
```

### Service Tags и Compiler Passes

```php
// Автоматическая регистрация обработчиков
interface NotificationChannelInterface
{
    public function send(User $user, string $message): void;
}

// Все классы, реализующие интерфейс, найдутся автоматически
class NotificationService
{
    public function __construct(
        /** @param NotificationChannelInterface[] $channels */
        private iterable $channels,
    ) {}

    public function sendAll(User $user, string $message): void
    {
        foreach ($this->channels as $channel) {
            $channel->send($user, $message);
        }
    }
}
```

### Практическое задание

Создайте сервис с зависимостями и используйте в контроллере:

```php
// src/Service/CurrencyConverter.php
class CurrencyConverter
{
    private CacheInterface $cache;
    private HttpClientInterface $httpClient;

    public function __construct(
        CacheInterface $cache,
        HttpClientInterface $httpClient,
        private string $apiKey,
    ) {
        $this->cache = $cache;
        $this->httpClient = $httpClient;
    }

    public function convert(float $amount, string $from, string $to): float
    {
        $rate = $this->cache->get("rate_${from}_${to}", function() use ($from, $to) {
            $response = $this->httpClient->request('GET', "https://api.exchangerate.com/v1/{$from}/{$to}", [
                'headers' => ['Authorization' => "Bearer {$this->apiKey}"],
            ]);
            return $response->toArray()['rate'];
        });

        return $amount * $rate;
    }
}
```

### Ключевые выводы
- Autowiring — автоматическое DI (рекомендуется)
- `config/services.yaml` — ручная конфигурация
- Tags — маркировка сервисов для авто-обнаружения
- `$this->getParameter()` для параметров
- `@service_id` в YAML для ссылок на сервисы
SYMFONY_DATA,
        ],
        [
            'title' => '2.3 Event Dispatcher — система событий',
            'slug' => 'symfony-2-3-event-dispatcher',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Event Dispatcher — система событий

### Создание события

```php
// src/Event/OrderCreatedEvent.php
namespace App\Event;

use App\Entity\Order;
use Symfony\Contracts\EventDispatcher\Event;

class OrderCreatedEvent extends Event
{
    public const NAME = 'order.created';

    public function __construct(
        private Order $order,
    ) {}

    public function getOrder(): Order
    {
        return $this->order;
    }
}
```

### Dispathcing события

```php
use App\Event\OrderCreatedEvent;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

class OrderService
{
    public function __construct(
        private EventDispatcherInterface $dispatcher,
        private EntityManagerInterface $em,
    ) {}

    public function createOrder(array $data): Order
    {
        $order = new Order();
        // ... создание заказа
        $this->em->persist($order);
        $this->em->flush();

        // Отправка события
        $this->dispatcher->dispatch(
            new OrderCreatedEvent($order),
            OrderCreatedEvent::NAME
        );

        return $order;
    }
}
```

### Обработчики событий

```php
// src/EventSubscriber/OrderSubscriber.php
use App\Event\OrderCreatedEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class OrderSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private MailerInterface $mailer,
        private LoggerInterface $logger,
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            OrderCreatedEvent::NAME => [
                ['sendConfirmationEmail', 10],
                ['logOrderCreation', -10],
                ['updateStats', -20],
            ],
        ];
    }

    public function sendConfirmationEmail(OrderCreatedEvent $event): void
    {
        $order = $event->getOrder();
        $this->mailer->send(
            'emails/order_confirmation.html.twig',
            ['order' => $order]
        );
    }

    public function logOrderCreation(OrderCreatedEvent $event): void
    {
        $this->logger->info('Заказ создан', [
            'order_id' => $event->getOrder()->getId(),
            'amount' => $event->getOrder()->getTotal(),
        ]);
    }

    public function updateStats(OrderCreatedEvent $event): void
    {
        // Обновление статистики...
    }
}
```

### Практическое задание

Создайте событие "UserRegistered" с 3 подписчиками:

1. Отправка приветственного письма
2. Создание профиля пользователя
3. Отправка уведомления админу

```php
// src/Event/UserRegisteredEvent.php
class UserRegisteredEvent extends Event
{
    public const NAME = 'user.registered';

    public function __construct(private User $user) {}
    public function getUser(): User { return $this->user; }
}
```

### Ключевые выводы
- Event — класс с данными о событии
- EventDispatcher — шина событий
- EventSubscriber — обработчик с приоритетами
- Приоритет: 0 (default), >0 (до), <0 (после)
- События развязывают код (loose coupling)
SYMFONY_DATA,
        ],
        [
            'title' => '2.4 Middleware и Kernel Events',
            'slug' => 'symfony-2-4-middleware',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Middleware и Kernel Events

### Встроенные Kernel Events

```php
use Symfony\Component\HttpKernel\KernelEvents;

// Порядок событий с приоритетами:
KernelEvents::REQUEST        // + перед контроллером (роутинг)
KernelEvents::EXCEPTION      // при исключении
KernelEvents::CONTROLLER     // после выбора контроллера
KernelEvents::CONTROLLER_ARGUMENTS // после разрешения аргументов
KernelEvents::VIEW           // если контроллер вернул массив
KernelEvents::RESPONSE       // после создания ответа (модификация)
KernelEvents::FINISH_REQUEST // после ответа
KernelEvents::TERMINATE      // после отправки (логгирование)
```

### Пример: CORS Middleware

```php
// src/EventSubscriber/CorsSubscriber.php
class CorsSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['onKernelRequest', 9999],
            KernelEvents::RESPONSE => ['onKernelResponse', -9999],
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();

        // Preflight CORS
        if ($request->getMethod() === 'OPTIONS') {
            $response = new Response();
            $response->headers->set('Access-Control-Allow-Origin', '*');
            $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
            $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization');
            $response->headers->set('Access-Control-Max-Age', '86400');
            $event->setResponse($response);
        }
    }

    public function onKernelResponse(ResponseEvent $event): void
    {
        $response = $event->getResponse();
        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
    }
}
```

### Практика: Request Logger

```php
// src/EventSubscriber/RequestLoggerSubscriber.php
class RequestLoggerSubscriber implements EventSubscriberInterface
{
    public function __construct(private LoggerInterface $logger) {}

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::TERMINATE => ['logRequest', 0],
        ];
    }

    public function logRequest(TerminateEvent $event): void
    {
        $request = $event->getRequest();
        $response = $event->getResponse();

        $this->logger->info('Request completed', [
            'method' => $request->getMethod(),
            'url' => $request->getUri(),
            'status' => $response->getStatusCode(),
            'duration' => microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'],
            'user' => $request->getUserIdentifier(),
        ]);
    }
}
```

### Ключевые выводы
- 8 Kernel Events для перехвата lifecycle
- CORS — типичная задача для middleware
- `KernelEvents::TERMINATE` для post-response действий
- `KernelEvents::RESPONSE` для модификации ответа
- Подписчики с высоким приоритетом выполняются первыми
SYMFONY_DATA,
        ],
        [
            'title' => '2.5 Web Profiler и Debug Toolbar',
            'slug' => 'symfony-2-5-profiler',
            'type' => 'text',
            'sort_order' => 11,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Web Profiler и Debug Toolbar

### Profiler — лучший друг разработчика

Profiler показывает всё, что происходит при запросе:

- **Request**: GET/POST, headers, session
- **DB Queries**: Doctrine SQL с параметрами (и EXPLAIN!)
- **Twig**: время рендеринга, блоки
- **Cache**: hits/misses (Redis, APCu)
- **Logs**: Monolog, твои логи
- **Events**: все события + подписчики
- **Mailer**: письма (перехватывает в dev)
- **Routing**: matched route
- **Security**: пользователь, роли
- **Performance**: время, память, вызовы

### Установка

```bash
composer require --dev symfony/debug-bundle
composer require --dev symfony/web-profiler-bundle
```

### Использование

```php
// В контроллере
public function someAction(): Response
{
    // Профилирование участка кода
    $stopwatch = $this->get('debug.stopwatch');
    $stopwatch->start('heavy-operation');

    // ... тяжёлая операция

    $event = $stopwatch->stop('heavy-operation');
    $duration = $event->getDuration(); // ms

    // Логирование в Profiler
    dump($someData);  // в панель Debug
    dd($someData);    // die + dump

    return $this->render('page.html.twig');
}
```

### Profiler в тестах

```php
class ProfilerTest extends WebTestCase
{
    public function testProfilerIsEnabled(): void
    {
        $client = static::createClient();
        $client->enableProfiler();

        $crawler = $client->request('GET', '/');

        $profile = $client->getProfile();
        $this->assertLessThan(500, $profile->getDuration());  // < 0.5s
        $this->assertLessThan(10, $profile->getCollector('db')->getQueryCount());
    }
}
```

### Ключевые выводы
- Profiler — essential инструмент Symfony
- Показывает все SQL-запросы с параметрами
- `dump()` для отладки, `dd()` чтобы остановить
- В тестах `enableProfiler()` + `getProfile()`
- На production Profiler отключён для безопасности
SYMFONY_DATA,
        ],

        // MODULE 2 QUIZ
        [
            'title' => '📝 Тест: HTTP Kernel, DI, Events',
            'slug' => 'quiz-symfony-2-kernel',
            'type' => 'quiz',
            'sort_order' => 12,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: HTTP Kernel, DI, Event Dispatcher',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Сколько основных событий в Kernel?', 'type' => 'single', 'options' => ['5', '8', '10', '12'], 'correct_answer' => 1, 'explanation' => 'Kernel имеет 8 событий: REQUEST, EXCEPTION, CONTROLLER, CONTROLLER_ARGUMENTS, VIEW, RESPONSE, FINISH_REQUEST, TERMINATE.', 'xp' => 10],
                    ['question' => 'Что такое autowiring?', 'type' => 'single', 'options' => ['Автозагрузка классов', 'Автоматическое DI', 'Автоматические тесты', 'Автозаполнение форм'], 'correct_answer' => 1, 'explanation' => 'Autowiring — автоматическое внедрение зависимостей через типы аргументов конструктора.', 'xp' => 10],
                    ['question' => 'Какой EventSubscriber ловит исключения?', 'type' => 'single', 'options' => ['onKernelRequest', 'onKernelException', 'onKernelResponse', 'onKernelTerminate'], 'correct_answer' => 1, 'explanation' => 'KernelEvents::EXCEPTION — событие для исключений.', 'xp' => 10],
                    ['question' => 'Где конфигурируются сервисы вручную?', 'type' => 'single', 'options' => ['config/services.yaml', '.env', 'src/Service/', 'composer.json'], 'correct_answer' => 0, 'explanation' => 'services.yaml — конфигурация сервисов DI-контейнера.', 'xp' => 10],
                    ['question' => 'Что такое KernelEvents::TERMINATE?', 'type' => 'single', 'options' => ['Перед контроллером', 'После отправки ответа', 'При ошибке', 'При редиректе'], 'correct_answer' => 1, 'explanation' => 'Terminate вызывается после отправки ответа пользователю.', 'xp' => 15],
                    ['question' => 'Как получить Profiler в тесте?', 'type' => 'single', 'options' => ['$client->getProfiler()', '$client->enableProfiler() + $client->getProfile()', '$this->profiler', 'Debug::enable()'], 'correct_answer' => 1, 'explanation' => 'Сначала enableProfiler(), потом getProfile().', 'xp' => 15],
                    ['question' => 'Для чего нужны tags сервисов?', 'type' => 'single', 'options' => ['Для безопасности', 'Для маркировки и авто-обнаружения', 'Для кэширования', 'Для логирования'], 'correct_answer' => 1, 'explanation' => 'Tags маркируют сервисы, чтобы они находились по интерфейсу.', 'xp' => 15],
                    ['question' => 'Какой приоритет у обработчиков событий по умолчанию?', 'type' => 'single', 'options' => ['0', '10', '-10', '100'], 'correct_answer' => 0, 'explanation' => 'Приоритет по умолчанию = 0. Выше приоритет = раньше выполнение.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 3: DOCTRINE ORM (7 lessons + quiz) =====================
        [
            'title' => '3.1 Установка Doctrine и конфигурация БД',
            'slug' => 'symfony-3-1-doctrine-setup',
            'type' => 'text',
            'sort_order' => 13,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Установка Doctrine и конфигурация БД

### Установка

```bash
composer require doctrine/orm
composer require doctrine/doctrine-bundle
composer require doctrine/doctrine-migrations-bundle

# Для работы с миграциями
php bin/console doctrine:migrations:diff
php bin/console doctrine:migrations:migrate
```

### Конфигурация .env

```env
# MySQL
DATABASE_URL="mysql://app:password@127.0.0.1:3306/symfony_app?serverVersion=8.0.32&charset=utf8mb4"

# PostgreSQL
DATABASE_URL="postgresql://app:password@127.0.0.1:5432/symfony_app?serverVersion=15&charset=utf8"

# SQLite (для тестов)
DATABASE_URL="sqlite:///%kernel.project_dir%/var/data/test.db"

# Дополнительные опции
###< doctrine/doctrine-bundle ###
```

### Создание БД

```bash
# Создать БД
php bin/console doctrine:database:create

# Удалить БД
php bin/console doctrine:database:drop --force

# Проверить подключение
php bin/console doctrine:ensure-production-settings

# Создать сущность
php bin/console make:entity Product
```

### Ключевые выводы
- Doctrine ORM — стандартный ORM Symfony
- `DATABASE_URL` в .env для конфигурации
- `make:entity` для создания сущностей
- `doctrine:database:create` для создания БД
- Поддерживает MySQL, PostgreSQL, SQLite
SYMFONY_DATA,
        ],
        [
            'title' => '3.2 Entities и Mapping (атрибуты PHP 8)',
            'slug' => 'symfony-3-2-entities',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Entities и Mapping (атрибуты PHP 8)

### Создание Entity

```php
// src/Entity/Product.php
namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
#[ORM\Table(name: 'products')]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(type: Types::STRING, length: 255, unique: true)]
    private string $sku;

    #[ORM\Column(type: Types::STRING, length: 255)]
    private string $name;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private string $price;

    #[ORM\Column(name: 'is_active', type: Types::BOOLEAN, options: ['default' => true])]
    private bool $isActive = true;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getSku(): string { return $this->sku; }
    public function setSku(string $sku): self { $this->sku = $sku; return $this; }
    public function getName(): string { return $this->name; }
    public function setName(string $name): self { $this->name = $name; return $this; }
    public function getPrice(): float { return (float) $this->price; }
    public function setPrice(float $price): self { $this->price = (string) $price; return $this; }
    public function isActive(): bool { return $this->isActive; }
    public function setActive(bool $active): self { $this->isActive = $active; return $this; }
}
```

### Типы колонок

```php
use Doctrine\DBAL\Types\Types;

#[ORM\Column(type: Types::INTEGER)]
#[ORM\Column(type: Types::STRING, length: 255)]
#[ORM\Column(type: Types::TEXT)]
#[ORM\Column(type: Types::BOOLEAN)]
#[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
#[ORM\Column(type: Types::FLOAT)]
#[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
#[ORM\Column(type: Types::DATE_IMMUTABLE)]
#[ORM\Column(type: Types::TIME_IMMUTABLE)]
#[ORM\Column(type: Types::JSON)]
#[ORM\Column(type: Types::SIMPLE_ARRAY)]
#[ORM\Column(type: Types::GUID)]
#[ORM\Column(type: Types::BINARY)]
#[ORM\Column(type: Types::BLOB)]
```

### Value Objects (Embeddable)

```php
#[ORM\Embeddable]
class Address
{
    #[ORM\Column(type: Types::STRING, length: 255)]
    private string $street;

    #[ORM\Column(type: Types::STRING, length: 10)]
    private string $postalCode;

    #[ORM\Column(type: Types::STRING, length: 100)]
    private string $city;

    #[ORM\Column(type: Types::STRING, length: 2)]
    private string $country;
}

#[ORM\Entity]
class User
{
    #[ORM\Embedded(class: Address::class)]
    private Address $address;
}
```

### Ключевые выводы
- Атрибуты PHP 8 — современный способ mapping
- Каждый тип колонки — `Types::*`
- `Embeddable` для Value Objects
- `nullable: true` для необязательных полей
- Всегда указывайте `repositoryClass`
SYMFONY_DATA,
        ],
        [
            'title' => '3.3 Миграции (DoctrineMigrations)',
            'slug' => 'symfony-3-3-migrations',
            'type' => 'text',
            'sort_order' => 15,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Миграции (DoctrineMigrations)

### Рабочий процесс миграций

```bash
# 1. Создать новую сущность или изменить существующую
php bin/console make:entity Product

# 2. Сгенерировать миграцию
php bin/console doctrine:migrations:diff
# Создаёт файл в migrations/Version20260705123456.php

# 3. Применить миграцию
php bin/console doctrine:migrations:migrate

# 4. Откатить последнюю
php bin/console doctrine:migrations:execute --down 'App\Migrations\Version20260705123456'

# 5. Статус
php bin/console doctrine:migrations:status

# 6. Список
php bin/console doctrine:migrations:list
```

### Пример миграции

```php
// migrations/Version20260705123456.php
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260705123456 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create products table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE products (
            id INT AUTO_INCREMENT NOT NULL,
            sku VARCHAR(255) NOT NULL UNIQUE,
            name VARCHAR(255) NOT NULL,
            description TEXT DEFAULT NULL,
            price NUMERIC(10, 2) NOT NULL,
            is_active TINYINT(1) DEFAULT 1 NOT NULL,
            created_at DATETIME NOT NULL,
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE products');
    }
}
```

### CI/CD with Migrations

```yaml
# В GitHub Actions / GitLab CI
- name: Run Database Migrations
  run: |
    php bin/console doctrine:migrations:migrate --no-interaction --env=prod
  env:
    DATABASE_URL: ${{ secrets.DATABASE_URL }}
```

### Ключевые выводы
- `doctrine:migrations:diff` — генерация
- `doctrine:migrations:migrate` — применение
- Всегда тестируйте `down()` для отката
- В CI обязательно выполнять миграции
- Храните миграции в Git
SYMFONY_DATA,
        ],
        [
            'title' => '3.4 Repository Pattern и QueryBuilder',
            'slug' => 'symfony-3-4-repository',
            'type' => 'text',
            'sort_order' => 16,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Repository Pattern и QueryBuilder

### Создание Repository

```php
use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    // Базовые методы (уже есть):
    // findAll(), find($id), findOneBy(['field' => 'value']), findBy(['field' => 'value'])

    // Кастомные методы
    public function findActive(): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.isActive = :active')
            ->setParameter('active', true)
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByPriceRange(float $min, float $max): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.price >= :min')
            ->andWhere('p.price <= :max')
            ->setParameters(compact('min', 'max'))
            ->orderBy('p.price', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function search(string $query): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.name LIKE :query OR p.description LIKE :query')
            ->setParameter('query', "%{$query}%")
            ->andWhere('p.isActive = true')
            ->setMaxResults(20)
            ->getQuery()
            ->getResult();
    }

    public function findWithCategory(int $id): ?Product
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.category', 'c')
            ->addSelect('c')
            ->where('p.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
```

### Использование в контроллере

```php
#[Route('/products')]
class ProductController extends AbstractController
{
    public function __construct(
        private ProductRepository $productRepo,
        private CategoryRepository $categoryRepo,
    ) {}

    #[Route('', name: 'product_index')]
    public function index(Request $request): Response
    {
        $products = $this->productRepo->findByPriceRange(
            min: $request->query->get('min', 0),
            max: $request->query->get('max', 999999),
        );

        return $this->render('product/index.html.twig', [
            'products' => $products,
        ]);
    }
}
```

### Native Queries

```php
class ProductRepository extends ServiceEntityRepository
{
    public function getStats(): array
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = '
            SELECT 
                COUNT(*) as total,
                AVG(price) as avg_price,
                MIN(price) as min_price,
                MAX(price) as max_price
            FROM products
            WHERE is_active = :active
        ';

        return $conn->executeQuery($sql, ['active' => true])->fetchAssociative();
    }
}
```

### Ключевые выводы
- Repository инкапсулирует запросы к БД
- QueryBuilder — безопасный способ (SQL-инъекции невозможны)
- `setParameter()` — передача параметров
- `leftJoin()` + `addSelect()` для eager loading
- `getOneOrNullResult()` — 1 результат или null
- Для сложных отчётов — native SQL
SYMFONY_DATA,
        ],
        [
            'title' => '3.5 DQL и Native SQL',
            'slug' => 'symfony-3-5-dql',
            'type' => 'text',
            'sort_order' => 17,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## DQL и Native SQL

### DQL (Doctrine Query Language)

DQL — объектно-ориентированный язык запросов. Работает с сущностями, не с таблицами.

```php
class ProductRepository extends ServiceEntityRepository
{
    // DQL — простой запрос
    public function findTopRated(int $limit = 10): array
    {
        $dql = '
            SELECT p, AVG(r.rating) as avgRating
            FROM App\Entity\Product p
            LEFT JOIN p.reviews r
            WHERE p.isActive = :active
            GROUP BY p.id
            HAVING avgRating >= 4
            ORDER BY avgRating DESC
        ';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('active', true)
            ->setMaxResults($limit)
            ->getResult();
    }

    // DQL с JOIN и подзапросами
    public function findWithDiscounts(): array
    {
        $dql = '
            SELECT p, d, c
            FROM App\Entity\Product p
            LEFT JOIN p.discount d
            LEFT JOIN p.category c
            WHERE d IS NULL OR d.validUntil > :now
            ORDER BY p.createdAt DESC
        ';

        return $this->getEntityManager()
            ->createQuery($dql)
            ->setParameter('now', new \DateTimeImmutable())
            ->getResult();
    }
}
```

### Native SQL

```php
// Для сложных отчётов, где DQL неэффективен
class OrderRepository extends ServiceEntityRepository
{
    public function getMonthlyReport(\DateTimeImmutable $date): array
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = '
            SELECT 
                DATE_FORMAT(o.created_at, \'%Y-%m\') as month,
                COUNT(DISTINCT o.id) as total_orders,
                SUM(oi.quantity * oi.unit_price) as revenue,
                AVG(oi.quantity * oi.unit_price) as avg_order_value,
                COUNT(DISTINCT o.user_id) as unique_customers
            FROM orders o
            JOIN order_items oi ON oi.order_id = o.id
            WHERE o.created_at >= :start
              AND o.created_at < :end
              AND o.status != \'cancelled\'
            GROUP BY month
            ORDER BY month DESC
        ';

        $stmt = $conn->prepare($sql);
        $stmt->bindValue('start', $date->format('Y-m-01'));
        $stmt->bindValue('end', $date->modify('+1 month')->format('Y-m-01'));

        return $stmt->executeQuery()->fetchAllAssociative();
    }
}
```

### Ключевые выводы
- DQL — запросы к сущностям (объектный подход)
- Native SQL — для сложных отчётов
- Всегда используйте параметры (`:param`) для безопасности
- `getArrayResult()` для легковесных запросов
- DQL поддерживает JOIN, HAVING, GROUP BY, подзапросы
SYMFONY_DATA,
        ],
        [
            'title' => '3.6 Отношения: OneToOne, OneToMany, ManyToMany',
            'slug' => 'symfony-3-6-relations',
            'type' => 'text',
            'sort_order' => 18,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Отношения: OneToOne, OneToMany, ManyToMany

### OneToMany / ManyToOne (Заказ → Позиции)

```php
// src/Entity/Order.php
#[ORM\Entity(repositoryClass: OrderRepository::class)]
#[ORM\Table(name: '`orders`')]
class Order
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToMany(targetEntity: OrderItem::class, mappedBy: 'order', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $items;

    public function __construct()
    {
        $this->items = new ArrayCollection();
    }

    public function addItem(OrderItem $item): self
    {
        if (!$this->items->contains($item)) {
            $this->items->add($item);
            $item->setOrder($this);
        }
        return $this;
    }

    public function removeItem(OrderItem $item): self
    {
        if ($this->items->removeElement($item)) {
            if ($item->getOrder() === $this) {
                $item->setOrder(null);
            }
        }
        return $this;
    }
}

// src/Entity/OrderItem.php
#[ORM\Entity]
class OrderItem
{
    #[ORM\ManyToOne(targetEntity: Order::class, inversedBy: 'items')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Order $order = null;
}
```

### ManyToMany (Товар → Категории)

```php
// src/Entity/Product.php
#[ORM\Entity]
class Product
{
    #[ORM\ManyToMany(targetEntity: Category::class, inversedBy: 'products')]
    #[ORM\JoinTable(name: 'product_categories')]
    private Collection $categories;

    public function __construct()
    {
        $this->categories = new ArrayCollection();
    }

    public function addCategory(Category $category): self
    {
        if (!$this->categories->contains($category)) {
            $this->categories->add($category);
        }
        return $this;
    }

    public function removeCategory(Category $category): self
    {
        $this->categories->removeElement($category);
        return $this;
    }
}

// src/Entity/Category.php
#[ORM\Entity]
class Category
{
    #[ORM\ManyToMany(targetEntity: Product::class, mappedBy: 'categories')]
    private Collection $products;
}
```

### OneToOne (Пользователь → Профиль)

```php
// src/Entity/User.php
#[ORM\Entity]
class User
{
    #[ORM\OneToOne(targetEntity: UserProfile::class, mappedBy: 'user', cascade: ['persist', 'remove'])]
    private ?UserProfile $profile = null;
}

// src/Entity/UserProfile.php
#[ORM\Entity]
class UserProfile
{
    #[ORM\OneToOne(targetEntity: User::class, inversedBy: 'profile')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private User $user;
}
```

### Self-referencing (Категория с parent)

```php
#[ORM\Entity]
class Category
{
    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'children')]
    private ?self $parent = null;

    #[ORM\OneToMany(targetEntity: self::class, mappedBy: 'parent')]
    private Collection $children;
}
```

### Ключевые выводы
- `OneToMany` — наиболее частый тип связи
- `ManyToMany` — через `JoinTable`
- `OneToOne` — редко, для расширения сущности
- `cascade: ['persist']` — авт coxранение связанных
- `orphanRemoval: true` — удаление сирот
- Always initialize Collection in constructor
SYMFONY_DATA,
        ],
        [
            'title' => '3.7 Lifecycle Callbacks и Doctrine Events',
            'slug' => 'symfony-3-7-lifecycle',
            'type' => 'text',
            'sort_order' => 19,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Lifecycle Callbacks и Doctrine Events

### Lifecycle Callbacks

```php
#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class Product
{
    #[ORM\PrePersist]
    public function onPrePersist(): void
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    #[ORM\PreUpdate]
    public function onPreUpdate(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    #[ORM\PreRemove]
    public function onPreRemove(): void
    {
        // Логирование удаления
    }

    #[ORM\PostPersist]
    public function onPostPersist(): void
    {
        // После сохранения (ID уже известен)
    }

    #[ORM\PostLoad]
    public function onPostLoad(): void
    {
        // После загрузки из БД
        $this->priceInCents = (int) ($this->price * 100);
    }
}
```

### Doctrine Event Listener

```php
// src/EventListener/ProductChangedNotifier.php
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\PostPersistEventArgs;
use Doctrine\ORM\Events;

#[AsDoctrineListener(event: Events::postPersist)]
#[AsDoctrineListener(event: Events::postUpdate)]
class ProductChangedNotifier
{
    public function __construct(private LoggerInterface $logger) {}

    public function postPersist(PostPersistEventArgs $args): void
    {
        $entity = $args->getObject();

        if ($entity instanceof Product) {
            $this->logger->info('Product created', ['id' => $entity->getId()]);
        }
    }

    public function postUpdate(PostUpdateEventArgs $args): void
    {
        $entity = $args->getObject();

        if ($entity instanceof Product) {
            $changes = $args->getObjectManager()->getUnitOfWork()->getEntityChangeSet($entity);
            $this->logger->info('Product updated', [
                'id' => $entity->getId(),
                'changes' => array_keys($changes),
            ]);
        }
    }
}
```

### Ключевые выводы
- `#[HasLifecycleCallbacks]` для callbacks
- `PrePersist` — перед сохранением (для createdAt)
- `PreUpdate` — перед обновлением (для updatedAt)
- `PostLoad` — после загрузки (для вычислений)
- `#[AsDoctrineListener]` — глобальные слушатели
- `getEntityChangeSet()` — какие поля изменились
SYMFONY_DATA,
        ],

        // MODULE 3 QUIZ
        [
            'title' => '📝 Тест: Doctrine ORM',
            'slug' => 'quiz-symfony-3-doctrine',
            'type' => 'quiz',
            'sort_order' => 20,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Doctrine ORM',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой тег используется для атрибутов Doctrine?', 'type' => 'single', 'options' => ['@ORM', '#[ORM]', '#[Doctrine]', '/* ORM */'], 'correct_answer' => 1, 'explanation' => 'В PHP 8 используются атрибуты #[ORM\*].', 'xp' => 5],
                    ['question' => 'Как создать миграцию?', 'type' => 'single', 'options' => ['make:migration', 'doctrine:migrations:diff', 'migrate:create', 'generate:migration'], 'correct_answer' => 1, 'explanation' => 'doctrine:migrations:diff генерирует миграцию по changeset.', 'xp' => 10],
                    ['question' => 'Какой тип связи подходит для товара и его категорий?', 'type' => 'single', 'options' => ['OneToOne', 'OneToMany', 'ManyToMany', 'ManyToOne'], 'correct_answer' => 2, 'explanation' => 'У товара много категорий, у категории много товаров — ManyToMany.', 'xp' => 10],
                    ['question' => 'Что делает PrePersist callback?', 'type' => 'single', 'options' => ['После загрузки', 'Перед сохранением', 'После удаления', 'При обновлении'], 'correct_answer' => 1, 'explanation' => 'PrePersist — перед вставкой в БД.', 'xp' => 10],
                    ['question' => 'Как избежать N+1 в Doctrine?', 'type' => 'single', 'options' => ['JOIN в DQL', 'fetch: EAGER', 'leftJoin + addSelect', 'Все варианты'], 'correct_answer' => 3, 'explanation' => 'JOIN, EAGER loading, или addSelect для связей.', 'xp' => 15],
                    ['question' => 'Какой тип колонки для JSON?', 'type' => 'single', 'options' => ['Types::JSON', 'Types::TEXT', 'Types::SIMPLE_ARRAY', 'Types::OBJECT'], 'correct_answer' => 0, 'explanation' => 'Types::JSON автоматически сериализует/десериализует.', 'xp' => 10],
                    ['question' => 'Что такое Embeddable?', 'type' => 'single', 'options' => ['Трейт', 'Value Object в сущности', 'Миграция', 'Связь'], 'correct_answer' => 1, 'explanation' => 'Embeddable — встраиваемый объект (value object).', 'xp' => 15],
                    ['question' => 'Как получить сырые данные без гидрации?', 'type' => 'single', 'options' => ['getResult()', 'getArrayResult()', 'getScalarResult()', 'executeQuery()'], 'correct_answer' => 1, 'explanation' => 'getArrayResult() возвращает массивы вместо объектов.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 4: ФОРМЫ И ВАЛИДАЦИЯ (5 lessons + quiz) =====================
        [
            'title' => '4.1 Form Component — создание форм',
            'slug' => 'symfony-4-1-forms',
            'type' => 'text',
            'sort_order' => 21,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Form Component — создание форм

### Создание формы

```bash
php bin/console make:form ProductFormType
```

```php
// src/Form/ProductFormType.php
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProductFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Название товара',
                'attr' => [
                    'placeholder' => 'Введите название',
                    'class' => 'form-control-lg',
                    'maxlength' => 255,
                ],
                'help' => 'Максимум 255 символов',
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Описание',
                'required' => false,
                'attr' => ['rows' => 5],
            ])
            ->add('price', MoneyType::class, [
                'label' => 'Цена',
                'currency' => 'USD',
                'html5' => true,
            ])
            ->add('category', ChoiceType::class, [
                'label' => 'Категория',
                'choices' => $options['categories'],
                'placeholder' => 'Выберите категорию',
            ])
            ->add('isActive', CheckboxType::class, [
                'label' => 'Активен',
                'required' => false,
            ])
            ->add('publishedAt', DateType::class, [
                'label' => 'Дата публикации',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->add('image', FileType::class, [
                'label' => 'Изображение',
                'mapped' => false,
                'required' => false,
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Сохранить',
                'attr' => ['class' => 'btn btn-primary'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Product::class,
            'categories' => [],
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'product_form',
        ]);
    }
}
```

### Использование в контроллере

```php
#[Route('/products/new', name: 'product_new')]
public function new(Request $request, EntityManagerInterface $em): Response
{
    $product = new Product();
    $categories = $this->categoryRepo->findAllGrouped();

    $form = $this->createForm(ProductFormType::class, $product, [
        'categories' => $categories,
    ]);

    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $em->persist($product);
        $em->flush();

        // Загрузка файла
        $image = $form->get('image')->getData();
        if ($image) {
            $newFilename = bin2hex(random_bytes(16)) . '.' . $image->guessExtension();
            $image->move($this->getParameter('uploads_dir'), $newFilename);
            $product->setImage($newFilename);
            $em->flush();
        }

        $this->addFlash('success', 'Товар создан!');
        return $this->redirectToRoute('product_index');
    }

    return $this->render('product/new.html.twig', [
        'form' => $form,
        'product' => $product,
    ]);
}
```

### Ключевые выводы
- `make:form` создаёт класс формы
- `handleRequest()` связывает форму с запросом
- `isSubmitted() && isValid()` для обработки
- `mapped: false` для полей не из сущности
- Параметры через `OptionsResolver`
SYMFONY_DATA,
        ],
        [
            'title' => '4.2 Типы полей и опции форм',
            'slug' => 'symfony-4-2-field-types',
            'type' => 'text',
            'sort_order' => 22,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Типы полей и опции форм

### Все типы полей

```php
use Symfony\Component\Form\Extension\Core\Type\*;

$builder
    // Текст
    ->add('name', TextType::class)
    ->add('email', EmailType::class)
    ->add('url', UrlType::class)
    ->add('password', PasswordType::class, ['always_empty' => true])
    ->add('search', SearchType::class)
    ->add('phone', TelType::class)
    ->add('color', ColorType::class)

    // Многострочный
    ->add('bio', TextareaType::class, ['attr' => ['rows' => 5]])

    // Числа
    ->add('age', IntegerType::class)
    ->add('price', NumberType::class, ['scale' => 2])
    ->add('amount', MoneyType::class, ['currency' => 'EUR'])
    ->add('progress', RangeType::class, ['attr' => ['min' => 0, 'max' => 100]])

    // Выбор
    ->add('gender', ChoiceType::class, [
        'choices' => [
            'Мужской' => 'male',
            'Женский' => 'female',
            'Другой' => 'other',
        ],
        'expanded' => true,   // radio
        'multiple' => false,
    ])
    ->add('roles', ChoiceType::class, [
        'choices' => [
            'Админ' => 'ROLE_ADMIN',
            'Пользователь' => 'ROLE_USER',
        ],
        'multiple' => true,    // checkbox
        'expanded' => true,
    ])
    ->add('country', CountryType::class)  // Список стран
    ->add('language', LanguageType::class) // Список языков
    ->add('timezone',TimezoneType::class) // Часовые пояса
    ->add('currency', CurrencyType::class) // Валюты

    // Дата/время
    ->add('birthday', BirthdayType::class)
    ->add('startDate', DateType::class, ['widget' => 'single_text'])
    ->add('startTime', TimeType::class)
    ->add('start', DateTimeType::class)

    // Файлы
    ->add('avatar', FileType::class, ['mapped' => false])
    ->add('documents', CollectionType::class, [
        'entry_type' => FileType::class,
        'allow_add' => true,
        'allow_delete' => true,
    ])

    // Специальные
    ->add('agree', CheckboxType::class, ['required' => true])
    ->add('hiddenField', HiddenType::class)
    ->add('token', HiddenType::class)
    ->add('color', ColorType::class)
    ->add('rating', IntegerType::class, [
        'attr' => ['min' => 1, 'max' => 5],
    ])
;
```

### Кастомизация через attr

```php
->add('name', TextType::class, [
    'attr' => [
        'class' => 'form-control custom-class',
        'placeholder' => 'Введите имя',
        'data-toggle' => 'tooltip',
        'autocomplete' => 'given-name',
    ],
    'label_attr' => ['class' => 'form-label'],
    'help' => 'Ваше полное имя',
    'help_attr' => ['class' => 'form-text text-muted'],
    'row_attr' => ['class' => 'mb-3'],
])
```

### Ключевые выводы
- 30+ типов полей: TextType, ChoiceType, DateType и т.д.
- `expanded` + `multiple` для radio/checkbox
- `mapped: false` для виртуальных полей
- `attr` для HTML-атрибутов
- `help` для подсказки под полем
- CountryType, LanguageType — встроенные списки
SYMFONY_DATA,
        ],
        [
            'title' => '4.3 Валидация через Symfony Validator',
            'slug' => 'symfony-4-3-validation',
            'type' => 'text',
            'sort_order' => 23,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Валидация через Symfony Validator

### Атрибуты валидации

```php
use Symfony\Component\Validator\Constraints as Assert;

class Product
{
    #[Assert\NotBlank(message: 'Название обязательно')]
    #[Assert\Length(min: 3, max: 255, minMessage: 'Минимум 3 символа')]
    private string $name;

    #[Assert\NotBlank]
    #[Assert\Email(message: 'Невалидный email')]
    private string $email;

    #[Assert\Positive(message: 'Цена должна быть положительной')]
    #[Assert\LessThan(1000000, message: 'Максимум 1,000,000')]
    private float $price;

    #[Assert\Type(type: 'numeric')]
    #[Assert\Range(
        notInRangeMessage: 'Возраст от {{ min }} до {{ max }}',
        min: 18,
        max: 100,
    )]
    private int $age;

    #[Assert\Url(message: 'Невалидный URL')]
    private ?string $website = null;

    #[Assert\Regex(
        pattern: '/^\+7\s\(\d{3}\)\s\d{3}-\d{2}-\d{2}$/',
        message: 'Формат: +7 (999) 123-45-67',
    )]
    private string $phone;

    #[Assert\Date]
    private ?string $startDate = null;

    #[Assert\Choice(
        choices: ['new', 'active', 'archived'],
        message: 'Выберите статус из списка',
    )]
    private string $status = 'new';
}
```

### Validation Groups

```php
#[Assert\NotBlank(groups: ['creation'])]
#[Assert\Email(groups: ['creation', 'update'])]
private string $email;

// В контроллере
$form = $this->createForm(ProductFormType::class, $product, [
    'validation_groups' => ['creation', 'Default'],
]);

// Внутри формы
public function configureOptions(OptionsResolver $resolver): void
{
    $resolver->setDefaults([
        'validation_groups' => ['Default', 'custom'],
    ]);
}
```

### Кастомный валидатор

```bash
php bin/console make:validator ContainsAlphanumeric
```

```php
// src/Validator/ContainsAlphanumeric.php
#[Attribute]
class ContainsAlphanumeric extends Constraint
{
    public string $message = 'Строка "{{ value }}" должна содержать буквы и цифры.';
}

// src/Validator/ContainsAlphanumericValidator.php
class ContainsAlphanumericValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ContainsAlphanumeric) {
            throw new UnexpectedTypeException($constraint, ContainsAlphanumeric::class);
        }

        if (null === $value || '' === $value) {
            return;
        }

        if (!preg_match('/[a-zA-Z]/', $value) || !preg_match('/[0-9]/', $value)) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ value }}', $value)
                ->addViolation();
        }
    }
}

// Использование
#[Assert\ContainsAlphanumeric]
private string $username;
```

### Ключевые выводы
- `Assert\*` — встроенные валидаторы
- Groups для разных сценариев (creation/update)
- Кастомные валидаторы через `make:validator`
- `buildViolation()` для ошибок
- Валидация работает в форме и напрямую через ValidatorInterface
SYMFONY_DATA,
        ],
        [
            'title' => '4.4 Кастомные валидаторы и группы',
            'slug' => 'symfony-4-4-custom-validators',
            'type' => 'text',
            'sort_order' => 24,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Кастомные валидаторы и группы

### Валидация на уровне класса

```php
// src/Validator/Constraints/ValidOrder.php
#[Attribute]
class ValidOrder extends Constraint
{
    public string $message = 'Дата окончания должна быть позже даты начала.';

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}

// src/Validator/Constraints/ValidOrderValidator.php
class ValidOrderValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$value instanceof Order) {
            return;
        }

        if ($value->getEndDate() <= $value->getStartDate()) {
            $this->context->buildViolation($constraint->message)
                ->atPath('endDate')
                ->addViolation();
        }
    }
}

// Использование на классе
#[Assert\ValidOrder]
class Order { ... }
```

### Callback валидатор

```php
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

class User
{
    #[Assert\Callback]
    public function validatePasswordStrength(ExecutionContextInterface $context): void
    {
        $password = $this->getPassword();

        if (strlen($password) < 8) {
            $context->buildViolation('Пароль должен быть минимум 8 символов')
                ->atPath('password')
                ->addViolation();
        }

        if (!preg_match('/[A-Z]/', $password)) {
            $context->buildViolation('Пароль должен содержать заглавную букву')
                ->atPath('password')
                ->addViolation();
        }
    }
}
```

### Ключевые выводы
- `CLASS_CONSTRAINT` — для валидации всей сущности
- `Callback` — встроенный метод валидации
- `atPath()` — указывает поле для ошибки
- Groups для разных сценариев
- Валидция запускается автоматически в форме
SYMFONY_DATA,
        ],
        [
            'title' => '4.5 CSRF-защита и обработка форм',
            'slug' => 'symfony-4-5-csrf',
            'type' => 'text',
            'sort_order' => 25,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## CSRF-защита и обработка форм

### CSRF в Symfony (включена по умолчанию)

```php
// Включение CSRF (уже активно по умолчанию)
public function configureOptions(OptionsResolver $resolver): void
{
    $resolver->setDefaults([
        'csrf_protection' => true,
        'csrf_field_name' => '_token',
        'csrf_token_id' => 'product_item',
    ]);
}
```

```twig
{# В Twig форма автоматически содержит CSRF-токен #}
{{ form_start(form) }}
    {# Скрытое поле _token уже здесь #}
    {{ form_row(form.name) }}
    {{ form_row(form.price) }}
    <button type="submit" class="btn btn-primary">Сохранить</button>
{{ form_end(form) }}
```

### Рендеринг формы в Twig

```twig
{# Полная автоматическая отрисовка #}
{{ form_start(form, {'attr': {'novalidate': 'novalidate'}}) }}
    {{ form_errors(form) }}

    {{ form_row(form.name, {
        label: 'Название',
        attr: {'class': 'custom-class'},
        label_attr: {'class': 'fw-bold'}
    }) }}

    {{ form_row(form.description) }}
    {{ form_row(form.price) }}

    {# Ручной рендеринг для гибкости #}
    <div class="mb-3">
        {{ form_label(form.category, 'Категория') }}
        {{ form_widget(form.category, {'attr': {'class': 'form-select'}}) }}
        {{ form_help(form.category) }}
        {{ form_errors(form.category) }}
    </div>

    <button type="submit" class="btn btn-primary">Сохранить</button>
{{ form_end(form) }}
```

### Обработка AJAX-форм

```php
#[Route('/api/products', name: 'api_product_create', methods: ['POST'])]
public function apiCreate(Request $request, EntityManagerInterface $em): JsonResponse
{
    $data = json_decode($request->getContent(), true);
    $product = new Product();

    $form = $this->createForm(ProductFormType::class, $product);
    $form->submit($data);  // Без handleRequest!

    if ($form->isValid()) {
        $em->persist($product);
        $em->flush();

        return $this->json($product, 201, [], [
            'groups' => ['product:read'],
        ]);
    }

    $errors = [];
    foreach ($form->getErrors(true) as $error) {
        $errors[$error->getOrigin()->getName()][] = $error->getMessage();
    }

    return $this->json(['errors' => $errors], 422);
}
```

### Ключевые выводы
- CSRF включён по умолчанию в Symfony
- `form_row()`, `form_label()`, `form_widget()` для рендеринга
- `form.submit($data)` для AJAX-форм
- `getErrors(true)` для всех ошибок
- `form_start` / `form_end` для открытия/закрытия
SYMFONY_DATA,
        ],

        // MODULE 4 QUIZ
        [
            'title' => '📝 Тест: Формы и валидация',
            'slug' => 'quiz-symfony-4-forms',
            'type' => 'quiz',
            'sort_order' => 26,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Формы и валидация',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какая команда создаёт форму?', 'type' => 'single', 'options' => ['make:form', 'generate:form', 'create:form', 'make:entity'], 'correct_answer' => 0, 'explanation' => 'php bin/console make:form ProductFormType', 'xp' => 5],
                    ['question' => 'Какой метод связывает форму с запросом?', 'type' => 'single', 'options' => ['bindRequest()', 'handleRequest()', 'processRequest()', 'submitRequest()'], 'correct_answer' => 1, 'explanation' => 'handleRequest($request) связывает форму с запросом.', 'xp' => 10],
                    ['question' => 'Как сделать поле не привязанным к сущности?', 'type' => 'single', 'options' => ['entity: false', 'mapped: false', 'virtual: true', 'no_persist: true'], 'correct_answer' => 1, 'explanation' => 'mapped: false — поле не связано с сущностью.', 'xp' => 10],
                    ['question' => 'Как добавить кастомную ошибку валидации?', 'type' => 'single', 'options' => ['throw new Exception', '$context->buildViolation()', '$form->addError()', '$validator->fail()'], 'correct_answer' => 1, 'explanation' => 'buildViolation() добавляет ошибку в контекст валидации.', 'xp' => 15],
                    ['question' => 'Для чего validation_groups?', 'type' => 'single', 'options' => ['Для разных типов', 'Для разных сценариев', 'Для разных ролей', 'Для разных БД'], 'correct_answer' => 1, 'explanation' => 'Groups для разных сценариев: creation, update, registration.', 'xp' => 15],
                    ['question' => 'Как отправить AJAX-форму?', 'type' => 'single', 'options' => ['$form->handleRequest()', '$form->submit()', '$form->send()', '$form->ajax()'], 'correct_answer' => 1, 'explanation' => 'submit($data) для AJAX без Request объекта.', 'xp' => 10],
                    ['question' => 'Какая функция для рендеринга поля в Twig?', 'type' => 'single', 'options' => ['form_field()', 'form_row()', 'form_input()', 'form_control()'], 'correct_answer' => 1, 'explanation' => 'form_row() рендерит всё: label, widget, errors, help.', 'xp' => 10],
                    ['question' => 'Что делает CSRF-токен?', 'type' => 'single', 'options' => ['Шифрует данные', 'Защищает от межсайтовой подделки', 'Авторизует запрос', 'Валидирует email'], 'correct_answer' => 1, 'explanation' => 'CSRF защищает от Cross-Site Request Forgery.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 5: БЕЗОПАСНОСТЬ (6 lessons + quiz) =====================
        [
            'title' => '5.1 Аутентификация: Login Form, HTTP Basic',
            'slug' => 'symfony-5-1-authentication',
            'type' => 'text',
            'sort_order' => 27,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Аутентификация: Login Form, HTTP Basic

### Установка Security Bundle

```bash
composer require symfony/security-bundle
composer require symfony/maker-bundle --dev

# Создание аутентификации
php bin/console make:auth
# Выберите: 1. Login form authenticator
# App\Entity\User
# security.yaml будет настроен автоматически
```

### Security Configuration

```yaml
# config/packages/security.yaml
security:
    # Password hashing
    password_hashers:
        App\Entity\User: 'auto'

    # User providers
    providers:
        app_user_provider:
            entity:
                class: App\Entity\User
                property: email

    # Firewalls
    firewalls:
        dev:
            pattern: ^/(_(profiler|wdt)|css|images|js)/
            security: false

        main:
            lazy: true
            provider: app_user_provider
            custom_authenticators:
                - App\Security\LoginFormAuthenticator
            logout:
                path: app_logout
                target: app_login
            remember_me:
                secret: '%kernel.secret%'
                lifetime: 604800  # 7 дней
                path: /
                always_remember_me: true

    # Access control
    access_control:
        - { path: ^/admin, roles: ROLE_ADMIN }
        - { path: ^/profile, roles: ROLE_USER }
        - { path: ^/login, roles: PUBLIC_ACCESS }
        - { path: ^/register, roles: PUBLIC_ACCESS }
        - { path: ^/, roles: PUBLIC_ACCESS }
```

### User Entity

```php
// src/Entity/User.php
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    private string $email;

    #[ORM\Column]
    private string $password;

    #[ORM\Column(type: Types::JSON)]
    private array $roles = [];

    public function getId(): ?int { return $this->id; }
    public function getEmail(): string { return $this->email; }
    public function setEmail(string $email): self { $this->email = $email; return $this; }

    public function getUserIdentifier(): string { return $this->email; }

    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';
        return array_unique($roles);
    }

    public function setRoles(array $roles): self { $this->roles = $roles; return $this; }
    public function getPassword(): string { return $this->password; }
    public function setPassword(string $password): self { $this->password = $password; return $this; }
    public function eraseCredentials(): void {}
}
```

### Login Form Authenticator

```php
// src/Security/LoginFormAuthenticator.php
use Symfony\Component\Security\Http\Authenticator\AbstractLoginFormAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\CsrfTokenBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\RememberMeBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\PasswordCredentials;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Util\TargetPathTrait;

class LoginFormAuthenticator extends AbstractLoginFormAuthenticator
{
    use TargetPathTrait;

    public const LOGIN_ROUTE = 'app_login';

    public function __construct(private RouterInterface $router) {}

    public function authenticate(Request $request): Passport
    {
        $email = $request->request->get('email', '');

        $request->getSession()->set(Security::LAST_USERNAME, $email);

        return new Passport(
            new UserBadge($email),
            new PasswordCredentials($request->request->get('password', '')),
            [
                new CsrfTokenBadge('authenticate', $request->request->get('_csrf_token')),
                new RememberMeBadge(),
            ]
        );
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        if ($targetPath = $this->getTargetPath($request->getSession(), $firewallName)) {
            return new RedirectResponse($targetPath);
        }

        return new RedirectResponse($this->router->generate('dashboard'));
    }

    protected function getLoginUrl(Request $request): string
    {
        return $this->router->generate(self::LOGIN_ROUTE);
    }
}
```

### Ключевые выводы
- `make:auth` создаёт аутентификацию за 1 команду
- User implements UserInterface + PasswordAuthenticatedUserInterface
- Firewall защищает маршруты
- `access_control` — точная настройка доступа
- Remember Me — через `always_remember_me: true`
SYMFONY_DATA,
        ],
        [
            'title' => '5.2 Роли (Roles) и Voters',
            'slug' => 'symfony-5-2-roles-voters',
            'type' => 'text',
            'sort_order' => 28,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Роли (Roles) и Voters

### Роли в Symfony

```php
// Иерархия ролей
// config/packages/security.yaml
security:
    role_hierarchy:
        ROLE_ADMIN:       [ROLE_MODERATOR, ROLE_USER]
        ROLE_MODERATOR:   [ROLE_USER]
        ROLE_SUPER_ADMIN: [ROLE_ADMIN, ROLE_ALLOWED_TO_SWITCH]
```

### Проверка ролей

```php
// В контроллере
public function dashboard(): Response
{
    // Проверка одной роли
    $this->denyAccessUnlessGranted('ROLE_ADMIN');

    // С кастомным ответом
    if (!$this->isGranted('ROLE_MODERATOR')) {
        throw $this->createAccessDeniedException('Доступ запрещён');
    }

    // В Twig
    // {% if is_granted('ROLE_ADMIN') %}
    //     <a href="/admin">Админка</a>
    // {% endif %}
}
```

### Voters — кастомная авторизация

```php
// src/Security/ProductVoter.php
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class ProductVoter extends Voter
{
    public const VIEW = 'view';
    public const EDIT = 'edit';
    public const DELETE = 'delete';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::VIEW, self::EDIT, self::DELETE])
            && $subject instanceof Product;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (!$user instanceof User) {
            return false;
        }

        // Админ может всё
        if (in_array('ROLE_ADMIN', $user->getRoles())) {
            return true;
        }

        /** @var Product $product */
        $product = $subject;

        return match ($attribute) {
            self::VIEW => true,
            self::EDIT => $user === $product->getOwner(),
            self::DELETE => $user === $product->getOwner() && $product->getStatus() === 'draft',
            default => false,
        };
    }
}

// Использование
public function edit(Product $product): Response
{
    $this->denyAccessUnlessGranted(ProductVoter::EDIT, $product);
    // ... редактирование
}
```

### Ключевые выводы
- `role_hierarchy` — иерархия ролей
- `denyAccessUnlessGranted()` — быстрая проверка
- `isGranted()` — проверка в Twig/PHP
- Voters — гибкая авторизация для любых объектов
- `supports()` + `voteOnAttribute()` — два метода Voter
SYMFONY_DATA,
        ],
        [
            'title' => '5.3 Firewall и доступ к маршрутам',
            'slug' => 'symfony-5-3-firewall',
            'type' => 'text',
            'sort_order' => 29,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Firewall и доступ к маршрутам

### Настройка доступа

```yaml
# config/packages/security.yaml
security:
    access_control:
        # Порядок важен — первое совпадение используется
        - { path: ^/admin, roles: ROLE_ADMIN }
        - { path: ^/api/admin, roles: ROLE_ADMIN, methods: [POST, PUT, DELETE] }
        - { path: ^/api/orders, roles: ROLE_USER }
        - { path: ^/api/public, roles: PUBLIC_ACCESS }
        - { path: ^/login, roles: PUBLIC_ACCESS }
        - { path: ^/register, roles: PUBLIC_ACCESS }
        - { path: ^/reset-password, roles: PUBLIC_ACCESS }
        - { path: ^/api, roles: IS_AUTHENTICATED_FULLY }
        - { path: ^/, roles: PUBLIC_ACCESS }
```

### Multiple Firewalls

```yaml
security:
    firewalls:
        # API firewall (stateless — JWT)
        api:
            pattern: ^/api/
            stateless: true
            provider: app_user_provider
            json_login:
                check_path: /api/login
                username_path: email
                password_path: password
            jwt: ~

        # Web firewall (stateful — session)
        main:
            pattern: ^/
            lazy: true
            provider: app_user_provider
            form_login:
                login_path: app_login
                check_path: app_login
            logout:
                path: app_logout
```

### Access Denied Handler

```php
// config/packages/security.yaml
security:
    access_denied_handler: App\Security\AccessDeniedHandler

// src/Security/AccessDeniedHandler.php
class AccessDeniedHandler implements AccessDeniedHandlerInterface
{
    public function handle(Request $request, AccessDeniedException $accessDeniedException): ?Response
    {
        if ($request->getContentTypeFormat() === 'json') {
            return new JsonResponse([
                'error' => 'Доступ запрещён',
                'code' => 403,
            ], 403);
        }

        return new RedirectResponse('/login');
    }
}
```

### Ключевые выводы
- `access_control` — порядок важен (первое совпадение)
- Multiple firewalls для API + Web
- Статистический (stateless) для API, сессионный для Web
- `AccessDeniedHandler` — кастомный ответ на 403
- `IS_AUTHENTICATED_FULLY` — только с полной аутентификацией
SYMFONY_DATA,
        ],
        [
            'title' => '5.4 Регистрация и подтверждение email',
            'slug' => 'symfony-5-4-registration',
            'type' => 'text',
            'sort_order' => 30,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Регистрация и подтверждение email

### Регистрация

```php
// src/Form/RegistrationFormType.php
class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'attr' => ['placeholder' => 'your@email.com'],
            ])
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'first_options' => ['label' => 'Пароль'],
                'second_options' => ['label' => 'Повторите пароль'],
                'invalid_message' => 'Пароли не совпадают',
            ])
            ->add('agreeTerms', CheckboxType::class, [
                'label' => 'Согласен с условиями',
                'mapped' => false,
                'constraints' => [
                    new IsTrue(message: 'Вы должны согласиться с условиями'),
                ],
            ])
        ;
    }
}
```

```php
// src/Controller/RegistrationController.php
class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(Request $request, UserPasswordHasherInterface $hasher, EntityManagerInterface $em): Response
    {
        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setPassword(
                $hasher->hashPassword($user, $form->get('plainPassword')->getData())
            );
            $user->setRoles(['ROLE_USER']);

            $em->persist($user);
            $em->flush();

            // Отправка письма подтверждения
            // ...

            $this->addFlash('success', 'Регистрация успешна!');
            return $this->redirectToRoute('app_login');
        }

        return $this->render('registration/register.html.twig', [
            'form' => $form,
        ]);
    }
}
```

### Email Confirmation

```php
// Верификация email через подписанные URL
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class EmailVerifier
{
    public function __construct(
        private MailerInterface $mailer,
        private UrlGeneratorInterface $urlGenerator,
        private EntityManagerInterface $em,
    ) {}

    public function sendEmailConfirmation(User $user): void
    {
        $signatureComponents = $this->urlGenerator->generate(
            'app_verify_email',
            ['id' => $user->getId()],
            UrlGeneratorInterface::ABSOLUTE_URL
        );

        $email = (new TemplatedEmail())
            ->from('noreply@example.com')
            ->to($user->getEmail())
            ->subject('Подтверждение email')
            ->htmlTemplate('emails/confirmation.html.twig')
            ->context([
                'verifyUrl' => $signatureComponents,
                'user' => $user,
            ]);

        $this->mailer->send($email);
    }
}
```

### Ключевые выводы
- `UserPasswordHasher` для хеширования пароля
- `RepeatedType` для подтверждения пароля
- Подтверждение email через подписанные URL
- `IsTrue` для согласия с условиями
- Флеш-сообщения после успешной регистрации
SYMFONY_DATA,
        ],
        [
            'title' => '5.5 JWT Authentication (LexikJWTAuthenticationBundle)',
            'slug' => 'symfony-5-5-jwt',
            'type' => 'text',
            'sort_order' => 31,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## JWT Authentication (LexikJWTAuthenticationBundle)

### Установка

```bash
composer require lexik/jwt-authentication-bundle

# Генерация ключей (в dev окружении)
php bin/console lexik:jwt:generate-keypair
```

### Конфигурация

```env
### lexik/jwt-authentication-bundle ###
JWT_SECRET_KEY=%kernel.project_dir%/config/jwt/private.pem
JWT_PUBLIC_KEY=%kernel.project_dir%/config/jwt/public.pem
JWT_PASSPHRASE=your-passphrase
JWT_TTL=3600  # 1 час
```

```yaml
# config/packages/lexik_jwt_authentication.yaml
lexik_jwt_authentication:
    secret_key: '%env(resolve:JWT_SECRET_KEY)%'
    public_key: '%env(resolve:JWT_PUBLIC_KEY)%'
    pass_phrase: '%env(JWT_PASSPHRASE)%'
    token_ttl: '%env(int:JWT_TTL)%'
    token_extractors:
        authorization_header:
            enabled: true
            prefix: Bearer
            name: Authorization
        cookie:
            enabled: false
```

### Login endpoint

```php
// config/routes.yaml
api_login:
    path: /api/login
    methods: POST

// Использование:
// POST /api/login
// Body: {"email": "user@example.com", "password": "secret"}
// Response: {"token": "eyJ..."}
```

### Защита API

```yaml
# config/packages/security.yaml
security:
    firewalls:
        api:
            pattern: ^/api/
            stateless: true
            jwt: ~

    access_control:
        - { path: ^/api/login, roles: PUBLIC_ACCESS }
        - { path: ^/api/register, roles: PUBLIC_ACCESS }
        - { path: ^/api, roles: IS_AUTHENTICATED_FULLY }
```

### Refresh Token (gesdinet/jwt-refresh-token-bundle)

```bash
composer require gesdinet/jwt-refresh-token-bundle
php bin/console make:migration
php bin/console doctrine:migrations:migrate
```

```yaml
gesdinet_jwt_refresh_token:
    ttl: 2592000  # 30 дней
    token_parameter_name: refresh_token
    user_identity_field: email
    single_use: true
```

```php
// Маршруты
api_refresh_token:
    path: /api/token/refresh
    methods: POST

// Запрос:
// POST /api/token/refresh
// Body: {"refresh_token": "..."}
// Response: {"token": "...", "refresh_token": "..."}
```

### Ключевые выводы
- JWT — стандарт для stateless API
- `lexik:jwt:generate-keypair` создаёт ключи
- `stateless: true` для API firewall
- Refresh token для долгосрочных сессий
- Token в Authorization: Bearer header
SYMFONY_DATA,
        ],
        [
            'title' => '5.6 Password Hashing и User Provider',
            'slug' => 'symfony-5-6-passwords',
            'type' => 'text',
            'sort_order' => 32,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Password Hashing и User Provider

### Password Hashers

```yaml
# config/packages/security.yaml
security:
    password_hashers:
        # Auto — выбор лучшего алгоритма
        App\Entity\User: 'auto'

        # Явное указание
        App\Entity\LegacyUser:
            algorithm: bcrypt
            cost: 12

        # Для миграции паролей
        App\Entity\OldUser:
            algorithm: md5
            encode_as_base64: false
            iterations: 0
```

### Миграция хешей

```php
// src/Security/LegacyPasswordHasher.php
class LegacyPasswordHasher implements PasswordHasherInterface
{
    public function hash(string $plainPassword): string
    {
        return md5($plainPassword);  // старый способ
    }

    public function verify(string $hashedPassword, string $plainPassword): bool
    {
        return hash_equals($hashedPassword, md5($plainPassword));
    }

    public function needsRehash(string $hashedPassword): bool
    {
        // Если пароль старый — он требует рехеширования
        return true;
    }
}

// В контроллере при успешном входе со старым хешем
public function onAuthenticationSuccess(Request $request, TokenInterface $token): Response
{
    $user = $token->getUser();

    if ($user->getPasswordHasher() === 'legacy') {
        // Автоматическое обновление хеша
        $user->setPassword($this->hasher->hashPassword($user, $request->get('password')));
        $this->em->flush();
    }

    return new RedirectResponse('/dashboard');
}
```

### Ключевые выводы
- `auto` выбирает лучший алгоритм (bcrypt/sodium)
- `needsRehash()` для проверки устаревших хешей
- `PasswordHasherInterface` для кастомных хешей
- Миграция паролей при логине
- Никогда не храните пароли в открытом виде
SYMFONY_DATA,
        ],

        // MODULE 5 QUIZ
        [
            'title' => '📝 Тест: Безопасность',
            'slug' => 'quiz-symfony-5-security',
            'type' => 'quiz',
            'sort_order' => 33,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Безопасность Symfony',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой интерфейс должна реализовать User entity?', 'type' => 'single', 'options' => ['UserInterface + PasswordAuthenticatedUserInterface', 'SecurityUserInterface', 'AuthUserInterface', 'LoginInterface'], 'correct_answer' => 0, 'explanation' => 'UserInterface + PasswordAuthenticatedUserInterface — обязательные интерфейсы.', 'xp' => 10],
                    ['question' => 'Что такое Voter?', 'type' => 'single', 'options' => ['Класс для голосования', 'Система кастомной авторизации', 'Тип middleware', 'Сервис логирования'], 'correct_answer' => 1, 'explanation' => 'Voter — гибкая система авторизации для объектов.', 'xp' => 10],
                    ['question' => 'Что делает stateless: true?', 'type' => 'single', 'options' => ['Сохраняет сессию', 'Не использует сессии (JWT)', 'Отключает логи', 'Включает кэш'], 'correct_answer' => 1, 'explanation' => 'stateless — без сессий, для JWT аутентификации.', 'xp' => 10],
                    ['question' => 'Какой пакет для JWT в Symfony?', 'type' => 'single', 'options' => ['symfony/jwt', 'lexik/jwt-authentication-bundle', 'jwt/auth-bundle', 'firebase/jwt'], 'correct_answer' => 1, 'explanation' => 'LexikJWTAuthenticationBundle — стандартный пакет для JWT.', 'xp' => 15],
                    ['question' => 'Как проверить роль в Twig?', 'type' => 'single', 'options' => ['@if(role)', 'is_granted()', 'has_role()', 'check_role()'], 'correct_answer' => 1, 'explanation' => 'is_granted(\'ROLE_ADMIN\') в Twig.', 'xp' => 10],
                    ['question' => 'Что такое access_control?', 'type' => 'single', 'options' => ['Контроль доступа по URL', 'Контроль по IP', 'Контроль по времени', 'Контроль по БД'], 'correct_answer' => 0, 'explanation' => 'access_control определяет доступ к URL-паттернам.', 'xp' => 10],
                    ['question' => 'Какой алгоритм хеширования по умолчанию?', 'type' => 'single', 'options' => ['MD5', 'SHA1', 'auto (bcrypt/sodium)', 'plain text'], 'correct_answer' => 2, 'explanation' => 'auto выбирает лучший алгоритм (сейчас sodium).', 'xp' => 10],
                    ['question' => 'Как создать аутентификацию за 1 команду?', 'type' => 'single', 'options' => ['make:auth', 'create:auth', 'generate:security', 'install:auth'], 'correct_answer' => 0, 'explanation' => 'php bin/console make:auth создаёт полную аутентификацию.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 6: REST API + API PLATFORM (6 lessons + quiz) =====================
        [
            'title' => '6.1 API Platform: установка и настройка',
            'slug' => 'symfony-6-1-api-platform',
            'type' => 'text',
            'sort_order' => 34,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## API Platform: установка и настройка

### Установка

```bash
composer require api
# Устанавливает: api-platform/core, nelmio/cors-bundle, и др.

# Создание API-ресурса
php bin/console make:entity Product
# Добавьте атрибут API Resource
```

### Базовая сущность API

```php
// src/Entity/Product.php
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\Metadata\Delete;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(
    operations: [
        new GetCollection(
            uriTemplate: '/products',
            normalizationContext: ['groups' => ['product:list']],
        ),
        new Get(
            uriTemplate: '/products/{id}',
            normalizationContext: ['groups' => ['product:read']],
        ),
        new Post(
            uriTemplate: '/products',
            denormalizationContext: ['groups' => ['product:write']],
        ),
        new Put(
            uriTemplate: '/products/{id}',
            denormalizationContext: ['groups' => ['product:write']],
        ),
        new Delete(
            uriTemplate: '/products/{id}',
        ),
    ],
    formats: ['jsonld', 'json', 'html'],
    paginationItemsPerPage: 20,
    paginationClientItemsPerPage: true,
    paginationMaximumItemsPerPage: 100,
)]
#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    #[Groups(['product:list', 'product:read'])]
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[Groups(['product:list', 'product:read', 'product:write'])]
    #[ORM\Column(length: 255)]
    private string $name;

    #[Groups(['product:read', 'product:write'])]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[Groups(['product:list', 'product:read', 'product:write'])]
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private string $price;

    #[Groups(['product:read'])]
    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;
}
```

### Использование API

```bash
# GET /api/products — список
# GET /api/products/1 — один продукт
# POST /api/products — создание
# PUT /api/products/1 — обновление
# DELETE /api/products/1 — удаление
# PATCH /api/products/1 — частичное обновление

# Формат JSON-LD/Hydra
curl http://localhost:8000/api/products
curl -H "Content-Type: application/json" \
  -X POST http://localhost:8000/api/products \
  -d '{"name":"Laptop","price":999.99}'

# Пагинация
curl "http://localhost:8000/api/products?page=2&itemsPerPage=10"
```

### Ключевые выводы
- `composer require api` — полный REST + GraphQL
- `#[ApiResource]` — превращает Entity в API
- Operations: Get, GetCollection, Post, Put, Delete, Patch
- `Groups` — контроль сериализации
- JSON-LD/Hydra — стандарт API Platform
SYMFONY_DATA,
        ],
        [
            'title' => '6.2 Фильтрация, пагинация и сортировка',
            'slug' => 'symfony-6-2-filters',
            'type' => 'text',
            'sort_order' => 35,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Фильтрация, пагинация и сортировка

### Конфигурация фильтров

```bash
composer require api-platform/doctrine-orm
```

```php
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use ApiPlatform\Doctrine\Orm\Filter\RangeFilter;
use ApiPlatform\Doctrine\Orm\Filter\DateFilter;
use ApiPlatform\Doctrine\Orm\Filter\OrderFilter;
use ApiPlatform\Doctrine\Orm\Filter\BooleanFilter;
use ApiPlatform\Doctrine\Orm\Filter\NumericFilter;
use ApiPlatform\Metadata\ApiFilter;

#[ApiResource]
#[ApiFilter(SearchFilter::class, properties: [
    'name' => 'partial',     // LIKE %value%
    'description' => 'partial',
    'sku' => 'exact',         // точное совпадение
    'category.name' => 'partial',  // по связанной сущности
])]
#[ApiFilter(RangeFilter::class, properties: ['price'])]
#[ApiFilter(DateFilter::class, properties: ['createdAt'])]
#[ApiFilter(BooleanFilter::class, properties: ['isActive'])]
#[ApiFilter(NumericFilter::class, properties: ['rating'])]
#[ApiFilter(OrderFilter::class, properties: [
    'price', 'createdAt', 'name' => 'DESC',
])]
class Product
```

### Использование фильтров

```bash
# Поиск по названию
GET /api/products?name=lap

# Диапазон цен
GET /api/products?price[between]=500..1500

# Фильтр по дате
GET /api/products?createdAt[after]=2024-01-01

# Сортировка
GET /api/products?order[price]=desc&order[name]=asc

# Комбинированный
GET /api/products?name=lap&price[gte]=500&order[createdAt]=desc&page=1

# Только активные
GET /api/products?isActive=true
```

### Кастомная фильтрация (DTO)

```php
// src/Api/Filter/ProductFilter.php
use ApiPlatform\Doctrine\Orm\Filter\AbstractFilter;

class ProductFilter extends AbstractFilter
{
    protected function filterProperty(string $property, mixed $value, QueryBuilder $queryBuilder, QueryNameGenerator $queryNameGenerator, string $resourceClass, ?Operation $operation = null, array $context = []): void
    {
        if ($property !== 'inStock') {
            return;
        }

        $parameterName = $queryNameGenerator->generateParameterName($property);
        $queryBuilder
            ->andWhere('p.quantity > :' . $parameterName)
            ->setParameter($parameterName, 0);
    }

    public function getDescription(string $resourceClass): array
    {
        return [
            'inStock' => [
                'property' => 'inStock',
                'type' => 'bool',
                'required' => false,
                'openapi' => ['description' => 'Только товары в наличии'],
            ],
        ];
    }
}

// Использование
#[ApiFilter(ProductFilter::class)]
class Product { ... }
```

### Ключевые выводы
- `SearchFilter` — partial, exact, start, word_start
- `RangeFilter` — between, gt, gte, lt, lte
- `DateFilter` — after, before, strictly_after
- `OrderFilter` — сортировка по полям
- Кастомные фильтры через `AbstractFilter`
SYMFONY_DATA,
        ],
        [
            'title' => '6.3 Сериализация и Groups',
            'slug' => 'symfony-6-3-serialization',
            'type' => 'text',
            'sort_order' => 36,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Сериализация и Groups

### Serialization Groups

```php
use Symfony\Component\Serializer\Annotation\Groups;

class Product
{
    #[Groups(['product:read', 'product:list', 'cart:read'])]
    private ?int $id = null;

    #[Groups(['product:read', 'product:list', 'product:write', 'cart:read'])]
    private string $name;

    #[Groups(['product:read', 'product:write'])]
    private ?string $description = null;

    #[Groups(['product:read', 'product:list', 'cart:read'])]
    private float $price;

    #[Groups(['product:read'])]
    private \DateTimeImmutable $createdAt;

    // Связи
    #[Groups(['product:read'])]
    private Category $category;

    #[Groups(['product:list'])]
    private int $reviewCount = 0;
}
```

### Serializer в контроллере

```php
use Symfony\Component\Serializer\SerializerInterface;

class ApiProductController extends AbstractController
{
    #[Route('/api/v2/products/{id}', name: 'api_v2_product_show')]
    public function show(Product $product, SerializerInterface $serializer): JsonResponse
    {
        return $this->json($product, 200, [], [
            'groups' => ['product:read'],
        ]);
    }

    #[Route('/api/v2/products', name: 'api_v2_product_list')]
    public function list(ProductRepository $repo, SerializerInterface $serializer): JsonResponse
    {
        $products = $repo->findActive();

        return $this->json($products, 200, [], [
            'groups' => ['product:list'],
        ]);
    }
}
```

### Normalizers и Encoders

```php
// Кастомный Normalizer
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class ProductNormalizer implements NormalizerInterface
{
    public function normalize(mixed $object, ?string $format = null, array $context = []): array
    {
        /** @var Product $object */
        return [
            'id' => $object->getId(),
            'name' => strtoupper($object->getName()),
            'price' => [
                'value' => $object->getPrice(),
                'currency' => 'USD',
                'formatted' => '$' . number_format($object->getPrice(), 2),
            ],
            'in_stock' => $object->getQuantity() > 0,
            'category' => $object->getCategory()->getName(),
        ];
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof Product;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [Product::class => true];
    }
}
```

### Ключевые выводы
- Groups — контроль, какие поля попадают в JSON
- `$this->json()` с `groups` option
- Normalizers для кастомного формата
- Encoders: JSON, XML, CSV, YAML
- `getSupportedTypes()` для производительности
SYMFONY_DATA,
        ],
        [
            'title' => '6.4 JWT Аутентификация для API Platform',
            'slug' => 'symfony-6-4-jwt-api',
            'type' => 'text',
            'sort_order' => 37,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## JWT Аутентификация для API Platform

### Защита API Resource

```php
use ApiPlatform\Symfony\Security\ExpressionLanguage;

#[ApiResource(
    operations: [
        new GetCollection(security: 'is_granted("ROLE_USER")'),
        new Get(security: 'is_granted("ROLE_USER")'),
        new Post(security: 'is_granted("ROLE_ADMIN")'),
        new Put(security: 'is_granted("ROLE_ADMIN") or object.getOwner() == user'),
        new Delete(security: 'is_granted("ROLE_ADMIN")'),
    ],
)]
class Product
```

### Expression Language

```php
// Сложные выражения безопасности
#[ApiResource(
    operations: [
        new Get(
            security: "is_granted('ROLE_USER') and object.getStatus() === 'published' or is_granted('ROLE_ADMIN')",
            securityMessage: 'Только опубликованные товары доступны',
        ),
        new Put(
            security: "object.getOwner() === user and object.getStatus() === 'draft'",
        ),
    ],
)]
```

### Полная защита API

```yaml
# config/packages/security.yaml
security:
    firewalls:
        api:
            pattern: ^/api/
            stateless: true
            jwt: ~

    access_control:
        - { path: ^/api/docs, roles: PUBLIC_ACCESS }  # OpenAPI docs
        - { path: ^/api/login, roles: PUBLIC_ACCESS }
        - { path: ^/api/register, roles: PUBLIC_ACCESS }
        - { path: ^/api, roles: IS_AUTHENTICATED_FULLY }
```

### Ключевые выводы
- `security: is_granted()` в API Resource
- Expression Language для сложных правил
- Доступ к `object`, `user`, `request`
- `securityMessage` для кастомной ошибки
- API ресурсы наследуют security из конфига
SYMFONY_DATA,
        ],
        [
            'title' => '6.5 Документация OpenAPI (NelmioApiDoc)',
            'slug' => 'symfony-6-5-openapi',
            'type' => 'text',
            'sort_order' => 38,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Документация OpenAPI (NelmioApiDoc)

### NelmioApiDocBundle

```bash
composer require nelmio/api-doc-bundle
```

```yaml
# config/packages/nelmio_api_doc.yaml
nelmio_api_doc:
    documentation:
        info:
            title: 'Task Manager API'
            description: 'API для управления задачами'
            version: '1.0.0'
        components:
            securitySchemes:
                BearerAuth:
                    type: http
                    scheme: bearer
                    bearerFormat: JWT
    areas:
        path_patterns:
            - ^/api(?!/doc$)
```

### Аннотации OpenAPI

```php
use OpenApi\Attributes as OA;

#[Route('/api')]
class TaskController extends AbstractController
{
    #[OA\Response(
        response: 200,
        description: 'Список задач',
        content: new OA\JsonContent(
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/Task')
        )
    )]
    #[OA\Parameter(
        name: 'status',
        in: 'query',
        schema: new OA\Schema(type: 'string')
    )]
    #[OA\Tag(name: 'tasks')]
    #[Route('/tasks', name: 'api_tasks_list', methods: ['GET'])]
    public function list(Request $request, TaskRepository $repo): JsonResponse
    {
        // ...
    }
}
```

### Консоль OpenAPI

```bash
# Генерация OpenAPI spec
php bin/console nelmio:apidoc:dump --format=json

# Документация доступна по адресу:
# http://localhost:8000/api/doc
```

### Ключевые выводы
- `nelmio/api-doc-bundle` — OpenAPI/Swagger для Symfony
- Автоматическая документация для API Platform
- `#[OA]` атрибуты для кастомной документации
- Swagger UI по `/api/doc`
- `nelmio:apidoc:dump` для экспорта
SYMFONY_DATA,
        ],
        [
            'title' => '6.6 API Platform: GraphQL',
            'slug' => 'symfony-6-6-graphql',
            'type' => 'text',
            'sort_order' => 39,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## API Platform: GraphQL

### Включение GraphQL

```php
// Включается автоматически с API Platform
// GraphQL endpoint: http://localhost:8000/api/graphql
```

```graphql
# GraphQL запрос
query GetProducts($page: Int) {
    products(page: $page, first: 10) {
        edges {
            node {
                id
                name
                price
                category {
                    name
                }
            }
        }
        paginatorInfo {
            total
            lastPage
        }
    }
}

# Мутация
mutation CreateProduct($input: ProductInput!) {
    createProduct(input: $input) {
        product {
            id
            name
            price
        }
    }
}
```

### Кастомные Query/Mutation

```php
use ApiPlatform\GraphQl\Resolver\QueryItemResolverInterface;

class ProductStatsResolver implements QueryItemResolverInterface
{
    public function __construct(
        private ProductRepository $repo,
        private CacheInterface $cache,
    ) {}

    public function __invoke(?object $item, array $context): ProductStats
    {
        return $this->cache->get('product_stats', function () {
            return new ProductStats(
                total: $this->repo->count(['isActive' => true]),
                avgPrice: $this->repo->getAveragePrice(),
                topCategories: $this->repo->getTopCategories(5),
            );
        });
    }
}
```

### Ключевые выводы
- GraphQL автоматически с API Platform
- GraphQL Playground по `/api/graphql`
- Query, Mutation, Subscription
- Кастомные resolver'ы для сложной логики
- Пагинация через `edges/node` pattern
SYMFONY_DATA,
        ],

        // MODULE 6 QUIZ
        [
            'title' => '📝 Тест: REST API и API Platform',
            'slug' => 'quiz-symfony-6-api',
            'type' => 'quiz',
            'sort_order' => 40,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: REST API и API Platform',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Как установить API Platform?', 'type' => 'single', 'options' => ['composer require api', 'composer require api-platform', 'symfony new --api', 'composer install api'], 'correct_answer' => 0, 'explanation' => 'composer require api — установка API Platform.', 'xp' => 5],
                    ['question' => 'Какой атрибут делает Entity API-ресурсом?', 'type' => 'single', 'options' => ['#[ApiResource]', '#[Rest]', '#[Api]', '#[Entity]'], 'correct_answer' => 0, 'explanation' => '#[ApiResource] — превращает сущность в API ресурс.', 'xp' => 5],
                    ['question' => 'Какой фильтр для частичного совпадения?', 'type' => 'single', 'options' => ['SearchFilter(partial)', 'LikeFilter', 'ContainsFilter', 'MatchFilter'], 'correct_answer' => 0, 'explanation' => 'SearchFilter с partial делает LIKE %value%.', 'xp' => 10],
                    ['question' => 'Для чего Groups в сериализации?', 'type' => 'single', 'options' => ['Для контроля полей в JSON', 'Для группировки запросов', 'Для ролей', 'Для кэширования'], 'correct_answer' => 0, 'explanation' => 'Groups определяет, какие поля попадают в ответ.', 'xp' => 10],
                    ['question' => 'Как защитить API ресурс?', 'type' => 'single', 'options' => ['security: is_granted()', 'protect: true', 'auth: true', 'secure: true'], 'correct_answer' => 0, 'explanation' => 'security: "is_granted(\'ROLE_USER\')" в ApiResource.', 'xp' => 10],
                    ['question' => 'Какой формат JSON использует API Platform?', 'type' => 'single', 'options' => ['JSON:API', 'JSON-LD/Hydra', 'JSON HAL', 'Plain JSON'], 'correct_answer' => 1, 'explanation' => 'JSON-LD с гидрой — стандарт API Platform.', 'xp' => 10],
                    ['question' => 'Какая команда генерирует документацию?', 'type' => 'single', 'options' => ['api:doc', 'nelmio:apidoc:dump', 'doc:generate', 'swagger:export'], 'correct_answer' => 1, 'explanation' => 'nelmio:apidoc:dump генерирует OpenAPI spec.', 'xp' => 10],
                    ['question' => 'Какой endpoint для GraphQL в API Platform?', 'type' => 'single', 'options' => ['/api/graphql', '/graphql', '/api/gql', '/api/ql'], 'correct_answer' => 0, 'explanation' => '/api/graphql — стандартный GraphQL endpoint.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 7: ПРОДВИНУТЫЕ КОМПОНЕНТЫ (6 lessons + quiz) =====================
        [
            'title' => '7.1 Messenger: очереди и асинхронная обработка',
            'slug' => 'symfony-7-1-messenger',
            'type' => 'text',
            'sort_order' => 41,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Messenger: очереди и асинхронная обработка

### Установка Messenger

```bash
composer require symfony/messenger
```

```yaml
# config/packages/messenger.yaml
framework:
    messenger:
        # Транспорты (где хранятся сообщения)
        transports:
            async:
                dsn: '%env(MESSENGER_TRANSPORT_DSN)%'
                options:
                    auto_setup: false
                retry_strategy:
                    max_retries: 3
                    delay: 1000
                    multiplier: 2
                    max_delay: 30000
            failed: 'doctrine://default?queue_name=failed'
            sync: 'sync://'

        # Маршрутизация сообщений
        routing:
            'App\Message\SendEmailMessage': async
            'App\Message\ProcessImageMessage': async
            'App\Message\GenerateReportMessage': async
            'App\Message\DeleteOldRecordsMessage': async

        # Обработка неудачных сообщений
        failure_transport: failed
```

```env
MESSENGER_TRANSPORT_DSN=doctrine://default?auto_setup=false
# Или Redis: redis://localhost:6379/messages
# Или AMQP: amqp://guest:guest@localhost:5672/%2f/messages
```

### Создание Message и Handler

```bash
php bin/console make:message SendEmailMessage
```

```php
// src/Message/SendEmailMessage.php
class SendEmailMessage
{
    public function __construct(
        private string $recipientEmail,
        private string $subject,
        private string $template,
        private array $context = [],
    ) {}

    public function getRecipientEmail(): string { return $this->recipientEmail; }
    public function getSubject(): string { return $this->subject; }
    public function getTemplate(): string { return $this->template; }
    public function getContext(): array { return $this->context; }
}

// src/MessageHandler/SendEmailMessageHandler.php
class SendEmailMessageHandler implements MessageHandlerInterface
{
    public function __construct(
        private MailerInterface $mailer,
        private LoggerInterface $logger,
    ) {}

    public function __invoke(SendEmailMessage $message): void
    {
        try {
            $email = (new TemplatedEmail())
                ->from('noreply@example.com')
                ->to($message->getRecipientEmail())
                ->subject($message->getSubject())
                ->htmlTemplate($message->getTemplate())
                ->context($message->getContext());

            $this->mailer->send($email);

            $this->logger->info('Email sent', [
                'to' => $message->getRecipientEmail(),
                'subject' => $message->getSubject(),
            ]);
        } catch (\Throwable $e) {
            $this->logger->error('Failed to send email', [
                'error' => $e->getMessage(),
                'recipient' => $message->getRecipientEmail(),
            ]);

            throw $e;  // Будет повторная попытка
        }
    }
}
```

### Dispatch Message

```php
use Symfony\Component\Messenger\MessageBusInterface;

class OrderController extends AbstractController
{
    public function __construct(
        private MessageBusInterface $bus,
    ) {}

    #[Route('/order/{id}/confirm', name: 'order_confirm')]
    public function confirm(Order $order): Response
    {
        // Отправка в очередь (асинхронно)
        $this->bus->dispatch(new SendEmailMessage(
            recipientEmail: $order->getUser()->getEmail(),
            subject: 'Заказ подтверждён',
            template: 'emails/order_confirmation.html.twig',
            context: ['order' => $order],
        ));

        // Другое сообщение
        $this->bus->dispatch(new ProcessImageMessage($order->getId()));

        $this->addFlash('success', 'Заказ оформлен! Письмо будет отправлено.');
        return $this->redirectToRoute('order_show', ['id' => $order->getId()]);
    }
}
```

### Запуск воркера

```bash
# Запуск обработчика очереди
php bin/console messenger:consume async -vv

# С несколькими воркерами (рекомендуется для прода)
php bin/console messenger:consume async --time-limit=3600 -vv

# Supervisor конфигурация (для продакшена)
# /etc/supervisor/conf.d/messenger-worker.conf
[program:messenger-worker]
command=php /var/www/bin/console messenger:consume async --time-limit=3600 -vv
numprocs=4
process_name=%(program_name)s_%(process_num)02d
autostart=true
autorestart=true
user=www-data
```

### Middleware

```php
// src/Messenger/AuditMiddleware.php
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Middleware\MiddlewareInterface;
use Symfony\Component\Messenger\Middleware\StackInterface;

class AuditMiddleware implements MiddlewareInterface
{
    public function __construct(private LoggerInterface $logger) {}

    public function handle(Envelope $envelope, StackInterface $stack): Envelope
    {
        $message = $envelope->getMessage();

        $this->logger->info('Message dispatched', [
            'class' => get_class($message),
            'time' => microtime(true),
        ]);

        $startTime = microtime(true);
        $envelope = $stack->next()->handle($envelope, $stack);
        $duration = (microtime(true) - $startTime) * 1000;

        $this->logger->info('Message processed', [
            'class' => get_class($message),
            'duration_ms' => round($duration, 2),
        ]);

        return $envelope;
    }
}
```

### Ключевые выводы
- Message + MessageHandler = паттерн Command
- `messenger:consume async` — воркер очереди
- `retry_strategy` — повторы при ошибках
- `failure_transport` — неудачные сообщения
- Middleware для cross-cutting concerns
- Supervisor для управления воркерами в продакшене
SYMFONY_DATA,
        ],
        [
            'title' => '7.2 Mailer: отправка email',
            'slug' => 'symfony-7-2-mailer',
            'type' => 'text',
            'sort_order' => 42,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Mailer: отправка email

### Установка и конфигурация

```bash
composer require symfony/mailer
composer require symfony/mime
```

```env
# SMTP (Gmail, Mailtrap, SendGrid, etc.)
MAILER_DSN=smtp://user:pass@smtp.example.com:587?encryption=tls

# Mailtrap для тестов
MAILER_DSN=smtp://username:password@sandbox.smtp.mailtrap.io:2525?encryption=tls

# SendGrid
MAILER_DSN=sendgrid://KEY@default

# Mailgun
MAILER_DSN=mailgun://KEY:DOMAIN@default?region=eu

# Локально (в файл)
MAILER_DSN=null://default
```

### Отправка письма

```php
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

class NotificationService
{
    public function __construct(
        private MailerInterface $mailer,
        private LoggerInterface $logger,
    ) {}

    public function sendWelcomeEmail(User $user): void
    {
        $email = (new TemplatedEmail())
            ->from(new Address('noreply@example.com', 'Task Manager'))
            ->to(new Address($user->getEmail(), $user->getFullName()))
            ->replyTo('support@example.com')
            ->subject('Добро пожаловать в Task Manager!')
            ->priority(Email::PRIORITY_HIGH)

            // HTML-шаблон
            ->htmlTemplate('emails/welcome.html.twig')
            ->context([
                'user' => $user,
                'loginUrl' => $this->generateUrl('app_login'),
            ])

            // Текстовая версия (для почтовых клиентов без HTML)
            ->text("Здравствуйте, {$user->getFullName()}!\n\nДобро пожаловать!")

            // Вложения
            ->attachFromPath('/path/to/guide.pdf', 'guide.pdf', 'application/pdf')
            ->attach('Some text content', 'notes.txt')
        ;

        try {
            $this->mailer->send($email);
            $this->logger->info('Welcome email sent', ['user' => $user->getId()]);
        } catch (TransportExceptionInterface $e) {
            $this->logger->error('Failed to send email', [
                'user' => $user->getId(),
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
```

### Email Template

```twig
{# templates/emails/welcome.html.twig #}
{% apply inline_css %}
<style>
    .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 40px; text-align: center; }
    .content { padding: 40px; font-family: Arial, sans-serif; }
    .button { display: inline-block; padding: 12px 24px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; }
</style>

<div class="header">
    <h1 style="color: white; margin: 0;">Добро пожаловать!</h1>
</div>

<div class="content">
    <h2>Здравствуйте, {{ user.fullName }}!</h2>
    <p>Спасибо за регистрацию в <strong>Task Manager</strong>.</p>

    <p>Ваш аккаунт успешно создан. Теперь вы можете:</p>
    <ul>
        <li>Создавать задачи и проекты</li>
        <li>Приглашать коллег</li>
        <li>Отслеживать прогресс</li>
        <li>Получать уведомления</li>
    </ul>

    <a href="{{ loginUrl }}" class="button">Войти в систему</a>

    <p style="margin-top: 30px; color: #666;">Если кнопка не работает, скопируйте ссылку: {{ loginUrl }}</p>
</div>
{% endapply %}
```

### Асинхронная отправка (через Messenger)

```php
// Отправка через очередь
$this->bus->dispatch(new SendEmailMessage(
    recipientEmail: $user->getEmail(),
    subject: 'Добро пожаловать!',
    template: 'emails/welcome.html.twig',
    context: ['user' => $user],
));
```

### Ключевые выводы
- `MailerInterface` — отправка писем
- `TemplatedEmail` — HTML с контекстом Twig
- `TransportExceptionInterface` — ошибки отправки
- Всегда отправляйте через Messenger (async)
- Вложения через `attachFromPath()`, `attach()`
- `inline_css` для стилизации писем
SYMFONY_DATA,
        ],
        [
            'title' => '7.3 Serializer: нормализация и кодирование',
            'slug' => 'symfony-7-3-serializer',
            'type' => 'text',
            'sort_order' => 43,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Serializer: нормализация и кодирование

### Базовое использование

```php
use Symfony\Component\Serializer\SerializerInterface;

class ProductController extends AbstractController
{
    public function __construct(
        private SerializerInterface $serializer,
    ) {}

    public function export(Product $product): Response
    {
        // В JSON
        $json = $this->serializer->serialize($product, 'json', [
            'groups' => ['product:export'],
            'json_encode_options' => JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE,
        ]);

        // В XML
        $xml = $this->serializer->serialize($product, 'xml', [
            'xml_root_node_name' => 'product',
            'xml_format_output' => true,
        ]);

        // В CSV
        $csv = $this->serializer->serialize([$product], 'csv');

        // В YAML
        $yaml = $this->serializer->serialize($product, 'yaml');
    }
}
```

### Deserialization

```php
// Из JSON в объект
$product = $this->serializer->deserialize($jsonString, Product::class, 'json', [
    'groups' => ['product:write'],
]);

// Из массива в объект
$product = $this->serializer->denormalize($arrayData, Product::class, null, [
    'groups' => ['product:write'],
]);
```

### Кастомный Normalizer

```php
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class MoneyNormalizer implements NormalizerInterface, DenormalizerInterface
{
    public function normalize(mixed $object, ?string $format = null, array $context = []): array
    {
        return [
            'value' => $object->getAmount(),
            'currency' => $object->getCurrency(),
            'formatted' => $object->format(),
        ];
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): Money
    {
        return new Money($data['value'], $data['currency']);
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof Money;
    }

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === Money::class;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [Money::class => true];
    }
}
```

### Ключевые выводы
- Serializer поддерживает JSON, XML, CSV, YAML
- `serialize()` / `deserialize()` — основные методы
- `normalize()` / `denormalize()` для массивов
- Groups для контроля полей
- Кастомные Normalizer для сложных типов
SYMFONY_DATA,
        ],
        [
            'title' => '7.4 Cache: APCu, Redis, Filesystem',
            'slug' => 'symfony-7-4-cache',
            'type' => 'text',
            'sort_order' => 44,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Cache: APCu, Redis, Filesystem

### Конфигурация Cache

```env
# Redis
CACHE_DSN=redis://localhost:6379

# APCu (shared memory)
CACHE_DSN=apcu://default

# Filesystem
CACHE_DSN=file:///var/cache/symfony

# Массив (для тестов)
CACHE_DSN=array://default
```

```yaml
# config/packages/cache.yaml
framework:
    cache:
        app: cache.adapter.redis
        default_redis_provider: '%env(CACHE_DSN)%'

        # Пул для разных типов данных
        pools:
            app.cache.products:
                adapter: cache.app
                default_lifetime: 3600
                tags: true
            app.cache.users:
                adapter: cache.app
                default_lifetime: 1800
            app.cache.queries:
                adapter: cache.app
                default_lifetime: 300
```

### Использование Cache

```php
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

class ProductService
{
    public function __construct(
        private CacheInterface $cache,
        private ProductRepository $repo,
    ) {}

    public function getProductStats(): array
    {
        return $this->cache->get('product_stats', function (ItemInterface $item) {
            // Кэш на 1 час
            $item->expiresAfter(3600);
            // Тег для инвалидации
            $item->tag(['products', 'stats']);

            return [
                'total' => $this->repo->count(['isActive' => true]),
                'avgPrice' => $this->repo->getAveragePrice(),
                'topCategories' => $this->repo->getTopCategories(5),
            ];
        });
    }

    public function getExpensiveProducts(): array
    {
        return $this->cache->get('expensive_products', function (ItemInterface $item) {
            $item->expiresAfter(600);
            $item->tag(['products']);

            return $this->repo->findByPriceRange(1000, 999999);
        });
    }
}
```

### Инвалидация кэша

```php
use Symfony\Contracts\Cache\TagAwareCacheInterface;

class ProductEventListener
{
    public function __construct(
        private TagAwareCacheInterface $cache,
    ) {}

    // При изменении товара
    public function onProductChanged(Product $product): void
    {
        // Инвалидация по тегу
        $this->cache->invalidateTags(['products']);

        // Удаление конкретного ключа
        $this->cache->delete('product_' . $product->getId());
        $this->cache->delete('product_stats');
    }
}
```

### Ключевые выводы
- `CacheInterface` — базовый интерфейс
- `$cache->get()` с callback для автоматического кэширования
- `expiresAfter()` — время жизни
- `tag()` + `invalidateTags()` — групповая инвалидация
- Redis, APCu, Filesystem — адаптеры
- Пуллы для разных типов данных
SYMFONY_DATA,
        ],
        [
            'title' => '7.5 Console: создание CLI команд',
            'slug' => 'symfony-7-5-console',
            'type' => 'text',
            'sort_order' => 45,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Console: создание CLI команд

### Создание команды

```bash
php bin/console make:command app:generate-report
```

```php
// src/Command/GenerateReportCommand.php
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:generate-report',
    description: 'Генерация отчёта',
    aliases: ['app:report'],
)]
class GenerateReportCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private LoggerInterface $logger,
        private string $projectDir,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('type', InputArgument::REQUIRED, 'Тип отчёта: daily/weekly/monthly')
            ->addArgument('date', InputArgument::OPTIONAL, 'Дата отчёта (Y-m-d)', (new \DateTime())->format('Y-m-d'))
            ->addOption('format', 'f', InputOption::VALUE_REQUIRED, 'Формат: csv, json, xlsx', 'csv')
            ->addOption('email', 'e', InputOption::VALUE_OPTIONAL, 'Отправить на email')
            ->addOption('force', null, InputOption::VALUE_NONE, 'Принудительная генерация')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        // Отображаем процесс
        $io->title('Генерация отчёта');
        $type = $input->getArgument('type');
        $date = $input->getArgument('date');
        $format = $input->getOption('format');
        $force = $input->getOption('force');

        if (!in_array($type, ['daily', 'weekly', 'monthly'])) {
            $io->error('Неверный тип отчёта. Используйте: daily, weekly, monthly');
            return Command::INVALID;
        }

        $io->section("Отчёт: $type на $date");

        // Progress bar
        $io->progressStart(100);
        $data = [];
        for ($i = 0; $i < 100; $i++) {
            $data[] = ['col1' => "value_$i", 'col2' => rand(1, 100)];
            $io->progressAdvance();
            usleep(50000);
        }
        $io->progressFinish();

        // Таблица
        $io->table(
            ['Показатель', 'Значение'],
            [
                ['Всего записей', count($data)],
                ['Формат', $format],
                ['Дата', $date],
                ['Принудительно', $force ? 'Да' : 'Нет'],
            ]
        );

        // Сохранение
        $filename = "report_{$type}_{$date}.{$format}";
        $path = "$this->projectDir/var/reports/$filename";

        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        file_put_contents($path, serialize($data));

        $io->success("Отчёт сохранён: $path");

        // Отправка по email (если указан)
        if ($email = $input->getOption('email')) {
            $io->text("Отправка на $email...");
            // Mail logic here
            $io->success("Отчёт отправлен на $email");
        }

        return Command::SUCCESS;
    }
}
```

### Интерактивные команды

```php
protected function interact(InputInterface $input, OutputInterface $output): void
{
    $io = new SymfonyStyle($input, $output);

    if (!$input->getArgument('type')) {
        $type = $io->choice('Выберите тип отчёта', [
            'daily' => 'Ежедневный',
            'weekly' => 'Еженедельный',
            'monthly' => 'Ежемесячный',
        ]);
        $input->setArgument('type', $type);
    }
}
```

### Cron Jobs

```bash
# crontab -e
# Ежедневно в 2:00
0 2 * * * cd /var/www && php bin/console app:generate-report daily --format=csv --email=admin@example.com >> var/log/cron.log 2>&1

# Еженедельно в понедельник 3:00
0 3 * * 1 cd /var/www && php bin/console app:generate-report weekly --format=json
```

### Ключевые выводы
- `make:command` создаёт CLI команду
- `InputArgument` и `InputOption` для параметров
- `SymfonyStyle` для красивого вывода
- `ProgressBar` для индикации
- Команды можно запускать по Cron
- `Command::SUCCESS` / `Command::FAILURE`
SYMFONY_DATA,
        ],
        [
            'title' => '7.6 Translation и локализация',
            'slug' => 'symfony-7-6-translation',
            'type' => 'text',
            'sort_order' => 46,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Translation и локализация

### Конфигурация

```yaml
# config/packages/translation.yaml
framework:
    default_locale: ru
    translator:
        default_path: '%kernel.project_dir%/translations'
        fallbacks: ['en', 'ru']
        providers: ~
```

### Файлы переводов

```yaml
# translations/messages.ru.yaml
# Для русской локали
hello: Привет
welcome: Добро пожаловать, %name%!
product_count: "{0} Нет товаров|{1} %count% товар|[2,4] %count% товара|[5,Inf] %count% товаров"
menu:
    home: Главная
    products: Товары
    about: О нас
    contact: Контакты
```

```yaml
# translations/messages.en.yaml
hello: Hello
welcome: Welcome, %name%!
product_count: "{0} No products|{1} %count% product|[2,Inf] %count% products"
menu:
    home: Home
    products: Products
    about: About
    contact: Contact
```

### Использование

```php
use Symfony\Contracts\Translation\TranslatorInterface;

class PageController extends AbstractController
{
    public function __construct(
        private TranslatorInterface $translator,
    ) {}

    public function index(): Response
    {
        // Простой перевод
        $hello = $this->translator->trans('hello');

        // С параметрами
        $welcome = $this->translator->trans('welcome', [
            '%name%' => $this->getUser()->getFullName(),
        ]);

        // Множественное число (pluralization)
        $count = 5;
        $message = $this->translator->trans('product_count', [
            '%count%' => $count,
        ]);
        // Результат (ru): "5 товаров"

        return $this->render('page/index.html.twig');
    }
}
```

```twig
{# В Twig #}
{{ 'hello'|trans }}
{{ 'welcome'|trans({'%name%': user.fullName}) }}
{{ 'product_count'|trans({'%count%': products|length}) }}

{# Выбор локали #}
<a href="{{ path('change_locale', {locale: 'en'}) }}">English</a>
<a href="{{ path('change_locale', {locale: 'ru'}) }}">Русский</a>
```

### Изменение локали

```php
#[Route('/change-locale/{locale}', name: 'change_locale')]
public function changeLocale(string $locale, Request $request): Response
{
    $request->getSession()->set('_locale', $locale);
    $request->setLocale($locale);

    return $this->redirect($request->headers->get('referer', '/'));
}
```

### Ключевые выводы
- YAML/XLS/JSON для файлов перевода
- `%param%` для динамических значений
- Pluralization: `{0}...|{1}...[2,Inf]`
- `translator.trans()` + `|trans` в Twig
- `default_locale` + `fallbacks`
- Сессия для смены локали пользователем
SYMFONY_DATA,
        ],

        // MODULE 7 QUIZ
        [
            'title' => '📝 Тест: Продвинутые компоненты',
            'slug' => 'quiz-symfony-7-advanced',
            'type' => 'quiz',
            'sort_order' => 47,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Продвинутые компоненты',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой транспорт использует Messenger по умолчанию?', 'type' => 'single', 'options' => ['Redis', 'Doctrine', 'sync://', 'AMQP'], 'correct_answer' => 2, 'explanation' => 'sync:// — синхронная обработка (по умолчанию).', 'xp' => 10],
                    ['question' => 'Какая команда запускает воркер очереди?', 'type' => 'single', 'options' => ['messenger:work', 'messenger:consume', 'messenger:run', 'queue:work'], 'correct_answer' => 1, 'explanation' => 'messenger:consume async — запуск воркера.', 'xp' => 10],
                    ['question' => 'Какой Mailer DSN для локального тестирования?', 'type' => 'single', 'options' => ['null://default', 'local://default', 'test://default', 'file://default'], 'correct_answer' => 0, 'explanation' => 'null://default — письма никуда не отправляются.', 'xp' => 10],
                    ['question' => 'Какой метод Cache для инвалидации по тегу?', 'type' => 'single', 'options' => ['deleteTags()', 'invalidateTags()', 'clearTags()', 'purgeTags()'], 'correct_answer' => 1, 'explanation' => 'invalidateTags() — инвалидация кэша по тегам.', 'xp' => 10],
                    ['question' => 'Какой аргумент InputArgument::REQUIRED?', 'type' => 'single', 'options' => ['Обязательный', 'Опциональный', 'Массив', 'Опция'], 'correct_answer' => 0, 'explanation' => 'REQUIRED — аргумент обязателен.', 'xp' => 5],
                    ['question' => 'Что делает Symfony Console?', 'type' => 'single', 'options' => ['Web-сервер', 'CLI-команды', 'ORM', 'Шаблонизатор'], 'correct_answer' => 1, 'explanation' => 'Console Component для CLI-команд.', 'xp' => 5],
                    ['question' => 'Как указать множественное число в переводе?', 'type' => 'single', 'options' => ['{0}...|{1}...', '[0,Inf]', 'plural()', 'Все варианты'], 'correct_answer' => 0, 'explanation' => 'ICU формат: {0} ... | {1} ... | [2,Inf] ...', 'xp' => 15],
                    ['question' => 'Что делает serializer?', 'type' => 'single', 'options' => ['ORM', 'Преобразует объекты в JSON/XML', 'Отправляет письма', 'Кэширует'], 'correct_answer' => 1, 'explanation' => 'Serializer преобразует объекты в разные форматы и обратно.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 8: ТЕСТИРОВАНИЕ (5 lessons + quiz) =====================
        [
            'title' => '8.1 PHPUnit и настройка тестового окружения',
            'slug' => 'symfony-8-1-phpunit',
            'type' => 'text',
            'sort_order' => 48,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## PHPUnit и настройка тестового окружения

### Установка PHPUnit

```bash
# PHPUnit уже включён в Symfony
composer require --dev phpunit/phpunit
composer require --dev symfony/test-pack

# Создание тестовой БД
php bin/console doctrine:database:create --env=test
php bin/console doctrine:migrations:migrate --env=test

# Запуск тестов
php bin/phpunit
```

### Конфигурация .env.test

```env
# .env.test
APP_ENV=test
APP_SECRET=test-secret
DATABASE_URL="sqlite:///%kernel.project_dir%/var/test.db"
# Или MySQL/PostgreSQL отдельная БД
# DATABASE_URL="mysql://root:password@127.0.0.1:3306/symfony_test"
```

### phpunit.xml.dist

```xml
<!-- phpunit.xml.dist -->
<phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:noNamespaceSchemaLocation="vendor/phpunit/phpunit/phpunit.xsd"
         bootstrap="tests/bootstrap.php"
         colors="true"
         cacheDirectory=".phpunit.cache">
    <php>
        <server name="APP_ENV" value="test" force="true" />
        <server name="KERNEL_CLASS" value="App\Kernel" />
        <server name="SHELL_VERBOSITY" value="-1" />
    </php>
    <testsuites>
        <testsuite name="Unit">
            <directory>tests/Unit</directory>
        </testsuite>
        <testsuite name="Functional">
            <directory>tests/Functional</directory>
        </testsuite>
    </testsuites>
    <source>
        <include>
            <directory>src</directory>
        </include>
    </source>
</phpunit>
```

### Ключевые выводы
- PHPUnit + Symfony Test Pack
- .env.test для тестового окружения
- SQLite для тестов (быстрее)
- `--env=test` для команд в тестовом окружении
- `php bin/phpunit` для запуска
SYMFONY_DATA,
        ],
        [
            'title' => '8.2 Unit-тесты',
            'slug' => 'symfony-8-2-unit-tests',
            'type' => 'text',
            'sort_order' => 49,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Unit-тесты

### Чистые unit-тесты (без Symfony)

```php
// tests/Unit/Service/PriceCalculatorTest.php
namespace App\Tests\Unit\Service;

use App\Service\PriceCalculator;
use PHPUnit\Framework\TestCase;

class PriceCalculatorTest extends TestCase
{
    private PriceCalculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new PriceCalculator();
    }

    public function testCalculateFinalPriceWithDiscount(): void
    {
        $finalPrice = $this->calculator->calculate(100, 20);
        $this->assertEquals(80, $finalPrice);
    }

    public function testCalculateFinalPriceWithNoDiscount(): void
    {
        $finalPrice = $this->calculator->calculate(100, 0);
        $this->assertEquals(100, $finalPrice);
    }

    public function testCalculateFinalPriceWithMaxDiscount(): void
    {
        $finalPrice = $this->calculator->calculate(100, 100);
        $this->assertEquals(0, $finalPrice);
    }

    /** @dataProvider priceProvider */
    public function testCalculateWithDataProvider(float $base, float $discount, float $expected): void
    {
        $this->assertEquals($expected, $this->calculator->calculate($base, $discount));
    }

    public function priceProvider(): array
    {
        return [
            'no discount' => [100, 0, 100],
            'half price' => [200, 50, 100],
            'small discount' => [1000, 10, 900],
            'negative discount' => [100, -10, 100],  // no negative
        ];
    }

    public function testNegativePriceThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->calculator->calculate(-100, 10);
    }
}
```

### Тест сервиса с моками

```php
// tests/Unit/Service/NotificationServiceTest.php
use App\Service\NotificationService;
use PHPUnit\Framework\TestCase;

class NotificationServiceTest extends TestCase
{
    public function testSendNotification(): void
    {
        // Создаём мок MailerInterface
        $mailer = $this->createMock(MailerInterface::class);
        $mailer->expects($this->once())
            ->method('send')
            ->with($this->isInstanceOf(Email::class));

        // Создаём мок LoggerInterface
        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->once())
            ->method('info')
            ->with($this->stringContains('sent'));

        $service = new NotificationService($mailer, $logger);
        $user = new User();
        $user->setEmail('test@example.com');

        $service->sendWelcomeEmail($user);
    }

    public function testMailerThrowsException(): void
    {
        $mailer = $this->createMock(MailerInterface::class);
        $mailer->method('send')
            ->willThrowException(new TransportException('SMTP error'));

        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->once())
            ->method('error');

        $service = new NotificationService($mailer, $logger);
        $user = new User();
        $user->setEmail('test@example.com');

        $this->expectException(TransportExceptionInterface::class);
        $service->sendWelcomeEmail($user);
    }
}
```

### Ключевые выводы
- `TestCase` для unit-тестов
- `setUp()` для инициализации
- `@dataProvider` для множества кейсов
- `createMock()` для изоляции
- `expects($this->once())` для проверки вызовов
- `expectException()` для проверки исключений
SYMFONY_DATA,
        ],
        [
            'title' => '8.3 Functional-тесты (WebTestCase)',
            'slug' => 'symfony-8-3-functional-tests',
            'type' => 'text',
            'sort_order' => 50,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Functional-тесты (WebTestCase)

### Создание функционального теста

```php
// tests/Functional/Controller/ProductControllerTest.php
namespace App\Tests\Functional\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ProductControllerTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testProductListPageLoads(): void
    {
        $crawler = $this->client->request('GET', '/products');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Товары');
    }

    public function testProductListShowsProducts(): void
    {
        $crawler = $this->client->request('GET', '/products');

        $this->assertGreaterThan(
            0,
            $crawler->filter('.product-card')->count()
        );
    }

    public function testProductDetailPage(): void
    {
        $crawler = $this->client->request('GET', '/products/1');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.product-detail');
        $this->assertPageTitleContains('Product');
    }

    public function testCreateProductRequiresAuth(): void
    {
        $this->client->request('GET', '/products/new');
        $this->assertResponseRedirects('/login');
    }
}
```

### Тест формы

```php
class ProductFormTest extends WebTestCase
{
    public function testCreateProduct(): void
    {
        $client = static::createClient();

        // Логинимся как админ
        $testUser = static::getContainer()->get(UserRepository::class)->findOneByEmail('admin@example.com');
        $client->loginUser($testUser);

        $crawler = $client->request('GET', '/products/new');
        $this->assertResponseIsSuccessful();

        // Заполняем форму
        $button = $crawler->selectButton('Сохранить');
        $form = $button->form([
            'product[name]' => 'Test Product',
            'product[price]' => '99.99',
            'product[description]' => 'Test description',
        ]);

        $client->submit($form);
        $this->assertResponseRedirects('/products');

        // Проверяем редирект и создание
        $crawler = $client->followRedirect();
        $this->assertSelectorTextContains('.alert-success', 'Товар создан');
        $this->assertSelectorTextContains('table', 'Test Product');
    }

    public function testFormValidation(): void
    {
        $client = static::createClient();
        $admin = static::getContainer()->get(UserRepository::class)->findOneByEmail('admin@example.com');
        $client->loginUser($admin);

        $crawler = $client->request('GET', '/products/new');
        $button = $crawler->selectButton('Сохранить');
        $form = $button->form([
            'product[name]' => '',  // Пустое имя
            'product[price]' => '-5',  // Отрицательная цена
        ]);

        $client->submit($form);
        $this->assertResponseStatusCodeSame(422);  // Unprocessable Entity

        $this->assertSelectorTextContains('.form-error', 'Название обязательно');
    }
}
```

### Тест API

```php
class ApiTest extends WebTestCase
{
    public function testApiLogin(): void
    {
        $client = static::createClient();

        $client->request('POST', '/api/login', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'email' => 'user@example.com',
            'password' => 'password',
        ], JSON_UNESCAPED_UNICODE));

        $this->assertResponseIsSuccessful();
        $data = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('token', $data);
    }

    public function testApiGetProducts(): void
    {
        $client = static::createClient([], [
            'HTTP_AUTHORIZATION' => 'Bearer ' . $this->getTestToken(),
        ]);

        $client->request('GET', '/api/products');
        $this->assertResponseIsSuccessful();

        $data = json_decode($client->getResponse()->getContent(), true);
        $this->assertIsArray($data['data'] ?? $data['hydra:member']);
    }

    private function getTestToken(): string
    {
        // Получаем токен для тестового пользователя
        $client = static::createClient();
        $client->request('POST', '/api/login', ...);
        $data = json_decode($client->getResponse()->getContent(), true);
        return $data['token'];
    }
}
```

### Ключевые выводы
- `WebTestCase` для функциональных тестов
- `createClient()` — браузер в тестах
- `assertResponseIsSuccessful()` — 200
- `loginUser()` — аутентификация
- `submit()` для форм
- `followRedirect()` для редиректов
SYMFONY_DATA,
        ],
        [
            'title' => '8.4 Data Fixtures (DoctrineFixturesBundle)',
            'slug' => 'symfony-8-4-fixtures',
            'type' => 'text',
            'sort_order' => 51,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Data Fixtures (DoctrineFixturesBundle)

### Установка

```bash
composer require --dev doctrine/doctrine-fixtures-bundle
```

### Создание Fixture

```bash
php bin/console make:fixture ProductFixtures
```

```php
// src/DataFixtures/ProductFixtures.php
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Product;
use App\Entity\Category;
use Faker\Factory;

class ProductFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('ru_RU');

        // Создаём категории
        $categories = [];
        foreach (['Электроника', 'Одежда', 'Книги', 'Дом'] as $name) {
            $category = new Category();
            $category->setName($name);
            $manager->persist($category);
            $categories[] = $category;
        }
        $manager->flush();

        // Создаём 50 товаров
        for ($i = 0; $i < 50; $i++) {
            $product = new Product();
            $product->setName($faker->unique()->word());
            $product->setDescription($faker->paragraph(3));
            $product->setPrice($faker->randomFloat(2, 10, 1000));
            $product->setQuantity($faker->numberBetween(0, 100));
            $product->setIsActive($faker->boolean(80));
            $product->setCategory($faker->randomElement($categories));

            $manager->persist($product);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            CategoryFixtures::class,
        ];
    }
}
```

### Загрузка Fixtures

```bash
# Загрузить все фикстуры
php bin/console doctrine:fixtures:load

# Без подтверждения
php bin/console doctrine:fixtures:load --no-interaction

# Только определённые
php bin/console doctrine:fixtures:load --group=dev

# Аппенд (без очистки БД)
php bin/console doctrine:fixtures:load --append
```

### Ключевые выводы
- Fixtures — тестовые данные
- Faker для генерации данных
- `getDependencies()` — порядок загрузки
- `--group=dev` для выборочной загрузки
- `--append` без очистки БД
SYMFONY_DATA,
        ],
        [
            'title' => '8.5 Тестирование через Panther (браузерные тесты)',
            'slug' => 'symfony-8-5-panther',
            'type' => 'text',
            'sort_order' => 52,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Тестирование через Panther (браузерные тесты)

### Установка

```bash
composer require --dev symfony/panther
```

### Создание Panther-теста

```php
// tests/Functional/Panther/ProductPageTest.php
use Symfony\Component\Panther\PantherTestCase;

class ProductPageTest extends PantherTestCase
{
    public function testProductList(): void
    {
        $client = static::createPantherClient();
        $crawler = $client->request('GET', '/products');

        // Ожидаем загрузки JS
        $this->assertSelectorExists('.product-card');
        $this->assertPageTitleContains('Товары');

        // Клик по первому товару
        $crawler->filter('.product-card a')->first()->click();

        // Ждём загрузки страницы
        $this->assertSelectorExists('.product-detail');
        $this->assertSelectorTextContains('h1', 'Test Product');
    }

    public function testFormSubmission(): void
    {
        $client = static::createPantherClient();
        $crawler = $client->request('GET', '/products/new');

        // Заполняем форму через JavaScript
        $crawler->filter('#product_name')->sendKeys('New Product');
        $crawler->filter('#product_price')->sendKeys('199.99');
        $crawler->filter('#product_description')->sendKeys('Description');

        // Отправка
        $crawler->filter('button[type="submit"]')->click();

        // Ожидаем редирект
        $this->assertSelectorTextContains('.alert-success', 'Товар создан');
    }
}
```

### Ключевые выводы
- Panther — браузерные тесты с Chrome
- `createPantherClient()` — реальный браузер
- `sendKeys()` для ввода текста
- Клики, скроллы, ожидание JS
- Идеально для тестирования SPA
SYMFONY_DATA,
        ],

        // MODULE 8 QUIZ
        [
            'title' => '📝 Тест: Тестирование',
            'slug' => 'quiz-symfony-8-testing',
            'type' => 'quiz',
            'sort_order' => 53,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Тестирование Symfony',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой класс для функциональных тестов?', 'type' => 'single', 'options' => ['WebTestCase', 'KernelTestCase', 'FunctionalTestCase', 'SymfonyTestCase'], 'correct_answer' => 0, 'explanation' => 'WebTestCase — для функциональных тестов с клиентом.', 'xp' => 10],
                    ['question' => 'Как создать мок объекта?', 'type' => 'single', 'options' => ['$this->createMock()', 'new Mock()', 'mock()', 'createStub()'], 'correct_answer' => 0, 'explanation' => 'createMock() создаёт мок объекта.', 'xp' => 10],
                    ['question' => 'Как проверить успешный ответ (200)?', 'type' => 'single', 'options' => ['assertOk()', 'assertResponseIsSuccessful()', 'assertStatus(200)', 'assertSuccess()'], 'correct_answer' => 1, 'explanation' => 'assertResponseIsSuccessful() проверяет 200-299.', 'xp' => 10],
                    ['question' => 'Как загрузить фикстуры?', 'type' => 'single', 'options' => ['doctrine:fixtures:load', 'fixtures:load', 'data:fixtures', 'db:seed'], 'correct_answer' => 0, 'explanation' => 'doctrine:fixtures:load загружает фикстуры.', 'xp' => 10],
                    ['question' => 'Что такое Panther?', 'type' => 'single', 'options' => ['PHP static analyzer', 'Браузерное тестирование', 'ORM', 'Шаблонизатор'], 'correct_answer' => 1, 'explanation' => 'Panther — браузерные тесты с реальным Chrome.', 'xp' => 10],
                    ['question' => 'Как аутентифицировать пользователя в тесте?', 'type' => 'single', 'options' => ['$client->loginUser()', 'auth()->login()', '$this->login()', 'Authentication::login()'], 'correct_answer' => 0, 'explanation' => 'loginUser() аутентифицирует в тестовом клиенте.', 'xp' => 15],
                    ['question' => 'Для чего @dataProvider?', 'type' => 'single', 'options' => ['Для моков', 'Для повторения теста с разными данными', 'Для фикстур', 'Для логирования'], 'correct_answer' => 1, 'explanation' => 'DataProvider предоставляет набор данных для теста.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 9: ПРОИЗВОДИТЕЛЬНОСТЬ И ДЕПЛОЙ (5 lessons + quiz) =====================
        [
            'title' => '9.1 Оптимизация Symfony для продакшена',
            'slug' => 'symfony-9-1-performance',
            'type' => 'text',
            'sort_order' => 54,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Оптимизация Symfony для продакшена

### Кэширование конфигурации

```bash
# Очистка и создание всего кэша
php bin/console cache:clear --env=prod --no-debug

# Кэш только конфигурации
php bin/console cache:warmup --env=prod

# Важно: всегда выполняйте на production!
```

### Autoloader Optimization

```bash
# Composer classmap (значительно ускоряет)
composer dump-autoload --optimize --no-dev --classmap-authoritative

# Или
composer install --optimize-autoloader --no-dev
```

### PHP-FPM Optimization

```ini
# php.ini для продакшена
opcache.enable=1
opcache.memory_consumption=256
opcache.max_accelerated_files=20000
opcache.revalidate_freq=0
opcache.validate_timestamps=0  # Только для продакшена!
opcache.enable_cli=1

realpath_cache_size=4096K
realpath_cache_ttl=600

; Для Symfony
session.gc_probability=0       # Не чистить сессии случайно
session.gc_divisor=1000
session.gc_maxlifetime=7200
```

### Конфигурация Symfony Prod

```yaml
# config/packages/prod/framework.yaml
framework:
    # Отключаем профилировщик
    profiler: { enabled: false }

    # Оптимизация сессий
    session:
        handler_id: Symfony\Component\HttpFoundation\Session\Storage\Handler\RedisSessionHandler
        cookie_secure: auto
        cookie_httponly: true
        cookie_samesite: lax

    # Кэширование
    cache:
        app: cache.adapter.redis
```

### HTTP Cache (Reverse Proxy)

```php
// Использование HTTP кэша (Symfony Reverse Proxy)
use Symfony\Component\HttpKernel\HttpCache\HttpCache;

// public/index.php
$kernel = new Kernel($_SERVER['APP_ENV'], (bool) $_SERVER['APP_DEBUG']);
$kernel = new HttpCache($kernel, null, [
    'debug' => false,
    'default_ttl' => 0,
    'private_headers' => ['Authorization', 'Cookie'],
    'allow_reload' => false,
    'allow_revalidate' => false,
]);

// В контроллере
public function index(): Response
{
    $response = $this->render('products/index.html.twig');
    $response->setPublic();
    $response->setMaxAge(3600);  // 1 час
    $response->setSharedMaxAge(3600);

    return $response;
}
```

### Blackfire Profiling

```bash
# Установка Blackfire (профилирование)
composer require --dev blackfire/php-sdk

# Профилирование страницы
# https://blackfire.io/ — анализ производительности
```

### Ключевые выводы
- `cache:warmup` — подготовка кэша
- `composer dump-autoload --optimize` — автозагрузка
- OPcache — обязателен для продакшена
- HTTP Cache — кэширование на уровне reverse proxy
- Сессии через Redis (не файлы)
- Blackfire для профилирования
SYMFONY_DATA,
        ],
        [
            'title' => '9.2 Symfony в Docker',
            'slug' => 'symfony-9-2-docker',
            'type' => 'text',
            'sort_order' => 55,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Symfony в Docker

### Docker Compose

```yaml
# docker-compose.yaml
version: '3.8'

services:
    php:
        build:
            context: .
            dockerfile: Dockerfile
        volumes:
            - .:/var/www
            - /var/www/var/cache
        environment:
            APP_ENV: prod
            APP_SECRET: ${APP_SECRET}
            DATABASE_URL: mysql://app:password@mysql:3306/app?serverVersion=8.0
            MAILER_DSN: ${MAILER_DSN}

    nginx:
        image: nginx:alpine
        ports:
            - "80:80"
        volumes:
            - .:/var/www
            - ./docker/nginx/default.conf:/etc/nginx/conf.d/default.conf
        depends_on:
            - php

    mysql:
        image: mysql:8.0
        environment:
            MYSQL_ROOT_PASSWORD: ${MYSQL_ROOT_PASSWORD}
            MYSQL_DATABASE: app
            MYSQL_USER: app
            MYSQL_PASSWORD: ${MYSQL_PASSWORD}
        volumes:
            - mysql_data:/var/lib/mysql
        ports:
            - "3306:3306"

    redis:
        image: redis:7-alpine
        ports:
            - "6379:6379"
        volumes:
            - redis_data:/data

volumes:
    mysql_data:
    redis_data:
```

### Dockerfile

```dockerfile
# Dockerfile
FROM php:8.3-fpm-alpine

RUN apk add --no-cache \
    git \
    unzip \
    libzip-dev \
    && docker-php-ext-install \
    pdo_mysql \
    zip \
    opcache

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY . /var/www
WORKDIR /var/www

RUN composer install --optimize-autoloader --no-dev

RUN php bin/console cache:warmup --env=prod

RUN chown -R www-data:www-data var/
```

### Nginx Config

```nginx
# docker/nginx/default.conf
server {
    listen 80;
    server_name _;
    root /var/www/public;

    location / {
        try_files $uri /index.php$is_args$args;
    }

    location ~ ^/index\.php(/|$) {
        fastcgi_pass php:9000;
        fastcgi_split_path_info ^(.+\.php)(/.*)$;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_param DOCUMENT_ROOT $realpath_root;
        internal;
    }

    location ~ \.php$ {
        return 404;
    }
}
```

### Запуск

```bash
# Сборка и запуск
docker-compose up -d --build

# Миграции
docker-compose exec php php bin/console doctrine:migrations:migrate --env=prod

# Запуск воркера
docker-compose exec php php bin/console messenger:consume async --limit=3600
```

### Ключевые выводы
- PHP-FPM + Nginx — стандартная связка
- Docker compose для всех сервисов
- OPcache в Dockerfile
- `--optimize-autoloader --no-dev` для продакшена
- `cache:warmup` при сборке
SYMFONY_DATA,
        ],
        [
            'title' => '9.3 CI/CD с GitHub Actions',
            'slug' => 'symfony-9-3-cicd',
            'type' => 'text',
            'sort_order' => 56,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## CI/CD с GitHub Actions

### GitHub Actions для тестов

```yaml
# .github/workflows/ci.yml
name: CI

on:
  push:
    branches: [main, develop]
  pull_request:
    branches: [main]

jobs:
  tests:
    runs-on: ubuntu-latest

    services:
      mysql:
        image: mysql:8.0
        env:
          MYSQL_ROOT_PASSWORD: root
          MYSQL_DATABASE: symfony_test
        ports:
          - 3306:3306
        options: --health-cmd="mysqladmin ping" --health-interval=10s

      redis:
        image: redis:7-alpine
        ports:
          - 6379:6379

    steps:
      - uses: actions/checkout@v4

      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.3'
          extensions: mbstring, xml, ctype, iconv, intl, pdo_mysql, redis
          coverage: xdebug
          tools: composer:v2

      - name: Cache Composer
        uses: actions/cache@v3
        with:
          path: vendor
          key: composer-${{ hashFiles('composer.lock') }}

      - name: Install Dependencies
        run: composer install --optimize-autoloader

      - name: Setup Database
        run: |
          cp .env.test .env
          php bin/console doctrine:database:create --env=test
          php bin/console doctrine:migrations:migrate --env=test --no-interaction

      - name: Run Tests
        run: php bin/phpunit --coverage-text
        env:
          DATABASE_URL: mysql://root:root@127.0.0.1:3306/symfony_test

      - name: Run PHPStan
        run: php vendor/bin/phpstan analyse --level=8 src

      - name: Run PHP CS Fixer
        run: php vendor/bin/php-cs-fixer fix --dry-run --diff
```

### Deploy через Deployer

```bash
composer require --dev deployer/deployer
```

```php
// deploy.php
namespace Deployer;

require 'recipe/symfony.php';

set('application', 'Task Manager');
set('repository', 'git@github.com:user/task-manager.git');
set('git_tty', true);
set('keep_releases', 5);

host('production')
    ->setHostname('example.com')
    ->setRemoteUser('deploy')
    ->setPort(22)
    ->setDeployPath('/var/www/task-manager')
    ->setIdentityFile('~/.ssh/deploy_key');

// Задачи
task('build:assets', function () {
    run('cd {{release_path}} && npm ci && npm run build');
});

task('upload:env', function () {
    upload('.env.prod', '{{release_path}}/.env');
});

after('deploy:update_code', 'upload:env');
after('deploy:vendors', 'build:assets');
after('deploy:writable', 'database:migrate');

// Deploy
// dep deploy production
```

### Ключевые выводы
- GitHub Actions для CI (тесты, линтеры)
- Deployer для деплоя
- MySQL сервис в контейнере
- PHPStan + PHP-CS-Fixer для качества
- Окружения: test, staging, production
SYMFONY_DATA,
        ],
        [
            'title' => '9.4 Мониторинг: Logs, Sentry, Blackfire',
            'slug' => 'symfony-9-4-monitoring',
            'type' => 'text',
            'sort_order' => 57,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Мониторинг: Logs, Sentry, Blackfire

### Monolog

```bash
composer require symfony/monolog-bundle
```

```yaml
# config/packages/prod/monolog.yaml
monolog:
    handlers:
        main:
            type: fingers_crossed
            action_level: ERROR
            handler: nested
            buffer_size: 30
            channels: ['!event']

        nested:
            type: stream
            path: 'php://stderr'  # Docker log
            level: DEBUG

        console:
            type: console
            process_psr_3_messages: false
            channels: ['!event', '!doctrine', '!console']

        sentry:
            type: service
            id: Sentry\Monolog\Handler
            level: ERROR
```

### Sentry

```bash
composer require sentry/sentry-symfony
```

```env
SENTRY_DSN=https://xxx@xxx.ingest.sentry.io/xxxxxx
SENTRY_ENVIRONMENT=production
```

```yaml
# config/packages/sentry.yaml
sentry:
    dsn: '%env(SENTRY_DSN)%'
    options:
        environment: '%env(SENTRY_ENVIRONMENT)%'
        release: '%env(APP_RELEASE)%'
        send_default_pii: true
        max_breadcrumbs: 10

        integrations:
            - 'Sentry\Integration\IgnoreErrorsIntegration'
```

```php
// Логирование ошибок в Sentry
use function Sentry\captureException;
use function Sentry\captureMessage;

try {
    // risky operation
} catch (\Throwable $e) {
    captureException($e);
    // или captureMessage('Payment failed', Severity::error());
}
```

### Blackfire для профилирования

```bash
# Установка Blackfire
composer require --dev blackfire/php-sdk
```

```php
// Профилирование участка кода
use Blackfire\Bridge\Symfony\ProfilerMiddleware;

// Blackfire покажет:
// - SQL запросы (количество, время)
// - Twig рендеринг
// - Время в контроллере
// - Потребление памяти
// - HTTP запросы
```

### Ключевые выводы
- Monolog — логирование (fingers_crossed для прода)
- Sentry — отслеживание ошибок
- Blackfire — профилирование производительности
- `php://stderr` для Docker-логов
- `captureException()` для ручного логирования
- Все логи в структурированном формате
SYMFONY_DATA,
        ],
        [
            'title' => '9.5 Symfony на Production: чек-лист',
            'slug' => 'symfony-9-5-production-checklist',
            'type' => 'text',
            'sort_order' => 58,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Symfony на Production: чек-лист

### Подготовка к деплою

```bash
# 1. Проверить окружение
php bin/console about

# 2. Проверить production настройки
php bin/console check:requirements   # Проверка PHP-расширений
php bin/console doctrine:ensure-production-settings

# 3. Оптимизация
php bin/console cache:warmup --env=prod
composer dump-autoload --optimize --no-dev --classmap-authoritative

# 4. Миграции
php bin/console doctrine:migrations:migrate --env=prod --no-interaction
```

### Чек-лист

```
[✅] APP_ENV=prod, APP_DEBUG=0
[✅] APP_SECRET — уникальный, длинный
[✅] OPcache включён и настроен
[✅] Кэш прогрет (cache:warmup)
[✅] Composer без dev-зависимостей
[✅] Миграции применены

[✅] HTTPS включён (SSL/TLS)
[✅] .env.local — нет в Git
[✅] База данных — production (не SQLite)
[✅] Redis для сессий и кэша
[✅] Очереди — async (не sync)

[✅] Monolog настроен для прода
[✅] Sentry/Bugsnag подключён
[✅] Blackfire/Skpr для профилирования
[✅] Health check endpoint
[✅] Rate limiting (API)

[✅] Nginx PHP-FPM (не Apache)
[✅] Docker или Laravel Forge
[✅] CI/CD настроен (GitHub Actions)
[✅] Backup БД (cron)
[✅] Supervisor для воркеров
```

### Health Check

```php
#[Route('/health', name: 'health_check')]
public function healthCheck(
    EntityManagerInterface $em,
    CacheInterface $cache,
    MailerInterface $mailer = null,
): JsonResponse {
    $checks = [
        'database' => false,
        'cache' => false,
        'queue' => false,
    ];

    // Database
    try {
        $em->getConnection()->connect();
        $checks['database'] = $em->getConnection()->isConnected();
    } catch (\Throwable $e) {
        $checks['database_error'] = $e->getMessage();
    }

    // Cache
    try {
        $checks['cache'] = $cache->get('health_check', fn() => true);
    } catch (\Throwable $e) {
        $checks['cache_error'] = $e->getMessage();
    }

    $status = in_array(false, $checks, true) ? 503 : 200;

    return $this->json([
        'status' => $status === 200 ? 'healthy' : 'unhealthy',
        'checks' => $checks,
        'timestamp' => (new \DateTimeImmutable())->format(\DateTimeInterface::ATOM),
        'version' => $this->getParameter('app.version'),
    ], $status);
}
```

### Ключевые выводы
- `APP_ENV=prod` + `APP_DEBUG=0` — обязательно
- OPcache + Redis = speed
- CI/CD для автоматизации
- Health check endpoint
- Мониторинг: Sentry + логи
- Supervisor для воркеров (messenger)
- Регулярный backup БД
SYMFONY_DATA,
        ],

        // MODULE 9 QUIZ
        [
            'title' => '📝 Тест: Производительность и деплой',
            'slug' => 'quiz-symfony-9-deploy',
            'type' => 'quiz',
            'sort_order' => 59,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Производительность и деплой',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какая команда прогревает кэш?', 'type' => 'single', 'options' => ['cache:clear', 'cache:warmup', 'cache:build', 'optimize:cache'], 'correct_answer' => 1, 'explanation' => 'cache:warmup прогревает кэш для продакшена.', 'xp' => 10],
                    ['question' => 'Какое расширение PHP критично для производительности?', 'type' => 'single', 'options' => ['xdebug', 'opcache', 'xdebug+opcache', 'redis'], 'correct_answer' => 1, 'explanation' => 'OPcache кэширует скомпилированный PHP-код.', 'xp' => 10],
                    ['question' => 'Что такое health check?', 'type' => 'single', 'options' => ['Проверка здоровья сервисов', 'Медицинская страховка', 'Логин', 'Email-рассылка'], 'correct_answer' => 0, 'explanation' => 'Health check проверяет БД, кэш, очередь.', 'xp' => 10],
                    ['question' => 'Какой инструмент для отслеживания ошибок?', 'type' => 'single', 'options' => ['Blackfire', 'Sentry', 'PHPStan', 'Deployer'], 'correct_answer' => 1, 'explanation' => 'Sentry отслеживает исключения и ошибки.', 'xp' => 10],
                    ['question' => 'Что делает fingers_crossed в Monolog?', 'type' => 'single', 'options' => ['Логирует всё', 'Буферизирует до ошибки', 'Отправляет в Sentry', 'Чистит логи'], 'correct_answer' => 1, 'explanation' => 'fingers_crossed буферизирует логи и сбрасывает при ошибке.', 'xp' => 15],
                    ['question' => 'Какой веб-сервер рекомендуется для Symfony?', 'type' => 'single', 'options' => ['Apache', 'Nginx', 'Caddy', 'Все поддерживаются'], 'correct_answer' => 1, 'explanation' => 'Nginx + PHP-FPM — стандартная рекомендация.', 'xp' => 10],
                    ['question' => 'Что делает `--classmap-authoritative`?', 'type' => 'single', 'options' => ['Создаёт карту классов', 'Отключает автозагрузку', 'Быстрая автозагрузка без проверки', 'Чистит вендоры'], 'correct_answer' => 2, 'explanation' => 'Classmap authoritative не проверяет существование файла — быстрее.', 'xp' => 15],
                    ['question' => 'Какой флаг у composer для прода?', 'type' => 'single', 'options' => ['--prod', '--no-dev', '--production', '--optimize'], 'correct_answer' => 1, 'explanation' => 'composer install --no-dev не устанавливает dev-зависимости.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 10: ФИНАЛЬНЫЙ ПРОЕКТ — TASK MANAGER (6 lessons + final quiz) =====================
        [
            'title' => '10.1 Проектируем архитектуру Task Manager',
            'slug' => 'symfony-10-1-architecture',
            'type' => 'text',
            'sort_order' => 60,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Проектируем архитектуру Task Manager

### Обзор проекта

Task Manager — полноценное веб-приложение для управления задачами:

- Пользователи: регистрация, профили, роли
- Проекты: CRUD, участники, статусы
- Задачи: CRUD, приоритеты, дедлайны, статусы
- Комментарии: к задачам
- Уведомления: email, in-app, Telegram
- API: REST + JWT
- Тесты: Unit + Functional
- Деплой: Docker + GitHub Actions

### Сущности

```
User (id, email, password, roles, fullName, avatar)
 ├── Project (id, title, description, status, owner)
 │    ├── Task (id, title, description, status, priority, deadline, project)
 │    │    └── Comment (id, body, author, task)
 │    └── ProjectMember (user, project, role)
 └── Notification (id, type, message, user, isRead)
```

### Маршруты

```
# Web
GET  /                    — Главная
GET  /projects            — Список проектов
POST /projects            — Создать проект
GET  /projects/{id}       — Просмотр проекта
PUT  /projects/{id}       — Обновить проект
GET  /projects/{id}/tasks — Задачи проекта

# API
POST /api/login           — JWT логин
GET  /api/projects        — API проектов
POST /api/tasks           — Создать задачу через API
GET  /api/tasks/{id}      — Получить задачу
```

### Ключевые выводы
- Task Manager — CRUD + авторизация + уведомления
- 6 сущностей: User, Project, Task, Comment, ProjectMember, Notification
- Web + API интерфейсы
- Docker + CI/CD
- Покрытие тестами
SYMFONY_DATA,
        ],
        [
            'title' => '10.2 Создаём сущности и связи',
            'slug' => 'symfony-10-2-entities',
            'type' => 'text',
            'sort_order' => 61,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Создаём сущности и связи

### Project Entity

```php
// src/Entity/Project.php
#[ORM\Entity(repositoryClass: ProjectRepository::class)]
class Project
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $title;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: Types::STRING, length: 20, enumType: ProjectStatus::class)]
    private ProjectStatus $status = ProjectStatus::ACTIVE;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    private User $owner;

    #[ORM\OneToMany(targetEntity: Task::class, mappedBy: 'project', cascade: ['remove'])]
    private Collection $tasks;

    #[ORM\OneToMany(targetEntity: ProjectMember::class, mappedBy: 'project', cascade: ['remove'])]
    private Collection $members;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    public function __construct()
    {
        $this->tasks = new ArrayCollection();
        $this->members = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function setTitle(string $title): self { $this->title = $title; return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): self { $this->description = $description; return $this; }
    public function getOwner(): User { return $this->owner; }
    public function setOwner(User $owner): self { $this->owner = $owner; return $this; }
    public function getTasks(): Collection { return $this->tasks; }
    public function getMembers(): Collection { return $this->members; }
}
```

### Task Entity

```php
// src/Entity/Task.php
#[ORM\Entity(repositoryClass: TaskRepository::class)]
class Task
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $title;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: Types::STRING, length: 20, enumType: TaskStatus::class)]
    private TaskStatus $status = TaskStatus::TODO;

    #[ORM\Column(type: Types::STRING, length: 10, enumType: TaskPriority::class)]
    private TaskPriority $priority = TaskPriority::MEDIUM;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $deadline = null;

    #[ORM\ManyToOne(targetEntity: Project::class, inversedBy: 'tasks')]
    #[ORM\JoinColumn(nullable: false)]
    private Project $project;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    private User $assignee;

    #[ORM\OneToMany(targetEntity: Comment::class, mappedBy: 'task', cascade: ['remove'])]
    private Collection $comments;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->comments = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
    }
}
```

### Enums (PHP 8.1+)

```php
// src/Enum/ProjectStatus.php
enum ProjectStatus: string
{
    case ACTIVE = 'active';
    case ARCHIVED = 'archived';
    case COMPLETED = 'completed';
}

// src/Enum/TaskStatus.php
enum TaskStatus: string
{
    case TODO = 'todo';
    case IN_PROGRESS = 'in_progress';
    case REVIEW = 'review';
    case DONE = 'done';
}

// src/Enum/TaskPriority.php
enum TaskPriority: string
{
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';
    case URGENT = 'urgent';
}
```

### Ключевые выводы
- 6 сущностей с правильными связями
- PHP 8.1 Enums для статусов
- `ArrayCollection` для Collections
- `cascade: ['remove']` для каскадного удаления
- `DateTimeImmutable` для безопасности
SYMFONY_DATA,
        ],
        [
            'title' => '10.3 Реализуем CRUD и авторизацию',
            'slug' => 'symfony-10-3-crud',
            'type' => 'text',
            'sort_order' => 62,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Реализуем CRUD и авторизацию

### ProjectController

```php
// src/Controller/ProjectController.php
#[Route('/projects')]
class ProjectController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    #[Route('', name: 'project_index')]
    public function index(ProjectRepository $repo): Response
    {
        $projects = $repo->findByOwnerOrMember($this->getUser());

        return $this->render('project/index.html.twig', [
            'projects' => $projects,
        ]);
    }

    #[Route('/new', name: 'project_new')]
    public function new(Request $request): Response
    {
        $project = new Project();
        $form = $this->createForm(ProjectType::class, $project);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $project->setOwner($this->getUser());
            $this->em->persist($project);
            $this->em->flush();

            $this->addFlash('success', 'Проект создан!');
            return $this->redirectToRoute('project_show', ['id' => $project->getId()]);
        }

        return $this->render('project/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'project_show')]
    public function show(Project $project, TaskRepository $taskRepo): Response
    {
        $this->denyAccessUnlessGranted(ProjectVoter::VIEW, $project);

        return $this->render('project/show.html.twig', [
            'project' => $project,
            'tasks' => $taskRepo->findByProject($project),
        ]);
    }

    #[Route('/{id}/edit', name: 'project_edit')]
    public function edit(Request $request, Project $project): Response
    {
        $this->denyAccessUnlessGranted(ProjectVoter::EDIT, $project);

        $form = $this->createForm(ProjectType::class, $project);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->flush();
            $this->addFlash('success', 'Проект обновлён!');
            return $this->redirectToRoute('project_show', ['id' => $project->getId()]);
        }

        return $this->render('project/edit.html.twig', [
            'form' => $form,
            'project' => $project,
        ]);
    }

    #[Route('/{id}/delete', name: 'project_delete', methods: ['POST'])]
    public function delete(Request $request, Project $project): Response
    {
        $this->denyAccessUnlessGranted(ProjectVoter::DELETE, $project);

        if ($this->isCsrfTokenValid('delete'.$project->getId(), $request->request->get('_token'))) {
            $this->em->remove($project);
            $this->em->flush();
            $this->addFlash('success', 'Проект удалён.');
        }

        return $this->redirectToRoute('project_index');
    }
}
```

### ProjectVoter

```php
// src/Security/ProjectVoter.php
class ProjectVoter extends Voter
{
    protected function supports(string $attribute, mixed $subject): bool
    {
        return $subject instanceof Project;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();
        if (!$user instanceof User) return false;

        // Админ всегда может всё
        if (in_array('ROLE_ADMIN', $user->getRoles())) return true;

        /** @var Project $project */
        $project = $subject;

        return match ($attribute) {
            ProjectVoter::VIEW => $this->canView($project, $user),
            ProjectVoter::EDIT => $this->canEdit($project, $user),
            ProjectVoter::DELETE => $this->canDelete($project, $user),
            default => false,
        };
    }

    private function canView(Project $project, User $user): bool
    {
        return $project->getOwner() === $user
            || $project->getMembers()->exists(fn($k, $m) => $m->getUser() === $user);
    }

    private function canEdit(Project $project, User $user): bool
    {
        return $project->getOwner() === $user;
    }

    private function canDelete(Project $project, User $user): bool
    {
        return $project->getOwner() === $user;
    }
}
```

### Ключевые выводы
- CRUD с использованием AbstractController
- Voter для авторизации
- CSRF-защита для DELETE
- Flash messages для обратной связи
- `denyAccessUnlessGranted()` для безопасности
SYMFONY_DATA,
        ],
        [
            'title' => '10.4 REST API для Task Manager',
            'slug' => 'symfony-10-4-rest-api',
            'type' => 'text',
            'sort_order' => 63,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## REST API для Task Manager

### API Resource

```php
// src/Entity/Task.php (API часть)
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\ApiFilter;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['task:list']],
            security: 'is_granted("ROLE_USER")',
        ),
        new Get(
            normalizationContext: ['groups' => ['task:read']],
            security: 'is_granted("ROLE_USER") and object.getProject().getOwner() == user or object.getAssignee() == user',
        ),
        new Post(
            denormalizationContext: ['groups' => ['task:write']],
            security: 'is_granted("ROLE_USER")',
            validationContext: ['groups' => ['Default', 'task:create']],
        ),
        new Put(
            denormalizationContext: ['groups' => ['task:write']],
            security: 'is_granted("ROLE_USER") and object.getProject().getOwner() == user',
        ),
        new Delete(
            security: 'is_granted("ROLE_ADMIN") or object.getProject().getOwner() == user',
        ),
    ],
    paginationItemsPerPage: 20,
)]
#[ApiFilter(SearchFilter::class, properties: ['title' => 'partial', 'status' => 'exact'])]
#[ApiFilter(OrderFilter::class, properties: ['createdAt', 'priority', 'deadline'])]
class Task
{
    #[Groups(['task:list', 'task:read'])]
    private ?int $id = null;

    #[Groups(['task:list', 'task:read', 'task:write'])]
    private string $title;

    #[Groups(['task:read', 'task:write'])]
    private ?string $description = null;

    #[Groups(['task:list', 'task:read', 'task:write'])]
    private TaskStatus $status = TaskStatus::TODO;

    #[Groups(['task:list', 'task:read', 'task:write'])]
    private TaskPriority $priority = TaskPriority::MEDIUM;

    #[Groups(['task:read', 'task:write'])]
    private ?\DateTimeImmutable $deadline = null;

    #[Groups(['task:read'])]
    private \DateTimeImmutable $createdAt;

    #[Groups(['task:read'])]
    private User $assignee;

    #[Groups(['task:read'])]
    private Project $project;
}
```

### API Клиент (JavaScript)

```javascript
// api.js
const API_URL = 'http://localhost:8000/api';
let token = localStorage.getItem('jwt_token');

async function api(path, options = {}) {
    const response = await fetch(`${API_URL}${path}`, {
        headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${token}`,
            ...options.headers,
        },
        ...options,
    });

    if (!response.ok) {
        if (response.status === 401) {
            // Refresh token
            const refresh = await api('/token/refresh', {
                method: 'POST',
                body: JSON.stringify({ refresh_token: localStorage.getItem('refresh_token') }),
            });
            token = refresh.token;
            localStorage.setItem('jwt_token', token);
            return api(path, options);
        }
        throw new Error(`API Error: ${response.status}`);
    }

    return response.json();
}

// Использование
async function loadTasks() {
    const tasks = await api('/tasks?status=todo&order[priority]=desc');
    renderTasks(tasks['hydra:member']);
}

async function createTask(task) {
    return api('/tasks', {
        method: 'POST',
        body: JSON.stringify(task),
    });
}
```

### Ключевые выводы
- API Platform для REST API
- Groups: list, read, write
- Security expression для доступа
- JWT аутентификация
- JavaScript клиент с refresh token
- Пагинация и фильтры
SYMFONY_DATA,
        ],
        [
            'title' => '10.5 Асинхронные уведомления (Messenger + Mailer)',
            'slug' => 'symfony-10-5-notifications',
            'type' => 'text',
            'sort_order' => 64,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Асинхронные уведомления (Messenger + Mailer)

### Message

```php
// src/Message/TaskAssignedNotification.php
class TaskAssignedNotification
{
    public function __construct(
        private int $taskId,
        private int $assigneeId,
        private string $assignedBy,
    ) {}

    public function getTaskId(): int { return $this->taskId; }
    public function getAssigneeId(): int { return $this->assigneeId; }
    public function getAssignedBy(): string { return $this->assignedBy; }
}
```

### Handler

```php
// src/MessageHandler/TaskAssignedNotificationHandler.php
class TaskAssignedNotificationHandler implements MessageHandlerInterface
{
    public function __construct(
        private TaskRepository $taskRepo,
        private UserRepository $userRepo,
        private MailerInterface $mailer,
        private NotificationService $notificationService,
        private LoggerInterface $logger,
    ) {}

    public function __invoke(TaskAssignedNotification $message): void
    {
        $task = $this->taskRepo->find($message->getTaskId());
        $assignee = $this->userRepo->find($message->getAssigneeId());

        if (!$task || !$assignee) {
            $this->logger->warning('Task or user not found', [
                'task_id' => $message->getTaskId(),
                'user_id' => $message->getAssigneeId(),
            ]);
            return;
        }

        // 1. Email уведомление
        try {
            $email = (new TemplatedEmail())
                ->from('noreply@taskmanager.com')
                ->to($assignee->getEmail())
                ->subject('Новая задача: ' . $task->getTitle())
                ->htmlTemplate('emails/task_assigned.html.twig')
                ->context([
                    'task' => $task,
                    'project' => $task->getProject(),
                    'assignedBy' => $message->getAssignedBy(),
                ]);
            $this->mailer->send($email);
        } catch (TransportExceptionInterface $e) {
            $this->logger->error('Email failed', ['error' => $e->getMessage()]);
        }

        // 2. In-app notification
        $this->notificationService->create(
            $assignee,
            'Вам назначена задача: ' . $task->getTitle(),
            'task_assigned',
            ['task_id' => $task->getId()]
        );
    }
}
```

### Dispatch в контроллере

```php
// В TaskController при создании задачи
public function create(Request $request): Response
{
    // ... создание задачи

    $this->bus->dispatch(new TaskAssignedNotification(
        taskId: $task->getId(),
        assigneeId: $task->getAssignee()->getId(),
        assignedBy: $this->getUser()->getFullName(),
    ));

    $this->addFlash('success', 'Задача создана. Уведомление отправлено.');
}
```

### Ключевые выводы
- Асинхронные уведомления через Messenger
- Email + in-app уведомления
- Обработка ошибок отправки
- Логирование для отладки
- Не блокирует пользовательский запрос
SYMFONY_DATA,
        ],
        [
            'title' => '10.6 Деплой и заключение',
            'slug' => 'symfony-10-6-deploy-conclusion',
            'type' => 'text',
            'sort_order' => 65,
            'is_free' => false,
            'content' => <<<'SYMFONY_DATA'
## Деплой и заключение

### Docker Compose for Production

```yaml
# docker-compose.prod.yml
version: '3.8'

services:
  app:
    build:
      context: .
      dockerfile: Dockerfile.prod
    environment:
      APP_ENV: prod
      APP_SECRET: ${APP_SECRET}
      DATABASE_URL: mysql://app:${DB_PASSWORD}@mysql:3306/app
      REDIS_URL: redis://redis:6379
      MESSENGER_TRANSPORT_DSN: doctrine://default
    depends_on:
      - mysql
      - redis

  worker:
    build:
      context: .
      dockerfile: Dockerfile.prod
    command: php bin/console messenger:consume async --time-limit=3600 -vv
    environment:
      APP_ENV: prod
      APP_SECRET: ${APP_SECRET}
      DATABASE_URL: mysql://app:${DB_PASSWORD}@mysql:3306/app
      REDIS_URL: redis://redis:6379
    depends_on:
      - mysql
      - redis

  nginx:
    image: nginx:alpine
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - ./docker/nginx/default.conf:/etc/nginx/conf.d/default.conf
      - ./public:/var/www/public
    depends_on:
      - app

  mysql:
    image: mysql:8.0
    environment:
      MYSQL_ROOT_PASSWORD: ${MYSQL_ROOT_PASSWORD}
      MYSQL_DATABASE: app
      MYSQL_USER: app
      MYSQL_PASSWORD: ${DB_PASSWORD}
    volumes:
      - mysql_data:/var/lib/mysql

  redis:
    image: redis:7-alpine
    volumes:
      - redis_data:/data

volumes:
  mysql_data:
  redis_data:
```

### Финальный деплой

```bash
# 1. Подготовка
git checkout main
git pull

# 2. Сборка
docker-compose -f docker-compose.prod.yml build

# 3. Запуск
docker-compose -f docker-compose.prod.yml up -d

# 4. Миграции
docker-compose -f docker-compose.prod.yml exec app php bin/console doctrine:migrations:migrate --no-interaction

# 5. Проверка
curl http://localhost/health
# {"status":"healthy","checks":{"database":true,"cache":true,"queue":true}}
```

### Заключение курса

🎉 **Поздравляю! Вы прошли полный курс Symfony 7!**

### Что вы узнали

- Symfony Framework: Routing, Controllers, Twig, Forms, Validation
- Doctrine ORM: Entities, Migrations, Relations, QueryBuilder, DQL
- Security: Authentication, Authorization, Voters, JWT
- API Platform: REST, GraphQL, OpenAPI
- Messenger: Queues, Async processing
- Mailer: HTML emails, templates, queues
- Testing: PHPUnit, WebTestCase, Panther
- Performance: Cache, OPcache, HTTP Cache
- Deployment: Docker, CI/CD, Monitoring

### Следующие шаги

1. **Создайте свой проект** — примените знания на практике
2. **Изучите Symfony UX** — Hotwire, Turbo, Stimulus
3. **Прочитайте книгу** — "Symfony: The Fast Track" (официальная документация)
4. **Участвуйте в Open Source** — Symfony на GitHub
5. **Получите сертификат** — Symfony Certification
6. **Посетите SymfonyCon** — международная конференция

### Ресурсы

- 📚 Документация: https://symfony.com/doc/current
- 🎓 SymfonyCasts: https://symfonycasts.com
- 💬 Symfony Discord: https://discord.gg/symfony
- 🐦 Twitter: @symfony
- 📦 Packagist: https://packagist.org

---

> "Symfony — это не просто фреймворк. Это философия качественной разработки."  
> — Фабьен Потенсье, создатель Symfony
SYMFONY_DATA,
        ],

        // FINAL MODULE 10 QUIZ
        [
            'title' => '📝 Финальный тест: Symfony Master',
            'slug' => 'quiz-symfony-final',
            'type' => 'quiz',
            'sort_order' => 66,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Финальный тест: Symfony Master',
                'passing_score' => 80,
                'questions' => [
                    ['question' => 'Какой паттерн лежит в основе Symfony?', 'type' => 'single', 'options' => ['MVC', 'MVVM', 'Event-Driven', 'Microservices'], 'correct_answer' => 0, 'explanation' => 'Symfony построен на паттерне Model-View-Controller.', 'xp' => 5],
                    ['question' => 'Что такое Dependency Injection Container?', 'type' => 'single', 'options' => ['Хранилище данных', 'Менеджер сервисов и зависимостей', 'База данных', 'Кэш'], 'correct_answer' => 1, 'explanation' => 'DI Container управляет сервисами и Dependency Injection.', 'xp' => 10],
                    ['question' => 'Какой компонент отвечает за обработку HTTP запросов?', 'type' => 'single', 'options' => ['HttpKernel', 'Routing', 'EventDispatcher', 'Security'], 'correct_answer' => 0, 'explanation' => 'HttpKernel — ядро, обрабатывающее Request → Response.', 'xp' => 10],
                    ['question' => 'Какой ORM используется в Symfony по умолчанию?', 'type' => 'single', 'options' => ['Eloquent', 'Doctrine', 'Propel', 'RedBean'], 'correct_answer' => 1, 'explanation' => 'Doctrine ORM — стандартный ORM Symfony.', 'xp' => 10],
                    ['question' => 'Что такое API Platform?', 'type' => 'single', 'options' => ['Хостинг', 'REST + GraphQL фреймворк', 'База данных', 'ORM'], 'correct_answer' => 1, 'explanation' => 'API Platform — фреймворк для создания REST/GraphQL API.', 'xp' => 10],
                    ['question' => 'Какой бандл для JWT аутентификации?', 'type' => 'single', 'options' => ['LexikJWTAuthenticationBundle', 'JWTBundle', 'JWTAuth', 'SymfonyJWT'], 'correct_answer' => 0, 'explanation' => 'LexikJWTAuthenticationBundle — стандартный бандл для JWT.', 'xp' => 10],
                    ['question' => 'Какая команда для миграций Doctrine?', 'type' => 'single', 'options' => ['doctrine:migrations:diff', 'make:migration', 'migrate:generate', 'doctrine:generate'], 'correct_answer' => 0, 'explanation' => 'doctrine:migrations:diff генерирует миграцию по изменениям сущностей.', 'xp' => 10],
                    ['question' => 'Что такое Messenger?', 'type' => 'single', 'options' => ['ORM', 'Система очередей и сообщений', 'Шаблонизатор', 'Форма'], 'correct_answer' => 1, 'explanation' => 'Messenger — компонент для асинхронной обработки через очереди.', 'xp' => 10],
                    ['question' => 'Какой тег для маршрутов в Symfony?', 'type' => 'single', 'options' => ['#[Route]', '/* @Route */', '#route', '#[Mapping]'], 'correct_answer' => 0, 'explanation' => 'Атрибут #[Route] — современный способ задания маршрутов.', 'xp' => 5],
                    ['question' => 'Какой инструмент для браузерного тестирования?', 'type' => 'single', 'options' => ['Panther', 'PHPUnit', 'Cypress', 'Selenium'], 'correct_answer' => 0, 'explanation' => 'Symfony Panther для браузерных тестов с Chrome.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
    ],
];
