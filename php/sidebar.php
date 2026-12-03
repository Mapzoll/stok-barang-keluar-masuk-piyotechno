<?php
/** @var string $halaman diisi dari halaman yang memanggil */
// Bagian atas halaman + menu samping (dipakai semua halaman)
// Sebelum include, isi dulu: $halaman = 'index' / 'barang' / 'masuk' / 'keluar'
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Stok Barang - PiyoTechno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Menu samping -->
        <div class="col-md-2 sidebar p-3">
            <div class="logo text-center mb-4">Piyo<span>Techno</span></div>
            <a href="index.php"  class="<?= $halaman == 'index'  ? 'active' : '' ?>"><i class="bi bi-house-door"></i> Dashboard</a>
            <a href="barang.php" class="<?= $halaman == 'barang' ? 'active' : '' ?>"><i class="bi bi-box-seam"></i> Data Barang</a>
            <a href="masuk.php"  class="<?= $halaman == 'masuk'  ? 'active' : '' ?>"><i class="bi bi-box-arrow-in-right"></i> Barang Masuk</a>
            <a href="keluar.php" class="<?= $halaman == 'keluar' ? 'active' : '' ?>"><i class="bi bi-box-arrow-right"></i> Barang Keluar</a>
        </div>

        <!-- Isi halaman -->
        <div class="col-md-10 p-4">
            <?php if (isset($_GET['pesan'])) { ?>
                <div class="alert alert-<?= $_GET['tipe'] == 'danger' ? 'danger' : 'success' ?>">
                    <?= htmlspecialchars($_GET['pesan']) ?>
                </div>
            <?php } ?>
