# 🚀 Энциклопедия космоса — Инструкции по разработке

## Описание проекта
Web-приложение «Энциклопедия космоса» — информационный портал на PHP + MySQL с системой авторизации, панелью администратора, комментариями, лайками, избранным, поиском и викториной.

---

## 🛠 Технологический стек
- **Backend:** PHP 8
- **База данных:** MySQL (через PDO)
- **Frontend:** HTML5, CSS3, JavaScript
- **Сервер:** Apache (XAMPP / OpenServer / Denver)

---

## 📁 Структура проекта

```
/space-encyclopedia/
│
├── index.php                   ← Главная страница
├── search.php                  ← Глобальный поиск
│
├── /auth/
│   ├── login.php               ← Вход
│   ├── register.php            ← Регистрация
│   └── logout.php              ← Выход
│
├── /user/
│   ├── profile.php             ← Личный кабинет
│   └── favorites.php           ← Избранное
│
├── /planets/
│   ├── index.php               ← Список планет
│   └── view.php?id=X           ← Страница планеты
│
├── /stars/
│   ├── index.php               ← Список звёзд
│   └── view.php?id=X           ← Страница звезды
│
├── /missions/
│   ├── index.php               ← Список миссий (с фильтрами)
│   └── view.php?id=X           ← Страница миссии
│
├── /facts/
│   └── index.php               ← Интересные факты (с категориями)
│
├── /quiz/
│   ├── index.php               ← Викторина
│   └── results.php             ← Рейтинг результатов
│
├── /admin/
│   ├── index.php               ← Дашборд администратора
│   ├── planets.php             ← CRUD планет
│   ├── stars.php               ← CRUD звёзд
│   ├── missions.php            ← CRUD миссий
│   ├── facts.php               ← CRUD фактов
│   ├── quiz.php                ← CRUD вопросов викторины
│   ├── users.php               ← Управление пользователями
│   ├── comments.php            ← Модерация комментариев
│   └── stats.php               ← Статистика
│
├── /includes/
│   ├── db.php                  ← Подключение к БД (PDO)
│   ├── auth.php                ← Функции авторизации
│   ├── functions.php           ← Вспомогательные функции
│   ├── header.php              ← Шапка сайта
│   └── footer.php              ← Подвал сайта
│
├── /css/
│   └── style.css               ← Все стили сайта
│
├── /js/
│   └── main.js                 ← JavaScript (анимации, AJAX)
│
├── /images/
│   ├── /planets/               ← Изображения планет
│   ├── /stars/                 ← Изображения звёзд
│   └── /missions/              ← Изображения миссий
│
└── /database/
    └── space.sql               ← Дамп БД с тестовыми данными
```

---

## 🗄 База данных

### Название БД: `space_encyclopedia`

### Таблицы:

#### `users` — Пользователи
```sql
id, username, email, password (bcrypt), role (user/admin),
is_blocked (0/1), created_at
```

#### `planets` — Планеты
```sql
id, name, diameter, mass, moons, distance_from_sun,
description, image, views
```

#### `stars` — Звёзды
```sql
id, name, type, mass, distance, description, image, views
```

#### `missions` — Космические миссии
```sql
id, name, country, year, description,
status (active/completed/failed), image, views
```

#### `facts` — Интересные факты
```sql
id, title, content, category
```

#### `comments` — Комментарии
```sql
id, user_id (FK users), object_type (planet/star/mission),
object_id, content, is_approved (0/1), created_at
```

#### `likes` — Лайки
```sql
id, user_id (FK users), object_type, object_id
UNIQUE(user_id, object_type, object_id)
```

#### `favorites` — Избранное
```sql
id, user_id (FK users), object_type, object_id, added_at
UNIQUE(user_id, object_type, object_id)
```

#### `quiz_questions` — Вопросы викторины
```sql
id, question, option_a, option_b, option_c, option_d,
correct_answer (a/b/c/d)
```

#### `quiz_results` — Результаты викторины
```sql
id, user_id (FK users, nullable), username, score, total, created_at
```

---

## 🔐 Система авторизации

- Регистрация: валидация email, уникальность username, хэширование пароля через `password_hash()`
- Вход: проверка через `password_verify()`, запись в `$_SESSION`
- Сессия хранит: `user_id`, `username`, `role`
- Проверка роли: функция `isAdmin()` в `auth.php`
- Защита страниц: `requireLogin()` и `requireAdmin()` в начале каждого защищённого файла

---

## 🎨 Дизайн

- **Тема:** тёмная космическая (фон #0a0a1a, акценты #4fc3f7, #7c4dff)
- **Шрифт:** Orbitron (заголовки) + Roboto (текст) — Google Fonts
- **Анимация:** звёздное небо на canvas (JavaScript)
- **Карточки:** с эффектом свечения при наведении (glow effect)
- **Навигация:** фиксированная шапка с прозрачным фоном + blur

---

## 🔒 Безопасность

1. Все запросы к БД — только через PDO с параметризованными запросами
2. Вывод данных — через `htmlspecialchars()` для защиты от XSS
3. Пароли — `password_hash()` / `password_verify()` (bcrypt)
4. Проверка прав доступа на каждой защищённой странице
5. CSRF-токены на формах (в `$_SESSION['csrf_token']`)

---

## ✅ Порядок разработки

### Этап 1 — База данных
- [ ] Создать файл `database/space.sql`
- [ ] Все таблицы с тестовыми данными (8 планет, 10 звёзд, 10 миссий, 15 фактов, 10 вопросов)
- [ ] Тестовый admin: login `admin@space.ru` / pass `admin123`
- [ ] Тестовый user: login `user@space.ru` / pass `user123`

### Этап 2 — Базовая структура
- [ ] `includes/db.php` — PDO подключение
- [ ] `includes/auth.php` — функции авторизации
- [ ] `includes/functions.php` — вспомогательные функции
- [ ] `includes/header.php` — шапка с навигацией
- [ ] `includes/footer.php` — подвал
- [ ] `css/style.css` — полные стили
- [ ] `js/main.js` — анимация звёзд + вспомогательный JS

### Этап 3 — Главная страница
- [ ] `index.php` — приветствие, случайный факт, счётчики (планет/звёзд/миссий), топ просматриваемых

### Этап 4 — Авторизация
- [ ] `auth/register.php` — форма регистрации с валидацией
- [ ] `auth/login.php` — форма входа
- [ ] `auth/logout.php` — выход

### Этап 5 — Разделы контента
- [ ] `planets/index.php` + `planets/view.php`
- [ ] `stars/index.php` + `stars/view.php`
- [ ] `missions/index.php` (с фильтрами) + `missions/view.php`
- [ ] `facts/index.php` (с категориями)

### Этап 6 — Поиск
- [ ] `search.php` — поиск по планетам, звёздам, миссиям, фактам

### Этап 7 — Викторина
- [ ] `quiz/index.php` — прохождение теста
- [ ] `quiz/results.php` — таблица лидеров

### Этап 8 — Пользовательские функции
- [ ] `user/profile.php` — личный кабинет
- [ ] `user/favorites.php` — избранное
- [ ] AJAX-обработчики для лайков и избранного
- [ ] Комментарии на страницах объектов

### Этап 9 — Панель администратора
- [ ] `admin/index.php` — дашборд со статистикой
- [ ] CRUD для всех сущностей (планеты, звёзды, миссии, факты, вопросы)
- [ ] `admin/users.php` — управление пользователями
- [ ] `admin/comments.php` — модерация
- [ ] `admin/stats.php` — статистика просмотров

### Этап 10 — Финальная полировка
- [ ] Проверка всех форм и валидации
- [ ] Проверка адаптивности
- [ ] Финальный тест всех функций
- [ ] Пуш на GitHub

---

## 🚀 Запуск проекта

1. Установить XAMPP / OpenServer
2. Скопировать папку проекта в `htdocs/space-encyclopedia`
3. Открыть phpMyAdmin → создать БД `space_encyclopedia`
4. Импортировать `database/space.sql`
5. Открыть в браузере: `http://localhost/space-encyclopedia`

---

## 👤 Тестовые аккаунты

| Роль | Email | Пароль |
|------|-------|--------|
| Администратор | admin@space.ru | admin123 |
| Пользователь | user@space.ru | user123 |

---

*Проект разработан в рамках учебной практики по web-разработке*
