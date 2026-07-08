<!DOCTYPE html>
<html>
<head>
    <title>Test Products</title>
</head>
<body>
    <h1>Products</h1>
    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div>
            <?php if($product->image_path): ?>
                <img src="<?php echo e(asset($product->image_path)); ?>" alt="<?php echo e($product->name); ?>" style="width: 180px; height: auto; display: block; margin-bottom: 10px;">
            <?php endif; ?>
            <strong><?php echo e($product->name); ?></strong><br>
            Category: <?php echo e($product->category->name ?? 'No category'); ?><br>
            Price: RM <?php echo e(number_format($product->price, 2)); ?>

        </div>
        <hr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</body>
</html>
<?php /**PATH D:\Uni - UTAR\Assignment\Year 3\Advanced Web Application Development\AWAD_assignment\resources\views/test-products.blade.php ENDPATH**/ ?>