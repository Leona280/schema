<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('isi');
            $table->dateTime('tanggal');
            $table->string('tingkat_penting')->default('Biasa'); // Penting | Sedang | Biasa
            $table->json('sasaran_kelas')->nullable();            // null = semua kelas
            $table->string('lampiran')->nullable();
            $table->foreignId('id_pembuat')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('jadwal', function (Blueprint $table) {
            $table->id();
            $table->string('hari');
            $table->string('jam_mulai', 5);   // HH:MM
            $table->string('jam_selesai', 5);
            $table->string('mata_pelajaran');
            $table->string('kelas');           // mis. "X RPL"
            $table->string('ruang')->nullable();
            $table->foreignId('id_guru')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['kelas', 'hari']);
        });

        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->string('pesan');
            $table->string('kelas')->nullable(); // null = semua kelas
            $table->timestamps();

            $table->index('kelas');
        });

        Schema::create('riwayat_perubahan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pengguna')->nullable()->constrained('users')->nullOnDelete();
            $table->string('jenis_data'); // Jadwal | Pengumuman
            $table->string('aksi');       // Menambah | Mengubah | Menghapus
            $table->text('detail');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_perubahan');
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('jadwal');
        Schema::dropIfExists('pengumuman');
    }
};
