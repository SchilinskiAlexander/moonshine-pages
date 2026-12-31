<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShinePages\MoonShine;

use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\Support\Attributes\Icon;
use MoonShine\Support\Enums\SortDirection;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Url;
use SchilinskiAlexander\MoonShinePages\Models\Page;
use SchilinskiAlexander\MoonShineTranslatable\Fields\Translatable;

/**
 * Inhaltsseiten (Menü: Inhalte).
 *
 * @extends ModelResource<Page>
 */
#[Icon('document-text')]
#[Group('moonshine-pages::pages.admin.menu', 'document-text', translatable: true)]
#[Order(60)]
class PageResource extends ModelResource
{
    protected string $model = Page::class;

    protected string $column = 'title';

    protected string $sortColumn = 'sort';

    protected SortDirection $sortDirection = SortDirection::ASC;

    /** @var list<string> */
    protected array $with = ['parent'];

    public function getTitle(): string
    {
        return self::label('title');
    }

    public static function label(string $key): string
    {
        return (string) __("moonshine-pages::pages.admin.{$key}");
    }

    protected function pages(): array
    {
        return [
            IndexPage::class,
            PageFormPage::class,
            DetailPage::class,
        ];
    }

    protected function indexFields(): iterable
    {
        return [
            Translatable::make(self::label('name'), 'title'),
            Url::make(self::label('url'), 'slug', static fn (Page $page): string => $page->url())->blank(),
            BelongsTo::make(self::label('parent'), 'parent', formatted: static fn (Page $page): string => (string) $page->title, resource: self::class)->nullable(),
            Text::make(self::label('template'), 'template'),
            Number::make(self::label('sort'), 'sort'),
            Switcher::make(self::label('show_in_menu'), 'show_in_menu')->updateOnPreview(),
            Switcher::make(self::label('is_published'), 'is_published')->updateOnPreview(),
        ];
    }

    protected function detailFields(): iterable
    {
        return $this->indexFields();
    }

    protected function search(): array
    {
        return ['id', 'title', 'slug'];
    }
}
