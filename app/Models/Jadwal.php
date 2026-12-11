<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal';

    protected $fillable = ['hari', 'jam_mulai', 'jam_selesai', 'mata_pelajaran', 'kelas', 'ruang', 'id_guru'];

    public function guru()
    {
        return $this->belongsTo(User::class, 'id_guru');
    }

    public static function menit(string $jam): int
    {
        [$j, $m] = array_map('intval', explode(':', $jam));
        return $j * 60 + $m;
    }

    /** Posisi atas blok di grid (px). */
    public function getPosisiAtasAttribute(): float
    {
        $g = config('sekolah.grid');
        return (self::menit($this->jam_mulai) - $g['mulai'] * 60) / 60 * $g['tinggi_jam'];
    }

    /** Tinggi blok di grid (px). */
    public function getTinggiAttribute(): float
    {
        $g = config('sekolah.grid');
        return (self::menit($this->jam_selesai) - self::menit($this->jam_mulai)) / 60 * $g['tinggi_jam'];
    }

    /** [latar, garis tepi] — tetap sama untuk mata pelajaran yang sama. */
    public function getWarnaAttribute(): array
    {
        $palet = config('sekolah.warna_mapel');
        return $palet[crc32($this->mata_pelajaran) % count($palet)];
    }

    public function getRentangAttribute(): string
    {
        return str_replace(':', '.', $this->jam_mulai) . ' - ' . str_replace(':', '.', $this->jam_selesai);
    }

    /** Selesai | Sedang Berlangsung | Belum Mulai (hanya bermakna untuk jadwal hari ini). */
    public function statusSaatIni(): string
    {
        $sekarang = now()->hour * 60 + now()->minute;
        if ($sekarang >= self::menit($this->jam_selesai)) return 'Selesai';
        if ($sekarang >= self::menit($this->jam_mulai)) return 'Sedang Berlangsung';
        return 'Belum Mulai';
    }

    /** Jadwal lain yang bentrok (kelas sama atau guru sama) pada hari & jam yang sama. */
    public static function bentrok(array $data, ?int $kecuali = null)
    {
        return static::query()
            ->where('hari', $data['hari'])
            ->when($kecuali, fn ($q) => $q->where('id', '!=', $kecuali))
            ->where(function ($q) use ($data) {
                $q->where('kelas', $data['kelas']);
                if (!empty($data['id_guru'])) {
                    $q->orWhere('id_guru', $data['id_guru']);
                }
            })
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->first();
    }
}
