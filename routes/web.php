<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use SchilinskiAlexander\MoonShinePages\Http\Controllers\PageController;

Route::middleware('web')->group(static function (): void {
    if (config('moonshine-pages.home_route', true)) {
        Route::get('/', [PageController::class, 'home'])->name('pages.home');
    }

    // Fallback: greift erst, wenn keine andere Route passt (Shop, Admin, Rechtstexte …).
    if (config('moonshine-pages.fallback_route', true)) {
        Route::fallback([PageController::class, 'show'])->name('pages.show');
    }
});
