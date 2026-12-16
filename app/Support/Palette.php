<?php

namespace App\Support;

/**
 * Daftar warna & bahan untuk form produk, plus pengurai teks warna.
 *
 * Warna disimpan sebagai satu teks di kolom clothes.color, dipisah koma, tiap warna berbentuk
 * "Nama #hex" (contoh: "Hitam #111111, Navy #1e3a8a"). Data lama yang cuma "Black" atau
 * "rgb(10, 20, 30)" tetap terbaca (tanpa kode hex, teksnya dipakai apa adanya).
 */
class Palette
{
    /** Pilihan warna cepat di form (nama => hex). */
    public const COLORS = [
        'Hitam'     => '#111111',
        'Putih'     => '#f5f5f5',
        'Abu-abu'   => '#8a8a8a',
        'Navy'      => '#1e3a8a',
        'Biru'      => '#2147f0',
        'Merah'     => '#e11d2e',
        'Maroon'    => '#7f1d1d',
        'Hijau'     => '#15803d',
        'Olive'     => '#6b705c',
        'Kuning'    => '#facc15',
        'Oranye'    => '#f97316',
        'Pink'      => '#f472b6',
        'Ungu'      => '#7c3aed',
        'Coklat'    => '#7c4a2d',
        'Cream'     => '#f3e9d2',
    ];

    /** Pilihan bahan, dikelompokkan supaya gampang dicari. */
    public const MATERIALS = [
        'Katun (kaos harian)' => [
            'Cotton Combed 20s',
            'Cotton Combed 24s',
            'Cotton Combed 30s',
            'Cotton Carded 20s',
            'Cotton Bamboo',
        ],
        'Hangat (hoodie, sweater, jaket)' => [
            'Fleece',
            'French Terry',
            'Baby Terry',
        ],
        'Olahraga & ringan' => [
            'Polyester Dry-Fit',
            'Polyester Microfiber',
            'Nylon Taslan',
        ],
        'Bahan lain' => [
            'Lacoste Pique',
            'Rayon',
            'Linen',
            'Denim',
            'Canvas',
            'Satin',
        ],
    ];

    /** Pilihan "tulis sendiri" di dropdown bahan. */
    public const OTHER = '__other';

    /** @return list<string> semua nama bahan yang ada di dropdown */
    public static function materialNames(): array
    {
        return array_merge(...array_values(self::MATERIALS));
    }

    /**
     * Pecah teks warna jadi daftar [name, hex, css]. Koma di dalam kurung (rgb(1, 2, 3)) tidak
     * dianggap pemisah. `css` aman dipakai di atribut style: teksnya sudah divalidasi saat disimpan.
     *
     * @return list<array{name: string, hex: ?string, css: string}>
     */
    public static function parse(?string $value): array
    {
        $value = trim((string) $value);
        if ($value === '') {
            return [];
        }

        $items = [];
        foreach (preg_split('/,(?![^()]*\))/', $value) as $token) {
            $token = trim($token);
            if ($token === '') {
                continue;
            }

            if (preg_match('/^(.*?)\s*(#[0-9a-fA-F]{3,8})$/u', $token, $m)) {
                $name = $m[1] !== '' ? $m[1] : $m[2];
                $items[] = ['name' => $name, 'hex' => $m[2], 'css' => $m[2]];
            } else {
                $items[] = ['name' => $token, 'hex' => null, 'css' => $token];
            }
        }

        return $items;
    }

    /** Gabungkan daftar "Nama #hex" dari form jadi satu teks untuk disimpan. */
    public static function serialize(array $colors): string
    {
        return implode(', ', array_values(array_filter(array_map(
            fn($color) => trim((string) $color),
            $colors
        ), fn($color) => $color !== '')));
    }
}