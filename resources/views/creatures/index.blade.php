@extends('layouts.app')

@section('titre', 'Créatures')

@section('contenu')
    <h1>Les créatures ({{ $creatures->count() }})</h1>

    {{-- Recherche : formulaire GET (lecture seule), donc pas de @csrf --}}
    <form class="filtre" method="GET" action="{{ route('creatures.index') }}">
        <input type="search" name="recherche" placeholder="Rechercher un nom" value="{{ request('recherche') }}">

        <select name="type">
            <option value="">Tous les types</option>
            @foreach ($types as $type)
                <option value="{{ $type }}" @selected(request('type') === $type)>{{ $type }}</option>
            @endforeach
        </select>

        <button class="bouton" type="submit">Filtrer</button>
        <a href="{{ route('creatures.index') }}" class="bouton bouton-secondaire">Réinitialiser</a>
    </form>

    <div class="grille">
        @forelse ($creatures as $creature)
            <article class="carte">
                <h2><a href="{{ route('creatures.show', $creature) }}">{{ $creature->nom }}</a></h2>
                <span class="badge badge-{{ strtolower($creature->type) }}">{{ $creature->type }}</span>
                <p class="stats">PV : {{ $creature->points_de_vie }} - Attaque : {{ $creature->attaque }}</p>
            </article>
        @empty
            <p>Aucune créature pour le moment.</p>
        @endforelse
    </div>
@endsection