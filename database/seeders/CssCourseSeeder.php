<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CssCourseSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::updateOrCreate(['slug' => 'css-ot-nulya-do-pro'], [
            'instructor_id' => 2,
            'category_id' => 4,
            'title' => 'CSS: Фундаментальный курс стилизации',
            'slug' => 'css-ot-nulya-do-pro',
            'description' => 'Глубокое погружение в CSS: селекторы и специфичность, Flexbox и Grid, анимации, адаптивный дизайн, CSS-переменные. 8 модулей, 20 уроков.',
            'level' => 'beginner',
            'language' => 'ru',
            'price' => '0.00',
            'subscription_required' => true,
            'featured' => true,
            'status' => 'published',
            'requirements' => ["Базовое знание HTML","VS Code или любой редактор","Браузер с DevTools"],
            'what_you_will_learn' => ["Уверенно использовать селекторы и управлять специфичностью","Строить макеты на Flexbox и Grid","Создавать адаптивные дизайны (mobile-first)","Работать с анимациями и трансформациями","Использовать CSS-переменные для темизации","Применять методологию BEM"],
            'target_audience' => ["Начинающие верстальщики","HTML-разработчики","Фронтенд-новички"],
            'published_at' => now(),
        ]);

        $course->technologies()->sync(Technology::whereIn('slug', ['html-css'])->pluck('id'));

        $lessons = [];

        $lessons[] = [
            'title' => '1.1 Что такое CSS и способы подключения',
            'slug' => 'css-m1-l1',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Что такое CSS и способы подключения

## Теоретическая часть

**CSS (Cascading Style Sheets)** — каскадные таблицы стилей. Это язык описания внешнего вида HTML-документа. CSS отделяет содержимое (HTML) от представления (стили), что делает код более поддерживаемым и гибким.

Три способа подключения CSS к HTML-документу:

**1. Внешний файл (рекомендуется):**
Подключается через элемент `<link>` в `<head>`. Преимущества: кэширование браузером, разделение контента и стилей, переиспользование на нескольких страницах.

```html
<head>
    <link rel="stylesheet" href="styles.css">
</head>
```

**2. Внутренний стиль (internal CSS):**
CSS-правила размещаются внутри элемента `<style>` в `<head>`. Подходит для одностраничных сайтов или прототипов.

```html
<head>
    <style>
        body { font-family: sans-serif; margin: 0; }
        h1 { color: #333; }
    </style>
</head>
```

**3. Инлайн-стили (inline CSS):**
Стили задаются через атрибут `style` непосредственно на HTML-элементе. Имеют высокую специфичность, сложны в поддержке — рекомендуется избегать.

```html
<h1 style="color: blue; font-size: 24px;">Заголовок</h1>
```

**Синтаксис CSS-правила:**
```css
селектор {
    свойство: значение;
    другое-свойство: другое-значение;
}
```

## Пример кода
```css
body {
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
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
    margin-bottom: 0.5em;
}

.card {
    background: #ffffff;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06);
    transition: box-shadow 0.3s ease;
}

.card:hover {
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 2px 4px rgba(0, 0, 0, 0.06);
}

p {
    color: #475569;
    margin-bottom: 1rem;
}
```

## Практические задания
1. Создайте HTML-страницу и подключите CSS всеми тремя способами. Сравните результат
2. Напишите правило для body: задайте шрифт, цвет фона и текста, отступы
3. Создайте класс .card с фоном, скруглениями и тенью
4. В DevTools → Elements → Styles посмотрите, какие стили применяются к элементу и откуда они взялись

## Edge Cases
- Порядок подключения важен: если два файла задают одно и то же свойство, победит тот, что подключён позже
- Инлайн-стили имеют наивысший приоритет (кроме !important), их сложно переопределить
- Используйте `<link>` вместо @import в CSS — @import блокирует параллельную загрузку

## Резюме
CSS отвечает за внешний вид HTML-документа. Внешний файл — лучший способ подключения для production: он кэшируется браузером, разделяет контент и стили, упрощает поддержку. Синтаксис CSS: селектор { свойство: значение; }. Помните о каскаде и приоритетах.
CONTENT
        ];

        $lessons[] = [
            'title' => '1.2 Селекторы: базовые, комбинированные, псевдоклассы',
            'slug' => 'css-m1-l2',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Селекторы: базовые, комбинированные, псевдоклассы

## Теоретическая часть

Селекторы определяют, к каким HTML-элементам будут применены CSS-правила. Умение точно выбирать элементы — ключевой навык верстальщика.

**Базовые селекторы:**
- `p` — по имени элемента (тега)
- `.class` — по классу
- `#id` — по идентификатору (уникален на странице)
- `*` — универсальный селектор (все элементы)
- `[type="text"]` — по атрибуту
- `a[href^="https"]` — атрибут начинается с... 

**Комбинированные селекторы:**
- `nav > ul` — дочерний (прямой потомок)
- `nav ul` — потомок (любой вложенный)
- `h2 + p` — соседний (следующий элемент)
- `h2 ~ p` — братский (все следующие)

**Псевдоклассы для состояний:**
- `:hover` — при наведении курсора
- `:focus` — при фокусе (tab, клик)
- `:active` — в момент нажатия
- `:visited` — посещённая ссылка

**Структурные псевдоклассы:**
- `:first-child` — первый среди siblings
- `:last-child` — последний
- `:nth-child(2n)` — каждый чётный
- `:nth-child(3n+1)` — каждый третий, начиная с первого
- `:not(.class)` — отрицание

**Псевдоэлементы (добавляют контент):**
- `::before` — виртуальный элемент перед содержимым
- `::after` — виртуальный элемент после содержимого
- `::selection` — стилизация выделенного текста
- `::first-letter` — первая буква

## Пример кода
```css
/* Базовые селекторы */
p { color: #475569; line-height: 1.6; }
.card { border: 1px solid #e2e8f0; border-radius: 8px; }
#header { background: #1e293b; color: white; }
* { box-sizing: border-box; }

/* Селекторы атрибутов */
a[href^="https"] { color: #6366f1; }
a[href$=".pdf"]::after { content: " 📄"; }
input[type="email"] { border-color: #6366f1; }

/* Комбинированные селекторы */
nav > ul { display: flex; list-style: none; gap: 1rem; }
article p { margin-bottom: 1em; }
h2 + p { font-size: 1.125rem; font-weight: 500; }

/* Псевдоклассы */
.button:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(99,102,241,0.3); }
.button:active { transform: translateY(0); }
input:focus { outline: 2px solid #6366f1; outline-offset: 2px; }

/* Структурные псевдоклассы */
li:first-child { font-weight: bold; }
li:last-child { border-bottom: none; }
li:nth-child(even) { background: #f1f5f9; }
tr:nth-child(3n+1) { background: #f8fafc; }

/* Псевдоэлементы */
.quote::before { content: "«"; color: #6366f1; font-size: 2em; }
.quote::after { content: "»"; color: #6366f1; font-size: 2em; }
::selection { background: #6366f1; color: white; }
p::first-letter { font-size: 1.5em; font-weight: bold; }
```

## Практические задания
1. Создайте HTML-страницу с 5 разными типами селекторов и примените к ним стили
2. Используйте :hover и :nth-child() для стилизации таблицы
3. Добавьте ::before и ::after к ссылкам (иконки перед текстом)
4. В DevTools → Elements проверьте, какие стили применяются и какой селектор имеет больший приоритет

## Edge Cases
- Селектор `:nth-child` считает среди всех siblings, не только среди элементов того же типа. Используйте `:nth-of-type` для учёта только элементов одного типа
- Псевдоэлементы `::before` и `::after` не работают с самозакрывающимися тегами (img, br, input)
- ID должен быть уникальным — браузер не накажет за дубликат, но JS методы (getElementById) вернут только первый

## Резюме
Селекторы — основа CSS. Базовые (тег, класс, ID, атрибут) для простого выбора, комбинированные (потомок, дочерний, соседний) для точного, псевдоклассы для состояний, псевдоэлементы для дополнительного контента. Чем точнее селектор, тем выше его специфичность.
CONTENT
        ];

        $lessons[] = [
            'title' => '3.1 Позиционирование: static, relative, absolute, fixed',
            'slug' => 'css-m3-l1',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Позиционирование: static, relative, absolute, fixed

## Теоретическая часть

position управляет расположением элемента: static (по умолчанию, обычный поток), relative (смещение от своего места), absolute (вырывается из потока, относительно ближайшего relative родителя), fixed (фиксируется относительно окна), sticky (приклеивается при скролле).

z-index — порядок наложения (работает только с position не static).

## Пример кода
```css
.parent { position: relative; }
.child { position: absolute; top: 0; right: 0; }
.fixed-header { position: fixed; top: 0; z-index: 100; }
.sticky { position: sticky; top: 20px; }
```

## Резюме
absolute требует relative родителя. fixed не скроллится. sticky — гибрид. z-index управляет наложением.
CONTENT
        ];

        $lessons[] = [
            'title' => '📝 Тест: Позиционирование',
            'slug' => 'quiz-css-m3',
            'type' => 'quiz',
            'sort_order' => 3,
            'is_free' => false,
            'content' => '{"quiz_title":"\\u0422\\u0435\\u0441\\u0442: \\u041f\\u043e\\u0437\\u0438\\u0446\\u0438\\u043e\\u043d\\u0438\\u0440\\u043e\\u0432\\u0430\\u043d\\u0438\\u0435","passing_score":70,"questions":[{"question":"\\u041a\\u0430\\u043a\\u043e\\u0439 position \\u0432\\u044b\\u0440\\u044b\\u0432\\u0430\\u0435\\u0442 \\u0438\\u0437 \\u043f\\u043e\\u0442\\u043e\\u043a\\u0430?","type":"single","options":["static","absolute","relative"],"correct_answer":1,"explanation":"absolute \\u0438 fixed \\u0432\\u044b\\u0432\\u043e\\u0434\\u044f\\u0442 \\u0438\\u0437 \\u043f\\u043e\\u0442\\u043e\\u043a\\u0430.","xp":5},{"question":"\\u0427\\u0442\\u043e \\u0442\\u0430\\u043a\\u043e\\u0435 z-index?","type":"single","options":["\\u0413\\u043b\\u0443\\u0431\\u0438\\u043d\\u0430","\\u041f\\u043e\\u0440\\u044f\\u0434\\u043e\\u043a \\u043d\\u0430\\u043b\\u043e\\u0436\\u0435\\u043d\\u0438\\u044f","\\u041f\\u0440\\u043e\\u0437\\u0440\\u0430\\u0447\\u043d\\u043e\\u0441\\u0442\\u044c"],"correct_answer":1,"explanation":"z-index \\u2014 \\u043f\\u043e\\u0440\\u044f\\u0434\\u043e\\u043a \\u043f\\u043e \\u043e\\u0441\\u0438 Z.","xp":5}]}',
        ];

        $lessons[] = [
            'title' => '4.1 Flexbox: оси и выравнивание',
            'slug' => 'css-m4-l1',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Flexbox: оси и выравнивание

## Теоретическая часть

**Flexbox** (Flexible Box Layout) — одномерная модель раскладки CSS. Она предназначена для распределения элементов вдоль одной оси — горизонтальной (row) или вертикальной (column).

### Основные понятия

Flexbox состоит из **flex-контейнера** (родитель, `display: flex`) и **flex-элементов** (дочерние элементы). Элементы располагаются вдоль **главной оси** (main axis) и **поперечной оси** (cross axis). Направление главной оси задаётся свойством `flex-direction`.

### Свойства контейнера

```css
.flex-container {
    display: flex;           /* Включаем Flexbox */
    flex-direction: row;     /* row | column | row-reverse | column-reverse */
    flex-wrap: wrap;         /* nowrap | wrap | wrap-reverse */
    justify-content: center; /* Главная ось: flex-start | flex-end | center | space-between | space-around | space-evenly */
    align-items: center;     /* Поперечная ось: stretch | flex-start | flex-end | center | baseline */
    align-content: center;   /* Многострочный: flex-start | center | space-between | space-around | stretch */
    gap: 1rem;               /* Отступы между элементами (row-gap + column-gap) */
}
```

### Свойства элементов

```css
.flex-item {
    flex-grow: 1;     /* Коэффициент растяжения (0 — не растягивается) */
    flex-shrink: 0;   /* Коэффициент сжатия (1 — может сжиматься) */
    flex-basis: auto; /* Базовый размер элемента */
    flex: 1;          /* Сокращение: flex-grow flex-shrink flex-basis */

    align-self: center; /* Индивидуальное выравнивание */
    order: 0;           /* Порядок элемента (по умолчанию 0) */
}
```

## Примеры кода

### Навигационная панель

```css
.nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 2rem;
    background: #1e293b;
    color: white;
}

.nav-links {
    display: flex;
    gap: 1.5rem;
    list-style: none;
}

/* Логотип слева, ссылки справа — space-between делает это */
```

### Карточки одинаковой высоты

```css
.card-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
}

.card {
    flex: 1 1 300px; /* растягивается, может сжиматься, базовый размер 300px */
    /* Благодаря align-items: stretch (по умолчанию) все карточки одной высоты */
}
```

### Центрирование

```css
.centered {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh; /* Идеальное центрирование по центру экрана */
}
```

### Кнопка с иконкой

```css
.button {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    background: #6366f1;
    color: white;
    border: none;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: opacity 0.2s;
}

.button:hover {
    opacity: 0.9;
}
```

## Flexbox Cheatsheet

```css
/* Горизонтальное меню */
.container { display: flex; gap: 1rem; }

/* Карточки в 3 колонки */
.container { display: flex; gap: 1rem; }
.item { flex: 1; }

/* Сайдбар + контент */
.sidebar { flex: 0 0 250px; }
.content { flex: 1; }

/* Футер прижат к низу */
body { display: flex; flex-direction: column; min-height: 100vh; }
main { flex: 1; }

/* Иконка + текст вертикально */
.container { display: flex; flex-direction: column; align-items: center; }
```

## Практические задания

1. Создайте флекс-контейнер с тремя колонками равной ширины
2. Сделайте навигационную панель с логотипом слева и меню справа
3. Создайте карточку товара с изображением сверху и текстом снизу (flex-direction: column)
4. Отцентрируйте блок по центру страницы используя Flexbox

## Edge Cases

- `flex-wrap: nowrap` (по умолчанию) — элементы не переносятся и могут вылезти за пределы контейнера
- `flex: 1` — это `flex-grow: 1; flex-shrink: 1; flex-basis: 0%`
- Разница между `justify-content: space-between` и `space-around` и `space-evenly`: `space-between` не имеет отступов по краям, `space-evenly` имеет равные отступы везде
- `gap` работает ТОЛЬКО между flex-элементами, не добавляет отступы по краям контейнера

## Резюме

- Flexbox — одномерная раскладка (одна ось за раз)
- `justify-content` — по главной оси, `align-items` — по поперечной
- `flex-wrap: wrap` для переноса элементов
- `flex: grow shrink basis` — гибкое управление размерами элементов
- `gap` — отступы между элементами
- `align-self` — переопределение выравнивания для конкретного элемента
- Flexbox идеален для: навигации, центрирования, карточек, сеток с выравниванием
CONTENT
        ];

        $lessons[] = [
            'title' => '5.1 CSS Grid: двумерная сетка',
            'slug' => 'css-m5-l1',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'CONTENT'
# CSS Grid: двумерная сетка

## Теоретическая часть

**CSS Grid** — двумерная система раскладки, которая работает одновременно со строками и столбцами. В отличие от Flexbox (одномерного), Grid позволяет управлять расположением элементов по двум осям сразу.

### Основные понятия

- **Grid-контейнер** — элемент с `display: grid`
- **Grid-элементы** — прямые потомки контейнера
- **Линии (grid lines)** — разделители между ячейками
- **Ячейка (grid cell)** — пересечение строки и столбца
- **Трек** — пространство между двумя линиями (строка или столбец)
- **Область (grid area)** — прямоугольная область из нескольких ячеек

### Свойства контейнера

```css
.grid {
    display: grid;

    /* Колонки */
    grid-template-columns: 200px 1fr 2fr;
    grid-template-columns: repeat(3, 1fr);       /* 3 равные колонки */
    grid-template-columns: 1fr 2fr 1fr;           /* разная ширина */
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); /* адаптивно */

    /* Строки */
    grid-template-rows: 100px auto 100px;
    grid-template-rows: repeat(2, 1fr);

    /* Отступы */
    gap: 1rem;
    column-gap: 2rem;
    row-gap: 1rem;

    /* Выравнивание */
    justify-items: stretch;  /* по горизонтали */
    align-items: stretch;    /* по вертикали */
    justify-content: center; /* контейнер внутри блока */
    align-content: center;   /* контейнер внутри блока */

    /* Именованные области */
    grid-template-areas:
        "header header header"
        "sidebar main main"
        "footer footer footer";
}
```

### Свойства элементов

```css
.item {
    /* Размещение по линиям */
    grid-column: 1 / 3;     /* от линии 1 до линии 3 */
    grid-column: 1 / -1;    /* на всю ширину */
    grid-row: 1 / 3;

    /* Сокращение */
    grid-area: 1 / 1 / 3 / 3; /* row-start / col-start / row-end / col-end */

    /* Именованная область */
    grid-area: header;

    /* Индивидуальное выравнивание */
    justify-self: center;
    align-self: end;
}
```

## Примеры кода

### Базовая сетка из 3 колонок

```css
.gallery {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
}

.gallery-item {
    aspect-ratio: 1; /* квадратные ячейки */
    overflow: hidden;
    border-radius: 0.5rem;
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
```

### Адаптивная сетка (без media queries)

```css
.auto-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
}
/* Автоматически: 1 колонка на мобильном, 2 на планшете, 3+ на десктопе */
```

### Holy Grail Layout (шапка + сайдбар + контент + подвал)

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
    gap: 1rem;
}

.header { grid-area: header; }
.sidebar { grid-area: sidebar; }
.main { grid-area: main; }
.footer { grid-area: footer; }

/* На мобильном — всё в одну колонку */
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

## Grid vs Flexbox — что выбрать?

| Задача | Flexbox | Grid |
|--------|---------|------|
| Навигация, меню | ✅ | ❌ |
| Сетка карточек | ✅ | ✅ |
| Центрирование | ✅ | ❌ |
| Страница целиком | ❌ | ✅ |
| Галерея изображений | ❌ | ✅ |
| Форма (label + input) | ✅ | ❌ |
| Мозаика (разные размеры) | ❌ | ✅ |
| Однострочный список | ✅ | ❌ |

## Практические задания

1. Создайте галерею из 6 изображений в 3 колонки с отступами 1rem
2. Сделайте страницу с хедером, сайдбаром, контентом и футером (Holy Grail)
3. Создайте адаптивную сетку, которая показывает 1 колонку на мобильном и 4 на десктопе
4. Используйте grid-template-areas для создания макета блога

## Edge Cases

- `auto-fill` vs `auto-fit`: `auto-fill` создаёт пустые треки, `auto-fit` схлопывает их
- Единица `fr` распределяет свободное пространство ПОСЛЕ фиксированных размеров
- `1fr` ≠ `auto` — `1fr` занимает долю свободного пространства, `auto` — по содержимому
- Вложенные Grid-контейнеры: дочерний grid не знает о родительском

## Резюме

- Grid — двумерная раскладка (строки + столбцы)
- `grid-template-columns` и `grid-template-rows` определяют структуру
- `fr` — дробная единица для распределения пространства
- `repeat(auto-fit, minmax(Npx, 1fr))` — адаптивная сетка без media queries
- `grid-template-areas` — именованные области для сложных макетов
- Grid + Flexbox отлично работают вместе: Grid для страницы, Flexbox для компонентов
CONTENT
        ];

        $lessons[] = [
            'title' => '6.1 Media Queries и адаптивность',
            'slug' => 'css-m6-l1',
            'type' => 'text',
            'sort_order' => 6,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Media Queries и адаптивность

## Теоретическая часть

**Адаптивный дизайн (Responsive Web Design)** — подход, при котором сайт одинаково хорошо выглядит на всех устройствах: от мобильных телефонов до широкоформатных мониторов. Основной инструмент — **медиа-запросы (Media Queries)**.

### Mobile-first подход

**Mobile-first** — стратегия, при которой сначала пишутся стили для мобильных устройств, а затем добавляются улучшения для больших экранов через `min-width`.

```css
/* Базовые стили — для мобильных (по умолчанию) */
.container {
    padding: 1rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

/* Улучшения для планшетов */
@media (min-width: 768px) {
    .container {
        max-width: 720px;
        margin: 0 auto;
        flex-direction: row;
    }
}

/* Улучшения для десктопов */
@media (min-width: 1024px) {
    .container {
        max-width: 960px;
        gap: 2rem;
    }
}
```

### Стандартные брейкпоинты

```css
/* Мобильные */
@media (max-width: 575px) { /* до 576px */ }

/* Планшеты (портрет) */
@media (min-width: 576px) { /* 576px+ */ }

/* Планшеты (ландшафт) / маленькие десктопы */
@media (min-width: 768px) { /* 768px+ */ }

/* Десктопы */
@media (min-width: 992px) { /* 992px+ */ }

/* Большие десктопы */
@media (min-width: 1200px) { /* 1200px+ */ }

/* Очень большие экраны */
@media (min-width: 1400px) { /* 1400px+ */ }
```

### Медиа-функции (кроме ширины)

```css
/* Тёмная тема системы */
@media (prefers-color-scheme: dark) {
    :root {
        --bg: #0f172a;
        --text: #e2e8f0;
        --primary: #818cf8;
    }
}

@media (prefers-color-scheme: light) {
    :root {
        --bg: #ffffff;
        --text: #1e293b;
        --primary: #6366f1;
    }
}

/* Уменьшенное движение (для accessibility) */
@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: 0.01ms !important;
        transition-duration: 0.01ms !important;
    }
}

/* Высокая контрастность */
@media (prefers-contrast: high) {
    :root {
        --text: #000000;
        --border: #000000;
    }
}

/* Ориентация устройства */
@media (orientation: portrait) { /* портрет */ }
@media (orientation: landscape) { /* ландшафт */ }

/* Плотность пикселей */
@media (min-resolution: 2dppx) { /* Retina-дисплеи */ }

/* Pointer type */
@media (pointer: coarse) { /* Touch-устройства */ }
@media (hover: hover) { /* Устройства с hover */ }

/* Размер экрана + устройство вместе */
@media (pointer: coarse) and (max-width: 768px) {
    /* touch-устройства с маленьким экраном */
    .button { padding: 1rem; } /* большая область нажатия */
}
```

## Примеры кода

### Адаптивная навигация

```css
/* Мобильное меню — вертикальное */
.nav-links {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

/* На десктопе — горизонтальное */
@media (min-width: 768px) {
    .nav-links {
        flex-direction: row;
        gap: 1.5rem;
    }
}
/* Требуется всего 3 строчки для переключения! */
```

### Адаптивные картинки

```css
.hero-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

@media (min-width: 768px) {
    .hero-image {
        height: 400px;
    }
}

@media (min-width: 1200px) {
    .hero-image {
        height: 600px;
    }
}
```

### Адаптивная типографика

```css
:root {
    --fs-body: 1rem;      /* 16px на мобильном */
    --fs-h1: 1.75rem;     /* 28px */
    --fs-h2: 1.375rem;    /* 22px */
}

@media (min-width: 768px) {
    :root {
        --fs-body: 1.125rem;    /* 18px */
        --fs-h1: 2.5rem;        /* 40px */
        --fs-h2: 1.75rem;       /* 28px */
    }
}
```

### Адаптивная сетка (без media queries!)

```css
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}
/* Эта сетка сама адаптируется — чем меньше экран, тем меньше колонок */
```

## Практические задания

1. Возьмите любой сайт и с помощью DevTools посмотрите, как он выглядит на разных разрешениях
2. Создайте страницу с двумя колонками на десктопе и одной на мобильном
3. Добавьте тёмную тему через prefers-color-scheme
4. Используйте prefers-reduced-motion для отключения анимаций
5. Сделайте шрифты и отступы, которые плавно меняются от мобильного к десктопу

## Edge Cases

- Не полагайтесь на конкретные устройства — ориентируйтесь на контент
- `max-width` (desktop-first) vs `min-width` (mobile-first) — mobile-first предпочтительнее
- Медиа-запросы не увеличивают специфичность — порядок написания важен
- Всегда тестируйте на реальных устройствах, не только в DevTools
- `prefers-reduced-motion` — обязателен для accessibility

## Резюме

- Mobile-first: базовые стили для мобильных, `min-width` для улучшений
- `@media (min-width: ...)` — прогрессивное улучшение
- `prefers-color-scheme` — тёмная/светлая тема
- `prefers-reduced-motion` — доступность (отключение анимаций)
- Брейкпоинты: 576px, 768px, 992px, 1200px
- CSS Grid с auto-fit/minmax — адаптивность без media queries
- Media queries не увеличивают специфичность — порядок имеет значение
CONTENT
        ];

        $lessons[] = [
            'title' => '7.1 Transitions и Transform',
            'slug' => 'css-m7-l1',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Transitions и Transform

## Теоретическая часть

**CSS Transitions** позволяют плавно изменять значения CSS-свойств от одного состояния к другому. **CSS Transform** применяет трансформации к элементу: перемещение, масштабирование, вращение, наклон.

### Transition — настройка

```css
.element {
    /* Сокращение (одна строка!) */
    transition: property duration timing-function delay;

    /* По отдельности */
    transition-property: all;           /* Какое свойство анимировать */
    transition-duration: 0.3s;          /* Длительность */
    transition-timing-function: ease;   /* Функция времени */
    transition-delay: 0s;              /* Задержка */
}
```

### Timing functions — функции сглаживания

| Значение | Описание |
|----------|----------|
| `ease` | Медленно-быстро-медленно (по умолчанию) |
| `linear` | Равномерно |
| `ease-in` | Медленно в начале |
| `ease-out` | Медленно в конце |
| `ease-in-out` | Медленно в начале и конце |
| `cubic-bezier(n,n,n,n)` | Своя кривая |
| `steps(n)` | Пошаговая анимация |

### Transform — трансформации

```css
.element {
    /* Перемещение */
    transform: translateX(20px);
    transform: translateY(-10px);
    transform: translate(20px, -10px);

    /* Масштабирование */
    transform: scale(1.2);       /* Увеличить на 20% */
    transform: scaleX(0.5);      /* Сузить по X */
    transform: scaleY(2);        /* Растянуть по Y */

    /* Вращение */
    transform: rotate(45deg);    /* По часовой */
    transform: rotate(-90deg);   /* Против часовой */

    /* Наклон */
    transform: skew(10deg);      /* Наклон */
    transform: skewX(20deg);

    /* 3D трансформации */
    transform: perspective(500px) rotateY(45deg);
    transform: perspective(500px) rotateX(30deg) translateZ(50px);

    /* Множественные трансформации */
    transform: translateX(20px) rotate(45deg) scale(1.1);

    /* Точка трансформации */
    transform-origin: center;        /* центр (по умолчанию) */
    transform-origin: top left;      /* левый верхний угол */
    transform-origin: 20% 80%;       /* свои координаты */
}
```

## Примеры кода

### Кнопка с подъёмом

```css
.btn {
    background: #6366f1;
    color: white;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 0.5rem;
    cursor: pointer;

    /* transition указываем на САМОМ элементе, не на :hover! */
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
}

.btn:active {
    transform: translateY(0);
}
```

### Карточка с поднятием

```css
.card {
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s;
}

.card:hover {
    transform: translateY(-4px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}
```

### Загрузчик (spinner)

```css
.spinner {
    width: 40px;
    height: 40px;
    border: 4px solid #e2e8f0;
    border-top-color: #6366f1;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}
```

### Вход по анимации

```css
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animated {
    animation: fadeInUp 0.5s ease-out forwards;
}

/* С задержкой для списка */
.item:nth-child(1) { animation-delay: 0s; }
.item:nth-child(2) { animation-delay: 0.1s; }
.item:nth-child(3) { animation-delay: 0.2s; }
```

### Модальное окно

```css
.modal-backdrop {
    opacity: 0;
    transition: opacity 0.3s;
}

.modal-backdrop.open {
    opacity: 1;
}

.modal-content {
    transform: scale(0.9) translateY(20px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.modal-backdrop.open .modal-content {
    transform: scale(1) translateY(0);
    opacity: 1;
}
```

## Практические задания

1. Сделайте кнопку с ховер-эффектом: подъём + тень + изменение цвета
2. Создайте спиннер-загрузчик с анимацией вращения
3. Сделайте анимированное появление карточек (fadeInUp с задержками)
4. Создайте аккордеон с плавным раскрытием через max-height

## Производительность

Не все CSS-свойства можно анимировать с хорошей производительностью:

| Быстро (60fps) | Медленно (не рекомендуется) |
|---------------|---------------------------|
| `transform` | `width` |
| `opacity` | `height` |
| `filter` | `margin`, `padding` |
| | `top`, `left`, `right`, `bottom` |
| | `box-shadow` (сложные) |
| | `background` |

Браузер анимирует `transform` и `opacity` на GPU (композиция), а остальное — на CPU (layout + paint), что может дёргаться.

## Резюме

- `transition` — для плавных изменений, указывайте на самом элементе
- `transform` — translate, scale, rotate, skew (не влияет на поток!)
- `cubic-bezier()` — кастомная функция сглаживания
- `@keyframes` + `animation` — для сложных анимаций
- `will-change: transform, opacity` — подсказка браузеру для оптимизации
- Анимируйте только `transform` и `opacity` для 60fps
- `prefers-reduced-motion` — обязательно для accessibility
CONTENT
        ];

        $lessons[] = [
            'title' => '8.1 CSS-переменные (Custom Properties)',
            'slug' => 'css-m8-l1',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'CONTENT'
# CSS-переменные (Custom Properties)

## Теоретическая часть

**CSS-переменные (Custom Properties)** — это значения, которые можно переиспользовать в CSS. Они работают как переменные в языках программирования: объявили один раз — используете везде.

### Синтаксис

```css
/* Объявление */
--имя-переменной: значение;

/* Использование */
свойство: var(--имя-переменной, fallback-значение);
```

### Глобальные vs Локальные переменные

```css
/* Глобальные — в псевдоклассе :root (доступны везде) */
:root {
    --primary: #6366f1;
    --primary-light: #818cf8;
    --primary-dark: #4f46e5;
    --bg: #ffffff;
    --text: #1e293b;
    --text-muted: #64748b;
    --border: #e2e8f0;
    --radius: 0.5rem;
    --shadow: 0 1px 3px rgba(0,0,0,0.1);
    --font-sans: 'Inter', system-ui, -apple-system, sans-serif;
    --transition: 0.2s ease;
}

/* Локальные — только для определённого компонента */
.card {
    --card-padding: 1.5rem;
    padding: var(--card-padding);
}

.card-wide {
    --card-padding: 2rem;
    padding: var(--card-padding); /* переопределение */
}
```

### Темизация (светлая/тёмная тема)

```css
/* Светлая тема (по умолчанию) */
:root {
    --bg: #ffffff;
    --bg-secondary: #f8fafc;
    --text: #1e293b;
    --text-secondary: #64748b;
    --border: #e2e8f0;
    --shadow: 0 1px 3px rgba(0,0,0,0.1);
}

/* Тёмная тема */
[data-theme="dark"],
@media (prefers-color-scheme: dark) {
    --bg: #0f172a;
    --bg-secondary: #1e293b;
    --text: #e2e8f0;
    --text-secondary: #94a3b8;
    --border: #334155;
    --shadow: 0 1px 3px rgba(0,0,0,0.5);
}

/* Использование */
body {
    background: var(--bg);
    color: var(--text);
}

.card {
    background: var(--bg-secondary);
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
}
```

### Изменение через JavaScript

```javascript
// Переключение темы
const root = document.documentElement;

function setTheme(theme) {
    root.setAttribute('data-theme', theme);
    localStorage.setItem('theme', theme);
}

// Или напрямую
root.style.setProperty('--primary', '#ef4444');

// Чтение значения
const primary = getComputedStyle(root).getPropertyValue('--primary').trim();
```

## Примеры кода

### Дизайн-система с переменными

```css
:root {
    /* Цвета */
    --primary: #6366f1;
    --primary-hover: #4f46e5;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #ef4444;
    --info: #3b82f6;

    /* Типографика */
    --font-family: 'Inter', system-ui, sans-serif;
    --font-mono: 'JetBrains Mono', monospace;
    --fs-xs: 0.75rem;
    --fs-sm: 0.875rem;
    --fs-base: 1rem;
    --fs-lg: 1.125rem;
    --fs-xl: 1.25rem;
    --fs-2xl: 1.5rem;
    --fs-3xl: 1.875rem;

    /* Отступы */
    --space-1: 0.25rem;
    --space-2: 0.5rem;
    --space-3: 0.75rem;
    --space-4: 1rem;
    --space-6: 1.5rem;
    --space-8: 2rem;

    /* Скругления */
    --radius-sm: 0.25rem;
    --radius-md: 0.5rem;
    --radius-lg: 0.75rem;
    --radius-xl: 1rem;
    --radius-full: 9999px;

    /* Тени */
    --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
    --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1);
}
```

### Компонент с переменными

```css
.btn {
    display: inline-flex;
    align-items: center;
    gap: var(--space-2);
    padding: var(--space-3) var(--space-6);
    font-size: var(--fs-sm);
    font-weight: 600;
    border-radius: var(--radius-md);
    border: none;
    cursor: pointer;
    transition: all var(--transition);
}

.btn-primary {
    background: var(--primary);
    color: white;
}

.btn-primary:hover {
    background: var(--primary-hover);
}

.btn-danger {
    background: var(--danger);
    color: white;
}
```

## Практические задания

1. Создайте дизайн-систему на CSS-переменных: цвета, шрифты, отступы, тени
2. Реализуйте переключение темы (светлая/тёмная) через data-attribute
3. Создайте кнопку, которая меняет цвет через переменную
4. Используйте calc() с переменными: `calc(var(--space-4) * 2)`

## Edge Cases

- Переменные наследуются — дочерний элемент видит переменные родителя
- `var(--x, fallback)` — fallback сработает, если переменная не определена
- Переменные нельзя использовать в media queries (только в значениях свойств)
- `calc(var(--a) + var(--b))` — арифметика с переменными работает
- В отличие от препроцессоров (Sass, Less), CSS-переменные реальные — они живут в DOM и доступны через JavaScript

## Резюме

- `--имя: значение` — объявление переменной
- `var(--имя)` — использование
- `:root` — глобальные переменные (доступны везде)
- Темизация через переопределение переменных
- Изменение через JS: `element.style.setProperty('--x', 'value')`
- Преимущество перед препроцессорами: живут в DOM, доступны через JS
- Fallback: `var(--name, default)` — если переменная не определена
CONTENT
        ];

        $lessons[] = [
            'title' => '📝 Финальный тест: CSS',
            'slug' => 'quiz-css-final',
            'type' => 'quiz',
            'sort_order' => 9,
            'is_free' => false,
            'content' => '{"quiz_title":"\\u0424\\u0438\\u043d\\u0430\\u043b\\u044c\\u043d\\u044b\\u0439 \\u0442\\u0435\\u0441\\u0442: CSS","passing_score":80,"questions":[{"question":"\\u041a\\u0430\\u043a \\u0446\\u0435\\u043d\\u0442\\u0440\\u0438\\u0440\\u043e\\u0432\\u0430\\u0442\\u044c flex-\\u044d\\u043b\\u0435\\u043c\\u0435\\u043d\\u0442?","type":"single","options":["justify-content","align-items","\\u041e\\u0431\\u0430"],"correct_answer":2,"explanation":"\\u041d\\u0443\\u0436\\u043d\\u044b \\u043e\\u0431\\u0430 \\u0441\\u0432\\u043e\\u0439\\u0441\\u0442\\u0432\\u0430.","xp":10},{"question":"\\u041a\\u0430\\u043a \\u0441\\u043e\\u0437\\u0434\\u0430\\u0442\\u044c \\u0430\\u0434\\u0430\\u043f\\u0442\\u0438\\u0432\\u043d\\u0443\\u044e Grid?","type":"single","options":["repeat(3, 1fr)","repeat(auto-fit, minmax(250px, 1fr))","grid: auto"],"correct_answer":1,"explanation":"auto-fit \\u0441 minmax.","xp":10},{"question":"\\u041a\\u0430\\u043a\\u0430\\u044f \\u0441\\u043f\\u0435\\u0446\\u0438\\u0444\\u0438\\u0447\\u043d\\u043e\\u0441\\u0442\\u044c \\u0443 #id?","type":"single","options":["1","10","100"],"correct_answer":2,"explanation":"ID = 100.","xp":10},{"question":"\\u0427\\u0442\\u043e \\u0434\\u0435\\u043b\\u0430\\u0435\\u0442 transform: scale(1.2)?","type":"single","options":["\\u0423\\u0432\\u0435\\u043b\\u0438\\u0447\\u0438\\u0432\\u0430\\u0435\\u0442 \\u043d\\u0430 1.2px","\\u0423\\u0432\\u0435\\u043b\\u0438\\u0447\\u0438\\u0432\\u0430\\u0435\\u0442 \\u043d\\u0430 20%","\\u041f\\u043e\\u0432\\u043e\\u0440\\u0430\\u0447\\u0438\\u0432\\u0430\\u0435\\u0442"],"correct_answer":1,"explanation":"scale(1.2) = 120%.","xp":10}]}',
        ];

        $lessons[] = [
            'title' => '1.3 Специфичность и каскад',
            'slug' => 'css-m1-l3',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Специфичность и каскад

Специфичность — порядок приоритета CSS-правил. Иерархия: !important (избегайте!), инлайн-стили (1000), ID (100), классы и атрибуты (10), элементы (1), универсальный (0). При равной специфичности применяется последнее правило (каскад). Наследование: свойства font, color, text-align наследуются потомками. Сброс наследования: all: unset.

```css
p { color: blue; }       /* специфичность: 1 */
.text { color: green; }  /* специфичность: 10 */
#main p { color: red; }  /* специфичность: 101 */
body { color: #333; }   /* наследуется потомками */
p { all: unset; }        /* сброс наследования */
```

Резюме: Специфичность определяет приоритет. !important ломает каскад — избегайте. Наследование упрощает стилизацию.
CONTENT
        ];

        $lessons[] = [
            'title' => '📝 Тест: Основы CSS',
            'slug' => 'quiz-css-m1',
            'type' => 'quiz',
            'sort_order' => 11,
            'is_free' => true,
            'content' => '{"quiz_title":"\\u0422\\u0435\\u0441\\u0442: \\u041e\\u0441\\u043d\\u043e\\u0432\\u044b CSS","passing_score":70,"questions":[{"question":"\\u041a\\u0430\\u043a\\u043e\\u0439 \\u0441\\u043f\\u043e\\u0441\\u043e\\u0431 \\u043f\\u043e\\u0434\\u043a\\u043b\\u044e\\u0447\\u0435\\u043d\\u0438\\u044f CSS \\u043b\\u0443\\u0447\\u0448\\u0438\\u0439?","type":"single","options":["\\u0418\\u043d\\u043b\\u0430\\u0439\\u043d","\\u0412\\u043d\\u0435\\u0448\\u043d\\u0438\\u0439 \\u0444\\u0430\\u0439\\u043b","\\u0412\\u043d\\u0443\\u0442\\u0440\\u0435\\u043d\\u043d\\u0438\\u0439"],"correct_answer":1,"explanation":"\\u0412\\u043d\\u0435\\u0448\\u043d\\u0438\\u0439 \\u0444\\u0430\\u0439\\u043b \\u0434\\u043b\\u044f \\u043a\\u044d\\u0448\\u0438\\u0440\\u043e\\u0432\\u0430\\u043d\\u0438\\u044f.","xp":5},{"question":"\\u041a\\u0430\\u043a\\u043e\\u0439 \\u0441\\u0435\\u043b\\u0435\\u043a\\u0442\\u043e\\u0440 \\u0438\\u043c\\u0435\\u0435\\u0442 \\u043f\\u0440\\u0438\\u043e\\u0440\\u0438\\u0442\\u0435\\u0442 \\u0432\\u044b\\u0448\\u0435?","type":"single","options":[".class","#id","element"],"correct_answer":1,"explanation":"ID = 100, \\u043a\\u043b\\u0430\\u0441\\u0441 = 10, \\u044d\\u043b\\u0435\\u043c\\u0435\\u043d\\u0442 = 1.","xp":10},{"question":"\\u0427\\u0442\\u043e \\u0434\\u0435\\u043b\\u0430\\u0435\\u0442 !important?","type":"single","options":["\\u0423\\u0434\\u0430\\u043b\\u044f\\u0435\\u0442 \\u0441\\u0442\\u0438\\u043b\\u044c","\\u041f\\u0435\\u0440\\u0435\\u0437\\u0430\\u043f\\u0438\\u0441\\u044b\\u0432\\u0430\\u0435\\u0442 \\u0432\\u0441\\u0451","\\u0421\\u043e\\u0437\\u0434\\u0430\\u0451\\u0442 \\u0430\\u043d\\u0438\\u043c\\u0430\\u0446\\u0438\\u044e"],"correct_answer":1,"explanation":"!important \\u043f\\u0435\\u0440\\u0435\\u0437\\u0430\\u043f\\u0438\\u0441\\u044b\\u0432\\u0430\\u0435\\u0442 \\u043b\\u044e\\u0431\\u044b\\u0435 \\u043f\\u0440\\u0430\\u0432\\u0438\\u043b\\u0430.","xp":10}]}',
        ];

        $lessons[] = [
            'title' => '2.2 Фон и цвета: background, gradient',
            'slug' => 'css-m2-l2',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Фон и цвета: background, gradient

Форматы цветов: HEX (#6366f1), RGB (rgb(99,102,241)), RGBA (с прозрачностью), HSL (hsl(239,84%,67%)), HSLA. background — shorthand для: color, image, position, size, repeat. Градиенты: linear-gradient (линейный), radial-gradient (радиальный), conic-gradient (конический). CSS-переменные для управления цветовой схемой.

```css
.box { background: linear-gradient(135deg, #6366f1, #8b5cf6); }
.hero { background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('hero.jpg') center/cover; }
.circle { background: radial-gradient(circle, #6366f1, #1e293b); }
:root { --primary: #6366f1; --bg: #ffffff; }
```

Резюме: Множество форматов цветов и типов фонов. Градиенты для плавных переходов. CSS-переменные для темизации.
CONTENT
        ];

        $lessons[] = [
            'title' => '📝 Тест: Box Model',
            'slug' => 'quiz-css-m2',
            'type' => 'quiz',
            'sort_order' => 13,
            'is_free' => false,
            'content' => '{"quiz_title":"\\u0422\\u0435\\u0441\\u0442: Box Model","passing_score":70,"questions":[{"question":"\\u0427\\u0442\\u043e \\u0434\\u0435\\u043b\\u0430\\u0435\\u0442 box-sizing: border-box?","type":"single","options":["\\u0423\\u0434\\u0430\\u043b\\u044f\\u0435\\u0442 padding","\\u0412\\u043a\\u043b\\u044e\\u0447\\u0430\\u0435\\u0442 padding\\/border \\u0432 width","\\u0421\\u043e\\u0437\\u0434\\u0430\\u0451\\u0442 \\u0440\\u0430\\u043c\\u043a\\u0443"],"correct_answer":1,"explanation":"border-box \\u0432\\u043a\\u043b\\u044e\\u0447\\u0430\\u0435\\u0442 padding \\u0438 border \\u0432 \\u0448\\u0438\\u0440\\u0438\\u043d\\u0443.","xp":10},{"question":"\\u041a\\u0430\\u043a\\u043e\\u0439 HEX \\u0434\\u043b\\u044f \\u0431\\u0435\\u043b\\u043e\\u0433\\u043e?","type":"single","options":["#000","#fff","#333"],"correct_answer":1,"explanation":"#fff = #ffffff = \\u0431\\u0435\\u043b\\u044b\\u0439.","xp":5},{"question":"\\u0427\\u0442\\u043e \\u0442\\u0430\\u043a\\u043e\\u0435 \\u0441\\u0445\\u043b\\u043e\\u043f\\u044b\\u0432\\u0430\\u043d\\u0438\\u0435 margin?","type":"single","options":["\\u0423\\u0434\\u0432\\u043e\\u0435\\u043d\\u0438\\u0435","\\u041d\\u0430\\u043b\\u043e\\u0436\\u0435\\u043d\\u0438\\u0435 \\u0432\\u0435\\u0440\\u0442\\u0438\\u043a\\u0430\\u043b\\u044c\\u043d\\u044b\\u0445","\\u0423\\u0434\\u0430\\u043b\\u0435\\u043d\\u0438\\u0435"],"correct_answer":1,"explanation":"\\u0412\\u0435\\u0440\\u0442\\u0438\\u043a\\u0430\\u043b\\u044c\\u043d\\u044b\\u0435 margin \\u043d\\u0430\\u043a\\u043b\\u0430\\u0434\\u044b\\u0432\\u0430\\u044e\\u0442\\u0441\\u044f.","xp":10}]}',
        ];

        $lessons[] = [
            'title' => '7.2 Keyframe-анимации',
            'slug' => 'css-m7-l2',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Keyframe-анимации

@keyframes определяет последовательность состояний анимации. animation: name duration timing-function delay iteration-count direction fill-mode play-state. animation-fill-mode: forwards сохраняет конечное состояние. infinite для бесконечного повтора. Всегда учитывайте prefers-reduced-motion для доступности.

```css
@keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
.element { animation: fadeIn 0.5s ease-out forwards; }
.loader { animation: spin 1s linear infinite; }
@media (prefers-reduced-motion: reduce) { * { animation-duration: 0.01ms !important; } }
```

Резюме: @keyframes для анимаций, animation для применения. forwards сохраняет состояние, infinite для повтора. Учитывайте accessibility.
CONTENT
        ];

        $lessons[] = [
            'title' => '📝 Тест: Анимации',
            'slug' => 'quiz-css-m7',
            'type' => 'quiz',
            'sort_order' => 15,
            'is_free' => false,
            'content' => '{"quiz_title":"Тест: Анимации","passing_score":70,"questions":[{"question":"Что такое @keyframes?","type":"single","options":["Свойство","Последовательность состояний","Функция"],"correct_answer":1,"explanation":"@keyframes — последовательность состояний.","xp":5},{"question":"Что делает animation-fill-mode: forwards?","type":"single","options":["Повтор","Сохраняет конечное состояние","Удаляет"],"correct_answer":1,"explanation":"forwards сохраняет конечное состояние.","xp":10},{"question":"Как сделать бесконечную анимацию?","type":"single","options":["infinite","forever","loop"],"correct_answer":0,"explanation":"iteration-count: infinite.","xp":5}]}',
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
