<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShinePages\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use SchilinskiAlexander\MoonShinePages\Models\Page;

final class PageController
{
    public function home(): View
    {
        $page = Page::home();

        abort_if($page === null, 404);

        return $this->render($page);
    }

    public function show(Request $request): View|RedirectResponse
    {
        $page = Page::findByPath($request->path());

        abort_if($page === null, 404);

        // Die Startseite gibt es nur unter „/“ (keine doppelten Inhalte).
        if ($page->is_home && config('moonshine-pages.home_route', true)) {
            return redirect('/', 301);
        }

        return $this->render($page);
    }

    private function render(Page $page): View
    {
        return view($page->view(), [
            'page' => $page,
            'layout' => self::layout(),
        ]);
    }

    public static function layout(): string
    {
        $layout = config('moonshine-pages.layout') ?? config('moonshine-shop.layout');

        return is_string($layout) && $layout !== '' ? $layout : 'moonshine-pages::layout';
    }
}
