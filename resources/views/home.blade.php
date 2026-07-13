@extends('layouts.beach')

@section('content')
  <section class="position-relative overflow-hidden" style="min-height: 88vh;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background:linear-gradient(180deg, rgba(5,30,35,0.72), rgba(5,30,35,0.28)); backdrop-filter: blur(2px);"></div>
    <div class="bg-image" style="background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1600&q=80&auto=format&fit=crop'); background-size: cover; background-position: center; position: absolute; inset: 0;"></div>
    <div class="container position-relative py-5 text-white" style="z-index: 2;">
      <div class="row align-items-center" style="min-height: 88vh;">
        <div class="col-lg-7">
          <span class="section-title">Welcome to AzulShore Resort</span>
          <h1 class="display-heading fw-bold text-white mt-3">Where the Ocean <span class="text-accent">Meets Paradise</span></h1>
          <p class="hero-subtitle mt-4 mb-5">Escape to pristine shores, swaying palms, and world-class luxury. Your perfect tropical retreat awaits.</p>
          <div class="d-flex flex-wrap gap-3">
            <a href="{{ route('book') }}" class="btn btn-lg btn-primary-custom px-5">Book Your Stay</a>
            <a href="{{ route('rooms') }}" class="btn btn-lg btn-outline-primary-custom px-5">Explore Rooms</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5">
    <div class="container">
      <div class="row align-items-center gap-5">
        <div class="col-lg-6">
          <span class="section-title">Every Detail</span>
          <h2 class="display-6 fw-bold mt-3">Crafted for Your Perfect Beach Escape</h2>
          <p class="text-muted mt-4">From the moment you arrive, our resort team makes every stay unforgettable with tailored service, elevated dining, and serene beachfront relaxation.</p>
          <div class="row gy-3 mt-4">
            <div class="col-sm-6">
              <div class="feature-card p-4 d-flex gap-3 align-items-start">
                <div class="icon"><i class="fa-solid fa-fish-fins"></i></div>
                <div>
                  <h6 class="mb-1">Beachfront Dining</h6>
                  <p class="mb-0 text-muted">Sunset menus and seaside dining experiences.</p>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="feature-card p-4 d-flex gap-3 align-items-start">
                <div class="icon"><i class="fa-solid fa-water"></i></div>
                <div>
                  <h6 class="mb-1">Infinity Pool</h6>
                  <p class="mb-0 text-muted">Relax poolside with sweeping ocean views.</p>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="feature-card p-4 d-flex gap-3 align-items-start">
                <div class="icon"><i class="fa-solid fa-spa"></i></div>
                <div>
                  <h6 class="mb-1">Spa & Wellness</h6>
                  <p class="mb-0 text-muted">Rejuvenating treatments in a serene setting.</p>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="feature-card p-4 d-flex gap-3 align-items-start">
                <div class="icon"><i class="fa-solid fa-person-swimming"></i></div>
                <div>
                  <h6 class="mb-1">Water Sports</h6>
                  <p class="mb-0 text-muted">Paddleboarding, snorkeling, and more.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="card card-rounded overflow-hidden border-0">
            <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=1200&q=80&auto=format&fit=crop" class="img-fluid" style="height:520px; object-fit:cover;" />
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5 bg-white">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-title">Accommodations</span>
        <h2 class="display-6 fw-bold mt-3">Our Finest Rooms & Villas</h2>
      </div>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card card-rounded overflow-hidden border-0 shadow-sm">
            <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=800&q=60&auto=format&fit=crop" class="img-fluid" style="height:260px; object-fit:cover;" />
            <div class="card-body p-4">
              <span class="badge bg-success text-white mb-3">Most Popular</span>
              <h5>Deluxe Ocean View</h5>
              <p class="text-muted mb-3">Wake up to endless ocean views from a private balcony.</p>
              <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold text-primary">$320/night</span>
                <a href="{{ route('book') }}" class="btn btn-sm btn-primary-custom text-white">Book Now</a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card card-rounded overflow-hidden border-0 shadow-sm">
            <img src="https://images.unsplash.com/photo-1501117716987-c8eec17da689?w=800&q=60&auto=format&fit=crop" class="img-fluid" style="height:260px; object-fit:cover;" />
            <div class="card-body p-4">
              <span class="badge bg-warning text-dark mb-3">Family Pick</span>
              <h5>Beachfront Villa</h5>
              <p class="text-muted mb-3">Spacious design perfect for families and groups.</p>
              <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold text-primary">$580/night</span>
                <a href="{{ route('book') }}" class="btn btn-sm btn-primary-custom text-white">Book Now</a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card card-rounded overflow-hidden border-0 shadow-sm">
            <img src="https://images.unsplash.com/photo-1505691723518-36a6c56b61f9?w=800&q=60&auto=format&fit=crop" class="img-fluid" style="height:260px; object-fit:cover;" />
            <div class="card-body p-4">
              <span class="badge bg-info text-white mb-3">Cozy Retreat</span>
              <h5>Tropical Cottage</h5>
              <p class="text-muted mb-3">A private hideaway nestled among palms.</p>
              <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold text-primary">$260/night</span>
                <a href="{{ route('book') }}" class="btn btn-sm btn-primary-custom text-white">Book Now</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
