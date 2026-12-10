<?php

use Illuminate\Support\Facades\Route;
/*
Route::get('/', function () {
    return view('paginas/index');
});*/

Route::get('/', [App\Http\Controllers\registrarAtividadeController::class, 'index']);
Route::get('/cadastrar', [App\Http\Controllers\registrarAtividadeController::class, 'telaCadastro']);
Route::get('/cadastrar/salvar', [App\Http\Controllers\registrarAtividadeController::class, 'store'])->name('cadastrar/salvar');
Route::get('/consultar', [App\Http\Controllers\registrarAtividadeController::class, 'consultar'])->name('consultar');
Route::get('/editar/{id}', [App\Http\Controllers\registrarAtividadeController::class, 'editar'])->name('editar');
Route::get('/atualizar/{id}', [App\Http\Controllers\registrarAtividadeController::class, 'atualizar'])->name('atualizar');
Route::get('/excluir/{id}', [App\Http\Controllers\registrarAtividadeController::class, 'excluir'])->name('excluir');