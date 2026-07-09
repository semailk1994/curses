<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 4,
        'title' => 'Git: От нуля до Git-Master',
        'slug' => 'git-ot-nulya-do-master',
        'description' => 'Полный курс по Git: от установки и базовых команд до продвинутых техник — rebase, cherry-pick, bisect, hooks, работа с удалёнными репозиториями, разрешение конфликтов и профессиональные Git-workflow.',
        'level' => 'beginner',
        'language' => 'ru',
        'price' => '0.00',
        'subscription_required' => true,
        'featured' => true,
        'featured_image' => '/curses/git.png',
        'status' => 'published',
        'requirements' => [
            'Базовые навыки работы с командной строкой (терминал)',
            'Текстовый редактор или IDE (VS Code, PhpStorm)',
            'Компьютер с Windows, macOS или Linux',
        ],
        'what_you_will_learn' => [
            'Устанавливать и настраивать Git на любой ОС',
            'Создавать репозитории, делать коммиты и отслеживать изменения',
            'Работать с ветками: создавать, переключаться, сливать, перебазировать',
            'Выполнять операции с удалёнными репозиториями (push, pull, fetch)',
            'Разрешать конфликтов слияния',
            'Использовать продвинутые инструменты: stash, reset, revert, reflog, bisect',
            'Настраивать Git-хуки для автоматизации',
            'Применять профессиональные Git-workflow (Gitflow, Trunk-based)',
            'Работать с GitHub/GitLab: Pull Request, Code Review, Issues',
            'Понимать внутреннее устройство Git (объекты, ссылки, packfiles)',
        ],
        'target_audience' => [
            'Начинающие разработчики, которые хотят освоить Git с нуля',
            'Студенты IT-специальностей',
            'Разработчики, перешедшие с других VCS (SVN, Mercurial)',
            'DevOps-инженеры и системные администраторы',
            'Любой, кто работает с кодом в команде',
        ],
        'published_at' => now(),
    ],

    'lessons' => [
        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 1: ЗНАКОМСТВО С GIT
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '1.1 Что такое Git и зачем он нужен',
            'slug' => 'git-m1-l1',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Что такое Git и зачем он нужен

## Теоретическая часть

**Git** — это распределённая система контроля версий (Distributed Version Control System, DVCS), созданная Линусом Торвальдсом в 2005 году для разработки ядра Linux. Сегодня Git является де-факто стандартом контроля версий в мире программирования.

### Зачем нужен контроль версий?

Представьте, что вы пишете код без системы контроля версий:

- **Безопасность**: один неосторожный `rm -rf` — и недели работы потеряны
- **История**: невозможно вспомнить, что было изменено три месяца назад
- **Команда**: пять разработчиков пишут в один файл — неизбежный хаос
- **Эксперименты**:害怕 изменить рабочий код, потому что откатить будет нечего

Git решает все эти проблемы.

### Терминология

| Термин | Описание |
|--------|----------|
| **Репозиторий (repo)** | Каталог с папкой `.git`, хранящей всю историю проекта |
| **Working Tree** | Рабочая директория — файлы, которые вы видите и редактируете |
| **Staging Area (Index)** | Промежуточная область, где формируется следующий коммит |
| **Commit** | Снимок состояния проекта в определённый момент времени |
| **Branch** | Указатель на коммит, представляющий линию разработки |
| **HEAD** | Указатель на текущий коммит (обычно на ветку) |

### Как Git отличается от других VCS

**Централизованные системы (SVN, CVS):**
```
Разработчик A ──┐
Разработчик B ──┼──► Сервер (единственное хранилище)
Разработчик C ──┘
```

**Распределённая система (Git):**
```
Разработчик A: [полная копия истории] ◄──► Сервер
Разработчик B: [полная копия истории] ◄──► Сервер
Разработчик C: [полная копия истории] ◄──► Сервер
```

Каждый разработчик имеет **полную копию** репозитория со всей историей. Это значит:
- Работа не прекращается при потере связи с сервером
- Коммиты происходят мгновенно (локально)
- Можно создавать ветки и экспериментировать без влияния на других

### Ключевые преимущества Git

1. **Скорость**: все операции локальны (коммит, ветки, слияние)
2. **Целостность**: каждому объекту присваивается SHA-1 хеш (40-символьная строка)
3. **Распределённость**: полная история на каждом компьютере
4. **Неизменяемость**: однажды созданный коммит невозможно изменить
5. **Поддержка нелинейного развития**: ветки, слияние, перебазирование

### Временная шкала Git

- **1969** — ARPANET, первая компьютерная сеть
- **1972** — RCS ( Revision Control System)
- **1986** — CVS (Concurrent Versions System)
- **1994** — SVN (Subversion)
- **2000** — Perforce, ClearCase (коммерческие)
- **2005** — Git создан Линусом Торвальдсом
- **2008** — GitHub запущен
- **2011** — GitLab запущен
- **2020** — Git используется 93% разработчиков (Stack Overflow Survey)

## Практические задания

1. Откройте терминал и выполните `git --version` — если Git установлен, вы увидите версию
2. Посетите https://git-scm.com/ и прочитайте раздел "About" — что нового вы узнали?
3. Подумайте: в каких ситуациях вам бы пригодился Git? Запишите 3 примера из вашего опыта

## Резюме

Git — это распределённая система контроля версий, созданная для масштабных проектов. Она хранит полную копию истории на каждом компьютере, обеспечивает скорость, целостность данных и поддержку нелинейной разработки через ветки. Git — стандарт индустрии, и его знание обязательно для любого разработчика.
CONTENT
        ],

        [
            'title' => '1.2 Установка и первичная настройка Git',
            'slug' => 'git-m1-l2',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Установка и первичная настройка Git

## Теоретическая часть

### Установка на Windows

1. Скачайте Git с https://git-scm.com/download/win
2. Запустите установщик
3. Рекомендуемые настройки:
   - **Adjusting your PATH**: "Git from the command line and also from 3rd-party software"
   - **Line endings**: "Checkout Windows-style, commit Unix-style" (рекомендуется)
   - **Terminal emulator**: "Use MinTTY"
   - **Default branch name**: main

После установки откройте **Git Bash** (или PowerShell) и проверьте:
```bash
git --version
# git version 2.45.0
```

### Установка на macOS

**Через Homebrew (рекомендуется):**
```bash
brew install git
```

**Через Xcode Command Line Tools:**
```bash
xcode-select --install
```

Проверка:
```bash
git --version
```

### Установка на Linux

**Debian/Ubuntu:**
```bash
sudo apt update
sudo apt install git
```

**Fedora:**
```bash
sudo dnf install git
```

**Arch Linux:**
```bash
sudo pacman -S git
```

### Первичная настройка

После установки необходимо настроить имя и email — они будут прикреплены к каждому вашему коммиту.

```bash
# Глобальные настройки (для всех проектов)
git config --global user.name "Ваше Имя"
git config --global user.email "your@email.com"

# Проверка настроек
git config --list
```

**Важно:** Используйте тот же email, что и на GitHub/GitLab. Иначе коммиты не будут привязаны к вашему профилю.

### Полезные настройки

```bash
# Установить основной редактор
git config --global core.editor "code --wait"    # VS Code
git config --global core.editor "vim"            # Vim
git config --global core.editor "nano"           # Nano

# Настройка поведения pull (рекомендуется)
git config --global pull.rebase true

# Автоматическое отслеживание веток
git config --global push.autoSetupRemote true

# Цветной вывод
git config --global color.ui auto

# Краткий формат логов
git config --global alias.lg "log --oneline --graph --all --decorate"

# Показывать статистику при слиянии
git config --global merge.stat true
```

### Структура .gitconfig

Файл `~/.gitconfig` (или `%USERPROFILE%\.gitconfig` на Windows):
```ini
[user]
    name = Your Name
    email = your@email.com
[core]
    editor = code --wait
    autocrlf = input
[pull]
    rebase = true
[push]
    autoSetupRemote = true
[color]
    ui = auto
[alias]
    lg = log --oneline --graph --all --decorate
    st = status -sb
    co = checkout
    br = branch
    cm = commit -m
```

### Проверка установки

```bash
# Версия Git
git --version

# Текущие настройки
git config --list

# Где лежит глобальный конфиг
git config --global --list --show-origin
```

## Практические задания

1. Установите Git (если ещё не установлен)
2. Настройте `user.name` и `user.email`
3. Установите VS Code как редактор по умолчанию
4. Добавьте алиас `lg` для красивого вывода логов
5. Выполните `git config --list` и убедитесь, что все настройки применены

## Резюме

Установка Git занимает пару минут. Обязательна настройка `user.name` и `user.email` — без них коммиты будут анонимными. Рекомендуется сразу настроить pull.rebase, color.ui и удобные алиасы для повышения продуктивности.
CONTENT
        ],

        [
            'title' => '1.3 Создание репозитория и первый коммит',
            'slug' => 'git-m1-l3',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Создание репозитория и первый коммит

## Теоретическая часть

### Два способа получить репозиторий

**1. Инициализация нового репозитория:**
```bash
mkdir my-project
cd my-project
git init
# Initialized empty Git repository in /home/user/my-project/.git/
```

После `git init` появляется скрытая папка `.git/` — это и есть «мозг» Git. В ней хранится вся информация о репозитории.

**2. Клонирование существующего:**
```bash
git clone https://github.com/user/repo.git
git clone https://github.com/user/repo.git my-local-name
git clone --depth 1 https://github.com/user/repo.git   # Только последний коммит
```

### Три области Git

```
┌─────────────┐    git add     ┌──────────────┐   git commit   ┌──────────────┐
│ Working Tree │ ────────────► │ Staging Area  │ ────────────► │  Repository  │
│  (файлы)     │  ← checkout   │  (index)      │               │  (.git/)     │
└─────────────┘                └──────────────┘               └──────────────┘
```

1. **Working Tree** — ваши файлы на диске. Вы редактируете их как обычно.
2. **Staging Area** — промежуточная область. Здесь вы «собираете» будущий коммит.
3. **Repository** — хранилище коммитов (в `.git/`).

### Цикл работы с Git

```bash
# 1. Создайте/отредактируйте файл
echo "Hello Git" > README.md

# 2. Посмотрите статус
git status
# Untracked files: README.md

# 3. Добавьте в staging area
git add README.md
# или всё сразу:
git add .

# 4. Проверьте, что в staging area
git status
# Changes to be committed: new file: README.md

# 5. Сделайте коммит
git commit -m "Initial commit: add README"

# 6. Проверьте историю
git log --oneline
# a1b2c3d Initial commit: add README
```

### Что такое коммит?

Коммит — это **снимок** всех файлов в staging area в определённый момент. Каждый коммит содержит:
- **Уникальный SHA-1 хеш** (40 символов, например `a1b2c3d4e5f6...`)
- **Ссылку на родительский коммит** (кроме первого)
- **Автора и дату**
- **Сообщение (message)**
- **Снимок всех файлов**

```
a1b2c3d ──► b2c3d4e ──► c3d4e5f ──► d4e5f6g (HEAD -> main)
```

### Хорошие коммит-сообщения

**Плохо:**
```
fix
update
asdfgh
```

**Хорошо:**
```
feat: add user authentication module
fix: resolve null pointer in PaymentService
docs: update API documentation for /users endpoint
refactor: extract validation logic into separate class
```

**Формат Conventional Commits:**
```
<тип>: <описание>

[необязательное тело]

[необязательный.footer]
```

Типы: `feat`, `fix`, `docs`, `style`, `refactor`, `test`, `chore`, `perf`, `ci`, `build`

### Полезные команды

```bash
# Посмотреть статус
git status

# Посмотреть differences (до staging)
git diff

# Посмотреть differences (staged)
git diff --staged

# Добавить конкретный файл
git add filename.txt

# Добавить все изменения
git add .

# Добавить все изменённые и удалённые файлы
git add -A

# Коммит с сообщением
git commit -m "message"

# Коммит с подробным описанием
git commit -m "title" -m "description body"

# Коммит всех изменённых файлов (без git add)
git commit -am "message"

# Посмотреть историю
git log
git log --oneline
git log --oneline --graph --all
```

## Пример кода

```bash
# Полный пример создания проекта
mkdir my-webapp && cd my-webapp
git init

# Создаём файлы
echo "# My Web App" > README.md
echo "node_modules/" > .gitignore

# Проверяем статус
git status

# Добавляем и коммитим
git add .
git commit -m "feat: initialize project with README and gitignore"

# Создаём структуру
mkdir src
echo 'console.log("Hello");' > src/index.js

git add .
git commit -m "feat: add entry point"

# Смотрим историю
git log --oneline
# b2c3d4e feat: add entry point
# a1b2c3d feat: initialize project with README and gitignore
```

## Практические задания

1. Создайте новый репозиторий: `mkdir git-practice && cd git-practice && git init`
2. Создайте файл `hello.txt` с текстом "Hello Git"
3. Выполните `git status` — что видите?
4. Добавьте файл в staging: `git add hello.txt`
5. Сделайте коммит: `git commit -m "first commit"`
6. Посмотрите историю: `git log --oneline`
7. Измените файл, добавьте и сделайте ещё один коммит
8. Посмотрите разницу между коммитами: `git diff`

## Резюме

Git работает через три области: Working Tree → Staging Area → Repository. `git init` создаёт новый репозиторий, `git add` добавляет файлы в staging, `git commit` фиксирует снимок. Хорошие коммит-сообщения описывают **что** изменилось и **зачем**. История коммитов — ваша «машина времени».
CONTENT
        ],

        [
            'title' => '1.4 Просмотр истории: log, diff, show',
            'slug' => 'git-m1-l4',
            'type' => 'text',
            'sort_order' => 3,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Просмотр истории: log, diff, show

## Теоретическая часть

### git log — журнал коммитов

`git log` — основной инструмент для просмотра истории.

**Базовый вывод:**
```bash
git log
# commit a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0
# Author: Your Name <your@email.com>
# Date:   Mon Jan 15 14:30:00 2024 +0300
#
#     feat: add user authentication
```

**Сжатый формат (самый популярный):**
```bash
git log --oneline
# d4e5f6g feat: add payment processing
# c3d4e5f fix: resolve login bug
# b2c3d4e feat: add user model
# a1b2c3d Initial commit
```

**С графом веток:**
```bash
git log --oneline --graph --all --decorate
# * f7g8h9i (HEAD -> main) Merge branch 'feature'
# |\
# | * e6f7g8h feat: add notifications
# | * d5e6f7g feat: add user settings
# |/
# * c4d5e6f feat: add user profile
# * b3c4d5e feat: add authentication
# * a2b3c4d Initial commit
```

**Фильтрация:**
```bash
# Последние 5 коммитов
git log -5

# Коммиты за последние 2 недели
git log --since="2 weeks ago"

# Коммиты конкретного автора
git log --author="John"

# Коммиты, затронувшие конкретный файл
git log -- src/auth.js

# Коммиты с ключевым словом в сообщении
git log --grep="fix"

# Разница между коммитами
git log a1b2c3d..d4e5f6g

# Статистика изменений
git log --stat

# Подробности с diff
git log -p
```

### git diff — сравнение изменений

`git diff` показывает, **что именно** изменилось.

```bash
# Разница между Working Tree и Staging Area
git diff

# Разница между Staging Area и последним коммитом
git diff --staged
git diff --cached

# Разница между двумя коммитами
git diff a1b2c3d b2c3d4e

# Разница с основной веткой
git diff main..feature

# Только имена изменённых файлов
git diff --name-only

# Статистика изменений
git diff --stat

# Конкретный файл
git diff -- src/auth.js
```

**Формат diff:**
```diff
diff --git a/src/auth.js b/src/auth.js
index 1234567..abcdefg 100644
--- a/src/auth.js
+++ b/src/auth.js
@@ -10,7 +10,9 @@ function login(user, pass) {
-  if (!user || !pass) {
-    return null;
+  if (!user) {
+    throw new Error('User required');
+  }
+  if (!pass) {
+    throw new Error('Password required');
   }
```

Знаки: `-` удалено, `+` добавлено, `@@` диапазон строк

### git show — детали коммита

```bash
# Посмотреть конкретный коммит
git show a1b2c3d

# Только статистика
git show --stat a1b2c3d

# Только diff
git show --no-stat a1b2c3d

# Имя файла в коммите
git show a1b2c3d:src/auth.js
```

### git blame — кто изменил строку

```bash
# Посмотреть, кто и когда менял каждую строку файла
git blame src/auth.js

# output:
# a1b2c3d4 (John 2024-01-10) function login(user, pass) {
# b2c3d4e5 (Jane 2024-01-12)   if (!user) throw new Error('User required');
# a1b2c3d4 (John 2024-01-10)   return authenticate(user, pass);
# }
```

## Пример кода

```bash
# Создаём историю для демонстрации
mkdir demo && cd demo && git init
echo "v1" > file.txt && git add . && git commit -m "v1"
echo "v2" > file.txt && git add . && git commit -m "v2"
echo "v3" > file.txt && git add . && git commit -m "v3"

# Просмотр логов
git log --oneline
# c3d4e5f v3
# b2c3d4e v2
# a1b2c3d v1

# Разница между коммитами
git diff a1b2c3d b2c3d4e
# -v1
# +v2

# Детали коммита
git show b2c3d4e

# Blame
git blame file.txt
# b2c3d4e (You 2024-01-15 14:30:00 +0300 1) v2
```

## Практические задания

1. Сделайте 5 коммитов с разными изменениями
2. Посмотрите историю в формате `--oneline --graph --all`
3. Найдите коммит, который изменил конкретный файл
4. Посмотрите diff между первым и последним коммитом
5. Используйте `git blame` для определения автора строки

## Резюме

`git log` показывает историю коммитов (используйте `--oneline --graph`), `git diff` сравнивает изменения между состояниями, `git show` выводит детали конкретного коммита, `git blame` определяет автора каждой строки. Эти инструменты незаменимы для понимания истории проекта и поиска причин изменений.
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 2: ОСНОВЫ РАБОТЫ С ФАЙЛАМИ
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '2.1 Отслеживание файлов: add, status, ignore',
            'slug' => 'git-m2-l1',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Отслеживание файлов: add, status, ignore

## Теоретическая часть

### Статусы файлов в Git

Git различает несколько состояний файлов:

```
┌──────────────┐   git add   ┌──────────────┐  git commit  ┌──────────────┐
│  Untracked    │ ─────────► │   Staged     │ ──────────► │  Committed   │
│  (не отслеж.) │            │  (проиндекс.)│             │  (закоммич.) │
└──────────────┘            └──────────────┘             └──────────────┘
       │                           │
       │     Modified              │
       │  (изменён, не staged)     │
       └───────────────────────────┘
```

- **Untracked** — файл новый, Git его не знает
- **Staged** — файл добавлен в индекс, готов к коммиту
- **Modified** — отслеживаемый файл изменён, но не staged
- **Committed** — файл сохранён в репозитории
- **Unmodified** — файл не изменился с последнего коммита

### git status — подробный статус

```bash
git status
# On branch main
# Changes to be committed:        ← staged
#   new file:   README.md
#
# Changes not staged for commit:  ← modified, не staged
#   modified:   src/app.js
#
# Untracked files:                ← новые файлы
#   temp.txt
```

**Сжатый формат:**
```bash
git status -s
# M  src/app.js      ← staged
#  M src/utils.js    ← modified, не staged
# A  new-file.txt     ← staged (new)
# ?? unknown.txt      ← untracked
```

### git add — добавление в staging

```bash
# Конкретный файл
git add README.md

# Несколько файлов
git add file1.txt file2.txt

# Все файлы в текущей директории
git add .

# Все изменённые и новые файлы (включая удалённые)
git add -A

# Все файлы с расширением .js
git add *.js

# Интерактивное добавление (выбор частей)
git add -p
```

**Интерактивный режим (`git add -p`):**
```
Stage this hunk [y,n,q,a,d,s,e,?]?
y - добавить этот блок
n - пропустить
s - разбить на меньшие блоки
e - вручную отредактировать блок
```

Это мощный инструмент: вы можете добавить только часть изменений в файле!

### .gitignore — игнорирование файлов

Файл `.gitignore` содержит паттерны файлов, которые Git должен игнорировать.

**Пример .gitinfo для Node.js проекта:**
```gitignore
# Зависимости
node_modules/
package-lock.json

# Сборка
dist/
build/
*.min.js

# Окружение
.env
.env.local
.env.production

# IDE
.vscode/
.idea/
*.swp
*.swo

# ОС
.DS_Store
Thumbs.db

# Логи
*.log
npm-debug.log*

# Тесты
coverage/
.nyc_output/
```

**Синтаксис .gitignore:**
```gitignore
# Комментарий
*.log              # все .log файлы
!important.log     # КРОМЕ important.log
build/             # вся папка build
/debug/            # debug в корне
**/temp            # temp в любой папке
*.py[cod]          # .pyc, .pyo, .pyd
```

### .git/info/exclude — локальное исключение

Если不想 коммитить `.gitignore` (например, для личных файлов):
```bash
# Редактируйте .git/info/exclude
# Паттерны аналогичны .gitignore
```

### Отмена добавления (unstage)

```bash
# Убрать файл из staging
git reset HEAD file.txt

# Или (Git 2.23+)
git restore --staged file.txt
```

## Практические задания

1. Создайте `.gitignore` для Python-проекта (включая `__pycache__`, `.venv`, `*.pyc`)
2. Создайте 3 файла: tracked, staged, untracked — проверьте `git status`
3. Используйте `git add -p` для частичного добавления изменений
4. Добавьте `*.log` в `.gitignore` и создайте файл test.log — видит ли его Git?
5. Попробуйте `git add -f` для принудительного добавления игнорируемого файла

## Резюме

Git отслеживает файлы через три состояния: untracked → staged → committed. `git add` добавляет в staging, `git status` показывает текущее состояние. `.gitignore` исключает ненужные файлы из отслеживания. Интерактивный режим `git add -p` позволяет добавлять части изменений — это ключ к чистым коммитам.
CONTENT
        ],

        [
            'title' => '2.2 Откат изменений: checkout, restore, reset',
            'slug' => 'git-m2-l2',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Откат изменений: checkout, restore, reset

## Теоретическая часть

### Типы отката

Git предоставляет несколько способов отменить изменения. Выбор зависит от того, **что** вы хотите отменить:

| Ситуация | Команда |
|----------|---------|
| Отменить изменение в Working Tree | `git restore file.txt` |
| Убрать файл из Staging Area | `git restore --staged file.txt` |
| Отменить коммит (сохранить изменения) | `git reset --soft HEAD~1` |
| Отменить коммит (сохранить в Working) | `git reset HEAD~1` |
| Полный откат коммита | `git reset --hard HEAD~1` |
| Безопасный откат (создаёт новый коммит) | `git revert HEAD` |

### git restore — откат изменений файлов (Git 2.23+)

```bash
# Отменить изменения в Working Tree (ДО staging)
git restore file.txt

# Убрать файл из Staging Area (после git add)
git restore --staged file.txt

# Восстановить файл из конкретного коммита
git restore --source=HEAD~2 file.txt

# Восстановить удалённый файл
git restore deleted-file.txt
```

**Важно:** `git restore` работает с файлами, а не с коммитами!

### git checkout (устаревший, но работает)

```bash
# Аналог restore (откат файла)
git checkout -- file.txt

# Переключение ветки
git checkout feature-branch

# Создание и переключение на новую ветку
git checkout -b new-feature
```

> С Git 2.23+ рекомендуется использовать `restore` и `switch` вместо `checkout`.

### git reset — откат коммитов

`git reset` перемещает HEAD на другой коммит. Существует три режима:

```bash
# --soft: HEAD перемещается, staged и Working Tree сохраняются
git reset --soft HEAD~1
# Результат: коммит отменён, изменения в staging area

# --mixed (по умолчанию): HEAD + staged откатываются, Working Tree сохраняется
git reset HEAD~1
git reset --mixed HEAD~1
# Результат: коммит отменён, изменения в working tree

# --hard: ВСЁ откатывается (ПОТЕРЯ изменений!)
git reset --hard HEAD~1
# Результат: коммит и все изменения потеряны
```

**Визуально:**
```
--soft:   HEAD←     [staged: есть]  [working: есть]
--mixed:  HEAD←     [staged: нет]   [working: есть]
--hard:   HEAD←     [staged: нет]   [working: нет]  ⚠️ ПОТЕРЯ!
```

**Примеры:**
```bash
# Последний коммит был ошибочным — отменить, но сохранить изменения
git reset HEAD~1
# Теперь изменения в working tree, можно исправить и коммитнуть заново

# Полностью откатить к предыдущему коммиту (ОСТОРОЖНО!)
git reset --hard HEAD~1

# Откатить к конкретному коммиту
git reset --hard a1b2c3d

# Откатить последний коммит, но оставить изменения staged
git reset --soft HEAD~1
```

### git revert — безопасный откат

В отличие от `reset`, `git revert` создаёт **новый коммит**, который отменяет изменения指定ного коммита. История не перезаписывается!

```bash
# Отменить последний коммит (создаёт новый коммит-отмену)
git revert HEAD

# Отменить конкретный коммит
git revert a1b2c3d

# Отменить серию коммитов
git revert HEAD~3..HEAD
```

**Когда использовать:**
- `git reset` — для **локальных** коммитов (ещё не запушены)
- `git revert` — для **публичных** коммитов (уже запушены)

### Восстановление после git reset --hard

Если вы случайно сделали `git reset --hard`:
```bash
# Git хранит "utёнутые" коммиты в reflog
git reflog
# a1b2c3d HEAD@{0}: reset: moving to HEAD~1
# b2c3d4e HEAD@{1}: commit: feat: important feature

# Восстановить
git reset --hard b2c3d4e
```

**reflog** — спасение! Он хранит все перемещения HEAD в течение ~90 дней.

## Пример кода

```bash
# Создаём историю
echo "v1" > file.txt && git add . && git commit -m "v1"
echo "v2" > file.txt && git add . && git commit -m "v2"
echo "v3" > file.txt && git add . && git commit -m "v3"

# --soft: откатить v3, изменения в staging
git reset --soft HEAD~1
git status
# Changes to be committed: modified: file.txt
# file.txt содержит "v3"

# --mixed: откатить v3, изменения в working tree
git reset HEAD~1
git status
# Changes not staged: modified: file.txt

# --hard: полный откат
git reset --hard HEAD~1
cat file.txt
# v1
```

## Практические задания

1. Сделайте 3 коммита, затем отмените последний через `git reset --soft` — что видите?
2. Отмените staging файла через `git restore --staged`
3. Используйте `git reset --hard` для полного отката (в тестовом проекте!)
4. Потренируйтесь восстанавливать через `git reflog`
5. Сделайте `git revert` для отмены коммита

## Резюме

`git restore` откатывает файлы (working/staging), `git reset` откатывает коммиты (перемещает HEAD), `git revert` создаёт новый коммит-отмену (безопасно для публичных изменений). `git reflog` — страховка от случайных потерь. Для уже запушенных коммитов используйте `revert`, для локальных — `reset`.
CONTENT
        ],

        [
            'title' => '2.3 Игнорирование файлов: .gitignore глубокое изучение',
            'slug' => 'git-m2-l3',
            'type' => 'text',
            'sort_order' => 6,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Игнорирование файлов: .gitignore глубокое изучение

## Теоретическая часть

### Зачем .gitignore?

При разработке создаются десятки файлов, которые **не должны** попасть в репозиторий:
- Собранные файлы (`dist/`, `build/`, `*.min.js`)
- Зависимости (`node_modules/`, `vendor/`)
- Секреты (`.env`, `credentials.json`)
- Файлы ОС (`.DS_Store`, `Thumbs.db`)
- Логи (`*.log`, `logs/`)
- Файлы IDE (`.idea/`, `.vscode/`)

### Синтаксис .gitignore

```gitignore
# === Комментарии ===

# Игнорировать конкретный файл
secret.env

# Игнорировать по паттерну
*.log
*.pyc
*.o

# Игнорировать папку целиком
node_modules/
build/
dist/

# НЕ игнорировать (исключение)
!important.log
!important.min.js

# Игнорировать в конкретной папке
build/debug/
/temp/

# Игнорировать в ЛЮБОЙ папке (рекурсивно)
**/temp
**/cache

# Игнорировать файлы с любым расширением в папке
logs/**
```

### Приоритет правил

1. Сначала обрабатываются **паттерны** (без `/` в конце)
2. Затем — **директории** (с `/` в конце)
3. Исключения (`!`) переопределяют предыдущие правила
4. Более конкретные паттерны имеют приоритет

### Шаблоны для разных технологий

**Node.js:**
```gitignore
node_modules/
npm-debug.log*
yarn-debug.log*
yarn-error.log*
.env
.env.local
dist/
build/
coverage/
```

**Python:**
```gitignore
__pycache__/
*.py[cod]
*$py.class
*.egg-info/
dist/
build/
.venv/
venv/
.env
*.log
.mypy_cache/
.pytest_cache/
```

**PHP/Laravel:**
```gitignore
/vendor/
node_modules/
.env
.env.backup
Homestead.json
Homestead.yaml
auth.json
npm-debug.log
yarn-error.log
/public/build/
/storage/*.key
```

**Java:**
```gitignore
*.class
*.jar
*.war
target/
.gradle/
.idea/
*.iml
```

### Отслеживание ранее игнорируемых файлов

Если файл уже отслеживается Git, `.gitignore` на него **не действует**:

```bash
# Файл уже в репозитории
git rm --cached .env
# Теперь .env будет игнорироваться

# Удалить из Git, но оставить на диске
git rm --cached -r node_modules/
```

### Глобальный .gitignore

Для файлов, специфичных для вашей ОС/IDE (не для проекта):

```bash
git config --global core.excludesfile ~/.gitignore_global
```

**~/.gitignore_global:**
```gitignore
# OS
.DS_Store
Thumbs.db
Desktop.ini

# IDE
.idea/
.vscode/
*.swp
*.swo
*~
```

### Готовые шаблоны

Не изобретайте велосипед! Используйте готовые шаблоны:
- https://github.com/github/gitignore — официальный репозиторий GitHub
- https://www.toptal.com/developers/gitignore — генератор шаблонов

## Пример кода

```bash
# Создаём .gitignore
cat > .gitignore << 'EOF'
# Dependencies
node_modules/
vendor/

# Environment
.env
.env.*

# Build
dist/
build/
*.min.js

# IDE
.idea/
.vscode/

# OS
.DS_Store
Thumbs.db

# Logs
*.log
logs/
EOF

# Проверяем
echo "secret" > .env
echo "code" > src/app.js
mkdir -p node_modules/pkg
touch node_modules/pkg/index.js

git status
# Untracked files:
#   .gitignore
#   src/app.js
# (нет .env и node_modules!)
```

## Практические задания

1. Создайте `.gitignore` для вашего текущего проекта
2. Добавьте исключение `!` для важного .env.example файла
3. Попробуйте `git rm --cached` для уже отслеживаемого .env файла
4. Настройте глобальный `.gitignore_global`
5. Сгенерируйте шаблон на https://www.toptal.com/developers/gitignore

## Резюме

`.gitignore` — essential файл каждого проекта. Он предотвращает коммит секретов, зависимостей и файлов сборки. Используйте готовые шаблоны, настраивайте глобальный gitignore, и помните: `git rm --cached` для отслеживания ранее игнорируемых файлов.
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 3: ВЕТВЛЕНИЕ И СЛИЯНИЕ
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '3.1 Ветки: создание, переключение, удаление',
            'slug' => 'git-m3-l1',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Ветки: создание, переключение, удаление

## Теоретическая часть

### Что такое ветка?

Ветка (branch) — это **подвижный указатель** на коммит. По умолчанию все коммиты идут вдоль одной линии — ветку `main` (ранее `master`).

```
main
  │
  ▼
a1b2c3d ──► b2c3d4e ──► c3d4e5f (HEAD -> main)
```

Когда вы создаёте новую ветку, Git просто создаёт новый указатель на текущий коммит. Никаких копий файлов!

```
main    feature
  │        │
  ▼        ▼
a1b2c3d ──► b2c3d4e ──► c3d4e5f (HEAD -> feature)
```

### Основные команды

```bash
# Посмотреть все ветки
git branch
git branch -a          # включая удалённые
git branch -v          # с последним коммитом

# Создать ветку
git branch feature

# Переключиться на ветку
git switch feature
git checkout feature   # (устаревший способ)

# Создать и переключиться
git switch -c feature
git checkout -b feature

# Переименовать ветку
git branch -m old-name new-name

# Удалить ветку (слитую)
git branch -d feature

# Удалить ветку (принудительно)
git branch -D feature

# Удалить удалённую ветку
git push origin --delete feature
```

### HEAD — указатель на указатель

**HEAD** — это указатель на текущий коммит (или текущую ветку).

```bash
# Что такое HEAD?
cat .git/HEAD
# ref: refs/heads/main

# HEAD — это ссылка на ветку, ветка — ссылка на коммит
cat .git/refs/heads/main
# a1b2c3d4e5f6...
```

### Detached HEAD — отсоединённый HEAD

Когда HEAD указывает напрямую на коммит, а не на ветку:

```bash
# Отсоединённый HEAD
git checkout a1b2c3d
# You are in 'detached HEAD' state.

# Любые коммиты будут потеряны при переключении!
# Чтобы сохранить — создайте ветку:
git switch -c my-experiment
```

**Визуально:**
```
HEAD -> a1b2c3d (detached!)
     │
     ▼
main ──► b2c3d4e ──► c3d4e5f
```

### Переименование и удаление

```bash
# Переименовать текущую ветку
git branch -m new-name

# Переименовать не текущую ветку
git branch -m old-name new-name

# Удалить уже слитую ветку (безопасно)
git branch -d feature

# Удалить неслитую ветку (опасно!)
git branch -D feature-unfinished

# Посмотреть, где ветка уже слита
git branch --merged
git branch --no-merged
```

## Пример кода

```bash
# Создаём репозиторий
git init
echo "main" > app.js && git add . && git commit -m "main: init"

# Создаём feature ветку
git switch -c feature-auth
echo "auth module" >> app.js
git add . && git commit -m "feat: add auth module"

# Создаём bugfix ветку
git switch main
git switch -c bugfix-login
echo "fix login" >> app.js
git add . && git commit -m "fix: login issue"

# Смотрим ветки
git branch -v
#   bugfix-login b2c3d4e fix: login issue
# * feature-auth c3d4e5f feat: add auth module
#   main         a1b2c3d main: init

# Переключаемся обратно
git switch main
```

## Практические задания

1. Создайте ветку `feature`, сделайте 2 коммита
2. Переключитесь на `main`, создайте `bugfix` с 1 коммитом
3. Посмотрите граф коммитов: `git log --oneline --graph --all`
4. Удалите `bugfix` ветку
5. Попробуйте удалить неслитую `feature` — что происходит?

## Резюме

Ветки — это лёгкие указатели на коммиты. `git switch -c` создаёт и переключает, `git branch` управляет, `git branch -d` удаляет (только слитые). Detached HEAD — это указатель прямо на коммит, коммиты в этом состоянии временные. Ветки — основа параллельной разработки.
CONTENT
        ],

        [
            'title' => '3.2 Слияние: merge и разрешение конфликтов',
            'slug' => 'git-m3-l2',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Слияние: merge и разрешение конфликтов

## Теоретическая часть

### Типы слияния

**1. Fast-forward merge** — когда целевая ветка не имеет собственных коммитов:

```
До слияния:
main:    a1b2c3d ──► b2c3d4e
                        │
feature:               c3d4e5f ──► d4e5f6g (HEAD)

После слияния:
main:    a1b2c3d ──► b2c3d4e ──► c3d4e5f ──► d4e5f6g (HEAD -> main)
```

```bash
git switch main
git merge feature
# Fast-forward
```

**2. Three-way merge** — когда обе ветки имеют новые коммиты:

```
До слияния:
main:    a1b2c3d ──► b2c3d4e ──► c3d4e5f (HEAD -> main)
                        │
feature:               d4e5f6g ──► e5f6g7h (HEAD -> feature)

После слияния:
main:    a1b2c3d ──► b2c3d4e ──► c3d4e5f ──► merge (HEAD -> main)
                        │                      ▲
feature:               d4e5f6g ──► e5f6g7h ───┘
```

```bash
git switch main
git merge feature
# Merge made by 'recursive' strategy.
```

### Разрешение конфликтов

Когда Git не может автоматически слиять изменения (обе ветки изменили одну и ту же строку):

```
<<<<<<< HEAD
const API_URL = 'https://api.production.com';
=======
const API_URL = 'https://api.staging.com';
>>>>>>> feature
```

**Процесс разрешения:**

```bash
# 1. Git сообщает о конфликте
git merge feature
# CONFLICT (content): Merge conflict in src/config.js

# 2. Посмотреть конфликтные файлы
git status
# Unmerged paths: src/config.js

# 3. Отредактировать файл (оставить нужное)
vim src/config.js
# Удалить маркеры <<<<<<< ======= >>>>>>>

# 4. Добавить разрешённый файл
git add src/config.js

# 5. Завершить слияние
git commit -m "merge: resolve config conflict"
```

**Удобные инструменты:**
```bash
# Открытьmerge-tool
git mergetool

# Использовать VS Code для разрешения
git config merge.tool code
git config mergetool.code.cmd 'code --wait --merge $REMOTE $LOCAL $BASE $MERGED'
```

### Стратегии слияния

```bash
# Стандартная стратегия (recursive)
git merge feature

# Оordion (создаёт коммит-слияние без родителя)
git merge --allow-unrelated-histories feature

# Squash merge (сжимает все коммиты в один)
git merge --squash feature
git commit -m "feat: add feature (squashed)"

# Rebase вместо merge (см. следующий урок)
git rebase main
```

### Отмена слияния

```bash
# Если merge ещё не завершён (не сделан commit)
git merge --abort

# Если merge уже закоммичен
git reset --hard HEAD~1
```

## Пример кода

```bash
# Создаём конфликт
git init
echo "line 1" > file.txt
git add . && git commit -m "init"

# Ветка feature
git switch -c feature
echo "feature change" > file.txt
git add . && git commit -m "feat: modify file"

# Ветка main
git switch main
echo "main change" > file.txt
git add . && git commit -m "fix: modify file"

# Слияние — конфликт!
git merge feature
# CONFLICT in file.txt

# Разрешаем
echo "resolved" > file.txt
git add file.txt
git commit -m "merge: resolve conflict"
```

## Практические задания

1. Создайте ветку, внесите изменения, сделайте fast-forward merge
2. Создайте конфликт и разрешите его вручную
3. Попробуйте `git merge --squash` — в чём разница?
4. Отмените незавершённое слияние через `git merge --abort`
5. Используйте `git mergetool` для визуального разрешения

## Резюме

`git merge` combining ветки. Fast-forward — простой перенос указателя, three-way — создание коммита-слияния. Конфликты возникают, когда обе ветки меняют одни и те же строки — их разрешают вручную. Squash merge сжимает коммиты в один, `--abort` отменяет незавершённое слияние.
CONTENT
        ],

        [
            'title' => '3.3 Rebase: перебазирование веток',
            'slug' => 'git-m3-l3',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Rebase: перебазирование веток

## Теоретическая часть

### Что такое Rebase?

**Rebase** — это альтернатива merge. Вместо создания коммита-слияния, Rebase «переносит» ваши коммиты на вершину целевой ветки, создавая **линейную историю**.

**До rebase:**
```
main:    a1b2c3d ──► b2c3d4e ──► c3d4e5f (HEAD -> main)
                        │
feature:               d4e5f6g ──► e5f6g7h (HEAD -> feature)
```

**После `git rebase main`:**
```
main:    a1b2c3d ──► b2c3d4e ──► c3d4e5f (HEAD -> main)
                                       │
feature:                               d'4e5f6g ──► e'5f6g7h (HEAD -> feature)
```

**Обратите внимание:** коммиты feature получили **новые хеши** (d' и e') — это **новые коммиты**, копии старых!

### Основные команды

```bash
# Rebase текущей ветки на main
git switch feature
git rebase main

# Rebase с интерактивным режимом (самый мощный!)
git rebase -i HEAD~5   # последние 5 коммитов

# Rebase на конкретный коммит
git rebase main~3

# Отменить rebase
git rebase --abort

# Продолжить после разрешения конфликта
git rebase --continue

# Пропустить текущий коммит
git rebase --skip
```

### Интерактивный rebase (git rebase -i)

Это **самый мощный** инструмент для чистки истории!

```bash
git rebase -i HEAD~4
```

Откроется редактор:
```
pick a1b2c3d feat: add user model
pick b2c3d4e fix: typo in user model
pick c3d4e5f feat: add authentication
pick d4e5f6g fix: auth bug
```

**Доступные команды:**
```
pick   (p) — оставить коммит как есть
reword (r) — оставить коммит, изменить сообщение
edit   (e) — остановиться для редактирования
squash (s) — объединить с предыдущим, объединить сообщения
fixup  (f) — объединить с предыдущим, убровать сообщение
drop   (d) — удалить коммит
```

**Пример чистки:**
```
pick a1b2c3d feat: add user model
fixup b2c3d4e fix: typo in user model        ← объединить с предыдущим
pick c3d4e5f feat: add authentication
fixup d4e5f6g fix: auth bug                   ← объединить с предыдущим
```

**Результат:**
```
pick a1b2c3d feat: add user model
pick c3d4e5f feat: add authentication
```

### Rebase vs Merge

| Критерий | Rebase | Merge |
|----------|--------|-------|
| История | Линейная | С графом |
| Чтение | Проще | Сложнее |
| Конфликты | По одному коммиту | Все сразу |
| Безопасность | Перезаписывает | Создаёт новый |
| Публичные ветки | ⚠️ Опасно | Безопасно |

### Золотое правило Rebase

> **Никогда не делайте rebase публичных коммитов!**

Если коммиты уже запушены и другие разработчики работают с ними, rebase создаст дубликаты и нарушит их работу.

```bash
# БЕЗОПАСНО: rebase локальной feature ветки
git switch feature
git rebase main
git push --force-with-lease  # если уже пушили

# ОПАСНО: rebase main
git rebase feature  # НЕ ДЕЛАЙТЕ ЭТОГО!
```

## Пример кода

```bash
git init
echo "v1" > file.txt && git add . && git commit -m "v1"
echo "v2" > file.txt && git add . && git commit -m "v2"

git switch -c feature
echo "f1" >> file.txt && git add . && git commit -m "feat: f1"
echo "f2" >> file.txt && git add . && git commit -m "feat: f2"
echo "fix1" >> file.txt && git add . && git commit -m "fix: typo"

git switch main
echo "v3" > file.txt && git add . && git commit -m "v3"

# Rebase feature на main
git switch feature
git rebase main
# Линейная история: v1 → v2 → v3 → f1 → f2 → fix1

# Интерактивный rebase: объединить fix1 с f2
git rebase -i HEAD~3
# change pick fix1 → fixup fix1
```

## Практические задания

1. Сделайте rebase feature ветки на main — сравните результат с merge
2. Попробуйте интерактивный rebase: переименуйте коммит через `reword`
3. Объедините два коммита через `squash` или `fixup`
4. Сравните граф `git log --graph` до и после rebase
5. Потренируйтесь отменять rebase через `git rebase --abort`

## Резюме

Rebase переносит коммиты на вершину целевой ветки, создавая линейную историю. Интерактивный rebase (`git rebase -i`) — мощнейший инструмент для редактирования, объединения и удаления коммитов. Никогда не делайте rebase уже запушенных коммитов!
CONTENT
        ],

        [
            'title' => '3.4 Cherry-pick и выборочные коммиты',
            'slug' => 'git-m3-l4',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Cherry-pick и выборочные коммиты

## Теоретическая часть

### Что такое Cherry-pick?

**Cherry-pick** — это команда, которая применяет **конкретный коммит** из одной ветки в другую. В отличие от merge/rebase, cherry-pick копирует **только указанные коммиты**.

```
feature:  a ──► b ──► c ──► d
                   │
                   ▼ cherry-pick c
main:     x ──► y ──► z ──► c'
```

### Основные команды

```bash
# Cherry-pick одного коммита
git cherry-pick a1b2c3d

# Cherry-pick нескольких коммитов
git cherry-pick a1b2c3d b2c3d4e c3d4e5f

# Cherry-pick диапазона коммитов
git cherry-pick a1b2c3d..c3d4e5f

# Cherry-pick без автоматического коммита (оставить в staging)
git cherry-pick --no-commit a1b2c3d

# Cherry-pick с сохранением автора
git cherry-pick -x a1b2c3d   # добавит "(cherry picked from commit ...)"
```

### Когда использовать Cherry-pick?

1. **Баг-фикс в release-ветке**: исправлено в develop, нужно в main
2. **Hotfix**: срочно исправить ошибку в продакшене
3. **Выборочные фичи**: применить только часть изменений из feature ветки
4. **Откат ошибочного слияния**: cherry-pick коммитов до слияния

### Примеры использования

```bash
# Исправление бага в production
git switch main
git cherry-pick b2c3d4e   # коммит с фиксом из develop

# Применить несколько коммитов
git cherry-pick a1b2c3d b2c3d4e

# Применить диапазон (не включая endpoint)
git cherry-pick a1b2c3d..c3d4e5f

# Применить без коммита (проверить, затем закоммитить)
git cherry-pick --no-commit a1b2c3d
git status
git commit -m "backport: fix critical bug"
```

### Разрешение конфликтов при cherry-pick

```bash
git cherry-pick a1b2c3d
# CONFLICT in file.txt

# Разрешаем конфликт
vim file.txt
git add file.txt

# Продолжаем cherry-pick
git cherry-pick --continue

# Или отменяем
git cherry-pick --abort
```

### Cherry-pick vs Rebase vs Merge

| Ситуация | Инструмент |
|----------|-----------|
| Весь функционал из ветки | merge / rebase |
| Один конкретный коммит | cherry-pick |
| Несколько коммитов подряд | cherry-pick (диапазон) |
| Чистка истории | rebase -i |

## Пример кода

```bash
git init
echo "base" > file.txt && git add . && git commit -m "base"

# Feature ветка с несколькими коммитами
git switch -c feature
echo "f1" >> file.txt && git add . && git commit -m "feat: f1"
echo "f2" >> file.txt && git add . && git commit -m "feat: f2"
echo "fix" >> file.txt && git add . && git commit -m "fix: important"

# Cherry-pick только fix коммита в main
git switch main
git log --oneline feature
# c3d4e5f fix: important
# b2c3d4e feat: f2
# a1b2c3d feat: f1

git cherry-pick c3d4e5f
# Применён только коммит fix
```

## Практические задания

1. Cherry-pick конкретного коммита из другой ветки
2. Cherry-pick диапазона коммитов
3. Cherry-pick с `--no-commit` для предварительной проверки
4. Разрешите конфликт при cherry-pick
5. Используйте `-x` для отслеживания источника

## Резюме

Cherry-pick применяет конкретные коммиты из одной ветки в другую. Идеален для hotfix-ов и переноса отдельных исправлений. В отличие от merge/rebase, cherry-pick копирует только указанные коммиты, создавая новые хеши.
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 4: РАБОТА С УДАЛЁННЫМИ РЕПОЗИТОРИЯМИ
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '4.1 Удалённые репозитории: remote, clone, fork',
            'slug' => 'git-m4-l1',
            'type' => 'text',
            'sort_order' => 11,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Удалённые репозитории: remote, clone, fork

## Теоретическая часть

### Что такое remote?

**Remote** — это ссылка на удалённый репозиторий (обычно на сервере). По умолчанию remote называется `origin`.

```bash
# Посмотреть удалённые репозитории
git remote -v
# origin  https://github.com/user/repo.git (fetch)
# origin  https://github.com/user/repo.git (push)

# Добавить remote
git remote add upstream https://github.com/original/repo.git

# Удалить remote
git remote remove upstream

# Переименовать remote
git remote rename origin old-origin
```

### Клонирование (clone)

```bash
# Клонировать репозиторий
git clone https://github.com/user/repo.git

# Клонировать в конкретную папку
git clone https://github.com/user/repo.git my-folder

# Клонировать с подмодулями
git clone --recurse-submodules https://github.com/user/repo.git

# Клонировать только последний коммит (быстро)
git clone --depth 1 https://github.com/user/repo.git
```

### Fork vs Clone vs Branch

| Операция | Описание |
|----------|----------|
| **Clone** | Полная копия репозитория на вашем компьютере |
| **Fork** | Копия репозитория на вашем GitHub/GitLab аккаунте |
| **Branch** | Линия разработки внутри одного репозитория |

**Workflow с Fork:**
```
Оригинал (upstream) ──► Fork (origin) ──► Clone (local)
```

1. Fork репозитория на GitHub
2. Клонируйте ваш fork
3. Добавьте original как `upstream`
4. Делайте изменения в feature ветках
5. Создавайте Pull Request

```bash
# Клонируем наш fork
git clone https://github.com/ME/repo.git
cd repo

# Добавляем оригинальный репозиторий
git remote add upstream https://github.com/ORIGINAL/repo.git
git remote -v
# origin    https://github.com/ME/repo.git (fetch)
# origin    https://github.com/ME/repo.git (push)
# upstream  https://github.com/ORIGINAL/repo.git (fetch)
# upstream  https://github.com/ORIGINAL/repo.git (push)

# Синхронизация с оригиналом
git fetch upstream
git checkout main
git merge upstream/main
git push origin main
```

### Протоколы подключения

```bash
# HTTPS (простой, нужен токен)
git clone https://github.com/user/repo.git

# SSH (нужен SSH-ключ)
git clone git@github.com:user/repo.git

# GitHub CLI
gh repo clone user/repo
```

**Настройка SSH:**
```bash
# Генерация ключа
ssh-keygen -t ed25519 -C "your@email.com"

# Добавление в ssh-agent
eval "$(ssh-agent -s)"
ssh-add ~/.ssh/id_ed25519

# Копирование публичного ключа
cat ~/.ssh/id_ed25519.pub
# Скопировать в GitHub → Settings → SSH Keys
```

## Пример кода

```bash
# Полный workflow с fork
# 1. Fork на GitHub
# 2. Клонируем
git clone https://github.com/MY-USER/repo.git
cd repo

# 3. Добавляем upstream
git remote add upstream https://github.com/ORIGINAL-USER/repo.git

# 4. Создаём feature ветку
git switch -c feature-xyz

# 5. Делаем изменения, коммитим
echo "new feature" > feature.txt
git add . && git commit -m "feat: add xyz"

# 6. Пушим на наш fork
git push origin feature-xyz

# 7. Создаём PR на GitHub
```

## Практические задания

1. Клонируйте любой открытый репозиторий
2. Посмотрите remote: `git remote -v`
3. Добавьте второй remote (например, `upstream`)
4. Настройте SSH-ключ для GitHub
5. Fork репозиторий и настройте upstream

## Резюме

Remote — ссылка на удалённый репозиторий,通常 `origin`. Clone создаёт полную локальную копию. Fork — копия на вашем GitHub аккаунте. SSH — безопасный способ подключения, настраивается один раз. Workflow с fork: clone → upstream → feature branch → PR.
CONTENT
        ],

        [
            'title' => '4.2 Push, Pull, Fetch: синхронизация',
            'slug' => 'git-m4-l2',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Push, Pull, Fetch: синхронизация

## Теоретическая часть

### Разница между fetch и pull

```
fetch:  Удалённый ──────► Только скачать (не менять локальное)
pull:   Удалённый ──────► Скачать + слить/перебазировать
```

### git fetch — безопасное скачивание

```bash
# Скачать все изменения с origin
git fetch origin

# Скачать конкретную ветку
git fetch origin feature

# Скачать все remote
git fetch --all

# Удалить удалённые ветки, которых нет локально
git fetch --prune

# Посмотреть что изменилось
git log main..origin/main
git diff main origin/main
```

**Fetch безопасен** — он не меняет вашу локальную работу. Только обновляет «картинку» удалённого состояния.

### git pull — скачивание + слияние

```bash
# По умолчанию: fetch + merge
git pull origin main

# С перебазированием (рекомендуется)
git pull --rebase origin main
git config --global pull.rebase true   # сделать по умолчанию

# Pull конкретной ветки
git pull origin feature
```

**Настройка по умолчанию:**
```bash
git config --global pull.rebase true
# Теперь git pull = git pull --rebase
```

### git push — отправка изменений

```bash
# Пуш текущей ветки
git push

# Пуш на конкретный remote/ветку
git push origin main
git push origin feature

# Установить upstream (отслеживание)
git push -u origin feature
# Теперь можно просто: git push

# Принудительный пуш (ОПАСНО!)
git push --force
git push --force-with-lease   # безопаснее

# Пуш всех веток
git push --all origin

# Пуш тегов
git push --tags
```

### --force vs --force-with-lease

```bash
# --force: перезаписывает удалённую ветку БЕЗ ПРОВЕРОК
git push --force  # ⚠️ ОПАСНО — перезапишет чужие коммиты

# --force-with-lease: проверяет что удалённая ветка не изменилась
git push --force-with-lease  # ✓ Безопаснее
```

**Всегда используйте `--force-with-lease`!**

### Настройка отслеживания веток

```bash
# Автоматическое отслеживание при pull
git config --global branch.autosetupmerge always

# Посмотреть отслеживаемые ветки
git branch -vv

# Настроить отслеживание
git branch --set-upstream-to=origin/feature feature
```

### Типичные ошибки

```bash
# Ошибка: пуш отклонён (non-fast-forward)
# Решение: pull с rebase, затем push
git pull --rebase origin main
git push

# Ошибка: конфликт при pull
# Решение: разрешить конфликт, затем продолжить
git pull origin main
# CONFLICT...
git add .
git commit
git push

# Ошибка: detached remote
git push origin HEAD:main
```

## Пример кода

```bash
# Workflow: fetch → review → merge → push
git fetch origin
git log main..origin/main    # посмотреть новые коммиты
git merge origin/main        # слить
git push origin main

# Или проще:
git pull --rebase origin main
git push

# Настройка по умолчанию
git config --global pull.rebase true
git config --global push.autoSetupRemote true
```

## Практические задания

1. Сделайте `git fetch` и посмотрите разницу: `git diff main origin/main`
2. Сделайте `git pull --rebase` — в чём разница с обычным pull?
3. Настройте `pull.rebase true` по умолчанию
4. Попробуйте `--force-with-lease` vs `--force` (в тестовом проекте)
5. Настройте отслеживание ветки через `-u`

## Резюме

Fetch — безопасное скачивание без изменений локальной работы. Pull — fetch + merge (или rebase с `--rebase`). Push — отправка коммитов на сервер. Всегда используйте `--force-with-lease` вместо `--force`. Настройте `pull.rebase true` для линейной истории.
CONTENT
        ],

        [
            'title' => '4.3 Теги: пометка релизов',
            'slug' => 'git-m4-l3',
            'type' => 'text',
            'sort_order' => 13,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Теги: пометка релизов

## Теоретическая часть

### Зачем нужны теги?

Теги (tags) — это **неизменяемые ссылки** на конкретные коммиты. Обычно используются для пометки релизов: v1.0.0, v2.1.3 и т.д.

### Легковесные vs аннотированные теги

| Тип | Описание | Когда использовать |
|-----|----------|-------------------|
| **Легковесный** | Просто ссылка на коммит | Временные пометки |
| **Аннотированный** | Полноценный объект с метаданными | Релизы (рекомендуется) |

### Создание тегов

```bash
# Легковесный тег
git tag v1.0.0

# Аннотированный тег (рекомендуется!)
git tag -a v1.0.0 -m "Release version 1.0.0"

# Тег для конкретного коммита
git tag -a v1.0.0 a1b2c3d -m "Release 1.0.0"

# Подпись тега (для безопасности)
git tag -s v1.0.0 -m "Signed release 1.0.0"
```

### Управление тегами

```bash
# Посмотреть все теги
git tag
git tag -l "v1.*"        # фильтр по паттерну

# Посмотреть детали тега
git show v1.0.0

# Удалить локальный тег
git tag -d v1.0.0

# Удалить удалённый тег
git push origin --delete v1.0.0
git push origin :refs/tags/v1.0.0
```

### Пуш тегов

```bash
# Пуш конкретного тега
git push origin v1.0.0

# Пуш ВСЕХ тегов
git push origin --tags

# По умолчанию теги не пушатся — это намеренно!
```

### Версионирование (Semantic Versioning)

Формат: `MAJOR.MINOR.PATCH`

- **MAJOR** — несовместимые изменения API
- **MINOR** — новый функционал (обратно совместимый)
- **PATCH** — исправления багов

```bash
# Примеры
v1.0.0   # первый стабильный релиз
v1.1.0   # добавлен новый функционал
v1.1.1   # исправлен баг
v2.0.0   #breaking changes
```

### Теги vs Ветки

| Ветка | Тег |
|-------|-----|
| Подвижный указатель | Неизменяемая ссылка |
| Сдвигается при коммите | Всегда на одном коммите |
| Для разработки | Для релизов |

## Пример кода

```bash
git init
echo "v1" > file.txt && git add . && git commit -m "v1"
echo "v1.1" > file.txt && git add . && git commit -m "v1.1"
echo "v2" > file.txt && git add . && git commit -m "v2"

# Аннотированные теги
git tag -a v1.0.0 -m "First stable release"
git tag -a v1.1.0 -m "Bug fix release"
git tag -a v2.0.0 -m "Major release"

# Смотрим теги
git tag
# v1.0.0
# v1.1.0
# v2.0.0

# Пушим
git push origin --tags
```

## Практические задания

1. Создайте аннотированный тег `v1.0.0` для первого коммита
2. Создайте легковесный тег — в чём разница?
3. Посмотрите историю тегов: `git log --decorate`
4. Пушите теги на удалённый репозиторий
5. Удалите тег локально и удалённо

## Резюме

Теги — неизменяемые ссылки на коммиты, используемые для пометки релизов. Аннотированные теги (`-a`) предпочтительнее легковесных. Теги не пушатся автоматически — нужен `git push --tags`. Используйте семантическое версионирование (MAJOR.MINOR.PATCH).
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 5: ПРОДВИНУТЫЕ ТЕХНИКИ
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '5.1 Stash: временное сохранение изменений',
            'slug' => 'git-m5-l1',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Stash: временное сохранение изменений

## Теоретическая часть

### Что такое Stash?

**Stash** — это «стопка» изменений, которые вы хотите временно отложить. Например, вы работаете над фичей, но срочно нужно переключиться на hotfix — stash сохранит незаконченную работу.

### Основные команды

```bash
# Сохранить текущие изменения
git stash
git stash push -m "work in progress: auth feature"

# Посмотреть стопку
git stash list
# stash@{0}: On feature: work in progress: auth feature
# stash@{1}: On main: quick fix

# Применить stash (сохраняя в стопке)
git stash apply

# Применить и удалить из стопки
git stash pop

# Применить конкретный stash
git stash apply stash@{2}

# Удалить stash
git stash drop stash@{0}

# Очистить ВСЮ стопку
git stash clear

# Создать ветку из stash
git stash branch new-feature stash@{0}
```

### Сохранение specific файлов

```bash
# Сохранить только определённые файлы
git stash push -m "partial save" -- src/auth.js src/utils.js

# Сохранить ВКЛЮЧАЯ untracked файлы
git stash push -u -m "include new files"

# Сохранить ВКЛЮЧАЯ ignored файлы
git stash push -a -m "include everything"
```

### Просмотр stash

```bash
# Список stash
git stash list
# stash@{0}: WIP on feature: a1b2c3d feat: add auth
# stash@{1}: WIP on main: b2c3d4e fix: bug

# Просмотр содержимого stash
git stash show
git stash show -p    # с diff

# Просмотр конкретного stash
git stash show stash@{0}
git stash show -p stash@{0}
```

### Stash с untracked файлами

По умолчанию stash **не включает** untracked файлы:

```bash
# Только tracked изменения
git stash

# Включая untracked
git stash -u
git stash push --include-untracked

# Включая ignored
git stash -a
git stash push --all
```

## Пример кода

```bash
# Работаем над фичей
echo "feature code" >> app.js
git stash push -m "wip: auth feature"

# Срочно нужен hotfix
git switch main
echo "hotfix" >> app.js && git add . && git commit -m "fix: critical bug"

# Возвращаемся к фиче
git switch feature
git stash pop
# feature code восстановлена!
```

## Практические задания

1. Сделайте изменение, сохраните через stash, проверьте что working tree чист
2. Восстановите stash через `git stash pop`
3. Сохраните несколько stashes и посмотрите список
4. Попробуйте stash с `-u` для untracked файлов
5. Создайте ветку из stash через `git stash branch`

## Резюме

Stash — временная стопка изменений для быстрого переключения контекста. `git stash push` сохраняет, `git stash pop` восстанавливает и удаляет, `git stash apply` восстанавливает без удаления. По умолчанию stash не включает untracked файлы — используйте `-u`.
CONTENT
        ],

        [
            'title' => '5.2 Reflog: журнал ссылок и восстановление',
            'slug' => 'git-m5-l2',
            'type' => 'text',
            'sort_order' => 15,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Reflog: журнал ссылок и восстановление

## Теоретическая часть

### Что такое Reflog?

**Reflog** (Reference Log) — это журнал всех перемещений HEAD и веток. Git записывает каждое действие: коммит, merge, reset, rebase, checkout...

**Важно:** Reflog хранится **только локально** и автоматически очищается через ~90 дней.

### Основные команды

```bash
# Посмотреть reflog
git reflog
# a1b2c3d HEAD@{0}: reset: moving to HEAD~1
# b2c3d4e HEAD@{1}: commit: feat: important feature
# c3d4e5f HEAD@{2}: checkout: moving from feature to main

# Reflog конкретной ветки
git reflog show feature

# Reflog за период
git reflog --since="2 days ago"

# Reflog с diff
git reflog -p
```

### Восстановление после ошибок

```bash
# Случайный git reset --hard
git reset --hard HEAD~3
# О нет! Потеряли 3 коммита!

# Смотрим reflog
git reflog
# a1b2c3d HEAD@{0}: reset: moving to HEAD~3
# b2c3d4e HEAD@{1}: commit: latest work
# c3d4e5f HEAD@{2}: commit: previous work

# Восстанавливаем!
git reset --hard b2c3d4e
# Всё на месте!
```

### Типичные сценарии восстановления

**1. Случайный `git reset --hard`:**
```bash
git reflog
git reset --hard HEAD@{1}   # или конкретный коммит
```

**2. Удалённая ветка:**
```bash
git reflog
# a1b2c3d HEAD@{5}: checkout: moving from feature to main
git branch feature a1b2c3d   # воссоздаём ветку
```

**3. Потерянный коммит после rebase:**
```bash
git reflog
git reset --hard HEAD@{3}   # до rebase
```

**4. Слияние было ошибкой:**
```bash
git reflog
git reset --hard HEAD@{1}   # до merge
```

### Сроки хранения

```bash
# По умолчанию ~90 дней
git config gc.reflogExpire "90 days"

# Увеличить срок
git config gc.reflogExpire "1 year"

# Для не-HEAD ссылок
git config gc.reflogExpireUnreachable "30 days"
```

## Практические задания

1. Сделайте несколько коммитов, затем `git reset --hard HEAD~2`
2. Восстановите через `git reflog`
3. Удалите ветку и восстановите через reflog
4. Посмотрите полный reflog с `-p`
5. Поймите формат `HEAD@{N}`

## Резюме

Reflog — это «страховка» Git. Он записывает каждое перемещение HEAD, позволяя восстановить потерянные коммиты, удалённые ветки и отменённые операции. Хранится ~90 дней локально. Незаменим при случайных `reset --hard`, удалении веток и ошибках rebase.
CONTENT
        ],

        [
            'title' => '5.3 Bisect: бинарный поиск бага',
            'slug' => 'git-m5-l3',
            'type' => 'text',
            'sort_order' => 16,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Bisect: бинарный поиск бага

## Теоретическая часть

### Что такое Git Bisect?

**Bisect** — это инструмент для поиска коммита, в котором появился баг. Он использует **бинарный поиск** по истории коммитов.

Если у вас 1000 коммитов и где-то появился баг, bisect найдёт его за ~10 шагов (log₂1000 ≈ 10)!

### Ручной режим

```bash
# Начать bisect
git bisect start

# Указать коммит без бага (good)
git bisect good a1b2c3d

# Указать коммит с багом (bad)
git bisect bad b2c3d4e

# Git переключается на средний коммит
# Тестируете... Если баг есть:
git bisect bad

# Если бага нет:
git bisect good

# Продолжаете, пока Git не найдёт виновника
# Bisect: abc1234 is the first bad commit
```

### Автоматический режим

Если у вас есть тест, определяющий баг:

```bash
# Запуск bisect с автоматическим тестом
git bisect start
git bisect bad HEAD
git bisect good a1b2c3d

# Git запускает тест для каждого коммита
git bisect run npm test

# Или с вашим скриптом
git bisect run ./test-bug.sh

# Завершить bisect
git bisect reset
```

### Пример скрипта для автоматизации

```bash
#!/bin/bash
# test-bug.sh

# Собираем проект
npm install --silent
npm run build --silent

# Запускаем тест
if npm test -- --grep "specific test"; then
    exit 0  # good (тест прошёл)
else
    exit 1  # bad (тест упал = баг есть)
fi
```

### Управление bisect

```bash
# Начать
git bisect start

# Пометить good/bad
git bisect good [commit]
git bisect bad [commit]

# Пропустить текущий коммит (ошибка сборки и т.д.)
git bisect skip

# Посмотреть текущий прогресс
git bisect log

# Отменить bisect
git bisect reset

# Перейти на ветку bisect
git bisect visualize
```

## Пример кода

```bash
# Создаём историю с багом
git init
echo "ok" > app.js && git add . && git commit -m "v1 good"
echo "ok" >> app.js && git add . && git commit -m "v2 good"
echo "ok" >> app.js && git add . && git commit -m "v3 good"
echo "bug" >> app.js && git add . && git commit -m "v4 BAD"
echo "bug" >> app.js && git add . && git commit -m "v5 bad"
echo "bug" >> app.js && git add . && git commit -m "v6 bad"

# Поиск бага
git bisect start
git bisect bad HEAD
git bisect good v1

# Git проверяет v3 или v4
# Если bugged:
git bisect bad
# Bisect: abc1234 is the first bad commit

git bisect reset
```

## Практические задания

1. Создайте историю из 10 коммитов, 5-й содержит баг
2. Найдите его через `git bisect` (ручной режим)
3. Напишите скрипт-тест и используйте `git bisect run`
4. Попробуйте `git bisect skip` для пропуска проблемных коммитов
5. Посмотрите `git bisect log` для анализа

## Резюме

Bisect использует бинарный поиск для нахождения коммита-виновника. Ручной режим: отмечайте good/bad для каждого коммита. Автоматический: `git bisect run ./test.sh` — Git сам перебирает коммиты. Незаменим для поиска регрессий в длинной истории.
CONTENT
        ],

        [
            'title' => '5.4 Submodule и Subtree',
            'slug' => 'git-m5-l4',
            'type' => 'text',
            'sort_order' => 17,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Submodule и Subtree

## Теоретическая часть

### Submodule — встраивание репозитория

**Submodule** — это другой Git-репозиторий, встроенный в ваш проект как подкаталог. Он ссылается на конкретный коммит внешнего репозитория.

```bash
# Добавить submodule
git submodule add https://github.com/user/lib.git vendor/lib

# Клонировать проект с submodules
git clone --recurse-submodules https://github.com/user/project.git

# Клонировать и инициализировать submodule
git submodule init
git submodule update

# Обновить submodule
git submodule update --remote

# Удалить submodule
git submodule deinit -f vendor/lib
git rm -f vendor/lib
rm -rf .git/modules/vendor/lib
```

### Subtree — слияние репозитория

**Subtree** — это другой подход: код внешнего репозитория **вливается** в ваш проект (без .gitmodules).

```bash
# Добавить subtree
git subtree add --prefix=vendor/lib https://github.com/user/lib.git main --squash

# Обновить subtree
git subtree pull --prefix=vendor/lib https://github.com/user/lib.git main --squash

# Отправить изменения обратно
git subtree push --prefix=vendor/lib https://github.com/user/lib.git feature-branch
```

### Submodule vs Subtree

| Критерий | Submodule | Subtree |
|----------|-----------|---------|
| Хранение | Ссылка на коммит | Полная копия кода |
| Размер репозитория | Маленький | Большой |
| Сложость | Высокая | Средняя |
| Обновление | `git submodule update` | `git subtree pull` |
| Отправка изменений | Сложно | `git subtree push` |
| Рекомендация | Внешние библиотеки | Внутренние модули |

### Когда что использовать?

- **Submodule**: внешние зависимости, которые редко меняются (библиотеки, фреймворки)
- **Subtree**: внутренние модули, которые вы развиваете сами

## Пример кода

```bash
# Submodule
git submodule add https://github.com/lodash/lodash.git vendor/lodash
git commit -m "add lodash as submodule"

# В другом clone
git clone --recurse-submodules https://github.com/user/project.git

# Обновление
cd vendor/lodash
git fetch && git checkout v4.17.21
cd ../..
git add vendor/lodash
git commit -m "update lodash to v4.17.21"
```

## Практические задания

1. Добавьте submodule с любым открытым репозиторием
2. Клонируйте проект с `--recurse-submodules`
3. Попробуйте subtree add для того же репозитория
4. Сравните результат: `.gitmodules` vs встроенный код
5. Обновите submodule до новой версии

## Резюме

Submodule хранит ссылку на коммит внешнего репозитория (лёгкий, но сложный в управлении). Subtree вливает код в проект (проще, но увеличивает размер). Submodule для внешних библиотек, subtree для внутренних модулей.
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 6: GIT ХУКИ
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '6.1 Git Hooks: автоматизация',
            'slug' => 'git-m6-l1',
            'type' => 'text',
            'sort_order' => 18,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Git Hooks: автоматизация

## Теоретическая часть

### Что такое Git Hooks?

**Git Hooks** — это скрипты, которые выполняются автоматически при определённых действиях Git. Они живут в `.git/hooks/`.

### Типы хуков

**Client-side (локальные):**
| Хук | Когда срабатывает |
|-----|-------------------|
| `pre-commit` | Перед коммитом |
| `prepare-commit-msg` | Перед редактированием сообщения |
| `commit-msg` | После ввода сообщения |
| `post-commit` | После коммита |
| `pre-push` | Перед push |
| `pre-rebase` | Перед rebase |

**Server-side (на сервере):**
| Хук | Когда срабатывает |
|-----|-------------------|
| `pre-receive` | Перед приёмом push |
| `update` | При обновлении ветки |
| `post-receive` | После приёма push |

### Пример: проверка формата коммита

`.git/hooks/commit-msg`:
```bash
#!/bin/bash
# Проверяем формат conventional commits
commit_msg=$(cat "$1")
pattern="^(feat|fix|docs|style|refactor|test|chore|perf|ci|build)(\(.+\))?: .{1,}"

if ! echo "$commit_msg" | grep -qE "$pattern"; then
    echo "❌ Неправильный формат коммита!"
    echo "Используйте: type(scope): message"
    echo "Примеры: feat: add login, fix(auth): resolve bug"
    exit 1
fi
```

### Пример: линтинг перед коммитом

`.git/hooks/pre-commit`:
```bash
#!/bin/bash
# Запуск линтера
npm run lint
if [ $? -ne 0 ]; then
    echo "❌ Линтер нашёл ошибки! Исправьте перед коммитом."
    exit 1
fi
```

### Пример: проверка секретов

`.git/hooks/pre-commit`:
```bash
#!/bin/bash
# Проверяем, что нет секретов
if git diff --cached --name-only | xargs grep -l "password\|secret\|api_key" 2>/dev/null; then
    echo "❌ Обнаружены потенциальные секреты!"
    echo "Проверьте изменения перед коммитом."
    exit 1
fi
```

### Установка хуков

```bash
# Хуки в .git/hooks/ — исполняемые скрипты
chmod +x .git/hooks/commit-msg
chmod +x .git/hooks/pre-commit

# Или используйте инструменты:
# husky (Node.js)
npx husky install
npx husky add .husky/pre-commit "npm run lint"

# pre-commit (Python)
pip install pre-commit
pre-commit install
```

### Husky (для Node.js проектов)

```bash
# Установка
npm install husky --save-dev
npx husky install
npx husky add .husky/pre-commit "npm run lint"
npx husky add .husky/commit-msg 'npx commitlint --edit "$1"'

# package.json
{
    "scripts": {
        "prepare": "husky install"
    }
}
```

## Пример кода

```bash
# Создаём pre-commit hook
cat > .git/hooks/pre-commit << 'EOF'
#!/bin/bash
echo "Проверка формата коммитов..."

# Проверяем что staged файлы не содержат TODO
if git diff --cached --name-only | xargs grep -l "TODO" 2>/dev/null; then
    echo "⚠️  Найдены TODO в staged файлах!"
    echo "Удалите или зафиксируйте перед коммитом."
    exit 1
fi

echo "✓ Всё в порядке!"
EOF

chmod +x .git/hooks/pre-commit
```

## Практические задания

1. Создайте `pre-commit` хук, проверяющий формат кода
2. Создайте `commit-msg` хук для валидации сообщений
3. Установите husky в Node.js проект
4. Попробуйте нарушить хук — работает ли он?
5. Посмотрите `git log` — есть ли метки хуков?

## Резюме

Git Hooks — автоматизация на уровне репозитория. Pre-commit проверяет код перед коммитом, commit-msg валидирует сообщение, pre-push блокирует опасные операции. Husky — популярный инструмент для управления хуками в Node.js проектах.
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 7: GIT WORKFLOW
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '7.1 Git- workflow: Gitflow, Trunk-based, GitHub Flow',
            'slug' => 'git-m7-l1',
            'type' => 'text',
            'sort_order' => 19,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Git- workflow: Gitflow, Trunk-based, GitHub Flow

## Теоретическая часть

### Gitflow

Самая подробная модель с длинными-lived ветками.

```
main ──────────────────────────────────────────────────►
  │                    ▲                    ▲
  │                    │ merge              │ merge
  │              release/1.0               │
  │               │         │              │
  │               │    hotfix/1.0.1 ───────┘
  │               │
develop ──────► feature/login ──► develop
  │               │
  │               ▼
  │          feature/signup
```

**Ветки:**
- `main` — стабильный продакшен
- `develop` — интеграция функционала
- `feature/*` — разработка фич
- `release/*` — подготовка релиза
- `hotfix/*` — срочные исправления

**Когда использовать:**大型 проекты с релизным циклом

### GitHub Flow

Простая модель, основанная на Pull Request.

```
main ──────────────────────────────────────►
  │         ▲              ▲
  │         │ PR merged    │ PR merged
  │         │              │
  └── feature/login ──► PR ─┘
  └── feature/signup ──► PR ─┘
```

**Правила:**
1. `main` всегда готов к деплою
2. Все изменения через Pull Request
3. Code Review перед слиянием
4. Автоматический деплой после слияния

**Когда использовать:** веб-приложения, CI/CD, малые-средние команды

### Trunk-based Development

Максимально простая модель — все работают в `main`.

```
main ──────────────────────────────────────►
  │     │     │     │     │
  │     │     │     │     │
  commit commit commit commit
```

**Правила:**
- Короткие生命周期 ветки (< 1 дня)
- Feature flags для незавершённого функционала
- Частые коммиты в main
- Автоматические тесты

**Когда использовать:** DevOps, Continuous Deployment, mature команды

### Сравнение

| Критерий | Gitflow | GitHub Flow | Trunk-based |
|----------|---------|-------------|-------------|
| Сложность | Высокая | Средняя | Низкая |
| Скорость релиза | Низкая | Средняя | Высокая |
| Размер команды | Большая | Люая | Малая |
| CI/CD | Опционально | Рекомендуется | Обязательно |
| Feature flags | Нет | Опционально | Да |

### Выбор модели

```
Вы DevOps/CI-CD команда? ──► Trunk-based
Вы веб-студия с клиентами? ──► GitHub Flow
Вы enterprise с релизами? ──► Gitflow
```

## Практические задания

1. Настройте GitHub Flow в тестовом проекте
2. Попробуйте Trunk-based с feature flag
3. Создайте release ветку по Gitflow
4. Сравните скорость разработки в разных моделях
5. Обсудите с командой, какая модель подходит

## Резюме

Gitflow — подробная модель для大型 проектов. GitHub Flow — простая модель PR для веб-приложений. Trunk-based — максимальная скорость для DevOps команд. Выбор зависит от размера команды, процессовdeploy и зрелости проекта.
CONTENT
        ],

        [
            'title' => '7.2 Pull Request и Code Review',
            'slug' => 'git-m7-l2',
            'type' => 'text',
            'sort_order' => 20,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Pull Request и Code Review

## Теоретическая часть

### Что такое Pull Request?

**Pull Request (PR)** — это запрос на слияние изменений из одной ветки в другую. Это место для обсуждения, review и тестирования кода перед вливанием.

### Workflow Pull Request

```bash
# 1. Создаём feature ветку
git switch -c feature/login main

# 2. Делаем изменения
echo "auth code" >> app.js
git add . && git commit -m "feat: add login"

# 3. Пушим на remote
git push -u origin feature/login

# 4. Создаём PR (на GitHub)
#    - Title: "feat: add user login"
#    - Description: что изменено, зачем, как тестировать
#    - Reviewers: кто проверяет

# 5. Code Review
#    - Комментарии к коду
#    - Запросы изменений
#    - Одобрение

# 6. Слияние
git switch main
git merge feature/login
# или через GitHub UI
```

### Хороший Pull Request

**Заголовок:**
```
feat: add user authentication with JWT

- Implement login/register endpoints
- Add JWT token generation
- Create auth middleware
- Add tests for auth flows
```

**Описание (шаблон):**
```markdown
## What
Описываем что сделано

## Why
Зачем нужны эти изменения

## How
Как это реализовано

## Testing
Как тестировать

## Screenshots
Если есть UI изменения
```

### Code Review — лучшие практики

**Для автора PR:**
- Маленькие PR (< 400 строк)
- Чёткое описание изменений
- Тесты покрывают новый код
- Документация обновлена

**Для ревьюера:**
- Комментируйте код, а не человека
- Предлагайте конкретные решения
- Одобряйте快速 wins
- Задавайте вопросы, а не утверждения

**Примеры комментариев:**
```
# Плохо:
"This is wrong"

# Хорошо:
"Эта функция может вернуть null. Может, добавить проверку?"
"Можно переименовать переменную для ясности?"
```

### Автоматизация

```yaml
# .github/workflows/pr-check.yml
name: PR Check
on: [pull_request]
jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v3
      - run: npm install
      - run: npm test
      - run: npm run lint
```

## Практические задания

1. Создайте feature ветку и откройте PR
2. Напишите хорошее описание PR
3. Проведите code review чужого PR
4. Настройте CI для автоматических проверок
5. Попробуйте squash merge

## Резюме

Pull Request — центральное место для обсуждения и review кода. Маленькие PR с хорошим описанием — ключ к эффективному код-ревью. CI автоматизирует проверки, а чёткие комментарии помогают улучшить код без конфликтов.
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 8: GIT ВНУТРИ
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '8.1 Внутреннее устройство Git: объекты',
            'slug' => 'git-m8-l1',
            'type' => 'text',
            'sort_order' => 21,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Внутреннее устройство Git: объекты

## Теоретическая часть

### Четыре типа объектов Git

Git хранит все данные как **объекты** в `.git/objects/`. Каждый объект имеет уникальный SHA-1 хеш.

| Тип | Описание | Содержит |
|-----|----------|----------|
| **blob** | Содержимое файла | Данные файла |
| **tree** | Структура директории | Список blob и tree |
| **commit** | Снимок проекта | tree, parent(s), author, message |
| **tag** | Аннотированный тег | commit, tagger, message |

### Как работает коммит

```bash
# Каждый коммит создаёт три объекта:
# 1. Blob — содержимое каждого изменённого файла
# 2. Tree — структура директорий (ссылки на blobs)
# 3. Commit — ссылка на tree + метаданные

echo "hello" > file.txt
git add file.txt
git commit -m "initial"

# Смотрим объекты
git cat-file -t HEAD        # commit
git cat-file -p HEAD        # содержимое коммита
git cat-file -p HEAD^{tree} # tree объект
```

### Целостность через хеши

```bash
# Каждый объект уникален по содержимому
# Изменение одного байта → другой хеш

# Посмотреть хеш файла
git hash-object file.txt

# Проверить объект
git cat-file -t a1b2c3d    # тип объекта
git cat-file -p a1b2c3d    # содержимое
```

### Pack files

Git оптимизирует хранение через **pack files** — сжатые наборы объектов.

```bash
# Принудительная упаковка
git gc

# Просмотр pack файлов
ls .git/objects/pack/

# Pack содержит:
# - Дельта-компрессию (разница между похожими объектами)
# - Заголовки и индексы
```

### Ссылки (refs)

Ссылки — это файлы, содержащие SHA-1 коммита:

```bash
# HEAD — текущая ветка
cat .git/HEAD
# ref: refs/heads/main

# Ветки — ссылки на коммиты
cat .git/refs/heads/main
# a1b2c3d4e5f6...

# Теги
cat .git/refs/tags/v1.0.0
# b2c3d4e5f6g7...

# Удалённые ссылки
cat .git/refs/remotes/origin/main
```

## Пример кода

```bash
# Исследуем внутренности Git
mkdir explore && cd explore && git init
echo "content" > file.txt
git add . && git commit -m "explore"

# Смотрим коммит
git cat-file -p HEAD
# tree abc123
# parent ...
# author ...
# committer ...
#
# explore

# Смотрим tree
git cat-file -p HEAD^{tree}
# 100644 blob def456    file.txt

# Смотрим blob
git cat-file -p def456
# content

# Проверяем тип
git cat-file -t def456
# blob
```

## Практические задания

1. Посмотрите `git cat-file -p HEAD` — что видите?
2. Исследуйте tree и blob объекты
3. Создайте два похожих файла — как Git хранит дубликаты?
4. Выполните `git gc` и посмотрите pack-файлы
5. Понимайте, почему git push запрещает force push на общие ветки

## Резюме

Git хранит данные как объекты: blob (файлы), tree (директории), commit (снимки), tag (теги). SHA-1 хеши обеспечивают целостность. Pack files сжимают объекты для эффективности. refs — ссылки на коммиты (ветки, теги, HEAD).
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 9: GIT TRICKS
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '9.1 Git алиасы и productivity',
            'slug' => 'git-m9-l1',
            'type' => 'text',
            'sort_order' => 22,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Git алиасы и productivity

## Теоретическая часть

### Что такое алиасы?

**Алиасы** — это сокращения для длинных команд. Они настраиваются через `git config`.

### Полезные алиасы

```bash
# Основные
git config --global alias.st "status -sb"
git config --global alias.co "checkout"
git config --global alias.br "branch"
git config --global alias.cm "commit -m"

# Лог
git config --global alias.lg "log --oneline --graph --all --decorate"
git config --global alias.lg2 "log --oneline --graph --all --decorate --stat"
git config --global alias.last "log -1 HEAD --stat"

# Diff
git config --global alias.df "diff"
git config --global alias.dfs "diff --staged"
git config --global alias.dfstat "diff --stat"

# Продвинутые
git config --global alias.unstage "restore --staged"
git config --global alias.amend "commit --amend --no-edit"
git config --global alias.undo "reset --soft HEAD~1"
git config --global alias.wip "!git add -A && git commit -m 'WIP'"
git config --global alias.unwip "reset HEAD~1"

# Поиск
git config --global alias.find "!git log --all --pretty=format:'%h %s' | grep -i"
git config --global alias.contributors "shortlog -sne"
```

### Файловые алиасы (.gitconfig)

```ini
[alias]
    st = status -sb
    co = checkout
    br = branch
    cm = commit -m
    lg = log --oneline --graph --all --decorate
    last = log -1 HEAD --stat
    unstage = restore --staged
    amend = commit --amend --no-edit
    undo = reset --soft HEAD~1
    wip = !git add -A && git commit -m 'WIP'
    unwip = reset HEAD~1
    find = !git log --all --pretty=format:'%h %s' | grep -i
    contributors = shortlog -sne
```

### VS Code интеграция

```json
// .vscode/settings.json
{
    "git.autofetch": true,
    "git.confirmSync": false,
    "git.enableSmartCommit": true,
    "git.rebaseWhenSync": true
}
```

### Полезные команды

```bash
# Быстрое переключение на предыдущую ветку
git switch -

# Последний коммит
git show -

# HEAD без коммита
git rev-parse HEAD

# Список файлов в коммите
git diff-tree --no-commit-id --name-only -r HEAD

# Поиск коммита по сообщению
git log --all --grep="feature"

# Поиск коммита по содержимому
git log -S"function_name"

# Граф всех веток
git log --all --oneline --graph --decorate
```

## Практические задания

1. Настройте 5 самых полезных алиасов
2. Создайте алиас `wip` для быстрого WIP коммита
3. Попробуйте `git undo` для отмены последнего коммита
4. Используйте `git find` для поиска в истории
5. Настройте интеграцию с VS Code

## Резюме

Алиасы значительно ускоряют работу с Git. Минимальный набор: st, co, br, cm, lg. Продвинутые: wip, undo, amend, find. Настройте их в .gitconfig для использования везде.
CONTENT
        ],

        [
            'title' => '9.2 Git конфигурация для команды',
            'slug' => 'git-m9-l2',
            'type' => 'text',
            'sort_order' => 23,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Git конфигурация для команды

## Теоретическая часть

### .gitconfig — личные настройки

```ini
[user]
    name = Your Name
    email = your@email.com
[core]
    editor = code --wait
    autocrlf = input
[pull]
    rebase = true
[push]
    autoSetupRemote = true
[color]
    ui = auto
[alias]
    st = status -sb
    lg = log --oneline --graph --all --decorate
```

### .gitignore — общие исключения

Должен быть в репозитории. Содержит паттерны для игнорирования.

### .editorconfig — единый стиль кода

```ini
root = true

[*]
indent_style = space
indent_size = 2
end_of_line = lf
charset = utf-8
trim_trailing_whitespace = true
insert_final_newline = true

[*.md]
trim_trailing_whitespace = false

[*.php]
indent_size = 4

[Makefile]
indent_style = tab
```

### .gitmessage — шаблон коммитов

```
# <type>(<scope>): <subject>
# |<----  50 символов  ---->|
#
# <body>
# |<----  72 символа   ---->|
#
# <footer>

# Тип: feat, fix, docs, style, refactor, test, chore, perf, ci, build
```

```bash
git config --global commit.template ~/.gitmessage
```

### pre-commit hooks для команды

```bash
# .pre-commit-config.yaml
repos:
  - repo: https://github.com/pre-commit/pre-commit-hooks
    rev: v4.5.0
    hooks:
      - id: trailing-whitespace
      - id: end-of-file-fixer
      - id: check-yaml
      - id: check-json
      - id: check-added-large-files

  - repo: https://github.com/commitizen-tools/commitizen
    rev: v3.13.0
    hooks:
      - id: commitizen
```

### Branch protection rules

На GitHub/GitLab:
- Require PR before merging
- Require approvals (1-2)
- Require status checks (CI)
- Require linear history (no merge commits)
- Require signed commits

## Практические задания

1. Создайте `.editorconfig` для вашего проекта
2. Настройте шаблон коммитов `.gitmessage`
3. Установите pre-commit hooks
4. Настройте branch protection rules
5. Создайте `.github/PULL_REQUEST_TEMPLATE.md`

## Резюме

Командная конфигурация Git включает: .gitignore (общие исключения), .editorconfig (стиль кода), .gitmessage (шаблон коммитов), pre-commit hooks (автоматизация), branch protection (безопасность). Все эти файлы коммитятся в репозиторий.
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // ТЕСТЫ
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '📝 Тест: Основы Git',
            'slug' => 'quiz-git-m1',
            'type' => 'quiz',
            'sort_order' => 24,
            'is_free' => false,
            'content' => '{"quiz_title":"Тест: Основы Git","passing_score":70,"questions":[{"question":"Какой командой создаётся новый репозиторий?","type":"single","options":["git new","git init","git create","git start"],"correct_answer":1,"explanation":"git init инициализирует пустой Git-репозиторий в текущей директории.","xp":5},{"question":"Что такое staging area?","type":"single","options":["Папка .git","Промежуточная область для коммита","Удалённый репозиторий","Файл конфигурации"],"correct_answer":1,"explanation":"Staging area (index) — промежуточная область, где формируется будущий коммит.","xp":5},{"question":"Какой командой добавляются все файлы в staging?","type":"single","options":["git add *","git add .","git stage all","git push add"],"correct_answer":1,"explanation":"git add . добавляет все файлы текущей директории в staging area.","xp":5},{"question":"Что такое HEAD?","type":"single","options":["Удалённый репозиторий","Указатель на текущий коммит","Последний коммит","Файл конфигурации"],"correct_answer":1,"explanation":"HEAD — указатель на текущий коммит (обычно на текущую ветку).","xp":10},{"question":"Как посмотреть историю коммитов?","type":"single","options":["git history","git log","git show","git status"],"correct_answer":1,"explanation":"git log показывает историю коммитов.","xp":5}]}'
        ],

        [
            'title' => '📝 Тест: Ветки и слияние',
            'slug' => 'quiz-git-m3',
            'type' => 'quiz',
            'sort_order' => 25,
            'is_free' => false,
            'content' => '{"quiz_title":"Тест: Ветки и слияние","passing_score":70,"questions":[{"question":"Как создать и переключиться на новую ветку?","type":"single","options":["git branch new","git switch -c new","git create new","git new branch"],"correct_answer":1,"explanation":"git switch -c new создаёт и переключает на новую ветку.","xp":5},{"question":"Что делает git merge --squash?","type":"single","options":["Удаляет ветку","Сжимает коммиты в один","Создаёт новый коммит","Откатывает изменения"],"correct_answer":1,"explanation":"--squash объединяет все коммиты ветки в один перед слиянием.","xp":5},{"question":"Что такое fast-forward merge?","type":"single","options":["Быстрое удаление","Перенос указателя без коммита-слияния","Слияние с конфликтами","Откат коммита"],"correct_answer":1,"explanation":"Fast-forward — простой перенос указателя, когда целевая ветка не имеет собственных коммитов.","xp":10},{"question":"Как разрешить конфликт слияния?","type":"single","options":["git merge --abort","Отредактировать файлы, git add, git commit","Удалить файлы","git reset --hard"],"correct_answer":1,"explanation":"Разрешите файлы вручную, добавьте через git add и завершите коммитом.","xp":5},{"question":"В чём разница между merge и rebase?","type":"single","options":["Нет разницы","Merge создаёт коммит-слияние, rebase перезаписывает историю","Rebase безопаснее","Merge быстрее"],"correct_answer":1,"explanation":"Merge сохраняет историю с графом, rebase создаёт линейную историю.","xp":10}]}'
        ],

        [
            'title' => '📝 Тест: Продвинутый Git',
            'slug' => 'quiz-git-m5',
            'type' => 'quiz',
            "sort_order" => 26,
            "is_free" => false,
            'content' => '{"quiz_title":"Тест: Продвинутый Git","passing_score":70,"questions":[{"question":"Что делает git stash?","type":"single","options":["Удаляет изменения","Сохраняет изменения временно","Коммитит изменения","Отправляет на сервер"],"correct_answer":1,"explanation":"Stash сохраняет незаконченные изменения для временного переключения контекста.","xp":5},{"question":"Как найти коммит с багом через bisect?","type":"single","options":["git bisect start, git bisect good/bad","git find bug","git search","git blame"],"correct_answer":0,"explanation":"git bisect start && git bisect good <good-commit> && git bisect bad <bad-commit>","xp":5},{"question":"Что такое reflog?","type":"single","options":["Файл логов","Журнал ссылок для восстановления","Удалённый репозиторий","Файл конфигурации"],"correct_answer":1,"explanation":"Reflog — журнал всех перемещений HEAD, позволяет восстановить потерянные коммиты.","xp":10},{"question":"Безопасно ли делать rebase публичных коммитов?","type":"single","options":["Да","Нет — перезапишет чужие коммиты","Только с --force","Только на main"],"correct_answer":1,"explanation":"Rebase публичных коммитов создаёт дубликаты и нарушит работу других разработчиков.","xp":5},{"question":"Что делает git cherry-pick?","type":"single","options":["Удаляет коммит","Копирует конкретный коммит в текущую ветку","Сливает ветки","Откатывает изменения"],"correct_answer":1,"explanation":"Cherry-pick применяет конкретный коммит из одной ветки в другую.","xp":10}]}'
        ],

        [
            'title' => '📝 Финальный тест: Git Master',
            'slug' => 'quiz-git-final',
            'type' => 'quiz',
            'sort_order' => 27,
            'is_free' => false,
            'content' => '{"quiz_title":"Финальный тест: Git Master","passing_score":80,"questions":[{"question":"Какой формат коммит-сообщений рекомендуется?","type":"single","options":["Любой","Conventional Commits (type: message)","Только заголовок","Без описания"],"correct_answer":1,"explanation":"Conventional Commits: feat, fix, docs и т.д. — стандарт индустрии.","xp":5},{"question":"Что лучше для уже запушенных коммитов: reset или revert?","type":"single","options":["reset --hard","revert (создаёт новый коммит-отмену)","Оба одинаковы","push --force"],"correct_answer":1,"explanation":"Revert безопасен для публичных коммитов — создаёт новый коммит без перезаписи истории.","xp":10},{"question":"Какой Git workflow рекомендуется для CI/CD команд?","type":"single","options":["Gitflow","Trunk-based Development","GitHub Flow","Waterfall"],"correct_answer":1,"explanation":"Trunk-based Development обеспечивает максимальную скорость для DevOps команд.","xp":5},{"question":"Что такое git bisect?","type":"single","options":["Удаление веток","Бинарный поиск коммита с багом","Объединение коммитов","Просмотр истории"],"correct_answer":1,"explanation":"Bisect использует бинарный поиск для нахождения коммита-виновника.","xp":10},{"question":"Как Git хранит данные?","type":"single","options":["Как текстовые файлы","Как объекты (blob, tree, commit, tag)","Как базу данных","Как XML"],"correct_answer":1,"explanation":"Git хранит все данные как объекты с SHA-1 хешами для целостности.","xp":10},{"question":"Какой алиас最常用 для просмотра графа коммитов?","type":"single","options":["git lg","git log --oneline --graph --all --decorate","git show","git status"],"correct_answer":1,"explanation":"git log --oneline --graph --all --decorate показывает красивый граф всех веток.","xp":5}]}'
        ],
    ],
];
