<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 3,
        'title' => 'Java Masterclass: от основ до продвинутого ООП',
        'slug' => 'java-masterclass-oop',
        'description' => 'Полный курс по Java. Переменные, типы данных, ООП, коллекции, исключения, дженерики, потоки, лямбды. 20 уроков с практикой и тестами.',
        'full_description' => <<<'COURSE_DATA'
## О курсе

Этот курс — ваш путь от нуля до уверенного Java-разработчика. Мы разберём все основы языка и дойдём до продвинутых концепций ООП.

### Что вы изучите

- Переменные, типы данных, операторы
- Управляющие конструкции: if/else, switch, циклы
- Методы и перегрузка
- ООП: классы, объекты, наследование, полиморфизм
- Абстрактные классы и интерфейсы
- Коллекции: List, Set, Map
- Обработка исключений
- Дженерики
- Потоки и параллелизм
- Работа с файлами

### Для кого этот курс

- Начинающие программисты
- Разработчики на других языках, которые хотят выучить Java
- Студенты, готовящиеся к собеседованиям

### Технологический стек

| Технология | Описание |
|------------|----------|
| Java 17+ | Основной язык |
| OOP | Объектно-ориентированное программирование |
| Collections | Коллекции и структуры данных |
| Generics | Обобщённое программирование |
| Streams | Функциональная обработка данных |
| Concurrency | Многопоточность |
COURSE_DATA,
        'level' => 'beginner',
        'language' => 'ru',
        'price' => 49.99,
        'subscription_required' => false,
        'duration' => 6000,
        'lessons_count' => 20,
        'rating' => 4.8,
        'students_count' => 1523,
        'reviews_count' => 187,
        'featured' => true,
        'featured_image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&h=450&fit=crop',
        'status' => 'published',
        'published_at' => 'now',
        'requirements' => json_encode([
            'Базовое знание любого языка программирования (желательно)',
            'Компьютер с установленной JDK 17+',
            'Желание учиться',
        ]),
        'what_you_will_learn' => json_encode([
            'Основы синтаксиса Java',
            'Типы данных и переменные',
            'Управляющие конструкции',
            'Создание классов и объектов',
            'Наследование и полиморфизм',
            'Интерфейсы и абстрактные классы',
            'Коллекции: List, Set, Map',
            'Обработка исключений',
            'Дженерики',
            'Потоки выполнения',
        ]),
        'target_audience' => json_encode([
            'Начинающие программисты',
            'Разработчики, изучающие Java',
            'Студенты для подготовки к собеседованиям',
        ]),
        'technologies' => ['java'],
    ],

    'lessons' => [
        // ===================== MODULE 1: ОСНОВЫ =====================
        [
            'title' => '1.1 Введение в Java',
            'slug' => 'java-1-1-vvedenie',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'LESSON'
## Введение в Java

### Что такое Java

Java — объектно-ориентированный язык программирования, созданный Джеймсом Гослингом в 1995 году в компании Sun Microsystems. Сейчас Java принадлежит Oracle и является одним из самых популярных языков в мире.

### Почему Java

- **Write Once, Run Anywhere** — компилируется в байткод, работает на любой JVM
- **Огромная экосистема** — библиотеки для всего: от веба до Android
- **Востребованность** — банковский сектор,.enterprise, Android
- **Строгая типизация** — меньше багов в рантайме

### Установка JDK

1. Скачайте JDK 17+ с [adoptium.net](https://adoptium.net/)
2. Установите
3. Проверьте: `java -version` и `javac -version`

### Первый код

```java
public class Hello {
    public static void main(String[] args) {
        System.out.println("Hello, World!");
    }
}
```

### Структура программы

- `public class Hello` — объявление класса (имя файла = имя класса)
- `public static void main(String[] args)` — точка входа
- `System.out.println()` — вывод в консоль

### Компиляция и запуск

```bash
javac Hello.java    # компиляция
java Hello          # запуск
```
LESSON,
        ],
        [
            'title' => '1.2 Переменные и типы данных',
            'slug' => 'java-1-2-peremennye',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'LESSON'
## Переменные и типы данных

### Объявление переменных

```java
int age = 25;
double salary = 5000.50;
char grade = 'A';
String name = "Java";
boolean isActive = true;
```

### Примитивные типы

| Тип | Размер | Диапазон | Пример |
|-----|--------|----------|--------|
| `byte` | 1 байт | -128..127 | `byte b = 100;` |
| `short` | 2 байта | -32768..32767 | `short s = 30000;` |
| `int` | 4 байта | ~2 млрд | `int i = 42;` |
| `long` | 8 байт | ~9 квинтиллион | `long l = 100000L;` |
| `float` | 4 байта | 7 знаков | `float f = 3.14f;` |
| `double` | 8 байт | 15 знаков | `double d = 3.14159;` |
| `char` | 2 байта | Unicode | `char c = 'A';` |
| `boolean` | 1 бит | true/false | `boolean b = true;` |

### Строки

```java
String name = "Hello";
String empty = "";
String withSpace = "Hello World";
```

> Строки в Java — объекты, не примитивы. Они неизменяемы (immutable).

### Константы

```java
final double PI = 3.14159;
final String APP_NAME = "MyApp";
```

### Вывод

```java
System.out.println("Hello");      // с переносом
System.out.print("Hello");        // без переноса
System.out.println(42);           // число
System.out.println(3.14);         // дробь
```
LESSON,
        ],
        [
            'title' => '1.3 Операторы',
            'slug' => 'java-1-3-operatory',
            'type' => 'text',
            'sort_order' => 2,
            'content' => <<<'LESSON'
## Операторы

### Арифметические

```java
int a = 10, b = 3;
System.out.println(a + b);   // 13 — сложение
System.out.println(a - b);   // 7  — вычитание
System.out.println(a * b);   // 30 — умножение
System.out.println(a / b);   // 3  — целочисленное деление
System.out.println(a % b);   // 1  — остаток от деления
```

### Сравнения

```java
int x = 5;
System.out.println(x == 5);   // true  — равно
System.out.println(x != 3);   // true  — не равно
System.out.println(x > 3);    // true  — больше
System.out.println(x < 10);   // true  — меньше
System.out.println(x >= 5);   // true  — больше или равно
System.out.println(x <= 4);   // false — меньше или равно
```

### Логические

```java
boolean a = true, b = false;
System.out.println(a && b);   // false — И
System.out.println(a || b);   // true  — ИЛИ
System.out.println(!a);       // false — НЕ
```

### Присваивание

```java
int x = 10;
x += 5;   // x = x + 5  = 15
x -= 3;   // x = x - 3  = 12
x *= 2;   // x = x * 2  = 24
x /= 4;   // x = x / 4  = 6
x %= 4;   // x = x % 4  = 2
```

### Инкремент и декремент

```java
int i = 5;
i++;   // i = 6 (постинкремент)
++i;   // i = 7 (преинкремент)
i--;   // i = 6 (постдекремент)
--i;   // i = 5 (предекремент)
```
LESSON,
        ],

        // ===================== MODULE 2: УПРАВЛЕНИЕ ПОТОКОМ =====================
        [
            'title' => '2.1 Условные операторы',
            'slug' => 'java-2-1-usloviya',
            'type' => 'text',
            'sort_order' => 3,
            'content' => <<<'LESSON'
## Условные операторы

### if / else if / else

```java
int age = 20;

if (age < 18) {
    System.out.println("Несовершеннолетний");
} else if (age < 65) {
    System.out.println("Взрослый");
} else {
    System.out.println("Пенсионер");
}
```

### Тернарный оператор

```java
int age = 20;
String status = (age >= 18) ? "Взрослый" : "Несовершеннолетний";
```

### switch

```java
String day = "MONDAY";

switch (day) {
    case "MONDAY":
    case "TUESDAY":
    case "WEDNESDAY":
    case "THURSDAY":
    case "FRIDAY":
        System.out.println("Рабочий день");
        break;
    case "SATURDAY":
    case "SUNDAY":
        System.out.println("Выходной");
        break;
    default:
        System.out.println("Неизвестный день");
}
```

### Switch-выражение (Java 14+)

```java
String day = "MONDAY";
String type = switch (day) {
    case "MONDAY", "TUESDAY", "WEDNESDAY", "THURSDAY", "FRIDAY" -> "Рабочий";
    case "SATURDAY", "SUNDAY" -> "Выходной";
    default -> "Неизвестно";
};
```
LESSON,
        ],
        [
            'title' => '2.2 Циклы',
            'slug' => 'java-2-2-cikly',
            'type' => 'text',
            'sort_order' => 4,
            'content' => <<<'LESSON'
## Циклы

### for

```java
for (int i = 0; i < 10; i++) {
    System.out.println(i);
}
```

### for-each

```java
int[] numbers = {1, 2, 3, 4, 5};
for (int num : numbers) {
    System.out.println(num);
}
```

### while

```java
int i = 0;
while (i < 10) {
    System.out.println(i);
    i++;
}
```

### do-while

```java
int i = 0;
do {
    System.out.println(i);
    i++;
} while (i < 10);
```

### break и continue

```java
// break — выход из цикла
for (int i = 0; i < 100; i++) {
    if (i == 5) break;
    System.out.println(i);
}

// continue — пропуск итерации
for (int i = 0; i < 10; i++) {
    if (i % 2 == 0) continue;
    System.out.println(i); // только нечётные
}
```

### Вложенные циклы

```java
for (int i = 1; i <= 5; i++) {
    for (int j = 1; j <= 5; j++) {
        System.out.print(i * j + "\t");
    }
    System.out.println();
}
```
LESSON,
        ],

        // ===================== MODULE 3: МЕТОДЫ =====================
        [
            'title' => '3.1 Создание методов',
            'slug' => 'java-3-1-metody',
            'type' => 'text',
            'sort_order' => 5,
            'content' => <<<'LESSON'
## Создание методов

### Структура метода

```java
модификатор тип_возврата имя(параметры) {
    // тело
    return значение;
}
```

### Примеры

```java
// Метод без параметров, без возврата
public void sayHello() {
    System.out.println("Hello!");
}

// Метод с параметрами
public int add(int a, int b) {
    return a + b;
}

// Метод с несколькими параметрами
public String greet(String name, int age) {
    return name + ", тебе " + age + " лет";
}
```

### Перегрузка методов (Overloading)

```java
public int add(int a, int b) {
    return a + b;
}

public double add(double a, double b) {
    return a + b;
}

public String add(String a, String b) {
    return a + b;
}
```

### Модификаторы доступа

| Модификатор | Класс | Пакет | Подкласс | Весь мир |
|-------------|-------|-------|----------|----------|
| `public` | ✅ | ✅ | ✅ | ✅ |
| `protected` | ✅ | ✅ | ✅ | ❌ |
| `private` | ✅ | ❌ | ❌ | ❌ |
| без модификатора | ✅ | ✅ | ❌ | ❌ |

### Статические методы

```java
public class MathUtils {
    public static int square(int x) {
        return x * x;
    }
}

// Вызов:
int result = MathUtils.square(5);
```
LESSON,
        ],
        [
            'title' => '3.2 Рекурсия',
            'slug' => 'java-3-2-rekursiya',
            'type' => 'text',
            'sort_order' => 6,
            'content' => <<<'LESSON'
## Рекурсия

### Что такое рекурсия

Рекурсия — это когда метод вызывает сам себя. Каждая рекурсия должна иметь:
1. **Базовый случай** (base case) — условие остановки
2. **Рекурсивный случай** — уменьшение задачи

### Факториал

```java
public static long factorial(int n) {
    if (n <= 1) return 1;       // базовый случай
    return n * factorial(n - 1); // рекурсивный вызов
}
// factorial(5) = 5 * 4 * 3 * 2 * 1 = 120
```

### Числа Фибоначчи

```java
public static int fibonacci(int n) {
    if (n <= 0) return 0;
    if (n == 1) return 1;
    return fibonacci(n - 1) + fibonacci(n - 2);
}
// 0, 1, 1, 2, 3, 5, 8, 13, 21...
```

### Сумма массива

```java
public static int sum(int[] arr, int index) {
    if (index >= arr.length) return 0;
    return arr[index] + sum(arr, index + 1);
}
```

### Когда использовать

- Обход деревьев
- Разделение задач (divide and conquer)
- Когда рекурсивное решение проще итаративного

### Когда НЕ использовать

- Когда есть риск StackOverflowError
- Когда итеративное решение эффективнее
LESSON,
        ],

        // ===================== MODULE 4: ООП =====================
        [
            'title' => '4.1 Классы и объекты',
            'slug' => 'java-4-1-klassy',
            'type' => 'text',
            'sort_order' => 7,
            'content' => <<<'LESSON'
## Классы и объекты

### Что такое класс

Класс — это чертёж (шаблон) для создания объектов. Он определяет поля (данные) и методы (поведение).

```java
public class Car {
    // Поля (состояние)
    String brand;
    String color;
    int speed;

    // Конструктор
    public Car(String brand, String color) {
        this.brand = brand;
        this.color = color;
        this.speed = 0;
    }

    // Методы (поведение)
    public void accelerate(int amount) {
        speed += amount;
    }

    public void brake() {
        speed = 0;
    }

    public String getInfo() {
        return brand + " " + color + " | " + speed + " km/h";
    }
}
```

### Создание объекта

```java
Car car1 = new Car("Toyota", "Red");
Car car2 = new Car("BMW", "Black");

car1.accelerate(60);
System.out.println(car1.getInfo()); // Toyota Red | 60 km/h
```

### this关键字

`this` ссылается на текущий объект:

```java
public class Person {
    String name;

    public Person(String name) {
        this.name = name;  // this.name — поле, name — параметр
    }
}
```

### Геттеры и сеттеры

```java
public class User {
    private String name;
    private int age;

    public String getName() { return name; }
    public void setName(String name) { this.name = name; }

    public int getAge() { return age; }
    public void setAge(int age) {
        if (age >= 0) this.age = age;
    }
}
```
LESSON,
        ],
        [
            'title' => '4.2 Наследование',
            'slug' => 'java-4-2-nasledovanie',
            'type' => 'text',
            'sort_order' => 8,
            'content' => <<<'LESSON'
## Наследование

### Базовый синтаксис

```java
// Родительский класс
public class Animal {
    String name;

    public Animal(String name) {
        this.name = name;
    }

    public void speak() {
        System.out.println(name + " издаёт звук");
    }
}

// Дочерний класс
public class Dog extends Animal {
    String breed;

    public Dog(String name, String breed) {
        super(name);  // вызов конструктора родителя
        this.breed = breed;
    }

    @Override
    public void speak() {
        System.out.println(name + " лает: Гав!");
    }
}
```

### Использование

```java
Dog dog = new Dog("Шарик", "Доберман");
dog.speak(); // Шарик лает: Гав!
```

### Полиморфизм

```java
Animal a1 = new Animal("Животное");
Animal a2 = new Dog("Шарик", "Доберман");

a1.speak(); // Животное издаёт звук
a2.speak(); // Шарик лает: Гав!  (вызывается метод Dog!)
```

### instanceof

```java
if (a2 instanceof Dog) {
    Dog d = (Dog) a2;  // безопасное приведение типа
    System.out.println(d.breed);
}
```

### Цепочка наследования

```java
class Vehicle { ... }
class Car extends Vehicle { ... }
class ElectricCar extends Car { ... }
```

> В Java множественное наследование классов запрещено. Один класс может наследовать только один класс.
LESSON,
        ],
        [
            'title' => '4.3 Полиморфизм и переопределение',
            'slug' => 'java-4-3-polimorfizm',
            'type' => 'text',
            'sort_order' => 9,
            'content' => <<<'LESSON'
## Полиморфизм

### Что такое полиморфизм

Полиморфизм — способность объектов принимать разные формы. Один и тот же метод может вести себя по-разному для разных классов.

### Переопределение методов (@Override)

```java
class Shape {
    double getArea() { return 0; }
}

class Circle extends Shape {
    double radius;
    Circle(double r) { this.radius = r; }

    @Override
    double getArea() { return Math.PI * radius * radius; }
}

class Rectangle extends Shape {
    double width, height;
    Rectangle(double w, double h) { width = w; height = h; }

    @Override
    double getArea() { return width * height; }
}
```

### Полиморфный вызов

```java
Shape s1 = new Circle(5);
Shape s2 = new Rectangle(4, 6);

System.out.println(s1.getArea()); // 78.54
System.out.println(s2.getArea()); // 24.0
```

### Абстрактные классы

```java
abstract class Shape {
    abstract double getArea();  // без реализации

    void display() {
        System.out.println("Площадь: " + getArea());
    }
}
```

> Абстрактный класс нельзя создать напрямую. Только через наследование.

### Интерфейсы

```java
interface Drawable {
    void draw();  // метод без реализации
}

interface Resizable {
    void resize(double factor);
}

class Circle extends Shape implements Drawable, Resizable {
    @Override
    public void draw() { /* рисуем круг */ }

    @Override
    public void resize(double factor) { radius *= factor; }
}
```

> Интерфейс позволяет реализовать множественное наследование поведения.
LESSON,
        ],
        [
            'title' => '4.4 Инкапсуляция',
            'slug' => 'java-4-4-inkapsulyaciya',
            'type' => 'text',
            'sort_order' => 10,
            'content' => <<<'LESSON'
## Инкапсуляция

### Принцип

Инкапсуляция — сокрытие внутренней реализации и предоставление доступа через публичные методы.

### Пример

```java
public class BankAccount {
    private String owner;
    private double balance;

    public BankAccount(String owner, double initialBalance) {
        this.owner = owner;
        this.balance = initialBalance;
    }

    public double getBalance() {
        return balance;
    }

    public void deposit(double amount) {
        if (amount > 0) {
            balance += amount;
        }
    }

    public void withdraw(double amount) {
        if (amount > 0 && amount <= balance) {
            balance -= amount;
        }
    }
}
```

### Зачем

- **Защита данных** — нельзя изменить баланс напрямую
- **Валидация** — проверка в одном месте
- **Гибкость** — можно менять реализацию без влияния на клиентский код

### Record (Java 16+)

Для неизменяемых классов-данных:

```java
public record Point(int x, int y) {}

// Автоматически создаёт:
// - конструктор Point(int x, int y)
// - геттеры x() и y()
// - equals(), hashCode(), toString()
```

```java
Point p = new Point(3, 4);
System.out.println(p.x());  // 3
System.out.println(p.y());  // 4
```
LESSON,
        ],

        // ===================== MODULE 5: КОЛЛЕКЦИИ =====================
        [
            'title' => '5.1 Массивы и ArrayList',
            'slug' => 'java-5-1-massivy',
            'type' => 'text',
            'sort_order' => 11,
            'content' => <<<'LESSON'
## Массивы и ArrayList

### Массивы

```java
// Создание
int[] numbers = new int[5];        // 5 элементов, все 0
int[] nums = {1, 2, 3, 4, 5};     // инициализация

// Доступ
System.out.println(nums[0]);       // 1
nums[2] = 10;                      // изменение

// Длина
System.out.println(nums.length);   // 5

// Обход
for (int i = 0; i < nums.length; i++) {
    System.out.println(nums[i]);
}
```

### Многомерные массивы

```java
int[][] matrix = {
    {1, 2, 3},
    {4, 5, 6},
    {7, 8, 9}
};

System.out.println(matrix[1][2]); // 6
```

### ArrayList

Массив с динамическим размером:

```java
import java.util.ArrayList;

ArrayList<String> list = new ArrayList<>();

list.add("Java");         // добавить
list.add("Python");
list.add(0, "C++");      // вставить по индексу
list.remove("Python");   // удалить по значению
list.remove(0);          // удалить по индексу

String first = list.get(0);    // получить
list.set(0, "Kotlin");         // заменить
int size = list.size();        // размер

// Обход
for (String item : list) {
    System.out.println(item);
}
```

### Сравнение

| Массив | ArrayList |
|--------|-----------|
| Фиксированный размер | Динамический |
| Быстрый доступ по индексу | Медленнее вставка/удаление |
| Нет встроенных методов | Много методов (add, remove, contains) |
| `arr.length` | `list.size()` |
LESSON,
        ],
        [
            'title' => '5.2 HashMap и HashSet',
            'slug' => 'java-5-2-map-set',
            'type' => 'text',
            'sort_order' => 12,
            'content' => <<<'LESSON'
## HashMap и HashSet

### HashMap

Ключ-значение:

```java
import java.util.HashMap;

HashMap<String, Integer> scores = new HashMap<>();

scores.put("Alice", 95);     // добавить
scores.put("Bob", 87);
scores.put("Charlie", 92);

int aliceScore = scores.get("Alice");    // 95
boolean hasBob = scores.containsKey("Bob"); // true
int size = scores.size();                // 3

scores.remove("Charlie");                // удалить

// Обход
for (String key : scores.keySet()) {
    System.out.println(key + ": " + scores.get(key));
}

// Обход пар
for (var entry : scores.entrySet()) {
    System.out.println(entry.getKey() + " = " + entry.getValue());
}
```

### HashSet

Уникальные элементы, без порядка:

```java
import java.util.HashSet;

HashSet<String> set = new HashSet<>();

set.add("Java");
set.add("Python");
set.add("Java");     // дубликат игнорируется

System.out.println(set.size());          // 2
System.out.println(set.contains("Java")); // true

set.remove("Python");
```

### TreeSet

Отсортированный Set:

```java
import java.util.TreeSet;

TreeSet<Integer> sorted = new TreeSet<>();
sorted.add(5);
sorted.add(1);
sorted.add(3);

System.out.println(sorted); // [1, 3, 5] — автоматическая сортировка
```

### Когда что использовать

| Коллекция | Когда |
|-----------|-------|
| `ArrayList` | Индексированный список |
| `LinkedList` | Частые вставки/удаления |
| `HashMap` | Быстрый поиск по ключу |
| `HashSet` | Уникальные элементы |
| `TreeSet` | Отсортированные уникальные |
LESSON,
        ],

        // ===================== MODULE 6: ИСКЛЮЧЕНИЯ =====================
        [
            'title' => '6.1 Обработка исключений',
            'slug' => 'java-6-1-isklyucheniya',
            'type' => 'text',
            'sort_order' => 13,
            'content' => <<<'LESSON'
## Обработка исключений

### Что такое исключение

Исключение (Exception) — ошибка во время выполнения программы. Java имеет иерархию исключений:

```
Throwable
├── Error (серьёзные системные ошибки)
└── Exception
    ├── IOException (проверяемые)
    ├── SQLException
    └── RuntimeException (непроверяемые)
        ├── NullPointerException
        ├── ArrayIndexOutOfBoundsException
        ├── ArithmeticException
        └── ClassCastException
```

### try-catch

```java
try {
    int result = 10 / 0;
} catch (ArithmeticException e) {
    System.out.println("Ошибка: " + e.getMessage());
}
```

### Множественные catch

```java
try {
    String s = null;
    s.length();
} catch (NullPointerException e) {
    System.out.println("NPE");
} catch (Exception e) {
    System.out.println("Другая ошибка");
}
```

### try-catch-finally

```java
try {
    int result = 10 / 0;
} catch (ArithmeticException e) {
    System.out.println("Ошибка");
} finally {
    System.out.println("Всегда выполняется");
}
```

### throw и throws

```java
// throws — декларация
public int divide(int a, int b) throws ArithmeticException {
    if (b == 0) throw new ArithmeticException("Деление на ноль");
    return a / b;
}

// throw — генерация
throw new IllegalArgumentException("Неверный аргумент");
```

### Пользовательские исключения

```java
public class InsufficientFundsException extends Exception {
    public InsufficientFundsException(String message) {
        super(message);
    }
}

// Использование
if (balance < amount) {
    throw new InsufficientFundsException("Недостаточно средств");
}
```
LESSON,
        ],

        // ===================== MODULE 7: ДЖЕНИРИКИ =====================
        [
            'title' => '7.1 Дженерики',
            'slug' => 'java-7-1-generics',
            'type' => 'text',
            'sort_order' => 14,
            'content' => <<<'LESSON'
## Дженерики

### Зачем нужны

Дженерики позволяют создавать классы и методы, работающие с любым типом, сохраняя типобезопасность.

### Класс-дженерик

```java
public class Box<T> {
    private T content;

    public void put(T item) { content = item; }
    public T get() { return content; }
}

// Использование
Box<String> stringBox = new Box<>();
stringBox.put("Hello");
String s = stringBox.get();  // безопасно

Box<Integer> intBox = new Box<>();
intBox.put(42);
int n = intBox.get();
```

### Ограничения типов

```java
// T должен быть числом или его наследником
public class NumberBox<T extends Number> {
    private T number;

    public double doubleValue() {
        return number.doubleValue();
    }
}

NumberBox<Integer> box1 = new NumberBox<>();  // ✅
NumberBox<String> box2 = new NumberBox<>();   // ❌ ошибка компиляции
```

### Метод-дженерик

```java
public static <T> void printArray(T[] arr) {
    for (T item : arr) {
        System.out.println(item);
    }
}

Integer[] nums = {1, 2, 3};
String[] names = {"A", "B", "C"};
printArray(nums);   // ✅
printArray(names);  // ✅
```

### Wildcards

```java
// ? extends Number — верхняя граница (read-only)
public static double sum(List<? extends Number> list) {
    double total = 0;
    for (Number n : list) total += n.doubleValue();
    return total;
}

// ? super Integer — нижняя граница (write-only)
public static void addNumbers(List<? super Integer> list) {
    list.add(1);
    list.add(2);
}
```
LESSON,
        ],

        // ===================== MODULE 8: ЛЯМБДЫ И STREAMS =====================
        [
            'title' => '8.1 Лямбда-выражения',
            'slug' => 'java-8-1-lambda',
            'type' => 'text',
            'sort_order' => 15,
            'content' => <<<'LESSON'
## Лямбда-выражения

### Синтаксис

```java
// (параметры) -> тело

// Полная форма
(a, b) -> { return a + b; }

// Одно выражение
(a, b) -> a + b

// Один параметр
(x) -> x * x
x -> x * x

// Без параметров
() -> System.out.println("Hello")
```

### Функциональные интерфейсы

Интерфейс с одним抽象ным методом:

```java
@FunctionalInterface
interface Calculator {
    int calculate(int a, int b);
}

Calculator add = (a, b) -> a + b;
Calculator mul = (a, b) -> a * b;

System.out.println(add.calculate(2, 3)); // 5
System.out.println(mul.calculate(2, 3)); // 6
```

### Встроенные интерфейсы

```java
// Predicate<T> — принимает T, возвращает boolean
Predicate<String> isLong = s -> s.length() > 5;

// Function<T, R> — принимает T, возвращает R
Function<String, Integer> toLength = s -> s.length();

// Consumer<T> — принимает T, ничего не возвращает
Consumer<String> printer = s -> System.out.println(s);

// Supplier<T> — ничего не принимает, возвращает T
Supplier<Double> random = Math::random;

// UnaryOperator<T> — принимает T, возвращает T
UnaryOperator<String> toUpper = String::toUpperCase;
```

### Метод-ссылки

```java
// Статический метод
Function<String, Integer> len = String::length;

// Метод экземпляра
String str = "hello";
Supplier<Integer> len2 = str::length;

// Конструктор
Supplier<ArrayList<String>> listFactory = ArrayList::new;
```
LESSON,
        ],
        [
            'title' => '8.2 Streams API',
            'slug' => 'java-8-2-streams',
            'type' => 'text',
            'sort_order' => 16,
            'content' => <<<'LESSON'
## Streams API

### Что такое Stream

Stream — последовательность элементов, поддерживает функциональные операции.

### Создание

```java
List<Integer> numbers = List.of(1, 2, 3, 4, 5);

Stream<Integer> stream = numbers.stream();
Stream<Integer> filtered = numbers.stream().filter(n -> n > 2);
```

### Основные операции

```java
List<String> names = List.of("Alice", "Bob", "Charlie", "David");

// filter — фильтрация
names.stream()
    .filter(name -> name.length() > 3)
    .forEach(System.out::println); // Alice, Charlie, David

// map — преобразование
names.stream()
    .map(String::toUpperCase)
    .forEach(System.out::println); // ALICE, BOB, CHARLIE, DAVID

// sorted — сортировка
names.stream()
    .sorted()
    .forEach(System.out::println); // Alice, Bob, Charlie, David

// reduce — агрегация
int sum = numbers.stream()
    .reduce(0, Integer::sum); // 15

// collect — сбор в коллекцию
List<String> upper = names.stream()
    .map(String::toUpperCase)
    .collect(Collectors.toList());

// count
long count = names.stream()
    .filter(n -> n.startsWith("A"))
    .count(); // 1

// anyMatch / allMatch / noneMatch
boolean hasLong = names.stream().anyMatch(n -> n.length() > 5); // true
```

### Цепочки операций

```java
List<String> result = names.stream()
    .filter(name -> name.length() > 3)
    .map(String::toUpperCase)
    .sorted()
    .collect(Collectors.toList());
// [ALICE, CHARLIE, DAVID]
```

### Параллельные потоки

```java
long count = numbers.parallelStream()
    .filter(n -> n > 2)
    .count();
```
LESSON,
        ],

        // ===================== MODULE 9: ФАЙЛЫ =====================
        [
            'title' => '9.1 Работа с файлами',
            'slug' => 'java-9-1-fajly',
            'type' => 'text',
            'sort_order' => 17,
            'content' => <<<'LESSON'
## Работа с файлами

### Класс File

```java
import java.io.File;

File file = new File("data.txt");

boolean exists = file.exists();
boolean isDir = file.isDirectory();
long size = file.length();
boolean deleted = file.delete();
boolean created = file.createNewFile();
```

### Чтение файла (Files)

```java
import java.nio.file.Files;
import java.nio.file.Path;
import java.util.List;

// Весь файл в строку
String content = Files.readString(Path.of("data.txt"));

// В список строк
List<String> lines = Files.readAllLines(Path.of("data.txt"));
for (String line : lines) {
    System.out.println(line);
}
```

### Запись в файл

```java
import java.nio.file.Files;
import java.nio.file.Path;

// Записать строку
Files.writeString(Path.of("output.txt"), "Hello, World!");

// Дозапись
Files.writeString(Path.of("output.txt"), "New line\n",
    java.nio.file.StandardOpenOption.APPEND);
```

### BufferedReader (эффективно для больших файлов)

```java
import java.io.BufferedReader;
import java.io.FileReader;
import java.io.IOException;

try (BufferedReader reader = new BufferedReader(new FileReader("data.txt"))) {
    String line;
    while ((line = reader.readLine()) != null) {
        System.out.println(line);
    }
}
```

### Try-with-resources

Автоматическое закрытие ресурсов:

```java
try (var reader = new BufferedReader(new FileReader("file.txt"))) {
    // ресурс автоматически закроется
}
```
LESSON,
        ],

        // ===================== MODULE 10: ПОТОКИ =====================
        [
            'title' => '10.1 Многопоточность',
            'slug' => 'java-10-1-potoki',
            'type' => 'text',
            'sort_order' => 18,
            'content' => <<<'LESSON'
## Многопоточность

### Создание потоков

```java
// Способ 1: наследование Thread
class MyThread extends Thread {
    @Override
    public void run() {
        System.out.println("Поток: " + getName());
    }
}

MyThread t = new MyThread();
t.start();

// Способ 2: реализация Runnable
Runnable task = () -> {
    System.out.println("Runnable: " + Thread.currentThread().getName());
};
new Thread(task).start();

// Способ 3: Thread.ofVirtual() (Java 21+)
Thread.startVirtualThread(() -> {
    System.out.println("Virtual thread");
});
```

### Синхронизация

```java
// synchronized метод
public synchronized void increment() {
    count++;
}

// synchronized блок
public void increment() {
    synchronized (this) {
        count++;
    }
}
```

### ExecutorService

```java
import java.util.concurrent.ExecutorService;
import java.util.concurrent.Executors;

ExecutorService executor = Executors.newFixedThreadPool(4);

for (int i = 0; i < 10; i++) {
    int taskNum = i;
    executor.submit(() -> {
        System.out.println("Task " + taskNum + " on " + Thread.currentThread().getName());
    });
}

executor.shutdown();
```

### CompletableFuture

```java
import java.util.concurrent.CompletableFuture;

CompletableFuture<String> future = CompletableFuture.supplyAsync(() -> {
    // тяжёлая работа
    return "Result";
});

future.thenAccept(result -> {
    System.out.println("Got: " + result);
});
```

### Когда использовать

- Параллельная обработка данных
- Неблокирующий ввод/вывод
- UI-поток + фоновая работа
LESSON,
        ],

        // ===================== MODULE 11: ПРАКТИКА =====================
        [
            'title' => '11.1 Паттерны проектирования',
            'slug' => 'java-11-1-patterns',
            'type' => 'text',
            'sort_order' => 19,
            'content' => <<<'LESSON'
## Паттерны проектирования

### Singleton

Один экземпляр класса:

```java
public class Database {
    private static Database instance;

    private Database() {}

    public static Database getInstance() {
        if (instance == null) {
            instance = new Database();
        }
        return instance;
    }
}
```

### Builder

Строитель для сложных объектов:

```java
public class User {
    private final String name;
    private final String email;
    private final int age;

    private User(Builder builder) {
        this.name = builder.name;
        this.email = builder.email;
        this.age = builder.age;
    }

    public static class Builder {
        private String name;
        private String email;
        private int age;

        public Builder name(String name) { this.name = name; return this; }
        public Builder email(String email) { this.email = email; return this; }
        public Builder age(int age) { this.age = age; return this; }
        public User build() { return new User(this); }
    }
}

// Использование
User user = new User.Builder()
    .name("Alice")
    .email("alice@example.com")
    .age(25)
    .build();
```

### Observer

Уведомление подписчиков:

```java
interface Observer {
    void update(String event);
}

class EventEmitter {
    private List<Observer> observers = new ArrayList<>();

    public void subscribe(Observer o) { observers.add(o); }
    public void emit(String event) {
        for (Observer o : observers) o.update(event);
    }
}
```

### Factory

Создание объектов без указания конкретного класса:

```java
interface Shape { double getArea(); }

class ShapeFactory {
    public static Shape create(String type, double... params) {
        return switch (type) {
            case "circle" -> new Circle(params[0]);
            case "rect" -> new Rectangle(params[0], params[1]);
            default -> throw new IllegalArgumentException(type);
        };
    }
}
```
LESSON,
        ],
        [
            'title' => '11.2 Финальный проект: консольное приложение',
            'slug' => 'java-11-2-proekt',
            'type' => 'text',
            'sort_order' => 20,
            'content' => <<<'LESSON'
## Финальный проект

### Консольное приложение "Список задач"

Создадим приложение, объединяющее всё изученное:

```java
import java.util.*;
import java.util.stream.*;

public class TodoApp {
    private static final List<Todo> todos = new ArrayList<>();
    private static final Scanner scanner = new Scanner(System.in);

    public static void main(String[] args) {
        while (true) {
            System.out.println("\n=== СПИСОК ЗАДАЧ ===");
            System.out.println("1. Добавить задачу");
            System.out.println("2. Показать все");
            System.out.println("3. Выполнено");
            System.out.println("4. Удалить");
            System.out.println("5. Поиск");
            System.out.println("0. Выход");
            System.out.print("Выбор: ");

            int choice = Integer.parseInt(scanner.nextLine());
            switch (choice) {
                case 1 -> addTodo();
                case 2 -> showTodos();
                case 3 -> completeTodo();
                case 4 -> deleteTodo();
                case 5 -> searchTodos();
                case 0 -> { System.out.println("Пока!"); return; }
            }
        }
    }

    private static void addTodo() {
        System.out.print("Задача: ");
        String title = scanner.nextLine();
        todos.add(new Todo(title));
        System.out.println("Добавлено!");
    }

    private static void showTodos() {
        if (todos.isEmpty()) {
            System.out.println("Список пуст");
            return;
        }
        IntStream.range(0, todos.size())
            .forEach(i -> System.out.println((i + 1) + ". " + todos.get(i)));
    }

    private static void completeTodo() {
        showTodos();
        System.out.print("Номер: ");
        int idx = Integer.parseInt(scanner.nextLine()) - 1;
        if (idx >= 0 && idx < todos.size()) {
            todos.get(idx).setCompleted(true);
            System.out.println("Выполнено!");
        }
    }

    private static void deleteTodo() {
        showTodos();
        System.out.print("Номер: ");
        int idx = Integer.parseInt(scanner.nextLine()) - 1;
        if (idx >= 0 && idx < todos.size()) {
            todos.remove(idx);
            System.out.println("Удалено!");
        }
    }

    private static void searchTodos() {
        System.out.print("Поиск: ");
        String query = scanner.nextLine().toLowerCase();
        todos.stream()
            .filter(t -> t.getTitle().toLowerCase().contains(query))
            .forEach(System.out::println);
    }
}

class Todo {
    private String title;
    private boolean completed;

    public Todo(String title) {
        this.title = title;
        this.completed = false;
    }

    public String getTitle() { return title; }
    public boolean isCompleted() { return completed; }
    public void setCompleted(boolean c) { this.completed = c; }

    @Override
    public String toString() {
        return (completed ? "[✓] " : "[ ] ") + title;
    }
}
```

### Что здесь применено

- ООП: классы Todo, методы
- Коллекции: ArrayList
- Циклы и switch
- Streams API: фильтрация и вывод
- Обработка ввода пользователя
LESSON,
        ],

        // ===================== QUIZZES =====================
        [
            'title' => 'Тест: Основы Java',
            'slug' => 'java-quiz-1',
            'type' => 'quiz',
            'sort_order' => 21,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест: Основы Java',
                'passing_score' => 70,
                'questions' => [
                    [
                        'question' => 'Какой метод является точкой входа в Java-программу?',
                        'type' => 'single',
                        'options' => ['start()', 'main()', 'init()', 'run()'],
                        'correct_answer' => [1],
                        'explanation' => 'public static void main(String[] args) — стандартная точка входа.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Какой тип данных используется для хранения дробных чисел с высокой точностью?',
                        'type' => 'single',
                        'options' => ['int', 'float', 'double', 'long'],
                        'correct_answer' => [2],
                        'explanation' => 'double — 8 байт, 15 знаков после запятой.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что выведет код: System.out.println(10 / 3);',
                        'type' => 'single',
                        'options' => ['3.33', '3', '3.0', 'Ошибка'],
                        'correct_answer' => [1],
                        'explanation' => 'Целочисленное деление: 10 / 3 = 3 (дробная часть отбрасывается).',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Какое ключевое слово используется для создания константы?',
                        'type' => 'single',
                        'options' => ['const', 'final', 'static', 'immutable'],
                        'correct_answer' => [1],
                        'explanation' => 'final — значение нельзя изменить после присваивания.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Какой оператор используется для сравнения значений?',
                        'type' => 'single',
                        'options' => ['=', '==', '===', 'equals'],
                        'correct_answer' => [1],
                        'explanation' => '== сравнивает примитивы. equals() сравнивает объекты.',
                        'xp' => 5,
                    ],
                ],
            ]),
        ],
        [
            'title' => 'Тест: ООП',
            'slug' => 'java-quiz-2',
            'type' => 'quiz',
            'sort_order' => 22,
            'content' => json_encode([
                'quiz_title' => 'Тест: ООП в Java',
                'passing_score' => 70,
                'questions' => [
                    [
                        'question' => 'Что такое инкапсуляция?',
                        'type' => 'single',
                        'options' => [
                            'Наследование классов',
                            'Сокрытие внутренней реализации',
                            'Создание интерфейсов',
                            'Обработка исключений',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'Инкапсуляция — сокрытие данных через private-поля и public-методы.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Какое ключевое слово вызывает конструктор родительского класса?',
                        'type' => 'single',
                        'options' => ['parent', 'super', 'base', 'extends'],
                        'correct_answer' => [1],
                        'explanation' => 'super() — вызов конструктора родителя.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Можно ли в Java наследовать несколько классов?',
                        'type' => 'single',
                        'options' => ['Да', 'Нет', 'Только с интерфейсами', 'Только abstract'],
                        'correct_answer' => [1],
                        'explanation' => 'Множественное наследование классов запрещено. Только один родитель.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что такое полиморфизм?',
                        'type' => 'single',
                        'options' => [
                            'Создание нескольких конструкторов',
                            'Объект принимает разные формы',
                            'Использование static методов',
                            'Работа с массивами',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'Полиморфизм — один метод ведёт себя по-разному для разных типов.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что делает аннотация @Override?',
                        'type' => 'single',
                        'options' => [
                            'Переопределяет метод',
                            'Указывает на переопределение метода родителя',
                            'Создаёт новый метод',
                            'Удаляет метод',
                        ],
                        'correct_answer' => [1],
                        'explanation' => '@Override — аннотация, указывающая что метод переопределяет метод родителя.',
                        'xp' => 5,
                    ],
                ],
            ]),
        ],
        [
            'title' => 'Тест: Коллекции и Streams',
            'slug' => 'java-quiz-3',
            'type' => 'quiz',
            'sort_order' => 23,
            'content' => json_encode([
                'quiz_title' => 'Тест: Коллекции и Streams',
                'passing_score' => 70,
                'questions' => [
                    [
                        'question' => 'Какая коллекция хранит пары ключ-значение?',
                        'type' => 'single',
                        'options' => ['ArrayList', 'HashSet', 'HashMap', 'LinkedList'],
                        'correct_answer' => [2],
                        'explanation' => 'HashMap хранит пары ключ-значение.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что делает метод stream().filter()?',
                        'type' => 'single',
                        'options' => [
                            'Сортирует элементы',
                            'Фильтрует элементы по условию',
                            'Преобразует элементы',
                            'Считает элементы',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'filter() оставляет только элементы, удовлетворяющие предикату.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Какой интерфейс принимает T и возвращает boolean?',
                        'type' => 'single',
                        'options' => ['Function', 'Consumer', 'Predicate', 'Supplier'],
                        'correct_answer' => [2],
                        'explanation' => 'Predicate<T> — принимает T, возвращает boolean.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Как создать неизменяемый список?',
                        'type' => 'single',
                        'options' => [
                            'new ArrayList()',
                            'List.of(1, 2, 3)',
                            'Collections.unmodifiableList()',
                            'Оба варианта B и C',
                        ],
                        'correct_answer' => [3],
                        'explanation' => 'List.of() (Java 9+) и Collections.unmodifiableList() создают неизменяемые списки.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что такое дженерик <T>?',
                        'type' => 'single',
                        'options' => [
                            'Тип переменной',
                            'Параметр типа для обобщённого программирования',
                            'Название метода',
                            'Модификатор доступа',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'Дженерик <T> — параметр типа, позволяющий работать с любым типом данных.',
                        'xp' => 5,
                    ],
                ],
            ]),
        ],
    ],
];
