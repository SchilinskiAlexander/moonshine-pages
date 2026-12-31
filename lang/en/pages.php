<?php

declare(strict_types=1);

return [
    'admin' => [
        'menu' => 'Content',
        'title' => 'Pages',
        'name' => 'Title',
        'slug' => 'Slug',
        'slug_hint' => 'Part of the address. Leave empty to generate it from the title.',
        'content' => 'Content',
        'content_hint' => 'Markdown; HTML is allowed.',
        'url' => 'Address',
        'parent' => 'Parent page',
        'template' => 'Template',
        'sort' => 'Order',
        'is_published' => 'Published',
        'is_home' => 'Home page',
        'show_in_menu' => 'In menu',
    ],
    'templates' => [
        'default' => 'Default',
    ],
];
