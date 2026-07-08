@extends('layouts.app')

@section('title', 'Carrito')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pages/carrito.css') }}?v={{ @filemtime(public_path('assets/css/pages/carrito.css')) }}">
@endpush

@section('content')
<div class="cart-page">
    @if(session('success'))
        <div class="alert success auto-dismiss-alert" data-auto-dismiss="5000" style="margin-bottom:12px;">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert error auto-dismiss-alert" data-auto-dismiss="5000" style="margin-bottom:12px;">{{ session('error') }}</div>
    @endif

    <div class="cart-header">
        <h1><i class="fas fa-shopping-cart" aria-hidden="true"></i> Mi Carrito</h1>
        <span id="cartItemCount">{{ $items->sum('cantidad') ?? 0 }} artículos</span>
    </div>

    <div id="cartContent">
        @if($items->isEmpty())
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h2>Tu carrito está vacío</h2>
                <p>Explora nuestro catálogo y añade productos</p>
                <a href="{{ route('products.index') }}" class="continue-shopping">Ir al Catálogo</a>
            </div>
        @else
            <div class="cart-content">
                <div class="cart-items">
                    @foreach($items as $item)
                        <div class="cart-item" data-id="{{ $item['id'] }}" data-stock="{{ $item['stock'] }}" data-unit-price="{{ $item['unit_price'] }}" @if((int) $item['stock'] < 1) style="border-color:#f3c3c3;background:#fff7f7;" @endif>
                            <div class="cart-item-image">
                                <img src="{{ asset($item['producto']->imagen ?: 'assets/img/placeholders/producto.svg') }}" alt="{{ $item['producto']->nombre }}">
                            </div>
                            <div class="cart-item-details">
                                <div class="cart-item-name">{{ $item['producto']->nombre }}</div>
                                <div class="cart-item-price">${{ number_format($item['unit_price'], 0, ',', '.') }}</div>
                                <div class="cart-item-quantity">
                                    <button type="button" class="qty-btn" data-action="decrease" aria-label="Disminuir cantidad" {{ (int) $item['stock'] < 1 ? 'disabled' : '' }}>−</button>
                                    <input type="number" class="qty-input" value="{{ $item['cantidad'] }}" min="1" max="{{ max((int) $item['stock'], 1) }}" aria-label="Cantidad" {{ (int) $item['stock'] < 1 ? 'disabled' : '' }}>
                                    <button type="button" class="qty-btn" data-action="increase" aria-label="Aumentar cantidad" {{ (int) $item['stock'] < 1 ? 'disabled' : '' }}>+</button>
                                    <span class="qty-label" style="margin-left:8px;">{{ (int) $item['stock'] > 0 ? 'Stock: ' . (int) $item['stock'] : 'SIN STOCK' }}</span>
                                </div>
                                <div class="cart-item-quantity" style="margin-top:8px;">
                                    <span class="qty-label">Subtotal: <strong class="item-subtotal" data-subtotal>{{ '$' . number_format($item['subtotal'], 0, ',', '.') }}</strong></span>
                                    <form action="{{ route('cart.remove') }}" method="POST" class="remove-form">
                                        @csrf
                                        <input type="hidden" name="detalle_id" value="{{ $item['id'] }}">
                                        <button type="submit" class="remove-btn"><i class="fas fa-trash"></i> Eliminar</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="cart-summary">
                    <div class="summary-item">
                        <span>Subtotal</span>
                        <strong id="cartSubtotal">${{ number_format($total, 0, ',', '.') }}</strong>
                    </div>
                    <div class="summary-item">
                        <span>Total</span>
                        <strong id="cartTotal">${{ number_format($total, 0, ',', '.') }}</strong>
                    </div>
                    @if(!empty($hasUnavailableItems))
                        <button type="button" class="checkout-btn" style="opacity:.65;cursor:not-allowed;" disabled>Ajusta tu carrito para continuar</button>
                    @else
                        <a href="{{ route('checkout.index') }}" class="checkout-btn">Continuar compra</a>
                    @endif
                    <a href="{{ route('products.index') }}" class="continue-shopping">Seguir comprando</a>
                </div>
            </div>
        @endif
    </div>
</div>

@auth
    @push('scripts')
    <script>
        (function () {
            const updateUrl = '{{ route('cart.update') }}';
            const csrfToken = '{{ csrf_token() }}';
            const cartItemCount = document.getElementById('cartItemCount');
            const cartSubtotal = document.getElementById('cartSubtotal');
            const cartTotal = document.getElementById('cartTotal');

            function formatMoney(value) {
                return '$' + Number(value || 0).toLocaleString('es-CO');
            }

            function updateSummary(summary) {
                if (!summary) {
                    return;
                }

                if (cartItemCount && Number.isFinite(summary.items_count)) {
                    cartItemCount.textContent = `${summary.items_count} artículos`;
                }

                if (cartSubtotal && Number.isFinite(summary.total)) {
                    cartSubtotal.textContent = formatMoney(summary.total);
                }

                if (cartTotal && Number.isFinite(summary.total)) {
                    cartTotal.textContent = formatMoney(summary.total);
                }

                const navCartCount = document.getElementById('navCartCount');
                if (navCartCount && Number.isFinite(summary.items_count)) {
                    navCartCount.textContent = String(summary.items_count);
                }
            }

            async function sendQuantity(detailId, quantity, row, input) {
                const stock = Number(row.dataset.stock || 0);

                if (!Number.isFinite(quantity) || quantity < 1) {
                    input.value = 1;
                    return;
                }

                if (stock > 0 && quantity > stock) {
                    input.value = stock;
                    alert('La cantidad no puede superar el stock disponible.');
                    return;
                }

                const previousValue = Number(input.dataset.lastValue || input.value || 1);
                input.disabled = true;

                try {
                    const response = await fetch(updateUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            detalle_id: Number(detailId),
                            cantidad: Number(quantity),
                        }),
                    });

                    const payload = await response.json();

                    if (!response.ok) {
                        throw new Error(payload.message || 'No se pudo actualizar la cantidad.');
                    }

                    input.value = payload.item.cantidad;
                    input.dataset.lastValue = payload.item.cantidad;

                    const subtotalNode = row.querySelector('[data-subtotal]');
                    if (subtotalNode) {
                        subtotalNode.textContent = formatMoney(payload.item.subtotal);
                    }

                    updateSummary(payload.summary);
                } catch (error) {
                    input.value = previousValue;
                    alert(error.message || 'No se pudo actualizar la cantidad.');
                } finally {
                    input.disabled = false;
                }
            }

            document.querySelectorAll('.cart-item[data-id]').forEach(row => {
                const detailId = row.dataset.id;
                const input = row.querySelector('.qty-input');
                const decreaseBtn = row.querySelector('[data-action="decrease"]');
                const increaseBtn = row.querySelector('[data-action="increase"]');

                if (!detailId || !input || !decreaseBtn || !increaseBtn) {
                    return;
                }

                input.dataset.lastValue = input.value;

                decreaseBtn.addEventListener('click', () => {
                    const next = Math.max(1, Number(input.value || 1) - 1);
                    sendQuantity(detailId, next, row, input);
                });

                increaseBtn.addEventListener('click', () => {
                    const next = Number(input.value || 1) + 1;
                    sendQuantity(detailId, next, row, input);
                });

                input.addEventListener('change', () => {
                    sendQuantity(detailId, Number(input.value || 1), row, input);
                });
            });
        })();
    </script>
    @endpush
@endauth

@guest
    @push('scripts')
    <script>
        (function() {
            const cartContent = document.getElementById('cartContent');
            const cartItemCount = document.getElementById('cartItemCount');

            function getGuestCart() {
                return JSON.parse(localStorage.getItem('tamCart') || '[]');
            }

            function formatPrice(value) {
                return '$' + Number(value).toLocaleString('es-CO');
            }

            function renderCart(items) {
                if (!items.length) {
                    cartContent.innerHTML = `
                        <div class="empty-cart">
                            <i class="fas fa-shopping-cart"></i>
                            <h2>Tu carrito está vacío</h2>
                            <p>Explora nuestro catálogo y añade productos</p>
                            <a href="{{ route('products.index') }}" class="continue-shopping">Ir al Catálogo</a>
                        </div>
                    `;
                    cartItemCount.textContent = '0 artículos';
                    return;
                }

                let total = 0;
                const rows = items.map(item => {
                    const qty = item.cantidad || item.quantity || 1;
                    const price = Number(item.precio || item.price || 0);
                    const subtotal = qty * price;
                    total += subtotal;

                    return `
                        <div class="cart-item" data-id="${item.id}">
                            <div class="cart-item-image">
                                <img src="${item.imagen || item.image || '{{ asset('assets/img/placeholders/producto.svg') }}'}" alt="${item.nombre || item.name}">
                            </div>
                            <div class="cart-item-details">
                                <div class="cart-item-name">${item.nombre || item.name}</div>
                                <div class="cart-item-price">${formatPrice(price)}</div>
                                <div class="cart-item-quantity">
                                    <button onclick="updateQty('${item.id}', -1)" class="qty-btn">−</button>
                                    <input type="number" class="qty-input" value="${qty}" min="1" onchange="updateQty('${item.id}', this.value)">
                                    <button onclick="updateQty('${item.id}', 1)" class="qty-btn">+</button>
                                    <button onclick="removeItem('${item.id}')" class="remove-btn"><i class="fas fa-trash"></i> Eliminar</button>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');

                const shipping = total > 200000 ? 0 : 15000;
                const finalTotal = total + shipping;

                cartContent.innerHTML = `
                    <div class="cart-content">
                        <div class="cart-items">${rows}</div>
                        <div class="cart-summary">
                            <div class="summary-item"><span>Subtotal:</span><span>${formatPrice(total)}</span></div>
                            <div class="summary-item"><span>Envío:</span><span>${shipping === 0 ? 'GRATIS' : formatPrice(shipping)}</span></div>
                            <div class="summary-item total"><span>Total</span><span>${formatPrice(finalTotal)}</span></div>
                            <button class="checkout-btn" onclick="checkout()">Proceder al Pago</button>
                            <a href="{{ route('products.index') }}" class="continue-shopping">Continuar Comprando</a>
                        </div>
                    </div>
                `;
                cartItemCount.textContent = `${items.reduce((sum, item) => sum + (item.cantidad || item.quantity || 1), 0)} artículos`;
            }

            function updateQty(id, change) {
                const cart = getGuestCart();
                const item = cart.find(item => item.id == id);
                if (!item) return;
                if (typeof change === 'string') {
                    item.quantity = Math.max(1, parseInt(change, 10));
                } else {
                    item.quantity = Math.max(1, (item.quantity || 1) + change);
                }
                localStorage.setItem('tamCart', JSON.stringify(cart));
                renderCart(cart);
            }

            function removeItem(id) {
                const cart = getGuestCart().filter(item => item.id != id);
                localStorage.setItem('tamCart', JSON.stringify(cart));
                renderCart(cart);
            }

            window.updateQty = updateQty;
            window.removeItem = removeItem;

            window.checkout = function() {
                alert('Por favor inicia sesión para continuar con el pago.');
                window.location.href = '{{ route('login') }}';
            };

            renderCart(getGuestCart());
        })();
    </script>
    @endpush
@endguest
@endsection
