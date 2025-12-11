@extends('frontend.layouts.app')

@section('title', 'Shopping Cart')

@section('content')

<div class="container mt-4">
    <h2 class="fw-bold text-primary mb-4">Your Shopping Cart</h2>

    @if(session('cart') && count(session('cart')) > 0)
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th>Image</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach(session('cart') as $id => $product)
                    @php
                        $subtotal = $product['price'] * $product['quantity'];
                        $total += $subtotal;
                    @endphp
                    <tr>
                        <td>{{ $product['name'] }}</td>
                        <td>
                            <img src="{{ asset('uploads/products/' . $product['image']) }}" width="70" alt="{{ $product['name'] }}">
                        </td>
                        <td>৳ {{ $product['price'] }}</td>
                        <td>
                            <form action="{{ route('cart.update') }}" method="POST" class="d-flex align-items-center">
                                @csrf
                                <input type="hidden" name="id" value="{{ $id }}">
                                <input type="number" name="quantity" value="{{ $product['quantity'] }}" class="form-control me-2" style="width:70px;">
                                <button class="btn btn-sm btn-success">Update</button>
                            </form>
                        </td>
                        <td>৳ {{ $subtotal }}</td>
                        <td>
                            <form action="{{ route('cart.remove') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $id }}">
                                <button class="btn btn-sm btn-danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-end">
            <h4>Total: <span class="text-success">৳ {{ $total }}</span></h4>
        </div>

        <div class="d-flex justify-content-end mt-3">
            <a href="{{ url('/checkout') }}" class="btn btn-primary btn-lg">Proceed to Checkout</a>
        </div>

    @else
        <div class="alert alert-info">
            Your cart is empty. <a href="{{ url('/products') }}">Shop now!</a>
        </div>
    @endif

</div>

@endsection
