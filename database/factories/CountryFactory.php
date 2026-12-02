<?php

namespace Database\Factories;

use App\Enums\EuStatus;
use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Country>
 */
class CountryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->country(),
            'iso_code' => fake()->unique()->countryCode(),
            'capital' => fake()->city(),
            'eu_status' => EuStatus::Member,
            'eu_accession_year' => fake()->numberBetween(1958, 2013),
            'population' => fake()->numberBetween(30_000, 85_000_000),
            'area_km2' => fake()->numberBetween(150, 650_000),
            'gdp_per_capita_eur' => fake()->numberBetween(4_000, 120_000),
            'currency_code' => 'EUR',
            'is_euro_area' => true,
            'is_schengen' => true,
        ];
    }

    /**
     * Indicate that the country is an EU candidate.
     */
    public function candidate(): static
    {
        return $this->state(fn (array $attributes) => [
            'eu_status' => EuStatus::Candidate,
            'eu_accession_year' => null,
            'is_euro_area' => false,
            'is_schengen' => false,
        ]);
    }

    /**
     * Indicate that the country is an EFTA member.
     */
    public function efta(): static
    {
        return $this->state(fn (array $attributes) => [
            'eu_status' => EuStatus::Efta,
            'eu_accession_year' => null,
            'is_euro_area' => false,
        ]);
    }
}
