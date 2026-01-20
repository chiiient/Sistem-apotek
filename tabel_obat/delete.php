<?php 
include "koneksi.php";
$id_obat = $_GET['id_obat'];
$hasil = mysqli_query($koneksi, "DELETE FROM tb_obat WHERE id_obat = '$id_obat
        '");

if(!$hasil){
    echo "<script>alert('gagal menghapus data');window.location.href='read.php'; </script>";
}
else{
    echo "<script>alert('berhasil menghapus data');window.location.href='read.php'; </script>";
    
}
?>