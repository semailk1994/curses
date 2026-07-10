<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 4,
        'title' => 'HTML: Фундаментальный курс веб-разработки',
        'slug' => 'html-ot-nulya-do-pro',
        'description' => 'Полное погружение в HTML5: от истории веба и протокола HTTP до семантической вёрстки, доступности, форм, мультимедиа и современных Web API. 8 модулей, 28 уроков с практикой.',
        'full_description' => <<<'COURSE_DATA'
## О курсе

HTML — это фундамент веб-разработки. Без понимания HTML невозможно стать веб-разработчиком. Этот курс проведёт вас от истории интернета до современных Web API, семантической вёрстки и доступности.

## Программа курса

### Модуль 1: Основы веба
- История интернета и архитектура веба
- Как работают браузеры (Critical Rendering Path)
- Структура HTML-документа и DOCTYPE

### Модуль 2: Работа с контентом
- Заголовки, параграфы, форматирование текста
- Списки: ul, ol, dl
- Ссылки и якоря

### Модуль 3: Изображения и мультимедиа
- Форматы изображений и оптимизация
- Видео и аудио элементы HTML5
- Figure и Figcaption

### Модуль 4: Таблицы
- Структура таблиц (thead, tbody, tfoot)
- Объединение ячеек (colspan, rowspan)
- Доступность таблиц

### Модуль 5: Формы
- Элементы форм (input, select, textarea)
- Валидация (HTML5 + JavaScript)
- Отправка данных

### Модуль 6: Семантическая вёрстка
- HTML5 семантические теги
- Доступность (A11Y, ARIA, WCAG)
- SEO-разметка (Open Graph, Schema.org)

### Модуль 7: Продвинутые возможности
- Web Storage API (localStorage, sessionStorage)
- Canvas: программирование 2D-графики
- Geolocation и другие Web API
COURSE_DATA,
        'level' => 'beginner',
        'language' => 'ru',
        'price' => 0,
        'subscription_required' => true,
        'duration' => 8000,
        'lessons_count' => 28,
        'featured' => true,
        'featured_image' => '/curses/html.png',
        'status' => 'published',
        'published_at' => 'now',
        'requirements' => json_encode([
            'Базовые навыки работы с ПК',
            'Текстовый редактор (VS Code)',
            'Браузер (Chrome / Firefox)',
        ], JSON_UNESCAPED_UNICODE),
        'what_you_will_learn' => json_encode([
            'Понимать архитектуру веба и протокол HTTP',
            'Создавать семантическую HTML5-разметку',
            'Проектировать доступные интерфейсы (A11Y, WCAG)',
            'Работать с формами и валидацией',
            'Встраивать мультимедиа: изображения, видео, аудио',
            'Использовать Canvas и Web Storage API',
            'Оптимизировать SEO через мета-теги и Open Graph',
        ], JSON_UNESCAPED_UNICODE),
        'target_audience' => json_encode([
            'Начинающие веб-разработчики',
            'Студенты IT-специальностей',
            'UI/UX дизайнеры',
        ], JSON_UNESCAPED_UNICODE),
        'technologies' => ['html-css'],
    ],

    'lessons' => [
        // ===================== MODULE 1: ОСНОВЫ ВЕБА =====================
        [
            'title' => '1.1 История интернета и архитектура веба',
            'slug' => 'html-m1-l1',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'LESSON_DATA'
# История интернета и архитектура веба

## Теоретическая часть

**Интернет** — это глобальная компьютерная сеть, объединяющая миллионы устройств по всему миру. В основе интернета лежит стек протоколов TCP/IP, который обеспечивает надёжную передачу данных между узлами сети.

**Всемирная паутина (World Wide Web)** — это распределённая система, предоставляющая доступ к связанным между собой документам и другим ресурсам. WWW была изобретена сэром Тимом Бернерсом-Ли в 1989 году в ЦЕРНе.

**Ключевые вехи развития:**
- **1969** — ARPANET: первая сеть с коммутацией пакетов
- **1983** — Переход на протокол TCP/IP
- **1989** — Тим Бернерс-Ли предлагает концепцию WWW
- **1991** — Первый веб-сайт info.cern.ch
- **1993** — Mosaic: первый графический браузер
- **1995** — Появление JavaScript
- **2014** — HTML5 становится стандартом

**Архитектура клиент-сервер:**
```
Клиент (браузер)                  Сервер
      |                              |
      | ----- HTTP-запрос (GET) ---->|
      |                              |-- Обработка запроса
      |<---- HTTP-ответ (HTML) ------|
      |                              |
      |-- Парсинг HTML
      |-- Загрузка CSS, JS, изображений
      |-- Рендеринг страницы
```

**Основные HTTP-методы:** GET, POST, PUT, PATCH, DELETE

**Коды состояния HTTP:**
- **2xx** — успех (200 OK, 201 Created)
- **3xx** — перенаправление (301, 304)
- **4xx** — ошибка клиента (400, 404, 403)
- **5xx** — ошибка сервера (500, 502)

## Пример кода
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
</body>
</html>
```

## Практические задания
1. Откройте Chrome DevTools (F12) → вкладка Network и изучите HTTP-запросы
2. Создайте файл index.html с базовой структурой, откройте в браузере
3. Найдите в DevTools вкладку Console и выполните: `console.log('Hello, Web!')`

## Резюме
Интернет — глобальная сеть, веб — служба поверх неё. Архитектура клиент-сервер и протокол HTTP — основа всего веба. HTML — это язык разметки, который браузер интерпретирует для отображения контента.
LESSON_DATA,
        ],
        [
            'title' => '1.2 Как работают браузеры: рендеринг страниц',
            'slug' => 'html-m1-l2',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'LESSON_DATA'
# Как работают браузеры: рендеринг страниц

## Теоретическая часть

Современный браузер — сложная программа, состоящая из нескольких взаимодействующих компонентов.

**Архитектура браузера:**
1. **Пользовательский интерфейс** — адресная строка, кнопки навигации, вкладки
2. **Движок браузера** — координирует взаимодействие между UI и render engine
3. **Render Engine** — отвечает за отрисовку HTML и CSS (Blink в Chrome, Gecko в Firefox)
4. **Сетевой модуль** — выполняет HTTP-запросы
5. **JavaScript-движок** — интерпретирует и выполняет JS (V8 в Chrome)
6. **Хранилище данных** — cookies, localStorage, IndexedDB

**Критический путь рендеринга (Critical Rendering Path):**
```
HTML  ---парсинг--> DOM Tree
                          \
CSS   ---парсинг--> CSSOM Tree --> Render Tree --> Layout --> Paint
```

**Важно:** JavaScript блокирует парсинг HTML (по умолчанию). Атрибуты `defer` и `async` меняют это поведение:
- `<script src="app.js" defer>` — загружается параллельно, выполняется после парсинга
- `<script src="app.js" async>` — загружается параллельно, выполняется сразу после загрузки

## Пример кода
```html
<!DOCTYPE html>
<html>
<head>
    <title>CRP Demo</title>
    <style>
        body { font-family: system-ui; color: #333; }
        .card { background: #f0f0f0; padding: 20px; border-radius: 8px; }
    </style>
</head>
<body>
    <div id="app" class="card">
        <h1>Как работает рендеринг</h1>
        <p>Этот текст сначала превращается в DOM-узел.</p>
    </div>
    <script defer>
        console.log('DOM готов!');
        console.log('Всего элементов:', document.querySelectorAll('*').length);
    </script>
</body>
</html>
```

## Практические задания
1. В DevTools → Elements изучите DOM-дерево любой страницы
2. В консоли: `document.querySelectorAll('*').length` — сколько элементов?
3. Перейдите на Performance, нажмите Record, перезагрузите страницу

## Резюме
Браузер преобразует HTML в DOM, CSS в CSSOM, затем строит Render Tree, выполняет Layout и Paint — это Critical Rendering Path. JS блокирует парсинг HTML, используйте defer или async.
LESSON_DATA,
        ],
        [
            'title' => '1.3 Структура HTML-документа и DOCTYPE',
            'slug' => 'html-m1-l3',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'LESSON_DATA'
# Структура HTML-документа и DOCTYPE

## Теоретическая часть

**DOCTYPE (Document Type Declaration)** — инструкция, сообщающая браузеру версию HTML. Для HTML5: `<!DOCTYPE html>`.

Если DOCTYPE отсутствует, браузер переходит в **quirks mode** (режим совместимости), имитируя поведение старых браузеров. При корректном DOCTYPE — **standards mode**.

**Базовая структура:**
- `<html lang="ru">` — корневой элемент с языком
- `<head>` — метаданные (не отображаются)
- `<body>` — видимое содержимое

**Обязательные элементы `<head>`:**
- `<meta charset="UTF-8">` — кодировка (без неё кириллица — кракозябры)
- `<meta name="viewport" content="width=device-width, initial-scale=1.0">` — адаптивность
- `<title>Заголовок страницы</title>` — отображается во вкладке

**Дополнительные мета-теги:**
- `<meta name="description" content="...">` — сниппет в поиске
- `<meta name="robots" content="index, follow">` — управление индексацией
- `<link rel="canonical" href="...">` — канонический URL

## Пример кода
```html
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Учебный курс по HTML">
    <meta name="robots" content="index, follow">
    <title>Структура HTML документа | DevAcademy</title>
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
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
- XHTML требует строгий DOCTYPE
- DOCTYPE нечувствителен к регистру: `<!doctype html>` тоже работает
- Атрибут `lang` важен для скринридеров и SEO

## Практические задания
1. Создайте HTML-документ со всеми обязательными мета-тегами
2. Проверьте валидность через https://validator.w3.org/
3. Добавьте Open Graph мета-теги для соцсетей

## Резюме
Правильная структура документа — основа веб-разработки. DOCTYPE определяет режим отображения. Head содержит метаданные, body — контент. Всегда указывайте кодировку, viewport и language.
LESSON_DATA,
        ],

        // ===================== MODULE 2: РАБОТА С КОНТЕНТОМ =====================
        [
            'title' => '2.1 Заголовки, параграфы и форматирование текста',
            'slug' => 'html-m2-l1',
            'type' => 'text',
            'sort_order' => 3,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Заголовки, параграфы и форматирование текста

## Теоретическая часть

**Заголовки (h1-h6)** — иерархия заголовков. На странице должен быть только один `<h1>`. Заголовки важны для SEO и доступности.

**Параграфы `<p>`** — основной контейнер для текста. Браузер автоматически добавляет отступы между параграфами.

**Форматирование текста:**
| Тег | Назначение | Визуально |
|-----|------------|-----------|
| `<strong>` | Важный текст (семантически) | **Жирный** |
| `<b>` | Жирный (визуально, не семантически) | **Жирный** |
| `<em>` | Акцентированный текст | *Курсив* |
| `<i>` | Курсив (термины, иностранные слова) | *Курсив* |
| `<u>` | Подчёркнутый | Подчёркнутый |
| `<s>` | Зачёркнутый | ~~Текст~~ |
| `<mark>` | Выделенный | Текст |
| `<small>` | Мелкий текст | Маленький |
| `<sub>` | Нижний индекс | H₂O |
| `<sup>` | Верхний индекс | E=mc² |
| `<code>` | Код | `code` |
| `<pre>` | Предварительно форматированный | Сохраняет пробелы |
| `<blockquote>` | Цитата | С отступом |
| `<q>` | Короткая цитата | "в кавычках" |

## Пример кода
```html
<article>
  <h1>Веб-разработка: полное руководство</h1>

  <p>Веб-разработка состоит из трёх основных технологий: <strong>HTML</strong>, <strong>CSS</strong> и <strong>JavaScript</strong>. Каждая из них отвечает за свой аспект.</p>

  <h2>Что такое HTML?</h2>
  <p><em>HTML (HyperText Markup Language)</em> — это язык разметки, определяющий <mark>структуру</mark> веб-страницы.</p>

  <h3>Синтаксис HTML</h3>
  <p>HTML использует <code>&lt;tag&gt;содержимое&lt;/tag&gt;</code> для разметки элементов.</p>

  <blockquote>
    <p>«Единственный способ делать великую работу — любить то, что вы делаете.»</p>
    <cite>— Стив Джобс</cite>
  </blockquote>

  <h2>Химические формулы</h2>
  <p>Вода: H<sub>2</sub>O. Энергия: E = mc<sup>2</sup>.</p>

  <h2>Исходный код</h2>
  <pre><code>&lt;!DOCTYPE html&gt;
&lt;html&gt;
  &lt;head&gt;
    &lt;title&gt;Пример&lt;/title&gt;
  &lt;/head&gt;
&lt;/html&gt;</code></pre>
</article>
```

## Символы и сущности (entities)
```html
&lt;   <!-- < -->
&gt;   <!-- > -->
&amp;  <!-- & -->
&quot; <!-- " -->
&copy; <!-- © -->
&reg;  <!-- ® -->
&trade; <!-- ™ -->
&nbsp; <!-- неразрывный пробел -->
```

## Практические задания
1. Создайте статью с иерархией заголовков h1 → h2 → h3
2. Используйте все виды форматирования текста (strong, em, mark, code)
3. Добавьте цитату с blockquote и длинный код через pre
4. Напишите химическую и математическую формулу через sub/sup

## Резюме
Заголовки создают иерархию, параграфы группируют текст. Используйте семантические теги (strong, em, mark) вместо визуальных (b, i). Code + pre для кода, blockquote для цитат.
LESSON_DATA,
        ],
        [
            'title' => '2.2 Ссылки и якоря',
            'slug' => 'html-m2-l2',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Ссылки и якоря

## Теоретическая часть

**Ссылки (тег `<a>`)** — основа гипертекста, позволяющая переходить между страницами. Атрибут `href` задаёт URL назначения.

**Атрибуты ссылок:**
- `href` — URL перехода
- `target="_blank"` — открыть в новой вкладке
- `rel="noopener noreferrer"` — безопасность для target="_blank"
- `download` — скачать файл вместо перехода
- `title` — всплывающая подсказка

**Типы путей:**
- Абсолютные: `https://example.com/page`
- Относительные: `/page`, `../page`, `page.html`
- Якоря: `#section-id` — переход внутри страницы
- Mailto: `mailto:user@example.com`
- Tel: `tel:+79991234567`

## Пример кода
```html
<!-- Абсолютная ссылка -->
<a href="https://developer.mozilla.org/" target="_blank" rel="noopener noreferrer">
  MDN Web Docs ↗
</a>

<!-- Относительная ссылка -->
<a href="/about">О компании</a>

<!-- Якорь на странице -->
<a href="#section-faq">Перейти к FAQ</a>

<!-- Скачивание файла -->
<a href="/files/manual.pdf" download>Скачать руководство</a>

<!-- Email и телефон -->
<a href="mailto:info@example.com">Написать нам</a>
<a href="tel:+79991234567">+7 (999) 123-45-67</a>

<!-- Кнопка-ссылка -->
<a href="/register" class="button">Зарегистрироваться</a>

<!-- Ссылка с изображением -->
<a href="/gallery/photo1.jpg">
  <img src="thumb.jpg" alt="Фото 1">
</a>
```

## CSS для ссылок
```css
/* Порядок важен: LVHA */
a:link { color: #6366f1; }          /* непосещённая */
a:visited { color: #8b5cf6; }       /* посещённая */
a:hover { color: #4f46e5; }         /* наведение */
a:active { color: #4338ca; }        /* нажатие */

/* Ссылка-кнопка */
.button {
  display: inline-block;
  padding: 0.75rem 1.5rem;
  background: #6366f1;
  color: white;
  text-decoration: none;
  border-radius: 0.5rem;
  transition: background 0.2s;
}
.button:hover { background: #4f46e5; }
```

## Практические задания
1. Создайте навигационное меню с 4 ссылками
2. Сделайте якорь для секции "Контакты" внизу страницы
3. Добавьте ссылку на внешний сайт, открывающуюся в новой вкладке
4. Создайте ссылку для скачивания файла

## Edge Cases
- `target="_blank"` без `rel="noopener"` — уязвимость (tabnapping)
- Якоря работают только с элементами, у которых есть `id`
- Ссылка вида `href="#"` прокручивает вверх страницы

## Резюме
Ссылки — основа навигации. Используйте относительные пути для внутренних страниц, абсолютные для внешних. Для якорей используйте id целевого элемента. target="_blank" требует rel="noopener noreferrer".
LESSON_DATA,
        ],
        [
            'title' => '2.3 Списки: ul, ol, dl и вложенные структуры',
            'slug' => 'html-m3-l3',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Списки: ul, ol, dl и вложенные структуры

## Теоретическая часть

HTML предоставляет три типа списков: **ul (Unordered List)** — маркированный список, **ol (Ordered List)** — нумерованный, **dl (Description List)** — список описаний.

**Атрибуты ol:**
- `type="1"` — арабские цифры (по умолчанию)
- `type="A"` — прописные латинские буквы
- `type="a"` — строчные латинские буквы
- `type="I"` — римские цифры (прописные)
- `type="i"` — римские цифры (строчные)
- `start="5"` — начальное значение
- `reversed` — обратный порядок

Списки можно вкладывать друг в друга для создания многоуровневых структур.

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

<!-- Вложенные списки (меню) -->
<ul>
  <li>Фрукты
    <ul>
      <li>Яблоки</li>
      <li>Бананы</li>
    </ul>
  </li>
  <li>Овощи
    <ul>
      <li>Морковь</li>
      <li>Картофель</li>
    </ul>
  </li>
</ul>
```

## Практические задания
1. Создайте комбинированное меню с вложенными ul
2. Используйте ol с атрибутами type="A" и start="5"
3. Составьте глоссарий из 5 терминов через dl

## Резюме
ul для неупорядоченных, ol для упорядоченных, dl для пар термин-определение. Вложенные списки создают многоуровневые структуры.
LESSON_DATA,
        ],

        // QUIZ: Текст и гипертекст
        [
            'title' => '📝 Тест: Текст и гипертекст',
            'slug' => 'quiz-html-m2',
            'type' => 'quiz',
            'sort_order' => 6,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Текст и гипертекст',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Сколько уровней заголовков в HTML?', 'type' => 'single', 'options' => ['3', '6', '5'], 'correct_answer' => 1, 'explanation' => '6 уровней: h1-h6.', 'xp' => 5],
                    ['question' => 'Какой тег для важного текста семантически?', 'type' => 'single', 'options' => ['b', 'i', 'strong'], 'correct_answer' => 2, 'explanation' => 'strong — семантически важный текст.', 'xp' => 10],
                    ['question' => 'Какой список для глоссария?', 'type' => 'single', 'options' => ['ul', 'ol', 'dl'], 'correct_answer' => 2, 'explanation' => 'dl — description list.', 'xp' => 5],
                    ['question' => 'Зачем нужен rel="noopener" в ссылке?', 'type' => 'single', 'options' => ['Для SEO', 'Для безопасности при target="_blank"', 'Для ускорения'], 'correct_answer' => 1, 'explanation' => 'noopener предотвращает доступ к window.opener.', 'xp' => 15],
                    ['question' => 'Какой тег для предварительно форматированного кода?', 'type' => 'single', 'options' => ['code', 'pre', 'samp'], 'correct_answer' => 1, 'explanation' => 'pre сохраняет пробелы и переносы.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 3: ИЗОБРАЖЕНИЯ И МУЛЬТИМЕДИА =====================
        [
            'title' => '3.1 Изображения: форматы и оптимизация',
            'slug' => 'html-m4-l1',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Изображения: форматы и оптимизация

## Теоретическая часть

Изображения — важнейшая часть веба. Каждый формат имеет своё назначение:

| Формат | Сжатие | Прозрачность | Анимация | Для чего |
|--------|--------|-------------|----------|----------|
| JPEG | С потерями | Нет | Нет | Фотографии |
| PNG | Без потерь | Да | Нет | Графика, иконки |
| WebP | Оба | Да | Да | Современная замена JPEG/PNG |
| AVIF | Лучшее | Да | Да | Новейший формат |
| SVG | Вектор | Да | Да | Иконки, логотипы |

**Атрибуты изображения:**
- `src` — путь к изображению
- `alt` — альтернативный текст (обязателен для доступности!)
- `width` / `height` — размеры (для предотвращения CLS)
- `loading="lazy"` — ленивая загрузка
- `srcset` — набор разрешений для адаптивности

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
  <img src="diagram.png" alt="Диаграмма архитектуры">
  <figcaption>Рис. 1: Архитектура веб-приложения</figcaption>
</figure>
```

## Практические задания
1. Создайте галерею из 3 изображений с lazy loading
2. Используйте picture для поддержки WebP/AVIF
3. Добавьте figure с figcaption для каждого изображения
4. Настройте srcset для разных разрешений экрана

## Резюме
JPEG для фото, PNG для прозрачности, SVG для векторной, WebP/AVIF как современная замена. srcset для адаптивности, lazy loading для производительности. Alt обязателен для доступности.
LESSON_DATA,
        ],
        [
            'title' => '3.2 Видео и аудио: элементы HTML5',
            'slug' => 'html-m4-l2',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Видео и аудио: элементы HTML5

## Теоретическая часть

HTML5 представил нативные элементы `<video>` и `<audio>` для встраивания мультимедиа без Flash.

**Атрибуты video:** controls, autoplay (требует muted!), loop, muted, poster, preload

**Форматы видео:**
| Формат | Кодек | Браузеры |
|--------|-------|----------|
| MP4 | H.264 | Все |
| WebM | VP8/VP9 | Chrome, Firefox, Opera |

**Субтитры через `<track>`** в формате WebVTT (.vtt):
```vtt
WEBVTT
1
00:00:01.000 --> 00:00:04.000
Добро пожаловать на курс!
```

## Пример кода
```html
<!-- Видеоплеер с субтитрами -->
<video controls width="100%" poster="preview.jpg" preload="metadata">
  <source src="video.mp4" type="video/mp4">
  <source src="video.webm" type="video/webm">
  <track kind="subtitles" src="subs.vtt" srclang="ru" label="Русский" default>
  <p>Ваш браузер не поддерживает видео.</p>
</video>

<!-- Аудиоплеер -->
<audio controls preload="metadata">
  <source src="podcast.mp3" type="audio/mpeg">
  <source src="podcast.ogg" type="audio/ogg">
</audio>

<!-- YouTube (iframe) -->
<div style="position: relative; padding-bottom: 56.25%; height: 0;">
  <iframe style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"
    src="https://www.youtube.com/embed/dQw4w9WgXcQ"
    title="Видеоурок" frameborder="0"
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
    allowfullscreen>
  </iframe>
</div>

<!-- JavaScript API -->
<script>
  const video = document.getElementById('myVideo');
  video.play();
  video.pause();
  video.currentTime = 30; // перемотка
  video.volume = 0.5;     // громкость
</script>
```

## Практические задания
1. Создайте HTML-страницу с видеоплеером (MP4 + WebM)
2. Добавьте субтитры на русском через track
3. Вставьте YouTube видео с соотношением 16:9
4. Добавьте JavaScript кнопки управления (play/pause, ±10с)

## Резюме
video и audio — нативные элементы HTML5. Указывайте несколько форматов (MP4 + WebM). autoplay требует muted. Субтитры через track в формате WebVTT.
LESSON_DATA,
        ],

        // ===================== MODULE 4: ТАБЛИЦЫ =====================
        [
            'title' => '4.1 Таблицы: структура, thead, tbody, tfoot',
            'slug' => 'html-m5-l1',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Таблицы: структура, thead, tbody, tfoot

## Теоретическая часть

HTML-таблицы предназначены для отображения **табличных данных**. НЕ используйте таблицы для вёрстки — для этого есть Flexbox и Grid.

**Структура таблицы:**
- `<table>` — контейнер таблицы
- `<caption>` — заголовок таблицы
- `<thead>` — шапка (заголовки колонок)
- `<tbody>` — тело (данные)
- `<tfoot>` — подвал (итоги)
- `<colgroup>` — стилизация колонок
- `<tr>` — строка
- `<th>` — ячейка-заголовок
- `<td>` — ячейка данных

**Объединение ячеек:**
- `colspan` — объединение по горизонтали (колонки)
- `rowspan` — объединение по вертикали (строки)

**Атрибут scope для доступности:**
- `scope="col"` — заголовок колонки
- `scope="row"` — заголовок строки

## Пример кода
```html
<table>
  <caption>Квартальные продажи 2024</caption>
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
      <th scope="row">Q1</th>
      <td>100 000₽</td>
      <td>120 000₽</td>
    </tr>
    <tr>
      <th scope="row">Q2</th>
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

## CSS для таблиц
```css
table {
  width: 100%;
  border-collapse: collapse;
  font-family: system-ui;
}
th, td {
  padding: 0.75rem 1rem;
  text-align: left;
  border-bottom: 1px solid #e2e8f0;
}
th { background: #f8fafc; font-weight: 600; }
tr:hover { background: #f1f5f9; }
tr:nth-child(even) { background: #f8fafc; }
```

## Практические задания
1. Создайте таблицу расписания (дни × время)
2. Используйте colspan для объединения ячеек
3. Добавьте colgroup для стилизации колонок
4. Стилизуйте таблицу: зебра, hover, скругления

## Резюме
Таблицы — только для табличных данных. `<caption>` — заголовок. thead/tbody/tfoot — секции. colspan/rowspan — объединение. scope — для доступности.
LESSON_DATA,
        ],

        // ===================== MODULE 5: ФОРМЫ =====================
        [
            'title' => '5.1 Формы: form, method, action',
            'slug' => 'html-m6-l1',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Формы: form, method, action

## Теоретическая часть

Формы — основной способ сбора данных от пользователя.

**Атрибуты form:**
- `action` — URL отправки данных
- `method` — GET (в URL) или POST (в теле запроса)
- `enctype` — для файлов: `multipart/form-data`

**Типы input:** text, email, password, number, tel, url, search, date, time, color, range, file, checkbox, radio, hidden

**Группировка:** `<fieldset>` + `<legend>` для логической группировки полей. `<label>` связывается с input через `for`/`id`.

**Валидация:** required, minlength, maxlength, pattern (регулярное выражение), min, max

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
    <input type="password" id="pass" name="pass" required minlength="8"
           pattern="(?=.*[A-Z])(?=.*[0-9]).{8,}">

    <label for="age">Возраст:</label>
    <input type="number" id="age" name="age" min="18" max="120">

    <label for="country">Страна:</label>
    <select id="country" name="country">
      <optgroup label="СНГ">
        <option value="ru">Россия</option>
        <option value="kz">Казахстан</option>
      </optgroup>
      <optgroup label="Европа">
        <option value="de">Германия</option>
      </optgroup>
    </select>

    <label>
      <input type="checkbox" name="agree" required>
      Согласен с условиями
    </label>

    <label>Пол:
      <input type="radio" name="gender" value="male"> Мужской
      <input type="radio" name="gender" value="female"> Женский
    </label>

    <label for="bio">О себе:</label>
    <textarea id="bio" name="bio" rows="4" maxlength="500"></textarea>

    <button type="submit">Зарегистрироваться</button>
  </fieldset>
</form>
```

## Валидация через JavaScript
```javascript
const form = document.querySelector('form');
form.addEventListener('submit', (e) => {
  e.preventDefault();
  const data = new FormData(form);
  console.log(Object.fromEntries(data));
});
```

## Практические задания
1. Создайте форму регистрации с 5+ разными типами полей
2. Добавьте HTML5-валидацию (required, pattern, minlength)
3. Сгруппируйте поля с fieldset и legend
4. Добавьте выпадающий список с optgroup

## Резюме
GET для поиска, POST для отправки. fieldset для группировки. Всегда указывайте name у input. Комбинируйте клиентскую и серверную валидацию.
LESSON_DATA,
        ],

        // QUIZ: Формы
        [
            'title' => '📝 Тест: Формы и таблицы',
            'slug' => 'quiz-html-m5',
            'type' => 'quiz',
            'sort_order' => 11,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Формы и таблицы',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой метод для отправки файлов?', 'type' => 'single', 'options' => ['GET', 'POST', 'PUT'], 'correct_answer' => 1, 'explanation' => 'POST с enctype="multipart/form-data".', 'xp' => 5],
                    ['question' => 'Какой атрибут делает поле обязательным?', 'type' => 'single', 'options' => ['mandatory', 'required', 'obligatory'], 'correct_answer' => 1, 'explanation' => 'required — обязательное поле.', 'xp' => 5],
                    ['question' => 'Какой элемент группирует поля формы?', 'type' => 'single', 'options' => ['group', 'fieldset', 'section'], 'correct_answer' => 1, 'explanation' => 'fieldset группирует поля формы.', 'xp' => 5],
                    ['question' => 'Что такое colspan?', 'type' => 'single', 'options' => ['Объединение строк', 'Объединение колонок', 'Стиль колонки'], 'correct_answer' => 1, 'explanation' => 'colspan объединяет ячейки по горизонтали.', 'xp' => 10],
                    ['question' => 'Какой элемент для заголовка таблицы?', 'type' => 'single', 'options' => ['thead', 'header', 'head'], 'correct_answer' => 0, 'explanation' => 'thead содержит заголовки колонок.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 6: СЕМАНТИЧЕСКАЯ ВЁРСТКА =====================
        [
            'title' => '6.1 Семантические теги HTML5',
            'slug' => 'html-m7-l1',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Семантические теги HTML5

## Теоретическая часть

Семантические теги придают смысл структуре страницы, улучшая SEO, доступность и читаемость кода.

**Основные семантические теги:**
- `<header>` — шапка страницы или раздела
- `<nav>` — навигационное меню
- `<main>` — основной контент (один на страницу)
- `<article>` — независимая статья/запись
- `<section>` — логический раздел
- `<aside>` — боковая панель (доп. контент)
- `<footer>` — подвал страницы или раздела

**Правило:** используйте div/span только когда нет подходящего семантического тега.

## Пример кода
```html
<body>
  <header>
    <nav aria-label="Главное меню">
      <ul>
        <li><a href="/">Главная</a></li>
        <li><a href="/about">О нас</a></li>
        <li><a href="/blog">Блог</a></li>
        <li><a href="/contact">Контакты</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <article>
      <h1>Заголовок статьи</h1>
      <p>Дата публикации: <time datetime="2024-01-15">15 января 2024</time></p>

      <section>
        <h2>Раздел 1</h2>
        <p>Содержание раздела...</p>
      </section>

      <section>
        <h2>Раздел 2</h2>
        <p>Содержание раздела...</p>
      </section>
    </article>

    <aside>
      <h2>Боковая панель</h2>
      <ul>
        <li><a href="#">Связанная статья 1</a></li>
        <li><a href="#">Связанная статья 2</a></li>
      </ul>
    </aside>
  </main>

  <footer>
    <p>&copy; 2024 DevAcademy. Все права защищены.</p>
    <address>г. Москва, ул. Программистов, д. 42</address>
  </footer>
</body>
```

## Преимущества семантики
1. **SEO** — поисковики лучше понимают структуру
2. **Accessibility** — скринридеры навигируют по landmarks
3. **Читаемость** — код становится самодокументируемым
4. **Будущее** — браузеры могут добавлять спец. возможности

## Практические задания
1. Создайте страницу блога с семантической разметкой
2. Используйте header, nav, main, article, section, aside, footer
3. Добавьте time для дат, address для контактов
4. Проверьте семантику через Lighthouse

## Резюме
Семантические теги улучшают SEO, доступность и читаемость. Используйте их по назначению. div — крайнее средство, когда нет подходящего тега.
LESSON_DATA,
        ],
        [
            'title' => '6.2 Доступность (A11Y): ARIA и WCAG',
            'slug' => 'html-m7-l2',
            'type' => 'text',
            'sort_order' => 13,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Доступность (A11Y): ARIA и WCAG

## Теоретическая часть

**Доступность (Accessibility, A11Y)** — создание сайтов, которыми могут пользоваться люди с ограниченными возможностями.

**WCAG принципы (POUR):**
- **Perceivable** (Воспринимаемый) — контент должен быть представлен так, чтобы его могли воспринимать все органы чувств
- **Operable** (Управляемый) — интерфейс должен работать с клавиатурой и голосом
- **Understandable** (Понятный) — контент и интерфейс должны быть понятны
- **Robust** (Надёжный) — контент должен корректно работать в разных браузерах и устройствах

**Уровни соответствия:** A (мин.), AA (рекомендуется), AAA (высокий)

**ARIA-атрибуты:**
- `aria-label` — метка для элемента без текста
- `aria-describedby` — описание элемента
- `aria-expanded` — состояние раскрытия
- `aria-current` — текущий элемент (страница, шаг)
- `role` — роль элемента (button, navigation, alert)
- `aria-live` — область с динамическим контентом

**Правило:** Не используйте ARIA, если есть нативный HTML-элемент.

## Пример кода
```html
<!-- Кнопка-иконка с aria-label -->
<button aria-label="Закрыть" onclick="closeModal()">
  <svg aria-hidden="true" width="24" height="24">
    <path d="M6 6l12 12M18 6l-12 12"/>
  </svg>
</button>

<!-- Навигация с aria-current -->
<nav aria-label="Breadcrumb">
  <ol>
    <li><a href="/">Главная</a></li>
    <li><a href="/courses">Курсы</a></li>
    <li><a href="/courses/html" aria-current="page">HTML</a></li>
  </ol>
</nav>

<!-- Динамическая область -->
<div role="alert" aria-live="assertive">
  Важная ошибка!
</div>

<!-- Аккордеон -->
<button aria-expanded="false" aria-controls="section1">
  Раздел 1
</button>
<div id="section1" hidden>
  <p>Содержимое раздела...</p>
</div>
```

## Проверка доступности
1. **Lighthouse** в Chrome DevTools
2. **axe DevTools** — расширение для браузера
3. **WAVE** — онлайн-инструмент
4. **Tab-навигация** — проверьте, что все элементы достижимы с клавиатуры

## Практические задания
1. Добавьте aria-label к иконкам и кнопкам без текста
2. Реализуйте хлебные крошки с aria-current
3. Проверьте текущую страницу через Lighthouse → Accessibility

## Резюме
A11Y — необходимость, а не опция. WCAG задаёт стандарты (уровень AA — цель). ARIA дополняет HTML, не заменяет его. Проверяйте через Lighthouse и axe.
LESSON_DATA,
        ],

        // QUIZ: Доступность
        [
            'title' => '📝 Тест: Семантика и доступность',
            'slug' => 'quiz-html-m7',
            'type' => 'quiz',
            'sort_order' => 14,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Семантика и доступность',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое A11Y?', 'type' => 'single', 'options' => ['API', 'Accessibility', 'Art 11'], 'correct_answer' => 1, 'explanation' => 'A11Y — Accessibility (11 букв между A и Y).', 'xp' => 5],
                    ['question' => 'Какой уровень WCAG рекомендуется?', 'type' => 'single', 'options' => ['A', 'AA', 'AAA'], 'correct_answer' => 1, 'explanation' => 'AA — рекомендуемый уровень.', 'xp' => 10],
                    ['question' => 'Для чего aria-label?', 'type' => 'single', 'options' => ['Стилизация', 'Метка для скринридера', 'Валидация'], 'correct_answer' => 1, 'explanation' => 'aria-label — альтернативная метка для скринридера.', 'xp' => 10],
                    ['question' => 'Какой тег для навигации?', 'type' => 'single', 'options' => ['nav', 'menu', 'links'], 'correct_answer' => 0, 'explanation' => 'nav — семантический элемент навигации.', 'xp' => 5],
                    ['question' => 'Что означает POUR?', 'type' => 'single', 'options' => ['Принципы WCAG', 'Типы тегов', 'Методы CSS'], 'correct_answer' => 0, 'explanation' => 'Perceivable, Operable, Understandable, Robust.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 7: ПРОДВИНУТЫЕ ВОЗМОЖНОСТИ =====================
        [
            'title' => '7.1 Web Storage API: localStorage и sessionStorage',
            'slug' => 'html-m8-l1',
            'type' => 'text',
            'sort_order' => 15,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Web Storage API: localStorage и sessionStorage

## Теоретическая часть

Web Storage предоставляет два механизма хранения данных на стороне клиента:

| Хранилище | Время жизни | Доступность | Лимит |
|-----------|-------------|-------------|-------|
| localStorage | Постоянно | Все вкладки того же origin | 5-10 MB |
| sessionStorage | До закрытия вкладки | Только вкладка | 5-10 MB |

**Методы:** setItem(key, value), getItem(key), removeItem(key), clear()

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

// sessionStorage для временных данных
sessionStorage.setItem('form_data', JSON.stringify({
  name: document.getElementById('name').value,
  email: document.getElementById('email').value
}));
</script>
```

## Практические задания
1. Создайте переключатель темы (светлая/тёмная) с сохранением в localStorage
2. Сделайте форму, которая сохраняет введённые данные в sessionStorage
3. Реализуйте заметки (CRUD) с сохранением в localStorage

## Резюме
localStorage для постоянных данных, sessionStorage для сессии. Используйте JSON.parse/stringify для объектов. Для больших объёмов — IndexedDB.
LESSON_DATA,
        ],
        [
            'title' => '7.2 Canvas: программирование 2D-графики',
            'slug' => 'html-m8-l2',
            'type' => 'text',
            'sort_order' => 16,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Canvas: программирование 2D-графики

## Теоретическая часть

**Canvas** — HTML-элемент для программного рисования 2D-графики через JavaScript. В отличие от SVG (векторная), Canvas — растровая (пиксельная) графика.

**Основы:**
```javascript
const canvas = document.getElementById('myCanvas');
const ctx = canvas.getContext('2d');
```

**Методы рисования:**
- `fillRect(x, y, w, h)` — залитый прямоугольник
- `strokeRect(x, y, w, h)` — контур
- `clearRect(x, y, w, h)` — очистка
- `beginPath()` — начать путь
- `moveTo(x, y)` — переместить перо
- `lineTo(x, y)` — линия
- `arc(x, y, r, startAngle, endAngle)` — дуга/окружность
- `fill()` / `stroke()` — залить/обвести

**Анимация через requestAnimationFrame:**
```javascript
function animate() {
  ctx.clearRect(0, 0, canvas.width, canvas.height);
  // рисуем
  requestAnimationFrame(animate);
}
animate();
```

## Пример кода
```html
<canvas id="chart" width="500" height="300"></canvas>
<script>
  const ctx = document.getElementById('chart').getContext('2d');
  const data = [120, 200, 150, 80, 300, 250];
  const barWidth = 60, gap = 20;
  const max = Math.max(...data);

  data.forEach((value, i) => {
    const height = (value / max) * 250;
    const x = i * (barWidth + gap) + 30;
    const y = 280 - height;

    ctx.fillStyle = ['#6366f1','#8b5cf6','#a855f7','#d946ef','#ec4899','#f43f5e'][i];
    ctx.fillRect(x, y, barWidth, height);

    ctx.fillStyle = '#333';
    ctx.font = '12px sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText(value, x + barWidth / 2, y - 5);
  });
</script>
```

## Практические задания
1. Нарисуйте домик (прямоугольник + треугольная крыша + окно)
2. Создайте анимацию падающих звёзд
3. Нарисуйте шахматную доску 8×8

## Edge Cases
- Размер canvas задаётся атрибутами (width/height), а не CSS
- Для Retina: `canvas.width = width * devicePixelRatio`
- Canvas не имеет обработчиков — вычисляйте координаты сами

## Резюме
Canvas — программное рисование растровой графики. getContext('2d') для 2D. requestAnimationFrame для анимации. Canvas подходит для: графиков, игр, визуализации.
LESSON_DATA,
        ],
        [
            'title' => '7.3 SEO: мета-теги, Open Graph, Schema.org',
            'slug' => 'html-m8-l3',
            'type' => 'text',
            'sort_order' => 17,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# SEO: мета-теги, Open Graph, Schema.org

## Теоретическая часть

**SEO (Search Engine Optimization)** — оптимизация сайта для поисковых систем. Начинается с правильной HTML-разметки.

### Критические мета-теги
```html
<head>
  <title>Курс HTML для начинающих | DevAcademy (50-60 символов)</title>
  <meta name="description" content="Полный курс HTML5: 8 модулей, практика, тесты. (150-160 символов)">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="https://devacademy.com/courses/html">
</head>
```

### Open Graph (для соцсетей)
```html
<meta property="og:title" content="Курс HTML — полное руководство">
<meta property="og:description" content="8 модулей, 28 уроков, практика.">
<meta property="og:image" content="https://devacademy.com/og-html.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:url" content="https://devacademy.com/courses/html">
<meta property="og:type" content="website">
<meta property="og:locale" content="ru_RU">
```

### JSON-LD (Schema.org) — структурированные данные
```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "HTML: Фундаментальный курс веб-разработки",
  "description": "Полный курс HTML5 с практическими заданиями",
  "provider": { "@type": "Organization", "name": "DevAcademy" },
  "numberOfLessons": 28,
  "inLanguage": "ru"
}
</script>
```

### Техническое SEO
- Один `<h1>` на странице с главной ключевой фразой
- Semantic URL: `/courses/html-ot-nulya-do-pro` вместо `/page.php?id=42`
- Alt-тексты для изображений
- Быстрая загрузка (PageSpeed Insights)

## Практические задания
1. Добавьте Open Graph мета-теги для социальных сетей
2. Создайте JSON-LD разметку Course
3. Проверьте через Google Rich Results Test
4. Оптимизируйте скорость через PageSpeed Insights

## Резюме
title (50-60 символов) и meta description (150-160) — основа SEO. Open Graph для соцсетей. JSON-LD (Schema.org) для структурированных данных. Semantic URL и alt тексты.
LESSON_DATA,
        ],

        // ФИНАЛЬНЫЙ ТЕСТ
        [
            'title' => '📝 Финальный тест: HTML',
            'slug' => 'quiz-html-final',
            'type' => 'quiz',
            'sort_order' => 18,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Финальный тест: HTML',
                'passing_score' => 80,
                'questions' => [
                    ['question' => 'Какой элемент HTML5 для навигации?', 'type' => 'single', 'options' => ['nav', 'menu', 'links'], 'correct_answer' => 0, 'explanation' => 'nav — семантический элемент для навигации.', 'xp' => 10],
                    ['question' => 'Что такое DOM?', 'type' => 'single', 'options' => ['Язык разметки', 'Объектная модель документа', 'База данных'], 'correct_answer' => 1, 'explanation' => 'Document Object Model.', 'xp' => 10],
                    ['question' => 'Какое хранилище сохраняет данные после закрытия?', 'type' => 'single', 'options' => ['sessionStorage', 'localStorage', 'Cookies'], 'correct_answer' => 1, 'explanation' => 'localStorage хранит постоянно.', 'xp' => 10],
                    ['question' => 'Для чего нужен alt атрибут?', 'type' => 'single', 'options' => ['Для SEO', 'Для доступности', 'Оба варианта'], 'correct_answer' => 2, 'explanation' => 'alt важен и для SEO, и для доступности (скринридеры).', 'xp' => 10],
                    ['question' => 'Какой тег для видео в HTML5?', 'type' => 'single', 'options' => ['media', 'video', 'movie'], 'correct_answer' => 1, 'explanation' => 'video — нативный элемент для видео.', 'xp' => 10],
                    ['question' => 'Что такое quirks mode?', 'type' => 'single', 'options' => ['Режим совместимости', 'Быстрый режим', 'Режим отладки'], 'correct_answer' => 0, 'explanation' => 'Quirks mode — режим совместимости со старыми браузерами.', 'xp' => 15],
                    ['question' => 'Как открыть ссылку в новой вкладке?', 'type' => 'single', 'options' => ['target="_blank"', 'rel="new"', 'href="_blank"'], 'correct_answer' => 0, 'explanation' => 'target="_blank" открывает ссылку в новой вкладке.', 'xp' => 5],
                    ['question' => 'Сколько заголовков h1 должно быть на странице?', 'type' => 'single', 'options' => ['Один', 'Несколько', 'Не обязательно'], 'correct_answer' => 0, 'explanation' => 'Рекомендуется один h1 на страницу.', 'xp' => 5],
                    ['question' => 'Что такое ARIA?', 'type' => 'single', 'options' => ['Стандарт доступности', 'Язык разметки', 'Протокол'], 'correct_answer' => 0, 'explanation' => 'Accessible Rich Internet Applications.', 'xp' => 15],
                    ['question' => 'Какой формат изображения векторный?', 'type' => 'single', 'options' => ['JPEG', 'PNG', 'SVG'], 'correct_answer' => 2, 'explanation' => 'SVG — масштабируемая векторная графика.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
    ],
];
