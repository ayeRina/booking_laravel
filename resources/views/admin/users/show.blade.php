@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <div class="row mb-4">
    <div class="col-12 d-flex align-items-center justify-content-between">
      <div>
        <h3 class="mb-1">Client Details</h3>
        <p class="text-muted mb-0">Profile and booking history for {{ $user->name }}.</p>
      </div>
      <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary">Back to clients</a>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-12 col-xl-4">
      <div class="card card-rounded p-4 text-center">
        <img src="{{ $user->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=0D9488&color=fff&rounded=true' }}" alt="avatar" class="rounded-circle mb-3" width="96" height="96">
        <h5 class="mb-0">{{ $user->name }}</h5>
        <p class="text-muted small mb-2">{{ $user->email }}</p>
        <p class="mb-2"><span class="badge bg-primary">Administrator</span></p>
        <p class="text-muted">Contact: {{ $user->phone ?? '—' }}</p>
        <p class="text-muted">Registered: {{ $user->created_at?->format('M d, Y') }}</p>
      </div>
    </div>

    <div class="col-12 col-xl-8">
      <div class="card card-rounded p-4">
        <h5 class="mb-3">Booking Summary</h5>
        <div class="d-flex gap-4 mb-4">
          <div>
            <p class="text-muted mb-1">Total Reservations</p>
            <h4>{{ $totalBookings }}</h4>
          </div>
          <div>
            <p class="text-muted mb-1">Approved</p>
            <h4 class="text-success">{{ $approved }}</h4>
          </div>
          <div>
            <p class="text-muted mb-1">Pending</p>
            <h4 class="text-warning">{{ $pending }}</h4>
          </div>
          <div>
            <p class="text-muted mb-1">Declined</p>
            <h4 class="text-danger">{{ $declined }}</h4>
          </div>
        </div>

        <h6 class="mb-3">Booking History</h6>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Service</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @foreach($user->bookings as $booking)
                <tr>
                  <td>{{ $booking->service }}</td>
                  <td>{{ $booking->booking_date?->format('M d, Y') }}</td>
                  <td>{{ $booking->check_out?->format('M d, Y') }}</td>
                  <td><span class="badge bg-{{ $booking->status === 'Approved' ? 'success' : ($booking->status === 'Declined' ? 'danger' : 'warning') }}">{{ $booking->status }}</span></td>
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
