@php
    $isOwnProfile = Auth::check() && Auth::id() === $profileUser->id;
    $followersCount = $profileUser->followers_count ?? $profileUser->followers()->count();
    $followingCount = $profileUser->following_count ?? $profileUser->following()->count();
@endphp

<div class="profile-container">
    <div class="profile-header">
        <x-avatar :user="$profileUser" />

        <h1 class="profile-username">
            {{ $profileUser->username }}
        </h1>

        @if (!empty($profileUser->bio))
            <p class="profile-bio">
                {{ $profileUser->bio }}
            </p>
        @endif

        <div class="profile-follow-stats">
            @if (Route::has('users.followers'))
                <a href="{{ route('users.followers', $profileUser) }}" class="profile-follow-link">
                    <span class="profile-follow-count" data-followers-count="{{ $profileUser->username }}">{{ $followersCount }}</span>
                    {{ $followersCount === 1 ? 'abonné' : 'abonnés' }}
                </a>
            @else
                <span>
                    <span class="profile-follow-count" data-followers-count="{{ $profileUser->username }}">{{ $followersCount }}</span>
                    {{ $followersCount === 1 ? 'abonné' : 'abonnés' }}
                </span>
            @endif

            <span aria-hidden="true" class="profile-follow-sep">&bull;</span>

            <a href="{{ route('users.following', $profileUser) }}" class="profile-follow-link">
                <span class="profile-follow-count">{{ $followingCount }}</span>
                {{ $followingCount === 1 ? 'abonnement' : 'abonnements' }}
            </a>
        </div>

        @if ($isOwnProfile)
            <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-secondary profile-edit-btn">
                Modifier le profil
            </a>
        @else
            @auth
                <form action="{{ route('users.follow', $profileUser) }}" method="POST" class="profile-follow-form">
                    @csrf
                    <button type="submit"
                            data-username="{{ $profileUser->username }}"
                            data-following="{{ $isFollowing ? 'true' : 'false' }}"
                            aria-pressed="{{ $isFollowing ? 'true' : 'false' }}"
                            class="follow-btn btn btn-sm {{ $isFollowing ? 'btn-secondary' : 'btn-primary' }}">
                        {{ $isFollowing ? 'Abonné' : 'Suivre' }}
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-primary profile-edit-btn">
                    Suivre
                </a>
            @endauth
        @endif
    </div>

    <nav aria-label="Sections du profil" class="profile-tabs">
        <div class="profile-tabs-inner">
            <a href="{{ $profileBaseUrl }}"
               @if($activeTab !== 'albums') aria-current="page" @endif
               class="profile-tab {{ $activeTab !== 'albums' ? 'is-active' : '' }}">
                Profil
            </a>
            <a href="{{ $profileBaseUrl . '?tab=albums' }}"
               @if($activeTab === 'albums') aria-current="page" @endif
               class="profile-tab {{ $activeTab === 'albums' ? 'is-active' : '' }}">
                Albums
            </a>
        </div>
    </nav>

    @if ($activeTab !== 'albums')
        <div id="profile-favorites-section" class="profile-section">
            <h2 class="section-title">
                Albums favoris
            </h2>

            @if ($favoriteAlbums->isNotEmpty() || $isOwnProfile)
                <div class="album-grid album-grid-4">
                    @foreach ($favoriteAlbums as $album)
                        <div class="album-card">
                            <a href="{{ route('albums.show', $album->spotify_album_id) }}" class="album-cover-link">
                                <img src="{{ $album->cover_url }}"
                                     alt="{{ $album->title }}"
                                     title="{{ $album->title }} - {{ $album->artist?->name }}"
                                     class="album-cover-img">
                            </a>
                            <div class="album-meta-row">
                                <div class="album-text">
                                    <a href="{{ route('albums.show', $album->spotify_album_id) }}" class="album-title" title="{{ $album->title }}">
                                        {{ $album->title }}
                                    </a>
                                    <p class="album-artist" title="{{ $album->artist?->name }}">
                                        {{ $album->artist?->name }}
                                    </p>
                                </div>
                                @if ($isOwnProfile)
                                    <x-favorite-button :album-id="$album->spotify_album_id" :title="$album->title" :active="true" />
                                @endif
                            </div>
                        </div>
                    @endforeach
                    @if ($isOwnProfile)
                        @for ($i = count($favoriteAlbums); $i < 4; $i++)
                            <button type="button"
                                    onclick="document.getElementById('search-input')?.focus()"
                                    title="Rechercher un album à ajouter en favori"
                                    aria-label="Rechercher un album à ajouter en favori"
                                    class="favorite-slot-empty">
                                <span aria-hidden="true">+</span>
                            </button>
                        @endfor
                    @endif
                </div>
            @else
                <div class="empty-state-box">
                    Aucun album favori pour le moment.
                </div>
            @endif
        </div>
    @endif

    <div id="profile-listened-section" class="profile-section-spaced">
        <h2 class="section-title">
            {{ $activeTab === 'albums' ? 'Tous les albums écoutés' : 'Albums récents' }}
        </h2>

        @php
            $displayedAlbums = $activeTab === 'albums' ? $listenedAlbums : $listenedAlbums->take(4);
        @endphp

        @if ($displayedAlbums->isNotEmpty())
            <div class="album-grid {{ $activeTab === 'albums' ? 'album-grid-6' : 'album-grid-4' }}">
                @foreach ($displayedAlbums as $album)
                    @php
                        $currentRating = (float) ($album->pivot->rating ?? 0);
                        $isFavorite = (bool) ($album->pivot->is_favorite ?? false);
                        $isCompact = $activeTab === 'albums';
                    @endphp
                    <div class="album-card">
                        <a href="{{ route('albums.show', $album->spotify_album_id) }}" class="album-cover-link">
                            @if (!empty($album->cover_url))
                                <img src="{{ $album->cover_url }}"
                                     alt="{{ $album->title }}"
                                     title="{{ $album->title }} - {{ $album->artist?->name }}"
                                     class="album-cover-img">
                            @else
                                <div class="album-cover-empty">
                                    Pas de pochette
                                </div>
                            @endif
                        </a>

                        <div class="album-meta-row {{ $isCompact ? 'album-meta-row-compact' : '' }}">
                            <div class="album-text">
                                <a href="{{ route('albums.show', $album->spotify_album_id) }}" class="album-title {{ $isCompact ? 'album-title-compact' : '' }}" title="{{ $album->title }}">
                                    {{ $album->title }}
                                </a>
                                <p class="album-artist {{ $isCompact ? 'album-artist-compact' : '' }}" title="{{ $album->artist?->name }}">
                                    {{ $album->artist?->name }}
                                </p>
                            </div>

                            @if ($isOwnProfile)
                                <div class="action-group action-group-tight">
                                    <x-favorite-button :album-id="$album->spotify_album_id" :title="$album->title" :active="$isFavorite" :size="$isCompact ? 'compact' : null" />
                                    <x-listened-button :album-id="$album->spotify_album_id" :title="$album->title" :active="true" :size="$isCompact ? 'compact' : null" />
                                </div>
                            @elseif ($isFavorite)
                                <span title="Album favori" aria-label="Album favori" class="favorite-badge {{ $isCompact ? 'favorite-badge-compact' : '' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9.653 16.915l-.005-.003-.019-.01a20.759 20.759 0 01-1.162-.682 22.045 22.045 0 01-2.582-1.9C4.045 12.733 2 10.352 2 7.5a4.5 4.5 0 018-2.828A4.5 4.5 0 0118 7.5c0 2.852-2.044 5.233-3.885 6.82a22.049 22.049 0 01-3.744 2.582l-.019.01-.005.003h-.002a.739.739 0 01-.69.001l-.002-.001z" />
                                    </svg>
                                </span>
                            @endif
                        </div>

                        @if ($isOwnProfile)
                            <x-star-rating :rating="$currentRating" :album-id="$album->spotify_album_id" :compact="$isCompact" />
                        @elseif ($currentRating > 0)
                            <div class="star-rating {{ $isCompact ? 'star-rating-compact' : '' }}"
                                 aria-label="Note : {{ $currentRating }} sur 5">
                                <span aria-hidden="true">☆☆☆☆☆</span>
                                <span aria-hidden="true" class="star-fill"
                                      style="width: {{ ($currentRating / 5) * 100 }}%">★★★★★</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state-box">
                @if ($isOwnProfile)
                    Aucun album écouté pour le moment. Utilisez la barre de recherche pour en ajouter !
                @else
                    Aucun album écouté pour le moment.
                @endif
            </div>
        @endif
    </div>
</div>
