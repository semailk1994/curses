<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 4,
        'title' => 'Angular PRO: От нуля до эксперта — ультимативный курс',
        'slug' => 'angular-pro-ot-nulya-do-eksperta',
        'description' => 'Самый полный курс Angular на русском языке: 12 модулей, 55+ уроков, десятки тестов. От установки CLI до продвинутых тем: Signals, NgRx, SSR, PWA,微frontends и архитектура корпоративных приложений.',
        'full_description' => <<<'MARKER'
## О курсе

Angular — один из самых мощных фреймворков для создания современных веб-приложений. Он используется Google (Gmail, Google Cloud), Microsoft (Office 365), Forbes, PayPal, Upwork и тысячами других компаний. Этот курс — самое полное руководство по Angular на русском языке.

### Почему Angular?

| Критерий | Angular | React | Vue |
|----------|---------|-------|-----|
| Архитектура | Полный фреймворк | Библиотека | Прогрессивный фреймворк |
| Типизация | TypeScript (строгая) | JS/TS (опционально) | JS/TS (опционально) |
| Dependency Injection | Встроенный | Библиотеки | Нет |
| Роутинг | Встроенный | React Router | Vue Router |
| Формы | Template-driven + Reactive | Библиотеки | v-model |
| HTTP | HttpClient (встроенный) | fetch/Axios | Axios |
| RxJS | Встроенная интеграция | Опционально | Опционально |
| Мобильные | Ionic | React Native | NativeScript |
| CLI | Angular CLI (мощный) | create-react-app | Vue CLI |

### Программа курса

#### Модуль 1: Введение в Angular и окружение (6 уроков)
- Что такое Angular и история версий
- Установка Angular CLI и создание проекта
- Архитектура Angular-приложения
- Компоненты: структура и жизненный цикл
- Шаблоны и интерполяция
- Angular Modules и Standalone Components

#### Модуль 2: TypeScript для Angular (4 урока)
- Типы данных, интерфейсы, типы
- Декораторы и метаданные
- Generics (обобщения)
- Utility типы и продвинутый TS

#### Модуль 3: Компоненты и шаблоны (6 уроков)
- Data Binding: интерполяция, property, event, two-way
- Директивы: структурные (ngIf, ngFor, ngSwitch) и атрибутные
- Взаимодействие компонентов: @Input, @Output
- ng-content и Content Projection
- ViewChild, ViewChildren, ContentChild
- Change Detection Strategy

#### Модуль 4: Пайпы и директивы (4 урока)
- Встроенные пайпы (DatePipe, CurrencyPipe, AsyncPipe)
- Кастомные пайпы (pure/impure)
- Атрибутные директивы (ngClass, ngStyle, кастомные)
- Структурные директивы (*ngIf, *ngFor, кастомные)

#### Модуль 5: Сервисы и Dependency Injection (4 урока)
- Создание сервисов
- Dependency Injection: providedIn, провайдеры
- Иерархия инжекторов
- HTTPClient и перехватчики (interceptors)

#### Модуль 6: Роутинг и навигация (5 уроков)
- Базовая маршрутизация
- Параметры маршрутов (paramMap, queryParamMap)
- Дочерние маршруты
- Guards: CanActivate, CanDeactivate, Resolve
- Lazy Loading модулей

#### Модуль 7: Формы (4 урока)
- Template-driven Forms
- Reactive Forms
- Валидация: встроенная и кастомная
- Динамические формы (FormArray)

#### Модуль 8: HTTP и работа с API (4 урока)
- HttpClient и типизированные запросы
- Interceptors: логирование, токены, кэширование
- Обработка ошибок и retry
- Загрузка файлов и прогресс

#### Модуль 9: RxJS и Observables (5 уроков)
- Observables vs Promises
- Операторы: map, filter, switchMap, mergeMap, concatMap
- Subjects: Subject, BehaviorSubject, ReplaySubject, AsyncSubject
- Комбинирование потоков: combineLatest, forkJoin, withLatestFrom
- Управление подписками: AsyncPipe, takeUntil, DestroyRef

#### Модуль 10: Продвинутые темы (4 урока)
- Signals: новый реактивный подход (Angular 16+)
- Состояние приложения с NgRx
- Angular Elements и微frontends
- SSR с Angular Universal

#### Модуль 11: Тестирование (3 урока)
- Unit-тесты: Jasmine + TestBed
- Тестирование компонентов и сервисов
- E2E тесты с Cypress

#### Модуль 12: Финальный проект (4 урока)
- Архитектура приложения (корпоративный дашборд)
- Реализация модулей
- Деплой и оптимизация

### Для кого этот курс

- Начинающие frontend-разработчики с базой HTML/CSS/JS
- React/Vue разработчики, желающие изучить Angular
- Все, кто хочет систематизировать знания Angular
- Разработчики, готовящиеся к собеседованию

### Чему вы научитесь

- Писать чистый Angular-код с TypeScript
- Использовать Dependency Injection, RxJS, Signals
- Создавать компоненты, директивы, пайпы, сервисы
- Работать с формами: Template-driven и Reactive
- Маршрутизация: Guards, Resolvers, Lazy Loading
- HTTP: Interceptors, Error Handling, File Upload
- Reactive программирование с RxJS (операторы, Subjects)
- Управление состоянием с NgRx и Signals
- Тестирование: Unit, Integration, E2E
- Оптимизация: Change Detection, Lazy Loading, SSR
- Продвинутые темы: Angular Elements, PWA, i18n
- Архитектура корпоративных приложений
MARKER,
        'level' => 'beginner',
        'language' => 'ru',
        'price' => 0,
        'subscription_required' => false,
        'duration' => 25000,
        'lessons_count' => 55,
        'featured' => true,
        'featured_image' => '/curses/angular.png',
        'status' => 'published',
        'published_at' => 'now',
        'requirements' => json_encode([
            'Базовые знания HTML, CSS, JavaScript',
            'VS Code или WebStorm',
            'Установленный Node.js 18+ и npm',
            'Современный браузер (Chrome DevTools)',
            'Желание учиться и практиковаться каждый день',
        ], JSON_UNESCAPED_UNICODE),
        'what_you_will_learn' => json_encode([
            'Писать Angular-приложения с TypeScript (строгая типизация)',
            'Использовать Dependency Injection и иерархию инжекторов',
            'Работать с RxJS: Observables, Subjects, операторы',
            'Создавать Reactive и Template-driven формы с валидацией',
            'Настраивать роутинг: Guards, Resolvers, Lazy Loading',
            'Использовать HttpClient и Interceptors для работы с API',
            'Управлять состоянием через NgRx и Signals (Angular 16+)',
            'Писать unit-тесты (Jasmine + TestBed) и E2E (Cypress)',
            'Оптимизировать приложения: Change Detection, SSR, PWA',
            'Создавать кастомные директивы, пайпы и структурные директивы',
            'Работать с Angular CLI: генерация, сборка, деплой',
            'Понимать архитектуру корпоративных Angular-приложений',
        ], JSON_UNESCAPED_UNICODE),
        'target_audience' => json_encode([
            'Начинающие frontend-разработчики с базой JS',
            'React/Vue разработчики, желающие освоить Angular',
            'Все, кто хочет систематизировать знания Angular',
            'Разработчики, готовящиеся к техническому собеседованию',
        ], JSON_UNESCAPED_UNICODE),
        'technologies' => ['angular', 'typescript', 'html-css', 'javascript', 'rx'],
    ],

    'lessons' => [
        // ===================== MODULE 1: ВВЕДЕНИЕ В ANGULAR (6 lessons) =====================
        [
            'title' => '1.1 Что такое Angular и история версий',
            'slug' => 'angular-1-1-chto-takoe-angular',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'MARKER'
## Что такое Angular?

Angular — это **фреймворк** (не библиотека!) для создания клиентских веб-приложений, разрабатываемый Google. В отличие от React (библиотека для UI) или Vue (прогрессивный фреймворк), Angular предоставляет **полное решение** "из коробки".

### История версий

| Версия | Год | Ключевые изменения |
|--------|-----|-------------------|
| AngularJS (1.x) | 2010 | Первая версия, MVC, two-way binding |
| Angular 2 | 2016 | **Полный перезапуск** на TypeScript, компонентная архитектура |
| Angular 4 | 2017 | Улучшение AOT, ngIfElse, меньше кода |
| Angular 5 | 2017 | HttpClient (замена Http), оптимизация сборки |
| Angular 6 | 2018 | Angular Elements, ng update, CLI улучшения |
| Angular 7 | 2018 | CLI Prompts, Drag & Drop, Virtual Scrolling |
| Angular 8 | 2019 | Ivy (новый рендерер), Lazy Loading with dynamic imports |
| Angular 9 | 2020 | **Ivy по умолчанию**, меньший размер бандла, быстрая компиляция |
| Angular 10 | 2020 | Strict mode, TypeScript 3.9, deprecations |
| Angular 11 | 2020 | HMR, ESLint по умолчанию, шрифты |
| Angular 12 | 2021 | Ivy всюду, SCSS по умолчанию, View Engine удалён |
| Angular 13 | 2021 | **View Engine удалён**, IE11 поддержка прекращена |
| Angular 14 | 2022 | Standalone Components, Typed Forms |
| Angular 15 | 2022 | NgOptimizedImage, Image Directives |
| **Angular 16+** | **2023+** | **Signals**, Required Inputs, DestroyRef, Vite |

### Angular vs Другие фреймворки

| Критерий | React | Angular | Vue |
|----------|-------|---------|-----|
| **Архитектура** | Библиотека | **Полный фреймворк** ✅ | Прогрессивный фреймворк |
| **Роутинг** | React Router | **Встроенный** ✅ | Vue Router |
| **HTTP** | fetch/Axios | **HttpClient** ✅ | Axios |
| **Формы** | Библиотеки | **Template/Reactive** ✅ | v-model |
| **DI** | Нет | **Встроенный** ✅ | Нет |
| **RxJS** | Опционально | **Встроенный** ✅ | Опционально |
| **CLI** | create-react-app | **Angular CLI** ✅ | Vue CLI |
| **Мобильные** | React Native | **Ionic** ✅ | NativeScript |

### Ключевые особенности Angular

1. **TypeScript из коробки** — строгая типизация, декораторы, интерфейсы
2. **Компонентная архитектура** — приложение строится из компонентов
3. **Dependency Injection** — мощная система управления зависимостями
4. **RxJS** — реактивное программирование для асинхронных операций
5. **Angular CLI** — мощный инструмент командной строки
6. **Модульность** — NgModules для организации кода (и Standalone Components)

### Когда выбирать Angular

- **Корпоративные приложения** — CRM, ERP, панели управления
- **Командная разработка** — строгая структура, TypeScript
- **Сложные формы** — Reactive Forms с валидацией
- **Большие приложения** — модульность, lazy loading
- **Google экосистема** — интеграция с Firebase, Google Cloud

### Ключевые выводы

- Angular — **фреймворк**, а не библиотека
- Версии выходят каждые 6 месяцев (semver)
- Angular 16+ — современный стек: Signals, Standalone, Vite
- Идеален для корпоративных и сложных приложений

### 🏠 Домашнее задание

1. **Установите Angular CLI** на свой компьютер: `npm install -g @angular/cli`
2. **Создайте новый проект**: `ng new my-first-app --routing --style=scss --standalone`
3. **Запустите сервер**: `ng serve` и откройте http://localhost:4200
4. **Исследуйте структуру**: откройте файлы в `src/app/` и найдите компонент, модуль, маршруты
5. **Ответьте на вопросы**:
   - Чем Angular отличается от React и Vue?
   - Какая последняя стабильная версия Angular?
   - Почему Angular называют "фреймворком", а React — "библиотекой"?

📤 **Формат сдачи**: Создайте проект, сделайте скриншот работающего `ng serve` и отправьте вместе с ответами на вопросы.
MARKER,
        ],
        [
            'title' => '1.2 Установка Angular CLI и создание проекта',
            'slug' => 'angular-1-2-ustanovka-cli',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'MARKER'
## Установка Angular CLI и создание проекта

### Требования

- **Node.js** 18.19+ или 20.11+ (LTS)
- **npm** 10+ (или yarn, pnpm)
- **Git** (опционально)
- **VS Code** с расширениями:
  - Angular Language Service
  - Angular Snippets
  - ESLint
  - Prettier

### Установка Angular CLI

```bash
# Глобальная установка
npm install -g @angular/cli

# Проверка версии
ng version

# Обновление
npm update -g @angular/cli
```

### Создание нового проекта

```bash
# Стандартное создание
ng new my-angular-app

# С флагами
ng new my-app --routing --style=scss --standalone

# Без вопросов
ng new my-app --routing --style=scss --standalone --ssr=false

# Параметры:
# --routing     — добавить модуль роутинга
# --style=scss  — SCSS вместо CSS
# --standalone  — Standalone Components (Angular 14+)
# --ssr         — Server-Side Rendering
# --strict      — строгий режим TypeScript
```

### Структура проекта

```
my-app/
├── src/
│   ├── app/
│   │   ├── app.component.ts         # Корневой компонент
│   │   ├── app.component.html       # Шаблон
│   │   ├── app.component.scss       # Стили
│   │   ├── app.config.ts            # Конфигурация приложения
│   │   ├── app.routes.ts            # Маршруты
│   │   └── app.component.spec.ts    # Тесты
│   ├── assets/                      # Статические файлы
│   ├── environments/                # Окружения
│   │   ├── environment.ts
│   │   └── environment.prod.ts
│   ├── index.html                   # Точка входа
│   ├── main.ts                      # Точка входа приложения
│   └── styles.scss                  # Глобальные стили
├── public/                          # Публичные файлы (favicon)
├── angular.json                     # Конфигурация Angular CLI
├── tsconfig.json                    # Конфигурация TypeScript
├── tsconfig.app.json
├── tsconfig.spec.json
├── package.json
└── .editorconfig
```

### Основные команды Angular CLI

```bash
# Запуск сервера разработки
ng serve
ng serve --port 4200 --open
ng serve --hmr  # Hot Module Replacement

# Сборка
ng build                    # development
ng build --configuration production

# Генерация (сокращения)
ng g c components/header    # компонент
ng g s services/user        # сервис
ng g p pipes/uppercase      # пайп
ng g d directives/highlight # директива
ng g m modules/admin        # модуль
ng g g guards/auth          # guard
ng g i interceptors/auth    # interceptor
ng g e enums/status         # enum
ng g i interfaces/user      # interface

# Тестирование
ng test                     # unit-тесты (Karma + Jasmine)
ng e2e                      # E2E тесты

# Линтинг
ng lint

# Обновление
ng update
ng update @angular/core @angular/cli
```

### Запуск и проверка

```bash
# Создаём проект
ng new my-app --routing --style=scss
cd my-app

# Запускаем
ng serve

# Открываем http://localhost:4200
```

### Первый компонент

```bash
ng g c components/hello-world
```

```typescript
// src/app/components/hello-world/hello-world.component.ts
import { Component } from '@angular/core';

@Component({
  selector: 'app-hello-world',
  standalone: true,
  imports: [],
  templateUrl: './hello-world.component.html',
  styleUrl: './hello-world.component.scss'
})
export class HelloWorldComponent {
  title = 'Привет, Angular!';
}
```

```html
<!-- hello-world.component.html -->
<h1>{{ title }}</h1>
```

### ⚠️ Типичные ошибки

```
Error: Cannot find module '@angular/compiler'
→ Решение: npm install или перезапустить ng serve

Error: NG8001: 'app-hello-world' is not a known element
→ Решение: компонент не импортирован (в standalone добавьте imports)
```

### Ключевые выводы

- `npm install -g @angular/cli` для установки
- `ng new` для создания проекта с конфигурацией
- `ng serve` для разработки с HMR
- `ng g` для генерации кода (сокращения)
- Angular CLI — незаменимый инструмент

### 🏠 Домашнее задание

1. **Установите Node.js** (18.19+ или 20.11+ LTS), если ещё не установлен
2. **Установите Angular CLI**: `npm install -g @angular/cli`
3. **Создайте проект** с флагами: `ng new my-app --routing --style=scss --standalone --ssr=false`
4. **Сгенерируйте компонент**: `ng g c components/hello-world`
5. **Практика**:
   - Измените заголовок в `hello-world.component.ts` на своё имя
   - Отобразите заголовок в шаблоне `{{ title }}`

📤 **Формат сдачи**: Покажите скриншот работающего приложения с вашим компонентом на странице.
MARKER,
        ],
        [
            'title' => '1.3 Архитектура Angular-приложения',
            'slug' => 'angular-1-3-arhitektura',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'MARKER'
## Архитектура Angular-приложения

### Ключевые концепции

Angular-приложение — это **дерево компонентов**, где каждый компонент управляет своим участком экрана.

### Диаграмма архитектуры

```
┌─────────────────────────────────────────────────────────┐
│                       Angular App                        │
│                                                          │
│  ┌──────────────────────────────────────────────────┐   │
│  │              @NgModule (Root Module)               │   │
│  │  declarations: [AppComponent]                     │   │
│  │  imports: [BrowserModule, AppRoutingModule]       │   │
│  │  providers: [UserService]                         │   │
│  │  bootstrap: [AppComponent]                        │   │
│  └──────────────────────────────────────────────────┘   │
│                                                          │
│  ┌─────────────┐   ┌─────────────┐   ┌─────────────┐   │
│  │  AppComponent │   │  AppComponent │   │  AppComponent │   │
│  │  (root)      │──▶│  (router)    │──▶│  (child)    │   │
│  └─────────────┘   └─────────────┘   └─────────────┘   │
│       │                                                    │
│       ▼                                                    │
│  ┌─────────────┐   ┌─────────────┐                        │
│  │  Service     │   │  Service     │                        │
│  │  (DI)        │   │  (HttpClient)│                        │
│  └─────────────┘   └─────────────┘                        │
└─────────────────────────────────────────────────────────┘
```

### Основные строительные блоки

```typescript
// 1. Component — отвечает за UI
@Component({
  selector: 'app-user',
  template: '<h2>{{ user.name }}</h2>',
  styles: ['h2 { color: red }']
})
export class UserComponent {
  @Input() user!: User;
}

// 2. Directive — изменяет поведение элемента
@Directive({
  selector: '[appHighlight]'
})
export class HighlightDirective {
  @HostListener('mouseenter') onMouseEnter() {
    // логика
  }
}

// 3. Pipe — преобразует данные в шаблоне
@Pipe({ name: 'truncate' })
export class TruncatePipe implements PipeTransform {
  transform(value: string, limit: number): string {
    return value.length > limit ? value.slice(0, limit) + '...' : value;
  }
}

// 4. Service — бизнес-логика и данные
@Injectable({ providedIn: 'root' })
export class UserService {
  constructor(private http: HttpClient) {}

  getUsers(): Observable<User[]> {
    return this.http.get<User[]>('/api/users');
  }
}

// 5. Module — организация кода (для Non-Standalone)
@NgModule({
  declarations: [UserComponent],
  imports: [CommonModule],
  exports: [UserComponent]
})
export class UserModule {}

// 6. Route — маршрутизация
const routes: Routes = [
  { path: 'users', component: UserListComponent },
  { path: 'users/:id', component: UserDetailComponent }
];
```

### Data Flow в Angular

```
Шаблон (HTML)
    │
    ▼
Компонент (TS) ◄──► Сервис (TS)
    │                    │
    ▼                    ▼
Директивы           HttpClient
    │                    │
    ▼                    ▼
    DOM               Backend API
```

### Bootstrap процесс (Standalone)

```typescript
// main.ts
import { bootstrapApplication } from '@angular/platform-browser';
import { appConfig } from './app/app.config';
import { AppComponent } from './app/app.component';

bootstrapApplication(AppComponent, appConfig)
  .catch((err) => console.error(err));
```

### Angular Modules vs Standalone Components

| Аспект | NgModules | Standalone |
|--------|-----------|------------|
| Определение | Класс с @NgModule | Компонент самодостаточный |
| Imports | В модуле | В компоненте |
| Lazy Loading | Через модули | Через loadComponent |
| Когда использовать | Существующие проекты | Новые проекты (Angular 14+) |

### Ключевые выводы

- Angular — это **8 основных строительных блоков**: Component, Directive, Pipe, Service, Module, Route, Guard, Interceptor
- Data Flow: Template → Component → Service → API
- Standalone Components — современный подход (без NgModules)
- Компоненты образуют дерево с корнем AppComponent
- Dependency Injection связывает все части приложения

### 🏠 Домашнее задание

1. **Нарисуйте диаграмму архитектуры** Angular-приложения от руки или в Figma
2. **В вашем проекте** (из урока 1.2) найдите следующие файлы и опишите их назначение:
   - `main.ts`
   - `app/app.config.ts`
   - `app/app.routes.ts`
   - `app/app.component.ts`
3. **Создайте новый компонент** `user-profile` с полями: имя, email, аватар

📤 **Формат сдачи**: Файл с описанием архитектуры (markdown или PDF) + скриншот компонента.
MARKER,
        ],
        [
            'title' => '1.4 Компоненты: структура и жизненный цикл',
            'slug' => 'angular-1-4-komponenty',
            'type' => 'text',
            'sort_order' => 3,
            'is_free' => true,
            'content' => <<<'MARKER'
## Компоненты: структура и жизненный цикл

### Структура компонента

Каждый Angular-компонент состоит из 4 частей:

```typescript
// 1. TypeScript класс
// 2. HTML шаблон
// 3. CSS стили
// 4. Метаданные (@Component)

import { Component, Input, OnInit, OnDestroy } from '@angular/core';

@Component({
  selector: 'app-user-card',      // CSS-селектор для использования
  standalone: true,               // автономный компонент
  imports: [CommonModule],        // зависимости
  templateUrl: './user-card.component.html',
  styleUrl: './user-card.component.scss'
})
export class UserCardComponent implements OnInit, OnDestroy {
  @Input() user: User | null = null;
  @Input() variant: 'small' | 'large' = 'small';

  constructor() {
    // Инжектирование зависимостей
  }

  ngOnInit(): void {
    // Инициализация (один раз)
  }

  ngOnDestroy(): void {
    // Очистка (отписки, таймеры)
  }
}
```

### Жизненный цикл компонента

```
Angular создаёт компонент
        │
        ▼
   constructor()          — 1. Создание экземпляра
        │
        ▼
   ngOnChanges()          — 2. Первый @Input (и при каждом изменении)
        │
        ▼
   ngOnInit()             — 3. Инициализация (один раз после первого ngOnChanges)
        │
        ▼
   ngDoCheck()            — 4. Проверка изменений (каждый цикл)
        │
        ├─► ngAfterContentInit()   — 5. После Content Projection
        ├─► ngAfterContentChecked()— 6. После проверки content
        ├─► ngAfterViewInit()      — 7. После инициализации view
        └─► ngAfterViewChecked()   — 8. После проверки view
        │
        ▼
   ngOnDestroy()          — 9. Перед уничтожением
```

### Хуки жизненного цикла — подробно

```typescript
@Component({...})
export class DemoComponent implements
  OnChanges,
  OnInit,
  DoCheck,
  AfterContentInit,
  AfterContentChecked,
  AfterViewInit,
  AfterViewChecked,
  OnDestroy
{
  @Input() items: string[] = [];

  // 1. ngOnChanges — при каждом изменении @Input
  ngOnChanges(changes: SimpleChanges): void {
    console.log('Изменения:', changes);
    // changes['items'].currentValue
    // changes['items'].previousValue
    // changes['items'].firstChange
  }

  // 2. ngOnInit — один раз после конструктора
  ngOnInit(): void {
    console.log('Компонент инициализирован');
  }

  // 3. ngDoCheck — каждый цикл проверки изменений
  ngDoCheck(): void {
    console.log('Проверка изменений');
  }

  // 4. ngAfterContentInit — после ng-content
  ngAfterContentInit(): void {
    console.log('Content проецирован');
  }

  // 5. ngAfterContentChecked — после проверки content
  ngAfterContentChecked(): void {
    console.log('Content проверен');
  }

  // 6. ngAfterViewInit — после инициализации view
  ngAfterViewInit(): void {
    console.log('View инициализирован');
  }

  // 7. ngAfterViewChecked — после проверки view
  ngAfterViewChecked(): void {
    console.log('View проверен');
  }

  // 8. ngOnDestroy — перед уничтожением
  ngOnDestroy(): void {
    console.log('Компонент уничтожен');
    this.subscription?.unsubscribe(); // отписка!
  }
}
```

### Практический пример: таймер

```typescript
@Component({
  selector: 'app-timer',
  standalone: true,
  template: '<h2>{{ seconds }} секунд</h2>'
})
export class TimerComponent implements OnInit, OnDestroy {
  seconds = 0;
  private intervalId?: ReturnType<typeof setInterval>;

  ngOnInit(): void {
    this.intervalId = setInterval(() => {
      this.seconds++;
    }, 1000);
  }

  ngOnDestroy(): void {
    clearInterval(this.intervalId); // обязательная очистка!
  }
}
```

### @Input и @Output — взаимодействие

```typescript
// Родитель → Дочерний
@Input() user: User;
@Input({ required: true }) userId: string;  // Angular 16+
@Input({ alias: 'userAlias' }) user: User;

// Дочерний → Родитель (через события)
@Output() userChange = new EventEmitter<User>();
@Output() delete = new EventEmitter<number>();

// Output с алиасом
@Output('userChanged') userChange = new EventEmitter<User>();

// Двустороннее binding (синтаксис banana-in-a-box)
// [(user)]="currentUser" — требует @Input + @Output с суффиксом Change
@Input() user: User = initialUser;
@Output() userChange = new EventEmitter<User>();

updateUser(newUser: User): void {
  this.user = newUser;
  this.userChange.emit(newUser); // уведомляем родителя
}
```

### Ключевые выводы

- `constructor` — только DI, никакой логики
- `ngOnInit` — инициализация данных
- `ngOnDestroy` — очистка (отписки, таймеры)
- `ngOnChanges` — реакция на @Input изменения
- Всегда реализуйте `OnDestroy` если есть подписки
- `@Input` для данных от родителя, `@Output` для событий к родителю

### 🏠 Домашнее задание

1. **Создайте компонент-таймер** как в примере урока:
   - Используйте `ngOnInit` для запуска интервала
   - Используйте `ngOnDestroy` для очистки
2. **Добавьте @Input** `startSeconds` для начального значения
3. **Добавьте @Output** `timeUp`, который срабатывает когда таймер доходит до 0
4. **Ответьте**:
   - Почему нельзя делать HTTP-запросы в `constructor`?
   - В каком порядке вызываются хуки жизненного цикла?

📤 **Формат сдачи**: Код компонента + скриншот работающего таймера.
MARKER,
        ],
        [
            'title' => '1.5 Шаблоны и интерполяция',
            'slug' => 'angular-1-5-shablony',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => true,
            'content' => <<<'MARKER'
## Шаблоны и интерполяция

### Интерполяция {{ }}

```html
<!-- Базовая интерполяция -->
<h1>{{ title }}</h1>
<p>{{ description }}</p>

<!-- Выражения -->
<p>{{ 1 + 1 }}</p>                          <!-- 2 -->
<p>{{ user.name }}</p>                       <!-- Иван -->
<p>{{ user.age > 18 ? 'Взрослый' : 'Ребёнок' }}</p>
<p>{{ getFullName() }}</p>                   <!-- вызов метода -->
<p>{{ items.length }}</p>                    <!-- свойство массива -->

<!-- Шаблонные переменные -->
<input #myInput (keyup)="0">
<p>{{ myInput.value }}</p>                   <!-- значение input -->
```

### Property Binding [ ]

```html
<!-- Привязка свойств HTML -->
<img [src]="user.avatarUrl">
<button [disabled]="isLoading">
  {{ isLoading ? 'Загрузка...' : 'Отправить' }}
</button>

<!-- Привязка атрибутов -->
<tr [attr.data-user-id]="user.id">
<td [colSpan]="2">

<!-- Привязка классов и стилей -->
<div [class.active]="isActive">
<div [class]="classExpression">
<div [class]="{ active: isActive, disabled: isDisabled }">

<div [style.color]="isError ? 'red' : 'green'">
<div [style]="styleExpression">
<div [style]="{ color: 'red', fontSize: '16px' }">
```

### Event Binding ( )

```html
<!-- Клик -->
<button (click)="onSave()">Сохранить</button>
<button (click)="onDelete($event)">Удалить</button>

<!-- Клавиатура -->
<input (keydown)="onKeydown($event)">
<input (keyup.enter)="onEnter()">
<input (keyup.escape)="onCancel()">

<!-- Мышь -->
<div (mouseenter)="onHover()" (mouseleave)="onLeave()">

<form (ngSubmit)="onSubmit()">
<input (focus)="onFocus()" (blur)="onBlur()">
```

### Two-way Binding [()]

```html
<!-- Синтаксис "banana-in-a-box" [()] -->
<input [(ngModel)]="user.name">
<!-- Эквивалентно: [value]="user.name" + (input)="user.name = $event.target.value" -->

<!-- Собственный two-way binding -->
<app-counter [(count)]="parentCount"></app-counter>
<!-- В компоненте: @Input() count + @Output() countChange -->
```

### Шаблонные выражения — что можно и нельзя

```typescript
✅ Можно:
- 1 + 2, user.name, items.length
- user.age > 18 ? 'A' : 'B'
- getFullName(), toUpperCase()
- a && b, a || b, !a

❌ Нельзя:
- new Object(), typeof, instanceof
- ++, --, +=, -=
- присваивания (=)
- Math.random(), Date.now() — побочные эффекты
```

### Привязка к глобальным переменным

```typescript
// Компонент
export class AppComponent {
  // Angular не даёт прямой доступ к window/document
  // Нужно оборачивать:

  get hostname(): string {
    return window.location.hostname;
  }

  scrollToTop(): void {
    window.scrollTo(0, 0);
  }
}
```

### Safe Navigation Operator (?.)

```html
<!-- Без ?. — ошибка если user null -->
<p>{{ user.address.city }}</p>

<!-- С ?. — безопасно -->
<p>{{ user?.address?.city }}</p>

<!-- Тоже самое с && -->
<p>{{ user && user.address && user.address.city }}</p>
```

### Non-null Assertion (!)

```html
<!-- Когда мы УВЕРЕНЫ, что значение не null -->
<p>{{ user!.name }}</p>

<!-- Лучше использовать @Input({ required: true }) -->
```

### Ключевые выводы

- `{{ }}` — интерполяция (вывод данных)
- `[ ]` — property binding (данные к элементу)
- `( )` — event binding (событие к методу)
- `[( )]` — two-way binding (ngModel)
- `?.` — безопасная навигация
- Избегайте сложных выражений в шаблонах

### 🏠 Домашнее задание

1. **Создайте компонент** `user-card`, который отображает:
   - Имя пользователя через интерполяцию
   - Аватар через property binding `[src]`
   - Кнопку "Подробнее" с event binding `(click)`
2. **Добавьте two-way binding** с `[(ngModel)]` для поля ввода имени
3. **Эксперимент**: попробуйте написать в шаблоне `{{ window.location.href }}` — что произойдёт? Почему?

📤 **Формат сдачи**: Полный код компонента + скриншот с демонстрацией всех 4 видов binding.
MARKER,
        ],
        [
            'title' => '1.6 Angular Modules и Standalone Components',
            'slug' => 'angular-1-6-moduli-standalone',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'MARKER'
## Angular Modules и Standalone Components

### NgModule — классический подход

```typescript
import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ReactiveFormsModule } from '@angular/forms';
import { RouterModule } from '@angular/router';

import { UserListComponent } from './user-list/user-list.component';
import { UserDetailComponent } from './user-detail/user-detail.component';
import { UserService } from './services/user.service';
import { SharedModule } from '../shared/shared.module';

@NgModule({
  declarations: [
    UserListComponent,     // компоненты, директивы, пайпы этого модуля
    UserDetailComponent
  ],
  imports: [
    CommonModule,           // *ngIf, *ngFor, *ngSwitch
    ReactiveFormsModule,   // реактивные формы
    RouterModule.forChild([
      { path: '', component: UserListComponent },
      { path: ':id', component: UserDetailComponent }
    ]),
    SharedModule            // переиспользуемые компоненты
  ],
  exports: [
    UserListComponent       // что доступно другим модулям
  ],
  providers: [
    UserService             // сервисы этого модуля
  ]
})
export class UserModule { }

// Подключение в AppModule:
@NgModule({
  declarations: [AppComponent],
  imports: [BrowserModule, UserModule, AppRoutingModule],
  providers: [],
  bootstrap: [AppComponent]
})
export class AppModule { }
```

### Standalone Components (Angular 14+)

```typescript
// Компонент сам объявляет свои зависимости
import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ReactiveFormsModule } from '@angular/forms';
import { RouterModule, RouterOutlet } from '@angular/router';

@Component({
  selector: 'app-user-list',
  standalone: true,            // режим standalone
  imports: [
    CommonModule,              // *ngIf, *ngFor
    ReactiveFormsModule,       // формы
    RouterLink, RouterOutlet   // роутинг
  ],
  templateUrl: './user-list.component.html',
  styleUrl: './user-list.component.scss'
})
export class UserListComponent {
  // никаких NgModules не нужно!
}
```

### Bootstrap Standalone

```typescript
// main.ts — без AppModule
import { bootstrapApplication } from '@angular/platform-browser';
import { AppComponent } from './app/app.component';
import { provideRouter } from '@angular/router';
import { provideHttpClient } from '@angular/common/http';
import { importProvidersFrom } from '@angular/core';

bootstrapApplication(AppComponent, {
  providers: [
    provideRouter(routes),              // роутинг
    provideHttpClient(),                // HTTP
    importProvidersFrom(SomeModule),    // legacy модули
  ]
});
```

### Lazy Loading — Standalone vs Module

```typescript
// С модулями (Angular <14)
const routes: Routes = [
  {
    path: 'admin',
    loadChildren: () => import('./admin/admin.module').then(m => m.AdminModule)
  }
];

// Со Standalone (Angular 14+)
const routes: Routes = [
  {
    path: 'admin',
    loadComponent: () => import('./admin/admin.component').then(m => m.AdminComponent)
  }
];
```

### Миграция с NgModule на Standalone

```bash
ng generate @angular/core:standalone
```

Этот schematics автоматически:
1. Преобразует компоненты в standalone
2. Удаляет @NgModule декораторы
3. Обновляет bootstrap

### Сравнение

| Аспект | NgModule | Standalone |
|--------|----------|------------|
| Код | Больше boilerplate | Меньше кода |
| Зависимости | В модуле | В компоненте |
| Переиспользование | Через exports | Прямой импорт |
| Lazy Loading | loadChildren | loadComponent |
| Производительность | Больше бандл | Tree-shaking лучше |
| Когда использовать | Legacy проекты | Новые проекты |

### Ключевые выводы

- Standalone — современный стандарт Angular (с 14 версии)
- `standalone: true` + `imports: [...]` заменяет NgModule
- `bootstrapApplication` вместо `platformBrowserDynamic`
- Lazy Loading: `loadComponent()` для standalone
- Все новые проекты создавайте со `--standalone`

### 🏠 Домашнее задание

1. **Мигрируйте один из своих старых Angular-компонентов** на Standalone (или создайте новый)
2. **Сравните**: создайте один и тот же компонент в NgModule и Standalone стиле
3. **Практика**:
   - Создайте standalone-компонент `app-header`
   - Импортируйте в него `CommonModule` и `RouterLink`
   - Используйте его в `app.component.ts`
4. **Ответьте**:
   - В чём преимущества Standalone перед NgModule?
   - Когда всё ещё нужно использовать NgModule?

📤 **Формат сдачи**: Код обоих вариантов + скриншот работающего standalone-компонента.
MARKER,
        ],

        // ===== MODULE 1 QUIZ =====
        [
            'title' => '📝 Тест: Введение в Angular',
            'slug' => 'quiz-angular-1-intro',
            'type' => 'quiz',
            'sort_order' => 6,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 1: Введение в Angular',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой тип имеет Angular — библиотека или фреймворк?', 'type' => 'single', 'options' => ['Библиотека', 'Фреймворк', 'Утилита', 'Платформа'], 'correct_answer' => 1, 'explanation' => 'Angular — полноценный фреймворк со встроенным роутингом, HTTP, формами и DI.', 'xp' => 5],
                    ['question' => 'Как установить Angular CLI?', 'type' => 'single', 'options' => ['npm i -g angular-cli', 'npm install -g @angular/cli', 'npm install angular', 'ng install'], 'correct_answer' => 1, 'explanation' => 'npm install -g @angular/cli для глобальной установки CLI.', 'xp' => 5],
                    ['question' => 'Как создать компонент через CLI?', 'type' => 'single', 'options' => ['ng component', 'ng g c', 'ng generate', 'ng new'], 'correct_answer' => 1, 'explanation' => 'ng g c (generate component) создаёт компонент.', 'xp' => 5],
                    ['question' => 'Какой хук вызывается один раз после инициализации @Input?', 'type' => 'single', 'options' => ['constructor()', 'ngOnInit()', 'ngOnChanges()', 'ngAfterViewInit()'], 'correct_answer' => 1, 'explanation' => 'ngOnInit() — один раз после первого ngOnChanges.', 'xp' => 10],
                    ['question' => 'Что такое Standalone Component?', 'type' => 'single', 'options' => ['Компонент без шаблона', 'Автономный компонент без NgModule', 'Компонент без стилей', 'Серверный компонент'], 'correct_answer' => 1, 'explanation' => 'Standalone Component сам declares свои зависимости, не требуя NgModule.', 'xp' => 10],
                    ['question' => 'Как передать данные от дочернего компонента к родительскому?', 'type' => 'single', 'options' => ['@Input()', '@Output()', '@ViewChild()', 'ContentChild()'], 'correct_answer' => 1, 'explanation' => '@Output() с EventEmitter для событий к родителю.', 'xp' => 10],
                    ['question' => 'Какой хук используется для очистки подписок?', 'type' => 'single', 'options' => ['ngAfterViewInit()', 'ngOnDestroy()', 'ngDoCheck()', 'ngOnInit()'], 'correct_answer' => 1, 'explanation' => 'ngOnDestroy() — вызывается перед уничтожением компонента.', 'xp' => 10],
                    ['question' => 'Какой синтаксис для two-way binding?', 'type' => 'single', 'options' => ['{{ }}', '[()]', '( )', '[ ]'], 'correct_answer' => 1, 'explanation' => '[( )] — banana-in-a-box синтаксис для two-way binding.', 'xp' => 10],
                    ['question' => 'Как запустить Angular-приложение в режиме разработки?', 'type' => 'single', 'options' => ['ng start', 'ng serve', 'npm run start', 'ng dev'], 'correct_answer' => 1, 'explanation' => 'ng serve запускает сервер разработки с HMR.', 'xp' => 5],
                    ['question' => 'Какая команда создаёт проект с роутингом и SCSS?', 'type' => 'single', 'options' => ['ng new app', 'ng new app --routing --style=scss', 'ng create app --routing', 'npm init angular'], 'correct_answer' => 1, 'explanation' => '--routing добавляет роутинг, --style=scss — SCSS.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 2: TYPESCRIPT ДЛЯ ANGULAR (4 lessons) =====================
        [
            'title' => '2.1 Типы данных, интерфейсы, типы',
            'slug' => 'angular-2-1-typescript-tipy',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => true,
            'content' => <<<'MARKER'
## TypeScript для Angular: типы, интерфейсы и типы

### Почему TypeScript важен для Angular

Angular написан **на TypeScript** и на 100% использует его возможности. Без понимания TS вы не сможете эффективно работать с Angular.

### Базовые типы

```typescript
// Примитивные типы
const name: string = 'Angular';
const version: number = 16;
const isStable: boolean = true;
const framework: undefined = undefined;
const nothing: null = null;
const id: symbol = Symbol('id');
const bigNumber: bigint = 9007199254740991n;

// Строгие типы массива
const skills: string[] = ['TypeScript', 'RxJS', 'Angular'];
const numbers: Array<number> = [1, 2, 3];

// Tuple (кортеж)
const pair: [string, number] = ['Angular', 16];
// pair[0] — строка, pair[1] — число

// Enum
enum Role {
  User = 'USER',
  Admin = 'ADMIN',
  Moderator = 'MODERATOR'
}

const currentRole: Role = Role.Admin;
```

### Интерфейсы — основа Angular

```typescript
// Базовый интерфейс
interface User {
  id: number;
  name: string;
  email: string;
  role: Role;
  isActive: boolean;
  createdAt: Date;
}

// Опциональные поля
interface UserProfile {
  bio?: string;           // может быть undefined
  avatar?: string | null;
  phone?: string;
}

// Readonly поля
interface Config {
  readonly apiUrl: string;
  readonly appName: string;
  readonly version: string;
}

// Наследование интерфейсов
interface AdminUser extends User, UserProfile {
  permissions: string[];
  lastLogin: Date;
}

// Или с помощью пересечения типов
type SuperUser = User & UserProfile & { permissions: string[] };
```

### Type Aliases

```typescript
// Простой alias
type UserId = string | number;
type Status = 'active' | 'inactive' | 'banned';
type Callback = (data: User) => void;

// Union types (объединение)
type Result<T> = { success: true; data: T } | { success: false; error: string };

// Utility types
type PartialUser = Partial<User>;       // все поля опциональны
type RequiredUser = Required<User>;     // все поля обязательны
type ReadonlyUser = Readonly<User>;     // все поля readonly
type UserWithoutId = Omit<User, 'id'>;  // все кроме id
type UserNameAndEmail = Pick<User, 'name' | 'email'>; // только эти поля
type UserOrNull = User | null;
type UserRecord = Record<string, User>; // { [key: string]: User }
```

### Interface vs Type

```typescript
// Interface — может быть расширен
interface Animal { name: string }
interface Animal { age: number } // объединение! name + age

// Type — не может быть расширен (но может использовать Union/Intersection)
type Animal = { name: string };
// type Animal = { age: number }; // Ошибка!

// Когда использовать:
// Interface: объекты, классы, публичные API
// Type: Union, Intersection, Utility типы, примитивы
```

### Ключевые выводы

- TypeScript — основа Angular, без него не обойтись
- `interface` для контрактов данных (User, Config)
- `type` для Union, Utility типов, сложных комбинаций
- Используйте `Readonly`, `Partial`, `Omit`, `Pick` — они повсюду в Angular
- `Enum` для фиксированных наборов значений

### 🏠 Домашнее задание

1. **Создайте интерфейс** `Product` с полями: id, name, price, category, inStock
2. **Создайте тип** `ProductStatus = 'available' | 'out_of_stock' | 'discontinued'`
3. **Используйте Utility типы**:
   - `Partial<Product>` для формы обновления
   - `Pick<Product, 'id' | 'name'>` для списка
   - `Omit<Product, 'id'>` для создания нового товара
4. **Создайте enum** `ProductCategory` с 3-4 категориями

📤 **Формат сдачи**: Файл `types.ts` со всеми типами и интерфейсами.
MARKER,
        ],
        [
            'title' => '2.2 Декораторы и метаданные',
            'slug' => 'angular-2-2-dekoratory',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'MARKER'
## Декораторы и метаданные в Angular

### Что такое декораторы

Декораторы — это специальные функции, которые добавляют метаданные к классам, методам, свойствам. Angular использует их для всех своих строительных блоков.

### Встроенные декораторы Angular

```typescript
// ===== Классовые декораторы =====
@Component({ ... })       // компонент
@Directive({ ... })       // директива
@Pipe({ ... })            // пайп
@Injectable({ ... })      // сервис
@NgModule({ ... })        // модуль

// ===== Декораторы свойств =====
@Input() user: User;          // входное свойство
@Output() click = new EventEmitter();  // выходное событие
@ViewChild('myRef') el!: ElementRef;   // доступ к дочернему элементу
@ViewChildren('items') items!: QueryList<ElementRef>;
@ContentChild('projected') content!: ElementRef;
@HostBinding('class.active') isActive = false;  // привязка к host

// ===== Декораторы методов =====
@HostListener('click', ['$event']) onClick(event: MouseEvent) { }
```

### @Component — самый важный декоратор

```typescript
@Component({
  // Обязательные
  selector: 'app-user-card',     // CSS селектор
  template: `...`,               // inline шаблон (или templateUrl)
  standalone: true,              // режим standalone

  // Опциональные
  imports: [CommonModule],
  providers: [UserService],
  styles: ['...'],              // inline стили (или styleUrl)
  changeDetection: ChangeDetectionStrategy.OnPush,
  encapsulation: ViewEncapsulation.Emulated,
  animations: [fadeAnimation],
})
```

### @Injectable — регистрация сервиса

```typescript
@Injectable({
  providedIn: 'root'        // сервис доступен во всём приложении
  // providedIn: UserModule  // только в модуле
  // providedIn: 'platform'  // в одном экземпляре на платформу
})
export class UserService { }

// Альтернативная регистрация через providers
@Component({
  providers: [UserService]  // новый экземпляр для каждого компонента
})
```

### Кастомный декоратор (для примера)

```typescript
function LogMethod(target: any, propertyKey: string, descriptor: PropertyDescriptor) {
  const originalMethod = descriptor.value;

  descriptor.value = function (...args: any[]) {
    console.log(`[LOG] ${propertyKey} called with:`, args);
    return originalMethod.apply(this, args);
  };

  return descriptor;
}

class Calculator {
  @LogMethod
  add(a: number, b: number): number {
    return a + b;
  }
}

const calc = new Calculator();
calc.add(2, 3); // [LOG] add called with: [2, 3]
```

### Ключевые выводы

- Декораторы — метаданные для Angular
- @Component, @Directive, @Pipe, @Injectable — основные
- @Input, @Output, @ViewChild — для взаимодействия
- providedIn: 'root' — синглтон сервис
- Кастомные декораторы — продвинутая техника

### 🏠 Домашнее задание

1. **Создайте сервис** с декоратором `@Injectable({ providedIn: 'root' })`
2. **Используйте декораторы** в компоненте:
   - `@Input()` для получения данных
   - `@Output()` с `EventEmitter` для отправки событий
   - `@HostListener('click')` для обработки клика
3. **Практика**: создайте кастомный декоратор `@Log` для логирования вызовов методов

📤 **Формат сдачи**: Код сервиса, компонента и кастомного декоратора.
MARKER,
        ],
        [
            'title' => '2.3 Generics (обобщения)',
            'slug' => 'angular-2-3-generics',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
            'content' => <<<'MARKER'
## Generics в Angular

### Зачем нужны дженерики

Дженерики позволяют создавать компоненты, сервисы и функции, которые работают с **любым типом** данных, сохраняя типовую безопасность.

### Дженерики в сервисах

```typescript
// Типизированный HTTP-сервис
@Injectable({ providedIn: 'root' })
export class ApiService<T> {
  constructor(private http: HttpClient) {}

  getAll(url: string): Observable<T[]> {
    return this.http.get<T[]>(url);
  }

  getById(url: string, id: number): Observable<T> {
    return this.http.get<T>(`${url}/${id}`);
  }

  create(url: string, item: T): Observable<T> {
    return this.http.post<T>(url, item);
  }

  update(url: string, id: number, item: Partial<T>): Observable<T> {
    return this.http.put<T>(`${url}/${id}`, item);
  }

  delete(url: string, id: number): Observable<void> {
    return this.http.delete<void>(`${url}/${id}`);
  }
}

// Использование
interface User { id: number; name: string; email: string; }
const userService = new ApiService<User>(http);
userService.getAll('/api/users').subscribe(users => {
  // users: User[] — полная типизация!
});
```

### Дженерики в компонентах

```typescript
// Абстрактный компонент для списков
@Component({
  template: `
    <div *ngFor="let item of items">
      <ng-container [ngTemplateOutlet]="itemTemplate"
                    [ngTemplateOutletContext]="{ $implicit: item }">
      </ng-container>
    </div>
  `
})
export class ListComponent<T> {
  @Input() items: T[] = [];

  // Content projection через шаблон
  @ContentChild(TemplateRef) itemTemplate!: TemplateRef<{ $implicit: T }>;
}

// Использование
// <app-list [items]="users">
//   <ng-template let-user>{{ user.name }}</ng-template>
// </app-list>
```

### Дженерики в пайпах

```typescript
@Pipe({ name: 'filter' })
export class FilterPipe<T> implements PipeTransform {
  transform(items: T[], predicate: (item: T) => boolean): T[] {
    return items.filter(predicate);
  }
}

// Использование
// <div *ngFor="let user of users | filter: isActive">
```

### Встроенные дженерики Angular

```typescript
// Observable<T>
const obs: Observable<User> = http.get<User>('/api/users');

// Subject<T>, BehaviorSubject<T>, ReplaySubject<T>
const subject = new BehaviorSubject<User | null>(null);

// EventEmitter<T>
@Output() userSelected = new EventEmitter<User>();

// FormControl<T>
const nameControl = new FormControl<string>('');

// Signal<T>
const count = signal<number>(0);
const user = signal<User | null>(null);

// QueryList<T>
@ViewChildren(UserComponent) users!: QueryList<UserComponent>;

// TrackByFunction<T>
trackByFn: TrackByFunction<User> = (index, user) => user.id;
```

### Ограничения дженериков

```typescript
// Ограничение по extends
interface HasId {
  id: number | string;
}

class Repository<T extends HasId> {
  private items: T[] = [];

  findById(id: T['id']): T | undefined {
    return this.items.find(item => item.id === id);
  }
}

// Множественные ограничения
class Service<T extends HasId & { name: string }> { }
```

### Ключевые выводы

- Дженерики — TypeScript, не JavaScript (стираются в рантайме)
- Observable<T>, Signal<T>, FormControl<T> — везде в Angular
- Создавайте типизированные сервисы и компоненты
- Используйте extends для ограничений
- Utility типы (Partial, Omit, Pick) — тоже дженерики

### 🏠 Домашнее задание

1. **Создайте типизированный HTTP-сервис** `ApiService<T>` с методами CRUD
2. **Создайте интерфейс** `User` и используйте его с вашим сервисом
3. **Добавьте ограничения**: создайте `Repository<T extends HasId>`
4. **Ответьте**:
   - Почему дженерики называются "стираемыми" в TypeScript?
   - Как `Partial<T>` отличается от `Omit<T, K>`?

📤 **Формат сдачи**: Полный код `ApiService<T>` и пример использования с `User`.
MARKER,
        ],
        [
            'title' => '2.4 Utility типы и продвинутый TypeScript',
            'slug' => 'angular-2-4-utility-types',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
            'content' => <<<'MARKER'
## Utility типы и продвинутый TypeScript

### Встроенные Utility Types

```typescript
interface User {
  id: number;
  name: string;
  email: string;
  role: 'admin' | 'user';
  createdAt: Date;
}

// Partial — все поля опциональны
const partialUser: Partial<User> = { name: 'Иван' };

// Required — все поля обязательны
const fullUser: Required<Partial<User>> = {
  id: 1, name: 'Иван', email: 'i@m.com', role: 'admin', createdAt: new Date()
};

// Readonly — все поля только для чтения
const readonlyUser: Readonly<User> = { ... };

// Pick — выбрать поля
type UserPreview = Pick<User, 'id' | 'name'>;

// Omit — исключить поля
type CreateUserDto = Omit<User, 'id' | 'createdAt'>;

// Record — словарь
const usersById: Record<number, User> = {};
usersById[1] = { id: 1, name: 'Иван', ... };

// Extract / Exclude
type Roles = 'admin' | 'user' | 'moderator';
type AdminRole = Extract<Roles, 'admin'>;  // 'admin'
type NonAdmin = Exclude<Roles, 'admin'>;   // 'user' | 'moderator'

// NonNullable
type MaybeUser = User | null | undefined;
type DefiniteUser = NonNullable<MaybeUser>;  // User

// ReturnType / Parameters
function createUser(name: string, age: number): User { ... }
type CreateUserParams = Parameters<typeof createUser>;  // [string, number]
type CreateUserResult = ReturnType<typeof createUser>;  // User
```

### Типизация HTTP-ответов

```typescript
// Общий тип ответа API
interface ApiResponse<T> {
  data: T;
  total?: number;
  page?: number;
  perPage?: number;
}

interface ApiError {
  message: string;
  code: number;
  errors?: Record<string, string[]>;
}

// Union тип для результата
type ApiResult<T> = ApiResponse<T> | ApiError;

// Типизированный HTTP
getUsers(): Observable<ApiResponse<User[]>> {
  return this.http.get<ApiResponse<User[]>>('/api/users');
}
```

### Типизация форм

```typescript
interface LoginForm {
  email: string;
  password: string;
  remember: boolean;
}

// FormGroup с типизацией (Angular 14+)
loginForm = new FormGroup<Form<LoginForm>>({
  email: new FormControl('', { nonNullable: true, validators: [Validators.email] }),
  password: new FormControl('', { nonNullable: true, validators: [Validators.minLength(8)] }),
  remember: new FormControl(false, { nonNullable: true }),
});

// Контроллер даёт типизированный value
const value: LoginForm = this.loginForm.value; // строгий тип!
```

### Type Guards

```typescript
// Пользовательский type guard
function isApiResponse<T>(result: ApiResult<T>): result is ApiResponse<T> {
  return 'data' in result;
}

// Использование
function handleResult<T>(result: ApiResult<T>): void {
  if (isApiResponse(result)) {
    console.log(result.data); // TS знает, что это ApiResponse
  } else {
    console.log(result.message); // TS знает, что это ApiError
  }
}

// Angular: async pipe + guard
// <div *ngIf="user$ | async as user">
//   {{ user.name }}
// </div>
```

### Типизация событий

```typescript
// Строгая типизация EventEmitter
@Output() userCreated = new EventEmitter<User>();
@Output() itemDeleted = new EventEmitter<number>();
@Output() formSubmitted = new EventEmitter<LoginForm>();

// $event в шаблоне получает правильный тип
// <app-user-form (userCreated)="onUserCreated($event)">
// onUserCreated(user: User) — TS знает тип!
```

### Ключевые выводы

- Partial, Pick, Omit, Record — незаменимы в Angular
- Строгая типизация форм через FormGroup<T>
- Union типы для API ответов
- Type Guards для сужения типов
- EventEmitter всегда типизирован

### 🏠 Домашнее задание

1. **Создайте Union тип** `ApiResult<T>` как в уроке
2. **Напишите Type Guard** `isApiResponse<T>()` который проверяет наличие поля `data`
3. **Создайте типизированную форму** `LoginForm` и `FormGroup<Form<LoginForm>>`
4. **Эксперимент**: попробуйте `ReturnType<typeof fetch>` — что вы получите?

📤 **Формат сдачи**: Файл `utility-types.ts` со всеми типами, guards и примерами.
MARKER,
        ],

        // ===== MODULE 2 QUIZ =====
        [
            'title' => '📝 Тест: TypeScript для Angular',
            'slug' => 'quiz-angular-2-typescript',
            'type' => 'quiz',
            'sort_order' => 11,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 2: TypeScript для Angular',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой декоратор используется для сервиса?', 'type' => 'single', 'options' => ['@Component', '@Injectable', '@Service', '@Directive'], 'correct_answer' => 1, 'explanation' => '@Injectable — для классов сервисов в DI.', 'xp' => 5],
                    ['question' => 'Как сделать все поля интерфейса опциональными?', 'type' => 'single', 'options' => ['Required<T>', 'Partial<T>', 'Optional<T>', 'Pick<T>'], 'correct_answer' => 1, 'explanation' => 'Partial<T> делает все поля опциональными.', 'xp' => 10],
                    ['question' => 'Что делает Omit<User, "id">?', 'type' => 'single', 'options' => ['Удаляет id из объекта', 'Создаёт тип без поля id', 'Добавляет id', 'Делает id опциональным'], 'correct_answer' => 1, 'explanation' => 'Omit создаёт новый тип без указанных полей.', 'xp' => 10],
                    ['question' => 'Какой тип у Observable<User[]>?', 'type' => 'single', 'options' => ['Массив пользователей', 'Поток массивов пользователей', 'Пользовательский массив', 'Асинхронный массив'], 'correct_answer' => 1, 'explanation' => 'Observable<User[]> — поток, который может выдать массив пользователей.', 'xp' => 10],
                    ['question' => 'Что делает @HostListener?', 'type' => 'single', 'options' => ['Слушает события на хосте', 'Слушает события на элементе', 'Создаёт слушателя', 'Удаляет слушателя'], 'correct_answer' => 1, 'explanation' => '@HostListener слушает события на DOM-элементе компонента.', 'xp' => 10],
                    ['question' => 'Для чего нужен providedIn: "root"?', 'type' => 'single', 'options' => ['Регистрирует сервис в корневом модуле', 'Создаёт корневой компонент', 'Указывает корневой роут', 'Удаляет сервис'], 'correct_answer' => 0, 'explanation' => 'providedIn: "root" — сервис-синглтон на всё приложение.', 'xp' => 10],
                    ['question' => 'Какой utility тип создаёт тип из нескольких полей?', 'type' => 'single', 'options' => ['Pick', 'Omit', 'Partial', 'Extract'], 'correct_answer' => 0, 'explanation' => 'Pick<T, K> выбирает указанные поля K из T.', 'xp' => 10],
                    ['question' => 'Что такое type guard?', 'type' => 'single', 'options' => ['Тип для Guard', 'Функция сужения типа', 'Тип защиты', 'Декоратор'], 'correct_answer' => 1, 'explanation' => 'Type guard — функция, которая сужает тип в условном блоке.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 3: КОМПОНЕНТЫ И ШАБЛОНЫ (6 lessons) =====================
        [
            'title' => '3.1 Data Binding: интерполяция, property, event, two-way',
            'slug' => 'angular-3-1-data-binding',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'MARKER'
## Data Binding в Angular

### 4 вида привязки данных

```
Компонент (TS) → Шаблон (HTML):   {{ интерполяция }}, [property binding]
Шаблон (HTML) → Компонент (TS):   (event binding) = "method()"
Оба направления:                  [(two-way binding)]
```

### 1. Интерполяция {{ }}

```typescript
@Component({
  template: `
    <h1>{{ title }}</h1>
    <p>{{ description }}</p>
    <p>Сумма: {{ a + b }}</p>
    <p>Имя: {{ user.name }}</p>
    <p>Статус: {{ isActive ? 'Активен' : 'Неактивен' }}</p>

    <!-- Вызов метода (будет вызываться каждый цикл проверки!) -->
    <p>{{ getFullName() }}</p>

    <!-- Pipe -->
    <p>{{ price | currency:'RUB' }}</p>
    <p>{{ createdAt | date:'medium' }}</p>
  `
})
export class AppComponent {
  title = 'Angular';
  description = 'Фреймворк от Google';
  a = 10;
  b = 20;
  user = { name: 'Иван' };
  isActive = true;
  price = 999.99;
  createdAt = new Date();

  getFullName(): string {
    return 'Иван Петров';
  }
}
```

### 2. Property Binding [ ]

```typescript
@Component({
  template: `
    <!-- Стандартные HTML-свойства -->
    <img [src]="user.avatarUrl">
    <button [disabled]="isLoading">
      {{ isLoading ? 'Загрузка...' : 'Отправить' }}
    </button>
    <input [value]="user.name" [placeholder]="placeholder">

    <!-- Атрибуты HTML -->
    <div [attr.aria-label]="label">
    <table [attr.colspan]="colspan">

    <!-- CSS-классы -->
    <div [class.active]="isActive">
    <div [class]="classExpr">
    <div [class]="{ active: isActive, disabled: !isEnabled }">

    <!-- Стили -->
    <div [style.color]="textColor">
    <div [style]="styleObj">
    <div [style]="{ color: 'red', fontSize: '16px' }">

    <!-- Angular директивы -->
    <input [ngModel]="user.name">
    <router-outlet></router-outlet>
  `
})
export class AppComponent {
  isLoading = true;
  user = { name: 'Иван', avatarUrl: 'assets/avatar.png' };
  placeholder = 'Введите имя...';
  label = 'Закрыть';
  colspan = 2;
  isActive = false;
  classExpr = 'container main';
  textColor = 'red';
  styleObj = { color: 'red', 'font-size': '16px' };
}
```

### 3. Event Binding ( )

```typescript
@Component({
  template: `
    <!-- Мышь -->
    <button (click)="onSave()">Сохранить</button>
    <div (mouseenter)="onHover()" (mouseleave)="onLeave()">Hover</div>
    <div (mousedown)="onMouseDown($event)" (mouseup)="onMouseUp()">

    <!-- Клавиатура -->
    <input (keyup)="onKeyup($event)">
    <input (keyup.enter)="onEnter()">
    <input (keyup.escape)="onCancel()">

    <!-- Фокус -->
    <input (focus)="onFocus()" (blur)="onBlur()">

    <!-- Формы -->
    <form (ngSubmit)="onSubmit()">
    <select (change)="onChange($event)">

    <!-- Скролл -->
    <div (scroll)="onScroll($event)">
  `
})
export class AppComponent {
  onSave(): void { /* ... */ }
  onHover(): void { /* ... */ }
  onLeave(): void { /* ... */ }
  onMouseDown(event: MouseEvent): void { console.log(event.clientX); }
  onKeyup(event: KeyboardEvent): void { console.log((event.target as HTMLInputElement).value); }
  onEnter(): void { console.log('Enter!'); }
  onCancel(): void { /* ... */ }
  onFocus(): void { /* ... */ }
  onBlur(): void { /* ... */ }
  onSubmit(): void { /* ... */ }
  onChange(event: Event): void { /* ... */ }
  onScroll(event: Event): void { /* ... */ }
}
```

### 4. Two-way Binding [( )]

```html
<!-- ngModel — самый частый пример -->
<input [(ngModel)]="user.name">

<!-- Эквивалентная запись: -->
<input [ngModel]="user.name" (ngModelChange)="user.name = $event">

<!-- Кастомный two-way binding -->
<app-counter [(count)]="parentCount"></app-counter>

<!-- Компонент counter -->
@Component({
  selector: 'app-counter',
  template: `
    <button (click)="decrement()">-</button>
    <span>{{ count }}</span>
    <button (click)="increment()">+</button>
  `
})
export class CounterComponent {
  @Input() count = 0;
  @Output() countChange = new EventEmitter<number>();

  increment(): void {
    this.count++;
    this.countChange.emit(this.count);
  }

  decrement(): void {
    this.count--;
    this.countChange.emit(this.count);
  }
}
```

### Приоритет binding

```html
<!-- Правильный порядок обработки Angular -->
<input
  [value]="user.name"          // 1. Property binding
  (input)="onInput($event)"    // 2. Event binding
  [(ngModel)]="user.name">     // 3. Two-way (сокращение 1+2)
```

### ⚠️ Типичные ошибки

```html
<!-- ❌ Ошибка: событие без скобок -->
<button click="onSave()">Сохранить</button>

<!-- ✅ Правильно -->
<button (click)="onSave()">Сохранить</button>

<!-- ❌ Ошибка: интерполяция в атрибуте -->
<img src="{{ user.avatarUrl }}">

<!-- ✅ Правильно: property binding -->
<img [src]="user.avatarUrl">

<!-- ❌ Ошибка: забыли скобки у ngModel -->
<input ngModel="user.name">
```

### Ключевые выводы

- `{{ }}` — вывод данных (односторонний, TS → HTML)
- `[ ]` — property binding (TS → HTML, для атрибутов)
- `( )` — event binding (HTML → TS, для событий)
- `[( )]` — two-way binding (ngModel)
- `$event` — объект события в обработчике

### 🏠 Домашнее задание

1. **Создайте компонент** со всеми 4 видами binding:
   - `{{ }}` — интерполяция для заголовка
   - `[src]` — property binding для картинки
   - `(click)` — event binding для кнопки
   - `[(ngModel)]` — two-way binding для input
2. **Добавьте кнопку** которая показывает/скрывает блок через `*ngIf`
3. **Эксперимент**: что произойдёт если написать `<img src="{{ url }}">` вместо `[src]="url"`?

📤 **Формат сдачи**: Полный код компонента + скриншот.
MARKER,
        ],
        [
            'title' => '3.2 Структурные директивы (ngIf, ngFor, ngSwitch)',
            'slug' => 'angular-3-2-strukturnye-direktivy',
            'type' => 'text',
            'sort_order' => 13,
            'is_free' => false,
            'content' => <<<'MARKER'
## Структурные директивы

Структурные директивы изменяют **структуру DOM** — добавляют, удаляют или заменяют элементы.

### *ngIf — условный рендеринг

```html
<!-- Базовый ngIf -->
<div *ngIf="isLoggedIn">
  Добро пожаловать, {{ user.name }}!
</div>

<!-- ngIf с else -->
<div *ngIf="isLoggedIn; else loginBlock">
  Профиль пользователя
</div>
<ng-template #loginBlock>
  <a href="/login">Войти</a>
</ng-template>

<!-- ngIf с then и else -->
<div *ngIf="isLoggedIn; then profileBlock; else loginBlock"></div>
<ng-template #profileBlock>Профиль</ng-template>
<ng-template #loginBlock>Вход</ng-template>

<!-- ngIf с as (для async pipe) -->
<div *ngIf="user$ | async as user">
  <h2>{{ user.name }}</h2>
  <p>{{ user.email }}</p>
</div>

<!-- Сравнение: *ngIf vs hidden -->
<!-- *ngIf — удаляет из DOM (лучше) -->
<div *ngIf="isVisible">Удаляется из DOM</div>

<!-- [hidden] — скрывает CSS (хуже, элемент в DOM) -->
<div [hidden]="!isVisible">Только скрывается CSS</div>
```

### *ngFor — цикл

```html
<!-- Базовый ngFor -->
<div *ngFor="let user of users">
  {{ user.name }}
</div>

<!-- С индексом -->
<div *ngFor="let user of users; let i = index">
  {{ i + 1 }}. {{ user.name }}
</div>

<!-- Полный контекст -->
<div *ngFor="
  let user of users;
  let i = index;
  let first = first;
  let last = last;
  let even = even;
  let odd = odd;
  let count = count;
">
  <div [class.first]="first" [class.last]="last">
    {{ even ? 'Чётный' : 'Нечётный' }} #{{ i + 1 }} из {{ count }}
  </div>
</div>

<!-- TrackBy — оптимизация производительности -->
<div *ngFor="let user of users; trackBy: trackByUserId">
  {{ user.name }}
</div>

<!-- trackBy функция в компоненте -->
trackByUserId(index: number, user: User): number {
  return user.id; // Angular использует id для отслеживания
}

<!-- ngFor с filter pipe -->
<div *ngFor="let user of users | filter: isActive">
```

### *ngSwitch — переключатель

```html
<div [ngSwitch]="user.role">
  <div *ngSwitchCase="'admin'">🔧 Администратор</div>
  <div *ngSwitchCase="'moderator'">🛡️ Модератор</div>
  <div *ngSwitchCase="'user'">👤 Пользователь</div>
  <div *ngSwitchDefault>❓ Неизвестная роль</div>
</div>

<!-- ngSwitch с разными типами -->
<div [ngSwitch]="status">
  <div *ngSwitchCase="200">✅ OK</div>
  <div *ngSwitchCase="404">❌ Not Found</div>
  <div *ngSwitchCase="500">💥 Server Error</div>
  <div *ngSwitchDefault>⚠️ Unknown Status</div>
</div>
```

### ng-template и ng-container

```html
<!-- ng-template — фрагмент шаблона (не рендерится) -->
<ng-template #loading>
  <div class="spinner">Загрузка...</div>
</ng-template>

<!-- Использование -->
<div *ngIf="data; else loading">
  {{ data }}
</div>

<!-- ng-container — логический контейнер (не добавляет div!) -->
<ng-container *ngFor="let user of users">
  <div *ngIf="user.isActive">
    {{ user.name }}
  </div>
</ng-container>

<!-- ngTemplateOutlet — динамический шаблон -->
<ng-container
  [ngTemplateOutlet]="itemTemplate"
  [ngTemplateOutletContext]="{ $implicit: currentUser }">
</ng-container>
```

### Кастомная структурная директива

```typescript
@Directive({
  selector: '[appHasPermission]',
  standalone: true
})
export class HasPermissionDirective {
  private hasView = false;

  constructor(
    private templateRef: TemplateRef<any>,
    private viewContainer: ViewContainerRef,
    private authService: AuthService
  ) {}

  @Input() set appHasPermission(permission: string) {
    if (this.authService.hasPermission(permission)) {
      if (!this.hasView) {
        this.viewContainer.createEmbeddedView(this.templateRef);
        this.hasView = true;
      }
    } else {
      this.viewContainer.clear();
      this.hasView = false;
    }
  }
}

// Использование
// <div *appHasPermission="'admin'">Только для администраторов</div>
```

### Ключевые выводы

- `*ngIf` — условное отображение (с else, then)
- `*ngFor` — циклы с полным контекстом (index, first, last, even, odd)
- `trackBy` — обязателен для больших списков
- `*ngSwitch` — переключатель по значению
- `ng-container` — логический контейнер без DOM-узла
- `ng-template` — фрагмент шаблона

### 🏠 Домашнее задание

1. **Создайте список задач (Todo list)** используя `*ngFor`:
   - Массив задач с названием и статусом
   - Отображайте только активные задачи через `*ngIf`
   - Используйте `trackBy` для оптимизации
2. **Добавьте переключатель** ролей через `*ngSwitch`
3. **Создайте ng-container** для группировки элементов без лишних div

📤 **Формат сдачи**: Полный код компонента со списком задач.
MARKER,
        ],
        [
            'title' => '3.3 Взаимодействие компонентов: @Input, @Output',
            'slug' => 'angular-3-3-input-output',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
            'content' => <<<'MARKER'
## Взаимодействие компонентов: @Input, @Output

### @Input — данные от родителя к дочернему

```typescript
// Дочерний компонент
@Component({
  selector: 'app-user-card',
  template: `
    <div class="card" [class.expanded]="expanded">
      <h3>{{ user.name }}</h3>
      <p>{{ user.email }}</p>
      <p *ngIf="showDetails">{{ user.bio }}</p>
    </div>
  `
})
export class UserCardComponent {
  // Обязательный Input (Angular 16+)
  @Input({ required: true }) user!: User;

  // Input с алиасом
  @Input('showDetails') expanded = false;

  // Input с setter (валидация)
  @Input()
  set variant(value: 'small' | 'large') {
    this._variant = value;
    this.cardClass = `card-${value}`;
  }
  get variant(): 'small' | 'large' {
    return this._variant;
  }
  private _variant: 'small' | 'large' = 'small';
  cardClass = 'card-small';
}

// Родитель использует:
// <app-user-card [user]="selectedUser" [showDetails]="true"></app-user-card>
```

### @Output — события от дочернего к родителю

```typescript
// Дочерний компонент
@Component({
  selector: 'app-user-form',
  template: `
    <form (ngSubmit)="onSubmit()">
      <input [(ngModel)]="user.name" name="name">
      <button type="submit">Сохранить</button>
      <button type="button" (click)="onCancel()">Отмена</button>
    </form>
  `
})
export class UserFormComponent {
  @Input() user: User = { name: '', email: '' };

  // Базовый Output
  @Output() saved = new EventEmitter<User>();

  // Output с алиасом
  @Output('cancelled') cancel = new EventEmitter<void>();

  // Output с Observable
  @Output() formDirty = new Observable<boolean>(
    (observer) => {
      // ручное управление
    }
  );

  onSubmit(): void {
    this.saved.emit(this.user);
  }

  onCancel(): void {
    this.cancel.emit();
  }
}

// Родитель слушает:
// <app-user-form
//   [user]="currentUser"
//   (saved)="onUserSaved($event)"
//   (cancelled)="onCancel()">
// </app-user-form>
```

### Сложные сценарии

```typescript
// Передача шаблона через Content Projection
@Component({
  selector: 'app-card',
  template: `
    <div class="card">
      <div class="card-header">
        <ng-content select="[cardTitle]"></ng-content>
      </div>
      <div class="card-body">
        <ng-content></ng-content>
      </div>
      <div class="card-footer">
        <ng-content select="[cardActions]"></ng-content>
      </div>
    </div>
  `
})
export class CardComponent { }

// Использование:
// <app-card>
//   <span cardTitle>Заголовок</span>
//   <p>Основной контент</p>
//   <div cardActions>
//     <button (click)="save()">Сохранить</button>
//   </div>
// </app-card>
```

### Communication Patterns

```typescript
// 1. @Input/@Output — прямая связь
// 2. Service + Subject — для несвязанных компонентов
// 3. @ViewChild — доступ к дочернему API
// 4. ContentChild — доступ к проецированному контенту
// 5. Router — передача через параметры

// Service Pattern
@Injectable({ providedIn: 'root' })
export class CommunicationService {
  private userSelected = new Subject<User>();
  userSelected$ = this.userSelected.asObservable();

  selectUser(user: User): void {
    this.userSelected.next(user);
  }
}

// Компонент А
export class UserListComponent {
  constructor(private comm: CommunicationService) {}

  onUserClick(user: User): void {
    this.comm.selectUser(user);
  }
}

// Компонент Б (не связан с А!)
export class UserDetailComponent implements OnInit {
  constructor(private comm: CommunicationService) {}

  ngOnInit(): void {
    this.comm.userSelected$.subscribe(user => {
      this.loadUser(user.id);
    });
  }
}
```

### Ключевые выводы

- `@Input({ required: true })` — обязательные входные данные
- `@Output()` — события с EventEmitter
- Используйте алиасы для публичного API
- Content Projection для гибких компонентов
- Service + Subject для сложной коммуникации
- Не злоупотребляйте @Input/@Output (максимум 5-6)

### 🏠 Домашнее задание

1. **Создайте компонент** `product-card`:
   - `@Input({ required: true }) product!: Product`
   - `@Output() addToCart = new EventEmitter<Product>()`
   - `@Output() viewDetails = new EventEmitter<number>()`
2. **Создайте родительский компонент** который:
   - Передаёт товары в `product-card`
   - Обрабатывает события `(addToCart)` и `(viewDetails)`
3. **Используйте Service + Subject** для коммуникации между несвязанными компонентами

📤 **Формат сдачи**: Код всех компонентов + сервиса.
MARKER,
        ],
        [
            'title' => '3.4 ng-content и Content Projection',
            'slug' => 'angular-3-4-content-projection',
            'type' => 'text',
            'sort_order' => 15,
            'is_free' => false,
            'content' => <<<'MARKER'
## Content Projection (ng-content)

### Что такое Content Projection

Content Projection — механизм, позволяющий вставлять контент из родительского компонента в дочерний. Это аналог `children`/`slots` в React/Vue.

### Базовая проекция

```typescript
// Компонент-обёртка
@Component({
  selector: 'app-card',
  template: `
    <div class="card">
      <ng-content></ng-content>
    </div>
  `
})
export class CardComponent { }

// Использование:
// <app-card>
//   <h2>Заголовок</h2>
//   <p>Контент карточки</p>
// </app-card>
```

### Мульти-слот проекция (select)

```typescript
@Component({
  selector: 'app-panel',
  template: `
    <div class="panel">
      <header>
        <ng-content select="[panelHeader]"></ng-content>
      </header>
      <main>
        <ng-content select="[panelBody]"></ng-content>
      </main>
      <footer>
        <ng-content select="[panelFooter]"></ng-content>
      </footer>
    </div>
  `,
  styles: [`
    header { background: #f0f0f0; padding: 10px; }
    main { padding: 15px; }
    footer { background: #f0f0f0; padding: 10px; text-align: right; }
  `]
})
export class PanelComponent { }

// Использование:
// <app-panel>
//   <div panelHeader>✏️ Редактирование пользователя</div>
//   <div panelBody>
//     <input [(ngModel)]="user.name">
//   </div>
//   <div panelFooter>
//     <button (click)="save()">Сохранить</button>
//   </div>
// </app-panel>
```

### Conditional Content Projection

```typescript
// Отображение заголовка только если есть контент
@Component({
  selector: 'app-card',
  template: `
    <div class="card">
      <div class="header" *ngIf="hasHeader">
        <ng-content select="[cardHeader]"></ng-content>
      </div>
      <div class="body">
        <ng-content></ng-content>
      </div>
    </div>
  `
})
export class CardComponent {
  @ContentChild('cardHeader') header?: ElementRef;
  get hasHeader(): boolean {
    return !!this.header;
  }
}
```

### ngProjectAs — смена селектора

```html
<!-- Проблема: структурная директива меняет селектор -->
<app-card>
  <div *ngIf="isAdmin" cardHeader>Админ панель</div>
</app-card>
<!-- Angular не видит cardHeader из-за *ngIf -->

<!-- Решение: ngProjectAs -->
<app-card>
  <div *ngIf="isAdmin" ngProjectAs="[cardHeader]">Админ панель</div>
</app-card>
```

### ContentChild и ContentChildren

```typescript
@Component({
  selector: 'app-tabs',
  template: `
    <div class="tabs">
      <div class="tab-headers">
        <button *ngFor="let tab of tabs; let i = index"
                (click)="selectTab(i)"
                [class.active]="selectedIndex === i">
          {{ tab.title }}
        </button>
      </div>
      <div class="tab-content">
        <ng-content></ng-content>
      </div>
    </div>
  `
})
export class TabsComponent implements AfterContentInit {
  @ContentChildren(TabComponent) tabs!: QueryList<TabComponent>;
  selectedIndex = 0;

  ngAfterContentInit(): void {
    this.selectTab(0);
  }

  selectTab(index: number): void {
    this.selectedIndex = index;
    this.tabs.forEach((tab, i) => tab.active = i === index);
  }
}

// TabComponent
@Component({
  selector: 'app-tab',
  template: '<div *ngIf="active"><ng-content></ng-content></div>'
})
export class TabComponent {
  @Input() title = '';
  active = false;
}

// Использование:
// <app-tabs>
//   <app-tab title="Профиль">Контент профиля</app-tab>
//   <app-tab title="Настройки">Контент настроек</app-tab>
// </app-tabs>
```

### Ключевые выводы

- `<ng-content></ng-content>` — вставка контента
- `select="[selector]"` — мульти-слот проекция
- `@ContentChild` / `@ContentChildren` — доступ к проецированному контенту
- `ngProjectAs` — смена селектора при структурных директивах
- Content Projection — основа для компонентов-обёрток (карточки, модалки, табы)

### 🏠 Домашнее задание

1. **Создайте компонент-обёртку** `app-card` с мульти-слот проекцией:
   - `[cardHeader]` — заголовок
   - `[cardBody]` — основной контент
   - `[cardFooter]` — подвал
2. **Создайте компонент табов** `app-tabs` с `@ContentChildren`:
   - Каждый таб — отдельный `app-tab` компонент
   - Клик по заголовку переключает содержимое
3. **Используйте** эти компоненты на странице профиля

📤 **Формат сдачи**: Код всех компонентов + пример использования.
MARKER,
        ],
        [
            'title' => '3.5 ViewChild, ViewChildren, ContentChild',
            'slug' => 'angular-3-5-viewchild',
            'type' => 'text',
            'sort_order' => 16,
            'is_free' => false,
            'content' => <<<'MARKER'
## ViewChild, ViewChildren, ContentChild

### @ViewChild — доступ к одному элементу

```typescript
import { Component, ViewChild, ElementRef, AfterViewInit } from '@angular/core';

@Component({
  selector: 'app-login',
  template: `
    <input #emailInput type="email" placeholder="Email">
    <button #submitBtn (click)="onSubmit()">Войти</button>
    <app-alert #alert></app-alert>
  `
})
export class LoginComponent implements AfterViewInit {
  // Доступ к DOM-элементу
  @ViewChild('emailInput') emailInput!: ElementRef<HTMLInputElement>;

  // Доступ к компоненту
  @ViewChild('alert') alert!: AlertComponent;

  // Доступ по классу компонента
  @ViewChild(AlertComponent) alert2!: AlertComponent;

  // С опциями (read)
  @ViewChild('submitBtn', { read: ElementRef }) submitBtn!: ElementRef;

  ngAfterViewInit(): void {
    // Устанавливаем фокус на email
    this.emailInput.nativeElement.focus();

    // Вызываем метод компонента
    this.alert.show('Добро пожаловать!');
  }

  onSubmit(): void {
    this.alert.show('Отправка...');
  }
}
```

### @ViewChildren — доступ к нескольким элементам

```typescript
@Component({
  selector: 'app-todo-list',
  template: `
    <app-todo-item *ngFor="let item of items"
                   [item]="item"
                   (click)="onItemClick(item)">
    </app-todo-item>
  `
})
export class TodoListComponent implements AfterViewInit {
  items = ['Купить хлеб', 'Сделать Angular курс', 'Пойти спать'];

  @ViewChildren(TodoItemComponent) todoItems!: QueryList<TodoItemComponent>;

  ngAfterViewInit(): void {
    // QueryList — динамическая коллекция
    console.log(this.todoItems.length); // 3

    // Подписка на изменения
    this.todoItems.changes.subscribe(items => {
      console.log('Список изменился:', items.length);
    });
  }
}
```

### @ContentChild — доступ к проецированному контенту

```typescript
@Component({
  selector: 'app-card',
  template: `
    <div class="card">
      <div class="header" *ngIf="header">
        <ng-content select="[cardHeader]"></ng-content>
      </div>
      <div class="body">
        <ng-content></ng-content>
      </div>
    </div>
  `
})
export class CardComponent implements AfterContentInit {
  @ContentChild('cardHeader') header?: ElementRef;

  ngAfterContentInit(): void {
    // Вызывается ПОСЛЕ Content Projection
    if (this.header) {
      console.log('Header найден');
    }
  }
}

// Использование:
// <app-card>
//   <span #cardHeader>Заголовок</span>
//   <p>Тело карточки</p>
// </app-card>
```

### Статический vs Динамический режим

```typescript
@Component({...})
export class ExampleComponent {
  // static: true — доступен в ngOnInit (только для статических элементов!)
  @ViewChild('staticRef', { static: true }) staticEl!: ElementRef;

  // static: false — доступен в ngAfterViewInit (по умолчанию)
  @ViewChild('dynamicRef', { static: false }) dynamicEl!: ElementRef;

  ngOnInit(): void {
    // static: true — доступен
    console.log(this.staticEl?.nativeElement);
  }

  ngAfterViewInit(): void {
    // static: false — доступен
    console.log(this.dynamicEl?.nativeElement);
  }
}
```

### @ViewChild с декоратором { read }

```typescript
@Component({
  template: `
    <input #myInput>
    <app-counter #counter></app-counter>
  `
})
export class ExampleComponent {
  // ElementRef (по умолчанию для DOM)
  @ViewChild('myInput', { read: ElementRef }) input!: ElementRef;

  // Компонент (по умолчанию для Angular-компонентов)
  @ViewChild('counter', { read: CounterComponent }) counter!: CounterComponent;

  // ViewContainerRef
  @ViewChild('myInput', { read: ViewContainerRef }) vcr!: ViewContainerRef;
}
```

### Ключевые выводы

- `@ViewChild` — доступ к одному элементу/компоненту
- `@ViewChildren` — доступ к списку элементов (QueryList)
- `@ContentChild` — доступ к проецированному контенту
- `{ static: true }` — доступен в ngOnInit
- `{ static: false }` — доступен в ngAfterViewInit
- `changes` — Observable на QueryList для отслеживания изменений

### 🏠 Домашнее задание

1. **Создайте форму логина** с `@ViewChild`:
   - `@ViewChild('emailInput')` для установки фокуса
   - `@ViewChild('submitBtn', { read: ElementRef })`
2. **Добавьте @ViewChildren** для списка элементов с QueryList
3. **Эксперимент**: попробуйте получить доступ к ViewChild в `ngOnInit()` — что будет?
4. **Ответьте**:
   - В чём разница между `{ static: true }` и `{ static: false }`?
   - Когда использовать `@ContentChild` вместо `@ViewChild`?

📤 **Формат сдачи**: Код компонента с демонстрацией всех декораторов.
MARKER,
        ],
        [
            'title' => '3.6 Change Detection Strategy',
            'slug' => 'angular-3-6-change-detection',
            'type' => 'text',
            'sort_order' => 17,
            'is_free' => false,
            'content' => <<<'MARKER'
## Change Detection Strategy

### Что такое Change Detection

Change Detection — механизм, который Angular использует для синхронизации состояния компонента с DOM.

### Default Strategy

```typescript
@Component({
  selector: 'app-user',
  // Default — проверяет ВЕСЬ дерево при любом изменении
  changeDetection: ChangeDetectionStrategy.Default,
  template: `
    <p>{{ user.name }}</p>
    <p>{{ getFullName() }}</p>
  `
})
export class UserComponent {
  @Input() user!: User;

  // Будет вызываться при каждой проверке изменений!
  getFullName(): string {
    console.log('Вызвано!');
    return `${this.user.name} ${this.user.surname}`;
  }
}
```

### OnPush Strategy

```typescript
@Component({
  selector: 'app-user-on-push',
  changeDetection: ChangeDetectionStrategy.OnPush, // ← ОПТИМИЗАЦИЯ!
  template: `
    <p>{{ user.name }}</p>
    <p>{{ user.email }}</p>
    <button (click)="updateName()">Изменить имя</button>
  `
})
export class UserOnPushComponent {
  @Input() user!: User;

  updateName(): void {
    // Это НЕ сработает с OnPush, если не создать новый объект!
    this.user.name = 'Новое имя'; // ❌ Не обновит UI
  }

  // Правильно:
  updateNameCorrect(): void {
    this.user = { ...this.user, name: 'Новое имя' }; // ✅ Новый объект!
  }
}
```

### Когда OnPush срабатывает

```typescript
@Component({
  changeDetection: ChangeDetectionStrategy.OnPush
})
export class OnPushComponent {
  // OnPush проверяет компонент ТОЛЬКО когда:
  // 1. Изменился @Input (новая ссылка!)
  // 2. Сработало событие внутри компонента (click, input и т.д.)
  // 3. Async pipe получил новое значение
  // 4. Вызван ChangeDetectorRef.markForCheck() или detectChanges()
}
```

### ChangeDetectorRef

```typescript
@Component({
  changeDetection: ChangeDetectionStrategy.OnPush
})
export class AdminComponent {
  constructor(private cdr: ChangeDetectorRef) {}

  loadData(): void {
    this.http.get('/api/data').subscribe(data => {
      this.data = data;
      // Принудительно помечаем для проверки
      this.cdr.markForCheck();
    });
  }

  // Отключает проверку (для статических компонентов)
  detachCD(): void {
    this.cdr.detach();
  }

  // Ручная проверка
  manualCheck(): void {
    this.cdr.detectChanges();
  }

  // Возобновляет проверку
  reattachCD(): void {
    this.cdr.reattach();
  }
}
```

### Async Pipe — лучший друг OnPush

```typescript
@Component({
  changeDetection: ChangeDetectionStrategy.OnPush,
  template: `
    <!-- Async pipe автоматически trigger-ит change detection -->
    <div *ngIf="user$ | async as user">
      <h2>{{ user.name }}</h2>
      <p>{{ user.email }}</p>
    </div>

    <div *ngIf="loading$ | async">
      ⏳ Загрузка...
    </div>
  `
})
export class UserAsyncComponent {
  user$ = this.http.get<User>('/api/user');
  loading$ = new BehaviorSubject(true);

  constructor(private http: HttpClient) {
    this.user$.pipe(finalize(() => this.loading$.next(false))).subscribe();
  }
}
```

### Производительность: советы

```typescript
// 1. Всегда OnPush для компонентов с @Input
@Component({ changeDetection: ChangeDetectionStrategy.OnPush })

// 2. Используйте trackBy в ngFor
// <div *ngFor="let item of items; trackBy: trackByFn">

// 3. Избегайте методов в шаблонах
// ❌ <p>{{ getFullName() }}</p>
// ✅ <p>{{ userFullName }}</p>

// 4. Иммутабельность — создавайте новые объекты
updateUser(user: User): void {
  this.user = { ...user, name: 'Новое имя' };
}

// 5. Используйте async pipe — он автоматически управляет подписками
<div *ngIf="observable$ | async as data">

// 6. Отключайте проверку для статических компонентов
if (environment.production) {
  this.cdr.detach();
}
```

### Ключевые выводы

- `Default` — проверяет всё дерево (просто, но медленно для больших приложений)
- `OnPush` — проверяет только при изменениях (быстро, но требует иммутабельности)
- `ChangeDetectorRef.markForCheck()` — помечает для проверки
- `AsyncPipe` — автоматическая интеграция с OnPush
- `trackBy` — обязателен для производительности списков
- Иммутабельность — ключ к OnPush

### 🏠 Домашнее задание

1. **Создайте два компонента** — один с `Default`, другой с `OnPush` стратегией
2. **Проверьте разницу**:
   - Измените `@Input` объект (мутация vs новый объект)
   - Посмотрите в консоль сколько раз вызывается метод в шаблоне
3. **Используйте ChangeDetectorRef**:
   - `markForCheck()` при асинхронной операции
   - `detach()` для статического компонента
4. **Перепишите компонент** с `async` pipe вместо ручных подписок

📤 **Формат сдачи**: Код обоих компонентов + скриншоты/консоль.
MARKER,
        ],

        // ===== MODULE 3 QUIZ =====
        [
            'title' => '📝 Тест: Компоненты и шаблоны',
            'slug' => 'quiz-angular-3-components',
            'type' => 'quiz',
            'sort_order' => 18,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 3: Компоненты и шаблоны',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой синтаксис для интерполяции в Angular?', 'type' => 'single', 'options' => ['{{ }}', '[ ]', '( )', '[( )]'], 'correct_answer' => 0, 'explanation' => '{{ }} — интерполяция для вывода данных в шаблоне.', 'xp' => 5],
                    ['question' => 'Что делает *ngIf?', 'type' => 'single', 'options' => ['Скрывает элемент CSS', 'Удаляет/добавляет элемент из DOM', 'Создаёт копию', 'Меняет класс'], 'correct_answer' => 1, 'explanation' => '*ngIf удаляет или добавляет элемент из/в DOM.', 'xp' => 5],
                    ['question' => 'Как улучшить производительность *ngFor?', 'type' => 'single', 'options' => ['Использовать trackBy', 'Уменьшить список', 'Добавить key', 'Использовать async'], 'correct_answer' => 0, 'explanation' => 'trackBy помогает Angular отслеживать элементы по уникальному ID.', 'xp' => 10],
                    ['question' => 'Что такое OnPush стратегия?', 'type' => 'single', 'options' => ['Отключает проверку', 'Проверяет только по событиям', 'Проверяет всё', 'Кэширует данные'], 'correct_answer' => 1, 'explanation' => 'OnPush запускает проверку изменений только при @Input, событиях или async pipe.', 'xp' => 15],
                    ['question' => 'Как передать данные от дочернего компонента?', 'type' => 'single', 'options' => ['@Input', '@Output', '@ViewChild', 'ContentChild'], 'correct_answer' => 1, 'explanation' => '@Output с EventEmitter для событий от дочернего к родителю.', 'xp' => 10],
                    ['question' => 'Что делает ng-content?', 'type' => 'single', 'options' => ['Выводит текст', 'Проецирует контент из родителя', 'Создаёт контент', 'Удаляет контент'], 'correct_answer' => 1, 'explanation' => 'ng-content — точка вставки контента из родительского компонента.', 'xp' => 10],
                    ['question' => 'Как получить доступ к DOM-элементу?', 'type' => 'single', 'options' => ['@ViewChild', '@Input', '@Output', '@Injectable'], 'correct_answer' => 0, 'explanation' => '@ViewChild с ElementRef для доступа к DOM-элементам.', 'xp' => 10],
                    ['question' => 'Как принудительно запустить change detection в OnPush?', 'type' => 'single', 'options' => ['this.cdr.detectChanges()', 'this.cdr.markForCheck()', 'Оба варианта', 'Никак'], 'correct_answer' => 2, 'explanation' => 'Оба метода работают, но markForCheck() предпочтительнее.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],


        // ===================== MODULE 4: ПАЙПЫ И ДИРЕКТИВЫ (4 lessons + quiz) =====================
        [
            'title' => '4.1 Встроенные пайпы (DatePipe, CurrencyPipe, AsyncPipe)',
            'slug' => 'angular-4-1-pipes',
            'type' => 'text',
            'sort_order' => 19,
            'is_free' => false,
            'content' => '## Встроенные пайпы Angular\n\n### Что такое пайпы\n\nПайпы (pipes) — это функции, которые преобразуют данные в шаблоне. Они принимают входное значение и возвращают преобразованное.\n\n### DatePipe — форматирование дат\n\n```html\n<!-- Сегодняшняя дата -->\n<p>{{ today | date }}</p>\n<!-- Jul 5, 2026 -->\n\n<p>{{ today | date:"medium" }}</p>\n<!-- Jul 5, 2026, 2:30:00 PM -->\n\n<p>{{ today | date:"short" }}</p>\n<!-- 7/5/26, 2:30 PM -->\n\n<p>{{ today | date:"fullDate" }}</p>\n<!-- Sunday, July 5, 2026 -->\n\n<p>{{ today | date:"dd.MM.yyyy HH:mm" }}</p>\n<!-- 05.07.2026 14:30 -->\n\n<p>{{ today | date:"dd MMMM yyyy" }}</p>\n<!-- 05 июля 2026 -->\n\n<p>{{ today | date:"HH:mm:ss" }}</p>\n<!-- 14:30:00 -->\n```\n\n### CurrencyPipe — форматирование валют\n\n```html\n<p>{{ 1234.56 | currency }}</p>\n<!-- $1,234.56 -->\n\n<p>{{ 1234.56 | currency:"RUB" }}</p>\n<!-- RUB1,234.56 -->\n\n<p>{{ 1234.56 | currency:"RUB":"symbol-narrow" }}</p>\n<!-- 1,234.56 ₽ -->\n\n<p>{{ 1234.56 | currency:"EUR":"symbol":"1.2-2" }}</p>\n<!-- €1,234.56 -->\n\n<p>{{ 1234.56 | currency:"USD":"symbol":"1.0-0" }}</p>\n<!-- $1,235 -->\n```\n\n### DecimalPipe и PercentPipe\n\n```html\n<!-- DecimalPipe -->\n<p>{{ 3.14159265 | number }}</p>\n<!-- 3.142 -->\n\n<p>{{ 3.14159265 | number:"1.2-4" }}</p>\n<!-- 3.1416 -->\n\n<p>{{ 1234567.89 | number:"1.2-2" }}</p>\n<!-- 1,234,567.89 -->\n\n<!-- PercentPipe -->\n<p>{{ 0.85 | percent }}</p>\n<!-- 85% -->\n\n<p>{{ 0.1234 | percent:"1.1-1" }}</p>\n<!-- 12.3% -->\n```\n\n### AsyncPipe — работа с Observables\n\n```typescript\n@Component({\n  template: `\n    <!-- AsyncPipe автоматически подписывается и отписывается! -->\n    <div *ngIf="user$ | async as user">\n      <h2>{{ user.name }}</h2>\n      <p>{{ user.email }}</p>\n    </div>\n\n    <!-- Загрузка -->\n    <div *ngIf="loading$ | async">⏳ Загрузка...</div>\n\n    <!-- Поведение с BehaviorSubject -->\n    <div>{{ counter$ | async }}</div>\n  `\n})\nexport class AppComponent {\n  user$ = this.http.get<User>("/api/user");\n  loading$ = new BehaviorSubject(true);\n  counter$ = new BehaviorSubject(0);\n\n  constructor(private http: HttpClient) {\n    this.user$.pipe(finalize(() => this.loading$.next(false))).subscribe();\n  }\n}\n```\n\n### KeyValuePipe\n\n```typescript\n@Component({\n  template: `\n    <div *ngFor="let item of user | keyvalue">\n      {{ item.key }}: {{ item.value }}\n    </div>\n    <!-- name: Иван -->\n    <!-- age: 25 -->\n    <!-- city: Москва -->\n\n    <!-- С сохранением порядка -->\n    <div *ngFor="let item of user | keyvalue: originalOrder">\n  `\n})\nexport class AppComponent {\n  user = { name: "Иван", age: 25, city: "Москва" };\n  originalOrder = (a: any, b: any) => 0;\n}\n```\n\n### JsonPipe — отладка\n\n```html\n<pre>{{ user | json }}</pre>\n<!-- { "name": "Иван", "age": 25 } -->\n\n<pre>{{ user | json | uppercase }}</pre>\n<!-- Цепочка пайпов! -->\n```\n\n### SlicePipe\n\n```html\n<p>{{ "Hello World" | slice:0:5 }}</p>\n<!-- Hello -->\n\n<div *ngFor="let item of items | slice:0:10">\n  <!-- Первые 10 элементов -->\n</div>\n\n<div *ngFor="let item of items | slice:10">\n  <!-- Все кроме первых 10 -->\n</div>\n```\n\n### I18nSelectPipe и I18nPluralPipe\n\n```html\n<!-- i18nSelect -->\n<p>{{ gender | i18nSelect: maleFemaleMap }}</p>\n\n<!-- i18nPlural -->\n<p>{{ messages.length | i18nPlural: messageMapping }}</p>\n```\n\n```typescript\n@Component({...})\nexport class AppComponent {\n  gender = "male";\n  maleFemaleMap = {\n    "male": "Приглашён",\n    "female": "Приглашена",\n    "other": "Приглашён(а)"\n  };\n\n  messages = 3;\n  messageMapping = {\n    "=0": "Нет сообщений",\n    "=1": "Одно сообщение",\n    "other": "# сообщений"\n  };\n}\n```\n\n### Ключевые выводы\n\n- Пайпы преобразуют данные в шаблонах\n- AsyncPipe — автоматическая подписка/отписка от Observable\n- DatePipe, CurrencyPipe, DecimalPipe — форматирование\n- JsonPipe для отладки\n- Цепочка: `{{ value | pipe1 | pipe2 }}`\n- Параметры: `{{ value | pipe:"param1":"param2" }}`',
        ],
        [
            'title' => '4.2 Кастомные пайпы (pure/impure)',
            'slug' => 'angular-4-2-custom-pipes',
            'type' => 'text',
            'sort_order' => 20,
            'is_free' => false,
            'content' => '## Кастомные пайпы\n\n### Pure Pipe (по умолчанию)\n\n```typescript\n@Pipe({\n  name: "truncate",\n  pure: true  // по умолчанию — только при изменении ссылки!\n})\nexport class TruncatePipe implements PipeTransform {\n  transform(value: string, limit: number = 20, ellipsis: string = "..."): string {\n    if (!value) return "";\n    if (value.length <= limit) return value;\n    return value.slice(0, limit) + ellipsis;\n  }\n}\n\n// Использование\n// <p>{{ longText | truncate:30 }}</p>\n// <p>{{ longText | truncate:20:"***" }}</p>\n```\n\n### Impure Pipe (проверка при каждом change detection)\n\n```typescript\n@Pipe({\n  name: "filter",\n  pure: false  // ВНИМАНИЕ: проверяется каждый цикл!\n})\nexport class FilterPipe implements PipeTransform {\n  transform(items: any[], searchTerm: string): any[] {\n    if (!items || !searchTerm) return items;\n    return items.filter(item =>\n      JSON.stringify(item).toLowerCase().includes(searchTerm.toLowerCase())\n    );\n  }\n}\n\n// ⚠️ Impure pipes вызываются каждый цикл — это дорого!\n// Вместо impure pipe лучше использовать:\n// 1. Вычисление в компоненте\n// 2. async pipe с Observable\n// 3. Сигналы (Angular 16+)\n```\n\n### Пайп с Dependency Injection\n\n```typescript\n@Pipe({ name: "currencyFormat" })\nexport class CurrencyFormatPipe implements PipeTransform {\n  constructor(private localeService: LocaleService) {}\n\n  transform(value: number, currency: string = "USD"): string {\n    const locale = this.localeService.getCurrentLocale();\n    return new Intl.NumberFormat(locale, {\n      style: "currency",\n      currency: currency\n    }).format(value);\n  }\n}\n```\n\n### Chain pipes\n\n```html\n<!-- Цепочка пайпов -->\n<p>{{ user.createdAt | date:"fullDate" | uppercase }}</p>\n<p>{{ price | currency:"RUB":"symbol-narrow":"1.2-2" }}</p>\n\n<!-- Кастомный + встроенный -->\n<p>{{ longText | truncate:50 | uppercase }}</p>\n```\n\n### Ключевые выводы\n\n- `PipeTransform` — интерфейс для кастомных пайпов\n- `pure: true` — только при изменении ссылки (быстро)\n- `pure: false` — каждый цикл (медленно, избегайте!)\n- Пайпы могут использовать DI (конструктор)\n- Цепочка пайпов: `{{ value | pipe1 | pipe2 }}`',
        ],
        [
            'title' => '4.3 Атрибутные директивы (ngClass, ngStyle, кастомные)',
            'slug' => 'angular-4-3-atributnye-direktivy',
            'type' => 'text',
            'sort_order' => 21,
            'is_free' => false,
            'content' => '## Атрибутные директивы\n\n### ngClass — динамические классы\n\n```html\n<!-- Строка -->\n<div [ngClass]="\'active disabled\'">Строка классов</div>\n\n<!-- Массив -->\n<div [ngClass]="[\'active\', \'highlighted\']">Массив классов</div>\n\n<!-- Объект (ключ = класс, значение = условие) -->\n<div [ngClass]="{\n  active: isActive,\n  disabled: !isEnabled,\n  highlighted: isSelected && isActive\n}">Объект условий</div>\n\n<!-- Метод -->\n<div [ngClass]="getClass()">Из метода</div>\n```\n\n### ngStyle — динамические стили\n\n```html\n<!-- Объект стилей -->\n<div [ngStyle]="{\n  color: textColor,\n  fontSize: fontSize + \'px\',\n  backgroundColor: isActive ? \'#e0f7fa\' : \'white\'\n}">Стили из объекта</div>\n\n<!-- Метод -->\n<div [ngStyle]="getStyles()">Стили из метода</div>\n```\n\n### Кастомная атрибутная директива\n\n```typescript\n@Directive({\n  selector: "[appHighlight]",\n  standalone: true\n})\nexport class HighlightDirective {\n  @Input() appHighlight = "";\n  @Input() highlightColor = "yellow";\n\n  @HostBinding("style.backgroundColor") bgColor = "transparent";\n  @HostBinding("style.transition") transition = "background-color 0.3s";\n\n  @HostListener("mouseenter") onMouseEnter(): void {\n    this.bgColor = this.appHighlight || this.highlightColor;\n  }\n\n  @HostListener("mouseleave") onMouseLeave(): void {\n    this.bgColor = "transparent";\n  }\n}\n\n// Использование\n// <p [appHighlight]="\'#ffeb3b\'">Наведи на меня</p>\n// <p [appHighlight]="\'#ffeb3b\'" [highlightColor]="\'red\'">Или так</p>\n```\n\n### @HostBinding и @HostListener\n\n```typescript\n@Directive({ selector: "[appRainbow]" })\nexport class RainbowDirective {\n  private colors = ["red", "orange", "yellow", "green", "blue", "indigo", "violet"];\n  private index = 0;\n\n  @HostBinding("style.color") color = "black";\n  @HostBinding("style.fontWeight") fontWeight = "normal";\n\n  @HostListener("click") onClick(): void {\n    this.color = this.colors[this.index % this.colors.length];\n    this.index++;\n    this.fontWeight = this.index % 2 === 0 ? "bold" : "normal";\n  }\n}\n\n// Использование\n// <p appRainbow>Кликай по мне — меняю цвет!</p>\n```\n\n### Ключевые выводы\n\n- `ngClass` / `ngStyle` — динамические классы и стили\n- `@HostBinding` — привязка к host элементу\n- `@HostListener` — обработка событий host элемента\n- Кастомные директивы с `@Input()` для конфигурации\n- `[attr.xxx]` для HTML-атрибутов',
        ],
        [
            'title' => '4.4 Структурные директивы (кастомные)',
            'slug' => 'angular-4-4-strukturnye-direktivy-custom',
            'type' => 'text',
            'sort_order' => 22,
            'is_free' => false,
            'content' => '## Кастомные структурные директивы\n\n### TemplateRef и ViewContainerRef\n\n```typescript\n@Directive({\n  selector: "[appUnless]",\n  standalone: true\n})\nexport class UnlessDirective {\n  private hasView = false;\n\n  constructor(\n    private templateRef: TemplateRef<any>,\n    private viewContainer: ViewContainerRef\n  ) {}\n\n  @Input() set appUnless(condition: boolean) {\n    if (!condition && !this.hasView) {\n      this.viewContainer.createEmbeddedView(this.templateRef);\n      this.hasView = true;\n    } else if (condition && this.hasView) {\n      this.viewContainer.clear();\n      this.hasView = false;\n    }\n  }\n}\n\n// Использование\n// <div *appUnless="isLoggedIn">\n//   Пожалуйста, войдите\n// </div>\n```\n\n### Директива с контекстом\n\n```typescript\n@Directive({\n  selector: "[appRepeat]",\n  standalone: true\n})\nexport class RepeatDirective {\n  constructor(\n    private templateRef: TemplateRef<any>,\n    private viewContainer: ViewContainerRef\n  ) {}\n\n  @Input() set appRepeat(count: number) {\n    this.viewContainer.clear();\n    for (let i = 0; i < count; i++) {\n      this.viewContainer.createEmbeddedView(this.templateRef, {\n        $implicit: i,\n        index: i,\n        isFirst: i === 0,\n        isLast: i === count - 1\n      });\n    }\n  }\n\n  // Статический метод для контекста\n  static ngTemplateContextGuard(dir: RepeatDirective, ctx: any): ctx is {\n    $implicit: number;\n    index: number;\n    isFirst: boolean;\n    isLast: boolean;\n  } {\n    return true;\n  }\n}\n\n// Использование\n// <div *appRepeat="5; let i; let first = isFirst; let last = isLast">\n//   {{ i }} — {{ first ? "Первый" : last ? "Последний" : "Средний" }}\n// </div>\n```\n\n### Microsyntax структурных директив\n\n```\n*ngFor="let item of items; let i = index; trackBy: trackByFn"\n│        │    │     │      │         │          │\n│        │    │     │      │         │          └── Bound attribute\n│        │    │     │      │         └── Local variable\n│        │    │     │      └── Value from context\n│        │    │     └── Keyword (of/in)\n│        │    └── Template input variable\n│        └── Microsyntax\n└── Asterisk (sugar for ng-template)\n```\n\n### Ключевые выводы\n\n- `TemplateRef` — ссылка на шаблон\n- `ViewContainerRef` — контейнер для вставки view\n- `createEmbeddedView()` — создаёт view из шаблона\n- `clear()` — удаляет все view\n- Контекст: `$implicit` — значение по умолчанию\n- `ngTemplateContextGuard` — строгая типизация контекста',
        ],

        // ===== MODULE 4 QUIZ =====
        [
            'title' => '📝 Тест: Пайпы и директивы',
            'slug' => 'quiz-angular-4-pipes',
            'type' => 'quiz',
            'sort_order' => 23,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 4: Пайпы и директивы',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое пайп (pipe) в Angular?', 'type' => 'single', 'options' => ['Компонент для стилей', 'Функция преобразования данных в шаблоне', 'Сервис для HTTP', 'Директива для циклов'], 'correct_answer' => 1, 'explanation' => 'Пайп преобразует данные в шаблоне.', 'xp' => 5],
                    ['question' => 'Какой пайп для форматирования валют?', 'type' => 'single', 'options' => ['DatePipe', 'CurrencyPipe', 'DecimalPipe', 'PercentPipe'], 'correct_answer' => 1, 'explanation' => 'CurrencyPipe для форматирования валют.', 'xp' => 5],
                    ['question' => 'Что делает AsyncPipe?', 'type' => 'single', 'options' => ['Синхронизирует данные', 'Авто-подписка на Observable', 'Создаёт асинхронный код', 'Отменяет запросы'], 'correct_answer' => 1, 'explanation' => 'AsyncPipe автоматически подписывается и отписывается от Observable/Promise.', 'xp' => 10],
                    ['question' => 'В чём разница pure и impure pipe?', 'type' => 'single', 'options' => ['Pure быстрее (только новая ссылка)', 'Impure быстрее', 'Нет разницы', 'Pure работает с числами'], 'correct_answer' => 0, 'explanation' => 'Pure pipe — только при изменении ссылки. Impure — каждый цикл. Pure быстрее.', 'xp' => 15],
                    ['question' => 'Что делает @HostBinding?', 'type' => 'single', 'options' => ['Привязывает событие', 'Привязывает свойство к host элементу', 'Создаёт хост', 'Удаляет хост'], 'correct_answer' => 1, 'explanation' => '@HostBinding привязывает свойство класса к свойству host элемента.', 'xp' => 10],
                    ['question' => 'Что такое TemplateRef?', 'type' => 'single', 'options' => ['Ссылка на компонент', 'Ссылка на ng-template', 'Ссылка на элемент', 'Шаблонный тип'], 'correct_answer' => 1, 'explanation' => 'TemplateRef — ссылка на ng-template для структурных директив.', 'xp' => 10],
                    ['question' => 'Какой декоратор слушает события host элемента?', 'type' => 'single', 'options' => ['@Input', '@HostListener', '@Output', '@ViewChild'], 'correct_answer' => 1, 'explanation' => '@HostListener слушает события на host элементе директивы.', 'xp' => 10],
                    ['question' => 'Что делает ViewContainerRef.createEmbeddedView()?', 'type' => 'single', 'options' => ['Создаёт компонент', 'Встраивает шаблон в DOM', 'Создаёт контейнер', 'Удаляет view'], 'correct_answer' => 1, 'explanation' => 'createEmbeddedView создаёт view из TemplateRef и вставляет в DOM.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 5: СЕРВИСЫ И DEPENDENCY INJECTION (4 lessons + quiz) =====================
        [
            'title' => '5.1 Создание сервисов',
            'slug' => 'angular-5-1-servisy',
            'type' => 'text',
            'sort_order' => 24,
            'is_free' => false,
            'content' => '## Создание сервисов в Angular\n\n### Что такое сервис\n\nСервис — класс с бизнес-логикой, который может быть внедрён в компоненты и другие сервисы через Dependency Injection.\n\n### Генерация сервиса через CLI\n\n```bash\nng g s services/user\n# CREATE src/app/services/user.service.ts\n```\n\n### Базовый сервис\n\n```typescript\n@Injectable({\n  providedIn: "root"  // singleton на всё приложение\n})\nexport class UserService {\n  private apiUrl = "/api/users";\n\n  constructor(private http: HttpClient) {}\n\n  getUsers(): Observable<User[]> {\n    return this.http.get<User[]>(this.apiUrl);\n  }\n\n  getUser(id: number): Observable<User> {\n    return this.http.get<User>(`${this.apiUrl}/${id}`);\n  }\n\n  createUser(user: CreateUserDto): Observable<User> {\n    return this.http.post<User>(this.apiUrl, user);\n  }\n\n  updateUser(id: number, user: Partial<User>): Observable<User> {\n    return this.http.patch<User>(`${this.apiUrl}/${id}`, user);\n  }\n\n  deleteUser(id: number): Observable<void> {\n    return this.http.delete<void>(`${this.apiUrl}/${id}`);\n  }\n}\n```\n\n### Сервис с состоянием\n\n```typescript\n@Injectable({ providedIn: "root" })\nexport class CartService {\n  private items = new BehaviorSubject<CartItem[]>([]);\n  items$ = this.items.asObservable();\n  private total = new BehaviorSubject<number>(0);\n  total$ = this.total.asObservable();\n\n  addItem(item: CartItem): void {\n    const current = this.items.value;\n    const existing = current.find(i => i.id === item.id);\n\n    if (existing) {\n      existing.quantity += item.quantity;\n      this.items.next([...current]);\n    } else {\n      this.items.next([...current, item]);\n    }\n\n    this.recalculateTotal();\n  }\n\n  removeItem(itemId: number): void {\n    this.items.next(this.items.value.filter(i => i.id !== itemId));\n    this.recalculateTotal();\n  }\n\n  clear(): void {\n    this.items.next([]);\n    this.total.next(0);\n  }\n\n  private recalculateTotal(): void {\n    const total = this.items.value.reduce(\n      (sum, item) => sum + item.price * item.quantity, 0\n    );\n    this.total.next(total);\n  }\n}\n\n// Использование в компоненте:\n@Component({...})\nexport class CartComponent {\n  items$ = this.cartService.items$;\n  total$ = this.cartService.total$;\n\n  constructor(private cartService: CartService) {}\n\n  addToCart(product: Product): void {\n    this.cartService.addItem({\n      id: product.id,\n      name: product.name,\n      price: product.price,\n      quantity: 1\n    });\n  }\n}\n```\n\n### Сервис для логирования\n\n```typescript\nexport type LogLevel = "debug" | "info" | "warn" | "error";\n\n@Injectable({ providedIn: "root" })\nexport class LoggerService {\n  private isDebugMode = !environment.production;\n\n  debug(context: string, message: string, data?: any): void {\n    if (this.isDebugMode) {\n      console.log(`[${context}] ${message}`, data || "");\n    }\n  }\n\n  info(context: string, message: string): void {\n    console.info(`[${context}] ${message}`);\n  }\n\n  warn(context: string, message: string): void {\n    console.warn(`[${context}] ${message}`);\n  }\n\n  error(context: string, message: string, error?: any): void {\n    console.error(`[${context}] ${message}`, error || "");\n    // Здесь можно отправить ошибку на сервер\n  }\n}\n```\n\n### Ключевые выводы\n\n- `ng g s` для генерации сервиса\n- `providedIn: "root"` — singleton\n- Serivce с BehaviorSubject для состояния\n- Сервисы можно inject друг в друга\n- Сервисы — единое место для бизнес-логики',
        ],
        [
            'title' => '5.2 Dependency Injection: providedIn, провайдеры',
            'slug' => 'angular-5-2-di-providedin',
            'type' => 'text',
            'sort_order' => 25,
            'is_free' => false,
            'content' => '## Dependency Injection в Angular\n\n### Уровни providedIn\n\n```typescript\n// 1. Root — singleton на всё приложение\n@Injectable({ providedIn: "root" })\nexport class AppService {}\n\n// 2. Platform — один на всю платформу (редко)\n@Injectable({ providedIn: "platform" })\nexport class PlatformService {}\n\n// 3. Any — новый экземпляр для каждого lazy-loaded модуля\n@Injectable({ providedIn: "any" })\nexport class AnyService {}\n\n// 4. Module — только для компонентов модуля\n@Injectable({ providedIn: AdminModule })\nexport class AdminService {}\n\n// 5. Component — новый экземпляр для каждого компонента\n@Component({\n  providers: [UserService]\n})\nexport class UserListComponent {}\n```\n\n### Провайдеры — разные способы\n\n```typescript\n// Класс (самый частый)\nproviders: [UserService]\n\n// Расширенная форма\nproviders: [\n  { provide: UserService, useClass: UserService }\n]\n\n// Замена класса\nproviders: [\n  { provide: UserService, useClass: MockUserService }\n]\n\n// Фабрика\nproviders: [\n  {\n    provide: LoggerService,\n    useFactory: (config: ConfigService) => {\n      return config.isProduction\n        ? new ProductionLoggerService()\n        : new DebugLoggerService();\n    },\n    deps: [ConfigService]\n  }\n]\n\n// Значение\nproviders: [\n  { provide: "API_URL", useValue: "https://api.example.com" }\n]\n\n// Существующий сервис\nproviders: [\n  { provide: OldLogger, useExisting: LoggerService }\n]\n```\n\n### InjectionToken\n\n```typescript\n// Объявление токена\nexport const API_CONFIG = new InjectionToken<ApiConfig>("API_CONFIG", {\n  factory: () => ({\n    baseUrl: "https://api.example.com",\n    timeout: 5000,\n    retries: 3\n  })\n});\n\n// Использование в сервисе\n@Injectable({ providedIn: "root" })\nexport class ApiService {\n  constructor(\n    @Inject(API_CONFIG) private config: ApiConfig,\n    private http: HttpClient\n  ) {}\n\n  getUrl(path: string): string {\n    return `${this.config.baseUrl}/${path}`;\n  }\n}\n\n// Переопределение значения\nproviders: [\n  {\n    provide: API_CONFIG,\n    useValue: {\n      baseUrl: "https://staging-api.example.com",\n      timeout: 10000,\n      retries: 5\n    }\n  }\n]\n```\n\n### @Optional и @Self\n\n```typescript\n@Injectable({ providedIn: "root" })\nexport class OptionalService {\n  constructor(\n    @Optional() private logger?: LoggerService,  // null если нет\n    @Self() private http: HttpClient,            // Только текущий инжектор\n    @SkipSelf() private parent: ParentService,   // Пропустить текущий\n    @Host() private host: HostService            // Только host компонент\n  ) {}\n}\n```\n\n### Multi-providers\n\n```typescript\n// Несколько сервисов для одного токена\nexport const HANDLERS = new InjectionToken<Handler>("HANDLERS");\n\nproviders: [\n  { provide: HANDLERS, useClass: LogHandler, multi: true },\n  { provide: HANDLERS, useClass: CacheHandler, multi: true },\n  { provide: HANDLERS, useClass: AuthHandler, multi: true },\n]\n\n// Использование:\n@Injectable({ providedIn: "root" })\nexport class HandlerService {\n  constructor(@Inject(HANDLERS) private handlers: Handler[]) {}\n  // handlers = [LogHandler, CacheHandler, AuthHandler]\n}\n```\n\n### Ключевые выводы\n\n- `providedIn: "root"` — стандартный singleton\n- InjectionToken для не-классовых зависимостей\n- `@Optional()` — зависимость может отсутствовать\n- `multi: true` — несколько реализаций одного токена\n- useFactory, useValue, useClass, useExisting — типы провайдеров',
        ],
        [
            'title' => '5.3 Иерархия инжекторов',
            'slug' => 'angular-5-3-ierarhiya-inzhektorov',
            'type' => 'text',
            'sort_order' => 26,
            'is_free' => false,
            'content' => '## Иерархия инжекторов\n\n### Что такое иерархия инжекторов\n\nAngular создаёт иерархию инжекторов, которая повторяет дерево компонентов:\n\n```\nPlatformInjector\n  └── RootInjector (ModuleInjector)\n        └── ComponentInjector (AppComponent)\n              └── ComponentInjector (UserListComponent)\n                    └── ComponentInjector (UserCardComponent)\n```\n\n### Как работает поиск зависимостей\n\n```typescript\n@Component({\n  selector: "app-user-card",\n  providers: [UserService],  // 3. Сначала ищет здесь\n  template: `...`\n})\nexport class UserCardComponent {\n  constructor(private userService: UserService) {}\n  // Angular ищет:\n  // 1. UserCardComponent injector → находит! (providers)\n  // Если не находит:\n  // 2. UserListComponent injector\n  // 3. AppComponent injector\n  // 4. RootInjector (providedIn: "root")\n}\n```\n\n### Пример с разными экземплярами\n\n```typescript\n@Injectable()  // Без providedIn — нужно регистрировать\nexport class ScopedService {\n  private id = Math.random();\n\n  getId(): number {\n    return this.id;\n  }\n}\n\n@Component({\n  selector: "app-parent",\n  providers: [ScopedService],  // Один экземпляр для parent и всех children\n  template: `\n    <p>Parent ID: {{ service.getId() }}</p>\n    <app-child></app-child>\n    <app-child></app-child>\n  `\n})\nexport class ParentComponent {\n  constructor(public service: ScopedService) {}\n}\n\n// Дочерний компонент не имеет providers — использует родительский ScopedService\n@Component({\n  selector: "app-child",\n  template: `<p>Child ID: {{ service.getId() }}</p>`\n})\nexport class ChildComponent {\n  constructor(public service: ScopedService) {}\n}\n```\n\n### ViewProviders vs Providers\n\n```typescript\n@Component({\n  selector: "app-card",\n  providers: [MyService],       // Доступен для контентных дочерних\n  viewProviders: [MyService],      // НЕ доступен для контентных дочерних\n\n  template: `\n    <div class="card">\n      <!-- viewProviders ДОСТУПЕН здесь (view) -->\n      <app-card-header></app-card-header>\n\n      <!-- viewProviders НЕ ДОСТУПЕН здесь (content) -->\n      <ng-content></ng-content>\n    </div>\n  `\n})\nexport class CardComponent {}\n```\n\n### EnvironmentInjector\n\n```typescript\n// Angular 15+: EnvironmentInjector для lazy-loaded компонентов\nimport { EnvironmentInjector, runInInjectionContext } from "@angular/core";\n\n@Component({...})\nexport class AdminComponent {\n  constructor(private envInjector: EnvironmentInjector) {}\n\n  loadFeature(): void {\n    // Создание компонента с новой средой\n    import("./feature/feature.component").then(({ FeatureComponent }) => {\n      this.envInjector.runInContext(() => {\n        // Здесь сервисы будут созданы в контексте AdminComponent\n      });\n    });\n  }\n}\n```\n\n### Ключевые выводы\n\n- Иерархия: Platform → Root → Component → Child Component\n- Поиск снизу вверх (от компонента к root)\n- `providers:` на компоненте создаёт новый экземпляр для поддерева\n- `viewProviders:` — не доступен для content projection\n- `providedIn: "root"` — всегда в RootInjector\n- Разные компоненты могут иметь разные экземпляры сервиса',
        ],
        [
            'title' => '5.4 HttpClient и Interceptors',
            'slug' => 'angular-5-4-http-interceptors',
            'type' => 'text',
            'sort_order' => 27,
            'is_free' => false,
            'content' => '## HttpClient и Interceptors\n\n### Настройка HttpClient\n\n```typescript\n// main.ts\nimport { bootstrapApplication } from "@angular/platform-browser";\nimport { provideHttpClient, withInterceptors } from "@angular/common/http";\n\nbootstrapApplication(AppComponent, {\n  providers: [\n    provideHttpClient(\n      withInterceptors([authInterceptor, loggingInterceptor]),\n      withFetch(),  // Использовать fetch API вместо XHR\n    )\n  ]\n});\n```\n\n### Типизированные HTTP-запросы\n\n```typescript\n@Injectable({ providedIn: "root" })\nexport class ApiService {\n  constructor(private http: HttpClient) {}\n\n  // GET\n  getUsers(): Observable<User[]> {\n    return this.http.get<User[]>("/api/users");\n  }\n\n  // GET с параметрами\n  getUsers(page: number, search: string): Observable<PaginatedResponse<User>> {\n    return this.http.get<PaginatedResponse<User>>("/api/users", {\n      params: new HttpParams()\n        .set("page", page.toString())\n        .set("search", search)\n    });\n  }\n\n  // POST\n  createUser(user: CreateUserDto): Observable<User> {\n    return this.http.post<User>("/api/users", user);\n  }\n\n  // PUT\n  updateUser(id: number, user: Partial<User>): Observable<User> {\n    return this.http.put<User>(`/api/users/${id}`, user);\n  }\n\n  // DELETE\n  deleteUser(id: number): Observable<void> {\n    return this.http.delete<void>(`/api/users/${id}`);\n  }\n\n  // Загрузка файла\n  uploadFile(file: File): Observable<UploadResponse> {\n    const formData = new FormData();\n    formData.append("file", file);\n\n    return this.http.post<UploadResponse>("/api/upload", formData, {\n      reportProgress: true,\n      observe: "events"\n    }).pipe(\n      filter(event => event.type === HttpEventType.UploadProgress),\n      map(event => event as HttpUploadProgressEvent),\n      tap(event => {\n        const percent = event.loaded / event.total! * 100;\n        console.log(`Progress: ${percent}%`);\n      }),\n      last(),\n      map(event => (event as HttpResponse<UploadResponse>).body!)\n    );\n  }\n\n  // Полный ответ (со статусом и заголовками)\n  getWithFullResponse(): Observable<HttpResponse<User[]>> {\n    return this.http.get<User[]>("/api/users", {\n      observe: "response"\n    });\n  }\n}\n```\n\n### Функциональные Interceptors (Angular 15+)\n\n```typescript\nimport { HttpInterceptorFn } from "@angular/common/http";\n\n// 1. Interceptor для авторизации\nexport const authInterceptor: HttpInterceptorFn = (req, next) => {\n  const token = localStorage.getItem("access_token");\n\n  if (token) {\n    req = req.clone({\n      setHeaders: {\n        Authorization: `Bearer ${token}`\n      }\n    });\n  }\n\n  return next(req);\n};\n\n// 2. Логирование\nexport const loggingInterceptor: HttpInterceptorFn = (req, next) => {\n  const start = performance.now();\n\n  return next(req).pipe(\n    tap({\n      next: (event) => {\n        if (event instanceof HttpResponse) {\n          const time = performance.now() - start;\n          console.log(`[${req.method}] ${req.url} — ${event.status} (${time.toFixed(0)}ms)`);\n        }\n      },\n      error: (error) => {\n        console.error(`[${req.method}] ${req.url} — FAILED`, error);\n      }\n    })\n  );\n};\n\n// 3. Обработка ошибок\nexport const errorInterceptor: HttpInterceptorFn = (req, next) => {\n  return next(req).pipe(\n    catchError((error: HttpErrorResponse) => {\n      const message = getErrorMessage(error);\n\n      // Показываем уведомление\n      const notificationService = inject(NotificationService);\n      notificationService.show(message, "error");\n\n      if (error.status === 401) {\n        // Перенаправление на логин\n        const router = inject(Router);\n        router.navigate(["/login"]);\n      }\n\n      return throwError(() => error);\n    })\n  );\n};\n\nfunction getErrorMessage(error: HttpErrorResponse): string {\n  if (error.error instanceof ErrorEvent) {\n    return `Клиентская ошибка: ${error.error.message}`;\n  }\n  return `Серверная ошибка: ${error.status} — ${error.error?.message || error.statusText}`;\n}\n\n// 4. Кэширование\nexport const cacheInterceptor: HttpInterceptorFn = (req, next) => {\n  if (req.method !== "GET") return next(req);\n\n  const cache = inject(HttpCacheService);\n  const cached = cache.get(req.url);\n\n  if (cached) {\n    return of(new HttpResponse({ body: cached }));\n  }\n\n  return next(req).pipe(\n    tap(event => {\n      if (event instanceof HttpResponse) {\n        cache.set(req.url, event.body, 300); // 5 минут\n      }\n    })\n  );\n};\n```\n\n### Классовые Interceptors (старый стиль)\n\n```typescript\n@Injectable()\nexport class AuthInterceptor implements HttpInterceptor {\n  intercept(req: HttpRequest<any>, next: HttpHandler): Observable<HttpEvent<any>> {\n    const token = localStorage.getItem("token");\n\n    if (token) {\n      req = req.clone({\n        headers: req.headers.set("Authorization", `Bearer ${token}`)\n      });\n    }\n\n    return next.handle(req);\n  }\n}\n```\n\n### Retry Logic\n\n```typescript\nexport const retryInterceptor: HttpInterceptorFn = (req, next) => {\n  return next(req).pipe(\n    retryWhen(errors =>\n      errors.pipe(\n        scan((retryCount, error) => {\n          if (retryCount >= 3 || error.status < 500) {\n            throw error;\n          }\n          return retryCount + 1;\n        }, 0),\n        delay(1000) // пауза 1 сек между попытками\n      )\n    )\n  );\n};\n```\n\n### Ключевые выводы\n\n- `provideHttpClient()` для подключения\n- Interceptors — цепочка обработки запросов\n- Функциональные interceptors (Angular 15+) — современный подход\n- `withFetch()` для использования fetch API\n- `retryWhen` для повторных попыток\n- Обработка 401 → перенаправление на логин',
        ],

        // ===== MODULE 5 QUIZ =====
        [
            'title' => '📝 Тест: Сервисы и Dependency Injection',
            'slug' => 'quiz-angular-5-services',
            'type' => 'quiz',
            'sort_order' => 28,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 5: Сервисы и DI',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что делает providedIn: "root"?', 'type' => 'single', 'options' => ['Создаёт новый экземпляр для каждого компонента', 'Делает сервис singleton на всё приложение', 'Регистрирует сервис в корне DOM', 'Удаляет сервис'], 'correct_answer' => 1, 'explanation' => 'providedIn: "root" — сервис-синглтон на уровне корневого инжектора.', 'xp' => 5],
                    ['question' => 'Как создать токен для не-классовой зависимости?', 'type' => 'single', 'options' => ['@Injectable', 'InjectionToken', '@Inject', '@Token'], 'correct_answer' => 1, 'explanation' => 'InjectionToken для значений, конфигов, строк.', 'xp' => 10],
                    ['question' => 'Что такое HttpInterceptor?', 'type' => 'single', 'options' => ['Перехватчик HTTP запросов', 'Сервис для HTTP', 'Компонент для форм', 'Пайп для запросов'], 'correct_answer' => 0, 'explanation' => 'Interceptor перехватывает и модифицирует HTTP запросы.', 'xp' => 10],
                    ['question' => 'Какой декоратор делает зависимость опциональной?', 'type' => 'single', 'options' => ['@Self', '@Optional', '@SkipSelf', '@Host'], 'correct_answer' => 1, 'explanation' => '@Optional — зависимость может быть null.', 'xp' => 10],
                    ['question' => 'Что такое multi: true в провайдерах?', 'type' => 'single', 'options' => ['Несколько экземпляров', 'Несколько реализаций одного токена', 'Многопоточность', 'Множественное наследование'], 'correct_answer' => 1, 'explanation' => 'multi: true позволяет добавить несколько провайдеров для одного токена.', 'xp' => 15],
                    ['question' => 'Как передать конфигурацию в сервис?', 'type' => 'single', 'options' => ['Через @Input', 'Через InjectionToken', 'Через @Output', 'Через @ViewChild'], 'correct_answer' => 1, 'explanation' => 'InjectionToken с useValue для передачи конфигурации.', 'xp' => 10],
                    ['question' => 'Что делает withFetch()?', 'type' => 'single', 'options' => ['Включает кэширование', 'Использует fetch вместо XHR', 'Отключает HTTP', 'Включает логирование'], 'correct_answer' => 1, 'explanation' => 'withFetch() переключает HttpClient на fetch API.', 'xp' => 10],
                    ['question' => 'Что такое EnvironmentInjector?', 'type' => 'single', 'options' => ['Инжектор окружения', 'Инжектор для lazy-loaded модулей', 'Глобальный инжектор', 'Инжектор компонента'], 'correct_answer' => 1, 'explanation' => 'EnvironmentInjector для lazy-loaded контекстов (Angular 15+).', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 6: РОУТИНГ (5 lessons + quiz) =====================
        [
            'title' => '6.1 Базовая маршрутизация',
            'slug' => 'angular-6-1-routing-basics',
            'type' => 'text',
            'sort_order' => 29,
            'is_free' => false,
            'content' => '## Базовая маршрутизация\n\n### Настройка роутинга\n\n```typescript\n// app.routes.ts\nimport { Routes } from "@angular/router";\nimport { HomeComponent } from "./home/home.component";\nimport { AboutComponent } from "./about/about.component";\nimport { NotFoundComponent } from "./not-found/not-found.component";\n\nexport const routes: Routes = [\n  { path: "", component: HomeComponent, pathMatch: "full" },\n  { path: "about", component: AboutComponent },\n  { path: "**", component: NotFoundComponent }  // 404\n];\n\n// app.config.ts (standalone)\nimport { provideRouter } from "@angular/router";\n\nexport const appConfig: ApplicationConfig = {\n  providers: [\n    provideRouter(routes),\n    withComponentInputBinding()  // передача query/param в @Input\n  ]\n};\n```\n\n### RouterOutlet — точка вставки\n\n```typescript\n@Component({\n  standalone: true,\n  imports: [RouterOutlet, RouterLink, RouterLinkActive],\n  template: `\n    <nav>\n      <a routerLink="/" routerLinkActive="active" [routerLinkActiveOptions]="{exact: true}">Главная</a>\n      <a routerLink="/about" routerLinkActive="active">О нас</a>\n      <a routerLink="/users" routerLinkActive="active">Пользователи</a>\n    </nav>\n\n    <router-outlet></router-outlet>\n  `\n})\nexport class AppComponent {}\n```\n\n### RouterLink и RouterLinkActive\n\n```html\n<!-- Абсолютные пути -->\n<a routerLink="/">Главная</a>\n<a routerLink="/users">Пользователи</a>\n\n<!-- Относительные пути -->\n<a routerLink="../">Назад</a>\n<a routerLink="./edit">Редактировать</a>\n\n<!-- С параметрами -->\n<a [routerLink]="[\'/users\', user.id]">Профиль</a>\n<a [routerLink]="[\'/users\', user.id, \'edit\']">Редактировать</a>\n\n<!-- С query параметрами -->\n<a [routerLink]="[]" [queryParams]="{page: 2, sort: \'name\'}">Страница 2</a>\n\n<!-- RouterLinkActive -->\n<a routerLink="/users"\n   routerLinkActive="active"\n   [routerLinkActiveOptions]="{exact: true}">\n  Пользователи\n</a>\n```\n\n### Программная навигация\n\n```typescript\n@Component({...})\nexport class LoginComponent {\n  constructor(\n    private router: Router,\n    private route: ActivatedRoute\n  ) {}\n\n  login(): void {\n    // Абсолютный путь\n    this.router.navigate(["/dashboard"]);\n\n    // Относительный (относительно текущего маршрута)\n    this.router.navigate(["../profile"], { relativeTo: this.route });\n\n    // С параметрами\n    this.router.navigate(["/users", user.id]);\n\n    // С query params\n    this.router.navigate([], {\n      queryParams: { page: 1, search: "angular" },\n      queryParamsHandling: "merge"  // merge, preserve\n    });\n\n    // Замена истории вместо добавления\n    this.router.navigate(["/login"], { replaceUrl: true });\n  }\n\n  goBack(): void {\n    this.router.navigate(["/"]);\n  }\n}\n```\n\n### Получение параметров в компоненте\n\n```typescript\n@Component({...})\nexport class UserDetailComponent {\n  // Способ 1: ActivatedRoute (классический)\n  constructor(private route: ActivatedRoute) {\n    // snapshot (один раз)\n    console.log(this.route.snapshot.paramMap.get("id"));\n\n    // observable (реактивный)\n    this.route.paramMap.subscribe(params => {\n      const id = Number(params.get("id"));\n      this.loadUser(id);\n    });\n\n    // query params\n    this.route.queryParamMap.subscribe(params => {\n      console.log(params.get("page"));\n    });\n\n    // data (от резолвера)\n    this.route.data.subscribe(data => {\n      console.log(data["user"]);\n    });\n  }\n\n  // Способ 2: @Input с withComponentInputBinding() (Angular 15+)\n  @Input() id?: string;  // автоматически из paramMap!\n  @Input() page?: string;  // из query params!\n}\n```\n\n### Ключевые выводы\n\n- `Routes` — массив маршрутов\n- `<router-outlet>` — место рендеринга\n- `routerLink` — ссылки, `routerLinkActive` — активная ссылка\n- `Router.navigate()` — программная навигация\n- `ActivatedRoute` — доступ к параметрам\n- `**` — wildcard для 404',
        ],
        [
            'title' => '6.2 Параметры маршрутов (paramMap, queryParamMap)',
            'slug' => 'angular-6-2-parametry-marshrutov',
            'type' => 'text',
            'sort_order' => 30,
            'is_free' => false,
            'content' => '## Параметры маршрутов\n\n### Path params (обязательные)\n\n```typescript\nconst routes: Routes = [\n  {\n    path: "users/:id",         // :id — динамический параметр\n    component: UserDetailComponent\n  },\n  {\n    path: "users/:userId/posts/:postId",  // несколько\n    component: PostDetailComponent\n  }\n];\n```\n\n### Query params (опциональные)\n\n```html\n<a [routerLink]="[\'/users\']"\n   [queryParams]="{page: 1, sort: \'name\', search: \'angular\'}">\n  Список пользователей\n</a>\n```\n\n```typescript\n// Подписка на изменения query params\n@Component({...})\nexport class UserListComponent {\n  users$!: Observable<User[]>;\n\n  constructor(\n    private route: ActivatedRoute,\n    private userService: UserService\n  ) {\n    // Реактивное обновление при изменении query params\n    this.users$ = this.route.queryParams.pipe(\n      switchMap(params => {\n        return this.userService.getUsers({\n          page: params["page"] || 1,\n          search: params["search"] || "",\n          sort: params["sort"] || "name"\n        });\n      })\n    );\n  }\n\n  // Обновление query params\n  onSearch(search: string): void {\n    this.router.navigate([], {\n      relativeTo: this.route,\n      queryParams: { search, page: 1 },\n      queryParamsHandling: "merge"  // сохраняет другие params\n    });\n  }\n\n  onSort(sort: string): void {\n    this.router.navigate([], {\n      queryParams: { sort },\n      queryParamsHandling: "merge"\n    });\n  }\n}\n```\n\n### Fragment (якорь)\n\n```html\n<a [routerLink]="[\'/about\']" fragment="section1">Раздел 1</a>\n<a [routerLink]="[\'/about\']" fragment="section2">Раздел 2</a>\n```\n\n```typescript\n// Получение фрагмента\nthis.route.fragment.subscribe(fragment => {\n  if (fragment) {\n    document.getElementById(fragment)?.scrollIntoView({ behavior: "smooth" });\n  }\n});\n```\n\n### Matrix params (необязательные в пути)\n\n```typescript\n// URL: /users;page=1;sort=name\n// В отличие от query (?page=1&sort=name), matrix params — часть пути\n\nthis.router.navigate(["/users", { page: 1, sort: "name" }]);\n\n// Получение:\nthis.route.paramMap.subscribe(params => {\n  console.log(params.get("page"));   // 1\n  console.log(params.get("sort"));   // name\n});\n```\n\n### Ключевые выводы\n\n- `:id` — path params (обязательные, часть URL)\n- `?page=1` — query params (опциональные, для фильтрации)\n- `#section` — fragment (якорь)\n- `queryParamsHandling: "merge"` — сохранение существующих params\n- ActivatedRoute.paramMap / queryParamMap — Observable\n- @Input() + withComponentInputBinding() — альтернатива',
        ],
        [
            'title' => '6.3 Дочерние маршруты',
            'slug' => 'angular-6-3-dochernie-marshruty',
            'type' => 'text',
            'sort_order' => 31,
            'is_free' => false,
            'content' => '## Дочерние маршруты\n\n### Что такое дочерние маршруты\n\nДочерние маршруты позволяют организовывать вложенные представления с общим layout.\n\n### Базовая вложенность\n\n```typescript\nconst routes: Routes = [\n  {\n    path: "admin",\n    component: AdminLayoutComponent,  // общий layout\n    children: [\n      { path: "", redirectTo: "dashboard", pathMatch: "full" },\n      { path: "dashboard", component: DashboardComponent },\n      { path: "users", component: AdminUsersComponent },\n      { path: "users/:id", component: AdminUserDetailComponent },\n      { path: "settings", component: SettingsComponent }\n    ]\n  }\n];\n```\n\n### AdminLayoutComponent\n\n```typescript\n@Component({\n  standalone: true,\n  imports: [RouterOutlet, RouterLink, CommonModule],\n  template: `\n    <div class="admin-layout">\n      <aside class="sidebar">\n        <nav>\n          <a routerLink="/admin/dashboard" routerLinkActive="active">📊 Дашборд</a>\n          <a routerLink="/admin/users" routerLinkActive="active">👥 Пользователи</a>\n          <a routerLink="/admin/settings" routerLinkActive="active">⚙️ Настройки</a>\n        </nav>\n      </aside>\n      <main class="content">\n        <router-outlet></router-outlet>  <!-- Дочерние маршруты здесь -->\n      </main>\n    </div>\n  `\n})\nexport class AdminLayoutComponent {}\n```\n\n### Многоуровневая вложенность\n\n```typescript\nconst routes: Routes = [\n  {\n    path: "products",\n    component: ProductsLayoutComponent,  // 1-й уровень\n    children: [\n      { path: "", component: ProductListComponent },\n      {\n        path: ":id",\n        component: ProductDetailComponent,\n        children: [                      // 2-й уровень\n          { path: "", redirectTo: "info", pathMatch: "full" },\n          { path: "info", component: ProductInfoComponent },\n          { path: "reviews", component: ProductReviewsComponent },\n          { path: "photos", component: ProductPhotosComponent }\n        ]\n      }\n    ]\n  }\n];\n```\n\n### Пустые пути и редиректы\n\n```typescript\nconst routes: Routes = [\n  {\n    path: "",\n    component: MainLayoutComponent,\n    children: [\n      { path: "", redirectTo: "home", pathMatch: "full" },  // / → /home\n      { path: "home", component: HomeComponent },\n      {\n        path: "users",\n        component: UsersComponent,\n        children: [\n          // Путь совпадает с родительским\n          { path: "", component: UserListComponent },\n          { path: ":id", component: UserDetailComponent }\n        ]\n      }\n    ]\n  },\n  { path: "**", redirectTo: "home" }  // 404 → home\n];\n```\n\n### Ключевые выводы\n\n- `children: [...]` для вложенных маршрутов\n- Каждый уровень имеет свой `<router-outlet>`\n- `path: ""` — пустой путь (совпадает с родительским)\n- `redirectTo` — перенаправление\n- Многоуровневая вложенность для сложных layout',
        ],
        [
            'title' => '6.4 Guards: CanActivate, CanDeactivate, Resolve',
            'slug' => 'angular-6-4-guards',
            'type' => 'text',
            'sort_order' => 32,
            'is_free' => false,
            'content' => '## Guards — защита маршрутов\n\n### Что такое Guards\n\nGuards — сервисы, которые контролируют доступ к маршрутам.\n\n### CanActivate — проверка доступа\n\n```typescript\nimport { inject } from "@angular/core";\nimport { CanActivateFn, Router } from "@angular/router";\n\n// Функциональный guard (Angular 14+)\nexport const authGuard: CanActivateFn = (route, state) => {\n  const authService = inject(AuthService);\n  const router = inject(Router);\n\n  if (authService.isAuthenticated()) {\n    return true;\n  }\n\n  // Сохраняем URL для редиректа после логина\n  router.navigate(["/login"], {\n    queryParams: { returnUrl: state.url }\n  });\n\n  return false;\n};\n\n// Guard с проверкой роли\nexport const roleGuard: CanActivateFn = (route) => {\n  const authService = inject(AuthService);\n  const requiredRole = route.data["role"];\n\n  return authService.hasRole(requiredRole);\n};\n\n// Использование:\nconst routes: Routes = [\n  {\n    path: "admin",\n    component: AdminComponent,\n    canActivate: [authGuard, roleGuard],\n    data: { role: "admin" }\n  },\n  {\n    path: "profile",\n    component: ProfileComponent,\n    canActivate: [authGuard]\n  }\n];\n```\n\n### CanActivateChild — защита дочерних маршрутов\n\n```typescript\nexport const adminGuard: CanActivateChildFn = (childRoute, state) => {\n  const authService = inject(AuthService);\n  return authService.isAdmin();\n};\n\n// Применение к родительскому маршруту\n{\n  path: "admin",\n  canActivateChild: [adminGuard],\n  children: [\n    { path: "dashboard", component: DashboardComponent },\n    { path: "users", component: UsersComponent }\n  ]\n}\n```\n\n### CanDeactivate — подтверждение выхода\n\n```typescript\nexport interface HasUnsavedChanges {\n  hasUnsavedChanges(): boolean;\n}\n\nexport const unsavedChangesGuard: CanDeactivateFn<HasUnsavedChanges> = (component) => {\n  if (component.hasUnsavedChanges()) {\n    return confirm("У вас есть несохранённые изменения. Выйти?");\n  }\n  return true;\n};\n\n// Использование в компоненте:\n@Component({...})\nexport class EditUserComponent implements HasUnsavedChanges {\n  form!: FormGroup;\n\n  hasUnsavedChanges(): boolean {\n    return this.form.dirty;\n  }\n}\n\n// В маршрутах:\n{\n  path: "users/:id/edit",\n  component: EditUserComponent,\n  canDeactivate: [unsavedChangesGuard]\n}\n```\n\n### Resolve — предзагрузка данных\n\n```typescript\nexport const userResolver: ResolveFn<User> = (route, state) => {\n  const userService = inject(UserService);\n  const id = Number(route.paramMap.get("id"));\n  return userService.getUser(id);\n};\n\n// Использование:\n{\n  path: "users/:id",\n  component: UserDetailComponent,\n  resolve: { user: userResolver }\n}\n\n// В компоненте:\n@Component({...})\nexport class UserDetailComponent {\n  constructor(private route: ActivatedRoute) {\n    // Данные доступны сразу!\n    this.route.data.subscribe(data => {\n      this.user = data["user"];\n    });\n  }\n}\n```\n\n### CanMatch — условный lazy loading (Angular 15+)\n\n```typescript\nexport const featureFlagGuard: CanMatchFn = (route, segments) => {\n  const featureFlags = inject(FeatureFlagsService);\n  const featureName = route.data?.["featureFlag"] as string;\n  return featureFlags.isEnabled(featureName);\n};\n\n// Использование:\nconst routes: Routes = [\n  {\n    path: "new-feature",\n    loadComponent: () => import("./new-feature/new-feature.component\"),\n    canMatch: [featureFlagGuard],\n    data: { featureFlag: "new-feature" }\n  },\n  {\n    path: "new-feature",\n    component: ComingSoonComponent  // fallback\n  }\n];\n```\n\n### Ключевые выводы\n\n- `CanActivate` — проверка доступа к маршруту\n- `CanActivateChild` — проверка доступа к дочерним маршрутам\n- `CanDeactivate` — подтверждение выхода\n- `Resolve` — предзагрузка данных\n- `CanMatch` — условный lazy loading\n- Функциональные guards — современный подход (Angular 14+)',
        ],
        [
            'title' => '6.5 Lazy Loading модулей',
            'slug' => 'angular-6-5-lazy-loading',
            'type' => 'text',
            'sort_order' => 33,
            'is_free' => false,
            'content' => '## Lazy Loading\n\n### Что такое Lazy Loading\n\nLazy Loading — загрузка кода модуля/компонента только при переходе на маршрут. Уменьшает размер начального бандла.\n\n### Lazy Loading Standalone Component\n\n```typescript\n// app.routes.ts\nconst routes: Routes = [\n  { path: "", component: HomeComponent },\n  {\n    path: "admin",\n    loadComponent: () => import("./admin/admin.component").then(m => m.AdminComponent)\n  },\n  {\n    path: "reports",\n    loadChildren: () => import("./reports/reports.routes\").then(m => m.reportRoutes)\n  }\n];\n\n// reports.routes.ts\nexport const reportRoutes: Routes = [\n  {\n    path: "",\n    component: ReportsLayoutComponent,\n    children: [\n      { path: "sales", component: SalesReportComponent },\n      { path: "users", component: UsersReportComponent },\n      { path: "traffic", component: TrafficReportComponent }\n    ]\n  }\n];\n```\n\n### Lazy Loading с NgModule (legacy)\n\n```typescript\nconst routes: Routes = [\n  {\n    path: "admin",\n    loadChildren: () => import("./admin/admin.module").then(m => m.AdminModule)\n  }\n];\n\n// admin-routing.module.ts\nconst routes: Routes = [\n  { path: "", component: AdminDashboardComponent },\n  { path: "users", component: AdminUsersComponent }\n];\n```\n\n### Preloading Strategy\n\n```typescript\n// 1. NoPreloading (по умолчанию) — только при переходе\n// 2. PreloadAllModules — все модули в фоне\n// 3. Custom — выборочная предзагрузка\n\nimport { provideRouter, withPreloading, PreloadAllModules } from "@angular/router";\n\nexport const appConfig: ApplicationConfig = {\n  providers: [\n    provideRouter(\n      routes,\n      withPreloading(PreloadAllModules)  // предзагрузка всех\n    )\n  ]\n};\n\n// Кастомная стратегия — только важные модули\nexport class SelectivePreloadingStrategy implements PreloadingStrategy {\n  preload(route: Route, load: () => Observable<any>): Observable<any> {\n    if (route.data?.["preload"]) {\n      return load();\n    }\n    return of(null);  // не предзагружать\n  }\n}\n\n// Использование:\n{\n  path: "dashboard",\n  loadComponent: () => import("./dashboard.component"),\n  data: { preload: true }  // предзагрузить\n}\n```\n\n### Ключевые выводы\n\n- `loadComponent` для standalone\n- `loadChildren` для NgModules\n- `PreloadAllModules` для предзагрузки\n- Кастомная стратегия для выборочной предзагрузки\n- Lazy Loading уменьшает размер initial bundle',
        ],

        // ===== MODULE 6 QUIZ =====
        [
            'title' => '📝 Тест: Роутинг и навигация',
            'slug' => 'quiz-angular-6-routing',
            'type' => 'quiz',
            'sort_order' => 34,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 6: Роутинг',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой элемент вставляет компонент маршрута?', 'type' => 'single', 'options' => ['<router>', '<router-outlet>', '<router-view>', '<outlet>'], 'correct_answer' => 1, 'explanation' => '<router-outlet> — точка вставки компонента текущего маршрута.', 'xp' => 5],
                    ['question' => 'Как получить параметр :id из URL?', 'type' => 'single', 'options' => ['this.route.params', 'this.route.paramMap', 'this.route.queryParams', 'this.route.data'], 'correct_answer' => 1, 'explanation' => 'paramMap.get("id") для параметров пути.', 'xp' => 10],
                    ['question' => 'Какой guard проверяет доступ к маршруту?', 'type' => 'single', 'options' => ['CanDeactivate', 'CanActivate', 'Resolve', 'CanLoad'], 'correct_answer' => 1, 'explanation' => 'CanActivate — проверка доступа к маршруту.', 'xp' => 10],
                    ['question' => 'Как сделать lazy loading компонента?', 'type' => 'single', 'options' => ['loadComponent', 'lazyComponent', 'deferComponent', 'asyncComponent'], 'correct_answer' => 0, 'explanation' => 'loadComponent для lazy loading standalone компонентов.', 'xp' => 10],
                    ['question' => 'Как сделать редирект с пустого пути?', 'type' => 'single', 'options' => ['redirectTo', 'redirect', 'navigateTo', 'forward'], 'correct_answer' => 0, 'explanation' => 'redirectTo с pathMatch: "full" для редиректа.', 'xp' => 5],
                    ['question' => 'Что делает Resolve guard?', 'type' => 'single', 'options' => ['Проверяет доступ', 'Предзагружает данные', 'Подтверждает выход', 'Проверяет роль'], 'correct_answer' => 1, 'explanation' => 'Resolve предзагружает данные до активации маршрута.', 'xp' => 10],
                    ['question' => 'Как добавить query параметры?', 'type' => 'single', 'options' => ['queryParams', 'queryParams', 'params', 'fragment'], 'correct_answer' => 0, 'explanation' => '[queryParams]="{page: 1}" для query параметров.', 'xp' => 10],
                    ['question' => 'Что такое PreloadingStrategy?', 'type' => 'single', 'options' => ['Стратегия кэширования', 'Стратегия предзагрузки модулей', 'Стратегия сжатия', 'Стратегия рендеринга'], 'correct_answer' => 1, 'explanation' => 'PreloadingStrategy определяет, какие lazy модули загружать заранее.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],


        // ===================== MODULE 7: ФОРМЫ (4 lessons + quiz) =====================
        [
            'title' => '7.1 Template-driven Forms',
            'slug' => 'angular-7-1-template-forms',
            'type' => 'text',
            'sort_order' => 35,
            'is_free' => false,
            'content' => '## Template-driven Forms

### Что такое Template-driven формы

Формы, где логика определяется в шаблоне с помощью директив. Подходят для простых форм.

### Импорт

```typescript
import { FormsModule } from "@angular/forms";

@Component({
  standalone: true,
  imports: [FormsModule],
  // ...
})
```

### Базовая форма

```html
<form #loginForm="ngForm" (ngSubmit)="onSubmit(loginForm)">
  <div>
    <label>Email:</label>
    <input
      type="email"
      name="email"
      [(ngModel)]="user.email"
      #email="ngModel"
      required
      email>

    <div *ngIf="email.invalid && email.touched" class="error">
      <div *ngIf="email.errors?.[\'required\']">Email обязателен</div>
      <div *ngIf="email.errors?.[\'email\']">Неверный формат email</div>
    </div>
  </div>

  <div>
    <label>Пароль:</label>
    <input
      type="password"
      name="password"
      [(ngModel)]="user.password"
      #password="ngModel"
      required
      minlength="8">

    <div *ngIf="password.invalid && password.touched" class="error">
      <div *ngIf="password.errors?.[\'required\']">Пароль обязателен</div>
      <div *ngIf="password.errors?.[\'minlength\']">
        Минимум {{ password.errors?.[\'minlength\'].requiredLength }} символов
      </div>
    </div>
  </div>

  <button type="submit" [disabled]="loginForm.invalid">Войти</button>
</form>
```

### Компонент

```typescript
@Component({ templateUrl: "./login.component.html" })
export class LoginComponent {
  user = { email: "", password: "" };

  onSubmit(form: NgForm): void {
    if (form.valid) {
      console.log("Form submitted:", this.user);
      form.reset();
    }
  }
}
```

### Ключевые выводы

- `FormsModule` для template-driven
- `[(ngModel)]` — two-way binding
- `#ref="ngModel"` — ссылка на контрол
- Подходит для простых форм (до 5-6 полей)',
        ],
        [
            'title' => '7.2 Reactive Forms',
            'slug' => 'angular-7-2-reactive-forms',
            'type' => 'text',
            'sort_order' => 36,
            'is_free' => false,
            'content' => '## Reactive Forms

### Что такое Reactive Forms

Формы, где логика определяется в коде компонента. Подходят для сложных форм с динамической валидацией.

### Импорт

```typescript
import { ReactiveFormsModule, FormBuilder, FormGroup, Validators } from "@angular/forms";

@Component({
  standalone: true,
  imports: [ReactiveFormsModule]
})
export class LoginComponent { }
```

### FormControl и FormGroup

```typescript
export class LoginComponent implements OnInit {
  loginForm: FormGroup;

  constructor(private fb: FormBuilder) {
    this.loginForm = this.fb.group({
      email: ["", [Validators.required, Validators.email]],
      password: ["", [Validators.required, Validators.minLength(8)]],
      remember: [false]
    });
  }

  ngOnInit(): void {
    this.loginForm.get("email")?.valueChanges.subscribe(value => {
      console.log("Email changed:", value);
    });

    this.loginForm.statusChanges.subscribe(status => {
      console.log("Form status:", status);
    });
  }

  onSubmit(): void {
    if (this.loginForm.valid) {
      console.log(this.loginForm.value);
      this.loginForm.reset();
    }
  }
}
```

### Ключевые выводы

- `ReactiveFormsModule` для реактивных форм
- `FormGroup` + `FormControl` + `FormArray`
- formControlName, formGroupName, formArrayName
- Подходит для сложных и динамических форм',
        ],
        [
            'title' => '7.3 Валидация: встроенная и кастомная',
            'slug' => 'angular-7-3-validaciya',
            'type' => 'text',
            'sort_order' => 37,
            'is_free' => false,
            'content' => '## Валидация форм

### Встроенные валидаторы

```typescript
import { Validators } from "@angular/forms";

Validators.required          // обязательное поле
Validators.requiredTrue      // должно быть true (checkbox)
Validators.email             // email формат
Validators.minLength(8)      // минимальная длина
Validators.maxLength(100)    // максимальная длина
Validators.min(18)           // минимальное число
Validators.max(120)          // максимальное число
Validators.pattern("[a-z]+") // регулярное выражение
```

### Кастомный валидатор

```typescript
export function forbiddenNameValidator(forbiddenName: string): ValidatorFn {
  return (control: AbstractControl): ValidationErrors | null => {
    const forbidden = control.value?.toLowerCase() === forbiddenName.toLowerCase();
    return forbidden ? { forbiddenName: { value: control.value } } : null;
  };
}
```

### Ключевые выводы

- Встроенные: required, email, minLength, pattern
- Кастомные: ValidatorFn или AsyncValidatorFn
- setErrors() — ручная установка ошибок',
        ],
        [
            'title' => '7.4 Динамические формы (FormArray)',
            'slug' => 'angular-7-4-dinamicheskie-formy',
            'type' => 'text',
            'sort_order' => 38,
            'is_free' => false,
            'content' => '## Динамические формы с FormArray

### FormArray — массив контролов

```typescript
export class InvoiceFormComponent {
  invoiceForm = this.fb.group({
    invoiceNumber: ["", Validators.required],
    date: [new Date().toISOString().split("T")[0], Validators.required],
    client: this.fb.group({
      name: ["", Validators.required],
      email: ["", [Validators.required, Validators.email]]
    }),
    lineItems: this.fb.array([])
  });

  get lineItems(): FormArray {
    return this.invoiceForm.get("lineItems") as FormArray;
  }

  createLineItem(): FormGroup {
    return this.fb.group({
      description: ["", Validators.required],
      quantity: [1, [Validators.required, Validators.min(1)]],
      unitPrice: [0, [Validators.required, Validators.min(0)]],
      total: [{ value: 0, disabled: true }]
    });
  }

  addLineItem(): void {
    this.lineItems.push(this.createLineItem());
  }

  removeLineItem(index: number): void {
    this.lineItems.removeAt(index);
  }
}
```

### Ключевые выводы

- `FormArray` — массив FormGroup/FormControl
- `addControl`, `removeAt`, `clear` — управление
- valueChanges для авто-расчета
- patchValue для загрузки данных',
        ],

        // ===== MODULE 7 QUIZ =====
        [
            'title' => '📝 Тест: Формы',
            'slug' => 'quiz-angular-7-forms',
            'type' => 'quiz',
            'sort_order' => 39,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 7: Формы',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой модуль для template-driven форм?', 'type' => 'single', 'options' => ['ReactiveFormsModule', 'FormsModule', 'FormModule', 'TemplateFormsModule'], 'correct_answer' => 1, 'explanation' => 'FormsModule для template-driven форм.', 'xp' => 5],
                    ['question' => 'Какой модуль для reactive форм?', 'type' => 'single', 'options' => ['FormsModule', 'ReactiveFormsModule', 'FormBuilderModule', 'FormGroupModule'], 'correct_answer' => 1, 'explanation' => 'ReactiveFormsModule для реактивных форм.', 'xp' => 5],
                    ['question' => 'Что такое FormArray?', 'type' => 'single', 'options' => ['Группа контролов', 'Массив контролов', 'Контрол массива', 'Тип для массива'], 'correct_answer' => 1, 'explanation' => 'FormArray — массив FormControl или FormGroup.', 'xp' => 10],
                    ['question' => 'Как получить Observable изменений значения?', 'type' => 'single', 'options' => ['valueChanges', 'changes', 'value$', 'onChange'], 'correct_answer' => 0, 'explanation' => 'valueChanges — Observable изменений значения.', 'xp' => 10],
                    ['question' => 'Как сделать кастомный валидатор?', 'type' => 'single', 'options' => ['ValidatorFn функция', 'CustomValidator класс', 'validate() метод', 'Все варианты'], 'correct_answer' => 3, 'explanation' => 'Любой из вариантов работает.', 'xp' => 15],
                    ['question' => 'Что такое cross-field валидация?', 'type' => 'single', 'options' => ['Валидация нескольких форм', 'Валидация на уровне группы', 'Валидация полей', 'Валидация cross-site'], 'correct_answer' => 1, 'explanation' => 'Cross-field — валидатор на уровне FormGroup.', 'xp' => 10],
                    ['question' => 'Как добавить контрол в FormArray?', 'type' => 'single', 'options' => ['push()', 'addControl()', 'insert()', 'append()'], 'correct_answer' => 0, 'explanation' => 'push() добавляет контрол в FormArray.', 'xp' => 10],
                    ['question' => 'Что такое FormRecord?', 'type' => 'single', 'options' => ['Запись формы', 'Форма с динамическими ключами', 'Тип для записи', 'История формы'], 'correct_answer' => 1, 'explanation' => 'FormRecord для форм с неизвестными заранее ключами.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 8: HTTP И API (4 lessons + quiz) =====================
        [
            'title' => '8.1 HttpClient и типизированные запросы',
            'slug' => 'angular-8-1-httpclient',
            'type' => 'text',
            'sort_order' => 40,
            'is_free' => false,
            'content' => '## HttpClient и типизированные запросы

### Setup

```typescript
import { provideHttpClient } from "@angular/common/http";

bootstrapApplication(AppComponent, {
  providers: [provideHttpClient()]
});
```

### CRUD с типизацией

```typescript
interface User { id: number; name: string; email: string; role: string; createdAt: string; }

@Injectable({ providedIn: "root" })
export class UserApiService {
  private api = inject(HttpClient);
  private baseUrl = "/api/users";

  getUsers(): Observable<User[]> {
    return this.api.get<User[]>(this.baseUrl);
  }

  getUser(id: number): Observable<User> {
    return this.api.get<User>(`${this.baseUrl}/${id}`);
  }

  createUser(user: Omit<User, "id" | "createdAt">): Observable<User> {
    return this.api.post<User>(this.baseUrl, user);
  }

  deleteUser(id: number): Observable<void> {
    return this.api.delete<void>(`${this.baseUrl}/${id}`);
  }
}
```

### Ключевые выводы

- `provideHttpClient()` — подключение
- Generic типы для ответов
- HttpParams / HttpHeaders
- observe: "response" для метаданных',
        ],
        [
            'title' => '8.2 Interceptors: логирование, токены, кэширование',
            'slug' => 'angular-8-2-interceptors',
            'type' => 'text',
            'sort_order' => 41,
            'is_free' => false,
            'content' => '## Interceptors — перехватчики HTTP

### Auth Interceptor

```typescript
export const authInterceptor: HttpInterceptorFn = (req, next) => {
  const token = localStorage.getItem("access_token");
  if (token) {
    req = req.clone({ setHeaders: { Authorization: `Bearer ${token}` } });
  }
  return next(req);
};
```

### Error Interceptor

```typescript
export const errorInterceptor: HttpInterceptorFn = (req, next) => {
  return next(req).pipe(
    catchError((error: HttpErrorResponse) => {
      const router = inject(Router);
      switch (error.status) {
        case 401:
          router.navigate(["/login"]);
          break;
        case 403:
          console.error("Access denied");
          break;
        case 500:
          console.error("Server error");
          break;
      }
      return throwError(() => error);
    })
  );
};
```

### Ключевые выводы

- Interceptors — цепочка обработчиков
- Функциональные интерсепторы (Angular 15+)
- inject() для DI внутри interceptors',
        ],
        [
            'title' => '8.3 Обработка ошибок и retry',
            'slug' => 'angular-8-3-error-handling-retry',
            'type' => 'text',
            'sort_order' => 42,
            'is_free' => false,
            'content' => '## Обработка ошибок и Retry

### Retry With Backoff

```typescript
export function retryWithBackoff(maxRetries = 3, baseDelay = 1000) {
  return (source: Observable<any>) => source.pipe(
    retryWhen(errors => errors.pipe(
      scan((count, error) => {
        if (count >= maxRetries || error.status < 500) throw error;
        return count + 1;
      }, 0),
      delayWhen(count => timer(count * baseDelay))
    ))
  );
}
```

### Ключевые выводы

- retryWhen + scan + delay — backoff retry
- Обрабатывайте только 5xx (серверные)
- 4xx — не retry (логика клиента)',
        ],
        [
            'title' => '8.4 Загрузка файлов и прогресс',
            'slug' => 'angular-8-4-file-upload',
            'type' => 'text',
            'sort_order' => 43,
            'is_free' => false,
            'content' => '## Загрузка файлов и отслеживание прогресса

```typescript
@Injectable({ providedIn: "root" })
export class FileUploadService {
  private http = inject(HttpClient);

  upload(file: File, url: string = "/api/upload"): Observable<UploadProgress> {
    const formData = new FormData();
    formData.append("file", file);

    return this.http.post(url, formData, {
      reportProgress: true,
      observe: "events"
    }).pipe(
      filter(event => event.type === HttpEventType.UploadProgress || event.type === HttpEventType.Response),
      map(event => {
        if (event.type === HttpEventType.UploadProgress) {
          const progress = event.total ? Math.round(100 * event.loaded / event.total) : 0;
          return { progress, state: "uploading" as const };
        }
        if (event.type === HttpEventType.Response) {
          return { progress: 100, state: "done" as const, response: event.body };
        }
        return { progress: 0, state: "idle" as const };
      })
    );
  }
}
```

### Ключевые выводы

- FormData для файлов
- reportProgress: true + observe: "events"
- HttpEventType.UploadProgress для прогресса',
        ],

        // ===== MODULE 8 QUIZ =====
        [
            'title' => '📝 Тест: HTTP и работа с API',
            'slug' => 'quiz-angular-8-http',
            'type' => 'quiz',
            'sort_order' => 44,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 8: HTTP и API',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Как включить HttpClient?', 'type' => 'single', 'options' => ['import HttpClientModule', 'provideHttpClient()', 'import HttpClient', 'add HttpClient'], 'correct_answer' => 1, 'explanation' => 'provideHttpClient() — современный способ.', 'xp' => 5],
                    ['question' => 'Как отслеживать прогресс загрузки?', 'type' => 'single', 'options' => ['reportProgress: true', 'trackProgress: true', 'observe: "progress"', 'onProgress()'], 'correct_answer' => 0, 'explanation' => 'reportProgress: true включает отслеживание прогресса.', 'xp' => 10],
                    ['question' => 'Что делает HttpInterceptor?', 'type' => 'single', 'options' => ['Middleware для HTTP', 'Сервис для кэширования', 'Компонент для запросов', 'Провайдер для HTTP'], 'correct_answer' => 0, 'explanation' => 'Interceptor — middleware для HTTP запросов.', 'xp' => 10],
                    ['question' => 'Как сделать retry с задержкой?', 'type' => 'single', 'options' => ['retry(3, 1000)', 'retryWhen + delay', 'retryDelay(1000)', 'repeat(3)'], 'correct_answer' => 1, 'explanation' => 'retryWhen с delay для retry с задержкой.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 9: RxJS И OBSERVABLES (4 lessons + quiz) =====================
        [
            'title' => '9.1 Observables vs Promises',
            'slug' => 'angular-9-1-observables-promises',
            'type' => 'text',
            'sort_order' => 45,
            'is_free' => false,
            'content' => '## Observables vs Promises

### Ключевая разница

```typescript
// Promise — одно значение, неотменяемый
const promise = fetch("/api/users");

// Observable — поток значений, отменяемый
const observable = this.http.get("/api/users");
const subscription = observable.subscribe(users => console.log(users));
subscription.unsubscribe(); // можно отменить!
```

### Subjects

```typescript
// Subject — multicast, можно next()
const subject = new Subject<number>();
subject.subscribe(v => console.log("A:", v));
subject.next(1); // A: 1

// BehaviorSubject — с начальным значением
const behavior = new BehaviorSubject<string>("initial");
behavior.subscribe(v => console.log(v)); // "initial"
behavior.value; // "initial" (синхронный доступ!)

// ReplaySubject — хранит историю
const replay = new ReplaySubject<number>(2);
replay.next(1); replay.next(2); replay.next(3);
replay.subscribe(v => console.log(v)); // 2, 3 (только 2 последних)
```

### Ключевые выводы

- Observable — ленивый, отменяемый, может быть потоком
- Promise — eager, неотменяемый, одно значение
- Subject — multicast Observable
- BehaviorSubject — с начальным значением',
        ],
        [
            'title' => '9.2 Операторы: map, filter, switchMap, mergeMap',
            'slug' => 'angular-9-2-operatory-rxjs',
            'type' => 'text',
            'sort_order' => 46,
            'is_free' => false,
            'content' => '## Операторы RxJS

### Создание

```typescript
import { of, from, fromEvent, interval, timer } from "rxjs";

of(1, 2, 3);                    // 1, 2, 3
from([1, 2, 3]);                 // 1, 2, 3
from(fetch("/api"));            // из Promise
fromEvent(button, "click");     // из DOM события
interval(1000);                  // 0, 1, 2... каждую секунду
timer(3000);                     // 0 через 3 секунды
```

### Higher-order operators

```typescript
// switchMap — отменяет предыдущий (поиск)
searchInput.valueChanges.pipe(
  debounceTime(300),
  switchMap(term => this.api.search(term))
);

// mergeMap — параллельно
from([1, 2, 3]).pipe(
  mergeMap(id => this.api.getUser(id))
);

// concatMap — последовательно
from([1, 2, 3]).pipe(
  concatMap(id => this.api.getUser(id))
);

// exhaustMap — игнорирует новые пока активен
saveButton.clicks.pipe(
  exhaustMap(() => this.api.save(data))
);
```

### Ключевые выводы

- switchMap — отменить предыдущий (поиск)
- mergeMap — параллельно (загрузка списка)
- concatMap — последовательно (очередь)
- exhaustMap — игнорировать повторные (submit)',
        ],
        [
            'title' => '9.3 Subjects: BehaviorSubject, ReplaySubject',
            'slug' => 'angular-9-3-subjects',
            'type' => 'text',
            'sort_order' => 47,
            'is_free' => false,
            'content' => '## Subjects для состояния

### BehaviorSubject для сервиса состояния

```typescript
@Injectable({ providedIn: "root" })
export class AuthStateService {
  private user = new BehaviorSubject<User | null>(null);
  user$ = this.user.asObservable();

  get currentUser(): User | null {
    return this.user.value;
  }

  login(user: User): void { this.user.next(user); }
  logout(): void { this.user.next(null); }
}
```

### Subject для меж-компонентной связи

```typescript
@Injectable({ providedIn: "root" })
export class EventBusService {
  private events = new Subject<AppEvent>();
  events$ = this.events.asObservable();

  emit(event: AppEvent): void { this.events.next(event); }
}
```

### Ключевые выводы

- BehaviorSubject — с текущим значением (.value)
- ReplaySubject — хранит N последних значений
- asObservable() — скрыть .next() от внешнего мира
- Всегда отписывайтесь от Subject!',
        ],
        [
            'title' => '9.4 Управление подписками: AsyncPipe, takeUntil, DestroyRef',
            'slug' => 'angular-9-4-upravlenie-podpiskami',
            'type' => 'text',
            'sort_order' => 48,
            'is_free' => false,
            'content' => '## Управление подписками

### AsyncPipe — лучший способ

```typescript
// AsyncPipe сам подписывается и отписывается!
@Component({
  template: `<div *ngIf="users$ | async as users">...</div>`
})
export class AsyncPipeExample {
  users$ = this.userService.getUsers();
}
```

### takeUntilDestroyed (Angular 16+)

```typescript
@Component({...})
export class Example {
  constructor() {
    interval(1000).pipe(
      takeUntilDestroyed() // автоматически!
    ).subscribe(v => console.log(v));
  }
}
```

### Ключевые выводы

- AsyncPipe — лучший способ (автоматическая отписка)
- takeUntil(destroy$) — классический паттерн
- takeUntilDestroyed() — Angular 16+ (без Subject!)
- Всегда отписывайтесь! Иначе утечка памяти',
        ],

        // ===== MODULE 9 QUIZ =====
        [
            'title' => '📝 Тест: RxJS и Observables',
            'slug' => 'quiz-angular-9-rxjs',
            'type' => 'quiz',
            'sort_order' => 49,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 9: RxJS',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Чем отличается Observable от Promise?', 'type' => 'single', 'options' => ['Observable — поток значений, отменяемый', 'Promise быстрее', 'Нет разницы', 'Observable — только одно значение'], 'correct_answer' => 0, 'explanation' => 'Observable — ленивый поток значений, отменяемый.', 'xp' => 10],
                    ['question' => 'Какой Subject хранит последнее значение?', 'type' => 'single', 'options' => ['Subject', 'BehaviorSubject', 'ReplaySubject', 'AsyncSubject'], 'correct_answer' => 1, 'explanation' => 'BehaviorSubject хранит последнее значение.', 'xp' => 10],
                    ['question' => 'Какой оператор отменяет предыдущий Observable?', 'type' => 'single', 'options' => ['mergeMap', 'switchMap', 'concatMap', 'exhaustMap'], 'correct_answer' => 1, 'explanation' => 'switchMap отменяет предыдущий внутренний Observable.', 'xp' => 10],
                    ['question' => 'Как автоматически отписаться в Angular 16+?', 'type' => 'single', 'options' => ['takeUntil()', 'takeUntilDestroyed()', 'async pipe', 'unsubscribe()'], 'correct_answer' => 1, 'explanation' => 'takeUntilDestroyed() — автоматическая отписка (Angular 16+).', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 10: ПРОДВИНУТЫЕ ТЕМЫ (3 lessons + quiz) =====================
        [
            'title' => '10.1 Signals — новый реактивный подход (Angular 16+)',
            'slug' => 'angular-10-1-signals',
            'type' => 'text',
            'sort_order' => 50,
            'is_free' => false,
            'content' => '## Signals — новый реактивный подход

### Что такое Signals

Signals — новая реактивная система Angular, которая заменит Zone.js в будущем.

### Создание и чтение

```typescript
import { signal, computed, effect } from "@angular/core";

const count = signal(0);
const name = signal<string>("Angular");

// Чтение (функция, а не свойство!)
console.log(count());  // 0

// Запись
count.set(5);                    // новое значение
count.update(v => v + 1);        // на основе текущего
```

### Computed

```typescript
const firstName = signal("Иван");
const lastName = signal("Петров");
const fullName = computed(() => `${firstName()} ${lastName()}`);
// fullName() автоматически обновляется!
```

### Ключевые выводы

- signal() — реактивное значение
- computed() — вычисляемое значение
- effect() — побочные эффекты
- Signals читаются как функции: count()
- Будущее Angular — без Zone.js',
        ],
        [
            'title' => '10.2 State Management с NgRx',
            'slug' => 'angular-10-2-ngrx',
            'type' => 'text',
            'sort_order' => 51,
            'is_free' => false,
            'content' => '## State Management с NgRx

### Что такое NgRx

NgRx — библиотека для управления состоянием, основанная на Redux паттерне.

### Основные концепции

```
Component → Dispatch Action → Reducer → New State → Selector → Component
     ↑                                                        │
     └──────────────────── Effect ◄───────────────────────────┘
                              │
                              ▼
                           Service (API)
```

### Store, Actions, Reducer, Effects

```typescript
// Action
export const loadUsers = createAction("[User] Load Users");
export const loadUsersSuccess = createAction("[User] Load Users Success", props<{ users: User[] }>());

// Reducer
export const userReducer = createReducer(
  initialState,
  on(loadUsers, state => ({ ...state, loading: true })),
  on(loadUsersSuccess, (state, { users }) => ({ ...state, users, loading: false }))
);

// Effect
export const loadUsers$ = createEffect(() => this.actions$.pipe(
  ofType(loadUsers),
  mergeMap(() => this.userService.getUsers().pipe(
    map(users => loadUsersSuccess({ users }))
  ))
));
```

### Ключевые выводы

- NgRx — Redux для Angular
- Store, Actions, Reducers, Effects, Selectors
- Однонаправленный поток данных
- Хорош для больших приложений (>50k строк)',
        ],
        [
            'title' => '10.3 SSR и Angular Universal',
            'slug' => 'angular-10-3-ssr-universal',
            'type' => 'text',
            'sort_order' => 52,
            'is_free' => false,
            'content' => '## SSR с Angular Universal

### Что такое SSR

Server-Side Rendering — рендеринг Angular-приложения на сервере для быстрого первоначального отображения и SEO.

### Добавление SSR

```bash
ng add @angular/ssr
```

### Hydration (Angular 16+)

```typescript
import { provideClientHydration } from "@angular/platform-browser";
bootstrapApplication(AppComponent, {
  providers: [provideClientHydration()]
});
```

### SEO

```typescript
import { Meta, Title } from "@angular/platform-browser";

@Component({...})
export class SeoComponent {
  constructor(private meta: Meta, private title: Title) {}

  ngOnInit(): void {
    this.title.setTitle("Angular Курс");
    this.meta.addTags([
      { name: "description", content: "Полный курс Angular" },
      { name: "keywords", content: "Angular, TypeScript, RxJS" },
    ]);
  }
}
```

### Ключевые выводы

- SSR для SEO и быстрого первого рендеринга
- `ng add @angular/ssr` — добавление SSR
- meta/Title для SEO',
        ],

        // ===== MODULE 10 QUIZ =====
        [
            'title' => '📝 Тест: Продвинутые темы',
            'slug' => 'quiz-angular-10-advanced',
            'type' => 'quiz',
            'sort_order' => 53,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 10: Продвинутые темы',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Как создать сигнал в Angular?', 'type' => 'single', 'options' => ['new Signal()', 'signal()', 'createSignal()', '$signal()'], 'correct_answer' => 1, 'explanation' => 'signal() создаёт реактивное значение.', 'xp' => 5],
                    ['question' => 'Что такое NgRx?', 'type' => 'single', 'options' => ['Библиотека для форм', 'State Management', 'HTTP библиотека', 'Роутинг'], 'correct_answer' => 1, 'explanation' => 'NgRx — библиотека для управления состоянием.', 'xp' => 10],
                    ['question' => 'Что такое SSR?', 'type' => 'single', 'options' => ['Серверный рендеринг', 'Статический сайт', 'Безопасность', 'Стили'], 'correct_answer' => 0, 'explanation' => 'SSR — Server-Side Rendering.', 'xp' => 10],
                    ['question' => 'Что делает Hydration?', 'type' => 'single', 'options' => ['Увлажняет CSS', 'Делает SSR страницу реактивной', 'Очищает память', 'Ускоряет сборку'], 'correct_answer' => 1, 'explanation' => 'Hydration добавляет реактивность к SSR.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 11: ТЕСТИРОВАНИЕ (2 lessons + quiz) =====================
        [
            'title' => '11.1 Unit-тесты: Jasmine + TestBed',
            'slug' => 'angular-11-1-unit-tests',
            'type' => 'text',
            'sort_order' => 54,
            'is_free' => false,
            'content' => '## Unit-тестирование в Angular

### Настройка

```typescript
import { TestBed, ComponentFixture } from "@angular/core/testing";
import { provideHttpClient } from "@angular/common/http";
import { HttpTestingController, provideHttpClientTesting } from "@angular/common/http/testing";
```

### Тестирование сервиса

```typescript
describe("UserService", () => {
  let service: UserService;
  let httpMock: HttpTestingController;

  beforeEach(() => {
    TestBed.configureTestingModule({
      providers: [UserService, provideHttpClient(), provideHttpClientTesting()]
    });
    service = TestBed.inject(UserService);
    httpMock = TestBed.inject(HttpTestingController);
  });

  it("should get users", () => {
    service.getUsers().subscribe(users => {
      expect(users.length).toBe(2);
    });
    const req = httpMock.expectOne("/api/users");
    req.flush([{ id: 1, name: "Иван" }, { id: 2, name: "Мария" }]);
  });
});
```

### Ключевые выводы

- `TestBed.configureTestingModule` — настройка тестового модуля
- `HttpTestingController` — mock HTTP
- `fixture.detectChanges()` — запуск change detection',
        ],
        [
            'title' => '11.2 E2E тесты с Cypress',
            'slug' => 'angular-11-2-e2e-cypress',
            'type' => 'text',
            'sort_order' => 55,
            'is_free' => false,
            'content' => '## E2E тесты с Cypress

### Установка

```bash
npm install cypress --save-dev
npx cypress open
```

### Первый тест

```typescript
describe("Login Flow", () => {
  beforeEach(() => cy.visit("/login"));

  it("should display login form", () => {
    cy.get("input[name=\\"email\\"]").should("be.visible");
    cy.get("button[type=submit]").should("be.disabled");
  });

  it("should login successfully", () => {
    cy.intercept("POST", "/api/login", { statusCode: 200, body: { token: "jwt" } });
    cy.get("input[name=\\"email\\"]").type("ivan@test.com");
    cy.get("input[name=\\"password\\"]").type("password123");
    cy.get("button[type=submit]").click();
    cy.url().should("include", "/dashboard");
  });
});
```

### Ключевые выводы

- E2E тесты через Cypress
- cy.intercept для мока API
- cy.visit для навигации
- Команды chainable (цепочки)',
        ],

        // ===== MODULE 11 QUIZ =====
        [
            'title' => '📝 Тест: Тестирование',
            'slug' => 'quiz-angular-11-testing',
            'type' => 'quiz',
            'sort_order' => 56,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест по модулю 11: Тестирование',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой фреймворк для unit-тестов в Angular?', 'type' => 'single', 'options' => ['Mocha', 'Jasmine', 'Jest', 'Ava'], 'correct_answer' => 1, 'explanation' => 'Angular использует Jasmine + Karma.', 'xp' => 5],
                    ['question' => 'Что такое TestBed?', 'type' => 'single', 'options' => ['Тестовый сервер', 'Утилита для настройки тестов', 'Библиотека', 'Mock сервис'], 'correct_answer' => 1, 'explanation' => 'TestBed.configureTestingModule для настройки тестов.', 'xp' => 10],
                    ['question' => 'Как создать mock сервиса в Jasmine?', 'type' => 'single', 'options' => ['mock()', 'createSpyObj()', 'fake()', 'stub()'], 'correct_answer' => 1, 'explanation' => 'jasmine.createSpyObj() создаёт mock.', 'xp' => 10],
                    ['question' => 'Какой инструмент для E2E тестов?', 'type' => 'single', 'options' => ['Jasmine', 'Cypress', 'Karma', 'Protractor'], 'correct_answer' => 1, 'explanation' => 'Cypress — современный инструмент E2E.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 12: ФИНАЛЬНЫЙ ПРОЕКТ (3 lessons) =====================
        [
            'title' => '12.1 Архитектура приложения (корпоративный дашборд)',
            'slug' => 'angular-12-1-arhitektura',
            'type' => 'text',
            'sort_order' => 57,
            'is_free' => false,
            'content' => '## Архитектура корпоративного дашборда

### Структура проекта

```
src/
├── app/
│   ├── core/                     # Singleton сервисы
│   │   ├── services/api/         # API сервисы
│   │   ├── services/auth/        # Auth сервисы
│   │   ├── interceptors/         # HTTP interceptors
│   │   └── guards/               # Route guards
│   ├── shared/                   # Переиспользуемые компоненты
│   │   ├── components/           # table, chart, modal
│   │   ├── directives/           # Кастомные директивы
│   │   └── pipes/               # Кастомные пайпы
│   ├── features/                 # Lazy loaded модули
│   │   ├── dashboard/
│   │   ├── users/
│   │   └── reports/
│   └── layouts/
├── assets/
└── environments/
```

### Route Structure

```typescript
const routes: Routes = [
  { path: "", component: MainLayoutComponent, canActivate: [authGuard],
    children: [
      { path: "dashboard", loadComponent: () => import("./features/dashboard") },
      { path: "users", loadChildren: () => import("./features/users/routes") }
    ]
  },
  { path: "auth", component: AuthLayoutComponent,
    children: [
      { path: "login", component: LoginComponent }
    ]
  },
  { path: "**", component: NotFoundComponent }
];
```

### Ключевые выводы

- Core — singleton сервисы (один раз)
- Shared — переиспользуемые компоненты
- Features — lazy loaded модули
- Масштабируемая архитектура для enterprise',
        ],
        [
            'title' => '12.2 Generic Table Component и деплой',
            'slug' => 'angular-12-2-generic-table-deploy',
            'type' => 'text',
            'sort_order' => 58,
            'is_free' => false,
            'content' => '## Generic Table Component и деплой

### Generic Table Component

```typescript
@Component({
  selector: "app-data-table",
  template: `
    <table>
      <thead><tr><th *ngFor="let col of columns">{{ col.label }}</th></tr></thead>
      <tbody>
        <tr *ngFor="let row of data; trackBy: trackByFn">
          <td *ngFor="let col of columns">{{ getCellValue(row, col.key) }}</td>
        </tr>
      </tbody>
    </table>
  `
})
export class DataTableComponent<T extends { id: number }> {
  @Input({ required: true }) data: T[] = [];
  @Input() columns: TableColumn[] = [];
  trackByFn = (index: number, item: T) => item.id;
}
```

### Docker деплой

```dockerfile
FROM node:20-alpine AS builder
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build

FROM nginx:alpine
COPY --from=builder /app/dist/app/browser /usr/share/nginx/html
COPY nginx.conf /etc/nginx/nginx.conf
EXPOSE 80
```

### Production сборка

```bash
ng build --configuration production
# AOT, tree-shaking, minification
```

### Ключевые выводы

- Generic компоненты для переиспользования
- Docker + Nginx для деплоя
- AOT, tree-shaking для оптимизации',
        ],
    ],
];
