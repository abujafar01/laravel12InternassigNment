@extends('layouts.app')

@section('title', 'Home')

@section('content')

    <!-- Hero Section -->
    <div class="container mt-4">
        <div class="p-5 text-center bg-light rounded-3 shadow-sm">
            <h1 class="fw-bold text-primary">Welcome to MyShop</h1>
            <p class="lead mt-2">
                Find your best products here at affordable prices.
            </p>
            <a href="{{ url('/products') }}" class="btn btn-primary btn-lg mt-3">
                Shop Now
            </a>
        </div>
    </div>

    <!-- Features Section -->
    <div class="container mt-5">
        <h3 class="fw-bold mb-4">Why Choose Us?</h3>
        <div class="row g-4">

            <div class="col-md-4">
                <div class="card text-center p-3 shadow-sm">
                    <h4 class="fw-bold">Quality Products</h4>
                    <p class="text-muted">We deliver best and premium quality items.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-center p-3 shadow-sm">
                    <h4 class="fw-bold">Best Price</h4>
                    <p class="text-muted">Affordable prices for everyone.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-center p-3 shadow-sm">
                    <h4 class="fw-bold">Fast Delivery</h4>
                    <p class="text-muted">Get your product delivered at doorstep quickly.</p>
                </div>
            </div>

        </div>
    </div>

@endsection
