<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NJA7Host - Projets</title>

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

        /* ================= TITLE ================= */

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;

            margin-bottom: 40px;
        }

        .title-box h1 {
            font-size: 42px;
            margin-bottom: 10px;
        }

        .title-box p {
            color: #8f9caf;
            font-size: 15px;
        }

        .add-btn {
            display: inline-block;

            background: #ff9500;
            color: white;

            padding: 14px 22px;

            border-radius: 7px;

            text-decoration: none;

            font-weight: bold;

            transition: 0.3s;
        }

        .add-btn:hover {
            background: #ffad32;
            transform: translateY(-2px);
        }

        /* ================= ALERT ================= */

        .alert {
            background: rgba(0, 124, 255, 0.10);
            border: 1px solid #087cff;
            color: #b9d9ff;

            padding: 14px 18px;
            border-radius: 7px;

            margin-bottom: 25px;
        }

        /* ================= PROJECT GRID ================= */

        .projects-grid {
            display: grid;

            grid-template-columns:
                repeat(auto-fit, minmax(330px, 1fr));

            gap: 25px;
        }

        /* ================= PROJECT CARD ================= */

        .project-card {
            background:
                linear-gradient(
                    145deg,
                    #07111f,
                    #0a1829
                );

            border: 1px solid #17385d;

            border-radius: 12px;

            padding: 25px;

            box-shadow:
                0 10px 35px rgba(0, 0, 0, 0.25);

            transition: 0.3s;
        }

        .project-card:hover {
            transform: translateY(-5px);

            border-color: #087cff;

            box-shadow:
                0 10px 40px rgba(0, 110, 255, 0.15);
        }

        /* ================= PROJECT TOP ================= */

        .project-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;

            margin-bottom: 18px;
        }

        .project-name {
            font-size: 24px;
            color: white;
        }

        .project-description {
            color: #aeb9c9;

            font-size: 14px;

            line-height: 1.6;

            margin-bottom: 22px;
        }

        /* ================= STATUS ================= */

        .status {
            padding: 6px 11px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;

            background: rgba(8, 124, 255, 0.15);

            color: #45a4ff;

            border: 1px solid #087cff;
        }

        /* ================= INFO ================= */

        .info {
            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 15px;

            margin-bottom: 22px;
        }

        .info-item {
            background: #071321;

            border: 1px solid #183450;

            padding: 12px;

            border-radius: 7px;
        }

        .info-label {
            display: block;

            color: #74849a;

            font-size: 11px;

            margin-bottom: 6px;

            text-transform: uppercase;
        }

        .info-value {
            color: #dce7f5;

            font-size: 13px;
        }

        /* ================= FEASIBILITY ================= */

        .feasibility {
            padding: 13px;

            border-radius: 7px;

            margin-bottom: 22px;

            background: #071321;

            border: 1px solid #183450;
        }

        .feasibility-title {
            color: #74849a;

            font-size: 11px;

            text-transform: uppercase;

            margin-bottom: 7px;
        }

        .waiting {
            color: #ffb52e;
        }

        .validated {
            color: #32d583;
        }

        .refused {
            color: #ff5c5c;
        }

        /* ================= ADMIN ACTIONS ================= */

        .study-actions {
            display: flex;

            gap: 10px;

            margin-top: 12px;
        }

        .validate-btn,
        .refuse-btn {

            border: none;

            padding: 9px 13px;

            border-radius: 6px;

            cursor: pointer;

            font-weight: bold;

            font-size: 12px;
        }

        .validate-btn {
            background: #168653;
            color: white;
        }

        .refuse-btn {
            background: #a83232;
            color: white;
        }

        /* ================= PROGRESS ================= */

        .progress-section {
            margin-bottom: 22px;
        }

        .progress-header {
            display: flex;

            justify-content: space-between;

            margin-bottom: 9px;

            font-size: 13px;
        }

        .progress-value {
            color: #087cff;
            font-weight: bold;
        }

        .progress-bar {
            width: 100%;

            height: 9px;

            background: #071321;

            border-radius: 20px;

            overflow: hidden;

            border: 1px solid #183450;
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

            transition: width 0.4s;
        }

        /* ================= UPDATE PROGRESS ================= */

        .progress-form {
            display: flex;

            align-items: center;

            gap: 8px;

            margin-top: 13px;
        }

        .progress-form label {
            color: #8f9caf;

            font-size: 12px;
        }

        .progress-form input {
            width: 70px;

            padding: 8px;

            background: #020817;

            border: 1px solid #244e75;

            color: white;

            border-radius: 5px;
        }

        .update-btn {
            padding: 8px 12px;

            border: none;

            border-radius: 5px;

            background: #087cff;

            color: white;

            cursor: pointer;
        }

        .update-btn:hover {
            background: #2991ff;
        }

        /* ================= ACTIONS ================= */

        .actions {
            display: flex;

            flex-wrap: wrap;

            gap: 9px;

            padding-top: 18px;

            border-top: 1px solid #183450;
        }

        .action-btn {
            padding: 9px 13px;

            border-radius: 6px;

            text-decoration: none;

            font-size: 12px;

            font-weight: bold;

            transition: 0.3s;
        }

        .edit-btn {
            background: #087cff;
            color: white;
        }

        .history-btn {
            background: #17283c;
            color: #bcd0e6;

            border: 1px solid #244e75;
        }

        .delete-btn {
            background: #32161a;
            color: #ff7070;

            border: 1px solid #74333a;

            cursor: pointer;
        }

        .action-btn:hover {
            transform: translateY(-2px);
        }

        /* ================= EMPTY ================= */

        .empty {
            text-align: center;

            padding: 70px 20px;

            background: #071321;

            border: 1px solid #183450;

            border-radius: 12px;

            color: #8f9caf;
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

            .page-header {
                flex-direction: column;

                align-items: flex-start;

                gap: 20px;
            }

            .title-box h1 {
                font-size: 32px;
            }

            .projects-grid {
                grid-template-columns: 1fr;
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

            <div class="title-box">

                <h1>
                    Gestion des projets
                </h1>

                <p>
                    Gérez vos projets, leur progression et leur faisabilité.
                </p>

            </div>

            <a href="/projets/create" class="add-btn">
                + Ajouter un projet
            </a>

        </div>


        <!-- SUCCESS MESSAGE -->

        @if(session('success'))

            <div class="alert">
                {{ session('success') }}
            </div>

        @endif


        <!-- ================= PROJECTS ================= -->

        @if($projets->count() > 0)

            <div class="projects-grid">

                @foreach ($projets as $projet)

                    <div class="project-card">

                        <!-- PROJECT NAME -->

                        <div class="project-top">

                            <h2 class="project-name">
                                {{ $projet->nom }}
                            </h2>

                            <span class="status">
                                {{ $projet->statut }}
                            </span>

                        </div>


                        <!-- DESCRIPTION -->

                        <p class="project-description">
                            {{ $projet->description }}
                        </p>


                        <!-- DATES -->

                        <div class="info">

                            <div class="info-item">

                                <span class="info-label">
                                    Date début
                                </span>

                                <span class="info-value">
                                    {{ $projet->date_debut }}
                                </span>

                            </div>

                            <div class="info-item">

                                <span class="info-label">
                                    Date fin
                                </span>

                                <span class="info-value">
                                    {{ $projet->date_fin }}
                                </span>

                            </div>

                        </div>


                        <!-- ================= FEASIBILITY ================= -->

                        <div class="feasibility">

                            <div class="feasibility-title">
                                Étude de faisabilité
                            </div>


                            @if ($projet->etude_statut == 'en_attente')

                                <div class="waiting">
                                    ⏳ En attente
                                </div>

                            @elseif ($projet->etude_statut == 'validee')

                                <div class="validated">
                                    ✅ Validée
                                </div>

                            @elseif ($projet->etude_statut == 'refusee')

                                <div class="refused">
                                    ❌ Refusée
                                </div>

                            @endif


                            <!-- ADMIN -->

                            @if (auth()->check() && auth()->user()->role == 'admin')

                                @if ($projet->etude_statut == 'en_attente')

                                    <div class="study-actions">

                                        <form
                                            action="/projets/{{ $projet->id }}/valider-etude"
                                            method="POST"
                                        >

                                            @csrf

                                            <button
                                                type="submit"
                                                class="validate-btn"
                                            >
                                                ✓ Valider
                                            </button>

                                        </form>


                                        <form
                                            action="/projets/{{ $projet->id }}/refuser-etude"
                                            method="POST"
                                        >

                                            @csrf

                                            <button
                                                type="submit"
                                                class="refuse-btn"
                                            >
                                                ✕ Refuser
                                            </button>

                                        </form>

                                    </div>

                                @endif

                            @endif

                        </div>


                        <!-- ================= PROGRESS ================= -->

                        <div class="progress-section">

                            <div class="progress-header">

                                <span>
                                    Progression
                                </span>

                                <span class="progress-value">
                                    {{ $projet->progression }}%
                                </span>

                            </div>


                            <div class="progress-bar">

                                <div
                                    class="progress-fill"
                                    style="width: {{ $projet->progression }}%;"
                                ></div>

                            </div>


                            <!-- ADMIN / EMPLOYE -->

                            @if (
                                auth()->check()
                                &&
                                in_array(
                                    auth()->user()->role,
                                    ['admin', 'employe']
                                )
                            )

                                <form
                                    action="/projets/{{ $projet->id }}/progression"
                                    method="POST"
                                    class="progress-form"
                                >

                                    @csrf

                                    @method('PUT')

                                    <label>
                                        Modifier :
                                    </label>

                                    <input
                                        type="number"
                                        name="progression"
                                        min="0"
                                        max="100"
                                        value="{{ $projet->progression }}"
                                    >

                                    <button
                                        type="submit"
                                        class="update-btn"
                                    >
                                        Mettre à jour
                                    </button>

                                </form>

                            @endif

                        </div>


                        <!-- ================= ACTIONS ================= -->

                        <div class="actions">

                            <a
                                href="/projets/{{ $projet->id }}/edit"
                                class="action-btn edit-btn"
                            >
                                Modifier
                            </a>


                            <a
                                href="/projets/{{ $projet->id }}/historique"
                                class="action-btn history-btn"
                            >
                                Historique
                            </a>


                            <form
                                action="/projets/{{ $projet->id }}"
                                method="POST"
                                onsubmit="return confirm('Voulez-vous vraiment supprimer ce projet ?');"
                            >

                                @csrf

                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="action-btn delete-btn"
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
                    Aucun projet
                </h2>

                <p style="margin-top: 10px;">
                    Vous n'avez pas encore créé de projet.
                </p>

            </div>

        @endif

    </main>

</body>

</html>