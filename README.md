# WB API Data Fetcher

Laravel приложение для получения данных из WB API и сохранения их в MySQL базу данных.

## Описание

Приложение автоматически получает данные из следующих эндпоинтов согласно [документации API](https://github.com/cy322666/wb-api):
- `/api/orders` - Заказы
- `/api/stocks` - Остатки на складах
- `/api/sales` - Продажи
- `/api/incomes` - Доходы

Все данные сохраняются в базу данных (SQLite или MySQL) с возможностью обновления существующих записей.

##  Быстрый старт

1. Клонируйте репозиторий
2. Установите зависимости: `composer install`
3. Настройте `.env` файл (см. раздел "Настройка окружения")
4. Запустите миграции: `php artisan migrate`
5. Загрузите данные: `php artisan wb:fetch-all`

## Требования

- PHP >= 8.1
- MySQL >= 5.7
- Composer

## Установка

### 1. Клонирование репозитория

```bash
git clone <repository-url>
cd php-test
```

### 2. Установка зависимостей

```bash
composer install
```

### 3. Настройка окружения

Скопируйте файл `.env.example` в `.env`:

```bash
cp .env.example .env
```

Сгенерируйте ключ приложения:

```bash
php artisan key:generate
```

### 4. Настройка базы данных

Обновите настройки подключения к базе данных в файле `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=your_database_host
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

### 5. Миграция базы данных

```bash
php artisan migrate
```

## Структура базы данных

### Таблицы

- **orders** - Заказы
- **stocks** - Остатки на складах
- **sales** - Продажи
- **api_logs** - Логи API запросов

## Использование

### Получение данных из API

#### Получить все данные
```bash
php artisan wb:fetch-all
```

#### Получить только заказы
```bash
php artisan wb:fetch-all --type=orders
```

#### Получить только остатки
```bash
php artisan wb:fetch-all --type=stocks
```

#### Получить только продажи
```bash
php artisan wb:fetch-all --type=sales
```

#### Получить только доходы
```bash
php artisan wb:fetch-all --type=incomes
```

### Автоматическое получение данных

Данные автоматически получаются каждый час через планировщик Laravel. Для его работы добавьте в cron:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## Конфигурация API

Настройки API находятся в `.env`:

```env
WB_API_HOST=109.73.206.144
WB_API_PORT=6969
WB_API_KEY=your_api_key_here
```

**Документация API:** [WB API Documentation](https://github.com/cy322666/wb-api)


## Особенности реализации

### Обработка данных

- Все данные из API сохраняются с использованием `updateOrCreate()`, что позволяет избежать дублирования
- Полные данные из API сохраняются в поле `raw_data` для возможности последующего анализа
- Обработка данных происходит в транзакциях для обеспечения целостности

## Разработка

### Запуск локально

1. Настройте локальную MySQL базу данных
2. Обновите `.env` с локальными настройками
3. Запустите миграции: `php artisan migrate`
4. Запустите команду получения данных: `php artisan wb:fetch-all`


## Пример использования

После настройки и запуска команды `php artisan wb:fetch-all` вы получите:

```bash
Начинаем получение данных: all

Получение заказов...
✓ Обработано заказов: 461

Получение остатков...
✓ Обработано записей об остатках: 499

Получение продаж...
✓ Обработано продаж: 494

Получение доходов...
✓ Обработано записей о доходах: 449

✓ Получение данных успешно завершено!
```

Проверка данных:
```bash
php artisan tinker --execute="echo 'Заказы: ' . App\Models\Order::count() . PHP_EOL;"
```

## Лицензия

MIT

## Контакты

При возникновении вопросов создайте Issue в репозитории проекта.


