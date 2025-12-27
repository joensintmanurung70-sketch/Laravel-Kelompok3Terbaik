<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuestController extends Controller
{
    // Tambahkan fungsi ini
    public function home()
    {
        return view('welcome'); 
    }
    public function kontak()
{
    return view('kontak'); 
}

    public function profil()
    {
        return view('profil'); 
    }

}