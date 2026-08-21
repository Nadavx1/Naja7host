<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un commentaire</title>
</head>

<body>

    <h1>Ajouter un commentaire</h1>

    <form action="/commentaires" method="POST">

        @csrf

        <label>Projet :</label>
        <br>

        <input type="number" name="projet_id" required>

        <br><br>

        <label>Utilisateur :</label>
        <br>

        <input type="number" name="user_id" required>

        <br><br>

        <label>Commentaire :</label>
        <br>

        <textarea name="contenu"
                  rows="5"
                  cols="40"
                  required></textarea>

        <br><br>

        <button type="submit">
            Ajouter
        </button>

    </form>

    <br>

    <a href="/commentaires">
        Retour aux commentaires
    </a>

</body>
</html>