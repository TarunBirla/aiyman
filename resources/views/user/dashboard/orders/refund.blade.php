@extends('user.dashboard.layouts.dashboard')

@section('dashboard-content')
    <div class="refund-page">
        <!-- Breadcrumb -->
        <div class="detail-breadcrumb">
            <a href="{{ route('user.dashboard.orders.show', $order) }}">
                <i data-lucide="arrow-left" width="18" height="18"></i>
                Back to Order #{{ $order->order_number }}
            </a>
        </div>

        @if (session('error'))
            <div class="alert alert-error">
                <i data-lucide="alert-circle" width="18" height="18"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="page-header">
            <h1 class="page-title">Request Refund</h1>
            <p class="page-subtitle">Select items you'd like to refund from order #{{ $order->order_number }}</p>
        </div>

        <form action="{{ route('user.dashboard.orders.refund.submit', $order) }}" method="POST" id="refundForm">
            @csrf

            <div class="refund-grid">
                <!-- Left: Items Selection -->
                <div class="refund-left">
                    <div class="detail-section">
                        <h2 class="section-title">Select Items to Refund</h2>

                        <div class="refund-items-select">
                            @foreach ($refundableItems as $item)
                                <div class="refund-item-row" data-item-id="{{ $item->id }}"
                                    data-price="{{ $item->unit_price }}" data-max="{{ $item->refundable_quantity }}">
                                    <label class="refund-item-check">
                                        <input type="checkbox" name="items[{{ $loop->index }}][selected]" value="1"
                                            class="item-checkbox" onchange="updateRefundItem(this)">
                                        <span class="checkmark"></span>
                                    </label>
                                    <input type="hidden" name="items[{{ $loop->index }}][order_item_id]"
                                        value="{{ $item->id }}">

                                    <div class="refund-item-image">
                                        <img src="{{ $item->product?->thumbnail_url ?? ($item->product_image ?? asset('assets/images/placeholder-product.png')) }}"
                                            alt="">
                                    </div>

                                    <div class="refund-item-info">
                                        <h4 class="refund-item-name">{{ $item->product_name }}</h4>
                                        <p class="refund-item-price">{{ number_format($item->unit_price, 0, '.', ' ') }}
                                            soum</p>
                                        <p class="refund-item-original">
                                            Ordered: {{ $item->quantity }} • Refundable: {{ $item->refundable_quantity }}
                                        </p>
                                    </div>

                                    <div class="refund-item-qty">
                                        <label>Qty:</label>
                                        <select name="items[{{ $loop->index }}][quantity]" class="qty-select"
                                            onchange="updateTotal()" disabled>
                                            @for ($i = 1; $i <= $item->refundable_quantity; $i++)
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Right: Reason & Summary -->
                <div class="refund-right">
                    <div class="detail-section">
                        <h2 class="section-title">Refund Reason</h2>

                        <div class="form-group">
                            <label class="form-label">Why are you requesting a refund? *</label>
                            <select name="reason" class="form-select" required>
                                <option value="">Select a reason</option>
                                @foreach (\App\Models\Refund::REASONS as $value => $label)
                                    <option value="{{ $value }}" {{ old('reason') === $value ? 'selected' : '' }}>
                                        {{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Additional Details</label>
                            <textarea name="reason_details" class="form-textarea" rows="4"
                                placeholder="Please provide more details about your refund request...">{{ old('reason_details') }}</textarea>
                        </div>
                    </div>

                    <div class="detail-section">
                        <h2 class="section-title">Refund Summary</h2>

                        <div class="refund-summary-box">
                            <div class="summary-items" id="summaryItems">
                                <p class="no-items-selected">No items selected</p>
                            </div>
                            <div class="summary-total">
                                <span>Total Refund Amount</span>
                                <span class="total-amount" id="totalAmount">0 soum</span>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit-refund" id="submitBtn" disabled>
                            <i data-lucide="send" width="18" height="18"></i>
                            Submit Refund Request
                        </button>

                        <p class="refund-note">
                            <i data-lucide="info" width="14" height="14"></i>
                            Refund requests are typically processed within 3-5 business days.
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('dashboard-scripts')
    <script>
        function updateRefundItem(checkbox) {
            const row = checkbox.closest('.refund-item-row');
            const qtySelect = row.querySelector('.qty-select');

            row.classList.toggle('selected', checkbox.checked);
            qtySelect.disabled = !checkbox.checked;

            updateTotal();
        }

        function updateTotal() {
            let total = 0;
            const summaryItems = document.getElementById('summaryItems');
            const submitBtn = document.getElementById('submitBtn');
            let html = '';
            let hasSelected = false;

            document.querySelectorAll('.refund-item-row').forEach(row => {
                const checkbox = row.querySelector('.item-checkbox');
                if (checkbox.checked) {
                    hasSelected = true;
                    const price = parseFloat(row.dataset.price);
                    const qty = parseInt(row.querySelector('.qty-select').value);
                    const itemTotal = price * qty;
                    total += itemTotal;

                    const name = row.querySelector('.refund-item-name').textContent;
                    html +=
                        `<div class="summary-item"><span>${name} × ${qty}</span><span>${formatCurrency(itemTotal)}</span></div>`;
                }
            });

            if (hasSelected) {
                summaryItems.innerHTML = html;
                submitBtn.disabled = false;
            } else {
                summaryItems.innerHTML = '<p class="no-items-selected">No items selected</p>';
                submitBtn.disabled = true;
            }

            document.getElementById('totalAmount').textContent = formatCurrency(total);
        }

        function formatCurrency(amount) {
            return new Intl.NumberFormat('uz-UZ').format(amount) + ' soum';
        }

        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
        });
    </script>
@endpush
