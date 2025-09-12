<!DOCTYPE html>
<html>
<head>
    <title>Vehicle Travel Records</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Vehicle Travel Records</h2>
    <p><strong>Model:</strong> {{ $vehicle->model }} <br>
       <strong>Plate Number:</strong> {{ $vehicle->plate_number }}</p>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Driver</th>
                <th>Departure Date</th>
                <th>Arrival Date</th>
                <th>Destination</th>
                <th>Distance (km)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($vehicle->travelRecords as $index => $record)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $record->driver->name }}</td>
                    <td>{{ $record->departure_date }}</td>
                    <td>{{ $record->arrival_date }}</td>
                    <td>{{ $record->destination }}</td>
                    <td>{{ $record->distance_km }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
