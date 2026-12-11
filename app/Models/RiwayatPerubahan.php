<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPerubahan extends Model
{
    protected $table = 'riwayat_perubahan';

    protected $fillable = ['id_pengguna', 'jenis_data', 'aksi', 'detail'];

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }

    public static function catat(string $jenis, string $aksi, string $detail): void
    {
        static::create([
            'id_pengguna' => auth()->id(),
            'jenis_data' => $jenis,
            'aksi' => $aksi,
            'detail' => $detail,
        ]);
    }
}
