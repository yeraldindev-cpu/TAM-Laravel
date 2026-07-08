@extends('layouts.app')

@section('title', 'Pago exitoso')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pages/checkout.css') }}?v={{ @filemtime(public_path('assets/css/pages/checkout.css')) }}">
@endpush

@section('content')
<div class="checkout-page">
    <section class="checkout-success">
        <div class="badge">Pago aprobado</div>
        <h1>¡Compra confirmada!</h1>
        <p>Tu pago simulado fue procesado correctamente y el pedido quedó registrado.</p>

        <div class="success-grid">
            <article>
                <h3>Resumen</h3>
                <p><strong>Pedido:</strong> #{{ $payment['order_id'] }}</p>
                <p><strong>Factura:</strong> {{ $payment['invoice'] }}</p>
                <p><strong>Total:</strong> ${{ number_format($payment['amount'], 0, ',', '.') }}</p>
                <p><strong>Método:</strong> {{ strtoupper($payment['method']) }}</p>
                <p><strong>Autorización:</strong> {{ $payment['auth_code'] }}</p>
                <p><strong>Correo:</strong> {{ $payment['email'] }}</p>
            </article>
        </div>

        <div class="success-actions">
            <a href="{{ route('products.index') }}" class="btn-outline">Seguir comprando</a>
            <a href="{{ route('home') }}" class="btn-solid">Volver al inicio</a>
        </div>
    </section>
</div>
@endsection
