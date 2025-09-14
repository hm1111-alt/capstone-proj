@extends('layouts.app')

@section('content')
<!-- Sidebar -->
<div class="sidebar">
  <img src="{{ asset('images/motorpool2.png') }}" alt="Motorpool Logo" class="logo">
  <a href="{{ route('dashboard') }}">Dashboard</a>
  <a href="{{ route('approvedTravelOrder.index') }}">Approved Travel Order</a>
  <a href="{{ route('trip_ticket.index') }}">Trip Ticket</a>
  <a href="{{ route('vehicles.index') }}" class="active">Vehicles</a>
  <a href="{{ route('drivers.index') }}">Drivers</a>
</div>

<!-- Main Content -->
<div class="main">
  <!-- Header -->
  <div class="header">
    <div class="header-right">
      <i data-lucide="mail" class="icon-btn"></i>
      <i data-lucide="bell" class="icon-btn"></i>
      <div class="dropdown">
        <i data-lucide="user" class="icon-btn"></i>
        <i data-lucide="chevron-down" class="icon-btn"></i>
      </div>
    </div>
  </div>

  <!-- Toolbar -->
  <div class="toolbar" style="margin-top: 35px;">
    <h3 style="margin: 0; font-size: 24px; color: #333;">Archived Vehicles</h3>
    <div style="display: flex; gap: 10px; align-items: center;">
      <form method="GET" action="{{ route('vehicles.archive') }}" class="search-bar" style="width: 300px;">
        <i data-lucide="search" class="icon-btn"></i>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search...">
        <button type="submit" style="background:none; border:none; cursor:pointer; color:green;">
          <i data-lucide="filter" class="icon-btn"></i>
        </button>
      </form>
      <a href="{{ route('vehicles.create') }}" class="create-btn">Add Record</a>
      <form method="POST" action="{{ route('vehicles.generatePdf') }}" style="display:inline;">
        @csrf
        <button class="create-btn" type="submit">Generate Pdf</button>
      </form>
    </div>
  </div>

  <!-- Vehicles Table -->
  <table>
    <thead>
      <tr>
        <th>No.</th>
        <th>Picture</th>
        <th>Brand & Model</th>
        <th>Type</th>
        <th>Plate Number</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      @forelse($archivedVehicles as $index => $vehicle)
        <tr>
          <td>{{ $archivedVehicles->firstItem() + $index }}</td>
          <td>
            @if($vehicle->picture)
              <img src="{{ asset('storage/' . $vehicle->picture) }}" alt="{{ $vehicle->brand_model }}">
            @else
              <img src="{{ asset('images/default_vehicle.png') }}" alt="No Image">
            @endif
          </td>
          <td>{{ $vehicle->brand_model }}</td>
          <td>{{ $vehicle->type }}</td>
          <td>{{ $vehicle->plate_number }}</td>
          <td>
            <span class="status {{ strtolower(str_replace(' ', '-', $vehicle->status)) }}">
              {{ ucfirst($vehicle->status) }}
            </span>
          </td>
          <td class="action-buttons">
            <a href="{{ route('vehicles.show', $vehicle->id) }}" class="view-btn">
              <i data-lucide="eye" style="width:14px; height:14px;"></i>View
            </a>
            <form action="{{ route('vehicles.restore', $vehicle->id) }}" method="POST" style="display:inline;">
              @csrf
              @method('PUT')
              <button class="archive" type="submit">
                <i data-lucide="corner-up-left" style="width:14px; height:14px;"></i>Restore
              </button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7">No archived vehicles found.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <!-- Pagination -->
  <div class="pagination">
    {{ $archivedVehicles->links() }}
  </div>
</div>

<script>
  lucide.createIcons();
</script>
@endsection
