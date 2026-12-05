<nav class="navbar navbar-expand-lg sticky-top navbar-noire">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">
      <span class="logo">ARTSPACE</span>
      <small class="logo-sub">MARKET</small>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#menuUtama" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menuUtama">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('gallery.*', 'artworks.*') ? 'active' : '' }}" href="{{ route('gallery.index') }}">Galeri</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('artists.*') ? 'active' : '' }}" href="{{ route('artists.index') }}">Artist</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('home') }}#tentang">Tentang Kami</a>
        </li>

        @guest
          <li class="nav-item ms-lg-3">
            <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Masuk</a>
          </li>
          <li class="nav-item ms-lg-2">
            <a class="btn btn-gold btn-sm" href="{{ route('register') }}">Daftar</a>
          </li>
        @endguest

        @auth
          {{-- Ikon keranjang hanya untuk customer; jumlah dihitung dari database --}}
          @if (auth()->user()->isCustomer())
            @php $cartCount = auth()->user()->cart?->items()->sum('quantity') ?? 0; @endphp
            <li class="nav-item ms-lg-3">
              <a class="nav-link {{ request()->routeIs('cart.*') ? 'active' : '' }}" href="{{ route('cart.index') }}">
                <i class="bi bi-bag gold"></i> Keranjang
                <span class="badge badge-gold">{{ $cartCount }}</span>
              </a>
            </li>
          @endif

          <li class="nav-item dropdown ms-lg-3">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-person-circle gold"></i> {{ auth()->user()->name }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              @if (auth()->user()->isAdmin())
                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                <li><hr class="dropdown-divider" /></li>
              @endif
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="dropdown-item">Keluar</button>
                </form>
              </li>
            </ul>
          </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>
