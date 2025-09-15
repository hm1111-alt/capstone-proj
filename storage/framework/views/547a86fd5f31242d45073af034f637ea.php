<tr id="vehicle-row-<?php echo e($vehicle->id); ?>">
    <td class="vehicle-no"></td> 
    <td style="width:120px;"><?php echo e($vehicle->plate_number); ?></td>
    <td style="min-width:150px;"><?php echo e($vehicle->model); ?></td>
    <td style="width:120px;"><?php echo e($vehicle->type); ?></td>
    <td style="width:220px;" class="text-center">
        <div class="action-buttons">
            <a href="<?php echo e(route('vehicles.show', $vehicle->id)); ?>" class="btn btn-sm btn-outline-primary view-btn">
                <i class="fas fa-eye"></i> View
            </a>
<a href="#" class="btn btn-sm btn-outline-warning edit-btn"
               data-id="<?php echo e($vehicle->id); ?>"
               data-model="<?php echo e($vehicle->model); ?>"
               data-type="<?php echo e($vehicle->type); ?>"
               data-plate="<?php echo e($vehicle->plate_number); ?>"
               data-fuel="<?php echo e($vehicle->fuel_type ?? ''); ?>"
               data-seats="<?php echo e($vehicle->seating_capacity ?? ''); ?>">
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


<script>

function renumberVehicles() {
    $('#vehicle-table-body tr').each(function(index) {
        $(this).find('.vehicle-no').text(index + 1);
    });
}

// Run on page load
document.addEventListener("DOMContentLoaded", renumberVehicles);

// After adding a new row dynamically
function addVehicleRow(newRowHtml) {
    const tbody = document.querySelector("#vehicle-table-body");
    tbody.insertAdjacentHTML("afterbegin", newRowHtml); // Add at the top
    renumberVehicles(); // Fix numbering
}

// After deleting/archiving a row
function removeVehicleRow(vehicleId) {
    document.querySelector(`#vehicle-${vehicleId}`).remove();
    renumberVehicles(); // Fix numbering
}

</script>


<?php /**PATH C:\Users\acer\Herd\capstone-proj\resources\views/vehicles/partials/vehicle_row.blade.php ENDPATH**/ ?>