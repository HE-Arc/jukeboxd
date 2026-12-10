@extends('layouts.app')

@section('title', Auth::check() ? Auth::user()->username : 'Accueil')

@section('content')
@auth
    @include('profile._show', [
        'profileUser' => $profileUser,
        'activeTab' => $activeTab,
        'favoriteAlbums' => $favoriteAlbums,
        'listenedAlbums' => $listenedAlbums,
        'isFollowing' => false,
        'profileBaseUrl' => url('/profile'),
    ])
@else
    <!-- Vue invité -->
    <div class="guest-hero">
        <h1 class="guest-title">Jukeboxd</h1>

        <div class="guest-actions">
            <a href="{{ route('login') }}" class="btn btn-primary">
                Se connecter
            </a>
            <a href="{{ route('register') }}" class="btn btn-secondary">
                Créer un compte
            </a>
        </div>
    </div>
@endauth
@endsection
