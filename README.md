# Platform Digital App

Sistem platform digital untuk mengelola iklan digital dengan fitur top up saldo, pembelian iklan, dan manajemen transaksi.

## 🚀 Quick Start

Lihat [QUICK_START.md](QUICK_START.md) untuk panduan instalasi cepat.

## 📚 Dokumentasi

- **[INSTALLATION.md](INSTALLATION.md)** - Panduan instalasi lengkap step-by-step
- **[DOCUMENTATION.md](DOCUMENTATION.md)** - Dokumentasi sistem, database, dan relasi
- **[QUICK_START.md](QUICK_START.md)** - Panduan cepat untuk memulai

## ✨ Fitur Utama

### Untuk User
- ✅ Registrasi dan Login
- ✅ Top Up Saldo
- ✅ Pembelian Iklan (Buy Ads)
- ✅ Manajemen Transaksi
- ✅ Upload Data Screening
- ✅ Dashboard dengan statistik

### Untuk Admin
- ✅ Dashboard dengan analitik
- ✅ Manajemen User
- ✅ Manajemen Produk/Iklan
- ✅ Manajemen Metode Pembayaran
- ✅ Validasi Top Up
- ✅ Manajemen Transaksi
- ✅ Review dan Approve Screening
- ✅ Export Laporan (Excel & PDF)

## 📋 Persyaratan Sistem

- PHP 8.2 atau lebih tinggi
- Composer 2.0 atau lebih tinggi
- Node.js 18.x atau lebih tinggi
- MySQL 8.0 atau lebih tinggi
- Web Server (Apache/Nginx) atau PHP Built-in Server

## 🛠️ Teknologi

- **Framework**: Laravel 12
- **Frontend**: Blade Templates, Tailwind CSS
- **Database**: MySQL
- **Package**: Maatwebsite Excel (untuk export)

## 📦 Instalasi

### 1. Clone atau Extract ZIP
```bash
# Extract file ZIP
unzip platform-digital-app.zip
cd platform-digital-app
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database
Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_DATABASE=platform_digital_app
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Setup Database
```bash
php artisan migrate
php artisan db:seed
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

## 🔐 Login Default

### Admin
- Email: `admin@platform.com`
- Password: `password123`

### User
- Email: `john.doe@example.com`
- Password: `password123`

**⚠️ PENTING: Ubah password setelah instalasi pertama!**

## 📖 Struktur Database

Sistem menggunakan 8 tabel utama:
- `users` - Data pengguna (admin & user)
- `method_payments` - Metode pembayaran
- `products` - Produk/iklan
- `top_ups` - Top up saldo
- `orders` - Pesanan
- `order_details` - Detail pesanan
- `mutations` - Riwayat mutasi saldo
- `screenings` - Data screening akun iklan

Lihat [DOCUMENTATION.md](DOCUMENTATION.md) untuk detail lengkap tentang database dan relasi.

## 🗂️ Struktur Project

```
platform-digital-app/
├── app/
│   ├── Http/Controllers/    # Controllers (Admin & User)
│   ├── Models/              # Eloquent Models
│   └── ...
├── database/
│   ├── migrations/         # Database migrations
│   └── seeders/           # Database seeders
├── resources/
│   └── views/             # Blade templates
│       ├── admin/         # Views untuk admin
│       └── user/         # Views untuk user
├── routes/
│   └── web.php           # Web routes
└── public/               # Public assets
```

## 🐛 Troubleshooting

Jika mengalami masalah, lihat bagian **Troubleshooting** di [INSTALLATION.md](INSTALLATION.md).

Masalah umum:
- **Composer error**: Pastikan PHP dan Composer sudah terinstall
- **Database error**: Pastikan MySQL berjalan dan konfigurasi di `.env` benar
- **Storage error**: Jalankan `php artisan storage:link`
- **Vite error**: Jalankan `npm run build` atau `npm run dev`

## 📝 License

MIT License

## 👥 Support

Untuk bantuan lebih lanjut, lihat dokumentasi lengkap:
- [INSTALLATION.md](INSTALLATION.md) - Panduan instalasi
- [DOCUMENTATION.md](DOCUMENTATION.md) - Dokumentasi sistem
