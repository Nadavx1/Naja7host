<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NJA7Host - Utilisateurs</title>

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
            display: flex;
            align-items: center;
            justify-content: space-between;

            margin-bottom: 35px;
        }

        .page-header h1 {
            font-size: 40px;
        }

        .blue {
            color: #087cff;
        }

        

        .add-btn {
            background: #ff9500;
            color: white;

            padding: 12px 20px;

            border-radius: 6px;

            text-decoration: none;

            font-size: 14px;
            font-weight: bold;

            transition: 0.3s;
        }

        .add-btn:hover {
            background: #ffad32;
            transform: translateY(-1px);
        }

        

        .users-grid {
            display: grid;

            grid-template-columns: repeat(
                auto-fit,
                minmax(280px, 1fr)
            );

            gap: 22px;
        }

        .user-card {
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
                0 15px 40px rgba(0, 0, 0, 0.25);

            transition: 0.3s;
        }

        .user-card:hover {
            border-color: #087cff;

            transform: translateY(-3px);
        }


        .user-icon {
            width: 50px;
            height: 50px;

            border-radius: 50%;

            background: rgba(8, 124, 255, 0.15);

            border: 1px solid #087cff;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #087cff;

            font-size: 20px;
            font-weight: bold;

            margin-bottom: 18px;
        }

       

        .user-card h2 {
            font-size: 22px;

            margin-bottom: 15px;

            color: white;
        }

        .user-info {
            color: #bcd0e6;

            font-size: 14px;

            margin-bottom: 10px;
        }

        .user-info strong {
            color: #dce7f5;
        }

        

        .role {
            display: inline-block;

            margin-top: 8px;

            padding: 6px 12px;

            border-radius: 20px;

            background: rgba(8, 124, 255, 0.12);

            border: 1px solid #087cff;

            color: #087cff;

            font-size: 12px;

            font-weight: bold;

            text-transform: uppercase;
        }

       

        .user-actions {
            display: flex;

            gap: 10px;

            margin-top: 22px;
        }

        

        .edit-btn {
            display: inline-block;

            padding: 9px 15px;

            border: 1px solid #087cff;

            border-radius: 6px;

            color: #087cff;

            background: transparent;

            text-decoration: none;

            font-size: 13px;

            font-weight: bold;

            transition: 0.3s;
        }

        .edit-btn:hover {
            background: #087cff;

            color: white;
        }


        .delete-btn {
            padding: 9px 15px;

            border: 1px solid #ff4d4d;

            border-radius: 6px;

            color: #ff4d4d;

            background: transparent;

            font-size: 13px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;
        }

        .delete-btn:hover {
            background: #ff4d4d;

            color: white;
        }

        .delete-form {
            margin: 0;
        }

        /* ================= EMPTY ================= */

        .empty {
            background: #07111f;

            border: 1px solid #17385d;

            border-radius: 10px;

            padding: 30px;

            color: #bcd0e6;

            text-align: center;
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

            .page-header {
                flex-direction: column;

                align-items: flex-start;

                gap: 20px;
            }

            .page-header h1 {
                font-size: 30px;
            }

            .add-btn {
                width: 100%;

                text-align: center;
            }

            .user-actions {
                flex-direction: column;
            }

            .edit-btn,
            .delete-btn {
                width: 100%;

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


    <a href="/dashboard" class="dashboard-btn">
        Retour au dashboard
    </a>

</header>


<!-- ================= PAGE ================= -->

<main class="page">


    <!-- ================= HEADER ================= -->

    <div class="page-header">

        <h1>

            Liste des

            <span class="blue">
                utilisateurs
            </span>

        </h1>


        <a
            href="/users/create"
            class="add-btn"
        >
            + Ajouter un utilisateur
        </a>

    </div>


    <!-- ================= USERS ================= -->

    @if ($users->count() > 0)

        <div class="users-grid">

            @foreach ($users as $user)

                <div class="user-card">

                    <!-- ICON -->

                    <div class="user-icon">

                        {{ strtoupper(substr($user->name, 0, 1)) }}

                    </div>


                    <!-- NAME -->

                    <h2>

                        {{ $user->name }}

                    </h2>


                    <!-- EMAIL -->

                    <p class="user-info">

                        <strong>
                            Email :
                        </strong>

                        {{ $user->email }}

                    </p>


                    <!-- ROLE -->

                    <p class="user-info">

                        <strong>
                            Rôle :
                        </strong>

                    </p>


                    <span class="role">

                        {{ $user->role }}

                    </span>


                    <!-- ACTIONS -->

                    <div class="user-actions">

                        <!-- MODIFIER -->

                        <a
                            href="/users/{{ $user->id }}/edit"
                            class="edit-btn"
                        >
                            ✏ Modifier
                        </a>


                        <!-- SUPPRIMER -->

                        <form
                            action="/users/{{ $user->id }}"
                            method="POST"
                            class="delete-form"
                            onsubmit="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');"
                        >

                            @csrf

                            @method('DELETE')

                            <button
                                type="submit"
                                class="delete-btn"
                            >
                                🗑 Supprimer
                            </button>

                        </form>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty">

            Aucun utilisateur trouvé.

        </div>

    @endif


</main>


</body>

</html>

