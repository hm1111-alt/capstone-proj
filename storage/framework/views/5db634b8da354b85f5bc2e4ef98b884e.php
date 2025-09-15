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
.header {
  position: fixed;         /* always stays at top */
  top: 0;
  left: 220px;             /* account for sidebar width */
  width: calc(100% - 220px);
  
  background: transparent; /* no color */
  box-shadow: none;        /* no shadow */
  
  padding: 10px 20px;
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  z-index: 1000;           /* keeps it above table/content */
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
/* Highlight for new row */
.newly-added {
    background-color: #d4edda; /* light green */
    transition: background-color 1.5s ease;
}
  .itinerary:last-child {
            page-break-after: auto; /* no extra page after last itinerary */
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
/* ====== Global System Styles (CLSU Theme) ====== */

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

/* Make tabs consistent with system theme */
.nav-tabs .nav-link {
  color: #333;                 /* default text color */
  font-weight: 600;            /* match fw-semibold */
  border: 1px solid transparent;
  border-radius: 5px 5px 0 0;  /* rounded top edges */
  padding: 8px 16px;
  transition: 0.2s;
}

.nav-tabs .nav-link:hover {
  color: #008000; /* hover = green */
}

.nav-tabs .nav-link.active {
  color: #fff !important;              /* text = white */
  background-color: #008000 !important; /* active = green */
  border-color: #008000 #008000 #fff;   /* green border, white bottom */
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
          <a href="<?php echo e(route('itineraries.index')); ?>" class="active"><i class="fas fa-file-alt"></i> Itinerary</a>
          <a href="<?php echo e(route('trip_ticket.index')); ?>"><i class="fas fa-bus"></i> Trip Ticket</a>
          <a href="<?php echo e(route('vehicles.index')); ?>"><i class="fas fa-car"></i> Vehicles</a>
          <a href="<?php echo e(route('drivers.index')); ?>"><i class="fas fa-id-badge"></i> Drivers</a>
        </nav>
    </div>

<!-- Main -->
 <div class="main">
    <div class="d-flex justify-content-between align-items-center mb-3">
    <!-- Left: Heading -->
    <h2 class="mb-0">Itineraries</h2>

    <!-- Right: Search Bar + Create Button -->
    <div class="d-flex align-items-center gap-2">
        <!-- Search Bar -->
        <form class="search-bar" method="GET" action="<?php echo e(route('itineraries.index')); ?>">
            <input type="text" name="search" placeholder="Search..." value="<?php echo e(request('search')); ?>">
            <button type="submit"><i data-lucide="search"></i></button>
        </form>
        
        <!-- Create Itinerary Button -->
        <button type="button" class="btn-itinerary" data-bs-toggle="modal" data-bs-target="#createItineraryModal">
            <i class="fas fa-plus-circle"></i> Create Itinerary
        </button>
    </div>
</div>

    <!-- Tabs -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <!-- Tabs -->
    <ul class="nav nav-tabs" id="itineraryTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-semibold" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">
                Pending
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" id="ongoing-tab" data-bs-toggle="tab" data-bs-target="#ongoing" type="button" role="tab">
                On-going
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button" role="tab">
                Completed
            </button>
        </li>
    </ul>
    

<button type="button" id="generatePdf" class="btn btn-danger" style="padding: 4px 8px; font-size: 0.80rem;">
  <i class="fas fa-file-pdf" style="margin-right: 5px;"></i> Generate PDF
</button>



</div>
  <div id="itinerary-success" class="alert alert-success text-center" style="display:none; margin-bottom:5px; font-size:0.85rem; padding: 5px 10px;">
    Itinerary Updated Successfully
</div>


    <div class="tab-content" id="itineraryTabsContent">
        <!-- Pending -->
        <div class="tab-pane fade show active" id="pending" role="tabpanel">
            
        <!-- <div class="table-responsive shadow-sm rounded bg-white p-3"> -->
  <div class="table-responsive p-3" style="background-color: transparent; box-shadow: none;">
    <table class="table table-striped table-bordered align-middle" style="background-color: transparent;">
        <thead style="background-color: #004d00; color: white;">

                <form id="pdfForm" action="<?php echo e(route('itineraries.generatePDF')); ?>" method="GET"> <!-- checkboxes here --> </form>
                <table class="table table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>No.</th>
                            <th>Driver</th>
                            <th>Vehicle</th>
                            <th>Purpose</th>
                            <th>Destination</th>
                            <th>Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                   <tbody>
                    <!-- <div class="itinerary"> -->
<?php $__empty_1 = true; $__currentLoopData = $pendingItineraries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $itinerary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr data-id="<?php echo e($itinerary->id); ?>">
        <td><?php echo e($index + 1); ?></td>
        <td><?php echo e($itinerary->driver->name ?? '-'); ?></td>
        <td>
            <?php if($itinerary->vehicle): ?>
                <?php echo e($itinerary->vehicle->model); ?> - <?php echo e($itinerary->vehicle->plate_number); ?>

            <?php else: ?>
                -
            <?php endif; ?>
        </td>
        <td><?php echo e($itinerary->purpose); ?></td>
        <td><?php echo e($itinerary->destination); ?></td>
        <td>
            <?php if($itinerary->date_from == $itinerary->date_to): ?>
                <?php echo e(\Carbon\Carbon::parse($itinerary->date_from)->format('M d, Y')); ?>

            <?php else: ?>
                <?php echo e(\Carbon\Carbon::parse($itinerary->date_from)->format('M d, Y')); ?> -
                <?php echo e(\Carbon\Carbon::parse($itinerary->date_to)->format('M d, Y')); ?>

            <?php endif; ?>
        </td>

        <td class="text-center">
            <a href="<?php echo e(route('itineraries.show', $itinerary->id)); ?>" class="btn btn-sm btn-outline-primary view-btn">
                <i class="fas fa-eye"></i> View
            </a>

            <a href="<?php echo e(route('itineraries.edit', $itinerary->id)); ?>" 
               class="btn btn-sm btn-outline-warning edit-btn" 
               data-id="<?php echo e($itinerary->id); ?>">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form action="<?php echo e(route('itineraries.archive', $itinerary->id)); ?>" method="POST" class="d-inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-archive"></i> Archive
                </button>
            </form>
        </td>
    </tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr>
        <td colspan="7" class="text-center text-muted">No Pending Itineraries.</td>
    </tr>
<?php endif; ?>
</tbody>

                </table>
            </div>
        </div>

        <!-- Ongoing -->
        <div class="tab-pane fade" id="ongoing" role="tabpanel">
   
        <!-- <div class="table-responsive shadow-sm rounded bg-white p-3"> -->
     <div class="table-responsive p-3" style="background-color: transparent; box-shadow: none;">
    <table class="table table-striped table-bordered align-middle" style="background-color: transparent;">
        <thead style="background-color: #004d00; color: white;">

        <table class="table table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>No.</th>
                            <th>Driver</th>
                            <th>Vehicle</th>
                            <th>Purpose</th>
                            <th>Destination</th>
                            <th>Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                   <tbody>
                    <!-- <div class="itinerary"> -->
<?php $__empty_1 = true; $__currentLoopData = $onGoingItineraries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $itinerary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr data-id="<?php echo e($itinerary->id); ?>">
        <td><?php echo e($index + 1); ?></td>
        <td><?php echo e($itinerary->driver->name ?? '-'); ?></td>
        <td>
            <?php if($itinerary->vehicle): ?>
                <?php echo e($itinerary->vehicle->model); ?> - <?php echo e($itinerary->vehicle->plate_number); ?>

            <?php else: ?>
                -
            <?php endif; ?>
        </td>
        <td><?php echo e($itinerary->purpose); ?></td>
        <td><?php echo e($itinerary->destination); ?></td>
        <td>
            <?php if($itinerary->date_from == $itinerary->date_to): ?>
                <?php echo e(\Carbon\Carbon::parse($itinerary->date_from)->format('M d, Y')); ?>

            <?php else: ?>
                <?php echo e(\Carbon\Carbon::parse($itinerary->date_from)->format('M d, Y')); ?> -
                <?php echo e(\Carbon\Carbon::parse($itinerary->date_to)->format('M d, Y')); ?>

            <?php endif; ?>
        </td>
 
        <td class="text-center">
            <a href="<?php echo e(route('itineraries.show', $itinerary->id)); ?>" class="btn btn-sm btn-outline-primary view-btn">
                <i class="fas fa-eye"></i> View
            </a>

            <a href="<?php echo e(route('itineraries.edit', $itinerary->id)); ?>" 
               class="btn btn-sm btn-outline-warning edit-btn" 
               data-id="<?php echo e($itinerary->id); ?>">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form action="<?php echo e(route('itineraries.archive', $itinerary->id)); ?>" method="POST" class="d-inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-archive"></i> Archive
                </button>
            </form>
        </td>
    </tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr>
        <td colspan="7" class="text-center text-muted">No On-going Itineraries.</td>
    </tr>
<?php endif; ?>
</tbody>

                </table>
            </div>
        </div>

        <!-- Completed -->
        <div class="tab-pane fade" id="completed" role="tabpanel">
        
        <!-- <div class="table-responsive shadow-sm rounded bg-white p-3"> -->
          <div class="table-responsive p-3" style="background-color: transparent; box-shadow: none;">
    <table class="table table-striped table-bordered align-middle" style="background-color: transparent;">
        <thead style="background-color: #004d00; color: white;">
        
        <table class="table table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>No.</th>
                            <th>Driver</th>
                            <th>Vehicle</th>
                            <th>Purpose</th>
                            <th>Destination</th>
                            <th>Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
               <tbody>
                <!-- <div class="itinerary"> -->
<?php $__empty_1 = true; $__currentLoopData = $completedItineraries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $itinerary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr data-id="<?php echo e($itinerary->id); ?>">
        <td><?php echo e($index + 1); ?></td>
        <td><?php echo e($itinerary->driver->name ?? '-'); ?></td>
        <td>
            <?php if($itinerary->vehicle): ?>
                <?php echo e($itinerary->vehicle->model); ?> - <?php echo e($itinerary->vehicle->plate_number); ?>

            <?php else: ?>
                -
            <?php endif; ?>
        </td>
        <td><?php echo e($itinerary->purpose); ?></td>
        <td><?php echo e($itinerary->destination); ?></td>
        <td>
            <?php if($itinerary->date_from == $itinerary->date_to): ?>
                <?php echo e(\Carbon\Carbon::parse($itinerary->date_from)->format('M d, Y')); ?>

            <?php else: ?>
                <?php echo e(\Carbon\Carbon::parse($itinerary->date_from)->format('M d, Y')); ?> -
                <?php echo e(\Carbon\Carbon::parse($itinerary->date_to)->format('M d, Y')); ?>

            <?php endif; ?>
        </td>

        <td class="text-center">
            <a href="<?php echo e(route('itineraries.show', $itinerary->id)); ?>" class="btn btn-sm btn-outline-primary view-btn">
                <i class="fas fa-eye"></i> View
            </a>

            <a href="<?php echo e(route('itineraries.edit', $itinerary->id)); ?>" 
               class="btn btn-sm btn-outline-warning edit-btn" 
               data-id="<?php echo e($itinerary->id); ?>">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form action="<?php echo e(route('itineraries.archive', $itinerary->id)); ?>" method="POST" class="d-inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-archive"></i> Archive
                </button>
            </form>
        </td>
    </tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr>
        <td colspan="7" class="text-center text-muted">No Completed Itineraries.</td>
    </tr>
<?php endif; ?>
</tbody>

                </table>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchForm = document.querySelector('.search-bar');
    const searchInput = searchForm.querySelector('input');

    function filterTables() {
        document.querySelectorAll('.tab-pane').forEach(tab => {
            const rows = Array.from(tab.querySelectorAll('tbody tr'));
            let visibleIndex = 1;

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchInput.value.toLowerCase())) {
                    row.style.display = '';
                    // Update the "No." column (first <td>)
                    row.querySelector('td:first-child').textContent = visibleIndex++;
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // Live search
    searchInput.addEventListener('input', filterTables);

    // Search on button click / Enter
    searchForm.addEventListener('submit', function(e) {
        e.preventDefault(); // prevent page reload
        filterTables();
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.querySelector('.search-bar input');
    const rowsPerPage = 10;

    function updateTable(tab) {
        const rows = Array.from(tab.querySelectorAll('tbody tr'));
        const filter = searchInput.value.toLowerCase();

        // Filter rows
        const visibleRows = rows.filter(row => row.textContent.toLowerCase().includes(filter));
        const paginationContainerId = tab.id + '-pagination';
        let currentPage = 1;
        const pages = Math.ceil(visibleRows.length / rowsPerPage);

        // Create or get pagination container
        let pagDiv = document.getElementById(paginationContainerId);
        if (!pagDiv) {
            pagDiv = document.createElement('div');
            pagDiv.id = paginationContainerId;
            pagDiv.className = 'pagination';
            tab.appendChild(pagDiv);
        }

        function renderPage(page) {
            currentPage = page;

            // Show/hide rows and renumber
            visibleRows.forEach((row, index) => {
                if (index >= (page - 1) * rowsPerPage && index < page * rowsPerPage) {
                    row.style.display = '';
                    row.querySelector('td:first-child').textContent = index - (page - 1) * rowsPerPage + 1;
                } else {
                    row.style.display = 'none';
                }
            });

            // Render pagination buttons
            pagDiv.innerHTML = '';

            // Prev button
            const prev = document.createElement('a');
            prev.href = "#";
            prev.textContent = 'Prev';
            prev.className = (page === 1 ? 'disabled' : '');
            prev.addEventListener('click', function(e) {
                e.preventDefault();
                if (currentPage > 1) renderPage(currentPage - 1);
            });
            pagDiv.appendChild(prev);

            // Page numbers
            for (let i = 1; i <= pages; i++) {
                const btn = document.createElement('a');
                btn.href = "#";
                btn.textContent = i;
                btn.className = (i === page ? 'active' : '');
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    renderPage(i);
                });
                pagDiv.appendChild(btn);
            }

            // Next button
            const next = document.createElement('a');
            next.href = "#";
            next.textContent = 'Next';
            next.className = (page === pages || pages === 0 ? 'disabled' : '');
            next.addEventListener('click', function(e) {
                e.preventDefault();
                if (currentPage < pages) renderPage(currentPage + 1);
            });
            pagDiv.appendChild(next);
        }

        renderPage(1); // initialize page
    }

    // Initialize all tabs
    document.querySelectorAll('.tab-pane').forEach(tab => updateTable(tab));

    // Re-run on search input
    searchInput.addEventListener('input', function() {
        document.querySelectorAll('.tab-pane').forEach(tab => updateTable(tab));
    });

    // Also run on form submit
    document.querySelector('.search-bar').addEventListener('submit', function(e) {
        e.preventDefault();
        document.querySelectorAll('.tab-pane').forEach(tab => updateTable(tab));
    });
});
</script>

<!-- Edit Itinerary Modal -->
<div class="modal fade" id="editItineraryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-l">
        <div class="modal-content rounded-3 shadow">
   <div class="modal-header d-flex align-items-center" style="background-color:#006400; color:white;">
        <img src="<?php echo e(asset('images/logo1.png')); ?>" alt="CLSU Logo" style="height:25px; margin-right:10px;">
        <h5 class="modal-title fw-bold mb-0 flex-grow-1">Edit Itinerary</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
            <div class="modal-body">
                <form id="editItineraryForm" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    <input type="hidden" name="id" id="editItineraryId">


                 <div class="mb-3">
    <label for="editDriver" class="form-label">Driver</label>
    <select class="form-select" id="editDriver" name="driver_id" required>
        <option value="">-- Select Driver --</option>
        <?php $__currentLoopData = $drivers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $driver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($driver->id); ?>">
                <?php echo e($driver->first_name); ?> <?php echo e($driver->last_name); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
                    <div class="mb-3">
                        <label for="editVehicle" class="form-label">Vehicle</label>
                        <select class="form-select" id="editVehicle" name="vehicle_id">
                            <option value="">-- Select Vehicle --</option>
                            <?php $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($vehicle->id); ?>"><?php echo e($vehicle->model); ?> - <?php echo e($vehicle->plate_number); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="editPurpose" class="form-label">Purpose</label>
                        <input type="text" class="form-control" id="editPurpose" name="purpose" required>
                    </div>

                    <div class="mb-3">
                        <label for="editDestination" class="form-label">Destination</label>
                        <input type="text" class="form-control" id="editDestination" name="destination" required>
                    </div>

                    <div class="mb-3">
                        <label for="editDateFrom" class="form-label">Date From</label>
                        <input type="date" class="form-control" id="editDateFrom" name="date_from" required>
                    </div>

                    <div class="mb-3">
                        <label for="editDateTo" class="form-label">Date To</label>
                        <input type="date" class="form-control" id="editDateTo" name="date_to" required>
                    </div>

                    <div class="mb-3">
                        <label for="editStatus" class="form-label">Status</label>
                        <select class="form-select" id="editStatus" name="status" required>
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
    const editForm = document.getElementById('editItineraryForm');
    const successMsg = document.getElementById('itinerary-success');
    const editButtons = document.querySelectorAll('.edit-btn');
    const modalEl = document.getElementById('editItineraryModal');
    const modal = new bootstrap.Modal(modalEl);

    // Helper: format date to "Aug 22, 2025"
    function formatDate(dateStr) {
        if (!dateStr) return '';
        const options = { year: 'numeric', month: 'short', day: 'numeric' };
        return new Date(dateStr).toLocaleDateString('en-US', options);
    }

    // Populate modal
  editButtons.forEach(button => {
    button.addEventListener('click', function(e){
        e.preventDefault();

        const itineraryId = this.dataset.id;

        fetch(this.href)
            .then(res => res.json())
            .then(data => {
                // Set modal form action
                editForm.action = '/itineraries/' + data.id;
                document.getElementById('editItineraryId').value = data.id;
                
                // Populate fields
                document.getElementById('editPurpose').value = data.purpose;
                document.getElementById('editDestination').value = data.destination;
                document.getElementById('editDateFrom').value = data.date_from;
                document.getElementById('editDateTo').value = data.date_to;
                document.getElementById('editStatus').value = data.status;

                // Fetch available drivers & vehicles
                const url = `/itineraries/availability?date_from=${data.date_from}&date_to=${data.date_to}&current_id=${data.id}`;
                fetch(url)
                    .then(res => res.json())
                    .then(avail => {
                        const driverSelect = document.getElementById('editDriver');
                        driverSelect.innerHTML = '';
                        avail.drivers.forEach(driver => {
                            const opt = document.createElement('option');
                            opt.value = driver.id;
                            opt.textContent = driver.first_name + ' ' + driver.last_name;
                            driverSelect.appendChild(opt);
                        });
                        driverSelect.value = data.driver_id; // set current

                        const vehicleSelect = document.getElementById('editVehicle');
                        vehicleSelect.innerHTML = '<option value="">-- Select Vehicle --</option>';
                        avail.vehicles.forEach(vehicle => {
                            const opt = document.createElement('option');
                            opt.value = vehicle.id;
                            opt.textContent = vehicle.model + ' - ' + vehicle.plate_number;
                            vehicleSelect.appendChild(opt);
                        });
                        vehicleSelect.value = data.vehicle_id ?? '';
                    });

                modal.show();
            });
    });
});


// Submit form via AJAX
editForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const url = this.action;
    const formData = new FormData(this);

    fetch(url, {
        method: 'POST',
        headers: { 
            'X-Requested-With': 'XMLHttpRequest', 
            'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value 
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.success){
            const itinerary = data.itinerary;
            const row = document.querySelector('.edit-btn[data-id="'+itinerary.id+'"]').closest('tr');

            // Update table row
            row.querySelector('td:nth-child(2)').textContent = itinerary.driver_name ?? '-';
            row.querySelector('td:nth-child(3)').textContent = (itinerary.vehicle_model && itinerary.vehicle_plate) ? itinerary.vehicle_model + ' - ' + itinerary.vehicle_plate : '-';
            row.querySelector('td:nth-child(4)').textContent = itinerary.purpose;
            row.querySelector('td:nth-child(5)').textContent = itinerary.destination;

            const dateFrom = formatDate(itinerary.date_from);
            const dateTo = formatDate(itinerary.date_to);
            row.querySelector('td:nth-child(6)').textContent = dateFrom === dateTo ? dateFrom : dateFrom + ' - ' + dateTo;

            // Add highlight
            row.classList.add('newly-added');
            setTimeout(() => row.classList.remove('newly-added'), 3000); // 3 seconds

            // Show success message
            successMsg.style.display = 'block';
            setTimeout(() => successMsg.style.display='none', 3000); // match highlight time

            modal.hide();
        }
    });
});
});
</script>

<script>
        lucide.createIcons();
</script>
<?php echo $__env->make('admin.itineraries.modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('admin.itineraries.view_modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<!-- GENERATING PDF -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const generateBtn = document.getElementById('generatePdf');
    if (!generateBtn) return;

    let pdfMode = false;

    generateBtn.addEventListener('click', function (e) {
        e.preventDefault();

        const tables = document.querySelectorAll('table tbody');
        const headerCells = document.querySelectorAll('thead tr th:first-child');

        if (!pdfMode) {
            // Enter selection mode
            pdfMode = true;
            generateBtn.innerHTML = '<i class="fas fa-times"></i> Cancel';

            // Replace first header cell with "Select All" + checkbox
            headerCells.forEach(th => {
                th.dataset.original = th.textContent;
                th.textContent = '';

                const container = document.createElement('div');
                container.style.display = 'flex';
                container.style.flexDirection = 'column';
                container.style.alignItems = 'center';

                const label = document.createElement('span');
                label.textContent = 'Select All';
                label.style.fontWeight = '600';
                label.style.color = '#004d00';
                label.style.fontSize = '0.75rem';
                label.style.width = '100px';
                label.style.marginBottom = '10px';

                const selectAll = document.createElement('input');
                selectAll.type = 'checkbox';
                selectAll.id = 'selectAll';
                selectAll.title = 'Select All';
                selectAll.style.width = '16px';
                selectAll.style.height = '16px';

                container.appendChild(label);
                container.appendChild(selectAll);
                th.appendChild(container);

                selectAll.addEventListener('change', function () {
                    const checked = this.checked;
                    document.querySelectorAll('.selectItem').forEach(cb => cb.checked = checked);
                    updateButtonText();
                });
            });

            // Add checkboxes to the first column of every row
            tables.forEach(tbody => {
                tbody.querySelectorAll('tr').forEach((row, index) => {
                    const noCell = row.querySelector('td:first-child');
                    if (!noCell) return;

                    noCell.dataset.original = noCell.textContent;
                    noCell.textContent = '';

                    const checkbox = document.createElement('input');
                    checkbox.type = 'checkbox';
                    checkbox.className = 'selectItem';
                    // prefer dataset id from markup, fallback to row index
                    checkbox.value = row.dataset.id || (index + 1);
                    noCell.appendChild(checkbox);

                    checkbox.addEventListener('change', updateButtonText);
                });
            });

            function updateButtonText() {
                const anyChecked = document.querySelectorAll('.selectItem:checked').length > 0;
                generateBtn.innerHTML = anyChecked
                    ? '<i class="fas fa-file-pdf"></i> Generate PDF'
                    : '<i class="fas fa-times"></i> Cancel';
            }

        } else {
            // Already in selection mode
            const selectedIds = Array.from(document.querySelectorAll('.selectItem:checked'))
                .map(cb => cb.value)
                .filter(Boolean);

            if (selectedIds.length === 0) {
                // Cancel selection mode and restore table
                pdfMode = false;
                generateBtn.innerHTML = '<i class="fas fa-file-pdf" style="margin-right: 5px;"></i> Generate PDF';

                // Restore header text
                headerCells.forEach(th => {
                    if (th.dataset.original !== undefined) {
                        th.textContent = th.dataset.original;
                        delete th.dataset.original;
                    }
                });

                // Restore row numbers (No. column)
                tables.forEach(tbody => {
                    let counter = 1;
                    tbody.querySelectorAll('tr').forEach(row => {
                        const noCell = row.querySelector('td:first-child');
                        if (noCell && noCell.dataset.original !== undefined) {
                            // put the original content back if we stored it
                            noCell.textContent = noCell.dataset.original;
                            delete noCell.dataset.original;
                        } else if (noCell && noCell.textContent.trim() === '') {
                            // or renumber if needed
                            noCell.textContent = counter++;
                        }
                    });
                });

            } else {
                // Open each selected itinerary via ItineraryPdfController
                const baseUrl = window.location.origin;
                selectedIds.forEach(id => {
                    const url = `${baseUrl}/itineraries/${id}/download-pdf`;
                    window.open(url, '_blank');
                });
                // (keep selection mode so user can generate again or cancel)
            }
        }
    });
});
</script>

</body>
</html>
<?php /**PATH C:\Users\acer\Herd\capstone-proj\resources\views/admin/itineraries/index.blade.php ENDPATH**/ ?>