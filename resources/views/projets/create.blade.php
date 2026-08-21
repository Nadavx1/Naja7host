<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NJA7Host - Ajouter un projet</title>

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
            display: block;
        }

        nav {
            display: flex;
            gap: 32px;
        }

        nav a {
            color: #dce7f5;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        nav a:hover {
            color: #087cff;
        }

        .dashboard-btn {
            border: 1px solid #087cff;
            color: #087cff;

            padding: 10px 18px;

            border-radius: 6px;

            text-decoration: none;

            font-size: 14px;

            transition: 0.3s;
        }

        .dashboard-btn:hover {
            background: #087cff;
            color: white;
        }

        .page {
            min-height: calc(100vh - 70px);

            padding: 50px 7%;

            background:
                radial-gradient(
                    circle at 80% 20%,
                    rgba(0, 80, 255, 0.18),
                    transparent 30%
                ),
                linear-gradient(
                    135deg,
                    #02050d,
                    #020817 60%,
                    #03143a
                );
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .form-card {
            width: 100%;
            max-width: 700px;

            background:
                linear-gradient(
                    145deg,
                    #07111f,
                    #0a1829
                );

            border: 1px solid #17385d;

            border-radius: 12px;

            padding: 35px;

            box-shadow:
                0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;

            margin-bottom: 9px;

            color: #dce7f5;

            font-size: 14px;

            font-weight: bold;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;

            padding: 13px 14px;

            background: #071321;

            border: 1px solid #244e75;

            border-radius: 6px;

            color: white;

            font-size: 14px;

            outline: none;

            transition: 0.3s;
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #087cff;

            box-shadow:
                0 0 0 2px rgba(8, 124, 255, 0.12);
        }

        .form-group select {
            cursor: pointer;
        }

        .dates {
            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 20px;
        }

        .buttons {
            display: flex;

            align-items: center;

            gap: 15px;

            margin-top: 10px;
        }

        .submit-btn {
            border: none;

            background: #ff9500;

            color: white;

            padding: 13px 25px;

            border-radius: 6px;

            font-size: 14px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;
        }

        .submit-btn:hover {
            background: #ffad32;

            transform: translateY(-1px);
        }

        .cancel-btn {
            border: 1px solid #244e75;

            background: #071321;

            color: #bcd0e6;

            padding: 12px 20px;

            border-radius: 6px;

            text-decoration: none;

            font-size: 14px;

            transition: 0.3s;
        }

        .cancel-btn:hover {
            border-color: #087cff;

            color: #087cff;
        }

        .error-box {
            max-width: 700px;

            background: rgba(255, 80, 80, 0.12);

            border: 1px solid #ff6464;

            color: #ff6464;

            padding: 15px;

            border-radius: 6px;

            margin-bottom: 25px;
        }

        .error-box ul {
            margin-top: 8px;
            padding-left: 20px;
        }

        @media (max-width: 700px) {

            header {
                padding: 0 20px;
            }

            nav {
                display: none;
            }

            .page {
                padding: 35px 20px;
            }

            .page-header h1 {
                font-size: 30px;
            }

            .form-card {
                padding: 25px;
            }

            .dates {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .buttons {
                flex-direction: column;
                align-items: stretch;
            }

            .submit-btn,
            .cancel-btn {
                text-align: center;
            }

        }

    </style>

</head>


<body>


<header>

    <a href="/dashboard">

        <img
            src="{{ asset('images/logo.png') }}"
            alt="NJA7Host"
            class="logo"
        >

    </a>


    <nav>

        <a href="/dashboard">
            Dashboard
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


    <a href="/projets" class="dashboard-btn">
        Retour aux projets
    </a>

</header>


<main class="page">


    <div class="page-header">

        <h1>
            Ajouter un
            <span style="color:#087cff;">
                projet
            </span>
        </h1>

    </div>


    @if ($errors->any())

        <div class="error-box">

            <strong>
                Veuillez corriger les erreurs :
            </strong>

            <ul>

                @foreach ($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    <div class="form-card">

        <form
            action="{{ route('projets.store') }}"
            method="POST"
        >

            @csrf


            <!-- NOM -->

            <div class="form-group">

                <label for="nom">
                    Nom du projet
                </label>

                <input
                    type="text"
                    id="nom"
                    name="nom"
                    value="{{ old('nom') }}"
                    required
                >

            </div>


            <!-- CLIENT -->

            <div class="form-group">

                <label for="client_id">
                    Client
                </label>

                <select
                    id="client_id"
                    name="client_id"
                    required
                >

                    @foreach ($clients as $client)

                        <option
                            value="{{ $client->id }}"
                            {{ old('client_id') == $client->id ? 'selected' : '' }}
                        >
                            {{ $client->name }}
                        </option>

                    @endforeach

                </select>

            </div>


            <!-- DOMAINE -->

            <div class="form-group">

                <label for="domaine_id">
                    Domaine
                </label>

                <select
                    id="domaine_id"
                    name="domaine_id"
                    required
                >

                    @foreach ($domaines as $domaine)

                        <option
                            value="{{ $domaine->id }}"
                            {{ old('domaine_id') == $domaine->id ? 'selected' : '' }}
                        >
                            {{ $domaine->nom }}{{ $domaine->extension }}
                        </option>

                    @endforeach

                </select>

            </div>


            <!-- HEBERGEMENT -->

            <div class="form-group">

                <label for="hebergement_id">
                    Hébergement
                </label>

                <select
                    id="hebergement_id"
                    name="hebergement_id"
                    required
                >

                    @foreach ($hebergements as $hebergement)

                        <option
                            value="{{ $hebergement->id }}"
                            {{ old('hebergement_id') == $hebergement->id ? 'selected' : '' }}
                        >

                            {{ $hebergement->type }}
                            -
                            {{ $hebergement->RAM }} RAM
                            -
                            {{ $hebergement->CPU }} CPU
                            -
                            {{ $hebergement->stockage }} Go

                        </option>

                    @endforeach

                </select>

            </div>


            <!-- DESCRIPTION -->

            <div class="form-group">

                <label for="description">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                >{{ old('description') }}</textarea>

            </div>


            <!-- STATUT -->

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
                        value="en_attente"
                        {{ old('statut', 'en_attente') == 'en_attente' ? 'selected' : '' }}
                    >
                        En attente
                    </option>

                    <option
                        value="en_cours"
                        {{ old('statut') == 'en_cours' ? 'selected' : '' }}
                    >
                        En cours
                    </option>

                    <option
                        value="termine"
                        {{ old('statut') == 'termine' ? 'selected' : '' }}
                    >
                        Terminé
                    </option>

                </select>

            </div>


            <!-- DATES -->

            <div class="dates">

                <div class="form-group">

                    <label for="date_debut">
                        Date début
                    </label>

                    <input
                        type="date"
                        id="date_debut"
                        name="date_debut"
                        value="{{ old('date_debut') }}"
                    >

                </div>


                <div class="form-group">

                    <label for="date_fin">
                        Date fin
                    </label>

                    <input
                        type="date"
                        id="date_fin"
                        name="date_fin"
                        value="{{ old('date_fin') }}"
                    >

                </div>

            </div>


            <!-- BUTTONS -->

            <div class="buttons">

                <button
                    type="submit"
                    class="submit-btn"
                >
                    Ajouter le projet →
                </button>


                <a
                    href="{{ route('projets.index') }}"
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
