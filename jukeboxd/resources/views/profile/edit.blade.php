@extends('layouts.app')

@section('title', 'Modifier le profil')

@section('content')
<div class="max-w-2xl mx-auto py-4 space-y-6">

    <div class="flex items-center justify-between">
        <h1 class="text-2xl sm:text-3xl font-light text-neutral-900 tracking-tight">
            Paramètres du compte
        </h1>
        <a href="{{ route('profile') }}" class="text-sm font-medium text-neutral-600 hover:text-brand-green transition-colors">
            &larr; Retour au profil
        </a>
    </div>

    <section class="bg-white p-6 sm:p-8 rounded-2xl shadow-xs border border-neutral-200">
        <div class="mb-5">
            <h2 class="text-lg font-bold text-neutral-900">Informations du profil</h2>
            <p class="text-xs text-neutral-500 mt-1">Modifiez votre nom d'utilisateur et e-mail.</p>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label for="username" class="block text-sm font-medium text-neutral-700 mb-1">Nom d'utilisateur</label>
                <input type="text"
                       id="username"
                       name="username"
                       value="{{ old('username', $user->username) }}"
                       required
                       class="w-full px-4 py-2 rounded-xl border border-neutral-300 text-sm focus:outline-hidden focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all">
                @error('username', 'updateProfile')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-neutral-700 mb-1">Adresse e-mail</label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email', $user->email) }}"
                       required
                       class="w-full px-4 py-2 rounded-xl border border-neutral-300 text-sm focus:outline-hidden focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all">
                @error('email', 'updateProfile')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="py-2.5 px-6 rounded-full bg-brand-green text-black font-semibold text-sm hover:opacity-90 transition-all cursor-pointer shadow-xs">
                    Enregistrer
                </button>
            </div>
        </form>
    </section>

    <section class="bg-white p-6 sm:p-8 rounded-2xl shadow-xs border border-neutral-200">
        <div class="mb-5">
            <h2 class="text-lg font-bold text-neutral-900">Mot de passe</h2>
            <p class="text-xs text-neutral-500 mt-1">Au moins 8 caractères</p>
        </div>

        <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-sm font-medium text-neutral-700 mb-1">Mot de passe actuel</label>
                <input type="password"
                       id="current_password"
                       name="current_password"
                       autocomplete="current-password"
                       required
                       class="w-full px-4 py-2 rounded-xl border border-neutral-300 text-sm focus:outline-hidden focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all">
                @error('current_password', 'updatePassword')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-neutral-700 mb-1">Nouveau mot de passe</label>
                <input type="password"
                       id="password"
                       name="password"
                       autocomplete="new-password"
                       required
                       class="w-full px-4 py-2 rounded-xl border border-neutral-300 text-sm focus:outline-hidden focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all">
                @error('password', 'updatePassword')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-neutral-700 mb-1">Confirmer le nouveau mot de passe</label>
                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       autocomplete="new-password"
                       required
                       class="w-full px-4 py-2 rounded-xl border border-neutral-300 text-sm focus:outline-hidden focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all">
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="py-2.5 px-6 rounded-full bg-neutral-900 text-white font-semibold text-sm hover:bg-neutral-800 transition-all cursor-pointer shadow-xs">
                    Mettre à jour le mot de passe
                </button>
            </div>
        </form>
    </section>

    <section class="bg-white p-6 sm:p-8 rounded-2xl shadow-xs border border-rose-200">
        <div class="mb-5">
            <h2 class="text-lg font-bold text-rose-700">Supprimer le compte</h2>
            <p class="text-xs text-neutral-600 mt-1">
                Une fois votre compte supprimé, toutes vos notes et favoris seront effacés
            </p>
        </div>

        <form action="{{ route('profile.destroy') }}"
              method="POST"
              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ?');"
              class="space-y-4">
            @csrf
            @method('DELETE')

            <div>
                <label for="delete_password" class="block text-sm font-medium text-neutral-700 mb-1">Confirmez avec votre mot de passe</label>
                <input type="password"
                       id="delete_password"
                       name="password"
                       autocomplete="current-password"
                       required
                       class="w-full px-4 py-2 rounded-xl border border-neutral-300 text-sm focus:outline-hidden focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition-all">
                @error('password', 'deleteAccount')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="py-2.5 px-6 rounded-full bg-rose-600 text-white font-semibold text-sm hover:bg-rose-700 transition-all cursor-pointer shadow-xs">
                    Supprimer mon compte
                </button>
            </div>
        </form>
    </section>

</div>
@endsection
