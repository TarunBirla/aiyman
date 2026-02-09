@extends('user.dashboard.layouts.dashboard')

@section('dashboard-content')
    <div class="orders-page">
        <div class="page-header">
            <h2 class="content-title">My Orders</h2>

            <form action="{{ route('user.dashboard.orders.index') }}" method="GET" class="orders-search-form">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <div class="search-input-group">
                    <div class="search-input-wrapper">
                        <i data-lucide="search" width="18" height="18" class="search-icon"></i>
                        <input type="text" name="search" value="{{ $search }}"
                            placeholder="Search order number..." class="search-input">
                    </div>
                    @if ($search)
                        <a href="{{ route('user.dashboard.orders.index', ['tab' => $tab]) }}" class="btn-clear-search">
                            <i data-lucide="x" width="16" height="16"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabs -->
        <div class="orders-nav">
            <a href="{{ route('user.dashboard.orders.index', ['tab' => 'active']) }}"
                class="orders-nav-item {{ $tab === 'active' ? 'active' : '' }}">
                <i data-lucide="clock" width="18" height="18"></i>
                <span>Active Orders</span>
                @if ($activeOrders->total() > 0)
                    <span class="nav-badge">{{ $activeOrders->total() }}</span>
                @endif
            </a>
            <a href="{{ route('user.dashboard.orders.index', ['tab' => 'history']) }}"
                class="orders-nav-item {{ $tab === 'history' ? 'active' : '' }}">
                <i data-lucide="archive" width="18" height="18"></i>
                <span>Order History</span>
            </a>
        </div>

        <!-- Active Orders -->
        @if ($tab === 'active')
            @if ($activeOrders->count() > 0)
                <div class="orders-grid">
                    @foreach ($activeOrders as $order)
                        <a href="{{ route('user.dashboard.orders.show', $order) }}" class="order-card-link">
                            <div class="order-card">
                                <div class="order-card-status">
                                    <span class="status-badge status-{{ $order->status }}">
                                        {{ $order->status_label }}
                                    </span>
                                    @if ($order->type == 'pickup')
                                        <span class="status-badge status-refunded"> Store Pickup
                                        </span>
                                    @endif
                                    @if ($order->isPaid())
                                        <span class="payment-badge paid">
                                            <i data-lucide="check-circle" width="12" height="12"></i> Paid
                                        </span>
                                    @endif
                                </div>

                                <div class="order-card-main">
                                    <div class="order-card-images">
                                        @foreach ($order->items->take(4) as $item)
                                            <div class="order-thumb">
                                                <img src="{{ $item->product?->thumbnail_url ?? ($item->product_image ?? asset('assets/images/placeholder-product.png')) }}"
                                                    alt="">
                                            </div>
                                        @endforeach
                                        @if ($order->items->count() > 4)
                                            <div class="order-thumb order-thumb-more">
                                                +{{ $order->items->count() - 4 }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="order-card-info">
                                        <span class="order-number">#{{ $order->order_number }}</span>
                                        <span class="order-date">{{ $order->placed_at->format('M d, Y • H:i') }}</span>
                                        <span class="order-items-count">{{ $order->items_count }}
                                            {{ Str::plural('item', $order->items_count) }}</span>
                                    </div>
                                </div>

                                <div class="order-card-footer">
                                    <span class="order-total">{{ number_format($order->total_amount, 0, '.', ' ') }}
                                        soum</span>
                                    <span class="order-view-link">
                                        View Details <i data-lucide="arrow-right" width="16" height="16"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                {{ $activeOrders->appends(['tab' => 'active'])->links() }}
            @else
                <div class="empty-state">
                    <div class="empty-icon">
                        <i data-lucide="package" width="48" height="48"></i>
                    </div>
                    <h3>No active orders</h3>
                    <p>When you place an order, it will appear here</p>
                    <a href="{{ route('products.index') }}" class="btn-primary">
                        <i data-lucide="handbag" width="24" height="24" style="vertical-align: bottom"></i>
                        Start Shopping
                    </a>
                </div>
            @endif
        @endif

        <!-- Order History -->
        @if ($tab === 'history')
            @if ($historyOrders->count() > 0)
                <div class="orders-list">
                    @foreach ($historyOrders as $order)
                        <a href="{{ route('user.dashboard.orders.show', $order) }}" class="history-card-link">
                            <div class="history-card">
                                <div class="history-card-images">
                                    @foreach ($order->items->take(3) as $item)
                                        <div class="history-thumb">
                                            <img src="{{ $item->product?->thumbnail_url ?? ($item->product_image ?? asset('assets/images/placeholder-product.png')) }}"
                                                alt="">
                                        </div>
                                    @endforeach
                                </div>

                                <div class="history-card-content">
                                    <div class="history-card-top">
                                        <span class="order-number">#{{ $order->order_number }}</span>
                                        <span
                                            class="status-badge status-{{ $order->status }}">{{ $order->status_label }}</span>
                                        @if ($order->payment_status === 'refunded')
                                            <span class="status-badge status-refunded"> Refunded
                                            </span>
                                        @elseif($order->payment_status === 'partially_refunded')
                                            <span class="status-badge status-partial-refund"> Partially
                                                Refunded
                                            </span>
                                        @elseif($order->refunds->where('status', 'pending')->count() > 0)
                                            <span class="status-badge status-return-pending"> Refund Requested
                                            </span>
                                        @endif
                                    </div>
                                    <div class="history-card-meta">
                                        <span>{{ $order->placed_at->format('M d, Y') }}</span>
                                        <span>•</span>
                                        <span>{{ $order->items_count }}
                                            {{ Str::plural('item', $order->items_count) }}</span>
                                    </div>
                                </div>

                                <div class="history-card-right">
                                    <span class="order-total">{{ number_format($order->total_amount, 0, '.', ' ') }}
                                        soum</span>
                                    <div class="history-actions">
                                        @if ($order->status !== 'cancelled')
                                            <button type="button" class="btn-text"
                                                onclick="event.preventDefault(); document.getElementById('reorder-{{ $order->id }}').submit();">
                                                <i data-lucide="refresh-cw" width="14" height="14"></i> Reorder
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                        <form id="reorder-{{ $order->id }}"
                            action="{{ route('user.dashboard.orders.reorder', $order) }}" method="POST"
                            style="display: none;">@csrf</form>
                    @endforeach
                </div>

                {{ $historyOrders->appends(['tab' => 'history'])->links() }}
            @else
                <div class="empty-state">
                    <div class="empty-icon">
                        <i data-lucide="archive" width="48" height="48"></i>
                    </div>
                    <h3>No order history</h3>
                    <p>Your completed and cancelled orders will appear here</p>
                </div>
            @endif
        @endif
    </div>
@endsection

@push('dashboard-scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
        });
    </script>
@endpush
