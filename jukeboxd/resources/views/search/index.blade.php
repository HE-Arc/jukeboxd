@extends('layouts.app')

@section('title', $query !== '' ? 'Recherche : ' . $query : 'Recherche')

@section('content')
<div class="search-page">

    <div>
        <h1 class="search-page-title">
            {{ $query !== '' ? "Résultats pour \"{$query}\"" : 'Rechercher un album ou un artiste' }}
        </h1>
    </div>

    @if (count($albums) > 0)
        <div class="album-grid album-grid-5">
            @foreach ($albums as $album)
                <div class="album-card">
                    <a href="{{ route('albums.show', $album['id']) }}" class="album-cover-link">
                        @if (!empty($album['cover_url']))
                            <img src="{{ $album['cover_url'] }}"
                                 alt="{{ $album['title'] }}"
                                 loading="lazy"
                                 class="album-cover-img">
                        @else
                            <div class="album-cover-empty">
                                Pas de pochette
                            </div>
                        @endif
                    </a>

                    <div class="album-meta-row">
                        <div class="album-text">
                            <a href="{{ route('albums.show', $album['id']) }}" class="album-title" title="{{ $album['title'] }}">
                                {{ $album['title'] }}
                            </a>
                            <p class="album-artist" title="{{ $album['artist'] }}">
                                {{ $album['artist'] }}
                            </p>
                            @if (!empty($album['year']))
                                <span class="album-year">
                                    {{ $album['year'] }}
                                </span>
                            @endif
                        </div>

                        <div class="action-group">
                            <x-favorite-button :album-id="$album['id']" :title="$album['title']" :active="!empty($album['is_favorite'])" />
                            <x-listened-button :album-id="$album['id']" :title="$album['title']" :active="!empty($album['is_listened'])" />
                        </div>
                    </div>

                    <div data-rating-wrapper="{{ $album['id'] }}" class="{{ !empty($album['is_listened']) ? '' : 'hidden' }}">
                        <x-star-rating :rating="(float) ($album['rating'] ?? 0)" :album-id="$album['id']" />
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state-box">
            @if ($query === '')
                Utilisez la barre de recherche ci-dessus pour explorer des albums.
            @elseif (mb_strlen($query) < 2)
                Veuillez saisir au moins 2 caractères pour effectuer une recherche.
            @else
                Aucun album trouvé pour « {{ $query }} ».
            @endif
        </div>
    @endif

</div>
@endsection
