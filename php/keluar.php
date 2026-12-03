<?php
// Barang keluar: stok berkurang (dicek dulu agar tidak minus)
include 'koneksi.php';
/** @var mysqli $conn dari koneksi.php */

if (isset($_POST['simpan'])) {
    $id_barang = (int) $_POST['id_barang'];
    $tanggal   = $_POST['tanggal'];
    $qty       = (int) $_POST['qty'];
    $penerima  = $_POST['penerima'];

    // Cek stok barang yang dipilih
    $data = mysqli_fetch_assoc(ambil($conn, "SELECT stok FROM tb_barang WHERE id_barang = ?", "i", [$id_barang]));

    if ($qty < 1) {
        pindah('keluar.php', 'Jumlah harus minimal 1.', 'danger');
    } elseif (!$data) {
        pindah('keluar.php', 'Barang tidak ditemukan.', 'danger');
    } elseif ($qty > $data['stok']) {
        pindah('keluar.php', "Gagal! Jumlah keluar ($qty) melebihi stok tersedia ({$data['stok']}).", 'danger');
    }

    // Stok cukup: catat riwayat lalu kurangi stok
    jalankan($conn, "INSERT INTO tb_keluar (id_barang, tanggal_keluar, qty_keluar, penerima) VALUES (?, ?, ?, ?)",
             "isis", [$id_barang, $tanggal, $qty, $penerima]);
    jalankan($conn, "UPDATE tb_barang SET stok = stok - ? WHERE id_barang = ?", "ii", [$qty, $id_barang]);

    pindah('keluar.php', 'Barang keluar berhasil dicatat.');
}

$riwayat = mysqli_query($conn, "SELECT k.*, b.nama_barang FROM tb_keluar k
                                JOIN tb_barang b ON k.id_barang = b.id_barang
                                ORDER BY k.id_keluar DESC");
$barang  = mysqli_query($conn, "SELECT * FROM tb_barang ORDER BY nama_barang");

$halaman = 'keluar';
include 'sidebar.php';
?>

<div class="d-flex justify-content-between mb-3">
    <h4>Riwayat Barang Keluar</h4>
    <button class="btn btn-ungu" data-bs-toggle="modal" data-bs-target="#modalKeluar">+ Input Barang Keluar</button>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr><th>No</th><th>Tanggal</th><th>Nama Barang</th><th>Qty</th><th>Penerima</th></tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($r = mysqli_fetch_assoc($riwayat)) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date('d-m-Y', strtotime($r['tanggal_keluar'])) ?></td>
                    <td><?= htmlspecialchars($r['nama_barang']) ?></td>
                    <td><span class="badge bg-danger">- <?= $r['qty_keluar'] ?></span></td>
                    <td><?= htmlspecialchars($r['penerima']) ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Form input barang keluar -->
<div class="modal fade" id="modalKeluar" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" class="modal-content">
            <div class="modal-header"><h5>Input Barang Keluar</h5></div>
            <div class="modal-body">
                <label>Barang</label>
                <select name="id_barang" class="form-select mb-3" required>
                    <option value="">-- Pilih Barang --</option>
                    <?php while ($b = mysqli_fetch_assoc($barang)) { ?>
                        <option value="<?= $b['id_barang'] ?>">
                            <?= htmlspecialchars($b['kode_barang'] . ' - ' . $b['nama_barang']) ?> (stok: <?= $b['stok'] ?>)
                        </option>
                    <?php } ?>
                </select>
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control mb-3" value="<?= date('Y-m-d') ?>" required>
                <label>Jumlah</label>
                <input type="number" name="qty" class="form-control mb-3" min="1" required>
                <label>Penerima</label>
                <input type="text" name="penerima" class="form-control" placeholder="contoh: Toko Budi">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="simpan" class="btn btn-ungu">Simpan</button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
