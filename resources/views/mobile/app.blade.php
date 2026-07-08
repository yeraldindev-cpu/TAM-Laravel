@extends('layouts.app')

@section('title', 'Aplicación Móvil TAM')

@push('meta')
<meta name="description" content="Descubre la Aplicación Móvil TAM para Android. Compara productos, administra tu carrito y gestiona tu cuenta desde tu celular de forma rápida y segura.">
@endpush

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pages/mobile-app.css') }}?v={{ @filemtime(public_path('assets/css/pages/mobile-app.css')) }}">
@endpush

@section('content')
<section class="mobile-app-page" aria-labelledby="mobile-app-title">
    <div class="mobile-app-hero">
        <div class="mobile-app-hero-content">
            <p class="mobile-app-kicker">Nueva experiencia Android</p>
            <h1 id="mobile-app-title">Aplicación Móvil TAM</h1>
            <p class="mobile-app-description">
                La aplicación móvil de TAM te permitirá acceder a las principales funcionalidades del sistema desde dispositivos Android de forma rápida, intuitiva y segura.
            </p>

            <div class="mobile-app-actions">
                @if($apkAvailable)
                    <a href="{{ asset($apkRelativePath) }}" class="mobile-app-download-btn" download aria-label="Descargar APK de la aplicación móvil TAM">
                        <i class="fas fa-download" aria-hidden="true"></i>
                        Descargar APK
                    </a>
                @else
                    <button type="button" class="mobile-app-download-btn" id="apkComingSoonButton" aria-describedby="apk-coming-soon-message">
                        <i class="fas fa-download" aria-hidden="true"></i>
                        Descargar APK
                    </button>
                @endif
            </div>

            <div class="mobile-app-qr-card">
                <div class="mobile-app-qr-copy">
                    <strong>Escanea el código QR</strong>
                    <span>Abre la descarga de la aplicación desde tu celular Android.</span>
                </div>

                <img
                    src="{{ asset('assets/movil/movil_qr.png') }}"
                    alt="Código QR para descargar la aplicación móvil TAM"
                    loading="lazy"
                >
            </div>

            @if(!$apkAvailable)
                <p class="mobile-app-status" id="apk-coming-soon-message" role="status" aria-live="polite">
                    La aplicación móvil estará disponible muy pronto. Actualmente el equipo de desarrollo se encuentra realizando las últimas mejoras antes de su publicación.
                </p>
            @endif
        </div>

        <article class="mobile-app-preview-card" aria-label="Vista previa de la aplicación móvil TAM">
            <h2>Captura de la aplicación</h2>
            <div class="mobile-app-carousel" data-mobile-carousel>
                <div class="mobile-app-carousel-track" data-mobile-carousel-track>
                    <figure class="mobile-app-carousel-slide is-active" data-mobile-slide>
                        <img src="{{ asset('assets/movil/movilcap.png') }}" alt="Pantalla de inicio de la aplicación móvil TAM" loading="lazy">
                    </figure>
                    <figure class="mobile-app-carousel-slide" data-mobile-slide>
                        <img src="{{ asset('assets/movil/movilcap3.png') }}" alt="Vista del catálogo de portátiles en la aplicación móvil TAM" loading="lazy">
                    </figure>
                    <figure class="mobile-app-carousel-slide" data-mobile-slide>
                        <img src="{{ asset('assets/movil/movilcap6.png') }}" alt="Detalle de producto con opción de agregar al carrito en la aplicación móvil TAM" loading="lazy">
                    </figure>
                    <figure class="mobile-app-carousel-slide" data-mobile-slide>
                        <img src="{{ asset('assets/movil/movilcap4.png') }}" alt="Pantalla de inicio de sesión de la aplicación móvil TAM" loading="lazy">
                    </figure>
                    <figure class="mobile-app-carousel-slide" data-mobile-slide>
                        <img src="{{ asset('assets/movil/movilcap5.png') }}" alt="Pantalla de registro de usuario en la aplicación móvil TAM" loading="lazy">
                    </figure>
                </div>

                <button type="button" class="mobile-app-carousel-btn prev" data-mobile-carousel-prev aria-label="Imagen anterior">
                    <i class="fas fa-chevron-left" aria-hidden="true"></i>
                </button>
                <button type="button" class="mobile-app-carousel-btn next" data-mobile-carousel-next aria-label="Imagen siguiente">
                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                </button>

                <div class="mobile-app-carousel-dots" role="tablist" aria-label="Selector de capturas de la aplicación">
                    <button type="button" class="mobile-app-carousel-dot is-active" data-mobile-carousel-dot aria-label="Ir a imagen 1" aria-current="true"></button>
                    <button type="button" class="mobile-app-carousel-dot" data-mobile-carousel-dot aria-label="Ir a imagen 2"></button>
                    <button type="button" class="mobile-app-carousel-dot" data-mobile-carousel-dot aria-label="Ir a imagen 3"></button>
                    <button type="button" class="mobile-app-carousel-dot" data-mobile-carousel-dot aria-label="Ir a imagen 4"></button>
                    <button type="button" class="mobile-app-carousel-dot" data-mobile-carousel-dot aria-label="Ir a imagen 5"></button>
                </div>
            </div>
        </article>
    </div>

    <section class="mobile-app-section" aria-labelledby="benefits-title">
        <h2 id="benefits-title">Beneficios principales</h2>
        <div class="mobile-app-benefits-grid">
            <article class="mobile-app-benefit-card">
                <i class="fas fa-mobile-alt" aria-hidden="true"></i>
                <p>Explora y compara productos tecnológicos desde tu celular en cualquier momento.</p>
            </article>
            <article class="mobile-app-benefit-card">
                <i class="fas fa-shopping-cart" aria-hidden="true"></i>
                <p>Carrito de compras persistente (los productos permanecen guardados aunque cierres la aplicación).</p>
            </article>
            <article class="mobile-app-benefit-card">
                <i class="fas fa-user-shield" aria-hidden="true"></i>
                <p>Registro seguro con verificación mediante correo electrónico.</p>
            </article>
            <article class="mobile-app-benefit-card">
                <i class="fas fa-user-cog" aria-hidden="true"></i>
                <p>Perfil personalizable con foto, nombre de usuario y contraseña.</p>
            </article>
            <article class="mobile-app-benefit-card">
                <i class="fas fa-stream" aria-hidden="true"></i>
                <p>Navegación por categorías y subcategorías cargadas en tiempo real.</p>
            </article>
            <article class="mobile-app-benefit-card">
                <i class="fas fa-balance-scale" aria-hidden="true"></i>
                <p>Comparador de celulares, portátiles y consolas con especificaciones técnicas.</p>
            </article>
        </div>
    </section>

    <section class="mobile-app-section" aria-labelledby="compatibility-title">
        <h2 id="compatibility-title">Compatibilidad</h2>
        <ul class="mobile-app-compatibility-list">
            <li><i class="fas fa-check-circle" aria-hidden="true"></i> Android 6.0 (API 23) o superior.</li>
            <li><i class="fas fa-check-circle" aria-hidden="true"></i> Compatible con teléfonos Android.</li>
            <li><i class="fas fa-check-circle" aria-hidden="true"></i> Se requiere conexión a Internet para consultar productos, comparar productos, administrar el carrito y realizar procesos de autenticación (inicio de sesión y registro).</li>
        </ul>
    </section>

    <section class="mobile-app-section" aria-labelledby="requirements-title">
        <h2 id="requirements-title">Requisitos mínimos recomendados</h2>
        <div class="mobile-app-table-wrapper" role="region" aria-label="Tabla de requisitos mínimos para Android">
            <table class="mobile-app-requirements-table">
                <thead>
                    <tr>
                        <th scope="col">Característica</th>
                        <th scope="col">Mínimo recomendado</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">Sistema Operativo</th>
                        <td>Android 6.0 o superior</td>
                    </tr>
                    <tr>
                        <th scope="row">Procesador</th>
                        <td>Quad-Core 1.4 GHz o superior</td>
                    </tr>
                    <tr>
                        <th scope="row">Memoria RAM</th>
                        <td>2 GB</td>
                    </tr>
                    <tr>
                        <th scope="row">Almacenamiento libre</th>
                        <td>100 MB</td>
                    </tr>
                    <tr>
                        <th scope="row">Conexión</th>
                        <td>WiFi o datos móviles</td>
                    </tr>
                    <tr>
                        <th scope="row">Resolución recomendada</th>
                        <td>720 x 1280 px o superior</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        const button = document.getElementById('apkComingSoonButton');
        if (button) {
            button.addEventListener('click', function () {
                const message = 'La aplicación móvil estará disponible muy pronto. Actualmente el equipo de desarrollo se encuentra realizando las últimas mejoras antes de su publicación.';
                alert(message);
            });
        }

        const carousel = document.querySelector('[data-mobile-carousel]');
        if (!carousel) {
            return;
        }

        const track = carousel.querySelector('[data-mobile-carousel-track]');
        const slides = Array.from(carousel.querySelectorAll('[data-mobile-slide]'));
        const dots = Array.from(carousel.querySelectorAll('[data-mobile-carousel-dot]'));
        const prevBtn = carousel.querySelector('[data-mobile-carousel-prev]');
        const nextBtn = carousel.querySelector('[data-mobile-carousel-next]');

        if (!track || slides.length === 0) {
            return;
        }

        let currentIndex = 0;
        let autoplayId = null;

        function updateCarousel(index) {
            currentIndex = (index + slides.length) % slides.length;
            track.style.transform = 'translateX(-' + (currentIndex * 100) + '%)';

            slides.forEach(function (slide, idx) {
                slide.classList.toggle('is-active', idx === currentIndex);
            });

            dots.forEach(function (dot, idx) {
                const isActive = idx === currentIndex;
                dot.classList.toggle('is-active', isActive);
                if (isActive) {
                    dot.setAttribute('aria-current', 'true');
                } else {
                    dot.removeAttribute('aria-current');
                }
            });
        }

        function nextSlide() {
            updateCarousel(currentIndex + 1);
        }

        function prevSlide() {
            updateCarousel(currentIndex - 1);
        }

        function startAutoplay() {
            stopAutoplay();
            autoplayId = setInterval(nextSlide, 4500);
        }

        function stopAutoplay() {
            if (autoplayId !== null) {
                clearInterval(autoplayId);
                autoplayId = null;
            }
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                prevSlide();
                startAutoplay();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                nextSlide();
                startAutoplay();
            });
        }

        dots.forEach(function (dot, idx) {
            dot.addEventListener('click', function () {
                updateCarousel(idx);
                startAutoplay();
            });
        });

        carousel.addEventListener('mouseenter', stopAutoplay);
        carousel.addEventListener('mouseleave', startAutoplay);
        carousel.addEventListener('focusin', stopAutoplay);
        carousel.addEventListener('focusout', startAutoplay);

        updateCarousel(0);
        startAutoplay();
    })();
</script>
@endpush
