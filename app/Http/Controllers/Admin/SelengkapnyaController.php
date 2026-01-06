<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

// Nama class harus "SelengkapnyaController"
class SelengkapnyaController extends Controller
{
    public function profilBaru()
    {
        return view('admin.profil.baru'); 
    }
}