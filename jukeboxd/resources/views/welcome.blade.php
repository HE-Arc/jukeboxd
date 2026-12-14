@extends('layouts.app')

@section('title', Auth::check() ? Auth::user()->username : 'Accueil')

@section('content')
@auth
    @php
        $user = Auth::user()->loadCount(['followers', 'following']);
        $activeTab = request('tab', 'profile');
        $favoriteAlbums = $user->albums()->with('artist')->wherePivot('is_favorite', true)->take(4)->get();
        $listenedAlbums = $user->albums()->with('artist')->get();
    @endphp

    <div class="max-w-4xl mx-auto px-4 pt-2 flex justify-center">
        <a href="{{ route('game.show') }}"
           class="inline-flex items-center gap-2 px-5 py-2 rounded-full bg-brand-green text-black text-xs sm:text-sm font-semibold shadow-xs hover:opacity-90 transition-opacity">
            Jouer à l'album du jour
        </a>
    </div>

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
    <div class="text-center py-16">
        <h1 class="text-4xl sm:text-5xl font-extrabold text-ink tracking-tight">
            <span class="text-accent">Jukeboxd</span>
        </h1>

        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="{{ route('login') }}" class="px-6 py-2.5 rounded-full bg-brand-green text-black font-semibold shadow-xs hover:opacity-90 transition-all">
                Se connecter
            </a>
            <a href="{{ route('register') }}" class="px-6 py-2.5 rounded-full bg-surface text-ink font-semibold border border-edge-strong shadow-xs hover:bg-subtle transition-all">
                Créer un compte
            </a>
            <a href="{{ route('game.show') }}" class="px-6 py-2.5 rounded-full bg-surface text-ink font-semibold border border-edge-strong shadow-xs hover:bg-subtle transition-all">
                Album du jour
            </a>
        </div>
    </div>
@endauth
@endsection
