<?php

return [
    'course' => [
        'instructor_id' => 2,
        'category_id' => 6,
        'title' => 'DevOps PRO: Docker, Kubernetes, CI/CD, Cloud, IaC — полный инженерный курс',
        'slug' => 'devops-pro-full-engineer-course',
        'description' => 'Максимально полный курс по DevOps от нуля до PRO. Docker, Kubernetes, CI/CD, Terraform, Ansible, AWS, мониторинг, безопасность. 40+ уроков, 10 модулей, финальный проект — реальный CI/CD пайплайн с полной инфраструктурой в Kubernetes.',
        'full_description' => <<<'COURSE_DATA'
## О курсе

Этот курс — **самое полное руководство по DevOps**, созданное для инженеров, которые хотят освоить все ключевые технологии современной DevOps-инфраструктуры.

### Что вы изучите

- **🐧 Linux и автоматизация** — Bash, SSH, systemd, продвинутые команды
- **🔀 Git на уровне Senior** — rebase, cherry-pick, hooks, GitFlow
- **🐳 Docker** — от Dockerfile до production-grade кластера
- **☸️ Kubernetes** — полная оркестрация: Pods, Deployments, Services, Ingress, Helm
- **🏗️ Terraform** — Infrastructure as Code: AWS, провайдеры, state management
- **📜 Ansible** — управление конфигурациями, плейбуки, роли
- **🔄 CI/CD** — GitHub Actions, GitLab CI, Jenkins — полные пайплайны
- **☁️ AWS Cloud** — EC2, S3, RDS, VPC, EKS, Lambda
- **📊 Мониторинг** — Prometheus, Grafana, ELK Stack, OpenTelemetry
- **🔒 Security** — Container Security, Kubernetes RBAC, Vault

### Технологический стек

| Технология | Назначение |
|------------|-----------|
| Linux / Bash | Базовая инфраструктура |
| Docker / Docker Compose | Контейнеризация |
| Kubernetes (K8s) | Оркестрация контейнеров |
| Helm | Управление K8s-пакетами |
| Terraform | Infrastructure as Code |
| Ansible | Управление конфигурациями |
| GitHub Actions | CI/CD |
| GitLab CI/CD | CI/CD |
| Jenkins | CI/CD |
| AWS (EC2, S3, EKS, RDS) | Облачная инфраструктура |
| Prometheus + Grafana | Мониторинг |
| ELK Stack (Elasticsearch, Logstash, Kibana) | Логирование |
| Vault / External Secrets | Управление секретами |
| Nginx / Traefik | Reverse Proxy / Ingress |
| OpenTelemetry / Jaeger | Distributed Tracing |

### Программа курса

| Модуль | Темы |
|--------|------|
| 1. Основы DevOps и Linux | Философия DevOps, Bash, SSH, сети |
| 2. Продвинутый Git | Rebase, hooks, GitFlow, GitHub |
| 3. Docker Deep Dive | Dockerfile, Compose, сети, volumes, registry |
| 4. Kubernetes | Pods, Deployments, Services, Ingress, Helm |
| 5. Infrastructure as Code | Terraform, Ansible |
| 6. CI/CD Pipelines | GitHub Actions, GitLab CI, Jenkins |
| 7. Cloud (AWS) | EC2, S3, EKS, Serverless |
| 8. Мониторинг и Observability | Prometheus, Grafana, ELK, Tracing |
| 9. Security и Best Practices | Container Security, K8s RBAC, Vault |
| 10. Финальный проект | Production-grade DevOps Pipeline |

### Для кого этот курс

- Разработчики, которые хотят стать DevOps-инженерами
- Системные администраторы, осваивающие современные практики
- DevOps-инженеры, желающие систематизировать знания
- Team Leads и Архитекторы, внедряющие DevOps-культуру
- Все, кто хочет зарабатывать $3000-8000+ как DevOps Engineer

### Результат после курса

Вы сможете: спроектировать и развернуть production-grade инфраструктуру, настроить полный CI/CD пайплайн, управлять Kubernetes-кластером, автоматизировать всё с Terraform и Ansible, мониторить продакшн и обеспечивать безопасность контейнеров.

### Требования

- Базовое понимание программирования
- Умение работать в командной строке
- Желание погрузиться в мир DevOps
COURSE_DATA,
        'level' => 'intermediate',
        'language' => 'ru',
        'price' => 149.99,
        'subscription_required' => false,
        'duration' => 18000,
        'lessons_count' => 44,
        'rating' => 5.0,
        'students_count' => 1892,
        'reviews_count' => 276,
        'featured' => true,
        'featured_image' => '/curses/devops.webp',
        'status' => 'published',
        'published_at' => 'now',
        'requirements' => json_encode([
            'Базовые навыки работы в командной строке',
            'Понимание основ программирования (любой язык)',
            'Установленный Docker Desktop или Docker Engine',
            'VS Code или любой редактор кода',
            '16+ GB RAM рекомендуется для Kubernetes в Minikube',
        ], JSON_UNESCAPED_UNICODE),
        'what_you_will_learn' => json_encode([
            'DevOps-культура: CI/CD, IaC, мониторинг, безопасность',
            'Linux: Bash-скриптинг, systemd, сети, производительность',
            'Продвинутый Git: rebase, hooks, GitFlow, GitHub CLI',
            'Docker: мультистейдж сборки, оптимизация, security',
            'Docker Compose: multi-service архитектура',
            'Kubernetes: Pods, Deployments, Services, Ingress, Helm',
            'Terraform: Infrastructure as Code, AWS провайдеры, state management',
            'Ansible: плейбуки, роли, управление серверами',
            'CI/CD: GitHub Actions, GitLab CI, Jenkins pipelines',
            'AWS: EC2, S3, RDS, VPC, EKS, Lambda',
            'Мониторинг: Prometheus, Grafana, Alertmanager',
            'Логирование: ELK Stack, Loki, Fluentd',
            'Security: Container security, K8s RBAC, Vault',
            'Production readiness: High Availability, Disaster Recovery',
        ], JSON_UNESCAPED_UNICODE),
        'target_audience' => json_encode([
            'Разработчики, стремящиеся стать DevOps-инженерами',
            'Системные администраторы для освоения облачных технологий',
            'DevOps-инженеры для систематизации знаний',
            'Team Leads для внедрения DevOps-культуры',
            'Все, кто хочет войти в востребованную сферу DevOps',
        ], JSON_UNESCAPED_UNICODE),
        'technologies' => [
            'linux', 'docker', 'kubernetes', 'terraform', 'ansible',
            'aws', 'gitlab', 'github-actions', 'helm', 'prometheus',
            'grafana', 'jenkins', 'git', 'nginx', 'redis',
        ],
    ],

    'lessons' => [
        // ===================== MODULE 1: ОСНОВЫ DEVOPS И LINUX =====================
        [
            'title' => '1.1 Введение в DevOps: философия, культура, практики',
            'slug' => 'devops-1-1-introduction',
            'type' => 'text',
            'sort_order' => 0,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Введение в DevOps: философия, культура, практики

### Что такое DevOps

**DevOps** — это не инструмент и не должность. Это культура, набор практик и философия, объединяющая разработку (Development) и эксплуатацию (Operations) для сокращения цикла поставки ПО при сохранении высокого качества.

### CALMS — 5 столпов DevOps

| Буква | Термин | Смысл |
|-------|--------|-------|
| **C** | Culture | Культура сотрудничества, доверия, без blame-игр |
| **A** | Automation | Автоматизация всего: сборка, тесты, деплой, инфраструктура |
| **L** | Lean | Бережливое производство: устраняем потери, оптимизируем поток |
| **M** | Measurement | Измеряем всё: DORA метрики, время восстановления, частота деплоев |
| **S** | Sharing | Делимся знаниями, кодом, опытом между командами |

### DORA Metrics — метрики DevOps

Google DORA (DevOps Research and Assessment) определил 4 ключевых метрики:

| Метрика | Elite | High | Medium | Low |
|---------|-------|------|--------|-----|
| **Частота деплоя** | Несколько раз в день | Раз в день–неделю | Раз в неделю–месяц | Раз в месяц–год |
| **Время от коммита до деплоя** | < 1 час | < 1 день | < 1 неделя | > 1 неделя |
| **MTTR (время восстановления)** | < 1 час | < 1 день | < 1 день | > 1 неделя |
| **Change Failure Rate** | 0-5% | 0-15% | 0-15% | 15-30% |

### DevOps Lifecycle

```
Plan → Code → Build → Test → Release → Deploy → Operate → Monitor
   ↑                                                           |
   └───────────────────────────────────────────────────────────┘
                          (Continuous Feedback)
```

### Инструментальная карта DevOps

| Категория | Инструменты |
|-----------|-------------|
| Version Control | Git, GitHub, GitLab |
| CI/CD | GitHub Actions, GitLab CI, Jenkins, ArgoCD |
| Containers | Docker, Podman, containerd |
| Orchestration | Kubernetes, Docker Swarm, Nomad |
| IaC | Terraform, Pulumi, CloudFormation |
| Configuration Mgmt | Ansible, Puppet, Chef |
| Monitoring | Prometheus, Grafana, Datadog |
| Logging | ELK Stack, Loki, Fluentd |
| Tracing | Jaeger, OpenTelemetry, Zipkin |
| Secrets | Vault, External Secrets, Sealed Secrets |
| Cloud | AWS, GCP, Azure |

### Практические принципы

```bash
# 1. Всё должно быть в Git (GitOps)
# 2. Всё должно быть в Docker (контейнеризация)
# 3. Всё должно разворачиваться через Pipeline
# 4. Всё должно мониториться
# 5. Infrastructure as Code — никаких ручных изменений
```

### Результаты внедрения DevOps

- **Ускорение Time-to-Market** в 10+ раз
- **Снижение MTTR** с дней до минут
- **Уменьшение Change Failure Rate** до < 5%
- **Повышение удовлетворённости команды**
- **Снижение burnout'ов**

### Заключение

DevOps — это путешествие, а не пункт назначения. Главное: автоматизируйте всё, измеряйте результаты, учитесь на ошибках. Этот курс даст вам все инструменты, чтобы стать Elite DevOps Engineer.
COURSE_DATA,
        ],
        [
            'title' => '1.2 Linux для DevOps: Bash, SSH, системное администрирование',
            'slug' => 'devops-1-2-linux-bash',
            'type' => 'text',
            'sort_order' => 1,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Linux для DevOps: Bash, SSH, системное администрирование

### Почему Linux — основа DevOps

99% серверов в мире работают на Linux. Все облачные технологии (Docker, Kubernetes, AWS) построены на Linux. Каждый DevOps инженер обязан владеть Linux на уровне Senior.

### Bash-скриптинг

```bash
#!/bin/bash
set -euo pipefail  # Безопасный режим

# Переменные
PROJECT="myapp"
ENV="${1:-development}"  # Default: development
LOG_FILE="/var/log/${PROJECT}.log"

# Функции
log() {
    local level="$1"
    local message="$2"
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] [${level}] ${message}" | tee -a "$LOG_FILE"
}

cleanup() {
    log "INFO" "Очистка временных файлов..."
    rm -rf /tmp/${PROJECT}-*
}

trap cleanup EXIT  # Всегда выполнять при выходе

# Основная логика
main() {
    log "INFO" "Запуск деплоя ${PROJECT} в ${ENV}"

    if [[ "$ENV" == "production" ]]; then
        log "WARN" "Деплой в PRODUCTION!"
        read -p "Продолжить? (y/N): " confirm
        if [[ "$confirm" != "y" ]]; then
            log "ERROR" "Отменено пользователем"
            exit 1
        fi
    fi

    # Проверка зависимостей
    for cmd in docker kubectl terraform; do
        if ! command -v $cmd &> /dev/null; then
            log "ERROR" "${cmd} не найден!"
            exit 1
        fi
    done

    log "INFO" "Все зависимости найдены"
}

main "$@"
```

### Продвинутые команды

```bash
# Процессы
ps aux --sort=-%mem | head -10  # Топ-10 процессов по памяти
ps aux --sort=-%cpu | head -10   # Топ-10 по CPU
top -bn1 | head -20              # Снимок нагрузки
htop                              # Интерактивный (установить)

# Диски
df -h                             # Свободное место
du -sh /*                         # Размер каждой директории
ncdu                              # Интерактивный анализ диска
iostat -x 1                       # I/O статистика

# Сеть
ss -tlnp                          # Слушающие порты
tcpdump -i eth0 port 80           # Перехват трафика
netstat -i                        # Сетевые интерфейсы
nslookup example.com              # DNS
curl -v https://api.example.com   # HTTP отладка
nc -zv 10.0.0.1 22                # Проверка порта

# Поиск
grep -r "ERROR" /var/log/         # Рекурсивный поиск
find /var -name "*.log" -mtime -1 # Файлы за последний день
journalctl -u docker --since "1 hour ago"  # Systemd логи

# Текстовые утилиты
cat file.log | sort | uniq -c | sort -rn | head -20  # Топ ошибок
awk '{print $1}' access.log | sort | uniq -c         # Уникальные IP
sed -i 's/old/new/g' *.yml                           # Замена в файлах
```

### SSH для DevOps

```bash
# Генерация ключа
ssh-keygen -t ed25519 -C "devops@example.com"

# SSH config (~/.ssh/config)
cat << 'EOF' >> ~/.ssh/config
Host bastion
    HostName bastion.example.com
    User admin
    Port 22
    IdentityFile ~/.ssh/bastion-key
    ForwardAgent yes

Host prod-web
    HostName 10.0.1.10
    User ubuntu
    ProxyJump bastion
    IdentityFile ~/.ssh/prod-key
    StrictHostKeyChecking no

Host *.internal
    User devops
    ProxyJump bastion
    ServerAliveInterval 60
EOF

# SSH туннели
ssh -L 8080:localhost:80 prod-web  # Проброс порта локально
ssh -R 9000:localhost:3000 prod     # Проброс с сервера
ssh -D 1080 bastion                 # SOCKS прокси

# SSH ключи и агент
ssh-keygen -t rsa -b 4096 -f ~/.ssh/id_rsa
ssh-copy-id user@server
eval "$(ssh-agent -s)"
ssh-add ~/.ssh/id_ed25519
```

### Systemd

```bash
# Создание сервиса
sudo cat << 'EOF' > /etc/systemd/system/myapp.service
[Unit]
Description=MyApp Service
After=docker.service network-online.target
Requires=docker.service

[Service]
Type=simple
User=devops
WorkingDirectory=/opt/myapp
ExecStart=/usr/bin/docker compose up
ExecStop=/usr/bin/docker compose down
Restart=always
RestartSec=10
LimitNOFILE=65536

[Install]
WantedBy=multi-user.target
EOF

# Управление
sudo systemctl daemon-reload
sudo systemctl enable --now myapp
sudo systemctl status myapp
sudo journalctl -u myapp -f
```

### Файловая система и FHS

```
/           # Корень
/bin        # Базовые команды (теперь /usr/bin)
/sbin       # Системные команды
/etc        # Конфигурация
/var        # Переменные данные (логи, базы)
/var/log    # Логи
/var/lib    # Данные приложений (Docker здесь)
/tmp        # Временные файлы
/opt        # Дополнительное ПО
/usr        # Системные программы и библиотеки
/home       # Домашние директории
/root       # Домашняя root
/proc       # Виртуальная ФС процессов
/sys        # Виртуальная ФС ядра
```

### Практические задания

1. Напишите bash-скрипт для бэкапа директории с ротацией (хранить 7 дней)
2. Настройте SSH config для доступа к серверу через bastion
3. Создайте systemd unit для запуска Docker Compose
4. Напишите однострочник для поиска топ-10 IP в access.log
5. Настройте мониторинг дискового пространства через cron
COURSE_DATA,
        ],
        [
            'title' => '1.3 Сети для DevOps: TCP/IP, DNS, HTTP, Load Balancing',
            'slug' => 'devops-1-3-networking',
            'type' => 'text',
            'sort_order' => 2,
            'is_free' => true,
            'content' => <<<'COURSE_DATA'
## Сети для DevOps: TCP/IP, DNS, HTTP, Load Balancing

### OSI модель и TCP/IP

| Уровень OSI | Протоколы | Устройства | Что делает DevOps |
|-------------|-----------|------------|-------------------|
| 7. Application | HTTP/HTTPS, DNS, SSH | Nginx, Traefik | Настройка proxy, SSL |
| 6. Presentation | TLS/SSL | — | Сертификаты, mTLS |
| 5. Session | gRPC, WebSocket | — | Session persistence |
| 4. Transport | TCP, UDP | — | Port mapping, health checks |
| 3. Network | IP, ICMP | Router, VPC | CIDR, subnets, routing |
| 2. Data Link | Ethernet, MAC | Switch, Bridge | Docker networking |
| 1. Physical | — | Cables, NIC | — |

### IP-адресация и CIDR

```bash
# Полезные команды
ip addr show                          # IP адреса
ip route show                         # Таблица маршрутизации
ping -c 4 8.8.8.8                     # Проверка связи
traceroute -n google.com              # Путь до хоста
mtr google.com                        # Комбинированный трассинг

# CIDR разбивка
# /24 = 256 адресов (254 хоста)
# /16 = 65536 адресов
# /8 = 16M адресов
# /32 = 1 адрес (один хост)
```

### DNS для DevOps

```bash
# DNS записи
# A        → IPv4 адрес
# AAAA     → IPv6 адрес
# CNAME    → Алиас (имя → имя)
# MX       → Почтовый сервер
# TXT      → Текст (SPF, DKIM, verification)
# NS       → Nameserver
# SRV      → Service record

# DNS утилиты
dig example.com ANY +short
nslookup example.com
host example.com
whois example.com

# DNS over HTTPS
curl -H "accept: application/dns-json" \
  "https://cloudflare-dns.com/dns-query?name=example.com&type=A"

# Проверка DNSSEC
dig example.com +dnssec
```

### HTTP/HTTPS

```bash
# HTTP методы
GET     # Получить ресурс
POST    # Создать ресурс
PUT     # Полностью заменить
PATCH   # Частично обновить
DELETE  # Удалить

# HTTP статусы
1xx: 101 Switching Protocols (WebSocket)
2xx: 200 OK, 201 Created, 204 No Content
3xx: 301 Moved, 302 Found, 304 Not Modified
4xx: 400 Bad Request, 401 Unauthorized, 403 Forbidden, 404 Not Found, 429 Too Many Requests
5xx: 500 Internal, 502 Bad Gateway, 503 Unavailable, 504 Gateway Timeout

# curl для отладки
curl -v https://api.example.com          # Verbose (все заголовки)
curl -I https://example.com               # Только заголовки
curl -X POST -H "Content-Type: application/json" \
  -d '{"key":"value"}' https://api.example.com
curl -o /dev/null -s -w 'Total: %{time_total}s\n' https://example.com  # Тайминги
```

### Load Balancing

```bash
# Алгоритмы балансировки
# Round Robin          → По очереди
# Least Connections    → К наименее загруженному
# IP Hash             → По IP клиента (session stickiness)
# Weighted            → С весами серверов
# Random              → Случайный

# Настройка Nginx как Load Balancer
cat << 'EOF' > /etc/nginx/conf.d/load-balancer.conf
upstream backend {
    least_conn;                              # Алгоритм
    server app1.internal:8080 weight=3;      # Вес 3
    server app2.internal:8080 weight=2;      # Вес 2
    server app3.internal:8080 backup;        # Резервный
    keepalive 32;                            # Keepalive соединения
}

server {
    listen 80;
    listen [::]:80;

    location / {
        proxy_pass http://backend;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;

        # Health check
        health_check interval=5s fails=3 passes=2;
    }

    location /health {
        return 200 "OK";
        add_header Content-Type text/plain;
    }
}
EOF
```

### SSL/TLS

```bash
# Генерация self-signed (для разработки)
openssl req -x509 -nodes -days 365 \
  -newkey rsa:2048 \
  -keyout selfsigned.key \
  -out selfsigned.crt \
  -subj "/CN=localhost"

# Let's Encrypt (Certbot)
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d example.com -d www.example.com

# Проверка сертификата
openssl x509 -in cert.pem -text -noout
echo | openssl s_client -connect example.com:443 2>/dev/null | openssl x509 -dates
```

### Практические задания

1. Настройте Nginx reverse proxy для двух приложений на одном сервере
2. Напишите bash-скрипт для мониторинга HTTP-статуса сайтов
3. Настройте SSL через Let's Encrypt для вашего домена
4. Реализуйте health check endpoint и настройте load balancing
5. Проанализируйте HTTP-заголовки любого сайта через curl -v
COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: Основы DevOps и Linux',
            'slug' => 'quiz-devops-1-basics',
            'type' => 'quiz',
            'sort_order' => 3,
            'is_free' => true,
            'content' => json_encode([
                'quiz_title' => 'Тест: Основы DevOps и Linux',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что означает аббревиатура DevOps?', 'type' => 'single', 'options' => ['Development Operations', 'Development and Operations', 'Developer Operations', 'Deploy Operations'], 'correct_answer' => 1, 'explanation' => 'DevOps объединяет Development и Operations.', 'xp' => 5],
                    ['question' => 'Что такое DORA метрики?', 'type' => 'single', 'options' => ['Метрики производительности кода', 'DevOps метрики для оценки эффективности', 'Метрики безопасности', 'Облачные метрики'], 'correct_answer' => 1, 'explanation' => 'DORA метрики: частота деплоя, время до деплоя, MTTR, Change Failure Rate.', 'xp' => 10],
                    ['question' => 'Какой уровень OSI отвечает за HTTP?', 'type' => 'single', 'options' => ['4. Transport', '5. Session', '7. Application', '3. Network'], 'correct_answer' => 2, 'explanation' => 'HTTP работает на прикладном уровне (7) OSI.', 'xp' => 10],
                    ['question' => 'Какой флаг безопасного Bash-скрипта?', 'type' => 'single', 'options' => ['set -ex', 'set -euo pipefail', 'set -vx', 'set -o errexit'], 'correct_answer' => 1, 'explanation' => '-e (ошибка выхода), -u (необъявленная переменная), -o pipefail (ошибка в пайпе).', 'xp' => 10],
                    ['question' => 'Какая команда показывает слушающие порты?', 'type' => 'single', 'options' => ['netstat -an', 'ss -tlnp', 'lsof -i', 'Все варианты'], 'correct_answer' => 3, 'explanation' => 'Все три команды показывают слушающие порты.', 'xp' => 15],
                    ['question' => 'Что такое CIDR /24?', 'type' => 'single', 'options' => ['24 адреса', '256 адресов', '24 бита маски', '255.255.255.0'], 'correct_answer' => 2, 'explanation' => '/24 = 256 адресов, 254 хоста, маска 255.255.255.0', 'xp' => 10],
                    ['question' => 'Какой HTTP код означает "Not Found"?', 'type' => 'single', 'options' => ['400', '403', '404', '500'], 'correct_answer' => 2, 'explanation' => '404 Not Found — ресурс не найден.', 'xp' => 5],
                    ['question' => 'Что такое CALMS в DevOps?', 'type' => 'single', 'options' => ['Фреймворк управления', '5 столпов DevOps', 'Методология Agile', 'Инструмент CI/CD'], 'correct_answer' => 1, 'explanation' => 'CALMS: Culture, Automation, Lean, Measurement, Sharing.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 2: ПРОДВИНУТЫЙ GIT =====================
        [
            'title' => '2.1 Git Rebase, Cherry-pick, Hooks',
            'slug' => 'devops-2-1-git-pro',
            'type' => 'text',
            'sort_order' => 4,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Git Rebase, Cherry-pick, Hooks

### Git Rebase — переписывание истории

```bash
# Вместо merge используйте rebase для чистой истории
git checkout feature
git rebase main
# Применяет коммиты feature поверх main

# Интерактивный rebase
git rebase -i HEAD~5
# Команды внутри rebase:
# pick    — оставить коммит
# reword  — изменить сообщение
# edit    — остановиться для изменений
# squash  — объединить с предыдущим
# fixup   — объединить, отбросив сообщение
# drop    — удалить коммит

# Пример: объединить 3 мелких коммита в 1
git rebase -i HEAD~3
# pick    abc123 Добавить логин
# squash  def456 Исправить баг в логине
# squash  ghi789 Ещё фикс логина
```

### Cherry-pick — перенос отдельных коммитов

```bash
# Перенести конкретный коммит в другую ветку
git checkout release/v2
git cherry-pick abc123

# Перенести несколько коммитов
git cherry-pick abc123..def789

# Cherry-pick с сохранением авторства
git cherry-pick -x abc123  # Добавляет ссылку на исходный коммит
```

### Git Hooks — автоматизация на события Git

```bash
# Хуки живут в .git/hooks/
# pre-commit    — перед коммитом
# commit-msg    — проверка сообщения
# pre-push      — перед push
# post-merge    — после merge
# pre-receive   — на сервере перед приёмом

# Пример: pre-commit хук для линтинга
cat << 'EOF' > .git/hooks/pre-commit
#!/bin/bash
set -euo pipefail

echo "🔍 Running pre-commit checks..."

# Проверка на секреты
if grep -r "AWS_SECRET_ACCESS_KEY\|PRIVATE_KEY" --include="*.{py,js,yml,yaml,env}" .; then
    echo "❌ Найдены секреты в коде!"
    exit 1
fi

# Проверка YAML валидации
for file in $(git diff --cached --name-only | grep '\.ya?ml$'); do
    python3 -c "import yaml; yaml.safe_load(open('$file'))" || {
        echo "❌ Невалидный YAML: $file"
        exit 1
    }
done

echo "✅ Все проверки пройдены!"
EOF
chmod +x .git/hooks/pre-commit
```

### GitFlow стратегия ветвления

```bash
# Основные ветки
main        # Production-ready код
develop     # Интеграционная ветка

# Вспомогательные ветки
feature/*   # Новые функции (от develop)
release/*   # Подготовка релиза (от develop)
hotfix/*    # Срочные исправления (от main)

# GitFlow workflow
git flow init                     # Инициализация
git flow feature start user-auth  # Начать фичу
git flow feature finish user-auth # Завершить (вливает в develop)
git flow release start v1.2.0     # Начать релиз
git flow release finish v1.2.0    # Завершить (вливает в main и develop)
git flow hotfix start 1.2.1       # Начать hotfix
git flow hotfix finish 1.2.1      # Завершить (вливает в main и develop)
```

### GitHub CLI для DevOps

```bash
# Установка
gh auth login

# Работа с PR
gh pr create --title "Feature: Add auth" --body "Closes #42" --base develop
gh pr review --approve
gh pr merge --squash

# Работа с Actions
gh run list --limit 5
gh run watch
gh run download

# Управление репозиторием
gh repo create my-deploy-infra --public --template=org/deploy-template
gh repo clone org/infrastructure
gh secret set AWS_ACCESS_KEY_ID --org myorg
```

### Практические задания

1. Возьмите ветку feature с 5 коммитами и объедините их в 1 через squash
2. Настройте pre-commit хук для проверки форматирования Terraform
3. Реализуйте GitFlow в тестовом репозитории с feature/release/hotfix
4. Настройте GitHub CLI для автоматизации создания PR
5. Используйте cherry-pick для переноса hotfix из main в develop
COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: Продвинутый Git',
            'slug' => 'quiz-devops-2-git',
            'type' => 'quiz',
            'sort_order' => 5,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Продвинутый Git',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что делает git rebase?', 'type' => 'single', 'options' => ['Сливает ветки', 'Переписывает историю коммитов', 'Удаляет ветку', 'Создаёт коммит'], 'correct_answer' => 1, 'explanation' => 'Rebase переписывает историю, применяя коммиты поверх другой ветки.', 'xp' => 10],
                    ['question' => 'Какая команда rebase объединяет коммит с предыдущим?', 'type' => 'single', 'options' => ['fixup', 'squash', 'merge', 'reword'], 'correct_answer' => 1, 'explanation' => 'squash объединяет коммит с предыдущим, сохраняя оба сообщения.', 'xp' => 10],
                    ['question' => 'Что делает git cherry-pick?', 'type' => 'single', 'options' => ['Удаляет коммит', 'Переносит коммит в другую ветку', 'Создаёт новую ветку', 'Отменяет изменения'], 'correct_answer' => 1, 'explanation' => 'Cherry-pick переносит один или несколько коммитов в текущую ветку.', 'xp' => 15],
                    ['question' => 'Где живут Git хуки?', 'type' => 'single', 'options' => ['.git/hooks/', 'hooks/', '.github/hooks/', 'git/hooks/'], 'correct_answer' => 0, 'explanation' => 'Хуки находятся в .git/hooks/', 'xp' => 10],
                    ['question' => 'Какая ветка GitFlow для срочных исправлений?', 'type' => 'single', 'options' => ['feature/*', 'release/*', 'hotfix/*', 'develop'], 'correct_answer' => 2, 'explanation' => 'hotfix/* создаётся от main для срочных исправлений.', 'xp' => 10],
                    ['question' => 'Какой флаг GitHub CLI для создания PR?', 'type' => 'single', 'options' => ['gh pr new', 'gh pr create', 'gh pr open', 'gh pr submit'], 'correct_answer' => 1, 'explanation' => 'gh pr create создаёт Pull Request.', 'xp' => 10],
                    ['question' => 'Что делает git rebase -i?', 'type' => 'single', 'options' => ['Автоматический rebase', 'Интерактивный rebase', 'Отменяет rebase', 'Показывает историю'], 'correct_answer' => 1, 'explanation' => '-i = interactive mode, позволяет выбрать действия для каждого коммита.', 'xp' => 15],
                    ['question' => 'Какой хук запускается перед коммитом?', 'type' => 'single', 'options' => ['pre-commit', 'pre-push', 'post-commit', 'commit-msg'], 'correct_answer' => 0, 'explanation' => 'pre-commit запускается перед созданием коммита.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 3: DOCKER DEEP DIVE =====================
        [
            'title' => '3.1 Docker: архитектура, установка, основные команды',
            'slug' => 'devops-3-1-docker-basics',
            'type' => 'text',
            'sort_order' => 6,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Docker: архитектура, установка, основные команды

### Архитектура Docker

```
┌─────────────────────────────────────────────────┐
│  Client (CLI)                                    │
│  docker build / run / push / pull                │
└──────────────┬──────────────────────────────────┘
               │ REST API (Unix socket / TCP)
┌──────────────▼──────────────────────────────────┐
│  Docker Daemon (dockerd)                         │
│  ┌─────────────┐  ┌─────────────┐               │
│  │ Images      │  │ Containers  │               │
│  └─────────────┘  └─────────────┘               │
│  ┌─────────────┐  ┌─────────────┐               │
│  │ Volumes     │  │ Networks    │               │
│  └─────────────┘  └─────────────┘               │
└──────────────┬──────────────────────────────────┘
               │ containerd / runc
┌──────────────▼──────────────────────────────────┐
│  Container Runtime                               │
│  ┌──────┐ ┌──────┐ ┌──────┐                     │
│  │ C1   │ │ C2   │ │ C3   │                     │
│  └──────┘ └──────┘ └──────┘                     │
│  Namespaces (pid, net, mnt, user, ipc, uts)      │
│  Cgroups (CPU, memory, IO limits)                │
└─────────────────────────────────────────────────┘
```

### Установка Docker

```bash
# Ubuntu / Debian
curl -fsSL https://get.docker.com | bash
sudo usermod -aG docker $USER  # Выйти и зайти снова

# macOS — Docker Desktop
brew install --cask docker

# Windows — Docker Desktop (WSL2 backend)
# или через winget
winget install Docker.DockerDesktop

# Проверка
docker version
docker info
docker run hello-world
```

### Основные команды

```bash
# Images
docker pull nginx:alpine              # Скачать образ
docker images                          # Список образов
docker rmi nginx                       # Удалить образ
docker build -t myapp:1.0 .           # Собрать образ

# Containers
docker run -d --name web -p 80:80 nginx:alpine  # Запустить
docker ps -a                                      # Все контейнеры
docker stop web                                    # Остановить
docker start web                                   # Запустить остановленный
docker restart web                                 # Перезапустить
docker rm -f web                                   # Удалить с принуждением

# Inspection
docker logs -f web                    # Логи (follow)
docker exec -it web bash              # Войти в контейнер
docker inspect web                    # Детальная информация
docker stats                          # Статистика ресурсов
docker top web                        # Процессы в контейнере

# Cleanup
docker system prune -a --volumes      # Очистка всего
docker container prune                 # Удалить остановленные
docker image prune -a                  # Удалить неиспользуемые образы
```

### Dockerfile — создание образов

```dockerfile
# Начало: выбираем базовый образ
FROM node:20-alpine AS base

# Метаданные
LABEL maintainer="devops@example.com"
LABEL version="1.0.0"
LABEL description="Production Node.js API"

# Системные переменные
ENV NODE_ENV=production
ENV PORT=3000

# Создание непривилегированного пользователя
RUN addgroup -g 1001 -S appgroup && \
    adduser -S appuser -u 1001 -G appgroup

# Stage 1: Установка зависимостей
FROM base AS deps
WORKDIR /app
COPY package*.json ./
RUN npm ci --only=production && \
    npm cache clean --force

# Stage 2: Сборка
FROM base AS build
WORKDIR /app
COPY --from=deps /app/node_modules ./node_modules
COPY . .
RUN npm run build

# Stage 3: Production
FROM base AS production
WORKDIR /app
COPY --from=build /app/dist ./dist
COPY --from=build /app/node_modules ./node_modules
COPY package.json ./

# Security: непривилегированный пользователь
USER appuser

# Health check
HEALTHCHECK --interval=30s --timeout=3s --start-period=5s --retries=3 \
    CMD wget --no-verbose --tries=1 --spider http://localhost:${PORT}/health || exit 1

# Expose port
EXPOSE ${PORT}

# Entrypoint
CMD ["node", "dist/server.js"]
```

### Docker Hub и Registry

```bash
# Docker Hub
docker login -u username
docker tag myapp:1.0 username/myapp:1.0
docker push username/myapp:1.0

# GitHub Container Registry (GHCR)
docker tag myapp:1.0 ghcr.io/username/myapp:1.0
echo $GITHUB_TOKEN | docker login ghcr.io -u username --password-stdin
docker push ghcr.io/username/myapp:1.0

# AWS ECR
aws ecr get-login-password --region us-east-1 | \
    docker login --username AWS --password-stdin account.dkr.ecr.us-east-1.amazonaws.com
docker tag myapp:1.0 account.dkr.ecr.us-east-1.amazonaws.com/myapp:1.0
docker push account.dkr.ecr.us-east-1.amazonaws.com/myapp:1.0
```

### Оптимизация образов

```dockerfile
# ❌ Плохой образ: 1.2GB
FROM node:20
COPY . .
RUN npm install
EXPOSE 3000
CMD ["npm", "start"]

# ✅ Хороший образ: 150MB
FROM node:20-alpine AS builder
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build

FROM node:20-alpine AS production
WORKDIR /app
COPY --from=builder /app/dist ./dist
COPY --from=builder /app/node_modules ./node_modules
EXPOSE 3000
USER node
CMD ["node", "dist/server.js"]
```

### Практические задания

1. Напишите Dockerfile для приложения на любом языке с мультистейдж сборкой
2. Запустите приложение с локальным томом для hot-reload
3. Настройте health check и попробуйте docker events
4. Соберите образ < 50MB для Go/Node.js приложения
5. Опубликуйте образ в Docker Hub или GHCR
COURSE_DATA,
        ],
        [
            'title' => '3.2 Docker Compose: multi-service архитектура',
            'slug' => 'devops-3-2-docker-compose',
            'type' => 'text',
            'sort_order' => 7,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Docker Compose: multi-service архитектура

### Что такое Docker Compose

Docker Compose — инструмент для определения и запуска multi-container Docker приложений. Вся конфигурация в одном YAML-файле.

### Полный пример: микросервисное приложение

```yaml
# docker-compose.yml
version: "3.9"

x-logging: &default-logging
  driver: "json-file"
  options:
    max-size: "10m"
    max-file: "3"

services:
  # API Gateway
  gateway:
    image: nginx:alpine
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - ./nginx/nginx.conf:/etc/nginx/nginx.conf:ro
      - ./nginx/ssl:/etc/nginx/ssl:ro
    depends_on:
      api:
        condition: service_healthy
    networks:
      - frontend
    logging: *default-logging
    restart: unless-stopped

  # API Service
  api:
    build:
      context: ./api
      target: production
      args:
        - NODE_ENV=production
    environment:
      - NODE_ENV=production
      - DB_HOST=postgres
      - DB_PORT=5432
      - DB_NAME=${DB_NAME:-myapp}
      - DB_USER=${DB_USER:-app}
      - DB_PASSWORD=${DB_PASSWORD:?DB_PASSWORD required}
      - REDIS_URL=redis://redis:6379
      - JWT_SECRET=${JWT_SECRET:?JWT_SECRET required}
    depends_on:
      postgres:
        condition: service_healthy
      redis:
        condition: service_started
    healthcheck:
      test: ["CMD", "wget", "--spider", "http://localhost:3000/health"]
      interval: 30s
      timeout: 5s
      retries: 3
      start_period: 10s
    volumes:
      - api_uploads:/app/uploads
    networks:
      - frontend
      - backend
    logging: *default-logging
    restart: unless-stopped
    deploy:
      resources:
        limits:
          cpus: "1"
          memory: 512M
        reservations:
          cpus: "0.25"
          memory: 256M

  # PostgreSQL
  postgres:
    image: postgres:16-alpine
    environment:
      POSTGRES_DB: ${DB_NAME:-myapp}
      POSTGRES_USER: ${DB_USER:-app}
      POSTGRES_PASSWORD: ${DB_PASSWORD:?DB_PASSWORD required}
    volumes:
      - postgres_data:/var/lib/postgresql/data
      - ./db/init:/docker-entrypoint-initdb.d
    healthcheck:
      test: ["CMD-SHELL", "pg_isready -U app -d myapp"]
      interval: 10s
      timeout: 5s
      retries: 5
    networks:
      - backend
    logging: *default-logging
    restart: unless-stopped
    deploy:
      resources:
        limits:
          memory: 1G

  # Redis
  redis:
    image: redis:7-alpine
    command: >
      redis-server
      --appendonly yes
      --requirepass ${REDIS_PASSWORD:-}
    volumes:
      - redis_data:/data
    healthcheck:
      test: ["CMD", "redis-cli", "ping"]
      interval: 10s
      timeout: 5s
      retries: 5
    networks:
      - backend
    logging: *default-logging
    restart: unless-stopped

  # Prometheus
  prometheus:
    image: prom/prometheus:latest
    volumes:
      - ./monitoring/prometheus.yml:/etc/prometheus/prometheus.yml
      - prometheus_data:/prometheus
    command:
      - "--config.file=/etc/prometheus/prometheus.yml"
      - "--storage.tsdb.path=/prometheus"
      - "--web.console.libraries=/usr/share/prometheus/console_libraries"
      - "--web.console.templates=/usr/share/prometheus/consoles"
    ports:
      - "9090:9090"
    networks:
      - monitoring
    restart: unless-stopped

  # Grafana
  grafana:
    image: grafana/grafana:latest
    environment:
      - GF_SECURITY_ADMIN_PASSWORD=${GRAFANA_PASSWORD:-admin}
      - GF_INSTALL_PLUGINS=grafana-clock-panel
    volumes:
      - grafana_data:/var/lib/grafana
      - ./monitoring/grafana/dashboards:/etc/grafana/provisioning/dashboards
      - ./monitoring/grafana/datasources:/etc/grafana/provisioning/datasources
    ports:
      - "3000:3000"
    depends_on:
      - prometheus
    networks:
      - monitoring
    restart: unless-stopped

  # Backup service
  backup:
    image: alpine:latest
    volumes:
      - postgres_data:/data:ro
      - ./backups:/backups
    command: >
      sh -c "
        apk add --no-cache postgresql-client &&
        while true; do
          pg_dump postgresql://$$DB_USER:$$DB_PASSWORD@postgres:5432/$$DB_NAME > /backups/db_$(date +%Y%m%d_%H%M%S).sql &&
          find /backups -name '*.sql' -mtime +7 -delete &&
          sleep 86400
        done
      "
    environment:
      - DB_USER=${DB_USER:-app}
      - DB_PASSWORD=${DB_PASSWORD:?required}
      - DB_NAME=${DB_NAME:-myapp}
    depends_on:
      postgres:
        condition: service_healthy
    networks:
      - backend
    restart: unless-stopped

volumes:
  postgres_data:
    driver: local
    driver_opts:
      type: none
      device: /data/postgres
      o: bind
  redis_data:
  api_uploads:
  prometheus_data:
  grafana_data:

networks:
  frontend:
  backend:
    internal: true  # Не доступна извне
  monitoring:
```

### Переменные окружения (.env)

```bash
# .env файл — не коммитить!
DB_NAME=myapp_prod
DB_USER=app_user
DB_PASSWORD=SuperSecret123!
JWT_SECRET=another-secret-key
REDIS_PASSWORD=redis-secret

# .env.example — коммитить!
DB_NAME=myapp_dev
DB_USER=app
DB_PASSWORD=changeme
JWT_SECRET=change-this-secret
```

### Команды Compose

```bash
# Запуск
docker compose up -d                    # Запустить все сервисы
docker compose up -d api postgres       # Запустить конкретные
docker compose --profile monitoring up -d  # Только профиль monitoring

# Остановка
docker compose down                     # Остановить и удалить сети
docker compose down -v                  # Ещё и volumes!
docker compose stop                     # Остановить без удаления

# Логи
docker compose logs -f api              # Логи сервиса
docker compose logs --tail=100 -f       # Последние 100 строк

# Выполнение команд
docker compose exec api bash
docker compose run --rm api npm test

# Масштабирование
docker compose up -d --scale api=3

# Сборка
docker compose build                    # Пересобрать все образы
docker compose build --no-cache api     # Без кэша
docker compose pull                     # Обновить образы
```

### Production Override

```yaml
# docker-compose.override.yml — для разработки
services:
  api:
    build:
      target: development
    volumes:
      - ./api/src:/app/src

# docker-compose.prod.yml — для продакшна
services:
  api:
    restart: always
    deploy:
      resources:
        limits:
          memory: 512M

# Запуск с override
docker compose -f docker-compose.yml -f docker-compose.prod.yml up -d
```

### Практические задания

1. Создайте docker-compose.yml для LEMP стека (Nginx + PHP-FPM + MySQL)
2. Добавьте сервис мониторинга (Prometheus + Grafana) в compose
3. Настройте health check для всех сервисов
4. Реализуйте backup сервис для PostgreSQL
5. Создайте production-версию compose с лимитами ресурсов
COURSE_DATA,
        ],
        [
            'title' => '3.3 Docker Networking и Volumes',
            'slug' => 'devops-3-3-docker-networking',
            'type' => 'text',
            'sort_order' => 8,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Docker Networking и Volumes

### Docker Networks

```bash
# Типы сетей
bridge    # По умолчанию, изолированная сеть на хосте
host      # Контейнер использует сеть хоста (без изоляции)
overlay   # Для Swarm кластера,跨 хосты
macvlan   # Контейнер имеет MAC-адрес, как физическое устройство
none      # Без сети (только loopback)

# Управление сетями
docker network create --driver bridge \
  --subnet 172.20.0.0/16 \
  --gateway 172.20.0.1 \
  --ip-range 172.20.5.0/24 \
  --label "env=prod" \
  mynetwork

docker network ls
docker network inspect mynetwork
docker network connect mynetwork container1
docker network disconnect mynetwork container2
docker network prune  # Удалить неиспользуемые
```

### Docker Volumes

```bash
# Типы монтирования
# 1. Volumes — управляются Docker (/var/lib/docker/volumes/)
docker volume create app-data
docker volume ls
docker volume inspect app-data
docker volume rm app-data
docker volume prune  # Удалить неиспользуемые

# 2. Bind mounts — любая директория на хосте
docker run -v /host/path:/container/path ...

# 3. tmpfs — в памяти (для секретов)
docker run --tmpfs /app/tmp:size=100M ...

# Volume drivers
docker volume create --driver local \
  --opt type=nfs \
  --opt o=addr=10.0.0.1,rw \
  --opt device=:/shared/data \
  nfs-volume

docker volume create --driver vieux/sshfs \
  --opt sshcmd=user@10.0.0.1:/remote/path \
  --opt password=secret \
  ssh-volume

docker volume create --driver rexray/ebs \
  --opt size=100 \
  --opt volumetype=gp2 \
  aws-ebs-volume
```

### Docker Network Security

```bash
# Изоляция сетей
docker network create --internal backend  # Нет доступа к интернету
docker network create --attachable frontend

# Container 1 — только backend
docker run --network backend db

# Container 2 — frontend + backend
docker run --network frontend web
docker network connect backend web

# Network Policies (docker compose)
networks:
  backend:
    internal: true
    ipam:
      config:
        - subnet: 172.20.0.0/16
          gateway: 172.20.0.1
  frontend:
    driver: bridge
```

### Практические задания

1. Создайте две Docker-сети (frontend/backend) и подключите контейнеры
2. Настройте NFS volume для общего хранилища между хостами
3. Реализуйте backup стратегию с volume mounts
4. Протестируйте изоляцию через internal network
5. Настройте bind mount для разработки и volume для продакшна
COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: Docker',
            'slug' => 'quiz-devops-3-docker',
            'type' => 'quiz',
            'sort_order' => 9,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Docker',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое Dockerfile?', 'type' => 'single', 'options' => ['Файл конфигурации сети', 'Инструкция для сборки образа', 'Файл для запуска контейнера', 'Файл с переменными'], 'correct_answer' => 1, 'explanation' => 'Dockerfile содержит инструкции для сборки Docker-образа.', 'xp' => 5],
                    ['question' => 'Какой драйвер сети Docker используется по умолчанию?', 'type' => 'single', 'options' => ['host', 'bridge', 'overlay', 'none'], 'correct_answer' => 1, 'explanation' => 'Bridge — сетевой драйвер по умолчанию.', 'xp' => 5],
                    ['question' => 'Чем отличается volume от bind mount?', 'type' => 'single', 'options' => ['Volume быстрее', 'Volume управляется Docker', 'Bind mount безопаснее', 'Ничем'], 'correct_answer' => 1, 'explanation' => 'Volumes управляются Docker, bind mounts — любая директория на хосте.', 'xp' => 10],
                    ['question' => 'Что делает директива HEALTHCHECK?', 'type' => 'single', 'options' => ['Проверяет версию', 'Проверяет здоровье контейнера', 'Шифрует трафик', 'Лимитирует CPU'], 'correct_answer' => 1, 'explanation' => 'HEALTHCHECK определяет команду для проверки работоспособности контейнера.', 'xp' => 10],
                    ['question' => 'Как уменьшить размер Docker-образа?', 'type' => 'single', 'options' => ['Использовать alpine', 'Мультистейдж сборка', '.dockerignore', 'Все варианты'], 'correct_answer' => 3, 'explanation' => 'Все перечисленные методы уменьшают размер образа.', 'xp' => 15],
                    ['question' => 'Что делает docker compose down -v?', 'type' => 'single', 'options' => ['Останавливает сервисы', 'Удаляет volumes', 'Останавливает и удаляет volumes', 'Удаляет образы'], 'correct_answer' => 2, 'explanation' => '-v удаляет volumes вместе с остановкой контейнеров.', 'xp' => 10],
                    ['question' => 'Какой тип сети позволяет контейнерам на разных хостах общаться?', 'type' => 'single', 'options' => ['bridge', 'host', 'overlay', 'macvlan'], 'correct_answer' => 2, 'explanation' => 'Overlay сеть работает через Swarm кластер, соединяя контейнеры на разных хостах.', 'xp' => 15],
                    ['question' => 'Как передать переменную окружения в контейнер?', 'type' => 'single', 'options' => ['--env VAR=value', '-e VAR=value', 'environment:', 'Все варианты'], 'correct_answer' => 3, 'explanation' => 'Все три способа работают: \'--env\', \'-e\', и \'environment:\' в compose.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 4: KUBERNETES =====================
        [
            'title' => '4.1 Архитектура Kubernetes: Control Plane, Nodes, Pods',
            'slug' => 'devops-4-1-k8s-architecture',
            'type' => 'text',
            'sort_order' => 10,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Архитектура Kubernetes: Control Plane, Nodes, Pods

### Что такое Kubernetes

Kubernetes (K8s) — система для автоматизации развёртывания, масштабирования и управления контейнерами. Разработана Google, теперь управляется CNCF.

### Архитектура

```
┌─────────────────────────────────────────────────────┐
│                 Control Plane (Master)               │
│  ┌──────────┐ ┌──────────┐ ┌──────────┐             │
│  │ API Server│ │ Scheduler│ │Controller│             │
│  │ (kube-    │ │ (kube-   │ │ Manager  │             │
│  │ apiserver)│ │ scheduler│ │          │             │
│  └────┬─────┘ └──────────┘ └──────────┘             │
│       │                                              │
│  ┌────▼─────┐  ┌──────────┐                         │
│  │  etcd    │  │Cloud     │                         │
│  │(key-value│  │Controller│                         │
│  │  store)  │  │          │                         │
│  └──────────┘  └──────────┘                         │
└──────────────────────┬──────────────────────────────┘
                       │
┌──────────────────────▼──────────────────────────────┐
│                    Worker Node 1                     │
│  ┌───────────────────────────────────────────────┐  │
│  │  kubelet (агент узла)                         │  │
│  │  kube-proxy (сетевой прокси)                  │  │
│  │  Container Runtime (containerd / CRI-O)       │  │
│  └───────────────────────────────────────────────┘  │
│  ┌──────────┐ ┌──────────┐ ┌──────────┐            │
│  │  Pod     │ │  Pod     │ │  Pod     │            │
│  │ ┌──────┐ │ │ ┌──────┐ │ │ ┌──────┐ │            │
│  │ │Container│ │ │Container│ │ │Container│          │
│  │ └──────┘ │ │ └──────┘ │ │ └──────┘ │            │
│  └──────────┘ └──────────┘ └──────────┘            │
└─────────────────────────────────────────────────────┘
```

### Установка и инструменты

```bash
# Установка kubectl
curl -LO "https://dl.k8s.io/release/$(curl -L -s https://dl.k8s.io/release/stable.txt)/bin/linux/amd64/kubectl"
chmod +x kubectl && sudo mv kubectl /usr/local/bin/

# Minikube (локальный K8s)
curl -LO https://storage.googleapis.com/minikube/releases/latest/minikube-linux-amd64
sudo install minikube-linux-amd64 /usr/local/bin/minikube

# Запуск Minikube
minikube start --cpus=4 --memory=8g --disk-size=20g
minikube status
kubectl cluster-info
kubectl get nodes

# Kind (Kubernetes in Docker)
brew install kind
kind create cluster --config kind-config.yaml
kind get clusters
kubectl cluster-info --context kind-kind
```

### Основные объекты Kubernetes

```yaml
# Pod — минимальная единица
apiVersion: v1
kind: Pod
metadata:
  name: nginx-pod
  labels:
    app: nginx
    env: dev
spec:
  containers:
    - name: nginx
      image: nginx:alpine
      ports:
        - containerPort: 80
      resources:
        requests:
          cpu: "100m"
          memory: "128Mi"
        limits:
          cpu: "500m"
          memory: "256Mi"
      readinessProbe:
        httpGet:
          path: /
          port: 80
        initialDelaySeconds: 5
        periodSeconds: 10
      livenessProbe:
        httpGet:
          path: /
          port: 80
        initialDelaySeconds: 15
        periodSeconds: 20
```

### kubectl — основные команды

```bash
# Работа с Pods
kubectl get pods -o wide                    # Список подов
kubectl get pods -w                         # Watch (слежение)
kubectl describe pod nginx-pod              # Детали
kubectl logs nginx-pod                      # Логи
kubectl logs -f nginx-pod                   # Логи (follow)
kubectl exec -it nginx-pod -- /bin/sh       # Войти в под

# Работа с ресурсами
kubectl get all                             # Всё в namespace
kubectl get nodes -o json                   # JSON вывод
kubectl api-resources                       # Список всех ресурсов
kubectl explain pod.spec.containers         # Документация

# Управление
kubectl apply -f pod.yaml                   # Создать/обновить
kubectl delete pod nginx-pod                # Удалить
kubectl delete -f pod.yaml                  # Удалить из файла
kubectl port-forward pod/nginx-pod 8080:80  # Проброс порта

# Namespaces
kubectl get namespaces
kubectl create namespace production
kubectl config set-context --current --namespace=production
```

### Практические задания

1. Установите Minikube или Kind локально
2. Создайте Pod с Nginx и пробросьте порт на localhost
3. Настройте readinessProbe и livenessProbe
4. Используйте kubectl describe для диагностики пода
5. Создайте Namespace для разных окружений
COURSE_DATA,
        ],
        [
            'title' => '4.2 Deployments, Services, ConfigMaps, Secrets',
            'slug' => 'devops-4-2-deployments-services',
            'type' => 'text',
            'sort_order' => 11,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Deployments, Services, ConfigMaps, Secrets

### Deployment — управление Pod'ами

```yaml
# deployment.yaml
apiVersion: apps/v1
kind: Deployment
metadata:
  name: myapp
  labels:
    app: myapp
    version: "1.0"
spec:
  replicas: 3
  revisionHistoryLimit: 10
  strategy:
    type: RollingUpdate
    rollingUpdate:
      maxSurge: 1
      maxUnavailable: 0  # Zero-downtime деплой
  selector:
    matchLabels:
      app: myapp
  template:
    metadata:
      labels:
        app: myapp
        version: "1.0"
    spec:
      containers:
        - name: app
          image: myapp:1.0
          imagePullPolicy: Always
          ports:
            - containerPort: 3000
              name: http
          envFrom:
            - configMapRef:
                name: app-config
            - secretRef:
                name: app-secrets
          resources:
            requests:
              cpu: "100m"
              memory: "128Mi"
            limits:
              cpu: "500m"
              memory: "512Mi"
          volumeMounts:
            - name: data
              mountPath: /app/data
          livenessProbe:
            httpGet:
              path: /healthz
              port: 3000
            initialDelaySeconds: 30
            periodSeconds: 10
          readinessProbe:
            httpGet:
              path: /ready
              port: 3000
            initialDelaySeconds: 5
            periodSeconds: 5
      volumes:
        - name: data
          persistentVolumeClaim:
            claimName: app-data-pvc
      affinity:
        podAntiAffinity:
          preferredDuringSchedulingIgnoredDuringExecution:
            - weight: 100
              podAffinityTerm:
                labelSelector:
                  matchExpressions:
                    - key: app
                      operator: In
                      values:
                        - myapp
                topologyKey: kubernetes.io/hostname
```

### Service — сетевой доступ

```yaml
# service.yaml
apiVersion: v1
kind: Service
metadata:
  name: myapp-service
  labels:
    app: myapp
spec:
  type: ClusterIP  # Внутри кластера
  ports:
    - port: 80
      targetPort: 3000
      protocol: TCP
      name: http
  selector:
    app: myapp

---
# LoadBalancer — внешний доступ
apiVersion: v1
kind: Service
metadata:
  name: myapp-lb
spec:
  type: LoadBalancer
  ports:
    - port: 443
      targetPort: 3000
      name: https
  selector:
    app: myapp

---
# NodePort — доступ по порту ноды
apiVersion: v1
kind: Service
metadata:
  name: myapp-nodeport
spec:
  type: NodePort
  ports:
    - port: 80
      nodePort: 30080
      targetPort: 3000
  selector:
    app: myapp
```

### ConfigMap — конфигурация

```yaml
# configmap.yaml
apiVersion: v1
kind: ConfigMap
metadata:
  name: app-config
data:
  # Ключ-значение
  NODE_ENV: "production"
  LOG_LEVEL: "info"
  API_URL: "https://api.example.com"
  # Многострочный конфиг
  app.conf: |
    server {
      listen 80;
      server_name example.com;
      location / {
        proxy_pass http://localhost:3000;
      }
    }
```

### Secrets — секреты

```yaml
# secret.yaml (base64 encoded)
apiVersion: v1
kind: Secret
metadata:
  name: app-secrets
type: Opaque
data:
  DB_PASSWORD: c3VwZXJzZWNyZXQ=  # base64("supersecret")
  API_KEY: YWJjMTIzNDU2

---
# Внешние секреты (External Secrets Operator)
apiVersion: external-secrets.io/v1beta1
kind: ExternalSecret
metadata:
  name: vault-secrets
spec:
  refreshInterval: "1h"
  secretStoreRef:
    name: vault-backend
    kind: SecretStore
  target:
    name: app-secrets
    deletionPolicy: Delete
  data:
    - secretKey: DB_PASSWORD
      remoteRef:
        key: secret/data/myapp/production
        property: db_password
    - secretKey: API_KEY
      remoteRef:
        key: secret/data/myapp/production
        property: api_key
```

### Ingress — доступ к сервисам

```yaml
# ingress.yaml
apiVersion: networking.k8s.io/v1
kind: Ingress
metadata:
  name: myapp-ingress
  annotations:
    cert-manager.io/cluster-issuer: "letsencrypt-prod"
    nginx.ingress.kubernetes.io/ssl-redirect: "true"
    nginx.ingress.kubernetes.io/proxy-body-size: "50m"
spec:
  ingressClassName: nginx
  tls:
    - hosts:
        - app.example.com
        - api.example.com
      secretName: example-tls
  rules:
    - host: app.example.com
      http:
        paths:
          - path: /
            pathType: Prefix
            backend:
              service:
                name: frontend-service
                port:
                  number: 80
    - host: api.example.com
      http:
        paths:
          - path: /api
            pathType: Prefix
            backend:
              service:
                name: api-service
                port:
                  number: 3000
```

### Helm — пакетный менеджер

```bash
# Установка Helm
curl https://raw.githubusercontent.com/helm/helm/main/scripts/get-helm-3 | bash

# Основные команды
helm repo add bitnami https://charts.bitnami.com/bitnami
helm repo update
helm search repo nginx

# Установка чарта
helm install my-nginx bitnami/nginx --version 18.0.0 \
  --namespace nginx --create-namespace

# Создание своего чарта
helm create myapp-chart
# Структура:
# myapp-chart/
# ├── Chart.yaml          # Метаданные
# ├── values.yaml         # Значения по умолчанию
# ├── templates/
# │   ├── deployment.yaml
# │   ├── service.yaml
# │   ├── ingress.yaml
# │   ├── _helpers.tpl    # Вспомогательные функции
# │   └── NOTES.txt       # Инструкции после установки
# └── charts/             # Зависимости

# Установка своего чарта
helm install myapp ./myapp-chart \
  --set image.tag=1.0.0 \
  --set replicaCount=3 \
  --values prod-values.yaml

# Обновление
helm upgrade myapp ./myapp-chart --set image.tag=1.0.1

# Откат
helm rollback myapp 1

# Удаление
helm uninstall myapp
```

### Практические задания

1. Создайте Deployment для API: 3 реплики, RollingUpdate, health checks
2. Настройте Service ClusterIP + Ingress с TLS
3. Создайте ConfigMap и Secret и подключите их к Pod'ам
4. Установите Nginx Ingress Controller через Helm
5. Напишите свой Helm chart для микросервиса
COURSE_DATA,
        ],
        [
            'title' => '4.3 Kubernetes: мониторинг, логирование, масштабирование',
            'slug' => 'devops-4-3-k8s-monitoring',
            'type' => 'text',
            'sort_order' => 12,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Kubernetes: мониторинг, логирование, масштабирование

### Prometheus Stack (kube-prometheus-stack)

```bash
# Установка через Helm
helm repo add prometheus-community https://prometheus-community.github.io/helm-charts
helm repo update

helm install prometheus prometheus-community/kube-prometheus-stack \
  --namespace monitoring --create-namespace \
  --set grafana.adminPassword=admin123 \
  --set prometheus.prometheusSpec.scrapeInterval=30s

# Проброс порта до Grafana
kubectl port-forward -n monitoring svc/prometheus-grafana 3000:80

# Проброс порта до Prometheus
kubectl port-forward -n monitoring svc/prometheus-kube-prometheus-prometheus 9090:9090
```

### Prometheus — ServiceMonitor

```yaml
# Создаём ServiceMonitor для сбора метрик с приложения
apiVersion: monitoring.coreos.com/v1
kind: ServiceMonitor
metadata:
  name: myapp-monitor
  namespace: monitoring
  labels:
    release: prometheus
spec:
  selector:
    matchLabels:
      app: myapp
  namespaceSelector:
    matchNames:
      - default
  endpoints:
    - port: http
      path: /metrics
      interval: 15s
```

### Horizontal Pod Autoscaler (HPA)

```yaml
# hpa.yaml
apiVersion: autoscaling/v2
kind: HorizontalPodAutoscaler
metadata:
  name: myapp-hpa
spec:
  scaleTargetRef:
    apiVersion: apps/v1
    kind: Deployment
    name: myapp
  minReplicas: 2
  maxReplicas: 10
  metrics:
    - type: Resource
      resource:
        name: cpu
        target:
          type: Utilization
          averageUtilization: 70
    - type: Resource
      resource:
        name: memory
        target:
          type: Utilization
          averageUtilization: 80
  behavior:
    scaleUp:
      stabilizationWindowSeconds: 60
      policies:
        - type: Pods
          value: 2
          periodSeconds: 60
    scaleDown:
      stabilizationWindowSeconds: 300
      policies:
        - type: Pods
          value: 1
          periodSeconds: 120
```

### Vertical Pod Autoscaler (VPA)

```yaml
# vpa.yaml
apiVersion: autoscaling.k8s.io/v1
kind: VerticalPodAutoscaler
metadata:
  name: myapp-vpa
spec:
  targetRef:
    apiVersion: apps/v1
    kind: Deployment
    name: myapp
  updatePolicy:
    updateMode: Auto  # Auto, Initial, Off
  resourcePolicy:
    containerPolicies:
      - containerName: "*"
        minAllowed:
          cpu: "50m"
          memory: "64Mi"
        maxAllowed:
          cpu: "2"
          memory: "2Gi"
```

### Cluster Autoscaler

```bash
# AWS EKS
kubectl apply -f https://raw.githubusercontent.com/kubernetes/autoscaler/master/cluster-autoscaler/cloudprovider/aws/examples/cluster-autoscaler-autodiscover.yaml

# Установка через Helm
helm repo add autoscaler https://kubernetes.github.io/autoscaler
helm install cluster-autoscaler autoscaler/cluster-autoscaler \
  --namespace kube-system \
  --set autoDiscovery.clusterName=my-cluster \
  --set awsRegion=us-east-1
```

### Loki + Grafana для логов

```bash
# Установка Loki Stack
helm repo add grafana https://grafana.github.io/helm-charts
helm repo update

helm install loki grafana/loki-stack \
  --namespace logging --create-namespace \
  --set promtail.enabled=true \
  --set grafana.enabled=true \
  --set grafana.adminPassword=admin
```

### Практические задания

1. Установите kube-prometheus-stack через Helm
2. Настройте HPA для микросервиса (CPU 70%)
3. Создайте Grafana dashboard для вашего приложения
4. Установите Loki для сбора логов
5. Настройте алерты в Alertmanager
COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: Kubernetes',
            'slug' => 'quiz-devops-4-k8s',
            'type' => 'quiz',
            'sort_order' => 13,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Kubernetes',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что такое Pod в Kubernetes?', 'type' => 'single', 'options' => ['Группа контейнеров', 'Сервис', 'Деплой', 'Узел кластера'], 'correct_answer' => 0, 'explanation' => 'Pod — это наименьшая единица в K8s, содержащая один или несколько контейнеров.', 'xp' => 5],
                    ['question' => 'Какой компонент является brain\'ом кластера K8s?', 'type' => 'single', 'options' => ['kubelet', 'API Server', 'etcd', 'Scheduler'], 'correct_answer' => 1, 'explanation' => 'API Server — центральный компонент, через который проходят все запросы к кластеру.', 'xp' => 10],
                    ['question' => 'Что делает Service типа ClusterIP?', 'type' => 'single', 'options' => ['Дает доступ извне', 'Внутренний IP в кластере', 'Балансирует нагрузку', 'Шифрует трафик'], 'correct_answer' => 1, 'explanation' => 'ClusterIP — это внутренний IP, доступный только внутри кластера Kubernetes.', 'xp' => 10],
                    ['question' => 'Что такое Helm?', 'type' => 'single', 'options' => ['CI система', 'Пакетный менеджер для K8s', 'Мониторинг', 'Сеть'], 'correct_answer' => 1, 'explanation' => 'Helm — пакетный менеджер для Kubernetes (чарты).', 'xp' => 10],
                    ['question' => 'Как называется стратегия обновления без даунтайма?', 'type' => 'single', 'options' => ['Recreate', 'RollingUpdate', 'BlueGreen', 'Canary'], 'correct_answer' => 1, 'explanation' => 'RollingUpdate постепенно заменяет поды без остановки сервиса.', 'xp' => 15],
                    ['question' => 'Что делает HorizontalPodAutoscaler?', 'type' => 'single', 'options' => ['Меняет размер нод', 'Меняет количество подов', 'Меняет ресурсы подов', 'Меняет версию'], 'correct_answer' => 1, 'explanation' => 'HPA автоматически меняет количество реплик Deployment.', 'xp' => 10],
                    ['question' => 'Какой ресурс K8s отвечает за внешний доступ к сервисам?', 'type' => 'single', 'options' => ['Service', 'Ingress', 'ConfigMap', 'Pod'], 'correct_answer' => 1, 'explanation' => 'Ingress управляет внешним доступом к сервисам (HTTP/HTTPS).', 'xp' => 10],
                    ['question' => 'Что хранится в etcd?', 'type' => 'single', 'options' => ['Контейнеры', 'Состояние кластера', 'Логи', 'Метрики'], 'correct_answer' => 1, 'explanation' => 'etcd — распределенное key-value хранилище состояния кластера K8s.', 'xp' => 15],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 5: INFRASTRUCTURE AS CODE =====================
        [
            'title' => '5.1 Terraform: Infrastructure as Code, AWS провайдеры, State',
            'slug' => 'devops-5-1-terraform',
            'type' => 'text',
            'sort_order' => 14,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Terraform: Infrastructure as Code, AWS провайдеры, State

### Что такое Terraform

Terraform от HashiCorp — инструмент Infrastructure as Code, позволяющий описывать, создавать и управлять инфраструктурой через декларативные конфигурации.

### Основные концепции

```
Terraform Workflow:
1. Write  — пишем конфигурацию (.tf файлы)
2. Plan   — смотрим что изменится (terraform plan)
3. Apply  — применяем изменения (terraform apply)
4. Destroy— уничтожаем (terraform destroy)

Жизненный цикл ресурса:
create → update → read → delete
         (in-place)      (re-create)
```

### Установка

```bash
# Установка
wget -O- https://apt.releases.hashicorp.com/gpg | gpg --dearmor | sudo tee /usr/share/keyrings/hashicorp-archive-keyring.gpg
echo "deb [signed-by=/usr/share/keyrings/hashicorp-archive-keyring.gpg] https://apt.releases.hashicorp.com $(lsb_release -cs) main" | sudo tee /etc/apt/sources.list.d/hashicorp.list
sudo apt update && sudo apt install terraform

# tfenv (как nvm для Terraform)
git clone https://github.com/tfutils/tfenv.git ~/.tfenv
echo 'export PATH="$HOME/.tfenv/bin:$PATH"' >> ~/.bashrc
tfenv install latest
tfenv use latest
```

### Полный пример: AWS VPC + EC2 + RDS

```hcl
# providers.tf
terraform {
  required_version = ">= 1.5.0"
  required_providers {
    aws = {
      source  = "hashicorp/aws"
      version = "~> 5.0"
    }
  }
  backend "s3" {
    bucket         = "myapp-terraform-state"
    key            = "production/terraform.tfstate"
    region         = "us-east-1"
    encrypt        = true
    dynamodb_table = "terraform-locks"
  }
}

provider "aws" {
  region = var.aws_region
  default_tags {
    tags = {
      Environment = var.environment
      Project     = "myapp"
      ManagedBy   = "Terraform"
    }
  }
}

# variables.tf
variable "aws_region" {
  description = "AWS region"
  type        = string
  default     = "us-east-1"
}

variable "environment" {
  description = "Environment name"
  type        = string
  validation {
    condition     = contains(["dev", "staging", "production"], var.environment)
    error_message = "Must be dev, staging, or production."
  }
}

variable "vpc_cidr" {
  description = "VPC CIDR block"
  type        = string
  default     = "10.0.0.0/16"
}

# vpc.tf
resource "aws_vpc" "main" {
  cidr_block           = var.vpc_cidr
  enable_dns_hostnames = true
  enable_dns_support   = true

  tags = {
    Name = "${var.environment}-vpc"
  }
}

resource "aws_subnet" "public" {
  count             = 3
  vpc_id            = aws_vpc.main.id
  cidr_block        = cidrsubnet(var.vpc_cidr, 8, count.index)
  availability_zone = data.aws_availability_zones.available.names[count.index]

  map_public_ip_on_launch = true

  tags = {
    Name = "${var.environment}-public-${count.index}"
    Tier = "Public"
  }
}

resource "aws_subnet" "private" {
  count             = 3
  vpc_id            = aws_vpc.main.id
  cidr_block        = cidrsubnet(var.vpc_cidr, 8, count.index + 3)
  availability_zone = data.aws_availability_zones.available.names[count.index]

  tags = {
    Name = "${var.environment}-private-${count.index}"
    Tier = "Private"
  }
}

# security_groups.tf
resource "aws_security_group" "web" {
  name        = "${var.environment}-web-sg"
  description = "Web server security group"
  vpc_id      = aws_vpc.main.id

  ingress {
    description = "HTTP from internet"
    from_port   = 80
    to_port     = 80
    protocol    = "tcp"
    cidr_blocks = ["0.0.0.0/0"]
  }

  ingress {
    description = "HTTPS from internet"
    from_port   = 443
    to_port     = 443
    protocol    = "tcp"
    cidr_blocks = ["0.0.0.0/0"]
  }

  ingress {
    description = "SSH from office"
    from_port   = 22
    to_port     = 22
    protocol    = "tcp"
    cidr_blocks = var.admin_ips
  }

  egress {
    from_port   = 0
    to_port     = 0
    protocol    = "-1"
    cidr_blocks = ["0.0.0.0/0"]
  }

  tags = {
    Name = "${var.environment}-web-sg"
  }
}

# ec2.tf
resource "aws_instance" "web" {
  count         = var.instance_count
  ami           = data.aws_ami.amazon_linux.id
  instance_type = var.instance_type

  subnet_id                   = aws_subnet.public[count.index].id
  vpc_security_group_ids      = [aws_security_group.web.id]
  associate_public_ip_address = true

  user_data = templatefile("${path.module}/user_data.sh", {
    environment = var.environment
    app_version = var.app_version
  })

  root_block_device {
    volume_type = "gp3"
    volume_size = 30
    encrypted   = true
  }

  metadata_options {
    http_tokens   = "required"
    http_endpoint = "enabled"
  }

  tags = {
    Name = "${var.environment}-web-${count.index}"
  }

  lifecycle {
    create_before_destroy = true
  }
}

# rds.tf
resource "aws_db_instance" "main" {
  identifier = "${var.environment}-db"

  engine         = "postgres"
  engine_version = "16.3"
  instance_class = "db.t3.medium"

  db_name  = "myapp"
  username = var.db_username
  password = var.db_password

  allocated_storage     = 50
  max_allocated_storage = 100
  storage_type          = "gp3"
  storage_encrypted     = true

  vpc_security_group_ids = [aws_security_group.database.id]
  db_subnet_group_name   = aws_db_subnet_group.main.name

  backup_retention_period = 30
  backup_window           = "03:00-04:00"
  maintenance_window      = "sun:04:00-05:00"

  deletion_protection = true
  skip_final_snapshot = false
  final_snapshot_identifier = "${var.environment}-db-final-${formatdate("YYYY-MM-DD-hhmm", timestamp())}"

  enabled_cloudwatch_logs_exports = ["postgresql"]

  tags = {
    Name = "${var.environment}-db"
  }
}

# outputs.tf
output "vpc_id" {
  description = "VPC ID"
  value       = aws_vpc.main.id
}

output "web_public_ips" {
  description = "Web server public IPs"
  value       = aws_instance.web[*].public_ip
}

output "rds_endpoint" {
  description = "RDS endpoint"
  value       = aws_db_instance.main.endpoint
  sensitive   = true
}

# data.tf
data "aws_availability_zones" "available" {
  state = "available"
}

data "aws_ami" "amazon_linux" {
  most_recent = true
  owners      = ["amazon"]

  filter {
    name   = "name"
    values = ["al2023-ami-*-x86_64"]
  }
}
```

### Terraform State Management

```bash
# Локальный state (по умолчанию)
terraform state list
terraform state show aws_instance.web[0]
terraform state mv aws_instance.web aws_instance.app_server
terraform state rm aws_instance.old

# Remote state (S3 + DynamoDB)
# backend "s3" в providers.tf

# State locking (DynamoDB)
resource "aws_dynamodb_table" "terraform_locks" {
  name         = "terraform-locks"
  billing_mode = "PAY_PER_REQUEST"
  hash_key     = "LockID"
  attribute {
    name = "LockID"
    type = "S"
  }
}

# Terraform Workspaces (окружения)
terraform workspace new dev
terraform workspace new staging
terraform workspace new production
terraform workspace select dev
terraform plan -var-file=dev.tfvars
```

### Практические задания

1. Настройте S3 backend для Terraform state с DynamoDB locking
2. Создайте VPC с публичными и приватными подсетями (3 AZ)
3. Разверните EC2 с user_data для установки Docker
4. Создайте RDS PostgreSQL с encryption и backup
5. Используйте terraform workspace для управления окружениями
COURSE_DATA,
        ],
        [
            'title' => '5.2 Ansible: управление конфигурациями',
            'slug' => 'devops-5-2-ansible',
            'type' => 'text',
            'sort_order' => 15,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Ansible: управление конфигурациями

### Что такое Ansible

Ansible — инструмент управления конфигурациями и автоматизации. Без агентов (agentless), использует SSH для подключения к серверам. Написан на Python.

### Установка и настройка

```bash
# Установка
sudo apt update && sudo apt install ansible -y
# Или через pip
pip install ansible

# Структура проекта
mkdir ansible-project && cd ansible-project
├── ansible.cfg
├── inventory/
│   ├── production
│   └── staging
├── playbooks/
│   ├── setup.yml
│   └── deploy.yml
├── roles/
│   ├── common/
│   ├── docker/
│   └── nginx/
└── group_vars/
    ├── all.yml
    ├── production.yml
    └── staging.yml

# ansible.cfg
cat << 'EOF' > ansible.cfg
[defaults]
inventory = inventory/production
host_key_checking = False
retry_files_enabled = False
gathering = smart
fact_caching = jsonfile
fact_caching_connection = /tmp/ansible-cache
stdout_callback = yaml
callback_whitelist = profile_tasks

[ssh_connection]
pipelining = True
control_path = /tmp/ansible-%%h-%%p-%%r
EOF
```

### Inventory

```ini
# inventory/production
[web]
web1 ansible_host=10.0.1.10 ansible_user=ubuntu
web2 ansible_host=10.0.1.11 ansible_user=ubuntu

[db]
db1 ansible_host=10.0.2.10 ansible_user=ubuntu
db2 ansible_host=10.0.2.11 ansible_user=ubuntu

[cache]
redis1 ansible_host=10.0.3.10 ansible_user=ubuntu

[monitoring]
prometheus ansible_host=10.0.4.10 ansible_user=ubuntu
grafana ansible_host=10.0.4.11 ansible_user=ubuntu

[all:vars]
ansible_ssh_private_key_file = ~/.ssh/production.pem
ansible_python_interpreter = /usr/bin/python3
```

### Playbook: полная настройка сервера

```yaml
# playbooks/setup-server.yml
---
- name: Setup production server
  hosts: web
  become: yes
  vars:
    docker_version: "24.0"
    nodejs_version: "20"
    app_user: "deploy"
    app_directory: "/opt/myapp"

  tasks:
    - name: Update apt cache
      apt:
        update_cache: yes
        cache_valid_time: 3600

    - name: Install system packages
      apt:
        name:
          - curl
          - wget
          - git
          - htop
          - net-tools
          - jq
          - unzip
          - ufw
          - fail2ban
          - logrotate
        state: present

    - name: Create deploy user
      user:
        name: "{{ app_user }}"
        groups: sudo
        shell: /bin/bash
        create_home: yes
        ssh_key_type: ed25519

    - name: Setup SSH keys
      authorized_key:
        user: "{{ app_user }}"
        key: "{{ lookup('file', '~/.ssh/authorized_keys.pub') }}"

    - name: Install Docker
      shell: |
        curl -fsSL https://get.docker.com | sh
        sudo usermod -aG docker "{{ app_user }}"
      args:
        creates: /usr/bin/docker
      notify: restart docker

    - name: Configure Docker daemon
      copy:
        dest: /etc/docker/daemon.json
        content: |
          {
            "log-driver": "json-file",
            "log-opts": {
              "max-size": "10m",
              "max-file": "3"
            },
            "storage-driver": "overlay2",
            "live-restore": true
          }
      notify: restart docker

    - name: Configure UFW
      ufw:
        rule: "{{ item.rule }}"
        port: "{{ item.port }}"
        proto: "{{ item.proto }}"
      loop:
        - { rule: allow, port: 22, proto: tcp }
        - { rule: allow, port: 80, proto: tcp }
        - { rule: allow, port: 443, proto: tcp }

    - name: Enable UFW
      ufw:
        state: enabled
        policy: deny

    - name: Setup logrotate
      template:
        src: logrotate.conf.j2
        dest: /etc/logrotate.d/myapp
      notify: restart logrotate

    - name: Configure sysctl
      sysctl:
        name: "{{ item.key }}"
        value: "{{ item.value }}"
        state: present
        reload: yes
      loop:
        - { key: net.ipv4.ip_forward, value: 1 }
        - { key: net.core.somaxconn, value: 65535 }
        - { key: vm.swappiness, value: 10 }

  handlers:
    - name: restart docker
      systemd:
        name: docker
        state: restarted
        daemon_reload: yes

    - name: restart logrotate
      systemd:
        name: logrotate
        state: restarted
```

### Роль для Docker

```yaml
# roles/docker/tasks/main.yml
---
- name: Add Docker GPG key
  apt_key:
    url: https://download.docker.com/linux/ubuntu/gpg
    state: present

- name: Add Docker repository
  apt_repository:
    repo: "deb [arch=amd64] https://download.docker.com/linux/ubuntu {{ ansible_distribution_release }} stable"

- name: Install Docker packages
  apt:
    name:
      - docker-ce
      - docker-ce-cli
      - containerd.io
      - docker-compose-plugin
    state: present
    update_cache: yes

- name: Start and enable Docker
  systemd:
    name: docker
    state: started
    enabled: yes

- name: Install Docker Python module
  pip:
    name: docker
    state: present

# roles/docker/handlers/main.yml
---
- name: restart docker
  systemd:
    name: docker
    state: restarted
    daemon_reload: yes
```

### Ansible Vault — шифрование секретов

```bash
# Создание зашифрованного файла
ansible-vault create group_vars/production/vault.yml

# Редактирование
ansible-vault edit group_vars/production/vault.yml

# Содержимое vault.yml:
vault_db_password: "SuperSecret123!"
vault_api_key: "sk-abc123..."

# Использование в playbook
- name: Use vault secret
  template:
    src: .env.j2
    dest: /opt/myapp/.env
  vars:
    db_password: "{{ vault_db_password }}"

# Запуск с vault
ansible-playbook playbooks/deploy.yml --ask-vault-pass
# или через файл с паролем
ansible-playbook playbooks/deploy.yml --vault-password-file .vault_pass
```

### Практические задания

1. Напишите playbook для установки Docker + Docker Compose на сервер
2. Создайте роль nginx для настройки reverse proxy
3. Используйте Ansible Vault для шифрования секретов
4. Настройте динамический inventory для AWS EC2
5. Реализуйте деплой Docker Compose приложения через Ansible
COURSE_DATA,
        ],

        // ===================== MODULE 6: CI/CD PIPELINES =====================
        [
            'title' => '6.1 GitHub Actions: полные пайплайны',
            'slug' => 'devops-6-1-github-actions',
            'type' => 'text',
            'sort_order' => 16,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## GitHub Actions: полные пайплайны

### Что такое GitHub Actions

GitHub Actions — встроенная CI/CD платформа в GitHub. Позволяет автоматизировать сборку, тестирование и деплой прямо из репозитория.

### Структура Workflow

```yaml
# .github/workflows/ci-cd.yml
name: CI/CD Pipeline

on:
  push:
    branches: [main, develop]
    paths-ignore:
      - 'docs/**'
      - '*.md'
  pull_request:
    branches: [main]
    types: [opened, synchronize, reopened]
  workflow_dispatch:
    inputs:
      environment:
        description: 'Deployment environment'
        type: environment
        required: true
        default: staging

env:
  REGISTRY: ghcr.io
  IMAGE_NAME: ${{ github.repository }}
  NODE_VERSION: '20'

concurrency:
  group: ${{ github.workflow }}-${{ github.ref }}
  cancel-in-progress: true

jobs:
  lint:
    name: 🧹 Lint
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4

      - uses: actions/setup-node@v4
        with:
          node-version: ${{ env.NODE_VERSION }}
          cache: 'npm'

      - name: Install dependencies
        run: npm ci

      - name: ESLint
        run: npm run lint

      - name: Prettier check
        run: npx prettier --check "src/**/*.{ts,tsx}"

  test:
    name: 🧪 Test
    needs: lint
    runs-on: ubuntu-latest
    services:
      postgres:
        image: postgres:16-alpine
        env:
          POSTGRES_DB: testdb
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
          node-version: ${{ env.NODE_VERSION }}
          cache: 'npm'

      - name: Install dependencies
        run: npm ci

      - name: TypeScript check
        run: npx tsc --noEmit

      - name: Run unit tests
        run: npm run test:unit
        env:
          CI: true

      - name: Run integration tests
        run: npm run test:integration
        env:
          DATABASE_URL: postgresql://test:test@localhost:5432/testdb

      - name: Upload coverage
        uses: actions/upload-artifact@v4
        with:
          name: coverage
          path: coverage/

  build:
    name: 🐳 Build & Push
    needs: test
    if: github.event_name != 'pull_request'
    runs-on: ubuntu-latest
    permissions:
      contents: read
      packages: write

    steps:
      - uses: actions/checkout@v4

      - name: Set up Docker Buildx
        uses: docker/setup-buildx-action@v3

      - name: Log in to GHCR
        uses: docker/login-action@v3
        with:
          registry: ghcr.io
          username: ${{ github.actor }}
          password: ${{ secrets.GITHUB_TOKEN }}

      - name: Extract metadata
        id: meta
        uses: docker/metadata-action@v5
        with:
          images: ${{ env.REGISTRY }}/${{ env.IMAGE_NAME }}
          tags: |
            type=semver,pattern={{version}}
            type=semver,pattern={{major}}.{{minor}}
            type=ref,event=branch
            type=sha,format=long
            type=raw,value=latest,enable={{is_default_branch}}

      - name: Build and push Docker image
        uses: docker/build-push-action@v5
        with:
          context: .
          push: true
          tags: ${{ steps.meta.outputs.tags }}
          labels: ${{ steps.meta.outputs.labels }}
          cache-from: type=gha
          cache-to: type=gha,mode=max

  security:
    name: 🔒 Security Scan
    needs: build
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4

      - name: Run Trivy vulnerability scanner
        uses: aquasecurity/trivy-action@master
        with:
          image-ref: '${{ env.REGISTRY }}/${{ env.IMAGE_NAME }}:${{ github.sha }}'
          format: 'sarif'
          output: 'trivy-results.sarif'
          severity: 'CRITICAL,HIGH'

      - name: Upload Trivy results
        uses: github/codeql-action/upload-sarif@v3
        with:
          sarif_file: 'trivy-results.sarif'

  deploy:
    name: 🚀 Deploy to ${{ inputs.environment || 'staging' }}
    needs: [build, security]
    runs-on: ubuntu-latest
    environment: ${{ inputs.environment || 'staging' }}

    steps:
      - uses: actions/checkout@v4

      - name: Configure AWS credentials
        uses: aws-actions/configure-aws-credentials@v4
        with:
          aws-access-key-id: ${{ secrets.AWS_ACCESS_KEY_ID }}
          aws-secret-access-key: ${{ secrets.AWS_SECRET_ACCESS_KEY }}
          aws-region: us-east-1

      - name: Update kubeconfig
        run: aws eks update-kubeconfig --name my-cluster --region us-east-1

      - name: Deploy to Kubernetes
        run: |
          envsubst < k8s/deployment.yaml | kubectl apply -f -
          kubectl set image deployment/myapp \
            app=${{ env.REGISTRY }}/${{ env.IMAGE_NAME }}:${{ github.sha }} \
            -n ${{ inputs.environment || 'staging' }}

      - name: Verify deployment
        run: |
          kubectl rollout status deployment/myapp \
            -n ${{ inputs.environment || 'staging' }} \
            --timeout=300s

      - name: Notify Slack
        uses: slackapi/slack-github-action@v1
        with:
          payload: |
            {
              "text": "✅ Deploy to ${{ inputs.environment || 'staging' }} successful!",
              "attachments": [{
                "fields": [
                  { "title": "Service", "value": "myapp", "short": true },
                  { "title": "Commit", "value": "${{ github.sha }}", "short": true },
                  { "title": "Environment", "value": "${{ inputs.environment || 'staging' }}", "short": true }
                ]
              }]
            }
        env:
          SLACK_WEBHOOK_URL: ${{ secrets.SLACK_WEBHOOK_URL }}
```

### Matrix Build (кросс-платформенные сборки)

```yaml
name: Matrix Build
on: [push]

jobs:
  build:
    strategy:
      matrix:
        os: [ubuntu-latest, macos-latest]
        node: [18, 20, 22]
        include:
          - os: ubuntu-latest
            node: 20
            coverage: true
        exclude:
          - os: macos-latest
            node: 18

    runs-on: ${{ matrix.os }}
    steps:
      - uses: actions/checkout@v4
      - uses: actions/setup-node@v4
        with:
          node-version: ${{ matrix.node }}
      - run: npm ci
      - run: npm test
      - if: matrix.coverage
        run: npm run test:coverage
```

### Reusable Workflows

```yaml
# .github/workflows/deploy.yml (reusable)
name: Deploy
on:
  workflow_call:
    inputs:
      environment:
        required: true
        type: string
    secrets:
      AWS_ACCESS_KEY_ID:
        required: true
      AWS_SECRET_ACCESS_KEY:
        required: true

jobs:
  deploy:
    runs-on: ubuntu-latest
    environment: ${{ inputs.environment }}
    steps:
      - uses: actions/checkout@v4
      - name: Deploy
        run: echo "Deploying to ${{ inputs.environment }}"

# Использование (caller workflow)
name: CI
on: [push]
jobs:
  deploy-staging:
    uses: ./.github/workflows/deploy.yml
    with:
      environment: staging
    secrets:
      AWS_ACCESS_KEY_ID: ${{ secrets.AWS_ACCESS_KEY_ID }}
      AWS_SECRET_ACCESS_KEY: ${{ secrets.AWS_SECRET_ACCESS_KEY }}
```

### Практические задания

1. Создайте полный CI/CD пайплайн с lint → test → build → scan → deploy
2. Настройте Docker layer caching для ускорения сборки
3. Добавьте Trivy security scan в пайплайн
4. Реализуйте matrix build для Node.js 18/20/22
5. Добавьте Slack уведомления о статусе деплоя
COURSE_DATA,
        ],
        [
            'title' => '6.2 GitLab CI и Jenkins: альтернативы GitHub Actions',
            'slug' => 'devops-6-2-gitlab-jenkins',
            'type' => 'text',
            'sort_order' => 17,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## GitLab CI и Jenkins: альтернативы GitHub Actions

### GitLab CI/CD

```yaml
# .gitlab-ci.yml
image: docker:24-git

variables:
  DOCKER_HOST: tcp://docker:2375
  DOCKER_TLS_CERTDIR: ""
  IMAGE_TAG: $CI_REGISTRY_IMAGE:$CI_COMMIT_SHORT_SHA

stages:
  - lint
  - test
  - build
  - scan
  - deploy

cache:
  key: ${CI_COMMIT_REF_SLUG}
  paths:
    - node_modules/

services:
  - docker:24-dind

before_script:
  - apk add --no-cache nodejs npm
  - npm ci

lint:
  stage: lint
  script:
    - npm run lint
    - npm run prettier:check
  only:
    - merge_requests
    - main

test:
  stage: test
  script:
    - npm run test:unit -- --coverage
  artifacts:
    reports:
      junit: junit.xml
      coverage_report:
        coverage_format: cobertura
        path: coverage/cobertura-coverage.xml

build:
  stage: build
  script:
    - docker login -u $CI_REGISTRY_USER -p $CI_REGISTRY_PASSWORD $CI_REGISTRY
    - docker build -t $IMAGE_TAG .
    - docker push $IMAGE_TAG
  only:
    - main
    - tags

scan:
  stage: scan
  script:
    - docker run --rm aquasec/trivy image $IMAGE_TAG --severity CRITICAL,HIGH --exit-code 1
  only:
    - main

.deploy_template: &deploy_template
  stage: deploy
  image: alpine:3.18
  before_script:
    - apk add --no-cache curl kubectl
    - kubectl config use-context my-cluster
  script:
    - sed -i "s/__IMAGE_TAG__/$IMAGE_TAG/g" k8s/deployment.yaml
    - kubectl apply -f k8s/
    - kubectl rollout status deployment/myapp --timeout=300s

deploy_staging:
  <<: *deploy_template
  environment:
    name: staging
  only:
    - main

deploy_production:
  <<: *deploy_template
  environment:
    name: production
  rules:
    - if: $CI_COMMIT_TAG =~ /^v\d+\.\d+\.\d+$/
  when: manual
```

### Jenkins Pipeline (Declarative)

```groovy
// Jenkinsfile
pipeline {
    agent {
        kubernetes {
            label 'myapp-pod'
            yaml """
apiVersion: v1
kind: Pod
spec:
  containers:
  - name: node
    image: node:20
    command: ['cat']
    tty: true
  - name: docker
    image: docker:24
    command: ['cat']
    tty: true
    volumeMounts:
    - name: docker-socket
      mountPath: /var/run/docker.sock
  volumes:
  - name: docker-socket
    hostPath:
      path: /var/run/docker.sock
"""
        }
    }

    environment {
        REGISTRY = 'ghcr.io/myorg'
        IMAGE_TAG = "${REGISTRY}/myapp:${env.BUILD_NUMBER}"
    }

    parameters {
        choice(name: 'ENVIRONMENT', choices: ['staging', 'production'])
        string(name: 'VERSION', defaultValue: '', description: 'Version tag')
    }

    triggers {
        pollSCM('H/5 * * * *')
        upstream(upstreamProjects: 'infrastructure', threshold: hudson.model.Result.SUCCESS)
    }

    options {
        buildDiscarder(logRotator(numToKeepStr: '10'))
        timeout(time: 30, unit: 'MINUTES')
        disableConcurrentBuilds()
    }

    stages {
        stage('Checkout') {
            steps {
                checkout scm
                script {
                    env.GIT_COMMIT = sh(returnStdout: true, script: 'git rev-parse --short HEAD').trim()
                }
            }
        }

        stage('Lint & Test') {
            parallel {
                stage('Lint') {
                    agent { node { label 'node' } }
                    steps {
                        sh 'npm ci'
                        sh 'npm run lint'
                    }
                }
                stage('Test') {
                    steps {
                        sh 'npm ci'
                        sh 'npm run test:unit'
                    }
                    post {
                        always {
                            junit 'junit.xml'
                        }
                    }
                }
            }
        }

        stage('Build & Push') {
            when {
                branch 'main'
            }
            steps {
                container('docker') {
                    script {
                        docker.withRegistry("https://${REGISTRY}", 'ghcr-credentials') {
                            def image = docker.build("${REGISTRY}/myapp:${env.BUILD_NUMBER}")
                            image.push()
                            image.push('latest')
                        }
                    }
                }
            }
        }

        stage('Security Scan') {
            steps {
                container('docker') {
                    sh """
                        docker run --rm \
                            -v /var/run/docker.sock:/var/run/docker.sock \
                            aquasec/trivy:latest \
                            image ${REGISTRY}/myapp:${env.BUILD_NUMBER} \
                            --severity CRITICAL,HIGH
                    """
                }
            }
        }

        stage('Deploy') {
            when {
                expression { params.ENVIRONMENT == 'production' }
            }
            steps {
                script {
                    sh """
                        kubectl set image deployment/myapp \
                            app=${REGISTRY}/myapp:${env.BUILD_NUMBER} \
                            -n production
                        kubectl rollout status deployment/myapp -n production --timeout=300s
                    """
                }
            }
        }
    }

    post {
        success {
            slackSend(
                channel: '#deployments',
                color: 'good',
                message: "✅ Deploy ${env.BUILD_NUMBER} to ${params.ENVIRONMENT} successful"
            )
        }
        failure {
            slackSend(
                channel: '#deployments',
                color: 'danger',
                message: "❌ Deploy ${env.BUILD_NUMBER} to ${params.ENVIRONMENT} failed"
            )
        }
    }
}
```

### Jenkins Shared Library

```groovy
// vars/buildDockerImage.groovy
def call(String imageName, String tag) {
    sh """
        docker build -t ${imageName}:${tag} .
        docker push ${imageName}:${tag}
    """
}

// Использование в Jenkinsfile
@Library('my-shared-lib') _
pipeline {
    stages {
        stage('Build') {
            steps {
                buildDockerImage('myapp', env.BUILD_NUMBER)
            }
        }
    }
}
```

### Практические задания

1. Напишите полный .gitlab-ci.yml с lint, test, build, deploy
2. Создайте Jenkinsfile declarative pipeline с параметрами
3. Настройте GitLab CI для деплоя в Kubernetes
4. Реализуйте Jenkins Shared Library для общих шагов
5. Добавьте stage для Terraform apply в пайплайн
COURSE_DATA,
        ],

        // ===================== MODULE 7: CLOUD (AWS) =====================
        [
            'title' => '7.1 AWS: EC2, S3, RDS, VPC — полный разбор',
            'slug' => 'devops-7-1-aws-basics',
            'type' => 'text',
            'sort_order' => 18,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## AWS: EC2, S3, RDS, VPC — полный разбор

### AWS CLI

```bash
# Установка
curl "https://awscli.amazonaws.com/awscli-exe-linux-x86_64.zip" -o "awscliv2.zip"
unzip awscliv2.zip && sudo ./aws/install

# Конфигурация
aws configure
# AWS Access Key ID: AKIA...
# AWS Secret Access Key: ...
# Default region: us-east-1
# Default output: json

# Настройка профилей
aws configure --profile production
aws configure --profile development

# Использование профиля
aws s3 ls --profile production

# SSO
aws configure sso
```

### VPC (Virtual Private Cloud)

```bash
# Создание VPC
aws ec2 create-vpc --cidr-block 10.0.0.0/16
aws ec2 create-subnet --vpc-id vpc-xxx --cidr-block 10.0.1.0/24
aws ec2 create-internet-gateway
aws ec2 attach-internet-gateway --vpc-id vpc-xxx --internet-gateway-id igw-xxx
aws ec2 create-route-table --vpc-id vpc-xxx
aws ec2 create-route --route-table-id rtb-xxx --destination-cidr-block 0.0.0.0/0 --gateway-id igw-xxx

# Security Groups
aws ec2 create-security-group \
  --group-name web-sg \
  --description "Web server security group" \
  --vpc-id vpc-xxx

aws ec2 authorize-security-group-ingress \
  --group-id sg-xxx \
  --protocol tcp --port 80 --cidr 0.0.0.0/0

aws ec2 authorize-security-group-ingress \
  --group-id sg-xxx \
  --protocol tcp --port 443 --cidr 0.0.0.0/0
```

### EC2 (Elastic Compute Cloud)

```bash
# Запуск EC2
aws ec2 run-instances \
  --image-id ami-0c7217cdde317cfec \
  --instance-type t3.medium \
  --key-name my-key \
  --security-group-ids sg-xxx \
  --subnet-id subnet-xxx \
  --user-data file://user_data.sh \
  --tag-specifications 'ResourceType=instance,Tags=[{Key=Name,Value=web-server},{Key=Environment,Value=production}]'

# EBS (диски)
aws ec2 create-volume --volume-type gp3 --size 100 --availability-zone us-east-1a
aws ec2 attach-volume --volume-id vol-xxx --instance-id i-xxx --device /dev/xvdf

# Instance metadata
curl http://169.254.169.254/latest/meta-data/
curl http://169.254.169.254/latest/meta-data/public-ipv4
curl http://169.254.169.254/latest/user-data
```

### S3 (Simple Storage Service)

```bash
# Базовые операции
aws s3 mb s3://myapp-bucket --region us-east-1
aws s3 ls s3://myapp-bucket
aws s3 cp file.txt s3://myapp-bucket/uploads/
aws s3 sync ./local-dir s3://myapp-bucket/remote-dir --delete

# Настройка версионирования
aws s3api put-bucket-versioning \
  --bucket myapp-bucket \
  --versioning-configuration Status=Enabled

# Жизненный цикл
aws s3api put-bucket-lifecycle-configuration \
  --bucket myapp-bucket \
  --lifecycle-configuration '{
    "Rules": [{
      "ID": "expire-old-files",
      "Status": "Enabled",
      "Prefix": "logs/",
      "Expiration": { "Days": 30 }
    }]
  }'

# Static website hosting
aws s3 website s3://myapp-bucket --index-document index.html --error-document error.html

# S3 bucket policy
cat << 'EOF' > bucket-policy.json
{
  "Version": "2012-10-17",
  "Statement": [
    {
      "Effect": "Allow",
      "Principal": "*",
      "Action": "s3:GetObject",
      "Resource": "arn:aws:s3:::myapp-bucket/public/*"
    }
  ]
}
EOF
aws s3api put-bucket-policy --bucket myapp-bucket --policy file://bucket-policy.json
```

### RDS (Relational Database Service)

```bash
# Создание RDS PostgreSQL
aws rds create-db-instance \
  --db-instance-identifier myapp-db \
  --db-instance-class db.t3.medium \
  --engine postgres \
  --engine-version 16.3 \
  --master-username admin \
  --master-user-password Secret123! \
  --allocated-storage 50 \
  --backup-retention-period 30 \
  --multi-az \
  --storage-encrypted \
  --vpc-security-group-ids sg-xxx \
  --db-subnet-group-name myapp-db-subnet-group

# Создание read replica
aws rds create-db-instance-read-replica \
  --db-instance-identifier myapp-db-replica \
  --source-db-instance-identifier myapp-db \
  --db-instance-class db.t3.medium

# Snapshot
aws rds create-db-snapshot \
  --db-instance-identifier myapp-db \
  --db-snapshot-identifier myapp-db-snapshot-$(date +%Y%m%d)
```

### IAM (Identity and Access Management)

```bash
# Создание пользователя
aws iam create-user --user-name deploy-bot
aws iam create-access-key --user-name deploy-bot

# Создание роли
aws iam create-role \
  --role-name ec2-s3-access \
  --assume-role-policy-document '{
    "Version": "2012-10-17",
    "Statement": [{
      "Effect": "Allow",
      "Principal": {"Service": "ec2.amazonaws.com"},
      "Action": "sts:AssumeRole"
    }]
  }'

# Attach policy
aws iam attach-role-policy \
  --role-name ec2-s3-access \
  --policy-arn arn:aws:iam::aws:policy/AmazonS3FullAccess

# Policy document
aws iam create-policy \
  --policy-name myapp-deploy-policy \
  --policy-document '{
    "Version": "2012-10-17",
    "Statement": [
      {
        "Effect": "Allow",
        "Action": [
          "ecr:*",
          "ecs:*",
          "eks:*"
        ],
        "Resource": "*"
      },
      {
        "Effect": "Allow",
        "Action": "s3:GetObject",
        "Resource": "arn:aws:s3:::myapp-deploy-bucket/*"
      }
    ]
  }'
```

### Практические задания

1. Создайте VPC с публичными/приватными подсетями через AWS CLI
2. Запустите EC2 с user-data для установки Nginx
3. Настройте S3 bucket для статического сайта с lifecycle policy
4. Создайте RDS PostgreSQL с automated backups
5. Создайте IAM role для EC2 с доступом к S3
COURSE_DATA,
        ],
        [
            'title' => '7.2 AWS EKS и Serverless: Lambda, API Gateway',
            'slug' => 'devops-7-2-eks-serverless',
            'type' => 'text',
            'sort_order' => 19,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## AWS EKS и Serverless: Lambda, API Gateway

### Amazon EKS (Elastic Kubernetes Service)

```bash
# Создание EKS кластера
eksctl create cluster \
  --name myapp-cluster \
  --region us-east-1 \
  --version 1.29 \
  --nodegroup-name standard-nodes \
  --node-type t3.medium \
  --nodes 3 \
  --nodes-min 2 \
  --nodes-max 10 \
  --managed \
  --spot \
  --with-oidc \
  --full-ecr-access \
  --alb-ingress-access \
  --ssh-access=false

# Обновление kubeconfig
aws eks update-kubeconfig --region us-east-1 --name myapp-cluster

# Добавление node group
eksctl create nodegroup \
  --cluster myapp-cluster \
  --name gpu-nodes \
  --node-type p3.2xlarge \
  --nodes 1 \
  --node-labels "accelerator=nvidia-gpu"

# IAM roles for service accounts (IRSA)
eksctl create iamserviceaccount \
  --cluster myapp-cluster \
  --namespace kube-system \
  --name aws-load-balancer-controller \
  --attach-policy-arn arn:aws:iam::aws:policy/AWSLoadBalancerControllerIAMPolicy \
  --override-existing-serviceaccounts \
  --approve

# Установка ALB Ingress Controller
helm repo add eks https://aws.github.io/eks-charts
helm install aws-load-balancer-controller eks/aws-load-balancer-controller \
  -n kube-system \
  --set clusterName=myapp-cluster \
  --set serviceAccount.create=false \
  --set serviceAccount.name=aws-load-balancer-controller
```

### AWS Lambda

```python
# lambda_function.py — обработка S3 событий
import json
import boto3
import os
from PIL import Image
import io

s3 = boto3.client('s3')

def lambda_handler(event, context):
    """
    Lambda function triggered by S3 upload
    Resizes images and saves to different bucket
    """
    print(f"Received event: {json.dumps(event, indent=2)}")

    for record in event['Records']:
        bucket = record['s3']['bucket']['name']
        key = record['s3']['object']['key']
        size = record['s3']['object']['size']

        print(f"Processing: {bucket}/{key} ({size} bytes)")

        # Download image
        response = s3.get_object(Bucket=bucket, Key=key)
        image_bytes = response['Body'].read()

        # Resize
        img = Image.open(io.BytesIO(image_bytes))
        img.thumbnail((800, 800))

        # Save resized
        buffer = io.BytesIO()
        img.save(buffer, format='JPEG', quality=85)
        buffer.seek(0)

        # Upload to processed bucket
        processed_bucket = os.environ['PROCESSED_BUCKET']
        s3.put_object(
            Bucket=processed_bucket,
            Key=f"resized/{key}",
            Body=buffer,
            ContentType='image/jpeg'
        )

    return {
        'statusCode': 200,
        'body': json.dumps(f'Processed {len(event["Records"])} images')
    }
```

```bash
# Деплой Lambda через AWS CLI
zip -r function.zip lambda_function.py requirements.txt
aws lambda create-function \
  --function-name image-processor \
  --runtime python3.12 \
  --role arn:aws:iam::xxx:role/lambda-s3-role \
  --handler lambda_function.lambda_handler \
  --zip-file fileb://function.zip \
  --environment Variables={PROCESSED_BUCKET=myapp-processed-images} \
  --timeout 30 \
  --memory-size 512

# Добавление S3 trigger
aws lambda create-event-source-mapping \
  --function-name image-processor \
  --event-source-arn arn:aws:s3:::myapp-uploads \
  --events s3:ObjectCreated:* \
  --filter-rules '{"Prefix": "uploads/", "Suffix": ".jpg"}'

# Lambda с Docker-образом
# Dockerfile
FROM public.ecr.aws/lambda/python:3.12
COPY lambda_function.py requirements.txt ./
RUN pip install -r requirements.txt
CMD ["lambda_function.lambda_handler"]

# Деплой
aws ecr create-repository --repository-name my-lambda
docker build -t my-lambda .
docker tag my-lambda:latest xxx.dkr.ecr.us-east-1.amazonaws.com/my-lambda:latest
docker push xxx.dkr.ecr.us-east-1.amazonaws.com/my-lambda:latest
aws lambda create-function --function-name my-lambda \
  --package-type Image \
  --code ImageUri=xxx.dkr.ecr.us-east-1.amazonaws.com/my-lambda:latest \
  --role arn:aws:iam::xxx:role/lambda-execution-role
```

### API Gateway + Lambda

```yaml
# serverless.yml (Serverless Framework)
service: myapp-api

provider:
  name: aws
  runtime: nodejs20.x
  region: us-east-1
  environment:
    TABLE_NAME: ${self:service}-${sls:stage}
  iam:
    role:
      statements:
        - Effect: Allow
          Action:
            - dynamodb:GetItem
            - dynamodb:PutItem
            - dynamodb:Scan
          Resource: !GetAtt UsersTable.Arn

functions:
  createUser:
    handler: handlers/users.create
    events:
      - http:
          path: users
          method: post
          cors: true
          request:
            schemas:
              application/json: ${file(schemas/user.json)}

  getUser:
    handler: handlers/users.get
    events:
      - http:
          path: users/{id}
          method: get
          cors: true

  listUsers:
    handler: handlers/users.list
    events:
      - http:
          path: users
          method: get
          cors: true

  deleteUser:
    handler: handlers/users.delete
    events:
      - http:
          path: users/{id}
          method: delete

resources:
  Resources:
    UsersTable:
      Type: AWS::DynamoDB::Table
      Properties:
        TableName: ${self:service}-${sls:stage}
        AttributeDefinitions:
          - AttributeName: id
            AttributeType: S
        KeySchema:
          - AttributeName: id
            KeyType: HASH
        BillingMode: PAY_PER_REQUEST

plugins:
  - serverless-offline
```

### Практические задания

1. Создайте EKS кластер через eksctl с managed node group
2. Напишите Lambda для обработки S3 событий (ресайз изображений)
3. Создайте API Gateway REST API с Lambda интеграцией
4. Разверните Serverless Framework приложение
5. Настройте ALB Ingress Controller в EKS
COURSE_DATA,
        ],

        // ===================== MODULE 8: МОНИТОРИНГ =====================
        [
            'title' => '8.1 Prometheus и Grafana: метрики, алерты, дашборды',
            'slug' => 'devops-8-1-prometheus-grafana',
            'type' => 'text',
            'sort_order' => 20,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Prometheus и Grafana: метрики, алерты, дашборды

### Prometheus — сбор метрик

```yaml
# prometheus.yml
global:
  scrape_interval: 15s
  evaluation_interval: 15s
  external_labels:
    cluster: 'production'
    region: 'us-east-1'

rule_files:
  - 'alerts/*.yml'

scrape_configs:
  # Сам Prometheus
  - job_name: 'prometheus'
    static_configs:
      - targets: ['localhost:9090']

  # Node Exporter (системные метрики)
  - job_name: 'node'
    static_configs:
      - targets:
          - 'node1:9100'
          - 'node2:9100'
          - 'node3:9100'
    relabel_configs:
      - source_labels: [__address__]
        regex: '(.*):.*'
        target_label: instance

  # Приложения
  - job_name: 'myapp'
    metrics_path: /metrics
    scrape_interval: 10s
    kubernetes_sd_configs:
      - role: pod
    relabel_configs:
      - source_labels: [__meta_kubernetes_pod_label_app]
        action: keep
        regex: myapp
      - source_labels: [__address__]
        action: replace
        regex: ([^:]+)(?::\d+)?
        replacement: $1:3000
        target_label: __address__

  # Docker
  - job_name: 'docker'
    static_configs:
      - targets: ['docker:9323']

  # Blackbox (HTTP health)
  - job_name: 'blackbox'
    metrics_path: /probe
    params:
      module: [http_2xx]
    static_configs:
      - targets:
          - 'https://api.example.com/health'
          - 'https://app.example.com'
    relabel_configs:
      - source_labels: [__address__]
        target_label: __param_target
      - source_labels: [__param_target]
        target_label: instance
      - target_label: __address__
        replacement: blackbox:9115
```

### PromQL — язык запросов

```promql
# Базовые метрики
up{job="myapp"}                                    # Статус инстанса
node_cpu_seconds_total{mode="idle"}                # CPU idle
node_memory_MemAvailable_bytes                     # Доступная память
node_filesystem_avail_bytes{mountpoint="/"}        # Свободное место на диске

# Rate (скорость)
rate(http_requests_total[5m])                      # RPS за 5 минут
rate(node_cpu_seconds_total{mode="user"}[5m])      # Загрузка CPU

# Агрегация
avg(rate(http_requests_total[5m])) by (status)    # Средний RPS по статусам
sum(rate(http_requests_total[5m]))                 # Общий RPS
topk(5, rate(http_requests_total[5m]))             # Топ-5 по RPS

# Histogram
histogram_quantile(0.99, rate(http_request_duration_seconds_bucket[5m]))  # P99 latency

# Утилизация в процентах
(1 - avg(rate(node_cpu_seconds_total{mode="idle"}[5m])) by (instance)) * 100  # CPU%
(node_memory_MemTotal_bytes - node_memory_MemAvailable_bytes) / node_memory_MemTotal_bytes * 100  # RAM%

# SLO
# Availability = успешные / всего
sum(rate(http_requests_total{status=~"2..|3.."}[30d])) / sum(rate(http_requests_total[30d])) * 100
```

### Alertmanager правила

```yaml
# alerts/kubernetes.yml
groups:
  - name: kubernetes
    interval: 30s
    rules:
      - alert: KubernetesPodCrashLooping
        expr: kube_pod_status_phase{phase="CrashLoopBackOff"} > 0
        for: 5m
        labels:
          severity: critical
        annotations:
          summary: "Pod {{ $labels.pod }} in CrashLoopBackOff"
          description: "Pod {{ $labels.pod }} in namespace {{ $labels.namespace }} is crash looping"

      - alert: KubernetesNodeNotReady
        expr: kube_node_status_condition{condition="Ready",status="true"} == 0
        for: 5m
        labels:
          severity: critical
        annotations:
          summary: "Node {{ $labels.node }} not ready"
          description: "Node {{ $labels.node }} has been not ready for more than 5 minutes"

  - name: infrastructure
    interval: 30s
    rules:
      - alert: HighCPUUsage
        expr: (100 - avg(rate(node_cpu_seconds_total{mode="idle"}[5m])) by (instance) * 100) > 80
        for: 10m
        labels:
          severity: warning
        annotations:
          summary: "High CPU usage on {{ $labels.instance }}"
          description: "CPU usage is above 80% (current: {{ $value }})"

      - alert: DiskSpaceLow
        expr: (node_filesystem_avail_bytes{mountpoint="/"} / node_filesystem_size_bytes{mountpoint="/"}) * 100 < 10
        for: 5m
        labels:
          severity: critical
        annotations:
          summary: "Low disk space on {{ $labels.instance }}"
          description: "Disk available is below 10% (current: {{ $value }})"

      - alert: ServiceDown
        expr: probe_success{job="blackbox"} == 0
        for: 1m
        labels:
          severity: critical
        annotations:
          summary: "Service {{ $labels.instance }} is down"
          description: "Blackbox probe failed for {{ $labels.instance }}"
```

### Alertmanager конфигурация

```yaml
# alertmanager.yml
global:
  resolve_timeout: 5m
  slack_api_url: 'https://hooks.slack.com/services/T00/B00/xxxxx'
  pagerduty_url: 'https://events.pagerduty.com/v2/enqueue'

route:
  receiver: 'default'
  routes:
    - match:
        severity: critical
      receiver: 'pagerduty-critical'
      repeat_interval: 1h
    - match:
        severity: warning
      receiver: 'slack-warning'
      repeat_interval: 4h
    - match:
        alertname: 'KubernetesNodeNotReady'
      receiver: 'pagerduty-critical'

receivers:
  - name: 'default'
    slack_configs:
      - channel: '#alerts'
        title: '{{ .GroupLabels.alertname }}'
        text: '{{ .CommonAnnotations.description }}'

  - name: 'pagerduty-critical'
    pagerduty_configs:
      - routing_key: 'your-pagerduty-key'
        severity: critical
        description: '{{ .CommonAnnotations.summary }}'

  - name: 'slack-warning'
    slack_configs:
      - channel: '#alerts-warning'
        title: '⚠️ {{ .GroupLabels.alertname }}'
        text: |
          {{ range .Alerts }}
            • {{ .Annotations.description }}
          {{ end }}

inhibit_rules:
  - source_match:
      severity: 'critical'
    target_match:
      severity: 'warning'
    equal: ['alertname', 'instance']
```

### Grafana — визуализация

```json
// grafana-dashboard.json (пример экспорта дашборда)
{
  "dashboard": {
    "title": "MyApp Production Dashboard",
    "tags": ["myapp", "production"],
    "timezone": "browser",
    "panels": [
      {
        "title": "Request Rate (RPS)",
        "type": "graph",
        "datasource": "Prometheus",
        "targets": [
          {
            "expr": "sum(rate(http_requests_total[5m]))",
            "legendFormat": "Total RPS"
          }
        ],
        "gridPos": {"h": 8, "w": 12, "x": 0, "y": 0}
      },
      {
        "title": "P99 Latency",
        "type": "graph",
        "datasource": "Prometheus",
        "targets": [
          {
            "expr": "histogram_quantile(0.99, rate(http_request_duration_seconds_bucket[5m]))",
            "legendFormat": "P99"
          }
        ],
        "gridPos": {"h": 8, "w": 12, "x": 12, "y": 0}
      },
      {
        "title": "Error Rate (4xx, 5xx)",
        "type": "graph",
        "datasource": "Prometheus",
        "targets": [
          {
            "expr": "sum(rate(http_requests_total{status=~\"5..\"}[5m])) / sum(rate(http_requests_total[5m])) * 100",
            "legendFormat": "Error Rate %"
          }
        ],
        "gridPos": {"h": 8, "w": 8, "x": 0, "y": 8}
      },
      {
        "title": "CPU & Memory",
        "type": "graph",
        "datasource": "Prometheus",
        "gridPos": {"h": 8, "w": 8, "x": 8, "y": 8},
        "targets": [
          {
            "expr": "sum(container_cpu_usage_seconds_total{container=\"app\"}) by (pod)",
            "legendFormat": "{{ pod }}"
          }
        ]
      }
    ]
  }
}
```

### Практические задания

1. Настройте Prometheus для сбора метрик с Kubernetes (ServiceMonitor)
2. Напишите PromQL запросы: CPU%, Memory%, RPS, P99 latency
3. Настройте Alertmanager с правилами алертов и Slack/PagerDuty
4. Создайте Grafana dashboard: RPS, latency, errors, resources
5. Настройте ингибирование алертов (не слать warning если есть critical)
COURSE_DATA,
        ],
        [
            'title' => '8.2 ELK Stack: логирование, Elasticsearch, Kibana',
            'slug' => 'devops-8-2-elk-stack',
            'type' => 'text',
            'sort_order' => 21,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## ELK Stack: логирование, Elasticsearch, Kibana

### Архитектура ELK

```
App → Filebeat → Logstash → Elasticsearch → Kibana
  ↓                   ↓
  └───→  Logstash  ←─┘
         (парсинг, фильтрация)
```

### Docker Compose для ELK

```yaml
version: "3.9"

services:
  elasticsearch:
    image: docker.elastic.co/elasticsearch/elasticsearch:8.13.0
    environment:
      - cluster.name=myapp-logs
      - node.name=es01
      - discovery.type=single-node
      - bootstrap.memory_lock=true
      - "ES_JAVA_OPTS=-Xms1g -Xmx1g"
      - xpack.security.enabled=false
    ulimits:
      memlock:
        soft: -1
        hard: -1
    volumes:
      - es_data:/usr/share/elasticsearch/data
    ports:
      - "9200:9200"
    networks:
      - elk

  logstash:
    image: docker.elastic.co/logstash/logstash:8.13.0
    volumes:
      - ./logstash/pipeline:/usr/share/logstash/pipeline:ro
    ports:
      - "5000:5000"
      - "5044:5044"
    depends_on:
      - elasticsearch
    networks:
      - elk

  kibana:
    image: docker.elastic.co/kibana/kibana:8.13.0
    environment:
      - ELASTICSEARCH_HOSTS=http://elasticsearch:9200
    ports:
      - "5601:5601"
    depends_on:
      - elasticsearch
    networks:
      - elk

  filebeat:
    image: docker.elastic.co/beats/filebeat:8.13.0
    user: root
    volumes:
      - ./filebeat/filebeat.yml:/usr/share/filebeat/filebeat.yml:ro
      - /var/lib/docker/containers:/var/lib/docker/containers:ro
      - /var/run/docker.sock:/var/run/docker.sock:ro
    depends_on:
      - logstash
    networks:
      - elk

networks:
  elk:

volumes:
  es_data:
```

### Logstash конфигурация

```ruby
# logstash/pipeline/logstash.conf
input {
  beats {
    port => 5044
  }

  tcp {
    port => 5000
    codec => json_lines
  }
}

filter {
  # Парсинг Nginx access log
  if [fields][type] == "nginx-access" {
    grok {
      match => {
        "message" => '%{IPORHOST:client_ip} - %{USER:ident} \[%{HTTPDATE:timestamp}\] "%{WORD:method} %{URIPATHPARAM:request} HTTP/%{NUMBER:http_version}" %{NUMBER:response} (?:%{NUMBER:bytes}|-) %{QS:referrer} %{QS:agent}'
      }
    }

    date {
      match => ["timestamp", "dd/MMM/yyyy:HH:mm:ss Z"]
      target => "@timestamp"
    }

    geoip {
      source => "client_ip"
      target => "geo"
    }

    useragent {
      source => "agent"
      target => "user_agent"
    }

    mutate {
      remove_field => ["message", "ident", "http_version", "agent"]
    }
  }

  # Парсинг JSON логов приложения
  if [fields][type] == "app-log" {
    json {
      source => "message"
    }

    date {
      match => ["timestamp", "ISO8601"]
      target => "@timestamp"
    }
  }

  # Добавление полей
  mutate {
    add_field => {
      "[@metadata][index_prefix]" => "myapp-logs-%{+YYYY.MM.dd}"
    }
  }
}

output {
  elasticsearch {
    hosts => ["elasticsearch:9200"]
    index => "%{[@metadata][index_prefix]}"
    action => "index"
    ecs_compatibility => disabled
  }

  stdout {
    codec => rubydebug
  }
}
```

### Filebeat конфигурация

```yaml
# filebeat/filebeat.yml
filebeat.inputs:
  - type: container
    paths:
      - '/var/lib/docker/containers/*/*.log'
    processors:
      - add_docker_metadata:
          host: "unix:///var/run/docker.sock"
      - decode_json_fields:
          fields: ["message"]
          target: "json"
          overwrite_keys: true

output.logstash:
  hosts: ["logstash:5044"]

logging.level: info
logging.to_files: true
logging.files:
  path: /var/log/filebeat
  name: filebeat.log
  keepfiles: 7
```

### Elasticsearch запросы

```bash
# Поиск логов через API
curl -X GET "localhost:9200/_search" -H 'Content-Type: application/json' -d '{
  "query": {
    "bool": {
      "must": [
        { "match": { "level": "ERROR" } },
        { "range": { "@timestamp": { "gte": "now-1h" } } }
      ]
    }
  },
  "aggs": {
    "errors_by_service": {
      "terms": { "field": "service.name", "size": 10 }
    }
  },
  "sort": [{"@timestamp": {"order": "desc"}}],
  "size": 100
}'

# Агрегация ошибок по статусам
curl -X GET "localhost:9200/_search" -H 'Content-Type: application/json' -d '{
  "size": 0,
  "aggs": {
    "http_codes": {
      "terms": { "field": "response", "size": 10 }
    },
    "top_urls": {
      "terms": { "field": "request", "size": 20 }
    },
    "error_rate_over_time": {
      "date_histogram": {
        "field": "@timestamp",
        "fixed_interval": "5m"
      },
      "aggs": {
        "errors": {
          "filter": {
            "range": { "response": { "gte": 500 } }
          }
        }
      }
    }
  }
}'
```

### Структурированное логирование в приложении

```javascript
// Пример Winston logger в Node.js
const winston = require('winston');
const { ElasticsearchTransport } = require('winston-elasticsearch');

const logger = winston.createLogger({
  level: 'info',
  format: winston.format.combine(
    winston.format.timestamp(),
    winston.format.errors({ stack: true }),
    winston.format.json()
  ),
  defaultMeta: {
    service: 'myapp',
    environment: process.env.NODE_ENV,
    version: process.env.APP_VERSION
  },
  transports: [
    new winston.transports.Console({
      format: winston.format.combine(
        winston.format.colorize(),
        winston.format.simple()
      )
    }),
    new ElasticsearchTransport({
      level: 'warn',
      clientOpts: { node: process.env.ELASTICSEARCH_URL }
    })
  ]
});

// Использование
logger.info('User logged in', { userId: 123, action: 'login' });
logger.error('Payment failed', {
  userId: 123,
  amount: 100,
  error: new Error('Insufficient funds')
});
```

### Loki — альтернатива ELK (для K8s)

```bash
# Установка Loki через Helm
helm repo add grafana https://grafana.github.io/helm-charts
helm upgrade --install loki grafana/loki \
  --namespace=monitoring \
  --set config.storage_config.boltdb_shipper.shared_store=filesystem

# Установка Promtail (сборщик логов для Loki)
helm upgrade --install promtail grafana/promtail \
  --namespace=monitoring \
  --set config.clients[0].url=http://loki:3100/loki/api/v1/push

# LogQL — язык запросов Loki
{app="myapp"} |= "ERROR"
{app="myapp"} |= "ERROR" |= "payment" | json
rate({app="myapp"} |= "ERROR"[5m])
sum(rate({app="myapp"} |= "5.."[5m])) by (path)
```

### Практические задания

1. Разверните ELK Stack через Docker Compose
2. Настройте Filebeat для сбора логов Docker контейнеров
3. Создайте Logstash pipeline для парсинга Nginx access log
4. Настройте структурированное логирование в приложении (JSON)
5. Разверните Loki + Promtail в Kubernetes
COURSE_DATA,
        ],

        // ===================== MODULE 9: SECURITY =====================
        [
            'title' => '9.1 Container Security: Trivy, Docker Bench, Best Practices',
            'slug' => 'devops-9-1-container-security',
            'type' => 'text',
            'sort_order' => 22,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Container Security: Trivy, Docker Bench, Best Practices

### Why Container Security

Контейнеры не изолируют полностью: общее ядро, общие системные вызовы. Атака на контейнер может скомпрометировать хост.

### Docker Security Best Practices

```dockerfile
# ❌ ПЛОХО — небезопасный контейнер
FROM node:20
RUN npm install -g some-package
COPY . .
USER root
CMD ["npm", "start"]
EXPOSE 3000

# ✅ ХОРОШО — безопасный контейнер
FROM node:20-alpine AS build

# Non-root user
RUN addgroup -g 1001 -S appgroup && \
    adduser -S appuser -u 1001 -G appgroup

# Установка только production зависимостей
WORKDIR /app
COPY package*.json ./
RUN npm ci --only=production && npm cache clean --force

# Copy from build stage
FROM node:20-alpine
WORKDIR /app
COPY --from=build /app/node_modules ./node_modules
COPY --chown=appuser:appgroup dist ./dist

# Security hardening
RUN apk add --no-cache dumb-init && \
    chmod 755 /app && \
    rm -rf /var/cache/apk/*

USER appuser
WORKDIR /app

# Security options
HEALTHCHECK --interval=30s --timeout=3s --start-period=5s --retries=3 \
    CMD wget -qO- http://localhost:3000/health || exit 1

STOPSIGNAL SIGTERM

EXPOSE 3000
ENTRYPOINT ["/usr/bin/dumb-init", "--"]
CMD ["node", "dist/server.js"]

# Метки безопасности
LABEL security.seccomp=default
LABEL security.apparmor=default
```

### Docker Bench Security

```bash
# Запуск Docker Bench Security
docker run --rm --net host \
  -v /etc:/etc:ro \
  -v /var/run/docker.sock:/var/run/docker.sock:ro \
  docker/docker-bench-security

# Результат — проверка 100+ правил CIS Docker Benchmark
# [PASS] 1.1.1 - Ensure the container host has been Hardened
# [WARN] 2.1 - Ensure network traffic is restricted between containers
# [INFO] 3.2 - Ensure that the docker.socket file permissions are set to 644 or more restrictive
# [NOTE] 5.4 - Ensure container is restricted from acquiring additional privileges
```

### Trivy — сканер уязвимостей

```bash
# Установка Trivy
sudo apt-get install -y trivy
# Или Docker
docker run aquasec/trivy:latest image nginx:latest

# Сканирование образов
trivy image nginx:alpine
trivy image myapp:latest --severity CRITICAL,HIGH

# Сканирование файловой системы
trivy fs .
trivy fs ./src --severity CRITICAL

# Сканирование Git репозитория
trivy repo https://github.com/org/myapp

# Сканирование Kubernetes
trivy k8s cluster
trivy k8s deployment myapp -n production

# SARIF вывод (для GitHub)
trivy image --format sarif --output trivy-results.sarif myapp:latest

# Config scan (Kubernetes, Terraform, Dockerfile)
trivy config k8s/deployment.yaml
trivy config --severity CRITICAL terraform/

# Пример: CI/CD integration
trivy image --exit-code 1 --severity CRITICAL myapp:latest
# Если найден CRITICAL — пайплайн упадёт с exit code 1
```

### Docker Security Configuration

```json
// /etc/docker/daemon.json
{
  "icc": false,
  "live-restore": true,
  "userland-proxy": false,
  "no-new-privileges": true,
  "seccomp-profile": "/etc/docker/seccomp.json",
  "log-driver": "json-file",
  "log-opts": {
    "max-size": "10m",
    "max-file": "3"
  },
  "storage-driver": "overlay2",
  "storage-opts": [
    "overlay2.override_kernel_check=true"
  ]
}
```

### Docker Security на хосте

```bash
# Запуск контейнера с ограничениями
docker run -d \
  --security-opt no-new-privileges \
  --security-opt seccomp=default \
  --cap-drop ALL \
  --cap-add NET_BIND_SERVICE \
  --read-only \
  --tmpfs /tmp:size=100M,noexec \
  --tmpfs /var/run:size=50M \
  --user 1001:1001 \
  myapp:latest

# Seccomp профиль
cat << 'EOF' > /etc/docker/seccomp.json
{
  "defaultAction": "SCMP_ACT_ERRNO",
  "architectures": ["SCMP_ARCH_X86_64"],
  "syscalls": [
    {
      "names": ["accept4", "bind", "listen", "read", "write", "open", "close", "mmap", "munmap", "exit", "exit_group"],
      "action": "SCMP_ACT_ALLOW"
    }
  ]
}
EOF

# AppArmor профиль
cat << 'EOF' > /etc/apparmor.d/docker-myapp
#include <tunables/global>
profile docker-myapp flags=(attach_disconnected, mediate_deleted) {
  #include <abstractions/base>
  #include <abstractions/lxc/container>
  
  network,
  
  /proc/sys/net/** r,
  /etc/resolv.conf r,
  /etc/hosts r,
  
  /app/** rwk,
  /tmp/** rwk,
  
  deny /proc/** w,
  deny /sys/** w,
}
EOF
```

### Практические задания

1. Запустите Docker Bench Security и исправьте WARN-ы
2. Просканируйте образ приложения через Trivy (CRITICAL + HIGH)
3. Настройте seccomp профиль для контейнера
4. Запустите контейнер с minimal capabilities (cap-drop all)
5. Интегрируйте Trivy в CI/CD пайплайн
COURSE_DATA,
        ],
        [
            'title' => '9.2 Kubernetes Security: RBAC, Pod Security, Network Policies',
            'slug' => 'devops-9-2-k8s-security',
            'type' => 'text',
            'sort_order' => 23,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Kubernetes Security: RBAC, Pod Security, Network Policies

### RBAC (Role-Based Access Control)

```yaml
# rbac.yaml — полный набор RBAC
---
# ServiceAccount для приложения
apiVersion: v1
kind: ServiceAccount
metadata:
  name: myapp-sa
  namespace: production
  annotations:
    eks.amazonaws.com/role-arn: arn:aws:iam::xxx:role/myapp-role

---
# Role — права в рамках namespace
apiVersion: rbac.authorization.k8s.io/v1
kind: Role
metadata:
  namespace: production
  name: myapp-role
rules:
  - apiGroups: [""]
    resources: ["pods", "services", "configmaps", "secrets"]
    verbs: ["get", "list", "watch"]
  - apiGroups: ["apps"]
    resources: ["deployments", "statefulsets"]
    verbs: ["get", "list", "watch"]
  - apiGroups: [""]
    resources: ["pods/log"]
    verbs: ["get", "list"]

---
# RoleBinding — привязка SA к Role
apiVersion: rbac.authorization.k8s.io/v1
kind: RoleBinding
metadata:
  namespace: production
  name: myapp-role-binding
subjects:
  - kind: ServiceAccount
    name: myapp-sa
    namespace: production
roleRef:
  kind: Role
  name: myapp-role
  apiGroup: rbac.authorization.k8s.io

---
# ClusterRole — права на весь кластер
apiVersion: rbac.authorization.k8s.io/v1
kind: ClusterRole
metadata:
  name: cluster-reader
rules:
  - apiGroups: [""]
    resources: ["nodes", "namespaces", "persistentvolumes"]
    verbs: ["get", "list", "watch"]

---
# ClusterRoleBinding
apiVersion: rbac.authorization.k8s.io/v1
kind: ClusterRoleBinding
metadata:
  name: cluster-reader-binding
subjects:
  - kind: User
    name: devops-team
    apiGroup: rbac.authorization.k8s.io
roleRef:
  kind: ClusterRole
  name: cluster-reader
  apiGroup: rbac.authorization.k8s.io
```

### Pod Security Standards (Pod Security Admission)

```yaml
# pod-security.yaml
---
# Применение политики на namespace
apiVersion: v1
kind: Namespace
metadata:
  name: production
  labels:
    pod-security.kubernetes.io/enforce: restricted
    pod-security.kubernetes.io/audit: restricted
    pod-security.kubernetes.io/warn: baseline

---
# Безопасный Pod (Restricted)
apiVersion: v1
kind: Pod
metadata:
  name: secure-pod
spec:
  securityContext:
    runAsNonRoot: true
    seccompProfile:
      type: RuntimeDefault
  containers:
    - name: app
      image: myapp:latest
      securityContext:
        allowPrivilegeEscalation: false
        capabilities:
          drop: ["ALL"]
        readOnlyRootFilesystem: true
        runAsUser: 1001
        runAsGroup: 1001
      resources:
        limits:
          cpu: "500m"
          memory: "512Mi"
```

### Network Policies

```yaml
# network-policies.yaml
---
# Deny all ingress (default-deny)
apiVersion: networking.k8s.io/v1
kind: NetworkPolicy
metadata:
  name: deny-all-ingress
  namespace: production
spec:
  podSelector: {}
  policyTypes:
    - Ingress

---
# Allow only API to DB
apiVersion: networking.k8s.io/v1
kind: NetworkPolicy
metadata:
  name: api-to-db
  namespace: production
spec:
  podSelector:
    matchLabels:
      app: postgres
  policyTypes:
    - Ingress
  ingress:
    - from:
        - podSelector:
            matchLabels:
              app: api
      ports:
        - port: 5432
          protocol: TCP

---
# Allow monitoring (Prometheus)
apiVersion: networking.k8s.io/v1
kind: NetworkPolicy
metadata:
  name: allow-monitoring
  namespace: production
spec:
  podSelector:
    matchLabels:
      app: api
  policyTypes:
    - Ingress
  ingress:
    - from:
        - namespaceSelector:
            matchLabels:
              name: monitoring
      ports:
        - port: 3000
          protocol: TCP

---
# Egress — only DNS & specific IPs
apiVersion: networking.k8s.io/v1
kind: NetworkPolicy
metadata:
  name: api-egress
  namespace: production
spec:
  podSelector:
    matchLabels:
      app: api
  policyTypes:
    - Egress
  egress:
    - to:
        - namespaceSelector: {}
      ports:
        - port: 53
          protocol: UDP
        - port: 53
          protocol: TCP
    - to:
        - ipBlock:
            cidr: 10.0.0.0/8
    - to:
        - ipBlock:
            cidr: 0.0.0.0/0
          except:
            - 10.0.0.0/8
      ports:
        - port: 443
          protocol: TCP
```

### OPA Gatekeeper — политики как код

```yaml
# constraint-template.yaml
apiVersion: templates.gatekeeper.sh/v1
kind: ConstraintTemplate
metadata:
  name: k8srequiredlabels
spec:
  crd:
    spec:
      names:
        kind: K8sRequiredLabels
      validation:
        openAPIV3Schema:
          type: object
          properties:
            labels:
              type: array
              items:
                type: string
  targets:
    - target: admission.k8s.gatekeeper.sh
      rego: |
        package k8srequiredlabels
        violation[{"msg": msg}] {
          provided := {label | input.review.object.metadata.labels[label]}
          required := {label | label := input.parameters.labels[_]}
          missing := required - provided
          count(missing) > 0
          msg := sprintf("Missing labels: %v", [missing])
        }

---
# constraint.yaml
apiVersion: constraints.gatekeeper.sh/v1beta1
kind: K8sRequiredLabels
metadata:
  name: require-prod-labels
spec:
  match:
    kinds:
      - apiGroups: [""]
        kinds: ["Pod"]
      - apiGroups: ["apps"]
        kinds: ["Deployment"]
    namespaces: ["production"]
  parameters:
    labels: ["app", "env", "team", "cost-center"]
```

### Secrets Management

```yaml
# External Secrets Operator
apiVersion: external-secrets.io/v1beta1
kind: SecretStore
metadata:
  name: vault-backend
spec:
  provider:
    vault:
      server: "https://vault.example.com"
      path: "secret"
      version: "v2"
      auth:
        kubernetes:
          mountPath: "kubernetes"
          role: "myapp-role"
          serviceAccountRef:
            name: "myapp-sa"

---
---
apiVersion: external-secrets.io/v1beta1
kind: ExternalSecret
metadata:
  name: app-secrets
spec:
  refreshInterval: "1h"
  secretStoreRef:
    name: vault-backend
    kind: SecretStore
  target:
    name: app-secrets
  data:
    - secretKey: DB_PASSWORD
      remoteRef:
        key: secret/data/myapp/production
        property: db_password
    - secretKey: API_KEY
      remoteRef:
        key: secret/data/myapp/production
        property: api_key
```

### Практические задания

1. Создайте RBAC: ServiceAccount + Role + RoleBinding для CI/CD
2. Настройте NetworkPolicy: API → DB, deny all ingress
3. Примените Pod Security Standards (restricted profile)
4. Установите OPA Gatekeeper и создайте политику на labels
5. Настройте External Secrets Operator с Vault
COURSE_DATA,
        ],
        [
            'title' => '📝 Тест: Infrastructure as Code и CI/CD',
            'slug' => 'quiz-devops-5-6-infra-cicd',
            'type' => 'quiz',
            'sort_order' => 24,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Тест: Infrastructure as Code и CI/CD',
                'passing_score' => 70,
                'questions' => [
                    ['question' => 'Что делает terraform plan?', 'type' => 'single', 'options' => ['Применяет изменения', 'Показывает что изменится', 'Удаляет ресурсы', 'Создаёт state'], 'correct_answer' => 1, 'explanation' => 'terraform plan показывает изменения без их применения.', 'xp' => 5],
                    ['question' => 'Где Terraform хранит состояние?', 'type' => 'single', 'options' => ['В БД', 'В state файле', 'В YAML', 'В переменных'], 'correct_answer' => 1, 'explanation' => 'Состояние хранится в terraform.tfstate (локально или удалённо).', 'xp' => 10],
                    ['question' => 'Какой протокол использует Ansible для подключения к серверам?', 'type' => 'single', 'options' => ['HTTP', 'SSH', 'RDP', 'Telnet'], 'correct_answer' => 1, 'explanation' => 'Ansible использует SSH (agentless).', 'xp' => 10],
                    ['question' => 'Что такое GitHub Actions Runner?', 'type' => 'single', 'options' => ['Сервер для кода', 'Сервер для выполнения пайплайнов', 'База данных', 'DNS'], 'correct_answer' => 1, 'explanation' => 'Runner — это агент, который выполняет GitHub Actions workflow.', 'xp' => 10],
                    ['question' => 'Что такое Jenkins Pipeline как код?', 'type' => 'single', 'options' => ['Jenkinsfile', 'Jenkins.xml', 'Jenkins.py', 'Jenkins.json'], 'correct_answer' => 0, 'explanation' => 'Jenkins Pipeline определяется в Jenkinsfile (Groovy).', 'xp' => 10],
                    ['question' => 'Какой файл определяет пайплайн в GitLab CI?', 'type' => 'single', 'options' => ['.github/workflows/*.yml', '.gitlab-ci.yml', 'Jenkinsfile', 'pipeline.yml'], 'correct_answer' => 1, 'explanation' => 'GitLab CI использует .gitlab-ci.yml.', 'xp' => 10],
                    ['question' => 'Что делает terraform workspace?', 'type' => 'single', 'options' => ['Создаёт VPC', 'Изолирует state для окружений', 'Запускает EC2', 'Управляет Docker'], 'correct_answer' => 1, 'explanation' => 'Workspaces изолируют state для разных окружений (dev/staging/prod).', 'xp' => 15],
                    ['question' => 'Как Ansible шифрует секреты?', 'type' => 'single', 'options' => ['Ansible Crypt', 'Ansible Vault', 'Ansible Secrets', 'Ansible Encrypt'], 'correct_answer' => 1, 'explanation' => 'Ansible Vault шифрует файлы с секретами.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],

        // ===================== MODULE 10: ФИНАЛЬНЫЙ ПРОЕКТ =====================
        [
            'title' => '10.1 Финальный проект: Production-grade DevOps Pipeline',
            'slug' => 'devops-10-1-final-project',
            'type' => 'text',
            'sort_order' => 25,
            'is_free' => false,
            'content' => <<<'COURSE_DATA'
## Финальный проект: Production-grade DevOps Pipeline

### Описание проекта

В этом финальном проекте вы создадите **полный production-grade DevOps pipeline** для микросервисного приложения. Проект объединяет всё, что вы изучили: Docker, Kubernetes, Terraform, CI/CD, мониторинг и безопасность.

### Архитектура проекта

```
                     ┌────────────────┐
                     │   GitHub Repo  │
                     └───────┬────────┘
                             │ push
                     ┌───────▼────────┐
                     │ GitHub Actions  │
                     │  CI/CD Pipeline │
                     └───────┬────────┘
                             │
         ┌───────────────────┼───────────────────┐
         ▼                   ▼                   ▼
┌─────────────────┐ ┌─────────────────┐ ┌─────────────────┐
│     AWS EKS      │ │   AWS RDS       │ │  AWS ElastiCache │
│  (Kubernetes)    │ │  (PostgreSQL)   │ │    (Redis)       │
└────────┬─────────┘ └─────────────────┘ └─────────────────┘
         │
    ┌────┴────┐
    │         │
    ▼         ▼
┌────────┐ ┌────────┐
│  API   │ │  Web   │
│  SVC   │ │  SVC   │
└────────┘ └────────┘
    │         │
    └────┬────┘
         ▼
┌─────────────────┐
│  Prometheus +     │
│  Grafana + Loki   │
│  (Monitoring)     │
└─────────────────┘
```

### Шаг 1: Инфраструктура (Terraform)

```hcl
# terraform/main.tf
module "vpc" {
  source = "terraform-aws-modules/vpc/aws"
  name   = "${var.project}-vpc"
  cidr   = "10.0.0.0/16"

  azs             = ["us-east-1a", "us-east-1b", "us-east-1c"]
  private_subnets = ["10.0.1.0/24", "10.0.2.0/24", "10.0.3.0/24"]
  public_subnets  = ["10.0.101.0/24", "10.0.102.0/24", "10.0.103.0/24"]

  enable_nat_gateway     = true
  single_nat_gateway     = false
  enable_dns_hostnames   = true
  enable_dns_support     = true

  tags = { Environment = var.environment, Project = var.project }
}

module "eks" {
  source  = "terraform-aws-modules/eks/aws"
  version = "~> 20.0"

  cluster_name    = "${var.project}-${var.environment}"
  cluster_version = "1.29"

  vpc_id     = module.vpc.vpc_id
  subnet_ids = module.vpc.private_subnets

  cluster_endpoint_public_access = var.environment == "production" ? false : true

  eks_managed_node_groups = {
    main = {
      min_size     = 2
      max_size     = 10
      desired_size = 3
      instance_types = ["t3.medium", "t3.large"]
      capacity_type  = var.environment == "production" ? "ON_DEMAND" : "SPOT"
    }
  }

  tags = { Environment = var.environment, Project = var.project }
}

module "rds" {
  source = "terraform-aws-modules/rds/aws"

  identifier = "${var.project}-${var.environment}-db"

  engine               = "postgres"
  engine_version       = "16.3"
  family               = "postgres16"
  major_engine_version = "16"
  instance_class       = "db.t3.medium"

  allocated_storage     = 50
  max_allocated_storage = 100
  storage_encrypted     = true

  db_name  = var.db_name
  username = var.db_username
  password = random_password.db.result

  multi_az               = var.environment == "production"
  backup_retention_period = var.environment == "production" ? 30 : 7

  vpc_security_group_ids = [module.security_group_rds.security_group_id]
  db_subnet_group_name   = module.vpc.database_subnet_group

  deletion_protection = var.environment == "production"
  skip_final_snapshot = var.environment != "production"

  tags = { Environment = var.environment, Project = var.project }
}
```

### Шаг 2: CI/CD Pipeline

```yaml
# .github/workflows/deploy.yml
name: Full Pipeline
on:
  push:
    branches: [main]
  pull_request:
    branches: [main]

jobs:
  lint-test:
    uses: ./.github/workflows/lint-test.yml
  
  build-scan:
    needs: lint-test
    uses: ./.github/workflows/build-scan.yml
    secrets: inherit

  deploy-staging:
    needs: build-scan
    if: github.ref == 'refs/heads/main'
    uses: ./.github/workflows/deploy-k8s.yml
    with:
      environment: staging
    secrets: inherit

  deploy-production:
    needs: deploy-staging
    if: startsWith(github.ref, 'refs/tags/v')
    uses: ./.github/workflows/deploy-k8s.yml
    with:
      environment: production
    secrets: inherit
    environment:
      name: production
      url: https://app.example.com
```

### Шаг 3: Kubernetes манифесты

```yaml
# k8s/namespace.yaml
apiVersion: v1
kind: Namespace
metadata:
  name: myapp-${ENVIRONMENT}
  labels:
    environment: ${ENVIRONMENT}
    pod-security.kubernetes.io/enforce: restricted

---
# k8s/deployment.yaml
apiVersion: apps/v1
kind: Deployment
metadata:
  name: myapp-api
  namespace: myapp-${ENVIRONMENT}
spec:
  replicas: 3
  strategy:
    type: RollingUpdate
    rollingUpdate:
      maxUnavailable: 0
      maxSurge: 1
  selector:
    matchLabels:
      app: myapp-api
  template:
    metadata:
      labels:
        app: myapp-api
    spec:
      serviceAccountName: myapp-sa
      securityContext:
        runAsNonRoot: true
        seccompProfile:
          type: RuntimeDefault
      containers:
        - name: api
          image: ghcr.io/myorg/myapp:${IMAGE_TAG}
          ports:
            - containerPort: 3000
          env:
            - name: DB_HOST
              value: ${DB_HOST}
            - name: DB_NAME
              valueFrom:
                secretKeyRef:
                  name: db-secret
                  key: db_name
            - name: DB_USER
              valueFrom:
                secretKeyRef:
                  name: db-secret
                  key: db_username
            - name: DB_PASSWORD
              valueFrom:
                secretKeyRef:
                  name: db-secret
                  key: db_password
            - name: REDIS_URL
              value: redis://redis-service:6379
          resources:
            requests:
              cpu: "100m"
              memory: "256Mi"
            limits:
              cpu: "500m"
              memory: "512Mi"
          securityContext:
            allowPrivilegeEscalation: false
            capabilities:
              drop: ["ALL"]
            readOnlyRootFilesystem: true
          livenessProbe:
            httpGet:
              path: /healthz
              port: 3000
            initialDelaySeconds: 30
            periodSeconds: 10
          readinessProbe:
            httpGet:
              path: /ready
              port: 3000
            initialDelaySeconds: 5
            periodSeconds: 5
```

### Шаг 4: Мониторинг

```yaml
# monitoring/servicemonitor.yaml
apiVersion: monitoring.coreos.com/v1
kind: ServiceMonitor
metadata:
  name: myapp-monitor
  namespace: myapp-${ENVIRONMENT}
spec:
  selector:
    matchLabels:
      app: myapp-api
  endpoints:
    - port: metrics
      interval: 15s
      path: /metrics

---
# monitoring/grafana-dashboard.json
# Импорт дашборда через ConfigMap
apiVersion: v1
kind: ConfigMap
metadata:
  name: myapp-dashboard
  namespace: monitoring
  labels:
    grafana_dashboard: "1"
data:
  myapp-dashboard.json: |
    {
      "title": "MyApp ${ENVIRONMENT}",
      "uid": "myapp-${ENVIRONMENT}",
      "panels": [
        {"title": "RPS", "type": "graph", "datasource": "Prometheus"},
        {"title": "P99 Latency", "type": "graph", "datasource": "Prometheus"},
        {"title": "Error Rate", "type": "graph", "datasource": "Prometheus"},
        {"title": "CPU & Memory", "type": "graph", "datasource": "Prometheus"}
      ]
    }
```

### Шаг 5: Запуск проекта

```bash
# 1. Клонируем шаблон
git clone https://github.com/org/devops-final-project
cd devops-final-project

# 2. Настраиваем окружение
cp terraform/terraform.tfvars.example terraform/terraform.tfvars
# Редактируем terraform.tfvars

# 3. Разворачиваем инфраструктуру
cd terraform
terraform init
terraform workspace new staging
terraform plan -var-file=staging.tfvars
terraform apply -var-file=staging.tfvars

# 4. Настраиваем kubectl
aws eks update-kubeconfig --name myapp-staging --region us-east-1

# 5. Устанавливаем Helm чарты
helm repo add prometheus-community https://prometheus-community.github.io/helm-charts
helm install prometheus prometheus-community/kube-prometheus-stack \
  --namespace monitoring --create-namespace

helm repo add ingress-nginx https://kubernetes.github.io/ingress-nginx
helm install ingress-nginx ingress-nginx/ingress-nginx \
  --namespace ingress --create-namespace

# 6. Деплоим приложение
kubectl apply -k k8s/overlays/staging

# 7. Проверяем
kubectl get all -n myapp-staging
kubectl port-forward svc/myapp-api 3000:3000 -n myapp-staging
curl http://localhost:3000/health

# 8. Запускаем CI/CD
git add .
git commit -m "chore: initial deploy"
git push origin main
# GitHub Actions запустит пайплайн

# 9. Мониторинг
kubectl port-forward svc/prometheus-grafana 3000:80 -n monitoring
# Открыть http://localhost:3000 — Grafana dashboard
```

### Что вы получите в результате

```bash
├── .github/workflows/      # CI/CD пайплайны
├── terraform/              # IaC для AWS
│   ├── modules/            # Модули VPC, EKS, RDS
│   ├── environments/       # staging, production
│   └── backend.tf          # S3 backend
├── k8s/
│   ├── base/               # Базовые манифесты
│   ├── overlays/           # Overlay для окружений
│   ├── monitoring/         # ServiceMonitor, dashboards
│   └── security/           # RBAC, NetworkPolicies
├── helm/                   # Helm chart для приложения
├── monitoring/             # Prometheus, Grafana, Loki
├── docker-compose.yml      # Локальная разработка
├── Dockerfile              # Production сборка
└── src/                    # Исходный код
```

### Финальные требования

- ✅ Terraform разворачивает VPC + EKS + RDS
- ✅ CI/CD: lint → test → build → scan → deploy
- ✅ HPA: автоскейлинг по CPU (70%)
- ✅ Prometheus + Grafana: мониторинг метрик
- ✅ Loki: централизованное логирование
- ✅ RBAC + NetworkPolicies: безопасность
- ✅ RollingUpdate: zero-downtime деплой
- ✅ Health checks: liveness + readiness probes

### Практические задания

1. Реализуйте полную инфраструктуру через Terraform (VPC + EKS + RDS)
2. Настройте CI/CD пайплайн с деплоем в EKS
3. Установите Prometheus + Grafana для мониторинга
4. Настройте HPA для автоскейлинга
5. Реализуйте Network Policies для изоляции сервисов
COURSE_DATA,
        ],
        [
            'title' => '📝 Финальный тест: DevOps PRO',
            'slug' => 'quiz-devops-final',
            'type' => 'quiz',
            'sort_order' => 26,
            'is_free' => false,
            'content' => json_encode([
                'quiz_title' => 'Финальный тест: DevOps PRO',
                'passing_score' => 80,
                'questions' => [
                    ['question' => 'Что такое Infrastructure as Code?', 'type' => 'single', 'options' => ['Ручное управление серверами', 'Управление инфраструктурой через код', 'Документация', 'CI/CD'], 'correct_answer' => 1, 'explanation' => 'IaC — практика управления инфраструктурой через декларативные конфигурации.', 'xp' => 10],
                    ['question' => 'Что делает HorizontalPodAutoscaler?', 'type' => 'single', 'options' => ['Масштабирует ноды', 'Масштабирует поды по метрикам', 'Меняет версию', 'Удаляет поды'], 'correct_answer' => 1, 'explanation' => 'HPA автоматически масштабирует количество подов по CPU/метрикам.', 'xp' => 10],
                    ['question' => 'Какой инструмент для сканирования уязвимостей Docker?', 'type' => 'single', 'options' => ['Nmap', 'Trivy', 'Wireshark', 'Metasploit'], 'correct_answer' => 1, 'explanation' => 'Trivy — популярный сканер уязвимостей контейнеров.', 'xp' => 10],
                    ['question' => 'Какой протокол использует Prometheus для сбора метрик?', 'type' => 'single', 'options' => ['HTTP pull', 'SSH', 'UDP push', 'TCP stream'], 'correct_answer' => 0, 'explanation' => 'Prometheus использует pull-модель через HTTP (scrape).', 'xp' => 15],
                    ['question' => 'Что делает terraform workspace?', 'type' => 'single', 'options' => ['Создаёт ресурсы', 'Изолирует state для окружений', 'Удаляет ресурсы', 'Синхронизирует конфиги'], 'correct_answer' => 1, 'explanation' => 'Workspaces позволяют управлять разными окружениями с одним кодом.', 'xp' => 15],
                    ['question' => 'Какой тип Service в K8s используется для внешнего доступа?', 'type' => 'single', 'options' => ['ClusterIP', 'NodePort', 'LoadBalancer', 'Headless'], 'correct_answer' => 2, 'explanation' => 'LoadBalancer создаёт внешний балансировщик (например, AWS ALB).', 'xp' => 10],
                    ['question' => 'Что такое RBAC в Kubernetes?', 'type' => 'single', 'options' => ['Сеть', 'Управление доступом', 'Мониторинг', 'Хранилище'], 'correct_answer' => 1, 'explanation' => 'RBAC — Role-Based Access Control для управления правами.', 'xp' => 15],
                    ['question' => 'Какой язык запросов используется в Prometheus?', 'type' => 'single', 'options' => ['SQL', 'PromQL', 'GraphQL', 'LogQL'], 'correct_answer' => 1, 'explanation' => 'PromQL — язык запросов Prometheus для метрик.', 'xp' => 10],
                    ['question' => 'Что делает NetworkPolicy в K8s?', 'type' => 'single', 'options' => ['Управляет сетью хостов', 'Контролирует трафик между подами', 'Настраивает DNS', 'Шифрует трафик'], 'correct_answer' => 1, 'explanation' => 'NetworkPolicy контролирует входящий/исходящий трафик между подами.', 'xp' => 15],
                    ['question' => 'Что такое Helm?', 'type' => 'single', 'options' => ['CI инструмент', 'Пакетный менеджер K8s', 'Мониторинг', 'Сеть'], 'correct_answer' => 1, 'explanation' => 'Helm — пакетный менеджер для упрощения деплоя K8s приложений.', 'xp' => 10],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ],
    ],
];
