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

        <a href="{{ route('creatures.index') }}" class="bouton bouton-secondaire">Retour à la liste</a>
    </article>
@endsection
