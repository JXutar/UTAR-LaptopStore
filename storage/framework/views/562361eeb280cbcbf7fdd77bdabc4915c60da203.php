<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'LaptopStore'); ?> – LaptopStore</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ── Base ── */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            color: #212529;
        }
        html, body {
            height: 100%;
        }
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ── Navbar ── */
        .navbar { box-shadow: 0 2px 8px rgba(0,0,0,.25); }
        .navbar-brand {
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: -.3px;
            display: inline-flex;
            align-items: center;
            gap: .5rem;
        }
        .navbar-brand img.logo {
            height: 28px;
            width: auto;
            display: inline-block;
            object-fit: contain;
        }
        .footer-logo {
            height: 20px;
            width: auto;
            display: inline-block;
            object-fit: contain;
            margin-right: .5rem;
            vertical-align: middle;
        }
        .navbar-brand i { color: #0d6efd; }
        .nav-link { font-weight: 500; }
        .cart-badge {
            font-size: .65rem;
            padding: 2px 6px;
            border-radius: 999px;
            background: #dc3545;
            color: #fff;
            vertical-align: super;
        }

        /* ── Hero (home page only) ── */
        .hero-section {
            background: linear-gradient(135deg, #0d1117 0%, #1a2332 60%, #0d6efd22 100%);
            color: #fff;
            padding: 90px 0 70px;
        }
        .hero-section .badge-pill {
            background: rgba(13,110,253,.25);
            color: #6ea8fe;
            border: 1px solid rgba(13,110,253,.4);
            border-radius: 999px;
            font-size: .8rem;
            padding: 4px 14px;
            display: inline-block;
            margin-bottom: .75rem;
        }
        .hero-section h1 { font-size: clamp(2rem, 5vw, 3.5rem); font-weight: 700; }
        .hero-section p.lead { color: rgba(255,255,255,.75); }

        /* ── Cards ── */
        .product-card {
            border: 1px solid #e9ecef;
            border-radius: 12px;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(0,0,0,.12);
        }
        .product-card .card-img-top {
            height: 210px;
            object-fit: cover;
            background: #f0f2f5;
        }
        .product-card .img-placeholder {
            height: 210px;
            background: linear-gradient(135deg, #e9ecef, #dee2e6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #adb5bd;
            font-size: 3rem;
        }
        .product-card .card-body { padding: 1rem 1.15rem .75rem; }
        .product-card .card-footer {
            background: transparent;
            border-top: 1px solid #f0f0f0;
            padding: .75rem 1.15rem;
        }
        .price-tag { font-size: 1.25rem; font-weight: 700; color: #0d6efd; }
        .badge-category {
            font-size: .7rem;
            padding: 3px 8px;
            border-radius: 999px;
            background: #e7f1ff;
            color: #0d6efd;
            font-weight: 600;
        }

        /* ── Search bar ── */
        .search-bar .form-control,
        .search-bar .form-select {
            border-radius: 8px;
            border: 1.5px solid #dee2e6;
        }
        .search-bar .form-control:focus,
        .search-bar .form-select:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 .2rem rgba(13,110,253,.15);
        }

        /* ── Sidebar filter ── */
        .filter-card {
            border: 1px solid #e9ecef;
            border-radius: 12px;
            background: #fff;
        }

        /* ── Section headings ── */
        .section-title {
            font-weight: 700;
            font-size: 1.5rem;
            border-left: 4px solid #0d6efd;
            padding-left: .75rem;
        }

        /* ── Tables ── */
        .table th { font-weight: 600; font-size: .875rem; }
        .table td { vertical-align: middle; }

        /* ── Status badges ── */
        .status-pending    { background:#fff3cd; color:#856404; }
        .status-processing { background:#cff4fc; color:#055160; }
        .status-shipped    { background:#cfe2ff; color:#084298; }
        .status-delivered  { background:#d1e7dd; color:#0a3622; }
        .status-cancelled  { background:#f8d7da; color:#58151c; }
        .status-badge {
            font-size:.75rem;
            padding:3px 10px;
            border-radius:999px;
            font-weight:600;
        }

        /* ── Buttons ── */
        .btn-primary   { border-radius: 8px; }
        .btn-success   { border-radius: 8px; }
        .btn-outline-primary { border-radius: 8px; }

        /* ── Footer ── */
        footer {
            background: #0d1117;
            color: rgba(255,255,255,.6);
            font-size: .875rem;
        }
        footer a { color: rgba(255,255,255,.5); text-decoration: none; }
        footer a:hover { color: #fff; }

        /* ── Pagination ── */
        .pagination .page-link { border-radius: 6px !important; margin: 0 2px; border: 1px solid #dee2e6; }
        .pagination .page-item.active .page-link { background:#0d6efd; border-color:#0d6efd; }

        /* ── Alert tweaks ── */
        .alert { border-radius: 10px; font-size: .9rem; }

        /* ── Admin sidebar badge ── */
        .admin-pill {
            background: rgba(255, 193, 7, .2);
            color: #ffc107;
            font-size: .65rem;
            border-radius: 4px;
            padding: 1px 6px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        /* Category card backgrounds (fallback until CSS is compiled) */
        .category-card{position:relative;overflow:hidden;border-radius:12px}
        .category-card .category-bg{position:absolute;inset:0;background-repeat:no-repeat;background-position:center;background-size:180px;opacity:.08;pointer-events:none;z-index:1}
        .category-card .card-body-content{position:relative;z-index:2}

        /* ── Hero visual blend ── */
        .hero-section { position: relative; min-height: 420px; }
        .hero-section .container { height:100%; }
        .hero-section .row { height:100%; }

            /* ensure hero text sits above the visual */
            .hero-text { position: relative; z-index: 3; }

            .hero-visual {
                position: absolute;
                top: 0;
                bottom: 0;
                right: 0;
                width: 50vw;
                max-width: 960px;
                min-width: 420px;
                background-size: cover;
                background-position: center right;
                border-radius: 0;
                box-shadow: none;
                overflow: hidden;
                z-index: 1;
                opacity: 0.70;
                /* start fade at center (50%) so right half is image, left half blends */
                -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,1) 40%, rgba(0,0,0,0) 100%);
                mask-image: linear-gradient(to left, rgba(0,0,0,1) 40%, rgba(0,0,0,0) 100%);
        }
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(13,18,23,0.00) 0%, rgba(13,18,23,0.18) 45%, rgba(13,18,23,0.45) 75%);
            mix-blend-mode: multiply;
            pointer-events: none;
            transition: opacity .25s ease;
        
        @media (max-width: 991px) {
                .hero-visual { position: static; width: 100%; height: auto; -webkit-mask-image: none; mask-image: none; }
                .hero-section { min-height: 360px; }
            }
            @media (max-width: 1199px) {
                .hero-visual { width: 48vw; min-width: 360px; }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>


<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <?php
            $logoPath = null;
            if (file_exists(public_path('images/logo.png'))) {
                $logoPath = '/images/logo.png';
            } elseif (file_exists(public_path('images/logo.jpg'))) {
                $logoPath = '/images/logo.jpg';
            }
        ?>
        <a class="navbar-brand" href="<?php echo e(route('home')); ?>">
            <?php if($logoPath): ?>
                <img src="<?php echo e($logoPath); ?>" class="logo" alt="LaptopStore logo">
            <?php else: ?>
                <i class="bi bi-laptop me-1"></i>
            <?php endif; ?>
            LaptopStore
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('home', 'products.*') ? 'active' : ''); ?>"
                       href="<?php echo e(route('products.index')); ?>">
                        <i class="bi bi-grid me-1"></i>Shop
                    </a>
                </li>
                <?php if(auth()->guard()->check()): ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('admin')): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-shield-lock me-1"></i>Admin
                            <span class="admin-pill ms-1">Panel</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark shadow">
                            <li>
                                <a class="dropdown-item" href="<?php echo e(route('admin.products.index')); ?>">
                                    <i class="bi bi-box-seam me-2"></i>Manage Products
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?php echo e(route('admin.categories.index')); ?>">
                                    <i class="bi bi-tag me-2"></i>Manage Categories
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?php echo e(route('admin.orders.index')); ?>">
                                    <i class="bi bi-receipt me-2"></i>Manage Orders
                                </a>
                            </li>
                        </ul>
                    </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav ms-auto align-items-center gap-1">
                
                <?php if(auth()->guard()->check()): ?>
                <li class="nav-item">
                    <a class="nav-link position-relative" href="<?php echo e(route('cart.index')); ?>">
                        <?php $cartCount = collect(session('cart', []))->sum('quantity'); ?>
                        <i class="bi bi-cart3 fs-5"></i>
                        <?php if($cartCount > 0): ?>
                            <span class="cart-badge"><?php echo e($cartCount); ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <?php endif; ?>

                <?php if(auth()->guard()->guest()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('login')); ?>">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary btn-sm ms-1" href="<?php echo e(route('register')); ?>">Register</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            <span class="bg-primary rounded-circle d-flex align-items-center justify-content-center"
                                  style="width:30px;height:30px;font-size:.8rem;font-weight:700;color:#fff;">
                                <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                            </span>
                            <span class="d-none d-lg-inline"><?php echo e(auth()->user()->name); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li class="dropdown-item-text text-muted small px-3 py-1">
                                <?php echo e(auth()->user()->email); ?>

                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item" href="<?php echo e(route('orders.index')); ?>">
                                    <i class="bi bi-bag-check me-2"></i>My Orders
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form action="<?php echo e(route('logout')); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>


<div class="container mt-3">
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-check-circle-fill text-success"></i>
            <span><?php echo e(session('success')); ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-exclamation-triangle-fill text-danger"></i>
            <span><?php echo e(session('error')); ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if(session('info')): ?>
        <div class="alert alert-info alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-info-circle-fill"></i>
            <span><?php echo e(session('info')); ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
</div>

<main class="flex-grow-1">

<?php echo $__env->yieldContent('content'); ?>
 </main>


<footer class="py-5 mt-6">
    <div class="container">
        <div class="row gy-4">
            <div class="col-md-4">
                <h5 class="text-white fw-bold mb-3">
                    <?php if(isset($logoPath) && $logoPath): ?>
                        <img src="<?php echo e($logoPath); ?>" class="footer-logo" alt="LaptopStore logo">
                    <?php else: ?>
                        <i class="bi bi-laptop text-primary me-2"></i>
                    <?php endif; ?>
                    LaptopStore
                </h5>
                <p class="small">Your trusted destination for premium laptops. Find the perfect device for work, gaming, or creativity.</p>
            </div>
            <div class="col-md-2">
                <h6 class="text-white fw-semibold mb-3">Shop</h6>
                <ul class="list-unstyled small">
                    <li class="mb-1"><a href="<?php echo e(route('products.index')); ?>">All Laptops</a></li>
                    <li class="mb-1"><a href="<?php echo e(route('cart.index')); ?>">Cart</a></li>
                    <?php if(auth()->guard()->check()): ?>
                    <li class="mb-1"><a href="<?php echo e(route('orders.index')); ?>">My Orders</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-md-2">
                <h6 class="text-white fw-semibold mb-3">Account</h6>
                <ul class="list-unstyled small">
                    <?php if(auth()->guard()->guest()): ?>
                    <li class="mb-1"><a href="<?php echo e(route('login')); ?>">Login</a></li>
                    <li class="mb-1"><a href="<?php echo e(route('register')); ?>">Register</a></li>
                    <?php else: ?>
                    <li class="mb-1"><a href="<?php echo e(route('orders.index')); ?>">Orders</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-md-4 text-md-end">
                <p class="small mb-1"><i class="bi bi-envelope me-1"></i> support@laptopstore.my</p>
                <p class="small mb-0"><i class="bi bi-telephone me-1"></i> +60 3-1234 5678</p>
            </div>
        </div>
        <hr class="border-secondary mt-4 mb-3">
        <p class="text-center small mb-0">
            &copy; <?php echo e(date('Y')); ?> LaptopStore. Built with Laravel &amp; Bootstrap 5.
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\user\Desktop\AWAD\Assignment\resources\views/layouts/app.blade.php ENDPATH**/ ?>