@extends('layouts.guest')

@section('title', $artikel->judul)

@section('content')
<div class="row">
    <!-- Bagian Kiri: Detail Artikel -->
    <div class="col-lg-8">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('guest.index') }}">Beranda</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('guest.index', ['kategori' => $artikel->kategori_artikel_id]) }}">
                        {{ $artikel->kategoriArtikel->nama_kategori ?? 'Kategori' }}
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    {{ Str::limit($artikel->judul, 40) }}
                </li>
            </ol>
        </nav>

        <article>
            @if($artikel->gambar)
    @if(str_starts_with($artikel->gambar, 'http'))
        <!-- Gambar dari URL eksternal (Unsplash) -->
        <img src="{{ $artikel->gambar }}" class="article-detail-img" alt="{{ $artikel->judul }}">
    @else
        <!-- Gambar dari storage lokal -->
        <img src="{{ asset('storage/' . $artikel->gambar) }}" class="article-detail-img" alt="{{ $artikel->judul }}">
    @endif
@else
    <!-- Placeholder jika tidak ada gambar -->
    <img src="https://placehold.co/800x400/1e293b/ffffff?text={{ urlencode($artikel->judul) }}" 
         class="article-detail-img" alt="{{ $artikel->judul }}">
@endif
            
            <span class="badge-kategori">{{ $artikel->kategoriArtikel->nama_kategori ?? 'Umum' }}</span>
            
            <h1 class="article-title mb-3">{{ $artikel->judul }}</h1>
            
            <div class="author-info mb-4">
                <div class="author-avatar">
                    {{ substr($artikel->penulis->nama ?? 'A', 0, 1) }}
                </div>
                <div>
                    <div class="author-name">{{ $artikel->penulis->nama ?? 'Anonim' }}</div>
                    <div class="article-meta">{{ $artikel->created_at->format('d F Y') }}</div>
                </div>
            </div>

            <div class="article-content">
                {!! $artikel->konten !!}
            </div>

            <div class="mt-5 pt-4 border-top">
                <a href="{{ route('guest.index') }}" class="btn-baca">
                    ← Kembali ke Beranda
                </a>
            </div>
        </article>
    </div>

    <!-- Bagian Kanan: Sidebar Artikel Terkait -->
    <div class="col-lg-4">
        <div class="sidebar-widget">
            <h5 class="sidebar-title">Artikel Terkait</h5>
            
            @forelse ($artikelTerkait as $related)
                <a href="{{ route('guest.show', $related->slug) }}" class="artikel-terkait-item">
                    @if($related->gambar)
                        <img src="{{ $related->gambar }}" class="artikel-terkait-img" alt="{{ $related->judul }}">
                    @else
                        <img src="https://placehold.co/80x60/e2e8f0/64748b?text=Img" 
                             class="artikel-terkait-img" alt="{{ $related->judul }}">
                    @endif
                    <div>
                        <div class="artikel-terkait-title">{{ Str::limit($related->judul, 50) }}</div>
                        <div class="artikel-terkait-date">{{ $related->created_at->format('d M Y') }}</div>
                    </div>
                </a>
            @empty
                <p class="text-muted">Tidak ada artikel lain dalam kategori ini.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection