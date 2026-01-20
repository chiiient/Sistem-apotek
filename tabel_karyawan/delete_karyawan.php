<?php 
include "koneksi.php"; // Pastikan file koneksi sudah benar

// Mendapatkan idkaryawan dari URL
$idkaryawan = $_GET['id'];

// Menjalankan query untuk menghapus data karyawan berdasarkan idkaryawan
$hasil = mysqli_query($koneksi, "DELETE FROM tb_karyawan WHERE idkaryawan = '$idkaryawan'");

if(!$hasil){
    // Jika query gagal, tampilkan pesan error dan redirect kembali ke halaman daftar karyawan
    echo "<script>alert('Gagal menghapus data');window.location.href='read_karyawan.php';</script>";
}
else{
    // Jika query berhasil, tampilkan pesan sukses dan redirect kembali ke halaman daftar karyawan
    echo "<script>alert('Berhasil menghapus data');window.location.href='read_karyawan.php';</script>";
}
?>
