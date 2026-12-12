# Absensi Siswa

Sistem absensi siswa berbasis web dengan Laravel 13, Vue 3, Inertia.js v3, Tailwind CSS, dan MySQL. Antarmuka dalam Bahasa Indonesia.

## Fitur

- **Autentikasi berbasis nomor telepon** (tanpa password)
- **Role-based access control**: Admin, Guru, Siswa
- **Manajemen data master**: Jurusan, Kelas, Guru, Siswa, Mata Pelajaran, Jadwal
- **Input absensi harian** oleh guru per jadwal mengajar
- **Edit Koreksi absensi**
- **Rekap absensi** dengan filter tanggal dan export CSV
- **Dashboard per role** dengan statistik kehadiran

## Persyaratan

- PHP 8.3+
- Composer
- Node.js 20+
- MySQL 8.0+

## Instalasi

```bash
# Clone repository
git clone <repository-url>
cd absensi-siswa

# Install dependensi PHP
composer install

# Install dependensi JavaScript
npm install

# Salin file environment
cp .env.example .env

# Generate application key
php artisan key:generate

# Konfigurasi database di .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=absensi_siswa
# DB_USERNAME=root
# DB_PASSWORD=

# Jalankan migrasi dan seeder
php artisan migrate --seed

# Jalankan server development
php artisan serve

# Jalankan Vite untuk frontend development
npm run dev

# Build untuk produksi
npm run build
```

## Akun Default

Seeder membuat data demo berikut:

| Role | Nomor Telepon | Nama |
|------|--------------|------|
| Admin | 081234567890 | Admin Sekolah |
| Guru | 081234567891 | Budi Santoso |
| Siswa | 081234567892 | Siti Aminah |

## Struktur Proyek

```
app/
  Http/Controllers/    # Resource controllers
  Http/Requests/       # Form requests untuk validasi
  Models/              # Eloquent models
  Policies/            # Authorization policies
database/
  migrations/          # Database migrations
  seeders/             # Seeders dengan data demo Indonesia
resources/js/Pages/    # Vue pages (Inertia)
  Dashboard/           # Dashboard per role
  Attendance/          # Halaman absensi
  Students/            # Manajemen siswa
  Teachers/            # Manajemen guru
  Subjects/            # Manajemen mata pelajaran
  Schedules/           # Manajemen jadwal
routes/web.php         # Route definitions
```

## Pengujian

```bash
./vendor/bin/pest
```

Catatan: Pengujian memerlukan ekstensi PHP SQLite untuk database in-memory.

## Lisensi

MIT