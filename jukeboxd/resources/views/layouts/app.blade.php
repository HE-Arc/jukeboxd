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
<body class="bg-page text-ink antialiased font-sans min-h-screen flex flex-col transition-colors duration-200">
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:px-4 focus:py-2 focus:rounded-full focus:bg-brand-green focus:text-black focus:font-semibold focus:text-sm focus:shadow-lg">
        Aller au contenu principal
    </a>

    <header class="bg-surface border-b border-edge sticky top-0 z-50 shadow-xs transition-colors duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">

            <a href="{{ url('/') }}" class="flex items-center shrink-0 transition-opacity hover:opacity-90">
                <img src="{{ asset('images/logos/logo.png') }}" 
                     alt="Jukeboxd Logo" 
                     class="h-10 w-auto object-contain block dark:hidden"
                     onerror="this.onerror=null; this.src='https://dummyimage.com/180x40/39C142/ffffff&text=Jukeboxd';">
                <img src="{{ asset('images/logos/logo-white.png') }}" 
                     alt="Jukeboxd Logo" 
                     class="h-10 w-auto object-contain hidden dark:block"
                     onerror="this.onerror=null; this.src='https://dummyimage.com/180x40/1E1E1E/ffffff&text=Jukeboxd';">
            </a>

            <div class="flex items-center gap-4 sm:gap-6">
                <form action="{{ url('/search') }}" method="GET" role="search" class="relative" id="search-form">
                    <div class="relative flex items-center">
                        <label for="search-input" class="sr-only">Rechercher un album ou un artiste</label>
                        <input type="text"
                               name="q"
                               id="search-input"
                               autocomplete="off"
                               aria-expanded="false"
                               aria-controls="search-popover"
                               placeholder="Rechercher un album ou un artiste"
                               value="{{ request('q') }}"
                               class="w-48 sm:w-72 md:w-80 h-10 pl-4 pr-10 rounded-full bg-brand-green text-black placeholder-neutral-900 text-sm font-medium border border-neutral-900 focus:outline-hidden focus:ring-2 focus:ring-neutral-900 transition-all" />

                        <button type="submit" aria-label="Rechercher" class="absolute right-3 text-neutral-900 hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                            </svg>
                        </button>
                    </div>
                    <div id="search-popover" class="hidden absolute top-full left-0 right-0 mt-2 bg-surface rounded-xl shadow-xl border border-edge overflow-hidden z-50">
                        <div id="search-results" aria-live="polite" class="divide-y divide-edge max-h-72 overflow-y-auto overscroll-contain"></div>
                    </div>
                </form>

                <nav aria-label="Navigation principale" class="flex items-center gap-3">
                    <button type="button"
                            id="theme-toggle"
                            title="Changer de thème"
                            aria-label="Activer le mode sombre"
                            aria-pressed="false"
                            class="p-2 rounded-full text-muted hover:text-ink hover:bg-subtle transition-colors cursor-pointer">
                        <!-- Icône Soleil (affichée en mode sombre) -->
                        <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="w-5 h-5 hidden dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <!-- Icône Lune (affichée en mode clair) -->
                        <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="w-5 h-5 block dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>

                    @auth
                        <div class="flex items-center gap-3">
                            <a href="{{ url('/profile') }}" class="text-sm font-semibold text-ink hover:text-accent transition-colors">
                                {{ Auth::user()->username }}
                            </a>

                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-xs bg-subtle hover:bg-elevated text-muted hover:text-ink font-medium px-3 py-1.5 rounded-full transition-colors cursor-pointer">
                                    Déconnexion
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-muted hover:text-accent transition-colors">
                            Connexion
                        </a>
                        <a href="{{ route('register') }}" class="text-sm font-semibold bg-ink hover:opacity-90 text-page px-3.5 py-1.5 rounded-full transition-colors">
                            Inscription
                        </a>
                    @endauth
                </nav>

            </div>
        </div>
    </header>

    @if (session('success') || session('info') || $errors->any())
        <div class="max-w-5xl mx-auto w-full px-4 pt-4">
            @if (session('success'))
                <div role="status" class="bg-emerald-50 dark:bg-emerald-950/70 border border-emerald-300 dark:border-emerald-800 text-emerald-900 dark:text-emerald-200 px-4 py-3 rounded-lg text-sm mb-3">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('info'))
                <div role="status" class="bg-blue-50 dark:bg-blue-950/70 border border-blue-300 dark:border-blue-800 text-blue-900 dark:text-blue-200 px-4 py-3 rounded-lg text-sm mb-3">
                    {{ session('info') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="bg-rose-50 dark:bg-rose-950/70 border border-rose-300 dark:border-rose-800 text-rose-900 dark:text-rose-200 px-4 py-3 rounded-lg text-sm mb-3">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <main id="main-content" tabindex="-1" class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 focus:outline-hidden">
        @yield('content')
    </main>

    <footer class="bg-surface border-t border-edge py-6 text-center text-xs text-faint transition-colors duration-200">
        <p>Jukeboxd</p>
    </footer>

</body>
</html>



                <form action="{{ url('/search') }}" method="GET" role="search" class="relative" id="search-form">
                    <div class="relative flex items-center">
                        <label for="search-input" class="sr-only">Rechercher un album ou un artiste</label>
                        <input type="text"
                               name="q"
                               id="search-input"
                               autocomplete="off"
                               aria-expanded="false"
                               aria-controls="search-popover"
                               placeholder="Rechercher un album ou un artiste"
                               value="{{ request('q') }}"
                        <button type="submit" aria-label="Rechercher"></button>
                    </div>
                    <div id="search-popover"
                        <div id="search-results" aria-live="polite"></div>
                    </div>
                </form>