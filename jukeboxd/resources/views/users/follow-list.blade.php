@extends('layouts.app')

@section('title', ($type === 'followers' ? 'Abonnés de ' : 'Abonnements de ') . $profileUser->username)

@section('content')
<div class="follow-list-container">

    <div>
        <a href="{{ route('users.show', $profileUser) }}" class="follow-list-back">
            &larr; Retour au profil de {{ $profileUser->username }}
        </a>
        <h1 class="follow-list-title">
            {{ $type === 'followers' ? 'Abonnés' : 'Abonnements' }} de {{ $profileUser->username }}
        </h1>
    </div>

    <nav aria-label="Listes d'abonnements" class="follow-tabs">
        <div class="follow-tabs-inner">
            @if (Route::has('users.followers'))
                <a href="{{ route('users.followers', $profileUser) }}"
                   @if($type === 'followers') aria-current="page" @endif
                   class="profile-tab {{ $type === 'followers' ? 'is-active' : '' }}">
                    Abonnés ({{ $profileUser->followers_count ?? 0 }})
                </a>
            @endif
            <a href="{{ route('users.following', $profileUser) }}"
               @if($type === 'following') aria-current="page" @endif
               class="profile-tab {{ $type === 'following' ? 'is-active' : '' }}">
                Abonnements ({{ $profileUser->following_count ?? 0 }})
            </a>
        </div>
    </nav>

    @if ($users->isNotEmpty())
        <div class="user-grid">
            @foreach ($users as $listedUser)
                @include('users._card', [
                    'listedUser' => $listedUser,
                    'followingIds' => $followingIds,
                ])
            @endforeach
        </div>
    @else
        <div class="empty-state-box">
            @if ($type === 'followers')
                {{ $profileUser->username }} n'a pas encore d'abonné.
            @else
                {{ $profileUser->username }} ne suit personne pour le moment.
            @endif
        </div>
    @endif

</div>
@endsection
