<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReactCourseSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::updateOrCreate(['slug' => 'react-ile-muasir-frontend'], [
            'instructor_id' => 2,
            'category_id' => 4,
            'title' => 'React: Современный фронтенд-разработчик',
            'slug' => 'react-ile-muasir-frontend',
            'description' => 'Изучение React 19: компоненты, хуки, состояние, роутинг, производительность и создание полноценного SPA. 12 модулей, 16 уроков с практикой.',
            'level' => 'intermediate',
            'language' => 'ru',
            'price' => '0.00',
            'subscription_required' => true,
            'featured' => true,
            'status' => 'published',
            'requirements' => ['JavaScript ES6+', 'HTML+CSS', 'Node.js 18+'],
            'what_you_will_learn' => ['JSX и компонентный подход', 'Хуки: useState, useEffect, useRef, useMemo, useCallback', 'Управление формами и событиями', 'Context API и Redux Toolkit', 'Маршрутизация с React Router v7', 'Оптимизация производительности'],
            'target_audience' => ['JS-разработчики', 'Frontend-разработчики', 'Fullstack-новички'],
            'published_at' => now(),
        ]);

        $course->technologies()->sync(Technology::whereIn('slug', ['javascript', 'react'])->pluck('id'));

        $lessons = [];

        // ===================== MODULE 1: ВВЕДЕНИЕ В REACT =====================

        $lessons[] = [
            'title' => '1.1 Что такое React: философия и настройка',
            'slug' => 'react-m1-l1',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Введение в React: философия и настройка проекта

## Теоретическая часть

**React** — это JavaScript-библиотека для создания пользовательских интерфейсов, разработанная компанией Meta (Facebook) в 2013 году. В отличие от Angular или Vue, React — это **библиотека**, а не полноценный фреймворк. Она отвечает только за рендеринг UI (слой View в MVC), всё остальное — экосистема сторонних библиотек.

### Ключевые концепции React

**1. Компонентный подход**
Всё в React — это компоненты. Компонент — это изолированная часть интерфейса со своей логикой и состоянием. Компоненты можно переиспользовать, комбинировать и тестировать изолированно.

**2. Virtual DOM (Виртуальный DOM)**
React хранит лёгкую копию реального DOM-дерева в памяти. При изменении состояния React:
- Создаёт новое Virtual DOM-дерево
- Сравнивает его с предыдущим (diffing)
- Вычисляет минимальный набор изменений
- Применяет изменения к реальному DOM (reconciliation)

Это гораздо быстрее, чем прямой манипуляции с DOM при каждом изменении.

```javascript
// React не трогает DOM напрямую — он работает с Virtual DOM
// Реальный DOM обновляется только минимально необходимыми изменениями
const element = <h1>Hello, World!</h1>;
// React создаёт Virtual DOM-узел, а не реальный DOM-элемент
```

**3. Односторонний поток данных (unidirectional data flow)**
Данные передаются от родительских компонентов к дочерним через props. Это делает поток данных предсказуемым и упрощает отладку.

```javascript
// Данные идут СВЕРХУ ВНИЗ
<App>
  <Header user={user}/>       {/* prop передаётся вниз */}
  <Main>
    <PostList posts={posts}/> {/* prop передаётся вниз */}
  </Main>
</App>
```

### Настройка проекта

**Vite** — современный инструмент сборки (рекомендуется вместо CRA):

```bash
# Создание React-проекта с Vite
npm create vite@latest my-app -- --template react
cd my-app
npm install
npm run dev

# Структура проекта
my-app/
├── src/
│   ├── App.jsx        # Корневой компонент
│   ├── main.jsx       # Точка входа
│   └── index.css      # Глобальные стили
├── public/
├── index.html
├── vite.config.js
└── package.json
```

**Сравнение инструментов:**

| Инструмент | Назначение | Когда использовать |
|-----------|------------|-------------------|
| Vite | Dev-сервер + сборка | Все новые проекты |
| Next.js | Fullstack React-фреймворк | Продакшен, SSR, SEO |
| create-react-app | Устарел | Не рекомендуется |
| Remix | Fullstack с веб-стандартами | Альтернатива Next.js |

## Примеры кода с объяснениями

### Первый React-компонент

```jsx
// src/App.jsx — корневой компонент приложения
import { useState } from 'react';

function App() {
  const [count, setCount] = useState(0);

  return (
    <div>
      <h1>Моё первое React-приложение</h1>
      <p>Счётчик: {count}</p>
      <button onClick={() => setCount(count + 1)}>
        Увеличить
      </button>
    </div>
  );
}

export default App;
```

### Точка входа (main.jsx)

```jsx
// src/main.jsx
import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import App from './App.jsx';
import './index.css';

// React 18+ — новый API с createRoot
createRoot(document.getElementById('root')).render(
  <StrictMode>
    <App />
  </StrictMode>
);
```

## Практические задания

1. Создайте новый проект через Vite: `npm create vite@latest my-app -- --template react`
2. Запустите dev-сервер: `npm run dev`
3. Создайте компонент `Greeting`, который принимает проп `name` и выводит "Привет, {name}!"
4. Добавьте второй компонент `CurrentTime`, который показывает текущее время (используйте `new Date().toLocaleTimeString()`)
5. В `App.jsx` импортируйте оба компонента и отобразите их

## Типичные ошибки

1. ❌ **Прямое изменение DOM** — не используйте `document.getElementById` в React
2. ❌ **Забытый export** — компонент должен быть экспортирован для использования в других файлах
3. ❌ **Мутация props** — props доступны только для чтения, их нельзя изменять
4. ❌ **Незакрытые теги** — в JSX все теги должны быть закрыты: `<br />`, `<img />`

## Резюме

- React — библиотека для UI, не фреймворк
- Virtual DOM — ключевое преимущество производительности
- Односторонний поток данных делает код предсказуемым
- Vite — современный инструмент для создания React-проектов
- Компоненты — основа React: изолированные, переиспользуемые, тестируемые
CONTENT
        ];

        // ===================== LESSON 1.2 =====================

        $lessons[] = [
            'title' => '1.2 JSX: синтаксис и возможности',
            'slug' => 'react-m1-l2',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'CONTENT'
# JSX: синтаксис и возможности

## Теоретическая часть

**JSX (JavaScript XML)** — это синтаксическое расширение JavaScript, которое выглядит как HTML, но на самом деле является синтаксическим сахаром для вызова `React.createElement()`. JSX не является частью React — это отдельный язык, который транспилируется Babel в обычный JavaScript.

### Как JSX превращается в JavaScript

```jsx
// Вы пишете JSX:
const element = <h1 className="title">Hello, World!</h1>;

// Babel превращает это в:
const element = React.createElement(
  'h1',
  { className: 'title' },
  'Hello, World!'
);

// А это, в свою очередь, создаёт Virtual DOM-узел:
// { type: 'h1', props: { className: 'title', children: 'Hello, World!' } }
```

### Правила JSX

**1. Один корневой элемент**
Каждый компонент должен возвращать ОДИН корневой элемент. Используйте `<>...</>` (Fragment) для группировки:

```jsx
// ❌ Ошибка — два корневых элемента
return (
  <h1>Заголовок</h1>
  <p>Текст</p>
);

// ✅ Правильно — один корневой fragment
return (
  <>
    <h1>Заголовок</h1>
    <p>Текст</p>
  </>
);
```

**2. Закрывающие теги**
Все теги должны быть закрыты — даже самозакрывающиеся:

```jsx
<input type="text" /> {/* Правильно */}
<input type="text">  {/* Ошибка! */}
<br />               {/* Правильно */}
<img src="url" />    {/* Правильно */}
```

**3. JavaScript-выражения в {}**
В JSX можно вставлять любые JavaScript-выражения (но не инструкции!):

```jsx
const name = 'Иван';
const isAdmin = true;

// ✅ Выражения работают
<h1>Привет, {name}!</h1>
<p>{isAdmin ? 'Администратор' : 'Пользователь'}</p>
<p>{2 + 2}</p>
<p>{user?.name?.toUpperCase()}</p>

// ❌ Инструкции не работают
<p>{if (true) 'да'}</p>       {/* Ошибка! */}
<p>{for (let i of arr) {}}</p> {/* Ошибка! */}
```

**4. Атрибуты — camelCase**
В JSX атрибуты пишутся в camelCase:

```jsx
// HTML → JSX
// class → className
// for → htmlFor
// tabindex → tabIndex
// readonly → readOnly
// maxlength → maxLength

<input className="input" />           {/* вместо class="input" */}
<label htmlFor="email">Email</label>   {/* вместо for="email" */}
<button tabIndex={0}>Кнопка</button>  {/* вместо tabindex="0" */}
```

**5. Инлайн-стили — объект**
Стили передаются как JavaScript-объект с camelCase-свойствами:

```jsx
const styles = {
  color: '#6366f1',
  fontSize: '16px',       // вместо font-size
  backgroundColor: '#fff', // вместо background-color
  borderRadius: '8px',
  boxShadow: '0 2px 4px rgba(0,0,0,0.1)',
};

<div style={styles}>Текст</div>

// Или инлайн:
<div style={{ color: 'red', marginTop: 20 }}>Текст</div>
```

## Примеры кода с объяснениями

### Условный рендеринг

```jsx
function UserGreeting({ user, notifications }) {
  return (
    <div>
      {/* 1. Тернарный оператор — основной способ */}
      <h1>{user ? `Привет, ${user.name}!` : 'Привет, Гость!'}</h1>

      {/* 2. && — когда нужно показать/скрыть */}
      {user?.isAdmin && <span className="badge">Админ</span>}

      {/* 3. || — значение по умолчанию */}
      <p>Роль: {user?.role || 'Пользователь'}</p>

      {/* 4. Условный класс */}
      <div className={`card ${notifications > 0 ? 'has-notifications' : ''}`}>
        Уведомления: {notifications}
      </div>
    </div>
  );
}
```

### Рендеринг списков

```jsx
function TodoList({ tasks }) {
  return (
    <ul>
      {tasks.map((task) => (
        // key ОБЯЗАТЕЛЕН для списков!
        <li key={task.id} className={task.completed ? 'done' : ''}>
          <input type="checkbox" checked={task.completed} readOnly />
          <span>{task.text}</span>
        </li>
      ))}
    </ul>
  );
}
```

✅ **key** — это уникальный идентификатор элемента в списке. Он помогает React понимать, какие элементы изменились, добавились или удалились. Без key React будет перерисовывать ВЕСЬ список при любом изменении.

### Fragment в деталях

```jsx
import { Fragment } from 'react';

function Table() {
  return (
    <table>
      <tbody>
        <tr>
          {/* Fragment нужен, чтобы не сломать таблицу */}
          <Fragment key="row1">
            <td>Ячейка 1</td>
            <td>Ячейка 2</td>
          </Fragment>
        </tr>
      </tbody>
    </table>
  );
}
```

## Практические задания

1. Создайте компонент `ProfileCard`, который принимает пропсы: `name`, `age`, `avatar`, `role`
2. Используйте условный рендеринг: покажите значок 👑 если роль "admin"
3. Отобразите список навыков (массив строк) через `map`
4. Добавьте классы через тернарный оператор
5. Стилизуйте через инлайн-стили объектом

## Edge Cases

- **Boolean, null, undefined, NaN** — не отображаются в JSX: `{false}`, `{null}`, `{undefined}` ничего не покажут. Но `{0}` и `{NaN}` Покажут "0" и "NaN"!
- **Массивы** — React умеет рендерить массивы: `{[1, 2, 3].map(x => <li>{x}</li>)}`
- **Комментарии** — `{/* комментарий */}` внутри JSX

## Резюме

- JSX — синтаксический сахар для `React.createElement`
- Всегда используйте `className`, `htmlFor`, camelCase-атрибуты
- `{}` для JavaScript-выражений, `key` обязателен для списков
- Fragment (`<>...</>`) для группировки без лишних DOM-узлов
- Тернарный оператор и `&&` для условного рендеринга
CONTENT
        ];

        // ===================== LESSON 1.3 =====================

        $lessons[] = [
            'title' => '1.3 Компоненты: функциональные и props',
            'slug' => 'react-m1-l3',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Компоненты: функциональные и props

## Теоретическая часть

**Компонент** — это функция, которая принимает props (свойства) и возвращает JSX-разметку. Компоненты — строительные блоки React-приложения.

### Функциональные компоненты

Современный React использует только функциональные компоненты. Классовые компоненты считаются устаревшими.

```jsx
// Функциональный компонент — это просто функция!
function Button({ label, onClick, variant = 'primary' }) {
  return (
    <button
      className={`btn btn-${variant}`}
      onClick={onClick}
    >
      {label}
    </button>
  );
}
```

### Props — свойства компонента

Props — это объект, который родитель передаёт дочернему компоненту. Props **нельзя изменять** внутри компонента — они только для чтения.

```jsx
// Родитель передаёт props
function App() {
  return (
    <UserCard
      name="Иван"
      age={25}
      isActive={true}
      skills={['React', 'TypeScript']}
      onEdit={() => console.log('Edit')}
    />
  );
}

// Дочерний компонент принимает props
function UserCard({ name, age, isActive, skills, onEdit }) {
  return (
    <div className={`card ${isActive ? 'active' : ''}`}>
      <h2>{name}</h2>
      <p>Возраст: {age}</p>
      <p>Навыки: {skills.join(', ')}</p>
      <button onClick={onEdit}>Редактировать</button>
    </div>
  );
}
```

### Деструктуризация props

Всегда деструктурируйте props в параметрах — это делает код чище:

```jsx
// ❌ Плохо — обращение через props.
function Card(props) {
  return <div>{props.title} - {props.price}₽</div>;
}

// ✅ Хорошо — деструктуризация
function Card({ title, price, discount = 0 }) {
  const finalPrice = price - (price * discount) / 100;
  return (
    <div>
      <h3>{title}</h3>
      <p>{finalPrice}₽</p>
      {discount > 0 && <span className="discount">-{discount}%</span>}
    </div>
  );
}
```

### Children — вложенное содержимое

Специальный проп `children` содержит всё, что передано между открывающим и закрывающим тегом компонента:

```jsx
function Card({ title, children }) {
  return (
    <div className="card">
      {title && <div className="card-header">{title}</div>}
      <div className="card-body">{children}</div>
    </div>
  );
}

// Использование:
<Card title="Профиль пользователя">
  <p>Имя: Иван</p>
  <p>Email: ivan@mail.com</p>
  <button>Редактировать</button>
</Card>
```

### Типизация props (PropTypes / TypeScript)

**С PropTypes:**

```jsx
import PropTypes from 'prop-types';

function UserCard({ name, age, role }) {
  return <div>{name} ({role}), {age} лет</div>;
}

UserCard.propTypes = {
  name: PropTypes.string.isRequired,
  age: PropTypes.number.isRequired,
  role: PropTypes.oneOf(['user', 'admin', 'moderator']),
};
```

**С TypeScript (рекомендуется):**

```tsx
type User = {
  name: string;
  age: number;
  role: 'user' | 'admin';
};

function UserCard({ name, age, role }: User) {
  return <div>{name} ({role}), {age} лет</div>;
}
```

### Композиция компонентов

React поощряет композицию — создание сложных UI из маленьких компонентов:

```jsx
// Композиция: Layout → Header + Sidebar + Main
function Layout({ children }) {
  return (
    <div className="layout">
      <Header />
      <div className="layout-body">
        <Sidebar />
        <main className="content">{children}</main>
      </div>
    </div>
  );
}

// Использование:
<Layout>
  <PostList posts={posts} />
</Layout>
```

## Практические задания

1. Создайте компонент `Avatar` с пропсами: `src`, `size` (по умолч. 50), `alt`
2. Создайте компонент `UserCard`, который использует `Avatar` внутри себя
3. Добавьте `children` в `UserCard` для дополнительного контента
4. Создайте `List` компонент, который принимает `items` (массив) и `renderItem` (функция-рендер)
5. Соберите страницу профиля из этих компонентов

## Типичные ошибки

1. ❌ **Мутация props** — нельзя делать `props.name = 'Новое имя'`
2. ❌ **Неуникальный key** — все key в списке должны быть уникальны
3. ❌ **Слишком много props** — более 3-4 props — сигнал к декомпозиции
4. ❌ **Сложная вложенность** — если компонент стал >50 строк — разбивайте

## Резюме

- Функциональные компоненты — стандарт современного React
- Props — только для чтения, передаются сверху вниз
- `children` для вложенного содержимого
- Композиция — предпочтительнее наследования
- Проптипизация обязательна для проектов >1 компонента
CONTENT
        ];

        // ===================== QUIZ 1: Basics =====================

        $lessons[] = [
            'title' => '📝 Тест: Основы React',
            'slug' => 'quiz-react-m1',
            'type' => 'quiz',
            'sort_order' => 3,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест: Основы React',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое React?', 'type' => 'single', 'options' => ['Фреймворк', 'Библиотека для UI', 'Язык программирования', 'База данных'], 'correct_answer' => 1, 'explanation' => 'React — библиотека для создания пользовательских интерфейсов.', 'xp' => 5],
                    ['question' => 'Что такое Virtual DOM?', 'type' => 'single', 'options' => ['Настоящий DOM браузера', 'Лёгкая копия DOM в памяти', 'Виртуальная машина', 'Тип данных'], 'correct_answer' => 1, 'explanation' => 'Virtual DOM — легковесное представление реального DOM в памяти.', 'xp' => 10],
                    ['question' => 'Какой атрибут используется вместо class в JSX?', 'type' => 'single', 'options' => ['cssClass', 'className', 'class', 'htmlClass'], 'correct_answer' => 1, 'explanation' => 'className, так как class — зарезервированное слово в JS.', 'xp' => 5],
                    ['question' => 'Зачем нужен key при рендеринге списков?', 'type' => 'single', 'options' => ['Для сортировки', 'Чтобы React мог идентифицировать элементы', 'Для стилизации', 'Для вложенности'], 'correct_answer' => 1, 'explanation' => 'key помогает React определить, какие элементы изменились.', 'xp' => 10],
                    ['question' => 'Что вернёт выражение {null} в JSX?', 'type' => 'single', 'options' => ['null', 'undefined', 'Ничего не отобразит', 'Ошибку'], 'correct_answer' => 2, 'explanation' => 'null, undefined и boolean не отображаются в JSX.', 'xp' => 10],
                    ['question' => 'Как создать фрагмент без лишнего DOM-узла?', 'type' => 'single', 'options' => ['<div></div>', '<></>', '<span></span>', '<fragment></fragment>'], 'correct_answer' => 1, 'explanation' => '<>...</> — сокращённый синтаксис Fragment.', 'xp' => 5],
                    ['question' => 'Можно ли изменить props внутри компонента?', 'type' => 'single', 'options' => ['Да', 'Нет, они только для чтения', 'Только строки', 'Только если через useState'], 'correct_answer' => 1, 'explanation' => 'Props неизменяемы (immutable).', 'xp' => 10],
                    ['question' => 'Что такое композиция компонентов?', 'type' => 'single', 'options' => ['Наследование классов', 'Соединение маленьких компонентов в большие', 'Создание классов', 'Импорт стилей'], 'correct_answer' => 1, 'explanation' => 'Композиция — создание сложных UI из маленьких компонентов.', 'xp' => 10],
                    ['question' => 'Какой инструмент рекомендуется для создания нового React-проекта?', 'type' => 'single', 'options' => ['create-react-app', 'Vite', 'Webpack', 'Gulp'], 'correct_answer' => 1, 'explanation' => 'Vite — современный и быстрый инструмент, рекомендуемый вместо CRA.', 'xp' => 10],
                    ['question' => 'Как передать стили в JSX?', 'type' => 'single', 'options' => ['<div style="color:red">', '<div style={{color:"red"}}>', '<div styles={color:"red"}>', '<div class="{{color:red}}">'], 'correct_answer' => 1, 'explanation' => 'Стили передаются как объект с camelCase-свойствами.', 'xp' => 5],
                ],
            ]),
        ];

        // ===================== MODULE 2: ХУКИ =====================

        $lessons[] = [
            'title' => '2.1 useState: управление состоянием',
            'slug' => 'react-m2-l1',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'CONTENT'
# useState: управление состоянием компонента

## Теоретическая часть

**useState** — это хук React, который позволяет функциональным компонентам иметь внутреннее состояние. Без него компоненты были бы статичными — они бы только отображали переданные props, но не могли бы реагировать на действия пользователя.

```javascript
const [state, setState] = useState(initialValue);
```

- `state` — текущее значение состояния
- `setState` — функция для обновления состояния (вызывает ререндер!)
- `initialValue` — начальное значение (используется только при первом рендере)

### Правила использования хуков

1. Хуки вызываются только на верхнем уровне компонента (не внутри циклов, условий или вложенных функций)
2. Хуки вызываются только в функциональных компонентах или кастомных хуках
3. Порядок вызова хуков должен быть одинаковым при каждом рендере

## Примеры кода с объяснениями

### 1. Счётчик — самый простой пример

```jsx
import { useState } from 'react';

function Counter() {
  const [count, setCount] = useState(0);

  return (
    <div className="counter">
      <h2>Счётчик: {count}</h2>
      <button onClick={() => setCount(count + 1)}>+1</button>
      <button onClick={() => setCount(count - 1)}>-1</button>
      <button onClick={() => setCount(0)}>Сброс</button>
    </div>
  );
}
```

### 2. Функциональная форма setState — когда новое состояние зависит от предыдущего

```jsx
function Counter() {
  const [count, setCount] = useState(0);

  // ✅ Функциональная форма — гарантирует актуальное значение
  const increment = () => {
    setCount(prev => prev + 1);
    setCount(prev => prev + 1); // +2 за один клик!
  };

  // ❌ Обычная форма — может привести к багам при быстрых кликах
  const badIncrement = () => {
    setCount(count + 1);
    setCount(count + 1); // всё равно +1, потому что count ещё не обновлён
  };

  return (
    <div>
      <p>Счёт: {count}</p>
      <button onClick={increment}>+2</button>
    </div>
  );
}
```

### 3. Работа с объектами в состоянии

```jsx
function UserForm() {
  const [user, setUser] = useState({
    name: '',
    email: '',
    age: 0,
  });

  // ✅ ВАЖНО: создаём НОВЫЙ объект (иммутабельность!)
  const updateField = (field, value) => {
    setUser(prev => ({
      ...prev,         // копируем все старые поля
      [field]: value,  // перезаписываем только нужное поле
    }));
  };

  // ❌ Так делать НЕЛЬЗЯ — мутация состояния!
  const badUpdate = (field, value) => {
    user[field] = value;     // мутация!
    setUser(user);           // React не заметит изменений!
  };

  return (
    <div>
      <input value={user.name} onChange={e => updateField('name', e.target.value)} />
      <input value={user.email} onChange={e => updateField('email', e.target.value)} />
      <p>{user.name} ({user.email})</p>
    </div>
  );
}
```

### 4. Несколько состояний против одного объекта

```jsx
// ✅ Вариант 1: отдельные useState для каждого поля (проще)
function SignupForm() {
  const [name, setName] = useState('');
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');

  return (
    <form>
      <input value={name} onChange={e => setName(e.target.value)} />
      <input value={email} onChange={e => setEmail(e.target.value)} />
      <input type="password" value={password} onChange={e => setPassword(e.target.value)} />
    </form>
  );
}

// ✅ Вариант 2: один объект (когда поля связаны)
function SignupForm() {
  const [form, setForm] = useState({ name: '', email: '', password: '' });

  const update = (field) => (e) => {
    setForm(prev => ({ ...prev, [field]: e.target.value }));
  };

  return (
    <form>
      <input value={form.name} onChange={update('name')} />
      <input value={form.email} onChange={update('email')} />
      <input type="password" value={form.password} onChange={update('password')} />
    </form>
  );
}
```

### 5. Подъём состояния (Lifting State Up)

Когда несколько компонентов должны синхронизироваться, состояние поднимается в общего родителя:

```jsx
function App() {
  const [selectedLanguage, setSelectedLanguage] = useState('all');

  return (
    <div>
      {/* Фильтр управляет состоянием */}
      <LanguageFilter
        selected={selectedLanguage}
        onChange={setSelectedLanguage}
      />
      {/* Список проектов использует то же состояние */}
      <ProjectList filter={selectedLanguage} />
    </div>
  );
}

function LanguageFilter({ selected, onChange }) {
  return (
    <select value={selected} onChange={e => onChange(e.target.value)}>
      <option value="all">Все</option>
      <option value="javascript">JavaScript</option>
      <option value="python">Python</option>
    </select>
  );
}

function ProjectList({ filter }) {
  const projects = getProjects(filter); // фильтрация
  return (
    <ul>
      {projects.map(p => <li key={p.id}>{p.name}</li>)}
    </ul>
  );
}
```

## Практические задания

1. **To-Do List**: создайте компонент с useState для массива задач. Добавьте: добавление, удаление, отметку выполнения
2. **Калькулятор**: два поля ввода (числа), select для операции (+, -, *, /), результат в реальном времени
3. **Аккордеон**: список вопросов, при клике открывается/закрывается ответ (только один открыт)

## Типичные ошибки

1. ❌ **Мутация состояния** — никогда не меняйте state напрямую: `state.count = 5`
2. ❌ **Забытый spread** — при обновлении объектов: `setState({ ...prev, key: newVal })`
3. ❌ **Вызов setState в рендере** — приводит к бесконечному циклу
4. ❌ **Использование устаревшего state** — если новое состояние зависит от старого, используйте функциональную форму

## Резюме

- `useState(initial)` — базовый хук для состояния
- `setState` может принимать новое значение ИЛИ функцию `prev => newState`
- Состояние иммутабельно — всегда создавайте новые объекты/массивы
- Поднимайте состояние вверх для синхронизации компонентов
- Правило хуков: только на верхнем уровне, только в функциональных компонентах
CONTENT
        ];

        // ===================== LESSON 2.2 =====================

        $lessons[] = [
            'title' => '2.2 useEffect: сайд-эффекты',
            'slug' => 'react-m2-l2',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'CONTENT'
# useEffect: сайд-эффекты в React

## Теоретическая часть

**useEffect** — хук для выполнения побочных эффектов (side effects) в функциональных компонентах. Сайд-эффекты — это операции, которые влияют на внешний мир или зависят от него: HTTP-запросы, таймеры, подписки на события, манипуляции с DOM, работа с localStorage.

```javascript
useEffect(() => {
  // Эффект — выполняется после рендера
  return () => {
    // Функция очистки — выполняется перед размонтированием
  };
}, [dependencies]); // Массив зависимостей
```

### Три варианта useEffect

```jsx
// 1. Без зависимостей — выполняется после КАЖДОГО рендера
useEffect(() => {
  console.log('Рендер!');
}); // редко используется — вызывает бесконечные циклы

// 2. Пустой массив [] — только при МОНТИРОВАНИИ
useEffect(() => {
  fetchData();
}, []); // аналог componentDidMount

// 3. С зависимостями — при изменении зависимостей
useEffect(() => {
  document.title = `Уведомления: ${count}`;
}, [count]); // выполняется когда count меняется
```

## Примеры кода с объяснениями

### 1. Загрузка данных с сервера

```jsx
import { useState, useEffect } from 'react';

function UserList() {
  const [users, setUsers] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    // Асинхронная функция внутри эффекта
    const fetchUsers = async () => {
      try {
        setLoading(true);
        const response = await fetch('https://jsonplaceholder.typicode.com/users');
        if (!response.ok) throw new Error('Ошибка загрузки');
        const data = await response.json();
        setUsers(data);
      } catch (err) {
        setError(err.message);
      } finally {
        setLoading(false);
      }
    };

    fetchUsers();
  }, []); // [] — выполняется один раз при монтировании

  if (loading) return <div className="spinner">Загрузка...</div>;
  if (error) return <div className="error">Ошибка: {error}</div>;

  return (
    <ul>
      {users.map(user => (
        <li key={user.id}>{user.name} — {user.email}</li>
      ))}
    </ul>
  );
}
```

### 2. Функция очистки — таймер

```jsx
function Timer() {
  const [seconds, setSeconds] = useState(0);

  useEffect(() => {
    const intervalId = setInterval(() => {
      setSeconds(prev => prev + 1);
    }, 1000);

    // Функция очистки — вызывается при размонтировании
    return () => {
      clearInterval(intervalId);
      console.log('Таймер остановлен');
    };
  }, []); // пустой массив — таймер запускается один раз

  return <div>Прошло секунд: {seconds}</div>;
}
```

✅ **Функция очистки (cleanup) критически важна!** Без неё:
- Таймеры продолжают работать после ухода со страницы (утечка памяти)
- Подписки на события остаются активными
- HTTP-запросы могут обновить состояние размонтированного компонента

### 3. Подписка на события с очисткой

```jsx
function MouseTracker() {
  const [position, setPosition] = useState({ x: 0, y: 0 });
  const [isTracking, setIsTracking] = useState(false);

  useEffect(() => {
    if (!isTracking) return;

    const handleMouseMove = (e) => {
      setPosition({ x: e.clientX, y: e.clientY });
    };

    window.addEventListener('mousemove', handleMouseMove);

    // ОБЯЗАТЕЛЬНО отписываемся
    return () => {
      window.removeEventListener('mousemove', handleMouseMove);
    };
  }, [isTracking]); // Переподписка при изменении isTracking

  return (
    <div>
      <button onClick={() => setIsTracking(prev => !prev)}>
        {isTracking ? 'Остановить' : 'Отслеживать'}
      </button>
      {isTracking && (
        <p>Мышь: {position.x}, {position.y}</p>
      )}
    </div>
  );
}
```

### 4. useEffect с зависимостью — поиск (debounce)

```jsx
function SearchUsers() {
  const [query, setQuery] = useState('');
  const [results, setResults] = useState([]);
  const [isSearching, setIsSearching] = useState(false);

  useEffect(() => {
    if (!query.trim()) {
      setResults([]);
      return;
    }

    // Debounce: ждём 300мс после последнего ввода
    const timeoutId = setTimeout(async () => {
      setIsSearching(true);
      try {
        const res = await fetch(`https://api.example.com/users?q=${query}`);
        const data = await res.json();
        setResults(data);
      } catch (err) {
        console.error(err);
      } finally {
        setIsSearching(false);
      }
    }, 300);

    // Очистка предыдущего таймаута
    return () => clearTimeout(timeoutId);
  }, [query]); // срабатывает при каждом изменении query

  return (
    <div>
      <input
        type="text"
        value={query}
        onChange={e => setQuery(e.target.value)}
        placeholder="Поиск пользователей..."
      />
      {isSearching && <div>Поиск...</div>}
      <ul>
        {results.map(user => (
          <li key={user.id}>{user.name}</li>
        ))}
      </ul>
    </div>
  );
}
```

### 5. useLayoutEffect — синхронные измерения DOM

```jsx
import { useState, useLayoutEffect, useRef } from 'react';

function Tooltip({ text, targetRef }) {
  const tooltipRef = useRef(null);
  const [position, setPosition] = useState({ top: 0, left: 0 });

  // useLayoutEffect — выполняется СИНХРОННО после мутаций DOM
  // Используется для измерений ДО того, как пользователь увидит экран
  useLayoutEffect(() => {
    if (!targetRef.current || !tooltipRef.current) return;

    const targetRect = targetRef.current.getBoundingClientRect();
    const tooltipRect = tooltipRef.current.getBoundingClientRect();

    setPosition({
      top: targetRect.top - tooltipRect.height - 8,
      left: targetRect.left + (targetRect.width - tooltipRect.width) / 2,
    });
  }, [text, targetRef]);

  return (
    <div
      ref={tooltipRef}
      className="tooltip"
      style={{ top: position.top, left: position.left }}
    >
      {text}
    </div>
  );
}
```

## Практические задания

1. **Таймер обратного отсчёта**: создайте компонент, который показывает обратный отсчёт от N до 0, используя useEffect с setInterval
2. **Погода**: по кнопке загружайте данные о погоде через fetch (можно mock) с разными состояниями: загрузка, успех, ошибка
3. **Автосохранение формы**: сохраняйте содержимое textarea в localStorage каждые 2 секунды при изменении

## Предупреждения и типичные ошибки

1. ❌ **Бесконечный цикл** — если вы передаёте в зависимости то, что меняется внутри эффекта: `useEffect(() => setCount(count + 1), [count])`
2. ❌ **Забытая очистка** — таймеры, подписки, AbortController должны быть очищены
3. ❌ **Неиспользованные зависимости** — если вы используете переменную внутри эффекта, но не указали её в массиве зависимостей, React выдаст предупреждение. Используйте ESLint плагин `eslint-plugin-react-hooks`
4. ❌ **Async эффект напрямую** — `useEffect(async () => {...})` не работает! Создавайте асинхронную функцию внутри

## Резюме

- `useEffect(fn, [deps])` — для сайд-эффектов (fetch, таймеры, подписки)
- Функция очистки (return fn) предотвращает утечки памяти
- `[]` — выполняется один раз при монтировании
- `[dep]` — выполняется при изменении dep
- `useLayoutEffect` — синхронный, для измерений DOM до отрисовки
- Всегда указывайте правильные зависимости
CONTENT
        ];

        // ===================== LESSON 2.3 =====================

        $lessons[] = [
            'title' => '2.3 useRef, useMemo, useCallback',
            'slug' => 'react-m2-l3',
            'type' => 'text',
            'sort_order' => 6,
            'is_free' => false,
            'content' => <<<'CONTENT'
# useRef, useMemo, useCallback — продвинутые хуки

## Теоретическая часть

### useRef — ссылка на DOM и mutable-значения

`useRef` создаёт объект с свойством `.current`, который сохраняется между рендерами. В отличие от `useState`, изменение `ref.current` НЕ вызывает ререндер.

**Три применения:**
1. Доступ к DOM-элементам
2. Хранение mutable-значений (без ререндера)
3. Сохранение предыдущего значения

```jsx
const ref = useRef(initialValue);
// ref.current — можно читать и изменять без ререндера
```

### useMemo — мемоизация вычислений

`useMemo` кэширует результат дорогих вычислений и пересчитывает его только при изменении зависимостей.

```jsx
const memoizedValue = useMemo(() => {
  return expensiveCalculation(a, b);
}, [a, b]); // пересчитывается только если a или b изменились
```

### useCallback — мемоизация функций

`useCallback` возвращает мемоизированную версию функции, которая изменяется только при изменении зависимостей. По сути, это `useMemo` для функций.

```jsx
const memoizedCallback = useCallback(() => {
  doSomething(a, b);
}, [a, b]);
```

## Примеры кода с объяснениями

### 1. useRef — фокус на input

```jsx
import { useRef } from 'react';

function AutoFocusInput() {
  const inputRef = useRef(null);

  const handleFocus = () => {
    // Доступ к реальному DOM-элементу
    inputRef.current.focus();
    inputRef.current.style.borderColor = '#6366f1';
  };

  return (
    <div>
      <input ref={inputRef} type="text" placeholder="Нажмите кнопку для фокуса" />
      <button onClick={handleFocus}>Фокус</button>
    </div>
  );
}
```

### 2. useRef — подсчёт рендеров (без ререндера)

```jsx
function RenderCounter() {
  const [count, setCount] = useState(0);
  const renderCount = useRef(0);

  // Обновляем счётчик при каждом рендере
  renderCount.current += 1;

  return (
    <div>
      <p>Значение счётчика: {count}</p>
      <p>Компонент рендерился: {renderCount.current} раз</p>
      <button onClick={() => setCount(c => c + 1)}>Ре-рендер</button>
    </div>
  );
}
```

### 3. useRef — предыдущее значение

```jsx
function usePrevious(value) {
  const ref = useRef();
  useEffect(() => {
    ref.current = value; // сохраняем после рендера
  }, [value]);
  return ref.current; // возвращаем предыдущее значение
}

function Counter() {
  const [count, setCount] = useState(0);
  const prevCount = usePrevious(count);

  return (
    <div>
      <p>Сейчас: {count}, Было: {prevCount}</p>
      <button onClick={() => setCount(c => c + 1)}>+</button>
    </div>
  );
}
```

### 4. useMemo — фильтрация большого списка

```jsx
function UserList({ users, searchQuery, roleFilter }) {
  // ✅ useMemo — фильтрация происходит только при изменении users, searchQuery или roleFilter
  const filteredUsers = useMemo(() => {
    console.log('Фильтрация... (только при изменении зависимостей)');
    return users.filter(user => {
      const matchesSearch = user.name.toLowerCase().includes(searchQuery.toLowerCase());
      const matchesRole = !roleFilter || user.role === roleFilter;
      return matchesSearch && matchesRole;
    });
  }, [users, searchQuery, roleFilter]);

  return (
    <ul>
      {filteredUsers.map(user => (
        <li key={user.id}>{user.name} — {user.role}</li>
      ))}
    </ul>
  );
}
```

### 5. useCallback — предотвращение лишних ререндеров дочерних компонентов

```jsx
import { useState, useCallback, memo } from 'react';

// memo — предотвращает ререндер, если props не изменились
const ExpensiveList = memo(function ExpensiveList({ items, onDelete }) {
  console.log('ExpensiveList рендер!');
  return (
    <ul>
      {items.map(item => (
        <li key={item.id}>
          {item.text}
          <button onClick={() => onDelete(item.id)}>Удалить</button>
        </li>
      ))}
    </ul>
  );
});

function App() {
  const [items, setItems] = useState([
    { id: 1, text: 'Изучить React' },
    { id: 2, text: 'Написать проект' },
  ]);
  const [count, setCount] = useState(0);

  // ✅ useCallback — функция создаётся только один раз (пока items не изменится)
  const handleDelete = useCallback((id) => {
    setItems(prev => prev.filter(item => item.id !== id));
  }, []); // нет зависимостей — функция стабильна

  // ❌ Без useCallback — новая функция каждый рендер → ExpensiveList будет ререндериться
  // const handleDelete = (id) => setItems(prev => prev.filter(item => item.id !== id));

  return (
    <div>
      <p>Счётчик (не влияет на список): {count}</p>
      <button onClick={() => setCount(c => c + 1)}>+</button>
      <ExpensiveList items={items} onDelete={handleDelete} />
    </div>
  );
}
```

### 6. React.memo — мемоизация компонента

```jsx
const MovieCard = memo(function MovieCard({ title, year, rating }) {
  console.log(`Рендер: ${title}`);
  return (
    <div className="card">
      <h3>{title} ({year})</h3>
      <p>Рейтинг: {rating}/10</p>
    </div>
  );
});

// В родителе:
function MovieList({ movies, sortBy }) {
  // sortedMovies меняется только при изменении movies или sortBy
  const sortedMovies = useMemo(() => {
    return [...movies].sort((a, b) => a[sortBy] > b[sortBy] ? 1 : -1);
  }, [movies, sortBy]);

  return (
    <div className="grid">
      {sortedMovies.map(movie => (
        <MovieCard key={movie.id} title={movie.title} year={movie.year} rating={movie.rating} />
      ))}
    </div>
  );
}
```

## Когда использовать каждый хук

| Хук | Когда использовать | Пример |
|-----|-------------------|--------|
| `useRef` | Доступ к DOM, хранение значений без ререндера | Фокус, таймеры, предыдущие значения |
| `useMemo` | Дорогие вычисления, стабилизация ссылок | Фильтрация, сортировка, трансформация |
| `useCallback` | Стабилизация функций для memo-компонентов | Callback для дочерних компонентов |
| `React.memo` | Компонент ререндерится часто с теми же props | Списки, карточки, таблицы |

## Практические задания

1. **Видеоплеер**: создайте компонент с useRef для управления video-элементом (play/pause, progress)
2. **Поиск с debounce**: используйте useRef для хранения таймера debounce, useMemo для фильтрации
3. **Корзина**: создайте компонент корзины с useMemo для подсчёта итоговой суммы и useCallback для функций добавления/удаления

## Антипаттерны

1. ❌ **Преждевременная оптимизация** — не оборачивайте всё подряд в useMemo/useCallback. Сначала напишите рабочий код, потом профилируйте
2. ❌ **useMemo для простых операций** — сложение, конкатенация — тривиальны, useMemo только добавит оверхед
3. ❌ **useRef для данных, которые должны вызвать ререндер** — используйте useState
4. ❌ **Зависимости useCallback хуже, чем без него** — если useCallback имеет много зависимостей, он будет создаваться так же часто

## Резюме

- `useRef` — доступ к DOM и mutable-значения (без ререндера)
- `useMemo` — мемоизация дорогих вычислений
- `useCallback` — мемоизация функций (стабилизация ссылок)
- `React.memo` — мемоизация компонента (предотвращает ререндер при тех же props)
- Оптимизируйте только то, что реально тормозит. Профилируйте перед оптимизацией!
CONTENT
        ];

        // ===================== QUIZ 2: Хуки =====================

        $lessons[] = [
            'title' => '📝 Тест: Хуки React',
            'slug' => 'quiz-react-m2',
            'type' => 'quiz',
            'sort_order' => 7,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Хуки React',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что возвращает useState?', 'type' => 'single', 'options' => ['Одно значение', 'Массив [state, setState]', 'Объект {state, setState}', 'Функцию'], 'correct_answer' => 1, 'explanation' => 'useState возвращает массив из двух элементов.', 'xp' => 5],
                    ['question' => 'Когда выполняется useEffect с []?', 'type' => 'single', 'options' => ['При каждом рендере', 'Только при монтировании', 'При изменении любой переменной', 'Никогда'], 'correct_answer' => 1, 'explanation' => '[] означает выполнение только при монтировании компонента.', 'xp' => 10],
                    ['question' => 'Зачем нужна функция очистки в useEffect?', 'type' => 'single', 'options' => ['Для ускорения', 'Для предотвращения утечек памяти', 'Для логирования', 'Не обязательна'], 'correct_answer' => 1, 'explanation' => 'Функция очистки отменяет таймеры, подписки, запросы.', 'xp' => 10],
                    ['question' => 'Что делает useRef?', 'type' => 'single', 'options' => ['Создаёт состояние', 'Создаёт ссылку на DOM или mutable-значение', 'Мемоизирует значение', 'Вызывает эффект'], 'correct_answer' => 1, 'explanation' => 'useRef хранит ссылку без вызова ререндера.', 'xp' => 10],
                    ['question' => 'Когда использовать useMemo?', 'type' => 'single', 'options' => ['Для всего подряд', 'Для дорогих вычислений', 'Для работы с DOM', 'Для событий'], 'correct_answer' => 1, 'explanation' => 'useMemo — для мемоизации дорогих вычислений.', 'xp' => 10],
                    ['question' => 'Что проверяет React.memo?', 'type' => 'single', 'options' => ['Состояние', 'Props компонента', 'Типы данных', 'Скорость'], 'correct_answer' => 1, 'explanation' => 'React.memo предотвращает ререндер при неизменных props.', 'xp' => 10],
                    ['question' => 'Вызывает ли изменение ref.current ререндер?', 'type' => 'single', 'options' => ['Да', 'Нет', 'Иногда', 'Только при первом изменении'], 'correct_answer' => 1, 'explanation' => 'Изменение ref.current НЕ вызывает ререндер.', 'xp' => 10],
                    ['question' => 'Что произойдёт без массива зависимостей в useEffect?', 'type' => 'single', 'options' => ['Ошибка', 'Выполняется при каждом рендере', 'Не выполнится', 'Оптимизация'], 'correct_answer' => 1, 'explanation' => 'Без зависимостей useEffect выполняется после каждого рендера.', 'xp' => 10],
                    ['question' => 'Как правильно обновить состояние на основе предыдущего?', 'type' => 'single', 'options' => ['setState(state + 1)', 'setState(prev => prev + 1)', 'state += 1', 'state = state + 1'], 'correct_answer' => 1, 'explanation' => 'Функциональная форма гарантирует актуальное значение.', 'xp' => 15],
                    ['question' => 'Можно ли вызвать хук внутри условия?', 'type' => 'single', 'options' => ['Да', 'Нет, это нарушает правила хуков', 'Можно, но не рекомендуется', 'Только useEffect'], 'correct_answer' => 1, 'explanation' => 'Хуки вызываются только на верхнем уровне компонента.', 'xp' => 10],
                ],
            ]),
        ];

        // ===================== MODULE 3: ФОРМЫ И СОБЫТИЯ =====================

        $lessons[] = [
            'title' => '3.1 Формы: контролируемые и неконтролируемые',
            'slug' => 'react-m3-l1',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Формы: контролируемые и неконтролируемые компоненты

## Теоретическая часть

React предлагает два подхода к работе с формами:

**1. Контролируемые компоненты** — данные формы хранятся в state React, и каждый ввод обновляет state через onChange. React — "единственный источник правды".

**2. Неконтролируемые компоненты** — данные хранятся в DOM, React получает к ним доступ через useRef только при необходимости.

### Контролируемые компоненты (рекомендуется)

```jsx
function LoginForm() {
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [errors, setErrors] = useState({});

  const handleSubmit = (e) => {
    e.preventDefault();

    // Валидация
    const newErrors = {};
    if (!email) newErrors.email = 'Email обязателен';
    if (!password) newErrors.password = 'Пароль обязателен';
    if (password.length < 6) newErrors.password = 'Мин. 6 символов';

    if (Object.keys(newErrors).length > 0) {
      setErrors(newErrors);
      return;
    }

    // Отправка
    console.log('Вход:', { email, password });
  };

  return (
    <form onSubmit={handleSubmit} noValidate>
      <div className="field">
        <label htmlFor="email">Email</label>
        <input
          id="email"
          type="email"
          value={email}
          onChange={e => {
            setEmail(e.target.value);
            setErrors(prev => ({ ...prev, email: '' }));
          }}
          className={errors.email ? 'error' : ''}
        />
        {errors.email && <span className="error-text">{errors.email}</span>}
      </div>

      <div className="field">
        <label htmlFor="password">Пароль</label>
        <input
          id="password"
          type="password"
          value={password}
          onChange={e => setPassword(e.target.value)}
          className={errors.password ? 'error' : ''}
        />
        {errors.password && <span className="error-text">{errors.password}</span>}
      </div>

      <button type="submit">Войти</button>
    </form>
  );
}
```

### Неконтролируемые компоненты (для простых случаев)

```jsx
function SimpleForm() {
  const nameRef = useRef(null);
  const emailRef = useRef(null);

  const handleSubmit = (e) => {
    e.preventDefault();
    // Читаем значения напрямую из DOM
    const formData = {
      name: nameRef.current.value,
      email: emailRef.current.value,
    };
    console.log('Данные:', formData);
  };

  return (
    <form onSubmit={handleSubmit}>
      <input ref={nameRef} type="text" placeholder="Имя" defaultValue="" />
      <input ref={emailRef} type="email" placeholder="Email" defaultValue="" />
      <button type="submit">Отправить</button>
    </form>
  );
}
```

### Когда что использовать

| Критерий | Контролируемые | Неконтролируемые |
|----------|---------------|-------------------|
| Валидация в реальном времени | ✅ Отлично | ❌ Сложно |
| Мгновенная обратная связь | ✅ Да | ❌ Нет |
| Динамические поля | ✅ Легко | ❌ Трудно |
| Простые формы | ✅ Нормально | ✅ Проще |
| Загрузка файлов | ❌ Только через ref | ✅ Естественно |
| Производительность | Чуть медленнее | Быстрее |

### React Hook Form — библиотека для сложных форм

```bash
npm install react-hook-form
```

```jsx
import { useForm } from 'react-hook-form';

function RegisterForm() {
  const {
    register,        // регистрация поля
    handleSubmit,    // обработка отправки
    formState: { errors, isSubmitting },
    watch,           // отслеживание значения
    reset,           // сброс формы
  } = useForm({
    defaultValues: {
      name: '',
      email: '',
      password: '',
      agree: false,
    },
  });

  const onSubmit = async (data) => {
    // data — валидированные данные формы
    await fetch('/api/register', { method: 'POST', body: JSON.stringify(data) });
    reset(); // очистка формы после успеха
  };

  const password = watch('password'); // отслеживаем пароль для валидации

  return (
    <form onSubmit={handleSubmit(onSubmit)}>
      <input
        {...register('name', {
          required: 'Имя обязательно',
          minLength: { value: 2, message: 'Минимум 2 символа' },
        })}
        placeholder="Имя"
      />
      {errors.name && <span>{errors.name.message}</span>}

      <input
        type="email"
        {...register('email', {
          required: 'Email обязателен',
          pattern: {
            value: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
            message: 'Неверный формат email',
          },
        })}
        placeholder="Email"
      />
      {errors.email && <span>{errors.email.message}</span>}

      <input
        type="password"
        {...register('password', {
          required: 'Пароль обязателен',
          minLength: { value: 8, message: 'Минимум 8 символов' },
          validate: {
            hasUpperCase: v => /[A-Z]/.test(v) || 'Нужна заглавная буква',
            hasNumber: v => /[0-9]/.test(v) || 'Нужна цифра',
          },
        })}
        placeholder="Пароль"
      />
      {errors.password && <span>{errors.password.message}</span>}

      <label>
        <input type="checkbox" {...register('agree', { required: 'Примите соглашение' })} />
        Согласен с условиями
      </label>
      {errors.agree && <span>{errors.agree.message}</span>}

      <button type="submit" disabled={isSubmitting}>
        {isSubmitting ? 'Отправка...' : 'Зарегистрироваться'}
      </button>
    </form>
  );
}
```

## Практические задания

1. **Форма регистрации**: поля — имя, email, пароль, подтверждение пароля. Валидация: email формат, пароль > 6 символов, пароли совпадают
2. **Форма с динамическими полями**: кнопка "+" добавляет новое поле, "-" удаляет. Собирайте массив значений
3. **Редактор профиля**: загрузите данные из API, отобразите в форме, при изменении подсвечивайте несохранённые изменения

## Типичные ошибки

1. ❌ **Забытый value и onChange** — в контролируемых компонентах оба обязательны
2. ❌ **Мутация state формы** — всегда создавайте новый объект: `setForm(prev => ({...prev, [field]: value}))`
3. ❌ **Отсутствие preventDefault()** — без `e.preventDefault()` форма перезагрузит страницу
4. ❌ **Смешивание контролируемых и неконтролируемых** — либо все поля контролируемые, либо все неконтролируемые

## Резюме

- Контролируемые формы — state управляет каждым полем через onChange
- Неконтролируемые — useRef для доступа к DOM
- React Hook Form — библиотека для сложных форм с валидацией
- Всегда используйте `e.preventDefault()` в onSubmit
- Для чекбоксов используйте `e.target.checked`, для остальных — `e.target.value`
CONTENT
        ];

        // ===================== LESSON 3.2 =====================

        $lessons[] = [
            'title' => '3.2 Обработка событий и синтетические события',
            'slug' => 'react-m3-l2',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Обработка событий и синтетические события

## Теоретическая часть

React использует **синтетические события (SyntheticEvent)** — кросс-браузерную обёртку над нативными событиями браузера. Это обеспечивает одинаковое поведение во всех браузерах.

### Синтетические vs Нативные события

```javascript
// React: SyntheticEvent (кросс-браузерная обёртка)
onClick, onSubmit, onChange, onMouseEnter, etc.

// Нативный DOM: addEventListener
element.addEventListener('click', handler)
```

**Ключевая особенность:** SyntheticEvent — это пул (pool). После выполнения колбэка свойства события обнуляются для переиспользования. Нельзя читать событие асинхронно:

```jsx
// ❌ Ошибка — событие обнулилось
function handleClick(e) {
  setTimeout(() => {
    console.log(e.target); // null! Событие обнулено
  }, 100);
}

// ✅ Правильно — сохранить нужные поля
function handleClick(e) {
  const target = e.target; // сохраняем ДО асинхронной операции
  setTimeout(() => {
    console.log(target);
  }, 100);
}

// ✅ Или: e.persist() (устарело в React 17+, не нужно в 18+)
```

### Основные события

```jsx
// Мышиные события
onClick       // клик
onDoubleClick // двойной клик
onContextMenu // правая кнопка
onMouseEnter  // вход на элемент
onMouseLeave  // выход с элемента
onMouseMove   // движение мыши

// Клавиатурные события
onKeyDown     // клавиша нажата
onKeyUp       // клавиша отпущена
onKeyPress    // клавиша нажата (устарело)

// Формы
onChange      // изменение значения
onSubmit      // отправка формы
onFocus       // фокус
onBlur        // потеря фокуса
onInput       // ввод (редко)

// Скролл
onScroll      // прокрутка

// Буфер обмена
onCopy, onPaste, onCut
```

## Примеры кода с объяснениями

### 1. Передача аргументов в обработчик

```jsx
function UserList({ users, onSelect, onDelete }) {
  return (
    <ul>
      {users.map(user => (
        <li key={user.id}>
          {user.name}

          {/* ✅ Правильно: стрелочная функция передаёт аргумент */}
          <button onClick={() => onSelect(user.id)}>
            Выбрать
          </button>

          {/* ❌ Ошибка: функция вызывается сразу при рендере! */}
          <button onClick={onDelete(user.id)}>
            Удалить
          </button>

          {/* ✅ Правильно: обёртка */}
          <button onClick={(e) => {
            e.stopPropagation();
            onDelete(user.id);
          }}>
            Удалить (без всплытия)
          </button>
        </li>
      ))}
    </ul>
  );
}
```

### 2. stopPropagation и preventDefault

```jsx
function Modal({ onClose, children }) {
  // Клик на затемнённый фон закрывает модалку
  const handleOverlayClick = (e) => {
    // e.target — элемент, на котором кликнули
    // e.currentTarget — элемент, на котором висит обработчик
    if (e.target === e.currentTarget) {
      onClose();
    }
  };

  return (
    <div className="modal-overlay" onClick={handleOverlayClick}>
      <div className="modal-content" onClick={e => e.stopPropagation()}>
        <button className="close-button" onClick={onClose}>×</button>
        {children}
      </div>
    </div>
  );
}

function Link({ href, children, onClick }) {
  const handleClick = (e) => {
    e.preventDefault(); // отменяем переход
    onClick(href);      // вызываем свой обработчик
  };

  return <a href={href} onClick={handleClick}>{children}</a>;
}
```

### 3. Делегирование событий

В отличие от нативного JS, React сам использует делегирование — все события навешиваются на корневой элемент (root). Поэтому в React нет проблем с "живыми" коллекциями.

```jsx
function TodoList() {
  const [items, setItems] = useState([
    { id: 1, text: 'Изучить React', done: false },
    { id: 2, text: 'Написать проект', done: false },
  ]);

  // React сам обрабатывает делегирование — один обработчик на root
  const handleToggle = (id) => {
    setItems(prev => prev.map(item =>
      item.id === id ? { ...item, done: !item.done } : item
    ));
  };

  return (
    <ul className="todo-list">
      {items.map(item => (
        <li
          key={item.id}
          onClick={() => handleToggle(item.id)}
          className={item.done ? 'done' : ''}
        >
          {item.text}
        </li>
      ))}
    </ul>
  );
}
```

### 4. Кастомный хук для клавиатурных сокращений

```jsx
function useKeyPress(targetKey, handler) {
  useEffect(() => {
    const handleKeyDown = (e) => {
      if (e.key === targetKey && !e.repeat) {
        handler(e);
      }
    };

    window.addEventListener('keydown', handleKeyDown);
    return () => window.removeEventListener('keydown', handleKeyDown);
  }, [targetKey, handler]);
}

function App() {
  const [isOpen, setIsOpen] = useState(false);

  useKeyPress('Escape', () => setIsOpen(false));
  useKeyPress('n', () => setIsOpen(true));

  return (
    <div>
      <h1>Моё приложение</h1>
      <p>Нажмите N для открытия, Escape для закрытия</p>
      {isOpen && (
        <div className="panel">
          <p>Панель открыта</p>
          <button onClick={() => setIsOpen(false)}>Закрыть</button>
        </div>
      )}
    </div>
  );
}
```

### 5. Обработка Drag & Drop

```jsx
function DragAndDropList() {
  const [items, setItems] = useState(['A', 'B', 'C', 'D']);
  const dragItem = useRef(null);

  const handleDragStart = (index) => {
    dragItem.current = index;
  };

  const handleDragOver = (e) => {
    e.preventDefault(); // разрешаем drop
  };

  const handleDrop = (index) => {
    const newItems = [...items];
    const [moved] = newItems.splice(dragItem.current, 1);
    newItems.splice(index, 0, moved);
    setItems(newItems);
    dragItem.current = null;
  };

  return (
    <ul>
      {items.map((item, index) => (
        <li
          key={item}
          draggable
          onDragStart={() => handleDragStart(index)}
          onDragOver={handleDragOver}
          onDrop={() => handleDrop(index)}
          className="draggable-item"
        >
          {item}
        </li>
      ))}
    </ul>
  );
}
```

## Практические задания

1. **Контекстное меню**: создайте кастомное контекстное меню, которое появляется по правому клику. Должно закрываться по клику вне меню и по Escape
2. **Хоткеи**: реализуйте хоткей Ctrl+S для сохранения формы (используйте e.ctrlKey && e.key === 's')
3. **Infinite scroll**: добавьте бесконечную прокрутку списка через onScroll + debounce

## Типичные ошибки

1. ❌ **Вызов функции вместо передачи** — передавайте ссылку, не вызывайте: `onClick={handler}`, не `onClick={handler()}`
2. ❌ **Асинхронное чтение события** — сохраняйте `e.target` в переменную до асинхронной операции
3. ❌ **Забытый stopPropagation** — во вложенных обработчиках, если не хотите всплытия
4. ❌ **e.preventDefault() не вызван** — форма отправляется, ссылка переходит

## Резюме

- SyntheticEvent — кросс-браузерная обёртка React
- События пишутся в camelCase (onClick, onKeyDown)
- Передавайте функцию, не вызывайте её при рендере
- `e.preventDefault()` — отмена стандартного поведения
- `e.stopPropagation()` — остановка всплытия
- React сам использует делегирование на корневом элементе
CONTENT
        ];

        // ===================== QUIZ 3: Формы и события =====================

        $lessons[] = [
            'title' => '📝 Тест: Формы и события',
            'slug' => 'quiz-react-m3',
            'type' => 'quiz',
            'sort_order' => 10,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Формы и события в React',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Как отменить отправку формы?', 'type' => 'single', 'options' => ['e.cancel()', 'e.preventDefault()', 'return false', 'e.stopPropagation()'], 'correct_answer' => 1, 'explanation' => 'preventDefault отменяет стандартное действие браузера.', 'xp' => 10],
                    ['question' => 'В чём разница между контролируемой и неконтролируемой формой?', 'type' => 'single', 'options' => ['Нет разницы', 'Контролируемая — state + onChange, неконтролируемая — ref', 'Контролируемая быстрее', 'Неконтролируемая использует useState'], 'correct_answer' => 1, 'explanation' => 'Контролируемая управляется React state, неконтролируемая — DOM.', 'xp' => 10],
                    ['question' => 'Что такое синтетическое событие?', 'type' => 'single', 'options' => ['Нативное событие браузера', 'Кросс-браузерная обёртка React', 'Искусственное событие', 'Тип данных'], 'correct_answer' => 1, 'explanation' => 'SyntheticEvent — кросс-браузерная обёртка React над нативным событием.', 'xp' => 10],
                    ['question' => 'Почему нельзя читать событие асинхронно в старых React?', 'type' => 'single', 'options' => ['Событие удаляется', 'Событие обнуляется (pooling)', 'Событие блокируется', 'Можно читать'], 'correct_answer' => 1, 'explanation' => 'В React 16-17 SyntheticEvent использует pooling — свойства обнуляются.', 'xp' => 15],
                    ['question' => 'Какой атрибут для события нажатия клавиши?', 'type' => 'single', 'options' => ['onKeypress', 'onKeyDown', 'onPress', 'onKeyboard'], 'correct_answer' => 1, 'explanation' => 'onKeyDown — стандартное событие нажатия клавиши.', 'xp' => 5],
                    ['question' => 'Как остановить всплытие события?', 'type' => 'single', 'options' => ['e.preventDefault()', 'e.stopPropagation()', 'e.cancelBubble()', 'return false'], 'correct_answer' => 1, 'explanation' => 'stopPropagation останавливает всплытие события.', 'xp' => 10],
                    ['question' => 'Как правильно передать аргумент в обработчик?', 'type' => 'single', 'options' => ['onClick={handler(id)}', 'onClick={() => handler(id)}', 'onClick={handler.bind(id)}', 'onClick={id.handler}'], 'correct_answer' => 1, 'explanation' => 'Стрелочная функция передаёт аргумент, не вызывая handler при рендере.', 'xp' => 10],
                    ['question' => 'Как в React Hook Form зарегистрировать поле?', 'type' => 'single', 'options' => ['ref={register}', '{...register("name")}', 'useRegister("name")', 'input="name"'], 'correct_answer' => 1, 'explanation' => 'register("name") подключает поле к react-hook-form.', 'xp' => 15],
                ],
            ]),
        ];

        // ===================== MODULE 4: ГЛОБАЛЬНОЕ СОСТОЯНИЕ =====================

        $lessons[] = [
            'title' => '4.1 Context API: глобальное состояние',
            'slug' => 'react-m4-l1',
            'type' => 'text',
            'sort_order' => 11,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Context API: глобальное состояние

## Теоретическая часть

**Context API** — встроенный механизм React для передачи данных через дерево компонентов без необходимости передавать props через каждый уровень вручную (prop drilling).

### Проблема, которую решает Context

```jsx
// ❌ Prop drilling — данные проходят через все уровни
<App>
  <Header theme={theme} setTheme={setTheme} />
  <Main>
    <Sidebar theme={theme} />
    <Content>
      <Article theme={theme} setTheme={setTheme} /> {/* 4 уровня! */}
    </Content>
  </Main>
</App>

// ✅ Context — прямой доступ
<ThemeProvider value={{ theme, setTheme }}>
  <App>
    <Header />
    <Main>
      <Sidebar />
      <Content>
        <Article /> {/* useContext(ThemeContext) напрямую! */}
      </Content>
    </Main>
  </App>
</ThemeProvider>
```

### Когда использовать Context

- Тема оформления (light/dark)
- Аутентификация (текущий пользователь)
- Локализация (язык)
- Настройки приложения

**⚠️ НЕ используйте Context для:** частых обновлений (чат, котировки) — каждое изменение контекста ререндерит ВСЕ потребители.

## Примеры кода с объяснениями

### 1. Theme Context — полный пример

```jsx
// contexts/ThemeContext.jsx
import { createContext, useContext, useState, useCallback } from 'react';

const ThemeContext = createContext(null);

export function ThemeProvider({ children }) {
  const [theme, setTheme] = useState(() => {
    return localStorage.getItem('theme') || 'light';
  });

  const toggleTheme = useCallback(() => {
    setTheme(prev => {
      const next = prev === 'light' ? 'dark' : 'light';
      localStorage.setItem('theme', next);
      document.documentElement.dataset.theme = next;
      return next;
    });
  }, []);

  return (
    <ThemeContext.Provider value={{ theme, toggleTheme }}>
      {children}
    </ThemeContext.Provider>
  );
}

// Кастомный хук — удобное использование
export function useTheme() {
  const context = useContext(ThemeContext);
  if (!context) {
    throw new Error('useTheme должен использоваться внутри ThemeProvider');
  }
  return context;
}
```

```jsx
// App.jsx
import { ThemeProvider } from './contexts/ThemeContext';
import { Header } from './components/Header';
import { Main } from './components/Main';

function App() {
  return (
    <ThemeProvider>
      <div className="app">
        <Header />
        <Main />
      </div>
    </ThemeProvider>
  );
}
```

```jsx
// components/Header.jsx
import { useTheme } from '../contexts/ThemeContext';

function Header() {
  const { theme, toggleTheme } = useTheme();

  return (
    <header className={`header header-${theme}`}>
      <h1>Моё приложение</h1>
      <button onClick={toggleTheme}>
        {theme === 'light' ? '🌙 Тёмная тема' : '☀️ Светлая тема'}
      </button>
    </header>
  );
}
```

### 2. Auth Context — аутентификация

```jsx
// contexts/AuthContext.jsx
import { createContext, useContext, useState, useEffect } from 'react';

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    // Проверяем, есть ли сохранённая сессия
    const token = localStorage.getItem('token');
    if (token) {
      fetchUser(token).then(setUser).finally(() => setLoading(false));
    } else {
      setLoading(false);
    }
  }, []);

  const login = async (email, password) => {
    const res = await fetch('/api/login', {
      method: 'POST',
      body: JSON.stringify({ email, password }),
    });
    const { user, token } = await res.json();
    localStorage.setItem('token', token);
    setUser(user);
  };

  const logout = () => {
    localStorage.removeItem('token');
    setUser(null);
  };

  return (
    <AuthContext.Provider value={{ user, loading, login, logout }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  const context = useContext(AuthContext);
  if (!context) throw new Error('useAuth должен быть внутри AuthProvider');
  return context;
}
```

```jsx
// Компонент, использующий AuthContext
function ProfilePage() {
  const { user, logout } = useAuth();

  if (!user) return <Navigate to="/login" />;

  return (
    <div>
      <h2>Профиль: {user.name}</h2>
      <p>Email: {user.email}</p>
      <button onClick={logout}>Выйти</button>
    </div>
  );
}
```

### 3. Множественные контексты

```jsx
function App() {
  return (
    <ThemeProvider>
      <AuthProvider>
        <LocaleProvider>
          <Router>
            <Layout>
              <Routes>
                <Route path="/" element={<Home />} />
                <Route path="/profile" element={<Profile />} />
              </Routes>
            </Layout>
          </Router>
        </LocaleProvider>
      </AuthProvider>
    </ThemeProvider>
  );
}

// В любом компоненте:
function Dashboard() {
  const { theme } = useTheme();
  const { user } = useAuth();
  const { locale } = useLocale();

  return <div className={theme}>Привет, {user.name} (язык: {locale})</div>;
}
```

### 4. Context с useReducer для сложного состояния

```jsx
// contexts/CartContext.jsx
import { createContext, useContext, useReducer } from 'react';

const CartContext = createContext(null);

function cartReducer(state, action) {
  switch (action.type) {
    case 'ADD_ITEM':
      const existing = state.items.find(i => i.id === action.payload.id);
      if (existing) {
        return {
          ...state,
          items: state.items.map(i =>
            i.id === action.payload.id
              ? { ...i, quantity: i.quantity + 1 }
              : i
          ),
        };
      }
      return {
        ...state,
        items: [...state.items, { ...action.payload, quantity: 1 }],
      };

    case 'REMOVE_ITEM':
      return {
        ...state,
        items: state.items.filter(i => i.id !== action.payload),
      };

    case 'CLEAR_CART':
      return { ...state, items: [] };

    default:
      return state;
  }
}

export function CartProvider({ children }) {
  const [state, dispatch] = useReducer(cartReducer, { items: [] });

  const totalItems = state.items.reduce((sum, i) => sum + i.quantity, 0);
  const totalPrice = state.items.reduce((sum, i) => sum + i.price * i.quantity, 0);

  return (
    <CartContext.Provider value={{ ...state, totalItems, totalPrice, dispatch }}>
      {children}
    </CartContext.Provider>
  );
}

export function useCart() {
  return useContext(CartContext);
}
```

### 5. Оптимизация: разделение контекста

```jsx
// ❌ ПЛОХО: один контекст для всего — все ререндерятся при любом изменении
const AppContext = createContext(null);

// ✅ ХОРОШО: разделение на независимые контексты
const ThemeContext = createContext(null);
const UserContext = createContext(null);
const NotificationContext = createContext(null);
```

## Практические задания

1. **Переключатель языка**: создайте LocaleContext с поддержкой русского и английского языка. Сделайте кастомный хук useLocale()
2. **Корзина**: реализуйте CartContext с useReducer, функциями добавления/удаления/изменения количества и подсчётом итога
3. **Уведомления**: NotificationContext с функциями show/hide, авто-скрытие через 3 секунды

## Типичные ошибки

1. ❌ **Один контекст на всё приложение** — разделяйте на логические домены
2. ❌ **Provider внутри компонента, который часто ререндерится** — выносите Provider наверх
3. ❌ **Мутация значения контекста** — value должно быть новым объектом при изменении
4. ❌ **Использование useContext вне Provider** — всегда проверяйте существование контекста

## Резюме

- Context решает проблему prop drilling
- createContext → Provider → useContext
- Для частых обновлений используйте отдельные контексты или Redux/Zustand
- Всегда создавайте кастомный хук с проверкой на существование контекста
- Для сложной логики комбинируйте Context с useReducer
CONTENT
        ];

        // ===================== LESSON 4.2 =====================

        $lessons[] = [
            'title' => '4.2 Redux Toolkit: управление состоянием',
            'slug' => 'react-m4-l2',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Redux Toolkit: управление состоянием приложения

## Теоретическая часть

**Redux Toolkit (RTK)** — официальная, рекомендуемая библиотека для управления состоянием в React-приложениях. Это замена классическому Redux (который требовал много boilerplate-кода).

### Концепции Redux

```
Пользователь → Dispatch(Action) → Reducer → Store → UI (через React-Redux)
```

- **Store** — единое хранилище состояния всего приложения
- **Action** — объект с типом и данными: `{ type: 'todos/add', payload: { text: 'Learn React' } }`
- **Reducer** — чистая функция, которая принимает текущее состояние и action, возвращает новое состояние
- **Dispatch** — функция, которая отправляет action в store
- **Selector** — функция, которая извлекает данные из store

### Redux Toolkit vs Классический Redux

```javascript
// ❌ Классический Redux — много кода
const ADD_TODO = 'ADD_TODO';
const addTodo = (text) => ({ type: ADD_TODO, payload: text });
const todoReducer = (state = [], action) => {
  switch (action.type) {
    case ADD_TODO: return [...state, { text: action.payload, done: false }];
    default: return state;
  }
};

// ✅ Redux Toolkit — минимум кода
const todosSlice = createSlice({
  name: 'todos',
  initialState: [],
  reducers: {
    add: (state, action) => {
      state.push({ text: action.payload, done: false });
      // Можно "мутировать" — Immer делает иммутабельные копии!
    },
  },
});
```

## Примеры кода с объяснениями

### 1. Настройка Store и Slice

```bash
npm install @reduxjs/toolkit react-redux
```

```javascript
// store/index.js
import { configureStore } from '@reduxjs/toolkit';
import coursesReducer from './coursesSlice';
import uiReducer from './uiSlice';

export const store = configureStore({
  reducer: {
    courses: coursesReducer,
    ui: uiReducer,
  },
});
```

```javascript
// store/coursesSlice.js
import { createSlice, createAsyncThunk } from '@reduxjs/toolkit';
import axios from 'axios';

// Асинхронный thunk для загрузки данных
export const fetchCourses = createAsyncThunk(
  'courses/fetchCourses',
  async (params, { rejectWithValue }) => {
    try {
      const response = await axios.get('/api/courses', { params });
      return response.data;
    } catch (err) {
      return rejectWithValue(err.response.data);
    }
  }
);

const coursesSlice = createSlice({
  name: 'courses',
  initialState: {
    items: [],
    status: 'idle', // idle | loading | succeeded | failed
    error: null,
    filters: {
      search: '',
      category: 'all',
      level: 'all',
    },
  },
  reducers: {
    // Синхронные редьюсеры — мутируем через Immer
    setSearchQuery: (state, action) => {
      state.filters.search = action.payload;
    },
    setCategory: (state, action) => {
      state.filters.category = action.payload;
    },
    clearFilters: (state) => {
      state.filters = { search: '', category: 'all', level: 'all' };
    },
    // Добавление курса (локально)
    addCourse: (state, action) => {
      state.items.unshift(action.payload);
    },
    // Удаление
    removeCourse: (state, action) => {
      state.items = state.items.filter(c => c.id !== action.payload);
    },
  },
  extraReducers: (builder) => {
    builder
      .addCase(fetchCourses.pending, (state) => {
        state.status = 'loading';
        state.error = null;
      })
      .addCase(fetchCourses.fulfilled, (state, action) => {
        state.status = 'succeeded';
        state.items = action.payload.data;
      })
      .addCase(fetchCourses.rejected, (state, action) => {
        state.status = 'failed';
        state.error = action.payload?.message || 'Неизвестная ошибка';
      });
  },
});

export const { setSearchQuery, setCategory, clearFilters, addCourse, removeCourse } = coursesSlice.actions;

// Селекторы
export const selectAllCourses = (state) => state.courses.items;
export const selectCoursesStatus = (state) => state.courses.status;
export const selectCoursesError = (state) => state.courses.error;

// Составной селектор — фильтрация
export const selectFilteredCourses = (state) => {
  const { items, filters } = state.courses;
  return items.filter(course => {
    const matchesSearch = course.title.toLowerCase().includes(filters.search.toLowerCase());
    const matchesCategory = filters.category === 'all' || course.category_id === filters.category;
    const matchesLevel = filters.level === 'all' || course.level === filters.level;
    return matchesSearch && matchesCategory && matchesLevel;
  });
};
```

```javascript
// store/uiSlice.js
import { createSlice } from '@reduxjs/toolkit';

const uiSlice = createSlice({
  name: 'ui',
  initialState: {
    sidebarOpen: false,
    theme: 'light',
    notifications: [],
  },
  reducers: {
    toggleSidebar: (state) => {
      state.sidebarOpen = !state.sidebarOpen;
    },
    setTheme: (state, action) => {
      state.theme = action.payload;
    },
    addNotification: (state, action) => {
      state.notifications.push({
        id: Date.now(),
        ...action.payload,
      });
    },
    removeNotification: (state, action) => {
      state.notifications = state.notifications.filter(n => n.id !== action.payload);
    },
  },
});

export const { toggleSidebar, setTheme, addNotification, removeNotification } = uiSlice.actions;
export const selectSidebarOpen = (state) => state.ui.sidebarOpen;
export const selectNotifications = (state) => state.ui.notifications;
export default uiSlice.reducer;
```

### 2. Подключение к React-приложению

```jsx
// main.jsx
import { Provider } from 'react-redux';
import { store } from './store';
import App from './App';

createRoot(document.getElementById('root')).render(
  <Provider store={store}>
    <App />
  </Provider>
);
```

### 3. Использование в компонентах

```jsx
// pages/courses/Courses.jsx
import { useEffect } from 'react';
import { useSelector, useDispatch } from 'react-redux';
import {
  fetchCourses,
  setSearchQuery,
  selectFilteredCourses,
  selectCoursesStatus,
  selectCoursesError,
} from '../../store/coursesSlice';
import { addNotification } from '../../store/uiSlice';

function Courses() {
  const dispatch = useDispatch();
  const courses = useSelector(selectFilteredCourses);
  const status = useSelector(selectCoursesStatus);
  const error = useSelector(selectCoursesError);
  const searchQuery = useSelector(state => state.courses.filters.search);

  useEffect(() => {
    if (status === 'idle') {
      dispatch(fetchCourses());
    }
  }, [status, dispatch]);

  const handleEnroll = (courseId) => {
    dispatch(addCourse({ id: courseId, enrolledAt: new Date().toISOString() }));
    dispatch(addNotification({
      type: 'success',
      message: 'Вы записались на курс!',
    }));
  };

  if (status === 'loading') return <div className="spinner">Загрузка курсов...</div>;
  if (status === 'failed') return <div className="error">Ошибка: {error}</div>;

  return (
    <div className="courses-page">
      <input
        type="search"
        placeholder="Поиск курсов..."
        value={searchQuery}
        onChange={e => dispatch(setSearchQuery(e.target.value))}
      />

      <div className="courses-grid">
        {courses.map(course => (
          <CourseCard key={course.id} course={course} onEnroll={handleEnroll} />
        ))}
      </div>

      {courses.length === 0 && <p className="empty">Курсы не найдены</p>}
    </div>
  );
}
```

```jsx
// components/CourseCard.jsx
function CourseCard({ course, onEnroll }) {
  return (
    <div className="course-card">
      <img src={course.image} alt={course.title} />
      <div className="card-body">
        <h3>{course.title}</h3>
        <p className="level">{course.level}</p>
        <p className="description">{course.description}</p>
        <div className="card-footer">
          <span className="price">
            {course.price === 0 ? 'Бесплатно' : `${course.price}₽`}
          </span>
          <button onClick={() => onEnroll(course.id)}>
            Записаться
          </button>
        </div>
      </div>
    </div>
  );
}
```

### 4. createAsyncThunk с отменой запроса

```jsx
export const searchCourses = createAsyncThunk(
  'courses/search',
  async (query, { signal }) => {
    const response = await axios.get('/api/courses/search', {
      params: { q: query },
      signal, // поддержка отмены
    });
    return response.data;
  }
);

// В компоненте — отмена при размонтировании
useEffect(() => {
  const promise = dispatch(searchCourses(query));
  return () => promise.abort(); // отмена при размонтировании
}, [query, dispatch]);
```

### 5. Redux DevTools

Redux Toolkit автоматически подключает **Redux DevTools Extension**. Установите расширение в браузере для:
- Просмотра состояния store в реальном времени
- Time-travel debugging (возврат к предыдущим состояниям)
- Просмотра всех action и их влияния на state
- Мониторинга производительности

## Практические задания

1. **Счётчик**: создайте простой счётчик через Redux Toolkit (store → slice → useSelector/useDispatch)
2. **Список задач**: To-Do list с Redux — добавление, удаление, переключение статуса, фильтрация (все/активные/выполненные)
3. **Корзина**: создайте store с корзиной товаров. Добавьте асинхронный thunk для загрузки товаров из API

## Когда использовать Redux

| Размер приложения | Решение |
|-------------------|---------|
| Маленькое (1-2 страницы) | useState + props |
| Среднее (3-5 страниц) | Context API |
| Большое (10+ страниц, много состояния) | Redux Toolkit |
| Очень большое (команда разработчиков) | Redux Toolkit + RTK Query |

## Типичные ошибки

1. ❌ **Весь state в одном slice** — разделяйте на логические модули
2. ❌ **Мутация в редьюсерах без Immer** — если не используете createSlice, всегда возвращайте новый объект
3. ❌ **Тяжёлые вычисления в селекторах** — используйте createSelector из @reduxjs/toolkit для мемоизации
4. ❌ **Слишком много dispatch в одном компоненте** — группируйте, используйте createAsyncThunk

## Резюме

- Redux Toolkit — официальная библиотека для управления состоянием
- createSlice — удобный способ создания редьюсеров с Immer
- createAsyncThunk — для асинхронных операций (fetch, API)
- useSelector — чтение данных, useDispatch — отправка действий
- RTK подходит для больших приложений; для маленьких — Context API
- Redux DevTools — мощный инструмент отладки
CONTENT
        ];

        // ===================== QUIZ 4: Глобальное состояние =====================

        $lessons[] = [
            'title' => '📝 Тест: Глобальное состояние',
            'slug' => 'quiz-react-m4',
            'type' => 'quiz',
            'sort_order' => 13,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Глобальное состояние',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое Context API?', 'type' => 'single', 'options' => ['Библиотека для HTTP', 'Механизм передачи данных без props drilling', 'База данных', 'Стилизация'], 'correct_answer' => 1, 'explanation' => 'Context предоставляет данные без передачи через каждый уровень.', 'xp' => 5],
                    ['question' => 'Из чего состоит Redux?', 'type' => 'single', 'options' => ['Store, Reducer, Actions', 'State, View, Controller', 'Model, View, Controller', 'HTML, CSS, JS'], 'correct_answer' => 0, 'explanation' => 'Store — хранилище, Reducer — чистая функция, Actions — описание изменений.', 'xp' => 10],
                    ['question' => 'Что делает createSlice в RTK?', 'type' => 'single', 'options' => ['Создаёт API', 'Создаёт редьюсер и actions автоматически', 'Создаёт компонент', 'Создаёт store'], 'correct_answer' => 1, 'explanation' => 'createSlice объединяет создание редьюсера и actions в одной функции.', 'xp' => 10],
                    ['question' => 'Как прочитать данные из Redux store?', 'type' => 'single', 'options' => ['store.getState()', 'useSelector()', 'useDispatch()', 'store.read()'], 'correct_answer' => 1, 'explanation' => 'useSelector извлекает данные из Redux store.', 'xp' => 10],
                    ['question' => 'Что такое createAsyncThunk?', 'type' => 'single', 'options' => ['Синхронный action', 'Асинхронный action для API запросов', 'Хук React', 'Middleware'], 'correct_answer' => 1, 'explanation' => 'createAsyncThunk создаёт асинхронный action с состояниями pending/fulfilled/rejected.', 'xp' => 15],
                    ['question' => 'Когда НЕ стоит использовать Context?', 'type' => 'single', 'options' => ['Для темы', 'Для частых обновлений', 'Для аутентификации', 'Для языка'], 'correct_answer' => 1, 'explanation' => 'Context вызывает ререндер всех потребителей — плохо для частых обновлений.', 'xp' => 15],
                    ['question' => 'Что такое selector в Redux?', 'type' => 'single', 'options' => ['CSS-селектор', 'Функция извлечения данных из store', 'Компонент', 'Редьюсер'], 'correct_answer' => 1, 'explanation' => 'Selector — функция, которая достаёт данные из store.', 'xp' => 10],
                    ['question' => 'Какое расширение для отладки Redux?', 'type' => 'single', 'options' => ['React Developer Tools', 'Redux DevTools', 'Chrome DevTools', 'Firebug'], 'correct_answer' => 1, 'explanation' => 'Redux DevTools — расширение для отладки Redux store.', 'xp' => 10],
                    ['question' => 'Что такое prop drilling?', 'type' => 'single', 'options' => ['Сверление отверстий', 'Передача props через много уровней', 'Создание компонентов', 'Удаление props'], 'correct_answer' => 1, 'explanation' => 'Prop drilling — когда данные передаются через много вложенных компонентов.', 'xp' => 10],
                    ['question' => 'Можно ли "мутировать" state в createSlice?', 'type' => 'single', 'options' => ['Нет, никогда', 'Да, Immer создаёт иммутабельные копии', 'Только для массивов', 'Только для объектов'], 'correct_answer' => 1, 'explanation' => 'createSlice использует Immer, который позволяет писать мутабельный код безопасно.', 'xp' => 15],
                ],
            ]),
        ];

        // ===================== MODULE 5: РОУТИНГ =====================

        $lessons[] = [
            'title' => '5.1 React Router: маршрутизация',
            'slug' => 'react-m5-l1',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
            'content' => <<<'CONTENT'
# React Router: маршрутизация в SPA

## Теоретическая часть

**React Router** — стандартная библиотека для маршрутизации в React-приложениях. В SPA (Single Page Application) нет перезагрузки страниц — маршрутизация происходит на клиенте, что делает навигацию мгновенной.

### Установка

```bash
npm install react-router-dom
```

### Основные компоненты React Router v7

| Компонент | Назначение |
|-----------|------------|
| `BrowserRouter` | Оборачивает приложение для работы с HTML5 history API |
| `Routes` | Контейнер для Route |
| `Route` | Определяет путь и компонент для отображения |
| `Link` | Навигация (без перезагрузки) |
| `NavLink` | Link с возможностью стилизации активной ссылки |
| `Outlet` | Рендерит дочерние маршруты (Layout) |
| `Navigate` | Перенаправление |
| `useParams` | Параметры URL (/users/:id) |
| `useNavigate` | Программная навигация |
| `useLocation` | Текущий URL |
| `useSearchParams` | Параметры строки запроса (?q=react) |

## Примеры кода с объяснениями

### 1. Базовая настройка маршрутизации

```jsx
// App.jsx
import { BrowserRouter, Routes, Route } from 'react-router-dom';
import { Layout } from './components/Layout';
import { Home } from './pages/Home';
import { Courses } from './pages/courses/Courses';
import { CourseDetail } from './pages/courses/CourseDetail';
import { Blog } from './pages/blog/Blog';
import { BlogPost } from './pages/blog/BlogPost';
import { Login } from './pages/auth/Login';
import { Profile } from './pages/profile/Profile';
import { NotFound } from './pages/NotFound';

function App() {
  return (
    <BrowserRouter>
      <Routes>
        {/* Layout — общий для всех маршрутов */}
        <Route path="/" element={<Layout />}>
          {/* index — маршрут по умолчанию */}
          <Route index element={<Home />} />

          <Route path="courses" element={<Courses />} />
          <Route path="courses/:slug" element={<CourseDetail />} />

          <Route path="blog" element={<Blog />} />
          <Route path="blog/:slug" element={<BlogPost />} />

          <Route path="login" element={<Login />} />
          <Route path="profile" element={<Profile />} />

          {/* 404 — маршрут для всех несуществующих путей */}
          <Route path="*" element={<NotFound />} />
        </Route>
      </Routes>
    </BrowserRouter>
  );
}
```

### 2. Layout — общая структура

```jsx
// components/Layout.jsx
import { Outlet, NavLink } from 'react-router-dom';

function Layout() {
  return (
    <div className="layout">
      <header className="header">
        <nav className="nav">
          <NavLink to="/" className="logo">
            DevAcademy
          </NavLink>

          <div className="nav-links">
            <NavLink
              to="/courses"
              className={({ isActive }) => isActive ? 'nav-link active' : 'nav-link'}
            >
              Курсы
            </NavLink>
            <NavLink
              to="/blog"
              className={({ isActive }) => isActive ? 'nav-link active' : 'nav-link'}
            >
              Блог
            </NavLink>
            <NavLink
              to="/profile"
              className={({ isActive }) => isActive ? 'nav-link active' : 'nav-link'}
            >
              Профиль
            </NavLink>
          </div>
        </nav>
      </header>

      <main className="main">
        {/* Outlet — сюда рендерятся дочерние маршруты */}
        <Outlet />
      </main>

      <footer className="footer">
        <p>&copy; 2024 DevAcademy. Все права защищены.</p>
      </footer>
    </div>
  );
}
```

### 3. useParams — динамические маршруты

```jsx
// pages/courses/CourseDetail.jsx
import { useParams, useNavigate, Link } from 'react-router-dom';
import { useEffect, useState } from 'react';

function CourseDetail() {
  const { slug } = useParams(); // получаем :slug из URL
  const navigate = useNavigate();
  const [course, setCourse] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchCourse = async () => {
      try {
        const res = await fetch(`/api/courses/${slug}`);
        if (!res.ok) throw new Error('Курс не найден');
        const data = await res.json();
        setCourse(data);
      } catch (err) {
        navigate('/not-found', { replace: true });
      } finally {
        setLoading(false);
      }
    };
    fetchCourse();
  }, [slug, navigate]);

  if (loading) return <div className="spinner">Загрузка...</div>;
  if (!course) return null;

  return (
    <article className="course-detail">
      <Link to="/courses" className="back-link">← К списку курсов</Link>

      <h1>{course.title}</h1>
      <div className="course-meta">
        <span className="badge">{course.level}</span>
        <span className="badge">{course.language}</span>
        <span>{course.duration} минут</span>
      </div>

      <p className="description">{course.full_description}</p>

      <h2>Чему вы научитесь</h2>
      <ul className="learn-list">
        {course.what_you_will_learn.map((item, i) => (
          <li key={i}>{item}</li>
        ))}
      </ul>

      <h2>Программа курса</h2>
      <div className="lessons-list">
        {course.lessons.map((lesson, i) => (
          <div key={lesson.id} className="lesson-item">
            <span className="lesson-number">{i + 1}</span>
            <div className="lesson-info">
              <h3>{lesson.title}</h3>
              <span className="lesson-type">{lesson.type}</span>
            </div>
            {lesson.is_free && <span className="free-badge">Бесплатно</span>}
          </div>
        ))}
      </div>
    </article>
  );
}
```

### 4. useSearchParams — query параметры

```jsx
// pages/courses/Courses.jsx
import { useSearchParams } from 'react-router-dom';

function Courses() {
  const [searchParams, setSearchParams] = useSearchParams();

  // Чтение параметров: ?search=react&level=beginner&page=1
  const search = searchParams.get('search') || '';
  const level = searchParams.get('level') || 'all';
  const page = parseInt(searchParams.get('page') || '1');

  // Обновление параметров
  const setSearch = (value) => {
    const params = new URLSearchParams(searchParams);
    if (value) {
      params.set('search', value);
    } else {
      params.delete('search');
    }
    params.set('page', '1'); // сброс страницы при поиске
    setSearchParams(params);
  };

  const setLevel = (newLevel) => {
    const params = new URLSearchParams(searchParams);
    params.set('level', newLevel);
    params.set('page', '1');
    setSearchParams(params);
  };

  const nextPage = () => {
    setSearchParams(prev => {
      prev.set('page', String(page + 1));
      return prev;
    });
  };

  return (
    <div className="courses-page">
      <input
        type="search"
        value={search}
        onChange={e => setSearch(e.target.value)}
        placeholder="Поиск..."
      />

      <div className="filters">
        {['all', 'beginner', 'intermediate', 'advanced'].map(l => (
          <button
            key={l}
            className={level === l ? 'active' : ''}
            onClick={() => setLevel(l)}
          >
            {l === 'all' ? 'Все' : l}
          </button>
        ))}
      </div>

      {/* Список курсов... */}

      <button onClick={nextPage} disabled={!hasMore}>
        Загрузить ещё
      </button>
    </div>
  );
}
```

### 5. useNavigate — программная навигация

```jsx
import { useNavigate } from 'react-router-dom';

function LoginPage() {
  const navigate = useNavigate();

  const handleLogin = async (formData) => {
    try {
      await login(formData);
      // Перенаправление после успешного входа
      navigate('/dashboard', { replace: true }); // replace — не сохраняет в истории
    } catch (err) {
      navigate('/login?error=invalid_credentials');
    }
  };

  const goBack = () => {
    navigate(-1); // назад в истории
  };

  const goToRegister = () => {
    navigate('/register', { state: { from: 'login' } }); // state — данные для целевой страницы
  };

  return (
    <div>
      <form onSubmit={...}>...</form>
      <button onClick={goBack}>Назад</button>
      <button onClick={goToRegister}>Регистрация</button>
    </div>
  );
}
```

### 6. useLocation и state

```jsx
import { useLocation } from 'react-router-dom';

function Profile() {
  const location = useLocation();
  const from = location.state?.from; // откуда пришли

  useEffect(() => {
    // Аналитика
    console.log('Страница:', location.pathname);
    console.log('Параметры:', location.search);
    console.log('Hash:', location.hash);
  }, [location]);

  return (
    <div>
      {from && <p>Вы перешли со страницы: {from}</p>}
      <h1>Профиль</h1>
    </div>
  );
}
```

### 7. Вложенные маршруты и Outlet

```jsx
// app.jsx
<Routes>
  <Route path="dashboard" element={<DashboardLayout />}>
    <Route index element={<DashboardHome />} />
    <Route path="analytics" element={<Analytics />} />
    <Route path="users" element={<Users />} />
    <Route path="settings" element={<Settings />} />
  </Route>
</Routes>

// components/DashboardLayout.jsx
function DashboardLayout() {
  return (
    <div className="dashboard">
      <aside className="sidebar">
        <NavLink to="/dashboard">Главная</NavLink>
        <NavLink to="/dashboard/analytics">Аналитика</NavLink>
        <NavLink to="/dashboard/users">Пользователи</NavLink>
      </aside>
      <div className="content">
        <Outlet /> {/* дочерние маршруты */}
      </div>
    </div>
  );
}
```

## Практические задания

1. **Навигация**: создайте 4 страницы (Главная, О нас, Контакты, Блог) с Layout и NavLink
2. **Детальная страница**: создайте маршрут `/products/:id` с useParams для загрузки данных
3. **Пагинация**: реализуйте пагинацию через useSearchParams (?page=1)
4. **Хлебные крошки**: создайте компонент Breadcrumbs на основе useLocation()

## Типичные ошибки

1. ❌ **Ссылки через <a>** — перезагружают страницу. Используйте `<Link>` или `<NavLink>`
2. ❌ **Отсутствие path="*"** — без маршрута 404 несуществующие URL вызовут ошибку
3. ❌ **Забытый BrowserRouter** — Link/Routes не работают вне BrowserRouter
4. ❌ **Мутация searchParams** — используйте URLSearchParams, не мутируйте напрямую

## Резюме

- React Router — клиентская маршрутизация без перезагрузки страницы
- `Link` и `NavLink` — навигация, `Outlet` — вложенные маршруты
- `useParams` — параметры URL, `useSearchParams` — query-параметры
- `useNavigate` — программная навигация
- `useLocation` — текущий URL и state
- Всегда добавляйте Route path="*" для 404
CONTENT
        ];

        // ===================== LESSON 5.2 =====================

        $lessons[] = [
            'title' => '5.2 Защищённые маршруты и навигация',
            'slug' => 'react-m5-l2',
            'type' => 'text',
            'sort_order' => 15,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Защищённые маршруты и продвинутая навигация

## Теоретическая часть

**Защищённые маршруты (Protected Routes)** — маршруты, доступные только авторизованным пользователям (или пользователям с определённой ролью). Если пользователь не авторизован, он перенаправляется на страницу входа.

## Примеры кода с объяснениями

### 1. ProtectedRoute — базовый компонент защиты

```jsx
// components/ProtectedRoute.jsx
import { Navigate, useLocation, Outlet } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';

function ProtectedRoute({ roles = [] }) {
  const { user, loading } = useAuth();
  const location = useLocation();

  // Пока проверяем аутентификацию — показываем загрузку
  if (loading) {
    return <div className="fullscreen-loader">Проверка авторизации...</div>;
  }

  // Не авторизован — редирект на login с сохранением целевой страницы
  if (!user) {
    return <Navigate to="/login" state={{ from: location.pathname }} replace />;
  }

  // Проверка роли (если указаны)
  if (roles.length > 0 && !roles.includes(user.role)) {
    return <Navigate to="/" replace />;
  }

  // Всё в порядке — рендерим дочерние маршруты
  return <Outlet />;
}

// Использование в App.jsx:
<Routes>
  {/* Публичные маршруты — доступны всем */}
  <Route path="/" element={<Home />} />
  <Route path="/courses" element={<Courses />} />
  <Route path="/login" element={<Login />} />

  {/* Защищённые маршруты — только для авторизованных */}
  <Route element={<ProtectedRoute />}>
    <Route path="/profile" element={<Profile />} />
    <Route path="/dashboard" element={<Dashboard />} />
    <Route path="/settings" element={<Settings />} />
  </Route>

  {/* Админские маршруты — только admin */}
  <Route element={<ProtectedRoute roles={['admin']} />}>
    <Route path="/admin" element={<AdminDashboard />} />
    <Route path="/admin/users" element={<AdminUsers />} />
    <Route path="/admin/courses" element={<AdminCourses />} />
  </Route>
</Routes>
```

### 2. AdminRoute — проверка роли

```jsx
// components/AdminRoute.jsx
import { Navigate, Outlet } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';

function AdminRoute() {
  const { user, loading } = useAuth();

  if (loading) return <div className="loader">Загрузка...</div>;
  if (!user || user.role !== 'admin') {
    return <Navigate to="/" replace />;
  }
  return <Outlet />;
}

// Использование:
<Route element={<AdminRoute />}>
  <Route path="/admin" element={<AdminLayout />}>
    <Route index element={<AdminDashboard />} />
    <Route path="users" element={<AdminUsers />} />
    <Route path="courses" element={<AdminCourses />} />
    <Route path="settings" element={<AdminSettings />} />
  </Route>
</Route>
```

### 3. Redirect после логина

```jsx
// pages/auth/Login.jsx
import { useNavigate, useLocation } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext';

function Login() {
  const navigate = useNavigate();
  const location = useLocation();
  const { login } = useAuth();

  // Куда перенаправить после входа
  const from = location.state?.from || '/dashboard';

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      await login(email, password);
      // Перенаправление на исходную страницу
      navigate(from, { replace: true });
    } catch (err) {
      // Ошибка
    }
  };

  return (
    <form onSubmit={handleSubmit}>
      <h1>Вход в систему</h1>
      <p className="redirect-info">
        После входа вы будете перенаправлены на страницу: <strong>{from}</strong>
      </p>
      {/* Поля формы... */}
    </form>
  );
}
```

### 4. Lazy loading — ленивая загрузка компонентов

```jsx
import { lazy, Suspense } from 'react';
import { BrowserRouter, Routes, Route } from 'react-router-dom';

// Ленивая загрузка — компоненты загружаются ТОЛЬКО когда нужны
const Home = lazy(() => import('./pages/Home'));
const Courses = lazy(() => import('./pages/courses/Courses'));
const CourseDetail = lazy(() => import('./pages/courses/CourseDetail'));
const Blog = lazy(() => import('./pages/blog/Blog'));
const BlogPost = lazy(() => import('./pages/blog/BlogPost'));
const Profile = lazy(() => import('./pages/profile/Profile'));
const AdminDashboard = lazy(() => import('./pages/admin/Dashboard'));
const AdminCourses = lazy(() => import('./pages/admin/Courses'));
const NotFound = lazy(() => import('./pages/NotFound'));

function App() {
  return (
    <BrowserRouter>
      {/* Suspense — fallback пока загружается компонент */}
      <Suspense fallback={<div className="page-loader">Загрузка страницы...</div>}>
        <Routes>
          <Route path="/" element={<Layout />}>
            <Route index element={<Home />} />
            <Route path="courses" element={<Courses />} />
            <Route path="courses/:slug" element={<CourseDetail />} />
            <Route path="blog" element={<Blog />} />
            <Route path="blog/:slug" element={<BlogPost />} />

            <Route element={<ProtectedRoute />}>
              <Route path="profile" element={<Profile />} />
            </Route>

            <Route element={<AdminRoute />}>
              <Route path="admin" element={<AdminLayout />}>
                <Route index element={<AdminDashboard />} />
                <Route path="courses" element={<AdminCourses />} />
              </Route>
            </Route>

            <Route path="*" element={<NotFound />} />
          </Route>
        </Routes>
      </Suspense>
    </BrowserRouter>
  );
}
```

### 5. ScrollToTop — возврат к началу страницы при переходе

```jsx
// components/ScrollToTop.jsx
import { useEffect } from 'react';
import { useLocation } from 'react-router-dom';

function ScrollToTop() {
  const { pathname } = useLocation();

  useEffect(() => {
    window.scrollTo(0, 0);
  }, [pathname]);

  return null; // ничего не рендерит
}

// В App.jsx:
<BrowserRouter>
  <ScrollToTop />
  <Routes>...</Routes>
</BrowserRouter>
```

### 6. Кастомный хук useQuery — работа с query-параметрами

```jsx
// hooks/useQuery.js
import { useSearchParams } from 'react-router-dom';
import { useCallback } from 'react';

export function useQuery() {
  const [searchParams, setSearchParams] = useSearchParams();

  const getParam = useCallback((key, defaultValue = null) => {
    return searchParams.get(key) || defaultValue;
  }, [searchParams]);

  const setParam = useCallback((key, value) => {
    setSearchParams(prev => {
      if (value === null || value === '') {
        prev.delete(key);
      } else {
        prev.set(key, value);
      }
      return prev;
    });
  }, [setSearchParams]);

  const setParams = useCallback((params) => {
    setSearchParams(prev => {
      Object.entries(params).forEach(([key, value]) => {
        if (value === null || value === '') {
          prev.delete(key);
        } else {
          prev.set(key, value);
        }
      });
      return prev;
    });
  }, [setSearchParams]);

  const deleteParam = useCallback((key) => {
    setSearchParams(prev => {
      prev.delete(key);
      return prev;
    });
  }, [setSearchParams]);

  const clearParams = useCallback(() => {
    setSearchParams({});
  }, [setSearchParams]);

  return { getParam, setParam, setParams, deleteParam, clearParams, searchParams };
}

// Использование:
function FilterableList() {
  const { getParam, setParam, clearParams } = useQuery();

  const search = getParam('q', '');
  const page = parseInt(getParam('page', '1'));
  const category = getParam('category', 'all');

  return (
    <div>
      <input value={search} onChange={e => setParam('q', e.target.value)} />
      <select value={category} onChange={e => setParam('category', e.target.value)}>
        <option value="all">Все</option>
        <option value="tech">Технологии</option>
      </select>
      <button onClick={clearParams}>Сбросить фильтры</button>
    </div>
  );
}
```

### 7. Функция авторизации с redirect после логина

```jsx
// utils/requireAuth.js
export async function requireAuth(request) {
  const isLoggedIn = await checkAuth();

  if (!isLoggedIn) {
    // В React Router v7 с data-api
    throw redirect(`/login?redirectTo=${encodeURIComponent(request.url)}`);
  }

  return null;
}

// В компоненте:
async function loader({ request }) {
  await requireAuth(request);
  const courses = await fetchCourses();
  return { courses };
}
```

## Практические задания

1. **Защищённый маршрут**: создайте ProtectedRoute, который проверяет user в AuthContext. Если user === null — редирект на /login
2. **Проверка роли**: расширьте ProtectedRoute для поддержки prop "roles". Если роль не совпадает — покажите 403
3. **Страница логина с redirect**: при переходе на /profile без авторизации, пользователь попадает на /login, а после входа — обратно на /profile
4. **Lazy loading**: заверните все страницы в lazy() и Suspense, проверьте в DevTools Network, что страницы грузятся по запросу

## Типичные ошибки

1. ❌ **Отсутствие replace: true в Navigate** — редирект создаёт лишнюю запись в истории браузера
2. ❌ **Не сохранён from в location.state** — пользователь после логина попадает на главную, а не туда, куда хотел
3. ❌ **Suspense без fallback** — React выдаст ошибку, если нет fallback
4. ❌ **Загрузка ВСЕГО приложения через lazy** — лениво загружайте только страницы, не общие компоненты

## Резюме

- ProtectedRoute — паттерн для защиты маршрутов (Outlet + Navigate)
- Передавайте `location.state.from` для редиректа после логина
- `React.lazy` + `Suspense` — ленивая загрузка страниц
- Разделяйте маршруты по ролям: user, admin, guest
- Всегда добавляйте fallback для Suspense
CONTENT
        ];

        // ===================== FINAL QUIZ =====================

        $lessons[] = [
            'title' => '📝 Финальный тест: React',
            'slug' => 'quiz-react-final',
            'type' => 'quiz',
            'sort_order' => 16,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Финальный тест: React от основ до продвинутых тем',
                'passing_score' => 80,
                'questions' => [
                    ['question' => 'Что такое Virtual DOM?', 'type' => 'single', 'options' => ['Реальный DOM браузера', 'Легковесное представление DOM в памяти', 'Виртуальная машина', 'Тип данных'], 'correct_answer' => 1, 'explanation' => 'Virtual DOM — копия реального DOM, с которой React сравнивает изменения.', 'xp' => 5],
                    ['question' => 'В чём разница между контролируемыми и неконтролируемыми компонентами форм?', 'type' => 'single', 'options' => ['Нет разницы', 'Контролируемые — state+onChange, неконтролируемые — ref', 'Контролируемые быстрее', 'Неконтролируемые используют useState'], 'correct_answer' => 1, 'explanation' => 'Контролируемые: данные в state. Неконтролируемые: данные в DOM через ref.', 'xp' => 10],
                    ['question' => 'Как React оптимизирует рендеринг списков?', 'type' => 'single', 'options' => ['Через key', 'Через id', 'Через index', 'Не оптимизирует'], 'correct_answer' => 0, 'explanation' => 'key помогает React идентифицировать изменения в списке.', 'xp' => 10],
                    ['question' => 'Что такое Context API?', 'type' => 'single', 'options' => ['HTTP-библиотека', 'Механизм передачи данных без props drilling', 'База данных', 'Стилизация'], 'correct_answer' => 1, 'explanation' => 'Context предоставляет глобальные данные без передачи через каждый уровень.', 'xp' => 10],
                    ['question' => 'Как работает Redux Toolkit?', 'type' => 'single', 'options' => ['Мутирует state напрямую', 'Использует Immer для иммутабельных обновлений', 'Работает без store', 'Только синхронно'], 'correct_answer' => 1, 'explanation' => 'createSlice использует Immer, который создаёт иммутабельные копии.', 'xp' => 10],
                    ['question' => 'Что делает useCallback?', 'type' => 'single', 'options' => ['Мемоизирует значение', 'Мемоизирует функцию', 'Мемоизирует компонент', 'Мемоизирует props'], 'correct_answer' => 1, 'explanation' => 'useCallback возвращает мемоизированную версию функции.', 'xp' => 15],
                    ['question' => 'Как защитить маршрут от неавторизованных пользователей?', 'type' => 'single', 'options' => ['Middleware', 'ProtectedRoute с проверкой user', 'Guard', 'HOC'], 'correct_answer' => 1, 'explanation' => 'ProtectedRoute проверяет user и перенаправляет на login.', 'xp' => 10],
                    ['question' => 'Для чего нужна функция очистки в useEffect?', 'type' => 'single', 'options' => ['Ускорить код', 'Предотвратить утечки памяти', 'Улучшить читаемость', 'Оптимизировать рендер'], 'correct_answer' => 1, 'explanation' => 'Cleanup отменяет таймеры, подписки, запросы при размонтировании.', 'xp' => 10],
                    ['question' => 'Что делает createAsyncThunk?', 'type' => 'single', 'options' => ['Создаёт синхронный action', 'Создаёт асинхронный thunk с состояниями', 'Создаёт reducer', 'Создаёт store'], 'correct_answer' => 1, 'explanation' => 'createAsyncThunk генерирует pending/fulfilled/rejected actions.', 'xp' => 15],
                    ['question' => 'Как получить параметры маршрута /users/42?', 'type' => 'single', 'options' => ['useParams().id', 'props.params.id', 'useRoute().id', 'useLocation().id'], 'correct_answer' => 0, 'explanation' => 'useParams возвращает объект с параметрами маршрута.', 'xp' => 10],
                    ['question' => 'Что такое React.lazy?', 'type' => 'single', 'options' => ['Уменьшает размер бандла', 'Лениво загружает компонент', 'Оптимизирует рендер', 'Кэширует данные'], 'correct_answer' => 1, 'explanation' => 'React.lazy позволяет загружать компонент только когда он нужен.', 'xp' => 15],
                    ['question' => 'Почему нельзя вызывать хуки в условиях?', 'type' => 'single', 'options' => ['Ошибка синтаксиса', 'Нарушает порядок хуков между рендерами', 'Медленно работает', 'Не поддерживается'], 'correct_answer' => 1, 'explanation' => 'Порядок вызова хуков должен быть одинаковым при каждом рендере.', 'xp' => 15],
                    ['question' => 'Что делает React.memo?', 'type' => 'single', 'options' => ['Мемоизирует функцию', 'Предотвращает ререндер при тех же props', 'Кэширует fetch', 'Оптимизирует стили'], 'correct_answer' => 1, 'explanation' => 'React.memo — HOC для мемоизации компонента.', 'xp' => 15],
                    ['question' => 'Как передать данные из дочернего компонента в родительский?', 'type' => 'single', 'options' => ['Через props', 'Через callback, переданный в props', 'Через Context', 'Через ref'], 'correct_answer' => 1, 'explanation' => 'Родитель передаёт функцию в props, дочерний вызывает её с данными.', 'xp' => 10],
                    ['question' => 'Что такое JSX?', 'type' => 'single', 'options' => ['Шаблонизатор', 'Синтаксический сахар для React.createElement', 'CSS-фреймворк', 'Язык запросов'], 'correct_answer' => 1, 'explanation' => 'JSX — синтаксическое расширение JavaScript для описания UI.', 'xp' => 5],
                ],
            ]),
        ];

        // ===================== СОХРАНЕНИЕ В БД =====================

        foreach ($lessons as $data) {
            $c = $data['content'] ?? null;
            unset($data['content']);
            $data['course_id'] = $course->id;

            if ($data['type'] === 'quiz') {
                $quizData = json_decode($c, true);
                $data['content'] = $quizData['quiz_title'] ?? '';
                $data['description'] = $quizData['quiz_title'] ?? '';

                $lesson = Lesson::create($data);

                $quizId = DB::table('quizzes')->insertGetId([
                    'lesson_id' => $lesson->id,
                    'title' => $quizData['quiz_title'],
                    'passing_score' => $quizData['passing_score'] ?? 70,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($quizData['questions'] as $index => $question) {
                    DB::table('quiz_questions')->insert([
                        'quiz_id' => $quizId,
                        'question' => $question['question'],
                        'type' => $question['type'] ?? 'single',
                        'options' => json_encode($question['options']),
                        'correct_answer' => json_encode($question['correct_answer']),
                        'explanation' => $question['explanation'] ?? '',
                        'score' => $question['xp'] ?? 5,
                        'sort_order' => $index,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            } else {
                $data['content'] = $c;
                Lesson::create($data);
            }
        }
    }
}
