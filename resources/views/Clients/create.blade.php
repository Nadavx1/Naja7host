<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ajouter un client - NJA7Host</title>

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

        .back-btn {
            border: 1px solid #ff9500;
            color: #ff9500;

            padding: 10px 20px;

            border-radius: 6px;

            text-decoration: none;

            transition: 0.3s;
        }

        .back-btn:hover {
            background: #ff9500;
            color: black;
        }

        .page {
            min-height: calc(100vh - 70px);

            padding: 60px 7%;

            background:
                radial-gradient(
                    circle at 80% 40%,
                    rgba(0, 80, 255, 0.20),
                    transparent 35%
                ),
                linear-gradient(
                    110deg,
                    #02050d,
                    #020817 60%,
                    #03143a
                );
        }

        .page-title {
            margin-bottom: 35px;
        }

        .page-title h1 {
            font-size: 42px;
            margin-bottom: 10px;
        }

        .page-title span {
            color: #087cff;
        }

        .form-container {
            width: 100%;
            max-width: 875px;

            background: rgba(7, 17, 31, 0.95);

            border: 1px solid #2767a8;

            border-radius: 15px;

            padding: 45px;

            box-shadow:
                0 0 30px rgba(0, 110, 255, 0.12),
                0 0 80px rgba(0, 70, 255, 0.08);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;

            font-size: 16px;

            font-weight: bold;

            margin-bottom: 10px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;

            background: #071525;

            border: 1px solid #2767a8;

            border-radius: 7px;

            color: white;

            padding: 15px 17px;

            font-size: 16px;

            outline: none;

            transition: 0.3s;
        }

        .form-group input {
            height: 55px;
        }

        .form-group textarea {
            min-height: 140px;

            resize: vertical;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #087cff;

            box-shadow:
                0 0 10px rgba(8, 124, 255, 0.25);
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #718096;
        }

        .error {
            color: #ff5c5c;
            font-size: 14px;
            margin-top: 7px;
        }

        .buttons {
            display: flex;

            gap: 18px;

            margin-top: 30px;
        }

        .submit-btn {
            border: none;

            background: #ff9500;

            color: white;

            padding: 15px 30px;

            border-radius: 7px;

            font-size: 16px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;
        }

        .submit-btn:hover {
            background: #ffad32;

            transform: translateY(-2px);
        }

        .cancel-btn {
            display: inline-block;

            border: 1px solid #2767a8;

            background: transparent;

            color: #b8c2d1;

            padding: 14px 28px;

            border-radius: 7px;

            text-decoration: none;

            font-size: 16px;

            transition: 0.3s;
        }

        .cancel-btn:hover {
            border-color: #087cff;

            color: white;

            background: #071525;
        }

        @media (max-width: 900px) {

            nav {
                display: none;
            }

            header {
                padding: 0 20px;
            }

            .page {
                padding: 40px 20px;
            }

            .form-container {
                padding: 30px 25px;
            }

            .page-title h1 {
                font-size: 34px;
            }

            .buttons {
                flex-direction: column;
            }

            .submit-btn,
            .cancel-btn {
                text-align: center;
                width: 100%;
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

            <a href="/domaines">
                Domaines
            </a>

            <a href="/hebergements">
                Hébergements
            </a>

        </nav>

        <a href="/clients" class="back-btn">
            Retour
        </a>

    </header>

    <main class="page">

        <div class="page-title">

            <h1>
                Ajouter un <span>client</span>
            </h1>

        </div>

        <div class="form-container">

            <form action="/clients" method="POST">

                @csrf

                <div class="form-group">

                    <label for="name">
                        Nom du client
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Nom du client"
                        value="{{ old('name') }}"
                        required
                    >

                    @error('name')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="email">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="exemple@gmail.com"
                        value="{{ old('email') }}"
                        required
                    >

                    @error('email')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="telephone">
                        Téléphone
                    </label>

                    <input
                        type="text"
                        id="telephone"
                        name="telephone"
                        placeholder="06 XX XX XX XX"
                        value="{{ old('telephone') }}"
                    >

                </div>

                <div class="form-group">

                    <label for="adresse">
                        Adresse
                    </label>

                    <textarea
                        id="adresse"
                        name="adresse"
                        placeholder="Adresse du client..."
                    >{{ old('adresse') }}</textarea>

                </div>

                <div class="form-group">

                    <label for="password">
                        Mot de passe
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Mot de passe"
                        required
                    >

                    @error('password')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="password_confirmation">
                        Confirmer le mot de passe
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Confirmer le mot de passe"
                        required
                    >

                </div>

                <div class="buttons">

                    <button
                        type="submit"
                        class="submit-btn"
                    >
                        Ajouter le client →
                    </button>

                    <a
                        href="/clients"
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