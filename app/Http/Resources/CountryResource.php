<?php

namespace App\Http\Resources;

use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Country
 */
class CountryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'iso_code' => $this->iso_code,
            'capital' => $this->capital,
            'eu_status' => $this->eu_status->value,
            'eu_status_label' => $this->eu_status->label(),
            'eu_accession_year' => $this->eu_accession_year,
            'population' => $this->population,
            'area_km2' => $this->area_km2,
            'gdp_per_capita_eur' => $this->gdp_per_capita_eur,
            'currency_code' => $this->currency_code,
            'is_euro_area' => $this->is_euro_area,
            'is_schengen' => $this->is_schengen,
        ];
    }
}
