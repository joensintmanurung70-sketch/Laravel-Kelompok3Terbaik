<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Berita;

class BeritaController extends Controller
{
public function index()
{
    $beritas = \App\Models\Berita::all();

    
    return view('berita', compact('beritas'));
}

    // Fungsi simpan data (Point 2 Tugas)
    public function store(Request $request)
    {
        $request->validate([
            'judul'  => 'required',
            'isi'    => 'required',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $namaGambar = $request->file('gambar')->store('berita', 'public');
        }

        DB::table('berita')->insert([
            'judul'      => $request->judul,
            'isi'        => $request->isi,
            'gambar'     => $namaGambar ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Berita dan gambar berhasil disimpan!');
    }
}
