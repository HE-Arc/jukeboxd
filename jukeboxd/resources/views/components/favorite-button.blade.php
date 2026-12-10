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
    $label = $active ? 'Retirer des favoris' : 'Ajouter aux favoris';
    $ariaLabel = $active ? "Retirer {$title} des favoris" : "Ajouter {$title} aux favoris";
@endphp

<button type="button"
        title="{{ $label }}"
        aria-label="{{ $ariaLabel }}"
        aria-pressed="{{ $active ? 'true' : 'false' }}"
        data-album-id="{{ $albumId }}"
        data-favorite="{{ $active ? 'true' : 'false' }}"
        class="favorite-btn icon-btn {{ $sizeClass }} {{ $active ? 'is-active' : '' }}">
    <svg aria-hidden="true"><use href="{{ asset('images/icons.svg#heart') }}"></use></svg>
</button>
