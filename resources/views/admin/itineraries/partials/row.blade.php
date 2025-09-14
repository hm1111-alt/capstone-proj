<tr class="newly-added">
    <td>{{ $loop->iteration ?? '' }}</td>
    <td>{{ $itinerary->driver->first_name }} {{ $itinerary->driver->last_name }}</td>
    <td>{{ $itinerary->vehicle->model }} - {{ $itinerary->vehicle->plate_number }}</td>
    <td>{{ $itinerary->purpose }}</td>
    <td>{{ $itinerary->destination }}</td>
    <td>
        {{ \Carbon\Carbon::parse($itinerary->date_from)->format('M d, Y') }}
        @if($itinerary->date_to && $itinerary->date_to != $itinerary->date_from)
            - {{ \Carbon\Carbon::parse($itinerary->date_to)->format('M d, Y') }}
        @endif
    </td>
    <td>
        @php
            $status = $itinerary->status ?? 'Pending';
            $badgeClass = match($status) {
                'Pending' => 'badge bg-warning text-dark',
                'Ongoing' => 'badge bg-primary',
                'Completed' => 'badge bg-success',
                'Archived' => 'badge bg-secondary',
                default => 'badge bg-info',
            };
        @endphp
        <span class="{{ $badgeClass }}">{{ $status }}</span>
    </td>
    <td class="d-flex gap-1">
        <a href="{{ route('itineraries.show', $itinerary->id) }}" class="btn btn-sm btn-outline-success"><i class="fas fa-file-pdf"></i> View</a>
        <a href="{{ route('itineraries.edit', $itinerary->id) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i> Edit</a>
        <form action="{{ route('itineraries.archive', $itinerary->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="fas fa-archive"></i> Archive</button>
        </form>
    </td>
</tr>
