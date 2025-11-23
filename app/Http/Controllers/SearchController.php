<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Gallery;
use App\Models\Jurusan;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = trim($request->input('q', ''));
        $scope = $request->input('scope');

        if ($query === '') {
            return redirect()->back();
        }

        // Inisialisasi koleksi kosong
        $posts = collect();
        $galleries = collect();
        $jurusans = collect();

        // Jika scope kosong, berarti global: cari di semua
        if (!$scope || $scope === 'posts') {
            // Cari Post (berita) berdasarkan judul, konten, atau nama kategori
            $posts = Post::with(['category'])
                ->where(function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                      ->orWhere('content', 'like', "%{$query}%")
                      ->orWhereHas('category', function ($cq) use ($query) {
                          $cq->where('name', 'like', "%{$query}%");
                      });
                })
                ->get();
        }

        if (!$scope || $scope === 'galleries') {
            // Cari Gallery berdasarkan judul, deskripsi, atau nama kategori
            $galleries = Gallery::with(['category'])
                ->where('status', 'active')
                ->where(function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%")
                      ->orWhereHas('category', function ($cq) use ($query) {
                          $cq->where('name', 'like', "%{$query}%");
                      });
                })
                ->get();
        }

        if (!$scope || $scope === 'jurusans') {
            // Cari Jurusan berdasarkan nama, deskripsi, atau nama kategori
            $jurusans = Jurusan::with(['category'])
                ->where(function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%")
                      ->orWhereHas('category', function ($cq) use ($query) {
                          $cq->where('name', 'like', "%{$query}%");
                      });
                })
                ->get();
        }

        return view('search.results', compact('query', 'posts', 'galleries', 'jurusans'));
    }
}
