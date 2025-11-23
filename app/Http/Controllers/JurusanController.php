<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    /**
     * Tampilkan daftar semua jurusan sebagai halaman list
     */
    public function index()
    {
        // Ambil semua jurusan untuk ditampilkan sebagai list
        $jurusans = Jurusan::with('category')->get();

        // Tampilkan view list jurusan
        return view('jurusan.index', compact('jurusans'));
    }

    /**
     * Display the specified jurusan by SLUG
     */
    public function show($slug)
    {
        // Cari jurusan berdasarkan SLUG (bukan ID)
        $jurusan = Jurusan::with('category')
                          ->where('slug', $slug)
                          ->firstOrFail();
        
        // Ambil semua jurusan untuk navigasi (jika diperlukan)
        $jurusanList = Jurusan::with('category')->get();
        
        return view('jurusan.show', compact('jurusan', 'jurusanList'));
    }
}