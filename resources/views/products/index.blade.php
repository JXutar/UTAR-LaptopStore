@extends('layouts.app')

@section('title', 'Shop Laptops')

@section('content')
<div class="container py-4">

    {{-- ── Page header ── --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Laptop Store</h2>
            <p class="text-muted small mb-0">{{ $products->total() }} products found</p>
        </div>
        {{-- Sort --}}
        <form method="GET" action="{{ route('products.index') }}" id="sortForm">
            @foreach(request()->except('sort') as $key => $val)
                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
            @endforeach
            <select name="sort" class="form-select form-select-sm" style="width:auto;" onchange="document.getElementById('sortForm').submit()">
                <option value="" {{ !request('sort') ? 'selected' : '' }}>Sort: Default</option>
                <option value="price_asc"  {{ request('sort') == 'price_asc'  ? 'selected' : '' }}>Price: Low → High</option>
                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High → Low</option>
                <option value="newest"     {{ request('sort') == 'newest'     ? 'selected' : '' }}>Newest First</option>
                <option value="name_asc"   {{ request('sort') == 'name_asc'   ? 'selected' : '' }}>Name A–Z</option>
            </select>
        </form>
    </div>

    <div class="row g-4">

        {{-- ── Sidebar / Filters ── --}}
        <div class="col-md-3 col-lg-2">
            <div class="filter-card p-3 sticky-top" style="top:80px;">
                <h6 class="fw-bold mb-3"><i class="bi bi-sliders me-2 text-primary"></i>Filters</h6>

                <form method="GET" action="{{ route('products.index') }}" id="filterForm">

                    {{-- Search --}}
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Search</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" name="search" class="form-control border-start-0 ps-0"
                                   placeholder="Name or brand…"
                                   value="{{ request('search') }}">
                        </div>
                    </div>

                    {{-- Category --}}
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Category</label>
                        <select name="category" class="form-select form-select-sm">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                        {{ request('category') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Price Range --}}
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Price Range (RM)</label>
                        <div class="d-flex gap-1">
                            <input type="number" name="price_min" class="form-control form-control-sm"
                                   placeholder="Min" value="{{ request('price_min') }}" min="0">
                            <span class="align-self-center text-muted">–</span>
                            <input type="number" name="price_max" class="form-control form-control-sm"
                                   placeholder="Max" value="{{ request('price_max') }}" min="0">
                        </div>
                    </div>

                    {{-- RAM --}}
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Min RAM (GB)</label>
                        <select name="ram" class="form-select form-select-sm">
                            <option value="">Any</option>
                            @foreach([4, 8, 16, 32, 64] as $r)
                                <option value="{{ $r }}" {{ request('ram') == $r ? 'selected' : '' }}>
                                    {{ $r }} GB+
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- In Stock only --}}
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="in_stock" id="inStock"
                                   value="1" {{ request('in_stock') ? 'checked' : '' }}>
                            <label class="form-check-label small" for="inStock">In Stock Only</label>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">Apply Filters</button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                            Reset
                        </a>
                    </div>

                    {{-- Keep sort across filter submit --}}
                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif
                </form>
            </div>
        </div>

        {{-- ── Product Grid ── --}}
        <div class="col-md-9 col-lg-10">

            {{-- Active filters display --}}
            @if(request()->hasAny(['search','category','price_min','price_max','ram','in_stock']))
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="text-muted small align-self-center">Active filters:</span>
                @if(request('search'))
                    <span class="badge bg-light text-dark border">
                        Search: "{{ request('search') }}"
                        <a href="{{ request()->fullUrlWithoutQuery('search') }}" class="text-muted ms-1">×</a>
                    </span>
                @endif
                @if(request('category'))
                    @php $catName = $categories->firstWhere('id', request('category'))?->name ?? ''; @endphp
                    <span class="badge bg-light text-dark border">
                        Category: {{ $catName }}
                        <a href="{{ request()->fullUrlWithoutQuery('category') }}" class="text-muted ms-1">×</a>
                    </span>
                @endif
                @if(request('price_min') || request('price_max'))
                    <span class="badge bg-light text-dark border">
                        Price: RM{{ request('price_min', '0') }} – RM{{ request('price_max', '∞') }}
                    </span>
                @endif
                @if(request('ram'))
                    <span class="badge bg-light text-dark border">RAM: {{ request('ram') }}GB+</span>
                @endif
                @if(request('in_stock'))
                    <span class="badge bg-success text-white">In Stock Only</span>
                @endif
            </div>
            @endif

            @if($products->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-search" style="font-size:4rem;color:#dee2e6;"></i>
                    <h5 class="mt-3 text-muted">No laptops found</h5>
                    <p class="text-muted">Try adjusting your filters.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Clear All Filters</a>
                </div>
            @else
                <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-4">
                    @foreach($products as $product)
                    <div class="col">
                        <div class="card product-card h-100">
                            @if($product->image_path)
                                @php
                                    $imgSrc = strpos($product->image_path, '/images/') === 0
                                        ? $product->image_path // use relative path to avoid host mismatch
                                        : Storage::url($product->image_path);
                                @endphp
                                <img src="{{ $imgSrc }}" class="card-img-top" alt="{{ $product->name }}">
                            @else
                                <div class="img-placeholder">
                                    <i class="bi bi-laptop"></i>
                                </div>
                            @endif

                            @if($product->stock == 0)
                                <div class="position-absolute top-0 start-0 m-2">
                                    <span class="badge bg-danger">Out of Stock</span>
                                </div>
                            @elseif($product->stock <= 5)
                                <div class="position-absolute top-0 start-0 m-2">
                                    <span class="badge bg-warning text-dark">Low Stock</span>
                                </div>
                            @endif

                            <div class="card-body">
                                <span class="badge-category mb-2 d-inline-block">
                                    {{ $product->category->name }}
                                </span>
                                <h6 class="fw-bold mb-1">{{ $product->brand }} {{ $product->model }}</h6>
                                <p class="text-muted small mb-2 text-truncate" title="{{ $product->description }}">
                                    {{ $product->description }}
                                </p>

                                {{-- Quick specs --}}
                                <div class="d-flex flex-wrap gap-1 mb-2">
                                    @if($product->ram_gb)
                                        <span class="badge bg-light text-dark border" style="font-size:.65rem;">
                                            <i class="bi bi-memory"></i> {{ $product->ram_gb }}GB RAM
                                        </span>
                                    @endif
                                    @if($product->storage)
                                        <span class="badge bg-light text-dark border" style="font-size:.65rem;">
                                            <i class="bi bi-device-hdd"></i> {{ $product->storage }}
                                        </span>
                                    @endif
                                    @if($product->screen_size)
                                        <span class="badge bg-light text-dark border" style="font-size:.65rem;">
                                            <i class="bi bi-display"></i> {{ $product->screen_size }}"
                                        </span>
                                    @endif
                                </div>

                                <div class="price-tag">RM {{ number_format($product->price, 2) }}</div>
                            </div>

                            <div class="card-footer d-flex gap-2">
                                <a href="{{ route('products.show', $product) }}"
                                   class="btn btn-outline-primary btn-sm flex-shrink-0">
                                    <i class="bi bi-eye"></i> View
                                </a>
                                @if($product->stock > 0)
                                <form action="{{ route('cart.add', $product) }}" method="POST"
                                      class="d-flex gap-1 flex-grow-1">
                                    @csrf
                                    <input type="number" name="quantity" value="1"
                                           min="1" max="{{ $product->stock }}"
                                           class="form-control form-control-sm" style="width:65px;">
                                    <button class="btn btn-success btn-sm flex-grow-1">
                                        <i class="bi bi-cart-plus"></i> Add
                                    </button>
                                </form>
                                @else
                                    <button class="btn btn-secondary btn-sm flex-grow-1" disabled>
                                        Out of Stock
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-4 d-flex justify-content-center">
                    {{ $products->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
