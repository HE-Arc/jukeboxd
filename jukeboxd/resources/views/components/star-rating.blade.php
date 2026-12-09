@props(['rating' => 0, 'albumId' => null, 'compact' => false])

<div class="relative inline-block w-fit {{ $compact ? 'text-lg mt-1.5' : 'text-2xl mt-2' }} leading-none select-none text-accent font-mono tracking-wider rounded-sm focus-within:ring-2 focus-within:ring-accent focus-within:ring-offset-2 focus-within:ring-offset-page"
     @if($albumId) data-star-rating="{{ $albumId }}" @endif>
    <span aria-hidden="true">☆☆☆☆☆</span>

    <span aria-hidden="true" class="star-fill absolute top-0 left-0 overflow-hidden pointer-events-none whitespace-nowrap" 
          style="width: {{ ($rating / 5) * 100 }}%">★★★★★</span>

    <input type="range" min="0" max="5" step="0.5" value="{{ $rating }}"
           name="rating"
           aria-label="Noter cet album sur 5 étoiles"
           aria-valuetext="{{ $rating }} sur 5"
           @if($albumId) data-rate-album-id="{{ $albumId }}" @endif
           oninput="this.previousElementSibling.style.width = (this.value * 20) + '%'; this.setAttribute('aria-valuetext', this.value + ' sur 5')"
           class="star-rating-input absolute inset-0 w-full h-full opacity-0 cursor-pointer appearance-none m-0 p-0 [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-0 [&::-webkit-slider-thumb]:h-0 [&::-moz-range-thumb]:w-0 [&::-moz-range-thumb]:h-0 [&::-moz-range-thumb]:border-0">
</div>
