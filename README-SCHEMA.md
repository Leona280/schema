# Schema — Sistem Jadwal & Pengumuman Digital Sekolah (Laravel)

Dibuat dari desain Figma dan alur FigJam "database sistem sklh".
Berisi file aplikasi yang ditimpa/ditambahkan ke project Laravel 11 atau 12 yang baru.

## Pasang

```bash
composer create-project laravel/laravel schema
cd schema
# salin isi zip ini ke folder project (pilih "timpa" jika ditanya):
#   app/  config/  database/  resources/  routes/
```

1. **Zona waktu & bahasa.** Di `config/app.php` ubah `'timezone' => 'UTC'` menjadi `'Asia/Makassar'`.
   Di `.env` isi `APP_LOCALE=id`.
2. **Database.** Bawaan Laravel memakai SQLite, jadi langsung jalan. Untuk MySQL, atur `DB_*` di `.env`.
3. Jalankan:

```bash
php artisan migrate --seed
php artisan storage:link      # agar lampiran pengumuman bisa dibuka
php artisan serve
```

Buka http://127.0.0.1:8000

## Akun contoh (kata sandi semua: `password`)

| Peran | Login |
|-------|-------|
| Admin | `admin@schema.test` (atau nama `Alex`) |
| Guru  | `marufah@schema.test`, `rusma@…`, `azizah@…`, `edy@…`, `elia@…`, `bambang@…` |

Siswa dan orang tua tidak perlu akun: pilih peran → jurusan → kelas. Data contoh tersedia untuk kelas **X RPL**.

## Alur yang diterapkan (dari FigJam)

- Pilih peran → siswa/ortu: jurusan → kelas → jadwal & pengumuman. Guru/admin: login → dasbor.
- Dasbor: jadwal mengajar hari ini (Selesai / Sedang Berlangsung / Belum Mulai), kelola pengumuman, kelola jadwal, riwayat perubahan.
- Validasi data: judul/isi wajib, jam selesai harus setelah jam mulai, jadwal yang bentrok (kelas atau guru sama) ditolak.
- Setiap tambah/ubah/hapus tercatat di **Riwayat Perubahan**.
- Notifikasi otomatis jika perubahan penting: pengumuman bertingkat "Penting", dan setiap tambah/ubah/hapus jadwal.
- Notifikasi bisa ditandai sudah dibaca. Karena siswa/ortu tidak punya akun, status "sudah dibaca" disimpan per browser (sesi).

## Catatan

- Tailwind dan Alpine dimuat lewat CDN supaya tidak perlu build. Untuk produksi, pasang Tailwind lewat Vite.
- Logo: simpan export dari Figma sebagai `public/images/logo.svg`; tampil otomatis. Tanpa itu dipakai teks "Schema".
- Belum dibuat: "Planner pribadi" siswa (disebut di landing page Figma, tidak ada di alur FigJam).
