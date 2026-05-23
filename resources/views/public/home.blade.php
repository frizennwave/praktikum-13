@extends('layouts.app')

@section('title', 'Beranda - Toko Online Modern')

@section('content')
@php
    // Data Dummy Kategori
    $categories = [
        ['name' => 'Elektronik', 'icon' => 'bi-laptop', 'slug' => 'elektronik'],
        ['name' => 'Fashion', 'icon' => 'bi-sunglasses', 'slug' => 'fashion'],
        ['name' => 'Kesehatan', 'icon' => 'bi-capsule', 'slug' => 'kesehatan'],
        ['name' => 'Olahraga', 'icon' => 'bi-dribbble', 'slug' => 'olahraga'],
        ['name' => 'Buku', 'icon' => 'bi-book', 'slug' => 'buku'],
    ];

    // Data Dummy Produk
    $products = [
        [
            'name' => 'Smartphone Flagship 5G',
            'price' => 8500000,
            'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=500&auto=format&fit=crop&q=60',
            'discount' => '10%',
            'rating' => 5
        ],
        [
            'name' => 'Sepatu Running Ultra',
            'price' => 1250000,
            'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&auto=format&fit=crop&q=60',
            'discount' => null,
            'rating' => 4
        ],
        [
            'name' => 'Jam Tangan Minimalis',
            'price' => 650000,
            'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500&auto=format&fit=crop&q=60',
            'discount' => '15%',
            'rating' => 4
        ],
        [
            'name' => 'Jaket Bomber Waterproof',
            'price' => 350000,
            'image' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=500&auto=format&fit=crop&q=60',
            'discount' => null,
            'rating' => 5
        ],
    ];
@endphp

<div class="container">

    <div class="row mb-5">
        <div class="col-12">
            <div class="p-5 text-white bg-dark rounded-3 shadow-sm d-flex align-items-center" style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1472851294608-062f824d29cc?w=1200&auto=format&fit=crop&q=80') no-repeat center center; background-size: cover; min-height: 350px;">
                <div class="container-fluid py-5">
                    <span class="badge bg-success mb-2 px-3 py-2 text-uppercase fw-bold">Diskon Spesial Minggu Ini</span>
                    <h1 class="display-5 fw-bold">Belanja Puas, Harga Pas!</h1>
                    <p class="col-md-8 fs-5 text-gray-300">Temukan berbagai macam produk kualitas premium dengan penawaran harga terbaik. Dapatkan gratis ongkir ke seluruh Indonesia.</p>
                    <a href="#produk-terbaru" class="btn btn-success btn-lg px-4 fw-bold">Mulai Belanja <i class="bi bi-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-5">
        <h4 class="fw-bold mb-4"><i class="bi bi-grid-fill text-success me-2"></i>Jelajahi Kategori</h4>
        <div class="row g-3 justify-content-center">
            @forelse($categories as $category)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="#" class="text-decoration-none">
                        <div class="card h-100 text-center border-0 shadow-sm py-3 bg-light hover-shadow" style="transition: transform 0.2s;">
                            <div class="card-body">
                                <i class="bi {{ $category['icon'] }} fs-2 text-success mb-2"></i>
                                <h6 class="card-title text-dark mb-0 fw-semibold">{{ $category['name'] }}</h6>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">Kategori tidak tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div id="produk-terbaru" class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0"><i class="bi bi-bag-check-fill text-success me-2"></i>Produk Terbaru</h4>
            <a href="#" class="btn btn-outline-success btn-sm fw-bold">Lihat Semua <i class="bi bi-chevron-right"></i></a>
        </div>

        <div class="row g-4">
            @forelse($products as $product)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm position-relative product-card" style="transition: transform 0.2s;">

                        @if($product['discount'])
                            <span class="position-absolute top-0 start-0 badge bg-danger m-3 px-2 py-2 fw-bold z-1">
                                POTONGAN {{ $product['discount'] }}
                            </span>
                        @endif

                        <img src="{{ $product['image'] }}" class="card-img-top object-fit-cover" alt="{{ $product['name'] }}" style="height: 220px;">

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-dark fs-6 fw-semibold text-truncate mb-1" title="{{ $product['name'] }}">
                                {{ $product['name'] }}
                            </h5>

                            <div class="text-warning mb-2 small">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= $product['rating'] ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                                <span class="text-muted ms-1">({{ $product['rating'] }}.0)</span>
                            </div>

                            <div class="mt-auto">
                                <p class="text-success fw-bold fs-5 mb-3">
                                    Rp {{ number_format($product['price'], 0, ',', '.') }}
                                </p>

                                <div class="d-grid gap-2">
                                    <button type="button" class="btn btn-success fw-semibold">
                                        <i class="bi bi-cart-plus me-2"></i>+ Keranjang
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-boxes fs-1 text-muted mb-3 d-block"></i>
                    <p class="text-muted">Maaf, belum ada produk yang tersedia saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>

</div>

<style>
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
</style>
@endsection
