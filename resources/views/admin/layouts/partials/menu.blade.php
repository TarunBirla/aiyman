{{-- Dashboard --}}
<a href="{{ route('admin.dashboard') }}"
    class="flex items-center px-3 py-3 rounded-lg transition
          {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
    <i class="fas fa-home w-6 text-center"></i>
    <span class="menu-text ml-3">Dashboard</span>
</a>

{{-- Vendors --}}
<div class="menu-group">
    <button onclick="toggleSubmenu('vendors-submenu')"
        class="w-full flex items-center justify-between px-3 py-3 rounded-lg transition
                   {{ request()->routeIs('admin.vendors.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
        <div class="flex items-center">
            <i class="fas fa-store w-6 text-center"></i>
            <span class="menu-text ml-3">Vendors</span>
        </div>
        <i class="fas fa-chevron-down menu-text text-xs transition-transform" id="vendors-submenu-icon"></i>
    </button>

    <div id="vendors-submenu" class="submenu hidden ml-4 mt-1 space-y-1">
        <a href="{{ route('admin.vendors.index') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.vendors.index') && !request('status') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-list w-5 text-center"></i>
            <span class="menu-text ml-3">All Vendors</span>
        </a>
        <a href="{{ route('admin.vendors.index', ['status' => 'pending']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('status') === 'pending' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-clock w-5 text-center"></i>
            <span class="menu-text ml-3">Pending</span>
        </a>
        <a href="{{ route('admin.vendors.index', ['status' => 'approved']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('status') === 'approved' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-check-circle w-5 text-center"></i>
            <span class="menu-text ml-3">Approved</span>
        </a>
        <a href="{{ route('admin.vendors.index', ['status' => 'rejected']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('status') === 'rejected' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-times-circle w-5 text-center"></i>
            <span class="menu-text ml-3">Rejected</span>
        </a>
        <a href="{{ route('admin.vendors.create') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.vendors.create') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-plus w-5 text-center"></i>
            <span class="menu-text ml-3">Add New</span>
        </a>
    </div>
</div>

{{-- Customers --}}
<div class="menu-group">
    <button onclick="toggleSubmenu('customers-submenu')"
        class="w-full flex items-center justify-between px-3 py-3 rounded-lg transition
               {{ request()->routeIs('admin.users.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
        <div class="flex items-center">
            <i class="fas fa-users w-6 text-center"></i>
            <span class="menu-text ml-3">Customers</span>
        </div>
        <i class="fas fa-chevron-down menu-text text-xs transition-transform" id="customers-submenu-icon"></i>
    </button>

    <div id="customers-submenu" class="submenu hidden ml-4 mt-1 space-y-1">
        <a href="{{ route('admin.users.index') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.users.index') && !request('status') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-list w-5 text-center"></i>
            <span class="menu-text ml-3">All Customers</span>
        </a>
        <a href="{{ route('admin.users.index', ['status' => 'active']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('status') === 'active' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-check-circle w-5 text-center"></i>
            <span class="menu-text ml-3">Active</span>
        </a>
        <a href="{{ route('admin.users.index', ['status' => 'inactive']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('status') === 'inactive' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-ban w-5 text-center"></i>
            <span class="menu-text ml-3">Inactive</span>
        </a>
        <a href="{{ route('admin.users.create') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.users.create') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-plus w-5 text-center"></i>
            <span class="menu-text ml-3">Add New</span>
        </a>
    </div>
</div>

{{-- Categories --}}
<div class="menu-group">
    <button onclick="toggleSubmenu('categories-submenu')"
        class="w-full flex items-center justify-between px-3 py-3 rounded-lg transition
               {{ request()->routeIs('admin.categories.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
        <div class="flex items-center">
            <i class="fas fa-folder-tree w-6 text-center"></i>
            <span class="menu-text ml-3">Categories</span>
        </div>
        <i class="fas fa-chevron-down menu-text text-xs transition-transform" id="categories-submenu-icon"></i>
    </button>

    <div id="categories-submenu" class="submenu hidden ml-4 mt-1 space-y-1">
        <a href="{{ route('admin.categories.index') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.categories.index') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-list w-5 text-center"></i>
            <span class="menu-text ml-3">All Categories</span>
        </a>
        <a href="{{ route('admin.categories.create') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.categories.create') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-plus w-5 text-center"></i>
            <span class="menu-text ml-3">Add New</span>
        </a>
    </div>
</div>

{{-- Products --}}
<div class="menu-group">
    <button onclick="toggleSubmenu('products-submenu')"
        class="w-full flex items-center justify-between px-3 py-3 rounded-lg transition
               {{ request()->routeIs('admin.products.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
        <div class="flex items-center">
            <i class="fas fa-pills w-6 text-center"></i>
            <span class="menu-text ml-3">Products</span>
        </div>
        <i class="fas fa-chevron-down menu-text text-xs transition-transform" id="products-submenu-icon"></i>
    </button>

    <div id="products-submenu" class="submenu hidden ml-4 mt-1 space-y-1">
        <a href="{{ route('admin.products.index') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.products.index') && !request()->hasAny(['status', 'stock', 'expiry']) ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-list w-5 text-center"></i>
            <span class="menu-text ml-3">All Products</span>
        </a>
        <a href="{{ route('admin.products.index', ['status' => 'active']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('status') === 'active' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-check-circle w-5 text-center"></i>
            <span class="menu-text ml-3">Active</span>
        </a>
        <a href="{{ route('admin.products.index', ['stock' => 'low_stock']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('stock') === 'low_stock' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-exclamation-triangle w-5 text-center"></i>
            <span class="menu-text ml-3">Low Stock</span>
        </a>
        <a href="{{ route('admin.products.index', ['expiry' => 'expiring_soon']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('expiry') === 'expiring_soon' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-calendar-times w-5 text-center"></i>
            <span class="menu-text ml-3">Expiring Soon</span>
        </a>
        <a href="{{ route('admin.products.create') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.products.create') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-plus w-5 text-center"></i>
            <span class="menu-text ml-3">Add New</span>
        </a>
    </div>
</div>

{{-- Orders --}}
<div class="menu-group">
    <button onclick="toggleSubmenu('orders-submenu')"
        class="w-full flex items-center justify-between px-3 py-3 rounded-lg transition
               {{ request()->routeIs('admin.orders.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
        <div class="flex items-center">
            <i class="fas fa-shopping-bag w-6 text-center"></i>
            <span class="menu-text ml-3">Orders</span>
        </div>
        <i class="fas fa-chevron-down menu-text text-xs transition-transform" id="orders-submenu-icon"></i>
    </button>

    <div id="orders-submenu" class="submenu hidden ml-4 mt-1 space-y-1">
        <a href="{{ route('admin.orders.index') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.orders.index') && !request('status') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-list w-5 text-center"></i>
            <span class="menu-text ml-3">All Orders</span>
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('status') === 'pending' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-clock w-5 text-center"></i>
            <span class="menu-text ml-3">Pending</span>
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('status') === 'processing' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-spinner w-5 text-center"></i>
            <span class="menu-text ml-3">Processing</span>
        </a>
        <a href="{{ route('admin.orders.index', ['type' => 'pickup']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('type') === 'pickup' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-store w-5 text-center"></i>
            <span class="menu-text ml-3">Pickups</span>
        </a>
        <a href="{{ route('admin.orders.create') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.orders.create') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-plus w-5 text-center"></i>
            <span class="menu-text ml-3">Create Order</span>
        </a>
        <a href="{{ route('admin.orders.refunds.index') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.orders.refunds.*') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-undo w-5 text-center"></i>
            <span class="menu-text ml-3">Refunds</span>
            @php $pendingRefunds = \App\Models\Refund::pending()->count(); @endphp
            @if ($pendingRefunds > 0)
                <span
                    class="ml-auto bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">{{ $pendingRefunds }}</span>
            @endif
        </a>
    </div>
</div>

{{-- Coupons --}}
<div class="menu-group">
    <button onclick="toggleSubmenu('coupons-submenu')"
        class="w-full flex items-center justify-between px-3 py-3 rounded-lg transition
               {{ request()->routeIs('admin.coupons.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
        <div class="flex items-center">
            <i class="fas fa-ticket-alt w-6 text-center"></i>
            <span class="menu-text ml-3">Coupons</span>
        </div>
        <i class="fas fa-chevron-down menu-text text-xs transition-transform" id="coupons-submenu-icon"></i>
    </button>

    <div id="coupons-submenu" class="submenu hidden ml-4 mt-1 space-y-1">
        <a href="{{ route('admin.coupons.index') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.coupons.index') && !request('status') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-list w-5 text-center"></i>
            <span class="menu-text ml-3">All Coupons</span>
        </a>
        <a href="{{ route('admin.coupons.index', ['status' => 'active']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('status') === 'active' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-check-circle w-5 text-center"></i>
            <span class="menu-text ml-3">Active</span>
        </a>
        <a href="{{ route('admin.coupons.index', ['status' => 'expired']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('status') === 'expired' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-calendar-times w-5 text-center"></i>
            <span class="menu-text ml-3">Expired</span>
        </a>
        <a href="{{ route('admin.coupons.create') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.coupons.create') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-plus w-5 text-center"></i>
            <span class="menu-text ml-3">Create New</span>
        </a>
    </div>
</div>

{{-- Reviews --}}
<div class="menu-group">
    <button onclick="toggleSubmenu('reviews-submenu')"
        class="w-full flex items-center justify-between px-3 py-3 rounded-lg transition
               {{ request()->routeIs('admin.reviews.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
        <div class="flex items-center">
            <i class="fas fa-star w-6 text-center"></i>
            <span class="menu-text ml-3">Reviews</span>
        </div>
        <i class="fas fa-chevron-down menu-text text-xs transition-transform" id="reviews-submenu-icon"></i>
    </button>

    <div id="reviews-submenu" class="submenu hidden ml-4 mt-1 space-y-1">
        <a href="{{ route('admin.reviews.index') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.reviews.index') && !request('status') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-list w-5 text-center"></i>
            <span class="menu-text ml-3">All Reviews</span>
        </a>
        <a href="{{ route('admin.reviews.index', ['status' => 'pending']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('status') === 'pending' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-clock w-5 text-center"></i>
            <span class="menu-text ml-3">Pending</span>
            @php $pendingReviews = \App\Models\Review::pending()->count(); @endphp
            @if ($pendingReviews > 0)
                <span
                    class="ml-auto bg-yellow-500 text-white text-xs px-2 py-0.5 rounded-full">{{ $pendingReviews }}</span>
            @endif
        </a>
        <a href="{{ route('admin.reviews.index', ['status' => 'approved']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('status') === 'approved' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-check-circle w-5 text-center"></i>
            <span class="menu-text ml-3">Approved</span>
        </a>
        <a href="{{ route('admin.reviews.index', ['status' => 'rejected']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('status') === 'rejected' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-times-circle w-5 text-center"></i>
            <span class="menu-text ml-3">Rejected</span>
        </a>
        <a href="{{ route('admin.reviews.create') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.reviews.create') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-plus w-5 text-center"></i>
            <span class="menu-text ml-3">Add Review</span>
        </a>
    </div>
</div>

{{-- Blog/Articles --}}
<div class="menu-group">
    <button onclick="toggleSubmenu('articles-submenu')"
        class="w-full flex items-center justify-between px-3 py-3 rounded-lg transition
               {{ request()->routeIs('admin.articles.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
        <div class="flex items-center">
            <i class="fas fa-newspaper w-6 text-center"></i>
            <span class="menu-text ml-3">Blog</span>
        </div>
        <i class="fas fa-chevron-down menu-text text-xs transition-transform" id="articles-submenu-icon"></i>
    </button>

    <div id="articles-submenu" class="submenu hidden ml-4 mt-1 space-y-1">
        <a href="{{ route('admin.articles.index') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.articles.index') && !request('status') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-list w-5 text-center"></i>
            <span class="menu-text ml-3">All Articles</span>
        </a>
        <a href="{{ route('admin.articles.index', ['status' => 'published']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('status') === 'published' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-check-circle w-5 text-center"></i>
            <span class="menu-text ml-3">Published</span>
        </a>
        <a href="{{ route('admin.articles.index', ['status' => 'draft']) }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request('status') === 'draft' ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-edit w-5 text-center"></i>
            <span class="menu-text ml-3">Drafts</span>
        </a>
        <a href="{{ route('admin.articles.create') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.articles.create') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-plus w-5 text-center"></i>
            <span class="menu-text ml-3">Add New</span>
        </a>
    </div>
</div>

{{-- Reports --}}
<div class="menu-group">
    <button onclick="toggleSubmenu('reports-submenu')"
        class="w-full flex items-center justify-between px-3 py-3 rounded-lg transition
               {{ request()->routeIs('admin.reports.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
        <div class="flex items-center">
            <i class="fas fa-chart-bar w-6 text-center"></i>
            <span class="menu-text ml-3">Reports</span>
        </div>
        <i class="fas fa-chevron-down menu-text text-xs transition-transform" id="reports-submenu-icon"></i>
    </button>

    <div id="reports-submenu" class="submenu hidden ml-4 mt-1 space-y-1">
        <a href="{{ route('admin.reports.index') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.reports.index') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-tachometer-alt w-5 text-center"></i>
            <span class="menu-text ml-3">Overview</span>
        </a>
        <a href="{{ route('admin.reports.sales') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.reports.sales') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-chart-line w-5 text-center"></i>
            <span class="menu-text ml-3">Sales</span>
        </a>
        <a href="{{ route('admin.reports.top-sellers') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.reports.top-sellers') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-trophy w-5 text-center"></i>
            <span class="menu-text ml-3">Top Sellers</span>
        </a>
        <a href="{{ route('admin.reports.inventory') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.reports.inventory') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-boxes w-5 text-center"></i>
            <span class="menu-text ml-3">Inventory</span>
        </a>
        <a href="{{ route('admin.reports.vendors') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.reports.vendors') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-store w-5 text-center"></i>
            <span class="menu-text ml-3">Vendors</span>
        </a>
        <a href="{{ route('admin.reports.reviews') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
              {{ request()->routeIs('admin.reports.reviews') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-star w-5 text-center"></i>
            <span class="menu-text ml-3">Reviews</span>
        </a>
        <a href="{{ route('admin.reports.wishlist') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
          {{ request()->routeIs('admin.reports.wishlist') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-heart w-5 text-center"></i>
            <span class="menu-text ml-3">Wishlist</span>
        </a>
        <a href="{{ route('admin.reports.refunds') }}"
            class="flex items-center px-3 py-2 rounded-lg text-sm transition
                  {{ request()->routeIs('admin.reports.refunds') ? 'bg-emerald-700 text-white' : 'text-emerald-200 hover:bg-emerald-700' }}">
            <i class="fas fa-undo w-5 text-center"></i>
            <span class="menu-text ml-3">Refunds</span>
        </a>
    </div>
</div>

{{-- Settings Section --}}
<div class="mt-6 pt-6 border-t border-emerald-700">
    <p class="px-3 text-xs text-emerald-400 uppercase tracking-wider mb-2 menu-text">Settings</p>

    {{-- Delivery Settings --}}
    <a href="{{ route('admin.settings.delivery') }}"
        class="flex items-center px-3 py-3 rounded-lg transition
              {{ request()->routeIs('admin.settings.delivery*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
        <i class="fas fa-truck w-6 text-center"></i>
        <span class="menu-text ml-3">Delivery Settings</span>
    </a>

    {{-- Payment Methods --}}
    <a href="{{ route('admin.payment-methods.index') }}"
        class="flex items-center px-3 py-3 rounded-lg transition
              {{ request()->routeIs('admin.payment-methods.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
        <i class="fas fa-credit-card w-6 text-center"></i>
        <span class="menu-text ml-3">Payment Methods</span>
    </a>
</div>

<script>
    function toggleSubmenu(id) {
        const submenu = document.getElementById(id);
        const icon = document.getElementById(id + '-icon');

        submenu.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    }

    // Auto-open submenu if current route matches
    document.addEventListener('DOMContentLoaded', function() {
        @if (request()->routeIs('admin.vendors.*'))
            document.getElementById('vendors-submenu').classList.remove('hidden');
            document.getElementById('vendors-submenu-icon').classList.add('rotate-180');
        @endif

        @if (request()->routeIs('admin.users.*'))
            document.getElementById('customers-submenu').classList.remove('hidden');
            document.getElementById('customers-submenu-icon').classList.add('rotate-180');
        @endif

        @if (request()->routeIs('admin.categories.*'))
            document.getElementById('categories-submenu')?.classList.remove('hidden');
            document.getElementById('categories-submenu-icon')?.classList.add('rotate-180');
        @endif

        @if (request()->routeIs('admin.products.*'))
            document.getElementById('products-submenu')?.classList.remove('hidden');
            document.getElementById('products-submenu-icon')?.classList.add('rotate-180');
        @endif

        @if (request()->routeIs('admin.orders.*'))
            document.getElementById('orders-submenu')?.classList.remove('hidden');
            document.getElementById('orders-submenu-icon')?.classList.add('rotate-180');
        @endif

        @if (request()->routeIs('admin.coupons.*'))
            document.getElementById('coupons-submenu')?.classList.remove('hidden');
            document.getElementById('coupons-submenu-icon')?.classList.add('rotate-180');
        @endif

        @if (request()->routeIs('admin.reports.*'))
            document.getElementById('reports-submenu')?.classList.remove('hidden');
            document.getElementById('reports-submenu-icon')?.classList.add('rotate-180');
        @endif

        @if (request()->routeIs('admin.reviews.*'))
            document.getElementById('reviews-submenu')?.classList.remove('hidden');
            document.getElementById('reviews-submenu-icon')?.classList.add('rotate-180');
        @endif

        @if (request()->routeIs('admin.articles.*'))
            document.getElementById('articles-submenu')?.classList.remove('hidden');
            document.getElementById('articles-submenu-icon')?.classList.add('rotate-180');
        @endif
    });
</script>
