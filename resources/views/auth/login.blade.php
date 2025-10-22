@extends('layouts.app')

@section('title', 'Connexion - Trésors du Bénin')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1><i class="fas fa-sign-in-alt"></i> Connexion</h1>
            <p>Accédez à votre compte</p>
        </div>
        
        <div class="auth-body">
            @if ($errors->any())
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    Identifiants incorrects. Veuillez réessayer.
                </div>
            @endif

            @if (session('status'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf
                
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Adresse email
                    </label>
                    <input type="email" id="email" name="email" 
                           class="form-control @error('email') error @enderror" 
                           value="{{ old('email') }}" 
                           placeholder="votre@email.com" 
                           required 
                           autofocus>
                    @error('email')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> Mot de passe
                    </label>
                    <input type="password" id="password" name="password" 
                           class="form-control @error('password') error @enderror" 
                           placeholder="Votre mot de passe" 
                           required>
                    @error('password')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-options">
                    <div class="checkbox-group">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Se souvenir de moi</label>
                    </div>
                    
                    <div class="forgot-password">
                        <a href="">Mot de passe oublié ?</a>
                    </div>
                </div>
                
                <button type="submit" class="btn-auth">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </button>
                <div class="auth-links">
                    <p>Pas encore de compte ? <a href="{{ route('register') }}">S'inscrire</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection