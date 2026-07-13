@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <div class="row mb-4">
    <div class="col-12 d-flex align-items-center justify-content-between">
      <div>
        <h3 class="mb-1">Calendar</h3>
        <p class="text-muted mb-0">View bookings and block unavailable dates.</p>
      </div>
      <form method="POST" action="{{ route('admin.calendar.blocks.store') }}" class="row g-2 align-items-end">
        @csrf
        <div class="col-auto">
          <label class="form-label visually-hidden" for="blocked_date">Date</label>
          <input type="date" id="blocked_date" name="blocked_date" class="form-control" required>
        </div>
        <div class="col-auto">
          <label class="form-label visually-hidden" for="reason">Reason</label>
          <input type="text" id="reason" name="reason" class="form-control" placeholder="Reason (optional)">
        </div>
        <div class="col-auto">
          <button class="btn btn-primary">Block Date</button>
        </div>
      </form>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-12 col-xl-6">
      <div class="card card-rounded p-4">
        <h5 class="mb-4">Upcoming Bookings</h5>
        <div class="table-responsive">
          <table class="table table-borderless mb-0">
            <thead>
              <tr>
                <th>Service</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse($bookings as $booking)
                <tr>
                  <td>{{ $booking->service }}</td>
                  <td>{{ $booking->booking_date?->format('M d, Y') }}</td>
                  <td>{{ $booking->check_out?->format('M d, Y') }}</td>
                  <td><span class="badge bg-{{ $booking->status === 'Approved' ? 'success' : ($booking->status === 'Declined' ? 'danger' : 'warning') }}">{{ $booking->status }}</span></td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center text-muted">No bookings found.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-12 col-xl-6">
      <div class="card card-rounded p-4">
        <h5 class="mb-4">Blocked Dates</h5>
        <div class="table-responsive">
          <table class="table table-borderless mb-0">
            <thead>
              <tr>
                <th>Date</th>
                <th>Reason</th>
              </tr>
            </thead>
            <tbody>
              @forelse($blockedDates as $blocked)
                <tr>
                  <td>{{ \Carbon\Carbon::parse($blocked->blocked_date)->format('M d, Y') }}</td>
                  <td>{{ $blocked->reason ?? 'Unavailable' }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="2" class="text-center text-muted">No blocked dates added.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection