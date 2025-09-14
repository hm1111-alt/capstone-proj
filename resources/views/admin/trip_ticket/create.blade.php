@extends('layouts.app')

@section('content')
<div class="main">
    <div class="header">
        <h1>Create Trip Ticket</h1>
    </div>

    <form action="{{ route('trip_ticket.store') }}" method="POST">
        @csrf

        <!-- Single or Group -->
        <div>
            <label>
                <input type="radio" name="type" value="single" checked> Single
            </label>
            <label>
                <input type="radio" name="type" value="group"> Group
            </label>
        </div>

        <!-- Add other fields -->
        <div>
            <label>Travel Order ID</label>
            <input type="text" name="travel_order_id">
        </div>

        <div>
            <label>Vehicle ID</label>
            <input type="text" name="vehicle_id">
        </div>

        <div>
            <label>Driver ID</label>
            <input type="text" name="driver_id">
        </div>

        <div>
            <label>Trip Ticket No</label>
            <input type="text" name="trip_ticket_no">
        </div>

        <div>
            <label>Time</label>
            <input type="time" name="time">
        </div>

        <div>
            <label>Date From</label>
            <input type="date" name="date_from">
        </div>

        <div>
            <label>Date To</label>
            <input type="date" name="date_to">
        </div>

        <div>
            <label>Employee Names</label>
            <input type="text" name="employee_names">
        </div>

        <div>
            <label>Head of the Party</label>
            <input type="text" name="head_of_the_party">
        </div>

        <div>
            <label>Destination</label>
            <input type="text" name="destination">
        </div>

        <div>
            <label>Vehicle Name</label>
            <input type="text" name="vehicle_name">
        </div>

        <div>
            <label>Driver Name</label>
            <input type="text" name="driver_name">
        </div>

        <div>
            <label>Status</label>
            <input type="text" name="status">
        </div>

        <button type="submit">Create Trip Ticket</button>
    </form>
</div>
@endsection
