<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?></title>

  <style>
    /* Full CSS from before (sidebar, header, table, buttons) */
    * {
      box-sizing: border-box;
      margin: 0; padding: 0;
      font-family: Arial, sans-serif;
    }
    body {
      display: flex;
      min-height: 100vh;
      background: #f4f4f4;
    }
    .sidebar {
      width: 220px;
      background: #006633;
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
      background: #0a8241;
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
      background: #b0d77a;
      color: #004d26;
      box-shadow: 0 4px 8px rgba(176, 215, 122, 0.6);
    }
    .main {
      margin-left: 220px;
      flex-grow: 1;
      padding: 20px;
    }
    .header {
      background: #fff;
      padding: 15px 20px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      margin-bottom: 20px;
      display: flex;
      justify-content: flex-end;
      align-items: center;
      gap: 15px;
    }
    .icon-btn {
      width: 22px; height: 22px;
      color: green;
      cursor: pointer;
    }
    .toolbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      flex-wrap: wrap;
      gap: 10px;
    }
    .toolbar h3 {
      margin: 0; font-size: 24px; color: #333;
      flex-grow: 1;
    }
    .search-bar {
      display: flex;
      align-items: center;
      background: #f1f1f1;
      border-radius: 20px;
      padding: 5px 10px;
      width: 300px;
      gap: 8px;
    }
    .search-bar input {
      border: none;
      outline: none;
      background: transparent;
      padding-left: 10px;
      width: 100%;
    }
    .create-btn {
      padding: 8px 15px;
      border: none;
      border-radius: 5px;
      color: white;
      background: green;
      cursor: pointer;
      white-space: nowrap;
      box-shadow: 0 2px 6px rgba(0, 128, 0, 0.4);
      transition: background-color 0.3s ease;
    }
    .create-btn:hover {
      background: darkgreen;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      font-size: 14px;
      table-layout: fixed;
    }
    th, td {
      padding: 12px 10px;
      border-bottom: 1px solid #ddd;
      text-align: center;
      vertical-align: middle;
      word-wrap: break-word;
    }
    th {
      background: #f9f9f9;
      color: green;
      font-weight: bold;
    }
    td img {
      width: 60px;
      height: auto;
      border-radius: 5px;
    }
    .status {
      padding: 5px 10px;
      border-radius: 20px;
      font-size: 12px;
      color: white;
      display: inline-block;
      min-width: 70px;
    }
    .available { background: green; }
    .inactive { background: gray; }
    .action-buttons button,
    .action-buttons a {
      border: none;
      border-radius: 5px;
      padding: 5px 10px;
      color: white;
      cursor: pointer;
      margin: 0 3px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }
    .view-btn { background: green; }
    .edit-btn { background: darkblue; }
    .delete-btn { background: maroon; }
    .pagination {
      display: flex;
      justify-content: flex-end;
      gap: 5px;
      margin-top: 20px;
    }
    .pagination .active span {
      background: green !important;
      color: white !important;
      border-color: green !important;
    }
  </style>
</head>
<body>

  <?php echo $__env->yieldContent('content'); ?>

  <script src="https://unpkg.com/lucide@latest"></script>
  <script>lucide.createIcons();</script>
</body>
</html>
<?php /**PATH C:\Users\rogel\Herd\motor-pool\resources\views/layouts/app.blade.php ENDPATH**/ ?>