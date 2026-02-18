<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\Admin\VentaController as AdminVentaController;
use App\Http\Controllers\Admin\EntradaController as AdminEntradaController;
use App\Http\Controllers\Admin\ReporteController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Vendedor\DashboardController as VendedorDashboardController;
use App\Http\Controllers\Vendedor\VentaController as VendedorVentaController;
use App\Http\Controllers\Vendedor\EntradaController as VendedorEntradaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ── Raíz ────────────────────────────────────────────────────────────
Route::get('/', function () {
    if (Auth::check()) {
        return redirect(
            Auth::user()->rol === 'admin'
                ? route('admin.dashboard')
                : route('vendedor.dashboard')
        );
    }

    return redirect()->route('login');
});

// ── Perfil ──────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ── Admin ────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Productos
    Route::get('productos', [ProductoController::class, 'index'])->name('productos.index');
    Route::get('productos/crear', [ProductoController::class, 'create'])->name('productos.create');
    Route::post('productos', [ProductoController::class, 'store'])->name('productos.store');
    Route::get('productos/{producto}/editar', [ProductoController::class, 'edit'])->name('productos.edit');
    Route::put('productos/{producto}', [ProductoController::class, 'update'])->name('productos.update');
    Route::delete('productos/{producto}', [ProductoController::class, 'destroy'])->name('productos.destroy');

    // Ventas
    Route::get('ventas', [AdminVentaController::class, 'index'])->name('ventas.index');
    Route::get('ventas/{venta}/editar', [AdminVentaController::class, 'edit'])->name('ventas.edit');
    Route::put('ventas/{venta}', [AdminVentaController::class, 'update'])->name('ventas.update');
    Route::delete('ventas/{venta}', [AdminVentaController::class, 'destroy'])->name('ventas.destroy');

    // Entradas de saldo
    Route::get('entradas', [AdminEntradaController::class, 'index'])->name('entradas.index');

    // Reportes
    Route::get('reportes', [ReporteController::class, 'index'])->name('reportes');

    // Usuarios
    Route::get('usuarios', [UserController::class, 'index'])->name('usuarios.index');
    Route::get('usuarios/crear', [UserController::class, 'create'])->name('usuarios.create');
    Route::post('usuarios', [UserController::class, 'store'])->name('usuarios.store');
    Route::get('usuarios/{usuario}/editar', [UserController::class, 'edit'])->name('usuarios.edit');
    Route::put('usuarios/{usuario}', [UserController::class, 'update'])->name('usuarios.update');
    Route::delete('usuarios/{usuario}', [UserController::class, 'destroy'])->name('usuarios.destroy');
});

// ── Vendedor ─────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:vendedor'])->prefix('vendedor')->name('vendedor.')->group(function () {
    Route::get('/', [VendedorDashboardController::class, 'index'])->name('dashboard');

    // Ventas
    Route::get('ventas', [VendedorVentaController::class, 'index'])->name('ventas.index');
    Route::get('ventas/nueva', [VendedorVentaController::class, 'create'])->name('ventas.create');
    Route::get('ventas/productos/{operadora}', [VendedorVentaController::class, 'productos'])->name('ventas.productos');
    Route::get('ventas/confirmar/{producto}', [VendedorVentaController::class, 'confirmar'])->name('ventas.confirmar');
    Route::post('ventas', [VendedorVentaController::class, 'store'])->name('ventas.store');

    // Entradas de saldo
    Route::get('entradas', [VendedorEntradaController::class, 'create'])->name('entradas.create');
    Route::get('entradas/{operadora}', [VendedorEntradaController::class, 'form'])->name('entradas.form');
    Route::post('entradas', [VendedorEntradaController::class, 'store'])->name('entradas.store');
});

require __DIR__.'/auth.php';
