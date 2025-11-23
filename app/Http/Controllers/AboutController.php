<?php

namespace App\Http\Controllers;

use App\Models\About;

class AboutController extends Controller
{
    /**
     * Tampilkan halaman About (publik)
     */
    public function index()
    {
        $about = About::getActive();

        // Jika tidak ada data aktif, coba ambil data pertama
        if (!$about) {
            $about = About::first();
        }

        // Jika masih tidak ada data, buat data default dengan tema Hogwarts
        if (!$about) {
            $about = $this->createHogwartsAbout();
        }

        return view('about.index', compact('about'));
    }

    /**
     * Buat data About default dengan tema Hogwarts
     */
    private function createHogwartsAbout()
    {
        return About::create([
            'title' => 'Sekolah Sihir Hogwarts',
            'description' => 'Selamat datang di Sekolah Sihir Hogwarts, tempat dimana keajaiban pendidikan bertemu dengan teknologi modern. Seperti Hogwarts yang legendaris, sekolah kami adalah tempat dimana setiap siswa dapat menemukan dan mengembangkan "sihir" mereka - bakat unik yang akan membawa mereka meraih kesuksesan.

Dengan empat jurusan unggulan yang mewakili empat asrama Hogwarts - Gryffindor (Keberanian dalam Bisnis), Ravenclaw (Kecerdasan Teknologi), Hufflepuff (Dedikasi Seni), dan Slytherin (Ambisi Kepemimpinan) - kami mempersiapkan para "penyihir muda" untuk menghadapi tantangan dunia modern.

Fasilitas kami yang seperti kastil megah dilengkapi dengan "ruang ramuan" (laboratorium), "perpustakaan ajaib" (digital library), dan "lapangan Quidditch" (area olahraga) yang akan membuat pengalaman belajar menjadi tak terlupakan.',

            'vision' => 'Menjadi "Hogwarts" di dunia nyata - sekolah sihir yang melahirkan penyihir-penyihir muda berkompeten, berkarakter mulia, dan mampu menciptakan keajaiban dalam hidup mereka serta masyarakat.',

            'mission' => 'Mengajarkan "mantra-mantra" pengetahuan dan keterampilan yang akan memberdayakan siswa untuk menciptakan keajaiban di bidangnya masing-masing.

Menanamkan nilai-nilai keberanian, kecerdasan, kesetiaan, dan ambisi yang sehat seperti nilai-nilai empat asrama Hogwarts.

Menciptakan lingkungan belajar yang magis, inspiratif, dan penuh petualangan intelektual.

Mempersiapkan "lulusan penyihir" yang siap menggunakan "sihir" mereka untuk membangun dunia yang lebih baik.

Mengembangkan "ramuan" inovasi dalam pendidikan yang memadukan tradisi dan modernitas.',

            'contact_info' => [
                'address' => '🏰 Platform 9¾, Jl. Diagon Alley No. 1, Netherland Magical District, Jawa Barat 43217',
                'phone' => '📞 0263-MAGIC-01 (0263-624421)',
                'email' => '🦉 owl-post@hogwarts.magic.id',
                'website' => '⚡ https://hogwarts.magic.id',
                'headmaster' => '🧙‍♂️ Prof. Albus Setiawan Dumbledore',
                'motto' => '✨ "Draco Dormiens Nunquam Titillandus" - Jangan Ganggu Naga yang Sedang Tidur',
                'houses' => [
                    'Gryffindor' => '🦁 Jurusan Bisnis & Kewirausahaan (Berani Berinovasi)',
                    'Ravenclaw' => '🦅 Jurusan Teknologi & Komputer (Cerdas Berkreasi)', 
                    'Hufflepuff' => '🦡 Jurusan Seni & Desain (Setia Berkarya)',
                    'Slytherin' => '🐍 Jurusan Manajemen & Kepemimpinan (Ambisius Berprestasi)'
                ]
            ],
            'is_active' => true
        ]);
    }

    /**
     * Ambil data About aktif untuk ditampilkan di homepage
     */
    public function getForHome(): ?About
    {
        return About::getActive();
    }

    /**
     * Method khusus untuk mendapatkan informasi asrama/jurusan
     */
    public function getHousesInfo()
    {
        $about = $this->getAboutData();
        
        if ($about && isset($about->contact_info['houses'])) {
            return $about->contact_info['houses'];
        }

        // Default houses jika tidak ada data
        return [
            'Gryffindor' => '🦁 Jurusan Bisnis & Kewirausahaan - Untuk jiwa-jiwa berani yang siap menghadapi tantangan dunia bisnis',
            'Ravenclaw' => '🦅 Jurusan Teknologi & Komputer - Bagi mereka yang haus akan pengetahuan dan inovasi teknologi',
            'Hufflepuff' => '🦡 Jurusan Seni & Desain - Untuk yang setia pada keindahan dan dedikasi berkarya',
            'Slytherin' => '🐍 Jurusan Manajemen & Kepemimpinan - Bagi yang memiliki ambisi tinggi dan jiwa kepemimpinan'
        ];
    }

    /**
     * Method helper untuk mendapatkan data about
     */
    private function getAboutData()
    {
        $about = About::getActive();
        
        if (!$about) {
            $about = About::first();
        }

        if (!$about) {
            $about = $this->createHogwartsAbout();
        }

        return $about;
    }
}