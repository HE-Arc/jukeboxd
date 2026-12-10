@php
    $isSelf = Auth::check() && Auth::id() === $listedUser->id;
    $isFollowing = in_array($listedUser->id, $followingIds ?? [], true);
    $followersCount = $listedUser->followers_count ?? 0;
@endphp

<div class="user-card">
    <div class="user-card-main">
        <x-avatar :user="$listedUser" size="xs" :href="route('users.show', $listedUser)" />

        <div class="user-card-info">
            <a href="{{ route('users.show', $listedUser) }}" class="user-card-name">
                {{ $listedUser->username }}
            </a>
            @if (!empty($listedUser->bio))
                <p class="user-card-bio">
                    {{ $listedUser->bio }}
                </p>
            @endif
            <p class="user-card-followers">
                <span data-followers-count="{{ $listedUser->username }}">{{ $followersCount }}</span>
                {{ $followersCount === 1 ? 'abonné' : 'abonnés' }}
            </p>
        </div>
    </div>

    @if (!$isSelf)
        @auth
            <form action="{{ route('users.follow', $listedUser) }}" method="POST" class="shrink-0">
                @csrf
                <button type="submit"
                        data-username="{{ $listedUser->username }}"
                        data-following="{{ $isFollowing ? 'true' : 'false' }}"
                        aria-pressed="{{ $isFollowing ? 'true' : 'false' }}"
                        class="follow-btn btn btn-sm {{ $isFollowing ? 'btn-subtle' : 'btn-primary' }}">
                    {{ $isFollowing ? 'Abonné' : 'Suivre' }}
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-sm btn-primary shrink-0">
                Suivre
            </a>
        @endauth
    @endif
</div>
