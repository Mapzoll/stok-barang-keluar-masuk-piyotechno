<?php
// Dashboard: ringkasan stok
include 'koneksi.php';
/** @var mysqli $conn dari koneksi.php */

// Hitung total jenis barang, total stok, total masuk, total keluar
$jenis  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM tb_barang"))[0];
$stok   = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(SUM(stok), 0) FROM tb_barang"))[0];
$masuk  = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(SUM(qty_masuk), 0) FROM tb_masuk"))[0];
$keluar = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(SUM(qty_keluar), 0) FROM tb_keluar"))[0];

$daftar = mysqli_query($conn, "SELECT * FROM tb_barang ORDER BY nama_barang");

$halaman = 'index';
include 'sidebar.php';
?>

<h4 class="mb-4">Dashboard Stok Barang</h4>

<div class="row mb-4">
    <div class="col-md-3"><div class="card p-3"><small>Jenis Barang</small><h3><?= $jenis ?></h3></div></div>
    <div class="col-md-3"><div class="card p-3"><small>Total Stok</small><h3><?= $stok ?></h3></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-success">Total Masuk</small><h3><?= $masuk ?></h3></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-danger">Total Keluar</small><h3><?= $keluar ?></h3></div></div>
</div>

<div class="card">
    <div class="card-body">
        <h5>Stok Terkini</h5>
        <table class="table table-hover">
            <thead>
                <tr><th>No</th><th>Kode</th><th>Nama Barang</th><th>Satuan</th><th>Stok</th></tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($b = mysqli_fetch_assoc($daftar)) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($b['kode_barang']) ?></td>
                    <td><?= htmlspecialchars($b['nama_barang']) ?></td>
                    <td><?= htmlspecialchars($b['satuan']) ?></td>
                    <td>
                        <!-- stok 5 ke bawah ditandai merah -->
                        <span class="badge <?= $b['stok'] <= 5 ? 'bg-danger' : 'bg-success' ?>"><?= $b['stok'] ?></span>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
