@extends($layout)

{{-- @var \SchilinskiAlexander\MoonShinePages\Models\Page $page --}}

@section('title', $page->title)

@section('content')
    <article class="prose max-w-3xl">
        @unless ($page->is_home)
            <h1>{{ $page->title }}</h1>
        @endunless

        {{-- Inhalt wird nur von Admins gepflegt; Markdown mit erlaubtem HTML. --}}
        {!! $page->html() !!}
    </article>
@endsection
