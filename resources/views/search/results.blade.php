@extends('user.layouts.app')

@section('title', $query ? "Search: {$query}" : 'Search')

@section('content')
    <div class="search-results-page">
        <div class="search-results-header">
            <h1>Search results for "{{ $query }}"</h1>
            <p>{{ $products->total() }} products found</p>
        </div>

        @if ($products->count() > 0)
            <div class="products-grid">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            {{ $products->withQueryString()->links() }}
        @else
            <div class="no-results">
                <i data-lucide="search-x" width="48" height="48"></i>
                <h2>No products found</h2>
                <p>Try different keywords or browse our categories</p>
                <p> <a href="{{ route('user.home') }}" class="btn-classic-primary">Back to Home</a></p>
            </div>
        @endif
    </div>
@endsection

@push('styles')
    <style>
        .search-results-page {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-content: center;
            align-items: center;
            gap: 10px;
            margin: 30px;
            padding: 30px;
        }

        .search-results-header {
            align-self: flex-start;
            margin-bottom: 20px;
        }

        .no-results {
            display: flex;
            flex-direction: column;
            align-items: baseline;
        }

        .btn-classic-primary {
            display: flex;
            padding: 0.75rem 1.5rem;
            background: #06d3db;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            margin-top:20px;
            text-decoration: none;
            transition: background 0.2s;
        }
    </style>
@endpush
