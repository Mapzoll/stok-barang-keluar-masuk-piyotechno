<?php
// Data barang: tambah, edit, hapus
include 'koneksi.php';
/** @var mysqli $conn dari koneksi.php */

// ---------- TAMBAH ----------
if (isset($_POST['tambah'])) {
    $cek = ambil($conn, "SELECT id_barang FROM tb_barang WHERE kode_barang = ?", "s", [$_POST['kode']]);

    if (mysqli_num_rows($cek) > 0) {
        pindah('barang.php', 'Kode barang sudah dipakai!', 'danger');
    }
    jalankan($conn, "INSERT INTO tb_barang (kode_barang, nama_barang, satuan) VALUES (?, ?, ?)",
             "sss", [$_POST['kode'], $_POST['nama'], $_POST['satuan']]);
    pindah('barang.php', 'Barang berhasil ditambah.');
}

// ---------- EDIT ----------
if (isset($_POST['edit'])) {
    jalankan($conn, "UPDATE tb_barang SET nama_barang = ?, satuan = ? WHERE id_barang = ?",
             "ssi", [$_POST['nama'], $_POST['satuan'], $_POST['id']]);
    pindah('barang.php', 'Barang berhasil diubah.');
}

// ---------- HAPUS ----------
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    // Barang yang sudah punya riwayat tidak boleh dihapus
    $pakai_masuk  = mysqli_num_rows(ambil($conn, "SELECT 1 FROM tb_masuk WHERE id_barang = ?", "i", [$id]));
    $pakai_keluar = mysqli_num_rows(ambil($conn, "SELECT 1 FROM tb_keluar WHERE id_barang = ?", "i", [$id]));

    if ($pakai_masuk > 0 || $pakai_keluar > 0) {
        pindah('barang.php', 'Barang tidak bisa dihapus karena sudah punya riwayat.', 'danger');
    }
    jalankan($conn, "DELETE FROM tb_barang WHERE id_barang = ?", "i", [$id]);
    pindah('barang.php', 'Barang berhasil dihapus.');
}

// ---------- TAMPIL ----------
$daftar = mysqli_query($conn, "SELECT * FROM tb_barang ORDER BY nama_barang");

$halaman = 'barang';
include 'sidebar.php';
?>

<div class="d-flex justify-content-between mb-3">
    <h4>Data Barang</h4>
    <button class="btn btn-ungu" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Barang</button>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr><th>No</th><th>Kode</th><th>Nama Barang</th><th>Satuan</th><th>Stok</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($b = mysqli_fetch_assoc($daftar)) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($b['kode_barang']) ?></td>
                    <td><?= htmlspecialchars($b['nama_barang']) ?></td>
                    <td><?= htmlspecialchars($b['satuan']) ?></td>
                    <td><?= $b['stok'] ?></td>
                    <td>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $b['id_barang'] ?>">Edit</button>
                        <a href="barang.php?hapus=<?= $b['id_barang'] ?>" class="btn btn-sm btn-danger"
                           onclick="return confirm('Hapus barang ini?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Form edit: satu per barang, ditaruh DI LUAR tabel -->
<?php mysqli_data_seek($daftar, 0); // ulang dari baris pertama ?>
<?php while ($b = mysqli_fetch_assoc($daftar)) { ?>
<div class="modal fade" id="modalEdit<?= $b['id_barang'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" class="modal-content">
            <div class="modal-header"><h5>Edit Barang (<?= htmlspecialchars($b['kode_barang']) ?>)</h5></div>
            <div class="modal-body">
                <input type="hidden" name="id" value="<?= $b['id_barang'] ?>">
                <label>Nama Barang</label>
                <input type="text" name="nama" class="form-control mb-3" value="<?= htmlspecialchars($b['nama_barang']) ?>" required>
                <label>Satuan</label>
                <input type="text" name="satuan" class="form-control" value="<?= htmlspecialchars($b['satuan']) ?>" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="edit" class="btn btn-ungu">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php } ?>

<!-- Form tambah barang -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" class="modal-content">
            <div class="modal-header"><h5>Tambah Barang</h5></div>
            <div class="modal-body">
                <label>Kode Barang</label>
                <input type="text" name="kode" class="form-control mb-3" placeholder="contoh: BRG-004" required>
                <label>Nama Barang</label>
                <input type="text" name="nama" class="form-control mb-3" required>
                <label>Satuan</label>
                <input type="text" name="satuan" class="form-control" placeholder="Pcs / Box / Kg" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="tambah" class="btn btn-ungu">Simpan</button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
