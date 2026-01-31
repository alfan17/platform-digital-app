# Panduan Instalasi Platform Digital App

Dokumentasi ini menjelaskan langkah-langkah instalasi dan setup sistem Platform Digital App dari file ZIP.

---

## Daftar Isi

1. [Persyaratan Sistem](#persyaratan-sistem)
2. [Persiapan Instalasi](#persiapan-instalasi)
3. [Langkah-langkah Instalasi](#langkah-langkah-instalasi)
4. [Konfigurasi Database](#konfigurasi-database)
5. [Setup Awal](#setup-awal)
6. [Menjalankan Aplikasi](#menjalankan-aplikasi)
7. [Troubleshooting](#troubleshooting)

---

## Persyaratan Sistem

Sebelum memulai instalasi, pastikan komputer/server Anda memenuhi persyaratan berikut:

### 1. **PHP**
- **Versi**: PHP 8.2 atau lebih tinggi
- **Ekstensi PHP yang Diperlukan**:
  - BCMath
  - Ctype
  - cURL
  - DOM
  - Fileinfo
  - JSON
  - Mbstring
  - OpenSSL
  - PCRE
  - PDO
  - Tokenizer
  - XML

**Cara Cek Versi PHP:**
```bash
php -v
```

### 2. **Composer**
- **Versi**: Composer 2.0 atau lebih tinggi
- Composer adalah dependency manager untuk PHP

**Cara Cek Versi Composer:**
```bash
composer --version
```

**Download Composer:**
- Windows: https://getcomposer.org/Composer-Setup.exe
- Linux/Mac: https://getcomposer.org/download/

### 3. **Node.js dan NPM**
- **Versi Node.js**: 18.x atau lebih tinggi
- **Versi NPM**: 9.x atau lebih tinggi

**Cara Cek Versi:**
```bash
node -v
npm -v
```

**Download Node.js:**
- https://nodejs.org/

### 4. **Database**
- **MySQL**: 8.0 atau lebih tinggi, atau
- **MariaDB**: 10.3 atau lebih tinggi

**Cara Cek Versi MySQL:**
```bash
mysql --version
```

### 5. **Web Server** (Opsional untuk Development)
- **Apache** atau **Nginx** (untuk production)
- Atau gunakan built-in PHP server untuk development

### 6. **Sistem Operasi**
- Windows 10/11
- Linux (Ubuntu, Debian, CentOS, dll)
- macOS

---

## Persiapan Instalasi

### 1. **Ekstrak File ZIP**

1. Download file ZIP sistem Platform Digital App
2. Ekstrak file ZIP ke direktori yang diinginkan
   - Contoh: `C:\xampp\htdocs\platform-digital-app` (Windows)
   - Contoh: `/var/www/html/platform-digital-app` (Linux)
   - Contoh: `~/Sites/platform-digital-app` (macOS)

3. Pastikan struktur folder setelah ekstrak seperti berikut:
```
platform-digital-app/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
├── vendor/ (akan dibuat setelah composer install)
├── node_modules/ (akan dibuat setelah npm install)
├── artisan
├── composer.json
├── package.json
└── ...
```

### 2. **Buka Terminal/Command Prompt**

- **Windows**: Buka Command Prompt atau PowerShell
- **Linux/Mac**: Buka Terminal

3. **Navigasi ke Direktori Project**

```bash
cd path/to/platform-digital-app
```

Contoh:
```bash
# Windows
cd C:\xampp\htdocs\platform-digital-app

# Linux/Mac
cd /var/www/html/platform-digital-app
```

---

## Langkah-langkah Instalasi

### **Langkah 1: Install Dependencies PHP (Composer)**

Jalankan perintah berikut untuk menginstall semua dependency PHP:

```bash
composer install
```

**Catatan:**
- Proses ini mungkin memakan waktu beberapa menit
- Pastikan koneksi internet stabil
- Jika terjadi error, pastikan versi PHP sudah sesuai

**Output yang Diharapkan:**
```
Loading composer repositories with package information
Installing dependencies from lock file
Package operations: X installs, Y updates, Z removals
  - Installing package-name (version)
...
Generating optimized autoload files
```

### **Langkah 2: Install Dependencies JavaScript (NPM)**

Jalankan perintah berikut untuk menginstall semua dependency JavaScript:

```bash
npm install
```

**Catatan:**
- Proses ini mungkin memakan waktu beberapa menit
- Pastikan koneksi internet stabil

**Output yang Diharapkan:**
```
added X packages, and audited Y packages in Zs
```

### **Langkah 3: Buat File Environment (.env)**

1. **Copy file .env.example ke .env** (jika ada):

```bash
# Windows
copy .env.example .env

# Linux/Mac
cp .env.example .env
```

2. **Jika file .env.example tidak ada**, buat file `.env` baru di root direktori project dengan konten berikut:

```env
APP_NAME="Platform Digital App"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=Asia/Jakarta
APP_URL=http://localhost

APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID

APP_MAINTENANCE_DRIVER=file
APP_MAINTENANCE_STORE=database

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=platform_digital_app
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database

CACHE_STORE=database
CACHE_PREFIX=

MEMCACHED_HOST=127.0.0.1

REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=log
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

VITE_APP_NAME="${APP_NAME}"
```

### **Langkah 4: Generate Application Key**

Jalankan perintah berikut untuk generate application key:

```bash
php artisan key:generate
```

**Output yang Diharapkan:**
```
Application key set successfully.
```

---

## Konfigurasi Database

### **Langkah 5: Buat Database MySQL**

1. **Buka phpMyAdmin** atau **MySQL Command Line**

2. **Buat Database Baru:**

**Via phpMyAdmin:**
- Login ke phpMyAdmin (biasanya: http://localhost/phpmyadmin)
- Klik "New" atau "Database"
- Masukkan nama database: `platform_digital_app`
- Pilih collation: `utf8mb4_unicode_ci`
- Klik "Create"

**Via MySQL Command Line:**
```sql
CREATE DATABASE platform_digital_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### **Langkah 6: Konfigurasi Database di File .env**

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=platform_digital_app
DB_USERNAME=root
DB_PASSWORD=
```

**Penjelasan:**
- `DB_HOST`: Host database (default: 127.0.0.1 untuk localhost)
- `DB_PORT`: Port database (default: 3306 untuk MySQL)
- `DB_DATABASE`: Nama database yang sudah dibuat
- `DB_USERNAME`: Username database (default: root)
- `DB_PASSWORD`: Password database (kosongkan jika tidak ada password)

**Contoh jika menggunakan password:**
```env
DB_PASSWORD=your_password_here
```

### **Langkah 7: Test Koneksi Database**

Jalankan perintah berikut untuk test koneksi database:

```bash
php artisan migrate:status
```

Jika koneksi berhasil, akan muncul daftar migration. Jika error, periksa kembali konfigurasi database di file `.env`.

---

## Setup Awal

### **Langkah 8: Run Database Migrations**

Jalankan perintah berikut untuk membuat struktur tabel di database:

```bash
php artisan migrate
```

**Output yang Diharapkan:**
```
Migration table created successfully.
Migrating: 2025_10_23_142900_method_payment
Migrated:  2025_10_23_142900_method_payment (XX.XXms)
Migrating: 2025_10_24_132058_products
Migrated:  2025_10_24_132058_products (XX.XXms)
...
```

**Catatan:**
- Pastikan database sudah dibuat dan dikonfigurasi dengan benar
- Jika terjadi error, periksa koneksi database dan pastikan user database memiliki hak akses CREATE TABLE

### **Langkah 9: Run Database Seeders (Data Awal)**

Jalankan perintah berikut untuk mengisi database dengan data awal:

```bash
php artisan db:seed
```

**Data yang Akan Dibuat:**
- **User Admin**: 
  - Email: `admin@platform.com`
  - Password: `password123`
  - Role: Admin

- **User Biasa**: 
  - Email: `john.doe@example.com`
  - Password: `password123`
  - Role: User

- **Metode Pembayaran**: Data metode pembayaran contoh
- **Produk**: Data produk/iklan contoh
- **Top Up**: Data top up contoh
- **Transaksi**: Data transaksi contoh

**Output yang Diharapkan:**
```
Seeding: Database\Seeders\UserSeeder
Seeding: Database\Seeders\MethodPaymentSeeder
Seeding: Database\Seeders\ProductsSeeder
...
Database seeding completed successfully.
```

**Catatan Penting:**
- **Ubah password default setelah instalasi pertama kali!**
- Data seeder ini hanya untuk development/testing
- Untuk production, buat user admin baru dengan password yang kuat

### **Langkah 10: Buat Storage Link**

Jalankan perintah berikut untuk membuat symbolic link ke storage:

```bash
php artisan storage:link
```

**Output yang Diharapkan:**
```
The [public/storage] link has been connected to [storage/app/public].
The links have been created.
```

**Catatan:**
- Perintah ini membuat link dari `public/storage` ke `storage/app/public`
- Diperlukan untuk mengakses file yang di-upload (bukti pembayaran, foto, dll)

### **Langkah 11: Build Assets Frontend**

Jalankan perintah berikut untuk build assets (CSS, JS):

```bash
npm run build
```

**Output yang Diharapkan:**
```
vite v7.x.x building for production...
✓ X modules transformed.
dist/manifest.json    X.XX kB
dist/assets/index-XXXXXX.css    XX.XX kB
dist/assets/index-XXXXXX.js     XX.XX kB
```

**Catatan:**
- Proses ini mengcompile Tailwind CSS dan JavaScript
- File hasil build akan tersimpan di folder `public/build`

---

## Menjalankan Aplikasi

### **Development Mode (Lokal)**

#### **Opsi 1: Menggunakan PHP Built-in Server**

Jalankan perintah berikut:

```bash
php artisan serve
```

**Output:**
```
INFO  Server running on [http://127.0.0.1:8000]

  Press Ctrl+C to stop the server
```

Buka browser dan akses: **http://localhost:8000**

#### **Opsi 2: Menggunakan Vite Dev Server (untuk Hot Reload)**

Buka **2 terminal** terpisah:

**Terminal 1** - Laravel Server:
```bash
php artisan serve
```

**Terminal 2** - Vite Dev Server:
```bash
npm run dev
```

Buka browser dan akses: **http://localhost:8000**

**Catatan:**
- Vite dev server memungkinkan hot reload (perubahan file langsung terlihat tanpa refresh)
- Pastikan kedua terminal tetap berjalan

### **Production Mode**

#### **Setup Web Server (Apache/Nginx)**

1. **Apache:**

Edit file `httpd.conf` atau buat virtual host:

```apache
<VirtualHost *:80>
    ServerName platform-digital-app.local
    DocumentRoot "C:/xampp/htdocs/platform-digital-app/public"
    
    <Directory "C:/xampp/htdocs/platform-digital-app/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

2. **Nginx:**

Buat file konfigurasi di `/etc/nginx/sites-available/platform-digital-app`:

```nginx
server {
    listen 80;
    server_name platform-digital-app.local;
    root /var/www/html/platform-digital-app/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

#### **Optimasi untuk Production**

1. **Set APP_ENV ke production:**

Edit file `.env`:
```env
APP_ENV=production
APP_DEBUG=false
```

2. **Optimize Autoload:**

```bash
composer install --optimize-autoloader --no-dev
```

3. **Cache Configuration:**

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

4. **Set Permission (Linux/Mac):**

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## Akses Aplikasi

### **Login Admin**

1. Buka browser dan akses aplikasi: **http://localhost:8000** (atau URL sesuai konfigurasi)
2. Klik **Login** atau akses langsung: **http://localhost:8000/login**
3. Masukkan kredensial:
   - **Email**: `admin@platform.com`
   - **Password**: `password123`
4. Setelah login, Anda akan diarahkan ke dashboard admin

### **Login User**

1. Akses: **http://localhost:8000/user/login**
2. Masukkan kredensial:
   - **Email**: `john.doe@example.com`
   - **Password**: `password123`
3. Setelah login, Anda akan diarahkan ke dashboard user

### **Registrasi User Baru**

1. Akses: **http://localhost:8000/user/register**
2. Isi form registrasi:
   - Nama lengkap
   - Email
   - Password
   - Nomor telepon (opsional)
3. Setelah registrasi, verifikasi email (jika fitur email verification aktif)

---

## Troubleshooting

### **Masalah Umum dan Solusi**

#### **1. Error: "Composer not found"**

**Solusi:**
- Install Composer terlebih dahulu
- Pastikan Composer ada di PATH environment
- Windows: Restart Command Prompt setelah install Composer

#### **2. Error: "PHP extension X is missing"**

**Solusi:**
- Aktifkan ekstensi PHP yang diperlukan di file `php.ini`
- Restart web server setelah mengubah `php.ini`

**Contoh untuk Windows (XAMPP):**
```ini
extension=curl
extension=fileinfo
extension=mbstring
extension=openssl
extension=pdo_mysql
```

#### **3. Error: "SQLSTATE[HY000] [2002] Connection refused"**

**Solusi:**
- Pastikan MySQL/MariaDB sudah berjalan
- Periksa konfigurasi database di file `.env`
- Pastikan `DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD` sudah benar

#### **4. Error: "The stream or file could not be opened"**

**Solusi:**
- Pastikan folder `storage` dan `bootstrap/cache` memiliki permission write
- Jalankan: `php artisan storage:link`
- Linux/Mac: `chmod -R 775 storage bootstrap/cache`

#### **5. Error: "Vite manifest not found"**

**Solusi:**
- Jalankan: `npm run build`
- Pastikan file `public/build/manifest.json` ada
- Jika menggunakan dev mode, jalankan: `npm run dev`

#### **6. Error: "419 Page Expired"**

**Solusi:**
- Pastikan `APP_KEY` sudah di-generate: `php artisan key:generate`
- Clear cache: `php artisan config:clear`
- Pastikan session driver sudah dikonfigurasi dengan benar

#### **7. Error: "Class 'X' not found"**

**Solusi:**
- Jalankan: `composer dump-autoload`
- Pastikan semua dependency sudah terinstall: `composer install`

#### **8. Error: "Permission denied" (Linux/Mac)**

**Solusi:**
```bash
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R www-data:www-data storage bootstrap/cache
```

#### **9. Error: "Port 8000 already in use"**

**Solusi:**
- Gunakan port lain: `php artisan serve --port=8001`
- Atau tutup aplikasi yang menggunakan port 8000

#### **10. Error: "npm ERR! code ELIFECYCLE"**

**Solusi:**
- Hapus folder `node_modules` dan file `package-lock.json`
- Jalankan: `npm install` lagi
- Pastikan versi Node.js sudah sesuai (18.x atau lebih tinggi)

---

## Checklist Instalasi

Gunakan checklist berikut untuk memastikan semua langkah sudah dilakukan:

- [ ] PHP 8.2+ terinstall dan dapat diakses
- [ ] Composer terinstall dan dapat diakses
- [ ] Node.js dan NPM terinstall
- [ ] MySQL/MariaDB terinstall dan berjalan
- [ ] File ZIP sudah diekstrak
- [ ] `composer install` berhasil
- [ ] `npm install` berhasil
- [ ] File `.env` sudah dibuat dan dikonfigurasi
- [ ] `php artisan key:generate` berhasil
- [ ] Database sudah dibuat
- [ ] Konfigurasi database di `.env` sudah benar
- [ ] `php artisan migrate` berhasil
- [ ] `php artisan db:seed` berhasil
- [ ] `php artisan storage:link` berhasil
- [ ] `npm run build` berhasil
- [ ] Aplikasi dapat diakses di browser
- [ ] Login admin berhasil
- [ ] Login user berhasil

---

## Informasi Tambahan

### **Struktur Folder Penting**

```
platform-digital-app/
├── app/                    # Kode aplikasi (Controllers, Models, dll)
├── bootstrap/              # File bootstrap aplikasi
├── config/                 # File konfigurasi
├── database/
│   ├── migrations/         # File migration database
│   └── seeders/           # File seeder data awal
├── public/                 # Folder public (web root)
│   ├── index.php          # Entry point aplikasi
│   └── storage/           # Link ke storage/app/public
├── resources/
│   ├── views/             # File Blade template
│   ├── css/               # File CSS
│   └── js/                # File JavaScript
├── routes/                 # File routing
│   └── web.php           # Route web
├── storage/                # File storage (upload, cache, log)
│   ├── app/
│   │   └── public/       # File yang di-upload
│   └── logs/             # File log aplikasi
└── vendor/                 # Dependencies PHP (dari Composer)
```

### **Command Artisan yang Berguna**

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize
php artisan optimize
php artisan config:cache
php artisan route:cache

# Database
php artisan migrate
php artisan migrate:rollback
php artisan migrate:refresh
php artisan db:seed

# Storage
php artisan storage:link

# List semua route
php artisan route:list
```

### **File Konfigurasi Penting**

- `.env` - Environment variables (database, mail, dll)
- `config/app.php` - Konfigurasi aplikasi
- `config/database.php` - Konfigurasi database
- `config/mail.php` - Konfigurasi email
- `routes/web.php` - Definisi route web

---

## Support dan Bantuan

Jika mengalami masalah yang tidak tercantum di troubleshooting:

1. Periksa file log di `storage/logs/laravel.log`
2. Aktifkan debug mode di `.env`: `APP_DEBUG=true`
3. Periksa dokumentasi Laravel: https://laravel.com/docs
4. Periksa dokumentasi sistem di `DOCUMENTATION.md`

---

**Selamat! Sistem Platform Digital App sudah siap digunakan.**

**PENTING:** Jangan lupa untuk mengubah password default setelah instalasi pertama kali!

