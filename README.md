# Fleuré — бутик премиальных цветов

Готовый PHP/MySQL-проект интернет-магазина цветов для лабораторной работы.

## Запуск в XAMPP
1. Скопируйте папку `fleure_working` в `C:\xampp\htdocs\`.
2. Запустите Apache и MySQL в XAMPP.
3. Откройте phpMyAdmin: `http://localhost:8080/phpmyadmin/` или `http://localhost/phpmyadmin/`.
4. Импортируйте файл `database/fleure.sql`.
5. Откройте сайт: `http://localhost:8080/fleure_working/`.

## Доступ администратора
Email: `admin@fleure.local`
Пароль: `admin123`

## Доступ клиента
Email: `anna@example.com`
Пароль: `client123`

## API
Perenual API подключается в файле `includes/db.php` через переменную `$PERENUAL_API_KEY`.

## В проекте есть
- русифицированный luxury-дизайн;
- главная страница;
- каталог с фильтрами;
- карточка товара;
- корзина;
- регистрация и авторизация;
- личный кабинет;
- контактная форма;
- админ-панель;
- CRUD для таблиц базы данных;
- вывод SQL-представлений;
- страница с подключением Plant API.
