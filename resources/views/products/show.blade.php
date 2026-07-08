@extends('layouts.app')

@section('title', $product->brand . ' ' . $product->model)

@section('content')
<div class="container py-4">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Shop</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('products.index', ['category' => $product->category_id]) }}">
                    {{ $product->category->name }}
                </a>
            </li>
            <li class="breadcrumb-item active">{{ $product->brand }} {{ $product->model }}</li>
        </ol>
    </nav>

    <div class="row g-5">

        {{-- ── Left: Image ── --}}
        <div class="col-md-5">
            @if($product->image_path)
                @php
                    $imgSrc = strpos($product->image_path, '/images/') === 0
                        ? $product->image_path // use relative path so browser origin matches
                        : Storage::url($product->image_path);
                @endphp
                <img src="{{ $imgSrc }}"
                     class="img-fluid rounded-3 shadow-sm w-100"
                     style="max-height:420px; object-fit:cover;"
                     alt="{{ $product->name }}">
            @else
                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center"
                     style="height:380px;">
                    <i class="bi bi-laptop" style="font-size:6rem; color:#adb5bd;"></i>
                </div>
            @endif

            {{-- Trust badges --}}
            <div class="row g-2 mt-3 text-center">
                @foreach([
                    ['bi-shield-check','Warranty'],
                    ['bi-truck','Fast Ship'],
                    ['bi-arrow-counterclockwise','14-day Return'],
                    ['bi-headset','Support'],
                ] as [$icon, $label])
                <div class="col-3">
                    <div class="bg-light rounded-3 py-2 px-1">
                        <i class="bi {{ $icon }} text-primary d-block mb-1"></i>
                        <span class="small" style="font-size:.65rem;">{{ $label }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ── Right: Info ── --}}
        <div class="col-md-7">
            <span class="badge-category mb-2 d-inline-block">{{ $product->category->name }}</span>
            <h1 class="fw-bold mb-1" style="font-size:1.75rem;">
                {{ $product->brand }} {{ $product->model }}
            </h1>
            <p class="text-muted mb-3">{{ $product->name }}</p>

            {{-- Stock status --}}
            @if($product->stock > 10)
                <span class="badge bg-success mb-3">
                    <i class="bi bi-check-circle me-1"></i> In Stock ({{ $product->stock }} available)
                </span>
            @elseif($product->stock > 0)
                <span class="badge bg-warning text-dark mb-3">
                    <i class="bi bi-exclamation-circle me-1"></i> Low Stock — only {{ $product->stock }} left!
                </span>
            @else
                <span class="badge bg-danger mb-3">
                    <i class="bi bi-x-circle me-1"></i> Out of Stock
                </span>
            @endif

            <div class="price-tag mb-3" style="font-size:2rem;">
                RM {{ number_format($product->price, 2) }}
            </div>

            @if($product->description)
                <p class="text-secondary mb-4">{{ $product->description }}</p>
            @endif

            {{-- Add to Cart --}}
            @if($product->stock > 0)
            <form action="{{ route('cart.add', $product) }}" method="POST">
                @csrf
                <div class="d-flex gap-3 align-items-center mb-4">
                    <div style="width:120px;">
                        <label class="form-label small fw-semibold">Quantity</label>
                        <input type="number" name="quantity" value="1"
                               min="1" max="{{ $product->stock }}"
                               class="form-control text-center">
                    </div>
                    <div class="flex-grow-1 align-self-end">
                        <button class="btn btn-success w-100 py-2">
                            <i class="bi bi-cart-plus me-2"></i>Add to Cart
                        </button>
                    </div>
                </div>
            </form>
            @else
            <button class="btn btn-secondary w-100 py-2 mb-4" disabled>
                <i class="bi bi-x-circle me-2"></i>Out of Stock
            </button>
            @endif

            {{-- Specifications --}}
            <h5 class="fw-bold mb-3 border-bottom pb-2">
                <i class="bi bi-cpu me-2 text-primary"></i>Specifications
            </h5>
            <table class="table table-sm table-hover">
                <tbody>
                    @if($product->cpu)
                    <tr>
                        <th class="text-muted fw-semibold" style="width:35%">Processor</th>
                        <td>{{ $product->cpu }}</td>
                    </tr>
                    @endif
                    @if($product->gpu)
                    <tr>
                        <th class="text-muted fw-semibold">Graphics</th>
                        <td>{{ $product->gpu }}</td>
                    </tr>
                    @endif
                    @if($product->ram_gb)
                    <tr>
                        <th class="text-muted fw-semibold">Memory (RAM)</th>
                        <td>{{ $product->ram_gb }} GB</td>
                    </tr>
                    @endif
                    @if($product->storage)
                    <tr>
                        <th class="text-muted fw-semibold">Storage</th>
                        <td>{{ $product->storage }}</td>
                    </tr>
                    @endif
                    @if($product->screen_size)
                    <tr>
                        <th class="text-muted fw-semibold">Display</th>
                        <td>{{ $product->screen_size }}"</td>
                    </tr>
                    @endif
                    @if($product->os)
                    <tr>
                        <th class="text-muted fw-semibold">Operating System</th>
                        <td>{{ $product->os }}</td>
                    </tr>
                    @endif
                    <tr>
                        <th class="text-muted fw-semibold">Brand</th>
                        <td>{{ $product->brand }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">Category</th>
                        <td>{{ $product->category->name }}</td>
                    </tr>
                </tbody>
            </table>

            {{-- Extra specs if any --}}
            @if($product->extra_specs)
                @foreach($product->extra_specs as $key => $val)
                <span class="badge bg-light text-dark border me-1 mb-1">
                    {{ ucfirst($key) }}: {{ $val }}
                </span>
                @endforeach
            @endif
        </div>
    </div>

    {{-- ── Related Products ── --}}
    @if($related->count() > 0)
    <hr class="my-5">
    <h4 class="section-title mb-4">You May Also Like</h4>
    <div class="row row-cols-2 row-cols-md-4 g-4">
        @foreach($related as $rel)
        <div class="col">
            <div class="card product-card h-100">
                @if($rel->image_path)
                    @php
                        $relSrc = strpos($rel->image_path, '/images/') === 0
                            ? $rel->image_path
                            : Storage::url($rel->image_path);
                    @endphp
                    <img src="{{ $relSrc }}" class="card-img-top"
                         alt="{{ $rel->name }}">
                @else
                    <div class="img-placeholder"><i class="bi bi-laptop"></i></div>
                @endif
                <div class="card-body">
                    <h6 class="fw-bold mb-0 small">{{ $rel->brand }} {{ $rel->model }}</h6>
                    <div class="price-tag" style="font-size:1rem;">
                        RM {{ number_format($rel->price, 2) }}
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('products.show', $rel) }}"
                       class="btn btn-outline-primary btn-sm w-100">View</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

</div>
@endsection
