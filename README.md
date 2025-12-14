# Menggala Ranch - E-Ticket Wisata

Website e-ticket untuk wisata Menggala Ranch di Banyumas, Jawa Tengah.

## 📋 Persyaratan

- PHP >= 8.0.2
- Composer
- MySQL >= 5.7 atau MariaDB >= 10.4
- XAMPP (untuk Windows) atau LAMP/MAMP
- Git

## 🚀 Langkah Setup di Local

### 1. Clone Repository

```bash
git clone https://github.com/menggalarunch-ux/menggala_ranch.git
cd menggala_ranch
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Setup Environment

```bash
# Copy file .env.example ke .env
copy .env.example .env
# Atau di Linux/Mac:
# cp .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Generate JWT Secret

```bash
php artisan jwt:secret
```

### 6. Konfigurasi Database di .env

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=menggala_db
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Buat Database

**Opsi 1: Menggunakan Script PHP (Recommended)**

```bash
php create-database.php
```

**Opsi 2: Manual via phpMyAdmin**

1. Buka http://localhost/phpmyadmin
2. Klik **"New"** atau **"Baru"**
3. Nama database: `menggala_db`
4. Collation: `utf8mb4_unicode_ci`
5. Klik **"Create"** atau **"Buat"**

**Opsi 3: Via MySQL Command Line**

```sql
CREATE DATABASE IF NOT EXISTS `menggala_db` 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;
```

### 8. Run Migrations

```bash
php artisan migrate
```

### 9. Run Seeders (Optional - untuk membuat admin default)

```bash
php artisan db:seed --class=AdminSeeder
```

**Default Admin Credentials:**
- Email: `admin@menggalaranch.com`
- Password: `admin123`

⚠️ **PENTING**: Ganti password admin setelah pertama kali login!

### 10. Clear Config Cache

```bash
php artisan config:clear
php artisan cache:clear
```

### 11. Jalankan Aplikasi

```bash
php artisan serve
```

Aplikasi akan berjalan di: **http://localhost:8000**

## 📍 Akses Aplikasi

- **Homepage**: http://localhost:8000
- **Admin Panel**: http://localhost:8000/admin/login
- **Customer Login**: http://localhost:8000/login
- **API Documentation (Swagger)**: http://localhost:8000/api/documentation

## ⚙️ Konfigurasi Tambahan (Opsional)

### Midtrans (Untuk Payment Gateway)

Jika ingin menggunakan fitur payment, edit `.env`:

```env
MIDTRANS_SERVER_KEY=your-midtrans-server-key
MIDTRANS_CLIENT_KEY=your-midtrans-client-key
MIDTRANS_IS_PRODUCTION=false
```

**Cara mendapatkan Midtrans Keys:**
1. Daftar di https://dashboard.midtrans.com
2. Pilih **Settings** → **Config Info**
3. Copy **Server Key** (Sandbox) dan **Client Key** (Sandbox)
4. Paste ke file `.env`

### Google OAuth (Untuk Login dengan Google)

Jika ingin menggunakan fitur login Google, edit `.env`:

```env
GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

**Cara setup Google OAuth:**
1. Buka https://console.cloud.google.com
2. Buat project baru atau pilih project yang ada
3. Enable **Google+ API**
4. Buat **OAuth 2.0 Client ID**
5. Set **Authorized redirect URIs**: `http://localhost:8000/auth/google/callback`
6. Copy **Client ID** dan **Client Secret** ke `.env`

## 🔧 Troubleshooting

### Error: MySQL shutdown unexpectedly

1. Buka XAMPP Control Panel
2. Klik **"Logs"** pada MySQL untuk melihat error
3. Hapus file `ib_logfile0` dan `ib_logfile1` di `C:\xampp\mysql\data\`
4. Restart MySQL

### Error: JWT Secret not set

```bash
php artisan jwt:secret
php artisan config:clear
```

### Error: Permission denied (storage/logs)

```bash
# Windows (PowerShell as Admin)
icacls storage /grant Users:F /T
icacls bootstrap/cache /grant Users:F /T

# Linux/Mac
chmod -R 775 storage bootstrap/cache
```

### Clear All Cache

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

## 📝 Catatan Penting

- ⚠️ File `.env` tidak di-commit ke Git (sudah ada di `.gitignore`)
- ⚠️ Setelah clone, pastikan membuat file `.env` dari `.env.example`
- ⚠️ Pastikan MySQL/XAMPP sudah running sebelum menjalankan migration
- ⚠️ Ganti password default admin setelah setup

## 📞 Support

Untuk pertanyaan atau bantuan, silakan hubungi:
- Email: menggalaranch@gmail.com
- WhatsApp: +62 887-6634-529

---

**Selamat Coding! 🚀**
