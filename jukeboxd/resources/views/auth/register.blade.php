@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="auth-container">
    <div class="card">
        <h1 class="card-title card-title-center">Créer un compte</h1>

        <form action="{{ route('register') }}" method="POST" class="form-stack">
            @csrf

            <x-form-field name="username" label="Nom d'utilisateur" required autofocus />
            <x-form-field name="email" type="email" label="Adresse e-mail" required />
            <x-form-field name="password" type="password" label="Mot de passe (8 caractères minimum)" required />
            <x-form-field name="password_confirmation" type="password" label="Confirmer le mot de passe" required />

            <button type="submit" class="btn btn-primary btn-full">
                S'inscrire
            </button>
        </form>

        <div class="auth-footer">
            Déjà inscrit ?
            <a href="{{ route('login') }}" class="auth-footer-link">
                Se connecter
            </a>
        </div>
    </div>
</div>
@endsection
