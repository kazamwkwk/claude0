<?php

namespace App\Support;

use App\Models\Pakaian;
use Illuminate\Support\Collection;

/**
 * Keranjang belanja yang disimpan di session: [pakaian_id => jumlah]
 */
class Cart
{
    private const KEY = 'cart';

    public static function raw(): array
    {
        return session(self::KEY, []);
    }

    public static function add(int $pakaianId, int $jumlah = 1): void
    {
        $cart = self::raw();
        $cart[$pakaianId] = ($cart[$pakaianId] ?? 0) + $jumlah;
        session([self::KEY => $cart]);
    }

    public static function set(int $pakaianId, int $jumlah): void
    {
        $cart = self::raw();

        if ($jumlah <= 0) {
            unset($cart[$pakaianId]);
        } else {
            $cart[$pakaianId] = $jumlah;
        }

        session([self::KEY => $cart]);
    }

    public static function remove(int $pakaianId): void
    {
        $cart = self::raw();
        unset($cart[$pakaianId]);
        session([self::KEY => $cart]);
    }

    public static function clear(): void
    {
        session()->forget(self::KEY);
    }

    public static function quantity(int $pakaianId): int
    {
        return (int) (self::raw()[$pakaianId] ?? 0);
    }

    public static function count(): int
    {
        return (int) array_sum(self::raw());
    }

    /**
     * @return Collection<int, array{pakaian: Pakaian, jumlah: int, subtotal: int}>
     */
    public static function items(): Collection
    {
        $cart = self::raw();

        if (empty($cart)) {
            return collect();
        }

        $pakaian = Pakaian::with('kategori')
            ->whereIn('pakaian_id', array_keys($cart))
            ->get()
            ->keyBy('pakaian_id');

        return collect($cart)
            ->filter(fn ($jumlah, $id) => $pakaian->has($id))
            ->map(fn ($jumlah, $id) => [
                'pakaian' => $pakaian[$id],
                'jumlah' => (int) $jumlah,
                'subtotal' => $pakaian[$id]->pakaian_harga * (int) $jumlah,
            ])
            ->values();
    }

    public static function total(): int
    {
        return (int) self::items()->sum('subtotal');
    }
}
