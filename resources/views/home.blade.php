@extends('layouts.app')

@section('title', 'Inicio')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pages/home.css') }}">
@endpush

@section('content')
<section class="carousel-container">
    <div class="carousel-track" id="carouselTrack">
        <div class="carousel-slide">
            <img src="{{ asset('assets/img/banner2.png') }}" alt="PS5" onerror="this.src='{{ asset('assets/img/placeholders/banner.svg') }}'">
            <div class="carousel-caption">
                <h2>PlayStation 5</h2>
                <p>Sumérgete en mundos con un nivel de realismo sin precedentes. La nueva generación ya está aquí.</p>
                <a href="{{ route('products.index') }}" class="btn btn-hero">Ver Consolas</a>
            </div>
        </div>
        <div class="carousel-slide">
            <img src="{{ asset('assets/img/banner1.png') }}" alt="Lenovo" onerror="this.src='{{ asset('assets/img/placeholders/banner.svg') }}'">
            <div class="carousel-caption">
                <h2>Lenovo IdeaCentre</h2>
                <p>Potencia y diseño elegante para tu hogar u oficina. Rendimiento que inspira.</p>
                <a href="{{ route('products.index') }}" class="btn btn-hero">Ver Computadores</a>
            </div>
        </div>
    </div>
    <div class="carousel-buttons">
        <button class="carousel-button prev-button" aria-label="Anterior">‹</button>
        <button class="carousel-button next-button" aria-label="Siguiente">›</button>
    </div>
    <div class="carousel-dots" id="carouselDots"></div>
</section>

<section class="features-section">
    <div class="feature-item">
        <div class="feature-icon"><i class="fas fa-truck"></i></div>
        <div class="feature-text"><h4>Envío Gratis</h4><p>En pedidos > $200k</p></div>
    </div>
    <div class="feature-item">
        <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
        <div class="feature-text"><h4>Garantía Segura</h4><p>12 meses directa</p></div>
    </div>
    <div class="feature-item">
        <div class="feature-icon"><i class="fas fa-credit-card"></i></div>
        <div class="feature-text"><h4>Pago Flexible</h4><p>Tarjetas, PSE, Efectivo</p></div>
    </div>
    <div class="feature-item">
        <div class="feature-icon"><i class="fas fa-headset"></i></div>
        <div class="feature-text"><h4>Soporte 24/7</h4><p>Atención experta</p></div>
    </div>
</section>

<section class="featured-products">
    <h2>Productos destacados</h2>
    @if(session('success'))
        <div class="home-alert success auto-dismiss-alert" data-auto-dismiss="5000">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="home-alert error auto-dismiss-alert" data-auto-dismiss="5000">{{ session('error') }}</div>
    @endif
    <div class="products-grid">
        @forelse($featuredProducts as $product)
            <article class="product-card">
                <img src="{{ asset($product->imagen ?: 'assets/img/placeholders/producto.svg') }}" alt="{{ $product->nombre }}">
                <h3>{{ $product->nombre }}</h3>
                <p><span class="price">${{ number_format($product->precio, 0, ',', '.') }}</span></p>
                <div class="product-card-actions">
                    <a href="{{ route('products.show', $product) }}" class="availability">Ver detalle</a>
                    @auth
                        <form action="{{ route('cart.add') }}" method="POST" class="inline-cart-form">
                            @csrf
                            <input type="hidden" name="producto_id" value="{{ $product->id }}">
                            <button type="submit" class="quick-buy-btn">Agregar al carrito</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="quick-buy-btn">Inicia sesión para comprar</a>
                    @endauth
                </div>
            </article>
        @empty
            <p>No se encontraron productos destacados.</p>
        @endforelse
    </div>
    <div class="section-footer">
        <a href="{{ route('products.index') }}" class="view-all-link">Ver todo el catálogo <i class="fas fa-arrow-right"></i></a>
    </div>
</section>
@endsection
