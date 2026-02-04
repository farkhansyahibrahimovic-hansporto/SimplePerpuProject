<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Buku extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'judul',
        'nama_penulis',
        'deskripsi',
        'stok',
        'gambar_buku',
        'gambar_penulis',
    ];

    public function kategoris()
    {
        return $this->belongsToMany(
            Kategori::class,
            'buku_kategori',
            'buku_id',
            'kategori_id'
        )->withTrashed();
    }

    public function pinjams()
    {
        return $this->hasMany(Pinjam::class);
    }
}
