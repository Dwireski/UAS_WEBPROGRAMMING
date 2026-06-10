@extends('layouts.guest')

@section('title', 'Tambah Artikel Baru')

@section('content')
<div class="row">
    <div class="col-lg-10 mx-auto">
        <!-- Header -->
        <div class="mb-4">
            <h1 class="display-5 fw-bold" style="color: #1e293b;">Tambah Artikel Baru</h1>
            <p class="text-muted">Isi form di bawah untuk membuat artikel baru</p>
        </div>

        <!-- Alert Success -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Form -->
        <div class="sidebar-widget p-4">
            <form action="{{ route('guest.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Judul Artikel -->
                <div class="mb-4">
                    <label for="judul" class="form-label fw-bold">Judul Artikel <span class="text-danger">*</span></label>
                    <input type="text" 
                           class="form-control @error('judul') is-invalid @enderror" 
                           id="judul" 
                           name="judul" 
                           value="{{ old('judul') }}" 
                           placeholder="Masukkan judul artikel"
                           required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Kategori & Penulis (Row) -->
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label for="kategori_artikel_id" class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                        <select class="form-select @error('kategori_artikel_id') is-invalid @enderror" 
                                id="kategori_artikel_id" 
                                name="kategori_artikel_id" 
                                required>
                            <option value="">Pilih Kategori</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_artikel_id') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_artikel_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label for="penulis_id" class="form-label fw-bold">Penulis <span class="text-danger">*</span></label>
                        <select class="form-select @error('penulis_id') is-invalid @enderror" 
                                id="penulis_id" 
                                name="penulis_id" 
                                required>
                            <option value="">Pilih Penulis</option>
                            @foreach($penulis as $p)
                                <option value="{{ $p->id }}" {{ old('penulis_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('penulis_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Upload Gambar -->
                <div class="mb-4">
                    <label for="gambar" class="form-label fw-bold">Gambar Artikel</label>
                    <input type="file" 
                           class="form-control @error('gambar') is-invalid @enderror" 
                           id="gambar" 
                           name="gambar" 
                           accept="image/*">
                    <div class="form-text">Format: JPG, PNG, GIF. Maksimal 2MB (opsional)</div>
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    
                    <!-- Preview Gambar -->
                    <div id="imagePreview" class="mt-3" style="display: none;">
                        <img id="preview" src="" alt="Preview" style="max-width: 300px; border-radius: 8px;">
                    </div>
                </div>

                <!-- Konten Artikel -->
                <div class="mb-4">
                    <label for="konten" class="form-label fw-bold">Konten Artikel <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('konten') is-invalid @enderror" 
                              id="konten" 
                              name="konten" 
                              rows="10" 
                              placeholder="Tulis konten artikel di sini... (boleh menggunakan HTML)"
                              required>{{ old('konten') }}</textarea>
                    <div class="form-text">Anda bisa menggunakan tag HTML seperti &lt;p&gt;, &lt;h2&gt;, &lt;strong&gt;, dll.</div>
                    @error('konten')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                    <div class="form-check">
                        <input class="form-check-input" 
                               type="radio" 
                               name="status" 
                               id="statusPublish" 
                               value="publish" 
                               {{ old('status', 'publish') == 'publish' ? 'checked' : '' }} 
                               required>
                        <label class="form-check-label" for="statusPublish">
                            Publish (Langsung tampil di website)
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" 
                               type="radio" 
                               name="status" 
                               id="statusDraft" 
                               value="draft" 
                               {{ old('status') == 'draft' ? 'checked' : '' }}>
                        <label class="form-check-label" for="statusDraft">
                            Draft (Simpan sebagai draft, tidak tampil)
                        </label>
                    </div>
                </div>

                <!-- Tombol Action -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn-baca">
                        <i class="bi bi-save"></i> Simpan Artikel
                    </button>
                    <a href="{{ route('guest.artikel') }}" class="btn btn-outline-secondary">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script untuk Preview Gambar -->
<script>
document.getElementById('gambar').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        document.getElementById('imagePreview').style.display = 'none';
    }
});
</script>
@endsection