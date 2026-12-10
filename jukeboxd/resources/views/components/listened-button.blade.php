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
    <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
    </svg>
</button>
