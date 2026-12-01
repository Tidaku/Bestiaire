<?php

namespace App\Http\Controllers;

use App\Models\Creature;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CreatureController extends Controller
{
    // GET /creatures (paramètres facultatifs : ?type=Feu&recherche=sala)
    public function index(Request $request)
    {
        $requete = Creature::orderBy('nom');                 // requête préparée, pas encore exécutée

        if ($request->filled('type')) {                      // paramètre présent ET non vide
            $requete->where('type', $request->input('type'));
        }

        if ($request->filled('recherche')) {                 // le nom contient le texte saisi
            $requete->where('nom', 'like', '%'.$request->input('recherche').'%');
        }

        $creatures = $requete->get();                        // exécution de la requête

        return view('creatures.index', ['creatures' => $creatures, 'types' => Creature::TYPES]);
    }

    // GET /creatures/create
    public function create()
    {
        return view('creatures.create', ['types' => Creature::TYPES]);
    }

    // POST /creatures
    public function store(Request $request)
    {
        $donnees = $this->valider($request);
        $creature = Creature::create($donnees);

        return redirect()->route('creatures.show', $creature)
            ->with('succes', "La créature {$creature->nom} a été ajoutée !");
    }

    // GET /creatures/{creature}
    public function show(Creature $creature)
    {
        return view('creatures.show', ['creature' => $creature]);
    }

    // GET /creatures/{creature}/edit
    public function edit(Creature $creature)
    {
        return view('creatures.edit', ['creature' => $creature, 'types' => Creature::TYPES]);
    }

    // PUT/PATCH /creatures/{creature}
    public function update(Request $request, Creature $creature)
    {
        $creature->update($this->valider($request));

        return redirect()->route('creatures.show', $creature)
            ->with('succes', "La créature {$creature->nom} a été modifiée !");
    }

    // DELETE /creatures/{creature}
    public function destroy(Creature $creature)
    {
        $creature->delete();

        return redirect()->route('creatures.index')
            ->with('succes', "La créature {$creature->nom} a été supprimée.");
    }

    // Règles de validation communes à store() et update()
    private function valider(Request $request): array
    {
        return $request->validate([
            'nom' => ['required', 'string', 'max:50'],
            'type' => ['required', Rule::in(Creature::TYPES)],
            'points_de_vie' => ['required', 'integer', 'min:1'],
            'attaque' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'required' => 'Le champ :attribute est obligatoire.',
            'string' => 'Le champ :attribute doit être un texte.',
            'integer' => 'Le champ :attribute doit être un nombre entier.',
            'min' => 'Le champ :attribute doit valoir au moins :min.',
            'max' => 'Le champ :attribute ne doit pas dépasser :max caractères.',
            'in' => 'Le champ :attribute doit être l\'un des types proposés.',
        ]);
    }
}
