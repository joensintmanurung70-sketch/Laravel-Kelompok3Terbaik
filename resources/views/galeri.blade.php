 <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Desa Tomok Induk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --hijau-desa: #1b8a5a; }
        body { background-color: #f4f7f6; font-family: sans-serif; }
        .navbar-custom { background-color: var(--hijau-desa); }
        .gallery-card { 
            border: none; 
            border-radius: 12px; 
            overflow: hidden; 
            transition: 0.3s; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
            background: white;
            height: 100%; /* Menyamakan tinggi card */
        }
        .gallery-card:hover { transform: translateY(-5px); }
        .gallery-img { height: 220px; object-fit: cover; width: 100%; background-color: #ddd; }
        .category-badge { 
            position: absolute; 
            top: 10px; 
            left: 10px; 
            background: var(--hijau-desa); 
            color: white; 
            padding: 5px 12px; 
            border-radius: 20px; 
            font-size: 0.8rem;
            z-index: 10;
        }
        .card-content { padding: 15px; margin-top: 5px; }
        .footer { background: white; padding: 20px 0; border-top: 1px solid #dee2e6; margin-top: 50px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom p-3 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">DESA TOMOK INDUK</a>
        <div class="ms-auto">
            <a href="/" class="btn btn-sm btn-outline-light">Kembali ke Beranda</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-success" style="color: #1b8a5a !important;">Galeri Desa Tomok</h2>
        <p class="text-muted">Dokumentasi kegiatan, budaya, dan pesona alam Samosir di Desa Tomok Induk.</p>
        <hr class="mx-auto" style="width: 100px; border: 2px solid var(--hijau-desa); opacity: 1;">
    </div>

     <div class="row g-4">
        <!-- Item 1: Budaya -->
      <div class="col-md-4">
    <div class="gallery-card position-relative">
        <span class="category-badge">Budaya</span>
        <img src="{{ asset('images/sigale.jpeg') }}" class="gallery-img" alt="sigale-gale">
        <div class="card-content">
            <h6 class="fw-bold mb-1">Patung Sigale-gale</h6>
            <p class="text-muted small mb-0">Atraksi budaya tari tradisional yang menjadi ikon wisata Tomok.</p>
        </div>
    </div>
</div>

        <!-- Item 2: Sejarah -->
        <div class="col-md-4">
            <div class="gallery-card position-relative">
                <span class="category-badge">Sejarah</span>
                <img src="{{ asset('images/makam.jpeg') }}" class="gallery-img" alt="Makam Raja">
                <div class="card-content">
                    <h6 class="fw-bold mb-1">Makam Raja Sidabutar</h6>
                    <p class="text-muted small mb-0">Situs sejarah makam kuno yang terbuat dari batu utuh tanpa sambungan.</p>
                </div>
            </div>
        </div>

        <!-- Item 3: Wisata -->
        <div class="col-md-4">
            <div class="gallery-card position-relative">
                <span class="category-badge">Wisata</span>
                <img src="{{ asset('images/toba.jpeg') }}" class="gallery-img" alt="Danau Toba">
                <div class="card-content">
                    <h6 class="fw-bold mb-1">Pemandangan Danau Toba</h6>
                    <p class="text-muted small mb-0">Keindahan Danau Toba yang terlihat langsung dari pesisir Desa Tomok.</p>
                </div>
            </div>
        </div>

        <!-- Item 4: Kegiatan -->
        <div class="col-md-4">
            <div class="gallery-card position-relative">
                <span class="category-badge">Kegiatan</span>
                <img src="{{ asset('images/pasar.jpeg') }}" class="gallery-img" alt="Pasar Tomok">
                <div class="card-content">
                    <h6 class="fw-bold mb-1">Pasar Tradisional Tomok</h6>
                    <p class="text-muted small mb-0">Pusat kerajinan tangan dan oleh-oleh khas Samosir.</p>
                </div>
            </div>
        </div>

        <!-- Item 5: Pembangunan -->
        <div class="col-md-4">
            <div class="gallery-card position-relative">
                <span class="category-badge">Pembangunan</span>
                <img src="{{ asset('images/pembangunan.jpeg') }}" class="gallery-img" alt="Pembangunan">
                <div class="card-content">
                    <h6 class="fw-bold mb-1">Pembangunan Desa</h6>
                    <p class="text-muted small mb-0">Dokumentasi peningkatan infrastruktur demi kesejahteraan masyarakat.</p>
                </div>
            </div>
        </div>
    </div>

    