<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use App\Services\SpotifyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function __construct(
        protected SpotifyService $spotify
    ) {}

    /**
     * Toggle listened status for an album.
     */
    public function toggleListened(string $spotify_album_id): JsonResponse
    {
        $query = Rating::where('user_id', Auth::id())
            ->where('spotify_album_id', $spotify_album_id);

        if ($query->exists()) {
            $query->delete();

            return response()->json(['listened' => false]);
        }

        $album = $this->spotify->findOrCreateAlbum($spotify_album_id) ?? abort(404);

        Rating::create([
            'user_id' => Auth::id(),
            'spotify_album_id' => $album->spotify_album_id,
            'rating' => 0,
            'is_favorite' => false,
            'created_at' => now(),
        ]);

        return response()->json(['listened' => true]);
    }

    /**
     * Toggle favorite status for an album
     */
    public function toggleFavorite(string $spotify_album_id): JsonResponse
    {
        $userId = Auth::id();
        $existing = Rating::where('user_id', $userId)
            ->where('spotify_album_id', $spotify_album_id)
            ->first();

        if ($existing && $existing->is_favorite) {
            Rating::where('user_id', $userId)
                ->where('spotify_album_id', $spotify_album_id)
                ->update(['is_favorite' => false]);

            return response()->json([
                'favorite' => false,
                'listened' => true,
            ]);
        }

        $favCount = Rating::where('user_id', $userId)
            ->where('is_favorite', true)
            ->count();

        if ($favCount >= 4) {
            return response()->json([
                'error' => 'Vous avez déjà 4 albums favoris',
                'favorite' => false,
            ], 422);
        }

        $album = $this->spotify->findOrCreateAlbum($spotify_album_id) ?? abort(404);

        if ($existing) {
            Rating::where('user_id', $userId)
                ->where('spotify_album_id', $album->spotify_album_id)
                ->update(['is_favorite' => true]);
        } else {
            Rating::create([
                'user_id' => $userId,
                'spotify_album_id' => $album->spotify_album_id,
                'rating' => 0,
                'is_favorite' => true,
                'created_at' => now(),
            ]);
        }

        return response()->json([
            'favorite' => true,
            'listened' => true,
        ]);
    }

    /**
     * Add or update rating for an album
     */
    public function rate(Request $request, string $spotify_album_id)
    {
        $validated = $request->validate([
            'rating' => 'required|numeric|min:0|max:5|multiple_of:0.5',
        ]);

        $album = $this->spotify->findOrCreateAlbum($spotify_album_id) ?? abort(404);

        $ratingQuery = Rating::where('user_id', Auth::id())
            ->where('spotify_album_id', $album->spotify_album_id);

        if ($ratingQuery->exists()) {
            $ratingQuery->update(['rating' => $validated['rating']]);
        } else {
            Rating::create([
                'user_id' => Auth::id(),
                'spotify_album_id' => $album->spotify_album_id,
                'rating' => $validated['rating'],
                'is_favorite' => false,
                'created_at' => now(),
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'rating' => (float) $validated['rating'],
                'listened' => true,
            ]);
        }

        return back();
    }
}
