-- Database stok barang keluar masuk - PiyoTechno
-- Cara pakai: phpMyAdmin > Import, atau jalankan lewat mysql.exe

CREATE DATABASE IF NOT EXISTS database_barang;
USE database_barang;

-- Data master barang (kolom stok diubah otomatis oleh barang masuk / keluar)
CREATE TABLE IF NOT EXISTS tb_barang (
    id_barang   INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(20)  NOT NULL UNIQUE,
    nama_barang VARCHAR(100) NOT NULL,
    satuan      VARCHAR(20)  NOT NULL,
    stok        INT NOT NULL DEFAULT 0
);

-- Riwayat barang masuk
CREATE TABLE IF NOT EXISTS tb_masuk (
    id_masuk      INT AUTO_INCREMENT PRIMARY KEY,
    id_barang     INT  NOT NULL,
    tanggal_masuk DATE NOT NULL,
    qty_masuk     INT  NOT NULL,
    keterangan    VARCHAR(255),
    FOREIGN KEY (id_barang) REFERENCES tb_barang(id_barang)
);

-- Riwayat barang keluar
CREATE TABLE IF NOT EXISTS tb_keluar (
    id_keluar      INT AUTO_INCREMENT PRIMARY KEY,
    id_barang      INT  NOT NULL,
    tanggal_keluar DATE NOT NULL,
    qty_keluar     INT  NOT NULL,
    penerima       VARCHAR(100),
    FOREIGN KEY (id_barang) REFERENCES tb_barang(id_barang)
);

-- Data contoh (stok awal 0, nanti terisi lewat barang masuk)
INSERT IGNORE INTO tb_barang (kode_barang, nama_barang, satuan) VALUES
('BRG-001', 'Kaos Polos Hitam', 'Pcs'),
('BRG-002', 'Kemeja Putih',     'Pcs'),
('BRG-003', 'Hijab Segi Empat', 'Pcs');
