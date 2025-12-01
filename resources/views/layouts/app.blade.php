<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rotary Club')</title>

    <!-- === STYLES GLOBAUX === -->
    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", sans-serif;
            background: #f5f5f5;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main {
            flex: 1;
        }

        /* === NAVBAR === */
        .navbar {
            background: #0c3c78;
            color: white;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar .logo img {
            height: 45px;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 25px;
        }

        .nav-links li {
            position: relative;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 4px;
        }

        .nav-links a:hover {
            color: #ffd700;
        }

        /* === DROPDOWN === */
        .dropdown:hover .dropdown-menu {
            display: block;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            background: white;
            color: black;
            min-width: 220px;
            top: 35px;
            border-radius: 6px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            z-index: 100;
        }

        .dropdown-menu li {
            border-bottom: 1px solid #ddd;
        }

        .dropdown-menu li:last-child {
            border-bottom: none;
        }

        .dropdown-menu a {
            display: block;
            padding: 10px;
            color: #333;
        }

        .dropdown-menu a:hover {
            background: #0c3c78;
            color: #fff;
        }

        /* === AUTH LINKS === */
        .auth-links a,
        .logout-btn {
            color: white;
            margin-left: 15px;
            font-weight: 600;
        }

        .logout-btn {
            background: none;
            border: none;
            cursor: pointer;
        }

        .auth-links a:hover,
        .logout-btn:hover {
            color: #ffd700;
        }

        /* === MOBILE MENU BUTTON === */
        .menu-btn {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 28px;
            cursor: pointer;
        }

        /* === FOOTER === */
        footer {
            background: #0c3c78;
            color: white;
            text-align: center;
            padding: 15px 0;
            margin-top: auto;
        }

        /* === RESPONSIVE === */
        @media (max-width: 900px) {
            .nav-links {
                display: none;
                position: absolute;
                top: 70px;
                left: 0;
                width: 100%;
                background: #0c3c78;
                flex-direction: column;
                padding: 20px 0;
                gap: 15px;
            }

            .nav-links a {
                text-align: center;
                display: block;
            }

            .menu-btn {
                display: block;
            }

            .auth-links {
                display: none;
            }
        }
    </style>

    <!-- === JS === -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const menuBtn = document.querySelector(".menu-btn");
            const navLinks = document.querySelector(".nav-links");

            menuBtn.addEventListener("click", () => {
                navLinks.style.display =
                    navLinks.style.display === "flex" ? "none" : "flex";
            });
        });
    </script>

</head>

<body>

    <!-- ======================= NAVBAR ======================= -->
    <header>
        <nav class="navbar">

            <!-- LOGO -->
            <div class="logo">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('uploads/logo.png') }}" alt="Rotary Logo">
                </a>
            </div>

            <!-- MENU -->
            <ul class="nav-links">

                <li><a href="{{ route('home') }}">Accueil</a></li>

                <!-- ROTARACT -->
                <li class="dropdown">
                    <a href="#">Le Rotaract ▾</a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('rotaract.index') }}">Le Rotaract</a></li>
                        <li><a href="{{ route('rotaract.link') }}">Lien avec le Rotary</a></li>
                        <li><a href="{{ route('rotaract.join') }}">Comment devenir Rotaractien</a></li>
                    </ul>
                </li>

                <!-- NOTRE CLUB -->
                <li class="dropdown">
                    <a href="#">Notre Club ▾</a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('club.rivedroite') }}">Rive Droite</a></li>
                        <li><a href="{{ route('club.partners') }}">Partenaires</a></li>
                        <li><a href="{{ route('club.members') }}">Membres du club</a></li>
                        <li><a href="{{ route('club.values') }}">Mission & valeurs</a></li>
                        <li><a href="{{ route('club.team') }}">L’équipe</a></li>
                    </ul>
                </li>

                <li><a href="{{ route('actions.index') }}">Actions</a></li>
                <li><a href="{{ route('blog.index') }}">Blog / Actualités</a></li>
                <li><a href="{{ route('contact.index') }}">Contact</a></li>

            </ul>

            <!-- AUTH -->
            <div class="auth-links">
                @auth
                    <a href="{{ route('admin.dashboard') }}">Administration</a>

                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button class="logout-btn" type="submit">Déconnexion</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Connexion</a>
                @endauth
            </div>

            <button class="menu-btn">☰</button>

        </nav>
    </header>

    <!-- ======================= CONTENT ======================= -->
    <main>
        @yield('content')
    </main>

    <!-- ======================= FOOTER ======================= -->
    <footer>
        <p>&copy; {{ date('Y') }} Rotary Club • Tous droits réservés</p>
    </footer>

</body>

</html>
