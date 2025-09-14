@forelse($drivers as $index => $driver)
<tr id="driver-row-{{ $driver->id }}">
    <td>{{ $drivers->firstItem() + $index }}</td>
    <td>{{ $driver->first_name }} {{ $driver->last_name }}</td>
    <td>{{ $driver->address }}</td>
    <td>{{ $driver->contact_num }}</td>
    <td class="action-buttons">
        <a href="{{ route('drivers.show', $driver->id) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i> View</a>
    <a href="javascript:void(0);" 
   class="btn btn-sm btn-outline-warning edit-driver-btn"
   data-id="{{ $driver->id }}"
   data-first_name="{{ $driver->first_name }}"
   data-last_name="{{ $driver->last_name }}"
   data-email="{{ $driver->email }}"
   data-address="{{ $driver->address }}"
   data-contact="{{ $driver->contact_num }}"
   data-position="{{ $driver->position }}"
   data-station="{{ $driver->official_station }}">
   <i class="fas fa-edit"></i> Edit
</a>


        <form action="{{ route('drivers.destroy', $driver->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Archive this driver?');">
                <i class="fas fa-archive"></i> Archive
            </button>
        </form>
    </td>
</tr>
@empty
<tr>
    <td colspan="5" class="text-center text-muted">No drivers found.</td>
</tr>
@endforelse
