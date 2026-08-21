```html
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NJA7Host - Modifier un domaine</title>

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
            height: auto;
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

        .container {
            width: 90%;
            max-width: 850px;

            margin: 55px auto;
        }

        h1 {
            font-size: 42px;
            margin-bottom: 35px;
        }

        h1 span {
            color: #087cff;
        }

        .form-card {
            background: linear-gradient(
                145deg,
                #071525,
                #081a2e
            );

            border: 1px solid #214d76;

            border-radius: 12px;

            padding: 40px;

            box-shadow:
                0 0 30px rgba(0, 80, 255, 0.15);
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
        select {
            width: 100%;

            height: 52px;

            padding: 12px 15px;

            background: #061321;

            color: white;

            border: 1px solid #27557d;

            border-radius: 6px;

            font-size: 15px;

            outline: none;
        }

        input:focus,
        select:focus {
            border-color: #087cff;

            box-shadow:
                0 0 8px rgba(8, 124, 255, 0.25);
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
            background: #087cff;

            border-color: #087cff;
        }

        @media (max-width: 900px) {

            nav {
                display: none;
            }

            header {
                padding: 0 20px;
            }

            .container {
                width: 92%;
            }

            .form-card {
                padding: 25px;
            }

            h1 {
                font-size: 34px;
            }

            .buttons {
                flex-direction: column;
            }

            .update-btn,
            .cancel-btn {
                text-align: center;
                width: 100%;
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

        <a href="/domaines" class="back-btn">
            Retour
        </a>

    </header>


    <main class="container">

        <h1>
            Modifier le <span>domaine</span>
        </h1>

        <div class="form-card">

            <form
                action="/domaines/{{ $domaine->id }}"
                method="POST"
            >

                @csrf

                @method('PUT')


                <div class="form-group">

                    <label for="nom">
                        Nom du domaine
                    </label>

                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        value="{{ $domaine->nom }}"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="extension">
                        Extension
                    </label>

                    <input
                        type="text"
                        id="extension"
                        name="extension"
                        value="{{ $domaine->extension }}"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="date_expiration">
                        Date d'expiration
                    </label>

                    <input
                        type="date"
                        id="date_expiration"
                        name="date_expiration"
                        value="{{ $domaine->date_expiration }}"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="statut">
                        Statut
                    </label>

                    <select
                        id="statut"
                        name="statut"
                        required
                    >

                        <option
                            value="actif"
                            {{ $domaine->statut == 'actif' ? 'selected' : '' }}
                        >
                            Actif
                        </option>

                        <option
                            value="expire"
                            {{ $domaine->statut == 'expire' ? 'selected' : '' }}
                        >
                            Expiré
                        </option>

                    </select>

                </div>


                <div class="buttons">

                    <button
                        type="submit"
                        class="update-btn"
                    >
                        Enregistrer les modifications →
                    </button>

                    <a
                        href="/domaines"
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
```
