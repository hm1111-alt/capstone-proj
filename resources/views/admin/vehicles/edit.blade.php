@extends('layouts.admin')

@section('content')
<div>
    <h2>Edit Vehicle</h2>

    <form action="{{ route('admin.vehicles.update', $vehicle->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Classification</label>
        <select name="classification" required>
            <option value="Van Vehicle" {{ $vehicle->classification == 'Van Vehicle' ? 'selected' : '' }}>Van Vehicle</option>
            <option value="Small Vehicle" {{ $vehicle->classification == 'Small Vehicle' ? 'selected' : '' }}>Small Vehicle</option>
            <option value="Truck" {{ $vehicle->classification == 'Truck' ? 'selected' : '' }}>Truck</option>
            <option value="Philscat Vehicle" {{ $vehicle->classification == 'Philscat Vehicle' ? 'selected' : '' }}>Philscat Vehicle</option>
        </select>

        <label>Plate No</label>
        <input type="text" name="plate_no" value="{{ $vehicle->plate_no }}" required>

        <label>Model</label>
        <input type="text" name="model" value="{{ $vehicle->model }}" required>

        <label>Fuel Type</label>
        <input type="text" name="fuel_type" value="{{ $vehicle->fuel_type }}" required>

        <label>Seating Capacity</label>
        <input type="number" name="seating_capacity" value="{{ $vehicle->seating_capacity }}" required>

        <label>Registration Date</label>
        <input type="date" name="vehicle_registration_date" value="{{ $vehicle->vehicle_registration_date }}" required>

        <label>Status</label>
        <select name="status" required>
            <option value="Available" {{ $vehicle->status == 'Available' ? 'selected' : '' }}>Available</option>
            <option value="In Use" {{ $vehicle->status == 'In Use' ? 'selected' : '' }}>In Use</option>
            <option value="Under Maintenance" {{ $vehicle->status == 'Under Maintenance' ? 'selected' : '' }}>Under Maintenance</option>
            <option value="Archived" {{ $vehicle->status == 'Archived' ? 'selected' : '' }}>Archived</option>
        </select>

        <label>Image</label>
        @if($vehicle->image)
            <img src="{{ asset('storage/' . $vehicle->image) }}" alt="Vehicle Image" width="100"><br>
        @endif
        <input type="file" name="image">

        <br><br>
        <button type="submit">Update Vehicle</button>
    </form>

    <br>
    <a href="{{ route('admin.vehicles.index') }}">⬅ Back to Vehicles</a>
</div>
@endsection
