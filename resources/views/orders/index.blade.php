@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4"><i class="bi bi-bag-check me-2"></i>My Orders</h2>

    @if($orders->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-bag-x" style="font-size:5rem; color:#dee2e6;"></i>
            <h4 class="mt-4 text-muted">No orders yet</h4>
            <p class="text-muted">When you place an order, it will appear here.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary mt-2">
                <i class="bi bi-grid me-2"></i>Start Shopping
            </a>
        </div>
    @else
        <div class="card border-0 shadow-sm" style="border-radius:12px; overflow:hidden;">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4">Order #</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="pe-4"></th>
                    </tr>
                </thead>
                <tbody>
                @foreach($orders as $order)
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
                <tr>
                    <td class="ps-4 fw-semibold">#{{ $order->id }}</td>
                    <td class="text-muted small">{{ $order->created_at->format('d M Y') }}</td>
                    <td>
                        <span class="badge bg-light text-dark border">
                            {{ $order->orderItems->count() }} item(s)
                        </span>
                    </td>
                    <td class="fw-semibold">RM {{ number_format($order->total_amount, 2) }}</td>
                    <td>
                        <span class="status-badge {{ $statusClass }}">
                            <i class="bi {{ $statusIcon }} me-1"></i>
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="pe-4">
                        <a href="{{ route('orders.show', $order) }}"
                           class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye me-1"></i>View
                        </a>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
