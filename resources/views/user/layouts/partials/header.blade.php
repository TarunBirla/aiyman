<!-- Top Bar -->
<div class="top-bar">
    <div class="top-bar-content">
        <div class="top-bar-left">
            <a href="#" class="top-bar-item">
                <span>🇺🇿 Tashkent</span>
                <i data-lucide="chevron-down" width="16" height="16"></i>
            </a>
            <a href="#" class="top-bar-item">
                <i data-lucide="truck" width="16" height="16"></i>
                <span>Order tracking</span>
            </a>
            <a href="#" class="top-bar-item">
                <i data-lucide="help-circle" width="16" height="16"></i>
                <span>FAQs</span>
            </a>
            <a href="#" class="top-bar-item">
                <span>Become a seller</span>
            </a>
        </div>
        <div class="lang-switch">
            <span class="flag-icon">🇷🇺</span>
            <span>RUS</span>
            <i data-lucide="chevron-down" width="16" height="16"></i>
        </div>
    </div>
</div>

<!-- Header -->
<div class="container">
    <div class="header">
        <div class="logo">
            <img src="{{ asset('assets/logo.png') }}" alt="" srcset=""
                style="width: 100%; height: 100%; object-fit: contain;"
                onclick="window.location.href = '{{ route('user.home') }}'">
        </div>
        <div class="header-right">
            <!-- Navigation Bar -->
            <div class="nav-bar">
                <ul class="nav-links">
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">Support</a></li>
                    <li><a href="{{ route('blog.index') }}">Blog</a></li>
                    <li><a href="{{ route('products.index', ['on_sale' => 1]) }}">Discounts</a></li>
                </ul>
            </div>

            <!-- Action Bar -->
            <div class="action-bar">
                <button class="catalog-btn" id="catalogBtn">
                    <i data-lucide="layers" width="20" height="20" class="icon-menu"></i>
                    <i data-lucide="x" width="20" height="20" class="icon-close"></i>
                    <span>Catalog</span>
                </button>
                <div class="search-container">
                    <i data-lucide="search" width="20" height="20" class="search-icon"></i>
                    <input type="text" class="search-input" id="searchInput" placeholder="Search" autocomplete="off">
                    <i data-lucide="camera" width="24" height="24" class="camera-icon"></i>

                    <!-- Search Dropdown -->
                    <div class="search-dropdown" id="searchDropdown">
                        <div class="search-dropdown-section" id="recentSearchesSection">
                            <div class="search-dropdown-header">
                                <span class="search-dropdown-title">You searched recently</span>
                                <a href="#" class="search-dropdown-clear" id="clearRecentSearches">Clear</a>
                            </div>
                            <div id="recentSearchesList"></div>
                        </div>

                        <div class="search-dropdown-section" id="searchResultsSection">
                            <div id="searchResultsList"></div>
                        </div>

                        <div class="search-dropdown-section" id="searchVendorsSection">
                            <div id="searchVendorsList"></div>
                        </div>
                    </div>
                </div>
                <div class="action-icons">
                    @auth('user')
                        <div class="user-dropdown-wrapper">
                            <button type="button" class="action-icon user-dropdown-trigger" id="userDropdownTrigger">
                                <i data-lucide="user" width="24" height="24"></i>
                                <span>{{ auth('user')->user()->first_name }}</span>
                                {{-- <i data-lucide="chevron-down" width="16" height="16" class="dropdown-chevron"></i> --}}
                            </button>

                            <div class="user-dropdown-menu" id="userDropdownMenu">
                                <div class="user-dropdown-header">
                                    <span class="user-dropdown-name">{{ auth('user')->user()->full_name }}</span>
                                    <span
                                        class="user-dropdown-email">{{ auth('user')->user()->email ?? auth('user')->user()->phone }}</span>
                                </div>

                                <div class="user-dropdown-links">
                                    <a href="{{ route('user.dashboard.profile') }}" class="user-dropdown-link">
                                        <i data-lucide="user" width="18" height="18"></i>
                                        Profile
                                    </a>
                                    <a href="{{ route('user.dashboard.orders.index') }}" class="user-dropdown-link">
                                        <i data-lucide="package" width="18" height="18"></i>
                                        Orders
                                    </a>
                                    <a href="{{ route('user.dashboard.reviews') }}" class="user-dropdown-link">
                                        <i data-lucide="star" width="18" height="18"></i>
                                        Reviews
                                    </a>
                                    <a href="{{ route('user.dashboard.wishlist.index') }}" class="user-dropdown-link">
                                        <i data-lucide="heart" width="18" height="18"></i>
                                        Wishlist
                                        @if (auth('user')->user()->wishlist_count > 0)
                                            <span
                                                class="user-dropdown-badge wishlist-count">{{ auth('user')->user()->wishlist_count }}</span>
                                        @endif
                                    </a>
                                    <a href="{{ route('user.dashboard.checkout.index') }}" class="user-dropdown-link">
                                        <i data-lucide="app-window" width="18" height="18"></i>
                                        Checkout
                                        <span
                                            class="user-dropdown-badge" id="desktopMenuCartBadge">2</span>
                                    </a>
                                </div>

                                <div class="user-dropdown-footer">
                                    <form action="{{ route('user.auth.logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="user-dropdown-logout">
                                            <i data-lucide="log-out" width="18" height="18"></i>
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('user.login') }}" class="action-icon">
                            <i data-lucide="user" width="24" height="24"></i>
                            <span>Login</span>
                        </a>
                    @endauth
                    @auth('user')
                        <a href="{{ route('user.dashboard.wishlist.index') }}" class="action-icon">
                            <i data-lucide="heart" width="24" height="24"></i>
                            <span>Wishlist</span>
                            @if (auth('user')->user()->wishlist_count > 0)
                                <span
                                    class="action-badge wishlist-count">{{ auth('user')->user()->wishlist_count }}</span>
                            @endif
                        </a>
                    @else
                        <a href="{{ route('user.login') }}" class="action-icon">
                            <i data-lucide="heart" width="24" height="24"></i>
                            <span>Wishlist</span>
                        </a>
                    @endauth


                    <a href="#" class="action-icon" id="cartIcon">
                        <div class="icon-wrapper">
                            <i data-lucide="handbag" width="24" height="24"></i>
                            <span class="cart-badge" style="display: none;">0</span>
                        </div>
                        <span>Cart</span>

                        <!-- Cart Dropdown -->
                        <div class="cart-dropdown" id="cartDropdown">
                            <div class="cart-dropdown-header">
                                <span class="cart-dropdown-title">Shopping Cart</span>
                                <button class="cart-dropdown-close" id="cartClose">&times;</button>
                            </div>

                            <div class="cart-dropdown-items">
                                <!-- Items populated by JavaScript -->
                                <div class="cart-empty">
                                    <div class="cart-empty-icon">🛒</div>
                                    <div class="cart-empty-text">Your cart is empty</div>
                                    <button class="cart-empty-btn" onclick="window.location.href='/'">Start
                                        Shopping</button>
                                </div>
                            </div>

                            <div class="cart-dropdown-footer" style="display: none;">
                                <div class="cart-total">
                                    <span class="cart-total-label">Total:</span>
                                    <span class="cart-total-amount">0 UZS</span>
                                </div>
                                <button class="cart-checkout-btn"
                                    onclick="window.location.href='{{ url('dashboard/checkout') }}'">Checkout</button>
                            </div>
                        </div>
                    </a>


                </div>
            </div>
            <!-- Mega Menu -->
            <div class="mega-menu" id="megaMenu">
                <div class="mega-menu-categories">
                    @foreach ($headerCategories as $index => $category)
                        <div class="mega-menu-category {{ $index === 0 ? 'active' : '' }}"
                            data-category="{{ $category->slug }}">
                            {{ $category->name }} <i data-lucide="chevron-right" width="16" height="16"></i>
                        </div>
                    @endforeach
                    <a class="mega-menu-category" data-category="all" href="{{ route('products.index') }}">
                        All Products <i data-lucide="chevron-right" width="16" height="16"></i>
                    </a>
                </div>

                <div class="mega-menu-content">
                    @foreach ($headerCategories as $index => $parentCategory)
                        <div class="mega-menu-panel {{ $index === 0 ? 'active' : '' }}"
                            data-panel="{{ $parentCategory->slug }}">

                            {{-- Subcategories Column --}}
                            <div class="mega-menu-column">
                                <div class="mega-menu-column-title">{{ $parentCategory->name }}</div>
                                <ul>
                                    @forelse($parentCategory->children->take(8) as $child)
                                        <li><a
                                                href="{{ route('products.category', $child->slug) }}">{{ $child->name }}</a>
                                        </li>
                                    @empty
                                        <li><a href="{{ route('products.category', $parentCategory->slug) }}">All
                                                {{ $parentCategory->name }}</a></li>
                                    @endforelse
                                    @if ($parentCategory->children->count() > 8)
                                        <li><a href="{{ route('products.category', $parentCategory->slug) }}"
                                                class="view-all-link">View all →</a></li>
                                    @endif
                                </ul>
                            </div>

                            {{-- Vendors Column --}}
                            {{-- <div class="mega-menu-column">
                                <div class="mega-menu-column-title">Top Sellers</div>
                                <ul>
                                    @foreach ($menuVendors as $vendor)
                                        <li><a
                                                href="{{ route('vendor.show', $vendor->slug) }}">{{ $vendor->business_name }}</a>
                                        </li>
                                    @endforeach
                                    <li><a href="{{ route('vendors.index') }}" class="view-all-link">All sellers
                                            →</a></li>
                                </ul>
                            </div> --}}

                            {{-- Featured Products Column --}}
                            <div class="mega-menu-column">
                                <div class="mega-menu-column-title">Popular Products</div>
                                <ul class="mega-menu-products">
                                    @foreach ($menuProducts->take(4) as $product)
                                        <li>
                                            <a href="{{ route('product.show', $product->slug) }}"
                                                class="mega-menu-product-item">
                                                <img src="{{ $product->thumbnail_url ?? asset('images/placeholder-product.png') }}"
                                                    alt="{{ $product->name }}">
                                                <span>{{ Str::limit($product->name, 25) }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            {{-- Sale/Promo Column --}}
                            <div class="mega-menu-column">
                                <div class="mega-menu-column-title">On Sale</div>
                                <ul class="mega-menu-products">
                                    @foreach ($menuSaleProducts->take(4) as $product)
                                        <li>
                                            <a href="{{ route('product.show', $product->slug) }}"
                                                class="mega-menu-product-item">
                                                <img src="{{ $product->thumbnail_url ?? asset('images/placeholder-product.png') }}"
                                                    alt="{{ $product->name }}">
                                                <div class="mega-menu-product-info">
                                                    <span>{{ Str::limit($product->name, 20) }}</span>
                                                    <span
                                                        class="mega-menu-product-price">{{ number_format($product->sale_price, 0, '', ' ') }}
                                                        UZS</span>
                                                </div>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
