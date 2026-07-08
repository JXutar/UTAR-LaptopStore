@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container py-4" style="max-width:800px;">

    {{-- Progress stepper --}}
    <div class="d-flex align-items-center mb-5">
        <div class="text-center">
            <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center mx-auto"
                 style="width:36px;height:36px;font-size:.85rem;font-weight:700;">
                <i class="bi bi-check-lg"></i>
            </div>
            <div class="small mt-1 text-success fw-semibold">Cart</div>
        </div>
        <div class="flex-grow-1 border-top border-2 border-primary mx-2"></div>
        <div class="text-center">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto"
                 style="width:36px;height:36px;font-size:.85rem;font-weight:700;">2</div>
            <div class="small mt-1 text-primary fw-semibold">Review</div>
        </div>
        <div class="flex-grow-1 border-top mx-2" style="border-color:#dee2e6!important;"></div>
        <div class="text-center">
            <div class="rounded-circle bg-light text-muted d-flex align-items-center justify-content-center mx-auto"
                 style="width:36px;height:36px;font-size:.85rem;font-weight:700;border:2px solid #dee2e6;">3</div>
            <div class="small mt-1 text-muted">Confirmed</div>
        </div>
    </div>

    <h2 class="fw-bold mb-4">Review Your Order</h2>

    <div class="row g-4">
        {{-- Items --}}
        <div class="col-md-7">
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-header bg-white fw-bold border-bottom py-3 ps-4" style="border-radius:12px 12px 0 0;">
                    <i class="bi bi-bag me-2 text-primary"></i>Order Items
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Product</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end pe-4">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($cart as $id => $item)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="fw-semibold small">{{ $item['brand'] ?? '' }} {{ $item['name'] }}</div>
                                <div class="text-muted" style="font-size:.75rem;">RM {{ number_format($item['price'], 2) }} each</div>
                            </td>
                            <td class="text-center">{{ $item['quantity'] }}</td>
                            <td class="text-end pe-4 fw-semibold">
                                RM {{ number_format($item['price'] * $item['quantity'], 2) }}
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="2" class="text-end fw-bold ps-4">Total</td>
                                <td class="text-end pe-4 fw-bold text-primary fs-5">
                                    RM {{ number_format($total, 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Summary & Place Order --}}
        <div class="col-md-5">
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Shipping To</h6>
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label small">Full name</label>
                            <input type="text" name="shipping_name" value="{{ old('shipping_name', auth()->user()->name) }}" class="form-control form-control-sm @error('shipping_name') is-invalid @enderror">
                            @error('shipping_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">Phone</label>
                            <input type="text" name="shipping_phone" value="{{ old('shipping_phone') }}" class="form-control form-control-sm @error('shipping_phone') is-invalid @enderror">
                            @error('shipping_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">Address line 1</label>
                            <input type="text" name="shipping_address_line1" value="{{ old('shipping_address_line1') }}" class="form-control form-control-sm @error('shipping_address_line1') is-invalid @enderror">
                            @error('shipping_address_line1')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">Address line 2 (optional)</label>
                            <input type="text" name="shipping_address_line2" value="{{ old('shipping_address_line2') }}" class="form-control form-control-sm">
                        </div>

                        <div class="row gx-2">
                            <div class="col-6 mb-3">
                                <label class="form-label small">City</label>
                                <input type="text" name="shipping_city" value="{{ old('shipping_city') }}" class="form-control form-control-sm @error('shipping_city') is-invalid @enderror">
                                @error('shipping_city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label small">Postcode</label>
                                <input type="text" name="shipping_postcode" value="{{ old('shipping_postcode') }}" class="form-control form-control-sm @error('shipping_postcode') is-invalid @enderror">
                                @error('shipping_postcode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">State / Province</label>
                            <input type="text" name="shipping_state" value="{{ old('shipping_state') }}" class="form-control form-control-sm @error('shipping_state') is-invalid @enderror">
                            @error('shipping_state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">Country</label>
                            <input type="text" name="shipping_country" value="{{ old('shipping_country', 'Malaysia') }}" class="form-control form-control-sm @error('shipping_country') is-invalid @enderror">
                            @error('shipping_country')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                    <div class="d-flex justify-content-between mb-2 small text-muted">
                        <span>Subtotal</span>
                        <span>RM {{ number_format($total, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small text-muted">
                        <span>Shipping</span>
                        <span class="text-success">FREE</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold mb-4">
                        <span>Total</span>
                        <span class="text-primary">RM {{ number_format($total, 2) }}</span>
                    </div>

                        <button class="btn btn-primary w-100 py-2 fw-semibold">
                            <i class="bi bi-check-circle me-2"></i>Place Order
                        </button>
                    </form>

                    <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="bi bi-arrow-left me-1"></i>Back to Cart
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
