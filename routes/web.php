<?php

use App\Http\Controllers\StagiaireController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\InscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::resource('stagiaires', StagiaireController::class);
Route::resource('modules', ModuleController::class);

Route::get('/inscriptions', [InscriptionController::class, 'index']);
Route::get('/inscriptions/create', [InscriptionController::class, 'create']);
Route::post('/inscriptions', [InscriptionController::class, 'store']);
