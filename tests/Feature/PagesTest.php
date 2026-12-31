<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use SchilinskiAlexander\MoonShinePages\Models\Page;

it('erzeugt den Slug aus dem Titel und baut den Pfad über die Eltern', function (): void {
    $parent = Page::factory()->create(['title' => ['de' => 'Sonderseiten']]);
    $child = Page::factory()->create(['title' => ['de' => 'Analoge Uhr'], 'parent_id' => $parent->id]);

    expect($parent->slug)->toBe('sonderseiten')
        ->and($child->slug)->toBe('analoge-uhr')
        ->and($child->path())->toBe('sonderseiten/analoge-uhr')
        ->and($child->url())->toBe(url('sonderseiten/analoge-uhr'));
});

it('hält Slugs nur unter derselben Elternseite eindeutig', function (): void {
    $a = Page::factory()->create(['title' => ['de' => 'A']]);
    $b = Page::factory()->create(['title' => ['de' => 'B']]);

    $first = Page::factory()->create(['title' => ['de' => 'Hilfe'], 'parent_id' => $a->id]);
    $second = Page::factory()->create(['title' => ['de' => 'Hilfe'], 'parent_id' => $b->id]);
    $third = Page::factory()->create(['title' => ['de' => 'Hilfe'], 'parent_id' => $a->id]);

    expect($first->slug)->toBe('hilfe')
        ->and($second->slug)->toBe('hilfe')
        ->and($third->slug)->toBe('hilfe-2');
});

it('übernimmt vorhandene Slugs aus WordPress unverändert', function (): void {
    $page = Page::factory()->create(['title' => ['de' => 'Theme7 für Demo_Player'], 'slug' => ['de' => 'theme7_demo_player']]);

    expect($page->slug)->toBe('theme7_demo_player');
});

it('zeigt veröffentlichte Seiten unter ihrem Pfad', function (): void {
    $parent = Page::factory()->create(['title' => ['de' => 'Sonderseiten']]);
    Page::factory()->create([
        'title' => ['de' => 'Analoge Uhr'],
        'content' => ['de' => "## Uhr für dein Radio\n\nMit **HTML** <span class=\"uhr\">12:00</span>"],
        'parent_id' => $parent->id,
    ]);

    $this->get('/sonderseiten/analoge-uhr')
        ->assertOk()
        ->assertSee('<h1>Analoge Uhr</h1>', false)
        ->assertSee('<strong>HTML</strong>', false)
        ->assertSee('<span class="uhr">12:00</span>', false);
});

it('liefert 404 für Entwürfe, falsche Pfade und Kindseiten ohne Elternpfad', function (): void {
    Page::factory()->draft()->create(['title' => ['de' => 'Geheim']]);
    $parent = Page::factory()->create(['title' => ['de' => 'Eltern']]);
    Page::factory()->create(['title' => ['de' => 'Kind'], 'parent_id' => $parent->id]);

    $this->get('/geheim')->assertNotFound();
    $this->get('/gibt-es-nicht')->assertNotFound();
    $this->get('/kind')->assertNotFound();
    $this->get('/eltern/kind')->assertOk();
});

it('zeigt die Startseite unter / und leitet ihren Pfad dorthin um', function (): void {
    Page::factory()->create(['title' => ['de' => 'Willkommen'], 'content' => ['de' => 'Homepage-Designs'], 'is_home' => true]);

    $this->get('/')->assertOk()->assertSee('Homepage-Designs')->assertDontSee('<h1>Willkommen</h1>', false);
    $this->get('/willkommen')->assertRedirect('/')->assertStatus(301);
});

it('erlaubt nur eine Startseite', function (): void {
    $old = Page::factory()->create(['is_home' => true]);
    $new = Page::factory()->create(['is_home' => true]);

    expect($old->fresh()?->is_home)->toBeFalse()
        ->and($new->fresh()?->is_home)->toBeTrue();
});

it('liefert 404 ohne Startseite', function (): void {
    $this->get('/')->assertNotFound();
});

it('lässt andere Routen vor der Fallback-Route greifen', function (): void {
    Route::middleware('web')->get('shop', static fn (): string => 'Shop-Route');
    Page::factory()->create(['title' => ['de' => 'Shop']]);

    $this->get('/shop')->assertOk()->assertSee('Shop-Route');
});

it('nutzt die Vorlage einer Sonderseite und fällt sonst auf Standard zurück', function (): void {
    view()->addNamespace('test', __DIR__.'/../views');
    config(['moonshine-pages.templates.uhr' => 'test::uhr']);

    $special = Page::factory()->create(['title' => ['de' => 'Uhr'], 'template' => 'uhr']);
    $unknown = Page::factory()->create(['title' => ['de' => 'Alt'], 'template' => 'gibt-es-nicht']);

    expect($special->view())->toBe('test::uhr')
        ->and($unknown->view())->toBe('moonshine-pages::page');

    $this->get('/uhr')->assertOk()->assertSee('Sondervorlage für Uhr');
});

it('listet Menüseiten sortiert und ohne Entwürfe', function (): void {
    Page::factory()->create(['title' => ['de' => 'Zweite'], 'show_in_menu' => true, 'sort' => 2]);
    Page::factory()->create(['title' => ['de' => 'Erste'], 'show_in_menu' => true, 'sort' => 1]);
    Page::factory()->draft()->create(['title' => ['de' => 'Entwurf'], 'show_in_menu' => true]);
    Page::factory()->create(['title' => ['de' => 'Versteckt']]);

    expect(Page::menu()->pluck('title')->all())->toBe(['Erste', 'Zweite']);

    $html = view('moonshine-pages::menu')->render();
    expect($html)->toContain('Erste')->toContain(url('erste'))->not->toContain('Versteckt');
});
