@extends('layouts.app')

@section('title', 'Contacto')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pages/contacto.css') }}?v={{ @filemtime(public_path('assets/css/pages/contacto.css')) }}">
@endpush

@section('content')
<section class="contacto-hero">
    <h1>¿Cómo podemos ayudarte con TAM?</h1>
    <p>Puedes comunicarte con el equipo de TAM para resolver dudas, recibir soporte o realizar consultas sobre la plataforma.</p>
</section>

<section class="contacto-container">
    <div class="contact-info">
        <div class="info-item">
            <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
            <h3>Ubicación</h3>
            <p>SENA – Centro de Electricidad y Automatización Industrial (CEAI) – Salomia, Cali, Valle del Cauca, Colombia.</p>
        </div>
        <div class="info-item">
            <div class="info-icon"><i class="fas fa-phone"></i></div>
            <h3>Teléfono</h3>
            <p>3332401106<br>Disponible Lun-Vie 8:00 a.m. - 6:00 p.m.</p>
        </div>
        <div class="info-item">
            <div class="info-icon"><i class="fas fa-envelope"></i></div>
            <h3>Email</h3>
            <p>tam.soporte.gestion@gmail.com</p>
        </div>
        <div class="info-item">
            <div class="info-icon"><i class="fas fa-clock"></i></div>
            <h3>Horario</h3>
            <p>Lunes - Viernes: 8:00 a.m. - 6:00 p.m.<br>Sábado: 10:00 a.m. - 4:00 p.m.</p>
        </div>
    </div>

    <div class="contact-form-section">
        <h2>Escríbenos sobre TAM</h2>
        <form id="contactForm" class="contact-form">
            <div class="form-group">
                <label for="nombre">Nombre Completo *</label>
                <input type="text" id="nombre" name="nombre" required placeholder="Tu nombre">
            </div>
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required placeholder="tu@email.com">
            </div>
            <div class="form-group">
                <label for="asunto">Asunto *</label>
                <input type="text" id="asunto" name="asunto" required placeholder="¿Sobre qué es tu mensaje?">
            </div>
            <div class="form-group">
                <label for="mensaje">Mensaje *</label>
                <textarea id="mensaje" name="mensaje" rows="6" required placeholder="Cuéntanos más..."></textarea>
            </div>
            <button type="submit" class="btn-submit">Enviar Mensaje</button>
            <p id="contactMessage" class="message"></p>
        </form>
    </div>
</section>

<section class="map-section">
    <h2>Ubicación de TAM</h2>
    <div id="map" class="contact-map">
        <iframe src="https://www.google.com/maps?q=SENA%20Salomia%20CEAI%20Cali&output=embed" style="width: 100%; height: 400px; border-radius: 8px; border: none;" allowfullscreen="" loading="lazy"></iframe>
    </div>
</section>

@push('scripts')
<script>
    document.getElementById('contactForm')?.addEventListener('submit', function(e) {
        e.preventDefault();

        const nombre = document.getElementById('nombre').value.trim();
        const email = document.getElementById('email').value.trim();
        const asunto = document.getElementById('asunto').value.trim();
        const mensaje = document.getElementById('mensaje').value.trim();
        const msg = document.getElementById('contactMessage');

        if (!nombre || !email || !asunto || !mensaje) {
            msg.className = 'message error';
            msg.textContent = 'Por favor completa todos los campos';
            return;
        }

        msg.className = 'message success';
        msg.textContent = 'Mensaje enviado correctamente. Nos pondremos en contacto pronto.';
        this.reset();
    });
</script>
@endpush
@endsection
