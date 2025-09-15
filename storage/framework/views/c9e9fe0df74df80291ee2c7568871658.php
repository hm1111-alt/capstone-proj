<!-- Create Trip Ticket Modal -->
<div class="modal fade" id="createTripTicketModal" tabindex="-1" aria-labelledby="createTripTicketModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content shadow-lg border-0 rounded-4">

      <!-- Header -->
      <div class="modal-header" style="background-color:#006400; color:white;" class="d-flex align-items-center">
       <img src="<?php echo e(asset('images/logo1.png')); ?>" alt="CLSU Logo" style="height:25px; margin-right:10px;">
        <h5 class="modal-title fw-bold mb-0 flex-grow-1" id="createItineraryLabel">
            Create Trip Ticket
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Form -->
      <form action="<?php echo e(route('trip_ticket.store')); ?>" method="POST" id="tripTicketForm">
        <?php echo csrf_field(); ?>

        <!-- Hidden fields -->
        <input type="hidden" name="destination" id="hidden_destination">
        <input type="hidden" name="date" id="hidden_date">
        <input type="hidden" name="transportation" id="hidden_transportation">

        <!-- Body -->
        <div class="modal-body p-4" style="background-color:#f9fff9;">

          <!-- Step 1: Pick an Itinerary -->
          <select id="itinerary_id" name="itinerary_id" class="form-select border-success mb-3" required>
            <option value="">Select Itinerary</option>
            <?php $__currentLoopData = $itineraries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $itinerary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($itinerary->id); ?>"
                    data-driver="<?php echo e($itinerary->driver->first_name ?? ''); ?> <?php echo e($itinerary->driver->last_name ?? ''); ?>"
                    data-vehicle="<?php echo e($itinerary->vehicle->model ?? ''); ?>"
                    data-plate="<?php echo e($itinerary->vehicle->plate_number ?? ''); ?>"
                    data-departure="<?php echo e($itinerary->departure_time ?? ''); ?>"
                    data-datefrom="<?php echo e($itinerary->date_from); ?>"
                    data-dateto="<?php echo e($itinerary->date_to); ?>"
                    data-destination="<?php echo e($itinerary->destination); ?>"
                    data-purpose="<?php echo e($itinerary->purpose); ?>"
                >
                    <?php echo e($itinerary->driver->first_name ?? ''); ?> <?php echo e($itinerary->driver->last_name ?? ''); ?> - <?php echo e($itinerary->destination); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>

          <!-- Step 2: Auto-filled Details -->
          <div id="itineraryDetails" style="display:none;">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Driver</label>
                <input type="text" id="driver_name" class="form-control" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label">Vehicle</label>
                <input type="text" id="vehicle_info" class="form-control" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label">Plate Number</label>
                <input type="text" id="plate_number" class="form-control" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label">Departure Time</label>
                <input type="text" id="departure_time" class="form-control" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label">Date From</label>
                <input type="text" id="date_from" class="form-control" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label">Date To</label>
                <input type="text" id="date_to" class="form-control" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label">Destination</label>
                <input type="text" id="destination" class="form-control" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label">Purpose</label>
                <input type="text" id="purpose" class="form-control" readonly>
              </div>
            </div>

            <!-- Step 3: Passenger/s Section -->
            <div class="mb-3 mt-3">
                <label class="form-label fw-bold text-success">Passenger/s</label>
                <div id="passenger-wrapper">
                    <div class="passenger-row border p-3 mb-2 rounded">
                        <div class="mb-2">
                            <label class="form-label">Passenger</label>
                            <input type="text" name="passengers[]" class="form-control border-success" placeholder="Enter passenger name" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Purpose</label>
                            <input type="text" name="purposes[]" class="form-control border-success" placeholder="Purpose" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Destination</label>
                            <input type="text" name="destinations[]" class="form-control border-success" placeholder="Destination" required>
                        </div>
                        <div class="text-end">
                            <button type="button" class="btn btn-clsu-green add-passenger">+</button>
                            <button type="button" class="btn btn-clsu-gold remove-passenger">-</button>
                        </div>
                    </div>
                </div>
            </div>

          </div> <!-- end itineraryDetails -->

        </div> <!-- end modal-body -->

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-success">Save Trip Ticket</button>
        </div>

      </form>
    </div>
  </div>
</div>

<!-- CLSU Button & Input Styles -->
<style>
.btn-clsu-green { background-color: #006400; color: #fff; border: none; font-weight: bold; padding: 0.45rem 0.9rem; border-radius: 8px; transition: 0.2s; }
.btn-clsu-green:hover { background-color: #004d00; }
.btn-clsu-gold { background-color: #ffb300; color: #fff; border: none; font-weight: bold; padding: 0.45rem 0.9rem; border-radius: 8px; transition: 0.2s; }
.btn-clsu-gold:hover { background-color: #e6a100; }
.form-control.border-success, .form-select.border-success { border: 2px solid #006400 !important; border-radius: 10px; box-shadow: none !important; }
.passenger-row { background-color: #f1fff1; }
</style>

<!-- JS -->
<script>
document.addEventListener("DOMContentLoaded", function () {
  const itinerarySelect = document.getElementById("itinerary_id");
  const details = document.getElementById("itineraryDetails");

  itinerarySelect.addEventListener("change", function () {
    const selected = this.options[this.selectedIndex];
    if (selected.value) {
      details.style.display = "block";

      function formatTime(time24) {
        if (!time24) return "";
        let [h, m, s] = time24.split(":");
        h = parseInt(h); let ampm = h >= 12 ? "PM" : "AM";
        h = h % 12 || 12;
        return `${h}:${m} ${ampm}`;
      }

      document.getElementById("driver_name").value = selected.dataset.driver || '';
      document.getElementById("vehicle_info").value = selected.dataset.vehicle || '';
      document.getElementById("plate_number").value = selected.dataset.plate || '';
      document.getElementById("departure_time").value = formatTime(selected.dataset.departure || '');
      document.getElementById("date_from").value = selected.dataset.datefrom || '';
      document.getElementById("date_to").value = selected.dataset.dateto || '';
      document.getElementById("destination").value = selected.dataset.destination || '';
      document.getElementById("purpose").value = selected.dataset.purpose || '';

      document.getElementById("hidden_destination").value = selected.dataset.destination || '';
      document.getElementById("hidden_date").value = selected.dataset.datefrom || '';
      document.getElementById("hidden_transportation").value = selected.dataset.vehicle || '';
    } else {
      details.style.display = "none";
    }
  });

  // Passenger/s Add/Remove
  const passengerWrapper = document.getElementById("passenger-wrapper");
  passengerWrapper.addEventListener("click", function(e) {
    if (e.target.classList.contains("add-passenger")) {
      const total = passengerWrapper.querySelectorAll(".passenger-row").length;
      if (total < 25) {
        const newRow = passengerWrapper.querySelector(".passenger-row").cloneNode(true);
        newRow.querySelectorAll("input").forEach(input => input.value = "");
        passengerWrapper.appendChild(newRow);
      } else alert("Maximum 25 passengers allowed.");
    }
    if (e.target.classList.contains("remove-passenger")) {
      const total = passengerWrapper.querySelectorAll(".passenger-row").length;
      if (total > 1) e.target.closest(".passenger-row").remove();
      else alert("At least one passenger is required.");
    }
  });
});
</script>
<?php /**PATH C:\Users\acer\Herd\capstone-proj\resources\views/trip_ticket/modal-create.blade.php ENDPATH**/ ?>