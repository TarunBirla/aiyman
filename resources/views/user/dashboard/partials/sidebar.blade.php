<!-- Dashboard Sidebar -->
<aside class="dashboard-sidebar">
    <div class="sidebar-header">{{ auth('user')->user()->full_name }}</div>
    <nav class="sidebar-nav">
        <a href="{{ route('user.dashboard.profile') }}"
            class="sidebar-link {{ request()->routeIs('user.dashboard.profile*') ? 'active' : '' }}">
            Profile
        </a>
        <a href="{{ route('user.dashboard.orders.index') }}"
            class="sidebar-link {{ request()->routeIs('user.dashboard.orders*') ? 'active' : '' }}">
            Orders
        </a>
        <a href="{{ route('user.dashboard.addresses.index') }}"
            class="sidebar-link {{ request()->routeIs('user.dashboard.addresses*') ? 'active' : '' }}">
            Addresses
        </a>
        <a href="{{ route('user.dashboard.wishlist.index') }}"
            class="sidebar-link {{ request()->routeIs('user.dashboard.wishlist.index') ? 'active' : '' }}">
            Wishlist
            @if (auth('user')->user()->wishlist_count > 0)
                <span class="sidebar-badge">{{ auth('user')->user()->wishlist_count }}</span>
            @endif
        </a>
        <a href="{{ route('user.dashboard.wishlist.compare') }}"
            class="sidebar-link {{ request()->routeIs('user.dashboard.wishlist.compare') ? 'active' : '' }}">
            Compare
        </a>
        <a href="{{ route('user.dashboard.reviews') }}"
            class="sidebar-link {{ request()->routeIs('user.dashboard.reviews*') ? 'active' : '' }}">
            Reviews
        </a>
        <a href="#" class="sidebar-link {{ request()->routeIs('user.dashboard.support*') ? 'active' : '' }}"
            data-section="support">
            Support Chat
        </a>
    </nav>
</aside>
