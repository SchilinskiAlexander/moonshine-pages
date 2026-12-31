# moonshine-pages

[English](README.md) | [Deutsch](README.de.md) | **Русский**

Страницы с контентом для [MoonShine](https://getmoonshine.app) v5 (Laravel 13): вложенные страницы, шаблоны для особых страниц, главная страница и меню.

Требуется `schilinskialexander/moonshine-translatable`.

![moonshine-pages: Снимок экрана 1](https://raw.githubusercontent.com/SchilinskiAlexander/moonshine-pages/main/docs/images/pages.png)

![moonshine-pages: Снимок экрана 2](https://raw.githubusercontent.com/SchilinskiAlexander/moonshine-pages/main/docs/images/pages-form.png)

## Возможности

- Страницы с переводимыми заголовком, слагом и содержанием (Markdown, HTML допускается)
- Вложенные страницы: путь складывается из слагов родительских страниц, например `/sonderseiten/analoge-uhr`
- Пустые слаги создаются из заголовка; существующие слаги (например, из WordPress) не меняются
- Одну страницу можно отметить как главную, она открывается по адресу `/` (ее собственный путь перенаправляет туда с кодом 301)
- Пункты меню через «В меню» и «Порядок», фрагмент `moonshine-pages::menu`
- Шаблоны для особых страниц через собственные представления Blade приложения
- Управление в админ-панели: «Контент → Страницы»

Страницы выводятся через резервный маршрут (fallback). Он срабатывает, только если не подошел никакой другой маршрут, поэтому магазин, личный кабинет, правовые тексты и админ-панель всегда имеют приоритет.

## Установка

```bash
composer require schilinskialexander/moonshine-pages
php artisan migrate
```

ServiceProvider определяется автоматически (package discovery). Если главную страницу должен выводить плагин, удалите отдельный маршрут для `/` в приложении (`routes/web.php`).

### Меню в макете

```blade
@includeIf('moonshine-pages::menu')
```

### Особые страницы

Создайте представление в приложении, например `resources/views/pages/analoge-uhr.blade.php`:

```blade
@extends($layout)

@section('title', $page->title)

@section('content')
    {{-- ваша собственная структура --}}
@endsection
```

и добавьте его в опубликованную конфигурацию:

```php
'templates' => [
    'default' => 'moonshine-pages::page',
    'analoge-uhr' => 'pages.analoge-uhr',
],
```

После этого шаблон можно выбрать в админ-панели. Вместо неизвестных шаблонов используется «Стандартный».

### Настройка

```bash
php artisan vendor:publish --tag=moonshine-pages-config
php artisan vendor:publish --tag=moonshine-pages-lang
php artisan vendor:publish --tag=moonshine-pages-views
```

| Ключ | По умолчанию | Значение |
|---|---|---|
| `layout` | `null` | Макет Blade; `null` = макет магазина, иначе простой макет плагина |
| `templates` | `default` | Шаблоны: ключ => представление |
| `home_route` | `true` | Главная страница по адресу `/` |
| `fallback_route` | `true` | Выводить страницы по их пути |

## Разработка

```bash
composer install
composer test      # Pest
composer lint      # Pint
composer analyse   # Larastan
```

## Связанные пакеты

| Пакет | Назначение | Связь |
|---|---|---|
| [moonshine-translatable](https://github.com/SchilinskiAlexander/moonshine-translatable/blob/main/README.ru.md) | Переводимые поля, slug и языковые префиксы | обязателен |
| [moonshine-seo](https://github.com/SchilinskiAlexander/moonshine-seo/blob/main/README.ru.md) | Метатеги, Schema.org, карта сайта и перенаправления | необязательная интеграция |

Все пакеты предназначены для MoonShine 5: [обзор на Packagist](https://packagist.org/users/SchilinskiAlexander/packages/).

## Поддержать проект

Если этот пакет экономит вам время, вы можете сказать спасибо через [GitHub Sponsors](https://github.com/sponsors/SchilinskiAlexander). Я коплю на парусный катамаран. ⛵

## Лицензия

MIT, см. [LICENSE](LICENSE).
