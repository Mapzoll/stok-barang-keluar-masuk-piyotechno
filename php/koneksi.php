<?php
// Koneksi ke database XAMPP (user root, tanpa password)
$conn = mysqli_connect("localhost", "root", "", "database_barang");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Menjalankan query yang aman (prepared statement)
// Contoh: jalankan($conn, "SELECT * FROM tb_barang WHERE id_barang = ?", "i", [$id]);
function jalankan($conn, $sql, $tipe = "", $data = []) {
    $stmt = mysqli_prepare($conn, $sql);
    if ($tipe != "") {
        mysqli_stmt_bind_param($stmt, $tipe, ...$data);
    }
    mysqli_stmt_execute($stmt);
    return $stmt;
}

// Mengambil hasil SELECT (banyak baris)
function ambil($conn, $sql, $tipe = "", $data = []) {
    return mysqli_stmt_get_result(jalankan($conn, $sql, $tipe, $data));
}

// Pindah halaman sambil membawa pesan (tipe: success / danger)
function pindah($file, $pesan, $tipe = "success") {
    header("Location: $file?pesan=" . urlencode($pesan) . "&tipe=$tipe");
    exit;
}
?>
