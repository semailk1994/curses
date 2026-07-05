<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PythonCourseSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::updateOrCreate(['slug' => 'python-ot-novichka-do-professionala'], [
            'instructor_id' => 2,
            'category_id' => 5,
            'title' => 'Python: Фундаментальный курс программирования',
            'slug' => 'python-ot-novichka-do-professionala',
            'description' => 'Изучение Python от синтаксиса до ООП, работы с данными и веб-разработки. 8 модулей, 15 уроков с практическими заданиями и тестами.',
            'level' => 'beginner',
            'language' => 'ru',
            'price' => '0.00',
            'subscription_required' => true,
            'featured' => true,
            'status' => 'published',
            'requirements' => ['Базовые навыки работы с ПК', 'VS Code / PyCharm', 'Python 3.10+'],
            'what_you_will_learn' => ['Синтаксис и типы данных Python', 'Управляющие конструкции (if, for, while)', 'Функции, модули и импорты', 'ООП в Python: классы, наследование, инкапсуляция', 'Работа с файлами и исключениями', 'Основы работы с данными'],
            'target_audience' => ['Начинающие программисты', 'Студенты IT', 'Аналитики данных'],
            'published_at' => now(),
        ]);

        $course->technologies()->sync(Technology::whereIn('slug', ['python'])->pluck('id'));

        $lessons = [];

        // ===================== MODULE 1: ОСНОВЫ PYTHON =====================

        $lessons[] = [
            'title' => '1.1 Введение в Python: установка и первый код',
            'slug' => 'py-m1-l1',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Введение в Python: установка и первый код

## Теоретическая часть

**Python** — это высокоуровневый интерпретируемый язык программирования, созданный Гвидо ван Россумом в 1991 году. Философия Python: «краткость и читаемость». Код на Python пишется в 2-5 раз быстрее, чем на Java или C++.

### Почему Python?

| Сфера | Примеры |
|-------|---------|
| Веб-разработка | Django, FastAPI, Flask |
| Data Science | Pandas, NumPy, SciPy |
| Машинное обучение | PyTorch, TensorFlow, scikit-learn |
| Автоматизация | Selenium, BeautifulSoup, скрипты |
| DevOps | Ansible, Fabric |
| Игры | PyGame, Panda3D |

### Установка Python

**Вариант 1: Официальный сайт**
1. Перейдите на [python.org](https://python.org)
2. Скачайте Python 3.10+ для вашей ОС
3. При установке на Windows отметьте «Add Python to PATH»

**Вариант 2: Пакетный менеджер**
```bash
# macOS
brew install python@3.12

# Ubuntu/Debian
sudo apt update && sudo apt install python3 python3-pip

# Windows (choco)
choco install python
```

**Проверка установки:**
```bash
python3 --version  # Python 3.12.0
python3 -c "print('Hello, Python!')"
```

### Первая программа

```python
# hello.py — ваш первый скрипт
print("Привет, мир!")  # Функция вывода
print("Hello, World!")
print(2 + 2)           # Python умеет считать: 4
```

**Запуск:**
```bash
python3 hello.py
# Вывод:
# Привет, мир!
# Hello, World!
# 4
```

### Интерактивный режим (REPL)

Python можно использовать как калькулятор прямо в терминале:

```bash
python3
>>> 2 + 2
4
>>> 10 ** 3
1000
>>> print("Привет")
Привет
>>> exit()  # Выход
```

### PEP 8 — стандарт оформления кода

PEP 8 — это документ, описывающий правила оформления Python-кода:

- **Отступы**: 4 пробела (не табуляции!)
- **Длина строки**: максимум 79 символов
- **Имена переменных**: snake_case (имя_переменной)
- **Имена классов**: CamelCase (МойКласс)
- **Пустые строки**: 2 строки между функциями, 1 между методами

```python
# Хорошо (PEP 8)
def calculate_average(numbers):
    total = sum(numbers)
    count = len(numbers)
    return total / count


def main():
    scores = [85, 92, 78, 95]
    avg = calculate_average(scores)
    print(f"Среднее: {avg}")
```

### Комментарии

```python
# Однострочный комментарий

"""
Многострочный комментарий (docstring).
Используется для документирования функций и классов.
"""

def greet(name):
    """Возвращает приветствие для name."""
    return f"Привет, {name}!"
```

## Практические задания

1. Установите Python и проверьте версию: `python3 --version`
2. Создайте файл `hello.py`, который выводит ваше имя и возраст
3. Запустите Python в интерактивном режиме и посчитайте: `(25 + 17) * 3 - 5^2`
4. Напишите скрипт, который выводит таблицу умножения для числа 7 (до 7×10)

## Типичные ошибки

1. ❌ **Забытая табуляция** — Python использует отступы как синтаксис
2. ❌ **Python 2 vs 3** — всегда проверяйте версию: `python3 --version`
3. ❌ **Незакрытые скобки/кавычки** — Python строг к синтаксису
4. ❌ **Кириллица в именах** — используйте только латиницу и `_`

## Резюме

- Python — читаемый, мощный язык для любых задач
- Установка через python.org или пакетный менеджер
- REPL — интерактивный режим для экспериментов
- PEP 8 — стандарт оформления кода
- `print()` — основная функция вывода
- Комментарии начинаются с `#`
CONTENT
        ];

        // ===================== LESSON 1.2 =====================

        $lessons[] = [
            'title' => '1.2 Переменные и базовые типы данных',
            'slug' => 'py-m1-l2',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Переменные и базовые типы данных

## Теоретическая часть

В Python **динамическая типизация** — переменная не имеет фиксированного типа. Тип определяется значением, которое вы в неё помещаете.

### Основные типы данных

```python
# Числовые типы
age = 25              # int — целое число (произвольной длины)
price = 19.99         # float — число с плавающей точкой
complex_num = 3 + 4j  # complex — комплексное число

# Строковый тип
name = "Иван"         # str — строка (можно в '' или "")
message = 'Python'

# Логический тип
is_active = True      # bool — True или False
is_admin = False

# Специальный тип
result = None         # NoneType — отсутствие значения
```

### Имена переменных

Правила именования:
- Только буквы, цифры и `_`
- Не начинаются с цифры
- Регистр имеет значение: `name` ≠ `Name`
- Python-стиль: `snake_case`

```python
# Правильные имена
user_name = "Иван"
user_age = 25
count_1 = 10
total_price = 99.99
_private = "внутренняя"

# Неправильные имена
# 1user = "Иван"     # Ошибка! Начинается с цифры
# user-name = "Иван" # Ошибка! Дефис не разрешён
# class = "Python"   # Ошибка! class — зарезервированное слово
```

### Функция type() — определение типа

```python
print(type(42))          # <class 'int'>
print(type(3.14))        # <class 'float'>
print(type("Hello"))     # <class 'str'>
print(type(True))        # <class 'bool'>
print(type(None))        # <class 'NoneType'>
print(type([1, 2, 3]))   # <class 'list'>
```

### Системы счисления

```python
decimal = 255       # 10-ная: 255
binary = 0b11111111 # 2-ная: 255
octal = 0o377       # 8-ная: 255
hexadecimal = 0xFF   # 16-ная: 255

# Конвертация
bin(255)   # '0b11111111'
oct(255)   # '0o377'
hex(255)   # '0xff'
int('11111111', 2)  # 255
```

### Преобразование типов

```python
# Явное преобразование
int("42")          # 42 — строка в int
float("3.14")      # 3.14 — строка в float
str(42)            # "42" — число в строку
bool(1)            # True
bool(0)            # False

# Опасные преобразования
int("  42  ")      # 42 — пробелы игнорируются
int("42abc")       # Ошибка! ValueError
float("3,14")      # Ошибка! Нужна точка, не запятая
```

### Falsy-значения (что считается False)

```python
# Все эти значения считаются False в условиях:
bool(False)        # False
bool(0)            # False — ноль
bool(0.0)          # False — ноль дробный
bool("")           # False — пустая строка
bool([])           # False — пустой список
bool({})           # False — пустой словарь
bool(None)         # False — пустота

# Всё остальное — True!
bool(1)            # True
bool(-1)           # True
bool("Hello")      # True
bool([0])          # True
```

### Множественное присваивание

```python
# Одной строкой
x, y, z = 1, 2, 3
name, age = "Иван", 25

# Обмен значений (без временной переменной!)
a, b = 10, 20
a, b = b, a  # a=20, b=10

# Присваивание одного значения нескольким переменным
a = b = c = 0
```

## Примеры кода с объяснениями

```python
# Калькулятор с типами
hours = 40
rate = 15.50
salary = hours * rate
print(f"Зарплата: {salary}₽")      # 620.0
print(f"Тип: {type(salary)}")       # <class 'float'>

# Проверка возраста
age = 25
if isinstance(age, int):
    print("Возраст — целое число")

# None-проверка
result = None
if result is None:
    print("Результата нет")
```

## Практические задания

1. Создайте переменные: ваше имя (str), возраст (int), рост (float), студент (bool)
2. Напишите скрипт, который конвертирует температуру из Цельсия в Фаренгейты
3. Создайте калькулятор индекса массы тела (ИМТ = вес / рост²)
4. Проверьте тип каждой переменной функцией `type()` и выведите результат

## Типичные ошибки

1. ❌ **None vs False** — `None` это отсутствие значения, а `False` это логическое значение
2. ❌ **is vs == для None** — используйте `x is None`, не `x == None`
3. ❌ **Деление / даёт float** — `5 / 2 = 2.5`, для целого результата `5 // 2 = 2`
4. ❌ **Путаница типов** — `"5" + 3` вызовет TypeError. Нужно: `int("5") + 3` или `"5" + str(3)`

## Резюме

- Динамическая типизация: тип определяется значением
- Базовые типы: int, float, str, bool, NoneType
- `snake_case` для переменных, осмысленные имена
- `type()` — узнать тип, `isinstance()` — проверить тип
- Явное преобразование `int()`, `str()`, `float()`, `bool()`
- None — отсутствие значения
CONTENT
        ];

        // ===================== LESSON 1.3 =====================

        $lessons[] = [
            'title' => '1.3 Управляющие конструкции: if, for, while',
            'slug' => 'py-m1-l3',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Управляющие конструкции: if, for, while

## Теоретическая часть

### Условный оператор if

```python
# Базовая структура
age = 18

if age >= 18:
    print("Взрослый")
elif age >= 12:
    print("Подросток")
else:
    print("Ребёнок")

# Тернарный оператор (условное выражение)
status = "взрослый" if age >= 18 else "несовершеннолетний"

# match-case (Python 3.10+)
command = "start"

match command:
    case "start":
        print("Запуск...")
    case "stop":
        print("Остановка...")
    case "restart":
        print("Перезапуск...")
    case _:
        print("Неизвестная команда")
```

### Цикл for — итерация по последовательности

```python
# По range
for i in range(5):
    print(i)  # 0, 1, 2, 3, 4

for i in range(2, 10, 2):
    print(i)  # 2, 4, 6, 8 (от 2 до 10 с шагом 2)

# По списку
fruits = ["яблоко", "банан", "вишня"]
for fruit in fruits:
    print(fruit)

# По строке
for char in "Python":
    print(char, end=" ")  # P y t h o n

# С индексом (enumerate)
for index, fruit in enumerate(fruits):
    print(f"{index}: {fruit}")

# По словарю
user = {"name": "Иван", "age": 25, "role": "admin"}
for key, value in user.items():
    print(f"{key}: {value}")
```

### Цикл while — с условием

```python
# Игра "Угадай число"
secret = 7
guess = -1

while guess != secret:
    guess = int(input("Угадай число (1-10): "))
    if guess < secret:
        print("Больше!")
    elif guess > secret:
        print("Меньше!")

print("Правильно!")

# Цикл с счётчиком
count = 0
while count < 5:
    print(count)
    count += 1
```

### break, continue, else в циклах

```python
# break — выход из цикла
for i in range(100):
    if i > 5:
        break
    print(i)  # 0, 1, 2, 3, 4, 5

# continue — пропуск итерации
for i in range(10):
    if i % 2 == 0:
        continue  # пропускаем чётные
    print(i)  # 1, 3, 5, 7, 9

# else в цикле — выполняется если не было break
for n in range(2, 10):
    for x in range(2, n):
        if n % x == 0:
            print(f"{n} = {x} * {n//x}")
            break
    else:
        print(f"{n} — простое число")
```

## Примеры кода с объяснениями

### Числа Фибоначчи до 100

```python
a, b = 0, 1
while a <= 100:
    print(a, end=" ")
    a, b = b, a + b
# Вывод: 0 1 1 2 3 5 8 13 21 34 55 89
```

### Таблица умножения

```python
for i in range(1, 11):
    for j in range(1, 11):
        print(f"{i*j:4}", end=" ")
    print()  # Новая строка
```

## Практические задания

1. **FizzBuzz**: выведите числа от 1 до 30. Если число делится на 3 — "Fizz", на 5 — "Buzz", на 3 и 5 — "FizzBuzz"
2. **Сумма чисел**: напишите программу, которая суммирует числа от 1 до N (N вводит пользователь)
3. **Проверка пароля**: запрашивайте пароль, пока пользователь не введёт правильный (макс. 3 попытки)

## Типичные ошибки

1. ❌ **Бесконечный цикл** — забыли обновить переменную в while: `while x < 10:` без `x += 1`
2. ❌ **Путаница отступов** — тело if/for/while должно быть с отступом
3. ❌ **range(5) даёт 0-4, не 0-5** — range не включает последнее значение
4. ❌ **Забытое else после if** — elif не обязателен, но else может быть

## Резюме

- `if/elif/else` — условное выполнение
- `for` — итерация по последовательности (range, список, строка)
- `while` — цикл с условием
- `break` — выход, `continue` — пропуск, `else` — если не было break
- `match/case` — структурное сопоставление (Python 3.10+)
- Отступы (4 пробела) — синтаксис блоков
CONTENT
        ];

        // ===================== QUIZ 1 =====================

        $lessons[] = [
            'title' => '📝 Тест: Основы Python',
            'slug' => 'quiz-py-m1',
            'type' => 'quiz',
            'sort_order' => 3,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест: Основы Python',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой тип данных у переменной x = 3.14?', 'type' => 'single', 'options' => ['int', 'float', 'str', 'double'], 'correct_answer' => 1, 'explanation' => 'Числа с плавающей точкой — тип float.', 'xp' => 5],
                    ['question' => 'Что вернёт type("42")?', 'type' => 'single', 'options' => ['<class "int">', '<class "str">', '<class "float">', '<class "list">'], 'correct_answer' => 1, 'explanation' => 'Кавычки означают строку.', 'xp' => 5],
                    ['question' => 'Какой цикл выполняется, пока условие истинно?', 'type' => 'single', 'options' => ['for', 'while', 'do-while', 'until'], 'correct_answer' => 1, 'explanation' => 'while выполняется пока условие True.', 'xp' => 5],
                    ['question' => 'Что выведет range(3)?', 'type' => 'single', 'options' => ['[1, 2, 3]', '[0, 1, 2]', '[0, 1, 2, 3]', '[1, 2]'], 'correct_answer' => 1, 'explanation' => 'range(3) даёт числа 0, 1, 2.', 'xp' => 5],
                    ['question' => 'Что делает break?', 'type' => 'single', 'options' => ['Пропускает итерацию', 'Выходит из цикла', 'Продолжает цикл', 'Останавливает программу'], 'correct_answer' => 1, 'explanation' => 'break немедленно завершает цикл.', 'xp' => 5],
                    ['question' => 'Как проверить, является ли число чётным?', 'type' => 'single', 'options' => ['n % 2 == 0', 'n / 2 == 0', 'n % 2 != 0', 'n & 2 == 0'], 'correct_answer' => 0, 'explanation' => 'Остаток от деления на 2 = 0 для чётных.', 'xp' => 10],
                    ['question' => 'Что такое None в Python?', 'type' => 'single', 'options' => ['Ноль', 'Отсутствие значения', 'Пустая строка', 'Логическое False'], 'correct_answer' => 1, 'explanation' => 'None — специальный тип, обозначающий отсутствие значения.', 'xp' => 10],
                    ['question' => 'Какой стандарт оформления кода в Python?', 'type' => 'single', 'options' => ['PEP 8', 'PEP 20', 'PSR-1', 'Google Style'], 'correct_answer' => 0, 'explanation' => 'PEP 8 — стандарт оформления Python-кода.', 'xp' => 10],
                    ['question' => 'Что выведет print(3 * "abc")?', 'type' => 'single', 'options' => ['abcabcabc', 'abc3', 'Ошибка', 'abc abc abc'], 'correct_answer' => 0, 'explanation' => 'Умножение строки на число повторяет строку.', 'xp' => 15],
                    ['question' => 'Какая функция выводит информацию в консоль?', 'type' => 'single', 'options' => ['echo', 'print()', 'console.log()', 'printf()'], 'correct_answer' => 1, 'explanation' => 'print() — основная функция вывода в Python.', 'xp' => 5],
                ],
            ]),
        ];

        // ===================== MODULE 2: СТРОКИ И КОЛЛЕКЦИИ =====================

        $lessons[] = [
            'title' => '2.1 Строки: методы и форматирование',
            'slug' => 'py-m2-l1',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Строки: методы и форматирование

## Теоретическая часть

**Строки в Python неизменяемы (immutable)** — вы не можете изменить символ в существующей строке. Все «изменения» создают новую строку.

### Создание строк

```python
s1 = 'Одинарные кавычки'
s2 = "Двойные кавычки"
s3 = '''Многострочный
текст
с переносами'''
s4 = """Тоже многострочный"""

# Экранирование
s5 = 'It\'s Python'  # апостроф
s6 = "Строка с \"кавычками\""
s7 = "Первая строка\nВторая строка"  # \n — перенос
s8 = "Путь: C:\\Users\\Name"  # \\ — обратный слеш

# Сырые строки (raw) — игнорируют экранирование
path = r"C:\Users\Name\Documents"  # всё как есть
```

### f-строки — современный способ форматирования

```python
name = "Иван"
age = 25
salary = 50000.50

# f-строки (Python 3.6+)
print(f"Имя: {name}, Возраст: {age}")
print(f"Зарплата: {salary:.2f}₽")        # 50000.50₽
print(f"Процент: {0.25:.1%}")            # 25.0%
print(f"Шестнадцатерично: {255:#x}")      # 0xff
print(f"Таблица: {2:3d} {4:3d} {8:3d}")  # выравнивание

# Выражения внутри f-строк
print(f"100 + 200 = {100 + 200}")
print(f"Имя в верхнем: {name.upper()}")

# Многострочные f-строки
text = (
    f"Пользователь: {name}\n"
    f"Возраст: {age}\n"
    f"Зарплата: {salary:.2f}₽"
)
```

### Основные методы строк

```python
text = "  Привет, Python!  "

# Очистка
text.strip()           # "Привет, Python!" — убрать пробелы
text.lstrip()          # "Привет, Python!  " — слева
text.rstrip()          # "  Привет, Python!" — справа

# Регистр
text.upper()           # "  ПРИВЕТ, PYTHON!  "
text.lower()           # "  привет, python!  "
text.capitalize()      # "  привет, python!  " — первая заглавная
text.title()           # "  Привет, Python!  " — каждое слово

# Поиск и замена
text.find("Python")    # 11 — позиция (-1 если не найдено)
text.index("Python")   # 11 — позиция (ValueError если не найдено)
text.count("i")        # 2 — количество вхождений
text.replace("Python", "Java")  # "  Привет, Java!  "

# Проверки
"Hello123".isalpha()      # False — есть цифры
"Hello".isalpha()         # True — только буквы
"123".isdigit()           # True — только цифры
"Hello123".isalnum()      # True — буквы+цифры
"   ".isspace()           # True — только пробелы
"Hello".startswith("He")  # True
"Hello".endswith("lo")    # True

# Разбиение и склейка
"a,b,c".split(",")         # ['a', 'b', 'c']
"a b c".split()            # ['a', 'b', 'c'] — по пробелам
"a\nb\nc".splitlines()     # ['a', 'b', 'c'] — по строкам
", ".join(["a", "b", "c"]) # "a, b, c"
```

### Форматирование строк (старый стиль)

```python
# %-форматирование
"%s, вам %d лет" % ("Иван", 25)

# format()
"{} вам {} лет".format("Иван", 25)
"{name}, вам {age} лет".format(name="Иван", age=25)
```

## Примеры кода с объяснениями

```python
# Валидация email
def validate_email(email: str) -> bool:
    """Простая проверка email."""
    email = email.strip().lower()
    if "@" not in email:
        return False
    if email.count("@") != 1:
        return False
    local, domain = email.split("@")
    if not local or not domain:
        return False
    if "." not in domain:
        return False
    return True

# Проверка:
print(validate_email("user@example.com"))  # True
print(validate_email("invalid"))           # False

# Генератор slug
def slugify(text: str) -> str:
    """Преобразует текст в URL-совместимый slug."""
    replacements = {
        "а": "a", "б": "b", "в": "v", "г": "g", "д": "d",
        "е": "e", "ё": "e", "ж": "zh", "з": "z", "и": "i",
        "к": "k", "л": "l", "м": "m", "н": "n", "о": "o",
        "п": "p", "р": "r", "с": "s", "т": "t", "у": "u",
        "ф": "f", "х": "kh", "ц": "ts", "ч": "ch", "ш": "sh",
        "щ": "shch", "ы": "y", "э": "e", "ю": "yu", "я": "ya",
        " ": "-",
    }
    text = text.lower().strip()
    result = ""
    for char in text:
        result += replacements.get(char, char)
    # Убираем не-буквы и не-дефисы
    result = "".join(c for c in result if c.isalnum() or c == "-")
    return result

print(slugify("Курс Python для начинающих!"))  # kurs-python-dlya-nachinayushchih
```

## Практические задания

1. **Реверсирование строки**: напишите функцию `reverse_string(s)`, которая возвращает перевёрнутую строку
2. **Подсчёт гласных**: функция `count_vowels(s)`, возвращает количество гласных в строке
3. **Цензура**: функция `censor(text, banned_words)` заменяет запрещённые слова на "***"
4. **Форматирование номера телефона**: `+7 (999) 123-45-67` из строки "9991234567"

## Типичные ошибки

1. ❌ **Попытка изменить строку** — `s[0] = 'H'` вызывает TypeError
2. ❌ **Путаница split/join** — split делит строку на список, join объединяет список в строку
3. ❌ **Забытый strip** — пробелы по краям могут испортить валидацию
4. ❌ **Сравнение строк с учётом регистра** — "Python" ≠ "python"

## Резюме

- Строки неизменяемы — все методы возвращают новую строку
- f-строки `f"{переменная}"` — современный способ форматирования
- `split()` / `join()` — разбиение и склейка
- `strip()` — удаление лишних пробелов
- `find()`, `replace()`, `count()` — поиск и замена
- `startswith()`, `endswith()` — проверка начала/конца
CONTENT
        ];

        // ===================== LESSON 2.2 =====================

        $lessons[] = [
            'title' => '2.2 Списки, кортежи, множества',
            'slug' => 'py-m2-l2',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Списки, кортежи, множества

## Теоретическая часть

### Списки (list) — изменяемые, упорядоченные

```python
# Создание
empty = []
nums = [1, 2, 3, 4, 5]
mixed = [1, "два", 3.0, True, None]
nested = [[1, 2], [3, 4], [5, 6]]

# list() конструктор
list("hello")          # ['h', 'e', 'l', 'l', 'o']
range_to_list = list(range(5))  # [0, 1, 2, 3, 4]

# Доступ по индексу
nums[0]    # 1
nums[-1]   # 5 — последний элемент
nums[-2]   # 4 — предпоследний

# Срезы
nums[1:3]    # [2, 3] — от 1 до 3 (не включая 3)
nums[:3]     # [1, 2, 3] — первые 3
nums[::2]    # [1, 3, 5] — каждый второй
nums[::-1]   # [5, 4, 3, 2, 1] — реверс!
```

### Методы списков

```python
items = ["a", "b", "c"]

items.append("d")       # ["a", "b", "c", "d"] — добавить в конец
items.insert(1, "x")    # ["a", "x", "b", "c", "d"] — вставить по индексу
items.extend(["e", "f"]) # ["a", "x", "b", "c", "d", "e", "f"] — расширить

items.pop()             # "f" — удалить последний (вернёт его)
items.pop(0)            # "a" — удалить по индексу
items.remove("b")       # удалить по значению (первое вхождение)
items.clear()           # [] — очистить

# Поиск
items.index("c")        # индекс элемента (ValueError если нет)
items.count("a")        # количество вхождений

# Сортировка
nums = [3, 1, 4, 1, 5]
nums.sort()             # [1, 1, 3, 4, 5] — мутирует список!
nums.sort(reverse=True) # [5, 4, 3, 1, 1]
sorted(nums)            # [1, 1, 3, 4, 5] — новый список, не мутирует!

# Длина и проверка
len(items)              # количество элементов
"a" in items            # True — проверка наличия
```

### List Comprehensions — генераторы списков

```python
# Классический способ
squares = []
for i in range(10):
    squares.append(i ** 2)

# List comprehension — тот же код, короче
squares = [i ** 2 for i in range(10)]
# [0, 1, 4, 9, 16, 25, 36, 49, 64, 81]

# С условием
even_squares = [i ** 2 for i in range(20) if i % 2 == 0]
# [0, 4, 16, 36, 64, 100, 144, 196, 256, 324]

# Вложенные циклы
pairs = [(x, y) for x in [1, 2, 3] for y in [4, 5]]
# [(1, 4), (1, 5), (2, 4), (2, 5), (3, 4), (3, 5)]

# С тернарным условием
result = ["чёт" if i % 2 == 0 else "нечёт" for i in range(5)]
# ['чёт', 'нечёт', 'чёт', 'нечёт', 'чёт']
```

### Кортежи (tuple) — неизменяемые, упорядоченные

```python
# Создание
empty = ()
point = (1, 2)
single = (1,)  # запятая обязательна для одного элемента!
without_parens = 1, 2, 3  # (1, 2, 3) — упаковка

# Распаковка
x, y = point   # x=1, y=2
a, b, c = without_parens

# Кортеж как ключ словаря
locations = {
    (35.68, 139.69): "Токио",
    (55.75, 37.62): "Москва",
}

# Методы (только чтение)
point.count(1)    # количество вхождений
point.index(2)    # индекс элемента
```

### Множества (set) — неупорядоченные, уникальные

```python
# Создание
empty = set()       # {} это словарь!
numbers = {1, 2, 3, 2, 1}  # {1, 2, 3} — дубликаты удалены
from_list = set([1, 2, 2, 3, 3, 3])  # {1, 2, 3}

# Основные операции
set_a = {1, 2, 3, 4}
set_b = {3, 4, 5, 6}

set_a | set_b  # {1, 2, 3, 4, 5, 6} — объединение
set_a & set_b  # {3, 4} — пересечение
set_a - set_b  # {1, 2} — разность
set_a ^ set_b  # {1, 2, 5, 6} — симметрическая разность

# Проверка
3 in set_a          # True — быстрый поиск!
set_a.issubset({1, 2, 3, 4, 5})  # True — подмножество
set_a.issuperset({1, 2})  # True — надмножество

# Удаление дубликатов
words = ["a", "b", "a", "c", "b", "a"]
unique = list(set(words))  # ['a', 'b', 'c'] (порядок не гарантирован)
```

## Примеры кода с объяснениями

```python
# Транспонирование матрицы
matrix = [
    [1, 2, 3],
    [4, 5, 6],
]
transposed = [[row[i] for row in matrix] for i in range(3)]
# [[1, 4], [2, 5], [3, 6]]

# Сглаживание списка
nested = [[1, 2], [3, 4], [5, 6]]
flat = [item for sublist in nested for item in sublist]
# [1, 2, 3, 4, 5, 6]

# Группировка по чётности
nums = [1, 2, 3, 4, 5, 6]
even = [n for n in nums if n % 2 == 0]
odd = [n for n in nums if n % 2 != 0]
```

## Практические задания

1. **Уникальные элементы**: напишите функцию `unique(items)`, которая возвращает список уникальных элементов в порядке их первого появления
2. **Пересечение списков**: функция `intersection(a, b)` возвращает общие элементы
3. **Чётные квадраты**: list comprehension, который создаёт список квадратов чётных чисел от 0 до 20
4. **Матричный калькулятор**: функция сложения двух матриц 2×2

## Типичные ошибки

1. ❌ **Путаница list и set** — во множестве нет порядка и дубликатов
2. ❌ **Мутация при итерации** — не удаляйте элементы из списка во время for: создайте новый список
3. ❌ **Один элемент в кортеже** — нужна запятая: `(1,)` а не `(1)`
4. ❌ **Срез создаёт копию** — `nums[:]` копирует, `nums` не копирует

## Резюме

- **list** — изменяемый, упорядоченный, индексированный
- **tuple** — неизменяемый, упорядоченный, быстрый
- **set** — изменяемый, неупорядоченный, уникальный, быстрый поиск
- List comprehensions — `[expr for item in iterable if condition]`
- Срезы `[:]` — мощный механизм доступа к подмножествам
- `in` — быстрая проверка для set, медленная для list
CONTENT
        ];

        // ===================== QUIZ 2 =====================

        $lessons[] = [
            'title' => '📝 Тест: Строки и списки',
            'slug' => 'quiz-py-m2',
            'type' => 'quiz',
            'sort_order' => 6,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Строки и коллекции',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что делает метод split()?', 'type' => 'single', 'options' => ['Объединяет строки', 'Разбивает строку на список', 'Удаляет пробелы', 'Ищет подстроку'], 'correct_answer' => 1, 'explanation' => 'split разбивает строку по разделителю на список.', 'xp' => 5],
                    ['question' => 'Что выведет [1, 2, 3][::-1]?', 'type' => 'single', 'options' => ['[1, 2, 3]', '[3, 2, 1]', 'Ошибка', '[3]'], 'correct_answer' => 1, 'explanation' => 'Срез с шагом -1 переворачивает список.', 'xp' => 10],
                    ['question' => 'Какой тип данных не может содержать дубликаты?', 'type' => 'single', 'options' => ['list', 'tuple', 'set', 'str'], 'correct_answer' => 2, 'explanation' => 'set хранит только уникальные элементы.', 'xp' => 5],
                    ['question' => 'Что вернёт {1, 2, 3} & {2, 3, 4}?', 'type' => 'single', 'options' => ['{1, 2, 3, 4}', '{2, 3}', '{1, 4}', '{}'], 'correct_answer' => 1, 'explanation' => '& — пересечение множеств.', 'xp' => 10],
                    ['question' => 'Как добавить элемент в конец списка?', 'type' => 'single', 'options' => ['append()', 'push()', 'add()', 'insert()'], 'correct_answer' => 0, 'explanation' => 'append добавляет элемент в конец списка.', 'xp' => 5],
                    ['question' => 'Чем отличается кортеж от списка?', 'type' => 'single', 'options' => ['Кортеж быстрее', 'Кортеж неизменяемый', 'Кортеж неупорядоченный', 'Всё перечисленное'], 'correct_answer' => 1, 'explanation' => 'tuple неизменяем (immutable).', 'xp' => 10],
                    ['question' => 'Что выведет [x**2 for x in range(4)]?', 'type' => 'single', 'options' => ['[0, 1, 4, 9]', '[1, 4, 9, 16]', '[0, 1, 4, 9, 16]', 'Ошибка'], 'correct_answer' => 0, 'explanation' => 'range(4) = [0, 1, 2, 3], квадраты = [0, 1, 4, 9].', 'xp' => 15],
                    ['question' => 'Какая из этих операций мутирует список?', 'type' => 'single', 'options' => ['sorted()', 'sort()', 'reversed()', '+'], 'correct_answer' => 1, 'explanation' => 'sort() изменяет исходный список, sorted() создаёт новый.', 'xp' => 10],
                ],
            ]),
        ];

        // ===================== MODULE 3: ФУНКЦИИ И МОДУЛИ =====================

        $lessons[] = [
            'title' => '3.1 Функции: def, аргументы, return',
            'slug' => 'py-m3-l1',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Функции: def, аргументы, return

## Теоретическая часть

Функции — это именованные блоки кода, которые можно переиспользовать. Они помогают избежать дублирования и организуют код.

### Определение функции

```python
def greet(name: str) -> str:
    """Возвращает приветствие для указанного имени."""
    return f"Привет, {name}!"

# Вызов
result = greet("Иван")
print(result)  # Привет, Иван!
```

### Параметры и аргументы

```python
# Позиционные аргументы
def power(base, exp):
    return base ** exp

power(2, 3)  # 8 — base=2, exp=3

# Именованные аргументы
power(exp=3, base=2)  # 8 — порядок не важен

# Значения по умолчанию
def create_user(name, role="user", is_active=True):
    return {"name": name, "role": role, "active": is_active}

create_user("Иван")                       # role="user"
create_user("Мария", "admin")              # role="admin"
create_user("Пётр", is_active=False)       # роль по умолч.

# ⚠️ Осторожно: изменяемые default-аргументы!
def bad_append(item, target=[]):  # ❌ список создаётся ОДИН раз!
    target.append(item)
    return target

print(bad_append(1))  # [1]
print(bad_append(2))  # [1, 2] — баг!

def good_append(item, target=None):  # ✅
    if target is None:
        target = []
    target.append(item)
    return target
```

### *args и **kwargs

```python
# *args — произвольное количество позиционных аргументов
def sum_all(*numbers):
    return sum(numbers)

sum_all(1, 2, 3, 4, 5)  # 15

# **kwargs — произвольное количество именованных
def create_profile(**kwargs):
    for key, value in kwargs.items():
        print(f"{key}: {value}")

create_profile(name="Иван", age=25, city="Москва")

# Вместе
def log(level, *messages, **metadata):
    print(f"[{level}]", *messages)
    if metadata:
        for key, value in metadata.items():
            print(f"  {key}: {value}")

log("INFO", "Запуск", "сервера", user="Иван", port=8000)
```

### Аннотации типов (type hints)

```python
def calculate_bmi(
    weight_kg: float,
    height_m: float
) -> float:
    """Рассчитывает индекс массы тела."""
    return weight_kg / (height_m ** 2)

# Аннотации не влияют на выполнение — это подсказки
# Проверка: mypy или IDE

# Union типы
from typing import Optional, Union, List, Dict

def find_user(user_id: int) -> Optional[dict]:
    """Возвращает пользователя или None."""
    users = {1: {"name": "Иван"}}
    return users.get(user_id)

def process(items: List[int]) -> Dict[str, int]:
    return {"sum": sum(items), "count": len(items)}
```

### Lambda-функции

```python
# Анонимная функция
square = lambda x: x ** 2
print(square(5))  # 25

# Для сортировки
students = [
    {"name": "Иван", "grade": 85},
    {"name": "Мария", "grade": 92},
    {"name": "Пётр", "grade": 78},
]
students.sort(key=lambda s: s["grade"], reverse=True)
# [{"name": "Мария", "grade": 92}, ...]

# Для map/filter
nums = [1, 2, 3, 4, 5]
doubled = list(map(lambda x: x * 2, nums))     # [2, 4, 6, 8, 10]
even = list(filter(lambda x: x % 2 == 0, nums))  # [2, 4]
```

## Примеры кода с объяснениями

```python
# Декоратор для измерения времени
import time

def timer(func):
    def wrapper(*args, **kwargs):
        start = time.time()
        result = func(*args, **kwargs)
        end = time.time()
        print(f"{func.__name__}: {end - start:.4f} сек")
        return result
    return wrapper

@timer
def slow_function():
    time.sleep(1)
    return "Готово"

slow_function()  # slow_function: 1.0001 сек

# Функция-калькулятор
def calculate(a: float, b: float, op: str) -> float:
    operations = {
        "+": lambda x, y: x + y,
        "-": lambda x, y: x - y,
        "*": lambda x, y: x * y,
        "/": lambda x, y: x / y if y != 0 else float("inf"),
        "**": lambda x, y: x ** y,
    }
    if op not in operations:
        raise ValueError(f"Неизвестная операция: {op}")
    return operations[op](a, b)
```

## Практические задания

1. **Калькулятор**: функция `calc(a, b, op)` с поддержкой +, -, *, /, **, %
2. **Анаграмма**: функция `is_anagram(s1, s2)` проверяет, являются ли строки анаграммами
3. **Функция высшего порядка**: `apply_twice(f, x)` применяет функцию f к x дважды
4. **Фильтрация**: функция `filter_by_type(items, data_type)` возвращает элементы только указанного типа

## Типичные ошибки

1. ❌ **Изменяемые default-аргументы** — `def f(x=[])` создаёт список один раз
2. ❌ **Забытый return** — функция вернёт None
3. ❌ **Путаница *args/**kwargs** — распаковка: `f(*list)`, `f(**dict)`
4. ❌ **Глобальные переменные** — для изменения глобальной переменной внутри функции нужно `global`

## Резюме

- `def name(params) -> type:` — объявление функции
- `return` — возврат значения (без return → None)
- Позиционные и именованные аргументы, значения по умолчанию
- `*args` — кортеж позиционных, `**kwargs` — словарь именованных
- Type hints — подсказки типов для IDE и mypy
- Lambda — анонимные функции для map/filter/sort
- Default-аргументы создаются один раз — осторожно с изменяемыми!
CONTENT
        ];

        // ===================== LESSON 3.2 =====================

        $lessons[] = [
            'title' => '3.2 Модули и импорты',
            'slug' => 'py-m3-l2',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Модули и импорты

## Теоретическая часть

**Модуль** — это файл с расширением `.py`, содержащий функции, классы и переменные. Модули помогают организовать код в логические блоки и переиспользовать его.

### Импорт модулей

```python
# Вариант 1: импорт всего модуля
import math
print(math.sqrt(16))     # 4.0
print(math.pi)           # 3.14159

# Вариант 2: импорт конкретных имён
from math import sqrt, pi
print(sqrt(16))          # 4.0
print(pi)                # 3.14159

# Вариант 3: псевдоним (alias)
import numpy as np
import pandas as pd
import matplotlib.pyplot as plt

# Вариант 4: всё содержимое (не рекомендуется!)
from math import *   # загрязняет пространство имён
```

### if __name__ == "__main__"

Этот паттерн позволяет использовать файл и как модуль, и как скрипт:

```python
# calculator.py
def add(a, b):
    return a + b

def subtract(a, b):
    return a - b

# Этот код выполнится ТОЛЬКО если запустить файл напрямую
if __name__ == "__main__":
    print("Тестирование калькулятора:")
    print(f"5 + 3 = {add(5, 3)}")
    print(f"10 - 4 = {subtract(10, 4)}")

# При import calculator этот блок НЕ выполнится
```

### Стандартная библиотека Python

Python поставляется с огромной стандартной библиотекой — «батарейки в комплекте».

```python
# Математика
import math
import random
import statistics

# Работа с датами
from datetime import datetime, timedelta, date

# Файлы и ОС
import os
import sys
import glob
import shutil

# Данные
import json
import csv

# Сеть
import urllib.request
import socket

# Потоки и процессы
import threading
import subprocess

# Коллекции
from collections import Counter, defaultdict, deque

# Регулярные выражения
import re
```

### Работа с популярными модулями

```python
# random — случайные числа
import random

random.random()           # 0.0 - 1.0
random.randint(1, 100)   # целое от 1 до 100
random.choice(["a", "b", "c"])  # случайный элемент
random.shuffle([1, 2, 3, 4, 5])  # перемешать
random.sample([1, 2, 3, 4, 5], 3)  # 3 уникальных элемента

# datetime — даты и время
from datetime import datetime, timedelta

now = datetime.now()
print(now.strftime("%Y-%m-%d %H:%M:%S"))  # 2026-07-05 14:30:00

future = now + timedelta(days=7)
delta = future - now
print(delta.days)  # 7

# collections — полезные структуры
from collections import Counter, defaultdict

words = ["a", "b", "a", "c", "b", "a"]
Counter(words)  # {'a': 3, 'b': 2, 'c': 1}

# defaultdict — словарь со значением по умолчанию
groups = defaultdict(list)
groups["admin"].append("Иван")  # не требует проверки
groups["admin"].append("Мария")
```

### Пакеты и pip

```bash
# Установка пакетов
pip install requests
pip install flask django
pip install -r requirements.txt

# Создание requirements.txt
pip freeze > requirements.txt

# Виртуальное окружение (обязательно!)
python -m venv venv
source venv/bin/activate  # macOS/Linux
venv\Scripts\activate     # Windows
pip install requests      # устанавливается в venv
```

## Примеры кода с объяснениями

```python
# Создание своего модуля
# mymodule.py
def hello(name):
    return f"Hello, {name}!"

VERSION = "1.0.0"

class Calculator:
    @staticmethod
    def add(a, b):
        return a + b

# main.py — использование
from mymodule import hello, Calculator
import mymodule

print(hello("World"))           # Hello, World!
print(mymodule.VERSION)         # 1.0.0
print(Calculator.add(5, 3))     # 8

# Сборщик мусора
import sys
print(sys.getrefcount("test"))  # количество ссылок
```

## Практические задания

1. Создайте модуль `utils.py` с функциями `reverse(s)` и `is_palindrome(s)`
2. Импортируйте и протестируйте их в `main.py`
3. Используйте `random` для генерации случайного пароля (8 символов: буквы + цифры)
4. Напишите скрипт, который с помощью `datetime` вычисляет, сколько дней осталось до Нового года

## Типичные ошибки

1. ❌ **Циклический импорт** — module_a импортирует module_b, который импортирует module_a
2. ❌ **Импорт сбоку** — импорты должны быть в начале файла
3. ❌ **from module import *** — загрязняет пространство имён, избегайте
4. ❌ **Забытое виртуальное окружение** — пакеты устанавливаются глобально
5. ❌ **Относительные импорты** — используйте абсолютные: `from package.module import name`

## Резюме

- Модуль = `.py` файл, пакет = папка с `__init__.py`
- `import module`, `from module import name`, `import module as alias`
- `if __name__ == "__main__"` — защита от выполнения при импорте
- Стандартная библиотека Python огромна — проверьте её прежде чем устанавливать сторонние пакеты
- pip — менеджер пакетов, venv — изоляция зависимостей
- `requirements.txt` — список зависимостей проекта
CONTENT
        ];

        // ===================== QUIZ 3 =====================

        $lessons[] = [
            'title' => '📝 Тест: Функции и модули',
            'slug' => 'quiz-py-m3',
            'type' => 'quiz',
            'sort_order' => 9,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Функции и модули',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Как объявить функцию в Python?', 'type' => 'single', 'options' => ['function name():', 'def name():', 'fn name():', 'func name():'], 'correct_answer' => 1, 'explanation' => 'def — ключевое слово для объявления функции.', 'xp' => 5],
                    ['question' => 'Что вернёт функция без return?', 'type' => 'single', 'options' => ['0', 'None', 'False', 'Ошибку'], 'correct_answer' => 1, 'explanation' => 'Без return функция возвращает None.', 'xp' => 5],
                    ['question' => 'Для чего нужен *args?', 'type' => 'single', 'options' => ['Ключевые аргументы', 'Произвольное количество позиционных аргументов', 'Аргументы по умолчанию', 'Только один аргумент'], 'correct_answer' => 1, 'explanation' => '*args собирает все позиционные аргументы в кортеж.', 'xp' => 10],
                    ['question' => 'Что делает if __name__ == "__main__"?', 'type' => 'single', 'options' => ['Проверяет версию Python', 'Выполняет код только при прямом запуске', 'Импортирует модуль', 'Создаёт главную функцию'], 'correct_answer' => 1, 'explanation' => 'Блок выполняется только если файл запущен как скрипт.', 'xp' => 10],
                    ['question' => 'Как установить пакет через pip?', 'type' => 'single', 'options' => ['pip add requests', 'pip install requests', 'pip get requests', 'pip load requests'], 'correct_answer' => 1, 'explanation' => 'pip install <package> устанавливает пакет.', 'xp' => 5],
                    ['question' => 'Для чего нужны аннотации типов?', 'type' => 'single', 'options' => ['Для оптимизации', 'Для подсказок IDE и mypy', 'Для выполнения кода', 'Для документации'], 'correct_answer' => 1, 'explanation' => 'Type hints — подсказки, не влияют на выполнение.', 'xp' => 10],
                    ['question' => 'Что вернёт lambda x: x ** 2?', 'type' => 'single', 'options' => ['Квадрат числа', 'Анонимную функцию', 'Число', 'Ошибку'], 'correct_answer' => 1, 'explanation' => 'lambda создаёт анонимную функцию.', 'xp' => 10],
                    ['question' => 'Почему изменяемые default-аргументы опасны?', 'type' => 'single', 'options' => ['Они медленные', 'Они создаются один раз', 'Они не работают', 'Они занимают много памяти'], 'correct_answer' => 1, 'explanation' => 'Default-аргументы вычисляются один раз при определении функции.', 'xp' => 15],
                ],
            ]),
        ];

        // ===================== MODULE 4: ООП =====================

        $lessons[] = [
            'title' => '4.1 Классы и объекты в Python',
            'slug' => 'py-m4-l1',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Классы и объекты в Python

## Теоретическая часть

Python — язык, где «всё является объектом». Класс — это шаблон для создания объектов.

### Создание класса

```python
class User:
    """Класс, представляющий пользователя."""

    # Атрибут класса (общий для всех экземпляров)
    total_users = 0

    # Конструктор — вызывается при создании объекта
    def __init__(self, name: str, email: str, age: int):
        # Атрибуты экземпляра (уникальны для каждого объекта)
        self.name = name
        self.email = email
        self.age = age
        self._role = "user"  # _ — «защищённый» (convention)
        self.__password = ""  # __ — name mangling (приватный)

        User.total_users += 1

    # Метод экземпляра
    def get_info(self) -> str:
        return f"{self.name} ({self.email}), {self.age} лет"

    def set_password(self, password: str) -> None:
        if len(password) < 6:
            raise ValueError("Пароль должен быть минимум 6 символов")
        self.__password = password

    def check_password(self, password: str) -> bool:
        return self.__password == password

    # Магический метод для строкового представления
    def __str__(self) -> str:
        return f"User: {self.name}"

    def __repr__(self) -> str:
        return f"User('{self.name}', '{self.email}', {self.age})"

    # Статический метод (не зависит от экземпляра или класса)
    @staticmethod
    def validate_email(email: str) -> bool:
        return "@" in email and "." in email

    # Метод класса (работает с классом, не с экземпляром)
    @classmethod
    def create_admin(cls, name: str, email: str) -> "User":
        user = cls(name, email, 30)
        user._role = "admin"
        return user

    @classmethod
    def from_string(cls, data: str) -> "User":
        """Создаёт пользователя из строки: 'Иван,ivan@mail.com,25'"""
        name, email, age = data.split(",")
        return cls(name.strip(), email.strip(), int(age))
```

### Использование класса

```python
# Создание объектов
user1 = User("Иван", "ivan@mail.com", 25)
user2 = User("Мария", "maria@mail.com", 30)

# Вызов методов
print(user1.get_info())      # Иван (ivan@mail.com), 25 лет
print(user1)                 # User: Иван (через __str__)

# Статический метод
print(User.validate_email("test@test.com"))  # True
print(User.validate_email("invalid"))        # False

# Метод класса
admin = User.create_admin("Admin", "admin@site.com")
print(admin.get_info())      # Admin (admin@site.com), 30 лет

# Создание из строки
user3 = User.from_string("Пётр,petr@mail.com,28")

# Магические методы
print(repr(user1))           # User('Иван', 'ivan@mail.com', 25)

# Атрибут класса
print(User.total_users)      # 4
```

### Property — контроль доступа к атрибутам

```python
class Temperature:
    def __init__(self, celsius: float = 0):
        self._celsius = celsius

    @property
    def celsius(self) -> float:
        """Геттер — читаем приватное значение."""
        return self._celsius

    @celsius.setter
    def celsius(self, value: float) -> None:
        """Сеттер — с валидацией."""
        if value < -273.15:
            raise ValueError("Температура ниже абсолютного нуля!")
        self._celsius = value

    @property
    def fahrenheit(self) -> float:
        """Вычисляемое свойство (только чтение)."""
        return self._celsius * 9 / 5 + 32

# Использование
t = Temperature(25)
print(t.celsius)       # 25 — как атрибут, без ()
print(t.fahrenheit)    # 77.0 — вычисляется
t.celsius = 30         # использует setter
# t.celsius = -300     # ValueError!
```

## Примеры кода с объяснениями

```python
class BankAccount:
    def __init__(self, owner: str, balance: float = 0):
        self.owner = owner
        self.__balance = balance  # приватный баланс
        self.__transactions: list[dict] = []

    @property
    def balance(self) -> float:
        return self.__balance

    def deposit(self, amount: float) -> None:
        if amount <= 0:
            raise ValueError("Сумма должна быть положительной")
        self.__balance += amount
        self.__transactions.append({
            "type": "deposit",
            "amount": amount,
            "date": datetime.now()
        })

    def withdraw(self, amount: float) -> None:
        if amount <= 0:
            raise ValueError("Сумма должна быть положительной")
        if amount > self.__balance:
            raise ValueError("Недостаточно средств")
        self.__balance -= amount
        self.__transactions.append({
            "type": "withdraw",
            "amount": amount,
            "date": datetime.now()
        })

    @property
    def transaction_count(self) -> int:
        return len(self.__transactions)

    def __str__(self) -> str:
        return f"Счёт {self.owner}: {self.__balance:.2f}₽"

# Использование
acc = BankAccount("Иван", 10000)
acc.deposit(5000)
acc.withdraw(3000)
print(acc)                      # Счёт Иван: 12000.00₽
print(acc.balance)              # 12000.0
print(acc.transaction_count)    # 2
```

## Практические задания

1. **Книга**: класс `Book` с полями title, author, year, is_available. Методы: borrow(), return_book()
2. **Студент**: класс `Student` с name, grades (список). Методы: add_grade(), average(), is_excellent()
3. **Таймер**: класс `Timer` с методами start(), stop(), reset(). Используйте property elapsed для получения прошедшего времени

## Типичные ошибки

1. ❌ **Забытый self** — первый параметр метода ОБЯЗАТЕЛЬНО self
2. ❌ **self не в __init__** — не объявляйте атрибуты вне __init__
3. ❌ **Путаница @staticmethod и @classmethod** — staticmethod не имеет доступа к классу
4. ❌ **Открытые приватные данные** — в Python нет настоящей приватности, `_` и `__` — соглашения

## Резюме

- `class Name:` — объявление класса
- `__init__` — конструктор (инициализация объекта)
- `self` — ссылка на текущий экземпляр
- `@property` — геттер/сеттер с валидацией
- `@staticmethod` — метод без self
- `@classmethod` — метод, работающий с классом
- `__str__` / `__repr__` — строковое представление
- Все атрибуты в Python — «публичные», _ и __ — соглашения
CONTENT
        ];

        // ===================== LESSON 4.2 =====================

        $lessons[] = [
            'title' => '4.2 Наследование и полиморфизм',
            'slug' => 'py-m4-l2',
            'type' => 'text',
            'sort_order' => 11,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Наследование и полиморфизм

## Теоретическая часть

**Наследование** — механизм, позволяющий создавать новый класс на основе существующего. **Полиморфизм** — способность объектов разных классов отвечать на одни и те же методы по-своему.

### Базовое наследование

```python
class Animal:
    def __init__(self, name: str):
        self.name = name

    def make_sound(self) -> str:
        return "..."
    
    def move(self) -> str:
        return f"{self.name} двигается"

class Dog(Animal):  # Dog наследует Animal
    def make_sound(self) -> str:  # переопределение метода
        return "Гав-гав!"

class Cat(Animal):
    def make_sound(self) -> str:
        return "Мяу!"

class Duck(Animal):
    def make_sound(self) -> str:
        return "Кря-кря!"

    def move(self) -> str:  # переопределение move
        return f"{self.name} плавает"

# Полиморфизм — один интерфейс, разная реализация
animals = [Dog("Шарик"), Cat("Мурка"), Duck("Дональд")]

for animal in animals:
    print(f"{animal.name}: {animal.make_sound()}, {animal.move()}")

# Вывод:
# Шарик: Гав-гав!, Шарик двигается
# Мурка: Мяу!, Мурка двигается
# Дональд: Кря-кря!, Дональд плавает
```

### super() — вызов родительского метода

```python
class Employee:
    def __init__(self, name: str, salary: float):
        self.name = name
        self.salary = salary

    def work(self) -> str:
        return f"{self.name} работает"

    def get_paid(self) -> str:
        return f"{self.name} получил {self.salary}₽"

class Developer(Employee):
    def __init__(self, name: str, salary: float, language: str):
        # Вызов конструктора родителя
        super().__init__(name, salary)
        self.language = language

    def work(self) -> str:
        # Расширение родительского метода
        base = super().work()
        return f"{base} на {self.language}"

class Manager(Employee):
    def __init__(self, name: str, salary: float, team_size: int):
        super().__init__(name, salary)
        self.team_size = team_size

    def work(self) -> str:
        return f"{self.name} управляет командой из {self.team_size} человек"

dev = Developer("Иван", 150000, "Python")
mgr = Manager("Мария", 200000, 5)

print(dev.work())      # Иван работает на Python
print(mgr.work())      # Мария управляет командой из 5 человек
print(dev.get_paid())  # Иван получил 150000₽ (унаследовано)
```

### Абстрактные классы

```python
from abc import ABC, abstractmethod

class Shape(ABC):
    """Абстрактный базовый класс для всех фигур."""

    @abstractmethod
    def area(self) -> float:
        """Вычислить площадь."""
        pass

    @abstractmethod
    def perimeter(self) -> float:
        """Вычислить периметр."""
        pass

    def describe(self) -> str:
        """Конкретный метод — доступен всем наследникам."""
        return f"Площадь: {self.area():.2f}, Периметр: {self.perimeter():.2f}"

class Circle(Shape):
    def __init__(self, radius: float):
        self.radius = radius

    def area(self) -> float:
        return math.pi * self.radius ** 2

    def perimeter(self) -> float:
        return 2 * math.pi * self.radius

class Rectangle(Shape):
    def __init__(self, width: float, height: float):
        self.width = width
        self.height = height

    def area(self) -> float:
        return self.width * self.height

    def perimeter(self) -> float:
        return 2 * (self.width + self.height)

# s = Shape()  # Ошибка! Нельзя создать экземпляр абстрактного класса
circle = Circle(5)
rect = Rectangle(3, 4)

print(circle.describe())  # Площадь: 78.54, Периметр: 31.42
print(rect.describe())    # Площадь: 12.00, Периметр: 14.00
```

### Множественное наследование

```python
class FlyMixin:
    def fly(self) -> str:
        return "Летит!"

class SwimMixin:
    def swim(self) -> str:
        return "Плывёт!"

class WalkMixin:
    def walk(self) -> str:
        return "Идёт!"

class Duck(WalkMixin, SwimMixin, FlyMixin):
    def __init__(self, name: str):
        self.name = name

duck = Duck("Дональд")
print(duck.walk())  # Идёт!
print(duck.swim())  # Плывёт!
print(duck.fly())   # Летит!
print(Duck.__mro__)  # Порядок разрешения методов
```

### Магические методы

```python
class Vector:
    def __init__(self, x: float, y: float):
        self.x = x
        self.y = y

    def __add__(self, other: "Vector") -> "Vector":
        return Vector(self.x + other.x, self.y + other.y)

    def __sub__(self, other: "Vector") -> "Vector":
        return Vector(self.x - other.x, self.y - other.y)

    def __mul__(self, scalar: float) -> "Vector":
        return Vector(self.x * scalar, self.y * scalar)

    def __abs__(self) -> float:
        return (self.x ** 2 + self.y ** 2) ** 0.5

    def __eq__(self, other: "Vector") -> bool:
        return self.x == other.x and self.y == other.y

    def __str__(self) -> str:
        return f"Vector({self.x}, {self.y})"

    def __repr__(self) -> str:
        return f"Vector({self.x!r}, {self.y!r})"

v1 = Vector(2, 3)
v2 = Vector(1, 4)

print(v1 + v2)        # Vector(3, 7) — __add__
print(v1 - v2)        # Vector(1, -1) — __sub__
print(v1 * 3)         # Vector(6, 9) — __mul__
print(abs(v1))        # 3.605... — __abs__
print(v1 == Vector(2, 3))  # True — __eq__
```

## Практические задания

1. **Геометрические фигуры**: создайте иерархию классов Shape → Circle, Rectangle, Triangle с методами area() и perimeter()
2. **Транспорт**: Vehicle → Car, Bike, Truck. Добавьте абстрактный метод move()
3. **Счётчик**: создайте mixin-класс `CountableMixin`, который добавляет подсчёт созданных экземпляров

## Типичные ошибки

1. ❌ **Пропущен вызов super().__init__** — родительский конструктор не вызовется автоматически
2. ❌ **Слишком глубокое наследование** — 3+ уровня — признак плохой архитектуры
3. ❌ **Ромбовидное наследование** — Python решает через MRO (C3 linearization), но лучше избегать
4. ❌ **Наследование вместо композиции** — часто композиция (has-a) лучше наследования (is-a)

## Резюме

- Наследование: `class Child(Parent):`
- `super()` — вызов метода родительского класса
- `@abstractmethod` — абстрактные методы (ABC)
- Полиморфизм — одинаковый интерфейс, разное поведение
- MRO (Method Resolution Order) — порядок поиска методов
- Магические методы: `__add__`, `__sub__`, `__eq__`, `__str__` и др.
- Композиция часто предпочтительнее наследования
- Миксины — классы для добавления функциональности без наследования
CONTENT
        ];

        // ===================== QUIZ 4 =====================

        $lessons[] = [
            'title' => '📝 Тест: ООП в Python',
            'slug' => 'quiz-py-m4',
            'type' => 'quiz',
            'sort_order' => 12,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: ООП в Python',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой первый аргумент метода экземпляра?', 'type' => 'single', 'options' => ['cls', 'self', 'this', 'instance'], 'correct_answer' => 1, 'explanation' => 'self — ссылка на текущий экземпляр класса.', 'xp' => 5],
                    ['question' => 'Как вызвать метод родительского класса?', 'type' => 'single', 'options' => ['parent.method()', 'super().method()', 'base.method()', 'extend.method()'], 'correct_answer' => 1, 'explanation' => 'super() возвращает прокси-объект родительского класса.', 'xp' => 10],
                    ['question' => 'Что такое полиморфизм?', 'type' => 'single', 'options' => ['Создание объектов', 'Одинаковый интерфейс, разная реализация', 'Скрытие данных', 'Наследование свойств'], 'correct_answer' => 1, 'explanation' => 'Полиморфизм — разные классы могут иметь методы с одинаковыми именами.', 'xp' => 10],
                    ['question' => 'Для чего служит @property?', 'type' => 'single', 'options' => ['Создаёт свойство', 'Делает метод доступным как атрибут', 'Приватный метод', 'Статический метод'], 'correct_answer' => 1, 'explanation' => '@property позволяет обращаться к методу как к атрибуту.', 'xp' => 10],
                    ['question' => 'Какой метод вызывается при print(object)?', 'type' => 'single', 'options' => ['__init__', '__str__', '__repr__', '__print__'], 'correct_answer' => 1, 'explanation' => '__str__ определяет строковое представление объекта.', 'xp' => 10],
                    ['question' => 'Что такое MRO?', 'type' => 'single', 'options' => ['Method Return Order', 'Method Resolution Order', 'Multiple Return Option', 'Main Run Order'], 'correct_answer' => 1, 'explanation' => 'MRO — порядок поиска методов при множественном наследовании.', 'xp' => 15],
                    ['question' => 'Как объявить абстрактный метод?', 'type' => 'single', 'options' => ['@abstract', 'def method(): raise Error', 'использовать ABC', 'Никак'], 'correct_answer' => 0, 'explanation' => '@abstractmethod из abc требует переопределения в наследнике.', 'xp' => 15],
                    ['question' => 'Что вернёт isinstance(obj, Class)?', 'type' => 'single', 'options' => ['True/False', 'Тип объекта', 'Класс объекта', 'Имя класса'], 'correct_answer' => 0, 'explanation' => 'isinstance проверяет, является ли объект экземпляром класса.', 'xp' => 10],
                ],
            ]),
        ];

        // ===================== MODULE 5: ФАЙЛЫ И ИСКЛЮЧЕНИЯ =====================

        $lessons[] = [
            'title' => '5.1 Работа с файлами: open, read, write',
            'slug' => 'py-m5-l1',
            'type' => 'text',
            'sort_order' => 13,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Работа с файлами: open, read, write

## Теоретическая часть

### Открытие и закрытие файлов

Python предоставляет несколько способов работы с файлами. Основной — контекстный менеджер `with`, который автоматически закрывает файл.

```python
# ❌ Старый способ — нужно помнить о закрытии
file = open("data.txt", "r")
content = file.read()
file.close()  # легко забыть!

# ✅ Контекстный менеджер — автоматическое закрытие
with open("data.txt", "r", encoding="utf-8") as file:
    content = file.read()
# файл автоматически закрыт
```

### Режимы открытия

| Режим | Описание | Курсор |
|-------|----------|--------|
| `"r"` | Чтение (текст) | Начало |
| `"w"` | Запись (перезапись) | Начало |
| `"a"` | Дозапись в конец | Конец |
| `"x"` | Создание + запись (ошибка если есть) | Начало |
| `"r+"` | Чтение + запись | Начало |
| `"w+"` | Чтение + запись (очищает файл) | Начало |
| `"a+"` | Чтение + дозапись | Конец |
| `"rb"` | Чтение (бинарный) | Начало |
| `"wb"` | Запись (бинарный) | Начало |

### Чтение файлов

```python
# Чтение целиком
with open("data.txt", "r", encoding="utf-8") as f:
    content = f.read()  # вся строка

# Построчное чтение (для больших файлов)
with open("large_file.log", "r", encoding="utf-8") as f:
    for line in f:  # читает по одной строке, не загружая весь файл
        print(line.strip())

# В список строк
with open("data.txt", "r", encoding="utf-8") as f:
    lines = f.readlines()  # список всех строк

# Ограничение символов
with open("data.txt", "r", encoding="utf-8") as f:
    chunk = f.read(100)  # первые 100 символов
```

### Запись в файлы

```python
# Запись строки
with open("output.txt", "w", encoding="utf-8") as f:
    f.write("Hello, World!\n")
    f.write("Вторая строка\n")

# Запись списка строк
lines = ["Строка 1\n", "Строка 2\n", "Строка 3\n"]
with open("output.txt", "w", encoding="utf-8") as f:
    f.writelines(lines)

# Дозапись
with open("log.txt", "a", encoding="utf-8") as f:
    f.write("Новая запись в лог\n")
```

### Работа с JSON

```python
import json

# Запись JSON
data = {
    "name": "Иван",
    "age": 25,
    "skills": ["Python", "JavaScript"],
    "is_active": True,
    "salary": None,
}

with open("user.json", "w", encoding="utf-8") as f:
    json.dump(data, f, ensure_ascii=False, indent=2)

# Чтение JSON
with open("user.json", "r", encoding="utf-8") as f:
    loaded = json.load(f)
    print(loaded["name"])  # Иван

# Преобразование в/из строки
json_str = json.dumps(data, ensure_ascii=False, indent=2)
parsed = json.loads(json_str)
```

### Работа с CSV

```python
import csv

# Запись CSV
with open("users.csv", "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["ID", "Имя", "Email"])
    writer.writerow([1, "Иван", "ivan@mail.com"])
    writer.writerow([2, "Мария", "maria@mail.com"])

# Чтение CSV
with open("users.csv", "r", encoding="utf-8") as f:
    reader = csv.reader(f)
    for row in reader:
        print(row)  # ['ID', 'Имя', 'Email'], потом ['1', 'Иван', 'ivan@mail.com']

# CSV как словари (с заголовками)
with open("users.csv", "r", encoding="utf-8") as f:
    reader = csv.DictReader(f)
    for row in reader:
        print(row["Имя"], row["Email"])
```

### Работа с файловой системой

```python
import os
import shutil
from pathlib import Path

# os.path — проверки
os.path.exists("file.txt")     # существует?
os.path.isfile("file.txt")     # это файл?
os.path.isdir("folder")        # это папка?
os.path.getsize("file.txt")    # размер в байтах

# pathlib — современный API (Python 3.4+)
path = Path("documents/text.txt")
path.name        # "text.txt"
path.stem        # "text"
path.suffix      # ".txt"
path.parent      # "documents"
path.exists()    # True/False

# Создание/удаление
Path("new_folder").mkdir(exist_ok=True)
Path("temp.txt").write_text("content", encoding="utf-8")
content = Path("temp.txt").read_text(encoding="utf-8")

# Копирование и перемещение
shutil.copy("source.txt", "target.txt")
shutil.move("source.txt", "archive/source.txt")
```

## Примеры кода с объяснениями

```python
# Кэширование данных в JSON
import json
from pathlib import Path

def cache_data(key: str, data: any, cache_dir: str = ".cache") -> None:
    """Сохраняет данные в JSON-файл для кэширования."""
    Path(cache_dir).mkdir(exist_ok=True)
    cache_file = Path(cache_dir) / f"{key}.json"
    cache_file.write_text(
        json.dumps(data, ensure_ascii=False, indent=2),
        encoding="utf-8"
    )

def load_cached(key: str, cache_dir: str = ".cache") -> any:
    """Загружает данные из кэша."""
    cache_file = Path(cache_dir) / f"{key}.json"
    if cache_file.exists():
        return json.loads(cache_file.read_text(encoding="utf-8"))
    return None

# Конвертер CSV в JSON
def csv_to_json(csv_path: str, json_path: str) -> None:
    """Конвертирует CSV файл в JSON."""
    import csv, json

    with open(csv_path, "r", encoding="utf-8") as f:
        reader = csv.DictReader(f)
        data = list(reader)

    with open(json_path, "w", encoding="utf-8") as f:
        json.dump(data, f, ensure_ascii=False, indent=2)
```

## Практические задания

1. **Заметки**: напишите программу для сохранения/чтения заметок. Каждая заметка — строка с датой и текстом. Сохраняйте в файл `notes.txt`
2. **Счётчик посещений**: при каждом запуске скрипта читайте число из файла, увеличивайте на 1 и сохраняйте
3. **To-Do JSON**: создайте todo-приложение: add, list, complete, delete. Храните данные в `todos.json`

## Типичные ошибки

1. ❌ **Забытая кодировка** — всегда указывайте `encoding="utf-8"` для работы с русским текстом
2. ❌ **Забытый newline="" в CSV** — может добавить лишние пустые строки
3. ❌ **Файл не существует** — всегда проверяйте `exists()` или используйте try/except
4. ❌ **Режим "w" очищает файл** — если нужно дозаписать, используйте "a"

## Резюме

- `with open(...) as f:` — контекстный менеджер, гарантирует закрытие файла
- Режимы: `"r"` (чтение), `"w"` (запись), `"a"` (дозапись)
- `encoding="utf-8"` обязательна для не-ASCII текста
- `json.dump/load` — работа с JSON
- `csv.reader/writer` — работа с CSV
- `Path` из pathlib — современный API для путей
- Всегда закрывайте файлы (with делает это автоматически)
CONTENT
        ];

        // ===================== LESSON 5.2 =====================

        $lessons[] = [
            'title' => '5.2 Обработка исключений: try/except/finally',
            'slug' => 'py-m5-l2',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Обработка исключений: try/except/finally

## Теоретическая часть

**Исключения (exceptions)** — это события, возникающие во время выполнения программы и нарушающие нормальный поток инструкций. В Python исключения — это объекты.

### Базовая конструкция

```python
try:
    # Код, который может вызвать ошибку
    number = int(input("Введите число: "))
    result = 10 / number
    print(f"Результат: {result}")

except ValueError:
    # Обработка конкретной ошибки (не число)
    print("Ошибка: введите целое число!")

except ZeroDivisionError:
    # Обработка деления на ноль
    print("Ошибка: делить на ноль нельзя!")

except Exception as e:
    # Любая другая ошибка (catch-all)
    print(f"Неизвестная ошибка: {e}")

else:
    # Выполняется, если не было исключения
    print("Всё прошло успешно!")

finally:
    # Выполняется ВСЕГДА (и при ошибке, и при успехе)
    print("Это выполняется в любом случае")
```

### Встроенные исключения

```python
# Наследование исключений
# BaseException
#   ├── SystemExit
#   ├── KeyboardInterrupt
#   └── Exception
#         ├── ArithmeticError
#         │   ├── ZeroDivisionError
#         │   ├── OverflowError
#         │   └── FloatingPointError
#         ├── LookupError
#         │   ├── IndexError
#         │   └── KeyError
#         ├── ValueError
#         ├── TypeError
#         ├── FileNotFoundError
#         └── и ещё ~50 видов

# Типичные исключения
try:
    # ValueError — неверное значение
    int("abc")

    # TypeError — неверный тип
    "5" + 3

    # IndexError — выход за границы списка
    [1, 2, 3][10]

    # KeyError — нет ключа в словаре
    {"a": 1}["b"]

    # FileNotFoundError — файл не найден
    open("nonexistent.txt")

except ValueError:
    print("Нельзя преобразовать!")
except TypeError:
    print("Несовместимые типы!")
except IndexError:
    print("Индекс вне диапазона!")
except KeyError:
    print("Ключ не найден!")
except FileNotFoundError:
    print("Файл не существует!")
```

### raise — выброс исключения

```python
def validate_age(age: int) -> None:
    """Проверяет возраст на допустимость."""
    if not isinstance(age, int):
        raise TypeError("Возраст должен быть целым числом")
    if age < 0 or age > 150:
        raise ValueError(f"Недопустимый возраст: {age}")
    if age < 18:
        raise PermissionError("Доступ запрещён — вы несовершеннолетний")

# Использование
try:
    validate_age(15)
except PermissionError as e:
    print(e)  # Доступ запрещён — вы несовершеннолетний
except (TypeError, ValueError) as e:
    print(f"Ошибка валидации: {e}")
```

### Создание своих исключений

```python
class PaymentError(Exception):
    """Базовое исключение для платежей."""
    pass

class InsufficientFundsError(PaymentError):
    """Недостаточно средств на счету."""
    def __init__(self, balance: float, required: float):
        self.balance = balance
        self.required = required
        super().__init__(f"Недостаточно средств: {balance}₽, требуется {required}₽")

class CardExpiredError(PaymentError):
    """Карта просрочена."""
    def __init__(self, card_number: str):
        super().__init__(f"Карта {card_number[-4:]} просрочена")

# Использование кастомных исключений
def process_payment(balance: float, amount: float, card_date: str) -> None:
    if amount <= 0:
        raise PaymentError("Сумма должна быть положительной")
    if balance < amount:
        raise InsufficientFundsError(balance, amount)
    print(f"Платёж {amount}₽ успешно проведён!")

# Обработка
try:
    process_payment(1000, 2000, "12/28")
except InsufficientFundsError as e:
    print(f"Ошибка: {e}")  # Недостаточно средств: 1000₽, требуется 2000₽
    print(f"Не хватает: {e.required - e.balance}₽")
except PaymentError as e:
    print(f"Платёжная ошибка: {e}")
```

### Контекстные менеджеры и исключения

```python
# contextlib для подавления исключений
from contextlib import suppress, contextmanager

# Подавление конкретных исключений
with suppress(FileNotFoundError):
    os.remove("temp_file.txt")  # не вызовет ошибку, если файла нет

# Создание своего контекстного менеджера
@contextmanager
def open_file(path: str, mode: str = "r"):
    """Контекстный менеджер для работы с файлом."""
    try:
        file = open(path, mode, encoding="utf-8")
        yield file
    finally:
        file.close()

# Использование
with open_file("data.txt", "r") as f:
    content = f.read()
```

### Лучшие практики

```python
# 1. Будьте конкретны — не ловите голый except
try:
    result = risky_operation()
except Exception:  # ❌ Слишком широко
    pass

# ✅ Ловите конкретные исключения
except (ValueError, KeyError) as e:
    logger.error(f"Ошибка данных: {e}")

# 2. Не подавляйте ошибки молча
try:
    process()
except Exception:
    pass  # ❌ Ничего не делает!

# ✅ Логируйте или перевыбрасывайте
except Exception as e:
    logger.exception("Ошибка обработки")  # с traceback
    raise  # перевыброс

# 3. EAFP vs LBYL
# LBYL (Look Before You Leap)
if os.path.exists("file.txt"):
    with open("file.txt") as f:
        content = f.read()

# EAFP (Easier to Ask for Forgiveness than Permission) — Pythonic!
try:
    with open("file.txt") as f:
        content = f.read()
except FileNotFoundError:
    content = ""

# 4. Чистка ресурсов
try:
    conn = database.connect()
    conn.execute("...")
finally:
    conn.close()  # закрываем в любом случае

# Или через контекстный менеджер
with database.connect() as conn:
    conn.execute("...")
```

## Практические задания

1. **Калькулятор с обработкой ошибок**: оберните все операции в try/except — деление на ноль, неверный ввод
2. **Загрузка файла**: функция `safe_read(path)` которая возвращает содержимое или None при ошибке
3. **Кастомное исключение**: создайте `ValidationError`, функция `validate_user(data)` проверяет наличие полей name, email, age

## Типичные ошибки

1. ❌ **Голый except:** — ловит ВСЁ, включая SystemExit и KeyboardInterrupt. Используйте `except Exception:`
2. ❌ **Игнорирование ошибок** — `except: pass` делает ошибки невидимыми
3. ❌ **Слишком много кода в try** — оборачивайте только минимальный блок, который может вызвать ошибку
4. ❌ **Забытый finally** — файлы, соединения, блокировки должны быть закрыты

## Резюме

- `try/except` — перехват исключений
- `else` — выполняется если не было исключения
- `finally` — выполняется всегда (чистка ресурсов)
- `raise` — выброс исключения (своего или встроенного)
- Создавайте свои исключения через наследование от Exception
- EAFP (Easier to Ask for Forgiveness) — Python-стиль
- Будьте конкретны в типах исключений
- Не подавляйте ошибки — логируйте или перевыбрасывайте
CONTENT
        ];

        // ===================== FINAL QUIZ =====================

        $lessons[] = [
            'title' => '📝 Финальный тест: Python',
            'slug' => 'quiz-py-final',
            'type' => 'quiz',
            'sort_order' => 15,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Финальный тест: Python от основ до ООП',
                'passing_score' => 80,
                'questions' => [
                    ['question' => 'Какой метод называется при print(obj)?', 'type' => 'single', 'options' => ['__init__', '__str__', '__repr__', '__print__'], 'correct_answer' => 1, 'explanation' => '__str__ определяет строковое представление объекта.', 'xp' => 5],
                    ['question' => 'Что выведет print(type(42))?', 'type' => 'single', 'options' => ['int', '<class "int">', '"int"', '42'], 'correct_answer' => 1, 'explanation' => 'type возвращает объект типа, print показывает <class "int">.', 'xp' => 5],
                    ['question' => 'Как создать список квадратов чисел от 0 до 9?', 'type' => 'single', 'options' => ['[x**2 for x in range(10)]', 'map(x**2, range(10))', 'list(x**2 for x in 10)', 'for x in range(10): x**2'], 'correct_answer' => 0, 'explanation' => 'List comprehension — краткий способ создания списков.', 'xp' => 10],
                    ['question' => 'Что делает оператор with?', 'type' => 'single', 'options' => ['Создаёт поток', 'Гарантирует закрытие ресурса', 'Открывает файл', 'Выполняет код'], 'correct_answer' => 1, 'explanation' => 'Контекстный менеджер гарантирует освобождение ресурса.', 'xp' => 10],
                    ['question' => 'Как объявить абстрактный класс?', 'type' => 'single', 'options' => ['class Abstract:', 'class MyClass(ABC):', '@abstract class MyClass:', 'abstract class MyClass:'], 'correct_answer' => 1, 'explanation' => 'Класс наследует ABC из модуля abc.', 'xp' => 10],
                    ['question' => 'Что такое *args?', 'type' => 'single', 'options' => ['Именованные аргументы', 'Произвольные позиционные аргументы', 'Аргументы по умолчанию', 'Тип аргумента'], 'correct_answer' => 1, 'explanation' => '*args собирает все переданные позиционные аргументы в кортеж.', 'xp' => 10],
                    ['question' => 'Какой режим открытия файла для дозаписи?', 'type' => 'single', 'options' => ['"w"', '"a"', '"r"', '"x"'], 'correct_answer' => 1, 'explanation' => '"a" — append, дозапись в конец файла.', 'xp' => 5],
                    ['question' => 'Что возвращает функция без return?', 'type' => 'single', 'options' => ['0', 'None', 'False', 'Ошибку'], 'correct_answer' => 1, 'explanation' => 'Без return функция возвращает None.', 'xp' => 5],
                    ['question' => 'Какая функция сериализует объект в JSON строку?', 'type' => 'single', 'options' => ['json.dump()', 'json.dumps()', 'json.load()', 'json.serialize()'], 'correct_answer' => 1, 'explanation' => 'json.dumps — сериализация в строку (s = string).', 'xp' => 10],
                    ['question' => 'Когда выполняется блок else в try?', 'type' => 'single', 'options' => ['После finally', 'Если не было исключения', 'При любой ошибке', 'Никогда'], 'correct_answer' => 1, 'explanation' => 'else в try выполняется только если не было исключения.', 'xp' => 10],
                    ['question' => 'Что делает super()?', 'type' => 'single', 'options' => ['Создаёт супер-объект', 'Вызывает метод родительского класса', 'Ускоряет код', 'Удаляет объект'], 'correct_answer' => 1, 'explanation' => 'super() возвращает прокси для вызова методов родителя.', 'xp' => 10],
                    ['question' => 'Какой метод файла читает одну строку?', 'type' => 'single', 'options' => ['read()', 'readline()', 'readlines()', 'readone()'], 'correct_answer' => 1, 'explanation' => 'readline() читает одну строку из файла.', 'xp' => 5],
                    ['question' => 'Что такое set?', 'type' => 'single', 'options' => ['Упорядоченная коллекция', 'Множество уникальных элементов', 'Словарь', 'Кортеж'], 'correct_answer' => 1, 'explanation' => 'set — неупорядоченное множество уникальных элементов.', 'xp' => 5],
                    ['question' => 'Как в Python обозначается отсутствие значения?', 'type' => 'single', 'options' => ['null', 'None', 'undefined', 'nil'], 'correct_answer' => 1, 'explanation' => 'None — аналог null в других языках.', 'xp' => 5],
                    ['question' => 'Что делает декоратор @property?', 'type' => 'single', 'options' => ['Меняет тип', 'Делает метод атрибутом', 'Удаляет метод', 'Кэширует значение'], 'correct_answer' => 1, 'explanation' => '@property позволяет обращаться к методу как к атрибуту без ().', 'xp' => 15],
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
