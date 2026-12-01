<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CabeceraCentro;

Route::get('/', App\Http\Controllers\HomeController::class)->name('home');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('perfil/{id?}', App\Http\Controllers\PerfilController::class)->whereNumber('id')->name('perfil')->middleware(CabeceraCentro::class);
Route::get('/acerca', function () {
    return [
        'aplicacion' => config('app.name'),
        'centro' => config('eportfolio.centro')];
})->name('acerca');

require __DIR__.'/ciclos-formativos.php';
require __DIR__.'/modulos-formativos.php';
require __DIR__ . '/familias-profesionales.php';
require __DIR__ . '/evidencias.php';
require __DIR__.'/auth.php';
