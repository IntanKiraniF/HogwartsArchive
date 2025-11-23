<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $category = Category::first();

        if ($admin && $category) {
            Post::updateOrCreate(
                ['slug' => 'contoh-berita'],
                [
                    'user_id' => $admin->id,
                    'category_id' => $category->id,
                    'title' => 'Contoh Berita Sekolah',
                    'slug' => 'contoh-berita',
                    'excerpt' => 'Ini adalah contoh berita untuk galeri sekolah.',
                    'content' => 'Konten lengkap berita sekolah ditampilkan di sini...',
                    'thumbnail' => null,
                ]
            );
        }
    }
}
