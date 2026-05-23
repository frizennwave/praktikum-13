@extends('layouts.app')

@section('title', 'Profil Saya - LaravelShop')

@section('content')
@php
    $user = [
        'name' => 'Budi Setiawan',
        'username' => 'budisetiawan99',
        'email' => 'budi.setiawan@email.com',
        'phone' => '081234567890',
        'avatar' => 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=500&auto=format&fit=crop&q=60',
        'join_date' => '12 Maret 2025',
        'address' => 'Jl. Merdeka No. 45, Kecamatan Gambir, Jakarta Pusat, DKI Jakarta, 10110',
        'total_orders' => 12,
        'wishlist_count' => 5
    ];

    $transactions = [
        [
            'invoice' => 'INV/20260521/XIX/001',
            'date' => '21 Mei 2026',
            'total' => 1250000,
            'status' => 'Selesai',
            'status_color' => 'success'
        ],
        [
            'invoice' => 'INV/20260515/XIX/042',
            'date' => '15 Mei 2026',
            'total' => 350000,
            'status' => 'Dikirim',
            'status_color' => 'info'
        ],
        [
            'invoice' => 'INV/20260510/XIX/012',
            'date' => '10 Mei 2026',
            'total' => 650000,
            'status' => 'Dibatalkan',
            'status_color' => 'danger'
        ]
    ];
@endphp

<div class="container mt-2" style="max-width: 800px;">

    <div class="card border-0 shadow-sm p-4 mb-4">
        <div class="d-flex align-items-center flex-column flex-sm-row text-center text-sm-start">
            <div class="position-relative mb-3 mb-sm-0 me-sm-4">
                <img src="{{ $user['avatar'] }}" class="rounded-circle border border-3 border-success p-1 object-fit-cover" alt="Avatar" style="width: 110px; height: 110px;">
                <button class="btn btn-sm btn-success position-absolute bottom-0 end-0 rounded-circle p-1 shadow" title="Ubah Foto" style="width: 30px; height: 30px;">
                    <i class="bi bi-camera-fill small"></i>
                </button>
            </div>

            <div class="flex-grow-1 mb-3 mb-sm-0">
                <h4 class="fw-bold text-dark mb-1">{{ $user['name'] }}</h4>
                <p class="text-secondary mb-2">@_{{ $user['username'] }}</p>
                <button class="btn btn-outline-dark btn-sm px-3 fw-semibold rounded-pill">
                    <i class="bi bi-pencil-square me-1"></i> Edit Profil
                </button>
            </div>

            <div class="d-flex gap-4 text-center border-start ps-4 d-none d-sm-flex">
                <div>
                    <h5 class="fw-bold mb-0 text-success">{{ $user['total_orders'] }}</h5>
                    <span class="text-muted small">Pesanan</span>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-danger">{{ $user['wishlist_count'] }}</h5>
                    <span class="text-muted small">Wishlist</span>
                </div>
            </div>
        </div>

        <hr class="my-3 opacity-25">

        <div class="row text-muted small g-2">
            <div class="col-sm-6"><i class="bi bi-envelope me-2"></i>{{ $user['email'] }}</div>
            <div class="col-sm-6"><i class="bi bi-calendar3 me-2"></i>Bergabung sejak {{ $user['join_date'] }}</div>
        </div>
    </div>

    <div class="card border-0 shadow-sm p-4">

        <ul class="nav nav-tabs card-header-tabs mb-4 justify-content-center justify-content-sm-start" id="tiktokTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-bold text-success border-0 px-4" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button" role="tab">
                    <i class="bi bi-grid-3x3-gap me-2"></i>Riwayat Belanja
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold text-secondary border-0 px-4" id="address-tab" data-bs-toggle="tab" data-bs-target="#address" type="button" role="tab">
                    <i class="bi bi-geo-alt me-2"></i>Alamat Pengiriman
                </button>
            </li>
        </ul>

        <div class="tab-content pt-2" id="tiktokTabContent">

            <div class="tab-pane fade show active" id="history" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No. Invoice</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $trx)
                                <tr>
                                    <td><span class="fw-semibold text-success">{{ $trx['invoice'] }}</span></td>
                                    <td class="text-muted small">{{ $trx['date'] }}</td>
                                    <td class="fw-bold">Rp {{ number_format($trx['total'], 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $trx['status_color'] }} px-2 py-1">
                                            {{ $trx['status'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-light btn-sm text-success fw-semibold border">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="bi bi-bag-x fs-2 d-block mb-2"></i> Belum ada riwayat transaksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="address" role="tabpanel">
                <div class="card bg-light border-0 p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="badge bg-success mb-2">Alamat Utama</span>
                            <h6 class="fw-bold mb-1">{{ $user['name'] }} <span class="text-muted fw-normal">({{ $user['phone'] }})</span></h6>
                            <p class="mb-0 text-secondary small">{{ $user['address'] }}</p>
                        </div>
                        <button class="btn btn-sm btn-outline-secondary rounded-circle" title="Edit Alamat">
                            <i class="bi bi-pencil"></i>
                        </button>
                    </div>
                </div>
                <div class="d-grid d-sm-flex justify-content-sm-end">
                    <button class="btn btn-success btn-sm fw-semibold px-3">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Alamat Baru
                    </button>
                </div>
            </div>

        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tabButtons = document.querySelectorAll('#tiktokTab button');
        tabButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                tabButtons.forEach(btn => {
                    btn.classList.remove('text-success');
                    btn.classList.add('text-secondary');
                });
                this.classList.remove('text-secondary');
                this.classList.add('text-success');
            });
        });
    });
</script>

<style>
    /* Styling agar tab navigasi mirip menu profil medsos */
    #tiktokTab .nav-link {
        background: none;
        border-bottom: 2px solid transparent !important;
    }
    #tiktokTab .nav-link.active {
        border-bottom: 2px solid #198754 !important; /* Warna hijau Bootstrap */
    }
</style>
@endsection
