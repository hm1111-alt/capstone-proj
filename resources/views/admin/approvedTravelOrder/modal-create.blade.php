<div class="modal fade" id="createItineraryModal" tabindex="-1" aria-labelledby="createItineraryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title fw-bold" id="createItineraryModalLabel">
          <i class="fas fa-route me-2"></i> Create New Itinerary
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Form -->
      <form action="{{ route('itineraries.store') }}" method="POST">
        <div class="modal-body px-4 py-3">

          <!-- Employee & Destination -->
          <div class="row mb-3">
            <div class="col">
              <label for="employee_name" class="form-label fw-semibold">Employee Name</label>
              <input type="text" name="employee_name" id="employee_name" class="form-control border-success shadow-sm" placeholder="Enter employee name" required>
            </div>
            <div class="col">
              <label for="destination" class="form-label fw-semibold">Destination</label>
              <input type="text" name="destination" id="destination" class="form-control border-success shadow-sm" placeholder="Enter destination" required>
            </div>
          </div>

          <!-- Purpose -->
          <div class="mb-3">
            <label for="purpose" class="form-label fw-semibold">Purpose</label>
            <textarea name="purpose" id="purpose" class="form-control border-success shadow-sm" rows="2" placeholder="Enter purpose" required></textarea>
          </div>

          <!-- Dates -->
          <div class="row mb-3">
            <div class="col">
              <label for="date_from" class="form-label fw-semibold">Date From</label>
              <input type="date" name="date_from" id="date_from" class="form-control border-success shadow-sm" required>
            </div>
            <div class="col">
              <label for="date_to" class="form-label fw-semibold">Date To (Optional)</label>
              <input type="date" name="date_to" id="date_to" class="form-control border-success shadow-sm">
            </div>
          </div>

          <!-- Departure Time -->
          <div class="mb-3">
            <label for="departure_time" class="form-label fw-semibold">Departure Time</label>
            <input type="time" name="departure_time" id="departure_time" class="form-control border-success shadow-sm" required>
          </div>

          <!-- Vehicle Info -->
          <div class="row mb-3">
            <div class="col">
              <label for="means_of_transportation" class="form-label fw-semibold">Means of Transportation</label>
              <select name="means_of_transportation" id="means_of_transportation" class="form-select border-success shadow-sm" required>
                <option value="" disabled selected>-- Select --</option>
                <option value="University Vehicle">University Vehicle</option>
                <option value="Rental">Rental</option>
                <option value="Commute">Commute</option>
              </select>
            </div>
            <div class="col">
              <label for="vehicle_plate_no" class="form-label fw-semibold">Vehicle Plate No.</label>
              <input type="text" name="vehicle_plate_no" id="vehicle_plate_no" class="form-control border-success shadow-sm" placeholder="Ex: ABC-1234">
            </div>
          </div>

          <!-- Driver & Vehicle Dropdowns -->
          <div class="row mb-3">
            <div class="col">
              <label for="driver_id" class="form-label fw-semibold">Driver</label>
              <select name="driver_id" id="driver_id" class="form-select border-success shadow-sm" required>
                <option value="" disabled selected>-- Select Driver --</option>
                @foreach($drivers as $driver)
                  <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                @endforeach
              </select>
            </div>

            <div class="col">
              <label for="vehicle_id" class="form-label fw-semibold">Vehicle</label>
              <select name="vehicle_id" id="vehicle_id" class="form-select border-success shadow-sm" required>
                <option value="" disabled selected>-- Select Vehicle --</option>
                @foreach($vehicles as $vehicle)
                  <option value="{{ $vehicle->id }}">{{ $vehicle->plate_no }} - {{ $vehicle->model }}</option>
                @endforeach
              </select>
            </div>
          </div>

        </div>

        <!-- Footer -->
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
            <i class="fas fa-times-circle me-1"></i> Cancel
          </button>
          <button type="submit" class="btn btn-success">
            <i class="fas fa-save me-1"></i> Save Itinerary
          </button>
        </div>
      </form>

    </div>
  </div>
</div>
