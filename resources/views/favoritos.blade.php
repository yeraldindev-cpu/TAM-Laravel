@extends('layouts.app')

@section('title', 'Favoritos')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pages/favoritos.css') }}?v={{ @filemtime(public_path('assets/css/pages/favoritos.css')) }}">
@endpush

@section('content')
<div class="favoritos-page" data-favorites-page>
    <div class="favoritos-header">
        <div>
            <span class="eyebrow">TAM</span>
            <h1>Mis favoritos</h1>
            <p>Aquí encontrarás todos los productos que hayas guardado para ver más tarde.</p>
        </div>
        <div class="favoritos-header-actions">
            <a href="{{ route('products.index') }}" class="btn btn-primary">Volver al catálogo</a>
            <button id="clearFavoritesBtn" type="button" class="btn btn-danger">Limpiar favoritos</button>
        </div>
    </div>

    <div id="favoritesEmptyState" class="favorites-empty-state">
        <i class="fas fa-heart-broken"></i>
        <h2>No tienes productos favoritos aún</h2>
        <p>Guarda tus productos preferidos desde el catálogo y aparecerán aquí.</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary">Explorar catálogo</a>
    </div>

    <div class="favoritos-flow-actions">
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Seguir comprando</a>
        <a href="{{ route('cart.index') }}" class="btn btn-primary">Ir al carrito</a>
    </div>

    <div id="favoritesGrid" class="favorites-grid"></div>
</div>
@endsection

@push('scripts')
<script>
    function getCurrentUserId() {
        try { const fromBody = document.body ? document.body.dataset.userId : null; if (fromBody) return String(fromBody); } catch (_) {}
        try { const fromStorage = localStorage.getItem('userId'); if (fromStorage) return String(fromStorage); } catch (_) {}
        return null;
    }

    function storageKey(base) {
        const uid = getCurrentUserId();
        return uid ? `${base}_user_${uid}` : base;
    }

    function getFavorites() {
        const key = storageKey('tamFavorites');
        const stored = localStorage.getItem(key);
        if (!stored) return [];
        try {
            const parsed = JSON.parse(stored);
            return Array.isArray(parsed) ? parsed : [];
        } catch (_) {
            return [];
        }
    }

    function saveFavorites(items) {
        const key = storageKey('tamFavorites');
        localStorage.setItem(key, JSON.stringify(Array.isArray(items) ? items : []));
    }

    function renderFavorites() {
        const grid = document.getElementById('favoritesGrid');
        const emptyState = document.getElementById('favoritesEmptyState');
        const favorites = getFavorites();

        if (!grid) return;

        // Filtrar elementos inválidos (sin id numérico válido)
        const validFavorites = favorites.filter(it => Number.isFinite(Number(it.id)) && Number(it.id) > 0);
        if (validFavorites.length !== favorites.length) {
            // limpiar almacenamiento si había entradas inválidas
            saveFavorites(validFavorites);
        }

        if (!validFavorites.length) {
            grid.innerHTML = '';
            emptyState.style.display = 'flex';
            return;
        }
        emptyState.style.display = 'none';
        const catalogUrl = "{{ route('products.index') }}";
        const cartUrl = "{{ route('cart.index') }}";
        const loginUrl = "{{ route('login') }}";
        const productShowTemplate = "{{ route('products.show', ['producto' => '__PRODUCT_ID__']) }}";
        const assetPlaceholder = "{{ asset('assets/img/placeholders/producto.svg') }}";
        const csrfToken = "{{ csrf_token() }}";

        function productUrl(id) {
            return productShowTemplate.replace('__PRODUCT_ID__', String(id));
        }

        grid.innerHTML = validFavorites.map(item => `
            <article class="favorite-card">
                <img src="${item.image || assetPlaceholder}" alt="${(item.name || 'Producto favorito').replace(/"/g, '&quot;')}" loading="lazy">
                <div class="favorite-card-body">
                    <h3>${item.name || 'Producto favorito'}</h3>
                    <div class="favorite-price">$${Number(item.price || 0).toLocaleString('es-CO')}</div>
                    <p>${(item.description || '').toString().slice(0, 100) || 'Producto guardado en favoritos.'}</p>
                    <div class="favorite-actions">
                        <a href="${productUrl(item.id)}" class="btn btn-ghost">Ver producto</a>
                        @auth
                        <form action="{{ route('cart.add') }}" method="POST" class="favorite-inline-form">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="producto_id" value="${Number(item.id)}">
                            <button type="submit" class="btn btn-ghost">Agregar al carrito</button>
                        </form>
                        @else
                        <a href="${loginUrl}" class="btn btn-ghost">Inicia sesión</a>
                        @endauth
                        <button type="button" class="btn btn-danger remove-favorite-btn" data-id="${item.id}">Quitar</button>
                    </div>
                </div>
            </article>
        `).join('');
    }

    document.addEventListener('click', (event) => {
        const removeButton = event.target.closest('.remove-favorite-btn');
        if (!removeButton) return;

        const id = Number(removeButton.dataset.id);
        const favorites = getFavorites().filter(item => Number(item.id) !== id);
        saveFavorites(favorites);
        renderFavorites();
        if (window.updateFavoritesCount) {
            window.updateFavoritesCount();
        }
    });

    // Botón para limpiar todos los favoritos
    document.addEventListener('DOMContentLoaded', () => {
        const clearBtn = document.getElementById('clearFavoritesBtn');
        if (!clearBtn) return;

        clearBtn.addEventListener('click', () => {
            if (!confirm('¿Eliminar todos los productos favoritos? Esta acción no se puede deshacer.')) return;

            saveFavorites([]);
            renderFavorites();
            if (window.updateFavoritesCount) window.updateFavoritesCount();
            if (typeof showComparisonNotice === 'function') {
                showComparisonNotice('Favoritos eliminados correctamente.', 'success');
            } else {
                alert('Favoritos eliminados correctamente.');
            }
        });
    });

    document.addEventListener('DOMContentLoaded', renderFavorites);
</script>
@endpush
