import { DecimalPipe, NgTemplateOutlet } from '@angular/common';
import { Component, DestroyRef, inject, signal, viewChild } from '@angular/core';
import { takeUntilDestroyed } from '@angular/core/rxjs-interop';
import { EuiTemplateDirective } from '@eui/components/directives';
import { EUI_BADGE } from '@eui/components/eui-badge';
import { EUI_CARD } from '@eui/components/eui-card';
import { EUI_FEEDBACK_MESSAGE } from '@eui/components/eui-feedback-message';
import { EUI_ICON } from '@eui/components/eui-icon';
import { EUI_PAGE } from '@eui/components/eui-page';
import { EUI_PAGINATOR, EuiPaginatorComponent } from '@eui/components/eui-paginator';
import { EUI_STATUS_BADGE } from '@eui/components/eui-status-badge';
import { EUI_TABLE } from '@eui/components/eui-table';
import { EUI_TOGGLE_GROUP, EuiToggleGroupItemComponent } from '@eui/components/eui-toggle-group';
import { BehaviorSubject, distinctUntilChanged, finalize, switchMap } from 'rxjs';
import { CountriesService } from './countries.service';
import { Country, CountryQuery, CountrySummary, EuStatus } from './country.model';

interface PaginationEvent {
    page: number;
    pageSize: number;
}

interface SortEvent {
    sort: string;
    order: 'asc' | 'desc' | 'none';
}

const DEFAULT_QUERY: CountryQuery = {
    page: 1,
    perPage: 10,
    search: '',
    status: null,
    sort: 'name',
    order: 'asc',
};

@Component({
    templateUrl: './countries.component.html',
    styleUrl: './countries.component.scss',
    imports: [
        DecimalPipe,
        NgTemplateOutlet,
        EuiTemplateDirective,
        ...EUI_PAGE,
        ...EUI_TABLE,
        ...EUI_PAGINATOR,
        ...EUI_TOGGLE_GROUP,
        ...EUI_STATUS_BADGE,
        ...EUI_BADGE,
        ...EUI_ICON,
        ...EUI_CARD,
        ...EUI_FEEDBACK_MESSAGE,
    ],
})
export class CountriesComponent {
    private readonly countriesService = inject(CountriesService);
    private readonly paginator = viewChild.required<EuiPaginatorComponent>('paginator');

    protected readonly statusFilters: { id: string; label: string }[] = [
        { id: 'all', label: 'All' },
        { id: 'member', label: 'EU members' },
        { id: 'candidate', label: 'Candidates' },
        { id: 'efta', label: 'EFTA' },
    ];

    protected readonly countries = signal<Country[]>([]);
    protected readonly summary = signal<CountrySummary | null>(null);
    protected readonly total = signal(0);
    protected readonly isLoading = signal(false);
    protected readonly hasError = signal(false);

    private readonly query$ = new BehaviorSubject<CountryQuery>(DEFAULT_QUERY);

    constructor() {
        this.query$
            .pipe(
                distinctUntilChanged((a, b) => JSON.stringify(a) === JSON.stringify(b)),
                switchMap((query) => {
                    this.isLoading.set(true);
                    this.hasError.set(false);
                    return this.countriesService.list(query).pipe(finalize(() => this.isLoading.set(false)));
                }),
                takeUntilDestroyed(inject(DestroyRef)),
            )
            .subscribe({
                next: (response) => {
                    this.countries.set(response.data);
                    this.total.set(response.meta.total);
                    this.summary.set(response.summary);
                },
                error: () => {
                    this.countries.set([]);
                    this.hasError.set(true);
                },
            });
    }

    protected onPageChange(event: PaginationEvent): void {
        this.patchQuery({ page: event.page + 1, perPage: event.pageSize });
    }

    protected onSortChange(sorts: SortEvent[]): void {
        const active = sorts.find((sort) => sort.order !== 'none');
        this.patchQuery({
            sort: active?.sort ?? DEFAULT_QUERY.sort,
            order: active?.order === 'desc' ? 'desc' : 'asc',
        });
    }

    protected onFilterChange(search: string | null): void {
        this.patchQuery({ search: (search ?? '').trim() }, true);
    }

    protected onStatusChange(item: EuiToggleGroupItemComponent): void {
        const status = item.id === 'all' ? null : (item.id as EuStatus);
        this.patchQuery({ status }, true);
    }

    protected statusVariant(status: EuStatus): 'success' | 'warning' | 'info' {
        return { member: 'success', candidate: 'warning', efta: 'info' }[status] as 'success' | 'warning' | 'info';
    }

    private patchQuery(changes: Partial<CountryQuery>, resetPage = false): void {
        const next = { ...this.query$.value, ...changes };
        if (resetPage && next.page !== 1) {
            next.page = 1;
            this.paginator().goToPage(0, { emitEvent: false });
        }
        this.query$.next(next);
    }
}
