{{-- Menüeinträge der Seiten; im Layout z. B. mit @includeIf('moonshine-pages::menu') einbinden. --}}
@foreach (\SchilinskiAlexander\MoonShinePages\Models\Page::menu() as $menuPage)
    <a href="{{ $menuPage->url() }}"
       @class(['text-gray-700 hover:text-gray-900', 'font-semibold' => request()->url() === $menuPage->url()])
       @if (request()->url() === $menuPage->url()) aria-current="page" @endif>{{ $menuPage->title }}</a>
@endforeach
