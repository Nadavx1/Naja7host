<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NJA7Host - Clients</title>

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
            gap: 35px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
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
            max-width: 1200px;
            margin: 50px auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .page-title {
            font-size: 42px;
            font-weight: bold;
        }

        .page-title span {
            color: #087cff;
        }

        .add-btn {
            background: #ff9500;
            color: white;
            padding: 13px 22px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .clients-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        .client-card {
            background: linear-gradient(145deg, #071525, #081a2e);
            border: 1px solid #214d76;
            border-radius: 10px;
            padding: 25px;
        }

        .client-card:hover {
            border-color: #087cff;
        }

        .client-top {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .client-avatar {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: #087cff;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 22px;
            font-weight: bold;
            color: white;
        }

        .client-name {
            font-size: 22px;
            font-weight: bold;
        }

        .client-info {
            color: #b8c2d1;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .client-info strong {
            color: white;
        }

        .project-list {
            margin-top: 5px;
            padding-left: 20px;
        }

        .project-list li {
            color: #087cff;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .edit-btn {
            border: 1px solid #087cff;
            color: #087cff;
            padding: 9px 16px;
            border-radius: 5px;
            text-decoration: none;
        }

        .edit-btn:hover {
            background: #087cff;
            color: white;
        }

        .delete-btn {
            background: #d63031;
            color: white;
            border: none;
            padding: 9px 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .back-link {
            display: inline-block;
            margin-top: 40px;
            color: #087cff;
            text-decoration: none;
        }

        .empty {
            text-align: center;
            padding: 60px 20px;
            background: #071525;
            border: 1px solid #214d76;
            border-radius: 10px;
            color: #b8c2d1;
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

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }

            .page-title {
                font-size: 34px;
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
        <a href="#">Nos Services</a>
        <a href="#">À propos</a>
        <a href="#">Tarifs</a>
        <a href="#">Contact</a>
    </nav>

    <a href="/login" class="login-btn">
        Se connecter
    </a>

</header>

<main class="container">

    <div class="page-header">

        <h1 class="page-title">
            Liste des <span>clients</span>
        </h1>

        <a href="/clients/create" class="add-btn">
            + Ajouter un client
        </a>

    </div>

    @if ($clients->count() > 0)

        <div class="clients-grid">

            @foreach ($clients as $client)

                <div class="client-card">

                    <div class="client-top">

                        <div class="client-avatar">
                            {{ strtoupper(substr($client->name, 0, 1)) }}
                        </div>

                        <div class="client-name">
                            {{ $client->name }}
                        </div>

                    </div>

                    <div class="client-info">

                        <p>
                            <strong>Email :</strong>
                            {{ $client->email }}
                        </p>

                        <p>
                            <strong>Téléphone :</strong>
                            {{ $client->telephone ?? 'Non renseigné' }}
                        </p>

                        <p>
                            <strong>Adresse :</strong>
                            {{ $client->adresse ?? 'Non renseignée' }}
                        </p>

                        <p>
                            <strong>Projets :</strong>
                        </p>

                        @if ($client->projetsClient->count() > 0)

                            <ul class="project-list">

                                @foreach ($client->projetsClient as $projet)

                                    <li>
                                        {{ $projet->nom }}
                                    </li>

                                @endforeach

                            </ul>

                        @else

                            <p>
                                Aucun projet
                            </p>

                        @endif

                    </div>

                    <div class="actions">

                        <a
                            href="/clients/{{ $client->id }}/edit"
                            class="edit-btn"
                        >
                            Modifier
                        </a>

                        <form
                            action="/clients/{{ $client->id }}"
                            method="POST"
                        >

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="delete-btn"
                                onclick="return confirm('Voulez-vous vraiment supprimer ce client ?')"
                            >
                                Supprimer
                            </button>

                        </form>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty">

            <h2>Aucun client</h2>

            <p>
                Aucun client n'est enregistré pour le moment.
            </p>

        </div>

    @endif

    <a href="/projets" class="back-link">
        ← Retour aux projets
    </a>

</main>

</body>
</html>