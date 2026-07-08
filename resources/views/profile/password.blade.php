@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/profile.css') }}?v={{ @filemtime(public_path('assets/css/pages/profile.css')) }}">
@endpush

@section('title', 'Cambiar contraseña')

@section('content')
<div class="profile-page">
    <section class="profile-hero">
        <div>
            <p class="profile-kicker">Módulo de seguridad</p>
            <h1>Cambiar contraseña</h1>
            <p class="profile-subtitle">Actualiza tu clave en una pantalla separada para una experiencia más limpia.</p>
        </div>
    </section>

    @if(session('password_status'))
        <div class="profile-alert success">{{ session('password_status') }}</div>
    @endif

    <div class="profile-grid password-grid">
        <section class="profile-card">
            <div class="card-header">
                <h2>Nueva contraseña</h2>
                <p>Debe tener al menos 8 caracteres, una mayúscula y un carácter especial.</p>
            </div>

            <form action="{{ route('profile.password') }}" method="POST" class="profile-form">
                @csrf
                @method('PUT')

                <div class="form-grid one-column">
                    <label>
                        <span>Contraseña actual</span>
                        <input type="password" name="current_password" required>
                        @error('current_password')<small>{{ $message }}</small>@enderror
                    </label>

                    <label>
                        <span>Nueva contraseña</span>
                        <input type="password" name="password" required>
                        @error('password')<small>{{ $message }}</small>@enderror
                    </label>

                    <label>
                        <span>Confirmar nueva contraseña</span>
                        <input type="password" name="password_confirmation" required>
                    </label>
                </div>

                @include('partials.auth.captcha')

                <div class="form-actions split-actions">
                    <a href="{{ route('profile.edit') }}" class="ghost-btn">Volver al perfil</a>
                    <button type="submit" class="secondary-btn">Actualizar contraseña</button>
                </div>
            </form>
        </section>
    </div>
</div>
@endsection