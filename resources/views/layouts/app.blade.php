<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Trésors Culturels du Bénin')</title>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    @stack('styles')
</head>

<body>
    <div id="app">
        <!-- Header -->
        <header class="header">
            <nav class="navbar">
                <div class="nav-brand">
                    <img src="{{ asset('images/logo.png') }}" alt="" class="logo">
                    <span>Trésors du Bénin</span>
                </div>

                <ul class="nav-menu">
                    <li><a href="" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Accueil</a>
                    </li>
                    <li><a href="" class="nav-link {{ request()->routeIs('contes.*') ? 'active' : '' }}">Contes &
                            Histoires</a></li>
                    <li><a href=""
                            class="nav-link {{ request()->routeIs('recettes.*') ? 'active' : '' }}">Cuisine
                            Traditionnelle</a></li>
                    <li><a href="" class="nav-link {{ request()->routeIs('regions.*') ? 'active' : '' }}">Régions
                            & Cultures</a></li>
                    <li><a href=""
                            class="nav-link {{ request()->routeIs('contribute') ? 'active' : '' }}">Contribuer</a></li>
                </ul>

                <div class="nav-actions">
                    <select id="languageSelector" class="language-selector">
                        <option value="fr">Français</option>
                        <option value="fon">Fon</option>
                        <option value="yor">Yoruba</option>
                        <option value="gun">Gun</option>
                    </select>

                    @auth
                        <div class="user-menu">
                            <span>{{ Auth::user()->nom }}</span>
                            <div class="user-dropdown">
                                <a href="" class="dropdown-link">
                                    <i class="fas fa-user"></i> Mon Profil
                                </a>
                                <a href="" class="dropdown-link">
                                    <i class="fas fa-book"></i> Mes Contributions
                                </a>
                                <a href="" class="dropdown-link">
                                    <i class="fas fa-heart"></i> Mes Favoris
                                </a>
                                <div class="dropdown-divider"></div>
                                <a href="" class="dropdown-link logout-link"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                                </a>
                                <form id="logout-form" action="" method="POST"
                                    style="display: none;">
                                    @csrf
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="auth-buttons">
                            <a href="{{ route('register') }}" class="btn-register">
                                <i class="fas fa-user-plus"></i> S'inscrire
                            </a>
                            <a href="{{ route('login') }}" class="btn-login">
                                <i class="fas fa-sign-in-alt"></i> Connexion
                            </a>
                        </div>
                    @endauth
                </div>

                <div class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </nav>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="footer">
            <div class="container">
                <div class="footer-content">
                    <div class="footer-section">
                        <h4>Trésors du Bénin</h4>
                        <p>Préservons et valorisons notre patrimoine culturel pour les générations futures.</p>
                    </div>
                    <div class="footer-section">
                        <h4>Navigation</h4>
                        <ul>
                            <li><a href="">Accueil</a></li>
                            <li><a href="">Contes</a></li>
                            <li><a href="">Recettes</a></li>
                            <li><a href="">Régions</a></li>
                        </ul>
                    </div>
                    <div class="footer-section">
                        <h4>Contribuer</h4>
                        <ul>
                            <li><a href="">Partager un savoir</a></li>
                            <li><a href="#">Devenir traducteur</a></li>
                            <li><a href="#">Guide du contributeur</a></li>
                        </ul>
                    </div>
                    <div class="footer-section">
                        <h4>Contact</h4>
                        <p>contact@tresors-benin.bj</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
                <div class="footer-bottom">
                    <p>&copy; {{ date('Y') }} Trésors Culturels du Bénin. Tous droits réservés.</p>
                </div>
            </div>
        </footer>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>

</html>
