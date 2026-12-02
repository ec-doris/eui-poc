<?php

namespace Database\Seeders;

use App\Enums\EuStatus;
use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Seed EU member states, candidate countries and EFTA members.
     *
     * Figures are rounded approximations (population ~2024, GDP per capita in EUR ~2023)
     * intended for demo purposes only.
     */
    public function run(): void
    {
        /** @var list<array{0: string, 1: string, 2: string, 3: EuStatus, 4: ?int, 5: int, 6: int, 7: int, 8: string, 9: bool, 10: bool}> $countries */
        $countries = [
            // name, iso, capital, status, accession, population, area km², GDP/capita €, currency, euro, schengen
            ['Austria', 'AT', 'Vienna', EuStatus::Member, 1995, 9_158_750, 83_879, 52_800, 'EUR', true, true],
            ['Belgium', 'BE', 'Brussels', EuStatus::Member, 1958, 11_832_049, 30_528, 50_700, 'EUR', true, true],
            ['Bulgaria', 'BG', 'Sofia', EuStatus::Member, 2007, 6_445_481, 110_994, 14_500, 'EUR', true, true],
            ['Croatia', 'HR', 'Zagreb', EuStatus::Member, 2013, 3_861_967, 56_594, 20_900, 'EUR', true, true],
            ['Cyprus', 'CY', 'Nicosia', EuStatus::Member, 2004, 933_505, 9_251, 33_800, 'EUR', true, false],
            ['Czechia', 'CZ', 'Prague', EuStatus::Member, 2004, 10_900_555, 78_871, 28_700, 'CZK', false, true],
            ['Denmark', 'DK', 'Copenhagen', EuStatus::Member, 1973, 5_961_249, 42_947, 64_000, 'DKK', false, true],
            ['Estonia', 'EE', 'Tallinn', EuStatus::Member, 2004, 1_374_687, 45_339, 28_000, 'EUR', true, true],
            ['Finland', 'FI', 'Helsinki', EuStatus::Member, 1995, 5_603_851, 338_440, 49_000, 'EUR', true, true],
            ['France', 'FR', 'Paris', EuStatus::Member, 1958, 68_401_997, 551_695, 41_400, 'EUR', true, true],
            ['Germany', 'DE', 'Berlin', EuStatus::Member, 1958, 83_445_000, 357_588, 49_500, 'EUR', true, true],
            ['Greece', 'GR', 'Athens', EuStatus::Member, 1981, 10_397_193, 131_957, 21_000, 'EUR', true, true],
            ['Hungary', 'HU', 'Budapest', EuStatus::Member, 2004, 9_584_627, 93_028, 20_700, 'HUF', false, true],
            ['Ireland', 'IE', 'Dublin', EuStatus::Member, 1973, 5_271_395, 69_825, 96_000, 'EUR', true, false],
            ['Italy', 'IT', 'Rome', EuStatus::Member, 1958, 58_989_749, 302_068, 36_000, 'EUR', true, true],
            ['Latvia', 'LV', 'Riga', EuStatus::Member, 2004, 1_871_882, 64_589, 21_000, 'EUR', true, true],
            ['Lithuania', 'LT', 'Vilnius', EuStatus::Member, 2004, 2_885_891, 65_300, 25_000, 'EUR', true, true],
            ['Luxembourg', 'LU', 'Luxembourg', EuStatus::Member, 1958, 672_050, 2_586, 121_000, 'EUR', true, true],
            ['Malta', 'MT', 'Valletta', EuStatus::Member, 2004, 563_443, 316, 34_000, 'EUR', true, true],
            ['Netherlands', 'NL', 'Amsterdam', EuStatus::Member, 1958, 17_942_942, 41_543, 59_000, 'EUR', true, true],
            ['Poland', 'PL', 'Warsaw', EuStatus::Member, 2004, 36_620_970, 312_696, 20_000, 'PLN', false, true],
            ['Portugal', 'PT', 'Lisbon', EuStatus::Member, 1986, 10_639_726, 92_225, 25_000, 'EUR', true, true],
            ['Romania', 'RO', 'Bucharest', EuStatus::Member, 2007, 19_064_409, 238_397, 17_000, 'RON', false, true],
            ['Slovakia', 'SK', 'Bratislava', EuStatus::Member, 2004, 5_424_687, 49_035, 22_500, 'EUR', true, true],
            ['Slovenia', 'SI', 'Ljubljana', EuStatus::Member, 2004, 2_123_949, 20_273, 30_000, 'EUR', true, true],
            ['Spain', 'ES', 'Madrid', EuStatus::Member, 1986, 48_619_695, 505_990, 31_000, 'EUR', true, true],
            ['Sweden', 'SE', 'Stockholm', EuStatus::Member, 1995, 10_551_707, 447_425, 51_000, 'SEK', false, true],

            ['Albania', 'AL', 'Tirana', EuStatus::Candidate, null, 2_402_113, 28_748, 7_500, 'ALL', false, false],
            ['Bosnia and Herzegovina', 'BA', 'Sarajevo', EuStatus::Candidate, null, 3_210_000, 51_197, 7_000, 'BAM', false, false],
            ['Georgia', 'GE', 'Tbilisi', EuStatus::Candidate, null, 3_694_600, 69_700, 7_500, 'GEL', false, false],
            ['Moldova', 'MD', 'Chișinău', EuStatus::Candidate, null, 2_423_300, 33_846, 5_500, 'MDL', false, false],
            ['Montenegro', 'ME', 'Podgorica', EuStatus::Candidate, null, 623_633, 13_812, 11_000, 'EUR', false, false],
            ['North Macedonia', 'MK', 'Skopje', EuStatus::Candidate, null, 1_836_713, 25_713, 7_000, 'MKD', false, false],
            ['Serbia', 'RS', 'Belgrade', EuStatus::Candidate, null, 6_605_168, 88_499, 10_000, 'RSD', false, false],
            ['Türkiye', 'TR', 'Ankara', EuStatus::Candidate, null, 85_372_377, 783_562, 11_500, 'TRY', false, false],
            ['Ukraine', 'UA', 'Kyiv', EuStatus::Candidate, null, 37_000_000, 603_550, 4_500, 'UAH', false, false],

            ['Iceland', 'IS', 'Reykjavík', EuStatus::Efta, null, 387_758, 103_000, 72_000, 'ISK', false, true],
            ['Liechtenstein', 'LI', 'Vaduz', EuStatus::Efta, null, 39_868, 160, 180_000, 'CHF', false, true],
            ['Norway', 'NO', 'Oslo', EuStatus::Efta, null, 5_550_203, 385_207, 80_000, 'NOK', false, true],
            ['Switzerland', 'CH', 'Bern', EuStatus::Efta, null, 8_962_258, 41_285, 92_000, 'CHF', false, true],
        ];

        foreach ($countries as [$name, $iso, $capital, $status, $accession, $population, $area, $gdp, $currency, $euro, $schengen]) {
            Country::updateOrCreate(['iso_code' => $iso], [
                'name' => $name,
                'capital' => $capital,
                'eu_status' => $status,
                'eu_accession_year' => $accession,
                'population' => $population,
                'area_km2' => $area,
                'gdp_per_capita_eur' => $gdp,
                'currency_code' => $currency,
                'is_euro_area' => $euro,
                'is_schengen' => $schengen,
            ]);
        }
    }
}
