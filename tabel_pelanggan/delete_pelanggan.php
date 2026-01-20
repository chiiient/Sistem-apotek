<?php
// Koneksi ke database
include "koneksi.php";

// Cek apakah ID pelanggan diberikan
if (isset($_GET['id'])) {
    $idpelanggan = $_GET['id'];

    // Menghapus data pelanggan berdasarkan ID
    $deleteQuery = "DELETE FROM tb_pelanggan WHERE idpelanggan = $idpelanggan";

    if (mysqli_query($koneksi, $deleteQuery)) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='read_pelanggan.php';</script>";
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
} else {
    echo "ID pelanggan tidak diberikan!";
    exit;
}
?>
