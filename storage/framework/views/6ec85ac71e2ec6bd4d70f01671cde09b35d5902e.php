
<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Manage Products</h3>
        <a href="<?php echo e(route('admin.products.create')); ?>" class="btn btn-success">+ Add Product</a>
    </div>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr><th>#</th><th>Name</th><th>Brand</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($product->id); ?></td>
            <td><?php echo e($product->name); ?></td>
            <td><?php echo e($product->brand); ?></td>
            <td><?php echo e($product->category->name); ?></td>
            <td>RM <?php echo e(number_format($product->price, 2)); ?></td>
            <td><?php echo e($product->stock); ?></td>
            <td class="d-flex gap-1">
                <a href="<?php echo e(route('admin.products.edit', $product)); ?>" class="btn btn-sm btn-warning">Edit</a>
                <form action="<?php echo e(route('admin.products.destroy', $product)); ?>" method="POST"
                      onsubmit="return confirm('Delete this product?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" class="text-center text-muted">No products yet.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <?php echo e($products->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Desktop\AWAD\Assignment\resources\views/admin/products/index.blade.php ENDPATH**/ ?>