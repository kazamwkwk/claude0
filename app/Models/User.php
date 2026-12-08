<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'user';

    protected $primaryKey = 'user_id';

    public $timestamps = false;

    protected $fillable = [
        'user_username',
        'user_password',
        'user_fullname',
        'user_email',
        'user_nohp',
        'user_alamat',
        'user_profil_url',
        'user_level',
    ];

    protected $hidden = [
        'user_password',
    ];

    protected function casts(): array
    {
        return [
            'user_password' => 'hashed',
        ];
    }

    /**
     * Kolom password pada PDM bernama user_password.
     */
    public function getAuthPassword(): string
    {
        return $this->user_password;
    }

    public function getAuthPasswordName(): string
    {
        return 'user_password';
    }

    /**
     * PDM tidak memiliki kolom remember_token, jadi fitur "remember me" dinonaktifkan.
     */
    public function getRememberTokenName(): string
    {
        return '';
    }

    public function isAdmin(): bool
    {
        return $this->user_level === 'Admin';
    }

    protected function profilSrc(): Attribute
    {
        return Attribute::get(fn () => Media::url($this->user_profil_url, 'images/placeholder-profil.svg'));
    }

    public function metodePembayaran(): HasMany
    {
        return $this->hasMany(MetodePembayaran::class, 'metode_pembayaran_user_id', 'user_id');
    }

    public function pembelian(): HasMany
    {
        return $this->hasMany(Pembelian::class, 'pembelian_user_id', 'user_id');
    }
}
