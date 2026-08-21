<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NJA7Host - Modifier client</title>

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

        .login-btn {
            border: 1px solid #ff9500;
            color: #ff9500;
            padding: 11px 24px;
            border-radius: 6px;
            text-decoration: none;
        }

        .login-btn:hover {
            background: #ff9500;
            color: black;
        }

        .container {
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
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 10px;
        }

        input,
        textarea {
            width: 100%;
            padding: 15px;
            background: #061321;
            color: white;
            border: 1px solid #27557d;
            border-radius: 6px;
            font-size: 15px;
            outline: none;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input:focus,
        textarea:focus {
            border-color: #087cff;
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

        .cancel-btn {
            border: 1px solid #27557d;
            color: white;
            background: transparent;
            padding: 14px 25px;
            border-radius: 6px;
            text-decoration: none;
        }

        @media (max-width: 900px) {
            nav {
                display: none;
            }

            .container {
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
        <a href="/">Accueil</a>
        <a href="/projets">Projets</a>
        <a href="/clients">Clients</a>
        <a href="/domaines">Domaines</a>
        <a href="/hebergements">Hébergements</a>
    </nav>

    <a href="/clients" class="login-btn">
        Retour
    </a>

</header>

<main class="container">

    <h1 class="title">
        Modifier un <span>client</span>
    </h1>

    <div class="form-card">

        <form action="/clients/{{ $client->id }}" method="POST">

            @csrf
            @method('PUT')

            <!-- NOM -->

            <div class="form-group">

                <label for="name">
                    Nom du client
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ $client->name }}"
                    required
                >

            </div>


            <!-- EMAIL -->

            <div class="form-group">

                <label for="email">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ $client->email }}"
                    required
                >

            </div>


            <!-- TELEPHONE -->

            <div class="form-group">

                <label for="telephone">
                    Téléphone
                </label>

                <input
                    type="text"
                    id="telephone"
                    name="telephone"
                    value="{{ $client->telephone }}"
                    placeholder="06 XX XX XX XX"
                >

            </div>


            <!-- ADRESSE -->

            <div class="form-group">

                <label for="adresse">
                    Adresse
                </label>

                <textarea
                    id="adresse"
                    name="adresse"
                    placeholder="Adresse du client..."
                >{{ $client->adresse }}</textarea>

            </div>


            <!-- MOT DE PASSE -->

            <div class="form-group">

                <label for="password">
                    Nouveau mot de passe
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Laisser vide pour garder l'ancien"
                >

            </div>


            <!-- CONFIRMATION -->

            <div class="form-group">

                <label for="password_confirmation">
                    Confirmer le mot de passe
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Confirmer le nouveau mot de passe"
                >

            </div>


            <!-- BOUTONS -->

            <div class="buttons">

                <button
                    type="submit"
                    class="update-btn"
                >
                    Enregistrer les modifications →
                </button>

                <a
                    href="/clients"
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