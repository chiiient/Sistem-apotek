<?php
include "koneksi.php";

// Fetch all transactions
$query = "SELECT 
            t.idtransaksi, 
            p.namalengkap, 
            k.namakaryawan, 
            t.tgltransaksi, 
            t.totalbayar ,
            t.kembali
          FROM tb_transaksi t
          JOIN tb_pelanggan p ON t.idpelanggan = p.idpelanggan
          JOIN tb_karyawan k ON t.idkaryawan = k.idkaryawan";
$transaksi_result = mysqli_query($koneksi, $query);

// Fetch details for each transaction
$detail_query = "SELECT 
                    dt.idtransaksi, 
                    o.namaobat, 
                    dt.jumlah, 
                    dt.hargasatuan, 
                    dt.totalharga 
                 FROM tb_detail_transaksi dt
                 JOIN tb_obat o ON dt.id_obat = o.id_obat";
$detail_result = mysqli_query($koneksi, $detail_query);
$details = [];
while ($row = mysqli_fetch_assoc($detail_result)) {
    $details[$row['idtransaksi']][] = $row;
}

// Update total bayar
if (isset($_POST['update_total'])) {
    $idtransaksi = $_POST['idtransaksi'];
    $totalbayar = $_POST['totalbayar'];

    $update_query = "UPDATE tb_transaksi SET totalbayar = '$totalbayar' WHERE idtransaksi = '$idtransaksi'";
    mysqli_query($koneksi, $update_query);

   
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            color: #333;
            padding: 20px;
            margin: 0;
        }
        h1 {
            text-align: center;
            color: #00796b;
            margin-bottom: 20px;
            font-size: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        .transaction {
            background: #fff;
            border-radius: 4px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            padding: 10px;
        }
        .transaction-header {
            border-bottom: 1px solid #ddd;
            margin-bottom: 10px;
            padding-bottom: 5px;
            font-size: 14px;
        }
        .transaction-details {
            margin-top: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 12px;
        }
        th {
            background-color: #00796b;
            color: #fff;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        td {
            font-size: 12px;
        }
        .button {
            display: inline-block;
            background: linear-gradient(135deg, #00796b, #004d40);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
            text-align: center;
            margin: 10px;
            transition: background 0.3s ease, transform 0.2s ease;
        }
        .button:hover {
            background: linear-gradient(135deg, #004d40, #003d34);
            transform: translateY(-2px);
        }
        .button:active {
            background: linear-gradient(135deg, #003d34, #002d2a);
            transform: translateY(1px);
        }
        .input-field {
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-top: 5px;
        }
        .submit-btn {
            background: #00796b;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h1>Hasil Transaksi</h1>
    
    <div class="container">
        <!-- Navigation Buttons -->
        <a href="transaksi.php" class="button">Tambah Transaksi</a>
        <a href="halaman.php" class="button">Halaman</a>

        <?php while ($transaksi = mysqli_fetch_assoc($transaksi_result)) { ?>
            <div class="transaction">
                <div class="transaction-header">
                    <strong>ID Transaksi:</strong> <?php echo $transaksi['idtransaksi']; ?> |
                    <strong>Pelanggan:</strong> <?php echo $transaksi['namalengkap']; ?> |
                    <strong>Karyawan:</strong> <?php echo $transaksi['namakaryawan']; ?> |
                    <strong>Tanggal:</strong> <?php echo $transaksi['tgltransaksi']; ?> |
                    <strong>Total Bayar:</strong> <?php echo number_format($transaksi['totalbayar'], 2); ?>
                    <strong>Kembalian:</strong> <?php echo number_format($transaksi['kembali'], 2); ?>                
                
                <div class="transaction-details">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Obat</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Total Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (isset($details[$transaksi['idtransaksi']])) {
                                foreach ($details[$transaksi['idtransaksi']] as $detail) { ?>
                                    <tr>
                                        <td><?php echo $detail['namaobat']; ?></td>
                                        <td><?php echo $detail['jumlah']; ?></td>
                                        <td><?php echo number_format($detail['hargasatuan'], 2); ?></td>
                                        <td><?php echo number_format($detail['totalharga'], 2); ?></td>
                                        <strong>Actions:</strong>
<a href="update_transaksi.php?id=<?php echo $transaksi['idtransaksi']; ?>">Update</a> |
<a href="delete_transaksi.php?id=<?php echo $transaksi['idtransaksi']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?');">Delete</a>

                                    </tr>
                            <?php }
                            } else { ?>
                                <tr>
                                    <td colspan="4">Tidak ada detail transaksi</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php } ?>
    </div>
</body>
</html>
