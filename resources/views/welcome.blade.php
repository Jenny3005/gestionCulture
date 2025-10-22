@extends('layouts.app')

@section('title', 'Trésors Culturels du Bénin - Patrimoine Immateriel')

@section('content')
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Découvrez la Richesse Culturelle du Bénin</h1>
            <p>Explorez les contes, recettes, traditions et langues qui font l'identité de notre patrimoine immatériel</p>
            <div class="hero-actions">
                <a href="" class="btn-primary">Explorer la Culture</a>
                <a href="" class="btn-secondary">Partager un Savoir</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="{{ asset('images/heroes/culture-hero.jpg') }}" alt="Patrimoine culturel béninois">
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2>Notre Patrimoine en Quelques Chiffres</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-book"></i>
                    <h3>+</h3>
                    <p>Contes traditionnels</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-utensils"></i>
                    <h3>+</h3>
                    <p>Recettes culinaires</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-language"></i>
                    <h3>+</h3>
                    <p>Langues nationales</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3></h3>
                    <p>Régions documentées</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Content Section -->
    <section class="recent-content">
        <div class="container">
            <h2>Derniers Contenus Ajoutés</h2>
            <div class="content-grid">
                   <div class="content-card">
                        <img src="" alt="">
                        <div class="card-content">
                            <h3></h3>
                            <p></p>
                            <div class="card-meta">
                                <span class="language">>
                            </div>
                        </div>
                    </div>
             
            </div>
        </div>
    </section>

    <!-- Regions Section -->
    <section class="regions">
        <div class="container">
            <h2>Explorez par Région</h2>
            <div class="regions-grid">
               
                    <div class="region-card">
                        <img src="" alt="">
                        <h3></h3>
                        <p></p>
                    </div>
                
            </div>
        </div>
    </section>
@endsection