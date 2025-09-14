<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Motor Pool | Driver Trips</title>
<link rel="icon" type="image/png" href="<?php echo e(asset('images/logo2.png')); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Font Awesome & Lucide -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script src="https://unpkg.com/lucide@latest"></script>

<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    /* Universal box-sizing */
    *, *::before, *::after { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      min-height: 100vh;
      overflow-x: hidden;
    }
/* ===== Sidebar ===== */
.sidebar {
  width: 220px;
  background-color: #008000;
  color: white;
  padding-top: 15px;
  position: fixed;
  top: 0; left: 0;
  height: 100vh;
  display: flex;
  flex-direction: column;
}
.sidebar .logo {
  width: 160px;
  margin: 0 auto 20px auto;
  display: block;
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
}
.sidebar nav a.active, .sidebar nav a:hover {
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
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}
.sidebar form button:hover {
  background-color: #c0dbbe;
}
/* Smaller font size for cells */
.main table td {
  font-size: 13px;
}
.main {
  width: 100%;
  margin: 20px auto;
  padding: 20px;
  background: #f8f9fa;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}
.main {
  width: calc(100% - 220px);  /* sidebar width accounted */
  margin-left: 220px;         /* start right after sidebar */
  padding: 20px;              /* even spacing */
  border-radius: 10px;
  min-height: 100vh;          /* always full height */
  background: transparent;    /* no color */
  box-shadow: none;           /* remove shadow */
}
.main h2 {
    font-size: 28px;
    font-weight: 700;
    color: #004d00;
}
.main table thead th {
    font-weight: 600; 
     /* extra bold headers */
}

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

/* Toolbar */
.toolbar {
  background: transparent;
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}
.toolbar h3 {
  margin: 0;
  color: #004d00;
  font-size: 20px;
  font-weight: 700;
}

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
    background: #3fc13fff;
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

.btn-primary, .create-btn {
  background-color: #008000;
  color: #fff;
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
.btn-primary i, .create-btn i {
  font-size: 16px;
}
.btn-primary:hover, .create-btn:hover {
  background-color: #006600;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
  transform: translateY(-1px);
}
.btn-primary:active, .create-btn:active {
  background-color: #003300;
  transform: translateY(0);
  box-shadow: none;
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
.sidebar .logo-link {
  display: block;
  text-align: left;
  padding: 5px 12px;   /* less padding so it's higher */
  margin-top: 0;       /* remove extra gap */
}
.sidebar .logo {
  max-width: 130px;    /* increased size */
  height: auto;
  object-fit: contain;
  display: block;
  margin: 0;

  /* green background behind logo */
  background-color: #008000;
  border-radius: 8px;   /* smooth corners */
  padding: 3px;         /* small breathing space inside */

}
.status {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 600;
    color: white;
}
.drivers-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

.drivers-table thead {
    background-color: #004d00 !important;
    color: white !important;
}

.drivers-table th, .drivers-table td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}

.drivers-table tbody tr:hover {
    background: #f9f9f9;
}

/* Buttons */
.action-buttons {
    display: flex;
    justify-content: center;
    gap: 8px;
}

.view-btn {
    font-size: 12px;
    padding: 5px 10px;
}

.edit-btn {
    font-size: 12px;
    padding: 5px 10px;
}

.btn-outline-danger {
    font-size: 12px;
    padding: 5px 10px;
}
.highlight-updated {
    background-color: #d4edda !important; /* light green */
    transition: background-color 0.5s ease;
}
.temp-alert {
    font-weight: 600;
}



</style>
</head>
<body>
<div class="sidebar">
    <a href="<?php echo e(route('dashboard')); ?>" class="logo-link">
      <img src="<?php echo e(asset('images/logo1.png')); ?>" alt="Motorpool Logo" class="logo" />
    </a>  
  <nav>
      <a href="<?php echo e(route('dashboard')); ?>"><i class="fas fa-home"></i> Dashboard</a>
      <a href="<?php echo e(route('itineraries.index')); ?>"><i class="fas fa-file-alt"></i> Itinerary</a>
      <a href="<?php echo e(route('trip_ticket.index')); ?>"><i class="fas fa-bus"></i> Trip Ticket</a>
      <a href="<?php echo e(route('vehicles.index')); ?>"><i class="fas fa-car"></i> Vehicles</a>
      <a href="<?php echo e(route('drivers.index')); ?>" class="active"><i class="fas fa-id-badge"></i> Drivers</a>
    </nav>
  </div>

    <!-- Main Content -->
    <div class="main">
        <h2><?php echo e($driver->first_name); ?> <?php echo e($driver->last_name); ?> - Completed Trips</h2>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="search-bar" style="width:300px;">
                <input type="text" id="searchDriverTrips" placeholder="Search trips...">
                <button type="button"><i data-lucide="search"></i></button>
            </div>
            <a href="<?php echo e(route('drivers.index')); ?>" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Back to Drivers</a>
        </div>

        <div class="table-responsive" id="driverTripsTable">
            <table class="table table-striped table-bordered align-middle">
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
                    <?php $__empty_1 = true; $__currentLoopData = $trips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e($trip->vehicle->plate_number ?? 'N/A'); ?></td>
                        <td><?php echo e($trip->destination ?? 'N/A'); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($trip->date_from)->format('F d, Y')); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($trip->date_to)->format('F d, Y')); ?></td>
                        <td><?php echo e($trip->distance ?? '—'); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">No completed trips found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    lucide.createIcons();

    // Live search
    $('#searchDriverTrips').on('keyup', function() {
        let query = $(this).val();
        $.ajax({
            url: "<?php echo e(route('drivers.show', $driver->id)); ?>",
            type: 'GET',
            data: { search: query },
            success: function(response) {
                $('#driverTripsTable').html(response.html || response);
            }
        });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\Users\rogel\Herd\motor-pool\resources\views/drivers/partials/driver_trips_table.blade.php ENDPATH**/ ?>