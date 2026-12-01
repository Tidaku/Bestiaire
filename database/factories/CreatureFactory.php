<?php

namespace Database\Factories;

use App\Models\Creature;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Creature>
 */
class CreatureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Nom tiré au hasard, sans doublon (15 noms possibles)
            'nom' => fake()->unique()->randomElement([
                'Salamandre', 'Phénix', 'Kraken', 'Golem', 'Dragon',
                'Licorne', 'Griffon', 'Hydre', 'Sphinx', 'Minotaure',
                'Chimère', 'Basilic', 'Pégase', 'Cerbère', 'Wyverne',
            ]),

            // Type tiré au hasard dans la constante du modèle
            'type' => fake()->randomElement(Creature::TYPES),

            // Points de vie entre 20 et 300, attaque entre 5 et 120
            'points_de_vie' => fake()->numberBetween(20, 300),
            'attaque' => fake()->numberBetween(5, 120),

            // Description tirée au hasard parmi quelques phrases
            'description' => fake()->randomElement([
                'Une créature redoutable qui rôde dans les ombres.',
                'Elle maîtrise les éléments avec une puissance inouïe.',
                'Calme en apparence, mais dévastatrice si elle est provoquée.',
                'Un être légendaire qu\'il vaut mieux ne pas provoquer.',
            ]),
        ];
    }
}
