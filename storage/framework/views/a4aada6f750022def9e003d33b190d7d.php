<?php $__empty_1 = true; $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<tr id="driver-row-<?php echo e($driver->id); ?>">
    <td><?php echo e($drivers->firstItem() + $index); ?></td>
    <td><?php echo e($driver->first_name); ?> <?php echo e($driver->last_name); ?></td>
    <td><?php echo e($driver->address); ?></td>
    <td><?php echo e($driver->contact_num); ?></td>
    <td class="action-buttons">
        <a href="<?php echo e(route('drivers.show', $driver->id)); ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i> View</a>
    <a href="javascript:void(0);" 
   class="btn btn-sm btn-outline-warning edit-driver-btn"
   data-id="<?php echo e($driver->id); ?>"
   data-first_name="<?php echo e($driver->first_name); ?>"
   data-last_name="<?php echo e($driver->last_name); ?>"
   data-email="<?php echo e($driver->email); ?>"
   data-address="<?php echo e($driver->address); ?>"
   data-contact="<?php echo e($driver->contact_num); ?>"
   data-position="<?php echo e($driver->position); ?>"
   data-station="<?php echo e($driver->official_station); ?>">
   <i class="fas fa-edit"></i> Edit
</a>


        <form action="<?php echo e(route('drivers.destroy', $driver->id)); ?>" method="POST" style="display:inline;">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Archive this driver?');">
                <i class="fas fa-archive"></i> Archive
            </button>
        </form>
    </td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
<tr>
    <td colspan="5" class="text-center text-muted">No drivers found.</td>
</tr>
<?php endif; ?>
<?php /**PATH C:\Users\acer\Herd\capstone-proj\resources\views/drivers/partials/driver_table.blade.php ENDPATH**/ ?>