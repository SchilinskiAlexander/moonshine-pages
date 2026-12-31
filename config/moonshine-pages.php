<?php

declare(strict_types=1);

return [
    /*
    | Blade-Layout mit den Sektionen `title` und `content`.
    | null = Layout des Shops (moonshine-shop.layout), sonst das schlichte Layout des Plugins.
    */
    'layout' => null,

    /*
    | Vorlagen für Seiten: Schlüssel => Blade-View. Sonderseiten (z. B. Analoge Uhr)
    | bekommen eine eigene View in der App und werden hier eingetragen:
    |   'analoge-uhr' => 'pages.analoge-uhr',
    | Die View erhält `$page` und `$layout`.
    */
    'templates' => [
        'default' => 'moonshine-pages::page',
    ],

    /*
    | Startseite unter „/“ ausliefern (Seite mit „Startseite“-Markierung).
    */
    'home_route' => true,

    /*
    | Seiten unter beliebigen Pfaden ausliefern (Fallback-Route, nach allen anderen Routen).
    */
    'fallback_route' => true,
];
