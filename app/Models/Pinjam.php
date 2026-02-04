<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Pinjam extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'buku_id',
        'user_id',
        'status',
        'tanggal_pinjam',
        'jatuh_tempo',
        'returned_at',
    ];

    protected $casts = [
    'tanggal_pinjam' => 'date',
    'jatuh_tempo' => 'date',
    'returned_at' => 'date',
];

    public function buku()
    {
        return $this->belongsTo(Buku::class)->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function getSisaHariAttribute()
    {
        if (!$this->jatuh_tempo) return null;
        $today = Carbon::today();
        $jatuhTempo = Carbon::parse($this->jatuh_tempo);
        return $today->diffInDays($jatuhTempo, false);
    }
}
