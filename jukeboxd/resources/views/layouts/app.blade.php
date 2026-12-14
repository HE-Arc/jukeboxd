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
                        <label for="search-input" class="sr-only">Rechercher un album, un artiste ou un membre</label>
                        <input type="text" 
                               name="q" 
                               id="search-input"
                               autocomplete="off"
                               aria-expanded="false"
                               aria-controls="search-popover"
                               placeholder="Rechercher un album, artiste, membre..." 
                               value="{{ request('q') }}"
                               class="search-input" />
                        
                        <button type="submit" aria-label="Rechercher" class="search-submit">
                            <svg aria-hidden="true"><use href="{{ asset('images/icons.svg#search') }}"></use></svg>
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
                        <svg aria-hidden="true" class="icon-sun"><use href="{{ asset('images/icons.svg#sun') }}"></use></svg>
                        <svg aria-hidden="true" class="icon-moon"><use href="{{ asset('images/icons.svg#moon') }}"></use></svg>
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
