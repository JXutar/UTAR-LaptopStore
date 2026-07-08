@extends('layouts.app')

@section('title', 'Your Cart')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4"><i class="bi bi-cart3 me-2"></i>Your Cart</h2>

    @if(empty($cart))
        {{-- Empty state --}}
        <div class="text-center py-5">
            <i class="bi bi-cart-x" style="font-size:5rem; color:#dee2e6;"></i>
            <h4 class="mt-4 text-muted">Your cart is empty</h4>
            <p class="text-muted">Looks like you haven't added anything yet.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary mt-2">
                <i class="bi bi-grid me-2"></i>Browse Laptops
            </a>
        </div>
    @else
        <div class="row g-4">
            {{-- ── Cart Items ── --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm" style="border-radius:12px;">
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 py-3">Product</th>
                                    <th class="text-center">Unit Price</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="pe-4"></th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($cart as $id => $item)
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-light rounded-2 d-flex align-items-center justify-content-center flex-shrink-0"
                                             style="width:52px;height:52px;">
                                            <i class="bi bi-laptop text-muted" style="font-size:1.4rem;"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $item['brand'] ?? '' }} {{ $item['name'] }}</div>
                                            <div class="text-muted small">SKU #{{ $id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center text-muted">
                                    RM {{ number_format($item['price'], 2) }}
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('cart.update', $id) }}" method="POST"
                                          class="d-flex align-items-center justify-content-center gap-1">
                                        @csrf @method('PATCH')
                                        <div class="input-group input-group-sm" style="width:110px;">
                                            <input type="number" name="quantity"
                                                   value="{{ $item['quantity'] }}" min="1"
                                                   class="form-control text-center"
                                                   onchange="this.form.submit()">
                                        </div>
                                    </form>
                                </td>
                                <td class="text-end fw-semibold text-primary">
                                    RM {{ number_format($item['price'] * $item['quantity'], 2) }}
                                </td>
                                <td class="pe-4">
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger border-0"
                                                title="Remove item">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-3">
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Continue Shopping
                    </a>
                    <form action="{{ route('cart.clear') }}" method="POST"
                          onsubmit="return confirm('Clear your entire cart?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-trash me-1"></i>Clear Cart
                        </button>
                    </form>
                </div>
            </div>

            {{-- ── Order Summary ── --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm sticky-top" style="border-radius:12px; top:80px;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Order Summary</h5>

                        <div class="d-flex justify-content-between mb-2 text-muted small">
                            <span>Subtotal ({{ collect($cart)->sum('quantity') }} items)</span>
                            <span>RM {{ number_format($total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 text-muted small">
                            <span>Shipping</span>
                            <span class="text-success fw-semibold">FREE</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 text-muted small">
                            <span>Tax (0%)</span>
                            <span>RM 0.00</span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                            <span>Total</span>
                            <span class="text-primary">RM {{ number_format($total, 2) }}</span>
                        </div>

                        @auth
                            <a href="{{ route('orders.checkout') }}" class="btn btn-primary w-100 py-2">
                                <i class="bi bi-lock me-2"></i>Proceed to Checkout
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary w-100 py-2">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login to Checkout
                            </a>
                            <p class="text-center text-muted small mt-2 mb-0">
                                No account? <a href="{{ route('register') }}">Register free</a>
                            </p>
                        @endauth

                        <div class="mt-3 text-center">
                            <i class="bi bi-shield-lock text-success me-1"></i>
                            <span class="small text-muted">Secure checkout</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
