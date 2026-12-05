@extends('admin.layout')
@section('title', 'Kategori')

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h2 class="section-title mb-0">Kategori</h2>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-gold"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>
  </div>

  <form method="GET" class="row g-2 mb-3">
    <div class="col-md-5">
      <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama kategori..." />
    </div>
    <div class="col-auto">
      <button class="btn btn-outline-gold">Cari</button>
      @if (request('q')) <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Reset</a> @endif
    </div>
  </form>

  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Nama</th><th>Slug</th><th>Deskripsi</th><th>Jumlah Karya</th><th class="text-end">Aksi</th></tr></thead>
      <tbody>
        @forelse ($categories as $category)
          <tr>
            <td>{{ $category->name }}</td>
            <td class="text-secondary">{{ $category->slug }}</td>
            <td class="text-secondary">{{ Str::limit($category->description, 60) }}</td>
            <td>{{ $category->artworks_count }}</td>
            <td class="text-end">
              <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-gold">Ubah</a>
              <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline"
                    onsubmit="return confirm('Hapus kategori ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-secondary text-center">Belum ada kategori.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  {{ $categories->links() }}
@endsection
