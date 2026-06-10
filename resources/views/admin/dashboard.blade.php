@extends('admin.layout')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Welcome Banner -->
<div class="card mb-4" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); border: none; color: white;">
    <div class="card-body p-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 class="mb-2" style="font-weight: 700;">Selamat Datang, {{ auth()->user()->name }}! 👋</h2>
                <p class="mb-0" style="opacity: 0.9;">Kelola konten blog Anda dengan mudah dan efisien.</p>
            </div>
            <div class="col-md-4 text-end">
                <i class="bi bi-graph-up-arrow" style="font-size: 4rem; opacity: 0.3;"></i>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="bi bi-file-earmark-text-fill"></i>
            </div>
            <div>
                <div class="stat-value">{{ $totalArtikel }}</div>
                <div class="stat-label">Total Artikel</div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon green">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div>
                <div class="stat-value">{{ $artikelPublish }}</div>
                <div class="stat-label">Artikel Publish</div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon yellow">
                <i class="bi bi-file-earmark-fill"></i>
            </div>
            <div>
                <div class="stat-value">{{ $artikelDraft }}</div>
                <div class="stat-label">Artikel Draft</div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon purple">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <div class="stat-value">{{ $totalPenulis }}</div>
                <div class="stat-label">Total Penulis</div>
            </div>
        </div>
    </div>
</div>

<!-- Artikel Terbaru -->
<div class="table-card">
    <div class="table-header">
        <h3 class="table-title">
            <i class="bi bi-clock-history"></i> Artikel Terbaru
        </h3>
        <a href="{{ route('admin.artikel.index') }}" class="btn btn-sm btn-primary">
            Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($artikelTerbaru as $artikel)
                    <tr>
                        <td>
                            <strong style="color: var(--gray-800);">{{ Str::limit($artikel->judul, 50) }}</strong>
                        </td>
                        <td>{{ $artikel->penulis->nama ?? '-' }}</td>
                        <td>
                            <span class="badge" style="background: var(--primary-light); color: var(--primary); padding: 0.35rem 0.7rem; border-radius: 6px;">
                                {{ $artikel->kategoriArtikel->nama_kategori ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge-status {{ $artikel->status == 'publish' ? 'badge-publish' : 'badge-draft' }}">
                                {{ ucfirst($artikel->status) }}
                            </span>
                        </td>
                        <td class="text-muted">{{ $artikel->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada artikel
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection