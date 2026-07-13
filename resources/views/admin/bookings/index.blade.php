@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <div class="row align-items-center mb-4">
    <div class="col-md-6">
      <h3 class="mb-0">Bookings</h3>
      <p class="text-muted">Manage booking approvals, declines, and details.</p>
    </div>
    <div class="col-md-6 text-md-end">
      <form method="GET" action="{{ route('admin.bookings') }}" class="d-flex justify-content-md-end gap-2 flex-wrap">
        <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by guest, email or service" />
        <select name="status" class="form-select">
          <option value="">All statuses</option>
          <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
          <option value="Approved" {{ request('status') === 'Approved' ? 'selected' : '' }}>Approved</option>
          <option value="Declined" {{ request('status') === 'Declined' ? 'selected' : '' }}>Declined</option>
        </select>
        <button class="btn btn-primary">Filter</button>
      </form>
    </div>
  </div>

  <div class="card card-rounded overflow-hidden">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Guest</th>
            <th>Service</th>
            <th>Booking Date</th>
            <th>Check-out</th>
            <th>Status</th>
            <th>Phone</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($bookings as $booking)
            <tr>
              <td>{{ $booking->user?->name ?? 'Guest' }}<br><small class="text-muted">{{ $booking->user?->email ?? '' }}</small></td>
              <td>{{ $booking->service }}</td>
              <td>{{ $booking->booking_date?->format('M d, Y') }}</td>
              <td>{{ $booking->check_out?->format('M d, Y') ?? 'N/A' }}</td>
              <td>
                <span class="badge bg-{{ $booking->status === 'Approved' ? 'success' : ($booking->status === 'Declined' ? 'danger' : 'warning') }}">
                  {{ $booking->status }}
                </span>
              </td>
              <td>{{ $booking->phone }}</td>
              <td>
                <div class="btn-group" role="group">
                  <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-outline-secondary btn-sm">View</a>
                  @if($booking->status === 'Pending')
                    <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="d-inline">
                      @csrf
                      @method('PATCH')
                      <input type="hidden" name="admin_note" value="" />
                      <button type="submit" name="status" value="Approved" class="btn btn-success btn-sm">Approve</button>
                    </form>
                    <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="d-inline">
                      @csrf
                      @method('PATCH')
                      <input type="hidden" name="admin_note" value="" />
                      <button type="submit" name="status" value="Declined" class="btn btn-danger btn-sm">Decline</button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center text-muted">No bookings found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer bg-white border-top py-3">
      {{ $bookings->withQueryString()->links() }}
    </div>
  </div>
</div>
@endsection