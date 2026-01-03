@extends('guest.layouts.main')

@section('title', 'Beranda')

@section('content')

<!-- ================= HERO SECTION ================= -->
<div class="p-5 mb-5 bg-success text-white rounded">
    <div class="container">
        <h1 class="display-5 fw-bold">Website Resmi Desa</h1>
        <p class="fs-5 col-md-8">
            Media informasi resmi Desa untuk menyampaikan profil, berita, pengumuman,
            dan kegiatan desa kepada masyarakat secara transparan dan akurat.
        </p>
        <a href="/profil" class="btn btn-light btn-lg mt-3">
            Profil Desa
        </a>
    </div>
</div>

<!-- ================= PROFIL SINGKAT DESA ================= -->
<section class="mb-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold text-success">Sekilas Tentang Desa</h2>
<p class="text-muted">
    {{ $profil->visi ?? 'Selamat Datang di Website Resmi Desa. Kami berkomitmen memberikan pelayanan terbaik bagi masyarakat.' }}
</p>
            <a href="/profil" class="btn btn-success btn-sm">
                Baca Selengkapnya
            </a>
        </div>
        <div class="col-md-6 text-center">
            <img src="https://via.placeholder.com/450x250"
                 class="img-fluid rounded shadow"
                 alt="Profil Desa">
        </div>
    </div>
</section>

<!-- ================= MENU INFORMASI UTAMA ================= -->
<section class="mb-5">
    <h2 class="fw-bold text-center text-success mb-4">Informasi Desa</h2>

    <div class="row g-4">
        <!-- BERITA -->
        <div class="col-md-4">
            <div class="card h-100 shadow border-0">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Berita Desa</h5>
                    <p class="card-text text-muted">
                        Informasi terbaru mengenai kegiatan dan perkembangan yang
                        terjadi di lingkungan Desa.
                    </p>
                    <a href="/berita" class="btn btn-outline-success btn-sm">
                        Lihat Berita
                    </a>
                </div>
            </div>
        </div>
        

        <!-- PENGUMUMAN -->
        <div class="col-md-4">
            <div class="card h-100 shadow border-0">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Pengumuman</h5>
                    <p class="card-text text-muted">
                        Pengumuman resmi Desa yang dapat diakses dan diunduh oleh
                        masyarakat.
                    </p>
                  <a href="{{ route('pengumuman.guest') }}" class="btn btn-outline-success">Lihat Pengumuman</a>
                </div>
            </div>
        </div>

        <!-- GALERI -->
       @foreach($beritanya as $item)
<div class="col-md-4 mb-4">
    <div class="card h-100 shadow border-0">
        <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top" alt="Gambar Berita" style="height: 200px; object-fit: cover;">
        
        <div class="card-body">
            <h5 class="card-title fw-bold">{{ $item->judul }}</h5>
            <p class="card-text text-muted">
                {{ Str::limit($item->isi, 100) }}
            </p>
            <a href="#" class="btn btn-outline-success btn-sm">Lihat Berita</a>
        </div>
    </div>
</div>
@endforeach
            <div class="card h-100 shadow border-0">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Galeri Kegiatan</h5>
                    <p class="card-text text-muted">
                        Dokumentasi kegiatan dan event yang diselenggarakan oleh Desa.
                    </p>
                    <a href="/galeri" class="btn btn-outline-success btn-sm">
                        Lihat Galeri
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= VISI & MISI ================= -->
<section class="mb-5 bg-light p-4 rounded">
    <h2 class="fw-bold text-success mb-3">Visi & Misi Desa</h2>

    <h5 class="fw-bold">Visi</h5>
    <p class="text-muted">
        Mewujudkan Desa yang maju, mandiri, dan sejahtera melalui pelayanan
        publik yang transparan dan partisipatif.
    </p>

    <h5 class="fw-bold">Misi</h5>
    <ul class="text-muted">
        <li>Meningkatkan kualitas pelayanan kepada masyarakat.</li>
        <li>Mendorong pembangunan desa yang berkelanjutan.</li>
        <li>Meningkatkan partisipasi masyarakat dalam pembangunan.</li>
    </ul>
</section>

<!-- ================= KONTAK SINGKAT ================= -->
<section class="mb-5">
    <div class="row">
        <div class="col-md-8">
            <h2 class="fw-bold text-success">Kontak Desa</h2>
            <p class="text-muted">
                Untuk informasi lebih lanjut, masyarakat dapat menghubungi
                kantor Desa melalui halaman kontak resmi.
            </p>
            <a href="/kontak" class="btn btn-success btn-sm">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>

@endsection
