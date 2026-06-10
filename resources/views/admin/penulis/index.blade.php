@extends('admin.layout')

@section('title', 'Manajemen Penulis')
@section('page-title', 'Manajemen Penulis')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Daftar Penulis</h2>
    <a href="{{ route('admin.penulis.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Penulis
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="table-card">
    <div class="table-body">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Bio</th>
                    <th>Total Artikel</th>
                    <th width="200">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penulis as $index => $p)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $p->nama }}</strong></td>
                        <td>{{ $p->email }}</td>
                        <td>{{ Str::limit($p->bio, 50) ?? '-' }}</td>
                        <td>
                            <span class="badge bg-info">{{ $p->artikels()->count() }}</span>
                        </td>
                        <td>
                            <a href="{{ route('admin.penulis.edit', $p->id) }}" 
                               class="btn btn-sm btn-warning btn-action">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('admin.penulis.destroy', $p->id) }}" 
                                  method="POST" 
                                  style="display: inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus penulis ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger btn-action">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada penulis
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection