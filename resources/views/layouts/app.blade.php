<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">    <!-- on indique que l'application est responsive-->
    <title>@yield('titre') - Le Bestiaire</title>                   <!-- on affiche le titre de la page courante -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">       <!-- on fait le lien vers le fichier CSS de l'application -->
</head>
<body>

    <header class="entete">                                 <!-- on affiche l'en-tête de l'application -->
        <nav>
            <span class="logo">Le Bestiaire</span>          <!-- on va ajouter un logo et 3 liens de navigations: les 3 en dessous -->
           <a href="{{ route('accueil') }}">Accueil</a>
            <a href="{{ route('creatures.index') }}">Créatures</a>
            <a href="{{ route('creatures.create') }}">Ajouter</a>
        </nav>
    </header>

    <main>
        @yield('contenu')                                   <!-- on affiche le contenu de la page courante grace au yield à la ligne 6 -->
    </main>

    <footer class="pied">
        BTS SIO SLAM - TP Laravel
    </footer>

</body>
</html>