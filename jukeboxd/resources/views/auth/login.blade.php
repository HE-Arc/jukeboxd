@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="auth-container">
    <div class="card">
        <h1 class="card-title card-title-center">Connexion</h1>

        <form action="{{ route('login') }}" method="POST" class="form-stack">
            @csrf

            <x-form-field name="email" type="email" label="Adresse e-mail" required autofocus />
            <x-form-field name="password" type="password" label="Mot de passe" required />

            <div>
                <label class="form-checkbox-label">
                    <input type="checkbox" name="remember">
                    Se souvenir de moi
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                Se connecter
            </button>
        </form>

        <div class="auth-footer">
            Pas encore de compte ?
            <a href="{{ route('register') }}" class="auth-footer-link">
                S'inscrire
            </a>
        </div>
    </div>
</div>
@endsection
