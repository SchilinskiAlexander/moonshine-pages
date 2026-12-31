# moonshine-pages

**English** | [Deutsch](README.de.md) | [Русский](README.ru.md)

Content pages for [MoonShine](https://getmoonshine.app) v5 (Laravel 13): subpages, templates for special pages, home page and menu.

Requires `schilinskialexander/moonshine-translatable`.

![moonshine-pages: Screenshot 1](https://raw.githubusercontent.com/SchilinskiAlexander/moonshine-pages/main/docs/images/pages.png)

![moonshine-pages: Screenshot 2](https://raw.githubusercontent.com/SchilinskiAlexander/moonshine-pages/main/docs/images/pages-form.png)

## Features

- Pages with translatable title, slug and content (Markdown, HTML allowed)
- Subpages: the path is built from the slugs of the parent pages, e.g. `/sonderseiten/analoge-uhr`
- Slugs are generated from the title if they are empty; existing slugs (e.g. from WordPress) remain unchanged
- One page can be marked as the home page and appears at `/` (its own path redirects there with a 301)
- Menu entries via “In menu” and “Order”, partial `moonshine-pages::menu`
- Templates for special pages via the app's own Blade views
- Admin under “Content → Pages”

Pages are delivered through a fallback route. It only applies when no other route matches, so shop, account, legal texts and admin always take precedence.

## Installation

```bash
composer require schilinskialexander/moonshine-pages
php artisan migrate
```

The ServiceProvider is detected automatically (package discovery). A separate route for `/` in the app (`routes/web.php`) must be removed if the home page is to come from the plugin.

### Menu in the layout

```blade
@includeIf('moonshine-pages::menu')
```

### Special pages

Create a view in the app, e.g. `resources/views/pages/analoge-uhr.blade.php`:

```blade
@extends($layout)

@section('title', $page->title)

@section('content')
    {{-- your own structure --}}
@endsection
```

and add it to the published configuration:

```php
'templates' => [
    'default' => 'moonshine-pages::page',
    'analoge-uhr' => 'pages.analoge-uhr',
],
```

The template can then be selected in the admin. Unknown templates fall back to “Default”.

### Configuration

```bash
php artisan vendor:publish --tag=moonshine-pages-config
php artisan vendor:publish --tag=moonshine-pages-lang
php artisan vendor:publish --tag=moonshine-pages-views
```

| Key | Default | Meaning |
|---|---|---|
| `layout` | `null` | Blade layout; `null` = shop layout, otherwise a plain plugin layout |
| `templates` | `default` | Templates: key => view |
| `home_route` | `true` | Home page at `/` |
| `fallback_route` | `true` | Deliver pages at their path |

## Development

```bash
composer install
composer test      # Pest
composer lint      # Pint
composer analyse   # Larastan
```

## Related packages

| Package | Purpose | Relation |
|---|---|---|
| [moonshine-translatable](https://github.com/SchilinskiAlexander/moonshine-translatable) | Translatable fields, slugs and locale prefixes for MoonShine | required |
| [moonshine-seo](https://github.com/SchilinskiAlexander/moonshine-seo) | SEO for MoonShine: meta tags, Open Graph, Schema.org, sitemap, robots.txt, redirects and 404 log | optional integration |

All packages target MoonShine 5: [overview on Packagist](https://packagist.org/users/SchilinskiAlexander/packages/).

## Support

If this package saves you time, you can say thank you via [GitHub Sponsors](https://github.com/sponsors/SchilinskiAlexander). I am saving up for a sailing catamaran. ⛵

## License

MIT, see [LICENSE](LICENSE).
