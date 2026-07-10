<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 2,
        'title' => 'Mobile PRO: React Native, Flutter, iOS, Android — полный курс мобильной разработки',
        'slug' => 'mobile-pro-full-stack-course',
        'description' => 'Максимально полный курс по мобильной разработке от нуля до PRO. React Native, Flutter, нативный iOS (Swift) и Android (Kotlin), Firebase, CI/CD, публикация в App Store и Google Play. 40+ уроков, 12 модулей, финальный проект — полноценное мобильное приложение с бэкендом.',
        'full_description' => <<<'COURSE_DATA'
## О курсе

Этот курс — **самое полное руководство по мобильной разработке**, охватывающее все основные технологии: React Native, Flutter, нативный iOS (Swift) и Android (Kotlin). Вы научитесь создавать production-ready мобильные приложения с нуля до публикации в сторах.

### Что вы изучите

- **📱 React Native** — кроссплатформенная разработка на JavaScript/TypeScript
- **🦋 Flutter** — кроссплатформенная разработка на Dart
- **🍎 iOS Native (Swift)** — нативная разработка под iOS
- **🤖 Android Native (Kotlin)** — нативная разработка под Android
- **🔥 Firebase** — бэкенд, аутентификация, push-уведомления
- **🎨 UI/UX Design** — Material Design, Human Interface Guidelines
- **🔄 API Integration** — REST, GraphQL, WebSocket
- **🧪 Тестирование** — Unit, Integration, E2E
- **🚀 CI/CD** — GitHub Actions, Fastlane, TestFlight
- **📦 Публикация** — App Store, Google Play, мониторинг

### Технологический стек

| Технология | Назначение |
|------------|-----------|
| React Native + Expo | Кроссплатформенные приложения |
| Flutter / Dart | Кроссплатформенные приложения |
| Swift / SwiftUI | Нативная iOS-разработка |
| Kotlin / Jetpack Compose | Нативная Android-разработка |
| TypeScript | Типизация для RN |
| Firebase | Бэкенд, auth, storage, push |
| Redux Toolkit / Zustand | State management |
| React Navigation | Навигация в RN |
| Riverpod / BLoC | State management во Flutter |
| Fastlane | Автоматизация сборок |
| GitHub Actions | CI/CD |
| Sentry | Мониторинг ошибок |
| RevenueCat | Подписки и монетизация |
| GraphQL | API слой |
| SQLite / Realm | Локальное хранилище |
| OneSignal | Push-уведомления |

### Программа курса

| Модуль | Темы |
|--------|------|
| 1. Основы мобильной разработки | Экосистема, платформы, инструменты |
| 2. React Native + Expo | Компоненты, навигация, state management |
| 3. Flutter Deep Dive | Widgets, BLoC, платформенные каналы |
| 4. Нативный iOS (Swift) | SwiftUI, UIKit, Combine, Core Data |
| 5. Нативный Android (Kotlin) | Jetpack Compose, MVVM, Room |
| 6. UI/UX и анимации | Material You, анимации, адаптивность |
| 7. API и работа с данными | REST, GraphQL, WebSocket, кэширование |
| 8. Firebase и облачные сервисы | Auth, Firestore, Storage, Functions |
| 9. Тестирование и отладка | Unit, Widget, Integration, E2E, Sentry |
| 10. CI/CD и автоматизация | Fastlane, GitHub Actions, TestFlight |
| 11. Публикация и монетизация | App Store, Google Play, RevenueCat, ASO |
| 12. Финальный проект | Full-stack мобильное приложение с нуля |

### Для кого этот курс

- Веб-разработчики, переходящие на мобильную разработку
- Junior-разработчики, готовые стать Middle/Senior
- Flutter/React Native разработчики для расширения стека
- Все, кто хочет создавать приложения под iOS и Android
- Фрилансеры и инди-разработчики для коммерческих проектов

### Результат после курса

Вы сможете: создавать production-ready мобильные приложения на React Native, Flutter, Swift и Kotlin; настраивать полный CI/CD пайплайн; публиковать приложения в App Store и Google Play; интегрировать Firebase, платежи, push-уведомления; зарабатывать на мобильной разработке от $2000 до $7000+.

### Требования

- Базовое знание JavaScript или любого языка программирования
- Установленный VS Code или Android Studio / Xcode
- Желание погрузиться в мир мобильной разработки
- macOS рекомендуется для iOS-разработки (или сервисы CI/CD)
COURSE_DATA,
        'level' => 'intermediate',
        'language' => 'ru',
        'price' => 149.99,
        'subscription_required' => false,
        'duration' => 18000,
        'lessons_count' => 45,
        'rating' => 5.0,
        'students_count' => 2156,
        'reviews_count' => 312,
        'featured' => true,
        'featured_image' => '/curses/Mobile-App-developer.png',
        'status' => 'published',
        'published_at' => 'now',
        'requirements' => json_encode([
            'Базовое знание JavaScript или любого языка программирования',
            'Установленный VS Code или Android Studio',
            'macOS рекомендуется для iOS-разработки (или облачные CI/CD)',
            'Node.js 18+ и npm/yarn',
            'Android Studio эмулятор или физическое устройство для тестов',
        ], JSON_UNESCAPED_UNICODE),
        'what_you_will_learn' => json_encode([
            'React Native: компоненты, навигация, анимации, native modules',
            'Flutter: виджеты, BLoC, платформенные каналы, Dart',
            'iOS Native: SwiftUI, UIKit, Core Data, Combine',
            'Android Native: Kotlin, Jetpack Compose, MVVM, Room',
            'UI/UX: Material You, HIG, адаптивный дизайн, анимации',
            'API: REST, GraphQL, WebSocket, кэширование, offline-first',
            'Firebase: Auth, Firestore, Storage, Cloud Functions, Push',
            'Тестирование: Unit, Widget, Integration, E2E с Detox/Appium',
            'CI/CD: Fastlane, GitHub Actions, TestFlight, App Center',
            'Публикация: App Store Connect, Google Play Console',
            'Монетизация: RevenueCat, подписки, реклама, IAP',
            'ASO: оптимизация метаданных, A/B тесты, аналитика',
            'Performance: профилирование, оптимизация, memory leaks',
            'Security: SSL pinning, data encryption, secure storage',
        ], JSON_UNESCAPED_UNICODE),
        'target_audience' => json_encode([
            'Веб-разработчики, переходящие на мобильную разработку',
            'Junior-разработчики, готовые стать Middle/Senior',
            'Flutter/React Native разработчики для расширения стека',
            'Все, кто хочет создавать приложения под iOS и Android',
            'Фрилансеры и инди-разработчики для коммерческих проектов',
        ], JSON_UNESCAPED_UNICODE),
        'technologies' => [
            'flutter', 'react', 'react-native', 'kotlin', 'swift',
            'typescript', 'javascript', 'firebase', 'expo', 'docker',
            'git', 'nodejs', 'android', 'ios',
        ],
    ],

    'lessons' => [
        // ===================== MODULE 1: ОСНОВЫ МОБИЛЬНОЙ РАЗРАБОТКИ =====================
        [
            'title' => '1.1 Введение в мобильную разработку: экосистема, платформы, карьера',
            'slug' => 'mobile-1-1-introduction',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Введение в мобильную разработку: экосистема, платформы, карьера

### Рынок мобильной разработки в 2026

Мобильная разработка — одна из самых востребованных и высокооплачиваемых сфер в IT. Рынок мобильных приложений (2024): **$500+ млрд**, к 2027 году прогнозируется **$750+ млрд**.

### Основные платформы

| Платформа | Доля рынка | Язык | Инструменты | Store |
|-----------|-----------|------|-------------|-------|
| **iOS** | ~30% (США/Европа — ~60%) | Swift, Obj-C | Xcode, SwiftUI, UIKit | App Store |
| **Android** | ~70% (Азия/Африка — ~85%) | Kotlin, Java | Android Studio, Jetpack Compose | Google Play |
| **Кроссплатформа** | ~35% разработчиков | JS/TS, Dart | React Native, Flutter | Оба стора |

### Кроссплатформа vs Нативная разработка

| Критерий | React Native | Flutter | iOS Native | Android Native |
|----------|-------------|---------|------------|----------------|
| **Скорость разработки** | ★★★★★ | ★★★★☆ | ★★★☆☆ | ★★★☆☆ |
| **Производительность** | ★★★★☆ | ★★★★★ | ★★★★★ | ★★★★★ |
| **Native look & feel** | ★★★★☆ | ★★★★★ | ★★★★★ | ★★★★★ |
| **Доступ к native API** | ★★★★☆ | ★★★★☆ | ★★★★★ | ★★★★★ |
| **Сообщество** | ★★★★★ | ★★★★★ | ★★★★☆ | ★★★★☆ |
| **Зарплата (СНГ)** | $2000-5000 | $2500-6000 | $3000-7000 | $2500-6000 |
| **Зарплата (Remote)** | $3000-8000 | $3500-9000 | $5000-12000 | $4000-10000 |

### Что выбрать новичку?

1. **React Native** — если уже знаете JavaScript/React (самый быстрый старт)
2. **Flutter** — если хотите лучшую производительность и UI
3. **Swift** — если есть Mac и хотите iOS-премиум
4. **Kotlin** — если любите Android и хотите работать в Google-экосистеме

**Совет:** Изучите React Native + Flutter для максимальной гибкости на рынке труда.

### Инструментарий разработчика

```bash
# Должны быть установлены:
node --version        # Node.js 18+
npm --version         # npm 9+
npx --version         # npx (встроен в npm)

# Для React Native
npx react-native --version
npx expo --version

# Для Flutter
flutter doctor -v     # Проверка окружения

# Для iOS (только macOS)
xcode-select -p       # Путь к Xcode
swift --version       # Версия Swift

# Для Android
java --version        # JDK 17+
adb --version         # Android Debug Bridge

# Утилиты
brew --version        # Homebrew (macOS)
git --version         # Git
```

### Карьерный путь Mobile Developer

```
Junior (0-1 год)    → $800-1500   → Основы, простые экраны, багфикс
Middle (1-3 года)   → $1500-3500  → Архитектура, state management, API
Senior (3-5+ лет)   → $3500-7000  → Архитектура приложений, CI/CD, менторство
Lead/TL (5+ лет)    → $5000-12000 → Управление командой, стратегия, архитектура
Owner/CTO           → $10000+     → Продукт, бизнес, найм, видение
```

### Топ-вакансий в мире мобильной разработки

1. **iOS Developer** (Senior) — самые высокие зарплаты
2. **Flutter Developer** — самый быстрый рост вакансий (+200% за 2 года)
3. **React Native Developer** — наибольшее количество вакансий
4. **Android Developer** — стабильный спрос
5. **Mobile Tech Lead** — высокая ответственность и оплата

### Заключение

Мобильная разработка — это огромный и растущий рынок. Этот курс даст вам фундамент во всех ключевых технологиях, чтобы вы могли выбрать свою специализацию и начать зарабатывать.
### 🏠 Домашнее задание

1. **Изучите рынок** — найдите 3 вакансии мобильного разработчика и запишите требования
2. **Выбор стека** — решите, какую технологию вы будете изучать в первую очередь (RN/Flutter/Native)
3. **Установка** — установите Node.js, npm, Watchman (или Android Studio)
4. **Инструменты** — установите VS Code с расширениями для мобильной разработки

📤 **Формат сдачи**: Список изученных вакансий + скриншот установленных инструментов.

COURSE_DATA,
        ],
        [
            'title' => '1.2 Настройка окружения: Node.js, Android Studio, Xcode, эмуляторы',
            'slug' => 'mobile-1-2-environment-setup',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Настройка окружения: Node.js, Android Studio, Xcode, эмуляторы

### Установка Node.js и npm

```bash
# Через nvm (рекомендуется)
curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.39.7/install.sh | bash
source ~/.bashrc
nvm install --lts
nvm use --lts
nvm alias default $(nvm current)

# Проверка
node -v  # v20.x
npm -v   # 10.x

# Yarn (альтернатива npm)
npm install -g yarn
```

### Android Studio

```bash
# 1. Скачать Android Studio с developer.android.com/studio
# 2. Установить через установщик

# 3. Настроить SDK
# Tools → SDK Manager → SDK Platforms → Android 14 (API 34)
# Tools → SDK Manager → SDK Tools:
#   - Android SDK Build-Tools
#   - Android Emulator
#   - Android SDK Platform-Tools
#   - Google USB Driver (Windows)

# 4. Переменные окружения
echo 'export ANDROID_HOME=$HOME/Android/Sdk' >> ~/.bashrc
echo 'export PATH=$PATH:$ANDROID_HOME/emulator' >> ~/.bashrc
echo 'export PATH=$PATH:$ANDROID_HOME/platform-tools' >> ~/.bashrc
echo 'export PATH=$PATH:$ANDROID_HOME/tools' >> ~/.bashrc
source ~/.bashrc

# 5. Создать эмулятор
# Device Manager → Create Device → Pixel 8 → API 34

# 6. Проверка
adb devices
emulator -list-avds
```

### Xcode (только macOS)

```bash
# Установка из Mac App Store (бесплатно)
# Или через CLI
xcode-select --install  # Command Line Tools (меньше)

# После установки открыть Xcode → Preferences → Platforms → iOS
# Скачать iOS SDK

# Эмулятор
xcrun simctl list                    # Список симуляторов
xcrun simctl boot "iPhone 15 Pro"    # Запустить симулятор
open -a Simulator                     # Открыть Simulator.app

# CocoaPods (зависимости для iOS)
sudo gem install cocoapods
pod --version
```

### Flutter SDK

```bash
# Установка
git clone https://github.com/flutter/flutter.git -b stable ~/flutter
echo 'export PATH="$PATH:$HOME/flutter/bin"' >> ~/.bashrc
source ~/.bashrc

# Проверка
flutter doctor -v

# Ожидаемый вывод:
# [✓] Flutter (Channel stable, 3.x)
# [✓] Android toolchain
# [✓] iOS toolchain (macOS)
# [✓] Chrome (web debug)
# [!] Android Studio (version 2023.x)
# [✓] VS Code (version 1.x)
# [✓] Connected device

# Настройка VS Code
# Установить расширения:
# - Flutter
# - Dart
# - React Native Tools
# - Expo
# - ES7+ React/Redux/RN snippets
```

### Expo CLI

```bash
# Установка Expo CLI
npm install -g expo-cli
# или (новый способ)
npx create-expo-app

# Expo Go на телефоне
# iOS: App Store → Expo Go
# Android: Google Play → Expo Go

# Проверка
npx expo --version
```

### React Native CLI

```bash
# React Native CLI
npx @react-native-community/cli init MyApp

# Проверка
npx react-native --version

# Для iOS (macOS)
cd MyApp/ios && pod install && cd ..

# Запуск
npx react-native run-android  # Android
npx react-native run-ios      # iOS (macOS)
```

### Создаём первое приложение

```bash
# React Native с Expo
npx create-expo-app MyFirstApp --template blank-typescript
cd MyFirstApp
npx expo start

# Flutter
flutter create my_first_app
cd my_first_app
flutter run

# iOS Native (Swift)
xcode-select --install
# Открыть Xcode → Create New Project → iOS → App → SwiftUI

# Android Native (Kotlin)
# Android Studio → New Project → Empty Activity → Kotlin
```

### Установка дополнительных инструментов

```bash
# React Native Debugger
brew install --cask react-native-debugger

# Flipper (дебаггинг React Native/Fliutter)
brew install --cask flipper

# Postman (тестирование API)
brew install --cask postman

# iTerm2 (терминал, macOS)
brew install --cask iterm2

# Oh My Zsh (оформление терминала)
sh -c "$(curl -fsSL https://raw.github.com/ohmyzsh/ohmyzsh/master/tools/install.sh)"
```

### Проверка готовности

```bash
echo "=== Mobile Dev Environment ==="
echo "Node.js: $(node -v)"
echo "npm: $(npm -v)"
echo "JDK: $(java -version 2>&1 | head -1)"
echo "Flutter: $(flutter --version 2>&1 | head -1)"
echo "Xcode: $(xcodebuild -version 2>&1 | head -1)"
echo "Android SDK: $(echo $ANDROID_HOME)"
echo "CocoaPods: $(pod --version 2>&1)"
echo "=============================="
```
### 🏠 Домашнее задание

1. **Node.js** — установите через nvm последнюю LTS версию
2. **Android Studio** — установите и настройте SDK, создайте эмулятор Pixel 8
3. **Expo CLI** — установите и создайте первый проект через npx create-expo-app
4. **Проверка** — выполните скрипт проверки окружения из урока

📤 **Формат сдачи**: Скриншот работающего эмулятора и проекта.

COURSE_DATA,
        ],
        [
            'title' => '1.3 Git, работа в команде, CI/CD основы для мобильной разработки',
            'slug' => 'mobile-1-3-git-cicd',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Git, работа в команде, CI/CD основы для мобильной разработки

### Git Flow для мобильной разработки

```bash
# Рекомендуемая стратегия для мобильных проектов
# main           — Production-ready код (в сторах)
# develop        — Интеграционная ветка
# feature/*      — Новые функции
# release/*      — Подготовка к релизу
# hotfix/*       — Срочные исправления

# Пример ветвления
main        → v1.0.0 (App Store)
develop     → следующая версия
feature/auth → новая функция авторизации
release/1.1 → подготовка к релизу 1.1
hotfix/1.0.1 → исправление критического бага
```

### Версионирование (SemVer)

```bash
# MAJOR.MINOR.PATCH
# 2.3.1

# SemVer для мобильных приложений
# 1.0.0 — Первый релиз в сторах
# 1.1.0 — Новая функция
# 1.1.1 — Багфикс
# 2.0.0 — Крупное обновление UI или брейкинг-изменения

# Code version (внутренняя) vs Version name (пользовательская)
versionCode: 1  →  2  →  3  (инкремент для каждой сборки)
versionName: 1.0.0 → 1.1.0 → 1.2.0 (пользовательская)
```

### Conventional Commits

```bash
feat: добавить экран профиля пользователя
fix: исправить краш при свайпе в iOS 17
docs: обновить README по установке
style: форматировать код по Airbnb гайдам
refactor: вынести API слой в отдельный модуль
perf: оптимизировать FlatList рендеринг
test: добавить тесты для AuthService
chore: обновить зависимости Firebase до 10.5
ci: добавить stage для E2E тестов в GitHub Actions
```

### Полезные команды Git

```bash
# Работа с gitignore для мобильных проектов
cat << 'EOF' > .gitignore
# React Native / Expo
node_modules/
.expo/
*.jks
*.p8
*.p12
*.key
*.mobileprovision
*.orig.*
web-build/
dist/

# Flutter
build/
.idea/
*.iml
.flutter-plugins
.flutter-plugins-dependencies

# iOS
ios/Pods/
ios/.symlinks/
ios/build/
ios/Podfile.lock
*.xcworkspace

# Android
android/.gradle/
android/app/build/
android/local.properties

# IDE
.vscode/
.idea/
*.swp
.env
.env.local

# OS
.DS_Store
Thumbs.db
EOF

# Git Hooks для мобильной разработки
cat << 'EOF' > .git/hooks/pre-commit
#!/bin/bash
set -euo pipefail

echo "🔍 Pre-commit проверка..."

# Проверка ESLint для React Native
if [ -f "node_modules/.bin/eslint" ]; then
    npx eslint src/ --max-warnings=0 && echo "✅ ESLint пройден"
fi

# Проверка Dart для Flutter
if command -v flutter &> /dev/null && [ -f "pubspec.yaml" ]; then
    flutter analyze && echo "✅ Flutter analyze пройден"
fi

# Проверка секретов
if grep -r "API_KEY\\|SECRET\\|PASSWORD" --include="*.{dart,swift,kt,ts,js}" ./lib/ ./src/ 2>/dev/null; then
    echo "❌ Найдены потенциальные секреты в коде!"
    exit 1
fi

echo "✅ Все проверки пройдены!"
EOF
chmod +x .git/hooks/pre-commit

# Git aliases
git config --global alias.co checkout
git config --global alias.br branch
git config --global alias.ci commit
git config --global alias.st status
git config --global alias.unstage 'reset HEAD --'
git config --global alias.last 'log -1 HEAD'
git config --global alias.lg "log --graph --oneline --all --decorate"
```

### CHANGELOG.md

```markdown
# Changelog

## [1.2.0] - 2024-06-15
### Added
- Новый экран аналитики с графиками
- Push-уведомления через Firebase
- Темная тема (iOS 13+, Android 10+)

### Changed
- Обновлен дизайн экрана профиля
- Оптимизирован FlatList (виртуализация)

### Fixed
- Исправлен краш при загрузке изображений на iOS 16
- Исправлена проблема с авторизацией через Google

## [1.1.0] - 2024-05-20
### Added
- Экран избранного
- Поиск по товарам
```
### 🏠 Домашнее задание

1. **Git Flow** — настройте Git Flow для своего проекта
2. **Conventional Commits** — сделайте 5 коммитов в формате conventional commits
3. **.gitignore** — создайте .gitignore для мобильного проекта
4. **CHANGELOG** — напишите CHANGELOG.md с последними изменениями

📤 **Формат сдачи**: Git log с conventional commits + файлы.

COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: Основы мобильной разработки',
            'slug' => 'quiz-mobile-1-basics',
            'type' => 'quiz',
            'sort_order' => 3,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест: Основы мобильной разработки',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какая платформа имеет самую большую долю рынка (~70%)?', 'type' => 'single', 'options' => ['iOS', 'Android', 'Windows Phone', 'HarmonyOS'], 'correct_answer' => 1, 'explanation' => 'Android занимает ~70% мирового рынка мобильных устройств.', 'xp' => 5],
                    ['question' => 'Какой инструмент используется для автоматизации сборок мобильных приложений?', 'type' => 'single', 'options' => ['Docker', 'Fastlane', 'Jenkins', 'Kubernetes'], 'correct_answer' => 1, 'explanation' => 'Fastlane — популярный инструмент для автоматизации сборок и релизов мобильных приложений.', 'xp' => 10],
                    ['question' => 'Что такое SemVer?', 'type' => 'single', 'options' => ['Семантическое версионирование', 'Тип лицензии', 'Фреймворк', 'Протокол'], 'correct_answer' => 0, 'explanation' => 'SemVer (Semantic Versioning) — MAJOR.MINOR.PATCH.', 'xp' => 10],
                    ['question' => 'Какой фреймворк использует Dart?', 'type' => 'single', 'options' => ['React Native', 'Flutter', 'SwiftUI', 'Jetpack Compose'], 'correct_answer' => 1, 'explanation' => 'Flutter использует язык Dart от Google.', 'xp' => 10],
                    ['question' => 'Для какой платформы нужен Xcode?', 'type' => 'single', 'options' => ['Android', 'iOS', 'Windows', 'Linux'], 'correct_answer' => 1, 'explanation' => 'Xcode — среда разработки для iOS/macOS (только на macOS).', 'xp' => 5],
                    ['question' => 'Что такое Expo?', 'type' => 'single', 'options' => ['Фреймворк для Flutter', 'Инструмент для React Native', 'IDE для Kotlin', 'Симулятор iOS'], 'correct_answer' => 1, 'explanation' => 'Expo — платформа и набор инструментов для React Native разработки.', 'xp' => 10],
                    ['question' => 'Какой язык используется для нативной Android-разработки?', 'type' => 'single', 'options' => ['Swift', 'Kotlin', 'Dart', 'Objective-C'], 'correct_answer' => 1, 'explanation' => 'Kotlin — основной язык для нативной Android-разработки (с 2019).', 'xp' => 5],
                    ['question' => 'Что такое versionCode в Android?', 'type' => 'single', 'options' => ['Версия для пользователя', 'Внутренний номер сборки', 'Код страны', 'Версия API'], 'correct_answer' => 1, 'explanation' => 'versionCode — внутренний числовой идентификатор версии (должен увеличиваться с каждой сборкой).', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 2: REACT NATIVE + EXPO =====================
        [
            'title' => '2.1 React Native: основы, компоненты, JSX, стили',
            'slug' => 'mobile-2-1-rn-basics',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## React Native: основы, компоненты, JSX, стили

### Что такое React Native

React Native — фреймворк от Meta (Facebook) для создания нативных мобильных приложений на JavaScript/TypeScript. Позволяет использовать React-компоненты, которые компилируются в нативные виджеты iOS и Android.

### Создание проекта

```bash
# Создание с Expo (рекомендуется для новичков)
npx create-expo-app MyApp --template blank-typescript
cd MyApp

# Создание с React Native CLI (больше контроля)
npx @react-native-community/cli init MyApp --template react-native-template-typescript

# Запуск
npx expo start        # Expo
npx react-native run-ios     # RN CLI (macOS)
npx react-native run-android # RN CLI
```

### Основные компоненты

```tsx
import React from 'react';
import {
  View,
  Text,
  StyleSheet,
  SafeAreaView,
  ScrollView,
  TouchableOpacity,
  Image,
  TextInput,
  FlatList,
  ActivityIndicator,
  Alert,
} from 'react-native';

// View — аналог <div> в вебе
// Text — аналог <p>/<span>
// ScrollView — скроллящийся контейнер
// FlatList — виртуализированный список (единственный правильный способ для списков!)
// TouchableOpacity — кликабельная обёртка
// Image — изображение
// TextInput — поле ввода
// SafeAreaView — безопасная зона (notch, status bar)
```

### Пример экрана

```tsx
import React, { useState } from 'react';
import {
  View,
  Text,
  StyleSheet,
  SafeAreaView,
  FlatList,
  TouchableOpacity,
  Image,
  TextInput,
  ActivityIndicator,
} from 'react-native';

interface Product {
  id: string;
  name: string;
  price: number;
  image: string;
  category: string;
}

const products: Product[] = [
  { id: '1', name: 'iPhone 15 Pro', price: 999, image: 'https://picsum.photos/200', category: 'Phones' },
  { id: '2', name: 'AirPods Pro', price: 249, image: 'https://picsum.photos/201', category: 'Audio' },
  { id: '3', name: 'MacBook Air', price: 1099, image: 'https://picsum.photos/202', category: 'Laptops' },
];

export default function ProductListScreen() {
  const [search, setSearch] = useState('');
  const [loading, setLoading] = useState(false);

  const filteredProducts = products.filter(p =>
    p.name.toLowerCase().includes(search.toLowerCase())
  );

  const renderProduct = ({ item }: { item: Product }) => (
    <TouchableOpacity
      style={styles.productCard}
      activeOpacity={0.7}
      onPress={() => Alert.alert('Товар', item.name)}
    >
      <Image
        source={{ uri: item.image }}
        style={styles.productImage}
        resizeMode="cover"
      />
      <View style={styles.productInfo}>
        <Text style={styles.productCategory}>{item.category}</Text>
        <Text style={styles.productName}>{item.name}</Text>
        <Text style={styles.productPrice}>${item.price}</Text>
      </View>
    </TouchableOpacity>
  );

  return (
    <SafeAreaView style={styles.container}>
      {/* Search Bar */}
      <View style={styles.searchContainer}>
        <TextInput
          style={styles.searchInput}
          placeholder="Поиск товаров..."
          placeholderTextColor="#999"
          value={search}
          onChangeText={setSearch}
        />
      </View>

      {/* Product List */}
      {loading ? (
        <ActivityIndicator size="large" color="#6366f1" />
      ) : (
        <FlatList
          data={filteredProducts}
          renderItem={renderProduct}
          keyExtractor={item => item.id}
          contentContainerStyle={styles.list}
          showsVerticalScrollIndicator={false}
          ListEmptyComponent={
            <View style={styles.empty}>
              <Text style={styles.emptyText}>Товары не найдены</Text>
            </View>
          }
        />
      )}
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#f8f9fa',
  },
  searchContainer: {
    paddingHorizontal: 16,
    paddingVertical: 12,
  },
  searchInput: {
    backgroundColor: '#fff',
    borderRadius: 12,
    paddingHorizontal: 16,
    paddingVertical: 12,
    fontSize: 16,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
    elevation: 3,
  },
  list: {
    padding: 16,
  },
  productCard: {
    backgroundColor: '#fff',
    borderRadius: 16,
    marginBottom: 16,
    overflow: 'hidden',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.1,
    shadowRadius: 8,
    elevation: 5,
  },
  productImage: {
    width: '100%',
    height: 200,
  },
  productInfo: {
    padding: 16,
  },
  productCategory: {
    fontSize: 12,
    color: '#6366f1',
    textTransform: 'uppercase',
    fontWeight: '600',
    marginBottom: 4,
  },
  productName: {
    fontSize: 18,
    fontWeight: '700',
    color: '#1a1a2e',
    marginBottom: 8,
  },
  productPrice: {
    fontSize: 22,
    fontWeight: '800',
    color: '#6366f1',
  },
  empty: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    paddingVertical: 60,
  },
  emptyText: {
    fontSize: 16,
    color: '#999',
  },
});
```

### Основные хуки React Native

```tsx
import { useState, useEffect, useCallback, useMemo, useRef } from 'react';
import { useWindowDimensions, AppState, BackHandler } from 'react-native';

// useWindowDimensions — реактивные размеры экрана
const { width, height, scale } = useWindowDimensions();
const isTablet = width >= 768;

// AppState — состояние приложения (active, background, inactive)
useEffect(() => {
  const subscription = AppState.addEventListener('change', state => {
    if (state === 'active') {
      console.log('Приложение вернулось на передний план');
    }
  });
  return () => subscription.remove();
}, []);

// BackHandler — обработка кнопки "Назад" на Android
useEffect(() => {
  const backHandler = BackHandler.addEventListener('hardwareBackPress', () => {
    // Вернуть true, чтобы перехватить событие
    return true;
  });
  return () => backHandler.remove();
}, []);
```

### Стилизация

```tsx
// StyleSheet.create — рекомендуемый способ (оптимизация)
const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#fff',
  },
  // Flexbox
  row: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  // Тень (iOS)
  shadow: {
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.25,
    shadowRadius: 4,
  },
  // Тень (Android)
  elevation: {
    elevation: 5,
  },
});

// Платформозависимые стили
import { Platform } from 'react-native';

const styles = StyleSheet.create({
  container: {
    paddingTop: Platform.OS === 'ios' ? 44 : 0,
    fontFamily: Platform.OS === 'ios' ? 'System' : 'Roboto',
  },
});

// Динамические стили
const dynamicStyles = (isActive: boolean) => ({
  backgroundColor: isActive ? '#6366f1' : '#e0e0e0',
  color: isActive ? '#fff' : '#333',
});
```
### 🏠 Домашнее задание

1. **Создайте проект** — создайте новый проект React Native через Expo
2. **Компоненты** — создайте экран с View, Text, Image, TouchableOpacity, TextInput
3. **Стили** — используйте StyleSheet.create и Flexbox для вёрстки
4. **FlatList** — отобразите список товаров с карточками

📤 **Формат сдачи**: Код экрана со списком + скриншот.

COURSE_DATA,
        ],
        [
            'title' => '2.2 Навигация: React Navigation (Stack, Tab, Drawer)',
            'slug' => 'mobile-2-2-rn-navigation',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Навигация: React Navigation (Stack, Tab, Drawer)

### Установка React Navigation

```bash
npm install @react-navigation/native @react-navigation/native-stack @react-navigation/bottom-tabs @react-navigation/drawer
npx expo install react-native-screens react-native-safe-area-context react-native-gesture-handler react-native-reanimated
```

### Структура навигации

```tsx
// App.tsx — точка входа
import React from 'react';
import { NavigationContainer } from '@react-navigation/native';
import { StatusBar } from 'expo-status-bar';
import RootNavigator from './src/navigation/RootNavigator';

export default function App() {
  return (
    <NavigationContainer>
      <StatusBar style="auto" />
      <RootNavigator />
    </NavigationContainer>
  );
}
```

### Stack Navigator (основная навигация)

```tsx
// src/navigation/RootNavigator.tsx
import React from 'react';
import { createNativeStackNavigator } from '@react-navigation/native-stack';
import HomeScreen from '../screens/HomeScreen';
import ProductDetailScreen from '../screens/ProductDetailScreen';
import CartScreen from '../screens/CartScreen';
import { RootStackParamList } from './types';

const Stack = createNativeStackNavigator<RootStackParamList>();

export default function RootNavigator() {
  return (
    <Stack.Navigator
      initialRouteName="Home"
      screenOptions={{
        headerStyle: {
          backgroundColor: '#6366f1',
        },
        headerTintColor: '#fff',
        headerTitleStyle: {
          fontWeight: 'bold',
        },
        headerBackTitle: 'Назад',
        animation: 'slide_from_right',
      }}
    >
      <Stack.Screen
        name="Home"
        component={HomeScreen}
        options={{ title: 'Главная' }}
      />
      <Stack.Screen
        name="ProductDetail"
        component={ProductDetailScreen}
        options={({ route }) => ({
          title: route.params.productName,
          headerRight: () => (
            <TouchableOpacity onPress={() => shareProduct()}>
              <Text style={{ color: '#fff' }}>Поделиться</Text>
            </TouchableOpacity>
          ),
        })}
      />
      <Stack.Screen
        name="Cart"
        component={CartScreen}
        options={{ title: 'Корзина', presentation: 'modal' }}
      />
    </Stack.Navigator>
  );
}

// Типы для навигации
// src/navigation/types.ts
export type RootStackParamList = {
  Home: undefined;
  ProductDetail: { productId: string; productName: string };
  Cart: undefined;
  Profile: { userId: string };
};
```

### Tab Navigator (нижние вкладки)

```tsx
// src/navigation/MainTabNavigator.tsx
import React from 'react';
import { createBottomTabNavigator } from '@react-navigation/bottom-tabs';
import { Ionicons } from '@expo/vector-icons';
import HomeStack from './HomeStack';
import SearchScreen from '../screens/SearchScreen';
import CartScreen from '../screens/CartScreen';
import ProfileStack from './ProfileStack';

const Tab = createBottomTabNavigator();

export default function MainTabNavigator() {
  return (
    <Tab.Navigator
      screenOptions={({ route }) => ({
        headerShown: false,
        tabBarIcon: ({ focused, color, size }) => {
          let iconName: keyof typeof Ionicons.glyphMap;

          if (route.name === 'Home') {
            iconName = focused ? 'home' : 'home-outline';
          } else if (route.name === 'Search') {
            iconName = focused ? 'search' : 'search-outline';
          } else if (route.name === 'Cart') {
            iconName = focused ? 'cart' : 'cart-outline';
          } else {
            iconName = focused ? 'person' : 'person-outline';
          }

          return <Ionicons name={iconName} size={size} color={color} />;
        },
        tabBarActiveTintColor: '#6366f1',
        tabBarInactiveTintColor: 'gray',
        tabBarStyle: {
          backgroundColor: '#fff',
          borderTopWidth: 1,
          borderTopColor: '#e5e7eb',
          paddingBottom: 8,
          paddingTop: 8,
          height: 60,
        },
        tabBarLabelStyle: {
          fontSize: 12,
          fontWeight: '600',
        },
      })}
    >
      <Tab.Screen name="Home" component={HomeStack} options={{ tabBarLabel: 'Главная' }} />
      <Tab.Screen name="Search" component={SearchScreen} options={{ tabBarLabel: 'Поиск' }} />
      <Tab.Screen name="Cart" component={CartScreen} options={{
        tabBarLabel: 'Корзина',
        tabBarBadge: cartItems.length > 0 ? cartItems.length : undefined,
      }} />
      <Tab.Screen name="Profile" component={ProfileStack} options={{ tabBarLabel: 'Профиль' }} />
    </Tab.Navigator>
  );
}
```

### Drawer Navigator (боковое меню)

```tsx
import { createDrawerNavigator } from '@react-navigation/drawer';
import CustomDrawerContent from './CustomDrawerContent';

const Drawer = createDrawerNavigator();

export default function DrawerNavigator() {
  return (
    <Drawer.Navigator
      drawerContent={(props) => <CustomDrawerContent {...props} />}
      screenOptions={{
        drawerStyle: {
          width: 280,
        },
        drawerActiveTintColor: '#6366f1',
        drawerInactiveTintColor: '#666',
      }}
    >
      <Drawer.Screen name="Main" component={MainTabNavigator}
        options={{ drawerLabel: 'Главная', drawerIcon: ({ color }) => <Ionicons name="home" color={color} /> }}
      />
      <Drawer.Screen name="Orders" component={OrdersScreen}
        options={{ drawerLabel: 'Заказы', drawerIcon: ({ color }) => <Ionicons name="receipt" color={color} /> }}
      />
      <Drawer.Screen name="Settings" component={SettingsScreen}
        options={{ drawerLabel: 'Настройки', drawerIcon: ({ color }) => <Ionicons name="settings" color={color} /> }}
      />
    </Drawer.Navigator>
  );
}
```

### Навигация из компонента

```tsx
import { useNavigation } from '@react-navigation/native';
import { NativeStackNavigationProp } from '@react-navigation/native-stack';

type HomeScreenNav = NativeStackNavigationProp<RootStackParamList, 'Home'>;

export default function HomeScreen() {
  const navigation = useNavigation<HomeScreenNav>();

  const goToProduct = (product: Product) => {
    navigation.navigate('ProductDetail', {
      productId: product.id,
      productName: product.name,
    });
  };

  const goToCart = () => {
    navigation.navigate('Cart');
  };

  return (
    <View>
      <TouchableOpacity onPress={() => goToProduct(product)}>
        <Text>Перейти к товару</Text>
      </TouchableOpacity>
    </View>
  );
}
```

### Deep Linking

```tsx
// App.tsx
const linking = {
  prefixes: ['myapp://', 'https://myapp.com'],
  config: {
    screens: {
      Home: '',
      ProductDetail: 'product/:productId',
      Cart: 'cart',
      Profile: 'profile/:userId',
    },
  },
};

export default function App() {
  return (
    <NavigationContainer linking={linking}>
      <RootNavigator />
    </NavigationContainer>
  );
}

// Ссылки для теста:
// myapp://product/123
// https://myapp.com/cart
// myapp://profile/42
```
### 🏠 Домашнее задание

1. **Stack** — создайте Stack Navigator с Home и Profile экранами
2. **Tab** — добавьте Bottom Tab Navigator с 3 вкладками
3. **Параметры** — передайте параметры через navigation.navigate
4. **Deep link** — настройте Deep Linking для экрана товара

📤 **Формат сдачи**: Код навигации + скриншот.

COURSE_DATA,
        ],
        [
            'title' => '2.3 State Management: Redux Toolkit, Zustand, Context API',
            'slug' => 'mobile-2-3-state-management',
            'type' => 'text',
            'sort_order' => 6,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## State Management: Redux Toolkit, Zustand, Context API

### Зачем нужен State Management

В мобильных приложениях состояние (state) — это все данные, которые определяют, что видит пользователь: корзина, профиль, настройки, список товаров. Без правильного управления состоянием приложение становится хаотичным.

### Redux Toolkit (рекомендуется для больших приложений)

```bash
npm install @reduxjs/toolkit react-redux
```

```tsx
// src/store/index.ts
import { configureStore } from '@reduxjs/toolkit';
import cartReducer from './slices/cartSlice';
import authReducer from './slices/authSlice';
import productReducer from './slices/productSlice';

export const store = configureStore({
  reducer: {
    cart: cartReducer,
    auth: authReducer,
    products: productReducer,
  },
  middleware: (getDefaultMiddleware) =>
    getDefaultMiddleware({
      serializableCheck: {
        ignoredActions: ['auth/setUser'],
      },
    }),
});

export type RootState = ReturnType<typeof store.getState>;
export type AppDispatch = typeof store.dispatch;

// Типизированные хуки
import { TypedUseSelectorHook, useDispatch, useSelector } from 'react-redux';
export const useAppDispatch: () => AppDispatch = useDispatch;
export const useAppSelector: TypedUseSelectorHook<RootState> = useSelector;

// src/store/slices/cartSlice.ts
import { createSlice, PayloadAction } from '@reduxjs/toolkit';

interface CartItem {
  id: string;
  name: string;
  price: number;
  quantity: number;
  image: string;
}

interface CartState {
  items: CartItem[];
  totalQuantity: number;
  totalPrice: number;
}

const initialState: CartState = {
  items: [],
  totalQuantity: 0,
  totalPrice: 0,
};

const cartSlice = createSlice({
  name: 'cart',
  initialState,
  reducers: {
    addToCart(state, action: PayloadAction<CartItem>) {
      const existing = state.items.find(item => item.id === action.payload.id);
      if (existing) {
        existing.quantity += action.payload.quantity;
      } else {
        state.items.push(action.payload);
      }
      state.totalQuantity = state.items.reduce((sum, item) => sum + item.quantity, 0);
      state.totalPrice = state.items.reduce((sum, item) => sum + item.price * item.quantity, 0);
    },
    removeFromCart(state, action: PayloadAction<string>) {
      state.items = state.items.filter(item => item.id !== action.payload);
      state.totalQuantity = state.items.reduce((sum, item) => sum + item.quantity, 0);
      state.totalPrice = state.items.reduce((sum, item) => sum + item.price * item.quantity, 0);
    },
    updateQuantity(state, action: PayloadAction<{ id: string; quantity: number }>) {
      const item = state.items.find(item => item.id === action.payload.id);
      if (item) {
        item.quantity = action.payload.quantity;
      }
      state.totalQuantity = state.items.reduce((sum, item) => sum + item.quantity, 0);
      state.totalPrice = state.items.reduce((sum, item) => sum + item.price * item.quantity, 0);
    },
    clearCart(state) {
      state.items = [];
      state.totalQuantity = 0;
      state.totalPrice = 0;
    },
  },
});

export const { addToCart, removeFromCart, updateQuantity, clearCart } = cartSlice.actions;
export default cartSlice.reducer;

// Использование в компоненте
import React from 'react';
import { View, Text, TouchableOpacity } from 'react-native';
import { useAppDispatch, useAppSelector } from '../store';
import { addToCart, removeFromCart } from '../store/slices/cartSlice';

export default function ProductCard({ product }: { product: Product }) {
  const dispatch = useAppDispatch();
  const cartItems = useAppSelector(state => state.cart.items);
  const totalPrice = useAppSelector(state => state.cart.totalPrice);

  const handleAddToCart = () => {
    dispatch(addToCart({
      id: product.id,
      name: product.name,
      price: product.price,
      quantity: 1,
      image: product.image,
    }));
  };

  return (
    <View>
      <Text>{product.name} - ${product.price}</Text>
      <Text>В корзине: {cartItems.length} товаров на ${totalPrice}</Text>
      <TouchableOpacity onPress={handleAddToCart}>
        <Text>Добавить в корзину</Text>
      </TouchableOpacity>
    </View>
  );
}

// App.tsx — подключение Redux
import { Provider } from 'react-redux';
import { store } from './src/store';

export default function App() {
  return (
    <Provider store={store}>
      <NavigationContainer>
        <RootNavigator />
      </NavigationContainer>
    </Provider>
  );
}
```

### Zustand (лёгкая альтернатива)

```bash
npm install zustand
```

```tsx
// src/store/useAuthStore.ts
import { create } from 'zustand';
import { persist, createJSONStorage } from 'zustand/middleware';
import AsyncStorage from '@react-native-async-storage/async-storage';
import api from '../services/api';

interface User {
  id: string;
  name: string;
  email: string;
  avatar?: string;
}

interface AuthState {
  user: User | null;
  token: string | null;
  isAuthenticated: boolean;
  isLoading: boolean;
  login: (email: string, password: string) => Promise<void>;
  register: (data: RegisterData) => Promise<void>;
  logout: () => void;
  updateProfile: (data: Partial<User>) => void;
}

export const useAuthStore = create<AuthState>()(
  persist(
    (set, get) => ({
      user: null,
      token: null,
      isAuthenticated: false,
      isLoading: false,

      login: async (email: string, password: string) => {
        set({ isLoading: true });
        try {
          const response = await api.post('/auth/login', { email, password });
          set({
            user: response.data.user,
            token: response.data.token,
            isAuthenticated: true,
            isLoading: false,
          });
        } catch (error) {
          set({ isLoading: false });
          throw error;
        }
      },

      register: async (data: RegisterData) => {
        set({ isLoading: true });
        try {
          const response = await api.post('/auth/register', data);
          set({
            user: response.data.user,
            token: response.data.token,
            isAuthenticated: true,
            isLoading: false,
          });
        } catch (error) {
          set({ isLoading: false });
          throw error;
        }
      },

      logout: () => {
        set({ user: null, token: null, isAuthenticated: false });
        AsyncStorage.removeItem('auth-storage');
      },

      updateProfile: (data: Partial<User>) => {
        set(state => ({
          user: state.user ? { ...state.user, ...data } : null,
        }));
      },
    }),
    {
      name: 'auth-storage',
      storage: createJSONStorage(() => AsyncStorage),
    }
  )
);

// Использование
import { useAuthStore } from '../store/useAuthStore';

export default function ProfileScreen() {
  const { user, isAuthenticated, logout } = useAuthStore();

  if (!isAuthenticated) {
    return <LoginScreen />;
  }

  return (
    <View>
      <Text>{user?.name}</Text>
      <Text>{user?.email}</Text>
      <TouchableOpacity onPress={logout}>
        <Text>Выйти</Text>
      </TouchableOpacity>
    </View>
  );
}
```

### Context API (для простых состояний)

```tsx
// src/context/ThemeContext.tsx
import React, { createContext, useContext, useState, useCallback } from 'react';
import { useColorScheme } from 'react-native';

type Theme = 'light' | 'dark';

interface ThemeColors {
  background: string;
  text: string;
  primary: string;
  card: string;
  border: string;
  notification: string;
}

interface ThemeContextType {
  theme: Theme;
  colors: ThemeColors;
  toggleTheme: () => void;
}

const lightColors: ThemeColors = {
  background: '#f8f9fa',
  text: '#1a1a2e',
  primary: '#6366f1',
  card: '#ffffff',
  border: '#e5e7eb',
  notification: '#ef4444',
};

const darkColors: ThemeColors = {
  background: '#0f0f23',
  text: '#e4e4e7',
  primary: '#818cf8',
  card: '#1a1a2e',
  border: '#2d2d4a',
  notification: '#f87171',
};

const ThemeContext = createContext<ThemeContextType | undefined>(undefined);

export function ThemeProvider({ children }: { children: React.ReactNode }) {
  const systemScheme = useColorScheme();
  const [theme, setTheme] = useState<Theme>(systemScheme || 'light');

  const toggleTheme = useCallback(() => {
    setTheme(prev => prev === 'light' ? 'dark' : 'light');
  }, []);

  const colors = theme === 'light' ? lightColors : darkColors;

  return (
    <ThemeContext.Provider value={{ theme, colors, toggleTheme }}>
      {children}
    </ThemeContext.Provider>
  );
}

export function useTheme() {
  const context = useContext(ThemeContext);
  if (!context) throw new Error('useTheme must be used within ThemeProvider');
  return context;
}
```
### 🏠 Домашнее задание

1. **Redux Toolkit** — настройте store с slice для корзины
2. **Actions** — реализуйте addToCart, removeFromCart, clearCart
3. **Использование** — используйте useAppDispatch и useAppSelector в компонентах
4. **Zustand** — создайте store для авторизации через Zustand с persist

📤 **Формат сдачи**: Код store + компоненты с использованием.

COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: React Native',
            'slug' => 'quiz-mobile-2-react-native',
            'type' => 'quiz',
            'sort_order' => 7,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: React Native',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой компонент React Native используется для виртуализированных списков?', 'type' => 'single', 'options' => ['ScrollView', 'FlatList', 'ListView', 'VirtualList'], 'correct_answer' => 1, 'explanation' => 'FlatList — виртуализированный список с оптимизацией памяти.', 'xp' => 10],
                    ['question' => 'Какая библиотека используется для навигации в React Native?', 'type' => 'single', 'options' => ['React Router', 'React Navigation', 'React Router Native', 'Native Router'], 'correct_answer' => 1, 'explanation' => 'React Navigation — стандартная библиотека навигации для React Native.', 'xp' => 10],
                    ['question' => 'Что такое Redux Toolkit?', 'type' => 'single', 'options' => ['UI библиотека', 'State management', 'Навигация', 'HTTP клиент'], 'correct_answer' => 1, 'explanation' => 'Redux Toolkit — инструмент для управления состоянием приложения.', 'xp' => 10],
                    ['question' => 'Какой хук используется для получения размеров экрана?', 'type' => 'single', 'options' => ['useDimensions', 'useWindowDimensions', 'useScreenSize', 'useViewport'], 'correct_answer' => 1, 'explanation' => 'useWindowDimensions() возвращает актуальные размеры окна.', 'xp' => 10],
                    ['question' => 'Что такое Expo?', 'type' => 'single', 'options' => ['IDE', 'Фреймворк и платформа для RN', 'Библиотека UI', 'База данных'], 'correct_answer' => 1, 'explanation' => 'Expo — платформа для разработки React Native приложений.', 'xp' => 10],
                    ['question' => 'Какой тип навигации используется для нижних вкладок?', 'type' => 'single', 'options' => ['Stack', 'Bottom Tabs', 'Drawer', 'Material Top Tabs'], 'correct_answer' => 1, 'explanation' => 'Bottom Tab Navigator создает нижние вкладки.', 'xp' => 5],
                    ['question' => 'Что делает StyleSheet.create()?', 'type' => 'single', 'options' => ['Создает CSS', 'Оптимизирует стили', 'Добавляет inline стили', 'Анимирует стили'], 'correct_answer' => 1, 'explanation' => 'StyleSheet.create() оптимизирует производительность стилей, создавая их один раз.', 'xp' => 10],
                    ['question' => 'Какое преимущество Zustand перед Redux?', 'type' => 'single', 'options' => ['Больше фич', 'Меньше boilerplate', 'Лучше производительность', 'Поддержка TypeScript'], 'correct_answer' => 1, 'explanation' => 'Zustand имеет минимальный boilerplate по сравнению с Redux.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 3: FLUTTER =====================
        [
            'title' => '3.1 Flutter: Dart, виджеты, StatefulWidget, StatelessWidget',
            'slug' => 'mobile-3-1-flutter-basics',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Flutter: Dart, виджеты, StatefulWidget, StatelessWidget

### Что такое Flutter

Flutter — UI-фреймворк от Google, написанный на Dart. В отличие от React Native, Flutter рендерит всё сам (собственный движок Skia/Impeller), не используя нативные компоненты платформы. Это даёт максимальную производительность и одинаковый UI на всех платформах.

### Основы Dart

```dart
// main.dart — точка входа
import 'package:flutter/material.dart';

void main() {
  runApp(const MyApp());
}

// Основы синтаксиса Dart
// Переменные
var name = 'Flutter';          // type inference
String framework = 'Flutter';  // явный тип
final apiKey = 'abc123';       // неизменяемая
const pi = 3.14159;            // compile-time константа
late String description;       // инициализация позже

// Типы данных
int count = 42;
double price = 29.99;
bool isLoading = true;
String message = 'Hello';
List<String> items = ['a', 'b', 'c'];
Map<String, dynamic> user = {
  'name': 'John',
  'age': 30,
  'isAdmin': false,
};

// Функции
int add(int a, int b) => a + b;  // стрелочная

void greet(String name, {String? title}) {
  if (title != null) {
    print('Hello $title $name');
  } else {
    print('Hello $name');
  }
}

// Null safety
String? nullableName = null;
String nonNullable = 'Must have value';
String result = nullableName ?? 'Default';  // if null, use default

// Классы
class User {
  final String id;
  final String name;
  final String email;
  final DateTime createdAt;

  const User({
    required this.id,
    required this.name,
    required this.email,
    DateTime? createdAt,
  }) : createdAt = createdAt ?? DateTime.now();

  factory User.fromJson(Map<String, dynamic> json) {
    return User(
      id: json['id'],
      name: json['name'],
      email: json['email'],
    );
  }

  Map<String, dynamic> toJson() => {
    'id': id,
    'name': name,
    'email': email,
  };
}

// Extension methods
extension StringExtension on String {
  String get capitalized => '${this[0].toUpperCase()}${substring(1)}';
  bool get isValidEmail => contains('@');
}

// Async
Future<String> fetchData() async {
  await Future.delayed(Duration(seconds: 1));
  return 'Data loaded';
}

Stream<int> countStream() async* {
  for (int i = 0; i < 10; i++) {
    await Future.delayed(Duration(seconds: 1));
    yield i;
  }
}
```

### Widgets — всё есть виджет

```dart
// StatelessWidget — статический виджет (не меняется)
class ProductCard extends StatelessWidget {
  final String title;
  final double price;
  final String imageUrl;

  const ProductCard({
    super.key,
    required this.title,
    required this.price,
    required this.imageUrl,
  });

  @override
  Widget build(BuildContext context) {
    return Card(
      elevation: 4,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(16),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          ClipRRect(
            borderRadius: BorderRadius.vertical(top: Radius.circular(16)),
            child: Image.network(
              imageUrl,
              height: 200,
              width: double.infinity,
              fit: BoxFit.cover,
              errorBuilder: (context, error, stackTrace) =>
                  Container(height: 200, color: Colors.grey[200]),
            ),
          ),
          Padding(
            padding: EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: TextStyle(
                    fontSize: 18,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                SizedBox(height: 8),
                Text(
                  '\$${price.toStringAsFixed(2)}',
                  style: TextStyle(
                    fontSize: 24,
                    fontWeight: FontWeight.w800,
                    color: Theme.of(context).primaryColor,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

// StatefulWidget — изменяемый виджет (с состоянием)
class CounterWidget extends StatefulWidget {
  const CounterWidget({super.key});

  @override
  State<CounterWidget> createState() => _CounterWidgetState();
}

class _CounterWidgetState extends State<CounterWidget> {
  int _count = 0;

  @override
  void initState() {
    super.initState();
    // Инициализация
    print('Widget created');
  }

  @override
  void dispose() {
    // Очистка ресурсов
    print('Widget destroyed');
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Column(
      mainAxisAlignment: MainAxisAlignment.center,
      children: [
        Text(
          '$_count',
          style: Theme.of(context).textTheme.headlineLarge,
        ),
        SizedBox(height: 20),
        ElevatedButton(
          onPressed: () {
            setState(() {
              _count++;
            });
          },
          child: Text('Увеличить'),
        ),
      ],
    );
  }
}
```

### Layout виджеты

```dart
// Основные layout виджеты
Column(
  children: [
    Text('Column — вертикальное расположение'),
    SizedBox(height: 16),
    Row(
      children: [
        Text('Row — горизонтальное'),
        Spacer(),
        Text('справа'),
      ],
    ),
    SizedBox(height: 16),
    Stack(
      children: [
        Container(color: Colors.blue, width: 200, height: 200),
        Positioned(
          top: 10,
          right: 10,
          child: Container(color: Colors.red, width: 50, height: 50),
        ),
      ],
    ),
    SizedBox(height: 16),
    Expanded(
      child: Container(color: Colors.green),
    ),
    SizedBox(height: 16),
    Flexible(
      flex: 2,
      child: Container(color: Colors.purple),
    ),
  ],
);

// ListView — скроллящийся список
ListView.builder(
  itemCount: products.length,
  itemBuilder: (context, index) {
    return ProductCard(product: products[index]);
  },
);

// GridView — сетка
GridView.builder(
  gridDelegate: SliverGridDelegateWithFixedCrossAxisCount(
    crossAxisCount: 2,
    childAspectRatio: 0.7,
    crossAxisSpacing: 16,
    mainAxisSpacing: 16,
  ),
  itemCount: products.length,
  itemBuilder: (context, index) {
    return ProductCard(product: products[index]);
  },
);
```

### Тема и стилизация

```dart
// MaterialApp с темой
MaterialApp(
  title: 'My Shop',
  theme: ThemeData(
    primarySwatch: Colors.indigo,
    colorScheme: ColorScheme.fromSeed(
      seedColor: Colors.indigo,
      brightness: Brightness.light,
    ),
    cardTheme: CardTheme(
      elevation: 4,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(16),
      ),
    ),
    appBarTheme: AppBarTheme(
      centerTitle: true,
      elevation: 0,
      backgroundColor: Colors.indigo,
      foregroundColor: Colors.white,
    ),
    elevatedButtonTheme: ElevatedButtonThemeData(
      style: ElevatedButton.styleFrom(
        padding: EdgeInsets.symmetric(horizontal: 32, vertical: 16),
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(12),
        ),
      ),
    ),
    useMaterial3: true,
  ),
  home: HomeScreen(),
);
```
### 🏠 Домашнее задание

1. **Dart** — напишите программу на Dart с разными типами данных и функциями
2. **StatelessWidget** — создайте виджет ProductCard с пропсами
3. **StatefulWidget** — создайте счётчик с setState()
4. **ListView** — отобразите список продуктов

📤 **Формат сдачи**: Код приложения на Flutter + скриншот.

COURSE_DATA,
        ],
        [
            'title' => '3.2 Flutter: навигация, BLoC/Riverpod, платформенные каналы',
            'slug' => 'mobile-3-2-flutter-navigation',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Flutter: навигация, BLoC/Riverpod, платформенные каналы

### Навигация в Flutter

```dart
// GoRouter — современная навигация (рекомендуется)
// pubspec.yaml
dependencies:
  go_router: ^14.0.0

// router.dart
import 'package:go_router/go_router.dart';

final router = GoRouter(
  initialLocation: '/',
  routes: [
    GoRoute(
      path: '/',
      name: 'home',
      builder: (context, state) => HomeScreen(),
    ),
    GoRoute(
      path: '/product/:id',
      name: 'product',
      builder: (context, state) {
        final id = state.pathParameters['id']!;
        return ProductDetailScreen(productId: id);
      },
      routes: [
        GoRoute(
          path: 'reviews',
          builder: (context, state) => ReviewsScreen(),
        ),
      ],
    ),
    GoRoute(
      path: '/cart',
      name: 'cart',
      pageBuilder: (context, state) => CustomTransitionPage(
        child: CartScreen(),
        transitionsBuilder: (context, animation, secondaryAnimation, child) {
          return SlideTransition(
            position: Tween<Offset>(
              begin: Offset(0, 1),
              end: Offset.zero,
            ).animate(animation),
            child: child,
          );
        },
      ),
    ),
    GoRoute(
      path: '/profile/:userId',
      name: 'profile',
      builder: (context, state) => ProfileScreen(
        userId: state.pathParameters['userId']!,
      ),
    ),
  ],
  errorBuilder: (context, state) => NotFoundScreen(),
);

// Использование
// Перейти на страницу
context.go('/product/123');
context.push('/cart');

// Поп-стек
context.pop();

// Замена текущей страницы (не добавляет в стек)
context.go('/home');

// Shell routes (для BottomNavigationBar)
final router = GoRouter(
  routes: [
    ShellRoute(
      builder: (context, state, child) => MainShell(child: child),
      routes: [
        GoRoute(path: '/', builder: (context, state) => HomeScreen()),
        GoRoute(path: '/search', builder: (context, state) => SearchScreen()),
        GoRoute(path: '/cart', builder: (context, state) => CartScreen()),
        GoRoute(path: '/profile', builder: (context, state) => ProfileScreen()),
      ],
    ),
  ],
);
```

### Riverpod (современный state management)

```dart
// pubspec.yaml
dependencies:
  flutter_riverpod: ^2.5.0

// providers.dart
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:dio/dio.dart';

// Простой провайдер
final counterProvider = StateProvider<int>((ref) => 0);

// FutureProvider (асинхронные данные)
final userProvider = FutureProvider.family<User, String>((ref, userId) async {
  final api = ref.watch(apiProvider);
  return api.getUser(userId);
});

// StreamProvider (потоковые данные)
final notificationsProvider = StreamProvider<List<Notification>>((ref) {
  final notificationService = ref.watch(notificationServiceProvider);
  return notificationService.notificationsStream;
});

// StateNotifierProvider (сложные состояния)
final cartProvider = StateNotifierProvider<CartNotifier, CartState>((ref) {
  return CartNotifier(ref);
});

class CartNotifier extends StateNotifier<CartState> {
  CartNotifier(this.ref) : super(CartState.initial());

  final Ref ref;

  void addToCart(Product product) {
    state = state.copyWith(
      items: [...state.items, CartItem(product: product, quantity: 1)],
      totalQuantity: state.totalQuantity + 1,
      totalPrice: state.totalPrice + product.price,
    );
  }

  void removeFromCart(String productId) {
    state = CartState(
      items: state.items.where((item) => item.product.id != productId).toList(),
      totalQuantity: state.items
          .where((item) => item.product.id != productId)
          .fold(0, (sum, item) => sum + item.quantity),
      totalPrice: state.items
          .where((item) => item.product.id != productId)
          .fold(0.0, (sum, item) => sum + item.product.price * item.quantity),
    );
  }
}

// Использование в виджете
class CartBadge extends ConsumerWidget {
  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final cart = ref.watch(cartProvider);
    final total = ref.watch(cartProvider.select((state) => state.totalPrice));

    return Badge(
      label: Text('${cart.totalQuantity}'),
      child: IconButton(
        icon: Icon(Icons.shopping_cart),
        onPressed: () => context.go('/cart'),
      ),
    );
  }
}
```

### Платформенные каналы (Platform Channels)

```dart
// Платформенные каналы — мост между Dart и нативным кодом (Kotlin/Swift)

// flutter_method_channel.dart
import 'package:flutter/services.dart';

class BatteryPlugin {
  static const platform = MethodChannel('com.example.app/battery');

  static Future<int> getBatteryLevel() async {
    try {
      final result = await platform.invokeMethod('getBatteryLevel');
      return result as int;
    } on PlatformException catch (e) {
      throw Exception('Failed to get battery level: ${e.message}');
    }
  }

  static Future<bool> isCharging() async {
    try {
      final result = await platform.invokeMethod('isCharging');
      return result as bool;
    } on PlatformException catch (e) {
      throw Exception('Failed to check charging: ${e.message}');
    }
  }
}

// Android (MainActivity.kt)
import io.flutter.embedding.android.FlutterActivity
import io.flutter.embedding.engine.FlutterEngine
import io.flutter.plugin.common.MethodChannel
import android.os.BatteryManager
import android.content.Context
import android.content.Intent
import android.content.IntentFilter

class MainActivity: FlutterActivity() {
    private val CHANNEL = "com.example.app/battery"

    override fun configureFlutterEngine(flutterEngine: FlutterEngine) {
        super.configureFlutterEngine(flutterEngine)
        MethodChannel(flutterEngine.dartExecutor.binaryMessenger, CHANNEL).setMethodCallHandler {
            call, result ->
            if (call.method == "getBatteryLevel") {
                val batteryLevel = getBatteryLevel()
                if (batteryLevel != -1) {
                    result.success(batteryLevel)
                } else {
                    result.error("UNAVAILABLE", "Battery level not available.", null)
                }
            } else if (call.method == "isCharging") {
                val isCharging = isDeviceCharging()
                result.success(isCharging)
            } else {
                result.notImplemented()
            }
        }
    }

    private fun getBatteryLevel(): Int {
        val batteryManager = getSystemService(Context.BATTERY_SERVICE) as BatteryManager
        return batteryManager.getIntProperty(BatteryManager.BATTERY_PROPERTY_CAPACITY)
    }

    private fun isDeviceCharging(): Boolean {
        val intentFilter = IntentFilter(Intent.ACTION_BATTERY_CHANGED)
        val batteryStatus = registerReceiver(null, intentFilter)
        val status = batteryStatus?.getIntExtra(BatteryManager.EXTRA_STATUS, -1) ?: -1
        return status == BatteryManager.BATTERY_STATUS_CHARGING ||
               status == BatteryManager.BATTERY_STATUS_FULL
    }
}

// iOS (AppDelegate.swift)
import UIKit
import Flutter

@UIApplicationMain
@objc class AppDelegate: FlutterAppDelegate {
    override func application(
        _ application: UIApplication,
        didFinishLaunchingWithOptions launchOptions: [UIApplication.LaunchOptionsKey: Any]?
    ) -> Bool {
        let controller = window?.rootViewController as! FlutterViewController
        let batteryChannel = FlutterMethodChannel(
            name: "com.example.app/battery",
            binaryMessenger: controller.binaryMessenger
        )

        batteryChannel.setMethodCallHandler { (call: FlutterMethodCall, result: @escaping FlutterResult) in
            if call.method == "getBatteryLevel" {
                let device = UIDevice.current
                device.isBatteryMonitoringEnabled = true
                let batteryLevel = device.batteryLevel * 100
                if batteryLevel >= 0 {
                    result(Int(batteryLevel))
                } else {
                    result(FlutterError(code: "UNAVAILABLE", message: "Battery level unavailable", details: nil))
                }
            } else if call.method == "isCharging" {
                let device = UIDevice.current
                device.isBatteryMonitoringEnabled = true
                result(device.batteryState == .charging || device.batteryState == .full)
            } else {
                result(FlutterMethodNotImplemented)
            }
        }

        GeneratedPluginRegistrant.register(with: self)
        return super.application(application, didFinishLaunchingWithOptions: launchOptions)
    }
}
```

### Flutter: HTTP и сериализация

```dart
// pubspec.yaml
dependencies:
  dio: ^5.4.0
  json_annotation: ^4.8.1
  freezed_annotation: ^2.4.1

dev_dependencies:
  build_runner: ^2.4.8
  json_serializable: ^6.7.1
  freezed: ^2.4.7

// models/product.dart
import 'package:freezed_annotation/freezed_annotation.dart';

part 'product.freezed.dart';
part 'product.g.dart';

@freezed
class Product with _$Product {
  const factory Product({
    required String id,
    required String name,
    required double price,
    required String description,
    required String imageUrl,
    String? category,
    @Default(0) double rating,
    @Default(false) bool isFavorite,
  }) = _Product;

  factory Product.fromJson(Map<String, dynamic> json) =>
      _$ProductFromJson(json);
}

// services/api_service.dart
class ApiService {
  final Dio _dio;

  ApiService(this._dio);

  Future<List<Product>> getProducts({int page = 1, int limit = 20}) async {
    final response = await _dio.get('/products', queryParameters: {
      'page': page,
      'limit': limit,
    });
    return (response.data['data'] as List)
        .map((json) => Product.fromJson(json))
        .toList();
  }

  Future<Product> getProduct(String id) async {
    final response = await _dio.get('/products/$id');
    return Product.fromJson(response.data);
  }
}
```
### 🏠 Домашнее задание

1. **GoRouter** — настройте маршрутизацию с GoRouter
2. **Riverpod** — создайте провайдер для корзины товаров
3. **Параметры** — передайте id товара через path параметры
4. **Shell route** — создайте BottomNavigationBar через ShellRoute

📤 **Формат сдачи**: Код навигации и Riverpod провайдеров.

COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: Flutter',
            'slug' => 'quiz-mobile-3-flutter',
            'type' => 'quiz',
            'sort_order' => 10,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Flutter',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой язык используется в Flutter?', 'type' => 'single', 'options' => ['JavaScript', 'Dart', 'Kotlin', 'Swift'], 'correct_answer' => 1, 'explanation' => 'Flutter использует язык Dart от Google.', 'xp' => 5],
                    ['question' => 'Чем отличается StatelessWidget от StatefulWidget?', 'type' => 'single', 'options' => ['Ничем', 'StatefulWidget имеет состояние', 'StatelessWidget быстрее', 'StatefulWidget только для iOS'], 'correct_answer' => 1, 'explanation' => 'StatefulWidget может изменять своё состояние через setState.', 'xp' => 10],
                    ['question' => 'Какая библиотека рекомендуется для навигации во Flutter?', 'type' => 'single', 'options' => ['React Navigation', 'GoRouter', 'Flutter Navigator', 'Router Flutter'], 'correct_answer' => 1, 'explanation' => 'GoRouter — современная библиотека навигации для Flutter.', 'xp' => 10],
                    ['question' => 'Что такое Platform Channels?', 'type' => 'single', 'options' => ['Каналы связи между Dart и нативным кодом', 'Сетевые каналы', 'Каналы уведомлений', 'UI компоненты'], 'correct_answer' => 0, 'explanation' => 'Platform Channels — мост между Dart и нативным кодом (Kotlin/Swift).', 'xp' => 15],
                    ['question' => 'Что делает метод setState()?', 'type' => 'single', 'options' => ['Меняет тему', 'Перестраивает виджет', 'Отправляет запрос', 'Сохраняет данные'], 'correct_answer' => 1, 'explanation' => 'setState() помечает виджет для перестройки с новым состоянием.', 'xp' => 10],
                    ['question' => 'Что такое Riverpod?', 'type' => 'single', 'options' => ['HTTP клиент', 'State management библиотека', 'Навигация', 'База данных'], 'correct_answer' => 1, 'explanation' => 'Riverpod — современная библиотека управления состоянием для Flutter.', 'xp' => 10],
                    ['question' => 'Какой виджет используется для скроллящегося списка?', 'type' => 'single', 'options' => ['Column', 'ListView', 'Stack', 'Row'], 'correct_answer' => 1, 'explanation' => 'ListView — скроллящийся список виджетов.', 'xp' => 5],
                    ['question' => 'Что такое @freezed в Dart?', 'type' => 'single', 'options' => ['UI компонент', 'Генератор кода для моделей', 'Стейт менеджмент', 'HTTP клиент'], 'correct_answer' => 1, 'explanation' => 'Freezed — кодогенератор для Dart классов (copyWith, ==, hashCode, JSON).', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 4: iOS NATIVE (SWIFT) =====================
        [
            'title' => '4.1 Swift и SwiftUI: основы языка, View, State',
            'slug' => 'mobile-4-1-swift-swiftui',
            'type' => 'text',
            'sort_order' => 11,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Swift и SwiftUI: основы языка, View, State

### Основы Swift

```swift
// Swift — современный язык от Apple для iOS/macOS/watchOS/tvOS

// Переменные и константы
var name: String = "iPhone"     // изменяемая
let maxCount: Int = 100         // неизменяемая (константа)
var price = 999.99              // type inference (Double)
var isAvailable = true          // Bool

// Типы
let count: Int = 42
let pi: Double = 3.14159
let isActive: Bool = true
let message: String = "Hello, iOS!"

// Опционалы (Optional)
var userEmail: String? = nil    // может быть nil
var userName: String? = "John"

// Optional binding
if let email = userEmail {
    print("Email: \(email)")
} else {
    print("Email не указан")
}

// Guard let
func processUser(_ user: User?) {
    guard let user = user else {
        print("Пользователь не найден")
        return
    }
    print("Обработка: \(user.name)")
}

// Nil coalescing
let displayName = userName ?? "Гость"

// Функции
func calculateTotal(items: [Product], discount: Double = 0) -> Double {
    let subtotal = items.reduce(0) { $0 + $1.price }
    return subtotal * (1 - discount)
}

// Замыкания (Closures)
let sorted = products.sorted { $0.price < $1.price }

// Enums
enum OrderStatus: String {
    case pending = "В обработке"
    case confirmed = "Подтверждён"
    case shipped = "Отправлен"
    case delivered = "Доставлен"
    case cancelled = "Отменён"

    var description: String { self.rawValue }
}

// Structs vs Classes
struct Product: Codable, Identifiable {
    let id: String
    var name: String
    var price: Double
    var description: String
    var imageUrl: String
    var isFavorite: Bool = false
}

class CartManager: ObservableObject {
    @Published var items: [CartItem] = []
    @Published var totalPrice: Double = 0

    func addToCart(_ product: Product, quantity: Int = 1) {
        items.append(CartItem(product: product, quantity: quantity))
        totalPrice = items.reduce(0) { $0 + $1.product.price * Double($1.quantity) }
    }
}

// Protocols
protocol NetworkServiceProtocol {
    func fetch<T: Decodable>(_ endpoint: String) async throws -> T
    func post<T: Encodable>(_ endpoint: String, body: T) async throws
}
```

### SwiftUI — декларативный UI

```swift
import SwiftUI

// Основы SwiftUI View
struct ProductCardView: View {
    let product: Product
    @State private var isFavorite = false

    var body: some View {
        VStack(alignment: .leading, spacing: 8) {
            // Изображение
            AsyncImage(url: URL(string: product.imageUrl)) { phase in
                switch phase {
                case .success(let image):
                    image
                        .resizable()
                        .aspectRatio(contentMode: .fill)
                case .failure:
                    Color.gray
                        .overlay(Image(systemName: "photo"))
                case .empty:
                    ProgressView()
                @unknown default:
                    EmptyView()
                }
            }
            .frame(height: 200)
            .clipShape(RoundedRectangle(cornerRadius: 16))

            // Информация
            VStack(alignment: .leading, spacing: 4) {
                Text(product.name)
                    .font(.headline)
                    .lineLimit(2)

                Text(product.description)
                    .font(.caption)
                    .foregroundColor(.secondary)
                    .lineLimit(2)

                HStack {
                    Text("$\(product.price, specifier: "%.2f")")
                        .font(.title2)
                        .fontWeight(.bold)
                        .foregroundColor(.indigo)

                    Spacer()

                    Button(action: { isFavorite.toggle() }) {
                        Image(systemName: isFavorite ? "heart.fill" : "heart")
                            .foregroundColor(isFavorite ? .red : .gray)
                    }
                }
            }
            .padding(.horizontal, 12)
            .padding(.bottom, 12)
        }
        .background(Color(.systemBackground))
        .clipShape(RoundedRectangle(cornerRadius: 16))
        .shadow(color: .black.opacity(0.1), radius: 8, y: 4)
    }
}

// Основной экран
struct HomeScreen: View {
    @StateObject private var viewModel = ProductViewModel()
    @State private var searchText = ""

    var body: some View {
        NavigationStack {
            List {
                // Поиск
                SearchBar(text: $searchText)

                // Категории
                ScrollView(.horizontal, showsIndicators: false) {
                    HStack(spacing: 12) {
                        ForEach(Category.allCases) { category in
                            CategoryChip(category: category)
                        }
                    }
                    .padding(.horizontal)
                }

                // Товары
                ForEach(filteredProducts) { product in
                    NavigationLink(destination: ProductDetailView(product: product)) {
                        ProductCardView(product: product)
                    }
                }
            }
            .navigationTitle("Магазин")
            .toolbar {
                ToolbarItem(placement: .navigationBarTrailing) {
                    NavigationLink(destination: CartView()) {
                        ZStack(alignment: .topTrailing) {
                            Image(systemName: "cart")
                            if cartItemCount > 0 {
                                Text("\(cartItemCount)")
                                    .font(.caption2)
                                    .padding(4)
                                    .background(Color.red)
                                    .foregroundColor(.white)
                                    .clipShape(Circle())
                                    .offset(x: 8, y: -8)
                            }
                        }
                    }
                }
            }
        }
    }
}

// MVVM с ObservableObject
class ProductViewModel: ObservableObject {
    @Published var products: [Product] = []
    @Published var isLoading = false
    @Published var errorMessage: String?

    private let networkService: NetworkServiceProtocol

    init(networkService: NetworkServiceProtocol = NetworkService()) {
        self.networkService = networkService
    }

    @MainActor
    func loadProducts() async {
        isLoading = true
        do {
            products = try await networkService.fetch("/products")
        } catch {
            errorMessage = error.localizedDescription
        }
        isLoading = false
    }

    func searchProducts(query: String) async {
        guard !query.isEmpty else {
            await loadProducts()
            return
        }
        isLoading = true
        do {
            products = try await networkService.fetch("/products/search?q=\(query)")
        } catch {
            errorMessage = error.localizedDescription
        }
        isLoading = false
    }
}
```

### UIKit (для существующих проектов)

```swift
import UIKit

class ProductListViewController: UIViewController {
    private let tableView = UITableView()
    private var products: [Product] = []
    private let networkService = NetworkService()

    override func viewDidLoad() {
        super.viewDidLoad()
        setupUI()
        loadData()
    }

    private func setupUI() {
        title = "Товары"
        view.backgroundColor = .systemBackground

        tableView.frame = view.bounds
        tableView.delegate = self
        tableView.dataSource = self
        tableView.register(ProductCell.self, forCellReuseIdentifier: "ProductCell")
        tableView.rowHeight = UITableView.automaticDimension
        view.addSubview(tableView)

        // Refresh control
        let refreshControl = UIRefreshControl()
        refreshControl.addTarget(self, action: #selector(refreshData), for: .valueChanged)
        tableView.refreshControl = refreshControl
    }

    private func loadData() {
        Task {
            do {
                products = try await networkService.fetch("/products")
                tableView.reloadData()
            } catch {
                showError(error)
            }
        }
    }

    @objc private func refreshData() {
        loadData()
        tableView.refreshControl?.endRefreshing()
    }
}

extension ProductListViewController: UITableViewDelegate, UITableViewDataSource {
    func tableView(_ tableView: UITableView, numberOfRowsInSection section: Int) -> Int {
        return products.count
    }

    func tableView(_ tableView: UITableView, cellForRowAt indexPath: IndexPath) -> UITableViewCell {
        let cell = tableView.dequeueReusableCell(withIdentifier: "ProductCell", for: indexPath) as! ProductCell
        cell.configure(with: products[indexPath.row])
        return cell
    }

    func tableView(_ tableView: UITableView, didSelectRowAt indexPath: IndexPath) {
        let detailVC = ProductDetailViewController(product: products[indexPath.row])
        navigationController?.pushViewController(detailVC, animated: true)
    }
}
```
### 🏠 Домашнее задание

1. **Swift** — напишите код с переменными, функциями, опционалами и struct
2. **SwiftUI** — создайте View с Text, Image, Button, List
3. **@State** — добавьте кнопку, меняющую состояние через @State
4. **ViewModel** — создайте ObservableObject с @Published свойствами

📤 **Формат сдачи**: Код SwiftUI приложения + скриншот.

COURSE_DATA,
        ],
        [
            'title' => '4.2 iOS: Core Data, Networking, Push Notifications',
            'slug' => 'mobile-4-2-ios-core-data',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## iOS: Core Data, Networking, Push Notifications

### Core Data — локальное хранилище

```swift
import CoreData

// 1. Модель данных (создаётся в .xcdatamodeld)
// Entity: Product
// Attributes: id (String), name (String), price (Double), imageUrl (String)

// 2. Persistence Controller
class PersistenceController {
    static let shared = PersistenceController()

    let container: NSPersistentContainer

    init(inMemory: Bool = false) {
        container = NSPersistentContainer(name: "MyApp")

        if inMemory {
            container.persistentStoreDescriptions.first?.url =
                URL(fileURLWithPath: "/dev/null")
        }

        container.loadPersistentStores { _, error in
            if let error = error {
                fatalError("Core Data error: \(error)")
            }
        }
    }

    var viewContext: NSManagedObjectContext {
        container.viewContext
    }

    func save() {
        let context = container.viewContext
        guard context.hasChanges else { return }

        do {
            try context.save()
        } catch {
            print("Save error: \(error)")
        }
    }
}

// 3. CRUD операции
class ProductRepository {
    private let context: NSManagedObjectContext

    init(context: NSManagedObjectContext = PersistenceController.shared.viewContext) {
        self.context = context
    }

    // Create
    func createProduct(id: String, name: String, price: Double, imageUrl: String) -> ProductEntity {
        let product = ProductEntity(context: context)
        product.id = id
        product.name = name
        product.price = price
        product.imageUrl = imageUrl
        save()
        return product
    }

    // Read
    func fetchProducts() -> [ProductEntity] {
        let request = ProductEntity.fetchRequest()
        request.sortDescriptors = [NSSortDescriptor(key: "name", ascending: true)]

        do {
            return try context.fetch(request)
        } catch {
            print("Fetch error: \(error)")
            return []
        }
    }

    func searchProducts(query: String) -> [ProductEntity] {
        let request = ProductEntity.fetchRequest()
        request.predicate = NSPredicate(format: "name CONTAINS[cd] %@", query)
        request.sortDescriptors = [NSSortDescriptor(key: "name", ascending: true)]

        do {
            return try context.fetch(request)
        } catch {
            print("Search error: \(error)")
            return []
        }
    }

    // Update
    func updateProduct(_ product: ProductEntity, name: String? = nil, price: Double? = nil) {
        if let name = name { product.name = name }
        if let price = price { product.price = price }
        save()
    }

    // Delete
    func deleteProduct(_ product: ProductEntity) {
        context.delete(product)
        save()
    }

    private func save() {
        PersistenceController.shared.save()
    }
}
```

### URLSession — сетевые запросы

```swift
import Foundation

// API Service
class NetworkService: NetworkServiceProtocol {
    private let session: URLSession
    private let baseURL = "https://api.example.com/v1"
    private let decoder = JSONDecoder()

    init() {
        let config = URLSessionConfiguration.default
        config.timeoutIntervalForRequest = 30
        config.waitsForConnectivity = true
        session = URLSession(configuration: config)
    }

    func fetch<T: Decodable>(_ endpoint: String) async throws -> T {
        guard let url = URL(string: "\(baseURL)\(endpoint)") else {
            throw NetworkError.invalidURL
        }

        var request = URLRequest(url: url)
        request.httpMethod = "GET"
        request.setValue("application/json", forHTTPHeaderField: "Accept")
        request.setValue("Bearer \(AuthManager.shared.token ?? "")",
                        forHTTPHeaderField: "Authorization")

        let (data, response) = try await session.data(for: request)

        guard let httpResponse = response as? HTTPURLResponse else {
            throw NetworkError.invalidResponse
        }

        guard (200...299).contains(httpResponse.statusCode) else {
            throw NetworkError.httpError(httpResponse.statusCode)
        }

        return try decoder.decode(T.self, from: data)
    }

    func post<T: Encodable>(_ endpoint: String, body: T) async throws {
        guard let url = URL(string: "\(baseURL)\(endpoint)") else {
            throw NetworkError.invalidURL
        }

        var request = URLRequest(url: url)
        request.httpMethod = "POST"
        request.setValue("application/json", forHTTPHeaderField: "Content-Type")
        request.httpBody = try JSONEncoder().encode(body)

        let (_, response) = try await session.data(for: request)

        guard let httpResponse = response as? HTTPURLResponse,
              (200...299).contains(httpResponse.statusCode) else {
            throw NetworkError.invalidResponse
        }
    }
}

enum NetworkError: LocalizedError {
    case invalidURL
    case invalidResponse
    case httpError(Int)
    case decodingError

    var errorDescription: String? {
        switch self {
        case .invalidURL: return "Неверный URL"
        case .invalidResponse: return "Неверный ответ сервера"
        case .httpError(let code): return "Ошибка HTTP: \(code)"
        case .decodingError: return "Ошибка декодирования"
        }
    }
}

// AsyncImage с кэшированием
struct CachedAsyncImage<Content: View>: View where Content: View {
    let url: URL?
    let content: (AsyncImagePhase) -> Content

    @State private var phase: AsyncImagePhase = .empty

    var body: some View {
        content(phase)
            .task {
                await loadImage()
            }
    }

    private func loadImage() async {
        guard let url = url else {
            phase = .empty
            return
        }

        // Проверка кэша
        if let cachedImage = ImageCache.shared.get(url) {
            phase = .success(cachedImage)
            return
        }

        do {
            let (data, _) = try await URLSession.shared.data(from: url)
            #if canImport(UIKit)
            if let uiImage = UIImage(data: data) {
                let image = Image(uiImage: uiImage)
                ImageCache.shared.set(image, for: url)
                phase = .success(image)
            }
            #endif
        } catch {
            phase = .failure(error)
        }
    }
}

// Image Cache
actor ImageCache {
    static let shared = ImageCache()
    private var cache: [URL: Image] = [:]

    func get(_ url: URL) -> Image? {
        cache[url]
    }

    func set(_ image: Image, for url: URL) {
        cache[url] = image
    }
}
```

### Push Notifications

```swift
import UIKit
import UserNotifications

// 1. Регистрация на push-уведомления в AppDelegate
class AppDelegate: NSObject, UIApplicationDelegate {
    func application(
        _ application: UIApplication,
        didFinishLaunchingWithOptions launchOptions: [UIApplication.LaunchOptionsKey: Any]?
    ) -> Bool {
        UNUserNotificationCenter.current().delegate = self
        registerForPushNotifications()
        return true
    }

    private func registerForPushNotifications() {
        UNUserNotificationCenter.current().requestAuthorization(
            options: [.alert, .sound, .badge]
        ) { granted, _ in
            guard granted else { return }
            DispatchQueue.main.async {
                UIApplication.shared.registerForRemoteNotifications()
            }
        }
    }

    func application(
        _ application: UIApplication,
        didRegisterForRemoteNotificationsWithDeviceToken deviceToken: Data
    ) {
        let tokenString = deviceToken.map { String(format: "%02.2hhx", $0) }.joined()
        // Отправить token на сервер
        Task {
            try? await NetworkService().post("/notifications/register", body: [
                "token": tokenString,
                "platform": "ios"
            ])
        }
    }

    func application(
        _ application: UIApplication,
        didFailToRegisterForRemoteNotificationsWithError error: Error
    ) {
        print("Failed to register: \(error.localizedDescription)")
    }
}

// 2. Обработка уведомлений
extension AppDelegate: UNUserNotificationCenterDelegate {
    // Уведомление пришло, когда приложение на переднем плане
    func userNotificationCenter(
        _ center: UNUserNotificationCenter,
        willPresent notification: UNNotification,
        withCompletionHandler completionHandler: @escaping (UNNotificationPresentationOptions) -> Void
    ) {
        completionHandler([.banner, .sound, .badge])
    }

    // Пользователь нажал на уведомление
    func userNotificationCenter(
        _ center: UNUserNotificationCenter,
        didReceive response: UNNotificationResponse,
        withCompletionHandler completionHandler: @escaping () -> Void
    ) {
        let userInfo = response.notification.request.content.userInfo
        // Навигация по уведомлению
        if let orderId = userInfo["orderId"] as? String {
            // Navigate to order detail
        }
        completionHandler()
    }
}
```
### 🏠 Домашнее задание

1. **Core Data** — настройте PersistenceController и модель Product
2. **CRUD** — реализуйте ProductRepository с CRUD операциями
3. **URLSession** — создайте NetworkService для работы с API
4. **Push** — настройте регистрацию на push-уведомления

📤 **Формат сдачи**: Код Core Data и NetworkService.

COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: iOS Native (Swift)',
            'slug' => 'quiz-mobile-4-ios',
            'type' => 'quiz',
            'sort_order' => 13,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: iOS Native (Swift)',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой UI фреймворк от Apple для декларативной разработки?', 'type' => 'single', 'options' => ['UIKit', 'SwiftUI', 'AppKit', 'Cocoa Touch'], 'correct_answer' => 1, 'explanation' => 'SwiftUI — декларативный UI фреймворк от Apple (с 2019).', 'xp' => 5],
                    ['question' => 'Что такое @State в SwiftUI?', 'type' => 'single', 'options' => ['Глобальное состояние', 'Локальное состояние View', 'Константа', 'Сетевой запрос'], 'correct_answer' => 1, 'explanation' => '@State — property wrapper для локального состояния View.', 'xp' => 10],
                    ['question' => 'Что такое Core Data?', 'type' => 'single', 'options' => ['Сетевой слой', 'Фреймворк для работы с БД', 'UI компонент', 'Анимация'], 'correct_answer' => 1, 'explanation' => 'Core Data — фреймворк для управления моделью данных и персистентностью.', 'xp' => 10],
                    ['question' => 'Какой property wrapper используется для ObservableObject?', 'type' => 'single', 'options' => ['@State', '@Published', '@Binding', '@ObservedObject'], 'correct_answer' => 1, 'explanation' => '@Published — property wrapper для автоматического обновления View при изменении.', 'xp' => 10],
                    ['question' => 'Что делает NavigationStack?', 'type' => 'single', 'options' => ['Управляет навигацией', 'Создает табы', 'Добавляет Drawer', 'Управляет состоянием'], 'correct_answer' => 0, 'explanation' => 'NavigationStack — контейнер для навигации с push/pop.', 'xp' => 10],
                    ['question' => 'Какая функция вызывается при успешной регистрации push?', 'type' => 'single', 'options' => ['didRegisterForRemoteNotifications', 'didReceiveRemoteNotification', 'registerForPush', 'applicationDidRegister'], 'correct_answer' => 0, 'explanation' => 'didRegisterForRemoteNotificationsWithDeviceToken вызывается после успешной регистрации.', 'xp' => 15],
                    ['question' => 'Что такое @escaping closure?', 'type' => 'single', 'options' => ['Замыкание, которое выполняется после возврата функции', 'Обычное замыкание', 'Тип данных', 'Ошибка'], 'correct_answer' => 0, 'explanation' => '@escaping — замыкание, которое может быть выполнено после возврата из функции.', 'xp' => 15],
                    ['question' => 'Какой протокол нужен для Codable?', 'type' => 'single', 'options' => ['Encodable + Decodable', 'Codable', 'Serializable', 'JSONable'], 'correct_answer' => 0, 'explanation' => 'Codable — typealias для Encodable & Decodable.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 5: ANDROID NATIVE (KOTLIN) =====================
        [
            'title' => '5.1 Kotlin и Jetpack Compose: основы, Composables, State',
            'slug' => 'mobile-5-1-kotlin-compose',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Kotlin и Jetpack Compose: основы, Composables, State

### Основы Kotlin

```kotlin
// Kotlin — современный язык для Android от JetBrains

// Переменные
var name: String = "Android"    // изменяемая
val maxCount: Int = 100         // неизменяемая (final)
val price = 999.99              // type inference
var isAvailable = true

// Null safety
var email: String? = null      // может быть null
var username: String = "user"  // не может быть null

// Safe calls
val length = email?.length     // null если email == null
val nameOrGuest = username ?: "Guest"  // Elvis operator

// Функции
fun calculateTotal(items: List<Product>, discount: Double = 0.0): Double {
    val subtotal = items.sumOf { it.price }
    return subtotal * (1 - discount)
}

// Data class
data class User(
    val id: String,
    val name: String,
    val email: String,
    val createdAt: Long = System.currentTimeMillis()
)

// Sealed class
sealed class NetworkResult<out T> {
    data class Success<T>(val data: T) : NetworkResult<T>()
    data class Error(val message: String, val code: Int = 0) : NetworkResult<Nothing>()
    data object Loading : NetworkResult<Nothing>()
}

// When expression
fun getStatusMessage(status: OrderStatus): String = when(status) {
    OrderStatus.PENDING -> "Ожидает подтверждения"
    OrderStatus.CONFIRMED -> "Подтверждён"
    OrderStatus.SHIPPED -> "Отправлен"
    OrderStatus.DELIVERED -> "Доставлен"
    OrderStatus.CANCELLED -> "Отменён"
}

// Extension functions
fun String.isValidEmail(): Boolean = contains("@") && contains(".")

// Coroutines
suspend fun fetchProducts(): List<Product> = withContext(Dispatchers.IO) {
    apiService.getProducts()
}

// Flow
fun observeCart(): Flow<CartState> = cartDao.observeAll()
    .map { items -> CartState(items, items.sumOf { it.price * it.quantity }) }
    .flowOn(Dispatchers.Default)
```

### Jetpack Compose — декларативный UI

```kotlin
// build.gradle.kts (module)
android {
    composeOptions {
        kotlinCompilerExtensionVersion = "1.5.8"
    }
}

dependencies {
    implementation(platform("androidx.compose:compose-bom:2024.02.00"))
    implementation("androidx.compose.ui:ui")
    implementation("androidx.compose.material3:material3")
    implementation("androidx.compose.ui:ui-tooling-preview")
    implementation("androidx.lifecycle:lifecycle-viewmodel-compose:2.7.0")
    implementation("androidx.navigation:navigation-compose:2.7.7")
    implementation("io.coil-kt:coil-compose:2.5.0")
}

// ProductCard.kt
@Composable
fun ProductCard(
    product: Product,
    onFavoriteClick: () -> Unit,
    onProductClick: () -> Unit,
    modifier: Modifier = Modifier
) {
    var isFavorite by remember { mutableStateOf(false) }

    Card(
        modifier = modifier
            .fillMaxWidth()
            .padding(8)
            .clickable { onProductClick() },
        shape = RoundedCornerShape(16.dp),
        elevation = CardDefaults.cardElevation(defaultElevation = 4.dp)
    ) {
        Column {
            // Image
            AsyncImage(
                model = product.imageUrl,
                contentDescription = product.name,
                modifier = Modifier
                    .fillMaxWidth()
                    .height(200.dp),
                contentScale = ContentScale.Crop,
                placeholder = rememberPlaceholder(),
                error = rememberError()
            )

            // Info
            Column(modifier = Modifier.padding(16.dp)) {
                Text(
                    text = product.name,
                    style = MaterialTheme.typography.titleMedium,
                    maxLines = 2,
                    overflow = TextOverflow.Ellipsis
                )

                Spacer(modifier = Modifier.height(4.dp))

                Text(
                    text = product.description,
                    style = MaterialTheme.typography.bodySmall,
                    color = MaterialTheme.colorScheme.onSurfaceVariant,
                    maxLines = 2,
                    overflow = TextOverflow.Ellipsis
                )

                Spacer(modifier = Modifier.height(8.dp))

                Row(
                    modifier = Modifier.fillMaxWidth(),
                    horizontalArrangement = Arrangement.SpaceBetween,
                    verticalAlignment = Alignment.CenterVertically
                ) {
                    Text(
                        text = "$${String.format("%.2f", product.price)}",
                        style = MaterialTheme.typography.titleLarge,
                        color = MaterialTheme.colorScheme.primary,
                        fontWeight = FontWeight.Bold
                    )

                    IconButton(onClick = {
                        isFavorite = !isFavorite
                        onFavoriteClick()
                    }) {
                        Icon(
                            imageVector = if (isFavorite)
                                Icons.Filled.Favorite
                            else
                                Icons.Outlined.Favorite,
                            contentDescription = "Favorite",
                            tint = if (isFavorite)
                                MaterialTheme.colorScheme.error
                            else
                                MaterialTheme.colorScheme.onSurfaceVariant
                        )
                    }
                }
            }
        }
    }
}

// HomeScreen.kt
@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun HomeScreen(
    viewModel: ProductViewModel = viewModel(),
    onProductClick: (String) -> Unit,
    onCartClick: () -> Unit
) {
    val products by viewModel.products.collectAsState()
    val isLoading by viewModel.isLoading.collectAsState()
    val searchQuery by viewModel.searchQuery

    Scaffold(
        topBar = {
            TopAppBar(
                title = { Text("Магазин") },
                actions = {
                    IconButton(onClick = onCartClick) {
                        BadgedBox(
                            badge = {
                                if (viewModel.cartItemCount > 0) {
                                    Badge { Text("${viewModel.cartItemCount}") }
                                }
                            }
                        ) {
                            Icon(Icons.Outlined.ShoppingCart, contentDescription = "Cart")
                        }
                    }
                }
            )
        }
    ) { paddingValues ->
        Column(
            modifier = Modifier
                .fillMaxSize()
                .padding(paddingValues)
        ) {
            // Search Bar
            OutlinedTextField(
                value = searchQuery,
                onValueChange = { viewModel.searchProducts(it) },
                modifier = Modifier
                    .fillMaxWidth()
                    .padding(horizontal = 16.dp, vertical = 8.dp),
                placeholder = { Text("Поиск товаров...") },
                leadingIcon = { Icon(Icons.Outlined.Search, contentDescription = null) },
                shape = RoundedCornerShape(12.dp)
            )

            // Product Grid
            when {
                isLoading -> {
                    Box(
                        modifier = Modifier.fillMaxSize(),
                        contentAlignment = Alignment.Center
                    ) {
                        CircularProgressIndicator()
                    }
                }
                products.isEmpty -> {
                    Box(
                        modifier = Modifier.fillMaxSize(),
                        contentAlignment = Alignment.Center
                    ) {
                        Text("Товары не найдены")
                    }
                }
                else -> {
                    LazyVerticalGrid(
                        columns = GridCells.Fixed(2),
                        contentPadding = PaddingValues(8.dp),
                        horizontalArrangement = Arrangement.spacedBy(8.dp),
                        verticalArrangement = Arrangement.spacedBy(8.dp)
                    ) {
                        items(products, key = { it.id }) { product ->
                            ProductCard(
                                product = product,
                                onFavoriteClick = { viewModel.toggleFavorite(product.id) },
                                onProductClick = { onProductClick(product.id) }
                            )
                        }
                    }
                }
            }
        }
    }
}
```

### MVVM Architecture

```kotlin
// ProductViewModel.kt
class ProductViewModel(
    private val repository: ProductRepository = ProductRepository()
) : ViewModel() {

    private val _products = MutableStateFlow<List<Product>>(emptyList())
    val products: StateFlow<List<Product>> = _products.asStateFlow()

    private val _isLoading = MutableStateFlow(false)
    val isLoading: StateFlow<Boolean> = _isLoading.asStateFlow()

    private val _error = MutableSharedFlow<String>()
    val error: SharedFlow<String> = _error.asSharedFlow()

    private val _searchQuery = MutableStateFlow("")
    val searchQuery: State<String> = _searchQuery.asState()

    private val _cartItemCount = MutableStateFlow(0)
    val cartItemCount: StateFlow<Int> = _cartItemCount.asStateFlow()

    init {
        loadProducts()
    }

    fun loadProducts() {
        viewModelScope.launch {
            _isLoading.value = true
            when (val result = repository.getProducts()) {
                is NetworkResult.Success -> _products.value = result.data
                is NetworkResult.Error -> _error.emit(result.message)
                NetworkResult.Loading -> { /* handled by _isLoading */ }
            }
            _isLoading.value = false
        }
    }

    fun searchProducts(query: String) {
        _searchQuery.value = query
        viewModelScope.launch {
            if (query.isBlank()) {
                loadProducts()
                return@launch
            }
            _isLoading.value = true
            when (val result = repository.searchProducts(query)) {
                is NetworkResult.Success -> _products.value = result.data
                is NetworkResult.Error -> _error.emit(result.message)
                NetworkResult.Loading -> {}
            }
            _isLoading.value = false
        }
    }

    fun toggleFavorite(productId: String) {
        viewModelScope.launch {
            repository.toggleFavorite(productId)
            loadProducts() // Refresh
        }
    }
}
```
### 🏠 Домашнее задание

1. **Kotlin** — напишите код с data class, sealed class, extension functions
2. **Jetpack Compose** — создайте Composable функцию ProductCard
3. **State** — используйте remember + mutableStateOf для состояния
4. **LazyVerticalGrid** — отобразите список товаров в сетке

📤 **Формат сдачи**: Код Compose экрана + скриншот.

COURSE_DATA,
        ],
        [
            'title' => '5.2 Android: Room, WorkManager, Firebase Integration',
            'slug' => 'mobile-5-2-android-room',
            'type' => 'text',
            'sort_order' => 15,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Android: Room, WorkManager, Firebase Integration

### Room — локальная БД (аналог Core Data)

```kotlin
// build.gradle.kts
dependencies {
    implementation("androidx.room:room-runtime:2.6.1")
    implementation("androidx.room:room-ktx:2.6.1")
    kapt("androidx.room:room-compiler:2.6.1")
}

// Entity
@Entity(tableName = "products")
data class ProductEntity(
    @PrimaryKey val id: String,
    @ColumnInfo(name = "name") val name: String,
    @ColumnInfo(name = "price") val price: Double,
    @ColumnInfo(name = "description") val description: String,
    @ColumnInfo(name = "image_url") val imageUrl: String,
    @ColumnInfo(name = "is_favorite") val isFavorite: Boolean = false,
    @ColumnInfo(name = "created_at") val createdAt: Long = System.currentTimeMillis()
)

// DAO
@Dao
interface ProductDao {
    @Query("SELECT * FROM products ORDER BY created_at DESC")
    fun getAllProducts(): Flow<List<ProductEntity>>

    @Query("SELECT * FROM products WHERE id = :productId")
    suspend fun getProduct(productId: String): ProductEntity?

    @Query("SELECT * FROM products WHERE name LIKE '%' || :query || '%'")
    fun searchProducts(query: String): Flow<List<ProductEntity>>

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun insertProducts(products: List<ProductEntity>)

    @Update
    suspend fun updateProduct(product: ProductEntity)

    @Delete
    suspend fun deleteProduct(product: ProductEntity)

    @Query("DELETE FROM products")
    suspend fun clearAll()
}

// Database
@Database(entities = [ProductEntity::class, CartItemEntity::class], version = 1)
abstract class AppDatabase : RoomDatabase() {
    abstract fun productDao(): ProductDao
    abstract fun cartDao(): CartDao

    companion object {
        @Volatile
        private var INSTANCE: AppDatabase? = null

        fun getInstance(context: Context): AppDatabase {
            return INSTANCE ?: synchronized(this) {
                Room.databaseBuilder(
                    context.applicationContext,
                    AppDatabase::class.java,
                    "myapp_database"
                )
                    .fallbackToDestructiveMigration()
                    .build()
                    .also { INSTANCE = it }
            }
        }
    }
}

// Repository
class ProductRepository(private val productDao: ProductDao, private val apiService: ApiService) {

    val products: Flow<List<Product>> = productDao.getAllProducts()
        .map { entities -> entities.map { it.toProduct() } }

    suspend fun refreshProducts() {
        when (val result = apiService.getProducts()) {
            is NetworkResult.Success -> {
                productDao.clearAll()
                productDao.insertProducts(result.data.map { it.toEntity() })
            }
            is NetworkResult.Error -> throw Exception(result.message)
            NetworkResult.Loading -> {}
        }
    }

    suspend fun toggleFavorite(productId: String) {
        val product = productDao.getProduct(productId) ?: return
        productDao.updateProduct(product.copy(isFavorite = !product.isFavorite))
    }
}

// Type Converters
class Converters {
    @TypeConverter
    fun fromTimestamp(value: Long?): Date? = value?.let { Date(it) }

    @TypeConverter
    fun dateToTimestamp(date: Date?): Long? = date?.time
}
```

### WorkManager — фоновые задачи

```kotlin
// build.gradle.kts
dependencies {
    implementation("androidx.work:work-runtime-ktx:2.9.0")
}

// Sync Worker
class SyncWorker(
    context: Context,
    workerParams: WorkerParameters
) : CoroutineWorker(context, workerParams) {

    override suspend fun doWork(): Result = withContext(Dispatchers.IO) {
        return@withContext try {
            val database = AppDatabase.getInstance(applicationContext)
            val repository = ProductRepository(database.productDao(), ApiService())

            // Синхронизация
            repository.refreshProducts()

            // Уведомление
            sendNotification("Данные синхронизированы")

            Result.success()
        } catch (e: Exception) {
            if (runAttemptCount < 3) {
                Result.retry()  // Повторная попытка
            } else {
                Result.failure()
            }
        }
    }

    private fun sendNotification(message: String) {
        val channelId = "sync_channel"
        val notification = NotificationCompat.Builder(applicationContext, channelId)
            .setSmallIcon(android.R.drawable.ic_dialog_info)
            .setContentTitle("Синхронизация")
            .setContentText(message)
            .setPriority(NotificationCompat.PRIORITY_DEFAULT)
            .build()

        val manager = applicationContext.getSystemService(Context.NOTIFICATION_SERVICE)
                as NotificationManager
        manager.notify(1001, notification)
    }
}

// Периодическая синхронизация
class SyncScheduler(private val context: Context) {

    fun scheduleSync() {
        val constraints = Constraints.Builder()
            .setRequiredNetworkType(NetworkType.CONNECTED)
            .setRequiresBatteryNotLow(true)
            .build()

        val syncRequest = PeriodicWorkRequestBuilder<SyncWorker>(
            15, TimeUnit.MINUTES
        )
            .setConstraints(constraints)
            .setBackoffCriteria(
                BackoffPolicy.LINEAR,
                PeriodicWorkRequest.MIN_BACKOFF_MILLIS,
                TimeUnit.MILLISECONDS
            )
            .build()

        WorkManager.getInstance(context)
            .enqueueUniquePeriodicWork(
                "product_sync",
                ExistingPeriodicWorkPolicy.KEEP,
                syncRequest
            )
    }

    fun cancelSync() {
        WorkManager.getInstance(context)
            .cancelUniqueWork("product_sync")
    }
}
```

### Firebase Integration

```kotlin
// build.gradle.kts (project)
plugins {
    id("com.google.gms.google-services") version "4.4.0" apply false
    id("com.google.firebase.crashlytics") version "2.9.9" apply false
}

// build.gradle.kts (module)
plugins {
    id("com.google.gms.google-services")
    id("com.google.firebase.crashlytics")
}

dependencies {
    implementation(platform("com.google.firebase:firebase-bom:32.7.0"))
    implementation("com.google.firebase:firebase-auth-ktx")
    implementation("com.google.firebase:firebase-firestore-ktx")
    implementation("com.google.firebase:firebase-storage-ktx")
    implementation("com.google.firebase:firebase-messaging-ktx")
    implementation("com.google.firebase:firebase-analytics-ktx")
    implementation("com.google.firebase:firebase-crashlytics-ktx")
}

// FirebaseAuth
class AuthRepository {
    private val auth = FirebaseAuth.getInstance()
    private val firestore = FirebaseFirestore.getInstance()

    fun currentUser: Flow<User?> = callbackFlow {
        val listener = FirebaseAuth.AuthStateListener { auth ->
            trySend(auth.currentUser?.toUser())
        }
        auth.addAuthStateListener(listener)
        awaitClose { auth.removeAuthStateListener(listener) }
    }

    suspend fun login(email: String, password: String): NetworkResult<User> {
        return try {
            val result = auth.signInWithEmailAndPassword(email, password).await()
            NetworkResult.Success(result.user!!.toUser())
        } catch (e: Exception) {
            NetworkResult.Error(e.message ?: "Login failed")
        }
    }

    suspend fun register(email: String, password: String, name: String): NetworkResult<User> {
        return try {
            val result = auth.createUserWithEmailAndPassword(email, password).await()
            val user = result.user!!

            // Сохраняем профиль
            val profile = hashMapOf(
                "name" to name,
                "email" to email,
                "createdAt" to FieldValue.serverTimestamp()
            )
            firestore.collection("users").document(user.uid).set(profile).await()

            NetworkResult.Success(user.toUser().copy(name = name))
        } catch (e: Exception) {
            NetworkResult.Error(e.message ?: "Registration failed")
        }
    }

    private fun FirebaseUser.toUser() = User(
        id = uid,
        email = email ?: "",
        name = displayName ?: ""
    )
}

// Firebase Cloud Messaging
class MyFirebaseMessagingService : FirebaseMessagingService() {

    override fun onNewToken(token: String) {
        super.onNewToken(token)
        // Отправить новый токен на свой сервер
        sendTokenToServer(token)
    }

    override fun onMessageReceived(message: RemoteMessage) {
        super.onMessageReceived(message)

        // Создать уведомление
        message.notification?.let { notification ->
            sendNotification(
                title = notification.title ?: "",
                body = notification.body ?: "",
                data = message.data
            )
        }
    }

    private fun sendNotification(title: String, body: String, data: Map<String, String>) {
        val channelId = "default_channel"
        val notificationBuilder = NotificationCompat.Builder(this, channelId)
            .setSmallIcon(R.drawable.ic_notification)
            .setContentTitle(title)
            .setContentText(body)
            .setPriority(NotificationCompat.PRIORITY_HIGH)
            .setAutoCancel(true)

        val notificationManager = getSystemService(NotificationManager::class.java)
        notificationManager.notify(System.currentTimeMillis().toInt(), notificationBuilder.build())
    }
}
```
COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: Android Native (Kotlin)',
            'slug' => 'quiz-mobile-5-android',
            'type' => 'quiz',
            'sort_order' => 16,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Android Native (Kotlin)',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой UI фреймворк для Android использует декларативный подход?', 'type' => 'single', 'options' => ['XML Layouts', 'Jetpack Compose', 'Material Design', 'Flutter Embedder'], 'correct_answer' => 1, 'explanation' => 'Jetpack Compose — современный декларативный UI фреймворк для Android.', 'xp' => 5],
                    ['question' => 'Что такое Room в Android?', 'type' => 'single', 'options' => ['UI компонент', 'ORM для SQLite', 'Сетевой клиент', 'Анимация'], 'correct_answer' => 1, 'explanation' => 'Room — ORM библиотека для работы с SQLite в Android.', 'xp' => 10],
                    ['question' => 'Что такое @Composable?', 'type' => 'single', 'options' => ['Аннотация для UI функций', 'Класс для ViewModel', 'Тип данных', 'Layout менеджер'], 'correct_answer' => 0, 'explanation' => '@Composable — аннотация для функций, создающих UI в Jetpack Compose.', 'xp' => 10],
                    ['question' => 'Что делает WorkManager?', 'type' => 'single', 'options' => ['Управляет окнами', 'Выполняет фоновые задачи', 'Менеджер окон', 'Сетевой менеджер'], 'correct_answer' => 1, 'explanation' => 'WorkManager — библиотека для выполнения отложенных фоновых задач.', 'xp' => 10],
                    ['question' => 'Какой паттерн рекомендуется для Android-приложений?', 'type' => 'single', 'options' => ['MVC', 'MVVM', 'MVP', 'VIPER'], 'correct_answer' => 1, 'explanation' => 'MVVM (Model-View-ViewModel) — рекомендуемый паттерн для Android с Jetpack Compose.', 'xp' => 10],
                    ['question' => 'Что такое StateFlow?', 'type' => 'single', 'options' => ['Тип данных', 'State holder для Compose', 'Асинхронный поток данных', 'Событие'], 'correct_answer' => 1, 'explanation' => 'StateFlow — State-holder, который можно наблюдать в Compose через collectAsState().', 'xp' => 15],
                    ['question' => 'Какая аннотация используется для DAO в Room?', 'type' => 'single', 'options' => ['@Dao', '@Repository', '@Database', '@Entity'], 'correct_answer' => 0, 'explanation' => '@Dao — аннотация для Data Access Object в Room.', 'xp' => 10],
                    ['question' => 'Что такое sealed class в Kotlin?', 'type' => 'single', 'options' => ['Финальный класс', 'Класс с ограниченной иерархией', 'Абстрактный класс', 'Enum класс'], 'correct_answer' => 1, 'explanation' => 'Sealed class — класс с фиксированным набором подклассов (часто для UI состояний).', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 6: UI/UX И АНИМАЦИИ =====================
        [
            'title' => '6.1 UI/UX дизайн: Material You, HIG, адаптивность',
            'slug' => 'mobile-6-1-ui-ux-design',
            'type' => 'text',
            'sort_order' => 17,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## UI/UX дизайн: Material You, HIG, адаптивность

### Material Design 3 (Material You)

Google Material Design 3 — система дизайна для Android, но может использоваться для всех платформ.

```kotlin
// Основные принципы Material You
// 1. Personalization — динамические цвета из обоев
// 2. Adaptive — адаптация под разные экраны
// 3. Expressive — выразительная типографика и иконография

// Compose Material 3
@Composable
fun MyAppTheme(
    darkTheme: Boolean = isSystemInDarkTheme(),
    dynamicColor: Boolean = true,
    content: @Composable () -> Unit
) {
    val colorScheme = when {
        dynamicColor && Build.VERSION.SDK_INT >= Build.VERSION_CODES.S -> {
            val context = LocalContext.current
            if (darkTheme) dynamicDarkColorScheme(context)
            else dynamicLightColorScheme(context)
        }
        darkTheme -> darkColorScheme()
        else -> lightColorScheme()
    }

    MaterialTheme(
        colorScheme = colorScheme,
        typography = MyTypography,
        shapes = MyShapes,
        content = content
    )
}
```

### Human Interface Guidelines (iOS)

```swift
// HIG принципы:
// 1. Clarity — ясность текста и иконок
// 2. Deference — контент прежде всего
// 3. Depth — слои и иерархия

// iOS Design System
struct iOSDesignSystem {
    // Typography
    static let largeTitle = Font.system(.largeTitle, design: .default)
    static let title1 = Font.system(.title, design: .default)
    static let title2 = Font.system(.title2, design: .default)
    static let title3 = Font.system(.title3, design: .default)
    static let headline = Font.system(.headline, design: .default)
    static let body = Font.system(.body, design: .default)
    static let callout = Font.system(.callout, design: .default)
    static let caption = Font.system(.caption, design: .default)

    // Spacing
    static let spacingXXS: CGFloat = 4
    static let spacingXS: CGFloat = 8
    static let spacingSM: CGFloat = 12
    static let spacingMD: CGFloat = 16
    static let spacingLG: CGFloat = 24
    static let spacingXL: CGFloat = 32

    // Corner Radius
    static let radiusSM: CGFloat = 8
    static let radiusMD: CGFloat = 12
    static let radiusLG: CGFloat = 16
    static let radiusXL: CGFloat = 24
}
```

### Адаптивный дизайн

```tsx
// React Native — адаптивность
import { useWindowDimensions, ScaledSize } from 'react-native';

function useResponsive() {
  const { width, height } = useWindowDimensions();

  return {
    isSmall: width < 375,
    isMedium: width >= 375 && width < 768,
    isLarge: width >= 768 && width < 1024,
    isXLarge: width >= 1024,
    isTablet: width >= 768,
    isPhone: width < 768,
    isLandscape: width > height,
    isPortrait: height > width,
  };
}

// Responsive компонент
function ResponsiveCard({ children }: { children: React.ReactNode }) {
  const { isTablet } = useResponsive();

  return (
    <View style={{
      width: isTablet ? '48%' : '100%',
      marginBottom: isTablet ? 16 : 12,
    }}>
      {children}
    </View>
  );
}

// Flutter — LayoutBuilder и MediaQuery
Widget build(BuildContext context) {
  final screenWidth = MediaQuery.of(context).size.width;
  final isTablet = screenWidth >= 600;

  return LayoutBuilder(
    builder: (context, constraints) {
      final columns = isTablet ? 3 : 2;

      return GridView.builder(
        gridDelegate: SliverGridDelegateWithFixedCrossAxisCount(
          crossAxisCount: columns,
          childAspectRatio: isTablet ? 0.8 : 0.7,
        ),
        itemCount: products.length,
        itemBuilder: (context, index) => ProductCard(product: products[index]),
      );
    },
  );
}
```

### Анимации

```tsx
// React Native — React Native Reanimated 3
import Animated, {
  FadeInDown,
  FadeOutUp,
  Layout,
  SlideInRight,
  BounceIn,
  useSharedValue,
  useAnimatedStyle,
  withSpring,
  withTiming,
  interpolate,
  Extrapolate,
} from 'react-native-reanimated';

// Анимация появления
<Animated.View
  entering={FadeInDown.delay(200).springify()}
  exiting={FadeOutUp.springify()}
  layout={Layout.springify()}
>
  <ProductCard />
</Animated.View>

// Кастомная анимация с SharedValue
function AnimatedCard({ item, index }: { item: Product; index: number }) {
  const scale = useSharedValue(0);
  const opacity = useSharedValue(0);

  useEffect(() => {
    // Последовательная анимация каждого элемента
    scale.value = withSpring(1, { delay: index * 100 });
    opacity.value = withTiming(1, { duration: 500, delay: index * 100 });
  }, []);

  const animatedStyle = useAnimatedStyle(() => ({
    transform: [{ scale: scale.value }],
    opacity: opacity.value,
  }));

  return (
    <Animated.View style={animatedStyle}>
      <ProductCard product={item} />
    </Animated.View>
  );
}
```
COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: UI/UX для мобильных приложений',
            'slug' => 'quiz-mobile-6-ui-ux',
            'type' => 'quiz',
            'sort_order' => 18,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: UI/UX для мобильных приложений',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое Material You?', 'type' => 'single', 'options' => ['Язык программирования', 'Система дизайна Google', 'IDE', 'Фреймворк'], 'correct_answer' => 1, 'explanation' => 'Material You (Material Design 3) — система дизайна от Google с динамическими цветами.', 'xp' => 10],
                    ['question' => 'Что означает HIG?', 'type' => 'single', 'options' => ['Human Interface Guidelines', 'High Integration Grade', 'Hardware Interface Guide', 'Hybrid Interface Group'], 'correct_answer' => 0, 'explanation' => 'HIG — Human Interface Guidelines от Apple для iOS/macOS дизайна.', 'xp' => 10],
                    ['question' => 'Какой хук для адаптивности в React Native?', 'type' => 'single', 'options' => ['useDimensions', 'useWindowDimensions', 'useScreenSize', 'useAdaptive'], 'correct_answer' => 1, 'explanation' => 'useWindowDimensions() возвращает актуальные размеры окна для адаптивного дизайна.', 'xp' => 10],
                    ['question' => 'Какой пакет используется для анимаций в React Native?', 'type' => 'single', 'options' => ['React Native Animations', 'React Native Reanimated', 'React Native Motion', 'React Native Animated'], 'correct_answer' => 1, 'explanation' => 'React Native Reanimated — мощная библиотека анимаций, работающая на UI thread.', 'xp' => 10],
                    ['question' => 'Что такое dynamic color в Material You?', 'type' => 'single', 'options' => ['Статический цвет', 'Цвета на основе обоев', 'CSS градиент', 'Цвета темы'], 'correct_answer' => 1, 'explanation' => 'Dynamic color — цвета, генерируемые из обоев пользователя (Android 12+).', 'xp' => 15],
                    ['question' => 'Какой размер экрана считается планшетом?', 'type' => 'single', 'options' => ['320px', '480px', '768px+', '1024px+'], 'correct_answer' => 2, 'explanation' => '768px+ ширина обычно считается планшетом.', 'xp' => 10],
                    ['question' => 'Что такое withSpring в Reanimated?', 'type' => 'single', 'options' => ['Весенняя анимация', 'Линейная анимация', 'Анимация с пружиной', 'Анимация с задержкой'], 'correct_answer' => 2, 'explanation' => 'withSpring создаёт анимацию с эффектом пружины (bounce effect).', 'xp' => 10],
                    ['question' => 'Какой принцип НЕ относится к HIG?', 'type' => 'single', 'options' => ['Clarity', 'Deference', 'Depth', 'Complexity'], 'correct_answer' => 3, 'explanation' => 'HIG принципы: Clarity, Deference, Depth. Complexity — не принцип Apple.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 7: API И РАБОТА С ДАННЫМИ =====================
        [
            'title' => '7.1 REST API, GraphQL, WebSocket в мобильных приложениях',
            'slug' => 'mobile-7-1-api-integration',
            'type' => 'text',
            'sort_order' => 19,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## REST API, GraphQL, WebSocket в мобильных приложениях

### REST API с Axios

```tsx
// services/api.ts
import axios, { AxiosInstance, AxiosError, InternalAxiosRequestConfig } from 'axios';
import AsyncStorage from '@react-native-async-storage/async-storage';

// Создаём Axios instance
const api: AxiosInstance = axios.create({
  baseURL: 'https://api.example.com/v1',
  timeout: 15000,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
});

// Интерсептор для токена
api.interceptors.request.use(
  async (config: InternalAxiosRequestConfig) => {
    const token = await AsyncStorage.getItem('auth_token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error: AxiosError) => Promise.reject(error)
);

// Интерсептор для обработки ошибок
api.interceptors.response.use(
  (response) => response,
  async (error: AxiosError) => {
    if (error.response?.status === 401) {
      // Токен истёк — рефреш
      const refreshed = await refreshToken();
      if (refreshed) {
        // Повторить запрос
        const config = error.config!;
        return api(config);
      }
    }
    return Promise.reject(error);
  }
);

export default api;

// services/productService.ts
import api from './api';
import { Product, ProductFilters } from '../types';

export const productService = {
  async getProducts(filters?: ProductFilters): Promise<Product[]> {
    const response = await api.get('/products', { params: filters });
    return response.data.data;
  },

  async getProduct(id: string): Promise<Product> {
    const response = await api.get(`/products/${id}`);
    return response.data;
  },

  async createProduct(data: Omit<Product, 'id'>): Promise<Product> {
    const response = await api.post('/products', data);
    return response.data;
  },

  async updateProduct(id: string, data: Partial<Product>): Promise<Product> {
    const response = await api.put(`/products/${id}`, data);
    return response.data;
  },

  async deleteProduct(id: string): Promise<void> {
    await api.delete(`/products/${id}`);
  },
};
```

### GraphQL (Apollo Client)

```bash
npm install @apollo/client graphql
```

```tsx
// services/graphql.ts
import { ApolloClient, InMemoryCache, createHttpLink, gql } from '@apollo/client';
import { setContext } from '@apollo/client/link/context';
import AsyncStorage from '@react-native-async-storage/async-storage';

const httpLink = createHttpLink({
  uri: 'https://api.example.com/graphql',
});

const authLink = setContext(async (_, { headers }) => {
  const token = await AsyncStorage.getItem('auth_token');
  return {
    headers: {
      ...headers,
      authorization: token ? `Bearer ${token}` : '',
    },
  };
});

export const client = new ApolloClient({
  link: authLink.concat(httpLink),
  cache: new InMemoryCache({
    typePolicies: {
      Query: {
        fields: {
          products: {
            merge(existing, incoming) {
              return incoming;
            },
          },
        },
      },
    },
  }),
  defaultOptions: {
    watchQuery: {
      fetchPolicy: 'cache-and-network',
      errorPolicy: 'all',
    },
  },
});

// Queries
export const GET_PRODUCTS = gql`
  query GetProducts($page: Int, $limit: Int, $category: String) {
    products(page: $page, limit: $limit, category: $category) {
      id
      name
      price
      description
      imageUrl
      category {
        id
        name
      }
      reviews {
        totalCount
        averageRating
      }
    }
  }
`;

export const GET_PRODUCT = gql`
  query GetProduct($id: ID!) {
    product(id: $id) {
      id
      name
      price
      description
      images
      specifications
      reviews {
        items {
          id
          rating
          comment
          user { name avatar }
          createdAt
        }
      }
    }
  }
`;

export const CREATE_PRODUCT = gql`
  mutation CreateProduct($input: ProductInput!) {
    createProduct(input: $input) {
      id
      name
      price
    }
  }
`;

// Использование в компоненте
import { useQuery, useMutation } from '@apollo/client';

export default function ProductList() {
  const { loading, error, data, fetchMore, refetch } = useQuery(GET_PRODUCTS, {
    variables: { page: 1, limit: 20 },
  });

  const [createProduct] = useMutation(CREATE_PRODUCT, {
    refetchQueries: [{ query: GET_PRODUCTS, variables: { page: 1, limit: 20 } }],
  });

  const handleLoadMore = () => {
    fetchMore({
      variables: { page: data.products.length / 20 + 1 },
      updateQuery: (prev, { fetchMoreResult }) => {
        if (!fetchMoreResult) return prev;
        return {
          products: [...prev.products, ...fetchMoreResult.products],
        };
      },
    });
  };
}
```

### WebSocket (Socket.io)

```bash
npm install socket.io-client
```

```tsx
// services/socket.ts
import { io, Socket } from 'socket.io-client';
import AsyncStorage from '@react-native-async-storage/async-storage';

class SocketService {
  private socket: Socket | null = null;
  private listeners: Map<string, Set<(...args: any[]) => void>> = new Map();

  async connect() {
    const token = await AsyncStorage.getItem('auth_token');

    this.socket = io('https://api.example.com', {
      auth: { token },
      transports: ['websocket'],
      reconnection: true,
      reconnectionAttempts: 10,
      reconnectionDelay: 1000,
      reconnectionDelayMax: 10000,
    });

    this.socket.on('connect', () => {
      console.log('WebSocket connected:', this.socket?.id);
    });

    this.socket.on('disconnect', (reason) => {
      console.log('WebSocket disconnected:', reason);
    });

    this.socket.on('error', (error) => {
      console.error('WebSocket error:', error);
    });
  }

  disconnect() {
    this.socket?.disconnect();
    this.socket = null;
  }

  // Подписка на события
  on(event: string, callback: (...args: any[]) => void) {
    if (!this.listeners.has(event)) {
      this.listeners.set(event, new Set());
    }
    this.listeners.get(event)!.add(callback);
    this.socket?.on(event, callback);
  }

  off(event: string, callback: (...args: any[]) => void) {
    this.listeners.get(event)?.delete(callback);
    this.socket?.off(event, callback);
  }

  emit(event: string, data?: any) {
    this.socket?.emit(event, data);
  }
}

export const socketService = new SocketService();

// Использование в приложении
export default function ChatScreen({ chatId }: { chatId: string }) {
  const [messages, setMessages] = useState<Message[]>([]);

  useEffect(() => {
    // Подключаемся
    socketService.connect();

    // Подписываемся на события
    socketService.on('new_message', (message: Message) => {
      setMessages(prev => [...prev, message]);
    });

    socketService.on('typing', (userId: string) => {
      // Показать индикатор печати
    });

    socketService.emit('join_chat', { chatId });

    return () => {
      socketService.off('new_message', () => {});
      socketService.disconnect();
    };
  }, [chatId]);

  const sendMessage = (text: string) => {
    socketService.emit('send_message', {
      chatId,
      text,
      timestamp: Date.now(),
    });
  };
}
```

### Оффлайн-режим (Offline First)

```tsx
// services/offlineService.ts
import NetInfo from '@react-native-community/netinfo';
import AsyncStorage from '@react-native-async-storage/async-storage';

class OfflineService {
  private pendingQueue: QueuedRequest[] = [];
  private isOnline = true;

  constructor() {
    NetInfo.addEventListener(state => {
      this.isOnline = state.isConnected ?? true;

      if (this.isOnline) {
        this.processQueue();
      }
    });
  }

  async queueRequest(request: QueuedRequest) {
    this.pendingQueue.push({
      ...request,
      id: Date.now().toString(),
      timestamp: new Date().toISOString(),
    });

    await AsyncStorage.setItem(
      'pending_queue',
      JSON.stringify(this.pendingQueue)
    );

    if (this.isOnline) {
      this.processQueue();
    }
  }

  private async processQueue() {
    const queue = await this.getQueue();

    for (const request of queue) {
      try {
        await api(request);
        this.pendingQueue = this.pendingQueue.filter(r => r.id !== request.id);
        await AsyncStorage.setItem(
          'pending_queue',
          JSON.stringify(this.pendingQueue)
        );
      } catch (error) {
        console.error('Queue processing error:', error);
        break;
      }
    }
  }

  private async getQueue(): Promise<QueuedRequest[]> {
    const data = await AsyncStorage.getItem('pending_queue');
    return data ? JSON.parse(data) : [];
  }
}

export const offlineService = new OfflineService();
```
COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: API и работа с данными',
            'slug' => 'quiz-mobile-7-api',
            'type' => 'quiz',
            'sort_order' => 20,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: API и работа с данными',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой HTTP метод используется для создания ресурса?', 'type' => 'single', 'options' => ['GET', 'POST', 'PUT', 'DELETE'], 'correct_answer' => 1, 'explanation' => 'POST — создание нового ресурса на сервере.', 'xp' => 5],
                    ['question' => 'Что такое GraphQL?', 'type' => 'single', 'options' => ['База данных', 'Язык запросов к API', 'UI библиотека', 'Тип БД'], 'correct_answer' => 1, 'explanation' => 'GraphQL — язык запросов для API, позволяющий получать только нужные данные.', 'xp' => 10],
                    ['question' => 'Что делает Axios interceptor?', 'type' => 'single', 'options' => ['Перехватывает HTTP запросы/ответы', 'Шифрует данные', 'Кэширует запросы', 'Логирует ошибки'], 'correct_answer' => 0, 'explanation' => 'Interceptor перехватывает запросы или ответы для модификации (токен, ошибки).', 'xp' => 10],
                    ['question' => 'Какой протокол используется для real-time коммуникации?', 'type' => 'single', 'options' => ['HTTP', 'WebSocket', 'FTP', 'SMTP'], 'correct_answer' => 1, 'explanation' => 'WebSocket — протокол для двусторонней real-time связи.', 'xp' => 10],
                    ['question' => 'Что такое Apollo Client?', 'type' => 'single', 'options' => ['HTTP клиент', 'GraphQL клиент', 'WebSocket клиент', 'gRPC клиент'], 'correct_answer' => 1, 'explanation' => 'Apollo Client — популярный GraphQL клиент для React/React Native.', 'xp' => 10],
                    ['question' => 'Что такое Offline First?', 'type' => 'single', 'options' => ['Режим без интернета', 'Архитектура, работающая оффлайн', 'Кэширование', 'Синхронизация'], 'correct_answer' => 1, 'explanation' => 'Offline First — подход, когда приложение работает без интернета, синхронизируясь при подключении.', 'xp' => 15],
                    ['question' => 'Какой интерсептор используется для добавления токена?', 'type' => 'single', 'options' => ['Response interceptor', 'Request interceptor', 'Error interceptor', 'Auth interceptor'], 'correct_answer' => 1, 'explanation' => 'Request interceptor добавляет заголовки (токен) к запросу перед отправкой.', 'xp' => 10],
                    ['question' => 'Что делает socket.io?', 'type' => 'single', 'options' => ['HTTP запросы', 'WebSocket с fallback', 'Базза данных', 'Кэширование'], 'correct_answer' => 1, 'explanation' => 'Socket.io — библиотека для real-time с автоматическим fallback на polling.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 8: FIREBASE И ОБЛАЧНЫЕ СЕРВИСЫ =====================
        [
            'title' => '8.1 Firebase: Auth, Firestore, Storage, Cloud Functions',
            'slug' => 'mobile-8-1-firebase',
            'type' => 'text',
            'sort_order' => 21,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Firebase: Auth, Firestore, Storage, Cloud Functions

### Настройка Firebase

```bash
# 1. Создать проект в console.firebase.google.com
# 2. Добавить приложения (Android + iOS)
# 3. Скачать google-services.json (Android) и GoogleService-Info.plist (iOS)

# React Native
npm install @react-native-firebase/app @react-native-firebase/auth @react-native-firebase/firestore @react-native-firebase/storage @react-native-firebase/messaging

# Flutter
flutter pub add firebase_core firebase_auth cloud_firestore firebase_storage firebase_messaging
```

### Firebase Auth

```tsx
// services/firebase/auth.ts
import auth from '@react-native-firebase/auth';
import firestore from '@react-native-firebase/firestore';

export interface UserProfile {
  uid: string;
  name: string;
  email: string;
  photoURL?: string;
  phone?: string;
  createdAt: Date;
}

class FirebaseAuthService {
  // Наблюдатель состояния аутентификации
  onAuthStateChanged(callback: (user: UserProfile | null) => void) {
    return auth().onAuthStateChanged(async (firebaseUser) => {
      if (firebaseUser) {
        const profile = await this.getUserProfile(firebaseUser.uid);
        callback(profile);
      } else {
        callback(null);
      }
    });
  }

  // Email/Password
  async registerWithEmail(name: string, email: string, password: string) {
    const credential = await auth().createUserWithEmailAndPassword(email, password);
    await credential.user.updateProfile({ displayName: name });

    // Создаём профиль в Firestore
    await firestore().collection('users').doc(credential.user.uid).set({
      name,
      email,
      createdAt: firestore.FieldValue.serverTimestamp(),
    });

    return credential.user;
  }

  async loginWithEmail(email: string, password: string) {
    return auth().signInWithEmailAndPassword(email, password);
  }

  // Google Sign-In
  async signInWithGoogle() {
    const { GoogleSignin } = require('@react-native-google-signin/google-signin');

    GoogleSignin.configure({
      webClientId: 'YOUR_WEB_CLIENT_ID',
    });

    await GoogleSignin.signIn();
    const { idToken } = await GoogleSignin.getTokens();

    const googleCredential = auth.GoogleAuthProvider.credential(idToken);
    return auth().signInWithCredential(googleCredential);
  }

  // Apple Sign-In
  async signInWithApple() {
    const appleAuth = require('@invertase/react-native-apple-authentication');

    const appleAuthRequestResponse = await appleAuth.performRequest({
      requestedOperation: appleAuth.Operation.LOGIN,
      requestedScopes: [appleAuth.Scope.EMAIL, appleAuth.Scope.FULL_NAME],
    });

    const credentialState = await appleAuth.getCredentialStateForUser(
      appleAuthRequestResponse.user
    );

    if (credentialState === appleAuth.State.AUTHORIZED) {
      const appleCredential = auth.AppleAuthProvider.credential(
        appleAuthRequestResponse.identityToken!
      );
      return auth().signInWithCredential(appleCredential);
    }
  }

  // Phone Auth
  async signInWithPhone(phoneNumber: string) {
    const confirmation = await auth().signInWithPhoneNumber(phoneNumber);
    return confirmation;
  }

  async confirmCode(confirmation: any, code: string) {
    return confirmation.confirm(code);
  }

  // Logout
  async logout() {
    return auth().signOut();
  }

  private async getUserProfile(uid: string): Promise<UserProfile | null> {
    const doc = await firestore().collection('users').doc(uid).get();
    if (doc.exists) {
      return { uid, ...doc.data() } as UserProfile;
    }
    return null;
  }
}

export const firebaseAuth = new FirebaseAuthService();
```

### Firestore — NoSQL база данных

```tsx
// services/firebase/firestore.ts
import firestore from '@react-native-firebase/firestore';

class FirestoreService {
  // Продукты с real-time обновлениями
  observeProducts(callback: (products: Product[]) => void) {
    return firestore()
      .collection('products')
      .orderBy('createdAt', 'desc')
      .limit(50)
      .onSnapshot(
        snapshot => {
          const products = snapshot.docs.map(doc => ({
            id: doc.id,
            ...doc.data(),
          })) as Product[];
          callback(products);
        },
        error => {
          console.error('Firestore error:', error);
        }
      );
  }

  // Пагинация
  async getProductsPaginated(lastVisible?: any) {
    let query = firestore()
      .collection('products')
      .orderBy('createdAt', 'desc')
      .limit(20);

    if (lastVisible) {
      query = query.startAfter(lastVisible);
    }

    const snapshot = await query.get();
    const products = snapshot.docs.map(doc => ({
      id: doc.id,
      ...doc.data(),
    }));

    return {
      products,
      lastVisible: snapshot.docs[snapshot.docs.length - 1],
      hasMore: snapshot.docs.length === 20,
    };
  }

  // Транзакции (для заказов)
  async createOrder(userId: string, cartItems: CartItem[]) {
    return firestore().runTransaction(async (transaction) => {
      // Проверяем наличие товаров
      for (const item of cartItems) {
        const productRef = firestore().collection('products').doc(item.productId);
        const productDoc = await transaction.get(productRef);

        if (!productDoc.exists) {
          throw new Error(`Product ${item.productId} not found`);
        }

        const product = productDoc.data()!;
        if ((product.stock ?? 0) < item.quantity) {
          throw new Error(`Not enough stock for ${product.name}`);
        }

        // Уменьшаем количество
        transaction.update(productRef, {
          stock: product.stock - item.quantity,
        });
      }

      // Создаём заказ
      const orderRef = firestore().collection('orders').doc();
      transaction.set(orderRef, {
        userId,
        items: cartItems,
        total: cartItems.reduce((sum, item) => sum + item.price * item.quantity, 0),
        status: 'pending',
        createdAt: firestore.FieldValue.serverTimestamp(),
      });

      return orderRef.id;
    });
  }
}

export const firestoreService = new FirestoreService();
```

### Firebase Storage

```tsx
// services/firebase/storage.ts
import storage from '@react-native-firebase/storage';
import { launchImageLibrary, launchCamera } from 'react-native-image-picker';

class StorageService {
  async uploadImage(userId: string, uri: string): Promise<string> {
    const filename = `avatars/${userId}/${Date.now()}.jpg`;
    const reference = storage().ref(filename);

    // Upload
    await reference.putFile(uri, {
      contentType: 'image/jpeg',
      customMetadata: {
        userId,
        uploadedAt: new Date().toISOString(),
      },
    });

    // Get download URL
    return reference.getDownloadURL();
  }

  async uploadMultiple(userId: string, uris: string[]): Promise<string[]> {
    const uploadPromises = uris.map(uri => this.uploadImage(userId, uri));
    return Promise.all(uploadPromises);
  }

  async deleteImage(url: string) {
    const reference = storage().refFromURL(url);
    await reference.delete();
  }

  // Выбор изображения
  async pickImage(): Promise<string | null> {
    const result = await launchImageLibrary({
      mediaType: 'photo',
      quality: 0.8,
      maxWidth: 1024,
      maxHeight: 1024,
    });

    return result.assets?.[0]?.uri ?? null;
  }
}

export const storageService = new StorageService();
```
COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: Firebase',
            'slug' => 'quiz-mobile-8-firebase',
            'type' => 'quiz',
            'sort_order' => 22,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Firebase',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой тип базы данных использует Firebase?', 'type' => 'single', 'options' => ['SQL реляционная', 'NoSQL документная', 'Key-Value', 'Графовая'], 'correct_answer' => 1, 'explanation' => 'Firestore — NoSQL документная база данных.', 'xp' => 10],
                    ['question' => 'Что такое Firebase Auth State Listener?', 'type' => 'single', 'options' => ['Слушатель изменения состояния авторизации', 'HTTP запрос', 'Функция логина', 'WebSocket'], 'correct_answer' => 0, 'explanation' => 'onAuthStateChanged слушает изменения состояния аутентификации в реальном времени.', 'xp' => 10],
                    ['question' => 'Как получить download URL из Firebase Storage?', 'type' => 'single', 'options' => ['getDownloadURL()', 'getUrl()', 'download()', 'url()'], 'correct_answer' => 0, 'explanation' => 'getDownloadURL() возвращает публичную ссылку на загруженный файл.', 'xp' => 10],
                    ['question' => 'Что такое Firestore Transaction?', 'type' => 'single', 'options' => ['Платёжная транзакция', 'Атомарная операция чтения/записи', 'HTTP запрос', 'Миграция данных'], 'correct_answer' => 1, 'explanation' => 'Transaction — атомарная операция с чтением и записью данных (для заказов).', 'xp' => 15],
                    ['question' => 'Какой метод для реального времени в Firestore?', 'type' => 'single', 'options' => ['get()', 'onSnapshot()', 'watch()', 'stream()'], 'correct_answer' => 1, 'explanation' => 'onSnapshot() подписывается на изменения документа/коллекции в реальном времени.', 'xp' => 10],
                    ['question' => 'Что такое Cloud Functions?', 'type' => 'single', 'options' => ['Функции на клиенте', 'Серверные функции Firebase', 'UI компоненты', 'Анимации'], 'correct_answer' => 1, 'explanation' => 'Cloud Functions — серверные функции, выполняемые в ответ на события Firebase.', 'xp' => 15],
                    ['question' => 'Как обновить профиль пользователя в Firebase?', 'type' => 'single', 'options' => ['updateProfile()', 'updateUser()', 'setProfile()', 'modifyUser()'], 'correct_answer' => 0, 'explanation' => 'updateProfile() обновляет displayName и photoURL пользователя.', 'xp' => 10],
                    ['question' => 'Какой метод для сортировки в Firestore?', 'type' => 'single', 'options' => ['sortBy()', 'orderBy()', 'arrangeBy()', 'sort()'], 'correct_answer' => 1, 'explanation' => 'orderBy() сортирует результаты запроса в Firestore.', 'xp' => 5],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 9: ТЕСТИРОВАНИЕ =====================
        [
            'title' => '9.1 Unit, Widget, E2E тестирование мобильных приложений',
            'slug' => 'mobile-9-1-testing',
            'type' => 'text',
            'sort_order' => 23,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Unit, Widget, E2E тестирование мобильных приложений

### React Native Testing

```bash
npm install --save-dev jest @testing-library/react-native @testing-library/jest-native
```

```tsx
// __tests__/components/ProductCard.test.tsx
import React from 'react';
import { render, fireEvent } from '@testing-library/react-native';
import ProductCard from '../../src/components/ProductCard';

const mockProduct = {
  id: '1',
  name: 'Test Product',
  price: 99.99,
  imageUrl: 'https://example.com/image.jpg',
};

describe('ProductCard', () => {
  it('renders product information correctly', () => {
    const { getByText } = render(
      <ProductCard product={mockProduct} onPress={() => {}} />
    );

    expect(getByText('Test Product')).toBeTruthy();
    expect(getByText('$99.99')).toBeTruthy();
  });

  it('calls onPress when pressed', () => {
    const onPressMock = jest.fn();
    const { getByText } = render(
      <ProductCard product={mockProduct} onPress={onPressMock} />
    );

    fireEvent.press(getByText('Test Product'));
    expect(onPressMock).toHaveBeenCalledWith('1');
  });
});

// __tests__/store/cartSlice.test.ts
import cartReducer, { addToCart, removeFromCart, clearCart } from '../../src/store/slices/cartSlice';

describe('Cart Slice', () => {
  const initialState = {
    items: [],
    totalQuantity: 0,
    totalPrice: 0,
  };

  const testItem = {
    id: '1',
    name: 'Test Item',
    price: 29.99,
    quantity: 1,
    image: 'https://example.com/img.jpg',
  };

  it('should add item to cart', () => {
    const state = cartReducer(initialState, addToCart(testItem));
    expect(state.items).toHaveLength(1);
    expect(state.totalQuantity).toBe(1);
    expect(state.totalPrice).toBe(29.99);
  });

  it('should increase quantity for existing item', () => {
    const stateWithItem = cartReducer(initialState, addToCart(testItem));
    const state = cartReducer(stateWithItem, addToCart({ ...testItem, quantity: 2 }));
    expect(state.items[0].quantity).toBe(3);
    expect(state.totalQuantity).toBe(3);
    expect(state.totalPrice).toBe(89.97);
  });

  it('should remove item from cart', () => {
    const stateWithItem = cartReducer(initialState, addToCart(testItem));
    const state = cartReducer(stateWithItem, removeFromCart('1'));
    expect(state.items).toHaveLength(0);
    expect(state.totalPrice).toBe(0);
  });

  it('should clear cart', () => {
    const stateWithItem = cartReducer(initialState, addToCart(testItem));
    const state = cartReducer(stateWithItem, clearCart());
    expect(state.items).toHaveLength(0);
  });
});
```

### Flutter Testing

```dart
// test/unit/cart_notifier_test.dart
import 'package:flutter_test/flutter_test.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

void main() {
  group('CartNotifier', () {
    late ProviderContainer container;
    late Product testProduct;

    setUp(() {
      container = ProviderContainer();
      testProduct = Product(
        id: '1',
        name: 'Test Product',
        price: 29.99,
        description: 'Test',
        imageUrl: 'https://example.com/img.jpg',
      );
    });

    test('addToCart adds new item', () {
      container.read(cartProvider.notifier).addToCart(testProduct);
      final cart = container.read(cartProvider);
      expect(cart.items.length, 1);
      expect(cart.totalPrice, 29.99);
    });

    test('addToCart increases quantity for existing item', () {
      final notifier = container.read(cartProvider.notifier);
      notifier.addToCart(testProduct);
      notifier.addToCart(testProduct);
      final cart = container.read(cartProvider);
      expect(cart.items.length, 1);
      expect(cart.items[0].quantity, 2);
      expect(cart.totalPrice, 59.98);
    });

    test('removeFromCart removes item', () {
      final notifier = container.read(cartProvider.notifier);
      notifier.addToCart(testProduct);
      notifier.removeFromCart('1');
      final cart = container.read(cartProvider);
      expect(cart.items.length, 0);
      expect(cart.totalPrice, 0);
    });
  });
}

// test/widget/product_card_test.dart
import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';

void main() {
  testWidgets('ProductCard displays product info', (tester) async {
    await tester.pumpWidget(
      MaterialApp(
        home: Scaffold(
          body: ProductCard(
            title: 'Test Product',
            price: 99.99,
            imageUrl: 'https://example.com/img.jpg',
          ),
        ),
      ),
    );

    expect(find.text('Test Product'), findsOneWidget);
    expect(find.text('\$99.99'), findsOneWidget);
  });
}
```

### E2E Testing

```bash
# Detox (React Native)
npm install --save-dev detox @config-plugins/detox

# Flutter Integration
flutter test integration_test/app_test.dart
```

```tsx
// e2e/productFlow.test.ts
import { device, element, by, expect } from 'detox';

describe('Product Flow', () => {
  beforeAll(async () => {
    await device.launchApp();
  });

  beforeEach(async () => {
    await device.reloadReactNative();
  });

  it('should show product list', async () => {
    await expect(element(by.id('product-list'))).toBeVisible();
    await expect(element(by.text('iPhone 15 Pro'))).toBeVisible();
  });

  it('should navigate to product detail', async () => {
    await element(by.text('iPhone 15 Pro')).tap();
    await expect(element(by.id('product-detail'))).toBeVisible();
    await expect(element(by.text('Add to Cart'))).toBeVisible();
  });

  it('should add product to cart', async () => {
    await element(by.text('iPhone 15 Pro')).tap();
    await element(by.id('add-to-cart-button')).tap();
    await element(by.id('cart-icon')).tap();
    await expect(element(by.id('cart-list'))).toBeVisible();
    await expect(element(by.text('iPhone 15 Pro'))).toBeVisible();
  });

  it('should complete checkout', async () => {
    await element(by.id('cart-icon')).tap();
    await element(by.id('checkout-button')).tap();

    // Fill payment form
    await element(by.id('card-number')).typeText('4242424242424242');
    await element(by.id('expiry')).typeText('1234');
    await element(by.id('cvv')).typeText('123');

    await element(by.id('pay-button')).tap();
    await expect(element(by.text('Order confirmed!'))).toBeVisible();
  });
});
```

### Отладка

```bash
# React Native Debugging
npx react-native log-ios           # iOS logs
npx react-native log-android        # Android logs

# Flipper
# Установить Flipper Desktop
# Подключиться к приложению: автоматически при запуске

# React DevTools
npx react-devtools

# Network Inspector
# Включить в Flipper или использовать
# Reactotron (https://github.com/infinitered/reactotron)
npx reactotron

# Flutter DevTools
flutter pub global activate devtools
flutter run --devtools
# Откроется браузер с инструментами:
# - Widget Inspector
# - Performance
# - Memory
# - Network
# - Logging

# Sentry Crash Reporting
npm install @sentry/react-native
# или
flutter pub add sentry_flutter

// initialisation
import * as Sentry from '@sentry/react-native';

Sentry.init({
  dsn: 'https://your-dsn@sentry.io/project-id',
  tracesSampleRate: 1.0,
  environment: __DEV__ ? 'development' : 'production',
});

// Manual error tracking
Sentry.captureException(new Error('Test error'));
Sentry.captureMessage('User action', 'info');
```
COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: Тестирование мобильных приложений',
            'slug' => 'quiz-mobile-9-testing',
            'type' => 'quiz',
            'sort_order' => 24,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Тестирование мобильных приложений',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой фреймворк используется для E2E тестирования React Native?', 'type' => 'single', 'options' => ['Jest', 'Detox', 'Mocha', 'Cypress'], 'correct_answer' => 1, 'explanation' => 'Detox — E2E тестирование для React Native (серо-ящичный подход).', 'xp' => 10],
                    ['question' => 'Что такое Unit тест?', 'type' => 'single', 'options' => ['Тест UI компонентов', 'Тест отдельной функции/модуля', 'Тест всей системы', 'Тест API'], 'correct_answer' => 1, 'explanation' => 'Unit тест проверяет изолированный модуль (функцию, класс, reducer).', 'xp' => 5],
                    ['question' => 'Что делает @testing-library/react-native?', 'type' => 'single', 'options' => ['Рендерит React компоненты в тестах', 'Делает HTTP запросы', 'Симулирует нажатия', 'Создает моки'], 'correct_answer' => 0, 'explanation' => 'Testing Library рендерит React компоненты для Unit/Widget тестирования.', 'xp' => 10],
                    ['question' => 'Какой инструмент для мониторинга ошибок в production?', 'type' => 'single', 'options' => ['Jest', 'Sentry', 'Detox', 'Flipper'], 'correct_answer' => 1, 'explanation' => 'Sentry — мониторинг ошибок в production с краш-репортами.', 'xp' => 10],
                    ['question' => 'Что такое Widget Test во Flutter?', 'type' => 'single', 'options' => ['Тест сети', 'Тест UI компонента', 'Тест производительности', 'Интеграционный тест'], 'correct_answer' => 1, 'explanation' => 'Widget Test — тест отдельного Flutter виджета в изолированной среде.', 'xp' => 10],
                    ['question' => 'Что делает Flipper?', 'type' => 'single', 'options' => ['Сборщик приложений', 'Инструмент дебаггинга', 'Тест-раннер', 'Линтер'], 'correct_answer' => 1, 'explanation' => 'Flipper — десктопный инструмент для дебаггинга мобильных приложений.', 'xp' => 10],
                    ['question' => 'Какой метод Detox для проверки видимости элемента?', 'type' => 'single', 'options' => ['toBeVisible()', 'toBePresent()', 'toExist()', 'toBeDisplayed()'], 'correct_answer' => 0, 'explanation' => 'toBeVisible() в Detox проверяет, что элемент видим на экране.', 'xp' => 10],
                    ['question' => 'Что такое кодогенерация Mock в Dart?', 'type' => 'single', 'options' => ['Ручные моки', 'Автоматическая генерация mock объектов', 'Типизация', 'JSON сериализация'], 'correct_answer' => 1, 'explanation' => 'Mockito с build_runner генерирует mock-объекты автоматически.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 10: CI/CD И АВТОМАТИЗАЦИЯ =====================
        [
            'title' => '10.1 Fastlane, GitHub Actions, TestFlight, App Center',
            'slug' => 'mobile-10-1-cicd',
            'type' => 'text',
            'sort_order' => 25,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Fastlane, GitHub Actions, TestFlight, App Center

### Fastlane — автоматизация сборок

```ruby
# Gemfile
source "https://rubygems.org"
gem "fastlane"

# Fastfile
lane :beta do
  increment_build_number(
    build_number: latest_testflight_build_number + 1
  )

  build_ios_app(
    scheme: "MyApp",
    workspace: "ios/MyApp.xcworkspace",
    export_method: "app-store",
    configuration: "Release"
  )

  upload_to_testflight(
    skip_waiting_for_build_processing: true,
    notify_external_testers: false
  )
end

lane :release do
  ensure_git_status_clean
  ensure_git_branch(branch: "main")

  increment_version_number(
    version_number: prompt_for_version
  )

  build_ios_app(
    scheme: "MyApp",
    configuration: "Release"
  )

  upload_to_app_store(
    skip_metadata: true,
    skip_screenshots: true
  )

  add_git_tag
  push_to_git_remote
end

lane :build_android do
  gradle(
    task: "assembleRelease",
    properties: {
      "android.injected.signing.store.file" => "keystore.jks",
      "android.injected.signing.store.password" => ENV["KEYSTORE_PASSWORD"],
      "android.injected.signing.key.alias" => ENV["KEY_ALIAS"],
      "android.injected.signing.key.password" => ENV["KEY_PASSWORD"]
    }
  )
end

# Appfile
app_identifier "com.example.myapp"
apple_id "apple@example.com"
team_id "ABC123DEF"
```

### GitHub Actions для мобильных приложений

```yaml
# .github/workflows/mobile-ci.yml
name: Mobile CI/CD

on:
  push:
    branches: [main, develop]
    paths-ignore:
      - 'docs/**'
      - '*.md'
  pull_request:
    branches: [main]

env:
  NODE_VERSION: '20'

jobs:
  lint-and-test:
    name: 🧪 Lint & Test
    runs-on: ubuntu-latest

    steps:
      - uses: actions/checkout@v4

      - uses: actions/setup-node@v4
        with:
          node-version: ${{ env.NODE_VERSION }}
          cache: 'npm'

      - name: Install dependencies
        run: npm ci

      - name: TypeScript check
        run: npx tsc --noEmit

      - name: Lint
        run: npm run lint

      - name: Run unit tests
        run: npm test -- --coverage

      - name: Upload coverage
        uses: actions/upload-artifact@v4
        with:
          name: coverage
          path: coverage/

  build-android:
    name: 🤖 Build Android
    needs: lint-and-test
    runs-on: ubuntu-latest
    if: github.event_name != 'pull_request'

    steps:
      - uses: actions/checkout@v4

      - uses: actions/setup-node@v4
        with:
          node-version: ${{ env.NODE_VERSION }}

      - name: Install dependencies
        run: npm ci

      - name: Setup JDK
        uses: actions/setup-java@v4
        with:
          distribution: 'zulu'
          java-version: '17'

      - name: Decode Keystore
        run: |
          echo "${{ secrets.KEYSTORE }}" | base64 --decode > android/app/keystore.jks

      - name: Build Android Release
        run: |
          cd android
          ./gradlew bundleRelease
        env:
          KEYSTORE_PASSWORD: ${{ secrets.KEYSTORE_PASSWORD }}
          KEY_ALIAS: ${{ secrets.KEY_ALIAS }}
          KEY_PASSWORD: ${{ secrets.KEY_PASSWORD }}

      - name: Upload AAB
        uses: actions/upload-artifact@v4
        with:
          name: app-release
          path: android/app/build/outputs/bundle/release/app-release.aab

  build-ios:
    name: 🍎 Build iOS
    needs: lint-and-test
    runs-on: macos-latest
    if: github.event_name != 'pull_request'

    steps:
      - uses: actions/checkout@v4

      - uses: actions/setup-node@v4
        with:
          node-version: ${{ env.NODE_VERSION }}

      - name: Install dependencies
        run: npm ci

      - name: Install CocoaPods
        run: |
          cd ios
          pod install --repo-update

      - name: Setup provisioning profile
        run: |
          mkdir -p ~/Library/MobileDevice/Provisioning\ Profiles
          echo "${{ secrets.IOS_PROVISIONING_PROFILE }}" | base64 --decode > \
            ~/Library/MobileDevice/Provisioning\ Profiles/profile.mobileprovision

      - name: Build iOS
        run: |
          cd ios
          xcodebuild -workspace MyApp.xcworkspace \
            -scheme MyApp \
            -configuration Release \
            -archivePath build/MyApp.xcarchive \
            archive

      - name: Upload IPA
        uses: actions/upload-artifact@v4
        with:
          name: app-ipa
          path: ios/build/MyApp.xcarchive/Products/Applications/*.ipa

  deploy-testflight:
    name: 🚀 Deploy to TestFlight
    needs: build-ios
    runs-on: macos-latest
    environment: staging

    steps:
      - uses: actions/checkout@v4

      - name: Download IPA
        uses: actions/download-artifact@v4
        with:
          name: app-ipa

      - name: Upload to TestFlight
        run: |
          bundle install
          bundle exec fastlane beta
        env:
          APP_STORE_CONNECT_API_KEY: ${{ secrets.APP_STORE_CONNECT_API_KEY }}
```

### React Native + Expo EAS Build

```bash
npm install -g eas-cli
eas login

# eas.json
{
  "cli": {
    "version": ">= 7.0.0"
  },
  "build": {
    "development": {
      "developmentClient": true,
      "distribution": "internal"
    },
    "preview": {
      "distribution": "internal",
      "android": {
        "buildType": "apk"
      },
      "ios": {
        "simulator": true
      }
    },
    "production": {
      "autoIncrement": true,
      "env": {
        "API_URL": "https://api.example.com"
      }
    }
  },
  "submit": {
    "production": {
      "ios": {
        "appleId": "apple@example.com",
        "ascAppId": "123456789"
      },
      "android": {
        "track": "production"
      }
    }
  }
}

# Команды
eas build --platform all --profile production
eas submit --platform ios --profile production
eas submit --platform android --profile production
eas build:list
eas build:view <build-id>
```
COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: CI/CD для мобильных приложений',
            'slug' => 'quiz-mobile-10-cicd',
            'type' => 'quiz',
            'sort_order' => 26,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: CI/CD для мобильных приложений',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое Fastlane?', 'type' => 'single', 'options' => ['Фреймворк', 'Инструмент автоматизации сборок', 'База данных', 'Язык программирования'], 'correct_answer' => 1, 'explanation' => 'Fastlane — инструмент для автоматизации сборок, тестов и релизов мобильных приложений.', 'xp' => 10],
                    ['question' => 'Что такое TestFlight?', 'type' => 'single', 'options' => ['Сервис Google', 'Сервис Apple для бета-тестирования', 'Android CI', 'Эмулятор'], 'correct_answer' => 1, 'explanation' => 'TestFlight — сервис Apple для распространения бета-версий iOS приложений.', 'xp' => 10],
                    ['question' => 'Что такое EAS Build?', 'type' => 'single', 'options' => ['Build система Expo', 'Android билдер', 'iOS билдер', 'CI сервер'], 'correct_answer' => 0, 'explanation' => 'EAS (Expo Application Services) Build — облачная сборка Expo приложений.', 'xp' => 10],
                    ['question' => 'Какой формат сборки для Google Play?', 'type' => 'single', 'options' => ['APK', 'AAB', 'IPA', 'DMG'], 'correct_answer' => 1, 'explanation' => 'AAB (Android App Bundle) — рекомендуемый формат для Google Play с 2021.', 'xp' => 5],
                    ['question' => 'Какой язык используется в Fastfile?', 'type' => 'single', 'options' => ['JavaScript', 'Ruby', 'Python', 'Swift'], 'correct_answer' => 1, 'explanation' => 'Fastlane использует Ruby для конфигурации (Fastfile).', 'xp' => 10],
                    ['question' => 'Что делает Fastlane Increment Build Number?', 'type' => 'single', 'options' => ['Увеличивает версию приложения', 'Увеличивает номер сборки', 'Меняет название', 'Создает тег'], 'correct_answer' => 1, 'explanation' => 'increment_build_number увеличивает build number для App Store.', 'xp' => 10],
                    ['question' => 'Какой macOS раннер используется для iOS сборки в GitHub Actions?', 'type' => 'single', 'options' => ['ubuntu-latest', 'macos-latest', 'windows-latest', 'ios-latest'], 'correct_answer' => 1, 'explanation' => 'macos-latest — единственный раннер с Xcode для iOS сборок.', 'xp' => 10],
                    ['question' => 'Что такое App Center?', 'type' => 'single', 'options' => ['Microsoft сервис для CI/CD мобильных приложений', 'Центр управления Android', 'iOS CI сервис', 'Аналитика'], 'correct_answer' => 0, 'explanation' => 'App Center (Microsoft) — CI/CD, тестирование и аналитика для мобильных приложений.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 11: ПУБЛИКАЦИЯ И МОНЕТИЗАЦИЯ =====================
        [
            'title' => '11.1 Публикация в App Store и Google Play',
            'slug' => 'mobile-11-1-publishing',
            'type' => 'text',
            'sort_order' => 27,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Публикация в App Store и Google Play

### Подготовка к публикации

```bash
# Чек-лист перед релизом
# [ ] Все баги исправлены
# [ ] Тесты проходят
# [ ] Код оптимизирован (нет console.log, нет отладочных флагов)
# [ ] Иконки всех размеров
# [ ] Скриншоты для всех экранов
# [ ] Описание и ключевые слова
# [ ] Политика конфиденциальности
# [ ] URL поддержки
# [ ] Consent for advertising (ATT в iOS 14.5+)
```

### iOS: App Store Connect

```bash
# 1. Создать сертификаты
# В Xcode: Preferences → Accounts → Apple ID → Manage Certificates
# Или через Fastlane:
fastlane match development
fastlane match appstore

# 2. App Store Connect
# - Создать приложение (Bundle ID должен совпадать)
# - Заполнить метаданные
# - Загрузить сборку

# 3. Установить метаданные через Fastlane
# fastlane/metadata/
# ├── en-US/
# │   ├── name.txt          -> My App
# │   ├── subtitle.txt      -> Amazing app subtitle
# │   ├── keywords.txt      -> app, mobile, ios
# │   ├── description.txt   -> Full app description
# │   ├── release_notes.txt -> What's new in this version
# │   ├── privacy_url.txt   -> https://example.com/privacy
# │   ├── support_url.txt   -> https://example.com/support
# │   └── marketing_url.txt -> https://example.com
# └── ru/
#     └── ...

# 4. Загрузка на TestFlight
fastlane beta

# 5. Отправка на ревью
fastlane release

# Требования Apple для публикации:
# - iOS 15.0+ (с 2025 — iOS 17+)
# - Поддержка iPhone и iPad
# - Dark mode опционально
# - Privacy manifest (NSPrivacyCollectedDataTypes)
# - App Tracking Transparency для рекламы
# - Sign in with Apple если есть другой соц. логин
# - Видео-демонстрация для приложений с основным функционалом
```

### Android: Google Play Console

```bash
# 1. Создать keystore для подписи
keytool -genkey -v -keystore myapp.keystore \
  -alias myapp-alias \
  -keyalg RSA -keysize 2048 \
  -validity 10000

# 2. Сборка AAB
cd android
./gradlew bundleRelease

# 3. Google Play Console
# - Создать приложение
# - Заполнить метаданные
# - Загрузить AAB
# - Заполнить рейтинг (опросы)
# - Настроить цены и страны

# 4. Автоматизация через Fastlane
fastlane supply \
  --aab android/app/build/outputs/bundle/release/app-release.aab \
  --track production \
  --metadata_path fastlane/metadata/android

# Требования Google для публикации:
# - Android 6.0+ (API 23)
# - Privacy Policy
# - App Signing by Google Play (рекомендуется)
# - Content Rating
# - Data Safety раздел
# - API 33+ target (с 2024)
```

### App Store Optimization (ASO)

```markdown
# ASO — ключевые факторы ранжирования

## Название (30 символов)
❌ "My Amazing Shopping Application"
✅ "ShopApp: Best Online Store"

## Подзаголовок (30 символов)
"Buy & Sell Used Items Near You"

## Ключевые слова (100 символов)
shop,store,buy,sell,market,deal,discount,sale,fashion

## Описание (первые 3 строки — самые важные!)
Discover amazing deals on ShopApp! Buy and sell items
in your local area with instant messaging and secure
payments. Join millions of happy shoppers today!

## Скриншоты (6.5" и 5.5" дисплеи)
1. Главный экран (с лучшими товарами)
2. Поиск с фильтрами
3. Экран товара с ценой
4. Корзина и оформление
5. Профиль и заказы
6. Чат с продавцом

## Рейтинг и отзывы
- Попросить отзыв через 3+ сессии
- Не блокировать запрос на iOS системного alert
- Отвечать на негативные отзывы в течение 24 часов
```

### Монетизация

```tsx
// RevenueCat — подписки и покупки
npm install react-native-purchases
// или
flutter pub add purchases_flutter

// services/revenuecat.ts
import Purchases from 'react-native-purchases';

class RevenueCatService {
  async configure() {
    await Purchases.configure({
      apiKey: __DEV__
        ? 'public_sdk_key_dev'
        : 'public_sdk_key_prod',
    });
  }

  async getOfferings() {
    const offerings = await Purchases.getOfferings();
    return offerings.current;
  }

  async purchase(packageToBuy: PurchasesPackage) {
    try {
      const { customerInfo } = await Purchases.purchasePackage(packageToBuy);
      return customerInfo.entitlements.active['premium']?.isActive ?? false;
    } catch (error) {
      if ((error as PurchasesError).userCancelled) {
        return false;
      }
      throw error;
    }
  }

  async restorePurchases() {
    try {
      const customerInfo = await Purchases.restorePurchases();
      return customerInfo.entitlements.active['premium']?.isActive ?? false;
    } catch (error) {
      console.error('Restore error:', error);
      return false;
    }
  }

  async checkSubscriptionStatus(): Promise<boolean> {
    const customerInfo = await Purchases.getCustomerInfo();
    return customerInfo.entitlements.active['premium']?.isActive ?? false;
  }
}

export const revenueCatService = new RevenueCatService();
```
COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: Публикация и монетизация',
            'slug' => 'quiz-mobile-11-publishing',
            'type' => 'quiz',
            'sort_order' => 28,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Публикация и монетизация',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой формат сборки для App Store?', 'type' => 'single', 'options' => ['APK', 'AAB', 'IPA', 'DMG'], 'correct_answer' => 2, 'explanation' => 'IPA — формат сборки iOS приложений для App Store.', 'xp' => 5],
                    ['question' => 'Что такое App Store Connect?', 'type' => 'single', 'options' => ['IDE Apple', 'Платформа управления приложениями Apple', 'Симулятор', 'Мониторинг'], 'correct_answer' => 1, 'explanation' => 'App Store Connect — платформа для управления приложениями в App Store.', 'xp' => 10],
                    ['question' => 'Что такое RevenueCat?', 'type' => 'single', 'options' => ['Аналитика', 'Сервис для управления подписками', 'База данных', 'CI сервис'], 'correct_answer' => 1, 'explanation' => 'RevenueCat — сервис для управления подписками и IAP в мобильных приложениях.', 'xp' => 10],
                    ['question' => 'Что такое ASO?', 'type' => 'single', 'options' => ['Оптимизация приложений в магазинах', 'Язык программирования', 'Тип анимации', 'Сборщик приложений'], 'correct_answer' => 0, 'explanation' => 'ASO (App Store Optimization) — оптимизация метаданных для ранжирования в сторах.', 'xp' => 10],
                    ['question' => 'Что такое TestFlight?', 'type' => 'single', 'options' => ['CI сервис', 'Бета-тестирование iOS приложений', 'Сборщик', 'Аналитика'], 'correct_answer' => 1, 'explanation' => 'TestFlight — сервис Apple для бета-тестирования через приглашения.', 'xp' => 10],
                    ['question' => 'Какой максимальный размер названия приложения в App Store?', 'type' => 'single', 'options' => ['20 символов', '30 символов', '50 символов', '100 символов'], 'correct_answer' => 1, 'explanation' => 'Название приложения в App Store — 30 символов.', 'xp' => 10],
                    ['question' => 'Что такое Google Play App Signing?', 'type' => 'single', 'options' => ['Подпись приложения Google', 'Сертификат разработчика', 'Система рекомендаций', 'Аналитика'], 'correct_answer' => 0, 'explanation' => 'Google Play App Signing — управление ключами подписи приложений Google.', 'xp' => 15],
                    ['question' => 'Что такое ATT в iOS?', 'type' => 'single', 'options' => ['App Tracking Transparency', 'Apple Test Tool', 'Auto Tracking System', 'App Transfer Tool'], 'correct_answer' => 0, 'explanation' => 'ATT — App Tracking Transparency, запрос на отслеживание в iOS 14.5+.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 12: ФИНАЛЬНЫЙ ПРОЕКТ =====================
        [
            'title' => '12.1 Финальный проект: Full-stack мобильное приложение — проектирование',
            'slug' => 'mobile-12-1-final-project-design',
            'type' => 'text',
            'sort_order' => 29,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Финальный проект: Full-stack мобильное приложение — проектирование

### Спецификация проекта

Создаём **e-commerce мобильное приложение** с полным бэкендом, авторизацией, корзиной, платежами и админ-панелью.

### Tech Stack

```
Frontend (Mobile):
- React Native + Expo (TypeScript)
- React Navigation (Stack + Tab)
- Redux Toolkit (state management)
- React Native Reanimated (анимации)

Backend:
- Node.js + Express/Nest.js
- PostgreSQL + Prisma ORM
- Redis (кэш/сессии)
- Stripe (платежи)

Cloud:
- Firebase Auth
- AWS S3 (изображения)
- Docker + Kubernetes
- GitHub Actions (CI/CD)
```

### Архитектура

```
┌─────────────────────────────────────────────────────────┐
│ Mobile App (React Native / Expo)                        │
│ ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐    │
│ │ Auth     │ │ Products │ │ Cart     │ │ Orders   │    │
│ │ Screen   │ │ Screen   │ │ Screen   │ │ Screen   │    │
│ └──────────┘ └──────────┘ └──────────┘ └──────────┘    │
│ ┌──────────┐ ┌──────────┐ ┌──────────┐                  │
│ │ Profile  │ │ Favorites│ │ Settings │                  │
│ └──────────┘ └──────────┘ └──────────┘                  │
│                        │                                │
│              ┌─────────▼─────────┐                      │
│              │  API Layer         │                      │
│              │  Axios / Apollo   │                      │
│              └─────────┬─────────┘                      │
└────────────────────────┼────────────────────────────────┘
                         │ HTTPS
┌────────────────────────▼────────────────────────────────┐
│ Backend (Node.js)                                       │
│ ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐            │
│ │ Auth   │ │ Product│ │ Order  │ │Payment│            │
│ │ Module │ │ Module │ │ Module │ │Module │            │
│ └────────┘ └────────┘ └────────┘ └────────┘            │
│ ┌────────┐ ┌────────┐ ┌────────┐                        │
│ │Upload  │ │Search  │ │Notification                    │
│ └────────┘ └────────┘ └────────┘                        │
│                        │                                │
│              ┌─────────▼─────────┐                      │
│              │  Prisma ORM       │                      │
│              └─────────┬─────────┘                      │
└────────────────────────┼────────────────────────────────┘
                         │
┌────────────────────────▼────────────────────────────────┐
│ PostgreSQL + Redis                                      │
└─────────────────────────────────────────────────────────┘
```

### База данных (Prisma Schema)

```prisma
// prisma/schema.prisma
datasource db {
  provider = "postgresql"
  url      = env("DATABASE_URL")
}

generator client {
  provider = "prisma-client-js"
}

model User {
  id        String   @id @default(cuid())
  email     String   @unique
  name      String
  password  String
  role      Role     @default(USER)
  avatar    String?
  phone     String?
  createdAt DateTime @default(now())
  updatedAt DateTime @updatedAt

  products  Product[]
  orders    Order[]
  reviews   Review[]
  cart      Cart?
}

enum Role {
  USER
  ADMIN
}

model Product {
  id          String   @id @default(cuid())
  name        String
  description String
  price       Float
  compareAt   Float?
  images      String[]
  category    String
  brand       String?
  stock       Int      @default(0)
  rating      Float    @default(0)
  reviewsCount Int     @default(0)
  featured    Boolean  @default(false)
  isActive    Boolean  @default(true)
  createdAt   DateTime @default(now())
  updatedAt   DateTime @updatedAt

  userId  String
  user    User    @relation(fields: [userId], references: [id])
  reviews Review[]
  cartItems CartItem[]
  orderItems OrderItem[]
}

model Cart {
  id        String   @id @default(cuid())
  userId    String   @unique
  user      User     @relation(fields: [userId], references: [id])
  items     CartItem[]
  createdAt DateTime @default(now())
  updatedAt DateTime @updatedAt
}

model CartItem {
  id        String  @id @default(cuid())
  cartId    String
  cart      Cart    @relation(fields: [cartId], references: [id], onDelete: Cascade)
  productId String
  product   Product @relation(fields: [productId], references: [id])
  quantity  Int     @default(1)
}

model Order {
  id          String       @id @default(cuid())
  userId      String
  user        User         @relation(fields: [userId], references: [id])
  items       OrderItem[]
  total       Float
  status      OrderStatus  @default(PENDING)
  paymentId   String?
  address     Json
  createdAt   DateTime     @default(now())
  updatedAt   DateTime     @updatedAt
}

enum OrderStatus {
  PENDING
  CONFIRMED
  PROCESSING
  SHIPPED
  DELIVERED
  CANCELLED
}

model OrderItem {
  id        String  @id @default(cuid())
  orderId   String
  order     Order   @relation(fields: [orderId], references: [id], onDelete: Cascade)
  productId String
  product   Product @relation(fields: [productId], references: [id])
  quantity  Int
  price     Float
}

model Review {
  id        String   @id @default(cuid())
  rating    Int
  comment   String?
  userId    String
  user      User     @relation(fields: [userId], references: [id])
  productId String
  product   Product  @relation(fields: [productId], references: [id])
  createdAt DateTime @default(now())
}
```

### API Endpoints

```markdown
# Auth
POST   /api/auth/register
POST   /api/auth/login
POST   /api/auth/refresh
GET    /api/auth/me
PUT    /api/auth/profile

# Products
GET    /api/products?page=1&limit=20&category=phones&search=iphone&sort=price_asc
GET    /api/products/:id
POST   /api/products           [ADMIN]
PUT    /api/products/:id        [ADMIN]
DELETE /api/products/:id        [ADMIN]

# Cart
GET    /api/cart
POST   /api/cart/items
PUT    /api/cart/items/:id
DELETE /api/cart/items/:id
DELETE /api/cart

# Orders
GET    /api/orders
GET    /api/orders/:id
POST   /api/orders
PUT    /api/orders/:id/status  [ADMIN]

# Payments
POST   /api/payments/create-intent
POST   /api/payments/webhook   [Stripe webhook]

# Uploads
POST   /api/uploads            [S3 presigned URL]
```

### Структура проекта

```
ecommerce-app/
├── mobile/                    # React Native + Expo
│   ├── app/                   # Expo Router
│   ├── src/
│   │   ├── components/        # UI компоненты
│   │   ├── screens/           # Экраны
│   │   ├── navigation/        # Навигация
│   │   ├── store/             # Redux
│   │   ├── services/          # API, Firebase
│   │   ├── hooks/             # Кастомные хуки
│   │   ├── utils/             # Утилиты
│   │   └── types/             # TypeScript типы
│   ├── assets/
│   └── app.json
├── backend/                   # Node.js API
│   ├── src/
│   │   ├── modules/           # Auth, Product, Cart...
│   │   ├── common/            # Middleware, guards
│   │   ├── config/            # ENV, database
│   │   └── main.ts
│   ├── prisma/                # Schema + migrations
│   └── package.json
├── infra/                     # Docker + K8s
│   ├── docker-compose.yml
│   └── k8s/
└── .github/
    └── workflows/
        └── ci-cd.yml
```
COURSE_DATA,
        ],
        [
            'title' => '12.2 Реализация бэкенда (Node.js + Prisma + Stripe)',
            'slug' => 'mobile-12-2-backend-implementation',
            'type' => 'text',
            'sort_order' => 30,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Реализация бэкенда (Node.js + Prisma + Stripe)

### Nest.js Backend

```typescript
// src/main.ts
import { NestFactory } from '@nestjs/core';
import { AppModule } from './app.module';
import { ValidationPipe } from '@nestjs/common';
import { DocumentBuilder, SwaggerModule } from '@nestjs/swagger';

async function bootstrap() {
  const app = await NestFactory.create(AppModule);

  app.enableCors({
    origin: ['*'],
    methods: ['GET', 'POST', 'PUT', 'DELETE', 'PATCH'],
    credentials: true,
  });

  app.useGlobalPipes(new ValidationPipe({
    whitelist: true,
    forbidNonWhitelisted: true,
    transform: true,
  }));

  const config = new DocumentBuilder()
    .setTitle('E-Commerce API')
    .setVersion('1.0')
    .addBearerAuth()
    .build();

  const document = SwaggerModule.createDocument(app, config);
  SwaggerModule.setup('api/docs', app, document);

  await app.listen(process.env.PORT || 3000);
}
bootstrap();
```

### Docker Compose для бэкенда

```yaml
# docker-compose.yml
version: '3.9'

services:
  api:
    build:
      context: ./backend
      dockerfile: Dockerfile
    ports:
      - '3000:3000'
    environment:
      - DATABASE_URL=postgresql://user:password@postgres:5432/ecommerce
      - REDIS_URL=redis://redis:6379
      - STRIPE_SECRET_KEY=${STRIPE_SECRET_KEY}
      - JWT_SECRET=${JWT_SECRET}
    depends_on:
      postgres:
        condition: service_healthy
      redis:
        condition: service_started
    volumes:
      - ./backend/uploads:/app/uploads

  postgres:
    image: postgres:16-alpine
    environment:
      POSTGRES_DB: ecommerce
      POSTGRES_USER: user
      POSTGRES_PASSWORD: password
    ports:
      - '5432:5432'
    volumes:
      - postgres_data:/var/lib/postgresql/data
    healthcheck:
      test: ['CMD-SHELL', 'pg_isready -U user -d ecommerce']
      interval: 10s
      timeout: 5s
      retries: 5

  redis:
    image: redis:7-alpine
    ports:
      - '6379:6379'
    volumes:
      - redis_data:/data

volumes:
  postgres_data:
  redis_data:
```

### GitHub Actions для финального проекта

```yaml
# .github/workflows/deploy.yml
name: Deploy E-Commerce App

on:
  push:
    branches: [main]
  workflow_dispatch:
    inputs:
      environment:
        description: 'Deploy environment'
        type: choice
        options: [staging, production]
        default: staging

jobs:
  test-mobile:
    name: 📱 Test Mobile App
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - uses: actions/setup-node@v4
        with:
          node-version: '20'
          cache: 'npm'
          cache-dependency-path: mobile/package-lock.json

      - name: Install & Test
        working-directory: ./mobile
        run: |
          npm ci
          npm run lint
          npm test -- --coverage

  test-backend:
    name: ⚙️ Test Backend
    runs-on: ubuntu-latest
    services:
      postgres:
        image: postgres:16-alpine
        env:
          POSTGRES_DB: ecommerce_test
          POSTGRES_USER: test
          POSTGRES_PASSWORD: test
        ports:
          - 5432:5432
        options: >-
          --health-cmd pg_isready
          --health-interval 10s
          --health-timeout 5s
          --health-retries 5

    steps:
      - uses: actions/checkout@v4
      - uses: actions/setup-node@v4
        with:
          node-version: '20'
          cache: 'npm'
          cache-dependency-path: backend/package-lock.json

      - name: Install & Test
        working-directory: ./backend
        run: |
          npm ci
          npx prisma generate
          npx prisma migrate deploy
          npm test
        env:
          DATABASE_URL: postgresql://test:test@localhost:5432/ecommerce_test
          JWT_SECRET: test-secret
```
COURSE_DATA,
        ],
        [
            'title' => '12.3 Финальный деплой и презентация проекта',
            'slug' => 'mobile-12-3-final-deploy',
            'type' => 'text',
            'sort_order' => 31,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Финальный деплой и презентация проекта

### Деплой бэкенда

```bash
# AWS ECS (Elastic Container Service)
# 1. Собрать Docker образ
docker build -t ecommerce-api ./backend
docker tag ecommerce-api:latest account.dkr.ecr.us-east-1.amazonaws.com/ecommerce-api:latest
docker push account.dkr.ecr.us-east-1.amazonaws.com/ecommerce-api:latest

# 2. Развернуть в ECS Fargate
aws ecs update-service --cluster ecommerce --service api --force-new-deployment

# Vercel (для serverless)
vercel --prod

# Railway (простейший вариант)
railway up
```

### Деплой мобильного приложения

```bash
# 1. Сборка через EAS
eas build --platform all --profile production

# 2. Отправка в App Store
eas submit --platform ios

# 3. Отправка в Google Play
eas submit --platform android

# 4. Мониторинг
# Sentry: crashes
# Amplitude/PostHog: analytics
# Firebase Performance: performance
```

### Чек-лист финального проекта

```markdown
## ✅ Mobile App Checklist

### Auth
- [ ] Регистрация (email + Google + Apple)
- [ ] Вход с JWT токеном
- [ ] Восстановление пароля
- [ ] Профиль пользователя с аватаром

### Products
- [ ] Список товаров с пагинацией
- [ ] Поиск с дебаунсом
- [ ] Фильтры (категория, цена, рейтинг)
- [ ] Детальная карточка товара
- [ ] Избранное (favorites)

### Cart
- [ ] Добавление/удаление
- [ ] Изменение количества
- [ ] Подсчёт суммы
- [ ] Хранение в AsyncStorage/Redux Persist
- [ ] Синхронизация с сервером после логина

### Orders
- [ ] Оформление заказа с адресом
- [ ] Оплата через Stripe
- [ ] Статусы заказа
- [ ] История заказов
- [ ] Повтор заказа

### UI/UX
- [ ] Material You / HIG
- [ ] Тёмная тема
- [ ] Анимации (FadeIn, SlideIn, Bounce)
- [ ] Pull-to-refresh
- [ ] Skeleton loading
- [ ] Error states + Retry
- [ ] Empty states
- [ ] Network status (offline indicator)

### Performance
- [ ] FlatList/FlashList виртуализация
- [ ] Image caching (FastImage)
- [ ] Lazy loading (React.lazy/Suspense)
- [ ] Bundle size optimization
- [ ] Memory leak testing

### Тестирование
- [ ] Unit тесты (Jest)
- [ ] Component тесты (Testing Library)
- [ ] E2E тесты (Detox)

### CI/CD
- [ ] GitHub Actions workflow
- [ ] Fastlane для сборок
- [ ] Автодеплой в TestFlight
- [ ] Code signing automation
```

### Презентация проекта

```markdown
## Питч для портфолио

### Проблема
Сложно найти качественные товары по хорошим ценам
с удобной доставкой и безопасной оплатой.

### Решение
E-Commerce App — полноценное мобильное приложение
с AI-рекомендациями, push-уведомлениями, безопасными
платежами и верифицированными продавцами.

### Технологии
- React Native + Expo (TypeScript)
- Nest.js + Prisma + PostgreSQL
- Stripe Payments
- Firebase Auth + Push
- Docker + AWS ECS
- GitHub Actions CI/CD

### Ключевые метрики
- 20+ экранов
- 50+ компонентов
- 100% покрытие критического кода тестами
- Time to Interactive < 2s
- Bundle size < 25MB (IPA/AAB)

### Результат
Готовое к публикации приложение с полным бэкендом,
CI/CD пайплайном и документацией. Можно показывать
на собеседовании как реальный коммерческий проект.

### Стек и зарплаты
| Позиция | Зарплата (СНГ) | Зарплата (Remote) |
|---------|----------------|-------------------|
| React Native Dev | $2000-5000 | $3000-8000 |
| Flutter Dev | $2500-6000 | $3500-9000 |
| iOS Developer | $3000-7000 | $5000-12000 |
| Android Developer | $2500-6000 | $4000-10000 |
| Full-Stack Mobile | $3000-8000 | $5000-15000 |
```

### Поздравляю! 🎉

Вы прошли полный курс мобильной разработки! Теперь вы умеете:

- **React Native** — создавать production-ready приложения с навигацией, state management, анимациями
- **Flutter** — разрабатывать кроссплатформенные приложения с BLoC/Riverpod, Platform Channels
- **iOS (Swift)** — создавать нативные приложения со SwiftUI, Core Data, Push-уведомлениями
- **Android (Kotlin)** — разрабатывать на Jetpack Compose с Room, WorkManager, Firebase
- **API** — интегрировать REST, GraphQL, WebSocket; реализовывать Offline First
- **Firebase** — Auth, Firestore, Storage, Cloud Functions, Push
- **CI/CD** — Fastlane, GitHub Actions, EAS Build, TestFlight
- **Публикация** — App Store, Google Play, ASO, RevenueCat монетизация

**Что дальше?**
1. Возьмите финальный проект и доработайте его под своё портфолио
2. Выберите специализацию (RN, Flutter, iOS, Android) и углубитесь
3. Начните фрилансить или искать работу — Middle/Senior разработчиком
4. Продолжайте учиться: SwiftUI + Combine, Kotlin Multiplatform, ARKit, ML Kit
COURSE_DATA,
        ],
        [
            'title' => '📝 Финальный тест: Mobile PRO',
            'slug' => 'quiz-mobile-final',
            'type' => 'quiz',
            'sort_order' => 32,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Финальный тест: Mobile PRO',
                'passing_score' => 80,
                'questions' => [
                    ['question' => 'Какой фреймворк использует собственный рендеринг (Skia/Impeller)?', 'type' => 'single', 'options' => ['React Native', 'Flutter', 'SwiftUI', 'Jetpack Compose'], 'correct_answer' => 1, 'explanation' => 'Flutter использует собственный движок рендеринга Skia/Impeller, не полагаясь на нативные компоненты.', 'xp' => 10],
                    ['question' => 'Какой паттерн рекомендуется для мобильных приложений?', 'type' => 'single', 'options' => ['MVC', 'MVP', 'MVVM', 'VIPER'], 'correct_answer' => 2, 'explanation' => 'MVVM — Model-View-ViewModel — рекомендуемый паттерн для мобильных приложений.', 'xp' => 10],
                    ['question' => 'Что такое Fastlane?', 'type' => 'single', 'options' => ['UI библиотека', 'Инструмент автоматизации сборок', 'База данных', 'Фреймворк'], 'correct_answer' => 1, 'explanation' => 'Fastlane автоматизирует сборку, тестирование и релиз мобильных приложений.', 'xp' => 10],
                    ['question' => 'Какой тип базы данных у Firebase Firestore?', 'type' => 'single', 'options' => ['SQL', 'NoSQL документная', 'Key-Value', 'Графовая'], 'correct_answer' => 1, 'explanation' => 'Firestore — NoSQL документная база данных.', 'xp' => 10],
                    ['question' => 'Что такое RevenueCat?', 'type' => 'single', 'options' => ['Платёжный шлюз', 'Управление подписками', 'CI сервис', 'Аналитика'], 'correct_answer' => 1, 'explanation' => 'RevenueCat — сервис для управления подписками и IAP в мобильных приложениях на iOS и Android.', 'xp' => 15],
                    ['question' => 'Какой компонент React Native используется для виртуализации списков?', 'type' => 'single', 'options' => ['ScrollView', 'FlatList', 'ListView', 'Map'], 'correct_answer' => 1, 'explanation' => 'FlatList — виртуализированный компонент для эффективного рендеринга списков.', 'xp' => 10],
                    ['question' => 'Что такое App Tracking Transparency (ATT)?', 'type' => 'single', 'options' => ['Система аналитики', 'Запрос на отслеживание в iOS', 'Инструмент дебаггинга', 'Сборщик приложений'], 'correct_answer' => 1, 'explanation' => 'ATT — запрос разрешения на отслеживание пользователя в iOS 14.5+.', 'xp' => 15],
                    ['question' => 'Какой формат сборки для Google Play с 2021 года?', 'type' => 'single', 'options' => ['APK', 'AAB', 'IPA', 'XCFramework'], 'correct_answer' => 1, 'explanation' => 'AAB (Android App Bundle) — обязательный формат для Google Play с августа 2021.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
    ],
];
