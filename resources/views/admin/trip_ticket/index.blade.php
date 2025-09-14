<!DOCTYPE html>
<html>
<head>
    <title>Trip Tickets</title>
</head>
<body>
    <h1>Trip Tickets</h1>
    <p>This is the Trip Ticket page.</p>
    <div style="display:flex; align-items:center; gap:10px;">
    <input type="text" id="search" placeholder="Search..." style="padding:6px; border:1px solid #ccc; border-radius:4px;">
    <button id="openItineraryModal" style="background-color:#004d00; color:white; padding:8px 12px; border-radius:6px; border:none; cursor:pointer;">
    Create Itinerary
</button>

</div>
<select name="vehicle_id">
    @foreach ($vehicles as $vehicle)
        <option value="{{ $vehicle->id }}">{{ $vehicle->plate_number }}</option>
    @endforeach
</select>

<!-- Modal -->
<div id="openitineraryModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); justify-content:center; align-items:center; z-index:1000;">
    <div style="background:white; padding:20px; border-radius:10px; width:500px; max-height:90vh; overflow-y:auto;">
        <h2 style="margin-bottom:15px; color:#004d00;">Create Itinerary</h2>
        
        <form method="POST" action="{{ route('itinerary.store') }}">
            @csrf

            <label>Travel Order</label>
            <select name="travel_order_id" required>
                <option value="">Select</option>
                @foreach($approvedOrders as $order)
                    <option value="{{ $order->id }}">Order #{{ $order->id }}</option>
                @endforeach
            </select>

            <label>Vehicle</label>
            <select name="vehicle_id" required>
                <option value="">Select</option>
                @foreach($vehicles as $vehicle)
                    <option value="{{ $vehicle->id }}">{{ $vehicle->vehicle_name }}</option>
                @endforeach
            </select>

            <label>Driver</label>
            <select name="driver_id" required>
                <option value="">Select</option>
                @foreach($drivers as $driver)
                    <option value="{{ $driver->id }}">{{ $driver->driver_name }}</option>
                @endforeach
            </select>

            <label>Itinerary No.</label>
            <input type="text" name="itinerary_no" required>

            <label>Time</label>
            <input type="time" name="time" required>

            <label>Date From</label>
            <input type="date" name="date_from" required>

            <label>Date To</label>
            <input type="date" name="date_to" required>

            <label>Employee Names</label>
            <textarea name="employee_names" required></textarea>

            <label>Head of the Party</label>
            <input type="text" name="head_of_the_party" required>

            <label>Destination</label>
            <input type="text" name="destination" required>

            <div style="margin-top:15px; display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" id="closeItineraryModal" style="padding:8px 12px; background:#ccc; border:none; border-radius:6px;">Cancel</button>
                <button type="submit" style="padding:8px 12px; background:#004d00; color:white; border:none; border-radius:6px;">Save</button>
            </div>
        </form>
    </div>
</div>
<script>
document.getElementById('openItineraryModal').addEventListener('click', () => {
    document.getElementById('itineraryModal').style.display = 'flex';
});

document.getElementById('closeItineraryModal').addEventListener('click', () => {
    document.getElementById('itineraryModal').style.display = 'none';
});
</script>
</body>
</html>
