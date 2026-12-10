@extends('layouts.app')

@section('title', $profileUser->username)

@section('content')
    @include('profile._show', [
        'profileUser' => $profileUser,
        'activeTab' => $activeTab,
        'favoriteAlbums' => $favoriteAlbums,
        'listenedAlbums' => $listenedAlbums,
        'isFollowing' => $isFollowing,
        'profileBaseUrl' => route('users.show', $profileUser),
    ])
@endsection
