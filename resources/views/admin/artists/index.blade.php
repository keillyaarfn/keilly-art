@extends('admin.layout')
@section('title', 'Artist')

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h2 class="section-title mb-0">Artist</h2>
    <a href="{{ route('admin.artists.create') }}" class="btn btn-gold"><i class="bi bi-plus-lg"></i> Tambah Artist</a>
  </div>

  <form method="GET" class="row g-2 mb-3">
    <div class="col-md-5">
      <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama artist..." />
    </div>
    <div class="col-auto">
      <button class="btn btn-outline-gold">Cari</button>
      @if (request('q')) <a href="{{ route('admin.artists.index') }}" class="btn btn-outline-secondary">Reset</a> @endif
    </div>
  </form>

  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>Foto</th><th>Nama</th><th>Kebangsaan</th><th>Jumlah Karya</th><th class="text-end">Aksi</th></tr></thead>
      <tbody>
        @forelse ($artists as $artist)
          <tr>
            <td>
              @if ($artist->photo_url)
                <img src="{{ $artist->photo_url }}" class="thumb thumb-round" alt="{{ $artist->name }}" />
              @else
                <span class="thumb thumb-round d-inline-flex align-items-center justify-content-center gold bg-dark">
                  {{ strtoupper(substr($artist->name, 0, 1)) }}
                </span>
              @endif
            </td>
            <td>{{ $artist->name }}</td>
            <td class="text-secondary">{{ $artist->nationality ?? '-' }}</td>
            <td>{{ $artist->artworks_count }}</td>
            <td class="text-end">
              <a href="{{ route('admin.artists.edit', $artist) }}" class="btn btn-sm btn-outline-gold">Ubah</a>
              <form method="POST" action="{{ route('admin.artists.destroy', $artist) }}" class="d-inline"
                    onsubmit="return confirm('Hapus artist ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-secondary text-center">Belum ada artist.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  {{ $artists->links() }}
@endsection
