@extends('layouts.app')

@section('title', 'Checkout')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pages/checkout.css') }}?v={{ @filemtime(public_path('assets/css/pages/checkout.css')) }}">
@endpush

@section('content')
<div class="checkout-page">
    <section class="checkout-head">
        <h1>Pasarela de pago (MVP)</h1>
        <p>Flujo simulado para validar compra, pago y confirmación.</p>
    </section>

    <div class="checkout-grid">
        <section class="checkout-card">
            <h2>Información de pago</h2>

            <form action="{{ route('checkout.pay') }}" method="POST" class="checkout-form">
                @csrf

                <label>
                    <span>Correo de facturación</span>
                    <input type="email" name="billing_email" value="{{ old('billing_email', auth()->user()->email) }}" required>
                    @error('billing_email')<small>{{ $message }}</small>@enderror
                </label>

                <label>
                    <span>Método de pago</span>
                    <select name="payment_method" id="paymentMethod" required>
                        <option value="card" {{ old('payment_method') === 'card' ? 'selected' : '' }}>Tarjeta débito/crédito</option>
                        <option value="pse" {{ old('payment_method') === 'pse' ? 'selected' : '' }}>PSE (simulado)</option>
                        <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>Efectivo contraentrega (simulado)</option>
                    </select>
                    @error('payment_method')<small>{{ $message }}</small>@enderror
                </label>

                <div id="cardFields" class="card-fields">
                    <label>
                        <span>Nombre del titular</span>
                        <input type="text" name="card_name" value="{{ old('card_name') }}" placeholder="Ej: Alex Ramirez">
                        @error('card_name')<small>{{ $message }}</small>@enderror
                    </label>

                    <label>
                        <span>Número de tarjeta</span>
                        <input type="text" name="card_number" value="{{ old('card_number') }}" placeholder="4242 4242 4242 4242">
                        @error('card_number')<small>{{ $message }}</small>@enderror
                    </label>

                    <div class="two-cols">
                        <label>
                            <span>Vencimiento</span>
                            <input type="text" name="card_expiry" value="{{ old('card_expiry') }}" placeholder="MM/AA">
                            @error('card_expiry')<small>{{ $message }}</small>@enderror
                        </label>

                        <label>
                            <span>CVC</span>
                            <input type="text" name="card_cvc" value="{{ old('card_cvc') }}" placeholder="123">
                            @error('card_cvc')<small>{{ $message }}</small>@enderror
                        </label>
                    </div>
                </div>

                <label class="check-inline">
                    <input type="checkbox" name="terms" value="1" class="check-input" {{ old('terms') ? 'checked' : '' }}>
                    <span class="check-label">Acepto términos y autorizo el pago simulado.</span>
                </label>
                @error('terms')<small>{{ $message }}</small>@enderror

                <button type="submit" class="pay-btn">Pagar ahora (simulado)</button>
            </form>
        </section>

        <aside class="checkout-card summary-card">
            <h2>Resumen del pedido</h2>
            <ul>
                @foreach($items as $item)
                    <li>
                        <span>{{ $item->producto->nombre }} x{{ $item->cantidad }}</span>
                        <strong>${{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                    </li>
                @endforeach
            </ul>

            <div class="totals">
                <p><span>Subtotal</span><strong>${{ number_format($subtotal, 0, ',', '.') }}</strong></p>
                <p><span>IVA (incluido)</span><strong>${{ number_format($tax, 0, ',', '.') }}</strong></p>
                <p><span>Envío</span><strong>{{ $shipping === 0 ? 'GRATIS' : '$' . number_format($shipping, 0, ',', '.') }}</strong></p>
                <p class="final"><span>Total</span><strong>${{ number_format($total, 0, ',', '.') }}</strong></p>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const method = document.getElementById('paymentMethod');
    const cardFields = document.getElementById('cardFields');

    function syncPaymentFields() {
        const showCard = method.value === 'card';
        cardFields.style.display = showCard ? 'grid' : 'none';
    }

    method.addEventListener('change', syncPaymentFields);
    syncPaymentFields();
});
</script>
@endpush
