<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Zone "titre" remplie par chaque page --}}
    <title>@yield('titre') - Le Bestiaire</title>
    {{-- asset() construit l'URL d'un fichier du dossier public/ --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="entete">
        <nav>
            <span class="logo">Le Bestiaire</span>
            <a href="{{ route('accueil') }}">Accueil</a>
            <a href="{{ route('creatures.index') }}">Créatures</a>
            <a href="{{ route('creatures.create') }}">Ajouter</a>
        </nav>
    </header>

    <main>
        {{-- Message flash, présent seulement juste après une redirection --}}
        @if (session('succes'))
            <div class="alerte alerte-succes">{{ session('succes') }}</div>
        @endif

        {{-- Zone "contenu" remplie par chaque page --}}
        @yield('contenu')
    </main>

    <footer class="pied">BTS SIO SLAM - TP Laravel</footer>
</body>
</html>
