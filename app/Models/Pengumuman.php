<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';

    protected $fillable = ['judul', 'isi', 'tanggal', 'tingkat_penting', 'sasaran_kelas', 'lampiran', 'id_pembuat'];

    protected $casts = [
        'tanggal' => 'datetime',
        'sasaran_kelas' => 'array',
    ];

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'id_pembuat');
    }

    public function scopeUntukKelas($query, string $kelas)
    {
        return $query->where(function ($w) use ($kelas) {
            $w->whereNull('sasaran_kelas')->orWhereJsonContains('sasaran_kelas', $kelas);
        });
    }

    public function getWarnaAttribute(): array
    {
        return config("sekolah.tingkat_penting.{$this->tingkat_penting}")
            ?? config('sekolah.tingkat_penting.Biasa');
    }

    public function getRingkasanAttribute(): string
    {
        return str($this->isi)->limit(190)->toString();
    }

    public function getSasaranTeksAttribute(): string
    {
        return $this->sasaran_kelas ? implode(', ', $this->sasaran_kelas) : 'Semua kelas';
    }
}
