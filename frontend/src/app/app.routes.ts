import { Routes } from '@angular/router';

export const routes: Routes = [
    { path: '', redirectTo: 'screen/countries', pathMatch: 'full' },
    { path: 'screen/home', loadChildren: () => import('./features/home/home.routes').then(m => m.HOME_ROUTES) },
    { path: 'screen/countries', loadChildren: () => import('./features/countries/countries.routes').then(m => m.COUNTRIES_ROUTES) },
];
