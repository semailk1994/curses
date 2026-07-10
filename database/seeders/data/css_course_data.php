<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 4,
        'title' => 'CSS: Фундаментальный курс стилизации',
        'slug' => 'css-ot-nulya-do-pro',
        'description' => 'Глубокое погружение в CSS: селекторы и специфичность, Flexbox и Grid, анимации, адаптивный дизайн, CSS-переменные. 8 модулей, 20 уроков с практикой.',
        'full_description' => <<<'COURSE_DATA'
## О курсе

CSS — это язык, превращающий скучный HTML в красивые, адаптивные и интерактивные веб-страницы. Без CSS веб был бы просто чёрным текстом на белом фоне.

## Программа курса

### Модуль 1: Основы CSS
- Что такое CSS и способы подключения
- Селекторы: базовые, комбинированные, псевдоклассы
- Специфичность и каскад
- Наследование и сброс стилей

### Модуль 2: Box Model и типографика
- Box Model: content, padding, border, margin
- Схлопывание margin'ов
- Типографика: шрифты, размеры, интервалы
- Цвета, фон, градиенты

### Модуль 3: Позиционирование и Layout
- Position: static, relative, absolute, fixed, sticky
- z-index и контекст наложения
- Display: block, inline, inline-block, none

### Модуль 4: Flexbox
- Основные оси и выравнивание
- Flex-grow, flex-shrink, flex-basis
- Практические паттерны

### Модуль 5: CSS Grid
- Двумерная сетка
- Grid-template, grid-area
- Адаптивные сетки

### Модуль 6: Адаптивность
- Media Queries и mobile-first
- Адаптивная типографика
- prefers-color-scheme, prefers-reduced-motion

### Модуль 7: Анимации
- Transitions и Transform
- @keyframes анимации
- Производительность (60fps)

### Модуль 8: Продвинутые техники
- CSS-переменные (Custom Properties)
- Методология BEM
- Темизация (светлая/тёмная тема)
COURSE_DATA,
        'level' => 'beginner',
        'language' => 'ru',
        'price' => 0,
        'subscription_required' => true,
        'duration' => 8000,
        'lessons_count' => 20,
        'featured' => true,
        'featured_image' => '/curses/css.png',
        'status' => 'published',
        'published_at' => 'now',
        'requirements' => json_encode([
            'Базовое знание HTML',
            'VS Code или любой редактор',
            'Браузер с DevTools',
        ], JSON_UNESCAPED_UNICODE),
        'what_you_will_learn' => json_encode([
            'Уверенно использовать селекторы и управлять специфичностью',
            'Строить макеты на Flexbox и Grid',
            'Создавать адаптивные дизайны (mobile-first)',
            'Работать с анимациями и трансформациями',
            'Использовать CSS-переменные для темизации',
            'Применять методологию BEM',
        ], JSON_UNESCAPED_UNICODE),
        'target_audience' => json_encode([
            'Начинающие верстальщики',
            'HTML-разработчики',
            'Фронтенд-новички',
        ], JSON_UNESCAPED_UNICODE),
        'technologies' => ['html-css'],
    ],

    'lessons' => [
        // ===================== MODULE 1: ОСНОВЫ CSS =====================
        [
            'title' => '1.1 Что такое CSS и способы подключения',
            'slug' => 'css-m1-l1',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'LESSON_DATA'
# Что такое CSS и способы подключения

## Теоретическая часть

**CSS (Cascading Style Sheets)** — каскадные таблицы стилей. Язык описания внешнего вида HTML-документа. CSS отделяет содержимое (HTML) от представления (стили).

**Три способа подключения:**

**1. Внешний файл (рекомендуется):** Подключается через `<link>` в `<head>`. Кэшируется браузером.
```html
<head>
    <link rel="stylesheet" href="styles.css">
</head>
```

**2. Внутренний стиль:** CSS-правила внутри `<style>` в `<head>`.
```html
<head>
    <style>
        body { font-family: sans-serif; margin: 0; }
        h1 { color: #333; }
    </style>
</head>
```

**3. Инлайн-стили:** Через атрибут `style` на элементе. Высокая специфичность.
```html
<h1 style="color: blue;">Заголовок</h1>
```

**Синтаксис CSS-правила:**
```css
селектор {
    свойство: значение;
}
```

## Пример кода
```css
body {
    font-family: 'Inter', system-ui, sans-serif;
    margin: 0;
    padding: 20px;
    background-color: #f8fafc;
    color: #1e293b;
    line-height: 1.6;
}

h1 {
    color: #6366f1;
    font-size: 2.5rem;
    font-weight: 700;
    text-align: center;
}

.card {
    background: #ffffff;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    transition: box-shadow 0.3s ease;
}

.card:hover {
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}
```

## Практические задания
1. Подключите CSS всеми тремя способами, сравните
2. Напишите правило для body: шрифт, цвет фона и текста
3. Создайте класс .card с фоном, скруглениями и тенью
4. В DevTools → Styles посмотрите применяемые стили

## Резюме
Внешний файл — лучший способ для production. Используйте link вместо @import. Синтаксис: селектор { свойство: значение; }.
LESSON_DATA,
        ],
        [
            'title' => '1.2 Селекторы: базовые, комбинированные, псевдоклассы',
            'slug' => 'css-m1-l2',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'LESSON_DATA'
# Селекторы: базовые, комбинированные, псевдоклассы

## Теоретическая часть

Селекторы определяют, к каким HTML-элементам применять CSS-правила.

**Базовые селекторы:**
- `p` — по имени элемента (тега)
- `.class` — по классу
- `#id` — по идентификатору (уникален)
- `*` — универсальный (все элементы)
- `[type="text"]` — по атрибуту
- `a[href^="https"]` — атрибут начинается с...

**Комбинированные селекторы:**
- `nav > ul` — дочерний (прямой потомок)
- `nav ul` — потомок (любой вложенный)
- `h2 + p` — соседний (следующий)
- `h2 ~ p` — братский (все следующие)

**Псевдоклассы для состояний:**
- `:hover` — наведение курсора
- `:focus` — фокус (tab, клик)
- `:active` — момент нажатия
- `:visited` — посещённая ссылка

**Структурные псевдоклассы:**
- `:first-child` — первый среди siblings
- `:last-child` — последний
- `:nth-child(2n)` — каждый чётный
- `:nth-child(3n+1)` — каждый третий с первого
- `:not(.class)` — отрицание

**Псевдоэлементы:**
- `::before` — виртуальный элемент перед содержимым
- `::after` — виртуальный элемент после содержимого
- `::selection` — стилизация выделения
- `::first-letter` — первая буква

## Пример кода
```css
/* Базовые селекторы */
p { color: #475569; }
.card { border: 1px solid #e2e8f0; }
#header { background: #1e293b; }

/* Комбинированные */
nav > ul { display: flex; gap: 1rem; }
h2 + p { font-size: 1.125rem; font-weight: 500; }

/* Псевдоклассы */
.button:hover { transform: translateY(-1px); }
input:focus { outline: 2px solid #6366f1; outline-offset: 2px; }
li:first-child { font-weight: bold; }
li:nth-child(even) { background: #f1f5f9; }

/* Псевдоэлементы */
.quote::before { content: "«"; color: #6366f1; }
.quote::after { content: "»"; color: #6366f1; }
::selection { background: #6366f1; color: white; }
```

## Практические задания
1. Создайте страницу с 5 разными селекторами
2. Используйте :hover и :nth-child() для таблицы
3. Добавьте ::before и ::after к ссылкам

## Edge Cases
- nth-child считает среди всех siblings, nth-of-type — только среди элементов того же типа
- ::before/::after не работают с самозакрывающимися тегами (img, br, input)

## Резюме
Базовые селекторы (тег, класс, ID) для простого выбора. Комбинированные (потомок, дочерний) для точного. Псевдоклассы для состояний. Псевдоэлементы для контента.
LESSON_DATA,
        ],
        [
            'title' => '1.3 Специфичность и каскад',
            'slug' => 'css-m1-l3',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'LESSON_DATA'
# Специфичность и каскад

## Теоретическая часть

Специфичность — порядок приоритета CSS-правил. Когда два правила конфликтуют, побеждает то, у которого выше специфичность.

**Иерархия специфичности:**
| Селектор | Специфичность | Пример |
|----------|--------------|--------|
| !important | Бесконечность | `color: red !important;` |
| Инлайн-стили | 1000 | `<p style="color: red">` |
| ID | 100 | `#header { }` |
| Классы, атрибуты | 10 | `.card`, `[type="text"]` |
| Элементы, псевдоэлементы | 1 | `p`, `::before` |
| Универсальный | 0 | `*` |

**Расчёт специфичности:**
```css
p { color: blue; }                    /* 0-0-1 (1) */
.text { color: green; }              /* 0-1-0 (10) */
#main p { color: red; }              /* 1-0-1 (101) */
#main .text { color: purple; }       /* 1-1-0 (110) */
p.text#main { color: orange; }       /* 1-1-1 (111) */
```

**Каскад:** при равной специфичности применяется последнее по порядку правило.
**Наследование:** свойства font, color, text-align наследуются потомками.

## Пример кода
```css
/* При равной специфичности — побеждает последнее */
p { color: blue; }
p { color: red; }  /* победит это */

/* !important — ломает каскад, избегайте! */
.text { color: green !important; }  /* перезапишет всё */
#main p { color: red; }             /* не сработает */

/* inherit — принудительное наследование */
a { color: inherit; }  /* ссылка наследует цвет родителя */

/* initial — начальное значение */
p { all: initial; }  /* сброс всех свойств */

/* unset — сбрасывает наследуемые на initial, остальные на inherit */
p { all: unset; }
```

## Практические задания
1. Создайте 3 правила с разной специфичностью для одного элемента
2. Посмотрите в DevTools → Styles, какое правило победило
3. Используйте inherit для ссылки, чтобы она наследовала цвет родителя
4. Сбросьте стили с помощью all: unset

## Edge Cases
- Псевдоклассы (:hover) имеют ту же специфичность, что и обычные классы
- :not() не добавляет специфичности, но селекторы внутри — добавляют
- Порядок подключения <link> важен: последний перезаписывает предыдущие

## Резюме
Специфичность: ID (100) > класс (10) > элемент (1). !important ломает каскад — избегайте. Наследование упрощает стилизацию. DevTools показывают приоритеты.
LESSON_DATA,
        ],

        // QUIZ: Основы CSS
        [
            'title' => '📝 Тест: Основы CSS',
            'slug' => 'quiz-css-m1',
            'type' => 'quiz',
            'sort_order' => 3,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест: Основы CSS',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой способ подключения CSS лучший?', 'type' => 'single', 'options' => ['Инлайн', 'Внешний файл', 'Внутренний'], 'correct_answer' => 1, 'explanation' => 'Внешний файл для кэширования.', 'xp' => 5],
                    ['question' => 'Какой селектор имеет приоритет выше?', 'type' => 'single', 'options' => ['.class', '#id', 'element'], 'correct_answer' => 1, 'explanation' => 'ID = 100, класс = 10, элемент = 1.', 'xp' => 10],
                    ['question' => 'Что делает !important?', 'type' => 'single', 'options' => ['Удаляет стиль', 'Перезаписывает всё', 'Создаёт анимацию'], 'correct_answer' => 1, 'explanation' => '!important перезаписывает любые правила.', 'xp' => 10],
                    ['question' => 'Какой псевдоэлемент добавляет контент до элемента?', 'type' => 'single', 'options' => [':before', '::before', ':after'], 'correct_answer' => 1, 'explanation' => '::before добавляет контент перед элементом.', 'xp' => 10],
                    ['question' => 'Какой селектор выбирает все элементы с классом "card"?', 'type' => 'single', 'options' => ['.card', '#card', 'card'], 'correct_answer' => 0, 'explanation' => '.class — селектор по классу.', 'xp' => 5],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 2: BOX MODEL И ТИПОГРАФИКА =====================
        [
            'title' => '2.1 Box Model и box-sizing',
            'slug' => 'css-m2-l1',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Box Model и box-sizing

## Теоретическая часть

**Box Model** — фундаментальная концепция CSS. Каждый элемент — прямоугольный блок, состоящий из:
- **Content** — содержимое (текст, изображение)
- **Padding** — внутренний отступ от содержимого до границы
- **Border** — граница
- **Margin** — внешний отступ от границы до соседних элементов

```
┌─────────────────────────────────────┐
│              Margin                  │
│  ┌───────────────────────────────┐  │
│  │          Border               │  │
│  │  ┌─────────────────────────┐  │  │
│  │  │        Padding          │  │  │
│  │  │  ┌───────────────────┐  │  │  │
│  │  │  │     Content       │  │  │  │
│  │  │  └───────────────────┘  │  │  │
│  │  └─────────────────────────┘  │  │
│  └───────────────────────────────┘  │
└─────────────────────────────────────┘
```

**box-sizing: border-box** — включает padding и border в заданную ширину. Это самый важный CSS-сброс!

```css
/* Стандартное поведение (content-box) */
width: 300px;
padding: 20px;
border: 5px solid;
/* Реальная ширина: 300 + 40 + 10 = 350px */

/* border-box — padding и border ВНУТРИ ширины */
box-sizing: border-box;
width: 300px;
padding: 20px;
border: 5px solid;
/* Реальная ширина: 300px (контент: 250px) */
```

**Схлопывание margin'ов:** вертикальные margin соседних блоков схлопываются — остаётся больший.

```css
.block1 { margin-bottom: 30px; }
.block2 { margin-top: 20px; }
/* Расстояние между блоками: 30px (не 50px!) */
```

## Пример кода
```css
/* Глобальный сброс — обязателен! */
*, *::before, *::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

/* Карточка */
.card {
    width: 300px;
    padding: 1.5rem;
    border: 1px solid #e2e8f0;
    border-radius: 0.5rem;
    margin: 1rem;
    background: white;
}
```

## Практические задания
1. Создайте блоки и поэкспериментируйте с padding/margin
2. Сравните разницу между content-box и border-box в DevTools
3. Создайте 2 блока и проверьте схлопывание margin'ов

## Резюме
Box Model: content → padding → border → margin. border-box включает padding/border в ширину. Вертикальные margin схлопываются. Всегда сбрасывайте box-sizing в начале проекта.
LESSON_DATA,
        ],
        [
            'title' => '2.2 Фон и цвета: background, gradient',
            'slug' => 'css-m2-l2',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Фон и цвета: background, gradient

## Теоретическая часть

**Форматы цветов:**
- HEX: `#6366f1`, `#ff0000`, `#fff`
- RGB: `rgb(99, 102, 241)`
- RGBA: `rgba(99, 102, 241, 0.5)` — с прозрачностью
- HSL: `hsl(239, 84%, 67%)`
- HSLA: `hsla(239, 84%, 67%, 0.5)`

**Background — shorthand:**
```css
background: color image position/size repeat attachment;
background: #f8fafc url('bg.png') center/cover no-repeat fixed;
```

**Градиенты:**
```css
/* Линейный */
background: linear-gradient(135deg, #6366f1, #8b5cf6);

/* Радиальный */
background: radial-gradient(circle, #6366f1, #1e293b);

/* Конический */
background: conic-gradient(from 0deg, #6366f1, #8b5cf6, #d946ef, #6366f1);

/* Множественные фоны */
background:
    linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
    url('hero.jpg') center/cover;
```

## Пример кода
```css
.hero {
    height: 60vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
}

.card {
    background: white;
    border-radius: 8px;
    padding: 1.5rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.overlay {
    background: linear-gradient(
        to top,
        rgba(0, 0, 0, 0.8) 0%,
        transparent 50%
    );
}
```

## Практические задания
1. Создайте блок с линейным градиентом (слева направо)
2. Сделайте hero-секцию с затемнённым фоном
3. Используйте HSL для создания гармоничной палитры

## Резюме
HEX, RGB, HSL — основные форматы цветов. Градиенты создают плавные переходы. background shorthand удобен для комбинирования. CSS-переменные для темизации.
LESSON_DATA,
        ],

        // QUIZ: Box Model
        [
            'title' => '📝 Тест: Box Model',
            'slug' => 'quiz-css-m2',
            'type' => 'quiz',
            'sort_order' => 6,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Box Model',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что делает box-sizing: border-box?', 'type' => 'single', 'options' => ['Удаляет padding', 'Включает padding/border в width', 'Создаёт рамку'], 'correct_answer' => 1, 'explanation' => 'border-box включает padding и border в ширину.', 'xp' => 10],
                    ['question' => 'Какой HEX для белого?', 'type' => 'single', 'options' => ['#000', '#fff', '#333'], 'correct_answer' => 1, 'explanation' => '#fff = #ffffff = белый.', 'xp' => 5],
                    ['question' => 'Что такое схлопывание margin?', 'type' => 'single', 'options' => ['Удвоение', 'Наложение вертикальных', 'Удаление'], 'correct_answer' => 1, 'explanation' => 'Вертикальные margin накладываются.', 'xp' => 10],
                    ['question' => 'Какой порядок Box Model от центра?', 'type' => 'single', 'options' => ['margin-border-padding-content', 'content-padding-border-margin', 'padding-content-margin-border'], 'correct_answer' => 1, 'explanation' => 'Content → Padding → Border → Margin.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 3: ПОЗИЦИОНИРОВАНИЕ =====================
        [
            'title' => '3.1 Позиционирование: static, relative, absolute, fixed',
            'slug' => 'css-m3-l1',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Позиционирование: static, relative, absolute, fixed, sticky

## Теоретическая часть

| Значение | Поведение | Координаты |
|----------|-----------|------------|
| `static` | Обычный поток (по умолчанию) | Не работают |
| `relative` | Относительно своего места | top, right, bottom, left |
| `absolute` | Вырывается из потока, относительно ближайшего relative родителя | top, right, bottom, left |
| `fixed` | Относительно окна браузера | top, right, bottom, left |
| `sticky` | Гибрид: relative + fixed при скролле | top, right, bottom, left |

**z-index** — порядок наложения элементов. Работает только с position не static.

## Пример кода
```css
/* Relative — смещение от своего места */
.card {
    position: relative;
    top: -10px; /* подняли на 10px */
}

/* Absolute — относительно родителя */
.card-badge {
    position: absolute;
    top: -8px;
    right: -8px;
    z-index: 10;
}

/* Fixed — всегда видима */
.header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 100;
    background: white;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

/* Sticky — прилипает при скролле */
.sidebar {
    position: sticky;
    top: 80px; /* отступ от верха */
}
```

## Практические задания
1. Создайте карточку с badge (absolute: top-right)
2. Сделайте фиксированный header с z-index
3. Реализуйте sticky sidebar
4. Создайте модальное окно с затемнением

## Резюме
absolute требует relative родителя. fixed не скроллится. sticky — гибрид. z-index управляет наложением. Всегда задавайте z-index явно.
LESSON_DATA,
        ],

        // ===================== MODULE 4: FLEXBOX =====================
        [
            'title' => '4.1 Flexbox: оси и выравнивание',
            'slug' => 'css-m4-l1',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Flexbox: оси и выравнивание

## Теоретическая часть

**Flexbox** — одномерная модель раскладки (одна ось: горизонтальная или вертикальная).

**Свойства контейнера:**
```css
.container {
    display: flex;
    flex-direction: row;       /* row | column */
    flex-wrap: wrap;           /* nowrap | wrap */
    justify-content: center;   /* главная ось: start, center, end, space-between, space-around, space-evenly */
    align-items: center;       /* поперечная ось: stretch, start, center, end, baseline */
    align-content: center;     /* многострочный */
    gap: 1rem;                 /* отступы между элементами */
}
```

**Свойства элементов:**
```css
.item {
    flex-grow: 1;             /* коэффициент растяжения */
    flex-shrink: 0;           /* коэффициент сжатия */
    flex-basis: auto;         /* базовый размер */
    flex: 1;                  /* сокращение: grow shrink basis */
    align-self: center;       /* индивидуальное выравнивание */
    order: 0;                 /* порядок (по умолч. 0) */
}
```

## Примеры кода
```css
/* Навигация */
.nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Карточки одинаковой высоты */
.card-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
}
.card {
    flex: 1 1 300px;
}

/* Идеальное центрирование */
.centered {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

/* Прижатый футер */
body {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}
main { flex: 1; }
```

## Практические задания
1. Создайте 3 колонки равной ширины с gap
2. Сделайте навигацию с логотипом слева и меню справа
3. Отцентрируйте блок по центру страницы

## Резюме
justify-content по главной оси, align-items по поперечной. flex: grow shrink basis для гибких размеров. gap для отступов. Flexbox идеален для навигации, центрирования, карточек.
LESSON_DATA,
        ],

        // ===================== MODULE 5: GRID =====================
        [
            'title' => '5.1 CSS Grid: двумерная сетка',
            'slug' => 'css-m5-l1',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# CSS Grid: двумерная сетка

## Теоретическая часть

**CSS Grid** — двумерная система раскладки (строки + столбцы одновременно).

**Свойства контейнера:**
```css
.grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);  /* 3 равные колонки */
    grid-template-rows: auto 1fr auto;       /* строки */
    gap: 1rem;
    grid-template-areas:                     /* именованные области */
        "header header header"
        "sidebar main main"
        "footer footer footer";
}
```

**Адаптивная сетка (без media queries):**
```css
.auto-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
}
```

**Holy Grail Layout:**
```css
.page {
    display: grid;
    grid-template-areas:
        "header header header"
        "sidebar main main"
        "footer footer footer";
    grid-template-columns: 250px 1fr 1fr;
    grid-template-rows: auto 1fr auto;
    min-height: 100vh;
}
@media (max-width: 768px) {
    .page {
        grid-template-areas:
            "header"
            "main"
            "sidebar"
            "footer";
        grid-template-columns: 1fr;
    }
}
```

## Grid vs Flexbox
| Задача | Flexbox | Grid |
|--------|---------|------|
| Навигация | ✅ | ❌ |
| Сетка карточек | ✅ | ✅ |
| Страница целиком | ❌ | ✅ |
| Галерея | ❌ | ✅ |

## Практические задания
1. Создайте галерею из 6 изображений в 3 колонки
2. Сделайте Holy Grail Layout с grid-template-areas
3. Создайте адаптивную сетку с auto-fit/minmax

## Резюме
Grid — двумерная раскладка. fr — дробная единица. repeat(auto-fit, minmax(Npx, 1fr)) — адаптивно. grid-template-areas для макетов. Grid + Flexbox работают вместе.
LESSON_DATA,
        ],

        // ===================== MODULE 6: АДАПТИВНОСТЬ =====================
        [
            'title' => '6.1 Media Queries и адаптивность',
            'slug' => 'css-m6-l1',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Media Queries и адаптивность

## Теоретическая часть

**Mobile-first** — стратегия: сначала стили для мобильных, затем улучшения для больших экранов через `min-width`.

**Брейкпоинты:**
```css
/* Мобильные (по умолчанию) */
@media (min-width: 576px) { /* планшеты */ }
@media (min-width: 768px) { /* планшеты landscape */ }
@media (min-width: 992px) { /* десктопы */ }
@media (min-width: 1200px) { /* большие экраны */ }
```

**Системная тема:**
```css
:root {
    --bg: #ffffff;
    --text: #1e293b;
    --primary: #6366f1;
}

@media (prefers-color-scheme: dark) {
    :root {
        --bg: #0f172a;
        --text: #e2e8f0;
        --primary: #818cf8;
    }
}

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation-duration: 0.01ms !important;
        transition-duration: 0.01ms !important;
    }
}
```

## Примеры кода
```css
/* Mobile-first: меню вертикальное → горизонтальное */
.nav-links {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
@media (min-width: 768px) {
    .nav-links {
        flex-direction: row;
        gap: 1.5rem;
    }
}

/* Адаптивная типографика */
:root {
    --fs-body: 1rem;
    --fs-h1: 1.75rem;
}
@media (min-width: 768px) {
    :root {
        --fs-body: 1.125rem;
        --fs-h1: 2.5rem;
    }
}
```

## Практические задания
1. Сделайте 2 колонки на десктопе → 1 колонку на мобильном
2. Добавьте тёмную тему через prefers-color-scheme
3. Используйте prefers-reduced-motion для отключения анимаций

## Резюме
Mobile-first: min-width для улучшений. prefers-color-scheme для темы. prefers-reduced-motion для accessibility. Адаптивная сетка: Grid с auto-fit/minmax.
LESSON_DATA,
        ],

        // ===================== MODULE 7: АНИМАЦИИ =====================
        [
            'title' => '7.1 Transitions и Transform',
            'slug' => 'css-m7-l1',
            'type' => 'text',
            'sort_order' => 11,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Transitions и Transform

## Теоретическая часть

**Transition** — плавное изменение свойств:
```css
.element {
    transition: property duration timing-function delay;
}
.button {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
```

**Timing functions:** ease (по умолч.), linear, ease-in, ease-out, ease-in-out, cubic-bezier(n,n,n,n)

**Transform** — трансформации элемента (не влияют на поток!):
```css
.element {
    transform: translateX(20px);   /* перемещение */
    transform: scale(1.2);         /* масштаб */
    transform: rotate(45deg);      /* вращение */
    transform: skew(10deg);        /* наклон */
    transform: translateX(20px) rotate(45deg); /* несколько */
}
```

## Примеры кода
```css
/* Кнопка с подъёмом */
.btn {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
}

/* Карточка с эффектом */
.card:hover {
    transform: translateY(-4px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

/* Спиннер */
@keyframes spin {
    to { transform: rotate(360deg); }
}
.spinner {
    animation: spin 0.8s linear infinite;
}

/* Анимация появления */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.animated {
    animation: fadeInUp 0.5s ease-out forwards;
}
```

**Производительность:** Анимируйте только `transform` и `opacity` (GPU) — остальное (width, height, margin) работает на CPU.

## Практические задания
1. Сделайте кнопку с hover: подъём + тень
2. Создайте спиннер-загрузчик
3. Сделайте анимированное появление карточек (fadeInUp)

## Резюме
transition для плавных изменений. transform (translate, scale, rotate) — не влияет на поток. Анимируйте transform и opacity для 60fps. prefers-reduced-motion для accessibility.
LESSON_DATA,
        ],

        // ===================== MODULE 8: ПРОДВИНУТЫЕ ТЕХНИКИ =====================
        [
            'title' => '8.1 CSS-переменные (Custom Properties)',
            'slug' => 'css-m8-l1',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# CSS-переменные (Custom Properties)

## Теоретическая часть

CSS-переменные — значения, которые можно переиспользовать в CSS. Объявляются через `--`, используются через `var()`.

```css
:root {
    --primary: #6366f1;
    --primary-hover: #4f46e5;
    --bg: #ffffff;
    --text: #1e293b;
    --border: #e2e8f0;
    --radius: 0.5rem;
    --shadow: 0 1px 3px rgba(0,0,0,0.1);
    --font-sans: 'Inter', system-ui, sans-serif;
}
```

**Темизация:**
```css
[data-theme="dark"] {
    --bg: #0f172a;
    --text: #e2e8f0;
    --border: #334155;
    --primary: #818cf8;
}

body {
    background: var(--bg);
    color: var(--text);
}
```

**Изменение через JavaScript:**
```javascript
document.documentElement.style.setProperty('--primary', '#ef4444');
```

## Пример кода
```css
:root {
    /* Цвета */
    --primary: #6366f1;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #ef4444;

    /* Типографика */
    --font-family: 'Inter', system-ui, sans-serif;
    --fs-sm: 0.875rem;
    --fs-base: 1rem;
    --fs-lg: 1.125rem;

    /* Отступы */
    --space-2: 0.5rem;
    --space-4: 1rem;
    --space-6: 1.5rem;

    /* Скругления */
    --radius-sm: 0.25rem;
    --radius-md: 0.5rem;
    --radius-lg: 0.75rem;
}

.btn {
    padding: var(--space-2) var(--space-4);
    font-size: var(--fs-sm);
    border-radius: var(--radius-md);
    background: var(--primary);
    color: white;
}
```

## Практические задания
1. Создайте дизайн-систему на CSS-переменных
2. Реализуйте переключение темы (светлая/тёмная)
3. Используйте calc() с переменными

## Резюме
--имя: значение — объявление. var(--имя) — использование. :root — глобальные. Темизация через переопределение. Изменение через JS. Преимущество перед Sass: живут в DOM.
LESSON_DATA,
        ],

        // ФИНАЛЬНЫЙ ТЕСТ
        [
            'title' => '📝 Финальный тест: CSS',
            'slug' => 'quiz-css-final',
            'type' => 'quiz',
            'sort_order' => 13,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Финальный тест: CSS',
                'passing_score' => 80,
                'questions' => [
                    ['question' => 'Как центрировать flex-элемент?', 'type' => 'single', 'options' => ['justify-content: center', 'align-items: center', 'Оба'], 'correct_answer' => 2, 'explanation' => 'Нужны оба свойства.', 'xp' => 10],
                    ['question' => 'Как создать адаптивную Grid сетку?', 'type' => 'single', 'options' => ['repeat(3, 1fr)', 'repeat(auto-fit, minmax(250px, 1fr))', 'grid: auto'], 'correct_answer' => 1, 'explanation' => 'auto-fit с minmax для адаптивности.', 'xp' => 10],
                    ['question' => 'Какая специфичность у #id?', 'type' => 'single', 'options' => ['1', '10', '100'], 'correct_answer' => 2, 'explanation' => 'ID = 100.', 'xp' => 10],
                    ['question' => 'Что делает transform: scale(1.2)?', 'type' => 'single', 'options' => ['Увеличивает на 1.2px', 'Увеличивает на 20%', 'Поворачивает'], 'correct_answer' => 1, 'explanation' => 'scale(1.2) = 120%.', 'xp' => 10],
                    ['question' => 'Как записать медиа-запрос для тёмной темы?', 'type' => 'single', 'options' => ['@media (dark)', '@media (prefers-color-scheme: dark)', '@media (theme: dark)'], 'correct_answer' => 1, 'explanation' => 'prefers-color-scheme определяет системную тему.', 'xp' => 15],
                    ['question' => 'Что такое CSS-переменная?', 'type' => 'single', 'options' => ['--var', 'var(--name)', '$var'], 'correct_answer' => 1, 'explanation' => 'var(--name) для использования, --name для объявления.', 'xp' => 10],
                    ['question' => 'Что делает sticky?', 'type' => 'single', 'options' => ['Фиксирует', 'Приклеивает при скролле', 'Удаляет из потока'], 'correct_answer' => 1, 'explanation' => 'sticky — гибрид relative и fixed.', 'xp' => 10],
                    ['question' => 'Какие свойства анимировать для 60fps?', 'type' => 'single', 'options' => ['width, height', 'transform, opacity', 'margin, padding'], 'correct_answer' => 1, 'explanation' => 'transform и opacity работают на GPU.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
    ],
];
