<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PopController;
use App\Http\Controllers\TrainingController;


Route::get('/', function () {
    return view('welcome');
});


Route::prefix('pops')->group(function () {
    Route::get('/', [PopController::class, 'index'])->name('pops.index');
    Route::get('/novo', [PopController::class, 'create'])->name('pops.create');
    Route::post('/salvar', [PopController::class, 'store'])->name('pops.store');
    
    Route::get('/{id}/editar', [PopController::class, 'edit'])->name('pops.edit');
    Route::put('/{id}/atualizar', [PopController::class, 'update'])->name('pops.update');
    
    Route::patch('/{id}/obsoleto', [PopController::class, 'makeObsolete'])->name('pops.obsolete');
});


Route::get('/trainings/create', [TrainingController::class, 'create'])
    ->name('trainings.create');

Route::post('/trainings/store', [TrainingController::class, 'store'])
    ->name('trainings.store');

    Route::get(
    '/trainings/search',
    [TrainingController::class, 'search']
)->name('trainings.search');

Route::post(
    '/trainings/result',
    [TrainingController::class, 'result']
)->name('trainings.result');

// Rotas do seu Controller (Trainings / Colaboradores)
Route::get('/colaboradores/cadastro', [TrainingController::class, 'create'])->name('trainings.create');
Route::post('/colaboradores/salvar', [TrainingController::class, 'store'])->name('trainings.store');
Route::get('/colaboradores/consulta', [TrainingController::class, 'search'])->name('trainings.search');
Route::get('/colaboradores/resultado', [TrainingController::class, 'result'])->name('trainings.result');

// Rotas do Controller da sua amiga (POPs)
Route::get('/pops', [PopController::class, 'index'])->name('pops.index');
Route::get('/pops/cadastro', [PopController::class, 'create'])->name('pops.create');
Route::get('/pops/{id}/editar', [PopController::class, 'edit'])->name('pops.edit');
Route::put('/pops/{id}/atualizar', [PopController::class, 'update'])->name('pops.update');
