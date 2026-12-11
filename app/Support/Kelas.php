<?php

namespace App\Support;

class Kelas
{
    /** Semua kelas, mis. "X RPL", "XI AKL", "XII DKV". */
    public static function semua(): array
    {
        $daftar = [];
        foreach (config('sekolah.jurusan') as $kode => $_) {
            foreach (config('sekolah.tingkat') as $tingkat) {
                $daftar[] = "$tingkat $kode";
            }
        }
        return $daftar;
    }

    public static function slug(string $kelas): string
    {
        return str_replace(' ', '-', $kelas);
    }

    /** "X-RPL" -> "X RPL"; null jika kelas tidak ada. */
    public static function dariSlug(string $slug): ?string
    {
        $kelas = str_replace('-', ' ', $slug);
        return in_array($kelas, self::semua(), true) ? $kelas : null;
    }
}
