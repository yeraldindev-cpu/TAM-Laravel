@extends('layouts.app')

@section('title', 'Restablecer contraseña')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pages/login.css') }}">
@endpush

@push('styles')
<style>
    header.header, footer.footer {
        display: none !important;
    }
    main.page-content {
        display: flex !important;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        padding: 0 !important;
        background-color: #f4f6fb;
    }
</style>
@endpush

@section('content')
<script>document.addEventListener('DOMContentLoaded', function(){ document.body.classList.add('login-page-layout'); });</script>

<div class="login-page-layout">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <img src="{{ asset('assets/img/logo.png') }}" alt="TAM Logo" onerror="this.src='{{ asset('assets/img/placeholders/logo.svg') }}'" style="max-height: 50px; background: #0d47a1; padding: 4px; border-radius: 6px;">
                <h1>Restablecer contraseña</h1>
                <p>Usa el código que recibiste para crear una nueva contraseña.</p>
                <p id="resetCountdown" style="margin-top: 8px; font-weight: 700; color: #0d47a1;"></p>
            </div>

            <form action="{{ route('password.update') }}" method="POST" class="auth-form active">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required placeholder="Ingresa tu correo">
                </div>
                <div class="form-group">
                    <label for="code">Código de recuperación</label>
                    <input type="text" id="code" name="code" value="{{ old('code') }}" required minlength="6" maxlength="6" pattern="\d{6}" inputmode="numeric" title="Ingresa un código numérico de 6 dígitos." placeholder="Código de 6 dígitos">
                    <small style="display:block; margin-top:6px; color:#4f5d73; font-size:0.86rem;">
                        Ingresa el código completo de 6 dígitos, incluyendo ceros al inicio.
                    </small>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña nueva</label>
                    <input type="password" id="password" name="password" required minlength="8" pattern="^(?=.*[A-Z])(?=.*[^A-Za-z0-9]).+$" title="Debe tener mínimo 8 caracteres, al menos una mayúscula y un carácter especial." placeholder="Nueva contraseña">
                    <small style="display:block; margin-top:6px; color:#4f5d73; font-size:0.86rem;">
                        Debe tener mínimo 8 caracteres, al menos una letra mayúscula y un carácter especial.
                    </small>
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Confirmar contraseña</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Confirma tu contraseña">
                </div>
                <button type="submit" class="btn-block">Cambiar contraseña</button>

                @if(session('status'))
                    <div class="message success">{{ session('status') }}</div>
                @endif

                @if($errors->any())
                    <div class="message error">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
            </form>

            <p class="auth-switch"><a href="{{ route('login') }}">Volver a iniciar sesión</a></p>
        </div>
    </div>
</div>

@php
    $expiresTs = isset($expiresAt) && $expiresAt ? \Carbon\Carbon::parse($expiresAt)->timestamp : null;
@endphp

@if($expiresTs)
@push('scripts')
<script>
    (function () {
        const endTs = {{ $expiresTs }};
        const label = document.getElementById('resetCountdown');
        if (!label) return;

        function updateCountdown() {
            const now = Math.floor(Date.now() / 1000);
            const remaining = endTs - now;

            if (remaining <= 0) {
                label.textContent = 'El código expiró. Solicita uno nuevo.';
                label.style.color = '#d32f2f';
                return;
            }

            const minutes = Math.floor(remaining / 60);
            const seconds = remaining % 60;
            label.textContent = `El código expira en ${minutes}:${String(seconds).padStart(2, '0')}`;
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);
    })();
</script>
@endpush
@endif
@endsection
