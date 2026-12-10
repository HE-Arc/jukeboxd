<?php

namespace App\Http\Controllers;

use App\Services\SpotifyService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AlbumController extends Controller
{
    public function __construct(
        protected SpotifyService $spotify
    ) {}

    /**
     * Display the album detail page.
     */
    public function show(string $spotify_album_id): View
    {
        $album = $this->spotify->findOrCreateAlbum($spotify_album_id) ?? abort(404);
        $album->load('artist');

        $userRating = Auth::check()
            ? $album->ratings()->where('user_id', Auth::id())->first()
            : null;

        return view('albums.show', [
            'album' => $album,
            'tracks' => $album->tracks ?? [],
            'isListened' => $userRating !== null,
            'isFavorite' => (bool) ($userRating?->is_favorite ?? false),
            'currentRating' => (float) ($userRating?->rating ?? 0),
        ]);
    }
}
