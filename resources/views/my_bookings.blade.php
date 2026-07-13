@extends('layouts.beach')

@section('content')
  <h2 class="mb-4">My Bookings</h2>
  <div class="card card-rounded p-3">
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Room</th>
            <th>Check-in</th>
            <th>Check-out</th>
            <th>Guests</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($bookings as $b)
            @php
              $status = ucfirst($b->status);
              $badgeClass = match(strtolower($b->status)) {
                  'approved' => 'badge bg-success text-white',
                  'pending' => 'badge bg-warning text-dark',
                  'declined' => 'badge bg-danger text-white',
                  default => 'badge bg-secondary text-white',
              };
            @endphp
            <tr>
              <td>{{ $b->id }}</td>
              <td>{{ $b->service }}</td>
              <td>{{ $b->booking_date?->toDateString() ?? '—' }}</td>
              <td>{{ $b->check_out?->toDateString() ?? '—' }}</td>
              <td>{{ $b->guests ?? '—' }}</td>
              <td><span class="{{ $badgeClass }}">{{ $status }}</span></td>
              <td><a href="#" class="btn btn-sm btn-outline-secondary">View</a></td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center">No bookings yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
