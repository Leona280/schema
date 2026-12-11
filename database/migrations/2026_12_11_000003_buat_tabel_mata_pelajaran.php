<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mata_pelajaran', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            $table->timestamps();
        });

        // Ambil nama mata pelajaran yang sudah dipakai di jadwal agar data lama tidak hilang.
        foreach (DB::table('jadwal')->distinct()->pluck('mata_pelajaran') as $nama) {
            DB::table('mata_pelajaran')->insert(['nama' => $nama, 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mata_pelajaran');
    }
};
