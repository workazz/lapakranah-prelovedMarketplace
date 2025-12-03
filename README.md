# Lapak Ranah - Marketplace Barang Bekas Premium Sumatera Barat

Website marketplace barang bekas premium khusus Sumatera Barat dengan sistem rekber (rekening bersama) yang aman.

## Fitur Utama

### 3 Role User

- **Admin**: Verifikasi seller, konfirmasi pembayaran, kelola withdraw
- **Seller**: Jual barang, kelola produk, request withdraw
- **Buyer**: Beli barang, lihat produk

### Sistem Rekber 5%

- Buyer bayar 100% ke Lapak Ranah
- Admin konfirmasi pembayaran
- Seller menerima 95%, admin dapat 5% komisi
- Saldo admin tidak bisa diwithdraw

### Fitur Seller

- Dashboard seller dengan statistik
- Jual barang bekas premium
- Request withdraw (minimal Rp 100.000)
- Kelola saldo dan riwayat transaksi

### Fitur Admin

- Dashboard admin dengan total pendapatan 5%
- Verifikasi seller
- Konfirmasi pembayaran pesanan
- Kelola request withdraw seller

## Instalasi

1. Import database dari file `database.sql`
2. Konfigurasi koneksi database di `config.php`
3. Pastikan folder `uploads/` writable
4. Akses website melalui browser

## Default Admin Account

- Email: admin@lapakranah.com
- Password: admin123

## Teknologi

- PHP 8 Native (tanpa framework)
- MySQL Database
- Tailwind CSS (CDN)
- Google Fonts Inter
- Pure JavaScript

## Keamanan

- Session management
- File upload validation
- SQL injection protection
- XSS protection

## Catatan

- Password disimpan plain text (sesuai permintaan)
- Warna hanya #000000 dan #5800d4
- 100% responsive design
- Dark mode luxury design
