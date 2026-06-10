<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Artikel extends Model {
    protected $table = 'artikel';
    protected $fillable = ['judul', 'slug', 'konten', 'gambar', 'penulis_id', 'kategori_artikel_id', 'status'];
    
    public function penulis(): BelongsTo { return $this->belongsTo(Penulis::class, 'penulis_id'); }
    public function kategoriArtikel(): BelongsTo { return $this->belongsTo(KategoriArtikel::class, 'kategori_artikel_id'); }
}