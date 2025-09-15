<?php
    $current = $drivers->currentPage();
    $last = $drivers->lastPage();
    $start = max($current - 1, 1);
    $end = min($current + 1, $last);
?>

<?php if($drivers->onFirstPage()): ?>
    <span class="disabled">Prev</span>
<?php else: ?>
    <a href="<?php echo e($drivers->previousPageUrl()); ?>">Prev</a>
<?php endif; ?>

<?php for($page = $start; $page <= $end; $page++): ?>
    <?php if($page == $current): ?>
        <span class="active"><?php echo e($page); ?></span>
    <?php else: ?>
        <a href="<?php echo e($drivers->url($page)); ?>"><?php echo e($page); ?></a>
    <?php endif; ?>
<?php endfor; ?>

<?php if($drivers->hasMorePages()): ?>
    <a href="<?php echo e($drivers->nextPageUrl()); ?>">Next</a>
<?php else: ?>
    <span class="disabled">Next</span>
<?php endif; ?>
<?php /**PATH C:\Users\acer\Herd\capstone-proj\resources\views/drivers/partials/pagination.blade.php ENDPATH**/ ?>