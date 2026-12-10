@props([
    'user',
    'size' => null,
    'href' => null,
])

@php
    $classes = trim('avatar-circle ' . match ($size) {
        'xs' => 'avatar-circle-xs',
        'sm' => 'avatar-circle-sm',
        default => '',
    });
@endphp

@if ($href)
    <a href="{{ $href }}" class="{{ $classes }}">
        @if ($user->avatar_url)
            <img src="{{ $user->avatar_url }}" alt="{{ $user->username }}" class="avatar-img">
        @else
            <span class="avatar-initials">{{ $user->initials }}</span>
        @endif
    </a>
@else
    <div class="{{ $classes }}">
        @if ($user->avatar_url)
            <img src="{{ $user->avatar_url }}" alt="{{ $user->username }}" class="avatar-img">
        @else
            <span class="avatar-initials">{{ $user->initials }}</span>
        @endif
    </div>
@endif
