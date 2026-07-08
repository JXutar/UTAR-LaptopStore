@extends('layouts.app')

@section('title', 'Order #' . $order->id)

@section('content')
<div class="container py-4" style="max-width:800px;">

    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm mb-4">
        <i class="bi bi-arrow-left me-1"></i>Back to My Orders
    </a>

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h3 class="fw-bold mb-1">Order #{{ $order->id }}</h3>
            <p class="text-muted small mb-0">
                <i class="bi bi-calendar3 me-1"></i>
                Placed on {{ $order->created_at->format('d M Y, h:i A') }}
            </p>
        </div>
        @php
            $statusClass = [
                'pending'    => 'status-pending',
                'processing' => 'status-processing',
                'shipped'    => 'status-shipped',
                'delivered'  => 'status-delivered',
                'cancelled'  => 'status-cancelled',
            ][$order->status] ?? '';
            $statusIcon = [
                'pending'    => 'bi-clock',
                'processing' => 'bi-gear',
                'shipped'    => 'bi-truck',
                'delivered'  => 'bi-check-circle',
                'cancelled'  => 'bi-x-circle',
            ][$order->status] ?? 'bi-circle';
        @endphp
        <span class="status-badge {{ $statusClass }} fs-6 px-3 py-2">
            <i class="bi {{ $statusIcon }} me-2"></i>{{ ucfirst($order->status) }}
        </span>
    </div>

    {{-- Order Status Timeline --}}
    @if($order->status !== 'cancelled')
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body px-4 py-4">
            <div class="d-flex justify-content-between">
                @foreach([
                    ['pending',    'bi-clock',         'Order Placed'],
                    ['processing', 'bi-gear',          'Processing'],
                    ['shipped',    'bi-truck',         'Shipped'],
                    ['delivered',  'bi-check-circle',  'Delivered'],
                ] as $i => [$step, $icon, $label])
                @php
                    $statuses = ['pending','processing','shipped','delivered'];
                    $currentIdx = array_search($order->status, $statuses);
                    $stepIdx = array_search($step, $statuses);
                    $isDone   = $stepIdx <= $currentIdx;
                    $isCurrent = $step === $order->status;
                @endphp
                <div class="text-center flex-grow-1 position-relative">
                    @if($i > 0)
                    <div class="position-absolute" style="top:18px;left:-50%;right:50%;height:2px;background:{{ $isDone ? '#198754' : '#dee2e6' }};z-index:0;"></div>
                    @endif
                    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto position-relative"
                         style="width:38px;height:38px;z-index:1;
                                background:{{ $isDone ? '#198754' : '#f8f9fa' }};
                                border:2px solid {{ $isDone ? '#198754' : '#dee2e6' }};
                                color:{{ $isDone ? '#fff' : '#adb5bd' }};">
                        <i class="bi {{ $icon }}"></i>
                    </div>
                    <div class="small mt-2 {{ $isCurrent ? 'fw-bold text-success' : ($isDone ? 'text-success' : 'text-muted') }}">
                        {{ $label }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Items --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px; overflow:hidden;">
        <div class="card-header bg-white fw-bold border-bottom py-3 ps-4">
            <i class="bi bi-bag me-2 text-primary"></i>Items Ordered
        </div>
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Product</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end pe-4">Subtotal</th>
                </tr>
            </thead>
            <tbody>
            @foreach($order->orderItems as $item)
            <tr>
                <td class="ps-4 py-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-light rounded-2 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:46px;height:46px;">
                            <i class="bi bi-laptop text-muted"></i>
                        </div>
                        <div>
                            <a href="{{ route('products.show', $item->product) }}"
                               class="fw-semibold text-dark text-decoration-none">
                                {{ $item->product->brand }} {{ $item->product->name }}
                            </a>
                            <div class="text-muted small">
                                RM {{ number_format($item->subtotal / $item->quantity, 2) }} each
                            </div>
                        </div>
                    </div>
                </td>
                <td class="text-center">{{ $item->quantity }}</td>
                <td class="text-end pe-4 fw-semibold">RM {{ number_format($item->subtotal, 2) }}</td>
            </tr>
            @endforeach
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <td colspan="2" class="text-end fw-bold ps-4 py-3">Order Total</td>
                    <td class="text-end pe-4 fw-bold text-primary fs-5 py-3">
                        RM {{ number_format($order->total_amount, 2) }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    {{-- Customer Info --}}
    <div class="card border-0 shadow-sm" style="border-radius:12px;">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-person me-2 text-primary"></i>Customer Details</h6>
            <div class="row">
                <div class="col-sm-6">
                    <p class="mb-1 text-muted small">Name</p>
                    <p class="fw-semibold">{{ $order->user->name }}</p>
                </div>
                <div class="col-sm-6">
                    <p class="mb-1 text-muted small">Email</p>
                    <p class="fw-semibold">{{ $order->user->email }}</p>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
