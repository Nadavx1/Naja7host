<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion - NJA7Host</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;

            background:
                radial-gradient(
                    circle at 80% 50%,
                    rgba(0, 80, 255, 0.25),
                    transparent 35%
                ),
                linear-gradient(
                    110deg,
                    #02050d,
                    #020817 60%,
                    #03143a
                );

            color: white;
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

        .back-home {
            color: white;
            text-decoration: none;

            padding: 10px 20px;

            border: 1px solid #087cff;

            border-radius: 6px;

            transition: 0.3s;
        }

        .back-home:hover {
            background: #087cff;
        }


        .login-page {
            min-height: calc(100vh - 70px);

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 40px;
        }

        

        .login-card {
            width: 420px;

            background: rgba(7, 17, 31, 0.95);

            border: 1px solid #1d4f7d;

            border-radius: 12px;

            padding: 40px;

            box-shadow:
                0 0 30px rgba(0, 110, 255, 0.25),
                0 0 80px rgba(0, 70, 255, 0.12);
        }

        .login-card h1 {
            text-align: center;

            font-size: 32px;

            margin-bottom: 10px;
        }

        .login-card h1 span {
            color: #087cff;
        }

        .subtitle {
            text-align: center;

            color: #9aa8bc;

            font-size: 14px;

            margin-bottom: 30px;
        }

      
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;

            margin-bottom: 8px;

            color: #dce5f0;

            font-size: 14px;

            font-weight: bold;
        }

        .form-group input {
            width: 100%;

            padding: 13px 15px;

            background: #0a1829;

            border: 1px solid #244e75;

            border-radius: 6px;

            color: white;

            font-size: 15px;

            outline: none;

            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #087cff;

            box-shadow: 0 0 10px rgba(8, 124, 255, 0.25);
        }

        .form-group input::placeholder {
            color: #68788d;
        }

        

        .login-button {
            width: 100%;

            padding: 14px;

            background: #ff9500;

            color: white;

            border: none;

            border-radius: 6px;

            font-size: 16px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;

            margin-top: 5px;
        }

        .login-button:hover {
            background: #ffad32;

            transform: translateY(-1px);
        }

       

        .error-box {
            background: rgba(220, 38, 38, 0.12);

            border: 1px solid #dc2626;

            color: #ff7777;

            padding: 12px;

            border-radius: 6px;

            margin-bottom: 20px;

            font-size: 14px;
        }

        

        .login-footer {
            text-align: center;

            margin-top: 25px;

            color: #7f8da0;

            font-size: 13px;
        }

        .login-footer span {
            color: #087cff;
        }


        @media (max-width: 600px) {

            header {
                padding: 0 20px;
            }

            .logo {
                width: 140px;
            }

            .back-home {
                padding: 8px 12px;
                font-size: 13px;
            }

            .login-page {
                padding: 20px;
            }

            .login-card {
                width: 100%;
                padding: 30px 25px;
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

        <a href="/" class="back-home">
            ← Accueil
        </a>

    </header>


    <!-- ================= LOGIN ================= -->

    <main class="login-page">

        <div class="login-card">

            <h1>
                Connexion <span>NJA7Host</span>
            </h1>

            <p class="subtitle">
                Connectez-vous à votre espace personnel
            </p>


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


            <!-- FORMULAIRE -->

            <form method="POST" action="{{ url('/login') }}">

                @csrf

                <!-- EMAIL -->

                <div class="form-group">

                    <label for="email">
                        Adresse email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@gmail.com"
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
                        placeholder="••••••••"
                        required
                    >

                </div>


                <!-- BUTTON -->

                <button
                    type="submit"
                    class="login-button"
                >
                    Se connecter →
                </button>

            </form>


            <div class="login-footer">
                NJA7Host — Gérez vos projets en toute simplicité.
            </div>

        </div>

    </main>

</body>

</html>