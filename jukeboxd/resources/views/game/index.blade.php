@extends('layouts.app')

@section('title', 'Album du jour')

@section('content')
@php
    $clueLabels = [
        1 => 'Année de sortie',
        2 => 'Format & Label',
        3 => 'Genre',
        4 => 'Titre d\'une piste',
        5 => 'Artiste en featuring',
        6 => 'Artiste principal',
        7 => 'Pochette floutée',
    ];
@endphp

<div class="max-w-2xl mx-auto px-4 py-4 space-y-6">

    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-ink tracking-tight">
                Album du jour
            </h1>
            <p class="mt-1 text-sm text-muted">
                Devinez l'album quotidien tiré sur Spotify en {{ $maxAttempts }} essais maximum.
            </p>
        </div>

        <a href="{{ url('/') }}" class="text-xs sm:text-sm font-medium text-muted hover:text-ink transition-colors shrink-0">
            &larr; Retour à l'accueil
        </a>
    </div>

    @if (!$challenge)
        <div role="alert" class="p-6 bg-surface rounded-xl border border-edge text-center text-sm text-muted">
            Impossible de charger l'album du jour depuis Spotify pour le moment. Réessayez dans quelques instants.
        </div>
    @else

        {{-- Résultat final (victoire ou défaite) --}}
        @if ($status !== 'playing')
            <section aria-live="polite" class="p-6 bg-surface rounded-xl border border-edge shadow-xs">
                <div class="flex flex-col sm:flex-row items-center gap-6 text-center sm:text-left">
                    @if (!empty($challenge['cover_url']))
                        <a href="{{ route('albums.show', $challenge['album_id']) }}" class="w-32 h-32 rounded-lg overflow-hidden bg-subtle border border-edge shrink-0 shadow-xs">
                            <img src="{{ $challenge['cover_url'] }}"
                                 alt="{{ $challenge['title'] }}"
                                 class="w-full h-full object-cover">
                        </a>
                    @endif

                    <div class="space-y-2 min-w-0 flex-1">
                        @if ($status === 'won')
                            <span class="inline-block px-3 py-1 rounded-full bg-accent-soft text-accent text-xs font-semibold">
                                Gagné en {{ count($guesses) }} {{ count($guesses) > 1 ? 'essais' : 'essai' }} !
                            </span>
                        @else
                            <span class="inline-block px-3 py-1 rounded-full bg-subtle text-danger text-xs font-semibold">
                                Perdu — L'album du jour était :
                            </span>
                        @endif

                        <h2 class="text-xl font-bold text-ink">
                            {{ $challenge['title'] }}
                        </h2>
                        <p class="text-sm text-muted">
                            {{ $challenge['artist'] }}
                        </p>

                        <div class="pt-2 flex flex-wrap justify-center sm:justify-start items-center gap-3">
                            <a href="{{ route('albums.show', $challenge['album_id']) }}"
                               class="inline-flex items-center px-4 py-2 rounded-full bg-brand-green text-black text-xs font-semibold hover:opacity-90 transition-opacity">
                                Voir la fiche de l'album
                            </a>
                            <span class="text-xs text-faint">
                                Revenez demain pour un nouvel album !
                            </span>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- Formulaire de proposition (en cours de partie) --}}
        @if ($status === 'playing')
            <section class="p-6 bg-surface rounded-xl border border-edge shadow-xs space-y-4">
                <div class="flex items-center justify-between text-xs font-medium text-muted">
                    <span>Indice {{ $unlockedCount }} / {{ $maxAttempts }}</span>
                    <span>{{ $remainingAttempts }} {{ $remainingAttempts > 1 ? 'essais restants' : 'dernier essai' }}</span>
                </div>

                <form action="{{ route('game.guess') }}" method="POST" id="game-guess-form" class="space-y-3">
                    @csrf
                    <input type="hidden" name="album_id" id="game-album-id" value="">

                    <div class="relative" id="game-autocomplete-wrap">
                        <label for="game-guess-input" class="block text-xs font-semibold text-ink mb-1.5">
                            Quel est cet album ?
                        </label>
                        <input type="text"
                               id="game-guess-input"
                               name="guess"
                               autocomplete="off"
                               aria-expanded="false"
                               aria-controls="game-suggestions"
                               placeholder="Tapez le titre d'un album..."
                               class="w-full px-3.5 py-2.5 rounded-lg bg-surface border border-edge-strong text-sm text-ink placeholder-faint focus:outline-hidden focus:ring-2 focus:ring-brand-green">

                        <div id="game-suggestions"
                             role="listbox"
                             aria-label="Suggestions d'albums"
                             class="hidden absolute top-full left-0 right-0 mt-1.5 bg-surface rounded-xl shadow-xl border border-edge max-h-60 overflow-y-auto divide-y divide-edge z-40">
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <button type="submit"
                                class="px-5 py-2 rounded-full bg-brand-green text-black text-sm font-semibold hover:opacity-90 transition-opacity cursor-pointer">
                            Valider
                        </button>

                        <button type="submit"
                                name="action"
                                value="skip"
                                formnovalidate
                                class="px-4 py-2 rounded-full bg-surface hover:bg-subtle text-muted hover:text-ink border border-edge-strong text-xs font-medium transition-colors cursor-pointer">
                            {{ $unlockedCount < $maxAttempts ? 'Passer (indice suivant)' : 'Abandonner et voir la réponse' }}
                        </button>
                    </div>
                </form>
            </section>
        @endif

        {{-- Liste des 7 indices --}}
        <section aria-labelledby="game-clues-heading" class="p-6 bg-surface rounded-xl border border-edge shadow-xs space-y-4">
            <h2 id="game-clues-heading" class="text-base font-bold text-ink">
                Indices
            </h2>

            <ol class="space-y-2.5">
                @foreach ($clueLabels as $index => $defaultLabel)
                    @php
                        $isUnlocked = isset($visibleClues[$index]);
                        $clue = $visibleClues[$index] ?? null;
                    @endphp

                    <li class="p-3.5 rounded-lg border {{ $isUnlocked ? 'bg-page border-edge' : 'bg-subtle/50 border-edge text-faint' }}">
                        <div class="flex items-start justify-between gap-4">
                            <span class="text-xs font-semibold {{ $isUnlocked ? 'text-muted' : 'text-faint' }}">
                                {{ $index }}. {{ $clue['label'] ?? $defaultLabel }}
                            </span>

                            @if (!$isUnlocked)
                                <span class="text-xs text-faint">Verrouillé</span>
                            @elseif ($clue['type'] !== 'cover')
                                <span class="text-sm font-semibold text-ink text-right">
                                    {{ $clue['value'] }}
                                </span>
                            @endif
                        </div>

                        @if ($isUnlocked && $clue['type'] === 'cover' && !empty($clue['value']))
                            <div class="mt-3 flex justify-center">
                                <div class="w-36 h-36 rounded-lg overflow-hidden border border-edge bg-subtle">
                                    <img src="{{ $clue['value'] }}"
                                         alt="Pochette floutée de l'album mystère"
                                         draggable="false"
                                         class="w-full h-full object-cover select-none pointer-events-none {{ $status === 'playing' ? 'blur-lg scale-110' : '' }}">
                                </div>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- Historique des tentatives --}}
        @if (count($guesses) > 0)
            <section aria-labelledby="game-history-heading" class="p-6 bg-surface rounded-xl border border-edge shadow-xs space-y-3">
                <h2 id="game-history-heading" class="text-base font-bold text-ink">
                    Vos essais ({{ count($guesses) }} / {{ $maxAttempts }})
                </h2>

                <ul class="space-y-2 text-sm">
                    @foreach ($guesses as $idx => $attempt)
                        <li class="flex items-center justify-between gap-3 px-3.5 py-2 rounded-lg bg-page border border-edge">
                            <span class="truncate {{ !empty($attempt['skipped']) ? 'text-faint italic' : 'text-ink font-medium' }}">
                                {{ $idx + 1 }}. {{ $attempt['label'] }}
                            </span>

                            @if (!empty($attempt['correct']))
                                <span class="text-xs font-semibold text-accent shrink-0">Correct</span>
                            @elseif (!empty($attempt['skipped']))
                                <span class="text-xs text-faint shrink-0">Passé</span>
                            @else
                                <span class="text-xs font-semibold text-danger shrink-0">Faux</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

    @endif

</div>
@endsection
