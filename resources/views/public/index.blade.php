<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Campaign - Frontend Publik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        .campaign-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .campaign-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }

        .product-img {
            height: 240px;
            object-fit: cover;
            width: 100%;
        }

        .detail-img {
            max-height: 360px;
            object-fit: cover;
            width: 100%;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="/">
                <span class="fs-4">AdCampaign</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublic">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarPublic">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3">
                        <a class="nav-link active fw-medium" href="#katalog">Katalog Produk</a>
                    </li>

                    <li class="nav-item me-4">
                        <a class="nav-link fw-medium" href="#tentang-kami">Tentang Kami</a>
                    </li>

                    <li class="nav-item">
                        @auth
                            <a href="{{ route('admin.campaigns.index') }}" class="btn btn-success rounded-pill px-4">Dashboard Admin</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill px-4">Login Admin</a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="bg-primary text-white py-5">
        <div class="container py-5 text-center">
            <h1 class="display-5 fw-bold mb-3">Jelajahi Produk & Campaign Iklan</h1>
            <p class="lead mb-4 fw-light" style="opacity: 0.9;">
                Temukan berbagai penawaran terbaik dan informasi durasi campaign secara transparan.
            </p>
            <a href="#katalog" class="btn btn-light btn-lg rounded-pill px-5 text-primary fw-bold shadow-sm">
                Lihat Data Sekarang &darr;
            </a>
        </div>
    </section>

    <section id="katalog" class="py-5">
        <div class="container py-4">

            <div class="row mb-5 align-items-end">
                <div class="col-md-8">
                    <h2 class="fw-bold text-dark mb-2">Katalog Campaign Terbaru</h2>
                    <p class="text-muted mb-0">
                        Daftar lengkap program periklanan yang sedang berjalan beserta rincian platform dan biayanya.
                    </p>
                </div>

                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <span class="badge bg-secondary rounded-pill px-3 py-2 fs-6">
                        Total: {{ $campaigns->count() }} Data
                    </span>
                </div>
            </div>

            <div class="row g-4">
                @forelse($campaigns as $item)
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden campaign-card bg-white">

                            <img src="{{ asset('storage/' . $item->gambar) }}"
                                 class="card-img-top product-img"
                                 alt="{{ $item->nama_produk }}">

                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-dark bg-opacity-75 rounded-pill px-3 py-2 shadow-sm">
                                    {{ $item->id_campaign }}
                                </span>
                            </div>

                            <div class="card-body p-4 d-flex flex-column">
                                <h5 class="card-title fw-bold text-dark mb-3">
                                    {{ $item->nama_produk }}
                                </h5>

                                <div class="mb-4">
                                    <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
                                        <span class="text-muted">Platform</span>
                                        <span class="fw-medium text-dark">{{ $item->platform }}</span>
                                    </div>

                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Durasi</span>
                                        <span class="fw-medium text-dark">{{ $item->durasi }}</span>
                                    </div>
                                </div>

                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded-3 mb-3">
                                        <span class="text-muted small">Total Biaya</span>
                                        <span class="fs-5 fw-bold text-success">
                                            Rp {{ number_format($item->biaya, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <button type="button"
                                            class="btn btn-primary w-100 rounded-pill"
                                            data-bs-toggle="modal"
                                            data-bs-target="#detailCampaign{{ $item->id_campaign }}">
                                        Lihat Detail
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade"
                         id="detailCampaign{{ $item->id_campaign }}"
                         tabindex="-1"
                         aria-labelledby="detailCampaignLabel{{ $item->id_campaign }}"
                         aria-hidden="true">

                        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content border-0 rounded-4 overflow-hidden">

                                <div class="modal-header bg-primary text-white">
                                    <div>
                                        <h5 class="modal-title fw-bold" id="detailCampaignLabel{{ $item->id_campaign }}">
                                            Detail Campaign
                                        </h5>
                                        <small>{{ $item->id_campaign }}</small>
                                    </div>

                                    <button type="button"
                                            class="btn-close btn-close-white"
                                            data-bs-dismiss="modal"
                                            aria-label="Tutup"></button>
                                </div>

                                <div class="modal-body p-4">
                                    <div class="row g-4">
                                        <div class="col-md-5">
                                            <img src="{{ asset('storage/' . $item->gambar) }}"
                                                 class="img-fluid rounded-4 detail-img shadow-sm"
                                                 alt="{{ $item->nama_produk }}">
                                        </div>

                                        <div class="col-md-7">
                                            <h4 class="fw-bold text-dark mb-3">
                                                {{ $item->nama_produk }}
                                            </h4>

                                            <div class="list-group list-group-flush mb-4">
                                                <div class="list-group-item px-0 d-flex justify-content-between">
                                                    <span class="text-muted">ID Campaign</span>
                                                    <strong>{{ $item->id_campaign }}</strong>
                                                </div>

                                                <div class="list-group-item px-0 d-flex justify-content-between">
                                                    <span class="text-muted">Nama Produk</span>
                                                    <strong>{{ $item->nama_produk }}</strong>
                                                </div>

                                                <div class="list-group-item px-0 d-flex justify-content-between">
                                                    <span class="text-muted">Platform</span>
                                                    <strong>{{ $item->platform }}</strong>
                                                </div>

                                                <div class="list-group-item px-0 d-flex justify-content-between">
                                                    <span class="text-muted">Durasi</span>
                                                    <strong>{{ $item->durasi }}</strong>
                                                </div>

                                                <div class="list-group-item px-0 d-flex justify-content-between">
                                                    <span class="text-muted">Total Biaya</span>
                                                    <strong class="text-success">
                                                        Rp {{ number_format($item->biaya, 0, ',', '.') }}
                                                    </strong>
                                                </div>
                                            </div>

                                            @isset($item->deskripsi)
                                                <div class="bg-light rounded-3 p-3">
                                                    <h6 class="fw-bold mb-2">Deskripsi</h6>
                                                    <p class="text-muted mb-0">{{ $item->deskripsi }}</p>
                                                </div>
                                            @endisset
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button"
                                            class="btn btn-secondary rounded-pill px-4"
                                            data-bs-dismiss="modal">
                                        Tutup
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center py-5 border-0 shadow-sm rounded-4 bg-white" role="alert">
                            <h4 class="alert-heading fw-bold mb-3">Belum Ada Data</h4>
                            <p class="mb-0 text-muted">
                                Belum ada satupun data campaign iklan yang ditambahkan ke dalam sistem.
                            </p>

                            @auth
                                <hr class="my-4">
                                <a href="{{ route('admin.campaigns.create') }}" class="btn btn-primary rounded-pill">
                                    Tambah Data Sekarang
                                </a>
                            @endauth
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    <section id="tentang-kami" class="py-5 bg-white">
        <div class="container py-5 mt-3">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 mb-lg-0">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80"
                             alt="Tentang Developer"
                             class="img-fluid rounded-4 shadow">

                        <div class="position-absolute bottom-0 end-0 translate-middle-y me-n4 d-none d-lg-block">
                            <div class="bg-primary text-white rounded-3 p-4 shadow-lg text-center">
                                <h3 class="fw-bold mb-0">100%</h3>
                                <small class="text-white-50">Dedikasi</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 offset-lg-1">
                    <span class="text-primary fw-bold text-uppercase small" style="letter-spacing: 2px;">
                        Tentang Developer
                    </span>

                    <h2 class="fw-bold text-dark mt-2 mb-4">
                        Membangun Sistem dengan Presisi & Ketelitian
                    </h2>

                    <p class="text-muted fs-5 mb-4">
                        Aplikasi <strong>AdCampaign</strong> ini dirancang dengan komitmen untuk menyajikan data periklanan secara transparan dan mudah dikelola melalui antarmuka modern.
                    </p>

                    <p class="text-muted mb-4" style="line-height: 1.8;">
                        Sebagai Full-Stack Developer, saya percaya bahwa membangun website yang berkualitas membutuhkan keseimbangan antara arsitektur backend yang tangguh dan estetika frontend yang memanjakan mata.
                    </p>

                    <p class="text-muted">
                        Perhatian mendalam terhadap detail-detail fundamental inilah yang selalu saya bawa ke dalam setiap baris kode proyek pengembangan web.
                    </p>

                    <div class="mt-5 d-flex align-items-center">
                        <img src="https://ui-avatars.com/api/?name=Sultan+Miftahun+Naja&background=0d6efd&color=fff&rounded=true"
                             width="50"
                             class="rounded-circle shadow-sm me-3"
                             alt="Avatar">

                        <div>
                            <h6 class="fw-bold mb-0">Sultan Miftahun Naja</h6>
                            <small class="text-muted">Lead Developer</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-light border-top py-4 mt-auto">
        <div class="container text-center text-muted small">
            &copy; 2026 Aplikasi Data Campaign.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
