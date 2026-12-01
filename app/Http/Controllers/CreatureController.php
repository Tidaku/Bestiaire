<?php

namespace App\Http\Controllers;

use App\Models\Creature;

class CreatureController extends Controller
{
    // GET /creatures
    public function index()
    {
        $creatures = Creature::orderBy('nom')->get();

        return view('creatures.index', ['creatures' => $creatures]);
    }

    // GET /creatures/{creature}
    public function show(Creature $creature)
    {
        return view('creatures.show', ['creature' => $creature]);
    }
}
