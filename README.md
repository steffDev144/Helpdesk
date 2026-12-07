# Helpdesk

Сервис заявок (тикетов) на Laravel 12 + Docker (Sail).
Учебный проект для портфолио: роли, статусы, бизнес-логика, тесты.

## Стек
- PHP 8.5
- Laravel 12
- MySQL 8.0 (Docker)
- PHPUnit (тесты)

## Запуск

```bash
# 1. Клонировать репозиторий
git clone https://github.com/ТВОЙ_НИК/helpdesk.git
cd helpdesk

# 2. Скопировать .env
cp .env.example .env

# 3. Поднять контейнеры
./vendor/bin/sail up -d

# 4. Установить зависимости (если папка vendor пустая)
./vendor/bin/sail composer install

# 5. Сгенерировать ключ
./vendor/bin/sail artisan key:generate

# 6. Накатить миграции и сиды
./vendor/bin/sail artisan migrate:fresh --seed
