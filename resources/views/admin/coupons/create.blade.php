@extends('layouts.app')

@section('content')
<style>
    .coupon-form-container {
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        padding: 2rem;
        border-radius: 16px;
        box-shadow: 0 8px 16px rgba(37, 99, 235, 0.05);
        margin-top: 1rem;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    h2 {
        color: #1e40af;
        font-weight: 600;
        margin-bottom: 1.5rem;
        text-align: center;
    }

    label {
        font-weight: 600;
        color: #1e3a8a;
    }

    input.form-control, select.form-control {
        border: 1px solid #dbeafe;
        border-radius: 6px;
        padding: 0.5rem 0.75rem;
        font-size: 1rem;
        transition: border-color 0.3s ease;
    }

    input.form-control:focus, select.form-control:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 5px rgba(37, 99, 235, 0.5);
    }

    .form-check-label {
        color: #1e3a8a;
        font-weight: 600;
        margin-left: 0.3rem;
    }

    .btn-secondary {
        background-color: #64748b;
        border: none;
        border-radius: 6px;
        padding: 0.5rem 1rem;
        font-weight: 500;
        transition: background-color 0.3s ease;
        margin-right: 0.5rem;
    }

    .btn-secondary:hover {
        background-color: #4b5563;
        color: white;
    }

    .btn-success {
        background-color: #22c55e;
        border: none;
        border-radius: 6px;
        padding: 0.5rem 1.2rem;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }

    .btn-success:hover {
        background-color: #16a34a;
        color: white;
    }

    .mb-3 {
        margin-bottom: 1rem !important;
    }
</style>

<div class="container coupon-form-container">
    <h2>Tambah Kupon Baru</h2>

    <form action="{{ route('coupons.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="code">Kode Kupon</label>
            <input type="text" name="code" id="code" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="type">Jenis Kupon</label>
            <select name="type" id="type" class="form-control" required>
                <option value="percent">Persentase (%)</option>
                <option value="fixed">Potongan (Rp)</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="value">Nilai Diskon</label>
            <input type="number" name="value" id="value" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="min_order">Minimal Order</label>
            <input type="number" name="min_order" id="min_order" class="form-control">
        </div>

        <div class="mb-3">
            <label for="max_usage">Maksimal Pemakaian</label>
            <input type="number" name="max_usage" id="max_usage" class="form-control">
        </div>

        <div class="mb-3">
            <label for="valid_from">Berlaku Dari</label>
            <input type="date" name="valid_from" id="valid_from" class="form-control">
        </div>

        <div class="mb-3">
            <label for="valid_until">Berlaku Sampai</label>
            <input type="date" name="valid_until" id="valid_until" class="form-control">
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
            <label class="form-check-label" for="is_active">Aktif</label>
        </div>

        <div class="d-flex justify-content-center">
            <a href="{{ route('coupons.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-success">Simpan</button>
        </div>
    </form>
</div>
@endsection
