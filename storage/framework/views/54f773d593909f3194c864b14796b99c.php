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
    /* Universal box-sizing */
    *, *::before, *::after { box-sizing: border-box; }

    body {
      margin: 0;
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
    table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
    th { background: green; color: white; font-weight: bold; }
    
    .create-btn {
      padding: 6px 12px;
      background: #008000;
      color: white;
      border-radius: 5px;
      text-decoration: none;
    }

    .create-btn:hover {
      background: #005500;
    }
/* 

    /* Table */
    
    .search-bar {
  display: flex;
  align-items: center;
  background: #f9f9f9;
  border: 1px solid #ccc;
  border-radius: 6px;
  overflow: hidden;
}
.search-bar input {
  border: none;
  background: transparent;
  padding: 8px 10px;
  outline: none;
}
.search-bar button {
  background: #008000;
  color: white;
  border: none;
  padding: 8px 10px;
  cursor: pointer;
}table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    table th, table td {
      padding: 10px;
      text-align: center;
    }

    table tbody tr:nth-child(even) {
      background: #f9f9f9;
    }

    .status {
      padding: 5px 10px;
      border-radius: 20px;
      color: white;
    }

    .pagination {
      margin-top: 20px;
    }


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


.main .btn-outline-danger {
    font-size: 13px;
    padding: 5px 10px;
}
.header { background-color: #fff; padding: 12px 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.5);  display: flex; justify-content: flex-end;gap: 10px;margin-bottom: 20px; }
.header h1 { font-size: 24px; }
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
}
.toolbar h3 {
  margin: 0;
  color: #004d00;
  font-size: 20px;
  font-weight: 700;
}
/* ====== SEARCH BAR ====== */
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
/* ====== ADD RECORD BUTTON ====== */
.create-btn {
 padding: 8px 14px;
  background: #008000;
  color: white;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
  transition: background 0.2s;
}
.create-btn:hover {
  background: #006600;
}
/* ====== SUCCESS MESSAGE ====== */
.alert-success {
  padding: 10px;
  background: #e6f4ea;
  border-left: 5px solid #28a745;
  border-radius: 4px;
  color: #1e7e34;
  margin-bottom: 15px;
}
/* ====== TABLE ====== */
table {
  width: 100%;
  border-collapse: collapse;
  background: white;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

th, td {
  padding: 12px;
  text-align: center;
  border-bottom: 1px solid #eee;
}
tbody tr:hover {
  background: #f9f9f9;
}
/* ====== STATUS BADGES ====== */
.status {
  display: inline-block;
  padding: 4px 10px;
  border-radius: 12px;
  font-size: 13px;
  font-weight: 600;
  color: white;
}
.status.available { background: green; }
.status.in-use { background: orange; }
.status.unavailable { background: red; }
/* ====== ACTION BUTTONS ====== */
.action-buttons {
  display: flex;
  justify-content: center;
  gap: 6px;
}

.pagination {
  display: flex;
  justify-content: flex-end;
  margin-top: 10px;
  gap: 5px;
  font-size: 13px;
}
.pagination a,
.pagination span {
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
.modal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.5);
  z-index: 9999;
}
.modal-content {
  animation: fadeInUp 0.3s ease-out;
}
@keyframes fadeInUp {
  from { transform: translateY(30px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}
/* MODAL BACKDROP */
.modal {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.5);
  z-index: 9999;
  display: flex;
  align-items: center;
  justify-content: center;
}
/* MODAL BOX */
.modal-content {
  background: #fff;
  border-radius: 10px;
  padding: 20px;
  width: 400px;
  max-width: 90%;
  position: relative;
  box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}
/* CLSU HEADER STYLE */
.modal-content h2 {
  color: #004d00;
  margin-bottom: 15px;
  border-bottom: 2px solid #008000;
  padding-bottom: 5px;
}
/* CLOSE BUTTON */
.close-modal {
  position: absolute;
  right: 15px;
  top: 10px;
  font-size: 20px;
  color: #444;
  cursor: pointer;
}
/* FORM ELEMENTS */
.modal-content label {
  display: block;
  margin-top: 10px;
  font-weight: bold;
  color: #004d00;
}
.modal-content input,
.modal-content select {
  width: 100%;
  padding: 8px;
  margin-top: 5px;
  border: 1px solid #ccc;
  border-radius: 6px;
}
/* SAVE BUTTON */
.btn-save {
  margin-top: 15px;
  background: #008000;
  color: white;
  border: none;
  padding: 10px;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
}
.btn-save:hover {
  background: #006600;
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
.form-select {
    padding: 8px 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    outline: none;
    cursor: pointer;
}
table thead {
 background-color: #d6ebe6;
    color: white !important;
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
      <a href="<?php echo e(route('vehicles.index')); ?>" class="active"><i class="fas fa-car"></i> Vehicles</a>
      <a href="<?php echo e(route('drivers.index')); ?>"><i class="fas fa-id-badge"></i> Drivers</a>
    </nav>
  </div>


<!-- Main -->
<div class="main">
    <!-- Heading + Search + Add Button -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <!-- Left: Heading -->
        <h2 class="mb-0">Vehicles</h2>
    </div>
<div class="container-fluid mt-3">
    <!-- Buttons: Back left, View Maintenance right -->
    <div class="d-flex justify-content-between mb-3">
        <a href="<?php echo e(route('vehicles.index')); ?>" 
           class="btn btn-sm btn-success" 
           style="font-size: 0.8rem; padding: 0.25rem 0.5rem;">
            <i class="fas fa-arrow-left"></i> Back
        </a>

<a href="<?php echo e(route('vehicles.maintenance', $vehicle->id)); ?>" 
   class="btn btn-sm btn-success" 
   style="font-size: 0.8rem; padding: 0.25rem 0.5rem;">
    <i class="fas fa-tools"></i> View Maintenance Record
</a>

    </div>
</div>

<div class="row g-3">
    <!-- Vehicle Image -->
    <div class="col-md-4 d-flex align-items-start">
        <div class="card shadow-sm w-100 border-success position-sticky" style="top:20px; height: 200px;">
            <?php
                $imagePath = $vehicle->picture && file_exists(storage_path('app/public/' . $vehicle->picture))
                    ? asset('storage/' . $vehicle->picture)
                    : asset('images/motorpool_logo.png');
            ?>
            <img 
                src="<?php echo e($imagePath); ?>" 
                class="card-img-top img-fluid rounded-top" 
                alt="<?php echo e($vehicle->model ?? 'Vehicle Image'); ?>"
                style="object-fit: cover; height: 100%; width: 100%;">
        </div>
    </div>
    
<!-- Vehicle Info -->
<div class="col-md-8 d-flex align-items-start">
    <div class="card w-100 shadow-sm border-success position-sticky" style="top:20px; height: 200px; border-radius: 12px;">
        <div class="card-header bg-success text-white rounded-top d-flex align-items-center">
            <i class="fas fa-info-circle me-2"></i>
            <h5 class="mb-0">Vehicle Information</h5>
        </div>
        <div class="card-body p-3" style="font-size: 0.9rem; line-height: 1.5;">
            <div class="row">
                <div class="col-6 mb-2">
                    <strong>Model:</strong> <?php echo e($vehicle->model); ?>

                </div>
                <div class="col-6 mb-2">
                    <strong>Plate Number:</strong> <?php echo e($vehicle->plate_number); ?>

                </div>
                <div class="col-6 mb-2">
                    <strong>Fuel Type:</strong> <?php echo e($vehicle->fuel_type ?? 'N/A'); ?>

                </div>
                <div class="col-6 mb-2">
                    <strong>Seating Capacity:</strong> <?php echo e($vehicle->seating_capacity ?? 'N/A'); ?>

                </div>
                <div class="col-6 mb-2">
                    <strong>Mileage:</strong> <?php echo e($vehicle->mileage ?? 0); ?> km
                </div>
                <div class="col-6 mb-2">
                    <strong>Type:</strong> <?php echo e($vehicle->type ?? 'N/A'); ?>

                </div>
                <div class="col-6 mb-2">
                    <strong>Status:</strong> 
                    <span class="badge <?php echo e($vehicle->status == 'Active' ? 'bg-success' : 'bg-secondary'); ?>">
                        <?php echo e($vehicle->status); ?>

                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Travel History -->
<div class="mt-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h4 style="color: #004d00; font-weight: 700;">Vehicle Travel History</h4>
        <!-- Live Search Bar -->
        <input type="text" id="searchHistory" class="form-control form-control-sm" 
               placeholder="Search history..." style="width: 250px; border: 1px solid #004d00; border-radius: 6px;">
    </div>

    <div class="table-responsive" id="historyTable">
        <table class="table table-striped table-bordered align-middle">
            <thead style="background-color: #004d00; color: #fff; font-weight: 600;">
                <tr>
                    <th>No.</th>
                    <th>Driver</th>
                    <th>Destination</th>
                    <th>Departure Date</th>
                    <th>Arrival Date</th>
                    <th>Distance (km)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $completedItineraries = $vehicle->itineraries
                        ->where('status', 'Completed')
                        ->sortByDesc('date_from')
                        ->take(10);
                ?>

                <?php $__empty_1 = true; $__currentLoopData = $completedItineraries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $itinerary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td> <!-- Always starts at 1 -->
                        <td><?php echo e($itinerary->driver->name ?? 'N/A'); ?></td>
                        <td><?php echo e($itinerary->destination ?? 'N/A'); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($itinerary->date_from)->format('F d, Y')); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($itinerary->date_to)->format('F d, Y')); ?></td>
                        <td><?php echo e($itinerary->distance ?? '—'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">No completed travel history found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\Users\rogel\Herd\motor-pool\resources\views/vehicles/show.blade.php ENDPATH**/ ?>