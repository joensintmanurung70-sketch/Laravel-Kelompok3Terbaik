<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; // Penting untuk urusan file

class BeritaController extends Controller
{
    public function index()
    {
        $berita = DB::table('berita')->get();
        return view('halaman_berita', compact('berita'));
    }

    // Fungsi untuk memproses simpan data (Poin 2 Tugas)
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'judul' => 'required',
            'isi' => 'required',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 2. Proses upload gambar ke folder storage/app/public/berita
        if ($request->hasFile('gambar')) {
            $namaGambar = $request->file('gambar')->store('berita', 'public');
        }

        // 3. Simpan data ke tabel 'berita' di phpMyAdmin 
        DB::table('berita')->insert([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'gambar' => $namaGambar ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Kembali ke halaman sebelumnya dengan pesan sukses
        return back()->with('success', 'Berita dan Gambar berhasil disimpan ke database!');
    }
}