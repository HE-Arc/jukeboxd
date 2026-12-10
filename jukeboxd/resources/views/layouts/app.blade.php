<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Jukeboxd') }} - @yield('title', 'Musique & Albums')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logos/icon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logos/icon.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        (() => {
            const stored = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (stored === 'dark' || (!stored && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
</head>
<body>
    <a href="#main-content" class="skip-link">
        Aller au contenu principal
    </a>

    <header class="site-header">
        <div class="header-inner">

            <a href="{{ url('/') }}" class="logo-link">
                <img src="{{ asset('images/logos/logo.png') }}" 
                     alt="Jukeboxd Logo" 
                     class="logo-img logo-light"
                     onerror="this.onerror=null; this.src='https://dummyimage.com/180x40/39C142/ffffff&text=Jukeboxd';">
                <img src="{{ asset('images/logos/logo-white.png') }}" 
                     alt="Jukeboxd Logo" 
                     class="logo-img logo-dark"
                     onerror="this.onerror=null; this.src='https://dummyimage.com/180x40/1E1E1E/ffffff&text=Jukeboxd';">
            </a>

            <div class="header-actions">
                <form action="{{ url('/search') }}" method="GET" role="search" class="search-form" id="search-form">
                    <div class="search-input-wrap">
                        <label for="search-input" class="sr-only">Rechercher un album ou un artiste</label>
                        <input type="text" 
                               name="q" 
                               id="search-input"
                               autocomplete="off"
                               aria-expanded="false"
                               aria-controls="search-popover"
                               placeholder="Rechercher un album, artiste..." 
                               value="{{ request('q') }}"
                               class="search-input" />
                        
                        <button type="submit" aria-label="Rechercher" class="search-submit">
                            <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                            </svg>
                        </button>
                    </div>
                    <div id="search-popover" class="search-popover hidden">
                        <div id="search-results" aria-live="polite" class="search-results"></div>
                    </div>
                </form>

                <nav aria-label="Navigation principale" class="main-nav">
                    <button type="button"
                            id="theme-toggle"
                            title="Changer de thème"
                            aria-label="Activer le mode sombre"
                            aria-pressed="false"
                            class="theme-toggle">
                        <!-- Icône Soleil -->
                        <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="icon-sun" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <!-- Icône Lune -->
                        <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="icon-moon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>

                    @auth
                        <div class="nav-user">
                            <a href="{{ url('/profile') }}" class="nav-username">
                                {{ Auth::user()->username }}
                            </a>

                            <form action="{{ route('logout') }}" method="POST" class="inline-form">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-subtle">
                                    Déconnexion
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="nav-link">
                            Connexion
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-dark">
                            Inscription
                        </a>
                    @endauth
                </nav>

            </div>
        </div>
    </header>

    @if (session('success') || session('info') || $errors->any())
        <div class="flash-container">
            @if (session('success'))
                <div role="status" class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('info'))
                <div role="status" class="alert alert-info">
                    {{ session('info') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="alert alert-error">
                    <ul class="alert-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <main id="main-content" tabindex="-1" class="site-main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <p>Jukeboxd</p>
    </footer>

</body>
</html>
