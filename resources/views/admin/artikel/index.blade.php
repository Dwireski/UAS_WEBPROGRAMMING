@extends('admin.layout')

@section('title', 'Manajemen Artikel')
@section('page-title', 'Manajemen Artikel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1" style="font-weight: 700; color: var(--gray-800);">Daftar Artikel</h2>
        <p class="text-muted mb-0">Kelola semua artikel blog Anda</p>
    </div>
    <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle-fill"></i> Tambah Artikel
    </a>
</div>

<div class="table-card">
    <div class="table-header">
        <h3 class="table-title">
            <i class="bi bi-file-earmark-text"></i> Semua Artikel
            <span class="badge bg-primary ms-2">{{ $artikels->count() }}</span>
        </h3>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th width="50">#</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($artikels as $index => $artikel)
                    <tr>
                        <td class="text-muted">{{ $index + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 50px; height: 50px; border-radius: 10px; overflow: hidden; background: var(--gray-100); flex-shrink: 0;">
                                    @if($artikel->gambar)
                                        @if(str_starts_with($artikel->gambar, 'http'))
                                            <img src="{{ $artikel->gambar }}" style="width: 100%; height: 100%; object-fit: cover;" alt="{{ $artikel->judul }}">
                                        @else
                                            <img src="{{ asset('storage/' . $artikel->gambar) }}" style="width: 100%; height: 100%; object-fit: cover;" alt="{{ $artikel->judul }}">
                                        @endif
                                    @else
                                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: var(--gray-400);">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <strong style="color: var(--gray-800);">{{ Str::limit($artikel->judul, 40) }}</strong>
                                    <div class="text-muted small mt-1">
                                        <i class="bi bi-link-45deg"></i> {{ $artikel->slug }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width: 28px; height: 28px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), #8b5cf6); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 600;">
                                    {{ strtoupper(substr($artikel->penulis->nama ?? 'A', 0, 1)) }}
                                </div>
                                <span>{{ $artikel->penulis->nama ?? '-' }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge" style="background: var(--primary-light); color: var(--primary); padding: 0.4rem 0.75rem; border-radius: 6px;">
                                {{ $artikel->kategoriArtikel->nama_kategori ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge-status {{ $artikel->status == 'publish' ? 'badge-publish' : 'badge-draft' }}">
                                {{ ucfirst($artikel->status) }}
                            </span>
                        </td>
                        <td class="text-muted">
                            <i class="bi bi-calendar3"></i> {{ $artikel->created_at->format('d M Y') }}
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.artikel.edit', $artikel->id) }}" 
                                   class="btn btn-sm btn-warning btn-action" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form action="{{ route('admin.artikel.destroy', $artikel->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger btn-action" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: var(--gray-300);"></i>
                            <p class="text-muted mt-2 mb-0">Belum ada artikel</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection