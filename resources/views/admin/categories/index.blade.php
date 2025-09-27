@extends('layouts.app')

@section('content')
<style>
    /* Layout Container */
    .category-container {
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        padding: 2rem;
        border-radius: 16px;
        box-shadow: 0 8px 16px rgba(0, 123, 255, 0.05);
    }

    .category-header {
        font-size: 1.5rem;
        font-weight: 600;
        color: #1e40af;
    }

    /* Buttons */
    .btn-primary, .btn-warning, .btn-danger {
        border-radius: 6px;
        font-weight: 500;
    }

    .btn-primary {
        background-color: #2563eb;
        border: none;
    }

    .btn-primary:hover {
        background-color: #1e3a8a;
    }

    .btn-warning {
        background-color: #f59e0b;
    }

    .btn-warning:hover {
        background-color: #d97706;
    }

    .btn-danger {
        background-color: #ef4444;
    }

    .btn-danger:hover {
        background-color: #dc2626;
    }

    /* Table */
    .table thead {
        background-color: #e0e7ff;
    }

    .table th {
        font-weight: 600;
        color: #1e3a8a;
        border-color: #dbeafe;
    }

    .table td, .table th {
        vertical-align: middle;
        border-color: #dbeafe;
    }

    /* Alert */
    .alert-success {
        background-color: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    @media (max-width: 768px) {
        .btn-sm {
            margin-top: 5px;
        }
    }
</style>

<div class="container mt-5">
    <div class="category-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="category-header mb-0">Kategori Barang</h2>
            <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">+ Tambah Kategori</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th class="text-center" style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td class="text-center">
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning btn-sm me-1">Edit</a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-sm btn-delete">Hapus</button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted">Belum ada kategori</td>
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
                title: 'Yakin hapus kategori ini?',
                text: "Data kategori akan dihapus secara permanen!",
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

