<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProducteController;
use App\Models\Producte;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/productes',[ProducteController::class,'index'])->name('productes.index');
Route::get('/productes/plataforma/{plataforma}', [ProducteController::class, 'perPlataforma'])->name('productes.perPlataforma');
Route::get('/categories',[CategoriaController::class,'index'])->name('categories.index');
Route::get('/productes/create',[ProducteController::class,'create'])->name('productes.create');
Route::get('/productes/{producte}',fn(Producte $producte)=>$producte)->name('productes.show');
Route::post('/productes',[ProducteController::class,'store'])->name('productes.store');
