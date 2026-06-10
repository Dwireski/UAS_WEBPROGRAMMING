<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penulis extends Model {
    protected $table = 'penulis';
    protected $fillable = ['nama', 'email', 'bio'];
    public function artikels(): HasMany { return $this->hasMany(Artikel::class, 'penulis_id'); }
}