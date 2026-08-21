<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NJA7Host - Modifier projet</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #020817;
            color: white;
            min-height: 100vh;
        }

        header {
            height: 70px;
            background: #02050d;
            border-bottom: 1px solid #10213d;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 40px;
        }

        .logo {
            width: 170px;
        }

        nav {
            display: flex;
            gap: 35px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        nav a:hover {
            color: #087cff;
        }

        .back-btn {
            border: 1px solid #ff9500;
            color: #ff9500;

            padding: 10px 20px;
            border-radius: 6px;

            text-decoration: none;
        }

        .back-btn:hover {
            background: #ff9500;
            color: black;
        }

        .page {
            width: 90%;
            max-width: 900px;
            margin: 50px auto;
        }

        .title {
            font-size: 42px;
            margin-bottom: 35px;
        }

        .title span {
            color: #087cff;
        }

        .form-card {
            background: linear-gradient(145deg, #071525, #081a2e);

            border: 1px solid #214d76;
            border-radius: 12px;

            padding: 40px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;

            font-weight: bold;

            margin-bottom: 9px;
        }

        input,
        textarea,
        select {

            width: 100%;

            padding: 14px;

            background: #061321;

            color: white;

            border: 1px solid #27557d;

            border-radius: 6px;

            font-size: 15px;

            outline: none;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #087cff;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        select option {
            background: #061321;
            color: white;
        }

        .error {
            color: #ff5c5c;
            font-size: 14px;
            margin-top: 6px;
        }

        .buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .update-btn {
            background: #ff9500;
            color: white;

            border: none;

            padding: 14px 25px;

            border-radius: 6px;

            font-size: 15px;
            font-weight: bold;

            cursor: pointer;
        }

        .update-btn:hover {
            background: #ffad32;
        }

        .cancel-btn {
            border: 1px solid #27557d;

            color: white;

            background: transparent;

            padding: 14px 25px;

            border-radius: 6px;

            text-decoration: none;
        }

        .cancel-btn:hover {
            border-color: #087cff;
        }

        @media (max-width: 900px) {

            nav {
                display: none;
            }

            .page {
                width: 92%;
            }

        }

    </style>

</head>

<body>

<header>

    <a href="/">
        <img
            src="{{ asset('images/logo.png') }}"
            alt="NJA7Host"
            class="logo"
        >
    </a>

    <nav>

        <a href="/">
            Accueil
        </a>

        <a href="/projets">
            Projets
        </a>

        <a href="/clients">
            Clients
        </a>

        <a href="/domaines">
            Domaines
        </a>

        <a href="/hebergements">
            Hébergements
        </a>

    </nav>

    <a href="/projets" class="back-btn">
        Retour
    </a>

</header>


<main class="page">

    <h1 class="title">
        Modifier un <span>projet</span>
    </h1>


    <div class="form-card">

        <form
            action="/projets/{{ $projet->id }}"
            method="POST"
        >

            @csrf
            @method('PUT')


            {{-- NOM --}}

            <div class="form-group">

                <label for="nom">
                    Nom du projet
                </label>

                <input
                    type="text"
                    id="nom"
                    name="nom"
                    value="{{ old('nom', $projet->nom) }}"
                    required
                >

                @error('nom')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- DESCRIPTION --}}

            <div class="form-group">

                <label for="description">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                >{{ old('description', $projet->description) }}</textarea>

                @error('description')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- STATUT --}}

            <div class="form-group">

                <label for="statut">
                    Statut
                </label>

                <select
                    id="statut"
                    name="statut"
                    required
                >

                    <option value="en_attente"
                        {{ old('statut', $projet->statut) == 'en_attente' ? 'selected' : '' }}>
                        En attente
                    </option>

                    <option value="en_cours"
                        {{ old('statut', $projet->statut) == 'en_cours' ? 'selected' : '' }}>
                        En cours
                    </option>

                    <option value="termine"
                        {{ old('statut', $projet->statut) == 'termine' ? 'selected' : '' }}>
                        Terminé
                    </option>

                </select>

                @error('statut')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- DATE DEBUT --}}

            <div class="form-group">

                <label for="date_debut">
                    Date de début
                </label>

                <input
                    type="date"
                    id="date_debut"
                    name="date_debut"
                    value="{{ old('date_debut', $projet->date_debut) }}"
                >

                @error('date_debut')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- DATE FIN --}}

            <div class="form-group">

                <label for="date_fin">
                    Date de fin
                </label>

                <input
                    type="date"
                    id="date_fin"
                    name="date_fin"
                    value="{{ old('date_fin', $projet->date_fin) }}"
                >

                @error('date_fin')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- CLIENT --}}

            <div class="form-group">

                <label for="client_id">
                    Client
                </label>

                <select
                    id="client_id"
                    name="client_id"
                    required
                >

                    @foreach($clients as $client)

                        <option
                            value="{{ $client->id }}"
                            {{ old('client_id', $projet->client_id) == $client->id ? 'selected' : '' }}
                        >
                            {{ $client->name }}
                        </option>

                    @endforeach

                </select>

                @error('client_id')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- DOMAINE --}}

            <div class="form-group">

                <label for="domaine_id">
                    Domaine
                </label>

                <select
                    id="domaine_id"
                    name="domaine_id"
                    required
                >

                    @foreach($domaines as $domaine)

                        <option
                            value="{{ $domaine->id }}"
                            {{ old('domaine_id', $projet->domaine_id) == $domaine->id ? 'selected' : '' }}
                        >
                            {{ $domaine->nom }}
                        </option>

                    @endforeach

                </select>

                @error('domaine_id')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- HEBERGEMENT --}}

            <div class="form-group">

                <label for="hebergement_id">
                    Hébergement
                </label>

                <select
                    id="hebergement_id"
                    name="hebergement_id"
                    required
                >

                    @foreach($hebergements as $hebergement)

                        <option
                            value="{{ $hebergement->id }}"
                            {{ old('hebergement_id', $projet->hebergement_id) == $hebergement->id ? 'selected' : '' }}
                        >
                            {{ $hebergement->nom }}
                        </option>

                    @endforeach

                </select>

                @error('hebergement_id')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- BOUTONS --}}

            <div class="buttons">

                <button
                    type="submit"
                    class="update-btn"
                >
                    Enregistrer les modifications →
                </button>

                <a
                    href="/projets"
                    class="cancel-btn"
                >
                    Annuler
                </a>

            </div>

        </form>

    </div>

</main>

</body>

</html>