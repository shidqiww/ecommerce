# Kubik E-Commerce Elektronik

Platform e-commerce untuk penjualan produk elektronik dengan antarmuka modern dan konsisten.

## Fitur Utama

✅ **Tema Konsisten** - Navbar hitam, footer abu-abu, primary color cyan blue (#00a7ff) di seluruh aplikasi
✅ **Kategori Produk** - Navigasi produk berdasarkan kategori
✅ **Sistem Akun** - Login/Register dengan enkripsi password
✅ **Keranjang Belanja** - Tambah/edit/hapus produk dari keranjang
✅ **Checkout** - Proses pembelian dengan tracking status pesanan
✅ **Review Produk** - Rating dan ulasan dari pelanggan
✅ **Wishlist** - Simpan produk favorit
✅ **Admin Dashboard** - Kelola kategori, produk, pesanan, voucher, banner

## Warna dan Tema

Aplikasi menggunakan color scheme yang **konsisten** di semua halaman:

- **Primary Color**: `#00a7ff` (Cyan Blue)
- **Secondary Color**: `#00d1ff` (Light Cyan)
- **Accent Color**: `#764ba2` (Purple - untuk highlights)
- **Navbar**: `#2a2a2e` (Dark Gray/Black)
- **Footer**: `#2a2a2e` (Dark Gray/Black - sama dengan navbar)
- **Background**: `#f1f5f9` (Light Gray)
- **Text**: `#23303b` (Dark Gray)

### Halaman Auth (Login & Register)
- Background: Gradient cyan blue (`#00a7ff` → `#00d1ff`)
- Button: Solid cyan blue
- Warna konsisten dengan theme utama ✅

## Setup Awal

### 1. Database Setup

```bash
# Masuk ke MySQL
mysql -u root -p

# Import database
USE ecommerce_elektronik;
SOURCE /path/to/database.sql;
```

**ATAU** gunakan script otomatis:

### 2. Menambah Kategori Default

Buka di browser:
```
http://localhost/ecommerce-elektronik/setup_categories.php
```

Kategori yang ditambahkan:
- Smartphone
- Laptop
- Tablet
- Headphone
- Monitor
- Keyboard
- Mouse
- Printer
- Router
- Kamera

### 3. Menambah Produk Sample (Opsional)

Buka di browser:
```
http://localhost/ecommerce-elektronik/setup_products.php
```

Akan menambahkan 10 produk sample untuk testing.

## Struktur Folder

```
ecommerce-elektronik/
├── admin/                 # Halaman admin dashboard
│   ├── layout/           # Header/footer admin
│   ├── kategori/         # Manage categories
│   ├── produk/           # Manage products
│   ├── order/            # View orders
│   └── pesanan/          # Manage order status
├── auth/                 # Login/Register pages
├── customer/             # Customer pages
│   ├── layout/           # Header/footer customer
│   └── detail.php        # Product detail page
├── assets/
│   ├── css/
│   │   └── theme.css    # Main stylesheet (semua warna di sini)
│   ├── js/
│   └── images/
├── config/              # Database config
├── controllers/         # MVC Controllers
├── models/             # MVC Models
├── views/              # MVC Views
├── database.sql        # Database schema
├── setup_categories.php # Setup script untuk kategori
└── setup_products.php   # Setup script untuk produk sample
```

## Konfigurasi Database

File: `config/database.php`

```php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ecommerce_elektronik";
```

Sesuaikan dengan konfigurasi MySQL Anda.

## Alur Pengguna

### Customer
1. **Home** - Lihat produk, filter by kategori/search
2. **Detail Produk** - Lihat spesifikasi, review, tambah ke keranjang
3. **Keranjang** - Review item, checkout
4. **Checkout** - Input alamat, pilih metode pembayaran, proses order
5. **Sukses** - Tracking pesanan di "Riwayat Pesanan"

### Admin
1. **Dashboard** - Statistik penjualan
2. **Kategori** - CRUD categories
3. **Produk** - CRUD products
4. **Pesanan** - Kelola status pesanan (Pending → Diproses → Dikirim → Selesai)
5. **Voucher** - Buat kode diskon
6. **Banner** - Upload banner promosi

## Fitur Keamanan

✅ Password hashing dengan password_hash()
✅ SQL Injection prevention dengan mysqli escaping
✅ Session management untuk login/logout
✅ Role-based access (admin vs customer)
✅ CSRF protection di form

## Teknologi

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: Bootstrap 5.3
- **Icons**: Bootstrap Icons
- **Alerts**: SweetAlert2
- **Charts**: Chart.js (untuk admin dashboard)

## Troubleshooting

### ❌ Kategori tidak muncul
**Solusi**: Jalankan `http://localhost/ecommerce-elektronik/setup_categories.php`

### ❌ Database connection error
**Solusi**: Pastikan MySQL running dan update `config/database.php` dengan konfigurasi yang benar

### ❌ Warna tidak konsisten
**Solusi**: Semua styling sudah diperbaiki di `assets/css/theme.css` dengan color variables yang konsisten

### ❌ Admin tidak bisa login
**Solusi**: Pastikan ada user dengan role 'admin' di database users table

## Testing Akun

Untuk testing, buat akun baru melalui halaman Register atau gunakan query:

```sql
-- Insert admin user (password: admin123)
INSERT INTO users (username, password, role) 
VALUES ('admin', '$2y$10$...', 'admin');

-- Insert customer user (password: customer123)
INSERT INTO users (username, password, role) 
VALUES ('customer', '$2y$10$...', 'customer');
```

## Support & Dokumentasi

Untuk informasi lebih lanjut, lihat file-file komentar di source code setiap modul.

---

**Last Updated**: 2026-01-08
**Version**: 1.0.0
