<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
    }
    html, body {
      height: 100%;
      overflow: hidden; /* prevent page scroll */
    }
    body {
      display: flex;
      height: 100vh;
      background-color: #f4f4f4;
    }
    /* Sidebar */
   
    .sidebar {
      width: 220px;
      background-color: #006633; /* CLSU green */
      color: #fff;
      padding: 20px;
      position: fixed;
      height: 100%;
      box-shadow: 2px 0 5px rgba(0,0,0,0.15);
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .sidebar .logo {
      max-width: 140px;
      margin-bottom: 30px;
      filter: brightness(0) invert(1);
      user-select: none;
    }

    .sidebar a {
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #0a8241; /* slightly lighter green */
      color: #d4e9d7;
      font-weight: 600;
      text-decoration: none;
      padding: 12px 0;
      margin: 8px 0;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.2);
      transition: background-color 0.3s ease, color 0.3s ease;
      user-select: none;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background-color: #b0d77a; /* lime green */
      color: #004d26; /* dark green */
      box-shadow: 0 4px 8px rgba(176, 215, 122, 0.6);
    }

    .sidebar form {
      margin-top: auto;
      width: 100%;
    }

    .sidebar form button {
      width: 100%;
      background-color: #b0d77a; /* lime green */
      border: none;
      border-radius: 8px;
      color: #004d26; /* dark green */
      font-weight: 700;
      cursor: pointer;
      padding: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      box-shadow: 0 4px 6px rgba(176, 215, 122, 0.6);
      user-select: none;
      transition: background-color 0.3s ease;
    }

    .sidebar form button:hover {
      background-color: #99c465;
    }

    .sidebar form button svg {
      width: 20px;
      height: 20px;
      fill: #004d26; /* dark green */
      flex-shrink: 0;
    }

    .logout-form {
      margin-top: auto; /* push logout button to bottom */
      text-align: center;
    }
    .logout-form button {
      background: none;
      border: none;
      color: #ecf0f1;
      cursor: pointer;
      font-size: 16px;
      padding: 10px;
      width: 100%;
      border-radius: 6px;
      transition: background-color 0.3s ease;
    }
    .logout-form button:hover {
      background-color: darkgreen;
    }
    /* Main content */
    .main {
      margin-left: 220px;
      flex-grow: 1;
      padding: 20px;
      height: 100vh;
      overflow-y: auto; /* only vertical scroll if needed */
      display: flex;
      flex-direction: column;
    }
    .header h1 {
      font-size: 24px;
      margin-bottom: 20px;
      color: #333;
    }
    /* Cards grid */
    .content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }
    .card {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
      text-align: center;
    }
    .card h3 {
      color: green;
      margin-bottom: 10px;
    }
    .card p {
      font-weight: bold;
      font-size: 24px;
      color: #333;
    }
    /* Calendar styles */
    .month-selectors {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      margin-bottom: 10px;
    }
    select {
      padding: 6px 10px;
      font-size: 14px;
    }
    #month-title {
      text-align: center;
      margin-bottom: 10px;
      font-weight: bold;
      font-size: 18px;
      width: 100%;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      font-size: 12px;
      table-layout: fixed; /* equal width columns */
      word-wrap: break-word;
    }
    th, td {
      border: 1px solid #ddd;
      text-align: center;
      vertical-align: top;
      padding: 6px 4px;
      height: 80px;
      overflow-wrap: break-word;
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
      min-width: 25px;
      min-height: 25px;
      padding: 4px 6px;
      transition: color 0.3s ease;
    }
    .trip-btn:hover {
      color: darkgreen;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <img src="<?php echo e(asset('images/motorpool2.png')); ?>" alt="Motorpool Logo" class="logo">

    <a href="<?php echo e(route('dashboard')); ?>" class="active">Dashboard</a>
    <a href="#">Trips</a>
    

    <form method="POST" action="<?php echo e(route('logout')); ?>" class="logout-form">
      <?php echo csrf_field(); ?>
      <button type="submit">Logout</button>
    </form>
  </div>

  <div class="main">
    <div class="header">
      <h1> Driver Dashboard</h1>
    </div>

    <div class="content">
      <div class="card">
        <h3>Drivers</h3>
        <p><?php echo e($driversCount ?? 0); ?></p>
      </div>
      <div class="card">
        <h3>Vehicles</h3>
        <p><?php echo e($vehiclesCount ?? 0); ?></p>
      </div>
      <div class="card">
        <h3>Completed</h3>
        <p><?php echo e($completedCount ?? 0); ?></p>
      </div>
      <div class="card">
        <h3>Ongoing</h3>
        <p><?php echo e($ongoingCount ?? 0); ?></p>
      </div>
    </div>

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
      <tbody id="calendar-body"></tbody>
    </table>

    <script>
      const monthDropdown = document.getElementById("month");
      const yearDropdown = document.getElementById("year");
      const calendarBody = document.getElementById("calendar-body");
      const monthLabel = document.getElementById("month-label");
      const yearLabel = document.getElementById("year-label");
      const months = [
        "January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"
      ];

      // Populate month dropdown
      months.forEach((m, i) => {
        const opt = document.createElement("option");
        opt.value = i;
        opt.textContent = m;
        monthDropdown.appendChild(opt);
      });

      // Populate year dropdown
      const currentYear = new Date().getFullYear();
      for (let y = currentYear - 5; y <= currentYear + 5; y++) {
        const opt = document.createElement("option");
        opt.value = y;
        opt.textContent = y;
        yearDropdown.appendChild(opt);
      }

      function getDaysInMonth(month, year) {
        return new Date(year, month + 1, 0).getDate();
      }

      function renderCalendar() {
        const month = parseInt(monthDropdown.value);
        const year = parseInt(yearDropdown.value);
        const days = getDaysInMonth(month, year);

        // Update heading
        monthLabel.textContent = months[month].toUpperCase();
        yearLabel.textContent = year;

        calendarBody.innerHTML = "";

        // First day of the month (0 = Sunday, ... 6 = Saturday)
        const firstDay = new Date(year, month, 1).getDay();

        let date = 1;
        const totalCells = Math.ceil((firstDay + days) / 7) * 7; // full weeks count

        for (let i = 0; i < totalCells / 7; i++) {
          const tr = document.createElement("tr");

          for (let j = 0; j < 7; j++) {
            const td = document.createElement("td");

            if (i === 0 && j < firstDay) {
              td.textContent = ""; // empty cells before first day
            } else if (date > days) {
              td.textContent = ""; // empty cells after last day
            } else {
              // Day number
              const dayNumber = document.createElement("div");
              dayNumber.style.fontWeight = "bold";
              dayNumber.style.marginBottom = "4px";
              dayNumber.textContent = date;
              td.appendChild(dayNumber);

              // Trip button
              const btn = document.createElement("button");
              btn.className = "trip-btn";
              btn.textContent = "";

              btn.onclick = function () {
                // Create input box
                const input = document.createElement("input");
                input.type = "text";
                input.value = btn.textContent || "";
                input.style.width = "60px";

                // Save button
                const saveBtn = document.createElement("button");
                saveBtn.textContent = "Save";
                saveBtn.style.marginLeft = "4px";
                saveBtn.style.padding = "2px 6px";
                saveBtn.style.fontSize = "12px";
                saveBtn.style.cursor = "pointer";

                // Cancel button
                const cancelBtn = document.createElement("button");
                cancelBtn.textContent = "Cancel";
                cancelBtn.style.marginLeft = "4px";
                cancelBtn.style.padding = "2px 6px";
                cancelBtn.style.fontSize = "12px";
                cancelBtn.style.cursor = "pointer";

                // Container div for input + buttons
                const container = document.createElement("div");
                container.style.display = "flex";
                container.style.justifyContent = "center";
                container.style.alignItems = "center";

                container.appendChild(input);
                container.appendChild(saveBtn);
                container.appendChild(cancelBtn);

                // Replace button with container
                td.replaceChild(container, btn);

                // Save handler
                saveBtn.onclick = function () {
                  btn.textContent = input.value.trim();
                  td.replaceChild(btn, container);
                };

                // Cancel handler
                cancelBtn.onclick = function () {
                  td.replaceChild(btn, container);
                };
              };

              td.appendChild(btn);
              date++;
            }

            tr.appendChild(td);
          }

          calendarBody.appendChild(tr);
        }
      }

      // Set current month/year defaults and render calendar
      const today = new Date();
      monthDropdown.value = today.getMonth();
      yearDropdown.value = today.getFullYear();
      renderCalendar();

      monthDropdown.addEventListener("change", renderCalendar);
      yearDropdown.addEventListener("change", renderCalendar);
    </script>
  </div>
</body>
</html>
<?php /**PATH C:\Users\acer\Herd\capstone-proj\resources\views/driver/dashboard.blade.php ENDPATH**/ ?>