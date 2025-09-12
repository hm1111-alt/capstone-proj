@extends('layouts.admin')

@section('content')
<div class="container">
    <h3>Vehicle Information</h3>
    <ul>
        <li>Plate No: {{ $vehicle->plate_no }}</li>
        <li>Model: {{ $vehicle->model }}</li>
        <li>Type: {{ $vehicle->type }}</li>
        <li>Status: {{ $vehicle->status }}</li>
    </ul>

    <!-- Tabs -->
    <div class="mt-4">
        <a href="{{ route('admin.vehicles.show', ['id' => $vehicle->id, 'section' => 'travel']) }}" 
           class="btn btn-primary {{ $section == 'travel' ? 'active' : '' }}">
            Travel Records
        </a>

        <a href="{{ route('admin.vehicles.show', ['id' => $vehicle->id, 'section' => 'maintenance']) }}" 
           class="btn btn-secondary {{ $section == 'maintenance' ? 'active' : '' }}">
            Maintenance Records
        </a>
    </div>

    <!-- Content -->
    <div class="mt-3">
        @if($section == 'travel')
            <h4>Travel Records</h4>
            @if($vehicle->travelRecords->count() > 0)
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Driver</th>
                            <th>Departure</th>
                            <th>Arrival</th>
                            <th>Destination</th>
                            <th>Distance (km)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehicle->travelRecords as $record)
                            <tr>
                                <td>{{ $record->driver_name }}</td>
                                <td>{{ $record->departure_date }}</td>
                                <td>{{ $record->arrival_date }}</td>
                                <td>{{ $record->destination }}</td>
                                <td>{{ $record->distance_estimation_in_km }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No travel records found.</p>
            @endif
        @elseif($section == 'maintenance')
            <h4>Maintenance Records</h4>
            @if($vehicle->maintenanceRecords->count() > 0)
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Date Started</th>
                            <th>Date Ended</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vehicle->maintenanceRecords as $record)
                            <tr>
                                <td>{{ $record->maintenance_type }}</td>
                                <td>{{ $record->description }}</td>
                                <td>{{ $record->date_started }}</td>
                                <td>{{ $record->date_ended ?? 'Ongoing' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No maintenance records found.</p>
            @endif
        @endif
    </div>
</div>
@endsection
