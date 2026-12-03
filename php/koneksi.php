<?php
$conn = mysqli_connect("localhost", "root", "", "database_barang");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

function jalankan($conn, $sql, $tipe = "", $data = []) {
    $stmt = mysqli_prepare($conn, $sql);
    if ($tipe != "") {
        mysqli_stmt_bind_param($stmt, $tipe, ...$data);
    }
    mysqli_stmt_execute($stmt);
    return $stmt;
}

function ambil($conn, $sql, $tipe = "", $data = []) {
    return mysqli_stmt_get_result(jalankan($conn, $sql, $tipe, $data));
}

function pindah($file, $pesan, $tipe = "success") {
    header("Location: $file?pesan=" . urlencode($pesan) . "&tipe=$tipe");
    exit;
}
?>
