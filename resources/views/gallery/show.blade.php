@extends('layouts.app')
@section('title', $artwork->title . ' - ARTSPACE MARKET')

@section('content')
  <section class="py-5">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('gallery.index') }}" class="gold">Galeri</a></li>
          <li class="breadcrumb-item active">{{ $artwork->title }}</li>
        </ol>
      </nav>

      <div class="row g-5">
        <div class="col-md-5">
          <img src="{{ $artwork->image_url }}" class="detail-img" alt="{{ $artwork->title }}" />
        </div>

        <div class="col-md-7">
          @if ($artwork->status === 'draft')
            <div class="alert alert-warning">Karya ini berstatus <strong>draft</strong> dan hanya terlihat oleh admin.</div>
          @endif

          <small class="text-secondary text-uppercase">{{ $artwork->category->name }}</small>
          <h1 class="section-title mb-1">{{ $artwork->title }}</h1>
          <p class="text-secondary">
            oleh <a href="{{ route('artists.show', $artwork->artist) }}" class="gold">{{ $artwork->artist->name }}</a>
          </p>

          <p class="harga fs-3">Rp{{ number_format($artwork->price, 0, ',', '.') }}</p>

          <p class="text-secondary">{{ $artwork->description }}</p>

          <table class="table table-sm w-auto">
            <tr><td class="text-secondary pe-4">Tipe</td><td>{{ $artwork->isDigital() ? 'Digital Artwork' : 'Physical Artwork' }}</td></tr>
            <tr><td class="text-secondary pe-4">Medium</td><td>{{ $artwork->medium ?? '-' }}</td></tr>
            <tr><td class="text-secondary pe-4">Tahun</td><td>{{ $artwork->year ?? '-' }}</td></tr>
            <tr>
              <td class="text-secondary pe-4">Ketersediaan</td>
              <td>
                @if ($artwork->isAvailable())
                  <span class="badge text-bg-success">Tersedia</span> <small class="text-secondary">stok {{ $artwork->stock }}</small>
                @else
                  <span class="badge text-bg-danger">Tidak tersedia</span>
                @endif
              </td>
            </tr>
          </table>

          <p class="text-secondary small">
            @if ($artwork->isDigital())
              <i class="bi bi-envelope"></i> Karya digital: tidak perlu alamat pengiriman. File dikirim manual oleh admin setelah pembayaran diverifikasi.
            @else
              <i class="bi bi-truck"></i> Karya fisik: alamat pengiriman diisi saat checkout.
            @endif
          </p>

          {{-- Tombol beli bergantung pada status login dan peran --}}
          @guest
            <a href="{{ route('login') }}" class="btn btn-gold btn-lg">Masuk untuk membeli</a>
          @else
            @if (auth()->user()->isCustomer())
              @if ($artwork->isAvailable())
                <form method="POST" action="{{ route('cart.store', $artwork) }}" class="d-flex gap-2 align-items-center">
                  @csrf
                  <input type="number" name="quantity" value="1" min="1" max="{{ $artwork->stock }}"
                         class="form-control qty-input" aria-label="Jumlah" />
                  <button type="submit" class="btn btn-gold btn-lg">
                    <i class="bi bi-bag-plus"></i> Tambah ke Keranjang
                  </button>
                </form>
              @else
                <button class="btn btn-secondary btn-lg" disabled>Stok habis</button>
              @endif
            @else
              <p class="text-secondary mb-0">Akun admin tidak dapat berbelanja. Gunakan akun customer.</p>
            @endif
          @endguest
        </div>
      </div>

      @if ($related->isNotEmpty())
        <hr class="garis-footer my-5" />
        <h3 class="mb-4">Karya lain dari {{ $artwork->artist->name }}</h3>
        <div class="row g-4">
          @foreach ($related as $item)
            @include('partials.artwork-card', ['artwork' => $item])
          @endforeach
        </div>
      @endif
    </div>
  </section>
@endsection
