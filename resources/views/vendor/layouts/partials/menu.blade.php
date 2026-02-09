{{-- Dashboard --}}
<a href="{{ route('vendor.dashboard') }}"
    class="flex items-center px-3 py-3 rounded-lg transition
          {{ request()->routeIs('vendor.dashboard') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
    <i class="fas fa-home w-6 text-center"></i>
    <span class="menu-text ml-3">Dashboard</span>
</a>

{{-- Products --}}
<div class="menu-group">
    <button onclick="toggleSubmenu('products-submenu')"
        class="w-full flex items-center justify-between px-3 py-3 rounded-lg transition
               {{ request()->routeIs('vendor.products.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
        <div class="flex items-center">
            <i class="fas fa-pills w-6 text-center"></i>
            <span class="menu-text ml-3">Products</span>
        </div>
        <i class="fas fa-chevron-down menu-text text-xs transition-transform" id="products-submenu-icon"></i>
    </button>

    <div id="products-submenu" class="submenu hidden ml-4 mt-1 space-y-1">
        <a href="{{ route('vendor.products.index') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('vendor.products.index') && !request()->hasAny(['status', 'stock', 'expiry']) ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-list w-5 text-center"></i>
            <span class="menu-text ml-3">All Products</span>
        </a>
        <a href="{{ route('vendor.products.index', ['status' => 'active']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('status') === 'active' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-check-circle w-5 text-center"></i>
            <span class="menu-text ml-3">Active</span>
        </a>
        <a href="{{ route('vendor.products.index', ['stock' => 'low_stock']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('stock') === 'low_stock' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-exclamation-triangle w-5 text-center"></i>
            <span class="menu-text ml-3">Low Stock</span>
        </a>
        <a href="{{ route('vendor.products.index', ['expiry' => 'expiring_soon']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('expiry') === 'expiring_soon' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-calendar-times w-5 text-center"></i>
            <span class="menu-text ml-3">Expiring Soon</span>
        </a>
        <a href="{{ route('vendor.products.create') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('vendor.products.create') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-plus w-5 text-center"></i>
            <span class="menu-text ml-3">Add New</span>
        </a>
    </div>
</div>

{{-- Orders --}}
<div class="menu-group">
    <button onclick="toggleSubmenu('orders-submenu')"
        class="w-full flex items-center justify-between px-3 py-3 rounded-lg transition
               {{ request()->routeIs('vendor.orders.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
        <div class="flex items-center">
            <i class="fas fa-shopping-bag w-6 text-center"></i>
            <span class="menu-text ml-3">Orders</span>
        </div>
        <i class="fas fa-chevron-down menu-text text-xs transition-transform" id="orders-submenu-icon"></i>
    </button>

    <div id="orders-submenu" class="submenu hidden ml-4 mt-1 space-y-1">
        <a href="{{ route('vendor.orders.index') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('vendor.orders.index') && !request()->hasAny(['status', 'type']) ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-list w-5 text-center"></i>
            <span class="menu-text ml-3">All Orders</span>
        </a>
        <a href="{{ route('vendor.orders.index', ['status' => 'pending']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('status') === 'pending' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-clock w-5 text-center"></i>
            <span class="menu-text ml-3">Pending</span>
        </a>
        <a href="{{ route('vendor.orders.index', ['status' => 'processing']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('status') === 'processing' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-spinner w-5 text-center"></i>
            <span class="menu-text ml-3">Processing</span>
        </a>
        <a href="{{ route('vendor.orders.index', ['type' => 'pickup']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('type') === 'pickup' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-store w-5 text-center"></i>
            <span class="menu-text ml-3">Pickups</span>
        </a>
        <a href="{{ route('vendor.orders.refunds.index') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('vendor.orders.refunds.*') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-undo w-5 text-center"></i>
            <span class="menu-text ml-3">Refunds</span>
            @php
                $pendingRefunds = \App\Models\Refund::forVendor(auth('vendor')->id())
                    ->pending()
                    ->count();
            @endphp
            @if ($pendingRefunds > 0)
                <span
                    class="ml-auto bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">{{ $pendingRefunds }}</span>
            @endif
        </a>
    </div>
</div>

{{-- Reports --}}
<div class="menu-group">
    <button onclick="toggleSubmenu('reports-submenu')"
        class="w-full flex items-center justify-between px-3 py-3 rounded-lg transition
               {{ request()->routeIs('vendor.reports.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
        <div class="flex items-center">
            <i class="fas fa-chart-line w-6 text-center"></i>
            <span class="menu-text ml-3">Reports</span>
        </div>
        <i class="fas fa-chevron-down menu-text text-xs transition-transform" id="reports-submenu-icon"></i>
    </button>

    <div id="reports-submenu" class="submenu hidden ml-4 mt-1 space-y-1">
        <a href="{{ route('vendor.reports.index') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('vendor.reports.index') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-tachometer-alt w-5 text-center"></i>
            <span class="menu-text ml-3">Overview</span>
        </a>
        <a href="{{ route('vendor.reports.sales') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('vendor.reports.sales') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-chart-bar w-5 text-center"></i>
            <span class="menu-text ml-3">Sales</span>
        </a>
        <a href="{{ route('vendor.reports.top-sellers') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('vendor.reports.top-sellers') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-trophy w-5 text-center"></i>
            <span class="menu-text ml-3">Top Sellers</span>
        </a>
        <a href="{{ route('vendor.reports.inventory') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('vendor.reports.inventory') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-boxes w-5 text-center"></i>
            <span class="menu-text ml-3">Inventory</span>
        </a>
        <a href="{{ route('vendor.reports.reviews') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('vendor.reports.reviews') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-star w-5 text-center"></i>
            <span class="menu-text ml-3">Reviews</span>
        </a>
        <a href="{{ route('vendor.reports.wishlist') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
          {{ request()->routeIs('vendor.reports.wishlist') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-heart w-5 text-center"></i>
            <span class="menu-text ml-3">Wishlist</span>
        </a>
        <a href="{{ route('vendor.reports.refunds') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('vendor.reports.refunds') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-undo w-5 text-center"></i>
            <span class="menu-text ml-3">Refunds</span>
        </a>
    </div>
</div>

{{-- Reviews --}}
<a href="{{ route('vendor.reviews.index') }}"
    class="flex items-center px-3 py-3 rounded-lg transition
          {{ request()->routeIs('vendor.reviews.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
    <i class="fas fa-star w-6 text-center"></i>
    <span class="menu-text ml-3">Reviews</span>
    @php
        $vendorReviewCount = \App\Models\Review::forVendor(auth('vendor')->id())
            ->approved()
            ->count();
    @endphp
    @if ($vendorReviewCount > 0)
        <span
            class="ml-auto bg-emerald-700 text-white text-xs px-2 py-0.5 rounded-full">{{ $vendorReviewCount }}</span>
    @endif
</a>

{{-- Delivery Time Slots --}}
<a href="{{ route('vendor.delivery-slots.index') }}"
    class="flex items-center px-3 py-3 rounded-lg transition
          {{ request()->routeIs('vendor.delivery-slots.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
    <i class="fas fa-calendar-alt w-6 text-center"></i>
    <span class="menu-text ml-3">Delivery Slots</span>
</a>

<hr class="border-emerald-700 my-4">

{{-- Profile --}}
<a href="{{ route('vendor.profile.edit') }}"
    class="flex items-center px-3 py-3 rounded-lg transition
          {{ request()->routeIs('vendor.profile.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
    <i class="fas fa-user-cog w-6 text-center"></i>
    <span class="menu-text ml-3">Profile Settings</span>
</a>

{{-- Help --}}
<a href="#" class="flex items-center px-3 py-3 rounded-lg transition text-emerald-100 hover:bg-emerald-700">
    <i class="fas fa-question-circle w-6 text-center"></i>
    <span class="menu-text ml-3">Help & Support</span>
</a>

<script>
    function toggleSubmenu(id) {
        const submenu = document.getElementById(id);
        const icon = document.getElementById(id + '-icon');
        if (submenu) {
            submenu.classList.toggle('hidden');
            if (icon) {
                icon.classList.toggle('rotate-180');
            }
        }
    }

    // Auto-open active submenu
    document.addEventListener('DOMContentLoaded', function() {
        @if (request()->routeIs('vendor.products.*'))
            document.getElementById('products-submenu')?.classList.remove('hidden');
            document.getElementById('products-submenu-icon')?.classList.add('rotate-180');
        @endif

        @if (request()->routeIs('vendor.orders.*'))
            document.getElementById('orders-submenu')?.classList.remove('hidden');
            document.getElementById('orders-submenu-icon')?.classList.add('rotate-180');
        @endif

        @if (request()->routeIs('vendor.reports.*'))
            document.getElementById('reports-submenu')?.classList.remove('hidden');
            document.getElementById('reports-submenu-icon')?.classList.add('rotate-180');
        @endif
    });
</script>
