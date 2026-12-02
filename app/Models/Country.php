<?php

namespace App\Models;

use App\Enums\EuStatus;
use Database\Factories\CountryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'iso_code',
    'capital',
    'eu_status',
    'eu_accession_year',
    'population',
    'area_km2',
    'gdp_per_capita_eur',
    'currency_code',
    'is_euro_area',
    'is_schengen',
])]
class Country extends Model
{
    /** @use HasFactory<CountryFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'eu_status' => EuStatus::class,
            'eu_accession_year' => 'integer',
            'population' => 'integer',
            'area_km2' => 'integer',
            'gdp_per_capita_eur' => 'integer',
            'is_euro_area' => 'boolean',
            'is_schengen' => 'boolean',
        ];
    }
}
