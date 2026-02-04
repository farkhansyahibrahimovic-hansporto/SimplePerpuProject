<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Carbon\Carbon;
use App\Models\Pinjam;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasProfilePhoto, Notifiable, TwoFactorAuthenticatable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'nomor_hp',
        'nik',
        'alamat',
        'role',
        'is_banned',
        'banned_until',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    protected $appends = [
        'profile_photo_url',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'banned_until' => 'datetime',
        ];
    }

    public function pinjams()
    {
        return $this->hasMany(Pinjam::class);
    }

    public function hasOverduePinjam(): bool
    {
        return $this->pinjams()
            ->where('status', 'disetujui')
            ->whereNotNull('jatuh_tempo')
            ->where('jatuh_tempo', '<', now())
            ->whereNull('returned_at')
            ->exists();
    }

    public function updateBanStatus(): void
    {
        if ($this->banned_until && now()->gt($this->banned_until)) {
            $this->is_banned = false;
            $this->banned_until = null;
            $this->save();
            return;
        }

        if ($this->hasOverduePinjam()) {
            $this->is_banned = true;

            if (!$this->banned_until) {
                $this->banned_until = now()->addDays(7);
            }

            $this->save();
        }
    }

    public function canAccess(): bool
    {
        $this->updateBanStatus();
        return !$this->is_banned;
    }
}
