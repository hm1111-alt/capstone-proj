@forelse($vehicles as $index => $vehicle)
<tr id="vehicle-row-{{ $vehicle->id }}">
    <td style="width:50px;">{{ $vehicles->firstItem() + $index }}</td> {{-- Correct numbering across pages --}}
    <td style="width:120px;">{{ $vehicle->plate_number }}</td>
    <td style="min-width:150px;">{{ $vehicle->model }}</td>
    <td style="width:120px;">{{ $vehicle->type }}</td>
    <td style="width:220px;" class="text-center">
        <div class="action-buttons">
            <a href="{{ route('vehicles.show', $vehicle->id) }}" 
               class="btn btn-sm btn-outline-primary view-btn">
                <i class="fas fa-eye"></i> View
            </a>

            <a href="{{ route('vehicles.edit', $vehicle->id) }}" 
               class="btn btn-sm btn-outline-warning edit-btn" 
               data-id="{{ $vehicle->id }}"
               data-model="{{ $vehicle->model }}"
               data-type="{{ $vehicle->type }}"
               data-plate="{{ $vehicle->plate_number }}">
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
@empty
<tr>
    <td colspan="5" class="text-center text-muted">No vehicles found</td>
</tr>
@endforelse
