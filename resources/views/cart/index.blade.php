@extends('layouts.app')

@section('content')
<style>
    .table th,
    .table td {
        vertical-align: middle;
        border-color: #dbeafe;
    }

    .table thead {
        background-color: #e0e7ff;
        color: #1e3a8a;
    }

    .table-primary td {
        background-color: #dbeafe !important;
        color: #1e3a8a;
    }

    .alert-success,
    .alert-danger {
        border-radius: 8px;
        font-size: 0.95rem;
    }

    .btn-outline-danger {
        border-radius: 6px;
    }

    .btn-outline-secondary {
        border-radius: 6px;
    }

    .btn-success {
        border-radius: 8px;
        padding: 0.6rem 1.4rem;
        font-weight: 600;
    }

    .btn-outline-primary {
        font-weight: 600;
        border-radius: 8px;
        padding: 0.6rem 1.4rem;
    }

    /* Hilangkan spinner untuk input type=number di semua browser */
    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input[type=number] {
        -moz-appearance: textfield;
        /* Firefox */
        appearance: textfield;
    }

    /* Styling lainnya tetap */
    .qty-input {
        border-radius: 6px;
        text-align: center;
    }

    .text-muted {
        font-size: 1.1rem;
    }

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
    <h2 class="page-title fw-bold">Keranjang Belanja</h2>


    {{-- ✅ Alert Pesan --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if($cart && $cart->items->count())
    <div class="table-responsive shadow-sm rounded-3">
        <table class="table align-middle table-bordered bg-white">
            <thead class="text-center">
                <tr>
                    <th>Produk</th>
                    <th style="width: 160px;">Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($cart->items as $item)
                @php
                $subtotal = $item->qty * $item->price;
                $total += $subtotal;
                @endphp
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>
                        <div class="d-flex justify-content-center align-items-center">
                            {{-- - --}}
                            <form action="{{ route('cart.decrease', $item->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-secondary">−</button>
                            </form>

                            {{-- Qty input --}}
                            <input type="number" class="form-control form-control-sm text-center mx-2 qty-input"
                                value="{{ $item->qty }}" min="1" max="{{ $item->product->stock }}"
                                data-id="{{ $item->id }}" data-stock="{{ $item->product->stock }}" style="width: 60px;">


                            {{-- + --}}
                            <form action="{{ route('cart.increase', $item->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-secondary">+</button>
                            </form>
                        </div>
                    </td>
                    <td class="text-end">Rp {{ number_format($item->price,0,',','.') }}</td>
                    <td class="text-end">Rp {{ number_format($subtotal,0,',','.') }}</td>
                    <td class="text-center">
                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="form-delete"
                            data-nama="{{ $item->product->name }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>

                    </td>
                </tr>
                @endforeach

                @php
                $pajak = $total * 0.1;
                $grandTotal = $total + $pajak;
                @endphp

                <tr class="table-light">
                    <td colspan="3" class="text-end fw-bold">Total</td>
                    <td colspan="2" class="text-end fw-bold">Rp {{ number_format($total,0,',','.') }}</td>
                </tr>
                <tr class="table-light">
                    <td colspan="3" class="text-end fw-bold">Pajak (10%)</td>
                    <td colspan="2" class="text-end fw-bold">Rp {{ number_format($pajak,0,',','.') }}</td>
                </tr>
                <tr class="table-primary">
                    <td colspan="3" class="text-end fw-bold">Grand Total</td>
                    <td colspan="2" class="text-end fw-bold">Rp {{ number_format($grandTotal,0,',','.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Tombol Aksi --}}
    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('catalog.index') }}" class="btn btn-outline-primary">
            <i class="bi bi-arrow-left"></i> Kembali Belanja
        </a>
        <a href="{{ route('checkout.index') }}" class="btn btn-success">
            <i class="bi bi-credit-card"></i> Checkout
        </a>
    </div>

    @else
    <div class="text-center my-5 py-5">
        <h4 class="text-muted mb-3">Keranjang kamu kosong</h4>
        <a href="{{ route('catalog.index') }}" class="btn btn-primary btn-lg rounded-pill px-4">
            <i class="bi bi-shop"></i> Lihat Katalog
        </a>
    </div>
    @endif
</div>

{{-- Script update qty manual --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".qty-input").forEach(function(input) {
        input.addEventListener("change", function() {
            let qty = parseInt(this.value);
            let stock = parseInt(this.dataset.stock);
            if (qty < 1) {
                this.value = 1;
                qty = 1;
            }
            if (qty > stock) {
                Swal.fire({
                    icon: 'error',
                    title: 'Stok tidak cukup',
                    text: `Stok maksimal produk ini adalah ${stock}.`,
                    confirmButtonColor: '#2563eb'
                });
                this.value = stock;
                qty = stock;
            }

            let id = this.dataset.id;

            fetch(`/cart/update/${id}`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ qty: qty })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload(); // Reload biar update subtotal
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal update qty',
                        text: data.message,
                        confirmButtonColor: '#2563eb'
                    });
                    location.reload();
                }
            });
        });
    });

    // Script hapus dengan SweetAlert
    document.querySelectorAll(".form-delete").forEach(form => {
        form.addEventListener("submit", function (e) {
            e.preventDefault();
            const namaProduk = this.dataset.nama;

            Swal.fire({
                title: 'Hapus produk?',
                text: `Yakin ingin menghapus "${namaProduk}" dari keranjang?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                focusCancel: true,
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

});
</script>

@endsection