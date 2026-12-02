<?php

namespace App\Http\Controllers\Api;

use App\Enums\EuStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ListCountriesRequest;
use App\Http\Resources\CountryResource;
use App\Models\Country;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CountryController extends Controller
{
    /**
     * List countries with server-side search, status filter, sorting and pagination.
     */
    public function index(ListCountriesRequest $request): AnonymousResourceCollection
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->enum('status', EuStatus::class);

        $countries = Country::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereLike('name', "%{$search}%")
                        ->orWhereLike('capital', "%{$search}%")
                        ->orWhereLike('iso_code', "%{$search}%")
                        ->orWhereLike('currency_code', "%{$search}%");
                });
            })
            ->when($status, fn (Builder $query, EuStatus $status) => $query->where('eu_status', $status))
            ->orderBy($request->input('sort', 'name'), $request->input('order', 'asc'))
            ->orderBy('id')
            ->paginate($request->integer('per_page', 10))
            ->withQueryString();

        return CountryResource::collection($countries)->additional([
            'summary' => $this->summary(),
        ]);
    }

    /**
     * Headline figures for the whole dataset, independent of the current filters.
     *
     * @return array{countries: int, members: int, euro_area: int, eu_population: int}
     */
    private function summary(): array
    {
        $members = Country::query()->where('eu_status', EuStatus::Member);

        return [
            'countries' => Country::query()->count(),
            'members' => (clone $members)->count(),
            'euro_area' => Country::query()->where('is_euro_area', true)->count(),
            'eu_population' => (int) $members->sum('population'),
        ];
    }
}
