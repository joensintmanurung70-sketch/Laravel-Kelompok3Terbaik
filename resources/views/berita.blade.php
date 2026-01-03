@extends('guest.layouts.main')

@section('title', 'Berita Desa')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold text-success mb-4">Daftar Berita Desa</h2>
    <div class="row">
        @foreach($semua_berita as $item)
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="{{ asset('storage/' . $item->gambar) }}" class="img-fluid rounded-start h-100" style="object-fit: cover;">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $item->judul }}</h5>
                            <p class="card-text">{{ Str::limit($item->isi, 120) }}</p>
                            <p class="card-text"><small class="text-muted">Diposting pada {{ $item->created_at }}</small></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection