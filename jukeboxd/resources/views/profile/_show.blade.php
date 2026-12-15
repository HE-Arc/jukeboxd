@php
    $isOwnProfile = Auth::check() && Auth::id() === $profileUser->id;
    $followersCount = $profileUser->followers_count ?? $profileUser->followers()->count();
    $followingCount = $profileUser->following_count ?? $profileUser->following()->count();
@endphp

<div class="max-w-4xl mx-auto px-4 py-6">
    <div class="flex flex-col items-center">
        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full overflow-hidden flex items-center justify-center text-black font-bold text-2xl shadow-xs">
            @if ($profileUser->avatar_url)
                <img src="{{ $profileUser->avatar_url }}" alt="{{ $profileUser->username }}" class="w-full h-full object-cover">
            @else
                <span class="w-full h-full bg-brand-green flex items-center justify-center">{{ $profileUser->initials }}</span>
            @endif
        </div>

        <h1 class="mt-3 text-lg sm:text-xl font-bold text-ink tracking-tight">
            {{ $profileUser->username }}
        </h1>

        @if (!empty($profileUser->bio))
            <p class="mt-1.5 max-w-md text-center text-sm text-muted leading-relaxed">
                {{ $profileUser->bio }}
            </p>
        @endif

        <div class="mt-3 flex items-center gap-4 text-xs sm:text-sm text-muted">
            @if (Route::has('users.followers'))
                <a href="{{ route('users.followers', $profileUser) }}" class="hover:text-ink transition-colors">
                    <span class="font-semibold text-ink" data-followers-count="{{ $profileUser->username }}">{{ $followersCount }}</span>
                    {{ $followersCount === 1 ? 'abonné' : 'abonnés' }}
                </a>
            @else
                <span>
                    <span class="font-semibold text-ink" data-followers-count="{{ $profileUser->username }}">{{ $followersCount }}</span>
                    {{ $followersCount === 1 ? 'abonné' : 'abonnés' }}
                </span>
            @endif

            <span aria-hidden="true" class="text-faint">&bull;</span>

            <a href="{{ route('users.following', $profileUser) }}" class="hover:text-ink transition-colors">
                <span class="font-semibold text-ink">{{ $followingCount }}</span>
                {{ $followingCount === 1 ? 'abonnement' : 'abonnements' }}
            </a>
        </div>

        @if ($isOwnProfile)
            <a href="{{ route('profile.edit') }}"
               class="mt-3 inline-flex items-center gap-1.5 text-xs font-medium text-muted hover:text-ink bg-surface hover:bg-subtle border border-edge-strong px-3.5 py-1.5 rounded-full transition-colors">
                Modifier le profil
            </a>
        @else
            @auth
                <form action="{{ route('users.follow', $profileUser) }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit"
                            data-username="{{ $profileUser->username }}"
                            data-following="{{ $isFollowing ? 'true' : 'false' }}"
                            aria-pressed="{{ $isFollowing ? 'true' : 'false' }}"
                            class="follow-btn inline-flex items-center gap-1.5 text-xs font-semibold px-4 py-2.5 sm:py-1.5 rounded-full transition-colors cursor-pointer {{ $isFollowing ? 'bg-surface hover:bg-subtle text-ink border border-edge-strong' : 'bg-brand-green hover:opacity-90 text-black' }}">
                        {{ $isFollowing ? 'Abonné' : 'Suivre' }}
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold px-4 py-1.5 rounded-full bg-brand-green hover:opacity-90 text-black transition-opacity">
                    Suivre
                </a>
            @endauth
        @endif
    </div>

    <nav aria-label="Sections du profil" class="mt-8 border-b border-edge">
        <div class="flex justify-center gap-12 sm:gap-16">
            <a href="{{ $profileBaseUrl }}"
               @if($activeTab !== 'albums') aria-current="page" @endif
               class="pb-2 text-sm sm:text-base font-bold {{ $activeTab !== 'albums' ? 'text-ink border-b-2 border-accent' : 'text-muted hover:text-ink' }} cursor-pointer">
                Profil
            </a>
            <a href="{{ $profileBaseUrl . '?tab=albums' }}"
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

            @if ($favoriteAlbums->isNotEmpty() || $isOwnProfile)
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
                                @if ($isOwnProfile)
                                    <button type="button"
                                            title="Retirer des favoris"
                                            aria-label="Retirer {{ $album->title }} des favoris"
                                            aria-pressed="true"
                                            data-album-id="{{ $album->spotify_album_id }}"
                                            data-favorite="true"
                                            class="favorite-btn p-2.5 sm:p-1.5 rounded-full text-accent bg-accent-soft hover:text-ink hover:bg-subtle transition-all shrink-0 cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="w-5 h-5 pointer-events-none" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.653 16.915l-.005-.003-.019-.01a20.759 20.759 0 01-1.162-.682 22.045 22.045 0 01-2.582-1.9C4.045 12.733 2 10.352 2 7.5a4.5 4.5 0 018-2.828A4.5 4.5 0 0118 7.5c0 2.852-2.044 5.233-3.885 6.82a22.049 22.049 0 01-3.744 2.582l-.019.01-.005.003h-.002a.739.739 0 01-.69.001l-.002-.001z" />
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                    @if ($isOwnProfile)
                        @for ($i = count($favoriteAlbums); $i < 4; $i++)
                            <button type="button"
                                    onclick="document.getElementById('search-input')?.focus()"
                                    title="Rechercher un album à ajouter en favori"
                                    class="aspect-square bg-subtle hover:bg-elevated rounded-md overflow-hidden shadow-xs flex items-center justify-center text-faint transition-colors cursor-pointer">
                                <span class="text-2xl text-faint">+</span>
                            </button>
                        @endfor
                    @endif
                </div>
            @else
                <div class="text-center py-10 bg-surface rounded-xl border border-edge text-muted text-sm">
                    Aucun album favori pour le moment.
                </div>
            @endif
        </div>
    @endif

    <div id="profile-listened-section" class="mt-10">
        <h2 class="text-2xl sm:text-3xl font-light text-ink mb-6 tracking-wide">
            @if ($activeTab === 'albums')
                Tous les albums écoutés
                <span class="text-lg sm:text-xl text-muted font-normal">({{ $listenedAlbums->count() }})</span>
            @else
                Albums récents
            @endif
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

                            @if ($isOwnProfile)
                                <div class="flex items-center gap-0.5 shrink-0">
                                    <button type="button"
                                            title="{{ $isFavorite ? 'Retirer des favoris' : 'Ajouter aux favoris' }}"
                                            aria-label="{{ $isFavorite ? 'Retirer ' . $album->title . ' des favoris' : 'Ajouter ' . $album->title . ' aux favoris' }}"
                                            aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
                                            data-album-id="{{ $album->spotify_album_id }}"
                                            data-favorite="{{ $isFavorite ? 'true' : 'false' }}"
                                            class="favorite-btn {{ $isCompact ? 'p-2.5 sm:p-0.5' : 'p-2.5 sm:p-1.5' }} rounded-full {{ $isFavorite ? 'text-accent bg-accent-soft' : 'text-faint' }} hover:text-ink hover:bg-subtle transition-all cursor-pointer">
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
                                            class="listened-btn {{ $isCompact ? 'p-2.5 sm:p-0.5' : 'p-2.5 sm:p-1.5' }} rounded-full text-accent bg-accent-soft hover:text-ink hover:bg-subtle transition-all cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="{{ $isCompact ? 'w-3.5 h-3.5' : 'w-5 h-5' }} pointer-events-none" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </div>
                            @elseif ($isFavorite)
                                <span title="Album favori" aria-label="Album favori" class="p-1 text-accent shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="{{ $isCompact ? 'w-3.5 h-3.5' : 'w-4 h-4' }}" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9.653 16.915l-.005-.003-.019-.01a20.759 20.759 0 01-1.162-.682 22.045 22.045 0 01-2.582-1.9C4.045 12.733 2 10.352 2 7.5a4.5 4.5 0 018-2.828A4.5 4.5 0 0118 7.5c0 2.852-2.044 5.233-3.885 6.82a22.049 22.049 0 01-3.744 2.582l-.019.01-.005.003h-.002a.739.739 0 01-.69.001l-.002-.001z" />
                                    </svg>
                                </span>
                            @endif
                        </div>

                        @if ($isOwnProfile)
                            <x-star-rating :rating="$currentRating" :album-id="$album->spotify_album_id" :compact="$isCompact" />
                        @elseif ($currentRating > 0)
                            <div class="relative inline-block w-fit {{ $isCompact ? 'text-lg mt-1.5' : 'text-2xl mt-2' }} leading-none select-none text-accent font-mono tracking-wider"
                                 aria-label="Note : {{ $currentRating }} sur 5">
                                <span aria-hidden="true">☆☆☆☆☆</span>
                                <span aria-hidden="true" class="absolute top-0 left-0 overflow-hidden pointer-events-none whitespace-nowrap"
                                      style="width: {{ ($currentRating / 5) * 100 }}%">★★★★★</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12 bg-surface rounded-xl border border-edge text-muted text-sm">
                @if ($isOwnProfile)
                    Aucun album écouté pour le moment. Utilisez la barre de recherche pour en ajouter !
                @else
                    Aucun album écouté pour le moment.
                @endif
            </div>
        @endif
    </div>
</div>
