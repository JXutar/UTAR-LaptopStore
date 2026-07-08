
<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Manage Categories</h3>
        <a href="<?php echo e(route('admin.categories.create')); ?>" class="btn btn-success">+ Add Category</a>
    </div>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr><th>#</th><th>Name</th><th>Description</th><th>Products</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($category->id); ?></td>
            <td><?php echo e($category->name); ?></td>
            <td><?php echo e($category->description ?? '—'); ?></td>
            <td><?php echo e($category->products_count); ?></td>
            <td class="d-flex gap-1">
                <a href="<?php echo e(route('admin.categories.edit', $category)); ?>" class="btn btn-sm btn-warning">Edit</a>
                <form action="<?php echo e(route('admin.categories.destroy', $category)); ?>" method="POST"
                      onsubmit="return confirm('Delete this category?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="text-center text-muted">No categories yet.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <?php echo e($categories->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Desktop\AWAD\Assignment\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>