<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NJA7Host - Ajouter un hébergement</title>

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
            max-width: 750px;

            margin: 50px auto;
        }

        .page-title {
            font-size: 42px;
            margin-bottom: 35px;
        }

        .page-title span {
            color: #087cff;
        }

        /* ================= FORM CARD ================= */

        .form-card {
            background: linear-gradient(
                145deg,
                #071525,
                #081a2e
            );

            border: 1px solid #214d76;

            border-radius: 10px;

            padding: 35px;

            box-shadow:
                0 0 25px rgba(0, 80, 255, 0.12);
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;

            margin-bottom: 8px;

            font-size: 15px;

            font-weight: bold;
        }

        input,
        select {
            width: 100%;

            padding: 13px 15px;

            background: #020817;

            color: white;

            border: 1px solid #214d76;

            border-radius: 6px;

            font-size: 14px;

            outline: none;

            transition: 0.3s;
        }

        input:focus,
        select:focus {
            border-color: #087cff;

            box-shadow:
                0 0 10px rgba(8, 124, 255, 0.15);
        }

        /* ================= BUTTONS ================= */

        .buttons {
            display: flex;

            gap: 12px;

            margin-top: 30px;
        }

        .submit-btn {
            background: #ff9500;

            color: white;

            border: none;

            padding: 13px 25px;

            border-radius: 6px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;
        }

        .submit-btn:hover {
            background: #ffad32;
        }

        .back-btn {
            border: 1px solid #087cff;

            color: #087cff;

            background: transparent;

            padding: 12px 22px;

            border-radius: 6px;

            text-decoration: none;

            transition: 0.3s;
        }

        .back-btn:hover {
            background: #087cff;

            color: white;
        }

        /* ================= ERRORS ================= */

        .error-box {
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

            .page-title {
                font-size: 34px;
            }

            .form-card {
                padding: 25px;
            }

            .buttons {
                flex-direction: column;
            }

            .submit-btn,
            .back-btn {
                text-align: center;
                width: 100%;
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

        <h1 class="page-title">
            Ajouter un <span>hébergement</span>
        </h1>


        <!-- ================= ERREURS ================= -->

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


        <!-- ================= FORMULAIRE ================= -->

        <div class="form-card">

            <form
                action="{{ route('hebergements.store') }}"
                method="POST"
            >

                @csrf


                <!-- TYPE -->

                <div class="form-group">

                    <label for="type">
                        Type d'hébergement
                    </label>

                    <input
                        type="text"
                        id="type"
                        name="type"
                        value="{{ old('type') }}"
                        required
                    >

                </div>


                <!-- RAM -->

                <div class="form-group">

                    <label for="RAM">
                        RAM (Go)
                    </label>

                    <input
                        type="number"
                        id="RAM"
                        name="RAM"
                        value="{{ old('RAM') }}"
                        min="1"
                        required
                    >

                </div>


                <!-- CPU -->

                <div class="form-group">

                    <label for="CPU">
                        CPU
                    </label>

                    <input
                        type="number"
                        id="CPU"
                        name="CPU"
                        value="{{ old('CPU') }}"
                        min="1"
                        required
                    >

                </div>


                <!-- STOCKAGE -->

                <div class="form-group">

                    <label for="stockage">
                        Stockage (Go)
                    </label>

                    <input
                        type="number"
                        id="stockage"
                        name="stockage"
                        value="{{ old('stockage') }}"
                        min="1"
                        required
                    >

                </div>


                <!-- STATUT -->

                <div class="form-group">

                    <label for="statut">
                        Statut
                    </label>

                    <select
                        name="statut"
                        id="statut"
                        required
                    >

                        <option value="actif">
                            Actif
                        </option>

                        <option value="suspendu">
                            Suspendu
                        </option>

                    </select>

                </div>


                <!-- BUTTONS -->

                <div class="buttons">

                    <button
                        type="submit"
                        class="submit-btn"
                    >
                        Ajouter
                    </button>


                    <a
                        href="{{ route('hebergements.index') }}"
                        class="back-btn"
                    >
                        Annuler
                    </a>

                </div>

            </form>

        </div>

    </main>

</body>

</html>
