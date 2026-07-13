<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
  <div class="container">
    <a class="navbar-brand text-white fw-bold" href="{{ route('home') }}">AzulShore</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu" aria-controls="navmenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navmenu">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('rooms') }}">Rooms</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('gallery') }}">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('book') }}">Book Now</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('my.bookings') }}">My Bookings</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
      </ul>
      <div class="d-flex align-items-center">
        @if (Route::has('login'))
          @auth
            @if (auth()->user()->is_admin)
              <a class="btn btn-outline-light me-2" href="{{ route('admin.bookings') }}">Admin Bookings</a>
            @endif
            <a class="btn btn-outline-light me-2" href="{{ route('my.bookings') }}">My Bookings</a>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
              @csrf
              <button type="submit" class="btn btn-outline-light">Logout</button>
            </form>
          @else
            <a class="btn btn-outline-light me-2" href="{{ route('login') }}">Login</a>
            @if (Route::has('register'))
              <a class="btn btn-outline-success" href="{{ route('register') }}">Register</a>
            @endif
          @endauth
        @endif
      </div>
    </div>
  </div>
</nav>
