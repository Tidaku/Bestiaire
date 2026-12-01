<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Creature;

class CreatureSeeder extends Seeder
{

/**
     * Run the database seeds.
     */
    public function run(): void
    {
         Creature::factory(10)->create();
    }
}
