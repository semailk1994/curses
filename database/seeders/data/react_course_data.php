<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 4,
        'title' => 'React: Современный фронтенд-разработчик',
        'slug' => 'react-ile-muasir-frontend',
        'description' => 'Изучение React 19: компоненты, хуки, состояние, роутинг, производительность и создание полноценного SPA. 12 модулей, 16 уроков с практикой.',
        'full_description' => <<<'COURSE_DATA'
## О курсе

React — самая популярная библиотека для создания пользовательских интерфейсов. На ней работают Facebook, Instagram, Netflix, Airbnb и тысячи других проектов. Этот курс научит вас создавать современные веб-приложения с нуля.

## Программа курса

### Модуль 1: Введение в React
- Философия React, Virtual DOM
- JSX: синтаксис и возможности
- Компоненты и props

### Модуль 2: Хуки
- useState: управление состоянием
- useEffect: сайд-эффекты
- useRef, useMemo, useCallback

### Модуль 3: Формы и события
- Контролируемые и неконтролируемые компоненты
- React Hook Form
- Синтетические события

### Модуль 4: Глобальное состояние
- Context API
- Redux Toolkit
- Композиция state-менеджеров

### Модуль 5: Роутинг
- React Router v7
- Защищённые маршруты
- Lazy loading

## Чему вы научитесь
- Создавать SPA на React с нуля
- Использовать все основные хуки
- Управлять глобальным состоянием (Context/Redux)
- Настраивать маршрутизацию
- Оптимизировать производительность
- Работать с формами и API
COURSE_DATA,
        'level' => 'intermediate',
        'language' => 'ru',
        'price' => 0,
        'subscription_required' => true,
        'duration' => 12000,
        'lessons_count' => 16,
        'featured' => true,
        'featured_image' => '/curses/react.png',
        'status' => 'published',
        'published_at' => 'now',
        'requirements' => json_encode([
            'JavaScript ES6+',
            'HTML+CSS',
            'Node.js 18+',
        ], JSON_UNESCAPED_UNICODE),
        'what_you_will_learn' => json_encode([
            'JSX и компонентный подход',
            'Хуки: useState, useEffect, useRef, useMemo, useCallback',
            'Управление формами и событиями',
            'Context API и Redux Toolkit',
            'Маршрутизация с React Router v7',
            'Оптимизация производительности',
        ], JSON_UNESCAPED_UNICODE),
        'target_audience' => json_encode([
            'JS-разработчики',
            'Frontend-разработчики',
            'Fullstack-новички',
        ], JSON_UNESCAPED_UNICODE),
        'technologies' => ['javascript', 'react'],
    ],

    'lessons' => [
        // ===================== MODULE 1: ВВЕДЕНИЕ В REACT =====================
        [
            'title' => '1.1 Что такое React: философия и настройка',
            'slug' => 'react-m1-l1',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'LESSON_DATA'
# Введение в React: философия и настройка проекта

## Теоретическая часть

**React** — JavaScript-библиотека для создания пользовательских интерфейсов, разработанная Meta (Facebook) в 2013 году. В отличие от Angular или Vue, React — библиотека, а не фреймворк.

### Ключевые концепции

**1. Компонентный подход** — всё в React это компоненты. Компонент — изолированная часть интерфейса со своей логикой и состоянием.

**2. Virtual DOM** — React хранит лёгкую копию DOM в памяти. При изменении состояния React вычисляет минимальные изменения и применяет их к реальному DOM.

**3. Односторонний поток данных** — данные передаются от родителя к ребёнку через props. Предсказуемо и легко отлаживается.

### Настройка проекта (Vite)
```bash
npm create vite@latest my-app -- --template react
cd my-app
npm install
npm run dev
```

**Структура проекта:**
```
src/
├── App.jsx        # Корневой компонент
├── main.jsx       # Точка входа
└── index.css      # Глобальные стили
```

### Первый компонент
```jsx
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
import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import App from './App.jsx';

createRoot(document.getElementById('root')).render(
  <StrictMode>
    <App />
  </StrictMode>
);
```

## Практические задания
1. Создайте проект через Vite: `npm create vite@latest my-app -- --template react`
2. Создайте компонент Greeting с пропом name
3. Добавьте компонент CurrentTime с текущим временем

## Типичные ошибки
- ❌ Прямое изменение DOM (document.getElementById)
- ❌ Мутация props (они только для чтения!)
- ❌ Незакрытые теги в JSX

## Резюме
React — библиотека для UI. Virtual DOM — преимущество производительности. Vite — инструмент для создания проектов. Компоненты — основа React.
LESSON_DATA,
        ],
        [
            'title' => '1.2 JSX: синтаксис и возможности',
            'slug' => 'react-m1-l2',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'LESSON_DATA'
# JSX: синтаксис и возможности

## Теоретическая часть

**JSX (JavaScript XML)** — синтаксическое расширение JavaScript, транспилируемое Babel в React.createElement().

```jsx
// JSX → React.createElement → Virtual DOM
const element = <h1 className="title">Hello!</h1>;
```

### Правила JSX

**1. Один корневой элемент:**
```jsx
return (
  <>
    <h1>Заголовок</h1>
    <p>Текст</p>
  </>
);
```

**2. Все теги закрыты:**
```jsx
<input type="text" />
<br />
<img src="url" alt="" />
```

**3. JavaScript-выражения в {}:**
```jsx
<h1>Привет, {name}!</h1>
<p>{isAdmin ? 'Админ' : 'Пользователь'}</p>
{/* {if (true) 'да'} — инструкции не работают! */}
```

**4. Атрибуты camelCase:**
```jsx
className, htmlFor, tabIndex, onClick
```

**5. Стили — объект:**
```jsx
<div style={{ color: 'red', fontSize: '16px' }}>Текст</div>
```

**Условный рендеринг:**
```jsx
// Тернарник
<h1>{user ? `Привет, ${user.name}` : 'Привет, Гость!'}</h1>

// && — показать/скрыть
{user?.isAdmin && <span>Админ</span>}

// || — значение по умолчанию
<p>Роль: {user?.role || 'Пользователь'}</p>
```

**Рендеринг списков:**
```jsx
{tasks.map(task => (
  <li key={task.id}>{task.text}</li>  // key ОБЯЗАТЕЛЕН!
))}
```

## Практические задания
1. Создайте ProfileCard с пропсами: name, age, avatar, role
2. Используйте условный рендеринг: покажите 👑 если роль admin
3. Отобразите список навыков через map

## Резюме
JSX — синтаксический сахар для React.createElement. className, htmlFor, camelCase. {} для выражений. key обязателен для списков. <>...</> для фрагментов.
LESSON_DATA,
        ],
        [
            'title' => '1.3 Компоненты: функциональные и props',
            'slug' => 'react-m1-l3',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'LESSON_DATA'
# Компоненты: функциональные и props

## Теоретическая часть

**Компонент** — функция, принимающая props и возвращающая JSX.

```jsx
function Button({ label, onClick, variant = 'primary' }) {
  return (
    <button className={`btn btn-${variant}`} onClick={onClick}>
      {label}
    </button>
  );
}
```

**Props — только для чтения!**
```jsx
function UserCard({ name, age, isActive, skills }) {
  return (
    <div className={`card ${isActive ? 'active' : ''}`}>
      <h2>{name}</h2>
      <p>Возраст: {age}</p>
      <p>Навыки: {skills.join(', ')}</p>
    </div>
  );
}
```

**Children:**
```jsx
function Card({ title, children }) {
  return (
    <div className="card">
      {title && <div className="card-header">{title}</div>}
      <div className="card-body">{children}</div>
    </div>
  );
}

<Card title="Профиль">
  <p>Имя: Иван</p>
  <button>Редактировать</button>
</Card>
```

**Композиция:**
```jsx
function Layout({ children }) {
  return (
    <div className="layout">
      <Header />
      <main className="content">{children}</main>
    </div>
  );
}
```

## Практические задания
1. Создайте Avatar: src, size (по умолч. 50), alt
2. Создайте UserCard, использующий Avatar внутри
3. Сделайте List с items и renderItem

## Резюме
Функциональные компоненты — стандарт. Props — только для чтения, сверху вниз. Children для вложенного контента. Композиция > наследование.
LESSON_DATA,
        ],

        // QUIZ 1
        [
            'title' => '📝 Тест: Основы React',
            'slug' => 'quiz-react-m1',
            'type' => 'quiz',
            'sort_order' => 3,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест: Основы React',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое React?', 'type' => 'single', 'options' => ['Фреймворк', 'Библиотека для UI', 'Язык программирования'], 'correct_answer' => 1, 'explanation' => 'React — библиотека для UI.', 'xp' => 5],
                    ['question' => 'Что такое Virtual DOM?', 'type' => 'single', 'options' => ['Настоящий DOM', 'Копия DOM в памяти', 'Виртуальная машина'], 'correct_answer' => 1, 'explanation' => 'Virtual DOM — лёгкая копия DOM.', 'xp' => 10],
                    ['question' => 'Что вместо class в JSX?', 'type' => 'single', 'options' => ['cssClass', 'className', 'class'], 'correct_answer' => 1, 'explanation' => 'className — class зарезервирован.', 'xp' => 5],
                    ['question' => 'Зачем key в списках?', 'type' => 'single', 'options' => ['Для сортировки', 'Для идентификации React', 'Для стилизации'], 'correct_answer' => 1, 'explanation' => 'key помогает React идентифицировать элементы.', 'xp' => 10],
                    ['question' => 'Можно ли изменить props?', 'type' => 'single', 'options' => ['Да', 'Нет, они readonly', 'Только строки'], 'correct_answer' => 1, 'explanation' => 'Props неизменяемы.', 'xp' => 10],
                    ['question' => 'Какой инструмент рекомендуется?', 'type' => 'single', 'options' => ['create-react-app', 'Vite', 'Webpack'], 'correct_answer' => 1, 'explanation' => 'Vite — современный инструмент.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 2: ХУКИ =====================
        [
            'title' => '2.1 useState: управление состоянием',
            'slug' => 'react-m2-l1',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# useState: управление состоянием

## Теоретическая часть

```javascript
const [state, setState] = useState(initialValue);
```

**Функциональная форма setState:**
```jsx
// ✅ Гарантирует актуальное значение
setCount(prev => prev + 1);
setCount(prev => prev + 1); // +2

// ❌ Может привести к багам
setCount(count + 1);
setCount(count + 1); // +1 (count ещё не обновлён)
```

**Работа с объектами:**
```jsx
const [user, setUser] = useState({ name: '', email: '' });

// ✅ Всегда новый объект!
setUser(prev => ({ ...prev, name: 'Иван' }));

// ❌ Мутация!
user.name = 'Иван';  // React не заметит!
setUser(user);
```

**Подъём состояния (Lifting State Up):**
```jsx
function App() {
  const [filter, setFilter] = useState('all');
  return (
    <div>
      <Filter selected={filter} onChange={setFilter} />
      <List filter={filter} />
    </div>
  );
}
```

## Практические задания
1. To-Do List: добавление, удаление, отметка
2. Калькулятор: два поля + операция
3. Аккордеон: открыть/закрыть (только один)

## Типичные ошибки
- ❌ Мутация state напрямую
- ❌ Забытый spread при обновлении объектов
- ❌ setState в рендере (бесконечный цикл)

## Резюме
useState(initial) — базовый хук. Функциональная форма для зависимых обновлений. Состояние иммутабельно. Поднимайте состояние для синхронизации.
LESSON_DATA,
        ],
        [
            'title' => '2.2 useEffect: сайд-эффекты',
            'slug' => 'react-m2-l2',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# useEffect: сайд-эффекты

## Теоретическая часть

```javascript
useEffect(() => {
  // Эффект
  return () => {
    // Функция очистки
  };
}, [dependencies]);
```

**Три варианта:**
```jsx
// 1. Без зависимостей — каждый рендер
useEffect(() => { console.log('рендер'); });

// 2. [] — только монтирование
useEffect(() => { fetchData(); }, []);

// 3. [dep] — при изменении dep
useEffect(() => { document.title = `Счёт: ${count}`; }, [count]);
```

**Загрузка данных:**
```jsx
useEffect(() => {
  const fetchUsers = async () => {
    setLoading(true);
    try {
      const res = await fetch('/api/users');
      const data = await res.json();
      setUsers(data);
    } catch (err) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };
  fetchUsers();
}, []);
```

**Таймер с очисткой:**
```jsx
useEffect(() => {
  const interval = setInterval(() => {
    setSeconds(s => s + 1);
  }, 1000);

  return () => clearInterval(interval);  // важно!
}, []);
```

**Debounce поиск:**
```jsx
useEffect(() => {
  const timeout = setTimeout(async () => {
    const res = await fetch(`/api/search?q=${query}`);
    setResults(await res.json());
  }, 300);

  return () => clearTimeout(timeout);
}, [query]);
```

## Практические задания
1. Таймер обратного отсчёта (setInterval)
2. Загрузка погоды с разными состояниями
3. Автосохранение в localStorage

## Резюме
useEffect для сайд-эффектов. Функция очистки предотвращает утечки. [] — один раз при монтировании. Правильные зависимости обязательны.
LESSON_DATA,
        ],
        [
            'title' => '2.3 useRef, useMemo, useCallback',
            'slug' => 'react-m2-l3',
            'type' => 'text',
            'sort_order' => 6,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# useRef, useMemo, useCallback

## Теоретическая часть

### useRef — DOM и mutable-значения
```jsx
const inputRef = useRef(null);
inputRef.current.focus();  // доступ к DOM
```

**Применения:** доступ к DOM, хранение значений без ререндера, предыдущие значения.

### useMemo — мемоизация вычислений
```jsx
const filteredUsers = useMemo(() => {
  return users.filter(u => u.name.includes(query));
}, [users, query]);
```

### useCallback — стабилизация функций
```jsx
const handleDelete = useCallback((id) => {
  setItems(prev => prev.filter(i => i.id !== id));
}, []);  // функция стабильна
```

### React.memo — мемоизация компонента
```jsx
const MovieCard = memo(function MovieCard({ title, rating }) {
  return <div>{title} — {rating}</div>;
});
```

| Хук | Когда использовать |
|-----|-------------------|
| useRef | Доступ к DOM, mutable-значения |
| useMemo | Дорогие вычисления |
| useCallback | Стабилизация функций |
| React.memo | Частые ререндеры |

## Практические задания
1. Видеоплеер с useRef
2. Поиск с debounce + useRef таймер
3. Корзина с useMemo/useCallback

## Резюме
useRef — без ререндера. useMemo — мемоизация. useCallback — стабилизация. React.memo — мемоизация компонента. Оптимизируйте только проблемные места.
LESSON_DATA,
        ],

        // QUIZ 2
        [
            'title' => '📝 Тест: Хуки React',
            'slug' => 'quiz-react-m2',
            'type' => 'quiz',
            'sort_order' => 7,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Хуки React',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что возвращает useState?', 'type' => 'single', 'options' => ['Одно значение', 'Массив [state, setState]', 'Объект'], 'correct_answer' => 1, 'explanation' => 'useState возвращает массив.', 'xp' => 5],
                    ['question' => 'Когда выполняется useEffect с []?', 'type' => 'single', 'options' => ['Каждый рендер', 'При монтировании', 'Никогда'], 'correct_answer' => 1, 'explanation' => '[] — при монтировании.', 'xp' => 10],
                    ['question' => 'Зачем нужна очистка в useEffect?', 'type' => 'single', 'options' => ['Для ускорения', 'Для предотвращения утечек', 'Для логирования'], 'correct_answer' => 1, 'explanation' => 'Очистка отменяет таймеры/подписки.', 'xp' => 10],
                    ['question' => 'Что делает useRef?', 'type' => 'single', 'options' => ['Состояние', 'Ссылку на DOM без ререндера', 'Эффект'], 'correct_answer' => 1, 'explanation' => 'useRef без ререндера.', 'xp' => 10],
                    ['question' => 'Когда использовать useMemo?', 'type' => 'single', 'options' => ['Всегда', 'Для дорогих вычислений', 'Для DOM'], 'correct_answer' => 1, 'explanation' => 'useMemo — для дорогих вычислений.', 'xp' => 10],
                    ['question' => 'Вызывает ли ref изменение ререндер?', 'type' => 'single', 'options' => ['Да', 'Нет', 'Иногда'], 'correct_answer' => 1, 'explanation' => 'ref.current НЕ вызывает ререндер.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 3: ФОРМЫ И СОБЫТИЯ =====================
        [
            'title' => '3.1 Формы: контролируемые и неконтролируемые',
            'slug' => 'react-m3-l1',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Формы: контролируемые и неконтролируемые

## Теоретическая часть

**Контролируемые** — state управляет каждым полем через onChange (рекомендуется).
**Неконтролируемые** — useRef для доступа к DOM (для простых случаев).

### Контролируемый пример
```jsx
function LoginForm() {
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [errors, setErrors] = useState({});

  const handleSubmit = (e) => {
    e.preventDefault();
    // валидация...
  };

  return (
    <form onSubmit={handleSubmit}>
      <input
        value={email}
        onChange={e => setEmail(e.target.value)}
        className={errors.email ? 'error' : ''}
      />
      <input
        type="password"
        value={password}
        onChange={e => setPassword(e.target.value)}
      />
      <button type="submit">Войти</button>
    </form>
  );
}
```

### React Hook Form
```bash
npm install react-hook-form
```

```jsx
import { useForm } from 'react-hook-form';

function RegisterForm() {
  const { register, handleSubmit, formState: { errors } } = useForm();

  return (
    <form onSubmit={handleSubmit(data => console.log(data))}>
      <input {...register('email', {
        required: 'Email обязателен',
        pattern: { value: /^\S+@\S+$/i, message: 'Неверный формат' }
      })} />
      {errors.email && <span>{errors.email.message}</span>}
      <button type="submit">OK</button>
    </form>
  );
}
```

## Практические задания
1. Форма регистрации с валидацией
2. Форма с динамическими полями (+ / -)
3. Редактор профиля с загрузкой из API

## Резюме
Контролируемые — state + onChange. React Hook Form для сложных форм. Всегда e.preventDefault(). Для чекбоксов e.target.checked.
LESSON_DATA,
        ],
        [
            'title' => '3.2 Обработка событий',
            'slug' => 'react-m3-l2',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Обработка событий и синтетические события

## Теоретическая часть

React использует **SyntheticEvent** — кросс-браузерную обёртку.

```jsx
onClick, onSubmit, onChange, onMouseEnter, onKeyDown, etc.
```

**Передача аргументов:**
```jsx
// ✅ Правильно
<button onClick={() => onSelect(user.id)}>
  Выбрать
</button>

// ❌ Вызовется при рендере!
<button onClick={onDelete(user.id)}>
  Удалить
</button>
```

**stopPropagation и preventDefault:**
```jsx
function Modal({ onClose, children }) {
  const handleOverlayClick = (e) => {
    if (e.target === e.currentTarget) {
      onClose();
    }
  };

  return (
    <div className="overlay" onClick={handleOverlayClick}>
      <div className="modal" onClick={e => e.stopPropagation()}>
        {children}
      </div>
    </div>
  );
}
```

**Кастомный хук для хоткеев:**
```jsx
function useKeyPress(key, handler) {
  useEffect(() => {
    const handleKey = (e) => {
      if (e.key === key && !e.repeat) handler(e);
    };
    window.addEventListener('keydown', handleKey);
    return () => window.removeEventListener('keydown', handleKey);
  }, [key, handler]);
}

// Использование
useKeyPress('Escape', () => setIsOpen(false));
```

## Практические задания
1. Контекстное меню по правому клику
2. Ctrl+S для сохранения
3. Infinite scroll с onScroll

## Резюме
SyntheticEvent — кросс-браузерная обёртка. camelCase для событий. Передавайте функцию, не вызывайте. e.preventDefault() и e.stopPropagation().
LESSON_DATA,
        ],

        // QUIZ 3
        [
            'title' => '📝 Тест: Формы и события',
            'slug' => 'quiz-react-m3',
            'type' => 'quiz',
            'sort_order' => 10,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Формы и события',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Как отменить отправку формы?', 'type' => 'single', 'options' => ['e.cancel()', 'e.preventDefault()', 'return false'], 'correct_answer' => 1, 'explanation' => 'preventDefault отменяет действие.', 'xp' => 10],
                    ['question' => 'Что такое синтетическое событие?', 'type' => 'single', 'options' => ['Нативное событие', 'Обёртка React', 'Тип данных'], 'correct_answer' => 1, 'explanation' => 'SyntheticEvent — обёртка React.', 'xp' => 10],
                    ['question' => 'Как передать аргумент в обработчик?', 'type' => 'single', 'options' => ['onClick={handler(id)}', 'onClick={() => handler(id)}', 'onClick={id.handler}'], 'correct_answer' => 1, 'explanation' => 'Стрелочная функция.', 'xp' => 10],
                    ['question' => 'Как остановить всплытие?', 'type' => 'single', 'options' => ['preventDefault', 'stopPropagation', 'cancelBubble'], 'correct_answer' => 1, 'explanation' => 'stopPropagation.', 'xp' => 10],
                    ['question' => 'Какой атрибут для события клавиши?', 'type' => 'single', 'options' => ['onKeypress', 'onKeyDown', 'onPress'], 'correct_answer' => 1, 'explanation' => 'onKeyDown.', 'xp' => 5],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 4: ГЛОБАЛЬНОЕ СОСТОЯНИЕ =====================
        [
            'title' => '4.1 Context API: глобальное состояние',
            'slug' => 'react-m4-l1',
            'type' => 'text',
            'sort_order' => 11,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Context API: глобальное состояние

## Теоретическая часть

Context решает проблему prop drilling — передачу данных через много уровней.

### Theme Context — полный пример
```jsx
// contexts/ThemeContext.jsx
import { createContext, useContext, useState, useCallback } from 'react';

const ThemeContext = createContext(null);

export function ThemeProvider({ children }) {
  const [theme, setTheme] = useState(
    () => localStorage.getItem('theme') || 'light'
  );

  const toggleTheme = useCallback(() => {
    setTheme(prev => {
      const next = prev === 'light' ? 'dark' : 'light';
      localStorage.setItem('theme', next);
      return next;
    });
  }, []);

  return (
    <ThemeContext.Provider value={{ theme, toggleTheme }}>
      {children}
    </ThemeContext.Provider>
  );
}

export function useTheme() {
  const context = useContext(ThemeContext);
  if (!context) throw new Error('useTheme должен быть внутри ThemeProvider');
  return context;
}
```

### Auth Context
```jsx
function AuthProvider({ children }) {
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true);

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
```

### Context + useReducer для корзины
```jsx
function cartReducer(state, action) {
  switch (action.type) {
    case 'ADD_ITEM':
      return { ...state, items: [...state.items, action.payload] };
    case 'REMOVE_ITEM':
      return { ...state, items: state.items.filter(i => i.id !== action.payload) };
    case 'CLEAR':
      return { ...state, items: [] };
    default:
      return state;
  }
}

function CartProvider({ children }) {
  const [state, dispatch] = useReducer(cartReducer, { items: [] });
  return (
    <CartContext.Provider value={{ ...state, dispatch }}>
      {children}
    </CartContext.Provider>
  );
}
```

## Практические задания
1. LocaleContext с русским/английским
2. CartContext с useReducer
3. NotificationContext с автозакрытием

## Резюме
Context решает prop drilling. createContext → Provider → useContext. Для частых обновлений — отдельные контексты. Комбинируйте с useReducer для сложной логики.
LESSON_DATA,
        ],
        [
            'title' => '4.2 Redux Toolkit',
            'slug' => 'react-m4-l2',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Redux Toolkit: управление состоянием

## Теоретическая часть

**Redux Toolkit (RTK)** — официальная библиотека для управления состоянием.

```bash
npm install @reduxjs/toolkit react-redux
```

### Store и Slice
```javascript
// store/index.js
import { configureStore } from '@reduxjs/toolkit';
import coursesReducer from './coursesSlice';

export const store = configureStore({
  reducer: { courses: coursesReducer },
});

// store/coursesSlice.js
import { createSlice, createAsyncThunk } from '@reduxjs/toolkit';
import axios from 'axios';

export const fetchCourses = createAsyncThunk(
  'courses/fetchCourses',
  async (_, { rejectWithValue }) => {
    const res = await axios.get('/api/courses');
    return res.data;
  }
);

const coursesSlice = createSlice({
  name: 'courses',
  initialState: { items: [], status: 'idle', error: null },
  reducers: {
    addCourse: (state, action) => { state.items.unshift(action.payload); },
    removeCourse: (state, action) => {
      state.items = state.items.filter(c => c.id !== action.payload);
    },
  },
  extraReducers: (builder) => {
    builder
      .addCase(fetchCourses.pending, (state) => { state.status = 'loading'; })
      .addCase(fetchCourses.fulfilled, (state, action) => {
        state.status = 'succeeded';
        state.items = action.payload;
      })
      .addCase(fetchCourses.rejected, (state, action) => {
        state.status = 'failed';
        state.error = action.error.message;
      });
  },
});
```

### Использование в компонентах
```jsx
import { useSelector, useDispatch } from 'react-redux';
import { fetchCourses, addCourse } from './coursesSlice';

function Courses() {
  const dispatch = useDispatch();
  const courses = useSelector(state => state.courses.items);
  const status = useSelector(state => state.courses.status);

  useEffect(() => { dispatch(fetchCourses()); }, []);

  return (
    <div>
      {courses.map(course => <div key={course.id}>{course.title}</div>)}
    </div>
  );
}
```

**Подключение:**
```jsx
import { Provider } from 'react-redux';
import { store } from './store';

createRoot(document.getElementById('root')).render(
  <Provider store={store}>
    <App />
  </Provider>
);
```

## Когда использовать
| Размер | Решение |
|--------|---------|
| 1-2 страницы | useState |
| 3-5 страниц | Context API |
| 10+ страниц | Redux Toolkit |

## Резюме
RTK — официальная библиотека. createSlice — редьюсер + actions. createAsyncThunk — асинхронные операции. useSelector/useDispatch для чтения/записи. RTK для больших приложений.
LESSON_DATA,
        ],

        // QUIZ 4
        [
            'title' => '📝 Тест: Глобальное состояние',
            'slug' => 'quiz-react-m4',
            'type' => 'quiz',
            'sort_order' => 13,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Глобальное состояние',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое Context API?', 'type' => 'single', 'options' => ['HTTP библиотека', 'Механизм без prop drilling', 'База данных'], 'correct_answer' => 1, 'explanation' => 'Context для передачи данных без props drilling.', 'xp' => 5],
                    ['question' => 'Из чего состоит Redux?', 'type' => 'single', 'options' => ['Store, Reducer, Actions', 'State, View, Controller', 'MVC'], 'correct_answer' => 0, 'explanation' => 'Store — хранилище, Reducer — функция, Actions — описание.', 'xp' => 10],
                    ['question' => 'Что делает createSlice?', 'type' => 'single', 'options' => ['Создаёт API', 'Создаёт редьюсер + actions', 'Создаёт компонент'], 'correct_answer' => 1, 'explanation' => 'createSlice = редьюсер + actions в одном.', 'xp' => 10],
                    ['question' => 'Как прочитать данные из store?', 'type' => 'single', 'options' => ['store.getState()', 'useSelector()', 'useDispatch()'], 'correct_answer' => 1, 'explanation' => 'useSelector извлекает данные.', 'xp' => 10],
                    ['question' => 'Что такое createAsyncThunk?', 'type' => 'single', 'options' => ['Синхронный action', 'Асинхронный action для API', 'Хук React'], 'correct_answer' => 1, 'explanation' => 'createAsyncThunk для async операций.', 'xp' => 15],
                    ['question' => 'Когда НЕ стоит использовать Context?', 'type' => 'single', 'options' => ['Для темы', 'Для частых обновлений', 'Для языка'], 'correct_answer' => 1, 'explanation' => 'Context ререндерит всех потребителей.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 5: РОУТИНГ =====================
        [
            'title' => '5.1 React Router: маршрутизация',
            'slug' => 'react-m5-l1',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# React Router: маршрутизация в SPA

## Теоретическая часть

**React Router** — стандартная библиотека для маршрутизации.

```bash
npm install react-router-dom
```

**Основные компоненты:**
```jsx
import { BrowserRouter, Routes, Route, Link, NavLink,
         Outlet, useParams, useNavigate, useLocation } from 'react-router-dom';
```

### Базовая настройка
```jsx
function App() {
  return (
    <BrowserRouter>
      <Routes>
        <Route path="/" element={<Layout />}>
          <Route index element={<Home />} />
          <Route path="courses" element={<Courses />} />
          <Route path="courses/:slug" element={<CourseDetail />} />
          <Route path="blog" element={<Blog />} />
          <Route path="login" element={<Login />} />
          <Route path="*" element={<NotFound />} />
        </Route>
      </Routes>
    </BrowserRouter>
  );
}
```

### Layout с Outlet
```jsx
function Layout() {
  return (
    <div>
      <nav>
        <NavLink to="/" className={({ isActive }) => isActive ? 'active' : ''}>
          Главная
        </NavLink>
      </nav>
      <main>
        <Outlet />
      </main>
    </div>
  );
}
```

### useParams — динамические маршруты
```jsx
function CourseDetail() {
  const { slug } = useParams();
  const navigate = useNavigate();
  // загрузка данных по slug...
}
```

### useSearchParams — query параметры
```jsx
function Courses() {
  const [searchParams, setSearchParams] = useSearchParams();
  const search = searchParams.get('search') || '';

  const setSearch = (value) => {
    const params = new URLSearchParams(searchParams);
    params.set('search', value);
    params.set('page', '1');
    setSearchParams(params);
  };
}
```

### Защищённые маршруты
```jsx
function ProtectedRoute({ roles = [] }) {
  const { user, loading } = useAuth();

  if (loading) return <Loader />;
  if (!user) return <Navigate to="/login" state={{ from: location }} replace />;
  if (roles.length && !roles.includes(user.role)) {
    return <Navigate to="/" replace />;
  }
  return <Outlet />;
}

// Использование:
<Route element={<ProtectedRoute roles={['admin']} />}>
  <Route path="/admin" element={<AdminDashboard />} />
</Route>
```

## Практические задания
1. Создайте 4 страницы с NavLink и Layout
2. Детальная страница /products/:id с useParams
3. Пагинация через useSearchParams

## Резюме
React Router — клиентская маршрутизация. Link/NavLink для навигации. Outlet для вложенных маршрутов. useParams/useSearchParams для данных URL. ProtectedRoute для защиты.
LESSON_DATA,
        ],

        // ФИНАЛЬНЫЙ ТЕСТ
        [
            'title' => '📝 Финальный тест: React',
            'slug' => 'quiz-react-final',
            'type' => 'quiz',
            'sort_order' => 15,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Финальный тест: React',
                'passing_score' => 80,
                'questions' => [
                    ['question' => 'Что такое JSX?', 'type' => 'single', 'options' => ['Язык разметки', 'Синтаксическое расширение JS', 'Библиотека'], 'correct_answer' => 1, 'explanation' => 'JSX — синтаксический сахар для React.createElement.', 'xp' => 5],
                    ['question' => 'Какой хук для сайд-эффектов?', 'type' => 'single', 'options' => ['useState', 'useEffect', 'useRef'], 'correct_answer' => 1, 'explanation' => 'useEffect для сайд-эффектов.', 'xp' => 5],
                    ['question' => 'Как передать данные без prop drilling?', 'type' => 'single', 'options' => ['Props', 'Context API', 'State'], 'correct_answer' => 1, 'explanation' => 'Context API решает проблему prop drilling.', 'xp' => 10],
                    ['question' => 'Что делает createAsyncThunk?', 'type' => 'single', 'options' => ['Создаёт thunk', 'Асинхронный action', 'Хук'], 'correct_answer' => 1, 'explanation' => 'createAsyncThunk для асинхронных операций.', 'xp' => 10],
                    ['question' => 'Какой компонент для навигации?', 'type' => 'single', 'options' => ['<a>', '<Link>', '<Nav>'], 'correct_answer' => 1, 'explanation' => 'Link для навигации без перезагрузки.', 'xp' => 5],
                    ['question' => 'Для чего key в списках?', 'type' => 'single', 'options' => ['Сортировка', 'Идентификация React', 'Стили'], 'correct_answer' => 1, 'explanation' => 'key для идентификации элементов.', 'xp' => 10],
                    ['question' => 'Что такое Virtual DOM?', 'type' => 'single', 'options' => ['Настоящий DOM', 'Копия DOM для оптимизации', 'Виртуальная машина'], 'correct_answer' => 1, 'explanation' => 'Virtual DOM — лёгкая копия для сравнения.', 'xp' => 10],
                    ['question' => 'Как защитить маршрут?', 'type' => 'single', 'options' => ['ProtectedRoute', 'AuthMiddleware', 'GuardRoute'], 'correct_answer' => 0, 'explanation' => 'ProtectedRoute с проверкой авторизации.', 'xp' => 15],
                    ['question' => 'Что делает useMemo?', 'type' => 'single', 'options' => ['Создаёт эффект', 'Мемоизирует вычисления', 'Ссылку'], 'correct_answer' => 1, 'explanation' => 'useMemo — мемоизация дорогих вычислений.', 'xp' => 10],
                    ['question' => 'Что такое children?', 'type' => 'single', 'options' => ['Дочерние элементы', 'Массив props', 'Стили'], 'correct_answer' => 0, 'explanation' => 'children — содержимое между тегами компонента.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
    ],
];
