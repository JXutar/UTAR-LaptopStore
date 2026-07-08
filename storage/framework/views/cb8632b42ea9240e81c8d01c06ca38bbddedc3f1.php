<?php $__env->startSection('title', 'Shop Laptops'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">

    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Laptop Store</h2>
            <p class="text-muted small mb-0"><?php echo e($products->total()); ?> products found</p>
        </div>
        
        <form method="GET" action="<?php echo e(route('products.index')); ?>" id="sortForm">
            <?php $__currentLoopData = request()->except('sort'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <input type="hidden" name="<?php echo e($key); ?>" value="<?php echo e($val); ?>">
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <select name="sort" class="form-select form-select-sm" style="width:auto;" onchange="document.getElementById('sortForm').submit()">
                <option value="" <?php echo e(!request('sort') ? 'selected' : ''); ?>>Sort: Default</option>
                <option value="price_asc"  <?php echo e(request('sort') == 'price_asc'  ? 'selected' : ''); ?>>Price: Low → High</option>
                <option value="price_desc" <?php echo e(request('sort') == 'price_desc' ? 'selected' : ''); ?>>Price: High → Low</option>
                <option value="newest"     <?php echo e(request('sort') == 'newest'     ? 'selected' : ''); ?>>Newest First</option>
                <option value="name_asc"   <?php echo e(request('sort') == 'name_asc'   ? 'selected' : ''); ?>>Name A–Z</option>
            </select>
        </form>
    </div>

    <div class="row g-4">

        
        <div class="col-md-3 col-lg-2">
            <div class="filter-card p-3 sticky-top" style="top:80px;">
                <h6 class="fw-bold mb-3"><i class="bi bi-sliders me-2 text-primary"></i>Filters</h6>

                <form method="GET" action="<?php echo e(route('products.index')); ?>" id="filterForm">

                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Search</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" name="search" class="form-control border-start-0 ps-0"
                                   placeholder="Name or brand…"
                                   value="<?php echo e(request('search')); ?>">
                        </div>
                    </div>

                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Category</label>
                        <select name="category" class="form-select form-select-sm">
                            <option value="">All Categories</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cat->id); ?>"
                                        <?php echo e(request('category') == $cat->id ? 'selected' : ''); ?>>
                                    <?php echo e($cat->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Price Range (RM)</label>
                        <div class="d-flex gap-1">
                            <input type="number" name="price_min" class="form-control form-control-sm"
                                   placeholder="Min" value="<?php echo e(request('price_min')); ?>" min="0">
                            <span class="align-self-center text-muted">–</span>
                            <input type="number" name="price_max" class="form-control form-control-sm"
                                   placeholder="Max" value="<?php echo e(request('price_max')); ?>" min="0">
                        </div>
                    </div>

                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Min RAM (GB)</label>
                        <select name="ram" class="form-select form-select-sm">
                            <option value="">Any</option>
                            <?php $__currentLoopData = [4, 8, 16, 32, 64]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($r); ?>" <?php echo e(request('ram') == $r ? 'selected' : ''); ?>>
                                    <?php echo e($r); ?> GB+
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="in_stock" id="inStock"
                                   value="1" <?php echo e(request('in_stock') ? 'checked' : ''); ?>>
                            <label class="form-check-label small" for="inStock">In Stock Only</label>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">Apply Filters</button>
                        <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-secondary btn-sm">
                            Reset
                        </a>
                    </div>

                    
                    <?php if(request('sort')): ?>
                        <input type="hidden" name="sort" value="<?php echo e(request('sort')); ?>">
                    <?php endif; ?>
                </form>
            </div>
        </div>

        
        <div class="col-md-9 col-lg-10">

            
            <?php if(request()->hasAny(['search','category','price_min','price_max','ram','in_stock'])): ?>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="text-muted small align-self-center">Active filters:</span>
                <?php if(request('search')): ?>
                    <span class="badge bg-light text-dark border">
                        Search: "<?php echo e(request('search')); ?>"
                        <a href="<?php echo e(request()->fullUrlWithoutQuery('search')); ?>" class="text-muted ms-1">×</a>
                    </span>
                <?php endif; ?>
                <?php if(request('category')): ?>
                    <?php $catName = $categories->firstWhere('id', request('category'))?->name ?? ''; ?>
                    <span class="badge bg-light text-dark border">
                        Category: <?php echo e($catName); ?>

                        <a href="<?php echo e(request()->fullUrlWithoutQuery('category')); ?>" class="text-muted ms-1">×</a>
                    </span>
                <?php endif; ?>
                <?php if(request('price_min') || request('price_max')): ?>
                    <span class="badge bg-light text-dark border">
                        Price: RM<?php echo e(request('price_min', '0')); ?> – RM<?php echo e(request('price_max', '∞')); ?>

                    </span>
                <?php endif; ?>
                <?php if(request('ram')): ?>
                    <span class="badge bg-light text-dark border">RAM: <?php echo e(request('ram')); ?>GB+</span>
                <?php endif; ?>
                <?php if(request('in_stock')): ?>
                    <span class="badge bg-success text-white">In Stock Only</span>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if($products->isEmpty()): ?>
                <div class="text-center py-5">
                    <i class="bi bi-search" style="font-size:4rem;color:#dee2e6;"></i>
                    <h5 class="mt-3 text-muted">No laptops found</h5>
                    <p class="text-muted">Try adjusting your filters.</p>
                    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-primary">Clear All Filters</a>
                </div>
            <?php else: ?>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-4">
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col">
                        <div class="card product-card h-100">
                            <?php if($product->image_path): ?>
                                <?php
                                    $imgSrc = strpos($product->image_path, '/images/') === 0
                                        ? $product->image_path // use relative path to avoid host mismatch
                                        : Storage::url($product->image_path);
                                ?>
                                <img src="<?php echo e($imgSrc); ?>" class="card-img-top" alt="<?php echo e($product->name); ?>">
                            <?php else: ?>
                                <div class="img-placeholder">
                                    <i class="bi bi-laptop"></i>
                                </div>
                            <?php endif; ?>

                            <?php if($product->stock == 0): ?>
                                <div class="position-absolute top-0 start-0 m-2">
                                    <span class="badge bg-danger">Out of Stock</span>
                                </div>
                            <?php elseif($product->stock <= 5): ?>
                                <div class="position-absolute top-0 start-0 m-2">
                                    <span class="badge bg-warning text-dark">Low Stock</span>
                                </div>
                            <?php endif; ?>

                            <div class="card-body">
                                <span class="badge-category mb-2 d-inline-block">
                                    <?php echo e($product->category->name); ?>

                                </span>
                                <h6 class="fw-bold mb-1"><?php echo e($product->brand); ?> <?php echo e($product->model); ?></h6>
                                <p class="text-muted small mb-2 text-truncate" title="<?php echo e($product->description); ?>">
                                    <?php echo e($product->description); ?>

                                </p>

                                
                                <div class="d-flex flex-wrap gap-1 mb-2">
                                    <?php if($product->ram_gb): ?>
                                        <span class="badge bg-light text-dark border" style="font-size:.65rem;">
                                            <i class="bi bi-memory"></i> <?php echo e($product->ram_gb); ?>GB RAM
                                        </span>
                                    <?php endif; ?>
                                    <?php if($product->storage): ?>
                                        <span class="badge bg-light text-dark border" style="font-size:.65rem;">
                                            <i class="bi bi-device-hdd"></i> <?php echo e($product->storage); ?>

                                        </span>
                                    <?php endif; ?>
                                    <?php if($product->screen_size): ?>
                                        <span class="badge bg-light text-dark border" style="font-size:.65rem;">
                                            <i class="bi bi-display"></i> <?php echo e($product->screen_size); ?>"
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div class="price-tag">RM <?php echo e(number_format($product->price, 2)); ?></div>
                            </div>

                            <div class="card-footer d-flex gap-2">
                                <a href="<?php echo e(route('products.show', $product)); ?>"
                                   class="btn btn-outline-primary btn-sm flex-shrink-0">
                                    <i class="bi bi-eye"></i> View
                                </a>
                                <?php if($product->stock > 0): ?>
                                <form action="<?php echo e(route('cart.add', $product)); ?>" method="POST"
                                      class="d-flex gap-1 flex-grow-1">
                                    <?php echo csrf_field(); ?>
                                    <input type="number" name="quantity" value="1"
                                           min="1" max="<?php echo e($product->stock); ?>"
                                           class="form-control form-control-sm" style="width:65px;">
                                    <button class="btn btn-success btn-sm flex-grow-1">
                                        <i class="bi bi-cart-plus"></i> Add
                                    </button>
                                </form>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm flex-grow-1" disabled>
                                        Out of Stock
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                
                <div class="mt-4 d-flex justify-content-center">
                    <?php echo e($products->withQueryString()->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Desktop\AWAD\Assignment\resources\views/products/index.blade.php ENDPATH**/ ?>