<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pengumuman->judul }} - Detail Pengumuman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/daftar-pengumuman" class="text-success text-decoration-none">Pengumuman</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Detail</li>
                        </ol>
                    </nav>

                    <h1 class="display-6 fw-bold text-dark mb-3">{{ $pengumuman->judul }}</h1>
                    
                    <div class="d-flex align-items-center text-muted mb-4 small">
                        <span class="me-3"><i class="bi bi-calendar"></i> {{ \Carbon\Carbon::parse($pengumuman->tanggal)->format('d F Y') }}</span>
                        <span><i class="bi bi-person"></i> Admin Desa</span>
                    </div>

                    <hr>

                    <div class="content mt-4 lh-lg text-secondary" style="font-size: 1.1rem; white-space: pre-line;">
                        {{ $pengumuman->isi }}
                    </div>

                    <div class="mt-5 border-top pt-4">
                        <a href="/daftar-pengumuman" class="btn btn-outline-success rounded-pill px-4">
                            Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>