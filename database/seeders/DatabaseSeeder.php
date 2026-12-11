<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\MataPelajaran;
use App\Models\Notifikasi;
use App\Models\Pengumuman;
use App\Models\RiwayatPerubahan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create(['name' => 'Alex', 'email' => 'admin@schema.test', 'peran' => 'admin', 'password' => 'password']);

        $guru = [];
        foreach ([
            'marufah' => "Ma'rufah S.Pd",
            'rusma' => 'Rusma Hidayah S.Kom',
            'azizah' => 'Azizah S.Pd',
            'edy' => 'Edy S.Pd',
            'elia' => 'Elia S.Pd',
            'bambang' => 'Bambang Herlandi S.Kom',
        ] as $kunci => $nama) {
            $guru[$kunci] = User::create(['name' => $nama, 'email' => "$kunci@schema.test", 'peran' => 'guru', 'password' => 'password']);
        }

        // Jadwal X RPL (mengikuti desain)
        $data = [
            ['Senin',  '07:15', '09:30', 'Matematika',          'marufah'],
            ['Senin',  '10:00', '12:00', 'Basis Data',          'rusma'],
            ['Senin',  '13:00', '15:10', 'Pendidikan Pancasila', 'elia'],
            ['Selasa', '07:15', '09:30', 'Pemrograman Web',     'bambang'],
            ['Selasa', '10:00', '12:00', 'Bahasa Indonesia',    'azizah'],
            ['Selasa', '13:00', '15:10', 'Bahasa Inggris',      'edy'],
            ['Rabu',   '07:15', '09:30', 'Matematika',          'marufah'],
            ['Rabu',   '10:00', '12:00', 'Basis Data',          'rusma'],
            ['Rabu',   '13:00', '15:10', 'Bahasa Indonesia',    'azizah'],
            ['Kamis',  '07:15', '09:30', 'Bahasa Inggris',      'edy'],
            ['Kamis',  '10:00', '12:00', 'Bahasa Indonesia',    'azizah'],
            ['Kamis',  '13:00', '15:10', 'Pemrograman Web',     'bambang'],
            ['Jumat',  '07:15', '09:30', 'Pendidikan Pancasila', 'elia'],
            ['Jumat',  '10:00', '11:45', 'Pemrograman Web',     'bambang'],
        ];
        foreach ($data as [$hari, $mulai, $selesai, $mapel, $kunci]) {
            MataPelajaran::firstOrCreate(['nama' => $mapel]);
            Jadwal::create([
                'hari' => $hari, 'jam_mulai' => $mulai, 'jam_selesai' => $selesai,
                'mata_pelajaran' => $mapel, 'kelas' => 'X RPL', 'ruang' => 'Lab RPL',
                'id_guru' => $guru[$kunci]->id,
            ]);
        }

        $pengumuman = [
            ['Pengumpulan Data SLHC', 'Pengisian data siswa binaan untuk kelengkapan SLHC dikumpulkan terakhir hari Senin 21 September 2026 pukul 12.00 WITA.', '2026-09-20 08:00', 'Penting', null],
            ['Jadwal Ujian Tengah Semester', 'Ujian Tengah Semester dilaksanakan mulai 5 Oktober 2026. Kartu ujian dibagikan oleh wali kelas satu minggu sebelumnya.', '2026-09-17 09:30', 'Sedang', null],
            ['Kegiatan Jumat Bersih', 'Seluruh kelas X RPL membersihkan lingkungan kelas dan laboratorium setiap Jumat pagi sebelum jam pelajaran pertama.', '2026-09-15 10:00', 'Biasa', ['X RPL']],
            ['Pembagian Rapor Tengah Semester', 'Rapor tengah semester dibagikan kepada orang tua/wali pada hari Sabtu, 10 Oktober 2026 di kelas masing-masing.', '2026-09-10 13:00', 'Biasa', null],
        ];
        foreach ($pengumuman as [$judul, $isi, $tanggal, $tingkat, $sasaran]) {
            Pengumuman::create([
                'judul' => $judul, 'isi' => $isi, 'tanggal' => $tanggal,
                'tingkat_penting' => $tingkat, 'sasaran_kelas' => $sasaran, 'id_pembuat' => $admin->id,
            ]);
        }

        Notifikasi::kirim('Pengumuman penting: Pengumpulan Data SLHC');
        Notifikasi::kirim('Jadwal Pemrograman Web kelas X RPL diperbarui', 'X RPL');

        RiwayatPerubahan::create(['id_pengguna' => $guru['bambang']->id, 'jenis_data' => 'Jadwal', 'aksi' => 'Mengubah', 'detail' => 'Mengubah jadwal Pemrograman Web kelas X RPL (Selasa 07.15 - 09.30).']);
        RiwayatPerubahan::create(['id_pengguna' => $admin->id, 'jenis_data' => 'Pengumuman', 'aksi' => 'Menambah', 'detail' => 'Membuat pengumuman baru: "Pengumpulan Data SLHC".']);
    }
}
