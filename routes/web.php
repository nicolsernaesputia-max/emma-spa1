<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\VentaController;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    $user = auth()->user();

    if ($user->role && $user->role->name === 'Administrador') {
        return view('admin.dashboard');
    }

    return view('cliente.dashboard');

})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| CLIENTE
|--------------------------------------------------------------------------
*/



Route::middleware(['auth'])->group(function () {

    // Servicios
    Route::get('/cliente/servicios', function () {

        $servicios = \App\Models\Servicio::all();

        return view('cliente.servicios', compact('servicios'));

    })->name('cliente.servicios');


    // Productos
    Route::get('/cliente/productos', function () {

        $productos = \App\Models\Producto::all();

        return view('cliente.productos', compact('productos'));

    })->name('cliente.productos');


    // Galería
    Route::get('/galeria', function () {

        return view('cliente.galeria');

    })->name('galeria.index');


    // Carrito
    Route::get('/carrito', function () {

        return view('cliente.carrito');

    })->name('carrito.index');


    /*
    |--------------------------------------------------------------------------
    | CITAS
    |--------------------------------------------------------------------------
    */

    // Formulario para reservar
    Route::get('/cliente/reservar', [CitaController::class, 'create'])
        ->name('cliente.reservar');

    // Guardar cita
    Route::post('/cliente/reservar', [CitaController::class, 'store'])
        ->name('citas.store');

    // Mis citas
    Route::get('/cliente/citas', [CitaController::class, 'misCitas'])
        ->name('cliente.citas');


    /*
    |--------------------------------------------------------------------------
    | PERFIL
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMINISTRADOR
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::resource('categorias', CategoriaController::class);

    Route::resource('proveedores', ProveedorController::class);

    Route::resource('productos', ProductoController::class);

    Route::resource('clientes', ClienteController::class);

    Route::resource('servicios', ServicioController::class);

    Route::resource('citas', CitaController::class);

    Route::resource('ventas', VentaController::class);
});

/*
|--------------------------------------------------------------------------
| SOLO ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:Administrador'])->group(function () {

    Route::resource('users', UserController::class);

});

/*
|--------------------------------------------------------------------------
| REGISTRO
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisteredUserController::class, 'store']);

});

require __DIR__.'/auth.php';

