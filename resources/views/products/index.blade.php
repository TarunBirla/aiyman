@extends('user.layouts.app')

@section('title', $category ? $category->name : __('All Products'))

@section('content')
    <!-- Mobile Filter Toggle Button -->
    <div class="mobile-filter-bar">
        <button class="filter-toggle-btn" id="filterToggleBtn">
            <i data-lucide="sliders" width="18" height="18"></i>
            <span>Filters</span>
        </button>
        <div class="active-filters-count" id="activeFiltersCount" style="{{ $activeFiltersCount > 0 ? '' : 'display:none' }}">
            {{ $activeFiltersCount }}</div>
    </div>

    <!-- Filter Overlay -->
    <div class="filter-overlay" id="filterOverlay"></div>

    <!-- Product List Container -->
    <div class="product-list-container">

        <!-- Filters Sidebar -->
        <aside class="filters-sidebar" id="filtersSidebar">
            <form method="GET" action="{{ $category ? route('products.category', $category) : route('products.index') }}"
                id="filtersForm">
                <!-- Preserve search query -->
                @if (request('q'))
                    <input type="hidden" name="q" value="{{ request('q') }}">
                @endif
                @if (request('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif

                <!-- Hidden inputs for price (these will be submitted) -->
                <input type="hidden" name="price_min" id="priceMinHidden" value="{{ $priceMin }}">
                <input type="hidden" name="price_max" id="priceMaxHidden" value="{{ $priceMax }}">

                <!-- Mobile Filter Header -->
                <div class="mobile-filter-header">
                    <span class="mobile-filter-title">Filters</span>
                    <button type="button" class="filter-close-btn" id="filterCloseBtn">
                        <i data-lucide="x" width="24" height="24"></i>
                    </button>
                </div>

                <div class="filters-header">
                    <i data-lucide="sliders" width="20" height="20"></i>
                    <span>Filters</span>
                </div>

                <!-- Categories Filter -->
                <div class="filter-section">
                    <div class="filter-title">All categories</div>
                    <div class="category-tree">
                        {{-- All Categories Link --}}
                        <a href="{{ route('products.index') }}" class="category-item {{ !$category ? 'active' : '' }}">
                            All Categories
                        </a>
                        @foreach ($categories as $parentCategory)
                            <a href="{{ route('products.category', $parentCategory) }}"
                                class="category-item {{ $category && $category->id === $parentCategory->id ? 'active' : '' }}">
                                {{ $parentCategory->name }}
                            </a>
                            @foreach ($parentCategory->children as $childCategory)
                                <a href="{{ route('products.category', $childCategory) }}"
                                    class="category-item subcategory {{ $category && $category->id === $childCategory->id ? 'active' : '' }}">
                                    {{ $childCategory->name }}
                                </a>
                            @endforeach
                        @endforeach
                    </div>
                </div>

                <!-- Price Filter -->
                <div class="filter-section">
                    <div class="filter-title">Price, soum</div>
                    <div class="price-inputs">
                        <input type="text" class="price-input" id="priceMin" placeholder="from 0"
                            value="{{ number_format($priceMin, 0, '', ' ') }}">
                        <input type="text" class="price-input" id="priceMax"
                            placeholder="to {{ number_format($priceRange['max'], 0, '', ' ') }}"
                            value="{{ number_format($priceMax, 0, '', ' ') }}">
                    </div>
                    <div class="price-slider-container">
                        <div class="price-slider-track-bg"></div>
                        <div class="price-slider-track-fill" id="sliderFill"></div>
                        <input type="range" class="price-range-input" id="priceRangeMin" min="0"
                            max="{{ $priceRange['max'] }}" value="{{ $priceMin }}" step="1000">
                        <input type="range" class="price-range-input" id="priceRangeMax" min="0"
                            max="{{ $priceRange['max'] }}" value="{{ $priceMax }}" step="1000">
                    </div>
                </div>

                <!-- Discount Filter -->
                <div class="filter-section">
                    <div class="filter-title">Special Offers</div>
                    <div class="filter-options">
                        <div class="filter-option discount-filter">
                            <input type="checkbox" id="on_sale" name="on_sale" value="1"
                                {{ request()->boolean('on_sale') ? 'checked' : '' }}>
                            <label for="on_sale">
                                <span class="discount-badge">%</span>
                                On Sale
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Dosage Form Filter (Purpose) -->
                @if ($dosageForms->isNotEmpty())
                    <div class="filter-section">
                        <div class="filter-title">Purpose</div>
                        <div class="filter-options">
                            @foreach ($dosageForms as $form)
                                <div class="filter-option">
                                    <input type="checkbox" id="dosage_{{ $loop->index }}" name="dosage_forms[]"
                                        value="{{ $form }}"
                                        {{ in_array($form, (array) request('dosage_forms', [])) ? 'checked' : '' }}>
                                    <label
                                        for="dosage_{{ $loop->index }}">{{ \App\Models\Product::DOSAGE_FORMS[$form] ?? ucfirst($form) }}</label>
                                </div>
                            @endforeach
                        </div>
                        @if ($dosageForms->count() > 5)
                            <button type="button" class="show-all-btn">Show all</button>
                        @endif
                    </div>
                @endif

                <!-- Manufacturer Filter -->
                @if ($manufacturers->isNotEmpty())
                    <div class="filter-section">
                        <div class="filter-title">Manufacturer</div>
                        <div class="filter-options">
                            @foreach ($manufacturers as $manufacturer)
                                <div class="filter-option">
                                    <input type="checkbox" id="manufacturer_{{ $loop->index }}" name="manufacturers[]"
                                        value="{{ $manufacturer }}"
                                        {{ in_array($manufacturer, (array) request('manufacturers', [])) ? 'checked' : '' }}>
                                    <label for="manufacturer_{{ $loop->index }}">{{ $manufacturer }}</label>
                                </div>
                            @endforeach
                        </div>
                        @if ($manufacturers->count() > 5)
                            <button type="button" class="show-all-btn">Show all</button>
                        @endif
                    </div>
                @endif

                <!-- Mobile Filter Footer -->
                <div class="mobile-filter-footer">
                    <button type="button" class="filter-reset-btn" id="filterResetBtn">
                        <i data-lucide="refresh-ccw" width="16" height="16"></i>
                        Reset
                    </button>
                    <button type="submit" class="filter-apply-btn" id="filterApplyBtn">
                        Show {{ $products->total() }} products
                    </button>
                </div>
            </form>
        </aside>

        <!-- Products Area -->
        <main class="products-area">
            <!-- Products Header -->
            <div class="products-header">
                <div>
                    <h1 class="products-title">{{ $category ? $category->name : __('All Products') }}</h1>
                    <p class="products-count">{{ $products->total() }} products</p>
                </div>
            </div>

            <!-- Active Filters (Desktop) -->
            @if ($category || $priceMin > 0 || $priceMax < $priceRange['max'] || request('dosage_forms') || request('manufacturers') || request('on_sale'))
                <div class="active-filters-desktop">
                    {{-- Category Filter --}}
                    @if ($category)
                        <a href="{{ route('products.index', request()->except('page')) }}" class="filter-tag">
                            <span>{{ $category->name }}</span>
                            <i data-lucide="x" width="14" height="14"></i>
                        </a>
                    @endif

                    {{-- Price Filter --}}
                    @if ($priceMin > 0 || $priceMax < $priceRange['max'])
                        @php
                            $priceUrl = $category
                                ? route(
                                    'products.category',
                                    array_merge([$category], request()->except(['price_min', 'price_max', 'page'])),
                                )
                                : route('products.index', request()->except(['price_min', 'price_max', 'page']));
                        @endphp
                        <a href="{{ $priceUrl }}" class="filter-tag">
                            <span>{{ number_format($priceMin, 0, '', ' ') }} - {{ number_format($priceMax, 0, '', ' ') }}
                                UZS</span>
                            <i data-lucide="x" width="14" height="14"></i>
                        </a>
                    @endif

                    <!-- Discount Filter -->
                    @if (request()->boolean('on_sale'))
                        @php
                            $params = request()->except(['on_sale', 'page']);
                            $removeUrl = $category
                                ? route('products.category', array_merge([$category], $params))
                                : route('products.index', $params);
                        @endphp
                        <a href="{{ $removeUrl }}" class="filter-tag discount-tag">
                            <span class="discount-badge-small">%</span>
                            <span>On Sale</span>
                            <i data-lucide="x" width="14" height="14"></i>
                        </a>
                    @endif

                    {{-- Dosage Forms --}}
                    @if (request('dosage_forms'))
                        @foreach ((array) request('dosage_forms') as $form)
                            @php
                                $remainingForms = array_diff((array) request('dosage_forms'), [$form]);
                                $params = request()->except(['dosage_forms', 'page']);
                                if (!empty($remainingForms)) {
                                    $params['dosage_forms'] = array_values($remainingForms);
                                }
                                $removeUrl = $category
                                    ? route('products.category', array_merge([$category], $params))
                                    : route('products.index', $params);
                            @endphp
                            <a href="{{ $removeUrl }}" class="filter-tag">
                                <span>{{ \App\Models\Product::DOSAGE_FORMS[$form] ?? ucfirst($form) }}</span>
                                <i data-lucide="x" width="14" height="14"></i>
                            </a>
                        @endforeach
                    @endif

                    {{-- Manufacturers --}}
                    @if (request('manufacturers'))
                        @foreach ((array) request('manufacturers') as $manufacturer)
                            @php
                                $remainingManufacturers = array_diff((array) request('manufacturers'), [$manufacturer]);
                                $params = request()->except(['manufacturers', 'page']);
                                if (!empty($remainingManufacturers)) {
                                    $params['manufacturers'] = array_values($remainingManufacturers);
                                }
                                $removeUrl = $category
                                    ? route('products.category', array_merge([$category], $params))
                                    : route('products.index', $params);
                            @endphp
                            <a href="{{ $removeUrl }}" class="filter-tag">
                                <span>{{ $manufacturer }}</span>
                                <i data-lucide="x" width="14" height="14"></i>
                            </a>
                        @endforeach
                    @endif

                    {{-- Clear All --}}
                    <a href="{{ route('products.index') }}" class="filter-tag clear-all">
                        <i data-lucide="refresh-ccw" width="14" height="14"></i>
                        <span>Clear all</span>
                    </a>
                </div>
            @endif

            <!-- Product Tabs -->
            @if ($subcategories->isNotEmpty())
                <div class="products-tabs-wrapper">
                    <button class="arrow-btn arrow-prev">
                        <i data-lucide="chevron-left" width="18" height="18"></i>
                    </button>

                    <div class="products-tabs">
                        @foreach ($subcategories as $subcat)
                            <a href="{{ route('products.category', $subcat) }}"
                                class="tab-btn {{ $category && $category->id === $subcat->id ? 'active' : '' }}">
                                {{ $subcat->name }}
                            </a>
                        @endforeach
                    </div>

                    <button class="arrow-btn arrow-next">
                        <i data-lucide="chevron-right" width="18" height="18"></i>
                    </button>
                </div>
            @endif

            <!-- Products Grid -->
            <div class="products-list-grid">
                @forelse($products as $product)
                    <x-product-card :product="$product" />
                @empty
                    <div class="no-products-found">
                        <i data-lucide="package-x" width="64" height="64"></i>
                        <h3>No products found</h3>
                        <p>Try adjusting your filters or search criteria</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if ($products->hasPages())
                <div class="pagination-container">
                    @if ($products->hasMorePages())
                        <button class="show-more-btn" id="showMoreBtn" data-url="{{ $products->nextPageUrl() }}">
                            Show more
                        </button>
                    @endif

                    <div class="pagination">
                        {{-- Previous --}}
                        @if ($products->onFirstPage())
                            <span class="pagination-btn prev disabled">
                                <i data-lucide="arrow-left" width="18" height="18"></i>
                                Previous
                            </span>
                        @else
                            <a href="{{ $products->previousPageUrl() }}" class="pagination-btn prev">
                                <i data-lucide="arrow-left" width="18" height="18"></i>
                                Previous
                            </a>
                        @endif

                        {{-- Page Numbers --}}
                        @php
                            $currentPage = $products->currentPage();
                            $lastPage = $products->lastPage();
                        @endphp

                        @for ($i = 1; $i <= $lastPage; $i++)
                            @if ($i == 1 || $i == $lastPage || abs($i - $currentPage) <= 1)
                                @if ($i == $currentPage)
                                    <span class="pagination-btn active">{{ $i }}</span>
                                @else
                                    <a href="{{ $products->url($i) }}" class="pagination-btn">{{ $i }}</a>
                                @endif
                            @elseif($i == 2 && $currentPage > 4)
                                <span class="pagination-dots">...</span>
                            @elseif($i == $lastPage - 1 && $currentPage < $lastPage - 3)
                                <span class="pagination-dots">...</span>
                            @endif
                        @endfor

                        {{-- Next --}}
                        @if ($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" class="pagination-btn next">
                                Next
                                <i data-lucide="arrow-right" width="18" height="18"></i>
                            </a>
                        @else
                            <span class="pagination-btn next disabled">
                                Next
                                <i data-lucide="arrow-right" width="18" height="18"></i>
                            </span>
                        @endif
                    </div>
                </div>
            @endif
        </main>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tab arrows scroll functionality
            const tabsContainer = document.querySelector('.products-tabs');
            const arrowPrev = document.querySelector('.arrow-prev');
            const arrowNext = document.querySelector('.arrow-next');

            if (tabsContainer && arrowPrev && arrowNext) {
                arrowPrev.addEventListener('click', () => {
                    tabsContainer.scrollBy({
                        left: -200,
                        behavior: 'smooth'
                    });
                });

                arrowNext.addEventListener('click', () => {
                    tabsContainer.scrollBy({
                        left: 200,
                        behavior: 'smooth'
                    });
                });
            }

            // Show all buttons
            const showAllBtns = document.querySelectorAll('.show-all-btn');
            showAllBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const filterSection = btn.closest('.filter-section');
                    const filterOptions = filterSection.querySelector('.filter-options');

                    if (filterOptions.classList.contains('expanded')) {
                        filterOptions.classList.remove('expanded');
                        btn.textContent = 'Show all';
                    } else {
                        filterOptions.classList.add('expanded');
                        btn.textContent = 'Show less';
                    }
                });
            });

            // Mobile Filter Drawer Functionality
            const filterToggleBtn = document.getElementById('filterToggleBtn');
            const filterCloseBtn = document.getElementById('filterCloseBtn');
            const filterOverlay = document.getElementById('filterOverlay');
            const filtersSidebar = document.getElementById('filtersSidebar');
            const filterResetBtn = document.getElementById('filterResetBtn');
            const filtersForm = document.getElementById('filtersForm');

            function openFilterDrawer() {
                filtersSidebar.classList.add('active');
                filterOverlay.classList.add('active');
                document.body.classList.add('filter-open');
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            }

            function closeFilterDrawer() {
                filtersSidebar.classList.remove('active');
                filterOverlay.classList.remove('active');
                document.body.classList.remove('filter-open');
            }

            if (filterToggleBtn) filterToggleBtn.addEventListener('click', openFilterDrawer);
            if (filterCloseBtn) filterCloseBtn.addEventListener('click', closeFilterDrawer);
            if (filterOverlay) filterOverlay.addEventListener('click', closeFilterDrawer);

            // Reset filters
            if (filterResetBtn) {
                filterResetBtn.addEventListener('click', () => {
                    const checkboxes = filtersSidebar.querySelectorAll('input[type="checkbox"]');
                    checkboxes.forEach(checkbox => checkbox.checked = false);

                    const maxPrice = {{ $priceRange['max'] }};

                    document.getElementById('priceMin').value = '0';
                    document.getElementById('priceMax').value = formatPrice(maxPrice);
                    document.getElementById('priceRangeMin').value = 0;
                    document.getElementById('priceRangeMax').value = maxPrice;
                    document.getElementById('priceMinHidden').value = 0;
                    document.getElementById('priceMaxHidden').value = maxPrice;

                    updateSliderFill();
                    updateActiveFiltersCount();
                });
            }

            function updateActiveFiltersCount() {
                const checkboxes = filtersSidebar.querySelectorAll('input[type="checkbox"]:checked');
                const countElement = document.getElementById('activeFiltersCount');
                let count = checkboxes.length;

                // Check price filters
                const minVal = parseInt(document.getElementById('priceRangeMin').value) || 0;
                const maxVal = parseInt(document.getElementById('priceRangeMax').value) ||
                    {{ $priceRange['max'] }};
                if (minVal > 0) count++;
                if (maxVal < {{ $priceRange['max'] }}) count++;

                if (countElement) {
                    countElement.textContent = count;
                    countElement.style.display = count > 0 ? 'block' : 'none';
                }
            }

            const filterCheckboxes = filtersSidebar.querySelectorAll('input[type="checkbox"]');
            filterCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateActiveFiltersCount);
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && filtersSidebar.classList.contains('active')) {
                    closeFilterDrawer();
                }
            });

            // Touch swipe
            let touchStartY = 0;
            filtersSidebar.addEventListener('touchstart', (e) => {
                touchStartY = e.changedTouches[0].screenY;
            }, {
                passive: true
            });

            filtersSidebar.addEventListener('touchend', (e) => {
                const touchEndY = e.changedTouches[0].screenY;
                if (touchEndY - touchStartY > 100) {
                    closeFilterDrawer();
                }
            }, {
                passive: true
            });

            // Price Range Slider
            const priceRangeMin = document.getElementById('priceRangeMin');
            const priceRangeMax = document.getElementById('priceRangeMax');
            const priceInputMin = document.getElementById('priceMin');
            const priceInputMax = document.getElementById('priceMax');
            const priceMinHidden = document.getElementById('priceMinHidden');
            const priceMaxHidden = document.getElementById('priceMaxHidden');
            const sliderFill = document.getElementById('sliderFill');

            const minPrice = 0;
            const maxPrice = {{ $priceRange['max'] }};
            const minGap = Math.max(10000, Math.floor(maxPrice * 0.01));

            function formatPrice(value) {
                return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
            }

            function parsePrice(value) {
                return parseInt(String(value).replace(/\s/g, '')) || 0;
            }

            function updateSliderFill() {
                const minVal = parseInt(priceRangeMin.value);
                const maxVal = parseInt(priceRangeMax.value);
                const range = maxPrice - minPrice;

                if (range > 0) {
                    const minPercent = ((minVal - minPrice) / range) * 100;
                    const maxPercent = ((maxVal - minPrice) / range) * 100;

                    sliderFill.style.left = minPercent + '%';
                    sliderFill.style.width = (maxPercent - minPercent) + '%';
                }
            }

            // Sync hidden inputs with slider values
            function syncHiddenInputs() {
                priceMinHidden.value = parseInt(priceRangeMin.value);
                priceMaxHidden.value = parseInt(priceRangeMax.value);
            }

            // Debounce for auto-submit
            let priceChangeTimeout = null;
            const isDesktop = window.innerWidth >= 1024;

            function handlePriceChange() {
                syncHiddenInputs();
                updateActiveFiltersCount();

                if (isDesktop) {
                    clearTimeout(priceChangeTimeout);
                    priceChangeTimeout = setTimeout(() => {
                        filtersForm.submit();
                    }, 800);
                }
            }

            priceRangeMin.addEventListener('input', function() {
                let minVal = parseInt(this.value);
                let maxVal = parseInt(priceRangeMax.value);

                if (minVal > maxVal - minGap) {
                    minVal = maxVal - minGap;
                    this.value = minVal;
                }

                priceInputMin.value = formatPrice(minVal);
                updateSliderFill();
                syncHiddenInputs();
            });

            priceRangeMax.addEventListener('input', function() {
                let minVal = parseInt(priceRangeMin.value);
                let maxVal = parseInt(this.value);

                if (maxVal < minVal + minGap) {
                    maxVal = minVal + minGap;
                    this.value = maxVal;
                }

                priceInputMax.value = formatPrice(maxVal);
                updateSliderFill();
                syncHiddenInputs();
            });

            // Submit on change (mouseup/touchend) for desktop
            priceRangeMin.addEventListener('change', handlePriceChange);
            priceRangeMax.addEventListener('change', handlePriceChange);

            priceInputMin.addEventListener('change', function() {
                let value = parsePrice(this.value);
                value = Math.max(minPrice, Math.min(value, parseInt(priceRangeMax.value) - minGap));
                this.value = formatPrice(value);
                priceRangeMin.value = value;
                updateSliderFill();
                handlePriceChange();
            });

            priceInputMax.addEventListener('change', function() {
                let value = parsePrice(this.value);
                value = Math.max(parseInt(priceRangeMin.value) + minGap, Math.min(value, maxPrice));
                this.value = formatPrice(value);
                priceRangeMax.value = value;
                updateSliderFill();
                handlePriceChange();
            });

            priceInputMin.addEventListener('blur', function() {
                this.value = formatPrice(parsePrice(this.value));
            });

            priceInputMax.addEventListener('blur', function() {
                this.value = formatPrice(parsePrice(this.value));
            });

            [priceInputMin, priceInputMax].forEach(input => {
                input.addEventListener('keypress', function(e) {
                    if (!/[\d\s]/.test(e.key) && e.key !== 'Backspace' && e.key !== 'Delete') {
                        e.preventDefault();
                    }
                });
            });

            // Initialize
            updateSliderFill();
            syncHiddenInputs();

            // Auto-submit on desktop for checkboxes
            if (isDesktop) {
                filterCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', () => {
                        filtersForm.submit();
                    });
                });
            }
        });
    </script>
@endpush
