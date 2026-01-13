# Техническое задание

## 1) БЕКЕНД

### Общее описание
Создать интернет-магазин на фреймворке Laravel, обеспечивающий удобный интерфейс для пользователей и администраторов, с возможностью управления товарами, категориями, заказами и пользователями.

### Основные функции
#### Для пользователей:
- Регистрация и авторизация
- Просмотр каталога товаров с фильтрами и поиском
- Просмотр детальной информации о товаре
- Добавление товаров в корзину
- Оформление заказа
- Просмотр истории заказов и статусов
- Личный кабинет с возможностью редактирования профиля

#### Для администраторов:
- Управление товарами (создание, редактирование, удаление)
- Управление категориями товаров
- Управление заказами (просмотр, изменение статусов)
- Управление пользователями (просмотр, блокировка)
- Просмотр статистики продаж

#### Технические требования
- Использовать Laravel последней стабильной версии
- База данных: PostgreSQL
- Аутентификация
- REST API для взаимодействия фронтенда
- Валидация данных на сервере
- Использование миграций и сидеров для базы данных
- Тесты: минимум базовые юнит и функциональные тесты

### Дополнительно
- Реализовать систему ролей и прав доступа (middleware)
- Обеспечить защиту от CSRF, XSS и других распространенных уязвимостей
- Логирование действий администратора
- Возможность экспорта заказов в CSV
- Полноценный импорт товаров из 1С

### Примерное описание моделей в БД

```code
# Модель User
- id: integer, PK
- name: string
- email: string, unique
- password: string
- role: enum('user', 'admin'), default 'user'
- is_active: boolean, default true
- timestamps

# Модель Category
- id: integer, PK
- name: string
- slug: string, unique
- description: text, nullable
- parent_id: integer, nullable, FK -> categories.id (для вложенных категорий)
- timestamps

# Модель Product
- id: integer, PK
- category_id: integer, FK -> categories.id
- name: string
- slug: string, unique
- description: text
- price: decimal(10,2)
- stock_quantity: integer
- is_active: boolean, default true
- timestamps

# Модель ProductImage
- id: integer, PK
- product_id: integer, FK -> products.id
- image_path: string
- is_main: boolean, default false
- timestamps

# Модель CartItem
- id: integer, PK
- user_id: integer, FK -> users.id
- product_id: integer, FK -> products.id
- quantity: integer
- timestamps

# Модель Order
- id: integer, PK
- user_id: integer, FK -> users.id
- status: enum('new', 'processing', 'shipped', 'delivered', 'cancelled'), default 'new'
- total_price: decimal(10,2)
- shipping_address: text
- payment_method: enum('card', 'cash', 'paypal', etc.)
- timestamps

# Модель OrderItem
- id: integer, PK
- order_id: integer, FK -> orders.id
- product_id: integer, FK -> products.id
- quantity: integer
- price: decimal(10,2) (цена на момент заказа)
- timestamps
```

ссылка на статью по архитектуре [БД](https://unetway.com/blog/internet-magazin-laravel-primer-struktury-bazy-dannyx)