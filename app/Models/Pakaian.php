<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pakaian extends Model
{
    protected $table = 'pakaian';

    protected $primaryKey = 'pakaian_id';

    public $timestamps = false;

    protected $fillable = [
        'pakaian_kategori_pakaian_id',
        'pakaian_nama',
        'pakaian_harga',
        'pakaian_stok',
        'pakaian_gambar_url',
        'pakaian_ukuran_pakaian_id',
        'pakaian_kondisi_barang_id',
    ];

    protected function casts(): array
    {
        return [
            'pakaian_harga' => 'integer',
            'pakaian_stok' => 'integer',
        ];
    }

    protected function gambarSrc(): Attribute
    {
        return Attribute::get(fn () => Media::url($this->pakaian_gambar_url, 'images/placeholder-pakaian.svg'));
    }

    public function scopeCari(Builder $query, ?string $keyword): Builder
    {
        return $keyword
            ? $query->where('pakaian_nama', 'like', '%'.$keyword.'%')
            : $query;
    }

    public function scopeFilterKategori(Builder $query, $kategoriId): Builder
    {
        return $kategoriId
            ? $query->where('pakaian_kategori_pakaian_id', $kategoriId)
            : $query;
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriPakaian::class, 'pakaian_kategori_pakaian_id', 'kategori_pakaian_id');
    }

    public function ukuran(): BelongsTo
    {
        return $this->belongsTo(UkuranPakaian::class, 'pakaian_ukuran_pakaian_id', 'ukuran_pakaian_id');
    }

    public function kondisi(): BelongsTo
    {
        return $this->belongsTo(KondisiBarang::class, 'pakaian_kondisi_barang_id', 'kondisi_barang_id');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(PembelianDetail::class, 'pembelian_detail_pakaian_id', 'pakaian_id');
    }
}
