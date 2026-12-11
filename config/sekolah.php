<?php

return [
    'nama' => 'Schema',
    'semester' => 'Ganjil',
    'tahun_ajaran' => '2026/2027',

    'tingkat' => ['X', 'XI', 'XII'],
    'hari' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'],

    // kode => nama, warna kotak (latar, teks)
    'jurusan' => [
        'RPL' => ['nama' => 'Rekayasa Perangkat Lunak', 'latar' => '#bddaf2', 'teks' => '#3f86b8'],
        'AKL' => ['nama' => 'Akuntansi',                'latar' => '#dcd3f7', 'teks' => '#8a72d8'],
        'MP'  => ['nama' => 'Manajemen Perkantoran',    'latar' => '#f9dfe8', 'teks' => '#e07a9c'],
        'TKJ' => ['nama' => 'Teknik Komputer & Jaringan', 'latar' => '#fdf0c4', 'teks' => '#b8a15a'],
        'LPb' => ['nama' => 'Layanan Perbankan',        'latar' => '#dff3ec', 'teks' => '#7cc0a2'],
        'PM'  => ['nama' => 'Pemasaran',                'latar' => '#fde6d8', 'teks' => '#b88565'],
        'DKV' => ['nama' => 'Desain Komunikasi Visual', 'latar' => '#e3f1fb', 'teks' => '#8aa3b8'],
    ],

    // tingkat kepentingan pengumuman => warna kotak tanggal & lencana
    'tingkat_penting' => [
        'Penting' => ['latar' => '#fdf0c4', 'teks' => '#b8913a'],
        'Sedang'  => ['latar' => '#b4d3c5', 'teks' => '#3f7a60'],
        'Biasa'   => ['latar' => '#8fc4ec', 'teks' => '#2f6f9f'],
    ],

    // warna blok jadwal (latar, garis tepi)
    'warna_mapel' => [
        ['#e6efdc', '#8aa86a'],
        ['#ece8f7', '#8d7bd0'],
        ['#e3f1fb', '#67a6d3'],
        ['#fce9e1', '#da8b6c'],
        ['#fbe3ea', '#d46b8a'],
        ['#dff3ec', '#61a688'],
    ],

    // Grid jadwal: jam mulai & selesai yang ditampilkan, tinggi per jam (px)
    'grid' => ['mulai' => 7, 'selesai' => 17, 'tinggi_jam' => 56],
];
