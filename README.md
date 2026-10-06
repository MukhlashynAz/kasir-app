# Kasir App

Aplikasi POS (Point of Sale) berbasis Laravel untuk membantu UMKM mengelola produk, stok, transaksi, kasir, dan laporan penjualan.

Project ini dikembangkan sebagai prototype SaaS POS dengan konsep multi-tenant, sehingga satu sistem dapat digunakan oleh beberapa bisnis dengan data yang terisolasi berdasarkan bisnis masing-masing.

## Tech Stack

- Laravel
- PHP 8.3
- MySQL
- Blade
- Tailwind CSS
- Laravel Breeze
- Vite
- JavaScript
- Laragon (development)

## Role

### Super Admin

Mengelola bisnis/tenant yang menggunakan sistem.

Fitur:

- Melihat daftar tenant
- Membuat tenant baru
- Mengaktifkan tenant
- Menonaktifkan/suspend tenant
- Melihat kategori produk tenant
- Menghapus tenant

### Owner

Mengelola operasional bisnis.

Fitur:

- Dashboard bisnis
- Manajemen kategori
- Manajemen produk
- Manajemen stok
- Manajemen kasir
- Transaksi
- Riwayat transaksi
- Laporan
- Monitoring stok rendah

### Cashier

Digunakan untuk operasional transaksi.

Fitur:

- POS/Kasir
- Pencarian produk
- Filter kategori
- Keranjang transaksi
- Discount
- Pembayaran Cash
- Pembayaran QRIS (prototype)
- Pembayaran Transfer (prototype)
- Riwayat transaksi

## Fitur Utama

- Multi-tenant business
- Role-based access
- Product management
- Category management
- Stock management
- Cashier management
- Point of Sale
- Transaction history
- Transaction detail
- Sales report
- Stock protection
- Cash payment
- QRIS payment prototype
- Transfer payment prototype
- Tenant activation/suspension
- Owner password setup melalui invitation
- Responsive interface

## Payment Flow

### Cash

Transaksi langsung berstatus `Paid`.

Stok produk akan dikurangi setelah transaksi berhasil disimpan.

### Transfer

Transaksi langsung berstatus `Paid`.

Stok produk akan dikurangi setelah transaksi berhasil disimpan.

### QRIS

QRIS masih menggunakan prototype flow.

Transaksi dibuat dengan status `Pending`, memiliki payment reference dan waktu expired.

Stok belum dikurangi selama pembayaran masih pending.

## Requirements

Pastikan environment berikut tersedia:

- PHP >= 8.3
- Composer
- Node.js & npm
- MySQL
- Git
- Laragon (untuk development Windows)

## Installation

Clone repository:

```bash
git clone https://github.com/MukhlashynAz/kasir-app.git