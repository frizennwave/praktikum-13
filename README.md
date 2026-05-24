<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400"></a></p>

# 🛍️ Larashop — Praktikum 13

Aplikasi toko online sederhana berbasis **Laravel 13** dengan sistem autentikasi, manajemen produk, kategori, tag, order, dan profil pengguna. Dibangun menggunakan **Laravel Sail** (Docker) dengan database **PostgreSQL**.

---

### Login
![Login](./public/images/login.png)

### Products
![Products](./public/images/products.png)

### Product
![Product](./public/images/product.png)

### Profile
![Profile](./public/images/profile.png)

---

## 🧰 Tech Stack

| Komponen | Detail |
|---|---|
| Framework | Laravel 13.x |
| PHP | ^8.3 |
| Database | PostgreSQL 18 (via Docker) |
| Frontend | Tailwind CSS v4 + Vite 8 |
| Dev Environment | Laravel Sail (Docker) |
| Auth | Custom (username atau email) |

---

## 🚀 Instalasi & Setup

### 1. Clone repository

```bash
git clone https://github.com/frizennwave/praktikum-13.git
cd praktikum-13
```

### 2. Salin file environment

```bash
cp .env.example .env
```

### 3. Install dependensi PHP

```bash
composer install
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Jalankan Laravel Sail

```bash
./vendor/bin/sail up -d
```

> 💡 **Tips:** Tambahkan alias agar lebih praktis:
> ```bash
> alias sail='./vendor/bin/sail'
> ```

### 6. Jalankan migration & seeder

```bash
sail artisan migrate:fresh --seed
```

### 7. Install & build frontend

```bash
npm install
npm run build
```

### 8. Akses aplikasi

Buka browser dan kunjungi: **http://localhost**

---

## 🔐 Akun Default

Setelah menjalankan seeder, gunakan akun berikut untuk login:

| Field | Value |
|---|---|
| Username | `admin` |
| Email | `admin@toko.com` |
| Password | `password` |

> Login bisa menggunakan **username** atau **email**.

---

## 🗂️ Struktur Database

```
users
 └── profiles       (One to One)
 └── orders         (One to Many)
      └── order_items (One to Many)
           └── products

categories
 └── products       (One to Many)
      └── tags      (Many to Many via product_tag)
```

### Tabel-tabel

| Tabel | Keterangan |
|---|---|
| `users` | Data pengguna (username, email, password) |
| `profiles` | Profil detail pengguna (phone, address, birthdate) |
| `categories` | Kategori produk |
| `products` | Data produk (nama, harga, stok, dll) |
| `tags` | Label/tag untuk produk |
| `product_tag` | Pivot many-to-many produk & tag |
| `orders` | Order transaksi pengguna |
| `order_items` | Item dalam setiap order |

---

## 🔗 Routes

| Method | URI | Keterangan |
|---|---|---|
| GET | `/login` | Form login |
| POST | `/login` | Proses login |
| POST | `/logout` | Logout |
| GET | `/` | Redirect ke `/products` |
| GET/POST | `/products` | Daftar & tambah produk |
| GET/PUT/DELETE | `/products/{id}` | Detail, edit, hapus produk |
| GET/POST | `/categories` | Daftar & tambah kategori |
| GET/POST | `/tags` | Daftar & tambah tag |
| GET/POST | `/orders` | Daftar & buat order |
| GET/POST | `/profiles` | Daftar & buat profil |

> Semua route (kecuali login) dilindungi middleware `auth`.

---

## 📦 Seeder

Seeder mengisi data awal secara otomatis:

- **6** kategori produk
- **22** produk (tersebar di semua kategori, dengan gambar di `public/images/`)
- **12** tag (dihubungkan ke produk secara random, tag `promo` dipastikan ada)
- **6** user dummy + profil masing-masing
- Order beserta order items untuk setiap user

```bash
# Jalankan ulang seeder (hapus semua data lama)
sail artisan migrate:fresh --seed
```

---

## ⚙️ Perintah Sail yang Sering Digunakan

```bash
# Jalankan container
sail up -d

# Matikan container
sail down

# Masuk ke Tinker (REPL)
sail artisan tinker

# Jalankan migration
sail artisan migrate

# Jalankan seeder saja
sail artisan db:seed

# Lihat semua route
sail artisan route:list

# Masuk ke shell container
sail shell

# Masuk ke PostgreSQL CLI
sail psql
```

---

## 🗄️ Konfigurasi Database (.env)

Project ini menggunakan **PostgreSQL** via Docker. Konfigurasi default:

```env
DB_CONNECTION=pgsql
DB_HOST=pgsql
DB_PORT=5432
DB_DATABASE=praktikum-13
DB_USERNAME=root
DB_PASSWORD=root
```

> ⚠️ `DB_HOST=pgsql` (bukan `127.0.0.1`) karena menggunakan Docker network internal Sail.

---

## 📁 Struktur Folder Penting

```
praktikum-13/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php
│   │   ├── CategoryController.php
│   │   ├── ProductController.php
│   │   ├── TagController.php
│   │   ├── OrderController.php
│   │   └── ProfileController.php
│   └── Models/
│       ├── User.php
│       ├── Profile.php
│       ├── Category.php
│       ├── Product.php
│       ├── Tag.php
│       ├── Order.php
│       └── OrderItem.php
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   └── images/          ← foto produk
├── resources/views/
│   ├── auth/login.blade.php
│   ├── layouts/app.blade.php
│   ├── products/
│   └── profiles/
└── routes/web.php
```

---

## 📝 Lisensi

Proyek ini dibuat untuk keperluan **praktikum akademik** — Pemrograman Web Berbasis Framework, Tahun Ajaran 2025/2026.
