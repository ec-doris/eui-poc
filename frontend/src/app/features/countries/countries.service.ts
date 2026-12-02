import { HttpClient, HttpParams } from '@angular/common/http';
import { inject, Injectable } from '@angular/core';
import { Observable } from 'rxjs';
import { CountryPage, CountryQuery } from './country.model';

@Injectable({ providedIn: 'root' })
export class CountriesService {
    private readonly http = inject(HttpClient);

    list(query: CountryQuery): Observable<CountryPage> {
        let params = new HttpParams()
            .set('page', query.page)
            .set('per_page', query.perPage)
            .set('sort', query.sort)
            .set('order', query.order);

        if (query.search) {
            params = params.set('search', query.search);
        }
        if (query.status) {
            params = params.set('status', query.status);
        }

        return this.http.get<CountryPage>('/api/countries', { params });
    }
}
