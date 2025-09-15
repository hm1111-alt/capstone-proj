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

        <!-- Right: Search Bar + Add Vehicle Button -->
        <div class="d-flex align-items-center gap-2">
            <!-- Search Bar -->
            <form id="searchForm" class="search-bar" method="GET" action="<?php echo e(route('vehicles.index')); ?>">
                <input type="text" name="search" placeholder="Search vehicles..." value="<?php echo e($search ?? ''); ?>">
                <button type="submit"><i data-lucide="search"></i></button>
            </form>

            <!-- Add Vehicle Button -->
            <a href="<?php echo e(route('vehicles.create')); ?>" class="create-btn" style="display:flex; align-items:center; gap:5px;">
                <i class="fas fa-plus-circle"></i> Add Vehicle
            </a>
        </div>
    </div>

    <!-- Filter -->
    <div style="display:flex; align-items:center; justify-content:flex-start; padding:10px; border-bottom:2px solid #006400; margin-bottom:10px;">
        <label for="vehicleTypeFilter" style="color: #006400; font-weight:bold; font-size:14px; margin-right:10px;">Filter by Type:</label>
        <select id="vehicleTypeFilter" class="form-select" style="width:150px; padding:6px 10px; border:1px solid #ccc; border-radius:5px;">
            <option value="">All Types</option>
            <?php $__currentLoopData = $vehicleTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($type); ?>"><?php echo e(ucfirst($type)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

<!-- Success alert above the table -->
<div id="vehicle-success" class="alert alert-success text-center" 
     style="display:none; margin-bottom:5px; font-size:0.85rem; padding:5px 10px;">
    Vehicle Updated Successfully
</div>

<!-- Vehicles Table -->
<div style="overflow-x:auto;">
    <table class="table table-striped" style="table-layout: fixed; width: 100%;">
        <thead style="background-color:#004d00; color:white;">
            <tr>
                <th style="width:50px;">No.</th>
                <th style="width:150px;">Plate Number</th>
                <th style="min-width:200px;">Model</th>
                <th style="width:150px;">Type</th>
                <th style="width:250px;" class="text-center">Action</th>
            </tr>
        </thead>
<tbody id="vehicle-table-body">
    <?php $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php echo $__env->make('vehicles.partials.vehicle_row', ['vehicle' => $vehicle], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody>
    </table>
</div>


    <!-- Pagination -->
    <div class="pagination">
        <?php echo $__env->make('vehicles.partials.pagination', ['vehicles' => $vehicles], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
</div>

<script>
  lucide.createIcons();
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>
$(document).ready(function() {
    function performSearch(page = 1) {
        let query = $('input[name="search"]').val();
        let vehicleType = $('#vehicleTypeFilter').val(); // get selected filter

        $.ajax({
            url: "<?php echo e(route('vehicles.index')); ?>",
            type: "GET",
            data: {
                search: query,
                type: vehicleType,
                page: page
            },
            success: function(response){
                $('#vehicle-table-body').html(response.html);
                $('.pagination').html(response.pagination);
                lucide.createIcons(); // re-render icons if using Lucide
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    }

    // Trigger search while typing
    $('input[name="search"]').on('keyup', function(){
        performSearch();
    });

    // Filter change triggers search
    $('#vehicleTypeFilter').on('change', function(){
        performSearch();
    });

    // Prevent default form submit
    $('form.search-bar').on('submit', function(e){
        e.preventDefault();
        performSearch();
    });

    // Pagination click
    $(document).on('click', '.pagination a', function(e){
        e.preventDefault();
        let page = $(this).attr('href').split('page=')[1];
        performSearch(page);
    });
});
</script>

<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

<div id="addVehicleModal" class="modal" style="display:none;">
  <div class="modal-wrapper" style="display:flex; justify-content:center; align-items:center; position:fixed; top:0; left:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5); z-index:1000; padding:10px;">
    <div class="modal-content" style="background:#fff; width:500px; max-width:95%; padding:15px 20px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.3); position:relative;">
      <div style="display:flex; align-items:center; gap:10px; background:#004d00; color:white; padding:10px 15px; border-radius:6px 6px 0 0;">
        <img src="<?php echo e(asset('images/logo1.png')); ?>" alt="CLSU Logo" style="height:28px; object-fit:contain;">
        <span style="font-size:16px; font-weight:700; letter-spacing:0.5px;">Add Vehicle</span>
      </div>

      <form id="addVehicleForm" method="POST" enctype="multipart/form-data" style="margin-top:8px; font-size:14px;">
        <?php echo csrf_field(); ?>
        <div style="display:flex; gap:10px;">
          <div style="flex:1;">
            <label>Brand & Model</label>
            <input type="text" name="model" placeholder="Brand & Model" required style="width:100%; margin-bottom:6px; padding:6px; border-radius:5px; border:1px solid #ccc;">
          </div>
          <div style="flex:1;">
            <label>Type</label>
            <input type="text" name="type" placeholder="Type" required style="width:100%; margin-bottom:6px; padding:6px; border-radius:5px; border:1px solid #ccc;">
          </div>
        </div>
        <div style="display:flex; gap:10px;">
          <div style="flex:1;">
            <label>Plate Number</label>
            <input type="text" name="plate_number" placeholder="Plate No." required style="width:100%; margin-bottom:6px; padding:6px; border-radius:5px; border:1px solid #ccc;">
          </div>
          <div style="flex:1;">
            <label>Fuel Type</label>
            <input type="text" name="fuel_type" placeholder="Fuel Type" style="width:100%; margin-bottom:6px; padding:6px; border-radius:5px; border:1px solid #ccc;">
          </div>
        </div>
        <label>Seating Capacity</label>
        <input type="number" name="seating_capacity" placeholder="Seats" style="width:100%; margin-bottom:10px; padding:6px; border-radius:5px; border:1px solid #ccc;">
        <label>Picture</label>
        <input type="file" name="picture" accept="image/*" style="width:100%; margin-bottom:8px;">

        <div style="display:flex; justify-content:flex-end; gap:8px; margin-top:6px;">
          <button type="button" id="cancelVehicleBtn" style="background:#ccc; color:black; border:none; padding:6px 12px; border-radius:5px; font-weight:bold; cursor:pointer;">Cancel</button>
          <button type="submit" style="background:#008000; color:white; border:none; padding:6px 12px; border-radius:5px; font-weight:bold; cursor:pointer;">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>

const addModal = document.getElementById('addVehicleModal');
const createBtn = document.querySelector('.create-btn');
const cancelBtn = document.getElementById('cancelVehicleBtn');
const modalContent = addModal.querySelector('.modal-content');
const addForm = document.getElementById('addVehicleForm');
const vehicleTableBody = document.getElementById('vehicle-table-body');

// Open modal
createBtn.addEventListener('click', e => {
    e.preventDefault();
    addModal.style.display = 'flex';
});

// Close modal
cancelBtn.addEventListener('click', () => addModal.style.display = 'none');
addModal.addEventListener('click', e => {
    if (!modalContent.contains(e.target)) addModal.style.display = 'none';
});

// AJAX submit
addForm.addEventListener('submit', e => {
    e.preventDefault();
    const formData = new FormData(addForm);

    fetch("<?php echo e(route('vehicles.store')); ?>", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Add new row to table
            const temp = document.createElement('tbody');
            temp.innerHTML = data.html;
            const insertedRow = temp.firstElementChild;
            insertedRow.id = `vehicle-${data.vehicle_id}`;
            insertedRow.classList.add('highlighted'); // add class for highlight
            vehicleTableBody.prepend(insertedRow);
renumberVehicles(); // 👈 add this

            addForm.reset();
            addModal.style.display = 'none';

            // Remove highlight after 3 seconds
            setTimeout(() => insertedRow.classList.remove('highlighted'), 3000);
        } else {
            alert('Error: ' + (data.message || 'Unable to save.'));
        }
    })
    .catch(err => {
        console.error('Error saving vehicle:', err);
        alert('An error occurred while saving vehicle data.');
    });
});

// On page load, highlight vehicle if session has ID
window.addEventListener('DOMContentLoaded', () => {
    const highlightId = "<?php echo e(session('highlight_vehicle_id')); ?>";
    if (highlightId) {
        const row = document.getElementById(`vehicle-${highlightId}`);
        if (row) {
            row.classList.add('highlighted');
            // Scroll to the row if you want
            row.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => row.classList.remove('highlighted'), 3000);
        }
    }
});
</script>

<style>
/* Highlight red background */
.highlighted {
    background-color: #ffb3b3 !important;
    transition: background-color 0.5s ease;
}
</style>

<script>
    // Existing performSearch function, now with the filter parameter
    function performSearch(page = 1) {
        let query = $('input[name="search"]').val();
        let vehicleType = $('#vehicleTypeFilter').val(); // Get the selected value from the dropdown

        $.ajax({
            url: "<?php echo e(route('vehicles.index')); ?>",
            type: "GET",
            data: {
                search: query,
                type: vehicleType, // Pass the selected vehicle type to the server
                page: page
            },
          success: function(response){
    $('#vehicle-table-body').html(response.html);
    $('.pagination').html(response.pagination);
    renumberVehicles(); // 👈 add this
    lucide.createIcons();
},

            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    }

    // Trigger search on typing
    $('input[name="search"]').on('keyup', function(){
        performSearch();
    });

    // Prevent default form submit on button click or Enter key
    $('form.search-bar').on('submit', function(e){
        e.preventDefault();
        performSearch();
    });

    // Pagination click
    $(document).on('click', '.pagination a', function(e){
        e.preventDefault();
        let page = $(this).attr('href').split('page=')[1];
        performSearch(page);
    });

    // Add an event listener for the new filter dropdown
    $('#vehicleTypeFilter').on('change', function(){
        performSearch(); // Re-run the search whenever the filter changes
    });
</script>


<!-- Edit Vehicle Modal -->
<div id="editVehicleModal" class="modal" style="display:none;">
  <div class="modal-wrapper" style="display:flex; justify-content:center; align-items:center; position:fixed; top:0; left:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5); z-index:1000; padding:10px;">
    <div class="modal-content" style="width:500px; max-width:95%; padding:15px 20px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.3); position:relative;">
      
      <!-- Header -->
      <div style="display:flex; align-items:center; gap:10px; background:#004d00; color:white; padding:10px 15px; border-radius:6px 6px 0 0;">
        <img src="<?php echo e(asset('images/logo1.png')); ?>" alt="CLSU Logo" style="height:28px; object-fit:contain;">
        <span style="font-size:16px; font-weight:700; letter-spacing:0.5px;">Edit Vehicle</span>
      </div>

      <!-- Form -->
      <form id="editVehicleForm" method="POST" enctype="multipart/form-data" style="margin-top:8px; font-size:14px;">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <input type="hidden" name="vehicle_id" id="editVehicleId">

        <!-- Row 1: Model & Type -->
        <div style="display:flex; gap:10px; margin-bottom:8px;">
          <div style="flex:1;">
            <label>Brand & Model</label>
            <input type="text" name="model" id="editModel" required style="width:100%; padding:6px; border-radius:5px; border:1px solid #ccc;">
          </div>
          <div style="flex:1;">
            <label>Type</label>
            <input type="text" name="type" id="editType" required style="width:100%; padding:6px; border-radius:5px; border:1px solid #ccc;">
          </div>
        </div>

        <!-- Row 2: Plate & Fuel -->
        <div style="display:flex; gap:10px; margin-bottom:8px;">
          <div style="flex:1;">
            <label>Plate Number</label>
            <input type="text" name="plate_number" id="editPlate" required style="width:100%; padding:6px; border-radius:5px; border:1px solid #ccc;">
          </div>
          <div style="flex:1;">
            <label>Fuel Type</label>
            <input type="text" name="fuel_type" id="editFuel" style="width:100%; padding:6px; border-radius:5px; border:1px solid #ccc;">
          </div>
        </div>

        <!-- Row 3: Seats & Picture -->
        <div style="display:flex; gap:10px; margin-bottom:10px;">
          <div style="flex:1;">
            <label>Seating Capacity</label>
            <input type="number" name="seating_capacity" id="editSeats" style="width:100%; padding:6px; border-radius:5px; border:1px solid #ccc;">
          </div>
          <div style="flex:1;">
            <label>Picture</label>
            <input type="file" name="picture" id="editPicture" accept="image/*" style="width:100%; padding:6px;">
          </div>
        </div>

        <!-- Buttons -->
        <div style="display:flex; justify-content:flex-end; gap:8px; margin-top:6px;">
          <button type="button" id="cancelEditBtn" style="background:#ccc; color:black; border:none; padding:8px 14px; border-radius:6px; font-weight:bold; cursor:pointer;">Cancel</button>
          <button type="submit" style="background:#008000; color:white; border:none; padding:8px 14px; border-radius:6px; font-weight:bold; cursor:pointer;">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
const editModal = document.getElementById('editVehicleModal');
const cancelEditBtn = document.getElementById('cancelEditBtn');
const editForm = document.getElementById('editVehicleForm');

// Open modal and populate fields
$(document).on('click', '.edit-btn', function(e) {
    e.preventDefault();
    const btn = $(this);
    $('#editVehicleId').val(btn.data('id'));
    $('#editModel').val(btn.data('model'));
    $('#editType').val(btn.data('type'));
    $('#editPlate').val(btn.data('plate'));
    $('#editFuel').val(btn.data('fuel'));
    $('#editSeats').val(btn.data('seats'));
    editModal.style.display = 'flex';
});

// Close modal
cancelEditBtn.addEventListener('click', () => editModal.style.display = 'none');
editModal.addEventListener('click', e => {
    if (!e.target.closest('.modal-content')) editModal.style.display = 'none';
});

// AJAX submit
editForm.addEventListener('submit', e => {
    e.preventDefault();
    const formData = new FormData(editForm);
    const vehicleId = $('#editVehicleId').val();

    fetch(`/vehicles/${vehicleId}`, {
        method: 'POST', // Laravel needs POST + _method=PUT
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            $(`#vehicle-row-${vehicleId}`).replaceWith(data.html);
            renumberVehicles();
            editModal.style.display = 'none';
        } else {
            alert('Error: ' + (data.message || 'Unable to update vehicle.'));
        }
    })
    .catch(err => console.error(err));
});

function renumberVehicles() {
    $('#vehicle-table-body tr').each(function(index){
        $(this).find('td:first').text(index + 1);
    });
}

</script>


</body>
</html>
<?php /**PATH C:\Users\acer\Herd\capstone-proj\resources\views/vehicles/index.blade.php ENDPATH**/ ?>