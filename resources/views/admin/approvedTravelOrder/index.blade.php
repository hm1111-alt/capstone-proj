<!DOCTYPE html>
<html lang="en">
    <script src="https://unpkg.com/lucide@latest"></script>
<script>
  lucide.createIcons();
</script>

<head>
  <meta charset="UTF-8" />
 <title>Motor Pool | Admin</title>
  <link rel="icon" type="image/png" href="images/logo2.png">
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>

/* ===== General Reset ===== */
*, *::before, *::after {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}
body {
  font-family: Arial, sans-serif;
  background-color: #f4f4f4;
  min-height: 100vh;
  overflow-x: hidden;
}

   .sidebar {
      width: 220px;
      background-color: #008000;
      color: white;
      padding-top: 15px;
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      display: flex;
      flex-direction: column;
      overflow-y: auto;
    }

    .sidebar .logo {
      width: 160px;
      margin: 0 auto 20px auto;
      display: block;
      user-select: none;
    }

    .sidebar nav {
      display: flex;
      flex-direction: column;
    }

    .sidebar nav a {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 16px;
      color: white;
      font-weight: 600;
      text-decoration: none;
      transition: background-color 0.25s ease, color 0.25s ease;
    }

    .sidebar nav a i {
      width: 20px;
      text-align: center;
      font-size: 16px;
    }

    .sidebar nav a.active,
    .sidebar nav a:hover {
      background-color: #d5e8d4;
      color: #004d00;
    }

    .sidebar form {
      margin-top: auto;
      padding: 16px;
    }

    .sidebar form button {
      width: 100%;
      background-color: #d5e8d4;
      border: none;
      color: #004d00;
      font-weight: 700;
      padding: 10px;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.25s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .sidebar form button:hover {
      background-color: #c0dbbe;
    }
        /* Main content */
        .main { margin-left:220px; flex-grow:1; padding:20px; }
        
.header {
  background-color: #fff;
  padding: 12px 20px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.05);
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-bottom: 20px;
}
.icon-btn {
  cursor: pointer;
  padding: 6px;
  border-radius: 6px;
  transition: background 0.2s;
}
.icon-btn:hover {
  background-color: #f0f0f0;
}

        /* Cards */
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:20px; margin-bottom: 20px; }
        .card { background-color:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 5px rgba(0,0,0,0.05); text-align:center; }
        .card h3 { color:#004d00; margin-bottom:10px; font-size:16px; font-weight:600; }
        .card p { font-size:24px; font-weight:bold; color:#008000; }

        /* Search + Button */
     /* Search Bar */

.search-bar {
  display: flex;
  align-items: center;
  border: 1px solid green;
  border-radius: 6px;
  overflow: hidden;
  height: 30px;
  box-sizing: border-box;
  font-size: 14px;
}

.search-bar input {
  flex: 1;
  border: none;
  padding: 8px 10px;
  outline: none;
  font-size: 14px;
  background-color: inherit;
}
.search-bar button {
  background: #008000;
  color: white;
  border: none;
  padding: 8px 10px;
  cursor: pointer;
}

.search-bar button:hover {
    background:  #006600;
}
 .btn-itinerary{
  background-color: #008000;;       /* CLSU dark green */
  color: #fff;                     /* white text */
  font-weight: 600;
  padding: 10px 16px;
  border-radius: 8px;
  border: none;
  display: flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
  transition: background 0.3s, transform 0.2s, box-shadow 0.2s;
  font-size: 14px;
}

.btn-itinerary i {
  font-size: 16px;
}

/* Hover Effect */
.btn-itinerary:hover {
  background-color:  #006600 ;     /* lighter green */
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
  transform: translateY(-1px);
}

/* Optional: Active / Click Effect */
.btn-itinerary:active {
  background-color: #003300;
  transform: translateY(0);
  box-shadow: none;
}
     /* Table */
table {
  width: 100%;
  border-collapse: collapse;
  background: #fff;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}
thead {
  background: #008000;
  color: white;
}
th, td {
  padding: 12px;
  text-align: center;
  border-bottom: 1px solid #eee;
}
tbody tr:hover {
  background: #f9f9f9;
}

        /* Pagination */
.pagination {
  display: flex;
  justify-content: flex-end;
  margin-top: 15px;
  gap: 5px;
  font-size: 13px;
}
.pagination a, .pagination span {
  padding: 4px 10px;
  border: 1px solid #ccc;
  border-radius: 5px;
  background: #fff;
  color: #333;
  text-decoration: none;
  transition: background 0.15s ease;
}
.pagination a:hover {
  background: #f0f0f0;
}
.pagination .active {
  background: #008000;
  color: white;
  border-color: #008000;
}
.pagination .disabled {
  background: #f9f9f9;
  color: #aaa;
  cursor: not-allowed;
}
.logo-link .logo {
  width: 100px;        /* Smaller width, similar to icon size */
  height: auto;
  margin: 0;
  display: block;
  user-select: none;
}
.main h2 {
    font-size: 28px;
    font-weight: 700;
    color: #004d00;
}
    </style>
</head>
<body>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

    <div class="sidebar">
         <a href="{{ route('dashboard') }}" class="logo-link">
      <img src="{{ asset('images/logo1.png') }}" alt="Motorpool Logo" class="logo" />
    </a>  
        <nav>
          <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
          <a href="{{ route('approvedTravelOrder.index') }}" class="active"><i class="fas fa-file-alt"></i> Itinerary</a>
          <a href="{{ route('trip_ticket.index') }}"><i class="fas fa-bus"></i> Trip Ticket</a>
          <a href="{{ route('vehicles.index') }}"><i class="fas fa-car"></i> Vehicles</a>
          <a href="{{ route('drivers.index') }}"><i class="fas fa-id-badge"></i> Drivers</a>
        </nav>
    </div>

  <div class="main">
    <div class="header">
  <div class="dropdown">
    <i data-lucide="user" class="icon-btn"></i>
  </div>
</div>
  
  <div style="display:flex; justify-content:flex-end; align-items:center; gap:10px; margin-bottom:20px;">
    <!-- Search Bar -->
    <form class="search-bar" method="GET" action="{{ route('trip_ticket.index') }}">
        <input type="text" name="search" placeholder="Search..." value="{{ request('search') }}">
        <button type="submit"><i data-lucide="search"></i></button>
    </form>
    
    <!-- Create Itinerary Button -->
    <button type="button" class="btn-itinerary" data-bs-toggle="modal" data-bs-target="#createItineraryModal">
        <i class="fas fa-plus-circle"></i> Create Itinerary
    </button>
</div>

<div class="modal fade" id="createItineraryModal" tabindex="-1" aria-labelledby="createItineraryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title fw-bold" id="createItineraryModalLabel">
          <i class="fas fa-route me-2"></i> Create New Itinerary
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

    <!-- Form -->
<form action="{{ route('itineraries.store') }}" method="POST">
    @csrf
    <div class="modal-body px-4 py-3">
    <div class="row mb-3">
     
    
      <!-- Date From, Date To -->
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="date_from" class="form-label fw-semibold">Date From</label>
                <input type="date" name="date_from" id="date_from" class="form-control border-success shadow-sm" required>
            </div>
            <div class="col-md-6">
                <label for="date_to" class="form-label fw-semibold">Date To (Optional)</label>
                <input type="date" name="date_to" id="date_to" class="form-control border-success shadow-sm">
            </div>
        </div>

        <!-- Place to be Visited, Departure Time -->
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="destination" class="form-label fw-semibold">Place to be Visited</label>
                <input type="text" name="destination" id="destination" class="form-control border-success shadow-sm" placeholder="Enter place to be visited" required>
            </div>
            <div class="col-md-6">
                <label for="departure_time" class="form-label fw-semibold">Departure Time</label>
                <input type="time" name="departure_time" id="departure_time" class="form-control border-success shadow-sm" required>
            </div>
        </div>
          <!-- Driver, Position, Official Station -->
<div class="row mb-3">
    <div class="col-md-4">
        <label for="driver_id" class="form-label fw-semibold">Driver</label>
        <select name="driver_id" id="driver_id" class="form-select border-success shadow-sm" 
            required
            data-drivers='@json($drivers->mapWithKeys(fn($driver) => [$driver->id => ["position" => $driver->position, "official_station" => $driver->official_station]]))'>
            <option value="" disabled selected>-- Select Driver --</option>
            @foreach($drivers as $driver)
                <option value="{{ $driver->id }}">{{ $driver->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label for="position" class="form-label fw-semibold">Position</label>
        <input type="text" name="position" id="position" class="form-control border-success shadow-sm" placeholder="Enter position" required>
    </div>

    <div class="col-md-4">
        <label for="official_station" class="form-label fw-semibold">Official Station</label>
        <input type="text" name="official_station" id="official_station" class="form-control border-success shadow-sm" placeholder="Enter official station" required>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const driverSelect = document.getElementById('driver_id');
    const positionInput = document.getElementById('position');
    const stationInput = document.getElementById('official_station');

    if (!driverSelect || !positionInput || !stationInput) return;

    // Read JSON safely from data attribute
    const driverData = JSON.parse(driverSelect.dataset.drivers);

    driverSelect.addEventListener('change', () => {
        const driver = driverData[driverSelect.value];
        positionInput.value = driver?.position || '';
        stationInput.value = driver?.official_station || '';
    });
});
</script>

        <!-- Purpose of Travel -->
        <div class="mb-3">
            <label for="purpose" class="form-label fw-semibold">Purpose of Travel</label>
            <select name="purpose" id="purpose" class="form-select border-success shadow-sm" required>
                <option value="" disabled selected>-- Select Purpose --</option>
                <option value="To drive University Vehicle">To drive University Vehicle</option>
                <option value="Official Business">Official Business</option>
                <option value="Meeting">Meeting</option>
                <option value="Field Work">Field Work</option>
                <!-- Add more options as needed -->
            </select>
        </div>

        <!-- Means of Transportation, Vehicle -->
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="means_of_transportation" class="form-label fw-semibold">Means of Transportation</label>
                <select name="means_of_transportation" id="means_of_transportation" class="form-select border-success shadow-sm" required>
                    <option value="" disabled selected>-- Select --</option>
                    <option value="University Vehicle">University Vehicle</option>
                    <option value="Rental">Rental</option>
                    <option value="Commute">Commute</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="vehicle_id" class="form-label fw-semibold">Vehicle</label>
                <select name="vehicle_id" id="vehicle_id" class="form-select border-success shadow-sm" required>
                    <option value="" disabled selected>-- Select Vehicle --</option>
                    @foreach($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}" data-plate="{{ $vehicle->plate_number }}">
                            {{ $vehicle->plate_number }} - {{ $vehicle->model }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

    </div>

    <div class="modal-footer bg-light">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
            <i class="fas fa-times-circle me-1"></i> Cancel
        </button>
        <button type="submit" class="btn btn-success">
            <i class="fas fa-save me-1"></i> Save Itinerary
        </button>
    </div>
</form>

    </div>
  </div>
</div>

<h2>Itinerary</h2>
<div id="table-container">
    @include('admin.approvedTravelOrder.table', ['approvedOrders' => $approvedOrders, 'perPage' => $perPage])
</div>
    <script>
        lucide.createIcons();

//         // Search Ajax
//         $('input[name="search"]').on('keyup', function(){
//             let query = $(this).val();
//             $.ajax({
//                 url: "{{ route('approvedTravelOrder.index') }}",
//                 type: "GET",
//                 data: { search: query },
//                 success: function(response){
//                     $('#table-container').html(response);
//                     lucide.createIcons();
//                 }
//             });
//         });
//     $('#travelOrderSelect').on('change', function() {
//     var selected = $(this).find(':selected');

//     if (!selected.val()) {
//         $('input[name="employee_names"]').val('');
//         $('input[name="head_of_the_party"]').val('');
//         $('input[name="destination"]').val('');
//         $('input[name="time"]').val('');
//         $('input[name="date_from"]').val('');
//         $('input[name="date_to"]').val('');
//         return;
//     }

//     $('input[name="employee_names"]').val(selected.data('employee_name'));
//     $('input[name="head_of_the_party"]').val(selected.data('employee_name'));
//     $('input[name="destination"]').val(selected.data('destination'));
//     $('input[name="time"]').val(selected.data('departure_time'));
//     $('input[name="date_from"]').val(selected.data('date'));
//     $('input[name="date_to"]').val(selected.data('date')); // if you want same as date
// });       
 
    </script>
</body>
</html>
