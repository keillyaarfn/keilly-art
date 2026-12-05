@extends('layouts.app')
@section('title', 'Galeri - ARTSPACE MARKET')

@section('content')
  <section class="py-5">
    <div class="container">
      <div class="text-center mb-4">
        <h1 class="section-title">Galeri</h1>
        <div class="garis-gold mx-auto"></div>
      </div>

      {{-- Form filter memakai method GET agar hasilnya bisa di-bookmark dan pagination tetap membawa filter --}}
      <form method="GET" action="{{ route('gallery.index') }}" class="row g-2 mb-4">
        <div class="col-lg-4">
          <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul karya..." />
        </div>
        <div class="col-6 col-lg-2">
          <select name="category" class="form-select">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
              <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-6 col-lg-2">
          <select name="type" class="form-select">
            <option value="">Semua tipe</option>
            <option value="physical" @selected(request('type') === 'physical')>Fisik</option>
            <option value="digital" @selected(request('type') === 'digital')>Digital</option>
          </select>
        </div>
        <div class="col-6 col-lg-2">
          <select name="sort" class="form-select">
            <option value="">Terbaru</option>
            <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga terendah</option>
            <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga tertinggi</option>
            <option value="title" @selected(request('sort') === 'title')>Judul A-Z</option>
          </select>
        </div>
        <div class="col-6 col-lg-2 d-flex gap-2">
          <button class="btn btn-gold flex-fill">Terapkan</button>
          @if (request()->hasAny(['q', 'category', 'type', 'sort']))
            <a href="{{ route('gallery.index') }}" class="btn btn-outline-secondary">Reset</a>
          @endif
        </div>
      </form>

      <p class="text-secondary">{{ $artworks->total() }} karya ditemukan</p>

      <div class="row g-4">
        @forelse ($artworks as $artwork)
          @include('partials.artwork-card', ['artwork' => $artwork])
        @empty
          <p class="text-center text-secondary py-5">Tidak ada karya yang cocok dengan pencarianmu.</p>
        @endforelse
      </div>

      <div class="mt-4">{{ $artworks->links() }}</div>
    </div>
  </section>
@endsection
