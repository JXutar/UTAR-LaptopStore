<?php $__env->startSection('title', 'Your Cart'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h2 class="fw-bold mb-4"><i class="bi bi-cart3 me-2"></i>Your Cart</h2>

    <?php if(empty($cart)): ?>
        
        <div class="text-center py-5">
            <i class="bi bi-cart-x" style="font-size:5rem; color:#dee2e6;"></i>
            <h4 class="mt-4 text-muted">Your cart is empty</h4>
            <p class="text-muted">Looks like you haven't added anything yet.</p>
            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary mt-2">
                <i class="bi bi-grid me-2"></i>Browse Laptops
            </a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm" style="border-radius:12px;">
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 py-3">Product</th>
                                    <th class="text-center">Unit Price</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="pe-4"></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-light rounded-2 d-flex align-items-center justify-content-center flex-shrink-0"
                                             style="width:52px;height:52px;">
                                            <i class="bi bi-laptop text-muted" style="font-size:1.4rem;"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold"><?php echo e($item['brand'] ?? ''); ?> <?php echo e($item['name']); ?></div>
                                            <div class="text-muted small">SKU #<?php echo e($id); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center text-muted">
                                    RM <?php echo e(number_format($item['price'], 2)); ?>

                                </td>
                                <td class="text-center">
                                    <form action="<?php echo e(route('cart.update', $id)); ?>" method="POST"
                                          class="d-flex align-items-center justify-content-center gap-1">
                                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                        <div class="input-group input-group-sm" style="width:110px;">
                                            <input type="number" name="quantity"
                                                   value="<?php echo e($item['quantity']); ?>" min="1"
                                                   class="form-control text-center"
                                                   onchange="this.form.submit()">
                                        </div>
                                    </form>
                                </td>
                                <td class="text-end fw-semibold text-primary">
                                    RM <?php echo e(number_format($item['price'] * $item['quantity'], 2)); ?>

                                </td>
                                <td class="pe-4">
                                    <form action="<?php echo e(route('cart.remove', $id)); ?>" method="POST">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button class="btn btn-sm btn-outline-danger border-0"
                                                title="Remove item">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-3">
                    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Continue Shopping
                    </a>
                    <form action="<?php echo e(route('cart.clear')); ?>" method="POST"
                          onsubmit="return confirm('Clear your entire cart?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-trash me-1"></i>Clear Cart
                        </button>
                    </form>
                </div>
            </div>

            
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm sticky-top" style="border-radius:12px; top:80px;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Order Summary</h5>

                        <div class="d-flex justify-content-between mb-2 text-muted small">
                            <span>Subtotal (<?php echo e(collect($cart)->sum('quantity')); ?> items)</span>
                            <span>RM <?php echo e(number_format($total, 2)); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 text-muted small">
                            <span>Shipping</span>
                            <span class="text-success fw-semibold">FREE</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 text-muted small">
                            <span>Tax (0%)</span>
                            <span>RM 0.00</span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                            <span>Total</span>
                            <span class="text-primary">RM <?php echo e(number_format($total, 2)); ?></span>
                        </div>

                        <?php if(auth()->guard()->check()): ?>
                            <a href="<?php echo e(route('orders.checkout')); ?>" class="btn btn-primary w-100 py-2">
                                <i class="bi bi-lock me-2"></i>Proceed to Checkout
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" class="btn btn-primary w-100 py-2">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login to Checkout
                            </a>
                            <p class="text-center text-muted small mt-2 mb-0">
                                No account? <a href="<?php echo e(route('register')); ?>">Register free</a>
                            </p>
                        <?php endif; ?>

                        <div class="mt-3 text-center">
                            <i class="bi bi-shield-lock text-success me-1"></i>
                            <span class="small text-muted">Secure checkout</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Desktop\AWAD\Assignment\resources\views/cart/index.blade.php ENDPATH**/ ?>