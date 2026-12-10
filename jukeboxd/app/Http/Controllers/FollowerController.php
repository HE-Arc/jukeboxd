<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FollowerController extends Controller
{
    /**
     * Display a user's public profile.
     */
    public function show(Request $request, User $user): View
    {
        $user->loadCount(['followers', 'following']);

        $authUser = $request->user();
        $isFollowing = $authUser !== null && $authUser->id !== $user->id
            ? $authUser->isFollowing($user)
            : false;

        return view('users.show', [
            'profileUser' => $user,
            'activeTab' => $request->query('tab', 'profile'),
            'favoriteAlbums' => $user->albums()->with('artist')->wherePivot('is_favorite', true)->take(4)->get(),
            'listenedAlbums' => $user->albums()->with('artist')->get(),
            'isFollowing' => $isFollowing,
        ]);
    }

    /**
     * Follow or unfollow the given user.
     */
    public function toggleFollow(Request $request, User $user): JsonResponse|RedirectResponse
    {
        $authUser = $request->user();

        if ($authUser->id === $user->id) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Vous ne pouvez pas vous suivre vous-même.',
                ], 422);
            }

            return back()->withErrors([
                'follow' => 'Vous ne pouvez pas vous suivre vous-même.',
            ]);
        }

        $changes = $authUser->following()->toggle($user->id);
        $isFollowing = count($changes['attached']) > 0;

        if ($request->expectsJson()) {
            return response()->json([
                'following' => $isFollowing,
                'followers_count' => $user->followers()->count(),
            ]);
        }

        return back()->with(
            'success',
            $isFollowing
                ? "Vous suivez maintenant {$user->username}."
                : "Vous ne suivez plus {$user->username}."
        );
    }

    /**
     * Display the list of users following the given user.
     */
    public function followers(Request $request, User $user): View
    {
        return $this->renderFollowList($request, $user, 'followers');
    }

    /**
     * Display the list of users followed by the given user.
     */
    public function following(Request $request, User $user): View
    {
        return $this->renderFollowList($request, $user, 'following');
    }

    /**
     * Build the followers or following listing view for a user.
     */
    private function renderFollowList(Request $request, User $user, string $type): View
    {
        $user->loadCount(['followers', 'following']);

        $relation = $type === 'followers' ? $user->followers() : $user->following();
        $users = $relation->withCount(['followers', 'following'])
            ->orderBy('username')
            ->get();

        $followingIds = $request->user()
            ? $request->user()->following()->pluck('users.id')->all()
            : [];

        return view('users.follow-list', [
            'profileUser' => $user,
            'type' => $type,
            'users' => $users,
            'followingIds' => $followingIds,
        ]);
    }
}
