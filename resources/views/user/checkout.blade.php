@extends('user.layouts.app')

@section('title', 'Checkout')

@push('styles')
    <style>
        /* ========================================
                       CHECKOUT PAGE STYLES
                       ======================================== */
        .checkout-container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .checkout-header {
            margin-bottom: 25px;
        }

        .checkout-title {
            font-size: 28px;
            font-weight: 600;
            color: #333;
        }

        .checkout-main {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 30px;
            align-items: start;
        }

        /* Cart Items Section */
        .cart-section {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        .cart-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px;
            border-bottom: 1px solid #e5e5e5;
        }

        .cart-items-count {
            font-size: 14px;
            color: #7c7e8d;
        }

        .cart-items-list {
            padding: 0;
        }

        .cart-item-row {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 20px;
            border-bottom: 1px solid #f0f0f0;
            transition: opacity 0.3s, transform 0.3s;
        }

        .cart-item-row:last-child {
            border-bottom: none;
        }

        .cart-item-row.removing {
            opacity: 0;
            transform: translateX(-20px);
        }

        .cart-item-image {
            width: 100px;
            height: 100px;
            min-width: 100px;
            background: #f8f9fa;
            border-radius: 8px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-item-image img {
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
        }

        .cart-item-details {
            flex: 1;
            min-width: 0;
        }

        .cart-item-name {
            font-size: 15px;
            color: #333;
            line-height: 1.4;
            margin-bottom: 8px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .cart-item-name a {
            color: inherit;
            text-decoration: none;
        }

        .cart-item-name a:hover {
            color: #4a5495;
        }

        .cart-item-meta {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }

        .cart-item-seller {
            font-size: 13px;
            color: #7c7e8d;
        }

        .cart-item-stock {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
        }

        .cart-item-stock.in-stock {
            color: #39C85D;
        }

        .cart-item-stock.low-stock {
            color: #f59e0b;
        }

        .cart-item-stock.out-of-stock {
            color: #ec3336;
        }

        .cart-item-actions {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 12px;
        }

        .cart-qty-selector {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 6px;
            overflow: hidden;
        }

        .cart-qty-btn {
            width: 32px;
            height: 32px;
            border: none;
            background: #f5f5f5;
            cursor: pointer;
            font-size: 16px;
            color: #333;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-qty-btn:hover:not(:disabled) {
            background: #e5e5e5;
        }

        .cart-qty-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .cart-qty-value {
            width: 40px;
            text-align: center;
            font-size: 14px;
            font-weight: 500;
            border: none;
            background: white;
        }

        .cart-remove-btn {
            display: flex;
            align-items: center;
            gap: 5px;
            background: none;
            border: none;
            color: #7c7e8d;
            font-size: 13px;
            cursor: pointer;
            padding: 5px;
            transition: color 0.3s;
        }

        .cart-remove-btn:hover {
            color: #ec3336;
        }

        .cart-item-price-col {
            text-align: right;
            min-width: 120px;
        }

        .cart-item-price {
            font-size: 18px;
            font-weight: 600;
            color: #4a5495;
            margin-bottom: 5px;
        }

        .cart-item-old-price {
            font-size: 14px;
            color: #999;
            text-decoration: line-through;
        }

        .cart-item-unit-price {
            font-size: 12px;
            color: #7c7e8d;
            margin-top: 4px;
        }

        /* Empty Cart */
        .cart-empty {
            padding: 60px 40px;
            text-align: center;
            color: #7c7e8d;
        }

        .cart-empty i {
            color: #ddd;
            margin-bottom: 15px;
        }

        .cart-empty p {
            margin-bottom: 20px;
        }

        .cart-empty a {
            color: #4a5495;
            text-decoration: none;
            font-weight: 500;
        }

        /* Promo Code Section */
        .promo-section {
            border-top: 1px solid #e5e5e5;
        }

        .promo-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 20px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .promo-header:hover {
            background: #f8f9fa;
        }

        .promo-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
            font-weight: 500;
            color: #333;
        }

        .promo-title i {
            color: #4a5495;
        }

        .promo-toggle-icon {
            color: #7c7e8d;
            transition: transform 0.3s;
        }

        .promo-section.expanded .promo-toggle-icon {
            transform: rotate(180deg);
        }

        .promo-content {
            padding: 0 20px 20px;
            display: none;
        }

        .promo-section.expanded .promo-content {
            display: block;
        }

        .promo-input-group {
            display: flex;
            gap: 10px;
        }

        .promo-input {
            flex: 1;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            text-transform: uppercase;
        }

        .promo-input:focus {
            outline: none;
            border-color: #06d3db;
        }

        .promo-input:disabled {
            background: #f5f5f5;
        }

        .promo-apply-btn {
            padding: 12px 25px;
            background: #4a5495;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .promo-apply-btn:hover:not(:disabled) {
            background: #06d3db;
        }

        .promo-apply-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .promo-message {
            margin-top: 10px;
            font-size: 13px;
            padding: 10px 12px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .promo-message.success {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .promo-message.error {
            background: #ffebee;
            color: #ec3336;
        }

        .promo-remove-btn {
            background: none;
            border: none;
            color: inherit;
            cursor: pointer;
            padding: 2px;
            opacity: 0.7;
            transition: opacity 0.3s;
        }

        .promo-remove-btn:hover {
            opacity: 1;
        }

        /* Customer Notes */
        .customer-notes-section {
            padding: 20px;
            border-top: 1px solid #e5e5e5;
        }

        .customer-notes-label {
            font-size: 14px;
            font-weight: 500;
            color: #333;
            margin-bottom: 10px;
            display: block;
        }

        .customer-notes-input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            resize: vertical;
            min-height: 80px;
            font-family: inherit;
        }

        .customer-notes-input:focus {
            outline: none;
            border-color: #06d3db;
        }

        /* Order Summary Section */
        .order-summary {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            padding: 25px;
            position: sticky;
            top: 20px;
        }

        .summary-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e5e5e5;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .summary-label {
            color: #7c7e8d;
        }

        .summary-value {
            color: #333;
            font-weight: 500;
        }

        .summary-discount {
            color: #39C85D;
        }

        .summary-divider {
            height: 1px;
            background: #e5e5e5;
            margin: 20px 0;
        }

        .summary-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .summary-total-label {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }

        .summary-total-value {
            font-size: 24px;
            font-weight: 700;
            color: #4a5495;
        }

        /* Free Delivery Progress */
        .free-delivery-progress {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 12px 15px;
            margin-bottom: 20px;
        }

        .free-delivery-text {
            font-size: 13px;
            color: #333;
            margin-bottom: 8px;
        }

        .free-delivery-text strong {
            color: #39C85D;
        }

        .free-delivery-bar {
            height: 6px;
            background: #e5e5e5;
            border-radius: 3px;
            overflow: hidden;
        }

        .free-delivery-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #39C85D, #06d3db);
            border-radius: 3px;
            transition: width 0.3s;
        }

        /* Selection Groups */
        .selection-group {
            margin-bottom: 20px;
        }

        .selection-label {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }

        .selection-options {
            display: flex;
            gap: 10px;
        }

        .selection-option {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid #e5e5e5;
            border-radius: 8px;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 13px;
            color: #333;
        }

        .selection-option:hover {
            border-color: #06d3db;
        }

        .selection-option.active {
            border-color: #4a5495;
            background: #f0f2ff;
        }

        .selection-option i {
            width: 18px;
            height: 18px;
        }

        .btn-checkout {
            width: 100%;
            padding: 16px;
            background: #06d3db;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-checkout:hover:not(:disabled) {
            background: #05bcc4;
        }

        .btn-checkout:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .btn-checkout.loading {
            pointer-events: none;
        }

        .checkout-terms {
            margin-top: 15px;
            font-size: 12px;
            color: #7c7e8d;
            text-align: center;
            line-height: 1.5;
        }

        .checkout-terms a {
            color: #4a5495;
            text-decoration: none;
        }

        .checkout-terms a:hover {
            text-decoration: underline;
        }

        /* Customer Details Section */
        .customer-details-section {
            margin-top: 30px;
        }

        .details-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            padding: 25px;
            margin-bottom: 20px;
        }

        .details-card.hidden {
            display: none;
        }

        .details-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .details-card-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .details-card-title i {
            color: #4a5495;
        }

        .btn-change {
            background: none;
            border: none;
            color: #06d3db;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: color 0.3s;
        }

        .btn-change:hover {
            color: #4a5495;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .detail-item.full-width {
            grid-column: 1 / -1;
        }

        .detail-label {
            font-size: 12px;
            color: #7c7e8d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-value {
            font-size: 15px;
            color: #333;
            font-weight: 500;
        }

        /* Payment Method Cards */
        .payment-methods-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 15px;
        }

        .payment-method-card {
            padding: 20px 15px;
            border: 2px solid #e5e5e5;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            text-align: center;
        }

        .payment-method-card:hover {
            border-color: #06d3db;
        }

        .payment-method-card.active {
            border-color: #4a5495;
            background: #f0f2ff;
        }

        .payment-method-icon {
            width: 50px;
            height: 35px;
            background: #f5f5f5;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #4a5495;
        }

        .payment-method-card.active .payment-method-icon {
            background: white;
        }

        .payment-method-name {
            font-size: 14px;
            font-weight: 500;
            color: #333;
        }

        .payment-method-desc {
            font-size: 12px;
            color: #7c7e8d;
        }

        /* Time Slot Selection */
        .time-slots-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
            max-height: 300px;
            overflow-y: auto;
        }

        .time-slot-day {
            margin-bottom: 10px;
        }

        .time-slot-date {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .time-slots-grid {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .time-slot {
            padding: 10px 20px;
            border: 2px solid #e5e5e5;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
            color: #333;
        }

        .time-slot:hover {
            border-color: #06d3db;
        }

        .time-slot.active {
            border-color: #4a5495;
            background: #4a5495;
            color: white;
        }

        /* Address Selection */
        .address-option {
            padding: 15px;
            border: 2px solid #e5e5e5;
            border-radius: 8px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .address-option:hover {
            border-color: #06d3db;
        }

        .address-option.active {
            border-color: #4a5495;
            background: #f0f2ff;
        }

        .address-option-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .address-option-title {
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }

        .address-option-default {
            font-size: 11px;
            background: #4a5495;
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
        }

        .address-option-text {
            font-size: 13px;
            color: #7c7e8d;
            line-height: 1.4;
        }

        .address-option-phone {
            font-size: 13px;
            color: #333;
            margin-top: 5px;
        }

        .no-addresses-msg {
            text-align: center;
            padding: 20px;
            color: #7c7e8d;
        }

        .no-addresses-msg a {
            color: #4a5495;
            text-decoration: none;
            font-weight: 500;
        }

        /* Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            width: 100%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #e5e5e5;
            position: sticky;
            top: 0;
            background: white;
            z-index: 1;
        }

        .modal-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        .modal-close {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #f5f5f5;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            transition: all 0.3s;
        }

        .modal-close:hover {
            background: #e5e5e5;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            padding: 20px;
            border-top: 1px solid #e5e5e5;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            position: sticky;
            bottom: 0;
            background: white;
        }

        .btn-modal-cancel {
            padding: 12px 25px;
            background: #f5f5f5;
            color: #333;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-modal-cancel:hover {
            background: #e5e5e5;
        }

        .btn-modal-save {
            padding: 12px 25px;
            background: #4a5495;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-modal-save:hover {
            background: #06d3db;
        }

        /* Validation Errors */
        .validation-error {
            color: #ec3336;
            font-size: 12px;
            margin-top: 5px;
        }

        /* Loading Spinner */
        .spinner {
            width: 20px;
            height: 20px;
            border: 2px solid transparent;
            border-top-color: currentColor;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .checkout-main {
                grid-template-columns: 1fr 340px;
                gap: 25px;
            }
        }

        @media (max-width: 900px) {
            .checkout-main {
                grid-template-columns: 1fr;
            }

            .order-summary {
                position: static;
            }

            .details-grid {
                grid-template-columns: 1fr !important;
            }

            .payment-methods-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .checkout-container {
                padding: 0 15px;
                margin: 20px auto;
            }

            .checkout-title {
                font-size: 24px;
            }

            .cart-item-row {
                flex-wrap: wrap;
            }

            .cart-item-image {
                width: 80px;
                height: 80px;
                min-width: 80px;
            }

            .cart-item-details {
                flex: 1;
                min-width: calc(100% - 100px);
            }

            .cart-item-price-col {
                width: 100%;
                text-align: left;
                margin-top: 10px;
                display: flex;
                align-items: center;
                gap: 15px;
            }

            .selection-options {
                flex-direction: column;
            }

            .time-slots-grid {
                flex-direction: column;
            }

            .time-slot {
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .checkout-container {
                padding: 0 10px;
            }

            .checkout-title {
                font-size: 20px;
            }

            .cart-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .cart-item-row {
                padding: 15px;
            }

            .cart-item-image {
                width: 70px;
                height: 70px;
                min-width: 70px;
            }

            .cart-item-name {
                font-size: 14px;
            }

            .cart-item-price {
                font-size: 16px;
            }

            .promo-input-group {
                flex-direction: column;
            }

            .promo-apply-btn {
                width: 100%;
            }

            .order-summary {
                padding: 20px;
            }

            .summary-total-value {
                font-size: 20px;
            }

            .details-card {
                padding: 20px;
            }

            .details-card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .modal-content {
                margin: 10px;
                max-height: calc(100vh - 40px);
            }

            .payment-methods-grid {
                grid-template-columns: 1fr;
            }
        }

        .btn-modal-save:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .btn-modal-save:disabled:hover {
            background: #ccc;
        }
    </style>
@endpush

@section('content')
    <form id="checkoutForm" action="{{ route('user.dashboard.checkout.store') }}" method="POST">
        @csrf

        <div class="checkout-container">
            <div class="checkout-header">
                <h1 class="checkout-title">Checkout</h1>
            </div>

            <div class="checkout-main">
                <!-- Cart Items Section -->
                <div class="cart-section">
                    <div class="cart-header">
                        <span class="cart-items-count" id="cartItemsCount">
                            {{ $cart->total_items }} {{ Str::plural('item', $cart->total_items) }}
                        </span>
                    </div>

                    <div class="cart-items-list" id="cartItemsList">
                        @forelse($cartItems as $item)
                            @php
                                $product = $item->product;
                                $isOnSale = $product && $product->isOnSale();
                                $stockStatus = $product ? $product->stock_status : 'out_of_stock';
                            @endphp
                            <div class="cart-item-row" data-item-id="{{ $item->id }}"
                                data-product-id="{{ $item->product_id }}" data-unit-price="{{ $item->unit_price }}"
                                data-max-qty="{{ min($product->quantity ?? 0, 99) }}">
                                <div class="cart-item-image">
                                    <a href="{{ $product ? route('product.show', $product->slug) : '#' }}">
                                        <img src="{{ $product->thumbnail_url ?? asset('assets/products/placeholder.png') }}"
                                            alt="{{ $product->name ?? 'Product' }}">
                                    </a>
                                </div>
                                <div class="cart-item-details">
                                    <div class="cart-item-name">
                                        <a href="{{ $product ? route('product.show', $product->slug) : '#' }}">
                                            {{ $product->name ?? 'Unknown Product' }}
                                        </a>
                                    </div>
                                    <div class="cart-item-meta">
                                        @if ($product && $product->vendor)
                                            <span class="cart-item-seller">Seller:
                                                {{ $product->vendor->business_name }}</span>
                                        @endif
                                        <span
                                            class="cart-item-stock {{ $stockStatus === 'in_stock' ? 'in-stock' : ($stockStatus === 'low_stock' ? 'low-stock' : 'out-of-stock') }}">
                                            <i data-lucide="{{ $stockStatus === 'out_of_stock' ? 'alert-circle' : 'check-circle' }}"
                                                width="14" height="14"></i>
                                            @if ($stockStatus === 'in_stock')
                                                In Stock
                                            @elseif($stockStatus === 'low_stock')
                                                Only {{ $product->quantity }} left
                                            @else
                                                Out of Stock
                                            @endif
                                        </span>
                                    </div>
                                    <div class="cart-item-actions">
                                        <div class="cart-qty-selector">
                                            <button type="button" class="cart-qty-btn qty-minus"
                                                {{ $item->quantity <= 1 ? 'disabled' : '' }}>−</button>
                                            <input type="text" class="cart-qty-value" value="{{ $item->quantity }}"
                                                readonly>
                                            <button type="button" class="cart-qty-btn qty-plus"
                                                {{ $item->quantity >= min($product->quantity ?? 0, 99) ? 'disabled' : '' }}>+</button>
                                        </div>
                                        <button type="button" class="cart-remove-btn">
                                            <i data-lucide="trash-2" width="16" height="16"></i>
                                            Remove
                                        </button>
                                    </div>
                                </div>
                                <div class="cart-item-price-col">
                                    <div class="cart-item-price item-total-price">
                                        {{ number_format($item->total_price, 0, '.', ' ') }} UZS
                                    </div>
                                    @if ($isOnSale && $product->price > $item->unit_price)
                                        <div class="cart-item-old-price">
                                            {{ number_format($product->price * $item->quantity, 0, '.', ' ') }} UZS
                                        </div>
                                    @endif
                                    @if ($item->quantity > 1)
                                        <div class="cart-item-unit-price">
                                            {{ number_format($item->unit_price, 0, '.', ' ') }} UZS each
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="cart-empty">
                                <i data-lucide="shopping-cart" width="48" height="48"></i>
                                <p>Your cart is empty</p>
                                <a href="{{ route('products.index') }}">Continue Shopping</a>
                            </div>
                        @endforelse
                    </div>

                    <!-- Promo Code Section -->
                    <div class="promo-section {{ $appliedCoupon ? 'expanded' : '' }}" id="promoSection">
                        <div class="promo-header" id="promoToggle">
                            <div class="promo-title">
                                <i data-lucide="ticket" width="20" height="20"></i>
                                Apply promo code
                            </div>
                            <i data-lucide="chevron-down" width="20" height="20" class="promo-toggle-icon"></i>
                        </div>
                        <div class="promo-content">
                            <div class="promo-input-group">
                                <input type="text" class="promo-input" id="promoInput" placeholder="Enter promo code"
                                    value="{{ $appliedCoupon['code'] ?? '' }}" {{ $appliedCoupon ? 'disabled' : '' }}>
                                <button type="button" class="promo-apply-btn" id="promoApplyBtn"
                                    {{ $appliedCoupon ? 'disabled' : '' }}>
                                    {{ $appliedCoupon ? 'Applied' : 'Apply' }}
                                </button>
                            </div>
                            <div class="promo-message {{ $appliedCoupon ? 'success' : '' }}" id="promoMessage"
                                style="{{ $appliedCoupon ? '' : 'display: none;' }}">
                                @if ($appliedCoupon)
                                    <span>
                                        Coupon "{{ $appliedCoupon['code'] }}" applied!
                                        @if ($appliedCoupon['type'] === 'percentage')
                                            {{ $appliedCoupon['value'] }}% off
                                        @else
                                            {{ number_format($appliedCoupon['value'], 0, '.', ' ') }} UZS off
                                        @endif
                                    </span>
                                    <button type="button" class="promo-remove-btn" id="promoRemoveBtn">
                                        <i data-lucide="x" width="16" height="16"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Customer Notes -->
                    <div class="customer-notes-section">
                        <label class="customer-notes-label" for="customerNotes">
                            <i data-lucide="message-square" width="16" height="16"
                                style="display: inline; vertical-align: middle;"></i>
                            Order Notes (Optional)
                        </label>
                        <textarea class="customer-notes-input" id="customerNotes" name="customer_notes"
                            placeholder="Add any special instructions or notes for your order..." maxlength="1000">{{ old('customer_notes') }}</textarea>
                    </div>
                </div>

                <!-- Order Summary Section -->
                <div class="order-summary">
                    <h2 class="summary-title">Order Summary</h2>

                    {{-- Free Delivery Progress --}}
                    @if ($freeDeliveryThreshold > 0 && $subtotal < $freeDeliveryThreshold)
                        @php
                            $remaining = $freeDeliveryThreshold - $subtotal;
                            $progress = min(100, ($subtotal / $freeDeliveryThreshold) * 100);
                        @endphp
                        <div class="free-delivery-progress" id="freeDeliveryProgress">
                            <div class="free-delivery-text">
                                Add <strong>{{ number_format($remaining, 0, '.', ' ') }} UZS</strong> more for free
                                delivery!
                            </div>
                            <div class="free-delivery-bar">
                                <div class="free-delivery-bar-fill" style="width: {{ $progress }}%"></div>
                            </div>
                        </div>
                    @endif

                    <div class="summary-row">
                        <span class="summary-label" id="subtotalLabel">Subtotal ({{ $cart->total_items }}
                            {{ Str::plural('item', $cart->total_items) }})</span>
                        <span class="summary-value" id="subtotalValue">{{ number_format($subtotal, 0, '.', ' ') }}
                            UZS</span>
                    </div>

                    <div class="summary-row" id="promoDiscountRow"
                        style="{{ $couponDiscount > 0 ? '' : 'display: none;' }}">
                        <span class="summary-label">Coupon discount</span>
                        <span class="summary-value summary-discount" id="promoDiscountValue">
                            -{{ number_format($couponDiscount, 0, '.', ' ') }} UZS
                        </span>
                    </div>

                    <div class="summary-row" id="deliveryFeeRow">
                        <span class="summary-label">Delivery</span>
                        <span class="summary-value" id="deliveryValue">
                            {{ $deliveryFee > 0 ? number_format($deliveryFee, 0, '.', ' ') . ' UZS' : 'Free' }}
                        </span>
                    </div>

                    <div class="summary-divider"></div>

                    <div class="summary-total-row">
                        <span class="summary-total-label">Total</span>
                        <span class="summary-total-value" id="totalValue">{{ number_format($total, 0, '.', ' ') }}
                            UZS</span>
                    </div>

                    <!-- Order Type Selection -->
                    <div class="selection-group">
                        <div class="selection-label">Order type</div>
                        <div class="selection-options">
                            <button type="button" class="selection-option active" data-order-type="delivery">
                                <i data-lucide="truck"></i>
                                Delivery
                            </button>
                            <button type="button" class="selection-option" data-order-type="pickup">
                                <i data-lucide="map-pin"></i>
                                Pickup
                            </button>
                        </div>
                        <input type="hidden" name="order_type" id="orderTypeInput" value="delivery">
                    </div>

                    <!-- Payment Method Selection (Quick) -->
                    <div class="selection-group">
                        <div class="selection-label">Payment method</div>
                        <div class="selection-options">
                            @foreach ($paymentMethods as $method)
                                <button type="button"
                                    class="selection-option {{ $defaultPaymentMethod && $defaultPaymentMethod->id === $method->id ? 'active' : '' }}"
                                    data-payment-id="{{ $method->id }}">
                                    <i data-lucide="{{ $method->code === 'cod' ? 'banknote' : 'credit-card' }}"></i>
                                    {{ $method->name }}
                                </button>
                            @endforeach
                        </div>
                        <input type="hidden" name="payment_method_id" id="paymentMethodInput"
                            value="{{ $defaultPaymentMethod->id ?? ($paymentMethods->first()->id ?? '') }}">
                    </div>

                    <button type="submit" class="btn-checkout" id="checkoutBtn"
                        {{ $cartItems->isEmpty() ? 'disabled' : '' }}>
                        <i data-lucide="lock" width="20" height="20"></i>
                        <span id="checkoutBtnText">Place Order</span>
                    </button>

                    <p class="checkout-terms">
                        By placing an order, you agree to our
                        <a href="#">Terms of Service</a> and
                        <a href="#">Privacy Policy</a>
                    </p>
                </div>
            </div>

            <!-- Customer Details Section -->
            <div class="customer-details-section">
                <div class="details-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">

                    <!-- Personal Information -->
                    <div class="details-card">
                        <div class="details-card-header">
                            <h3 class="details-card-title">
                                <i data-lucide="user" width="20" height="20"></i>
                                Personal Information
                            </h3>
                        </div>
                        <div class="details-grid">
                            <div class="detail-item">
                                <span class="detail-label">Name</span>
                                <span class="detail-value">{{ $user->full_name }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Phone</span>
                                <span class="detail-value">{{ $user->formatted_phone }}</span>
                            </div>
                            @if ($user->email)
                                <div class="detail-item full-width">
                                    <span class="detail-label">Email</span>
                                    <span class="detail-value">{{ $user->email }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Delivery Address -->
                    <div class="details-card" id="deliveryAddressCard">
                        <div class="details-card-header">
                            <h3 class="details-card-title">
                                <i data-lucide="map-pin" width="20" height="20"></i>
                                Delivery Address
                            </h3>
                            {{-- Always show button to allow adding/changing address --}}
                            <button type="button" class="btn-change" id="changeAddressBtn">
                                <i data-lucide="edit-2" width="16" height="16"></i>
                                {{ $addresses->isEmpty() ? 'Add' : 'Change' }}
                            </button>
                        </div>

                        @if ($addresses->isEmpty())
                            <div class="no-addresses-msg" id="noAddressMessage">
                                <p>No delivery addresses found.</p>
                                <p style="font-size: 13px; color: #999;">Click "Add" to create one</p>
                            </div>
                            <div id="selectedAddressDisplay" style="display: none;">
                                <div class="detail-item">
                                    <span class="detail-label" id="displayAddressLabel">Address</span>
                                    <span class="detail-value" id="displayAddress"></span>
                                </div>
                                <div class="detail-item" style="margin-top: 10px;" id="displayPhoneContainer">
                                    <span class="detail-label">Recipient Phone</span>
                                    <span class="detail-value" id="displayPhone"></span>
                                </div>
                            </div>
                            <input type="hidden" name="delivery_address_id" id="deliveryAddressInput" value="">
                        @else
                            @php
                                $selectedAddress = $defaultAddress ?? $addresses->first();
                            @endphp
                            <div id="selectedAddressDisplay">
                                <div class="detail-item">
                                    <span class="detail-label"
                                        id="displayAddressLabel">{{ $selectedAddress->label ?? 'Address' }}</span>
                                    <span class="detail-value"
                                        id="displayAddress">{{ $selectedAddress->full_address }}</span>
                                </div>
                                <div class="detail-item"
                                    style="margin-top: 10px; {{ $selectedAddress->recipient_phone ? '' : 'display: none;' }}"
                                    id="displayPhoneContainer">
                                    <span class="detail-label">Recipient</span>
                                    <span class="detail-value" id="displayPhone">
                                        {{ $selectedAddress->recipient_name }}{{ $selectedAddress->recipient_name && $selectedAddress->recipient_phone ? ' • ' : '' }}{{ $selectedAddress->recipient_phone }}
                                    </span>
                                </div>
                            </div>
                            <input type="hidden" name="delivery_address_id" id="deliveryAddressInput"
                                value="{{ $selectedAddress->id }}">
                        @endif

                        @error('delivery_address_id')
                            <div class="validation-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Payment Method Details -->
                    <div class="details-card">
                        <div class="details-card-header">
                            <h3 class="details-card-title">
                                <i data-lucide="credit-card" width="20" height="20"></i>
                                Payment Method
                            </h3>
                        </div>
                        <div class="payment-methods-grid" id="paymentMethodsGrid">
                            @foreach ($paymentMethods as $method)
                                <div class="payment-method-card {{ $defaultPaymentMethod && $defaultPaymentMethod->id === $method->id ? 'active' : '' }}"
                                    data-method-id="{{ $method->id }}">
                                    <div class="payment-method-icon">
                                        <i data-lucide="{{ $method->code === 'cod' ? 'banknote' : ($method->code === 'payme' ? 'smartphone' : 'credit-card') }}"
                                            width="24" height="24"></i>
                                    </div>
                                    <div class="payment-method-name">{{ $method->name }}</div>
                                    @if ($method->description)
                                        <div class="payment-method-desc">{{ $method->description }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        @error('payment_method_id')
                            <div class="validation-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Delivery Time Slot -->
                    <div class="details-card" id="deliveryTimeCard">
                        <div class="details-card-header">
                            <h3 class="details-card-title">
                                <i data-lucide="clock" width="20" height="20"></i>
                                Delivery Time
                            </h3>
                        </div>
                        <div class="time-slots-container" id="timeSlotsContainer">
                            @forelse($deliveryTimeSlots as $dayIndex => $day)
                                <div class="time-slot-day">
                                    <div class="time-slot-date">{{ $day['day_name'] }}, {{ $day['date_formatted'] }}
                                    </div>
                                    <div class="time-slots-grid">
                                        @foreach ($day['slots'] as $slotIndex => $slot)
                                            <div class="time-slot {{ $dayIndex === 0 && $slotIndex === 0 ? 'active' : '' }}"
                                                data-date="{{ $slot['date'] }}" data-time="{{ $slot['time_range'] }}"
                                                data-slot-id="{{ $slot['id'] ?? '' }}">
                                                {{ $slot['time_range'] }}
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @empty
                                <p style="color: #7c7e8d; text-align: center;">No delivery time slots available</p>
                            @endforelse
                        </div>
                        <input type="hidden" name="delivery_time_slot" id="deliveryTimeSlotInput"
                            value="{{ isset($deliveryTimeSlots[0]['slots'][0]) ? $deliveryTimeSlots[0]['slots'][0]['date'] . ' ' . $deliveryTimeSlots[0]['slots'][0]['time_range'] : '' }}">
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Modal for Address Selection -->
    <div class="modal-overlay" id="addressModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Select Delivery Address</h3>
                <button type="button" class="modal-close" data-close="addressModal">
                    <i data-lucide="x" width="20" height="20"></i>
                </button>
            </div>
            <div class="modal-body">
                @if ($addresses->isEmpty())
                    <div class="no-addresses-msg">
                        <i data-lucide="map-pin" width="48" height="48"
                            style="color: #ddd; margin-bottom: 15px;"></i>
                        <p>You don't have any saved addresses yet.</p>
                    </div>
                @else
                    @foreach ($addresses as $address)
                        <div class="address-option {{ isset($selectedAddress) && $selectedAddress->id === $address->id ? 'active' : '' }}"
                            data-address-id="{{ $address->id }}"
                            data-address-label="{{ $address->label ?? 'Address' }}"
                            data-address-text="{{ $address->full_address }}"
                            data-address-recipient="{{ $address->recipient_name }}"
                            data-address-phone="{{ $address->recipient_phone }}">
                            <div class="address-option-header">
                                <div class="address-option-title">{{ $address->label ?? 'Address' }}</div>
                                @if ($address->is_default)
                                    <span class="address-option-default">Default</span>
                                @endif
                            </div>
                            <div class="address-option-text">{{ $address->full_address }}</div>
                            @if ($address->recipient_name || $address->recipient_phone)
                                <div class="address-option-phone">
                                    {{ $address->recipient_name }}{{ $address->recipient_name && $address->recipient_phone ? ' • ' : '' }}{{ $address->recipient_phone }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                @endif

                <div style="text-align: center; margin-top: 20px; padding-top: 15px; border-top: 1px solid #e5e5e5;">
                    <a href="{{ route('user.dashboard.addresses.index') }}"
                        style="color: #4a5495; text-decoration: none; font-size: 14px; font-weight: 500;">
                        <i data-lucide="plus" width="16" height="16"
                            style="display: inline; vertical-align: middle;"></i>
                        Add New Address
                    </a>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" data-close="addressModal">Cancel</button>
                <button type="button" class="btn-modal-save" id="saveAddressBtn"
                    {{ $addresses->isEmpty() ? 'disabled' : '' }}>
                    Select Address
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ========================================
            // CONFIGURATION & STATE
            // ========================================
            const config = {
                routes: {
                    cartUpdate: '{{ route('cart.update', ':id') }}',
                    cartDestroy: '{{ route('cart.destroy', ':id') }}',
                    applyCoupon: '{{ route('user.dashboard.checkout.apply-coupon') }}',
                    removeCoupon: '{{ route('user.dashboard.checkout.remove-coupon') }}',
                    cartIndex: '{{ route('products.index') }}'
                },
                csrfToken: '{{ csrf_token() }}',
                freeDeliveryThreshold: {{ $freeDeliveryThreshold }},
                baseDeliveryFee: {{ $deliveryFee }}
            };

            let state = {
                subtotal: {{ $subtotal }},
                couponDiscount: {{ $couponDiscount }},
                deliveryFee: {{ $deliveryFee }},
                orderType: 'delivery',
                isProcessing: false
            };

            // ========================================
            // UTILITY FUNCTIONS
            // ========================================
            function formatPrice(num) {
                return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
            }

            function showLoading(btn, text = 'Processing...') {
                btn.disabled = true;
                btn.dataset.originalText = btn.innerHTML;
                btn.innerHTML = `<span class="spinner"></span> ${text}`;
            }

            function hideLoading(btn) {
                btn.disabled = false;
                if (btn.dataset.originalText) {
                    btn.innerHTML = btn.dataset.originalText;
                }
            }

            async function fetchWithHandling(url, options = {}) {
                const defaultOptions = {
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': config.csrfToken,
                        'Accept': 'application/json'
                    }
                };

                const response = await fetch(url, {
                    ...defaultOptions,
                    ...options
                });
                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'An error occurred');
                }

                return data;
            }

            // ========================================
            // CART FUNCTIONS
            // ========================================
            function updateTotals() {
                // Calculate subtotal from cart items
                let subtotal = 0;
                let itemCount = 0;

                document.querySelectorAll('.cart-item-row').forEach(item => {
                    const unitPrice = parseFloat(item.dataset.unitPrice);
                    const qty = parseInt(item.querySelector('.cart-qty-value').value);
                    subtotal += unitPrice * qty;
                    itemCount += qty;
                });

                state.subtotal = subtotal;

                // Calculate delivery fee
                if (state.orderType === 'pickup') {
                    state.deliveryFee = 0;
                } else if (config.freeDeliveryThreshold > 0 && subtotal >= config.freeDeliveryThreshold) {
                    state.deliveryFee = 0;
                } else {
                    state.deliveryFee = config.baseDeliveryFee;
                }

                // Calculate total
                const total = Math.max(0, subtotal - state.couponDiscount + state.deliveryFee);

                // Update UI
                document.getElementById('subtotalValue').textContent = formatPrice(subtotal) + ' UZS';
                document.getElementById('subtotalLabel').textContent =
                    `Subtotal (${itemCount} ${itemCount === 1 ? 'item' : 'items'})`;
                document.getElementById('cartItemsCount').textContent =
                    `${itemCount} ${itemCount === 1 ? 'item' : 'items'}`;
                document.getElementById('deliveryValue').textContent = state.deliveryFee > 0 ? formatPrice(state
                    .deliveryFee) + ' UZS' : 'Free';
                document.getElementById('totalValue').textContent = formatPrice(total) + ' UZS';

                // Update free delivery progress
                updateFreeDeliveryProgress(subtotal);

                // Enable/disable checkout button
                const checkoutBtn = document.getElementById('checkoutBtn');
                checkoutBtn.disabled = itemCount === 0;
            }

            function updateFreeDeliveryProgress(subtotal) {
                const progressEl = document.getElementById('freeDeliveryProgress');
                if (!progressEl || config.freeDeliveryThreshold <= 0) return;

                if (subtotal >= config.freeDeliveryThreshold) {
                    progressEl.style.display = 'none';
                } else {
                    progressEl.style.display = 'block';
                    const remaining = config.freeDeliveryThreshold - subtotal;
                    const progress = Math.min(100, (subtotal / config.freeDeliveryThreshold) * 100);

                    progressEl.querySelector('.free-delivery-text').innerHTML =
                        `Add <strong>${formatPrice(remaining)} UZS</strong> more for free delivery!`;
                    progressEl.querySelector('.free-delivery-bar-fill').style.width = progress + '%';
                }
            }

            async function updateQuantity(itemId, newQty) {
                if (state.isProcessing) return;
                state.isProcessing = true;

                const row = document.querySelector(`.cart-item-row[data-item-id="${itemId}"]`);
                const qtyInput = row.querySelector('.cart-qty-value');
                const oldQty = parseInt(qtyInput.value);

                try {
                    const url = config.routes.cartUpdate.replace(':id', itemId);
                    const data = await fetchWithHandling(url, {
                        method: 'PUT',
                        body: JSON.stringify({
                            quantity: newQty
                        })
                    });

                    if (data.success) {
                        qtyInput.value = newQty;

                        // Update item total price
                        const unitPrice = parseFloat(row.dataset.unitPrice);
                        const totalPrice = unitPrice * newQty;
                        row.querySelector('.item-total-price').textContent = formatPrice(totalPrice) + ' UZS';

                        // Update unit price display
                        const unitPriceEl = row.querySelector('.cart-item-unit-price');
                        if (newQty > 1) {
                            if (unitPriceEl) {
                                unitPriceEl.textContent = formatPrice(unitPrice) + ' UZS each';
                            } else {
                                const priceCol = row.querySelector('.cart-item-price-col');
                                const newUnitPriceEl = document.createElement('div');
                                newUnitPriceEl.className = 'cart-item-unit-price';
                                newUnitPriceEl.textContent = formatPrice(unitPrice) + ' UZS each';
                                priceCol.appendChild(newUnitPriceEl);
                            }
                        } else if (unitPriceEl) {
                            unitPriceEl.remove();
                        }

                        // Update button states
                        const minusBtn = row.querySelector('.qty-minus');
                        const plusBtn = row.querySelector('.qty-plus');
                        const maxQty = parseInt(row.dataset.maxQty);

                        minusBtn.disabled = newQty <= 1;
                        plusBtn.disabled = newQty >= maxQty;

                        updateTotals();
                    }
                } catch (error) {
                    console.error('Update quantity error:', error);
                    qtyInput.value = oldQty;
                    flash('error', error.message || 'Failed to update quantity');
                } finally {
                    state.isProcessing = false;
                }
            }

            async function removeItem(itemId) {
                if (state.isProcessing) return;
                state.isProcessing = true;

                const row = document.querySelector(`.cart-item-row[data-item-id="${itemId}"]`);

                try {
                    const url = config.routes.cartDestroy.replace(':id', itemId);
                    const data = await fetchWithHandling(url, {
                        method: 'DELETE'
                    });

                    if (data.success) {
                        row.classList.add('removing');

                        setTimeout(() => {
                            row.remove();
                            updateTotals();

                            // Check if cart is empty
                            if (document.querySelectorAll('.cart-item-row').length === 0) {
                                document.getElementById('cartItemsList').innerHTML = `
                            <div class="cart-empty">
                                <i data-lucide="shopping-cart" width="48" height="48"></i>
                                <p>Your cart is empty</p>
                                <a href="${config.routes.cartIndex}">Continue Shopping</a>
                            </div>
                        `;
                                lucide.createIcons();
                            }
                        }, 300);
                    }
                } catch (error) {
                    console.error('Remove item error:', error);
                    flash('error', error.message || 'Failed to remove item');
                } finally {
                    state.isProcessing = false;
                }
            }

            // ========================================
            // QUANTITY BUTTONS
            // ========================================
            document.querySelectorAll('.cart-qty-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    if (this.disabled) return;

                    const row = this.closest('.cart-item-row');
                    const itemId = row.dataset.itemId;
                    const input = row.querySelector('.cart-qty-value');
                    let qty = parseInt(input.value);
                    const maxQty = parseInt(row.dataset.maxQty);

                    if (this.classList.contains('qty-plus') && qty < maxQty) {
                        updateQuantity(itemId, qty + 1);
                    } else if (this.classList.contains('qty-minus') && qty > 1) {
                        updateQuantity(itemId, qty - 1);
                    }
                });
            });

            // ========================================
            // REMOVE BUTTONS
            // ========================================
            document.querySelectorAll('.cart-remove-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const row = this.closest('.cart-item-row');
                    const itemId = row.dataset.itemId;

                    if (confirm('Are you sure you want to remove this item?')) {
                        removeItem(itemId);
                    }
                });
            });

            // ========================================
            // PROMO CODE
            // ========================================
            const promoToggle = document.getElementById('promoToggle');
            const promoSection = document.getElementById('promoSection');
            const promoInput = document.getElementById('promoInput');
            const promoApplyBtn = document.getElementById('promoApplyBtn');
            const promoMessage = document.getElementById('promoMessage');

            promoToggle.addEventListener('click', function() {
                promoSection.classList.toggle('expanded');
            });

            promoApplyBtn.addEventListener('click', async function() {
                const code = promoInput.value.trim();
                if (!code) {
                    promoMessage.textContent = 'Please enter a promo code';
                    promoMessage.className = 'promo-message error';
                    promoMessage.style.display = 'block';
                    return;
                }

                showLoading(this, 'Applying...');

                try {
                    const data = await fetchWithHandling(config.routes.applyCoupon, {
                        method: 'POST',
                        body: JSON.stringify({
                            code: code
                        })
                    });

                    if (data.success) {
                        state.couponDiscount = data.coupon.discount_amount;

                        promoMessage.innerHTML = `
                    <span>Coupon "${data.coupon.code}" applied! ${data.coupon.formatted_discount} off</span>
                    <button type="button" class="promo-remove-btn" id="promoRemoveBtn">
                        <i data-lucide="x" width="16" height="16"></i>
                    </button>
                `;
                        promoMessage.className = 'promo-message success';
                        promoMessage.style.display = 'flex';
                        promoInput.disabled = true;
                        promoApplyBtn.disabled = true;
                        promoApplyBtn.textContent = 'Applied';

                        // Update coupon discount display
                        document.getElementById('promoDiscountRow').style.display = '';
                        document.getElementById('promoDiscountValue').textContent = '-' + data.coupon
                            .formatted_discount;

                        updateTotals();
                        lucide.createIcons();

                        // Attach remove handler
                        document.getElementById('promoRemoveBtn').addEventListener('click',
                            removeCoupon);
                    }
                } catch (error) {
                    promoMessage.textContent = error.message || 'Invalid promo code';
                    promoMessage.className = 'promo-message error';
                    promoMessage.style.display = 'block';
                } finally {
                    hideLoading(this);
                    if (!promoInput.disabled) {
                        promoApplyBtn.textContent = 'Apply';
                    }
                }
            });

            async function removeCoupon() {
                try {
                    const data = await fetchWithHandling(config.routes.removeCoupon, {
                        method: 'POST'
                    });

                    if (data.success) {
                        state.couponDiscount = 0;

                        promoMessage.style.display = 'none';
                        promoMessage.className = 'promo-message';
                        promoInput.disabled = false;
                        promoInput.value = '';
                        promoApplyBtn.disabled = false;
                        promoApplyBtn.textContent = 'Apply';

                        document.getElementById('promoDiscountRow').style.display = 'none';

                        updateTotals();
                    }
                } catch (error) {
                    flash('error', error.message || 'Failed to remove coupon');
                }
            }

            // Attach remove handler if coupon is already applied
            const existingRemoveBtn = document.getElementById('promoRemoveBtn');
            if (existingRemoveBtn) {
                existingRemoveBtn.addEventListener('click', removeCoupon);
            }

            // ========================================
            // ORDER TYPE SELECTION
            // ========================================
            document.querySelectorAll('[data-order-type]').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('[data-order-type]').forEach(b => b.classList.remove(
                        'active'));
                    this.classList.add('active');

                    state.orderType = this.dataset.orderType;
                    document.getElementById('orderTypeInput').value = state.orderType;

                    // Show/hide delivery-specific sections
                    const deliveryAddressCard = document.getElementById('deliveryAddressCard');
                    const deliveryTimeCard = document.getElementById('deliveryTimeCard');
                    const deliveryFeeRow = document.getElementById('deliveryFeeRow');

                    if (state.orderType === 'pickup') {
                        deliveryAddressCard.classList.add('hidden');
                        deliveryTimeCard.classList.add('hidden');
                        deliveryFeeRow.style.display = 'none';
                    } else {
                        deliveryAddressCard.classList.remove('hidden');
                        deliveryTimeCard.classList.remove('hidden');
                        deliveryFeeRow.style.display = '';
                    }

                    updateTotals();
                });
            });

            // ========================================
            // PAYMENT METHOD SELECTION
            // ========================================
            function selectPaymentMethod(methodId) {
                // Update quick selection
                document.querySelectorAll('[data-payment-id]').forEach(btn => {
                    btn.classList.toggle('active', btn.dataset.paymentId == methodId);
                });

                // Update detailed cards
                document.querySelectorAll('.payment-method-card[data-method-id]').forEach(card => {
                    card.classList.toggle('active', card.dataset.methodId == methodId);
                });

                document.getElementById('paymentMethodInput').value = methodId;
            }

            document.querySelectorAll('[data-payment-id]').forEach(btn => {
                btn.addEventListener('click', function() {
                    selectPaymentMethod(this.dataset.paymentId);
                });
            });

            document.querySelectorAll('.payment-method-card[data-method-id]').forEach(card => {
                card.addEventListener('click', function() {
                    selectPaymentMethod(this.dataset.methodId);
                });
            });

            // ========================================
            // TIME SLOT SELECTION
            // ========================================
            document.querySelectorAll('.time-slot').forEach(slot => {
                slot.addEventListener('click', function() {
                    document.querySelectorAll('.time-slot').forEach(s => s.classList.remove(
                        'active'));
                    this.classList.add('active');

                    const date = this.dataset.date;
                    const time = this.dataset.time;
                    document.getElementById('deliveryTimeSlotInput').value = date + ' ' + time;
                });
            });

            // ========================================
            // ADDRESS MODAL
            // ========================================
            const addressModal = document.getElementById('addressModal');
            const changeAddressBtn = document.getElementById('changeAddressBtn');
            let selectedAddressData = null;

            // Open modal
            if (changeAddressBtn) {
                changeAddressBtn.addEventListener('click', function() {
                    addressModal.classList.add('active');
                    document.body.style.overflow = 'hidden';
                });
            }

            // Select address option
            document.querySelectorAll('.address-option').forEach(opt => {
                opt.addEventListener('click', function() {
                    // Remove active from all
                    document.querySelectorAll('.address-option').forEach(o => o.classList.remove(
                        'active'));
                    // Add active to clicked
                    this.classList.add('active');

                    // Store selected data
                    selectedAddressData = {
                        id: this.dataset.addressId,
                        label: this.dataset.addressLabel,
                        text: this.dataset.addressText,
                        recipient: this.dataset.addressRecipient,
                        phone: this.dataset.addressPhone
                    };
                });
            });

            // Save selected address
            const saveAddressBtn = document.getElementById('saveAddressBtn');
            if (saveAddressBtn) {
                saveAddressBtn.addEventListener('click', function() {
                    const selected = document.querySelector('.address-option.active');

                    if (selected) {
                        const addressId = selected.dataset.addressId;
                        const addressLabel = selected.dataset.addressLabel || 'Address';
                        const addressText = selected.dataset.addressText;
                        const recipientName = selected.dataset.addressRecipient || '';
                        const recipientPhone = selected.dataset.addressPhone || '';

                        // Update hidden input
                        document.getElementById('deliveryAddressInput').value = addressId;

                        // Update display label
                        const labelEl = document.getElementById('displayAddressLabel');
                        if (labelEl) {
                            labelEl.textContent = addressLabel;
                        }

                        // Update display address
                        const addressEl = document.getElementById('displayAddress');
                        if (addressEl) {
                            addressEl.textContent = addressText;
                        }

                        // Update recipient/phone display
                        const phoneContainer = document.getElementById('displayPhoneContainer');
                        const phoneEl = document.getElementById('displayPhone');

                        if (recipientName || recipientPhone) {
                            let recipientText = recipientName;
                            if (recipientName && recipientPhone) {
                                recipientText += ' • ' + recipientPhone;
                            } else if (recipientPhone) {
                                recipientText = recipientPhone;
                            }

                            if (phoneEl) {
                                phoneEl.textContent = recipientText;
                            }
                            if (phoneContainer) {
                                phoneContainer.style.display = '';
                            }
                        } else {
                            if (phoneContainer) {
                                phoneContainer.style.display = 'none';
                            }
                        }

                        // Show address display, hide no address message (if exists)
                        const noAddressMsg = document.getElementById('noAddressMessage');
                        const addressDisplay = document.getElementById('selectedAddressDisplay');

                        if (noAddressMsg) {
                            noAddressMsg.style.display = 'none';
                        }
                        if (addressDisplay) {
                            addressDisplay.style.display = '';
                        }

                        // Update change button text
                        if (changeAddressBtn) {
                            changeAddressBtn.innerHTML =
                                '<i data-lucide="edit-2" width="16" height="16"></i> Change';
                            lucide.createIcons();
                        }
                    }

                    closeModal('addressModal');
                });
            }

            // ========================================
            // MODAL FUNCTIONS
            // ========================================
            function closeModal(modalId) {
                document.getElementById(modalId).classList.remove('active');
                document.body.style.overflow = '';
            }

            document.querySelectorAll('[data-close]').forEach(btn => {
                btn.addEventListener('click', function() {
                    closeModal(this.dataset.close);
                });
            });

            document.querySelectorAll('.modal-overlay').forEach(overlay => {
                overlay.addEventListener('click', function(e) {
                    if (e.target === this) {
                        this.classList.remove('active');
                        document.body.style.overflow = '';
                    }
                });
            });

            // ========================================
            // FORM SUBMISSION
            // ========================================
            document.getElementById('checkoutForm').addEventListener('submit', function(e) {
                const checkoutBtn = document.getElementById('checkoutBtn');

                // Validate delivery address for delivery orders
                if (state.orderType === 'delivery') {
                    const addressInput = document.getElementById('deliveryAddressInput');
                    if (!addressInput.value) {
                        e.preventDefault();
                        flash('error', 'Please select a delivery address');
                        return;
                    }
                }

                // Validate payment method
                const paymentInput = document.getElementById('paymentMethodInput');
                if (!paymentInput.value) {
                    e.preventDefault();
                    flash('error', 'Please select a payment method');
                    return;
                }

                // Disable button to prevent double submission
                showLoading(checkoutBtn, 'Processing...');
            });

            // ========================================
            // FLASH MESSAGE HELPER
            // ========================================
            function flash(type, message) {
                // If using PHP Flasher
                if (typeof flasher !== 'undefined') {
                    flasher[type](message);
                } else {
                    alert(message);
                }
            }

            // ========================================
            // INITIALIZE
            // ========================================
            lucide.createIcons();
            updateTotals();
        });
    </script>
@endpush
