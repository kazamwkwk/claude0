<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Pembelian extends Model
{
    protected $table = 'pembelian';

    protected $primaryKey = 'pembelian_id';

    public $timestamps = false;

    protected $fillable = [
        'pembelian_user_id',
        'pembelian_metode_pembayaran_id',
        'pembelian_tanggal',
        'pembelian_total_harga',
        'pembelian_status',
    ];

    public const MENUNGGU = 'Menunggu Konfirmasi';

    public const DIPROSES = 'Diproses';

    public const DIKIRIM = 'Dikirim';

    public const SELESAI = 'Selesai';

    public const BATAL = 'Dibatalkan';

    public const STATUS = [self::MENUNGGU, self::DIPROSES, self::DIKIRIM, self::SELESAI, self::BATAL];

    protected $attributes = ['pembelian_status' => self::MENUNGGU];

    /** Status berikutnya yang boleh dipilih admin. */
    public function pilihanAdmin(): array
    {
        return match ($this->pembelian_status) {
            self::MENUNGGU => [self::DIPROSES, self::BATAL],
            self::DIPROSES => [self::DIKIRIM, self::BATAL],
            default => [],
        };
    }

    /** Pindah status. Pembatalan mengembalikan stok. Gagal jika status sudah berubah. */
    public function ubahStatus(array $dari, string $ke): bool
    {
        return DB::transaction(function () use ($dari, $ke) {
            $baris = self::lockForUpdate()->find($this->pembelian_id);

            if (! $baris || ! in_array($baris->pembelian_status, $dari, true)) {
                return false;
            }

            if ($ke === self::BATAL) {
                foreach ($baris->detail as $detail) {
                    Pakaian::where('pakaian_id', $detail->pembelian_detail_pakaian_id)
                        ->increment('pakaian_stok', $detail->pembelian_detail_jumlah);
                }
            }

            $baris->update(['pembelian_status' => $ke]);
            $this->pembelian_status = $ke;

            return true;
        });
    }

    /** Dihitung sebagai pendapatan: sudah selesai, atau non-COD yang sudah dikonfirmasi. */
    public function scopePendapatan(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->where('pembelian_status', self::SELESAI)
                ->orWhere(function (Builder $q) {
                    $q->whereIn('pembelian_status', [self::DIPROSES, self::DIKIRIM])
                        ->whereHas('metodePembayaran', fn ($m) => $m->where('metode_pembayaran_jenis', '!=', 'COD'));
                });
        });
    }

    protected function casts(): array
    {
        return [
            'pembelian_tanggal' => 'datetime',
            'pembelian_total_harga' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembelian_user_id', 'user_id');
    }

    public function metodePembayaran(): BelongsTo
    {
        return $this->belongsTo(MetodePembayaran::class, 'pembelian_metode_pembayaran_id', 'metode_pembayaran_id');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(PembelianDetail::class, 'pembelian_detail_pembelian_id', 'pembelian_id');
    }
}
