@extends('layouts.app')

@section('titre', $creature->nom)

@section('contenu')
    <article class="carte">
        <h1>
            {{ $creature->nom }}
            <span class="badge badge-{{ strtolower($creature->type) }}">{{ $creature->type }}</span>
        </h1>

        <table>
            <tr>
                <th>Points de vie</th>
                <td>{{ $creature->points_de_vie }}</td>
            </tr>
            <tr>
                <th>Attaque</th>
                <td>{{ $creature->attaque }}</td>
            </tr>
            <tr>
                <th>Description</th>
                <td>{{ $creature->description }}</td>
            </tr>
        </table>

        <div class="actions">
            <a href="{{ route('creatures.index') }}" class="bouton bouton-secondaire">Retour à la liste</a>
            <a href="{{ route('creatures.edit', $creature) }}" class="bouton">Modifier</a>

            {{-- Suppression : formulaire POST + @method('DELETE'), jamais un simple lien --}}
            <form method="POST" action="{{ route('creatures.destroy', $creature) }}"
                  onsubmit="return confirm('Vraiment supprimer cette créature ?')">
                @csrf
                @method('DELETE')
                <button class="bouton bouton-danger" type="submit">Supprimer</button>
            </form>
        </div>
    </article>
@endsection
