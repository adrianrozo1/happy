<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DessertController;
use App\Http\Controllers\ProductController;
use Livewire\Volt\Volt;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/





Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Ruta para verificación de código con Livewire Volt
Volt::route('/verify-code', 'auth.verify-code')->name('verify.code');


// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {
    Route::resource('desserts', DessertController::class)->except(['create', 'edit', 'show']);

    // Redirección simple
    Route::redirect('/settings', '/settings/profile');

    // Rutas Livewire Volt para configuración
    Volt::route('/settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('/settings/password', 'settings.password')->name('settings.password');
    Volt::route('/settings/appearance', 'settings.appearance')->name('settings.appearance');

    // CRUD de postres
    Route::resource('desserts', DessertController::class);
    
});

// Rutas de autenticación generadas por Breeze o Jetstream
require __DIR__.'/auth.php';
