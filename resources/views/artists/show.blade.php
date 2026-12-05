@extends('layouts.app')
@section('title', $artist->name . ' - ARTSPACE MARKET')

@section('content')
  <section class="py-5">
    <div class="container">
      <div class="row align-items-center g-4 mb-5">
        <div class="col-md-3 text-center">
          @if ($artist->photo_url)
            <img src="{{ $artist->photo_url }}" class="avatar-lg" alt="{{ $artist->name }}" />
          @else
            <span class="avatar-lg placeholder-avatar">{{ strtoupper(substr($artist->name, 0, 1)) }}</span>
          @endif
        </div>
        <div class="col-md-9">
          <h1 class="section-title mb-1">{{ $artist->name }}</h1>
          @if ($artist->nationality)
            <p class="text-secondary mb-2"><i class="bi bi-geo-alt gold"></i> {{ $artist->nationality }}</p>
          @endif
          <p class="text-secondary mb-0">{{ $artist->bio ?? 'Biografi belum tersedia.' }}</p>
        </div>
      </div>

      <h3 class="mb-4">Karya ({{ $artworks->count() }})</h3>
      <div class="row g-4">
        @forelse ($artworks as $artwork)
          @include('partials.artwork-card', ['artwork' => $artwork])
        @empty
          <p class="text-secondary">Belum ada karya yang dipublikasikan.</p>
        @endforelse
      </div>
    </div>
  </section>
@endsection
