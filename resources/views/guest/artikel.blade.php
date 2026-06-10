@extends('layouts.guest')

@section('title', 'Semua Artikel')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5 fw-bold mb-3" style="color: #1e293b;">Semua Artikel</h1>
        <p class="text-muted">Temukan artikel menarik seputar teknologi dan pemrograman</p>
    </div>
</div>

<div class="row">
    <!-- Sidebar Kategori -->
    <div class="col-lg-4 mb-4">
        <div class="sidebar-widget">
            <h5 class="sidebar-title">Kategori</h5>
            <ul class="kategori-list">
                <li>
                    <a href="{{ route('guest.artikel') }}" 
                       class="kategori-item {{ !request()->has('kategori') ? 'active' : '' }}">
                        <span>Semua Artikel</span>
                        <span class="kategori-count">{{ \App\Models\Artikel::where('status', 'publish')->count() }}</span>
                    </a>
                </li>
                @foreach ($kategoris as $kategori)
                    <li>
                        <a href="{{ route('guest.artikel', ['kategori' => $kategori->id]) }}" 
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

    <!-- Grid Artikel -->
    <div class="col-lg-8">
        <div class="row">
            @forelse ($artikels as $item)
                <div class="col-md-6 mb-4">
                    <div class="article-card h-100">
                        <!-- Gambar dengan logika yang benar -->
                        @if($item->gambar)
                            @if(str_starts_with($item->gambar, 'http'))
                                <!-- Gambar dari URL eksternal (Unsplash) -->
                                <img src="{{ $item->gambar }}" class="article-img" alt="{{ $item->judul }}" style="height: 200px;">
                            @else
                                <!-- Gambar dari storage lokal -->
                                <img src="{{ asset('storage/' . $item->gambar) }}" class="article-img" alt="{{ $item->judul }}" style="height: 200px;">
                            @endif
                        @else
                            <!-- Placeholder jika tidak ada gambar -->
                            <img src="https://placehold.co/600x200/1e293b/ffffff?text={{ urlencode($item->judul) }}" 
                                 class="article-img" alt="{{ $item->judul }}" style="height: 200px;">
                        @endif
                        
                        <div class="card-body p-3">
                            <span class="badge-kategori">{{ $item->kategoriArtikel->nama_kategori ?? 'Umum' }}</span>
                            
                            <h3 class="article-title" style="font-size: 1.1rem;">
                                <a href="{{ route('guest.show', $item->slug) }}">
                                    {{ Str::limit($item->judul, 50) }}
                                </a>
                            </h3>
                            
                            <div class="article-meta mb-2" style="font-size: 0.85rem;">
                                {{ $item->created_at->format('d F Y') }}
                            </div>
                            
                            <p class="article-excerpt" style="font-size: 0.9rem;">
                                {{ Str::limit(strip_tags($item->konten), 100) }}
                            </p>
                            
                            <a href="{{ route('guest.show', $item->slug) }}" class="btn-baca" style="padding: 0.4rem 1rem; font-size: 0.9rem;">
                                Baca →
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">
                        Belum ada artikel yang tersedia.
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $artikels->links() }}
        </div>
    </div>
</div>
@endsection