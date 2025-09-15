<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Motor Pool | Admin</title>
<link rel="icon" type="image/png" href="images/logo2.png">
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Font Awesome & Lucide -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script src="https://unpkg.com/lucide@latest"></script>

<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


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
/* ===== Main Content ===== */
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
    font-weight: 600;  /* extra bold headers */
}
/* Buttons smaller but still usable */
.main .btn-itinerary,
.main .view-btn,
.main .edit-btn,
.main .btn-outline-danger {
    font-size: 13px;
    padding: 5px 10px;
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
}
.toolbar h3 {
  margin: 0;
  color: #004d00;
  font-size: 20px;
  font-weight: 700;
}
  /* Search + Button */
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
  padding: 8px 8px;
  cursor: pointer;
}

.search-bar button:hover {
    background:  #006600;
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
/* Action buttons */
.action-buttons {
  display: flex;
  justify-content: center;
  gap: 5px;
}
.action-buttons a {
  padding: 5px 8px;
  border-radius: 5px;
  color: white;
  text-decoration: none;
  font-size: 13px;
}

.btn-trip-ticket {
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
.btn-trip-ticket i {
  font-size: 16px;
}
/* Hover Effect */
.btn-trip-ticket:hover {
  background-color:  #006600 ;     /* lighter green */
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
  transform: translateY(-1px);
}
/* Optional: Active / Click Effect */
.btn-trip-ticket:active {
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
.btn-trip-ticket {
    position: relative;
    z-index: 9999;
}

/* Table Styling */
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
  border: 1px solid #ddd;
}

tbody tr:hover {
  background: #f9f9f9;
}
.search-container {
  width: 100%;
  margin-bottom: 15px;
}

.search-input {
  width: 100%;
  max-width: 300px; /* keep it neat */
}
.search-container {
  display: flex;
  justify-content: flex-end; /* moves search to the right */
  width: 100%;
  margin-bottom: 10px;
}

/* Tabs */
.nav-tabs .nav-link {
    padding: 5px 12px;
    font-size: 13px;
}

/* Search bar */
.search-bar {
    height: 28px;
}
.search-bar input {
    font-size: 13px;
    padding: 4px 6px;
}
.search-bar button {
    padding: 4px 6px;
}

/* Modals */
.modal-content {
    font-size: 14px; 
}
/* Compact action buttons in table cells */
.view-btn, 
.edit-btn, 
.btn-outline-danger {
    font-size: 11px !important;       /* small text */
    padding: 2px 6px !important;      /* tight padding */
    line-height: 1 !important;        /* reduces height */
    height: 26px !important;          /* fixed small height */
    display: inline-flex !important;  
    align-items: center;              /* vertically center content */
    justify-content: center;
    white-space: nowrap;              /* prevent wrapping */
    margin-right: 2px;                /* small gap between buttons */
}

/* Icons inside buttons smaller */
.view-btn i, 
.edit-btn i, 
.btn-outline-danger i {
    font-size: 11px !important;       /* smaller icons */
    margin-right: 2px;                /* small space between icon & text */
}

/* Optional: reduce border radius slightly */
.view-btn, .edit-btn, .btn-outline-danger {
    border-radius: 4px !important;
}

/* Ensure table cell doesn't force extra space */
table td.text-center {
    white-space: nowrap;
}


th, td {
  padding: 12px;
  text-align: center;
  border: 1px solid #ddd;
}

tbody tr:hover {
  background: #f9f9f9;
}

/* ===== Compact Trip Ticket Header ===== */


.trip-header .search-bar {
  height: 28px;          /* compact search bar */
}

.trip-header .search-bar input {
  font-size: 13px;
  padding: 4px 6px;
  height: 100%;
}

.trip-header .search-bar button {
  padding: 4px 6px;
  font-size: 13px;
  height: 100%;
}

/* Smaller Create Trip Ticket button */
.trip-header .btn-trip-ticket {
  padding: 6px 12px;
  font-size: 13px;
  border-radius: 6px;
  font-weight: 600;
}
/* General tab styling (works for Itinerary + Trip Ticket) */
.nav-tabs .nav-link {
  color: #333;                     /* default gray text */
  font-weight: 600;
  border: 1px solid transparent;
  border-radius: 5px 5px 0 0;
  padding: 8px 16px;
  transition: all 0.2s ease;
}

.nav-tabs .nav-link:hover {
  color: #008000; /* hover green */
}

/* Active tab state */
.nav-tabs .nav-link.active {
  color: #fff !important;              /* white text */
  background-color: #008000 !important; /* green background */
  border-color: #008000 #008000 #fff;   /* green border, white bottom */
}

/* Remove default underline line if using border-0 */
.nav-tabs {
  border-bottom: none !important;
}/* --- Table Consistency --- */
.table {
  border: 1px solid #ddd;
  border-radius: 6px;
  overflow: hidden;
}

.table thead {
  background: #008000;   /* CLSU green */
  color: #fff;
  font-size: 13px;
  font-weight: 600;
}

.table td, .table th {
  padding: 8px 10px;     /* tighter, consistent spacing */
  font-size: 13px;
  text-align: center;
  vertical-align: middle;
}

/* Row hover effect */
.table-hover tbody tr:hover {
  background: #f6fdf6;   /* very light green hover */
}

/* --- Action Buttons --- */
.table .btn {
  font-size: 12px;
  padding: 4px 8px;
  border-radius: 4px;
  line-height: 1.2;
  margin: 1px;
}

.table .btn i {
  font-size: 12px;
  margin-right: 3px;
}

/* View button */
.view-btn {
  color: #0d6efd;
  border-color: #0d6efd;
}
.view-btn:hover {
  background: #0d6efd;
  color: #fff;
}

/* Edit button */
.edit-btn {
  color: #ffc107;
  border-color: #ffc107;
}
.edit-btn:hover {
  background: #ffc107;
  color: #000;
}

/* Archive / Danger */
.btn-outline-danger {
  color: #dc3545;
  border-color: #dc3545;
}
.btn-outline-danger:hover {
  background: #dc3545;
  color: #fff;
}
.view-btn { color:#0d6efd; border-color:#0d6efd; font-size:12px; padding:4px 8px; }
.edit-btn { color:#ffc107; border-color:#ffc107; }
.btn-outline-danger { color:#dc3545; border-color:#dc3545; }
/* Compact Table Styling */
.table {
    font-size: 13px;           /* smaller font */
    width: 100%;
    border-collapse: collapse;
}

.table th, .table td {
    padding: 6px 8px;          /* tighter padding */
    text-align: center;
    vertical-align: middle;
    border: 1px solid #ddd;
    white-space: nowrap;       /* prevents wrapping */
}

.table thead {
    background: #008000;
    color: #fff;
    font-weight: 600;
    font-size: 13px;
}

.table tbody tr:hover {
    background: #f6fdf6;       /* light hover effect */
}

/* Compact Action Buttons */
.view-btn, .edit-btn, .btn-outline-danger {
    font-size: 11px !important;
    padding: 2px 6px !important;
    line-height: 1 !important;
    height: 24px !important;
}

.view-btn i, .edit-btn i, .btn-outline-danger i {
    font-size: 11px !important;
    margin-right: 2px;
}

/* Optional: make table container narrower if needed */
.tab-content {
    padding: 8px;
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
    <a href="<?php echo e(route('trip_ticket.index')); ?>" class="active"><i class="fas fa-bus"></i> Trip Ticket</a>
    <a href="<?php echo e(route('vehicles.index')); ?>"><i class="fas fa-car"></i> Vehicles</a>
    <a href="<?php echo e(route('drivers.index')); ?>"><i class="fas fa-id-badge"></i> Drivers</a>
  </nav>
</div>

 <div class="main">
<div class="d-flex justify-content-between align-items-center mb-3 trip-header">
    <!-- Left side: Title -->
    <h2 class="mb-0">Trip Tickets</h2>

    <!-- Right side: Search bar + Create button -->
    <div style="display:flex; align-items:center; gap:8px;">
        <!-- Search Bar -->
        <form class="search-bar" method="GET" action="<?php echo e(route('trip_ticket.index')); ?>">
            <input type="text" id="tripSearchInput" name="search" placeholder="Search..." value="<?php echo e(request('search')); ?>">
            <button type="submit"><i data-lucide="search"></i></button>
        </form>

        <!-- Create Trip Ticket Button -->
        <button type="button" class="btn btn-primary btn-trip-ticket"
                data-bs-toggle="modal"
                data-bs-target="#createTripTicketModal">
            <i class="fas fa-plus-circle"></i> Create Trip Ticket
        </button>
    </div>
</div>
<!-- Tabs + PDF button container -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <!-- Tabs -->
    <ul class="nav nav-tabs" id="tripTicketTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-semibold" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">
                Pending
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" id="ongoing-tab" data-bs-toggle="tab" data-bs-target="#on-going" type="button" role="tab">
                On-going
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button" role="tab">
                Completed
            </button>
        </li>
    </ul>

    <!-- Generate PDF button -->
    <button id="generatePDF" class="btn btn-danger" style="padding: 4px 8px; font-size: 0.80rem;">
        <i class="fas fa-file-pdf" style="margin-right: 5px;"></i> Generate PDF
    </button>
</div>



<!-- Tab Content -->
 
<div class="tab-content mt-3 shadow-sm p-3 bg-white rounded-3 border" id="tripTicketTabsContent">

    <?php $__currentLoopData = ['Pending', 'On-going', 'Completed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="tab-pane fade <?php echo e($loop->first ? 'show active' : ''); ?>" 
             id="<?php echo e(strtolower(str_replace(' ', '-', $status))); ?>" role="tabpanel">

            <table class="table table-hover align-middle">
                <thead class="table-success text-success">
                    <tr>
                          <th>No.</th>
            <th>Driver</th>
            <th>Passengers</th>
            <th>Vehicle</th>
            <th>Purpose</th>
            <th>Destination</th>
            <th>Date</th>
            <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $ticketsForTab = $tripTickets->filter(function($t) use ($status) {
                            return trim($t->status) === $status;
                        });
                    ?>

                    <?php $__empty_1 = true; $__currentLoopData = $ticketsForTab; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $itinerary = $ticket->itinerary;
                            $driver = $ticket->driver;
                            $vehicle = $ticket->vehicle;
                            $passengers = is_array($ticket->passengers) 
                                ? $ticket->passengers 
                                : json_decode($ticket->passengers, true);
                        ?>
                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e($driver ? $driver->first_name . ' ' . $driver->last_name : 'N/A'); ?></td>
                            <td>
                                <?php if(!empty($passengers)): ?>
                                    <?php $__currentLoopData = $passengers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $passenger): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php echo e($passenger); ?><br>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    <span class="text-muted">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td>
    <?php if($vehicle): ?>
        <?php echo e($vehicle->brand ?? ''); ?> <?php echo e($vehicle->model ?? ''); ?> - <br>
        <?php echo e($vehicle->plate_number ?? 'N/A'); ?>

    <?php else: ?>
        N/A
    <?php endif; ?>
</td>

                            <td><?php echo e($itinerary->purpose ?? 'N/A'); ?></td>
                            <td><?php echo e($itinerary->destination ?? 'N/A'); ?></td>
                          <td>
    <?php if($itinerary): ?>
        <?php if($itinerary->date_from === $itinerary->date_to): ?>
            <?php echo e(\Carbon\Carbon::parse($itinerary->date_from)->format('M d, Y')); ?>

        <?php else: ?>
            <?php echo e(\Carbon\Carbon::parse($itinerary->date_from)->format('M d, Y')); ?> - <br>
            <?php echo e(\Carbon\Carbon::parse($itinerary->date_to)->format('M d, Y')); ?>

        <?php endif; ?>
    <?php else: ?>
        N/A
    <?php endif; ?>
</td>

                            <td>
                                <?php if($status === 'Pending'): ?>
                             <!-- View -->
<a href="<?php echo e(route('tripTickets.show', $ticket->id)); ?>" class="btn view-btn">
   <i class="fas fa-eye"></i> View
</a>
<a href="javascript:void(0);" 
   class="btn btn-sm btn-outline-warning edit-trip-btn"
   data-id="<?php echo e($ticket->id); ?>"
   data-driver="<?php echo e($ticket->driver_id); ?>"
   data-vehicle="<?php echo e($ticket->vehicle_id); ?>"
   data-purpose="<?php echo e($ticket->purpose); ?>"
   data-destination="<?php echo e($ticket->destination); ?>"
   data-date_from="<?php echo e(optional($ticket->itinerary)->date_from ? \Carbon\Carbon::parse($ticket->itinerary->date_from)->format('Y-m-d') : ''); ?>"
   data-date_to="<?php echo e(optional($ticket->itinerary)->date_to ? \Carbon\Carbon::parse($ticket->itinerary->date_to)->format('Y-m-d') : ''); ?>"
   data-status="<?php echo e($ticket->status); ?>">
   <i class="fas fa-edit"></i> Edit
</a>

<!-- Start Trip -->
<button type="button" class="btn btn-primary btn-sm start-btn"
        data-bs-toggle="modal" 
        data-bs-target="#startTripModal<?php echo e($ticket->id); ?>">
   <i class="fas fa-play"></i> Start Trip
</button>


                                    <!-- Start Trip Modal -->
                                    <div class="modal fade" id="startTripModal<?php echo e($ticket->id); ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title text-success">Trip Requirements</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="<?php echo e(route('tripTickets.start', $ticket->id)); ?>" method="POST">
                                                        <?php echo csrf_field(); ?>
                                                        <div class="form-check mb-2">
                                                            <input class="form-check-input" type="checkbox" name="requirements[]" value="trip_request" required>
                                                            <label class="form-check-label">Approved Trip Request Form</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" name="requirements[]" value="gas_slip">
                                                            <label class="form-check-label">Gas Slip (optional)</label>
                                                        </div>
                                                        <div class="modal-footer mt-3">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary">Confirm Start</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                <?php elseif($status === 'On-going'): ?>
                                <!-- View -->
<a href="<?php echo e(route('tripTickets.show', $ticket->id)); ?>" class="btn view-btn">
   <i class="fas fa-eye"></i> View
</a>
<a href="javascript:void(0);" 
   class="btn btn-sm btn-outline-warning edit-trip-btn"
   data-id="<?php echo e($ticket->id); ?>"
   data-driver="<?php echo e($ticket->driver_id); ?>"
   data-vehicle="<?php echo e($ticket->vehicle_id); ?>"
   data-purpose="<?php echo e($ticket->purpose); ?>"
   data-destination="<?php echo e($ticket->destination); ?>"
   data-date_from="<?php echo e(optional($ticket->itinerary)->date_from ? \Carbon\Carbon::parse($ticket->itinerary->date_from)->format('Y-m-d') : ''); ?>"
   data-date_to="<?php echo e(optional($ticket->itinerary)->date_to ? \Carbon\Carbon::parse($ticket->itinerary->date_to)->format('Y-m-d') : ''); ?>"
   data-status="<?php echo e($ticket->status); ?>">
   <i class="fas fa-edit"></i> Edit
</a>
<!-- End Trip -->
<button type="button" class="btn btn-outline-danger"
        data-bs-toggle="modal" 
        data-bs-target="#endTripModal<?php echo e($ticket->id); ?>">
   <i class="fas fa-flag-checkered"></i> End Trip
</button>

<!-- End Trip Modal -->
<div class="modal fade" id="endTripModal<?php echo e($ticket->id); ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-success">End Trip Requirements</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="<?php echo e(route('tripTickets.end', $ticket->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <!-- Requirements -->
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="requirements[]" value="signed_security" required>
                        <label class="form-check-label">Signed by Security Guard</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="requirements[]" value="gas_slip" required>
                        <label class="form-check-label">Gas Slip</label>
                    </div>

                    <!-- Distance Traveled -->
                    <div class="mb-3 mt-3">
                        <label for="distance-<?php echo e($ticket->id); ?>" class="form-label">Distance Traveled (km)</label>
                        <input type="number" name="distance" id="distance-<?php echo e($ticket->id); ?>" class="form-control" min="0" placeholder="Enter kilometers traveled" required>
                    </div>

                    <div class="modal-footer mt-3">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Confirm End</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


                                <?php elseif($status === 'Completed'): ?>
                                  <!-- View -->
<a href="<?php echo e(route('tripTickets.show', $ticket->id)); ?>" class="btn view-btn">
   <i class="fas fa-eye"></i> View
</a>
<a href="javascript:void(0);" 
   class="btn btn-sm btn-outline-warning edit-trip-btn"
   data-id="<?php echo e($ticket->id); ?>"
   data-driver="<?php echo e($ticket->driver_id); ?>"
   data-vehicle="<?php echo e($ticket->vehicle_id); ?>"
   data-purpose="<?php echo e($ticket->purpose); ?>"
   data-destination="<?php echo e($ticket->destination); ?>"
   data-date_from="<?php echo e(optional($ticket->itinerary)->date_from ? \Carbon\Carbon::parse($ticket->itinerary->date_from)->format('Y-m-d') : ''); ?>"
   data-date_to="<?php echo e(optional($ticket->itinerary)->date_to ? \Carbon\Carbon::parse($ticket->itinerary->date_to)->format('Y-m-d') : ''); ?>"
   data-status="<?php echo e($ticket->status); ?>">
   <i class="fas fa-edit"></i> Edit
</a>

<!-- Archive -->
<form action="<?php echo e(route('tripTickets.archive', $ticket->id)); ?>" method="POST" class="d-inline">
   <?php echo csrf_field(); ?>
   <button type="submit" class="btn btn-outline-danger">
       <i class="fas fa-archive"></i> Archive
   </button>
</form>

                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">No <?php echo e($status); ?> Trip Tickets</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
         <div class="pagination-container mt-2 text-end"></div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="modal fade" id="editTripTicketModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-l">
        <div class="modal-content rounded-3 shadow">
            <div class="modal-header d-flex align-items-center" style="background-color:#006400; color:white;">
          <img src="<?php echo e(asset('images/logo1.png')); ?>" alt="CLSU Logo" style="height:25px; margin-right:10px;">
                <h5 class="modal-title fw-bold mb-0 flex-grow-1">Edit Trip Ticket</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="editTripTicketForm" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    <input type="hidden" name="id" id="editTripId">

                    <div class="mb-3">
                        <label for="editTripDriver" class="form-label">Driver</label>
                        <select class="form-select" id="editTripDriver" name="driver_id" required>
                            <option value="">-- Select Driver --</option>
                            <?php $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($driver->id); ?>"><?php echo e($driver->first_name); ?> <?php echo e($driver->last_name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="editTripVehicle" class="form-label">Vehicle</label>
                        <select class="form-select" id="editTripVehicle" name="vehicle_id" required>
                            <option value="">-- Select Vehicle --</option>
                            <?php $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($vehicle->id); ?>"><?php echo e($vehicle->model); ?> - <?php echo e($vehicle->plate_number); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="editTripPurpose" class="form-label">Purpose</label>
                        <input type="text" class="form-control" id="editTripPurpose" name="purpose" required>
                    </div>

                    <div class="mb-3">
                        <label for="editTripDestination" class="form-label">Destination</label>
                        <input type="text" class="form-control" id="editTripDestination" name="destination" required>
                    </div>

                    <div class="mb-3">
                        <label for="editTripDateFrom" class="form-label">Date From</label>
                        <input type="date" class="form-control" id="editTripDateFrom" name="date_from" required>
                    </div>

                    <div class="mb-3">
                        <label for="editTripDateTo" class="form-label">Date To</label>
                        <input type="date" class="form-control" id="editTripDateTo" name="date_to" required>
                    </div>

                    <div class="mb-3">
                        <label for="editTripStatus" class="form-label">Status</label>
                        <select class="form-select" id="editTripStatus" name="status" required>
                            <option value="Pending">Pending</option>
                            <option value="On-going">On-going</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>

                    <div class="text-end">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchForm = document.querySelector('.search-bar');
    const searchInput = searchForm.querySelector('input');
    const rowsPerPage = 10;

    function updateTables() {
        document.querySelectorAll('.tab-pane').forEach(tab => {
            const rows = Array.from(tab.querySelectorAll('tbody tr'));
            const filter = searchInput.value.toLowerCase();

            // Filter rows
            const filteredRows = rows.filter(row => row.textContent.toLowerCase().includes(filter));

            // Pagination container
            let pagDiv = tab.querySelector('.pagination');
            if (!pagDiv) {
                pagDiv = document.createElement('div');
                pagDiv.className = 'pagination mt-2 text-end';
                tab.appendChild(pagDiv);
            }

            const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
            let currentPage = 1;

            function renderPage(page) {
                currentPage = page;

                // Show/hide rows and update No.
                filteredRows.forEach((row, idx) => {
                    if (idx >= (page - 1) * rowsPerPage && idx < page * rowsPerPage) {
                        row.style.display = '';
                        row.querySelector('td:first-child').textContent = idx - (page - 1) * rowsPerPage + 1;
                    } else {
                        row.style.display = 'none';
                    }
                });

                // Hide rows not in filtered list
                rows.filter(r => !filteredRows.includes(r)).forEach(r => r.style.display = 'none');

                // Render pagination buttons
                pagDiv.innerHTML = '';

                const prev = document.createElement('a');
                prev.href = '#';
                prev.textContent = 'Prev';
                prev.className = page === 1 ? 'disabled' : '';
                prev.addEventListener('click', e => { e.preventDefault(); if(currentPage>1) renderPage(currentPage-1); });
                pagDiv.appendChild(prev);

                for(let i=1; i<=totalPages; i++) {
                    const btn = document.createElement('a');
                    btn.href = '#';
                    btn.textContent = i;
                    btn.className = i===page ? 'active' : '';
                    btn.addEventListener('click', e=>{ e.preventDefault(); renderPage(i); });
                    pagDiv.appendChild(btn);
                }

                const next = document.createElement('a');
                next.href = '#';
                next.textContent = 'Next';
                next.className = page===totalPages||totalPages===0?'disabled':'';
                next.addEventListener('click', e=>{ e.preventDefault(); if(currentPage<totalPages) renderPage(currentPage+1); });
                pagDiv.appendChild(next);
            }

            renderPage(1); // initial page
        });
    }

    // Live search
    searchInput.addEventListener('input', updateTables);

    // Enter / Search button
    searchForm.addEventListener('submit', e => { e.preventDefault(); updateTables(); });

    // Initial render
    updateTables();
});
</script>


<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".edit-trip-btn").forEach(button => {
        button.addEventListener("click", function () {
            // Fill form with data
            document.getElementById("editTripId").value = this.dataset.id;
            document.getElementById("editTripDriver").value = this.dataset.driver;
            document.getElementById("editTripVehicle").value = this.dataset.vehicle;
            document.getElementById("editTripPurpose").value = this.dataset.purpose;
            document.getElementById("editTripDestination").value = this.dataset.destination;
            document.getElementById("editTripDateFrom").value = this.dataset.date_from;
            document.getElementById("editTripDateTo").value = this.dataset.date_to;
            document.getElementById("editTripStatus").value = this.dataset.status;

            // Set form action
            document.getElementById("editTripTicketForm").action = "/tripTickets/" + this.dataset.id;

            // Show modal
            new bootstrap.Modal(document.getElementById("editTripTicketModal")).show();
        });
    });
});
</script>


   <?php echo $__env->make('trip_ticket.view_modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<script>
  lucide.createIcons();
</script>
<script>

document.addEventListener("DOMContentLoaded", function () {
    const tripType = document.getElementById("tripType");
    const soloForm = document.getElementById("soloForm");
    const itinerarySelect = document.getElementById("itinerary_id");

    tripType.addEventListener("change", function () {
        if (this.value === "solo") {
            soloForm.style.display = "block";
        } else {
            soloForm.style.display = "none";
        }
    });

    itinerarySelect.addEventListener("change", function () {
        const selected = this.options[this.selectedIndex];
        document.getElementById("departure_time").value = selected.dataset.departure || '';
        document.getElementById("date_from").value = selected.dataset.datefrom || '';
        document.getElementById("date_to").value = selected.dataset.dateto || '';
        document.getElementById("destination").value = selected.dataset.destination || '';
        document.getElementById("purpose").value = selected.dataset.purpose || '';
        document.getElementById("vehicle").value = selected.dataset.vehicle || '';
        document.getElementById("plate").value = selected.dataset.plate || '';
        document.getElementById("driver").value = selected.dataset.driver || '';
    });
});
</script>

<!-- Bootstrap 5 JS (needed for modal) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php echo $__env->make('trip_ticket.modal-create', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</body>
</html><?php /**PATH C:\Users\acer\Herd\capstone-proj\resources\views/trip_ticket/index.blade.php ENDPATH**/ ?>