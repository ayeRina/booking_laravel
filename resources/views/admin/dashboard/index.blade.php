@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <div class="row g-4 mb-4">
    <div class="col-12 col-md-6 col-xl-3">
      <div class="card card-rounded p-4">
        <div class="d-flex align-items-start justify-content-between">
          <div>
            <p class="text-muted mb-1">Total Registered Clients</p>
            <h3 class="mb-0">{{ $totalUsers }}</h3>
          </div>
          <i class="fa-solid fa-users fa-2x text-primary"></i>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
      <div class="card card-rounded p-4">
        <div class="d-flex align-items-start justify-content-between">
          <div>
            <p class="text-muted mb-1">Total Bookings</p>
            <h3 class="mb-0">{{ $totalBookings }}</h3>
          </div>
          <i class="fa-solid fa-calendar-check fa-2x text-success"></i>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
      <div class="card card-rounded p-4">
        <div class="d-flex align-items-start justify-content-between">
          <div>
            <p class="text-muted mb-1">Pending Bookings</p>
            <h3 class="mb-0">{{ $pendingBookings }}</h3>
          </div>
          <i class="fa-solid fa-clock fa-2x text-warning"></i>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
      <div class="card card-rounded p-4">
        <div class="d-flex align-items-start justify-content-between">
          <div>
            <p class="text-muted mb-1">Approved Bookings</p>
            <h3 class="mb-0">{{ $approvedBookings }}</h3>
          </div>
          <i class="fa-solid fa-check-circle fa-2x text-success"></i>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-12 col-md-6 col-xl-3">
      <div class="card card-rounded p-4">
        <div class="d-flex align-items-start justify-content-between">
          <div>
            <p class="text-muted mb-1">Available Rooms</p>
            <h3 class="mb-0">{{ $availableRooms }}</h3>
          </div>
          <i class="fa-solid fa-water-ladder fa-2x text-info"></i>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
      <div class="card card-rounded p-4">
        <div class="d-flex align-items-start justify-content-between">
          <div>
            <p class="text-muted mb-1">Occupied Rooms</p>
            <h3 class="mb-0">{{ $occupiedRooms }}</h3>
          </div>
          <i class="fa-solid fa-bed fa-2x text-danger"></i>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-12 col-xl-6">
      <div class="card card-rounded p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="mb-0">Monthly Booking Trends</h5>
        </div>
        <canvas id="monthlyBookingsChart" height="220"></canvas>
      </div>
    </div>
    <div class="col-12 col-xl-6">
      <div class="card card-rounded p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="mb-0">Top Room Types</h5>
        </div>
        <canvas id="roomTypeChart" height="220"></canvas>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-12 col-xl-4">
      <div class="card card-rounded p-4">
        <h5 class="mb-4">Booking Status Distribution</h5>
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <p class="text-muted mb-1">Pending</p>
            <h4 class="text-warning">{{ $pendingBookings }}</h4>
          </div>
          <div>
            <p class="text-muted mb-1">Declined</p>
            <h4 class="text-danger">{{ $declinedBookings }}</h4>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12 col-xl-8">
      <div class="card card-rounded p-4">
        <h5 class="mb-4">Booking Volume by Room</h5>
        <div class="table-responsive">
          <table class="table table-borderless">
            <thead>
              <tr>
                <th>Room Type</th>
                <th>Total Bookings</th>
              </tr>
            </thead>
            <tbody>
              @foreach($roomCounts as $room)
                <tr>
                  <td>{{ $room->service }}</td>
                  <td>{{ $room->total }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
const monthlyLabels = {!! json_encode($monthlyBookings->pluck('month')) !!};
const monthlyData = {!! json_encode($monthlyBookings->pluck('total')) !!};
const roomLabels = {!! json_encode($roomCounts->pluck('service')) !!};
const roomData = {!! json_encode($roomCounts->pluck('total')) !!};

new Chart(document.getElementById('monthlyBookingsChart'), {
    type: 'line',
    data: {
        labels: monthlyLabels,
        datasets: [{
            label: 'Bookings',
            data: monthlyData,
            borderColor: '#0f8c76',
            backgroundColor: 'rgba(15,140,118,0.15)',
            fill: true,
            tension: 0.4,
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});

new Chart(document.getElementById('roomTypeChart'), {
    type: 'bar',
    data: {
        labels: roomLabels,
        datasets: [{
            label: 'Bookings',
            data: roomData,
            backgroundColor: '#0f8c76'
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>
@endpush