@extends('guest.layouts.main')

@section('title','Portal Desa Pintar')

@section('content')

<style>
/* ================== GLOBAL ================== */
:root{
    --green:#1b5e20;
    --gold:#fbc02d;
}
body{
    background:linear-gradient(-45deg,#e8f5e9,#e3f2fd,#f1f8e9);
    background-size:400% 400%;
    animation:bgMove 15s ease infinite;
    font-family:'Inter',system-ui;
}
@keyframes bgMove{
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
}

/* ================== HERO ================== */
.hero{
    background:linear-gradient(135deg,#1b5e20,#43a047);
    border-radius:30px;
    color:white;
    padding:70px;
    position:relative;
    overflow:hidden;
}
.hero::after{
    content:'';
    position:absolute;
    inset:0;
    background:url("data:image/svg+xml,%3Csvg width='80' height='80' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='40' cy='40' r='2' fill='%23ffffff'/%3E%3C/svg%3E");
    opacity:.12;
}

/* ================== CARD ================== */
.card-3d{
    border-radius:24px;
    transition:.5s;
}
.card-3d:hover{
    transform:translateY(-15px) scale(1.03);
    box-shadow:0 30px 60px rgba(0,0,0,.2);
}

/* ================== BUTTON ================== */
.btn-gold{
    background:var(--gold);
    color:var(--green);
    border-radius:50px;
    font-weight:800;
    padding:14px 36px;
}

/* ================== SCROLL ================== */
.fade{
    opacity:0;
    transform:translateY(50px);
    transition:1s;
}
.fade.show{
    opacity:1;
    transform:none;
}

/* ================== ASSISTANT ================== */
.assistant{
    position:fixed;
    bottom:20px;
    right:20px;
    width:130px;
    z-index:999;
    animation:float 4s infinite;
    cursor:pointer;
}
@keyframes float{
    0%,100%{transform:translateY(0)}
    50%{transform:translateY(-12px)}
}
.bubble{
    position:absolute;
    bottom:150px;
    background:white;
    padding:12px 16px;
    border-radius:16px;
    font-size:13px;
    box-shadow:0 15px 30px rgba(0,0,0,.2);
}
.wave{animation:wave 1.5s infinite;transform-origin:10px 10px}
@keyframes wave{
    0%{transform:rotate(0)}
    30%{transform:rotate(25deg)}
    60%{transform:rotate(-10deg)}
    100%{transform:rotate(0)}
}

/* ================== DARK MODE ================== */
body.dark{
    background:#0f172a;
    color:white;
}
body.dark .card,
body.dark .bubble{
    background:#1e293b;
    color:white;
}
</style>

<!-- HERO -->
<div class="container mt-4 fade">
    <div class="hero shadow-lg">
        <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill">
            SMART DIGITAL VILLAGE
        </span>
        <h1 class="fw-bolder mt-4">
            Portal Resmi <span class="text-warning">Desa Tomok</span>
        </h1>
        <p class="fs-4 opacity-90">
            Desa modern, transparan, dan berbasis teknologi masa depan.
        </p>
        <a href="{{ route('admin.profil.index') }}" class="btn btn-gold btn-lg mt-3">
            Jelajahi Desa 🚀
        </a>
    </div>
</div>

<!-- LAYANAN -->
<section class="container my-5 fade" id="layanan">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-success">Layanan Digital Desa</h2>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-3d p-4 text-center h-100">
                <div class="fs-1">📰</div>
                <h5 class="fw-bold">Berita Desa</h5>
                <a href="/berita" class="btn btn-outline-success rounded-pill mt-3">Buka</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-3d p-4 text-center h-100">
                <div class="fs-1">📢</div>
                <h5 class="fw-bold">Pengumuman</h5>
                <a href="{{ route('pengumuman.guest') }}" class="btn btn-outline-warning rounded-pill mt-3">Buka</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-3d p-4 text-center h-100">
                <div class="fs-1">📸</div>
                <h5 class="fw-bold">Galeri Desa</h5>
                <a href="/galeri" class="btn btn-outline-primary rounded-pill mt-3">Buka</a>
            </div>
        </div>
    </div>
</section>

<!-- ASSISTANT -->
<div class="assistant" id="assistant">
    <div class="bubble" id="bubble">👋 Selamat datang di Desa Tomok!</div>
    <svg viewBox="0 0 120 200">
        <circle cx="60" cy="35" r="22" fill="#ffccbc"/>
        <rect x="35" y="60" width="50" height="80" rx="14" fill="#2e7d32"/>
        <rect x="18" y="70" width="18" height="50" rx="8" fill="#ffccbc"/>
        <rect x="84" y="70" width="18" height="60" rx="8" fill="#ffccbc" class="wave"/>
    </svg>
</div>

<script>
// scroll anim
const obs=new IntersectionObserver(e=>e.forEach(x=>x.isIntersecting&&x.target.classList.add('show')));
document.querySelectorAll('.fade').forEach(el=>obs.observe(el));

// assistant chat
const texts=[
"👋 Selamat datang!",
"📌 Klik aku untuk layanan desa",
"🌐 Desa Tomok sudah digital!",
"🏛️ Transparan & modern"
];
let i=0;
setInterval(()=>{
    bubble.innerText=texts[i++%texts.length];
},3000);

// click assistant
assistant.onclick=()=>{
    document.getElementById('layanan').scrollIntoView({behavior:'smooth'});
};

// auto dark mode
const h=new Date().getHours();
if(h>=18||h<=5)document.body.classList.add('dark');
</script>

@endsection
