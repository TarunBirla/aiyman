@extends('user.dashboard.layouts.dashboard')

@section('dashboard-content')
    <h2 class="content-title">My Wishlist</h2>

    {{-- Add to wishlist header --}}
    <a href="{{ route('user.dashboard.wishlist.compare') }}" class="cmp-btn">
        <i data-lucide="git-compare" width="18" height="18"></i>
        Compare Products
    </a>

    @if ($wishlistItems->count() > 0)
        <div class="wishlist-grid">
            @foreach ($wishlistItems as $item)
                @if ($item->product)
                    <div class="wishlist-card" data-product-id="{{ $item->product->id }}">
                        <div class="wishlist-card-image">
                            <a href="{{ route('product.show', $item->product->slug) }}">
                                @if ($item->product->thumbnail_url)
                                    <img src="{{ $item->product->thumbnail_url }}" alt="{{ $item->product->name }}">
                                @else
                                    <img src="{{ asset('assets/images/placeholder-product.png') }}"
                                        alt="{{ $item->product->name }}">
                                @endif
                            </a>
                            @if ($item->product->isOnSale())
                                <span class="wishlist-badge sale">-{{ $item->product->discount_percentage }}%</span>
                            @endif
                            <button type="button" class="wishlist-remove-btn"
                                onclick="removeFromWishlist({{ $item->product->id }})">
                                <i data-lucide="x" width="16" height="16"></i>
                            </button>
                        </div>

                        <div class="wishlist-card-content">
                            <div class="wishlist-card-category">
                                {{ $item->product->category?->name ?? 'Uncategorized' }}
                            </div>

                            <h3 class="wishlist-card-title">
                                <a href="{{ route('product.show', $item->product->slug) }}">
                                    {{ $item->product->name }}
                                </a>
                            </h3>

                            @if ($item->product->vendor)
                                <div class="wishlist-card-vendor">
                                    {{ $item->product->vendor->business_name }}
                                </div>
                            @endif

                            <div class="wishlist-card-price">
                                @if ($item->product->isOnSale())
                                    <span
                                        class="price-current">{{ number_format($item->product->sale_price, 0, '.', ' ') }}
                                        UZS</span>
                                    <span class="price-original">{{ number_format($item->product->price, 0, '.', ' ') }}
                                        UZS</span>
                                @else
                                    <span class="price-current">{{ number_format($item->product->price, 0, '.', ' ') }}
                                        UZS</span>
                                @endif
                            </div>

                            <div class="wishlist-card-stock">
                                @if ($item->product->isOutOfStock())
                                    <span class="stock-out">Out of Stock</span>
                                @elseif($item->product->isLowStock())
                                    <span class="stock-low">Only {{ $item->product->quantity }} left</span>
                                @else
                                    <span class="stock-in">In Stock</span>
                                @endif
                            </div>

                            <div class="wishlist-card-actions">
                                @if (!$item->product->isOutOfStock())
                                    <button class="add-to-cart-btn" data-add-to-cart="{{ $item->product->id }}"
                                        data-quantity="1">
                                        <i data-lucide="handbag" width="18" height="18"></i>Add to cart
                                    </button>
                                @else
                                    <button type="button" class="btn-add-to-cart disabled" disabled>
                                        <i data-lucide="shopping-cart" width="16" height="16"></i>
                                        Out of Stock
                                    </button>
                                @endif
                            </div>

                            <div class="wishlist-card-date">
                                Added {{ $item->created_at->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="wishlist-pagination">
            {{ $wishlistItems->links() }}
        </div>
    @else
        <div class="wishlist-empty">
            <div class="wishlist-empty-icon">
                <i data-lucide="heart" width="64" height="64"></i>
            </div>
            <h3>Your wishlist is empty</h3>
            <p>Save items you love by clicking the heart icon on products.</p>
            <a href="{{ route('products.index') }}" class="btn-browse-products">
                <i data-lucide="handbag" width="18" height="18"></i>
                Browse Products
            </a>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        function removeFromWishlist(productId) {
            fetch('{{ route('user.dashboard.wishlist.toggle') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        product_id: productId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success && !data.added) {
                        // Remove the card from DOM
                        const card = document.querySelector(`.wishlist-card[data-product-id="${productId}"]`);
                        if (card) {
                            card.style.opacity = '0';
                            card.style.transform = 'scale(0.9)';
                            setTimeout(() => {
                                card.remove();
                                // Check if wishlist is empty
                                if (document.querySelectorAll('.wishlist-card').length === 0) {
                                    location.reload();
                                }
                            }, 300);
                        }
                        // Update counts in header
                        updateWishlistCounts(data.count);
                        showNotification('success', data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('error', 'Failed to remove item');
                });
        }

        function addToCart(productId) {
            fetch('{{ route('cart.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: 1
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('success', 'Added to cart');
                        // Update cart count if you have that functionality
                        if (typeof updateCartCount === 'function') {
                            updateCartCount(data.count);
                        }
                    } else {
                        showNotification('error', data.message || 'Failed to add to cart');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('error', 'Failed to add to cart');
                });
        }

        function updateWishlistCounts(count) {
            document.querySelectorAll('.wishlist-count').forEach(el => {
                if (count > 0) {
                    el.textContent = count;
                    el.style.display = '';
                } else {
                    el.style.display = 'none';
                }
            });

            // Update sidebar badge
            const sidebarBadge = document.querySelector('.sidebar-badge');
            if (sidebarBadge) {
                if (count > 0) {
                    sidebarBadge.textContent = count;
                    sidebarBadge.style.display = '';
                } else {
                    sidebarBadge.style.display = 'none';
                }
            }
        }

        function showNotification(type, message) {
            document.querySelectorAll('.notification-toast').forEach(el => el.remove());

            const notification = document.createElement('div');
            notification.className = `notification-toast notification-${type}`;
            notification.innerHTML = `
        <span>${message}</span>
        <button type="button" class="notification-close" onclick="this.parentElement.remove()">
            <i data-lucide="x" width="16" height="16"></i>
        </button>
    `;

            document.body.appendChild(notification);
            lucide.createIcons();

            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 5000);
        }

        // Re-initialize Lucide icons
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
@endpush


@push('styles')
<style>
 .cmp-btn {
    display: block;
    width: fit-content;
    text-decoration: none;
    padding: 10px 15px;
    margin-bottom: 15px;
    background: #4a5495;
    font-size: 1em;
    white-space: nowrap;
    color: #fff;
    border-radius: 5px;
    font-weight: 500;
 }
</style>
@endpush