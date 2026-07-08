@extends('layouts.app')

@section('title', 'Mis pedidos')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pages/pedidos.css') }}?v={{ @filemtime(public_path('assets/css/pages/pedidos.css')) }}">
@endpush

@section('content')
<div class="orders-page">
    <div class="orders-hero">
        <div>
            <h1>Todos mis pedidos</h1>
            <p>Consulta el estado actual, el detalle completo y el progreso de cada compra.</p>
        </div>
        <a href="{{ route('orders.history') }}" class="btn btn-secondary">Ver historial finalizado</a>
    </div>

    @if($pedidos->isEmpty())
        <div class="empty-page">
            <p>No tienes pedidos registrados todavía.</p>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Ver productos</a>
        </div>
    @else
        <div class="orders-list">
            @foreach($pedidos as $pedido)
                <article class="order-card">
                    <div class="order-header">
                        <div>
                            <strong>Pedido #{{ $pedido->id }}</strong>
                            <p>Factura: {{ $pedido->cod_factura }}</p>
                        </div>
                        <div class="order-meta">
                            <span>{{ $pedido->fecha->format('d/m/Y') }}</span>
                            <span>Total: ${{ number_format($pedido->valor, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    @php($currentStep = collect($pedido->timeline)->firstWhere('estado', $pedido->estado_actual))
                    <div class="order-status-row">
                        <span class="order-status-badge status-{{ \Illuminate\Support\Str::slug($pedido->estado_actual) }}">{{ $pedido->estado_actual }}</span>
                        <p>{{ $currentStep['descripcion'] ?? \App\Models\Pedido::descripcionEstado($pedido->estado_actual) }}</p>
                    </div>
                    <div class="order-actions">
                        <a href="{{ route('orders.show', $pedido) }}" class="btn btn-primary">Ver detalles</a>
                    </div>
                </article>
            @endforeach
        </div>

        @if($pedidos->hasPages())
            <nav class="catalog-pagination orders-pagination" aria-label="Paginación de pedidos">
                @if($pedidos->onFirstPage())
                    <span class="pagination-btn is-disabled">Anterior</span>
                @else
                    <a href="{{ $pedidos->previousPageUrl() }}" class="pagination-btn">Anterior</a>
                @endif

                @foreach(range(1, $pedidos->lastPage()) as $page)
                    <a href="{{ $pedidos->url($page) }}" class="pagination-btn {{ $page === $pedidos->currentPage() ? 'is-active' : '' }}">{{ $page }}</a>
                @endforeach

                @if($pedidos->hasMorePages())
                    <a href="{{ $pedidos->nextPageUrl() }}" class="pagination-btn">Siguiente</a>
                @else
                    <span class="pagination-btn is-disabled">Siguiente</span>
                @endif
            </nav>
        @endif
    @endif
</div>
@endsection