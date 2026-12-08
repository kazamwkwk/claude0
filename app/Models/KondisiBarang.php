<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KondisiBarang extends Model
{
    protected $table = 'kondisi_barang';

    protected $primaryKey = 'kondisi_barang_id';

    public $timestamps = false;

    protected $fillable = ['kondisi_barang_nama'];

    public function pakaian(): HasMany
    {
        return $this->hasMany(Pakaian::class, 'pakaian_kondisi_barang_id', 'kondisi_barang_id');
    }
}
