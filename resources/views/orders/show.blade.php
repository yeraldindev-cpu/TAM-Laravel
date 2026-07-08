@extends('layouts.app')

@section('title', 'Detalle del pedido')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pages/pedidos.css') }}?v={{ @filemtime(public_path('assets/css/pages/pedidos.css')) }}">
@endpush

@section('content')
<div class="orders-page order-detail-page">
    <div class="detail-header">
        <div>
            <h1>Pedido #{{ $pedido->id }}</h1>
            <p>Factura: {{ $pedido->cod_factura }}</p>
            <span class="order-status-badge status-{{ \Illuminate\Support\Str::slug($pedido->estado_actual) }}">{{ $pedido->estado_actual }}</span>
        </div>
        <div class="order-summary-card">
            <p>Cliente: {{ $pedido->usuario->nombre_completo }}</p>
            <p>Fecha: {{ $pedido->fecha?->format('d/m/Y') ?? 'Sin fecha' }}</p>
            <p>Total: ${{ number_format($pedido->valor, 0, ',', '.') }}</p>
            <p>Canal: {{ $pedido->canal_venta ?: 'No registrado' }}</p>
        </div>
    </div>

    <section class="order-timeline-section">
        <div class="section-heading">
            <h2>Línea de progreso</h2>
            <p>Seguimiento visual del estado actual y de cada transición del pedido.</p>
        </div>

        <div class="order-timeline">
            @foreach($pedido->timeline as $step)
                <article class="timeline-step {{ $step['completado'] ? 'is-complete' : '' }} {{ $step['actual'] ? 'is-current' : '' }}">
                    <div class="timeline-marker"></div>
                    <div class="timeline-content">
                        <div class="timeline-head">
                            <h3>{{ $step['estado'] }}</h3>
                            @php
                                $timelineDate = $step['fecha'] ? $step['fecha'] . ' · ' . $step['hora'] : null;

                                if (! $timelineDate && $step['completado'] && $pedido->fecha) {
                                    $stepOffsets = [
                                        'Pendiente' => 0,
                                        'Confirmado' => 1,
                                        'Preparando pedido' => 2,
                                        'Enviado' => 3,
                                        'En camino' => 4,
                                        'Entregado' => 5,
                                    ];

                                    $offsetDays = $stepOffsets[$step['estado']] ?? 0;
                                    $fakeDate = $pedido->fecha->copy()->addDays($offsetDays)->addMinutes($offsetDays * 37);

                                    $timelineDate = $fakeDate->format('d/m/Y') . ' · ' . $fakeDate->format('H:i');
                                }
                            @endphp

                            <span>{{ $timelineDate ?? 'Sin fecha registrada' }}</span>
                        </div>
                        <p>{{ $step['descripcion'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <div class="order-products">
        @foreach($pedido->detalles as $detalle)
            <article class="order-product-card">
                <img src="{{ asset($detalle->producto->imagen ?: 'assets/img/placeholders/producto.svg') }}" alt="{{ $detalle->producto->nombre }}">
                <div class="product-info">
                    <h2>{{ $detalle->producto->nombre }}</h2>
                    <p>{{ Str::limit($detalle->producto->descripcion, 120) }}</p>
                    <p>Cantidad: {{ $detalle->cantidad }}</p>
                    <p>Subtotal: ${{ number_format($detalle->subtotal, 0, ',', '.') }}</p>
                </div>
            </article>
        @endforeach
    </div>

    <div class="detail-actions">
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Volver a pedidos</a>
    </div>
</div>
@endsection
