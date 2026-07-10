<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 3,
        'title' => 'Linux System Administration: от новичка до сисадмина',
        'slug' => 'linux-system-administration',
        'description' => 'Полный курс по Linux. Команды, файловая система, пользователи, права, пакеты, сеть, systemd, скрипты, безопасность, мониторинг, Docker. 20 уроков.',
        'full_description' => <<<'COURSE_DATA'
## О курсе

Этот курс — ваш путь от нуля до уверенного Linux-администратора. Мы разберём все основы работы с Linux и дойдём до продвинутых тем.

### Что вы изучите

- Основные команды Linux
- Файловая система и навигация
- Пользователи и группы
- Права доступа (chmod, chown)
- Управление пакетами (apt, yum, pacman)
- Процессы и планировщик задач (cron)
- Сеть: IP, DNS, фаерволы (iptables, ufw)
- systemd: сервисы, таймеры
- Shell-скрипты (bash)
- Мониторинг и логи
- Безопасность сервера
- Docker: контейнеры и образы

### Для кого этот курс

- Начинающие системные администраторы
- DevOps-инженеры
- Backend-разработчики, которые хотят работать с серверами
- Все, кто хочет освоить Linux

### Технологический стек

| Технология | Описание |
|------------|----------|
| Linux (Ubuntu/Debian) | ОС |
| Bash | Shell-скрипты |
| systemd | Управление сервисами |
| Docker | Контейнеризация |
| iptables/ufw | Фаерволы |
| cron/at | Планировщик задач |
COURSE_DATA,
        'level' => 'beginner',
        'language' => 'ru',
        'price' => 59.99,
        'subscription_required' => false,
        'duration' => 7200,
        'lessons_count' => 20,
        'rating' => 4.9,
        'students_count' => 2156,
        'reviews_count' => 278,
        'featured' => true,
        'featured_image' => '/curses/linux.jpg',
        'status' => 'published',
        'published_at' => 'now',
        'requirements' => json_encode([
            'Компьютер с доступом к Linux (виртуальная машина или WSL)',
            'Терминал (bash)',
            'Желание учиться',
        ], JSON_UNESCAPED_UNICODE),
        'what_you_will_learn' => json_encode([
            'Основные команды Linux',
            'Навигация по файловой системе',
            'Управление пользователями и правами',
            'Установка и настройка пакетов',
            'Настройка сети и фаервола',
            'Управление сервисами через systemd',
            'Написание shell-скриптов',
            'Мониторинг системы и логов',
            'Безопасность Linux-сервера',
            'Основы Docker',
        ], JSON_UNESCAPED_UNICODE),
        'target_audience' => json_encode([
            'Начинающие сисадмины',
            'DevOps-инженеры',
            'Разработчики, работающие с серверами',
        ], JSON_UNESCAPED_UNICODE),
        'technologies' => ['linux'],
    ],

    'lessons' => [
        // ===================== MODULE 1: ОСНОВЫ =====================
        [
            'title' => '1.1 Введение в Linux',
            'slug' => 'linux-1-1-vvedenie',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'LESSON'
## Введение в Linux

### Что такое Linux

Linux — семейство открытых операционных систем на базе ядра, созданного Линусом Торвальдсом в 1991 году.

### Почему Linux

- **Бесплатный** — можно использовать без лицензий
- **Безопасный** — меньше вирусов, мощная модель прав
- **Стабильный** — работает годами без перезагрузки
- **Гибкий** — от встраиваемых систем до суперкомпьютеров
- **Востребованный** — 96% серверов мира

### Дистрибутивы

| Дистрибутив | Пакетный менеджер | Для кого |
|-------------|-------------------|----------|
| Ubuntu | apt | Новички |
| Debian | apt | Серверы |
| CentOS/RHEL | yum/dnf | Enterprise |
| Arch | pacman | Продвинутые |
| Fedora | dnf | Разработчики |

### Установка

```bash
# Виртуальная машина (VirtualBox/VMware)
# WSL на Windows
# Dual-boot
# Облачный сервер (AWS, DigitalOcean)
```

### Первые команды

```bash
whoami          # имя текущего пользователя
hostname        # имя компьютера
date            # текущая дата и время
uptime          # время работы системы
uname -a        # информация о системе
pwd             # текущая директория
ls              # список файлов
clear           # очистить экран
```

### Структура файловой системы

```
/               # корневая директория
├── bin         # основные команды
├── boot        # загрузчик
├── dev         # устройства
├── etc         # конфигурация
├── home        # домашние директории пользователей
├── lib         # библиотеки
├── media       # смонтированные устройства
├── mnt         # точки монтирования
├── opt         # дополнительное ПО
├── proc        # информация о процессах
├── root        # домашняя директория root
├── sbin        # системные команды
├── tmp         # временные файлы
├── usr         # пользовательские программы
├── var         # переменные данные (логи, кэш)
└── srv         # данные сервисов
```
### 🏠 Домашнее задание

1. **Установите Linux** — установите Ubuntu в VirtualBox или включите WSL на Windows
2. **Терминал** — выполните команды whoami, hostname, date, uptime, uname -a, pwd
3. **Структура ФС** — с помощью ls перечислите содержимое корня (/) и изучите основные директории
4. **История** — запишите 5 ключевых фактов о Linux, которые вы узнали

📤 **Формат сдачи**: Скриншот терминала с выполненными командами.

LESSON,
        ],
        [
            'title' => '1.2 Навигация и файлы',
            'slug' => 'linux-1-2-fajly',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'LESSON'
## Навигация и файлы

### Навигация

```bash
pwd                 # текущая директория
cd /etc             # перейти в /etc
cd ..               # перейти на уровень выше
cd ~                # перейти в домашнюю директорию
cd -                # вернуться в предыдущую директорию
```

### Просмотр файлов

```bash
ls                  # список файлов
ls -l               # подробный список
ls -la              # подробный + скрытые файлы
ls -lh              # подробный с размерами
ls -ltr             # сортировка по дате (новые внизу)
tree                # дерево файлов (tree)
```

### Создание и удаление

```bash
touch file.txt      # создать пустой файл
mkdir dir           # создать директорию
mkdir -p a/b/c      # создать вложенную
rm file.txt         # удалить файл
rm -rf dir          # удалить директорию рекурсивно
rmdir empty_dir     # удалить пустую директорию
```

### Копирование и перемещение

```bash
cp file.txt copy.txt            # копировать
cp -r dir1/ dir2/               # копировать директорию
mv file.txt new_name.txt        # переименовать/переместить
mv file.txt /tmp/               # переместить
```

### Просмотр содержимого

```bash
cat file.txt        # вывести весь файл
less file.txt       # построчный просмотр (q — выход)
head -n 10 file.txt # первые 10 строк
tail -n 10 file.txt # последние 10 строк
tail -f log.txt     # следить за файлом в реальном времени
```

### Поиск

```bash
find / -name "*.log"             # найти файлы по имени
find / -type f -size +100M       # найти файлы больше 100MB
find / -mtime -7                 # изменённые за 7 дней
locate file.txt                  # быстрый поиск (updatedb)
which python                     # путь к команде
```

### Ссылки

```bash
ln -s /path/to/file link_name    # символическая ссылка
ln /path/to/file hard_link       # жёсткая ссылка
```
### 🏠 Домашнее задание

1. **Навигация** — попрактикуйтесь с cd, pwd, ls -la, ls -lh, tree
2. **Создание** — создайте 3 файла через touch и 2 директории через mkdir -p
3. **Копирование и перемещение** — скопируйте файл, переместите его, переименуйте
4. **Поиск** — найдите все .log файлы в /var/log через find

📤 **Формат сдачи**: Скриншот выполнения команд с выводом.

LESSON,
        ],
        [
            'title' => '1.3 Права доступа',
            'slug' => 'linux-1-3-prava',
            'type' => 'text',
            'sort_order' => 2,
            'content' => <<<'LESSON'
## Права доступа

### Структура прав

```bash
ls -la
-rwxr-xr-- 1 user group 4096 Jan 1 00:00 file.txt
│││ │││ │││
│││ │││ └── Other: r-- (чтение)
│││ └────── Group: r-x (чтение, выполнение)
│└───────── Owner: rwx (чтение, запись, выполнение)
└────────── Type: - (файл), d (директория), l (ссылка)
```

### Изменение прав (chmod)

```bash
# Цифровой способ
chmod 755 script.sh      # rwxr-xr-x
chmod 644 file.txt       # rw-r--r--
chmod 700 private.sh     # rwx------
chmod 600 secret.key     # rw-------

# Символьный способ
chmod u+x script.sh      # добавить выполнение владельцу
chmod g+w file.txt       # добавить запись группе
chmod o-r file.txt       # убрать чтение для всех
chmod a+x script.sh      # добавить выполнение всем
```

### Таблица прав

| Цифра | Права | Символ |
|-------|-------|--------|
| 0 | --- | Нет прав |
| 1 | --x | Выполнение |
| 2 | -w- | Запись |
| 3 | -wx | Запись + Выполнение |
| 4 | r-- | Чтение |
| 5 | r-x | Чтение + Выполнение |
| 6 | rw- | Чтение + Запись |
| 7 | rwx | Все права |

### Изменение владельца (chown)

```bash
chown user file.txt              # изменить владельца
chown user:group file.txt        # владелец и группа
chown -R user:group /var/www     # рекурсивно
```

### Изменение группы (chgrp)

```bash
chgrp group file.txt             # изменить группу
chgrp -R group /var/www          # рекурсивно
```

###特殊权限

```bash
chmod u+s script.sh     # SUID — выполнение от имени владельца
chmod g+s dir/          # SGID — наследование группы
chmod +t /tmp/          # Sticky bit — только владелец удаляет
```
### 🏠 Домашнее задание

1. **Создайте скрипт** — создайте файл script.sh, дайте ему права на выполнение (chmod +x)
2. **Права** — установите разные права 755, 644, 700 на разные файлы
3. **Владелец** — создайте нового пользователя и файл, измените владельца через chown
4. **SUID** — найдите все SUID-файлы в системе через find / -perm -4000

📤 **Формат сдачи**: Скриншот с демонстрацией разных прав доступа.

LESSON,
        ],

        // ===================== MODULE 2: ПОЛЬЗОВАТЕЛИ =====================
        [
            'title' => '2.1 Управление пользователями',
            'slug' => 'linux-2-1-polzovateli',
            'type' => 'text',
            'sort_order' => 3,
            'content' => <<<'LESSON'
## Управление пользователями

### Создание пользователя

```bash
useradd -m -s /bin/bash username     # создать пользователя
passwd username                       # задать пароль
useradd -m -G sudo username          # создать с правами sudo
```

### Удаление пользователя

```bash
userdel username                      # удалить пользователя
userdel -r username                   # удалить с домашней директорией
```

### Изменение пользователя

```bash
usermod -aG sudo username            # добавить в группу sudo
usermod -s /bin/zsh username          # изменить shell
usermod -l new_name old_name          # переименовать
usermod -d /new/home username         # изменить домашнюю директорию
```

### Группы

```bash
groupadd developers                  # создать группу
groupdel developers                  # удалить группу
usermod -aG developers username      # добавить в группу
groups username                      # группы пользователя
```

### Файлы конфигурации

```bash
/etc/passwd          # информация о пользователях
/etc/shadow          # пароли (зашифрованы)
/etc/group           # группы
/etc/sudoers         # настройки sudo
```

### Просмотр информации

```bash
id username          # UID, GID, группы
who                  # кто залогинен
w                    # кто и что делает
last                 # история входов
```

### Переключение пользователей

```bash
su - username        # переключиться
sudo command         # выполнить от root
sudo -i              # стать root
exit                 # выйти
```
### 🏠 Домашнее задание

1. **Создание пользователя** — создайте нового пользователя с домашней директорией
2. **Группы** — создайте группу developers и добавьте пользователя в неё
3. **Проверка** — используйте id, who, w, last для просмотра информации
4. **sudo** — добавьте пользователя в группу sudo и проверьте права

📤 **Формат сдачи**: Скриншот создания пользователя и проверки.

LESSON,
        ],
        [
            'title' => '2.2 Пакетные менеджеры',
            'slug' => 'linux-2-2-pakety',
            'type' => 'text',
            'sort_order' => 4,
            'content' => <<<'LESSON'
## Пакетные менеджеры

### APT (Ubuntu/Debian)

```bash
apt update                           # обновить список пакетов
apt upgrade                          # обновить все пакеты
apt install nginx                    # установить
apt remove nginx                     # удалить
apt purge nginx                      # удалить с конфигами
apt autoremove                       # удалить ненужные зависимости
apt search nginx                     # поиск
apt show nginx                       # информация о пакете
apt list --installed                 # установленные пакеты
```

### DNF/YUM (CentOS/Fedora/RHEL)

```bash
dnf update                           # обновить
dnf install nginx                    # установить
dnf remove nginx                     # удалить
dnf search nginx                     # поиск
dnf info nginx                       # информация
dnf list installed                   # установленные
```

### Pacman (Arch)

```bash
pacman -Syu                           # обновить систему
pacman -S nginx                       # установить
pacman -R nginx                       # удалить
pacman -Rns nginx                     # удалить с зависимостями
pacman -Ss nginx                      # поиск
pacman -Qi nginx                      # информация
```

### Управление сервисами

```bash
systemctl start nginx                 # запустить
systemctl stop nginx                  # остановить
systemctl restart nginx               # перезапустить
systemctl status nginx                # статус
systemctl enable nginx                # автозапуск
systemctl disable nginx               # убрать автозапуск
systemctl list-units --type=service   # список сервисов
```
### 🏠 Домашнее задание

1. **Обновление** — выполните apt update и apt upgrade
2. **Установка** — установите пакет htop (процессор-монитор)
3. **Поиск** — найдите пакет для веб-сервера через apt search
4. **Сервис** — запустите nginx через systemctl start и проверьте статус

📤 **Формат сдачи**: Скриншот установки пакета и запуска сервиса.

LESSON,
        ],

        // ===================== MODULE 3: ПРОЦЕССЫ =====================
        [
            'title' => '3.1 Управление процессами',
            'slug' => 'linux-3-1-processy',
            'type' => 'text',
            'sort_order' => 5,
            'content' => <<<'LESSON'
## Управление процессами

### Просмотр процессов

```bash
ps                            # текущие процессы
ps aux                        # все процессы
ps aux | grep nginx           # поиск процесса
top                           # интерактивный просмотр
htop                          # улучшенный top
```

### Управление процессами

```bash
kill PID                      # завершить процесс
kill -9 PID                   # принудительное завершение
killall nginx                 # завершить все процессы nginx
pkill nginx                   # завершить по имени
bg                            # продолжить в фоне
fg                            # вернуть в foreground
jobs                          # список фоновых задач
```

### Приоритеты

```bash
nice -n 10 command            # запустить с низким приоритетом
renice -n 5 -p PID            # изменить приоритет
```

### Планировщик задач (cron)

```bash
crontab -e                    # редактировать расписание
crontab -l                    # посмотреть расписание
```

### Формат cron

```
┌───── минута (0-59)
│ ┌───── час (0-23)
│ │ ┌───── день месяца (1-31)
│ │ │ ┌───── месяц (1-12)
│ │ │ │ ┌───── день недели (0-7)
│ │ │ │ │
* * * * * команда
```

### Примеры

```bash
# Каждый день в 3:00
0 3 * * * /path/backup.sh

# Каждые 5 минут
*/5 * * * * /path/check.sh

# Каждый понедельник в 9:00
0 9 * * 1 /path/report.sh

# Первое число каждого месяца в 0:00
0 0 1 * * /path/cleanup.sh
```

### at (одноразовые задачи)

```bash
echo "shutdown -h now" | at 23:00    # выключить в 23:00
atq                                 # очередь задач
atrm 1                              # удалить задачу
```
### 🏠 Домашнее задание

1. **Процессы** — выполните ps aux и top, изучите список процессов
2. **Завершение** — найдите PID процесса и завершите через kill
3. **Cron** — создайте задачу crontab для ежедневного бэкапа
4. **at** — запланируйте одноразовую команду через at

📤 **Формат сдачи**: Скриншот crontab -l и работающего планировщика.

LESSON,
        ],

        // ===================== MODULE 4: СЕТЬ =====================
        [
            'title' => '4.1 Сеть в Linux',
            'slug' => 'linux-4-1-set',
            'type' => 'text',
            'sort_order' => 6,
            'content' => <<<'LESSON'
## Сеть в Linux

### Информация о сети

```bash
ip addr                         # IP-адреса
ip link                         # сетевые интерфейсы
ip route                        # таблица маршрутизации
hostname -I                     # IP-адреса
ifconfig                        # устаревший команд
```

### Подключение

```bash
ping google.com                 # проверка связи
traceroute google.com           # маршрут
curl https://example.com        # HTTP-запрос
wget https://example.com/file   # скачивание
```

### DNS

```bash
nslookup example.com            # DNS-запрос
dig example.com                 # детальный DNS
host example.com                # быстрый DNS
cat /etc/resolv.conf            # DNS-серверы
```

### Порты и соединения

```bash
ss -tlnp                        # слушающие порты
ss -tunp                        # все соединения
netstat -tlnp                   # устаревший
lsof -i :80                     # что использует порт
```

### Настройка сети

```bash
# Netplan (Ubuntu 18.04+)
cat /etc/netplan/*.yaml

# NetworkManager
nmcli con show
nmcli con mod "eth0" ipv4.addresses 192.168.1.100/24
nmcli con mod "eth0" ipv4.gateway 192.168.1.1
nmcli con mod "eth0" ipv4.dns "8.8.8.8 8.8.4.4"
nmcli con mod "eth0" ipv4.method manual
nmcli con up "eth0"
```

### SSH

```bash
ssh user@host                   # подключиться
ssh -p 2222 user@host           # указать порт
ssh-keygen -t ed25519           # создать ключ
ssh-copy-id user@host           # скопировать ключ
scp file.txt user@host:/path    # копировать файл
```

### Firewall (ufw)

```bash
ufw status                      # статус
ufw enable                      # включить
ufw allow 22/tcp                # разрешить SSH
ufw allow 80/tcp                # разрешить HTTP
ufw allow 443/tcp               # разрешить HTTPS
ufw deny 3306                   # запретить MySQL
ufw delete allow 80/tcp         # удалить правило
```
### 🏠 Домашнее задание

1. **IP-адреса** — выполните ip addr и ip route, запишите свой IP
2. **DNS** — используйте nslookup и dig для проверки DNS-записей
3. **Соединения** — просмотрите открытые порты через ss -tlnp
4. **UFW** — включите фаервол, разрешите SSH (22) и HTTP (80)

📤 **Формат сдачи**: Скриншот сетевой конфигурации и UFW.

LESSON,
        ],
        [
            'title' => '4.2 HTTP-сервер (Nginx)',
            'slug' => 'linux-4-2-nginx',
            'type' => 'text',
            'sort_order' => 7,
            'content' => <<<'LESSON'
## HTTP-сервер (Nginx)

### Установка

```bash
apt install nginx               # установить
systemctl start nginx           # запустить
systemctl enable nginx          # автозапуск
```

### Базовая конфигурация

```nginx
# /etc/nginx/sites-available/default
server {
    listen 80;
    server_name example.com;

    root /var/www/html;
    index index.html;

    location / {
        try_files $uri $uri/ =404;
    }
}
```

### Статический сайт

```bash
mkdir -p /var/www/example.com
echo "<h1>Hello Linux!</h1>" > /var/www/example.com/index.html
```

```nginx
server {
    listen 80;
    server_name example.com;
    root /var/www/example.com;
    index index.html;

    location / {
        try_files $uri $uri/ =404;
    }

    location ~* \.(css|js|png|jpg|gif|ico)$ {
        expires 30d;
    }
}
```

### Проксирование (reverse proxy)

```nginx
server {
    listen 80;
    server_name api.example.com;

    location / {
        proxy_pass http://localhost:3000;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
    }
}
```

### SSL (Let's Encrypt)

```bash
apt install certbot python3-certbot-nginx
certbot --nginx -d example.com
certbot renew --dry-run
```

### Управление

```bash
nginx -t                        # проверить конфигурацию
nginx -s reload                 # перезагрузить
systemctl restart nginx         # перезапустить
```
### 🏠 Домашнее задание

1. **Установка** — установите nginx и запустите его
2. **Статический сайт** — создайте HTML-страницу и настройте корневой каталог
3. **Прокси** — настройте reverse proxy на локальный порт 3000
4. **SSL** — если есть домен, установите сертификат через certbot

📤 **Формат сдачи**: Скриншот работающего nginx с вашей страницей.

LESSON,
        ],

        // ===================== MODULE 5: СКРИПТЫ =====================
        [
            'title' => '5.1 Bash-скрипты',
            'slug' => 'linux-5-1-skripty',
            'type' => 'text',
            'sort_order' => 8,
            'content' => <<<'LESSON'
## Bash-скрипты

### Структура скрипта

```bash
#!/bin/bash
# Это комментарий

echo "Hello, Linux!"
```

### Переменные

```bash
#!/bin/bash
NAME="Linux"
VERSION=22
echo "$NAME версии $VERSION"

# Чтение ввода
read -p "Введите имя: " USER_NAME
echo "Привет, $USER_NAME!"
```

### Условия

```bash
#!/bin/bash
FILE="/etc/passwd"

if [ -f "$FILE" ]; then
    echo "Файл существует"
elif [ -d "$FILE" ]; then
    echo "Это директория"
else
    echo "Файл не найден"
fi

# Сравнения
if [ "$a" -eq "$b" ]; then echo "равно"; fi
if [ "$a" -ne "$b" ]; then echo "не равно"; fi
if [ "$a" -gt "$b" ]; then echo "больше"; fi
if [ "$a" -lt "$b" ]; then echo "меньше"; fi
```

### Циклы

```bash
# for
for i in 1 2 3 4 5; do
    echo "Число: $i"
done

for file in *.txt; do
    echo "Файл: $file"
done

# while
count=1
while [ $count -le 5 ]; do
    echo "Счётчик: $count"
    ((count++))
done

# until
until [ $count -gt 5 ]; do
    echo "Счётчик: $count"
    ((count++))
done
```

### Функции

```bash
greet() {
    echo "Hello, $1!"
}

backup() {
    local src=$1
    local dest=$2
    tar -czf "$dest/backup_$(date +%Y%m%d).tar.gz" "$src"
}

greet "Alice"
backup /var/www /backups
```

### Обработка ошибок

```bash
#!/bin/bash
set -e          # остановка при ошибке
set -u          # ошибка при неинициализированной переменной
set -o pipefail # ошибка в пайпе

command || { echo "Ошибка!"; exit 1; }
```

### Практический скрипт

```bash
#!/bin/bash
# backup.sh — бэкап директории

set -e

SRC="/var/www"
DEST="/backups"
DATE=$(date +%Y%m%d_%H%M%S)
FILE="$DEST/backup_$DATE.tar.gz"

mkdir -p "$DEST"
tar -czf "$FILE" "$SRC"
echo "Бэкап создан: $FILE"

# Удаление старых бэкапов (старше 7 дней)
find "$DEST" -name "backup_*.tar.gz" -mtime +7 -delete
```
### 🏠 Домашнее задание

1. **Первый скрипт** — напишите скрипт, который выводит "Hello, Linux!" и текущую дату
2. **Аргументы** — создайте скрипт backup.sh для архивации директории с параметрами
3. **Условия** — добавьте проверку существования файла перед архивацией
4. **set -e** — добавьте обработку ошибок через set -e и trap

📤 **Формат сдачи**: Код скрипта + скриншот его выполнения.

LESSON,
        ],

        // ===================== MODULE 6: SYSTEMD =====================
        [
            'title' => '6.1 systemd: сервисы и таймеры',
            'slug' => 'linux-6-1-systemd',
            'type' => 'text',
            'sort_order' => 9,
            'content' => <<<'LESSON'
## systemd: сервисы и таймеры

### Создание сервиса

```ini
# /etc/systemd/system/myapp.service
[Unit]
Description=My Node.js Application
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/myapp
ExecStart=/usr/bin/node server.js
Restart=always
RestartSec=5
Environment=NODE_ENV=production
Environment=PORT=3000

[Install]
WantedBy=multi-user.target
```

### Управление

```bash
systemctl daemon-reload          # перечитать конфигурации
systemctl start myapp            # запустить
systemctl stop myapp             # остановить
systemctl restart myapp          # перезапустить
systemctl status myapp           # статус
systemctl enable myapp           # автозапуск
systemctl disable myapp          # убрать автозапуск
journalctl -u myapp              # логи сервиса
journalctl -u myapp -f           # следить за логами
```

### Таймеры (заменяют cron)

```ini
# /etc/systemd/system/backup.timer
[Unit]
Description=Daily Backup Timer

[Timer]
OnCalendar=daily
Persistent=true

[Install]
WantedBy=timers.target
```

```ini
# /etc/systemd/system/backup.service
[Unit]
Description=Daily Backup

[Service]
Type=oneshot
ExecStart=/usr/local/bin/backup.sh
```

```bash
systemctl enable --now backup.timer
systemctl list-timers
```

### Логи (journalctl)

```bash
journalctl                        # все логи
journalctl -u nginx               # логи nginx
journalctl -f                     # следить в реальном времени
journalctl --since "1 hour ago"   # за последний час
journalctl --since today          # за сегодня
journalctl -p err                 # только ошибки
```
### 🏠 Домашнее задание

1. **Создайте сервис** — создайте .service файл для Node.js/Python приложения
2. **Запустите** — включите и запустите сервис через systemctl
3. **Логи** — просмотрите логи через journalctl -u ваш-сервис
4. **Таймер** — создайте .timer файл для периодического запуска задачи

📤 **Формат сдачи**: Скриншот systemctl status вашего сервиса.

LESSON,
        ],

        // ===================== MODULE 7: БЕЗОПАСНОСТЬ =====================
        [
            'title' => '7.1 Безопасность Linux',
            'slug' => 'linux-7-1-bezopasnost',
            'type' => 'text',
            'sort_order' => 10,
            'content' => <<<'LESSON'
## Безопасность Linux

### SSH-безопасность

```bash
# /etc/ssh/sshd_config
Port 2222                         # сменить порт
PermitRootLogin no                # запретить root
PasswordAuthentication no         # только ключи
AllowUsers alice bob              # разрешить только этих
MaxAuthTries 3                    # максимум попыток

systemctl restart sshd
```

### UFW (фаервол)

```bash
ufw default deny incoming         # запретить входящие
ufw default allow outgoing        # разрешить исходящие
ufw allow 2222/tcp                # SSH
ufw allow 80/tcp                  # HTTP
ufw allow 443/tcp                 # HTTPS
ufw enable                        # включить
ufw status verbose                # статус
```

### Fail2ban

```bash
apt install fail2ban
```

```ini
# /etc/fail2ban/jail.local
[sshd]
enabled = true
port = 2222
filter = sshd
logpath = /var/log/auth.log
maxretry = 3
bantime = 3600
```

```bash
systemctl enable --now fail2ban
fail2ban-client status sshd
```

### Проверка безопасности

```bash
# Уязвимости
apt update && apt upgrade -y

# Проверка открытых портов
ss -tlnp

# Проверка пользователей с UID 0
awk -F: '$3 == 0 {print $1}' /etc/passwd

# Проверка пустых паролей
awk -F: '($2 == "" || $2 == "!") {print $1}' /etc/shadow

# Проверка SUID-файлов
find / -perm -4000 -type f 2>/dev/null

# Обновление OpenSSL
openssl version
```

### Резервное копирование

```bash
# Ручной бэкап
tar -czf /backups/full_$(date +%Y%m%d).tar.gz \
    --exclude=/proc --exclude=/sys --exclude=/tmp \
    --exclude=/dev --exclude=/run /

# Автоматический (cron)
0 2 * * * /usr/local/bin/backup.sh
```
### 🏠 Домашнее задание

1. **SSH** — настройте SSH: смените порт, отключите root, используйте ключи
2. **UFW** — настройте фаервол для минимальных прав
3. **Fail2ban** — установите и настройте fail2ban для защиты SSH
4. **Аудит** — проверьте систему на уязвимости (открытые порты, пустые пароли, SUID)

📤 **Формат сдачи**: Скриншот fail2ban-client status sshd.

LESSON,
        ],

        // ===================== MODULE 8: МОНИТОРИНГ =====================
        [
            'title' => '8.1 Мониторинг и логи',
            'slug' => 'linux-8-1-monitoring',
            'type' => 'text',
            'sort_order' => 11,
            'content' => <<<'LESSON'
## Мониторинг и логи

### Системная информация

```bash
top                             # процессы в реальном времени
htop                            # улучшенный top
free -h                         # оперативная память
df -h                           # место на дисках
du -sh /var/log                 # размер директории
lscpu                           # информация о CPU
uptime                          # загрузка системы
vmstat 1 5                      # статистика виртуальной памяти
iostat                          # статистика ввода-вывода
```

### Мониторинг сети

```bash
iftop                           # трафик по соединениям
nethogs                         # трафик по процессам
vnstat                          # статистика трафика
iftop -i eth0                   # конкретный интерфейс
```

### Логи

```bash
# Основные логи
/var/log/syslog                 # системные логи (Ubuntu)
/var/log/auth.log               # аутентификация
/var/log/kern.log               # ядро
/var/log/nginx/                 # Nginx
/var/log/apache2/               # Apache
/var/log/mysql/                 # MySQL
```

### Анализ логов

```bash
tail -f /var/log/syslog         # следить за логами
grep "error" /var/log/syslog    # поиск ошибок
grep -i "failed" /var/log/auth.log  # неудачные входы
zcat /var/log/syslog.2.gz       # чтение сжатых логов
logwatch --detail high --range today  # отчёт
```

### Задачи мониторинга

```bash
# Мониторинг места на диске
#!/bin/bash
USAGE=$(df / | tail -1 | awk '{print $5}' | sed 's/%//')
if [ "$USAGE" -gt 80 ]; then
    echo "Внимание: диск заполнен на ${USAGE}%" | mail -s "Disk Alert" admin@example.com
fi

# Мониторинг процессов
#!/bin/bash
if ! pgrep -x "nginx" > /dev/null; then
    systemctl start nginx
    echo "Nginx был перезапущен" >> /var/log/monitoring.log
fi
```
### 🏠 Домашнее задание

1. **Ресурсы** — выполните free -h, df -h, du -sh, lscpu, uptime
2. **Мониторинг** — установите htop и изучите процессы в реальном времени
3. **Логи** — найдите ошибки в /var/log/syslog используя grep "error"
4. **Скрипт** — напишите скрипт для проверки свободного места на диске

📤 **Формат сдачи**: Скриншот htop и результатов мониторинга.

LESSON,
        ],

        // ===================== MODULE 9: DOCKER =====================
        [
            'title' => '9.1 Основы Docker',
            'slug' => 'linux-9-1-docker',
            'type' => 'text',
            'sort_order' => 12,
            'content' => <<<'LESSON'
## Основы Docker

### Что такое Docker

Docker — платформа для контейнеризации. Упаковывает приложение со всеми зависимостями в изолированный контейнер.

### Установка

```bash
curl -fsSL https://get.docker.com | sh
usermod -aG docker $USER
newgrp docker
docker --version
```

### Основные команды

```bash
docker ps                       # запущенные контейнеры
docker ps -a                    # все контейнеры
docker images                   # образы
docker pull ubuntu              # скачать образ
docker run -it ubuntu bash      # запустить интерактивно
docker run -d nginx             # запустить в фоне
docker run -p 80:80 nginx       # проброс портов
docker run -v /host:/container nginx  # примонтировать том
docker stop container_id        # остановить
docker rm container_id          # удалить контейнер
docker rmi image_id             # удалить образ
docker logs container_id        # логи
docker exec -it container_id bash  # войти в контейнер
```

### Dockerfile

```dockerfile
FROM node:20-alpine
WORKDIR /app
COPY package*.json ./
RUN npm ci --only=production
COPY . .
EXPOSE 3000
CMD ["node", "server.js"]
```

### Сборка и запуск

```bash
docker build -t myapp .
docker run -d -p 3000:3000 --name myapp myapp
```

### Docker Compose

```yaml
# docker-compose.yml
version: '3.8'
services:
  web:
    build: .
    ports:
      - "3000:3000"
    environment:
      - NODE_ENV=production
    depends_on:
      - db

  db:
    image: postgres:16
    environment:
      POSTGRES_DB: myapp
      POSTGRES_USER: user
      POSTGRES_PASSWORD: pass
    volumes:
      - pgdata:/var/lib/postgresql/data

volumes:
  pgdata:
```

```bash
docker compose up -d            # запустить
docker compose down             # остановить
docker compose logs             # логи
docker compose ps               # статус
```
### 🏠 Домашнее задание

1. **Установка** — установите Docker и проверьте: docker --version
2. **Первый контейнер** — запустите nginx: docker run -d -p 80:80 nginx
3. **Dockerfile** — создайте Dockerfile для простого веб-приложения
4. **Docker Compose** — создайте docker-compose.yml для приложения + базы данных

📤 **Формат сдачи**: Скриншот docker ps и Dockerfile.

LESSON,
        ],

        // ===================== MODULE 10: ПРАКТИКА =====================
        [
            'title' => '10.1 Полный сервер: от установки до деплоя',
            'slug' => 'linux-10-1-proekt',
            'type' => 'text',
            'sort_order' => 13,
            'content' => <<<'LESSON'
## Полный сервер: от установки до деплоя

### Шаг 1: Установка Ubuntu Server

```bash
# После установки
apt update && apt upgrade -y
apt install -y curl git ufw
```

### Шаг 2: Пользователь и SSH

```bash
adduser deploy
usermod -aG sudo deploy
su - deploy
mkdir ~/.ssh && chmod 700 ~/.ssh
nano ~/.ssh/authorized_keys    # вставить публичный ключ
chmod 600 ~/.ssh/authorized_keys
```

### Шаг 3: Безопасность

```bash
# SSH
sudo nano /etc/ssh/sshd_config
# PermitRootLogin no
# PasswordAuthentication no
sudo systemctl restart sshd

# UFW
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
```

### Шаг 4: Nginx + SSL

```bash
sudo apt install -y nginx certbot python3-certbot-nginx
sudo nano /etc/nginx/sites-available/app
```

```nginx
server {
    listen 80;
    server_name app.example.com;

    location / {
        proxy_pass http://localhost:3000;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }
}
```

```bash
sudo ln -s /etc/nginx/sites-available/app /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
sudo certbot --nginx -d app.example.com
```

### Шаг 5: Node.js приложение

```bash
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install -y nodejs
```

```bash
# /etc/systemd/system/app.service
[Unit]
Description=Node.js App
After=network.target

[Service]
User=deploy
WorkingDirectory=/home/deploy/app
ExecStart=/usr/bin/node server.js
Restart=always

[Install]
WantedBy=multi-user.target
```

```bash
sudo systemctl enable --now app
sudo journalctl -u app -f
```

### Шаг 6: Мониторинг

```bash
# Статус сервера
htop
df -h
free -m
ss -tlnp

# Логи
sudo journalctl -u nginx --since today
sudo journalctl -u app --since "1 hour ago"
```
### 🏠 Домашнее задание

1. **Полный сервер** — настройте VPS (или локальную ВМ) с нуля: пользователь, SSH, фаервол
2. **Веб-сервер** — установите nginx + SSL (Let's Encrypt)
3. **Приложение** — разверните своё приложение через systemd
4. **Мониторинг** — настройте мониторинг и оповещения о заполнении диска

📤 **Формат сдачи**: Документация шагов по настройке сервера + скриншоты.

LESSON,
        ],

        // ===================== QUIZZES =====================
        [
            'title' => 'Тест: Основы Linux',
            'slug' => 'linux-quiz-1',
            'type' => 'quiz',
            'sort_order' => 14,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест: Основы Linux',
                'passing_score' => 70,
                'questions' => [
                    [
                        'question' => 'Какая команда показывает текущую директорию?',
                        'type' => 'single',
                        'options' => ['ls', 'pwd', 'cd', 'dir'],
                        'correct_answer' => [1],
                        'explanation' => 'pwd (print working directory) показывает текущую директорию.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что делает chmod 755?',
                        'type' => 'single',
                        'options' => [
                            'Удаляет файл',
                            'Даёт права rwxr-xr-x',
                            'Копирует файл',
                            'Переименовывает файл',
                        ],
                        'correct_answer' => [1],
                        'explanation' => '7=rwx, 5=r-x, 5=r-x → владелец: все, группа: чтение+выполнение, остальные: чтение+выполнение.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Какая команда устанавливает пакеты в Ubuntu?',
                        'type' => 'single',
                        'options' => ['yum install', 'apt install', 'pacman -S', 'dnf install'],
                        'correct_answer' => [1],
                        'explanation' => 'apt — пакетный менеджер Debian/Ubuntu.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что показывает команда top?',
                        'type' => 'single',
                        'options' => [
                            'Список файлов',
                            'Процессы в реальном времени',
                            'Сетевые соединения',
                            'Информацию о дисках',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'top — интерактивный просмотр процессов и загрузки системы.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Как перезапустить сервис через systemd?',
                        'type' => 'single',
                        'options' => [
                            'service restart nginx',
                            'systemctl restart nginx',
                            'nginx --restart',
                            'restart nginx',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'systemctl — утилита для управления systemd.',
                        'xp' => 5,
                    ],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        [
            'title' => 'Тест: Сеть и безопасность',
            'slug' => 'linux-quiz-2',
            'type' => 'quiz',
            'sort_order' => 15,
            'content' => json_encode([
                'quiz_title' => 'Тест: Сеть и безопасность',
                'passing_score' => 70,
                'questions' => [
                    [
                        'question' => 'Какая команда показывает IP-адреса?',
                        'type' => 'single',
                        'options' => ['ip addr', 'ifconfig -a', 'ip link', 'hostname -I'],
                        'correct_answer' => [0],
                        'explanation' => 'ip addr — современная команда для просмотра IP-адресов.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что делает ufw?',
                        'type' => 'single',
                        'options' => [
                            'Управляет пользователями',
                            'Фаервол (Uncomplicated Firewall)',
                            'Управляет пакетами',
                            'Мониторит систему',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'ufw — простой фаервол для Ubuntu.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Как проверить открытые порты?',
                        'type' => 'single',
                        'options' => ['ss -tlnp', 'netstat -an', 'lsof -i', 'Все варианты'],
                        'correct_answer' => [3],
                        'explanation' => 'Все эти команды могут показать открытые порты.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Как защитить SSH?',
                        'type' => 'single',
                        'options' => [
                            'Сменить порт, отключить root, использовать ключи',
                            'Установить пароль из 100 символов',
                            'Убрать SSH',
                            'Использовать telnet',
                        ],
                        'correct_answer' => [0],
                        'explanation' => 'Комплексный подход: смена порта + запрет root + ключи + fail2ban.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Как установить SSL-сертификат?',
                        'type' => 'single',
                        'options' => [
                            'apt install ssl',
                            'certbot --nginx -d domain.com',
                            'nginx --ssl',
                            'openssl create',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'Certbot автоматически получает и настраивает SSL от Let\'s Encrypt.',
                        'xp' => 5,
                    ],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
        [
            'title' => 'Тест: Docker и скрипты',
            'slug' => 'linux-quiz-3',
            'type' => 'quiz',
            'sort_order' => 16,
            'content' => json_encode([
                'quiz_title' => 'Тест: Docker и скрипты',
                'passing_score' => 70,
                'questions' => [
                    [
                        'question' => 'Что такое Docker?',
                        'type' => 'single',
                        'options' => [
                            'Редактор кода',
                            'Платформа контейнеризации',
                            'База данных',
                            'Веб-сервер',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'Docker упаковывает приложения в контейнеры с зависимостями.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Как запустить контейнер в фоне?',
                        'type' => 'single',
                        'options' => [
                            'docker run -it',
                            'docker run -d',
                            'docker start',
                            'docker exec',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'Флаг -d (detached) запускает контейнер в фоне.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Какой файл описывает Multi-container приложение?',
                        'type' => 'single',
                        'options' => [
                            'Dockerfile',
                            'docker-compose.yml',
                            '.dockerignore',
                            'Dockerfile.compose',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'docker-compose.yml описывает несколько связанных контейнеров.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Что означает shebang в скрипте?',
                        'type' => 'single',
                        'options' => [
                            'Комментарий',
                            'Указывает интерпретатор (#!/bin/bash)',
                            'Начало переменной',
                            'Конец файла',
                        ],
                        'correct_answer' => [1],
                        'explanation' => '#!/bin/bash указывает, что скрипт выполнять через bash.',
                        'xp' => 5,
                    ],
                    [
                        'question' => 'Как заменить cron таймером systemd?',
                        'type' => 'single',
                        'options' => [
                            'systemd cron',
                            'Создать .timer и .service файлы',
                            'systemctl cron',
                            'Нельзя',
                        ],
                        'correct_answer' => [1],
                        'explanation' => 'systemd таймеры — .timer файл (расписание) + .service файл (команда).',
                        'xp' => 5,
                    ],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
    ],
];
