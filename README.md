## Tentang Aplikasi

**WarkopPoint** adalah sistem manajemen stok yang dirancang khusus untuk UMKM di bidang makanan dan minuman. Aplikasi ini membantu pemilik usaha dan staff dalam:

- Mengelola data produk dan kategori
- Mencatat transaksi stok masuk dan keluar
- Memantau stok secara real-time
- Mendapatkan notifikasi ketika stok menipis
- Membuat laporan stok dan transaksi
- Mengelola user dengan role berbeda (Owner & Staff)

Dibangun dengan **Laravel 12** dan **Tailwind CSS v4.2**, aplikasi ini responsive dan dapat diakses dari desktop, tablet, maupun smartphone.

---

## Fitur Utama

### Untuk Owner

- **Dashboard Lengkap**
    - Ringkasan total produk, stok masuk, stok keluar
    - Grafik perbandingan stok masuk vs keluar (7 hari terakhir)
    - Alert produk dengan stok menipis/habis
    - Daftar produk yang perlu restock

- **Manajemen Produk**
    - CRUD produk lengkap dengan SKU auto-generate (WP-0001, WP-0002, ...)
    - Filter dan pencarian produk
    - Soft delete untuk menjaga riwayat transaksi
    - Detail produk dengan riwayat stok

- **Manajemen Kategori**
    - CRUD kategori produk
    - Hitung jumlah produk per kategori

- **Manajemen Stok**
    - Input stok masuk dengan harga beli
    - Input stok keluar dengan alasan (terjual, rusak, kadaluarsa, lainnya)
    - Update stok otomatis
    - Edit dan hapus transaksi dengan rollback stok
    - Filter transaksi berdasarkan periode dan produk

- **Laporan**
    - Laporan stok produk dengan filter kategori dan status
    - Laporan transaksi dengan filter periode
    - Export ke PDF

- **Manajemen User**
    - Tambah user staff
    - Edit dan nonaktifkan user
    - Kontrol akses berdasarkan role

### Untuk Staff

- **Dashboard Sederhana**
    - Daftar produk dengan stok terkini
    - Quick action ke form input stok

- **Input Stok Masuk/Keluar**
    - Akses penuh ke form input stok
    - Riwayat transaksi pribadi

- **Lihat Produk**
    - View only daftar produk

### Fitur Umum

- Notifikasi stok menipis di navbar dan dashboard
- Autentikasi dengan remember me dan validasi akun aktif
- Responsive design untuk mobile, tablet, dan desktop
- Loading states pada form submission
- Flash messages untuk notifikasi
- Icons menggunakan Lucide
- Export laporan ke PDF

---

## Tech Stack

| Layer              | Technology              |
| ------------------ | ----------------------- |
| **Backend**        | Laravel 12 (PHP 8.2+)   |
| **Frontend**       | Tailwind CSS v4.2 (CDN) |
| **Database**       | MySQL / MariaDB         |
| **Charts**         | Chart.js 4.4            |
| **Icons**          | Lucide Icons            |
| **Fonts**          | Inter (Google Fonts)    |
| **PDF**            | DomPDF (Laravel)        |
| **Authentication** | Laravel Manual Auth     |

---

## Instalasi

### Persyaratan Sistem

- PHP 8.2 atau lebih tinggi
- Composer
- MySQL/MariaDB
- Web server (Apache/Nginx) atau PHP built-in server

### 1. Clone Repository

```bash
git clone https://github.com/yourusername/warkop-point.git
cd warkop-point
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Environment

Copy file `.env.example` ke `.env`:

```bash
# Windows
copy .env.example .env

# Linux/Mac
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env` dan sesuaikan dengan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=warkop_point
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Jalankan Migration & Seeder

```bash
php artisan migrate:fresh --seed
```

Seeder otomatis membuat 2 user (Owner & Staff), 5 kategori produk, dan 20 produk sample.

### 6. Jalankan Development Server

```bash
php artisan serve
```

Buka browser dan akses: **http://localhost:8000**

## Database Schema

Aplikasi menggunakan 5 tabel utama:

- **users** - Data user (Owner & Staff) dengan role dan status aktif
- **categories** - Kategori produk
- **products** - Data produk dengan SKU, harga, stok (soft delete)
- **stock_ins** - Transaksi stok masuk
- **stock_outs** - Transaksi stok keluar dengan alasan

### Tabel `stock_outs`

Menyimpan transaksi stok keluar

```
- id (PK)
- product_id (FK)
- user_id (FK)
- quantity
- reason (enum: sold, damaged, expired, other)
- sale_price (nullable)
- note
- date
- timestamps
```

---

## Role & Permissions

| Fitur                               | Owner | Staff |
| ----------------------------------- | :---: | :---: |
| Dashboard dengan Statistik & Grafik |   ✓   |   -   |
| Dashboard Sederhana                 |   -   |   ✓   |
| Manajemen Produk (CRUD)             |   ✓   | View  |
| Manajemen Kategori (CRUD)           |   ✓   |   -   |
| Input Stok Masuk                    |   ✓   |   ✓   |
| Input Stok Keluar                   |   ✓   |   ✓   |
| Edit/Hapus Transaksi Stok           |   ✓   |   ✓   |
| Laporan & Export PDF                |   ✓   |   -   |
| Manajemen User                      |   ✓   |   -   |

---

## Alur Kerja Stok

**Stok Masuk**

1. User input stok masuk (produk, jumlah, harga beli, tanggal)
2. Sistem validasi input
3. Sistem otomatis menambah `current_stock += quantity`
4. Data tersimpan di tabel `stock_ins`

**Stok Keluar**

1. User input stok keluar (produk, jumlah, alasan, tanggal)
2. Sistem validasi: `quantity <= current_stock`
3. Sistem otomatis mengurangi `current_stock -= quantity`
4. Data tersimpan di tabel `stock_outs`

**Edit Transaksi**

1. User edit transaksi
2. Sistem rollback stok lama dari database
3. Sistem apply perubahan stok baru
4. Data transaksi diupdate

**Hapus Transaksi**

1. User hapus transaksi
2. Sistem rollback perubahan stok (stok masuk dikurangi, stok keluar ditambah)
3. Data transaksi dihapus

---

## Struktur Project

```
warkop_point/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/                       # Login & Register
│   │   │   ├── DashboardController.php     # Dashboard owner & staff
│   │   │   ├── CategoryController.php      # CRUD kategori
│   │   │   ├── ProductController.php       # CRUD produk (soft delete)
│   │   │   ├── StockInController.php       # Transaksi stok masuk
│   │   │   ├── StockOutController.php      # Transaksi stok keluar
│   │   │   ├── ReportController.php        # Generate laporan PDF
│   │   │   └── UserController.php          # Manajemen user
│   │   └── Middleware/
│   │       └── RoleMiddleware.php          # Role-based access control
│   ├── Models/
│   │   ├── User.php
│   │   ├── Category.php
│   │   ├── Product.php
│   │   ├── StockIn.php
│   │   └── StockOut.php
│   └── Providers/
│       └── AppServiceProvider.php          # View composer (low stock notif)
├── config/                                 # Konfigurasi Laravel
│   ├── app.php                             # App config (timezone, locale)
│   ├── auth.php                            # Auth config
│   └── database.php                        # Database config
├── database/
│   ├── migrations/                         # Schema database (5 tables)
│   └── seeders/                            # Sample data (User, Category, Product)
├── public/
│   ├── index.php                           # Entry point
│   └── assets/
│       └── logo_warkop_point.jpg           # Logo untuk PDF
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php               # Main layout dengan sidebar
│       ├── auth/                           # Login page
│       ├── dashboard/                      # Dashboard owner & staff
│       ├── categories/                     # CRUD kategori
│       ├── products/                       # CRUD produk
│       ├── stock-ins/                      # Input & list stok masuk
│       ├── stock-outs/                     # Input & list stok keluar
│       ├── reports/                        # Laporan & template PDF
│       └── users/                          # Manajemen user staff
├── routes/
│   └── web.php                             # Route definitions
├── storage/                                # File storage & logs
├── tests/                                  # Unit & feature tests
├── vendor/                                 # Composer dependencies
├── .env.example                            # Environment template
├── artisan                                 # Laravel CLI
├── composer.json                           # PHP dependencies
└── README.md                               # Documentation
```

---

## Fitur Teknis

### Middleware

- **auth**: Validasi user sudah login
- **guest**: Validasi user belum login
- **role:owner**: Validasi user memiliki role owner

### Eloquent Relationships

```php
// User
User hasMany StockIn
User hasMany StockOut

// Category
Category hasMany Product

// Product
Product belongsTo Category
Product hasMany StockIn (with soft delete support)
Product hasMany StockOut (with soft delete support)

// StockIn & StockOut
StockIn belongsTo Product
StockIn belongsTo User
StockOut belongsTo Product
StockOut belongsTo User
```

### View Composer

Di `AppServiceProvider`, data `$lowStockCount` di-share ke semua views untuk badge notifikasi di navbar dan alert banner di dashboard.

### Form Validation

Setiap controller method memiliki validasi backend dengan required fields, data type validation, business logic validation, dan error messages dalam bahasa Indonesia.

### PDF Generation

Menggunakan package `barryvdh/laravel-dompdf` dengan template responsive untuk laporan dan custom styling sesuai tema WarkopPoint.

---

## Design System

**Tema Warna**

```css
Primary (Coffee)   : #6F4E37
Secondary (Latte)  : #C8A97E
Accent             : #8B6F47
Background         : #F9FAFB
Success            : #10B981
Warning            : #F59E0B
Danger             : #EF4444
```

**Typography**

- Font Family: Inter (Google Fonts)
- Font Weights: 300, 400, 500, 600, 700, 800
- Base Size: 16px

**Responsive Breakpoints**

- Mobile: < 640px (sm)
- Tablet: 640px - 1024px (md, lg)
- Desktop: ≥ 1024px (xl, 2xl)

---

## Deployment

### Production Checklist

1. Update Environment

    ```env
    APP_ENV=production
    APP_DEBUG=false
    APP_URL=https://yourdomain.com
    ```

2. Optimize Laravel

    ```bash
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    php artisan optimize
    ```

3. Set Permissions

    ```bash
    chmod -R 755 storage
    chmod -R 755 bootstrap/cache
    ```

4. Setup Web Server
    - Point document root ke `/public`
    - Configure virtual host
    - Setup SSL certificate

---

### PDF tidak ter-generate

- Pastikan package DomPDF ter-install: `composer require barryvdh/laravel-dompdf`
- Check logo path di file PDF blade
- Clear cache: `php artisan view:clear`

---

## Development

**Coding Conventions**

- camelCase untuk method dan variable
- snake_case untuk database columns
- PascalCase untuk class names
- Indentation: 4 spaces
- Line Length: Max 120 characters

**Testing**

```bash
php artisan test
```

---

## Roadmap

**Completed**

- Autentikasi manual (Login/Logout)
- Role-based access control
- Dashboard dengan statistik dan grafik
- CRUD Produk dengan soft delete
- CRUD Kategori
- Input stok masuk/keluar
- Laporan stok dan transaksi
- Export laporan ke PDF
- Responsive design
- Notifikasi stok menipis

---

## License

Proyek ini menggunakan MIT License - bebas digunakan untuk keperluan komersial maupun pribadi.

---

## Troubleshooting

**Error: "No application encryption key"**

```bash
php artisan key:generate
```

**Error: Database connection failed**

- Pastikan MySQL/MariaDB sudah running
- Check kredensial di file `.env`
- Pastikan database sudah dibuat
- Test koneksi: `php artisan migrate:status`

**Error: Permission denied**

```bash
# Windows (Run as Administrator)
icacls storage /grant Users:F /T
icacls bootstrap\cache /grant Users:F /T

# Linux/Mac
sudo chmod -R 755 storage
sudo chmod -R 755 bootstrap/cache
```

**Layout error / CSS tidak muncul**

- Clear browser cache (Ctrl + Shift + R)
- Pastikan koneksi internet stabil (Tailwind CDN)
- Check browser console untuk error

**PDF tidak ter-generate**

- Pastikan package DomPDF ter-install
- Check logo path di file PDF blade
- Clear cache: `php artisan view:clear`

---

**WarkopPoint** - Manajemen Stok untuk UMKM Indonesia

Made with Laravel | Powered by PHP | Styled with Tailwind CSS
