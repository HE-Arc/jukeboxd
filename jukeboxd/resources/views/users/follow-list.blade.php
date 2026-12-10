@extends('layouts.app')

@section('title', ($type === 'followers' ? 'Abonnés de ' : 'Abonnements de ') . $profileUser->username)

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6 space-y-6">

    <div class="flex items-center justify-between gap-4">
        <div>
            <a href="{{ route('users.show', $profileUser) }}" class="text-xs font-medium text-muted hover:text-accent transition-colors">
                &larr; Retour au profil de {{ $profileUser->username }}
            </a>
            <h1 class="mt-2 text-2xl sm:text-3xl font-light text-ink tracking-tight">
                {{ $type === 'followers' ? 'Abonnés' : 'Abonnements' }} de {{ $profileUser->username }}
            </h1>
        </div>
    </div>

    <nav aria-label="Listes d'abonnements" class="border-b border-edge">
        <div class="flex gap-8">
            @if (Route::has('users.followers'))
                <a href="{{ route('users.followers', $profileUser) }}"
                   @if($type === 'followers') aria-current="page" @endif
                   class="pb-2 text-sm font-bold {{ $type === 'followers' ? 'text-ink border-b-2 border-accent' : 'text-muted hover:text-ink' }}">
                    Abonnés ({{ $profileUser->followers_count ?? 0 }})
                </a>
            @endif
            <a href="{{ route('users.following', $profileUser) }}"
               @if($type === 'following') aria-current="page" @endif
               class="pb-2 text-sm font-bold {{ $type === 'following' ? 'text-ink border-b-2 border-accent' : 'text-muted hover:text-ink' }}">
                Abonnements ({{ $profileUser->following_count ?? 0 }})
            </a>
        </div>
    </nav>

    @if ($users->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach ($users as $listedUser)
                @include('users._card', [
                    'listedUser' => $listedUser,
                    'followingIds' => $followingIds,
                ])
            @endforeach
        </div>
    @else
        <div class="text-center py-12 bg-surface rounded-xl border border-edge text-muted text-sm">
            @if ($type === 'followers')
                {{ $profileUser->username }} n'a pas encore d'abonné.
            @else
                {{ $profileUser->username }} ne suit personne pour le moment.
            @endif
        </div>
    @endif

</div>
@endsection
