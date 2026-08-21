<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - NJA7Host</title>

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

        .header-right {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .welcome {
            color: #b8c2d1;
            font-size: 14px;
        }

        .logout-btn {
            background: transparent;
            color: #ff9500;

            border: 1px solid #ff9500;

            padding: 10px 20px;

            border-radius: 6px;

            cursor: pointer;

            transition: 0.3s;
        }

        .logout-btn:hover {
            background: #ff9500;
            color: black;
        }

        .dashboard {
            display: flex;
            min-height: calc(100vh - 70px);
        }

        .sidebar {
            width: 250px;

            background: #050b15;

            border-right: 1px solid #10213d;

            padding: 30px 20px;
        }

        .sidebar-title {
            color: #087cff;

            font-size: 13px;

            font-weight: bold;

            letter-spacing: 2px;

            margin-bottom: 25px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .menu a {
            color: #b8c2d1;

            text-decoration: none;

            padding: 13px 15px;

            border-radius: 6px;

            transition: 0.3s;
        }

        .menu a:hover {
            background: #0a1829;
            color: #087cff;
        }

        .menu a.active {
            background: #0b2340;
            color: #087cff;

            border-left: 3px solid #087cff;
        }

        .content {
            flex: 1;

            padding: 45px;
        }

        .content h1 {
            font-size: 35px;

            margin-bottom: 10px;
        }

        .content h1 span {
            color: #087cff;
        }

        .subtitle {
            color: #8f9daf;

            margin-bottom: 35px;
        }

        .cards {
            display: grid;

            grid-template-columns: repeat(3, 1fr);

            gap: 20px;

            margin-bottom: 35px;
        }

        .card {
            background: #07111f;

            border: 1px solid #1c4268;

            border-radius: 10px;

            padding: 25px;

            text-decoration: none;

            color: white;

            transition: 0.3s;
        }

        .card:hover {
            border-color: #087cff;

            transform: translateY(-3px);

            box-shadow: 0 0 20px rgba(8, 124, 255, 0.15);
        }

        .icon {
            font-size: 28px;

            margin-bottom: 15px;
        }

        .card h3 {
            font-size: 17px;

            margin-bottom: 8px;
        }

        .card p {
            color: #8f9daf;

            font-size: 13px;

            line-height: 1.5;
        }

        @media (max-width: 900px) {

            .sidebar {
                display: none;
            }

            .content {
                padding: 25px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .welcome {
                display: none;
            }

            header {
                padding: 0 20px;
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

        <div class="header-right">

            <div class="welcome">

                Bienvenue {{ Auth::user()->name }}

            </div>

            <form action="/logout" method="POST">

                @csrf

                <button
                    type="submit"
                    class="logout-btn"
                >
                    Se déconnecter
                </button>

            </form>

        </div>

    </header>

    <div class="dashboard">

        <aside class="sidebar">

            <div class="sidebar-title">

                MENU ADMIN

            </div>

            <div class="menu">

                <a href="/dashboard" class="active">
                    Dashboard
                </a>

                <a href="/projets">
                    Projets
                </a>

                <a href="/clients">
                    Clients
                </a>

                <a href="/users">
                    Utilisateurs
                </a>

                <a href="/domaines">
                    Domaines
                </a>

                <a href="/hebergements">
                    Hébergements
                </a>

                <a href="{{ route('notifications.create') }}">
                    Notifications
                </a>

            </div>

        </aside>

        <main class="content">

            <h1>
                Dashboard <span>Admin</span>
            </h1>

            <p class="subtitle">
                Bienvenue {{ Auth::user()->name }}
            </p>

            <div class="cards">

                <a href="/projets" class="card">

                    <div class="icon"></div>

                    <h3>
                        Gestion des projets
                    </h3>

                    <p>
                        Ajouter, modifier et gérer vos projets.
                    </p>

                </a>

                <a href="/clients" class="card">

                    <div class="icon"></div>

                    <h3>
                        Gestion des clients
                    </h3>

                    <p>
                        Consulter et gérer les clients.
                    </p>

                </a>

                <a href="/users" class="card">

                    <div class="icon"></div>

                    <h3>
                        Gestion des utilisateurs
                    </h3>

                    <p>
                        Gérer les utilisateurs et leurs comptes.
                    </p>

                </a>

                <a href="/domaines" class="card">

                    <div class="icon"></div>

                    <h3>
                        Gestion des domaines
                    </h3>

                    <p>
                        Gérer les noms de domaine.
                    </p>

                </a>

                <a href="/hebergements" class="card">

                    <div class="icon"></div>

                    <h3>
                        Gestion des hébergements
                    </h3>

                    <p>
                        Gérer les services d'hébergement.
                    </p>

                </a>

                <a href="{{ route('notifications.create') }}" class="card">

                    <div class="icon"></div>

                    <h3>
                        Gestion des notifications
                    </h3>

                    <p>
                        Envoyer une notification aux clients.
                    </p>

                </a>

            </div>

        </main>

    </div>

</body>

</html>