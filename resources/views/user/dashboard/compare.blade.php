@extends('user.dashboard.layouts.dashboard')

@section('dashboard-content')
    <div class="cmp-page">
        <div class="cmp-header">
            <div class="cmp-header-left">
                <h2 class="content-title">Compare Products</h2>
                <p class="cmp-subtitle">Compare up to 4 products side by side</p>
            </div>
            <div class="cmp-header-actions">
                @if (count($compareIds) > 0)
                    <button type="button" class="cmp-btn cmp-btn-outline" onclick="clearAllCompare()">
                        <i data-lucide="trash-2" width="16" height="16"></i>
                        Clear All
                    </button>
                @endif
                <a href="{{ route('user.dashboard.wishlist.index') }}" class="cmp-btn cmp-btn-secondary">
                    <i data-lucide="arrow-left" width="16" height="16"></i>
                    Back to Wishlist
                </a>
            </div>
        </div>

        @if ($compareProducts->count() > 0)
            <div class="cmp-table-wrapper">
                <table class="cmp-table">
                    {{-- Product Images & Basic Info --}}
                    <thead>
                        <tr class="cmp-row-products">
                            <th class="cmp-cell-label cmp-cell-sticky">Product</th>
                            @foreach ($compareProducts as $product)
                                <td class="cmp-cell-product">
                                    <div class="cmp-product-card">
                                        <button type="button" class="cmp-remove-btn"
                                            onclick="removeFromCompare({{ $product->id }})" title="Remove from comparison">
                                            <i data-lucide="x" width="16" height="16"></i>
                                        </button>
                                        <a href="{{ route('product.show', $product->slug) }}" class="cmp-product-image">
                                            @if ($product->thumbnail_url)
                                                <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}">
                                            @else
                                                <img src="{{ asset('assets/images/placeholder-product.png') }}"
                                                    alt="{{ $product->name }}">
                                            @endif
                                            @if ($product->isOnSale())
                                                <span class="cmp-badge-sale">-{{ $product->discount_percentage }}%</span>
                                            @endif
                                        </a>
                                        <h3 class="cmp-product-name">
                                            <a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
                                        </h3>
                                    </div>
                                </td>
                            @endforeach
                            @for ($i = $compareProducts->count(); $i < 4; $i++)
                                <td class="cmp-cell-product cmp-cell-empty">
                                    <div class="cmp-add-product" onclick="focusSearch()">
                                        <i data-lucide="plus-circle" width="32" height="32"></i>
                                        <span>Add Product</span>
                                    </div>
                                </td>
                            @endfor
                        </tr>
                    </thead>

                    <tbody>
                        {{-- Price Row --}}
                        <tr class="cmp-row-highlight">
                            <th class="cmp-cell-label cmp-cell-sticky">Price</th>
                            @foreach ($compareProducts as $product)
                                <td class="cmp-cell-value">
                                    <div class="cmp-price">
                                        @if ($product->isOnSale())
                                            <span
                                                class="cmp-price-current">{{ number_format($product->sale_price, 0, '.', ' ') }}
                                                UZS</span>
                                            <span
                                                class="cmp-price-original">{{ number_format($product->price, 0, '.', ' ') }}
                                                UZS</span>
                                        @else
                                            <span
                                                class="cmp-price-current">{{ number_format($product->price, 0, '.', ' ') }}
                                                UZS</span>
                                        @endif
                                    </div>
                                </td>
                            @endforeach
                            @for ($i = $compareProducts->count(); $i < 4; $i++)
                                <td class="cmp-cell-value cmp-cell-empty-value">—</td>
                            @endfor
                        </tr>

                        {{-- Rating Row --}}
                        <tr>
                            <th class="cmp-cell-label cmp-cell-sticky">Rating</th>
                            @foreach ($compareProducts as $product)
                                <td class="cmp-cell-value">
                                    <div class="cmp-rating">
                                        @if ($product->review_count > 0)
                                            <div class="cmp-stars">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    @if ($i <= round($product->average_rating))
                                                        <i data-lucide="star" width="14" height="14"
                                                            class="cmp-star-filled"></i>
                                                    @else
                                                        <i data-lucide="star" width="14" height="14"
                                                            class="cmp-star-empty"></i>
                                                    @endif
                                                @endfor
                                            </div>
                                            <span class="cmp-rating-text">{{ number_format($product->average_rating, 1) }}
                                                ({{ $product->review_count }})
                                            </span>
                                        @else
                                            <span class="cmp-no-rating">No reviews yet</span>
                                        @endif
                                    </div>
                                </td>
                            @endforeach
                            @for ($i = $compareProducts->count(); $i < 4; $i++)
                                <td class="cmp-cell-value cmp-cell-empty-value">—</td>
                            @endfor
                        </tr>

                        {{-- Stock Status Row --}}
                        <tr>
                            <th class="cmp-cell-label cmp-cell-sticky">Availability</th>
                            @foreach ($compareProducts as $product)
                                <td class="cmp-cell-value">
                                    @if ($product->isOutOfStock())
                                        <span class="cmp-stock cmp-stock-out">Out of Stock</span>
                                    @elseif($product->isLowStock())
                                        <span class="cmp-stock cmp-stock-low">Only {{ $product->quantity }} left</span>
                                    @else
                                        <span class="cmp-stock cmp-stock-in">In Stock</span>
                                    @endif
                                </td>
                            @endforeach
                            @for ($i = $compareProducts->count(); $i < 4; $i++)
                                <td class="cmp-cell-value cmp-cell-empty-value">—</td>
                            @endfor
                        </tr>

                        {{-- Section: Basic Info --}}
                        <tr class="cmp-section-header">
                            <th colspan="5"><span>Basic Information</span></th>
                        </tr>

                        {{-- Category --}}
                        <tr>
                            <th class="cmp-cell-label cmp-cell-sticky">Category</th>
                            @foreach ($compareProducts as $product)
                                <td class="cmp-cell-value">{{ $product->category?->name ?? '—' }}</td>
                            @endforeach
                            @for ($i = $compareProducts->count(); $i < 4; $i++)
                                <td class="cmp-cell-value cmp-cell-empty-value">—</td>
                            @endfor
                        </tr>

                        {{-- Brand --}}
                        <tr>
                            <th class="cmp-cell-label cmp-cell-sticky">Brand</th>
                            @foreach ($compareProducts as $product)
                                <td class="cmp-cell-value">{{ $product->brand ?? '—' }}</td>
                            @endforeach
                            @for ($i = $compareProducts->count(); $i < 4; $i++)
                                <td class="cmp-cell-value cmp-cell-empty-value">—</td>
                            @endfor
                        </tr>

                        {{-- Manufacturer --}}
                        <tr>
                            <th class="cmp-cell-label cmp-cell-sticky">Manufacturer</th>
                            @foreach ($compareProducts as $product)
                                <td class="cmp-cell-value">{{ $product->manufacturer ?? '—' }}</td>
                            @endforeach
                            @for ($i = $compareProducts->count(); $i < 4; $i++)
                                <td class="cmp-cell-value cmp-cell-empty-value">—</td>
                            @endfor
                        </tr>

                        {{-- Vendor --}}
                        <tr>
                            <th class="cmp-cell-label cmp-cell-sticky">Sold by</th>
                            @foreach ($compareProducts as $product)
                                <td class="cmp-cell-value">{{ $product->vendor?->business_name ?? '—' }}</td>
                            @endforeach
                            @for ($i = $compareProducts->count(); $i < 4; $i++)
                                <td class="cmp-cell-value cmp-cell-empty-value">—</td>
                            @endfor
                        </tr>

                        {{-- Section: Specifications --}}
                        <tr class="cmp-section-header">
                            <th colspan="5"><span>Specifications</span></th>
                        </tr>

                        {{-- Dosage Form --}}
                        <tr>
                            <th class="cmp-cell-label cmp-cell-sticky">Form</th>
                            @foreach ($compareProducts as $product)
                                <td class="cmp-cell-value">
                                    {{ $product->dosage_form ? \App\Models\Product::DOSAGE_FORMS[$product->dosage_form] ?? $product->dosage_form : '—' }}
                                </td>
                            @endforeach
                            @for ($i = $compareProducts->count(); $i < 4; $i++)
                                <td class="cmp-cell-value cmp-cell-empty-value">—</td>
                            @endfor
                        </tr>

                        {{-- Dosage --}}
                        <tr>
                            <th class="cmp-cell-label cmp-cell-sticky">Dosage</th>
                            @foreach ($compareProducts as $product)
                                <td class="cmp-cell-value">{{ $product->dosage ?? '—' }}</td>
                            @endforeach
                            @for ($i = $compareProducts->count(); $i < 4; $i++)
                                <td class="cmp-cell-value cmp-cell-empty-value">—</td>
                            @endfor
                        </tr>

                        {{-- Prescription Required --}}
                        <tr>
                            <th class="cmp-cell-label cmp-cell-sticky">Prescription</th>
                            @foreach ($compareProducts as $product)
                                <td class="cmp-cell-value">
                                    @if ($product->requires_prescription)
                                        <span class="cmp-prescription-yes">
                                            <i data-lucide="file-text" width="14" height="14"></i>
                                            Required
                                        </span>
                                    @else
                                        <span class="cmp-prescription-no">
                                            <i data-lucide="check-circle" width="14" height="14"></i>
                                            Not Required
                                        </span>
                                    @endif
                                </td>
                            @endforeach
                            @for ($i = $compareProducts->count(); $i < 4; $i++)
                                <td class="cmp-cell-value cmp-cell-empty-value">—</td>
                            @endfor
                        </tr>

                        {{-- Section: Details --}}
                        <tr class="cmp-section-header">
                            <th colspan="5"><span>Additional Details</span></th>
                        </tr>

                        {{-- Ingredients --}}
                        <tr>
                            <th class="cmp-cell-label cmp-cell-sticky">Ingredients</th>
                            @foreach ($compareProducts as $product)
                                <td class="cmp-cell-value cmp-cell-text">
                                    @if ($product->ingredients)
                                        <div class="cmp-expandable-text">
                                            {{ Str::limit($product->ingredients, 100) }}
                                            @if (strlen($product->ingredients) > 100)
                                                <button type="button" class="cmp-read-more"
                                                    onclick="toggleExpand(this)">Read more</button>
                                                <span class="cmp-full-text"
                                                    style="display: none;">{{ $product->ingredients }}</span>
                                            @endif
                                        </div>
                                    @else
                                        —
                                    @endif
                                </td>
                            @endforeach
                            @for ($i = $compareProducts->count(); $i < 4; $i++)
                                <td class="cmp-cell-value cmp-cell-empty-value">—</td>
                            @endfor
                        </tr>

                        {{-- Warnings --}}
                        <tr>
                            <th class="cmp-cell-label cmp-cell-sticky">Warnings</th>
                            @foreach ($compareProducts as $product)
                                <td class="cmp-cell-value cmp-cell-text">
                                    @if ($product->warnings)
                                        <div class="cmp-expandable-text cmp-warning-text">
                                            {{ Str::limit($product->warnings, 100) }}
                                            @if (strlen($product->warnings) > 100)
                                                <button type="button" class="cmp-read-more"
                                                    onclick="toggleExpand(this)">Read more</button>
                                                <span class="cmp-full-text"
                                                    style="display: none;">{{ $product->warnings }}</span>
                                            @endif
                                        </div>
                                    @else
                                        —
                                    @endif
                                </td>
                            @endforeach
                            @for ($i = $compareProducts->count(); $i < 4; $i++)
                                <td class="cmp-cell-value cmp-cell-empty-value">—</td>
                            @endfor
                        </tr>

                        {{-- Storage --}}
                        <tr>
                            <th class="cmp-cell-label cmp-cell-sticky">Storage</th>
                            @foreach ($compareProducts as $product)
                                <td class="cmp-cell-value cmp-cell-text">{{ $product->storage_instructions ?? '—' }}</td>
                            @endforeach
                            @for ($i = $compareProducts->count(); $i < 4; $i++)
                                <td class="cmp-cell-value cmp-cell-empty-value">—</td>
                            @endfor
                        </tr>

                        {{-- SKU --}}
                        <tr>
                            <th class="cmp-cell-label cmp-cell-sticky">SKU</th>
                            @foreach ($compareProducts as $product)
                                <td class="cmp-cell-value"><code class="cmp-sku">{{ $product->sku }}</code></td>
                            @endforeach
                            @for ($i = $compareProducts->count(); $i < 4; $i++)
                                <td class="cmp-cell-value cmp-cell-empty-value">—</td>
                            @endfor
                        </tr>

                        {{-- Actions Row --}}
                        <tr class="cmp-row-actions">
                            <th class="cmp-cell-label cmp-cell-sticky"></th>
                            @foreach ($compareProducts as $product)
                                <td class="cmp-cell-value">
                                    <div class="cmp-actions">
                                        @if (!$product->isOutOfStock())
                                            <button type="button" class="cmp-btn cmp-btn-primary"
                                                data-add-to-cart="{{ $product->id }}" data-quantity="1">
                                                <i data-lucide="handbag" width="16" height="16"></i>
                                                Add to Cart
                                            </button>
                                        @else
                                            <button type="button" class="cmp-btn cmp-btn-disabled" disabled>
                                                <i data-lucide="handbag" width="16" height="16"></i>
                                                Out of Stock
                                            </button>
                                        @endif
                                        <a href="{{ route('product.show', $product->slug) }}"
                                            class="cmp-btn cmp-btn-outline">
                                            View Details
                                        </a>
                                    </div>
                                </td>
                            @endforeach
                            @for ($i = $compareProducts->count(); $i < 4; $i++)
                                <td class="cmp-cell-value cmp-cell-empty-value"></td>
                            @endfor
                        </tr>
                    </tbody>
                </table>
            </div>
        @else
            <div class="cmp-empty">
                <div class="cmp-empty-icon">
                    <i data-lucide="git-compare" width="64" height="64"></i>
                </div>
                <h3>No products to compare</h3>
                <p>Search for products or select from your wishlist to compare them side by side.</p>
            </div>
        @endif

        {{-- Search Products Section --}}
        <div class="cmp-search-section">
            <h3 class="cmp-search-title">
                <i data-lucide="search" width="20" height="20"></i>
                Search Products to Compare
            </h3>
            <div class="cmp-search-container">
                <div class="cmp-search-input-wrapper">
                    <i data-lucide="search" width="18" height="18" class="cmp-search-icon"></i>
                    <input type="text" id="productSearchInput" class="cmp-search-input"
                        placeholder="Search by product name, brand, or SKU..." autocomplete="off">
                    <button type="button" class="cmp-search-clear" id="clearSearchBtn" style="display: none;">
                        <i data-lucide="x" width="16" height="16"></i>
                    </button>
                </div>
                <div class="cmp-search-results" id="compareSearchResults" style="display: none;">
                    <div class="cmp-search-loading" id="compareSearchLoading" style="display: none;">
                        <div class="cmp-spinner"></div>
                        <span>Searching...</span>
                    </div>
                    <div class="cmp-search-results-list" id="compareSearchResultsList"></div>
                    <div class="cmp-search-no-results" id="compareSearchNoResults" style="display: none;">
                        <i data-lucide="package-x" width="32" height="32"></i>
                        <span>No products found</span>
                    </div>
                </div>
            </div>
            <p class="cmp-search-hint">
                <i data-lucide="info" width="14" height="14"></i>
                Type at least 2 characters to search. You can compare up to 4 products.
            </p>
        </div>

        {{-- Product Selector Section (Wishlist) --}}
        @if ($wishlistItems->count() > 0)
            <div class="cmp-selector-section">
                <h3 class="cmp-selector-title">
                    <i data-lucide="heart" width="20" height="20"></i>
                    Add from your Wishlist
                </h3>
                <div class="cmp-selector-grid">
                    @foreach ($wishlistItems as $item)
                        @if ($item->product)
                            @php
                                $isInCompare = in_array($item->product->id, $compareIds);
                            @endphp
                            <div class="cmp-selector-item {{ $isInCompare ? 'cmp-selector-item-active' : '' }}"
                                data-product-id="{{ $item->product->id }}">
                                <div class="cmp-selector-image">
                                    @if ($item->product->thumbnail_url)
                                        <img src="{{ $item->product->thumbnail_url }}" alt="{{ $item->product->name }}">
                                    @else
                                        <img src="{{ asset('assets/images/placeholder-product.png') }}"
                                            alt="{{ $item->product->name }}">
                                    @endif
                                </div>
                                <div class="cmp-selector-info">
                                    <h4 class="cmp-selector-name">{{ Str::limit($item->product->name, 40) }}</h4>
                                    <span class="cmp-selector-price">
                                        {{ number_format($item->product->current_price, 0, '.', ' ') }} UZS
                                    </span>
                                </div>
                                <button type="button"
                                    class="cmp-selector-btn {{ $isInCompare ? 'cmp-selector-btn-remove' : 'cmp-selector-btn-add' }}"
                                    onclick="toggleCompareProduct({{ $item->product->id }}, this)"
                                    {{ !$isInCompare && count($compareIds) >= 4 ? 'disabled' : '' }}>
                                    @if ($isInCompare)
                                        <i data-lucide="check" width="16" height="16"></i>
                                        Added
                                    @else
                                        <i data-lucide="plus" width="16" height="16"></i>
                                        Add
                                    @endif
                                </button>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection

@push('styles')
    <style>
        /* Page Layout */
        .cmp-page {
            width: 100%;
        }

        .cmp-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .cmp-header-left {
            flex: 1;
        }

        .cmp-subtitle {
            color: #6b7280;
            font-size: 14px;
            margin-top: 4px;
        }

        .cmp-header-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Buttons */
        .cmp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            text-decoration: none;
            white-space: nowrap;
        }

        .cmp-btn-primary {
            background: #4a5495;
            color: #fff;
        }

        .cmp-btn-primary:hover {
            background: #3d4578;
        }

        .cmp-btn-secondary {
            background: #f3f4f6;
            color: #374151;
        }

        .cmp-btn-secondary:hover {
            background: #e5e7eb;
        }

        .cmp-btn-outline {
            background: transparent;
            color: #4a5495;
            border: 1px solid #4a5495;
        }

        .cmp-btn-outline:hover {
            background: rgba(74, 84, 149, 0.1);
        }

        .cmp-btn-disabled {
            background: #e5e7eb;
            color: #9ca3af;
            cursor: not-allowed;
        }

        /* Comparison Table */
        .cmp-table-wrapper {
            overflow-x: auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 32px;
            position: relative;
        }

        .cmp-table {
            width: 100%;
            min-width: 800px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .cmp-table th,
        .cmp-table td {
            padding: 16px;
            text-align: left;
            vertical-align: top;
            border-bottom: 1px solid #e5e7eb;
        }

        /* Label cells - first column */
        .cmp-cell-label {
            width: 160px;
            min-width: 160px;
            max-width: 160px;
            background: #f9fafb;
            font-weight: 500;
            color: #374151;
            font-size: 13px;
        }

        /* Sticky positioning for first column */
        .cmp-cell-sticky {
            position: sticky;
            left: 0;
            z-index: 20;
            background: #f9fafb;
            box-shadow: 2px 0 4px -2px rgba(0, 0, 0, 0.1);
        }

        .cmp-row-highlight .cmp-cell-sticky {
            background: #e0f7f8;
        }

        /* Value cells */
        .cmp-cell-value {
            min-width: 200px;
            color: #111827;
            font-size: 14px;
            background: #fff;
        }

        .cmp-cell-empty-value {
            color: #9ca3af;
            font-style: italic;
        }

        .cmp-cell-text {
            font-size: 13px;
            line-height: 1.5;
        }

        /* Product Card in Table Header */
        .cmp-cell-product {
            min-width: 220px;
            padding: 20px 16px;
            background: #fff;
        }

        .cmp-cell-empty {
            background: #f9fafb;
        }

        /* Section Headers */
        .cmp-section-header {
            position: relative;
        }

        .cmp-section-header th {
            background: #4a5495;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0;
            position: relative;
            height: 44px;
        }

        .cmp-section-header th span {
            display: inline-flex;
            align-items: center;
            position: sticky;
            left: 0;
            padding: 12px 16px;
            background: #4a5495;
            z-index: 25;
            min-width: 160px;
        }

        /* Product card styles */
        .cmp-product-card {
            position: relative;
            text-align: center;
        }

        .cmp-remove-btn {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #fff;
            border: 1px solid #e5e7eb;
            color: #6b7280;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            z-index: 5;
        }

        .cmp-remove-btn:hover {
            background: #fef2f2;
            border-color: #fecaca;
            color: #dc2626;
        }

        .cmp-product-image {
            display: block;
            position: relative;
            width: 140px;
            height: 140px;
            margin: 0 auto 12px;
            border-radius: 8px;
            overflow: hidden;
            background: #f3f4f6;
        }

        .cmp-product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .cmp-product-image:hover img {
            transform: scale(1.05);
        }

        .cmp-badge-sale {
            position: absolute;
            top: 8px;
            left: 8px;
            background: #dc2626;
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 4px;
        }

        .cmp-product-name {
            font-size: 14px;
            font-weight: 500;
            line-height: 1.4;
            margin: 0;
        }

        .cmp-product-name a {
            color: #111827;
            text-decoration: none;
        }

        .cmp-product-name a:hover {
            color: #4a5495;
        }

        /* Add Product Placeholder */
        .cmp-add-product {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 180px;
            color: #9ca3af;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 2px dashed #e5e7eb;
            border-radius: 8px;
            margin: 0 8px;
        }

        .cmp-add-product:hover {
            color: #06d3db;
            border-color: #06d3db;
            background: rgba(6, 211, 219, 0.05);
        }

        .cmp-add-product span {
            font-size: 13px;
            font-weight: 500;
        }

        /* Row Styles */
        .cmp-row-highlight {
            background: rgba(6, 211, 219, 0.05);
        }

        .cmp-row-highlight td {
            background: rgba(6, 211, 219, 0.05);
        }

        .cmp-row-actions td {
            padding: 20px 16px;
            border-bottom: none;
        }

        .cmp-row-actions .cmp-cell-sticky {
            background: #f9fafb;
        }

        /* Price Styles */
        .cmp-price {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .cmp-price-current {
            font-size: 18px;
            font-weight: 700;
            color: #4a5495;
        }

        .cmp-price-original {
            font-size: 13px;
            color: #9ca3af;
            text-decoration: line-through;
        }

        /* Rating Styles */
        .cmp-rating {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cmp-stars {
            display: flex;
            gap: 2px;
        }

        .cmp-star-filled {
            color: #fbbf24;
            fill: #fbbf24;
        }

        .cmp-star-empty {
            color: #d1d5db;
        }

        .cmp-rating-text {
            font-size: 13px;
            color: #6b7280;
        }

        .cmp-no-rating {
            color: #9ca3af;
            font-size: 13px;
            font-style: italic;
        }

        /* Stock Styles */
        .cmp-stock {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 13px;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 4px;
        }

        .cmp-stock-in {
            background: #d1fae5;
            color: #065f46;
        }

        .cmp-stock-low {
            background: #fef3c7;
            color: #92400e;
        }

        .cmp-stock-out {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Prescription Styles */
        .cmp-prescription-yes,
        .cmp-prescription-no {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 500;
        }

        .cmp-prescription-yes {
            color: #92400e;
        }

        .cmp-prescription-no {
            color: #065f46;
        }

        /* SKU Style */
        .cmp-sku {
            font-family: monospace;
            font-size: 12px;
            background: #f3f4f6;
            padding: 4px 8px;
            border-radius: 4px;
            color: #6b7280;
        }

        /* Expandable Text */
        .cmp-expandable-text {
            font-size: 13px;
            line-height: 1.5;
        }

        .cmp-read-more {
            background: none;
            border: none;
            color: #06d3db;
            font-size: 12px;
            cursor: pointer;
            padding: 0;
            margin-left: 4px;
        }

        .cmp-read-more:hover {
            text-decoration: underline;
        }

        .cmp-warning-text {
            color: #b45309;
        }

        /* Actions in Table */
        .cmp-actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .cmp-actions .cmp-btn {
            width: 100%;
        }

        /* Empty State */
        .cmp-empty {
            text-align: center;
            padding: 60px 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 32px;
        }

        .cmp-empty-icon {
            color: #d1d5db;
            margin-bottom: 16px;
        }

        .cmp-empty h3 {
            font-size: 18px;
            font-weight: 600;
            color: #111827;
            margin: 0 0 8px 0;
        }

        .cmp-empty p {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
        }

        /* ================================================
               SEARCH SECTION STYLES
               ================================================ */
        .cmp-search-section {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            padding: 24px;
            margin-bottom: 24px;
        }

        .cmp-search-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            font-weight: 600;
            color: #111827;
            margin: 0 0 16px 0;
        }

        .cmp-search-title svg {
            color: #4a5495;
        }

        .cmp-search-container {
            position: relative;
        }

        .cmp-search-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .cmp-search-icon {
            position: absolute;
            left: 14px;
            color: #9ca3af;
            pointer-events: none;
        }

        .cmp-search-input {
            width: 100%;
            padding: 12px 44px;
            font-size: 14px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            outline: none;
            transition: all 0.2s ease;
            background: #f9fafb;
        }

        .cmp-search-input:focus {
            border-color: #4a5495;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(74, 84, 149, 0.1);
        }

        .cmp-search-input::placeholder {
            color: #9ca3af;
        }

        .cmp-search-clear {
            position: absolute;
            right: 12px;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e5e7eb;
            border: none;
            border-radius: 6px;
            color: #6b7280;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .cmp-search-clear:hover {
            background: #d1d5db;
            color: #374151;
        }

        .cmp-search-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            margin-top: 8px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            max-height: 400px;
            overflow-y: auto;
            z-index: 100;
        }

        .cmp-search-loading {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 24px;
            color: #6b7280;
        }

        .cmp-spinner {
            width: 20px;
            height: 20px;
            border: 2px solid #e5e7eb;
            border-top-color: #4a5495;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .cmp-search-results-list {
            padding: 8px;
        }

        .cmp-search-result-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .cmp-search-result-item:hover {
            background: #f3f4f6;
        }

        .cmp-search-result-item.is-added {
            background: rgba(6, 211, 219, 0.1);
        }

        .cmp-search-result-image {
            width: 48px;
            height: 48px;
            border-radius: 6px;
            overflow: hidden;
            flex-shrink: 0;
            background: #f3f4f6;
        }

        .cmp-search-result-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cmp-search-result-info {
            flex: 1;
            min-width: 0;
        }

        .cmp-search-result-name {
            font-size: 14px;
            font-weight: 500;
            color: #111827;
            margin: 0 0 2px 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .cmp-search-result-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: #6b7280;
        }

        .cmp-search-result-price {
            font-weight: 600;
            color: #4a5495;
        }

        .cmp-search-result-category {
            padding: 2px 6px;
            background: #f3f4f6;
            border-radius: 4px;
        }

        .cmp-search-result-action {
            flex-shrink: 0;
        }

        .cmp-search-result-btn {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 500;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .cmp-search-result-btn-add {
            background: #4a5495;
            color: #fff;
        }

        .cmp-search-result-btn-add:hover:not(:disabled) {
            background: #3d4578;
        }

        .cmp-search-result-btn-add:disabled {
            background: #e5e7eb;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .cmp-search-result-btn-added {
            background: #06d3db;
            color: #fff;
        }

        .cmp-search-no-results {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 32px;
            color: #9ca3af;
        }

        .cmp-search-no-results span {
            font-size: 14px;
        }

        .cmp-search-hint {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 12px;
            font-size: 12px;
            color: #9ca3af;
        }

        .cmp-search-hint svg {
            flex-shrink: 0;
        }

        /* Product Selector Section */
        .cmp-selector-section {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            padding: 24px;
        }

        .cmp-selector-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            font-weight: 600;
            color: #111827;
            margin: 0 0 20px 0;
        }

        .cmp-selector-title svg {
            color: #dc2626;
        }

        .cmp-selector-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 16px;
        }

        .cmp-selector-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: #f9fafb;
            border: 2px solid transparent;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .cmp-selector-item:hover {
            background: #f3f4f6;
        }

        .cmp-selector-item-active {
            background: rgba(6, 211, 219, 0.1);
            border-color: #06d3db;
        }

        .cmp-selector-image {
            width: 56px;
            height: 56px;
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0;
            background: #fff;
        }

        .cmp-selector-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cmp-selector-info {
            flex: 1;
            min-width: 0;
        }

        .cmp-selector-name {
            font-size: 13px;
            font-weight: 500;
            color: #111827;
            margin: 0 0 4px 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .cmp-selector-price {
            font-size: 13px;
            font-weight: 600;
            color: #4a5495;
        }

        .cmp-selector-btn {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            flex-shrink: 0;
        }

        .cmp-selector-btn-add {
            background: #4a5495;
            color: #fff;
        }

        .cmp-selector-btn-add:hover:not(:disabled) {
            background: #3d4578;
        }

        .cmp-selector-btn-add:disabled {
            background: #e5e7eb;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .cmp-selector-btn-remove {
            background: #06d3db;
            color: #fff;
        }

        .cmp-selector-btn-remove:hover {
            background: #05b8bf;
        }

        /* ================================================
               RESPONSIVE
               ================================================ */
        @media (max-width: 768px) {
            .cmp-header {
                flex-direction: column;
            }

            .cmp-header-actions {
                width: 100%;
            }

            .cmp-header-actions .cmp-btn {
                flex: 1;
            }

            .cmp-cell-label {
                width: 120px;
                min-width: 120px;
                max-width: 120px;
                font-size: 12px;
                padding: 12px 10px;
            }

            .cmp-cell-sticky {
                width: 120px;
                min-width: 120px;
                max-width: 120px;
            }

            .cmp-section-header th span {
                min-width: 120px;
                /* padding: 10px 12px; */
                /* font-size: 11px; */
            }

            .cmp-cell-value {
                min-width: 160px;
                padding: 12px;
            }

            .cmp-product-image {
                width: 100px;
                height: 100px;
            }

            .cmp-selector-grid {
                grid-template-columns: 1fr;
            }

            .cmp-search-results {
                max-height: 300px;
            }
        }

        @media (max-width: 480px) {

            .cmp-table-wrapper,
            .cmp-search-section,
            .cmp-selector-section {
                margin-left: -16px;
                margin-right: -16px;
                border-radius: 0;
            }

            .cmp-cell-label,
            .cmp-cell-sticky {
                width: 100px;
                min-width: 100px;
                max-width: 100px;
                padding: 10px 8px;
                font-size: 11px;
            }

            .cmp-section-header th span {
                min-width: 100px;
                /* padding: 10px 8px; */
                /* font-size: 10px; */
            }

            .cmp-cell-value {
                min-width: 140px;
                padding: 10px;
                font-size: 13px;
            }

            .cmp-cell-product {
                min-width: 160px;
                padding: 12px 8px;
            }

            .cmp-product-image {
                width: 80px;
                height: 80px;
            }

            .cmp-price-current {
                font-size: 15px;
            }

            .cmp-search-result-item {
                flex-wrap: wrap;
            }

            .cmp-search-result-action {
                width: 100%;
                margin-top: 8px;
            }

            .cmp-search-result-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Compare count tracker
        let compareCount = {{ count($compareIds) }};
        const MAX_COMPARE = 4;

        // Search functionality
        const productSearchInput = document.getElementById('productSearchInput');
        const compareSearchResults = document.getElementById('compareSearchResults');
        const compareSearchResultsList = document.getElementById('compareSearchResultsList');
        const compareSearchLoading = document.getElementById('compareSearchLoading');
        const compareSearchNoResults = document.getElementById('compareSearchNoResults');
        const clearSearchBtn = document.getElementById('clearSearchBtn');

        let searchTimeout = null;

        productSearchInput.addEventListener('input', function() {
            const query = this.value.trim();

            // Show/hide clear button
            clearSearchBtn.style.display = query.length > 0 ? 'flex' : 'none';

            // Clear previous timeout
            if (searchTimeout) {
                clearTimeout(searchTimeout);
            }

            if (query.length < 2) {
                hidecompareSearchResults();
                return;
            }

            // Debounce search
            searchTimeout = setTimeout(() => {
                performSearch(query);
            }, 300);
        });

        clearSearchBtn.addEventListener('click', function() {
            productSearchInput.value = '';
            clearSearchBtn.style.display = 'none';
            hidecompareSearchResults();
            productSearchInput.focus();
        });

        function performSearch(query) {
            showcompareSearchLoading();

            fetch(`{{ route('user.dashboard.wishlist.compare.search') }}?q=${encodeURIComponent(query)}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    hidecompareSearchLoading();

                    if (data.products.length === 0) {
                        showNoResults();
                    } else {
                        rendercompareSearchResults(data.products, data.compare_count);
                    }
                })
                .catch(error => {
                    console.error('Search error:', error);
                    hidecompareSearchLoading();
                    showNoResults();
                });
        }

        function showcompareSearchLoading() {
            compareSearchResults.style.display = 'block';
            compareSearchLoading.style.display = 'flex';
            compareSearchResultsList.innerHTML = '';
            compareSearchNoResults.style.display = 'none';
        }

        function hidecompareSearchLoading() {
            compareSearchLoading.style.display = 'none';
        }

        function showNoResults() {
            compareSearchResults.style.display = 'block';
            compareSearchNoResults.style.display = 'flex';
            compareSearchResultsList.innerHTML = '';
        }

        function hidecompareSearchResults() {
            compareSearchResults.style.display = 'none';
            compareSearchResultsList.innerHTML = '';
            compareSearchNoResults.style.display = 'none';
        }

        function rendercompareSearchResults(products, currentCompareCount) {
            compareCount = currentCompareCount;
            compareSearchNoResults.style.display = 'none';

            let html = '';
            products.forEach(product => {
                const isAdded = product.in_compare;
                const canAdd = !isAdded && compareCount < MAX_COMPARE;

                html += `
                    <div class="cmp-search-result-item ${isAdded ? 'is-added' : ''}" data-product-id="${product.id}">
                        <div class="cmp-search-result-image">
                            <img src="${product.thumbnail_url}" alt="${product.name}">
                        </div>
                        <div class="cmp-search-result-info">
                            <h4 class="cmp-search-result-name">${product.name}</h4>
                            <div class="cmp-search-result-meta">
                                <span class="cmp-search-result-price">${product.formatted_price}</span>
                                ${product.category ? `<span class="cmp-search-result-category">${product.category}</span>` : ''}
                            </div>
                        </div>
                        <div class="cmp-search-result-action">
                            ${isAdded 
                                ? `<button class="cmp-search-result-btn cmp-search-result-btn-added" onclick="removeFromCompareSearch(${product.id}, this)">
                                        <i data-lucide="check" width="14" height="14"></i>
                                        Added
                                       </button>`
                                : `<button class="cmp-search-result-btn cmp-search-result-btn-add" 
                                        onclick="addFromSearch(${product.id}, this)"
                                        ${!canAdd ? 'disabled' : ''}>
                                        <i data-lucide="plus" width="14" height="14"></i>
                                        ${canAdd ? 'Add' : 'Max 4'}
                                       </button>`
                            }
                        </div>
                    </div>
                `;
            });
            
            compareSearchResultsList.innerHTML = html;
            compareSearchResults.style.display = 'block';

            // Reinitialize Lucide icons
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        }

        function addFromSearch(productId, btn) {
            btn.disabled = true;
            btn.innerHTML = '<div class="cmp-spinner" style="width:14px;height:14px;border-width:2px;"></div>';

            fetch('{{ route('user.dashboard.wishlist.compare.add') }}', {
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
                        showNotification('success', data.message);
                        setTimeout(() => location.reload(), 500);
                    } else {
                        showNotification('error', data.message);
                        btn.disabled = false;
                        btn.innerHTML = '<i data-lucide="plus" width="14" height="14"></i> Add';
                        if (typeof lucide !== 'undefined') lucide.createIcons();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('error', 'Failed to add to comparison');
                    btn.disabled = false;
                    btn.innerHTML = '<i data-lucide="plus" width="14" height="14"></i> Add';
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                });
        }

        function removeFromCompareSearch(productId, btn) {
            btn.disabled = true;

            fetch('{{ route('user.dashboard.wishlist.compare.remove') }}', {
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
                        showNotification('success', data.message);
                        location.reload();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    btn.disabled = false;
                });
        }

        // Focus search input when clicking "Add Product" placeholder
        function focusSearch() {
            productSearchInput.focus();
            productSearchInput.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }

        // Close search results when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.cmp-search-container')) {
                hidecompareSearchResults();
            }
        });

        // Keep results open when clicking inside
        compareSearchResults.addEventListener('click', function(e) {
            e.stopPropagation();
        });

        // Add to compare
        function addToCompare(productId) {
            fetch('{{ route('user.dashboard.wishlist.compare.add') }}', {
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
                        showNotification('success', data.message);
                        setTimeout(() => location.reload(), 500);
                    } else {
                        showNotification('error', data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('error', 'Failed to add to comparison');
                });
        }

        // Remove from compare
        function removeFromCompare(productId) {
            fetch('{{ route('user.dashboard.wishlist.compare.remove') }}', {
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
                        showNotification('success', data.message);
                        location.reload();
                    } else {
                        showNotification('error', data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('error', 'Failed to remove from comparison');
                });
        }

        // Toggle compare product (for selector items)
        function toggleCompareProduct(productId, btn) {
            const isAdded = btn.classList.contains('cmp-selector-btn-remove');

            if (isAdded) {
                removeFromCompare(productId);
            } else {
                addToCompare(productId);
            }
        }

        // Clear all compare
        function clearAllCompare() {
            if (!confirm('Remove all products from comparison?')) return;

            fetch('{{ route('user.dashboard.wishlist.compare.clear') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('success', data.message);
                        location.reload();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }

        // Toggle expandable text
        function toggleExpand(btn) {
            const container = btn.parentElement;
            const fullText = container.querySelector('.cmp-full-text');

            if (fullText.style.display === 'none') {
                container.innerHTML = fullText.textContent +
                    '<button type="button" class="cmp-read-more" onclick="toggleExpand(this)">Show less</button>' +
                    '<span class="cmp-full-text" style="display: none;">' + fullText.textContent + '</span>';
            } else {
                location.reload();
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
            if (typeof lucide !== 'undefined') lucide.createIcons();

            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 5000);
        }

        // Close search on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                hidecompareSearchResults();
                productSearchInput.blur();
            }
        });

        // Re-initialize Lucide icons
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
@endpush
