@php
    $isSelf = Auth::check() && Auth::id() === $listedUser->id;
    $isFollowing = in_array($listedUser->id, $followingIds ?? [], true);
    $followersCount = $listedUser->followers_count ?? 0;
@endphp

<div class="flex items-center justify-between gap-4 p-4 bg-surface rounded-xl border border-edge shadow-xs">
    <div class="flex items-center gap-3.5 min-w-0 flex-1">
        <a href="{{ route('users.show', $listedUser) }}"
           class="w-12 h-12 rounded-full overflow-hidden flex items-center justify-center text-black font-bold text-sm shrink-0">
            @if ($listedUser->avatar_url)
                <img src="{{ $listedUser->avatar_url }}" alt="{{ $listedUser->username }}" class="w-full h-full object-cover">
            @else
                <span class="w-full h-full bg-brand-green flex items-center justify-center">{{ $listedUser->initials }}</span>
            @endif
        </a>

        <div class="min-w-0 flex-1">
            <a href="{{ route('users.show', $listedUser) }}" class="block text-sm font-semibold text-ink hover:underline truncate">
                {{ $listedUser->username }}
            </a>
            @if (!empty($listedUser->bio))
                <p class="text-xs text-muted truncate mt-0.5">
                    {{ $listedUser->bio }}
                </p>
            @endif
            <p class="text-[11px] text-faint mt-0.5">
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
                        class="follow-btn text-xs font-semibold px-3.5 py-1.5 rounded-full transition-colors cursor-pointer {{ $isFollowing ? 'bg-subtle hover:bg-elevated text-ink border border-edge-strong' : 'bg-brand-green hover:opacity-90 text-black' }}">
                    {{ $isFollowing ? 'Abonné' : 'Suivre' }}
                </button>
            </form>
        @else
            <a href="{{ route('login') }}"
               class="shrink-0 text-xs font-semibold px-3.5 py-1.5 rounded-full bg-brand-green hover:opacity-90 text-black transition-opacity">
                Suivre
            </a>
        @endauth
    @endif
</div>
