@extends('layouts.app')

@section('title', $producto->nombre)

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pages/product-detail.css') }}?v={{ @filemtime(public_path('assets/css/pages/product-detail.css')) }}">
@endpush

@section('content')
<div class="product-detail-page">
    <div class="product-detail-card">
        <div class="product-detail-image">
            <img src="{{ asset($producto->imagen ?: 'assets/img/placeholders/producto.svg') }}" alt="{{ $producto->nombre }}">
        </div>

        <div class="product-detail-info">
            <h1>{{ $producto->nombre }}</h1>
            <p class="product-category">{{ optional(optional($producto->subcategoria)->categoria)->descripcion ?? 'Categoría sin asignar' }}</p>
            <p class="product-description product-description-featured">{{ $producto->descripcion }}</p>
            <div class="product-price">${{ number_format($producto->precio, 0, ',', '.') }}</div>
            @php
                $summary = $producto->rating_summary ?? [
                    'average' => 0.0,
                    'count' => 0,
                    'distribution' => [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0],
                ];
            @endphp
            <div class="product-rating-summary" aria-label="Calificación promedio del producto">
                <div class="stars" aria-hidden="true">
                    @for($i = 1; $i <= 5; $i++)
                        <span class="star {{ $i <= round($summary['average']) ? 'filled' : '' }}">★</span>
                    @endfor
                </div>
                <span class="rating-text">{{ number_format($summary['average'], 1) }} · {{ $summary['count'] }} {{ $summary['count'] === 1 ? 'valoración' : 'valoraciones' }}</span>
            </div>

            @if(($summary['count'] ?? 0) > 0)
                <div class="rating-distribution" aria-label="Distribución de calificaciones">
                    @foreach($summary['distribution'] as $star => $count)
                        @php
                            $percentage = ($summary['count'] ?? 0) > 0
                                ? round(($count / $summary['count']) * 100)
                                : 0;
                        @endphp
                        <div class="rating-distribution-row">
                            <span class="rating-distribution-label">{{ $star }}★</span>
                            <div class="rating-distribution-bar" aria-hidden="true">
                                <span style="width: {{ $percentage }}%"></span>
                            </div>
                            <span class="rating-distribution-count">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            @if(Auth::check())
                @php
                    $userRating = $producto->userRatingFor(auth()->id());
                @endphp
                @if($producto->canBeRatedBy(auth()->id()))
                    <form action="{{ route('products.ratings.store', $producto) }}" method="POST" class="rating-form rating-form-compact">
                        @csrf
                        <span class="rating-form-title">Califica este producto</span>

                        <div class="rating-control-row">
                            <div class="rating-stars-input" aria-label="Selecciona una calificación">
                                @for($i = 5; $i >= 1; $i--)
                                    <input
                                        type="radio"
                                        id="rating-{{ $i }}"
                                        name="puntuacion"
                                        value="{{ $i }}"
                                        {{ (int) optional($userRating)->puntuacion === $i || (! optional($userRating)->puntuacion && $i === 5) ? 'checked' : '' }}
                                    >
                                    <label for="rating-{{ $i }}" title="{{ $i }} estrella{{ $i === 1 ? '' : 's' }}">★</label>
                                @endfor
                            </div>

                            <button type="submit" class="rating-submit-btn" aria-label="Guardar calificación" title="Guardar calificación">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                @else
                    <div class="rating-hint">Solo puedes calificar productos que hayas comprado.</div>
                @endif
            @else
                <div class="rating-hint">Inicia sesión para calificar este producto.</div>
            @endif

            @if((int) $producto->stock > 0)
                <form id="addToCartForm" action="{{ route('cart.add') }}" method="POST" class="add-to-cart-form">
                    @csrf
                    <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                    <div class="quantity-row">
                        <label for="cantidad">Cantidad</label>
                        <input type="number" id="cantidad" name="cantidad" value="1" min="1" max="{{ max($producto->stock, 1) }}">
                    </div>
                </form>

                <div class="product-flow-actions">
                    <button type="submit" form="addToCartForm" class="btn btn-primary">Agregar al carrito</button>
                    <a href="{{ route('cart.index') }}" class="btn btn-secondary">Ir al carrito</a>
                    <a href="{{ route('products.index') }}" class="btn btn-ghost">Seguir comprando</a>
                </div>
            @else
                <div class="alert error">SIN STOCK. Este producto no puede comprarse en este momento.</div>
            @endif

            @if(session('success'))
                <div class="alert success auto-dismiss-alert" data-auto-dismiss="5000">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert error auto-dismiss-alert" data-auto-dismiss="5000">{{ session('error') }}</div>
            @endif

            <div class="product-meta">
                <p><strong>Stock:</strong> {{ $producto->stock ?? 'No disponible' }}</p>
                <p><strong>SKU:</strong> {{ $producto->id }}</p>
            </div>
        </div>
    </div>

    <section class="product-specs">
        <h2>Especificaciones técnicas</h2>

        @php
            $rawSpecs = $producto->caracteristicas_tecnicas;
            $parsedSpecs = [];

            if (is_string($rawSpecs) && trim($rawSpecs) !== '') {
                $decodedSpecs = json_decode($rawSpecs, true);

                if (json_last_error() === JSON_ERROR_NONE && is_array($decodedSpecs)) {
                    foreach ($decodedSpecs as $specKey => $specValue) {
                        $label = ucwords(str_replace('_', ' ', (string) $specKey));
                        $value = is_array($specValue)
                            ? implode(', ', array_map('strval', $specValue))
                            : (string) $specValue;

                        if ($label !== '' && trim($value) !== '') {
                            $parsedSpecs[] = ['label' => $label, 'value' => $value];
                        }
                    }
                }
            }
        @endphp

        @if(empty($rawSpecs))
            <p>No se han subido especificaciones técnicas para este producto.</p>
        @elseif(!empty($parsedSpecs))
            <dl class="product-specs-grid" aria-label="Ficha técnica del producto">
                @foreach($parsedSpecs as $spec)
                    <div class="spec-item">
                        <dt>{{ $spec['label'] }}</dt>
                        <dd>{{ $spec['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        @else
            <div class="product-specs-text">{!! nl2br(e($rawSpecs)) !!}</div>
        @endif
    </section>
</div>
@endsection