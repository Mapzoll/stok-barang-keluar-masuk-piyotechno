<?php
// Barang masuk: stok bertambah
include 'koneksi.php';
/** @var mysqli $conn dari koneksi.php */

if (isset($_POST['simpan'])) {
    $id_barang  = (int) $_POST['id_barang'];
    $tanggal    = $_POST['tanggal'];
    $qty        = (int) $_POST['qty'];
    $keterangan = $_POST['keterangan'];

    if ($qty < 1) {
        pindah('masuk.php', 'Jumlah harus minimal 1.', 'danger');
    }

    // 1. Catat riwayat
    jalankan($conn, "INSERT INTO tb_masuk (id_barang, tanggal_masuk, qty_masuk, keterangan) VALUES (?, ?, ?, ?)",
             "isis", [$id_barang, $tanggal, $qty, $keterangan]);
    // 2. Tambah stok
    jalankan($conn, "UPDATE tb_barang SET stok = stok + ? WHERE id_barang = ?", "ii", [$qty, $id_barang]);

    pindah('masuk.php', 'Barang masuk berhasil dicatat.');
}

$riwayat = mysqli_query($conn, "SELECT m.*, b.nama_barang FROM tb_masuk m
                                JOIN tb_barang b ON m.id_barang = b.id_barang
                                ORDER BY m.id_masuk DESC");
$barang  = mysqli_query($conn, "SELECT * FROM tb_barang ORDER BY nama_barang");

$halaman = 'masuk';
include 'sidebar.php';
?>

<div class="d-flex justify-content-between mb-3">
    <h4>Riwayat Barang Masuk</h4>
    <button class="btn btn-ungu" data-bs-toggle="modal" data-bs-target="#modalMasuk">+ Input Barang Masuk</button>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr><th>No</th><th>Tanggal</th><th>Nama Barang</th><th>Qty</th><th>Keterangan</th></tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($r = mysqli_fetch_assoc($riwayat)) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date('d-m-Y', strtotime($r['tanggal_masuk'])) ?></td>
                    <td><?= htmlspecialchars($r['nama_barang']) ?></td>
                    <td><span class="badge bg-success">+ <?= $r['qty_masuk'] ?></span></td>
                    <td><?= htmlspecialchars($r['keterangan']) ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Form input barang masuk -->
<div class="modal fade" id="modalMasuk" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" class="modal-content">
            <div class="modal-header"><h5>Input Barang Masuk</h5></div>
            <div class="modal-body">
                <label>Barang</label>
                <select name="id_barang" class="form-select mb-3" required>
                    <option value="">-- Pilih Barang --</option>
                    <?php while ($b = mysqli_fetch_assoc($barang)) { ?>
                        <option value="<?= $b['id_barang'] ?>"><?= htmlspecialchars($b['kode_barang'] . ' - ' . $b['nama_barang']) ?></option>
                    <?php } ?>
                </select>
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control mb-3" value="<?= date('Y-m-d') ?>" required>
                <label>Jumlah</label>
                <input type="number" name="qty" class="form-control mb-3" min="1" required>
                <label>Keterangan</label>
                <input type="text" name="keterangan" class="form-control" placeholder="contoh: dari supplier A">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="simpan" class="btn btn-ungu">Simpan</button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
