<header class="header">
    <div class="header-container">
        <div class="logo">
            <a href="{{ route('home') }}">
                <img src="{{ asset('assets/img/logo.png') }}" alt="TAM Logo" onerror="this.src='{{ asset('assets/img/placeholders/logo.svg') }}'">
            </a>
        </div>

        <div class="search-bar">
            <form action="{{ route('products.index') }}" method="GET">
                <input type="text" name="search" id="searchInput" value="{{ request('search') }}" placeholder="Buscar consolas, laptops, accesorios...">
                <button type="submit" id="searchButton">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>
                    </svg>
                </button>
            </form>
        </div>

        <nav class="main-nav">
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" data-page="index">
                <i class="fas fa-home"></i>
                <span>Inicio</span>
            </a>
            <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}" data-page="catalogo">
                <i class="fas fa-th-large"></i>
                <span>Catálogo</span>
            </a>
            <a href="{{ route('comparador') }}" class="nav-link {{ request()->routeIs('comparador') ? 'active' : '' }}" data-page="comparador">
                <i class="fas fa-balance-scale"></i>
                <span>Comparador</span>
                <span id="navComparatorCount" class="nav-cart-count" style="display:none;">0</span>
            </a>
            <a href="{{ route('cart.index') }}" class="nav-link {{ request()->routeIs('cart.index') ? 'active' : '' }}" data-page="carrito">
                <i class="fas fa-shopping-cart"></i>
                <span>Carrito</span>
                <span id="navCartCount" class="nav-cart-count" data-source="server">{{ $cartCount ?? 0 }}</span>
            </a>
            <a href="{{ route('favorites.index') }}" class="nav-link {{ request()->routeIs('favorites.index') ? 'active' : '' }}" data-page="favoritos">
                <i class="fas fa-heart"></i>
                <span>Favoritos</span>
                <span id="navFavoritesCount" class="nav-cart-count" style="display:none;">0</span>
            </a>
            <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" data-page="contacto">
                <i class="fas fa-phone"></i>
                <span>Contacto</span>
            </a>
        </nav>

        <div class="user-icons">
            @auth
                <a href="{{ route('profile.edit') }}" class="user-profile-link" title="Mi perfil">
                    @if(auth()->user()->foto_perfil)
                        <img class="user-avatar" src="{{ asset(auth()->user()->foto_perfil) }}" alt="Foto de perfil" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
                    @endif
                    <span class="user-avatar-fallback {{ auth()->user()->foto_perfil ? 'avatar-fallback-hidden' : '' }}">{{ strtoupper(substr(auth()->user()->nombre_completo, 0, 1)) }}</span>
                    <span class="user-welcome">Hola, {{ auth()->user()->nombre_completo }}</span>
                    <i class="fas fa-user-gear"></i>
                </a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="user-icon-btn" title="Cerrar sesión">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="user-icon-btn" title="Iniciar sesión">
                    <i class="fas fa-user"></i>
                </a>
            @endauth
        </div>

        <button id="menuToggle" class="menu-toggle">
            <i class="fas fa-bars"></i>
        </button>
    </div>
</header>
