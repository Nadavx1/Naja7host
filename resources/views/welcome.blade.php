<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NJA7Host - Accueil</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background: #020817;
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
            position: relative;
            z-index: 10;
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

        /* ================= HERO ================= */

        .hero {
            min-height: calc(100vh - 70px);
            display: flex;
            align-items: center;
            padding: 50px 7%;
            position: relative;
            overflow: hidden;

            background:
                radial-gradient(
                    circle at 75% 50%,
                    rgba(0, 80, 255, 0.25),
                    transparent 35%
                ),

                linear-gradient(
                    110deg,
                    #02050d,
                    #020817 60%,
                    #03143a
                );
        }

        .hero-content {
            width: 50%;
            z-index: 2;
        }

        .welcome {
            color: #087cff;
            font-size: 14px;
            letter-spacing: 2px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 70px;
            line-height: 0.95;
            margin-bottom: 25px;
        }

        h1 span {
            color: #087cff;
        }

        .description {
            color: #b8c2d1;
            font-size: 16px;
            line-height: 1.6;
            max-width: 500px;
            margin-bottom: 30px;
        }

        .start-btn {
            display: inline-block;
            background: #ff9500;
            color: white;
            padding: 15px 25px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .start-btn:hover {
            background: #ffad32;
        }

        .server-area {
            position: absolute;
            right: 8%;
            bottom: 0;
            width: 45%;
            height: 90%;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1;
        }

        .server {
            width: 370px;
            height: 590px;

            background:
                linear-gradient(
                    90deg,
                    #07111f,
                    #102c4e,
                    #050b15
                );

            border: 2px solid #2767a8;
            border-radius: 8px;

            box-shadow:
                0 0 30px rgba(0, 110, 255, 0.4),
                0 0 100px rgba(0, 70, 255, 0.2);

            transform:
                perspective(800px)
                rotateY(-8deg);

            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .server::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 8px;

            background:
                radial-gradient(
                    circle at center,
                    rgba(0, 110, 255, 0.15),
                    transparent 55%
                );

            pointer-events: none;
        }

        .server-logo {
            width: 280px;
            height: auto;
            object-fit: contain;
            position: relative;
            z-index: 2;

            filter:
                drop-shadow(
                    0 0 15px
                    rgba(0, 110, 255, 0.5)
                );
        }

        /* ================= SECTIONS ================= */

        .section {
            padding: 90px 7%;
            background: #020817;
            text-align: center;
        }

        .section-title {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .section-title span {
            color: #087cff;
        }

        .section-description {
            color: #b8c2d1;
            max-width: 700px;
            margin: 0 auto 45px;
            line-height: 1.7;
        }

        /* ================= SERVICES ================= */

        .services-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            max-width: 1100px;
            margin: auto;
        }

        .service-card {
            background: #071426;
            border: 1px solid #17466f;
            border-radius: 10px;
            padding: 35px 25px;
            transition: 0.3s;
        }

        .service-card:hover {
            transform: translateY(-5px);
            border-color: #087cff;
        }

        .service-icon {
            font-size: 35px;
            margin-bottom: 20px;
        }

        .service-card h3 {
            color: #087cff;
            margin-bottom: 15px;
        }

        .service-card p {
            color: #b8c2d1;
            line-height: 1.6;
        }

        /* ================= A PROPOS ================= */

        .about-content {
            max-width: 850px;
            margin: auto;
            background: #071426;
            border: 1px solid #17466f;
            border-radius: 10px;
            padding: 40px;
        }

        .about-content p {
            color: #b8c2d1;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        /* ================= TARIFS ================= */

        .pricing-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            max-width: 1000px;
            margin: auto;
        }

        .price-card {
            background: #071426;
            border: 1px solid #17466f;
            border-radius: 10px;
            padding: 35px 25px;
        }

        .price-card h3 {
            color: #087cff;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .price {
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .price-card p {
            color: #b8c2d1;
            line-height: 1.7;
        }

        /* ================= CONTACT ================= */

        .contact-container {
            max-width: 800px;
            margin: auto;
            background: #071426;
            border: 1px solid #17466f;
            border-radius: 10px;
            padding: 40px;
        }

        .contact-item {
            margin: 18px 0;
            color: #b8c2d1;
        }

        .contact-item strong {
            color: white;
        }

        /* ================= FOOTER ================= */

        footer {
            text-align: center;
            padding: 25px;
            background: #02050d;
            border-top: 1px solid #10213d;
            color: #8d9bad;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 900px) {

            nav {
                display: none;
            }

            .hero-content {
                width: 100%;
            }

            h1 {
                font-size: 50px;
            }

            .server-area {
                opacity: 0.25;
                right: -20%;
            }

            .services-container,
            .pricing-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {

            header {
                padding: 0 20px;
            }

            .logo {
                width: 130px;
            }

            .hero {
                padding: 40px 25px;
            }

            h1 {
                font-size: 42px;
            }

            .description {
                font-size: 14px;
            }

            .server {
                width: 300px;
                height: 480px;
            }

            .server-logo {
                width: 220px;
            }

            .section {
                padding: 70px 25px;
            }
        }

    </style>

</head>


<body>


    <!-- ================= NAVBAR ================= -->

    <header>

        <!-- LOGO -->

        <a href="/">

            <img
                src="{{ asset('images/logo.png') }}"
                alt="NJA7Host"
                class="logo"
            >

        </a>


        <!-- MENU -->

        <nav>

            <a href="/">
                Accueil
            </a>

            <a href="#services">
                Nos Services
            </a>

            <a href="#apropos">
                À propos
            </a>

            <a href="#tarifs">
                Tarifs
            </a>

            <a href="#contact">
                Contact
            </a>

        </nav>


        <!-- LOGIN -->

        <a
            href="/login"
            class="login-btn"
        >
            Se connecter
        </a>

    </header>



    <!-- ================= HERO ================= -->

    <section class="hero" id="accueil">


        <!-- TEXTE -->

        <div class="hero-content">


            <div class="welcome">

                BIENVENUE CHEZ NJA7HOST

            </div>


            <h1>

                HÉBERGEZ.<br>

                GÉREZ.<br>

                <span>
                    RÉALISEZ.
                </span>

            </h1>


            <p class="description">

                NJA7Host est une plateforme complète
                pour gérer vos projets web,
                noms de domaine et hébergements
                en toute simplicité.

            </p>


            <a
                href="/login"
                class="start-btn"
            >

                Commencer maintenant →

            </a>


        </div>



        <!-- ================= SERVEUR + LOGO ================= -->

        <div class="server-area">


            <div class="server">


                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="NJA7Host"
                    class="server-logo"
                >


            </div>


        </div>


    </section>



    <!-- ================= NOS SERVICES ================= -->

    <section class="section" id="services">

        <h2 class="section-title">
            Nos <span>Services</span>
        </h2>

        <p class="section-description">
            NJA7Host propose des solutions adaptées aux besoins
            des clients pour développer et gérer leurs projets numériques.
        </p>


        <div class="services-container">


            <div class="service-card">

                <div class="service-icon">🌐</div>

                <h3>
                    Création de sites web
                </h3>

                <p>
                    Création de sites web modernes, responsifs
                    et adaptés aux besoins de chaque client.
                </p>

            </div>


            <div class="service-card">

                <div class="service-icon">📱</div>

                <h3>
                    Création d'applications
                </h3>

                <p>
                    Développement d'applications web et mobiles
                    selon les besoins et les objectifs du projet.
                </p>

            </div>


            <div class="service-card">

                <div class="service-icon">🖥️</div>

                <h3>
                    Hébergement web
                </h3>

                <p>
                    Des solutions d'hébergement fiables pour assurer
                    la disponibilité et le bon fonctionnement des sites.
                </p>

            </div>


        </div>

    </section>



    <!-- ================= A PROPOS ================= -->

    <section class="section" id="apropos">

        <h2 class="section-title">
            À <span>propos</span>
        </h2>

        <p class="section-description">
            Découvrez NJA7Host et notre objectif.
        </p>


        <div class="about-content">

            <p>
                <strong>NJA7Host</strong> est une plateforme dédiée
                aux services web et à la gestion des projets numériques.
            </p>

            <p>
                Notre plateforme permet de gérer les projets,
                les clients, les noms de domaine et les hébergements
                de manière simple et organisée.
            </p>

            <p>
                Notre objectif est de proposer des solutions adaptées
                aux besoins des clients et d'assurer un suivi efficace
                des différents projets.
            </p>

        </div>

    </section>



    <!-- ================= TARIFS ================= -->

    <section class="section" id="tarifs">

        <h2 class="section-title">
            Nos <span>Tarifs</span>
        </h2>

        <p class="section-description">
            Des solutions adaptées aux différents besoins de nos clients.
        </p>


        <div class="pricing-container">


            <div class="price-card">

                <h3>
                    Site Web
                </h3>

                <div class="price">
                    Sur devis
                </div>

                <p>
                    Création d'un site web adapté à votre activité
                    et à vos besoins.
                </p>

            </div>


            <div class="price-card">

                <h3>
                    Application
                </h3>

                <div class="price">
                    Sur devis
                </div>

                <p>
                    Développement d'une application web ou mobile
                    selon les fonctionnalités demandées.
                </p>

            </div>


            <div class="price-card">

                <h3>
                    Hébergement
                </h3>

                <div class="price">
                    Sur devis
                </div>

                <p>
                    Solution d'hébergement adaptée à votre site
                    et à vos besoins en ligne.
                </p>

            </div>


        </div>

    </section>



    <!-- ================= CONTACT ================= -->

    <section class="section" id="contact">

        <h2 class="section-title">
            <span>Contact</span>
        </h2>

        <p class="section-description">
            Vous avez un projet ou besoin d'un service web ?
            Contactez-nous.
        </p>


        <div class="contact-container">

            <div class="contact-item">
                <strong>Email :</strong>
                contact@naja7host.com
            </div>

            <div class="contact-item">
                <strong>Téléphone :</strong>
                +212 6 XX XX XX XX
            </div>

            <div class="contact-item">
                <strong>Localisation :</strong>
                Maroc
            </div>

            <div class="contact-item">
                <strong>Disponibilité :</strong>
                Lundi - Vendredi
            </div>

        </div>

    </section>



    <!-- ================= FOOTER ================= -->

    <footer>

        © 2026 NJA7Host - Tous droits réservés.

    </footer>


</body>

</html>
