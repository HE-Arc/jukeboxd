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
            <p class="text-xs text-neutral-500 mt-1">Modifiez votre profil</p>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PATCH')

            <!-- Avatar -->
            <div>
                <label class="block text-sm font-medium text-neutral-700 mb-2">Photo de profil</label>
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full overflow-hidden flex items-center justify-center text-black font-bold text-lg shrink-0">
                        <img id="avatar-preview"
                             src="{{ $user->avatar_url ?? '' }}"
                             alt="{{ $user->username }}"
                             class="w-full h-full object-cover {{ $user->avatar_url ? '' : 'hidden' }}">
                        <span id="avatar-initials" class="w-full h-full bg-brand-green flex items-center justify-center {{ $user->avatar_url ? 'hidden' : '' }}">
                            {{ $user->initials }}
                        </span>
                    </div>

                    <div class="flex-1 space-y-2">
                        <input type="file"
                               id="avatar"
                               name="avatar"
                               accept="image/png,image/jpeg,image/webp"
                               class="block w-full text-xs text-neutral-600 file:mr-3 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-neutral-100 file:text-neutral-800 hover:file:bg-neutral-200 file:cursor-pointer cursor-pointer">

                        @if ($user->avatar_url)
                            <label class="inline-flex items-center gap-2 text-xs text-rose-600 cursor-pointer">
                                <input type="checkbox" id="remove_avatar" name="remove_avatar" value="1" class="rounded border-neutral-300">
                                Supprimer la photo
                            </label>
                        @endif
                    </div>
                </div>
                @error('avatar', 'updateProfile')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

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

            <!-- Bio -->
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="bio" class="block text-sm font-medium text-neutral-700">Bio</label>
                    <span id="bio-counter" class="text-xs text-neutral-400">{{ mb_strlen(old('bio', $user->bio ?? '')) }} / 250</span>
                </div>
                <textarea id="bio"
                          name="bio"
                          rows="3"
                          maxlength="250"
                          placeholder="Parlez de vos goûts musicaux, artistes préférés..."
                          class="w-full px-4 py-2 rounded-xl border border-neutral-300 text-sm focus:outline-hidden focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all resize-none">{{ old('bio', $user->bio) }}</textarea>
                @error('bio', 'updateProfile')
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

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const avatarInput = document.getElementById('avatar');
            const avatarPreview = document.getElementById('avatar-preview');
            const avatarInitials = document.getElementById('avatar-initials');
            const removeCheckbox = document.getElementById('remove_avatar');

            if (avatarInput && avatarPreview && avatarInitials) {
                avatarInput.addEventListener('change', (e) => {
                    const file = e.target.files?.[0];
                    if (file) {
                        avatarPreview.src = URL.createObjectURL(file);
                        avatarPreview.classList.remove('hidden');
                        avatarInitials.classList.add('hidden');
                        if (removeCheckbox) removeCheckbox.checked = false;
                    }
                });
            }

            if (removeCheckbox && avatarPreview && avatarInitials) {
                removeCheckbox.addEventListener('change', (e) => {
                    if (e.target.checked) {
                        avatarPreview.classList.add('hidden');
                        avatarInitials.classList.remove('hidden');
                        if (avatarInput) avatarInput.value = '';
                    } else if (avatarPreview.getAttribute('src')) {
                        avatarPreview.classList.remove('hidden');
                        avatarInitials.classList.add('hidden');
                    }
                });
            }

            const bioInput = document.getElementById('bio');
            const bioCounter = document.getElementById('bio-counter');
            if (bioInput && bioCounter) {
                bioInput.addEventListener('input', () => {
                    bioCounter.textContent = `${bioInput.value.length} / 250`;
                });
            }
        });
    </script>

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
