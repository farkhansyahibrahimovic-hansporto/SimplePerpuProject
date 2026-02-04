<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kategori extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tema_kategori',
    ];

    public function bukus()
    {
        return $this->belongsToMany(
            Buku::class,
            'buku_kategori',  
            'kategori_id',     
            'buku_id'          
        );
    }
}
