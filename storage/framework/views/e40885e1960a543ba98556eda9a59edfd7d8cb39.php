<?php $__env->startSection('title', 'Home'); ?>

<?php $__env->startSection('content'); ?>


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
                        <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary btn-lg px-4">
                            <i class="bi bi-grid me-2"></i>Shop Now
                        </a>
                        <?php if(auth()->guard()->guest()): ?>
                        <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-light btn-lg px-4">
                            Create Account
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
                <div class="col-lg-6 text-center d-none d-lg-block">
                    <?php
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
                    ?>

                    <?php if($imgUrl): ?>
                        <div class="hero-visual" style="background-image: url('<?php echo e($imgUrl); ?>');"class="float-end"></div>
                    <?php else: ?>
                        <i class="bi bi-laptop" style="font-size:10rem; color:rgba(255,255,255,.08);"></i>
                    <?php endif; ?>
                </div>
        </div>
    </div>
</section>


<div class="bg-white border-bottom py-3 shadow-sm">
    <div class="container">
        <div class="row text-center gy-2">
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-5 text-primary"><?php echo e($productCount); ?>+</div>
                <div class="small text-muted">Laptops</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-5 text-primary"><?php echo e($categoryCount); ?></div>
                <div class="small text-muted">Categories</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-5 text-primary"><?php echo e($orderCount); ?>+</div>
                <div class="small text-muted">Orders Placed</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-5 text-primary">Free</div>
                <div class="small text-muted">Delivery*</div>
            </div>
        </div>
    </div>
</div>


<section class="py-5">
    <div class="container">
        <h2 class="section-title mb-4">Shop by Category</h2>
        <div class="row g-3">
            <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-6 col-md-3">
                <a href="<?php echo e(route('products.index', ['category' => $cat->id])); ?>"
                   class="text-decoration-none">
                    <?php
                     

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
                    ?>
                    <div class="card border-0 shadow-sm text-center p-0 h-100 text-white" style="border-radius:12px; transition:.2s; background-size:cover; background-position:center; background-image: <?php echo $bgValue; ?>;"
                         onmouseover="this.style.transform='translateY(-3px)'"
                         onmouseout="this.style.transform=''">
                        <div style="background:rgba(0,0,0,0.45); padding:20px; border-radius:12px; height:100%; display:flex; flex-direction:column; justify-content:center;">
                            <div class="mb-2" style="font-size:2.2rem;">

                            </div>
                            <h6 class="fw-bold mb-1"><?php echo e($cat->name); ?></h6>
                            <p class="small mb-0" style="color:rgba(255,255,255,0.95);"><?php echo e($cat->products_count); ?> laptops</p>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-muted">No categories yet.</p>
            <?php endif; ?>
        </div>
    </div>
</section>


<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title mb-0">Latest Arrivals</h2>
            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-primary btn-sm">
                View All <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            <?php $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col">
                <div class="card product-card h-100">
                    <?php if($product->image_path): ?>
                        <?php
                            $p = ltrim($product->image_path, '/');
                            $src = str_starts_with($p, 'images/') ? '/' . $p : Storage::url($p);
                        ?>
                        <img src="<?php echo e($src); ?>"
                             class="card-img-top" alt="<?php echo e($product->name); ?>">
                    <?php else: ?>
                        <div class="img-placeholder">
                            <i class="bi bi-laptop"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <span class="badge-category mb-2 d-inline-block"><?php echo e($product->category->name); ?></span>
                        <h6 class="fw-bold mb-1"><?php echo e($product->brand); ?> <?php echo e($product->model); ?></h6>
                        <p class="text-muted small mb-2 text-truncate"><?php echo e($product->description); ?></p>
                        <div class="price-tag">RM <?php echo e(number_format($product->price, 2)); ?></div>
                    </div>
                    <div class="card-footer d-flex gap-2">
                        <a href="<?php echo e(route('products.show', $product)); ?>"
                           class="btn btn-outline-primary btn-sm flex-fill">View</a>
                        <form action="<?php echo e(route('cart.add', $product)); ?>" method="POST" class="flex-fill">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="quantity" value="1">
                            <button class="btn btn-success btn-sm w-100"
                                    <?php echo e($product->stock == 0 ? 'disabled' : ''); ?>>
                                <i class="bi bi-cart-plus"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section class="py-5">
    <div class="container">
        <h2 class="section-title mb-5 text-center" style="border-left:none; padding-left:0;">Why LaptopStore?</h2>
        <div class="row g-4 text-center">
            <?php $__currentLoopData = [
                ['bi-shield-check','Genuine Products','100% authentic laptops from authorised distributors with full warranty.'],
                ['bi-truck','Fast Delivery','Same-day dispatch for orders placed before 3PM on weekdays.'],
                ['bi-headset','Expert Support','Our tech team is available 7 days a week to help you choose.'],
                ['bi-arrow-counterclockwise','Easy Returns','14-day hassle-free returns on all eligible items.'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $title, $desc]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-3">
                <div class="bg-white border rounded-3 p-4 h-100 shadow-sm">
                    <i class="bi <?php echo e($icon); ?> text-primary mb-3" style="font-size:2rem;"></i>
                    <h6 class="fw-bold"><?php echo e($title); ?></h6>
                    <p class="text-muted small mb-0"><?php echo e($desc); ?></p>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Desktop\AWAD\Assignment\resources\views/products/home.blade.php ENDPATH**/ ?>