@extends('layouts.app')

@section('title', $product->name . ' - Larashop')

@section('content')
<div class="mb-4">
    <a href="{{ route('products.index') }}" class="btn btn-light border-0 shadow-sm rounded-3 px-3 py-2 text-muted hover-lift">
        <i class="bi bi-arrow-left me-2"></i> Kembali ke Katalog
    </a>
</div>

<div class="card border-0 bg-white shadow-sm rounded-4 overflow-hidden mb-5">
    <div class="card-body p-4 p-lg-5">
        <div class="row g-5">

            <div class="col-12 col-md-6">
                <div class="position-relative rounded-4 overflow-hidden bg-light shadow-sm img-show-wrapper">
                    <span class="badge bg-blur text-primary fw-semibold rounded-pill px-3 py-2 position-absolute top-0 start-0 m-4 z-2">
                        {{ $product->category->name ?? 'Umum' }}
                    </span>

                    <img src="{{ asset('images/' . $product->image) }}"
                         class="w-100 object-fit-cover img-fluid transition-transform duration-500"
                         alt="{{ $product->name }}"
                         style="max-height: 500px; min-height: 350px;">
                </div>
            </div>

            <div class="col-12 col-md-6 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex gap-2 align-items-center mb-3">
                        @if($product->stock > 0)
                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 fw-semibold">
                                <i class="bi bi-check-circle-fill me-1"></i> Stok Ready ({{ $product->stock }} unit)
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2 fw-semibold">
                                <i class="bi bi-x-circle-fill me-1"></i> Stok Habis
                            </span>
                        @endif

                        @if($product->is_active)
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-semibold">Tampilkan di Toko</span>
                        @endif
                    </div>

                    <h1 class="fw-extrabold text-dark mb-2 display-6" style="letter-spacing: -0.5px;">
                        {{ $product->name }}
                    </h1>

                    <p class="text-muted small font-monospace mb-4">
                        <i class="bi bi-calendar3 me-1"></i> Terdaftar pada: {{ \Carbon\Carbon::parse($product->created_at)->translatedFormat('d F Y') }}
                    </p>

                    <div class="p-3 mb-4 d-inline-block">
                        <h2 class="fw-black text-primary mb-0 fs-1">Rp {{ number_format($product->price, 0, ',', '.') }}</h2>
                    </div>

                    <div class="mb-4">
                        <h5 class="fw-bold text-dark border-bottom pb-2">Deskripsi Produk</h5>
                        <p class="text-muted fs-6 style-description" style="text-align: justify;">
                            {{ $product->description }}
                        </p>
                    </div>
                </div>

                <div class="pt-2 border-top border-light mt-auto">
                    <div class="row g-3">
                        <div class="col-12 col-sm-7 col-md-8">
                            <button class="btn btn-primary btn-lg w-100 fw-bold py-2 shadow-sm rounded-3 hover-lift d-flex align-items-center justify-content-center gap-2 {{ $product->stock == 0 ? 'disabled' : '' }}">
                                <i class="bi bi-cart-dash-fill fs-5"></i> Tambah Ke Keranjang
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .fw-extrabold { font-weight: 800; }
    .fw-black { font-weight: 900; }

    .bg-blur {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(8px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }

    .hover-lift {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hover-lift:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.1) !important;
    }

    .img-show-wrapper {
        cursor: zoom-in;
    }
    .img-show-wrapper img {
        transition: transform 0.5s ease;
    }
    .img-show-wrapper:hover img {
        transform: scale(1.03);
    }

    .btn-white {
        background-color: #ffffff;
        transition: all 0.2s ease;
    }
    .btn-white:hover {
        background-color: #f8f9fa;
    }

    .style-description {
        white-space: pre-line;
    }
</style>
@endpush
