@extends('layouts.beach')

@section('content')
<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-xl-5">
        <div class="card card-rounded p-4 p-md-5 shadow-lg">
          <div class="text-center mb-4">
            <span class="section-title">AzulShore</span>
            <h2 class="fw-bold mt-3">Welcome Back</h2>
            <p class="text-muted">Login to manage bookings, view reservation details, and enjoy resort perks.</p>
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
            <a href="{{ route('login') }}" class="btn btn-sm btn-success rounded-pill flex-fill me-2">Log In</a>
            <a href="{{ route('register') }}" class="btn btn-sm btn-outline-secondary rounded-pill flex-fill ms-2">Register</a>
          </div>

          <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label">Email Address</label>
              <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg rounded-pill" required autofocus autocomplete="username">
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <input id="password" type="password" name="password" class="form-control form-control-lg rounded-pill" required autocomplete="current-password">
            </div>

            <div class="mb-4 d-flex justify-content-between align-items-center">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                <label class="form-check-label" for="remember_me">Remember me</label>
              </div>
              @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-decoration-none text-success">Forgot password?</a>
              @endif
            </div>

            <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill">Log In to My Account</button>
          </form>

          <div class="text-center mt-4 text-muted">
            Don't have an account? <a href="{{ route('register') }}" class="text-success">Sign up</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
