@props([
    'albumId',
    'title',
    'active' => false,
    'size' => null,
])

@php
    $sizeClass = match ($size) {
        'compact' => 'icon-btn-compact',
        'lg' => 'icon-btn-lg',
        default => '',
    };
    $label = $active ? 'Retirer des albums écoutés' : 'Marquer comme écouté';
    $ariaLabel = $active ? "Retirer {$title} des albums écoutés" : "Marquer {$title} comme écouté";
@endphp

<button type="button"
        title="{{ $label }}"
        aria-label="{{ $ariaLabel }}"
        aria-pressed="{{ $active ? 'true' : 'false' }}"
        data-album-id="{{ $albumId }}"
        data-listened="{{ $active ? 'true' : 'false' }}"
        class="listened-btn icon-btn {{ $sizeClass }} {{ $active ? 'is-active' : '' }}">
    <svg aria-hidden="true"><use href="{{ asset('images/icons.svg#check') }}"></use></svg>
</button>
