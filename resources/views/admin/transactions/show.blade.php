@extends('layouts.app')

@section('content')
<style>
    /* Container & Header */
    /* .transaction-detail-container {
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        padding: 2rem;
        border-radius: 16px;
        box-shadow: 0 8px 16px rgba(37, 99, 235, 0.05);
        margin-top: 1rem;
    } */

    h1 {
        color: #1e40af;
        font-weight: 600;
        margin-bottom: 1.5rem;
    }

    /* Card Styling */
    .card {
        border: 1px solid #dbeafe;
        border-radius: 12px;
        box-shadow: none;
    }

    .card-body h5 {
        color: #1e40af;
        font-weight: 600;
    }

    /* Badge */
    .badge-paid {
        background-color: #22c55e; /* green-500 */
        color: white;
        font-weight: 600;
        font-size: 0.9rem;
        padding: 0.35em 0.65em;
        border-radius: 0.5rem;
    }

    .badge-pending {
        background-color: #fbbf24; /* yellow-400 */
        color: #1e3a8a;
        font-weight: 600;
        font-size: 0.9rem;
        padding: 0.35em 0.65em;
        border-radius: 0.5rem;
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

    .table tfoot tr.table-primary th {
        background-color: #bfdbfe !important; /* lighter blue */
        color: #1e40af;
        font-weight: 700;
    }

    .text-success {
        color: #22c55e !important;
        font-weight: 600;
    }

    /* Buttons */
    .btn-secondary {
        background-color: #64748b;
        border: none;
        color: white;
        border-radius: 6px;
        padding: 0.375rem 0.75rem;
        font-weight: 500;
        transition: background-color 0.3s ease;
        margin-right: 0.5rem;
    }

    .btn-secondary:hover {
        background-color: #475569;
    }

    .btn-success {
        background-color: #22c55e;
        border: none;
        color: white;
        border-radius: 6px;
        padding: 0.375rem 0.75rem;
        font-weight: 500;
        transition: background-color 0.3s ease;
    }

    .btn-success:hover {
        background-color: #15803d;
    }

    @media (max-width: 768px) {
        .btn-secondary, .btn-success {
            width: 100%;
            margin-bottom: 0.5rem;
        }
    }
</style>

<div class="container">
    <h1>Detail Transaksi</h1>

    <div class="transaction-detail-container">
        <div class="card mb-4">
            <div class="card-body">
                <h5>Pelanggan: {{ $order->user->name }}</h5>
                <p><strong>Email:</strong> {{ $order->user->email }}</p>
                <p><strong>Status: </strong>
                    @if($order->status == 'paid')
                        <span class="badge-paid">Paid</span>
                    @else
                        <span class="badge-pending">{{ ucfirst($order->status) }}</span>
                    @endif
                </p>
                <p><strong>Metode Pembayaran:</strong> {{ ucfirst($order->payment_method ?? '-') }}</p>
                <p><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>

                @if($order->address)
                    <hr>
                    <h5>Alamat Pengiriman</h5>
                    <p><strong>{{ $order->address->recipient_name }}</strong> ({{ $order->address->phone }})</p>
                    <p>{{ $order->address->address }}</p>
                    <p>{{ $order->address->city }}, {{ $order->address->province }} - {{ $order->address->postal_code }}</p>
                @endif
            </div>
        </div>

        <h4 class="mb-3" style="color: #1e40af;">Daftar Produk</h4>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->qty * $item->price, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Subtotal Produk</th>
                        <th>Rp {{ number_format($subtotal, 0, ',', '.') }}</th>
                    </tr>
                    <tr>
                        <th colspan="3" class="text-end">Pajak (10%)</th>
                        <th>Rp {{ number_format($pajak, 0, ',', '.') }}</th>
                    </tr>
                    <tr>
                        <th colspan="3" class="text-end">Total Awal</th>
                        <th>Rp {{ number_format($totalAwal, 0, ',', '.') }}</th>
                    </tr>
                    @if($order->discount > 0)
                    <tr class="text-success">
                        <th colspan="3" class="text-end">Diskon</th>
                        <th>- Rp {{ number_format($order->discount, 0, ',', '.') }}</th>
                    </tr>
                    @endif
                    <tr class="table-primary">
                        <th colspan="3" class="text-end">Total Akhir (Dibayar)</th>
                        <th>Rp {{ number_format($order->total, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mb-3 mt-4">
            <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Kembali</a>
            <a href="{{ route('transactions.pdf', $order->id) }}" class="btn btn-success">Cetak Struk PDF</a>
        </div>
    </div>
</div>
@endsection
