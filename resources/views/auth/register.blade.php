@extends('layouts.app')

@section('title', 'Registro')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pages/login.css') }}?v={{ @filemtime(public_path('assets/css/pages/login.css')) }}">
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
<div class="login-page-layout">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <img src="{{ asset('assets/img/logo.png') }}" alt="TAM Logo" onerror="this.src='{{ asset('assets/img/placeholders/logo.svg') }}'" style="max-height: 50px; background: #0d47a1; padding: 4px; border-radius: 6px;">
                <h1>Registro</h1>
                <p>Crea una cuenta para comenzar</p>
            </div>

            <form action="{{ route('register.post') }}" method="POST" class="auth-form active">
                @csrf
                <div class="form-group">
                    <label for="regNombre">Nombre Completo</label>
                    <input type="text" id="regNombre" name="nombre_completo" value="{{ old('nombre_completo') }}" required placeholder="Tu nombre completo">
                </div>
                <div class="form-group">
                    <label for="regId">Identificación</label>
                    <input type="text" id="regId" name="identificacion" value="{{ old('identificacion') }}" required placeholder="Cédula o ID">
                </div>
                <div class="form-group">
                    <label for="regFecha">Fecha de Nacimiento</label>
                    <input type="date" id="regFecha" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" min="{{ now()->subYears(100)->format('Y-m-d') }}" max="{{ now()->subYears(18)->format('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label for="regEmail">Email</label>
                    <input type="email" id="regEmail" name="email" value="{{ old('email') }}" required placeholder="correo@ejemplo.com">
                </div>
                <div class="form-group">
                    <label for="regUser">Usuario</label>
                    <input type="text" id="regUser" name="user_name" value="{{ old('user_name') }}" required placeholder="Elige un usuario">
                </div>
                <div class="form-group">
                    <label for="regPass">Contraseña</label>
                    <input type="password" id="regPass" name="password" required placeholder="Elige una contraseña">
                    <p style="margin-top:6px; color:#5f6c89; font-size:0.85rem;">Debe tener mínimo 8 caracteres, 1 mayúscula y 1 carácter especial (por ejemplo: *, !, @, #).</p>
                </div>
                <div class="form-group form-check-row">
                    <input type="checkbox" id="regTerms" name="terms" value="1" class="form-check-input" {{ old('terms') ? 'checked' : '' }}>
                    <label for="regTerms" class="form-check-label">
                        Acepto los
                        <a href="{{ route('terms') }}" target="_blank" rel="noopener noreferrer">Términos y Condiciones</a>
                        para crear mi cuenta.
                    </label>
                </div>
                @include('partials.auth.captcha')
                <button type="submit" class="btn-block">Registrarse</button>
                @if($errors->any())
                    <div class="message error">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
            </form>

            <p class="auth-switch">¿Ya tienes cuenta? <a href="{{ route('login') }}">Iniciar sesión</a></p>
        </div>
    </div>
</div>
@endsection
