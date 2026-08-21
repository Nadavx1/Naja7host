<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Envoyer une notification - NJA7Host</title>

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

        /* ================= HEADER ================= */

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


        /* ================= PAGE ================= */

        .page {
            display: flex;

            min-height: calc(100vh - 70px);
        }


        /* ================= SIDEBAR ================= */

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


        /* ================= CONTENT ================= */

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


        /* ================= FORM CARD ================= */

        .form-card {
            max-width: 750px;

            background: #07111f;

            border: 1px solid #1c4268;

            border-radius: 10px;

            padding: 30px;

            box-shadow:
                0 0 20px rgba(8, 124, 255, 0.08);
        }


        /* ================= FORM ================= */

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;

            color: #dce5f0;

            font-size: 14px;

            font-weight: bold;

            margin-bottom: 10px;
        }

        .form-group select,
        .form-group textarea {
            width: 100%;

            background: #020817;

            color: white;

            border: 1px solid #244e75;

            border-radius: 6px;

            padding: 13px 15px;

            font-size: 14px;

            outline: none;

            transition: 0.3s;
        }

        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #087cff;

            box-shadow:
                0 0 10px rgba(8, 124, 255, 0.20);
        }

        .form-group textarea {
            min-height: 150px;

            resize: vertical;

            font-family: Arial, sans-serif;
        }


        /* ================= BUTTONS ================= */

        .buttons {
            display: flex;

            align-items: center;

            gap: 15px;
        }

        .send-btn {
            background: #ff9500;

            color: white;

            border: none;

            padding: 12px 22px;

            border-radius: 6px;

            font-size: 14px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;
        }

        .send-btn:hover {
            background: #ffad32;

            transform: translateY(-1px);
        }

        .back-btn {
            background: transparent;

            color: #087cff;

            border: 1px solid #087cff;

            text-decoration: none;

            padding: 11px 20px;

            border-radius: 6px;

            font-size: 14px;

            transition: 0.3s;
        }

        .back-btn:hover {
            background: #087cff;

            color: white;
        }


        /* ================= ERROR ================= */

        .error-box {
            background: rgba(220, 38, 38, 0.12);

            border: 1px solid #dc2626;

            color: #ff7777;

            padding: 15px;

            border-radius: 6px;

            margin-bottom: 20px;

            font-size: 14px;
        }


        /* ================= SUCCESS ================= */

        .success-box {
            background: rgba(40, 209, 124, 0.10);

            border: 1px solid #28d17c;

            color: #28d17c;

            padding: 15px;

            border-radius: 6px;

            margin-bottom: 20px;

            font-size: 14px;
        }


        /* ================= RESPONSIVE ================= */

        @media (max-width: 900px) {

            .sidebar {
                display: none;
            }

            .content {
                padding: 25px;
            }

            header {
                padding: 0 20px;
            }

            .welcome {
                display: none;
            }

        }

    </style>

</head>


<body>


    <!-- ================= HEADER ================= -->

    <header>

        <a href="/dashboard">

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



    <!-- ================= PAGE ================= -->

    <div class="page">


        <!-- ================= SIDEBAR ================= -->

        <aside class="sidebar">


            <div class="sidebar-title">

                MENU ADMIN

            </div>


            <div class="menu">


                <a href="/dashboard">

                    📊 Dashboard

                </a>


                <a href="/projets">

                    📁 Projets

                </a>


                <a href="/clients">

                    👥 Clients

                </a>


                <a href="/users">

                    👤 Utilisateurs

                </a>


                <a href="/domaines">

                    🌐 Domaines

                </a>


                <a href="/hebergements">

                    🖥️ Hébergements

                </a>


                <a
                    href="/notifications/create"
                    class="active"
                >

                    🔔 Notifications

                </a>


            </div>

        </aside>



        <!-- ================= CONTENT ================= -->

        <main class="content">


            <h1>

                Envoyer une <span>notification</span>

            </h1>


            <p class="subtitle">

                Envoyez une notification à un utilisateur.

            </p>



            <!-- ================= FORM CARD ================= -->

            <div class="form-card">


                {{-- Messages d'erreur --}}

                @if ($errors->any())

                    <div class="error-box">

                        @foreach ($errors->all() as $error)

                            <div>

                                {{ $error }}

                            </div>

                        @endforeach

                    </div>

                @endif



                {{-- Message de succès --}}

                @if (session('success'))

                    <div class="success-box">

                        {{ session('success') }}

                    </div>

                @endif



                <!-- ================= FORM ================= -->

                <form
                    action="/notifications"
                    method="POST"
                >

                    @csrf


                    <!-- DESTINATAIRE -->

                    <div class="form-group">

                        <label for="user_id">

                            Destinataire :

                        </label>


                        <select
                            name="user_id"
                            id="user_id"
                            required
                        >

                            <option value="">

                                -- Choisir un utilisateur --

                            </option>


                            @foreach ($users as $user)

                                <option
                                    value="{{ $user->id }}"
                                >

                                    {{ $user->name }}
                                    -
                                    {{ $user->role }}

                                </option>

                            @endforeach


                        </select>

                    </div>



                    <!-- MESSAGE -->

                    <div class="form-group">

                        <label for="message">

                            Message :

                        </label>


                        <textarea
                            name="message"
                            id="message"
                            rows="5"
                            placeholder="Écrivez votre notification ici..."
                            required
                        ></textarea>

                    </div>



                    <!-- BUTTONS -->

                    <div class="buttons">


                        <button
                            type="submit"
                            class="send-btn"
                        >

                            🔔 Envoyer

                        </button>


                        <a
                            href="/notifications"
                            class="back-btn"
                        >

                            ← Retour aux notifications

                        </a>


                    </div>


                </form>


            </div>


        </main>


    </div>


</body>

</html>
