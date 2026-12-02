<?php

use App\Models\Country;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('paginates countries sorted by name by default', function () {
    Country::factory()->create(['name' => 'Belgium', 'iso_code' => 'BE']);
    Country::factory()->create(['name' => 'Austria', 'iso_code' => 'AT']);
    Country::factory()->create(['name' => 'Croatia', 'iso_code' => 'HR']);

    $this->getJson(route('api.countries.index', ['per_page' => 2]))
        ->assertOk()
        ->assertJsonPath('meta.total', 3)
        ->assertJsonPath('meta.per_page', 2)
        ->assertJsonPath('data.0.name', 'Austria')
        ->assertJsonPath('data.1.name', 'Belgium')
        ->assertJsonPath('data.0.eu_status_label', 'EU member')
        ->assertJsonPath('summary.countries', 3)
        ->assertJsonCount(2, 'data');
});

it('searches by name, capital or iso code', function () {
    Country::factory()->create(['name' => 'France', 'capital' => 'Paris', 'iso_code' => 'FR']);
    Country::factory()->create(['name' => 'Germany', 'capital' => 'Berlin', 'iso_code' => 'DE']);

    $this->getJson(route('api.countries.index', ['search' => 'pari']))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.iso_code', 'FR');
});

it('filters by eu status', function () {
    Country::factory()->create(['iso_code' => 'AT']);
    Country::factory()->candidate()->create(['iso_code' => 'RS']);
    Country::factory()->efta()->create(['iso_code' => 'NO']);

    $this->getJson(route('api.countries.index', ['status' => 'candidate']))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.iso_code', 'RS')
        ->assertJsonPath('summary.members', 1);
});

it('sorts by an allowed column in descending order', function () {
    Country::factory()->create(['iso_code' => 'MT', 'population' => 500_000]);
    Country::factory()->create(['iso_code' => 'DE', 'population' => 83_000_000]);

    $this->getJson(route('api.countries.index', ['sort' => 'population', 'order' => 'desc']))
        ->assertOk()
        ->assertJsonPath('data.0.iso_code', 'DE');
});

it('rejects invalid query parameters', function (array $query, string $field) {
    $this->getJson(route('api.countries.index', $query))
        ->assertUnprocessable()
        ->assertJsonValidationErrors($field);
})->with([
    'unknown sort column' => [['sort' => 'password'], 'sort'],
    'unknown order' => [['order' => 'sideways'], 'order'],
    'unknown status' => [['status' => 'planet'], 'status'],
    'page size too large' => [['per_page' => 1000], 'per_page'],
]);
