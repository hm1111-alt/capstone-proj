<tr class="newly-added">
    <td><?php echo e($loop->iteration ?? ''); ?></td>
    <td><?php echo e($itinerary->driver->first_name); ?> <?php echo e($itinerary->driver->last_name); ?></td>
    <td><?php echo e($itinerary->vehicle->model); ?> - <?php echo e($itinerary->vehicle->plate_number); ?></td>
    <td><?php echo e($itinerary->purpose); ?></td>
    <td><?php echo e($itinerary->destination); ?></td>
    <td>
        <?php echo e(\Carbon\Carbon::parse($itinerary->date_from)->format('M d, Y')); ?>

        <?php if($itinerary->date_to && $itinerary->date_to != $itinerary->date_from): ?>
            - <?php echo e(\Carbon\Carbon::parse($itinerary->date_to)->format('M d, Y')); ?>

        <?php endif; ?>
    </td>
    <td>
        <?php
            $status = $itinerary->status ?? 'Pending';
            $badgeClass = match($status) {
                'Pending' => 'badge bg-warning text-dark',
                'Ongoing' => 'badge bg-primary',
                'Completed' => 'badge bg-success',
                'Archived' => 'badge bg-secondary',
                default => 'badge bg-info',
            };
        ?>
        <span class="<?php echo e($badgeClass); ?>"><?php echo e($status); ?></span>
    </td>
    <td class="d-flex gap-1">
        <a href="<?php echo e(route('itineraries.show', $itinerary->id)); ?>" class="btn btn-sm btn-outline-success"><i class="fas fa-file-pdf"></i> View</a>
        <a href="<?php echo e(route('itineraries.edit', $itinerary->id)); ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i> Edit</a>
        <form action="<?php echo e(route('itineraries.archive', $itinerary->id)); ?>" method="POST" onsubmit="return confirm('Are you sure?');">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="fas fa-archive"></i> Archive</button>
        </form>
    </td>
</tr>
<?php /**PATH C:\Users\rogel\Herd\motor-pool\resources\views/admin/itineraries/partials/row.blade.php ENDPATH**/ ?>