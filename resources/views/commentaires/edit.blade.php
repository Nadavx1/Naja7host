<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un commentaire</title>
</head>

<body>

    <h1>Modifier le commentaire</h1>

    <form action="/commentaires/{{ $commentaire->id }}" method="POST">

        @csrf
        @method('PUT')

        <label>Commentaire :</label>
        <br>

        <textarea name="contenu"
                  rows="5"
                  cols="40"
                  required>{{ $commentaire->contenu }}</textarea>

        <br><br>

        <button type="submit">
            Modifier
        </button>

    </form>

    <br>

    <a href="/commentaires">
        Retour aux commentaires
    </a>

</body>
</html>