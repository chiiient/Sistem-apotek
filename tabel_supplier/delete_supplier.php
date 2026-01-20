<?php 
include "koneksi.php"; // Pastikan koneksi ke database sudah benar

// Mendapatkan id_supplier dari URL
$id_supplier = $_GET['id'];

// Menjalankan query untuk menghapus data supplier berdasarkan id_supplier
$hasil = mysqli_query($koneksi, "DELETE FROM tb_supplier WHERE id_supplier = '$id_supplier'");

if(!$hasil){
    // Jika query gagal, tampilkan pesan error dan redirect kembali ke halaman daftar supplier
    echo "<script>alert('Gagal menghapus data');window.location.href='read_supplier.php';</script>";
}
else{
    // Jika query berhasil, tampilkan pesan sukses dan redirect kembali ke halaman daftar supplier
    echo "<script>alert('Berhasil menghapus data');window.location.href='read_supplier.php';</script>";
}
?>
