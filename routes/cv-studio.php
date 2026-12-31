<?php

use App\Http\Controllers\CvStudioController;
use Filament\Http\Middleware\Authenticate;
use Illuminate\Support\Facades\Route;

Route::middleware(['panel:admin', Authenticate::class])
    ->prefix('admin/cv-studio')
    ->name('cv-studio.')
    ->controller(CvStudioController::class)
    ->group(function () {
        Route::get('new/editor', 'create')->name('new');
        Route::get('library/{cv}', 'libraryItem')->name('library-item');
        Route::post('/', 'store')->name('store');
    });

Route::middleware(['panel:admin', Authenticate::class])
    ->prefix('admin/cv-studio/{cv}')
    ->name('cv-studio.')
    ->controller(CvStudioController::class)
    ->group(function () {
        Route::get('editor', 'edit')->name('editor');
        Route::put('/', 'update')->name('update');
        Route::post('/export', 'exportCv')->name('export');
    });
