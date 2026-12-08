<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UkuranPakaian extends Model
{
    protected $table = 'ukuran_pakaian';

    protected $primaryKey = 'ukuran_pakaian_id';

    public $timestamps = false;

    protected $fillable = ['ukuran_pakaian_nama'];

    public function pakaian(): HasMany
    {
        return $this->hasMany(Pakaian::class, 'pakaian_ukuran_pakaian_id', 'ukuran_pakaian_id');
    }
}
