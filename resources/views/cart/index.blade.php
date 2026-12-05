@extends('layouts.app')
@section('title', 'Keranjang - ARTSPACE MARKET')

@section('content')
  <section class="py-5">
    <div class="container">
      <h1 class="section-title mb-1">Keranjang</h1>
      <div class="garis-gold mb-4"></div>

      @if ($items->isEmpty())
        <div class="text-center py-5">
          <p class="text-secondary">Keranjangmu masih kosong.</p>
          <a href="{{ route('gallery.index') }}" class="btn btn-gold">Jelajahi Galeri</a>
        </div>
      @else
        <div class="row g-4">
          <div class="col-lg-8">
            <div class="table-responsive">
              <table class="table align-middle">
                <thead><tr><th></th><th>Karya</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr></thead>
                <tbody>
                  @foreach ($items as $item)
                    @php
                      $artwork = $item->artwork;
                      $bermasalah = ! $artwork->isAvailable() || $item->quantity > $artwork->stock;
                    @endphp
                    <tr>
                      <td><img src="{{ $artwork->image_url }}" class="cart-thumb" alt="{{ $artwork->title }}" /></td>
                      <td>
                        <a href="{{ route('artworks.show', $artwork) }}" class="text-reset text-decoration-none">{{ $artwork->title }}</a>
                        <small class="d-block text-secondary">{{ $artwork->artist->name }} &middot; {{ $artwork->isDigital() ? 'Digital' : 'Fisik' }}</small>
                        @if ($bermasalah)
                          <small class="text-danger d-block">
                            {{ $artwork->isAvailable() ? 'Jumlah melebihi stok (tersisa ' . $artwork->stock . ')' : 'Karya tidak lagi tersedia' }}
                          </small>
                        @endif
                      </td>
                      <td>Rp{{ number_format($artwork->price, 0, ',', '.') }}</td>
                      <td>
                        <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex gap-1">
                          @csrf @method('PATCH')
                          <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ max($artwork->stock, 1) }}"
                                 class="form-control form-control-sm qty-input" aria-label="Jumlah" />
                          <button class="btn btn-sm btn-outline-gold" title="Perbarui jumlah"><i class="bi bi-check-lg"></i></button>
                        </form>
                      </td>
                      <td>Rp{{ number_format($artwork->price * $item->quantity, 0, ',', '.') }}</td>
                      <td>
                        <form method="POST" action="{{ route('cart.destroy', $item) }}">
                          @csrf @method('DELETE')
                          <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="summary-card">
              <h5>Ringkasan</h5>
              <div class="d-flex justify-content-between mt-3">
                <span class="text-secondary">Total ({{ $items->sum('quantity') }} item)</span>
                <span class="harga">Rp{{ number_format($total, 0, ',', '.') }}</span>
              </div>
              @if ($hasPhysical)
                <small class="text-secondary d-block mt-2">Keranjang berisi karya fisik: alamat pengiriman wajib diisi saat checkout.</small>
              @endif
              <hr class="garis-footer" />
              <small class="text-secondary">Pembayaran pada website ini hanya simulasi dan tidak memproses uang sungguhan.</small>
            </div>
          </div>
        </div>
      @endif
    </div>
  </section>
@endsection
