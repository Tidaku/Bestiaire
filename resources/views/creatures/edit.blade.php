@extends('layouts.app')

@section('titre', 'Modifier '.$creature->nom)

@section('contenu')
    <h1>Modifier {{ $creature->nom }}</h1>

    <form class="formulaire" method="POST" action="{{ route('creatures.update', $creature) }}">
        @csrf
        @method('PUT')

        <div class="champ">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom', $creature->nom) }}">
            @error('nom')
                <p class="erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="type">Type</label>
            <select id="type" name="type">
                <option value="">-- Choisir un type --</option>
                @foreach ($types as $type)
                    <option value="{{ $type }}" @selected(old('type', $creature->type) === $type)>{{ $type }}</option>
                @endforeach
            </select>
            @error('type')
                <p class="erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="points_de_vie">Points de vie</label>
            <input type="number" id="points_de_vie" name="points_de_vie" value="{{ old('points_de_vie', $creature->points_de_vie) }}">
            @error('points_de_vie')
                <p class="erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="attaque">Attaque</label>
            <input type="number" id="attaque" name="attaque" value="{{ old('attaque', $creature->attaque) }}">
            @error('attaque')
                <p class="erreur">{{ $message }}</p>
            @enderror
        </div>

        <div class="champ">
            <label for="description">Description</label>
            <textarea id="description" name="description">{{ old('description', $creature->description) }}</textarea>
            @error('description')
                <p class="erreur">{{ $message }}</p>
            @enderror
        </div>

        <button class="bouton" type="submit">Enregistrer</button>
    </form>
@endsection