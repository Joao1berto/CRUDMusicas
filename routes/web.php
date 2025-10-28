<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\controllerMusica;

Route::get('/', function () {
    return view('index');
})->name('inicio');

Route::get('/musicas', [controllerMusica::class, 'index'])->name('indexMusicas');
Route::get('/musicas/novo', [controllerMusica::class, 'create'])->name('novaMusica');
Route::post('/musicas', [controllerMusica::class, 'store'])->name('gravarNovaMusica');
Route::get('/musicas/apagar/{id}', [controllerMusica::class, 'destroy'])->name('deletaMusica');
Route::get('/musicas/editar/{id}', [controllerMusica::class, 'edit'])->name('editaMusica');
Route::post('/musicas/{id}', [controllerMusica::class, 'update'])->name('atualizaMusica');
