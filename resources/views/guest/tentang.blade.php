@extends('layouts.guest')

@section('title', 'Tentang Kami')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="sidebar-widget p-5">
            <h1 class="article-title mb-4">Tentang Blog Kami</h1>
            
            <div class="article-content">
                <p>
                    <strong>Blog Kami</strong> adalah platform berbagi pengetahuan seputar teknologi, 
                    pemrograman, dan pengembangan web. Didirikan dengan tujuan untuk membantu 
                    para pemula maupun profesional dalam memperdalam wawasan di bidang teknologi informasi.
                </p>
                
                <p>
                    Melalui blog ini, kami menyajikan artikel-artikel berkualitas yang mencakup 
                    berbagai topik seperti <strong>Laravel, Bootstrap, JavaScript, Database</strong>, 
                    serta tips dan trik produktivitas kerja.
                </p>

                <h3 class="mt-4 mb-3" style="font-weight: 700; color: #1e293b;">Visi Kami</h3>
                <p>
                    Menjadi sumber referensi terpercaya bagi para pengembang web di Indonesia 
                    dalam mempelajari teknologi terbaru dan best practices dalam pemrograman.
                </p>

                <h3 class="mt-4 mb-3" style="font-weight: 700; color: #1e293b;">Misi Kami</h3>
                <ul style="line-height: 2; color: #475569;">
                    <li>Menyajikan konten edukatif yang mudah dipahami</li>
                    <li>Membantu developer pemula memulai perjalanan coding mereka</li>
                    <li>Membangun komunitas belajar yang saling mendukung</li>
                    <li>Update informasi teknologi terkini secara berkala</li>
                </ul>

                <h3 class="mt-4 mb-3" style="font-weight: 700; color: #1e293b;">Tim Penulis</h3>
                <p>
                    Artikel di blog ini ditulis oleh para praktisi dan pengajar yang berpengalaman 
                    di bidang pengembangan web. Setiap artikel melalui proses review untuk 
                    memastikan kualitas dan akurasi informasi.
                </p>

                <div class="mt-4 pt-4 border-top">
                    <h5 style="font-weight: 700; color: #1e293b;">Hubungi Kami</h5>
                    <p class="mb-1">📧 Email: ahmadreski2712@blogkami.com</p>
                    <p class="mb-1"> Website: www.blogkami.com</p>
                </div>
            </div>

            <div class="mt-5 pt-4 border-top">
                <a href="{{ route('guest.index') }}" class="btn-baca">
                    ← Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection