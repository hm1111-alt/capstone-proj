<h2><?php echo e($driver->first_name); ?> <?php echo e($driver->last_name); ?> - Completed Trips</h2>
<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>No.</th>
            <th>Vehicle</th>
            <th>Destination</th>
            <th>Departure Date</th>
            <th>Arrival Date</th>
            <th>Distance (km)</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $trips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($loop->iteration); ?></td>
            <td><?php echo e($trip->vehicle->plate_number ?? 'N/A'); ?></td>
            <td><?php echo e($trip->destination ?? 'N/A'); ?></td>
            <td><?php echo e(\Carbon\Carbon::parse($trip->date_from)->format('F d, Y')); ?></td>
            <td><?php echo e(\Carbon\Carbon::parse($trip->date_to)->format('F d, Y')); ?></td>
            <td><?php echo e($trip->distance ?? '—'); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
<?php /**PATH C:\Users\rogel\Herd\motor-pool\resources\views/drivers/pdf.blade.php ENDPATH**/ ?>