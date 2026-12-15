@extends('layouts.app')

@section('title', Auth::check() ? Auth::user()->username : 'Accueil')

@section('content')
@auth
    @include('profile._show', [
        'profileUser' => $user,
        'activeTab' => $activeTab,
        'favoriteAlbums' => $favoriteAlbums,
        'listenedAlbums' => $listenedAlbums,
        'isFollowing' => false,
        'profileBaseUrl' => url('/profile'),
    ])
@else
    <!-- Vue invité -->
    <div class="text-center py-16 px-4">
        <h1 class="text-4xl sm:text-5xl font-extrabold text-ink tracking-tight">
            <span class="text-accent">Jukeboxd</span>
        </h1>

        <p class="mt-4 text-lg text-muted max-w-xl mx-auto">
            Enregistrez les albums que vous écoutez, notez-les et découvrez les coups de cœur de vos amis.
        </p>

        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="{{ route('login') }}" class="px-6 py-2.5 rounded-full bg-brand-green text-black font-semibold shadow-xs hover:opacity-90 transition-all">
                Se connecter
            </a>
            <a href="{{ route('register') }}" class="px-6 py-2.5 rounded-full bg-surface text-ink font-semibold border border-edge-strong shadow-xs hover:bg-subtle transition-all">
                Créer un compte
            </a>
        </div>

        <div class="mt-12 grid gap-4 sm:grid-cols-3 max-w-4xl mx-auto text-left">
            <div class="bg-surface border border-edge rounded-xl p-5">
                <h2 class="font-semibold text-ink">Notez vos écoutes</h2>
                <p class="mt-1.5 text-sm text-muted">
                    Ajoutez les albums que vous avez écoutés et attribuez-leur une note.
                </p>
            </div>

            <div class="bg-surface border border-edge rounded-xl p-5">
                <h2 class="font-semibold text-ink">Affichez vos favoris</h2>
                <p class="mt-1.5 text-sm text-muted">
                    Mettez en avant jusqu'à 4 albums incontournables sur votre profil.
                </p>
            </div>

            <div class="bg-surface border border-edge rounded-xl p-5">
                <h2 class="font-semibold text-ink">Suivez vos amis</h2>
                <p class="mt-1.5 text-sm text-muted">
                    Recherchez d'autres membres et parcourez leur collection d'albums.
                </p>
            </div>
        </div>
    </div>
@endauth
@endsection