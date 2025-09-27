@extends('layouts.app')

@section('content')
<div class="row">
    {{-- Sidebar Kategori --}}
    <div class="col-md-2">
        <div class="bg-white border rounded p-3 shadow-sm">
            <h5 class="text-primary">Kategori</h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item px-0">
                    <a href="{{ route('catalog.index') }}"
                        class="text-decoration-none {{ request()->has('category') ? '' : 'fw-bold text-primary' }}">
                        Semua
                    </a>
                </li>
                @foreach($categories as $category)
                <li class="list-group-item px-0">
                    <a href="{{ route('catalog.index', ['category' => $category->id]) }}"
                        class="text-decoration-none {{ request('category') == $category->id ? 'fw-bold text-primary' : '' }}">
                        {{ $category->name }}
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- Produk --}}
    <div class="col-md-10">
        <form method="GET" action="{{ route('catalog.index') }}" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari produk..." value="{{ request('search') }}">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>

        <div class="row">
            @forelse($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        @if($product->image_path)
                            <img src="{{ asset('storage/'.$product->image_path) }}"
                                class="card-img-top img-fluid"
                                alt="{{ $product->name }}"
                                style="height: auto; max-height: 220px; object-fit: contain;">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title text-primary">{{ $product->name }}</h6>
                            <p class="mb-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            <p class="text-muted"><small>Stok: {{ $product->stock }}</small></p>

                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                @if($product->stock > 0)
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary add-to-cart-btn"
                                            data-id="{{ $product->id }}"
                                            data-name="{{ $product->name }}"
                                            data-stock="{{ $product->stock }}">
                                        <i class="bi bi-cart-plus"></i> Keranjang
                                    </button>
                                @else
                                    <button type="button" class="btn btn-sm btn-secondary" disabled>Stok Habis</button>
                                @endif

                                <a href="{{ route('catalog.show', $product->id) }}" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-info-circle"></i> Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        Produk tidak ditemukan.
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-3">
            {{ $products->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
