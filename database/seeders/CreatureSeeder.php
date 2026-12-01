<?php

namespace Database\Seeders;

use App\Models\Creature;
use Illuminate\Database\Seeder;

class CreatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Fabrique 10 créatures avec la factory et les enregistre en base
        Creature::factory(10)->create();
    }
}
