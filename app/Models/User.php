<?php

namespace App\Models;

use App\Mail\ForgotPasswordMail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Mail;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Pinjam;
use App\Models\UnbanRequest;
use App\Models\Notification;

class User extends Authenticatable
{
    use HasApiTokens,
        HasFactory,
        HasProfilePhoto,
        Notifiable,
        TwoFactorAuthenticatable,
        SoftDeletes;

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

    public function sendPasswordResetNotification($token)
    {
        $resetUrl = url(route('password.reset', [
            'token' => $token,
            'email' => $this->email,
        ], false));

        Mail::to($this->email)
            ->queue(
                (new ForgotPasswordMail($resetUrl))
                    ->onQueue('high')
            );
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
        $now = now();

        if (!$this->hasOverduePinjam()) {
            if ($this->is_banned || $this->banned_until) {
                $this->forceFill([
                    'is_banned' => false,
                    'banned_until' => null,
                ])->save();
            }
            return;
        }

        if ($this->is_banned && $this->banned_until && $now->lte($this->banned_until)) {
            return;
        }

        $this->forceFill([
            'is_banned' => true,
            'banned_until' => $now->addDays(7),
        ])->save();
    }

    public function canAccess(): bool
    {
        $this->updateBanStatus();
        return !$this->is_banned;
    }

    public function unbanRequests()
    {
        return $this->hasMany(UnbanRequest::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}
