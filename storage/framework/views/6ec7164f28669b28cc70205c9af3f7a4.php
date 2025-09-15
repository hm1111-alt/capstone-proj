<body data-available-resources="<?php echo e(route('available.resources')); ?>">
<div class="modal fade" id="createItineraryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md"><!-- smaller modal -->
    <div class="modal-content rounded-3 shadow">

      <!-- Header -->
      <div class="modal-header d-flex align-items-center" style="background-color:#006400; color:white;">
 <img src="<?php echo e(asset('images/logo1.png')); ?>" alt="CLSU Logo" style="height:25px; margin-right:10px;">
        <h5 class="modal-title fw-bold mb-0 flex-grow-1">Create Itinerary</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- Form -->
      <form id="itineraryForm" action="<?php echo e(route('itineraries.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="modal-body px-3 py-2">

          <!-- Dates -->
          <div class="row g-2 mb-2">
            <div class="col">
              <label for="date_from" class="form-label small fw-semibold text-success">Date From</label>
              <input type="date" name="date_from" id="date_from" class="form-control form-control-sm border-success" required>
            </div>
            <div class="col">
              <label for="date_to" class="form-label small fw-semibold text-success">Date To</label>
              <input type="date" name="date_to" id="date_to" class="form-control form-control-sm border-success" required>
            </div>
          </div>

          <!-- Departure Time -->
          <div class="mb-2">
            <label for="departure_time" class="form-label small fw-semibold text-success">Departure Time</label>
            <input type="time" name="departure_time" id="departure_time" class="form-control form-control-sm border-success" required>
          </div>

          <!-- Driver -->
          <div class="mb-2">
            <label for="driver_id" class="form-label small fw-semibold text-success">Driver</label>
            <select name="driver_id" id="driver_id" class="form-select form-select-sm border-success" required>
              <option value="" disabled selected>-- Select Driver --</option>
              <?php $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($driver->id); ?>" data-position="<?php echo e($driver->position); ?>" data-station="<?php echo e($driver->official_station); ?>">
                  <?php echo e($driver->first_name); ?> <?php echo e($driver->last_name); ?>

                </option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
          <div class="row g-2 mb-2">
            <div class="col">
              <input type="text" id="driver_position" class="form-control form-control-sm border-success" placeholder="Position" readonly>
            </div>
            <div class="col">
              <input type="text" id="driver_station" class="form-control form-control-sm border-success" placeholder="Official Station" readonly>
            </div>
          </div>

          <!-- Vehicle -->
          <div class="mb-2">
            <label for="vehicle_id" class="form-label small fw-semibold text-success">Vehicle</label>
            <select name="vehicle_id" id="vehicle_id" class="form-select form-select-sm border-success" required>
              <option value="" disabled selected>-- Select Vehicle --</option>
              <?php $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($vehicle->id); ?>" data-model="<?php echo e($vehicle->model); ?>" data-type="<?php echo e($vehicle->type); ?>">
                  <?php echo e($vehicle->plate_number); ?>

                </option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
          <div class="row g-2 mb-2">
            <div class="col">
              <input type="text" id="vehicle_model" class="form-control form-control-sm border-success" placeholder="Model" readonly>
            </div>
            <div class="col">
              <input type="text" id="vehicle_type" class="form-control form-control-sm border-success" placeholder="Type" readonly>
            </div>
          </div>

          <!-- Purpose -->
          <div class="mb-2">
            <label for="purpose" class="form-label small fw-semibold text-success">Purpose</label>
            <input type="text" name="purpose" id="purpose" class="form-control form-control-sm border-success" placeholder="Enter purpose" required>
          </div>

          <!-- Destination -->
          <div class="mb-2">
            <label for="destination" class="form-label small fw-semibold text-success">Destination</label>
            <input type="text" name="destination" id="destination" class="form-control form-control-sm border-success" placeholder="Enter destination" required>
          </div>

          <input type="hidden" name="status" value="Pending">
        </div>

        <!-- Footer -->
        <div class="modal-footer py-2">
          <button type="button" class="btn btn-md btn-outline-secondary" data-bs-dismiss="modal"> Cancel
          </button>
          <button type="submit" class="btn btn-md btn-success"> Save 
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {

    // Autofill driver & vehicle info
    $('#driver_id').on('change', function() {
        let selected = $(this).find(':selected');
        $('#driver_position').val(selected.data('position') || '');
        $('#driver_station').val(selected.data('station') || '');
    });

    $('#vehicle_id').on('change', function() {
        let selected = $(this).find(':selected');
        $('#vehicle_model').val(selected.data('model') || '');
        $('#vehicle_type').val(selected.data('type') || '');
    });

    // Date autofill
    $('#date_from').on('change', function() {
        if(!$('#date_to').val()) $('#date_to').val($(this).val());
    });

    // Fetch available drivers & vehicles when date changes
    $('#date_from, #date_to').on('change', function() {
        let dateFrom = $('#date_from').val();
        let dateTo = $('#date_to').val();
        let url = $('body').data('available-resources');

        if (dateFrom && dateTo) {
            $.ajax({
                url: url,
                type: 'GET',
                data: { date_from: dateFrom, date_to: dateTo },
                success: function(res) {
                    // Update driver dropdown
                    let driverSelect = $('#driver_id');
                    driverSelect.empty().append('<option value="" disabled selected>-- Select Driver --</option>');
                    res.drivers.forEach(d => {
                        driverSelect.append(
                            `<option value="${d.id}" data-position="${d.position}" data-station="${d.official_station}">
                                ${d.first_name} ${d.last_name}
                            </option>`
                        );
                    });

                    // Update vehicle dropdown
                    let vehicleSelect = $('#vehicle_id');
                    vehicleSelect.empty().append('<option value="" disabled selected>-- Select Vehicle --</option>');
                    res.vehicles.forEach(v => {
                        vehicleSelect.append(
                            `<option value="${v.id}" data-model="${v.model}" data-type="${v.type}">
                                ${v.plate_number}
                            </option>`
                        );
                    });
                },
                error: function(xhr) {
                    alert('Error fetching available resources: ' + xhr.responseText);
                }
            });
        }
    });

    // AJAX form submission
    $('#itineraryForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if(response.success) {

                    // Add new row to top of table
                    let $newRow = $(response.row);
                    $('#itinerariesTable tbody').prepend($newRow);

                    // Re-number rows
                    $('#itinerariesTable tbody tr').each(function(i){
                        $(this).find('td:first').text(i+1);
                    });

                    // Highlight new row
                    $newRow.addClass('table-success');
                    setTimeout(() => $newRow.removeClass('table-success'), 1500);

                    // Close modal
                    $('#createItineraryModal').modal('hide');
                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open').css('padding-right', '');

                    // Reset form
                    $('#itineraryForm')[0].reset();
                }
            },
            error: function(xhr) {
                alert('Error: ' + xhr.responseText);
            }
        });
    });

});
</script>
<?php /**PATH C:\Users\acer\Herd\capstone-proj\resources\views/admin/itineraries/modal.blade.php ENDPATH**/ ?>