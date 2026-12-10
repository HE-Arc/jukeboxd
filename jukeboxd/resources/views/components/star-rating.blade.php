@props(['rating' => 0, 'albumId' => null, 'compact' => false])

<div class="star-rating {{ $compact ? 'star-rating-compact' : '' }}"
     @if($albumId) data-star-rating="{{ $albumId }}" @endif>
    <span aria-hidden="true">☆☆☆☆☆</span>

    <span aria-hidden="true" class="star-fill"
          style="width: {{ ($rating / 5) * 100 }}%">★★★★★</span>

    <input type="range" min="0" max="5" step="0.5" value="{{ $rating }}"
           name="rating"
           aria-label="Noter cet album sur 5 étoiles"
           aria-valuetext="{{ $rating }} sur 5"
           @if($albumId) data-rate-album-id="{{ $albumId }}" @endif
           oninput="this.previousElementSibling.style.width = (this.value * 20) + '%'; this.setAttribute('aria-valuetext', this.value + ' sur 5')"
           class="star-rating-input">
</div>
