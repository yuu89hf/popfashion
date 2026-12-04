# Pop Fashion - Toko Hoodie Online

Aplikasi e-commerce sederhana berbasis **CodeIgniter 4** dan **SQLite3**.

## Kebutuhan
- PHP 8.2+ (ekstensi `intl`, `mbstring`, `sqlite3`)
- Composer (opsional, vendor sudah tersedia)

## Cara Menjalankan

1. Jalankan migrasi dan data awal (jika database belum dibuat):
   ```powershell
   php spark migrate
   php spark db:seed PopFashionSeeder
   ```

2. Jalankan server lokal:
   ```powershell
   php spark serve --port 8080
   ```
   Buka `http://localhost:8080`.

3. Akses dari HP / device lain di Wi-Fi yang sama:
   ```powershell
   php spark serve --host 0.0.0.0 --port 8080
   ```
   Lalu buka `http://<IP-Laptop>:8080` di browser HP.

## Akun Demo

| Peran | URL Login | Email | Password |
| :--- | :--- | :--- | :--- |
| Pembeli | `/login` | `customer@popfashion.id` | `customer123` |
| Admin | `/admin/login` | `admin@popfashion.id` | `admin123` |

## Fitur Utama

### Pembeli
- **Katalog & Galeri:** Cari produk, filter kategori, urutkan harga, dan lihat foto detail.
- **Keranjang & Checkout:** Pilih ukuran (`S`–`2XL`), atur jumlah, pilih kurir & metode bayar (Transfer Bank, QRIS/E-Wallet, COD).
- **Pesanan & Invoice:** Konfirmasi pembayaran, pantau progres pesanan, dan cetak bukti transaksi.

### Admin (`/admin`)
- **Produk & Kategori:** Tambah, edit, hapus, dan atur stok produk.
- **Pesanan:** Perbarui status pembayaran dan pengiriman dengan validasi alur (tidak bisa mundur atau diubah setelah selesai/batal; batal otomatis mengembalikan stok).
- **Laporan:** Rekap transaksi dan export CSV.
- **Log Aktivitas (`/admin/logs`):** Mencatat seluruh aksi admin secara permanen (tidak bisa diubah atau dihapus).

## Pengujian
```powershell
php tests/e2e_feature_test.php
```
