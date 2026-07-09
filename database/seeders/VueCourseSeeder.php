<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Technology;
use Illuminate\Database\Seeder;

class VueCourseSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::updateOrCreate(['slug' => 'vuejs-polnyj-kurs'], [
            'instructor_id' => 2,
            'category_id' => 4,
            'title' => 'Vue.js: Полный курс от нуля до продвинутого уровня',
            'slug' => 'vuejs-polnyj-kurs',
            'description' => 'Изучение Vue.js 3: Composition API, Pinia, Vue Router, реактивность, компоненты, тестирование и создание реальных SPA-приложений. 10 модулей, 30+ уроков с практикой.',
            'full_description' => 'Полный курс по Vue.js 3 — от основ шаблонизации до продвинутых тем: Composition API, Pinia для управления состоянием, Vue Router для маршрутизации, тестирование Vitest и деплой. Курс включает 10 модулей с теорией, примерами кода и практическими заданиями.',
            'level' => 'intermediate',
            'language' => 'ru',
            'price' => '0.00',
            'subscription_required' => true,
            'featured' => true,
            'featured_image' => '/curses/vue.png',
            'status' => 'published',
            'duration' => 1800,
            'requirements' => ['JavaScript ES6+', 'HTML + CSS', 'Node.js 18+'],
            'what_you_will_learn' => [
                'Основы Vue.js 3: шаблоны, директивы, реактивность',
                'Composition API: ref, reactive, computed, watch',
                'Создание компонентов: props, события, слоты',
                'Vue Router: маршрутизация, guards, lazy-loading',
                'Pinia: управление состоянием приложения',
                'Тестирование: Vitest, Vue Test Utils',
                'Создание полноценного SPA-приложения',
                'Деплой и оптимизация продакшн-сборки',
            ],
            'target_audience' => [
                'JavaScript-разработчики',
                'Frontend-разработчики',
                'Другие фреймворки (React, Angular)',
                'Новички с базовыми знаниями JS',
            ],
            'published_at' => now(),
        ]);

        $course->technologies()->sync(
            Technology::whereIn('slug', ['vuejs', 'javascript'])->pluck('id')
        );

        $lessons = [];

        // ═══════════════════════════════════════════════════
        // МОДУЛЬ 1: ВВЕДЕНИЕ В VUE.JS
        // ═══════════════════════════════════════════════════

        $lessons[] = [
            'title' => '1.1 Что такое Vue.js: философия и установка',
            'slug' => 'vue-m1-l1',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Что такое Vue.js: философия и установка

## Теоретическая часть

**Vue.js** — это прогрессивный JavaScript-фреймворк для создания пользовательских интерфейсов, созданный Эваном Ю (Evan You) в 2014 году. В отличие от React (библиотека) или Angular (полноценный фреймворк), Vue занимает золотую середину — он достаточно лёгкий для внедрения в существующий проект, но достаточно мощный для построения сложных SPA.

### Почему Vue.js?

**1. Простота освоения**
Vue имеет самую плоскую кривую обучения среди.major фреймворков. Если вы знаете HTML, CSS и базовый JavaScript, вы можете начать писать на Vue за час.

**2. Реактивность «из коробки»**
Vue автоматически отслеживает изменения данных и обновляет DOM. Вам не нужно вручную управлять состоянием — просто измените переменную, и UI обновится.

**3. Composition API**
Vue 3 представил Composition API — мощный инструмент для организации логики компонентов, который делает код более читаемым и переиспользуемым.

**4. Малый размер**
Vue весит ~33KB (min+gzip). Это значительно меньше Angular (~143KB) и сопоставимо с React (~42KB).

### Сравнение фреймворков

| Критерий | Vue.js | React | Angular |
|----------|--------|-------|---------|
| Размер | ~33KB | ~42KB | ~143KB |
| Кривая обучения | Низкая | Средняя | Высокая |
| TypeScript | Отличная | Хорошая | Отличная |
| CLI-инструменты |create-vue | create-react-app | @angular/cli |
| Управление состоянием | Pinia | Redux/Zustand | NgRx/Services |
| SSR | Nuxt.js | Next.js | Angular Universal |

### Установка Vue.js

**Способ 1: CDN (для обучения)**

```html
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Моё первое Vue-приложение</title>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
</head>
<body>
    <div id="app">
        <h1>{{ message }}</h1>
        <p>Счётчик: {{ count }}</p>
        <button @click="count++">Увеличить</button>
    </div>

    <script>
    const { createApp, ref } = Vue;

    createApp({
        setup() {
            const message = ref('Привет, Vue 3!');
            const count = ref(0);
            return { message, count };
        }
    }).mount('#app');
    </script>
</body>
</html>
```

**Способ 2: create-vue (рекомендуется)**

```bash
# Создание нового проекта
npm create vue@latest

# Ответы на вопросы:
# ✔ Project name: … my-vue-app
# ✔ Add TypeScript? … No
# ✔ Add JSX Support? … No
# ✔ Add Vue Router? … Yes
# ✔ Add Pinia? … Yes
# ✔ Add Vitest? … Yes
# ✔ Add ESLint? … Yes

cd my-vue-app
npm install
npm run dev
```

**Структура проекта:**

```
my-vue-app/
├── src/
│   ├── App.vue          # Корневой компонент
│   ├── main.js          # Точка входа
│   ├── components/      # Переиспользуемые компоненты
│   ├── views/           # Страницы (для Router)
│   ├── stores/          # Pinia-сторы
│   ├── router/          # Маршруты
│   └── assets/          # Стили, изображения
├── public/
├── index.html
├── vite.config.js
└── package.json
```

### Синтаксис Options API vs Composition API

**Options API (классический стиль Vue 2):**

```javascript
export default {
    data() {
        return { count: 0, name: 'Vue' };
    },
    computed: {
        doubleCount() { return this.count * 2; }
    },
    methods: {
        increment() { this.count++; }
    },
    mounted() {
        console.log('Компонент смонтирован');
    }
}
```

**Composition API (современный стиль Vue 3):**

```javascript
import { ref, computed, onMounted } from 'vue';

export default {
    setup() {
        const count = ref(0);
        const name = ref('Vue');
        const doubleCount = computed(() => count.value * 2);

        const increment = () => { count.value++; };

        onMounted(() => {
            console.log('Компонент смонтирован');
        });

        return { count, name, doubleCount, increment };
    }
}
```

**`<script setup>` (рекомендуемый стиль):**

```vue
<script setup>
import { ref, computed, onMounted } from 'vue';

const count = ref(0);
const name = ref('Vue');
const doubleCount = computed(() => count.value * 2);

const increment = () => { count.value++; };

onMounted(() => {
    console.log('Компонент смонтирован');
});
</script>

<template>
    <div>
        <h1>Привет, {{ name }}!</h1>
        <p>Счётчик: {{ count }} (удвоенный: {{ doubleCount }})</p>
        <button @click="increment">Увеличить</button>
    </div>
</template>
```

### Первый .vue файл

Файл `.vue` — это Single File Component (SFC), который содержит три секции:

```vue
<script setup>
// JavaScript логика
import { ref } from 'vue';
const message = ref('Hello Vue!');
</script>

<template>
    <!-- HTML шаблон -->
    <h1>{{ message }}</h1>
</template>

<style scoped>
/* Стили (scoped = только для этого компонента) */
h1 { color: #42b883; }
</style>
```

## Практические задания

1. Установите Node.js и создайте проект через `npm create vue@latest`
2. Запустите dev-сервер: `npm run dev`
3. Откройте `App.vue` и измените текст — убедитесь, что он обновляется в реальном времени
4. Создайте компонент `Counter.vue` с счётчиком и подключите его к `App.vue`
5. Попробуйте Options API vs `<script setup>` для одного и того же компонента

## Резюме

- Vue.js — прогрессивный фреймворк с простым синтаксисом
- `<script setup>` — рекомендуемый стиль для Vue 3
- `create-vue` — лучший инструмент для создания проекта
- `.vue` файлы содержат script, template и style
- Vue автоматически отслеживает реактивные данные
CONTENT
        ];

        // ═══════════════════════════════════════════════════
        // УРОК 1.2
        // ═══════════════════════════════════════════════════

        $lessons[] = [
            'title' => '1.2 Шаблонизация: интерполяция и директивы',
            'slug' => 'vue-m1-l2',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Шаблонизация: интерполяция и директивы Vue.js

## Теоретическая часть

Vue использует HTML-подобный синтаксис шаблонов. Данные из JavaScript автоматически связываются с DOM через **реактивность** — измените данные, и DOM обновится мгновенно.

### Интерполяция текста {{ }}

Двойные фигурные скобки вставляют реактивные значения прямо в HTML:

```vue
<script setup>
import { ref } from 'vue';

const name = ref('Иван');
const age = 25;
const price = 99.99;
const html = '<strong>Жирный текст</strong>';
</script>

<template>
    <!-- Обычная интерполяция -->
    <h1>Привет, {{ name }}!</h1>

    <!-- JavaScript-выражения -->
    <p>Возраст через 5 лет: {{ age + 5 }}</p>
    <p>Цена: {{ price.toFixed(2) }} ₽</p>
    <p>Имя в верхнем регистре: {{ name.toUpperCase() }}</p>

    <!-- Условный вывод -->
    <p>{{ isActive ? 'Активен' : 'Неактивен' }}</p>

    <!-- Тернарный для классов -->
    <p :class="isActive ? 'active' : 'inactive'">Статус</p>
</template>
```

### Директивы Vue

Директивы — это атрибуты с префиксом `v-`, которые добавляют реактивное поведение к элементам.

**v-bind — привязка атрибутов**

```vue
<script setup>
import { ref } from 'vue';
const imageUrl = ref('https://picsum.photos/200');
const isDisabled = ref(true);
const dynamicClass = ref('highlight');
const dynamicStyle = ref({ color: 'red', fontSize: '20px' });
</script>

<template>
    <!-- Динамический src -->
    <img :src="imageUrl" alt="Фото">

    <!-- То же самое через v-bind -->
    <img v-bind:src="imageUrl" alt="Фото">

    <!-- Динамический disabled -->
    <button :disabled="isDisabled">Кнопка</button>

    <!-- Динамический класс (объект) -->
    <div :class="{ active: isActive, 'text-bold': isBold }">
        Стилизованный блок
    </div>

    <!-- Динамический класс (массив) -->
    <div :class="[isActive ? 'active' : '', 'base-class']">
        Массив классов
    </div>

    <!-- Динамические инлайн-стили -->
    <div :style="{ color: 'red', fontSize: '20px' }">
        Стилизованный текст
    </div>

    <!-- Привязка нескольких атрибутов -->
    <div v-bind="{ id: 'block', class: 'wrapper', title: 'Подсказка' }">
        Много атрибутов сразу
    </div>
</template>
```

**v-if / v-else-if / v-else — условный рендеринг**

```vue
<script setup>
import { ref } from 'vue';
const score = ref(85);
const isLoggedIn = ref(false);
const userRole = ref('admin');
</script>

<template>
    <!-- v-if — элемент НЕ будет в DOM, пока условие false -->
    <div v-if="isLoggedIn">
        Добро пожаловать, пользователь!
    </div>
    <div v-else>
        Пожалуйста, войдите в систему
    </div>

    <!-- v-if / v-else-if / v-else цепочка -->
    <div v-if="score >= 90" class="grade-a">
        Отлично! ({{ score }} баллов)
    </div>
    <div v-else-if="score >= 70" class="grade-b">
        Хорошо ({{ score }} баллов)
    </div>
    <div v-else-if="score >= 50" class="grade-c">
        Удовлетворительно ({{ score }} баллов)
    </div>
    <div v-else class="grade-f">
        Неудовлетворительно ({{ score }} баллов)
    </div>

    <!-- v-show — скрывает через display:none, элемент ВСЕГДА в DOM -->
    <p v-show="isLoggedIn">Это видно только залогиненным</p>
</template>
```

> **v-if vs v-show**: `v-if` создаёт/удаляет элемент из DOM. `v-show` просто скрывает через CSS. Используйте `v-if` для редких переключений, `v-show` — для частых.

**v-for — рендеринг списков**

```vue
<script setup>
import { ref } from 'vue';

const fruits = ref(['Яблоко', 'Банан', 'Вишня']);

const users = ref([
    { id: 1, name: 'Иван', role: 'admin' },
    { id: 2, name: 'Мария', role: 'user' },
    { id: 3, name: 'Пётр', role: 'moderator' },
]);

const items = ref([
    { id: 1, text: 'Купить молоко' },
    { id: 2, text: 'Написать код' },
    { id: 3, text: 'Сделать уроки' },
]);
</script>

<template>
    <!-- Простой список -->
    <ul>
        <li v-for="(fruit, index) in fruits" :key="index">
            {{ index + 1 }}. {{ fruit }}
        </li>
    </ul>

    <!-- Список объектов (key обязателен!) -->
    <ul>
        <li v-for="user in users" :key="user.id">
            {{ user.name }} ({{ user.role }})
        </li>
    </ul>

    <!-- Диапазон чисел -->
    <div v-for="n in 5" :key="n">
        Элемент {{ n }}
    </div>

    <!-- Вложенные списки -->
    <div v-for="category in categories" :key="category.id">
        <h3>{{ category.name }}</h3>
        <ul>
            <li v-for="item in category.items" :key="item.id">
                {{ item.name }}
            </li>
        </ul>
    </div>
</template>
```

### Обработка событий: v-on / @

```vue
<script setup>
import { ref } from 'vue';
const count = ref(0);
const name = ref('');
const items = ref([]);

function addItem() {
    if (name.value.trim()) {
        items.value.push({ id: Date.now(), text: name.value });
        name.value = '';
    }
}

function removeItem(id) {
    items.value = items.value.filter(item => item.id !== id);
}

function handleKeyup(event) {
    if (event.key === 'Enter') addItem();
}
</script>

<template>
    <!-- Клик -->
    <button @click="count++">Счётчик: {{ count }} </button>

    <!-- Метод -->
    <button @click="addItem">Добавить</button>

    <!-- С аргументом -->
    <button @click="removeItem(item.id)" v-for="item in items" :key="item.id">
        Удалить {{ item.text }}
    </button>

    <!-- Input + Enter -->
    <input
        v-model="name"
        @keyup="handleKeyup"
        placeholder="Введите название..."
    >

    <!-- Модификаторы событий -->
    <form @submit.prevent="addItem">
        <!-- .prevent = event.preventDefault() -->
        <input v-model="name">
        <button type="submit">Отправить</button>
    </form>

    <input @input="handleInput" @blur="handleBlur">
    <div @click.self="handleDivClick">Клик только по div</div>
</template>
```

**Модификаторы событий:**

| Модификатор | Описание | Пример |
|-------------|----------|--------|
| `.prevent` | event.preventDefault() | `@submit.prevent` |
| `.stop` | event.stopPropagation() | `@click.stop` |
| `.self` | Только если target === element | `@click.self` |
| `.once` | Только один раз | `@click.once` |
| `.capture` | В фазе capture | `@click.capture` |
| `.enter` | Клавиша Enter | `@keyup.enter` |
| `.tab` | Клавиша Tab | `@keyup.tab` |
| `.delete` | Delete/Backspace | `@keyup.delete` |

## Практические задания

1. Создайте список задач с добавлением (v-model + @submit.prevent), удалением (v-for + @click) и отметкой выполнения
2. Реализуйте калькулятор: два input с числами, select с операцией, результат в реальном времени
3. Создайте таблицу пользователей с сортировкой по столбцам
4. Реализуйте вкладки (tabs) с v-if для переключения контента

## Резюме

- `{{ }}` для интерполяции текста
- `v-bind` / `:` для динамических атрибутов
- `v-if` / `v-show` для условного рендеринга
- `v-for` с `:key` для списков
- `v-on` / `@` для обработки событий
- Модификаторы (`.prevent`, `.stop`, `.enter`) для расширения поведения
CONTENT
        ];

        // ═══════════════════════════════════════════════════
        // УРОК 1.3
        // ═══════════════════════════════════════════════════

        $lessons[] = [
            'title' => '1.3 Реактивность: ref и reactive',
            'slug' => 'vue-m1-l3',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Реактивность: ref и reactive

## Теоретическая часть

Реактивность — ключевая фича Vue. Когда реактивное значение изменяется, все зависимости автоматически обновляются. Vue 3提供ляет два основных способа создания реактивных данных: `ref` и `reactive`.

### ref — реактивная ссылка

`ref` создаёт реактивную ссылку на значение. В `<script>` обращайтесь через `.value`, в `<template>` — автоматически распаковывается.

```vue
<script setup>
import { ref } from 'react';

// примитивы
const count = ref(0);
const name = ref('Иван');
const isActive = ref(true);

// объекты тоже работают
const user = ref({ name: 'Иван', age: 25 });

// в script — ОБЯЗАТЕЛЬНО .value
count.value++;                    // 1
name.value = 'Пётр';             // 'Пётр'
user.value.age = 26;              // { name: 'Иван', age: 26 }

// в template — .value НЕ нужен
// {{ count }} — автоматически распаковывается
</script>

<template>
    <p>Счётчик: {{ count }}</p>
    <p>Имя: {{ name }}</p>
    <p>Активен: {{ isActive }}</p>
    <p>Пользователь: {{ user.name }}, {{ user.age }} лет</p>
    <button @click="count++">+1</button>
</template>
```

### reactive — реактивный объект

`reactive` создаёт глубоко реактивный объект. В отличие от `ref`, `.value` НЕ нужен.

```vue
<script setup>
import { reactive } from 'vue';

// reactive — только для объектов/массивов
const state = reactive({
    count: 0,
    user: {
        name: 'Иван',
        age: 25,
        address: {
            city: 'Баку',
            country: 'Азербайджан'
        }
    },
    items: ['Vue', 'React', 'Angular']
});

// обращение БЕЗ .value
state.count++;
state.user.name = 'Пётр';
state.user.address.city = 'Москва';
state.items.push('Svelte');
</script>

<template>
    <p>Счётчик: {{ state.count }}</p>
    <p>Имя: {{ state.user.name }}</p>
    <p>Город: {{ state.user.address.city }}</p>
    <ul>
        <li v-for="(item, i) in state.items" :key="i">{{ item }}</li>
    </ul>
</template>
```

### ref vs reactive: когда что использовать?

```vue
<script setup>
import { ref, reactive } from 'vue';

// ✅ ref — для примитивов и когда нужно заменять весь объект
const count = ref(0);
const user = ref(null);         // может стать объектом или null
const items = ref([]);          // может стать массивом

// ✅ reactive — для сложных объектов с фиксированной структурой
const form = reactive({
    name: '',
    email: '',
    password: ''
});

// ❌ reactive НЕ работает с примитивами
// const count = reactive(0);     // ОШИБКА!
// const name = reactive('text'); // ОШИБКА!

// ❌ Нельзя деструктурировать reactive (теряется реактивность)
const { name, email } = form;  // name и email — НЕ реактивны!

// ✅ Если нужна деструктуризация — используйте toRefs
import { toRefs } from 'vue';
const { name: nameRef, email: emailRef } = toRefs(form);
// nameRef и emailRef — реактивные ref
</script>
```

### Глубокая реактивность

```vue
<script setup>
import { ref, reactive } from 'vue';

// ref автоматически делает глубокую реактивность
const user = ref({
    profile: {
        settings: {
            theme: 'dark',
            notifications: true
        }
    }
});

// ✅ Работает — глубокое изменение
user.value.profile.settings.theme = 'light';

// reactive тоже глубоко реактивен
const state = reactive({
    nested: { deep: { value: 42 } }
});

state.nested.deep.value = 100; // ✅ Работает
</script>
```

### Реактивные массивы

```vue
<script setup>
import { ref } from 'vue';

const fruits = ref(['Яблоко', 'Банан']);

// Добавление
fruits.value.push('Вишня');           // добавить в конец
fruits.value.unshift('Абрикос');      // добавить в начало
fruits.value.splice(1, 0, 'Груша');   // вставить по индексу

// Удаление
fruits.value.pop();                   // удалить последний
fruits.value.shift();                 // удалить первый
fruits.value.splice(2, 1);            // удалить по индексу

// Обновление
fruits.value[0] = 'Клубника';         // ✅ работает в Vue 3

// Поиск
const index = fruits.value.indexOf('Банан');
if (index > -1) fruits.value.splice(index, 1);

// Фильтрация (создаёт НОВЫЙ массив)
const filtered = fruits.value.filter(f => f.startsWith('Б'));
</script>

<template>
    <ul>
        <li v-for="(fruit, i) in fruits" :key="i">{{ fruit }}</li>
    </ul>
</template>
```

### computed — вычисляемые свойства

```vue
<script setup>
import { ref, computed } from 'vue';

const firstName = ref('Иван');
const lastName = ref('Петров');
const age = ref(25);

// computed — кэширует результат, пересчитывается только при изменении зависимостей
const fullName = computed(() => `${firstName.value} ${lastName.value}`);
const isAdult = computed(() => age.value >= 18);

// computed с геттером и сеттером
const fullNameEditable = computed({
    get() {
        return `${firstName.value} ${lastName.value}`;
    },
    set(newValue) {
        const [first, last] = newValue.split(' ');
        firstName.value = first || '';
        lastName.value = last || '';
    }
});
</script>

<template>
    <input v-model="firstName" placeholder="Имя">
    <input v-model="lastName" placeholder="Фамилия">
    <input v-model.number="age" type="number" placeholder="Возраст">

    <p>Полное имя: {{ fullName }}</p>
    <p>Совершеннолетний: {{ isAdult ? 'Да' : 'Нет' }}</p>

    <input v-model="fullNameEditable" placeholder="Полное имя">
</template>
```

### watch и watchEffect — отслеживание изменений

```vue
<script setup>
import { ref, watch, watchEffect } from 'vue';

const searchQuery = ref('');
const results = ref([]);
const loading = ref(false);

// watch — отслеживает конкретное значение
watch(searchQuery, async (newQuery, oldQuery) => {
    if (!newQuery.trim()) {
        results.value = [];
        return;
    }

    loading.value = true;
    try {
        const res = await fetch(`/api/search?q=${newQuery}`);
        results.value = await res.json();
    } finally {
        loading.value = false;
    }
});

// watchEffect — автоматически отслеживает все реактивные зависимости
watchEffect(async () => {
    if (searchQuery.value) {
        const res = await fetch(`/api/search?q=${searchQuery.value}`);
        results.value = await res.json();
    }
});

// watch с объектом — отслеживает несколько значений
const firstName = ref('Иван');
const lastName = ref('Петров');

watch([firstName, lastName], ([newFirst, newLast], [oldFirst, oldLast]) => {
    console.log(`Имя: ${oldFirst} → ${newFirst}`);
    console.log(`Фамилия: ${oldLast} → ${newLast}`);
});

// watch с опциями
watch(searchQuery, callback, {
    immediate: true,    // вызвать сразу при создании
    deep: true          // глубокое отслеживание объектов
});
</script>

<template>
    <input v-model="searchQuery" placeholder="Поиск...">
    <div v-if="loading">Загрузка...</div>
    <ul>
        <li v-for="result in results" :key="result.id">{{ result.title }}</li>
    </ul>
</template>
```

## Практические задания

1. Создайте форму регистрации с `reactive` для полей формы и `computed` для валидации в реальном времени
2. Реализуйте список задач с фильтрацией (все/выполненные/активные) через `computed`
3. Создайте компонент поиска с debounce через `watch`
4. Реализуйте таймер обратного отсчёта с `ref` и `setInterval`

## Резюме

- `ref(value)` — реактивная ссылка, `.value` в script, авто-распаковка в template
- `reactive(obj)` — глубоко реактивный объект, без `.value`
- `computed(() => expr)` — кэшированные вычисления
- `watch(source, callback)` — отслеживание изменений
- `watchEffect(callback)` — автоотслеживание зависимостей
- Всегда мутируйте реактивные данные иммутабельно
CONTENT
        ];

        // ═══════════════════════════════════════════════════
        // ТЕСТ 1: ОСНОВЫ VUE
        // ═══════════════════════════════════════════════════

        $lessons[] = [
            'title' => '📝 Тест: Основы Vue.js',
            'slug' => 'quiz-vue-m1',
            'type' => 'quiz',
            'sort_order' => 3,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест: Основы Vue.js',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое Vue.js?', 'type' => 'single', 'options' => ['Библиотека', 'Прогрессивный фреймворк', 'Язык программирования', 'База данных'], 'correct_answer' => 1, 'explanation' => 'Vue.js — это прогрессивный JavaScript-фреймворк.', 'xp' => 5],
                    ['question' => 'Какой синтаксис шаблонов использует Vue?', 'type' => 'single', 'options' => ['JSX', 'HTML-подобные шаблоны', 'Handlebars', 'Pug'], 'correct_answer' => 1, 'explanation' => 'Vue использует HTML-подобные шаблоны с директивами v-if, v-for и т.д.', 'xp' => 5],
                    ['question' => 'Какое выражение выведет "Hello" в Vue?', 'type' => 'single', 'options' => ['{ message }', '${ message }', '{{ message }}', '<< message >>'], 'correct_answer' => 2, 'explanation' => 'Vue использует двойные фигурные скобки для интерполяции.', 'xp' => 5],
                    ['question' => 'Что делает директива v-if?', 'type' => 'single', 'options' => ['Скрывает элемент через CSS', 'Создаёт/удаляет элемент из DOM', 'Дублирует элемент', 'Привязывает событие'], 'correct_answer' => 1, 'explanation' => 'v-if условно рендерит элемент — создаёт или удаляет из DOM.', 'xp' => 10],
                    ['question' => 'Какой правильный синтаксис для v-for с key?', 'type' => 'single', 'options' => ['v-for="item in items"', 'v-for="item in items" :key="item.id"', 'v-for="(item, index) in items"', 'v-for="item of items" :id="item.id"'], 'correct_answer' => 1, 'explanation' => ':key обязателен для v-for и должен быть уникальным.', 'xp' => 10],
                    ['question' => 'Что такое ref в Vue 3?', 'type' => 'single', 'options' => ['HTML-ссылка', 'Реактивная ссылка на значение', 'CSS-селектор', 'Метод жизненного цикла'], 'correct_answer' => 1, 'explanation' => 'ref создаёт реактивную ссылку, к которой обращаются через .value.', 'xp' => 10],
                    ['question' => 'Как обращаться к ref в <script>?', 'type' => 'single', 'options' => ['count', 'count.value', 'ref(count)', 'this.count'], 'correct_answer' => 1, 'explanation' => 'В <script> к ref обращаются через .value.', 'xp' => 10],
                    ['question' => 'Что делает v-model?', 'type' => 'single', 'options' => ['Привязывает атрибут', 'Двусторонняя привязка данных', 'Создаёт переменную', 'Обрабатывает событие'], 'correct_answer' => 1, 'explanation' => 'v-model создаёт двустороннюю привязку между input и данными.', 'xp' => 10],
                    ['question' => 'Какой модификатор предотвращает отправку формы?', 'type' => 'single', 'options' => ['@submit.stop', '@submit.prevent', '@submit.preventdefault', '@submit.self'], 'correct_answer' => 1, 'explanation' => '@submit.prevent вызывает event.preventDefault().', 'xp' => 5],
                    ['question' => 'Что такое computed properties?', 'type' => 'single', 'options' => ['Директивы', 'Кэшированные вычисляемые свойства', 'Методы жизненного цикла', 'Обработчики событий'], 'correct_answer' => 1, 'explanation' => 'computed — это вычисляемые свойства, которые кэшируют результат.', 'xp' => 10],
                ],
            ]),
        ];

        // ═══════════════════════════════════════════════════
        // МОДУЛЬ 2: КОМПОНЕНТЫ И PROPS
        // ═══════════════════════════════════════════════════

        $lessons[] = [
            'title' => '2.1 Создание компонентов: структура и импорт',
            'slug' => 'vue-m2-l1',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Создание компонентов: структура и импорт

## Теоретическая часть

Компоненты — строительные блоки Vue-приложения. Каждый компонент — это изолированный `.vue` файл с собственной логикой, шаблоном и стилями.

### Структура компонента

```vue
<!-- src/components/UserCard.vue -->
<script setup>
import { ref } from 'vue';

// Логика компонента
const isExpanded = ref(false);

function toggle() {
    isExpanded.value = !isExpanded.value;
}
</script>

<template>
    <!-- Шаблон -->
    <div class="user-card" @click="toggle">
        <h3>{{ name }}</h3>
        <p v-if="isExpanded">{{ bio }}</p>
    </div>
</template>

<style scoped>
/* Стили — scoped означает "только для этого компонента" */
.user-card {
    border: 1px solid #ddd;
    padding: 16px;
    border-radius: 8px;
    cursor: pointer;
}

.user-card:hover {
    border-color: #42b883;
}
</style>
```

### Импорт и использование компонентов

```vue
<!-- src/App.vue -->
<script setup>
import UserCard from './components/UserCard.vue';
import TodoList from './components/TodoList.vue';
import HeaderNav from './components/HeaderNav.vue';
</script>

<template>
    <HeaderNav />
    <main>
        <UserCard />
        <TodoList />
    </main>
</template>
```

> В `<script setup>` компоненты импортируются и автоматически регистрируются — никакой ручной регистрация не нужна.

### Props — передача данных в компонент

```vue
<!-- src/components/UserCard.vue -->
<script setup>
// Определение props
const props = defineProps({
    name: {
        type: String,
        required: true
    },
    age: {
        type: Number,
        default: 0
    },
    role: {
        type: String,
        default: 'user',
        validator: (value) => ['user', 'admin', 'moderator'].includes(value)
    },
    isActive: {
        type: Boolean,
        default: false
    },
    avatar: {
        type: String,
        default: '/default-avatar.png'
    }
});

// Доступ к props в script
console.log(props.name);
console.log(props.role);
</script>

<template>
    <div class="user-card">
        <img :src="avatar" :alt="name" class="avatar">
        <h3>{{ name }}</h3>
        <p>Возраст: {{ age }}</p>
        <span class="badge">{{ role }}</span>
        <span v-if="isActive" class="status online">● Онлайн</span>
    </div>
</template>
```

### Использование компонента с props

```vue
<!-- src/App.vue -->
<script setup>
import UserCard from './components/UserCard.vue';
</script>

<template>
    <UserCard
        name="Иван Петров"
        :age="25"
        role="admin"
        :is-active="true"
        avatar="/avatars/ivan.jpg"
    />

    <!-- Все props сразу ( объектом ) -->
    <UserCard v-bind="userObject" />

    <!-- Динамические props -->
    <UserCard
        v-for="user in users"
        :key="user.id"
        v-bind="user"
    />
</template>
```

### Emit — отправка событий от ребёнка к родителю

```vue
<!-- src/components/Counter.vue -->
<script setup>
import { ref } from 'vue';

const emit = defineEmits(['update', 'reset']);
const count = ref(0);

function increment() {
    count.value++;
    emit('update', count.value);  // отправляем событие с данными
}

function reset() {
    count.value = 0;
    emit('reset');  // отправляем событие без данных
}
</script>

<template>
    <div class="counter">
        <p>Счётчик: {{ count }}</p>
        <button @click="increment">+1</button>
        <button @click="reset">Сброс</button>
    </div>
</template>
```

```vue
<!-- src/App.vue -->
<script setup>
import Counter from './components/Counter.vue';
import { ref } from 'vue';

const totalCount = ref(0);
const log = ref([]);

function handleUpdate(value) {
    totalCount.value = value;
    log.value.push(`Обновлён: ${value}`);
}

function handleReset() {
    totalCount.value = 0;
    log.value.push('Сброшен');
}
</script>

<template>
    <Counter @update="handleUpdate" @reset="handleReset" />
    <p>Всего: {{ totalCount }}</p>
</template>
```

### v-model на компонентах

```vue
<!-- src/components/CustomInput.vue -->
<script setup>
const props = defineProps({
    modelValue: String,
    label: String
});

const emit = defineEmits(['update:modelValue']);

function onInput(event) {
    emit('update:modelValue', event.target.value);
}
</script>

<template>
    <div class="custom-input">
        <label>{{ label }}</label>
        <input :value="modelValue" @input="onInput">
    </div>
</template>
```

```vue
<!-- src/App.vue -->
<script setup>
import CustomInput from './components/CustomInput.vue';
import { ref } from 'vue';

const name = ref('');
const email = ref('');
</script>

<template>
    <!-- v-model работает с компонентами! -->
    <CustomInput v-model="name" label="Имя" />
    <CustomInput v-model="email" label="Email" />

    <p>Имя: {{ name }}, Email: {{ email }}</p>
</template>
```

### Provide / Inject — передача данных глубоко

```vue
<!-- src/App.vue (предок) -->
<script setup>
import { provide, ref } from 'vue';

const theme = ref('dark');
const user = ref({ name: 'Иван', role: 'admin' });

// Передаём данные всем потомкам
provide('theme', theme);
provide('user', user);
provide('updateTheme', (newTheme) => {
    theme.value = newTheme;
});
</script>
```

```vue
<!-- src/components/DeepChild.vue (потомок) -->
<script setup>
import { inject } from 'vue';

// Получаем данные — без prop drilling!
const theme = inject('theme');
const user = inject('user');
const updateTheme = inject('updateTheme');
</script>

<template>
    <div :class="theme">
        <p>Тема: {{ theme }}</p>
        <p>Пользователь: {{ user.name }}</p>
        <button @click="updateTheme('light')">Светлая тема</button>
    </div>
</template>
```

## Практические задания

1. Создайте компонент `Button` с props: `label`, `variant` (primary/secondary/danger), `disabled`
2. Создайте `UserList`, который принимает массив пользователей и рендерит `UserCard` для каждого
3. Реализуйте `CustomInput` с v-model поддержкой и валидацией
4. Создайте `Modal` компонент с emit-событиями `open` и `close`

## Резюме

- Компоненты — изолированные `.vue` файлы с script, template, style
- `defineProps()` — определение входных данных
- `defineEmits()` — отправка событий родителю
- `v-model` работает с компонентами через `modelValue` + `update:modelValue`
- `provide/inject` — передача данных глубоко без prop drilling
- `scoped` стили — изолированы от других компонентов
CONTENT
        ];

        // ═══════════════════════════════════════════════════
        // УРОК 2.2
        // ═══════════════════════════════════════════════════

        $lessons[] = [
            'title' => '2.2 Слоты (Slots): именованные и scoped',
            'slug' => 'vue-m2-l2',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Слоты (Slots): именованные и scoped

## Теоретическая часть

**Слоты (Slots)** позволяют родительскому компоненту вставлять произвольный контент в определённые места шаблона дочернего компонента. Это мощный механизм композиции UI.

### Дефолтный слот

```vue
<!-- src/components/Card.vue -->
<script setup>
defineProps({
    title: String
});
</script>

<template>
    <div class="card">
        <div class="card-header">
            <h3>{{ title }}</h3>
        </div>
        <div class="card-body">
            <!-- Сюда вставится контент родителя -->
            <slot></slot>
        </div>
    </div>
</template>

<style scoped>
.card { border: 1px solid #ddd; border-radius: 8px; overflow: hidden; }
.card-header { padding: 16px; background: #f5f5f5; font-weight: bold; }
.card-body { padding: 16px; }
</style>
```

```vue
<!-- Использование -->
<script setup>
import Card from './components/Card.vue';
</script>

<template>
    <Card title="Мой заголовок">
        <!-- Этот контент попадёт в <slot> -->
        <p>Это содержимое карточки</p>
        <button>Действие</button>
    </Card>
</template>
```

### Fallback-контент (значение по умолчанию)

```vue
<!-- src/components/Button.vue -->
<template>
    <button class="btn">
        <slot>Нажми меня</slot>  <!-- fallback, если слот пуст -->
    </button>
</template>

<!-- Использование -->
<Button>Отправить</Button>     <!-- "Отправить" -->
<Button></Button>               <!-- "Нажми меня" -->
```

### Именованные слоты

```vue
<!-- src/components/Layout.vue -->
<template>
    <div class="layout">
        <header class="header">
            <slot name="header"></slot>
        </header>

        <aside class="sidebar">
            <slot name="sidebar">
                <!-- Fallback для сайдбара -->
                <p>Сайдбар по умолчанию</p>
            </slot>
        </aside>

        <main class="content">
            <slot></slot>  <!-- дефолтный слот -->
        </main>

        <footer class="footer">
            <slot name="footer"></slot>
        </footer>
    </div>
</template>
```

```vue
<!-- src/App.vue -->
<script setup>
import Layout from './components/Layout.vue';
</script>

<template>
    <Layout>
        <template #header>
            <nav>Меню навигации</nav>
        </template>

        <template #sidebar>
            <ul>
                <li>Пункт 1</li>
                <li>Пункт 2</li>
            </ul>
        </template>

        <!-- Дефолтный слот -->
        <article>
            <h1>Основной контент</h1>
            <p>Текст статьи...</p>
        </article>

        <template #footer>
            <p>© 2026 DevAcademy</p>
        </template>
    </Layout>
</template>
```

### Scoped slots — передача данных из ребёнка в слот

```vue
<!-- src/components/DataTable.vue -->
<script setup>
import { ref } from 'vue';

const props = defineProps({
    columns: Array,
    rows: Array
});

const sortField = ref(null);
const sortDirection = ref('asc');

function sort(field) {
    if (sortField.value === field) {
        sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortField.value = field;
        sortDirection.value = 'asc';
    }
}

const sortedRows = computed(() => {
    if (!sortField.value) return props.rows;
    return [...props.rows].sort((a, b) => {
        const modifier = sortDirection.value === 'asc' ? 1 : -1;
        return a[sortField.value] > b[sortField.value] ? modifier : -modifier;
    });
});
</script>

<template>
    <table>
        <thead>
            <tr>
                <th v-for="col in columns" :key="col.field" @click="sort(col.field)">
                    {{ col.label }}
                    <span v-if="sortField === col.field">
                        {{ sortDirection === 'asc' ? '↑' : '↓' }}
                    </span>
                </th>
            </tr>
        </thead>
        <tbody>
            <!-- Scoped slot: передаём данные каждого ряда в родитель -->
            <tr v-for="(row, index) in sortedRows" :key="index">
                <slot name="row" :row="row" :index="index" :columns="columns">
                    <!-- Fallback: рендерим по умолчанию -->
                    <td v-for="col in columns" :key="col.field">
                        {{ row[col.field] }}
                    </td>
                </slot>
            </tr>
        </tbody>
    </table>
</template>
```

```vue
<!-- Использование с scoped slot -->
<script setup>
import DataTable from './components/DataTable.vue';

const columns = [
    { field: 'name', label: 'Имя' },
    { field: 'email', label: 'Email' },
    { field: 'role', label: 'Роль' }
];

const users = [
    { id: 1, name: 'Иван', email: 'ivan@mail.com', role: 'admin' },
    { id: 2, name: 'Мария', email: 'maria@mail.com', role: 'user' }
];
</script>

<template>
    <DataTable :columns="columns" :rows="users">
        <template #row="{ row, index }">
            <td>{{ index + 1 }}</td>
            <td><strong>{{ row.name }}</strong></td>
            <td>{{ row.email }}</td>
            <td>
                <span :class="row.role">{{ row.role }}</span>
            </td>
        </template>
    </DataTable>
</template>
```

### Динамические слоты

```vue
<!-- Динамическое имя слота -->
<template>
    <component>
        <template #[slotName]="slotProps">
            <!-- slotName — реактивная переменная -->
            {{ slotProps }}
        </template>
    </component>
</template>
```

### Практические задания

1. Создайте компонент `Tabs` с именованными слотами для каждой вкладки
2. Реализуйте `List` компонент со scoped slot для кастомного рендера элементов
3. Создайте `Modal` компонент с именованными слотами: header, body, footer

## Резюме

- `<slot>` — дефолтный слот для вставки контента
- `<slot name="name">` — именованные слоты для разных областей
- `<template #name>` — синтаксис заполнения именованных слотов
- Scoped slots: `<slot :item="item">` — передача данных из ребёнка
- Fallback-контент — значение по умолчанию для пустого слота
CONTENT
        ];

        // ═══════════════════════════════════════════════════
        // МОДУЛЬ 3: COMPUTED, WATCH, ЦИКЛ ЖИЗНИ
        // ═══════════════════════════════════════════════════

        $lessons[] = [
            'title' => '3.1 Computed и Watch в глубину',
            'slug' => 'vue-m3-l1',
            'type' => 'text',
            'sort_order' => 6,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Computed и Watch в глубину

## Теоретическая часть

### Computed — кэшированные вычисления

`computed` — это производные данные, которые пересчитываются только когда меняются зависимости. Результат кэшируется.

```vue
<script setup>
import { ref, computed } from 'vue';

const products = ref([
    { name: 'Ноутбук', price: 1200, inStock: true },
    { name: 'Мышь', price: 25, inStock: true },
    { name: 'Клавиатура', price: 80, inStock: false },
    { name: 'Монитор', price: 500, inStock: true },
]);

const discount = ref(10);
const searchQuery = ref('');
const onlyInStock = ref(false);

// Простой computed
const totalProducts = computed(() => products.value.length);

// Фильтрация + поиск
const filteredProducts = computed(() => {
    return products.value.filter(product => {
        const matchesSearch = product.name
            .toLowerCase()
            .includes(searchQuery.value.toLowerCase());
        const matchesStock = !onlyInStock.value || product.inStock;
        return matchesSearch && matchesStock;
    });
});

// Вычисление с преобразованием
const productsTotal = computed(() => {
    const subtotal = filteredProducts.value.reduce(
        (sum, p) => sum + p.price, 0
    );
    const discountAmount = subtotal * (discount.value / 100);
    return {
        subtotal,
        discount: discountAmount,
        total: subtotal - discountAmount
    };
});

// Computed с геттером и сеттером
const discountInput = computed({
    get: () => discount.value,
    set: (val) => {
        discount.value = Math.min(100, Math.max(0, val));
    }
});
</script>

<template>
    <input v-model="searchQuery" placeholder="Поиск товаров...">
    <label>
        <input type="checkbox" v-model="onlyInStock">
        Только в наличии
    </label>

    <p>Найдено: {{ filteredProducts.length }} из {{ totalProducts }}</p>

    <ul>
        <li v-for="product in filteredProducts" :key="product.name">
            {{ product.name }} — {{ product.price }} ₽
            <span v-if="!product.inStock">(нет в наличии)</span>
        </li>
    </ul>

    <div class="summary">
        <p>Подытог: {{ productsTotal.subtotal }} ₽</p>
        <p>Скидка: {{ productsTotal.discount }} ₽</p>
        <p><strong>Итого: {{ productsTotal.total }} ₽</strong></p>
    </div>

    <label>
        Скидка: <input type="number" v-model.number="discountInput">%
    </label>
</template>
```

### Watch — отслеживание с побочными эффектами

```vue
<script setup>
import { ref, watch, watchEffect } from 'vue';

const query = ref('');
const results = ref([]);
const loading = ref(false);
const page = ref(1);

// watch с конкретным источником
watch(query, async (newVal, oldVal) => {
    console.log(`Поиск: "${oldVal}" → "${newVal}"`);
    page.value = 1;  // сброс страницы при новом запросе
    await fetchResults();
});

// watch с несколькими источниками
watch([query, page], async ([newQuery, newPage], [oldQuery, oldPage]) => {
    console.log(`Страница: ${oldPage} → ${newPage}`);
    await fetchResults();
});

// watch с опциями
watch(query, callback, {
    immediate: false,   // не вызывать сразу
    deep: false,        // не отслеживать глубоко
    flush: 'post'       // вызывать после обновления DOM
});

// watchEffect — автоотслеживание зависимостей
watchEffect(async () => {
    // Автоматически перезапустится при изменении query ИЛИ page
    loading.value = true;
    try {
        const res = await fetch(`/api/search?q=${query.value}&page=${page.value}`);
        results.value = await res.json();
    } finally {
        loading.value = false;
    }
});

async function fetchResults() {
    loading.value = true;
    try {
        const res = await fetch(`/api/search?q=${query.value}&page=${page.value}`);
        results.value = await res.json();
    } finally {
        loading.value = false;
    }
}
</script>

<template>
    <input v-model="query" placeholder="Поиск...">
    <div v-if="loading">Загрузка...</div>
    <ul>
        <li v-for="item in results" :key="item.id">{{ item.title }}</li>
    </ul>
    <button @click="page++">Следующая страница</button>
</template>
```

### watch vs watchEffect

| Критерий | watch | watchEffect |
|----------|-------|-------------|
| Источник | Явный | Автоматический |
| Старое значение | Доступно | Недоступно |
| Immediate | Опция | Не нужно |
| Deep | Опция | Автоматически |
| Когда использовать | Нужно старое значение, ленивый вызов | Простые побочные эффекты |

### Жизненный цикл компонента

```vue
<script setup>
import {
    ref,
    onBeforeMount,
    onMounted,
    onBeforeUpdate,
    onUpdated,
    onBeforeUnmount,
    onUnmounted
} from 'vue';

const data = ref(null);

// beforeCreate / created — не нужны в <script setup> (setup и есть created)
console.log('Компонент создаётся');

onBeforeMount(() => {
    console.log('Перед монтированием в DOM');
});

onMounted(() => {
    console.log('Компонент смонтирован');
    // Здесь безопасно обращаться к DOM
    // Здесь делайте fetch, подписки, таймеры
    fetchData();
});

onBeforeUpdate(() => {
    console.log('Перед обновлением DOM');
});

onUpdated(() => {
    console.log('DOM обновлён');
});

onBeforeUnmount(() => {
    console.log('Перед удалением из DOM');
    // Здесь отписывайтесь от событий, очищайте таймеры
});

onUnmounted(() => {
    console.log('Компонент удалён');
});

async function fetchData() {
    const res = await fetch('/api/data');
    data.value = await res.json();
}
</script>
```

### Порядок жизненного цикла

```
setup()                          ← вызывается первым
  └→ onBeforeMount()             ← перед вставкой в DOM
       └→ onMounted()            ← DOM доступен, fetch, таймеры
            └→ onBeforeUpdate()  ← перед ре-рендером
                 └→ onUpdated()  ← DOM обновлён
                      └→ onBeforeUnmount() ← перед удалением
                           └→ onUnmounted() ← очистка
```

## Практические задания

1. Создайте интернет-магазин с фильтрацией товаров (по цене, наличию, поиску) через computed
2. Реализуйте debounced поиск с watch и AbortController
3. Создайте компонент с таймером, который очищается в onUnmounted
4. Добавьте логирование жизненного цикла в компонент и понаблюдайте за порядком вызова

## Резюме

- `computed` кэширует вычисления и пересчитывает при изменении зависимостей
- `watch` отслеживает конкретный источник и даёт старое/новое значение
- `watchEffect` автоматически отслеживает зависимости
- Жизненный цикл: setup → onBeforeMount → mounted → onUpdated → onUnmounted
- Очищайте таймеры и подписки в onUnmounted
CONTENT
        ];

        // ═══════════════════════════════════════════════════
        // ТЕСТ 2: КОМПОНЕНТЫ И REACTIVITY
        // ═══════════════════════════════════════════════════

        $lessons[] = [
            'title' => '📝 Тест: Компоненты и реактивность',
            'slug' => 'quiz-vue-m2',
            'type' => 'quiz',
            'sort_order' => 7,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Компоненты и реактивность',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Как определить props в <script setup>?', 'type' => 'single', 'options' => ['this.props', 'defineProps()', 'props()', 'useProps()'], 'correct_answer' => 1, 'explanation' => 'defineProps() — компиляторная宏 для определения входных данных.', 'xp' => 5],
                    ['question' => 'Как отправить событие от ребёнка к родителю?', 'type' => 'single', 'options' => ['defineProps()', 'defineEmits()', '$emit()', 'this.$parent'], 'correct_answer' => 1, 'explanation' => 'defineEmits() возвращает функцию emit для отправки событий.', 'xp' => 10],
                    ['question' => 'Что такое scoped slot?', 'type' => 'single', 'options' => ['Стиль для слота', 'Слот с передачей данных', 'Именованный слот', 'Закрытый слот'], 'correct_answer' => 1, 'explanation' => 'Scoped slot позволяет передавать данные из дочернего компонента в слот.', 'xp' => 10],
                    ['question' => 'Когда вызывается onMounted()?', 'type' => 'single', 'options' => ['До вставки в DOM', 'После вставки в DOM', 'При каждом рендере', 'При удалении компонента'], 'correct_answer' => 1, 'explanation' => 'onMounted вызывается после того, как компонент вставлен в DOM.', 'xp' => 10],
                    ['question' => 'Что нужно очистить в onBeforeUnmount?', 'type' => 'single', 'options' => ['Props', 'Таймеры, подписки, слушатели событий', 'Computed свойства', 'Шаблон'], 'correct_answer' => 1, 'explanation' => 'Таймеры и подписки должны быть очищены для предотвращения утечек памяти.', 'xp' => 10],
                    ['question' => 'Чем watch отличается от watchEffect?', 'type' => 'single', 'options' => ['Ничем', 'watch даёт старое значение, watchEffect — нет', 'watchEffect быстрее', 'watch не работает с async'], 'correct_answer' => 1, 'explanation' => 'watch предоставляет старое и новое значение, watchEffect — нет.', 'xp' => 10],
                    ['question' => 'Как работает v-model на компоненте?', 'type' => 'single', 'options' => ['Через props + emit', 'Через provide/inject', 'Через ref', 'Через reactive'], 'correct_answer' => 0, 'explanation' => 'v-model = :modelValue + @update:modelValue.', 'xp' => 10],
                    ['question' => 'Что такое provide/inject?', 'type' => 'single', 'options' => ['Props для вложенных компонентов', 'Глобальная передача данных без prop drilling', 'Способ создания стора', 'Метод жизненного цикла'], 'correct_answer' => 1, 'explanation' => 'provide/inject позволяет передавать данные глубоко в дерево компонентов.', 'xp' => 10],
                    ['question' => 'Когда вызывается onUpdated()?', 'type' => 'single', 'options' => ['До обновления DOM', 'После обновления DOM', 'При монтировании', 'При создании'], 'correct_answer' => 1, 'explanation' => 'onUpdated вызывается после обновления DOM.', 'xp' => 5],
                    ['question' => 'Что делает <slot> с fallback-контентом?', 'type' => 'single', 'options' => ['Всегда показывает fallback', 'Показывает fallback если слот пуст', 'Скрывает fallback', 'Клонирует fallback'], 'correct_answer' => 1, 'explanation' => 'Fallback-контент показывается только если родитель не передал контент в слот.', 'xp' => 5],
                ],
            ]),
        ];

        // ═══════════════════════════════════════════════════
        // МОДУЛЬ 4: ФОРМЫ И ОБРАБОТКА СОБЫТИЙ
        // ═══════════════════════════════════════════════════

        $lessons[] = [
            'title' => '4.1 Формы: v-model и валидация',
            'slug' => 'vue-m4-l1',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Формы: v-model и валидация

## Теоретическая часть

Vue simplifies работу с формами через `v-model`, который создаёт двустороннюю привязку данных.

### Текстовые поля

```vue
<script setup>
import { ref, computed } from 'vue';

const text = ref('');
const password = ref('');
const bio = ref('');

const isFormValid = computed(() =>
    text.value.length >= 3 &&
    password.value.length >= 8
);
</script>

<template>
    <form @submit.prevent="handleSubmit">
        <div>
            <label>Имя (мин. 3 символа)</label>
            <input
                v-model.trim="text"
                type="text"
                placeholder="Введите имя"
                :class="{ error: text.length > 0 && text.length < 3 }"
            >
            <span v-if="text.length > 0 && text.length < 3" class="error-text">
                Минимум 3 символа
            </span>
        </div>

        <div>
            <label>Пароль (мин. 8 символов)</label>
            <input
                v-model="password"
                type="password"
                placeholder="Введите пароль"
            >
        </div>

        <div>
            <label>О себе</label>
            <textarea v-model.trim="bio" rows="4" placeholder="Расскажите о себе..."></textarea>
            <small>{{ bio.length }}/500</small>
        </div>

        <button type="submit" :disabled="!isFormValid">
            Отправить
        </button>
    </form>
</template>
```

### Числовые и булевы поля

```vue
<script setup>
import { ref } from 'vue';

const age = ref(18);
const agree = ref(false);
const rating = ref(3);
const price = ref(99.99);
</script>

<template>
    <form>
        <!-- v-model.number — автоматически конвертирует в число -->
        <input v-model.number="age" type="number" min="0" max="120">

        <!-- v-model для checkbox — булево значение -->
        <label>
            <input v-model="agree" type="checkbox">
            Я согласен с условиями
        </label>

        <!-- checkbox с массивом -->
        <div>
            <p>Интересы:</p>
            <label><input type="checkbox" v-model="interests" value="coding"> Кодинг</label>
            <label><input type="checkbox" v-model="interests" value="design"> Дизайн</label>
            <label><input type="checkbox" v-model="interests" value="music"> Музыка</label>
        </div>

        <!-- radio -->
        <div>
            <p>Рейтинг:</p>
            <label v-for="n in 5" :key="n">
                <input type="radio" v-model="rating" :value="n">
                {{ n }} ⭐
            </label>
        </div>

        <!-- select -->
        <select v-model="selectedCity">
            <option disabled value="">Выберите город</option>
            <option>Баку</option>
            <option>Москва</option>
            <option>Стамбул</option>
        </select>

        <!-- select с multiple -->
        <select v-model="selectedSkills" multiple>
            <option>JavaScript</option>
            <option>Vue.js</option>
            <option>React</option>
            <option>Python</option>
        </select>
    </form>
</template>
```

### Модификаторы v-model

```vue
<template>
    <!-- .trim — убирает пробелы по краям -->
    <input v-model.trim="name">

    <!-- .number — конвертирует в число -->
    <input v-model.number="age" type="number">

    <!-- .lazy — обновляет значение на change вместо input -->
    <input v-model.lazy="query">

    <!-- .prevent — предотвращает отправку формы -->
    <form @submit.prevent="onSubmit">
        <input v-model="email" type="email">
        <button type="submit">Отправить</button>
    </form>
</template>
```

### Валидация формы

```vue
<script setup>
import { ref, computed } from 'vue';

const form = ref({
    name: '',
    email: '',
    password: '',
    confirmPassword: '',
    age: null
});

const errors = ref({});

function validate() {
    errors.value = {};

    if (!form.value.name || form.value.name.length < 2) {
        errors.value.name = 'Имя должно быть не менее 2 символов';
    }

    if (!form.value.email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.value.email)) {
        errors.value.email = 'Введите корректный email';
    }

    if (!form.value.password || form.value.password.length < 8) {
        errors.value.password = 'Пароль должен быть не менее 8 символов';
    }

    if (form.value.password !== form.value.confirmPassword) {
        errors.value.confirmPassword = 'Пароли не совпадают';
    }

    if (!form.value.age || form.value.age < 18) {
        errors.value.age = 'Возраст должен быть от 18';
    }

    return Object.keys(errors.value).length === 0;
}

function handleSubmit() {
    if (validate()) {
        console.log('Форма валидна:', form.value);
        // отправка на сервер
    }
}
</script>

<template>
    <form @submit.prevent="handleSubmit">
        <div :class="{ 'has-error': errors.name }">
            <label>Имя</label>
            <input v-model="form.name" type="text">
            <span v-if="errors.name" class="error">{{ errors.name }}</span>
        </div>

        <div :class="{ 'has-error': errors.email }">
            <label>Email</label>
            <input v-model="form.email" type="email">
            <span v-if="errors.email" class="error">{{ errors.email }}</span>
        </div>

        <div :class="{ 'has-error': errors.password }">
            <label>Пароль</label>
            <input v-model="form.password" type="password">
            <span v-if="errors.password" class="error">{{ errors.password }}</span>
        </div>

        <div :class="{ 'has-error': errors.confirmPassword }">
            <label>Подтвердите пароль</label>
            <input v-model="form.confirmPassword" type="password">
            <span v-if="errors.confirmPassword" class="error">{{ errors.confirmPassword }}</span>
        </div>

        <div :class="{ 'has-error': errors.age }">
            <label>Возраст</label>
            <input v-model.number="form.age" type="number" min="18">
            <span v-if="errors.age" class="error">{{ errors.age }}</span>
        </div>

        <button type="submit">Зарегистрироваться</button>
    </form>
</template>
```

## Практические задания

1. Создайте форму регистрации с валидацией в реальном времени
2. Реализуйте форму создания поста с динамическим добавлением тегов
3. Создайте компонент формы с поддержкой вложенности (группы полей)

## Резюме

- `v-model.trim`, `.number`, `.lazy` — модификаторы для不同类型 полей
- `@submit.prevent` — предотвращает перезагрузку страницы
- Реактивная валидация через `computed` или `watch`
- v-model работает с input, textarea, select, checkbox, radio
CONTENT
        ];

        // ═══════════════════════════════════════════════════
        // МОДУЛЬ 5: VUE ROUTER
        // ═══════════════════════════════════════════════════

        $lessons[] = [
            'title' => '5.1 Vue Router: маршрутизация',
            'slug' => 'vue-m5-l1',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Vue Router: маршрутизация

## Теоретическая часть

**Vue Router** — официальный роутер для Vue.js. Позволяет создавать SPA (Single Page Application) с клиентской маршрутизацией без перезагрузки страницы.

### Установка и настройка

```bash
npm install vue-router@4
```

```javascript
// src/router/index.js
import { createRouter, createWebHistory } from 'vue-router';
import HomeView from '../views/HomeView.vue';
import AboutView from '../views/AboutView.vue';

const routes = [
    {
        path: '/',
        name: 'home',
        component: HomeView
    },
    {
        path: '/about',
        name: 'about',
        component: () => import('../views/AboutView.vue')  // lazy loading
    },
    {
        path: '/users/:id',
        name: 'user',
        component: () => import('../views/UserView.vue'),
        props: true  // передаёт :id как prop
    },
    {
        path: '/:pathMatch(.*)*',  // 404
        name: 'not-found',
        component: () => import('../views/NotFound.vue')
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior(to, from, savedPosition) {
        if (savedPosition) return savedPosition;
        return { top: 0 };
    }
});

export default router;
```

```javascript
// src/main.js
import { createApp } from 'vue';
import App from './App.vue';
import router from './router';

createApp(App).use(router).mount('#app');
```

### Использование в компонентах

```vue
<!-- src/App.vue -->
<script setup>
import { RouterView, RouterLink } from 'vue-router';
</script>

<template>
    <nav>
        <RouterLink to="/" active-class="active">Главная</RouterLink>
        <RouterLink to="/about" active-class="active">О нас</RouterLink>
        <RouterLink :to="{ name: 'user', params: { id: 1 } }">
            Профиль
        </RouterLink>
    </nav>

    <!-- Сюда рендерится текущий маршрут -->
    <RouterView />
</template>

<style>
 RouterLink-active { font-weight: bold; color: #42b883; }
</style>
```

### Динамические маршруты

```vue
<!-- src/views/UserView.vue -->
<script setup>
import { useRoute, useRouter } from 'vue-router';
import { ref, onMounted } from 'vue';

const props = defineProps({
    id: String  // при router.params = true
});

const route = useRoute();
const router = useRouter();

const user = ref(null);

onMounted(async () => {
    // Доступ к параметрам
    console.log(route.params.id);     // ID из URL
    console.log(route.query.search);  // ?search=...
    console.log(route.hash);          // #section

    const res = await fetch(`/api/users/${route.params.id}`);
    user.value = await res.json();
});

function goToProfile(userId) {
    router.push({ name: 'user', params: { id: userId } });
}

function goBack() {
    router.back();
}
</script>

<template>
    <div v-if="user">
        <h1>{{ user.name }}</h1>
        <p>Email: {{ user.email }}</p>
    </div>
    <button @click="goBack">Назад</button>
</template>
```

### Вложенные маршруты

```javascript
const routes = [
    {
        path: '/dashboard',
        component: DashboardLayout,
        children: [
            {
                path: '',           // /dashboard
                name: 'dashboard',
                component: DashboardHome
            },
            {
                path: 'profile',   // /dashboard/profile
                name: 'dashboard-profile',
                component: DashboardProfile
            },
            {
                path: 'settings',  // /dashboard/settings
                name: 'dashboard-settings',
                component: DashboardSettings
            }
        ]
    }
];
```

```vue
<!-- DashboardLayout.vue -->
<template>
    <div class="dashboard">
        <aside>
            <RouterLink to="/dashboard">Главная</RouterLink>
            <RouterLink to="/dashboard/profile">Профиль</RouterLink>
            <RouterLink to="/dashboard/settings">Настройки</RouterLink>
        </aside>
        <main>
            <RouterView />  <!-- Дочерний маршрут -->
        </main>
    </div>
</template>
```

### Навигационные guards

```javascript
// src/router/index.js
import { createRouter, createWebHistory } from 'vue-router';

const routes = [...];

const router = createRouter({
    history: createWebHistory(),
    routes
});

// Глобальный guard — перед каждой навигацией
router.beforeEach((to, from) => {
    const isAuthenticated = localStorage.getItem('token');

    if (to.meta.requiresAuth && !isAuthenticated) {
        return { name: 'login', query: { redirect: to.fullPath } };
    }

    if (to.meta.guest && isAuthenticated) {
        return { name: 'dashboard' };
    }
});

export default router;
```

```javascript
// В маршруте
{
    path: '/dashboard',
    name: 'dashboard',
    component: Dashboard,
    meta: { requiresAuth: true }  // мета-данные
},
{
    path: '/login',
    name: 'login',
    component: Login,
    meta: { guest: true }
}
```

### Программная навигация

```vue
<script setup>
import { useRouter } from 'vue-router';

const router = useRouter();

function navigate() {
    // Простой переход
    router.push('/about');

    // С именем
    router.push({ name: 'user', params: { id: 42 } });

    // С query-параметрами
    router.push({ path: '/search', query: { q: 'vue' } });

    // Замена текущего маршрута (без записи в историю)
    router.replace('/login');

    // Назад
    router.back();
}
</script>
```

## Практические задания

1. Создайте многостраничное приложение: Home, About, Users (с динамическими ID), 404
2. Реализуйте защищённые маршруты с проверкой авторизации
3. Создайте вложенные маршруты для дашборда
4. Добавьте breadcrumbs, используя meta-данные маршрутов

## Резюме

- `createRouter()` + `createWebHistory()` для настройки
- `<RouterLink>` и `<RouterView>` для навигации и рендеринга
- `:id` — динамические параметры, `props: true` — как пропсы
- `router.beforeEach()` — навигационные guards
- Lazy loading: `() => import('./View.vue')` для оптимизации
CONTENT
        ];

        // ═══════════════════════════════════════════════════
        // МОДУЛЬ 6: PINIA — УПРАВЛЕНИЕ СОСТОЯНИЕМ
        // ═══════════════════════════════════════════════════

        $lessons[] = [
            'title' => '6.1 Pinia: управление состоянием',
            'slug' => 'vue-m6-l1',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Pinia: управление состоянием

## Теоретическая часть

**Pinia** — официальная библиотека управления состоянием для Vue 3. Заменила Vuex, став проще, типобезопаснее и modularнее.

### Установка

```bash
npm install pinia
```

```javascript
// src/main.js
import { createApp } from 'vue';
import { createPinia } from 'pinia';
import App from './App.vue';

const app = createApp(App);
app.use(createPinia());
app.mount('#app');
```

### Создание стора

```javascript
// src/stores/counter.js
import { defineStore } from 'pinia';

export const useCounterStore = defineStore('counter', {
    // Состояние (аналог data в компоненте)
    state: () => ({
        count: 0,
        name: 'Счётчик'
    }),

    // Вычисляемые свойства (аналог computed)
    getters: {
        doubleCount: (state) => state.count * 2,
        displayName: (state) => `${state.name}: ${state.count}`,
        isPositive: (state) => state.count > 0,
    },

    // Действия (аналог methods)
    actions: {
        increment() {
            this.count++;
        },
        decrement() {
            this.count--;
        },
        reset() {
            this.count = 0;
        },
        async fetchCount() {
            const res = await fetch('/api/count');
            this.count = await res.json();
        }
    }
});
```

### Использование в компонентах

```vue
<script setup>
import { useCounterStore } from '@/stores/counter';
import { storeToRefs } from 'pinia';

const counterStore = useCounterStore();

// ✅ storeToRefs — сохраняет реактивность для state и getters
const { count, doubleCount, name } = storeToRefs(counterStore);

// ✅ Деструктуризация actions (не нужна реактивность)
const { increment, decrement, reset } = counterStore;
</script>

<template>
    <div>
        <h2>{{ name }}</h2>
        <p>Счётчик: {{ count }}</p>
        <p>Удвоенный: {{ doubleCount }}</p>

        <button @click="increment">+1</button>
        <button @click="decrement">-1</button>
        <button @click="reset">Сброс</button>

        <!-- Прямое изменение (тоже работает) -->
        <button @click="counterStore.count++">+1 (прямое)</button>
    </div>
</template>
```

### Composition API стиль

```javascript
// src/stores/user.js
import { ref, computed } from 'vue';
import { defineStore } from 'pinia';

export const useUserStore = defineStore('user', () => {
    // State
    const user = ref(null);
    const token = ref(localStorage.getItem('token'));

    // Getters
    const isAuthenticated = computed(() => !!token.value);
    const userName = computed(() => user.value?.name || 'Гость');

    // Actions
    async function login(email, password) {
        const res = await fetch('/api/auth/login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password })
        });

        const data = await res.json();
        token.value = data.token;
        user.value = data.user;
        localStorage.setItem('token', data.token);
    }

    async function logout() {
        token.value = null;
        user.value = null;
        localStorage.removeItem('token');
    }

    async function fetchUser() {
        if (!token.value) return;
        const res = await fetch('/api/auth/user', {
            headers: { Authorization: `Bearer ${token.value}` }
        });
        user.value = await res.json();
    }

    return { user, token, isAuthenticated, userName, login, logout, fetchUser };
});
```

### Модульность — раздельные сторы

```javascript
// src/stores/products.js
import { defineStore } from 'pinia';
import { ref, computed } from 'vue';

export const useProductStore = defineStore('products', () => {
    const products = ref([]);
    const loading = ref(false);
    const filters = ref({ search: '', category: 'all' });

    const filteredProducts = computed(() =>
        products.value.filter(p => {
            const matchSearch = p.name.includes(filters.value.search);
            const matchCategory = filters.value.category === 'all' || p.category === filters.value.category;
            return matchSearch && matchCategory;
        })
    );

    async function fetchProducts() {
        loading.value = true;
        try {
            const res = await fetch('/api/products');
            products.value = await res.json();
        } finally {
            loading.value = false;
        }
    }

    async function addToCart(productId) {
        await fetch('/api/cart/add', {
            method: 'POST',
            body: JSON.stringify({ productId })
        });
    }

    return { products, loading, filters, filteredProducts, fetchProducts, addToCart };
});

// src/stores/cart.js
export const useCartStore = defineStore('cart', () => {
    const items = ref([]);

    const total = computed(() =>
        items.value.reduce((sum, item) => sum + item.price * item.quantity, 0)
    );

    const itemCount = computed(() =>
        items.value.reduce((sum, item) => sum + item.quantity, 0)
    );

    function addItem(product, quantity = 1) {
        const existing = items.value.find(i => i.id === product.id);
        if (existing) {
            existing.quantity += quantity;
        } else {
            items.value.push({ ...product, quantity });
        }
    }

    function removeItem(productId) {
        items.value = items.value.filter(i => i.id !== productId);
    }

    function clear() {
        items.value = [];
    }

    return { items, total, itemCount, addItem, removeItem, clear };
});
```

### Связь между сторами

```javascript
// src/stores/order.js
import { defineStore } from 'pinia';
import { useCartStore } from './cart';

export const useOrderStore = defineStore('order', () => {
    async function createOrder() {
        const cart = useCartStore();  // доступ к другому стору

        if (cart.items.length === 0) return;

        const res = await fetch('/api/orders', {
            method: 'POST',
            body: JSON.stringify({
                items: cart.items,
                total: cart.total
            })
        });

        cart.clear();  // очистка корзины после заказа
        return res.json();
    }

    return { createOrder };
});
```

## Практические задания

1. Создайте store для авторизации: login, logout, fetchUser
2. Реализуйте store корзины: addItem, removeItem, total, itemCount
3. Создайте store для списка задач с фильтрацией и сортировкой
4. Свяжите два стора: корзина и оформление заказа

## Резюме

- `defineStore()` создаёт реактивный стор
- `state` — данные, `getters` — вычисления, `actions` — методы
- `storeToRefs()` сохраняет реактивность при деструктуризации
- Pinia поддерживает Composition API стиль
- Сторы модульные и могут ссылаться друг на друга
CONTENT
        ];

        // ═══════════════════════════════════════════════════
        // ТЕСТ 3: ФОРМЫ, ROUTER, PINIA
        // ═══════════════════════════════════════════════════

        $lessons[] = [
            'title' => '📝 Тест: Формы, Router и Pinia',
            'slug' => 'quiz-vue-m4-6',
            'type' => 'quiz',
            'sort_order' => 11,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Формы, Router и Pinia',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что делает v-model.trim?', 'type' => 'single', 'options' => ['Конвертирует в число', 'Убирает пробелы по краям', 'Обновляет на change', 'Валидирует email'], 'correct_answer' => 1, 'explanation' => 'v-model.trim автоматически удаляет пробелы в начале и конце строки.', 'xp' => 5],
                    ['question' => 'Как lazy-load компонент в роутере?', 'type' => 'single', 'options' => ['import Component', '() => import("./Component.vue")', 'lazy(Component)', 'async Component'], 'correct_answer' => 1, 'explanation' => 'Динамический import() создаёт отдельный чанк для маршрута.', 'xp' => 10],
                    ['question' => 'Что такое Pinia?', 'type' => 'single', 'options' => ['Роутер', 'Библиотека управления состоянием', 'UI-библиотека', 'Тестовый фреймворк'], 'correct_answer' => 1, 'explanation' => 'Pinia — официальная библиотека управления состоянием для Vue 3.', 'xp' => 10],
                    ['question' => 'Как получить реактивные данные из Pinia?', 'type' => 'single', 'options' => ['store.state', 'storeToRefs(store)', 'reactive(store)', 'ref(store)'], 'correct_answer' => 1, 'explanation' => 'storeToRefs сохраняет реактивность при деструктуризации.', 'xp' => 10],
                    ['question' => 'Как работает router.beforeEach?', 'type' => 'single', 'options' => ['После навигации', 'До каждой навигации', 'Только при загрузке', 'При ошибке'], 'correct_answer' => 1, 'explanation' => 'beforeEach вызывается перед переходом на каждый маршрут.', 'xp' => 10],
                    ['question' => 'Что такое router.replace?', 'type' => 'single', 'options' => ['Удаляет маршрут', 'Заменяет текущий маршрут без записи в историю', 'Добавляет маршрут', 'Перезагружает страницу'], 'correct_answer' => 1, 'explanation' => 'replace заменяет текущую запись в истории, кнопка "назад" не вернёт.', 'xp' => 10],
                    ['question' => 'Какой стиль стора рекомендуется в Pinia?', 'type' => 'single', 'options' => ['Options API', 'Composition API (setup)', 'Class-based', 'Redux-style'], 'correct_answer' => 1, 'explanation' => 'Composition API стиль более гибкий и лучше поддерживает TypeScript.', 'xp' => 10],
                    ['question' => 'Что делает meta: { requiresAuth: true }?', 'type' => 'single', 'options' => ['Скрывает маршрут', 'Требует авторизации для доступа', 'Кэширует маршрут', '懒加载 маршрут'], 'correct_answer' => 1, 'explanation' => 'meta используется для передачи мета-данных, guard проверяет авторизацию.', 'xp' => 10],
                    ['question' => 'Как предотвратить перезагрузку формы?', 'type' => 'single', 'options' => ['@submit.stop', '@submit.prevent', '@submit.self', '@submit.once'], 'correct_answer' => 1, 'explanation' => '@submit.prevent вызывает event.preventDefault().', 'xp' => 5],
                    ['question' => 'Можно ли ссылаться на другой store внутри Pinia?', 'type' => 'single', 'options' => ['Нет', 'Да, вызвав другой store внутри action', 'Только через props', 'Только через provide/inject'], 'correct_answer' => 1, 'explanation' => 'Внутри action можно вызвать другой store через его composables.', 'xp' => 10],
                ],
            ]),
        ];

        // ═══════════════════════════════════════════════════
        // МОДУЛЬ 7: COMPOSITION API В ГЛУБИНУ
        // ═══════════════════════════════════════════════════

        $lessons[] = [
            'title' => '7.1 Composition API: хуки и composables',
            'slug' => 'vue-m7-l1',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Composition API: хуки и composables

## Теоретическая часть

**Composables** — это функции, использующие Composition API для переиспользования логики между компонентами. Аналог кастомных хуков в React.

### Создание composables

```javascript
// src/composables/useFetch.js
import { ref, watchEffect } from 'vue';

export function useFetch(url) {
    const data = ref(null);
    const error = ref(null);
    const loading = ref(true);

    async function fetchData() {
        loading.value = true;
        error.value = null;

        try {
            const response = await fetch(url.value || url);
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            data.value = await response.json();
        } catch (err) {
            error.value = err.message;
        } finally {
            loading.value = false;
        }
    }

    // Если url — ref, автоматически перезапрашиваем при изменении
    if (typeof url === 'object' && url.value !== undefined) {
        watchEffect(fetchData);
    } else {
        fetchData();
    }

    return { data, error, loading, refetch: fetchData };
}
```

```vue
<!-- Использование -->
<script setup>
import { useFetch } from '@/composables/useFetch';

const { data: users, loading, error } = useFetch('/api/users');
</script>

<template>
    <div v-if="loading">Загрузка...</div>
    <div v-else-if="error">Ошибка: {{ error }}</div>
    <ul v-else>
        <li v-for="user in users" :key="user.id">{{ user.name }}</li>
    </ul>
</template>
```

### useLocalStorage

```javascript
// src/composables/useLocalStorage.js
import { ref, watch } from 'vue';

export function useLocalStorage(key, defaultValue) {
    const stored = localStorage.getItem(key);
    const data = ref(stored ? JSON.parse(stored) : defaultValue);

    watch(data, (newValue) => {
        localStorage.setItem(key, JSON.stringify(newValue));
    }, { deep: true });

    return data;
}
```

```vue
<script setup>
import { useLocalStorage } from '@/composables/useLocalStorage';

// Автоматически сохраняется в localStorage
const theme = useLocalStorage('theme', 'dark');
const user = useLocalStorage('user', null);
</script>
```

### useDebounce

```javascript
// src/composables/useDebounce.js
import { ref, watch } from 'vue';

export function useDebounce(value, delay = 300) {
    const debouncedValue = ref(value.value);

    watch(value, (newVal) => {
        const timer = setTimeout(() => {
            debouncedValue.value = newVal;
        }, delay);

        return () => clearTimeout(timer);
    });

    return debouncedValue;
}
```

```vue
<script setup>
import { ref } from 'vue';
import { useDebounce } from '@/composables/useDebounce';

const searchQuery = ref('');
const debouncedQuery = useDebounce(searchQuery, 500);

// debouncedQuery обновляется через 500мс после последнего ввода
watch(debouncedQuery, async (query) => {
    const res = await fetch(`/api/search?q=${query}`);
    results.value = await res.json();
});
</script>
```

### useMouse — отслеживание позиции мыши

```javascript
// src/composables/useMouse.js
import { ref, onMounted, onUnmounted } from 'vue';

export function useMouse() {
    const x = ref(0);
    const y = ref(0);

    function update(event) {
        x.value = event.pageX;
        y.value = event.pageY;
    }

    onMounted(() => window.addEventListener('mousemove', update));
    onUnmounted(() => window.removeEventListener('mousemove', update));

    return { x, y };
}
```

```vue
<script setup>
import { useMouse } from '@/composables/useMouse';

const { x, y } = useMouse();
</script>

<template>
    <p>Мышь: {{ x }}, {{ y }}</p>
</template>
```

### useCounter

```javascript
// src/composables/useCounter.js
import { ref, computed } from 'vue';

export function useCounter(initialValue = 0, options = {}) {
    const { min = -Infinity, max = Infinity, step = 1 } = options;

    const count = ref(initialValue);
    const isAtMin = computed(() => count.value <= min);
    const isAtMax = computed(() => count.value >= max);

    function increment() {
        if (!isAtMax.value) count.value = Math.min(max, count.value + step);
    }

    function decrement() {
        if (!isAtMin.value) count.value = Math.max(min, count.value - step);
    }

    function reset() {
        count.value = initialValue;
    }

    function set(value) {
        count.value = Math.min(max, Math.max(min, value));
    }

    return { count, isAtMin, isAtMax, increment, decrement, reset, set };
}
```

```vue
<script setup>
import { useCounter } from '@/composables/useCounter';

const { count, increment, decrement, reset } = useCounter(0, { min: 0, max: 10 });
</script>

<template>
    <p>Счётчик: {{ count }}</p>
    <button @click="increment" :disabled="count >= 10">+1</button>
    <button @click="decrement" :disabled="count <= 0">-1</button>
    <button @click="reset">Сброс</button>
</template>
```

### useApi — работа с API

```javascript
// src/composables/useApi.js
import { ref } from 'vue';

export function useApi(baseUrl) {
    const data = ref(null);
    const error = ref(null);
    const loading = ref(false);

    async function get(path = '') {
        loading.value = true;
        error.value = null;
        try {
            const res = await fetch(`${baseUrl}${path}`);
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            data.value = await res.json();
        } catch (err) {
            error.value = err.message;
        } finally {
            loading.value = false;
        }
    }

    async function post(path = '', body = {}) {
        loading.value = true;
        error.value = null;
        try {
            const res = await fetch(`${baseUrl}${path}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(body)
            });
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            data.value = await res.json();
        } catch (err) {
            error.value = err.message;
        } finally {
            loading.value = false;
        }
    }

    return { data, error, loading, get, post };
}
```

```vue
<script setup>
import { onMounted } from 'vue';
import { useApi } from '@/composables/useApi';

const api = useApi('https://jsonplaceholder.typicode.com');

onMounted(() => api.get('/users'));
</script>

<template>
    <div v-if="api.loading.value">Загрузка...</div>
    <div v-else-if="api.error.value">Ошибка: {{ api.error.value }}</div>
    <ul v-else>
        <li v-for="user in api.data.value" :key="user.id">{{ user.name }}</li>
    </ul>
</template>
```

## Практические задания

1. Создайте `useLocalStorage` для автосохранения формы
2. Реализуйте `useDebounce` для поиска с задержкой
3. Создайте `usePagination` с управлением страницами
4. Создайте `useClickOutside` для закрытия выпадающих списков

## Резюме

- Composables — функции для переиспользования логики
- Именуются с префиксом `use`
- Могут использовать любые хуки жизненного цикла
- Возвращают реактивные данные и методы
- Аналог кастомных хуков в React
CONTENT
        ];

        // ═══════════════════════════════════════════════════
        // МОДУЛЬ 8: ПРОДВИНУТЫЕ ТЕМЫ
        // ═══════════════════════════════════════════════════

        $lessons[] = [
            'title' => '8.1 Продвинутые темы: Teleport, Suspense, оптимизация',
            'slug' => 'vue-m8-l1',
            'type' => 'text',
            'sort_order' => 13,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Продвинутые темы: Teleport, Suspense, оптимизация

## Теоретическая часть

### Teleport — перемещение DOM-элементов

`Teleport` позволяет рендерить компонент в другое место DOM, сохраняя реактивность Vue.

```vue
<!-- src/components/Modal.vue -->
<script setup>
defineProps({
    show: Boolean,
    title: String
});

const emit = defineEmits(['close']);
</script>

<template>
    <!-- Teleport перемещает содержимое в <body> -->
    <Teleport to="body">
        <div v-if="show" class="modal-overlay" @click.self="emit('close')">
            <div class="modal">
                <h2>{{ title }}</h2>
                <slot></slot>
                <button @click="emit('close')">Закрыть</button>
            </div>
        </div>
    </Teleport>
</template>

<style scoped>
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}
.modal {
    background: white;
    padding: 24px;
    border-radius: 8px;
    max-width: 500px;
}
</style>
```

```vue
<!-- Использование -->
<script setup>
import { ref } from 'vue';
import Modal from './components/Modal.vue';

const showModal = ref(false);
</script>

<template>
    <button @click="showModal = true">Открыть модальное окно</button>

    <Modal :show="showModal" title="Мой модал" @close="showModal = false">
        <p>Контент модального окна</p>
    </Modal>
</template>
```

### Suspense — асинхронные компоненты

```vue
<!-- src/components/AsyncUserProfile.vue -->
<script setup>
// Асинхронный компонент — setup может быть async!
const response = await fetch('/api/user/profile');
const user = await response.json();
</script>

<template>
    <div class="profile">
        <h2>{{ user.name }}</h2>
        <p>{{ user.email }}</p>
    </div>
</template>
```

```vue
<!-- src/App.vue -->
<template>
    <Suspense>
        <!-- Основной контент (может быть async) -->
        <template #default>
            <AsyncUserProfile />
        </template>

        <!-- Fallback пока загружается -->
        <template #fallback>
            <div class="loading">
                <div class="spinner"></div>
                <p>Загрузка профиля...</p>
            </div>
        </template>
    </Suspense>
</template>
```

### keep-alive — кэширование компонентов

```vue
<template>
    <!-- Компонент НЕ будет размонтироваться при переключении -->
    <keep-alive :include="['TabA', 'TabB']">
        <RouterView />
    </keep-alive>
</template>
```

```vue
<!-- Доступ к хукам кэширования -->
<script setup>
import { onActivated, onDeactivated } from 'vue';

// Вызывается когда keep-alive активирует компонент
onActivated(() => {
    console.log('Компонент активирован');
    // Обновить данные, если нужно
});

// Вызывается когда keep-alive деактивирует компонент
onDeactivated(() => {
    console.log('Компонент деактивирован');
    // Остановить таймеры, подписки
});
</script>
```

### Оптимизация производительности

```vue
<script setup>
import { ref, shallowRef, triggerRef, computed, nextTick } from 'vue';

// shallowRef — реактивность только для .value, не глубоко
const heavyObject = shallowRef({ data: new Array(10000).fill(0) });

// Обновление shallowRef — нужно triggerRef
function updateHeavy() {
    heavyObject.value.data[0] = 42;
    triggerRef(heavyObject);  // принудительное обновление
}

// v-once — рендерится один раз
// <div v-once>{{ expensiveComputation }}</div>

// v-memo — кэширует рендер (Vue 3.2+)
// <div v-memo="[dep1, dep2]">{{ value }}</div>
// Перерисовывается только когда dep1 ИЛИ dep2 меняются

// nextTick — доступ к обновлённому DOM
async function updateAndMeasure() {
    count.value++;
    await nextTick();
    // DOM уже обновлён
    console.log(document.getElementById('counter').textContent);
}
</script>

<template>
    <!-- v-once — статичный контент -->
    <header v-once>
        <h1>{{ title }}</h1>
    </header>

    <!-- v-memo — условный пересчёт -->
    <div v-for="item in list" :key="item.id" v-memo="[item.selected]">
        <p>{{ item.name }}</p>
        <input type="checkbox" v-model="item.selected">
    </div>
</template>
```

### Кастомные директивы

```javascript
// src/directives/focus.js
export const vFocus = {
    mounted(el) {
        el.focus();
    }
};

// src/directives/lazy.js (ленивые изображения)
export const vLazy = {
    mounted(el, binding) {
        const observer = new IntersectionObserver(([entry]) => {
            if (entry.isIntersecting) {
                el.src = binding.value;
                observer.disconnect();
            }
        });
        observer.observe(el);
    }
};
```

```vue
<script setup>
import { vFocus } from '@/directives/focus';
import { vLazy } from '@/directives/lazy';
</script>

<template>
    <!-- Автоматический фокус при монтировании -->
    <input v-focus>

    <!-- Ленивая загрузка изображений -->
    <img v-lazy="'https://example.com/heavy-image.jpg'">
</template>
```

## Практические задания

1. Создайте модальное окно с Teleport и анимацией
2. Реализуйте tabs с keep-alive для кэширования
3. Создайте кастомную директиву v-click-outside
4. Оптимизируйте длинный список с v-memo

## Резюме

- `Teleport` перемещает рендер в другой элемент DOM
- `Suspense` обрабатывает асинхронные компоненты
- `keep-alive` кэширует компоненты между переключениями
- `shallowRef` для оптимизации тяжёлых объектов
- `v-once`, `v-memo` для статичного контента
- Кастомные директивы расширяют поведение элементов
CONTENT
        ];

        // ═══════════════════════════════════════════════════
        // МОДУЛЬ 9: ТЕСТИРОВАНИЕ
        // ═══════════════════════════════════════════════════

        $lessons[] = [
            'title' => '9.1 Тестирование Vue: Vitest + Vue Test Utils',
            'slug' => 'vue-m9-l1',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Тестирование Vue: Vitest + Vue Test Utils

## Теоретическая часть

Тестирование — неотъемлемая часть разработки. Vue提供ляет инструменты для unit-тестирования компонентов.

### Установка

```bash
npm install -D vitest @vue/test-utils jsdom @testing-library/vue
```

```javascript
// vite.config.js
import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [vue()],
    test: {
        globals: true,
        environment: 'jsdom'
    }
});
```

### Тестирование компонента

```vue
<!-- src/components/Counter.vue -->
<script setup>
import { ref } from 'vue';

const props = defineProps({
    initialValue: { type: Number, default: 0 }
});

const count = ref(props.initialValue);

function increment() { count.value++; }
function decrement() { count.value--; }
function reset() { count.value = props.initialValue; }
</script>

<template>
    <div class="counter">
        <span data-testid="count">{{ count }}</span>
        <button @click="decrement">-</button>
        <button @click="increment">+</button>
        <button @click="reset">Сброс</button>
    </div>
</template>
```

```javascript
// src/components/__tests__/Counter.test.js
import { describe, it, expect } from 'vitest';
import { mount } from '@vue/test-utils';
import Counter from '../Counter.vue';

describe('Counter', () => {
    it('renders with initial value', () => {
        const wrapper = mount(Counter);
        expect(wrapper.text()).toContain('0');
    });

    it('renders with custom initial value', () => {
        const wrapper = mount(Counter, {
            props: { initialValue: 10 }
        });
        expect(wrapper.text()).toContain('10');
    });

    it('increments when button clicked', async () => {
        const wrapper = mount(Counter);
        await wrapper.find('button').trigger('click');
        expect(wrapper.text()).toContain('1');
    });

    it('decrements when second button clicked', async () => {
        const wrapper = mount(Counter);
        const buttons = wrapper.findAll('button');
        await buttons[1].trigger('click');
        expect(wrapper.text()).toContain('-1');
    });

    it('resets to initial value', async () => {
        const wrapper = mount(Counter, {
            props: { initialValue: 5 }
        });
        const buttons = wrapper.findAll('button');
        await buttons[0].trigger('click');
        await buttons[0].trigger('click');
        await wrapper.findAll('button')[2].trigger('click');
        expect(wrapper.text()).toContain('5');
    });
});
```

### Тестирование с Pinia

```javascript
import { describe, it, expect, beforeEach } from 'vitest';
import { setActivePinia, createPinia } from 'pinia';
import { useCounterStore } from '../counter';

describe('Counter Store', () => {
    beforeEach(() => {
        setActivePinia(createPinia());
    });

    it('starts with count 0', () => {
        const store = useCounterStore();
        expect(store.count).toBe(0);
    });

    it('increments', () => {
        const store = useCounterStore();
        store.increment();
        expect(store.count).toBe(1);
    });

    it('computed doubleCount works', () => {
        const store = useCounterStore();
        store.count = 5;
        expect(store.doubleCount).toBe(10);
    });
});
```

### Тестирование с API-вызовами

```javascript
import { describe, it, expect, vi } from 'vitest';
import { mount } from '@vue/test-utils';
import UserList from '../UserList.vue';

// Мокаем fetch
global.fetch = vi.fn();

describe('UserList', () => {
    it('loads and displays users', async () => {
        fetch.mockResolvedValue({
            ok: true,
            json: async () => [
                { id: 1, name: 'Иван' },
                { id: 2, name: 'Мария' }
            ]
        });

        const wrapper = mount(UserList);
        expect(wrapper.text()).toContain('Загрузка...');

        await wrapper.vm.$nextTick();

        expect(wrapper.text()).toContain('Иван');
        expect(wrapper.text()).toContain('Мария');
    });

    it('handles error', async () => {
        fetch.mockRejectedValue(new Error('Network error'));

        const wrapper = mount(UserList);
        await wrapper.vm.$nextTick();

        expect(wrapper.text()).toContain('Ошибка');
    });
});
```

### Запуск тестов

```bash
# Все тесты
npm run test

# С watch (автозапуск при изменении)
npm run test -- --watch

# С coverage
npm run test -- --coverage

# Один файл
npm run test -- Counter.test.js
```

## Практические задания

1. Напишите тесты для компонента `Button` с разными props
2. Протестируйте форму с валидацией
3. Напишите тесты для Pinia-стора с моками API
4. Добавьте coverage-отчёт и добейтесь 80% покрытия

## Резюме

- Vitest — быстрый тестовый фреймворк, совместимый с Vite
- `mount()` из @vue/test-utils для рендеринга компонентов
- `trigger('click')` для симуляции событий
- `vi.fn()` для мокирования функций
- `setActivePinia()` для тестирования Pinia-сторов
CONTENT
        ];

        // ═══════════════════════════════════════════════════
        // ТЕСТ 4: COMPOSITION API И ПРОДВИНУТЫЕ ТЕМЫ
        // ═══════════════════════════════════════════════════

        $lessons[] = [
            'title' => '📝 Тест: Composition API и продвинутые темы',
            'slug' => 'quiz-vue-m7-9',
            'type' => 'quiz',
            'sort_order' => 15,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Composition API и продвинутые темы',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое composable в Vue?', 'type' => 'single', 'options' => ['Компонент', 'Функция для переиспользования логики', 'Директива', 'Плагин'], 'correct_answer' => 1, 'explanation' => 'Composable — функция, использующая Composition API для переиспользования логики.', 'xp' => 10],
                    ['question' => 'Как правильно называть composables?', 'type' => 'single', 'options' => ['getSomething', 'useSomething', 'createSomething', 'something()'], 'correct_answer' => 1, 'explanation' => 'Composables принято называть с префиксом use.', 'xp' => 5],
                    ['question' => 'Что делает Teleport?', 'type' => 'single', 'options' => ['Удаляет компонент', 'Перемещает рендер в другой элемент DOM', 'Создаёт портал', 'Скрывает контент'], 'correct_answer' => 1, 'explanation' => 'Teleport позволяет рендерить содержимое в другое место DOM.', 'xp' => 10],
                    ['question' => 'Для чего используется Suspense?', 'type' => 'single', 'options' => ['Для анимаций', 'Для обработки асинхронных компонентов', 'Для ошибок', 'Для стилей'], 'correct_answer' => 1, 'explanation' => 'Suspense показывает fallback пока асинхронный компонент загружается.', 'xp' => 10],
                    ['question' => 'Что такое shallowRef?', 'type' => 'single', 'options' => ['Поверхностная ссылка', 'Реактивность только для .value, не глубоко', 'Быстрый ref', 'Старый ref'], 'correct_answer' => 1, 'explanation' => 'shallowRef делает реактивным только .value, не вложенные объекты.', 'xp' => 10],
                    ['question' => 'Что такое v-once?', 'type' => 'single', 'options' => ['Обработчик событий', 'Рендерит элемент один раз', 'Кэширует компонент', 'Ленивая загрузка'], 'correct_answer' => 1, 'explanation' => 'v-once рендерит статичный контент один раз и не обновляет.', 'xp' => 5],
                    ['question' => 'Как работает keep-alive?', 'type' => 'single', 'options' => ['Удаляет компонент', 'Кэширует компонент между переключениями', 'Обновляет компонент', 'Скрывает компонент'], 'correct_answer' => 1, 'explanation' => 'keep-alive кэширует неактивные компоненты для быстрого переключения.', 'xp' => 10],
                    ['question' => 'Как мокать fetch в Vitest?', 'type' => 'single', 'options' => ['fetch.mock()', 'vi.fn() + mockResolvedValue', 'jest.mock()', 'stubGlobal'], 'correct_answer' => 1, 'explanation' => 'vi.fn() создаёт mock-функцию, mockResolvedValue задаёт возвращаемое значение.', 'xp' => 10],
                    ['question' => 'Что такое кастомная директива?', 'type' => 'single', 'options' => ['Компонент', 'Расширение поведения DOM-элементов', 'Плагин', 'Миксин'], 'correct_answer' => 1, 'explanation' => 'Кастомные директивы добавляют низкоуровневое поведение к элементам.', 'xp' => 5],
                    ['question' => 'Как получить доступ к обновлённому DOM?', 'type' => 'single', 'options' => ['onMounted', 'nextTick', 'watch', 'computed'], 'correct_answer' => 1, 'explanation' => 'nextTick возвращает промис, который резолвится после обновления DOM.', 'xp' => 10],
                ],
            ]),
        ];

        // ═══════════════════════════════════════════════════
        // МОДУЛЬ 10: ПРАКТИЧЕСКИЙ ПРОЕКТ
        // ═══════════════════════════════════════════════════

        $lessons[] = [
            'title' => '10.1 Практика: Создание полноценного SPA',
            'slug' => 'vue-m10-l1',
            'type' => 'text',
            'sort_order' => 16,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Практика: Создание полноценного SPA

## Теоретическая часть

Давайте соберём всё изученное в один проект — приложение для управления задачами (Task Manager).

### Архитектура проекта

```
src/
├── assets/
│   └── main.css
├── components/
│   ├── TaskCard.vue
│   ├── TaskForm.vue
│   ├── TaskFilter.vue
│   └── AppHeader.vue
├── composables/
│   ├── useLocalStorage.js
│   └── useDebounce.js
├── stores/
│   └── tasks.js
├── views/
│   ├── HomeView.vue
│   ├── TasksView.vue
│   └── AboutView.vue
├── router/
│   └── index.js
├── App.vue
└── main.js
```

### Шаг 1: Pinia Store для задач

```javascript
// src/stores/tasks.js
import { defineStore } from 'pinia';
import { ref, computed } from 'vue';

export const useTaskStore = defineStore('tasks', () => {
    const tasks = ref([
        { id: 1, title: 'Изучить Vue 3', completed: false, priority: 'high', category: 'learning', createdAt: new Date() },
        { id: 2, title: 'Написать тесты', completed: true, priority: 'medium', category: 'work', createdAt: new Date() },
    ]);

    const filter = ref({ status: 'all', search: '' });

    // Getters
    const filteredTasks = computed(() =>
        tasks.value.filter(task => {
            const matchStatus = filter.value.status === 'all' ||
                (filter.value.status === 'active' && !task.completed) ||
                (filter.value.status === 'completed' && task.completed);
            const matchSearch = task.title.toLowerCase().includes(filter.value.search.toLowerCase());
            return matchStatus && matchSearch;
        })
    );

    const stats = computed(() => ({
        total: tasks.value.length,
        active: tasks.value.filter(t => !t.completed).length,
        completed: tasks.value.filter(t => t.completed).length,
        highPriority: tasks.value.filter(t => t.priority === 'high' && !t.completed).length
    }));

    // Actions
    function addTask(task) {
        tasks.value.push({
            id: Date.now(),
            ...task,
            completed: false,
            createdAt: new Date()
        });
    }

    function toggleTask(id) {
        const task = tasks.value.find(t => t.id === id);
        if (task) task.completed = !task.completed;
    }

    function deleteTask(id) {
        tasks.value = tasks.value.filter(t => t.id !== id);
    }

    function updateTask(id, updates) {
        const task = tasks.value.find(t => t.id === id);
        if (task) Object.assign(task, updates);
    }

    return { tasks, filter, filteredTasks, stats, addTask, toggleTask, deleteTask, updateTask };
});
```

### Шаг 2: Компоненты

```vue
<!-- src/components/TaskForm.vue -->
<script setup>
import { ref } from 'vue';
import { useTaskStore } from '@/stores/tasks';

const store = useTaskStore();

const form = ref({
    title: '',
    priority: 'medium',
    category: 'work'
});

function handleSubmit() {
    if (!form.value.title.trim()) return;
    store.addTask({ ...form.value });
    form.value = { title: '', priority: 'medium', category: 'work' };
}
</script>

<template>
    <form @submit.prevent="handleSubmit" class="task-form">
        <input
            v-model="form.title"
            type="text"
            placeholder="Новая задача..."
            class="task-input"
        >
        <select v-model="form.priority">
            <option value="low">Низкий</option>
            <option value="medium">Средний</option>
            <option value="high">Высокий</option>
        </select>
        <select v-model="form.category">
            <option value="work">Работа</option>
            <option value="learning">Обучение</option>
            <option value="personal">Личное</option>
        </select>
        <button type="submit">Добавить</button>
    </form>
</template>
```

```vue
<!-- src/components/TaskCard.vue -->
<script setup>
import { useTaskStore } from '@/stores/tasks';

const props = defineProps({
    task: Object
});

const store = useTaskStore();

const priorityColors = {
    low: '#10b981',
    medium: '#f59e0b',
    high: '#ef4444'
};
</script>

<template>
    <div class="task-card" :class="{ completed: task.completed }">
        <input
            type="checkbox"
            :checked="task.completed"
            @change="store.toggleTask(task.id)"
        >
        <div class="task-content">
            <h3 :class="{ done: task.completed }">{{ task.title }}</h3>
            <div class="task-meta">
                <span :style="{ color: priorityColors[task.priority] }">
                    {{ task.priority }}
                </span>
                <span>{{ task.category }}</span>
            </div>
        </div>
        <button @click="store.deleteTask(task.id)" class="delete-btn">🗑</button>
    </div>
</template>
```

### Шаг 3: Сборка приложения

```vue
<!-- src/App.vue -->
<script setup>
import { RouterView, RouterLink } from 'vue-router';
</script>

<template>
    <div id="app">
        <nav class="navbar">
            <RouterLink to="/">Главная</RouterLink>
            <RouterLink to="/tasks">Задачи</RouterLink>
            <RouterLink to="/about">О проекте</RouterLink>
        </nav>
        <RouterView />
    </div>
</template>
```

```vue
<!-- src/views/TasksView.vue -->
<script setup>
import { useTaskStore } from '@/stores/tasks';
import TaskForm from '@/components/TaskForm.vue';
import TaskCard from '@/components/TaskCard.vue';

const store = useTaskStore();
</script>

<template>
    <div class="tasks-page">
        <h1>Мои задачи</h1>

        <!-- Статистика -->
        <div class="stats">
            <div>Всего: {{ store.stats.total }}</div>
            <div>Активных: {{ store.stats.active }}</div>
            <div>Завершено: {{ store.stats.completed }}</div>
            <div>Высокий приоритет: {{ store.stats.highPriority }}</div>
        </div>

        <!-- Форма добавления -->
        <TaskForm />

        <!-- Фильтр -->
        <div class="filters">
            <button @click="store.filter.status = 'all'">Все</button>
            <button @click="store.filter.status = 'active'">Активные</button>
            <button @click="store.filter.status = 'completed'">Завершённые</button>
            <input v-model="store.filter.search" placeholder="Поиск...">
        </div>

        <!-- Список задач -->
        <TransitionGroup name="list" tag="div" class="task-list">
            <TaskCard
                v-for="task in store.filteredTasks"
                :key="task.id"
                :task="task"
            />
        </TransitionGroup>

        <p v-if="store.filteredTasks.length === 0" class="empty">
            Нет задач для отображения
        </p>
    </div>
</template>

<style>
.list-enter-active,
.list-leave-active {
    transition: all 0.3s ease;
}
.list-enter-from,
.list-leave-to {
    opacity: 0;
    transform: translateX(-30px);
}
</style>
```

## Практические задания

1. Добавьте анимации для списка задач (TransitionGroup)
2. Реализуйте drag-and-drop для изменения порядка задач
3. Добавьте страницу настроек с темой (light/dark)
4. Реализуйте экспорт задач в JSON

## Резюме

- Практический проект объединяет все изученные концепции
- Pinia для глобального состояния
- Router для навигации
- Composables для переиспользуемой логики
- Компоненты для UI
CONTENT
        ];

        // ═══════════════════════════════════════════════════
        // МОДУЛЬ 10: ДЕПЛОЙ
        // ═══════════════════════════════════════════════════

        $lessons[] = [
            'title' => '10.2 Сборка и деплой Vue-приложения',
            'slug' => 'vue-m10-l2',
            'type' => 'text',
            'sort_order' => 17,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Сборка и деплой Vue-приложения

## Теоретическая часть

### Production-сборка

```bash
# Сборка для продакшна
npm run build

# Результат — папка dist/
dist/
├── index.html
├── assets/
│   ├── index-[hash].js      # Основной бандл
│   ├── index-[hash].css     # Стили
│   └── [name]-[hash].js     # Lazy-loaded чанки
└── favicon.ico
```

### Оптимизация сборки

```javascript
// vite.config.js
import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';
import { visualizer } from 'rollup-plugin-visualizer';

export default defineConfig({
    plugins: [
        vue(),
        visualizer({ open: true })  // Анализ бандла
    ],
    build: {
        rollupOptions: {
            output: {
                manualChunks: {
                    vendor: ['vue', 'vue-router', 'pinia'],
                    utils: ['lodash-es']
                }
            }
        },
        chunkSizeWarningLimit: 500
    }
});
```

### Lazy Loading маршрутов

```javascript
// Автоматический code-splitting по маршрутам
const routes = [
    { path: '/', component: () => import('./views/Home.vue') },
    { path: '/about', component: () => import('./views/About.vue') },
    { path: '/tasks', component: () => import('./views/Tasks.vue') }
];
```

### Деплой на Vercel

```bash
# Установка CLI
npm i -g vercel

# Деплой
vercel

# Или через GitHub integration:
# 1. Загрузите код на GitHub
# 2. vercel.com → New Project → Import GitHub Repo
# 3. Framework: Vite
# 4. Build Command: npm run build
# 5. Output Directory: dist
```

### Деплой на Netlify

```bash
# Установка CLI
npm i -g netlify-cli

# Деплой
netlify deploy --prod --dir=dist
```

### Деплой на GitHub Pages

```bash
# 1. Установите плагин
npm install -D vite-plugin-static-copy

# 2. vite.config.js
import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    base: '/my-repo-name/',  // имя репозитория
    plugins: [vue()]
});

# 3. Соберите
npm run build

# 4. Загрузите dist в GitHub Pages
```

### Docker

```dockerfile
# Dockerfile
FROM node:18-alpine AS build
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build

FROM nginx:alpine
COPY --from=build /app/dist /usr/share/nginx/html
EXPOSE 80
CMD ["nginx", "-g", "daemon off;"]
```

```yaml
# docker-compose.yml
version: '3.8'
services:
  vue-app:
    build: .
    ports:
      - "8080:80"
```

### Мониторинг и аналитика

```javascript
// src/main.js
import { createApp } from 'vue';
import App from './App.vue';

// Простая аналитика
if (import.meta.env.PROD) {
    console.log('Production mode');
}

createApp(App).mount('#app');
```

```javascript
// .env.production
VITE_API_URL=https://api.myapp.com
VITE_APP_TITLE=My Vue App
```

### Best Practices

1. **Code splitting** — lazy loading компонентов и маршрутов
2. **Tree shaking** — импортируйте только нужные функции
3. **Кэширование** — правильные HTTP-заголовки для статических файлов
4. **Gzip/Brotli** — сжатие ответов сервером
5. **CDN** — статические файлы через CDN
6. **Lighthouse** — регулярная проверка производительности

## Практические задания

1. Соберите проект в production-режиме
2. Разверните на Vercel или Netlify
3. Настройте автоматический деплой через CI/CD
4. Проверьте Lighthouse-оценку и оптимизируйте

## Резюме

- `npm run build` создаёт оптимизированную сборку
- Lazy loading автоматически разбивает код на чанки
- Vercel, Netlify, GitHub Pages — простые варианты деплоя
- Docker для контейнеризации
- Environment variables через `VITE_` префикс
CONTENT
        ];

        // ═══════════════════════════════════════════════════
        // ФИНАЛЬНЫЙ ТЕСТ
        // ═══════════════════════════════════════════════════

        $lessons[] = [
            'title' => '📝 Финальный тест: Vue.js',
            'slug' => 'quiz-vue-final',
            'type' => 'quiz',
            'sort_order' => 18,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Финальный тест: Vue.js',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой файл является корневым компонентом Vue?', 'type' => 'single', 'options' => ['index.js', 'App.vue', 'main.vue', 'root.vue'], 'correct_answer' => 1, 'explanation' => 'App.vue — корневой компонент, точка входа для всех других компонентов.', 'xp' => 5],
                    ['question' => 'Какой плагин используется для управления состоянием в Vue 3?', 'type' => 'single', 'options' => ['Vuex', 'Pinia', 'Redux', 'MobX'], 'correct_answer' => 1, 'explanation' => 'Pinia — официальная библиотека управления состоянием для Vue 3.', 'xp' => 10],
                    ['question' => 'Какой синтаксис для event handling в Vue?', 'type' => 'single', 'options' => ['onclick="..."', '@click="handler"', 'v-on:click="handler"', 'Оба варианта B и C'], 'correct_answer' => 3, 'explanation' => 'Vue поддерживает и @click и v-on:click.', 'xp' => 10],
                    ['question' => 'Что такое Single File Component?', 'type' => 'single', 'options' => ['Файл с одним компонентом', '.vue файл с script, template, style', 'JS файл', 'HTML файл'], 'correct_answer' => 1, 'explanation' => 'SFC — это .vue файл, содержащий все три части компонента.', 'xp' => 10],
                    ['question' => 'Как работает v-if vs v-show?', 'type' => 'single', 'options' => ['Одинаково', 'v-if удаляет из DOM, v-show скрывает через CSS', 'v-show быстрее', 'v-if лучше для производительности'], 'correct_answer' => 1, 'explanation' => 'v-if условно создаёт/удаляет элемент, v-show просто меняет display.', 'xp' => 10],
                    ['question' => 'Как подключить Vue Router?', 'type' => 'single', 'options' => ['app.use(router)', 'app.router = router', 'Vue.use(router)', 'import router'], 'correct_answer' => 0, 'explanation' => 'app.use(router) подключает плагин к приложению.', 'xp' => 10],
                    ['question' => 'Что такое composables?', 'type' => 'single', 'options' => ['UI компоненты', 'Функции для переиспользования логики', 'Плагины', 'Директивы'], 'correct_answer' => 1, 'explanation' => 'Composables — функции на Composition API для переиспользования логики.', 'xp' => 10],
                    ['question' => 'Какой инструмент используется для тестирования Vue?', 'type' => 'single', 'options' => ['Jest', 'Vitest + Vue Test Utils', 'Mocha', 'Jasmine'], 'correct_answer' => 1, 'explanation' => 'Vitest — быстрый тест-раннер, Vue Test Utils — утилита для тестирования компонентов.', 'xp' => 10],
                    ['question' => 'Какой файл создаёт production-сборку?', 'type' => 'single', 'options' => ['npm run dev', 'npm run build', 'npm run start', 'npm run serve'], 'correct_answer' => 1, 'explanation' => 'npm run build создаёт оптимизированную сборку в папке dist.', 'xp' => 5],
                    ['question' => 'Что такое scoped стили в .vue файлах?', 'type' => 'single', 'options' => ['Глобальные стили', 'Стили изолированные для компонента', 'Инлайн стили', 'CSS переменные'], 'correct_answer' => 1, 'explanation' => 'scoped стили применяются только к текущему компоненту.', 'xp' => 10],
                ],
            ]),
        ];

        // ═══════════════════════════════════════════════════
        // СОЗДАНИЕ УРОКОВ
        // ═══════════════════════════════════════════════════

        foreach ($lessons as $lessonData) {
            Lesson::updateOrCreate(
                ['slug' => $lessonData['slug']],
                array_merge($lessonData, ['course_id' => $course->id])
            );
        }

        $course->update([
            'lessons_count' => Lesson::where('course_id', $course->id)->count(),
            'duration' => Lesson::where('course_id', $course->id)->sum('video_duration') ?: 1800,
        ]);
    }
}
