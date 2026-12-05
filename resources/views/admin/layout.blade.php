<!doctype html>
<html lang="id" data-bs-theme="dark">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Admin') - ARTSPACE MARKET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@400;500&display=swap" rel="stylesheet" />
    <link href="{{ asset('css/style.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet" />
  </head>
  <body>
    <div class="container-fluid">
      <div class="row">
        <aside class="col-lg-2 col-md-3 sidebar-admin p-3">
          <a class="text-decoration-none" href="{{ route('admin.dashboard') }}">
            <span class="logo">ARTSPACE</span><br />
            <small class="logo-sub">ADMIN</small>
          </a>
          <ul class="nav flex-column mt-4">
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('admin.artworks.*') ? 'active' : '' }}" href="{{ route('admin.artworks.index') }}">
                <i class="bi bi-image"></i> Artwork
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('admin.artists.*') ? 'active' : '' }}" href="{{ route('admin.artists.index') }}">
                <i class="bi bi-person-palette"></i> Artist
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                <i class="bi bi-tags"></i> Kategori
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('home') }}"><i class="bi bi-box-arrow-up-right"></i> Lihat Website</a>
            </li>
            <li class="nav-item mt-3">
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-gold btn-sm w-100">Keluar</button>
              </form>
            </li>
          </ul>
        </aside>

        <main class="col-lg-10 col-md-9 p-4">
          @include('partials.flash')
          @yield('content')
        </main>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
