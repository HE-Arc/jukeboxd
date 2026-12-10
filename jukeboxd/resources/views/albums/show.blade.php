@extends('layouts.app')

@section('title', $album->title . ' - ' . ($album->artist?->name ?? 'Album'))

@section('content')
<div class="album-detail-page">

    <div class="album-detail-hero">
        <div class="album-detail-cover">
            @if (!empty($album->cover_url))
                <img src="{{ $album->cover_url }}" alt="{{ $album->title }}" class="album-cover-img">
            @else
                <div class="album-cover-empty">
                    Pas de pochette
                </div>
            @endif
        </div>

        <div class="album-detail-info">
            <div>
                <span class="badge">
                    {{ $album->album_type ?? 'album' }}
                </span>
                <h1 class="album-detail-title">
                    {{ $album->title }}
                </h1>
                <p class="album-detail-artist">
                    {{ $album->artist?->name ?? 'Artiste inconnu' }}
                </p>
            </div>

            <ul class="album-detail-meta">
                <li><strong>Date de sortie :</strong> {{ $album->release_date?->format('Y-m-d') ?? 'N/A' }}</li>
                <li><strong>Nombre de titres :</strong> {{ $album->total_tracks ?? count($tracks) }}</li>
            </ul>

            <!-- Favori, écoutés, rating -->
            <div class="album-detail-actions">
                <x-favorite-button :album-id="$album->spotify_album_id" :title="$album->title" :active="$isFavorite" size="lg" />
                <x-listened-button :album-id="$album->spotify_album_id" :title="$album->title" :active="$isListened" size="lg" />

                <div data-rating-wrapper="{{ $album->spotify_album_id }}" class="{{ $isListened ? '' : 'hidden' }}">
                    <x-star-rating :rating="$currentRating" :album-id="$album->spotify_album_id" />
                </div>
            </div>
        </div>
    </div>

    <!-- Tracklist -->
    <div>
        <h2 class="tracklist-title">Pistes</h2>

        @if (count($tracks) > 0)
            <table class="tracklist-table">
                <caption class="sr-only">Liste des pistes de l'album {{ $album->title }}</caption>
                <thead>
                    <tr>
                        <th scope="col" class="tracklist-col-num">#</th>
                        <th scope="col">Titre</th>
                        <th scope="col">Artistes</th>
                        <th scope="col" class="tracklist-col-duration">Durée</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tracks as $track)
                        @php
                            $trackSec = intdiv((int) ($track['duration_ms'] ?? 0), 1000);
                            $formattedDuration = sprintf('%d:%02d', intdiv($trackSec, 60), $trackSec % 60);
                        @endphp
                        <tr>
                            <td class="tracklist-col-num">{{ $track['track_number'] ?? $loop->iteration }}</td>
                            <td class="tracklist-col-title">{{ $track['name'] ?? '' }}</td>
                            <td class="tracklist-col-artist">{{ $track['artists'] ?? '' }}</td>
                            <td class="tracklist-col-duration">{{ $formattedDuration }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="card-subtitle">Aucune piste disponible.</p>
        @endif
    </div>

</div>
@endsection
