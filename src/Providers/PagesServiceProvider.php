<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShinePages\Providers;

use Illuminate\Support\ServiceProvider;
use MoonShine\Contracts\Core\DependencyInjection\CoreContract;
use MoonShine\Laravel\DependencyInjection\MoonShineConfigurator;
use SchilinskiAlexander\MoonShinePages\MoonShine\PageResource;

final class PagesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../../config/moonshine-pages.php', 'moonshine-pages');
    }

    /**
     * @param  CoreContract<MoonShineConfigurator>  $core
     */
    public function boot(CoreContract $core): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
        $this->loadTranslationsFrom(__DIR__.'/../../lang', 'moonshine-pages');
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'moonshine-pages');

        // Routen erst nach allen anderen Providern laden, damit die Startseite
        // und die Fallback-Route keine Routen der App oder anderer Plugins verdecken.
        $this->app->booted(function (): void {
            if (! $this->app->routesAreCached()) {
                require __DIR__.'/../../routes/web.php';
            }
        });

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../../config/moonshine-pages.php' => config_path('moonshine-pages.php'),
            ], 'moonshine-pages-config');

            $this->publishes([
                __DIR__.'/../../lang' => $this->app->langPath('vendor/moonshine-pages'),
            ], 'moonshine-pages-lang');

            $this->publishes([
                __DIR__.'/../../resources/views' => resource_path('views/vendor/moonshine-pages'),
            ], 'moonshine-pages-views');
        }

        $core->resources([
            PageResource::class,
        ]);
    }
}
