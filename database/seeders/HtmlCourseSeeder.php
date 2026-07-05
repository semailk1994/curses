<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HtmlCourseSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::updateOrCreate(['slug' => 'html-ot-nulya-do-pro'], [
            'instructor_id' => 2,
            'category_id' => 4,
            'title' => 'HTML: Фундаментальный курс веб-разработки',
            'slug' => 'html-ot-nulya-do-pro',
            'description' => 'Полное погружение в HTML5: от истории веба и протокола HTTP до семантической вёрстки, доступности, форм, мультимедиа и современных Web API. 8 модулей, 28 уроков с практикой.',
            'level' => 'beginner',
            'language' => 'ru',
            'price' => '0.00',
            'subscription_required' => true,
            'featured' => true,
            'status' => 'published',
            'requirements' => ["Базовые навыки работы с ПК","Текстовый редактор (VS Code)","Браузер (Chrome\\\/ Firefox)"],
            'what_you_will_learn' => ["Понимать архитектуру веба и протокол HTTP","Создавать семантическую HTML5-разметку","Проектировать доступные интерфейсы (A11Y, WCAG)","Работать с формами и валидацией","Встраивать мультимедиа: изображения, видео, аудио","Использовать Canvas, Web Storage API","Оптимизировать SEO через мета-теги и Open Graph"],
            'target_audience' => ["Начинающие веб-разработчики","Студенты IT-специальностей","UI\\\/UX дизайнеры"],
            'published_at' => now(),
        ]);

        $course->technologies()->sync(Technology::whereIn('slug', ['html-css'])->pluck('id'));

        $lessons = [];

        $lessons[] = [
            'title' => '1.1 История интернета и архитектура веба',
            'slug' => 'html-m1-l1',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'CONTENT'
# История интернета и архитектура веба

## Теоретическая часть

**Интернет** — это глобальная компьютерная сеть, объединяющая миллионы устройств по всему миру. В основе интернета лежит стек протоколов TCP/IP, который обеспечивает надёжную передачу данных между узлами сети. Каждый компьютер в сети имеет уникальный IP-адрес, а доменные имена (например, google.com) служат человекопонятными псевдонимами для этих адресов.

**Всемирная паутина (World Wide Web)** — это распределённая система, предоставляющая доступ к связанным между собой документам и другим ресурсам, расположенным на различных серверах. WWW была изобретена сэром Тимом Бернерсом-Ли в 1989 году в ЦЕРНе (Европейская организация по ядерным исследованиям).

**Ключевые вехи развития:**
- **1969** — ARPANET: первая сеть с коммутацией пакетов, предшественница интернета
- **1983** — Переход на протокол TCP/IP, ставший стандартом
- **1989** — Тим Бернерс-Ли предлагает концепцию WWW
- **1991** — Первый в мире веб-сайт info.cern.ch
- **1993** — Mosaic: первый графический браузер, положивший начало массовому использованию веба
- **1994** — Основан W3C (World Wide Web Consortium) для стандартизации веб-технологий
- **1995** — Появление JavaScript и динамических веб-страниц
- **2008** — Первая спецификация HTML5
- **2014** — HTML5 становится официальным стандартом

**Архитектура клиент-сервер** — фундаментальная модель веба. Браузер (клиент) отправляет HTTP-запрос на сервер, сервер обрабатывает запрос и возвращает HTTP-ответ с запрошенным ресурсом (HTML-страницей, изображением, JSON-данными и т.д.).

```
Клиент (браузер)                  Сервер
      |                              |
      | ----- HTTP-запрос (GET) ---->|
      |                              |-- Обработка запроса
      |                              |-- Формирование ответа
      |<---- HTTP-ответ (HTML) ------|
      |                              |
      |-- Парсинг HTML
      |-- Загрузка CSS, JS, изображений
      |-- Рендеринг страницы
```

**Протокол HTTP (HyperText Transfer Protocol)** — это протокол прикладного уровня, работающий поверх TCP. Каждое HTTP-сообщение состоит из стартовой строки, заголовков и тела сообщения.

**Основные HTTP-методы:**
- **GET** — запрос ресурса (без тела, параметры в URL)
- **POST** — отправка данных на сервер (данные в теле запроса)
- **PUT** — полная замена ресурса
- **PATCH** — частичное обновление ресурса
- **DELETE** — удаление ресурса

**Коды состояния HTTP:**
- **1xx** — информационные (101 Switching Protocols)
- **2xx** — успех (200 OK, 201 Created, 204 No Content)
- **3xx** — перенаправление (301 Moved Permanently, 304 Not Modified)
- **4xx** — ошибка клиента (400 Bad Request, 404 Not Found, 403 Forbidden)
- **5xx** — ошибка сервера (500 Internal Server Error, 502 Bad Gateway)

## Пример кода

Вот минимальная HTML-страница, которую вы можете создать прямо сейчас:

```html
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Моя первая веб-страница</title>
</head>
<body>
    <h1>Добро пожаловать в веб!</h1>
    <p>Эта страница — результат работы HTTP-сервера.</p>
    <p>Сегодня: <time datetime="2024-01-15">15 января 2024</time></p>
</body>
</html>
```

## Практические задания
1. Откройте Chrome DevTools (F12) → вкладка Network и изучите все HTTP-запросы при загрузке любого сайта
2. Создайте файл index.html с базовой структурой, откройте в браузере
3. Найдите в DevTools вкладку Console и выполните: `console.log('Hello, Web!')`
4. Определите, какие HTTP-методы используются при отправке формы на любом сайте

## Резюме
Интернет — глобальная сеть компьютеров, веб — служба поверх неё. Архитектура клиент-сервер и протокол HTTP — основа всего веба. При разработке важно понимать, как браузер и сервер обмениваются данными, какие бывают HTTP-методы и коды состояния. HTML — это язык разметки, который браузер интерпретирует для отображения контента.
CONTENT
        ];

        $lessons[] = [
            'title' => '1.2 Как работают браузеры: рендеринг страниц',
            'slug' => 'html-m1-l2',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Как работают браузеры: рендеринг страниц

## Теоретическая часть

Современный браузер — сложная программа, состоящая из нескольких взаимодействующих компонентов. Понимание того, как браузер обрабатывает HTML, CSS и JavaScript, необходимо для создания быстрых и отзывчивых веб-страниц.

**Архитектура браузера:**
1. **Пользовательский интерфейс** — адресная строка, кнопки навигации, вкладки, меню
2. **Движок браузера** — координирует взаимодействие между UI и render engine
3. **Render Engine** — отвечает за отрисовку HTML и CSS. В Chrome используется Blink, в Firefox — Gecko, в Safari — WebKit
4. **Сетевой модуль** — выполняет HTTP-запросы по протоколам HTTP, HTTPS, FTP
5. **JavaScript-движок** — интерпретирует и выполняет JS. В Chrome — V8, в Firefox — SpiderMonkey
6. **Хранилище данных** — управляет cookies, localStorage, IndexedDB

**Критический путь рендеринга (Critical Rendering Path):**
```
HTML  ----парсинг----> DOM Tree
                             \
CSS   ----парсинг----> CSSOM Tree ----> Render Tree ----> Layout ----> Paint
```

**Подробный процесс:**
1. **Загрузка HTML** — браузер получает HTML-документ от сервера
2. **Парсинг HTML** — построение DOM (Document Object Model) — древовидной структуры, где каждый HTML-элемент становится узлом
3. **Парсинг CSS** — построение CSSOM (CSS Object Model) — аналогичного дерева для стилей
4. **Render Tree** — объединение DOM и CSSOM: остаются только видимые элементы с их стилями
5. **Layout (Reflow)** — вычисление точных позиций и размеров каждого видимого элемента
6. **Paint (Rasterization)** — преобразование Render Tree в пиксели на экране

**Важно:** JavaScript блокирует парсинг HTML (по умолчанию). Атрибуты `defer` и `async` меняют это поведение:
- `<script src="app.js" defer>` — загружается параллельно с HTML, выполняется после полного парсинга
- `<script src="app.js" async>` — загружается параллельно, выполняется сразу после загрузки

## Пример кода
```html
<!DOCTYPE html>
<html>
<head>
    <title>Critical Rendering Path Demo</title>
    <style>
        /* CSSOM строится здесь */
        body { font-family: system-ui; color: #333; }
        .card { background: #f0f0f0; padding: 20px; border-radius: 8px; }
    </style>
</head>
<body>
    <div id="app" class="card">
        <h1>Как работает рендеринг</h1>
        <p>Этот текст сначала превращается в DOM-узел.</p>
    </div>
    <!-- defer не блокирует парсинг -->
    <script defer>
        console.log('DOM готов:', document.querySelector('#app').children.length);
        console.log('Всего элементов:', document.querySelectorAll('*').length);
    </script>
</body>
</html>
```

## Практические задания
1. Откройте Chrome DevTools → Elements и изучите DOM-дерево любой страницы
2. В консоли выполните: `document.querySelectorAll('*').length` — сколько элементов?
3. Перейдите на вкладку Performance, нажмите Record, перезагрузите страницу — изучите CRP
4. Сравните время загрузки с defer и без него

## Резюме
Браузер преобразует HTML в DOM-дерево, CSS — в CSSOM, затем строит Render Tree, выполняет Layout и Paint. Этот процесс называется Critical Rendering Path. JavaScript по умолчанию блокирует парсинг HTML, поэтому для скриптов рекомендуется использовать defer или async. Понимание CRP помогает оптимизировать время загрузки страницы.
CONTENT
        ];

        $lessons[] = [
            'title' => '1.3 Структура HTML-документа и DOCTYPE',
            'slug' => 'html-m1-l3',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Структура HTML-документа и DOCTYPE

## Теоретическая часть

**DOCTYPE (Document Type Declaration)** — это инструкция, сообщающая браузеру, какую версию HTML использует документ. Для HTML5 используется простое объявление: `<!DOCTYPE html>`.

Если DOCTYPE отсутствует, браузер переходит в **quirks mode** (режим совместимости), при котором он имитирует поведение старых браузеров (IE5). Это приводит к непредсказуемому отображению страницы. При наличии корректного DOCTYPE браузер работает в **standards mode**.

**Базовая структура HTML-документа:**
- `<html lang="ru">` — корневой элемент с указанием языка документа
- `<head>` — метаданные документа (не отображаются на странице)
- `<body>` — видимое содержимое страницы

**Обязательные элементы `<head>`:**
- `<meta charset="UTF-8">` — кодировка символов (без неё кириллица отображается кракозябрами)
- `<meta name="viewport" content="width=device-width, initial-scale=1.0">` — адаптивность для мобильных устройств
- `<title>Заголовок страницы</title>` — отображается во вкладке браузера, важен для SEO

**Дополнительные мета-теги:**
- `<meta name="description" content="Описание страницы">` — сниппет в результатах поиска
- `<meta name="keywords" content="ключевые, слова">` — не используется поисковиками, но legacy
- `<meta name="robots" content="index, follow">` — управление индексацией
- `<link rel="canonical" href="https://example.com/page">` — канонический URL

## Пример кода
```html
<!DOCTYPE html>
<!-- Без DOCTYPE браузер включит quirks mode -->
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Учебный курс по HTML: структура документа и DOCTYPE">
    <meta name="robots" content="index, follow">
    <title>Структура HTML документа | DevAcademy</title>
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
</head>
<body>
    <header>
        <h1>Добро пожаловать на курс HTML!</h1>
        <nav aria-label="Главная навигация">
            <ul>
                <li><a href="/">Главная</a></li>
                <li><a href="/lessons">Уроки</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <article>
            <h2>Зачем нужен DOCTYPE?</h2>
            <p>DOCTYPE сообщает браузеру версию HTML и режим отображения.</p>
        </article>
    </main>
    <footer>
        <p>&copy; 2024 DevAcademy. Все права защищены.</p>
    </footer>
</body>
</html>
```

## Edge Cases
- **XHTML** требует строгий DOCTYPE: `<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">`
- В HTML5 DOCTYPE нечувствителен к регистру: `<!doctype html>` тоже работает
- Атрибут `lang` важен для скринридеров и поисковиков

## Практические задания
1. Создайте HTML-документ со всеми обязательными мета-тегами
2. Проверьте валидность через https://validator.w3.org/
3. Удалите DOCTYPE и посмотрите, как изменится отображение в DevTools → Computed
4. Добавьте Open Graph мета-теги для соцсетей

## Резюме
Правильная структура документа — основа веб-разработки. DOCTYPE определяет режим отображения (standards vs quirks). Head содержит метаданные, body — контент. Всегда указывайте кодировку charset, viewport для адаптивности и language для доступности.
CONTENT
        ];

        $lessons[] = [
            'title' => '3.3 Списки: ul, ol, dl и вложенные структуры',
            'slug' => 'html-m3-l3',
            'type' => 'text',
            'sort_order' => 3,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Списки: ul, ol, dl и вложенные структуры

## Теоретическая часть

HTML предоставляет три типа списков для разных целей. **ul (Unordered List)** — маркированный список для неупорядоченных групп элементов. **ol (Ordered List)** — нумерованный список для последовательностей. **dl (Description List)** — список описаний, состоящий из пар термин (dt) и определение (dd).

**Атрибуты ol:**
- `type="1"` — арабские цифры (по умолчанию)
- `type="A"` — прописные латинские буквы
- `type="a"` — строчные латинские буквы
- `type="I"` — римские цифры (прописные)
- `type="i"` — римские цифры (строчные)
- `start="5"` — начальное значение
- `reversed` — обратный порядок

Списки можно вкладывать друг в друга для создания многоуровневых структур — например, меню навигации или оглавления.

## Пример кода
```html
<!-- Маркированный список -->
<ul>
  <li>HTML — структура</li>
  <li>CSS — стили</li>
  <li>JavaScript — поведение</li>
</ul>

<!-- Нумерованный список с римскими цифрами -->
<ol type="I" start="3">
  <li>Изучить теорию</li>
  <li>Написать код</li>
  <li>Протестировать</li>
</ol>

<!-- Список описаний -->
<dl>
  <dt>HTML</dt>
  <dd>HyperText Markup Language — язык разметки</dd>
  <dt>CSS</dt>
  <dd>Cascading Style Sheets — каскадные таблицы стилей</dd>
</dl>
```

## Практические задания
1. Создайте комбинированное меню с вложенными ul
2. Используйте ol с атрибутами type="A" и start
3. Составьте глоссарий из 5 терминов через dl

## Резюме
ul для неупорядоченных, ol для упорядоченных, dl для пар термин-определение. Вложенные списки создают многоуровневые структуры.
CONTENT
        ];

        $lessons[] = [
            'title' => '📝 Тест: Текст и гипертекст',
            'slug' => 'quiz-html-m3',
            'type' => 'quiz',
            'sort_order' => 4,
            'is_free' => false,
            'content' => '{"quiz_title":"\\u0422\\u0435\\u0441\\u0442: \\u0422\\u0435\\u043a\\u0441\\u0442 \\u0438 \\u0433\\u0438\\u043f\\u0435\\u0440\\u0442\\u0435\\u043a\\u0441\\u0442","passing_score":70,"questions":[{"question":"\\u0421\\u043a\\u043e\\u043b\\u044c\\u043a\\u043e \\u0443\\u0440\\u043e\\u0432\\u043d\\u0435\\u0439 \\u0437\\u0430\\u0433\\u043e\\u043b\\u043e\\u0432\\u043a\\u043e\\u0432 \\u0432 HTML?","type":"single","options":["3","6","5"],"correct_answer":1,"explanation":"6 \\u0443\\u0440\\u043e\\u0432\\u043d\\u0435\\u0439: h1-h6.","xp":5},{"question":"\\u041a\\u0430\\u043a\\u043e\\u0439 \\u0442\\u0435\\u0433 \\u0434\\u043b\\u044f \\u0432\\u0430\\u0436\\u043d\\u043e\\u0433\\u043e \\u0442\\u0435\\u043a\\u0441\\u0442\\u0430 \\u0441\\u0435\\u043c\\u0430\\u043d\\u0442\\u0438\\u0447\\u0435\\u0441\\u043a\\u0438?","type":"single","options":["b","i","strong"],"correct_answer":2,"explanation":"strong \\u2014 \\u0441\\u0435\\u043c\\u0430\\u043d\\u0442\\u0438\\u0447\\u0435\\u0441\\u043a\\u0438 \\u0432\\u0430\\u0436\\u043d\\u044b\\u0439 \\u0442\\u0435\\u043a\\u0441\\u0442.","xp":10},{"question":"\\u041a\\u0430\\u043a\\u043e\\u0439 \\u0441\\u043f\\u0438\\u0441\\u043e\\u043a \\u0434\\u043b\\u044f \\u0433\\u043b\\u043e\\u0441\\u0441\\u0430\\u0440\\u0438\\u044f?","type":"single","options":["ul","ol","dl"],"correct_answer":2,"explanation":"dl \\u2014 description list.","xp":5}]}',
        ];

        $lessons[] = [
            'title' => '4.1 Изображения: форматы и оптимизация',
            'slug' => 'html-m4-l1',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Изображения: форматы и оптимизация

## Теоретическая часть

Изображения — важнейшая часть веба. Каждый формат имеет своё назначение: JPEG для фотографий (сжатие с потерями), PNG для графики с прозрачностью (без потерь), SVG для иконок и логотипов (векторная графика), WebP для современной замены JPEG/PNG, AVIF для наилучшего сжатия.

**Атрибуты изображений:**
- `src` — путь к изображению
- `alt` — альтернативный текст (обязателен для доступности!)
- `width` / `height` — размеры (для предотвращения CLS)
- `loading="lazy"` — ленивая загрузка
- `srcset` — набор разрешений для адаптивности

**Оптимизация:** используйте WebP/AVIF, настраивайте quality (85% для фото), применяйте lazy loading.

## Пример кода
```html
<!-- Базовое изображение -->
<img src="photo.jpg" alt="Пейзаж гор" width="800" height="600" loading="lazy">

<!-- Адаптивное изображение -->
<img src="photo-800.jpg"
     srcset="photo-400.jpg 400w, photo-800.jpg 800w, photo-1200.jpg 1200w"
     sizes="(max-width: 600px) 100vw, 800px"
     alt="Адаптивное изображение">

<!-- Современные форматы -->
<picture>
  <source srcset="photo.avif" type="image/avif">
  <source srcset="photo.webp" type="image/webp">
  <img src="photo.jpg" alt="Фото" loading="lazy">
</picture>

<!-- Фигура с подписью -->
<figure>
  <img src="diagram.png" alt="Диаграмма">
  <figcaption>Рис. 1: Архитектура приложения</figcaption>
</figure>
```

## Резюме
JPEG для фото, PNG для прозрачности, SVG для векторной, WebP/AVIF как современная замена. srcset для адаптивности, lazy loading для производительности. Alt обязателен для доступности.
CONTENT
        ];

        $lessons[] = [
            'title' => '📝 Тест: Мультимедиа',
            'slug' => 'quiz-html-m4',
            'type' => 'quiz',
            'sort_order' => 6,
            'is_free' => false,
            'content' => '{"quiz_title":"\\u0422\\u0435\\u0441\\u0442: \\u041c\\u0443\\u043b\\u044c\\u0442\\u0438\\u043c\\u0435\\u0434\\u0438\\u0430","passing_score":70,"questions":[{"question":"\\u041a\\u0430\\u043a\\u043e\\u0439 \\u0430\\u0442\\u0440\\u0438\\u0431\\u0443\\u0442 \\u0434\\u043b\\u044f \\u043b\\u0435\\u043d\\u0438\\u0432\\u043e\\u0439 \\u0437\\u0430\\u0433\\u0440\\u0443\\u0437\\u043a\\u0438?","type":"single","options":["defer","loading=\\"lazy\\"","async"],"correct_answer":1,"explanation":"loading=\\"lazy\\" \\u043e\\u0442\\u043a\\u043b\\u0430\\u0434\\u044b\\u0432\\u0430\\u0435\\u0442 \\u0437\\u0430\\u0433\\u0440\\u0443\\u0437\\u043a\\u0443.","xp":5},{"question":"\\u041a\\u0430\\u043a\\u043e\\u0439 \\u0444\\u043e\\u0440\\u043c\\u0430\\u0442 \\u0432\\u0435\\u043a\\u0442\\u043e\\u0440\\u043d\\u044b\\u0439?","type":"single","options":["JPEG","PNG","SVG"],"correct_answer":2,"explanation":"SVG \\u2014 \\u0432\\u0435\\u043a\\u0442\\u043e\\u0440\\u043d\\u044b\\u0439 \\u0444\\u043e\\u0440\\u043c\\u0430\\u0442.","xp":5},{"question":"\\u0427\\u0442\\u043e \\u0442\\u0430\\u043a\\u043e\\u0435 srcset?","type":"single","options":["\\u041d\\u0430\\u0431\\u043e\\u0440 \\u0444\\u043e\\u0440\\u043c\\u0430\\u0442\\u043e\\u0432","\\u041d\\u0430\\u0431\\u043e\\u0440 \\u0440\\u0430\\u0437\\u0440\\u0435\\u0448\\u0435\\u043d\\u0438\\u0439","\\u041d\\u0430\\u0431\\u043e\\u0440 \\u0441\\u0442\\u0438\\u043b\\u0435\\u0439"],"correct_answer":1,"explanation":"srcset \\u2014 \\u043d\\u0430\\u0431\\u043e\\u0440 \\u0440\\u0430\\u0437\\u0440\\u0435\\u0448\\u0435\\u043d\\u0438\\u0439 \\u0434\\u043b\\u044f \\u0430\\u0434\\u0430\\u043f\\u0442\\u0438\\u0432\\u043d\\u043e\\u0441\\u0442\\u0438.","xp":10}]}',
        ];

        $lessons[] = [
            'title' => '6.1 Формы: form, method, action',
            'slug' => 'html-m6-l1',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Формы: form, method, action

## Теоретическая часть

Формы — основной способ сбора данных от пользователя. Элемент form: action (URL отправки), method (GET/POST), enctype (для файлов).

GET: данные в URL, кэшируется, для поиска. POST: данные в теле, для отправки конфиденциальных данных. Группировка: fieldset + legend. label связывается с input через for/id.

**Типы input:** text, email, password, number, tel, url, search, date, time, color, range, file, checkbox, radio, hidden.

**Валидация:** required, minlength, pattern (регулярное выражение), Constraint Validation API (checkValidity, setCustomValidity).

## Пример кода
```html
<form action="/register" method="POST" novalidate>
  <fieldset>
    <legend>Регистрация</legend>
    <label for="name">Имя:</label>
    <input type="text" id="name" name="name" required minlength="2">
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>
    <label for="pass">Пароль:</label>
    <input type="password" id="pass" name="pass" required minlength="8">
    <button type="submit">Зарегистрироваться</button>
  </fieldset>
</form>
```

## Резюме
GET для поиска, POST для отправки. fieldset для группировки. Всегда указывайте name у input. Комбинируйте клиентскую и серверную валидацию.
CONTENT
        ];

        $lessons[] = [
            'title' => '📝 Тест: Формы',
            'slug' => 'quiz-html-m6',
            'type' => 'quiz',
            'sort_order' => 8,
            'is_free' => false,
            'content' => '{"quiz_title":"\\u0422\\u0435\\u0441\\u0442: \\u0424\\u043e\\u0440\\u043c\\u044b","passing_score":70,"questions":[{"question":"\\u041a\\u0430\\u043a\\u043e\\u0439 \\u043c\\u0435\\u0442\\u043e\\u0434 \\u0434\\u043b\\u044f \\u043e\\u0442\\u043f\\u0440\\u0430\\u0432\\u043a\\u0438 \\u0444\\u0430\\u0439\\u043b\\u043e\\u0432?","type":"single","options":["GET","POST","PUT"],"correct_answer":1,"explanation":"POST \\u0441 enctype=\\"multipart\\/form-data\\".","xp":5},{"question":"\\u041a\\u0430\\u043a\\u043e\\u0439 \\u0430\\u0442\\u0440\\u0438\\u0431\\u0443\\u0442 \\u0434\\u0435\\u043b\\u0430\\u0435\\u0442 \\u043f\\u043e\\u043b\\u0435 \\u043e\\u0431\\u044f\\u0437\\u0430\\u0442\\u0435\\u043b\\u044c\\u043d\\u044b\\u043c?","type":"single","options":["mandatory","required","obligatory"],"correct_answer":1,"explanation":"required \\u2014 \\u043e\\u0431\\u044f\\u0437\\u0430\\u0442\\u0435\\u043b\\u044c\\u043d\\u043e\\u0435 \\u043f\\u043e\\u043b\\u0435.","xp":5},{"question":"\\u041a\\u0430\\u043a\\u043e\\u0439 \\u044d\\u043b\\u0435\\u043c\\u0435\\u043d\\u0442 \\u0433\\u0440\\u0443\\u043f\\u043f\\u0438\\u0440\\u0443\\u0435\\u0442 \\u043f\\u043e\\u043b\\u044f?","type":"single","options":["group","fieldset","section"],"correct_answer":1,"explanation":"fieldset \\u0433\\u0440\\u0443\\u043f\\u043f\\u0438\\u0440\\u0443\\u0435\\u0442 \\u043f\\u043e\\u043b\\u044f \\u0444\\u043e\\u0440\\u043c\\u044b.","xp":5}]}',
        ];

        $lessons[] = [
            'title' => '7.1 Семантические теги HTML5',
            'slug' => 'html-m7-l1',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Семантические теги HTML5

## Теоретическая часть

Семантические теги придают смысл структуре страницы: header (шапка), nav (навигация), main (основной контент), article (статья), section (раздел), aside (боковая панель), footer (подвал).

**Преимущества:** SEO (поисковики понимают структуру), доступность (скринридеры навигируют по landmarks), читаемость кода.

Правило: используйте div/span только когда нет подходящего семантического тега.

## Пример кода
```html
<body>
  <header>
    <nav aria-label="Главное меню">
      <ul><li><a href="/">Главная</a></li></ul>
    </nav>
  </header>
  <main>
    <article>
      <h1>Заголовок статьи</h1>
      <section><h2>Раздел 1</h2><p>Текст...</p></section>
    </article>
    <aside>
      <h2>Боковая панель</h2>
      <ul><li><a href="#">Связанная статья</a></li></ul>
    </aside>
  </main>
  <footer><p>&copy; 2024</p></footer>
</body>
```

## Резюме
Семантические теги улучшают SEO, доступность и читаемость. Используйте их по назначению. div — крайнее средство.
CONTENT
        ];

        $lessons[] = [
            'title' => '8.1 Web Storage API',
            'slug' => 'html-m8-l1',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Web Storage API: localStorage и sessionStorage

## Теоретическая часть

Web Storage предоставляет два механизма хранения: localStorage (постоянное хранение, до 10 МБ) и sessionStorage (до закрытия вкладки). Методы: setItem, getItem, removeItem, clear. Для объектов используйте JSON.stringify/JSON.parse.

**Различия:** localStorage сохраняет данные после закрытия браузера, sessionStorage — только в рамках текущей сессии.

## Пример кода
```html
<script>
// Счётчик посещений
let visits = parseInt(localStorage.getItem('visits') || '0');
localStorage.setItem('visits', ++visits);
console.log('Посещений:', visits);

// Сохранение настроек
const settings = { theme: 'dark', fontSize: 16 };
localStorage.setItem('settings', JSON.stringify(settings));
const saved = JSON.parse(localStorage.getItem('settings'));
console.log('Тема:', saved.theme);

// sessionStorage для формы
sessionStorage.setItem('form_name', 'Иван');
</script>
```

## Резюме
localStorage для постоянных данных, sessionStorage для сессии. Используйте JSON.parse/stringify для объектов. Для больших объёмов — IndexedDB.
CONTENT
        ];

        $lessons[] = [
            'title' => '📝 Финальный тест: HTML',
            'slug' => 'quiz-html-final',
            'type' => 'quiz',
            'sort_order' => 11,
            'is_free' => false,
            'content' => '{"quiz_title":"\\u0424\\u0438\\u043d\\u0430\\u043b\\u044c\\u043d\\u044b\\u0439 \\u0442\\u0435\\u0441\\u0442: HTML","passing_score":80,"questions":[{"question":"\\u041a\\u0430\\u043a\\u043e\\u0439 \\u044d\\u043b\\u0435\\u043c\\u0435\\u043d\\u0442 HTML5 \\u0434\\u043b\\u044f \\u043d\\u0430\\u0432\\u0438\\u0433\\u0430\\u0446\\u0438\\u0438?","type":"single","options":["nav","menu","links"],"correct_answer":0,"explanation":"nav \\u2014 \\u0441\\u0435\\u043c\\u0430\\u043d\\u0442\\u0438\\u0447\\u0435\\u0441\\u043a\\u0438\\u0439 \\u044d\\u043b\\u0435\\u043c\\u0435\\u043d\\u0442.","xp":10},{"question":"\\u0427\\u0442\\u043e \\u0442\\u0430\\u043a\\u043e\\u0435 DOM?","type":"single","options":["\\u042f\\u0437\\u044b\\u043a \\u0440\\u0430\\u0437\\u043c\\u0435\\u0442\\u043a\\u0438","\\u041e\\u0431\\u044a\\u0435\\u043a\\u0442\\u043d\\u0430\\u044f \\u043c\\u043e\\u0434\\u0435\\u043b\\u044c \\u0434\\u043e\\u043a\\u0443\\u043c\\u0435\\u043d\\u0442\\u0430","\\u0411\\u0430\\u0437\\u0430 \\u0434\\u0430\\u043d\\u043d\\u044b\\u0445"],"correct_answer":1,"explanation":"Document Object Model.","xp":10},{"question":"\\u041a\\u0430\\u043a\\u043e\\u0435 \\u0445\\u0440\\u0430\\u043d\\u0438\\u043b\\u0438\\u0449\\u0435 \\u0441\\u043e\\u0445\\u0440\\u0430\\u043d\\u044f\\u0435\\u0442 \\u0434\\u0430\\u043d\\u043d\\u044b\\u0435 \\u043f\\u043e\\u0441\\u043b\\u0435 \\u0437\\u0430\\u043a\\u0440\\u044b\\u0442\\u0438\\u044f?","type":"single","options":["sessionStorage","localStorage","Cookies"],"correct_answer":1,"explanation":"localStorage \\u0445\\u0440\\u0430\\u043d\\u0438\\u0442 \\u043f\\u043e\\u0441\\u0442\\u043e\\u044f\\u043d\\u043d\\u043e.","xp":10}]}',
        ];

        $lessons[] = [
            'title' => '4.2 Видео и аудио: элементы HTML5',
            'slug' => 'html-m4-l2',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Видео и аудио: элементы HTML5

## Теоретическая часть

HTML5 представил нативные элементы `<video>` и `<audio>` для встраивания мультимедиа без необходимости в плагинах (Flash).

### Элемент video

Атрибуты:
- `controls` — показывает панель управления (play, pause, volume, fullscreen)
- `autoplay` — автоматическое воспроизведение (требует `muted` в современных браузерах!)
- `loop` — зацикленное воспроизведение
- `muted` — звук отключён по умолчанию
- `poster` — изображение-заставка до начала воспроизведения
- `preload` — предзагрузка: `none` (не загружать), `metadata` (только метаданные), `auto` (всё видео)
- `width` / `height` — размеры плеера

### Форматы видео

| Формат | Кодек | Браузеры |
|--------|-------|----------|
| MP4 | H.264 | Все |
| WebM | VP8/VP9 | Chrome, Firefox, Opera |
| Ogg | Theora | Firefox, Opera |

Для максимальной совместимости указывайте MP4 + WebM:

### Элемент audio

Атрибуты: `controls`, `autoplay` (тоже требует `muted`), `loop`, `preload`.

Форматы: MP3 (все браузеры), OGG (Chrome, Firefox), AAC (Safari).

### Субтитры через track

`<track>` добавляет субтитры в формате WebVTT (.vtt):

```vtt
WEBVTT

1
00:00:01.000 --> 00:00:04.000
Добро пожаловать на курс!

2
00:00:05.000 --> 00:00:10.000
В этом уроке мы изучим мультимедиа.
```

## Примеры кода

### Видеоплеер с субтитрами

```html
<video controls width="100%" poster="preview.jpg" preload="metadata">
  <source src="video.mp4" type="video/mp4">
  <source src="video.webm" type="video/webm">
  <track kind="subtitles" src="subs.vtt" srclang="ru" label="Русский" default>
  <track kind="subtitles" src="subs_en.vtt" srclang="en" label="English">
  <p>Ваш браузер не поддерживает видео.</p>
</video>
```

### Аудиоплеер

```html
<audio controls preload="metadata">
  <source src="podcast.mp3" type="audio/mpeg">
  <source src="podcast.ogg" type="audio/ogg">
  <p>Ваш браузер не поддерживает аудио.</p>
</audio>
```

### Встраивание YouTube (iframe)

```html
<div class="video-wrapper" style="position: relative; padding-bottom: 56.25%; height: 0;">
  <iframe
    style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"
    src="https://www.youtube.com/embed/dQw4w9WgXcQ"
    title="Видеоурок"
    frameborder="0"
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
    allowfullscreen>
  </iframe>
</div>
```

### Управление через JavaScript

```javascript
const video = document.getElementById('myVideo');

// Воспроизведение / пауза
video.play();
video.pause();

// Свойства
video.volume = 0.5;       // громкость 0-1
video.currentTime = 30;   // перемотка на 30 секунд
video.playbackRate = 1.5; // скорость 1.5x
video.duration;           // длительность (доступна после loadedmetadata)
video.paused;             // true/false
video.ended;              // true если закончилось

// События
video.addEventListener('play', () => console.log('Воспроизведение'));
video.addEventListener('pause', () => console.log('Пауза'));
video.addEventListener('timeupdate', () => {
  console.log(`Текущее время: ${video.currentTime}`);
});
video.addEventListener('ended', () => console.log('Видео закончилось'));
```

## Практические задания

1. Создайте html-страницу с видеоплеером, использующим MP4 и WebM источники
2. Добавьте к видео субтитры на русском и английском языках через track
3. Создайте аудиоплеер для подкаста с несколькими источниками
4. Вставьте YouTube видео с соотношением сторон 16:9
5. Добавьте JavaScript кнопки для управления видео (play/pause, перемотка ±10с)

## Edge Cases

- `autoplay` блокируется браузерами для видео со звуком — всегда добавляйте `muted`
- Для мобильных устройств `autoplay` может не работать даже с `muted`
- Разные браузеры поддерживают разные кодеки — всегда указывайте минимум 2 источника
- `preload="auto"` может не работать на мобильных для экономии трафика
- Если ни один `<source>` не подошёл, покажется текст между тегами

## Резюме

- `<video>` и `<audio>` — нативные элементы HTML5
- Указывайте несколько форматов для кросс-браузерности (MP4 + WebM)
- `controls` для панели управления
- `autoplay` требует `muted` в современных браузерах
- Субтитры через `<track>` в формате WebVTT (.vtt)
- YouTube встраивается через `<iframe>` с соотношением 16:9
- JavaScript API: `.play()`, `.pause()`, `.currentTime`, `.volume`
CONTENT
        ];

        $lessons[] = [
            'title' => '5.1 Таблицы: структура, thead, tbody, tfoot',
            'slug' => 'html-m5-l1',
            'type' => 'text',
            'sort_order' => 13,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Таблицы: структура, thead, tbody, tfoot

## Теоретическая часть

HTML-таблицы предназначены для отображения **табличных данных** (матрицы, расписания, цены, сравнения). НЕ используйте таблицы для вёрстки макетов — для этого есть Flexbox и Grid.

### Структура таблицы

```html
<table>
  <caption>Название таблицы (доступность)</caption>
  <colgroup>
    <col style="background: #f8fafc">
    <col span="2" style="background: #fff">
  </colgroup>
  <thead>
    <tr>
      <th scope="col">Квартал</th>
      <th scope="col">Январь</th>
      <th scope="col">Февраль</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">Q1 2024</th>
      <td>100 000₽</td>
      <td>120 000₽</td>
    </tr>
    <tr>
      <th scope="row">Q2 2024</th>
      <td>150 000₽</td>
      <td>160 000₽</td>
    </tr>
  </tbody>
  <tfoot>
    <tr>
      <th scope="row">Итого</th>
      <td>250 000₽</td>
      <td>280 000₽</td>
    </tr>
  </tfoot>
</table>
```

### Объединение ячеек

```html
<!-- colspan — объединение колонок (по горизонтали) -->
<table>
  <tr>
    <th>Имя</th>
    <th colspan="2">Контакты</th>  <!-- занимает 2 колонки -->
  </tr>
  <tr>
    <td>Иван</td>
    <td>ivan@mail.com</td>
    <td>+7 999-123-45-67</td>
  </tr>
</table>

<!-- rowspan — объединение строк (по вертикали) -->
<table>
  <tr>
    <th rowspan="2">Иван</th>  <!-- занимает 2 строки -->
    <td>ivan@mail.com</td>
  </tr>
  <tr>
    <td>+7 999-123-45-67</td>
  </tr>
</table>
```

### Colgroup — стилизация колонок

```html
<table>
  <colgroup>
    <col class="highlight">
    <col span="2">
    <col class="total">
  </colgroup>
  <thead>
    <tr>
      <th>Товар</th>
      <th>Кол-во</th>
      <th>Цена</th>
      <th>Сумма</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>Ноутбук</td>
      <td>2</td>
      <td>50 000₽</td>
      <td>100 000₽</td>
    </tr>
  </tbody>
</table>
```

### Атрибут scope для доступности

`scope="col"` — заголовок для колонки (сверху)
`scope="row"` — заголовок для строки (слева)
`scope="colgroup"` — заголовок для группы колонок
`scope="rowgroup"` — заголовок для группы строк

Скринридеры используют `scope`, чтобы правильно озвучивать таблицы.

### Стилизация таблиц

```css
table {
  width: 100%;
  border-collapse: collapse;  /* убирает двойные границы */
  border-spacing: 0;
  font-family: system-ui;
}

th, td {
  padding: 0.75rem 1rem;
  text-align: left;
  border-bottom: 1px solid #e2e8f0;
}

th {
  background: #f8fafc;
  font-weight: 600;
  color: #1e293b;
}

tr:hover {
  background: #f1f5f9;  /* подсветка строки при наведении */
}

tr:nth-child(even) {
  background: #f8fafc;  /* зебра */
}

caption {
  caption-side: bottom;  /* подпись снизу */
  padding: 0.5rem;
  font-style: italic;
}
```

## Практические задания

1. Создайте таблицу расписания занятий (дни недели × время)
2. Используйте colspan для объединения ячеек в шапке
3. Добавьте colgroup для стилизации колонок
4. Стилизуйте таблицу: зебра, подсветка строк при наведении, скруглённые углы
5. Добавьте scope для всех заголовков

## Edge Cases

- Не вкладывайте таблицы друг в друга — это усложняет доступность
- Для больших таблиц используйте `table-layout: fixed` — фиксированная ширина колонок
- На мобильных таблицы могут «ломаться» — используйте горизонтальный скролл или переворот в карточки
- `border-collapse: collapse` — убирает двойные границы между ячейками
- Всегда добавляйте `scope` для доступности

## Резюме

- Таблицы — ТОЛЬКО для табличных данных
- `<caption>` — заголовок таблицы
- `<thead>` / `<tbody>` / `<tfoot>` — секции таблицы
- `<colgroup>` — стилизация колонок
- `colspan` / `rowspan` — объединение ячеек
- `scope="col"` / `scope="row"` — для доступности
- `border-collapse: collapse` — правильные границы
CONTENT
        ];

        $lessons[] = [
            'title' => '7.2 Доступность (A11Y): ARIA и WCAG',
            'slug' => 'html-m7-l2',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Доступность (A11Y)

WCAG принципы (POUR): Perceivable (воспринимаемый), Operable (управляемый), Understandable (понятный), Robust (надёжный). Уровни: A (мин), AA (рекомендуется), AAA (высокий). ARIA-атрибуты: aria-label (метка), aria-describedby (описание), aria-expanded (состояние), aria-current (текущий элемент), role (роль). Правило: не используйте ARIA, если есть нативный HTML-элемент. Проверяйте accessibility через Lighthouse.

```html
<button aria-label="Закрыть" onclick="closeModal()">X</button>
<nav aria-label="Breadcrumb"><ol><li><a href="/" aria-current="page">Главная</a></li></ol></nav>
<div role="alert" aria-live="assertive">Ошибка!</div>
```

Резюме: A11Y — необходимость. WCAG задаёт стандарты, ARIA предоставляет атрибуты. Проверяйте через Lighthouse.
CONTENT
        ];

        $lessons[] = [
            'title' => '📝 Тест: Доступность',
            'slug' => 'quiz-html-m7',
            'type' => 'quiz',
            'sort_order' => 15,
            'is_free' => false,
            'content' => '{"quiz_title":"\\u0422\\u0435\\u0441\\u0442: \\u0414\\u043e\\u0441\\u0442\\u0443\\u043f\\u043d\\u043e\\u0441\\u0442\\u044c","passing_score":70,"questions":[{"question":"\\u0427\\u0442\\u043e \\u0442\\u0430\\u043a\\u043e\\u0435 A11Y?","type":"single","options":["API","Accessibility","Art 11"],"correct_answer":1,"explanation":"A11Y \\u2014 Accessibility (11 \\u0431\\u0443\\u043a\\u0432).","xp":5},{"question":"\\u041a\\u0430\\u043a\\u043e\\u0439 \\u0443\\u0440\\u043e\\u0432\\u0435\\u043d\\u044c WCAG \\u0440\\u0435\\u043a\\u043e\\u043c\\u0435\\u043d\\u0434\\u0443\\u0435\\u0442\\u0441\\u044f?","type":"single","options":["A","AA","AAA"],"correct_answer":1,"explanation":"AA \\u2014 \\u0440\\u0435\\u043a\\u043e\\u043c\\u0435\\u043d\\u0434\\u0443\\u0435\\u043c\\u044b\\u0439 \\u0443\\u0440\\u043e\\u0432\\u0435\\u043d\\u044c.","xp":10},{"question":"\\u0414\\u043b\\u044f \\u0447\\u0435\\u0433\\u043e aria-label?","type":"single","options":["\\u0421\\u0442\\u0438\\u043b\\u0438\\u0437\\u0430\\u0446\\u0438\\u044f","\\u041c\\u0435\\u0442\\u043a\\u0430 \\u0434\\u043b\\u044f \\u0441\\u043a\\u0440\\u0438\\u043d\\u0440\\u0438\\u0434\\u0435\\u0440\\u0430","\\u0412\\u0430\\u043b\\u0438\\u0434\\u0430\\u0446\\u0438\\u044f"],"correct_answer":1,"explanation":"aria-label \\u2014 \\u043c\\u0435\\u0442\\u043a\\u0430 \\u0434\\u043b\\u044f \\u0441\\u043a\\u0440\\u0438\\u043d\\u0440\\u0438\\u0434\\u0435\\u0440\\u0430.","xp":10}]}',
        ];

        $lessons[] = [
            'title' => '8.2 Canvas: программирование 2D-графики',
            'slug' => 'html-m8-l2',
            'type' => 'text',
            'sort_order' => 16,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Canvas: программирование 2D-графики

## Теоретическая часть

**Canvas** — это HTML-элемент, который предоставляет программный API для рисования 2D-графики через JavaScript. В отличие от SVG (векторная графика), Canvas — растровый (пиксельный).

### Получение контекста

```javascript
const canvas = document.getElementById('myCanvas');
const ctx = canvas.getContext('2d');
// ctx — объект с методами для рисования
```

### Основные методы рисования

**Прямоугольники:**
- `fillRect(x, y, w, h)` — залитый прямоугольник
- `strokeRect(x, y, w, h)` — контур прямоугольника
- `clearRect(x, y, w, h)` — очистка области

**Пути (Path):**
- `beginPath()` — начать новый путь
- `moveTo(x, y)` — переместить перо
- `lineTo(x, y)` — линия к точке
- `arc(x, y, r, startAngle, endAngle)` — дуга/окружность
- `closePath()` — замкнуть путь
- `fill()` / `stroke()` — залить/обвести

**Стили:**
- `fillStyle` — цвет заливки
- `strokeStyle` — цвет обводки
- `lineWidth` — толщина линии
- `lineCap` — форма конца: `butt`, `round`, `square`
- `lineJoin` — форма соединения: `miter`, `round`, `bevel`
- `globalAlpha` — прозрачность (0-1)

**Текст:**
- `fillText(text, x, y)` — залитый текст
- `strokeText(text, x, y)` — контур текста
- `font` — шрифт: `'16px Inter, sans-serif'`
- `textAlign` — выравнивание: `left`, `center`, `right`

### Градиенты

```javascript
// Линейный градиент
const gradient = ctx.createLinearGradient(x0, y0, x1, y1);
gradient.addColorStop(0, '#6366f1');
gradient.addColorStop(0.5, '#8b5cf6');
gradient.addColorStop(1, '#a855f7');
ctx.fillStyle = gradient;

// Радиальный градиент
const radial = ctx.createRadialGradient(cx, cy, r0, cx, cy, r1);
radial.addColorStop(0, 'rgba(99,102,241,1)');
radial.addColorStop(1, 'rgba(99,102,241,0)');
```

### Анимация через requestAnimationFrame

```javascript
let x = 0;
let direction = 1;

function animate() {
  ctx.clearRect(0, 0, canvas.width, canvas.height);

  // Рисуем круг
  ctx.beginPath();
  ctx.arc(x, 150, 30, 0, Math.PI * 2);
  ctx.fillStyle = '#6366f1';
  ctx.fill();

  // Двигаем
  x += 2 * direction;
  if (x > canvas.width - 30 || x < 30) direction *= -1;

  requestAnimationFrame(animate);  // следующий кадр
}

animate();
```

## Примеры кода

### Гистограмма (базовая)

```html
<canvas id="chart" width="500" height="300"></canvas>
<script>
  const ctx = document.getElementById('chart').getContext('2d');
  const data = [120, 200, 150, 80, 300, 250];
  const colors = ['#6366f1','#8b5cf6','#a855f7','#d946ef','#ec4899','#f43f5e'];
  const barWidth = 60;
  const gap = 20;
  const max = Math.max(...data);

  data.forEach((value, i) => {
    const height = (value / max) * 250;
    const x = i * (barWidth + gap) + 30;
    const y = 280 - height;

    // Столбец
    ctx.fillStyle = colors[i];
    ctx.fillRect(x, y, barWidth, height);

    // Значение сверху
    ctx.fillStyle = '#333';
    ctx.font = '12px sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText(value, x + barWidth / 2, y - 5);
  });
</script>
```

### Часы

```html
<canvas id="clock" width="200" height="200"></canvas>
<script>
  function drawClock() {
    const ctx = document.getElementById('clock').getContext('2d');
    const now = new Date();
    const hours = now.getHours() % 12;
    const minutes = now.getMinutes();
    const seconds = now.getSeconds();

    ctx.clearRect(0, 0, 200, 200);

    // Циферблат
    ctx.beginPath();
    ctx.arc(100, 100, 90, 0, Math.PI * 2);
    ctx.strokeStyle = '#1e293b';
    ctx.lineWidth = 4;
    ctx.stroke();

    // Часовая стрелка
    ctx.beginPath();
    ctx.moveTo(100, 100);
    ctx.lineTo(100 + Math.sin(hours * Math.PI / 6) * 50,
               100 - Math.cos(hours * Math.PI / 6) * 50);
    ctx.lineWidth = 6;
    ctx.stroke();

    // Минутная стрелка
    ctx.beginPath();
    ctx.moveTo(100, 100);
    ctx.lineTo(100 + Math.sin(minutes * Math.PI / 30) * 70,
               100 - Math.cos(minutes * Math.PI / 30) * 70);
    ctx.lineWidth = 4;
    ctx.stroke();

    // Секундная стрелка
    ctx.beginPath();
    ctx.moveTo(100, 100);
    ctx.lineTo(100 + Math.sin(seconds * Math.PI / 30) * 80,
               100 - Math.cos(seconds * Math.PI / 30) * 80);
    ctx.strokeStyle = '#ef4444';
    ctx.lineWidth = 2;
    ctx.stroke();

    requestAnimationFrame(drawClock);
  }

  drawClock();
</script>
```

## Практические задания

1. Нарисуйте домик (прямоугольник + треугольная крыша + окно)
2. Создайте гистограмму с данными из массива
3. Сделайте анимацию падающих звёзд
4. Нарисуйте шахматную доску (8×8 клеток)
5. Реализуйте смайлик с глазами, которые следят за курсором

## Edge Cases

- Canvas не имеет собственных обработчиков событий — нужно вычислять координаты клика самостоятельно
- Размеры canvas задаются через атрибуты (width/height), не через CSS. CSS может исказить картинку
- Для Retina-дисплеев canvas нужно увеличивать: `canvas.width = width * devicePixelRatio`
- Canvas — растровый, изображение не масштабируется без потери качества
- requestAnimationFrame автоматически останавливается при переключении вкладки

## Резюме

- Canvas — программное рисование растровой графики
- `getContext('2d')` — контекст для 2D-рисования
- `fillRect`, `arc`, `moveTo`, `lineTo` — основные методы
- `requestAnimationFrame` — плавная анимация (60fps)
- Градиенты: `createLinearGradient`, `createRadialGradient`
- Canvas подходит для: графиков, игр, фото-редакторов, визуализации данных
- Для интерактивности — самостоятельно обрабатывайте события мыши
CONTENT
        ];

        $lessons[] = [
            'title' => '8.3 SEO: мета-теги, Open Graph',
            'slug' => 'html-m8-l3',
            'type' => 'text',
            'sort_order' => 17,
            'is_free' => false,
            'content' => <<<'CONTENT'
# SEO: мета-теги, Open Graph

## Теоретическая часть

**SEO (Search Engine Optimization)** — оптимизация сайта для поисковых систем (Google, Яндекс). Начинается с правильной HTML-разметки.

### Критические мета-теги

```html
<head>
  <!-- Заголовок страницы — самый важный SEO-фактор -->
  <title>Курс HTML для начинающих | DevAcademy — обучение с нуля</title>
  <!-- Рекомендации: 50-60 символов, содержит ключевые слова -->

  <!-- Мета-описание — сниппет в результатах поиска -->
  <meta name="description" content="Полный курс HTML5: 8 модулей, практические задания, тесты. Научитесь создавать семантическую вёрстку с нуля за 28 уроков.">
  <!-- Рекомендации: 150-160 символов -->

  <!-- Индексация -->
  <meta name="robots" content="index, follow">
  <!-- index — индексировать, follow — переходить по ссылкам -->
  <!-- noindex — не индексировать (для админки, дублей) -->

  <!-- Канонический URL (предотвращает дубли) -->
  <link rel="canonical" href="https://devacademy.com/courses/html">

  <!-- Языковая версия -->
  <link rel="alternate" hreflang="ru" href="https://devacademy.com/ru/courses/html">
  <link rel="alternate" hreflang="en" href="https://devacademy.com/en/courses/html">
</head>
```

### Open Graph (для соцсетей)

При расшаривании ссылки в соцсетях (Facebook, VK, Telegram) используется Open Graph:

```html
<head>
  <meta property="og:title" content="Курс HTML — полное руководство">
  <meta property="og:description" content="8 модулей, 28 уроков, практика. Начните изучать HTML сегодня.">
  <meta property="og:image" content="https://devacademy.com/images/og-html-course.jpg">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:url" content="https://devacademy.com/courses/html">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="ru_RU">
  <meta property="og:site_name" content="DevAcademy">
</head>
```

### Twitter Cards

```html
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:site" content="@devacademy">
<meta name="twitter:title" content="Курс HTML">
<meta name="twitter:description" content="Полный курс HTML">
<meta name="twitter:image" content="https://devacademy.com/og.jpg">
```

### JSON-LD (Schema.org) — структурированные данные

JSON-LD помогает поисковикам понимать контент страницы. Поддерживаются типы: Course, Article, Product, FAQ, BreadcrumbList, Review:

```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "HTML: Фундаментальный курс веб-разработки",
  "description": "Полный курс HTML5 с практическими заданиями",
  "provider": {
    "@type": "Organization",
    "name": "DevAcademy",
    "sameAs": "https://devacademy.com"
  },
  "coursePrerequisites": "Базовые навыки работы с ПК",
  "educationalLevel": "Beginner",
  "numberOfLessons": 28,
  "inLanguage": "ru",
  "teaches": [
    "Семантическая HTML5-разметка",
    "Работа с формами и валидация",
    "Мультимедиа: изображения, видео, аудио"
  ]
}
</script>
```

### BreadcrumbList (хлебные крошки)

```json
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {"@type": "ListItem", "position": 1, "name": "Главная", "item": "https://devacademy.com"},
    {"@type": "ListItem", "position": 2, "name": "Курсы", "item": "https://devacademy.com/courses"},
    {"@type": "ListItem", "position": 3, "name": "HTML", "item": "https://devacademy.com/courses/html"}
  ]
}
```

### FAQ (для расширенных сниппетов)

```json
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [{
    "@type": "Question",
    "name": "Сколько длится курс HTML?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Курс состоит из 28 уроков. Примерное время прохождения — 2-3 недели."
    }
  }]
}
```

## Техническое SEO

### Заголовки (h1-h6)

- `h1` — один на странице, содержит главную ключевую фразу
- `h2` — разделы, `h3` — подразделы
- Используйте иерархию: не прыгайте с h2 на h4

### Alt тексты для изображений

```html
<img src="html-course.png" alt="Курс HTML5: структура документа и семантические теги">
```

### Semantic URL

```
✅ /courses/html-ot-nulya-do-pro
❌ /page.php?id=42&cat=3
```

## Практические задания

1. Добавьте на страницу Open Graph мета-теги для Facebook/Telegram
2. Создайте JSON-LD разметку Course для Schema.org
3. Проверьте страницу через Google Rich Results Test
4. Настройте canonical URL для предотвращения дублей
5. Проверьте скорость загрузки через PageSpeed Insights

## Edge Cases

- Open Graph изображение должно быть 1200×630px (оптимальный размер для соцсетей)
- JSON-LD можно размещать в любом месте head или body
- Google может игнорировать meta keywords (не тратьте время)
- Не закрывайте CSS/JS от роботов (Google использует JS для рендеринга)
- Для SPA используйте SSR (Next.js, Nuxt) или prerendering для SEO

## Резюме

- `<title>` (50-60 символов) и `<meta description>` (150-160 символов) — основа SEO
- Open Graph — для соцсетей (og:title, og:description, og:image)
- JSON-LD (Schema.org) — структурированные данные для поисковиков
- Canonical URL — защита от дублей
- Semantic URL, h1-h6 иерархия, alt для изображений
- Скорость загрузки — фактор ранжирования (PageSpeed Insights)
CONTENT
        ];

        foreach ($lessons as $data) {
            $c = $data['content'] ?? null; unset($data['content']);
            $data['course_id'] = $course->id;
            if ($data['type'] === 'quiz') {
                $qd = json_decode($c, true);
                $data['content'] = $qd['quiz_title'] ?? '';
                $l = Lesson::create($data);
                $qid = DB::table('quizzes')->insertGetId(['lesson_id'=>$l->id,'title'=>$qd['quiz_title'],'passing_score'=>$qd['passing_score']??70,'created_at'=>now(),'updated_at'=>now()]);
                foreach ($qd['questions'] as $i=>$q) {
                    DB::table('quiz_questions')->insert(['quiz_id'=>$qid,'question'=>$q['question'],'type'=>'single','options'=>json_encode($q['options']),'correct_answer'=>json_encode($q['correct_answer']),'explanation'=>$q['explanation']??'','score'=>$q['xp']??5,'sort_order'=>$i,'created_at'=>now(),'updated_at'=>now()]);
                }
            } else { $data['content'] = $c; Lesson::create($data); }
        }
    }
}
