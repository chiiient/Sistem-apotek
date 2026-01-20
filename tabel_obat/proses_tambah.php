<?php
include 'koneksi.php';

// Pastikan field perusahaan diambil dari form dengan nama yang benar (bukan dari 'id_supplier')
$nama_perusahaan = $_POST['id_supplier'];

// Cari id_supplier berdasarkan nama perusahaan yang diberikan
$supplier_query = mysqli_query($koneksi, "SELECT id_supplier FROM tb_supplier WHERE perusahaan = '$nama_perusahaan'");
$supplier = mysqli_fetch_assoc($supplier_query);


if (!$supplier) {
    // Jika perusahaan tidak ditemukan, tampilkan pesan error
    echo "<script>alert('Perusahaan tidak ditemukan. Mohon cek lagi.');window.location.href='tambah_obat.php';</script>";
    exit;
}



$id_supplier = $supplier['id_supplier']; // Ambil id_supplier yang valid
$nama_obat = $_POST['nama_obat'];
$katagori_obat = $_POST['katagori_obat'];
$harga_jual = $_POST['harga_jual'];
$harga_beli = $_POST['harga_beli'];
$stok_obat = $_POST['stok_obat'];
$keterangan = $_POST['keterangan'];

// Masukkan data obat ke dalam tabel tb_obat dengan id_supplier yang valid
$hasil = mysqli_query($koneksi, "INSERT INTO tb_obat (id_obat, id_supplier, namaobat, kategoriobat, hargajual, hargabeli, stok_obat, keterangan) 
VALUES (NULL, '$id_supplier', '$nama_obat', '$katagori_obat', '$harga_jual', '$harga_beli', '$stok_obat', '$keterangan')");

if (!$hasil) {
    // Tampilkan pesan error jika terjadi kegagalan saat insert
    echo "<script>alert('Gagal masukkan data: ".mysqli_error($koneksi)."');window.location.href='tambah_obat.php';</script>";
} else {
    // Jika sukses, redirect ke halaman read.php
    echo "<script>alert('Berhasil menambah data');window.location.href='read.php';</script>";
}
?>
