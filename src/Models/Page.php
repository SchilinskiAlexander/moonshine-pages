<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShinePages\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use SchilinskiAlexander\MoonShinePages\Database\Factories\PageFactory;
use SchilinskiAlexander\MoonShineTranslatable\Concerns\HasTranslatableSlugs;
use Spatie\Translatable\HasTranslations;

/**
 * Inhaltsseite. Der Pfad ergibt sich aus den Slugs der übergeordneten Seiten.
 *
 * @property int $id
 * @property int|null $parent_id
 * @property string $title
 * @property string $slug
 * @property string|null $content
 * @property string $template
 * @property bool $is_published
 * @property bool $is_home
 * @property bool $show_in_menu
 * @property int $sort
 * @property int|null $wp_id
 * @property Carbon $updated_at
 * @property-read Page|null $parent
 */
class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use HasFactory;

    use HasTranslatableSlugs;
    use HasTranslations;

    /** Schutz vor Endlosschleifen bei fehlerhaften Eltern-Ketten. */
    private const int MAX_DEPTH = 10;

    protected $table = 'pages';

    protected $guarded = ['id'];

    /** @var list<string> */
    public array $translatable = ['title', 'slug', 'content'];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'is_home' => 'boolean',
            'show_in_menu' => 'boolean',
            'sort' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Es gibt höchstens eine Startseite.
        static::saved(static function (Page $page): void {
            if ($page->is_home) {
                self::query()->whereKeyNot($page->id)->where('is_home', true)->update(['is_home' => false]);
            }
        });
    }

    protected static function newFactory(): PageFactory
    {
        return PageFactory::new();
    }

    public function slugSource(): string
    {
        return 'title';
    }

    /**
     * Slugs müssen nur unter derselben übergeordneten Seite eindeutig sein.
     *
     * @param  Builder<covariant Model>  $query
     * @return Builder<covariant Model>
     */
    public function slugScope(Builder $query): Builder
    {
        return $query->where('parent_id', $this->parent_id);
    }

    /**
     * @return BelongsTo<Page, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * @return HasMany<Page, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort')->orderBy('id');
    }

    /**
     * @param  Builder<Page>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * Pfad ohne führenden Schrägstrich, z. B. „sonderseiten/analoge-uhr“.
     */
    public function path(?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $segments = [];
        $page = $this;

        for ($depth = 0; $page !== null && $depth < self::MAX_DEPTH; $depth++) {
            array_unshift($segments, (string) $page->getTranslation('slug', $locale));
            $page = $page->parent;
        }

        return implode('/', array_filter($segments, static fn (string $segment): bool => $segment !== ''));
    }

    public function url(?string $locale = null): string
    {
        return $this->is_home ? url('/') : url($this->path($locale));
    }

    /**
     * Veröffentlichte Seite zu einem Pfad, z. B. aus der aktuellen Anfrage.
     */
    public static function findByPath(string $path, ?string $locale = null): ?self
    {
        $locale ??= app()->getLocale();
        $path = trim($path, '/');

        if ($path === '') {
            return null;
        }

        $segments = explode('/', $path);
        $last = end($segments);

        // Kandidaten über den letzten Slug, dann vollständigen Pfad vergleichen.
        return self::query()
            ->published()
            ->where("slug->{$locale}", $last)
            ->with('parent.parent.parent')
            ->get()
            ->first(static fn (Page $page): bool => $page->path($locale) === $path);
    }

    public static function home(): ?self
    {
        return self::query()->published()->where('is_home', true)->first();
    }

    /**
     * Seiten für das Hauptmenü.
     *
     * @return Collection<int, Page>
     */
    public static function menu(): Collection
    {
        return self::query()
            ->published()
            ->where('show_in_menu', true)
            ->with('parent.parent.parent')
            ->orderBy('sort')
            ->orderBy('id')
            ->get();
    }

    /**
     * Inhalt als HTML. Markdown wird umgewandelt; HTML ist erlaubt, da nur
     * Admins die Seiten pflegen.
     */
    public function html(): string
    {
        $content = (string) $this->content;

        return $content === ''
            ? ''
            : Str::markdown($content, ['html_input' => 'allow', 'allow_unsafe_links' => false]);
    }

    /**
     * Blade-View der gewählten Vorlage; unbekannte Vorlagen fallen auf „default“ zurück.
     */
    public function view(): string
    {
        /** @var array<string, string> $templates */
        $templates = (array) config('moonshine-pages.templates', []);
        $view = $templates[$this->template] ?? null;

        return is_string($view) && view()->exists($view) ? $view : 'moonshine-pages::page';
    }
}
