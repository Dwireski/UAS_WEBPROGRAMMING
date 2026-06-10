@extends('layouts.guest')

@section('title', $kategori->nama_kategori)

@section('content')
<!-- Header Kategori -->
<div class="row mb-5">
    <div class="col-12">
        <div class="text-center py-5" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); border-radius: 12px; color: white;">
            <h1 class="display-4 fw-bold mb-3">{{ $kategori->nama_kategori }}</h1>
            <p class="lead mb-0">
                Menampilkan {{ $artikels->total() }} artikel dalam kategori ini
            </p>
        </div>
    </div>
</div>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ route('guest.index') }}" style="color: var(--success); text-decoration: none;">Beranda</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('guest.artikel') }}" style="color: var(--success); text-decoration: none;">Artikel</a>
        </li>
        <li class="breadcrumb-item active" style="color: var(--gray-500);">{{ $kategori->nama_kategori }}</li>
    </ol>
</nav>

<div class="row">
    <!-- List Artikel Kategori -->
    <div class="col-lg-8">
        @forelse ($artikels as $item)
            <div class="article-card mb-4">
                <div class="row g-0">
                    <div class="col-md-4">
                        @if($item->gambar)
                            @if(str_starts_with($item->gambar, 'http'))
                                <img src="{{ $item->gambar }}" class="article-img" alt="{{ $item->judul }}" style="height: 100%; min-height: 200px; object-fit: cover;">
                            @else
                                <img src="{{ asset('storage/' . $item->gambar) }}" class="article-img" alt="{{ $item->judul }}" style="height: 100%; min-height: 200px; object-fit: cover;">
                            @endif
                        @else
                            <img src="https://placehold.co/400x300/1e293b/ffffff?text={{ urlencode($item->judul) }}" 
                                 class="article-img" alt="{{ $item->judul }}" style="height: 100%; min-height: 200px; object-fit: cover;">
                        @endif
                    </div>
                    <div class="col-md-8">
                        <div class="card-body p-4">
                            <span class="badge-kategori">{{ $item->kategoriArtikel->nama_kategori }}</span>
                            
                            <h2 class="article-title" style="font-size: 1.3rem;">
                                <a href="{{ route('guest.show', $item->slug) }}">
                                    {{ $item->judul }}
                                </a>
                            </h2>
                            
                            <div class="author-info mb-3">
                                <div class="author-avatar" style="width: 32px; height: 32px; font-size: 0.85rem;">
                                    {{ substr($item->penulis->nama ?? 'A', 0, 1) }}
                                </div>
                                <div>
                                    <div class="author-name" style="font-size: 0.9rem;">{{ $item->penulis->nama ?? 'Anonim' }}</div>
                                    <div class="article-meta" style="font-size: 0.8rem;">{{ $item->created_at->format('d F Y') }}</div>
                                </div>
                            </div>
                            
                            <p class="article-excerpt">
                                {{ Str::limit(strip_tags($item->konten), 150) }}
                            </p>
                            
                            <a href="{{ route('guest.show', $item->slug) }}" class="btn-baca">
                                Baca Selengkapnya →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-info">
                Belum ada artikel dalam kategori ini.
            </div>
        @endforelse

        <!-- Pagination -->
        <div class="mt-4">
            {{ $artikels->links() }}
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <div class="sidebar-widget">
            <h5 class="sidebar-title">Kategori Lainnya</h5>
            <ul class="kategori-list">
                @foreach ($kategoris as $kat)
                    @if($kat->id != $kategori->id)
                        <li>
                            <a href="{{ route('guest.kategori', $kat->slug) }}" class="kategori-item">
                                <span>{{ $kat->nama_kategori }}</span>
                                <span class="kategori-count">
                                    {{ $kat->artikels()->where('status', 'publish')->count() }}
                                </span>
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>

        <div class="sidebar-widget">
            <h5 class="sidebar-title">Artikel Terbaru</h5>
            @foreach (\App\Models\Artikel::where('status', 'publish')->latest()->take(5)->get() as $recent)
                <div class="artikel-terkait-item">
                    @if($recent->gambar)
                        @if(str_starts_with($recent->gambar, 'http'))
                            <img src="{{ $recent->gambar }}" class="artikel-terkait-img" alt="{{ $recent->judul }}">
                        @else
                            <img src="{{ asset('storage/' . $recent->gambar) }}" class="artikel-terkait-img" alt="{{ $recent->judul }}">
                        @endif
                    @else
                        <img src="https://placehold.co/80x60/e2e8f0/64748b?text=Img" class="artikel-terkait-img" alt="{{ $recent->judul }}">
                    @endif
                    <div>
                        <div class="artikel-terkait-title">{{ Str::limit($recent->judul, 40) }}</div>
                        <div class="artikel-terkait-date">{{ $recent->created_at->format('d M Y') }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection