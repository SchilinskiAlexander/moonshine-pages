{{-- Schlichtes Ersatz-Layout, falls weder moonshine-pages.layout noch ein Shop-Layout gesetzt ist. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') – {{ config('app.name') }}</title>
</head>
<body>
    <header>
        <a href="{{ url('/') }}">{{ config('app.name') }}</a>
        @include('moonshine-pages::menu')
    </header>
    <main>
        @yield('content')
    </main>
</body>
</html>
