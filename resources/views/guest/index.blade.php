@extends('layouts.guest')

@section('title', 'Beranda')

@section('content')
<div class="row">
    <!-- Bagian Kiri: List Artikel -->
    <div class="col-lg-8">
        @forelse ($artikels as $item)
            <div class="article-card">
                @if($item->gambar)
    @if(str_starts_with($item->gambar, 'http'))
        <img src="{{ $item->gambar }}" class="article-img" alt="{{ $item->judul }}">
    @else
        <img src="{{ asset('storage/' . $item->gambar) }}" class="article-img" alt="{{ $item->judul }}">
    @endif
@else
    <img src="https://placehold.co/800x400/1e293b/ffffff?text={{ urlencode($item->judul) }}" 
         class="article-img" alt="{{ $item->judul }}">
@endif
                
                <div class="card-body p-4">
                    <span class="badge-kategori">{{ $item->kategoriArtikel->nama_kategori ?? 'Umum' }}</span>
                    
                    <h2 class="article-title">
                        <a href="{{ route('guest.show', $item->slug) }}">
                            {{ $item->judul }}
                        </a>
                    </h2>
                    
                    <div class="author-info">
                        <div class="author-avatar">
                            {{ substr($item->penulis->nama ?? 'A', 0, 1) }}
                        </div>
                        <div>
                            <div class="author-name">{{ $item->penulis->nama ?? 'Anonim' }}</div>
                            <div class="article-meta">{{ $item->created_at->format('d F Y') }}</div>
                        </div>
                    </div>
                    
                    <p class="article-excerpt">
                        {{ Str::limit(strip_tags($item->konten), 200) }}
                    </p>
                    
                    <a href="{{ route('guest.show', $item->slug) }}" class="btn-baca">
                        Baca Selengkapnya →
                    </a>
                </div>
            </div>
        @empty
            <div class="alert alert-info" role="alert">
                Belum ada artikel yang tersedia saat ini.
            </div>
        @endforelse
    </div>

    <!-- Bagian Kanan: Sidebar -->
    <div class="col-lg-4">
        <div class="sidebar-widget">
            <h5 class="sidebar-title">Kategori Artikel</h5>
            <ul class="kategori-list">
                <li>
                    <a href="{{ route('guest.index') }}" 
                       class="kategori-item {{ !request()->has('kategori') ? 'active' : '' }}">
                        <span>Semua Artikel</span>
                        <span class="kategori-count">{{ \App\Models\Artikel::where('status', 'publish')->count() }}</span>
                    </a>
                </li>
                @foreach ($kategoris as $kategori)
                    <li>
                        <a href="{{ route('guest.index', ['kategori' => $kategori->id]) }}" 
                           class="kategori-item {{ request('kategori') == $kategori->id ? 'active' : '' }}">
                            <span>{{ $kategori->nama_kategori }}</span>
                            <span class="kategori-count">
                                {{ $kategori->artikels()->where('status', 'publish')->count() }}
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection