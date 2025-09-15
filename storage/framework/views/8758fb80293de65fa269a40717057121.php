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

 <div class="main">
    <div class="d-flex justify-content-between align-items-center mb-3">
    <!-- Left: Heading -->
    <h2 class="mb-0">Drivers</h2>

    <!-- Right: Search Bar + Add Driver Button -->
    <div style="display: flex; align-items: center; gap: 10px;">
        <!-- Search Bar -->
        <form id="searchForm" class="search-bar" method="GET" action="<?php echo e(route('drivers.index')); ?>" style="display:flex; gap:5px;">
            <input type="text" name="search" placeholder="Search..." value="<?php echo e(request('search')); ?>">
            <button type="submit"><i data-lucide="search"></i></button>
        </form>

        <!-- Add Driver Button -->
        <a href="<?php echo e(route('drivers.create')); ?>" class="create-btn" style="display:flex; align-items:center; gap:5px;">
            <i class="fas fa-plus-circle"></i> Add Driver
        </a>
    </div>
</div>


<?php if(session('success')): ?>
  <div class="success-message">
    <?php echo e(session('success')); ?>

  </div>
<?php endif; ?>

<!-- Position Filter -->
<div style="display:flex; align-items:center; justify-content:flex-start; padding:10px; border-bottom:2px solid #006400; margin-bottom:10px;">
    <label for="positionFilter" style="color: #006400; font-weight:bold; font-size:14px; margin-right:10px;">Filter by Position:</label>
    <select id="positionFilter" class="form-select" 
        style="width:120px; padding:7px 8px; font-size:13px; border:1px solid #ccc; border-radius:5px;">
        <option value="">All Positions</option>
        <?php $__currentLoopData = $positions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pos): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($pos); ?>" <?php echo e(($position ?? '') == $pos ? 'selected' : ''); ?>>
                <?php echo e($pos); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>

<!-- Success alert above the drivers table -->
<div id="driver-success" class="alert alert-success text-center" 
     style="display:none; margin-bottom:5px; font-size:0.85rem; padding:5px 10px;">
    Driver Updated Successfully
</div>
<!-- Drivers Table -->
<div style="overflow-x:auto;">
    <table class="table table-striped">
        <thead style="background-color:#004d00; color:white;">
            <tr>
                <th>No.</th>
                <th>Name</th>
                <th>Address</th>
                <th>Phone Number</th>
                <th class="text-center">Action</th>
            </tr>
        </thead>
      <tbody id="driver-table-body">
    <?php echo $__env->make('drivers.partials.driver_table', ['drivers' => $drivers], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</tbody>
    </table>
</div>

<!-- Pagination -->
<div class="pagination">
    <?php echo $__env->make('drivers.partials.pagination', ['drivers' => $drivers], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>
<script>
  lucide.createIcons();
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){

    function fetchDrivers(page = 1){
        let search = $('input[name="search"]').val();       // current search
        let position = $('#positionFilter').val();          // current position filter

        $.ajax({
            url: "<?php echo e(route('drivers.index')); ?>",
            type: 'GET',
            data: { search: search, position: position, page: page },
            success: function(response){
                // Replace table body and pagination
                $('#driver-table-body').html(response.table_html);
                $('.pagination').html(response.pagination_html);

                // Re-create icons
                lucide.createIcons();
            },
            error: function(){
                alert('Failed to fetch drivers.');
            }
        });
    }

    // Search input keyup
    $('input[name="search"]').on('keyup', function(){
        fetchDrivers(); // fetch results based on search + current position
    });

    // Position filter change
    $('#positionFilter').on('change', function(){
        fetchDrivers(); // fetch results based on current search + selected position
    });

    // Pagination click
   $(document).on('click', '.pagination a', function(e){
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchDrivers(page); // fetchDrivers is your existing AJAX function
});

});
</script>

<!-- Edit Driver Modal -->
<div class="modal fade" id="editDriverModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-md"> <!-- smaller, centered -->
    <div class="modal-content">
      
      <!-- Modal Header -->
      <div class="modal-header" style="background-color:#004d00; color:white; align-items:center;">
        <img src="<?php echo e(asset('images/logo1.png')); ?>" alt="CLSU Logo" style="height:35px; margin-right:10px;">
        <h5 class="modal-title mb-0">Edit Driver</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body">
        <form id="editDriverForm">
          <input type="hidden" id="edit-id">

          <div class="row mb-2">
            <div class="col">
              <label for="edit-first-name" class="form-label">First Name</label>
              <input type="text" id="edit-first-name" class="form-control form-control-sm">
            </div>
            <div class="col">
              <label for="edit-last-name" class="form-label">Last Name</label>
              <input type="text" id="edit-last-name" class="form-control form-control-sm">
            </div>
          </div>

          <div class="mb-2">
            <label for="edit-email" class="form-label">Email</label>
            <input type="email" id="edit-email" class="form-control form-control-sm">
          </div>

          <div class="mb-2">
            <label for="edit-address" class="form-label">Address</label>
            <input type="text" id="edit-address" class="form-control form-control-sm">
          </div>

          <div class="mb-2">
            <label for="edit-contact" class="form-label">Contact Number</label>
            <input type="text" id="edit-contact" class="form-control form-control-sm">
          </div>

          <div class="row mb-2">
            <div class="col">
              <label for="edit-position" class="form-label">Position</label>
              <input type="text" id="edit-position" class="form-control form-control-sm">
            </div>
            <div class="col">
              <label for="edit-station" class="form-label">Official Station</label>
              <input type="text" id="edit-station" class="form-control form-control-sm">
            </div>
          </div>

        </form>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button type="button" id="saveDriverBtn" class="btn btn-success btn-sm">Save Changes</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {

    // Open edit modal and populate fields
    $(document).on('click', '.edit-driver-btn', function() {
        let btn = $(this);
        $('#edit-id').val(btn.data('id'));
        $('#edit-first-name').val(btn.data('first_name'));
        $('#edit-last-name').val(btn.data('last_name'));
        $('#edit-email').val(btn.data('email'));
        $('#edit-address').val(btn.data('address'));
        $('#edit-contact').val(btn.data('contact'));
        $('#edit-position').val(btn.data('position'));
        $('#edit-station').val(btn.data('station'));

        var modal = new bootstrap.Modal(document.getElementById('editDriverModal'));
        modal.show();
    });

    // Save changes via AJAX
    $('#saveDriverBtn').on('click', function() {
        let id = $('#edit-id').val();

        $.ajax({
            url: '/drivers/' + id,
            type: 'PUT',
            data: {
                _token: '<?php echo e(csrf_token()); ?>',
                first_name: $('#edit-first-name').val(),
                last_name: $('#edit-last-name').val(),
                email: $('#edit-email').val(),
                address: $('#edit-address').val(),
                contact_num: $('#edit-contact').val(),
                position: $('#edit-position').val(),
                official_station: $('#edit-station').val(),
            },
            success: function(response) {
                // Update table row dynamically
                let row = $('#driver-row-' + id);
                row.find('td:eq(1)').text(response.first_name + ' ' + response.last_name);
                row.find('td:eq(2)').text(response.address);
                row.find('td:eq(3)').text(response.contact_num);

                // Hide modal
                $('#editDriverModal').modal('hide');
            },
            error: function(xhr) {
                alert('Update failed: ' + xhr.responseJSON.message);
            }
        });
    });

});
</script>

<script>
$(document).ready(function() {
    $('#saveDriverBtn').on('click', function() {
        let id = $('#edit-id').val();

        $.ajax({
            url: '/drivers/' + id,
            type: 'PUT',
            data: {
                _token: '<?php echo e(csrf_token()); ?>',
                first_name: $('#edit-first-name').val(),
                last_name: $('#edit-last-name').val(),
                email: $('#edit-email').val(),
                address: $('#edit-address').val(),
                contact_num: $('#edit-contact').val(),
                position: $('#edit-position').val(),
                official_station: $('#edit-station').val(),
            },
            success: function(driver) {
                // Update the table row
                let row = $('#driver-row-' + id);
                row.find('td:eq(1)').text(driver.first_name + ' ' + driver.last_name);
                row.find('td:eq(2)').text(driver.address);
                row.find('td:eq(3)').text(driver.contact_num);

                // Highlight the row
                row.addClass('highlight-updated');
                row[0].scrollIntoView({ behavior: 'smooth', block: 'center' });

                // Show success alert
                $('#driver-success').fadeIn();

                // Hide modal
                $('#editDriverModal').modal('hide');

                // Remove highlight and hide alert after 3 seconds
                setTimeout(() => {
                    row.removeClass('highlight-updated');
                    $('#driver-success').fadeOut();
                }, 3000);
            },
            error: function(xhr) {
                alert('Update failed: ' + xhr.responseJSON.message);
            }
        });
    });
});
</script>

<style>
/* Highlight animation for updated row */
.highlight-updated {
    animation: highlightFlash 3s forwards;
}

@keyframes highlightFlash {
    0%, 80% { background-color: #d4edda; } /* green */
    100% { background-color: transparent; }
}
</style>


</script>
<!-- Toast Container -->
<div id="toast-container" style="position: fixed; top: 20px; right: 20px; z-index: 1055;"></div>


</body>
</html>
<?php /**PATH C:\Users\acer\Herd\capstone-proj\resources\views/drivers/index.blade.php ENDPATH**/ ?>