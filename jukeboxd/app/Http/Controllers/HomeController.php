<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the home page: the profile of the logged-in user, or the welcome page for a visitor.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user === null) {
            return view('welcome');
        }

        $user->loadCount(['followers', 'following']);

        return view('welcome', [
            'user' => $user,
            'activeTab' => $request->query('tab', 'profile'),
            'favoriteAlbums' => $user->albums()->with('artist')->wherePivot('is_favorite', true)->take(4)->get(),
            'listenedAlbums' => $user->albums()->with('artist')->get(),
        ]);
    }
}
