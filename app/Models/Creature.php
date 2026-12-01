<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Creature extends Model
{
    /** @use HasFactory<\Database\Factories\CreatureFactory> */
    use HasFactory;

    // 1. Propriété fillable avec les 5 colonnes autorisées
    protected $fillable = [ //on met $ pour que la variable soit accessible de l'exterieur
        'nom',
        'type',
        'points_de_vie',
        'attaque',
        'description',
    ];

    // 2. Constante publique des 6 types élémentaires
    public const TYPES = ['Feu', 'Eau', 'Terre', 'Air', 'Foudre', 'Ombre'];
}