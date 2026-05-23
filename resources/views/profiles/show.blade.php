@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    .gradient-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
    }
    .gradient-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }
    .hover-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hover-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.08)!important;
    }
</style>

<div class="mb-4">
    <a href="{{ route('products.index') }}" class="btn btn-light border-0 shadow-sm rounded-3 px-3 py-2 text-muted hover-lift">
        <i class="bi bi-arrow-left me-2"></i> Kembali ke Katalog
    </a>
</div>

<div class="container py-2">
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                <div class="card-body p-4 text-center">
                    <div class="mb-3 position-relative d-inline-block">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($profile->user->username ?? 'User') }}&background=4f46e5&color=fff&size=128&bold=true"
                             class="rounded-circle border border-4 border-white shadow-sm" alt="Avatar">
                    </div>
                    <h5 class="fw-bold text-dark mb-1">{{ $profile->user->username ?? 'Nama Tidak Tersedia' }}</h5>
                    <p class="text-muted small mb-4">
                        {{ $profile->user->email ?? '' }}
                    </p>

                    <div class="border-top pt-3 text-start">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-light p-2 rounded-3 me-3 text-primary">
                                <i class="bi bi-telephone fw-bold"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">No. HP</small>
                                <span class="text-dark">{{ $profile->phone ?? '-' }}</span>
                            </div>
                        </div>

                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-light p-2 rounded-3 me-3 text-primary">
                                <i class="bi bi-calendar-event"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Tanggal Lahir</small>
                                <span class="text-dark">{{ $profile->birthdate ? \Carbon\Carbon::parse($profile->birthdate)->format('d M Y') : '-' }}</span>
                            </div>
                        </div>

                        <div class="d-flex align-items-start">
                            <div class="bg-light p-2 rounded-3 me-3 text-primary">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Alamat Pengiriman</small>
                                <span class="text-dark small">{!! nl2br(e($profile->address ?? '-')) !!}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="row mb-4">
                <div class="col-sm-6 mb-3 mb-sm-0">
                    <div class="card gradient-primary text-white border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase fw-semibold mb-2 opacity-75 small tracking-wider">Total Transaksi</h6>
                                <h2 class="fw-bold mb-0">{{ $stats['total_orders'] ?? 0 }}</h2>
                            </div>
                            <div class="p-3 rounded-4 fs-3">
                                <i class="bi bi-bag-check-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="card gradient-success text-white border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase fw-semibold mb-2 opacity-75 small tracking-wider">Total Pengeluaran</h6>
                                <h2 class="fw-bold mb-0">Rp {{ number_format($stats['total_spent'] ?? 0, 0, ',', '.') }}</h2>
                            </div>
                            <div class="p-3 rounded-4 fs-3">
                                <i class="bi bi-wallet2"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-white py-3 border-0 d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 text-dark">
                        <i class="bi bi-clock-history me-2 text-primary"></i>Pesanan Terbaru
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-muted small uppercase">
                                <tr>
                                    <th class="ps-4 py-3">ID Order</th>
                                    <th class="py-3">Tanggal</th>
                                    <th class="py-3">Total Belanja</th>
                                    <th class="py-3">Status Pembayaran</th>
                                    <th class="text-center py-3 pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($recentOrders) && (is_array($recentOrders) || is_iterable($recentOrders)))
                                    @forelse($recentOrders as $order)
                                        <tr>
                                            <td class="ps-4 fw-bold text-primary">#{{ $order->id }}</td>
                                            <td class="text-muted small">{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, H:i') }}</td>
                                            <td class="text-dark">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                            <td>
                                                @if($order->status === 'paid')
                                                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill small fw-semibold">
                                                        <i class="bi bi-check-circle-fill me-1"></i>PAID
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill small fw-semibold">
                                                        <i class="bi bi-exclamation-circle-fill me-1"></i>PENDING
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-center pe-4">
                                                <a href="#" class="btn btn-sm btn-light border rounded-pill px-3 fw-medium hover-card">
                                                    <i class="bi bi-arrow-right"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                <i class="bi bi-inbox fs-2 d-block mb-2 text-opacity-50"></i>
                                                Belum ada riwayat transaksi.
                                            </td>
                                        </tr>
                                    @endforelse
                                @else
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="bi bi-inbox fs-2 d-block mb-2 text-opacity-50"></i>
                                            Belum ada riwayat transaksi.
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="mb-0 text-dark">
                        <i class="bi bi-box-seam me-2 text-success"></i>Daftar Produk yang Dibeli
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @php $hasItems = false; @endphp

                        @if(isset($recentOrders) && (is_array($recentOrders) || is_iterable($recentOrders)))
                            @foreach($recentOrders as $order)
                                @if(isset($order->order_items) && (is_array($order->order_items) || is_iterable($order->order_items)))
                                    @foreach($order->order_items as $item)
                                        @php $hasItems = true; @endphp
                                        <div class="list-group-item d-flex justify-content-between align-items-center p-3 px-4 hover-card">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-light p-2.5 rounded-3 me-3 text-secondary">
                                                    <i class="bi bi-cart3 fs-5"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 fw-bold text-dark">{{ $item->product->name ?? 'Produk Terhapus' }}</h6>
                                                    <span class="text-muted small">
                                                        {{ $item->quantity }} unit <i class="bi bi-x small text-muted mx-0.5"></i>
                                                        <span class="text-success fw-medium">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                                    </span>
                                                </div>
                                            </div>
                                            <span class="badge bg-light text-secondary border rounded-pill px-3 py-2 fw-semibold">
                                                Order #{{ $order->id }}
                                            </span>
                                        </div>
                                    @endforeach
                                @endif
                            @endforeach
                        @endif

                        @if(!$hasItems)
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-cart-x fs-2 d-block mb-2 text-opacity-50"></i>
                                Tidak ada rincian produk yang dibeli.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
