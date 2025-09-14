<tr class="align-middle newly-added">
    <td></td> <!-- JS will renumber -->
    <td>{{ $itinerary->driver->name ?? '-' }}</td>
    <td>
        @if($itinerary->vehicle)
            {{ $itinerary->vehicle->model }} - {{ $itinerary->vehicle->plate_number }}
        @else
            -
        @endif
    </td>
    <td>{{ $itinerary->purpose }}</td>
    <td>{{ $itinerary->destination }}</td>
    <td>
        @if($itinerary->date_from == $itinerary->date_to)
            {{ \Carbon\Carbon::parse($itinerary->date_from)->format('M d, Y') }}
        @else
            {{ \Carbon\Carbon::parse($itinerary->date_from)->format('M d, Y') }} - 
            {{ \Carbon\Carbon::parse($itinerary->date_to)->format('M d, Y') }}
        @endif
    </td>
    <td><span class="badge bg-warning text-dark">Pending</span></td>
    <td class="text-center">
        <a href="{{ route('itineraries.show', $itinerary->id) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i> View</a>
        <a href="{{ route('itineraries.edit', $itinerary->id) }}" class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i> Edit</a>
        <form action="{{ route('itineraries.archive', $itinerary->id) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-archive"></i> Archive</button>
        </form>
    </td>
</tr>
<script>// AJAX form submission
$('#itineraryForm').on('submit', function(e) {
    e.preventDefault();

    $.ajax({
        url: $(this).attr('action'),
        type: 'POST',
        data: $(this).serialize(),
        success: function(response) {
            if(response.success) {
                // Add new row to Pending table
                let $newRow = $(response.row);
                $('#pendingTable tbody').prepend($newRow);

                // Renumber rows
                $('#pendingTable tbody tr').each(function(i){
                    $(this).find('td:first').text(i + 1);
                });

                // Highlight new row
                $newRow.addClass('table-success');
                setTimeout(() => $newRow.removeClass('table-success newly-added'), 1500);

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
</script>