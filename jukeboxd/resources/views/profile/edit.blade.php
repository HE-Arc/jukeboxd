@extends('layouts.app')

@section('title', 'Modifier le profil')

@section('content')
<div class="settings-container">

    <div class="settings-header">
        <h1 class="settings-title">
            Paramètres du compte
        </h1>
        <a href="{{ route('profile') }}" class="nav-link">
            &larr; Retour au profil
        </a>
    </div>

    <section class="card">
        <div class="card-heading">
            <h2 class="card-title">Informations du profil</h2>
            <p class="card-subtitle">Modifiez votre profil</p>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="form-stack">
            @csrf
            @method('PATCH')

            <!-- Avatar -->
            <div>
                <label for="avatar" class="form-label">Photo de profil</label>
                <div class="avatar-field-row">
                    <div class="avatar-circle avatar-circle-sm">
                        <img id="avatar-preview"
                             src="{{ $user->avatar_url ?? '' }}"
                             alt="{{ $user->username }}"
                             class="avatar-img {{ $user->avatar_url ? '' : 'hidden' }}">
                        <span id="avatar-initials" class="avatar-initials {{ $user->avatar_url ? 'hidden' : '' }}">
                            {{ $user->initials }}
                        </span>
                    </div>

                    <div class="avatar-field-controls">
                        <input type="file"
                               id="avatar"
                               name="avatar"
                               accept="image/png,image/jpeg,image/webp"
                               @error('avatar', 'updateProfile') aria-invalid="true" aria-describedby="avatar-error" @enderror
                               class="file-input">

                        @if ($user->avatar_url)
                            <label class="form-checkbox-label form-checkbox-danger">
                                <input type="checkbox" id="remove_avatar" name="remove_avatar" value="1">
                                Supprimer la photo
                            </label>
                        @endif
                    </div>
                </div>
                @error('avatar', 'updateProfile')
                    <p id="avatar-error" class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <x-form-field name="username" label="Nom d'utilisateur" :value="$user->username" bag="updateProfile" required />
            <x-form-field name="email" type="email" label="Adresse e-mail" :value="$user->email" bag="updateProfile" required />

            <!-- Bio -->
            <div>
                <div class="form-label-row">
                    <label for="bio" class="form-label">Bio</label>
                    <span id="bio-counter" aria-live="polite" class="form-counter">{{ mb_strlen(old('bio', $user->bio ?? '')) }} / 250</span>
                </div>
                <textarea id="bio"
                          name="bio"
                          rows="3"
                          maxlength="250"
                          placeholder="Parlez de vos goûts musicaux, artistes préférés..."
                          @error('bio', 'updateProfile') aria-invalid="true" aria-describedby="bio-error" @enderror
                          class="form-textarea">{{ old('bio', $user->bio) }}</textarea>
                @error('bio', 'updateProfile')
                    <p id="bio-error" class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Enregistrer
                </button>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="card-heading">
            <h2 class="card-title">Mot de passe</h2>
            <p class="card-subtitle">Au moins 8 caractères</p>
        </div>

        <form action="{{ route('profile.password') }}" method="POST" class="form-stack">
            @csrf
            @method('PUT')

            <x-form-field name="current_password" type="password" label="Mot de passe actuel" bag="updatePassword" autocomplete="current-password" required />
            <x-form-field name="password" type="password" label="Nouveau mot de passe" bag="updatePassword" autocomplete="new-password" required />
            <x-form-field name="password_confirmation" type="password" label="Confirmer le nouveau mot de passe" bag="updatePassword" autocomplete="new-password" required />

            <div class="form-actions">
                <button type="submit" class="btn btn-dark">
                    Mettre à jour le mot de passe
                </button>
            </div>
        </form>
    </section>

    <section class="card card-danger">
        <div class="card-heading">
            <h2 class="card-title card-title-danger">Supprimer le compte</h2>
            <p class="card-subtitle">
                Une fois votre compte supprimé, toutes vos notes et favoris seront effacés
            </p>
        </div>

        <form action="{{ route('profile.destroy') }}"
              method="POST"
              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ?');"
              class="form-stack">
            @csrf
            @method('DELETE')

            <x-form-field id="delete_password" name="password" type="password" label="Confirmez avec votre mot de passe" bag="deleteAccount" :danger="true" autocomplete="current-password" required />

            <div class="form-actions">
                <button type="submit" class="btn btn-danger">
                    Supprimer mon compte
                </button>
            </div>
        </form>
    </section>

</div>
@endsection
