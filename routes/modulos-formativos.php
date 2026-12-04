<?php

use App\Http\Controllers\ModuloFormativoController;

Route::controller(ModuloFormativoController::class)->prefix('modulos-formativos')->name('modulos-formativos.')->group(function () {
    
    Route::get('/', 'index')->name('index');

    Route::get('show/{id}', 'show')->name('show')->whereNumber('id');

    // Rutas protegidas para usuarios identificados
    Route::middleware('auth')->group(function () {
        Route::get('create', 'create')->name('create');

        Route::post('/', 'store')->name('store');

        Route::get('edit/{id}', 'edit')->name('edit')->whereNumber('id');

        Route::put('edit/{id}', 'update')->name('update')->whereNumber('id');
    });
});