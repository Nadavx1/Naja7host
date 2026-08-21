<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NJA7Host - Hébergements</title>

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

        /* ================= NAVBAR ================= */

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

            transition: 0.3s;
        }

        .login-btn:hover {
            background: #ff9500;
            color: black;
        }

        /* ================= PAGE ================= */

        .container {
            width: 90%;
            max-width: 1200px;

            margin: 50px auto;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;

            margin-bottom: 40px;
        }

        .page-title {
            font-size: 42px;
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

            transition: 0.3s;
        }

        .add-btn:hover {
            background: #ffad32;
        }

        /* ================= HEBERGEMENTS ================= */

        .hebergements-grid {
            display: grid;

            grid-template-columns:
                repeat(auto-fit, minmax(300px, 1fr));

            gap: 25px;
        }

        .hebergement-card {
            background:
                linear-gradient(
                    145deg,
                    #071525,
                    #081a2e
                );

            border: 1px solid #214d76;

            border-radius: 10px;

            padding: 25px;

            box-shadow:
                0 0 20px rgba(0, 80, 255, 0.12);

            transition: 0.3s;
        }

        .hebergement-card:hover {
            transform: translateY(-5px);

            border-color: #087cff;

            box-shadow:
                0 0 25px rgba(0, 110, 255, 0.25);
        }

        /* ================= ICON ================= */

        .hosting-icon {
            width: 55px;
            height: 55px;

            border-radius: 50%;

            background: #087cff;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 25px;

            margin-bottom: 20px;
        }

        /* ================= TITLE ================= */

        .hosting-name {
            font-size: 23px;

            font-weight: bold;

            margin-bottom: 20px;
        }

        .hosting-name span {
            color: #087cff;
        }

        /* ================= INFO ================= */

        .hosting-info {
            color: #b8c2d1;

            line-height: 2;

            margin-bottom: 20px;
        }

        .hosting-info strong {
            color: white;
        }

        /* ================= STATUS ================= */

        .status {
            display: inline-block;

            padding: 6px 12px;

            border-radius: 20px;

            font-size: 13px;

            font-weight: bold;

            margin-bottom: 20px;
        }

        .status.active {
            background: rgba(0, 200, 100, 0.15);

            color: #28d17c;

            border: 1px solid #28d17c;
        }

        .status.suspended {
            background: rgba(255, 80, 80, 0.15);

            color: #ff6464;

            border: 1px solid #ff6464;
        }

        /* ================= ACTIONS ================= */

        .actions {
            display: flex;

            flex-wrap: wrap;

            gap: 10px;

            margin-top: 10px;
        }

        .edit-btn {
            border: 1px solid #087cff;

            color: #087cff;

            background: transparent;

            padding: 9px 15px;

            border-radius: 5px;

            text-decoration: none;

            transition: 0.3s;
        }

        .edit-btn:hover {
            background: #087cff;

            color: white;
        }

        .suspend-btn {
            border: 1px solid #ff9500;

            color: #ff9500;

            background: transparent;

            padding: 9px 15px;

            border-radius: 5px;

            cursor: pointer;

            transition: 0.3s;
        }

        .suspend-btn:hover {
            background: #ff9500;

            color: black;
        }

        .activate-btn {
            border: 1px solid #28d17c;

            color: #28d17c;

            background: transparent;

            padding: 9px 15px;

            border-radius: 5px;

            cursor: pointer;

            transition: 0.3s;
        }

        .activate-btn:hover {
            background: #28d17c;

            color: black;
        }

        .delete-btn {
            border: none;

            background: #d63031;

            color: white;

            padding: 9px 15px;

            border-radius: 5px;

            cursor: pointer;

            transition: 0.3s;
        }

        .delete-btn:hover {
            background: #ff4d4d;
        }

        /* ================= EMPTY ================= */

        .empty {
            text-align: center;

            padding: 60px 20px;

            background: #071525;

            border: 1px solid #214d76;

            border-radius: 10px;

            color: #b8c2d1;
        }

        .empty h2 {
            color: white;

            margin-bottom: 10px;
        }

        /* ================= BACK ================= */

        .back-link {
            display: inline-block;

            margin-top: 40px;

            color: #087cff;

            text-decoration: none;
        }

        .back-link:hover {
            color: #4da3ff;
        }

        /* ================= RESPONSIVE ================= */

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

    <!-- ================= NAVBAR ================= -->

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

            <a href="{{ route('domaines.index') }}">
                Domaines
            </a>

            <a href="{{ route('hebergements.index') }}">
                Hébergements
            </a>

        </nav>

        <a href="/login" class="login-btn">
            Se connecter
        </a>

    </header>


    <!-- ================= CONTENU ================= -->

    <main class="container">

        <div class="page-header">

            <h1 class="page-title">
                Mes <span>hébergements</span>
            </h1>

            <a
                href="{{ route('hebergements.create') }}"
                class="add-btn"
            >
                + Ajouter un hébergement
            </a>

        </div>


        @if ($hebergements->count() > 0)

            <div class="hebergements-grid">

                @foreach ($hebergements as $hebergement)

                    <div class="hebergement-card">

                        <!-- ICON -->

                        <div class="hosting-icon">
                            🖥️
                        </div>


                        <!-- TYPE -->

                        <div class="hosting-name">

                            {{ $hebergement->type }}

                        </div>


                        <!-- INFORMATIONS -->

                        <div class="hosting-info">

                            <p>
                                <strong>RAM :</strong>
                                {{ $hebergement->RAM }} Go
                            </p>

                            <p>
                                <strong>CPU :</strong>
                                {{ $hebergement->CPU }} Cœurs
                            </p>

                            <p>
                                <strong>Stockage :</strong>
                                {{ $hebergement->stockage }} Go
                            </p>

                        </div>


                        <!-- STATUT -->

                        @if ($hebergement->statut == 'actif')

                            <span class="status active">
                                ✓ Actif
                            </span>

                        @else

                            <span class="status suspended">
                                ✕ Suspendu
                            </span>

                        @endif


                        <!-- ACTIONS -->

                        <div class="actions">

                            <!-- MODIFIER -->

                            <a
                                href="{{ route('hebergements.edit', $hebergement->id) }}"
                                class="edit-btn"
                            >
                                Modifier
                            </a>


                            @if ($hebergement->statut == 'actif')

                                <!-- SUSPENDRE -->

                                <form
                                    action="{{ route('hebergements.suspendre', $hebergement->id) }}"
                                    method="POST"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="suspend-btn"
                                    >
                                        Suspendre
                                    </button>

                                </form>

                            @else

                                <!-- ACTIVER -->

                                <form
                                    action="{{ route('hebergements.activer', $hebergement->id) }}"
                                    method="POST"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="activate-btn"
                                    >
                                        Activer
                                    </button>

                                </form>

                            @endif


                            <!-- SUPPRIMER -->

                            <form
                                action="{{ route('hebergements.destroy', $hebergement->id) }}"
                                method="POST"
                            >

                                @csrf

                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="delete-btn"
                                    onclick="return confirm('Voulez-vous vraiment supprimer cet hébergement ?')"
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

                <h2>
                    Aucun hébergement
                </h2>

                <p>
                    Aucun hébergement n'est enregistré pour le moment.
                </p>

            </div>

        @endif


        <a
            href="/projets"
            class="back-link"
        >
            ← Retour aux projets
        </a>

    </main>

</body>

</html>
