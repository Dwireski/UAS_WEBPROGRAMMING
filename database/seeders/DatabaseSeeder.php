<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Penulis;
use App\Models\KategoriArtikel;
use App\Models\Artikel;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

    User::create([
        'name' => 'Admin Blog',
        'email' => 'admin@blogkami.com',
        'password' => Hash::make('admin123'),
    ]);
        // 1. Buat Penulis
        $penulis1 = Penulis::create([
            'nama' => 'Budi Santoso', 
            'email' => 'budi@mail.com', 
            'bio' => 'Web Developer'
        ]);
        
        $penulis2 = Penulis::create([
            'nama' => 'Siti Aminah', 
            'email' => 'siti@mail.com', 
            'bio' => 'Tech Writer'
        ]);

        // 2. Buat Kategori
        $katTeknologi = KategoriArtikel::create([
            'nama_kategori' => 'Teknologi', 
            'slug' => 'teknologi'
        ]);
        
        $katTutorial = KategoriArtikel::create([
            'nama_kategori' => 'Tutorial', 
            'slug' => 'tutorial'
        ]);
        
        $katLifestyle = KategoriArtikel::create([
            'nama_kategori' => 'Lifestyle', 
            'slug' => 'lifestyle'
        ]);

        // 3. Buat Artikel dengan GAMBAR UNSPLASH (PASTI BERFUNGSI)
        Artikel::create([
            'judul' => 'Belajar Laravel dari Nol',
            'slug' => 'belajar-laravel-dari-nol',
            'konten' => '<p>Laravel adalah framework PHP yang sangat populer untuk membangun aplikasi web modern. Dengan Laravel, Anda bisa membuat aplikasi web yang powerful dengan cepat dan mudah.</p><p>Framework ini menyediakan berbagai fitur seperti routing, middleware, ORM (Eloquent), authentication, dan template engine Blade yang memudahkan pengembangan aplikasi.</p>',
            'gambar' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&h=400&fit=crop',
            'penulis_id' => $penulis1->id,
            'kategori_artikel_id' => $katTutorial->id,
            'status' => 'publish'
        ]);

        Artikel::create([
            'judul' => 'Tren Teknologi Tahun 2026',
            'slug' => 'tren-teknologi-2026',
            'konten' => '<p>Teknologi terus berkembang dengan pesat. Di tahun 2026, kita melihat dominasi AI, machine learning, dan cloud computing yang semakin matang.</p><p>Internet of Things (IoT) dan 5G juga semakin widespread, mengubah cara kita berinteraksi dengan teknologi sehari-hari.</p>',
            'gambar' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=800&h=400&fit=crop',
            'penulis_id' => $penulis2->id,
            'kategori_artikel_id' => $katTeknologi->id,
            'status' => 'publish'
        ]);

        Artikel::create([
            'judul' => 'Tips Produktivitas Kerja',
            'slug' => 'tips-produktivitas-kerja',
            'konten' => '<p>Produktivitas adalah kunci kesuksesan. Dengan mengelola waktu dengan baik, Anda bisa menyelesaikan lebih banyak pekerjaan dengan stres yang lebih sedikit.</p><p>Gunakan teknik seperti Pomodoro, time blocking, dan prioritization matrix untuk meningkatkan produktivitas Anda.</p>',
            'gambar' => 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=800&h=400&fit=crop',
            'penulis_id' => $penulis1->id,
            'kategori_artikel_id' => $katLifestyle->id,
            'status' => 'publish'
        ]);

        Artikel::create([
            'judul' => 'Panduan Bootstrap 5',
            'slug' => 'panduan-bootstrap-5',
            'konten' => '<p>Bootstrap 5 adalah framework CSS paling populer untuk membuat website yang responsive dan modern. Versi terbaru ini tidak lagi membutuhkan jQuery sehingga lebih ringan.</p><p>Dengan Bootstrap, Anda bisa membuat layout yang kompleks dengan cepat menggunakan grid system dan komponen-komponen yang sudah tersedia.</p>',
            'gambar' => 'https://images.unsplash.com/photo-1507721999472-8ed4421c4af2?w=800&h=400&fit=crop',
            'penulis_id' => $penulis2->id,
            'kategori_artikel_id' => $katTutorial->id,
            'status' => 'publish'
        ]);

        Artikel::create([
            'judul' => 'Membuat CRUD di Laravel',
            'slug' => 'crud-laravel',
            'konten' => '<p>CRUD (Create, Read, Update, Delete) adalah operasi dasar dalam setiap aplikasi web. Di Laravel, membuat CRUD sangat mudah dengan bantuan Eloquent ORM dan Blade template.</p><p>Dalam tutorial ini, kita akan belajar membuat aplikasi CRUD sederhana untuk mengelola data artikel.</p>',
            'gambar' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&h=400&fit=crop',
            'penulis_id' => $penulis1->id,
            'kategori_artikel_id' => $katTutorial->id,
            'status' => 'publish'
        ]);

Artikel::create([
    'judul' => 'Routing di Laravel',
    'slug' => 'routing-laravel',
    'konten' => '<p>Routing adalah cara Laravel mengarahkan request pengguna ke controller atau closure yang tepat. Laravel menyediakan sistem routing yang powerful dan fleksibel.</p><p>Anda bisa membuat route sederhana, route dengan parameter, route grouping, dan masih banyak lagi.</p>',
    'gambar' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&h=400&fit=crop',
    'penulis_id' => $penulis2->id,
    'kategori_artikel_id' => $katTutorial->id,
    'status' => 'publish'
]);
    }
}