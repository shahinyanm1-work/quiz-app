<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Quiz App (Laravel 10)

Короткая система квизов на Laravel: пользователь выбирает квиз, отвечает на вопросы (single, multiple, text) и сохраняет результат.

## Назначение
Минимальное веб‑приложение для проведения квизов без фронтенд‑фреймворков: Blade + Tailwind CDN, MySQL.

## Структура БД
- `quizzes`: квизы (title, description)
- `questions`: вопросы (quiz_id, text, type: single|multiple|text, position)
- `options`: варианты ответов (question_id, text, position)
- `responses`: прохождения квиза (quiz_id, user_id?, ip_address)
- `response_answers`: ответы (response_id, question_id, option_id?, text_answer?)

Связи:
- Quiz hasMany Questions, hasMany Responses
- Question belongsTo Quiz, hasMany Options, hasMany ResponseAnswers
- Option belongsTo Question
- Response belongsTo Quiz, hasMany ResponseAnswers
- ResponseAnswer belongsTo Response, Question, Option

## Запуск (локально)
1) Установить зависимости
```bash
composer install
```
2) Настроить окружение
```bash
cp .env.example .env
php artisan key:generate
# задать параметры DB_* под вашу MySQL
```
3) Миграции и сиды (создаст демо‑квиз)
```bash
php artisan migrate --seed
```
4) Запустить сервер
```bash
php artisan serve
```

## Маршруты
- `/` или `/quizzes` — список квизов
- `/quizzes/{quiz}` — прохождение выбранного квиза
- `POST /quizzes/{quiz}/responses` — отправка ответов
- `/quizzes/{quiz}/responses/{response}` — просмотр результата

## Демонстрация функционала
Откройте `/` и выберите демо‑квиз. Ответьте на вопросы: одиночный выбор, множественный выбор и текст. После отправки вы будете перенаправлены на страницу результата с отображением данных по каждому вопросу.
