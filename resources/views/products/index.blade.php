@extends('layouts.app')

@section('title', 'Catálogo')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pages/catalogo.css') }}?v={{ @filemtime(public_path('assets/css/pages/catalogo.css')) }}">
@endpush

@section('content')
<div class="catalogo-container" data-catalog-page>
    @if(session('success'))
        <div class="catalogo-alert success auto-dismiss-alert" data-auto-dismiss="5000">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="catalogo-alert error auto-dismiss-alert" data-auto-dismiss="5000">{{ session('error') }}</div>
    @endif

    <aside class="sidebar">
        <h3>Filtros avanzados</h3>
        <form action="{{ route('products.index') }}" method="GET" data-catalog-form>
            <input type="hidden" name="sort" id="catalogSortHidden" value="{{ request('sort', 'recientes') }}">
            <input type="hidden" name="search" id="catalogSearchHidden" value="{{ request('search') }}">
            <div class="filter-group">
                <h4>Categoría</h4>
                <select name="category_id" id="catalogCategorySelect">
                    <option value="">Todas</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->descripcion }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <h4>Subcategoría</h4>
                <select name="subcategory_id" id="catalogSubcategorySelect">
                    <option value="">Todas</option>
                    @foreach($subcategories as $subcategory)
                        <option
                            value="{{ $subcategory->id }}"
                            data-category-id="{{ $subcategory->categoria_id }}"
                            {{ (string) request('subcategory_id') === (string) $subcategory->id ? 'selected' : '' }}
                        >
                            {{ $subcategory->descripcion }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <h4>Marca</h4>
                <select name="brand">
                    <option value="">Todas</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand }}" {{ request('brand') === $brand ? 'selected' : '' }}>{{ $brand }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <h4>Precio</h4>
                <input type="number" name="min_price" min="0" value="{{ request('min_price') }}" placeholder="Mínimo">
                <input type="number" name="max_price" min="0" value="{{ request('max_price') }}" placeholder="Máximo" class="price-max-input">
            </div>
            <div class="filter-group">
                <h4>Disponibilidad</h4>
                <select name="availability">
                    <option value="all" {{ request('availability', 'all') === 'all' ? 'selected' : '' }}>Todos</option>
                    <option value="in_stock" {{ request('availability') === 'in_stock' ? 'selected' : '' }}>Disponibles</option>
                    <option value="out_of_stock" {{ request('availability') === 'out_of_stock' ? 'selected' : '' }}>Sin stock</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Aplicar filtros avanzados</button>
        </form>
    </aside>

    <div class="catalogo-content">
        <div class="catalogo-header">
            <h1>Nuestros Productos</h1>
            <div class="catalog-toolbar">
                <form class="catalog-main-search" data-catalog-search-form>
                    <label for="catalogLiveSearch">Buscador principal</label>
                    <div class="catalog-main-search-field">
                        <input
                            type="text"
                            id="catalogLiveSearch"
                            data-catalog-search-input
                            value="{{ request('search') }}"
                            placeholder="Busca productos en tiempo real..."
                            autocomplete="off"
                        >
                        <button type="submit" class="btn btn-primary">Buscar</button>
                    </div>
                </form>
                <div class="sort-section">
                    <label for="catalogSortSelect">Ordenar por:</label>
                    <select id="catalogSortSelect" aria-label="Ordenar productos">
                        <option value="recientes" {{ request('sort', 'recientes') === 'recientes' ? 'selected' : '' }}>Productos recientes</option>
                        <option value="precio-asc" {{ request('sort') === 'precio-asc' ? 'selected' : '' }}>Precio: Menor a Mayor</option>
                        <option value="precio-desc" {{ request('sort') === 'precio-desc' ? 'selected' : '' }}>Precio: Mayor a Menor</option>
                        <option value="alfa-asc" {{ request('sort') === 'alfa-asc' ? 'selected' : '' }}>Nombre A-Z</option>
                        <option value="alfa-desc" {{ request('sort') === 'alfa-desc' ? 'selected' : '' }}>Nombre Z-A</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="catalog-results" data-catalog-results aria-live="polite">
            <div class="products-grid" data-catalog-grid>
            @forelse($products as $product)
                <article class="product-card">
                    <img src="{{ asset($product->imagen ?: 'assets/img/placeholders/producto.svg') }}" alt="{{ $product->nombre }}" loading="lazy">
                    <h3>{{ $product->nombre }}</h3>
                    <div class="price">${{ number_format($product->precio, 0, ',', '.') }}</div>
                    <div class="product-rating-summary" aria-label="Calificación promedio del producto">
                        @php($summary = $product->rating_summary)
                        <div class="stars" aria-hidden="true">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="star {{ $i <= round($summary['average']) ? 'filled' : '' }}">★</span>
                            @endfor
                        </div>
                        <span class="rating-text">{{ number_format($summary['average'], 1) }} · {{ $summary['count'] }} {{ $summary['count'] === 1 ? 'valoración' : 'valoraciones' }}</span>
                    </div>
                    <p>{{ Str::limit($product->descripcion, 80) }}</p>
                    <div class="product-stock {{ (int) $product->stock > 0 ? 'in-stock' : 'out-of-stock' }}">
                        @if((int) $product->stock > 0)
                            Stock disponible: {{ (int) $product->stock }}
                        @else
                            SIN STOCK
                        @endif
                    </div>
                    <div class="product-card-actions">
                        @auth
                            @if((int) $product->stock > 0)
                                <form action="{{ route('cart.add') }}" method="POST" class="inline-cart-form">
                                    @csrf
                                    <input type="hidden" name="producto_id" value="{{ $product->id }}">
                                    <button type="submit" class="btn btn-primary">Agregar al carrito</button>
                                </form>
                            @else
                                <button type="button" class="btn btn-disabled" disabled>No disponible</button>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary">Inicia sesión para comprar</a>
                        @endauth
                        <a href="{{ route('cart.index') }}" class="btn btn-secondary">Ir al carrito</a>
                        <button type="button" class="btn btn-ghost favorite-toggle-btn" data-product-id="{{ $product->id }}" data-product-name="{{ $product->nombre }}" data-product-price="{{ $product->precio }}" data-product-image="{{ asset($product->imagen ?: 'assets/img/placeholders/producto.svg') }}" data-product-description="{{ $product->descripcion }}" data-product-specs="{{ $product->caracteristicas_tecnicas }}">
                            <i class="far fa-heart"></i>
                            <span class="favorite-btn-text">Agregar a favoritos</span>
                        </button>
                        <a href="{{ route('products.show', $product) }}" class="btn btn-secondary">Ver detalle</a>
                        <a href="{{ route('comparador', ['pid' => $product->id, 'pn' => $product->nombre, 'pp' => $product->precio, 'pi' => asset($product->imagen ?: 'assets/img/placeholders/producto.svg'), 'pd' => \Illuminate\Support\Str::limit($product->descripcion, 180), 'ps' => $product->caracteristicas_tecnicas, 'ra' => $product->rating_summary['average'] ?? 0, 'rc' => $product->rating_summary['count'] ?? 0]) }}" onclick="return handleAddToComparison(event, {{ $product->id }}, {!! json_encode($product->nombre) !!}, {{ $product->precio }}, {!! json_encode($product->caracteristicas_tecnicas) !!}, {!! json_encode(asset($product->imagen ?: 'assets/img/placeholders/producto.svg')) !!}, {!! json_encode($product->descripcion) !!})" class="btn btn-compare">Comparar</a>
                    </div>
                </article>
            @empty
                <div class="no-products">
                    <h3>No se encontraron productos</h3>
                    <p>Intenta ajustar tus filtros de búsqueda.</p>
                </div>
            @endforelse
            </div>

            @if($products->hasPages())
                <nav class="catalog-pagination" aria-label="Paginación de productos" data-catalog-pagination>
                    @if($products->onFirstPage())
                        <span class="pagination-btn is-disabled">Anterior</span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}" class="pagination-btn" data-page-url="{{ $products->previousPageUrl() }}">Anterior</a>
                    @endif

                    @foreach(range(1, $products->lastPage()) as $page)
                        <a href="{{ $products->url($page) }}" class="pagination-btn {{ $page === $products->currentPage() ? 'is-active' : '' }}" data-page-url="{{ $products->url($page) }}">{{ $page }}</a>
                    @endforeach

                    @if($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}" class="pagination-btn" data-page-url="{{ $products->nextPageUrl() }}">Siguiente</a>
                    @else
                        <span class="pagination-btn is-disabled">Siguiente</span>
                    @endif
                </nav>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const categorySelect = document.getElementById('catalogCategorySelect');
        const subcategorySelect = document.getElementById('catalogSubcategorySelect');
        const sortSelect = document.getElementById('catalogSortSelect');
        const sortHiddenInput = document.getElementById('catalogSortHidden');

        if (!categorySelect || !subcategorySelect) {
            return;
        }

        function syncSubcategories() {
            const selectedCategory = categorySelect.value;

            Array.from(subcategorySelect.options).forEach(option => {
                const optionCategoryId = option.getAttribute('data-category-id');

                if (!optionCategoryId) {
                    option.hidden = false;
                    return;
                }

                option.hidden = selectedCategory !== '' && optionCategoryId !== selectedCategory;
            });

            const selectedOption = subcategorySelect.options[subcategorySelect.selectedIndex];
            if (selectedOption && selectedOption.hidden) {
                subcategorySelect.value = '';
            }
        }

        categorySelect.addEventListener('change', syncSubcategories);
        syncSubcategories();

        if (sortSelect && sortHiddenInput) {
            const syncSort = () => {
                sortHiddenInput.value = sortSelect.value || 'recientes';
            };

            sortSelect.addEventListener('change', syncSort);
            syncSort();
        }
    })();
</script>
@endpush
