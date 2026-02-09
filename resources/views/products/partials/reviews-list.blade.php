@foreach ($reviews as $review)
    @include('products.partials.review-card', ['review' => $review])
@endforeach
