<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MetodePembayaran extends Model
{
    public const JENIS = ['DANA', 'OVO', 'BCA', 'COD'];

    protected $table = 'metode_pembayaran';

    protected $primaryKey = 'metode_pembayaran_id';

    public $timestamps = false;

    protected $fillable = [
        'metode_pembayaran_user_id',
        'metode_pembayaran_jenis',
        'metode_pembayaran_nomor',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'metode_pembayaran_user_id', 'user_id');
    }

    public function pembelian(): HasMany
    {
        return $this->hasMany(Pembelian::class, 'pembelian_metode_pembayaran_id', 'metode_pembayaran_id');
    }

    public function getLabelAttribute(): string
    {
        return $this->metode_pembayaran_jenis === 'COD'
            ? 'COD (Bayar di tempat)'
            : $this->metode_pembayaran_jenis.' - '.$this->metode_pembayaran_nomor;
    }
}
