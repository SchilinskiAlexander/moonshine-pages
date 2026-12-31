<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShinePages\MoonShine;

use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Components\Layout\Column;
use MoonShine\UI\Components\Layout\Grid;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Switcher;
use SchilinskiAlexander\MoonShinePages\Models\Page;
use SchilinskiAlexander\MoonShineTranslatable\Fields\Translatable;
use SchilinskiAlexander\MoonShineTranslatable\Support\Locales;

/**
 * @extends FormPage<PageResource, Page>
 */
class PageFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        $t = PageResource::label(...);

        return [
            Grid::make([
                Column::make([
                    Box::make([
                        ID::make(),
                        Translatable::make($t('name'), 'title')->required(),
                        Translatable::make($t('slug'), 'slug')->hint($t('slug_hint')),
                        Translatable::make($t('content'), 'content')
                            ->textarea()
                            ->hint($t('content_hint'))
                            ->customAttributes(['rows' => 25]),
                    ]),
                ], colSpan: 9),
                Column::make([
                    Box::make([
                        Switcher::make($t('is_published'), 'is_published'),
                        Switcher::make($t('is_home'), 'is_home'),
                        Switcher::make($t('show_in_menu'), 'show_in_menu'),
                        Number::make($t('sort'), 'sort')->default(0),
                        BelongsTo::make(
                            $t('parent'),
                            'parent',
                            formatted: static fn (Page $page): string => (string) $page->title,
                            resource: PageResource::class,
                        )->nullable()->searchable(),
                        Select::make($t('template'), 'template')
                            ->options(self::templateOptions())
                            ->default('default'),
                    ]),
                ], colSpan: 3),
            ]),
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function templateOptions(): array
    {
        $options = [];

        foreach (array_keys((array) config('moonshine-pages.templates', [])) as $key) {
            $key = (string) $key;
            $label = "moonshine-pages::pages.templates.{$key}";
            $options[$key] = __($label) !== $label ? (string) __($label) : Str::headline($key);
        }

        return $options;
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [
            ...Locales::rules('title', ['required', 'string', 'max:255']),
            ...Locales::rules('slug', ['nullable', 'string', 'max:255', 'alpha_dash']),
            ...Locales::rules('content', ['nullable', 'string']),
            'parent_id' => [
                'nullable',
                'integer',
                'exists:pages,id',
                // Eine Seite kann nicht ihre eigene übergeordnete Seite sein.
                Rule::notIn(array_filter([$item->getKey()])),
            ],
            'template' => ['required', Rule::in(array_keys(self::templateOptions()))],
            'sort' => ['nullable', 'integer'],
        ];
    }
}
