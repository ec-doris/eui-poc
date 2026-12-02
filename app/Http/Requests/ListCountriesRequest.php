<?php

namespace App\Http\Requests;

use App\Enums\EuStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListCountriesRequest extends FormRequest
{
    /**
     * Columns the table may be sorted on.
     *
     * @var list<string>
     */
    public const SORTABLE_COLUMNS = [
        'name',
        'capital',
        'eu_status',
        'eu_accession_year',
        'population',
        'area_km2',
        'gdp_per_capita_eur',
        'currency_code',
    ];

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::enum(EuStatus::class)],
            'sort' => ['nullable', Rule::in(self::SORTABLE_COLUMNS)],
            'order' => ['nullable', Rule::in(['asc', 'desc'])],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}
