@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
  <h2 class="section-title mb-1">Dashboard</h2>
  <p class="text-secondary">Halo, {{ auth()->user()->name }}.</p>

  <div class="row g-3 mb-4">
    @foreach ([
      ['Total Artwork', $stats['artworks']],
      ['Total Artist', $stats['artists']],
      ['Total Kategori', $stats['categories']],
      ['Total Customer', $stats['customers']],
      ['Total Pesanan', $stats['orders']],
    ] as [$label, $nilai])
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <small class="text-secondary">{{ $label }}</small>
          <div class="angka">{{ $nilai }}</div>
        </div>
      </div>
    @endforeach
    <div class="col-6 col-lg-3">
      <div class="stat-card">
        <small class="text-secondary">Total Penjualan (terverifikasi)</small>
        <div class="angka">Rp{{ number_format($stats['sales'], 0, ',', '.') }}</div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-7">
      <h5>Pesanan Terbaru</h5>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead><tr><th>No. Order</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
          <tbody>
            @forelse ($latestOrders as $order)
              <tr>
                <td>{{ $order->order_number }}</td>
                <td>{{ $order->customer_name }}</td>
                <td>Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                <td><span class="badge text-bg-secondary">{{ $order->order_status }}</span></td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-secondary">Belum ada pesanan.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
    <div class="col-lg-5">
      <h5>Pesan Terbaru</h5>
      <ul class="list-group">
        @forelse ($latestMessages as $msg)
          <li class="list-group-item">
            <strong>{{ $msg->name }}</strong>
            <small class="text-secondary d-block">{{ $msg->subject ?? 'Tanpa subjek' }}</small>
          </li>
        @empty
          <li class="list-group-item text-secondary">Belum ada pesan.</li>
        @endforelse
      </ul>
    </div>
  </div>
@endsection
