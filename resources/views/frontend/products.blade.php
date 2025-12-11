@extends('frontend.layouts.app')

@section('title', 'Products')

@section('content')

    <!-- Page Header -->
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-primary">Our Products</h2>

            <a href="{{ url('/cart') }}" class="btn btn-outline-primary">
                View Cart
            </a>
        </div>

        <div class="row g-4">

            <!-- Loop Products Dynamically (Future Database Integration) -->
            @for($i = 1; $i <= 6; $i++)
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">

                        <!-- Image -->
                        <img src="https://via.placeholder.com/350x250?text=Product+{{ $i }}"
                             class="card-img-top" alt="Product">

                        <div class="card-body">

                            <!-- Name -->
                            <h5 class="card-title fw-bold">Product Name {{ $i }}</h5>

                            <!-- Price -->
                            <p class="card-text text-muted mb-2">
                                Price: <strong class="text-success">$ {{ 10 * $i }}</strong>
                            </p>

                            <!-- Add to Cart -->
                            <form action="{{ route('cart.add')}}" method="POST">
                            @csrf
                                <button class="btn btn-primary w-100">
                                    Add to Cart
                                </button>
                                {{-- <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" class="btn btn-primary btn-sm">Add to Cart</button> --}}
                            </form>
                            {{-- <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                    Add to Cart
                                </button>
                            </form> --}}

                        </div>
                    </div>
                </div>
            @endfor

        </div>
    </div>

@endsection
