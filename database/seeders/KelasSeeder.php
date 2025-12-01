<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Jurusan;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $tahunAjaran = TahunAjaran::where('is_active', true)->first();
        $rpl = Jurusan::where('kode', 'RPL')->first();
        $tkj = Jurusan::where('kode', 'TKJ')->first();
        $mm = Jurusan::where('kode', 'MM')->first();

        // Get some guru as wali kelas
        $waliKelas = User::whereHas('roles', fn($q) => $q->where('name', 'guru'))->take(6)->get();

        $kelasData = [
            ['nama' => 'X RPL 1', 'tingkat' => '10', 'jurusan_id' => $rpl->id, 'wali_kelas_id' => $waliKelas[0]->id ?? null],
            ['nama' => 'X RPL 2', 'tingkat' => '10', 'jurusan_id' => $rpl->id, 'wali_kelas_id' => $waliKelas[1]->id ?? null],
            ['nama' => 'XI RPL 1', 'tingkat' => '11', 'jurusan_id' => $rpl->id, 'wali_kelas_id' => $waliKelas[2]->id ?? null],
            ['nama' => 'X TKJ 1', 'tingkat' => '10', 'jurusan_id' => $tkj->id, 'wali_kelas_id' => $waliKelas[3]->id ?? null],
            ['nama' => 'XI TKJ 1', 'tingkat' => '11', 'jurusan_id' => $tkj->id, 'wali_kelas_id' => $waliKelas[4]->id ?? null],
            ['nama' => 'X MM 1', 'tingkat' => '10', 'jurusan_id' => $mm->id, 'wali_kelas_id' => $waliKelas[5]->id ?? null],
        ];

        foreach ($kelasData as $data) {
            Kelas::create([
                'nama' => $data['nama'],
                'tingkat' => $data['tingkat'],
                'jurusan_id' => $data['jurusan_id'],
                'wali_kelas_id' => $data['wali_kelas_id'],
                'tahun_ajaran_id' => $tahunAjaran->id,
            ]);
        }
    }
}
