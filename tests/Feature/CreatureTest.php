<?php

namespace Tests\Feature;

use App\Models\Creature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreatureTest extends TestCase
{
    // Recrée une base vide (SQLite en mémoire) avant chaque test
    use RefreshDatabase;

    public function test_la_liste_affiche_les_creatures(): void
    {
        Creature::factory(3)->create();

        $this->get('/creatures')
            ->assertStatus(200)
            ->assertSee('Les créatures (3)');
    }

    public function test_la_fiche_affiche_une_creature(): void
    {
        $creature = Creature::factory()->create();

        $this->get('/creatures/'.$creature->id)
            ->assertStatus(200)
            ->assertSee($creature->nom);
    }

    public function test_une_creature_inexistante_donne_404(): void
    {
        $this->get('/creatures/999')->assertStatus(404);
    }

    public function test_le_formulaire_vide_affiche_des_erreurs(): void
    {
        $this->post('/creatures', [])
            ->assertSessionHasErrors(['nom', 'type', 'points_de_vie', 'attaque']);

        $this->assertSame(0, Creature::count());
    }

    public function test_on_peut_ajouter_une_creature(): void
    {
        $this->post('/creatures', [
            'nom' => 'Ondine',
            'type' => 'Eau',
            'points_de_vie' => 120,
            'attaque' => 40,
        ])->assertRedirect()->assertSessionHas('succes');

        $this->assertSame(1, Creature::where('nom', 'Ondine')->count());
    }

    public function test_on_peut_modifier_une_creature(): void
    {
        $creature = Creature::factory()->create();

        $this->put('/creatures/'.$creature->id, [
            'nom' => 'Nouveau nom',
            'type' => 'Air',
            'points_de_vie' => 50,
            'attaque' => 10,
        ])->assertRedirect('/creatures/'.$creature->id);

        $this->assertSame('Nouveau nom', $creature->fresh()->nom);
    }

    public function test_on_peut_supprimer_une_creature(): void
    {
        $creature = Creature::factory()->create();

        $this->delete('/creatures/'.$creature->id)->assertRedirect('/creatures');

        $this->assertSame(0, Creature::count());
    }

    public function test_le_filtre_par_type(): void
    {
        Creature::factory()->create(['nom' => 'Salamandre', 'type' => 'Feu']);
        Creature::factory()->create(['nom' => 'Kraken', 'type' => 'Eau']);

        $this->get('/creatures?type=Feu')
            ->assertSee('Salamandre')
            ->assertDontSee('Kraken');

        $this->get('/creatures?recherche=kra')
            ->assertSee('Kraken')
            ->assertDontSee('Salamandre');
    }
}
