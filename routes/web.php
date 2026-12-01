<?php

use App\Http\Controllers\CreatureController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('accueil', ['titre' => 'Le Bestiaire']);
})->name('accueil');

Route::get('/creatures', [CreatureController::class, 'index'])->name('creatures.index');
// /creatures/create doit être déclarée AVANT /creatures/{creature}
Route::get('/creatures/create', [CreatureController::class, 'create'])->name('creatures.create');
Route::post('/creatures', [CreatureController::class, 'store'])->name('creatures.store');
Route::get('/creatures/{creature}', [CreatureController::class, 'show'])->name('creatures.show');
