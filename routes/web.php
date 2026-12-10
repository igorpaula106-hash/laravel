<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/tarefas');

Route::get('/tarefas', [TaskController::class, 'index'])->name('tarefas.index');
Route::get('/tarefas/criar', [TaskController::class, 'create'])->name('tarefas.create');
Route::post('/tarefas', [TaskController::class, 'store'])->name('tarefas.store');
Route::get('/tarefas/{tarefa}/editar', [TaskController::class, 'edit'])->name('tarefas.edit');
Route::put('/tarefas/{tarefa}', [TaskController::class, 'update'])->name('tarefas.update');
Route::patch('/tarefas/{tarefa}/etapa', [TaskController::class, 'move'])->name('tarefas.move');
Route::delete('/tarefas/{tarefa}', [TaskController::class, 'destroy'])->name('tarefas.destroy');
