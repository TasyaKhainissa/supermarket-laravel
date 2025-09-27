@extends('layouts.app')

@section('content')
<style>
    .coupon-container {
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        padding: 2rem;
        border-radius: 16px;
        box-shadow: 0 8px 16px rgba(37, 99, 235, 0.05);
        margin-top: 1rem;
    }

    h2 {
        color: #1e40af;
        font-weight: 600;
        margin-bottom: 1.5rem;
    }

    /* Buttons */
    .btn-primary {
        background-color: #2563eb;
        border: none;
        border-radius: 6px;
        font-weight: 500;
        padding: 0.375rem 0.75rem;
        transition: background-color 0.3s ease;
        margin-bottom: 1rem;
    }

    .btn-primary:hover {
        background-color: #1e40af;
    }

    .btn-warning {
        background-color: #f59e0b;
        border: none;
        border-radius: 6px;
        font-weight: 500;
        padding: 0.25rem 0.5rem;
        transition: background-color 0.3s ease;
    }

    .btn-warning:hover {
        background-color: #d97706;
        color: white;
    }

    .btn-danger {
        background-color: #ef4444;
        border: none;
        border-radius: 6px;
        font-weight: 500;
        padding: 0.25rem 0.5rem;
        transition: background-color 0.3s ease;
    }

    .btn-danger:hover {
        background-color: #dc2626;
        color: white;
    }

    /* Alert */
    .alert-success {
        background-color: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
        border-radius: 6px;
        padding: 0.75rem 1rem;
        margin-bottom: 1rem;
    }

    /* Table */
    .table thead {
        background-color: #e0e7ff;
    }

    .table th {
        font-weight: 600;
        color: #1e3a8a;
        border-color: #dbeafe;
        vertical-align: middle;
    }

    .table td {
        vertical-align: middle;
        border-color: #dbeafe;
    }

    /* Badges */
    .badge.bg-success {
        background-color: #22c55e !important;
        color: white;
        font-weight: 600;
        padding: 0.35em 0.65em;
        border-radius: 0.5rem;
    }

    .badge.bg-secondary {
        background-color: #64748b !important;
        color: white;
        font-weight: 600;
        padding: 0.35em 0.65em;
        border-radius: 0.5rem;
    }

    @media (max-width: 768px) {
        .btn-warning, .btn-danger {
            margin-top: 0.5rem;
        }
    }
</style>

<div class="container coupon-container">
    <h2>Daftar Kupon</h2>

    <a href="{{ route('coupons.create') }}" class="btn btn-primary">+ Tambah Kupon</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Jenis</th>
                    <th>Nilai</th>
                    <th>Min Order</th>
                    <th>Max Usage</th>
                    <th>Used</th>
                    <th>Berlaku</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($coupons as $coupon)
                    <tr>
                        <td>{{ $coupon->code }}</td>
                        <td>{{ ucfirst($coupon->type) }}</td>
                        <td>
                            @if($coupon->type == 'percent')
                                {{ $coupon->value }} %
                            @else
                                Rp {{ number_format($coupon->value,0,',','.') }}
                            @endif
                        </td>
                        <td>Rp {{ number_format($coupon->min_order,0,',','.') }}</td>
                        <td>{{ $coupon->max_usage ?? '-' }}</td>
                        <td>{{ $coupon->used }}</td>
                        <td>
                            {{ $coupon->valid_from ? $coupon->valid_from : '-' }} s/d {{ $coupon->valid_until ? $coupon->valid_until : '-' }}
                        </td>
                        <td>
                            @if($coupon->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('coupons.edit', $coupon->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('coupons.destroy', $coupon->id) }}" method="POST" class="d-inline delete-form">
                                @csrf 
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm btn-delete">Hapus</button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted">Belum ada kupon</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $coupons->links() }}
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const deleteButtons = document.querySelectorAll('.btn-delete');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function () {
            const form = this.closest('.delete-form');

            Swal.fire({
                title: 'Yakin hapus kupon ini?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626', // Merah sesuai btn-danger
                cancelButtonColor: '#6b7280',  // Abu-abu
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>

@endpush