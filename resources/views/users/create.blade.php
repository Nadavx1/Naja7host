<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NJA7Host - Ajouter un utilisateur</title>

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

        .back-btn {
            border: 1px solid #087cff;
            color: #087cff;

            padding: 10px 18px;

            border-radius: 6px;

            text-decoration: none;

            font-size: 14px;

            transition: 0.3s;
        }

        .back-btn:hover {
            background: #087cff;
            color: white;
        }

        /* ================= PAGE ================= */

        .page {
            min-height: calc(100vh - 70px);

            padding: 50px 7%;

            background:
                radial-gradient(
                    circle at 80% 20%,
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

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 40px;
        }

        .blue {
            color: #087cff;
        }

        /* ================= FORM ================= */

        .form-card {
            width: 100%;
            max-width: 700px;

            background:
                linear-gradient(
                    145deg,
                    #07111f,
                    #0a1829
                );

            border: 1px solid #17385d;

            border-radius: 12px;

            padding: 35px;

            box-shadow:
                0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;

            margin-bottom: 9px;

            color: #dce7f5;

            font-size: 14px;

            font-weight: bold;
        }

        .form-group input,
        .form-group select {
            width: 100%;

            padding: 13px 14px;

            background: #071321;

            border: 1px solid #244e75;

            border-radius: 6px;

            color: white;

            font-size: 14px;

            outline: none;

            transition: 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #087cff;

            box-shadow:
                0 0 0 2px rgba(8, 124, 255, 0.12);
        }

        .form-group select {
            cursor: pointer;
        }

        /* ================= BUTTONS ================= */

        .buttons {
            display: flex;

            align-items: center;

            gap: 15px;

            margin-top: 10px;
        }

        .submit-btn {
            border: none;

            background: #ff9500;

            color: white;

            padding: 13px 25px;

            border-radius: 6px;

            font-size: 14px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;
        }

        .submit-btn:hover {
            background: #ffad32;

            transform: translateY(-1px);
        }

        .cancel-btn {
            border: 1px solid #244e75;

            background: #071321;

            color: #bcd0e6;

            padding: 12px 20px;

            border-radius: 6px;

            text-decoration: none;

            font-size: 14px;

            transition: 0.3s;
        }

        .cancel-btn:hover {
            border-color: #087cff;

            color: #087cff;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 800px) {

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

            .form-card {
                padding: 25px;
            }

            .buttons {
                flex-direction: column;
                align-items: stretch;
            }

            .submit-btn,
            .cancel-btn {
                text-align: center;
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

        <a href="/users">
            Utilisateurs
        </a>

    </nav>


    <a href="/users" class="back-btn">
        Retour aux utilisateurs
    </a>

</header>


<!-- ================= PAGE ================= -->

<main class="page">


    <!-- ================= TITLE ================= -->

    <div class="page-header">

        <h1>
            Ajouter un
            <span class="blue">
                utilisateur
            </span>
        </h1>

    </div>


    <!-- ================= FORM ================= -->

    <div class="form-card">

        <form
            action="/users"
            method="POST"
        >

            @csrf


            <!-- NOM -->

            <div class="form-group">

                <label for="name">
                    Nom
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Entrer le nom"
                    required
                >

            </div>


            <!-- EMAIL -->

            <div class="form-group">

                <label for="email">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="exemple@gmail.com"
                    required
                >

            </div>


            <!-- PASSWORD -->

            <div class="form-group">

                <label for="password">
                    Mot de passe
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Entrer le mot de passe"
                    required
                >

            </div>


            <!-- ROLE -->

            <div class="form-group">

                <label for="role">
                    Rôle
                </label>

                <select
                    id="role"
                    name="role"
                    required
                >

                    <option value="admin">
                        Admin
                    </option>

                    <option value="employe">
                        Employé
                    </option>

                    <option value="client">
                        Client
                    </option>

                </select>

            </div>


            <!-- BUTTONS -->

            <div class="buttons">

                <button
                    type="submit"
                    class="submit-btn"
                >
                    Ajouter l'utilisateur →
                </button>


                <a
                    href="/users"
                    class="cancel-btn"
                >
                    Annuler
                </a>

            </div>


        </form>

    </div>


</main>

</body>

</html>
