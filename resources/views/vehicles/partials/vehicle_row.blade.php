<tr id="vehicle-row-{{ $vehicle->id }}">
    <td class="vehicle-no"></td> {{-- leave blank, JS will set numbers --}}
    <td style="width:120px;">{{ $vehicle->plate_number }}</td>
    <td style="min-width:150px;">{{ $vehicle->model }}</td>
    <td style="width:120px;">{{ $vehicle->type }}</td>
    <td style="width:220px;" class="text-center">
        <div class="action-buttons">
            <a href="{{ route('vehicles.show', $vehicle->id) }}" class="btn btn-sm btn-outline-primary view-btn">
                <i class="fas fa-eye"></i> View
            </a>
<a href="#" class="btn btn-sm btn-outline-warning edit-btn"
               data-id="{{ $vehicle->id }}"
               data-model="{{ $vehicle->model }}"
               data-type="{{ $vehicle->type }}"
               data-plate="{{ $vehicle->plate_number }}"
               data-fuel="{{ $vehicle->fuel_type ?? '' }}"
               data-seats="{{ $vehicle->seating_capacity ?? '' }}">
                <i class="fas fa-edit"></i> Edit
            </a>

            <form action="{{ route('vehicles.archive', $vehicle->id) }}" method="POST" class="d-inline">
                @csrf
                @method('PUT')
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


