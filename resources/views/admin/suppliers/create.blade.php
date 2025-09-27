@extends('layouts.app')

@section('content')
<style>
    /* Form Layout */
    .supplier-form-container {
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        padding: 2rem;
        border-radius: 16px;
        box-shadow: 0 8px 16px rgba(37, 99, 235, 0.05);
    }

    .form-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #1e40af;
        margin-bottom: 1.5rem;
    }

    .form-label {
        font-weight: 500;
        color: #1e3a8a;
    }

    .form-control {
        border-radius: 8px;
        border: 1px solid #dbeafe;
    }

    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
    }

    /* Buttons */
    .btn-primary {
        background-color: #2563eb;
        border: none;
    }

    .btn-primary:hover {
        background-color: #1e40af;
    }

    .btn-secondary {
        background-color: #f3f4f6;
        color: #1e3a8a;
        border: 1px solid #dbeafe;
    }

    .btn-secondary:hover {
        background-color: #e0e7ff;
        color: #1e3a8a;
    }
</style>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="supplier-form-container">
                <div class="form-title">Tambah Supplier</div>

                <form action="{{ route('suppliers.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Supplier</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="contact" class="form-label">Kontak</label>
                        <input type="text" name="contact" id="contact" class="form-control">
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
