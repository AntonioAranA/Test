<?php

use App\Http\Controllers\Admin\BusController;
use App\Http\Controllers\Admin\ChecklistItemController;
use App\Http\Controllers\Admin\InspectionController as AdminInspectionController;
use App\Http\Controllers\Admin\PagoController;
use App\Http\Controllers\Admin\TarifaController;
use App\Http\Controllers\InspectionController;
use App\Http\Controllers\PagoPublicoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Formulario público del checklist
Route::get('/', [InspectionController::class, 'create'])->name('inspections.create');
Route::post('/', [InspectionController::class, 'store'])->name('inspections.store');

// Pago por QR (público, lo usa el pasajero)
Route::get('/pagar/{bus:token}', [PagoPublicoController::class, 'create'])->name('pagos.create');
Route::post('/pagar/{bus:token}', [PagoPublicoController::class, 'store'])->name('pagos.store');
Route::get('/pago/{pago:codigo}/simular', [PagoPublicoController::class, 'simular'])->name('pagos.simular');
Route::post('/pago/{pago:codigo}/simular', [PagoPublicoController::class, 'resolver'])->name('pagos.resolver');
Route::get('/pago/{pago:codigo}', [PagoPublicoController::class, 'comprobante'])->name('pagos.comprobante');

// Admin
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // Inspecciones
    Route::get('/inspecciones', [AdminInspectionController::class, 'index'])->name('inspections.index');
    Route::get('/inspecciones/{inspection}', [AdminInspectionController::class, 'show'])->name('inspections.show');

    // Preguntas del checklist
    Route::get('/preguntas', [ChecklistItemController::class, 'index'])->name('checklist.index');
    Route::get('/preguntas/nueva', [ChecklistItemController::class, 'create'])->name('checklist.create');
    Route::post('/preguntas', [ChecklistItemController::class, 'store'])->name('checklist.store');
    Route::get('/preguntas/{item}/editar', [ChecklistItemController::class, 'edit'])->name('checklist.edit');
    Route::put('/preguntas/{item}', [ChecklistItemController::class, 'update'])->name('checklist.update');
    Route::patch('/preguntas/{item}/estado', [ChecklistItemController::class, 'toggle'])->name('checklist.toggle');

    // Buses y QR
    Route::get('/buses', [BusController::class, 'index'])->name('buses.index');
    Route::post('/buses', [BusController::class, 'store'])->name('buses.store');
    Route::get('/buses/{bus}', [BusController::class, 'show'])->name('buses.show');
    Route::patch('/buses/{bus}/estado', [BusController::class, 'toggle'])->name('buses.toggle');
    Route::get('/buses/{bus}/afiche', [BusController::class, 'afiche'])->name('buses.afiche');

    // Tarifas
    Route::get('/tarifas', [TarifaController::class, 'index'])->name('tarifas.index');
    Route::post('/tarifas', [TarifaController::class, 'store'])->name('tarifas.store');
    Route::put('/tarifas/{tarifa}', [TarifaController::class, 'update'])->name('tarifas.update');
    Route::patch('/tarifas/{tarifa}/estado', [TarifaController::class, 'toggle'])->name('tarifas.toggle');

    // Pagos
    Route::get('/pagos', [PagoController::class, 'index'])->name('pagos.index');
});

// Rutas que trae Breeze
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
