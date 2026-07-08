@extends('layouts.app')

@section('title', 'Recuperar contraseña')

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
<script>document.addEventListener('DOMContentLoaded', function(){ document.body.classList.add('login-page-layout'); });</script>

<div class="login-page-layout">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <img src="{{ asset('assets/img/logo.png') }}" alt="TAM Logo" onerror="this.src='{{ asset('assets/img/placeholders/logo.svg') }}'" style="max-height: 50px; background: #0d47a1; padding: 4px; border-radius: 6px;">
                <h1>Recuperar contraseña</h1>
                <p>Ingresa tu correo para recibir un código de recuperación.</p>
            </div>

            <form action="{{ route('password.email') }}" method="POST" class="auth-form active">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="Ingresa tu correo">
                </div>
                @include('partials.auth.captcha')
                <button type="submit" class="btn-block">Enviar código</button>

                @if(session('status'))
                    <div class="message success">{{ session('status') }}</div>
                @endif

                @if(session('reset_code'))
                    <div class="message success">Tu código de recuperación es: <strong>{{ session('reset_code') }}</strong></div>
                @endif

                @error('email')
                    <div class="message error">{{ $message }}</div>
                @enderror
            </form>

            <p class="auth-switch">¿Ya tienes código? <a href="{{ route('password.reset') }}">Restablecer contraseña</a></p>
            <p class="auth-switch"><a href="{{ route('login') }}">Volver a iniciar sesión</a></p>
        </div>
    </div>
</div>
@endsection
