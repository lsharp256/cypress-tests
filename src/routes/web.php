<?php

use App\Http\Controllers\Pages\SearchController;
use Illuminate\Support\Facades\Route;

Route::controller(SearchController::class)->group(function () {
    Route::get('/', 'search');
    Route::get('/search', 'search');
});
