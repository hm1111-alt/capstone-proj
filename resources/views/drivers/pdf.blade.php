<h2>{{ $driver->first_name }} {{ $driver->last_name }} - Completed Trips</h2>
<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>No.</th>
            <th>Vehicle</th>
            <th>Destination</th>
            <th>Departure Date</th>
            <th>Arrival Date</th>
            <th>Distance (km)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($trips as $trip)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $trip->vehicle->plate_number ?? 'N/A' }}</td>
            <td>{{ $trip->destination ?? 'N/A' }}</td>
            <td>{{ \Carbon\Carbon::parse($trip->date_from)->format('F d, Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($trip->date_to)->format('F d, Y') }}</td>
            <td>{{ $trip->distance ?? '—' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
