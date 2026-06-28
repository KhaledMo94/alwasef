<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Collection;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    protected $model = Category::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => self::buildTranslations(fn () => fake()->words(rand(2, 4), true)),
            'description' => self::buildTranslations(fn () => fake()->optional(0.85)->paragraph()),
            'image' => null,
        ];
    }

    /**
     * @return array<string, string|null>
     */
    protected static function buildTranslations(callable $valueFactory): array
    {
        $out = [];
        foreach (self::localeCodes() as $code) {
            $out[$code] = $valueFactory($code);
        }

        return $out;
    }

    /**
     * @return list<string>
     */
    protected static function localeCodes(): array
    {
        $codes = Collection::make(config('app.application_locales', [['code' => 'en']]))
            ->map(fn ($locale) => is_array($locale) ? ($locale['code'] ?? null) : $locale)
            ->filter()
            ->values()
            ->all();

        return $codes !== [] ? $codes : ['en'];
    }
}
