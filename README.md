# School Management System

Aplikasi berbasis web untuk membantu sekolah mengelola data siswa, guru, dan kelas secara terintegrasi.

Sistem menyediakan dua jenis akses pengguna, yaitu Admin dan Guru, dengan fitur manajemen data dan laporan berdasarkan kelas.

## Features

### Authentication
- Login dan logout pengguna.
- Role-based access control (Admin dan Guru).
- Manajemen profil dan perubahan password.

### Admin
- Dashboard manajemen sekolah.
- CRUD data guru.
- CRUD data siswa.
- CRUD data kelas.
- Pengelolaan akun login guru.
- Penentuan wali kelas dan guru pengajar.
- Pengelolaan status aktif dan nonaktif siswa.
- Pencarian, filter, sorting, dan pagination data.
- Laporan siswa, guru pengajar, dan wali kelas.

### Guru
- Login menggunakan akun guru.
- Mengakses dashboard sesuai hak akses.
- Melihat data dan laporan sesuai hak akses.
- Mengelola profil dan password.

## Business Rules

- NIS siswa bersifat unik.
- NIP guru bersifat unik.
- Email akun pengguna bersifat unik.
- Setiap siswa hanya dapat terdaftar dalam satu kelas pada satu waktu.
- Guru dapat mengajar di beberapa kelas.
- Setiap kelas memiliki satu wali kelas.
- Kelas yang masih memiliki siswa aktif tidak dapat dihapus.
- Guru yang masih menjadi wali kelas tidak dapat dihapus.

## Technology Stack

- **Backend:** Laravel
- **Frontend:** Blade, JavaScript, HTML, CSS
- **Authentication:** Laravel Breeze
- **Database:** PostgreSQL
- **Version Control:** Git & GitHub

## Project Structure

```text
app/
├── Http/Controllers/
├── Models/
database/
├── migrations/
├── seeders/
resources/
├── views/
│   ├── auth/
│   ├── dashboard/
│   ├── layouts/
│   └── profile/
routes/
└── web.php
```
## Demo Video

Video demonstrasi aplikasi School Management System yang mencakup fitur autentikasi, pengelolaan data, laporan, dan pembagian hak akses Admin serta Guru.

[Watch Demo Video](LINK_GOOGLE_DRIVE)

## Installation

### 1. Clone Repository

```bash
git clone <repository-url>
cd <project-folder>
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Configure Environment

Copy `.env.example` menjadi `.env`.

```bash
cp .env.example .env
```

Untuk pengguna Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Konfigurasi database PostgreSQL pada file `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=school_management
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

Sesuaikan nama database, username, dan password dengan konfigurasi lokal.

Pastikan database PostgreSQL sudah dibuat sebelum menjalankan migration.

Generate application key:

```bash
php artisan key:generate
```

### 4. Run Migration and Seeder

```bash
php artisan migrate --seed
```

### 5. Build Frontend

```bash
npm run build
```

### 6. Run Application

```bash
php artisan serve
```

Buka aplikasi melalui:

```text
http://127.0.0.1:8000
```

## Demo Accounts

Gunakan akun berikut untuk mengakses aplikasi setelah menjalankan seeder.

| Role | Email | Password |
|---|---|---|
| Admin | admin@sekolah.test | password |
| Guru | guru@sekolah.test | password |

**Note:** Akun demo hanya digunakan untuk keperluan pengujian dan demonstrasi aplikasi.

## User Roles

| Role | Access |
|---|---|
| Admin | Mengelola data sekolah dan laporan |
| Guru | Melihat data sesuai hak akses |

## Project Purpose

Project ini dikembangkan sebagai bagian dari proses Technical Test untuk posisi Programmer.

## Author

Intan Nurul Faizia