@extends('user.layouts.app')

@section('title', 'Home')
@section('page-title', 'Home')

@section('content')
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="hero-slider">
            <div class="hero-content">
                <img src="assets/hero-image.png" alt="Hero Image" style="width: 100%; height: auto;">
            </div>
            <button class="slider-arrow prev">
                <i data-lucide="chevron-left" width="24" height="24"></i>
            </button>
            <button class="slider-arrow next">
                <i data-lucide="chevron-right" width="24" height="24"></i>
            </button>
            <div class="slider-dots">
                <span class="dot"></span>
                <span class="dot"></span>
                <span class="dot active"></span>
                <span class="dot"></span>
                <span class="dot"></span>
            </div>
        </div>
    </div>

    <!-- Cards Section -->
    <div class="cards-section">
        <div class="card">
            <div class="card-content">
                <div class="card-label">Maximum benefit</div>
                <div class="card-title">Now on AIYMAN<br>Market</div>
            </div>
            <div class="card-image">
                <img src="assets/sample-seller.png" alt="Sample" srcset="">
            </div>
        </div>
        <div class="card">
            <div class="card-content">
                <div class="card-label">Maximum benefit</div>
                <div class="card-title">Top selling</div>
            </div>
            <div class="card-image">
                <img src="assets/sample-seller.png" alt="Sample" srcset="">
            </div>
        </div>
        <div class="card">
            <div class="card-content">
                <div class="card-label">Maximum benefit</div>
                <div class="card-title">Now on AIYMAN<br>Market</div>
            </div>
            <div class="card-image">
                <img src="assets/sample-seller.png" alt="Sample" srcset="">
            </div>
        </div>
    </div>

    {{-- Top Selling Products Section --}}
    <div class="top-selling-section">
        <h2 class="section-title-home">Top selling</h2>
        <div class="products-grid">
            @foreach ($topSellingProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </div>

    {{-- Discount Section --}}
    <div class="top-selling-section">
        <h2 class="section-title-home">Discounts</h2>
        <div class="products-grid">
            @foreach ($discountedProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Slider functionality
        const dots = document.querySelectorAll('.dot');
        const prevBtn = document.querySelector('.slider-arrow.prev');
        const nextBtn = document.querySelector('.slider-arrow.next');
        let currentSlide = 2;

        function updateSlider(index) {
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentSlide = index;
                updateSlider(currentSlide);
            });
        });

        prevBtn.addEventListener('click', () => {
            currentSlide = (currentSlide - 1 + dots.length) % dots.length;
            updateSlider(currentSlide);
        });

        nextBtn.addEventListener('click', () => {
            currentSlide = (currentSlide + 1) % dots.length;
            updateSlider(currentSlide);
        });
    </script>
@endpush
