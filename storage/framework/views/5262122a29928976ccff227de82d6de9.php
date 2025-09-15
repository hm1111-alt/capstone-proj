<?php $__empty_1 = true; $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<tr id="vehicle-row-<?php echo e($vehicle->id); ?>">
    <td style="width:50px;"><?php echo e($vehicles->firstItem() + $index); ?></td> 
    <td style="width:120px;"><?php echo e($vehicle->plate_number); ?></td>
    <td style="min-width:150px;"><?php echo e($vehicle->model); ?></td>
    <td style="width:120px;"><?php echo e($vehicle->type); ?></td>
    <td style="width:220px;" class="text-center">
        <div class="action-buttons">
            <a href="<?php echo e(route('vehicles.show', $vehicle->id)); ?>" 
               class="btn btn-sm btn-outline-primary view-btn">
                <i class="fas fa-eye"></i> View
            </a>

            <a href="<?php echo e(route('vehicles.edit', $vehicle->id)); ?>" 
               class="btn btn-sm btn-outline-warning edit-btn" 
               data-id="<?php echo e($vehicle->id); ?>"
               data-model="<?php echo e($vehicle->model); ?>"
               data-type="<?php echo e($vehicle->type); ?>"
               data-plate="<?php echo e($vehicle->plate_number); ?>">
                <i class="fas fa-edit"></i> Edit
            </a>

            <form action="<?php echo e(route('vehicles.archive', $vehicle->id)); ?>" method="POST" class="d-inline">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <button type="submit" class="btn btn-sm btn-outline-danger" 
                        onclick="return confirm('Are you sure you want to archive this vehicle?')">
                    <i class="fas fa-archive"></i> Archive
                </button>
            </form>
        </div>
    </td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
<tr>
    <td colspan="5" class="text-center text-muted">No vehicles found</td>
</tr>
<?php endif; ?>
<?php /**PATH C:\Users\acer\Herd\capstone-proj\resources\views/vehicles/partials/vehicle_table.blade.php ENDPATH**/ ?>