# Sistem Informasi Akademik (SIAKAD) - SMK Negeri 7 Jakarta

Sistem Informasi Akademik berbasis Laravel dengan RBAC lengkap untuk manajemen sekolah.

## 🚀 Fitur Utama

### RBAC (Role-Based Access Control)
- **4 Role**: Admin, Guru, Siswa, Orang Tua
- Middleware & Policy untuk authorization
- Permission management per role

### Dashboard Multi-Role
- **Admin**: Statistik global, sebaran siswa per jurusan, pendaftar baru
- **Guru**: Jadwal mengajar, kelas yang diajar, quick action
- **Siswa**: Nilai terbaru, rekap absensi bulan ini
- **Orang Tua**: Rekap nilai & absensi anak (placeholder)

### Manajemen Data
- **User Management**: CRUD users dengan assign role
- **Data Master**: Jurusan, Kelas, Tahun Ajaran, Mata Pelajaran
- **Data SDM**: Siswa (dengan auto-create user), Guru
- **Jadwal Pelajaran**: Per kelas dengan validasi

### Akademik
- **Absensi**: Input per kelas, rekap bulanan (H/I/S/A)
- **Nilai**: Input per mapel, auto-calculate nilai akhir & grade
- **Rapor**: Tampilan nilai siswa per tahun ajaran

### PSB Online
- Form pendaftaran public
- Admin approval workflow
- Auto-convert pendaftar → siswa

### LMS Mini
- Upload materi per mata pelajaran (placeholder)

## 📋 Instalasi

### Requirements
- PHP 8.2+
- MySQL 8.0+
- Composer
- Node.js & NPM

### Langkah Instalasi

1. **Clone & Setup**
```bash
cd d:/siakad-laravel
composer install
npm install
```

2. **Environment**
Pastikan `.env` sudah dikonfigurasi:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=siakad
DB_USERNAME=root
DB_PASSWORD=your_password
```

3. **Database Setup**
```bash
php artisan migrate:fresh --seed
```

Seeder akan membuat:
- 4 roles dengan permissions
- 3 jurusan (RPL, TKJ, MM)
- 12 mata pelajaran
- 6 kelas
- 1 admin, 5 guru, 20 siswa, 5 orang tua
- Tahun ajaran 2024/2025

4. **Build Assets**
```bash
npm run build
# atau untuk development
npm run dev
```

5. **Run Server**
```bash
php artisan serve
```

Akses: `http://localhost:8000`

## 🔑 Login Credentials

### Admin
- Email: `admin@siakad.test`
- Password: `password`

### Guru (contoh)
- Email: `budi@siakad.test`
- Password: `password`

### Siswa (contoh)
- Email: `siswa1@siakad.test`
- Password: `password`

### Orang Tua (contoh)
- Email: `ortu1@siakad.test`
- Password: `password`

## 📁 Struktur Database

### RBAC Tables
- `roles` - 4 roles (admin, guru, siswa, ortu)
- `permissions` - 15 permissions
- `role_permissions` - Pivot table
- `user_roles` - Pivot table
- `users` - Extended dengan phone, is_active, avatar

### Academic Tables
- `jurusan` - Program keahlian
- `tahun_ajaran` - Tahun ajaran dengan semester
- `kelas` - Kelas dengan wali kelas
- `mata_pelajaran` - Mata pelajaran dengan KKM

### SDM Tables
- `siswa` - Data siswa dengan NIS/NISN
- `guru` - Data guru dengan NIP/NUPTK

### Operational Tables
- `jadwal` - Jadwal pelajaran per kelas
- `absensi` - Kehadiran siswa (H/I/S/A)
- `nilai` - Nilai siswa (tugas, UTS, UAS, akhir, grade)
- `materi` - Materi pembelajaran (LMS)
- `pendaftar` - Pendaftar PSB online

## 🎨 UI Design

### Flat Design Human Style
- **Color Palette**: Navy dark, blue soft, gray natural
- **Typography**: Inter font family
- **Components**: Cards, tables, forms dengan shadow minimal
- **Layout**: Sidebar fixed, content responsive
- **No**: 3D effects, glassmorphism, heavy gradients

### Reusable Components
- Stat cards dengan border-left accent
- Tables dengan hover effect
- Forms dengan validation feedback
- Badges untuk status
- Alerts untuk notifications

## 🔐 Authorization

### Middleware
- `role:admin` - Admin only
- `role:admin,guru` - Admin & Guru
- `auth` - All authenticated users

### Policies
- `UserPolicy` - User management (admin only)
- `SiswaPolicy` - Siswa data access
- `NilaiPolicy` - Grade access control

## 📝 Fitur per Role

### Admin
✅ Full access semua fitur
✅ User management
✅ Data master (jurusan, kelas, mapel)
✅ Approve/reject pendaftar PSB
✅ View all data

### Guru
✅ Input absensi untuk kelas yang diajar
✅ Input nilai untuk mapel yang diajar
✅ Upload materi pembelajaran
✅ View jadwal mengajar
✅ View data siswa

### Siswa
✅ View nilai sendiri
✅ View absensi sendiri
✅ View jadwal kelas
✅ Download materi

### Orang Tua
✅ View nilai anak
✅ View absensi anak
⏳ (Relasi parent-child belum diimplementasi penuh)

## 🧪 Testing

### Manual Testing
1. Login sebagai admin → cek dashboard statistik
2. Create user baru dengan role guru
3. Login sebagai guru → input absensi & nilai
4. Login sebagai siswa → lihat nilai & absensi
5. Akses form PSB → submit pendaftaran
6. Login admin → approve pendaftar

### Database Check
```bash
php artisan tinker
>>> Role::count() // should be 4
>>> User::whereHas('roles', fn($q) => $q->where('name', 'admin'))->first()->email
>>> Siswa::with('kelas.jurusan')->first()
```

## 📦 Tech Stack

- **Backend**: Laravel 11.x
- **Frontend**: Blade Templates + Alpine.js
- **CSS**: Tailwind CSS + Custom Flat Design
- **Database**: MySQL 8.0
- **Auth**: Laravel Breeze

## 🛠️ Development Notes

### Human-Style Code
- Natural variable naming (tidak robotik)
- Komentar seperlunya
- Error messages dalam Bahasa Indonesia
- Realistic dummy data

### Maintainability
- Controllers dengan single responsibility
- Models dengan relationships & helpers
- Reusable Blade components
- Consistent naming conventions

## 📞 Support

Untuk pertanyaan atau issue, silakan hubungi tim development.

---

**Built with ❤️ for SMK Negeri 7 Jakarta**
