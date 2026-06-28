<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Collection;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $purchase = fake()->randomFloat(2, 1, 500);
        $default = round($purchase * fake()->randomFloat(2, 1.05, 1.6), 2);
        $category_ids = Category::pluck('id')->toArray();
        $category_id = fake()->randomElement($category_ids);
        return [
            'category_id' => $category_id,
            'name' => self::buildTranslations(fn () => fake()->words(rand(2, 5), true)),
            'description' => self::buildTranslations(fn () => fake()->optional(0.8)->paragraph()),
            'purchase_price' => $purchase,
            'default_price' => $default,
            'image' => null,
            'status' => fake()->randomElement([Product::STATUS_ACTIVE, Product::STATUS_INACTIVE]),
            'alert_quantity' => fake()->optional(0.4)->numberBetween(1, 50),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Product::STATUS_ACTIVE,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Product::STATUS_INACTIVE,
        ]);
    }

    public function forCategory(Category $category): static
    {
        return $this->state(fn (array $attributes) => [
            'category_id' => $category->id,
        ]);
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
