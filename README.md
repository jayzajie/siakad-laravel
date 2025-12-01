# SIAKAD - Sistem Informasi Akademik Sekolah

Aplikasi web untuk manajemen akademik sekolah yang dibangun dengan Laravel 11 dan Tailwind CSS. Sistem ini dirancang untuk mempermudah pengelolaan data siswa, guru, jadwal, nilai, absensi, dan berbagai kebutuhan administrasi sekolah lainnya.

## Fitur Utama

### Manajemen Data Master
- Kelola data pengguna dengan role-based access control
- Manajemen data guru dan staff
- Informasi sekolah
- Data jurusan dan kelas
- Mata pelajaran

### Sistem Akademik
- Penjadwalan pelajaran otomatis
- Input dan rekap absensi siswa
- Manajemen nilai (tugas, UTS, UAS)
- Perhitungan nilai akhir otomatis
- Rapor elektronik
- Data ekstrakurikuler dan prestasi siswa

### Learning Management System (LMS)
- Jurnal pembelajaran untuk guru
- Forum diskusi antar siswa dan guru
- Quiz dan ujian online dengan timer
- Upload dan download materi pembelajaran

### Laporan dan Administrasi
- Laporan absensi per kelas dan periode
- Laporan kinerja siswa
- Manajemen dokumen sekolah
- Sistem keuangan dan pembayaran SPP
- Laporan keuangan bulanan

### Penerimaan Siswa Baru (PSB)
- Formulir pendaftaran online
- Approval system untuk admin
- Tracking status pendaftaran

## Teknologi yang Digunakan

- **Backend**: Laravel 11.x
- **Frontend**: Blade Templates, Tailwind CSS
- **Database**: MySQL
- **Authentication**: Laravel Breeze
- **Charts**: Chart.js
- **Icons**: Heroicons

## Persyaratan Sistem

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL >= 5.7

## Instalasi

1. Clone repository ini
```bash
git clone https://github.com/username/siakad-laravel.git
cd siakad-laravel
```

2. Install dependencies
```bash
composer install
npm install
```

3. Copy file environment
```bash
cp .env.example .env
```

4. Generate application key
```bash
php artisan key:generate
```

5. Konfigurasi database di file `.env`
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=siakad
DB_USERNAME=root
DB_PASSWORD=
```

6. Jalankan migrasi dan seeder
```bash
php artisan migrate --seed
```

7. Build assets
```bash
npm run build
```

8. Jalankan aplikasi
```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## Development

Untuk development, jalankan Vite dev server:
```bash
npm run dev
```

## Default Login Credentials

Setelah menjalankan seeder, gunakan kredensial berikut untuk login:

**Admin**
- Email: admin@siakad.test
- Password: password

**Guru**
- Email: guru@siakad.test
- Password: password

**Siswa**
- Email: siswa@siakad.test
- Password: password

**Orang Tua**
- Email: ortu@siakad.test
- Password: password

## Struktur Database

Aplikasi ini menggunakan beberapa tabel utama:
- `users` - Data pengguna sistem
- `roles` - Role untuk RBAC
- `siswa` - Data siswa
- `guru` - Data guru
- `kelas` - Data kelas
- `jurusan` - Data jurusan
- `mata_pelajaran` - Mata pelajaran
- `jadwal` - Jadwal pelajaran
- `absensi` - Rekap absensi
- `nilai` - Data nilai siswa
- `quiz` - Data quiz dan ujian
- `forum_diskusi` - Forum diskusi
- Dan masih banyak lagi...

## Role & Permission

Sistem menggunakan role-based access control dengan 4 role utama:

1. **Admin** - Akses penuh ke semua fitur
2. **Guru** - Akses ke data akademik, input nilai, absensi, LMS
3. **Siswa** - Akses ke jadwal, nilai, quiz, forum
4. **Orang Tua** - Akses read-only ke data anak

## Kontribusi

Kontribusi selalu diterima. Silakan fork repository ini dan buat pull request untuk perubahan yang ingin Anda ajukan.

## Lisensi

Aplikasi ini bersifat open source dan dapat digunakan untuk keperluan pendidikan.

## Kontak

Jika ada pertanyaan atau saran, silakan buat issue di repository ini.

## Catatan

Aplikasi ini masih dalam tahap pengembangan. Beberapa fitur mungkin masih perlu penyempurnaan. Feedback dan kontribusi sangat diapresiasi untuk membuat sistem ini lebih baik.
