(function() {
    // ---- elementos globales ----
    const track = document.getElementById('carouselTrack');
    const slides = document.querySelectorAll('.carousel-slide');
    const prevBtn = document.querySelector('.prev-button');
    const nextBtn = document.querySelector('.next-button');
    const dots = document.querySelectorAll('.dot');
    let currentSlide = 0;

    function updateCarousel() {
        if (!track) return;
        track.style.transform = `translateX(-${currentSlide * 100}%)`;
        dots.forEach((dot, i) => dot.classList.toggle('active', i === currentSlide));
    }
    function nextSlide() { currentSlide = (currentSlide + 1) % slides.length; updateCarousel(); }
    function prevSlide() { currentSlide = (currentSlide - 1 + slides.length) % slides.length; updateCarousel(); }

    if (prevBtn && nextBtn) {
        prevBtn.addEventListener('click', prevSlide);
        nextBtn.addEventListener('click', nextSlide);
        dots.forEach((dot, idx) => dot.addEventListener('click', () => { currentSlide = idx; updateCarousel(); }));
        setInterval(nextSlide, 5000);
    }

    // ---- búsqueda y filtros (unificados) ----
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.getElementById('searchButton');

    function getProductCards() {
        return Array.from(document.querySelectorAll('.product-card'));
    }

    function applyFilterAndSearch() {
        const searchTerm = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const productCards = getProductCards();
        const activeCatElement = document.querySelector('#topFilters .filter-btn.active') || document.querySelector('#categoryNav .filter-btn.active');
        const activeCategory = activeCatElement ? activeCatElement.getAttribute('data-cat') || activeCatElement.getAttribute('data-category') || 'todos' : 'todos';

        productCards.forEach(card => {
            const title = card.querySelector('h3')?.textContent.toLowerCase() || '';
            const fullText = card.textContent.toLowerCase();

            const matchesSearch = searchTerm === '' || title.includes(searchTerm) || fullText.includes(searchTerm);

            let matchesCat = true;
            if (activeCategory !== 'todos') {
                if (activeCategory === 'consolas') matchesCat = title.includes('switch') || title.includes('ps5') || title.includes('playstation') || title.includes('consola');
                else if (activeCategory === 'laptops' || activeCategory === 'portatiles') matchesCat = title.includes('asus') || title.includes('lenovo') || title.includes('msi') || title.includes('portátil') || title.includes('laptop') || title.includes('computador');
                else if (activeCategory === 'celulares') matchesCat = title.includes('motorola') || title.includes('celular') || title.includes('edge') || title.includes('iphone');
                else if (activeCategory === 'accesorios') matchesCat = title.includes('cámara') || title.includes('teclado') || title.includes('combo') || title.includes('mouse') || title.includes('accesorio');
            }

            card.style.display = (matchesSearch && matchesCat) ? 'flex' : 'none';

            if (searchTerm && matchesSearch && card.querySelector('h3')) {
                const h3 = card.querySelector('h3');
                const originalText = h3.textContent;
                if (originalText.toLowerCase().includes(searchTerm)) {
                    const regex = new RegExp(`(${searchTerm.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
                    h3.innerHTML = originalText.replace(regex, `<span class="search-highlight">$1</span>`);
                } else {
                    h3.innerHTML = originalText;
                }
            } else {
                const h3 = card.querySelector('h3');
                if (h3) h3.innerHTML = h3.textContent;
            }
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilterAndSearch);
        searchInput.addEventListener('keypress', (e) => e.key === 'Enter' && applyFilterAndSearch());
    }
    if (searchBtn) searchBtn.addEventListener('click', applyFilterAndSearch);

    const catalogPage = document.querySelector('[data-catalog-page]');
    const catalogForm = document.querySelector('[data-catalog-form]');
    const catalogGrid = document.querySelector('[data-catalog-grid]');
    const catalogPagination = document.querySelector('[data-catalog-pagination]');
    const catalogSortSelect = document.getElementById('catalogSortSelect');
    const catalogSearchForm = document.querySelector('[data-catalog-search-form]');
    const catalogSearchInput = document.querySelector('[data-catalog-search-input]');
    const catalogSearchHidden = document.getElementById('catalogSearchHidden');

    let catalogSearchTimer = null;

    function syncCatalogSearchValue() {
        if (!catalogSearchHidden) {
            return;
        }

        catalogSearchHidden.value = catalogSearchInput ? catalogSearchInput.value.trim() : '';
    }

    function buildCatalogUrl() {
        if (!catalogForm) {
            return window.location.href;
        }

        syncCatalogSearchValue();

        const formData = new FormData(catalogForm);
        const searchTerm = catalogSearchInput ? catalogSearchInput.value.trim() : '';

        if (searchTerm !== '') {
            formData.set('search', searchTerm);
        } else {
            formData.delete('search');
        }

        if (catalogSortSelect && catalogSortSelect.value) {
            formData.set('sort', catalogSortSelect.value);
        }

        formData.delete('page');
        const query = new URLSearchParams(formData);
        return `${window.location.pathname}${query.toString() ? `?${query.toString()}` : ''}`;
    }

    async function loadCatalogPage(url, pushState = true) {
        if (!catalogPage || !catalogGrid) {
            window.location.href = url;
            return;
        }

        catalogPage.classList.add('is-loading');

        try {
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                }
            });

            if (!response.ok) {
                throw new Error('No se pudo cargar el catálogo.');
            }

            const html = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const nextGrid = doc.querySelector('[data-catalog-grid]');
            const nextPagination = doc.querySelector('[data-catalog-pagination]');

            if (nextGrid) {
                catalogGrid.innerHTML = nextGrid.innerHTML;
            }

            syncFavoriteButtons();

            if (catalogPagination) {
                catalogPagination.innerHTML = nextPagination ? nextPagination.innerHTML : '';
            }

            if (pushState) {
                window.history.pushState({}, '', url);
            }
        } catch (error) {
            console.error(error);
            window.location.href = url;
        } finally {
            catalogPage.classList.remove('is-loading');
        }
    }

    if (catalogForm) {
        catalogForm.addEventListener('submit', (event) => {
            event.preventDefault();
            syncCatalogSearchValue();
            loadCatalogPage(buildCatalogUrl());
        });
    }

    if (catalogSearchForm) {
        catalogSearchForm.addEventListener('submit', (event) => {
            event.preventDefault();
            syncCatalogSearchValue();
            loadCatalogPage(buildCatalogUrl());
        });
    }

    if (catalogSearchInput) {
        catalogSearchInput.addEventListener('input', () => {
            syncCatalogSearchValue();
            clearTimeout(catalogSearchTimer);
            catalogSearchTimer = setTimeout(() => {
                loadCatalogPage(buildCatalogUrl());
            }, 320);
        });
    }

    if (catalogSortSelect) {
        catalogSortSelect.addEventListener('change', () => {
            loadCatalogPage(buildCatalogUrl());
        });
    }

    document.addEventListener('click', (event) => {
        const paginationLink = event.target.closest('[data-catalog-pagination] a[data-page-url]');

        if (paginationLink) {
            event.preventDefault();
            loadCatalogPage(paginationLink.dataset.pageUrl || paginationLink.getAttribute('href'));
            return;
        }

        const favoriteButton = event.target.closest('.favorite-toggle-btn');
        if (favoriteButton) {
            event.preventDefault();
            toggleFavoriteFromButton(favoriteButton);
        }
    });

    window.addEventListener('popstate', () => {
        if (catalogPage && catalogGrid) {
            loadCatalogPage(window.location.href, false);
        }
    });

    function setupAutoDismissAlerts() {
        document.querySelectorAll('[data-auto-dismiss]').forEach(alertNode => {
            const timeout = Number(alertNode.getAttribute('data-auto-dismiss') || 5000);

            if (alertNode.dataset.dismissScheduled === 'true') {
                return;
            }

            alertNode.dataset.dismissScheduled = 'true';

            setTimeout(() => {
                alertNode.classList.add('is-hiding');
                setTimeout(() => {
                    if (alertNode.parentElement) {
                        alertNode.remove();
                    }
                }, 380);
            }, timeout);
        });
    }

    setupAutoDismissAlerts();

    function setupFilterButtons(containerId) {
        const container = document.getElementById(containerId);
        if (!container) return;
        container.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                document.querySelectorAll('#topFilters .filter-btn, #categoryNav .filter-btn').forEach(b => b.classList.remove('active'));
                const cat = btn.getAttribute('data-cat') || btn.getAttribute('data-category') || 'todos';
                document.querySelectorAll('#topFilters .filter-btn, #categoryNav .filter-btn').forEach(b => {
                    const bCat = b.getAttribute('data-cat') || b.getAttribute('data-category') || 'todos';
                    if (bCat === cat) b.classList.add('active');
                });
                applyFilterAndSearch();
            });
        });
    }
    setupFilterButtons('topFilters');
    setupFilterButtons('categoryNav');

    function getComparison() {
        const key = storageKey('tamComparison');
        return JSON.parse(localStorage.getItem(key) || '[]');
    }

    function saveComparison(items) {
        const key = storageKey('tamComparison');
        localStorage.setItem(key, JSON.stringify(items));
    }

    function getComparatorUrl() {
        const bodyComparatorUrl = document.body ? document.body.dataset.comparatorUrl : '';
        return bodyComparatorUrl || '/comparador';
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
            // Sigue con parseo textual.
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

    function normalizeComparisonItem(id, name, price, specsInput, image, description) {
        const numericId = Number(id);
        const numericPrice = Number(price || 0);

        return {
            id: Number.isFinite(numericId) ? numericId : null,
            name: String(name || 'Producto sin nombre'),
            price: Number.isFinite(numericPrice) ? numericPrice : 0,
            specs: normalizeSpecsInput(specsInput),
            image: String(image || ''),
            description: String(description || ''),
        };
    }

    function showComparisonNotice(message, type = 'success') {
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
        }, 5000);
    }

    // Helper: obtener userId actual (preferencia: body dataset, luego localStorage)
    function getCurrentUserId() {
        try {
            const fromBody = document.body ? document.body.dataset.userId : null;
            if (fromBody) return String(fromBody);
        } catch (_) {}

        try {
            const fromStorage = localStorage.getItem('userId');
            if (fromStorage) return String(fromStorage);
        } catch (_) {}

        return null;
    }

    // Helper: nombrespaced storage key por usuario cuando hay userId
    function storageKey(base) {
        const uid = getCurrentUserId();
        return uid ? `${base}_user_${uid}` : base;
    }

    // Migrar datos anónimos (sin user) hacia la clave namespaced del usuario al entrar
    function migrateAnonymousData() {
        const uid = getCurrentUserId();
        if (!uid) return;

        ['tamFavorites', 'tamComparison'].forEach(base => {
            try {
                const baseRaw = localStorage.getItem(base);
                if (!baseRaw) return;

                const userKey = storageKey(base);
                const userRaw = localStorage.getItem(userKey);

                const baseArr = JSON.parse(baseRaw || '[]');
                const userArr = userRaw ? JSON.parse(userRaw || '[]') : [];

                // Merge avoiding duplicate ids
                const seen = new Set(userArr.map(i => String(i.id)));
                baseArr.forEach(it => { if (!seen.has(String(it.id))) userArr.push(it); });

                localStorage.setItem(userKey, JSON.stringify(userArr));
                localStorage.removeItem(base);
            } catch (e) {
                // ignore migration errors
            }
        });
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

    function updateFavoritesCount() {
        const countSpan = document.getElementById('navFavoritesCount');

        if (!countSpan) {
            return;
        }

        const favorites = getFavorites();
        const total = favorites.length;

        if (total > 0) {
            countSpan.textContent = total;
            countSpan.style.display = 'inline-flex';
        } else {
            countSpan.style.display = 'none';
        }
    }

    function syncFavoriteButtons() {
        const favorites = getFavorites();
        const favoriteIds = new Set(favorites.map(item => Number(item.id)).filter(Number.isFinite));

        document.querySelectorAll('.favorite-toggle-btn').forEach(button => {
            const productId = Number(button.dataset.productId);
            const isActive = favoriteIds.has(productId);
            button.classList.toggle('is-active', isActive);

            const icon = button.querySelector('i');
            if (icon) {
                icon.className = isActive ? 'fas fa-heart' : 'far fa-heart';
            }

            const textNode = button.querySelector('.favorite-btn-text');
            if (textNode) {
                textNode.textContent = isActive ? 'En favoritos' : 'Agregar a favoritos';
            }
        });
    }

    function toggleFavoriteFromButton(button) {
        const productId = Number(button.dataset.productId);
        const name = button.dataset.productName || 'Producto';
        const price = Number(button.dataset.productPrice || 0);
        const image = button.dataset.productImage || '';
        const description = button.dataset.productDescription || '';
        const specsInput = button.dataset.productSpecs || '';

        if (!Number.isFinite(productId)) {
            showComparisonNotice('No se pudo guardar este producto.', 'error');
            return;
        }

        const favorites = getFavorites();
        const existingIndex = favorites.findIndex(item => Number(item.id) === productId);

        if (existingIndex >= 0) {
            favorites.splice(existingIndex, 1);
            saveFavorites(favorites);
            updateFavoritesCount();
            syncFavoriteButtons();
            showComparisonNotice('Producto quitado de tus favoritos.', 'warning');
            return;
        }

        favorites.push({
            id: productId,
            name,
            price,
            image,
            description,
            specs: normalizeSpecsInput(specsInput),
        });

        saveFavorites(favorites);
        updateFavoritesCount();
        syncFavoriteButtons();
        showComparisonNotice('Producto agregado a favoritos.', 'success');
    }

    function pushProductToComparison(id, name, price, specsInput, image, description) {
        const comparison = getComparison();
        const item = normalizeComparisonItem(id, name, price, specsInput, image, description);

        if (!item.id) {
            console.error('No se pudo agregar el producto porque el id es inválido.');
            showComparisonNotice('Producto inválido.', 'error');
            return false;
        }

        if (comparison.some(existing => Number(existing.id) === item.id)) {
            showComparisonNotice('El producto ya está en tu comparador.', 'error');
            return false;
        }

        if (comparison.length >= 4) {
            showComparisonNotice('Solo puedes comparar hasta 4 productos.', 'error');
            return false;
        }

        comparison.push(item);
        saveComparison(comparison);
        updateComparatorCount();
        showComparisonNotice('Producto agregado al comparador.');
        return true;
    }

    window.handleAddToComparison = function(event, id, name, price, specsInput, image, description) {
        if (event && typeof event.preventDefault === 'function') {
            event.preventDefault();
        }

        pushProductToComparison(id, name, price, specsInput, image, description);
        return false;
    };

    window.addToComparison = function(id, name, price, specsInput, image, description) {
        pushProductToComparison(id, name, price, specsInput, image, description);
    };

    // Actualizar carrito
    function updateCartCount() {
        const countSpan = document.getElementById('navCartCount');

        if (!countSpan) {
            return;
        }

        // En Laravel el contador viene del servidor para reflejar el carrito real del usuario autenticado.
        if (countSpan.dataset.source === 'server') {
            return;
        }

        const rawCart = localStorage.getItem('tamCart');

        if (rawCart === null) {
            return;
        }

        const cart = JSON.parse(rawCart || '[]');
        const total = cart.reduce((acc, item) => acc + (item.quantity || 1), 0);
        countSpan.textContent = total;
    }

    updateCartCount();

    // Intentar migrar datos anónimos a cuenta de usuario si aplica
    try { migrateAnonymousData(); } catch (_) {}

    // Actualizar contador del comparador
    function updateComparatorCount() {
        const countSpan = document.getElementById('navComparatorCount');

        if (!countSpan) {
            return;
        }

        const key = storageKey('tamComparison');
        const rawComparison = localStorage.getItem(key);
        const comparison = rawComparison ? JSON.parse(rawComparison) : [];
        const total = comparison.length;

        if (total > 0) {
            countSpan.textContent = total;
            countSpan.style.display = 'inline-flex';
        } else {
            countSpan.style.display = 'none';
        }
    }

    updateComparatorCount();
    updateFavoritesCount();
    syncFavoriteButtons();

    // Exponer funciones útiles al scope global para otras páginas/scripts
    try {
        window.updateFavoritesCount = updateFavoritesCount;
        window.updateComparatorCount = updateComparatorCount;
        window.getFavorites = getFavorites;
    } catch (_) {}

    window.logout = function() {
        if (confirm('¿Cerrar sesión?')) {
            localStorage.removeItem('isLoggedIn');
            localStorage.removeItem('userId');
            localStorage.removeItem('userName');
            // actualizar UI a estado anónimo
            try { updateFavoritesCount(); } catch (_) {}
            try { updateComparatorCount(); } catch (_) {}
            try { updateCartCount(); } catch (_) {}
            window.location.href = "login.html";
        }
    };

})();

