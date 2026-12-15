@extends('layouts.app')

@section('title', 'Modifier le profil')

@section('content')
<div class="max-w-2xl mx-auto py-4 space-y-6">

    <div class="flex flex-wrap items-center justify-between gap-2">
        <h1 class="text-2xl sm:text-3xl font-light text-ink tracking-tight">
            Paramètres du compte
        </h1>
        <a href="{{ route('profile') }}" class="text-sm font-medium text-muted hover:text-accent transition-colors">
            &larr; Retour au profil
        </a>
    </div>

    <section class="bg-surface p-6 sm:p-8 rounded-2xl shadow-xs border border-edge">
        <div class="mb-5">
            <h2 class="text-lg font-bold text-ink">Informations du profil</h2>
            <p class="text-xs text-muted mt-1">Modifiez votre profil</p>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PATCH')

            <!-- Avatar -->
            <div>
                <label for="avatar" class="block text-sm font-medium text-muted mb-2">Photo de profil</label>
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
                               @error('avatar', 'updateProfile') aria-invalid="true" aria-describedby="avatar-error" @enderror
                               class="block w-full text-xs text-muted file:mr-3 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-subtle file:text-ink hover:file:bg-elevated file:cursor-pointer cursor-pointer">

                        @if ($user->avatar_url)
                            <label class="inline-flex items-center gap-2 text-xs text-danger cursor-pointer">
                                <input type="checkbox" id="remove_avatar" name="remove_avatar" value="1" class="rounded border-edge-strong">
                                Supprimer la photo
                            </label>
                        @endif
                    </div>
                </div>
                @error('avatar', 'updateProfile')
                    <p id="avatar-error" class="text-xs text-danger mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="username" class="block text-sm font-medium text-muted mb-1">Nom d'utilisateur (3 caractères minimum)</label>
                <input type="text"
                       id="username"
                       name="username"
                       value="{{ old('username', $user->username) }}"
                       required
                       minlength="3"
                       maxlength="50"
                       @error('username', 'updateProfile') aria-invalid="true" aria-describedby="username-error" @enderror
                       class="w-full px-4 py-2 rounded-xl bg-page text-ink border border-edge-strong text-sm focus:outline-hidden focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all">
                @error('username', 'updateProfile')
                    <p id="username-error" class="text-xs text-danger mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-muted mb-1">Adresse e-mail</label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email', $user->email) }}"
                       required
                       @error('email', 'updateProfile') aria-invalid="true" aria-describedby="email-error" @enderror
                       class="w-full px-4 py-2 rounded-xl bg-page text-ink border border-edge-strong text-sm focus:outline-hidden focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all">
                @error('email', 'updateProfile')
                    <p id="email-error" class="text-xs text-danger mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Bio -->
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="bio" class="block text-sm font-medium text-muted">Bio</label>
                    <span id="bio-counter" aria-live="polite" class="text-xs text-faint">{{ mb_strlen(old('bio', $user->bio ?? '')) }} / 250</span>
                </div>
                <textarea id="bio"
                          name="bio"
                          rows="3"
                          maxlength="250"
                          placeholder="Parlez de vos goûts musicaux, artistes préférés..."
                          @error('bio', 'updateProfile') aria-invalid="true" aria-describedby="bio-error" @enderror
                          class="w-full px-4 py-2 rounded-xl bg-page text-ink placeholder-faint border border-edge-strong text-sm focus:outline-hidden focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all resize-none">{{ old('bio', $user->bio) }}</textarea>
                @error('bio', 'updateProfile')
                    <p id="bio-error" class="text-xs text-danger mt-1">{{ $message }}</p>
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

    <section class="bg-surface p-6 sm:p-8 rounded-2xl shadow-xs border border-edge">
        <div class="mb-5">
            <h2 class="text-lg font-bold text-ink">Mot de passe</h2>
            <p class="text-xs text-muted mt-1">Au moins 8 caractères</p>
        </div>

        <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-sm font-medium text-muted mb-1">Mot de passe actuel</label>
                <input type="password"
                       id="current_password"
                       name="current_password"
                       autocomplete="current-password"
                       required
                       @error('current_password', 'updatePassword') aria-invalid="true" aria-describedby="current-password-error" @enderror
                       class="w-full px-4 py-2 rounded-xl bg-page text-ink border border-edge-strong text-sm focus:outline-hidden focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all">
                @error('current_password', 'updatePassword')
                    <p id="current-password-error" class="text-xs text-danger mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-muted mb-1">Nouveau mot de passe</label>
                <input type="password"
                       id="password"
                       name="password"
                       autocomplete="new-password"
                       required
                       @error('password', 'updatePassword') aria-invalid="true" aria-describedby="password-error" @enderror
                       class="w-full px-4 py-2 rounded-xl bg-page text-ink border border-edge-strong text-sm focus:outline-hidden focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all">
                @error('password', 'updatePassword')
                    <p id="password-error" class="text-xs text-danger mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-muted mb-1">Confirmer le nouveau mot de passe</label>
                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       autocomplete="new-password"
                       required
                       class="w-full px-4 py-2 rounded-xl bg-page text-ink border border-edge-strong text-sm focus:outline-hidden focus:border-brand-green focus:ring-2 focus:ring-brand-green/20 transition-all">
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="py-2.5 px-6 rounded-full bg-ink text-page font-semibold text-sm hover:opacity-90 transition-all cursor-pointer shadow-xs">
                    Mettre à jour le mot de passe
                </button>
            </div>
        </form>
    </section>

    <section class="bg-surface p-6 sm:p-8 rounded-2xl shadow-xs border border-rose-500/30">
        <div class="mb-5">
            <h2 class="text-lg font-bold text-danger">Supprimer le compte</h2>
            <p class="text-xs text-muted mt-1">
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
                <label for="delete_password" class="block text-sm font-medium text-muted mb-1">Confirmez avec votre mot de passe</label>
                <input type="password"
                       id="delete_password"
                       name="password"
                       autocomplete="current-password"
                       required
                       @error('password', 'deleteAccount') aria-invalid="true" aria-describedby="delete-password-error" @enderror
                       class="w-full px-4 py-2 rounded-xl bg-page text-ink border border-edge-strong text-sm focus:outline-hidden focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 transition-all">
                @error('password', 'deleteAccount')
                    <p id="delete-password-error" class="text-xs text-danger mt-1">{{ $message }}</p>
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
