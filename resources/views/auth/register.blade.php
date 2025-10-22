@extends('layouts.app')

@section('title', 'Inscription - Trésors du Bénin')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1><i class="fas fa-user-plus"></i> Créer un compte</h1>
            <p>Rejoignez notre communauté culturelle</p>
        </div>

        <div class="auth-body">
            <form method="POST" action="{{ route('register.submit') }}">
                @csrf
                {{-- En haut du formulaire --}}
                @if($errors->any())
                <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    <h4>Erreurs de validation :</h4>
                    <ul>
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="form-row">
                    <div class="form-group">
                        <label for="nom">
                            <i class="fas fa-user"></i> Nom
                        </label>
                        <input type="text" id="nom" name="nom"
                            class="form-control @error('nom') error @enderror"
                            value="{{ old('nom') }}"
                            placeholder="Votre nom"
                            required>
                        @error('nom')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="prenom">
                            <i class="fas fa-user"></i> Prénom
                        </label>
                        <input type="text" id="prenom" name="prenom"
                            class="form-control @error('prenom') error @enderror"
                            value="{{ old('prenom') }}"
                            placeholder="Votre prénom"
                            required
                            autofocus>
                        @error('prenom')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                        @enderror
                    </div>


                </div>

                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Adresse email
                    </label>
                    <input type="email" id="email" name="email"
                        class="form-control @error('email') error @enderror"
                        value="{{ old('email') }}"
                        placeholder="votre email "
                        required>
                    @error('email')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="sexe">
                            <i class="fas fa-venus-mars"></i> Sexe
                        </label>
                        <select id="sexe" name="sexe"
                            class="form-control form-control-select @error('sexe') error @enderror"
                            required>
                            <option value="">Choisir...</option>
                            <option value="masculin" {{ old('sexe') == 'masculin' ? 'selected' : '' }}>Masculin</option>
                            <option value="feminin" {{ old('sexe') == 'feminin' ? 'selected' : '' }}>Féminin</option>
                        </select>
                        @error('sexe')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="date_naissance">
                            <i class="fas fa-birthday-cake"></i> Date de naissance
                        </label>
                        <input type="date" id="date_naissance" name="date_naissance"
                            class="form-control @error('date_naissance') error @enderror"
                            value="{{ old('date_naissance') }}"
                            required>
                        @error('date_naissance')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="mot_de_passe">
                        <i class="fas fa-lock"></i> Mot de passe
                    </label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe"
                        class="form-control @error('mot_de_passe') error @enderror"
                        placeholder="Créez un mot de passe sécurisé"
                        required>
                    @error('mot_de_passe')
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="mot_de_passe_confirmation">
                        <i class="fas fa-lock"></i> Confirmer le mot de passe
                    </label>
                    <input type="password" id="mot_de_passe_confirmation" name="mot_de_passe_confirmation"
                        class="form-control"
                        placeholder="Confirmez votre mot de passe"
                        required>
                </div>

                <button type="submit" class="btn-auth">
                    <i class="fas fa-user-plus"></i> Créer mon compte
                </button>

                <div class="auth-links">
                    <p>Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection