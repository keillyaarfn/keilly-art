{{-- Kartu karya yang dipakai ulang di beranda, galeri, dan profil artist. Butuh variabel $artwork --}}
<div class="col-md-6 col-lg-4">
  <a href="{{ route('artworks.show', $artwork) }}" class="text-decoration-none text-reset">
    <div class="card h-100 card-noire card-hover">
      <img src="{{ $artwork->image_url }}" class="card-img-top" alt="{{ $artwork->title }}" />
      <div class="card-body d-flex flex-column">
        <small class="text-secondary text-uppercase">
          {{ $artwork->category->name }} &middot; {{ $artwork->isDigital() ? 'Digital' : 'Fisik' }}
        </small>
        <h5 class="card-title">{{ $artwork->title }}</h5>
        <p class="text-secondary mb-2">oleh {{ $artwork->artist->name }}</p>
        <p class="harga mt-auto mb-0">Rp{{ number_format($artwork->price, 0, ',', '.') }}</p>
        @if ($artwork->stock > 0)
          <small class="text-secondary">Stok: {{ $artwork->stock }}</small>
        @else
          <small class="text-danger">Stok habis</small>
        @endif
      </div>
    </div>
  </a>
</div>
