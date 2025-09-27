@extends('layouts.app')

@section('content')
<style>
    .dashboard-header {
        color: #1e40af;
        font-weight: 600;
    }

    .card-stat {
        border-radius: 1rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        padding: 1.2rem;
    }

    .card-stat h5 {
        font-size: 1rem;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }

    .card-stat h3 {
        font-size: 1.5rem;
        font-weight: 700;
    }

    .table thead {
        background-color: #e0e7ff;
    }

    .table th {
        font-weight: 600;
        color: #1e3a8a;
        vertical-align: middle;
        border-color: #dbeafe;
    }

    .table td {
        vertical-align: middle;
        border-color: #dbeafe;
    }

    .badge.bg-success, .badge.bg-warning, .badge.bg-danger {
        font-weight: 500;
        font-size: 0.85rem;
        border-radius: 0.5rem;
        padding: 0.35em 0.65em;
    }

    .btn-primary.btn-sm {
        background-color: #2563eb;
        border: none;
        border-radius: 6px;
        font-weight: 500;
    }

    .btn-primary.btn-sm:hover {
        background-color: #1e40af;
    }

    h4 {
        color: #1e3a8a;
        font-weight: 600;
        margin-bottom: 1rem;
    }
</style>

<div class="container mt-4">
    <h2 class="dashboard-header">Dashboard Admin</h2>

    <div class="row mt-4 gy-3">
        <div class="col-md-3">
            <div class="card-stat bg-success text-white">
                <h5>Total Pendapatan</h5>
                <h3>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card-stat bg-primary text-white">
                <h5>Kategori</h5>
                <h3>{{ $totalKategori }}</h3>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card-stat bg-warning text-dark">
                <h5>Supplier</h5>
                <h3>{{ $totalSupplier }}</h3>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card-stat bg-info text-white">
                <h5>Produk</h5>
                <h3>{{ $totalProduk }}</h3>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card-stat bg-secondary text-white">
                <h5>Stok</h5>
                <h3>{{ $totalStock }}</h3>
            </div>
        </div>
    </div>

    {{-- Grafik Penjualan Bulanan --}}
    <div class="mt-5">
        <h4>Grafik Penjualan Bulanan</h4>
        <canvas id="penjualanChart" height="100"></canvas>
    </div>

    {{-- Pesanan Terbaru --}}
    <div class="mt-5">
        <h4>Pesanan Terbaru</h4>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesananTerbaru as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-{{ $order->status == 'paid' ? 'success' : 'warning' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Produk Stok Menipis --}}
    <div class="mt-5">
        <h4>Produk Stok Menipis</h4>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stokMenipis as $produk)
                        <tr>
                            <td>{{ $produk->name }}</td>
                            <td><span class="badge bg-danger">{{ $produk->stock }}</span></td>
                            <td>
                                <a href="{{ route('products.edit', $produk->id) }}" class="btn btn-primary btn-sm">Refill</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Semua stok aman</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('penjualanChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Pendapatan',
                data: @json($data),
                borderColor: 'rgba(37, 99, 235, 1)',
                backgroundColor: 'rgba(37, 99, 235, 0.2)',
                tension: 0.3,
                fill: true,
                borderWidth: 2,
                pointBackgroundColor: 'rgba(37, 99, 235, 1)'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
