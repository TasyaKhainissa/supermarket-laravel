@extends('layouts.app')

@section('content')
<style>
    :root {
        --primary-blue: #2563eb;
        --light-blue: #dbeafe;
        --dark-blue: #1e40af;
        --accent-blue: #3b82f6;
        --text-dark: #1f2937;
        --text-light: #6b7280;
        --bg-light: #f8fafc;
    }

    .hero-section {
        background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-blue) 100%);
        border-radius: 20px;
        padding: 4rem 2rem;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 3rem;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 200%;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="white" opacity="0.1"/><circle cx="80" cy="40" r="3" fill="white" opacity="0.1"/><circle cx="40" cy="80" r="1" fill="white" opacity="0.1"/></svg>');
        animation: float 20s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .btn-hero {
        background: white;
        color: var(--primary-blue);
        border: none;
        padding: 12px 32px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
    }

    .btn-hero:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 255, 255, 0.3);
        color: var(--dark-blue);
    }

    .about-section {
        background: white;
        border-radius: 16px;
        padding: 2.5rem;
        box-shadow: 0 4px 20px rgba(37, 99, 235, 0.08);
        margin-bottom: 3rem;
        border: 1px solid var(--light-blue);
    }

    .about-section h2 {
        color: var(--primary-blue);
        font-weight: 700;
        margin-bottom: 1.5rem;
        position: relative;
    }

    .about-section h2::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue));
        border-radius: 2px;
    }

    .about-text {
        color: var(--text-dark);
        line-height: 1.7;
        font-size: 1.05rem;
    }

    .about-text strong {
        color: var(--primary-blue);
        font-weight: 600;
    }

    .categories-section h2 {
        color: var(--primary-blue);
        font-weight: 700;
        margin-bottom: 2rem;
        text-align: center;
        position: relative;
    }

    .categories-section h2::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue));
        border-radius: 2px;
    }

    .category-card {
        border: none;
        border-radius: 16px;
        transition: all 0.3s ease;
        height: 100%;
        background: white;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.08);
        position: relative;
        overflow: hidden;
    }

    .category-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue));
    }

    .category-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(37, 99, 235, 0.15);
    }

    .category-card .card-body {
        padding: 2.5rem 2rem;
        text-align: center;
    }

    .category-card h5 {
        color: var(--text-dark);
        font-weight: 600;
        margin-bottom: 1.5rem;
        font-size: 1.25rem;
    }

    .category-icon {
        width: 60px;
        height: 60px;
        background: var(--light-blue);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 24px;
        color: var(--primary-blue);
        transition: all 0.3s ease;
    }

    .category-card:hover .category-icon {
        background: var(--primary-blue);
        color: white;
        transform: scale(1.1);
    }

    .btn-category {
        background: transparent;
        color: var(--primary-blue);
        border: 2px solid var(--primary-blue);
        border-radius: 25px;
        padding: 8px 24px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-category:hover {
        background: var(--primary-blue);
        color: white;
        transform: translateY(-2px);
    }

    .container-custom {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    @media (max-width: 768px) {
        .hero-section {
            padding: 3rem 1.5rem;
        }
        
        .about-section {
            padding: 2rem;
        }
        
        .category-card .card-body {
            padding: 2rem 1.5rem;
        }
    }
</style>

<div class="container-custom">
    {{-- Hero Section --}}
    <div class="hero-section">
        <div class="hero-content text-center">
            <h1 class="display-5 fw-bold mb-4">Selamat Datang di EazyMart</h1>
            <p class="fs-5 mb-4 opacity-90">Belanja mudah, cepat, dan hemat untuk kebutuhan sehari-hari Anda.</p>
            <a class="btn btn-hero btn-lg" href="{{ url('/catalog') }}">Belanja Sekarang</a>
        </div>
    </div>

    {{-- Tentang Supermarket --}}
    <div class="about-section">
        <h2>Tentang Kami</h2>
        <div class="about-text">
            <p>
                <strong>EazyMart</strong> adalah supermarket online/lokal yang hadir untuk mempermudah kebutuhan sehari-hari Anda. Kami menyediakan berbagai macam produk mulai dari sembako, bahan makanan segar, produk rumah tangga, minuman, cemilan, hingga kebutuhan rumah tangga lainnya semua dalam satu tempat.
            </p>
            <p>
                Dengan konsep belanja gampang, hidup nyaman, <strong>EazyMart</strong> berkomitmen:
            </p>
            <ul class="list-unstyled ms-3">
                <li class="mb-2">✓ Menyediakan produk dengan kualitas terpercaya dan harga yang bersahabat</li>
                <li class="mb-2">✓ Melayani pembelian 24 jam agar Anda bisa belanja kapan pun diperlukan</li>
                <li class="mb-2">✓ Menyediakan pengantaran cepat ke pintu rumah Anda</li>
                <li class="mb-2">✓ Memberikan pengalaman belanja yang mudah & ramah dengan toko yang bersih, staf yang ramah, dan sistem pemesanan yang simple</li>
            </ul>
            <p>
                <strong>EazyMart</strong> bertujuan menjadi warung modern yang tetap hangat, akrab, dan bisa diandalkan oleh masyarakat sekitar. Kami percaya bahwa belanja tidak harus rumit - yang penting adalah Anda mendapatkan apa yang Anda butuhkan, saat Anda butuh, tanpa ribet.
            </p>
        </div>
    </div>

    {{-- Kategori Populer --}}
    <div class="categories-section mb-5">
        <h2>Kategori Populer</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card category-card h-100">
                    <div class="card-body">
                        <div class="category-icon">
                            🍿
                        </div>
                        <h5>Makanan Ringan</h5>
                        <a href="{{ url('/catalog?category=2') }}" class="btn btn-category">Lihat Produk</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card category-card h-100">
                    <div class="card-body">
                        <div class="category-icon">
                            🥤
                        </div>
                        <h5>Minuman</h5>
                        <a href="{{ url('/catalog?category=4') }}" class="btn btn-category">Lihat Produk</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card category-card h-100">
                    <div class="card-body">
                        <div class="category-icon">
                            🛒
                        </div>
                        <h5>Kebutuhan Pokok</h5>
                        <a href="{{ url('/catalog?category=3') }}" class="btn btn-category">Lihat Produk</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection