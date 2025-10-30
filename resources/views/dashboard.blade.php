@extends('layout.app')

@section('content')
@php
use App\Models\Makanan;
use App\Models\Kategori;
use App\Models\Supplier;

$totalMakanan = Makanan::count();
$totalKategori = Kategori::count();
$totalSupplier = Supplier::count();

$chartLabels = Kategori::pluck('nama')->toArray();
$chartData = Kategori::withCount('makanans')->pluck('makanans_count')->toArray();
@endphp

<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold mb-2 text-primary">🍽️ Toko Makanan</h1>
        <p class="lead text-muted">Aplikasi manajemen makanan, kategori, dan supplier.</p>
    </div>

    <!-- Statistik Cards Grid -->
    <div class="row g-4 mb-5 justify-content-center">
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-lg border-0 rounded-4 text-center py-4" style="background: linear-gradient(135deg, #0d6efd, #66b0ff); color: white;">
                <i class="bi bi-basket2-fill mb-2" style="font-size: 2.5rem;"></i>
                <h5 class="fw-bold">Total Makanan</h5>
                <h2 class="fw-bolder">{{ $totalMakanan }}</h2>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card shadow-lg border-0 rounded-4 text-center py-4" style="background: linear-gradient(135deg, #198754, #57d386); color: white;">
                <i class="bi bi-tags-fill mb-2" style="font-size: 2.5rem;"></i>
                <h5 class="fw-bold">Total Kategori</h5>
                <h2 class="fw-bolder">{{ $totalKategori }}</h2>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card shadow-lg border-0 rounded-4 text-center py-4" style="background: linear-gradient(135deg, #ffc107, #ffe066); color: white;">
                <i class="bi bi-truck mb-2" style="font-size: 2.5rem;"></i>
                <h5 class="fw-bold">Total Supplier</h5>
                <h2 class="fw-bolder">{{ $totalSupplier }}</h2>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card shadow-lg border-0 rounded-4 text-center py-4" style="background: linear-gradient(135deg, #dc3545, #ff6b6b); color: white;">
                <i class="bi bi-star-fill mb-2" style="font-size: 2.5rem;"></i>
                <h5 class="fw-bold">Kategori Terbanyak</h5>
                @php
                    $maxKategori = Kategori::withCount('makanans')->orderBy('makanans_count', 'desc')->first();
                @endphp
                <h4 class="fw-bolder">{{ $maxKategori->nama ?? '-' }} ({{ $maxKategori->makanans_count ?? 0 }})</h4>
            </div>
        </div>
    </div>

    <!-- Chart + Navigasi -->
    <div class="row mb-5">
        <div class="col-lg-8 mb-4 mb-lg-0">
            <div class="card shadow-lg border-0 rounded-4 p-4">
                <h5 class="fw-bold mb-3">Grafik Jumlah Makanan per Kategori</h5>
                <canvas id="makananChart" height="150"></canvas>
            </div>
        </div>

        <div class="col-lg-4 d-flex flex-column gap-3">
            <a href="{{ route('makanan.index') }}" class="btn btn-primary btn-lg shadow-sm px-5 py-3 rounded-4 hover-scale">
                <i class="bi bi-basket-fill me-2"></i> Kelola Makanan
            </a>
            <a href="{{ route('kategori.index') }}" class="btn btn-success btn-lg shadow-sm px-5 py-3 rounded-4 hover-scale">
                <i class="bi bi-tags-fill me-2"></i> Kelola Kategori
            </a>
            <a href="{{ route('supplier.index') }}" class="btn btn-warning btn-lg shadow-sm px-5 py-3 rounded-4 hover-scale">
                <i class="bi bi-truck me-2"></i> Kelola Supplier
            </a>
        </div>
    </div>

    <!-- Tentang Aplikasi -->
    <div class="card shadow-lg rounded-4 p-4 text-center">
        <h4 class="fw-bold text-secondary mb-3">Tentang Aplikasi</h4>
        <p class="text-muted">
            Selamat Datang Di <strong>MAKLIN</strong>.
        </p>
    </div>

</div>
@endsection

@section('styles')
<style>
    /* Hover effect tombol */
    .hover-scale:hover {
        transform: scale(1.05);
        transition: 0.3s;
    }

    /* Card rounded & shadow smooth */
    .card {
        border-radius: 1rem;
    }

    /* Responsive chart container */
    @media (max-width: 992px) {
        .row > .col-lg-8, .row > .col-lg-4 {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }
</style>
@endsection

@section('scripts')
<script>
    const ctx = document.getElementById('makananChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Jumlah Makanan',
                data: {!! json_encode($chartData) !!},
                backgroundColor: '#0d6efd'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { mode: 'index', intersect: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endsection
