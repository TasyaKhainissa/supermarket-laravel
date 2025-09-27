<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EazyMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        :root {
            --primary-blue: #2563eb;
            --light-blue: #dbeafe;
            --dark-blue: #1e40af;
            --accent-blue: #3b82f6;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --bg-light: #f8fafc;
            --border-light: #e5e7eb;
            --shadow-light: 0 4px 15px rgba(37, 99, 235, 0.08);
            --shadow-medium: 0 8px 25px rgba(37, 99, 235, 0.15);
        }

        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            padding-top: 80px;
        }

        .container.mt-4 {
            flex: 1 0 auto;
            background: #ffffff;
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 2rem;
            margin: 2rem auto;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease;
        }


        .container.mt-4::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue));
        }

        footer {
            flex-shrink: 0;
        }

        /* Navbar Styling */
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--light-blue);
            box-shadow: 0 4px 20px rgba(37, 99, 235, 0.1);
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-blue) !important;
            font-size: 1.5rem;
            text-decoration: none;
        }

        .navbar-nav .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500;
            margin: 0 10px;
            padding: 8px 16px !important;
            border-radius: 25px;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-nav .nav-link:hover {
            color: var(--primary-blue) !important;
            background: var(--light-blue);
            transform: translateY(-2px);
        }

        .navbar-nav .nav-link.active {
            color: white !important;
            background: var(--primary-blue);
        }

        /* Cart Badge */
        .cart-count {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            border-radius: 50%;
            padding: 4px 8px;
            font-size: 0.75rem;
            font-weight: 600;
            position: absolute;
            top: -8px;
            right: -8px;
            min-width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        /* Button Styling */
        .add-to-cart-btn {
            background: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        .add-to-cart-btn:hover {
            background: var(--dark-blue);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
            color: white;
        }

        /* Modern Footer */
        footer {
            background: linear-gradient(135deg, var(--text-dark) 0%, #374151 100%);
            position: relative;
            overflow: hidden;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue));
        }

        footer .container {
            position: relative;
            z-index: 2;
        }

        footer h5 {
            color: white;
            font-weight: 600;
            margin-bottom: 1.5rem;
            position: relative;
        }

        footer h5::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 40px;
            height: 2px;
            background: var(--primary-blue);
            border-radius: 2px;
        }

        footer p {
            color: #d1d5db;
            line-height: 1.6;
            margin-bottom: 0.8rem;
        }

        footer i {
            color: var(--primary-blue);
            margin-right: 8px;
            width: 16px;
        }

        footer hr {
            border-color: #374151 !important;
            margin: 2rem 0 1rem;
        }

        /* SweetAlert2 Custom Styling */
        .swal2-popup {
            border-radius: 16px !important;
            border: 1px solid var(--light-blue) !important;
        }

        .swal2-confirm {
            background: var(--primary-blue) !important;
            border-radius: 25px !important;
            padding: 10px 20px !important;
            font-weight: 500 !important;
        }

        .swal2-cancel {
            border-radius: 25px !important;
            padding: 10px 20px !important;
            font-weight: 500 !important;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding-top: 70px;
            }
            
            .container.mt-4 {
                margin: 1rem;
                padding: 1.5rem;
                border-radius: 16px;
            }
            
            .navbar-nav .nav-link {
                margin: 5px 0;
                text-align: center;
            }
            
            footer .col-md-4 {
                text-align: center;
                margin-bottom: 2rem;
            }
        }

        /* Loading Animation */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 3px solid var(--light-blue);
            border-top: 3px solid var(--primary-blue);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Smooth Transitions */
        * {
            transition: color 0.3s ease, background-color 0.3s ease, transform 0.3s ease;
        }

        /* Modern Card Styling */
        .card {
            border: 1px solid var(--light-blue);
            border-radius: 16px;
            box-shadow: var(--shadow-light);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-medium);
        }

        .card-header {
            background: linear-gradient(135deg, var(--light-blue), #f1f5f9);
            border-bottom: 1px solid var(--border-light);
            font-weight: 600;
            color: var(--primary-blue);
        }

        /* Form Controls */
        .form-control, .form-select {
            border: 2px solid var(--border-light);
            border-radius: 12px;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
        }

        /* Alert Styling */
        .alert {
            border-radius: 12px;
            border: none;
            box-shadow: var(--shadow-light);
        }

        .alert-success {
            background: linear-gradient(135deg, #dcfce7, #bbf7d0);
            color: #166534;
        }

        .alert-danger {
            background: linear-gradient(135deg, #fef2f2, #fecaca);
            color: #991b1b;
        }

        .alert-info {
            background: linear-gradient(135deg, var(--light-blue), #bfdbfe);
            color: var(--dark-blue);
        }
    </style>
</head>

<body>
    <!-- Loading Overlay -->
    <div class="loading-overlay">
        <div class="loading-spinner"></div>
    </div>

    @include('layouts.navbar')

    <div class="container mt-4">
        @yield('content')
    </div>

    <!-- Bootstrap JS bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            // Smooth scroll untuk semua link anchor
            $('a[href^="#"]').on('click', function(e) {
                e.preventDefault();
                var target = this.hash;
                var $target = $(target);
                $('html, body').animate({
                    'scrollTop': $target.offset().top - 100
                }, 1000, 'swing');
            });

            // Loading overlay untuk AJAX requests
            $(document).ajaxStart(function() {
                $('.loading-overlay').fadeIn(200);
            }).ajaxStop(function() {
                $('.loading-overlay').fadeOut(200);
            });

            // Add to cart functionality dengan styling modern
            $('.add-to-cart-btn').on('click', function() {
                let productId = $(this).data('id');
                let productName = $(this).data('name');
                let stock = $(this).data('stock');

                Swal.fire({
                    title: 'Tambah ke Keranjang',
                    text: "Mau tambah berapa " + productName + "?",
                    input: 'number',
                    inputLabel: 'Jumlah',
                    inputValue: 1,
                    inputAttributes: {
                        min: 1,
                        max: stock,
                        style: 'border-radius: 12px; border: 2px solid #dbeafe; padding: 12px;'
                    },
                    showCancelButton: true,
                    confirmButtonText: 'Tambah ke Keranjang',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#2563eb',
                    cancelButtonColor: '#6b7280',
                    preConfirm: (qty) => {
                        return new Promise((resolve, reject) => {
                            qty = parseInt(qty);

                            if (isNaN(qty) || qty < 1) {
                                reject("Jumlah tidak valid");
                                return;
                            }
                            if (qty > stock) {
                                reject("Jumlah melebihi stok yang tersedia (maks: " + stock + ")");
                                return;
                            }

                            $.ajax({
                                url: "/cart/add/" + productId,
                                type: "POST",
                                data: {
                                    _token: "{{ csrf_token() }}",
                                    qty: qty
                                },
                                success: function(res) {
                                    if(res.success) {
                                        $('.cart-count').text(res.cartCount).fadeIn();
                                        resolve();
                                    } else {
                                        reject(res.message || "Gagal menambahkan ke keranjang");
                                    }
                                },
                                error: function(xhr) {
                                    let msg = "Terjadi kesalahan server";
                                    if (xhr.responseJSON && xhr.responseJSON.message) {
                                        msg = xhr.responseJSON.message;
                                    }
                                    reject(msg);
                                }
                            });
                        });
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: productName + ' ditambahkan ke keranjang.',
                            timer: 2000,
                            showConfirmButton: false,
                            confirmButtonColor: '#2563eb'
                        });
                    }
                });
            });

            // Navbar scroll effect
            $(window).scroll(function() {
                if ($(this).scrollTop() > 50) {
                    $('.navbar').addClass('navbar-scrolled').css({
                        'background': 'rgba(255, 255, 255, 0.98)',
                        'box-shadow': '0 4px 20px rgba(37, 99, 235, 0.15)'
                    });
                } else {
                    $('.navbar').removeClass('navbar-scrolled').css({
                        'background': 'rgba(255, 255, 255, 0.95)',
                        'box-shadow': '0 4px 20px rgba(37, 99, 235, 0.1)'
                    });
                }
            });
        });
    </script>

    @stack('scripts')

    {{-- Modern Footer --}}
    <footer class="text-white pt-5 pb-3 mt-5">
        <div class="container">
            <div class="row">
                {{-- Tentang Kami --}}
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-shop me-2"></i>EazyMart
                    </h5>
                    <p class="pe-3">
                        EazyMart hadir untuk memenuhi kebutuhan rumah tangga Anda
                        dengan produk lengkap, harga terjangkau, dan layanan ramah.
                        Belanja mudah, hidup nyaman.
                    </p>
                    <div class="mt-3">
                        <span class="badge bg-primary me-2">Terpercaya</span>
                        <span class="badge bg-success me-2">24 Jam</span>
                        <span class="badge bg-info">Pengiriman Cepat</span>
                    </div>
                </div>

                {{-- Kontak --}}
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-telephone me-2"></i>Hubungi Kami
                    </h5>
                    <div class="contact-info">
                        <p class="mb-2">
                            <i class="bi bi-telephone-fill"></i>
                            <a href="tel:08123456789" class="text-decoration-none text-light">
                                0812-3456-7890
                            </a>
                        </p>
                        <p class="mb-2">
                            <i class="bi bi-envelope-fill"></i>
                            <a href="mailto:info@eazymart.com" class="text-decoration-none text-light">
                                info@eazymart.com
                            </a>
                        </p>
                        <p class="mb-2">
                            <i class="bi bi-whatsapp"></i>
                            <a href="https://wa.me/6281234567890" class="text-decoration-none text-light">
                                +62 812-3456-7890
                            </a>
                        </p>
                    </div>
                </div>

                {{-- Alamat & Info --}}
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-geo-alt me-2"></i>Lokasi & Jam Buka
                    </h5>
                    <p class="mb-3">
                        <i class="bi bi-geo-alt-fill"></i>
                        Jl. Raya Bekasi No. 123<br>
                        Jakarta, Indonesia 12345
                    </p>
                    <p class="mb-2">
                        <i class="bi bi-clock-fill"></i>
                        <strong>24 Jam Setiap Hari</strong>
                    </p>
                    <p class="small text-muted">
                        Layanan online tersedia 24/7<br>
                        Pengiriman: 08:00 - 22:00
                    </p>
                </div>
            </div>

            <hr class="border-light my-4">

            <div class="row align-items-center">
                <div class="col-md-8">
                    <p class="mb-0 small">
                        &copy; {{ date('Y') }} EazyMart. Semua hak dilindungi. 
                        Dibuat dengan <i class="bi bi-heart-fill text-danger"></i> untuk kemudahan belanja Anda.
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <p class="mb-0 small text-muted">
                        Versi 2.0 | Powered by Laravel
                    </p>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>