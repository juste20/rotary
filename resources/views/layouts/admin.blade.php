<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Rotary')</title>

    <!-- CSS GLOBAL -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- JS -->
    <script src="{{ asset('js/admin.js') }}" defer></script>

    <!-- STYLES SPÉCIFIQUES AUX VUES -->
    @stack('styles')

    <style>
        /* Dashboard flex */
        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 220px;
            background: #0c3c78;
            color: white;
            padding: 10px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar nav {
            display: flex;
            flex-direction: column;
        }

        .sidebar nav a {
            display: block;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            transition: background 0.2s;
        }

        .sidebar nav a:hover {
            background: #1a5299;
        }

        /* Bouton actif */
        .sidebar nav a.active {
            background: #ffd700;
            color: #0c3c78;
            font-weight: bold;
        }

        /* Déconnexion */
        .logout-btn {
            width: 100%;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            background: #dc3545;
            color: white;
            cursor: pointer;
            transition: background 0.2s;
        }

        .logout-btn:hover {
            background: #c82333;
        }

        /* Contenu principal */
        .content {
            flex: 1;
            background: #f5f5f5;
        }

        .content header {
            background: #f1f1f1;
            padding: 15px;
        }

        .content main {
            padding: 20px;
        }
    </style>
</head>
<body>

<div class="dashboard">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div>
            <h2>Rotary Admin</h2>
            <nav>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Membres</a>
                <a href="{{ route('admin.payments.index') }}" class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">Trésorerie</a>
                <a href="{{ route('admin.protocoles.index') }}" class="{{ request()->routeIs('admin.protocoles.*') ? 'active' : '' }}">Protocole</a>
                {{-- <a href="{{ route('admin.invoices.index') }}" class="{{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}">Factures</a> --}}
                <a href="{{ route('admin.events.index') }}" class="{{ request()->routeIs('admin.events.*') ? 'active' : '' }}">Événements</a>
                {{-- <a href="{{ route('admin.attendances.index') }}" class="{{ request()->routeIs('admin.attendances.*') ? 'active' : '' }}">Présences</a> --}}
                <a href="{{ route('admin.actions.index') }}" class="{{ request()->routeIs('admin.actions.*') ? 'active' : '' }}">Actions</a>
                <a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">Articles</a>
                <a href="{{ route('admin.media.index') }}" class="{{ request()->routeIs('admin.media.*') ? 'active' : '' }}">Médias</a>
                <a href="{{ route('admin.documents.index') }}" class="{{ request()->routeIs('admin.documents.*') ? 'active' : '' }}">Documents</a>
                <a href="{{ route('admin.newsletters.index') }}" class="{{ request()->routeIs('admin.newsletters.*') ? 'active' : '' }}">Newsletters</a>
                <a href="{{ route('admin.partners.index') }}" class="{{ request()->routeIs('admin.partners.*') ? 'active' : '' }}">Partenaires</a>
                <a href="{{ route('admin.axes.index') }}" class="{{ request()->routeIs('admin.axes.*') ? 'active' : '' }}">Axes</a>
            </nav>
        </div>

        <!-- Déconnexion -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Déconnexion</button>
        </form>
    </aside>

    <!-- CONTENU -->
    <section class="content">
        <header>
            <h1>@yield('page-title', 'Tableau de bord')</h1>
        </header>

        <main>
            @yield('content')
        </main>
    </section>
</div>

</body>
</html>
