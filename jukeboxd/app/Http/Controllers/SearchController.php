<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use App\Models\User;
use App\Services\SpotifyService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __construct(
        protected SpotifyService $spotify
    ) {}

    /**
     * Search results page.
     */
    public function index(Request $request): View
    {
        $query = (string) $request->input('q', '');
        $albums = $this->withListenedStatus($this->spotify->search($query, 10));
        $users = $this->searchUsers($query, 12);
        $followingIds = Auth::check() && $users->isNotEmpty()
            ? Auth::user()->following()->pluck('users.id')->all()
            : [];

        return view('search.index', [
            'query' => $query,
            'albums' => $albums,
            'users' => $users,
            'followingIds' => $followingIds,
        ]);
    }

    /**
     * Real-time search endpoint for the popover.
     */
    public function live(Request $request): JsonResponse
    {
        $query = (string) $request->input('q', '');
        $albums = $this->withListenedStatus(
            $this->spotify->search($query, 10)
        );

        if ($request->boolean('with_users')) {
            $users = $this->searchUsers($query, 5)->map(fn (User $user) => [
                'id' => $user->id,
                'username' => $user->username,
                'avatar_url' => $user->avatar_url,
                'initials' => $user->initials,
                'followers_count' => $user->followers_count,
                'url' => route('users.show', $user),
            ])->values();

            return response()->json([
                'users' => $users,
                'albums' => $albums,
            ]);
        }

        return response()->json($albums);
    }

    /**
     * Search registered users by username.
     */
    private function searchUsers(string $query, int $limit = 12): Collection
    {
        $trimmed = trim($query);
        if (mb_strlen($trimmed) < 2) {
            return new Collection();
        }

        $escaped = addcslashes($trimmed, '%_\\');

        return User::query()
            ->where('username', 'like', '%' . $escaped . '%')
            ->withCount(['followers', 'following'])
            ->orderBy('username')
            ->limit($limit)
            ->get();
    }

    /**
     * Attach is_listened, is_favorite, and current rating for the authenticated user.
     */
    private function withListenedStatus(array $albums): array
    {
        if (empty($albums) || !Auth::check()) {
            return array_map(fn (array $album) => [
                ...$album,
                'is_listened' => false,
                'is_favorite' => false,
                'rating' => 0.0,
            ], $albums);
        }

        $ratingsMap = Rating::where('user_id', Auth::id())
            ->whereIn('spotify_album_id', array_column($albums, 'id'))
            ->get(['spotify_album_id', 'rating', 'is_favorite'])
            ->keyBy('spotify_album_id');

        return array_map(function (array $album) use ($ratingsMap) {
            $userRating = $ratingsMap->get($album['id']);

            return [
                ...$album,
                'is_listened' => $userRating !== null,
                'is_favorite' => (bool) ($userRating?->is_favorite ?? false),
                'rating' => (float) ($userRating?->rating ?? 0.0),
            ];
        }, $albums);
    }
}
