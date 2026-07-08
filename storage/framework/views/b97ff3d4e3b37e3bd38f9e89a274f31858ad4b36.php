<?php $__env->startSection('title', 'Admin – All Orders'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">
                <i class="bi bi-receipt me-2 text-primary"></i>All Orders
            </h3>
            <p class="text-muted small mb-0">Manage and update customer orders</p>
        </div>
        <a href="<?php echo e(route('admin.products.index')); ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to Products
        </a>
    </div>

    
    <div class="row g-3 mb-4">
        <?php $__currentLoopData = [
            ['pending',    'bg-warning bg-opacity-25 text-warning',   'bi-clock',       'Pending'],
            ['processing', 'bg-info bg-opacity-25 text-info',         'bi-gear',        'Processing'],
            ['shipped',    'bg-primary bg-opacity-25 text-primary',   'bi-truck',       'Shipped'],
            ['delivered',  'bg-success bg-opacity-25 text-success',   'bi-check-circle','Delivered'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$status, $cls, $icon, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center py-3" style="border-radius:12px;">
                <div class="fw-bold fs-4 <?php echo e($cls); ?> rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2"
                     style="width:48px;height:48px;">
                    <i class="bi <?php echo e($icon); ?>"></i>
                </div>
                <div class="fw-bold fs-5">
                    <?php echo e($orders->where('status', $status)->count()); ?>

                </div>
                <div class="text-muted small"><?php echo e($label); ?></div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="card border-0 shadow-sm mb-4 p-3" style="border-radius:12px;">
        <form method="GET" action="<?php echo e(route('admin.orders.index')); ?>"
              class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Search Customer</label>
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Name or email…" value="<?php echo e(request('search')); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <?php $__currentLoopData = ['pending','processing','shipped','delivered','cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s); ?>" <?php echo e(request('status') == $s ? 'selected' : ''); ?>>
                            <?php echo e(ucfirst($s)); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
            </div>
            <div class="col-md-2">
                <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-outline-secondary btn-sm w-100">Reset</a>
            </div>
        </form>
    </div>

    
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
            <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $statusClass = [
                    'pending'    => 'status-pending',
                    'processing' => 'status-processing',
                    'shipped'    => 'status-shipped',
                    'delivered'  => 'status-delivered',
                    'cancelled'  => 'status-cancelled',
                ][$order->status] ?? '';
            ?>
            <tr>
                <td class="ps-4 fw-semibold">#<?php echo e($order->id); ?></td>
                <td>
                    <div class="fw-semibold small"><?php echo e($order->user->name); ?></div>
                    <div class="text-muted" style="font-size:.75rem;"><?php echo e($order->user->email); ?></div>
                </td>
                <td class="text-muted small"><?php echo e($order->created_at->format('d M Y')); ?></td>
                <td>
                    <span class="badge bg-light text-dark border">
                        <?php echo e($order->orderItems->count()); ?>

                    </span>
                </td>
                <td class="fw-semibold">RM <?php echo e(number_format($order->total_amount, 2)); ?></td>
                <td>
                    <span class="status-badge <?php echo e($statusClass); ?>"><?php echo e(ucfirst($order->status)); ?></span>
                </td>
                <td class="pe-4">
                    <form action="<?php echo e(route('admin.orders.updateStatus', $order)); ?>" method="POST"
                          class="d-flex gap-2">
                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <select name="status" class="form-select form-select-sm" style="width:130px;">
                            <?php $__currentLoopData = ['pending','processing','shipped','delivered','cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($s); ?>" <?php echo e($order->status === $s ? 'selected' : ''); ?>>
                                    <?php echo e(ucfirst($s)); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <button class="btn btn-sm btn-primary">Save</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="7" class="text-center text-muted py-5">
                    <i class="bi bi-inbox" style="font-size:2.5rem;display:block;margin-bottom:.5rem;"></i>
                    No orders found.
                </td>
            </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        <?php echo e($orders->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Desktop\AWAD\Assignment\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>