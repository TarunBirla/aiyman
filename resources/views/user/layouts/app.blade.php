<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Home') - AIYMAN</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">

    @stack('styles')
</head>

<body>
    @include('user.layouts.partials.mobile')
    @include('user.layouts.partials.header')

    @yield('content')

    @include('user.layouts.partials.footer')

    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/cart-manager.js') }}"></script>
    <script src="{{ asset('js/search-manager.js') }}"></script>
    <script>
        // Global Wishlist Toggle Function
        function toggleWishlist(productId, button) {
            @auth('user')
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
                        if (data.success) {
                            // Toggle button state
                            if (button) {
                                button.classList.toggle('active', data.added);
                            }

                            // Update all buttons for this product
                            document.querySelectorAll(`.wishlist-btn[data-product-id="${productId}"]`).forEach(btn => {
                                btn.classList.toggle('active', data.added);
                            });

                            // Update counts
                            updateWishlistCounts(data.count);

                            // Show notification
                            showWishlistNotification(data.added ? 'success' : 'info', data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showWishlistNotification('error', 'Something went wrong');
                    });
            @else
                window.location.href = '{{ route('user.login') }}';
            @endauth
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
        }

        function showWishlistNotification(type, message) {
            // Remove existing notifications
            document.querySelectorAll('.notification-toast').forEach(el => el.remove());

            const notification = document.createElement('div');
            notification.className = `notification-toast notification-${type}`;
            notification.innerHTML = `
        <span>${message}</span>
        <button type="button" class="notification-close" onclick="this.parentElement.remove()">×</button>
    `;

            document.body.appendChild(notification);

            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 3000);
        }

        // Initialize wishlist buttons on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Attach click handlers to wishlist buttons
            document.querySelectorAll('.wishlist-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const productId = this.dataset.productId;
                    toggleWishlist(productId, this);
                });
            });

            @auth('user')
                document.querySelectorAll('.wishlist-btn[data-product-id]').forEach(btn => {
                    const productId = btn.dataset.productId;
                    fetch(`{{ url('dashboard/wishlist/check') }}/${productId}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.in_wishlist) {
                                btn.classList.add('active');
                            }
                        });
                });
            @endauth
        });
    </script>
    @stack('scripts')
</body>

</html>
