<?php $__env->startSection('title', 'Checkout'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4" style="max-width:800px;">

    
    <div class="d-flex align-items-center mb-5">
        <div class="text-center">
            <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center mx-auto"
                 style="width:36px;height:36px;font-size:.85rem;font-weight:700;">
                <i class="bi bi-check-lg"></i>
            </div>
            <div class="small mt-1 text-success fw-semibold">Cart</div>
        </div>
        <div class="flex-grow-1 border-top border-2 border-primary mx-2"></div>
        <div class="text-center">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto"
                 style="width:36px;height:36px;font-size:.85rem;font-weight:700;">2</div>
            <div class="small mt-1 text-primary fw-semibold">Review</div>
        </div>
        <div class="flex-grow-1 border-top mx-2" style="border-color:#dee2e6!important;"></div>
        <div class="text-center">
            <div class="rounded-circle bg-light text-muted d-flex align-items-center justify-content-center mx-auto"
                 style="width:36px;height:36px;font-size:.85rem;font-weight:700;border:2px solid #dee2e6;">3</div>
            <div class="small mt-1 text-muted">Confirmed</div>
        </div>
    </div>

    <h2 class="fw-bold mb-4">Review Your Order</h2>

    <div class="row g-4">
        
        <div class="col-md-7">
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-header bg-white fw-bold border-bottom py-3 ps-4" style="border-radius:12px 12px 0 0;">
                    <i class="bi bi-bag me-2 text-primary"></i>Order Items
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Product</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end pe-4">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="fw-semibold small"><?php echo e($item['brand'] ?? ''); ?> <?php echo e($item['name']); ?></div>
                                <div class="text-muted" style="font-size:.75rem;">RM <?php echo e(number_format($item['price'], 2)); ?> each</div>
                            </td>
                            <td class="text-center"><?php echo e($item['quantity']); ?></td>
                            <td class="text-end pe-4 fw-semibold">
                                RM <?php echo e(number_format($item['price'] * $item['quantity'], 2)); ?>

                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="2" class="text-end fw-bold ps-4">Total</td>
                                <td class="text-end pe-4 fw-bold text-primary fs-5">
                                    RM <?php echo e(number_format($total, 2)); ?>

                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        
        <div class="col-md-5">
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Shipping To</h6>
                    <form action="<?php echo e(route('orders.store')); ?>" method="POST">
                        <?php echo csrf_field(); ?>

                        <div class="mb-3">
                            <label class="form-label small">Full name</label>
                            <input type="text" name="shipping_name" value="<?php echo e(old('shipping_name', auth()->user()->name)); ?>" class="form-control form-control-sm <?php $__errorArgs = ['shipping_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['shipping_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">Phone</label>
                            <input type="text" name="shipping_phone" value="<?php echo e(old('shipping_phone')); ?>" class="form-control form-control-sm <?php $__errorArgs = ['shipping_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['shipping_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">Address line 1</label>
                            <input type="text" name="shipping_address_line1" value="<?php echo e(old('shipping_address_line1')); ?>" class="form-control form-control-sm <?php $__errorArgs = ['shipping_address_line1'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['shipping_address_line1'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">Address line 2 (optional)</label>
                            <input type="text" name="shipping_address_line2" value="<?php echo e(old('shipping_address_line2')); ?>" class="form-control form-control-sm">
                        </div>

                        <div class="row gx-2">
                            <div class="col-6 mb-3">
                                <label class="form-label small">City</label>
                                <input type="text" name="shipping_city" value="<?php echo e(old('shipping_city')); ?>" class="form-control form-control-sm <?php $__errorArgs = ['shipping_city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <?php $__errorArgs = ['shipping_city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label small">Postcode</label>
                                <input type="text" name="shipping_postcode" value="<?php echo e(old('shipping_postcode')); ?>" class="form-control form-control-sm <?php $__errorArgs = ['shipping_postcode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <?php $__errorArgs = ['shipping_postcode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">State / Province</label>
                            <input type="text" name="shipping_state" value="<?php echo e(old('shipping_state')); ?>" class="form-control form-control-sm <?php $__errorArgs = ['shipping_state'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['shipping_state'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">Country</label>
                            <input type="text" name="shipping_country" value="<?php echo e(old('shipping_country', 'Malaysia')); ?>" class="form-control form-control-sm <?php $__errorArgs = ['shipping_country'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['shipping_country'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                    <div class="d-flex justify-content-between mb-2 small text-muted">
                        <span>Subtotal</span>
                        <span>RM <?php echo e(number_format($total, 2)); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small text-muted">
                        <span>Shipping</span>
                        <span class="text-success">FREE</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold mb-4">
                        <span>Total</span>
                        <span class="text-primary">RM <?php echo e(number_format($total, 2)); ?></span>
                    </div>

                        <button class="btn btn-primary w-100 py-2 fw-semibold">
                            <i class="bi bi-check-circle me-2"></i>Place Order
                        </button>
                    </form>

                    <a href="<?php echo e(route('cart.index')); ?>" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="bi bi-arrow-left me-1"></i>Back to Cart
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Desktop\AWAD\Assignment\resources\views/orders/checkout.blade.php ENDPATH**/ ?>