<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 5,
        'title' => 'Python: Фундаментальный курс программирования',
        'slug' => 'python-ot-novichka-do-professionala',
        'description' => 'Изучение Python от синтаксиса до ООП, работы с данными и веб-разработки. 8 модулей, 15 уроков с практическими заданиями и тестами.',
        'full_description' => <<<'COURSE_DATA'
## О курсе

Python — один из самых популярных языков программирования в мире. Он используется в веб-разработке (Django, FastAPI), Data Science, машинном обучении, автоматизации и DevOps. Этот курс проведёт вас от полного нуля до уверенного написания программ на Python.

## Программа курса

### Модуль 1: Основы Python
- Установка, первый код, REPL
- Переменные и типы данных
- Управляющие конструкции (if, for, while)
- PEP 8 — стандарт оформления

### Модуль 2: Строки и коллекции
- Строки: методы, f-строки, форматирование
- Списки, кортежи, множества
- List comprehensions, срезы

### Модуль 3: Функции и модули
- Функции: def, args, kwargs, return
- Lambda, map, filter
- Модули и импорты
- Стандартная библиотека

### Модуль 4: ООП
- Классы и объекты
- Наследование и полиморфизм
- Магические методы и property
- Абстрактные классы

### Модуль 5: Файлы и исключения
- Работа с файлами (open, read, write)
- JSON и CSV
- Обработка исключений (try/except)
- Кастомные исключения

## Чему вы научитесь
- Писать чистый Python-код (PEP 8)
- Использовать ООП: классы, наследование, инкапсуляция
- Работать с файлами, JSON, CSV
- Обрабатывать ошибки через исключения
- Использовать стандартную библиотеку
- Писать функции, модули и импорты
COURSE_DATA,
        'level' => 'beginner',
        'language' => 'ru',
        'price' => 0,
        'subscription_required' => true,
        'duration' => 12000,
        'lessons_count' => 15,
        'featured' => true,
        'featured_image' => '/curses/python.png',
        'status' => 'published',
        'published_at' => 'now',
        'requirements' => json_encode([
            'Базовые навыки работы с ПК',
            'VS Code / PyCharm',
            'Python 3.10+',
        ], JSON_UNESCAPED_UNICODE),
        'what_you_will_learn' => json_encode([
            'Синтаксис Python и типы данных',
            'Управляющие конструкции (if, for, while)',
            'Функции, модули и импорты',
            'ООП: классы, наследование, инкапсуляция',
            'Работа с файлами и исключениями',
            'Основы работы с данными (JSON, CSV)',
        ], JSON_UNESCAPED_UNICODE),
        'target_audience' => json_encode([
            'Начинающие программисты',
            'Студенты IT',
            'Аналитики данных',
        ], JSON_UNESCAPED_UNICODE),
        'technologies' => ['python'],
    ],

    'lessons' => [
        // ===================== MODULE 1: ОСНОВЫ PYTHON =====================
        [
            'title' => '1.1 Введение в Python: установка и первый код',
            'slug' => 'py-m1-l1',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'LESSON_DATA'
# Введение в Python: установка и первый код

## Теоретическая часть

**Python** — высокоуровневый интерпретируемый язык программирования, созданный Гвидо ван Россумом в 1991 году. Философия Python: «краткость и читаемость».

### Почему Python?
| Сфера | Примеры |
|-------|---------|
| Веб-разработка | Django, FastAPI, Flask |
| Data Science | Pandas, NumPy |
| ML/AI | PyTorch, TensorFlow |
| Автоматизация | Selenium, BeautifulSoup |
| DevOps | Ansible |

### Установка
```bash
# Проверка
python3 --version

# macOS
brew install python@3.12

# Ubuntu/Debian
sudo apt install python3 python3-pip

# REPL — интерактивный режим
python3
>>> 2 + 2
4
>>> print("Hello!")
Hello!
>>> exit()
```

### Первая программа
```python
# hello.py
print("Привет, мир!")
print(2 + 2)  # 4
```

### PEP 8 — стандарт оформления
- Отступы: 4 пробела
- Имена: snake_case
- Классы: CamelCase
- Длина строки: до 79 символов

```python
def calculate_average(numbers):
    """Вычисляет среднее арифметическое."""
    total = sum(numbers)
    count = len(numbers)
    return total / count
```

## Практические задания
1. Установите Python, проверьте версию: `python3 --version`
2. Создайте hello.py, выведите своё имя и возраст
3. В REPL посчитайте: `(25 + 17) * 3 - 5 ** 2`

## Резюме
Python — читаемый, мощный язык. Установка через python.org. REPL для экспериментов. PEP 8 — стандарт оформления. print() — основная функция вывода.
LESSON_DATA,
        ],
        [
            'title' => '1.2 Переменные и базовые типы данных',
            'slug' => 'py-m1-l2',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'LESSON_DATA'
# Переменные и базовые типы данных

## Теоретическая часть

В Python **динамическая типизация** — тип определяется значением.

```python
age = 25              # int — целое
price = 19.99         # float — дробное
name = "Иван"         # str — строка
is_active = True      # bool — логическое
result = None         # NoneType — отсутствие значения
```

**Системы счисления:**
```python
0b11111111  # двоичная (255)
0o377       # восьмеричная (255)
0xFF        # шестнадцатеричная (255)
```

**Преобразование типов:**
```python
int("42")       # 42
float("3.14")   # 3.14
str(42)         # "42"
bool(1)         # True
bool(0)         # False
bool("")        # False — пустая строка
```

## Пример кода
```python
# Калькулятор зарплаты
hours = 40
rate = 15.50
salary = hours * rate
print(f"Зарплата: {salary}₽")
print(f"Тип: {type(salary)}")  # <class 'float'>

# Множественное присваивание
x, y, z = 1, 2, 3
a, b = b, a  # обмен значений
```

## Практические задания
1. Создайте переменные: имя, возраст, рост, студент
2. Конвертируйте температуру из °C в °F
3. Рассчитайте ИМТ (вес / рост²)

## Резюме
Динамическая типизация. Основные типы: int, float, str, bool, NoneType. type() — узнать тип. Не путайте None и False. Pythonic: лучше спросить прощения, чем разрешения.
LESSON_DATA,
        ],
        [
            'title' => '1.3 Управляющие конструкции: if, for, while',
            'slug' => 'py-m1-l3',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'LESSON_DATA'
# Управляющие конструкции: if, for, while

## Теоретическая часть

### if/elif/else
```python
age = 18
if age >= 18:
    print("Взрослый")
elif age >= 12:
    print("Подросток")
else:
    print("Ребёнок")

# Тернарный оператор
status = "взрослый" if age >= 18 else "несовершеннолетний"

# match-case (Python 3.10+)
match command:
    case "start":
        print("Запуск...")
    case "stop":
        print("Остановка...")
    case _:
        print("Неизвестная команда")
```

### for — итерация
```python
for i in range(5):      # 0, 1, 2, 3, 4
for i in range(2, 10, 2):  # 2, 4, 6, 8
for fruit in ["яблоко", "банан"]:
for index, fruit in enumerate(fruits):
for key, value in user.items():
```

### while — с условием
```python
secret = 7
guess = -1
while guess != secret:
    guess = int(input("Угадай число: "))
```

### break, continue, else
```python
for n in range(2, 10):
    for x in range(2, n):
        if n % x == 0:
            break
    else:
        print(f"{n} — простое число")
```

## Пример: FizzBuzz
```python
for i in range(1, 31):
    if i % 15 == 0:
        print("FizzBuzz")
    elif i % 3 == 0:
        print("Fizz")
    elif i % 5 == 0:
        print("Buzz")
    else:
        print(i)
```

## Практические задания
1. FizzBuzz: от 1 до 30
2. Сумма чисел от 1 до N
3. Проверка пароля (макс. 3 попытки)

## Резюме
if/elif/else для условий. for для итерации. while для циклов с условием. break/continue для управления. match-case (Python 3.10+). Отступы — синтаксис.
LESSON_DATA,
        ],

        // QUIZ 1
        [
            'title' => '📝 Тест: Основы Python',
            'slug' => 'quiz-py-m1',
            'type' => 'quiz',
            'sort_order' => 3,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест: Основы Python',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой тип у переменной x = 3.14?', 'type' => 'single', 'options' => ['int', 'float', 'str'], 'correct_answer' => 1, 'explanation' => 'Числа с точкой — тип float.', 'xp' => 5],
                    ['question' => 'Что вернёт type("42")?', 'type' => 'single', 'options' => ['<class "int">', '<class "str">', '<class "float">'], 'correct_answer' => 1, 'explanation' => 'Кавычки означают строку.', 'xp' => 5],
                    ['question' => 'Что выведет range(3)?', 'type' => 'single', 'options' => ['[1, 2, 3]', '[0, 1, 2]', '[0, 1, 2, 3]'], 'correct_answer' => 1, 'explanation' => 'range(3) даёт 0, 1, 2.', 'xp' => 5],
                    ['question' => 'Что такое None?', 'type' => 'single', 'options' => ['Ноль', 'Отсутствие значения', 'Пустая строка'], 'correct_answer' => 1, 'explanation' => 'None — отсутствие значения.', 'xp' => 10],
                    ['question' => 'Какой стандарт оформления в Python?', 'type' => 'single', 'options' => ['PEP 8', 'PEP 20', 'PSR-1'], 'correct_answer' => 0, 'explanation' => 'PEP 8 — стандарт оформления.', 'xp' => 10],
                    ['question' => 'Что выведет print(3 * "abc")?', 'type' => 'single', 'options' => ['abcabcabc', 'abc3', 'Ошибка'], 'correct_answer' => 0, 'explanation' => 'Умножение строки повторяет её.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 2: СТРОКИ И КОЛЛЕКЦИИ =====================
        [
            'title' => '2.1 Строки: методы и f-строки',
            'slug' => 'py-m2-l1',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Строки: методы и f-строки

## Теоретическая часть

Строки в Python **неизменяемы** (immutable) — все изменения создают новую строку.

**f-строки (Python 3.6+):**
```python
name = "Иван"
age = 25
print(f"Имя: {name}, Возраст: {age}")
print(f"Зарплата: {salary:.2f}₽")
print(f"Процент: {0.25:.1%}")
```

**Методы строк:**
```python
text = "  Привет, Python!  "

text.strip()           # "Привет, Python!"
text.upper()           # "  ПРИВЕТ, PYTHON!  "
text.lower()           # "  привет, python!  "
text.find("Python")    # 11
text.replace("Python", "Java")
text.split(",")        # ["Привет", " Python!  "]
", ".join(["a", "b"])  # "a, b"

"Hello".startswith("He")  # True
"123".isdigit()           # True
"Hello123".isalpha()      # False
```

## Пример кода
```python
def validate_email(email: str) -> bool:
    email = email.strip().lower()
    if "@" not in email or email.count("@") != 1:
        return False
    local, domain = email.split("@")
    return bool(local) and bool(domain) and "." in domain
```

## Практические задания
1. Функция reverse_string(s) — переворот строки
2. Функция count_vowels(s) — подсчёт гласных
3. Форматирование номера: "9991234567" → "+7 (999) 123-45-67"

## Резюме
Строки неизменяемы. f-строки — современный способ форматирования. split/join для разбиения/склейки. strip() для очистки от пробелов.
LESSON_DATA,
        ],
        [
            'title' => '2.2 Списки, кортежи, множества',
            'slug' => 'py-m2-l2',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Списки, кортежи, множества

## Теоретическая часть

### Списки (list) — изменяемые, упорядоченные
```python
nums = [1, 2, 3, 4, 5]
nums.append(6)        # [1, 2, 3, 4, 5, 6]
nums.insert(0, 0)     # [0, 1, 2, 3, 4, 5, 6]
nums.pop()            # удалить последний
nums.sort()           # сортировка (мутирует!)
sorted(nums)          # новый список (не мутирует)
nums[1:3]             # срез: [2, 3]
nums[::-1]            # реверс
```

**List comprehensions:**
```python
squares = [i ** 2 for i in range(10)]
# [0, 1, 4, 9, 16, 25, 36, 49, 64, 81]

even_squares = [i ** 2 for i in range(20) if i % 2 == 0]
```

### Кортежи (tuple) — неизменяемые
```python
point = (1, 2)
x, y = point  # распаковка
```

### Множества (set) — уникальные
```python
unique = {1, 2, 3, 2, 1}  # {1, 2, 3}
a | b  # объединение
a & b  # пересечение
a - b  # разность
```

## Пример кода
```python
# Удаление дубликатов
words = ["a", "b", "a", "c"]
unique = list(set(words))  # ['a', 'b', 'c']

# Сглаживание списка
nested = [[1, 2], [3, 4]]
flat = [item for sublist in nested for item in sublist]
```

## Практические задания
1. Функция unique(items) — уникальные элементы в порядке появления
2. Функция intersection(a, b) — общие элементы
3. Чётные квадраты через list comprehension

## Резюме
list — изменяемый. tuple — неизменяемый, быстрый. set — уникальный, быстрый поиск. List comprehensions: [expr for item in iterable if condition].
LESSON_DATA,
        ],

        // QUIZ 2
        [
            'title' => '📝 Тест: Строки и списки',
            'slug' => 'quiz-py-m2',
            'type' => 'quiz',
            'sort_order' => 6,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Строки и коллекции',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что делает split()?', 'type' => 'single', 'options' => ['Объединяет', 'Разбивает на список', 'Удаляет пробелы'], 'correct_answer' => 1, 'explanation' => 'split разбивает строку по разделителю.', 'xp' => 5],
                    ['question' => 'Что выведет [1, 2, 3][::-1]?', 'type' => 'single', 'options' => ['[1, 2, 3]', '[3, 2, 1]', 'Ошибка'], 'correct_answer' => 1, 'explanation' => 'Срез с шагом -1 переворачивает.', 'xp' => 10],
                    ['question' => 'Какой тип не содержит дубликаты?', 'type' => 'single', 'options' => ['list', 'tuple', 'set'], 'correct_answer' => 2, 'explanation' => 'set — уникальные элементы.', 'xp' => 5],
                    ['question' => 'Что выведет [x**2 for x in range(4)]?', 'type' => 'single', 'options' => ['[0, 1, 4, 9]', '[1, 4, 9, 16]', '[0, 1, 4, 9, 16]'], 'correct_answer' => 0, 'explanation' => 'range(4) = [0, 1, 2, 3].', 'xp' => 15],
                    ['question' => 'Как добавить элемент в конец списка?', 'type' => 'single', 'options' => ['append()', 'push()', 'add()'], 'correct_answer' => 0, 'explanation' => 'append добавляет в конец.', 'xp' => 5],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 3: ФУНКЦИИ И МОДУЛИ =====================
        [
            'title' => '3.1 Функции: def, аргументы, return',
            'slug' => 'py-m3-l1',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Функции: def, аргументы, return

## Теоретическая часть

```python
def greet(name: str) -> str:
    """Возвращает приветствие."""
    return f"Привет, {name}!"
```

**Параметры:**
```python
# Значения по умолчанию
def create_user(name, role="user", is_active=True):
    return {"name": name, "role": role, "active": is_active}

# *args — произвольное количество позиционных
def sum_all(*numbers):
    return sum(numbers)
sum_all(1, 2, 3, 4, 5)  # 15

# **kwargs — произвольное количество именованных
def create_profile(**kwargs):
    for key, value in kwargs.items():
        print(f"{key}: {value}")

# Lambda
square = lambda x: x ** 2
students.sort(key=lambda s: s["grade"], reverse=True)
```

**⚠️ Изменяемые default-аргументы:**
```python
def bad(item, target=[]):   # ❌ список создаётся один раз!
    target.append(item)
    return target

def good(item, target=None):  # ✅
    if target is None:
        target = []
    target.append(item)
    return target
```

## Пример: декоратор-таймер
```python
import time

def timer(func):
    def wrapper(*args, **kwargs):
        start = time.time()
        result = func(*args, **kwargs)
        print(f"{func.__name__}: {time.time() - start:.4f} сек")
        return result
    return wrapper

@timer
def slow_function():
    time.sleep(1)
    return "Готово"
```

## Практические задания
1. Функция calc(a, b, op) — калькулятор (+, -, *, /, **)
2. Функция is_anagram(s1, s2) — проверка анаграммы
3. apply_twice(f, x) — применить функцию дважды

## Резюме
def name(params) -> type: — объявление. *args — кортеж. **kwargs — словарь. Lambda для map/filter/sort. Default-аргументы создаются один раз.
LESSON_DATA,
        ],
        [
            'title' => '3.2 Модули и импорты',
            'slug' => 'py-m3-l2',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Модули и импорты

## Теоретическая часть

**Модуль** — файл с расширением `.py`.

**Импорт:**
```python
import math
from math import sqrt, pi
import numpy as np
from datetime import datetime, timedelta
```

**if __name__ == "__main__":**
```python
def add(a, b):
    return a + b

if __name__ == "__main__":
    print("Тестирование:")
    print(f"5 + 3 = {add(5, 3)}")
```

**Стандартная библиотека:**
```python
import os, sys, json, csv, re
import random, statistics
from collections import Counter, defaultdict
from pathlib import Path
```

**pip:**
```bash
python -m venv venv
source venv/bin/activate
pip install requests
pip freeze > requirements.txt
```

## Практические задания
1. Создайте модуль utils.py с reverse(s) и is_palindrome(s)
2. Используйте random для генерации пароля
3. Напишите скрипт: сколько дней до Нового года

## Резюме
import module, from module import name. if __name__ == "__main__" для защиты при импорте. Стандартная библиотека огромна. pip + venv — обязательно.
LESSON_DATA,
        ],

        // QUIZ 3
        [
            'title' => '📝 Тест: Функции и модули',
            'slug' => 'quiz-py-m3',
            'type' => 'quiz',
            'sort_order' => 9,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Функции и модули',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Как объявить функцию?', 'type' => 'single', 'options' => ['function name():', 'def name():', 'fn name():'], 'correct_answer' => 1, 'explanation' => 'def для объявления функции.', 'xp' => 5],
                    ['question' => 'Что вернёт функция без return?', 'type' => 'single', 'options' => ['0', 'None', 'False'], 'correct_answer' => 1, 'explanation' => 'Без return → None.', 'xp' => 5],
                    ['question' => 'Что делает if __name__ == "__main__"?', 'type' => 'single', 'options' => ['Проверяет версию', 'Выполняет код при прямом запуске', 'Импортирует модуль'], 'correct_answer' => 1, 'explanation' => 'Код выполняется только при запуске файла как скрипта.', 'xp' => 10],
                    ['question' => 'Как установить пакет?', 'type' => 'single', 'options' => ['pip add', 'pip install', 'pip get'], 'correct_answer' => 1, 'explanation' => 'pip install <package>.', 'xp' => 5],
                    ['question' => 'Для чего *args?', 'type' => 'single', 'options' => ['Ключевые аргументы', 'Произвольное кол-во позиционных', 'Аргументы по умолчанию'], 'correct_answer' => 1, 'explanation' => '*args — кортеж позиционных аргументов.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 4: ООП =====================
        [
            'title' => '4.1 Классы и объекты',
            'slug' => 'py-m4-l1',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Классы и объекты

## Теоретическая часть

```python
class User:
    total_users = 0  # атрибут класса

    def __init__(self, name: str, email: str, age: int):
        self.name = name
        self.email = email
        self.age = age
        self._role = "user"        # "защищённый"
        self.__password = ""       # name mangling
        User.total_users += 1

    def get_info(self) -> str:
        return f"{self.name} ({self.email}), {self.age} лет"

    @staticmethod
    def validate_email(email: str) -> bool:
        return "@" in email and "." in email

    @classmethod
    def create_admin(cls, name, email):
        user = cls(name, email, 30)
        user._role = "admin"
        return user

    def __str__(self):
        return f"User: {self.name}"
```

**Property:**
```python
class Temperature:
    def __init__(self, celsius=0):
        self._celsius = celsius

    @property
    def celsius(self):
        return self._celsius

    @celsius.setter
    def celsius(self, value):
        if value < -273.15:
            raise ValueError("Абсолютный ноль!")
        self._celsius = value

    @property
    def fahrenheit(self):
        return self._celsius * 9/5 + 32
```

## Пример: BankAccount
```python
class BankAccount:
    def __init__(self, owner, balance=0):
        self.owner = owner
        self.__balance = balance

    @property
    def balance(self):
        return self.__balance

    def deposit(self, amount):
        if amount <= 0:
            raise ValueError("Сумма > 0")
        self.__balance += amount

    def withdraw(self, amount):
        if amount > self.__balance:
            raise ValueError("Недостаточно средств")
        self.__balance -= amount
```

## Практические задания
1. Класс Book: title, author, year, borrow()/return_book()
2. Класс Student: name, grades, add_grade(), average()
3. Класс Timer: start(), stop(), reset(), elapsed (property)

## Резюме
__init__ — конструктор. self — ссылка на экземпляр. @property — геттер/сеттер. @staticmethod — без self. @classmethod — с классом. __str__ — строковое представление.
LESSON_DATA,
        ],
        [
            'title' => '4.2 Наследование и полиморфизм',
            'slug' => 'py-m4-l2',
            'type' => 'text',
            'sort_order' => 11,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Наследование и полиморфизм

## Теоретическая часть

```python
class Animal:
    def __init__(self, name):
        self.name = name
    def make_sound(self):
        return "..."

class Dog(Animal):
    def make_sound(self):
        return "Гав-гав!"

class Cat(Animal):
    def make_sound(self):
        return "Мяу!"

# Полиморфизм
animals = [Dog("Шарик"), Cat("Мурка")]
for a in animals:
    print(f"{a.name}: {a.make_sound()}")
```

**super() — вызов родителя:**
```python
class Developer(Employee):
    def __init__(self, name, salary, language):
        super().__init__(name, salary)
        self.language = language
```

**Абстрактные классы:**
```python
from abc import ABC, abstractmethod

class Shape(ABC):
    @abstractmethod
    def area(self): pass

class Circle(Shape):
    def __init__(self, radius):
        self.radius = radius
    def area(self):
        return 3.14 * self.radius ** 2
```

**Магические методы:**
```python
class Vector:
    def __init__(self, x, y):
        self.x, self.y = x, y
    def __add__(self, other):
        return Vector(self.x + other.x, self.y + other.y)
    def __str__(self):
        return f"Vector({self.x}, {self.y})"
    def __eq__(self, other):
        return self.x == other.x and self.y == other.y
```

## Практические задания
1. Иерархия Shape → Circle, Rectangle, Triangle
2. Vehicle → Car, Bike, Truck с абстрактным move()
3. CountableMixin — подсчёт экземпляров

## Резюме
class Child(Parent): — наследование. super() — вызов родителя. @abstractmethod — абстрактные методы. MRO — порядок поиска методов. Композиция лучше наследования.
LESSON_DATA,
        ],

        // QUIZ 4
        [
            'title' => '📝 Тест: ООП в Python',
            'slug' => 'quiz-py-m4',
            'type' => 'quiz',
            'sort_order' => 12,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: ООП в Python',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Какой первый аргумент метода?', 'type' => 'single', 'options' => ['cls', 'self', 'this'], 'correct_answer' => 1, 'explanation' => 'self — ссылка на текущий экземпляр.', 'xp' => 5],
                    ['question' => 'Как вызвать метод родителя?', 'type' => 'single', 'options' => ['parent.method()', 'super().method()', 'base.method()'], 'correct_answer' => 1, 'explanation' => 'super() для вызова родителя.', 'xp' => 10],
                    ['question' => 'Что такое полиморфизм?', 'type' => 'single', 'options' => ['Создание объектов', 'Одинаковый интерфейс, разная реализация', 'Скрытие данных'], 'correct_answer' => 1, 'explanation' => 'Полиморфизм — разные классы, общий интерфейс.', 'xp' => 10],
                    ['question' => 'Для чего @property?', 'type' => 'single', 'options' => ['Создаёт свойство', 'Метод как атрибут', 'Приватный метод'], 'correct_answer' => 1, 'explanation' => '@property — доступ к методу как к атрибуту.', 'xp' => 10],
                    ['question' => 'Что делает __str__?', 'type' => 'single', 'options' => ['Конструктор', 'Строковое представление', 'Удаление'], 'correct_answer' => 1, 'explanation' => '__str__ — строковое представление для print().', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 5: ФАЙЛЫ И ИСКЛЮЧЕНИЯ =====================
        [
            'title' => '5.1 Работа с файлами',
            'slug' => 'py-m5-l1',
            'type' => 'text',
            'sort_order' => 13,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Работа с файлами: open, read, write

## Теоретическая часть

```python
# Контекстный менеджер — автоматическое закрытие
with open("data.txt", "r", encoding="utf-8") as f:
    content = f.read()

with open("data.txt", "w", encoding="utf-8") as f:
    f.write("Hello!\n")

with open("data.txt", "a", encoding="utf-8") as f:
    f.write("Дописываем\n")
```

**JSON:**
```python
import json

data = {"name": "Иван", "age": 25}

# Запись
with open("user.json", "w", encoding="utf-8") as f:
    json.dump(data, f, ensure_ascii=False, indent=2)

# Чтение
with open("user.json", "r", encoding="utf-8") as f:
    loaded = json.load(f)

# В строку
json_str = json.dumps(data, ensure_ascii=False, indent=2)
parsed = json.loads(json_str)
```

**CSV:**
```python
import csv

with open("users.csv", "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["ID", "Имя"])
    writer.writerow([1, "Иван"])

with open("users.csv", "r", encoding="utf-8") as f:
    reader = csv.DictReader(f)
    for row in reader:
        print(row["Имя"])
```

## Практические задания
1. Заметки: сохранение/чтение в notes.txt
2. Счётчик посещений: читать/увеличивать/сохранять
3. To-Do с JSON: add, list, complete, delete

## Резюме
with open(...) as f: — контекстный менеджер. encoding="utf-8" обязательна. json.dump/load для JSON. csv.reader/writer для CSV. pathlib — современный API для путей.
LESSON_DATA,
        ],
        [
            'title' => '5.2 Обработка исключений',
            'slug' => 'py-m5-l2',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
            'content' => <<<'LESSON_DATA'
# Обработка исключений: try/except/finally

## Теоретическая часть

```python
try:
    number = int(input("Введите число: "))
    result = 10 / number
except ValueError:
    print("Ошибка: введите число!")
except ZeroDivisionError:
    print("Деление на ноль!")
except Exception as e:
    print(f"Ошибка: {e}")
else:
    print("Всё успешно!")
finally:
    print("Выполняется всегда")
```

**Типичные исключения:**
- ValueError — неверное значение
- TypeError — неверный тип
- IndexError — выход за границы
- KeyError — ключ не найден
- FileNotFoundError — файл не найден

**raise — выброс:**
```python
def validate_age(age):
    if age < 0 or age > 150:
        raise ValueError(f"Недопустимый возраст: {age}")
```

**Кастомные исключения:**
```python
class PaymentError(Exception):
    pass

class InsufficientFundsError(PaymentError):
    def __init__(self, balance, required):
        super().__init__(f"Недостаточно: {balance}₽, нужно {required}₽")
```

**EAFP vs LBYL:**
```python
# LBYL (Look Before You Leap)
if os.path.exists("file.txt"):
    with open("file.txt") as f:
        content = f.read()

# EAFP (Easier to Ask for Forgiveness) — Pythonic!
try:
    with open("file.txt") as f:
        content = f.read()
except FileNotFoundError:
    content = ""
```

## Практические задания
1. Калькулятор с try/except (деление на ноль, неверный ввод)
2. safe_read(path) — возвращает контент или None
3. Кастомное ValidationError для валидации пользователя

## Резюме
try/except для перехвата. else если нет ошибки. finally — чистка. raise — выброс. EAFP — Python-стиль. Будьте конкретны, не ловите голый except.
LESSON_DATA,
        ],

        // ФИНАЛЬНЫЙ ТЕСТ
        [
            'title' => '📝 Финальный тест: Python',
            'slug' => 'quiz-py-final',
            'type' => 'quiz',
            'sort_order' => 15,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Финальный тест: Python от основ до ООП',
                'passing_score' => 80,
                'questions' => [
                    ['question' => 'Какой метод вызывается при print(obj)?', 'type' => 'single', 'options' => ['__init__', '__str__', '__repr__'], 'correct_answer' => 1, 'explanation' => '__str__ — строковое представление.', 'xp' => 5],
                    ['question' => 'Как создать список квадратов от 0 до 9?', 'type' => 'single', 'options' => ['[x**2 for x in range(10)]', 'map(x**2, range(10))', 'list(x**2 for x in 10)'], 'correct_answer' => 0, 'explanation' => 'List comprehension.', 'xp' => 10],
                    ['question' => 'Что делает with?', 'type' => 'single', 'options' => ['Создаёт поток', 'Гарантирует закрытие ресурса', 'Открывает файл'], 'correct_answer' => 1, 'explanation' => 'Контекстный менеджер.', 'xp' => 10],
                    ['question' => 'Как объявить абстрактный класс?', 'type' => 'single', 'options' => ['class Abstract:', 'class MyClass(ABC):', '@abstract class MyClass:'], 'correct_answer' => 1, 'explanation' => 'Наследование от ABC.', 'xp' => 10],
                    ['question' => 'Какой режим для дозаписи в файл?', 'type' => 'single', 'options' => ['"w"', '"a"', '"r"'], 'correct_answer' => 1, 'explanation' => '"a" — append.', 'xp' => 5],
                    ['question' => 'Что возвращает функция без return?', 'type' => 'single', 'options' => ['0', 'None', 'False'], 'correct_answer' => 1, 'explanation' => 'Без return → None.', 'xp' => 5],
                    ['question' => 'Какая функция для JSON в строку?', 'type' => 'single', 'options' => ['json.dump()', 'json.dumps()', 'json.load()'], 'correct_answer' => 1, 'explanation' => 'json.dumps — в строку (s = string).', 'xp' => 10],
                    ['question' => 'Когда выполняется else в try?', 'type' => 'single', 'options' => ['После finally', 'Если не было исключения', 'При ошибке'], 'correct_answer' => 1, 'explanation' => 'else — только если не было исключения.', 'xp' => 10],
                    ['question' => 'Что такое set?', 'type' => 'single', 'options' => ['Упорядоченная коллекция', 'Множество уникальных', 'Словарь'], 'correct_answer' => 1, 'explanation' => 'set — уникальные элементы.', 'xp' => 5],
                    ['question' => 'Что делает @property?', 'type' => 'single', 'options' => ['Меняет тип', 'Метод как атрибут', 'Удаляет метод'], 'correct_answer' => 1, 'explanation' => '@property — доступ к методу как атрибуту.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
    ],
];
