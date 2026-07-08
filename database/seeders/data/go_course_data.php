<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 4,
        'title' => 'Go (Golang): От нуля до Professional',
        'slug' => 'go-ot-nulya-do-professional',
        'description' => 'Полный курс по языку Go: от установки и базового синтаксиса до并发, веб-разработки, работы с базами данных и продвинутых тем. 10 модулей, 40+ уроков с практикой.',
        'level' => 'beginner',
        'language' => 'ru',
        'price' => '0.00',
        'subscription_required' => true,
        'featured' => true,
        'status' => 'published',
        'requirements' => [
            'Базовые навыки программирования (любой язык)',
            'Компьютер с Windows, macOS или Linux',
            'Текстовый редактор или IDE (VS Code, GoLand)',
        ],
        'what_you_will_learn' => [
            'Устанавливать и настраивать среду разработки Go',
            'Писать программы на Go с нуля',
            'Использовать типы данных, переменные, константы',
            'Работать с функциями, замыканиями, рекурсией',
            'Управлять потоком выполнения: if, switch, for',
            'Работать со структурами, интерфейсами, методами',
            'Обрабатывать ошибки по--goшному',
            'Писать concurrent-программы с goroutines и channels',
            'Создавать веб-серверы и REST API',
            'Работать с базами данных через database/sql и GORM',
            'Писать тесты и бенчмарки',
            'Использовать generics (Go 1.18+)',
        ],
        'target_audience' => [
            'Начинающие программисты, которые хотят изучить Go',
            'Разработчики с опытом на других языках (Python, JS, Java)',
            'Backend-разработчики, intéressированные высокопроизводительными сервисами',
            'DevOps-инженеры (Docker, Kubernetes написаны на Go)',
            'Системные программисты',
        ],
        'published_at' => now(),
    ],

    'lessons' => [
        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 1: ЗНАКОМСТВО С GO
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '1.1 Что такое Go и зачем он нужен',
            'slug' => 'go-m1-l1',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Что такое Go и зачем он нужен

## Теоретическая часть

**Go** (Golang) — это компилируемый, строго типизированный язык программирования, созданный в Google в 2009 году Робом Пайком, Кеном Томпсоном и Робертом Гризмером. Go разработан для создания быстрых, надёжных и масштабируемых систем.

### Почему Go?

Go был создан как ответ на проблемы, с которыми столкнулись инженеры Google при работе с C++:

- **Долгая компиляция**: сборка крупных проектов занимала часы
- **Сложный синтаксис**: C++ имел тысячи правил и исключений
- **Слабная поддержка concurrency**: потоки были дорогими и сложными

### Ключевые особенности Go

| Особенность | Описание |
|-------------|----------|
| **Простой синтаксис** | Минимум ключевых слов (25), нет классов/наследования |
| **Быстрая компиляция** | Компиляция занимает секунды, не часы |
| **Статическая типизация** | Типы проверяются на этапе компиляции |
| **Сборка мусора** | Автоматическое управление памятью |
| **Встроенная поддержка concurrency** | Goroutines и channels «из коробки» |
| **Стандартная библиотека** | Богатая stdlib: HTTP, JSON, файлы, криптография |
| **Кроссплатформенность** | Компиляция для Linux, Windows, macOS, ARM |

### Где используется Go?

- **Docker** — контейнеризация
- **Kubernetes** — оркестрация контейнеров
- **Terraform** — инфраструктура как код
- **Prometheus** — мониторинг
- **etcd** — распределённое хранилище
- **CockroachDB** — распределённая БД
- **Hugo** — статический генератор сайтов
- **Uber, Twitch, Dropbox** — backend-сервисы

### Сравнение с другими языками

| Критерий | Go | Python | Java | C++ |
|----------|-----|--------|------|-----|
| Скорость | ★★★★★ | ★★ | ★★★ | ★★★★★ |
| Простота | ★★★★★ | ★★★★★ | ★★★ | ★★ |
| Concurrency | ★★★★★ | ★★ | ★★★ | ★★★ |
| Экосистема | ★★★ | ★★★★★ | ★★★★★ | ★★★★ |
| Библиотеки | ★★★★ | ★★★★★ | ★★★★★ | ★★★ |

### Go versus其他 языки

**Go vs Python:**
- Go быстрее в 10-100 раз (компиляция vs интерпретация)
- Python проще для скриптов и данных
- Go лучше для высоконагруженных сервисов

**Go vs Java:**
- Go проще (нет классов, аннотаций, XML-конфигов)
- Java зрелее (больше библиотек, инструментов)
- Go быстрее в production (меньше памяти, быстрее старт)

**Go vs C++:**
- Go безопаснее (нет указателей, сборка мусора)
- C++ быстрее в CPU-bound задачах
- Go проще для разработки и поддержки

## Практические задания

1. Посетите https://go.dev/ и прочитайте "Why Go?"
2. Посмотрите проекты, написанные на Go (Docker, Kubernetes)
3. Подумайте: для какого вашего проекта Go подошёл бы лучше всего?

## Резюме

Go — это простой, быстрый и надёжный язык для создания серверных приложений, микросервисов, инструментов и системного ПО. Он сочетает скорость C++ с простотой Python и встроенной поддержкой concurrency. Go — отличный выбор для backend-разработки и DevOps-инструментов.
CONTENT
        ],

        [
            'title' => '1.2 Установка Go и настройка среды',
            'slug' => 'go-m1-l2',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Установка Go и настройка среды

## Теоретическая часть

### Установка на Windows

1. Скачайте installer с https://go.dev/dl/
2. Запустите `.msi` файл
3. Следуйте инструкциям установщика
4. Проверьте:
```cmd
go version
# go version go1.22.0 windows/amd64
```

### Установка на macOS

**Через Homebrew (рекомендуется):**
```bash
brew install go
```

**Через installer:**
1. Скачайте `.pkg` файл с https://go.dev/dl/
2. Запустите установщик

### Установка на Linux

**Debian/Ubuntu:**
```bash
sudo apt update
sudo apt install golang-go
```

**Из official binaries:**
```bash
wget https://go.dev/dl/go1.22.0.linux-amd64.tar.gz
sudo rm -rf /usr/local/go
sudo tar -C /usr/local -xzf go1.22.0.linux-amd64.tar.gz
export PATH=$PATH:/usr/local/go/bin
```

### Проверка установки

```bash
go version
# go version go1.22.0 linux/amd64

go env
# GOPATH=/home/user/go
# GOROOT=/usr/local/go
# ...
```

### Структура рабочего пространства

```
$HOME/
├── go/                    # GOPATH (по умолчанию)
│   ├── bin/               # скомпилированные бинарники
│   ├── pkg/               # скомпилированные пакеты
│   └── src/               # исходный код (устаревший стиль)
├── myproject/             # modern approach (go modules)
│   ├── go.mod
│   ├── go.sum
│   └── main.go
```

### Go Modules — современный подход

Go Modules — система управления зависимостями (аналог package.json, requirements.txt).

```bash
# Создать новый проект
mkdir myapp && cd myapp
go mod init github.com/username/myapp

# Добавить зависимости
go get github.com/gin-gonic/gin

# Обновить зависимости
go get -u ./...

# Удалить неиспользуемые
go mod tidy
```

### Настройка Go в VS Code

1. Установите расширение "Go" (от Go Team)
2. Установите инструменты:
   - `gopls` (language server)
   - `dlv` (debugger)
   - `staticcheck` (линтер)
3. Настройте форматирование:
   - Format on Save: `gofmt` или `goimports`

### Полезные переменные окружения

```bash
# GOPATH — рабочее пространство
export GOPATH=$HOME/go

# GOPROXY — зеркало для модулей (для Китая)
export GOPROXY=https://goproxy.cn,direct

# GO111MODULE — включить модули
export GO111MODULE=on
```

## Практические задания

1. Установите Go на вашу ОС
2. Выполните `go version` и `go env`
3. Создайте первый проект: `go mod init hello`
4. Настройте VS Code с расширением Go
5. Запустите `gofmt --help` — что делает этот инструмент?

## Резюме

Установка Go занимает пару минут. Рекомендуется использовать Go Modules для управления зависимостями. VS Code с расширением Go — отличная IDE для разработки. Ключевые переменные: GOPATH, GO111MODULE.
CONTENT
        ],

        [
            'title' => '1.3 Первая программа: Hello, World!',
            'slug' => 'go-m1-l3',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Первая программа: Hello, World!

## Теоретическая часть

### Структура Go-программы

```go
package main

import "fmt"

func main() {
    fmt.Println("Hello, World!")
}
```

**Разбор построчно:**

1. `package main` — объявление пакета. Программа должна начинаться с `package main`
2. `import "fmt"` — импорт пакета fmt (форматированный ввод/вывод)
3. `func main()` — точка входа в программу
4. `fmt.Println(...)` — вывод на экран с переводом строки

### Запуск программы

```bash
# Компиляция и запуск
go run main.go

# Только компиляция (создаёт бинарник)
go build -o myapp main.go
./myapp

# Кроссплатформенная компиляция
GOOS=linux GOARCH=amd64 go build -o myapp-linux
GOOS=windows GOARCH=amd64 go build -o myapp.exe
GOOS=darwin GOARCH=arm64 go build -o myapp-mac
```

### Форматирование кода

Go имеет встроенный форматтер `gofmt`:

```bash
# Форматировать файл
gofmt -w main.go

# Показать изменения (без записи)
gofmt -d main.go

# Форматировать весь проект
gofmt -w .
```

**Правила форматирования (автоматические):**
- Отступы: табуляция (не пробелы!)
- Фигурные скобки: opening на новой строке для функций
- Пробелы вокруг операторов

### Комментарии

```go
// Однострочный комментарий

/*
Многострочный
комментарий
*/

// Godoc комментарии (документация)
// ParseBool interprets a string as a boolean.
func ParseBool(str string) (bool, error) {
    // ...
}
```

### Пакеты и импорт

```go
// Импорт одного пакета
import "fmt"

// Импорт нескольких пакетов
import (
    "fmt"
    "os"
    "strings"
)

// Импорт с псевдонимом
import (
    f "fmt"
    myos "os"
)

// Импорт всех пакетов из директории (не рекомендуется!)
import . "fmt"
```

### Примеры программ

**Простой вывод:**
```go
package main

import "fmt"

func main() {
    fmt.Println("Привет, Go!")
    fmt.Printf("Версия: %s\n", "1.0")
    fmt.Print("Без перевода строки\n")
}
```

**Арифметика:**
```go
package main

import "fmt"

func main() {
    a, b := 10, 3
    fmt.Printf("%d + %d = %d\n", a, b, a+b)
    fmt.Printf("%d - %d = %d\n", a, b, a-b)
    fmt.Printf("%d * %d = %d\n", a, b, a*b)
    fmt.Printf("%d / %d = %d\n", a, b, a/b)
    fmt.Printf("%d %% %d = %d\n", a, b, a%b)
}
```

**Ввод данных:**
```go
package main

import (
    "fmt"
)

func main() {
    var name string
    fmt.Print("Введите имя: ")
    fmt.Scan(&name)
    fmt.Printf("Привет, %s!\n", name)
}
```

## Пример кода

```go
package main

import "fmt"

func main() {
    // Переменные
    name := "Go"
    version := 1.22
    isAwesome := true

    // Вывод
    fmt.Println("Язык:", name)
    fmt.Printf("Версия: %.1f\n", version)
    fmt.Printf("Крутое: %v\n", isAwesome)

    // Вычисления
    year := 2024
    founded := 2009
    age := year - founded
    fmt.Printf("Go уже %d лет!\n", age)
}
```

## Практические задания

1. Создайте программу "Hello, World!"
2. Добавьте арифметические операции
3. Попробуйте `gofmt` — форматирует ли он код?
4. Скомпилируйте бинарник: `go build -o hello main.go`
5. Попробуйте кроссплатформенную компиляцию

## Резюме

Go-программа начинается с `package main`, содержит `func main()` как точку входа. Импорт пакетов через `import`. Форматирование автоматическое через `gofmt`. Компиляция: `go run` (запуск) или `go build` (бинарник). Go создаёт статически скомпилированные бинарники без зависимостей.
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 2: ТИПЫ ДАННЫХ И ПЕРЕМЕННЫЕ
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '2.1 Переменные и константы',
            'slug' => 'go-m2-l1',
            'type' => 'text',
            'sort_order' => 3,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Переменные и константы

## Теоретическая часть

### Объявление переменных

Go提供 несколько способов объявления переменных:

```go
// 1. var с явным типом
var name string = "Go"

// 2. var с выводом типа (type inference)
var name = "Go"

// 3. Короткое объявление (:=) — только внутри функций
name := "Go"

// 4. Групповое объявление
var (
    name    string = "Go"
    version int    = 22
    pi      float64 = 3.14159
)
```

### Типы данных

| Тип | Описание | Пример |
|-----|----------|--------|
| `bool` | логический | `true`, `false` |
| `string` | строка | `"hello"` |
| `int`, `int8`, `int16`, `int32`, `int64` | целые | `42` |
| `uint`, `uint8`, `uint16`, `uint32`, `uint64` | беззнаковые | `42` |
| `float32`, `float64` | вещественные | `3.14` |
| `complex64`, `complex128` | комплексные | `1+2i` |
| `byte` | псевдоним uint8 | `'A'` |
| `rune` | псевдоним int32 (Unicode) | `'Привет'` |

### Нулевые значения

Каждый тип имеет нулевое значение:
```go
var i int       // 0
var f float64   // 0.0
var b bool      // false
var s string    // ""
var p *int      // nil
```

### Константы

```go
// Константа
const Pi = 3.14159

// Группа констант
const (
    StatusOK    = 200
    StatusError = 500
)

// Константа с iota (автоинкремент)
const (
    Sunday = iota   // 0
    Monday          // 1
    Tuesday         // 2
    Wednesday       // 3
    Thursday        // 4
    Friday          // 5
    Saturday        // 6
)

// iota с выражениями
const (
    _  = iota             // 0, пропускаем
    KB = 1 << (10 * iota) // 1 << 10 = 1024
    MB                    // 1 << 20 = 1048576
    GB                    // 1 << 30
    TB                    // 1 << 40
)
```

### Типизация и приведение

```go
// Явная типизация
var a int = 10
var b float64 = float64(a)  // явное приведение

// Неявная типизация
x := 10         // int
y := 3.14       // float64
s := "hello"    // string

// Конвертация типов
i := 42
f := float64(i)
s := strconv.Itoa(i)  // "42"
```

### Определение типа (type)

```go
// Псевдоним типа
type Meter float64
type Second float64

var distance Meter = 100.0
var time Second = 9.58

// Структурный тип
type UserID int
type Email string
```

## Пример кода

```go
package main

import "fmt"

func main() {
    // Разные способы объявления
    var a int = 10
    var b = 20
    c := 30

    fmt.Println(a, b, c)

    // Константы
    const Pi = 3.14159
    const Greeting = "Привет"

    // iota
    const (
        A = iota
        B
        C
    )
    fmt.Println(A, B, C) // 0 1 2

    // Байтовые размеры
    const (
        KB = 1 << (10 * iota)
        MB
        GB
    )
    fmt.Printf("1 KB = %d bytes\n", KB)
    fmt.Printf("1 MB = %d bytes\n", MB)
}
```

## Практические задания

1. Объявите переменные четырьмя способами
2. Создайте iota для единиц измерения (KB, MB, GB)
3. Попробуйте приведение типов: int → float64 → string
4. Создайте type для Temperature (float64)
5. Проверьте нулевые значения разных типов

## Резюме

Go提供 несколько способов объявления переменных: `var`, `:=`, групповое. Типы: bool, string, int/uint, float, complex. Константы через `const`, iota для автоматического инкремента. Go — строго типизированный: приведение типов явное.
CONTENT
        ],

        [
            'title' => '2.2 Операторы и выражения',
            'slug' => 'go-m2-l2',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Операторы и выражения

## Теоретическая часть

### Арифметические операторы

```go
a, b := 15, 4

a + b   // 19 (сложение)
a - b   // 11 (вычитание)
a * b   // 60 (умножение)
a / b   // 3 (целочисленное деление!)
a % b   // 3 (остаток от деления)
```

**Важно:** Целочисленное деление отбрасывает дробную часть!

```go
15 / 4   // 3 (не 3.75)
15.0 / 4 // 3.75 (вещественное деление)
```

### Операторы сравнения

```go
a == b   // равно
a != b   // не равно
a < b    // меньше
a > b    // больше
a <= b   // меньше или равно
a >= b   // больше или равно
```

Результат всегда `bool`:
```go
5 == 5   // true
5 != 3   // true
5 < 3    // false
```

### Логические операторы

```go
true && true    // true (И)
true || false   // true (ИЛИ)
!true           // false (НЕ)
```

### Побитовые операторы

```go
a & b   // AND
a | b   // OR
a ^ b   // XOR
a &^ b  // AND NOT (bit clear)
a << 2  // LEFT SHIFT (a * 4)
a >> 2  // RIGHT SHIFT (a / 4)
```

```go
// Примеры
5 & 3   // 1 (0101 & 0011 = 0001)
5 | 3   // 7 (0101 | 0011 = 0111)
5 ^ 3   // 6 (0101 ^ 0011 = 0110)
5 &^ 3  // 4 (0101 &~ 0011 = 0100)
5 << 2  // 20 (0101 << 2 = 010100)
20 >> 2 // 5 (010100 >> 2 = 0101)
```

### Операторы присваивания

```go
a = 5      // простое
a += 5     // a = a + 5
a -= 5     // a = a - 5
a *= 5     // a = a * 5
a /= 5     // a = a / 5
a %= 5     // a = a % 5
a &= 5     // a = a & 5
a |= 5     // a = a | 5
a ^= 5     // a = a ^ 5
a <<= 2    // a = a << 2
a >>= 2    // a = a >> 2
```

### Тернарный оператор

В Go **нет** тернарного оператора `? :`. Используйте `if`:

```go
// В других языках:
// result = condition ? a : b

// В Go:
var result int
if condition {
    result = a
} else {
    result = b
}

// Или короче:
result = a
if !condition {
    result = b
}
```

### Приоритет операторов

```
1. () [] ->             (самый высокий)
2. ! ^                  (унарные)
3. * / % << >> & &^     (умножение, битовые)
4. + - | ^              (сложение, битовые)
5. == != < <= > >=      (сравнение)
6. &&                   (логический AND)
7. ||                   (логический OR)
8. <- channel           (получение из канала)
9. = += -= *= /= %= &= |= ^= <<= >>=  (присваивание)
```

## Пример кода

```go
package main

import "fmt"

func main() {
    a, b := 15, 4

    fmt.Printf("%d + %d = %d\n", a, b, a+b)
    fmt.Printf("%d - %d = %d\n", a, b, a-b)
    fmt.Printf("%d * %d = %d\n", a, b, a*b)
    fmt.Printf("%d / %d = %d\n", a, b, a/b)
    fmt.Printf("%d %% %d = %d\n", a, b, a%b)

    // Побитовые
    fmt.Printf("%d & %d = %d\n", a, b, a&b)
    fmt.Printf("%d | %d = %d\n", a, b, a|b)
    fmt.Printf("%d ^ %d = %d\n", a, b, a^b)

    // Сравнение
    fmt.Printf("%d == %d: %v\n", a, b, a == b)
    fmt.Printf("%d != %d: %v\n", a, b, a != b)
    fmt.Printf("%d > %d: %v\n", a, b, a > b)
}
```

## Практические задания

1. Вычислите остаток от деления 17 на 5
2. Используйте побитовые операции для обмена двух чисел (без временной переменной)
3. Напишите программу, определяющую, является ли число чётным (через %)
4. Выполните побитовый сдвиг числа 8 влево на 2 позиции
5. Сравните результат целочисленного и вещественного деления

## Резюме

Go提供 все стандартные операторы: арифметические, сравнения, логические, побитовые, присваивания. Нет тернарного оператора — используйте `if`. Целочисленное деление отбрасывает дробную часть. Побитовые операторы полезны для работы с битовыми масками и флагами.
CONTENT
        ],

        [
            'title' => '2.3 Строки и форматирование',
            'slug' => 'go-m2-l3',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Строки и форматирование

## Теоретическая часть

### Создание строк

```go
// Обычная строка
s1 := "Hello, Go!"

// Сырая строка (raw string) — без escape-последовательностей
s2 := `Hello
World
No \n needed`

// Unicode
s3 := "Привет, мир!"
s4 := "Hello 🌍"
```

### Основные операции

```go
s := "Hello, World!"

// Длина (в байтах, НЕ в символах!)
len(s)  // 13

// Доступ к символу (байту)
s[0]    // 'H' (byte)

// Конкатенация
s1 + " " + s2

// Повторение
strings.Repeat("ab", 3)  // "ababab"

// Подстрока
s[0:5]  // "Hello"
s[7:]   // "World!"
s[:5]   // "Hello"
```

### Пакет strings

```go
import "strings"

s := "Hello, World!"

// Поиск
strings.Contains(s, "World")    // true
strings.HasPrefix(s, "Hello")   // true
strings.HasSuffix(s, "!")       // true
strings.Index(s, "World")       // 7
strings.Count(s, "l")           // 3

// Преобразование
strings.ToLower(s)      // "hello, world!"
strings.ToUpper(s)      // "HELLO, WORLD!"
strings.Title(s)        // "Hello, World!"
strings.TrimSpace(" x ")  // "x"
strings.Trim(s, "!")    // "Hello, World"

// Разделение и объединение
strings.Split("a,b,c", ",")    // ["a", "b", "c"]
strings.Join([]string{"a","b"}, "-")  // "a-b"
strings.SplitAfter("a,b,c", ",")  // ["a,", "b,", "c"]

// Замена
strings.Replace(s, "World", "Go", 1)  // "Hello, Go!"
strings.ReplaceAll(s, "l", "L")       // "HeLLo, WorLd!"
```

### Форматирование (fmt)

```go
// Println — с переводом строки
fmt.Println("Hello", "World")

// Printf — форматированный вывод
fmt.Printf("Name: %s, Age: %d\n", "Alice", 30)

// Sprintf — форматирование в строку
s := fmt.Sprintf("Name: %s", "Alice")

// Форматы:
// %s   строка
// %d   целое число
// %f   вещественное
// %v   значение (любой тип)
// %T   тип значения
// %q   строка в кавычках
// %x   hex
// %p   указатель
// %+v  структура с именами полей
// %#v  Go-синтаксис представления
```

### Конвертация строк

```go
import (
    "strconv"
    "fmt"
)

// Строка → число
i, err := strconv.Atoi("42")       // int
f, err := strconv.ParseFloat("3.14", 64)  // float64
b, err := strconv.ParseBool("true") // bool

// Число → строка
s := strconv.Itoa(42)              // "42"
s := strconv.FormatFloat(3.14, 'f', 2, 64)  // "3.14"
s := strconv.FormatBool(true)      // "true"
```

### Многострочные строки

```go
// Сырая строка (сохраняет переносы)
s1 := `Первая строка
Вторая строка
Третья строка`

// Конкатенация
s2 := "Первая строка\n" +
    "Вторая строка\n" +
    "Третья строка"

// Через fmt
s3 := fmt.Sprintf("Line 1\nLine 2\nLine 3")
```

## Пример кода

```go
package main

import (
    "fmt"
    "strings"
)

func main() {
    s := "Hello, Go World!"

    fmt.Printf("Длина: %d\n", len(s))
    fmt.Printf("Содержит 'Go': %v\n", strings.Contains(s, "Go"))
    fmt.Printf("Верхний регистр: %s\n", strings.ToUpper(s))
    fmt.Printf("Замена: %s\n", strings.Replace(s, "Go", "Golang", 1))

    words := strings.Fields(s)
    fmt.Printf("Слова: %v\n", words)

    // Форматирование
    name := "Alice"
    age := 30
    fmt.Printf("Имя: %s, Возраст: %d\n", name, age)
    fmt.Printf("Значение: %v, Тип: %T\n", name, name)
}
```

## Практические задания

1. Подсчитайте количество слов в строке
2. Проверьте, является ли строка палиндромом
3. Отформатируйте число с двумя знаками после запятой
4. Разделите строку по пробелам и выведите каждое слово с номером
5. Конвертируйте温度 из Цельсия в Фаренгейт

## Резюме

Строки в Go неизменяемые. `len()` возвращает байты, не символы. Пакет `strings`提供丰富的操作: поиск, замена, разделение. `fmt`提供格式ирование: Printf, Sprintf. `strconv` для конвертации типов. Сырые строки (backticks) сохраняют форматирование.
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 3: УПРАВЛЕНИЕ ПОТОКОМ
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '3.1 Условные операторы: if, switch',
            'slug' => 'go-m3-l1',
            'type' => 'text',
            'sort_order' => 6,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Условные операторы: if, switch

## Теоретическая часть

### if / else

```go
// Простой if
if condition {
    // ...
}

// if / else
if condition {
    // ...
} else {
    // ...
}

// if / else if / else
if condition1 {
    // ...
} else if condition2 {
    // ...
} else {
    // ...
}
```

### if с инициализацией

В Go можно объявить переменную перед условием:

```go
if num := 10; num > 5 {
    fmt.Println("Больше пяти")
}
// num недоступна здесь
```

### switch

```go
// Простой switch
switch day {
case "Monday":
    fmt.Println("Понедельник")
case "Tuesday":
    fmt.Println("Вторник")
case "Wednesday", "Thursday", "Friday":
    fmt.Println("Будний день")
default:
    fmt.Println("Выходной")
}
```

### switch с выражением

```go
switch {
case age < 18:
    fmt.Println("Ребёнок")
case age < 65:
    fmt.Println("Взрослый")
default:
    fmt.Println("Пенсионер")
}
```

### fallthrough

```go
switch n {
case 1:
    fmt.Println("Один")
    fallthrough  // продолжить к следующему case
case 2:
    fmt.Println("Два")  // выполнится даже если n == 1
case 3:
    fmt.Println("Три")
}
```

### switch с type assertion

```go
var x interface{} = "hello"

switch v := x.(type) {
case string:
    fmt.Printf("Строка: %s\n", v)
case int:
    fmt.Printf("Целое: %d\n", v)
case bool:
    fmt.Printf("Логическое: %v\n", v)
default:
    fmt.Printf("Неизвестный тип: %T\n", v)
}
```

### switch vs if

```go
// Если много вариантов → switch
switch x {
case 1: ...
case 2: ...
case 3: ...
}

// Если сложные условия → if
if x > 0 && x < 10 && y > 5 {
    // ...
}
```

## Пример кода

```go
package main

import "fmt"

func main() {
    age := 25

    // if с инициализацией
    if score := age * 2; score > 50 {
        fmt.Printf("Score: %d (высокий)\n", score)
    } else {
        fmt.Printf("Score: %d (низкий)\n", score)
    }

    // switch
    switch {
    case age < 18:
        fmt.Println("Несовершеннолетний")
    case age < 30:
        fmt.Println("Молодой")
    case age < 65:
        fmt.Println("Зрелый")
    default:
        fmt.Println("Пожилой")
    }
}
```

## Практические задания

1. Напишите программу-калькулятор через switch
2. Определите тип числа (чётное/нечётное/ноль)
3. Реализуйте конвертер температуры через if/switch
4. Используйте fallthrough для вывода всех чисел от 1 до 5
5. Создайте switch с type assertion для разных типов

## Резюме

`if` в Go может содержать инициализацию переменной. `switch` — мощная альтернатива цепочке `if/else if`. `fallthrough` продолжает выполнение к следующему case. Go не требует `break` в case (автоматически). switch с type assertion определяет тип interface{}.
CONTENT
        ],

        [
            'title' => '3.2 Циклы: for',
            'slug' => 'go-m3-l2',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Циклы: for

## Теоретическая часть

### Единственный цикл в Go

В Go есть **только один** цикл — `for`. Нет `while`, `do-while`, `foreach`.

### Классический for

```go
// Три выражения
for i := 0; i < 10; i++ {
    fmt.Println(i)
}

// Без инициализации
i := 0
for ; i < 10; i++ {
    // ...
}

// Без post-выражения (как while)
for i := 0; i < 10; {
    i++
}
```

### For как while

```go
// Бесконечный цикл
for {
    // ...
    break  // выход
}

// Условный цикл (аналог while)
for condition {
    // ...
}
```

### For range

```go
// Срезы и массивы
nums := []int{10, 20, 30}
for i, v := range nums {
    fmt.Printf("индекс: %d, значение: %d\n", i, v)
}

// Только значения
for _, v := range nums {
    fmt.Println(v)
}

// Только индексы
for i := range nums {
    fmt.Println(i)
}

// Строки (руны!)
for i, ch := range "Привет" {
    fmt.Printf("%d: %c (%U)\n", i, ch, ch)
}

// Карты
m := map[string]int{"a": 1, "b": 2}
for k, v := range m {
    fmt.Printf("%s: %d\n", k, v)
}
```

### Break, continue, goto

```go
// break — выход из цикла
for i := 0; i < 10; i++ {
    if i == 5 {
        break
    }
    fmt.Println(i)
}

// continue — пропуск итерации
for i := 0; i < 10; i++ {
    if i%2 == 0 {
        continue
    }
    fmt.Println(i) // только нечётные
}

// labeled break — выход из вложенного цикла
outer:
for i := 0; i < 5; i++ {
    for j := 0; j < 5; j++ {
        if i*5+j >= 10 {
            break outer
        }
        fmt.Printf("%d ", i*5+j)
    }
}
```

### Постфиксный increment

В Go нет `i++` как выражения — только как statement:

```go
i := 0
i++        // OK (statement)
// x := i++ // ОШИБКА! (не expression)
```

## Пример кода

```go
package main

import "fmt"

func main() {
    // Классический for
    for i := 0; i < 5; i++ {
        fmt.Printf("%d ", i)
    }
    fmt.Println()

    // For range по строке
    for i, ch := range "Go语言" {
        fmt.Printf("%d: %c (U+%04X)\n", i, ch, ch)
    }

    // Fibonacci
    a, b := 0, 1
    for i := 0; i < 10; i++ {
        fmt.Printf("%d ", a)
        a, b = b, a+b
    }
    fmt.Println()
}
```

## Практические задания

1. Выведите числа от 1 до 100, делящиеся на 3
2. Найдите сумму всех чисел от 1 до 1000
3. Выведите таблицу умножения на 5
4. Используйте range для подсчёта символов в строке
5. Реализуйте факториал через for

## Резюме

Go имеет только один цикл — `for`. Он может быть классическим, с условиями (while), или бесконечным. `range` итерирует по коллекциям. `break/continue` управляют потоком. `labeled break` для вложенных циклов. Нет `i++` как выражения — только как statement.
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 4: ФУНКЦИИ
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '4.1 Функции: объявление, параметры, возврат',
            'slug' => 'go-m4-l1',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Функции: объявление, параметры, возврат

## Теоретическая часть

### Объявление функции

```go
// Простая функция
func greet() {
    fmt.Println("Hello!")
}

// С параметрами
func greet(name string) {
    fmt.Printf("Hello, %s!\n", name)
}

// С возвращаемым значением
func add(a, b int) int {
    return a + b
}

// С несколькими возвращаемыми значениями
func divide(a, b float64) (float64, error) {
    if b == 0 {
        return 0, errors.New("деление на ноль")
    }
    return a / b, nil
}
```

### Множественные параметры одного типа

```go
// Параметры одного типа
func sum(a, b, c int) int {
    return a + b + c
}

// Или через запятую
func sum(nums ...int) int {  // variadic
    total := 0
    for _, n := range nums {
        total += n
    }
    return total
}
```

### Именованные возвращаемые значения

```go
func divide(a, b float64) (result float64, err error) {
    if b == 0 {
        err = errors.New("division by zero")
        return  // naked return
    }
    result = a / b
    return  // naked return
}
```

### Defer

`defer` откладывает выполнение функции до возврата:

```go
func readFile(filename string) {
    f, _ := os.Open(filename)
    defer f.Close()  // выполнится при возврате

    // работа с файлом
    // f.Close() автоматически вызовется здесь
}
```

**Стек defer:**
```go
func main() {
    defer fmt.Println("1")
    defer fmt.Println("2")
    defer fmt.Println("3")
}
// Вывод: 3, 2, 1 (LIFO)
```

### Closure (замыкание)

```go
func counter() func() int {
    count := 0
    return func() int {
        count++
        return count
    }
}

c := counter()
fmt.Println(c()) // 1
fmt.Println(c()) // 2
```

### Рекурсия

```go
func factorial(n int) int {
    if n <= 1 {
        return 1
    }
    return n * factorial(n-1)
}

fmt.Println(factorial(5)) // 120
```

## Пример кода

```go
package main

import (
    "errors"
    "fmt"
)

func divide(a, b float64) (float64, error) {
    if b == 0 {
        return 0, errors.New("деление на ноль")
    }
    return a / b, nil
}

func sum(nums ...int) int {
    total := 0
    for _, n := range nums {
        total += n
    }
    return total
}

func main() {
    result, err := divide(10, 3)
    if err != nil {
        fmt.Println("Ошибка:", err)
    } else {
        fmt.Printf("Результат: %.2f\n", result)
    }

    fmt.Println("Сумма:", sum(1, 2, 3, 4, 5))
}
```

## Практические задания

1. Напишите функцию возведения в степень
2. Реализуйте функцию с несколькими возвратами
3. Используйте defer для логирования входа/выхода из функции
4. Создайте closure-счётчик
5. Напишите рекурсивную функцию Фибоначчи

## Резюме

Функции в Go могут возвращать несколько значений. `defer` откладывает выполнение до возврата (LIFO). Closure — функция с захваченными переменными. Variadic functions (`...`) принимают произвольное число аргументов. Именованные возвраты позволяют использовать naked return.
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 5: СТРУКТУРЫ И МЕТОДЫ
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '5.1 Структуры: определение и использование',
            'slug' => 'go-m5-l1',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Структуры: определение и использование

## Теоретическая часть

### Определение структуры

```go
type User struct {
    Name    string
    Email   string
    Age     int
    isActive bool  // неэкспортируемое поле
}
```

### Создание экземпляра

```go
// Именованные поля (рекомендуется)
user := User{
    Name:  "Alice",
    Email: "alice@example.com",
    Age:   30,
}

// Позиционные (опасно!)
user := User{"Alice", "alice@example.com", 30}

// Пустая структура
var user User

// С указателем
user := &User{Name: "Alice"}
```

### Доступ к полям

```go
fmt.Println(user.Name)   // "Alice"
user.Age = 31            // изменение
fmt.Println(user.Email)  // "alice@example.com"
```

### Встраивание структур (embedding)

```go
type Address struct {
    City    string
    Country string
}

type User struct {
    Name    string
    Address  // встраивание
}

user := User{
    Name: "Alice",
    Address: Address{
        City:    "Moscow",
        Country: "Russia",
    },
}

fmt.Println(user.City)    // "Moscow" ( promoted )
fmt.Println(user.Address.City)  // тоже работает
```

### Анонимные структуры

```go
// Одноразовые структуры
point := struct {
    X, Y int
}{
    X: 10,
    Y: 20,
}
fmt.Println(point.X)
```

### Сравнение структур

```go
u1 := User{Name: "Alice", Age: 30}
u2 := User{Name: "Alice", Age: 30}

u1 == u2  // true (если все поля comparable)
```

## Пример кода

```go
package main

import "fmt"

type Point struct {
    X, Y float64
}

type Rectangle struct {
    TopLeft     Point
    BottomRight Point
}

func (r Rectangle) Area() float64 {
    width := r.BottomRight.X - r.TopLeft.X
    height := r.BottomRight.Y - r.TopLeft.Y
    return width * height
}

func main() {
    rect := Rectangle{
        TopLeft:     Point{X: 0, Y: 10},
        BottomRight: Point{X: 10, Y: 0},
    }
    fmt.Printf("Площадь: %.0f\n", rect.Area())
}
```

## Практические задания

1. Создайте структуру Person с полями Name, Age, Email
2. Реализуйте метод String() для красивого вывода
3. Используйте embedding для создания Employee (Person + Company)
4. Создайте слайс структур и отсортируйте по полю
5. Сравните две структуры на равенство

## Резюме

Структуры — основной способ группировки данных в Go. Поля с заглавной буквы экспортируются. Embedding обеспечивает «наследование» без классов. Структуры comparable (если все поля comparable). Анонимные структуры для одноразовых объектов.
CONTENT
        ],

        [
            'title' => '5.2 Методы и интерфейсы',
            'slug' => 'go-m5-l2',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Методы и интерфейсы

## Теоретическая часть

### Методы на структурах

```go
type Rectangle struct {
    Width, Height float64
}

// Метод (receiver)
func (r Rectangle) Area() float64 {
    return r.Width * r.Height
}

// Метод с указателем (может изменять)
func (r *Rectangle) Scale(factor float64) {
    r.Width *= factor
    r.Height *= factor
}
```

### Receiver: value vs pointer

```go
// Value receiver — копия (не изменяет оригинал)
func (r Rectangle) Area() float64 { ... }

// Pointer receiver — указатель (изменяет оригинал)
func (r *Rectangle) Scale(f float64) { ... }
```

**Правило:** если метод изменяет состояние — pointer receiver.

### Интерфейсы

```go
// Определение интерфейса
type Shape interface {
    Area() float64
    Perimeter() float64
}

// Реализация (неявная!)
type Circle struct {
    Radius float64
}

func (c Circle) Area() float64 {
    return math.Pi * c.Radius * c.Radius
}

func (c Circle) Perimeter() float64 {
    return 2 * math.Pi * c.Radius
}

// Circle реализует Shape (неявно!)
```

### Полиморфизм через интерфейсы

```go
func printShapeInfo(s Shape) {
    fmt.Printf("Площадь: %.2f, Периметр: %.2f\n",
        s.Area(), s.Perimeter())
}

circle := Circle{Radius: 5}
rect := Rectangle{Width: 4, Height: 6}

printShapeInfo(circle)  // работает
printShapeInfo(rect)     // работает
```

### Пустой интерфейс

```go
// interface{} — принимает любой тип
func printAny(v interface{}) {
    fmt.Printf("Тип: %T, Значение: %v\n", v, v)
}

printAny(42)         // int: 42
printAny("hello")    // string: hello
printAny(true)       // bool: true
```

### Type assertion

```go
var i interface{} = "hello"

// Без проверки (может паниковать!)
s := i.(string)

// С проверкой
s, ok := i.(string)
if ok {
    fmt.Println(s)
}

// Type switch
switch v := i.(type) {
case string:
    fmt.Println("Строка:", v)
case int:
    fmt.Println("Целое:", v)
}
```

### Интерфейсы в标准ной библиотеке

```go
// io.Reader
type Reader interface {
    Read(p []byte) (n int, err error)
}

// io.Writer
type Writer interface {
    Write(p []byte) (n int, err error)
}

// fmt.Stringer
type Stringer interface {
    String() string
}
```

## Пример кода

```go
package main

import (
    "fmt"
    "math"
)

type Shape interface {
    Area() float64
}

type Circle struct {
    Radius float64
}

func (c Circle) Area() float64 {
    return math.Pi * c.Radius * c.Radius
}

type Rectangle struct {
    Width, Height float64
}

func (r Rectangle) Area() float64 {
    return r.Width * r.Height
}

func totalArea(shapes ...Shape) float64 {
    total := 0.0
    for _, s := range shapes {
        total += s.Area()
    }
    return total
}

func main() {
    c := Circle{Radius: 5}
    r := Rectangle{Width: 4, Height: 6}

    fmt.Printf("Circle: %.2f\n", c.Area())
    fmt.Printf("Rectangle: %.2f\n", r.Area())
    fmt.Printf("Total: %.2f\n", totalArea(c, r))
}
```

## Практические задания

1. Создайте интерфейс `Stringer` с методом `String() string`
2. Реализуйте его для自己的 структуры
3. Создайте интерфейс `Comparable` с методом `Compare(other) int`
4. Используйте type assertion для определения типа
5. Создайте интерфейс `Reader` для чтения данных

## Резюме

Методы привязаны к типам через receiver (value или pointer). Интерфейсы определяются неявно — если тип имеет все методы интерфейса, он его реализует. Пустой интерфейс `interface{}` принимает любой тип. Type assertion проверяет тип во время выполнения.
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 6: ОБРАБОТКА ОШИБОК
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '6.1 Обработка ошибок в Go',
            'slug' => 'go-m6-l1',
            'type' => 'text',
            'sort_order' => 11,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Обработка ошибок в Go

## Теоретическая часть

### Философия Go

В Go ошибки — это **значения**, а не исключения. Функции возвращают `(result, error)`.

```go
result, err := someFunction()
if err != nil {
    // обработка ошибки
    return err
}
// использование result
```

### Интерфейс error

```go
type error interface {
    Error() string
}
```

### Создание ошибок

```go
import "errors"

// Простая ошибка
err := errors.New("something went wrong")

// Форматированная ошибка
err := fmt.Errorf("invalid input: %s", input)

// Пользовательская ошибка
type ValidationError struct {
    Field   string
    Message string
}

func (e *ValidationError) Error() string {
    return fmt.Sprintf("%s: %s", e.Field, e.Message)
}

err := &ValidationError{Field: "email", Message: "invalid format"}
```

### Паттерн обработки ошибок

```go
func process() error {
    data, err := readData()
    if err != nil {
        return fmt.Errorf("readData failed: %w", err)  // wrapping
    }

    err = validate(data)
    if err != nil {
        return fmt.Errorf("validation failed: %w", err)
    }

    err = save(data)
    if err != nil {
        return fmt.Errorf("save failed: %w", err)
    }

    return nil
}
```

### wrapping ошибок

```go
// %w создаёт цепочку ошибок
err := fmt.Errorf("database: %w", originalErr)

// Проверка типа ошибки
var validationErr *ValidationError
if errors.As(err, &validationErr) {
    fmt.Println("Validation error:", validationErr.Field)
}

// Проверка конкретной ошибки
if errors.Is(err, sql.ErrNoRows) {
    fmt.Println("Запись не найдена")
}
```

### Panic и Recover

```go
// Panic — фатальная ошибка (используйте осторожно!)
func mustParse(s string) int {
    n, err := strconv.Atoi(s)
    if err != nil {
        panic(err)  // остановка программы
    }
    return n
}

// Recover — перехват паники
func safeDivision(a, b int) (result int, err error) {
    defer func() {
        if r := recover(); r != nil {
            err = fmt.Errorf("recovered: %v", r)
        }
    }()
    return a / b, nil
}
```

### Best practices

```go
// ✓ Проверяйте ошибки!
result, err := doSomething()
if err != nil {
    return err  // НЕ игнорируйте!
}

// ✓ Оборачивайте ошибки с контекстом
return fmt.Errorf("process failed: %w", err)

// ✓ Используйте errors.Is/errors.As для проверки
if errors.Is(err, os.ErrNotExist) {
    // файл не найден
}

// ✗ НЕ делайте так!
result, _ := doSomething()  // игнорирование ошибки!
```

## Пример кода

```go
package main

import (
    "errors"
    "fmt"
    "os"
)

var (
    ErrNotFound   = errors.New("not found")
    ErrPermission = errors.New("permission denied")
)

func readFile(path string) ([]byte, error) {
    data, err := os.ReadFile(path)
    if err != nil {
        if os.IsNotExist(err) {
            return nil, fmt.Errorf("%w: %s", ErrNotFound, path)
        }
        return nil, fmt.Errorf("read failed: %w", err)
    }
    return data, nil
}

func main() {
    data, err := readFile("config.json")
    if err != nil {
        if errors.Is(err, ErrNotFound) {
            fmt.Println("Файл не найден, используем default")
        } else {
            fmt.Println("Ошибка:", err)
        }
        return
    }
    fmt.Println("Данные:", string(data))
}
```

## Практические задания

1. Создайте自己的 ошибки с помощью errors.New
2. Оберните ошибку с контекстом через fmt.Errorf
3. Используйте errors.Is для проверки конкретной ошибки
4. Создайте тип ошибки с полями
5. Реализуйте panic/recover для безопасного деления

## Резюме

Ошибки в Go — это значения, возвращаемые функциями. `if err != nil` — стандартная проверка. `fmt.Errorf` с `%w` оборачивает ошибки с контекстом. `errors.Is/As` проверяют тип ошибки. Panic/recover для фатальных ошибок. Всегда проверяйте ошибки!
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 7: СБОРКА МУСОРА И УКАЗАТЕЛИ
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '7.1 Указатели и сборка мусора',
            'slug' => 'go-m7-l1',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Указатели и сборка мусора

## Теоретическая часть

### Указатели в Go

Указатель — переменная, хранящая адрес другой переменной.

```go
x := 10
p := &x       // p — указатель на x
fmt.Println(*p)  // 10 (разыменование)
*p = 20       // изменяем x через указатель
fmt.Println(x)   // 20
```

### Операции с указателями

```go
&  // получить адрес переменны
*  // разыменовать указатель

var p *int    // nil указатель
p = &x       // присвоить адрес
```

### Указатели vs Копии

```go
// Копия (value)
func incrementByValue(n int) {
    n++
}

// Указатель (pointer)
func incrementByPointer(n *int) {
    *n++
}

x := 5
incrementByValue(x)   // x = 5 (без изменений)
incrementByPointer(&x) // x = 6
```

### Сборка мусора (GC)

Go использует **конкурентный сборщик мусора**:

```go
// Выделение памяти
p := new(int)      // указатель на zero-valued int
s := new([]int)    // указатель на nil slice

// Создание через make (для slice, map, channel)
s := make([]int, 10)
m := make(map[string]int)
ch := make(chan int)
```

### new vs make

```go
// new(T) — выделяет память, возвращает *T
p := new(int)    // *int = nil? Нет, *int указывает на 0
p = new(string)  // *string указывает на ""

// make(T, args) — создаёт и инициализирует (для complex types)
s := make([]int, 5)      // []int{0,0,0,0,0}
m := make(map[string]int) // пустая map
ch := make(chan int)       // unbuffered channel
```

### Мусоросборщик

```go
// GC автоматически очищает неиспользуемую память
func leakyFunction() {
    huge := make([]byte, 10<<20) // 10MB
    _ = huge
    // huge становится недостижимым после возврата
    // GC очистит память
}

// Принудительный вызов GC (редко нужен!)
runtime.GC()

// Статистика GC
var m runtime.MemStats
runtime.ReadMemStats(&m)
fmt.Printf("Alloc = %v MiB\n", m.Alloc/1024/1024)
```

### Опасности указателей

```go
// Nil pointer dereference — паника!
var p *int
fmt.Println(*p)  // PANIC!

// Всегда проверяйте!
if p != nil {
    fmt.Println(*p)
}

// Множественное разыменование (опасно)
p2 := &p
fmt.Println(**p2)  // может паниковать дважды
```

## Пример кода

```go
package main

import (
    "fmt"
    "runtime"
)

func increment(n *int) {
    *n++
}

func main() {
    x := 10
    fmt.Println("До:", x)

    increment(&x)
    fmt.Println("После:", x)

    // Статистика памяти
    var m runtime.MemStats
    runtime.ReadMemStats(&m)
    fmt.Printf("Выделено памяти: %v MiB\n", m.Alloc/1024/1024)
}
```

## Практические задания

1. Создайте указатель и разменуйте его
2. Напишите функцию, принимающую указатель и изменяющую значение
3. Сравните работу с value и pointer receiver
4. Проверьте статистику GC через runtime.MemStats
5. Создайте memory leak и посмотрите, как GC его обрабатывает

## Резюме

Указатели в Go безопаснее чем в C (нет арифметики указателей). `&` — адрес, `*` — разыменование. Сборка мусора автоматическая и конкурентная. `new` для выделения памяти, `make` для complex types (slice, map, channel). Всегда проверяйте nil перед разыменованием.
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 8: СБОРКИ МУСОРА И СТРУКТУРЫ ДАННЫХ
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '8.1 Срезы (slices) и карты (maps)',
            'slug' => 'go-m8-l1',
            'type' => 'text',
            'sort_order' => 13,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Срезы (slices) и карты (maps)

## Теоретическая часть

### Срезы (Slices)

Срез — это динамический массив с гибкой длиной.

```go
// Создание среза
s1 := []int{1, 2, 3, 4, 5}
s2 := make([]int, 5)        // [0 0 0 0 0]
s3 := make([]int, 0, 10)   // capacity 10, length 0

// Длина и ёмкость
len(s1)  // 5
cap(s1)  // 5

// Добавление элементов
s1 = append(s1, 6)

// Срезы (slicing)
s1[1:3]   // [2 3]
s1[:3]    // [1 2 3]
s1[2:]    // [3 4 5]

// Копирование
s4 := make([]int, len(s1))
copy(s4, s1)

// Удаление
s1 = append(s1[:2], s1[3:]...)  // удалить индекс 2
```

### Карта (Maps)

Карта — ассоциативный массив (hash table).

```go
// Создание карты
m1 := map[string]int{
    "alice": 30,
    "bob":   25,
}

m2 := make(map[string]int)

// Добавление/обновление
m2["charlie"] = 35

// Получение значения
age := m2["charlie"]

// Проверка существования
age, ok := m2["dave"]
if ok {
    fmt.Println(age)
} else {
    fmt.Println("не найдено")
}

// Удаление
delete(m2, "charlie")

// Длина
len(m2)
```

### Срезы: append и capacity

```go
s := make([]int, 0, 2)
fmt.Println(len(s), cap(s))  // 0 2

s = append(s, 1)
s = append(s, 2)
fmt.Println(len(s), cap(s))  // 2 2

s = append(s, 3)  // перераспределение!
fmt.Println(len(s), cap(s))  // 3 4 (ёмкость удвоилась)
```

### Паттерны с картами

```go
// Подсчёт частоты
func countWords(text string) map[string]int {
    words := strings.Fields(text)
    freq := make(map[string]int)
    for _, word := range words {
        freq[word]++
    }
    return freq
}

// Множество (set)
set := make(map[string]bool)
set["apple"] = true
set["banana"] = true

// Проверка принадлежности
if set["apple"] {
    fmt.Println("яблоко в множестве")
}
```

## Пример кода

```go
package main

import "fmt"

func main() {
    // Срезы
    nums := []int{5, 3, 1, 4, 2}
    fmt.Println("Исходный:", nums)

    // Добавление
    nums = append(nums, 6)
    fmt.Println("После append:", nums)

    // Срез
    fmt.Println("Срез [1:3]:", nums[1:3])

    // Копия
    numsCopy := make([]int, len(nums))
    copy(numsCopy, nums)

    // Карты
    scores := map[string]int{
        "Alice": 95,
        "Bob":   87,
        "Charlie": 92,
    }

    // Обновление
    scores["Bob"] = 90

    // Добавление
    scores["Dave"] = 88

    // Удаление
    delete(scores, "Charlie")

    fmt.Println("Оценки:", scores)
}
```

## Практические задания

1. Создайте срез и добавьте 5 элементов через append
2. Удалите элемент из среза по индексу
3. Создайте карту для подсчёта частоты символов в строке
4. Реализуйте функцию-множество (set) с методами Add/Remove/Has
5. Сравните производительность среза vs массива

## Резюме

Срезы — динамические массивы с `append`. Карты — ассоциативные массивы с `make(map[K]V)`. `len/cap` для срезов. `delete` для карт. Проверка существования: `v, ok := m[key]`. Срезы перераспределяют память при превышении capacity.
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 9: CONCURRENCY
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '9.1 Goroutines и Channels',
            'slug' => 'go-m9-l1',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Goroutines и Channels

## Теоретическая часть

### Goroutines

Goroutine — лёгкий поток выполнения (меньше 2KB памяти).

```go
func worker(id int) {
    fmt.Printf("Worker %d starting\n", id)
    time.Sleep(time.Second)
    fmt.Printf("Worker %d done\n", id)
}

// Запуск goroutine
go worker(1)
go worker(2)
go worker(3)

// Главная goroutine завершается сразу!
// Нужны каналы или sync.WaitGroup
```

### WaitGroup

```go
var wg sync.WaitGroup

for i := 0; i < 5; i++ {
    wg.Add(1)
    go func(id int) {
        defer wg.Done()
        fmt.Printf("Worker %d\n", id)
    }(i)
}

wg.Wait()  // ждём завершения всех
```

### Channels (каналы)

Канал — средство общения между goroutines.

```go
// Создание канала
ch := make(chan int)      // unbuffered
ch := make(chan int, 10)  // buffered (ёмкость 10)

// Отправка
ch <- 42

// Получение
value := <-ch

// Закрытие
close(ch)
```

### Unbuffered channels

```go
func producer(ch chan<- int) {
    for i := 0; i < 5; i++ {
        ch <- i  // блокируется до получения
    }
    close(ch)
}

func consumer(ch <-chan int) {
    for v := range ch {
        fmt.Println(v)
    }
}

ch := make(chan int)
go producer(ch)
consumer(ch)
```

### Buffered channels

```go
ch := make(chan int, 3)  // ёмкость 3

ch <- 1  // не блокируется
ch <- 2  // не блокируется
ch <- 3  // не блокируется
// ch <- 4  // блокируется (буфер полон)
```

### Select

```go
select {
case msg := <-ch1:
    fmt.Println("Получено из ch1:", msg)
case msg := <-ch2:
    fmt.Println("Получено из ch2:", msg)
case ch3 <- 42:
    fmt.Println("Отправлено в ch3")
case <-time.After(time.Second):
    fmt.Println("Таймаут")
default:
    fmt.Println("Нет данных")
}
```

### Fan-out/Fan-in

```go
// Fan-out: одна горутина → много
func fanOut(input <-chan int, workers int) []<-chan int {
    channels := make([]<-chan int, workers)
    for i := 0; i < workers; i++ {
        channels[i] = process(input)
    }
    return channels
}

// Fan-in: много горутин → одна
func fanIn(channels ...<-chan int) <-chan int {
    var wg sync.WaitGroup
    merged := make(chan int)

    for _, ch := range channels {
        wg.Add(1)
        go func(c <-chan int) {
            defer wg.Done()
            for v := range c {
                merged <- v
            }
        }(ch)
    }

    go func() {
        wg.Wait()
        close(merged)
    }()

    return merged
}
```

## Пример кода

```go
package main

import (
    "fmt"
    "sync"
)

func main() {
    ch := make(chan int)
    var wg sync.WaitGroup

    // Продюсер
    wg.Add(1)
    go func() {
        defer wg.Done()
        defer close(ch)
        for i := 0; i < 10; i++ {
            ch <- i
        }
    }()

    // Консюмеры
    for i := 0; i < 3; i++ {
        wg.Add(1)
        go func(id int) {
            defer wg.Done()
            for v := range ch {
                fmt.Printf("Worker %d: %d\n", id, v)
            }
        }(i)
    }

    wg.Wait()
}
```

## Практические задания

1. Запустите 5 goroutines с WaitGroup
2. Создайте producer-consumer через канал
3. Реализуйте fan-out/fan-in паттерн
4. Используйте select с таймаутом
5. Создайте паттерн "pinger-pong"

## Резюме

Goroutines — лёгкие потоки (< 2KB). Channels — средство общения (unbuffered/buffered). Select мультиплексирует каналы. WaitGroup синхронизирует горутины. Fan-out/fan-in для параллельной обработки. Go делает concurrency простым и безопасным.
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 10: ТЕСТИРОВАНИЕ
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '10.1 Тестирование в Go',
            'slug' => 'go-m10-l1',
            'type' => 'text',
            'sort_order' => 15,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Тестирование в Go

## Теоретическая часть

### Структура теста

```go
// math_test.go
package math

import "testing"

func TestAdd(t *testing.T) {
    result := Add(2, 3)
    if result != 5 {
        t.Errorf("Add(2, 3) = %d; want 5", result)
    }
}
```

### Запуск тестов

```bash
# Все тесты в пакете
go test

# Конкретный тест
go test -run TestAdd

# С verbose выводом
go test -v

# С покрытием
go test -cover

# Бенчмарки
go test -bench=.
```

### Table-driven tests

```go
func TestAdd(t *testing.T) {
    tests := []struct {
        name     string
        a, b     int
        expected int
    }{
        {"positive", 2, 3, 5},
        {"negative", -1, -2, -3},
        {"zero", 0, 0, 0},
        {"mixed", -1, 1, 0},
    }

    for _, tt := range tests {
        t.Run(tt.name, func(t *testing.T) {
            result := Add(tt.a, tt.b)
            if result != tt.expected {
                t.Errorf("Add(%d, %d) = %d; want %d",
                    tt.a, tt.b, result, tt.expected)
            }
        })
    }
}
```

### Subtests

```go
func TestString(t *testing.T) {
    t.Run("contains", func(t *testing.T) {
        if !strings.Contains("hello", "ell") {
            t.Error("expected true")
        }
    })

    t.Run("not contains", func(t *testing.T) {
        if strings.Contains("hello", "xyz") {
            t.Error("expected false")
        }
    })
}
```

### Тестирование ошибок

```go
func TestDivide(t *testing.T) {
    _, err := Divide(10, 0)
    if err == nil {
        t.Error("expected error for division by zero")
    }

    result, err := Divide(10, 2)
    if err != nil {
        t.Errorf("unexpected error: %v", err)
    }
    if result != 5 {
        t.Errorf("got %f, want 5", result)
    }
}
```

### Mocking и dependency injection

```go
// Интерфейс для тестирования
type UserRepo interface {
    GetUser(id int) (*User, error)
}

// Реализация
type PostgresUserRepo struct {
    db *sql.DB
}

// Тест с моком
type MockUserRepo struct {
    users map[int]*User
}

func (m *MockUserRepo) GetUser(id int) (*User, error) {
    user, ok := m.users[id]
    if !ok {
        return nil, errors.New("not found")
    }
    return user, nil
}

func TestGetUser(t *testing.T) {
    mock := &MockUserRepo{
        users: map[int]*User{1: {Name: "Alice"}},
    }
    user, err := mock.GetUser(1)
    if err != nil {
        t.Fatal(err)
    }
    if user.Name != "Alice" {
        t.Errorf("got %s, want Alice", user.Name)
    }
}
```

### TestMain

```go
func TestMain(m *testing.M) {
    // Setup
    db := setupTestDB()
    defer db.Close()

    // Запуск тестов
    code := m.Run()

    // Teardown
    os.Exit(code)
}
```

### Бенчмарки

```go
func BenchmarkAdd(b *testing.B) {
    for i := 0; i < b.N; i++ {
        Add(2, 3)
    }
}

func BenchmarkAddParallel(b *testing.B) {
    b.RunParallel(func(pb *testing.PB) {
        for pb.Next() {
            Add(2, 3)
        }
    })
}
```

## Пример кода

```go
// math.go
package math

func Add(a, b int) int {
    return a + b
}

func Divide(a, b float64) (float64, error) {
    if b == 0 {
        return 0, errors.New("division by zero")
    }
    return a / b, nil
}

// math_test.go
package math

import "testing"

func TestAdd(t *testing.T) {
    if Add(2, 3) != 5 {
        t.Error("Add(2, 3) should be 5")
    }
}

func TestDivide(t *testing.T) {
    result, err := Divide(10, 2)
    if err != nil {
        t.Fatal(err)
    }
    if result != 5 {
        t.Errorf("got %f, want 5", result)
    }
}
```

## Практические задания

1. Напишите table-driven test для функции factorial
2. Создайте mock для интерфейса
3. Напишите benchmark для своей функции
4. Используйте t.Run для subtests
5. Настройте TestMain для setup/teardown

## Резюме

Тесты в Go — файлы `_test.go`. Table-driven tests — стандартный паттерн. `t.Run` для subtests. Бенчмарки через `Benchmark*`. Mocking через интерфейсы и dependency injection. `go test -cover` для покрытия кода. `TestMain` для глобального setup.
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 11: ВЕБ-РАЗРАБОТКА
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '11.1 HTTP-сервер и маршрутизация',
            'slug' => 'go-m11-l1',
            'type' => 'text',
            'sort_order' => 16,
            'is_free' => false,
            'content' => <<<'CONTENT'
# HTTP-сервер и маршрутизация

## Теоретическая часть

### Простой HTTP-сервер

```go
package main

import (
    "fmt"
    "net/http"
)

func main() {
    http.HandleFunc("/", func(w http.ResponseWriter, r *http.Request) {
        fmt.Fprintf(w, "Hello, %s!", r.URL.Path[1:])
    })

    http.HandleFunc("/about", func(w http.ResponseWriter, r *http.Request) {
        fmt.Fprintln(w, "About page")
    })

    fmt.Println("Server starting on :8080")
    http.ListenAndServe(":8080", nil)
}
```

### Маршрутизация

```go
// Стандартная маршрутизация
http.HandleFunc("/", homeHandler)
http.HandleFunc("/users", usersHandler)
http.HandleFunc("/users/", userHandler)  // с параметром

// Использование внешнего роутера (gorilla/mux)
r := mux.NewRouter()
r.HandleFunc("/", homeHandler).Methods("GET")
r.HandleFunc("/users", createHandler).Methods("POST")
r.HandleFunc("/users/{id}", getUserHandler).Methods("GET")
```

### Обработка запросов

```go
func handler(w http.ResponseWriter, r *http.Request) {
    // Метод
    fmt.Println(r.Method)  // GET, POST, PUT, DELETE

    // URL
    fmt.Println(r.URL.Path)
    fmt.Println(r.URL.Query().Get("name"))

    // Заголовки
    contentType := r.Header.Get("Content-Type")

    // Тело запроса
    body, err := io.ReadAll(r.Body)
    defer r.Body.Close()

    // Отправка ответа
    w.Header().Set("Content-Type", "application/json")
    w.WriteHeader(http.StatusOK)
    json.NewEncoder(w).Encode(map[string]string{"status": "ok"})
}
```

### Middleware

```go
func loggingMiddleware(next http.Handler) http.Handler {
    return http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
        start := time.Now()
        next.ServeHTTP(w, r)
        log.Printf("%s %s %v", r.Method, r.URL.Path, time.Since(start))
    })
}

func authMiddleware(next http.Handler) http.Handler {
    return http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
        token := r.Header.Get("Authorization")
        if token == "" {
            http.Error(w, "Unauthorized", http.StatusUnauthorized)
            return
        }
        next.ServeHTTP(w, r)
    })
}

// Использование
http.Handle("/", loggingMiddleware(authMiddleware(myHandler)))
```

### JSON API

```go
type User struct {
    ID    int    `json:"id"`
    Name  string `json:"name"`
    Email string `json:"email"`
}

func createUser(w http.ResponseWriter, r *http.Request) {
    var user User
    if err := json.NewDecoder(r.Body).Decode(&user); err != nil {
        http.Error(w, err.Error(), http.StatusBadRequest)
        return
    }

    // Сохранение в БД...
    user.ID = 1

    w.Header().Set("Content-Type", "application/json")
    w.WriteHeader(http.StatusCreated)
    json.NewEncoder(w).Encode(user)
}
```

### Статические файлы

```go
// Обслуживание статических файлов
fs := http.FileServer(http.Dir("./static"))
http.Handle("/static/", http.StripPrefix("/static/", fs))
```

## Пример кода

```go
package main

import (
    "encoding/json"
    "log"
    "net/http"
)

type Response struct {
    Status  string `json:"status"`
    Message string `json:"message"`
}

func main() {
    http.HandleFunc("/", func(w http.ResponseWriter, r *http.Request) {
        json.NewEncoder(w).Encode(Response{
            Status:  "ok",
            Message: "Hello, Go!",
        })
    })

    log.Println("Server on :8080")
    log.Fatal(http.ListenAndServe(":8080", nil))
}
```

## Практические задания

1. Создайте HTTP-сервер с маршрутами /, /about, /contact
2. Реализуйте CRUD API для пользователей
3. Добавьте middleware для логирования
4. Реализуйте аутентификацию через JWT
5. Раздайте статические файлы

## Резюме

net/http — стандартная библиотека для HTTP. `HandleFunc` для маршрутизации. Middleware для перехвата запросов. JSON API через `json.Encode/Decode`. Статические файлы через `FileServer`. Gorilla/mux для продвинутой маршрутизации.
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 12: РАБОТА С БАЗОЙ ДАННЫХ
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '12.1 database/sql и SQL-запросы',
            'slug' => 'go-m12-l1',
            'type' => 'text',
            'sort_order' => 17,
            'is_free' => false,
            'content' => <<<'CONTENT'
# database/sql и SQL-запросы

## Теоретическая часть

### Подключение к базе данных

```go
import (
    "database/sql"
    _ "github.com/lib/pq"  // PostgreSQL driver
)

db, err := sql.Open("postgres", "user=postgres dbname=test sslmode=disable")
if err != nil {
    log.Fatal(err)
}
defer db.Close()

// Проверка соединения
if err := db.Ping(); err != nil {
    log.Fatal(err)
}
```

### Выполнение запросов

```go
// Exec — для INSERT/UPDATE/DELETE
result, err := db.Exec("INSERT INTO users (name, email) VALUES ($1, $2)",
    "Alice", "alice@example.com")
if err != nil {
    log.Fatal(err)
}
id, _ := result.LastInsertId()
affected, _ := result.RowsAffected()

// QueryRow — один row
var name string
err = db.QueryRow("SELECT name FROM users WHERE id = $1", 1).Scan(&name)

// Query — много rows
rows, err := db.Query("SELECT id, name FROM users")
if err != nil {
    log.Fatal(err)
}
defer rows.Close()

for rows.Next() {
    var id int
    var name string
    rows.Scan(&id, &name)
    fmt.Printf("%d: %s\n", id, name)
}
```

### Prepared Statements

```go
stmt, err := db.Prepare("INSERT INTO users (name, email) VALUES ($1, $2)")
if err != nil {
    log.Fatal(err)
}
defer stmt.Close()

// Многократное использование
stmt.Exec("Alice", "alice@example.com")
stmt.Exec("Bob", "bob@example.com")
```

### Транзакции

```go
tx, err := db.Begin()
if err != nil {
    log.Fatal(err)
}
defer tx.Rollback()

_, err = tx.Exec("UPDATE accounts SET balance = balance - $1 WHERE id = $2", 100, 1)
if err != nil {
    log.Fatal(err)
}

_, err = tx.Exec("UPDATE accounts SET balance = balance + $1 WHERE id = $2", 100, 2)
if err != nil {
    log.Fatal(err)
}

err = tx.Commit()
```

### Connection Pool

```go
db.SetMaxOpenConns(25)
db.SetMaxIdleConns(5)
db.SetConnMaxLifetime(5 * time.Minute)
```

## Пример кода

```go
package main

import (
    "database/sql"
    "fmt"
    "log"

    _ "github.com/lib/pq"
)

type User struct {
    ID    int
    Name  string
    Email string
}

func main() {
    db, err := sql.Open("postgres", "user=postgres dbname=test sslmode=disable")
    if err != nil {
        log.Fatal(err)
    }
    defer db.Close()

    // Создание таблицы
    db.Exec(`CREATE TABLE IF NOT EXISTS users (
        id SERIAL PRIMARY KEY,
        name VARCHAR(100),
        email VARCHAR(100)
    )`)

    // Вставка
    var id int
    err = db.QueryRow(
        "INSERT INTO users (name, email) VALUES ($1, $2) RETURNING id",
        "Alice", "alice@example.com",
    ).Scan(&id)
    fmt.Println("Created user:", id)

    // Чтение
    var user User
    err = db.QueryRow("SELECT id, name, email FROM users WHERE id = $1", id).
        Scan(&user.ID, &user.Name, &user.Email)
    fmt.Printf("User: %+v\n", user)
}
```

## Практические задания

1. Подключитесь к PostgreSQL и создайте таблицу
2. Реализуйте CRUD операции
3. Используйте транзакции для перевода денег
4. Настройте connection pool
5. Создайте prepared statement для частых запросов

## Резюме

database/sql — стандартный интерфейс для работы с БД. QueryRow для одного row, Query для нескольких. Prepared statements для производительности. Транзакции через Begin/Commit/Rollback. Connection pool для управления соединениями.
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // МОДУЛЬ 13: GENERICS
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '13.1 Generics в Go 1.18+',
            'slug' => 'go-m13-l1',
            'type' => 'text',
            'sort_order' => 18,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Generics в Go 1.18+

## Теоретическая часть

### Что такое Generics?

Generics (обобщения) позволяют писать функции и типы, работающие с **любым** типом, сохраняя типобезопасность.

### Тип Constraints

```go
// Ограничение типа
type Number interface {
    ~int | ~int32 | ~int64 | ~float32 | ~float64
}

// Функция с generics
func Sum[T Number](nums []T) T {
    var total T
    for _, n := range nums {
        total += n
    }
    return total
}

// Использование
Sum([]int{1, 2, 3})       // 6
Sum([]float64{1.5, 2.5})  // 4.0
```

### Структуры с generics

```go
type Stack[T any] struct {
    items []T
}

func (s *Stack[T]) Push(item T) {
    s.items = append(s.items, item)
}

func (s *Stack[T]) Pop() (T, bool) {
    if len(s.items) == 0 {
        var zero T
        return zero, false
    }
    item := s.items[len(s.items)-1]
    s.items = s.items[:len(s.items)-1]
    return item, true
}

// Использование
intStack := &Stack[int]{}
intStack.Push(1)
intStack.Push(2)

strStack := &Stack[string]{}
strStack.Push("hello")
```

### Maps с generics

```go
func Map[T any, U any](s []T, f func(T) U) []U {
    result := make([]U, len(s))
    for i, v := range s {
        result[i] = f(v)
    }
    return result
}

// Использование
nums := []int{1, 2, 3}
 strs := Map(nums, func(n int) string {
    return strconv.Itoa(n)
})
// strs = ["1", "2", "3"]
```

### Встроенные ограничения

```go
// any — любой тип (аналог interface{})
func Print[T any](v T) {
    fmt.Println(v)
}

// comparable — типы, которые можно сравнивать
func Contains[T comparable](s []T, v T) bool {
    for _, item := range s {
        if item == v {
            return true
        }
    }
    return false
}
```

### Тип Sets

```go
type Ordered interface {
    ~int | ~int8 | ~int16 | ~int32 | ~int64 |
    ~uint | ~uint8 | ~uint16 | ~uint32 | ~uint64 |
    ~float32 | ~float64 | ~string
}

func Min[T Ordered](a, b T) T {
    if a < b {
        return a
    }
    return b
}
```

## Пример кода

```go
package main

import "fmt"

type Number interface {
    ~int | ~float64
}

func Max[T Number](a, b T) T {
    if a > b {
        return a
    }
    return b
}

func Filter[T any](s []T, f func(T) bool) []T {
    var result []T
    for _, v := range s {
        if f(v) {
            result = append(result, v)
        }
    }
    return result
}

func main() {
    fmt.Println(Max(3, 5))         // 5
    fmt.Println(Max(3.14, 2.71))   // 3.14

    nums := []int{1, 2, 3, 4, 5}
    evens := Filter(nums, func(n int) bool {
        return n%2 == 0
    })
    fmt.Println(evens)  // [2 4]
}
```

## Практические задания

1. Реализуйте generic-функцию Min для двух чисел
2. Создайте generic Stack с методами Push/Pop/Peek
3. Реализуйте Map и Filter функции
4. Создайте generic-интерфейс Ordered
5. Реализуйте generic QuickSort

## Резюме

Generics (Go 1.18+) позволяют писать типобезопасный переиспользуемый код. Constraints ограничивают типы (`interface{ ~int | ~string }`). Встроенные: `any`, `comparable`. Структуры и функции могут быть generic. Generics уменьшают дублирование кода и повышают типобезопасность.
CONTENT
        ],

        // ═══════════════════════════════════════════════════════════
        // ТЕСТЫ
        // ═══════════════════════════════════════════════════════════

        [
            'title' => '📝 Тест: Основы Go',
            'slug' => 'quiz-go-m1',
            'type' => 'quiz',
            'sort_order' => 19,
            'is_free' => false,
            'content' => '{"quiz_title":"Тест: Основы Go","passing_score":70,"questions":[{"question":"Какой пакет является точкой входа в Go-программу?","type":"single","options":["package main","package init","package start","package root"],"correct_answer":0,"explanation":"Go-программа должна начинаться с package main и содержать func main().","xp":5},{"question":"Как объявить переменную с выводом типа?","type":"single","options":["var x = 5","int x = 5","let x = 5","x := 5"],"correct_answer":3,"explanation":"Оператор := объявляет переменную с выводом типа (short variable declaration).","xp":5},{"question":"Какой тип используется для целых чисел в Go?","type":"single","options":["integer","int","number","long"],"correct_answer":1,"explanation":"int — основной тип для целых чисел в Go.","xp":5},{"question":"Что делает gofmt?","type":"single","options":["Компилирует код","Форматирует код","Запускает тесты","Линтует код"],"correct_answer":1,"explanation":"gofmt — встроенный форматтер Go-кода.","xp":5},{"question":"Какой оператор используется для объявления переменных?","type":"single","options":["var","let","dim","declare"],"correct_answer":0,"explanation":"var — ключевое слово для объявления переменных в Go.","xp":5}]}'
        ],

        [
            'title' => '📝 Тест: Типы данных и структуры',
            'slug' => 'quiz-go-m2',
            'type' => 'quiz',
            'sort_order' => 20,
            'is_free' => false,
            'content' => '{"quiz_title":"Тест: Типы данных и структуры","passing_score":70,"questions":[{"question":"Как создать срез (slice)?","type":"single","options":["new([]int)","make([]int, 5)","var []int","create([]int)"],"correct_answer":1,"explanation":"make([]int, 5) создаёт срез длины 5 с нулевыми значениями.","xp":5},{"question":"Как добавить элемент в срез?","type":"single","options":["s.add(1)","append(s, 1)","push(s, 1)","s = s + 1"],"correct_answer":1,"explanation":"append(s, elem) добавляет элемент в конец среза.","xp":5},{"question":"Как получить длину среза?","type":"single","options":["len(s)","size(s)","length(s)","count(s)"],"correct_answer":0,"explanation":"len(s) возвращает длину среза.","xp":5},{"question":"Как проверить существование ключа в map?","type":"single","options":["if m[key]","if _, ok := m[key]; ok","if m.has(key)","if m.exists(key)"],"correct_answer":1,"explanation":"v, ok := m[key] возвращает значение и флаг существования.","xp":5},{"question":"Как удалить элемент из map?","type":"single","options":["delete(m, key)","remove(m, key)","m.remove(key)","m[key] = nil"],"correct_answer":0,"explanation":"delete(m, key) удаляет ключ из карты.","xp":5}]}'
        ],

        [
            'title' => '📝 Тест: Concurrency',
            'slug' => 'quiz-go-m9',
            'type' => 'quiz',
            'sort_order' => 21,
            'is_free' => false,
            'content' => '{"quiz_title":"Тест: Concurrency","passing_score":70,"questions":[{"question":"Что такое goroutine?","type":"single","options":["Функция","Лёгкий поток","Канал","Мьютекс"],"correct_answer":1,"explanation":"Goroutine — лёгкий поток выполнения, управляемый Go runtime.","xp":5},{"question":"Как запустить goroutine?","type":"single","options":["start goroutine func()","go func()","thread func()","async func()"],"correct_answer":1,"explanation":"Оператор go запускает функцию как goroutine.","xp":5},{"question":"Что делает chan?","type":"single","options":["Создаёт mutex","Создаёт канал","Создаёт goroutine","Создаёт map"],"correct_answer":1,"explanation":"chan создаёт канал для общения между goroutines.","xp":5},{"question":"Что такое buffered channel?","type":"single","options":["Канал без ёмкости","Канал с ёмкостью","Канал с мьютексом","Канал с таймаутом"],"correct_answer":1,"explanation":"Buffered channel имеет ёмкость и не блокирует отправку до заполнения.","xp":5},{"question":"Что делает select?","type":"single","options":["Выбирает случайный канал","Мультиплексирует каналы","Закрывает канал","Создаёт канал"],"correct_answer":1,"explanation":"Select блокируется直到один из каналов готов к чтению/записи.","xp":10}]}'
        ],

        [
            'title' => '📝 Финальный тест: Go Professional',
            'slug' => 'quiz-go-final',
            'type' => 'quiz',
            'sort_order' => 22,
            'is_free' => false,
            'content' => '{"quiz_title":"Финальный тест: Go Professional","passing_score":80,"questions":[{"question":"Что делает defer?","type":"single","options":["Откладывает выполнение функции","Удаляет переменную","Останавливает goroutine","Закрывает канал"],"correct_answer":0,"explanation":"defer откладывает выполнение до возврата из функции (LIFO порядок).","xp":5},{"question":"Как обрабатываются ошибки в Go?","type":"single","options":["try-catch","panic-recover","if err != nil","throw-catch"],"correct_answer":2,"explanation":"Go использует if err != nil для обработки ошибок (значения, не исключения).","xp":5},{"question":"Что такое interface{}?","type":"single","options":["Пустой интерфейс","Пакет","Тип данных","Функция"],"correct_answer":0,"explanation":"interface{} (any) — пустой интерфейс, принимает любой тип.","xp":5},{"question":"Какой пакет используется для работы с JSON?","type":"single","options":["json","encoding/json","stdlib/json","go/json"],"correct_answer":1,"explanation":"encoding/json — стандартный пакет для работы с JSON.","xp":5},{"question":"Что делает runtime.GC()?","type":"single","options":["Останавливает программу","Запускает сборщик мусора","Создаёт goroutine","Освобождает память"],"correct_answer":1,"explanation":"runtime.GC() принудительно запускает сборку мусора.","xp":5}]}'
        ],
    ],
];
