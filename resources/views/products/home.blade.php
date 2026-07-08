@extends('layouts.app')

@section('title', 'Home')

@section('content')

{{-- ══ Hero ══ --}}
<section class="hero-section">
    <div class="container">
        <div class="row align-items-stretch gy-5">
            <div class="col-lg-6">
                <div class="hero-text">
                    <div class="badge-pill"><i class="bi bi-stars me-1"></i> Malaysia's Laptop Hub</div>
                    <h1 class="mb-4">Find Your Perfect <br><span style="color:#6ea8fe;">Laptop</span></h1>
                    <p class="lead mb-5">
                        Browse hundreds of laptops across all budgets — gaming rigs, ultrabooks,
                        workstations, and more. Fast delivery, genuine warranty.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg px-4">
                            <i class="bi bi-grid me-2"></i>Shop Now
                        </a>
                        @guest
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">
                            Create Account
                        </a>
                        @endguest
                    </div>
                </div>
            </div>
                <div class="col-lg-6 text-center d-none d-lg-block">
                    @php
                        $avifPath = public_path('images/dynamic.avif');
                        $jpgPath = public_path('images/dynamic.jpg');
                        $imgUrl = null;
                        $imgType = null;
                        if (file_exists($avifPath)) {
                            $imgUrl = asset('images/dynamic.avif');
                            $imgType = 'avif';
                        } elseif (file_exists($jpgPath)) {
                            $imgUrl = asset('images/dynamic.jpg');
                            $imgType = 'jpg';
                        }
                    @endphp

                    @if($imgUrl)
                        <div class="hero-visual" style="background-image: url('{{ $imgUrl }}');"class="float-end"></div>
                    @else
                        <i class="bi bi-laptop" style="font-size:10rem; color:rgba(255,255,255,.08);"></i>
                    @endif
                </div>
        </div>
    </div>
</section>

{{-- ══ Stats bar ══ --}}
<div class="bg-white border-bottom py-3 shadow-sm">
    <div class="container">
        <div class="row text-center gy-2">
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-5 text-primary">{{ $productCount }}+</div>
                <div class="small text-muted">Laptops</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-5 text-primary">{{ $categoryCount }}</div>
                <div class="small text-muted">Categories</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-5 text-primary">{{ $orderCount }}+</div>
                <div class="small text-muted">Orders Placed</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-5 text-primary">Free</div>
                <div class="small text-muted">Delivery*</div>
            </div>
        </div>
    </div>
</div>

{{-- ══ Shop by Category ══ --}}
<section class="py-5">
    <div class="container">
        <h2 class="section-title mb-4">Shop by Category</h2>
        <div class="row g-3">
            @forelse($categories as $cat)
            <div class="col-6 col-md-3">
                <a href="{{ route('products.index', ['category' => $cat->id]) }}"
                   class="text-decoration-none">
                    @php
                     

                        $slug = \Illuminate\Support\Str::slug($cat->name);
                        $candidates = [
                            'images/categories/' . $slug . '.jpg',
                            'images/' . $slug . '.jpg',
                            'images/' . $cat->name . ' Laptop.jpg',
                            'images/' . $cat->name . '.jpg',
                        ];

                        $bgValue = "linear-gradient(135deg, rgba(110,168,254,0.95), rgba(138,148,255,0.95))";
                        foreach ($candidates as $p) {
                            if (file_exists(public_path($p))) {
                                $bgValue = "url('" . asset($p) . "')";
                                break;
                            }
                        }
                    @endphp
                    <div class="card border-0 shadow-sm text-center p-0 h-100 text-white" style="border-radius:12px; transition:.2s; background-size:cover; background-position:center; background-image: {!! $bgValue !!};"
                         onmouseover="this.style.transform='translateY(-3px)'"
                         onmouseout="this.style.transform=''">
                        <div style="background:rgba(0,0,0,0.45); padding:20px; border-radius:12px; height:100%; display:flex; flex-direction:column; justify-content:center;">
                            <div class="mb-2" style="font-size:2.2rem;">

                            </div>
                            <h6 class="fw-bold mb-1">{{ $cat->name }}</h6>
                            <p class="small mb-0" style="color:rgba(255,255,255,0.95);">{{ $cat->products_count }} laptops</p>
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <p class="text-muted">No categories yet.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- ══ Featured / Latest Products ══ --}}
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title mb-0">Latest Arrivals</h2>
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-sm">
                View All <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            @foreach($featured as $product)
            <div class="col">
                <div class="card product-card h-100">
                    @if($product->image_path)
                        @php
                            $p = ltrim($product->image_path, '/');
                            $src = str_starts_with($p, 'images/') ? '/' . $p : Storage::url($p);
                        @endphp
                        <img src="{{ $src }}"
                             class="card-img-top" alt="{{ $product->name }}">
                    @else
                        <div class="img-placeholder">
                            <i class="bi bi-laptop"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        <span class="badge-category mb-2 d-inline-block">{{ $product->category->name }}</span>
                        <h6 class="fw-bold mb-1">{{ $product->brand }} {{ $product->model }}</h6>
                        <p class="text-muted small mb-2 text-truncate">{{ $product->description }}</p>
                        <div class="price-tag">RM {{ number_format($product->price, 2) }}</div>
                    </div>
                    <div class="card-footer d-flex gap-2">
                        <a href="{{ route('products.show', $product) }}"
                           class="btn btn-outline-primary btn-sm flex-fill">View</a>
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="flex-fill">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button class="btn btn-success btn-sm w-100"
                                    {{ $product->stock == 0 ? 'disabled' : '' }}>
                                <i class="bi bi-cart-plus"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ══ Why Us ══ --}}
<section class="py-5">
    <div class="container">
        <h2 class="section-title mb-5 text-center" style="border-left:none; padding-left:0;">Why LaptopStore?</h2>
        <div class="row g-4 text-center">
            @foreach([
                ['bi-shield-check','Genuine Products','100% authentic laptops from authorised distributors with full warranty.'],
                ['bi-truck','Fast Delivery','Same-day dispatch for orders placed before 3PM on weekdays.'],
                ['bi-headset','Expert Support','Our tech team is available 7 days a week to help you choose.'],
                ['bi-arrow-counterclockwise','Easy Returns','14-day hassle-free returns on all eligible items.'],
            ] as [$icon, $title, $desc])
            <div class="col-md-3">
                <div class="bg-white border rounded-3 p-4 h-100 shadow-sm">
                    <i class="bi {{ $icon }} text-primary mb-3" style="font-size:2rem;"></i>
                    <h6 class="fw-bold">{{ $title }}</h6>
                    <p class="text-muted small mb-0">{{ $desc }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
