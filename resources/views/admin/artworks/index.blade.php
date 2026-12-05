@extends('admin.layout')
@section('title', 'Artwork')

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h2 class="section-title mb-0">Artwork</h2>
    <a href="{{ route('admin.artworks.create') }}" class="btn btn-gold"><i class="bi bi-plus-lg"></i> Tambah Artwork</a>
  </div>

  <form method="GET" class="row g-2 mb-3">
    <div class="col-md-5">
      <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul karya..." />
    </div>
    <div class="col-md-3">
      <select name="status" class="form-select">
        <option value="">Semua status</option>
        <option value="published" @selected(request('status') === 'published')>Published</option>
        <option value="draft" @selected(request('status') === 'draft')>Draft</option>
      </select>
    </div>
    <div class="col-auto">
      <button class="btn btn-outline-gold">Cari</button>
      @if (request('q') || request('status')) <a href="{{ route('admin.artworks.index') }}" class="btn btn-outline-secondary">Reset</a> @endif
    </div>
  </form>

  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr><th>Gambar</th><th>Judul</th><th>Artist</th><th>Kategori</th><th>Tipe</th><th>Harga</th><th>Stok</th><th>Status</th><th class="text-end">Aksi</th></tr>
      </thead>
      <tbody>
        @forelse ($artworks as $artwork)
          <tr>
            <td><img src="{{ $artwork->image_url }}" class="thumb" alt="{{ $artwork->title }}" /></td>
            <td>{{ $artwork->title }}</td>
            <td class="text-secondary">{{ $artwork->artist->name }}</td>
            <td class="text-secondary">{{ $artwork->category->name }}</td>
            <td><span class="badge text-bg-secondary">{{ $artwork->isDigital() ? 'Digital' : 'Fisik' }}</span></td>
            <td>Rp{{ number_format($artwork->price, 0, ',', '.') }}</td>
            <td class="{{ $artwork->stock === 0 ? 'text-danger' : '' }}">{{ $artwork->stock }}</td>
            <td>
              <span class="badge {{ $artwork->status === 'published' ? 'text-bg-success' : 'text-bg-warning' }}">
                {{ ucfirst($artwork->status) }}
              </span>
            </td>
            <td class="text-end text-nowrap">
              <a href="{{ route('admin.artworks.edit', $artwork) }}" class="btn btn-sm btn-outline-gold">Ubah</a>
              <form method="POST" action="{{ route('admin.artworks.destroy', $artwork) }}" class="d-inline"
                    onsubmit="return confirm('Hapus karya ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="9" class="text-secondary text-center">Tidak ada karya ditemukan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  {{ $artworks->links() }}
@endsection
