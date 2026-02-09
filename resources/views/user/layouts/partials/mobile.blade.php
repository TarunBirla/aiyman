<!-- Mobile Sticky Top Bar -->
<div class="mobile-sticky-bar">
    <div class="mobile-sticky-top">
        <button class="mobile-menu-btn" id="mobileMenuBtn">
            <i data-lucide="menu" width="22" height="22"></i>
        </button>

        <!-- <a href="index.html" class="mobile-sticky-logo">
                <img src="assets/logo.png" alt="AIYMAN">
            </a> -->

        <div class="mobile-sticky-search">
            <i data-lucide="search" class="search-icon-left"></i>
            <input type="text" class="mobile-sticky-search-input" id="mobileSearchInput"
                placeholder="Search products..." autocomplete="off">
            <i data-lucide="camera" class="search-icon-right" id="mobileCameraBtn"></i>

            <!-- Mobile Search Dropdown -->
            <div class="mobile-search-dropdown" id="mobileSearchDropdown">
                <div class="mobile-search-section" id="mobileRecentSection">
                    <div class="mobile-search-section-header">
                        <span class="mobile-search-section-title">Recent Searches</span>
                        <button class="mobile-search-clear-btn" id="mobileClearRecent">Clear</button>
                    </div>
                    <div id="mobileRecentSearches"></div>
                </div>

                <div class="mobile-search-section" id="mobileResultsSection">
                    <div id="mobileResultsList"></div>
                </div>

                <div class="mobile-search-section" id="mobilePopularSection">
                    <div class="mobile-search-section-header">
                        <span class="mobile-search-section-title">Popular</span>
                    </div>
                    @foreach ($popularCategories as $category)
                        <a href="{{ route('products.category', $category->slug) }}" class="mobile-search-item">
                            <i data-lucide="trending-up"></i>
                            <span>{{ $category->name }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <button class="mobile-cart-btn" id="mobileCartBtn">
            <i data-lucide="handbag"></i>
            <span class="mobile-cart-badge" id="mobileCartBadge">2</span>
        </button>
    </div>
</div>

<!-- Mobile Menu Overlay -->
<div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>

<!-- Mobile Menu Sidebar -->
<nav class="mobile-menu-sidebar" id="mobileMenuSidebar">
    <div class="mobile-menu-header">
        <a href="{{ route('user.home') }}" class="mobile-menu-logo">
            <img src="{{ asset('assets/logo.png') }}" alt="AIYMAN">
        </a>
        <button class="mobile-menu-close" id="mobileMenuClose">
            <i data-lucide="x" width="20" height="20"></i>
        </button>
    </div>

    <div class="mobile-menu-content">
        <!-- Main Navigation -->
        <div class="mobile-menu-section">
            <a href="{{ route('user.home') }}"
                class="mobile-menu-item {{ request()->routeIs('home') ? 'active' : '' }}">
                <i data-lucide="home"></i>
                Home
            </a>
            <button class="mobile-menu-item" id="mobileCatalogToggle">
                <i data-lucide="grid-3x3"></i>
                Catalog
                <i data-lucide="chevron-down" class="mobile-menu-item-arrow"></i>
            </button>
            <div class="mobile-submenu" id="mobileCatalogSubmenu">
                @foreach ($headerCategories as $category)
                    <a href="{{ route('products.category', $category->slug) }}"
                        class="mobile-submenu-item">{{ $category->name }}</a>
                @endforeach
                <a href="{{ route('products.index') }}" class="mobile-submenu-item">View all products</a>
            </div>
        </div>

        <!-- Navigation Links -->
        <div class="mobile-menu-section">
            <span class="mobile-menu-section-title">Menu</span>
            <a href="#" class="mobile-menu-item">
                <i data-lucide="info"></i>
                About Us
            </a>
            <a href="#" class="mobile-menu-item">
                <i data-lucide="phone"></i>
                Contact
            </a>
            <a href="#" class="mobile-menu-item">
                <i data-lucide="briefcase"></i>
                Services
            </a>
            <a href="#" class="mobile-menu-item">
                <i data-lucide="headphones"></i>
                Support
            </a>
            <a href="{{ route('blog.index') }}" class="mobile-menu-item">
                <i data-lucide="file-text"></i>
                Blog
            </a>
            <a href="{{ route('products.index', ['on_sale' => 1]) }}" class="mobile-menu-item">
                <i data-lucide="percent"></i>
                Discounts
                <span class="mobile-menu-item-badge">Hot</span>
            </a>
        </div>

        <!-- Quick Links -->
        <div class="mobile-menu-section">
            <span class="mobile-menu-section-title">Quick Links</span>
            <a href="#" class="mobile-menu-item">
                <i data-lucide="truck"></i>
                Order Tracking
            </a>
            <a href="#" class="mobile-menu-item">
                <i data-lucide="help-circle"></i>
                FAQ
            </a>
            <a href="#" class="mobile-menu-item">
                <i data-lucide="store"></i>
                Become a Seller
            </a>
        </div>

        <!-- Account -->
        <div class="mobile-menu-section">
            <span class="mobile-menu-section-title">Account</span>
            @auth('user')
                <a href="{{ route('user.dashboard.profile') }}" class="mobile-menu-item">
                    <i data-lucide="user"></i>
                    {{ auth('user')->user()->first_name }}
                </a>
                <a href="{{ route('user.dashboard.orders.index') }}" class="mobile-menu-item">
                    <i data-lucide="package"></i>
                    Orders
                </a>
                <a href="{{ route('user.dashboard.reviews') }}" class="mobile-menu-item">
                    <i data-lucide="star"></i>
                    Reviews
                </a>
            @else
                <a href="{{ route('user.login') }}" class="mobile-menu-item">
                    <i data-lucide="user"></i>
                    Login / Register
                </a>
            @endauth
            @auth('user')
                <a href="{{ route('user.dashboard.wishlist.index') }}" class="mobile-menu-item">
                    <i data-lucide="heart"></i>
                    Wishlist
                    @if (auth('user')->user()->wishlist_count > 0)
                        <span
                            class="mobile-menu-item-badge wishlist-count">{{ auth('user')->user()->wishlist_count }}</span>
                    @endif
                </a>
            @else
                <a href="{{ route('user.login') }}" class="mobile-menu-item">
                    <i data-lucide="heart"></i>
                    Wishlist
                </a>
            @endauth
            <a href="{{ route('user.dashboard.checkout.index') }}" class="mobile-menu-item">
                <i data-lucide="handbag"></i>
                My Cart
                <span class="mobile-menu-item-badge" id="mobileSidebarCartBadge">2</span>
            </a>

            @auth('user')
                <div class="mobile-menu-divider"></div>
                <form action="{{ route('user.auth.logout') }}" method="POST" class="mobile-logout-form">
                    @csrf
                    <button type="submit" class="mobile-menu-item mobile-logout-btn">
                        <i data-lucide="log-out"></i>
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>

    <div class="mobile-menu-footer">
        <button class="mobile-menu-lang" id="mobileLangBtn">
            <span class="mobile-menu-lang-flag">🇷🇺</span>
            <span class="mobile-menu-lang-text">Russian</span>
            <i data-lucide="chevron-down" width="18" height="18" class="mobile-menu-lang-arrow"></i>
        </button>

        <div class="mobile-menu-contact">
            <a href="tel:+998907677868" class="mobile-menu-phone">
                <i data-lucide="phone"></i>
                +998 90 767 78 68
            </a>
            <span class="mobile-menu-hours">Call center: 9:00 - 19:00 daily</span>
        </div>

        <div class="mobile-menu-socials">
            <a href="#" class="mobile-menu-social">
                <i data-lucide="instagram"></i>
            </a>
            <a href="#" class="mobile-menu-social">
                <i data-lucide="youtube"></i>
            </a>
            <a href="#" class="mobile-menu-social">
                <i data-lucide="facebook"></i>
            </a>
            <a href="#" class="mobile-menu-social">
                <i data-lucide="send"></i>
            </a>
        </div>
    </div>
</nav>

<!-- Mobile Cart Overlay -->
<div class="mobile-cart-overlay" id="mobileCartOverlay"></div>

<!-- Mobile Cart Sidebar -->
<aside class="mobile-cart-sidebar" id="mobileCartSidebar">
    <div class="mobile-cart-header">
        <span class="mobile-cart-title">
            Shopping Cart
            <span class="mobile-cart-count" id="mobileCartCount">0 items</span>
        </span>
        <button class="mobile-cart-close" id="mobileCartClose">
            <i data-lucide="x" width="20" height="20"></i>
        </button>
    </div>

    <div class="mobile-cart-items" id="mobileCartItems">
        <!-- Items populated by JavaScript -->
        <div class="mobile-cart-empty">
            <div class="mobile-cart-empty-icon">🛒</div>
            <div class="mobile-cart-empty-text">Your cart is empty</div>
            <button class="mobile-cart-empty-btn" onclick="closeMobileCart(); window.location.href='/';">Start
                Shopping</button>
        </div>
    </div>

    <div class="mobile-cart-footer" id="mobileCartFooter" style="display: none;">
        <div class="mobile-cart-subtotal">
            <span>Subtotal</span>
            <span id="mobileCartSubtotal">0 UZS</span>
        </div>
        <div class="mobile-cart-total">
            <span class="mobile-cart-total-label">Total</span>
            <span class="mobile-cart-total-value" id="mobileCartTotal">0 UZS</span>
        </div>
        <button class="mobile-cart-checkout" onclick="window.location.href='{{ url('dashboard/checkout') }}'">
            <i data-lucide="lock" width="18" height="18"></i>
            Proceed to Checkout
        </button>
        <a href="#" class="mobile-cart-continue" onclick="closeMobileCart(); return false;">Continue
            Shopping</a>
    </div>
</aside>
