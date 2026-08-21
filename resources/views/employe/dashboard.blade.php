<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NJA7Host - Dashboard Employé</title>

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
            gap: 30px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        nav a:hover {
            color: #087cff;
        }

        .logout-btn {
            border: 1px solid #ff9500;
            color: #ff9500;
            background: transparent;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: #ff9500;
            color: black;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 60px auto;
        }

        h1 {
            font-size: 42px;
            margin-bottom: 15px;
        }

        h1 span {
            color: #087cff;
        }

        .welcome {
            color: #b8c2d1;
            font-size: 18px;
            margin-bottom: 40px;
        }

        .card {
            background: linear-gradient(145deg, #071525, #081a2e);
            border: 1px solid #214d76;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 25px;
        }

        .card h2 {
            color: #087cff;
            margin-bottom: 15px;
        }

        .card p {
            color: #b8c2d1;
            line-height: 1.7;
        }

        .success {
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #28d17c;
            color: #28d17c;
            border-radius: 6px;
        }

        @media (max-width: 800px) {

            header {
                padding: 0 20px;
            }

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

        <a href="/">
            Accueil
        </a>

        <a href="/projets">
            Projets
        </a>

        <a href="{{ route('notifications.index') }}">
            Notifications
        </a>

    </nav>

    <form action="/logout" method="POST">

        @csrf

        <button type="submit" class="logout-btn">
            Se déconnecter
        </button>

    </form>

</header>


<main class="container">

    <h1>
        Dashboard <span>Employé</span>
    </h1>

    <p class="welcome">
        Bienvenue
        <strong>{{ Auth::user()->name }}</strong>
    </p>


    <div class="card">

        <h2>Dashboard Employé</h2>

        <p>
            Vous êtes connecté en tant qu'employé.
        </p>

        <div class="success">
            ✓ Connexion Employé réussie !
        </div>

    </div>


    <div class="card">

        <h2>Gestion des projets</h2>

        <p>
            Depuis cet espace, l'employé pourra consulter
            les projets et mettre à jour leur progression.
        </p>

    </div>


    <div class="card">

        <h2>Notifications</h2>

        <p>
            Vous pouvez consulter les notifications reçues.
        </p>

    </div>

</main>

</body>

</html>
