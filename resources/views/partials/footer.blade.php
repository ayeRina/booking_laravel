<footer class="footer-dark py-5">
  <div class="container">
    <div class="row gy-4">
      <div class="col-md-4">
        <h5 class="text-white">AzulShore</h5>
        <p class="mb-0">Your luxury tropical escape since 2008. Discover beachfront stays, world-class dining, and unparalleled relaxation.</p>
      </div>
      <div class="col-md-4">
        <h6 class="text-white">Explore</h6>
        <ul class="list-unstyled lh-lg">
          <li><a href="{{ route('home') }}">Home</a></li>
          <li><a href="{{ route('rooms') }}">Rooms</a></li>
          <li><a href="{{ route('gallery') }}">Gallery</a></li>
          <li><a href="{{ route('book') }}">Book Now</a></li>
        </ul>
      </div>
      <div class="col-md-4">
        <h6 class="text-white">Contact</h6>
        <p class="mb-1">1 Azul Shore Drive</p>
        <p class="mb-1">Palawan, Philippines</p>
        <p class="mb-0">hello@azulshore.com</p>
      </div>
    </div>
    <div class="border-top border-white border-opacity-10 mt-4 pt-3 text-center text-muted small">
      &copy; {{ date('Y') }} AzulShore Resort. All rights reserved.
    </div>
  </div>
</footer>
