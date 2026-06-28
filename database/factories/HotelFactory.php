<?php

namespace Database\Factories;

use App\Models\Hotel;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Collection;

/**
 * @extends Factory<Hotel>
 */
class HotelFactory extends Factory
{
    protected $model = Hotel::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => self::buildTranslations(fn () => fake()->words(rand(2, 5), true)),
            'description' => self::buildTranslations(fn () => fake()->optional(0.8)->paragraph()),
            'image' => null,
            'status' => fake()->randomElement([Hotel::STATUS_ACTIVE, Hotel::STATUS_INACTIVE]),
            'address' => fake()->optional(0.9)->streetAddress(),
            'phone' => fake()->optional(0.85)->phoneNumber(),
            'email' => fake()->optional(0.85)->safeEmail(),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Hotel::STATUS_ACTIVE,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Hotel::STATUS_INACTIVE,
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
