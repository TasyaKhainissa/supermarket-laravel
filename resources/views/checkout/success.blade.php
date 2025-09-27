@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow text-center border-0">
                <div class="card-body py-5">

                    {{-- Ikon Check --}}
                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                    </div>

                    {{-- Judul --}}
                    <h2 class="fw-bold text-primary mb-3">Pesanan Berhasil!</h2>

                    {{-- Subjudul --}}
                    <p class="text-muted fs-5">
                        Terima kasih sudah berbelanja.<br>
                        Pesanan kamu sedang kami proses.
                    </p>

                    {{-- Tombol Aksi --}}
                    <a href="{{ route('orders.index') }}" class="btn btn-primary mt-4 px-4 py-2">
                        <i class="bi bi-box-seam"></i> Lihat Pesanan Saya
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
