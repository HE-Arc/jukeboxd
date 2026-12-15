@extends('layouts.app')

@section('title', $query !== '' ? 'Recherche : ' . $query : 'Recherche')

@section('content')
@php
    $users = $users ?? collect();
    $followingIds = $followingIds ?? [];
@endphp

<div class="max-w-6xl mx-auto py-4 space-y-10">

    <div>
        <h1 class="text-2xl sm:text-3xl font-light text-ink tracking-tight">
            {{ $query !== '' ? "Résultats pour \"{$query}\"" : 'Rechercher un album, un artiste ou un membre' }}
        </h1>
    </div>

    @if (count($users) > 0)
        <section aria-labelledby="search-users-heading">
            <h2 id="search-users-heading" class="text-lg font-semibold text-ink mb-4">
                Membres
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($users as $listedUser)
                    @include('users._card', [
                        'listedUser' => $listedUser,
                        'followingIds' => $followingIds,
                    ])
                @endforeach
            </div>
        </section>
    @endif

    @if (count($albums) > 0)
        <section aria-labelledby="search-albums-heading">
            @if (count($users) > 0)
                <h2 id="search-albums-heading" class="text-lg font-semibold text-ink mb-4">
                    Albums
                </h2>
            @endif
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4 sm:gap-5">
            @foreach ($albums as $album)
                <div class="flex flex-col">
                    <a href="{{ route('albums.show', $album['id']) }}" class="block aspect-square bg-subtle rounded-md overflow-hidden shadow-xs relative">
                        @if (!empty($album['cover_url']))
                            <img src="{{ $album['cover_url'] }}" 
                                 alt="{{ $album['title'] }}" 
                                 loading="lazy" 
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-subtle text-faint text-xs">
                                Pas de pochette
                            </div>
                        @endif
                    </a>

                    <div class="mt-2 flex items-start justify-between gap-2 text-left">
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('albums.show', $album['id']) }}" class="block text-xs sm:text-sm font-semibold text-ink hover:underline truncate" title="{{ $album['title'] }}">
                                {{ $album['title'] }}
                            </a>
                            <p class="text-[11px] sm:text-xs text-muted truncate mt-0.5" title="{{ $album['artist'] }}">
                                {{ $album['artist'] }}
                            </p>
                            @if (!empty($album['year']))
                                <span class="text-[10px] sm:text-[11px] text-faint font-medium">
                                    {{ $album['year'] }}
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center gap-1 shrink-0">
                            <button type="button" 
                                    title="Ajouter aux favoris"
                                    aria-label="Ajouter {{ $album['title'] }} aux favoris"
                                    aria-pressed="{{ !empty($album['is_favorite']) ? 'true' : 'false' }}"
                                    data-album-id="{{ $album['id'] }}"
                                    data-favorite="{{ !empty($album['is_favorite']) ? 'true' : 'false' }}"
                                    class="favorite-btn p-2.5 sm:p-1.5 rounded-full {{ !empty($album['is_favorite']) ? 'text-accent bg-accent-soft' : 'text-faint' }} hover:text-ink hover:bg-subtle transition-all cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="w-5 h-5 pointer-events-none" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.653 16.915l-.005-.003-.019-.01a20.759 20.759 0 01-1.162-.682 22.045 22.045 0 01-2.582-1.9C4.045 12.733 2 10.352 2 7.5a4.5 4.5 0 018-2.828A4.5 4.5 0 0118 7.5c0 2.852-2.044 5.233-3.885 6.82a22.049 22.049 0 01-3.744 2.582l-.019.01-.005.003h-.002a.739.739 0 01-.69.001l-.002-.001z" />
                                </svg>
                            </button>

                            <button type="button" 
                                    title="Marquer comme écouté"
                                    aria-label="Marquer {{ $album['title'] }} comme écouté"
                                    aria-pressed="{{ !empty($album['is_listened']) ? 'true' : 'false' }}"
                                    data-album-id="{{ $album['id'] }}"
                                    data-listened="{{ !empty($album['is_listened']) ? 'true' : 'false' }}"
                                    class="listened-btn p-2.5 sm:p-1.5 rounded-full {{ !empty($album['is_listened']) ? 'text-accent bg-accent-soft' : 'text-faint' }} hover:text-ink hover:bg-subtle transition-all cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="w-5 h-5 pointer-events-none" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div data-rating-wrapper="{{ $album['id'] }}" class="{{ !empty($album['is_listened']) ? '' : 'hidden' }}">
                        <x-star-rating :rating="(float) ($album['rating'] ?? 0)" :album-id="$album['id']" />
                    </div>
                </div>
            @endforeach
            </div>
        </section>
    @endif

    @if (count($users) === 0 && count($albums) === 0)
        <div class="text-center py-16 bg-surface rounded-xl border border-edge text-muted text-sm">
            @if ($query === '')
                Utilisez la barre de recherche ci-dessus pour explorer des albums ou des membres.
            @elseif (mb_strlen($query) < 2)
                Veuillez saisir au moins 2 caractères pour effectuer une recherche.
            @else
                Aucun résultat trouvé pour « {{ $query }} ».
            @endif
        </div>
    @endif

</div>
@endsection
