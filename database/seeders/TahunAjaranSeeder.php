<?php

namespace Database\Seeders;

use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class TahunAjaranSeeder extends Seeder
{
    public function run(): void
    {
        TahunAjaran::create([
            'nama' => '2024/2025',
            'semester' => '1',
            'is_active' => true,
            'tanggal_mulai' => '2024-07-15',
            'tanggal_selesai' => '2024-12-20',
        ]);

        TahunAjaran::create([
            'nama' => '2024/2025',
            'semester' => '2',
            'is_active' => false,
            'tanggal_mulai' => '2025-01-06',
            'tanggal_selesai' => '2025-06-15',
        ]);
    }
}
