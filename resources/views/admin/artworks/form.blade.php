@extends('admin.layout')
@section('title', $artwork->exists ? 'Ubah Artwork' : 'Tambah Artwork')

@section('content')
  <h2 class="section-title mb-4">{{ $artwork->exists ? 'Ubah Artwork' : 'Tambah Artwork' }}</h2>

  <form method="POST" enctype="multipart/form-data" novalidate
        action="{{ $artwork->exists ? route('admin.artworks.update', $artwork) : route('admin.artworks.store') }}">
    @csrf
    @if ($artwork->exists) @method('PUT') @endif

    <div class="row g-3">
      <div class="col-lg-8">
        <label for="title" class="form-label">Judul</label>
        <input type="text" id="title" name="title" value="{{ old('title', $artwork->title) }}"
               class="form-control @error('title') is-invalid @enderror" required />
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="col-lg-4">
        <label for="year" class="form-label">Tahun</label>
        <input type="number" id="year" name="year" value="{{ old('year', $artwork->year) }}"
               class="form-control @error('year') is-invalid @enderror" />
        @error('year') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="col-md-6">
        <label for="artist_id" class="form-label">Artist</label>
        <select id="artist_id" name="artist_id" class="form-select @error('artist_id') is-invalid @enderror" required>
          <option value="">-- Pilih artist --</option>
          @foreach ($artists as $artist)
            <option value="{{ $artist->id }}" @selected(old('artist_id', $artwork->artist_id) == $artist->id)>{{ $artist->name }}</option>
          @endforeach
        </select>
        @error('artist_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="col-md-6">
        <label for="category_id" class="form-label">Kategori</label>
        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
          <option value="">-- Pilih kategori --</option>
          @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $artwork->category_id) == $category->id)>{{ $category->name }}</option>
          @endforeach
        </select>
        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="col-md-4">
        <label for="product_type" class="form-label">Tipe Produk</label>
        <select id="product_type" name="product_type" class="form-select @error('product_type') is-invalid @enderror" required>
          <option value="physical" @selected(old('product_type', $artwork->product_type) === 'physical')>Physical (butuh alamat pengiriman)</option>
          <option value="digital" @selected(old('product_type', $artwork->product_type) === 'digital')>Digital (dikirim manual)</option>
        </select>
        @error('product_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="col-md-4">
        <label for="price" class="form-label">Harga (Rp)</label>
        <input type="number" id="price" name="price" min="0" step="1" value="{{ old('price', $artwork->price !== null ? (int) $artwork->price : '') }}"
               class="form-control @error('price') is-invalid @enderror" required />
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="col-md-4">
        <label for="stock" class="form-label">Stok</label>
        <input type="number" id="stock" name="stock" min="0" value="{{ old('stock', $artwork->stock) }}"
               class="form-control @error('stock') is-invalid @enderror" required />
        @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="col-md-8">
        <label for="medium" class="form-label">Medium</label>
        <input type="text" id="medium" name="medium" value="{{ old('medium', $artwork->medium) }}"
               class="form-control @error('medium') is-invalid @enderror" placeholder="Contoh: Akrilik di atas kanvas" />
        @error('medium') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="col-md-4">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
          <option value="draft" @selected(old('status', $artwork->status) === 'draft')>Draft (tidak tampil di katalog)</option>
          <option value="published" @selected(old('status', $artwork->status) === 'published')>Published</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="col-12">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea id="description" name="description" rows="4"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $artwork->description) }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="col-12">
        <label for="image" class="form-label">Gambar (JPG/PNG/WEBP, maks. 2 MB)</label>
        @if ($artwork->exists)
          <div class="mb-2">
            <img src="{{ $artwork->image_url }}" class="thumb" alt="Gambar saat ini" />
            <small class="text-secondary ms-2">Gambar saat ini. Pilih file baru untuk menggantinya.</small>
          </div>
        @endif
        <input type="file" id="image" name="image" accept="image/*"
               class="form-control @error('image') is-invalid @enderror" />
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>
    </div>

    <div class="mt-4">
      <button type="submit" class="btn btn-gold">Simpan</button>
      <a href="{{ route('admin.artworks.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
  </form>
@endsection
