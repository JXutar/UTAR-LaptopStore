@extends('layouts.app')

@section('title', 'Admin – All Orders')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">
                <i class="bi bi-receipt me-2 text-primary"></i>All Orders
            </h3>
            <p class="text-muted small mb-0">Manage and update customer orders</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to Products
        </a>
    </div>

    {{-- Stats row --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['pending',    'bg-warning bg-opacity-25 text-warning',   'bi-clock',       'Pending'],
            ['processing', 'bg-info bg-opacity-25 text-info',         'bi-gear',        'Processing'],
            ['shipped',    'bg-primary bg-opacity-25 text-primary',   'bi-truck',       'Shipped'],
            ['delivered',  'bg-success bg-opacity-25 text-success',   'bi-check-circle','Delivered'],
        ] as [$status, $cls, $icon, $label])
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center py-3" style="border-radius:12px;">
                <div class="fw-bold fs-4 {{ $cls }} rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2"
                     style="width:48px;height:48px;">
                    <i class="bi {{ $icon }}"></i>
                </div>
                <div class="fw-bold fs-5">
                    {{ $orders->where('status', $status)->count() }}
                </div>
                <div class="text-muted small">{{ $label }}</div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Filter --}}
    <div class="card border-0 shadow-sm mb-4 p-3" style="border-radius:12px;">
        <form method="GET" action="{{ route('admin.orders.index') }}"
              class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Search Customer</label>
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Name or email…" value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>
                            {{ ucfirst($s) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm w-100">Reset</a>
            </div>
        </form>
    </div>

    {{-- Orders table --}}
    <div class="card border-0 shadow-sm" style="border-radius:12px; overflow:hidden;">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-dark">
                <tr>
                    <th class="ps-4">#</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th class="pe-4">Update Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse($orders as $order)
            @php
                $statusClass = [
                    'pending'    => 'status-pending',
                    'processing' => 'status-processing',
                    'shipped'    => 'status-shipped',
                    'delivered'  => 'status-delivered',
                    'cancelled'  => 'status-cancelled',
                ][$order->status] ?? '';
            @endphp
            <tr>
                <td class="ps-4 fw-semibold">#{{ $order->id }}</td>
                <td>
                    <div class="fw-semibold small">{{ $order->user->name }}</div>
                    <div class="text-muted" style="font-size:.75rem;">{{ $order->user->email }}</div>
                </td>
                <td class="text-muted small">{{ $order->created_at->format('d M Y') }}</td>
                <td>
                    <span class="badge bg-light text-dark border">
                        {{ $order->orderItems->count() }}
                    </span>
                </td>
                <td class="fw-semibold">RM {{ number_format($order->total_amount, 2) }}</td>
                <td>
                    <span class="status-badge {{ $statusClass }}">{{ ucfirst($order->status) }}</span>
                </td>
                <td class="pe-4">
                    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST"
                          class="d-flex gap-2">
                        @csrf @method('PATCH')
                        <select name="status" class="form-select form-select-sm" style="width:130px;">
                            @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
                                <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>
                                    {{ ucfirst($s) }}
                                </option>
                            @endforeach
                        </select>
                        <button class="btn btn-sm btn-primary">Save</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted py-5">
                    <i class="bi bi-inbox" style="font-size:2.5rem;display:block;margin-bottom:.5rem;"></i>
                    No orders found.
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $orders->links() }}
    </div>
</div>
@endsection
