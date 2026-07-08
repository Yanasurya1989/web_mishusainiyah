<?php

use App\Http\Controllers\SectionSettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::prefix('backend')
    ->name('backend.')
    ->group(function () {

        Route::resource(
            'section-settings',
            SectionSettingController::class
        );

        Route::post(
            'section-settings/update-order',
            [SectionSettingController::class, 'updateOrder']
        )->name('section-settings.update-order');

        Route::patch(
            'section-settings/{section}/toggle',
            [SectionSettingController::class, 'toggle']
        )->name('section-settings.toggle');
    });
