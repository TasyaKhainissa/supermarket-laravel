@extends('layouts.app')

@section('content')
<style>

    .transactions-header {
        font-size: 1.5rem;
        font-weight: 600;
        color: #1e40af;
        margin-bottom: 1.5rem;
    }

    /* Table Styling */
    .table thead {
        background-color: #e0e7ff;
    }

    .table th {
        font-weight: 600;
        color: #1e3a8a;
        border-color: #dbeafe;
        vertical-align: middle;
    }

    .table td {
        vertical-align: middle;
        border-color: #dbeafe;
    }

    /* Badge Styling */
    .badge-paid {
        background-color: #22c55e; /* green-500 */
        color: white;
        font-weight: 600;
    }

    .badge-pending {
        background-color: #fbbf24; /* yellow-400 */
        color: #1e3a8a;
        font-weight: 600;
    }

    /* Button Styling */
    .btn-info {
        background-color: #3b82f6;
        border: none;
        font-weight: 500;
        border-radius: 6px;
        padding: 0.375rem 0.75rem;
        transition: background-color 0.3s ease;
    }

    .btn-info:hover {
        background-color: #1e40af;
    }

    /* Alert */
    .alert-success {
        background-color: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
        border-radius: 6px;
        margin-bottom: 1.5rem;
    }

    @media (max-width: 768px) {
        .btn-info {
            margin-top: 5px;
            width: 100%;
        }
    }
</style>

<div class="container mt-4">
    <div class="transactions-container">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="transactions-header">Daftar Transaksi</h1>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Pelanggan</th>
                        <th>Total Dibayar</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th style="width: 110px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td>
                                @if($order->status == 'paid')
                                    <span class="badge badge-paid">Paid</span>
                                @else
                                    <span class="badge badge-pending">Pending</span>
                                @endif
                            </td>
                            <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td class="text-center">
                                <a href="{{ route('transactions.show', $order->id) }}" class="btn btn-info btn-sm">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada transaksi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
