# moonshine-pages

[English](README.md) | **Deutsch** | [Русский](README.ru.md)

Inhaltsseiten für [MoonShine](https://getmoonshine.app) v5 (Laravel 13): Unterseiten, Vorlagen für Sonderseiten, Startseite und Menü.

Benötigt `schilinskialexander/moonshine-translatable`.

![moonshine-pages: Bildschirmfoto 1](https://raw.githubusercontent.com/SchilinskiAlexander/moonshine-pages/main/docs/images/pages.png)

![moonshine-pages: Bildschirmfoto 2](https://raw.githubusercontent.com/SchilinskiAlexander/moonshine-pages/main/docs/images/pages-form.png)

## Funktionen

- Seiten mit übersetzbarem Titel, Slug und Inhalt (Markdown, HTML erlaubt)
- Unterseiten: Der Pfad ergibt sich aus den Slugs der Elternseiten, z. B. `/sonderseiten/analoge-uhr`
- Slugs werden aus dem Titel erzeugt, wenn sie leer sind; vorhandene Slugs (z. B. aus WordPress) bleiben unverändert
- Eine Seite kann als Startseite markiert werden und erscheint unter `/` (ihr eigener Pfad leitet per 301 dorthin um)
- Menüeinträge über „Im Menü“ und „Reihenfolge“, Partial `moonshine-pages::menu`
- Vorlagen für Sonderseiten über eigene Blade-Views der App
- Admin unter „Inhalte → Seiten“

Seiten werden über eine Fallback-Route ausgeliefert. Sie greift erst, wenn keine andere Route passt, sodass Shop, Konto, Rechtstexte und Admin immer Vorrang haben.

## Installation

```bash
composer require schilinskialexander/moonshine-pages
php artisan migrate
```

Der ServiceProvider wird automatisch erkannt (Package Discovery). Eine eigene Route für `/` in der App (`routes/web.php`) muss entfernt werden, wenn die Startseite aus dem Plugin kommen soll.

### Menü im Layout

```blade
@includeIf('moonshine-pages::menu')
```

### Sonderseiten

View in der App anlegen, z. B. `resources/views/pages/analoge-uhr.blade.php`:

```blade
@extends($layout)

@section('title', $page->title)

@section('content')
    {{-- eigener Aufbau --}}
@endsection
```

und in der veröffentlichten Konfiguration eintragen:

```php
'templates' => [
    'default' => 'moonshine-pages::page',
    'analoge-uhr' => 'pages.analoge-uhr',
],
```

Danach steht die Vorlage im Admin zur Auswahl. Unbekannte Vorlagen fallen auf „Standard“ zurück.

### Konfiguration

```bash
php artisan vendor:publish --tag=moonshine-pages-config
php artisan vendor:publish --tag=moonshine-pages-lang
php artisan vendor:publish --tag=moonshine-pages-views
```

| Schlüssel | Standard | Bedeutung |
|---|---|---|
| `layout` | `null` | Blade-Layout; `null` = Shop-Layout, sonst schlichtes Plugin-Layout |
| `templates` | `default` | Vorlagen: Schlüssel => View |
| `home_route` | `true` | Startseite unter `/` |
| `fallback_route` | `true` | Seiten unter ihrem Pfad ausliefern |

## Entwicklung

```bash
composer install
composer test      # Pest
composer lint      # Pint
composer analyse   # Larastan
```

## Verwandte Pakete

| Paket | Zweck | Beziehung |
|---|---|---|
| [moonshine-translatable](https://github.com/SchilinskiAlexander/moonshine-translatable/blob/main/README.de.md) | Übersetzbare Felder, Slugs und Sprachpräfixe | erforderlich |
| [moonshine-seo](https://github.com/SchilinskiAlexander/moonshine-seo/blob/main/README.de.md) | Meta-Tags, Schema.org, Sitemap und Weiterleitungen | optionale Anbindung |

Alle Pakete sind für MoonShine 5: [Übersicht auf Packagist](https://packagist.org/users/SchilinskiAlexander/packages/).

## Unterstützen

Wenn dir dieses Paket Zeit spart, kannst du dich über [GitHub Sponsors](https://github.com/sponsors/SchilinskiAlexander) bedanken. Ich spare auf einen Segelkatamaran. ⛵

## Lizenz

MIT, siehe [LICENSE](LICENSE).
