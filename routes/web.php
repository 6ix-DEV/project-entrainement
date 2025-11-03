<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;

Route::get('/', function () {
	return view('welcome');
});
// Route de l'index
Route::get('/index', [ProjectController::class, 'index'])->name('project.index');

//Route de Create
Route::get('/create', [ProjectController::class, 'create'])->name('project.index');

//Route vers Index avec mise a jour des données
Route::post('/index', [ProjectController::class, 'store']);


