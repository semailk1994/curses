<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Technology;
use Illuminate\Database\Seeder;

class PythonAiCourseSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::updateOrCreate(['slug' => 'python-ai-ml-polnyj-kurs'], [
            'instructor_id' => 2,
            'category_id' => 5,
            'title' => 'Python + AI/ML: Полный курс от нуля до нейросетей',
            'slug' => 'python-ai-ml-polnyj-kurs',
            'description' => 'Полный путь: основы Python → NumPy/Pandas → Machine Learning → Deep Learning → NLP → Компьютерное зрение → Генеративные модели → MLOps. 10 модулей, 25+ уроков.',
            'full_description' => 'Курс проходит полный путь от базового Python до создания нейросетей. Вы изучите основы языка, работу с данными (NumPy, Pandas), классическое ML (Scikit-learn), глубокое обучение (PyTorch), NLP, компьютерное зрение и генеративные модели.',
            'level' => 'intermediate',
            'language' => 'ru',
            'price' => '0.00',
            'subscription_required' => true,
            'featured' => true,
            'featured_image' => '/curses/python-ai.png',
            'status' => 'published',
            'duration' => 3600,
            'requirements' => ['Базовые знания Python', 'Математика на уровне школы', 'Желание изучать AI/ML'],
            'what_you_will_learn' => [
                'Продвинутый Python: ООП, декораторы, генераторы',
                'NumPy и Pandas для работы с данными',
                'Матplotlib и Seaborn для визуализации',
                'Основы Machine Learning: регрессия, классификация, кластеризация',
                'Scikit-learn: пайплайны, кросс-валидация, подбор гиперпараметров',
                'Deep Learning: нейросети, CNN, RNN на PyTorch',
                'NLP: обработка текста, трансформеры, GPT',
                'Компьютерное зрение: детекция, сегментация',
                'Генеративные модели: GAN, диффузионные модели',
                'MLOps: деплой ML-моделей через Docker + FastAPI',
            ],
            'target_audience' => [
                'Python-разработчики',
                'Начинающие Data Scientists',
                'Инженеры, которые хотят перейти в AI',
                'Студенты технических специальностей',
            ],
            'published_at' => now(),
        ]);

        $course->technologies()->sync(
            Technology::whereIn('slug', ['python', 'ai-ml', 'pytorch', 'scikit-learn', 'pandas', 'numpy'])->pluck('id')
        );

        $lessons = [];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 1: ОСНОВЫ PYTHON (для AI/ML)
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '1.1 Python для Data Science: переменные, типы, структуры',
            'slug' => 'pai-m1-l1',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Python для Data Science: переменные, типы данных, структуры

## Теоретическая часть

Python — основной язык для Data Science и AI. Более 80% специалистов по ML используют Python благодаря экосистеме библиотек: NumPy, Pandas, Scikit-learn, PyTorch, TensorFlow.

### Установка окружения

```bash
# Рекомендуется: Anaconda (включает все библиотеки)
# Скачайте с https://www.anaconda.com/download

# Или через pip:
pip install numpy pandas matplotlib seaborn scikit-learn torch jupyter

# Запуск Jupyter Notebook
jupyter notebook
```

### Типы данных

```python
# Числа
age: int = 25
salary: float = 75000.50
complex_num: complex = 3 + 4j

# Строки
name: str = "Иван"
email: str = 'ivan@mail.com'
multiline = """
Многострочная
строка
"""

# Булевы
is_active: bool = True
has_data: bool = False

# None — отсутствие значения
result = None

# Проверка типа
print(type(age))        # <class 'int'>
print(type(salary))     # <class 'float'>
print(isinstance(age, int))  # True
```

### Списки (Lists) — основа для работы с данными

```python
# Создание
numbers = [1, 2, 3, 4, 5]
names = ["Иван", "Мария", "Пётр"]
mixed = [1, "hello", 3.14, True, None]

# Индексация (с нуля)
print(names[0])      # Иван
print(names[-1])     # Пётр (последний)
print(names[0:2])    # ['Иван', 'Мария'] (слайс)

# Методы
numbers.append(6)            # добавить в конец
numbers.insert(0, 0)         # вставить по индексу
numbers.remove(3)            # удалить по значению
popped = numbers.pop()       # удалить и вернуть последний
numbers.sort()               # сортировка на месте
sorted_nums = sorted(numbers) # сортировка (новый список)

# List comprehension — генератор списков
squares = [x**2 for x in range(10)]
evens = [x for x in range(20) if x % 2 == 0]
matrix = [[i*3 + j for j in range(3)] for i in range(3)]

# Полезные функции
print(len(numbers))          # длина
print(min(numbers))          # минимум
print(max(numbers))          # максимум
print(sum(numbers))          # сумма
print(sorted(numbers))       # сортировка

# Запаковка/распаковка
a, b, *rest = [1, 2, 3, 4, 5]
# a=1, b=2, rest=[3, 4, 5]
```

### Словари (Dicts) — ключ-значение

```python
# Создание
person = {
    "name": "Иван",
    "age": 25,
    "skills": ["Python", "ML"],
    "is_active": True
}

# Доступ
print(person["name"])              # Иван
print(person.get("phone", "N/A"))  # значение по умолчанию

# Методы
person["email"] = "ivan@mail.com"  # добавить
del person["is_active"]            # удалить
keys = person.keys()               # ключи
values = person.values()           # значения
items = person.items()             # пары ключ-значение

# Dict comprehension
word_lengths = {word: len(word) for word in ["hello", "world", "python"]}
# {'hello': 5, 'world': 5, 'python': 6}

# Объединение словарей (Python 3.9+)
defaults = {"theme": "dark", "lang": "ru"}
user_settings = {"theme": "light"}
settings = defaults | user_settings  # {'theme': 'light', 'lang': 'ru'}
```

### Кортежи (Tuples) и множества (Sets)

```python
# Кортеж — неизменяемый список
point = (10, 20)
rgb = (255, 128, 0)
single = (42,)  # запятая обязательна для单元素 tuple

# Кортежи быстрее списков и могут быть ключами словарей
locations = {(0, 0): "origin", (1, 1): "point1"}

# Множество — уникальные элементы
unique_ids = {1, 2, 3, 3, 4}  # {1, 2, 3, 4}
a = {1, 2, 3}
b = {3, 4, 5}
print(a | b)   # объединение: {1, 2, 3, 4, 5}
print(a & b)   # пересечение: {3}
print(a - b)   # разность: {1, 2}
```

### Работа с файлами

```python
# Запись
with open("data.txt", "w", encoding="utf-8") as f:
    f.write("Hello, AI!\n")
    f.write("Line 2\n")

# Чтение
with open("data.txt", "r", encoding="utf-8") as f:
    content = f.read()
    lines = f.readlines()

# Чтение построчно
with open("data.csv", "r") as f:
    for line in f:
        print(line.strip())

# JSON
import json
data = {"users": [{"name": "Иван", "age": 25}]}
with open("data.json", "w") as f:
    json.dump(data, f, ensure_ascii=False, indent=2)

with open("data.json", "r") as f:
    loaded = json.load(f)
```

## Практические задания

1. Создайте список чисел и вычислите: среднее, медиану, стандартное отклонение
2. Напишите dict comprehension для подсчёта частоты слов в тексте
3. Прочитайте CSV-файл и выведите 5 первых строк
4. Создайте функцию для группировки списка словарей по ключу

## Резюме

- Python — основной язык для AI/ML
- Списки, словари, кортежи, множества — основные структуры данных
- List comprehension — быстрое создание списков
- `with open()` — безопасная работа с файлами
- JSON — стандартный формат обмена данными
CONTENT
        ];

        $lessons[] = [
            'title' => '1.2 Функции, lambda, замыкания',
            'slug' => 'pai-m1-l2',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'CONTENT'
# Функции, lambda, замыкания

## Теоретическая часть

Функции — основа организации кода в Python. В Data Science функции используются для обработки данных, трансформации и повторного использования логики.

### Обычные функции

```python
# Простая функция
def greet(name: str) -> str:
    return f"Привет, {name}!"

# Функция с параметрами по умолчанию
def calculate_stats(data: list, decimals: int = 2) -> dict:
    return {
        "mean": round(sum(data) / len(data), decimals),
        "min": min(data),
        "max": max(data),
        "count": len(data)
    }

# Использование
numbers = [23, 45, 12, 67, 34, 89, 56]
stats = calculate_stats(numbers)
print(stats)
# {'mean': 46.57, 'min': 12, 'max': 89, 'count': 7}

# *args и **kwargs
def log_message(level, *args, **kwargs):
    print(f"[{level}]")
    for arg in args:
        print(f"  - {arg}")
    for key, value in kwargs.items():
        print(f"  {key}: {value}")

log_message("INFO", "Data loaded", "1000 rows", batch_size=32)
```

### Lambda-функции

```python
# Lambda — анонимная функция (одно выражение)
square = lambda x: x ** 2
add = lambda a, b: a + b

# Lambda удобна для сортировки
students = [
    {"name": "Иван", "grade": 85},
    {"name": "Мария", "grade": 92},
    {"name": "Пётр", "grade": 78}
]
sorted_students = sorted(students, key=lambda s: s["grade"], reverse=True)

# Lambda с filter и map
numbers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10]

# filter — фильтрация
evens = list(filter(lambda x: x % 2 == 0, numbers))
# [2, 4, 6, 8, 10]

# map — трансформация
squares = list(map(lambda x: x**2, numbers))
# [1, 4, 9, 16, 25, 36, 49, 64, 81, 100]

#reduce — агрегация
from functools import reduce
total = reduce(lambda a, b: a + b, numbers)  # 55
```

### Замыкания (Closures)

```python
# Замыкание — функция, которая запоминает окружение
def make_multiplier(factor):
    def multiplier(x):
        return x * factor
    return multiplier

double = make_multiplier(2)
triple = make_multiplier(3)

print(double(5))   # 10
print(triple(5))   # 15

# Практическое применение: логгер
def make_logger(prefix):
    def log(message):
        print(f"[{prefix}] {message}")
    return log

info_log = make_logger("INFO")
error_log = make_logger("ERROR")

info_log("Данные загружены")
error_log("Файл не найден")
```

### Декораторы

```python
import time
from functools import wraps

# Декоратор для измерения времени выполнения
def timer(func):
    @wraps(func)
    def wrapper(*args, **kwargs):
        start = time.time()
        result = func(*args, **kwargs)
        end = time.time()
        print(f"{func.__name__} выполнена за {end - start:.4f} сек")
        return result
    return wrapper

# Декоратор для кэширования (memoization)
def memoize(func):
    cache = {}
    @wraps(func)
    def wrapper(*args):
        if args not in cache:
            cache[args] = func(*args)
        return cache[args]
    return wrapper

@timer
@memoize
def fibonacci(n):
    if n < 2:
        return n
    return fibonacci(n - 1) + fibonacci(n - 2)

print(fibonacci(30))  # 832040
```

### Генераторы

```python
# Генератор — функция с yield, создаёт итератор лениво
def read_large_file(path):
    with open(path, 'r') as f:
        for line in f:
            yield line.strip()

# Генератор чисел Фибоначчи
def fibonacci_gen():
    a, b = 0, 1
    while True:
        yield a
        a, b = b, a + b

# Первые 10 чисел Фибоначчи
fib = fibonacci_gen()
first_10 = [next(fib) for _ in range(10)]
# [0, 1, 1, 2, 3, 5, 8, 13, 21, 34]

# Генератор выражений (аналог list comprehension, но ленивый)
squares_gen = (x**2 for x in range(1000000))  # не создаёт список в памяти
```

### Практические примеры для Data Science

```python
# 1. Функция для нормализации данных
def normalize(data: list) -> list:
    min_val = min(data)
    max_val = max(data)
    return [(x - min_val) / (max_val - min_val) for x in data]

# 2. Функция для разделения данных
def train_test_split(data, test_size=0.2):
    import random
    shuffled = data.copy()
    random.shuffle(shuffled)
    split_idx = int(len(data) * (1 - test_size))
    return shuffled[:split_idx], shuffled[split_idx:]

# 3. Функция для подсчёта метрик
def accuracy(y_true, y_pred):
    correct = sum(1 for t, p in zip(y_true, y_pred) if t == p)
    return correct / len(y_true)
```

## Практические задания

1. Напишите функцию `moving_average(data, window)` для скользящего среднего
2. Создайте декоратор `@retry(max_attempts=3)` для повтора при ошибке
3. Напишите генератор, который читает CSV-файл построчно и пропускает заголовок
4. Реализуйте `curry` функцию (каррирование)

## Резюме

- Функции — основа модульного кода
- `lambda` для коротких анонимных функций
- Замыкания запоминают окружение
- Декораторы расширяют поведение функций
- Генераторы экономят память (ленивые вычисления)
- В Data Science функции используются для трансформации и анализа данных
CONTENT
        ];

        $lessons[] = [
            'title' => '1.3 ООП для Data Science',
            'slug' => 'pai-m1-l3',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => false,
            'content' => <<<'CONTENT'
# ООП для Data Science: классы и паттерны

## Теоретическая часть

### Зачем ООП в Data Science?

Библиотеки ML используют ООП повсюду: модели — это классы, датасеты — объекты, пайплайны — цепочки объектов. Понимание ООП критически важно для работы с sklearn, PyTorch, TensorFlow.

### Основы классов

```python
import numpy as np

class DataPreprocessor:
    """Предобработчик данных для ML."""

    def __init__(self):
        self.mean_ = None
        self.std_ = None
        self.fitted = False

    def fit(self, X: np.ndarray) -> 'DataPreprocessor':
        """Вычисляет среднее и стандартное отклонение."""
        self.mean_ = np.mean(X, axis=0)
        self.std_ = np.std(X, axis=0)
        self.std_[self.std_ == 0] = 1  # избегаем деления на 0
        self.fitted = True
        return self

    def transform(self, X: np.ndarray) -> np.ndarray:
        """Нормализует данные (z-score)."""
        if not self.fitted:
            raise ValueError("Сначала вызовите fit()")
        return (X - self.mean_) / self.std_

    def fit_transform(self, X: np.ndarray) -> np.ndarray:
        """ fit + transform."""
        return self.fit(X).transform(X)

    def inverse_transform(self, X: np.ndarray) -> np.ndarray:
        """Обратная трансформация."""
        return X * self.std_ + self.mean_

# Использование (так же, как в sklearn!)
data = np.array([[1, 200], [2, 300], [3, 400], [4, 500]])
scaler = DataPreprocessor()
normalized = scaler.fit_transform(data)
original = scaler.inverse_transform(normalized)
```

### Наследование

```python
class BaseModel:
    """Базовый класс для всех ML-моделей."""

    def __init__(self, name: str):
        self.name = name
        self.is_fitted = False

    def fit(self, X, y):
        raise NotImplementedError

    def predict(self, X):
        raise NotImplementedError

    def score(self, X, y):
        predictions = self.predict(X)
        return np.mean(predictions == y)

class LinearRegression(BaseModel):
    """Простая линейная регрессия."""

    def __init__(self):
        super().__init__("LinearRegression")
        self.weights = None
        self.bias = None

    def fit(self, X, y):
        # Аналитическое решение (Normal Equation)
        X_b = np.c_[np.ones((len(X), 1)), X]
        theta = np.linalg.inv(X_b.T @ X_b) @ X_b.T @ y
        self.bias = theta[0]
        self.weights = theta[1:]
        self.is_fitted = True
        return self

    def predict(self, X):
        return X @ self.weights + self.bias

# Использование
X = np.array([[1], [2], [3], [4], [5]], dtype=float)
y = np.array([2, 4, 5, 4, 5], dtype=float)

model = LinearRegression()
model.fit(X, y)
predictions = model.predict(np.array([[6], [7]]))
print(f"Прогнозы: {predictions}")
```

### Магические методы

```python
class Dataset:
    """Датасет с магическими методами."""

    def __init__(self, data: list, name: str = "dataset"):
        self.data = np.array(data)
        self.name = name

    def __len__(self):
        return len(self.data)

    def __getitem__(self, idx):
        return self.data[idx]

    def __repr__(self):
        return f"Dataset('{self.name}', shape={self.data.shape})"

    def __add__(self, other):
        return Dataset(np.concatenate([self.data, other.data]))

    def __iter__(self):
        return iter(self.data)

    def __contains__(self, value):
        return value in self.data

ds1 = Dataset([[1, 2], [3, 4]], "first")
ds2 = Dataset([[5, 6]], "second")

print(len(ds1))        # 2
print(ds1[0])          # [1, 2]
print(ds1 + ds2)       # Dataset('first', shape=(3, 2))
```

### Property и encapsulation

```python
class MLModel:
    def __init__(self):
        self._hyperparameters = {}
        self._is_fitted = False

    @property
    def is_fitted(self):
        return self._is_fitted

    @property
    def hyperparameters(self):
        return self._hyperparameters.copy()

    def set_params(self, **params):
        self._hyperparameters.update(params)
        return self

    def get_params(self):
        return self._hyperparameters.copy()

model = MLModel()
model.set_params(learning_rate=0.01, epochs=100)
print(model.hyperparameters)
# {'learning_rate': 0.01, 'epochs': 100}
```

## Практические задания

1. Создайте класс `KNN` (K-ближайших соседей) с методами fit/predict
2. Реализуйте класс `DataFrame` с магическими методами для чтения CSV
3. Создайте базовый класс `Loss` и наследников: MSE, MAE, CrossEntropy

## Резюме

- ООП используется в sklearn, PyTorch, TensorFlow повсюду
- `fit()` / `transform()` / `predict()` — стандартный паттерн ML
- Наследование для создания иерархии моделей
- Магические методы делают объекты «питоничными»
- Property для контроля доступа к атрибутам
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // ТЕСТ 1: ОСНОВЫ PYTHON
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '📝 Тест: Основы Python для AI/ML',
            'slug' => 'quiz-pai-m1',
            'type' => 'quiz',
            'sort_order' => 3,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест: Основы Python для AI/ML',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое list comprehension?', 'type' => 'single', 'options' => ['Цикл for', 'Сокращённый синтаксис создания списков', 'Функция для сортировки', 'Метод класса'], 'correct_answer' => 1, 'explanation' => 'List comprehension — компактный способ создания списков: [expr for x in iterable if condition].', 'xp' => 10],
                    ['question' => 'Чем lambda отличается от def?', 'type' => 'single', 'options' => ['Ничем', 'Lambda — анонимная, одно выражение', 'Lambda быстрее', 'Def не поддерживает аргументы'], 'correct_answer' => 1, 'explanation' => 'Lambda создаёт анонимную функцию с одним выражением.', 'xp' => 10],
                    ['question' => 'Что делает yield в функции?', 'type' => 'single', 'options' => ['Возвращает значение', 'Создаёт генератор', 'Завершает функцию', 'Выбрасывает исключение'], 'correct_answer' => 1, 'explanation' => 'Yield превращает функцию в генератор — лениво создаёт значения.', 'xp' => 10],
                    ['question' => 'Какой паттерн используется в sklearn?', 'type' => 'single', 'options' => ['Singleton', 'fit() / transform() / predict()', 'Observer', 'Factory'], 'correct_answer' => 1, 'explanation' => 'sklearn использует паттерн: fit() для обучения, transform/predict для использования.', 'xp' => 10],
                    ['question' => 'Что такое декоратор?', 'type' => 'single', 'options' => ['Класс', 'Функция, расширяющая поведение другой функции', 'Метод', 'Переменная'], 'correct_answer' => 1, 'explanation' => 'Декоратор — функция, которая оборачивает другую функцию и добавляет поведение.', 'xp' => 10],
                    ['question' => 'Чем tuple отличается от list?', 'type' => 'single', 'options' => ['Ничем', 'Tuple неизменяемый', 'List неизменяемый', 'Tuple быстрее'], 'correct_answer' => 1, 'explanation' => 'Tuple — неизменяемая структура, list — изменяемая.', 'xp' => 5],
                    ['question' => 'Что такое замыкание (closure)?', 'type' => 'single', 'options' => ['Цикл', 'Функция, запоминающая окружение', 'Класс', 'Модуль'], 'correct_answer' => 1, 'explanation' => 'Замыкание — функция, которая сохраняет доступ к переменным из внешней области.', 'xp' => 10],
                    ['question' => 'Как прочитать JSON-файл?', 'type' => 'single', 'options' => ['json.read()', 'json.load()', 'json.parse()', 'json.open()'], 'correct_answer' => 1, 'explanation' => 'json.load(f) читает JSON из файлового объекта.', 'xp' => 5],
                    ['question' => 'Что такое *args в функции?', 'type' => 'single', 'options' => ['Именованные аргументы', 'Позиционные аргументы variable length', 'Аргумент по умолчанию', 'Возвращаемое значение'], 'correct_answer' => 1, 'explanation' => '*args собирает неименованные аргументы в кортеж.', 'xp' => 5],
                    ['question' => 'Зачем ООП в Data Science?', 'type' => 'single', 'options' => ['Для красоты', 'Для организации кода моделей и пайплайнов', 'Для скорости', 'Не нужен'], 'correct_answer' => 1, 'explanation' => 'ООП позволяет создавать переиспользуемые классы моделей и пайплайны.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 2: NumPy И Pandas
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '2.1 NumPy: массивы и вычисления',
            'slug' => 'pai-m2-l1',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'CONTENT'
# NumPy: массивы и числовые вычисления

## Теоретическая часть

**NumPy** — фундаментальная библиотека для научных вычислений в Python. Все ML-библиотеки (Pandas, Scikit-learn, PyTorch) построены поверх NumPy.

### Создание массивов

```python
import numpy as np

# Из списков
arr = np.array([1, 2, 3, 4, 5])
matrix = np.array([[1, 2, 3], [4, 5, 6]])

# Типы данных
arr_int = np.array([1, 2, 3], dtype=np.int32)
arr_float = np.array([1.5, 2.5, 3.5], dtype=np.float32)

# Специальные массивы
zeros = np.zeros((3, 4))          # 3x4 нулей
ones = np.ones((2, 3))            # 2x3 единиц
eye = np.eye(4)                   # единичная матрица 4x4
full = np.full((3, 3), 7.0)      # 3x3 семёрок
rand = np.random.rand(3, 3)      # случайные [0, 1)
randn = np.random.randn(3, 3)    # нормальное распределение
arange = np.arange(0, 10, 0.5)   # [0, 0.5, 1.0, ..., 9.5]
linspace = np.linspace(0, 1, 100) # 100 точек от 0 до 1
```

### Индексация и слайсы

```python
arr = np.array([10, 20, 30, 40, 50, 60])

# Базовая индексация
print(arr[0])       # 10
print(arr[-1])      # 60
print(arr[1:4])     # [20, 30, 40]
print(arr[::2])     # [10, 30, 50] (каждый 2-й)

# 2D индексация
matrix = np.array([[1, 2, 3], [4, 5, 6], [7, 8, 9]])
print(matrix[0, 0])     # 1 (строка 0, колонка 0)
print(matrix[1, :])     # [4, 5, 6] (вся строка 1)
print(matrix[:, 2])     # [3, 6, 9] (вся колонка 2)
print(matrix[0:2, 1:])  # [[2, 3], [5, 6]]

# Булева индексация (фильтрация)
data = np.array([15, 22, 8, 42, 33, 5])
mask = data > 20
print(data[mask])       # [22, 42, 33]
print(data[data > 20])  # [22, 42, 33]

# Fancy indexing
indices = [0, 2, 4]
print(data[indices])    # [15, 8, 33]
```

### Операции с массивами

```python
a = np.array([1, 2, 3, 4, 5])
b = np.array([6, 7, 8, 9, 10])

# Поэлементные операции (vectorized — БЫСТРО!)
print(a + b)        # [7, 9, 11, 13, 15]
print(a * b)        # [6, 14, 24, 36, 50]
print(a ** 2)       # [1, 4, 9, 16, 25]
print(a > 3)        # [False, False, False, True, True]

# Матричные операции
A = np.array([[1, 2], [3, 4]])
B = np.array([[5, 6], [7, 8]])

print(A @ B)         # матричное умножение
print(A.dot(B))      # то же самое
print(A.T)           # транспонирование

# Статистика
data = np.random.randn(1000)
print(np.mean(data))     # среднее
print(np.std(data))      # стандартное отклонение
print(np.median(data))   # медиана
print(np.percentile(data, [25, 50, 75]))  # квартили
print(np.min(data), np.max(data))
```

### Broadcasting

```python
# NumPy автоматически "расширяет" массивы совместимых размерностей
matrix = np.array([[1, 2, 3], [4, 5, 6]])  # 2x3
vector = np.array([10, 20, 30])              # 3

# Broadcasting: vector автоматически "копируется" для каждой строки
result = matrix + vector
# [[11, 22, 33],
#  [14, 25, 36]]

# Нормализация через broadcasting
data = np.random.rand(100, 5)  # 100 строк, 5 признаков
mean = data.mean(axis=0)       # среднее по каждой колонке
std = data.std(axis=0)
normalized = (data - mean) / std  # z-score нормализация
```

### Полезные функции

```python
# Reshape
arr = np.arange(12)
matrix_3x4 = arr.reshape(3, 4)
flat = matrix_3x4.flatten()

# Сортировка
sorted_arr = np.sort(arr)
sorted_indices = np.argsort(arr)

# Уникальные значения
unique_vals, counts = np.unique(arr, return_counts=True)

# Где выполняется условие
indices = np.where(arr > 5)  # индексы элементов > 5

# Склеивание массивов
a = np.array([1, 2, 3])
b = np.array([4, 5, 6])
print(np.concatenate([a, b]))  # [1, 2, 3, 4, 5, 6]
print(np.vstack([a, b]))       # вертикально
print(np.hstack([a, b]))       # горизонтально
```

## Практические задания

1. Создайте матрицу 5x5 с случайными числами и вычислите: определитель, обратную матрицу, собственные значения
2. Реализуйте z-score нормализацию вручную и через broadcasting
3. Найдите все простые числа до 100 с помощью булевой индексации
4. Создайте функцию для k-fold кросс-валидации с использованием NumPy

## Резюме

- NumPy — основа всех вычислений в Python для AI/ML
- Vectorized операции в 10-100 раз быстрее циклов
- Broadcasting позволяет работать с массивами разных размерностей
- Булева индексация для фильтрации данных
- `reshape`, `concatenate`, `where` — повседневные операции
CONTENT
        ];

        $lessons[] = [
            'title' => '2.2 Pandas: работа с табличными данными',
            'slug' => 'pai-m2-l2',
            'type' => 'text',
            'sort_order' => 5,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Pandas: работа с табличными данными

## Теоретическая часть

**Pandas** — библиотека для анализа и обработки табличных данных. Основной инструмент Data Scientist для загрузки, очистки и трансформации данных.

### DataFrame и Series

```python
import pandas as pd

# Series — одномерный массив с индексом
s = pd.Series([10, 20, 30], index=['a', 'b', 'c'])

# DataFrame — двумерная таблица
df = pd.DataFrame({
    'name': ['Иван', 'Мария', 'Пётр', 'Анна'],
    'age': [25, 30, 35, 28],
    'salary': [75000, 82000, 91000, 68000],
    'department': ['IT', 'HR', 'IT', 'Marketing']
})

print(df)
#     name  age  salary department
# 0   Иван   25   75000         IT
# 1  Мария   30   82000         HR
# 2   Пётр   35   91000         IT
# 3   Анна   28   68000  Marketing
```

### Загрузка данных

```python
# CSV
df = pd.read_csv('data.csv')
df = pd.read_csv('data.csv', sep=';', encoding='utf-8', index_col=0)

# Excel
df = pd.read_excel('data.xlsx', sheet_name='Sheet1')

# JSON
df = pd.read_json('data.json')

# SQL (через SQLAlchemy)
from sqlalchemy import create_engine
engine = create_engine('sqlite:///database.db')
df = pd.read_sql('SELECT * FROM users', engine)

# Базовая информация
print(df.shape)           # (строки, колонки)
print(df.head())          # первые 5 строк
print(df.info())          # типы данных, пропуски
print(df.describe())      # статистика
print(df.dtypes)          # типы колонок
print(df.columns)         # имена колонок
```

### Выбор данных

```python
# Выбор колонок
df['name']                # Series
df[['name', 'age']]       # DataFrame

# Выбор строк
df.iloc[0]                # по индексу (аналог list)
df.iloc[0:3]              # слайс по индексу
df.loc[0]                 # по метке индекса
df.loc[0:2, ['name', 'salary']]  # строки + колонки

# Условная фильтрация
high_salary = df[df['salary'] > 80000]
it_dept = df[df['department'] == 'IT']
complex_filter = df[(df['salary'] > 70000) & (df['department'] == 'IT')]

# Query (человекочитаемый синтаксис)
result = df.query('salary > 80000 and department == "IT"')
```

### Трансформация данных

```python
# Добавление колонок
df['annual_salary'] = df['salary'] * 12
df['tax'] = df['salary'].apply(lambda x: x * 0.13)

# apply — применить функцию к колонке/строке
df['name_upper'] = df['name'].str.upper()
df['age_group'] = df['age'].apply(
    lambda x: 'junior' if x < 30 else 'senior'
)

# rename
df = df.rename(columns={'name': 'employee_name'})

# Удаление колонок
df = df.drop(columns=['annual_salary', 'tax'])

# Сортировка
df_sorted = df.sort_values('salary', ascending=False)

# Группировка
dept_stats = df.groupby('department').agg({
    'salary': ['mean', 'min', 'max'],
    'age': 'mean'
}).round(2)
```

### Очистка данных

```python
# Пропуски
print(df.isnull().sum())           # количество пропусков
df_clean = df.dropna()             # удалить строки с пропусками
df_filled = df.fillna(0)           # заполнить нулями
df_filled = df.fillna(df.mean())   # заполнить средним

# Дубликаты
print(df.duplicated().sum())
df = df.drop_duplicates()

# Типы данных
df['age'] = df['age'].astype(float)
df['date'] = pd.to_datetime(df['date'])

# Обработка строк
df['email'] = df['email'].str.lower().str.strip()
df['name'] = df['name'].str.replace(r'[^\w\s]', '', regex=True)
```

### Практический пример: анализ данных

```python
import pandas as pd

# Загрузка данных о продажах
sales = pd.read_csv('sales.csv')

# Общая информация
print(f"Всего записей: {len(sales)}")
print(f"Период: {sales['date'].min()} — {sales['date'].max()}")
print(f"Общая выручка: {sales['amount'].sum():,.0f}")

# Топ-10 товаров по выручке
top_products = (
    sales.groupby('product_name')['amount']
    .sum()
    .sort_values(ascending=False)
    .head(10)
)

# Выручка по месяцам
sales['month'] = pd.to_datetime(sales['date']).dt.to_period('M')
monthly_revenue = sales.groupby('month')['amount'].sum()

# Процент выручки по категориям
category_pct = (
    sales.groupby('category')['amount']
    .sum()
    .pipe(lambda x: x / x.sum() * 100)
    .round(1)
)
```

## Практические задания

1. Загрузите CSV-файл и выведите общую статистику
2. Найдите и обработайте пропуски в данных
3. Сгруппируйте данные по 2+ колонкам и вычислите агрегаты
4. Создайте столбец с категорией на основе условия (apply)
5. Отсортируйте данные по нескольким колонкам

## Резюме

- Pandas — основной инструмент для табличных данных
- DataFrame — двумерная таблица, Series — одномерный массив
- `read_csv`, `read_excel`, `read_json` для загрузки
- `groupby`, `agg`, `apply` для трансформации
- `isnull`, `dropna`, `fillna` для очистки
- `query` для читаемой фильтрации
CONTENT
        ];

        $lessons[] = [
            'title' => '2.3 Matplotlib и Seaborn: визуализация',
            'slug' => 'pai-m2-l3',
            'type' => 'text',
            'sort_order' => 6,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Matplotlib и Seaborn: визуализация данных

## Теоретическая часть

### Matplotlib — основы

```python
import matplotlib.pyplot as plt
import numpy as np

# Линейный график
x = np.linspace(0, 10, 100)
plt.figure(figsize=(10, 6))
plt.plot(x, np.sin(x), label='sin(x)', linewidth=2)
plt.plot(x, np.cos(x), label='cos(x)', linewidth=2, linestyle='--')
plt.xlabel('x')
plt.ylabel('y')
plt.title('Синус и косинус')
plt.legend()
plt.grid(True, alpha=0.3)
plt.show()

# Диаграмма рассеяния (scatter)
plt.figure(figsize=(8, 6))
plt.scatter(x_data, y_data, c=colors, s=sizes, alpha=0.6, cmap='viridis')
plt.colorbar(label='Категория')
plt.xlabel('Признак 1')
plt.ylabel('Признак 2')
plt.title('Диаграмма рассеяния')
plt.show()

# Гистограмма
plt.figure(figsize=(10, 6))
plt.hist(data, bins=30, color='steelblue', edgecolor='white', alpha=0.7)
plt.xlabel('Значение')
plt.ylabel('Частота')
plt.title('Распределение')
plt.axvline(np.mean(data), color='red', linestyle='--', label='Среднее')
plt.legend()
plt.show()

# Столбчатая диаграмма
categories = ['Python', 'Java', 'C++', 'JavaScript']
values = [35, 25, 15, 25]
plt.figure(figsize=(8, 5))
plt.bar(categories, values, color=['#3776AB', '#F89820', '#00599C', '#F7DF1E'])
plt.ylabel('Доля (%)')
plt.title('Популярность языков')
plt.show()
```

### Subplots — несколько графиков

```python
fig, axes = plt.subplots(2, 2, figsize=(12, 10))

# Линейный
axes[0, 0].plot(x, np.sin(x))
axes[0, 0].set_title('Синус')

# Гистограмма
axes[0, 1].hist(np.random.randn(1000), bins=30)
axes[0, 1].set_title('Нормальное распределение')

# Scatter
axes[1, 0].scatter(np.random.rand(50), np.random.rand(50))
axes[1, 0].set_title('Случайные точки')

# Box plot
axes[1, 1].boxplot([np.random.randn(100) for _ in range(4)])
axes[1, 1].set_title('Box Plot')

plt.tight_layout()
plt.show()
```

### Seaborn — красивая статистика

```python
import seaborn as sns
import pandas as pd

# Загрузка тестового датасета
tips = sns.load_dataset('tips')

# Распределение
plt.figure(figsize=(10, 6))
sns.histplot(data=tips, x='total_bill', hue='sex', kde=True)
plt.title('Распределение суммы счёта')
plt.show()

# Box plot
plt.figure(figsize=(10, 6))
sns.boxplot(data=tips, x='day', y='total_bill', hue='sex')
plt.title('Сумма счёта по дням')
plt.show()

# Heatmap — корреляционная матрица
plt.figure(figsize=(8, 6))
corr = tips.select_dtypes(include='number').corr()
sns.heatmap(corr, annot=True, cmap='coolwarm', center=0, fmt='.2f')
plt.title('Корреляционная матрица')
plt.show()

# Pair plot — попарные зависимости
sns.pairplot(tips, hue='sex', diag_kind='kde')
plt.suptitle('Попарные зависимости', y=1.02)
plt.show()

# Violin plot
plt.figure(figsize=(10, 6))
sns.violinplot(data=tips, x='day', y='total_bill', hue='sex', split=True)
plt.title('Violin Plot: сумма счёта')
plt.show()
```

### Визуализация для ML

```python
# Кривые обучения
from sklearn.model_selection import learning_curve

train_sizes, train_scores, val_scores = learning_curve(
    model, X, y, cv=5, n_jobs=-1,
    train_sizes=np.linspace(0.1, 1.0, 10)
)

plt.figure(figsize=(10, 6))
plt.plot(train_sizes, train_scores.mean(axis=1), label='Train')
plt.plot(train_sizes, val_scores.mean(axis=1), label='Validation')
plt.fill_between(train_sizes,
    train_scores.mean(axis=1) - train_scores.std(axis=1),
    train_scores.mean(axis=1) + train_scores.std(axis=1), alpha=0.1)
plt.xlabel('Размер обучающей выборки')
plt.ylabel('Score')
plt.title('Кривая обучения')
plt.legend()
plt.show()

# confusion_matrix
from sklearn.metrics import confusion_matrix
cm = confusion_matrix(y_true, y_pred)
sns.heatmap(cm, annot=True, fmt='d', cmap='Blues')
plt.xlabel('Предсказание')
plt.ylabel('Истина')
plt.title('Матрица ошибок')
plt.show()
```

## Практические задания

1. Постройте распределение зарплат с KDE и гистограммой
2. Создайте корреляционную тепловую карту для датасета
3. Постройте box plot для сравнения групп
4. Визуализируйте кривую обучения модели

## Резюме

- Matplotlib — базовая библиотека, полный контроль
- Seaborn — красивые статистические графики на основе Matplotlib
- `fig, axes = plt.subplots()` для нескольких графиков
- `sns.heatmap` для корреляций, `sns.pairplot` для попарных зависимостей
- Визуализация критически важна дляEDA и представления результатов
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 3: MACHINE LEARNING
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '3.1 Основы ML: что такое машинное обучение',
            'slug' => 'pai-m3-l1',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Основы Machine Learning: что такое машинное обучение

## Теоретическая часть

### Что такое Machine Learning?

**Machine Learning (ML)** — область AI, в которой компьютер обучается на данных без явного программирования. Вместо того чтобы писать правила «если温度 > 30, то жарко», модель сама находит закономерности в данных.

### Типы ML

**1. Обучение с учителем (Supervised Learning)**
Модель учится на размеченных данных (input → output).

- **Регрессия**: предсказание числа (цена дома, температура)
- **Классификация**: предсказание категории (спам/не спам, болезнь/здоров)

**2. Обучение без учителя (Unsupervised Learning)**
Модель находит закономерности в неразмеченных данных.

- **Кластеризация**: группировка (сегментация клиентов)
- **Снижение размерности**: PCA, t-SNE

**3. Обучение с подкреплением (Reinforcement Learning)**
Агент учится действовать в среде, максимизируя награду.

### Пайплайн ML-проекта

```
1. Определение задачи
       ↓
2. Сбор данных
       ↓
3. Разведочный анализ (EDA)
       ↓
4. Предобработка данных
       ↓
5. Feature Engineering
       ↓
6. Выбор модели
       ↓
7. Обучение
       ↓
8. Оценка качества
       ↓
9. Тюнинг гиперпараметров
       ↓
10. Деплой
```

### Scikit-learn: первый ML

```python
from sklearn.datasets import load_iris
from sklearn.model_selection import train_test_split
from sklearn.ensemble import RandomForestClassifier
from sklearn.metrics import accuracy_score, classification_report

# Загрузка данных
iris = load_iris()
X = iris.data       # признаки (4 колонки)
y = iris.target     # целевая переменная (3 класса)

# Разделение на train/test
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.2, random_state=42, stratify=y
)

# Создание и обучение модели
model = RandomForestClassifier(n_estimators=100, random_state=42)
model.fit(X_train, y_train)

# Предсказание
y_pred = model.predict(X_test)

# Оценка
accuracy = accuracy_score(y_test, y_pred)
print(f"Accuracy: {accuracy:.2%}")
print(classification_report(y_test, y_pred))
```

### Предобработка данных

```python
from sklearn.preprocessing import StandardScaler, LabelEncoder, OneHotEncoder
from sklearn.impute import SimpleImputer
from sklearn.pipeline import Pipeline
from sklearn.compose import ColumnTransformer

# Нормализация
scaler = StandardScaler()
X_scaled = scaler.fit_transform(X_train)

# Кодирование категорий
le = LabelEncoder()
y_encoded = le.fit_transform(['cat', 'dog', 'bird', 'cat'])

# One-Hot Encoding
from sklearn.preprocessing import OneHotEncoder
ohe = OneHotEncoder(sparse=False)
categories = ohe.fit_transform([['red'], ['blue'], ['green']])

# Pipeline — цепочка трансформаций
numeric_pipeline = Pipeline([
    ('imputer', SimpleImputer(strategy='median')),
    ('scaler', StandardScaler())
])

categorical_pipeline = Pipeline([
    ('imputer', SimpleImputer(strategy='most_frequent')),
    ('encoder', OneHotEncoder(handle_unknown='ignore'))
])

# ColumnTransformer для разных типов колонок
preprocessor = ColumnTransformer([
    ('num', numeric_pipeline, ['age', 'salary']),
    ('cat', categorical_pipeline, ['department', 'role'])
])

# Полный пайплайн
full_pipeline = Pipeline([
    ('preprocessor', preprocessor),
    ('classifier', RandomForestClassifier())
])

full_pipeline.fit(X_train, y_train)
score = full_pipeline.score(X_test, y_test)
```

### Метрики качества

```python
from sklearn.metrics import (
    accuracy_score, precision_score, recall_score,
    f1_score, confusion_matrix, classification_report,
    mean_squared_error, mean_absolute_error, r2_score
)

# Классификация
print(f"Accuracy:  {accuracy_score(y_test, y_pred):.4f}")
print(f"Precision: {precision_score(y_test, y_pred, average='weighted'):.4f}")
print(f"Recall:    {recall_score(y_test, y_pred, average='weighted'):.4f}")
print(f"F1 Score:  {f1_score(y_test, y_pred, average='weighted'):.4f}")

# Регрессия
print(f"MSE:  {mean_squared_error(y_test, y_pred):.4f}")
print(f"RMSE: {np.sqrt(mean_squared_error(y_test, y_pred)):.4f}")
print(f"MAE:  {mean_absolute_error(y_test, y_pred):.4f}")
print(f"R²:   {r2_score(y_test, y_pred):.4f}")
```

### Кросс-валидация

```python
from sklearn.model_selection import cross_val_score, GridSearchCV

# K-Fold кросс-валидация
scores = cross_val_score(model, X, y, cv=5, scoring='accuracy')
print(f"CV Accuracy: {scores.mean():.4f} ± {scores.std():.4f}")

# Grid Search — подбор гиперпараметров
param_grid = {
    'n_estimators': [50, 100, 200],
    'max_depth': [None, 10, 20, 30],
    'min_samples_split': [2, 5, 10]
}

grid_search = GridSearchCV(
    RandomForestClassifier(random_state=42),
    param_grid, cv=5, scoring='accuracy', n_jobs=-1
)
grid_search.fit(X_train, y_train)

print(f"Лучшие параметры: {grid_search.best_params_}")
print(f"Лучший score: {grid_search.best_score_:.4f}")
```

## Практические задания

1. Загрузите датасет Wine и обучите 3不同的 модели
2. Постройте confusion matrix и classification report
3. Используйте GridSearchCV для подбора параметров
4. Сравните модели по F1 score с кросс-валидацией

## Резюме

- ML: supervised (регрессия, классификация), unsupervised, reinforcement
- Scikit-learn: fit/predict, Pipeline, ColumnTransformer
- Предобработка: StandardScaler, OneHotEncoder, SimpleImputer
- Метрики: accuracy, precision, recall, F1, MSE, R²
- Кросс-валидация и GridSearchCV для выбора модели
CONTENT
        ];

        $lessons[] = [
            'title' => '3.2 Линейная регрессия и классификация',
            'slug' => 'pai-m3-l2',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Линейная регрессия и классификация

## Теоретическая часть

### Линейная регрессия

**Линейная регрессия** моделирует зависимость как прямую линию: `y = w₁x₁ + w₂x₂ + ... + b`

```python
from sklearn.linear_model import LinearRegression
from sklearn.model_selection import train_test_split
from sklearn.metrics import mean_squared_error, r2_score
import numpy as np

# Данные: площадь → цена
X = np.array([[30], [45], [60], [80], [100], [120]])
y = np.array([150000, 220000, 300000, 400000, 500000, 580000])

X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2)

# Обучение
model = LinearRegression()
model.fit(X_train, y_train)

# Результаты
print(f"Коэффициент (w): {model.coef_[0]:.2f}")
print(f"Свободный член (b): {model.intercept_:.2f}")
print(f"R²: {model.score(X_test, y_test):.4f}")

# Предсказание
new_area = np.array([[75]])
predicted_price = model.predict(new_area)
print(f"Цена за 75 м²: {predicted_price[0]:,.0f}")
```

### Полиномиальная регрессия

```python
from sklearn.preprocessing import PolynomialFeatures
from sklearn.pipeline import make_pipeline

# Нелинейная зависимость
X = np.sort(np.random.rand(100, 1) * 10, axis=0)
y = np.sin(X).ravel() + np.random.randn(100) * 0.1

# Полином степени 3
model = make_pipeline(
    PolynomialFeatures(degree=3),
    LinearRegression()
)
model.fit(X, y)
print(f"R²: {model.score(X, y):.4f}")
```

### Регуляризация

```python
from sklearn.linear_model import Ridge, Lasso, ElasticNet

# Ridge (L2 регуляризация)
ridge = Ridge(alpha=1.0)
ridge.fit(X_train, y_train)

# Lasso (L1 регуляризация — отбор признаков)
lasso = Lasso(alpha=0.1)
lasso.fit(X_train, y_train)

# ElasticNet (комбинация L1 + L2)
elastic = ElasticNet(alpha=0.1, l1_ratio=0.5)
elastic.fit(X_train, y_train)

# Сравнение
for name, model in [('Linear', LinearRegression()),
                     ('Ridge', ridge), ('Lasso', lasso)]:
    print(f"{name}: R² = {model.score(X_test, y_test):.4f}")
```

### Логистическая регрессия (классификация)

```python
from sklearn.linear_model import LogisticRegression
from sklearn.datasets import load_breast_cancer
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import StandardScaler
from sklearn.metrics import accuracy_score, classification_report

# Загрузка данных
data = load_breast_cancer()
X_train, X_test, y_train, y_test = train_test_split(
    data.data, data.target, test_size=0.2, random_state=42
)

# Масштабирование (важно для логистической регрессии!)
scaler = StandardScaler()
X_train_scaled = scaler.fit_transform(X_train)
X_test_scaled = scaler.transform(X_test)

# Обучение
model = LogisticRegression(max_iter=10000, random_state=42)
model.fit(X_train_scaled, y_train)

# Оценка
y_pred = model.predict(X_test_scaled)
print(f"Accuracy: {accuracy_score(y_test, y_pred):.4f}")
print(classification_report(y_test, y_pred, target_names=data.target_names))
```

### SVM — метод опорных векторов

```python
from sklearn.svm import SVC

# Линейный SVM
svm_linear = SVC(kernel='linear', C=1.0)
svm_linear.fit(X_train_scaled, y_train)
print(f"Linear SVM: {svm_linear.score(X_test_scaled, y_test):.4f}")

# RBF SVM (не линейные данные)
svm_rbf = SVC(kernel='rbf', C=10, gamma='scale')
svm_rbf.fit(X_train_scaled, y_train)
print(f"RBF SVM: {svm_rbf.score(X_test_scaled, y_test):.4f}")
```

### Деревья решений и ансамбли

```python
from sklearn.tree import DecisionTreeClassifier, plot_tree
from sklearn.ensemble import RandomForestClassifier, GradientBoostingClassifier

# Дерево решений
dt = DecisionTreeClassifier(max_depth=5, random_state=42)
dt.fit(X_train, y_train)
print(f"Decision Tree: {dt.score(X_test, y_test):.4f}")

# Random Forest
rf = RandomForestClassifier(n_estimators=100, random_state=42)
rf.fit(X_train, y_train)
print(f"Random Forest: {rf.score(X_test, y_test):.4f}")

# Gradient Boosting
gb = GradientBoostingClassifier(n_estimators=100, random_state=42)
gb.fit(X_train, y_train)
print(f"Gradient Boosting: {gb.score(X_test, y_test):.4f}")

# Визуализация дерева
plt.figure(figsize=(20, 10))
plot_tree(dt, feature_names=data.feature_names,
          class_names=data.target_names, filled=True, max_depth=3)
plt.show()
```

## Практические задания

1. Обучите линейную регрессию для предсказания цен домов
2. Сравните Linear, Ridge, Lasso регрессии
3. Обучите SVM с разными ядрами (linear, rbf, poly)
4. Постройте ансамбль из 3不同的 моделей (voting classifier)

## Резюме

- Линейная регрессия для предсказания чисел
- Логистическая регрессия для бинарной классификации
- SVM для сложных нелинейных границ
- Деревья решений → Random Forest → Gradient Boosting
- Регуляризация (Ridge, Lasso) предотвращает переобучение
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 4: DEEP LEARNING
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '4.1 Нейросети: архитектура и PyTorch',
            'slug' => 'pai-m4-l1',
            'type' => 'text',
            'sort_order' => 9,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Нейросети: архитектура и PyTorch

## Теоретическая часть

### Что такое нейросеть?

**Нейросеть** — математическая модель, вдохновлённая биологическими нейронами мозга. Состоит из слоёв нейронов, которые обрабатывают данные и «обучаются» через обратное распространение ошибки.

### Архитектура

```
Входной слой          Скрытые слои          Выходной слой
(x₁) ──→ (h₁) ──→ (h₃) ──→ (y₁)
(x₂) ──→ (h₂) ──→ (h₄) ──→ (y₂)
(x₃) ──→           ──→
```

### PyTorch: основы

```python
import torch
import torch.nn as nn
import torch.optim as optim
from torch.utils.data import DataLoader, TensorDataset

# Тензоры (аналог numpy array, но с GPU поддержкой)
x = torch.tensor([1.0, 2.0, 3.0])
X = torch.randn(100, 5)  # матрица 100x5

# Простая нейросеть
class SimpleNN(nn.Module):
    def __init__(self, input_size, hidden_size, output_size):
        super().__init__()
        self.layer1 = nn.Linear(input_size, hidden_size)
        self.relu = nn.ReLU()
        self.layer2 = nn.Linear(hidden_size, output_size)

    def forward(self, x):
        x = self.layer1(x)
        x = self.relu(x)
        x = self.layer2(x)
        return x

# Создание модели
model = SimpleNN(input_size=5, hidden_size=32, output_size=1)
print(model)
```

### Обучение нейросети

```python
# Данные
X_train = torch.randn(1000, 5)
y_train = torch.randn(1000, 1)

dataset = TensorDataset(X_train, y_train)
dataloader = DataLoader(dataset, batch_size=32, shuffle=True)

# Модель, loss, оптимизатор
model = SimpleNN(5, 32, 1)
criterion = nn.MSELoss()
optimizer = optim.Adam(model.parameters(), lr=0.001)

# Цикл обучения
for epoch in range(100):
    model.train()
    total_loss = 0

    for batch_X, batch_y in dataloader:
        # Forward pass
        predictions = model(batch_X)
        loss = criterion(predictions, batch_y)

        # Backward pass
        optimizer.zero_grad()
        loss.backward()
        optimizer.step()

        total_loss += loss.item()

    if (epoch + 1) % 10 == 0:
        print(f"Epoch {epoch+1}/100, Loss: {total_loss/len(dataloader):.4f}")
```

### Классификация на PyTorch

```python
class Classifier(nn.Module):
    def __init__(self, input_size, num_classes):
        super().__init__()
        self.network = nn.Sequential(
            nn.Linear(input_size, 128),
            nn.ReLU(),
            nn.Dropout(0.3),
            nn.Linear(128, 64),
            nn.ReLU(),
            nn.Dropout(0.3),
            nn.Linear(64, num_classes)
        )

    def forward(self, x):
        return self.network(x)

# Обучение классификатора
model = Classifier(20, 3)
criterion = nn.CrossEntropyLoss()
optimizer = optim.Adam(model.parameters(), lr=0.001)

for epoch in range(50):
    model.train()
    for batch_X, batch_y in dataloader:
        outputs = model(batch_X)
        loss = criterion(outputs, batch_y)

        optimizer.zero_grad()
        loss.backward()
        optimizer.step()
```

### CNN — свёрточная нейросеть

```python
class CNN(nn.Module):
    def __init__(self):
        super().__init__()
        self.conv_layers = nn.Sequential(
            nn.Conv2d(1, 32, kernel_size=3, padding=1),
            nn.ReLU(),
            nn.MaxPool2d(2),
            nn.Conv2d(32, 64, kernel_size=3, padding=1),
            nn.ReLU(),
            nn.MaxPool2d(2),
            nn.Conv2d(64, 128, kernel_size=3, padding=1),
            nn.ReLU(),
            nn.MaxPool2d(2)
        )
        self.fc_layers = nn.Sequential(
            nn.Linear(128 * 4 * 4, 256),
            nn.ReLU(),
            nn.Dropout(0.5),
            nn.Linear(256, 10)
        )

    def forward(self, x):
        x = self.conv_layers(x)
        x = x.view(x.size(0), -1)  # flatten
        x = self.fc_layers(x)
        return x
```

## Практические задания

1. Постройте нейросеть для регрессии на PyTorch
2. Добавьте Dropout и BatchNorm
3. Обучите CNN на MNIST
4. Используйте DataLoader с кастомным Dataset

## Резюме

- Нейросети: слои → активации → loss → оптимизатор → итерации
- PyTorch: тензоры, nn.Module, DataLoader
- Forward pass → loss → backward pass → optimizer.step()
- CNN для изображений, Linear для табличных данных
- Dropout и BatchNorm для регуляризации
CONTENT
        ];

        $lessons[] = [
            'title' => '4.2 Transfer Learning и предобученные модели',
            'slug' => 'pai-m4-l2',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Transfer Learning и предобученные модели

## Теоретическая часть

### Что такое Transfer Learning?

**Transfer Learning** — использование модели, обученной на большом датасете (ImageNet), для новой задачи. Вместо обучения с нуля дообучаем только последние слои.

### torchvision: предобученные модели

```python
import torch
import torchvision.models as models
import torchvision.transforms as transforms
from torch import nn

# Загрузка предобученной ResNet50
model = models.resnet50(pretrained=True)

# Замораживаем все слои
for param in model.parameters():
    param.requires_grad = False

# Заменяем последний слой под нашу задачу
num_features = model.fc.in_features
model.fc = nn.Linear(num_features, 10)  # 10 классов

# Дообучаем только последний слой
optimizer = torch.optim.Adam(model.fc.parameters(), lr=0.001)
```

### Аугментация данных

```python
from torchvision import transforms

train_transform = transforms.Compose([
    transforms.Resize(256),
    transforms.CenterCrop(224),
    transforms.RandomHorizontalFlip(),
    transforms.RandomRotation(15),
    transforms.ColorJitter(brightness=0.2, contrast=0.2),
    transforms.ToTensor(),
    transforms.Normalize([0.485, 0.456, 0.406],
                         [0.229, 0.224, 0.225])
])

val_transform = transforms.Compose([
    transforms.Resize(256),
    transforms.CenterCrop(224),
    transforms.ToTensor(),
    transforms.Normalize([0.485, 0.456, 0.406],
                         [0.229, 0.224, 0.225])
])
```

### Hugging Face Transformers

```python
from transformers import pipeline

# NLP: классификация текста
classifier = pipeline("text-classification")
result = classifier("This movie is amazing!")
print(result)

# NLP: суммаризация
summarizer = pipeline("summarization")
summary = summarizer("Long article text...", max_length=100)

# NLP: вопрос-ответ
qa = pipeline("question-answer")
answer = qa(question="What is Python?", context="Python is a programming language.")

# Генерация текста
generator = pipeline("text-generation", model="gpt2")
text = generator("Machine learning is", max_length=50)
```

## Практические задания

1. Дообучите ResNet50 на своём датасете изображений
2. Используйте Hugging Face для классификации текстов
3. Примените аугментацию данных и сравните результаты
4. Сравните transfer learning с обучением с нуля

## Резюме

- Transfer Learning ускоряет обучение и улучшает качество
- Предобученные модели: ResNet, VGG, BERT, GPT
- Аугментация данных увеличивает разнообразие обучающей выборки
- Hugging Face — центр экосистемы предобученных моделей
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 5: NLP
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '5.1 NLP: обработка естественного языка',
            'slug' => 'pai-m5-l1',
            'type' => 'text',
            'sort_order' => 11,
            'is_free' => false,
            'content' => <<<'CONTENT'
# NLP: обработка естественного языка

## Теоретическая часть

### Этапы NLP-пайплайна

```
Текст → Токенизация → Удаление стоп-слов → Лемматизация → Векторизация → Модель
```

### Токенизация и предобработка

```python
import nltk
from nltk.tokenize import word_tokenize, sent_tokenize
from nltk.corpus import stopwords
from nltk.stem import WordNetLemmatizer
import re

nltk.download('punkt')
nltk.download('stopwords')
nltk.download('wordnet')

text = "Machine learning algorithms build models based on sample data."

# Токенизация
tokens = word_tokenize(text.lower())
# ['machine', 'learning', 'algorithms', 'build', 'models', ...]

# Удаление стоп-слов
stop_words = set(stopwords.words('english'))
filtered = [t for t in tokens if t.isalnum() and t not in stop_words]

# Лемматизация
lemmatizer = WordNetLemmatizer()
lemmatized = [lemmatizer.lemmatize(t) for t in filtered]
```

### Векторизация текста

```python
from sklearn.feature_extraction.text import TfidfVectorizer, CountVectorizer

# Bag of Words
count_vec = CountVectorizer(max_features=1000)
X_bow = count_vec.fit_transform(documents)

# TF-IDF
tfidf = TfidfVectorizer(max_features=5000, ngram_range=(1, 2))
X_tfidf = tfidf.fit_transform(documents)

# Word2Vec (обучение на корпусе)
from gensim.models import Word2Vec
model = Word2Vec(sentences, vector_size=100, window=5, min_count=2)
vector = model.wv['python']  # вектор слова
similar = model.wv.most_similar('python')  # похожие слова
```

### Классификация текстов

```python
from sklearn.naive_bayes import MultinomialNB
from sklearn.linear_model import LogisticRegression
from sklearn.svm import LinearSVC
from sklearn.pipeline import Pipeline
from sklearn.model_selection import cross_val_score

# Пайплайн: TF-IDF + классификатор
text_clf = Pipeline([
    ('tfidf', TfidfVectorizer(max_features=5000)),
    ('clf', LinearSVC())
])

text_clf.fit(X_train_text, y_train)
predictions = text_clf.predict(X_test_text)

# Сравнение моделей
for name, clf in [('NB', MultinomialNB()),
                   ('LR', LogisticRegression(max_iter=1000)),
                   ('SVM', LinearSVC())]:
    pipe = Pipeline([('tfidf', TfidfVectorizer()), ('clf', clf)])
    scores = cross_val_score(pipe, X_text, y_text, cv=5)
    print(f"{name}: {scores.mean():.4f} ± {scores.std():.4f}")
```

## Практические задания

1. Классифицируйте спам-сообщения с TF-IDF + Naive Bayes
2. Постройте модель sentiment analysis для отзывов
3. Используйте Word2Vec для поиска похожих слов

## Резюме

- NLP: токенизация → очистка → векторизация → классификация
- TF-IDF — основной метод векторизации для классических моделей
- Word2Vec — семантические векторы слов
- Transfer Learning (BERT, GPT) превосходит классические методы
CONTENT
        ];

        $lessons[] = [
            'title' => '5.2 Трансформеры и GPT',
            'slug' => 'pai-m5-l2',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Трансформеры и GPT: современный NLP

## Теоретическая часть

### Архитектура Transformer

**Transformer** (Vaswani et al., 2017) — архитектура,_based on self-attention mechanism, revolutionизировавшая NLP.

```
Input → [Encoder × N] → [Decoder × N] → Output

Encoder: Self-Attention → Feed-Forward
Decoder: Masked Self-Attention → Cross-Attention → Feed-Forward
```

### Hugging Face: полный пайплайн

```python
from transformers import (
    AutoTokenizer, AutoModelForSequenceClassification,
    TrainingArguments, Trainer
)
from datasets import load_dataset

# Загрузка датасета
dataset = load_dataset("imdb")

# Токенизация
tokenizer = AutoTokenizer.from_pretrained("bert-base-uncased")

def tokenize_function(examples):
    return tokenizer(examples["text"], padding="max_length", truncation=True)

tokenized = dataset.map(tokenize_function, batched=True)

# Модель
model = AutoModelForSequenceClassification.from_pretrained(
    "bert-base-uncased", num_labels=2
)

# Обучение
training_args = TrainingArguments(
    output_dir="./results",
    num_train_epochs=3,
    per_device_train_batch_size=16,
    evaluation_strategy="epoch",
    learning_rate=2e-5,
    weight_decay=0.01,
)

trainer = Trainer(
    model=model,
    args=training_args,
    train_dataset=tokenized["train"],
    eval_dataset=tokenized["test"],
)

trainer.train()
```

### Генерация текста с GPT

```python
from transformers import pipeline, AutoModelForCausalLM, AutoTokenizer

# Загрузка модели
model_name = "gpt2"
tokenizer = AutoTokenizer.from_pretrained(model_name)
model = AutoModelForCausalLM.from_pretrained(model_name)

# Генерация
generator = pipeline("text-generation", model=model, tokenizer=tokenizer)
output = generator(
    "Machine learning is",
    max_length=100,
    num_return_sequences=1,
    temperature=0.7,
    top_p=0.9
)
print(output[0]['generated_text'])
```

### Fine-tuning для специфических задач

```python
from transformers import pipeline

# NER (Named Entity Recognition)
ner = pipeline("ner", grouped_entities=True)
result = ner("Apple Inc. was founded by Steve Jobs in California.")

# Перевод
translator = pipeline("translation_en_to_ru", model="Helsinki-NLP/opus-mt-en-ru")
result = translator("Hello, how are you?")

# Суммаризация
summarizer = pipeline("summarization", model="facebook/bart-large-cnn")
summary = summarizer("Long article about AI...", max_length=150)
```

## Практические задания

1. Дообучите BERT для классификации категорий новостей
2. Используйте GPT-2 для генерации текста с разными параметрами
3. Постройте систему вопрос-ответ с BERT
4. Сравните BERT vs TF-IDF + SVM на одном датасете

## Резюме

- Transformer — архитектура self-attention, основа современного NLP
- BERT — для понимания текста (классификация, NER, QA)
- GPT — для генерации текста
- Hugging Face — экосистема предобученных моделей
- Fine-tuning позволяет адаптировать большие модели к специфическим задачам
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 6: КОМПЬЮТЕРНОЕ ЗРЕНИЕ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '6.1 Компьютерное зрение: обработка изображений',
            'slug' => 'pai-m6-l1',
            'type' => 'text',
            'sort_order' => 13,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Компьютерное зрение: обработка изображений

## Теоретическая часть

### Изображения как тензоры

```python
import torch
from torchvision import transforms, datasets
from PIL import Image

# Загрузка изображения
img = Image.open('photo.jpg')
print(img.size)  # (width, height, channels)

# Трансформация в тензор
transform = transforms.Compose([
    transforms.Resize((224, 224)),
    transforms.ToTensor(),  # [0, 255] → [0.0, 1.0]
    transforms.Normalize(mean=[0.485, 0.456, 0.406],
                         std=[0.229, 0.224, 0.225])
])
tensor = transform(img)
print(tensor.shape)  # [3, 224, 224] (C, H, W)
```

### Классификация изображений

```python
import torchvision.models as models

# Предобученная ResNet50
model = models.resnet50(pretrained=True)
model.eval()

# Предсказание
with torch.no_grad():
    output = model(tensor.unsqueeze(0))
    predicted_class = output.argmax().item()

# ImageNet классы
from torchvision.models import ResNet50_Weights
weights = ResNet50_Weights.DEFAULT
class_names = weights.meta["categories"]
print(f"Предсказание: {class_names[predicted_class]}")
```

### Обнаружение объектов (Object Detection)

```python
# YOLOv8 для обнаружения объектов
from ultralytics import YOLO

model = YOLO('yolov8n.pt')  # загрузка модели
results = model('photo.jpg')

for result in results:
    boxes = result.boxes
    for box in boxes:
        x1, y1, x2, y2 = box.xyxy[0]
        confidence = box.conf[0]
        class_id = box.cls[0]
        print(f"Объект: {result.names[int(class_id)]}, "
              f"уверенность: {confidence:.2f}")
```

### Сегментация изображений

```python
# Семантическая сегментация
from torchvision.models.segmentation import deeplabv3_resnet50

model = deeplabv3_resnet50(pretrained=True)
model.eval()

with torch.no_grad():
    output = model(tensor.unsqueeze(0))
    mask = output['out'].argmax(dim=1)

# mask — карта, где каждый пиксель — класс объекта
```

### Аугментация для CV

```python
from albumentations import (
    Compose, RandomCrop, HorizontalFlip,
    VerticalFlip, RandomBrightnessContrast,
    Normalize, Resize
)
from albumentations.pytorch import ToTensorV2

transform = Compose([
    Resize(224, 224),
    HorizontalFlip(p=0.5),
    VerticalFlip(p=0.2),
    RandomBrightnessContrast(p=0.3),
    Normalize(mean=[0.485, 0.456, 0.406],
              std=[0.229, 0.224, 0.225]),
    ToTensorV2()
])
```

## Практические задания

1. Классифицируйте изображения с предобученной ResNet
2. Обнаружьте объекты на фото с YOLO
3. Примените аугментацию и сравните результаты
4. Дообучите модель на своём датасете

## Резюме

- Изображения — тензоры [C, H, W]
- Transfer Learning — основной подход для CV
- YOLO — быстрое обнаружение объектов
- Сегментация — разметка каждого пикселя
- Аугментация увеличивает разнообразие данных
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 7: ГЕНЕРАТИВНЫЕ МОДЕЛИ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '7.1 GAN и генеративные модели',
            'slug' => 'pai-m7-l1',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
            'content' => <<<'CONTENT'
# GAN и генеративные модели

## Теоретическая часть

### GAN (Generative Adversarial Network)

GAN состоит из двух сетей, которые соревнуются:
- **Generator**: создаёт фейковые данные
- **Discriminator**: отличает настоящие от фейковых

```python
import torch
import torch.nn as nn

# Generator
class Generator(nn.Module):
    def __init__(self, latent_dim=100, img_dim=784):
        super().__init__()
        self.net = nn.Sequential(
            nn.Linear(latent_dim, 256),
            nn.LeakyReLU(0.2),
            nn.Linear(256, 512),
            nn.LeakyReLU(0.2),
            nn.Linear(512, img_dim),
            nn.Tanh()
        )

    def forward(self, z):
        return self.net(z)

# Discriminator
class Discriminator(nn.Module):
    def __init__(self, img_dim=784):
        super().__init__()
        self.net = nn.Sequential(
            nn.Linear(img_dim, 512),
            nn.LeakyReLU(0.2),
            nn.Dropout(0.3),
            nn.Linear(512, 256),
            nn.LeakyReLU(0.2),
            nn.Dropout(0.3),
            nn.Linear(256, 1),
            nn.Sigmoid()
        )

    def forward(self, img):
        return self.net(img)

# Обучение GAN
G = Generator()
D = Discriminator()
criterion = nn.BCELoss()
opt_G = torch.optim.Adam(G.parameters(), lr=0.0002, betas=(0.5, 0.999))
opt_D = torch.optim.Adam(D.parameters(), lr=0.0002, betas=(0.5, 0.999))

for epoch in range(100):
    for real_imgs, _ in dataloader:
        batch_size = real_imgs.size(0)
        real_imgs = real_imgs.view(batch_size, -1)

        # Метки
        real_labels = torch.ones(batch_size, 1)
        fake_labels = torch.zeros(batch_size, 1)

        # === Обучение Discriminator ===
        z = torch.randn(batch_size, 100)
        fake_imgs = G(z).detach()

        d_real = D(real_imgs)
        d_fake = D(fake_imgs)
        d_loss = criterion(d_real, real_labels) + criterion(d_fake, fake_labels)

        opt_D.zero_grad()
        d_loss.backward()
        opt_D.step()

        # === Обучение Generator ===
        z = torch.randn(batch_size, 100)
        fake_imgs = G(z)
        g_loss = criterion(D(fake_imgs), real_labels)

        opt_G.zero_grad()
        g_loss.backward()
        opt_G.step()
```

### Диффузионные модели

Диффузионные модели (Stable Diffusion, DALL-E) постепенно добавляют шум к изображению, а затем учатся убирать его.

```python
# Концепция диффузионной модели
# Forward process: чистое изображение → зашумлённое
# Reverse process: зашумлённое → чистое (генерация)

from diffusers import StableDiffusionPipeline

pipe = StableDiffusionPipeline.from_pretrained(
    "runwayml/stable-diffusion-v1-5"
)
pipe = pipe.to("cuda")

# Генерация из текста
image = pipe("A beautiful sunset over mountains").images[0]
image.save("generated.png")
```

### Variational Autoencoder (VAE)

```python
class VAE(nn.Module):
    def __init__(self, input_dim=784, latent_dim=32):
        super().__init__()
        # Encoder
        self.encoder = nn.Sequential(
            nn.Linear(input_dim, 256),
            nn.ReLU(),
            nn.Linear(256, 128),
            nn.ReLU()
        )
        self.mu = nn.Linear(128, latent_dim)
        self.logvar = nn.Linear(128, latent_dim)

        # Decoder
        self.decoder = nn.Sequential(
            nn.Linear(latent_dim, 128),
            nn.ReLU(),
            nn.Linear(128, 256),
            nn.ReLU(),
            nn.Linear(256, input_dim),
            nn.Sigmoid()
        )

    def encode(self, x):
        h = self.encoder(x)
        return self.mu(h), self.logvar(h)

    def reparameterize(self, mu, logvar):
        std = torch.exp(0.5 * logvar)
        eps = torch.randn_like(std)
        return mu + eps * std

    def decode(self, z):
        return self.decoder(z)

    def forward(self, x):
        mu, logvar = self.encode(x)
        z = self.reparameterize(mu, logvar)
        return self.decode(z), mu, logvar
```

## Практические задания

1. Реализуйте простой GAN для генерации цифр MNIST
2. Запустите Stable Diffusion для генерации изображений по тексту
3. Обучите VAE на MNIST и сгенерируйте новые цифры
4. Сравните качество GAN vs VAE

## Резюме

- GAN: Generator vs Discriminator — adversarial training
- VAE: Encoder-Decoder с латентным пространством
- Диффузионные модели: постепенное удаление шума
- Stable Diffusion — генерация изображений из текста
- Генеративные модели revolutionизируют создание контента
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 8: MLOps И ДЕПЛОЙ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '8.1 MLOps: деплой ML-моделей',
            'slug' => 'pai-m8-l1',
            'type' => 'text',
            'sort_order' => 15,
            'is_free' => false,
            'content' => <<<'CONTENT'
# MLOps: деплой ML-моделей

## Теоретическая часть

### Что такое MLOps?

**MLOps** — набор практик для надёжного развёртывания, мониторинга и поддержки ML-моделей в продакшне.

```
Data → Train → Validate → Deploy → Monitor → Retrain
```

### MLflow: трекинг экспериментов

```python
import mlflow
import mlflow.sklearn
from sklearn.ensemble import RandomForestClassifier
from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score

mlflow.set_experiment("iris_classification")

with mlflow.start_run():
    # Параметры
    n_estimators = 100
    max_depth = 10

    # Обучение
    model = RandomForestClassifier(
        n_estimators=n_estimators,
        max_depth=max_depth,
        random_state=42
    )
    model.fit(X_train, y_train)

    # Метрики
    y_pred = model.predict(X_test)
    accuracy = accuracy_score(y_test, y_pred)

    # Логирование
    mlflow.log_param("n_estimators", n_estimators)
    mlflow.log_param("max_depth", max_depth)
    mlflow.log_metric("accuracy", accuracy)
    mlflow.sklearn.log_model(model, "model")

    print(f"Accuracy: {accuracy:.4f}")
```

### FastAPI для serving моделей

```python
from fastapi import FastAPI
from pydantic import BaseModel
import joblib
import numpy as np

app = FastAPI()

# Загрузка модели
model = joblib.load("model.pkl")

class PredictionRequest(BaseModel):
    features: list[float]

class PredictionResponse(BaseModel):
    prediction: int
    probability: list[float]

@app.post("/predict", response_model=PredictionResponse)
async def predict(request: PredictionRequest):
    features = np.array(request.features).reshape(1, -1)
    prediction = model.predict(features)[0]
    probability = model.predict_proba(features)[0].tolist()

    return PredictionResponse(
        prediction=int(prediction),
        probability=probability
    )

@app.get("/health")
async def health():
    return {"status": "healthy"}
```

### Docker для ML

```dockerfile
# Dockerfile
FROM python:3.11-slim

WORKDIR /app
COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

COPY model.pkl .
COPY app.py .

EXPOSE 8000
CMD ["uvicorn", "app:app", "--host", "0.0.0.0", "--port", "8000"]
```

```bash
# Сборка и запуск
docker build -t ml-api .
docker run -p 8000:8000 ml-api

# Тест
curl -X POST http://localhost:8000/predict \
  -H "Content-Type: application/json" \
  -d '{"features": [5.1, 3.5, 1.4, 0.2]}'
```

### Мониторинг модели

```python
# Проверка data drift
import numpy as np
from scipy import stats

def check_data_drift(reference_data, current_data, threshold=0.05):
    """Проверяет сдвиг распределения данных."""
    drift_detected = False
    for col in range(reference_data.shape[1]):
        stat, p_value = stats.ks_2samp(
            reference_data[:, col],
            current_data[:, col]
        )
        if p_value < threshold:
            print(f"Drift detected in column {col} (p={p_value:.4f})")
            drift_detected = True
    return drift_detected
```

## Практические задания

1. Залогируйте эксперимент в MLflow
2. Создайте FastAPI-сервис для предсказания
3. Упакуйте модель в Docker
4. Напишите проверку data drift

## Резюме

- MLOps: Train → Deploy → Monitor → Retrain
- MLflow для трекинга экспериментов
- FastAPI для REST API
- Docker для контейнеризации
- Мониторинг data drift и model performance
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // ТЕСТ 2: ML И DEEP LEARNING
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '📝 Тест: Machine Learning и Deep Learning',
            'slug' => 'quiz-pai-m3-4',
            'type' => 'quiz',
            'sort_order' => 16,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Machine Learning и Deep Learning',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое supervised learning?', 'type' => 'single', 'options' => ['Обучение без данных', 'Обучение на размеченных данных', 'Обучение с подкреплением', 'Генерация данных'], 'correct_answer' => 1, 'explanation' => 'Supervised learning использует размеченные данные (input → output).', 'xp' => 10],
                    ['question' => 'Какой метод используется для классификации?', 'type' => 'single', 'options' => ['Linear Regression', 'Logistic Regression', 'K-Means', 'PCA'], 'correct_answer' => 1, 'explanation' => 'Logistic Regression — базовый метод бинарной классификации.', 'xp' => 10],
                    ['question' => 'Что делает StandardScaler?', 'type' => 'single', 'options' => ['Удаляет пропуски', 'Нормализует данные (z-score)', 'Кодирует категории', 'Разделяет данные'], 'correct_answer' => 1, 'explanation' => 'StandardScaler приводит данные к среднему 0 и стандартному отклонению 1.', 'xp' => 10],
                    ['question' => 'Что такое overfitting?', 'type' => 'single', 'options' => ['Недообучение', 'Переобучение на тренировочных данных', 'Правильное обучение', 'Ошибка данных'], 'correct_answer' => 1, 'explanation' => 'Overfitting — модель запомнила тренировочные данные, но не обобщает.', 'xp' => 10],
                    ['question' => 'Какая метрика лучше для несбалансированных классов?', 'type' => 'single', 'options' => ['Accuracy', 'F1 Score', 'R²', 'MSE'], 'correct_answer' => 1, 'explanation' => 'F1 Score учитывает и precision, и recall — лучше для несбалансированных данных.', 'xp' => 10],
                    ['question' => 'Что такое CNN?', 'type' => 'single', 'options' => ['Текстовая модель', 'Свёрточная нейросеть для изображений', 'Модель для временных рядов', 'Генеративная модель'], 'correct_answer' => 1, 'explanation' => 'CNN (Convolutional Neural Network) используется для обработки изображений.', 'xp' => 10],
                    ['question' => 'Зачем используется Transfer Learning?', 'type' => 'single', 'options' => ['Для удаления данных', 'Для переиспользования предобученных моделей', 'Для увеличения данных', 'Для визуализации'], 'correct_answer' => 1, 'explanation' => 'Transfer Learning позволяет использовать модели, обученные на больших датасетах.', 'xp' => 10],
                    ['question' => 'Что такое GAN?', 'type' => 'single', 'options' => ['Группа нейроней', 'Генеративно-состязательная сеть', 'Графический редактор', 'Алгоритм сортировки'], 'correct_answer' => 1, 'explanation' => 'GAN состоит из Generator и Discriminator, которые соревнуются.', 'xp' => 10],
                    ['question' => 'Какой инструмент используется для трекинга ML-экспериментов?', 'type' => 'single', 'options' => ['Docker', 'MLflow', 'Git', 'Redis'], 'correct_answer' => 1, 'explanation' => 'MLflow позволяет логировать параметры, метрики и модели.', 'xp' => 10],
                    ['question' => 'Что делает Dropout в нейросети?', 'type' => 'single', 'options' => ['Удаляет данные', 'Регуляризация — случайное отключение нейронов', 'Увеличивает точность', 'Скорость обучения'], 'correct_answer' => 1, 'explanation' => 'Dropout случайно отключает нейронов при обучении, предотвращая переобучение.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ];

        // ═══════════════════════════════════════════════════════
        // МОДУЛЬ 9: ПРАКТИЧЕСКИЙ ПРОЕКТ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '9.1 Полный ML-пайплайн: от данных до деплоя',
            'slug' => 'pai-m9-l1',
            'type' => 'text',
            'sort_order' => 17,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Полный ML-пайплайн: от данных до деплоя

## Теоретическая часть

### Проект: предсказание оттока клиентов

```python
import pandas as pd
import numpy as np
from sklearn.model_selection import train_test_split, cross_val_score
from sklearn.preprocessing import StandardScaler, OneHotEncoder
from sklearn.compose import ColumnTransformer
from sklearn.pipeline import Pipeline
from sklearn.ensemble import GradientBoostingClassifier
from sklearn.metrics import classification_report, roc_auc_score
import joblib

# 1. Загрузка данных
df = pd.read_csv('customer_churn.csv')
print(f"Размер: {df.shape}")
print(f"Отток: {df['churn'].value_counts(normalize=True)}")

# 2. EDA
print(df.describe())
print(df.isnull().sum())

# 3. Предобработка
X = df.drop('churn', axis=1)
y = df['churn']

X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.2, random_state=42, stratify=y
)

# 4. Pipeline
numeric_features = ['tenure', 'monthly_charges', 'total_charges']
categorical_features = ['gender', 'contract', 'payment_method']

preprocessor = ColumnTransformer([
    ('num', Pipeline([
        ('imputer', SimpleImputer(strategy='median')),
        ('scaler', StandardScaler())
    ]), numeric_features),
    ('cat', Pipeline([
        ('imputer', SimpleImputer(strategy='most_frequent')),
        ('encoder', OneHotEncoder(handle_unknown='ignore'))
    ]), categorical_features)
])

pipeline = Pipeline([
    ('preprocessor', preprocessor),
    ('classifier', GradientBoostingClassifier(n_estimators=200))
])

# 5. Обучение и оценка
pipeline.fit(X_train, y_train)
y_pred = pipeline.predict(X_test)
y_proba = pipeline.predict_proba(X_test)[:, 1]

print(classification_report(y_test, y_pred))
print(f"ROC-AUC: {roc_auc_score(y_test, y_proba):.4f}")

# 6. Кросс-валидация
cv_scores = cross_val_score(pipeline, X, y, cv=5, scoring='roc_auc')
print(f"CV ROC-AUC: {cv_scores.mean():.4f} ± {cv_scores.std():.4f}")

# 7. Сохранение модели
joblib.dump(pipeline, 'churn_model.pkl')

# 8. Загрузка и предсказание
loaded_model = joblib.load('churn_model.pkl')
new_customer = pd.DataFrame({
    'gender': ['Male'],
    'tenure': [12],
    'contract': ['Month-to-month'],
    'monthly_charges': [70.5],
    'total_charges': [846.0],
    'payment_method': ['Electronic check']
})
prediction = loaded_model.predict(new_customer)
probability = loaded_model.predict_proba(new_customer)[0][1]
print(f"Вероятность оттока: {probability:.2%}")
```

### FastAPI + Docker деплой

```python
# app.py
from fastapi import FastAPI
from pydantic import BaseModel
import joblib
import pandas as pd

app = FastAPI(title="Churn Prediction API")
model = joblib.load("churn_model.pkl")

class CustomerData(BaseModel):
    gender: str
    tenure: int
    contract: str
    monthly_charges: float
    total_charges: float
    payment_method: str

@app.post("/predict")
async def predict(data: CustomerData):
    df = pd.DataFrame([data.dict()])
    prediction = model.predict(df)[0]
    probability = model.predict_proba(df)[0][1]
    return {
        "will_churn": bool(prediction),
        "probability": round(probability, 4)
    }
```

## Практические задания

1. Запустите полный пайплайн на реальном датасете
2. Сравните 3不同的 модели
3. Задеплойте модель через FastAPI + Docker
4. Напишите unit-тесты для API

## Резюме

- Полный ML-пайплайн: данные → EDA → preprocess → train → evaluate → deploy
- Pipeline в sklearn объединяет все шаги
- FastAPI — быстрый способ создания API
- Docker обеспечивает воспроизводимость
- joblib для сохранения/загрузки моделей
CONTENT
        ];

        $lessons[] = [
            'title' => '9.2 Капстон: AI-ассистент с RAG',
            'slug' => 'pai-m9-l2',
            'type' => 'text',
            'sort_order' => 18,
            'is_free' => false,
            'content' => <<<'CONTENT'
# Капстон: AI-ассистент с RAG (Retrieval-Augmented Generation)

## Теоретическая часть

### Что такое RAG?

**RAG** — подход, combining retrieval (поиск по базе знаний) с generation (генерация ответа LLM). Позволяет LLM отвечать на вопросы, основываясь на ваших данных.

```
Вопрос → Retrieval (поиск по документам) → Контекст + Вопрос → LLM → Ответ
```

### Реализация RAG

```python
# 1. Индексация документов
from langchain.document_loaders import TextLoader
from langchain.text_splitter import RecursiveCharacterTextSplitter
from langchain.embeddings import HuggingFaceEmbeddings
from langchain.vectorstores import FAISS

# Загрузка документов
loader = TextLoader("knowledge_base.txt")
documents = loader.load()

# Разбиение на чанки
splitter = RecursiveCharacterTextSplitter(
    chunk_size=500,
    chunk_overlap=50
)
chunks = splitter.split_documents(documents)

# Эмбеддинги и индексация
embeddings = HuggingFaceEmbeddings()
vectorstore = FAISS.from_documents(chunks, embeddings)
vectorstore.save_local("faiss_index")

# 2. Поиск и генерация
from langchain.chains import RetrievalQA
from langchain.llms import HuggingFacePipeline
from transformers import pipeline

# LLM
llm_pipeline = pipeline("text2text-generation", model="google/flan-t5-base")
llm = HuggingFacePipeline(pipeline=llm_pipeline)

# QA Chain
qa_chain = RetrievalQA.from_chain_type(
    llm=llm,
    chain_type="stuff",
    retriever=vectorstore.as_retriever(search_kwargs={"k": 3})
)

# Запрос
answer = qa_chain.run("Что такое машинное обучение?")
print(answer)
```

### Простой RAG без LangChain

```python
import numpy as np
from sentence_transformers import SentenceTransformer
import faiss

# Загрузка модели эмбеддингов
model = SentenceTransformer('all-MiniLM-L6-v2')

# Документы
docs = [
    "Python — язык программирования для Data Science",
    "Machine Learning — область AI",
    "PyTorch — фреймворк для глубокого обучения",
    "Pandas — библиотека для табличных данных",
]

# Создание эмбеддингов
doc_embeddings = model.encode(docs)

# Индекс FAISS
dimension = doc_embeddings.shape[1]
index = faiss.IndexFlatL2(dimension)
index.add(np.array(doc_embeddings).astype('float32'))

# Поиск
query = "Какой фреймворк для нейросетей?"
query_embedding = model.encode([query])
distances, indices = index.search(np.array(query_embedding).astype('float32'), k=2)

print("Результаты поиска:")
for i, idx in enumerate(indices[0]):
    print(f"  {i+1}. {docs[idx]} (расстояние: {distances[0][i]:.4f})")
```

## Практические задания

1. Создайте RAG-систему для документации Python
2. Используйте FAISS для быстрого поиска по документам
3. Интегрируйте с OpenAI/HuggingFace API
4. Создайте веб-интерфейс для чат-бота

## Резюме

- RAG: Retrieval + Generation — ответы на основе ваших данных
- FAISS — быстрый векторный поиск
- Sentence Transformers для эмбеддингов
- LangChain — фреймворк для LLM-пайплайнов
- RAG позволяет LLM работать с приватными данными
CONTENT
        ];

        // ═══════════════════════════════════════════════════════
        // ФИНАЛЬНЫЙ ТЕСТ
        // ═══════════════════════════════════════════════════════

        $lessons[] = [
            'title' => '📝 Финальный тест: Python + AI/ML',
            'slug' => 'quiz-pai-final',
            'type' => 'quiz',
            'sort_order' => 19,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Финальный тест: Python + AI/ML',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое NumPy?', 'type' => 'single', 'options' => ['БД', 'Библиотека для числовых вычислений', 'Web-фреймворк', 'Текстовый редактор'], 'correct_answer' => 1, 'explanation' => 'NumPy — фундаментальная библиотека для научных вычислений в Python.', 'xp' => 5],
                    ['question' => 'Что делает StandardScaler?', 'type' => 'single', 'options' => ['Удаляет пропуски', 'Нормализует данные (mean=0, std=1)', 'Разделяет данные', 'Кодирует категории'], 'correct_answer' => 1, 'explanation' => 'StandardScaler приводит данные к стандартному нормальному распределению.', 'xp' => 10],
                    ['question' => 'Какой Pipeline использует sklearn?', 'type' => 'single', 'options' => ['fit → predict', 'fit_transform → predict', 'init → run', 'load → execute'], 'correct_answer' => 1, 'explanation' => 'sklearn: fit() для обучения, transform() для трансформации, predict() для предсказания.', 'xp' => 10],
                    ['question' => 'Что такое Transfer Learning?', 'type' => 'single', 'options' => ['Копирование данных', 'Использование предобученных моделей', 'Перенос файлов', 'Обмен моделями'], 'correct_answer' => 1, 'explanation' => 'Transfer Learning — дообучение предобученной модели на новой задаче.', 'xp' => 10],
                    ['question' => 'Какая библиотека для NLP-трансформеров?', 'type' => 'single', 'options' => ['Pandas', 'Hugging Face Transformers', 'Matplotlib', 'Scikit-learn'], 'correct_answer' => 1, 'explanation' => 'Hugging Face — основная экосистема для NLP-трансформеров.', 'xp' => 10],
                    ['question' => 'Что такое GAN?', 'type' => 'single', 'options' => ['Группа аналитиков', 'Генеративно-состязательная сеть', 'Графический алгоритм', 'База данных'], 'correct_answer' => 1, 'explanation' => 'GAN: Generator создаёт данные, Discriminator их оценивает.', 'xp' => 10],
                    ['question' => 'Какой инструмент для трекинга ML?', 'type' => 'single', 'options' => ['Git', 'MLflow', 'Docker', 'Redis'], 'correct_answer' => 1, 'explanation' => 'MLflow логирует параметры, метрики и модели экспериментов.', 'xp' => 10],
                    ['question' => 'Что такое RAG?', 'type' => 'single', 'options' => ['Алгоритм сортировки', 'Retrieval-Augmented Generation', 'Формат данных', 'Язык программирования'], 'correct_answer' => 1, 'explanation' => 'RAG сочетает поиск по документам с генерацией ответа LLM.', 'xp' => 10],
                    ['question' => 'Как сохранить модель sklearn?', 'type' => 'single', 'options' => ['model.save()', 'joblib.dump(model, "file.pkl")', 'pickle.save()', 'model.export()'], 'correct_answer' => 1, 'explanation' => 'joblib.dump() — стандартный способ сохранения sklearn моделей.', 'xp' => 5],
                    ['question' => 'Какой фреймворк для deep learning?', 'type' => 'single', 'options' => ['Pandas', 'PyTorch', 'Flask', 'SQLAlchemy'], 'correct_answer' => 1, 'explanation' => 'PyTorch — популярный фреймворк для глубокого обучения от Meta.', 'xp' => 5],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ];

        // ═══════════════════════════════════════════════════════
        // СОЗДАНИЕ УРОКОВ
        // ═══════════════════════════════════════════════════════

        foreach ($lessons as $lessonData) {
            Lesson::updateOrCreate(
                ['slug' => $lessonData['slug']],
                array_merge($lessonData, ['course_id' => $course->id])
            );
        }

        $course->update([
            'lessons_count' => Lesson::where('course_id', $course->id)->count(),
            'duration' => 3600,
        ]);
    }
}
