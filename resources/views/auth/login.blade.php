@extends('layouts.app')

@section('title', 'Masuk - ARTSPACE MARKET')

@section('content')
  <section class="py-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
          <div class="card-auth p-4">
            <h2 class="section-title text-center">Masuk</h2>
            <div class="garis-gold mx-auto mb-4"></div>

            <form method="POST" action="{{ route('login') }}" novalidate>
              @csrf
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" required autofocus />
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror" required />
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" />
                <label class="form-check-label text-secondary" for="remember">Ingat saya</label>
              </div>
              <button type="submit" class="btn btn-gold w-100">Masuk</button>
            </form>

            <p class="text-secondary text-center mt-3 mb-0">
              Belum punya akun? <a href="{{ route('register') }}" class="gold">Daftar</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
