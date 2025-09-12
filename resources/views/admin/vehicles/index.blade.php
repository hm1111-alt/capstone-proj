@extends('layouts.admin')

@section('content')
<div class="header">
    <h2>Vehicles</h2>
</div>

<table border="1" cellpadding="10" cellspacing="0" width="100%">
    <thead style="background: #374151; color:white;">
        <tr>
            <th>ID</th>
            <th>Classification</th>
            <th>Plate No</th>
            <th>Model</th>
            <th>Fuel Type</th>
            <th>Seating Capacity</th>
            <th>Registration Date</th>
            <th>Status</th>
            <th>Image</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($vehicles as $vehicle)
        <tr>
            <td>{{ $vehicle->id }}</td>
            <td>{{ $vehicle->classification }}</td>
            <td>{{ $vehicle->plate_no }}</td>
            <td>{{ $vehicle->model }}</td>
            <td>{{ $vehicle->fuel_type }}</td>
            <td>{{ $vehicle->seating_capacity }}</td>
            <td>{{ $vehicle->vehicle_registration_date }}</td>
            <td>{{ $vehicle->status }}</td>
            <td>
                @if($vehicle->image)
                    <img src="{{ asset('storage/' . $vehicle->image) }}" alt="Vehicle Image" width="80">
                @else
                    No Image
                @endif
            </td>
            <td>
                <a href="{{ route('admin.vehicles.show', $vehicle->id) }}">View</a>
                <a href="{{ route('admin.vehicles.edit', $vehicle->id) }}">Edit</a>
            </td>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="10" style="text-align:center;">No vehicles found</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
