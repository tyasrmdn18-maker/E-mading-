<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('artikel')->insert([
            [
                'judul' => 'Metode Pembelajaran Baru di Era Digital',
                'isi' => 'Sekolah kami menerapkan metode pembelajaran berbasis teknologi untuk meningkatkan kualitas pendidikan.',
                'id_kategori' => 1,
                'id_user' => 2,
                'foto' => 'article-5.jpg',
                'status' => 'publish',
                'likes' => 45,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'judul' => 'Tim Basket Putra Juara Turnamen Antar Sekolah',
                'isi' => 'Tim basket putra SMK BAKTINUSANTARA 666 berhasil meraih juara pertama dalam turnamen antar sekolah se-kota.',
                'id_kategori' => 2,
                'id_user' => 2,
                'foto' => 'article-6.jpg',
                'status' => 'publish',
                'likes' => 89,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'judul' => 'Kunjungan Industri ke Perusahaan Teknologi Terkemuka',
                'isi' => 'Siswa jurusan Teknik Komputer dan Jaringan melakukan kunjungan industri untuk menambah wawasan.',
                'id_kategori' => 3,
                'id_user' => 3,
                'foto' => 'article-7.jpg',
                'status' => 'publish',
                'likes' => 67,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
