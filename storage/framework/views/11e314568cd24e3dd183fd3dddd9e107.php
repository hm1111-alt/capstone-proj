<!-- Travel History -->
<div class="mt-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h4 style="color: #004d00; font-weight: 700;">Vehicle Travel History</h4>
        <!-- Live Search Bar -->
        <input type="text" id="searchHistory" class="form-control form-control-sm" 
               placeholder="Search history..." style="width: 250px; border: 1px solid #004d00; border-radius: 6px;">
    </div>

    <div class="table-responsive" id="historyTable">
        <table class="table table-striped table-bordered align-middle">
            <thead style="background-color: #004d00; color: #fff; font-weight: 600;">
                <tr>
                    <th>No.</th>
                    <th>Driver</th>
                    <th>Destination</th>
                    <th>Departure Date</th>
                    <th>Arrival Date</th>
                    <th>Distance (km)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $completedItineraries = $vehicle->itineraries
                        ->sortByDesc('date_from')
                        ->where('status', 'Completed')
                        ->take(10);
                ?>

                <?php $__empty_1 = true; $__currentLoopData = $completedItineraries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $itinerary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($i + 1); ?></td>
                        <td><?php echo e($itinerary->driver->name ?? 'N/A'); ?></td>
                        <td><?php echo e($itinerary->destination ?? 'N/A'); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($itinerary->date_from)->format('F d, Y')); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($itinerary->date_to)->format('F d, Y')); ?></td>
                        <td><?php echo e($itinerary->distance ?? '—'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">No completed travel history found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php /**PATH C:\Users\rogel\Herd\motor-pool\resources\views/vehicles/partials/history_table.blade.php ENDPATH**/ ?>