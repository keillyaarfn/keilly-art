@extends('admin.layout')
@section('title', $category->exists ? 'Ubah Kategori' : 'Tambah Kategori')

@section('content')
  <h2 class="section-title mb-4">{{ $category->exists ? 'Ubah Kategori' : 'Tambah Kategori' }}</h2>

  <form method="POST" novalidate class="col-lg-6"
        action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
    @csrf
    @if ($category->exists) @method('PUT') @endif

    <div class="mb-3">
      <label for="name" class="form-label">Nama</label>
      <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}"
             class="form-control @error('name') is-invalid @enderror" required />
      @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
      <div class="form-text">Slug dibuat otomatis dari nama.</div>
    </div>
    <div class="mb-3">
      <label for="description" class="form-label">Deskripsi</label>
      <textarea id="description" name="description" rows="4"
                class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
      @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <button type="submit" class="btn btn-gold">Simpan</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Batal</a>
  </form>
@endsection
