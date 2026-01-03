<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengumumanController extends Controller
{
    // Halaman list pengumuman untuk Admin
    public function index()
    {
        $pengumuman = DB::table('pengumuman')->orderBy('id', 'desc')->get();
        return view('pengumuman', compact('pengumuman'));
    }

    // Proses simpan pengumuman baru
public function store(Request $request)
{
    // Pastikan nama tabel 'pengumuman' sesuai dengan di phpMyAdmin
    DB::table('pengumuman')->insert([
        'judul' => $request->judul,
        'tanggal' => $request->tanggal,
        'isi' => $request->isi,
        'created_at' => now(),
    ]);

    return redirect()->back()->with('success', 'Pengumuman berhasil disimpan!');
}

public function daftar_pengumuman()
{
    // Mengambil semua data pengumuman dari database
    $pengumuman = \DB::table('pengumuman')->orderBy('tanggal', 'desc')->get();
    
    // Mengembalikan view khusus untuk warga 
    return view('halaman_pengumuman', compact('pengumuman'));
}

// Method untuk menampilkan halaman edit
public function edit($id)
{
    $pengumuman = DB::table('pengumuman')->where('id', $id)->first();
    return view('admin.edit_pengumuman', compact('pengumuman'));
}

// Method untuk memproses update data
public function update(Request $request, $id)
{
    DB::table('pengumuman')->where('id', $id)->update([
        'judul' => $request->judul,
        'tanggal' => $request->tanggal,
        'isi' => $request->isi,
    ]);
    return redirect('/pengumuman')->with('success', 'Pengumuman berhasil diperbarui!');
}

// Method untuk menghapus data
public function destroy($id)
{
    DB::table('pengumuman')->where('id', $id)->delete();
    return redirect('/pengumuman')->with('success', 'Pengumuman berhasil dihapus!');
}

    public function show($id)
{
    // Mengambil satu data pengumuman berdasarkan ID
    $pengumuman = \DB::table('pengumuman')->where('id', $id)->first();

    // Jika data tidak ditemukan, kembali ke halaman daftar
    if (!$pengumuman) {
        return redirect()->route('pengumuman.guest')->with('error', 'Pengumuman tidak ditemukan');
    }

    return view('halaman_detail_pengumuman', compact('pengumuman'));
}
}