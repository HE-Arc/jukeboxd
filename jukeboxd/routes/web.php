<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FollowerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

// A Spotify album id is made of 22 letters and digits
Route::pattern('spotify_album_id', '[A-Za-z0-9]{22}');

Route::get('/', [HomeController::class, 'index'])->name('home');

// Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [HomeController::class, 'index'])->name('profile');

    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rating & Listened
Route::post('/albums/{spotify_album_id}/rate', [RatingController::class, 'rate'])
    ->middleware('auth')
    ->name('ratings.rate');

Route::post('/albums/{spotify_album_id}/listened', [RatingController::class, 'toggleListened'])
    ->middleware('auth')
    ->name('ratings.listened');

Route::post('/albums/{spotify_album_id}/favorite', [RatingController::class, 'toggleFavorite'])
    ->middleware('auth')
    ->name('ratings.favorite');

// Search
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/search/live', [SearchController::class, 'live'])->name('search.live');

// Albums
Route::get('/albums/{spotify_album_id}', [AlbumController::class, 'show'])->name('albums.show');

// Followers
Route::get('/users/{user:username}', [FollowerController::class, 'show'])->name('users.show');

Route::post('/users/{user:username}/follow', [FollowerController::class, 'toggleFollow'])
    ->middleware('auth')
    ->name('users.follow');

Route::get('/users/{user:username}/followers', [FollowerController::class, 'followers'])->name('users.followers');
Route::get('/users/{user:username}/following', [FollowerController::class, 'following'])->name('users.following');
