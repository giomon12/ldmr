<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\OrdenCompraController;
use App\Http\Controllers\BancoController;

Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


/*
|--------------------------------------------------------------------------
| Proveedores
|--------------------------------------------------------------------------
*/

Route::resource('proveedores', ProveedorController::class);

/*
|--------------------------------------------------------------------------
| Órdenes de compra
|--------------------------------------------------------------------------
*/

Route::resource('ordenes', OrdenCompraController::class);

/*
|--------------------------------------------------------------------------
| PDF de orden de compra
|--------------------------------------------------------------------------
*/

Route::get(
    'ordenes/{orden}/pdf',
    [OrdenCompraController::class, 'pdf']
)->name('ordenes.pdf');

/*
|--------------------------------------------------------------------------
| Bancos (catálogo)
|--------------------------------------------------------------------------
*/

Route::resource('bancos', BancoController::class)->only([
    'index', 'create', 'show', 'store', 'edit', 'update', 'destroy'
]);

Route::resource('proyectos', ProyectoController::class)->only([
    'index', 'create', 'show', 'store', 'edit', 'update', 'destroy'
]);

Route::resource('proveedores', ProveedorController::class)->only([
    'index', 'create', 'show', 'store', 'edit', 'update', 'destroy'
]);

