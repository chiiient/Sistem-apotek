<?php
// Koneksi ke database
include "koneksi.php";

// Mendapatkan ID transaksi dari URL
$idtransaksi = isset($_GET['id']) ? $_GET['id'] : 0;

// Query untuk mengambil data transaksi dan detail transaksi  berdasarkan ID
$query = "SELECT tb_transaksi.*, tb_detail_transaksi.totalharga FROM tb_transaksi INNER JOIN tb_detail_transaksi ON tb_transaksi.idtransaksi = tb_detail_transaksi.idtransaksi WHERE tb_transaksi.idtransaksi = ?";
$query_detail = "SELECT * FROM tb_detail_transaksi WHERE totalharga = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, 'i', $idtransaksi);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) > 0) {
    $transaksi = mysqli_fetch_assoc($result);
} else {
    echo "<script>alert('Data transaksi tidak ditemukan!'); window.location='hasil_transaksi.php';</script>";
    exit;
}

// Proses update ketika form di-submit
if (isset($_POST['update'])) {
    $totalbayar = $_POST['totalbayar'];
    $kembali = $_POST['kembali'];   
    $totalharga = $_POST['totalharga'];

    // Query update total bayar dan kembalian
    $update_query = "UPDATE tb_transaksi SET totalbayar = ?, kembali = ? WHERE idtransaksi = ?";
    $update_stmt = mysqli_prepare($koneksi, $update_query);
    mysqli_stmt_bind_param($update_stmt, 'ddi', $totalbayar, $kembali, $idtransaksi);

    if (mysqli_stmt_execute($update_stmt)) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='hasil_transaksi.php';</script>";
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            color: #333;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #00796b;
        }
        label {
            display: block;
            margin: 10px 0 5px;
        }
        input[type="text"], input[readonly] {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #f4f4f4;
        }
        .submit-btn {
            background: #00796b;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Update Transaksi</h1>
        <form method="POST">
            <label for="totalbayar">Total Bayar</label>
            <input type="text" name="totalbayar" id="totalbayar" value="<?= $transaksi['totalbayar']; ?>" required>

            <label for="kembali">Kembalian</label>
            <input type="text" name="kembali" id="kembali" value="<?= $transaksi['kembali']; ?>" required>

            <label for="totalharga">Hasil Harga (Tidak Bisa Diubah)</label>
            <input type="text" id="totalharga" value="<?= number_format($transaksi['totalharga'], 2); ?>" readonly>
            <button type="submit" name="update" class="submit-btn">Update</button>
        </form>
    </div>
</body>
</html>
