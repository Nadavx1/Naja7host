<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des commentaires</title>
</head>

<body>

    <h1>Liste des commentaires</h1>

    @if (auth()->user()->role !== 'client')

        <a href="/commentaires/create">
            Ajouter un commentaire
        </a>

        <br><br>

    @endif


    @foreach ($commentaires as $commentaire)

        <p>
            <strong>Projet :</strong>

            @if ($commentaire->projet)
                {{ $commentaire->projet->nom }}
            @else
                Projet supprimé
            @endif
        </p>

        <p>
            <strong>Auteur :</strong>

            @if ($commentaire->user)
                {{ $commentaire->user->name }}
            @else
                Utilisateur supprimé
            @endif
        </p>

        <p>
            <strong>Commentaire :</strong>
            {{ $commentaire->contenu }}
        </p>


        @if (auth()->user()->role !== 'client')

            <a href="/commentaires/{{ $commentaire->id }}/edit">
                Modifier
            </a>

            <br><br>

        @endif


        @if (auth()->user()->role === 'admin')

            <form action="/commentaires/{{ $commentaire->id }}"
                  method="POST">

                @csrf
                @method('DELETE')

                <button type="submit">
                    Supprimer
                </button>

            </form>

        @endif

        <hr>

    @endforeach


    <br>

    <a href="/projets">
        Retour aux projets
    </a>

</body>
</html>