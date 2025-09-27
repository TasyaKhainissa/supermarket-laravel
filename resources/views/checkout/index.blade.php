@extends('layouts.app')
    <style>
        .custom-card-header {
            background-color: #dbeafe !important;
            color: #1e3a8a !important;
            font-weight: 600;
        }
    </style>
@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            {{-- Judul --}}
            <div class="text-center mb-4">
                <h2 class="fw-bold text-primary">Checkout</h2>
                <p class="text-muted">Silakan periksa pesanan Anda sebelum melanjutkan pembayaran.</p>
            </div>

            {{-- Flash Message --}}
            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Ringkasan Pesanan --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header custom-card-header">
                    Ringkasan Pesanan
                </div>

                <div class="card-body p-4">
                    <table class="table align-middle" id="order-summary">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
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
                                    <td class="text-center">{{ $item->qty }}</td>
                                    <td class="text-end">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach

                            @php 
                                $pajak = $total * 0.1; 
                                $diskon = session('checkout_discount', 0);
                                $grandTotal = max(0, $total + $pajak - $diskon);
                            @endphp

                            <tr>
                                <td colspan="2" class="text-end fw-semibold">Total</td>
                                <td class="text-end">Rp {{ number_format($total, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="2" class="text-end fw-semibold">Pajak (10%)</td>
                                <td class="text-end">Rp {{ number_format($pajak, 0, ',', '.') }}</td>
                            </tr>
                            <tr id="discount-row" style="{{ $diskon > 0 ? '' : 'display:none;' }}">
                                <td colspan="2" class="text-end fw-semibold">Diskon Kupon</td>
                                <td class="text-end text-success" id="discount-amount">
                                    - Rp {{ number_format($diskon, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr class="table-light">
                                <td colspan="2" class="text-end fw-bold fs-5">Grand Total</td>
                                <td class="text-end fw-bold fs-5" id="grand-total">
                                    Rp {{ number_format($grandTotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Form Checkout --}}
            <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form" class="card shadow-sm">
                @csrf
                <div class="card-body p-4">

                    {{-- Kode Kupon --}}
                    <div class="mb-4">
                        <label for="coupon_code" class="form-label fw-semibold">Kode Kupon</label>
                        <div class="input-group">
                            <input type="text" name="coupon_code" id="coupon_code" class="form-control"
                                placeholder="Masukkan kode kupon (opsional)" value="{{ old('coupon_code') }}">
                            <button type="button" class="btn btn-outline-primary" id="applyCouponBtn">Gunakan</button>
                        </div>
                        <small id="coupon-message" class="d-none mt-2"></small>
                    </div>

                    {{-- Alamat --}}
                    <div class="mb-4">
                        <label for="address_id" class="form-label fw-semibold">Alamat Pengiriman</label>
                        <select name="address_id" id="address_id" class="form-select" required>
                            <option value="">-- Pilih Alamat --</option>
                            @foreach($addresses as $address)
                                <option value="{{ $address->id }}" {{ $address->is_default ? 'selected' : '' }}>
                                    {{ $address->recipient_name }} - {{ $address->address }}, {{ $address->city }}
                                </option>
                            @endforeach
                        </select>
                        <div class="mt-2">
                            <a href="{{ route('addresses.index') }}" class="btn btn-sm btn-outline-primary">
                                + Tambah Alamat Baru
                            </a>
                        </div>
                    </div>

                    {{-- Metode Pembayaran --}}
                    <div class="mb-4">
                        <label for="payment_method" class="form-label fw-semibold">Metode Pembayaran</label>
                        <select name="payment_method" id="payment_method" class="form-select" required>
                            <option value="">-- Pilih Metode --</option>
                            <option value="qris">QRIS</option>
                            <optgroup label="Transfer Bank">
                                <option value="bca">Bank BCA</option>
                                <option value="bri">Bank BRI</option>
                                <option value="bni">Bank BNI</option>
                                <option value="mandiri">Bank Mandiri</option>
                            </optgroup>
                        </select>
                    </div>

                </div>

                {{-- Tombol --}}
                <div class="card-footer bg-light d-flex justify-content-between p-3">
                    <button type="button" class="btn btn-outline-secondary" id="backToCartBtn">
                        <i class="bi bi-arrow-left"></i> Kembali ke Keranjang
                    </button>
                    <button type="submit" class="btn btn-primary px-4">
                        Buat Pesanan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- Script --}}
<script>
document.getElementById('backToCartBtn').addEventListener('click', function () {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Anda akan membatalkan proses checkout dan kembali ke keranjang.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, kembali',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "{{ route('cart.index') }}";
        }
    });
});

document.getElementById('applyCouponBtn').addEventListener('click', function () {
    const code = document.getElementById('coupon_code').value.trim();

    if (!code) {
        Swal.fire('Oops!', 'Silakan masukkan kode kupon terlebih dahulu.', 'warning');
        return;
    }

    fetch("{{ route('checkout.applyCoupon') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ coupon_code: code })
    })
    .then(res => res.json())
    .then(data => {
        const msg = document.getElementById('coupon-message');
        if (data.success) {
            document.getElementById('discount-row').style.display = '';
            document.getElementById('discount-amount').innerText = "- Rp " + new Intl.NumberFormat('id-ID').format(data.discount);
            document.getElementById('grand-total').innerText = "Rp " + new Intl.NumberFormat('id-ID').format(data.grand_total);

            msg.classList.remove('d-none', 'text-danger');
            msg.classList.add('text-success');
            msg.innerText = data.message;
        } else {
            msg.classList.remove('d-none', 'text-success');
            msg.classList.add('text-danger');
            msg.innerText = data.message;
        }
    })
    .catch(() => {
        Swal.fire('Error!', 'Terjadi kesalahan saat menghubungi server.', 'error');
    });
});

@if(session('warning'))
document.getElementById('coupon_code').value = '';
document.getElementById('discount-row').style.display = 'none';
document.getElementById('grand-total').innerText = "Rp {{ number_format($total + $pajak, 0, ',', '.') }}";
document.getElementById('coupon-message').classList.add('d-none');
document.getElementById('coupon-message').innerText = '';
@endif
</script>
@endsection
