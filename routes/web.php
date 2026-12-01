<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CreatureController;

Route::get('/', function () {
    return view('accueil', ['titre' => 'Le Bestiaire']);
})->name('accueil');

Route::resource('creatures', CreatureController::class);