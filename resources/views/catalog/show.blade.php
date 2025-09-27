@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center align-items-start">
        {{-- Gambar Produk --}}
        <div class="col-md-5 mb-4">
            <div class="border rounded shadow-sm p-3 bg-white">
                @if($product->image_path)
                <img src="{{ asset('storage/'.$product->image_path) }}" class="img-fluid rounded mx-auto d-block"
                    alt="{{ $product->name }}" style="max-height: 350px; object-fit: contain;">
                @else
                <div class="text-center text-muted py-5">
                    <i class="bi bi-image" style="font-size: 4rem;"></i>
                    <p class="mt-2">Tidak ada gambar</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Detail Produk --}}
        <div class="col-md-7">
            <div class="p-3 bg-white border rounded shadow-sm h-100 d-flex flex-column">
                <h3 class="text-primary fw-bold">{{ $product->name }}</h3>
                <h4 class="text-success mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</h4>

                <p class="text-secondary" style="min-height: 100px;">
                    {{ $product->description }}
                </p>

                <p class="text-muted"><small>Stok tersedia: {{ $product->stock }}</small></p>

                <div class="mt-auto d-flex gap-2">
                    <a href="{{ route('catalog.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left"></i> Kembali ke Katalog
                    </a>

                    @if($product->stock > 0)
                    <button type="button" class="btn btn-primary add-to-cart-btn" data-id="{{ $product->id }}"
                        data-name="{{ $product->name }}" data-stock="{{ $product->stock }}">
                        <i class="bi bi-cart-plus"></i> + Keranjang
                    </button>
                    @else
                    <button class="btn btn-secondary" disabled>
                        Stok Habis
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection