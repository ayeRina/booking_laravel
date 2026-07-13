@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <div class="row mb-4">
    <div class="col-12 d-flex align-items-center justify-content-between">
      <div>
        <h3 class="mb-1">Booking Details</h3>
        <p class="text-muted mb-0">Review and update this reservation.</p>
      </div>
      <a href="{{ route('admin.bookings') }}" class="btn btn-outline-secondary">Back to bookings</a>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-12 col-xl-7">
      <div class="card card-rounded p-4">
        <h5 class="mb-4">Guest & Booking Information</h5>

        <dl class="row">
          <dt class="col-sm-4 text-muted">Guest</dt>
          <dd class="col-sm-8">{{ $booking->user?->name ?? 'Guest' }}<br><small>{{ $booking->user?->email ?? '' }}</small></dd>

          <dt class="col-sm-4 text-muted">Room / Service</dt>
          <dd class="col-sm-8">{{ $booking->service }}</dd>

          <dt class="col-sm-4 text-muted">Check-in Date</dt>
          <dd class="col-sm-8">{{ $booking->booking_date?->format('M d, Y') ?? 'N/A' }}</dd>

          <dt class="col-sm-4 text-muted">Check-out Date</dt>
          <dd class="col-sm-8">{{ $booking->check_out?->format('M d, Y') ?? 'N/A' }}</dd>

          <dt class="col-sm-4 text-muted">Guests</dt>
          <dd class="col-sm-8">{{ $booking->guests ?? 'N/A' }}</dd>

          <dt class="col-sm-4 text-muted">Phone</dt>
          <dd class="col-sm-8">{{ $booking->phone ?? 'N/A' }}</dd>

          <dt class="col-sm-4 text-muted">Status</dt>
          <dd class="col-sm-8">
            <span class="badge bg-{{ $booking->status === 'Approved' ? 'success' : ($booking->status === 'Declined' ? 'danger' : 'warning') }}">
              {{ $booking->status }}
            </span>
          </dd>

          <dt class="col-sm-4 text-muted">Notes</dt>
          <dd class="col-sm-8">{{ $booking->notes ?? 'None' }}</dd>

          <dt class="col-sm-4 text-muted">Admin Note</dt>
          <dd class="col-sm-8">{{ $booking->admin_note ?? 'None' }}</dd>
        </dl>
      </div>
    </div>

    <div class="col-12 col-xl-5">
      <div class="card card-rounded p-4">
        <h5 class="mb-4">Update Status</h5>
        <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
          @csrf
          @method('PATCH')

          <div class="mb-3">
            <label class="form-label">Admin Note</label>
            <textarea name="admin_note" class="form-control" rows="4">{{ old('admin_note', $booking->admin_note) }}</textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Set Status</label>
            <select name="status" class="form-select">
              <option value="Pending" {{ $booking->status === 'Pending' ? 'selected' : '' }}>Pending</option>
              <option value="Approved" {{ $booking->status === 'Approved' ? 'selected' : '' }}>Approved</option>
              <option value="Declined" {{ $booking->status === 'Declined' ? 'selected' : '' }}>Declined</option>
            </select>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="{{ route('admin.bookings') }}" class="btn btn-outline-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const statusSelect = document.querySelector('select[name="status"]');
      const adminNote = document.querySelector('textarea[name="admin_note"]');

      function toggleNote() {
        if (!statusSelect) return;
        if (statusSelect.value === 'Declined') {
          adminNote.closest('.mb-3').style.display = '';
          adminNote.required = false;
        } else {
          // keep note visible but optional
          adminNote.closest('.mb-3').style.display = '';
          adminNote.required = false;
        }
      }

      statusSelect?.addEventListener('change', toggleNote);
      toggleNote();
    });
  </script>
@endpush