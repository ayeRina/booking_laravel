@extends('layouts.beach')

@section('content')
  <section class="py-5">
    <div class="container">
      <div class="row align-items-center gy-5">
        <div class="col-lg-5">
          <span class="section-title">Reservations</span>
          <h2 class="display-6 fw-bold mt-3">Book Your Stay</h2>
          <p class="text-muted mt-3">Reserve directly for the best rates and complimentary welcome amenities.</p>
          <div class="mt-4">
            <div class="card feature-card p-4 mb-3">
              <div class="d-flex align-items-center gap-3">
                <div class="icon"><i class="fa-solid fa-calendar-check"></i></div>
                <div>
                  <h6 class="mb-1">Flexible booking</h6>
                  <p class="mb-0 text-muted">Choose check-in and check-out dates with ease.</p>
                </div>
              </div>
            </div>
            <div class="card feature-card p-4">
              <div class="d-flex align-items-center gap-3">
                <div class="icon"><i class="fa-solid fa-wallet"></i></div>
                <div>
                  <h6 class="mb-1">Best rate guarantee</h6>
                  <p class="mb-0 text-muted">Book directly for the best available prices.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="form-card p-5">
            <h3 class="mb-4">Reserve Your Room</h3>
            @if(session('success'))
              <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <form method="POST" action="{{ route('book.store') }}">
              @csrf
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Full Name</label>
                  <input name="name" class="form-control" value="{{ old('name', auth()->user()->name ?? '') }}" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Email Address</label>
                  <input name="email" type="email" class="form-control" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Phone Number</label>
                  <input name="phone" class="form-control" placeholder="+63 9XX XXX XXXX" value="{{ old('phone') }}">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Select Room</label>
                  <select name="room" class="form-select" required>
                    <option value="Deluxe Ocean View">Deluxe Ocean View</option>
                    <option value="Family Beach Villa">Family Beach Villa</option>
                    <option value="Tropical Cottage">Tropical Cottage</option>
                    <option value="Premium Suite">Premium Suite</option>
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Number of Guests</label>
                  <input name="guests" type="number" min="1" class="form-control" value="{{ old('guests', 1) }}" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Check-in Date</label>
                  <input name="check_in" type="date" class="form-control" value="{{ old('check_in') }}" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Check-out Date</label>
                  <input name="check_out" type="date" class="form-control" value="{{ old('check_out') }}" required>
                </div>
                <div class="col-12">
                  <label class="form-label">Special Requests</label>
                  <textarea name="notes" class="form-control" rows="4">{{ old('notes') }}</textarea>
                </div>
                <div class="col-12 text-end">
                  <button class="btn btn-primary-custom text-white px-5">Book Now — Best Rate Guaranteed</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
