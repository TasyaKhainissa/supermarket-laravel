@extends('layouts.app')

@section('content')
<style>
    .product-form-container {
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        padding: 2rem;
        border-radius: 16px;
        box-shadow: 0 8px 16px rgba(37, 99, 235, 0.05);
        max-width: 700px;
        margin: auto;
    }

    h2 {
        color: #1e40af;
        font-weight: 600;
        margin-bottom: 1.5rem;
        text-align: center;
    }

    .form-label {
        font-weight: 500;
        color: #1e3a8a;
    }

    .form-control, select.form-control {
        border-radius: 8px;
        border: 1px solid #dbeafe;
        padding: 0.5rem 0.75rem;
        font-size: 1rem;
        transition: 0.3s ease;
    }

    .form-control:focus, select.form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
        outline: none;
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    .btn-secondary {
        background-color: #f3f4f6;
        color: #1e3a8a;
        border: 1px solid #dbeafe;
        border-radius: 8px;
        padding: 0.5rem 1.5rem;
        transition: 0.3s ease;
    }

    .btn-secondary:hover {
        background-color: #e0e7ff;
        color: #1e3a8a;
    }

    .btn-primary {
        background-color: #2563eb;
        border: none;
        border-radius: 8px;
        padding: 0.5rem 1.5rem;
        color: white;
        font-weight: 600;
        transition: 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #1e40af;
    }

    .form-actions {
        display: flex;
        justify-content: space-between;
        margin-top: 1.5rem;
        flex-wrap: wrap;
        gap: 10px;
    }

    .img-thumbnail {
        border-radius: 12px;
        border: 1px solid #dbeafe;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.1);
        max-width: 120px;
    }

    @media (max-width: 576px) {
        .form-actions {
            flex-direction: column;
        }
        .btn-secondary, .btn-primary {
            width: 100%;
        }
    }
</style>

<div class="container mt-5">
    <div class="product-form-container">
        <h2>Edit Produk</h2>

        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="category_id" class="form-label">Kategori</label>
                <select class="form-control" name="category_id" id="category_id" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected':'' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="supplier_id" class="form-label">Supplier</label>
                <select class="form-control" name="supplier_id" id="supplier_id">
                    <option value="">-- Pilih Supplier --</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ $product->supplier_id == $supplier->id ? 'selected':'' }}>
                            {{ $supplier->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Nama Produk</label>
                <input type="text" class="form-control" name="name" id="name" value="{{ $product->name }}" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control" name="description" id="description">{{ $product->description }}</textarea>
            </div>

            <div class="mb-3">
                <label for="stock" class="form-label">Stok</label>
                <input type="number" class="form-control" name="stock" id="stock" value="{{ $product->stock }}" min="0" required>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Harga</label>
                <input type="number" class="form-control" name="price" id="price" value="{{ $product->price }}" min="0" required>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Foto Produk</label>
                <input type="file" class="form-control" name="image" id="image" accept="image/*">
                @if($product->image_path)
                    <div class="mt-3">
                        <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" class="img-thumbnail">
                    </div>
                @endif
            </div>

            <div class="form-actions">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
