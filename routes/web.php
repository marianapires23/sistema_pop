<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PopController; // Esta linha é a "importação"

Route::resource('pops', PopController::class);
Route::get('/', function () {
    return view('welcome');
}); // Removi o PopController que estava sobrando aqui

Route::prefix('pops')->group(function () {
    Route::get('/', [PopController::class, 'index'])->name('pops.index');
    Route::get('/novo', [PopController::class, 'create'])->name('pops.create');
    Route::post('/salvar', [PopController::class, 'store'])->name('pops.store');
    Route::get('/{id}/editar', [PopController::class, 'edit'])->name('pops.edit');
    Route::put('/{id}/atualizar', [PopController::class, 'update'])->name('pops.update');
    Route::patch('/{id}/obsoleto', [PopController::class, 'makeObsolete'])->name('pops.obsolete');
});