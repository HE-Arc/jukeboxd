@extends('layouts.app')

@section('title', Auth::check() ? Auth::user()->username : 'Accueil')

@section('content')
@auth
    <div class="max-w-4xl mx-auto px-4 py-6">
        
        @php
            $user = Auth::user();
            $activeTab = request('tab', 'profile');
            $listenedAlbums = $user->albums()->with('artist')->get();
        @endphp

        <div class="flex flex-col items-center">
            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full overflow-hidden flex items-center justify-center text-black font-bold text-2xl shadow-xs">
                @if ($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->username }}" class="w-full h-full object-cover">
                @else
                    <span class="w-full h-full bg-brand-green flex items-center justify-center">{{ $user->initials }}</span>
                @endif
            </div>

            <h1 class="mt-3 text-lg sm:text-xl font-bold text-ink tracking-tight">
                {{ $user->username }}
            </h1>

            @if (!empty($user->bio))
                <p class="mt-1.5 max-w-md text-center text-sm text-muted leading-relaxed">
                    {{ $user->bio }}
                </p>
            @endif

            <a href="{{ route('profile.edit') }}"
               class="mt-3 inline-flex items-center gap-1.5 text-xs font-medium text-muted hover:text-ink bg-surface hover:bg-subtle border border-edge-strong px-3.5 py-1.5 rounded-full transition-colors">
                Modifier le profil
            </a>
        </div>

        <nav aria-label="Sections du profil" class="mt-8 border-b border-edge">
            <div class="flex justify-center gap-12 sm:gap-16">
                <a href="{{ url('/profile') }}"
                   @if($activeTab !== 'albums') aria-current="page" @endif
                   class="pb-2 text-sm sm:text-base font-bold {{ $activeTab !== 'albums' ? 'text-ink border-b-2 border-accent' : 'text-muted hover:text-ink' }} cursor-pointer">
                    Profil
                </a>
                <a href="{{ url('/profile?tab=albums') }}"
                   @if($activeTab === 'albums') aria-current="page" @endif
                   class="pb-2 text-sm sm:text-base font-bold {{ $activeTab === 'albums' ? 'text-ink border-b-2 border-accent' : 'text-muted hover:text-ink' }} cursor-pointer">
                    Albums
                </a>
            </div>
        </nav>

        @if ($activeTab !== 'albums')
            <div id="profile-favorites-section" class="mt-8">
                <h2 class="text-2xl sm:text-3xl font-light text-ink mb-6 tracking-wide">
                    Albums favoris
                </h2>

                @php
                    $favoriteAlbums = $user->albums()->with('artist')->wherePivot('is_favorite', true)->take(4)->get();
                @endphp

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6">
                    @foreach ($favoriteAlbums as $album)
                        <div class="flex flex-col">
                            <a href="{{ route('albums.show', $album->spotify_album_id) }}" class="block w-full aspect-square bg-subtle rounded-md overflow-hidden shadow-xs relative">
                                <img src="{{ $album->cover_url }}" 
                                     alt="{{ $album->title }}" 
                                     title="{{ $album->title }} - {{ $album->artist?->name }}"
                                     class="w-full h-full object-cover">
                            </a>
                            <div class="mt-2 flex items-start justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <a href="{{ route('albums.show', $album->spotify_album_id) }}" class="block text-xs sm:text-sm font-semibold text-ink hover:underline truncate" title="{{ $album->title }}">
                                        {{ $album->title }}
                                    </a>
                                    <p class="text-[11px] sm:text-xs text-muted truncate mt-0.5" title="{{ $album->artist?->name }}">
                                        {{ $album->artist?->name }}
                                    </p>
                                </div>
                                <button type="button" 
                                        title="Retirer des favoris"
                                        aria-label="Retirer {{ $album->title }} des favoris"
                                        aria-pressed="true"
                                        data-album-id="{{ $album->spotify_album_id }}"
                                        data-favorite="true"
                                        class="favorite-btn p-1.5 rounded-full text-accent bg-accent-soft hover:text-ink hover:bg-subtle transition-all shrink-0 cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="w-5 h-5 pointer-events-none" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9.653 16.915l-.005-.003-.019-.01a20.759 20.759 0 01-1.162-.682 22.045 22.045 0 01-2.582-1.9C4.045 12.733 2 10.352 2 7.5a4.5 4.5 0 018-2.828A4.5 4.5 0 0118 7.5c0 2.852-2.044 5.233-3.885 6.82a22.049 22.049 0 01-3.744 2.582l-.019.01-.005.003h-.002a.739.739 0 01-.69.001l-.002-.001z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                    @for ($i = count($favoriteAlbums); $i < 4; $i++)
                        <button type="button"
                                onclick="document.getElementById('search-input')?.focus()"
                                title="Rechercher un album à ajouter en favori"
                                class="aspect-square bg-subtle hover:bg-elevated rounded-md overflow-hidden shadow-xs flex items-center justify-center text-faint transition-colors cursor-pointer">
                            <span class="text-2xl text-faint">+</span>
                        </button>
                    @endfor
                </div>
            </div>
        @endif

        <div id="profile-listened-section" class="mt-10">
            <h2 class="text-2xl sm:text-3xl font-light text-ink mb-6 tracking-wide">
                {{ $activeTab === 'albums' ? 'Tous les albums écoutés' : 'Albums récents' }}
            </h2>

            @php
                $displayedAlbums = $activeTab === 'albums' ? $listenedAlbums : $listenedAlbums->take(4);
            @endphp

            @if ($displayedAlbums->isNotEmpty())
                <div class="grid {{ $activeTab === 'albums' ? 'grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3.5' : 'grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6' }}">
                    @foreach ($displayedAlbums as $album)
                        @php
                            $currentRating = (float) ($album->pivot->rating ?? 0);
                            $isFavorite = (bool) ($album->pivot->is_favorite ?? false);
                            $isCompact = $activeTab === 'albums';
                        @endphp
                        <div class="flex flex-col">
                            <a href="{{ route('albums.show', $album->spotify_album_id) }}" class="block w-full aspect-square bg-subtle rounded-md overflow-hidden shadow-xs relative">
                                @if (!empty($album->cover_url))
                                    <img src="{{ $album->cover_url }}" 
                                         alt="{{ $album->title }}" 
                                         title="{{ $album->title }} - {{ $album->artist?->name }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-subtle text-faint text-xs">
                                        Pas de pochette
                                    </div>
                                @endif
                            </a>

                            <div class="{{ $isCompact ? 'mt-1.5 gap-1' : 'mt-2 gap-2' }} flex items-start justify-between">
                                <div class="min-w-0 flex-1">
                                    <a href="{{ route('albums.show', $album->spotify_album_id) }}" class="block {{ $isCompact ? 'text-[11px]' : 'text-xs sm:text-sm' }} font-semibold text-ink hover:underline truncate" title="{{ $album->title }}">
                                        {{ $album->title }}
                                    </a>
                                    <p class="{{ $isCompact ? 'text-[10px]' : 'text-[11px] sm:text-xs' }} text-muted truncate mt-0.5" title="{{ $album->artist?->name }}">
                                        {{ $album->artist?->name }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-0.5 shrink-0">
                                    <button type="button" 
                                            title="{{ $isFavorite ? 'Retirer des favoris' : 'Ajouter aux favoris' }}"
                                            aria-label="{{ $isFavorite ? 'Retirer ' . $album->title . ' des favoris' : 'Ajouter ' . $album->title . ' aux favoris' }}"
                                            aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
                                            data-album-id="{{ $album->spotify_album_id }}"
                                            data-favorite="{{ $isFavorite ? 'true' : 'false' }}"
                                            class="favorite-btn {{ $isCompact ? 'p-0.5' : 'p-1.5' }} rounded-full {{ $isFavorite ? 'text-accent bg-accent-soft' : 'text-faint' }} hover:text-ink hover:bg-subtle transition-all cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="{{ $isCompact ? 'w-3.5 h-3.5' : 'w-5 h-5' }} pointer-events-none" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.653 16.915l-.005-.003-.019-.01a20.759 20.759 0 01-1.162-.682 22.045 22.045 0 01-2.582-1.9C4.045 12.733 2 10.352 2 7.5a4.5 4.5 0 018-2.828A4.5 4.5 0 0118 7.5c0 2.852-2.044 5.233-3.885 6.82a22.049 22.049 0 01-3.744 2.582l-.019.01-.005.003h-.002a.739.739 0 01-.69.001l-.002-.001z" />
                                        </svg>
                                    </button>

                                    <button type="button" 
                                            title="Retirer des albums écoutés"
                                            aria-label="Retirer {{ $album->title }} des albums écoutés"
                                            aria-pressed="true"
                                            data-album-id="{{ $album->spotify_album_id }}"
                                            data-listened="true"
                                            class="listened-btn {{ $isCompact ? 'p-0.5' : 'p-1.5' }} rounded-full text-accent bg-accent-soft hover:text-ink hover:bg-subtle transition-all cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="{{ $isCompact ? 'w-3.5 h-3.5' : 'w-5 h-5' }} pointer-events-none" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <x-star-rating :rating="$currentRating" :album-id="$album->spotify_album_id" :compact="$isCompact" />
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 bg-surface rounded-xl border border-edge text-muted text-sm">
                    Aucun album écouté pour le moment. Utilisez la barre de recherche pour en ajouter !
                </div>
            @endif
        </div>

    </div>
@else
    <!-- Vue invité -->
    <div class="text-center py-16">
        <h1 class="text-4xl sm:text-5xl font-extrabold text-ink tracking-tight">
            <span class="text-accent">Jukeboxd</span>
        </h1>

        <div class="mt-8 flex justify-center gap-4">
            <a href="{{ route('login') }}" class="px-6 py-2.5 rounded-full bg-brand-green text-black font-semibold shadow-xs hover:opacity-90 transition-all">
                Se connecter
            </a>
            <a href="{{ route('register') }}" class="px-6 py-2.5 rounded-full bg-surface text-ink font-semibold border border-edge-strong shadow-xs hover:bg-subtle transition-all">
                Créer un compte
            </a>
        </div>
    </div>
@endauth
@endsection