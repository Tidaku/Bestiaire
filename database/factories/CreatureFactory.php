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
            // 1. Nom tiré au hasard sans doublon (au moins 15 noms)
            'nom' => $this->faker->unique()->randomElement([
                'Salamandre', 'Phénix', 'Kraken', 'Golem', 'Dragon',
                'Licorne', 'Griffon', 'Hydra', 'Sphinx', 'Minotaure',
                'Chimère', 'Basilic', 'Pégase', 'Cérbère', 'Wyverne'
            ]),

            // 2. Type tiré au hasard dans la constante TYPES du modèle
            'type' => $this->faker->randomElement(Creature::TYPES),

            // 3. Points de vie : entier entre 20 et 300
            'points_de_vie' => $this->faker->numberBetween(20, 300),

            // 4. Attaque : entier entre 5 et 120
            'attaque' => $this->faker->numberBetween(5, 120),

            // 5. Description tirée au hasard parmi plusieurs phrases
            'description' => $this->faker->randomElement([
                'Une créature redoutable qui rôde dans les ombres.',
                'Elle maîtrise les éléments avec une puissance inouïe.',
                'Calme en apparence, mais dévastatrice si elle est provoquée.',
                'Je te déconseille de provoquer un etre légendaire fréro..'
            ]),
        ];
    }
}// this permet de generes des entiers aleatoires entre 20 et 300