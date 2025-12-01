<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();
        $guruRole = Role::where('name', 'guru')->first();
        $siswaRole = Role::where('name', 'siswa')->first();
        $ortuRole = Role::where('name', 'ortu')->first();

        // Create admin user
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@siakad.test',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
            'is_active' => true,
        ]);
        $admin->roles()->attach($adminRole);

        // Create guru users
        $guruData = [
            ['name' => 'Budi Santoso', 'email' => 'budi@siakad.test', 'nip' => '198501012010011001', 'mapel' => 'PWPB'],
            ['name' => 'Siti Nurhaliza', 'email' => 'siti@siakad.test', 'nip' => '198702152011012001', 'mapel' => 'SKJ'],
            ['name' => 'Ahmad Fauzi', 'email' => 'ahmad@siakad.test', 'nip' => '198903202012011001', 'mapel' => 'DG'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi@siakad.test', 'nip' => '199004252013012001', 'mapel' => 'MTK'],
            ['name' => 'Rudi Hartono', 'email' => 'rudi@siakad.test', 'nip' => '199105302014011001', 'mapel' => 'BIN'],
        ];

        foreach ($guruData as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'phone' => '0812' . rand(10000000, 99999999),
                'is_active' => true,
            ]);
            $user->roles()->attach($guruRole);

            $mapel = MataPelajaran::where('kode', $data['mapel'])->first();
            Guru::create([
                'user_id' => $user->id,
                'nip' => $data['nip'],
                'nuptk' => '1234567890' . rand(100000, 999999),
                'mata_pelajaran_id' => $mapel?->id,
                'tanggal_lahir' => '1985-01-01',
                'alamat' => 'Jl. Pendidikan No. ' . rand(1, 100),
            ]);
        }

        // Get first kelas for siswa
        $kelas = Kelas::first();

        // Create siswa users
        for ($i = 1; $i <= 20; $i++) {
            $user = User::create([
                'name' => 'Siswa ' . $i,
                'email' => 'siswa' . $i . '@siakad.test',
                'password' => Hash::make('password'),
                'phone' => '0813' . rand(10000000, 99999999),
                'is_active' => true,
            ]);
            $user->roles()->attach($siswaRole);

            Siswa::create([
                'user_id' => $user->id,
                'nis' => '2024' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'nisn' => '0012345' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'kelas_id' => $kelas?->id,
                'tanggal_lahir' => '2008-' . rand(1, 12) . '-' . rand(1, 28),
                'alamat' => 'Jl. Siswa No. ' . $i,
                'nama_ortu' => 'Orang Tua Siswa ' . $i,
                'kontak_ortu' => '0814' . rand(10000000, 99999999),
            ]);
        }

        // Create ortu users
        for ($i = 1; $i <= 5; $i++) {
            $user = User::create([
                'name' => 'Orang Tua ' . $i,
                'email' => 'ortu' . $i . '@siakad.test',
                'password' => Hash::make('password'),
                'phone' => '0815' . rand(10000000, 99999999),
                'is_active' => true,
            ]);
            $user->roles()->attach($ortuRole);
        }
    }
}
