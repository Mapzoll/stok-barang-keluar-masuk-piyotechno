# Stok Barang Keluar Masuk - PiyoTechno

Aplikasi web sederhana (PHP + MySQL) untuk mencatat stok barang masuk dan keluar.

## Fitur
- Dashboard ringkasan stok
- Data barang (tambah, edit, hapus)
- Barang masuk (stok bertambah)
- Barang keluar (stok berkurang, ditolak jika stok kurang)

## Cara Menjalankan (XAMPP)
1. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Clone repo ke folder htdocs:
   ```
   cd C:\xampp\htdocs
   git clone https://github.com/Mapzoll/stok-barang-keluar-masuk-piyotechno.git
   ```
3. Buka http://localhost/phpmyadmin, pilih menu **Import**, lalu pilih file `database_barang.sql`.
4. Buka `http://localhost/stok-barang-keluar-masuk-piyotechno/php/index.php` di browser.

## Catatan
- Butuh koneksi internet (Bootstrap dimuat dari CDN).
- Memakai pengaturan MySQL XAMPP bawaan (user `root`, tanpa password). Jika berbeda, ubah di `php/koneksi.php`.
- Buka lewat `http://localhost/...`, jangan klik dua kali file `.php`.

## Struktur
| File | Fungsi |
- | `database_barang.sql` | Membuat database dan tabel |
- | `php/koneksi.php` | Koneksi database + fungsi bantu |
- | `php/sidebar.php`, `footer.php` | Kerangka halaman |
- | `php/index.php` | Dashboard |
- | `php/barang.php` | Data barang |
- | `php/masuk.php` | Barang masuk |
- | `php/keluar.php` | Barang keluar |
- | `php/style.css` | Tema warna |
