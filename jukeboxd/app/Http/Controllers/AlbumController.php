<?php

namespace App\Http\Controllers;

use App\Services\SpotifyService;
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

        return view('albums.show', [
            'album' => $album,
        ]);
    }
}
