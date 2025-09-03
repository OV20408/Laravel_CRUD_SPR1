<?php

use App\Http\Controllers\Admin\UniversidadController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Admin\RolController;
use App\Http\Controllers\Admin\NecesidadController;
use App\Http\Controllers\Admin\CapacitacionController;
use App\Http\Controllers\Admin\DashboardController;


/* Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home'); */

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
})->name('home');



// Área ADMIN (Blade + AdminLTE)
// para protegerla, descomenta el middleware 
Route::prefix('admin')->name('admin.')->group(function () {
    // ->middleware(['auth', 'verified']) // opcional


    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');


    Route::resource('roles', RolController::class)
        ->parameters(['roles' => 'rol']);


    Route::resource('universidades', UniversidadController::class)
        ->parameters(['universidades' => 'universidad']);


    Route::resource('necesidades', NecesidadController::class)
    ->parameters(['necesidades' => 'necesidad']);


    Route::resource('capacitaciones', CapacitacionController::class)
        ->parameters(['capacitaciones' => 'capacitacion']);

        
});





Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});


/* Route::get('/admin', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

 */
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
