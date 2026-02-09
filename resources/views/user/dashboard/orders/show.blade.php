@extends('user.dashboard.layouts.dashboard')

@section('dashboard-content')
    <div class="order-detail-page">
        <!-- Breadcrumb -->
        <div class="detail-breadcrumb">
            <a href="{{ route('user.dashboard.orders.index') }}">
                <i data-lucide="arrow-left" width="18" height="18"></i>
                Back to Orders
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                <i data-lucide="check-circle" width="18" height="18"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                <i data-lucide="alert-circle" width="18" height="18"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- Order Header Card -->
        <div class="order-header-card">
            <div class="order-header-main">
                <div class="order-header-info">
                    <h1 class="order-number-title">Order #{{ $order->order_number }}</h1>
                    <p class="order-placed-date">Placed on {{ $order->placed_at->format('F d, Y \a\t H:i') }}</p>
                </div>
                <div class="order-header-badges">
                    <span class="status-badge-lg status-{{ $order->status }}">
                        {{ $order->status_label }}
                    </span>

                    {{-- Payment/Refund Status Badge --}}
                    @if ($order->payment_status === 'refunded')
                        <span class="status-badge-lg status-refunded">
                            <i data-lucide="rotate-ccw" width="14" height="14"></i> Refunded
                        </span>
                    @elseif($order->payment_status === 'partially_refunded')
                        <span class="status-badge-lg status-partial-refund">
                            <i data-lucide="rotate-ccw" width="14" height="14"></i> Partially Refunded
                        </span>
                    @elseif($order->refunds->where('status', 'pending')->count() > 0)
                        <span class="status-badge-lg status-return-pending">
                            <i data-lucide="clock" width="14" height="14"></i> Return Requested
                        </span>
                    @endif
                </div>
            </div>

            <!-- Status Timeline -->
            <div class="order-timeline">
                @php
                    $statuses = ['pending', 'confirmed', 'processing', 'ready'];
                    if ($order->isDelivery()) {
                        $statuses[] = 'out_for_delivery';
                    }
                    $statuses[] = 'delivered';

                    $currentIndex = array_search($order->status, $statuses);
                    if ($order->status === 'cancelled') {
                        $currentIndex = -1;
                    }
                @endphp

                @foreach ($statuses as $index => $status)
                    @php
                        $isCompleted =
                            ($currentIndex !== false && $index <= $currentIndex) || $order->status === 'completed';
                        $isCurrent = $status === $order->status;
                    @endphp
                    <div class="timeline-step {{ $isCompleted ? 'completed' : '' }} {{ $isCurrent ? 'current' : '' }}">
                        <div class="timeline-dot">
                            @if ($isCompleted)
                                <i data-lucide="check" width="14" height="14"></i>
                            @endif
                        </div>
                        <span class="timeline-label">{{ \App\Models\Order::STATUSES[$status] ?? ucfirst($status) }}</span>
                    </div>
                    @if (!$loop->last)
                        <div class="timeline-line {{ $isCompleted && $index < $currentIndex ? 'completed' : '' }}"></div>
                    @endif
                @endforeach
            </div>

            @if ($order->status === 'cancelled')
                <div class="order-cancelled-notice">
                    <i data-lucide="x-circle" width="20" height="20"></i>
                    <div>
                        <strong>Order Cancelled</strong>
                        @if ($order->cancellation_reason)
                            <p>{{ $order->cancellation_reason }}</p>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <div class="order-detail-grid">
            <!-- Left Column -->
            <div class="order-detail-left">
                <!-- Order Items -->
                <!-- Order Items -->
                <div class="detail-section">
                    <div class="section-header">
                        <h2 class="section-title">Order Items</h2>
                        <span class="section-badge">{{ $order->items_count }}
                            {{ Str::plural('item', $order->items_count) }}</span>
                    </div>

                    <div class="items-list">
                        @foreach ($order->items as $item)
                            <div class="item-card {{ $item->refund_status ? 'has-refund-status' : '' }}">
                                <div class="item-image">
                                    <img src="{{ $item->product?->thumbnail_url ?? ($item->product_image ?? asset('assets/images/placeholder-product.png')) }}"
                                        alt="{{ $item->product_name }}">
                                </div>
                                <div class="item-details">
                                    <div class="item-name-row">
                                        <h3 class="item-name">{{ $item->product_name }}</h3>

                                        {{-- Item Status Labels --}}
                                        @if ($item->refund_status === 'refunded')
                                            <span class="item-status-badge refunded">
                                                <i data-lucide="check-circle" width="12" height="12"></i> Refunded
                                            </span>
                                        @elseif($item->refund_status === 'return_pending')
                                            <span class="item-status-badge return-pending">
                                                <i data-lucide="clock" width="12" height="12"></i> Return Requested
                                            </span>
                                        @elseif($item->refund_status === 'partially_refunded')
                                            <span class="item-status-badge partial-refund">
                                                <i data-lucide="alert-circle" width="12" height="12"></i> Partially
                                                Refunded
                                            </span>
                                        @elseif($item->status === 'cancelled')
                                            <span class="item-status-badge cancelled">
                                                <i data-lucide="x-circle" width="12" height="12"></i> Cancelled
                                            </span>
                                        @endif
                                    </div>

                                    <p class="item-sku">SKU: {{ $item->product_sku ?? 'N/A' }}</p>
                                    @if ($item->vendor)
                                        <p class="item-vendor">Sold by: {{ $item->vendor->business_name }}</p>
                                    @endif
                                    <div class="item-price-qty">
                                        <span class="item-price">{{ number_format($item->unit_price, 0, '.', ' ') }}
                                            soum</span>
                                        <span class="item-qty">× {{ $item->quantity }}</span>
                                    </div>

                                    {{-- Show refund info if partially refunded --}}
                                    @if ($item->refunded_quantity > 0 && $item->refunded_quantity < $item->quantity)
                                        <p class="item-refund-info">
                                            <i data-lucide="info" width="12" height="12"></i>
                                            {{ $item->refunded_quantity }} of {{ $item->quantity }} refunded
                                        </p>
                                    @endif
                                </div>
                                <div class="item-total">
                                    <span class="{{ $item->refund_status === 'refunded' ? 'price-strikethrough' : '' }}">
                                        {{ number_format($item->total_price, 0, '.', ' ') }} soum
                                    </span>

                                    {{-- Review Button or Status --}}
                                    @if (in_array($order->status, ['delivered', 'completed']) && !$item->isFullyRefunded())
                                        @if (in_array($item->id, $reviewedItemIds))
                                            <span class="review-done">
                                                <i data-lucide="check" width="14" height="14"></i> Reviewed
                                            </span>
                                        @else
                                            <a href="{{ route('user.dashboard.orders.item.review.form', $item) }}"
                                                class="btn-review">
                                                <i data-lucide="star" width="14" height="14"></i> Write Review
                                            </a>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Refund Requests (if any) -->
                @if ($order->refunds->count() > 0)
                    <div class="detail-section">
                        <div class="section-header">
                            <h2 class="section-title">Refund Requests</h2>
                        </div>

                        <div class="refunds-list">
                            @foreach ($order->refunds as $refund)
                                <div class="refund-card">
                                    <div class="refund-header">
                                        <span class="refund-number">#{{ $refund->refund_number }}</span>
                                        <span
                                            class="status-badge status-refund-{{ $refund->status }}">{{ $refund->status_label }}</span>
                                    </div>
                                    <div class="refund-info">
                                        <p><strong>Reason:</strong> {{ $refund->reason_label }}</p>
                                        @if ($refund->reason_details)
                                            <p>{{ $refund->reason_details }}</p>
                                        @endif
                                    </div>
                                    <div class="refund-items">
                                        @foreach ($refund->items as $refundItem)
                                            <span class="refund-item-tag">
                                                {{ $refundItem->orderItem->product_name }} (×{{ $refundItem->quantity }})
                                            </span>
                                        @endforeach
                                    </div>
                                    <div class="refund-footer">
                                        <span class="refund-amount">{{ number_format($refund->amount, 0, '.', ' ') }}
                                            soum</span>
                                        <span class="refund-date">{{ $refund->created_at->format('M d, Y') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Column -->
            <div class="order-detail-right">
                <!-- Order Summary -->
                <div class="detail-section">
                    <h2 class="section-title">Order Summary</h2>

                    <div class="summary-card">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>{{ number_format($order->subtotal, 0, '.', ' ') }} soum</span>
                        </div>
                        @if ($order->discount_amount > 0)
                            <div class="summary-row discount">
                                <span>
                                    Discount
                                    @if ($order->coupon_code)
                                        <span class="coupon-tag">{{ $order->coupon_code }}</span>
                                    @endif
                                </span>
                                <span>-{{ number_format($order->discount_amount, 0, '.', ' ') }} soum</span>
                            </div>
                        @endif
                        <div class="summary-row">
                            <span>Delivery Fee</span>
                            <span>{{ $order->delivery_fee > 0 ? number_format($order->delivery_fee, 0, '.', ' ') . ' soum' : 'Free' }}</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span>{{ number_format($order->total_amount, 0, '.', ' ') }} soum</span>
                        </div>
                    </div>
                </div>

                <!-- Payment Info -->
                <div class="detail-section">
                    <h2 class="section-title">Payment</h2>

                    <div class="info-card">
                        <div class="info-row">
                            <span class="info-label">Method</span>
                            <span
                                class="info-value">{{ $order->paymentMethod?->name ?? ucfirst($order->payment_method_code ?? 'N/A') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Status</span>
                            <span class="payment-status-badge {{ $order->payment_status }}">
                                {{ $order->payment_status_label }}
                            </span>
                        </div>
                        @if ($order->paid_at)
                            <div class="info-row">
                                <span class="info-label">Paid At</span>
                                <span class="info-value">{{ $order->paid_at->format('M d, Y H:i') }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Delivery/Pickup Info -->
                <div class="detail-section">
                    <h2 class="section-title">
                        {{ $order->isDelivery() ? 'Delivery Information' : 'Pickup Location' }}
                    </h2>

                    <div class="info-card">
                        @if ($order->isDelivery())

                            {{-- Delivery Address --}}
                            @if ($order->deliveryAddress)
                                <div class="address-info">
                                    @if ($order->deliveryAddress->label)
                                        <p class="badge-address">
                                            {{ $order->deliveryAddress->label }}</p>
                                    @endif
                                    @if ($order->deliveryAddress->recipient_name)
                                        <p class="recipient-name">{{ $order->deliveryAddress->recipient_name }}</p>
                                    @endif
                                    @if ($order->deliveryAddress->recipient_phone)
                                        <p class="recipient-phone">
                                            <i data-lucide="phone" width="14" height="14"></i>
                                            {{ $order->deliveryAddress->recipient_phone }}
                                        </p>
                                    @endif
                                    <p class="address-text">
                                        <i data-lucide="map-pin" width="14" height="14"></i>
                                        {{ $order->deliveryAddress->full_address }}
                                    </p>
                                    @if ($order->deliveryAddress->delivery_instructions)
                                        <div class="delivery-note">
                                            <i data-lucide="info" width="14" height="14"></i>
                                            {{ $order->deliveryAddress->delivery_instructions }}
                                        </div>
                                    @endif
                                </div>
                                <div class="info-divider"></div>
                                {{-- Delivery Time Slot --}}
                                @if ($order->delivery_time_slot || $order->scheduled_delivery_at)
                                    <div class="delivery-time-info">
                                        <div class="delivery-time-icon">
                                            <i data-lucide="calendar-clock" width="20" height="20"></i>
                                        </div>
                                        <div class="delivery-time-details">
                                            <span class="delivery-time-label">Scheduled Delivery</span>
                                            <span class="delivery-time-value">
                                                @if ($order->scheduled_delivery_at)
                                                    {{ $order->scheduled_delivery_at->format('l, M d, Y') }}
                                                    @if ($order->delivery_time_slot)
                                                        <span
                                                            class="time-slot-badge">{{ $order->getFormattedDeliveryTimeAttribute() }}</span>
                                                    @endif
                                                @else
                                                    {{ $order->delivery_time_slot }}
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        @elseif($order->isPickup())
                            {{-- Pickup Locations --}}
                            @foreach ($order->vendorGroups as $group)
                                <div class="pickup-info {{ !$loop->last ? 'has-border' : '' }}">
                                    <p class="vendor-name">{{ $group->vendor->business_name }}</p>
                                    <p class="pickup-address">{{ $group->vendor->full_address }}</p>
                                    @if ($group->pickup_code)
                                        <div class="pickup-code-box">
                                            <span class="pickup-code-label">Pickup Code</span>
                                            <span class="pickup-code-value">{{ $group->pickup_code }}</span>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                <div class="detail-section">
                    <div class="action-buttons">
                        @if ($order->canBeCancelled())
                            <button type="button" class="btn-action btn-cancel-order" onclick="toggleCancelForm()">
                                <i data-lucide="x" width="18" height="18"></i>
                                Cancel Order
                            </button>
                        @endif

                        @if (in_array($order->status, ['delivered', 'completed']) && $order->refundable_amount > 0)
                            <a href="{{ route('user.dashboard.orders.refund.form', $order) }}"
                                class="btn-action btn-refund">
                                <i data-lucide="rotate-ccw" width="18" height="18"></i>
                                Request Refund
                            </a>
                        @endif

                        @if ($order->status !== 'cancelled')
                            <form action="{{ route('user.dashboard.orders.reorder', $order) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-action btn-reorder">
                                    <i data-lucide="refresh-cw" width="18" height="18"></i>
                                    Reorder
                                </button>
                            </form>
                        @endif
                    </div>

                    <!-- Cancel Form (Hidden by default) -->
                    @if ($order->canBeCancelled())
                        <div class="cancel-form-container" id="cancelForm" style="display: none;">
                            <form action="{{ route('user.dashboard.orders.cancel', $order) }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label class="form-label">Why are you cancelling this order?</label>
                                    <textarea name="reason" class="form-textarea" rows="3" required placeholder="Please tell us your reason..."></textarea>
                                </div>
                                <div class="cancel-form-actions">
                                    <button type="button" class="btn-secondary" onclick="toggleCancelForm()">Keep
                                        Order</button>
                                    <button type="submit" class="btn-danger">Confirm Cancellation</button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>

                <!-- Customer Notes -->
                @if ($order->customer_notes)
                    <div class="detail-section">
                        <h2 class="section-title">Your Notes</h2>
                        <div class="info-card">
                            <p class="notes-text">{{ $order->customer_notes }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('dashboard-scripts')
    <script>
        function toggleCancelForm() {
            const form = document.getElementById('cancelForm');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }

        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
        });
    </script>
@endpush

@push('styles')
    <style>
        /* Delivery Time Info Styles */
        .delivery-time-info {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px;
            background: linear-gradient(135deg, #f0f7ff 0%, #e8f4fd 100%);
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .delivery-time-icon {
            width: 44px;
            height: 44px;
            background: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #4a5495;
            box-shadow: 0 2px 8px rgba(74, 84, 149, 0.15);
            flex-shrink: 0;
        }

        .delivery-time-details {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .delivery-time-label {
            font-size: 12px;
            color: #7c7e8d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 500;
        }

        .delivery-time-value {
            font-size: 15px;
            color: #333;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .time-slot-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #4a5495;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }

        .info-divider {
            height: 1px;
            background: #e5e5e5;
            margin: 15px 0;
        }

        .address-info {
            display: flex;
            flex-direction: column;
        }

        .address-info p {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-bottom: 8px;
            color: #555;
        }

        .address-info p i {
            color: #7c7e8d;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .address-info .recipient-name {
            font-weight: 600;
            color: #333;
            font-size: 15px;
        }

        .address-info .recipient-phone {
            font-size: 14px;
        }

        .address-info .address-text {
            font-size: 14px;
            line-height: 1.5;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .delivery-time-info {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .delivery-time-value {
                justify-content: center;
            }
        }

        .badge-address {
            text-align: right;
            padding: 10px;
            background: #e6fafb;
            width: fit-content;
            border-radius: 5px;
            color: #0891b2 !important;
            font-weight: 700;
            align-self: flex-end;
        }
    </style>
@endpush
