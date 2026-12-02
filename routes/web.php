<?php

use App\Http\Controllers\EuiAppController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/app/');

Route::get('/app/{path?}', EuiAppController::class)
    ->where('path', '.*')
    ->name('eui.app');
