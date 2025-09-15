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
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
    }

    body {
      display: flex;
      min-height: 100vh;
      background-color: #f4f4f4;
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
    
    .main {
      margin-left: 220px;
      flex-grow: 1;
      padding: 20px;
    }

    .header {
      background-color: #fff;
      padding: 15px 20px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }

    .header h1 {
      font-size: 24px;
    }

    .content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .card {
      background-color: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
      text-align: center;
    }

    .card h3 {
      margin-bottom: 10px;
      color: green;
    }

    .card p {
      font-size: 24px;
      font-weight: bold;
      color: #333;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 10px;
      overflow-x: auto;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      margin-top: 20px;
      font-size: 12px;
      table-layout: fixed;
    }

    th, td {
      padding: 6px 4px;
      border: 1px solid #ddd;
      text-align: center;
      vertical-align: top;
      word-wrap: break-word;
      height: 80px;
    }

    th {
      background: #f9f9f9;
      color: green;
      font-weight: bold;
    }

    .trip-btn {
      background: transparent;
      border: none;
      color: green;
      cursor: pointer;
      font-size: 14px;
      padding: 4px 6px;
      transition: color 0.3s ease;
    }

    .trip-btn:hover {
      color: darkgreen;
    }

    .month-selectors {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      margin-top: 30px;
      margin-bottom: 10px;
    }

    select {
      padding: 6px 10px;
      font-size: 14px;
    }

    h3#month-title {
      text-align: center;
      margin-bottom: 10px;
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
  </style>
</head>
<body>
  <div class="sidebar">
   <a href="<?php echo e(route('dashboard')); ?>" class="logo-link">
      <img src="<?php echo e(asset('images/logo1.png')); ?>" alt="Motorpool Logo" class="logo" />
    </a>  
  <nav>
      <a href="<?php echo e(route('dashboard')); ?>" class="active"><i class="fas fa-home"></i> Dashboard</a>
      <a href="<?php echo e(route('itineraries.index')); ?>"><i class="fas fa-file-alt"></i> Itinerary</a>
      <a href="<?php echo e(route('trip_ticket.index')); ?>"><i class="fas fa-bus"></i> Trip Ticket</a>
      <a href="<?php echo e(route('vehicles.index')); ?>"><i class="fas fa-car"></i> Vehicles</a>
      <a href="<?php echo e(route('drivers.index')); ?>"><i class="fas fa-id-badge"></i> Drivers</a>
    </nav>
  </div>

  <div class="main">
    <div class="header">
      <h1>Admin Dashboard</h1>
    </div>

    <div class="content">
      <div class="card"><h3>Drivers</h3><p><?php echo e($driversCount); ?></p></div>
      <div class="card"><h3>Vehicles</h3><p><?php echo e($vehiclesCount); ?></p></div>
      <div class="card"><h3>Completed</h3><p><?php echo e($completedCount); ?></p></div>
      <div class="card"><h3>Ongoing</h3><p><?php echo e($ongoingCount); ?></p></div>
    </div>

    <!-- Month & Year Selectors -->
    <div class="month-selectors">
      <h3 id="month-title">Schedule of Trips</h3>
    </div>
    <div class="month-selectors">
      <label for="month">Month:</label>
      <select id="month"></select>
      <label for="year">Year:</label>
      <select id="year"></select>
    </div>

    <br>MONTH OF <span id="month-label">JANUARY</span> <span id="year-label">2025</span>

    <div style="overflow-x: auto;">
      <table>
        <thead>
          <tr>
            <th>Sun</th>
            <th>Mon</th>
            <th>Tue</th>
            <th>Wed</th>
            <th>Thu</th>
            <th>Fri</th>
            <th>Sat</th>
          </tr>
        </thead>
        <tbody id="calendar-body">
          <!-- calendar days will go here -->
        </tbody>
      </table>
    </div>

    <script>
      const monthDropdown = document.getElementById("month");
      const yearDropdown = document.getElementById("year");
      const months = [
        "January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"
      ];

      months.forEach((m, i) => {
        const opt = document.createElement("option");
        opt.value = i;
        opt.textContent = m;
        monthDropdown.appendChild(opt);
      });

      const currentYear = new Date().getFullYear();
      for (let y = currentYear - 5; y <= currentYear + 5; y++) {
        const opt = document.createElement("option");
        opt.value = y;
        opt.textContent = y;
        yearDropdown.appendChild(opt);
      }

      monthDropdown.value = new Date().getMonth();
      yearDropdown.value = currentYear;
    </script>
  </div>
</body>
</html>
<?php /**PATH C:\Users\acer\Herd\capstone-proj\resources\views/dashboard.blade.php ENDPATH**/ ?>