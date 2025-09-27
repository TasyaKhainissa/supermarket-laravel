<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">
            <i class="bi bi-shop-window me-1"></i> EazyMart
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                @auth
                    @if(Auth::user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active text-primary fw-bold' : '' }}"
                               href="{{ route('admin.dashboard') }}">
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('categories.*') ? 'active text-primary fw-bold' : '' }}"
                               href="{{ route('categories.index') }}">Kategori</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('suppliers.*') ? 'active text-primary fw-bold' : '' }}"
                               href="{{ route('suppliers.index') }}">Supplier</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('products.*') ? 'active text-primary fw-bold' : '' }}"
                               href="{{ route('products.index') }}">Produk</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('transactions.*') ? 'active text-primary fw-bold' : '' }}"
                               href="{{ route('transactions.index') }}">Transaksi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('coupons.*') ? 'active text-primary fw-bold' : '' }}"
                               href="{{ route('coupons.index') }}">Kupon</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active text-primary fw-bold' : '' }}"
                               href="{{ route('dashboard') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('catalog.*') ? 'active text-primary fw-bold' : '' }}"
                               href="{{ route('catalog.index') }}">Katalog</a>
                        </li>
                        <li class="nav-item position-relative">
                            <a class="nav-link d-flex align-items-center {{ request()->routeIs('cart.*') ? 'active text-primary fw-bold' : '' }}"
                               href="{{ route('cart.index') }}">
                                <i class="bi bi-cart me-1"></i> Keranjang
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-count"
                                      style="{{ $cartCount > 0 ? '' : 'display:none;' }}">
                                    {{ $cartCount }}
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('orders.*') ? 'active text-primary fw-bold' : '' }}"
                               href="{{ route('orders.index') }}">Pesanan</a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profile.*') ? 'active text-primary fw-bold' : '' }}"
                           href="{{ route('profile.edit') }}">
                           <i class="bi bi-person-circle me-1"></i> Profil
                        </a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary btn-sm ms-2">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('login') ? 'active text-primary fw-bold' : '' }}"
                           href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('register') ? 'active text-primary fw-bold' : '' }}"
                           href="{{ route('register') }}">Daftar</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
