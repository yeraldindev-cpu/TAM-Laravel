@extends('layouts.app')

@section('title', 'Historial de comparaciones')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pages/comparador-history.css') }}?v={{ @filemtime(public_path('assets/css/pages/comparador-history.css')) }}">
@endpush

@section('content')
<section class="history-page">
    <div class="history-hero">
        <div>
            <span class="eyebrow">Comparador TAM</span>
            <h1>Historial de comparaciones</h1>
            <p>Consulta todas las comparaciones que has realizado, vuelve a abrirlas y decide con mejor contexto.</p>
        </div>
        <div class="history-actions">
            <a href="{{ route('comparador') }}" class="btn btn-primary">
                <i class="fas fa-balance-scale"></i>
                Ir al comparador
            </a>
            <a href="{{ route('products.index') }}" class="btn btn-ghost">
                <i class="fas fa-th-large"></i>
                Catálogo
            </a>
            <button type="button" class="btn btn-secondary" onclick="clearHistory()">
                <i class="fas fa-trash"></i>
                Limpiar historial
            </button>
        </div>
    </div>

    <div id="historyList" class="history-list"></div>
</section>
@endsection

@push('scripts')
<script>
    const COMPARISON_HISTORY_KEY = 'tamComparisonHistory';

    function getComparisonHistory() {
        try {
            const parsed = JSON.parse(localStorage.getItem(COMPARISON_HISTORY_KEY) || '[]');
            return Array.isArray(parsed) ? parsed : [];
        } catch (_) {
            return [];
        }
    }

    function saveComparisonHistory(items) {
        localStorage.setItem(COMPARISON_HISTORY_KEY, JSON.stringify(items));
    }

    function formatMoney(value) {
        return `$${Number(value || 0).toLocaleString('es-CO')}`;
    }

    function formatDateTime(value) {
        const date = new Date(value);

        if (Number.isNaN(date.getTime())) {
            return 'Fecha no disponible';
        }

        return date.toLocaleString('es-CO', {
            dateStyle: 'medium',
            timeStyle: 'short',
        });
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function loadComparison(historyId) {
        const history = getComparisonHistory();
        const selected = history.find(item => Number(item.id) === Number(historyId));

        if (!selected || !Array.isArray(selected.products) || !selected.products.length) {
            alert('No se pudo cargar esta comparación.');
            return;
        }

        localStorage.setItem('tamComparison', JSON.stringify(selected.products));
        window.location.href = '{{ route('comparador') }}';
    }

    function removeHistoryItem(historyId) {
        const history = getComparisonHistory().filter(item => Number(item.id) !== Number(historyId));
        saveComparisonHistory(history);
        renderHistory();
    }

    function clearHistory() {
        if (!confirm('¿Deseas borrar todo el historial de comparaciones?')) {
            return;
        }

        localStorage.removeItem(COMPARISON_HISTORY_KEY);
        renderHistory();
    }

    function renderHistory() {
        const target = document.getElementById('historyList');

        if (!target) {
            return;
        }

        const history = getComparisonHistory();

        if (!history.length) {
            target.innerHTML = `
                <article class="history-empty">
                    <i class="fas fa-clock-rotate-left"></i>
                    <h2>Aún no tienes comparaciones guardadas</h2>
                    <p>Cuando compares dos o más productos, aparecerán aquí automáticamente.</p>
                    <a href="{{ route('comparador') }}" class="btn btn-primary">Comenzar a comparar</a>
                </article>
            `;
            return;
        }

        target.innerHTML = history.map(item => {
            const products = Array.isArray(item.products) ? item.products : [];
            const preview = products.map(product => `
                <li>
                    <span>${escapeHtml(product.name || 'Producto')}</span>
                    <strong>${formatMoney(product.price)}</strong>
                </li>
            `).join('');

            const bestProduct = item.bestProductName ? `<p class="history-best">Mejor opción sugerida: <strong>${escapeHtml(item.bestProductName)}</strong>${item.bestScore ? ` (${item.bestScore})` : ''}</p>` : '';

            return `
                <article class="history-item">
                    <div class="history-item-head">
                        <div>
                            <h3>Comparación de ${products.length} producto(s)</h3>
                            <p>${formatDateTime(item.createdAt)}</p>
                        </div>
                        <span class="history-id">#${escapeHtml(item.id)}</span>
                    </div>
                    ${bestProduct}
                    <ul class="history-products">${preview}</ul>
                    <div class="history-item-actions">
                        <button type="button" class="btn btn-primary" onclick="loadComparison(${Number(item.id)})">
                            <i class="fas fa-eye"></i>
                            Ver comparación
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="removeHistoryItem(${Number(item.id)})">
                            <i class="fas fa-trash"></i>
                            Eliminar
                        </button>
                    </div>
                </article>
            `;
        }).join('');
    }

    window.addEventListener('load', renderHistory);
    window.clearHistory = clearHistory;
    window.loadComparison = loadComparison;
    window.removeHistoryItem = removeHistoryItem;
</script>
@endpush
