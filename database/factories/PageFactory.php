<?php

declare(strict_types=1);

namespace SchilinskiAlexander\MoonShinePages\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use SchilinskiAlexander\MoonShinePages\Models\Page;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    protected $model = Page::class;

    public function definition(): array
    {
        return [
            'title' => ['de' => 'Seite '.fake()->unique()->numberBetween(1, 99999)],
            'content' => ['de' => fake()->paragraph()],
            'template' => 'default',
            'is_published' => true,
        ];
    }

    public function draft(): static
    {
        return $this->state(['is_published' => false]);
    }
}
