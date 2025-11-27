<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kategori')->truncate();
        DB::table('kategori')->insert([
            ['nama_kategori' => 'Pendidikan'],
            ['nama_kategori' => 'Prestasi'],
            ['nama_kategori' => 'Kegiatan Siswa'],
            ['nama_kategori' => 'Pengumuman'],
        ]);
    }
}
