@extends('layouts.app')

@section('title', 'Login')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pages/login.css') }}?v={{ @filemtime(public_path('assets/css/pages/login.css')) }}">
@endpush

@push('styles')
<style>
    /* Ocultar header y footer solo en la página de login */
    header.header, footer.footer {
        display: none !important;
    }
    /* Asegurar el centrado del contenido de la página */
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
                <h1>Bienvenido</h1>
                <p>Inicia sesión para continuar</p>
            </div>

            <form action="{{ route('login.post') }}" method="POST" class="auth-form active">
                @csrf
                <div class="form-group">
                    <label for="loginUser">Usuario</label>
                    <input type="text" id="loginUser" name="username" value="{{ old('username') }}" required placeholder="Ingresa tu usuario">
                </div>
                <div class="form-group">
                    <label for="loginPass">Contraseña</label>
                    <input type="password" id="loginPass" name="password" required placeholder="Ingresa tu contraseña">
                </div>
                @include('partials.auth.captcha')
                <button type="submit" class="btn-block">Ingresar</button>
                <a href="{{ route('password.request') }}" class="forgot-password-link">¿Olvidaste tu contraseña?</a>
                <a href="{{ route('terms') }}" class="forgot-password-link" style="display:block;margin-top:8px;">Términos y condiciones</a>
                @if(session('status'))
                    <div class="message success">{{ session('status') }}</div>
                @endif
                @if($errors->has('username'))
                    <div class="message error">{{ $errors->first('username') }}</div>
                @endif
            </form>

            <p class="auth-switch">¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate</a></p>
        </div>
    </div>
</div>
@endsection
