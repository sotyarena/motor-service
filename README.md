# Motor Service - Sistem Pendaftaran Service Motor

Aplikasi web berbasis PHP untuk pendaftaran service motor dengan fitur lengkap.

## 📋 Fitur

- ✅ **Sign In** - Login dengan email dan password
- ✅ **Sign Up** - Registrasi akun baru
- ✅ **Reset Password** - Reset password melalui link/token
- ✅ **Pendaftaran Service** - Form pendaftaran service motor
- ✅ **Riwayat Service** - Lihat status dan riwayat service
- ✅ **Kirim Pesan/Kritik** - Kirim pesan, kritik, saran, atau pujian
- ✅ **Dashboard** - Ringkasan statistik dan aksi cepat

## 🚀 Instalasi

### Persyaratan

- PHP 7.4 atau lebih tinggi
- MySQL/MariaDB
- Web Server (Apache/Nginx) atau PHP Built-in Server

### Opsi 1: Instalasi Manual

1. **Clone atau copy** folder `motor-service` ke direktori web server Anda

2. **Buat database** di MySQL:
   ```sql
   -- Import file database.sql
   mysql -u root -p < database.sql
   ```

   Atau jalankan manual query di file `database.sql`

3. **Konfigurasi database** di `config/config.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'motor_service_db');
   ```

4. **Jalankan aplikasi**:

   Menggunakan PHP Built-in Server:
   ```bash
   cd motor-service
   php -S localhost:8000
   ```

   Atau akses melalui browser di `http://localhost/motor-service/`

### Opsi 2: Deployment dengan Docker (Recommended)

**Prasyarat:** Docker dan Docker Compose terinstall

#### Quick Start (Linux/Mac):
```bash
# Full deployment (build + start)
./deploy.sh deploy

# Cek status
./deploy.sh status

# Lihat logs
./deploy.sh logs
```

#### Quick Start (Windows):
```cmd
REM Full deployment
deploy.bat deploy

REM Cek status
deploy.bat status

REM Lihat logs
deploy.bat logs
```

Aplikasi akan berjalan di: **http://localhost:8998**

#### Perintah Docker Manual:
```bash
# Build images
docker compose build

# Start containers
docker compose up -d

# Stop containers
docker compose down

# Lihat logs
docker compose logs -f

# Clean semua (containers, volumes, images)
docker compose down -v --rmi local
```

## 🔐 Akun Default

### Admin
- **Email**: admin@motorservice.com
- **Password**: admin123321

### Customer
- Daftar akun baru melalui halaman Sign Up

## 📁 Struktur Folder

```
motor-service/
├── assets/
│   └── css/
│       └── style.css          # Stylesheet utama
├── auth/
│   ├── login.php              # Halaman Sign In
│   ├── register.php           # Halaman Sign Up
│   ├── reset-password.php     # Halaman Reset Password
│   └── logout.php             # Proses Logout
├── config/
│   └── config.php             # Konfigurasi database & helper functions
├── includes/
│   ├── header.php             # Header template
│   └── sidebar.php            # Sidebar template
├── service/
│   ├── register.php           # Form pendaftaran service
│   └── my-services.php        # Riwayat service
├── messages/
│   ├── send.php               # Form kirim pesan
│   └── history.php            # Riwayat pesan
├── api/
│   └── methods.php            # API endpoint untuk belajar HTTP methods
├── dashboard.php              # Dashboard utama
├── profile.php                # Halaman profil user
├── index.php                  # Entry point
├── database.sql               # Schema database
├── Dockerfile                 # Docker image configuration
├── docker-compose.yml         # Docker Compose configuration
├── deploy.sh                  # Deployment script (Linux/Mac)
├── deploy.bat                 # Deployment script (Windows)
└── .dockerignore              # Docker ignore rules
```

## 🗄️ Database Schema

### Tabel `users`
Menyimpan data pengguna (customer dan admin)

### Tabel `password_resets`
Menyimpan token untuk reset password

### Tabel `service_registrations`
Menyimpan data pendaftaran service motor

### Tabel `messages`
Menyimpan pesan, kritik, saran, dan pujian dari customer

## 🎨 Teknologi

- **PHP** - Backend
- **MySQL** - Database
- **HTML/CSS** - Frontend
- **Vanilla CSS** - Styling (tanpa framework)

## 📝 Catatan

- Password disimpan dengan hash menggunakan `password_hash()` PHP
- Session digunakan untuk autentikasi
- Token reset password kadaluarsa dalam 1 jam
- Jam operasional service: 08:00 - 17:00

## 🐛 Troubleshooting

### Error koneksi database
- Pastikan MySQL sudah berjalan
- Cek kredensial di `config/config.php`
- Pastikan database `motor_service_db` sudah dibuat

### Halaman tidak tampil dengan benar
- Pastikan PHP version >= 7.4
- Cek error log PHP Anda

## 📄 Lisensi

MIT License - Bebas digunakan untuk belajar dan proyek pribadi.
