@extends('layouts.app')

@section('title', 'Masuk Akun - Larashop')

@section('content')
<div class="row justify-content-center align-items-center my-5" style="min-height: 70vh;">
    <div class="col-12 col-md-6 col-lg-5">

        <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
            <div class="card-body p-4 p-md-5">

                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded mb-3 shadow-sm" style="width: 64px; height: 64px;">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>
                    <h3 class="fw-extrabold text-dark mb-1" style="letter-spacing: -0.5px;">Larashop</h3>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="login" class="form-label small text-secondary">Email atau Username</label>
                        <div class="input-group border rounded-3 overflow-hidden shadow-sm-input {{ $errors->has('login') ? 'border-danger' : '' }}">
                            <span class="input-group-text bg-white border-0 text-muted px-3">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="text" name="login" id="login"
                                   class="form-control border-0 ps-1 py-2"
                                   placeholder="nama@email.com atau username"
                                   value="{{ old('login') }}"
                                   required autofocus>
                        </div>
                        @error('login')
                            <div class="text-danger small mt-1" style="font-size: 0.8rem;">
                                <i class="bi bi-exclamation-circle-fill me-1"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="password" class="form-label small text-secondary mb-0">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-decoration-none small text-primary fw-medium">
                                    Lupa Sandi?
                                </a>
                            @endif
                        </div>
                        <div class="input-group border rounded-3 overflow-hidden shadow-sm-input {{ $errors->has('password') ? 'border-danger' : '' }}">
                            <span class="input-group-text bg-white border-0 text-muted px-3">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" name="password" id="password"
                                   class="form-control border-0 ps-1 py-2"
                                   placeholder="••••••••"
                                   required>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1" style="font-size: 0.8rem;">
                                <i class="bi bi-exclamation-circle-fill me-1"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4 d-flex align-items-center">
                        <div class="form-check">
                            <input class="form-check-input border-secondary-subtle" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label text-muted small user-select-none" for="remember">
                                Ingat akun saya di perangkat ini
                            </label>
                        </div>
                    </div>

                    <div class="d-grid mb-4">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold py-2 rounded-3 shadow-sm hover-lift">
                            Masuk Ke Akun <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>

                    <div class="text-center pt-2 border-top border-light">
                        <p class="text-muted small mb-0">
                            Belum punya akun?
                            <a href="#" class="text-primary text-decoration-none fw-bold ms-1">
                                Daftar Sekarang
                            </a>
                        </p>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection

@push('styles')
<style>
    .fw-extrabold { font-weight: 800; }

    .shadow-sm-input {
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .shadow-sm-input:focus-within {
        border-color: #0d6efd !important;
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.15) !important;
    }

    .hover-lift {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hover-lift:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 15px rgba(13, 110, 253, 0.25) !important;
    }

    .input-group .form-control.is-invalid {
        border: none !important;
        background-color: #fff5f5;
    }
</style>
@endpush
