@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Daftar Alamat</h2>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Form Tambah Alamat --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            Tambah Alamat Baru
        </div>
        <div class="card-body">
            <form id="addressForm" action="{{ route('addresses.store') }}" method="POST" novalidate>
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Penerima</label>
                        <input type="text" name="recipient_name" value="{{ old('recipient_name') }}"
                               class="form-control" required>
                        <div class="text-danger small mt-1 d-none" id="err_recipient_name"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                               class="form-control" required>
                        <div class="text-danger small mt-1 d-none" id="err_phone"></div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="address" class="form-control" rows="3" required>{{ old('address') }}</textarea>
                    <div class="text-danger small mt-1 d-none" id="err_address"></div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Kota</label>
                        <input type="text" name="city" value="{{ old('city') }}" class="form-control" required>
                        <div class="text-danger small mt-1 d-none" id="err_city"></div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Provinsi</label>
                        <input type="text" name="province" value="{{ old('province') }}" class="form-control" required>
                        <div class="text-danger small mt-1 d-none" id="err_province"></div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Kode Pos</label>
                        <input type="text" name="postal_code" value="{{ old('postal_code') }}"
                               class="form-control" required>
                        <div class="text-danger small mt-1 d-none" id="err_postal"></div>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('checkout.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Alamat
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- List Alamat --}}
    <h4 class="mb-3">Alamat Tersimpan</h4>
    @forelse($addresses as $addr)
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h6 class="mb-1">
                    <strong>{{ $addr->recipient_name }}</strong> 
                    <small class="text-muted">({{ $addr->phone }})</small>
                </h6>
                <p class="mb-1">
                    {{ $addr->address }}, {{ $addr->city }}, {{ $addr->province }} - {{ $addr->postal_code }}
                </p>
                <div class="d-flex align-items-center gap-2 mt-2">
                    @if($addr->is_default)
                        <span class="badge bg-success">Default</span>
                    @else
                        <form action="{{ route('addresses.setDefault', $addr->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                Jadikan Default
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('addresses.destroy', $addr->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info">Belum ada alamat yang tersimpan.</div>
    @endforelse
</div>

{{-- Script Validasi --}}
<script>
document.getElementById('addressForm').addEventListener('submit', function(e) {
    let valid = true;

    // reset error messages
    document.querySelectorAll('[id^="err_"]').forEach(el => el.classList.add('d-none'));

    let name = this.recipient_name.value.trim();
    let phone = this.phone.value.trim();
    let address = this.address.value.trim();
    let city = this.city.value.trim();
    let province = this.province.value.trim();
    let postal = this.postal_code.value.trim();

    if (!name) {
        document.getElementById('err_recipient_name').textContent = "Nama penerima wajib diisi.";
        document.getElementById('err_recipient_name').classList.remove('d-none');
        valid = false;
    }

    if (!phone.match(/^[0-9]{12,}$/)) {
        document.getElementById('err_phone').textContent = "Nomor telepon harus angka minimal 12 digit.";
        document.getElementById('err_phone').classList.remove('d-none');
        valid = false;
    }

    if (!address) {
        document.getElementById('err_address').textContent = "Alamat wajib diisi.";
        document.getElementById('err_address').classList.remove('d-none');
        valid = false;
    }

    if (!city) {
        document.getElementById('err_city').textContent = "Kota wajib diisi.";
        document.getElementById('err_city').classList.remove('d-none');
        valid = false;
    }

    if (!province) {
        document.getElementById('err_province').textContent = "Provinsi wajib diisi.";
        document.getElementById('err_province').classList.remove('d-none');
        valid = false;
    }

    if (!postal.match(/^[0-9]{6,}$/)) {
        document.getElementById('err_postal').textContent = "Kode pos harus angka minimal 6 digit.";
        document.getElementById('err_postal').classList.remove('d-none');
        valid = false;
    }

    if (!valid) e.preventDefault();
});
</script>
@endsection
