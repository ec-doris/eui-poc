export type EuStatus = 'member' | 'candidate' | 'efta';

export interface Country {
    id: number;
    name: string;
    iso_code: string;
    capital: string;
    eu_status: EuStatus;
    eu_status_label: string;
    eu_accession_year: number | null;
    population: number;
    area_km2: number;
    gdp_per_capita_eur: number;
    currency_code: string;
    is_euro_area: boolean;
    is_schengen: boolean;
}

export interface CountrySummary {
    countries: number;
    members: number;
    euro_area: number;
    eu_population: number;
}

/** Shape of a paginated Laravel API resource collection. */
export interface CountryPage {
    data: Country[];
    meta: {
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        from: number | null;
        to: number | null;
    };
    summary: CountrySummary;
}

export interface CountryQuery {
    page: number;
    perPage: number;
    search: string;
    status: EuStatus | null;
    sort: string;
    order: 'asc' | 'desc';
}
