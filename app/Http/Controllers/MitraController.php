<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MitraController extends Controller
{
    public function showRegister()
    {
        return view('posts.register');
    }

    public function processRegister(Request $request)
    {
        // Nanti isi logika penyimpanan data mitra ke database di sini
        return redirect()->route('index')->with('success', 'Pendaftaran berhasil!');
    }
}