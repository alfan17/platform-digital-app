# Quick Start Guide - Platform Digital App

Panduan cepat untuk memulai menggunakan Platform Digital App.

---

## Persyaratan Cepat

- PHP 8.2+
- Composer
- Node.js 18+ & NPM
- MySQL 8.0+

---

## Instalasi Cepat (5 Menit)

### 1. Ekstrak File ZIP
```bash
# Ekstrak ke direktori yang diinginkan
unzip platform-digital-app.zip
cd platform-digital-app
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 3. Setup Environment
```bash
# Copy file .env (jika ada .env.example)
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env` dan sesuaikan:
```env
DB_DATABASE=platform_digital_app
DB_USERNAME=root
DB_PASSWORD=
```

Buat database di MySQL:
```sql
CREATE DATABASE platform_digital_app;
```

### 5. Setup Database
```bash
# Run migrations
php artisan migrate

# Seed data awal
php artisan db:seed

# Buat storage link
php artisan storage:link
```

### 6. Build Assets
```bash
npm run build
```

### 7. Jalankan Aplikasi
```bash
php artisan serve
```

Buka browser: **http://localhost:8000**

---

## Login Default

### Admin
- Email: `admin@platform.com`
- Password: `password123`

### User
- Email: `john.doe@example.com`
- Password: `password123`

**⚠️ PENTING: Ubah password setelah instalasi pertama!**

---

## Dokumentasi Lengkap

- **Instalasi Detail**: Lihat [INSTALLATION.md](INSTALLATION.md)
- **Dokumentasi Sistem**: Lihat [DOCUMENTATION.md](DOCUMENTATION.md)

---

## Troubleshooting

**Error Composer?**
```bash
composer install --no-interaction
```

**Error NPM?**
```bash
rm -rf node_modules package-lock.json
npm install
```

**Error Database?**
- Pastikan MySQL berjalan
- Periksa konfigurasi di `.env`

**Error Storage?**
```bash
php artisan storage:link
chmod -R 775 storage bootstrap/cache
```

---

**Selamat menggunakan Platform Digital App!**

