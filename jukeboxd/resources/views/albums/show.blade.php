@extends('layouts.app')

@section('title', $album->title . ' - ' . ($album->artist?->name ?? 'Album'))

@section('content')
@php
    $tracks = $album->tracks ?? [];

    $userRating = Auth::check()
        ? $album->ratings()->where('user_id', Auth::id())->first()
        : null;
    $isListened = $userRating !== null;
    $isFavorite = (bool) ($userRating?->is_favorite ?? false);
    $currentRating = (float) ($userRating?->rating ?? 0);
@endphp

<div class="max-w-4xl mx-auto py-6 space-y-8">

    <div class="flex flex-col sm:flex-row gap-6 items-start">
        <div class="w-48 sm:w-64 aspect-square bg-subtle rounded-lg shrink-0 overflow-hidden shadow-xs">
            @if (!empty($album->cover_url))
                <img src="{{ $album->cover_url }}" alt="{{ $album->title }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-faint text-xs">
                    Pas de pochette
                </div>
            @endif
        </div>

        <div class="space-y-3 flex-1">
            <div>
                <span class="inline-block px-2 py-0.5 text-xs uppercase bg-subtle text-ink rounded">
                    {{ $album->album_type ?? 'album' }}
                </span>
                <h1 class="text-2xl sm:text-3xl font-bold text-ink mt-1">
                    {{ $album->title }}
                </h1>
                <p class="text-base text-muted">
                    {{ $album->artist?->name ?? 'Artiste inconnu' }}
                </p>
            </div>

            <ul class="text-sm text-muted space-y-1">
                <li><strong class="text-ink">Date de sortie :</strong> {{ $album->release_date?->format('Y-m-d') ?? 'N/A' }}</li>
                <li><strong class="text-ink">Nombre de titres :</strong> {{ $album->total_tracks ?? count($tracks) }}</li>
            </ul>

            <!-- Favori, écoutés, rating -->
            <div class="pt-2 flex flex-wrap items-center gap-3">
                <button type="button"
                        title="Ajouter aux favoris"
                        aria-label="Ajouter {{ $album->title }} aux favoris"
                        aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
                        data-album-id="{{ $album->spotify_album_id }}"
                        data-favorite="{{ $isFavorite ? 'true' : 'false' }}"
                        class="favorite-btn p-2 sm:p-1.5 rounded-full {{ $isFavorite ? 'text-accent bg-accent-soft' : 'text-faint' }} hover:text-ink hover:bg-subtle transition-all cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="w-6 h-6 pointer-events-none" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M9.653 16.915l-.005-.003-.019-.01a20.759 20.759 0 01-1.162-.682 22.045 22.045 0 01-2.582-1.9C4.045 12.733 2 10.352 2 7.5a4.5 4.5 0 018-2.828A4.5 4.5 0 0118 7.5c0 2.852-2.044 5.233-3.885 6.82a22.049 22.049 0 01-3.744 2.582l-.019.01-.005.003h-.002a.739.739 0 01-.69.001l-.002-.001z" />
                    </svg>
                </button>

                <button type="button"
                        title="Marquer comme écouté"
                        aria-label="Marquer {{ $album->title }} comme écouté"
                        aria-pressed="{{ $isListened ? 'true' : 'false' }}"
                        data-album-id="{{ $album->spotify_album_id }}"
                        data-listened="{{ $isListened ? 'true' : 'false' }}"
                        class="listened-btn p-2 sm:p-1.5 rounded-full {{ $isListened ? 'text-accent bg-accent-soft' : 'text-faint' }} hover:text-ink hover:bg-subtle transition-all cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="w-6 h-6 pointer-events-none" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                    </svg>
                </button>

                <div data-rating-wrapper="{{ $album->spotify_album_id }}" class="{{ $isListened ? '' : 'hidden' }}">
                    <x-star-rating :rating="$currentRating" :album-id="$album->spotify_album_id" />
                </div>
            </div>
        </div>
    </div>

    <!-- Tracklist -->
    <div>
        <h2 class="text-xl font-semibold text-ink mb-3">Pistes</h2>

        @if (count($tracks) > 0)
            <table class="w-full text-left text-sm border-collapse">
                <caption class="sr-only">Liste des pistes de l'album {{ $album->title }}</caption>
                <thead>
                    <tr class="border-b border-edge-strong text-muted">
                        <th scope="col" class="py-2 pr-3 w-10">#</th>
                        <th scope="col" class="py-2 pr-3">Titre</th>
                        <th scope="col" class="hidden sm:table-cell py-2 pr-3">Artistes</th>
                        <th scope="col" class="py-2 text-right w-16">Durée</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-edge">
                    @foreach ($tracks as $track)
                        @php
                            $trackSec = intdiv((int) ($track['duration_ms'] ?? 0), 1000);
                            $formattedDuration = sprintf('%d:%02d', intdiv($trackSec, 60), $trackSec % 60);
                        @endphp
                        <tr>
                            <td class="py-2 pr-3 text-faint">{{ $track['track_number'] ?? $loop->iteration }}</td>
                            <td class="py-2 pr-3 font-medium text-ink">{{ $track['name'] ?? '' }}</td>
                            <td class="hidden sm:table-cell py-2 pr-3 text-muted">{{ $track['artists'] ?? '' }}</td>
                            <td class="py-2 text-right text-faint">{{ $formattedDuration }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-sm text-muted">Aucune piste disponible.</p>
        @endif
    </div>

</div>
@endsection
