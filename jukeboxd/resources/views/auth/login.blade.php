@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="max-w-md mx-auto my-8 sm:my-12">
    <div class="bg-surface p-8 rounded-2xl shadow-xs border border-edge">
        <h1 class="text-2xl font-bold text-ink text-center mb-6">Connexion</h1>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-muted mb-1">Adresse e-mail</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       autofocus
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                       class="w-full px-4 py-2 rounded-xl bg-page text-ink border border-edge-strong text-sm focus:outline-hidden focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all">
                @error('email')
                    <p id="email-error" class="text-xs text-danger mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-muted mb-1">Mot de passe</label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       required
                       @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                       class="w-full px-4 py-2 rounded-xl bg-page text-ink border border-edge-strong text-sm focus:outline-hidden focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all">
                @error('password')
                    <p id="password-error" class="text-xs text-danger mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="flex items-center text-sm text-muted cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded-sm border-edge-strong text-brand-green focus:ring-brand-green mr-2">
                    Se souvenir de moi
                </label>
            </div>

            <button type="submit" 
                    class="w-full mt-4 py-2.5 px-4 rounded-full bg-brand-green text-black font-semibold text-sm hover:opacity-90 transition-all cursor-pointer shadow-xs">
                Se connecter
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-edge text-center text-sm text-muted">
            Pas encore de compte ? 
            <a href="{{ route('register') }}" class="font-semibold text-ink hover:text-accent transition-colors">
                S'inscrire
            </a>
        </div>
    </div>
</div>
@endsection
