<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NJA7Host - Historique</title>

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

        /* ================= PAGE ================= */

        .page {
            min-height: calc(100vh - 70px);

            padding: 50px 7%;

            background:
                radial-gradient(
                    circle at 85% 10%,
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

        /* ================= HEADER ================= */

        .page-header {
            margin-bottom: 35px;
        }

        .page-header h1 {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .page-header p {
            color: #8f9caf;
            font-size: 15px;
        }

        /* ================= PROJECT CARD ================= */

        .project-info {
            background: linear-gradient(
                145deg,
                #07111f,
                #0a1829
            );

            border: 1px solid #17385d;

            border-radius: 12px;

            padding: 25px;

            margin-bottom: 30px;

            box-shadow:
                0 10px 35px rgba(0, 0, 0, 0.25);
        }

        .project-name {
            font-size: 27px;
            margin-bottom: 18px;
        }

        .current-progress {
            display: flex;
            justify-content: space-between;
            align-items: center;

            margin-bottom: 10px;

            color: #aeb9c9;
        }

        .current-progress strong {
            color: #087cff;
            font-size: 22px;
        }

        /* ================= PROGRESS BAR ================= */

        .progress-bar {
            width: 100%;
            height: 10px;

            background: #071321;

            border: 1px solid #183450;

            border-radius: 20px;

            overflow: hidden;
        }

        .progress-fill {
            height: 100%;

            background:
                linear-gradient(
                    90deg,
                    #0755d9,
                    #087cff
                );

            border-radius: 20px;
        }

        /* ================= HISTORY ================= */

        .history-title {
            font-size: 24px;

            margin-bottom: 20px;
        }

        .history-list {
            display: flex;

            flex-direction: column;

            gap: 15px;
        }

        .history-card {
            background: #071321;

            border: 1px solid #183450;

            border-radius: 10px;

            padding: 20px;

            display: flex;

            justify-content: space-between;

            align-items: center;

            transition: 0.3s;
        }

        .history-card:hover {
            border-color: #087cff;

            transform: translateX(4px);

            box-shadow:
                0 5px 25px rgba(0, 110, 255, 0.12);
        }

        .change {
            display: flex;

            align-items: center;

            gap: 12px;
        }

        .old-progress {
            color: #8f9caf;

            font-size: 18px;
        }

        .arrow {
            color: #087cff;

            font-size: 22px;

            font-weight: bold;
        }

        .new-progress {
            color: #32d583;

            font-size: 20px;

            font-weight: bold;
        }

        .date {
            color: #74849a;

            font-size: 13px;
        }

        /* ================= EMPTY ================= */

        .empty {
            background: #071321;

            border: 1px solid #183450;

            border-radius: 10px;

            padding: 40px;

            text-align: center;

            color: #8f9caf;
        }

        /* ================= BACK BUTTON ================= */

        .back-btn {
            display: inline-block;

            margin-top: 30px;

            padding: 11px 18px;

            border-radius: 6px;

            border: 1px solid #244e75;

            background: #071321;

            color: #bcd0e6;

            text-decoration: none;

            transition: 0.3s;
        }

        .back-btn:hover {
            background: #087cff;

            border-color: #087cff;

            color: white;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 900px) {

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

            .history-card {
                flex-direction: column;

                align-items: flex-start;

                gap: 12px;
            }

        }

    </style>
</head>

<body>

    <!-- ================= NAVBAR ================= -->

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

        <a href="/dashboard" class="dashboard-btn">
            Dashboard
        </a>

    </header>


    <!-- ================= PAGE ================= -->

    <main class="page">

        <!-- TITLE -->

        <div class="page-header">

            <h1>
                Historique de progression
            </h1>

            <p>
                Suivez l'évolution de la progression de votre projet.
            </p>

        </div>


        <!-- ================= PROJECT INFO ================= -->

        <div class="project-info">

            <h2 class="project-name">
                {{ $projet->nom }}
            </h2>

            <div class="current-progress">

                <span>
                    Progression actuelle
                </span>

                <strong>
                    {{ $projet->progression }}%
                </strong>

            </div>

            <div class="progress-bar">

                <div
                    class="progress-fill"
                    style="width: {{ $projet->progression }}%;"
                ></div>

            </div>

        </div>


        <!-- ================= HISTORY ================= -->

        <h2 class="history-title">
            Évolution du projet
        </h2>


        @if ($historiques->count() > 0)

            <div class="history-list">

                @foreach ($historiques as $historique)

                    <div class="history-card">

                        <div class="change">

                            <strong class="old-progress">
                                {{ $historique->ancienne_progression }}%
                            </strong>

                            <span class="arrow">
                                →
                            </span>

                            <strong class="new-progress">
                                {{ $historique->nouvelle_progression }}%
                            </strong>

                        </div>


                        <div class="date">

                            📅
                            {{ $historique->created_at }}

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty">

                <h3>
                    Aucun historique
                </h3>

                <p style="margin-top: 10px;">
                    Aucun changement de progression n'a encore été enregistré.
                </p>

            </div>

        @endif


        <!-- ================= BACK ================= -->

        <a href="/projets" class="back-btn">
            ← Retour aux projets
        </a>

    </main>

</body>

</html>