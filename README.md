# Schema — Sistem Jadwal & Pengumuman Digital Sekolah

Website untuk menampilkan jadwal pelajaran dan pengumuman sekolah secara digital.
Siswa dan orang tua melihat informasi sesuai kelas, sedangkan guru dan admin mengelola datanya.


## Fitur

**Siswa dan orang tua** (tanpa login)
- Pilih peran, jurusan, dan kelas
- Jadwal pelajaran mingguan berwarna
- Daftar pengumuman, pencarian, dan halaman detail dengan lampiran
- Notifikasi perubahan jadwal dan pengumuman penting (bisa ditandai sudah dibaca)

**Guru dan admin** (login)
- Dasbor: jadwal mengajar hari ini dan riwayat perubahan
- Kelola pengumuman, jadwal, mata pelajaran, dan notifikasi
- Kelola akun guru dan admin (khusus admin)
- Validasi jadwal bentrok, dan semua perubahan tercatat di riwayat

## Teknologi

Laravel, Blade, Tailwind CSS (CDN), Alpine.js, SQLite/MySQL

## Database

| Tabel | Isi |
|---|---|
| `users` | Akun guru dan admin (kolom `peran`) |
| `pengumuman` | Judul, isi, tingkat kepentingan, sasaran kelas, lampiran |
| `jadwal` | Hari, jam, mata pelajaran, kelas, ruang, guru |
| `mata_pelajaran` | Daftar mata pelajaran |
| `notifikasi` | Pesan dan kelas tujuan |
| `riwayat_perubahan` | Catatan siapa mengubah apa dan kapan |

Struktur tabel ada di `database/migrations`, data contoh ada di `database/seeders`.
Cadangan dalam format SQL: `database/schema_tugas.sql`.

## Cara menjalankan

Syarat: PHP 8.3 atau lebih baru dan Composer. Dengan Laragon, keduanya sudah tersedia.

**Cara 1 — lewat migration (disarankan)**

```bash
composer install
copy .env.example .env        
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Lalu buka http://127.0.0.1:8000

Pengaturan opsional di `.env`: `APP_LOCALE=id`. Di `config/app.php`, ubah `'timezone'` menjadi `'Asia/Makassar'`.

**Cara 2 — lewat file SQL (MySQL)**

1. Buat database kosong di phpMyAdmin.
2. Impor file `database/schema_tugas.sql`.
3. Atur `DB_CONNECTION=mysql` dan data database di `.env`, lalu jalankan `php artisan serve`.

## Akun demo (lokal)

Kata sandi semua akun: `password`

| Peran | Login |
|---|---|
| Admin | `admin@schema.test` |
| Guru | `marufah@schema.test` (juga `rusma@`, `azizah@`, `edy@`, `elia@`, `bambang@`) |

Siswa dan orang tua tidak perlu login. Data contoh tersedia untuk kelas **X RPL**:
buka web, klik **Masuk ke Sistem**, pilih Siswa, lalu RPL, lalu X RPL.

## Alur singkat

Pilih peran → siswa/orang tua: jurusan → kelas → jadwal dan pengumuman.
Guru/admin: login → dasbor → kelola data.
