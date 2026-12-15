<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page introuvable - Jukeboxd</title>
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-page text-ink min-h-screen flex items-center justify-center px-4 antialiased">
    <main class="max-w-md w-full text-center">
        <p class="text-6xl sm:text-7xl font-extrabold text-accent tracking-tight">404</p>
        <h1 class="mt-4 text-2xl sm:text-3xl font-bold text-ink">Page introuvable</h1>
        <p class="mt-2 text-sm sm:text-base text-muted">
            L'album ou la page que vous cherchez n'existe pas ou a été déplacé.
        </p>

        <div class="mt-8">
            <a href="{{ url('/') }}"
               class="inline-flex items-center justify-center px-6 py-2.5 rounded-full bg-brand-green text-black font-semibold shadow-xs hover:opacity-90 transition-opacity focus:outline-none focus:ring-2 focus:ring-offset-2">
                Retour à l'accueil
            </a>
        </div>
    </main>
</body>
</html>