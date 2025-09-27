@extends('layouts.app')

@section('content')
<style>
    /* Table Styling */
    .product-header {
        font-size: 1.5rem;
        font-weight: 600;
        color: #1e40af;
    }

    .table thead {
        background-color: #e0e7ff;
    }

    .table th {
        font-weight: 600;
        color: #1e3a8a;
    }

    .table td, .table th {
        vertical-align: middle;
        border-color: #dbeafe;
    }

    /* Button Styling */
    .btn-primary {
        background-color: #2563eb;
        border: none;
        transition: 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #1e40af;
    }

    .btn-outline-secondary {
        border-color: #93c5fd;
        color: #1e3a8a;
    }

    .btn-outline-secondary:hover {
        background-color: #bfdbfe;
        color: #1e3a8a;
    }

    .btn-warning, .btn-danger {
        border: none;
        border-radius: 6px;
    }

    /* Alerts */
    .alert-success {
        background-color: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    /* Filter Form */
    .filter-label {
        font-weight: 500;
        color: #1e3a8a;
    }

    .form-select {
        border-radius: 8px;
        border-color: #dbeafe;
    }

    .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
    }


    @media (max-width: 768px) {
        .btn {
            margin-top: 5px;
        }
    }
</style>

<div class="container mt-4">
    <div class="products-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="product-header">Daftar Produk</h2>
            <a href="{{ route('products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Filter by Kategori dan Search --}}
        <form method="GET" action="{{ route('products.index') }}" class="row g-3 align-items-center mb-4">
            <div class="col-auto">
                <label for="category_id" class="col-form-label filter-label">Filter Kategori:</label>
            </div>
            <div class="col-md-3">
                <select name="category_id" id="category_id" class="form-select">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- 🔍 Input pencarian nama --}}
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Cari nama produk..."
                    value="{{ request('search') }}">
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>




        {{-- Tabel Produk --}}
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th style="width: 150px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name ?? '-' }}</td>
                            <td>{{ $product->supplier->name ?? '-' }}</td>
                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>{{ $product->stock }}</td>
                            <td class="text-center">
                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="btn btn-warning btn-sm me-1">Edit</a>
                               <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-sm btn-delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Tidak ada produk</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const deleteButtons = document.querySelectorAll('.btn-delete');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function () {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data produk akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.closest('form').submit();
                }
            });
        });
    });
});
</script>
@endpush

