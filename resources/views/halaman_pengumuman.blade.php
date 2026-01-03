<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .announcement-card {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s ease;
            border-left: 5px solid #198754; /* Garis hijau di samping */
        }
        .announcement-card:hover { transform: translateY(-5px); }
        .date-box {
            background-color: #e8f5e9;
            color: #198754;
            padding: 10px;
            border-radius: 10px;
            text-align: center;
            min-width: 70px;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold text-success mt-3">📢 Pengumuman Resmi Desa</h1>
        <p class="text-muted">Informasi terpercaya untuk seluruh warga desa kami.</p>
        <hr class="mx-auto bg-success" style="width: 60px; height: 3px;">
    </div>

    <div class="row justify-content-center">
        @forelse($pengumuman as $item)
            <div class="col-lg-9 mb-4">
                <div class="card announcement-card shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start mb-3">
                            <div class="date-box me-3 shadow-sm">
                                <small class="d-block text-uppercase small">Jan</small>
                                <span class="h4 fw-bold mb-0">{{ \Carbon\Carbon::parse($item->tanggal)->format('d') }}</span>
                            </div>
                            <div>
                                <h3 class="h4 fw-bold text-dark mb-1">{{ $item->judul }}</h3>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Informasi Publik</span>
                            </div>
                        </div>
                        
                        <div class="ps-md-5 mt-3">
                            <p class="text-secondary lh-lg" style="white-space: pre-line;">
                                {{ $item->isi }}
                            </p>
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <small class="text-muted"><i class="bi bi-calendar-event me-1"></i> Tahun {{ \Carbon\Carbon::parse($item->tanggal)->format('Y') }}</small>
                                <a href="{{ route('pengumuman.show', $item->id) }}" class="btn btn-sm btn-link text-success text-decoration-none fw-bold">
    Detail Selengkapnya <i class="bi bi-arrow-right"></i>
</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center">
                <p class="text-muted italic">Saat ini belum ada pengumuman terbaru.</p>
            </div>
        @endforelse
    </div>

    <div class="text-center mt-5">
        <a href="/" class="btn btn-success px-4 py-2 rounded-pill shadow">
            <i class="bi bi-house-door me-2"></i> Kembali ke Beranda
        </a>
    </div>
</div>

</body>
</html>