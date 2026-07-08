@extends('layouts.app')

@section('title', 'Comparador')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pages/comparador.css') }}?v={{ @filemtime(public_path('assets/css/pages/comparador.css')) }}">
@endpush

@section('content')
<section class="comparador-container">
    <div class="hero-panel">
        <div class="hero-copy">
            <span class="eyebrow">Comparador TAM</span>
            <h1>Compara tus productos favoritos</h1>
            <p>Visualiza las diferencias clave en precio, memoria, rendimiento y diseño para elegir la mejor opción.</p>
            <div class="hero-actions">
                <a href="{{ route('products.index') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Agregar productos
                </a>
                <a href="{{ route('cart.index') }}" class="btn btn-secondary">
                    <i class="fas fa-cart-shopping"></i> Ir al carrito
                </a>
                <a href="{{ route('products.index') }}" class="btn btn-compare">
                    <i class="fas fa-store"></i> Continuar comprando
                </a>
                <button onclick="clearComparison()" class="btn btn-secondary">
                    <i class="fas fa-trash"></i> Limpiar comparador
                </button>
            </div>
        </div>
    </div>

    <section id="comparisonCards" class="cards-section"></section>

    <section class="table-section">
        <div class="table-header">
            <div>
                <span class="eyebrow">Panel de comparación</span>
                <h2>Detalle de especificaciones</h2>
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="button" id="compareNowButton" class="btn btn-compare" disabled>Comparar</button>
                <a href="{{ route('products.index') }}" class="btn btn-primary">Ver catálogo completo</a>
            </div>
        </div>

        <div id="comparisonTable" class="comparison-table-wrapper"></div>

        <div id="bestProductSpotlight" class="best-product-spotlight"></div>
    </section>

    <section id="comparisonHistoryModal" class="history-modal" aria-hidden="true">
        <div class="history-modal-backdrop" onclick="closeComparisonHistory()"></div>
        <div class="history-modal-panel" role="dialog" aria-modal="true" aria-labelledby="comparisonHistoryTitle">
            <header class="history-modal-header">
                <div>
                    <span class="eyebrow">Comparador TAM</span>
                    <h2 id="comparisonHistoryTitle">Historial de comparaciones</h2>
                    <p>Revisa tus comparaciones previas y vuelve a cargarlas en un clic.</p>
                </div>
                <div class="history-modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="clearComparisonHistory()">
                        <i class="fas fa-trash"></i> Limpiar historial
                    </button>
                    <button type="button" class="btn btn-ghost" onclick="closeComparisonHistory()">
                        <i class="fas fa-xmark"></i> Cerrar
                    </button>
                </div>
            </header>
            <div id="comparisonHistoryContent" class="history-modal-content"></div>
        </div>
    </section>
</section>
@endsection

@push('scripts')
<script>
    const IS_AUTHENTICATED = @json(auth()->check());
    const USER_ROLE_ID = @json(optional(auth()->user())->rol_id);
    const IS_ADMIN = Number(USER_ROLE_ID) === 1;
    const HISTORY_BASE_PATH = (() => {
        const path = window.location.pathname.replace(/\/comparador\/?$/, '/');
        return path.endsWith('/') ? path : `${path}/`;
    })();
    const HISTORY_ENDPOINTS = {
        index: `${HISTORY_BASE_PATH}comparador/historial/data`,
        store: `${HISTORY_BASE_PATH}comparador/historial/data`,
        clear: `${HISTORY_BASE_PATH}comparador/historial/data`,
        destroyBase: `${HISTORY_BASE_PATH}comparador/historial/data`,
    };
    const MAX_COMPARISON_ITEMS = 4;
    const CSRF_TOKEN = '{{ csrf_token() }}';
    const CART_URL = '{{ route('cart.index') }}';
    const CATALOG_URL = '{{ route('products.index') }}';
    const LOGIN_URL = '{{ route('login') }}';
    const ADD_TO_CART_URL = '{{ route('cart.add') }}';
    const PRODUCT_SHOW_TEMPLATE = '{{ route('products.show', ['producto' => '__PRODUCT_ID__']) }}';

    let comparisonHistoryCache = [];
    let historyLoaded = false;
    let lastSavedSignature = null;
    let pendingHistorySignature = null;

    function getCurrentUserId() {
        const fromBody = document.body?.dataset?.userId;
        if (fromBody) {
            return String(fromBody);
        }

        const fromStorage = localStorage.getItem('userId');
        return fromStorage ? String(fromStorage) : null;
    }

    function storageKey(base) {
        const uid = getCurrentUserId();
        return uid ? `${base}_user_${uid}` : base;
    }

    function sanitizeComparisonItems(items) {
        if (!Array.isArray(items)) {
            return [];
        }

        const sanitized = [];
        const seenIds = new Set();

        items.forEach(item => {
            const id = Number(item?.id);

            if (!Number.isFinite(id) || seenIds.has(id)) {
                return;
            }

            seenIds.add(id);
            sanitized.push(item);
        });

        return sanitized.slice(0, MAX_COMPARISON_ITEMS);
    }

    function migrateLegacyComparisonStorage() {
        const baseKey = 'tamComparison';
        const scopedKey = storageKey(baseKey);

        if (scopedKey === baseKey) {
            return;
        }

        const legacyRaw = localStorage.getItem(baseKey);
        if (!legacyRaw) {
            return;
        }

        const scopedRaw = localStorage.getItem(scopedKey);

        try {
            const legacyItems = JSON.parse(legacyRaw || '[]');
            const scopedItems = scopedRaw ? JSON.parse(scopedRaw || '[]') : [];
            const merged = sanitizeComparisonItems(Array.isArray(scopedItems) ? scopedItems : []);
            const seenIds = new Set(merged.map(item => Number(item.id)));

            if (Array.isArray(legacyItems) && merged.length < MAX_COMPARISON_ITEMS) {
                legacyItems.forEach(item => {
                    const id = Number(item?.id);
                    if (merged.length >= MAX_COMPARISON_ITEMS) {
                        return;
                    }

                    if (Number.isFinite(id) && !seenIds.has(id)) {
                        merged.push(item);
                        seenIds.add(id);
                    }
                });
            }

            localStorage.setItem(scopedKey, JSON.stringify(sanitizeComparisonItems(merged)));
            localStorage.removeItem(baseKey);
        } catch (_) {
            // Evita bloquear el comparador por datos inválidos en storage.
        }
    }

    function getComparison() {
        const stored = localStorage.getItem(storageKey('tamComparison'));

        if (!stored) {
            return [];
        }

        try {
            const parsed = JSON.parse(stored);
            const sanitized = sanitizeComparisonItems(parsed);

            if (Array.isArray(parsed) && sanitized.length !== parsed.length) {
                localStorage.setItem(storageKey('tamComparison'), JSON.stringify(sanitized));
            }

            return sanitized;
        } catch (_) {
            return [];
        }
    }

    function saveComparison(items) {
        const normalized = sanitizeComparisonItems(items);
        localStorage.setItem(storageKey('tamComparison'), JSON.stringify(normalized));
    }

    function updateCompareActionState(items) {
        const compareButton = document.getElementById('compareNowButton');
        const total = Array.isArray(items) ? items.length : 0;

        if (!compareButton) {
            return;
        }

        compareButton.disabled = total < 2;
    }

    async function apiRequest(url, options = {}) {
        const response = await fetch(url, {
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                ...(options.headers || {}),
            },
            ...options,
        });

        if (!response.ok) {
            throw new Error(`Request failed: ${response.status}`);
        }

        if (response.status === 204) {
            return {};
        }

        return response.json();
    }

    async function fetchComparisonHistory(force = false) {
        if (!IS_AUTHENTICATED) {
            comparisonHistoryCache = [];
            return [];
        }

        if (historyLoaded && !force) {
            return comparisonHistoryCache;
        }

        const payload = await apiRequest(HISTORY_ENDPOINTS.index, { method: 'GET' });
        comparisonHistoryCache = Array.isArray(payload.entries) ? payload.entries : [];
        historyLoaded = true;

        return comparisonHistoryCache;
    }

    function buildComparisonSignature(columns) {
        return columns
            .map(product => `${product.id}:${product.price}:${Object.keys(product.specs || {}).sort().join('-')}`)
            .sort()
            .join('|');
    }

    async function pushComparisonToHistory(columns) {
        if (!IS_AUTHENTICATED || !Array.isArray(columns) || columns.length < 2) {
            return;
        }

        const signature = buildComparisonSignature(columns);
        if (signature === lastSavedSignature || signature === pendingHistorySignature) {
            return;
        }

        pendingHistorySignature = signature;

        try {
            await apiRequest(HISTORY_ENDPOINTS.store, {
                method: 'POST',
                body: JSON.stringify({
                    signature,
                    product_ids: columns.map(product => Number(product.id)).filter(Number.isFinite),
                }),
            });

            lastSavedSignature = signature;
            await fetchComparisonHistory(true);
        } catch (_) {
            // Si falla el guardado remoto, no bloquea el comparador.
        } finally {
            pendingHistorySignature = null;
        }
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

    function renderComparisonHistoryModal() {
        const target = document.getElementById('comparisonHistoryContent');

        if (!target) {
            return;
        }

        const history = comparisonHistoryCache;

        if (!history.length) {
            target.innerHTML = `
                <article class="history-modal-empty">
                    <i class="fas fa-clock-rotate-left"></i>
                    <h3>No tienes comparaciones guardadas</h3>
                    <p>Compara al menos 2 productos y aquí aparecerá automáticamente tu historial.</p>
                </article>
            `;
            return;
        }

        target.innerHTML = history.map(item => {
            const products = Array.isArray(item.products) ? item.products : [];
            const productsPreview = products.map(product => `
                <li>
                    <span>${escapeHtml(product.name || 'Producto')}</span>
                    <strong>${formatMoney(product.price)}</strong>
                </li>
            `).join('');

            const best = item.bestProductName
                ? `<p class="history-best">Recomendado: <strong>${escapeHtml(item.bestProductName)}</strong>${item.bestScore ? ` (${item.bestScore})` : ''}</p>`
                : '';

            return `
                <article class="history-entry">
                    <div class="history-entry-head">
                        <div>
                            <h3>${products.length} producto(s)</h3>
                            <p>${formatDateTime(item.createdAt)}</p>
                        </div>
                        <span class="history-id">#${escapeHtml(item.id)}</span>
                    </div>
                    ${best}
                    <ul class="history-products">${productsPreview}</ul>
                    <div class="history-entry-actions">
                        <button type="button" class="btn btn-primary" onclick="loadComparisonFromHistory(${Number(item.id)})">
                            <i class="fas fa-eye"></i> Cargar comparación
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="removeHistoryItem(${Number(item.id)})">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </div>
                </article>
            `;
        }).join('');
    }

    async function openComparisonHistory() {
        const modal = document.getElementById('comparisonHistoryModal');

        if (!modal) {
            return;
        }

        if (!IS_AUTHENTICATED) {
            showComparisonNotification('Inicia sesión para ver tu historial guardado.', 'error');
            return;
        }

        if (!IS_ADMIN) {
            showComparisonNotification('Solo los administradores pueden ver el historial de comparaciones.', 'warning');
            return;
        }

        try {
            await fetchComparisonHistory();
        } catch (_) {
            showComparisonNotification('No se pudo cargar el historial. Intenta nuevamente.', 'error');
            return;
        }

        renderComparisonHistoryModal();
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('history-modal-open');
    }

    function closeComparisonHistory() {
        const modal = document.getElementById('comparisonHistoryModal');

        if (!modal) {
            return;
        }

        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('history-modal-open');
    }

    function loadComparisonFromHistory(historyId) {
        const selected = comparisonHistoryCache.find(item => Number(item.id) === Number(historyId));

        if (!selected || !Array.isArray(selected.products) || !selected.products.length) {
            showComparisonNotification('No se pudo cargar esta comparación.', 'error');
            return;
        }

        const comparison = getComparison();
        const newProducts = selected.products.filter(product => {
            const isDuplicate = comparison.some(existing => Number(existing.id) === Number(product.id));
            return !isDuplicate;
        });

        if (newProducts.length === 0) {
            showComparisonNotification('Todos los productos de esta comparación ya están en tu comparador.', 'warning');
            return;
        }

        if (selected.products.length > newProducts.length) {
            const duplicateCount = selected.products.length - newProducts.length;
            showComparisonNotification(`${duplicateCount} producto(s) ya estaban en el comparador.`, 'warning');
        }

        const availableSlots = Math.max(0, MAX_COMPARISON_ITEMS - comparison.length);
        const productsToAdd = newProducts.slice(0, availableSlots);

        if (!productsToAdd.length) {
            showComparisonNotification(`Ya alcanzaste el máximo de ${MAX_COMPARISON_ITEMS} productos en el comparador.`, 'error');
            return;
        }

        if (productsToAdd.length < newProducts.length) {
            showComparisonNotification(`Solo se agregaron productos hasta completar el límite de ${MAX_COMPARISON_ITEMS}.`, 'warning');
        }

        comparison.push(...productsToAdd);
        saveComparison(comparison);
        renderComparison();
        closeComparisonHistory();
        showComparisonNotification(`Se agregaron ${productsToAdd.length} productos a tu comparador.`);
    }

    async function removeHistoryItem(historyId) {
        if (!IS_AUTHENTICATED) {
            return;
        }

        try {
            await apiRequest(`${HISTORY_ENDPOINTS.destroyBase}/${Number(historyId)}`, { method: 'DELETE' });
            await fetchComparisonHistory(true);
            renderComparisonHistoryModal();
            showComparisonNotification('Comparación eliminada del historial.', 'warning');
        } catch (_) {
            showComparisonNotification('No se pudo eliminar la comparación.', 'error');
        }
    }

    async function clearComparisonHistory() {
        if (!IS_AUTHENTICATED) {
            return;
        }

        if (!confirm('¿Deseas borrar todo el historial de comparaciones?')) {
            return;
        }

        try {
            await apiRequest(HISTORY_ENDPOINTS.clear, { method: 'DELETE' });
            await fetchComparisonHistory(true);
            renderComparisonHistoryModal();
            showComparisonNotification('Historial limpiado completamente.', 'warning');
        } catch (_) {
            showComparisonNotification('No se pudo limpiar el historial.', 'error');
        }
    }

    function addProductFromQueryIfPresent() {
        const params = new URLSearchParams(window.location.search);
        const idRaw = params.get('pid');
        const name = params.get('pn');
        const priceRaw = params.get('pp');
        const image = params.get('pi') || '';
        const description = params.get('pd') || '';
        const specsRaw = params.get('ps') || '';
        const ratingAverageRaw = params.get('ra');
        const ratingCountRaw = params.get('rc');

        if (!idRaw || !name || !priceRaw) {
            return;
        }

        const id = Number(idRaw);
        const price = Number(priceRaw);

        if (!Number.isFinite(id) || !Number.isFinite(price)) {
            return;
        }

        const comparison = getComparison();
        const ratingAverage = Number(ratingAverageRaw);
        const ratingCount = Number(ratingCountRaw);

        if (!comparison.some(item => Number(item.id) === id)) {
            if (comparison.length >= MAX_COMPARISON_ITEMS) {
                showComparisonNotification(`Solo puedes comparar hasta ${MAX_COMPARISON_ITEMS} productos.`, 'error');
                return;
            }

            comparison.push({
                id,
                name,
                price,
                image,
                description,
                specs: normalizeSpecsInput(specsRaw),
                rating: Number.isFinite(ratingAverage) && ratingAverage > 0 ? { average: ratingAverage, count: Number.isFinite(ratingCount) ? ratingCount : 0 } : null,
            });
            saveComparison(comparison);
            showComparisonNotification('Producto agregado al comparador.');
        }

        const cleanUrl = window.location.pathname;
        window.history.replaceState({}, '', cleanUrl);
    }

    function capitalizeFirstLetter(string) {
        return string.charAt(0).toUpperCase() + string.slice(1).replace(/_/g, ' ');
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatSpecLabel(rawKey) {
        const key = String(rawKey || '').toLowerCase();
        const labelMap = {
            ram: 'Memoria RAM',
            almacenamiento: 'Almacenamiento',
            almacenamiento_interno: 'Almacenamiento',
            procesador: 'Procesador',
            processor: 'Procesador',
            sistema: 'Sistema operativo',
            os: 'Sistema operativo',
            battery: 'Bateria',
            bateria: 'Bateria',
            pantalla: 'Pantalla',
            display: 'Pantalla',
            camara: 'Camara',
            camera: 'Camara',
            resolucion: 'Resolucion',
            gpu: 'GPU',
        };

        if (labelMap[key]) {
            return labelMap[key];
        }

        return capitalizeFirstLetter(String(rawKey || 'Caracteristica'));
    }

    function getSpecExplanation(rawKey) {
        const key = String(rawKey || '').toLowerCase();
        const explanations = {
            ram: 'Define cuántas aplicaciones puede ejecutar al mismo tiempo sin perder fluidez.',
            almacenamiento: 'Espacio disponible para apps, juegos, fotos y archivos.',
            almacenamiento_interno: 'Capacidad interna para guardar contenido sin depender de nube.',
            procesador: 'Determina el rendimiento general para multitarea, apps y juegos.',
            processor: 'Determina el rendimiento general para multitarea, apps y juegos.',
            sistema: 'Versión del sistema operativo y compatibilidad con aplicaciones.',
            os: 'Versión del sistema operativo y compatibilidad con aplicaciones.',
            battery: 'Impacta la autonomía y la duración de uso entre cargas.',
            bateria: 'Impacta la autonomía y la duración de uso entre cargas.',
            pantalla: 'Afecta calidad visual, tamaño útil y experiencia de navegación.',
            display: 'Afecta calidad visual, tamaño útil y experiencia de navegación.',
            camara: 'Influye en calidad de fotografía y video para uso diario.',
            camera: 'Influye en calidad de fotografía y video para uso diario.',
            resolucion: 'Mayor resolución ofrece más nitidez en contenido y texto.',
            gpu: 'Mejora gráficos, videojuegos y tareas visuales exigentes.',
        };

        return explanations[key] || 'Característica técnica clave para comparar desempeño y experiencia de uso.';
    }

    function productShowUrl(productId) {
        return PRODUCT_SHOW_TEMPLATE.replace('__PRODUCT_ID__', String(productId));
    }

    function stringifySpecValue(value) {
        if (value === null || value === undefined || value === '') {
            return '-';
        }

        if (Array.isArray(value)) {
            return value.map(item => String(item)).join(', ');
        }

        if (typeof value === 'object') {
            const entries = Object.entries(value);
            if (!entries.length) {
                return '-';
            }

            return entries.map(([key, item]) => `${formatSpecLabel(key)}: ${item}`).join(' | ');
        }

        return String(value);
    }

    function renderSpecBadge(value) {
        if (value === '-') {
            return '<span class="spec-empty">No disponible</span>';
        }

        return `<span class="spec-chip">${escapeHtml(value)}</span>`;
    }

    function formatMoney(value) {
        return `$${Number(value || 0).toLocaleString('es-CO')}`;
    }

    function renderRatingSummary(product) {
        const average = Number(product?.rating?.average ?? product?.ratingAverage ?? product?.averageRating ?? 0);
        const count = Number(product?.rating?.count ?? product?.ratingCount ?? product?.reviewsCount ?? 0);

        if (!Number.isFinite(average) || average <= 0) {
            return '';
        }

        const rounded = Math.round(average);
        const stars = Array.from({ length: 5 }, (_, index) => {
            const filled = index < rounded;
            return `<span class="rating-star ${filled ? 'filled' : ''}">★</span>`;
        }).join('');

        return `
            <div class="product-rating-summary">
                <div class="rating-stars" aria-label="Calificación promedio ${average.toFixed(1)} de 5">${stars}</div>
                <span class="rating-text">${average.toFixed(1)} · ${count} ${count === 1 ? 'valoración' : 'valoraciones'}</span>
            </div>
        `;
    }

    function showComparisonNotification(message, type = 'success', duration = 5000) {
        let notice = document.getElementById('comparisonNotice');

        if (!notice) {
            notice = document.createElement('div');
            notice.id = 'comparisonNotice';
            notice.style.position = 'fixed';
            notice.style.right = '1rem';
            notice.style.bottom = '1rem';
            notice.style.padding = '1rem 1.25rem';
            notice.style.borderRadius = '12px';
            notice.style.boxShadow = '0 12px 24px rgba(0,0,0,0.14)';
            notice.style.zIndex = '9999';
            notice.style.maxWidth = '320px';
            notice.style.fontFamily = 'Poppins, sans-serif';
            notice.style.color = '#fff';
            notice.style.fontSize = '14px';
            notice.style.fontWeight = '500';
            notice.style.cursor = 'pointer';
            notice.style.transition = 'transform 0.2s ease, opacity 0.2s ease';
            notice.style.opacity = '0';
            notice.addEventListener('click', () => notice.remove());
            document.body.appendChild(notice);
        }

        notice.textContent = message;
        notice.style.background = type === 'error' ? '#d32f2f' : type === 'warning' ? '#f57c00' : '#1e88e5';
        notice.style.transform = 'translateY(0)';
        notice.style.opacity = '1';

        clearTimeout(notice._timeoutId);
        notice._timeoutId = setTimeout(() => {
            if (notice.parentElement) {
                notice.style.opacity = '0';
                notice.style.transform = 'translateY(10px)';
                setTimeout(() => notice.remove(), 200);
            }
        }, duration);
    }

    function validateAndAddToComparison(productId, productName, productPrice, productSpecs, productImage, productDescription) {
        const comparison = getComparison();
        
        if (comparison.some(existing => Number(existing.id) === Number(productId))) {
            showComparisonNotification('Este producto ya está en tu comparador.', 'error');
            return false;
        }

        if (comparison.length >= MAX_COMPARISON_ITEMS) {
            showComparisonNotification(`Solo puedes comparar hasta ${MAX_COMPARISON_ITEMS} productos.`, 'error');
            return false;
        }

        return true;
    }

    function inferCategory(productName) {
        const name = (productName || '').toLowerCase();

        if (name.includes('ps5') || name.includes('xbox') || name.includes('switch') || name.includes('consola')) return 'Consola';
        if (name.includes('portátil') || name.includes('laptop') || name.includes('vivobook') || name.includes('thinkpad') || name.includes('notebook')) return 'Portátil';
        if (name.includes('iphone') || name.includes('galaxy') || name.includes('motorola') || name.includes('pixel') || name.includes('xiaomi')) return 'Smartphone';
        if (name.includes('teclado') || name.includes('mouse') || name.includes('auriculares') || name.includes('monitor')) return 'Accesorio';

        return 'Producto';
    }

    function normalizeSpecsInput(specsInput) {
        if (!specsInput) {
            return {};
        }

        if (typeof specsInput === 'object' && !Array.isArray(specsInput)) {
            return specsInput;
        }

        if (typeof specsInput !== 'string') {
            return {};
        }

        const trimmed = specsInput.trim();
        if (!trimmed) {
            return {};
        }

        try {
            const parsed = JSON.parse(trimmed);
            if (parsed && typeof parsed === 'object' && !Array.isArray(parsed)) {
                return parsed;
            }
        } catch (_) {
            // Parseo textual como fallback.
        }

        const specs = {};
        const chunks = trimmed.split(/\||;|,/).map(part => part.trim()).filter(Boolean);

        chunks.forEach((chunk, index) => {
            const kv = chunk.split(/:|=/).map(part => part.trim());

            if (kv.length >= 2) {
                const key = kv[0].toLowerCase().replace(/\s+/g, '_');
                const value = kv.slice(1).join(': ');
                specs[key || `caracteristica_${index + 1}`] = value;
                return;
            }

            specs[`caracteristica_${index + 1}`] = chunk;
        });

        return specs;
    }

    function buildColumns(comparison) {
        return sanitizeComparisonItems(comparison).map(product => ({
            id: Number(product.id),
            name: product.name || 'Producto sin nombre',
            price: Number(product.price || 0),
            specs: normalizeSpecsInput(product.specs || product.caracteristicas_tecnicas || null),
            image: product.image || '',
            description: product.description || '',
        }));
    }

    function getProductReason(product, rankedColumns) {
        const position = rankedColumns.findIndex(item => item.id === product.id);
        const specCount = Object.keys(product.specs || {}).length;

        if (position === 0) {
            return 'Mejor balance general entre características y precio dentro de esta comparación.';
        }

        if (specCount >= 3) {
            return 'Ofrece un conjunto técnico sólido, ideal si priorizas especificaciones sobre costo.';
        }

        return 'Alternativa recomendable por precio y uso general, con enfoque en compras de valor.';
    }

    function getNumericScoreFromValue(value) {
        const stringValue = String(value || '').toLowerCase();
        const numberMatch = stringValue.match(/\d+(?:\.\d+)?/);
        const baseNumber = numberMatch ? Number(numberMatch[0]) : 0;

        let multiplier = 1;

        if (stringValue.includes('tb')) multiplier = 1024;
        if (stringValue.includes('ghz')) multiplier = 10;
        if (stringValue.includes('fps')) multiplier = 1.5;
        if (stringValue.includes('mp')) multiplier = 0.6;
        if (stringValue.includes('horas')) multiplier = 1.2;

        return baseNumber * multiplier;
    }

    function getProcessorBonus(value) {
        const v = String(value || '').toLowerCase();
        if (v.includes('i9') || v.includes('ryzen 9')) return 30;
        if (v.includes('i7') || v.includes('ryzen 7')) return 22;
        if (v.includes('i5') || v.includes('ryzen 5')) return 15;
        if (v.includes('i3') || v.includes('ryzen 3')) return 9;
        return 0;
    }

    function getNameBonus(name) {
        const value = String(name || '').toLowerCase();
        let bonus = 0;

        if (value.includes('ultra') || value.includes('pro max')) bonus += 18;
        if (value.includes('pro')) bonus += 10;
        if (value.includes('gaming') || value.includes('rog') || value.includes('strix')) bonus += 20;
        if (value.includes('m2') || value.includes('m3')) bonus += 16;
        if (value.includes('ipad') || value.includes('iphone') || value.includes('galaxy')) bonus += 12;

        return bonus;
    }

    function getDescriptionBonus(description) {
        const text = String(description || '').toLowerCase();
        let bonus = 0;

        if (text.includes('premium') || text.includes('alto rendimiento')) bonus += 12;
        if (text.includes('bater') || text.includes('autonom')) bonus += 8;
        if (text.includes('pantalla')) bonus += 7;
        if (text.includes('camara') || text.includes('cámara')) bonus += 7;
        if (text.includes('gaming') || text.includes('juegos')) bonus += 10;

        return bonus;
    }

    function getProductScore(product) {
        const specs = product.specs || {};
        const entries = Object.entries(specs);

        let score = 12;

        entries.forEach(([key, value]) => {
            const keyLower = key.toLowerCase();

            if (keyLower.includes('ram') || keyLower.includes('storage') || keyLower.includes('display') || keyLower.includes('battery') || keyLower.includes('camera') || keyLower.includes('resolution') || keyLower.includes('fps') || keyLower.includes('gpu')) {
                score += getNumericScoreFromValue(value);
            }

            if (keyLower.includes('processor')) {
                score += getProcessorBonus(value);
            }
        });

        score += entries.length * 4;
        score += getNameBonus(product.name);
        score += getDescriptionBonus(product.description);

        if (entries.length === 0) {
            // Fallback: cuando no hay especificaciones estructuradas, usa una base por rango de precio.
            const p = Number(product.price || 0);
            if (p >= 6000000) score += 42;
            else if (p >= 4000000) score += 34;
            else if (p >= 2500000) score += 26;
            else if (p >= 1200000) score += 18;
            else score += 10;
        }

        const normalizedPrice = Math.max(Number(product.price) || 1, 1);
        const valueScore = (score * 100000) / normalizedPrice;

        const finalScore = score * 0.7 + valueScore * 30;

        return {
            technical: Number(score.toFixed(2)),
            value: Number(valueScore.toFixed(2)),
            final: Number((Math.max(finalScore, 1)).toFixed(2)),
        };
    }

    function countFeatureWins(best, columns) {
        const specKeys = new Set();
        columns.forEach(product => Object.keys(product.specs || {}).forEach(key => specKeys.add(key)));

        let wins = 0;

        specKeys.forEach(key => {
            const scored = columns.map(product => ({
                id: product.id,
                value: getNumericScoreFromValue(product.specs?.[key]),
            }));

            const max = Math.max(...scored.map(item => item.value));
            const bestValue = scored.find(item => item.id === best.id)?.value ?? 0;

            if (max > 0 && bestValue >= max) {
                wins++;
            }
        });

        return wins;
    }

    function buildAdvantages(best, rankedColumns, featureWins) {
        const second = rankedColumns[1] || null;
        const advantages = [];

        advantages.push(`Puntaje final líder en la comparación (${best.score.final}).`);
        advantages.push(`Índice de valor por precio superior (${best.score.value}).`);

        if (featureWins > 0) {
            advantages.push(`Gana en ${featureWins} características técnicas frente al resto.`);
        }

        if (second) {
            const diff = (best.score.final - second.score.final).toFixed(1);
            advantages.push(`Supera al segundo mejor por ${diff} puntos.`);
        }

        return advantages.slice(0, 4);
    }

    async function addComparedProductToCart(productId) {
        if (!IS_AUTHENTICATED) {
            window.location.href = LOGIN_URL;
            return;
        }

        try {
            const response = await fetch(ADD_TO_CART_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'text/html,application/xhtml+xml',
                },
                body: new URLSearchParams({
                    producto_id: String(productId),
                    cantidad: '1',
                }).toString(),
            });

            if (!response.ok) {
                throw new Error('No fue posible agregar el producto al carrito.');
            }

            showComparisonNotification('Producto agregado al carrito.');
        } catch (_) {
            showComparisonNotification('No se pudo agregar al carrito en este momento.', 'error');
        }
    }

    function renderBestProductSpotlight(best, rankedColumns) {
        const target = document.getElementById('bestProductSpotlight');

        if (!target) {
            return;
        }

        if (!best) {
            target.innerHTML = '';
            target.classList.remove('is-visible');
            return;
        }

        const specs = Object.entries(best.specs || {}).slice(0, 4);
        const reason = getProductReason(best, rankedColumns);
        const featureWins = countFeatureWins(best, rankedColumns);
        const second = rankedColumns[1] || null;
        const diff = second ? (best.score.final - second.score.final).toFixed(1) : '0.0';
        const advantages = buildAdvantages(best, rankedColumns, featureWins);
        const imageSrc = best.image || '{{ asset('assets/img/placeholders/producto.svg') }}';

        target.classList.add('is-visible');
        target.innerHTML = `
            <div class="spotlight-header">
                <span class="eyebrow">Producto recomendado</span>
                <h3>${best.name}</h3>
                <p>${reason}</p>
            </div>
            <div class="spotlight-dashboard">
                <article class="spotlight-kpi">
                    <span>Puntaje final</span>
                    <strong>${best.score.final}</strong>
                </article>
                <article class="spotlight-kpi">
                    <span>Mejor valor por precio</span>
                    <strong>${best.score.value}</strong>
                </article>
                <article class="spotlight-kpi">
                    <span>Características ganadas</span>
                    <strong>${featureWins}</strong>
                </article>
                <article class="spotlight-kpi">
                    <span>Diferencia vs 2do</span>
                    <strong>${second ? `${diff} pts` : 'N/A'}</strong>
                </article>
            </div>
            <div class="spotlight-body">
                <div class="spotlight-image-wrap">
                    <img src="${imageSrc}" alt="${best.name}" loading="lazy" onerror="this.src='{{ asset('assets/img/placeholders/producto.svg') }}'">
                </div>
                <div class="spotlight-info">
                    <p><strong>Precio:</strong> ${formatMoney(best.price)}</p>
                    ${renderRatingSummary(best)}
                    <p><strong>Razón de elección:</strong> ${reason}</p>
                    <div class="spotlight-specs">
                        ${specs.length ? specs.map(([key, value]) => `<span><strong>${formatSpecLabel(key)}:</strong> ${escapeHtml(stringifySpecValue(value))}</span>`).join('') : '<span>Sin características técnicas estructuradas.</span>'}
                    </div>
                </div>
            </div>
            <div class="spotlight-advantages">
                <h4>Ventajas frente a los demás</h4>
                <ul>
                    ${advantages.map(item => `<li>${item}</li>`).join('')}
                </ul>
            </div>
            <div class="spotlight-actions">
                <button type="button" class="btn btn-primary" onclick="addComparedProductToCart(${best.id})">
                    <i class="fas fa-cart-plus"></i> Agregar al carrito
                </button>
                <a href="${productShowUrl(best.id)}" class="btn btn-secondary">
                    <i class="fas fa-eye"></i> Ver producto
                </a>
                <a href="${CATALOG_URL}" class="btn btn-compare">
                    <i class="fas fa-store"></i> Continuar comprando
                </a>
            </div>
        `;
    }

    function renderComparisonCards(columns) {
        const cardsContainer = document.getElementById('comparisonCards');

        if (!cardsContainer) {
            return;
        }

        if (!columns.length) {
            cardsContainer.innerHTML = `
                <article class="comparador-empty">
                    <i>⚖️</i>
                    <h2>No hay productos para comparar</h2>
                    <p>Ve al catálogo, agrega productos y vuelve para compararlos lado a lado.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">Ir al catálogo</a>
                </article>
            `;
            return;
        }

        cardsContainer.innerHTML = columns.map((product, index) => {
            const topSpecs = Object.entries(product.specs).slice(0, 3);
            const category = inferCategory(product.name);
            const mediaClass = index % 3 === 1 ? 'media-2' : index % 3 === 2 ? 'media-3' : '';
            const imageTag = product.image
                ? `<img src="${product.image}" alt="${product.name}" loading="lazy" onerror="this.style.display='none'; this.parentElement.classList.add('is-fallback');">`
                : '';
            const description = product.description ? product.description : 'Producto agregado al comparador para analizar sus especificaciones frente a otras opciones.';

            return `
                <article class="product-card ${index === 0 ? 'highlight' : ''}">
                    <div class="product-card-media ${mediaClass}">${imageTag}</div>
                    <div class="product-card-content">
                        <span class="product-category">${category}</span>
                        <h2>${product.name}</h2>
                        <p>${description}</p>
                        ${renderRatingSummary(product)}
                        <div class="product-meta">
                            ${topSpecs.length ? topSpecs.map(([key, value]) => `<span>${capitalizeFirstLetter(key)}: ${value}</span>`).join('') : '<span>Sin especificaciones registradas</span>'}
                        </div>
                        <div class="product-footer">
                            <span class="price">${formatMoney(product.price)}</span>
                            <button type="button" onclick="removeFromComparison(${product.id})" class="btn btn-ghost">Quitar</button>
                        </div>
                    </div>
                </article>
            `;
        }).join('');
    }

    function renderComparison() {
        const comparison = getComparison();
        const tableDiv = document.getElementById('comparisonTable');
        const columns = buildColumns(comparison);
        const rankedColumns = columns.map(product => ({
            ...product,
            score: getProductScore(product),
        })).sort((a, b) => b.score.final - a.score.final);

        if (columns.length >= 2) {
            pushComparisonToHistory(columns);
        }

        renderComparisonCards(columns);
        if (rankedColumns.length > 0) {
            renderBestProductSpotlight(rankedColumns[0], rankedColumns);
        } else {
            renderBestProductSpotlight(null, []);
        }
        
        // Actualizar contador en navegación
        if (typeof updateComparatorCount === 'function') {
            updateComparatorCount();
        }

        if (!columns.length) {
            updateCompareActionState([]);
            renderBestProductSpotlight(null, []);
            tableDiv.innerHTML = `
                <div class="comparador-empty">
                    <i>⚖️</i>
                    <h2>No hay productos para comparar</h2>
                    <p>Ve al catálogo y selecciona productos para comparar</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">Ir al catálogo</a>
                </div>
            `;
            return;
        }

        if (columns.length < 2) {
            renderBestProductSpotlight(null, []);
            tableDiv.innerHTML = `
                <div class="comparador-empty">
                    <i>🧩</i>
                    <h2>Agrega al menos 2 productos para comparar</h2>
                    <p>Selecciona otro producto desde el catálogo para habilitar la comparación completa.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">Ir al catálogo</a>
                </div>
            `;
            updateCompareActionState(columns);
            return;
        }

        updateCompareActionState(columns);

        const allSpecs = new Set();
        columns.forEach(product => Object.keys(product.specs).forEach(key => allSpecs.add(key)));

        let table = '<table class="comparison-table"><thead><tr><th>Especificación</th><th>Explicación</th>';
        columns.forEach(product => {
            table += `<th>${product.name}</th>`;
        });
        table += '</tr></thead><tbody>';

        table += '<tr><td><strong>Precio</strong></td><td><span class="spec-desc">Costo total del producto para evaluar presupuesto y valor.</span></td>';
        columns.forEach(product => {
            table += `<td>${formatMoney(product.price)}</td>`;
        });
        table += '</tr>';

        table += '<tr><td><strong>Puntaje técnico</strong></td><td><span class="spec-desc">Resume el desempeño técnico estimado por especificaciones.</span></td>';
        columns.forEach(product => {
            const ranked = rankedColumns.find(item => item.id === product.id);
            table += `<td>${ranked ? ranked.score.technical : 0}</td>`;
        });
        table += '</tr>';

        table += '<tr><td><strong>Valor por precio</strong></td><td><span class="spec-desc">Relación entre rendimiento y costo para compra inteligente.</span></td>';
        columns.forEach(product => {
            const ranked = rankedColumns.find(item => item.id === product.id);
            table += `<td>${ranked ? ranked.score.value : 0}</td>`;
        });
        table += '</tr>';

        allSpecs.forEach(spec => {
            table += `<tr><td><span class="spec-name">${escapeHtml(formatSpecLabel(spec))}</span></td><td><span class="spec-desc">${escapeHtml(getSpecExplanation(spec))}</span></td>`;
            columns.forEach(product => {
                const value = stringifySpecValue(product.specs[spec]);
                table += `<td>${renderSpecBadge(value)}</td>`;
            });
            table += '</tr>';
        });

        table += '<tr><td><strong>¿Por qué puede ser mejor?</strong></td><td><span class="spec-desc">Resumen estratégico para decidir según uso y presupuesto.</span></td>';
        columns.forEach(product => {
            table += `<td>${getProductReason(product, rankedColumns)}</td>`;
        });
        table += '</tr>';

        table += '<tr><td><strong>Acción</strong></td><td><span class="spec-desc">Continúa el flujo de compra sin salir del comparador.</span></td>';
        columns.forEach(product => {
            table += `<td>
                <div class="comparison-row-actions">
                    <button type="button" onclick="addComparedProductToCart(${product.id})" class="btn btn-primary btn-remove">Agregar al carrito</button>
                    <a href="${productShowUrl(product.id)}" class="btn btn-secondary btn-remove">Ver producto</a>
                    <button type="button" onclick="removeFromComparison(${product.id})" class="btn btn-ghost btn-remove">Remover</button>
                </div>
            </td>`;
        });
        table += '</tr>';

        table += '</tbody></table>';
        tableDiv.innerHTML = table;
    }

    function removeFromComparison(id) {
        const numericId = Number(id);
        const currentComparison = getComparison();
        const comparison = currentComparison.filter(p => Number(p.id) !== numericId);
        const productName = currentComparison.find(p => Number(p.id) === numericId)?.name || 'Producto';
        saveComparison(comparison);
        renderComparison();
        showComparisonNotification(`${productName} fue removido del comparador.`, 'warning');
    }

    function clearComparison() {
        if (confirm('¿Estás seguro de que deseas limpiar toda la comparación?')) {
            localStorage.removeItem(storageKey('tamComparison'));
            renderComparison();
            showComparisonNotification('Comparador limpiado.', 'warning');
        }
    }

    window.addEventListener('load', () => {
        migrateLegacyComparisonStorage();
        addProductFromQueryIfPresent();
        renderComparison();

        const compareButton = document.getElementById('compareNowButton');
        if (compareButton) {
            compareButton.addEventListener('click', () => {
                const tableSection = document.querySelector('.table-section');
                if (tableSection) {
                    tableSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        }

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                closeComparisonHistory();
            }
        });
    });

    window.openComparisonHistory = openComparisonHistory;
    window.closeComparisonHistory = closeComparisonHistory;
    window.loadComparisonFromHistory = loadComparisonFromHistory;
    window.removeHistoryItem = removeHistoryItem;
    window.clearComparisonHistory = clearComparisonHistory;
    window.clearComparison = clearComparison;
    window.removeFromComparison = removeFromComparison;
    window.addComparedProductToCart = addComparedProductToCart;
</script>
@endpush
