@extends('layouts.app')

@section('content')
<style>
    .profile-header {
        font-size: 1.5rem;
        font-weight: 600;
        color: #1e40af;
        margin-bottom: 1.5rem;
    }

    .form-label {
        font-weight: 600;
        color: #1e3a8a;
    }

    .form-control {
        border: 1px solid #dbeafe;
        border-radius: 6px;
        box-shadow: none;
        transition: border-color 0.3s ease;
    }

    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 0.15rem rgba(37, 99, 235, 0.25);
    }

    .btn-primary {
        background-color: #2563eb;
        border: none;
        border-radius: 6px;
        font-weight: 500;
        padding: 0.5rem 1.25rem;
        transition: 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #1e40af;
    }

    .alert-success {
        background-color: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
        border-radius: 6px;
        padding: 0.75rem 1rem;
    }

    .card {
        border: 1px solid #dbeafe;
        border-radius: 12px;
    }

    .card-body {
        padding: 2rem;
    }
</style>

<div class="container mt-5" style="max-width: 520px;">
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="profile-header">Edit Profil</h4>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST" novalidate>
                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', Auth::user()->name) }}"
                        class="form-control"
                        required
                        autofocus
                        placeholder="Masukkan nama lengkap"
                    >
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password Baru (opsional)</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        autocomplete="new-password"
                        placeholder="Kosongkan jika tidak ingin mengubah"
                    >
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        autocomplete="new-password"
                        placeholder="Ulangi password baru"
                    >
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
