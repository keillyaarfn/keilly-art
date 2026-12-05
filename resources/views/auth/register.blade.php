@extends('layouts.app')

@section('title', 'Daftar - ARTSPACE MARKET')

@section('content')
  <section class="py-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
          <div class="card-auth p-4">
            <h2 class="section-title text-center">Daftar</h2>
            <div class="garis-gold mx-auto mb-4"></div>

            <form method="POST" action="{{ route('register') }}" novalidate>
              @csrf
              <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror" required autofocus />
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" required />
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="mb-3">
                <label for="password" class="form-label">Password (minimal 8 karakter)</label>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror" required />
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="mb-3">
                <label for="password_confirmation" class="form-label">Ulangi password</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="form-control" required />
              </div>
              <button type="submit" class="btn btn-gold w-100">Buat Akun</button>
            </form>

            <p class="text-secondary text-center mt-3 mb-0">
              Sudah punya akun? <a href="{{ route('login') }}" class="gold">Masuk</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
