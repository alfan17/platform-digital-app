# Dokumentasi Sistem Platform Digital App

## Daftar Isi
1. [Deskripsi Sistem](#deskripsi-sistem)
2. [Role dan Fitur](#role-dan-fitur)
   - [User](#user)
   - [Admin](#admin)
3. [Struktur Database](#struktur-database)
4. [Relasi Database](#relasi-database)
5. [Model dan Relasi Eloquent](#model-dan-relasi-eloquent)

---

## Deskripsi Sistem

Platform Digital App adalah sistem berbasis web yang dibangun menggunakan **Laravel** untuk mengelola platform iklan digital. Sistem ini memiliki dua role utama yaitu **User** dan **Admin** dengan fitur-fitur yang berbeda sesuai dengan kebutuhan masing-masing role.

### Teknologi yang Digunakan
- **Framework**: Laravel
- **Database**: MySQL
- **Frontend**: Blade Templates dengan Tailwind CSS
- **Authentication**: Laravel Authentication

---

## Role dan Fitur

### User

User adalah pengguna biasa yang dapat melakukan berbagai aktivitas dalam platform. Berikut adalah fitur-fitur yang tersedia untuk User:

#### 1. **Autentikasi**
- Registrasi akun baru
- Login ke sistem
- Logout dari sistem
- Verifikasi email dengan kode verifikasi

#### 2. **Dashboard**
- **Home**: Halaman utama user
- **Account**: Informasi akun user
- **Setting**: Pengaturan profil user

#### 3. **Top Up Saldo**
- Melihat daftar top up yang pernah dilakukan
- Membuat request top up baru
- Memilih metode pembayaran
- Upload bukti pembayaran
- Melihat status pembayaran (pending, success, expired)

#### 4. **Pembelian Iklan (Buy Ads)**
- Melihat daftar produk/iklan yang tersedia
- Membuat order/pesanan iklan
- Memilih produk dengan durasi tertentu
- Melihat total harga pesanan

#### 5. **Transaksi**
- Melihat daftar semua transaksi/pesanan
- Melihat detail transaksi
- Melakukan pembayaran pesanan
- Download bukti pembayaran

#### 6. **Ads Account (Screening)**
- Upload informasi akun iklan untuk screening
- Mengisi link fans page
- Mengisi link website
- Mengisi link Google Drive
- Upload foto dan deskripsi
- Melihat status screening (review, rejected, approve)

---

### Admin

Admin adalah pengelola sistem yang memiliki akses penuh untuk mengelola semua aspek platform. Berikut adalah fitur-fitur yang tersedia untuk Admin:

#### 1. **Autentikasi**
- Login ke sistem admin
- Logout dari sistem

#### 2. **Dashboard**
- Overview statistik sistem
- Informasi ringkas tentang transaksi, top up, dan user

#### 3. **Manajemen User**
- Melihat daftar semua user
- Melihat detail user
- Mengelola data user

#### 4. **Manajemen Produk**
- CRUD (Create, Read, Update, Delete) produk/iklan
- Mengatur kategori produk
- Mengatur harga dan durasi produk
- Mengatur status produk (draft, active, paused, expired, rejected)

#### 5. **Manajemen Metode Pembayaran**
- CRUD metode pembayaran
- Mengatur informasi bank (nama bank, nama pemilik, nomor rekening)
- Mengatur tax, fee, dan kode unik
- Mengatur status aktif/tidak aktif metode pembayaran
- Upload logo bank

#### 6. **Manajemen Top Up**
- Melihat daftar semua top up
- Melihat detail top up
- Validasi top up (approve/reject)
- Unvalidate top up (membatalkan validasi)
- Export laporan top up ke Excel
- Export laporan top up ke PDF
- Filter berdasarkan status, tanggal, bulan, dan tahun

#### 7. **Manajemen Transaksi**
- Melihat daftar semua transaksi/pesanan
- Melihat detail transaksi
- Melihat status pesanan (pending, paid, process, expired)

#### 8. **Manajemen Screening**
- Melihat daftar screening dari user
- Review data screening
- Approve atau reject screening
- Memberikan catatan admin untuk revisi

---

## Struktur Database

Sistem ini menggunakan database MySQL dengan struktur tabel sebagai berikut:

### 1. **users**
Tabel untuk menyimpan data pengguna (baik user maupun admin).

| Kolom | Tipe Data | Deskripsi |
|-------|-----------|-----------|
| id | BIGINT | Primary key |
| name | VARCHAR | Nama lengkap user |
| email | VARCHAR | Email user (unique) |
| password | VARCHAR | Password ter-hash |
| no_telp | VARCHAR(20) | Nomor telepon |
| mb_id | VARCHAR(255) | ID MB (opsional) |
| referral_code | VARCHAR(255) | Kode referral |
| role | VARCHAR(1) | Role user ('1' = Admin, '0' = User) |
| saldo | DECIMAL(15,2) | Saldo user (default: 0) |
| verification_code | VARCHAR | Kode verifikasi email |
| verification_expires_at | TIMESTAMP | Waktu kadaluarsa kode verifikasi |
| email_verified_at | TIMESTAMP | Waktu verifikasi email |
| remember_token | VARCHAR | Token untuk remember me |
| created_at | TIMESTAMP | Waktu pembuatan |
| updated_at | TIMESTAMP | Waktu update |

### 2. **method_payments**
Tabel untuk menyimpan metode pembayaran yang tersedia.

| Kolom | Tipe Data | Deskripsi |
|-------|-----------|-----------|
| id | BIGINT | Primary key |
| bank | VARCHAR | Nama bank |
| owner_name | VARCHAR | Nama pemilik rekening |
| no_rekening | VARCHAR | Nomor rekening |
| tax | DECIMAL(10,2) | Pajak (default: 0) |
| fee | DECIMAL(10,2) | Biaya transaksi (default: 0) |
| kode_unik | DECIMAL(10,2) | Kode unik transaksi (default: 0) |
| description | TEXT | Deskripsi metode pembayaran |
| is_active | BOOLEAN | Status aktif (default: true) |
| logo | VARCHAR | Path logo bank |
| created_at | TIMESTAMP | Waktu pembuatan |
| updated_at | TIMESTAMP | Waktu update |

### 3. **products**
Tabel untuk menyimpan produk/iklan yang tersedia.

| Kolom | Tipe Data | Deskripsi |
|-------|-----------|-----------|
| id | BIGINT | Primary key |
| name | VARCHAR | Nama produk/iklan |
| category | VARCHAR | Kategori produk |
| price | DECIMAL(15,2) | Harga produk |
| duration | INTEGER | Durasi iklan |
| type_duration | VARCHAR(20) | Tipe durasi (hari, minggu, bulan) |
| status | ENUM | Status: 'draft', 'active', 'paused', 'expired', 'rejected' (default: 'draft') |
| created_at | TIMESTAMP | Waktu pembuatan |
| updated_at | TIMESTAMP | Waktu update |

### 4. **top_ups**
Tabel untuk menyimpan data top up saldo.

| Kolom | Tipe Data | Deskripsi |
|-------|-----------|-----------|
| id | BIGINT | Primary key |
| user_id | BIGINT | Foreign key ke users |
| transaction_id | VARCHAR | ID transaksi unik |
| amount | DECIMAL(15,2) | Jumlah top up |
| total_amount | DECIMAL(15,2) | Total jumlah (termasuk fee/tax) |
| method_payment_id | BIGINT | Foreign key ke method_payments |
| payment_status | ENUM | Status: 'pending', 'success', 'expired' (default: 'pending') |
| expired_at | TIMESTAMP | Waktu kadaluarsa pembayaran |
| proof_of_payment | TEXT | Path bukti pembayaran |
| processed_by | BIGINT | Foreign key ke users (admin yang memproses) |
| ip_address | VARCHAR | IP address user saat top up |
| created_at | TIMESTAMP | Waktu pembuatan |
| updated_at | TIMESTAMP | Waktu update |

### 5. **orders**
Tabel untuk menyimpan data pesanan/order.

| Kolom | Tipe Data | Deskripsi |
|-------|-----------|-----------|
| id | BIGINT | Primary key |
| invoice_number | VARCHAR | Nomor invoice (unique) |
| user_id | BIGINT | Foreign key ke users |
| same_duration | TINYINT | Apakah semua item memiliki durasi sama (0/1) |
| total_item | INTEGER | Total item dalam pesanan |
| status | ENUM | Status: 'pending', 'paid', 'process', 'expired' (default: 'pending') |
| expired_at | TIMESTAMP | Waktu kadaluarsa pesanan |
| created_at | TIMESTAMP | Waktu pembuatan |
| updated_at | TIMESTAMP | Waktu update |

### 6. **order_details**
Tabel untuk menyimpan detail item dalam setiap pesanan.

| Kolom | Tipe Data | Deskripsi |
|-------|-----------|-----------|
| id | BIGINT | Primary key |
| order_id | BIGINT | Foreign key ke orders |
| item_name | VARCHAR | Nama item |
| quantity | INTEGER | Jumlah item |
| duration | INTEGER | Durasi item |
| price | INTEGER | Harga per item |
| total_price | INTEGER | Total harga item |
| created_at | TIMESTAMP | Waktu pembuatan |
| updated_at | TIMESTAMP | Waktu update |

### 7. **mutations**
Tabel untuk menyimpan riwayat mutasi saldo (credit/debit).

| Kolom | Tipe Data | Deskripsi |
|-------|-----------|-----------|
| id | BIGINT | Primary key |
| user_id | BIGINT | Foreign key ke users |
| type | ENUM | Tipe: 'credit' (tambah saldo) atau 'debit' (kurang saldo) |
| amount | DECIMAL(15,2) | Jumlah mutasi |
| previous_balance | DECIMAL(15,2) | Saldo sebelum mutasi |
| new_balance | DECIMAL(15,2) | Saldo setelah mutasi |
| description | TEXT | Deskripsi mutasi |
| created_at | TIMESTAMP | Waktu pembuatan |
| updated_at | TIMESTAMP | Waktu update |

### 8. **screenings**
Tabel untuk menyimpan data screening akun iklan dari user.

| Kolom | Tipe Data | Deskripsi |
|-------|-----------|-----------|
| id | BIGINT | Primary key |
| order_id | BIGINT | Foreign key ke orders |
| link_fans_page | VARCHAR | Link fans page |
| link_website | VARCHAR | Link website |
| link_gdrive | VARCHAR | Link Google Drive |
| description | JSON | Array deskripsi (multiple) |
| foto | JSON | Array path foto (multiple) |
| status | ENUM | Status: 'review', 'rejected', 'approve' (default: 'review') |
| admin_notes | TEXT | Catatan dari admin untuk revisi |
| created_at | TIMESTAMP | Waktu pembuatan |
| updated_at | TIMESTAMP | Waktu update |

### 9. **transaction** (Opsional)
Tabel untuk menyimpan riwayat transaksi (saat ini tidak digunakan, menggunakan orders sebagai gantinya).

---

## Relasi Database

Berikut adalah diagram relasi antar tabel dalam database:

```
┌─────────────┐
│    users    │
│─────────────│
│ id (PK)     │
│ name        │
│ email       │
│ role        │
│ saldo       │
└──────┬──────┘
       │
       │ 1:N
       ├─────────────────────────────────────┐
       │                                     │
       │                                     │
┌──────▼──────┐                    ┌─────────▼────────┐
│  top_ups    │                    │     orders       │
│─────────────│                    │──────────────────│
│ id (PK)     │                    │ id (PK)          │
│ user_id(FK) │                    │ user_id (FK)     │
│ method_     │                    │ invoice_number   │
│   payment_  │                    │ status           │
│   id (FK)   │                    └─────────┬────────┘
│ amount      │                             │
│ status      │                             │ 1:1
│ processed_  │                             │
│   by (FK)   │                             │
└──────┬──────┘                             │
       │                                    │
       │ N:1                                │
       │                                    │
┌──────▼──────────┐                ┌────────▼─────────┐
│ method_payments │                │ order_details    │
│─────────────────│                │──────────────────│
│ id (PK)         │                │ id (PK)          │
│ bank            │                │ order_id (FK)    │
│ no_rekening     │                │ item_name        │
│ is_active       │                │ quantity         │
└─────────────────┘                │ price            │
                                   └──────────────────┘
                                            │
                                            │
                                   ┌────────▼─────────┐
                                   │   screenings     │
                                   │──────────────────│
                                   │ id (PK)          │
                                   │ order_id (FK)    │
                                   │ link_fans_page   │
                                   │ link_website     │
                                   │ status           │
                                   └──────────────────┘

┌─────────────┐
│    users    │
│─────────────│
│ id (PK)     │
└──────┬──────┘
       │
       │ 1:N
       │
┌──────▼──────┐
│  mutations  │
│─────────────│
│ id (PK)     │
│ user_id(FK) │
│ type        │
│ amount      │
│ description │
└─────────────┘
```

### Penjelasan Relasi:

1. **users → top_ups** (1:N)
   - Satu user dapat memiliki banyak top up
   - Foreign key: `top_ups.user_id` → `users.id`
   - On delete: CASCADE

2. **users → orders** (1:N)
   - Satu user dapat memiliki banyak order
   - Foreign key: `orders.user_id` → `users.id`
   - On delete: CASCADE

3. **users → mutations** (1:N)
   - Satu user dapat memiliki banyak mutasi saldo
   - Foreign key: `mutations.user_id` → `users.id`
   - On delete: CASCADE

4. **users → top_ups (processed_by)** (1:N)
   - Satu admin dapat memproses banyak top up
   - Foreign key: `top_ups.processed_by` → `users.id`
   - On delete: SET NULL

5. **method_payments → top_ups** (1:N)
   - Satu metode pembayaran dapat digunakan untuk banyak top up
   - Foreign key: `top_ups.method_payment_id` → `method_payments.id`
   - On delete: SET NULL

6. **orders → order_details** (1:N)
   - Satu order dapat memiliki banyak detail item
   - Foreign key: `order_details.order_id` → `orders.id`
   - On delete: CASCADE

7. **orders → screenings** (1:1)
   - Satu order memiliki satu screening
   - Foreign key: `screenings.order_id` → `orders.id`
   - On delete: CASCADE

---

## Model dan Relasi Eloquent

### 1. **User Model**

**Relasi:**
- `hasMany(TopUp::class)` - User memiliki banyak top up
- `hasMany(Order::class)` - User memiliki banyak order
- `hasMany(Mutation::class)` - User memiliki banyak mutasi

**Fillable:**
- name, email, password, no_telp, mb_id, referral_code, role, verification_code, verification_expires_at, saldo

### 2. **TopUp Model**

**Relasi:**
- `belongsTo(User::class)` - Top up dimiliki oleh user
- `belongsTo(MethodPayment::class)` - Top up menggunakan metode pembayaran
- `belongsTo(User::class, 'processed_by')` - Top up diproses oleh admin

**Fillable:**
- user_id, transaction_id, amount, total_amount, method_payment_id, payment_status, expired_at, proof_of_payment, processed_by, ip_address

**Scopes:**
- `byStatus($status)` - Filter berdasarkan status
- `byDateRange($startDate, $endDate)` - Filter berdasarkan range tanggal
- `byMonth($year, $month)` - Filter berdasarkan bulan
- `byYear($year)` - Filter berdasarkan tahun

### 3. **Order Model**

**Relasi:**
- `belongsTo(User::class)` - Order dimiliki oleh user
- `hasMany(OrderDetail::class)` - Order memiliki banyak detail
- `hasOne(Screening::class)` - Order memiliki satu screening

**Fillable:**
- invoice_number, user_id, same_duration, total_item, status

**Casts:**
- same_duration → boolean
- date_order → date

### 4. **OrderDetail Model**

**Relasi:**
- `belongsTo(Order::class)` - Detail dimiliki oleh order

**Fillable:**
- order_id, item_name, quantity, duration, price, total_price

### 5. **Product Model**

**Fillable:**
- name, category, price, duration, type_duration, status

**Scopes:**
- `active()` - Produk dengan status active
- `draft()` - Produk dengan status draft
- `expired()` - Produk dengan status expired

**Accessors:**
- `formatted_price` - Format harga dengan Rupiah
- `status_badge` - Badge warna untuk status
- `status_text` - Teks status dalam bahasa Indonesia

### 6. **Mutation Model**

**Relasi:**
- `belongsTo(User::class)` - Mutasi dimiliki oleh user

**Fillable:**
- user_id, type, amount, previous_balance, new_balance, description

**Casts:**
- amount, previous_balance, new_balance → decimal:2

### 7. **Screening Model**

**Relasi:**
- `belongsTo(Order::class)` - Screening dimiliki oleh order

**Fillable:**
- order_id, link_fans_page, link_website, link_gdrive, description, foto, status, admin_notes

**Casts:**
- description → array
- foto → array

**Methods:**
- `checkCompleteness()` - Mengecek kelengkapan data screening

### 8. **MethodPayment Model**

**Fillable:**
- bank, owner_name, no_rekening, tax, fee, kode_unik, description, is_active, logo

**Casts:**
- tax, fee, kode_unik → decimal:2
- is_active → boolean

---

## Alur Kerja Sistem

### Alur Top Up Saldo

1. User membuat request top up dengan memilih jumlah dan metode pembayaran
2. Sistem menghasilkan `transaction_id` unik dan menghitung `total_amount` (termasuk fee/tax/kode unik)
3. User upload bukti pembayaran
4. Admin memvalidasi top up (approve/reject)
5. Jika approve, saldo user ditambah dan dibuat record di `mutations`
6. Status top up berubah menjadi 'success'

### Alur Pembelian Iklan

1. User memilih produk/iklan yang ingin dibeli
2. User membuat order dengan detail produk (quantity, duration)
3. Sistem membuat invoice dan menghitung total harga
4. User melakukan pembayaran (menggunakan saldo atau metode pembayaran lain)
5. Setelah pembayaran berhasil, user upload data screening
6. Admin review screening dan approve/reject
7. Jika approve, order status berubah menjadi 'process'

### Alur Mutasi Saldo

Setiap perubahan saldo user akan dicatat di tabel `mutations`:
- **Credit**: Top up berhasil, refund, dll
- **Debit**: Pembelian iklan, biaya transaksi, dll

Setiap mutasi menyimpan:
- Saldo sebelum (`previous_balance`)
- Jumlah mutasi (`amount`)
- Saldo setelah (`new_balance`)
- Deskripsi mutasi (`description`)

---

## Catatan Penting

1. **Role User**: 
   - Role disimpan sebagai string ('1' untuk Admin, '0' untuk User)
   - Middleware 'user' digunakan untuk membedakan akses user dan admin

2. **Status Produk**:
   - `draft`: Produk masih dalam draft
   - `active`: Produk aktif dan dapat dibeli
   - `paused`: Produk dijeda sementara
   - `expired`: Produk sudah kadaluarsa
   - `rejected`: Produk ditolak

3. **Status Top Up**:
   - `pending`: Menunggu pembayaran/validasi
   - `success`: Top up berhasil
   - `expired`: Top up kadaluarsa

4. **Status Order**:
   - `pending`: Menunggu pembayaran
   - `paid`: Sudah dibayar
   - `process`: Sedang diproses
   - `expired`: Order kadaluarsa

5. **Status Screening**:
   - `review`: Sedang direview admin
   - `rejected`: Ditolak
   - `approve`: Disetujui

---

**Dokumentasi ini dibuat untuk membantu memahami struktur dan alur kerja sistem Platform Digital App.**

