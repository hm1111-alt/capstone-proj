<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js']) {{-- kung may Tailwind/Vite ka --}}
    <style>
        body { font-family: sans-serif; }
        .sidebar { width: 220px; height: 100vh; background: #1f2937; color: white; position: fixed; top: 0; left: 0; padding-top: 20px; }
        .sidebar a { display: block; padding: 12px 20px; color: #d1d5db; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover { background: #374151; color: #fff; }
        .content { margin-left: 220px; padding: 20px; }
        .header { font-size: 1.5rem; font-weight: bold; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="sidebar">
    <ul>
        <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li><a href="#">Itinerary</a></li>
        <li><a href="#">Trip Ticket</a></li>
        <li><a href="{{ route('admin.vehicles.index') }}">Vehicles</a></li>
        <li><a href="#">Drivers</a></li>
    </ul>
</div>

    <div class="content">
        @yield('content')
    </div>
</body>
</html>
