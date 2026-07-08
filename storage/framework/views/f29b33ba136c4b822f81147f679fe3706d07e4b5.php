<?php $__env->startSection('title', $product->brand . ' ' . $product->model); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">

    
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?php echo e(route('products.index')); ?>">Shop</a></li>
            <li class="breadcrumb-item">
                <a href="<?php echo e(route('products.index', ['category' => $product->category_id])); ?>">
                    <?php echo e($product->category->name); ?>

                </a>
            </li>
            <li class="breadcrumb-item active"><?php echo e($product->brand); ?> <?php echo e($product->model); ?></li>
        </ol>
    </nav>

    <div class="row g-5">

        
        <div class="col-md-5">
            <?php if($product->image_path): ?>
                <?php
                    $imgSrc = strpos($product->image_path, '/images/') === 0
                        ? $product->image_path // use relative path so browser origin matches
                        : Storage::url($product->image_path);
                ?>
                <img src="<?php echo e($imgSrc); ?>"
                     class="img-fluid rounded-3 shadow-sm w-100"
                     style="max-height:420px; object-fit:cover;"
                     alt="<?php echo e($product->name); ?>">
            <?php else: ?>
                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center"
                     style="height:380px;">
                    <i class="bi bi-laptop" style="font-size:6rem; color:#adb5bd;"></i>
                </div>
            <?php endif; ?>

            
            <div class="row g-2 mt-3 text-center">
                <?php $__currentLoopData = [
                    ['bi-shield-check','Warranty'],
                    ['bi-truck','Fast Ship'],
                    ['bi-arrow-counterclockwise','14-day Return'],
                    ['bi-headset','Support'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-3">
                    <div class="bg-light rounded-3 py-2 px-1">
                        <i class="bi <?php echo e($icon); ?> text-primary d-block mb-1"></i>
                        <span class="small" style="font-size:.65rem;"><?php echo e($label); ?></span>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <div class="col-md-7">
            <span class="badge-category mb-2 d-inline-block"><?php echo e($product->category->name); ?></span>
            <h1 class="fw-bold mb-1" style="font-size:1.75rem;">
                <?php echo e($product->brand); ?> <?php echo e($product->model); ?>

            </h1>
            <p class="text-muted mb-3"><?php echo e($product->name); ?></p>

            
            <?php if($product->stock > 10): ?>
                <span class="badge bg-success mb-3">
                    <i class="bi bi-check-circle me-1"></i> In Stock (<?php echo e($product->stock); ?> available)
                </span>
            <?php elseif($product->stock > 0): ?>
                <span class="badge bg-warning text-dark mb-3">
                    <i class="bi bi-exclamation-circle me-1"></i> Low Stock — only <?php echo e($product->stock); ?> left!
                </span>
            <?php else: ?>
                <span class="badge bg-danger mb-3">
                    <i class="bi bi-x-circle me-1"></i> Out of Stock
                </span>
            <?php endif; ?>

            <div class="price-tag mb-3" style="font-size:2rem;">
                RM <?php echo e(number_format($product->price, 2)); ?>

            </div>

            <?php if($product->description): ?>
                <p class="text-secondary mb-4"><?php echo e($product->description); ?></p>
            <?php endif; ?>

            
            <?php if($product->stock > 0): ?>
            <form action="<?php echo e(route('cart.add', $product)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="d-flex gap-3 align-items-center mb-4">
                    <div style="width:120px;">
                        <label class="form-label small fw-semibold">Quantity</label>
                        <input type="number" name="quantity" value="1"
                               min="1" max="<?php echo e($product->stock); ?>"
                               class="form-control text-center">
                    </div>
                    <div class="flex-grow-1 align-self-end">
                        <button class="btn btn-success w-100 py-2">
                            <i class="bi bi-cart-plus me-2"></i>Add to Cart
                        </button>
                    </div>
                </div>
            </form>
            <?php else: ?>
            <button class="btn btn-secondary w-100 py-2 mb-4" disabled>
                <i class="bi bi-x-circle me-2"></i>Out of Stock
            </button>
            <?php endif; ?>

            
            <h5 class="fw-bold mb-3 border-bottom pb-2">
                <i class="bi bi-cpu me-2 text-primary"></i>Specifications
            </h5>
            <table class="table table-sm table-hover">
                <tbody>
                    <?php if($product->cpu): ?>
                    <tr>
                        <th class="text-muted fw-semibold" style="width:35%">Processor</th>
                        <td><?php echo e($product->cpu); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if($product->gpu): ?>
                    <tr>
                        <th class="text-muted fw-semibold">Graphics</th>
                        <td><?php echo e($product->gpu); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if($product->ram_gb): ?>
                    <tr>
                        <th class="text-muted fw-semibold">Memory (RAM)</th>
                        <td><?php echo e($product->ram_gb); ?> GB</td>
                    </tr>
                    <?php endif; ?>
                    <?php if($product->storage): ?>
                    <tr>
                        <th class="text-muted fw-semibold">Storage</th>
                        <td><?php echo e($product->storage); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if($product->screen_size): ?>
                    <tr>
                        <th class="text-muted fw-semibold">Display</th>
                        <td><?php echo e($product->screen_size); ?>"</td>
                    </tr>
                    <?php endif; ?>
                    <?php if($product->os): ?>
                    <tr>
                        <th class="text-muted fw-semibold">Operating System</th>
                        <td><?php echo e($product->os); ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <th class="text-muted fw-semibold">Brand</th>
                        <td><?php echo e($product->brand); ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-semibold">Category</th>
                        <td><?php echo e($product->category->name); ?></td>
                    </tr>
                </tbody>
            </table>

            
            <?php if($product->extra_specs): ?>
                <?php $__currentLoopData = $product->extra_specs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="badge bg-light text-dark border me-1 mb-1">
                    <?php echo e(ucfirst($key)); ?>: <?php echo e($val); ?>

                </span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </div>
    </div>

    
    <?php if($related->count() > 0): ?>
    <hr class="my-5">
    <h4 class="section-title mb-4">You May Also Like</h4>
    <div class="row row-cols-2 row-cols-md-4 g-4">
        <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col">
            <div class="card product-card h-100">
                <?php if($rel->image_path): ?>
                    <?php
                        $relSrc = strpos($rel->image_path, '/images/') === 0
                            ? $rel->image_path
                            : Storage::url($rel->image_path);
                    ?>
                    <img src="<?php echo e($relSrc); ?>" class="card-img-top"
                         alt="<?php echo e($rel->name); ?>">
                <?php else: ?>
                    <div class="img-placeholder"><i class="bi bi-laptop"></i></div>
                <?php endif; ?>
                <div class="card-body">
                    <h6 class="fw-bold mb-0 small"><?php echo e($rel->brand); ?> <?php echo e($rel->model); ?></h6>
                    <div class="price-tag" style="font-size:1rem;">
                        RM <?php echo e(number_format($rel->price, 2)); ?>

                    </div>
                </div>
                <div class="card-footer">
                    <a href="<?php echo e(route('products.show', $rel)); ?>"
                       class="btn btn-outline-primary btn-sm w-100">View</a>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Desktop\AWAD\Assignment\resources\views/products/show.blade.php ENDPATH**/ ?>