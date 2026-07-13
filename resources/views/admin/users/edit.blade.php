@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <div class="row mb-4">
    <div class="col-12 d-flex align-items-center justify-content-between">
      <div>
        <h3 class="mb-1">Edit Client</h3>
        <p class="text-muted mb-0">Update client profile and access level.</p>
      </div>
      <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary">Back to clients</a>
    </div>
  </div>

  <div class="card card-rounded p-4">
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
      @csrf
      @method('PATCH')

      <div class="mb-3">
        <label class="form-label">Name</label>
        <input name="name" value="{{ old('name', $user->name) }}" class="form-control" required />
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required />
      </div>

      <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" name="is_admin" id="is_admin" value="1" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}>
        <label class="form-check-label" for="is_admin">Administrator</label>
      </div>

      <div class="d-flex gap-2">
        <button class="btn btn-primary">Save User</button>
        <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection