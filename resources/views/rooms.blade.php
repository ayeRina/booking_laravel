@extends('layouts.beach')

@section('content')
  <h2 class="mb-4">Rooms & Services</h2>
  <div class="row g-4">
    @php
      $rooms = [
        ['name' => 'Deluxe Ocean View Room','price'=>'$220','img'=>'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=800&q=60&auto=format&fit=crop'],
        ['name'=>'Family Beach Villa','price'=>'$380','img'=>'https://images.unsplash.com/photo-1501117716987-c8eec17da689?w=800&q=60&auto=format&fit=crop'],
        ['name'=>'Tropical Cottage','price'=>'$160','img'=>'https://images.unsplash.com/photo-1505691723518-36a6c56b61f9?w=800&q=60&auto=format&fit=crop'],
        ['name'=>'Premium Suite','price'=>'$480','img'=>'https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=800&q=60&auto=format&fit=crop'],
      ];
    @endphp

    @foreach($rooms as $room)
      <div class="col-md-6 col-lg-4">
        <div class="card card-rounded h-100">
          <img src="{{ $room['img'] }}" class="card-img-top" style="height:220px;object-fit:cover;" />
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">{{ $room['name'] }}</h5>
            <p class="text-muted">Comfortable, modern rooms with beachfront views and premium amenities.</p>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <div class="fw-bold">{{ $room['price'] }}/night</div>
              <a href="{{ route('book') }}" class="btn btn-primary-custom text-white">Book Now</a>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
@endsection
