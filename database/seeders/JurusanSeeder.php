<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        $jurusans = [
            [
                'kode' => 'RPL',
                'nama' => 'Rekayasa Perangkat Lunak',
                'kepala_jurusan' => 'Budi Santoso, S.Kom',
                'deskripsi' => 'Program keahlian yang mempelajari pengembangan software dan aplikasi'
            ],
            [
                'kode' => 'TKJ',
                'nama' => 'Teknik Komputer dan Jaringan',
                'kepala_jurusan' => 'Siti Nurhaliza, S.T',
                'deskripsi' => 'Program keahlian yang mempelajari jaringan komputer dan infrastruktur IT'
            ],
            [
                'kode' => 'MM',
                'nama' => 'Multimedia',
                'kepala_jurusan' => 'Ahmad Fauzi, S.Sn',
                'deskripsi' => 'Program keahlian yang mempelajari desain grafis, video editing, dan animasi'
            ],
        ];

        foreach ($jurusans as $jurusan) {
            Jurusan::create($jurusan);
        }
    }
}
