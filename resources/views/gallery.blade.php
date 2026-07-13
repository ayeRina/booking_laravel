@extends('layouts.beach')

@section('content')
  <h2 class="mb-4">Gallery</h2>
  <div class="row g-3">
    @php
      $imgs = [
        'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1200&q=80&auto=format&fit=crop',
        'https://images.unsplash.com/photo-1501117716987-c8eec17da689?w=1200&q=80&auto=format&fit=crop',
        'https://images.unsplash.com/photo-1505691723518-36a6c56b61f9?w=1200&q=80&auto=format&fit=crop',
        'https://images.unsplash.com/photo-1493558103817-58b2924bce98?w=1200&q=80&auto=format&fit=crop',
        'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=1200&q=80&auto=format&fit=crop',
        'https://images.unsplash.com/photo-1496412705862-e0088f16f791?w=1200&q=80&auto=format&fit=crop',
      ];
    @endphp

    @foreach($imgs as $img)
      <div class="col-6 col-md-4">
        <div class="card card-rounded overflow-hidden">
          <img src="{{ $img }}" class="img-fluid" style="height:220px;object-fit:cover;" />
        </div>
      </div>
    @endforeach
  </div>
@endsection
