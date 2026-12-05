@extends('layouts.app')
@section('title', 'Artist - ARTSPACE MARKET')

@section('content')
  <section class="py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h1 class="section-title">Artist</h1>
        <div class="garis-gold mx-auto"></div>
        <p class="text-secondary mt-3">Kenali seniman di balik karya-karya pilihan kami.</p>
      </div>

      <div class="row g-4">
        @forelse ($artists as $artist)
          <div class="col-6 col-md-4 col-lg-3 text-center">
            <a href="{{ route('artists.show', $artist) }}" class="text-decoration-none text-reset">
              @if ($artist->photo_url)
                <img src="{{ $artist->photo_url }}" class="avatar-lg mb-2" alt="{{ $artist->name }}" />
              @else
                <span class="avatar-lg placeholder-avatar mb-2">{{ strtoupper(substr($artist->name, 0, 1)) }}</span>
              @endif
              <h5 class="mb-0">{{ $artist->name }}</h5>
              <small class="text-secondary d-block">{{ $artist->nationality ?? '' }}</small>
              <small class="text-secondary">{{ $artist->artworks_count }} karya</small>
            </a>
          </div>
        @empty
          <p class="text-center text-secondary">Belum ada artist.</p>
        @endforelse
      </div>
      <div class="mt-4">{{ $artists->links() }}</div>
    </div>
  </section>
@endsection
