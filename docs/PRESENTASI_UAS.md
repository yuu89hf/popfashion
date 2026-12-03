# Dokumentasi & Bahan Presentasi UAS E-Commerce — Pop Fashion

Dokumen ini disusun sesuai ketentuan **Bagian D (Tahapan Pengerjaan)** dan **Bagian E (Ketentuan Presentasi)** pada [UAS E-Commerce.pdf](../../UAS%20E-Commerce.pdf).

---

## 1. Latar Belakang & Tujuan

* **Nama Aplikasi:** Pop Fashion
* **Jenis Produk:** Streetwear & Heavyweight Hoodies (unisex boxy fit, ukuran `S`–`2XL`)
* **Latar Belakang:** Penjualan produk fashion streetwear skala UMKM sering masih bergantung pada pemesanan manual lewat chat sehingga stok tidak sinkron, variasi harga ukuran sulit dilacak, dan pencatatan transaksi tidak terstruktur.
* **Tujuan:** Membangun aplikasi web e-commerce penuh berbasis **CodeIgniter 4** dan **SQLite3** yang mengelola katalog multi-sudut, penyesuaian harga per ukuran (`S`–`2XL`), keranjang belanja, checkout dengan perhitungan ongkir otomatis, bukti transaksi (invoice), serta panel admin lengkap dengan laporan penjualan & export CSV.

## 2. Permasalahan yang Diselesaikan

1. **Sinkronisasi Stok:** Stok produk otomatis berkurang di dalam database transaction (`CheckoutService::placeOrder`) saat checkout berhasil sehingga mencegah *overselling*.
2. **Transparansi Harga Ukuran & Ongkir:** Harga satuan menyesuaikan ukuran (`S` `-Rp 10.000`, `M` `-Rp 5.000`, `L` dasar, `XL` `+Rp 15.000`, `2XL` `+Rp 30.000`) dan ongkir dihitung otomatis (termasuk gratis ongkir Reguler untuk subtotal `>= Rp 500.000`).
3. **Pelacakan Status & Pembukuan Admin:** Pelanggan dapat memantau status pembayaran dan pesanan, sementara admin dapat memperbarui status serta mencetak atau mengekspor laporan penjualan ke CSV.

## 3. Teknologi yang Digunakan

* **Backend Framework:** CodeIgniter `v4.7.6` (PHP `8.3.33`, arsitektur MVC + Service layer)
* **Database:** SQLite3 (`writable/database/pop_fashion.sqlite`) dengan `foreignKeys = true`
* **Frontend UI/UX:** Bootstrap `6.0.0-alpha.2` (lokal, termasuk native `<dialog class="drawer">` menu mobile) + custom stylesheet editorial minimalis `public/assets/css/pop-fashion.css`, **HTMX `2.0.4`** (live search/filter & live cart), **Swiper `11`** (touch-swipe slider), **GLightbox `3.3.0`** (pinch-to-zoom lookbook), & **AdminLTE `v4.10.4`** + **DataTables `2.1.8` Responsive** (Admin Console)
* **Media Aset:** Seluruh 15 aset gambar produk & size chart dalam format `.webp`
* **Keamanan Aplikasi:**
  * Password hashing menggunakan `password_hash(..., PASSWORD_DEFAULT)` dan `password_verify()`
  * Proteksi **CSRF** global (`Config\Filters::$globals`) dan sanitasi karakter URI (`invalidchars`)
  * Pemisahan hak akses via `AuthFilter` (customer) dan `AdminFilter` (admin)
  * Query builder terparameterisasi (anti SQL injection) dan `esc()` pada seluruh output view (anti XSS)

---

## 4. Rancangan Sistem & Database

### A. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    users ||--o{ cart_items : "has"
    users ||--o{ orders : "places"
    categories ||--o{ products : "groups"
    products ||--o{ cart_items : "added_to"
    products ||--o{ order_items : "ordered_in"
    orders ||--|{ order_items : "contains"

    users {
        INTEGER id PK
        VARCHAR name
        VARCHAR email UK
        VARCHAR password_hash
        VARCHAR phone
        TEXT address
        VARCHAR role
    }
    categories {
        INTEGER id PK
        VARCHAR name
        VARCHAR slug UK
        TEXT description
    }
    products {
        INTEGER id PK
        INTEGER category_id FK
        VARCHAR name
        VARCHAR slug UK
        VARCHAR sku UK
        INTEGER price
        INTEGER stock
        VARCHAR image
        VARCHAR secondary_image
        TEXT gallery_images
        VARCHAR sizes
        INTEGER is_featured
    }
    cart_items {
        INTEGER id PK
        INTEGER user_id FK
        INTEGER product_id FK
        VARCHAR size
        INTEGER quantity
    }
    orders {
        INTEGER id PK
        VARCHAR order_code UK
        INTEGER user_id FK
        VARCHAR recipient_name
        VARCHAR recipient_phone
        TEXT shipping_address
        VARCHAR shipping_method
        INTEGER shipping_cost
        VARCHAR payment_method
        VARCHAR payment_status
        VARCHAR order_status
        INTEGER subtotal
        INTEGER total_amount
    }
    order_items {
        INTEGER id PK
        INTEGER order_id FK
        INTEGER product_id FK
        VARCHAR product_name
        VARCHAR size
        INTEGER unit_price
        INTEGER quantity
        INTEGER line_total
    }
```

### B. Flowchart Alur Transaksi Pelanggan

```mermaid
flowchart TD
    A["Katalog / Detail Produk"] --> B["Pilih Ukuran (S-2XL) & Jumlah"]
    B --> C{"Sudah Login?"}
    C -- "Belum" --> D["Redirect ke /login"]
    D --> C
    C -- "Sudah" --> E["Simpan ke cart_items"]
    E --> F["Halaman Keranjang (/cart)"]
    F --> G["Checkout (/checkout): Isi Alamat, Kurir & Metode Bayar"]
    G --> H{"Stok Cukup?"}
    H -- "Tidak" --> F
    H -- "Ya" --> I["DB Transaction: Buat Order, Order Items, Kurangi Stok, Kosongkan Cart"]
    I --> J["Halaman Invoice (/orders/{order_code})"]
    J --> K["Simulasi Konfirmasi Bayar -> Lunas & Diproses"]
```

### C. Use Case Diagram

```mermaid
flowchart LR
    Customer(["Customer"])
    Admin(["Administrator"])

    Customer --> UC1["Register & Login/Logout"]
    Customer --> UC2["Browse, Search & Filter Katalog + Gallery"]
    Customer --> UC3["Pilih Size & Kelola Keranjang"]
    Customer --> UC4["Checkout, Simulasi Bayar & Cetak Invoice"]
    Customer --> UC5["Lihat Riwayat & Status Pesanan"]

    Admin --> UA1["Login Admin Console"]
    Admin --> UA2["Dashboard KPI & Stok Rendah"]
    Admin --> UA3["CRUD Produk, Kategori & Update Stok"]
    Admin --> UA4["Lihat Data Pelanggan"]
    Admin --> UA5["Kelola & Update Status Pesanan"]
    Admin --> UA6["Laporan Penjualan, Print & Export CSV"]
```

---

## 5. Panduan Demonstrasi Aplikasi

### Akun Demo
* **Customer (`/login`):** `customer@popfashion.id` / `customer123`
* **Administrator (`/admin/login`):** `admin@popfashion.id` / `admin123`

### Skenario Demo Sisi Pelanggan
1. Buka `/` (Beranda): uji Hero Slider (`←` / `→` `01 / 04`) dan section Lookbook.
2. Buka `/about` dan `/gallery`: klik foto di Gallery untuk membuka lightbox & link produk, serta modal Size Chart.
3. Buka `/products`: uji pencarian kata kunci (mis. `Balaclava`), filter kategori, dan pengurutan harga.
4. Buka detail produk: klik thumbnail multi-sudut, zoom gambar, pilih ukuran (`S`–`2XL`) untuk melihat perubahan harga satuan, ubah jumlah (`+`/`−`) untuk melihat total harga live, lalu klik **Tambah ke Keranjang**.
5. Buka `/cart`: ubah jumlah item dan lanjut ke `/checkout`.

### Skenario Demo Transaksi & Pembayaran
1. Di `/checkout`: isi alamat, pilih kurir (`Reguler`, `Express`, atau `Same Day`), dan pilih salah satu metode bayar (`Transfer Bank`, `QRIS / E-Wallet`, atau `COD`).
2. Klik **Buat Pesanan Sekarang** untuk menghasilkan kode invoice (`PF-YYYYMMDD-XXXXXX`).
3. Di halaman Invoice (`/orders/{order_code}`): klik **Simulasi Konfirmasi Bayar Sekarang** untuk mengubah status pembayaran menjadi **Lunas** dan status pesanan menjadi **Diproses**, lalu uji **Cetak Bukti Transaksi**.

### Skenario Demo Sisi Administrator
1. Login melalui `/admin/login`.
2. Tunjukkan KPI pada `/admin/dashboard` dan daftar stok rendah.
3. Di `/admin/products`: tambah produk baru (upload gambar otomatis dikonversi ke `.webp`), edit produk, ubah stok cepat, dan hapus produk uji.
4. Di `/admin/categories` & `/admin/customers`: kelola kategori serta lihat rekap pelanggan.
5. Di `/admin/orders`: buka pesanan terbaru, ubah status menjadi `Dikirim` atau `Selesai`.
6. Di `/admin/reports`: filter tanggal, lihat grafik batang distribusi status & metode pembayaran, uji **Export CSV** (`/admin/reports/export`), dan **Cetak Laporan**.

---

## 6. Hasil Pengujian & Kendala Pengembangan

### Hasil Pengujian Otomatis (`php tests/e2e_feature_test.php`)
* **Total Pengujian:** `73 passed, 0 failed`
* **Cakupan Pengujian Terverifikasi:**
  1. **Unit PricingService & Server Boot (6/6):** Verifikasi penyesuaian harga ukuran `S`, `M`, `L`, `XL`, dan `2XL` serta kesiapan server lokal.
  2. **Public Storefront, Assets & HTMX Catalog (27/27):** Route `/`, `/about`, `/gallery` (14 foto), pencarian, filter kategori, detail produk + Size Chart WebP, seluruh aset lokal (`Bootstrap`, `HTMX`, `Swiper`, `GLightbox`, `AdminLTE`, `DataTables`), serta respons partial `HX-Request` pada `/products`.
  3. **Security & Auth Guards (3/3):** Redirect unauthenticated `/cart` & `/admin/dashboard` (`302`), serta penolakan `POST /login` tanpa token CSRF (`403`).
  4. **Customer End-to-End Flow & HTMX Cart (18/18):** Registrasi akun baru, tambah ke keranjang size `XL` (`Rp 444.000 × 2 = Rp 888.000`), update qty via HTMX (`HX-Request` partial + OOB navbar badge sync), checkout Express (`Rp 474.000`), simulasi bayar (`Lunas`), pengurangan stok SQLite atomik (`18 → 17`), serta pemblokiran akses customer ke `/admin/dashboard`.
  5. **Admin End-to-End Flow (19/19):** Login admin, dashboard AdminLTE v4 KPI, tambah produk, update stok ke `25`, hapus produk uji, update status pesanan ke `completed`, akses kategori/pelanggan/laporan, dan verifikasi header `text/csv` + isi kode order pada endpoint export CSV.

### Kendala Pengembangan & Solusi
1. **Format & Penamaan Gambar Produk Beragam:** Aset awal berbentuk `.jpg`, `.png`, `.avif`, dan `.webp` dengan nama acak/spasi (yang memicu penolakan filter URI `invalidchars` pada karakter spasi/kurung). **Solusi:** seluruh aset dikonversi ke `.webp` menggunakan PHP GD dengan penamaan semantik bebas spasi, dan upload admin juga dikonversi otomatis ke `.webp`.
2. **Konsistensi Harga Varian Ukuran di Server & Client:** Agar harga di tampilan detail produk sama persis dengan yang tersimpan saat checkout, aturan penyesuaian ukuran dipusatkan di `App\Services\PricingService` dan disinkronkan dengan kalkulasi live JavaScript di view.
