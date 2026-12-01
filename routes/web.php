<?php

use App\Http\Controllers\CreatureController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('accueil', ['titre' => 'Le Bestiaire']);
})->name('accueil');

Route::get('/creatures', [CreatureController::class, 'index'])->name('creatures.index');
Route::get('/creatures/{creature}', [CreatureController::class, 'show'])->name('creatures.show');
