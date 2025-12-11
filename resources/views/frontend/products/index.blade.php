
@extends('frontend.layouts.app')

@section('content')
<div class="container my-5">

    <h2 class="text-center mb-4 fw-bold">Our Latest Products</h2>

    <div class="row g-4">
        @foreach($products as $product)
        <div class="col-md-3 col-sm-6">

            <div class="card shadow border-0 h-100">

                <!-- Product Image -->
                <a href="{{ url('product/'.$product->id) }}">
                    <img src="{{ asset('uploads/products/'.$product->image) }}"
                         class="card-img-top" style="height: 220px; object-fit: cover;">
                </a>

                <div class="card-body d-flex flex-column">

                    <!-- Name -->
                    <a href="{{ url('product/'.$product->id) }}"
                       class="text-dark text-decoration-none fw-semibold mb-2">
                        {{ $product->name }}
                    </a>

                    <!-- Price -->
                    <p class="mb-2">
                        <span class="text-danger fw-bold">৳{{ $product->selling_price }}</span>
                        @if($product->original_price > $product->selling_price)
                            <small class="text-muted text-decoration-line-through">
                                ৳{{ $product->original_price }}
                            </small>
                        @endif
                    </p>

                    <!-- Add Cart Button -->
                    <a href="{{ url('add-to-cart/'.$product->id) }}"
                       class="btn btn-primary btn-sm mt-auto">
                        🛒 Add to Cart
                    </a>
                </div>
            </div>

        </div>
        @endforeach
    </div>

</div>
@endsection

