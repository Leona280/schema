<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $fillable = ['pesan', 'kelas'];

    public function scopeUntukKelas($query, string $kelas)
    {
        return $query->where(function ($w) use ($kelas) {
            $w->whereNull('kelas')->orWhere('kelas', $kelas);
        });
    }

    /** Kirim ke satu kelas, beberapa kelas, atau semua kelas (null / array kosong). */
    public static function kirim(string $pesan, array|string|null $kelas = null): void
    {
        $target = $kelas === null || $kelas === [] ? [null] : (array) $kelas;
        foreach ($target as $k) {
            static::create(['pesan' => $pesan, 'kelas' => $k]);
        }
    }
}
