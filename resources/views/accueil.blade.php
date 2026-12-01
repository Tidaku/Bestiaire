@extends('layouts.app')

@section('titre', 'Accueil')

@section('contenu')
    <h1>Bienvenue dans {{ $titre }} !</h1>
    <p>Le catalogue des créatures fantastiques.</p>
@endsection
