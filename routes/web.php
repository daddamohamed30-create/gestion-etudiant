<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\FormateurController;

Route::get('/', function () {
    return redirect()->route('formateurs.index');
})->name('index');

Route::resource('etudiants', EtudiantController::class);

Route::resource('formateurs', FormateurController::class);
