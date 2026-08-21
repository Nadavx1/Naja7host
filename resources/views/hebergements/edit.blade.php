<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un hébergement</title>
</head>

<body>

    <h1>Modifier l'hébergement</h1>

    <form action="/hebergements/{{ $hebergement->id }}" method="POST">

        @csrf
        @method('PUT')

        <label>Type d'hébergement :</label>
        <br>
        <input type="text"
               name="type"
               value="{{ $hebergement->type }}"
               required>

        <br><br>

        <label>RAM (Go) :</label>
        <br>
        <input type="number"
               name="RAM"
               value="{{ $hebergement->RAM }}"
               min="1"
               required>

        <br><br>

        <label>CPU :</label>
        <br>
        <input type="number"
               name="CPU"
               value="{{ $hebergement->CPU }}"
               min="1"
               required>

        <br><br>

        <label>Stockage (Go) :</label>
        <br>
        <input type="number"
               name="stockage"
               value="{{ $hebergement->stockage }}"
               min="1"
               required>

        <br><br>

        <label>Statut :</label>
        <br>

        <select name="statut" required>

            <option value="actif"
                {{ $hebergement->statut == 'actif' ? 'selected' : '' }}>
                Actif
            </option>

            <option value="suspendu"
                {{ $hebergement->statut == 'suspendu' ? 'selected' : '' }}>
                Suspendu
            </option>

        </select>

        <br><br>

        <button type="submit">
            Modifier
        </button>

    </form>

    <br>

    <a href="/hebergements">
        Retour à la liste des hébergements
    </a>

</body>
</html>