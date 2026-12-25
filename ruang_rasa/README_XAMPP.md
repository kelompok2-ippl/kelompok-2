# ☕ Ruang Rasa - Panduan Implementasi XAMPP
**Sesuai Dokumen SKPL & DPPL Mata Kuliah IPPL (Implementasi Perancangan Perangkat Lunak)**

Proyek ini telah berhasil diimplementasikan ke dalam arsitektur **XAMPP (Apache, PHP 8+, dan MySQL Database)** agar selaras 100% dengan dokumen perancangan sistem kedai kopi **"Ruang Rasa"**.

---

## 📁 Lokasi File di XAMPP

Seluruh berkas proyek telah ditempatkan di direktori web server XAMPP:
```
C:\xampp\htdocs\ruang_rasa\
```
Dan salinan cadangan tersimpan di workspace proyek Anda:
```
D:\Semester 5\Implementasi Perancangan Perangkat Lunak\ruang_rasa\
```

### Struktur Berkas Proyek:
| Nama File | Deskripsi | Kesesuaian SKPL/DPPL |
| :--- | :--- | :--- |
| `config.php` | Koneksi database MySQL dengan PDO (Host: localhost, DB: ruang_rasa_pos, User: root). | Bab 1.3 & Bab 3 |
| `setup.php` | **1-Click Database Installer:** Membuat DB & import tabel otomatis tanpa perlu manual phpMyAdmin. | Inisialisasi DB |
| `api.php` | Backend REST API yang menangani pemesanan, verifikasi kasir, status racikan, dan laporan. | Controller FR-01 s/d FR-34 |
| `index.php` | **Aplikasi Pelanggan (Mobile-First iPhone 13 mini):** 17 layar Figma + integrasi order ke MySQL. | Modul Pelanggan |
| `admin.php` | **Portal Kasir & Admin (Web POS):** Dashboard omzet, antrean kasir live, cetak struk, dan ekspor CSV. | Modul Kasir & Admin |
| `ruang_rasa_pos.sql` | Skrip skema database lengkap (15 tabel + data inisial). | Skema Basis Data Relasional |

---

## 🚀 Panduan Menjalankan di XAMPP

### Langkah 1: Jalankan Apache & MySQL
1. Buka aplikasi **XAMPP Control Panel**.
2. Klik tombol **Start** pada baris **Apache**.
3. Klik tombol **Start** pada baris **MySQL**.
*(Pastikan indikator keduanya berubah menjadi hijau).*

---

### Langkah 2: Setup Database Otomatis (Hanya 1 Klik)
Buka browser (Google Chrome / Edge) dan kunjungi:
👉 **[http://localhost/ruang_rasa/setup.php](http://localhost/ruang_rasa/setup.php)**

Klik tombol: **"🚀 Pasang Database ruang_rasa_pos Sekarang"**.  
Sistem akan otomatis:
1. Membuat database `ruang_rasa_pos`.
2. Mengimpor ke-15 tabel sesuai dokumen:
   * `admin`, `kasir`, `kategori`, `produk`, `meja`, `pelanggan`, `pembayaran`, `penjualan`, `penjualan_detail`, `penjualan_detail_kustomisasi`, `keranjang_detail`, `keranjang_kustomisasi`, `rating_review`, `toko`, `voucher`.
3. Mengisi data awal akun staf kasir/admin, 8 kategori menu, produk, meja, dan kupon voucher.

---

### Langkah 3: Mengakses Aplikasi di Browser

Setelah setup database selesai, Anda dapat mengakses:

1. **Aplikasi Pemesanan Pelanggan (Mobile):**  
   👉 **[http://localhost/ruang_rasa/](http://localhost/ruang_rasa/)** atau **[http://localhost/ruang_rasa/index.php](http://localhost/ruang_rasa/index.php)**  
   *Tampilan terpusat ala iPhone 13 mini untuk pelanggan melakukan pemesanan kopi mandiri, promo, dan pembayaran.*

2. **Portal Kasir & Admin Gerai (Web POS & Back-Office):**  
   👉 **[http://localhost/ruang_rasa/admin.php](http://localhost/ruang_rasa/admin.php)**  
   *Dashboard widescreen untuk staf kasir memantau antrean pesanan masuk, verifikasi pembayaran, mengubah status racikan, mencetak nota struk, dan mengunduh laporan penjualan ke file CSV/Excel.*

3. **Cek Database di phpMyAdmin:**  
   👉 **[http://localhost/phpmyadmin/index.php?route=/database/structure&db=ruang_rasa_pos](http://localhost/phpmyadmin/index.php?route=/database/structure&db=ruang_rasa_pos)**

---

## 💡 Kredensial Akun Bawaan Dokumen (Untuk Presentasi / Demo)

Sesuai dengan data inisial di dokumen skema (`ruang_rasa_pos.sql`):

### 1. Akun Kasir (`tabel kasir`)
- **Kode Kasir:** `KS001` | Username: `kasir01` | Password: `Jundi01` (Nama: Jundi Amru)
- **Kode Kasir:** `KS002` | Username: `kasir02` | Password: `Devi02` (Nama: Devi Yuliana)
- **Kode Kasir:** `KS003` | Username: `kasir03` | Password: `Fandika03` (Nama: Fandika Primadani)

### 2. Akun Administrator (`tabel admin`)
- **Username:** `admin01` | Password: `Jundi01`
- **Username:** `admin02` | Password: `Devi02`
- **Username:** `admin03` | Password: `Fandika03`
