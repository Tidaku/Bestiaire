<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Colonnes autorisées à l'affectation de masse (Creature::create, $creature->update)
#[Fillable(['nom', 'type', 'points_de_vie', 'attaque', 'description'])]
class Creature extends Model
{
    /** @use HasFactory<\Database\Factories\CreatureFactory> */
    use HasFactory;

    // Les 6 types élémentaires (utilisés par la factory, la validation et les formulaires)
    public const TYPES = ['Feu', 'Eau', 'Terre', 'Air', 'Foudre', 'Ombre'];
}
