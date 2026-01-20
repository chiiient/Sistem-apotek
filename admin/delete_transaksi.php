<?php
// Koneksi ke database
include "koneksi.php";

// Mendapatkan ID transaksi dari URL
$idtransaksi = isset($_GET['id']) ? $_GET['id'] : 0;

// Query untuk menghapus transaksi berdasarkan ID
$query = "DELETE FROM tb_transaksi WHERE idtransaksi = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, 'i', $idtransaksi);

if (mysqli_stmt_execute($stmt)) {
    echo "<script>alert('Transaksi berhasil dihapus!'); window.location='hasil_transaksi.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus transaksi.'); window.location='hasil_transaksi.php';</script>";
}
?>
