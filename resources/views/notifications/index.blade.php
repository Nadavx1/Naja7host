<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>NJA7Host - Mes notifications</title>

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
            gap: 30px;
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

        .logout-btn {
            border: 1px solid #ff9500;

            color: #ff9500;

            background: transparent;

            padding: 10px 20px;

            border-radius: 6px;

            cursor: pointer;

            font-size: 14px;

            transition: 0.3s;
        }

        .logout-btn:hover {
            background: #ff9500;
            color: black;
        }


        /* ================= PAGE ================= */

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 50px auto;
        }


        /* ================= TITLE ================= */

        .page-title {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .page-title span {
            color: #087cff;
        }

        .subtitle {
            color: #9fb0c5;
            font-size: 16px;
            margin-bottom: 35px;
        }


        /* ================= NOTIFICATIONS ================= */

        .notifications {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .notification-card {
            background:
                linear-gradient(
                    145deg,
                    #071525,
                    #081a2e
                );

            border: 1px solid #214d76;

            border-radius: 10px;

            padding: 25px;

            transition: 0.3s;
        }

        .notification-card:hover {
            border-color: #087cff;

            box-shadow:
                0 0 25px rgba(0, 110, 255, 0.18);
        }


        /* ================= NON LUE ================= */

        .notification-card.unread {
            border-left: 4px solid #087cff;
        }


        /* ================= LUE ================= */

        .notification-card.read {
            opacity: 0.75;

            border-left: 4px solid #28d17c;
        }


        /* ================= CARD HEADER ================= */

        .card-header {
            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 20px;
        }

        .notification-icon {
            width: 48px;
            height: 48px;

            border-radius: 50%;

            background: #087cff;

            display: flex;

            align-items: center;
            justify-content: center;

            font-size: 22px;
        }


        /* ================= STATUS ================= */

        .status {
            display: inline-block;

            padding: 6px 12px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;
        }

        .status.unread {
            color: #ff9500;

            border: 1px solid #ff9500;

            background: rgba(255, 149, 0, 0.1);
        }

        .status.read {
            color: #28d17c;

            border: 1px solid #28d17c;

            background: rgba(40, 209, 124, 0.1);
        }


        /* ================= MESSAGE ================= */

        .notification-message {
            font-size: 18px;

            font-weight: bold;

            margin-bottom: 20px;
        }


        /* ================= INFORMATIONS ================= */

        .notification-info {
            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 15px;

            margin-bottom: 20px;
        }

        .info-box {
            background: #020817;

            border: 1px solid #17385d;

            border-radius: 6px;

            padding: 14px;
        }

        .info-label {
            display: block;

            color: #7f93aa;

            font-size: 12px;

            margin-bottom: 6px;
        }

        .info-value {
            color: white;

            font-size: 14px;
        }


        /* ================= BUTTON ================= */

        .read-btn {
            background: #087cff;

            color: white;

            border: none;

            padding: 10px 18px;

            border-radius: 6px;

            cursor: pointer;

            font-size: 13px;

            font-weight: bold;

            transition: 0.3s;
        }

        .read-btn:hover {
            background: #0066d6;

            transform: translateY(-1px);
        }


        /* ================= EMPTY ================= */

        .empty {
            text-align: center;

            padding: 70px 20px;

            background: #071525;

            border: 1px solid #214d76;

            border-radius: 10px;

            color: #9fb0c5;
        }

        .empty-icon {
            font-size: 50px;

            margin-bottom: 15px;
        }

        .empty h2 {
            color: white;

            margin-bottom: 10px;
        }


        /* ================= BACK ================= */

        .back {
            display: inline-block;

            margin-top: 30px;

            color: #087cff;

            text-decoration: none;

            font-size: 14px;
        }

        .back:hover {
            color: #4ba3ff;
        }


        /* ================= RESPONSIVE ================= */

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

            .page-title {
                font-size: 32px;
            }

            .notification-info {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>


<body>


<!-- ================= NAVBAR ================= -->

<header>

    <a href="/client/dashboard">

        <img
            src="{{ asset('images/logo.png') }}"
            alt="NJA7Host"
            class="logo"
        >

    </a>


    <!-- Navigation Client -->

    <nav>

        <a href="/client/dashboard">
            Accueil
        </a>

        <a href="/client/dashboard">
            Mes projets
        </a>

        <a href="{{ route('notifications.index') }}">
            Notifications
        </a>

    </nav>


    <form action="/logout" method="POST">

        @csrf

        <button
            type="submit"
            class="logout-btn"
        >
            Se déconnecter
        </button>

    </form>

</header>



<!-- ================= CONTENU ================= -->

<main class="container">


    <h1 class="page-title">
        Mes <span>notifications</span>
    </h1>


    <p class="subtitle">
        Consultez les dernières informations et mises à jour.
    </p>



    <!-- ================= LISTE ================= -->

    <div class="notifications">


        @forelse ($notifications as $notification)


            <div
                class="notification-card
                {{ $notification->lu ? 'read' : 'unread' }}"
            >


                <!-- HEADER -->

                <div class="card-header">


                    <div class="notification-icon">
                        🔔
                    </div>


                    @if ($notification->lu)

                        <span class="status read">
                            ✓ Lue
                        </span>

                    @else

                        <span class="status unread">
                            ● Non lue
                        </span>

                    @endif


                </div>



                <!-- MESSAGE -->

                <div class="notification-message">

                    {{ $notification->message }}

                </div>



                <!-- INFORMATIONS -->

                <div class="notification-info">


                    <!-- DESTINATAIRE -->

                    <div class="info-box">

                        <span class="info-label">
                            Destinataire
                        </span>


                        <span class="info-value">

                            {{ auth()->user()->name }}

                        </span>

                    </div>



                    <!-- DATE -->

                    <div class="info-box">

                        <span class="info-label">
                            Date d'envoi
                        </span>


                        <span class="info-value">

                            {{ $notification->dateEnvoi }}

                        </span>

                    </div>


                </div>



                <!-- MARQUER COMME LUE -->

                @if (!$notification->lu)


                    <form
                        action="/notifications/{{ $notification->id }}/lue"
                        method="POST"
                    >

                        @csrf


                        <button
                            type="submit"
                            class="read-btn"
                        >
                            ✓ Marquer comme lue
                        </button>

                    </form>


                @endif


            </div>


        @empty


         

            <div class="empty">

                <div class="empty-icon">
                    🔔
                </div>


                <h2>
                    Aucune notification
                </h2>


                <p>
                    Vous n'avez aucune notification pour le moment.
                </p>

            </div>


        @endforelse


    </div>



    

    <a
        href="/client/dashboard"
        class="back"
    >
        ← Retour au dashboard
    </a>


</main>


</body>

</html>
