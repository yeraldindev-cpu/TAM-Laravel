@extends('layouts.app')

@section('title', 'Verifica tu correo electrónico')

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

    .verification-card {
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 18px 40px rgba(13, 71, 161, 0.08);
        padding: 1.1rem;
        border: 1px solid #e9edf7;
    }
</style>
@endpush

@section('content')
<div class="login-page-layout">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <img src="{{ asset('assets/img/logo.png') }}" alt="TAM Logo" onerror="this.src='{{ asset('assets/img/placeholders/logo.svg') }}'" style="max-height: 50px; background: #0d47a1; padding: 4px; border-radius: 6px;">
                <h1>Verifica tu correo electrónico</h1>
                <p>Hemos enviado un código de verificación al correo registrado.</p>
            </div>

            @if(session('status'))
                <div class="message success" style="margin-bottom: 1rem;">{{ session('status') }}</div>
            @endif

            @if(session('verification_code'))
                <div class="message success" style="margin-bottom: 1rem;">
                    Código temporal de verificación: <strong>{{ session('verification_code') }}</strong>
                </div>
            @endif

            @if($errors->any())
                <div class="message error" style="margin-bottom: 1rem;">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="verification-card">
                <form action="{{ route('verify.post') }}" method="POST" class="auth-form active" id="verificationForm">
                    @csrf
                    <div class="form-group">
                        <label for="code">Código de verificación</label>
                        <input type="text" id="code" name="code" value="{{ old('code') }}" required maxlength="6" inputmode="numeric" pattern="\d{6}" placeholder="Ingresa el código de 6 dígitos">
                    </div>

                    <div class="form-group" style="margin-bottom: 1.2rem;">
                        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
                            <span id="verificationCountdown" style="color:#0d47a1; font-weight:700;">Cargando contador...</span>
                            <button type="submit" class="btn-block" style="width:auto; min-width: 150px; margin-top:0;">Verificar</button>
                        </div>
                    </div>

                    <button type="button" class="btn-block" id="resendButton" style="display:none; margin-top:0.25rem; background:#1976d2;">Reenviar código</button>
                </form>
            </div>

            <form action="{{ route('resend.verification') }}" method="POST" id="resendForm" style="display:none;">
                @csrf
            </form>
        </div>
    </div>
</div>

@php
    $expiresTimestamp = $expiresAt ? \Carbon\Carbon::parse($expiresAt)->timestamp : null;
@endphp

@if($expiresTimestamp)
@push('scripts')
<script>
    (function () {
        const expiresAt = {{ $expiresTimestamp }};
        const attemptsLeft = {{ (int) $attemptsLeft }};
        const countdown = document.getElementById('verificationCountdown');
        const resendButton = document.getElementById('resendButton');
        const resendForm = document.getElementById('resendForm');

        function render() {
            const now = Math.floor(Date.now() / 1000);
            const remaining = Math.max(0, expiresAt - now);

            if (remaining <= 0) {
                countdown.textContent = attemptsLeft > 0
                    ? 'El código expiró. Ya puedes reenviar uno nuevo.'
                    : 'Has alcanzado el límite de intentos de envío de código.';
                resendButton.style.display = attemptsLeft > 0 ? 'block' : 'none';
                return;
            }

            const minutes = Math.floor(remaining / 60);
            const seconds = remaining % 60;
            countdown.textContent = `El código expira en ${minutes}:${String(seconds).padStart(2, '0')}`;
            resendButton.style.display = 'none';
        }

        render();
        const timer = setInterval(() => {
            render();

            const now = Math.floor(Date.now() / 1000);
            if (Math.max(0, expiresAt - now) <= 0) {
                clearInterval(timer);
            }
        }, 1000);

        resendButton.addEventListener('click', function () {
            resendForm.submit();
        });
    })();
</script>
@endpush
@endif
@endsection