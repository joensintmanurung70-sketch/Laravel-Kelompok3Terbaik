<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GuestController extends Controller
{
    public function home()
    {
        $beritanya = DB::table('berita')->orderBy('id', 'desc')->get();
        return view('welcome', compact('beritanya'));
    }

    public function berita()
    {
        // Mengambil semua berita untuk halaman daftar berita
        $semua_berita = DB::table('berita')->orderBy('id', 'desc')->get();
        return view('berita', compact('semua_berita'));
    }

    public function kontak()
    {
        return view('kontak');
    }

    public function profil()
    {
        return view('profil_desa');
    }

    public function index()
{
    // Mengambil data visi misi untuk bagian 'Sekilas Tentang Desa'
    $profil = \DB::table('profil')->first();

    // Mengambil data pengumuman terbaru 
    $pengumuman = \DB::table('pengumuman')->orderBy('tanggal', 'desc')->get();

    return view('welcome', compact('profil', 'pengumuman'));
}
}