<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $admin = Role::create([
            'name' => 'admin',
            'display_name' => 'Administrator',
            'description' => 'Full access to all features'
        ]);

        $guru = Role::create([
            'name' => 'guru',
            'display_name' => 'Guru',
            'description' => 'Can manage classes, input grades and attendance'
        ]);

        $siswa = Role::create([
            'name' => 'siswa',
            'display_name' => 'Siswa',
            'description' => 'Can view own grades and attendance'
        ]);

        $ortu = Role::create([
            'name' => 'ortu',
            'display_name' => 'Orang Tua',
            'description' => 'Can view child grades and attendance'
        ]);

        // Create permissions
        $permissions = [
            ['name' => 'manage_users', 'display_name' => 'Manage Users'],
            ['name' => 'manage_roles', 'display_name' => 'Manage Roles'],
            ['name' => 'manage_jurusan', 'display_name' => 'Manage Jurusan'],
            ['name' => 'manage_kelas', 'display_name' => 'Manage Kelas'],
            ['name' => 'manage_mapel', 'display_name' => 'Manage Mata Pelajaran'],
            ['name' => 'manage_siswa', 'display_name' => 'Manage Siswa'],
            ['name' => 'manage_guru', 'display_name' => 'Manage Guru'],
            ['name' => 'input_absensi', 'display_name' => 'Input Absensi'],
            ['name' => 'input_nilai', 'display_name' => 'Input Nilai'],
            ['name' => 'view_absensi', 'display_name' => 'View Absensi'],
            ['name' => 'view_nilai', 'display_name' => 'View Nilai'],
            ['name' => 'manage_jadwal', 'display_name' => 'Manage Jadwal'],
            ['name' => 'manage_materi', 'display_name' => 'Manage Materi'],
            ['name' => 'view_materi', 'display_name' => 'View Materi'],
            ['name' => 'manage_psb', 'display_name' => 'Manage PSB'],
        ];

        foreach ($permissions as $perm) {
            Permission::create($perm);
        }

        // Assign all permissions to admin
        $admin->permissions()->attach(Permission::all());

        // Assign specific permissions to guru
        $guru->permissions()->attach(
            Permission::whereIn('name', [
                'input_absensi',
                'input_nilai',
                'view_absensi',
                'view_nilai',
                'manage_materi',
                'view_materi',
            ])->get()
        );

        // Assign specific permissions to siswa
        $siswa->permissions()->attach(
            Permission::whereIn('name', [
                'view_absensi',
                'view_nilai',
                'view_materi',
            ])->get()
        );

        // Assign specific permissions to ortu
        $ortu->permissions()->attach(
            Permission::whereIn('name', [
                'view_absensi',
                'view_nilai',
            ])->get()
        );
    }
}
