@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <div class="row mb-4">
    <div class="col-12 d-flex align-items-center justify-content-between">
      <div>
        <h3 class="mb-1">Reports</h3>
        <p class="text-muted mb-0">Reservation summaries and service breakdowns.</p>
      </div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-12 col-md-6">
      <div class="card card-rounded p-4">
        <p class="text-muted mb-1">Total Users</p>
        <h3>{{ $totalUsers }}</h3>
      </div>
    </div>
    <div class="col-12 col-md-6">
      <div class="card card-rounded p-4">
        <p class="text-muted mb-1">Total Bookings</p>
        <h3>{{ $totalBookings }}</h3>
      </div>
    </div>
  </div>

  <div class="card card-rounded p-4">
    <h5 class="mb-4">Bookings by Service</h5>
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>Service</th>
            <th>Total Bookings</th>
          </tr>
        </thead>
        <tbody>
          @foreach($bookingReport as $item)
            <tr>
              <td>{{ $item->service }}</td>
              <td>{{ $item->total }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection