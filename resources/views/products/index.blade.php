@extends('layouts.app')

@section('title', 'Katalog Produk Premium - Larashop')

@section('content')

<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 rounded-4 overflow-hidden shadow-sm position-relative text-white"
             style="background: linear-gradient(135deg, #0d6efd 0%, #0a46a6 100%);">
            <div class="position-absolute end-0 bottom-0 opacity-10" style="font-size: 10rem; transform: translate(20px, 40px);">
                <i class="bi bi-bag-heart"></i>
            </div>

            <div class="card-body p-4 p-md-5 z-1">
                <div class="row align-items-center">
                    <div class="col-lg-7 mb-4 mb-lg-0">
                        <span class="badge bg-white text-primary fw-bold px-3 py-2 mb-3 shadow-sm rounded-pill text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">
                            Spesial Bulan Ini
                        </span>
                        <h1 class="fw-extrabold display-5 mb-2 text-white" style="letter-spacing: -1px;">Jelajahi Produk Terbaik</h1>
                        <p class="text-white-50 fs-5 mb-0">Dapatkan penawaran harga eksklusif dan kualitas original hanya di Larashop.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form action="{{ route('products.index') }}" method="GET" class="row mb-4 g-3 align-items-center">
    <div class="col-12 col-md-6 col-lg-7">
        <div class="input-group input-group-lg border-0 shadow-sm rounded-3 overflow-hidden">
            <span class="input-group-text bg-white border-0 text-muted px-3"><i class="bi bi-search"></i></span>
            <input type="text" name="search" class="form-control border-0 ps-1 fs-6" value="{{ request('search') }}" placeholder="Cari produk impian Anda disini...">
        </div>
    </div>
    <div class="col-12 col-md-6 col-lg-5">
        <div class="d-flex gap-2 justify-content-md-end">
            <select name="category_id" class="form-select form-select-lg border-0 shadow-sm rounded-3 text-muted" style="font-size: 0.95rem;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-white btn-lg border-0 shadow-sm rounded-3 px-3 text-primary">
                <i class="bi bi-sliders"></i>
            </button>
        </div>
    </div>
</form>

<div class="row g-4">
    @forelse($products as $product)
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card h-100 border-0 bg-white shadow-sm product-card">
                <div class="position-absolute top-0 start-0 w-100 p-3 d-flex justify-content-between align-items-center z-2">
                    <span class="badge bg-blur text-primary fw-semibold rounded-pill px-3 py-2">
                        {{ $product->category->name ?? 'Umum' }}
                    </span>
                </div>

                <div class="img-wrapper overflow-hidden bg-light position-relative">
                    <img src="{{ asset('images/' . $product->image) }}" class="w-100 object-fit-cover transition-transform" alt="{{ $product->name }}" style="height: 240px;">
                    <div class="img-overlay d-flex align-items-center justify-content-center">
                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-white fw-bold shadow-sm rounded-pill px-4">
                            <i class="bi bi-eye-fill me-2"></i> Lihat Detail
                        </a>
                    </div>
                </div>

                <div class="card-body p-4 d-flex flex-column">
                    <p class="text-uppercase text-muted fw-bold mb-1 font-monospace" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                        Stok: {{ $product->stock }} {{ $product->stock <= 15 ? '(Sisa Sedikit)' : '' }}
                    </p>
                    <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none text-dark card-hover-title">
                        <h5 class="fw-bold text-truncate mb-2" title="{{ $product->name }}">{{ $product->name }}</h5>
                    </a>

                    <p class="text-muted small text-truncate-2 mb-3" style="font-size: 0.85rem;">{{ $product->description }}</p>

                    <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top border-light">
                        <div>
                            <span class="text-muted d-block" style="font-size: 0.75rem;">Harga Terbaik</span>
                            <span class="fs-5 fw-extrabold text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>

                        <button class="btn btn-light-primary rounded-3 p-2 d-flex align-items-center justify-content-center text-primary" style="width: 40px; height: 40px;">
                            <i class="bi bi-cart-plus fs-5"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <div class="text-muted mb-3"><i class="bi bi-box-seam display-1"></i></div>
            <h4 class="fw-bold">Produk Tidak Ditemukan</h4>
            <p class="text-muted">Coba ubah kata kunci pencarian atau pilih kategori lainnya.</p>
        </div>
    @endforelse
</div>

<div class="d-flex justify-content-center mt-5">
    {{ $products->appends(request()->query())->links('pagination::bootstrap-5') }}
</div>

@endsection

@push('styles')
<style>
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .pagination .page-item.active .page-link {
        background-color: #0d6efd !important;
        border-color: #0d6efd !important;
        color: #ffffff;
    }
    .pagination .page-link {
        color: #4a5568;
        border-radius: 8px !important;
        margin: 0 3px;
        border: 1px solid #eef2f6;
    }
    .pagination .page-link:hover {
        background-color: #0d6efd;
        color: #ffffff;
    }

    .btn-white {
        background-color: #ffffff;
        color: #0d6efd;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn-white:hover {
        background-color: #f8f9fa;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15) !important;
    }

    .bg-blur {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(8px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .btn-blur {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(8px);
        border: none;
        transition: background 0.2s;
    }
    .btn-blur:hover {
        background: rgba(255, 255, 255, 1);
    }

    .btn-light-primary {
        background-color: #e6f0ff;
        border: none;
        transition: all 0.2s ease;
    }
    .btn-light-primary:hover {
        background-color: #0d6efd;
        color: #ffffff !important;
    }

    .product-card {
        border-radius: 20px !important;
        overflow: hidden;
        transition: transform 0.3s cubic-bezier(0.25, 0.8, 0.25, 1), box-shadow 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08) !important;
    }

    .product-card:hover .img-wrapper img {
        transform: scale(1.06);
    }
    .transition-transform {
        transition: transform 0.4s ease;
    }

    .img-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(13, 110, 253, 0.15);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .product-card:hover .img-overlay {
        opacity: 1;
    }

    .card-hover-title h5 {
        transition: color 0.2s ease;
    }
    .card-hover-title:hover h5 {
        color: #0d6efd !important;
    }

    .fw-extrabold { font-weight: 800; }
</style>
@endpush
