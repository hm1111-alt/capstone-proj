<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>@yield('title', 'Dashboard')</title>
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
  <div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar">
      <img src="{{ asset('images/motorpool_logo.png') }}" alt="Logo" class="logo">

      <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
      <a href="{{ route('itinerary.create') }}" class="{{ request()->routeIs('itinerary.create') ? 'active' : '' }}">Create Itinerary</a>
      <a href="{{ route('itinerary.index') }}" class="{{ request()->routeIs('itinerary.index') ? 'active' : '' }}">View Itinerary</a>
      <a href="{{ route('vehicles.index') }}" class="{{ request()->routeIs('vehicles.index') ? 'active' : '' }}">Vehicles</a>
      <a href="{{ route('drivers.index') }}" class="{{ request()->routeIs('drivers.index') ? 'active' : '' }}">Drivers</a>
      <a href="{{ route('settings') }}" class="{{ request()->routeIs('settings') ? 'active' : '' }}">Settings</a>

      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">
          <!-- Logout icon -->
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
            <path d="M502.6 278.6l-144 144c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9L402.7 296H192c-13.3 
            0-24-10.7-24-24s10.7-24 24-24h210.7l-78-78c-9.4-9.4-9.4-24.6 
            0-33.9s24.6-9.4 33.9 0l144 144c9.4 9.4 9.4 24.6 0 
            33.9zM160 80c0-13.3 10.7-24 24-24h112c13.3 0 24 
            10.7 24 24v48c0 13.3-10.7 24-24 
            24s-24-10.7-24-24V104H184v304h88v-24c0-13.3 
            10.7-24 24-24s24 10.7 24 24v48c0 
            13.3-10.7 24-24 24H184c-13.3 0-24-10.7-24-24V80z"/>
          </svg>
          Logout
        </button>
      </form>
    </div>

    <!-- Main Content -->
    <div class="main-content">
      @yield('content')
    </div>
  </div>
</body>
</html>
