@extends('layouts.app')                 <!-- on fait le lien vers le layout en allant chercher le fichier app.blade.php dans le dossier layouts -->

@section('titre', 'Accueil')                <!-- on indique le titre de la page courante -->

@section('contenu')                       <!-- on affiche le contenu de la page courante (ref à la ligne 21 de app.blade.php) -->
    <h1>Bienvenue dans {{ $titre }} !</h1>
    <p>Le catalogue des créatures fantastiques.</p>
@endsection
