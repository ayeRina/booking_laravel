@extends('layouts.beach')

@section('content')
<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-xl-5">
        <div class="card card-rounded p-4 p-md-5 shadow-lg">
          <div class="text-center mb-4">
            <span class="section-title">AzulShore</span>
            <h2 class="fw-bold mt-3">Create Account</h2>
            <p class="text-muted">Sign up to book stays, save your preferences, and receive resort updates.</p>
          </div>

          @if ($errors->any())
            <div class="alert alert-danger mb-4">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <div class="d-flex justify-content-between align-items-center bg-light rounded-pill p-2 mb-4">
            <a href="{{ route('login') }}" class="btn btn-sm btn-outline-secondary rounded-pill flex-fill me-2">Log In</a>
            <a href="{{ route('register') }}" class="btn btn-sm btn-success rounded-pill flex-fill ms-2">Register</a>
          </div>

          <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control form-control-lg rounded-pill" required autofocus autocomplete="name">
            </div>

            <div class="mb-3">
              <label class="form-label">Email Address</label>
              <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg rounded-pill" required autocomplete="username">
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <input id="password" type="password" name="password" class="form-control form-control-lg rounded-pill" required autocomplete="new-password">
            </div>

            <div class="mb-4">
              <label class="form-label">Confirm Password</label>
              <input id="password_confirmation" type="password" name="password_confirmation" class="form-control form-control-lg rounded-pill" required autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill">Create Account</button>
          </form>

          <p class="text-center text-muted mt-4 mb-0">Already have an account? <a href="{{ route('login') }}" class="text-success">Log in</a></p>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
