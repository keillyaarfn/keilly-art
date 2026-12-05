@extends('layouts.app')

@section('title', 'ARTSPACE MARKET - Digital Art Gallery & Marketplace')

@section('content')
  {{-- HERO --}}
  <header id="beranda" class="py-5">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6 order-2 order-lg-1">
          <h1 class="display-3">Seni yang Menghidupkan Ruang.</h1>
          <p class="lead text-secondary my-4">
            Temukan lukisan pilihan yang menghadirkan karakter, cerita, dan
            keindahan dalam setiap sudut ruangan.
          </p>
          <a href="{{ route('gallery.index') }}" class="btn btn-gold btn-lg">Jelajahi Koleksi</a>
        </div>
        <div class="col-lg-6 order-1 order-lg-2">
          <img src="{{ asset('images/golden-horizon.jpg') }}" class="img-fluid rounded hero-img"
               alt="Lukisan abstrak Golden Horizon" />
        </div>
      </div>
    </div>
  </header>

  {{-- KARYA TERBARU (dari database) --}}
  <section id="koleksi" class="py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="section-title">Karya Terbaru</h2>
        <div class="garis-gold mx-auto"></div>
        <p class="text-secondary mt-3">Karya fisik dan digital pilihan untuk memberi suasana baru pada ruanganmu.</p>
      </div>

      <div class="row g-4">
        @forelse ($artworks as $artwork)
          @include('partials.artwork-card', ['artwork' => $artwork])
        @empty
          <p class="text-center text-secondary">Belum ada karya yang dipublikasikan.</p>
        @endforelse
      </div>
      <div class="text-center mt-4">
        <a href="{{ route('gallery.index') }}" class="btn btn-outline-gold">Lihat Semua Karya</a>
      </div>
    </div>
  </section>

  {{-- KATEGORI --}}
  <section class="py-5">
    <div class="container">
      <div class="text-center mb-4">
        <h2 class="section-title">Kategori</h2>
        <div class="garis-gold mx-auto"></div>
      </div>
      <div class="row g-3">
        @foreach ($categories as $category)
          <div class="col-6 col-lg-3">
            <a href="{{ route('gallery.index', ['category' => $category->slug]) }}" class="text-decoration-none text-reset">
              <div class="stat-card text-center card-hover">
                <h5 class="mb-1">{{ $category->name }}</h5>
                <small class="text-secondary">{{ $category->artworks_count }} karya</small>
              </div>
            </a>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ARTIST PILIHAN --}}
  <section class="py-5">
    <div class="container">
      <div class="text-center mb-4">
        <h2 class="section-title">Artist Pilihan</h2>
        <div class="garis-gold mx-auto"></div>
      </div>
      <div class="row g-4 justify-content-center">
        @foreach ($artists as $artist)
          <div class="col-6 col-lg-3 text-center">
            <a href="{{ route('artists.show', $artist) }}" class="text-decoration-none text-reset">
              @if ($artist->photo_url)
                <img src="{{ $artist->photo_url }}" class="avatar-lg mb-2" alt="{{ $artist->name }}" />
              @else
                <span class="avatar-lg placeholder-avatar mb-2">{{ strtoupper(substr($artist->name, 0, 1)) }}</span>
              @endif
              <h5 class="mb-0">{{ $artist->name }}</h5>
              <small class="text-secondary">{{ $artist->artworks_count }} karya</small>
            </a>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- TENTANG KAMI --}}
  <section id="tentang" class="py-5">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-md-5">
          <img src="{{ asset('images/keillyArt.jpeg') }}" class="img-fluid rounded" alt="Lukisan di galeri Artspace Market" />
        </div>
        <div class="col-md-7">
          <h2 class="section-title">Tentang Artspace Market</h2>
          <div class="garis-gold"></div>
          <p class="text-secondary mt-3">
            Artspace Market adalah galeri seni online yang menyediakan karya fisik dan digital
            untuk memperindah ruangan. Kami percaya setiap karya punya cerita, dan cerita itu
            bisa menjadi bagian dari cerita pemiliknya.
          </p>
          <p class="text-secondary">
            Jelajahi koleksinya, pilih yang paling terasa cocok, lalu biarkan dindingmu bercerita.
          </p>
        </div>
      </div>
    </div>
  </section>
@endsection
