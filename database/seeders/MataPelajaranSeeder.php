<?php

namespace Database\Seeders;

use App\Models\MataPelajaran;
use Illuminate\Database\Seeder;

class MataPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        $mapels = [
            ['kode' => 'MTK', 'nama' => 'Matematika', 'kkm' => 75, 'kategori' => 'wajib'],
            ['kode' => 'BIN', 'nama' => 'Bahasa Indonesia', 'kkm' => 75, 'kategori' => 'wajib'],
            ['kode' => 'BING', 'nama' => 'Bahasa Inggris', 'kkm' => 75, 'kategori' => 'wajib'],
            ['kode' => 'PKN', 'nama' => 'Pendidikan Kewarganegaraan', 'kkm' => 75, 'kategori' => 'wajib'],
            ['kode' => 'PJOK', 'nama' => 'Pendidikan Jasmani', 'kkm' => 75, 'kategori' => 'wajib'],
            ['kode' => 'AGAMA', 'nama' => 'Pendidikan Agama', 'kkm' => 75, 'kategori' => 'wajib'],
            ['kode' => 'PWPB', 'nama' => 'Pemrograman Web & Perangkat Bergerak', 'kkm' => 78, 'kategori' => 'pilihan'],
            ['kode' => 'PBO', 'nama' => 'Pemrograman Berorientasi Objek', 'kkm' => 78, 'kategori' => 'pilihan'],
            ['kode' => 'BD', 'nama' => 'Basis Data', 'kkm' => 78, 'kategori' => 'pilihan'],
            ['kode' => 'SKJ', 'nama' => 'Sistem Komputer & Jaringan', 'kkm' => 78, 'kategori' => 'pilihan'],
            ['kode' => 'DG', 'nama' => 'Desain Grafis', 'kkm' => 78, 'kategori' => 'pilihan'],
            ['kode' => 'ANIM', 'nama' => 'Animasi 2D & 3D', 'kkm' => 78, 'kategori' => 'pilihan'],
        ];

        foreach ($mapels as $mapel) {
            MataPelajaran::create($mapel);
        }
    }
}
