<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NJA7Host - Dashboard Client</title>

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
            transition: 0.3s;
        }

        nav a:hover {
            color: #087cff;
        }

        .logout-btn {
            border: 1px solid #ff9500;
            color: #ff9500;
            background: transparent;
            padding: 11px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .logout-btn:hover {
            background: #ff9500;
            color: black;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 50px auto;
        }

        .page-title {
            font-size: 42px;
            margin-bottom: 15px;
        }

        .page-title span,
        .section-title span {
            color: #087cff;
        }

        .welcome {
            color: #b8c2d1;
            font-size: 17px;
            margin-bottom: 45px;
        }

        .section-title {
            font-size: 28px;
            margin-bottom: 25px;
            margin-top: 45px;
        }

        .projects-grid,
        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 25px;
        }

        .project-card,
        .item-card {
            background: linear-gradient(145deg, #071525, #081a2e);
            border: 1px solid #214d76;
            border-radius: 10px;
            padding: 25px;
        }

        .project-icon,
        .item-icon {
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

        .project-name,
        .item-name {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .project-description {
            color: #b8c2d1;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .project-info,
        .item-info {
            color: #b8c2d1;
            line-height: 2;
            margin-bottom: 15px;
        }

        .project-info strong,
        .item-info strong {
            color: white;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .status.active {
            color: #28d17c;
            border: 1px solid #28d17c;
        }

        .status.pending {
            color: #ff9500;
            border: 1px solid #ff9500;
        }

        .status.refused {
            color: #ff6464;
            border: 1px solid #ff6464;
        }

        .progress-section {
            margin: 20px 0;
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .progress-bar {
            width: 100%;
            height: 9px;
            background: #020817;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #214d76;
        }

        .progress-fill {
            height: 100%;
            background: #087cff;
        }

        .feasibility {
            padding: 12px;
            border-radius: 6px;
            background: #020817;
            border: 1px solid #214d76;
        }

        .validated {
            color: #28d17c;
            font-weight: bold;
        }

        .refused {
            color: #ff6464;
            font-weight: bold;
        }

        .waiting {
            color: #ff9500;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 40px 20px;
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

    {{-- Navigation Client --}}
    <nav>

        <a href="/">
            Accueil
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

    <h1 class="page-title">
        Dashboard <span>Client</span>
    </h1>

    <p class="welcome">
        Bienvenue
        <strong>{{ $client->name }}</strong>
    </p>


    {{-- ==================== PROJETS ==================== --}}

    <h2 class="section-title">
        Mes <span>projets</span>
    </h2>

    @if ($projets->count() > 0)

        <div class="projects-grid">

            @foreach ($projets as $projet)

                <div class="project-card">

                    <div class="project-icon">
                        🚀
                    </div>

                    <div class="project-name">
                        {{ $projet->nom }}
                    </div>

                    <div class="project-description">
                        {{ $projet->description }}
                    </div>

                    <div class="project-info">

                        <strong>Statut :</strong>

                        @if ($projet->statut == 'termine')

                            <span class="status active">
                                ✓ Terminé
                            </span>

                        @elseif ($projet->statut == 'en_cours')

                            <span class="status pending">
                                ⏳ En cours
                            </span>

                        @else

                            <span class="status pending">
                                {{ $projet->statut }}
                            </span>

                        @endif

                    </div>

                    <div class="progress-section">

                        <div class="progress-header">

                            <span>Progression</span>

                            <strong>
                                {{ $projet->progression ?? 0 }}%
                            </strong>

                        </div>

                        <div class="progress-bar">

                            <div
                                class="progress-fill"
                                style="width: {{ min(max($projet->progression ?? 0, 0), 100) }}%;"
                            ></div>

                        </div>

                    </div>

                    <div class="feasibility">

                        <strong>
                            Étude de faisabilité :
                        </strong>

                        <br><br>

                        @if ($projet->etude_statut == 'validee')

                            <span class="validated">
                                ✅ Validée
                            </span>

                        @elseif ($projet->etude_statut == 'refusee')

                            <span class="refused">
                                ❌ Refusée
                            </span>

                        @else

                            <span class="waiting">
                                ⏳ En attente
                            </span>

                        @endif

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty">

            <h2>Aucun projet trouvé</h2>

            <p>
                Vous n'avez aucun projet pour le moment.
            </p>

        </div>

    @endif


    {{-- ==================== DOMAINES ==================== --}}

    <h2 class="section-title">
        Mes <span>domaines</span>
    </h2>

    @if ($domaines->count() > 0)

        <div class="items-grid">

            @foreach ($domaines as $domaine)

                <div class="item-card">

                    <div class="item-icon">
                        🌐
                    </div>

                    <div class="item-name">
                        {{ $domaine->nom }}{{ $domaine->extension }}
                    </div>

                    <div class="item-info">

                        <p>
                            <strong>Nom :</strong>
                            {{ $domaine->nom }}
                        </p>

                        <p>
                            <strong>Extension :</strong>
                            {{ $domaine->extension }}
                        </p>

                        <p>
                            <strong>Date d'expiration :</strong>
                            {{ $domaine->date_expiration }}
                        </p>

                        <p>
                            <strong>Statut :</strong>

                            @if ($domaine->statut == 'actif')

                                <span class="status active">
                                    ✓ Actif
                                </span>

                            @else

                                <span class="status pending">
                                    {{ $domaine->statut }}
                                </span>

                            @endif

                        </p>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty">

            <h2>Aucun domaine</h2>

            <p>
                Vous n'avez aucun domaine pour le moment.
            </p>

        </div>

    @endif


    {{-- ==================== HEBERGEMENTS ==================== --}}

    <h2 class="section-title">
        Mes <span>hébergements</span>
    </h2>

    @if ($hebergements->count() > 0)

        <div class="items-grid">

            @foreach ($hebergements as $hebergement)

                <div class="item-card">

                    <div class="item-icon">
                        🖥️
                    </div>

                    <div class="item-name">
                        {{ $hebergement->nom }}
                    </div>

                    <div class="item-info">

                        <p>
                            <strong>Type :</strong>
                            {{ $hebergement->type ?? 'Non spécifié' }}
                        </p>

                        <p>
                            <strong>Date d'expiration :</strong>
                            {{ $hebergement->date_expiration ?? 'Non spécifiée' }}
                        </p>

                        <p>
                            <strong>Statut :</strong>

                            @if ($hebergement->statut == 'actif')

                                <span class="status active">
                                    ✓ Actif
                                </span>

                            @else

                                <span class="status pending">
                                    {{ $hebergement->statut }}
                                </span>

                            @endif

                        </p>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty">

            <h2>Aucun hébergement</h2>

            <p>
                Vous n'avez aucun hébergement pour le moment.
            </p>

        </div>

    @endif

</main>

</body>

</html>