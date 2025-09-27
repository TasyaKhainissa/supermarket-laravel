@extends('layouts.app')

@section('content')
<style>
    .table th, .table td {
        vertical-align: middle;
        border-color: #dbeafe;
    }

    .table thead {
        background-color: #e0e7ff;
        color: #1e3a8a;
    }

    .table tfoot {
        background-color: #f3f4f6;
    }

    .badge {
        font-size: 0.9rem;
        padding: 0.5em 0.8em;
        border-radius: 6px;
    }

    .list-group-item {
        border-color: #dbeafe;
    }

    .card {
        border: 1px solid #dbeafe;
        border-radius: 8px;
    }

    .card-header {
        font-weight: 600;
    }

    .btn-outline-primary,
    .btn-outline-danger,
    .btn-secondary {
        border-radius: 8px;
        font-weight: 600;
        padding: 0.5rem 1.2rem;
    }

    .btn i {
        margin-right: 4px;
    }

    .text-muted {
        font-size: 1.05rem;
    }
</style>

<div class="container py-5">
    <h2 class="mb-4 text-primary fw-bold">🧾 Detail Pesanan</h2>

    {{-- Ringkasan Total --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="list-group shadow-sm rounded-3">
                <div class="list-group-item d-flex justify-content-between">
                    <span><strong>Subtotal</strong></span>
                    <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="list-group-item d-flex justify-content-between">
                    <span><strong>Pajak (10%)</strong></span>
                    <span>Rp {{ number_format($pajak, 0, ',', '.') }}</span>
                </div>

                @if(!empty($order->discount) && $order->discount > 0)
                    <div class="list-group-item d-flex justify-content-between">
                        <span><strong>Total Awal</strong></span>
                        <span>Rp {{ number_format($totalAwal, 0, ',', '.') }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between text-success">
                        <span><strong>Diskon</strong></span>
                        <span>- Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                    </div>
                @endif

                <div class="list-group-item d-flex justify-content-between bg-light fw-bold text-primary">
                    <span>Total Akhir</span>
                    <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Informasi Umum --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <ul class="list-group shadow-sm rounded-3">
                <li class="list-group-item">
                    <strong>Status:</strong> 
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
                </li>
                <li class="list-group-item">
                    <strong>Tanggal:</strong> {{ $order->created_at->format('d-m-Y H:i') }}
                </li>
                <li class="list-group-item">
                    <strong>Metode Pembayaran:</strong> 
                    @php
                        $methods = [
                            'cash' => 'Cash (Tunai di Kasir)',
                            'qris' => 'QRIS',
                            'bca' => 'Transfer Bank BCA',
                            'bri' => 'Transfer Bank BRI',
                            'bni' => 'Transfer Bank BNI',
                            'mandiri' => 'Transfer Bank Mandiri',
                        ];
                    @endphp
                    {{ $methods[$order->payment_method] ?? ucfirst($order->payment_method) }}
                </li>
            </ul>
        </div>
    </div>

    {{-- 🚚 Alamat Pengiriman --}}
    @if($order->address)
        <div class="card mb-5 shadow-sm">
            <div class="card-header bg-light text-primary fw-semibold" style="background-color: #e0e7ff !important; border-bottom: 1px solid #dbeafe;">
                <strong>Alamat Pengiriman</strong>
            </div>

            <div class="card-body">
                <p class="mb-1"><strong>{{ $order->address->recipient_name }}</strong> ({{ $order->address->phone }})</p>
                <p class="mb-1">{{ $order->address->address }}</p>
                <p class="mb-1">{{ $order->address->city }}, {{ $order->address->province }} - {{ $order->address->postal_code }}</p>
            </div>
        </div>
    @endif

    {{-- Daftar Produk --}}
    <h5 class="fw-bold text-primary mb-3">🛒 Detail Produk</h5>
    <div class="table-responsive mb-4">
        <table class="table table-bordered align-middle shadow-sm bg-white">
            <thead class="text-center">
                <tr>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td class="text-center">{{ $item->qty }}</td>
                        <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <th colspan="3" class="text-end">Subtotal</th>
                    <th class="text-end">Rp {{ number_format($subtotal, 0, ',', '.') }}</th>
                </tr>
                <tr>
                    <th colspan="3" class="text-end">Pajak (10%)</th>
                    <th class="text-end">Rp {{ number_format($pajak, 0, ',', '.') }}</th>
                </tr>
                @if(!empty($order->discount) && $order->discount > 0)
                    <tr>
                        <th colspan="3" class="text-end text-success">Diskon</th>
                        <th class="text-end text-success">- Rp {{ number_format($order->discount, 0, ',', '.') }}</th>
                    </tr>
                @endif
                <tr class="fw-bold text-primary">
                    <th colspan="3" class="text-end">Total Akhir</th>
                    <th class="text-end">Rp {{ number_format($order->total, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>

    {{--  Aksi --}}
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('orders.print', $order->id) }}" class="btn btn-outline-primary">
            <i class="bi bi-printer"></i> Cetak Struk
        </a>
        <a href="{{ route('orders.download', $order->id) }}" class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf"></i> Download PDF
        </a>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary ms-auto">
            <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
        </a>
    </div>
</div>
@endsection
