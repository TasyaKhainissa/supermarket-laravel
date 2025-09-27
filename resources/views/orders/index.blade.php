@extends('layouts.app')

@section('content')
<style>
    /* Styling tabel konsisten dengan keranjang */
    .table th, .table td {
        vertical-align: middle;
        border-color: #dbeafe;
    }

    .table thead {
        background-color: #e0e7ff;
        color: #1e3a8a;
    }

    /* Badge status padding dan font lebih rapi */
    .badge {
        padding: 0.4em 0.9em;
        font-size: 0.9rem;
        font-weight: 600;
        border-radius: 6px;
    }

    /* Tombol detail */
    .btn-outline-primary {
        font-weight: 600;
        border-radius: 8px;
        padding: 0.4rem 1.2rem;
        font-size: 0.9rem;
    }


    /* Responsive */
    @media (max-width: 576px) {
        .table-responsive {
            font-size: 0.9rem;
        }
    }

    .page-title {
        margin-top: 1rem;
        margin-bottom: 1.5rem;
        color: #1e3a8a;
    }

    body {
        padding-top: 70px;
    }

</style>

<div class="container mt-2">
    <h2 class="page-title fw-bold">Riwayat Pesanan Saya</h2>

    @if($orders->count())
        <div class="table-responsive shadow-sm rounded-3 bg-white border">
            <table class="table table-hover table-bordered mb-0 align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr class="text-center">
                        <td class="text-center">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge
                                @if($order->status == 'pending') bg-warning text-dark
                                @elseif($order->status == 'proses') bg-primary
                                @elseif($order->status == 'selesai') bg-success
                                @elseif($order->status == 'dibatalkan') bg-danger
                                @else bg-secondary
                                @endif
                            ">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                        <td>
                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye me-1"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center my-5 py-5">
            <h4 class="text-muted mb-3">Belum ada pesanan</h4>
            <a href="{{ route('catalog.index') }}" class="btn btn-primary btn-lg rounded-pill px-4">
                <i class="bi bi-shop me-2"></i> Belanja Sekarang
            </a>
        </div>
    @endif
</div>
@endsection
