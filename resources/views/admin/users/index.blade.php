@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <div class="row mb-4">
    <div class="col-12 d-flex align-items-center justify-content-between">
      <div>
        <h3 class="mb-1">Clients</h3>
        <p class="text-muted mb-0">Manage registered clients and their bookings.</p>
      </div>
      <form method="GET" action="{{ route('admin.users') }}" class="d-flex gap-2">
        <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search users" />
        <button class="btn btn-primary">Search</button>
      </form>
    </div>
  </div>

  <div class="card card-rounded p-4">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th></th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Contact</th>
            <th>Registered</th>
            <th>Total Bookings</th>
            <th>Last Booking</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($users as $user)
            <tr>
              <td class="align-middle">
                <img src="{{ $user->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=0D9488&color=fff&rounded=true' }}" alt="avatar" class="rounded-circle" width="40" height="40">
              </td>
              <td class="align-middle">{{ $user->name }}</td>
              <td class="align-middle">{{ $user->email }}</td>
              <td class="align-middle">{{ $user->phone ?? '—' }}</td>
              <td class="align-middle">{{ $user->created_at?->format('M d, Y') }}</td>
              <td class="align-middle">{{ $user->bookings_count ?? 0 }}</td>
              <td class="align-middle text-nowrap">{{ $user->bookings->first()?->status ?? '—' }}</td>
              <td class="align-middle">
                <div class="btn-group" role="group">
                  <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-secondary btn-sm">View</a>
                  <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                  @unless(auth()->id() === $user->id)
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this client?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                  @endunless
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="card-footer bg-white border-top py-3">
      {{ $users->withQueryString()->links() }}
    </div>
  </div>
</div>
@endsection