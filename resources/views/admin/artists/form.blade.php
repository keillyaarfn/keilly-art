@extends('admin.layout')
@section('title', $artist->exists ? 'Ubah Artist' : 'Tambah Artist')

@section('content')
  <h2 class="section-title mb-4">{{ $artist->exists ? 'Ubah Artist' : 'Tambah Artist' }}</h2>

  {{-- enctype multipart/form-data WAJIB agar file foto ikut terkirim --}}
  <form method="POST" enctype="multipart/form-data" novalidate class="col-lg-6"
        action="{{ $artist->exists ? route('admin.artists.update', $artist) : route('admin.artists.store') }}">
    @csrf
    @if ($artist->exists) @method('PUT') @endif

    <div class="mb-3">
      <label for="name" class="form-label">Nama</label>
      <input type="text" id="name" name="name" value="{{ old('name', $artist->name) }}"
             class="form-control @error('name') is-invalid @enderror" required />
      @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
      <label for="nationality" class="form-label">Kebangsaan</label>
      <input type="text" id="nationality" name="nationality" value="{{ old('nationality', $artist->nationality) }}"
             class="form-control @error('nationality') is-invalid @enderror" />
      @error('nationality') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
      <label for="bio" class="form-label">Biografi</label>
      <textarea id="bio" name="bio" rows="5" class="form-control @error('bio') is-invalid @enderror">{{ old('bio', $artist->bio) }}</textarea>
      @error('bio') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
      <label for="photo" class="form-label">Foto (JPG/PNG/WEBP, maks. 2 MB)</label>
      @if ($artist->photo_url)
        <div class="mb-2"><img src="{{ $artist->photo_url }}" class="thumb thumb-round" alt="Foto saat ini" />
          <small class="text-secondary ms-2">Foto saat ini. Pilih file baru untuk menggantinya.</small></div>
      @endif
      <input type="file" id="photo" name="photo" accept="image/*"
             class="form-control @error('photo') is-invalid @enderror" />
      @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <button type="submit" class="btn btn-gold">Simpan</button>
    <a href="{{ route('admin.artists.index') }}" class="btn btn-outline-secondary">Batal</a>
  </form>
@endsection
