@extends('layouts.app')

@section('content')
<style>
    /* Table Styling */
    .supplier-header {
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
        border-radius: 6px;
    }


    @media (max-width: 768px) {
        .btn {
            margin-top: 5px;
        }
    }
</style>

<div class="container mt-4">
    <div class="supplier-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="supplier-header">Daftar Supplier</h2>
            <a href="{{ route('suppliers.create') }}" class="btn btn-primary">+ Tambah Supplier</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive mt-3">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Nama Supplier</th>
                        <th>Kontak</th>
                        <th class="text-center" style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $supplier)
                        <tr>
                            <td>{{ $supplier->name }}</td>
                            <td>{{ $supplier->contact }}</td>
                            <td class="text-center">
                                <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-warning btn-sm me-1">Edit</a>
                                <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-sm btn-delete">Hapus</button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Belum ada supplier</td>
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
                title: 'Yakin hapus supplier ini?',
                text: "Data supplier akan dihapus secara permanen!",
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

