@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #f0f4ff;
    }

    .form-container {
        background-color: #ffffff;
        padding: 2rem;
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(0, 123, 255, 0.1);
        transition: all 0.3s ease;
    }

    .form-container:hover {
        box-shadow: 0 10px 28px rgba(0, 123, 255, 0.15);
    }

    .form-header {
        font-size: 1.5rem;
        font-weight: 600;
        color: #1e3a8a;
        margin-bottom: 1.5rem;
    }

    .form-label {
        font-weight: 600;
        color: #334155;
    }

    .form-control {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
    }

    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
    }

    .btn-primary {
        background-color: #2563eb;
        border: none;
        border-radius: 8px;
        padding: 0.5rem 1.25rem;
        font-weight: 500;
    }

    .btn-primary:hover {
        background-color: #1e3a8a;
    }

    .btn-secondary {
        border-radius: 8px;
        font-weight: 500;
        padding: 0.5rem 1.25rem;
        background-color: #f1f5f9;
        color: #1e3a8a;
        border: 1px solid #dbeafe;
    }

    .btn-secondary:hover {
        background-color: #e2e8f0;
    }
</style>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="form-container">
                <div class="form-header">Edit Kategori</div>

                <form action="{{ route('categories.update', $category) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Kategori</label>
                        <input type="text" name="name" id="name" class="form-control" 
                               value="{{ $category->name }}" required>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('categories.index') }}" class="btn btn-secondary">← Kembali</a>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
