<?php

declare(strict_types=1);

return [
    'admin' => [
        'menu' => 'Контент',
        'title' => 'Страницы',
        'name' => 'Заголовок',
        'slug' => 'Слаг',
        'slug_hint' => 'Часть адреса. Оставьте пустым, чтобы создать его из заголовка.',
        'content' => 'Содержание',
        'content_hint' => 'Markdown; HTML допускается.',
        'url' => 'Адрес',
        'parent' => 'Родительская страница',
        'template' => 'Шаблон',
        'sort' => 'Порядок',
        'is_published' => 'Опубликовано',
        'is_home' => 'Главная страница',
        'show_in_menu' => 'В меню',
    ],
    'templates' => [
        'default' => 'Стандартный',
    ],
];
